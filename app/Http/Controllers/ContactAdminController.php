<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactAdminController extends Controller
{
    /**
     * Tampilkan daftar seluruh pesan masuk dengan pagination 10 item.
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);

        return view('post.contacts.index', compact('contacts'));
    }

    /**
     * Tampilkan detail pesan dan otomatis tandai sebagai sudah dibaca (is_read = true).
     */
    public function show(Contact $contact)
    {
        if (!$contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('post.contacts.show', compact('contact'));
    }

    /**
     * Opsional: hapus pesan kontak jika diperlukan.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('post.contacts.index')->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
