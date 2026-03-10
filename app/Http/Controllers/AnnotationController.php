<?php

namespace App\Http\Controllers;

use App\Models\Annotation;
use App\Models\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AnnotationController extends Controller
{
    // ✅ Get all annotations for a PDF
    public function index(Pdf $pdf)
    {
        try {
            $annotations = $pdf->annotations()
                ->with(['user:id,name', 'variable:id,name'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json($annotations);
        } catch (\Exception $e) {
            Log::error('Failed to load annotations', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to load annotations'], 500);
        }
    }

    // ✅ Create annotation for a PDF
    public function store(Request $request, Pdf $pdf)
    {
        try {
            $userId = Auth::id() ?? 1; // For testing

            $validated = $request->validate([
                'page_number' => 'required|integer|min:1',
                'type' => 'required|in:highlight,comment,underline,squiggly',
                'coordinates' => 'nullable|array',
                'selected_text' => 'nullable|string|max:5000',
                'comment' => 'nullable|string|max:2000',
                'color' => 'nullable|string',
                'variable_id' => 'nullable|exists:variables,id',
            ]);

            $annotation = $pdf->annotations()->create([
                'user_id' => $userId,
                'page_number' => $validated['page_number'],
                'type' => $validated['type'],
                'color' => $request->input('color', '#FFFF00'),
                'selected_text' => $request->input('selected_text'),
                'comment' => $request->input('comment'),
                'coordinates' => $request->input('coordinates'),
                'variable_id' => $request->input('variable_id'),
            ]);

            Log::info('Annotation created', [
                'id' => $annotation->id,
                'pdf_id' => $pdf->id,
                'coordinates' => $annotation->coordinates
            ]);

            return response()->json($annotation->load('user', 'variable'), 201);

        } catch (\Exception $e) {
            Log::error('Annotation save failed', [
                'message' => $e->getMessage(),
                'request' => $request->all()
            ]);
            return response()->json(['error' => 'Save failed'], 500);
        }
    }

    // ✅ Update annotation
    public function update(Request $request, Pdf $pdf, Annotation $annotation)
    {
        try {
            if ($annotation->pdf_id !== $pdf->id) {
                return response()->json(['error' => 'Annotation not found'], 404);
            }

            $validated = $request->validate([
                'coordinates' => 'nullable|array',
                'selected_text' => 'nullable|string|max:5000',
                'comment' => 'nullable|string|max:2000',
                'color' => 'nullable|string',
                'variable_id' => 'nullable|exists:variables,id',
            ]);

            $annotation->update($validated);

            return response()->json($annotation->load('user', 'variable'));

        } catch (\Exception $e) {
            Log::error('Annotation update error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to update'], 500);
        }
    }

    // ✅ Delete annotation
    public function destroy(Pdf $pdf, Annotation $annotation)
    {
        try {
            if ($annotation->pdf_id !== $pdf->id) {
                return response()->json(['error' => 'Annotation not found'], 404);
            }

            $annotation->delete();

            return response()->json(null, 204);

        } catch (\Exception $e) {
            Log::error('Annotation delete error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to delete'], 500);
        }
    }
}