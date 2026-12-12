# Publishing Components

When a component needs to change beyond its options, copy it into your app and change it freely:

```bash
php artisan mail-components:publish Header Footer Table
```

Pass the components you want, or nothing to copy every component your config lists. Each one is copied as, e.g. for the
Button:

| File  | Copied to                                               |
|-------|---------------------------------------------------------|
| Class | `app/View/Components/Mail/Button.php`                   |
| View  | `resources/views/components/mail/button.blade.php`      |
| Text  | `resources/views/components/mail/text/button.blade.php` |

The text view is the component's [plain-text version](writing-emails.md#plain-text). Delete it to have the HTML read
instead.

The command also points the component at its copy in `config/mail_components.php`, publishing that file first if your
app doesn't have it. Your emails keep their tags, and look the same until you change the copy. Components that use it
inside their own templates, such as the Button in the Hero, pick up your copy too.

Files you already have are kept, and `--force` overwrites them with the package's.

## Restoring

Switch copied components back to the package ones with:

```bash
php artisan mail-components:restore Header Footer Table
```

Pass the components you want, or nothing to restore every copied one. Your copies stay in the app, so publishing the
component again brings them back. To remove them as well, changes included, add `--delete`:

```bash
php artisan mail-components:restore Header Footer Table --delete
```

> **Note:** Both commands clear the compiled views. If your app caches its config, run `php artisan config:clear` too,
> and `php artisan queue:restart` if it sends emails from a queue.
