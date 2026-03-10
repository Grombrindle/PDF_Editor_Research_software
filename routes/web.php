<?php

use App\Http\Controllers\PdfController;
use App\Http\Controllers\AnnotationController;
use App\Http\Controllers\ExtractionController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth'])->group(function () {


    Route::prefix('pdfs')->name('pdfs.')->group(function () {
        Route::get('/{pdf}/serve', [PdfController::class, 'serve'])->name('serve');
        Route::get('/{pdf}/editor', [PdfController::class, 'editor'])->name('editor');
    });


    Route::prefix('api/pdfs/{pdf}')->name('pdfs.')->group(function () {
        Route::get('/annotations', [AnnotationController::class, 'index'])->name('annotations.index');
        Route::post('/annotations', [AnnotationController::class, 'store'])->name('annotations.store');
        Route::put('/annotations/{annotation}', [AnnotationController::class, 'update'])->name('annotations.update');
        Route::delete('/annotations/{annotation}', [AnnotationController::class, 'destroy'])->name('annotations.destroy');
    });


    Route::prefix('api/pdfs/{pdf}')->name('pdfs.')->group(function () {
        Route::get('/extractions', [ExtractionController::class, 'index'])->name('extractions.index');
        Route::post('/extractions', [ExtractionController::class, 'store'])->name('extractions.store');
        Route::put('/extractions/{extraction}', [ExtractionController::class, 'update'])->name('extractions.update');
        Route::delete('/extractions/{extraction}', [ExtractionController::class, 'destroy'])->name('extractions.destroy');
    });
});