@use('Bjnstnkvc\MailComponents\Helpers\Theme')
@aware(['fontFamily' => config('mail_components.theme.font')])

@php($cells = array_slice([$one->hasActualContent() ? $one : $slot, $two, $three, $four], 0, $columns))
@php($width = round(100 / $columns, 2).'%')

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
            <td
                class="grid__space"
                colspan="{{ $columns }}"
            >
                <x-mail-components::spacer />
            </td>
        </tr>
    @endif
    <tr>
        @foreach($cells as $column)
            <td
                {{ $column->attributes->merge([
                    'class' => 'grid__column',
                    'style' => "width: $width; padding: 0 8px; font-family: $fontFamily, sans-serif; line-height: 1.6; word-break: break-word;",
                    'width' => $width,
                    'align' => 'center',
                    'valign' => 'top',
                ]) }}
            >
                {{ $column }}
            </td>
        @endforeach
    </tr>
    @if(Str::contains($spacing, 'bottom'))
        <tr>
            <td
                class="grid__space"
                colspan="{{ $columns }}"
            >
                <x-mail-components::spacer />
            </td>
        </tr>
    @endif
</table>
