@use('Bjnstnkvc\MailComponents\Components\Content\View\Components\Content')
@use('Bjnstnkvc\MailComponents\Components\Header\View\Components\Header')
@use('Bjnstnkvc\MailComponents\Components\Layout\View\Components\Layout')
@use('Bjnstnkvc\MailComponents\Components\Subcopy\View\Components\Subcopy')
@use('Bjnstnkvc\MailComponents\Components\Table\View\Components\Table')
@use('Bjnstnkvc\MailComponents\Helpers\MarkdownTheme')
@use('Bjnstnkvc\MailComponents\Helpers\Theme')

@php($layout = Layout::resolve([]))
@php($header = Header::resolve([]))
@php($table = Table::resolve([]))

/* Page. Laravel's wrapper is the only one directly in the body, so a Layout component keeps its own background. */
body {
    margin: 0;
    padding: 0;
    background-color: {{ $layout->background }};
    color: {{ $layout->color }};
}

body > .wrapper {
    width: 100%;
    table-layout: fixed;
    background-color: {{ $layout->background }};
}

body > .wrapper .content {
    width: 100%;
    table-layout: fixed;
}

td.header, .content-cell, .panel-item, .inner-body .subcopy td {
    font-family: {!! $layout->fontFamily !!}, sans-serif;
    font-size: 16px;
    line-height: 1.6;
    color: {{ $layout->color }};
    text-align: center;
}

/* Header */
td.header {
    padding: 24px 16px;
}

td.header a {
    color: {{ $layout->color }};
    font-size: 20px;
    font-weight: 700;
    text-decoration: none;
}

td.header .logo {
    display: block;
    width: {{ $header->width }}px;
    max-width: 100%;
    height: auto;
    margin: 0 auto;
    border: 0;
}

/* Content */
.inner-body {
    width: 600px;
    table-layout: fixed;
    background-color: {{ Content::resolve([])->background }};
}

.content-cell {
    padding: 8px 16px;
    word-break: break-word;
}

.inner-body h1, .inner-body h2, .inner-body h3, .inner-body p {
    margin: 16px 0;
}

.inner-body h1 {
    font-size: 32px;
    font-weight: 700;
}

.inner-body h2 {
    font-size: 24px;
    font-weight: 700;
}

.inner-body h3 {
    font-size: 18px;
    font-weight: 700;
}

.inner-body img {
    max-width: 100%;
    border: 0;
}

.inner-body hr {
    margin: 16px 0;
    border: 0 solid {{ Theme::color('border') }};
    border-top-width: 1px;
}

.inner-body pre {
    text-align: left;
    white-space: pre-wrap;
}

/* Button */
.action {
    width: 100%;
    margin: 16px auto;
}

.action .button {
    display: inline-block;
    box-sizing: border-box;
    font-size: 16px;
    font-weight: 700;
    line-height: 24px;
    text-align: center;
    text-decoration: none;
}

/* Classic Outlook ignores padding on links, so thick borders give filled buttons their size. */
@foreach(MarkdownTheme::buttons() as $name => $button)
@php($padding = max(0, ($button->height - 24) / 2))
.action .button-{{ $name }} {
    min-width: {{ $button->width + 4 }}px;
    background-color: {{ $button->background }};
    border: 2px solid {{ $button->border }};
@if($button->background === $button->border)
    border-width: {{ $padding + 2 }}px 12px;
@else
    padding: {{ $padding }}px 10px;
@endif
    border-radius: {{ $button->radius }}px;
    color: {{ $button->text }};
}
@endforeach

/* Panel */
.panel {
    width: 100%;
    margin: 16px 0;
}

.panel-content {
    padding: 16px;
    background-color: {{ Theme::color('surface') }};
    border: 1px solid {{ Theme::color('border') }};
}

/* Table */
div.table {
    margin: 24px 0;
    overflow-x: auto;
}

div.table table {
    margin: 0 auto;
    border-collapse: separate;
    border-spacing: 0;
    background-color: {{ $table->background }};
}

div.table th, div.table td {
    padding: 8px 16px;
    font-size: 14px;
    line-height: 20px;
    white-space: nowrap;
}

div.table th {
    background-color: {{ $table->headerBackground }};
@if($table->headerColor)
    color: {{ $table->headerColor }};
@endif
    border-bottom: 2px solid {{ $table->borderColor }};
}

div.table td {
@if($table->color)
    color: {{ $table->color }};
@endif
    border-bottom: 1px solid {{ $table->borderColor }};
}

div.table td:not([align]) {
    text-align: left;
}

/* Subcopy */
.inner-body .subcopy {
    width: 100%;
    background-color: {{ Subcopy::resolve([])->background }};
}

.inner-body .subcopy td {
    padding: 24px 16px;
    font-size: 12px;
}

/* Footer */
.footer {
    width: 600px;
}

.footer .content-cell {
    padding: 24px 16px;
}

.footer a {
    color: {{ $layout->color }};
    text-decoration: none;
}

.footer p, .panel-item p, .subcopy p {
    margin: 0;
}

.footer p + p, .panel-item p + p, .subcopy p + p {
    margin-top: 16px;
}
