<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    // Updated to match your AdminPanelProvider navigation group
    protected static ?string $navigationGroup = 'User Management';

    /**
     * Security: Only Developers and Admins can see the User Management menu.
     */
    public static function canViewAny(): bool
    {
        return in_array(auth()->user()->role, ['developer', 'admin']);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Account Security')
                    ->description('Assign roles and credentials to website staff.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\Select::make('role')
                            ->options([
                                // 'developer' role removed so it cannot be assigned to anyone else!
                                'admin'     => 'Administrator (Full Control)',
                                'manager'   => 'Content Manager (Blogs/Projects)',
                            ])
                            ->required()
                            ->native(false)
                            ->default('manager'),

                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->helperText('Only fill this if you want to change the user password.'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'developer' => 'info',    // Blue
                        'admin'     => 'danger',  // Red
                        'manager'   => 'warning', // Orange/Gold
                        default     => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'developer' => 'Developer',
                        'admin'     => 'Admin',
                        'manager'   => 'Content Manager',
                        default     => $state,
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'developer' => 'Developer',
                        'admin'     => 'Admin',
                        'manager'   => 'Content Manager',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
                // Protected Delete Action
                Tables\Actions\DeleteAction::make()
                    ->hidden(function ($record) {
                        // ---> PUT YOUR ACTUAL DEVELOPER EMAIL HERE <---
                        $developerEmail = 'your.email@example.com'; 
                        
                        $isTargetDeveloper = $record->email === $developerEmail;
                        $isCurrentUserDeveloper = auth()->user()->email === $developerEmail;
                        
                        // Hide the button IF the row belongs to the developer AND the logged-in user is NOT the developer
                        return $isTargetDeveloper && !$isCurrentUserDeveloper;
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}