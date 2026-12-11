<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Feature\Helpers;

use Bjnstnkvc\MailComponents\Helpers\PlainText;
use Bjnstnkvc\MailComponents\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class PlainTextTest extends TestCase
{
    #[Test]
    #[DataProvider('markup')]
    public function it_reads_markup_as_text(string $html, string $expected): void
    {
        $this->assertSame($expected, PlainText::from($html));
    }

    #[Test]
    public function it_leaves_the_error_handling_of_the_app_alone(): void
    {
        $errors = libxml_use_internal_errors(false);

        PlainText::from('<unknown>Lorem</wrong>');

        $this->assertFalse(libxml_use_internal_errors($errors));
        $this->assertSame([], libxml_get_errors());
    }

    /**
     * Markup and the text it reads as.
     *
     * @return array<string, array{string, string}>
     */
    public static function markup(): array
    {
        return [
            'nothing' => ['', ''],
            'text' => ['Lorem ipsum', 'Lorem ipsum'],
            'letters outside of ascii' => ['<p>Zażółć — 日本 🎉</p>', 'Zażółć — 日本 🎉'],
            'entities' => ['<p>Lorem &amp; ipsum &lt;b&gt; &copy;</p>', 'Lorem & ipsum <b> ©'],
            'spaces and line breaks in the markup' => ["<p>\n    Lorem\n    ipsum&nbsp; dolor\n</p>", 'Lorem ipsum dolor'],
            'spaces around inline elements' => ['Lorem<b> ipsum </b> dolor<i>em</i>', 'Lorem ipsum dolorem'],
            'paragraphs' => ['<h1>Lorem</h1> <p>Ipsum</p><p> </p><p>Dolor</p> sit', "Lorem\n\nIpsum\n\nDolor\n\nsit"],
            'lines' => ['<div>Lorem</div> <div> </div> <div>Ipsum</div>Dolor', "Lorem\nIpsum\nDolor"],
            'line breaks' => ['Lorem <br> ipsum<br><br>dolor', "Lorem\nipsum\n\ndolor"],
            'line break before a line' => ['<div>Lorem</div><br><div>Ipsum</div>', "Lorem\n\nIpsum"],
            'separator' => ['Lorem<hr>Ipsum', "Lorem\n\n---\n\nIpsum"],
            'image' => ['<p>Lorem <img src="a.png" alt="Freddie"> <img src="b.png"></p>', 'Lorem Freddie'],
            'code' => ["<pre>if (true) {\n    return;\n}</pre>", "if (true) {\n    return;\n}"],
            'quote' => ['<blockquote><p>Lorem</p><p>Ipsum</p></blockquote>', "> Lorem\n>\n> Ipsum"],
            'list' => ['<ul> <li>Lorem</li> <li></li> <li><p>Ipsum</p><p>Dolor</p></li> </ul>', "- Lorem\n- Ipsum\n  Dolor"],
            'numbered list' => ['<ol start="9"><li>Lorem</li><li>Ipsum<ul><li>Dolor</li></ul></li></ol>', "9. Lorem\n10. Ipsum\n    - Dolor"],
            'link' => ['Read <a href="https://example.com"> the docs </a>first', 'Read the docs (https://example.com) first'],
            'link showing its address' => ['<a href="https://example.com">https://example.com</a>', 'https://example.com'],
            'link without text' => ['<a href="https://example.com"><img src="a.png"></a>', 'https://example.com'],
            'link without an address' => ['<a>Lorem</a> <a href="#top">ipsum</a>', 'Lorem ipsum'],
            'link to an email address' => ['<a href="mailto:john@example.com?subject=Hi">john@example.com</a>', 'john@example.com'],
            'link to a phone number' => ['<a href="tel:15550100">Call us</a>', 'Call us (15550100)'],
            'table of data' => ['<table><thead><tr><th>Name</th> <th>Country</th></tr></thead> <tr><td>John</td><td></td><td>Italy</td></tr></table>', "Name | Country\nJohn | Italy"],
            'table laying out the email' => ['<table role="presentation"><tr><td>Lorem</td><td>Ipsum</td></tr><tr><td>&nbsp;</td></tr></table>', "Lorem\n\nIpsum"],
            'table holding sections' => ['<table><tr><td><p>Lorem</p><p>Ipsum</p></td><td>Dolor</td></tr></table>', "Lorem\n\nIpsum\n\nDolor"],
            'hidden elements' => ['<title>Lorem</title><style>a {}</style><script>b()</script><!-- c --><p hidden>d</p><div style="display:none">e</div>Ipsum', 'Ipsum'],
        ];
    }
}
