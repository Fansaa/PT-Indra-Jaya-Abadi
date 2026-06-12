<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use App\Models\Experience;
use App\Models\GalleryPhoto;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsWidget extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';
    protected int|array|null $columns = 4;
    protected function getStats(): array
    {
        $unreadContacts = Contact::whereNull('read_at')->count();

        return [
            Stat::make('Total Proyek', Project::count())
                ->description('Semua proyek tercatat')
                ->color('primary'),
            Stat::make('Foto Galeri', GalleryPhoto::count())
                ->description('Dokumentasi foto')
                ->color('success'),
            Stat::make('Pengalaman', Experience::count())
                ->description('Pengalaman proyek tercatat')
                ->color('warning'),
            Stat::make('Pesan Masuk', Contact::count())
                ->description($unreadContacts > 0 ? "{$unreadContacts} belum dibaca" : 'Semua sudah dibaca')
                ->color($unreadContacts > 0 ? 'danger' : 'success'),
        ];
    }
}
