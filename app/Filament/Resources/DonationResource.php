<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonationResource\Pages;
use App\Models\Donation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;
    
    // Changed the icon to match a money/donation vibe, but you can keep the heart if you prefer
    protected static ?string $navigationIcon = 'heroicon-o-banknotes'; 

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name') // Assumes your User model has a 'name' column
                ->required()
                ->searchable(),
                
            Forms\Components\Select::make('project_id')
                ->relationship('project', 'title') // Change 'title' to 'name' if your Project uses name instead
                ->required()
                ->searchable(),

            Forms\Components\TextInput::make('amount')
                ->required()
                ->numeric(),

            Forms\Components\TextInput::make('currency')
                ->default('USD')
                ->required(),

            Forms\Components\TextInput::make('payment_method')
                ->required(),

            Forms\Components\TextInput::make('transaction_reference'),

            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pending',
                    'successful' => 'Successful',
                    'failed' => 'Failed',
                ])
                ->required(),

            Forms\Components\Toggle::make('is_recurring')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.name')
                ->label('Donor')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('project.title') // Change to project.name if needed
                ->label('Project')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('amount')
                ->numeric()
                ->sortable(),

            Tables\Columns\TextColumn::make('currency')
                ->searchable(),

            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'successful' => 'success',
                    'pending' => 'warning',
                    'failed' => 'danger',
                    default => 'gray',
                }),

            Tables\Columns\IconColumn::make('is_recurring')
                ->boolean(),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([])
        ->actions([
            Tables\Actions\EditAction::make(),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonations::route('/'),
            'create' => Pages\CreateDonation::route('/create'),
            'edit' => Pages\EditDonation::route('/{record}/edit'),
        ];
    }
}