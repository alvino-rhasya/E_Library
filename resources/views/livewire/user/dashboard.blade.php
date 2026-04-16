<div class="p-6 space-y-6">

    {{-- Banner Atas --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-blue-900 to-blue-700 dark:from-blue-950 dark:to-blue-900 rounded-2xl p-8 shadow-sm">
        <div class="relative z-10">
            <p class="text-blue-300 dark:text-blue-400 text-sm uppercase tracking-widest mb-1">Selamat datang</p>
            <h2 class="text-white text-2xl font-semibold">Halo, {{ auth()->user()->name }} 👋</h2>
            <div class="mt-4 inline-flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3">
                <div class="w-10 h-10 rounded-lg bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white/60 text-xs">Sedang dipinjam</p>
                    <p class="text-white font-semibold text-lg leading-tight">{{ $bukuDipinjam }} buku</p>
                </div>
            </div>
        </div>
        <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white/5"></div>
        <div class="absolute -right-4 -bottom-8 w-32 h-32 rounded-full bg-white/5"></div>
    </div>

    {{-- Tabel Riwayat --}}
    <div>
        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-3">Riwayat Peminjaman Terakhir</h3>
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800 overflow-hidden transition-colors duration-300">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-100 dark:border-gray-800">
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Buku</th>
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                        <th class="px-5 py-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @forelse ($riwayatPeminjaman as $loan)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-400 dark:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                {{-- FIX: ganti $loan->buku->judul jadi $loan->book?->judul --}}
                                <span class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $loan->book?->judul ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-sm text-gray-500 dark:text-gray-400">
                            {{-- FIX: pakai Carbon::parse agar tidak error --}}
                            {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                {{ $loan->status == 'dipinjam'
                                    ? 'bg-amber-50 dark:bg-amber-950 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800'
                                    : 'bg-green-50 dark:bg-green-950 text-green-700 dark:text-green-400 border border-green-200 dark:border-green-800' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-1.5
                                    {{ $loan->status == 'dipinjam' ? 'bg-amber-500' : 'bg-green-500' }}">
                                </span>
                                {{ ucfirst($loan->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-12 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-10 h-10 text-gray-200 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <p class="text-sm text-gray-400 dark:text-gray-500">Belum ada riwayat peminjaman.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>