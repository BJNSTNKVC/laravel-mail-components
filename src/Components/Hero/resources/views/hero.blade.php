@use('Bjnstnkvc\MailComponents\Helpers\Theme')
@aware(['fontFamily' => config('mail_components.theme.font')])

@php($behind = Theme::color(config('mail_components.layout.background')))

<table
    @class(['hero', 'hero--image' => $heroImage, $dark => $dark])
    role="presentation"
    width="100%"
    height="{{ $height }}"
    cellpadding="0"
    cellspacing="0"
    border="0"
    @if($heroImage)
        background="{{ $background }}"
        style="width: 100%; table-layout: fixed; height: {{ $height }}px; background-image: url('{{ $background }}'); background-position: center; background-size: cover; font-size: 16px;"
    @else
        @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
        style="width: 100%; table-layout: fixed; height: {{ $height }}px; background-color: {{ $background }}; font-size: 16px;"
    @endif
>
    <tr>
        <td
            align="center"
            valign="middle"
            height="{{ $height }}"
        >
            @if($heroImage)
                <!--[if mso]>
                <v:rect
                    xmlns:v="urn:schemas-microsoft-com:vml"
                    fill="true"
                    stroke="false"
                    style="width: 600px; height: {{ $height }}px;"
                >
                <v:fill
                    type="frame"
                    size="1,1"
                    aspect="atleast"
                    origin="0,0"
                    position="0,0"
                    src="{{ $background }}"
                    color="{{ $behind === 'transparent' ? '#ffffff' : Theme::hex($behind) }}"
                />
                <v:textbox
                    inset="0,0,0,0"
                    style="mso-fit-shape-to-text: true;"
                >
                <table
                    role="presentation"
                    width="600"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                >
                <tr>
                <td
                    align="center"
                    valign="middle"
                    height="{{ $height }}"
                >
                <![endif]-->
            @endif

            <x-mail-components::new-line />

            <table
                class="hero__container"
                role="presentation"
                width="75%"
                cellpadding="0"
                cellspacing="0"
                border="0"
                style="width: 75%;"
            >
                @isset($title)
                    <tr>
                        <td
                            class="hero__title"
                            align="center"
                            style="font-family: {{ $fontFamily }}, sans-serif; line-height: 1.6;"
                        >
                            @if(is_string($title))
                                <h1 style="margin: 0; font-size: 32px; font-weight: 700;">{!! $title !!}</h1>
                            @else
                                {!! $title !!}
                            @endif
                        </td>
                    </tr>
                @endisset

                @isset($subtitle)
                    @if($title)
                        <tr>
                            <td>
                                <x-mail-components::new-line />
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td
                            class="hero__subtitle"
                            align="center"
                            style="font-family: {{ $fontFamily }}, sans-serif; line-height: 1.6;"
                        >
                            @if(is_string($subtitle))
                                <p style="margin: 0;">{!! $subtitle !!}</p>
                            @else
                                {!! $subtitle !!}
                            @endif
                        </td>
                    </tr>
                @endisset

                @isset($button)
                    @if($title || $subtitle)
                        <tr>
                            <td>
                                <x-mail-components::new-line />
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td
                            class="hero__button"
                            align="center"
                            style="font-family: {{ $fontFamily }}, sans-serif; line-height: 1.6;"
                        >
                            @if(is_string($button))
                                <x-mail-components::button title="{!! $button !!}" url="{{ $buttonUrl }}" />
                            @else
                                {!! $button !!}
                            @endif
                        </td>
                    </tr>
                @endisset
            </table>

            <x-mail-components::new-line />

            @if($heroImage)
                <!--[if mso]>
                </td>
                </tr>
                </table>
                </v:textbox>
                </v:rect>
                <![endif]-->
            @endif
        </td>
    </tr>
</table>
