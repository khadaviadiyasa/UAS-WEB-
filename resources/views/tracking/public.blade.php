@extends('layouts.app')

@section('content')
<!-- Hero Section Maritim Indonesia -->
<div class="relative overflow-hidden ocean-gradient py-20 text-white">
    <!-- Grid dekoratif halus -->
    <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#38bdf8_1px,transparent_1px)] [background-size:20px_20px]"></div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <!-- Live Tag Telemetri Global -->
        <div class="inline-flex items-center gap-2 rounded-full bg-sky-950/90 px-4 py-1.5 text-xs font-bold text-cyan-300 border border-cyan-800/80 mb-6 shadow-lg shadow-sky-950/50">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
            <span>Global Shipment Visibility &amp; Live Maritime Tracking</span>
        </div>

        <h1 class="text-4xl sm:text-5xl font-black tracking-tight text-white max-w-4xl mx-auto leading-tight">
            Pantau Kargo Petikemas &amp; Kapal <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-sky-300 to-teal-300">Seluruh Dunia Real-Time</span>
        </h1>
        <p class="mt-4 text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
            Platform visibilitas logistik global lintas pelabuhan internasional (Asia, Eropa, Timur Tengah, Amerika) dengan peta interaktif &amp; telemetri cuaca.
        </p>

        <!-- Formulir Pencarian Resi / Kargo -->
        <div class="mt-8 max-w-2xl mx-auto">
            <form action="{{ route('track.search') }}" method="POST" class="sm:flex items-center gap-2 bg-slate-900/95 p-2.5 rounded-2xl border border-slate-700 shadow-2xl backdrop-blur-md">
                @csrf
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-cyan-400">
                        <i class="fa-solid fa-barcode text-lg"></i>
                    </div>
                    <input type="text" name="number" id="tracking_input" required
                        value="{{ old('number', 'CT-202611-001') }}"
                        placeholder="Masukkan nomor kargo / resi (contoh: CT-202611-001)..."
                        class="block w-full pl-11 pr-4 py-3.5 bg-transparent text-white placeholder-slate-400 text-sm focus:outline-none focus:ring-0 border-0 font-mono">
                </div>
                <button type="submit"
                    class="mt-2 sm:mt-0 w-full sm:w-auto px-7 py-3.5 bg-gradient-to-r from-sky-500 to-cyan-500 hover:from-sky-400 hover:to-cyan-400 text-white font-bold rounded-xl text-xs uppercase tracking-wider shadow-lg shadow-sky-500/30 transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Lacak Kargo</span>
                </button>
            </form>

            <!-- Tombol Resi Sampel Global & Domestik -->
            <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-300">
                <span class="font-bold text-slate-400">Sampel Global &amp; Domestik:</span>
                <button type="button" onclick="setNomorResi('CT-202611-005')" class="px-3 py-1.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 text-cyan-300 border border-slate-700 font-mono transition flex items-center space-x-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                    <span>CT-202611-005 (Jakarta → Rotterdam)</span>
                </button>
                <button type="button" onclick="setNomorResi('CT-202611-006')" class="px-3 py-1.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 text-emerald-300 border border-slate-700 font-mono transition flex items-center space-x-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>CT-202611-006 (Shanghai → Los Angeles)</span>
                </button>
                <button type="button" onclick="setNomorResi('CT-202611-007')" class="px-3 py-1.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 text-purple-300 border border-slate-700 font-mono transition flex items-center space-x-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
                    <span>CT-202611-007 (Dubai → Rotterdam)</span>
                </button>
                <button type="button" onclick="setNomorResi('CT-202611-001')" class="px-3 py-1.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 text-amber-300 border border-slate-700 font-mono transition flex items-center space-x-1.5 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <span>CT-202611-001 (Jakarta → Surabaya)</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Global Live Interactive Map Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20 pb-12">
    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-300/60 border border-slate-200 overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center border border-sky-100">
                    <i class="fa-solid fa-earth-asia text-lg"></i>
                </div>
                <div>
                    <div class="flex items-center space-x-2">
                        <h2 class="font-extrabold text-sm sm:text-base text-slate-900">Peta Pelacakan Kargo Global</h2>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            LIVE SYNC (15s)
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">Klik kapal atau pelabuhan di perairan dunia untuk melacak rute &amp; posisi terkini</p>
                </div>
            </div>

            <!-- Interactive Filter & Refresh Controls -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button type="button" onclick="setMapFilter('ALL')" id="filter-ALL" class="map-filter-btn px-3 py-1.5 rounded-xl font-bold bg-sky-600 text-white transition">Semua</button>
                <button type="button" onclick="setMapFilter('IN_TRANSIT')" id="filter-IN_TRANSIT" class="map-filter-btn px-3 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Dalam Pelayaran</button>
                <button type="button" onclick="setMapFilter('DELAYED')" id="filter-DELAYED" class="map-filter-btn px-3 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Terlambat</button>
                <button type="button" onclick="setMapFilter('DELIVERED')" id="filter-DELIVERED" class="map-filter-btn px-3 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">Tiba</button>
                <button type="button" onclick="fetchLiveMapData()" class="px-3 py-1.5 rounded-xl font-bold bg-slate-900 text-white hover:bg-slate-800 transition flex items-center space-x-1.5">
                    <i class="fa-solid fa-rotate" id="sync-icon"></i>
                    <span>Sync</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4">
            <!-- Map Canvas -->
            <div class="lg:col-span-3 relative">
                <div id="global-trace-map" class="w-full h-[340px] sm:h-[420px] lg:h-[500px] z-0"></div>
            </div>

            <!-- Interactive Vessel List Sidebar -->
            <div class="border-t lg:border-t-0 lg:border-l border-slate-100 bg-slate-50/70 p-4 flex flex-col h-72 lg:h-[500px]">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Armada di Perairan</h3>
                    <span id="vessel-count" class="text-[11px] font-mono font-bold px-2 py-0.5 rounded-full bg-sky-100 text-sky-800">{{ $activeShipments->count() }}</span>
                </div>
                <div id="vessel-list" class="space-y-2.5 overflow-y-auto pr-1 flex-1">
                    <!-- Populated dynamically by JS -->
                </div>
                <div class="pt-3 mt-2 border-t border-slate-200 text-[10px] text-slate-400 flex items-center justify-between">
                    <span id="last-sync-time">Sync: Baru saja</span>
                    <span>DB Live Poll</span>
                </div>
            </div>
        </div>

        <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
            <div class="flex items-center space-x-4">
                <span class="flex items-center space-x-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-500 inline-block"></span><span>Pelabuhan Global ({{ $locations->count() }})</span></span>
                <span class="flex items-center space-x-1.5"><i class="fa-solid fa-ship text-emerald-600"></i><span>Kapal On-Schedule</span></span>
                <span class="flex items-center space-x-1.5"><i class="fa-solid fa-ship text-amber-500"></i><span>Kapal Terlambat</span></span>
            </div>
            <span>&copy; OpenStreetMap contributors • Leaflet.js</span>
        </div>
    </div>
</div>

<style>
    .ship-marker-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 9999px;
        color: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        border: 2px solid #fff;
        transition: transform 0.2s ease;
    }
    .ship-marker-icon:hover {
        transform: scale(1.2);
    }
</style>

<script>
    function setNomorResi(nomor) {
        document.getElementById('tracking_input').value = nomor;
    }

    let worldMap;
    let routeLayerGroup;
    let currentFilter = 'ALL';
    let cachedShipments = @json($activeShipments);
    let markerMap = {};

    function setMapFilter(filter) {
        currentFilter = filter;
        document.querySelectorAll('.map-filter-btn').forEach(btn => {
            btn.className = 'map-filter-btn px-3 py-1.5 rounded-xl font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition';
        });
        const activeBtn = document.getElementById('filter-' + filter);
        if (activeBtn) {
            activeBtn.className = 'map-filter-btn px-3 py-1.5 rounded-xl font-bold bg-sky-600 text-white transition';
        }
        renderShipmentsOnMap(cachedShipments);
    }

    function focusVessel(shipmentNumber) {
        const marker = markerMap[shipmentNumber];
        if (marker && worldMap) {
            worldMap.flyTo(marker.getLatLng(), 5, { duration: 1.0 });
            marker.openPopup();
        }
    }

    function renderShipmentsOnMap(shipments) {
        if (!routeLayerGroup) return;
        routeLayerGroup.clearLayers();
        markerMap = {};

        const filtered = shipments.filter(s => {
            if (currentFilter === 'IN_TRANSIT') return s.current_status === 'IN_TRANSIT';
            if (currentFilter === 'DELAYED') return Boolean(s.is_delayed);
            if (currentFilter === 'DELIVERED') return s.current_status === 'DELIVERED';
            return true;
        });

        document.getElementById('vessel-count').textContent = filtered.length;
        const listEl = document.getElementById('vessel-list');
        listEl.innerHTML = '';

        filtered.forEach(function (s) {
            if (!s.origin || !s.destination) return;
            const oLat = parseFloat(s.origin.latitude);
            const oLng = parseFloat(s.origin.longitude);
            const dLat = parseFloat(s.destination.latitude);
            const dLng = parseFloat(s.destination.longitude);

            const points = [[oLat, oLng]];
            let curLat = oLat;
            let curLng = oLng;
            let curLocationName = s.origin.name;

            if (Array.isArray(s.tracking_events)) {
                s.tracking_events.forEach(ev => {
                    if (ev.latitude !== null && ev.longitude !== null) {
                        const lat = parseFloat(ev.latitude);
                        const lng = parseFloat(ev.longitude);
                        points.push([lat, lng]);
                        curLat = lat;
                        curLng = lng;
                        if (ev.location_name) curLocationName = ev.location_name;
                    }
                });
            }
            points.push([dLat, dLng]);

            const isDelayed = Boolean(s.is_delayed);
            const color = isDelayed ? '#f59e0b' : (s.current_status === 'DELIVERED' ? '#10b981' : '#0284c7');

            L.polyline(points, {
                color: color,
                weight: 2.5,
                opacity: 0.75,
                dashArray: s.current_status === 'DELIVERED' ? null : '6, 6'
            }).addTo(routeLayerGroup);

            const iconHtml = `<div class="ship-marker-icon" style="background:${color}"><i class="fa-solid fa-ship text-xs"></i></div>`;
            const shipIcon = L.divIcon({
                html: iconHtml,
                className: '',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            const marker = L.marker([curLat, curLng], { icon: shipIcon }).addTo(routeLayerGroup);
            marker.bindPopup(
                `<div class="text-xs space-y-1.5 min-w-[200px]">
                    <div class="flex items-center justify-between">
                        <span class="font-bold font-mono text-sky-700">${s.shipment_number}</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold ${isDelayed ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'}">${isDelayed ? 'DELAYED +' + s.delay_hours + 'h' : 'ON TIME'}</span>
                    </div>
                    <div class="font-semibold text-slate-800">${s.origin.city} &rarr; ${s.destination.city}</div>
                    <div class="text-[11px] text-slate-500">Posisi: ${curLocationName}</div>
                    <div class="text-[11px] text-slate-500">Status: <strong>${s.current_status}</strong></div>
                    <button type="button" onclick="setNomorResi('${s.shipment_number}'); document.querySelector('form[action*=track]').submit();" class="w-full mt-1 px-2.5 py-1.5 bg-sky-600 hover:bg-sky-500 text-white rounded-lg text-[11px] font-bold transition">Lacak Detail &amp; Cuaca</button>
                </div>`
            );
            markerMap[s.shipment_number] = marker;

            const card = document.createElement('button');
            card.type = 'button';
            card.onclick = () => focusVessel(s.shipment_number);
            card.className = 'w-full text-left bg-white p-3 rounded-xl border border-slate-200 hover:border-sky-400 hover:shadow-md transition';
            card.innerHTML = `
                <div class="flex items-center justify-between mb-1">
                    <span class="font-mono font-bold text-[11px] text-sky-700">${s.shipment_number}</span>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold ${isDelayed ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'}">${s.current_status}</span>
                </div>
                <div class="text-[11px] font-semibold text-slate-800 truncate">${s.origin.city} &rarr; ${s.destination.city}</div>
                <div class="text-[10px] text-slate-400 truncate mt-0.5"><i class="fa-solid fa-location-dot mr-1"></i>${curLocationName}</div>
            `;
            listEl.appendChild(card);
        });
    }

    async function fetchLiveMapData() {
        const icon = document.getElementById('sync-icon');
        if (icon) icon.classList.add('fa-spin');
        try {
            const res = await fetch('/api/live-map');
            if (res.ok) {
                const json = await res.json();
                if (Array.isArray(json.shipments)) {
                    cachedShipments = json.shipments;
                    renderShipmentsOnMap(cachedShipments);
                    const nowStr = new Date().toLocaleTimeString('id-ID');
                    document.getElementById('last-sync-time').textContent = 'Sync: ' + nowStr;
                }
            }
        } catch (e) {
            console.warn('Live map sync skipped:', e);
        } finally {
            if (icon) icon.classList.remove('fa-spin');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const mapEl = document.getElementById('global-trace-map');
        if (!mapEl || typeof L === 'undefined') return;

        worldMap = L.map('global-trace-map', {
            worldCopyJump: true
        }).setView([15, 65], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 18
        }).addTo(worldMap);

        const locations = @json($locations);
        locations.forEach(function (loc) {
            if (loc.latitude && loc.longitude) {
                L.circleMarker([parseFloat(loc.latitude), parseFloat(loc.longitude)], {
                    radius: 4.5,
                    color: '#0369a1',
                    fillColor: '#38bdf8',
                    fillOpacity: 0.9,
                    weight: 1.5
                }).addTo(worldMap).bindPopup(
                    `<div class="text-xs"><strong>${loc.name}</strong> (${loc.code})<br>${loc.city}, ${loc.country}</div>`
                );
            }
        });

        routeLayerGroup = L.layerGroup().addTo(worldMap);
        renderShipmentsOnMap(cachedShipments);

        // Auto-sync live database every 15 seconds
        setInterval(fetchLiveMapData, 15000);
        setTimeout(() => worldMap.invalidateSize(), 200);
    });
</script>
@endsection
