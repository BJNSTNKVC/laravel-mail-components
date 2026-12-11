@use('Bjnstnkvc\MailComponents\Helpers\Translation')

<table
    {{ $attributes->merge([
        'class' => 'header',
        'style' => 'width: 100%; table-layout: fixed;',
    ]) }}
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
>
    <tr>
        <td
            align="center"
            valign="top"
        >
            @if($showLogo)
                <x-mail-components::spacer />

                <x-mail-components::content>
                    <a
                        class="header__link"
                        @if($appUrl) href="{!! e($appUrl, false) !!}" @endif
                        style="color: inherit; font-size: 20px; font-weight: 700; text-decoration: none;"
                    >
                        @if($logo)
                            <img
                                class="logo"
                                src="{!! e($logo, false) !!}"
                                alt="{{ Translation::line('header.logo', ['app' => config('app.name')]) }}"
                                width="{{ $width }}"
                                height="{{ $height }}"
                                border="0"
                                style="display: block; width: {{ $width }}px; max-width: 100%; height: auto; margin: 0 auto; border: 0;"
                            >
                        @else
                            {{ config('app.name') }}
                        @endif
                    </a>
                </x-mail-components::content>

                <x-mail-components::spacer />
            @endif

            @if($slot->hasActualContent())
                @unless($showLogo)
                    <x-mail-components::spacer />
                @endunless

                <x-mail-components::content>
                    {{ $slot }}
                </x-mail-components::content>

                <x-mail-components::spacer />
            @endif
        </td>
    </tr>
</table>
