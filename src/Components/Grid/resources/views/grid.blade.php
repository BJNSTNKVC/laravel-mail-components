@use('Bjnstnkvc\MailComponents\Helpers\Theme')
@aware(['fontFamily' => config('mail_components.theme.font')])

@php($slots = array_slice([$one ?: $slot, $two, $three, $four], 0, max(1, (int) $columns)))
@php($width = round(100 / count($slots), 2).'%')

<table
    {{ $attributes->merge([
        'class' => trim("grid grid-col-$columns $dark"),
        'style' => "width: 100%; table-layout: fixed; background-color: $background; font-size: 16px;",
    ]) }}
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
>
    @if(Str::contains($spacing, 'top'))
        <tr>
            <td>
                <x-mail-components::new-line />
            </td>
        </tr>
    @endif
    <tr>
        <td align="center" valign="top">
            <table
                role="presentation"
                width="100%"
                cellpadding="0"
                cellspacing="0"
                border="0"
                style="width: 100%; table-layout: fixed;"
            >
                <tr>
                    @foreach($slots as $column)
                        <td
                            {{ $column->attributes->merge([
                                'class' => 'grid__column',
                                'style' => "width: $width; padding: 0 8px; font-family: $fontFamily, sans-serif; line-height: 1.6;",
                            ]) }}
                            width="{{ $width }}"
                            align="center"
                            valign="top"
                        >
                            {{ $column }}
                        </td>
                    @endforeach
                </tr>
            </table>
        </td>
    </tr>
    @if(Str::contains($spacing, 'bottom'))
        <tr>
            <td>
                <x-mail-components::new-line />
            </td>
        </tr>
    @endif
</table>
