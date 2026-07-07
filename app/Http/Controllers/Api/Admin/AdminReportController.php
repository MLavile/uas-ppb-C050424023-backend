<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    /**
     * Laporan seminar.
     */
    public function seminars(Request $request): JsonResponse
    {
        $query = Seminar::with(['creator:id,name'])
            ->withCount([
                'registrations',
                'registrations as approved_count' => fn ($q) => $q->where('status', Registration::STATUS_APPROVED),
                'registrations as pending_count'  => fn ($q) => $q->where('status', Registration::STATUS_PENDING),
                'registrations as rejected_count' => fn ($q) => $q->where('status', Registration::STATUS_REJECTED),
            ])
            ->orderBy('date', 'asc');

        if ($request->filled('from_date')) {
            $query->where('date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->where('date', '<=', $request->to_date);
        }

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $seminars = $query->get()->map(function ($s) {
            return [
                'id'               => $s->id,
                'title'            => $s->title,
                'speaker'          => $s->speaker,
                'category'         => $s->category,
                'location'         => $s->location,
                'date'             => $s->date?->format('Y-m-d'),
                'start_time'       => $s->start_time,
                'end_time'         => $s->end_time,
                'quota'            => $s->quota,
                'registered_count' => $s->registrations_count,
                'approved_count'   => $s->approved_count,
                'pending_count'    => $s->pending_count,
                'rejected_count'   => $s->rejected_count,
                'fill_rate'        => $s->quota > 0
                    ? round(($s->registrations_count / $s->quota) * 100, 1)
                    : 0,
                'status'           => $s->status,
                'created_by'       => $s->creator?->name,
            ];
        });

        return response()->json([
            'success'  => true,
            'total'    => $seminars->count(),
            'data'     => $seminars,
            'exported_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Laporan pendaftaran.
     */
    public function registrations(Request $request): JsonResponse
    {
        $query = Registration::with([
                'user:id,name,email,nim,phone',
                'seminar:id,title,date,location,category',
                'approvedBy:id,name',
            ])
            ->orderBy('created_at', 'desc');

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('seminar_id')) {
            $query->where('seminar_id', $request->seminar_id);
        }

        $registrations = $query->get()->map(function ($r) {
            return [
                'id'               => $r->id,
                'mahasiswa_name'   => $r->user?->name,
                'mahasiswa_nim'    => $r->user?->nim,
                'mahasiswa_email'  => $r->user?->email,
                'mahasiswa_phone'  => $r->user?->phone,
                'seminar_title'    => $r->seminar?->title,
                'seminar_date'     => $r->seminar?->date?->format('Y-m-d'),
                'seminar_location' => $r->seminar?->location,
                'seminar_category' => $r->seminar?->category,
                'status'           => $r->status,
                'notes'            => $r->notes,
                'rejection_reason' => $r->rejection_reason,
                'approved_by'      => $r->approvedBy?->name,
                'approved_at'      => $r->approved_at?->toDateTimeString(),
                'registered_at'    => $r->created_at?->toDateTimeString(),
            ];
        });

        return response()->json([
            'success'     => true,
            'total'       => $registrations->count(),
            'data'        => $registrations,
            'exported_at' => now()->toDateTimeString(),
        ]);
    }
}
