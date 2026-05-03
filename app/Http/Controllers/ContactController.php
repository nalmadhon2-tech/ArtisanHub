<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email',
            'subject'    => 'required|string|max:255',
            'message'    => 'required|string',
        ]);

        // 2. Save to database
        $contact = Contact::create($request->only([
            'first_name', 'last_name', 'email', 'subject', 'message'
        ]));

        // 3. Send notification to all admins
        $admins = Admin::all();
        foreach ($admins as $admin) {
            \App\Http\Controllers\NotificationController::send(
                $admin,
                'New Contact Message',
                'New message from ' . $contact->first_name . ' ' . $contact->last_name . ': ' . $contact->subject
            );
        }

        // 4. Return success
        return back()->with('success', 'Your message has been sent successfully!');
    }
}
