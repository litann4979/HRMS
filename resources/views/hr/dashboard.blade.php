@extends('layouts.app')

@section('content')
<div class="container">
    <h1>HR Dashboard</h1>
    <p>Welcome, {{ Auth::user()->name }}!</p>

    {{-- Attendance Section --}}
    <div class="mt-5 p-4 bg-gray-100 rounded shadow">
        <h2 class="text-lg font-bold mb-4">📅 Attendance</h2>

        @php
            $user = auth()->user();
            $today = now()->toDateString();
            $attendance = \App\Models\Attendance::where('user_id', $user->id)
                            ->where('date', $today)
                            ->first();
        @endphp

        {{-- Check-in / Check-out Buttons --}}
        @if(!$attendance)
            <form action="{{ route('attendance.checkin') }}" method="POST" class="mb-2">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded">
                    ✅ Check In
                </button>
            </form>
        @elseif(!$attendance->out_time)
            <div class="mb-2 text-gray-700">
                ✅ Checked in at: <strong>{{ $attendance->in_time }}</strong>
            </div>
            <form action="{{ route('attendance.checkout') }}" method="POST" class="mb-2">
                @csrf
                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded">
                    ⏳ Check Out
                </button>
            </form>
        @else
            <div class="mb-2 text-gray-700">
                ✅ You have already checked in at <strong>{{ $attendance->in_time }}</strong>  
                and checked out at <strong>{{ $attendance->out_time }}</strong>.
            </div>
        @endif

        {{-- View My Attendance --}}
        <a href="{{ route('attendance.index') }}" class="inline-block mt-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
            📄 View My Attendance
        </a>

        {{-- View All Attendance (HR Only) --}}
        @if(auth()->user()->role === 'hr')
            <a href="{{ route('attendance.all') }}" class="inline-block mt-3 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded">
                👥 View All Attendance
            </a>
        @endif
    </div>


    
</div>
@endsection
