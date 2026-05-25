<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveApplication;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    /**
     * List all leave applications with optional filters
     */
    public function index(Request $request)
    {
        $query = LeaveApplication::with('user', 'leaveType')->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by employee name
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $leaves = $query->paginate(15);

        return view('admin.leaves.index', compact('leaves'));
    }

    /**
     * Show a single leave application detail
     */
    public function show($id)
    {
        $leave = LeaveApplication::with('user', 'leaveType')->findOrFail($id);
        return view('admin.leaves.show', compact('leave'));
    }

    /**
     * Approve a leave application
     */
    public function approve(Request $request, $id)
    {
        $leave = LeaveApplication::findOrFail($id);

        if ($leave->status !== 'pending') {
            return back()->with('error', 'This leave has already been processed.');
        }

        $leave->update([
            'status' => 'approved',
            'admin_remark' => $request->admin_remark,
        ]);

        return back()->with('success', 'Leave application approved successfully!');
    }

    /**
     * Reject a leave application
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_remark' => 'required|string|max:500',
        ]);

        $leave = LeaveApplication::findOrFail($id);

        if ($leave->status !== 'pending') {
            return back()->with('error', 'This leave has already been processed.');
        }

        $leave->update([
            'status' => 'rejected',
            'admin_remark' => $request->admin_remark,
        ]);

        return back()->with('success', 'Leave application rejected.');
    }
}
