<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use App\Models\Package;
use App\Models\Cart;

class AdminController extends Controller
{
    // ================================= HOME CONTROLLERS =================================
    public function home() {
        return view('admin.home');
    }

    // ================================= USER CONTROLLERS =================================
    public function user(Request $request) {
        $query = User::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $query->orderBy('created_at', 'desc');
        $users = $query->paginate(10)->withQueryString();

        return view('admin.user', compact('users'));
    }
    public function userStore(Request $request) {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'phone'     => 'required|regex:/^[0-9]{10,15}$/|unique:users,phone',
            'password'  => 'required|string|min:8',
            'role'      => 'required|in:user,admin',
        ]);

        try {
            $user = new User();
            $user->name     = $data['name'];
            $user->email    = $data['email'];
            $user->phone    = $data['phone'];
            $user->password = bcrypt($data['password']);
            $user->role     = $data['role'];
            $user->save();

            return redirect()
                ->route('admin.user')
                ->with('success', 'Pengguna baru berhasil dibuat.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data pengguna: ' . $e->getMessage());
        }
    }
    public function userUpdate(Request $request, $id) {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'phone'     => 'required|regex:/^[0-9]{10,15}$/|unique:users,phone,' . $user->id,
            'role'      => 'required|in:user,admin',
        ]);

        try {
            $user->name  = $data['name'];
            $user->email = $data['email'];
            $user->phone = $data['phone'];
            $user->role  = $data['role'];
            $user->save();

            return redirect()
                ->route('admin.user')
                ->with('success', 'Data pengguna berhasil diperbarui.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }
    public function userDestroy($id) {
        $user = User::findOrFail($id);

        try {
            if (Auth::check() && Auth::id() === $user->id) {
                return redirect()
                    ->route('admin.user')
                    ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
            }

            $user->delete();

            return redirect()
                ->route('admin.user')
                ->with('success', 'Data pengguna berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.user')
                ->with('error', 'Gagal menghapus pengguna.');
        }
    }

    // ================================= PACKAGE CONTROLLERS =================================
    public function package(Request $request) {
        $query = Package::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%");
            });
        }

        $query->orderBy('created_at', 'desc');
        $packages = $query->paginate(10)->withQueryString();

        return view('admin.package', compact('packages'));
    }
    public function packageStore(Request $request) {
        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255|unique:packages,slug',
            'short_description' => 'nullable|string',
            'long_description'  => 'nullable|string',
            'duration'          => 'nullable|string|max:255',
            'intensity_level'   => 'required|in:basic,regular,intensive',
            'price'             => 'required|numeric|min:0',
            'is_active'         => 'required|boolean',
            'image'             => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $pkg = new Package();

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('packages', 'public');
                $pkg->image = $path;
            }

            $pkg->name              = $data['name'];
            $pkg->slug              = $data['slug'] ?? Str::slug($data['name']);
            $pkg->short_description = $data['short_description'] ?? null;
            $pkg->long_description  = $data['long_description'] ?? null;
            $pkg->duration          = $data['duration'] ?? null;
            $pkg->intensity_level   = $data['intensity_level'];
            $pkg->price             = $data['price'];
            $pkg->is_active         = $data['is_active'];
            $pkg->save();

            return redirect()
                ->route('admin.package')
                ->with('success', 'Paket baru berhasil dibuat.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data paket: ' . $e->getMessage());
        }
    }
    public function packageUpdate(Request $request, $id) {
        $pkg = Package::findOrFail($id);

        $data = $request->validate([
            'name'              => 'required|string|max:255',
            'slug'              => 'required|string|max:255|unique:packages,slug,' . $pkg->id,
            'short_description' => 'nullable|string',
            'long_description'  => 'nullable|string',
            'duration'          => 'nullable|string|max:255',
            'intensity_level'   => 'required|in:basic,regular,intensive',
            'price'             => 'required|numeric|min:0',
            'is_active'         => 'required|boolean',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            if ($request->hasFile('image')) {
                if ($pkg->image && Storage::disk('public')->exists($pkg->image)) {
                    Storage::disk('public')->delete($pkg->image);
                }

                $path = $request->file('image')->store('packages', 'public');
                $pkg->image = $path;
            }

            $pkg->name              = $data['name'];
            $pkg->slug              = $data['slug'];
            $pkg->short_description = $data['short_description'] ?? null;
            $pkg->long_description  = $data['long_description'] ?? null;
            $pkg->duration          = $data['duration'] ?? null;
            $pkg->intensity_level   = $data['intensity_level'];
            $pkg->price             = $data['price'];
            $pkg->is_active         = $data['is_active'];
            $pkg->save();

            return redirect()
                ->route('admin.package')
                ->with('success', 'Data paket berhasil diperbarui.');
        } catch (QueryException $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
        }
    }
    public function packageDestroy($id) {
        $pkg = Package::findOrFail($id);

        try {
            if ($pkg->image && Storage::disk('public')->exists($pkg->image)) {
                Storage::disk('public')->delete($pkg->image);
            }

            $pkg->delete();

            return redirect()
                ->route('admin.package')
                ->with('success', 'Data paket berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.package')
                ->with('error', 'Gagal menghapus paket.');
        }
    }

    // ================================= CART CONTROLLERS =================================
    public function cart(Request $request) {
        $q = $request->input('q');

        $carts = Cart::with(['user:id,name,email', 'package:id,name,slug,price'])
            ->when($q, function ($query) use ($q) {
                $query->whereHas('user', function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                })->orWhereHas('package', function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('added_at')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.cart', compact('carts'));
    }
}
