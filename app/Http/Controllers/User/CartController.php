<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart  = session()->get('cart', []);
        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        return view('user.cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Stok produk habis!');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            // Cek stok tidak melebihi yang tersedia
            if ($cart[$id]['qty'] >= $product->stock) {
                return back()->with('error', 'Jumlah melebihi stok tersedia (' . $product->stock . ')!');
            }
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'name'  => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'qty'   => 1,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', '"' . $product->name . '" berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);
        $cart    = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return back()->with('error', 'Produk tidak ada di keranjang.');
        }

        if ($request->qty > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (' . $product->stock . ')!');
        }

        $cart[$id]['qty'] = $request->qty;
        session()->put('cart', $cart);

        return back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
