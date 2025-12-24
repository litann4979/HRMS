<?php

// app/Http/Controllers/AttendanceController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function showPage()
    {
        $user = Auth::user();
        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', now()->toDateString())
            ->first();

        return view('attendance.page', compact('attendance', 'user'));
    }

    public function checkIn(Request $request)
{
    $user = auth()->user();
    $today = now()->toDateString();

    $existing = Attendance::where('user_id', $user->id)
        ->where('date', $today)
        ->first();

    if ($existing) {
        return back()->with('error', 'You have already checked in today.');
    }

    $now = now();
    $in_time = $now->format('H:i');

    // Define status
    $status = ($in_time <= '10:30') ? 'Present' : 'Late';

    // Create attendance record
    Attendance::create([
        'user_id' => $user->id,
        'date' => $today,
        'in_time' => $in_time,
        'status' => $status,
    ]);

    // 💡 Deduct leave if Late and user is employee/intern
    if ($status === 'Late' && in_array($user->role, ['employee', 'intern'])) {
        $leaveBalance = \App\Models\LeaveBalance::where('user_id', $user->id)->first();

        if ($leaveBalance) {
            $leaveBalance->balance = max(0, $leaveBalance->balance - 0.25);
            $leaveBalance->save();
        }
    }

    return back()->with('success', 'Checked in at ' . $in_time . ($status === 'Late' ? ' (Late - 0.25 leave deducted)' : ''));
}

    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = now()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'You must check in first.');
        }

        if ($attendance->out_time) {
            return back()->with('error', 'Already checked out today.');
        }

        $attendance->update(['out_time' => now()->format('H:i')]);

        return back()->with('success', 'Checked out successfully at ' . now()->format('H:i'));
    }

    public function index()
    {
        $user = Auth::user();
        $attendances = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->get();

        return view('attendance.index', compact('attendances'));
    }
}
