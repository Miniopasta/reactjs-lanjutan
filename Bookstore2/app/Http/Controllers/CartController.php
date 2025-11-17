<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * 🛒 Tampilkan isi keranjang
     */
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Jika user login biasa, tampilkan view user/cart.blade.php
        if (Auth::check() && Auth::user()->role === 'user') {
            return view('user.cart', compact('cart', 'total'));
        }

        // Jika admin, tampilkan versi admin
        return view('admin.cart.index', compact('cart', 'total'));
    }

    /**
     * ➕ Tambahkan buku ke keranjang
     */
    public function add(Request $request, $bookId)
    {
        $book = Book::findOrFail($bookId);
        $cart = Session::get('cart', []);

        $cart[$bookId] = [
            'title'    => $book->title,
            'price'    => $book->price ?? 0,
            'quantity' => isset($cart[$bookId]) ? $cart[$bookId]['quantity'] + 1 : 1,
            'cover'    => $book->cover_image
                ? (str_starts_with($book->cover_image, 'http')
                    ? $book->cover_image
                    : asset('storage/' . $book->cover_image))
                : asset('images/default-book.png'),
        ];

        Session::put('cart', $cart);

        // Jika request dari fetch/AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => '📚 Buku berhasil ditambahkan ke keranjang!',
                'cart_count' => count($cart),
            ]);
        }

        return redirect()->back()->with('success', '📚 Buku ditambahkan ke keranjang!');
    }

    /**
     * ✏️ Update jumlah item
     */
    public function update(Request $request, $bookId)
    {
        $cart = Session::get('cart', []);
        $quantity = max(1, (int) $request->quantity);

        if (!isset($cart[$bookId])) {
            return redirect()->back()->with('error', 'Item tidak ditemukan di keranjang!');
        }

        $cart[$bookId]['quantity'] = $quantity;
        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Jumlah buku diperbarui!');
    }

    /**
     * ❌ Hapus item
     */
    public function remove(Request $request, $bookId)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$bookId])) {
            unset($cart[$bookId]);
            Session::put('cart', $cart);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => '🗑 Buku dihapus dari keranjang!',
                'cart_count' => count($cart),
            ]);
        }

        return redirect()->back()->with('success', '🗑 Buku dihapus dari keranjang!');
    }

    /**
     * 🧹 Kosongkan keranjang
     */
    public function clear()
    {
        Session::forget('cart');
        return redirect()->back()->with('success', '🧺 Keranjang berhasil dikosongkan.');
    }

    /**
     * ✅ Proses checkout & simpan pesanan ke database
     */
    public function checkout(Request $request)
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        $validated = $request->validate([
            'customer_name'  => 'nullable|string|max:100',
            'customer_email' => 'nullable|email|max:100',
        ]);

        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        DB::beginTransaction();
        try {
            // Simpan pesanan utama (orders)
            $order = Order::create([
                'customer_name'  => $validated['customer_name'] ?? (Auth::user()->name ?? 'Guest'),
                'customer_email' => $validated['customer_email'] ?? (Auth::user()->email ?? null),
                'total_price'    => $total,
            ]);

            // Simpan item pesanan
            foreach ($cart as $bookId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id'  => $bookId,
                    'quantity' => $item['quantity'],
                    'price'    => $item['price'],
                ]);
            }

            // Simpan ke session untuk halaman sukses
            session([
                'order' => [
                    'total' => $total,
                    'items' => $cart,
                ],
            ]);

            // Hapus keranjang
            Session::forget('cart');
            DB::commit();

            // Jika user biasa → arahkan ke halaman sukses
            if (Auth::check() && Auth::user()->role === 'user') {
                return redirect()
                    ->route('user.checkout.success')
                    ->with('success', 'Checkout berhasil 🎉');
            }

            // Jika admin → ke halaman order admin
            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('success', '✅ Pesanan berhasil dibuat!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', '❌ Gagal memproses pesanan: ' . $th->getMessage());
        }
    }
}
