<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Helpers;

class Theme
{
    /**
     * Color behind a theme color name, or the color itself.
     */
    public static function color(mixed $color): string
    {
        /** @var string|null $color */
        $themed = config('mail_components.theme.'.$color);

        return is_string($themed) ? $themed : (string) $color;
    }
}
