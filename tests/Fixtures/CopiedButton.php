<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Fixtures;

use Illuminate\View\Component;

class CopiedButton extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        /** Label of the button. */
        public readonly ?string $title = null,
    ) {}

    /**
     * Markup the app gave its copy.
     */
    public function render(): string
    {
        return 'Copied button: {{ $title }}';
    }
}
