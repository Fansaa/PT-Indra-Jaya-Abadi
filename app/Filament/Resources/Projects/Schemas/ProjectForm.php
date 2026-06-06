<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title_id')->label('Judul (ID)')->required(),
                TextInput::make('title_en')->label('Title (EN)'),
                TextInput::make('client')->label('Klien'),
                Select::make('category')->label('Kategori')->options([
                    'civil' => 'Pekerjaan Sipil',
                    'construction' => 'Konstruksi',
                    'equipment' => 'Alat Berat',
                ])->required(),
                TextInput::make('location')->label('Lokasi'),
                Textarea::make('description_id')->label('Deskripsi (ID)')->rows(3),
                Textarea::make('description_en')->label('Description (EN)')->rows(3),
                DatePicker::make('start_date')->label('Mulai'),
                DatePicker::make('end_date')->label('Selesai'),
                Toggle::make('featured')->label('Unggulan'),
                FileUpload::make('images')
                    ->label('Foto')
                    ->multiple()
                    ->image()
                    ->directory('projects'),
            ]);
    }
}
