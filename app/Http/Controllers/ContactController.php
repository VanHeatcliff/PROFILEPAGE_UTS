<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
        ]);

        Contact::create($validated);

        // Kirim notif ke email Anda (opsional)
        // Mail::to('you@example.com')->send(new ContactMail($validated));

        return back()->with('success', 'Pesan berhasil dikirim! Saya akan segera membalas.');
    }
}