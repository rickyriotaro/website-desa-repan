<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillagePotential;
use App\Models\PotentialCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VillagePotentialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $potentials = VillagePotential::with("category")->paginate(10);
        return view("admin.village-potentials.index", compact("potentials"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = PotentialCategory::all();
        return view("admin.village-potentials.create", compact("categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "description" => "required|string",
            "potential_category_id" => "nullable|exists:potential_categories,id",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "status" => "required|in:draft,published",
        ]);

        $data = $request->except("image");
        $data['slug'] = Str::slug($request->input('title'));
        $data['user_id'] = auth()->id();
        $data['status'] = $request->input('status');

        if ($request->hasFile("image")) {
            $data["image"] = $request->file("image")->store("village_potentials", "public");
        }

        VillagePotential::create($data);

        return redirect()->route("admin.village-potentials.index")->with("success", "Potensi desa berhasil ditambahkan!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Not typically used for simple CRUD
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VillagePotential $villagePotential)
    {
        $categories = PotentialCategory::all();
        return view("admin.village-potentials.edit", ["potential" => $villagePotential, "categories" => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VillagePotential $villagePotential)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "description" => "required|string",
            "potential_category_id" => "nullable|exists:potential_categories,id",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "status" => "required|in:draft,published",
        ]);

        $data = $request->except("image");
        $data['slug'] = Str::slug($request->input('title'));
        $data['status'] = $request->input('status');

        if ($request->hasFile("image")) {
            if ($villagePotential->image) {
                Storage::disk("public")->delete($villagePotential->image);
            }
            $data["image"] = $request->file("image")->store("village_potentials", "public");
        }

        $villagePotential->update($data);

        return redirect()->route("admin.village-potentials.index")->with("success", "Potensi desa berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VillagePotential $villagePotential)
    {
        if ($villagePotential->image) {
            Storage::disk("public")->delete($villagePotential->image);
        }
        $villagePotential->delete();
        return redirect()->route("admin.village-potentials.index")->with("success", "Potensi desa berhasil dihapus!");
    }
}
