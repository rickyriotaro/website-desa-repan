<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agendas = Agenda::orderBy("start_date", "desc")->paginate(10);
        return view("admin.agendas.index", compact("agendas"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.agendas.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "start_date" => "required|date",
            "location" => "required|string|max:255",
            "description" => "nullable|string",
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id(); // Ambil ID pengguna yang login

        Agenda::create($data);

        return redirect()->route("admin.agendas.index")->with("success", "Agenda berhasil ditambahkan!");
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
    public function edit(Agenda $agenda)
    {
        return view("admin.agendas.edit", compact("agenda"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            "title" => "required|string|max:255",
            "start_date" => "required|date",
            "location" => "required|string|max:255",
            "description" => "nullable|string",
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id(); // Opsional, tergantung kebutuhan

        $agenda->update($data);

        return redirect()->route("admin.agendas.index")->with("success", "Agenda berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return redirect()->route("admin.agendas.index")->with("success", "Agenda berhasil dihapus!");
    }
}
