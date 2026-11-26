@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                Logistics Carriers Directory
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Integrated maritime shipping lines and global freight forwarders
            </p>
        </div>

        @if(auth()->user()->isAdmin())
            <button type="button" onclick="openModal('add-carrier-modal')" class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs rounded-xl shadow-md transition flex items-center space-x-2 self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                <span>Add New Carrier</span>
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($carriers as $carrier)
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-black font-mono text-base border border-sky-100">
                            {{ $carrier->code }}
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $carrier->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $carrier->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-slate-900 mb-1">
                        {{ $carrier->name }}
                    </h3>

                    <div class="space-y-1.5 text-xs text-slate-500 mt-3">
                        @if($carrier->contact_email)
                            <div class="flex items-center space-x-2">
                                <i class="fa-regular fa-envelope text-slate-400 w-4"></i>
                                <span>{{ $carrier->contact_email }}</span>
                            </div>
                        @endif
                        @if($carrier->contact_phone)
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-phone text-slate-400 w-4"></i>
                                <span>{{ $carrier->contact_phone }}</span>
                            </div>
                        @endif
                        @if($carrier->website)
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-globe text-slate-400 w-4"></i>
                                <a href="{{ $carrier->website }}" target="_blank" class="text-sky-600 hover:underline truncate">
                                    {{ $carrier->website }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Assigned Shipments:</span>
                    <span class="font-bold text-slate-800 font-mono">{{ $carrier->shipments_count }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Add Carrier Modal -->
@if(auth()->user()->isAdmin())
<div id="add-carrier-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 border border-slate-100">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="text-sm font-bold text-slate-900 flex items-center space-x-2">
                <i class="fa-solid fa-truck-fast text-sky-600"></i>
                <span>Register Logistics Carrier</span>
            </h3>
            <button type="button" onclick="closeModal('add-carrier-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>

        <form action="{{ route('carriers.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Carrier Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" required placeholder="e.g. MSK, HLC, FDX" maxlength="10"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg uppercase">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Full Carrier Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" required placeholder="e.g. Maersk Line Ltd"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Support Email</label>
                <input type="email" name="contact_email" placeholder="support@carrier.com"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Support Phone</label>
                <input type="text" name="contact_phone" placeholder="+1 800-xxxx"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Official Website</label>
                <input type="url" name="website" placeholder="https://www.carrier.com"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-lg">
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeModal('add-carrier-modal')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs rounded-xl shadow-md">
                    Save Carrier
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

