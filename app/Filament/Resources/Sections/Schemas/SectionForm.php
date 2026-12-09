<?php

namespace App\Filament\Resources\Sections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('page')
                    ->options(['beranda' => 'Beranda', 'tentang' => 'Tentang'])
                    ->required(),
                TextInput::make('key')
                    ->required()
                    ->maxLength(255)
                    ->helperText('Kunci internal, mis. profil, layanan. Jangan diubah sembarangan.'),
                TextInput::make('title')
                    ->maxLength(255),
                RichEditor::make('body')
                    ->columnSpanFull(),
                Repeater::make('items')
                    ->schema([
                        TextInput::make('title')
                            ->maxLength(255),
                        Textarea::make('text')
                            ->required()
                            ->rows(2),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->helperText('Untuk bagian berupa daftar. Kosongkan bila tidak perlu.'),
                FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('sections'),
                TextInput::make('position')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_visible')
                    ->default(true),
            ]);
    }
}