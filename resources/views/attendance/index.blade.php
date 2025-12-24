@extends('layouts.app')

@section('content')
<div class="container">
    
    <h4>Your Attendance History</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Check in</th>
                <th>Check out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $a)
                <tr>
                    <td>{{ $a->date }}</td>
                    <td>{{ $a->in_time }}</td>
                    <td>{{ $a->out_time }}</td>
                    <td>{{ $a->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
