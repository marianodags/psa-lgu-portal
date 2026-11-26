<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectRequirementResource\Pages;
use App\Models\Project;
use App\Models\ProjectRequirement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class ProjectRequirementResource extends Resource
{
    protected static ?string $model = ProjectRequirement::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string|UnitEnum|null $navigationGroup = 'Project Management';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Requirement Information')
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Project')
                            ->relationship('project', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->default(request('project_id')),
                        Forms\Components\TextInput::make('code')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true)
                            ->uppercase()
                            ->placeholder('e.g., PPA_BUSINESS_MASTERLIST'),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->rows(3),
                        Forms\Components\Textarea::make('submission_instructions')
                            ->rows(3),
                        Forms\Components\KeyValue::make('required_documents')
                            ->label('Required Documents')
                            ->keyLabel('Document Name')
                            ->valueLabel('Description')
                            ->addActionLabel('Add Document')
                            ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('project.code')
                    ->label('Project')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('reference_years_count')
                    ->counts('referenceYears')
                    ->label('Ref. Years')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->relationship('project', 'name')
                    ->label('Project')
                    ->searchable()
                    ->preload(),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\Action::make('view_years')
                    ->label('Reference Years')
                    ->icon('heroicon-o-calendar-days')
                    ->url(fn (ProjectRequirement $record) => \App\Filament\Resources\ReferenceYearResource::getUrl('index', ['requirement_id' => $record->id])),
                Tables\Actions\Action::make('monitor')
                    ->label('Monitor')
                    ->icon('heroicon-o-chart-bar')
                    ->url(fn (ProjectRequirement $record) => \App\Filament\Resources\SubmissionResource::getUrl('index', ['requirement_id' => $record->id])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort(['project.sort_order' => 'asc', 'sort_order' => 'asc']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjectRequirements::route('/'),
            'create' => Pages\CreateProjectRequirement::route('/create'),
            'edit' => Pages\EditProjectRequirement::route('/{record}/edit'),
        ];
    }
}