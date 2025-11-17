<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * 📚 Tampilkan semua data buku
     */
    public function index(Request $request)
    {
        $books = Book::with(['author', 'genre'])
            ->withTrashed()
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($book) {
                // ✅ Tambahkan gambar default jika kosong
                if (empty($book->cover_image)) {
                    $book->cover_image = asset('images/default-book.png');
                } elseif (!str_starts_with($book->cover_image, 'http')) {
                    // Pastikan path-nya benar
                    $book->cover_image = asset($book->cover_image);
                }
                return $book;
            });

        $authors = Author::whereNull('deleted_at')->orderBy('name')->get();
        $genres  = Genre::whereNull('deleted_at')->orderBy('name')->get();

        return view('admin.books.index', compact('books', 'authors', 'genres'));
    }

    /**
     * ✍️ Tampilkan form tambah buku
     */
    public function create()
    {
        $authors = Author::whereNull('deleted_at')->orderBy('name')->get();
        $genres  = Genre::whereNull('deleted_at')->orderBy('name')->get();

        return view('admin.books.create', compact('authors', 'genres'));
    }

    /**
     * ✍️ Simpan buku baru
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'author_id'   => 'required|exists:authors,id',
            'genre_id'    => 'required|exists:genres,id',
            'publisher'   => 'nullable|string|max:255',
            'year'        => 'nullable|integer|min:1000|max:' . date('Y'),
            'price'       => 'nullable|integer|min:0',
            'comic_type'  => 'required|in:bebas,selain_komik,komik',
            'summary'     => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        try {
            // ✅ Upload cover jika ada
            if ($request->hasFile('cover_image')) {
                $path = $request->file('cover_image')->store('covers', 'public');
                $data['cover_image'] = 'storage/' . $path;
            } else {
                // ✅ Tambahkan default cover jika user tidak upload
                $data['cover_image'] = 'images/default-book.png';
            }

            Book::create($data);

            return redirect()
                ->route('admin.books.index')
                ->with('success', '📘 Buku berhasil ditambahkan!');
        } catch (QueryException $e) {
            return back()->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * ✏️ Tampilkan form edit buku
     */
    public function edit($id)
    {
        $book = Book::withTrashed()->findOrFail($id);
        $authors = Author::whereNull('deleted_at')->orderBy('name')->get();
        $genres  = Genre::whereNull('deleted_at')->orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'authors', 'genres'));
    }

    /**
     * ✏️ Update data buku
     */
    public function update(Request $request, $id)
    {
        $book = Book::withTrashed()->findOrFail($id);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'author_id'   => 'required|exists:authors,id',
            'genre_id'    => 'required|exists:genres,id',
            'publisher'   => 'nullable|string|max:255',
            'year'        => 'nullable|integer|min:1000|max:' . date('Y'),
            'price'       => 'nullable|integer|min:0',
            'comic_type'  => 'required|in:bebas,selain_komik,komik',
            'summary'     => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        try {
            // ✅ Update cover jika diubah
            if ($request->hasFile('cover_image')) {
                if ($book->cover_image && Storage::exists(str_replace('/storage/', '', $book->cover_image))) {
                    Storage::delete(str_replace('/storage/', '', $book->cover_image));
                }
                $path = $request->file('cover_image')->store('covers', 'public');
                $data['cover_image'] = 'storage/' . $path;
            }

            $book->update($data);

            return redirect()
                ->route('admin.books.index')
                ->with('success', '✏️ Buku berhasil diperbarui!');
        } catch (QueryException $e) {
            return back()->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * 🗑 Soft delete buku
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('success', '🗑 Buku berhasil dihapus!');
    }

    /**
     * 🔄 Pulihkan buku
     */
    public function restore($id)
    {
        $book = Book::withTrashed()->findOrFail($id);
        $book->restore();

        return redirect()
            ->route('admin.books.index')
            ->with('success', '🔁 Buku berhasil dipulihkan!');
    }
}
