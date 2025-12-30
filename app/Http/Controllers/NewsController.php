<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::where("status", "published")->with("category", "user");

        if ($request->category) {
            $query->whereHas("category", function ($q) use ($request) {
                $q->where("slug", $request->category);
            });
        }

        if ($request->search) {
            $query->where("title", "like", "%" . $request->search . "%");
        }

        $news = $query->latest("published_at")->paginate(12);
        $categories = NewsCategory::all();

        return view("news.index", compact("news", "categories"));
    }

    public function show($slug)
    {
        $news = News::where("slug", $slug)
            ->where("status", "published")
            ->with("category", "user")
            ->firstOrFail();

        // Increment views
        $news->increment("views");

        // Ambil berita terbaru (misalnya 4 item)
        $latestNews = News::where("status", "published")
            ->where("id", "!=", $news->id)
            ->latest("published_at")
            ->take(4)
            ->get();

        $categories = NewsCategory::withCount('news')->get(); // Ambil kategori dengan jumlah berita

        return view("news.show", compact("news", "latestNews", "categories"));
    }

    public function news()
    {
        return $this->hasMany(News::class, 'category_id');
    }
}
