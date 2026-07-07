<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Seminar;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminStatisticController extends Controller
{
    /**
     * Dashboard admin.
     */
    public function dashboard(Request $request): JsonResponse
    {
        $stats = [
            'total_users'              => User::count(),
            'total_mahasiswa'          => User::where('role', 'mahasiswa')->count(),
            'total_panitia'            => User::where('role', 'panitia')->count(),
            'total_seminars'           => Seminar::count(),
            'open_seminars'            => Seminar::where('status', 'open')->count(),
            'total_registrations'      => Registration::count(),
            'pending_registrations'    => Registration::where('status', Registration::STATUS_PENDING)->count(),
            'approved_registrations'   => Registration::where('status', Registration::STATUS_APPROVED)->count(),
            'rejected_registrations'   => Registration::where('status', Registration::STATUS_REJECTED)->count(),
        ];

        $recentSeminars = Seminar::with('creator:id,name')
            ->withCount('registrations')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentRegistrations = Registration::with([
                'user:id,name,nim',
                'seminar:id,title',
            ])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $seminarsByCategory = Seminar::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $registrationsPerMonth = Registration::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $newUsersThisMonth = User::where('created_at', '>=', now()->startOfMonth())->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'stats'                    => $stats,
                'new_users_this_month'     => $newUsersThisMonth,
                'recent_seminars'          => $recentSeminars,
                'recent_registrations'     => $recentRegistrations,
                'seminars_by_category'     => $seminarsByCategory,
                'registrations_per_month'  => $registrationsPerMonth,
            ],
        ]);
    }

    /**
     * Statistik umum (ringkasan).
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'total_users'            => User::count(),
                'total_mahasiswa'        => User::where('role', 'mahasiswa')->count(),
                'total_panitia'          => User::where('role', 'panitia')->count(),
                'total_seminars'         => Seminar::count(),
                'total_registrations'    => Registration::count(),
                'pending_registrations'  => Registration::where('status', Registration::STATUS_PENDING)->count(),
                'approved_registrations' => Registration::where('status', Registration::STATUS_APPROVED)->count(),
                'rejected_registrations' => Registration::where('status', Registration::STATUS_REJECTED)->count(),
            ],
        ]);
    }

    /**
     * Statistik seminar.
     */
    public function seminars(Request $request): JsonResponse
    {
        $byStatus = Seminar::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $byCategory = Seminar::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $topSeminars = Seminar::with('creator:id,name')
            ->orderByDesc('registered_count')
            ->limit(10)
            ->get(['id', 'title', 'category', 'date', 'quota', 'registered_count', 'status', 'created_by']);

        $perMonth = Seminar::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'by_status'   => $byStatus,
                'by_category' => $byCategory,
                'top_seminars'=> $topSeminars,
                'per_month'   => $perMonth,
            ],
        ]);
    }

    /**
     * Statistik pendaftaran.
     */
    public function registrations(Request $request): JsonResponse
    {
        $byStatus = Registration::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        $perMonth = Registration::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as total'),
                DB::raw('SUM(status = "approved") as approved'),
                DB::raw('SUM(status = "rejected") as rejected'),
                DB::raw('SUM(status = "pending") as pending')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'success' => true,
            'data'    => [
                'by_status' => $byStatus,
                'per_month' => $perMonth,
            ],
        ]);
    }
}
