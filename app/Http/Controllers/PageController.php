<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function blog()
    {
        return view('pages.blog');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function booking()
    {
        return view('pages.booking');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255'],
            'phone' => ['required','string','max:50'],
            'message' => ['required','string','max:5000'],
        ]);

        // For now, just flash success. You can integrate mail later.
        return back()->with('status', 'Terima kasih! Pesan Anda telah dikirim.');
    }

    public function submitBooking(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['nullable','email','max:255'],
            'phone' => ['required','string','max:50'],
            'date' => ['required','date'],
            'time' => ['required','string','max:20'],
            'service' => ['required','string','max:255'],
            'notes' => ['nullable','string','max:5000'],
        ]);

        return back()->with('status', 'Booking berhasil! Kami akan menghubungi Anda segera.');
    }
}


