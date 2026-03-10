<?php

namespace App\Filament\Resources\StudyResource\Pages;

use App\Filament\Resources\StudyResource;
use App\Models\Annotation;
use App\Models\Extraction;
use App\Models\Variable;
use Filament\Resources\Pages\Page;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Illuminate\Support\Facades\Auth;

class AnnotateStudy extends Page
{
    use InteractsWithRecord;

    protected static string $resource = StudyResource::class;

    // We use a custom view
    protected static string $view = 'filament.resources.study-resource.pages.annotate-study';

    public $variables = [];

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);

        // Load variables associated with the Study's Project
        $this->variables = Variable::where('project_id', $this->record->project_id)
            ->get()
            ->map(fn($v) => ['id' => $v->id, 'name' => $v->name])
            ->toArray();
    }

    // Called from JS when text is selected and saved
    public function saveAnnotation($pageNumber, $rects, $text, $variableId = null)
    {
        // 1. Create the Annotation
        $annotation = Annotation::create([
            'user_id' => Auth::id(),
            'study_id' => $this->record->id,
            'page_number' => $pageNumber,
            'coordinates' => $rects, // Array of coordinates from JS
            'selected_text' => $text,
            'type' => $variableId ? 'extraction' : 'highlight',
            'color' => $variableId ? '#ef4444' : '#facc15', // Red for var, Yellow for highlight
        ]);

        // 2. If a Variable was selected, create the Extraction
        if ($variableId) {
            Extraction::create([
                'user_id' => Auth::id(),
                'study_id' => $this->record->id,
                'variable_id' => $variableId,
                'annotation_id' => $annotation->id,
                'extracted_value' => $text,
                'is_consensus' => false,
            ]);
        }

        // Refresh the UI
        $this->dispatch('annotation-saved');
    }

    public function deleteAnnotation($id)
    {
        $annotation = Annotation::find($id);
        if ($annotation) {
            // Cascade delete extraction if exists (handled by DB usually, but manual here just in case)
            Extraction::where('annotation_id', $id)->delete();
            $annotation->delete();
        }

        $this->dispatch('annotation-deleted');
    }

    // Helper to pass existing annotations to JS
    public function getExistingAnnotationsProperty()
    {
        return $this->record->annotations()
            ->with(['variable'])
            ->get()
            ->map(function ($ann) {
                return [
                    'id' => $ann->id,
                    'page' => $ann->page_number,
                    'rects' => $ann->coordinates, // Must be an array
                    'color' => $ann->color,
                    'text' => $ann->selected_text,
                    'variable_name' => $ann->variable?->name ?? null
                ];
            });
    }
}