<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminRegistrationController extends Controller
{
    /**
     * Semua data pendaftaran.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Registration::with([
                'user:id,name,email,nim',
                'seminar:id,title,date,location,category,status',
                'approvedBy:id,name',
            ])
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('seminar_id')) {
            $query->where('seminar_id', $request->seminar_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('nim', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            })->orWhereHas('seminar', function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%");
            });
        }

        $registrations = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data'    => $registrations,
        ]);
    }

    /**
     * Detail pendaftaran.
     */
    public function show(int $id): JsonResponse
    {
        $registration = Registration::with([
            'user',
            'seminar.creator:id,name',
            'approvedBy:id,name',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $registration,
        ]);
    }
}
