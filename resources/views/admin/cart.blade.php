@extends('admin.layouts.main')

@section('title', 'Keranjang | Admin GueBimbing.in')
@section('page_title', 'Keranjang Pengguna')
@section('page_subtitle', 'Daftar keranjang pengguna terkini (read-only)')

@section('content')

<section class="space-y-4">

    {{-- FLASH ALERT (jika sewaktu-waktu dipakai untuk notifikasi sistem) --}}
    @if (session('success'))
        <div x-data="{show:true}" x-show="show" x-transition
             class="rounded-xl border border-green-300 bg-green-50/80 text-green-700 text-[13px] px-4 py-3 flex items-start justify-between shadow-sm">
            <div class="flex-1">
                <div class="font-semibold text-[13px] leading-tight">Berhasil</div>
                <div class="text-[12px] leading-tight">{{ session('success') }}</div>
            </div>
            <button @click="show=false" class="ml-4 text-green-600 hover:text-green-800 text-xs font-semibold">✕</button>
        </div>
    @endif

    @if (session('error'))
        <div x-data="{show:true}" x-show="show" x-transition
             class="rounded-xl border border-red-300 bg-red-50/80 text-red-700 text-[13px] px-4 py-3 flex items-start justify-between shadow-sm">
            <div class="flex-1">
                <div class="font-semibold text-[13px] leading-tight">Gagal</div>
                <div class="text-[12px] leading-tight">{{ session('error') }}</div>
            </div>
            <button @click="show=false" class="ml-4 text-red-600 hover:text-red-800 text-xs font-semibold">✕</button>
        </div>
    @endif

    <!-- HEADER ATAS -->
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-semibold text-slate-800 leading-tight">Daftar Keranjang</h1>
            <p class="text-[11px] text-slate-500 leading-tight">
                Total: {{ $carts->total() ?? $carts->count() }} item keranjang
            </p>

            @if(request('q'))
                <div class="text-[11px] text-slate-500 leading-tight mt-1">
                    Hasil pencarian untuk:
                    <span class="font-semibold text-slate-700">"{{ request('q') }}"</span>
                </div>
            @endif
        </div>

        <!-- Search -->
        <form action="{{ route('admin.cart') }}" method="GET" class="flex items-center gap-2">
            <div class="relative">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    class="w-56 sm:w-72 rounded-xl border border-slate-300 bg-white/70 px-3 py-2 pr-8 text-[12px] text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                    placeholder="Cari nama/email user atau nama/slug paket..."
                />
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" title="Cari">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                    </svg>
                </button>
            </div>

            @if(request('q'))
                <a href="{{ route('admin.cart') }}"
                   class="text-[11px] text-slate-500 hover:text-slate-700 underline">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- WRAPPER CARD -->
    <div class="bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm">
        <!-- BAR ATAS: info -->
        <div class="px-4 py-3 border-b border-slate-200 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="text-[11px] text-slate-500 leading-tight">
                Menampilkan
                <span class="font-semibold text-slate-700">{{ $carts->firstItem() ?? 1 }} - {{ $carts->lastItem() ?? $carts->count() }}</span>
                dari
                <span class="font-semibold text-slate-700">{{ $carts->total() ?? $carts->count() }}</span>
                item keranjang
            </div>

            <!-- Keterangan read-only -->
            <div class="text-[11px] text-slate-500 leading-tight">
                Mode: <span class="font-semibold text-slate-700">Read-only</span> (admin tidak dapat mengubah data carts)
            </div>
        </div>

        <!-- TABEL -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-slate-700">
                <thead class="text-[11px] uppercase tracking-wide text-slate-500 bg-slate-50/70">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No</th>
                        <th class="px-4 py-3 font-semibold">User</th>
                        <th class="px-4 py-3 font-semibold">Paket</th>
                        <th class="px-4 py-3 font-semibold">Jumlah</th>
                        <th class="px-4 py-3 font-semibold">Harga</th>
                        <th class="px-4 py-3 font-semibold">Subtotal</th>
                        <th class="px-4 py-3 font-semibold">Ditambahkan</th>
                        <th class="px-4 py-3 font-semibold">Terakhir Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @forelse ($carts as $index => $cart)
                        <tr class="hover:bg-slate-50/50 align-top">
                            <!-- nomor urut -->
                            <td class="px-4 py-3 text-slate-500">
                                @if(method_exists($carts, 'firstItem'))
                                    {{ $carts->firstItem() + $index }}
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </td>

                            <!-- user -->
                            <td class="px-4 py-3">
                                <div class="leading-tight text-slate-800 font-medium">
                                    {{ $cart->user->name ?? '-' }}
                                </div>
                                <div class="text-[11px] text-slate-500 leading-tight">
                                    {{ $cart->user->email ?? '-' }}
                                </div>
                                <div class="text-[11px] text-slate-400 leading-tight">
                                    ID: {{ $cart->user_id }}
                                </div>
                            </td>

                            <!-- paket -->
                            <td class="px-4 py-3">
                                <div class="leading-tight text-slate-800 font-medium">
                                    {{ $cart->package->name ?? '-' }}
                                </div>
                                <div class="text-[11px] text-slate-500 leading-tight">
                                    slug: <span class="text-slate-700 font-mono">{{ $cart->package->slug ?? '-' }}</span>
                                </div>
                                <div class="text-[11px] text-slate-400 leading-tight">
                                    ID: {{ $cart->package_id }}
                                </div>
                            </td>

                            <!-- qty -->
                            <td class="px-4 py-3 text-slate-800">
                                {{ $cart->quantity }}
                            </td>

                            <!-- harga -->
                            <td class="px-4 py-3 text-slate-800">
                                @php $price = optional($cart->package)->price ?? 0; @endphp
                                Rp {{ number_format($price, 2, ',', '.') }}
                            </td>

                            <!-- subtotal -->
                            <td class="px-4 py-3 text-slate-800 font-semibold">
                                @php $subtotal = $price * (int) $cart->quantity; @endphp
                                Rp {{ number_format($subtotal, 2, ',', '.') }}
                            </td>

                            <!-- added_at -->
                            <td class="px-4 py-3 text-slate-700">
                                {{ optional($cart->added_at)->timezone(config('app.timezone'))->format('d M Y H:i') ?? '-' }}
                            </td>

                            <!-- updated_at -->
                            <td class="px-4 py-3 text-slate-700">
                                {{ optional($cart->updated_at)->timezone(config('app.timezone'))->format('d M Y H:i') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-[13px] text-slate-500">
                                Belum ada data keranjang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if(method_exists($carts, 'links'))
            <div class="px-4 py-3 border-t border-slate-200 flex items-center justify-between text-[12px] text-slate-600">
                <div>
                    Menampilkan
                    <span class="font-semibold text-slate-800">{{ $carts->firstItem() }}</span>
                    -
                    <span class="font-semibold text-slate-800">{{ $carts->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-slate-800">{{ $carts->total() }}</span>
                    item
                </div>
                <div>
                    {{ $carts->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

</section>

@endsection
