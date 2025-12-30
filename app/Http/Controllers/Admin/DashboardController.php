<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Gallery;
use App\Models\VillagePotential;
use App\Models\LetterRequest;
use App\Models\Agenda;
use App\Models\Contact;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_news' => News::count(),
            'total_galleries' => Gallery::count(),
            'total_potentials' => VillagePotential::count(),
            'total_letter_requests' => LetterRequest::count(),
            'pending_letters' => LetterRequest::where('status', 'pending')->count(),
            'total_agendas' => Agenda::count(),
            'total_contacts' => Contact::count(),
            'unread_contacts' => Contact::where('status', 'unread')->count(),
        ];

        $recent_letters = LetterRequest::latest()->take(5)->get();
        $recent_contacts = Contact::latest()->take(5)->get();
        $upcoming_agendas = Agenda::where('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_letters', 'recent_contacts', 'upcoming_agendas'));
    }
}
