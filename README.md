# Aimline

Aimline names a goal, a percent, a review date, and the obstacle in the way.

![List of Goal Tracker records in Aimline](docs/screenshots/list.svg)

![New Goals form in Aimline](docs/screenshots/form.svg)

![Pocket view of Aimline](docs/screenshots/pocket.svg)

Aimline is the Goal Tracker for a person in Busan. The only working list in the admin is **Goals**. Records live in `goals`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Aimline when they need goal written down before the day moves on. Aimline names a goal, a percent, a review date, and the obstacle in the way. The city on the home page is Busan because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Goals, and add a row. Each row is one goal tracker entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Aimline screens, not a shared mock. The list shows saved rows. The form shows a new goals entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Goal, Percent, Review, Obstacle.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Goal | `goal` | string | free value |
| Percent | `percent` | int | free value |
| Review | `review_on` | date | free value |
| Obstacle | `obstacle` | text | free value |

- **Goal** (`goal`) is the string a person fills when they are working in Aimline. On the Goals screen it is not optional decoration. Example: Goal 1.
- **Percent** (`percent`) is the int a person fills when they are working in Aimline. On the Goals screen it is not optional decoration. Example: 3.
- **Review** (`review_on`) is the date a person fills when they are working in Aimline. On the Goals screen it is not optional decoration. Example: 2026-12-02.
- **Obstacle** (`obstacle`) is the text a person fills when they are working in Aimline. On the Goals screen it is not optional decoration. Example: Notes for obstacle on record 1..

## Three saved records

| Goal | Percent | Review | Obstacle |
| --- | --- | --- | --- |
| Goal 1 | 3 | 2026-12-02 | Notes for obstacle on record 1. |
| Goal 2 | 7 | 2026-12-03 | Notes for obstacle on record 2. |
| Goal 3 | 11 | 2026-12-04 | Notes for obstacle on record 3. |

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
2. The dashboard counts how many goals rows exist.
3. Open **Goals**.
4. Create a row. Start with **Goal**.
5. Fill Percent, Review, Obstacle.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Aimline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on goal tracker.

## What ships next

- Export the `goals` table when a person asks for their own copy.
- Remind Busan users the day before a dated **Percent** falls due.
- Let two people share one Aimline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open goals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

