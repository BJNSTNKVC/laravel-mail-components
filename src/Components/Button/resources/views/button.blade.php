@aware(['fontFamily' => config('mail_components.layout.font_family')])

<table
    role="presentation"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="border-collapse: separate;"
>
    <tr>
        <td
            align="center"
            valign="middle"
            width="{{ $width }}"
            height="{{ $height }}"
            bgcolor="{{ $background }}"
            style="width: {{ $width }}px; height: {{ $height }}px; background-color: {{ $background }}; border: 2px solid {{ $border }}; border-radius: 24px;"
        >
            <a
                {{ $attributes->merge([
                    'class' => "button btn-$color",
                    'style' => 'display: block; padding: '.max(0, ((int) $height - 24) / 2)."px 10px; font-family: $fontFamily, sans-serif; font-size: 16px; font-weight: 700; line-height: 24px; color: $text; text-decoration: none;",
                ]) }}
                href="{!! $url !!}"
                rel="noopener"
                target="_blank"
            >
                {!! $slot != '' ? $slot : $title !!}
            </a>
        </td>
    </tr>
</table>
