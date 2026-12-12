@use('Bjnstnkvc\MailComponents\Components\Layout\View\Components\Layout')
@use('Bjnstnkvc\MailComponents\Helpers\Theme')

@php($layout = Layout::resolve([]))
@php($inherit = ['.header', '.header a', '.content-cell', '.panel-item', 'div.table td', 'div.table th', '.inner-body .subcopy td', '.footer a'])

@if($layout->font)
    <!--[if !mso]><!-->
    @if(Str::contains($layout->font, '<link'))
        {!! $layout->font !!}
    @else
        <link href="{{ $layout->font }}" rel="stylesheet">
    @endif
    <!--<![endif]-->
@endif

@if($dark)
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <style>
        :root {
            color-scheme: light dark;
            supported-color-schemes: light dark;
        }

        @media (prefers-color-scheme: dark) {
            {{ implode(', ', $inherit) }} { color: inherit !important; }
            @foreach($dark as $selector => $styles)
                {{ $selector }} { @foreach($styles as $property => $value){{ $property }}: {{ $value }} !important; @endforeach}
            @endforeach
        }

        {{-- Outlook on the web darkens colors without a dark version on its own. --}}
        [data-ogsc] {{ implode(', [data-ogsc] ', $inherit) }} { color: inherit !important; }
        @foreach($dark as $selector => $styles)
            @continue(($styles['color-scheme'] ?? 'dark') === 'light')
            @isset($styles['color'])
                [data-ogsc] {{ $selector }} { color: {{ $styles['color'] }} !important; }
            @endisset
            @isset($styles['background-color'])
                [data-ogsb] {{ $selector }} { background-color: {{ $styles['background-color'] }} !important; }
            @endisset
            @isset($styles['border-color'])
                [data-ogsb] {{ $selector }} { border-color: {{ $styles['border-color'] }} !important; }
            @endisset
        @endforeach
    </style>
@endif

@if(Theme::replacesFont($layout->fontFamily))
    <!--[if mso]>
    <style>
        td, th, a {
            font-family: {{ Theme::outlookFont($layout->fontFamily) }}, sans-serif !important;
        }
    </style>
    <![endif]-->
@endif
