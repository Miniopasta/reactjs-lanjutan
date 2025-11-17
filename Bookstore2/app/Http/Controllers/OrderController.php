<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * 📦 Tampilkan semua pesanan (Admin)
     */
    public function index()
    {
        $orders = Order::with('items.book')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * ➕ Form buat pesanan manual dari admin
     */
    public function create()
    {
        $books = Book::orderBy('title', 'asc')->get();
        return view('admin.orders.create', compact('books'));
    }

    /**
     * 💾 Simpan pesanan baru (manual / checkout)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_email' => 'nullable|email',
            'books'          => 'required|array|min:1',
            'quantities'     => 'required|array|min:1',
        ], [
            'books.required' => 'Minimal satu buku harus dipilih.',
        ]);

        DB::beginTransaction();

        try {
            // Buat pesanan baru
            $order = Order::create([
                'customer_name'  => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'total_price'    => 0,
            ]);

            $total = 0;

            // Simpan item-item pesanan
            foreach ($validated['books'] as $index => $bookId) {
                $book = Book::find($bookId);

                if (!$book) {
                    throw new \Exception("Buku dengan ID $bookId tidak ditemukan.");
                }

                $qty = max(1, (int) ($validated['quantities'][$index] ?? 1));
                $subtotal = $book->price * $qty;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id'  => $book->id,
                    'quantity' => $qty,
                    'price'    => $book->price,
                ]);
            }

            // Update total harga
            $order->update(['total_price' => $total]);

            DB::commit();

            return redirect()
                ->route('admin.orders.index')
                ->with('success', '✅ Pesanan berhasil dibuat!');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', '❌ Gagal membuat pesanan: ' . $e->getMessage());
        }
    }

    /**
     * 🔍 Tampilkan detail pesanan
     */
    public function show($id)
    {
        $order = Order::with('items.book')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * ❌ Hapus pesanan beserta item-itemnya
     */
    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return redirect()
                ->back()
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        DB::transaction(function () use ($order) {
            $order->items()->delete();
            $order->delete();
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', '🗑 Pesanan berhasil dihapus.');
    }
}
