<?php

namespace App\Filament\Resources\Certifications\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CertificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label('Nama Sertifikat')->required(),
                TextInput::make('number')->label('Nomor'),
                TextInput::make('issued_by')->label('Dikeluarkan Oleh'),
                DatePicker::make('issued_date')->label('Tanggal Terbit'),
                FileUpload::make('logo_image')->label('Logo')->image()->directory('certifications'),
                FileUpload::make('file')->label('File Dokumen')->directory('certifications'),
            ]);
    }
}
