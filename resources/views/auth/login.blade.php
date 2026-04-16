<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <h1 class="text-3xl font-semibold text-gray-800 mb-2">Welcome back</h1>
    <p class="text-sm text-gray-400 mb-8">Enter your credentials to access your account.</p>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-medium uppercase tracking-widest text-gray-400 mb-1.5">
                {{ __('Email address') }}
            </label>
            <input
                id="email" type="email" name="email"
                value="{{ old('email') }}"
                required autofocus autocomplete="username"
                placeholder="you@example.com"
                class="w-full px-4 py-3 text-sm bg-white border border-gray-200 rounded-lg text-gray-800 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-xs font-medium uppercase tracking-widest text-gray-400 mb-1.5">
                {{ __('Password') }}
            </label>
            <input
                id="password" type="password" name="password"
                required autocomplete="current-password"
                placeholder="••••••••"
                class="w-full px-4 py-3 text-sm bg-white border border-gray-200 rounded-lg text-gray-800 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Remember Me & Forgot Password --}}
        <div class="flex items-center justify-between">
            <label for="remember_me" class="flex items-center gap-2 text-sm text-gray-500 cursor-pointer">
                <input
                    id="remember_me" type="checkbox" name="remember"
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-400"
                />
                {{ __('Remember me') }}
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-blue-500 hover:text-blue-700 hover:underline transition">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="w-full bg-blue-800 hover:bg-blue-900 active:scale-[0.99] text-white text-sm font-medium py-3 rounded-lg tracking-wide transition"
        >
            {{ __('Log in') }}
        </button>

        <p class="text-center text-sm text-gray-400 mt-4">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-blue-500 hover:underline font-medium">
                Daftar sekarang
            </a>
        </p>    

    </form>
</x-guest-layout>