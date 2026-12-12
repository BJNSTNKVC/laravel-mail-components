@use('Bjnstnkvc\MailComponents\Helpers\Theme')
@aware(['fontFamily' => config('mail_components.theme.font')])

@php($behind = Theme::color(config('mail_components.layout.background')))
@php($image = str_replace([' ', '"', "'", '(', ')'], ['%20', '%22', '%27', '%28', '%29'], $background))

<table
    {{ $attributes->merge([
        'class' => trim('hero'.($heroImage ? ' hero--image' : '')." $dark"),
        'style' => "width: 100%; table-layout: fixed; height: {$height}px; "
            .($heroImage ? "background-image: url($image); background-position: center; background-size: cover; background-repeat: no-repeat;" : "background-color: $background;")
            .' font-size: 16px;',
    ]) }}
    role="presentation"
    width="100%"
    height="{{ $height }}"
    cellpadding="0"
    cellspacing="0"
    border="0"
    @if($heroImage)
        background="{{ $background }}"
    @elseif($background !== 'transparent')
        bgcolor="{{ Theme::hex($background) }}"
    @endif
>
    <tr>
        <td
            align="center"
            valign="middle"
            height="{{ $height }}"
        >
            @if($heroImage)
                {{-- Classic Outlook shows background images only in a shape, always as wide as the email. --}}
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

            <x-mail-components::spacer />

            <table
                class="{{ trim("hero__container $darkText") }}"
                role="presentation"
                width="75%"
                cellpadding="0"
                cellspacing="0"
                border="0"
                style="width: 75%;{{ $color ? " color: $color;" : '' }}"
            >
                @if(filled($title))
                    <tr>
                        <td
                            class="hero__title"
                            align="center"
                            style="padding: 0 16px; font-family: {{ $fontFamily }}, sans-serif; line-height: 1.6; word-break: break-word;"
                        >
                            @if(is_string($title))
                                <h1 style="margin: 0; font-size: 32px; font-weight: 700; line-height: 1.25;">{!! e($title, false) !!}</h1>
                            @else
                                {{ $title }}
                            @endif
                        </td>
                    </tr>
                @endif

                @if(filled($subtitle))
                    @if(filled($title))
                        <tr>
                            <td>
                                <x-mail-components::spacer />
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td
                            class="hero__subtitle"
                            align="center"
                            style="padding: 0 16px; font-family: {{ $fontFamily }}, sans-serif; line-height: 1.6; word-break: break-word;"
                        >
                            @if(is_string($subtitle))
                                <p style="margin: 0;">{!! e($subtitle, false) !!}</p>
                            @else
                                {{ $subtitle }}
                            @endif
                        </td>
                    </tr>
                @endif

                @if(filled($button))
                    @if(filled($title) || filled($subtitle))
                        <tr>
                            <td>
                                <x-mail-components::spacer />
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td
                            class="hero__button"
                            align="center"
                            style="padding: 0 16px; font-family: {{ $fontFamily }}, sans-serif; line-height: 1.6;"
                        >
                            @if(is_string($button))
                                <x-mail-components::button
                                    :title="$button"
                                    :url="$buttonUrl"
                                />
                            @else
                                {{ $button }}
                            @endif
                        </td>
                    </tr>
                @endif
            </table>

            <x-mail-components::spacer />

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
