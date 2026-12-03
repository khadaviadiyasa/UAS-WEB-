@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <!-- Navigasi Kembali -->
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('shipments.index') }}" class="inline-flex items-center text-xs font-bold text-slate-500 hover:text-sky-600 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar Kargo
        </a>
        <div class="flex items-center space-x-2">
            <span class="text-xs text-slate-400 font-mono">ID Sistem: #{{ $shipment->id }}</span>
        </div>
    </div>

    <!-- Kartu Header Kargo Utama -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-8 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 border-b border-slate-100 pb-6">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Kargo:</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-mono tracking-tight">
                        {{ $shipment->shipment_number }}
                    </h1>

                    <!-- Status Badge -->
                    @php
                        $stBadge = match($shipment->current_status) {
                            'CREATED' => ['teks' => 'TERDAFTAR', 'cls' => 'bg-slate-100 text-slate-700 border-slate-300'],
                            'BOOKED' => ['teks' => 'TERPESAN', 'cls' => 'bg-blue-100 text-blue-800 border-blue-300'],
                            'PICKED_UP' => ['teks' => 'DIANGKUT', 'cls' => 'bg-indigo-100 text-indigo-800 border-indigo-300'],
                            'IN_TRANSIT' => ['teks' => 'DALAM PELAYARAN', 'cls' => 'bg-sky-100 text-sky-800 border-sky-300'],
                            'DELIVERED' => ['teks' => 'TIBA / SELESAI', 'cls' => 'bg-emerald-100 text-emerald-800 border-emerald-300'],
                            'CANCELLED' => ['teks' => 'DIBATALKAN', 'cls' => 'bg-rose-100 text-rose-800 border-rose-300'],
                            default => ['teks' => $shipment->current_status, 'cls' => 'bg-slate-100 text-slate-700']
                        };
                    @endphp
                    <span class="px-3.5 py-1 rounded-full text-xs font-extrabold border uppercase tracking-wider {{ $stBadge['cls'] }}">
                        {{ $stBadge['teks'] }}
                    </span>

                    @if($shipment->is_delayed)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300 flex items-center space-x-1.5 shadow-sm">
                            <i class="fa-solid fa-clock-rotate-left text-[10px]"></i>
                            <span>TERLAMBAT +{{ $shipment->delay_hours }} JAM ({{ $shipment->delay_severity }})</span>
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300 flex items-center space-x-1.5 shadow-sm">
                            <i class="fa-solid fa-check text-[10px]"></i>
                            <span>SESUAI JADWAL</span>
                        </span>
                    @endif
                </div>

                <div class="mt-3 text-xs text-slate-500 flex flex-wrap items-center gap-x-4 gap-y-1.5">
                    <span><strong class="text-slate-700">Klien Pemilik:</strong> {{ $shipment->customer->name }} ({{ $shipment->customer->company_name ?? 'Perorangan' }})</span>
                    <span>•</span>
                    <span><strong class="text-slate-700">Pelayaran:</strong> {{ $shipment->carrier->name }} ({{ $shipment->carrier->code }})</span>
                    <span>•</span>
                    <span><strong class="text-slate-700">Komoditas:</strong> {{ $shipment->cargo_type }}</span>
                    <span>•</span>
                    <span><strong class="text-slate-700">Berat/Volume:</strong> {{ number_format($shipment->weight, 0) }} kg ({{ $shipment->volume }} CBM)</span>
                </div>
            </div>

            <!-- Tombol Aksi Operator / Admin -->
            @if(auth()->user()->canManageShipments())
                <div class="flex flex-wrap items-center gap-2">
                    @if(!$shipment->isTerminal())
                        <button type="button" onclick="bukaModal('tracking-modal')" class="px-4 py-2 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-bold text-xs rounded-xl shadow-md shadow-sky-600/25 transition flex items-center space-x-1.5">
                            <i class="fa-solid fa-location-arrow text-xs"></i>
                            <span>Catat Milestone / Majukan Status</span>
                        </button>
                        <button type="button" onclick="bukaModal('exception-modal')" class="px-3.5 py-2 bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs rounded-xl shadow-md shadow-rose-600/20 transition flex items-center space-x-1.5">
                            <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                            <span>Laporkan Gangguan</span>
                        </button>
                        <button type="button" onclick="bukaModal('eta-modal')" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center space-x-1.5">
                            <i class="fa-solid fa-clock text-xs"></i>
                            <span>Hitung Ulang ETA</span>
                        </button>
                    @endif
                    @if(auth()->user()->isAdmin())
                        <button type="button" onclick="bukaModal('override-modal')" class="px-3.5 py-2 bg-purple-700 hover:bg-purple-600 text-white font-bold text-xs rounded-xl shadow-md shadow-purple-700/20 transition flex items-center space-x-1.5">
                            <i class="fa-solid fa-shield-halved text-xs"></i>
                            <span>Override Status (Admin)</span>
                        </button>
                    @endif
                </div>
            @endif
        </div>

        <!-- Progres Bar Perjalanan -->
        <div class="pt-6">
            <div class="flex justify-between text-xs font-bold text-slate-600 mb-2">
                <span>Kemajuan Pelayaran (Journey Progress)</span>
                <span class="text-sky-600">{{ $shipment->getProgressPercent() }}% Selesai</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5">
                <div class="bg-gradient-to-r from-sky-500 via-cyan-400 to-emerald-400 h-2 rounded-full transition-all duration-700" style="width: {{ $shipment->getProgressPercent() }}%"></div>
            </div>
            <div class="grid grid-cols-4 text-center mt-3 text-[11px] font-bold text-slate-400">
                <span class="{{ $shipment->getProgressPercent() >= 25 ? 'text-sky-600' : '' }}">Terpesan</span>
                <span class="{{ $shipment->getProgressPercent() >= 50 ? 'text-sky-600' : '' }}">Diangkut</span>
                <span class="{{ $shipment->getProgressPercent() >= 75 ? 'text-sky-600' : '' }}">Dalam Pelayaran</span>
                <span class="{{ $shipment->getProgressPercent() >= 100 ? 'text-emerald-600' : '' }}">Tiba / Selesai</span>
            </div>
        </div>
    </div>

    <!-- Banner Gangguan Aktif (Exceptions) jika ada -->
    @foreach($shipment->openExceptions as $exc)
        <div class="mb-6 rounded-3xl bg-amber-50 border border-amber-200 p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start space-x-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="text-xs font-black text-amber-900 uppercase tracking-wider">
                                Gangguan Operasional: {{ $exc->exception_type }} (Keparahan: {{ $exc->severity }})
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-200/80 text-amber-950">
                                Status: {{ $exc->status }}
                            </span>
                        </div>
                        <p class="text-xs text-amber-900 mt-1.5 leading-relaxed font-medium">
                            {{ $exc->description }}
                        </p>
                        <div class="text-[10px] text-amber-700 mt-1 font-mono">
                            Terdeteksi: {{ $exc->detected_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB • Dicatat oleh: {{ $exc->reporter?->name ?? 'Sistem' }}
                        </div>
                    </div>
                </div>

                @if(auth()->user()->canManageShipments())
                    <button type="button" onclick="bukaModalSelesaikan({{ $exc->id }}, '{{ $exc->exception_type }}')" class="px-4 py-2 bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs rounded-xl shadow-md transition whitespace-nowrap self-start sm:self-auto flex items-center space-x-1.5">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Selesaikan Gangguan</span>
                    </button>
                @endif
            </div>
        </div>
    @endforeach

    <!-- Grid Konten: Kiri Peta & Cuaca BMKG (2 Kolom), Kanan Engine ETA & Timeline (1 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Kolom Kiri: Peta Interaktif & Telemetri BMKG -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Peta Rute Leaflet.js -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-solid fa-map-location-dot text-sky-600 text-lg"></i>
                        <span class="font-extrabold text-sm text-slate-900">Peta Rute Navigasi Laut & Posisi Terkini</span>
                    </div>
                    <span class="text-xs text-slate-500 font-medium">
                        Posisi Terkini: <strong class="text-slate-800">{{ $currentLocationName }}</strong>
                    </span>
                </div>

                <!-- Container Leaflet Map -->
                <div id="cargomap" class="h-96 w-full z-0"></div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-600 gap-2">
                    <div class="flex items-center space-x-4">
                        <span class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block shadow-sm"></span> <span>Asal: {{ $shipment->origin->code }}</span></span>
                        <span class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-blue-500 inline-block shadow-sm"></span> <span>Waypoints Transit</span></span>
                        <span class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block shadow-sm"></span> <span>Tujuan: {{ $shipment->destination->code }}</span></span>
                    </div>
                    <div class="text-[11px] text-slate-400 font-medium">
                        Leaflet.js + OpenStreetMap (Slide 09)
                    </div>
                </div>
            </div>

            <!-- Kartu Telemetri Cuaca BMKG Realtime Indonesia (Slide 09) -->
            <div class="ocean-gradient rounded-3xl shadow-xl text-white p-6 sm:p-7 border border-slate-700 relative overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-700/80 pb-4 mb-5 gap-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-lg border border-cyan-400/30">
                            <i class="fa-solid fa-cloud-sun"></i>
                        </div>
                        <div>
                            <span class="font-extrabold text-sm block">Telemetri Cuaca Maritim & Pelabuhan Terkini</span>
                            <span class="text-[11px] text-slate-300">Sumber: {{ $destinationWeather['sumber'] ?? 'BMKG Maritim Indonesia' }}</span>
                        </div>
                    </div>
                    <div>
                        <span class="inline-block text-[11px] font-bold px-3 py-1 rounded-full {{ ($destinationWeather['status_layar'] ?? '') === 'WASPADA GELOMBANG TINGGI' ? 'bg-rose-500/30 text-rose-300 border border-rose-500' : 'bg-emerald-500/30 text-emerald-300 border border-emerald-500' }}">
                            <i class="fa-solid fa-water mr-1"></i> {{ $destinationWeather['status_layar'] ?? 'AMAN UNTUK BERLAYAR' }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center">
                    <div class="bg-white/5 p-3.5 rounded-2xl border border-white/10">
                        <span class="text-[11px] text-slate-300 uppercase tracking-wider block mb-1">Suhu Udara</span>
                        <span class="text-2xl font-black text-white font-mono">{{ $destinationWeather['suhu'] ?? 29 }}°C</span>
                    </div>
                    <div class="bg-white/5 p-3.5 rounded-2xl border border-white/10">
                        <span class="text-[11px] text-slate-300 uppercase tracking-wider block mb-1">Kondisi Cuaca</span>
                        <span class="text-sm font-bold text-cyan-300 block truncate">{{ $destinationWeather['kondisi'] ?? 'Cerah Berawan' }}</span>
                    </div>
                    <div class="bg-white/5 p-3.5 rounded-2xl border border-white/10">
                        <span class="text-[11px] text-slate-300 uppercase tracking-wider block mb-1">Kecepatan Angin</span>
                        <span class="text-xl font-black text-white font-mono">{{ $destinationWeather['kecepatan_angin'] ?? 14 }} <span class="text-xs font-normal">km/jam</span></span>
                        <span class="text-[10px] text-slate-300 block">({{ $destinationWeather['kecepatan_angin_knot'] ?? 7.5 }} knot)</span>
                    </div>
                    <div class="bg-white/5 p-3.5 rounded-2xl border border-white/10">
                        <span class="text-[11px] text-slate-300 uppercase tracking-wider block mb-1">Gelombang Laut</span>
                        <span class="text-xs font-bold text-white block truncate">{{ $destinationWeather['tinggi_gelombang'] ?? '0.5 - 1.25 m' }}</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-700/60 flex items-center justify-between text-[11px] text-slate-300">
                    <span>Stasiun: <strong>{{ $destinationWeather['lokasi'] ?? $shipment->destination->name }}</strong></span>
                    <span>Integrasi REST API Cuaca Maritim Indonesia ✓</span>
                </div>
            </div>

            <!-- Manifes Barang / Line Items -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-solid fa-boxes-stacked text-sky-600"></i>
                        <h3 class="font-extrabold text-slate-900 text-sm">Manifes Rincian Muatan Kargo</h3>
                    </div>
                    <span class="text-xs text-slate-400 font-mono">{{ $shipment->items->count() }} Manifes</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-slate-400 font-extrabold uppercase tracking-wider border-b border-slate-100">
                                <th class="pb-3 px-2">Deskripsi Barang</th>
                                <th class="pb-3 px-2">Jumlah (Qty)</th>
                                <th class="pb-3 px-2">Berat (kg)</th>
                                <th class="pb-3 px-2">Volume (CBM)</th>
                                <th class="pb-3 px-2">Kode HS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($shipment->items as $item)
                                <tr>
                                    <td class="py-3 px-2 font-bold text-slate-800">
                                        {{ $item->item_name }}
                                        @if($item->description)
                                            <div class="text-[10px] text-slate-400 font-normal">{{ $item->description }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-2 text-slate-600 font-mono">{{ $item->quantity }}</td>
                                    <td class="py-3 px-2 text-slate-600 font-mono font-bold">{{ number_format($item->weight_kg, 2) }}</td>
                                    <td class="py-3 px-2 text-slate-600 font-mono font-bold">{{ number_format($item->volume_cbm, 2) }}</td>
                                    <td class="py-3 px-2 text-slate-600 font-mono">{{ $item->hs_code ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-slate-400">Tidak ada rincian manifes khusus.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Engine ETA & Timeline -->
        <div class="space-y-6">

            <!-- Analisis ETA & Keterlambatan Deterministik (Slide 08) -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-calculator text-sky-600"></i>
                        <h3 class="font-extrabold text-slate-900 text-sm">Engine Deteksi Delay & ETA</h3>
                    </div>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between items-center bg-slate-50 p-3 rounded-2xl">
                        <span class="text-slate-500 font-medium">Jadwal Kontrak (SLA):</span>
                        <span class="font-mono font-bold text-slate-800">{{ $shipment->expected_arrival->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-slate-50 p-3 rounded-2xl">
                        <span class="text-slate-500 font-medium">Estimasi Tiba (ETA):</span>
                        <span class="font-mono font-bold text-slate-800">{{ $shipment->estimated_arrival->timezone('Asia/Jakarta')->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center bg-slate-50 p-3 rounded-2xl">
                        <span class="text-slate-500 font-medium">Deviasi Waktu:</span>
                        <span class="font-mono font-black {{ $shipment->is_delayed ? 'text-amber-700' : 'text-emerald-700' }}">
                            {{ $shipment->delay_hours }} Jam
                        </span>
                    </div>
                    <div class="flex justify-between items-center bg-slate-50 p-3 rounded-2xl">
                        <span class="text-slate-500 font-medium">Tingkat Keparahan:</span>
                        <span class="px-2.5 py-0.5 rounded-full font-black uppercase text-[10px]
                            {{ $shipment->delay_severity === 'HIGH' ? 'bg-rose-100 text-rose-700' : ($shipment->delay_severity === 'MEDIUM' ? 'bg-amber-100 text-amber-800' : ($shipment->delay_severity === 'LOW' ? 'bg-yellow-100 text-yellow-800' : 'bg-emerald-100 text-emerald-800')) }}">
                            {{ $shipment->delay_severity === 'HIGH' ? 'TINGGI' : ($shipment->delay_severity === 'MEDIUM' ? 'SEDANG' : ($shipment->delay_severity === 'LOW' ? 'RENDAH' : 'AMAN')) }}
                        </span>
                    </div>
                    @if($shipment->delay_reason)
                        <div class="bg-amber-50 border border-amber-200 p-3 rounded-2xl text-[11px] text-amber-900 leading-relaxed">
                            <strong>Alasan:</strong> {{ $shipment->delay_reason }}
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 text-[10px] text-slate-400 leading-normal">
                    Aturan Slide 08: 0–6 jam (RENDAH), 6–24 jam (SEDANG), &gt;24 jam (TINGGI).
                </div>
            </div>

            <!-- Timeline Kronologis (Slide 07) -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-6">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-timeline text-sky-600"></i>
                        <h3 class="font-extrabold text-slate-900 text-sm">Riwayat Perjalanan (Milestones)</h3>
                    </div>
                    <span class="text-xs text-slate-400 font-bold">{{ $shipment->trackingEvents->count() }} Catatan</span>
                </div>

                <!-- Timeline items -->
                <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @forelse($shipment->trackingEvents->sortByDesc('occurred_at') as $index => $event)
                        @php
                            $isException = str_contains($event->event_type, 'EXCEPTION');
                        @endphp
                        <div class="relative">
                            <div class="absolute -left-6 top-1 w-5 h-5 rounded-full flex items-center justify-center text-[10px]
                                {{ $isException ? 'bg-amber-500 text-white shadow-md shadow-amber-500/30 ring-4 ring-white' : ($index === 0 ? 'bg-sky-500 text-white shadow-md shadow-sky-500/30 ring-4 ring-white animate-pulse' : 'bg-slate-300 text-slate-700 ring-4 ring-white') }}">
                                <i class="fa-solid {{ $isException ? 'fa-exclamation' : ($index === 0 ? 'fa-location-dot' : 'fa-check') }}"></i>
                            </div>

                            <div class="bg-slate-50/90 hover:bg-slate-100 transition p-4 rounded-2xl border border-slate-100">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-xs font-bold {{ $isException ? 'text-amber-700' : 'text-slate-800' }}">
                                        {{ $event->event_type }}
                                    </span>
                                    <span class="text-[10px] text-slate-400 font-mono">
                                        {{ $event->occurred_at->timezone('Asia/Jakarta')->format('d M, H:i') }} WIB
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ $event->description }}
                                </p>
                                @if($event->location_name || $event->location)
                                    <div class="mt-2 text-[11px] text-slate-500 flex items-center space-x-1.5 font-medium">
                                        <i class="fa-solid fa-location-dot text-slate-400 text-[10px]"></i>
                                        <span>{{ $event->location_name ?? $event->location?->name }}</span>
                                    </div>
                                @endif
                                @if($event->creator)
                                    <div class="mt-1 text-[10px] text-slate-400">
                                        Oleh: {{ $event->creator->name }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-xs text-slate-400">
                            Belum ada riwayat tercatat.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODALS OPERATOR / ADMIN (BAHASA INDONESIA) ================= -->

<!-- 1. Modal Catat Milestone / Majukan Status Lifecycle -->
<div id="tracking-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 sm:p-7 border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                <i class="fa-solid fa-location-arrow text-sky-600"></i>
                <span>Catat Milestone Perjalanan & Majukan Status</span>
            </h3>
            <button type="button" onclick="tutupModal('tracking-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <form action="{{ route('tracking.store', $shipment) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tipe Peristiwa / Event <span class="text-rose-500">*</span></label>
                <select name="event_type" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl bg-white">
                    <option value="CHECKPOINT">CHECKPOINT (Titik Waypoint Perairan / Pelabuhan)</option>
                    <option value="DEPARTED">DEPARTED (Kapal Bertolak dari Pelabuhan)</option>
                    <option value="ARRIVED_PORT">ARRIVED_PORT (Kapal Tiba & Sandar di Dermaga)</option>
                    <option value="CUSTOMS_CLEARANCE">CUSTOMS_CLEARANCE (Izin Kepabeanan Bea Cukai Selesai)</option>
                    <option value="OUT_FOR_DELIVERY">OUT_FOR_DELIVERY (Kargo Menuju Gudang Penerima)</option>
                    <option value="BOOKED">BOOKED (Pemesanan Slot Pelayaran)</option>
                    <option value="PICKED_UP">PICKED_UP (Peti Kemas Gate-In Dermaga)</option>
                    <option value="DELIVERED">DELIVERED (Kargo Diterima Consignee - Terminal)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">
                    Majukan Status Siklus Hidup Kargo (Opsi State Machine)
                </label>
                <select name="status" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl bg-white font-bold">
                    <option value="">Pertahankan status saat ini ({{ $shipment->current_status }})</option>
                    @if($shipment->current_status === 'CREATED')
                        <option value="BOOKED">Majukan ke TERPESAN (BOOKED)</option>
                        <option value="CANCELLED">Batalkan Kargo (CANCELLED)</option>
                    @elseif($shipment->current_status === 'BOOKED')
                        <option value="PICKED_UP">Majukan ke DIANGKUT (PICKED_UP)</option>
                        <option value="CANCELLED">Batalkan Kargo (CANCELLED)</option>
                    @elseif($shipment->current_status === 'PICKED_UP')
                        <option value="IN_TRANSIT">Majukan ke DALAM PELAYARAN (IN_TRANSIT)</option>
                        <option value="CANCELLED">Batalkan Kargo (CANCELLED)</option>
                    @elseif($shipment->current_status === 'IN_TRANSIT')
                        <option value="DELIVERED">Majukan ke TIBA / SELESAI (DELIVERED - Terminal)</option>
                        <option value="CANCELLED">Batalkan Kargo (CANCELLED)</option>
                    @endif
                </select>
                <span class="text-[10px] text-slate-400 block mt-1">Aturan validasi transisi backend otomatis diberlakukan.</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Titik Lokasi</label>
                    <input type="text" name="location_name" placeholder="e.g. Alur Selat Madura"
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Pilihan Pelabuhan</label>
                    <select name="location_id" class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl bg-white">
                        <option value="">Pilih Hub (Opsional)</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Latitude</label>
                    <input type="number" step="0.0000001" name="latitude" placeholder="-6.1018"
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Longitude</label>
                    <input type="number" step="0.0000001" name="longitude" placeholder="106.8833"
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Milestone <span class="text-rose-500">*</span></label>
                <textarea name="description" rows="2" required placeholder="Jelaskan kondisi posisi kapal dan pergerakan kargo..."
                    class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl"></textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="tutupModal('tracking-modal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-bold text-xs rounded-xl shadow-md">
                    Catat Peristiwa
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Modal Laporkan Gangguan Operasional (Exception) -->
<div id="exception-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full p-6 sm:p-7 border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                <span>Laporkan Gangguan Operasional (Exception)</span>
            </h3>
            <button type="button" onclick="tutupModal('exception-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <form action="{{ route('exceptions.store', $shipment) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jenis Gangguan <span class="text-rose-500">*</span></label>
                <select name="exception_type" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl bg-white font-bold">
                    <option value="WEATHER_DELAY">WEATHER_DELAY (Cuaca Buruk / Gelombang Tinggi BMKG)</option>
                    <option value="CUSTOMS_HOLD">CUSTOMS_HOLD (Penahanan Bea Cukai / Karantina)</option>
                    <option value="PORT_CONGESTION">PORT_CONGESTION (Kongesti / Antrean Dermaga Pelabuhan)</option>
                    <option value="DAMAGED">DAMAGED (Laporan Kerusakan Fisik Muatan Petikemas)</option>
                    <option value="MISROUTED">MISROUTED (Peti Kemas Tersalah Arah / Salah Bongkar)</option>
                    <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE (Kendala Dokumen / Surat Jalan)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tingkat Keparahan (Severity) <span class="text-rose-500">*</span></label>
                <select name="severity" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl bg-white font-bold">
                    <option value="LOW">RENDAH (LOW)</option>
                    <option value="MEDIUM" selected>SEDANG (MEDIUM)</option>
                    <option value="HIGH">TINGGI (HIGH)</option>
                    <option value="CRITICAL">KRITIS (CRITICAL)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Deskripsi Lengkap Insiden <span class="text-rose-500">*</span></label>
                <textarea name="description" rows="3" required placeholder="Jelaskan kendala maritim, hambatan kapal, atau peringatan otoritas terkait..."
                    class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl"></textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="tutupModal('exception-modal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs rounded-xl shadow-md">
                    Laporkan Gangguan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 3. Modal Hitung Ulang & Perbarui ETA (Slide 08) -->
<div id="eta-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 sm:p-7 border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                <i class="fa-solid fa-clock text-sky-600"></i>
                <span>Hitung Ulang Estimasi Tiba (ETA)</span>
            </h3>
            <button type="button" onclick="tutupModal('eta-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <form action="{{ route('shipments.update-eta', $shipment) }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Estimasi Waktu Tiba Baru (ETA) <span class="text-rose-500">*</span></label>
                <input type="datetime-local" name="estimated_arrival" required
                    value="{{ $shipment->estimated_arrival->format('Y-m-d\TH:i') }}"
                    class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl">
                <div class="text-[10px] text-slate-400 mt-1 font-mono">Jadwal Kontrak SLA: {{ $shipment->expected_arrival->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alasan Penyesuaian Waktu</label>
                <textarea name="reason" rows="2" placeholder="Contoh: Hambatan navigasi gelombang tinggi di Laut Jawa..."
                    class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl">{{ $shipment->delay_reason }}</textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="tutupModal('eta-modal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-md">
                    Evaluasi Keterlambatan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. Modal Selesaikan Gangguan (Resolve Exception) -->
<div id="resolve-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 sm:p-7 border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>Selesaikan Gangguan Operasional</span>
            </h3>
            <button type="button" onclick="tutupModal('resolve-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <form id="resolve-form" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="RESOLVED">
            
            <p id="resolve-type-text" class="text-xs text-slate-700 font-bold bg-slate-50 p-2.5 rounded-xl border border-slate-200"></p>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Catatan Tindakan Penyelesaian <span class="text-rose-500">*</span></label>
                <textarea name="resolution_notes" rows="3" required placeholder="Jelaskan tindakan korektif yang telah diselesaikan (e.g. Dokumen SKA telah diserahkan)..."
                    class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl"></textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="tutupModal('resolve-modal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl shadow-md">
                    Tandai Selesai (Resolved)
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 5. Modal Admin Override Status Terminal (Slide 06) -->
@if(auth()->user()->isAdmin())
<div id="override-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 sm:p-7 border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                <i class="fa-solid fa-shield-halved text-purple-600"></i>
                <span>Override Status Khusus (Administrator)</span>
            </h3>
            <button type="button" onclick="tutupModal('override-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <p class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 rounded-xl p-3 mb-4 leading-relaxed">
            Prosedur khusus Administrator untuk mengubah status kargo (termasuk status terminal <strong>DELIVERED / CANCELLED</strong>). Setiap perubahan dicatat permanen di <strong>Log Audit</strong>.
        </p>

        <form action="{{ route('shipments.override', $shipment) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status Target Baru <span class="text-rose-500">*</span></label>
                <select name="status" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl bg-white font-bold">
                    @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'CANCELLED'] as $st)
                        <option value="{{ $st }}" {{ $shipment->current_status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alasan Wajib Override <span class="text-rose-500">*</span></label>
                <textarea name="reason" rows="3" required minlength="5" placeholder="Jelaskan alasan koreksi administratif (minimal 5 karakter)..."
                    class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl"></textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="tutupModal('override-modal')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-purple-700 hover:bg-purple-600 text-white font-bold text-xs rounded-xl shadow-md">
                    Terapkan Override
                </button>
            </div>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    function bukaModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function tutupModal(id) { document.getElementById(id).classList.add('hidden'); }
    function bukaModalSelesaikan(id, type) {
        document.getElementById('resolve-form').action = '/exceptions/' + id;
        document.getElementById('resolve-type-text').textContent = 'Penyelesaian Gangguan: ' + type;
        bukaModal('resolve-modal');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const originLat = {{ $shipment->origin->latitude }};
        const originLng = {{ $shipment->origin->longitude }};
        const destLat = {{ $shipment->destination->latitude }};
        const destLng = {{ $shipment->destination->longitude }};
        const currentLat = {{ $currentLat }};
        const currentLng = {{ $currentLng }};

        const map = L.map('cargomap').setView([currentLat, currentLng], 5);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 18,
        }).addTo(map);

        const routePoints = [
            [originLat, originLng],
            @foreach($shipment->trackingEvents as $ev)
                @if(!is_null($ev->latitude) && !is_null($ev->longitude))
                    [{{ $ev->latitude }}, {{ $ev->longitude }}],
                @endif
            @endforeach
            [destLat, destLng]
        ];

        const polyline = L.polyline(routePoints, {
            color: '#0284c7',
            weight: 3.5,
            opacity: 0.85,
            dashArray: '6, 6'
        }).addTo(map);

        L.circleMarker([originLat, originLng], {
            radius: 8,
            color: '#10b981',
            fillColor: '#10b981',
            fillOpacity: 0.95
        }).addTo(map).bindPopup('<b>Pelabuhan Asal:</b><br>{{ $shipment->origin->name }} ({{ $shipment->origin->city }})');

        L.circleMarker([destLat, destLng], {
            radius: 8,
            color: '#ef4444',
            fillColor: '#ef4444',
            fillOpacity: 0.95
        }).addTo(map).bindPopup('<b>Pelabuhan Tujuan:</b><br>{{ $shipment->destination->name }} ({{ $shipment->destination->city }})');

        L.circleMarker([currentLat, currentLng], {
            radius: 10,
            color: '#f59e0b',
            fillColor: '#fbbf24',
            fillOpacity: 1.0,
            weight: 3
        }).addTo(map).bindPopup('<b>Posisi Terkini:</b><br>{{ $currentLocationName }}<br>Status: {{ $shipment->current_status }}').openPopup();

        map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
    });
</script>
@endpush
@endsection
