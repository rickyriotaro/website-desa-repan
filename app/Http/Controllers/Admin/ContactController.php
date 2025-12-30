<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts = Contact::orderBy("created_at", "desc")->paginate(10);
        return view("admin.contacts.index", compact("contacts"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route("admin.contacts.index")->with("success", "Pesan kontak berhasil dihapus!");
    }

    /**
     * Reply to a contact message (optional, not fully implemented in this version).
     */
    public function reply(Request $request, Contact $contact)
    {
        // This method is optional and would typically involve sending an email or marking as replied.
        // For now, we'll just add a note or change a status if needed.
        // Example: $contact->update(["status" => "replied", "admin_reply" => $request->reply_message]);
        return back()->with("info", "Fitur balas pesan belum diimplementasikan sepenuhnya.");
    }
}
