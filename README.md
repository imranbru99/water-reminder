# Glasslog

Glasslog counts glasses for a date and the hour you drank the last one.

![List of Water Reminder records in Glasslog](docs/screenshots/list.svg)

![New Water form in Glasslog](docs/screenshots/form.svg)

![Pocket view of Glasslog](docs/screenshots/pocket.svg)

Glasslog is the Water Reminder for a person in Accra. The only working list in the admin is **Water**. Records live in `water_glasses`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Glasslog when they need date written down before the day moves on. Glasslog counts glasses for a date and the hour you drank the last one. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Water, and add a row. Each row is one water reminder entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Glasslog screens, not a shared mock. The list shows saved rows. The form shows a new water entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Glasses, Last hour, Target.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Glasses | `glasses` | int | free value |
| Last hour | `last_hour` | int | free value |
| Target | `target` | int | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Glasslog. On the Water screen it is not optional decoration. Example: 2026-12-02.
- **Glasses** (`glasses`) is the int a person fills when they are working in Glasslog. On the Water screen it is not optional decoration. Example: 3.
- **Last hour** (`last_hour`) is the int a person fills when they are working in Glasslog. On the Water screen it is not optional decoration. Example: 3.
- **Target** (`target`) is the int a person fills when they are working in Glasslog. On the Water screen it is not optional decoration. Example: 3.

## Three saved records

| Date | Glasses | Last hour | Target |
| --- | --- | --- | --- |
| 2026-12-02 | 3 | 3 | 3 |
| 2026-12-03 | 7 | 7 | 7 |
| 2026-12-04 | 11 | 11 | 11 |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many water rows exist.
3. Open **Water**.
4. Create a row. Start with **Date**.
5. Fill Glasses, Last hour, Target.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Glasslog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on water reminder.

## What ships next

- Export the `water_glasses` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Glasses** falls due.
- Let two people share one Glasslog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open water rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

