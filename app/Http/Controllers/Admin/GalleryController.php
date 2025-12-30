<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::paginate(10);
        return view("admin.galleries.index", compact("galleries"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.galleries.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "type" => "required|in:image,video",
            "file" => [
                "required",
                "file",
                "max:10240",
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->type === 'image' && !in_array($value->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif'])) {
                        $fail('File harus berupa gambar (jpg, jpeg, png, gif) untuk tipe image.');
                    }
                    if ($request->type === 'video' && !in_array($value->getClientOriginalExtension(), ['mp4', 'mov', 'avi'])) {
                        $fail('File harus berupa video (mp4, mov, avi) untuk tipe video.');
                    }
                },
            ],
            "description" => "nullable|string", // Tambahkan validasi untuk description
            "album" => "nullable|string|max:255", // Tambahkan validasi untuk album
        ]);

        $filePath = $request->file("file")->store("galleries", "public");

        Gallery::create([
            "title" => $request->title,
            "type" => $request->type,
            "file_path" => $filePath,
            "user_id" => auth()->id(),
            "description" => $request->description, // Tambahkan ini
            "album" => $request->album, // Tambahkan ini
        ]);

        return redirect()->route("admin.galleries.index")->with("success", "Media berhasil ditambahkan ke galeri!");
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
    public function edit(Gallery $gallery)
    {
        return view("admin.galleries.edit", compact("gallery"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "type" => "required|in:image,video",
            "file" => [
                "nullable",
                "file",
                "max:10240",
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->type === 'image' && !in_array($value->getClientOriginalExtension(), ['jpg', 'jpeg', 'png', 'gif'])) {
                        $fail('File harus berupa gambar (jpg, jpeg, png, gif) untuk tipe image.');
                    }
                    if ($value && $request->type === 'video' && !in_array($value->getClientOriginalExtension(), ['mp4', 'mov', 'avi'])) {
                        $fail('File harus berupa video (mp4, mov, avi) untuk tipe video.');
                    }
                },
            ],
            "description" => "nullable|string", // Tambahkan validasi
            "album" => "nullable|string|max:255", // Tambahkan validasi
        ]);

        $data = $request->only(["title", "type", "description", "album"]); // Perluas array yang diambil

        if ($request->hasFile("file")) {
            if ($gallery->file_path) {
                Storage::disk("public")->delete($gallery->file_path);
            }
            $data["file_path"] = $request->file("file")->store("galleries", "public");
        }

        $gallery->update($data);

        return redirect()->route("admin.galleries.index")->with("success", "Media galeri berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        if ($gallery->file_path) {
            Storage::disk("public")->delete($gallery->file_path);
        }
        $gallery->delete();
        return redirect()->route("admin.galleries.index")->with("success", "Media galeri berhasil dihapus!");
    }
}
