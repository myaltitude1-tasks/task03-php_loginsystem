# Blogs Login System

A small PHP website with sign-up, login, a member profile, sample blog content, and a forgot-password flow.

## Technologies

- PHP for server-side page logic, form handling, and sessions
- MySQL with procedural MySQLi and prepared statements
- XAMPP (Apache and MySQL) for local development
- HTML, CSS, and vanilla JavaScript
- PHPMailer for sending password-reset messages through SMTP

## Run locally with XAMPP

1. Place the project folder inside XAMPP's `htdocs` directory.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Create the `phpproject01` database in phpMyAdmin and make sure `includes/dbh.inc.php` contains the matching database connection settings.
4. Open a terminal in the project folder and install the PHP dependency:

   ```powershell
   composer install
   ```

5. Open the project through `http://localhost/<project-folder>/`.

## Configure password-reset email

The application uses PHPMailer over SMTP. SMTP credentials are read from `.env`; they are not hard-coded in the PHP mailer function.

1. Keep `.env` in the project root. The supplied `.env` starts with blank SMTP credentials.
2. Fill in the SMTP settings listed below using the values supplied by your email provider.
3. On a live website, set `RESET_SITE_URL` to the full public URL of this project, without a trailing slash.
4. Keep `RESET_SHOW_LINK_ON_PAGE=false` on a live website.
5. Submit the forgot-password form using an email address that belongs to an account in the `users` table.

Required SMTP settings:

| Setting | What to enter |
| --- | --- |
| `SMTP_HOST` | SMTP server hostname from the email provider |
| `SMTP_PORT` | Usually `587` for TLS or `465` for SSL; follow the provider's instructions |
| `SMTP_ENCRYPTION` | `tls` or `ssl`, matching the provider's port and instructions |
| `SMTP_USERNAME` | SMTP login username, often the full email address |
| `SMTP_PASSWORD` | SMTP password or provider-issued app password |
| `MAIL_FROM_ADDRESS` | Sender address authorised by the provider |
| `MAIL_FROM_NAME` | Display name shown to the recipient |
| `RESET_SITE_URL` | Public base URL used to construct the reset link when online |

`RESET_SITE_URL` may be left blank on localhost; the application derives the local URL. It must be set on a live website so emailed links point to the deployed application.

The recipient is not configured in `.env`: the reset email is sent to the email address entered by the user, after that address is matched with an account in the database.

## Important security notes

- Do not commit `.env` or share its password. `.gitignore` excludes `.env`, and the Apache `.htaccess` file blocks direct browser access to environment files.
- `.env.example` is safe to commit because it contains example values only.
- On a live server, create `.env` on the server with that server's own SMTP credentials. Do not upload real credentials to a public repository.
- The database settings are still configured separately in `includes/dbh.inc.php`; this `.env` integration is for SMTP and password-reset settings.
- A successful reset-email test still needs to be performed with a real SMTP account. PHPMailer dependencies must be installed with `composer install` first.
