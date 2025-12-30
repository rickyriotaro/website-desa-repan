<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::query();
        
        if ($request->album) {
            $query->where("album", $request->album);
        }
        
        if ($request->type) {
            $query->where("type", $request->type);
        }
        
        $galleries = $query->latest()->paginate(12);
        $albums = Gallery::distinct()->pluck("album")->filter();
        
        return view("gallery.index", compact("galleries", "albums"));
    }

    public function show($id)
    {
        $gallery = Gallery::findOrFail($id);
        return view("gallery.show", compact("gallery"));
    }
}