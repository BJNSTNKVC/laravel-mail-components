<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <!-- Email Title -->
        <title>{{ $title }}</title>

        <!-- Email Fonts -->
        @if(Str::contains($font, '<link'))
            {{ $font }}
        @elseif($font)
            <link href="{{ $font }}" rel="stylesheet">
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
                .grid__column {
                    display: block !important;
                    box-sizing: border-box !important;
                    width: 100% !important;
                }

                .grid__column + .grid__column {
                    padding-top: 16px !important;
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
        </style>
    </head>
    <body
        bgcolor="{{ $background }}"
        style="margin: 0; padding: 0; background-color: {{ $background }}; color: {{ $color }};"
    >
        <table
            role="presentation"
            width="100%"
            cellpadding="0"
            cellspacing="0"
            border="0"
            bgcolor="{{ $background }}"
            style="width: 100%; background-color: {{ $background }};"
        >
            <tr>
                <td align="center" valign="top">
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
                                align="center"
                                valign="top"
                                style="font-family: {{ $fontFamily }}, sans-serif; font-size: 16px; line-height: 1.6; color: {{ $color }};"
                            >
                                {{ $slot }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
