<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Username or Email Address -->
        <div>
            <x-input-label for="login" :value="__('Username atau Email')" />
            <x-text-input id="login" class="block mt-1 w-full focus:border-[#0a5c36] focus:ring-[#0a5c36]" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full focus:border-[#0a5c36] focus:ring-[#0a5c36]"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#0a5c36] focus:ring-[#0a5c36] dark:bg-gray-800 dark:border-gray-700 shadow-sm" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400 font-semibold">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="w-full inline-flex items-center justify-center px-6 py-2.5 bg-[#0a5c36] hover:bg-[#074629] text-white font-bold text-sm rounded-lg shadow-md hover:shadow-lg transition duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-[#0a5c36] focus:ring-offset-2">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</x-guest-layout>
