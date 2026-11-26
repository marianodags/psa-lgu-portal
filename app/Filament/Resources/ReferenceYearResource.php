<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferenceYearResource\Pages;
use App\Models\ProjectRequirement;
use App\Models\ReferenceYear;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class ReferenceYearResource extends Resource
{
    protected static ?string $model = ReferenceYear::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static string|UnitEnum|null $navigationGroup = 'Project Management';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Reference Year Information')
                    ->schema([
                        Forms\Components\Select::make('project_requirement_id')
                            ->label('Requirement')
                            ->relationship('requirement', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->default(request('requirement_id'))
                            ->getOptionLabelFromRecordUsing(fn (ProjectRequirement $record) => "{$record->project->code} - {$record->name}"),
                        Forms\Components\TextInput::make('year')
                            ->required()
                            ->maxLength(20)
                            ->placeholder('e.g., 2024, 2025, 2026'),
                        Forms\Components\TextInput::make('label')
                            ->maxLength(50)
                            ->placeholder('e.g., 2027 (Partial)'),
                        Forms\Components\DatePicker::make('opening_date')
                            ->displayFormat('Y-m-d'),
                        Forms\Components\DatePicker::make('deadline')
                            ->displayFormat('Y-m-d')
                            ->after('opening_date'),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('requirement.project.code')
                    ->label('Project')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('requirement.name')
                    ->label('Requirement')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                Tables\Columns\TextColumn::make('year')
                    ->label('Year')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->label('Label')
                    ->sortable(),
                Tables\Columns\TextColumn::make('opening_date')
                    ->date()
                    ->sortable()
                    ->label('Opens'),
                Tables\Columns\TextColumn::make('deadline')
                    ->date()
                    ->sortable()
                    ->label('Deadline')
                    ->color(fn (ReferenceYear $record) => $record->isOverdue() ? 'danger' : 'primary'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_requirement_id')
                    ->label('Requirement')
                    ->options(
                        ProjectRequirement::with('project')
                            ->active()
                            ->get()
                            ->mapWithKeys(fn ($req) => [$req->id => "{$req->project->code} - {$req->name}"])
                            ->toArray()
                    )
                    ->searchable()
                    ->preload(),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\Action::make('monitor')
                    ->label('Monitor')
                    ->icon('heroicon-o-chart-bar')
                    ->url(fn (ReferenceYear $record) => \App\Filament\Resources\SubmissionResource::getUrl('index', ['reference_year_id' => $record->id])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort(['requirement.project.sort_order' => 'asc', 'requirement.sort_order' => 'asc', 'sort_order' => 'asc']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReferenceYears::route('/'),
            'create' => Pages\CreateReferenceYear::route('/create'),
            'edit' => Pages\EditReferenceYear::route('/{record}/edit'),
        ];
    }
}