<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $query = Agenda::query();

        // Filter berdasarkan status jika ada
        if (request('status')) {
            $query->where('status', request('status'));
        }

        // Filter berdasarkan bulan jika ada
        if (request('month')) {
            $query->whereMonth('start_date', request('month'));
        }

        // Urutkan berdasarkan start_date
        $agendas = $query->orderBy('start_date', 'desc')->paginate(10);

        return view('agendas.index', compact('agendas'));
    }

    public function show($id)
    {
        $agenda = Agenda::findOrFail($id);
        return view("agendas.show", compact("agenda"));
    }
}
