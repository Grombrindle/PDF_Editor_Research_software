<?php

namespace App\Http\Controllers;

use App\Models\Extraction;
use App\Models\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ExtractionController extends Controller
{
    // ✅ Get all extractions for a PDF
    public function index(Pdf $pdf)
    {
        try {
            $extractions = $pdf->extractions()
                ->with(['user:id,name', 'variable:id,name', 'annotation'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($extractions);
        } catch (\Exception $e) {
            Log::error('Failed to load extractions', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to load extractions'], 500);
        }
    }

    // ✅ Create extraction for a PDF
    public function store(Request $request, Pdf $pdf)
    {
        try {
            $userId = Auth::id() ?? 1;

            $validated = $request->validate([
                'variable_id' => 'required|exists:variables,id',
                'annotation_id' => 'nullable|exists:annotations,id',
                'extracted_value' => 'required|string|max:5000',
                'is_consensus' => 'boolean',
            ]);

            $extraction = $pdf->extractions()->create([
                'user_id' => $userId,
                'variable_id' => $validated['variable_id'],
                'annotation_id' => $validated['annotation_id'],
                'extracted_value' => $validated['extracted_value'],
                'is_consensus' => $validated['is_consensus'] ?? false,
            ]);

            return response()->json($extraction->load('user', 'variable', 'annotation'), 201);

        } catch (\Exception $e) {
            Log::error('Extraction save failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Save failed'], 500);
        }
    }

    // ✅ Update extraction
    public function update(Request $request, Pdf $pdf, Extraction $extraction)
    {
        try {
            if ($extraction->pdf_id !== $pdf->id) {
                return response()->json(['error' => 'Extraction not found'], 404);
            }

            $validated = $request->validate([
                'extracted_value' => 'required|string|max:5000',
                'is_consensus' => 'boolean',
            ]);

            $extraction->update($validated);

            return response()->json($extraction->load('user', 'variable', 'annotation'));

        } catch (\Exception $e) {
            Log::error('Extraction update error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to update'], 500);
        }
    }

    // ✅ Delete extraction
    public function destroy(Pdf $pdf, Extraction $extraction)
    {
        try {
            if ($extraction->pdf_id !== $pdf->id) {
                return response()->json(['error' => 'Extraction not found'], 404);
            }

            $extraction->delete();

            return response()->json(null, 204);

        } catch (\Exception $e) {
            Log::error('Extraction delete error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to delete'], 500);
        }
    }
}