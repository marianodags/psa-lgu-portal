<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LguResource\Pages;
use App\Models\Lgu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class LguResource extends Resource
{
    protected static ?string $model = Lgu::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static string|UnitEnum|null $navigationGroup = 'Geographic Setup';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('LGU Information')
                    ->schema([
                        Forms\Components\Select::make('region_id')
                            ->relationship('region', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(fn (Forms\Set $set) => $set('province_id', null)),
                        Forms\Components\Select::make('province_id')
                            ->label('Province')
                            ->options(fn (Forms\Get $get) => \App\Models\Province::where('region_id', $get('region_id'))
                                ->active()
                                ->ordered()
                                ->pluck('name', 'id')
                                ->toArray())
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a region first'),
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
                            ->required()
                            ->native(false),
                        Forms\Components\TextInput::make('submission_url')
                            ->label('Submission URL')
                            ->url()
                            ->placeholder('https://drive.google.com/... or https://forms.gle/...')
                            ->helperText('Google Drive folder link or Google Forms link for this LGU\'s submissions'),
                        Forms\Components\Textarea::make('submission_instructions')
                            ->rows(3)
                            ->placeholder('Custom instructions for this LGU...'),
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('region.code')
                    ->label('Region')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('province.name')
                    ->label('Province')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->colors([
                        'primary' => 'City',
                        'success' => 'Municipality',
                        'warning' => 'Province',
                    ])
                    ->sortable(),
                Tables\Columns\IconColumn::make('submission_url')
                    ->label('Has Link')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                Tables\Columns\TextColumn::make('submission_url')
                    ->label('Submission Link')
                    ->limit(30)
                    ->icon('heroicon-o-link')
                    ->color('primary')
                    ->placeholder('Not set')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('region_id')
                    ->relationship('region', 'name')
                    ->label('Region')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('province_id')
                    ->relationship('province', 'name')
                    ->label('Province')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'Municipality' => 'Municipality',
                        'City' => 'City',
                        'Province' => 'Province',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\Action::make('view_submissions')
                    ->label('Submissions')
                    ->icon('heroicon-o-document-text')
                    ->url(fn (Lgu $record) => \App\Filament\Resources\LguSubmissionResource::getUrl('index', ['lgu_id' => $record->id])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort(['region.sort_order' => 'asc', 'province.sort_order' => 'asc', 'sort_order' => 'asc']);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLgus::route('/'),
            'create' => Pages\CreateLgu::route('/create'),
            'edit' => Pages\EditLgu::route('/{record}/edit'),
        ];
    }
}