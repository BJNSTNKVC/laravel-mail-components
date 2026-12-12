<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Image\Tests\Unit;

use Bjnstnkvc\MailComponents\Components\Image\View\Components\Image;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ImageTest extends TestCase
{
    #[Test]
    public function it_takes_its_settings_from_the_config(): void
    {
        config(['mail_components.image' => [
            'width' => 300,
            'is_responsive' => true,
            'as_section' => false,
        ]]);

        $image = Image::resolve(['src' => 'https://example.com/image.png']);

        $this->assertSame([300, null, true, false], [$image->width, $image->height, $image->isResponsive, $image->asSection]);
    }

    #[Test]
    public function it_has_defaults_without_settings_of_its_own(): void
    {
        config(['mail_components.image' => []]);

        $image = Image::resolve(['src' => 'https://example.com/image.png']);

        $this->assertSame([null, 568, null, false, true], [$image->alt, $image->width, $image->height, $image->isResponsive, $image->asSection]);
    }

    #[Test]
    public function it_prefers_its_own_settings_over_the_config(): void
    {
        config(['mail_components.image' => [
            'width' => 300,
            'is_responsive' => false,
            'as_section' => true,
        ]]);

        $image = Image::resolve(['src' => 'https://example.com/image.png', 'alt' => 'Freddie', 'width' => 200, 'height' => 100, 'isResponsive' => true, 'asSection' => false]);

        $this->assertSame(
            ['https://example.com/image.png', 'Freddie', 200, 100, true, false],
            [$image->src, $image->alt, $image->width, $image->height, $image->isResponsive, $image->asSection],
        );
    }

    #[Test]
    #[DataProvider('sizes')]
    public function it_fits_the_email(?int $width, ?int $height, bool $asSection, int $expectedWidth, ?int $expectedHeight): void
    {
        $image = Image::resolve(['src' => 'https://example.com/image.png', 'width' => $width, 'height' => $height, 'asSection' => $asSection]);

        $this->assertSame([$expectedWidth, $expectedHeight], [$image->width, $image->height]);
    }

    #[Test]
    #[DataProvider('configWidths')]
    public function it_takes_its_width_from_the_config(int $config, int $expected): void
    {
        config(['mail_components.image.width' => $config]);

        $this->assertSame($expected, Image::resolve(['src' => 'https://example.com/image.png'])->width);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_is_responsive_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['mail_components.image.is_responsive' => $config]);

        $this->assertSame($expected, Image::resolve(['src' => 'https://example.com/image.png', 'isResponsive' => $given])->isResponsive);
    }

    #[Test]
    #[DataProvider('switches')]
    public function it_reads_the_as_section_switch(bool|string|null $given, bool $config, bool $expected): void
    {
        config(['mail_components.image.as_section' => $config]);

        $this->assertSame($expected, Image::resolve(['src' => 'https://example.com/image.png', 'asSection' => $given])->asSection);
    }

    #[Test]
    public function it_renders_the_image_view(): void
    {
        $this->assertSame('mail-components::image', Image::resolve(['src' => 'https://example.com/image.png'])->render()->name());
    }

    /**
     * Sizes given, inside a section or not, with the size rendered.
     *
     * @return array<string, array{?int, ?int, bool, int, ?int}>
     */
    public static function sizes(): array
    {
        return [
            'its own' => [300, 200, true, 300, 200],
            'only a width' => [300, null, true, 300, null],
            'none in a section' => [null, null, true, 568, null],
            'none outside a section' => [null, null, false, 600, null],
            'only a height' => [null, 300, false, 600, 300],
            'zero' => [0, 0, true, 568, null],
            'width of the email in a section' => [600, 300, true, 568, 284],
            'wider than the email in a section' => [1200, 100, true, 568, 47],
            'wider than the email outside a section' => [1200, 300, false, 600, 150],
        ];
    }

    /**
     * Widths in the config with the width rendered in a section.
     *
     * @return array<string, array{int, int}>
     */
    public static function configWidths(): array
    {
        return [
            'narrower than the section' => [400, 400],
            'wider than the section' => [800, 568],
            'zero' => [0, 568],
        ];
    }

    /**
     * Switches given and in the config, with the one used.
     *
     * @return array<string, array{bool|string|null, bool, bool}>
     */
    public static function switches(): array
    {
        return [
            'nothing given, on in the config' => [null, true, true],
            'nothing given, off in the config' => [null, false, false],
            'bound false' => [false, true, false],
            'bound true' => [true, false, true],
            'the text false' => ['false', true, false],
            'the text true' => ['true', false, true],
        ];
    }
}
