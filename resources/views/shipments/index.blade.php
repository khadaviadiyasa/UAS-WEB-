@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <!-- Header Direktori Kargo -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Direktori & Manajemen Kargo Maritim
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Pencarian, pemfilteran server-side, dan pemantauan distribusi muatan pelabuhan Indonesia
            </p>
        </div>

        @if(auth()->user()->canManageShipments())
            <a href="{{ route('shipments.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-bold text-xs rounded-2xl shadow-lg shadow-sky-600/25 transition flex items-center space-x-2 self-start sm:self-auto">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Daftarkan Kargo Baru</span>
            </a>
        @endif
    </div>

    <!-- Panel Filter & Pencarian Server-Side (Slide 10) -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 mb-6">
        <form method="GET" action="{{ route('shipments.index') }}" class="space-y-3.5">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5">
                <!-- Kata Kunci Resi / Komoditas -->
                <div class="lg:col-span-2">
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Cari Nomor Resi / Komoditas</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: CT-202611, Elektronik, Kopi..."
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 transition">
                </div>

                <!-- Filter Status Lifecycle -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Status Kargo</label>
                    <select name="status" class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Semua Status</option>
                        @php
                            $stList = [
                                'CREATED' => 'TERDAFTAR (Created)',
                                'BOOKED' => 'TERPESAN (Booked)',
                                'PICKED_UP' => 'DIANGKUT (Picked Up)',
                                'IN_TRANSIT' => 'DALAM PELAYARAN (In Transit)',
                                'DELIVERED' => 'TIBA / SELESAI (Delivered)',
                                'CANCELLED' => 'DIBATALKAN (Cancelled)',
                            ];
                        @endphp
                        @foreach($stList as $code => $label)
                            <option value="{{ $code }}" {{ request('status') === $code ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Armada Pelayaran -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Armada Pelayaran</label>
                    <select name="carrier_id" class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Semua Pelayaran</option>
                        @foreach($carriers as $carrier)
                            <option value="{{ $carrier->id }}" {{ request('carrier_id') == $carrier->id ? 'selected' : '' }}>{{ $carrier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Pelabuhan Asal -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Pelabuhan Asal</label>
                    <select name="origin_id" class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Semua Asal</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('origin_id') == $loc->id ? 'selected' : '' }}>{{ $loc->city }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Pelabuhan Tujuan -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Pelabuhan Tujuan</label>
                    <select name="destination_id" class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Semua Tujuan</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('destination_id') == $loc->id ? 'selected' : '' }}>{{ $loc->city }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5">
                <!-- Filter Status Keterlambatan -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Status Keterlambatan</label>
                    <select name="delay_status" class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Semua (Terlambat &amp; Tepat)</option>
                        <option value="delayed" {{ request('delay_status') === 'delayed' ? 'selected' : '' }}>Hanya yang Terlambat</option>
                        <option value="on_time" {{ request('delay_status') === 'on_time' ? 'selected' : '' }}>Hanya yang Tepat Waktu</option>
                    </select>
                </div>

                <!-- Filter Rentang Tanggal Dari -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Keberangkatan Dari</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                </div>

                <!-- Filter Rentang Tanggal Sampai -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Keberangkatan Sampai</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                </div>

                <!-- Urutkan Berdasarkan -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Urutkan</label>
                    <select name="sort" class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="created_at" {{ request('sort', 'created_at') === 'created_at' ? 'selected' : '' }}>Terbaru Dibuat</option>
                        <option value="expected_departure" {{ request('sort') === 'expected_departure' ? 'selected' : '' }}>Jadwal Berangkat</option>
                        <option value="expected_arrival" {{ request('sort') === 'expected_arrival' ? 'selected' : '' }}>Jadwal SLA Tiba</option>
                        <option value="estimated_arrival" {{ request('sort') === 'estimated_arrival' ? 'selected' : '' }}>Estimasi Tiba (ETA)</option>
                        <option value="shipment_number" {{ request('sort') === 'shipment_number' ? 'selected' : '' }}>Nomor Kargo</option>
                        <option value="current_status" {{ request('sort') === 'current_status' ? 'selected' : '' }}>Status Siklus</option>
                        <option value="is_delayed" {{ request('sort') === 'is_delayed' ? 'selected' : '' }}>Status Delay</option>
                    </select>
                </div>

                <!-- Arah Urutan -->
                <div>
                    <label class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Arah</label>
                    <select name="direction" class="w-full px-3 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="desc" {{ request('direction', 'desc') === 'desc' ? 'selected' : '' }}>Menurun (DESC)</option>
                        <option value="asc" {{ request('direction') === 'asc' ? 'selected' : '' }}>Menaik (ASC)</option>
                    </select>
                </div>

                <!-- Tombol Filter -->
                <div class="flex items-end space-x-2">
                    <button type="submit" class="flex-1 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition flex items-center justify-center space-x-1.5 shadow-md">
                        <i class="fa-solid fa-filter text-[11px]"></i>
                        <span>Terapkan</span>
                    </button>
                    <a href="{{ route('shipments.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition" title="Reset Filter">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data Kargo -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 font-extrabold uppercase tracking-wider">
                    <tr>
                        <th class="py-4 px-4">Nomor Kargo</th>
                        <th class="py-4 px-4">Pelayaran</th>
                        <th class="py-4 px-4">Rute Pelabuhan</th>
                        <th class="py-4 px-4">Komoditas & Tonase</th>
                        <th class="py-4 px-4">Status Siklus</th>
                        <th class="py-4 px-4">Estimasi Tiba (ETA)</th>
                        <th class="py-4 px-4">Status Keterlambatan</th>
                        <th class="py-4 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shipments as $shipment)
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Nomor Resi -->
                            <td class="py-4 px-4 font-mono font-bold text-slate-900">
                                <a href="{{ route('shipments.show', $shipment) }}" class="text-sky-600 hover:text-sky-700 flex items-center space-x-1.5">
                                    <i class="fa-solid fa-box-open text-xs"></i>
                                    <span>{{ $shipment->shipment_number }}</span>
                                </a>
                                @if(auth()->user()->isAdmin())
                                    <div class="text-[10px] text-slate-400 font-sans font-normal mt-0.5">
                                        Klien: {{ $shipment->customer->name }}
                                    </div>
                                @endif
                            </td>

                            <!-- Pelayaran -->
                            <td class="py-4 px-4 font-semibold text-slate-800">
                                {{ $shipment->carrier->name }}
                                <div class="text-[10px] text-slate-400 font-mono">{{ $shipment->carrier->code }}</div>
                            </td>

                            <!-- Rute -->
                            <td class="py-4 px-4 text-slate-700">
                                <div class="font-bold">{{ $shipment->origin->city }} → {{ $shipment->destination->city }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ $shipment->origin->code }} ke {{ $shipment->destination->code }}</div>
                            </td>

                            <!-- Komoditas -->
                            <td class="py-4 px-4 text-slate-600">
                                <div class="max-w-[170px] truncate font-semibold text-slate-800">{{ $shipment->cargo_type }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ number_format($shipment->weight, 0) }} kg • {{ $shipment->volume }} CBM</div>
                            </td>

                            <!-- Status Badge -->
                            <td class="py-4 px-4">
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
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold border uppercase tracking-wider {{ $stBadge['cls'] }}">
                                    {{ $stBadge['teks'] }}
                                </span>
                            </td>

                            <!-- Estimasi ETA -->
                            <td class="py-4 px-4 text-slate-700 font-mono text-[11px]">
                                {{ $shipment->estimated_arrival->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                <div class="text-[10px] text-slate-400">SLA: {{ $shipment->expected_arrival->timezone('Asia/Jakarta')->format('d M') }}</div>
                            </td>

                            <!-- Status Delay (Slide 08) -->
                            <td class="py-4 px-4">
                                @if($shipment->is_delayed)
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-[10px] font-black
                                        {{ $shipment->delay_severity === 'HIGH' ? 'bg-rose-100 text-rose-700 border border-rose-200' : ($shipment->delay_severity === 'MEDIUM' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-yellow-100 text-yellow-800 border border-yellow-200') }}">
                                        <i class="fa-solid fa-clock-rotate-left text-[9px]"></i>
                                        <span>+{{ $shipment->delay_hours }} Jam ({{ $shipment->delay_severity }})</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <i class="fa-solid fa-check text-[9px]"></i>
                                        <span>Tepat Waktu</span>
                                    </span>
                                @endif

                                @if($shipment->openExceptions->isNotEmpty())
                                    <div class="mt-1">
                                        <span class="text-[9px] font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">
                                            {{ $shipment->openExceptions->count() }} Gangguan Aktif
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('shipments.show', $shipment) }}" class="px-3 py-1.5 bg-sky-50 text-sky-600 hover:bg-sky-100 font-bold rounded-xl text-xs transition">
                                        Lacak & Peta
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" onsubmit="return confirm('Hapus permanen kargo #{{ $shipment->shipment_number }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg" title="Hapus">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 text-sm">
                                <i class="fa-solid fa-box-open text-4xl mb-2 block text-slate-300"></i>
                                Tidak ditemukan data pengiriman kargo yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Server-side -->
        <div class="p-4 border-t border-slate-100">
            {{ $shipments->links() }}
        </div>
    </div>
</div>
@endsection
