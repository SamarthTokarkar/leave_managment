<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Employee Dashboard
     */
    public function index()
    {
        $user = Auth::user();

        // If admin, redirect to admin dashboard
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $leaveTypes = LeaveType::all();
        $currentYear = Carbon::now()->year;

        // Calculate leave balances
        $balances = [];
        foreach ($leaveTypes as $type) {
            $used = LeaveApplication::where('user_id', $user->id)
                ->where('leave_type_id', $type->id)
                ->where('status', 'approved')
                ->whereYear('start_date', $currentYear)
                ->sum('total_days');

            $balances[] = [
                'type' => $type->name,
                'total' => $type->days_per_year,
                'used' => $used,
                'remaining' => $type->days_per_year - $used,
            ];
        }

        // Recent leave applications
        $recentLeaves = LeaveApplication::where('user_id', $user->id)
            ->with('leaveType')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('balances', 'recentLeaves'));
    }

    /**
     * Admin Dashboard
     */
    public function adminDashboard()
    {
        $pendingCount = LeaveApplication::where('status', 'pending')->count();
        $approvedCount = LeaveApplication::where('status', 'approved')->count();
        $rejectedCount = LeaveApplication::where('status', 'rejected')->count();
        $totalEmployees = \App\Models\User::where('role', 'employee')->count();

        // Today's absentees (approved leaves covering today)
        $today = Carbon::today();
        $todayAbsentees = LeaveApplication::where('status', 'approved')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->with('user', 'leaveType')
            ->get();

        // Recent pending applications
        $pendingLeaves = LeaveApplication::where('status', 'pending')
            ->with('user', 'leaveType')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'pendingCount', 'approvedCount', 'rejectedCount',
            'totalEmployees', 'todayAbsentees', 'pendingLeaves'
        ));
    }
}
