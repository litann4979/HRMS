<form method="GET" action="{{ route('payroll.report') }}" class="space-x-4 mb-4">
    <input type="month" name="month" value="{{ request('month') }}">
    <input type="text" name="name" placeholder="Employee Name" value="{{ request('name') }}">
    <select name="role">
        <option value="">--Role--</option>
        <option value="hr" {{ request('role') == 'hr' ? 'selected' : '' }}>HR</option>
        <option value="employee" {{ request('role') == 'employee' ? 'selected' : '' }}>Employee</option>
        <option value="intern" {{ request('role') == 'intern' ? 'selected' : '' }}>Intern</option>
    </select>
    <button type="submit">Filter</button>
</form>

<a href="{{ route('payroll.report.export.pdf', request()->query()) }}">Export PDF</a> |
<a href="{{ route('payroll.report.export.excel', request()->query()) }}">Export Excel</a>

<table>
    <thead>
        <tr>
            <th>Name</th><th>Role</th><th>Month</th><th>Base</th><th>Deductions</th><th>Net</th>
        </tr>
    </thead>
    <tbody>
        @foreach($payslips as $p)
        <tr>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->user->role }}</td>
            <td>{{ $p->month }}</td>
            <td>₹{{ $p->base_salary }}</td>
            <td>₹{{ $p->deductions }}</td>
            <td>₹{{ $p->net_salary }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
