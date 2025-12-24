@extends('layouts.app')

@section('content')
<div class="p-4">
    <h2 class="text-xl font-bold mb-4">Payslip History</h2>
    <table class="table-auto w-full border">

    
        <thead>
            <tr class="bg-gray-200">
                <th>User</th>
                <th>Month</th>
                <th>Base Salary</th>
                <th>Deductions</th>
                <th>Net Salary</th>
                <th>Download</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payslips as $p)
            <tr class="border-t">
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->month }}</td>
                <td>₹{{ $p->base_salary }}</td>
                <td>₹{{ $p->deductions }}</td>
                <td>₹{{ $p->net_salary }}</td>
                <td>
                    <a href="{{ route('payslip.pdf', [$p->user_id, $p->month]) }}"
                       class="text-blue-600 hover:underline">Download PDF</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
