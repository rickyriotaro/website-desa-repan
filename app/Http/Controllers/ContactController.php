<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\VillageProfile;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // In your ContactController or wherever you handle the contact route
    public function index()
    {
        $villageProfile = VillageProfile::first(); // or however you fetch it

        return view('contact.index', compact('villageProfile'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "nullable|email|max:255",
            "phone" => "nullable|string|max:15",
            "subject" => "required|string|max:255",
            "message" => "required|string",
            "type" => "required|in:contact,complaint,suggestion"
        ]);

        Contact::create($validated);

        return back()->with("success", "Pesan Anda berhasil dikirim! Terima kasih.");
    }
}
