<?php

namespace App\Filament\Resources\StudyResource\RelationManagers;

use App\Models\Pdf;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\Column;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;

class PdfsRelationManager extends RelationManager
{
    protected static string $relationship = 'pdfs';
    protected static ?string $title = 'PDF Documents';
    protected static ?string $icon = 'heroicon-o-document-duplicate';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('PDF Title')
                    ->required()
                    ->columnSpan(2)
                    ->maxLength(255)
                    ->default(fn($get) => $get('original_name') ? pathinfo($get('original_name'), PATHINFO_FILENAME) : null)
                    ->helperText('e.g., "Main Paper", "Supplementary Materials"'),
                Forms\Components\Hidden::make('original_name')
                    ->label('Original Name')
                    ->default("name"),
                Forms\Components\TextInput::make('version')
                    ->label('Version')
                    ->required()
                    ->default('1.0')
                    ->maxLength(50)
                    ->helperText('Track document revisions (e.g., 1.0, 1.1, 2.0)'),

                Forms\Components\FileUpload::make('filename')
                    ->label('PDF File')
                    ->directory(fn($livewire) => 'studies/pdfs/' . $livewire->ownerRecord->id)
                    ->acceptedFileTypes(['application/pdf'])
                    ->preserveFilenames()
                    ->downloadable()
                    ->openable()
                    ->columnSpanFull()
                    ->required(fn($operation) => $operation === 'create')
                    ->afterStateUpdated(function (callable $set, $state, $operation) {
                        if ($state && $operation === 'create') {
                            $set('original_name', $state->getClientOriginalName());
                        }
                    })
                    ->helperText('Max 20MB. PDF files only.'),



                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->maxLength(1000)
                    ->columnSpanFull()
                    ->rows(3)

                    ->helperText('Optional notes about this PDF'),
            ])->columns(3);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->icon('heroicon-o-document-text')
                    ->iconColor('primary'),

                Tables\Columns\TextColumn::make('version')
                    ->label('Version')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                // Tables\Columns\TextColumn::make('original_name')
                //     ->label('File Name')
                //     ->size('sm')
                //     ->limit(30)
                //     ->tooltip(fn(Pdf $record) => $record->original_name),

                Tables\Columns\TextColumn::make('file_size')
                    ->label('Size')
                    ->getStateUsing(fn(Pdf $record) => $record->file_size)
                    ->size('sm')
                    ->badge()
                    ->color(fn($state) => $state ? 'success' : 'danger'),

                // Tables\Columns\TextColumn::make('annotations_count')
                //     ->label('Annotations')
                //     ->counts('annotations')
                //     ->badge()
                //     ->color(fn(int $count): string => $count > 0 ? 'success' : 'gray')
                // ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->dateTime('M j, Y')
                    ->size('sm')
                    ->color('gray'),
            ])
            ->filters([
                // Tables\Filters\SelectFilter::make('version')
                //     ->options(fn(Builder $query) => $query->select('version')->distinct()->pluck('version', 'version')->toArray()),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Upload PDF')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->modalHeading('Upload New PDF')
                    ->modalWidth('lg'),
            ])
            ->actions([
                Tables\Actions\Action::make('openEditor')
                    ->label('Open Editor')
                    ->icon('heroicon-o-pencil-square')
                    ->color('success')
                    ->tooltip('Annotate & Extract Data')
                    ->url(fn(Pdf $record) => route('pdfs.editor', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('viewPdf')
                    ->label('View PDF')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->tooltip('View in browser')
                    ->url(fn(Pdf $record) => route('pdfs.serve', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\EditAction::make()
                    ->modalWidth('lg'),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete PDF?')
                    ->modalDescription('This will permanently delete the PDF file and all associated annotations.')
                    ->modalIcon('heroicon-o-exclamation-triangle'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation(),
                ]),
            ])
            ->emptyStateHeading('No PDFs uploaded')
            ->emptyStateDescription('Upload PDF documents to this study to begin annotating and extracting data.')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()
                    ->label('Upload First PDF')
                    ->icon('heroicon-o-plus'),
            ]);
    }
}