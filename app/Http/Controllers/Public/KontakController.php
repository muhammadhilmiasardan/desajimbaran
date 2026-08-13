<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        return view('public.kontak');
    }

    public function kirim(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'contact' => 'required|string|max:100',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
            'consent' => 'required|accepted',
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'contact.required' => 'Nomor telepon atau email wajib diisi.',
            'subject.required' => 'Subjek wajib diisi.',
            'message.required' => 'Isi pesan wajib diisi.',
            'consent.required' => 'Anda harus menyetujui penggunaan data.',
        ]);

        Message::create([
            'name'    => $validated['name'],
            'contact' => $validated['contact'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'consent' => true,
            'status'  => 'new',
        ]);

        return redirect()->route('kontak')->with('success', 'Pesan Anda telah berhasil dikirim. Terima kasih atas aspirasi Anda.');
    }
}
