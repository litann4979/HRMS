<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip</title>
    <style>
        body { font-family: DejaVu Sans; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td, th { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Payslip - {{ $payroll->month }}</h2>
    <p><strong>Employee:</strong> {{ $payroll->user->name }}</p>
    <p><strong>Email:</strong> {{ $payroll->user->email }}</p>

    <table>
        <tr><th>Base Salary</th><td>₹{{ $payroll->base_salary }}</td></tr>
        <tr><th>Working Days</th><td>{{ $payroll->working_days }}</td></tr>
        <tr><th>Present</th><td>{{ $payroll->present_days }}</td></tr>
        <tr><th>Late</th><td>{{ $payroll->late_days }}</td></tr>
        <tr><th>Absent</th><td>{{ $payroll->absent_days }}</td></tr>
        <tr><th>Deduction</th><td>₹{{ $payroll->deduction }}</td></tr>
        <tr><th>Net Salary</th><td><strong>₹{{ $payroll->net_salary }}</strong></td></tr>
    </table>
</body>
</html>
