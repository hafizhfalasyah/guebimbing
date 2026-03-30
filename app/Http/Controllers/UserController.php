<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use App\Models\Cart;
use App\Models\Package;

class UserController extends Controller
{
    // ================================= HOME CONTROLLERS =================================
    public function userHome() {
        $packages = Package::query()
        ->where('is_active', true)
        ->orderBy('id', 'asc')
        ->orderBy('price', 'asc')
        ->get()
        ->map(function ($p) {
            $raw = trim((string) $p->image);
            $img = $raw
                ? (Str::startsWith($raw, ['http://','https://']) ? $raw : asset('storage/'.$raw))
                : asset('img/pexels-divinetechygirl-1181233.jpg');

            $price    = (int) ($p->price ?? 0);
            $duration = (string) ($p->duration ?? '');

            return (object)[
                'id'                 => $p->id,
                'image_url'          => $img,
                'name'               => $p->name,
                'slug'               => $p->slug,
                'short_description'  => $p->short_description,
                'long_description'   => $p->long_description,
                'duration'           => $duration,
                'intensity_level'    => $p->intensity_level,
                'price'              => $price,
                'is_active'          => (bool) $p->is_active,
            ];
        });

        return view('user.home', compact('packages'));
    }

    // ================================= CART CONTROLLERS =================================
    public function cart() {
        $user = Auth::user();
        $items = Cart::with('package')
            ->where('user_id', $user->id)
            ->get()
            ->map(function ($cart) {
                return [
                    'id' => $cart->package_id,
                    'name' => $cart->package->name,
                    'price' => $cart->package->price,
                    'sessions' => $cart->package->duration ?? '-',
                    'qty' => $cart->quantity,
                ];
            });

        $total = $items->sum(fn($i) => $i['price'] * $i['qty']);

        return response()->json([
            'items' => $items,
            'total' => $total,
            'count' => $items->sum('qty'),
        ]);
    }

    public function cartStore(Request $request)
    {
        $user = Auth::user();
        $packageId = $request->input('package_id');
        $qty = max(1, (int)$request->input('qty', 1));

        $cart = Cart::where('user_id', $user->id)
                    ->where('package_id', $packageId)
                    ->first();

        if ($cart) {
            $cart->quantity += $qty;
        } else {
            $cart = new Cart([
                'user_id' => $user->id,
                'package_id' => $packageId,
                'quantity' => $qty,
                'added_at' => now(),
            ]);
        }

        $cart->save();

        return $this->cart();
    }

    public function cartUpdate(Request $request)
    {
        $user = Auth::user();
        $packageId = $request->input('package_id');
        $qty = max(1, (int)$request->input('qty', 1));

        Cart::where('user_id', $user->id)
            ->where('package_id', $packageId)
            ->update(['quantity' => $qty]);

        return $this->cart();
    }

    public function cartRemove(Request $request)
    {
        $user = Auth::user();
        $packageId = $request->input('package_id');

        Cart::where('user_id', $user->id)
            ->where('package_id', $packageId)
            ->delete();

        return $this->cart();
    }

    public function cartClear()
    {
        $user = Auth::user();
        Cart::where('user_id', $user->id)->delete();
        return $this->cart();
    }
}
