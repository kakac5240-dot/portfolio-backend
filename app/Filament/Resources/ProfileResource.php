<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfileResource\Pages;
use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static ?string $modelLabel = 'profil';

    protected static ?string $pluralModelLabel = 'profil';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return Profile::count() === 0;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Accueil')
                ->schema([
                    Forms\Components\TextInput::make('first_name')
                        ->label('Prénom (affiché en couleur)')
                        ->maxLength(255)
                        ->required(),
                    Forms\Components\TextInput::make('full_name')
                        ->label('Nom complet')
                        ->maxLength(255)
                        ->required(),
                    Forms\Components\TextInput::make('job_title')
                        ->label('Titre (badge)')
                        ->maxLength(255)
                        ->required()
                        ->helperText('Ex : Développeur web'),
                    Forms\Components\TextInput::make('headline')
                        ->label('Accroche')
                        ->maxLength(255)
                        ->required()
                        ->helperText('Ex : Je crée des choses pour le web.'),
                    Forms\Components\Textarea::make('intro')
                        ->label('Présentation courte')
                        ->rows(4)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('photo')
                        ->label('Photo (lien)')
                        ->maxLength(255)
                        ->helperText('Colle le lien de l\'image (Cloudinary…) ou un chemin comme /images/photo.png'),
                    Forms\Components\TextInput::make('cv_path')
                        ->label('CV (lien du PDF)')
                        ->maxLength(255)
                        ->helperText('Lien du PDF (Google Drive, Cloudinary…)'),
                ])
                ->columns(2),
            Forms\Components\Section::make('À propos')
                ->schema([
                    Forms\Components\TextInput::make('about_title')
                        ->label('Titre de la section')
                        ->maxLength(255),
                    Forms\Components\Textarea::make('about_text')
                        ->label('Texte')
                        ->rows(4)
                        ->columnSpanFull(),
                ])
                ->columns(2),
            Forms\Components\Section::make('Contact')
                ->schema([
                    Forms\Components\TextInput::make('email')
                        ->label('E-mail')
                        ->email()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('phone')
                        ->label('Téléphone')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('cta_title')
                        ->label('Titre de l\'appel à l\'action')
                        ->maxLength(255),
                    Forms\Components\Textarea::make('cta_text')
                        ->label('Texte de l\'appel à l\'action')
                        ->rows(4)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('photo')
                    ->label('Photo')
                    ->limit(40),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nom')
                    ->searchable(),
                Tables\Columns\TextColumn::make('job_title')
                    ->label('Titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('E-mail')
                    ->searchable(),
            ])
            ->defaultSort('id')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageProfiles::route('/'),
        ];
    }
}
