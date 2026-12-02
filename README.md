# Sangharoll

Sangharoll lists a center, the tradition, the guiding teacher, a phone, and whether the listing is still active.

![List in Sangharoll](docs/screenshots/list.svg)

![Form in Sangharoll](docs/screenshots/form.svg)

![Pocket view of Sangharoll](docs/screenshots/pocket.svg)

Sangharoll is a Buddhism desk for **Sangha Directory**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Directory** and **Circle**.

## The work this week

8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha's awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.

In Sangharoll, that week is not a banner. You open **Directory** and write **Center** while the date is still true. Sangharoll lists a center, the tradition, the guiding teacher, a phone, and whether the listing is still active.

## Screens

The three pictures are this product. The list shows saved directory rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Center | `center_name` | string | written by the steward |
| Tradition | `tradition` | select | theravada, zen, tibetan, pure_land, nichiren |
| Teacher | `teacher_name` | string | written by the steward |
| Phone | `phone_no` | string | written by the steward |
| City | `city_name` | string | written by the steward |
| Active | `active` | bool | written by the steward |
| Updated | `updated_on` | date | written by the steward |
| Note | `note` | text | written by the steward |

**Center.** On the Directory form this is the string a steward fills for Sangharoll. A saved example from the seeder looks like: Center 1.

**Tradition.** On the Directory form this is the select a steward fills for Sangharoll. A saved example from the seeder looks like: theravada.

**Teacher.** On the Directory form this is the string a steward fills for Sangharoll. A saved example from the seeder looks like: Teacher 1.

**Phone.** On the Directory form this is the string a steward fills for Sangharoll. A saved example from the seeder looks like: Phone 1.

**City.** On the Directory form this is the string a steward fills for Sangharoll. A saved example from the seeder looks like: City 1.

**Active.** On the Directory form this is the bool a steward fills for Sangharoll. A saved example from the seeder looks like: yes.

**Updated.** On the Directory form this is the date a steward fills for Sangharoll. A saved example from the seeder looks like: 2026-12-02.

**Note.** On the Directory form this is the text a steward fills for Sangharoll. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Center | Tradition | Teacher | Phone | City | Active | Updated | Note |
| --- | --- | --- | --- | --- | --- | --- | --- |
| Center 1 | theravada | Teacher 1 | Phone 1 | City 1 | yes | 2026-12-02 | Notes for note on record 1. |
| Center 2 | zen | Teacher 2 | Phone 2 | City 2 | no | 2026-12-03 | Notes for note on record 2. |
| Center 3 | tibetan | Teacher 3 | Phone 3 | City 3 | yes | 2026-12-04 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, center, a way to reach them, whether they are active, and a short note. Roles for this faith are sitter, teacher, novice, supporter, guest. A record in Directory can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts directory rows and circle.
3. Open **Directory**. Edit a seeded row or create one.
4. Fill Center, Tradition, Teacher, Phone, City, Active, Updated, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Festival dates differ by country and by Theravada, Mahayana, or Vajrayana practice. The tradition is a field on the record for that reason.

Sangharoll does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `sangha_rows` when a household asks for its own copy.
- Remind stewards the day before a dated **Tradition** falls due.
- Let two people edit the same Sangharoll row without overwriting each other’s last note.
- Keep a weekly digest that lists open directory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

