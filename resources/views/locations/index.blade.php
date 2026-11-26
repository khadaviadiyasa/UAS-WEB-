@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                Global Ports & Locations Directory
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Geo-referenced maritime ports, airport hubs, and distribution centers (Slide 09)
            </p>
        </div>

        @if(auth()->user()->isAdmin())
            <button type="button" onclick="openModal('add-location-modal')" class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs rounded-xl shadow-md transition flex items-center space-x-2 self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                <span>Add New Location</span>
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($locations as $loc)
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold font-mono bg-sky-50 text-sky-700 border border-sky-200 uppercase">
                            {{ $loc->code }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            {{ $loc->type }}
                        </span>
                    </div>

                    <h3 class="text-sm font-bold text-slate-900 mb-1">
                        {{ $loc->name }}
                    </h3>
                    <div class="text-xs text-slate-500">
                        {{ $loc->city }}, {{ $loc->country }}
                    </div>

                    <div class="mt-4 p-2.5 bg-slate-50 rounded-xl font-mono text-[11px] text-slate-600 border border-slate-100">
                        <div>Lat: {{ number_format($loc->latitude, 5) }}</div>
                        <div>Lng: {{ number_format($loc->longitude, 5) }}</div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                    <span>Origin: {{ $loc->origin_shipments_count }}</span>
                    <span>Dest: {{ $loc->destination_shipments_count }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Add Location Modal -->
@if(auth()->user()->isAdmin())
<div id="add-location-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <i class="fa-solid fa-location-dot text-sky-600"></i>
                <span>Register Location Point</span>
            </h3>
            <button type="button" onclick="closeModal('add-location-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <form action="{{ route('locations.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Location Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" required placeholder="e.g. SGSIN, NLRTM" maxlength="10"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg uppercase">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Location Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" required placeholder="e.g. Port of Singapore"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">City <span class="text-red-500">*</span></label>
                    <input type="text" name="city" required placeholder="Singapore"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Country <span class="text-red-500">*</span></label>
                    <input type="text" name="country" required placeholder="Singapore"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Location Type <span class="text-red-500">*</span></label>
                <select name="type" required class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg bg-white">
                    <option value="PORT" selected>PORT (Maritime Port)</option>
                    <option value="AIRPORT">AIRPORT (Air Cargo Hub)</option>
                    <option value="WAREHOUSE">WAREHOUSE (Distribution Center)</option>
                    <option value="HUB">HUB (Inland Transit Hub)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Latitude <span class="text-red-500">*</span></label>
                    <input type="number" step="0.0000001" name="latitude" required placeholder="1.29027"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Longitude <span class="text-red-500">*</span></label>
                    <input type="number" step="0.0000001" name="longitude" required placeholder="103.8519"
                        class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
                </div>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeModal('add-location-modal')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs rounded-xl shadow-md">
                    Save Location
                </button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
</script>
@endsection

