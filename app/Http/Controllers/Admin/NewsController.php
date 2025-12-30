<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::with("category")->paginate(10);
        return view("admin.news.index", compact("news"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = NewsCategory::all();
        return view("admin.news.create", compact("categories"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "content" => "required|string",
            "category_id" => "nullable|exists:news_categories,id",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "status" => "required|in:draft,published",
        ]);

        $data = $request->except("image");
        $data["slug"] = Str::slug($request->title);
        $data["user_id"] = auth()->id();
        $data["status"] = $request->status;

        // Set published_at jika status published
        if ($request->status === 'published') {
            $data["published_at"] = now();
        }

        // Handle file upload
        if ($request->hasFile("image")) {
            $data["featured_image"] = $request->file("image")->store("news", "public");
        }

        News::create($data);
        return redirect()->route("admin.news.index")->with("success", "Berita berhasil ditambahkan!");
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        return view("admin.news.show", compact("news"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        $categories = NewsCategory::all();
        return view("admin.news.edit", compact("news", "categories"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "content" => "required|string",
            "category_id" => "nullable|exists:news_categories,id",
            "image" => "nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "status" => "required|in:draft,published",
        ]);

        $data = $request->except("image");
        $data["slug"] = Str::slug($request->title);

        // Set published_at jika status berubah ke published
        if ($request->status === 'published' && $news->status !== 'published') {
            $data["published_at"] = now();
        }

        // Handle file upload
        if ($request->hasFile("image")) {
            // Hapus gambar lama jika ada
            if ($news->featured_image) {
                Storage::disk("public")->delete($news->featured_image);
            }
            $data["featured_image"] = $request->file("image")->store("news", "public");
        }

        $news->update($data);
        return redirect()->route("admin.news.index")->with("success", "Berita berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        // Perbaikan: gunakan featured_image bukan image_url
        if ($news->featured_image) {
            Storage::disk("public")->delete($news->featured_image);
        }

        $news->delete();
        return redirect()->route("admin.news.index")->with("success", "Berita berhasil dihapus!");
    }
}
