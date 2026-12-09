<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->rules(['regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'])
                    ->helperText('Dipakai di URL: /katalog/{slug}'),
                TextInput::make('author')
                    ->required()
                    ->maxLength(255),
                Select::make('kind')
                    ->options(['buku' => 'Buku', 'jurnal' => 'Jurnal'])
                    ->default('buku')
                    ->required(),
                TextInput::make('category')
                    ->maxLength(255),
                TextInput::make('field')
                    ->maxLength(255)
                    ->helperText('Bidang ilmu, untuk jurnal.'),
                TextInput::make('year')
                    ->numeric()
                    ->minValue(1900)
                    ->maxValue(2100),
                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp')
                    ->helperText('Kosongkan bila belum dijual.'),
                TextInput::make('old_price')
                    ->numeric()
                    ->prefix('Rp'),
                TextInput::make('isbn')
                    ->maxLength(255),
                Textarea::make('synopsis')
                    ->columnSpanFull(),
                Select::make('cover_variant')
                    ->options([
                        'cover--navy' => 'Navy',
                        'cover--paper' => 'Paper',
                        'cover--rust' => 'Rust',
                        'cover--ink' => 'Ink',
                        'cover--gold' => 'Gold',
                        'cover--journal' => 'Jurnal',
                    ])
                    ->default('cover--navy')
                    ->required(),
                FileUpload::make('cover_image')
                    ->image()
                    ->disk('public')
                    ->directory('covers'),
                TextInput::make('note')
                    ->maxLength(255),
                TextInput::make('position')
                    ->required()
                    ->numeric()
                    ->default(0),
                Toggle::make('is_published')
                    ->default(true),
            ]);
    }
}
