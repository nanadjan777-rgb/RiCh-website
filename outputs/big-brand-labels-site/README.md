# BiG BrAnd Labels Website

Complete Bootstrap/PHP/MySQL music platform with public pages, authentication, dashboards, uploads, downloads, promotion orders, and an admin panel.

## Pages Included

- Public: `index.php`, `music.php`, `song.php`, `download.php`, `artists.php`, `artist.php`, `charts.php`, `genres.php`, `about.php`, `plans.php`, `faq.php`, `contact.php`, `privacy.php`, `terms.php`
- Auth and member: `login.php`, `register.php`, `logout.php`, `dashboard.php`, `upload.php`, `promote.php`, `orders.php`, `profile.php`
- Admin: `admin.php`, `admin-songs.php`, `admin-users.php`, `admin-orders.php`, `admin-messages.php`

## Setup

1. Copy this folder into your PHP server root, such as `htdocs/big-brand-labels-site`.
2. Create/import the database using `schema.sql`.
3. Edit `config.php` if your MySQL username, password, host, or database name differs.
4. Make these folders writable by PHP:
   - `uploads/music`
   - `uploads/covers`
   - `uploads/proofs`
5. Open the site in your browser.

## Demo Logins

- Admin: `admin@bigbrand.test`
- Artist: `artist@bigbrand.test`
- Password for both: `password`

## Notes Before Production

- Replace the starter privacy and terms pages with lawyer-approved policy text.
- Move uploads outside the public web root or add strict server rules for production.
- Add CSRF tokens to forms before accepting real payments or sensitive account changes.
- Configure maximum upload sizes in `php.ini` to match `config.php`.

