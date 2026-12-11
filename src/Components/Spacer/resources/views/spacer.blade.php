@use('Bjnstnkvc\MailComponents\Helpers\Theme')

<table
    {{ $attributes->merge(['style' => 'width: 100%;']) }}
    role="presentation"
    aria-hidden="true"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
>
    <tr>
        <td
            @if($dark) class="{{ $dark }}" @endif
            height="{{ $height }}"
            @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
            style="height: {{ $height }}px; background-color: {{ $background }}; mso-line-height-rule: exactly; font-size: {{ $height }}px; line-height: {{ $height }}px;"
        >&nbsp;</td>
    </tr>
</table>
