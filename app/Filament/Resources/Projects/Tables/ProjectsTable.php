<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('images')
                    ->label('Foto')
                    ->html()
                    ->getStateUsing(fn ($record) => collect($record->images)->first() ?? '_')
                    ->formatStateUsing(function ($record) {
                        $first = collect($record->images)->first();
                        if (!$first) return '<img src="'.e(asset('images/alat-berat.jpg')).'" style="width:64px;height:64px;object-fit:cover;border-radius:6px;">';
                        $url = str_starts_with($first, 'images/')
                            ? asset($first)
                            : asset('storage/' . $first);
                        return '<img src="'.e($url).'" style="width:64px;height:64px;object-fit:cover;border-radius:6px;">';
                    }),
                TextColumn::make('title_id')->label('Nama Proyek')->searchable()->sortable()->wrap(),
                TextColumn::make('client')->label('Owner')->searchable(),
                TextColumn::make('location')->label('Lokasi')->limit(30),
                TextColumn::make('start_date')->label('Pelaksanaan')->date('M Y')->sortable(),
            ])
            ->filters([
                Filter::make('date_range')
                    ->label('Range Tanggal')
                    ->schema([
                        DatePicker::make('from')->label('Dari')->displayFormat('M Y'),
                        DatePicker::make('until')->label('Sampai')->displayFormat('M Y'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null,
                                fn (Builder $q, $date) => $q->whereDate('start_date', '>=', $date))
                            ->when($data['until'] ?? null,
                                fn (Builder $q, $date) => $q->whereDate('start_date', '<=', $date));
                    }),
            ])
            ->defaultSort('start_date', 'desc')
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
