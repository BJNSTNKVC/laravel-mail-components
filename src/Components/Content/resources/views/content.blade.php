@use('Bjnstnkvc\MailComponents\Helpers\Theme')
@aware(['fontFamily' => config('mail_components.theme.font')])

<table
    {{ $attributes->merge([
        'class' => trim("content $dark"),
        'style' => "width: 100%; table-layout: fixed; background-color: $background; font-size: 16px;",
    ]) }}
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
>
    <tr>
        <td
            class="content__body"
            align="center"
            valign="top"
            style="padding: 8px 16px; font-family: {{ $fontFamily }}, sans-serif; line-height: 1.6; word-break: break-word;"
        >
            {{ $slot }}
        </td>
    </tr>
</table>
