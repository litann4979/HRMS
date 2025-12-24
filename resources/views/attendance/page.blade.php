@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="text-xl font-bold mb-4">Attendance Panel</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 mb-3 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-2 mb-3 rounded">{{ session('error') }}</div>
    @endif

    @if(!$attendance)
        <form method="POST" action="{{ route('attendance.checkin') }}">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">✅ Check In</button>
        </form>
    @elseif(!$attendance->out_time)
        <p class="text-gray-700 mt-2">✅ Checked in at: <strong>{{ $attendance->in_time }}</strong></p>
        <form method="POST" action="{{ route('attendance.checkout') }}" class="mt-2">
            @csrf
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">⏳ Check Out</button>
        </form>
    @else
        <p class="text-gray-700">✅ Checked in at: <strong>{{ $attendance->in_time }}</strong>, 
        Checked out at: <strong>{{ $attendance->out_time }}</strong></p>
    @endif

    <a href="{{ route('attendance.index') }}" class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded">
        📄 View My Attendance
    </a>
</div>
@endsection
