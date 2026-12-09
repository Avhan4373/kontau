<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function __invoke(StoreMessageRequest $request): RedirectResponse
    {
        // Honeypot terisi → anggap bot: pura-pura sukses, jangan simpan.
        if ($request->filled('website')) {
            return redirect()->to('/#kontak')->with('status', 'Terima kasih, pesan Anda sudah kami terima.');
        }

        Message::create($request->safe()->only(['name', 'email', 'subject', 'body']));

        return redirect()->to('/#kontak')->with('status', 'Terima kasih, pesan Anda sudah kami terima. Kami akan membalas lewat email.');
    }
}
