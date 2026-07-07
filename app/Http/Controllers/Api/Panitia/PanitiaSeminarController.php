<?php

namespace App\Http\Controllers\Api\Panitia;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seminar\StoreSeminarRequest;
use App\Http\Requests\Seminar\UpdateSeminarRequest;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PanitiaSeminarController extends Controller
{
    /**
     * Daftar seminar milik panitia yang login.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Seminar::withCount([
                'registrations',
                'registrations as pending_count'  => fn ($q) => $q->where('status', Registration::STATUS_PENDING),
                'registrations as approved_count' => fn ($q) => $q->where('status', Registration::STATUS_APPROVED),
            ])
            ->where('created_by', $request->user()->id)
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $seminars = $query->paginate($request->get('per_page', 10));

        return response()->json([
            'success' => true,
            'data'    => $seminars,
        ]);
    }

    /**
     * Detail seminar panitia.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $seminar = Seminar::withCount([
                'registrations',
                'registrations as pending_count'  => fn ($q) => $q->where('status', Registration::STATUS_PENDING),
                'registrations as approved_count' => fn ($q) => $q->where('status', Registration::STATUS_APPROVED),
                'registrations as rejected_count' => fn ($q) => $q->where('status', Registration::STATUS_REJECTED),
            ])
            ->where('created_by', $request->user()->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => array_merge($seminar->toArray(), [
                'poster_url'       => $seminar->poster_url,
                'available_quota'  => $seminar->available_quota,
            ]),
        ]);
    }

    /**
     * Buat seminar baru.
     */
    public function store(StoreSeminarRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['registered_count'] = 0;

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $seminar = Seminar::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Seminar berhasil dibuat',
            'data'    => array_merge($seminar->toArray(), [
                'poster_url' => $seminar->poster_url,
            ]),
        ], 201);
    }

    /**
     * Update seminar (POST untuk support file upload).
     */
    public function update(UpdateSeminarRequest $request, int $id): JsonResponse
    {
        $seminar = Seminar::where('created_by', $request->user()->id)->findOrFail($id);

        $data = $request->validated();

        if ($request->hasFile('poster')) {
            // Hapus poster lama
            if ($seminar->poster) {
                Storage::disk('public')->delete($seminar->poster);
            }
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $seminar->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Seminar berhasil diperbarui',
            'data'    => array_merge($seminar->fresh()->toArray(), [
                'poster_url' => $seminar->fresh()->poster_url,
            ]),
        ]);
    }

    /**
     * Hapus seminar (hanya jika tidak ada approved registrations).
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $seminar = Seminar::where('created_by', $request->user()->id)->findOrFail($id);

        $approvedCount = $seminar->approvedRegistrations()->count();

        if ($approvedCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "Seminar tidak dapat dihapus karena ada {$approvedCount} peserta yang sudah disetujui",
            ], 422);
        }

        if ($seminar->poster) {
            Storage::disk('public')->delete($seminar->poster);
        }

        $seminar->delete();

        return response()->json([
            'success' => true,
            'message' => 'Seminar berhasil dihapus',
        ]);
    }

    /**
     * Dashboard statistik panitia.
     */
    public function dashboard(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $totalSeminars    = Seminar::where('created_by', $userId)->count();
        $openSeminars     = Seminar::where('created_by', $userId)->open()->count();
        $totalRegistrants = Registration::whereHas('seminar', fn ($q) => $q->where('created_by', $userId))->count();
        $pendingCount     = Registration::whereHas('seminar', fn ($q) => $q->where('created_by', $userId))
            ->where('status', Registration::STATUS_PENDING)->count();

        $recentSeminars = Seminar::withCount('registrations')
            ->where('created_by', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $pendingRegistrations = Registration::with(['seminar:id,title', 'user:id,name,nim,email'])
            ->whereHas('seminar', fn ($q) => $q->where('created_by', $userId))
            ->where('status', Registration::STATUS_PENDING)
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'stats' => [
                    'total_seminars'     => $totalSeminars,
                    'open_seminars'      => $openSeminars,
                    'total_registrants'  => $totalRegistrants,
                    'pending_approvals'  => $pendingCount,
                ],
                'recent_seminars'         => $recentSeminars,
                'pending_registrations'   => $pendingRegistrations,
            ],
        ]);
    }
}
