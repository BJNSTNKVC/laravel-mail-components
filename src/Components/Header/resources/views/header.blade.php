@use('Bjnstnkvc\MailComponents\Helpers\Translation')

<table
    class="header"
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="width: 100%; table-layout: fixed;"
>
    <tr>
        <td align="center" valign="top">
            @if($showLogo && $logo != '')
                <x-mail-components::new-line />

                <x-mail-components::content>
                    <a
                        href="{{ $appUrl }}"
                        style="color: inherit; text-decoration: none;"
                    >
                        <img
                            class="logo"
                            src="{{ $logo }}"
                            alt="{{ Translation::line('header.logo', ['app' => config('app.name')]) }}"
                            width="{{ $width }}"
                            height="{{ $height }}"
                            border="0"
                            style="display: block; max-width: 100%; border: 0;"
                        >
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
        </td>
    </tr>
</table>
