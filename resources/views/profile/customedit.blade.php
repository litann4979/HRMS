@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Page Heading --}}
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-200 leading-tight mb-6">
                {{ __('Profile') }}
            </h2>

            {{-- Flash Messages --}}
            @foreach (['success' => 'green', 'error' => 'red'] as $msg => $color)
                @if (session($msg))
                    <div class="bg-{{ $color }}-100 border border-{{ $color }}-400 text-{{ $color }}-700 px-4 py-3 rounded relative">
                        <strong class="font-bold">{{ ucfirst($msg) }}!</strong>
                        <span class="block sm:inline">{{ session($msg) }}</span>
                    </div>
                @endif
            @endforeach

            {{-- Update Forms --}}
            <x-section>
                @include('profile.partials.update-profile-information-form')
            </x-section>

            <x-section>
                @include('profile.partials.update-profile-details-form')
            </x-section>

            <x-section>
                @include('profile.partials.update-password-form')
            </x-section>

            <x-section>
                @include('profile.partials.delete-user-form')
            </x-section>

        </div>
    </div>
@endsection
