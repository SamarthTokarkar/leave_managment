<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LeaveController extends Controller
{
    /**
     * List all leave applications of the logged-in employee
     */
    public function index()
    {
        $leaves = LeaveApplication::where('user_id', Auth::id())
            ->with('leaveType')
            ->latest()
            ->paginate(10);

        return view('leaves.index', compact('leaves'));
    }

    /**
     * Show leave application form
     */
    public function create()
    {
        $leaveTypes = LeaveType::all();
        return view('leaves.create', compact('leaveTypes'));
    }

    /**
     * Store a new leave application
     */
    public function store(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        // Calculate total days (inclusive)
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $totalDays = $startDate->diffInDays($endDate) + 1;

        // Check leave balance
        $leaveType = LeaveType::findOrFail($request->leave_type_id);
        $currentYear = Carbon::now()->year;
        $usedDays = LeaveApplication::where('user_id', Auth::id())
            ->where('leave_type_id', $leaveType->id)
            ->where('status', 'approved')
            ->whereYear('start_date', $currentYear)
            ->sum('total_days');

        $remainingDays = $leaveType->days_per_year - $usedDays;

        if ($totalDays > $remainingDays) {
            return back()->withErrors([
                'leave_type_id' => "Insufficient leave balance! You have only {$remainingDays} day(s) of {$leaveType->name} remaining."
            ])->withInput();
        }

        // Check for overlapping leave applications
        $overlap = LeaveApplication::where('user_id', Auth::id())
            ->where('status', '!=', 'rejected')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                      });
            })
            ->exists();

        if ($overlap) {
            return back()->withErrors([
                'start_date' => 'You already have a leave application for overlapping dates.'
            ])->withInput();
        }

        LeaveApplication::create([
            'user_id' => Auth::id(),
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $totalDays,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('leaves.index')
            ->with('success', 'Leave application submitted successfully!');
    }

    /**
     * Show a single leave application
     */
    public function show($id)
    {
        $leave = LeaveApplication::where('user_id', Auth::id())
            ->with('leaveType')
            ->findOrFail($id);

        return view('leaves.show', compact('leave'));
    }
}
