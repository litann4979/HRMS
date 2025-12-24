<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; }
        .details { margin-top: 30px; }
    </style>
</head>
<body>
    <h2>Payslip for {{ $payslip->user->name }} - {{ $payslip->month }}</h2>
    <div class="details">
        <p><strong>Base Salary:</strong> Rs {{ number_format($payslip->base_salary, 2) }}</p>
<p><strong>Deductions:</strong> Rs {{ number_format($payslip->deductions ?? 0, 2) }}</p>
<p><strong>Net Salary:</strong> Rs {{ number_format($payslip->net_salary, 2) }}</p>
    </div>
</body>
</html>
