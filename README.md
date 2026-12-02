# Homepurse

Homepurse is a month plan for one household: rent, food, and what is left.

![List of Personal Budget records in Homepurse](docs/screenshots/list.svg)

![New Home budget form in Homepurse](docs/screenshots/form.svg)

![Pocket view of Homepurse](docs/screenshots/pocket.svg)

Homepurse is the Personal Budget for a person in Medellin. The only working list in the admin is **Home budget**. Records live in `home_budgets`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Homepurse when they need month written down before the day moves on. Homepurse is a month plan for one household: rent, food, and what is left. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Home budget, and add a row. Each row is one personal budget entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Homepurse screens, not a shared mock. The list shows saved rows. The form shows a new home budget entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Month, Rent, Food, Left.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Month | `month` | string | free value |
| Rent | `rent` | decimal | free value |
| Food | `food` | decimal | free value |
| Left | `left_over` | decimal | free value |
| Note | `note` | text | free value |

- **Month** (`month`) is the string a person fills when they are working in Homepurse. On the Home budget screen it is not optional decoration. Example: Month 1.
- **Rent** (`rent`) is the decimal a person fills when they are working in Homepurse. On the Home budget screen it is not optional decoration. Example: 18.50.
- **Food** (`food`) is the decimal a person fills when they are working in Homepurse. On the Home budget screen it is not optional decoration. Example: 18.50.
- **Left** (`left_over`) is the decimal a person fills when they are working in Homepurse. On the Home budget screen it is not optional decoration. Example: 18.50.
- **Note** (`note`) is the text a person fills when they are working in Homepurse. On the Home budget screen it is not optional decoration. Example: Notes for note on record 1..

## Three saved records

| Month | Rent | Food | Left | Note |
| --- | --- | --- | --- | --- |
| Month 1 | 18.50 | 18.50 | 18.50 | Notes for note on record 1. |
| Month 2 | 36.50 | 36.50 | 36.50 | Notes for note on record 2. |
| Month 3 | 54.50 | 54.50 | 54.50 | Notes for note on record 3. |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many home budget rows exist.
3. Open **Home budget**.
4. Create a row. Start with **Month**.
5. Fill Rent, Food, Left, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Homepurse does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on personal budget.

## What ships next

- Export the `home_budgets` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Rent** falls due.
- Let two people share one Homepurse login without overwriting each other's last edit.
- Add a quiet weekly email that lists open home budget rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

