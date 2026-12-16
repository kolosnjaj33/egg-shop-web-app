<?php

namespace App\Support;

class ShopText
{
    /**
     * Shop copy lives in lang/sr.json. The admin panel locale is sr_Latn.
     */
    public static function get(string $key): string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'sr';

        return trans($key, [], $locale);
    }
}
