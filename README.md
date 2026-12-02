# Cardstack

Cardstack is a front, a back, a deck, and whether you knew it last time.

![List of Flashcard App records in Cardstack](docs/screenshots/list.svg)

![New Cards form in Cardstack](docs/screenshots/form.svg)

![Pocket view of Cardstack](docs/screenshots/pocket.svg)

Cardstack is the Flashcard App for a person in Busan. The only working list in the admin is **Cards**. Records live in `flash_cards`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Cardstack when they need front written down before the day moves on. Cardstack is a front, a back, a deck, and whether you knew it last time. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Cards, and add a row. Each row is one flashcard app entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Cardstack screens, not a shared mock. The list shows saved rows. The form shows a new cards entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Front, Back, Deck, Knew it.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Front | `front` | string | free value |
| Back | `back` | text | free value |
| Deck | `deck` | string | free value |
| Knew it | `knew` | bool | free value |

- **Front** (`front`) is the string a person fills when they are working in Cardstack. On the Cards screen it is not optional decoration. Example: Front 1.
- **Back** (`back`) is the text a person fills when they are working in Cardstack. On the Cards screen it is not optional decoration. Example: Notes for back on record 1..
- **Deck** (`deck`) is the string a person fills when they are working in Cardstack. On the Cards screen it is not optional decoration. Example: Deck 1.
- **Knew it** (`knew`) is the bool a person fills when they are working in Cardstack. On the Cards screen it is not optional decoration. Example: yes.

## Three saved records

| Front | Back | Deck | Knew it |
| --- | --- | --- | --- |
| Front 1 | Notes for back on record 1. | Deck 1 | yes |
| Front 2 | Notes for back on record 2. | Deck 2 | no |
| Front 3 | Notes for back on record 3. | Deck 3 | yes |

Read the first row as a real entry a person in Busan would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many cards rows exist.
3. Open **Cards**.
4. Create a row. Start with **Front**.
5. Fill Back, Deck, Knew it.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Cardstack does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on flashcard app.

## What ships next

- Export the `flash_cards` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Back** falls due.
- Let two people share one Cardstack login without overwriting each other's last edit.
- Add a quiet weekly email that lists open cards rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

