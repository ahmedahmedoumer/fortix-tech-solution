<?php

use App\Http\Controllers\CareerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LiveSessionRegistrationController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TrainingRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', function () {
    $urls = [route('home'), route('news.index'), route('careers.index')];
    $body = collect($urls)->map(fn (string $url) => '<url><loc>'.e($url).'</loc></url>')->implode('');

    return response(
        '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$body.'</urlset>',
        200,
        ['Content-Type' => 'application/xml']
    );
})->name('sitemap');
Route::post('/live-session/register', [LiveSessionRegistrationController::class, 'store'])
    ->middleware('throttle:live-session')
    ->name('live-session.register');
Route::get('/live-session/calendar.ics', [LiveSessionRegistrationController::class, 'ics'])->name('live-session.ics');
Route::get('/live-session/registrations/export.{format}', [LiveSessionRegistrationController::class, 'export'])
    ->whereIn('format', ['csv', 'xlsx'])
    ->name('live-session.export');
Route::post('/training/register', [TrainingRegistrationController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('training.register');
Route::get('/training/sessions/{session}.ics', [TrainingRegistrationController::class, 'ics'])->name('training.ics');
Route::get('/training/registrations/export.csv', [TrainingRegistrationController::class, 'exportCsv'])->name('training.export');
Route::get('/training/registrations/telegram.txt', [TrainingRegistrationController::class, 'exportTelegram'])->name('training.telegram-export');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
