<?php

namespace App\Filament\Resources\GalleryPhotos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GalleryPhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label('Judul'),
                TextInput::make('caption')->label('Caption'),
                TextInput::make('category')->label('Kategori'),
                FileUpload::make('image')->label('Foto')->image()->directory('gallery')->required(),
                TextInput::make('order')->label('Urutan')->numeric()->default(0),
            ]);
    }
}
