@extends('admin.layouts.main')

@section('title', 'Pengguna | Admin GueBimbing.in')
@section('page_title', 'Pengguna')
@section('page_subtitle', 'Kelola akun pengguna dan peran')

@section('content')

<section
    x-data="userPage()"
    x-init="init({
        users: {{ $users->map(function($u){
            return [
                'id'         => $u->id,
                'name'       => $u->name,
                'email'      => $u->email,
                'phone'      => $u->phone,
                'role'       => $u->role ?? ($u->is_admin ?? false ? 'admin' : 'user'),
                'created_at' => $u->created_at?->format('d M Y'),
            ];
        })->values()->toJson() }}
    })"
    class="space-y-4"
>

    {{-- FLASH ALERT (success / error) --}}
    @if (session('success'))
        <div
            x-data="{show:true}"
            x-show="show"
            x-transition
            class="rounded-xl border border-green-300 bg-green-50/80 text-green-700 text-[13px] px-4 py-3 flex items-start justify-between shadow-sm"
        >
            <div class="flex-1">
                <div class="font-semibold text-[13px] leading-tight">
                    Berhasil
                </div>
                <div class="text-[12px] leading-tight">
                    {{ session('success') }}
                </div>
            </div>
            <button @click="show=false"
                class="ml-4 text-green-600 hover:text-green-800 text-xs font-semibold">
                ✕
            </button>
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
                <div class="font-semibold text-[13px] leading-tight">
                    Gagal
                </div>
                <div class="text-[12px] leading-tight">
                    {{ session('error') }}
                </div>
            </div>
            <button @click="show=false"
                class="ml-4 text-red-600 hover:text-red-800 text-xs font-semibold">
                ✕
            </button>
        </div>
    @endif

    <!-- HEADER ATAS -->
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-semibold text-slate-800 leading-tight">Daftar Pengguna</h1>
            <p class="text-[11px] text-slate-500 leading-tight">
                Total: {{ $users->total() ?? $users->count() }} pengguna terdaftar
            </p>

            @if(request('q'))
                <div class="text-[11px] text-slate-500 leading-tight mt-1">
                    Hasil pencarian untuk:
                    <span class="font-semibold text-slate-700">"{{ request('q') }}"</span>
                </div>
            @endif
        </div>

        <!-- Tombol Tambah Pengguna -->
        <button
            @click="openCreateModal()"
            type="button"
            class="inline-flex items-center justify-center rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M12 4v16m8-8H4" />
            </svg>
            Tambah Pengguna
        </button>
    </div>

    <!-- WRAPPER CARD -->
    <div class="bg-white/70 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-sm">
        <!-- BAR ATAS: info + search -->
        <div class="px-4 py-3 border-b border-slate-200 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div class="text-[11px] text-slate-500 leading-tight">
                Menampilkan
                <span class="font-semibold text-slate-700">{{ $users->firstItem() ?? 1 }} - {{ $users->lastItem() ?? $users->count() }}</span>
                dari
                <span class="font-semibold text-slate-700">{{ $users->total() ?? $users->count() }}</span>
                pengguna
            </div>

            <form action="{{ route('admin.user') }}" method="GET" class="flex items-center gap-2">
                <div class="relative">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        class="w-48 sm:w-60 rounded-xl border border-slate-300 bg-white/70 px-3 py-2 pr-8 text-[12px] text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                        placeholder="Cari nama / email..."
                    />
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" title="Cari">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z" />
                        </svg>
                    </button>
                </div>

                @if(request('q'))
                    <a href="{{ route('admin.user') }}"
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
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Email</th>
                        <th class="px-4 py-3 font-semibold">No. HP</th>
                        <th class="px-4 py-3 font-semibold">Peran</th>
                        <th class="px-4 py-3 font-semibold">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-[13px]">
                    @forelse ($users as $index => $user)
                        @php
                            $role   = $user->role ?? ($user->is_admin ?? false ? 'admin' : 'user');
                            $active = $user->is_active ?? true;
                        @endphp

                        <tr class="hover:bg-slate-50/50">
                            <!-- nomor urut -->
                            <td class="px-4 py-3 align-top text-slate-500">
                                @if(method_exists($users, 'firstItem'))
                                    {{ $users->firstItem() + $index }}
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </td>

                            <!-- nama + avatar -->
                            <td class="px-4 py-3 align-top text-slate-800 font-medium">
                                <div class="flex items-start">
                                    <div>
                                        <div class="leading-tight">
                                            {{ $user->name }}
                                        </div>
                                        <div class="text-[11px] text-slate-500 leading-tight">
                                            ID: {{ $user->id }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- email -->
                            <td class="px-4 py-3 align-top">
                                <div class="leading-tight text-slate-700">{{ $user->email }}</div>
                                <div class="text-[11px] text-slate-400 leading-tight">
                                    Terdaftar: {{ $user->created_at?->format('d M Y') ?? '-' }}
                                </div>
                            </td>

                            <!-- No. HP -->
                            <td class="px-4 py-3 align-top">
                                <div class="leading-tight text-slate-700">
                                    {{ $user->phone ?? '-' }}
                                </div>
                            </td>

                            <!-- peran -->
                            <td class="px-4 py-3 align-top">
                                <span class="inline-flex items-center rounded-lg px-2 py-1 text-[10px] font-semibold
                                    {{ $role === 'admin'
                                        ? 'bg-primary-100 text-primary-700'
                                        : 'bg-slate-100 text-slate-700' }}">
                                    {{ strtoupper($role) }}
                                </span>
                            </td>

                            <!-- aksi -->
                            <td class="px-4 py-3 align-top text-center whitespace-nowrap">
                                <div class="flex items-start justify-center gap-2">
                                    <!-- Edit: buka modal -->
                                    <button
                                        type="button"
                                        @click="openEditModal({
                                            id: {{ $user->id }},
                                            name: '{{ $user->name }}',
                                            email: '{{ $user->email }}',
                                            phone: '{{ $user->phone }}',
                                            role: '{{ $role }}'
                                        })"
                                        class="inline-flex items-center rounded-lg border border-yellow-400 bg-yellow-50/80 px-2 py-1 text-[11px] font-medium text-yellow-700 hover:bg-yellow-100 transition"
                                        title="Ubah data pengguna"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.862 3.487a2.1 2.1 0 0 1 2.97 2.97l-9.32 9.32a4.5 4.5 0 0 1-1.773 1.08l-3.003.858a.75.75 0 0 1-.923-.923l.858-3.003a4.5 4.5 0 0 1 1.08-1.773l9.32-9.32z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12.75v6.75A1.5 1.5 0 0 1 18 21H6a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 6 6h6.75" />
                                        </svg>
                                        <span>Ubah</span>
                                    </button>

                                    <!-- Hapus -->
                                    <form action="{{ route('admin.user.delete', $user->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="inline-flex items-center gap-1 rounded-lg border border-red-400 bg-red-50/80 px-2 py-1 text-[11px] font-medium text-red-700 hover:bg-red-100 transition"
                                            title="Hapus pengguna"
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
                            <td colspan="6" class="px-4 py-10 text-center text-[13px] text-slate-500">
                                Belum ada data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if(method_exists($users, 'links'))
            <div class="px-4 py-3 border-t border-slate-200 flex items-center justify-between text-[12px] text-slate-600">
                <div>
                    Menampilkan
                    <span class="font-semibold text-slate-800">{{ $users->firstItem() }}</span>
                    -
                    <span class="font-semibold text-slate-800">{{ $users->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-slate-800">{{ $users->total() }}</span>
                    pengguna
                </div>
                <div>
                    {{ $users->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

    <!-- MODAL: TAMBAH PENGGUNA -->
    <div x-show="showCreate" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <!-- backdrop -->
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeCreateModal()"></div>

        <!-- card -->
        <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-200">
            <div class="px-5 py-4 border-b border-slate-200 flex items-start justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-800 leading-tight">Tambah Pengguna</div>
                    <div class="text-[11px] text-slate-500 leading-tight">Buat akun baru & tetapkan peran</div>
                </div>
                <button @click="closeCreateModal()" class="text-slate-400 hover:text-slate-600 text-sm font-semibold">
                    ✕
                </button>
            </div>

            <form action="{{ route('admin.user.store') }}" method="POST" class="px-5 py-4 space-y-4 text-[13px]">
                @csrf

                <!-- penanda sumber submit -->
                <input type="hidden" name="_from" value="create" />

                {{-- Nama --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Nama pengguna baru..." required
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

                {{-- Email --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" placeholder="email@contoh.com" required
                        value="{{ old('email') }}"
                        @class([
                            'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                            focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                            'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('email'),
                            'border-slate-300' => !$errors->has('email'),
                        ])
                    />
                    @error('email')
                        <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">No. HP</label>
                    <input type="text" name="phone" placeholder="08xxxxxxxxxx" required
                        value="{{ old('phone') }}"
                        @class([
                            'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                            focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                            'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('phone'),
                            'border-slate-300' => !$errors->has('phone'),
                        ])
                    />
                    @error('phone')
                        <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">Kata Sandi</label>
                    <input type="password" name="password" placeholder="Minimal 8 karakter" required
                        @class([
                            'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                            focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                            'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('password'),
                            'border-slate-300' => !$errors->has('password'),
                        ])
                    />
                    @error('password')
                        <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">Peran</label>
                    <select name="role"
                        @class([
                            'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                            focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                            'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('role'),
                            'border-slate-300' => !$errors->has('role'),
                        ])
                    >
                        <option value="user" {{ old('role', $user->role ?? '') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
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

    <!-- MODAL: EDIT PENGGUNA -->
    <div x-show="showEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <!-- backdrop -->
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="closeEditModal()"></div>

        <!-- card -->
        <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-slate-200">
            <div class="px-5 py-4 border-b border-slate-200 flex items-start justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-800 leading-tight">Ubah Pengguna</div>
                    <div class="text-[11px] text-slate-500 leading-tight">
                        Perbarui data akun (kata sandi tidak dapat diubah di sini)
                    </div>
                </div>
                <button @click="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-sm font-semibold">
                    ✕
                </button>
            </div>

            <form x-bind:action="editActionUrl()" method="POST" class="px-5 py-4 space-y-4 text-[13px]">
                @csrf
                @method('PUT')

                <!-- penanda sumber submit -->
                <input type="hidden" name="_from" value="edit" />
                <!-- id user untuk reopen modal saat validasi error -->
                <input type="hidden" name="id" x-model="editUser.id" />

                {{-- Nama --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required
                        x-model="editUser.name"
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

                {{-- Email --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" required
                        x-model="editUser.email"
                        @class([
                            'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                            focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                            'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('email'),
                            'border-slate-300' => !$errors->has('email'),
                        ])
                    />
                    @error('email')
                        <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">No. HP</label>
                    <input type="text" name="phone" required
                        x-model="editUser.phone"
                        @class([
                            'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                            focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                            'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('phone'),
                            'border-slate-300' => !$errors->has('phone'),
                        ])
                    />
                    @error('phone')
                        <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div>
                    <label class="block text-[12px] font-medium text-slate-700 mb-1">Peran</label>
                    <select name="role"
                            x-model="editUser.role"
                            @class([
                            'w-full rounded-xl border px-3 py-2 text-[13px] text-slate-700 bg-white
                            focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500',
                            'border-red-400 focus:ring-red-500 focus:border-red-500' => $errors->has('role'),
                            'border-slate-300' => !$errors->has('role'),
                        ])
                    >
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                    @error('role')
                        <p class="text-[12px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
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
    function userPage() {
        return {
            showCreate: false,
            showEdit: false,
            users: [],

            editUser: {
                id: null,
                name: '',
                email: '',
                phone: '',
                role: 'user',
            },

            init(payload) {
                this.users = payload.users || [];

                @if ($errors->any() && old('_from') === 'create')
                    this.showCreate = true;
                @endif

                @if ($errors->any() && old('_from') === 'edit')
                    this.editUser.id        = {{ old('id') ?? 'null' }};
                    this.editUser.name      = "{{ old('name') }}";
                    this.editUser.email     = "{{ old('email') }}";
                    this.editUser.phone     = "{{ old('phone') }}";
                    this.editUser.role      = "{{ old('role') }}";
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
            openEditModal(user) {
                this.editUser.id        = user.id;
                this.editUser.name      = user.name;
                this.editUser.email     = user.email;
                this.editUser.phone     = user.phone ?? '';
                this.editUser.role      = user.role || 'user';

                this.showEdit = true;
            },
            closeEditModal() {
                this.showEdit = false;
            },

            editActionUrl() {
                return "{{ route('admin.user.update', ['id' => '__ID__']) }}"
                    .replace('__ID__', this.editUser.id ?? 0);
            },
        };
    }
</script>

@endsection
