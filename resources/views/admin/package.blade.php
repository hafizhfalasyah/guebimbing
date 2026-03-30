@extends('admin.layouts.main')

@section('title', 'Package | Admin GueBimbing.in')
@section('page_title', 'Paket')
@section('page_subtitle', 'Kelola paket, detail paket, dan harga')

@section('content')

<section
    x-data="packagePage()"
    x-init="init({
        packages: {{ $packages->map(function($p){
            return [
                'id'                => $p->id,
                'name'              => $p->name,
                'slug'              => $p->slug,
                'duration'          => $p->duration,
                'intensity_level'   => $p->intensity_level,
                'price'             => (string) $p->price,
                'is_active'         => $p->is_active ? 1 : 0,
                'image_url'         => $p->image ? asset('storage/'.$p->image) : null,
                'short_description' => $p->short_description,
                'long_description'  => $p->long_description,
                'created_at'        => $p->created_at?->format('d M Y'),
            ];
        })->values()->toJson() }}
    })"
    class="space-y-4"
>

    {{-- FLASH ALERT --}}
    @if (session('success'))
        <div
            x-data="{show:true}"
            x-show="show"
            x-transition
            class="rounded-xl border border-green-300 bg-green-50/80 text-green-700 text-[13px] px-4 py-3 flex items-start justify-between shadow-sm"
        >
            <div class="flex-1">
                <div class="font-semibold text-[13px] leading-tight">Berhasil</div>
                <div class="text-[12px] leading-tight">{{ session('success') }}</div>
            </div>
            <button @click="show=false" class="ml-4 text-green-600 hover:text-green-800 text-xs font-semibold">✕</button>
        </div>
    @endif

    @if (session('error'))
        <div
            x-data="{show:true}"
            x-show="show"
            x-transition
            class="rounded-xl border border-red-300 bg-red-50/80 text-red-700 text-[13px] px-4 py-3 flex items-start justify-between shadow-sm"
        >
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
            <h1 class="text-base font-semibold text-slate-800 leading-tight">Daftar Paket</h1>
            <p class="text-[11px] text-slate-500 leading-tight">
                Total: {{ $packages->total() ?? $packages->count() }} paket terdaftar
            </p>

            @if(request('q'))
                <div class="text-[11px] text-slate-500 leading-tight mt-1">
                    Hasil pencarian untuk:
                    <span class="font-semibold text-slate-700">"{{ request('q') }}"</span>
                </div>
            @endif
        </div>

        <!-- Tombol Tambah Paket -->
        <button
            @click="openCreateModal()"
            type="button"
            class="inline-flex items-center justify-center rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 4v16m8-8H4" />
            </svg>
            Tambah Paket
        </button>
    </div>

    <!-- WRAPPER CARD -->
    <div class="bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm">
        <!-- BAR ATAS: info + search -->
        <div class="px-4 py-3 border-b border-slate-200 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="text-[11px] text-slate-500 leading-tight">
                Menampilkan
                <span class="font-semibold text-slate-700">{{ $packages->firstItem() ?? 1 }} - {{ $packages->lastItem() ?? $packages->count() }}</span>
                dari
                <span class="font-semibold text-slate-700">{{ $packages->total() ?? $packages->count() }}</span>
                paket
            </div>

            <form action="{{ route('admin.package') }}" method="GET" class="flex items-center gap-2">
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        class="w-48 sm:w-60 rounded-xl border border-slate-300 bg-white/70 px-3 py-2 pr-8 text-[12px] text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        placeholder="Cari nama / slug..."
                    />
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" title="Cari">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                        </svg>
                    </button>
                </div>

                @if(request('q'))
                    <a href="{{ route('admin.package') }}"
                        class="text-[11px] text-slate-500 hover:text-slate-700 underline">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- TABEL -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm text-slate-700">
                <thead class="text-[11px] uppercase tracking-wide text-slate-500 bg-slate-50/70">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No</th>
                        <th class="px-4 py-3 font-semibold">Paket</th>
                        <th class="px-4 py-3 font-semibold">Durasi</th>
                        <th class="px-4 py-3 font-semibold">Intensitas</th>
                        <th class="px-4 py-3 font-semibold">Harga</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @forelse ($packages as $index => $pkg)
                        @php
                            $badgeColor = match($pkg->intensity_level) {
                                'intensive' => 'bg-red-100 text-red-700',
                                'regular'   => 'bg-yellow-100 text-yellow-700',
                                default     => 'bg-slate-100 text-slate-700',
                            };
                        @endphp

                        <tr class="hover:bg-slate-50/50 align-top">
                            <!-- nomor urut -->
                            <td class="px-4 py-3 text-slate-500">
                                @if(method_exists($packages, 'firstItem'))
                                    {{ $packages->firstItem() + $index }}
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </td>

                            <!-- nama paket -->
                            <td class="px-4 py-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-12 h-12 rounded-xl border border-slate-200 bg-slate-100 overflow-hidden flex items-center justify-center text-[10px] text-slate-500">
                                        @if($pkg->image)
                                            <img src="{{ asset('storage/'.$pkg->image) }}" alt="img {{ $pkg->name }}" class="w-full h-full object-cover">
                                        @else
                                            IMG
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <div class="text-slate-800 font-medium leading-tight">
                                            {{ $pkg->name }}
                                        </div>
                                        <div class="text-[11px] text-slate-500 leading-tight">
                                            slug: <span class="text-slate-700 font-mono">{{ $pkg->slug }}</span>
                                        </div>
                                        <div class="text-[11px] text-slate-400 leading-tight">
                                            Dibuat: {{ $pkg->created_at?->format('d M Y') ?? '-' }}
                                        </div>
                                        @if($pkg->short_description)
                                            <div class="mt-2 max-h-24 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50/60 px-2 py-2 text-[11px] leading-relaxed text-slate-600">
                                                {!! nl2br(e($pkg->short_description)) !!}
                                            </div>
                                        @endif
                                        @if($pkg->long_description)
                                            <div class="mt-2 max-h-24 overflow-y-auto rounded-lg border border-slate-200 bg-slate-50/60 px-2 py-2 text-[11px] leading-relaxed text-slate-600">
                                                {!! nl2br(e($pkg->long_description)) !!}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- durasi -->
                            <td class="px-4 py-3 text-slate-700">
                                {{ $pkg->duration ?? '-' }}
                            </td>

                            <!-- intensitas -->
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-lg px-2 py-1 text-[10px] font-semibold {{ $badgeColor }}">
                                    {{ strtoupper($pkg->intensity_level) }}
                                </span>
                            </td>

                            <!-- harga -->
                            <td class="px-4 py-3 text-slate-800 font-medium">
                                Rp {{ number_format($pkg->price, 2, ',', '.') }}
                            </td>

                            <!-- status aktif -->
                            <td class="px-4 py-3">
                                @if($pkg->is_active)
                                    <span class="inline-flex items-center rounded-lg px-2 py-1 text-[10px] font-semibold bg-emerald-100 text-emerald-700">
                                        AKTIF
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-lg px-2 py-1 text-[10px] font-semibold bg-slate-200 text-slate-600">
                                        NON-AKTIF
                                    </span>
                                @endif
                            </td>

                            <!-- aksi -->
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <div class="flex items-start justify-center gap-2">
                                    <!-- Edit -->
                                    <button
                                        type="button"
                                        @click="openEditModal({
                                            id: {{ $pkg->id }},
                                            name: @js($pkg->name),
                                            slug: @js($pkg->slug),
                                            duration: @js($pkg->duration),
                                            intensity_level: @js($pkg->intensity_level),
                                            price: '{{ $pkg->price }}',
                                            is_active: {{ $pkg->is_active ? 1 : 0 }},
                                            short_description: @js($pkg->short_description),
                                            long_description: @js($pkg->long_description),
                                            image_url: @js($pkg->image ? asset('storage/'.$pkg->image) : null),
                                        })"
                                        class="inline-flex items-center rounded-lg border border-yellow-400 bg-yellow-50/80 px-2 py-1 text-[11px] font-medium text-yellow-700 hover:bg-yellow-100 transition"
                                        title="Ubah data paket"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.862 3.487a2.1 2.1 0 0 1 2.97 2.97l-9.32 9.32a4.5 4.5 0 0 1-1.773 1.08l-3.003.858a.75.75 0 0 1-.923-.923l.858-3.003a4.5 4.5 0 0 1 1.08-1.773l9.32-9.32z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12.75v6.75A1.5 1.5 0 0 1 18 21H6a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 6 6h6.75" />
                                        </svg>
                                        <span>Ubah</span>
                                    </button>

                                    <!-- Hapus -->
                                    <form action="{{ route('admin.package.delete', $pkg->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus paket ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="inline-flex items-center gap-1 rounded-lg border border-red-400 bg-red-50/80 px-2 py-1 text-[11px] font-medium text-red-700 hover:bg-red-100 transition"
                                            title="Hapus Paket"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 6h18M9 6V4.5A1.5 1.5 0 0 1 10.5 3h3A1.5 1.5 0 0 1 15 4.5V6m-9 0h12l-.867 12.142A2.25 2.25 0 0 1 14.892 20.25H9.108a2.25 2.25 0 0 1-2.241-2.108L6 6z" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-[13px] text-slate-500">
                                Belum ada data paket.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if(method_exists($packages, 'links'))
            <div class="px-4 py-3 border-t border-slate-200 flex items-center justify-between text-[12px] text-slate-600">
                <div>
                    Menampilkan
                    <span class="font-semibold text-slate-800">{{ $packages->firstItem() }}</span>
                    -
                    <span class="font-semibold text-slate-800">{{ $packages->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-slate-800">{{ $packages->total() }}</span>
                    paket
                </div>
                <div>
                    {{ $packages->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

    <!-- MODAL: TAMBAH PAKET -->
    <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <!-- backdrop -->
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeCreateModal()"></div>

        <!-- card -->
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-xl border border-slate-200">
            <div class="px-5 py-4 border-b border-slate-200 flex items-start justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-800 leading-tight">Tambah Paket</div>
                    <div class="text-[11px] text-slate-500 leading-tight">Buat paket baru untuk ditawarkan</div>
                </div>
                <button @click="closeCreateModal()" class="text-slate-400 hover:text-slate-600 text-sm font-semibold">
                    ✕
                </button>
            </div>

            <form action="{{ route('admin.package.store') }}" method="POST" enctype="multipart/form-data" class="px-5 py-4 space-y-4 text-[13px]">
                @csrf

                <input type="hidden" name="_from" value="create" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Image --}}
                    <div class="md:col-span-2">
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Gambar (opsional)</label>
                        <input type="file" name="image" accept="image/*"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white cursor-pointer
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('image'),
                                'border-slate-300' => !$errors->has('image'),
                            ])
                        />
                        @error('image')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Paket Name --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Nama Paket</label>
                        <input type="text" name="name" placeholder="Misal: Paket Intensive Thesis Mentoring" required
                            value="{{ old('name') }}"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('name'),
                                'border-slate-300' => !$errors->has('name'),
                            ])
                        />
                        @error('name')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Slug --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Slug (opsional)</label>
                        <input type="text" name="slug" placeholder="paket-intensive-thesis"
                            value="{{ old('slug') }}"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('slug'),
                                'border-slate-300' => !$errors->has('slug'),
                            ])
                        />
                        @error('slug')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Duration --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Durasi</label>
                        <input type="text" name="duration" placeholder="4 minggu / 8 sesi"
                            value="{{ old('duration') }}"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('duration'),
                                'border-slate-300' => !$errors->has('duration'),
                            ])
                        />
                        @error('duration')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Intensity --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Intensitas</label>
                        <select name="intensity_level"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('intensity_level'),
                                'border-slate-300' => !$errors->has('intensity_level'),
                            ])
                        >
                            <option value="basic" {{ old('intensity_level') === 'basic' ? 'selected' : '' }}>Basic</option>
                            <option value="regular" {{ old('intensity_level') === 'regular' ? 'selected' : '' }}>Regular</option>
                            <option value="intensive" {{ old('intensity_level') === 'intensive' ? 'selected' : '' }}>Intensive</option>
                        </select>
                        @error('intensity_level')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Harga (Rp)</label>
                        <input type="number" step="0.01" min="0" name="price" placeholder="1500000" required
                            value="{{ old('price') }}"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('price'),
                                'border-slate-300' => !$errors->has('price'),
                            ])
                        />
                        @error('price')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Status</label>
                        <select name="is_active"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('is_active'),
                                'border-slate-300' => !$errors->has('is_active'),
                            ])
                        >
                            <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Non-aktif</option>
                        </select>
                        @error('is_active')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Short Description --}}
                    <div class="md:col-span-2">
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">
                            Deskripsi Singkat
                        </label>
                        <textarea name="short_description" rows="2" placeholder="Contoh:
                    🚀 Fast-track skripsi intensif
                    ✅ 8x sesi private mentoring
                    🔥 Fokus ACC cepat"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 resize-none',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('short_description'),
                                'border-slate-300' => !$errors->has('short_description'),
                            ])
                        >{{ old('short_description') }}</textarea>
                        @error('short_description')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Long Description --}}
                    <div class="md:col-span-2">
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Deskripsi Panjang</label>
                        <textarea name="long_description" rows="3" placeholder="Detail layanan paket..."
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 resize-none',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('long_description'),
                                'border-slate-300' => !$errors->has('long_description'),
                            ])
                        >{{ old('long_description') }}</textarea>
                        @error('long_description')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 text-[12px]">
                    <button type="button"
                        @click="closeCreateModal()"
                        class="inline-flex items-center rounded-xl border border-slate-300 bg-white/70 px-3 py-2 font-medium text-slate-700 hover:bg-white transition">
                        Batal
                    </button>

                    <button type="submit"
                        class="inline-flex items-center rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: EDIT PAKET -->
    <div x-show="showEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <!-- backdrop -->
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeEditModal()"></div>

        <!-- card -->
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-xl border border-slate-200">
            <div class="px-5 py-4 border-b border-slate-200 flex items-start justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-800 leading-tight">Ubah Paket</div>
                    <div class="text-[11px] text-slate-500 leading-tight">Perbarui informasi paket</div>
                </div>
                <button @click="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-sm font-semibold">
                    ✕
                </button>
            </div>

            <form x-bind:action="editActionUrl()" method="POST" enctype="multipart/form-data" class="px-5 py-4 space-y-4 text-[13px]">
                @csrf
                @method('PUT')

                <input type="hidden" name="_from" value="edit" />
                <input type="hidden" name="id" x-model="editPkg.id" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Image Preview --}}
                    <div class="md:col-span-2">
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Gambar Saat Ini</label>
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-xl border border-slate-200 bg-slate-100 overflow-hidden flex items-center justify-center text-[10px] text-slate-500">
                                <template x-if="editPkg.image_url">
                                    <img :src="editPkg.image_url" class="w-full h-full object-cover" />
                                </template>
                                <template x-if="!editPkg.image_url">
                                    <span>IMG</span>
                                </template>
                            </div>

                            <div class="flex-1">
                                <label class="block text-[12px] font-medium text-slate-700 mb-1">Ganti Gambar</label>
                                <input type="file" name="image" accept="image/*"
                                    @class([
                                        'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white cursor-pointer
                                        focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                        'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('image'),
                                        'border-slate-300' => !$errors->has('image'),
                                    ])
                                />
                                @error('image')
                                    <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Package Name --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Nama Paket</label>
                        <input type="text" name="name" required
                            x-model="editPkg.name"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('name'),
                                'border-slate-300' => !$errors->has('name'),
                            ])
                        />
                        @error('name')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Slug --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Slug</label>
                        <input type="text" name="slug" required
                            x-model="editPkg.slug"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('slug'),
                                'border-slate-300' => !$errors->has('slug'),
                            ])
                        />
                        @error('slug')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Duration --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Durasi</label>
                        <input type="text" name="duration"
                            x-model="editPkg.duration"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('duration'),
                                'border-slate-300' => !$errors->has('duration'),
                            ])
                        />
                        @error('duration')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Intensity --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Intensitas</label>
                        <select name="intensity_level"
                            x-model="editPkg.intensity_level"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('intensity_level'),
                                'border-slate-300' => !$errors->has('intensity_level'),
                            ])
                        >
                            <option value="basic">Basic</option>
                            <option value="regular">Regular</option>
                            <option value="intensive">Intensive</option>
                        </select>
                        @error('intensity_level')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Harga (Rp)</label>
                        <input type="number" step="0.01" min="0" name="price" required
                            x-model="editPkg.price"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('price'),
                                'border-slate-300' => !$errors->has('price'),
                            ])
                        />
                        @error('price')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Status</label>
                        <select name="is_active"
                            x-model="editPkg.is_active"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('is_active'),
                                'border-slate-300' => !$errors->has('is_active'),
                            ])
                        >
                            <option value="1">Aktif</option>
                            <option value="0">Non-aktif</option>
                        </select>
                        @error('is_active')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Short Description --}}
                    <div class="md:col-span-2">
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">
                            Deskripsi Singkat
                        </label>
                        <textarea name="short_description" rows="2"
                            x-model="editPkg.short_description"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 resize-none',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('short_description'),
                                'border-slate-300' => !$errors->has('short_description'),
                            ])
                        ></textarea>
                        @error('short_description')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Long Description --}}
                    <div class="md:col-span-2">
                        <label class="block text-[12px] font-medium text-slate-700 mb-1">Deskripsi Panjang</label>
                        <textarea name="long_description" rows="3"
                            x-model="editPkg.long_description"
                            @class([
                                'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                                focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 resize-none',
                                'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('long_description'),
                                'border-slate-300' => !$errors->has('long_description'),
                            ])
                        ></textarea>
                        @error('long_description')
                            <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2 text-[12px]">
                    <button type="button"
                        @click="closeEditModal()"
                        class="inline-flex items-center rounded-xl border border-slate-300 bg-white/70 px-3 py-2 font-medium text-slate-700 hover:bg-white transition">
                        Batal
                    </button>

                    <button type="submit"
                        class="inline-flex items-center rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-semibold px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</section>

<!-- Alpine component logic -->
<script>
    function packagePage() {
        return {
            showCreate: false,
            showEdit: false,
            packages: [],

            editPkg: {
                id: null,
                name: '',
                slug: '',
                duration: '',
                intensity_level: 'basic',
                price: '',
                is_active: 1,
                short_description: '',
                long_description: '',
                image_url: null,
            },

            init(payload) {
                this.packages = payload.packages || [];

                @if ($errors->any() && old('_from') === 'create')
                    this.showCreate = true;
                @endif

                @if ($errors->any() && old('_from') === 'edit')
                    this.editPkg.id                 = {{ old('id') ?? 'null' }};
                    this.editPkg.name               = "{{ old('name') }}";
                    this.editPkg.slug               = "{{ old('slug') }}";
                    this.editPkg.duration           = "{{ old('duration') }}";
                    this.editPkg.intensity_level    = "{{ old('intensity_level') }}";
                    this.editPkg.price              = "{{ old('price') }}";
                    this.editPkg.is_active          = "{{ old('is_active') }}";
                    this.editPkg.short_description  = @js(old('short_description'));
                    this.editPkg.long_description   = @js(old('long_description'));
                    this.editPkg.image_url          = null;
                    this.showEdit = true;
                @endif
            },

            // MODAL TAMBAH
            openCreateModal() {
                this.showCreate = true;
            },
            closeCreateModal() {
                this.showCreate = false;
            },

            // MODAL EDIT
            openEditModal(pkg) {
                this.editPkg.id                 = pkg.id;
                this.editPkg.name               = pkg.name;
                this.editPkg.slug               = pkg.slug;
                this.editPkg.duration           = pkg.duration ?? '';
                this.editPkg.intensity_level    = pkg.intensity_level ?? 'basic';
                this.editPkg.price              = pkg.price ?? '';
                this.editPkg.is_active          = pkg.is_active ? 1 : 0;
                this.editPkg.short_description  = pkg.short_description ?? '';
                this.editPkg.long_description   = pkg.long_description ?? '';
                this.editPkg.image_url          = pkg.image_url ?? null;

                this.showEdit = true;
            },
            closeEditModal() {
                this.showEdit = false;
            },

            editActionUrl() {
                return "{{ route('admin.package.update', ['id' => '__ID__']) }}"
                    .replace('__ID__', this.editPkg.id ?? 0);
            },
        };
    }
</script>

@endsection
