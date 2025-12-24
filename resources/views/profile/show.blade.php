@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">

                {{-- Success/Error Messages --}}
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('info'))
                    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Info!</strong>
                        <span class="block sm:inline">{{ session('info') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <h3 class="text-2xl font-bold mb-6">{{ __('Profile Details') }}</h3>

                {{-- Profile Photo --}}
                @if ($profile->photo)
                    <div class="mb-6 flex justify-center">
                        <img src="{{ asset('storage/profile_photos/' . $profile->photo) }}" alt="Profile Photo" class="h-32 w-32 rounded-full object-cover border border-gray-300 dark:border-gray-700">
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                    <div>
                        <p class="font-semibold text-gray-600 dark:text-gray-400">{{ __('Name:') }}</p>
                        <p class="text-lg">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-600 dark:text-gray-400">{{ __('Email:') }}</p>
                        <p class="text-lg">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-600 dark:text-gray-400">{{ __('Phone Number:') }}</p>
                        <p class="text-lg">{{ $profile->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-600 dark:text-gray-400">{{ __('Address:') }}</p>
                        <p class="text-lg">{{ $profile->address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-600 dark:text-gray-400">{{ __('Designation:') }}</p>
                        <p class="text-lg">{{ $profile->designation ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-600 dark:text-gray-400">{{ __('Date of Birth:') }}</p>
                        <p class="text-lg">{{ $profile->dob ? \Carbon\Carbon::parse($profile->dob)->format('F d, Y') : 'N/A' }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('profile.customedit') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        {{ __('Edit Profile') }}
                    </a>

                    <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your account?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            {{ __('Delete Account') }}
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
