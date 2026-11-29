# Visitor Photo Slideshow

A small PHP + MySQL web application for a visitor photo slideshow. Visitors submit their name, email address and photos. The email address is used as the returning-visitor identifier. Consented, active photos appear on the TV/computer display.

## Tech stack

- PHP 8.1+ (PDO, Fileinfo, GD/getimagesize support)
- MySQL 8+ or MariaDB
- HTML, CSS and vanilla JavaScript
- WAMPP(windows os) is a convenient local development environment can use XAMPP(any os),LAMP(linux os),MAMP (mac os)

## Features

- Visitor photo upload with name, email and explicit display consent
- Returning visitor recognition using a unique email address
- JPEG, PNG and WebP validation using server-side MIME detection
- Per-file size and per-request file-count limits
- Prepared SQL statements and CSRF tokens
- Slideshow page with automatic rotation and manual controls
- Admin login and photo hide/moderation action
- Display refreshes periodically to discover new uploads

## Setup with WAMPP (Windows)

1. Install and start **Apache** and **MySQL** in XAMPP.
2. Copy this project folder into `C:\\wampp\\htdocs\\visitor_photo_slideshow`.
3. Open `http://localhost/phpmyadmin`, select **Import**, and import `database.sql`. This creates the database named `student`.
4. Copy `.env.example` to `.env`. For a default XAMPP setup, `DB_USER=root` and `DB_PASS=` are often correct. Set a strong `ADMIN_PASSWORD`.
5. Ensure PHP has `pdo_mysql` and `fileinfo` enabled. The `uploads` folder must be writable by the web server.
6. Visit `http://localhost/visitor_photo_slideshow/`.
7. Open `http://localhost/visitor_photo_slideshow/display.php` on the TV/computer.
8. Open `http://localhost/visitor_photo_slideshow/admin.php` to moderate photos.

For a real deployment, use HTTPS, a dedicated MySQL user with only required privileges, a strong admin password, and server-level upload limits. Do not publish `.env`.

## Configuration

| Setting | Default | Purpose |
|---|---:|---|
| `DB_NAME` | `student` | MySQL database |
| `MAX_FILE_MB` | `5` | Maximum size of each image |
| `MAX_FILES` | `5` | Maximum files in one upload |
| `SLIDE_SECONDS` | `5` | Intended slide duration (currently JS timer is 5 seconds) |
| `ADMIN_PASSWORD` | placeholder | Admin login password |

Also align `upload_max_filesize` and `post_max_size` in `php.ini` with your chosen limits.

## Pages

- `index.php` — visitor upload form
- `upload.php` — validates and stores uploads
- `display.php` — slideshow display
- `admin.php` — password-protected photo moderation

## Tests

See [TEST_PLAN.md](TEST_PLAN.md). Automated integration tests require a running PHP/MySQL environment; this repository includes a manual test plan.

## Important privacy note

The consent checkbox is required before an image can be displayed. This starter project does not provide identity verification, automatic face matching, or a visitor self-service deletion workflow. The admin can hide photos. For public use, explain who can see the display, obtain consent from everyone identifiable in each image, and establish a retention/deletion process.
