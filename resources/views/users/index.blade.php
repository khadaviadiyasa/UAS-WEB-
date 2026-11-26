@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                Manajemen Pengguna & Hak Akses
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola akun Administrator, Logistics Operator, dan Customer (RBAC)
            </p>
        </div>

        <button type="button" onclick="openUserModal()" class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs rounded-xl shadow-md transition flex items-center space-x-2 self-start sm:self-auto">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah Pengguna</span>
        </button>
    </div>

    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5 text-left">Nama & Perusahaan</th>
                        <th class="px-6 py-3.5 text-left">Email & Telepon</th>
                        <th class="px-6 py-3.5 text-left">Role</th>
                        <th class="px-6 py-3.5 text-center">Total Kargo</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($users as $u)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $u->name }}</div>
                                <div class="text-[11px] text-slate-500">{{ $u->company_name ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-slate-700 font-medium">{{ $u->email }}</div>
                                <div class="text-[11px] text-slate-400">{{ $u->phone ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badge = match($u->role) {
                                        'admin' => 'bg-purple-100 text-purple-800 border-purple-200',
                                        'operator' => 'bg-sky-100 text-sky-800 border-sky-200',
                                        default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $badge }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-mono font-bold text-slate-700">
                                {{ $u->shipments_count }}
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button type="button"
                                    onclick='editUser(@json($u))'
                                    class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-semibold transition">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-lg font-semibold transition">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Add/Edit User Modal -->
<div id="user-modal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 id="user-modal-title" class="text-lg font-bold text-slate-900">Tambah Pengguna</h3>
            <button type="button" onclick="closeUserModal()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="user-form" method="POST" action="{{ route('users.store') }}" class="space-y-4 text-xs">
            @csrf
            <input type="hidden" name="_method" id="user-form-method" value="POST">

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" id="user-name" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Email *</label>
                <input type="email" name="email" id="user-email" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Role *</label>
                <select name="role" id="user-role" required class="w-full px-3 py-2 border border-slate-300 rounded-xl">
                    <option value="customer">Customer</option>
                    <option value="operator">Logistics Operator</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Perusahaan</label>
                <input type="text" name="company_name" id="user-company" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Telepon</label>
                <input type="text" name="phone" id="user-phone" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Password <span id="password-hint" class="text-slate-400 font-normal">(min. 8 karakter)</span></label>
                <input type="password" name="password" id="user-password" class="w-full px-3 py-2 border border-slate-300 rounded-xl">
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="closeUserModal()" class="px-4 py-2 bg-slate-100 text-slate-700 rounded-xl font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 bg-sky-600 text-white rounded-xl font-semibold hover:bg-sky-500">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openUserModal() {
        document.getElementById('user-modal-title').textContent = 'Tambah Pengguna';
        document.getElementById('user-form').action = '{{ route("users.store") }}';
        document.getElementById('user-form-method').value = 'POST';
        document.getElementById('user-name').value = '';
        document.getElementById('user-email').value = '';
        document.getElementById('user-role').value = 'customer';
        document.getElementById('user-company').value = '';
        document.getElementById('user-phone').value = '';
        document.getElementById('user-password').value = '';
        document.getElementById('user-password').required = true;
        document.getElementById('password-hint').textContent = '(min. 8 karakter)';
        document.getElementById('user-modal').classList.remove('hidden');
    }

    function editUser(user) {
        document.getElementById('user-modal-title').textContent = 'Edit Pengguna: ' + user.name;
        document.getElementById('user-form').action = '/users/' + user.id;
        document.getElementById('user-form-method').value = 'PUT';
        document.getElementById('user-name').value = user.name || '';
        document.getElementById('user-email').value = user.email || '';
        document.getElementById('user-role').value = user.role || 'customer';
        document.getElementById('user-company').value = user.company_name || '';
        document.getElementById('user-phone').value = user.phone || '';
        document.getElementById('user-password').value = '';
        document.getElementById('user-password').required = false;
        document.getElementById('password-hint').textContent = '(kosongkan jika tidak diubah)';
        document.getElementById('user-modal').classList.remove('hidden');
    }

    function closeUserModal() {
        document.getElementById('user-modal').classList.add('hidden');
    }
</script>
@endsection
