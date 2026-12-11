<x-email::layout title="Welcome">
    <x-email::header>Lorem ipsum</x-email::header>

    <x-email::hero title="Welcome" subtitle="Lorem &amp; ipsum" button="Get started" button-url="https://example.com/start?a=1&b=2" />

    <x-email::content background="surface">
        <h1>Hello {{ $name }}!</h1>
        <p>
            Please click the button below
            to <strong>verify</strong> your email address.
        </p>
        <x-email::button url="https://example.com/verify?a=1&copy=2">Verify Email Address</x-email::button>
        <p>Or read the <a href="https://example.com/docs">docs</a> first.</p>
        <ul>
            <li>Lorem ipsum</li>
            <li>Dolor sit amet</li>
        </ul>
    </x-email::content>

    <x-email::new-line />

    <x-email::grid columns="2">
        <x-slot:one>
            <h2>First column</h2>
            <p>Lorem ipsum</p>
        </x-slot:one>
        <x-slot:two>
            <h2>Second column</h2>
            <p>Dolor sit amet</p>
        </x-slot:two>
    </x-email::grid>

    <x-email::image src="https://example.com/image.png" alt="Freddie waving" width="100" />

    <x-email::table headers="First name, Last name" columns="1:John|Doe, 2:Jane|Doe" row-index="true" />

    <x-email::subcopy>Unsubscribe from this list — any time.</x-email::subcopy>

    <x-email::footer email="john@example.com" address="123 Main Street" city="Rome" phone="+1 555 0100">
        Lorem ipsum
    </x-email::footer>
</x-email::layout>
