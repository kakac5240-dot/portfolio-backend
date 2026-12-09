<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SocialLinkResource\Pages;
use App\Models\SocialLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SocialLinkResource extends Resource
{
    protected static ?string $model = SocialLink::class;

    protected static ?string $navigationIcon = 'heroicon-o-share';

    protected static ?string $modelLabel = 'réseau social';

    protected static ?string $pluralModelLabel = 'réseaux sociaux';

    protected static ?int $navigationSort = 7;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('platform')
                ->label('Plateforme')
                ->maxLength(255)
                ->required()
                ->helperText('Ex : GitHub'),
            Forms\Components\TextInput::make('url')
                ->label('Lien')
                ->url()
                ->maxLength(255)
                ->required(),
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
                Tables\Columns\TextColumn::make('platform')
                    ->label('Plateforme')
                    ->searchable(),
                Tables\Columns\TextColumn::make('url')
                    ->label('Lien')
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
            'index' => Pages\ManageSocialLinks::route('/'),
        ];
    }
}
