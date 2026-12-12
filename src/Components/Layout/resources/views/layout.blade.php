@use('Bjnstnkvc\MailComponents\Helpers\PlainTextPart')
@use('Bjnstnkvc\MailComponents\Helpers\Theme')

@php($palette = Theme::palette())
@php($used = Theme::used("$dark $darkText $slot"))
@php($outlookFont = Theme::outlookFont($fontFamily))

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html
    lang="{{ $lang }}"
    dir="{{ $dir }}"
    xmlns:v="urn:schemas-microsoft-com:vml"
    xmlns:o="urn:schemas-microsoft-com:office:office"
>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        {!! PlainTextPart::MARK !!}
        @if($palette)
            <meta name="color-scheme" content="light dark">
            <meta name="supported-color-schemes" content="light dark">
        @endif

        <!-- Email Title -->
        <title>{{ $title }}</title>

        <!-- Email Fonts -->
        @if($font)
            <!--[if !mso]><!-->
            @if(Str::contains($font, '<link'))
                {!! $font !!}
            @else
                <link href="{{ $font }}" rel="stylesheet">
            @endif
            <!--<![endif]-->
        @endif

        {{ $head }}

        <!-- Email Enhancements -->
        <style type="text/css">
            body, table, td, a {
                -webkit-text-size-adjust: 100%;
                -ms-text-size-adjust: 100%;
            }

            table, td {
                mso-table-lspace: 0pt;
                mso-table-rspace: 0pt;
            }

            img {
                -ms-interpolation-mode: bicubic;
            }

            @media all and (max-width: 575px) {
                .grid__column, .grid__space {
                    display: block !important;
                    box-sizing: border-box !important;
                    width: 100% !important;
                }

                .grid__column + .grid__column {
                    padding-top: 16px !important;
                }

                .hero__container {
                    width: 100% !important;
                }

                .img--responsive {
                    width: 100% !important;
                    height: auto !important;
                }
            }

            @media all and (min-width: 414px) and (max-width: 575px) {
                .grid-col-4 .grid__column {
                    display: inline-block !important;
                    width: 49% !important;
                    padding-top: 8px !important;
                    padding-bottom: 8px !important;
                }
            }

            @if($palette)
                :root {
                    color-scheme: light dark;
                    supported-color-schemes: light dark;
                }

                @media (prefers-color-scheme: dark) {
                    .hero--image { background-color: {{ $background === 'transparent' ? '#ffffff' : $background }} !important; }
                    .dark-keep { color: {{ $color }} !important; color-scheme: light; }
                    @foreach($used['bg'] as $name => $value)
                        .dark-bg-{{ $name }} { background-color: {{ $value }} !important; color: {{ $palette["$name-text"] ?? $palette['text'] ?? $color }} !important; color-scheme: dark; }
                    @endforeach
                    @foreach($used['text'] as $name => $value)
                        .dark-text-{{ $name }} { color: {{ $value }} !important; }
                    @endforeach
                    @foreach($used['border'] as $name => $value)
                        .dark-border-{{ $name }} { border-color: {{ $value }} !important; }
                    @endforeach
                }

                @foreach($used['bg'] as $name => $value)
                    [data-ogsb] .dark-bg-{{ $name }} { background-color: {{ $value }} !important; }
                    [data-ogsc] .dark-bg-{{ $name }} { color: {{ $palette["$name-text"] ?? $palette['text'] ?? $color }} !important; }
                @endforeach
                @foreach($used['text'] as $name => $value)
                    [data-ogsc] .dark-text-{{ $name }} { color: {{ $value }} !important; }
                @endforeach
                @foreach($used['border'] as $name => $value)
                    [data-ogsb] .dark-border-{{ $name }} { border-color: {{ $value }} !important; }
                @endforeach
                [data-ogsb] .hero--image { background-color: {{ $background === 'transparent' ? '#ffffff' : $background }} !important; }
                [data-ogsc] .hero--image { color: {{ $color }} !important; }
            @endif
        </style>

        <!-- Classic Outlook -->
        <!--[if mso]>
        <xml>
            <o:OfficeDocumentSettings>
                <o:AllowPNG/>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
        <style type="text/css">
            table {
                font-family: {{ $outlookFont }}, sans-serif;
                font-size: 16px;
                color: {{ Theme::hex($color) }};
            }

            .header__link, .footer__link, .notification__link {
                color: {{ Theme::hex($color) }} !important;
            }

            @if(Theme::replacesFont($fontFamily))
                td, th, a {
                    font-family: {{ $outlookFont }}, sans-serif !important;
                }
            @endif
        </style>
        <![endif]-->
    </head>
    <body
        @if($dark) class="{{ $dark }}" @endif
        @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
        style="margin: 0; padding: 0; background-color: {{ $background }}; color: {{ $color }};"
    >
        @if($preview)
            {{-- The invisible characters keep the content out of a short preview. --}}
            <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all;">
                {{ $preview }}{!! str_repeat(' &#847;&zwnj;&nbsp;', max(0, 150 - Str::length($preview))) !!}
            </div>
        @endif

        {{-- Webmail drops the html tag, so the language goes on the content too. --}}
        <div
            role="article"
            aria-label="{{ $title }}"
            lang="{{ $lang }}"
            dir="{{ $dir }}"
        >
            <table
                @if($dark) class="{{ $dark }}" @endif
                role="presentation"
                width="100%"
                cellpadding="0"
                cellspacing="0"
                border="0"
                @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
                style="width: 100%; background-color: {{ $background }};"
            >
                <tr>
                    <td align="center" valign="top">
                        <!--[if mso]>
                        <table
                            role="presentation"
                            align="center"
                            width="600"
                            cellpadding="0"
                            cellspacing="0"
                            border="0"
                        >
                        <tr>
                        <td>
                        <![endif]-->
                        <table
                            {{ $attributes->merge([
                                'class' => 'wrapper',
                                'style' => 'width: 100%; max-width: 600px; table-layout: fixed;',
                            ]) }}
                            role="presentation"
                            width="600"
                            cellpadding="0"
                            cellspacing="0"
                            border="0"
                        >
                            <tr>
                                <td
                                    @if($darkText) class="{{ $darkText }}" @endif
                                    align="center"
                                    valign="top"
                                    style="font-family: {{ $fontFamily }}, sans-serif; font-size: 16px; line-height: 1.6; color: {{ $color }};"
                                >
                                    {{ $slot }}
                                </td>
                            </tr>
                        </table>
                        <!--[if mso]>
                        </td>
                        </tr>
                        </table>
                        <![endif]-->
                    </td>
                </tr>
            </table>
        </div>
    </body>
</html>
