<?php

use App\Models\Project;
use App\Models\News; // We will create this model next
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        // Fetch real projects from DB
        'projects' => Project::where('is_active', true)->latest()->take(3)->get(),
        
        // Fetch real news from DB
        'news' => News::latest()->take(3)->get(),
        
        // Hero data can stay as an array for now or be moved to a 'Settings' table later
        'hero' => [
            'media_type' => 'video', 
            'media_path' => 'https://www.w3schools.com/html/mov_bbb.mp4', 
            'heading'    => 'Hope & Healing', 
            'subheading' => 'Direct intervention for vulnerable communities.',
            'btn_1_text' => 'Donate Now',
            'btn_1_url'  => '#donate',
            'btn_2_text' => 'Our Projects',
            'btn_2_url'  => '#projects',
        ],
        'exchangeRate' => 135,
    ]);
});
require __DIR__.'/auth.php';
