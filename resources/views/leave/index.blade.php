@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-6 p-4 bg-white shadow rounded-lg">
    <h2 class="text-xl font-semibold mb-4">All Leave Requests</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full text-sm text-left border">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2">Employee</th>
                <th class="px-4 py-2">Type</th>
                <th class="px-4 py-2">From</th>
                <th class="px-4 py-2">To</th>
                <th class="px-4 py-2">Reason</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Applied At</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leaves as $leave)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $leave->user->name }}</td>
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
                    <td class="px-4 py-2">
                        @if($leave->status == 'Pending')
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('leave.approve', $leave->id) }}">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:underline">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('leave.reject', $leave->id) }}">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:underline">Reject</button>
                                </form>
                            </div>
                        @else
                            <span class="text-gray-500 italic">No Action</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
