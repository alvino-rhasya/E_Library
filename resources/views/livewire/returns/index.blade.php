<div class="space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <div>
            <p class="text-xs text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Admin Panel</p>
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">🔄 Proses Pengembalian</h2>
        </div>
    </div>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 px-5 py-3 rounded-xl text-sm flex items-center gap-2">
            <svg class="w-5 h-5 text-green-500 dark:text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('message') }}
        </div>
    @endif

    {{-- Search Bar --}}
    <div class="relative">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
        </svg>
        <input wire:model.live.debounce.300ms="search" type="text"
            placeholder="Cari nama peminjam atau judul buku..."
            class="w-full pl-10 pr-4 py-2.5 text-sm bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-200 placeholder-gray-300 dark:placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-900/10 dark:focus:ring-gray-100/10 focus:border-gray-400 dark:focus:border-gray-600 transition"/>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm overflow-hidden transition-colors duration-300">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-gray-100 dark:border-gray-800">
                    <th class="px-5 py-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Peminjam</th>
                    <th class="px-5 py-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Buku</th>
                    <th class="px-5 py-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                    <th class="px-5 py-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                @forelse($loans as $loan)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                        <td class="px-5 py-4">
                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $loan->user->name }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $loan->user->email }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $loan->book->judul }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ $loan->book->penulis }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="{{ $loan->isOverdue() ? 'text-red-600 dark:text-red-400 font-bold' : 'text-sm text-gray-600 dark:text-gray-400' }}">
                                {{ $loan->tanggal_kembali->format('d M Y') }}
                            </span>
                            @if($loan->isOverdue())
                                <span class="inline-flex items-center gap-1 ml-1 text-xs bg-red-50 dark:bg-red-950 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-800 px-2 py-0.5 rounded-full font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Terlambat
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <button wire:click="confirmReturn({{ $loan->id }})"
                                class="inline-flex items-center gap-1.5 text-xs font-medium text-white bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg transition shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Proses Kembali
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-16 text-center">
                            <svg class="w-10 h-10 text-gray-200 dark:text-gray-700 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm text-gray-400 dark:text-gray-500">Tidak ada buku yang perlu dikembalikan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-800">{{ $loans->links() }}</div>
    </div>

    {{-- Modal Konfirmasi + Rating --}}
    @if($showModal && $selectedLoan)
        <div class="fixed inset-0 bg-black/40 dark:bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4" wire:click.self="closeModal">
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all border border-transparent dark:border-gray-800"
                 x-data x-init="$el.classList.add('animate-modal')"
                 style="animation: modalIn 0.3s ease-out forwards;">

                {{-- Modal Header --}}
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-800 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-950/50 dark:to-emerald-950/50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100">Konfirmasi Pengembalian</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Review dan beri rating buku</p>
                            </div>
                        </div>
                        <button wire:click="closeModal" class="text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Modal Body --}}
                <div class="px-6 py-5 space-y-5">

                    {{-- Info Buku --}}
                    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-400 to-purple-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shrink-0">
                                {{ strtoupper(substr($selectedLoan->book->judul, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $selectedLoan->book->judul }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">oleh {{ $selectedLoan->book->penulis }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Peminjam: <span class="font-medium text-gray-600 dark:text-gray-300">{{ $selectedLoan->user->name }}</span></p>
                            </div>
                        </div>
                    </div>

                    {{-- Star Rating --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">Beri Rating Buku</label>
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" wire:click="setRating({{ $i }})"
                                    class="group relative focus:outline-none transition-transform duration-150 hover:scale-110 active:scale-95">
                                    <svg class="w-10 h-10 transition-colors duration-200 cursor-pointer
                                        {{ $i <= $rating ? 'text-amber-400 drop-shadow-sm' : 'text-gray-200 dark:text-gray-700 hover:text-amber-200 dark:hover:text-amber-300/50' }}"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </button>
                            @endfor
                            <span class="ml-3 text-sm font-medium {{ $rating > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-gray-400 dark:text-gray-500' }}">
                                @if($rating === 0)
                                    Belum dinilai
                                @elseif($rating === 1)
                                    Kurang
                                @elseif($rating === 2)
                                    Cukup
                                @elseif($rating === 3)
                                    Baik
                                @elseif($rating === 4)
                                    Sangat Baik
                                @elseif($rating === 5)
                                    Luar Biasa!
                                @endif
                            </span>
                        </div>
                    </div>

                    {{-- Review (Opsional) --}}
                    <div>
                        <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1.5">Ulasan <span class="text-gray-300 dark:text-gray-600">(Opsional)</span></label>
                        <textarea wire:model="review" rows="3"
                            placeholder="Tulis ulasan tentang buku ini..."
                            class="w-full px-3 py-2.5 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-200 placeholder-gray-300 dark:placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-900/10 dark:focus:ring-gray-100/10 focus:border-gray-400 dark:focus:border-gray-600 transition resize-none"></textarea>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-100 dark:border-gray-800 flex justify-end gap-2">
                    <button wire:click="closeModal"
                        class="px-4 py-2.5 text-sm text-gray-600 dark:text-gray-400 bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700 rounded-xl transition">
                        Batal
                    </button>
                    <button wire:click="processReturn"
                        class="px-5 py-2.5 text-sm font-medium text-white bg-green-600 hover:bg-green-700 rounded-xl transition shadow-sm flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Ya, Terima Buku
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>

@push('scripts')
<style>
    @keyframes modalIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
</style>
@endpush