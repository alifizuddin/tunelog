# TuneLog

> Music deserves more than a playlist.

TuneLog is a personal editorial music publication for album reviews, music articles, and artist/album discovery. It is built as a single-author platform: visitors can browse published content freely, while an administrator manages the catalog and editorial content through a protected dashboard.

The project is built with CodeIgniter 4, MySQL, plain CSS, and vanilla JavaScript.

## Features

### Public site

- **Home** — editorial landing page with a featured review, latest reviews, and recent journal articles.
- **Reviews** — archive of published album reviews and individual review pages.
- **Articles** — archive of published articles and individual article pages.
- **Albums** — album catalog with search/filter support and album detail pages.
- **Artists** — artist archive and artist detail pages.
- **About** — publication/about page.

### Admin dashboard

- Administrator authentication (single-admin workflow).
- Dashboard overview.
- CRUD management for **albums**, **artists**, **genres**, **reviews**, and **articles**.
- Draft/published workflow for editorial content.
- Bulk actions for managed content.
- Spotify album search integration for populating album details during album creation/editing.

## Tech stack

- **Backend:** PHP 8.2+, CodeIgniter 4
- **Database:** MySQL
- **Frontend:** HTML, plain CSS, vanilla JavaScript
- **External API:** Spotify Web API (Client Credentials flow)
- **Testing:** PHPUnit

## Screenshots

> Add screenshots to `docs/screenshots/` using the filenames below (or update the paths to match your files).

### Public pages

| Page             | Screenshot                                                  |
| ---------------- | ----------------------------------------------------------- |
| Home             | ![Home page](docs/screenshots/home.png)                     |
| Reviews archive  | ![Reviews archive](docs/screenshots/reviews.png)            |
| Review detail    | ![Review detail page](docs/screenshots/review-detail.png)   |
| Articles archive | ![Articles archive](docs/screenshots/articles.png)          |
| Article detail   | ![Article detail page](docs/screenshots/article-detail.png) |
| Albums archive   | ![Albums archive](assets/images/albums.png)                 |
| Album detail     | ![Album detail page](docs/screenshots/album-detail.png)     |
| Artists archive  | ![Artists archive](docs/screenshots/artists.png)            |
| Artist detail    | ![Artist detail page](docs/screenshots/artist-detail.png)   |
| About            | ![About page](docs/screenshots/about.png)                   |

### Admin pages

| Page               | Screenshot                                                       |
| ------------------ | ---------------------------------------------------------------- |
| Admin login        | ![Admin login](assets/images/admin-login.png)                    |
| Dashboard          | ![Admin dashboard](assets/images/admin-dashboard.png)            |
| Album management   | ![Admin album management](assets/images/admin-albums.png)        |
| Review management  | ![Admin review management](docs/screenshots/admin-reviews.png)   |
| Article management | ![Admin article management](docs/screenshots/admin-articles.png) |
| Artist management  | ![Admin artist management](docs/screenshots/admin-artists.png)   |
| Genre management   | ![Admin genre management](docs/screenshots/admin-genres.png)     |

## Project structure

```text
app/
  Config/         App configuration and routes
  Controllers/    Public and admin controllers
  Database/       Migrations and seeders
  Models/         Data models
  Views/          Public/admin views and layouts
public/
  assets/         CSS and JavaScript
  uploads/        Uploaded media
tests/            PHPUnit tests
```

## Getting started

### Requirements

- PHP 8.2 or higher
- Composer
- MySQL
- PHP extensions commonly required by CodeIgniter 4 (including `intl`, `mbstring`, and `json`; `mysqlnd` for MySQL)

### 1. Install dependencies

```bash
composer install
```

### 2. Configure environment

Copy the example environment file and update it for your local setup:

```bash
copy .env.example .env
```

Set at least the following values in `.env`:

```env
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = tunelog
database.default.username = your_db_user
database.default.password = your_db_password
database.default.DBDriver = MySQLi
database.default.port = 3306

# Optional: enables Spotify album search in the admin album form
SPOTIFY_CLIENT_ID =
SPOTIFY_CLIENT_SECRET =
```

### 3. Create the database and run migrations

Create the configured MySQL database, then run:

```bash
php spark migrate
```

### 4. (Optional) Seed sample data

Seeders are available in `app/Database/Seeds/`. You can run them individually, for example:

```bash
php spark db:seed AdminSeeder
php spark db:seed GenreSeeder
php spark db:seed ArtistSeeder
php spark db:seed AlbumSeeder
php spark db:seed AlbumGenreSeeder
php spark db:seed ReviewSeeder
php spark db:seed ArticleSeeder
```

> **Note:** If you use `AdminSeeder`, review and change the seeded admin credentials before using the app outside a local development environment.

### 5. Run the app

```bash
php spark serve
```

Then open `http://localhost:8080/`.

## Spotify integration

TuneLog can search Spotify when creating or editing albums in the admin area. The integration uses the Spotify Web API Client Credentials flow and can help populate album metadata such as title, artist, release date, artwork URL, and Spotify link.

To enable it, add `SPOTIFY_CLIENT_ID` and `SPOTIFY_CLIENT_SECRET` to your `.env` file.

## Testing

Run the PHPUnit test suite with:

```bash
composer test
```

## Project status

TuneLog is an active learning/portfolio project. Core publishing and catalog management flows are in place, with ongoing improvements planned around media handling, editor experience, API resilience, responsiveness, and deployment readiness.

## License

This repository includes the MIT license text in [`LICENSE`](LICENSE).
