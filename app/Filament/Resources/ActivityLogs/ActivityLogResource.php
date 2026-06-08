<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;

class ActivityLogResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Log Aktivitas';

    protected static ?string $pluralModelLabel = 'Log Aktivitas';

    public static function canViewAny(): bool
    {
        return Filament::auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }
    public static function canDelete($record): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('causer.name')
                    ->label('Oleh')
                    ->default('System')
                    ->sortable(),
                TextColumn::make('log_name')
                    ->label('Modul')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'project' => 'primary',
                        'equipment' => 'warning',
                        'gallery' => 'success',
                        'contact' => 'info',
                        'user' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('description')
                    ->label('Aksi')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('attribute_changes')
                    ->label('Data Diubah')
                    ->html()
                    ->formatStateUsing(function ($record) {
                        $changes = $record->attribute_changes;
                        if (!$changes || $changes->isEmpty()) return '-';

                        $attributes = $changes->get('attributes', []);
                        $old = $changes->get('old', []);

                        if (empty($attributes) && empty($old)) return '-';

                        $skipFields = ['id', 'slug', 'created_at', 'updated_at'];
                        $lines = [];

                        if (!empty($old)) {
                            foreach ($old as $key => $oldVal) {
                                if (in_array($key, $skipFields)) continue;
                                $newVal = $attributes[$key] ?? '-';
                                $displayOld = is_array($oldVal) ? '[foto]' : e($oldVal);
                                $displayNew = is_array($newVal) ? '[foto]' : e($newVal);
                                $lines[] = '<div class="text-xs py-0.5"><span class="font-semibold text-gray-300">'
                                    .e($key).':</span> <span class="line-through text-red-400">'.$displayOld.'</span>'
                                    .' → <span class="text-green-400">'.$displayNew.'</span></div>';
                            }
                        } else {
                            foreach ($attributes as $key => $val) {
                                if (in_array($key, $skipFields)) continue;
                                $display = is_array($val) ? '[foto]' : e($val);
                                $lines[] = '<div class="text-xs py-0.5"><span class="font-semibold text-gray-300">'
                                    .e($key).':</span> <span class="text-green-400">'.$display.'</span></div>';
                            }
                        }

                        return empty($lines) ? '-' : implode('', $lines);
                    })
                    ->wrap(),
                TextColumn::make('subject_type')
                    ->label('Model')
                    ->formatStateUsing(fn ($state) => class_basename($state))
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('log_name')
                    ->label('Modul')
                    ->options([
                        'project' => 'Project',
                        'equipment' => 'Equipment',
                        'gallery' => 'Gallery',
                        'contact' => 'Contact',
                        'user' => 'User',
                    ]),
                SelectFilter::make('description')
                    ->label('Aksi')
                    ->options([
                        'created' => 'Created',
                        'updated' => 'Updated',
                        'deleted' => 'Deleted',
                    ]),
            ])
            ->recordActions([])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivityLogs::route('/'),
        ];
    }
}
