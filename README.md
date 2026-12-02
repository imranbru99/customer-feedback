# Feedbackline

Feedbackline stores what a customer said, the score, and whether you replied.

![List of Customer Feedback records in Feedbackline](docs/screenshots/list.svg)

![New Feedback form in Feedbackline](docs/screenshots/form.svg)

![Pocket view of Feedbackline](docs/screenshots/pocket.svg)

Feedbackline is the Customer Feedback for a person in Auckland. The only working list in the admin is **Feedback**. Records live in `feedback_notes`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Feedbackline when they need customer written down before the day moves on. Feedbackline stores what a customer said, the score, and whether you replied. The city on the home page is Auckland because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Feedback, and add a row. Each row is one customer feedback entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Feedbackline screens, not a shared mock. The list shows saved rows. The form shows a new feedback entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Customer, Said, Score, Replied.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Customer | `customer` | string | free value |
| Said | `said` | text | free value |
| Score | `score` | int | free value |
| Replied | `replied` | bool | free value |

- **Customer** (`customer`) is the string a person fills when they are working in Feedbackline. On the Feedback screen it is not optional decoration. Example: Customer 1.
- **Said** (`said`) is the text a person fills when they are working in Feedbackline. On the Feedback screen it is not optional decoration. Example: Notes for said on record 1..
- **Score** (`score`) is the int a person fills when they are working in Feedbackline. On the Feedback screen it is not optional decoration. Example: 3.
- **Replied** (`replied`) is the bool a person fills when they are working in Feedbackline. On the Feedback screen it is not optional decoration. Example: yes.

## A worked week

| Customer | Said | Score | Replied |
| --- | --- | --- | --- |
| Customer 1 | Notes for said on record 1. | 3 | yes |
| Customer 2 | Notes for said on record 2. | 7 | no |
| Customer 3 | Notes for said on record 3. | 11 | yes |

Read the first row as a real entry a person in Auckland would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many feedback rows exist.
3. Open **Feedback**.
4. Create a row. Start with **Customer**.
5. Fill Said, Score, Replied.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Feedbackline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on customer feedback.

## Road ahead

- Export the `feedback_notes` table when a person asks for their own copy.
- Remind Auckland users the day before a dated **Said** falls due.
- Let two people share one Feedbackline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open feedback rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

