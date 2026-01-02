<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mt-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <!-- User Name -->
        <div class="mt-4">
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Admin Checkbox -->
        <div class="mt-4">
            <label for="is_admin" class="inline-flex items-center">
                <input id="is_admin" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="is_admin" value="1" onchange="toggleAdminCode()">
                <span class="ml-2 text-sm text-gray-600">{{ __('Register as Admin') }}</span>
            </label>
        </div>

        <!-- Admin Code (Hidden by default) -->
        <div id="admin_code_section" class="mt-4" style="display: none;">
            <x-input-label for="admin_code" :value="__('Admin Registration Code')" />
            <x-text-input id="admin_code" class="block mt-1 w-full" type="password" name="admin_code" placeholder="Enter admin code" :value="old('admin_code')" />
            <x-input-error :messages="$errors->get('admin_code')" class="mt-2" />
            <p class="text-xs text-gray-500 mt-1">Required to register as admin</p>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        function toggleAdminCode() {
            const checkbox = document.getElementById('is_admin');
            const adminCodeSection = document.getElementById('admin_code_section');
            
            if (checkbox.checked) {
                adminCodeSection.style.display = 'block';
            } else {
                adminCodeSection.style.display = 'none';
            }
        }

        // Check if there were validation errors on page load
        window.addEventListener('load', function() {
            const checkbox = document.getElementById('is_admin');
            const adminCodeSection = document.getElementById('admin_code_section');
            if (checkbox.checked) {
                adminCodeSection.style.display = 'block';
            }
        });
    </script>
</x-guest-layout>
