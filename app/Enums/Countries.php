<?php

namespace App\Enums;

enum Countries: string
{
    case GB = 'GB';
    case US = 'US';

    case UA = 'UA';

    public function getLabel(): string
    {
        return match($this) {
            self::GB => 'Великобритания',
            self::US => 'США',
            self::UA => 'Украина',
        };
    }

    public static function getOptions(): array
    {
        return collect(self::cases())->mapWithKeys(function ($country) {
            return [$country->value => $country->getLabel()];
        })->toArray();
    }
}
