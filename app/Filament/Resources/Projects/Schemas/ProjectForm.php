<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title_id')->label('Nama Proyek')->required(),
                TextInput::make('client')->label('Owner'),
                TextInput::make('location')->label('Lokasi Proyek'),
                DatePicker::make('start_date')
                    ->label('Bulan & Tahun Pelaksanaan')
                    ->displayFormat('F Y')
                    ->format('Y-m-d')
                    ->closeOnDateSelection()
                    ->placeholder('Kosongkan jika tidak ada'),
                Toggle::make('featured')->label('Unggulan'),
                FileUpload::make('images')
                    ->label('Foto Proyek')
                    ->multiple()
                    ->image()
                    ->disk('public')
                    ->directory('projects')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                    ->helperText('Gambar akan otomatis dikonversi ke WebP'),
            ]);
    }
}
