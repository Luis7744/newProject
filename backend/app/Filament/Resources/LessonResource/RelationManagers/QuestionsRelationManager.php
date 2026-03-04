<?php

namespace App\Filament\Resources\LessonResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';
    protected static ?string $title = 'Preguntas';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('type')
                ->label('Tipo')
                ->options(['test' => 'Test (4 opciones)', 'true_false' => 'Verdadero / Falso'])
                ->default('test')
                ->required()
                ->live(),

            Forms\Components\Textarea::make('statement')
                ->label('Enunciado')
                ->required()
                ->rows(3)
                ->columnSpanFull(),

            // Opciones test
            Forms\Components\Grid::make(2)->schema([
                Forms\Components\TextInput::make('option_a')->label('Opción A'),
                Forms\Components\TextInput::make('option_b')->label('Opción B'),
                Forms\Components\TextInput::make('option_c')->label('Opción C'),
                Forms\Components\TextInput::make('option_d')->label('Opción D'),
            ])->visible(fn (Forms\Get $get) => $get('type') === 'test'),

            Forms\Components\Select::make('correct_answer')
                ->label('Respuesta correcta')
                ->options(fn (Forms\Get $get) => $get('type') === 'true_false'
                    ? ['true' => 'Verdadero', 'false' => 'Falso']
                    : ['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'])
                ->required(),

            Forms\Components\Textarea::make('explanation')
                ->label('Explicación')
                ->rows(2)
                ->columnSpanFull(),

            Forms\Components\Select::make('difficulty')
                ->label('Dificultad')
                ->options([1 => 'Fácil', 2 => 'Normal', 3 => 'Difícil', 4 => 'Muy difícil'])
                ->default(1),

            Forms\Components\Toggle::make('active')
                ->label('Activa')
                ->default(true),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\BadgeColumn::make('type')
                    ->label('Tipo')
                    ->formatStateUsing(fn ($state) => $state === 'test' ? 'Test' : 'V/F')
                    ->colors(['primary' => 'test', 'warning' => 'true_false']),
                Tables\Columns\TextColumn::make('statement')
                    ->label('Enunciado')
                    ->limit(80)
                    ->searchable(),
                Tables\Columns\TextColumn::make('correct_answer')
                    ->label('Correcta')
                    ->formatStateUsing(fn ($state) => strtoupper($state)),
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
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Nueva pregunta'),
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
