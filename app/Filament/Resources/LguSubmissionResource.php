<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LguSubmissionResource\Pages;
use App\Models\LguSubmission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class LguSubmissionResource extends Resource
{
    protected static ?string $model = LguSubmission::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static string|UnitEnum|null $navigationGroup = 'Submission Management';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Submission Details')
                    ->schema([
                        Forms\Components\Select::make('lgu_id')
                            ->label('LGU')
                            ->relationship('lgu', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (Lgu $record) => "{$record->name} ({$record->province?->name ?? 'No Province'})"),
                        Forms\Components\Select::make('submission_program_id')
                            ->label('Program')
                            ->relationship('program', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->options(LguSubmission::STATUSES)
                            ->required()
                            ->native(false)
                            ->reactive(),
                        Forms\Components\DatePicker::make('submitted_date')
                            ->displayFormat('Y-m-d')
                            ->visible(fn (Forms\Get $get) => in_array($get('status'), [
                                LguSubmission::STATUS_SUBMITTED,
                                LguSubmission::STATUS_FOR_REVISION,
                                LguSubmission::STATUS_ACCEPTED,
                            ])),
                        Forms\Components\Textarea::make('remarks')
                            ->rows(3)
                            ->placeholder('Remarks or feedback for the LGU...'),
                        Forms\Components\KeyValue::make('submitted_documents')
                            ->label('Submitted Documents')
                            ->keyLabel('Document Name')
                            ->valueLabel('Notes/Version')
                            ->addActionLabel('Add Document')
                            ->visible(fn (Forms\Get $get) => in_array($get('status'), [
                                LguSubmission::STATUS_SUBMITTED,
                                LguSubmission::STATUS_FOR_REVISION,
                                LguSubmission::STATUS_ACCEPTED,
                            ])),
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
                Tables\Columns\TextColumn::make('program.title')
                    ->label('Program')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->toggleable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'secondary' => LguSubmission::STATUS_NOT_SUBMITTED,
                        'info' => LguSubmission::STATUS_SUBMITTED,
                        'warning' => LguSubmission::STATUS_FOR_REVISION,
                        'success' => LguSubmission::STATUS_ACCEPTED,
                        'danger' => LguSubmission::STATUS_OVERDUE,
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
                Tables\Columns\TextColumn::make('remarks')
                    ->limit(30)
                    ->label('Remarks')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('reviewer.name')
                    ->label('Reviewed By')
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('lgu.region_id')
                    ->relationship('lgu.region', 'name')
                    ->label('Region')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('lgu.province_id')
                    ->relationship('lgu.province', 'name')
                    ->label('Province')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('lgu_id')
                    ->label('LGU')
                    ->options(
                        \App\Models\Lgu::active()
                            ->with('region', 'province')
                            ->get()
                            ->mapWithKeys(fn ($lgu) => [$lgu->id => "{$lgu->name} ({$lgu->province?->name ?? 'No Province'})"])
                            ->toArray()
                    )
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('submission_program_id')
                    ->label('Program')
                    ->relationship('program', 'title')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('status')
                    ->options(LguSubmission::STATUSES),
            ])
            ->actions([
                Tables\Actions\Action::make('update_status')
                    ->label('Update Status')
                    ->icon('heroicon-o-pencil')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->options(LguSubmission::STATUSES)
                            ->required()
                            ->native(false)
                            ->reactive(),
                        Forms\Components\DatePicker::make('submitted_date')
                            ->displayFormat('Y-m-d')
                            ->visible(fn (Forms\Get $get) => in_array($get('status'), [
                                LguSubmission::STATUS_SUBMITTED,
                                LguSubmission::STATUS_FOR_REVISION,
                                LguSubmission::STATUS_ACCEPTED,
                            ])),
                        Forms\Components\Textarea::make('remarks')
                            ->rows(3)
                            ->label('Remarks / Feedback'),
                    ])
                    ->action(function (LguSubmission $record, array $data) {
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
                        Forms\Components\Section::make('LGU & Program')
                            ->schema([
                                Forms\Components\Placeholder::make('lgu')
                                    ->label('LGU')
                                    ->content(fn (LguSubmission $record) => "{$record->lgu->name} ({$record->lgu->province?->name ?? 'No Province'}, {$record->lgu->region->name})"),
                                Forms\Components\Placeholder::make('program')
                                    ->label('Program')
                                    ->content(fn (LguSubmission $record) => $record->program->title),
                            ])->columns(2),
                        Forms\Components\Section::make('Status & Dates')
                            ->schema([
                                Forms\Components\Placeholder::make('status')
                                    ->label('Current Status')
                                    ->content(fn (LguSubmission $record) => $record->status),
                                Forms\Components\Placeholder::make('submitted_date')
                                    ->label('Submitted Date')
                                    ->content(fn (LguSubmission $record) => $record->submitted_date?->format('Y-m-d') ?? 'Not submitted'),
                                Forms\Components\Placeholder::make('reviewed_at')
                                    ->label('Last Reviewed')
                                    ->content(fn (LguSubmission $record) => $record->reviewed_at?->format('Y-m-d H:i') ?? 'Never'),
                            ])->columns(3),
                        Forms\Components\Section::make('Remarks')
                            ->schema([
                                Forms\Components\Placeholder::make('remarks')
                                    ->label('Remarks')
                                    ->content(fn (LguSubmission $record) => $record->remarks ?? 'No remarks'),
                            ]),
                        Forms\Components\Section::make('Submitted Documents')
                            ->schema([
                                Forms\Components\Placeholder::make('documents')
                                    ->label('Documents')
                                    ->content(fn (LguSubmission $record) => $record->submitted_documents
                                        ? collect($record->submitted_documents)->map(fn ($v, $k) => "{$k}: {$v}")->implode("\n")
                                        : 'No documents recorded'),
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
                            if ($record->canBeUpdatedByAdmin()) {
                                $record->histories()->create([
                                    'old_status' => $record->status,
                                    'new_status' => LguSubmission::STATUS_SUBMITTED,
                                    'remarks' => 'Bulk updated to Submitted',
                                    'changed_by' => auth()->id(),
                                ]);
                                $record->update([
                                    'status' => LguSubmission::STATUS_SUBMITTED,
                                    'submitted_date' => now()->toDateString(),
                                    'reviewed_by' => auth()->id(),
                                    'reviewed_at' => now(),
                                ]);
                            }
                        })),
                    Tables\Actions\BulkAction::make('mark_accepted')
                        ->label('Mark as Accepted')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn (Illuminate\Database\Eloquent\Collection $records) => $records->each(function ($record) {
                            if ($record->canBeUpdatedByAdmin()) {
                                $record->histories()->create([
                                    'old_status' => $record->status,
                                    'new_status' => LguSubmission::STATUS_ACCEPTED,
                                    'remarks' => 'Bulk updated to Accepted',
                                    'changed_by' => auth()->id(),
                                ]);
                                $record->update([
                                    'status' => LguSubmission::STATUS_ACCEPTED,
                                    'reviewed_by' => auth()->id(),
                                    'reviewed_at' => now(),
                                ]);
                            }
                        })),
                    Tables\Actions\BulkAction::make('mark_overdue')
                        ->label('Mark as Overdue')
                        ->icon('heroicon-o-exclamation-triangle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Illuminate\Database\Eloquent\Collection $records) => $records->each(function ($record) {
                            if ($record->canBeUpdatedByAdmin()) {
                                $record->histories()->create([
                                    'old_status' => $record->status,
                                    'new_status' => LguSubmission::STATUS_OVERDUE,
                                    'remarks' => 'Bulk updated to Overdue',
                                    'changed_by' => auth()->id(),
                                ]);
                                $record->update([
                                    'status' => LguSubmission::STATUS_OVERDUE,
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
            'index' => Pages\ListLguSubmissions::route('/'),
            'create' => Pages\CreateLguSubmission::route('/create'),
            'edit' => Pages\EditLguSubmission::route('/{record}/edit'),
        ];
    }
}