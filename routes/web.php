<?php

use App\Models\News;
use App\Models\Project;
use App\Models\Setting;
use App\Models\SuccessStory;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProjectController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// MERGED Homepage Route
Route::get('/', function () {
    // 1. Live Stats for the Impact Section
    $stats = [
        'inquiries' => Inquiry::count(),
        'projects'  => 12,    // Hardcoded for now
        'impact'    => 1500,  // Hardcoded for now
    ];

    return view('welcome', [
        'stats' => $stats,
        
        // 2. Projects & News (Filtered for active/published status)
        'projects' => Project::where('is_active', true)->latest()->take(3)->get(),
        'news'     => News::where('is_published', true)->latest()->take(3)->get(),
        
        // 3. Success Story (Featured logic)
        'featuredStory' => SuccessStory::where('is_featured', true)->latest()->first() 
                            ?? SuccessStory::latest()->first(),

        // 4. Filament Site Settings
        'site_settings' => Setting::pluck('value', 'key')->all(),
        
        // 5. Donation Section Data
        'donationImages' => [
            asset('images/donation-01.jpg'),
            asset('images/donation-02.jpg'),
            asset('images/donation-03.jpg'),
        ],
        
        // 6. Exchange Rate
        'exchangeRate' => 129.50, 
    ]);
});

// Single News Page
Route::get('/news/{news:slug}', function (News $news) {
    return view('news-show', compact('news'));
})->name('news.show');

// Admin Redirects
Route::get('/dashboard', fn() => redirect('/admin'))->name('dashboard');
Route::get('/profile', fn() => redirect('/admin'))->name('profile');

// Static Pages
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/impact', fn() => view('impact'))->name('impact');
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::get('/volunteer', fn() => view('volunteer'))->name('volunteer');
Route::get('/partners', fn() => view('partner'))->name('partner');

Route::get('/projects', function () {
    return view('projects', [
        'projects' => Project::where('is_active', true)->latest()->get()
    ]);
})->name('projects.index');

// Form Submissions
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');
Route::post('/inquiry/send', [InquiryController::class, 'store'])->name('inquiry.send');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/donate', function () {
    return view('donate');
})->name('donate');

require __DIR__.'/auth.php';