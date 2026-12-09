<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatResource\Pages;
use App\Models\Stat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StatResource extends Resource
{
    protected static ?string $model = Stat::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $modelLabel = 'statistique';

    protected static ?string $pluralModelLabel = 'statistiques';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('label')
                ->label('Libellé')
                ->maxLength(255)
                ->required()
                ->helperText('Ex : Années d\'expérience'),
            Forms\Components\TextInput::make('value')
                ->label('Valeur')
                ->maxLength(255)
                ->required()
                ->helperText('Ex : 4+ ou 100%'),
            Forms\Components\TextInput::make('icon')
                ->label('Icône')
                ->maxLength(255)
                ->helperText('Clé d\'icône utilisée par le site (ex : html5, react, github)'),
            Forms\Components\Toggle::make('is_visible')
                ->label('Visible sur le site')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->label('Libellé')
                    ->searchable(),
                Tables\Columns\TextColumn::make('value')
                    ->label('Valeur')
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('is_visible')
                    ->label('Visible'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageStats::route('/'),
        ];
    }
}
