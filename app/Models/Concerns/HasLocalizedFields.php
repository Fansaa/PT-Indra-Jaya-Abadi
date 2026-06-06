<?php
namespace App\Models\Concerns;

trait HasLocalizedFields {
    public function localized(string $field): ?string {
        $locale = app()->getLocale();
        $value = $this->getAttribute("{$field}_{$locale}");
        return $value ?: $this->getAttribute("{$field}_id");
    }
}
