<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubmissionResource\Pages;
use App\Models\Lgu;
use App\Models\Project;
use App\Models\ProjectRequirement;
use App\Models\ReferenceYear;
use App\Models\Submission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class SubmissionResource extends Resource
{
    protected static ?string $model = Submission::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static string|UnitEnum|null $navigationGroup = 'Project Management';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Submission Details')
                    ->schema([
                        Forms\Components\Select::make('lgu_id')
                            ->label('LGU')
                            ->options(fn () => Lgu::active()
                                ->with('province', 'region')
                                ->get()
                                ->mapWithKeys(fn ($lgu) => [$lgu->id => "{$lgu->name} ({$lgu->province?->name ?? 'No Province'}, {$lgu->region->name})"])
                                ->toArray())
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('project_id')
                            ->label('Project')
                            ->relationship('project', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(fn (Forms\Set $set) => $set('project_requirement_id', null)),
                        Forms\Components\Select::make('project_requirement_id')
                            ->label('Requirement')
                            ->options(fn (Forms\Get $get) => ProjectRequirement::where('project_id', $get('project_id'))
                                ->where('is_active', true)
                                ->pluck('name', 'id')
                                ->toArray())
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Select project first')
                            ->reactive()
                            ->afterStateUpdated(fn (Forms\Set $set) => $set('reference_year_id', null)),
                        Forms\Components\Select::make('reference_year_id')
                            ->label('Reference Year')
                            ->options(fn (Forms\Get $get) => ReferenceYear::where('project_requirement_id', $get('project_requirement_id'))
                                ->where('is_active', true)
                                ->pluck('year', 'id')
                                ->toArray())
                            ->searchable()
                            ->preload()
                            ->required()
                            ->placeholder('Select requirement first'),
                        Forms\Components\Select::make('status')
                            ->options(Submission::STATUSES)
                            ->required()
                            ->native(false)
                            ->default(Submission::STATUS_NOT_SUBMITTED),
                        Forms\Components\DatePicker::make('submitted_date')
                            ->displayFormat('Y-m-d')
                            ->visible(fn (Forms\Get $get) => in_array($get('status'), [
                                Submission::STATUS_SUBMITTED,
                                Submission::STATUS_UNDER_REVIEW,
                                Submission::STATUS_RETURNED,
                                Submission::STATUS_APPROVED,
                            ])),
                        Forms\Components\Textarea::make('remarks')
                            ->rows(3)
                            ->placeholder('Remarks or feedback for the LGU...'),
                        Forms\Components\Textarea::make('revision_notes')
                            ->rows(3)
                            ->placeholder('Specific revision instructions...')
                            ->visible(fn (Forms\Get $get) => $get('status') === Submission::STATUS_RETURNED),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lgu.region.code')
                    ->label('Region')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('lgu.province.name')
                    ->label('Province')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('lgu.name')
                    ->label('LGU')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                Tables\Columns\TextColumn::make('project.code')
                    ->label('Project')
                    ->badge()
                    ->colors([
                        'success' => 'PPA',
                        'info' => 'PLDS_SBR',
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('requirement.name')
                    ->label('Requirement')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('referenceYear.year')
                    ->label('Ref. Year')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'secondary' => Submission::STATUS_NOT_SUBMITTED,
                        'gray' => Submission::STATUS_DRAFT,
                        'info' => Submission::STATUS_SUBMITTED,
                        'warning' => Submission::STATUS_UNDER_REVIEW,
                        'warning' => Submission::STATUS_RETURNED,
                        'success' => Submission::STATUS_APPROVED,
                    ])
                    ->sortable(),
                Tables\Columns\TextColumn::make('submitted_date')
                    ->date()
                    ->sortable()
                    ->label('Submitted'),
                Tables\Columns\TextColumn::make('reviewed_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Last Updated')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('reviewer.name')
                    ->label('Reviewed By')
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lgu_id')
                    ->label('LGU')
                    ->options(
                        Lgu::active()
                            ->with('province', 'region')
                            ->get()
                            ->mapWithKeys(fn ($lgu) => [$lgu->id => "{$lgu->name} ({$lgu->province?->name ?? 'No Province'})"])
                            ->toArray()
                    )
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'name')
                    ->searchable()
                    ->preload(),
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
                Tables\Filters\SelectFilter::make('reference_year_id')
                    ->label('Reference Year')
                    ->options(
                        ReferenceYear::with('requirement.project')
                            ->active()
                            ->get()
                            ->mapWithKeys(fn ($ry) => [$ry->id => "{$ry->requirement->project->code} - {$ry->requirement->name} - {$ry->year}"])
                            ->toArray()
                    )
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('status')
                    ->options(Submission::STATUSES),
            ])
            ->actions([
                Tables\Actions\Action::make('update_status')
                    ->label('Update Status')
                    ->icon('heroicon-o-pencil')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->options(Submission::STATUSES)
                            ->required()
                            ->native(false)
                            ->reactive(),
                        Forms\Components\DatePicker::make('submitted_date')
                            ->displayFormat('Y-m-d')
                            ->visible(fn (Forms\Get $get) => in_array($get('status'), [
                                Submission::STATUS_SUBMITTED,
                                Submission::STATUS_UNDER_REVIEW,
                                Submission::STATUS_RETURNED,
                                Submission::STATUS_APPROVED,
                            ])),
                        Forms\Components\Textarea::make('remarks')
                            ->rows(3)
                            ->label('Remarks / Feedback'),
                        Forms\Components\Textarea::make('revision_notes')
                            ->rows(3)
                            ->label('Revision Notes')
                            ->visible(fn (Forms\Get $get) => $get('status') === Submission::STATUS_RETURNED),
                    ])
                    ->action(function (Submission $record, array $data) {
                        $oldStatus = $record->status;
                        $newStatus = $data['status'];

                        if ($oldStatus !== $newStatus) {
                            $record->histories()->create([
                                'old_status' => $oldStatus,
                                'new_status' => $newStatus,
                                'remarks' => $data['remarks'] ?? null,
                                'changed_by' => auth()->id(),
                            ]);
                        }

                        $record->update([
                            'status' => $newStatus,
                            'submitted_date' => $data['submitted_date'] ?? $record->submitted_date,
                            'remarks' => $data['remarks'] ?? $record->remarks,
                            'revision_notes' => $data['revision_notes'] ?? $record->revision_notes,
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                        ]);
                    })
                    ->color('primary'),
                Tables\Actions\ViewAction::make()
                    ->modalHeading('Submission Details')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->form([
                        Forms\Components\Section::make('LGU & Project')
                            ->schema([
                                Forms\Components\Placeholder::make('lgu')
                                    ->label('LGU')
                                    ->content(fn (Submission $record) => "{$record->lgu->name} ({$record->lgu->province?->name ?? 'No Province'}, {$record->lgu->region->name})"),
                                Forms\Components\Placeholder::make('project')
                                    ->label('Project')
                                    ->content(fn (Submission $record) => $record->project->name),
                                Forms\Components\Placeholder::make('requirement')
                                    ->label('Requirement')
                                    ->content(fn (Submission $record) => $record->requirement->name),
                                Forms\Components\Placeholder::make('reference_year')
                                    ->label('Reference Year')
                                    ->content(fn (Submission $record) => $record->referenceYear->display_label),
                            ])->columns(2),
                        Forms\Components\Section::make('Status & Dates')
                            ->schema([
                                Forms\Components\Placeholder::make('status')
                                    ->label('Current Status')
                                    ->content(fn (Submission $record) => $record->status),
                                Forms\Components\Placeholder::make('submitted_date')
                                    ->label('Submitted Date')
                                    ->content(fn (Submission $record) => $record->submitted_date?->format('Y-m-d') ?? 'Not submitted'),
                                Forms\Components\Placeholder::make('reviewed_at')
                                    ->label('Last Reviewed')
                                    ->content(fn (Submission $record) => $record->reviewed_at?->format('Y-m-d H:i') ?? 'Never'),
                            ])->columns(3),
                        Forms\Components\Section::make('Remarks')
                            ->schema([
                                Forms\Components\Placeholder::make('remarks')
                                    ->label('Remarks')
                                    ->content(fn (Submission $record) => $record->remarks ?? 'No remarks'),
                            ]),
                        Forms\Components\Section::make('Revision Notes')
                            ->schema([
                                Forms\Components\Placeholder::make('revision_notes')
                                    ->label('Revision Notes')
                                    ->content(fn (Submission $record) => $record->revision_notes ?? 'No revision notes'),
                            ]),
                        Forms\Components\Section::make('Files')
                            ->schema([
                                Forms\Components\Placeholder::make('files')
                                    ->label('Uploaded Files')
                                    ->content(fn (Submission $record) => $record->files
                                        ->map(fn ($f) => "{$f->file_name} ({$f->file_size_formatted})")
                                        ->implode("\n") ?? 'No files uploaded'),
                            ]),
                    ]),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('mark_submitted')
                        ->label('Mark as Submitted')
                        ->icon('heroicon-o-paper-airplane')
                        ->color('info')
                        ->requiresConfirmation()
                        ->action(fn (Illuminate\Database\Eloquent\Collection $records) => $records->each(function ($record) {
                            if ($record->canBeSubmitted()) {
                                $record->histories()->create([
                                    'old_status' => $record->status,
                                    'new_status' => Submission::STATUS_SUBMITTED,
                                    'remarks' => 'Bulk updated to Submitted',
                                    'changed_by' => auth()->id(),
                                ]);
                                $record->update([
                                    'status' => Submission::STATUS_SUBMITTED,
                                    'submitted_date' => now()->toDateString(),
                                    'reviewed_by' => auth()->id(),
                                    'reviewed_at' => now(),
                                ]);
                            }
                        })),
                    Tables\Actions\BulkAction::make('mark_under_review')
                        ->label('Mark as Under Review')
                        ->icon('heroicon-o-eye')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(fn (Illuminate\Database\Eloquent\Collection $records) => $records->each(function ($record) {
                            if ($record->canBeReviewed()) {
                                $record->histories()->create([
                                    'old_status' => $record->status,
                                    'new_status' => Submission::STATUS_UNDER_REVIEW,
                                    'remarks' => 'Bulk updated to Under Review',
                                    'changed_by' => auth()->id(),
                                ]);
                                $record->update([
                                    'status' => Submission::STATUS_UNDER_REVIEW,
                                    'reviewed_by' => auth()->id(),
                                    'reviewed_at' => now(),
                                ]);
                            }
                        })),
                    Tables\Actions\BulkAction::make('mark_approved')
                        ->label('Mark as Approved')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn (Illuminate\Database\Eloquent\Collection $records) => $records->each(function ($record) {
                            if ($record->canBeReviewed()) {
                                $record->histories()->create([
                                    'old_status' => $record->status,
                                    'new_status' => Submission::STATUS_APPROVED,
                                    'remarks' => 'Bulk updated to Approved',
                                    'changed_by' => auth()->id(),
                                ]);
                                $record->update([
                                    'status' => Submission::STATUS_APPROVED,
                                    'reviewed_by' => auth()->id(),
                                    'reviewed_at' => now(),
                                ]);
                            }
                        })),
                    Tables\Actions\BulkAction::make('mark_returned')
                        ->label('Return for Revision')
                        ->icon('heroicon-o-arrow-path')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Illuminate\Database\Eloquent\Collection $records) => $records->each(function ($record) {
                            if ($record->canBeReviewed()) {
                                $record->histories()->create([
                                    'old_status' => $record->status,
                                    'new_status' => Submission::STATUS_RETURNED,
                                    'remarks' => 'Bulk returned for revision',
                                    'changed_by' => auth()->id(),
                                ]);
                                $record->update([
                                    'status' => Submission::STATUS_RETURNED,
                                    'reviewed_by' => auth()->id(),
                                    'reviewed_at' => now(),
                                ]);
                            }
                        })),
                ]),
            ])
            ->defaultSort(['lgu.region.sort_order' => 'asc', 'lgu.province.sort_order' => 'asc', 'lgu.sort_order' => 'asc']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubmissions::route('/'),
            'create' => Pages\CreateSubmission::route('/create'),
            'edit' => Pages\EditSubmission::route('/{record}/edit'),
        ];
    }
}