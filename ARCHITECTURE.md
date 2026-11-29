# Architecture

## Stack choice

- **PHP** handles form processing, validation, sessions, authentication and database access. It is straightforward to deploy on XAMPP.
- **MySQL** stores visitor records and photo metadata. The database is named `student`.
- **HTML/CSS** provide a simple visitor form, admin page and full-screen display.
- **Vanilla JavaScript** rotates slideshow images without requiring a frontend framework.

## Data model

```text
VISITORS
--------
id (PK)
name
email (UNIQUE)
created_at
updated_at
     |
     | one visitor has many photos
     v
PHOTOS
------
id (PK)
visitor_id (FK -> visitors.id)
file_path
mime_type
file_size
consented
is_active
created_at
```

The image binary is stored as a file in `uploads/`; MySQL stores its relative path and metadata. This avoids placing large image blobs in the relational database.

## Request flow

```text
Visitor browser
   |
   | GET index.php
   v
Upload form
   |
   | POST upload.php + photos + consent
   v
PHP validation
   |-- CSRF token
   |-- name/email and consent
   |-- file size, MIME type and image signature
   |
   v
MySQL: find/create visitor by unique email
   |
   v
uploads/: save random filename
   |
   v
MySQL: insert photo metadata
   |
   +--------------------> display.php reads active consented photos
   |                                  |
   v                                  v
Success message                  TV slideshow (JavaScript)

Admin browser --> admin.php --> authenticate --> hide photo
```

## Security and privacy decisions

- Prepared PDO statements prevent SQL injection in database queries.
- Output is HTML-escaped before rendering.
- CSRF tokens protect state-changing forms.
- MIME type is detected on the server using Fileinfo; browser-provided file names and MIME types are not trusted.
- Random server-generated filenames avoid filename collisions and path traversal through user filenames.
- Upload directory disables directory listing and denies PHP-like file execution with `.htaccess` (Apache).
- Consent is mandatory and stored with each photo.
- Admin can hide a photo from public display.

## Known limitations

This is an educational starter, not a hardened public service. Add HTTPS, login rate limiting, stronger admin password hashing, per-user admin accounts, image re-encoding, malware scanning, quotas, audit logs, deletion/retention controls and robust consent management before production use. Consider moderating uploads before showing them publicly.
