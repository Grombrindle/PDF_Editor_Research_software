<?php

namespace App\Http\Controllers;

use App\Models\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PdfController extends Controller
{
    // ✅ Serve PDF file
    public function serve(Pdf $pdf)
    {
        $filePath = $this->getPdfPath($pdf);

        if (!$filePath || !file_exists($filePath)) {
            abort(404, 'PDF not found');
        }

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $pdf->original_name . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    // ✅ PDF Editor View (NEW)
    // app/Http/Controllers/PdfController.php
    public function editor(Pdf $pdf)
    {
        $filePath = $this->getPdfPath($pdf);

        if (!$filePath || !file_exists($filePath)) {
            return redirect()->back()->with('error', 'PDF file not found');
        }

        // ✅ MUST pass 'pdf' not 'study'
        return view('pdfs.editor', compact('pdf')); // ← Critical!
    }

    // ✅ Helper: Get PDF file path
    private function getPdfPath(Pdf $pdf): ?string
    {
        if (empty($pdf->filename)) {
            return null;
        }

        if (Storage::disk('public')->exists($pdf->filename)) {
            return Storage::disk('public')->path($pdf->filename);
        }

        return null;
    }
}