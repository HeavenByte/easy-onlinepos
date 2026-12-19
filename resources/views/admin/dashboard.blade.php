@extends('layouts.admin')
@section('title', 'Dashboard Overview')
@section('subtitle', 'Selamat datang kembali! Ringkasan performa toko komputer kamu.')

@section('content')
@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    $arrow = function ($pct) {
        if ($pct === null) return ['—', 'text-slate-400'];
        return $pct >= 0 ? ['↑ ' . $pct . '%', 'text-emerald-600'] : ['↓ ' . abs($pct) . '%', 'text-red-500'];
    };
    [$revTxt] = $arrow($changes['revenue']);
    [$ordTxt, $ordCls] = $arrow($changes['orders']);

    $statusMap = [
        'pending'   => ['Menunggu', 'bg-amber-50 text-amber-700'],
        'paid'      => ['Dibayar', 'bg-sky-50 text-sky-700'],
        'shipped'   => ['Dikirim', 'bg-indigo-50 text-indigo-700'],
        'completed' => ['Selesai', 'bg-emerald-50 text-emerald-700'],
        'cancelled' => ['Batal', 'bg-red-50 text-red-600'],
    ];

    $palette  = ['#059669', '#10b981', '#34d399', '#6ee7b7', '#a7f3d0'];
    $catTotal = $categorySales->sum('total');
@endphp

<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.products.create') }}"
       class="rounded-full bg-orange-500 px-5 py-2 text-sm font-medium text-white shadow-sm hover:bg-orange-600">
        + Tambah Produk
    </a>
</div>

{{-- Kartu statistik --}}
<div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
    <div class="rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 p-4 text-white shadow-sm sm:p-5">
        <div class="text-xs text-white/80 sm:text-sm">Total Pendapatan</div>
        <div class="mt-2 truncate text-lg font-bold sm:text-2xl">{{ $rp($totals['revenue']) }}</div>
        <div class="mt-1 text-xs text-white/90">{{ $revTxt }} <span class="text-white/70">minggu ini</span></div>
        <div class="relative mt-2 h-10">
            <canvas id="sparkRevenue" data-values='@json($sales['week']['values'])'></canvas>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5">
        <div class="text-xs text-slate-500 sm:text-sm">Total Pesanan</div>
        <div class="mt-2 text-lg font-bold sm:text-2xl">{{ number_format($totals['orders'], 0, ',', '.') }}</div>
        <div class="mt-1 text-xs {{ $ordCls }}">{{ $ordTxt }} <span class="text-slate-400">minggu ini</span></div>
        <div class="relative mt-2 h-10">
            <canvas id="sparkOrders" data-values='@json($orderSpark['values'])'></canvas>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5">
        <div class="text-xs text-slate-500 sm:text-sm">Total Produk</div>
        <div class="mt-2 text-lg font-bold sm:text-2xl">{{ number_format($totals['products'], 0, ',', '.') }}</div>
        <div class="mt-1 text-xs text-slate-500">{{ $totals['active_products'] }} aktif</div>
        <div class="mt-1 text-xs {{ $totals['low_stock'] > 0 ? 'font-medium text-orange-500' : 'text-slate-400' }}">
            {{ $totals['low_stock'] }} stok menipis
        </div>
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5">
        <div class="text-xs text-slate-500 sm:text-sm">Pelanggan</div>
        <div class="mt-2 text-lg font-bold sm:text-2xl">{{ number_format($totals['customers'], 0, ',', '.') }}</div>
        <div class="mt-1 text-xs text-emerald-600">+{{ $newCustomers }} <span class="text-slate-400">minggu ini</span></div>
    </div>
</div>

{{-- Grafik penjualan + donat kategori --}}
<div class="mt-4 grid gap-4 lg:grid-cols-5">
    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 lg:col-span-3">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h3 class="font-semibold">Penjualan</h3>
                <div id="salesTotal" class="mt-1 text-2xl font-bold">{{ $rp($salesTotals['week']) }}</div>
            </div>
            <div class="flex rounded-full bg-slate-100 p-1 text-xs">
                <button type="button" data-range="week" class="range-btn rounded-full bg-white px-3 py-1 font-medium shadow-sm">7 hari</button>
                <button type="button" data-range="month" class="range-btn rounded-full px-3 py-1 font-medium text-slate-500">30 hari</button>
            </div>
        </div>
        <div class="relative mt-4 h-64">
            <canvas id="salesChart"
                    data-week='@json($sales['week'])'
                    data-month='@json($sales['month'])'
                    data-totals='@json($salesTotals)'></canvas>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 lg:col-span-2">
        <h3 class="font-semibold">Penjualan per Kategori</h3>
        <p class="text-xs text-slate-500">30 hari terakhir</p>

        @if ($categorySales->isNotEmpty())
            <div class="relative mx-auto mt-4 h-44 w-44">
                <canvas id="categoryChart"
                        data-labels='@json($categorySales->pluck('name'))'
                        data-values='@json($categorySales->pluck('total')->map(fn ($v) => (int) $v))'></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                    <div class="text-[10px] text-slate-500">Total</div>
                    <div class="text-xs font-bold">{{ $rp($catTotal) }}</div>
                </div>
            </div>

            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($categorySales as $i => $c)
                    <li class="flex items-center justify-between gap-2">
                        <span class="flex min-w-0 items-center gap-2">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $palette[$i] }}"></span>
                            <span class="truncate">{{ $c->name }}</span>
                        </span>
                        <span class="shrink-0 text-xs text-slate-500">
                            {{ $catTotal > 0 ? round($c->total / $catTotal * 100) : 0 }}%
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="py-16 text-center text-sm text-slate-500">Belum ada penjualan.</p>
        @endif
    </div>
</div>

{{-- Produk terlaris + pesanan terbaru --}}
<div class="mt-4 grid gap-4 lg:grid-cols-5">
    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 lg:col-span-2">
        <div class="mb-3 flex items-center justify-between">
            <h3 class="font-semibold">Produk Terlaris</h3>
            <span class="text-xs text-slate-500">30 hari</span>
        </div>
        <ul class="space-y-2">
            @forelse ($topProducts as $i => $p)
                <li class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-sm font-semibold text-emerald-700">
                        {{ $i + 1 }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-medium">{{ $p->name }}</div>
                        <div class="text-xs text-slate-500">{{ $p->sold }} terjual</div>
                    </div>
                    <div class="shrink-0 text-sm font-semibold">{{ $rp($p->revenue) }}</div>
                </li>
            @empty
                <li class="py-10 text-center text-sm text-slate-500">Belum ada data penjualan.</li>
            @endforelse
        </ul>
    </div>

    <div class="rounded-2xl bg-white p-4 shadow-sm sm:p-5 lg:col-span-3">
        <h3 class="mb-3 font-semibold">Pesanan Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[520px] text-sm">
                <thead>
                    <tr class="text-left text-xs text-slate-500">
                        <th class="pb-2 font-medium">Pesanan</th>
                        <th class="pb-2 font-medium">Pelanggan</th>
                        <th class="pb-2 font-medium">Tanggal</th>
                        <th class="pb-2 font-medium">Status</th>
                        <th class="pb-2 text-right font-medium">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentOrders as $o)
                        @php [$stLabel, $stCls] = $statusMap[$o->status] ?? [$o->status, 'bg-slate-100 text-slate-600']; @endphp
                        <tr>
                            <td class="py-2.5 pr-3">
                                <div class="font-medium">{{ $o->code }}</div>
                                <div class="max-w-[200px] truncate text-xs text-slate-500">
                                    {{ $o->items->first()?->product_name }}
                                    @if ($o->items->count() > 1) +{{ $o->items->count() - 1 }} lainnya @endif
                                </div>
                            </td>
                            <td class="py-2.5 pr-3">{{ $o->customer_name }}</td>
                            <td class="whitespace-nowrap py-2.5 pr-3 text-slate-500">{{ $o->created_at->format('d/m/Y') }}</td>
                            <td class="py-2.5 pr-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $stCls }}">{{ $stLabel }}</span>
                            </td>
                            <td class="whitespace-nowrap py-2.5 text-right font-semibold">{{ $rp($o->total) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-500">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function () {
    const short = v => v >= 1e6 ? (v / 1e6).toFixed(1).replace('.0', '') + ' jt'
                     : v >= 1e3 ? Math.round(v / 1e3) + ' rb' : v;
    const rupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID');

    // Grafik mini di kartu statistik
    function spark(id, color) {
        const el = document.getElementById(id);
        if (!el) return;
        const values = JSON.parse(el.dataset.values);
        new Chart(el, {
            type: 'line',
            data: {
                labels: values.map((_, i) => i),
                datasets: [{ data: values, borderColor: color, borderWidth: 2, pointRadius: 0, tension: 0.4 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: { x: { display: false }, y: { display: false } }
            }
        });
    }
    spark('sparkRevenue', '#ffffff');
    spark('sparkOrders', '#10b981');

    // Grafik penjualan 7 / 30 hari
    const salesEl = document.getElementById('salesChart');
    const ranges  = { week: JSON.parse(salesEl.dataset.week), month: JSON.parse(salesEl.dataset.month) };
    const totals  = JSON.parse(salesEl.dataset.totals);

    const gradient = salesEl.getContext('2d').createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(16,185,129,0.25)');
    gradient.addColorStop(1, 'rgba(16,185,129,0)');

    const salesChart = new Chart(salesEl, {
        type: 'line',
        data: {
            labels: ranges.week.labels,
            datasets: [{
                data: ranges.week.values,
                borderColor: '#10b981',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 2.5,
                pointRadius: 0,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => rupiah(ctx.parsed.y) } }
            },
            scales: {
                x: { grid: { display: false }, ticks: { maxTicksLimit: 8, font: { size: 11 } } },
                y: { beginAtZero: true, ticks: { callback: short, font: { size: 11 } }, grid: { color: '#f1f5f9' } }
            }
        }
    });

    document.querySelectorAll('.range-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const key = btn.dataset.range;
            salesChart.data.labels = ranges[key].labels;
            salesChart.data.datasets[0].data = ranges[key].values;
            salesChart.update();
            document.getElementById('salesTotal').textContent = rupiah(totals[key]);

            document.querySelectorAll('.range-btn').forEach(b => {
                const active = b === btn;
                b.classList.toggle('bg-white', active);
                b.classList.toggle('shadow-sm', active);
                b.classList.toggle('text-slate-500', !active);
            });
        });
    });

    // Donat per kategori
    const catEl = document.getElementById('categoryChart');
    if (catEl) {
        new Chart(catEl, {
            type: 'doughnut',
            data: {
                labels: JSON.parse(catEl.dataset.labels),
                datasets: [{
                    data: JSON.parse(catEl.dataset.values),
                    backgroundColor: ['#059669', '#10b981', '#34d399', '#6ee7b7', '#a7f3d0'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: ctx => ctx.label + ': ' + rupiah(ctx.parsed) } }
                }
            }
        });
    }
})();
</script>
@endsection