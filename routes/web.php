<?php

use App\Http\Controllers\ResumeController;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('resume');
});

Route::get('/resume/pdf', [ResumeController::class, 'exportPDF'])->name('resume.pdf');
