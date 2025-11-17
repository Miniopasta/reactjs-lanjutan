<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    /**
     * 📨 Simpan pesan dari form contact (public)
     */
    public function store(Request $request)
    {
        // ✅ Validasi input form
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:100',
            'message' => 'required|string|max:1000',
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'message.required' => 'Pesan tidak boleh kosong.',
        ]);

        // 💾 Simpan ke database
        Contact::create([
            'name'    => strip_tags($validated['name']),
            'email'   => strip_tags($validated['email']),
            'message' => trim($validated['message']),
        ]);

        // ✅ Redirect dengan pesan sukses
        return redirect()
            ->route('contact')
            ->with('success', 'Terima kasih! Pesan kamu sudah terkirim dan akan segera kami tanggapi. 📬');
    }

    /**
     * 📥 Tampilkan semua pesan kontak (khusus admin)
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(10); // Pagination 10 data per halaman
        return view('admin.contacts.index', compact('contacts'));
    }

    /**
     * 🗑️ Hapus pesan kontak dari admin
     */
    public function destroy($id)
    {
        $contact = Contact::find($id);

        if (!$contact) {
            return redirect()
                ->route('admin.contacts.index')
                ->with('error', 'Pesan tidak ditemukan ❌');
        }

        $contact->delete();

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'Pesan berhasil dihapus 🗑️');
    }
}
