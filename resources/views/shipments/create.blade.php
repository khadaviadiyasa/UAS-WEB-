@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Pendaftaran Kargo Petikemas Baru
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Konfigurasikan pelabuhan asal, pelabuhan tujuan, armada pelayaran, jadwal, dan manifes muatan
            </p>
        </div>
        <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-slate-500 hover:text-sky-600 transition">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Daftar Kargo
        </a>
    </div>

    <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Bagian 1: Data Rute & Klien -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7 space-y-4">
            <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-anchor text-sky-600"></i>
                <span>Informasi Rute Pelayaran & Klien Pemilik Kargo</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Customer -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Klien / Pemilik Kargo (Customer) <span class="text-rose-500">*</span>
                    </label>
                    <select name="customer_id" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Pilih Klien Pelanggan</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" {{ old('customer_id') == $cust->id ? 'selected' : '' }}>
                                {{ $cust->name }} ({{ $cust->company_name ?? 'Perorangan' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Carrier -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Armada Pelayaran (Shipping Line) <span class="text-rose-500">*</span>
                    </label>
                    <select name="carrier_id" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Pilih Operator Pelayaran</option>
                        @foreach($carriers as $car)
                            <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                                {{ $car->name }} (Kode: {{ $car->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Origin -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Pelabuhan Muat Asal (Origin Port) <span class="text-rose-500">*</span>
                    </label>
                    <select name="origin_id" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Pilih Pelabuhan Asal</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}) - {{ $loc->code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Destination -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Pelabuhan Bongkar Tujuan (Destination Port) <span class="text-rose-500">*</span>
                    </label>
                    <select name="destination_id" required class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 bg-white">
                        <option value="">Pilih Pelabuhan Tujuan</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}) - {{ $loc->code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Cargo Type -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Uraian Komoditas Kargo <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="cargo_type" required value="{{ old('cargo_type') }}"
                        placeholder="Contoh: Komponen Otomotif, Biji Kopi Toraja Ekspor, Logistik Pangan Nusantara..."
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>

                <!-- Weight & Volume -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Total Berat Kotor (Gross Weight kg) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" step="0.01" name="weight" required value="{{ old('weight') }}" placeholder="25000"
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Total Volume Muatan (CBM) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" step="0.01" name="volume" required value="{{ old('volume') }}" placeholder="68.5"
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
            </div>
        </div>

        <!-- Bagian 2: Jadwal Pelayaran & Aturan ETA Deterministik (Slide 08) -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7 space-y-4">
            <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3 flex items-center space-x-2">
                <i class="fa-solid fa-clock text-sky-600"></i>
                <span>Jadwal Pelayaran & Estimasi Kedatangan (Engine ETA)</span>
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Rencana Berangkat (ETD) <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" name="expected_departure" required value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Jadwal Tiba Kontrak (SLA) <span class="text-rose-500">*</span>
                    </label>
                    <input type="datetime-local" name="expected_arrival" required value="{{ old('expected_arrival', now()->addDays(4)->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Estimasi Tiba Terkini (ETA)
                    </label>
                    <input type="datetime-local" name="estimated_arrival" value="{{ old('estimated_arrival', now()->addDays(4)->format('Y-m-d\TH:i')) }}"
                        class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">
                    <span class="text-[10px] text-slate-400 block mt-1">Jika ETA &gt; Kontrak SLA, sistem otomatis menandai terlambat.</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Instruksi Khusus / Catatan Lapangan
                </label>
                <textarea name="notes" rows="2" placeholder="Contoh: Peti kemas suhu dingin (Reefer), Segel bea cukai terpasang..."
                    class="w-full px-3.5 py-2.5 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500">{{ old('notes') }}</textarea>
            </div>
        </div>

        <!-- Bagian 3: Manifes Detail Barang (Slide 11) -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-6 sm:p-7 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-sm font-extrabold text-slate-900 flex items-center space-x-2">
                    <i class="fa-solid fa-boxes-packing text-sky-600"></i>
                    <span>Daftar Rincian Manifes Muatan (Line Items)</span>
                </h3>
                <button type="button" onclick="tambahBarisBarang()" class="px-3 py-1.5 bg-sky-50 hover:bg-sky-100 text-sky-600 rounded-xl font-bold text-xs transition flex items-center space-x-1">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    <span>Tambah Baris</span>
                </button>
            </div>

            <div id="items-container" class="space-y-3">
                <!-- Baris Pertama Bawaan -->
                <div class="item-row p-3.5 bg-slate-50 rounded-2xl border border-slate-200 grid grid-cols-1 sm:grid-cols-6 gap-2.5">
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-600 uppercase">Nama Barang</label>
                        <input type="text" name="items[0][item_name]" required placeholder="Contoh: Modul Baterai Otomotif"
                            class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase">Jumlah (Qty)</label>
                        <input type="number" name="items[0][quantity]" required value="1" min="1"
                            class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase">Berat (kg)</label>
                        <input type="number" step="0.01" name="items[0][weight_kg]" required value="5000"
                            class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase">HS Code</label>
                        <input type="text" name="items[0][hs_code]" placeholder="8507.20"
                            class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white font-mono">
                    </div>
                    <div class="flex items-end">
                        <button type="button" onclick="this.closest('.item-row').remove()" class="w-full py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition border border-rose-200">
                            <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex justify-end space-x-3 pt-2">
            <a href="{{ route('shipments.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-2xl text-xs transition">
                Batal
            </a>
            <button type="submit" class="px-7 py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-bold rounded-2xl text-xs shadow-lg shadow-sky-600/25 transition">
                Simpan & Daftarkan Kargo
            </button>
        </div>
    </form>
</div>

<script>
    let barisIndex = 1;
    function tambahBarisBarang() {
        const container = document.getElementById('items-container');
        const row = document.createElement('div');
        row.className = 'item-row p-3.5 bg-slate-50 rounded-2xl border border-slate-200 grid grid-cols-1 sm:grid-cols-6 gap-2.5';
        row.innerHTML = `
            <div class="sm:col-span-2">
                <label class="block text-[10px] font-bold text-slate-600 uppercase">Nama Barang</label>
                <input type="text" name="items[${barisIndex}][item_name]" required placeholder="Nama komoditas"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase">Jumlah (Qty)</label>
                <input type="number" name="items[${barisIndex}][quantity]" required value="1" min="1"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase">Berat (kg)</label>
                <input type="number" step="0.01" name="items[${barisIndex}][weight_kg]" required value="1000"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase">HS Code</label>
                <input type="text" name="items[${barisIndex}][hs_code]" placeholder="8471.50"
                    class="w-full px-3 py-2 text-xs border border-slate-300 rounded-xl bg-white font-mono">
            </div>
            <div class="flex items-end">
                <button type="button" onclick="this.closest('.item-row').remove()" class="w-full py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition border border-rose-200">
                    <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                </button>
            </div>
        `;
        container.appendChild(row);
        barisIndex++;
    }
</script>
@endsection
