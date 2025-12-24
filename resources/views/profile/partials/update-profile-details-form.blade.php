<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and contact details.") }}
        </p>
    </header>

    <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('PUT')

        {{-- Phone Number --}}
        <div>
            <x-input-label for="phone" :value="__('Phone Number')" />
            <x-text-input
                id="phone"
                name="phone"
                type="text"
                class="mt-1 block w-full"
                :value="old('phone', $profile->phone)"
                required
                autocomplete="phone"
            />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        {{-- Address --}}
        <div>
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input
                id="address"
                name="address"
                type="text"
                class="mt-1 block w-full"
                :value="old('address', $profile->address)"
                required
                autocomplete="address"
            />
            <x-input-error class="mt-2" :messages="$errors->get('address')" />
        </div>

        {{-- Designation --}}
        <div>
            <x-input-label for="designation" :value="__('Designation')" />
            <x-text-input
                id="designation"
                name="designation"
                type="text"
                class="mt-1 block w-full"
                :value="old('designation', $profile->designation)"
                required
                autocomplete="designation"
            />
            <x-input-error class="mt-2" :messages="$errors->get('designation')" />
        </div>

       {{-- Date of Birth --}}
<div>
    <x-input-label for="dob" :value="__('Date of Birth')" />
    <x-text-input
        id="dob"
        name="dob"
        type="date"
        class="mt-1 block w-full"
        :value="old('dob', $profile->dob ? \Carbon\Carbon::parse($profile->dob)->format('Y-m-d') : '')"
        required
    />
    <x-input-error class="mt-2" :messages="$errors->get('dob')" />
</div>

        {{-- Submit Button --}}
        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>
