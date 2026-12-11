<x-mail::message>
# Welcome

Hello John Doe, lorem ipsum [dolor](https://example.com).

<x-mail::button url="https://example.com">
Open
</x-mail::button>

<x-mail::button url="https://example.com" color="success">
Success
</x-mail::button>

<x-mail::button url="https://example.com" color="blue-t">
Outlined
</x-mail::button>

<x-mail::panel>
Lorem ipsum dolor sit amet.
</x-mail::panel>

<x-mail::table>
| Name | Country |
| ---- | ------- |
| John | Italy   |
</x-mail::table>

---

<x-email::content background="surface">Lorem ipsum</x-email::content>

<x-slot:subcopy>
<x-mail::subcopy>
Lorem ipsum dolor sit amet.
</x-mail::subcopy>
</x-slot:subcopy>
</x-mail::message>
