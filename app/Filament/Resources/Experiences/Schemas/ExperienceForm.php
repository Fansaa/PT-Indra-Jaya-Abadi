<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('description_id')->label('Deskripsi Pekerjaan (ID)')->rows(2)->required(),
                Textarea::make('description_en')->label('Work Description (EN)')->rows(2),
                TextInput::make('contract_no')->label('No Kontrak'),
                TextInput::make('period')->label('Periode')->placeholder('16 Sep 2014 - 31 Des 2015'),
                TextInput::make('owner')->label('Owner'),
                TextInput::make('client')->label('Client'),
                TextInput::make('contract_amount')->label('Nilai Kontrak (Rp)')->numeric()->prefix('Rp'),
                TextInput::make('sort_order')->label('Urutan')->numeric()->default(0)->required(),
            ]);
    }
}
