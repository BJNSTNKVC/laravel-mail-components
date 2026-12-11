@if($show)
    <tr>
        <td align="center" valign="top">
            <table class="footer" width="100%" cellpadding="0" cellspacing="0" border="0">
                <x-mail-components::new-line/>

                @if($slot != '')
                    <x-mail-components::content>
                        {{ $slot }}
                    </x-mail-components::content>

                    <x-mail-components::new-line/>
                @endif

                @if($email)
                    <x-mail-components::content>
                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                    </x-mail-components::content>
                @endif

                @if($address || $city || $zip || $state || $phone)
                    <x-mail-components::content>

                        <a href="{{ $mapUrl }}">{{ $fullAddress }}</a>

                        @if($phone)
                            @if($address || $city || $zip || $state)
                                •
                            @endif
                            <a href="tel:{{ preg_replace('/[^[:digit:]]/', '', $phone) }}">{{ $phone }}</a>
                        @endif

                    </x-mail-components::content>
                @endif

                @if($showCopyright)
                    <x-mail-components::new-line/>

                    <x-mail-components::content>
                        Copyright © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </x-mail-components::content>
                @endif

                <x-mail-components::new-line/>
            </table>
        </td>
    </tr>
@endif
