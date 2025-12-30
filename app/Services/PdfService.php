<?php

namespace App\Services;

use App\Models\LetterRequest;
use App\Models\VillageProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PdfService
{
    /**
     * Generate and save PDF letter for a letter request
     */
    public function generateLetterPdf(LetterRequest $letterRequest)
    {
        try {
            $villageProfile = VillageProfile::first();

            $data = [
                'letterRequest' => $letterRequest,
                'villageProfile' => $villageProfile,
                'generatedAt' => now()->format('d F Y')
            ];

            // Check if template exists
            $templateName = 'pdf.letter-' . $letterRequest->letter_type;
            if (!view()->exists($templateName)) {
                throw new \Exception("Template PDF untuk jenis surat '{$letterRequest->letter_type}' tidak ditemukan.");
            }

            // Generate PDF
            $pdf = Pdf::loadView($templateName, $data)
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'dpi' => 150,
                    'defaultFont' => 'sans-serif',
                    'isHtml5ParserEnabled' => true,
                    'isPhpEnabled' => true
                ]);

            $filename = 'surat-' . $letterRequest->letter_type . '-' . $letterRequest->request_number . '.pdf';
            $path = 'letters/' . $filename;

            // Ensure directory exists
            $directory = storage_path('app/public/letters');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Save PDF to storage
            Storage::disk('public')->put($path, $pdf->output());

            // Update letter request with file path and processing info
            $letterRequest->update([
                'generated_file' => $path,
                'processed_at' => now(),
                'processed_by' => auth()->id(),
                'status' => 'ready'
            ]);

            Log::info("PDF generated successfully for letter request ID: {$letterRequest->id}");

            return $path;
        } catch (\Exception $e) {
            Log::error("PDF generation failed for letter request ID: {$letterRequest->id}. Error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate PDF template without saving (for preview)
     */
    public function generateLetterTemplate($type, $data)
    {
        try {
            $villageProfile = VillageProfile::first();

            $templateData = array_merge($data, [
                'villageProfile' => $villageProfile,
                'generatedAt' => now()->format('d F Y')
            ]);

            $templateName = 'pdf.letter-' . $type;
            if (!view()->exists($templateName)) {
                throw new \Exception("Template PDF untuk jenis surat '{$type}' tidak ditemukan.");
            }

            return Pdf::loadView($templateName, $templateData)
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'dpi' => 150,
                    'defaultFont' => 'sans-serif',
                    'isHtml5ParserEnabled' => true,
                    'isPhpEnabled' => true
                ]);
        } catch (\Exception $e) {
            Log::error("PDF template generation failed for type: {$type}. Error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate PDF for specific letter type with custom data
     */
    public function generateDomisiliLetter(LetterRequest $letterRequest)
    {
        return $this->generateLetterPdf($letterRequest);
    }

    /**
     * Generate PDF for business letter
     */
    public function generateUsahaLetter(LetterRequest $letterRequest)
    {
        return $this->generateLetterPdf($letterRequest);
    }

    /**
     * Generate PDF for general certificate letter
     */
    public function generateKeteranganLetter(LetterRequest $letterRequest)
    {
        return $this->generateLetterPdf($letterRequest);
    }

    /**
     * Generate PDF for introduction letter
     */
    public function generatePengantarLetter(LetterRequest $letterRequest)
    {
        return $this->generateLetterPdf($letterRequest);
    }

    /**
     * Get list of supported letter types
     */
    public function getSupportedLetterTypes()
    {
        return [
            'domisili' => 'Surat Keterangan Domisili',
            'usaha' => 'Surat Keterangan Usaha',
            'keterangan' => 'Surat Keterangan Umum',
            'pengantar' => 'Surat Pengantar',
            'lainnya' => 'Surat Lainnya'
        ];
    }

    /**
     * Check if letter type is supported
     */
    public function isLetterTypeSupported($type)
    {
        return array_key_exists($type, $this->getSupportedLetterTypes());
    }
}
