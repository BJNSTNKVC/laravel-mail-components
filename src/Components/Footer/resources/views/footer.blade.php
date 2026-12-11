@if($show)
    <table
        class="footer"
        role="presentation"
        width="100%"
        cellpadding="0"
        cellspacing="0"
        border="0"
        style="width: 100%; table-layout: fixed;"
    >
        <tr>
            <td align="center" valign="top">
                <x-mail-components::new-line />

                @if($slot != '')
                    <x-mail-components::content>
                        {{ $slot }}
                    </x-mail-components::content>

                    <x-mail-components::new-line />
                @endif

                @if($email)
                    <x-mail-components::content>
                        <a
                            href="mailto:{{ $email }}"
                            style="color: inherit; text-decoration: none;"
                        >{{ $email }}</a>
                    </x-mail-components::content>
                @endif

                @if($address || $city || $zip || $state || $phone)
                    <x-mail-components::content>
                        <a
                            href="{{ $mapUrl }}"
                            style="color: inherit; text-decoration: none;"
                        >{{ $fullAddress }}</a>

                        @if($phone)
                            @if($address || $city || $zip || $state)
                                •
                            @endif
                            <a
                                href="tel:{{ preg_replace('/[^[:digit:]]/', '', $phone) }}"
                                style="color: inherit; text-decoration: none;"
                            >{{ $phone }}</a>
                        @endif
                    </x-mail-components::content>
                @endif

                @if($showCopyright)
                    <x-mail-components::new-line />

                    <x-mail-components::content>
                        Copyright © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </x-mail-components::content>
                @endif

                <x-mail-components::new-line />
            </td>
        </tr>
    </table>
@endif
