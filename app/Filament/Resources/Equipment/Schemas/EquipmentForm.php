<?php

namespace App\Filament\Resources\Equipment\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EquipmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_id')->label('Nama (ID)')->required(),
                TextInput::make('name_en')->label('Name (EN)'),
                TextInput::make('type')->label('Tipe'),
                Textarea::make('description_id')->label('Deskripsi (ID)')->rows(3),
                Textarea::make('description_en')->label('Description (EN)')->rows(3),
                KeyValue::make('specs')->label('Spesifikasi'),
                FileUpload::make('image')->label('Foto')->image()->directory('equipment'),
                Toggle::make('available')->label('Tersedia')->default(true),
            ]);
    }
}
