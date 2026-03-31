<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class InquiryController extends Controller
{
    /**
     * Store a newly created inquiry in storage and notify via email.
     */
    public function store(Request $request)
{
    // 1. Validate the incoming data
    $validated = $request->validate([
        'subject'        => 'required|string',
        'contact_person' => 'required|string|max:255',
        'email'          => 'required|email|max:255',
        'message'        => 'required|string',
        'company'        => 'nullable|string|max:255',
        'skill'          => 'nullable|string|max:255',
    ]);

    try {
        // 2. Save to Database
        \App\Models\Inquiry::create($validated);

        // 3. Prepare Email Body
        $emailBody = "New Inquiry: {$validated['subject']}\n";
        $emailBody .= "Name: {$validated['contact_person']}\n";
        $emailBody .= "Email: {$validated['email']}\n";
        
        if (!empty($validated['skill'])) {
            $emailBody .= "Skill: {$validated['skill']}\n";
        }

        $emailBody .= "\nMessage:\n{$validated['message']}";

        // 4. Send Email
        \Illuminate\Support\Facades\Mail::raw($emailBody, function ($message) use ($validated) {
            $message->to('info@karabati-care.org')
                    ->subject('Karabati Mission: ' . $validated['subject'])
                    ->replyTo($validated['email'], $validated['contact_person']);
        });

    } catch (\Exception $e) {
        // Log the error if mail fails, but the user still succeeds because DB saved
        \Illuminate\Support\Facades\Log::error("Mail Error: " . $e->getMessage());
    }

    return back()->with('success', 'Thank you! Your inquiry has been received successfully.');
}
}