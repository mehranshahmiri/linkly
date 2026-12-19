# Linkly

Free, self-hosted link-in-bio pages. One page at `yoursite.com/yourname` with all your links.
Live example: [linkly.page](https://linkly.page)

## Features

- Sign up, drag to reorder links, live phone preview
- Themes: Light, Dark, Purple and Artist (large photo and big name)
- View and click counts
- REST API, command line tool and MCP server for AI assistants
- No tracking or advertising cookies

## Run it

Needs PHP 8.2 or newer (with `intl`, `mbstring`, `sqlite3` or `mysqli`, and `gd` for photos) and Composer.

```sh
git clone https://github.com/mehranshahmiri/linkly.git
cd linkly
composer install --no-dev
cp .env.example .env
php spark migrate
php spark serve
```

Open http://localhost:8080.

## Going live

- Point the web server at `public/`. Make `writable/` and `public/uploads/` writable by PHP.
- In `.env` set `CI_ENVIRONMENT = production` and your own `app.baseURL`.
- Change the name, footer, contact address and the legal pages (`app/Views/legal/`). Fill in your name and email; they are samples, not legal advice.
- `public/llms.txt`, `public/openapi.json`, `public/cli/linkly.py` and the developers page point to linkly.page. Change those to your address.

## Not there yet

Password reset, changing your password, and an admin screen.

## Licence

MIT. Built with [CodeIgniter 4](https://codeigniter.com) by [OpenLoop Systems](https://openloop.in).
