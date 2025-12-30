<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LetterRequestController extends Controller
{
    public function index()
    {
        return view("letter-requests.index");
    }

    public function create()
    {
        return view("letter-requests.create");
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            "letter_type" => "required|in:domisili,usaha,keterangan,pengantar,lainnya",
            "applicant_name" => "required|string|max:255",
            "applicant_nik" => "required|string|max:16",
            "applicant_phone" => "required|string|max:15",
            "applicant_address" => "required|string",
            "purpose" => "required|string",
            "additional_data" => "nullable|string"
        ]);

        $validated["request_number"] = "REQ-" . date("Ymd") . "-" . Str::random(6);
        $validated['additional_data'] = $request->input('additional_data') ? json_decode($request->input('additional_data'), true) : null;

        $letterRequest = LetterRequest::create($validated);


        return redirect()->route("letter-requests.show", $letterRequest->request_number)
            ->with("success", "Pengajuan surat berhasil dikirim! Nomor tracking Anda: " . $letterRequest->request_number);
    }

    public function show($requestNumber)
    {
        $letterRequest = LetterRequest::where("request_number", $requestNumber)->firstOrFail();
        return view("letter-requests.show", compact("letterRequest"));
    }

    public function track()
    {
        return view("letter-requests.track");
    }

    public function checkStatus(Request $request)
    {
        $request->validate([
            "request_number" => "required|string",
            "applicant_nik" => "required|string"
        ]);

        $letterRequest = LetterRequest::where("request_number", $request->request_number)
            ->where("applicant_nik", $request->applicant_nik)
            ->first();

        if (!$letterRequest) {
            return back()->with("error", "Data tidak ditemukan!");
        }

        return redirect()->route('letter-requests.show', $letterRequest->request_number);
    }
}
