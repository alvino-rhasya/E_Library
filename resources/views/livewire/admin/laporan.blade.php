<div class="space-y-6">

    {{-- Header --}}
    <div>
        <p class="text-xs text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Admin Panel</p>
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">Laporan</h2>
    </div>

    {{-- Grafik Peminjaman Per Bulan --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm p-6 transition-colors duration-300">
        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-6">Peminjaman Per Bulan</h3>
        <canvas id="chartPeminjaman" height="100"></canvas>
    </div>

    {{-- Grafik Buku Terpopuler --}}
    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-sm p-6 transition-colors duration-300">
        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-6">Buku Terpopuler</h3>
        <canvas id="chartBuku" height="120"></canvas>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const peminjamanData = @json($peminjamanPerBulan);
    const bukuData = @json($bukuTerpopuler);

    // Detect dark mode
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#9ca3af' : '#6b7280';
    const gridColor = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.05)';
    const lineColor = isDark ? '#60a5fa' : '#1e40af';
    const lineBg = isDark ? 'rgba(96, 165, 250, 0.1)' : 'rgba(30, 64, 175, 0.08)';

    // Grafik Peminjaman Per Bulan
    new Chart(document.getElementById('chartPeminjaman'), {
        type: 'line',
        data: {
            labels: peminjamanData.map(d => d.label),
            datasets: [{
                label: 'Jumlah Peminjaman',
                data: peminjamanData.map(d => d.total),
                borderColor: lineColor,
                backgroundColor: lineBg,
                borderWidth: 2,
                pointBackgroundColor: lineColor,
                pointRadius: 4,
                fill: true,
                tension: 0.4,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: textColor },
                    grid: { color: gridColor },
                },
                x: {
                    grid: { display: false },
                    ticks: { color: textColor },
                }
            }
        }
    });

    // Bar colors for dark/light mode
    const barColors = isDark ? [
        'rgba(96, 165, 250, 0.8)',
        'rgba(96, 165, 250, 0.7)',
        'rgba(96, 165, 250, 0.6)',
        'rgba(96, 165, 250, 0.5)',
        'rgba(96, 165, 250, 0.4)',
        'rgba(96, 165, 250, 0.3)',
        'rgba(96, 165, 250, 0.2)',
    ] : [
        'rgba(30, 64, 175, 0.8)',
        'rgba(30, 64, 175, 0.7)',
        'rgba(30, 64, 175, 0.6)',
        'rgba(30, 64, 175, 0.5)',
        'rgba(30, 64, 175, 0.4)',
        'rgba(30, 64, 175, 0.3)',
        'rgba(30, 64, 175, 0.2)',
    ];

    // Grafik Buku Terpopuler
    new Chart(document.getElementById('chartBuku'), {
        type: 'bar',
        data: {
            labels: bukuData.map(d => d.judul),
            datasets: [{
                label: 'Jumlah Dipinjam',
                data: bukuData.map(d => d.total),
                backgroundColor: barColors,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, color: textColor },
                    grid: { color: gridColor },
                },
                x: {
                    grid: { display: false },
                    ticks: { color: textColor },
                }
            }
        }
    });
</script>
@endpush