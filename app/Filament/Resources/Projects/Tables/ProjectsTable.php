<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title_id')->label('Judul')->searchable()->sortable(),
                TextColumn::make('client')->label('Klien')->searchable(),
                TextColumn::make('category')->label('Kategori')->badge(),
                IconColumn::make('featured')->label('Unggulan')->boolean(),
                TextColumn::make('start_date')->label('Mulai')->date('d M Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')->options([
                    'civil' => 'Pekerjaan Sipil',
                    'construction' => 'Konstruksi',
                    'equipment' => 'Alat Berat',
                ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
