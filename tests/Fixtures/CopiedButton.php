<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Fixtures;

use Illuminate\View\Component;

class CopiedButton extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  string|null  $title  Label of the button.
     */
    public function __construct(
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
