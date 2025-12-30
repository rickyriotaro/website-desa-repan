<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LetterRequest;
use Illuminate\Http\Request;
use App\Services\PdfService;

class LetterRequestController extends Controller
{
    protected $pdfService;

    public function __construct(PdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = LetterRequest::query();

        if ($request->has("search")) {
            $query->where("applicant_name", "like", "%" . $request->search . "%")
                ->orWhere("applicant_nik", "like", "%" . $request->search . "%")
                ->orWhere("request_number", "like", "%" . $request->search . "%");
        }

        if ($request->has("status") && $request->status != "") {
            $query->where("status", $request->status);
        }

        $letterRequests = $query->orderBy("created_at", "desc")->paginate(10);

        return view("admin.letter-requests.index", compact("letterRequests"));
    }

    /**
     * Display the specified resource.
     */
    public function show(LetterRequest $letterRequest)
    {
        return view("admin.letter-requests.show", compact("letterRequest"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LetterRequest $letterRequest)
    {
        $request->validate([
            "status" => "required|in:pending,processing,ready,completed,rejected",
            "admin_notes" => "nullable|string",
        ]);

        $letterRequest->status = $request->status;
        $letterRequest->admin_notes = $request->admin_notes;

        // Set processed_at when status changes to completed
        if ($request->status == "completed" && !$letterRequest->processed_at) {
            $letterRequest->processed_at = now();
            $letterRequest->processed_by = auth()->id();
        } elseif ($request->status != "completed") {
            // Don't reset processed_at if it already exists
        }

        $letterRequest->save();

        return redirect()->route("admin.letter-requests.show", $letterRequest->id)->with("success", "Status permohonan surat berhasil diperbarui!");
    }

    /**
     * Update the status of the specified letter request.
     */
    public function updateStatus(Request $request, LetterRequest $letterRequest)
    {
        return $this->update($request, $letterRequest);
    }

    /**
     * Generate PDF for the specified letter request.
     */
    public function generatePdf(LetterRequest $letterRequest)
    {
        try {
            // Generate PDF using the service
            $filePath = $this->pdfService->generateLetterPdf($letterRequest);

            // Return the PDF as download
            $fullPath = storage_path('app/public/' . $filePath);

            if (!file_exists($fullPath)) {
                return back()->with("error", "File PDF tidak ditemukan.");
            }

            $filename = 'surat-' . $letterRequest->letter_type . '-' . $letterRequest->request_number . '.pdf';

            return response()->download($fullPath, $filename, [
                'Content-Type' => 'application/pdf',
            ]);
        } catch (\Exception $e) {
            \Log::error('PDF Generation Error: ' . $e->getMessage());
            return back()->with("error", "Gagal membuat PDF: " . $e->getMessage());
        }
    }

    /**
     * Generate and preview PDF without saving
     */
    public function previewPdf(LetterRequest $letterRequest)
    {
        try {
            $pdf = $this->pdfService->generateLetterTemplate($letterRequest->letter_type, [
                'letterRequest' => $letterRequest
            ]);

            return $pdf->stream('preview-surat-' . $letterRequest->letter_type . '-' . $letterRequest->request_number . '.pdf');
        } catch (\Exception $e) {
            \Log::error('PDF Preview Error: ' . $e->getMessage());
            return back()->with("error", "Gagal membuat preview PDF: " . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LetterRequest $letterRequest)
    {
        // Delete associated PDF file if exists
        if ($letterRequest->generated_file) {
            $filePath = storage_path('app/public/' . $letterRequest->generated_file);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $letterRequest->delete();
        return redirect()->route("admin.letter-requests.index")->with("success", "Permohonan surat berhasil dihapus!");
    }
}
