<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;

/**
 * Class AuthorController
 *
 * Mengelola data Author (Penulis)
 * - Mendukung CRUD lengkap
 * - Bisa digunakan untuk API (JSON) dan Blade (Admin Panel)
 * - Mendukung SoftDeletes
 * - Dilengkapi middleware auth (proteksi login)
 */
class AuthorController extends Controller
{
    /**
     * Konstruktor: hanya user login yang bisa akses halaman ini
     */
    public function __construct()
    {
        // ✅ Middleware harus dipanggil di constructor
        $this->middleware('auth');
    }

    /* -----------------------------------------------------------------
     | 🔹 READ: Tampilkan Semua Author
     -----------------------------------------------------------------*/
    public function index(Request $request)
    {
        $authors = Author::withTrashed()->orderBy('id', 'asc')->get();

        // Jika dari browser (HTML)
        if (!$request->expectsJson()) {
            return view('admin.authors.index', compact('authors'));
        }

        // Jika dari API
        return $this->jsonResponse(true, 'List of Authors', $authors);
    }

    /* -----------------------------------------------------------------
     | 🔹 CREATE: Simpan Author Baru
     -----------------------------------------------------------------*/
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name'        => 'required|string|max:100',
                'email'       => 'required|email|unique:authors,email',
                'birthdate'   => 'nullable|date',
                'nationality' => 'nullable|string|max:50',
                'website'     => 'nullable|string|max:150',
                'bio'         => 'nullable|string|max:500',
            ]);

            $author = Author::create($data);

            // Web Response
            if (!$request->expectsJson()) {
                return redirect()
                    ->route('admin.authors.index')
                    ->with('success', '✅ Penulis berhasil ditambahkan!');
            }

            // API Response
            return $this->jsonResponse(true, 'Author created successfully', $author, 201);

        } catch (QueryException $e) {
            return $this->jsonResponse(false, 'Database error: ' . $e->getMessage(), [], 500);
        } catch (\Exception $e) {
            return $this->jsonResponse(false, 'Error: ' . $e->getMessage(), [], 500);
        }
    }

    /* -----------------------------------------------------------------
     | 🔹 READ (Single): Lihat Detail Penulis (API Only)
     -----------------------------------------------------------------*/
    public function show(int $id): JsonResponse
    {
        $author = Author::withTrashed()->find($id);

        if (!$author) {
            return $this->jsonResponse(false, 'Author not found', [], 404);
        }

        return $this->jsonResponse(true, 'Author detail', $author);
    }

    /* -----------------------------------------------------------------
     | 🔹 UPDATE: Edit Data Author (API Only)
     -----------------------------------------------------------------*/
    public function update(Request $request, int $id): JsonResponse
    {
        $author = Author::find($id);

        if (!$author) {
            return $this->jsonResponse(false, 'Author not found', [], 404);
        }

        try {
            $data = $request->validate([
                'name'        => 'sometimes|required|string|max:100',
                'email'       => 'sometimes|required|email|unique:authors,email,' . $id,
                'birthdate'   => 'sometimes|nullable|date',
                'nationality' => 'sometimes|nullable|string|max:50',
                'website'     => 'sometimes|nullable|string|max:150',
                'bio'         => 'sometimes|nullable|string|max:500',
            ]);

            $author->update($data);

            return $this->jsonResponse(true, 'Author updated successfully', $author);

        } catch (QueryException $e) {
            return $this->jsonResponse(false, 'Database error: ' . $e->getMessage(), [], 500);
        } catch (\Exception $e) {
            return $this->jsonResponse(false, 'Error: ' . $e->getMessage(), [], 500);
        }
    }

    /* -----------------------------------------------------------------
     | 🔹 DELETE: Hapus (Soft Delete) Author
     -----------------------------------------------------------------*/
    public function destroy(Request $request, int $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return $this->handleNotFound($request, 'Penulis tidak ditemukan.');
        }

        $author->delete();

        if (!$request->expectsJson()) {
            return redirect()
                ->route('admin.authors.index')
                ->with('success', '🗑 Penulis berhasil dihapus (soft delete).');
        }

        return $this->jsonResponse(true, 'Author deleted successfully');
    }

    /* -----------------------------------------------------------------
     | 🔹 RESTORE: Pulihkan Author yang Dihapus
     -----------------------------------------------------------------*/
    public function restore(Request $request, int $id)
    {
        $author = Author::withTrashed()->find($id);

        if (!$author) {
            return $this->handleNotFound($request, 'Penulis tidak ditemukan.');
        }

        $author->restore();

        if (!$request->expectsJson()) {
            return redirect()
                ->route('admin.authors.index')
                ->with('success', '🔁 Penulis berhasil dipulihkan!');
        }

        return $this->jsonResponse(true, 'Author restored successfully');
    }

    /* -----------------------------------------------------------------
     | ⚙️ HELPER METHODS
     -----------------------------------------------------------------*/

    /**
     * 🔧 JSON Response helper
     */
    private function jsonResponse(bool $status, string $message, $data = [], int $code = 200): JsonResponse
    {
        return response()->json([
            'status'  => $status,
            'message' => $message,
            'data'    => $data,
        ], $code, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔧 Handle jika data tidak ditemukan (untuk Web & API)
     */
    private function handleNotFound(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return $this->jsonResponse(false, $message, [], 404);
        }

        return redirect()->back()->with('error', $message);
    }
}
