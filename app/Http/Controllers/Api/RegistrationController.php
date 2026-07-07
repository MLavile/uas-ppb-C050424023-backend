<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Registration\StoreRegistrationRequest;
use App\Models\Notification;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /**
     * Daftar pendaftaran seminar milik mahasiswa yang login.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Registration::with([
                'seminar:id,title,date,start_time,end_time,location,speaker,category,poster,status',
            ])
            ->where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $registrations = $query->paginate($request->get('per_page', 10));

        $registrations->getCollection()->transform(function ($reg) {
            return $this->formatRegistration($reg);
        });

        return response()->json([
            'success' => true,
            'data'    => $registrations,
        ]);
    }

    /**
     * Detail pendaftaran.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $registration = Registration::with('seminar')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $this->formatRegistration($registration),
        ]);
    }

    /**
     * Daftar ke seminar.
     */
    public function store(StoreRegistrationRequest $request): JsonResponse
    {
        $seminar = Seminar::findOrFail($request->seminar_id);

        // Validasi: seminar harus open
        if ($seminar->status !== Seminar::STATUS_OPEN) {
            return response()->json([
                'success' => false,
                'message' => 'Seminar tidak menerima pendaftaran saat ini',
            ], 422);
        }

        // Validasi: kuota
        if ($seminar->is_full) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota seminar sudah penuh',
            ], 422);
        }

        // Validasi: sudah pernah mendaftar
        $existing = Registration::where('user_id', $request->user()->id)
            ->where('seminar_id', $seminar->id)
            ->whereIn('status', [Registration::STATUS_PENDING, Registration::STATUS_APPROVED])
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah mendaftar di seminar ini',
            ], 422);
        }

        $registration = DB::transaction(function () use ($request, $seminar) {
            $reg = Registration::create([
                'user_id'    => $request->user()->id,
                'seminar_id' => $seminar->id,
                'status'     => Registration::STATUS_PENDING,
                'notes'      => $request->notes,
            ]);

            // Buat notifikasi untuk panitia
            Notification::create([
                'user_id' => $seminar->created_by,
                'title'   => 'Pendaftaran Baru',
                'message' => "{$request->user()->name} mendaftar ke seminar \"{$seminar->title}\"",
                'type'    => Notification::TYPE_REGISTRATION_PENDING,
                'data'    => [
                    'registration_id' => $reg->id,
                    'seminar_id'      => $seminar->id,
                    'user_id'         => $request->user()->id,
                ],
            ]);

            return $reg;
        });

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil! Menunggu persetujuan panitia.',
            'data'    => $this->formatRegistration($registration->load('seminar')),
        ], 201);
    }

    /**
     * Batalkan pendaftaran (hanya jika masih pending).
     */
    public function cancel(Request $request, int $id): JsonResponse
    {
        $registration = Registration::where('user_id', $request->user()->id)
            ->findOrFail($id);

        if (!$registration->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pendaftaran dengan status pending yang dapat dibatalkan',
            ], 422);
        }

        $registration->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil dibatalkan',
        ]);
    }

    private function formatRegistration(Registration $reg): array
    {
        return [
            'id'               => $reg->id,
            'status'           => $reg->status,
            'notes'            => $reg->notes,
            'rejection_reason' => $reg->rejection_reason,
            'approved_at'      => $reg->approved_at,
            'created_at'       => $reg->created_at,
            'seminar'          => $reg->seminar ? [
                'id'         => $reg->seminar->id,
                'title'      => $reg->seminar->title,
                'date'       => $reg->seminar->date?->format('Y-m-d'),
                'start_time' => $reg->seminar->start_time,
                'end_time'   => $reg->seminar->end_time,
                'location'   => $reg->seminar->location,
                'speaker'    => $reg->seminar->speaker,
                'category'   => $reg->seminar->category,
                'poster_url' => $reg->seminar->poster_url,
                'status'     => $reg->seminar->status,
            ] : null,
        ];
    }
}
