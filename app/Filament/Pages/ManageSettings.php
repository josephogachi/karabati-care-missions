<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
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

        $cleanData = [
            'site_name' => $settings['site_name'] ?? null,
            'site_email' => $settings['site_email'] ?? null,
            'site_phone' => $settings['site_phone'] ?? null,
            'campaign_end_date' => $settings['campaign_end_date'] ?? null,
        ];

        // Safely handle the logo
        $logo = $settings['site_logo'] ?? null;
        if (is_string($logo) && str_starts_with($logo, '[')) {
            $decoded = json_decode($logo, true);
            $cleanData['site_logo'] = is_array($decoded) ? ($decoded[0] ?? null) : $logo;
        } else {
            $cleanData['site_logo'] = is_string($logo) ? $logo : null;
        }

        // Safely handle the new Hero Slides Repeater
        $heroSlides = $settings['hero_slides'] ?? null;
        if (is_string($heroSlides)) {
            $decoded = json_decode($heroSlides, true);
            $cleanData['hero_slides'] = is_array($decoded) ? array_values($decoded) : [];
        } else {
            $cleanData['hero_slides'] = [];
        }

        $this->form->fill($cleanData);
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Branding & Contact')
                    ->schema([
                        FileUpload::make('site_logo')
                            ->image()
                            ->directory('branding')
                            ->columnSpanFull(),
                        TextInput::make('site_name'),
                        TextInput::make('site_email')->email(),
                        TextInput::make('site_phone')->placeholder('+254 700 000 000'),
                    ])->columns(3),

                Section::make('Hero Slider Setup')
                    ->description('Add and configure individual slides. You can mix images and videos.')
                    ->schema([
                        Repeater::make('hero_slides')
                            ->label('Slides')
                            ->schema([
                                Select::make('media_type')
                                    ->options([
                                        'image' => 'Image Upload',
                                        'video' => 'Video (URL)',
                                    ])
                                    ->default('image')
                                    ->live(),
                                FileUpload::make('image_path')
                                    ->label('Slide Image')
                                    ->image()
                                    ->directory('hero')
                                    ->visible(fn ($get) => $get('media_type') === 'image'),
                                TextInput::make('video_url')
                                    ->label('Video URL (e.g., MP4 link)')
                                    ->visible(fn ($get) => $get('media_type') === 'video'),
                                TextInput::make('heading')
                                    ->label('Slide Heading (Optional)')
                                    ->placeholder('Hope & Healing'),
                                TextInput::make('subheading')
                                    ->label('Slide Subheading (Optional)')
                                    ->placeholder('Direct intervention for vulnerable communities.'),
                                Toggle::make('show_buttons')
                                    ->label('Show Donate & Project Buttons')
                                    ->default(true),
                            ])
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['heading'] ?? 'Unnamed Slide')
                            ->columnSpanFull(),
                    ]),

                Section::make('Urgent Campaign')
                    ->schema([
                        DateTimePicker::make('campaign_end_date')->native(false),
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
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            // Encode the repeater array securely
            if ($key === 'hero_slides') {
                $value = is_array($value) ? json_encode(array_values($value)) : json_encode([]);
            } elseif (is_array($value)) {
                $value = collect($value)->flatten()->first();
            }

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Notification::make()->title('Settings saved successfully!')->success()->send();
    }
}