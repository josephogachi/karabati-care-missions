<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required'
        ]);

        // Send email (You can create a Mailable, or use a simple raw email for now)
        Mail::raw("New Message from: {$data['name']}\nEmail: {$data['email']}\n\nMessage:\n{$data['message']}", function ($message) use ($data) {
            $message->to('info@karabati-care.org') // REPLACE WITH YOUR REAL EMAIL
                    ->subject('New Contact Form Submission');
        });

        return back()->with('success', 'Thank you! Your message has been sent directly to our team.');
    }
}
