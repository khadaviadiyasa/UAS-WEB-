@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <!-- Tombol Kembali -->
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="inline-flex items-center text-xs font-bold text-slate-500 hover:text-sky-600 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Lacak Kargo / Nomor Resi Lainnya
        </a>
        <div class="text-[11px] font-mono text-slate-400">
            Waktu Query: {{ now()->timezone('Asia/Jakarta')->format('d M Y, H:i:s') }} WIB
        </div>
    </div>

    <!-- Ringkasan Kargo Utama -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-8 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 border-b border-slate-100 pb-6">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Kargo:</span>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-mono">
                        {{ $shipment->shipment_number }}
                    </h1>

                    <!-- Status Badge Terjemahan Indonesia -->
                    @php
                        $statusBadge = match($shipment->current_status) {
                            'CREATED' => ['teks' => 'TERDAFTAR', 'warna' => 'bg-slate-100 text-slate-700 border-slate-300'],
                            'BOOKED' => ['teks' => 'TERPESAN', 'warna' => 'bg-blue-100 text-blue-700 border-blue-300'],
                            'PICKED_UP' => ['teks' => 'DIANGKUT', 'warna' => 'bg-indigo-100 text-indigo-700 border-indigo-300'],
                            'IN_TRANSIT' => ['teks' => 'DALAM PELAYARAN', 'warna' => 'bg-sky-100 text-sky-800 border-sky-300'],
                            'DELIVERED' => ['teks' => 'TIBA / SELESAI', 'warna' => 'bg-emerald-100 text-emerald-800 border-emerald-300'],
                            'CANCELLED' => ['teks' => 'DIBATALKAN', 'warna' => 'bg-rose-100 text-rose-800 border-rose-300'],
                            default => ['teks' => $shipment->current_status, 'warna' => 'bg-slate-100 text-slate-700']
                        };
                    @endphp
                    <span class="px-3.5 py-1 rounded-full text-xs font-bold border uppercase tracking-wider {{ $statusBadge['warna'] }}">
                        {{ $statusBadge['teks'] }}
                    </span>

                    @if($shipment->is_delayed)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300 flex items-center space-x-1.5 shadow-sm">
                            <i class="fa-solid fa-clock-rotate-left text-[11px]"></i>
                            <span>TERLAMBAT +{{ $shipment->delay_hours }} JAM ({{ $shipment->delay_severity }})</span>
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300 flex items-center space-x-1.5 shadow-sm">
                            <i class="fa-solid fa-check text-[11px]"></i>
                            <span>SESUAI JADWAL (ON SCHEDULE)</span>
                        </span>
                    @endif
                </div>

                <div class="mt-3 text-xs text-slate-500 flex flex-wrap items-center gap-x-4 gap-y-1.5">
                    <span><strong class="text-slate-700">Pelayaran:</strong> {{ $shipment->carrier->name }}</span>
                    <span>•</span>
                    <span><strong class="text-slate-700">Jenis Kargo:</strong> {{ $shipment->cargo_type }}</span>
                    <span>•</span>
                    <span><strong class="text-slate-700">Berat Kotor:</strong> {{ number_format($shipment->weight, 0) }} kg ({{ $shipment->volume }} CBM)</span>
                </div>
            </div>

            <!-- Rute Pelabuhan Asal & Tujuan -->
            <div class="flex items-center justify-between sm:justify-start gap-3 sm:space-x-6 bg-slate-50 p-4 sm:p-5 rounded-2xl border border-slate-100">
                <div class="text-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Pelabuhan Asal</span>
                    <span class="font-extrabold text-slate-800 text-sm block">{{ $shipment->origin->city }}</span>
                    <span class="text-[11px] text-slate-500 font-mono">{{ $shipment->origin->code }}</span>
                </div>
                <div class="text-sky-500 flex flex-col items-center">
                    <i class="fa-solid fa-ship text-sm mb-0.5"></i>
                    <i class="fa-solid fa-arrow-right-long text-lg"></i>
                </div>
                <div class="text-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Pelabuhan Tujuan</span>
                    <span class="font-extrabold text-slate-800 text-sm block">{{ $shipment->destination->city }}</span>
                    <span class="text-[11px] text-slate-500 font-mono">{{ $shipment->destination->code }}</span>
                </div>
            </div>
        </div>

        <!-- Progres Bar Perjalanan Kargo -->
        <div class="pt-6">
            <div class="flex justify-between text-xs font-bold text-slate-600 mb-2">
                <span>Kemajuan Pelayaran (Journey Progress)</span>
                <span class="text-sky-600">{{ $shipment->getProgressPercent() }}% Selesai</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5">
                <div class="bg-gradient-to-r from-sky-500 via-cyan-400 to-emerald-400 h-2 rounded-full transition-all duration-700" style="width: {{ $shipment->getProgressPercent() }}%"></div>
            </div>
            <div class="grid grid-cols-4 text-center mt-3 text-[11px] font-bold text-slate-400">
                <span class="{{ $shipment->getProgressPercent() >= 25 ? 'text-sky-600' : '' }}">Terpesan (Booked)</span>
                <span class="{{ $shipment->getProgressPercent() >= 50 ? 'text-sky-600' : '' }}">Diangkut (Picked Up)</span>
                <span class="{{ $shipment->getProgressPercent() >= 75 ? 'text-sky-600' : '' }}">Dalam Pelayaran (Transit)</span>
                <span class="{{ $shipment->getProgressPercent() >= 100 ? 'text-emerald-600' : '' }}">Tiba / Selesai (Delivered)</span>
            </div>
        </div>
    </div>

    <!-- Banner Peringatan Keterlambatan / Gangguan Operasional -->
    @if($shipment->is_delayed || $shipment->exceptions->isNotEmpty())
        <div class="mb-6 rounded-3xl bg-amber-50 border border-amber-200 p-6 shadow-sm">
            <div class="flex items-start space-x-3.5">
                <div class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0 mt-0.5 shadow-sm">
                    <i class="fa-solid fa-triangle-exclamation text-lg"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-extrabold text-amber-900">
                        Pemberitahuan Khusus Operasional Maritim
                    </h4>
                    @if($shipment->is_delayed)
                        <p class="text-xs text-amber-800 mt-1 leading-relaxed">
                            <strong>Penyesuaian Estimasi Waktu Tiba (ETA):</strong> Kargo teridentifikasi mengalami deviasi waktu kedatangan selama <strong>{{ $shipment->delay_hours }} Jam</strong> (Tingkat Keparahan: <strong>{{ $shipment->delay_severity }}</strong>).
                            @if($shipment->delay_reason)
                                <br><span class="text-amber-900 font-semibold">Alasan Gangguan:</span> {{ $shipment->delay_reason }}
                            @endif
                        </p>
                    @endif
                    @foreach($shipment->exceptions as $exc)
                        <div class="mt-2.5 text-xs text-amber-900 bg-amber-100/80 p-3 rounded-xl border border-amber-200">
                            <span class="font-bold uppercase">[{{ $exc->exception_type }} - {{ $exc->severity }}]:</span> {{ $exc->description }}
                            <div class="text-[10px] text-amber-700 mt-1 font-mono">Waktu Deteksi: {{ $exc->detected_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Grid Konten: Peta & Telemetri BMKG (Kiri 2 Kolom), Timeline (Kanan 1 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Peta Interaktif & Telemetri BMKG -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Peta Rute Leaflet.js -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-solid fa-map-location-dot text-sky-600 text-lg"></i>
                        <span class="font-extrabold text-sm text-slate-900">Peta Rute Navigasi & Posisi Live Kargo</span>
                    </div>
                    <span class="text-xs text-slate-500 font-medium">
                        Posisi Terkini: <strong class="text-slate-800">{{ $currentLocationName }}</strong>
                    </span>
                </div>

                <!-- Container Leaflet Map -->
                <div id="cargomap" class="h-96 w-full z-0"></div>

                <div class="p-4 bg-slate-50 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-600 gap-2">
                    <div class="flex items-center space-x-4">
                        <span class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block shadow-sm"></span> <span>Pelabuhan Asal</span></span>
                        <span class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-blue-500 inline-block shadow-sm"></span> <span>Checkpoint Transit</span></span>
                        <span class="flex items-center space-x-1.5"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block shadow-sm"></span> <span>Pelabuhan Tujuan</span></span>
                    </div>
                    <div class="text-[11px] text-slate-400 font-medium">
                        OpenStreetMap & Leaflet Engine (Slide 09)
                    </div>
                </div>
            </div>

            <!-- Kartu Telemetri Cuaca Maritim BMKG Realtime Indonesia (Slide 09) -->
            <div class="ocean-gradient rounded-3xl shadow-xl text-white p-6 sm:p-7 border border-slate-700 relative overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-700/80 pb-4 mb-5 gap-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-lg border border-cyan-400/30">
                            <i class="fa-solid fa-cloud-sun"></i>
                        </div>
                        <div>
                            <span class="font-extrabold text-sm block">Prakiraan Cuaca Maritim & Pelabuhan Terkini</span>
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
                    <span>Lokasi: <strong>{{ $destinationWeather['lokasi'] ?? $shipment->destination->name }}</strong></span>
                    <span>REST API Integrasi Cuaca Pelabuhan Indonesia ✓</span>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Timeline Kronologis Perjalanan Kargo -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-timeline text-sky-600"></i>
                        <h3 class="font-extrabold text-slate-900 text-sm">Riwayat Perjalanan (Timeline)</h3>
                    </div>
                    <span class="text-xs text-slate-400 font-bold">
                        {{ $shipment->trackingEvents->count() }} Peristiwa
                    </span>
                </div>

                <!-- Daftar Event Kronologis -->
                <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @forelse($shipment->trackingEvents->sortByDesc('occurred_at') as $index => $event)
                        @php
                            $isException = str_contains($event->event_type, 'EXCEPTION');
                        @endphp
                        <div class="relative">
                            <!-- Bullet Icon -->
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
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-slate-400">
                            Belum ada riwayat milestone perjalanan yang dicatat.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Manifes Barang di Bawah Timeline -->
            @if($shipment->items->isNotEmpty())
                <div class="mt-6 pt-5 border-t border-slate-100">
                    <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Daftar Manifes Kargo</h4>
                    <ul class="text-xs space-y-2 text-slate-600">
                        @foreach($shipment->items as $item)
                            <li class="flex justify-between items-center bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                <div>
                                    <span class="font-semibold text-slate-800 block">{{ $item->item_name }}</span>
                                    <span class="text-[10px] text-slate-400">Qty: {{ $item->quantity }} • HS: {{ $item->hs_code ?? 'N/A' }}</span>
                                </div>
                                <span class="font-mono font-bold text-slate-700">{{ number_format($item->weight_kg, 0) }} kg</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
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
        }).addTo(map).bindPopup('<b>Posisi Live:</b><br>{{ $currentLocationName }}<br>Status: {{ $shipment->current_status }}').openPopup();

        map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
        setTimeout(() => map.invalidateSize(), 200);
    });
</script>
@endpush
@endsection
