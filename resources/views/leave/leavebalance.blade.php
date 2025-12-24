@extends('layouts.app')

@section('content')
{{-- Leave Balance Section --}}
<div class="mt-5 p-4 bg-green-100 rounded shadow">
    <h2 class="text-lg font-bold mb-4">🧾 Leave Balance</h2>

    @php
        $leaveBalance = Auth::user()->leaveBalance;
    @endphp

    @if($leaveBalance)
        <p class="text-gray-800 text-xl">
            Current Leave Balance: <strong>{{ $leaveBalance->balance }}</strong> days
        </p>
    @else
        <p class="text-red-600">No leave balance record found.</p>
    @endif
</div>
