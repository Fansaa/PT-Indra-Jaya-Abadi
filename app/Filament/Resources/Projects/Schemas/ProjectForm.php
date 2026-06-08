<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title_id')->label('Nama Proyek')->required(),
                TextInput::make('client')->label('Owner')->required(),
                TextInput::make('location')->label('Lokasi Proyek')->required(),
                DatePicker::make('start_date')
                    ->label('Bulan & Tahun Pelaksanaan')
                    ->displayFormat('F Y')
                    ->format('Y-m-d')
                    ->closeOnDateSelection()
                    ->required(),
                Placeholder::make('current_images_preview')
                    ->label('Foto Saat Ini')
                    ->content(function ($record) {
                        if (!$record || empty($record->images)) return new HtmlString('<span class="text-gray-400">Belum ada foto</span>');
                        $imgs = collect($record->images)
                            ->map(function ($p) {
                                $url = str_starts_with($p, 'images/') ? asset($p) : asset('storage/'.$p);
                                return '<img src="'.e($url).'" class="h-28 w-32 object-cover rounded-lg">';
                            })
                            ->join('');
                        return new HtmlString('<div class="flex flex-wrap gap-2">'.$imgs.'</div>');
                    })
                    ->hiddenOn('create'),
                FileUpload::make('images')
                    ->label('Upload Foto Baru (menggantikan foto lama)')
                    ->multiple()
                    ->image()
                    ->imagePreviewHeight('120')
                    ->reorderable()
                    ->disk('public_images')
                    ->directory('images/projects')
                    ->visibility('public')
                    ->fetchFileInformation(false)
                    ->afterStateHydrated(fn ($component, $record) => ($record?->exists) ? $component->state([]) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)
                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                    ->helperText('Upload menggantikan semua foto lama. Biarkan kosong untuk tidak mengubah foto.'),
            ]);
    }
}
