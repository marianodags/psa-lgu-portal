<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubmissionProgramResource\Pages;
use App\Models\SubmissionProgram;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class SubmissionProgramResource extends Resource
{
    protected static ?string $model = SubmissionProgram::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string|UnitEnum|null $navigationGroup = 'Submission Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Program Details')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., Annual LGU Data Submission 2024'),
                        Forms\Components\Textarea::make('description')
                            ->rows(3)
                            ->placeholder('Description of the submission program...'),
                        Forms\Components\Textarea::make('submission_instructions')
                            ->rows(4)
                            ->placeholder('Step-by-step instructions for LGUs...'),
                        Forms\Components\DatePicker::make('opening_date')
                            ->required()
                            ->displayFormat('Y-m-d'),
                        Forms\Components\DatePicker::make('deadline')
                            ->required()
                            ->displayFormat('Y-m-d')
                            ->after('opening_date'),
                        Forms\Components\KeyValue::make('required_documents')
                            ->label('Required Documents')
                            ->keyLabel('Document Name')
                            ->valueLabel('Description (optional)')
                            ->addActionLabel('Add Document')
                            ->columnSpanFull(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'Draft' => 'Draft',
                                'Active' => 'Active',
                                'Closed' => 'Closed',
                            ])
                            ->required()
                            ->default('Draft')
                            ->native(false),
                        Forms\Components\TextInput::make('year')
                            ->maxLength(20)
                            ->placeholder('e.g., 2024, FY2024'),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->limit(40),
                Tables\Columns\TextColumn::make('year')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'secondary' => 'Draft',
                        'success' => 'Active',
                        'danger' => 'Closed',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('opening_date')
                    ->date()
                    ->sortable()
                    ->label('Opens'),
                Tables\Columns\TextColumn::make('deadline')
                    ->date()
                    ->sortable()
                    ->label('Deadline')
                    ->color(fn (SubmissionProgram $record) => $record->isOverdue() ? 'danger' : 'primary'),
                Tables\Columns\TextColumn::make('submissions_count')
                    ->counts('submissions')
                    ->label('Submissions')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Draft' => 'Draft',
                        'Active' => 'Active',
                        'Closed' => 'Closed',
                    ]),
                Tables\Filters\SelectFilter::make('year')
                    ->options(
                        SubmissionProgram::query()
                            ->distinct()
                            ->pluck('year', 'year')
                            ->filter()
                            ->toArray()
                    ),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\Action::make('view_submissions')
                    ->label('Monitor')
                    ->icon('heroicon-o-chart-bar')
                    ->url(fn (SubmissionProgram $record) => \App\Filament\Resources\LguSubmissionResource::getUrl('index', ['program_id' => $record->id])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('deadline', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubmissionPrograms::route('/'),
            'create' => Pages\CreateSubmissionProgram::route('/create'),
            'edit' => Pages\EditSubmissionProgram::route('/{record}/edit'),
        ];
    }
}