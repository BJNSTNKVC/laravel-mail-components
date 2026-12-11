<tr>
    <td align="center" valign="top">
        <table class="header" width="100%" cellpadding="0" cellspacing="0" border="0">

            @if($showLogo && $logo != '')
                <x-mail-components::new-line />

                <x-mail-components::content>
                    <a href="{{ $appUrl }}">
                        <img class="logo" src="{{ $logo }}" alt="{{ config('app.name') }} logo" width="{{ $width }}" height="{{ $height }}" />
                    </a>
                </x-mail-components::content>

                <x-mail-components::new-line />
            @endif

            @if($slot != '')
                @unless($showLogo)
                    <x-mail-components::new-line />
                @endunless

                <x-mail-components::content>
                    {{ $slot }}
                </x-mail-components::content>

                <x-mail-components::new-line />
            @endif

        </table>
    </td>
</tr>
