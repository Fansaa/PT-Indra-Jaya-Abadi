<?php

namespace App\Filament\Resources\Equipment\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class EquipmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name_id')->label('Nama (ID)')->required(),
                TextInput::make('name_en')->label('Name (EN)')->required(),
                Textarea::make('description_id')->label('Deskripsi (ID)')->rows(3)->required(),
                Textarea::make('description_en')->label('Description (EN)')->rows(3)->required(),
                Placeholder::make('current_image_preview')
                    ->label('Foto Saat Ini')
                    ->content(fn ($record) => $record
                        ? new HtmlString('<img src="'.e($record->image_url).'" class="max-h-40 rounded-lg">')
                        : '-'
                    )
                    ->hiddenOn('create'),
                FileUpload::make('image')
                    ->label('Ganti Foto / Upload Foto Baru')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)
                    ->imagePreviewHeight('150')
                    ->disk('public_images')
                    ->directory('images')
                    ->visibility('public')
                    ->fetchFileInformation(false)
                    ->afterStateHydrated(fn ($component, $record) => ($record?->exists) ? $component->state(null) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord),
            ]);
    }
}
