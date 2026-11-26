<?php

namespace App\Filament\Resources\ProvinceResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LgusRelationManager extends RelationManager
{
    protected static string $relationship = 'lgus';

    protected static ?string $title = 'LGUs';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->uppercase(),
                Forms\Components\Select::make('type')
                    ->options([
                        'Municipality' => 'Municipality',
                        'City' => 'City',
                        'Province' => 'Province',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('submission_url')
                    ->label('Submission URL')
                    ->url()
                    ->placeholder('https://drive.google.com/... or https://forms.gle/...'),
                Forms\Components\Textarea::make('submission_instructions')
                    ->rows(3),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->weight('medium'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->colors([
                        'primary' => 'City',
                        'success' => 'Municipality',
                        'warning' => 'Province',
                    ]),
                Tables\Columns\TextColumn::make('submission_url')
                    ->label('Submission Link')
                    ->limit(30)
                    ->icon('heroicon-o-link')
                    ->color('primary')
                    ->placeholder('Not set'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'Municipality' => 'Municipality',
                        'City' => 'City',
                        'Province' => 'Province',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}