@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                Exception Management Desk
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Monitor disruptions: Customs Holds, Weather Diversions, Congestion, and Misroutes (Slide 08)
            </p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-5 mb-6">
        <form method="GET" action="{{ route('exceptions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Exception Type</label>
                <select name="type" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg bg-white">
                    <option value="">All Types</option>
                    @foreach(['CUSTOMS_HOLD', 'WEATHER_DELAY', 'PORT_CONGESTION', 'DAMAGED', 'MISROUTED', 'DOCUMENTATION_ISSUE'] as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg bg-white">
                    <option value="">All Statuses</option>
                    <option value="OPEN" {{ request('status') === 'OPEN' ? 'selected' : '' }}>OPEN</option>
                    <option value="INVESTIGATING" {{ request('status') === 'INVESTIGATING' ? 'selected' : '' }}>INVESTIGATING</option>
                    <option value="RESOLVED" {{ request('status') === 'RESOLVED' ? 'selected' : '' }}>RESOLVED</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Severity</label>
                <select name="severity" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg bg-white">
                    <option value="">All Severities</option>
                    <option value="LOW" {{ request('severity') === 'LOW' ? 'selected' : '' }}>LOW</option>
                    <option value="MEDIUM" {{ request('severity') === 'MEDIUM' ? 'selected' : '' }}>MEDIUM</option>
                    <option value="HIGH" {{ request('severity') === 'HIGH' ? 'selected' : '' }}>HIGH</option>
                    <option value="CRITICAL" {{ request('severity') === 'CRITICAL' ? 'selected' : '' }}>CRITICAL</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold transition">
                    Filter Exceptions
                </button>
                <a href="{{ route('exceptions.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-semibold transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Exceptions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        @forelse($exceptions as $exc)
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                            {{ $exc->severity === 'CRITICAL' || $exc->severity === 'HIGH' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $exc->severity }} Severity
                        </span>

                        <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider
                            {{ $exc->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                            {{ $exc->status }}
                        </span>
                    </div>

                    <h3 class="text-sm font-bold text-slate-900 mb-1">
                        {{ $exc->exception_type }}
                    </h3>

                    <div class="text-xs text-sky-600 font-mono font-bold mb-3">
                        <a href="{{ route('shipments.show', $exc->shipment) }}" class="hover:underline">
                            Shipment #{{ $exc->shipment->shipment_number }}
                        </a>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed mb-4">
                        {{ $exc->description }}
                    </p>

                    @if($exc->resolution_notes)
                        <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-100 text-xs text-emerald-800 mb-3">
                            <strong class="block text-[11px] font-bold uppercase text-emerald-900">Resolution Notes:</strong>
                            {{ $exc->resolution_notes }}
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                    <div>
                        <span>Detected: {{ $exc->detected_at->format('M d, H:i') }}</span>
                    </div>
                    @if($exc->status !== 'RESOLVED' && auth()->user()->canManageShipments())
                        <button type="button" onclick="openResolveModal({{ $exc->id }}, '{{ $exc->exception_type }}')" class="px-3 py-1 bg-amber-600 hover:bg-amber-500 text-white font-semibold rounded-lg text-xs transition">
                            Resolve
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-2xl p-12 text-center text-slate-400 text-sm border border-slate-100">
                <i class="fa-solid fa-circle-check text-4xl text-emerald-400 mb-3 block"></i>
                No operational exceptions recorded under current filters.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div>
        {{ $exceptions->links() }}
    </div>
</div>

<!-- Resolve Exception Modal -->
<div id="resolve-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>Resolve Operational Exception</span>
            </h3>
            <button type="button" onclick="closeModal('resolve-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <form id="resolve-form" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="RESOLVED">
            
            <p id="resolve-type-text" class="text-xs text-slate-600 font-semibold"></p>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Resolution Notes <span class="text-red-500">*</span></label>
                <textarea name="resolution_notes" rows="3" required placeholder="Describe corrective measures taken..."
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg"></textarea>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeModal('resolve-modal')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs rounded-xl shadow-md">
                    Mark Resolved
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
    function openResolveModal(id, type) {
        document.getElementById('resolve-form').action = '/exceptions/' + id;
        document.getElementById('resolve-type-text').textContent = 'Resolving Exception: ' + type;
        openModal('resolve-modal');
    }
</script>
@endsection

