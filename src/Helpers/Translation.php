<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

use Illuminate\Support\Facades\Lang;

class Translation
{
    /**
     * Component text in the app's language, or else in English.
     *
     * @param  array<string, mixed>  $replace
     */
    public static function line(string $key, array $replace = []): string
    {
        $key = 'mail-components::'.$key;

        /** @var string $line */
        $line = Lang::get($key, $replace, Lang::has($key) ? null : 'en');

        return $line;
    }
}
