<?php

use App\Models\News;
use App\Models\Project;
use App\Models\Setting;
use App\Models\SuccessStory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InquiryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage Route
Route::get('/', function () {
    return view('welcome', [
        // 1. Projects & News (Filtered for active/published status)
        'projects' => Project::where('is_active', true)->latest()->take(3)->get(),
        'news'     => News::where('is_published', true)->latest()->take(3)->get(),
        
        // 2. Success Story (Featured logic)
        'featuredStory' => SuccessStory::where('is_featured', true)->latest()->first() 
                           ?? SuccessStory::latest()->first(),

        // 3. Filament Site Settings (Hero slides & generic settings)
        'site_settings' => Setting::pluck('value', 'key')->all(),
        
        // 4. Donation Section Data
        'donationImages' => [
            asset('images/donation-01.jpg'),
            asset('images/donation-02.jpg'),
            asset('images/donation-03.jpg'),
        ],
        
        // 5. Exchange Rate for Calculator (KES per 1 USD)
        'exchangeRate' => 129.50, 
    ]);
});

// Single News Page (using Route Model Binding via Slug)
Route::get('/news/{news:slug}', function (News $news) {
    return view('news-show', compact('news'));
})->name('news.show');

// Redirect standard auth routes to the Filament Admin panel
Route::get('/dashboard', function () {
    return redirect('/admin');
})->name('dashboard');

Route::get('/profile', function () {
    return redirect('/admin');
})->name('profile');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/projects', function () {
    return view('projects', [
        'projects' => Project::where('is_active', true)->latest()->get()
    ]);
})->name('projects.index');

Route::get('/impact', function () {
    return view('impact');
})->name('impact');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

Route::get('/volunteer', function () { return view('volunteer'); })->name('volunteer');
Route::get('/partners', function () { return view('partner'); })->name('partner');

// We can reuse your ContactController logic for these forms
Route::post('/inquiry/send', [ContactController::class, 'send'])->name('inquiry.send');

Route::post('/inquiry/send', [InquiryController::class, 'store'])->name('inquiry.send');

require __DIR__.'/auth.php';