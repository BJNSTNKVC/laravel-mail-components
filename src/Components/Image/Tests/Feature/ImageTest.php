<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Image\Tests\Feature;

use Bjnstnkvc\MailComponents\Tests\Concerns\SendsEmails;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ImageTest extends TestCase
{
    use SendsEmails;

    #[Test]
    public function it_renders_an_image(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" alt="Lorem ipsum" />')
            ->assertSee('src="https://example.com/image.png"', false)
            ->assertSee('alt="Lorem ipsum"', false)
            ->assertSee('class="img"', false)
            ->assertSee('max-width: 100%; height: auto;', false);
    }

    #[Test]
    public function it_renders_a_custom_size(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" width="300" height="200" />')
            ->assertSeeInOrder(['width="300"', 'height="200"'], false);
    }

    #[Test]
    public function it_leaves_out_a_size_that_is_not_set(): void
    {
        $this->blade('<x-email::image src="https://example.com/image.png" width="300" as-section="false" />')
            ->assertSee('width="300"', false)
            ->assertDontSee('height=', false);

        $this->blade('<x-email::image src="https://example.com/image.png" as-section="false" />')
            ->assertSee('width="600"', false)
            ->assertDontSee('"auto"', false);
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

    #[Test]
    public function it_renders_its_description_as_text(): void
    {
        $this->assertSame("Lorem\n\nFreddie\n\nipsum", $this->text('Lorem <x-email::image src="https://example.com/image.png" alt="Freddie" /> ipsum'));
        $this->assertSame('', $this->text('<x-email::image src="https://example.com/image.png" />'));
    }

    #[Test]
    public function it_renders_its_description_inside_the_text_around_it(): void
    {
        config(['mail_components.image.as_section' => false]);

        $this->assertSame('Lorem Freddie ipsum', $this->text('Lorem <x-email::image src="https://example.com/image.png" alt="Freddie" /> ipsum'));
    }
}
