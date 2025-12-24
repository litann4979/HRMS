@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Users' Attendance (HR View)</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Role</th>
                <th>Date</th>
                <th>In Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $a)
                <tr>
                    <td>{{ $a->user->name }}</td>
                    <td>{{ $a->user->role }}</td>
                    <td>{{ $a->date }}</td>
                    <td>{{ $a->in_time }}</td>
                    <td>{{ $a->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
