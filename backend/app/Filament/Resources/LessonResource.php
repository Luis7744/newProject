<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonResource\Pages;
use App\Filament\Resources\LessonResource\RelationManagers;
use App\Models\Lesson;
use App\Models\Topic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Lecciones';
    protected static ?string $modelLabel = 'Lección';
    protected static ?string $pluralModelLabel = 'Lecciones';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Datos generales')->schema([
                Forms\Components\Select::make('topic_id')
                    ->label('Tema')
                    ->options(fn () => Topic::with('block.opposition')
                        ->get()
                        ->mapWithKeys(fn ($t) => [$t->id => "{$t->block->opposition->name} › {$t->block->name} › {$t->name}"]))
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) =>
                        $set('slug', Str::slug($state))
                    ),
                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('description')
                    ->label('Descripción')
                    ->rows(2)
                    ->columnSpanFull(),
            ])->columns(2),

            Forms\Components\Section::make('Configuración')->schema([
                Forms\Components\Select::make('difficulty')
                    ->label('Dificultad')
                    ->options([1 => 'Fácil', 2 => 'Normal', 3 => 'Difícil', 4 => 'Muy difícil'])
                    ->default(1)
                    ->required(),
                Forms\Components\TextInput::make('min_pass_percentage')
                    ->label('% mínimo para superar')
                    ->numeric()
                    ->default(70)
                    ->minValue(50)
                    ->maxValue(100)
                    ->suffix('%'),
                Forms\Components\TextInput::make('estimated_minutes')
                    ->label('Duración estimada')
                    ->numeric()
                    ->default(20)
                    ->suffix('min'),
                Forms\Components\TextInput::make('order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('active')
                    ->label('Activa')
                    ->default(true),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('topic.block.opposition.name')
                    ->label('Oposición')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('topic.block.name')
                    ->label('Bloque')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('topic.name')
                    ->label('Tema')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Lección')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('questions_count')
                    ->label('Preguntas')
                    ->counts('questions')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('difficulty')
                    ->label('Dif.')
                    ->formatStateUsing(fn ($state) => ['Fácil', 'Normal', 'Difícil', 'Muy difícil'][$state - 1] ?? $state)
                    ->colors([
                        'success' => 1,
                        'warning' => 2,
                        'danger'  => fn ($state) => $state >= 3,
                    ]),
                Tables\Columns\IconColumn::make('active')
                    ->label('Activa')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('active')->label('Activa'),
                Tables\Filters\SelectFilter::make('difficulty')
                    ->label('Dificultad')
                    ->options([1 => 'Fácil', 2 => 'Normal', 3 => 'Difícil', 4 => 'Muy difícil']),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->reorderable('order');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\QuestionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'edit'   => Pages\EditLesson::route('/{record}/edit'),
        ];
    }
}
