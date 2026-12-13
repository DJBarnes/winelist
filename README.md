# Winelist

A small Laravel application in the form of a wine list, written in 2014 for
a short set of classes David taught on Laravel, to show MVC and how the parts
of the framework fit together. It was originally on Laravel 4 and was rebuilt
in 2026 on **Laravel 13** (PHP 8.4, SQLite).

The rebuild keeps the original's simplicity: the same pages, URLs, Blade
views, CSS and jQuery code, and still "vanilla Laravel". The original code is
on the `legacy-laravel4` branch, and its README is in
[ORIGINAL-README.md](ORIGINAL-README.md).

## What it does

- **Login**: every page needs a login.
- **Wine list** (`/items`): every wine with its item number, name, pack size
  and slot location. The filter box at the top narrows the list; each box
  offers matching values as you type (jQuery UI autocomplete). The item
  number, slot location and pack size match from the start, the name anywhere.
- **Edit**: click a row to change the wine's name, slot location or pack size,
  or to delete it.
- **Add New**: add a wine.

The user is `admin`, with the password set by `WINELIST_DEMO_PASSWORD`
(`password` unless you set it).

## The data

[DatabaseSeeder](database/seeders/DatabaseSeeder.php) loads the original's
starting data: 80 wines and the admin user. The schema keeps all of the
original's tables, though only `item`, `users` and `user_level` are used; as
the original README says, the plan was a bigger app.

`php artisan winelist:reset` puts the database back to the starting data.
With `WINELIST_NIGHTLY_RESET=true`, the scheduler does this every night at
3:00, for a public demo.

## Code tour

| Where | What |
| --- | --- |
| [routes/web.php](routes/web.php) | Every URL; all but the login page need a login |
| [app/Http/Controllers/](app/Http/Controllers/) | `LoginController`, `ManageItemsController` (the list, add, edit, delete) and `AutocompleteController` (the lists for autocomplete) |
| [app/Models/Item.php](app/Models/Item.php) | A wine, and the filter |
| [app/Support/Form.php](app/Support/Form.php) | A stand-in for Laravel 4's `Form::` helpers, so the original views work unchanged |
| [resources/views/](resources/views/) | The original Blade views |
| [public/js/manageItems.js](public/js/manageItems.js) | The original jQuery code |
| [database/migrations/](database/migrations/) | The schema, matching the original tables |
| [tests/Feature/](tests/Feature/) | Tests for login, the list and filter, adding, editing and deleting |

Things the rebuild changed from the original:

- The filter uses bound parameters. The original pasted the filter text into
  the SQL, which allowed SQL injection.
- CSRF protection on every form, and login rate limiting.
- Adding and editing check the values (the original saved anything, or
  failed with "You Janked it up!"; that message is still there, now with the
  reason).
- A Delete button on the edit page, which the original README planned for
  "a future release".
- The name autocomplete lists each name once.
- jQuery 3.7 and jQuery UI 1.14 with the original's Blitzer theme, served
  from the site instead of CDNs.

## Running it locally

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve            # http://127.0.0.1:8000
php artisan test             # the tests use an in-memory database
```

## Docker

```sh
cp .env.docker.example .env   # then set APP_KEY (the file says how)
docker compose up -d --build  # http://127.0.0.1:8014
docker compose --profile test run --rm --build test   # run the tests
```

Three containers, all with read-only file systems:

- **web**: nginx; serves the CSS, JavaScript and images and passes the rest to `app`.
  It listens on `127.0.0.1:${WEB_PORT}` only; put the server's own nginx in front of it for HTTPS.
- **app**: PHP-FPM running Laravel. On first start it creates the database and loads the starting data.
- **scheduler**: runs the nightly reset when it's turned on.

The database is `/data/winelist.sqlite` in the `data` volume, so it survives
rebuilds and updates.

## On the server (ubombtu)

It lives in `~/docker/winelist`, a clone of this repository, with its
settings in `.env` there. nginx on the host serves
https://winelist.barnesbrothers.net and proxies to `127.0.0.1:8014`.

**Updating it** after pushing changes:

```sh
cd ~/docker/winelist
git pull
sudo docker compose up -d --build
```

**Resetting the data**: `sudo docker compose exec app php artisan winelist:reset --force`

**Backing up the database** (it's one file):
`sudo docker compose cp app:/data/winelist.sqlite ./winelist-backup.sqlite`

**When something's wrong**: `sudo docker compose ps` and
`sudo docker compose logs --tail 50 app` (or `web`, `scheduler`).
