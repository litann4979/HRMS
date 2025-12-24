@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded-lg mt-6">
    <h2 class="text-xl font-semibold mb-4">Apply for Leave</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong class="font-bold">Whoops!</strong> There were some problems with your input:
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('leave.store') }}" method="POST" class="space-y-4">
        @csrf

        {{-- Leave Type --}}
        <div>
            <label for="type" class="block font-medium">Leave Type</label>
            <select name="type" id="type" required class="w-full border border-gray-300 rounded px-3 py-2 mt-1">
                <option value="">Select Leave Type</option>
                <option value="Sick" {{ old('type') == 'Sick' ? 'selected' : '' }}>Sick Leave</option>
                <option value="Casual" {{ old('type') == 'Casual' ? 'selected' : '' }}>Casual Leave</option>
                <option value="Earned" {{ old('type') == 'Earned' ? 'selected' : '' }}>Earned Leave</option>
            </select>
            @error('type')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- From Date --}}
        <div>
            <label for="from_date" class="block font-medium">From Date</label>
            <input type="date" name="from_date" value="{{ old('from_date') }}" class="w-full border border-gray-300 rounded px-3 py-2 mt-1" required>
            @error('from_date')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- To Date --}}
        <div>
            <label for="to_date" class="block font-medium">To Date</label>
            <input type="date" name="to_date" value="{{ old('to_date') }}" class="w-full border border-gray-300 rounded px-3 py-2 mt-1" required>
            @error('to_date')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Reason --}}
        <div>
            <label for="reason" class="block font-medium">Reason</label>
            <textarea name="reason" rows="3" class="w-full border border-gray-300 rounded px-3 py-2 mt-1">{{ old('reason') }}</textarea>
            @error('reason')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded hover:bg-blue-700">
            Submit Leave Request
        </button>
    </form>
</div>
@endsection
