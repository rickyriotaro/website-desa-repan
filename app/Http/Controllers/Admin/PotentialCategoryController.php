<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PotentialCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PotentialCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = PotentialCategory::paginate(10);
        return view("admin.potential-categories.index", compact("categories"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.potential-categories.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255|unique:potential_categories",
            "slug" => "nullable|string|unique:potential_categories,slug",
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->input('name')); // Tambahkan slug berdasarkan name

        PotentialCategory::create($data);

        return redirect()->route("admin.potential-categories.index")->with("success", "Kategori potensi berhasil ditambahkan!");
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
    public function edit(PotentialCategory $potentialCategory)
    {
        return view("admin.potential-categories.edit", ["category" => $potentialCategory]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PotentialCategory $potentialCategory)
    {
        $request->validate([
            "name" => "required|string|max:255|unique:potential_categories,name," . $potentialCategory->id,
            "slug" => "nullable|string|unique:potential_categories,slug"  . $potentialCategory->id,
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->input('name'));

        $potentialCategory->update($data);

        return redirect()->route("admin.potential-categories.index")->with("success", "Kategori potensi berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PotentialCategory $potentialCategory)
    {
        $potentialCategory->delete();
        return redirect()->route("admin.potential-categories.index")->with("success", "Kategori potensi berhasil dihapus!");
    }
}
