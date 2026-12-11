<tr>
    <td align="center" valign="top">
        <table class="wrapper" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="{{ $background }}">
            @if(Str::contains($spacing, 'top'))
                <x-mail-components::new-line />
            @endif
            <tr>
                <td align="center" valign="top">
                    <table {{ $attributes->merge(['class' => "container grid grid-col-$columns"]) }} width="600" cellpadding="0" cellspacing="0" border="0">
                        <tr>
                            <td {{ $one ? $one->attributes->merge(['class' => "mobile"]) : null }} align="center" valign="top">
                                {{ $one ?: $slot }}
                            </td>
                            @if ($columns >= 2)
                                <td {{ $two->attributes->merge(['class' => "mobile"]) }} align="center" valign="top">
                                    {{ $two }}
                                </td>
                            @endif
                            @if ($columns >= 3)
                                <td {{ $three->attributes->merge(['class' => "mobile"]) }} align="center" valign="top">
                                    {{ $three }}
                                </td>
                            @endif
                            @if ($columns >= 4)
                                <td {{ $four->attributes->merge(['class' => "mobile"]) }} align="center" valign="top">
                                    {{ $four }}
                                </td>
                            @endisset
                        </tr>
                    </table>
                </td>
            </tr>
            @if(Str::contains($spacing, 'bottom'))
                <x-mail-components::new-line />
            @endif
        </table>
    </td>
</tr>
