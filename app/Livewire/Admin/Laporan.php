<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Loan;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class Laporan extends Component
{
    public array $peminjamanPerBulan = [];
    public array $bukuTerpopuler = [];

    public function mount()
    {
        // Peminjaman per bulan (12 bulan terakhir)
        $data = Loan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('YEAR(created_at) as tahun'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        $bulanLabel = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];

        $this->peminjamanPerBulan = $data->map(fn($d) => [
            'label' => $bulanLabel[$d->bulan - 1] . ' ' . $d->tahun,
            'total' => $d->total,
        ])->toArray();

        // Buku terpopuler (top 7)
        $this->bukuTerpopuler = Loan::select('book_id', DB::raw('COUNT(*) as total'))
            ->with('book:id,judul')
            ->groupBy('book_id')
            ->orderByDesc('total')
            ->limit(7)
            ->get()
            ->map(fn($d) => [
                'judul' => $d->book?->judul ?? 'Unknown',
                'total' => $d->total,
            ])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.admin.laporan')
            ->layout('layouts.app');
    }
}