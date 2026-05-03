<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Filament\Navigation\NavigationGroup;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\HtmlString;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Karabati Care Missions')
            ->colors([
                'primary' => Color::Blue,
                'danger'  => Color::Red,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
                'gray'    => Color::Slate,
            ])
            ->font('Inter')
            ->collapsibleNavigationGroups()
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Website Content'),
                NavigationGroup::make()
                    ->label('User Management'),
                NavigationGroup::make()
                    ->label('Settings'),
            ])
            ->renderHook(
                'panels::head.done',
                fn (): string => new HtmlString('
                   <style>
    /* 1. Dashboard Widget "Nuclear" Fix */
    /* This removes the white background/border that Filament wraps around widgets */
    .fi-wi-widget.fi-account-widget, 
    .fi-wi-widget.fi-account-widget > .fi-section,
    .fi-wi-widget.fi-account-widget > .fi-section > .fi-section-content {
        background-color: transparent !important;
        background: none !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }

    /* 2. Sidebar: Deep Midnight Theme */
    .fi-sidebar {
        background-color: #020617 !important; 
        border-right: 1px solid #1e293b;
    }
    
    /* Ensure sidebar text is readable against the dark background */
    .fi-sidebar-item-label, .fi-sidebar-group-label {
        color: #94a3b8 !important;
    }

    .fi-sidebar-item-active {
        background-color: rgba(59, 130, 246, 0.1) !important;
        border-left: 3px solid #3b82f6;
        border-radius: 0 8px 8px 0 !important;
    }
    
    .fi-sidebar-item-active .fi-sidebar-item-label {
        color: #ffffff !important;
    }

    /* 3. Tables: Professional Dark Accents */
    .fi-ta-header-cell {
        background-color: rgba(15, 23, 42, 0.6) !important;
        font-weight: 700 !important;
        color: #94a3b8 !important;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.1em;
        border-bottom: 1px solid #1e293b !important;
    }

    /* 4. Dashboard & Sections: Glassmorphism */
    /* This handles standard sections (Inquiries/Projects) to make them look high-end */
    .dark .fi-section {
        background-color: rgba(15, 23, 42, 0.5) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.05) !important;
    }

    /* 5. UI Elevation: Buttons & Interactive Elements */
    .fi-btn-color-primary, .bg-blue-600 {
        transition: all 0.2s ease-in-out !important;
        box-shadow: 0 0 12px rgba(59, 130, 246, 0.2);
    }
    
    .fi-btn-color-primary:hover, .bg-blue-600:hover {
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.4);
        transform: translateY(-1px);
    }

    /* 6. Typography: Modern Gradients */
    /* We target the banner specifically so it pops regardless of mode */
    .fi-account-widget h2, 
    .fi-account-widget .tracking-tight {
        background: linear-gradient(to right, #ffffff, #cbd5e1) !important;
        -webkit-background-clip: text !important;
        -webkit-text-fill-color: transparent !important;
        display: inline-block;
    }
</style>
                ')
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \App\Filament\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                // Default AccountWidget removed to allow custom dashboard to shine
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}