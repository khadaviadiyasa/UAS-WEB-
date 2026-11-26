@extends('layouts.app')

@section('content')
<div class="min-h-[82vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(45rem_50rem_at_top,theme(colors.sky.100),theme(colors.slate.50))] opacity-70"></div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-gradient-to-tr from-sky-600 to-cyan-500 flex items-center justify-center text-white shadow-xl shadow-sky-500/30">
            <i class="fa-solid fa-user-plus text-2xl"></i>
        </div>
        <h2 class="mt-4 text-2xl font-black tracking-tight text-slate-900">
            Pendaftaran Akun Klien Kargo
        </h2>
        <p class="mt-1 text-xs text-slate-500 font-medium">
            Akses pemantauan pelacakan kontainer dan notifikasi status real-time
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white/95 backdrop-blur-xl py-8 px-6 shadow-2xl shadow-slate-200/60 sm:rounded-3xl sm:px-10 border border-slate-100">
            <form class="space-y-4" action="{{ route('register') }}" method="POST">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Nama Lengkap / Kontak Person <span class="text-rose-500">*</span>
                    </label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                        placeholder="e.g. Khadavi adiaksa"
                        class="mt-1 block w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Alamat Email Perusahaan <span class="text-rose-500">*</span>
                    </label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}"
                        placeholder="khadavi@perusahaan.co.id"
                        class="mt-1 block w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                </div>

                <div>
                    <label for="company_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Nama Perusahaan / Organisasi
                    </label>
                    <input id="company_name" name="company_name" type="text" value="{{ old('company_name') }}"
                        placeholder="PT Samudera Logistik Jaya"
                        class="mt-1 block w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                        placeholder="+62 812-xxxx-xxxx"
                        class="mt-1 block w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <input id="password" name="password" type="password" required
                            class="mt-1 block w-full px-3 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 transition">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Konfirmasi Sandi <span class="text-rose-500">*</span>
                        </label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="mt-1 block w-full px-3 py-2.5 text-xs sm:text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-sky-500 transition">
                    </div>
                </div>

                <div class="pt-3">
                    <button type="submit"
                        class="w-full flex justify-center py-3 px-4 rounded-xl shadow-lg shadow-sky-500/25 text-xs font-bold uppercase tracking-wider text-white bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 transition">
                        Daftarkan Akun
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center text-xs text-slate-500">
                Sudah memiliki akun terdaftar?
                <a href="{{ route('login') }}" class="font-bold text-sky-600 hover:text-sky-500 ml-1">
                    Masuk di sini
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
