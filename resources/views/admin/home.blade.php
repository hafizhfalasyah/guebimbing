@extends('admin.layouts.main')

@section('title', 'Beranda | Admin GueBimbing.in')
@section('page_title', 'Beranda')
@section('page_subtitle', 'Ringkasan sistem & statistik')

@section('content')

    <!-- KARTU STATISTIK ATAS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <!-- Pengguna -->
        <div class="bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm p-4">
            <div class="text-xs text-slate-500 font-medium flex items-center justify-between">
                <span>Total Pengguna</span>
                <span class="inline-flex items-center text-[10px] font-semibold text-green-600">
                    +4,2%
                </span>
            </div>
            <div class="mt-2 flex items-end justify-between">
                <div>
                    <div class="text-2xl font-semibold text-slate-800 leading-none">1.284</div>
                    <div class="text-[11px] text-slate-500 mt-1">aktif bulan ini</div>
                </div>
                <div class="h-10 w-10 rounded-xl bg-primary-600 text-white flex items-center justify-center shadow-inner text-sm font-semibold">
                    PG
                </div>
            </div>
        </div>

        <!-- Paket -->
        <div class="bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm p-4">
            <div class="text-xs text-slate-500 font-medium flex items-center justify-between">
                <span>Paket Aktif</span>
                <span class="inline-flex items-center text-[10px] font-semibold text-green-600">
                    +2 paket
                </span>
            </div>
            <div class="mt-2 flex items-end justify-between">
                <div>
                    <div class="text-2xl font-semibold text-slate-800 leading-none">12</div>
                    <div class="text-[11px] text-slate-500 mt-1">ditayangkan</div>
                </div>
                <div class="h-10 w-10 rounded-xl bg-primary-600 text-white flex items-center justify-center shadow-inner text-sm font-semibold">
                    PK
                </div>
            </div>
        </div>

        <!-- Pesanan 24 Jam -->
        <div class="bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm p-4">
            <div class="text-xs text-slate-500 font-medium flex items-center justify-between">
                <span>Pesanan (24 jam)</span>
                <span class="inline-flex items-center text-[10px] font-semibold text-green-600">
                    +2,1%
                </span>
            </div>
            <div class="mt-2 flex items-end justify-between">
                <div>
                    <div class="text-2xl font-semibold text-slate-800 leading-none">312</div>
                    <div class="text-[11px] text-slate-500 mt-1">butuh verifikasi: 5</div>
                </div>
                <div class="h-10 w-10 rounded-xl bg-primary-600 text-white flex items-center justify-center shadow-inner text-sm font-semibold">
                    PS
                </div>
            </div>
        </div>

        <!-- Kesehatan Sistem -->
        <div class="bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm p-4">
            <div class="text-xs text-slate-500 font-medium flex items-center justify-between">
                <span>Kesehatan Sistem</span>
                <span class="inline-flex items-center text-[10px] font-semibold text-green-600">
                    Normal
                </span>
            </div>
            <div class="mt-2 flex items-end justify-between">
                <div>
                    <div class="text-2xl font-semibold text-slate-800 leading-none">99,98%</div>
                    <div class="text-[11px] text-slate-500 mt-1">uptime</div>
                </div>
                    <div class="h-10 w-10 rounded-xl bg-primary-600 text-white flex items-center justify-center shadow-inner text-sm font-semibold">
                        ✔
                    </div>
            </div>
        </div>
    </div>

    <!-- GRID BAWAH -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
        <!-- Aktivitas Terbaru -->
        <div class="xl:col-span-2 bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-800">Aktivitas Terbaru</h2>
                <a href="#" class="text-[11px] text-primary-600 hover:text-primary-700 font-medium">Lihat semua</a>
            </div>

            <ul class="divide-y divide-slate-200 text-sm">
                <li class="px-4 py-3 flex items-start">
                    <div class="h-9 w-9 rounded-lg bg-primary-600 text-white flex items-center justify-center text-xs font-semibold mr-3">USR</div>
                    <div class="flex-1">
                        <div class="text-slate-800 font-medium">
                            Admin menambahkan pengguna baru "client_demo"
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5">
                            2 menit yang lalu
                        </div>
                    </div>
                    <span class="text-[10px] inline-flex items-center rounded-lg bg-green-100 text-green-700 font-semibold px-2 py-0.5">
                        PENGGUNA DIBUAT
                    </span>
                </li>

                <li class="px-4 py-3 flex items-start">
                    <div class="h-9 w-9 rounded-lg bg-primary-600 text-white flex items-center justify-center text-xs font-semibold mr-3">PKT</div>
                    <div class="flex-1">
                        <div class="text-slate-800 font-medium">
                            Paket "Business Web Bundle" diperbarui (harga disesuaikan)
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5">
                            12 menit yang lalu
                        </div>
                    </div>
                    <span class="text-[10px] inline-flex items-center rounded-lg bg-yellow-100 text-yellow-700 font-semibold px-2 py-0.5">
                        PEMBARUAN PAKET
                    </span>
                </li>

                <li class="px-4 py-3 flex items-start">
                    <div class="h-9 w-9 rounded-lg bg-primary-600 text-white flex items-center justify-center text-xs font-semibold mr-3">PSN</div>
                    <div class="flex-1">
                        <div class="text-slate-800 font-medium">
                            Pesanan #INV-2025-1021 ditandai "Dibatalkan"
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5">
                            35 menit yang lalu
                        </div>
                    </div>
                    <span class="text-[10px] inline-flex items-center rounded-lg bg-red-100 text-red-700 font-semibold px-2 py-0.5">
                        PESANAN DIBATALKAN
                    </span>
                </li>
            </ul>
        </div>

        <!-- Aksi Cepat -->
        <div class="bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm flex flex-col">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-800">Aksi Cepat</h2>
            </div>

            <div class="p-4 text-sm space-y-3">
                <!-- Tambah Pengguna -->
                <a href="#"
                   class="w-full flex items-center justify-between rounded-xl border border-slate-300 bg-white/70 px-3 py-2 hover:bg-white transition">
                    <div class="flex items-start">
                        <div class="h-9 w-9 rounded-lg bg-primary-600 text-white flex items-center justify-center text-[11px] font-semibold mr-3">+PG</div>
                        <div>
                            <div class="text-slate-800 font-medium leading-tight">Tambah Pengguna</div>
                            <div class="text-[11px] text-slate-500 leading-tight">Buat akun baru & atur peran</div>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>

                <!-- Tambah Paket -->
                <a href="#"
                   class="w-full flex items-center justify-between rounded-xl border border-slate-300 bg-white/70 px-3 py-2 hover:bg-white transition">
                    <div class="flex items-start">
                        <div class="h-9 w-9 rounded-lg bg-primary-600 text-white flex items-center justify-center text-[11px] font-semibold mr-3">+PKT</div>
                        <div>
                            <div class="text-slate-800 font-medium leading-tight">Tambah Paket</div>
                            <div class="text-[11px] text-slate-500 leading-tight">Daftarkan paket layanan / produk</div>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>

                <!-- Kelola Pesanan -->
                <a href="#"
                   class="w-full flex items-center justify-between rounded-xl border border-slate-300 bg-white/70 px-3 py-2 hover:bg-white transition">
                    <div class="flex items-start">
                        <div class="h-9 w-9 rounded-lg bg-primary-600 text-white flex items-center justify-center text-[11px] font-semibold mr-3">PSN</div>
                        <div>
                            <div class="text-slate-800 font-medium leading-tight">Kelola Pesanan</div>
                            <div class="text-[11px] text-slate-500 leading-tight">Verifikasi & status pembayaran</div>
                        </div>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

@endsection
