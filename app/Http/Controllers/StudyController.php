<?php

namespace App\Http\Controllers;

use App\Models\Study;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class StudyController extends Controller
{
    public function pdfEditor(Study $study)
    {
        $filePath = $this->getSecurePdfPath($study);

        if (!$study->pdf || !$filePath) {
            return redirect()->back()->with('error', 'PDF file not found');
        }

        return view('studies.pdf-editor', compact('study'));
    }

    public function servePdf(Study $study, Request $request)
    {
        $filePath = $this->getSecurePdfPath($study);

        if (!$filePath || !file_exists($filePath)) {
            abort(404, 'PDF not found');
        }

        // ✅ Add cache-control headers to prevent caching
        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    private function getSecurePdfPath(Study $study)
    {
        if (empty($study->pdf)) {
            return null;
        }

        if (Storage::disk('public')->exists($study->pdf)) {
            return Storage::disk('public')->path($study->pdf);
        }

        $directPath = storage_path('app/public/' . $study->pdf);
        if (file_exists($directPath)) {
            return $directPath;
        }

        return null;
    }
}