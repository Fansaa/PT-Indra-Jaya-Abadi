<?php

namespace App\Filament\Resources\GalleryPhotos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class GalleryPhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Placeholder::make('current_image')
                    ->label('Foto Saat Ini')
                    ->content(fn ($record) => $record
                        ? new HtmlString('<img src="'.e($record->image_url).'" class="max-h-48 rounded-lg">')
                        : '-'
                    )
                    ->hiddenOn('create'),
                FileUpload::make('image')
                    ->label('Ganti Foto / Upload Foto Baru')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)
                    ->imagePreviewHeight('200')
                    ->disk('public_images')
                    ->directory('images')
                    ->visibility('public')
                    ->fetchFileInformation(false)
                    ->afterStateHydrated(fn ($component, $record) => ($record?->exists) ? $component->state(null) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord),
                DatePicker::make('created_at')
                    ->label('Tanggal Foto')
                    ->displayFormat('d F Y')
                    ->default(now())
                    ->required(),
            ]);
    }
}
