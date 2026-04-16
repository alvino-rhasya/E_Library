<?php

namespace App\Livewire\User;

use Livewire\Component;
use App\Models\Loan;

class Dashboard extends Component
{
    public int $bukuDipinjam = 0;
    public $riwayatPeminjaman;
    
    public function mount():void
    {
        $user =auth()->user();

        // hitung buku yang sedang dipinjam
        $this->bukuDipinjam = Loan::where('user_id', $user->id)
        ->where('status', 'dipinjam')->count();
        
        // ambil 5 riwayat peminjaman terakhir
        $this->riwayatPeminjaman = Loan::with('book')
        ->where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    }
    public function render()
    {
        return view('livewire.user.dashboard');
    }
}
