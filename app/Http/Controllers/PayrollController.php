<?php

namespace App\Http\Controllers;

use App\Models\Payslip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class PayrollController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $payrolls = $user->role === 'hr'
            ? Payroll::with('user')->latest()->get()
            : Payroll::where('user_id', $user->id)->latest()->get();

        return view('payroll.index', compact('payrolls'));
    }

    public function generate()
    {
        return view('payroll.generate');
    }

    public function downloadPDF($id)
{
    $payroll = Payroll::with('user')->findOrFail($id);

    $pdf = Pdf::loadView('payroll.payslip', compact('payroll'));
    return $pdf->download('Payroll_' . $payroll->user->name . '_' . $payroll->month . '.pdf');
}

public function downloadPayslipPDF($userId, $month)
{
    if (!$month) {
        abort(400, 'Month is required.');
    }

    $payslip = Payroll::with('user')
        ->where('user_id', $userId)
        ->where('month', $month)
        ->firstOrFail();

    $pdf = PDF::loadView('payroll.single_payslip_pdf', compact('payslip'));

    return $pdf->download("Payslip_{$payslip->user->name}_{$month}.pdf");
}


public function store(Request $request)
{
    $request->validate([
        'month' => 'required|date_format:Y-m',
    ]);

    $month = Carbon::parse($request->month);
    $startDate = $month->copy()->startOfMonth();   // 2025-06-01
    $endDate = $month->copy()->endOfMonth();       // 2025-06-30

    $users = User::whereIn('role', ['employee', 'intern'])->get();

    foreach ($users as $user) {
        // Skip if already exists
        if (Payroll::where('user_id', $user->id)->where('month', $month->format('Y-m'))->exists()) {
            continue;
        }

        // Set salary by role
        $baseSalary = $user->role === 'intern' ? 15000 : 30000;

        // ✅ FIXED: get attendance within correct range
        $attendances = Attendance::where('user_id', $user->id)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        // ✅ Count by status
        $presentDays = $attendances->where('status', 'Present')->count();
        $lateDays = $attendances->where('status', 'Late')->count();
        $absentDays = $attendances->where('status', 'Absent')->count();

        $workingDays = $presentDays + $lateDays + $absentDays;

       $penaltyUnits = ($lateDays + $absentDays) * 0.25;
$leaveBalance = $user->role === 'intern' ? 5 : 10;
$excessUnits = max(0, $penaltyUnits - $leaveBalance);

// FIXED DEDUCTION ₹50 per excess unit
$deduction = round($excessUnits * 50, 2);

// Final salary
$netSalary = round($baseSalary - $deduction, 2);

        // Save payroll
        Payroll::create([
            'user_id' => $user->id,
            'month' => $month->format('Y-m'),
            'base_salary' => $baseSalary,
            'working_days' => $workingDays,
            'present_days' => $presentDays,
            'late_days' => $lateDays,
            'absent_days' => $absentDays,
            'deduction' => round($deduction, 2),
            'net_salary' => $netSalary,
        ]);

        // ✅ Automatically generate Payslip record
        Payslip::updateOrCreate(
            ['user_id' => $user->id, 'month' => $month->format('Y-m')],
            [
                'base_salary' => $baseSalary,
                'total_absents' => $absentDays,
                'total_lates' => $lateDays,
                'deductions' => $deduction,
                'net_salary' => $netSalary,
            ]
        );
    }
    
    return redirect()->route('payroll.index')->with('success', 'Payroll generated successfully!');
}





public function payslipIndex()
{
    $user = auth()->user();
    $query = Payslip::with('user');

    if ($user->role !== 'hr') {
        $query->where('user_id', $user->id);
    }

    $payslips = $query->orderBy('month', 'desc')->get();

    return view('payroll.payslip_list', compact('payslips'));
}



}
