@extends('layouts.app')

@section('content')
<div class="min-h-[82vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden">
    <!-- Hiasan latar belakang maritim -->
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(45rem_50rem_at_top,theme(colors.sky.100),theme(colors.slate.50))] opacity-70"></div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-tr from-sky-600 to-cyan-500 flex items-center justify-center text-white shadow-xl shadow-sky-500/30">
            <i class="fa-solid fa-ship text-2xl"></i>
        </div>
        <h2 class="mt-4 text-2xl font-black tracking-tight text-slate-900">
            Masuk ke Workspace CargoTrace
        </h2>
        <p class="mt-1 text-xs text-slate-500 font-medium">
            Platform Pemantauan Visibilitas Kargo & Logistik Maritim Indonesia
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white/95 backdrop-blur-xl py-8 px-6 shadow-2xl shadow-slate-200/60 sm:rounded-3xl sm:px-10 border border-slate-100">
            
            <!-- Box Shortcut Akun Demo (Untuk Dosen / Evaluator UAS) -->
            <div class="mb-6 bg-gradient-to-br from-slate-900 to-slate-800 text-white rounded-2xl p-4 shadow-md border border-slate-700">
                <div class="flex items-center space-x-2 text-[11px] font-bold text-cyan-300 uppercase tracking-wider mb-2.5">
                    <i class="fa-solid fa-bolt text-amber-400"></i>
                    <span>Akun  Ujian UAS </span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="isiAkun('admin@cargotrace.com')" class="px-2.5 py-2 text-xs font-bold rounded-xl bg-purple-500/20 text-purple-300 hover:bg-purple-500/30 border border-purple-400/30 text-center transition">
                        Admin
                    </button>
                    <button type="button" onclick="isiAkun('operator@cargotrace.com')" class="px-2.5 py-2 text-xs font-bold rounded-xl bg-amber-500/20 text-amber-300 hover:bg-amber-500/30 border border-amber-400/30 text-center transition">
                        Operator
                    </button>
                    <button type="button" onclick="isiAkun('customer@globaltrade.com')" class="px-2.5 py-2 text-xs font-bold rounded-xl bg-cyan-500/20 text-cyan-300 hover:bg-cyan-500/30 border border-cyan-400/30 text-center transition">
                        Pelanggan
                    </button>
                </div>
                
            </div>

            <form class="space-y-4" action="{{ route('login') }}" method="POST">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Alamat Email
                    </label>
                    <div class="mt-1 relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-regular fa-envelope text-sm"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', 'admin@cargotrace.com') }}"
                            class="block w-full pl-10 pr-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Kata Sandi
                    </label>
                    <div class="mt-1 relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="current-password" required value="password"
                            class="block w-full pl-10 pr-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-sky-600 focus:ring-sky-500 border-slate-300 rounded-md">
                        <label for="remember" class="ml-2 block text-xs text-slate-600 font-medium">
                            Ingat sesi saya
                        </label>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full flex justify-center py-3 px-4 rounded-xl shadow-lg shadow-sky-500/25 text-xs font-bold uppercase tracking-wider text-white bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 transition">
                        Masuk ke Sistem
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-xs text-slate-500">
                Belum memiliki akun pelanggan?
                <a href="{{ route('register') }}" class="font-bold text-sky-600 hover:text-sky-500 ml-1">
                    Daftar Akun Baru
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function isiAkun(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
