@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-6 p-4 bg-white shadow rounded-lg">
    <h2 class="text-xl font-semibold mb-4">My Leave Requests</h2>

    <table class="w-full text-sm text-left border">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2">Leave Type</th>
                <th class="px-4 py-2">From</th>
                <th class="px-4 py-2">To</th>
                <th class="px-4 py-2">Reason</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Applied At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $leave->type }}</td>
                    <td class="px-4 py-2">{{ $leave->from_date }}</td>
                    <td class="px-4 py-2">{{ $leave->to_date }}</td>
                    <td class="px-4 py-2">{{ $leave->reason }}</td>
                    <td class="px-4 py-2">
                        @if($leave->status == 'Approved')
                            <span class="text-green-600 font-medium">{{ $leave->status }}</span>
                        @elseif($leave->status == 'Rejected')
                            <span class="text-red-600 font-medium">{{ $leave->status }}</span>
                        @else
                            <span class="text-yellow-600 font-medium">{{ $leave->status }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-2">{{ $leave->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
