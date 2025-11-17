<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GenreController extends Controller
{
    /**
     * 🔹 Ambil semua genre
     * Bisa dipakai untuk API & View Admin
     */
    public function index(Request $request)
    {
        $genres = Genre::orderBy('id', 'asc')->get();

        // Cek: jika request datang dari browser (web), tampilkan Blade
        if ($request->expectsJson() === false) {
            return view('admin.genres.index', compact('genres'));
        }

        // Kalau dari API, kirim JSON
        return response()->json([
            'status'  => true,
            'message' => 'List of Genres',
            'data'    => $genres,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Tambah genre baru
     * Bisa lewat form admin atau API
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $genre = Genre::create($validated);

        // Jika dari web form (bukan JSON)
        if ($request->expectsJson() === false) {
            return redirect()
                ->route('admin.genres.index')
                ->with('success', 'Genre berhasil ditambahkan!');
        }

        // Jika dari API
        return response()->json([
            'status'  => true,
            'message' => 'Genre created successfully',
            'data'    => $genre,
        ], 201, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Detail genre berdasarkan ID (API only)
     */
    public function show(int $id): JsonResponse
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status'  => false,
                'message' => 'Genre not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Genre detail',
            'data'    => $genre,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Update genre berdasarkan ID (API only)
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status'  => false,
                'message' => 'Genre not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $genre->update($validated);

        return response()->json([
            'status'  => true,
            'message' => 'Genre updated successfully',
            'data'    => $genre,
        ], 200, [], JSON_PRETTY_PRINT);
    }

    /**
     * 🔹 Hapus genre berdasarkan ID (API only)
     */
    public function destroy(int $id): JsonResponse
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json([
                'status'  => false,
                'message' => 'Genre not found',
            ], 404, [], JSON_PRETTY_PRINT);
        }

        $genre->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Genre deleted successfully',
        ], 200, [], JSON_PRETTY_PRINT);
    }
}
