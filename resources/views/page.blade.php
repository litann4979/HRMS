@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Attendance Panel</h2>

    {{-- Check-in/Check-out Section --}}
    <div class="card mb-4 p-3">
        <h4>Check In / Check Out</h4>

        @if(session('success'))
   <script>
        alert(@json(session('success')));
   </script>
@endif

@if(session('error'))
   <script>
        alert(@json(session('error')));
   </script>
@endif


        @if(!$attendance)
            <form action="{{ route('attendance.checkin') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">Check In</button>
            </form>
        @elseif(!$attendance->out_time)
            <div>✅ Checked in at: <strong>{{ $attendance->in_time }}</strong></div>
            <form action="{{ route('attendance.checkout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-warning">Check Out</button>
            </form>
        @else
            <div class="alert alert-info">
                ✅ Already checked in at <strong>{{ $attendance->in_time }}</strong> and checked out at <strong>{{ $attendance->out_time }}</strong>.
            </div>
        @endif
    </div>

    {{-- View Attendance --}}
    <div class="mb-3">
        <a href="{{ route('attendance.index') }}" class="btn btn-primary">📄 View My Attendance</a>
    </div>

    {{-- HR Only: View All --}}
    @if($user->role === 'hr')
    <div>
        <a href="{{ route('attendance.all') }}" class="btn btn-danger">👥 View All Attendance</a>
    </div>
    @endif
</div>
@endsection
