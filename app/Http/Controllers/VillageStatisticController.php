<?php

namespace App\Http\Controllers;

use App\Models\VillageStatistic;
use Illuminate\Http\Request;

class VillageStatisticController extends Controller
{
    public function index()
    {
        $statistics = VillageStatistic::all();

        // Persiapan data untuk diagram
        $categories = $statistics->pluck('category')->unique()->values();
        $values = $statistics->pluck('value')->values();

        return view('village-statistics.index', compact('statistics', 'categories', 'values'));
    }
}
