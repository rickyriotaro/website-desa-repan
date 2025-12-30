<?php

namespace App\Http\Controllers;

use App\Models\VillagePotential;
use App\Models\PotentialCategory;
use Illuminate\Http\Request;

class VillagePotentialController extends Controller
{
    public function index(Request $request)
    {
        $query = VillagePotential::where("status", "published")->with("category");

        // Perbaikan 1: Gunakan potential_category_id langsung
        if ($request->potential_category_id) {
            $query->where('potential_category_id', $request->potential_category_id);
        }

        // Atau jika ingin tetap menggunakan slug category
        if ($request->category) {
            $query->whereHas("category", function ($q) use ($request) {
                $q->where("slug", $request->category);
            });
        }

        $potentials = $query->latest()->paginate(12);
        $categories = PotentialCategory::all();

        return view("village-potentials.index", compact("potentials", "categories"));
    }

    public function show(string $slug)
    {
        $potential = VillagePotential::where('slug', $slug)->with('category')->firstOrFail();

        // Perbaikan 2: Pastikan menggunakan nama kolom yang benar
        $relatedPotentials = VillagePotential::where('potential_category_id', $potential->potential_category_id)
            ->where('id', '!=', $potential->id)
            ->where('status', 'published') // Tambahkan filter status
            ->take(4)
            ->get();

        // Perbaikan 3: Gunakan relasi yang benar untuk count
        $categories = PotentialCategory::withCount([
            'potentials' => function ($query) {
                $query->where('status', 'published');
            }
        ])->get();

        return view('village-potentials.show', compact('potential', 'relatedPotentials', 'categories'));
    }
}
