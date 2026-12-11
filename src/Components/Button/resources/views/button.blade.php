@use('Bjnstnkvc\MailComponents\Helpers\Theme')
@aware(['fontFamily' => config('mail_components.theme.font'), 'heroImage' => false])

@php($label = $slot->hasActualContent() ? (string) $slot : e($title, false))

<table
    role="presentation"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="border-collapse: separate;"
>
    <tr>
        {{-- Classic Outlook can't show a shape inside another, such as the one behind a Hero's image. --}}
        @unless($heroImage)
            <!--[if mso]>
            <td align="center" valign="middle">
            <v:roundrect
                xmlns:v="urn:schemas-microsoft-com:vml"
                xmlns:w="urn:schemas-microsoft-com:office:word"
                href="{!! e($url, false) !!}"
                arcsize="{{ $arc }}%"
                @if($background === 'transparent') filled="false" @else fillcolor="{{ Theme::hex($background) }}" @endif
                @if($border === 'transparent') stroked="false" @else strokecolor="{{ Theme::hex($border) }}" @endif
                strokeweight="2px"
                style="width: {{ $width + 2 }}px; height: {{ $height + 2 }}px; v-text-anchor: middle;"
            >
            <w:anchorlock/>
            <center style="font-family: {{ Theme::outlookFont($fontFamily) }}, sans-serif; font-size: 16px; font-weight: bold; color: {{ Theme::hex($text) }};">
                {!! str_replace('-->', '--&gt;', preg_replace('/<!--.*?-->/s', '', $label)) !!}
            </center>
            </v:roundrect>
            </td>
            <![endif]-->
            <!--[if !mso]><!-->
        @endunless
        <td
            @if($dark) class="{{ $dark }}" @endif
            align="center"
            valign="middle"
            width="{{ $width }}"
            height="{{ $height }}"
            @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
            style="width: {{ $width }}px; height: {{ $height }}px; background-color: {{ $background }}; border: 2px solid {{ $border }}; border-radius: {{ $radius }}px;"
        >
            <a
                {{ $attributes->merge([
                    'class' => trim((Str::contains($color, ['#', '(']) ? 'button' : "button btn-$color")." $darkText"),
                    'style' => 'display: block; padding: '.max(0, ($height - 24) / 2)."px 10px; font-family: $fontFamily, sans-serif; font-size: 16px; font-weight: 700; line-height: 24px; color: $text; text-decoration: none; word-break: normal;",
                    'rel' => 'noopener',
                    'target' => '_blank',
                ]) }}
                href="{!! e($url, false) !!}"
            >
                {!! $label !!}
            </a>
        </td>
        @unless($heroImage)
            <!--<![endif]-->
        @endunless
    </tr>
</table>
