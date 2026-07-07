<?php

namespace App\Http\Controllers\Api\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PanitiaRegistrationController extends Controller
{
    /**
     * Daftar peserta seminar tertentu.
     */
    public function index(Request $request, int $seminarId): JsonResponse
    {
        $seminar = Seminar::where('created_by', $request->user()->id)
            ->findOrFail($seminarId);

        $query = Registration::with('user:id,name,email,nim,phone,avatar')
            ->where('seminar_id', $seminar->id)
            ->orderBy('created_at', 'asc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('nim', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        $registrations = $query->paginate($request->get('per_page', 15));

        $registrations->getCollection()->transform(function ($reg) {
            return [
                'id'               => $reg->id,
                'status'           => $reg->status,
                'notes'            => $reg->notes,
                'rejection_reason' => $reg->rejection_reason,
                'approved_at'      => $reg->approved_at,
                'created_at'       => $reg->created_at,
                'user'             => [
                    'id'         => $reg->user->id,
                    'name'       => $reg->user->name,
                    'email'      => $reg->user->email,
                    'nim'        => $reg->user->nim,
                    'phone'      => $reg->user->phone,
                    'avatar_url' => $reg->user->avatar_url,
                ],
            ];
        });

        return response()->json([
            'success' => true,
            'seminar' => [
                'id'               => $seminar->id,
                'title'            => $seminar->title,
                'quota'            => $seminar->quota,
                'registered_count' => $seminar->registered_count,
                'available_quota'  => $seminar->available_quota,
            ],
            'data' => $registrations,
        ]);
    }

    /**
     * Detail satu pendaftaran.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $registration = Registration::with(['user', 'seminar'])
            ->whereHas('seminar', fn ($q) => $q->where('created_by', $request->user()->id))
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $registration,
        ]);
    }

    /**
     * Setujui pendaftaran.
     */
    public function approve(Request $request, int $id): JsonResponse
    {
        $registration = Registration::with(['seminar', 'user'])
            ->whereHas('seminar', fn ($q) => $q->where('created_by', $request->user()->id))
            ->findOrFail($id);

        if (!$registration->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pendaftaran berstatus pending yang dapat disetujui',
            ], 422);
        }

        DB::transaction(function () use ($registration, $request) {
            $registration->update([
                'status'      => Registration::STATUS_APPROVED,
                'approved_at' => now(),
                'approved_by' => $request->user()->id,
            ]);

            // Tambah counter
            $registration->seminar->increment('registered_count');

            // Notifikasi ke mahasiswa
            Notification::create([
                'user_id' => $registration->user_id,
                'title'   => 'Pendaftaran Disetujui',
                'message' => "Selamat! Pendaftaran Anda untuk seminar \"{$registration->seminar->title}\" telah disetujui.",
                'type'    => Notification::TYPE_REGISTRATION_APPROVED,
                'data'    => [
                    'registration_id' => $registration->id,
                    'seminar_id'      => $registration->seminar_id,
                ],
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil disetujui',
        ]);
    }

    /**
     * Tolak pendaftaran.
     */
    public function reject(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        $registration = Registration::with(['seminar', 'user'])
            ->whereHas('seminar', fn ($q) => $q->where('created_by', $request->user()->id))
            ->findOrFail($id);

        if (!$registration->isPending()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pendaftaran berstatus pending yang dapat ditolak',
            ], 422);
        }

        DB::transaction(function () use ($registration, $request) {
            $registration->update([
                'status'           => Registration::STATUS_REJECTED,
                'rejection_reason' => $request->rejection_reason ?? 'Tidak memenuhi kriteria',
                'approved_by'      => $request->user()->id,
            ]);

            // Notifikasi ke mahasiswa
            Notification::create([
                'user_id' => $registration->user_id,
                'title'   => 'Pendaftaran Ditolak',
                'message' => "Mohon maaf, pendaftaran Anda untuk seminar \"{$registration->seminar->title}\" tidak dapat disetujui.",
                'type'    => Notification::TYPE_REGISTRATION_REJECTED,
                'data'    => [
                    'registration_id'  => $registration->id,
                    'seminar_id'       => $registration->seminar_id,
                    'rejection_reason' => $request->rejection_reason,
                ],
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil ditolak',
        ]);
    }
}
