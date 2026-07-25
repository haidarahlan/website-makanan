<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Keranjang kamu kosong!');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });
        $user  = Auth::user();

        return view('user.checkout.index', compact('cart', 'total', 'user'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Keranjang kamu kosong!');
        }

        $request->validate([
            'address' => 'required|string|min:10',
            'phone'   => 'required|string|min:8|max:15',
        ], [
            'address.required' => 'Alamat pengiriman wajib diisi.',
            'address.min'      => 'Alamat minimal 10 karakter.',
            'phone.required'   => 'Nomor telepon wajib diisi.',
            'phone.min'        => 'Nomor telepon minimal 8 digit.',
        ]);

        DB::beginTransaction();

        try {
            // Hitung total
            $total = collect($cart)->sum(function ($item) {
                return $item['price'] * $item['qty'];
            });

            // Buat Order
            $order = Order::create([
                'user_id'     => Auth::id(),
                'total_price' => $total,
                'address'     => $request->address,
                'phone'       => $request->phone,
                'status'      => 'pending',
            ]);

            // Simpan tiap item & kurangi stok
            foreach ($cart as $productId => $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'qty'        => $item['qty'],
                    'price'      => $item['price'],
                ]);

                // Kurangi stok produk
                Product::where('id', $productId)
                    ->decrement('stock', $item['qty']);
            }

            // Kosongkan cart
            session()->forget('cart');

            DB::commit();

            return redirect('/orders/' . $order->id)
                ->with('success', 'Pesanan berhasil dibuat! Kami akan segera memproses pesananmu.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }
}
