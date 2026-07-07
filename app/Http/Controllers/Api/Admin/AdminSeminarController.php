<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminSeminarController extends Controller
{
    /**
     * Semua seminar (semua panitia).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Seminar::with('creator:id,name,email')
            ->withCount([
                'registrations',
                'registrations as pending_count'  => fn ($q) => $q->where('status', Registration::STATUS_PENDING),
                'registrations as approved_count' => fn ($q) => $q->where('status', Registration::STATUS_APPROVED),
            ])
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('from_date')) {
            $query->where('date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->where('date', '<=', $request->to_date);
        }

        $seminars = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data'    => $seminars,
        ]);
    }

    /**
     * Detail seminar.
     */
    public function show(int $id): JsonResponse
    {
        $seminar = Seminar::with(['creator:id,name,email'])
            ->withCount([
                'registrations',
                'registrations as pending_count'  => fn ($q) => $q->where('status', Registration::STATUS_PENDING),
                'registrations as approved_count' => fn ($q) => $q->where('status', Registration::STATUS_APPROVED),
                'registrations as rejected_count' => fn ($q) => $q->where('status', Registration::STATUS_REJECTED),
            ])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => array_merge($seminar->toArray(), [
                'poster_url'      => $seminar->poster_url,
                'available_quota' => $seminar->available_quota,
            ]),
        ]);
    }

    /**
     * Update status seminar oleh admin.
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:draft,open,closed,cancelled',
        ]);

        $seminar = Seminar::findOrFail($id);
        $seminar->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status seminar diperbarui',
            'data'    => ['status' => $seminar->status],
        ]);
    }

    /**
     * Hapus seminar (admin override).
     */
    public function destroy(int $id): JsonResponse
    {
        $seminar = Seminar::findOrFail($id);

        if ($seminar->poster) {
            Storage::disk('public')->delete($seminar->poster);
        }

        $seminar->registrations()->delete();
        $seminar->delete();

        return response()->json([
            'success' => true,
            'message' => 'Seminar berhasil dihapus beserta seluruh data pendaftarannya',
        ]);
    }
}
