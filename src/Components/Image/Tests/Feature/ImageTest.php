<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Image\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ImageTest extends TestCase
{
    #[Test]
    public function it_renders_an_image(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" alt="Lorem ipsum" />')
            ->assertSee('src="https://example.com/image.png"', false)
            ->assertSee('alt="Lorem ipsum"', false)
            ->assertSee('class="img"', false)
            ->assertSee('display: block; max-width: 100%;', false);
    }

    #[Test]
    public function it_renders_a_custom_size(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" width="300" height="200" />')
            ->assertSeeInOrder(['width="300"', 'height="200"'], false);
    }

    #[Test]
    public function it_renders_a_responsive_image(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" is-responsive="true" />')
            ->assertSee('class="img img--responsive"', false);
    }

    #[Test]
    public function it_renders_a_section_by_default(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" />')
            ->assertSee('class="content"', false);
    }

    #[Test]
    public function it_renders_only_the_image_outside_a_section(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" as-section="false" />')
            ->assertSee('<img', false)
            ->assertDontSee('class="content"', false);
    }
}
