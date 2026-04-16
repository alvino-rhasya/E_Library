<x-guest-layout>

    <h1 class="text-3xl font-semibold text-gray-800 mb-1">Buat akun</h1>
    <p class="text-sm text-gray-400 mb-8">Daftar untuk mulai meminjam buku.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- Nama --}}
        <div>
            <label for="name" class="block text-xs font-medium uppercase tracking-widest text-gray-400 mb-1.5">
                {{ __('Nama Lengkap') }}
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                required autofocus autocomplete="name"
                placeholder="John Doe"
                class="w-full px-4 py-3 text-sm bg-gray-50 border border-gray-200 rounded-lg text-gray-800 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"/>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-xs font-medium uppercase tracking-widest text-gray-400 mb-1.5">
                {{ __('Email') }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                required autocomplete="username"
                placeholder="you@example.com"
                class="w-full px-4 py-3 text-sm bg-gray-50 border border-gray-200 rounded-lg text-gray-800 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"/>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-xs font-medium uppercase tracking-widest text-gray-400 mb-1.5">
                {{ __('Password') }}
            </label>
            <input id="password" type="password" name="password"
                required autocomplete="new-password"
                placeholder="••••••••"
                class="w-full px-4 py-3 text-sm bg-gray-50 border border-gray-200 rounded-lg text-gray-800 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"/>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Konfirmasi Password --}}
        <div>
            <label for="password_confirmation" class="block text-xs font-medium uppercase tracking-widest text-gray-400 mb-1.5">
                {{ __('Konfirmasi Password') }}
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                required autocomplete="new-password"
                placeholder="••••••••"
                class="w-full px-4 py-3 text-sm bg-gray-50 border border-gray-200 rounded-lg text-gray-800 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"/>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        {{-- Submit --}}
        <button type="submit"
            class="w-full bg-blue-800 hover:bg-blue-900 active:scale-[0.99] text-white text-sm font-medium py-3 rounded-lg tracking-wide transition">
            {{ __('Daftar') }}
        </button>

        {{-- Link Login --}}
        <p class="text-center text-sm text-gray-400">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-500 hover:underline font-medium">
                Masuk di sini
            </a>
        </p>

    </form>

</x-guest-layout>