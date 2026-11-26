@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                System Audit Trail & Security Logs
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Immutable record of mutations, actor credentials, status alterations, and exceptions (Slide 10 & 16)
            </p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200 self-start sm:self-auto">
            <i class="fa-solid fa-shield-halved mr-1"></i> Admin Privileged Access
        </span>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-5 mb-6">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Action Name</label>
                <input type="text" name="action" value="{{ request('action') }}" placeholder="e.g. STATUS_TRANSITION, LOG_EXCEPTION..."
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Entity Type</label>
                <select name="entity_type" class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg bg-white">
                    <option value="">All Entities</option>
                    <option value="Shipment" {{ request('entity_type') === 'Shipment' ? 'selected' : '' }}>Shipment</option>
                    <option value="TrackingEvent" {{ request('entity_type') === 'TrackingEvent' ? 'selected' : '' }}>TrackingEvent</option>
                    <option value="ShipmentException" {{ request('entity_type') === 'ShipmentException' ? 'selected' : '' }}>ShipmentException</option>
                    <option value="Carrier" {{ request('entity_type') === 'Carrier' ? 'selected' : '' }}>Carrier</option>
                    <option value="Location" {{ request('entity_type') === 'Location' ? 'selected' : '' }}>Location</option>
                    <option value="User" {{ request('entity_type') === 'User' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold transition">
                    Filter Logs
                </button>
                <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-semibold transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-4">Timestamp</th>
                        <th class="py-3 px-4">Actor</th>
                        <th class="py-3 px-4">Action</th>
                        <th class="py-3 px-4">Entity</th>
                        <th class="py-3 px-4">Mutation Summary</th>
                        <th class="py-3 px-4">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 text-slate-500 font-mono text-[11px] whitespace-nowrap">
                                {{ $log->created_at->format('Y-m-d H:i:s') }}
                            </td>
                            <td class="py-3 px-4">
                                @if($log->user)
                                    <div class="font-semibold text-slate-800">{{ $log->user->name }}</div>
                                    <div class="text-[10px] text-slate-400 capitalize">{{ $log->user->role }}</div>
                                @else
                                    <span class="text-slate-400 italic">System / Guest</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-mono font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded text-[10px] border border-slate-200">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-700">
                                {{ $log->entity_type }} #{{ $log->entity_id }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                @if($log->old_values || $log->new_values)
                                    <details class="cursor-pointer">
                                        <summary class="text-sky-600 hover:underline font-semibold text-[11px]">View JSON Diff</summary>
                                        <div class="mt-2 p-2 bg-slate-900 text-slate-200 rounded-lg font-mono text-[10px] max-w-sm overflow-x-auto">
                                            @if($log->old_values)
                                                <div class="text-rose-400 font-bold">Old: {{ json_encode($log->old_values, JSON_PRETTY_PRINT) }}</div>
                                            @endif
                                            @if($log->new_values)
                                                <div class="text-emerald-400 font-bold mt-1">New: {{ json_encode($log->new_values, JSON_PRETTY_PRINT) }}</div>
                                            @endif
                                        </div>
                                    </details>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-400 text-[11px]">
                                {{ $log->ip_address }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                No audit log records captured.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection

