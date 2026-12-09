<?php

namespace App\Filament\Resources\Messages\Tables;

use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class MessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Masuk')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('subject')
                    ->label('Kebutuhan')
                    ->searchable(),
                TextColumn::make('body')
                    ->label('Pesan')
                    ->limit(60)
                    ->wrap(),
                TextColumn::make('read_at')
                    ->label('Dibaca')
                    ->placeholder('Belum')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat'),
                \Filament\Actions\Action::make('tandaiDibaca')
                    ->label('Tandai dibaca')
                    ->icon('heroicon-o-check')
                    ->visible(fn ($record) => $record->read_at === null)
                    ->action(fn ($record) => $record->update(['read_at' => now()])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkAction::make('tandaiDibacaSemua')
                    ->label('Tandai semua dibaca')
                    ->action(fn (Collection $records) => $records->each->update(['read_at' => now()]))
                    ->deselectRecordsAfterCompletion(),
                DeleteBulkAction::make(),
            ]);
    }
}