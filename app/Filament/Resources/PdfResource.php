<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PdfResource\Pages\CreatePdf;
use App\Filament\Resources\PdfResource\Pages\EditPdf;
use App\Filament\Resources\PdfResource\Pages\ListPdfs;
use App\Models\Pdf;
use App\Models\Study;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class PdfResource extends Resource
{
    protected static ?string $model = Pdf::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $navigationGroup = 'Study Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('study_id')
                    ->label('Study')
                    ->relationship('study', 'title')
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->default(fn($get) => $get('original_name') ? pathinfo($get('original_name'), PATHINFO_FILENAME) : null),

                Forms\Components\FileUpload::make('filename')
                    ->label('PDF File')
                    ->directory(fn($get) => 'studies/pdfs/' . ($get('study_id') ?? 'temp'))
                    ->acceptedFileTypes(['application/pdf'])
                    ->preserveFilenames()
                    ->downloadable()
                    ->openable()
                    ->required(fn($operation) => $operation === 'create')
                    ->afterStateUpdated(function (callable $set, $state) {
                        if ($state) {
                            $set('original_name', $state->getClientOriginalName());
                        }
                    }),

                Forms\Components\TextInput::make('original_name')
                    ->label('Original name')
                    ->default("name"),

                Forms\Components\TextInput::make('version')
                    ->required()
                    ->default('1.0')
                    ->maxLength(50),

                Forms\Components\Textarea::make('description')
                    ->maxLength(1000)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('study.title')
                    ->label('Study')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                Tables\Columns\TextColumn::make('version')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('original_name')
                    ->label('File')
                    ->size('sm')
                    ->icon('heroicon-o-document-text'),

                // Tables\Columns\TextColumn::make('annotations_count')
                //     ->label('Annotations')
                //     ->counts('annotations')
                //     ->badge()
                //     ->color(fn(int $count): string => $count > 0 ? 'success' : 'gray'),

                Tables\Columns\TextColumn::make('file_size')
                    ->label('Size')
                    ->getStateUsing(fn(Pdf $record) => $record->file_size)
                    ->size('sm'),
            ])
            ->actions([
                Tables\Actions\Action::make('viewPdf')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn(Pdf $record) => route('pdfs.serve', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPdfs::route('/'),
            'create' => CreatePdf::route('/create'),
            'edit' => EditPdf::route('/{record}/edit'),
        ];
    }
}