@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Payroll Records</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                @if(auth()->user()->role === 'hr')
                <th>Employee</th>
                @endif
                <th>Month</th>
                <th>Base Salary</th>
                <th>Present</th>
                <th>Late</th>
                <th>Absent</th>
                <th>Deduction</th>
                <th>Net Salary</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payrolls as $payroll)
                <tr>
                    @if(auth()->user()->role === 'hr')
                    <td>{{ $payroll->user->name }}</td>
                    @endif
                    <td>{{ \Carbon\Carbon::createFromFormat('Y-m', $payroll->month)->format('F Y') }}</td>
                    <td>₹{{ $payroll->base_salary }}</td>
                    <td>{{ $payroll->present_days }}</td>
                    <td>{{ $payroll->late_days }}</td>
                    <td>{{ $payroll->absent_days }}</td>
                    <td>₹{{ $payroll->deduction }}</td>
                    <td><strong>₹{{ $payroll->net_salary }}</strong></td>

                    
           @if(auth()->user()->role !== 'hr')
          <td><a href="{{ route('payroll.pdf', $payroll->id) }}" class="btn btn-sm btn-secondary">Download PDF</a></td>
          @endif
                </tr>
            @empty
                <tr>
                    <td colspan="8">No payroll records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>


</div>
@endsection
