<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Fixtures;

use Bjnstnkvc\MailComponents\Components\Button\View\Components\Button;
use Override;

class CopiedButton extends Button
{
    /**
     * Markup the app gave its copy.
     */
    #[Override]
    public function render(): string
    {
        return 'Copied button: {{ $title }}';
    }
}
