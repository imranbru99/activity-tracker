# Movelog

Movelog records an activity, the minutes, the place, and how hard it felt.

![List of Activity Tracker records in Movelog](docs/screenshots/list.svg)

![New Activity form in Movelog](docs/screenshots/form.svg)

![Pocket view of Movelog](docs/screenshots/pocket.svg)

Movelog is the Activity Tracker for a person in Helsinki. The only working list in the admin is **Activity**. Records live in `activities`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Movelog when they need activity written down before the day moves on. Movelog records an activity, the minutes, the place, and how hard it felt. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Activity, and add a row. Each row is one activity tracker entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Movelog screens, not a shared mock. The list shows saved rows. The form shows a new activity entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Activity, Minutes, Place, Hard.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Activity | `activity` | string | free value |
| Minutes | `minutes` | int | free value |
| Place | `place` | string | free value |
| Hard | `hard` | select | easy, steady, hard |

- **Activity** (`activity`) is the string a person fills when they are working in Movelog. On the Activity screen it is not optional decoration. Example: Activity 1.
- **Minutes** (`minutes`) is the int a person fills when they are working in Movelog. On the Activity screen it is not optional decoration. Example: 3.
- **Place** (`place`) is the string a person fills when they are working in Movelog. On the Activity screen it is not optional decoration. Example: Place 1.
- **Hard** (`hard`) is the select a person fills when they are working in Movelog. On the Activity screen it is not optional decoration. Example: easy.

## Sample entries

| Activity | Minutes | Place | Hard |
| --- | --- | --- | --- |
| Activity 1 | 3 | Place 1 | easy |
| Activity 2 | 7 | Place 2 | steady |
| Activity 3 | 11 | Place 3 | hard |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many activity rows exist.
3. Open **Activity**.
4. Create a row. Start with **Activity**.
5. Fill Minutes, Place, Hard.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Movelog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on activity tracker.

## Later

- Export the `activities` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Minutes** falls due.
- Let two people share one Movelog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open activity rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

