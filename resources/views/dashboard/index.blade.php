@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <!-- Header Dasbor Visibilitas -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <div class="inline-flex items-center space-x-2 text-xs font-bold text-sky-600 bg-sky-50 px-3 py-1 rounded-full border border-sky-100 mb-2">
                <i class="fa-solid fa-satellite-dish"></i>
                <span>Pusat Kendali Operasional Maritim Indonesia</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Dasbor Visibilitas Kargo & Logistik
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Pemantauan metrik pengiriman kargo, evaluasi keterlambatan, dan arus status real-time
                @if(auth()->user()->isCustomer())
                    untuk <strong class="text-slate-800">{{ auth()->user()->company_name ?? auth()->user()->name }}</strong>
                @endif
            </p>
        </div>

        <div class="flex items-center space-x-3">
            @if(auth()->user()->canManageShipments())
                <a href="{{ route('shipments.create') }}" class="px-4 py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-bold text-xs rounded-2xl shadow-lg shadow-sky-600/25 transition flex items-center space-x-2">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Daftar Kargo Baru</span>
                </a>
            @endif
            <a href="{{ route('shipments.index') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-2xl border border-slate-200 shadow-sm transition flex items-center space-x-2">
                <i class="fa-solid fa-boxes-stacked text-xs"></i>
                <span>Semua Pengiriman</span>
            </a>
        </div>
    </div>

    <!-- 6 Kartu KPI / Metrik Utama (Slide 10) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        
        <!-- Kartu 1: Total Pengiriman -->
        <div class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[10px] font-extrabold uppercase tracking-wider">Total Kargo</span>
                <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <i class="fa-solid fa-boxes-stacked text-sm"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-2xl sm:text-3xl font-black text-slate-900 font-mono">{{ $totalShipments }}</span>
                <span class="text-[10px] text-slate-400 block mt-1 font-medium">Pengiriman terdaftar</span>
            </div>
        </div>

        <!-- Kartu 2: Dalam Pelayaran (In-Transit) -->
        <div class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[10px] font-extrabold uppercase tracking-wider">Pelayaran</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <i class="fa-solid fa-ship text-sm"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-2xl sm:text-3xl font-black text-blue-600 font-mono">{{ $inTransitCount }}</span>
                <span class="text-[10px] text-slate-400 block mt-1 font-medium">Aktif di laut / tol laut</span>
            </div>
        </div>

        <!-- Kartu 3: Tiba / Selesai (Delivered) -->
        <div class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[10px] font-extrabold uppercase tracking-wider">Tiba Tujuan</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i class="fa-solid fa-circle-check text-sm"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-2xl sm:text-3xl font-black text-emerald-600 font-mono">{{ $deliveredCount }}</span>
                <span class="text-[10px] text-slate-400 block mt-1 font-medium">Selesai terkirim</span>
            </div>
        </div>

        <!-- Kartu 4: Terlambat (Delayed) -->
        <div class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[10px] font-extrabold uppercase tracking-wider">Terlambat</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-2xl sm:text-3xl font-black text-amber-600 font-mono">{{ $delayedCount }}</span>
                <span class="text-[10px] text-amber-700 font-bold block mt-1">{{ $delayRate }}% rasio delay</span>
            </div>
        </div>

        <!-- Kartu 5: Gangguan Terbuka (Exceptions) -->
        <div class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[10px] font-extrabold uppercase tracking-wider">Gangguan</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-2xl sm:text-3xl font-black text-rose-600 font-mono">{{ $openExceptionsCount }}</span>
                <span class="text-[10px] text-rose-700 font-bold block mt-1">{{ $exceptionRate }}% insiden terbuka</span>
            </div>
        </div>

        <!-- Kartu 6: Ketepatan Waktu (On-Time Performance) -->
        <div class="bg-white rounded-3xl p-5 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[10px] font-extrabold uppercase tracking-wider">Ketepatan SLA</span>
                <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                    <i class="fa-solid fa-bullseye text-sm"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-2xl sm:text-3xl font-black text-teal-600 font-mono">{{ $totalShipments > 0 ? (100 - $delayRate) : 100 }}%</span>
                <span class="text-[10px] text-teal-700 font-bold block mt-1">Keandalan layanan</span>
            </div>
        </div>
    </div>

    <!-- Grafik Visualisasi (Slide 10 Chart.js) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <!-- Grafik 1: Distribusi Status Siklus Hidup Kargo -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                        <i class="fa-solid fa-chart-pie text-sm"></i>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Distribusi Status Siklus Hidup Kargo</h3>
                </div>
                <span class="text-[11px] font-semibold text-slate-400 bg-slate-50 px-2.5 py-1 rounded-full border border-slate-200">
                    Data Database Riil
                </span>
            </div>
            <div class="h-64 relative flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Grafik 2: Alokasi Volume Armada Pelayaran -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                        <i class="fa-solid fa-chart-column text-sm"></i>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Alokasi Volume Berdasarkan Armada Pelayaran</h3>
                </div>
                <span class="text-[11px] font-semibold text-slate-400 bg-slate-50 px-2.5 py-1 rounded-full border border-slate-200">
                    Pelayaran Nusantara
                </span>
            </div>
            <div class="h-64 relative">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Baris Tabel: Kargo Delay Mendesak & Live Stream Peristiwa -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Tabel Kargo Prioritas Terlambat (2 Kolom) -->
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7">
            <div class="flex items-center justify-between mb-5 border-b border-slate-100 pb-4">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Kargo Mengalami Keterlambatan (Perlu Tindak Lanjut)</h3>
                </div>
                <span class="text-[11px] font-bold text-amber-700 bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
                    Prioritas Penanganan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 font-extrabold uppercase tracking-wider border-b border-slate-100">
                            <th class="pb-3 px-2">Nomor Kargo</th>
                            <th class="pb-3 px-2">Rute Pelabuhan</th>
                            <th class="pb-3 px-2">Pelayaran</th>
                            <th class="pb-3 px-2">Deviasi Waktu</th>
                            <th class="pb-3 px-2">Tingkat Keparahan</th>
                            <th class="pb-3 px-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($urgentDelayed as $shipment)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-2 font-mono font-bold text-slate-900">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="text-sky-600 hover:text-sky-700">
                                        {{ $shipment->shipment_number }}
                                    </a>
                                </td>
                                <td class="py-3.5 px-2 text-slate-700 font-medium">
                                    {{ $shipment->origin->code }} → {{ $shipment->destination->code }}
                                    <div class="text-[10px] text-slate-400">{{ $shipment->origin->city }} ke {{ $shipment->destination->city }}</div>
                                </td>
                                <td class="py-3.5 px-2 text-slate-700 font-semibold">
                                    {{ $shipment->carrier->name }}
                                </td>
                                <td class="py-3.5 px-2 font-black text-amber-700 font-mono">
                                    +{{ $shipment->delay_hours }} Jam
                                </td>
                                <td class="py-3.5 px-2">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase
                                        {{ $shipment->delay_severity === 'HIGH' ? 'bg-rose-100 text-rose-700' : ($shipment->delay_severity === 'MEDIUM' ? 'bg-amber-100 text-amber-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ $shipment->delay_severity === 'HIGH' ? 'TINGGI' : ($shipment->delay_severity === 'MEDIUM' ? 'SEDANG' : 'RENDAH') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-2 text-right">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="px-3 py-1.5 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-100 font-bold text-[11px] transition">
                                        Buka Peta
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">
                                    <i class="fa-solid fa-circle-check text-emerald-500 text-2xl mb-2 block"></i>
                                    Tidak ada pengiriman kargo yang terlambat. Seluruh pelayaran beroperasi tepat waktu!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Arus Aktivitas Milestone Realtime (1 Kolom) -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7">
            <div class="flex items-center justify-between mb-5 border-b border-slate-100 pb-4">
                <div class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center">
                        <i class="fa-solid fa-satellite-dish text-sm"></i>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Arus Peristiwa Realtime</h3>
                </div>
                <span class="text-[10px] font-mono text-cyan-600 bg-cyan-50 px-2 py-0.5 rounded-full font-bold">Live Stream</span>
            </div>

            <div class="space-y-4">
                @forelse($recentEvents as $ev)
                    <div class="flex items-start space-x-3 text-xs bg-slate-50/70 p-3 rounded-2xl border border-slate-100">
                        <div class="w-7 h-7 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center text-[10px] flex-shrink-0 mt-0.5">
                            <i class="fa-solid fa-location-arrow"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <a href="{{ route('shipments.show', $ev->shipment) }}" class="font-bold text-slate-900 hover:text-sky-600 font-mono">
                                    {{ $ev->shipment->shipment_number }}
                                </a>
                                <span class="text-[10px] text-slate-400">{{ $ev->occurred_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-slate-600 text-[11px] mt-1 leading-snug line-clamp-2">
                                {{ $ev->description }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-400 text-xs">
                        Belum ada aktivitas pelacakan tercatat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Chart 1: Distribusi Status
        const statusData = @json($statusBreakdown);
        const labelMap = {
            'IN_TRANSIT': 'Dalam Pelayaran',
            'DELIVERED': 'Tiba / Selesai',
            'BOOKED': 'Terpesan',
            'CREATED': 'Terdaftar',
            'PICKED_UP': 'Diangkut',
            'CANCELLED': 'Dibatalkan'
        };
        const statusLabels = Object.keys(statusData).map(k => labelMap[k] || k);
        const statusValues = Object.values(statusData);

        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusValues,
                    backgroundColor: [
                        '#0284c7', // Dalam Pelayaran (Sky)
                        '#10b981', // Selesai (Emerald)
                        '#6366f1', // Terpesan (Indigo)
                        '#94a3b8', // Terdaftar (Slate)
                        '#f59e0b', // Diangkut (Amber)
                        '#ef4444'  // Dibatalkan (Rose)
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11, family: '"Plus Jakarta Sans"' } }
                    }
                }
            }
        });

        // Chart 2: Volume Armada Pelayaran
        const carrierData = @json($carrierBreakdown);
        const carrierLabels = Object.keys(carrierData);
        const carrierValues = Object.values(carrierData);

        new Chart(document.getElementById('carrierChart'), {
            type: 'bar',
            data: {
                labels: carrierLabels,
                datasets: [{
                    label: 'Jumlah Kargo Pengiriman',
                    data: carrierValues,
                    backgroundColor: '#0369a1',
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endpush
@endsection
