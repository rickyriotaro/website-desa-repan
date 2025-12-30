<?php

namespace App\Http\Controllers;

use App\Models\VillageProfile;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Agenda;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $villageProfile = VillageProfile::first();
        $latestNews = News::where('status', 'published')
            ->latest('published_at')
            ->take(6)
            ->get();
        $latestGalleries = Gallery::latest()->take(8)->get();
        $upcomingAgendas = Agenda::where('start_date', '>=', now())
            ->where('status', 'scheduled')
            ->orderBy('start_date')
            ->take(5)
            ->get();

        return view('home', compact('villageProfile', 'latestNews', 'latestGalleries', 'upcomingAgendas'));
    }
}
