<div class="space-y-6">

    {{-- Header --}}
    <div>
        <p class="text-xs text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Akun Saya</p>
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">Profil</h2>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="flex items-center gap-3 bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 text-sm px-4 py-3 rounded-xl">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('message') }}
        </div>
    @endif

    {{-- Info Profil --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm p-6 transition-colors duration-300">
        <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100 dark:border-gray-800">
            <div class="w-14 h-14 rounded-full bg-blue-900 dark:bg-blue-800 flex items-center justify-center text-white text-xl font-semibold flex-shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="font-semibold text-gray-800 dark:text-gray-100">{{ Auth::user()->name }}</p>
                <p class="text-sm text-gray-400 dark:text-gray-500">{{ Auth::user()->email }}</p>
                <span class="inline-block mt-1 text-xs px-2.5 py-0.5 rounded-full bg-blue-50 dark:bg-blue-950 text-blue-700 dark:text-blue-400 border border-blue-200 dark:border-blue-800 font-medium">
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>
        </div>

        {{-- Form Edit Profil --}}
        <form wire:submit.prevent="updateProfile" class="space-y-4">
            <div>
                <label class="block text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-1.5">Nama Lengkap</label>
                <input type="text" wire:model="name"
                    class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-500 focus:border-transparent transition"/>
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div>
                <label class="block text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-1.5">Email</label>
                <input type="email" wire:model="email"
                    class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-500 focus:border-transparent transition"/>
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-5 py-2.5 text-sm font-medium text-white bg-blue-800 dark:bg-blue-600 hover:bg-blue-900 dark:hover:bg-blue-700 rounded-xl transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Ganti Password --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm p-6 transition-colors duration-300">
        <button wire:click="$toggle('showPasswordForm')"
            class="flex items-center justify-between w-full text-left">
            <div>
                <p class="font-semibold text-gray-800 dark:text-gray-100 text-sm">Ganti Password</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Pastikan password baru minimal 8 karakter</p>
            </div>
            <svg class="w-5 h-5 text-gray-400 dark:text-gray-500 transition-transform {{ $showPasswordForm ? 'rotate-180' : '' }}"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        @if ($showPasswordForm)
            <form wire:submit.prevent="updatePassword" class="space-y-4 mt-6 pt-6 border-t border-gray-100 dark:border-gray-800">
                <div>
                    <label class="block text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-1.5">Password Saat Ini</label>
                    <input type="password" wire:model="currentPassword"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-200 placeholder-gray-300 dark:placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-500 focus:border-transparent transition"/>
                    <x-input-error :messages="$errors->get('currentPassword')" class="mt-1" />
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-1.5">Password Baru</label>
                    <input type="password" wire:model="newPassword"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-200 placeholder-gray-300 dark:placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-500 focus:border-transparent transition"/>
                    <x-input-error :messages="$errors->get('newPassword')" class="mt-1" />
                </div>

                <div>
                    <label class="block text-xs font-medium uppercase tracking-widest text-gray-400 dark:text-gray-500 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" wire:model="newPasswordConfirmation"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-200 placeholder-gray-300 dark:placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-blue-500 focus:border-transparent transition"/>
                    <x-input-error :messages="$errors->get('newPasswordConfirmation')" class="mt-1" />
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-800 dark:bg-blue-600 hover:bg-blue-900 dark:hover:bg-blue-700 rounded-xl transition">
                        Perbarui Password
                    </button>
                </div>
            </form>
        @endif
    </div>

</div>