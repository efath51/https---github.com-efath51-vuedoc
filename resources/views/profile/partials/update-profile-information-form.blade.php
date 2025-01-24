<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)"
                required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)"
                required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-sm text-gray-800 dark:text-gray-200">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification"
                            class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:text-gray-400 dark:hover:text-gray-100 dark:focus:ring-offset-gray-800">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-600 dark:text-green-400">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        @if ($user->role === 'consumer')
            <div>
                <x-input-label for="full_name" :value="__('Full Name')" />
                <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full" :value="old('full_name', $user->consumer?->full_name)"
                    required />
                <x-input-error class="mt-2" :messages="$errors->get('full_name')" />
            </div>

            <div>
                <x-input-label for="address" :value="__('Address')" />
                <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $user->consumer?->address)"
                    required />
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>

            <div>
                <x-input-label for="phone_number" :value="__('Phone Number')" />
                <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full"
                    :value="old('phone_number', $user->consumer?->phone_number)" required />
                <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
            </div>
        @elseif ($user->role === 'service_provider')
            <div>
                <x-input-label for="full_name" :value="__('Full Name')" />
                <x-text-input id="full_name" name="full_name" type="text" class="mt-1 block w-full"
                    :value="old('full_name', $user->serviceProvider?->full_name)" required />
                <x-input-error class="mt-2" :messages="$errors->get('full_name')" />
            </div>

            <div>
                <x-input-label for="service_type" :value="__('Service Type')" />
                <x-text-input id="service_type" name="service_type" type="text" class="mt-1 block w-full"
                    :value="old('service_type', $user->serviceProvider?->service_type)" required />
                <x-input-error class="mt-2" :messages="$errors->get('service_type')" />
            </div>

            <div>
                <x-input-label for="service_description" :value="__('Service Description')" />
                <textarea id="service_description" name="service_description" class="mt-1 block w-full text-white dark:bg-gray-900"
                    required>{{ old('service_description', $user->serviceProvider?->service_description) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('service_description')" />
            </div>

            <div>
                <x-input-label for="service_location" :value="__('Service Location')" />
                <x-text-input id="service_location" name="service_location" type="text" class="mt-1 block w-full"
                    :value="old('service_location', $user->serviceProvider?->service_location)" required />
                <x-input-error class="mt-2" :messages="$errors->get('service_location')" />
            </div>

            <div>
                <x-input-label for="starting_price" :value="__('Starting Price')" />
                <x-text-input id="starting_price" name="starting_price" type="number" step="0.01"
                    class="mt-1 block w-full" :value="old('starting_price', $user->serviceProvider?->starting_price)" required />
                <x-input-error class="mt-2" :messages="$errors->get('starting_price')" />
            </div>

            <div>
                <x-input-label for="per_hour_charge" :value="__('Per Hour Charge')" />
                <x-text-input id="per_hour_charge" name="per_hour_charge" type="number" step="0.01"
                    class="mt-1 block w-full" :value="old('per_hour_charge', $user->serviceProvider?->per_hour_charge)" />
                <x-input-error class="mt-2" :messages="$errors->get('per_hour_charge')" />
            </div>

            <div>
                <x-input-label for="is_per_hour" :value="__('Is Per Hour Charge?')" />
                <input id="is_per_hour" name="is_per_hour" type="checkbox" class="mt-1"
                    {{ old('is_per_hour', $user->serviceProvider?->is_per_hour) ? 'checked' : '' }} />
            </div>

            <div>
                <x-input-label for="phone_number" :value="__('Phone Number')" />
                <x-text-input id="phone_number" name="phone_number" type="text" class="mt-1 block w-full"
                    :value="old('phone_number', $user->serviceProvider?->phone_number)" required />
                <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
            </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
