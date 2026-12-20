<?php

namespace App\Enums\Concerns;

/**
 * Helper bersama untuk enum yang memiliki label().
 * getLabel() memenuhi kontrak Filament HasLabel, sehingga Select/TextColumn
 * di panel admin otomatis memakai label Indonesia.
 */
trait HasOptions
{
    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** @return array<string, string> value => label, untuk select/filter. */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    public function getLabel(): ?string
    {
        return $this->label();
    }
}
