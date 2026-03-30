<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static string $view = 'filament.pages.manage-settings';
    protected static ?string $navigationGroup = 'Administration';

    public ?array $data = [];

    public function mount(): void
{
    $settings = Setting::pluck('value', 'key')->all();

    // Clean Hero Images (Must be a simple indexed array)
    if (isset($settings['hero_images']) && !empty($settings['hero_images'])) {
        $decoded = json_decode($settings['hero_images'], true);
        $settings['hero_images'] = is_array($decoded) ? array_values($decoded) : [];
    } else {
        $settings['hero_images'] = [];
    }

    // Clean Site Logo (Must be a STRING, absolutely NOT an array)
    if (isset($settings['site_logo'])) {
        $logo = $settings['site_logo'];
        if (is_array($logo)) {
            $logo = collect($logo)->flatten()->first();
        }
        // If it's a JSON string like '["path.png"]', strip the brackets and quotes
        if (is_string($logo) && str_starts_with($logo, '[')) {
            $decoded = json_decode($logo, true);
            $logo = is_array($decoded) ? ($decoded[0] ?? null) : $logo;
        }
        $settings['site_logo'] = is_string($logo) ? $logo : null;
    }

    $this->form->fill($settings);
}

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Branding & Contact')
                    ->description('Upload your logo and site identity details.')
                    ->schema([
                        FileUpload::make('site_logo')
                            ->image()
                            ->directory('branding')
                            ->columnSpanFull(),
                        TextInput::make('site_name')
                            ->placeholder('Karabati Care Missions'),
                        TextInput::make('site_email')
                            ->email()
                            ->placeholder('info@karabaticare.org'),
                        TextInput::make('site_phone')
                            ->tel()
                            ->placeholder('+254 700 000 000'),
                    ])->columns(3),

                Section::make('Hero Section Graphics')
                    ->description('Configure the main visuals and sliding images.')
                    ->schema([
                        Select::make('hero_media_type')
                            ->options([
                                'video' => 'Video (Background URL)',
                                'image' => 'Image Slideshow',
                            ])->live(),
                        
                        TextInput::make('hero_media_path')
                            ->label('Hero Video URL')
                            ->placeholder('e.g. https://example.com/video.mp4')
                            ->visible(fn ($get) => $get('hero_media_type') === 'video'),
                        
                        FileUpload::make('hero_images')
                            ->label('Hero Slide Images')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->directory('hero')
                            ->columnSpanFull()
                            ->visible(fn ($get) => $get('hero_media_type') === 'image'),
                            
                        TextInput::make('hero_heading')
                            ->label('Main Title')
                            ->columnSpanFull(),
                        TextInput::make('hero_subheading')
                            ->label('Sub-headline')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Urgent Campaign Settings')
                    ->description('Manage the top-bar countdown timer.')
                    ->schema([
                        DateTimePicker::make('campaign_end_date')
                            ->label('Campaign Countdown End')
                            ->native(false)
                            ->suffixIcon('heroicon-m-calendar-days'),
                    ]),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save All Settings')
                ->color('primary')
                ->submit('save'),
        ];
    }

   public function save(): void
{
    foreach ($this->data as $key => $value) {
        $processedValue = $value;

        if ($key === 'hero_images' && is_array($value)) {
            $processedValue = json_encode(array_values($value));
        } elseif ($key === 'site_logo' && is_array($value)) {
            // Pick only the first string path from the array
            $processedValue = collect($value)->flatten()->first();
        }

        Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $processedValue]
        );
    }

    Notification::make()->title('Settings saved!')->success()->send();
}
}