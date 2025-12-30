<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = NewsCategory::paginate(10);
        // dd($categories->toArray()); // Temporarily add for debugging
        return view("admin.news-categories.index", compact("categories"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.news-categories.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255|unique:news_categories",
        ]);

        NewsCategory::create($request->all());

        return redirect()->route("admin.news-categories.index")->with("success", "Kategori berita berhasil ditambahkan!");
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
    public function edit(NewsCategory $newsCategory)
    {
        return view("admin.news-categories.edit", ["category" => $newsCategory]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NewsCategory $newsCategory)
    {
        $request->validate([
            "name" => "required|string|max:255|unique:news_categories,name," . $newsCategory->id,
        ]);

        $newsCategory->update($request->all());

        return redirect()->route("admin.news-categories.index")->with("success", "Kategori berita berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewsCategory $newsCategory)
    {
        $newsCategory->delete();
        return redirect()->route("admin.news-categories.index")->with("success", "Kategori berita berhasil dihapus!");
    }
}
