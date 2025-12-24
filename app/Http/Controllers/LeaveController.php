<?php

namespace App\Http\Controllers;

use App\Models\LeaveBalance;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;


class LeaveController extends Controller
{
    // Show form to apply for leave
    public function create()
    {
        return view('leave.apply');
    }
    public function leavebalance(){
         return view('leave.leavebalance');
    }

    // Store leave application
public function store(Request $request)
{
    $request->validate([
        'type' => 'required',
        'from_date' =>[ 'required',
        'date',
        'after_or_equal:today',
        function ($attribute,$value,$fail) use ($request){
            if(Carbon::parse($value)->gt(now()->addDays(90))){
                $fail('You can only apply for leave up to 90 days in advance.');
            }
        }],
        'to_date' => ['required',
        'date',
        'after_or_equal:from_date',
         function ($attribute,$value,$fail) use ($request){
            if(Carbon::parse($value)->gt(now()->addDays(90))){
                $fail('You can only apply for leave up to 90 days in advance.');
            }
        }],
        'reason' => 'required|string|max:1000',
    ]);

    // 1. Get all days in range
    $period = CarbonPeriod::create($request->from_date, $request->to_date);

    // 2. Count only weekdays (Mon–Fri)
    $workingDays = collect();

    foreach ($period as $date) {
        if (!$date->isWeekend()) {
            $workingDays->push($date->toDateString());
        }
    }

    // 3. If no working days found, it's invalid
    if ($workingDays->isEmpty()) {
        return redirect()->back()->withErrors(['from_date' => 'Selected range includes only holidays. Please choose working days.']);
    }


    Leave::create([
        'user_id' => Auth::id(),
        'type' => $request->type,
        'from_date' => $request->from_date,
        'to_date' => $request->to_date,
        'reason' => $request->reason,
        'status' => 'Pending',
    ]);

    return redirect()->route('leave.apply')->with('success', 'Leave request submitted.');
}

    // View current user's leaves
    public function myLeaves()
    {
        $leaves = Leave::where('user_id', Auth::id())->latest()->get();
        return view('leave.my_leaves', compact('leaves'));
    }

    // HR: View all leave requests
    public function index()
    {
        $leaves = Leave::with('user')->latest()->get();
        return view('leave.index', compact('leaves'));
    }

    // HR: Approve leave
 
public function approve($id)
{
    $leave = Leave::findOrFail($id);

    // Calculate working days again
    $period = CarbonPeriod::create($leave->from_date, $leave->to_date);
    $workingDays = collect();

    foreach ($period as $date) {
        if (!$date->isWeekend()) {
            $workingDays->push($date->toDateString());
        }
    }

    // Deduct from LeaveBalance
    $balance = LeaveBalance::where('user_id', $leave->user_id)->first();
    $balance->balance -= $workingDays->count()*0.25; // 0.25 per working day
    $balance->save();

    // Update leave status
    $leave->update(['status' => 'Approved']);

    return back()->with('success', 'Leave approved. Leave balance updated.');
}
    // HR: Reject leave
    public function reject($id)
    {
        $leave = Leave::findOrFail($id);
        $leave->update(['status' => 'Rejected']);

        return back()->with('success', 'Leave rejected.');
    }
}
