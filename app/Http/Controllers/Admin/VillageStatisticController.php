<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageStatistic;
use Illuminate\Http\Request;

class VillageStatisticController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $statistics = VillageStatistic::paginate(10);
        return view("admin.village-statistics.index", compact("statistics"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.village-statistics.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "category" => "required|string|max:255",
            "label" => "required|string|max:255",
            "value" => "required|numeric",
            "unit" => "nullable|string|max:255",
            "description" => "nullable|string",
        ]);

        VillageStatistic::create($request->all());

        return redirect()->route("admin.village-statistics.index")->with("success", "Statistik desa berhasil ditambahkan!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Not typically used for simple CRUD, but can be implemented if needed
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VillageStatistic $villageStatistic)
    {
        return view("admin.village-statistics.edit", ["statistic" => $villageStatistic]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VillageStatistic $villageStatistic)
    {
        $request->validate([
            "category" => "required|string|max:255",
            "label" => "required|string|max:255",
            "value" => "required|numeric",
            "unit" => "nullable|string|max:255",
            "description" => "nullable|string",
        ]);

        $villageStatistic->update($request->all());

        return redirect()->route("admin.village-statistics.index")->with("success", "Statistik desa berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VillageStatistic $villageStatistic)
    {
        $villageStatistic->delete();
        return redirect()->route("admin.village-statistics.index")->with("success", "Statistik desa berhasil dihapus!");
    }
}
