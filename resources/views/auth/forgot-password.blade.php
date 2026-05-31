<x-guest-layout>
    
        <div class="w-full max-w-md bg-white rounded-lg p-8">

            <!-- Title -->
            <div class="text-center mb-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    Password Assistance
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    IT Inventory Management System
                </p>
            </div>

            <!-- Info Message -->
            <div class="mb-4 text-sm text-gray-600 bg-gray-50 border border-gray-200 rounded-md p-4">
                <p>
                    For security reasons, password resets are handled by the system administrator.
                </p>
                <p class="mt-2">
                    Please contact the administrator directly at:
                </p>
                <p class="mt-1 font-medium text-indigo-600">
                    admin@company.com
                </p>
            </div>

            <!-- Optional: keep Laravel reset flow -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Your Email Address')" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="flex justify-end">
                    <x-primary-button>
                        Request Reset Link
                    </x-primary-button>
                </div>
            </form>

        </div>
   
</x-guest-layout>
