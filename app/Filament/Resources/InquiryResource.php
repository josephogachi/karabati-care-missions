<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages;
use App\Filament\Resources\InquiryResource\RelationManagers;
use App\Models\Inquiry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('subject')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Partnership Inquiry' => 'success',
                    'Volunteer Application' => 'info',
                    default => 'gray',
                })
                ->searchable(),
            Tables\Columns\TextColumn::make('contact_person')
                ->label('Name')
                ->fontFamily('mono')
                ->searchable(),
            Tables\Columns\TextColumn::make('company')
                ->label('Organization')
                ->placeholder('Individual'),
            Tables\Columns\TextColumn::make('email')
                ->copyable()
                ->icon('heroicon-m-envelope'),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Received')
                ->dateTime()
                ->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('subject')
                ->options([
                    'Partnership Inquiry' => 'Partners',
                    'Volunteer Application' => 'Volunteers',
                ]),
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
            'index' => Pages\ListInquiries::route('/'),
            'create' => Pages\CreateInquiry::route('/create'),
            'edit' => Pages\EditInquiry::route('/{record}/edit'),
        ];
    }
}
