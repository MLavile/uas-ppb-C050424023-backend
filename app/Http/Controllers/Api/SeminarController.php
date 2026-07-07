<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SeminarController extends Controller
{
    /**
     * Daftar seminar publik (status open).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Seminar::with('creator:id,name')
            ->open()
            ->upcoming()
            ->orderBy('date', 'asc');

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $seminars = $query->paginate($request->get('per_page', 10));

        $seminars->getCollection()->transform(function ($seminar) {
            return $this->formatSeminar($seminar);
        });

        return response()->json([
            'success' => true,
            'data'    => $seminars,
        ]);
    }

    /**
     * Detail seminar.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $seminar = Seminar::with('creator:id,name')->findOrFail($id);

        $data = $this->formatSeminar($seminar);

        // Cek apakah user yang login sudah mendaftar
        if ($request->user()) {
            $registration = Registration::where('user_id', $request->user()->id)
                ->where('seminar_id', $seminar->id)
                ->first();

            $data['is_registered']       = !is_null($registration);
            $data['registration_status'] = $registration?->status;
            $data['registration_id']     = $registration?->id;
        } else {
            $data['is_registered'] = false;
        }

        return response()->json([
            'success' => true,
            'data'    => $data,
        ]);
    }

    /**
     * Format data seminar untuk response.
     */
    private function formatSeminar(Seminar $seminar): array
    {
        return [
            'id'               => $seminar->id,
            'title'            => $seminar->title,
            'description'      => $seminar->description,
            'speaker'          => $seminar->speaker,
            'location'         => $seminar->location,
            'date'             => $seminar->date?->format('Y-m-d'),
            'start_time'       => $seminar->start_time,
            'end_time'         => $seminar->end_time,
            'quota'            => $seminar->quota,
            'registered_count' => $seminar->registered_count,
            'available_quota'  => $seminar->available_quota,
            'is_full'          => $seminar->is_full,
            'status'           => $seminar->status,
            'category'         => $seminar->category,
            'poster_url'       => $seminar->poster_url,
            'created_by'       => $seminar->creator ? [
                'id'   => $seminar->creator->id,
                'name' => $seminar->creator->name,
            ] : null,
            'created_at'       => $seminar->created_at,
        ];
    }
}
