<?php

namespace App\Models\Concerns;

trait HasLocalizedFields
{
    public function localized(string $field, ?string $locale = null): mixed
    {
        $locale = $locale ?? app()->getLocale();
        $suffix = $locale === 'ar' ? '_ar' : '_en';
        $primary = $this->getAttribute($field . $suffix);

        if (! empty($primary)) {
            return $primary;
        }

        return $this->getAttribute($field . '_en');
    }
}
