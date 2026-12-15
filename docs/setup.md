# Running and checking the directory

[Local launch](../README.md) · [Role walkthrough](workflows.md)

## Local preview

The launcher uses PHP’s development server on **127.0.0.1:18564**. It stages a versioned, allowlisted web directory under `.build/`. Only the launcher’s router enables the local SQLite preview and suppresses outbound contact. Do not serve the repository itself, proxy this server to the internet, or share a populated checkout.

The first run creates an isolated database in `private/`, role accounts, a random local test password in `checks/login.local` and session storage in `sessions/`. These paths are ignored by Git. Restart with the same launcher to keep that state. To reset safely, start from a clean checkout in another private folder.

Use `php -v` and `php -m` to check PHP 8.2+, PDO, pdo_sqlite and fileinfo. On Windows, the launcher tries PHP on PATH, then `C:\xampp\php\php.exe`. If the port is busy, stop any previous preview first.

## MariaDB staging

Use a separate database and a private, HTTPS-enabled server. This is not a one-step public deployment.

1. Install PHP with **pdo_mysql** and **fileinfo**. Run `php checks/export.php` from the repository. Copy only the contents of the printed directory to a clean document root. Never copy the checkout, the historical upload folder or the preview database.
2. For an empty installation, create a database using utf8mb4 and run [schema.sql](../Database/schema.sql) followed by [Database-upgrade.sql](../Database-upgrade.sql). Supply credentials through your database client, never in source code. The scripts create tables only, not a shared administrator.

   ```sh
   mariadb -u YOUR_MIGRATION_USER -p herbs < Database/schema.sql
   mariadb -u YOUR_MIGRATION_USER -p herbs < Database-upgrade.sql
   ```

   For an existing installation, back up the database, source and uploaded files together. Check the schema against [schema.sql](../Database/schema.sql), resolve duplicate usernames across roles and apply **only** [Database-upgrade.sql](../Database-upgrade.sql) on an isolated copy first. This widens password and review-name fields. Legacy password hashes are upgraded after successful login. Use only the empty schema for new installations.
3. Set these variables in the PHP service environment, not a web-accessible file:

   | Setting | Purpose |
   | --- | --- |
   | `HERBAL_DSN` | PDO connection string, for example `mysql:host=127.0.0.1;dbname=herbs;charset=utf8mb4` |
   | `HERBAL_USER`, `HERBAL_PASS` | Dedicated application credentials for that database. Limit privileges to the operations needed by the application. |
   | `HERBAL_STORAGE` | Absolute, private, writable folder outside the document root. Place listing and profile images at its root; use `license/` and `buslicense/` for the two types of licence. |
   | `HERBAL_PREVIEW` | Set to `1` during private testing to prevent outbound contact. |

4. For a new instance, have the trusted database operator provision an individually named administrator in the admin table with a unique username, PHP `password_hash` output, active status and join date. Do not use the local test accounts or put a cleartext password in a migration. The public registration form cannot create administrators.
5. Configure HTTPS and secure PHP sessions. Block direct web requests to internal includes except `includes/logout.php`. Turn off directory listing and error display. Give the service account read access to the application and write access only to its private storage and session locations.
6. Validate every role using [the walkthrough](workflows.md). Check uploaded image and document access and compare visibility before and after moderation. The old `admin/diseases.php` path leads to the medicine search: the supplied schema has no separate disease table.

Before a live rollout, review data access, retention, account provisioning, sign-in rate limits, concurrent submissions, backup restoration and consent for contact details. Check the application on actual target phones and browsers. For rollback, restore the matching source, uploaded files and database together. An old application may not understand upgraded password hashes.

## Browser checks

Use a new local preview. In a second terminal, with a Python virtual environment active, run from the repository root:

```sh
python -m pip install playwright Pillow
python -m playwright install chromium
python checks/review.py
python checks/journey.py
```

Set `CHROMIUM` to an existing browser executable if needed. The first script checks 21 views at 320, 350, 390, 768 and 1440 CSS pixels, including back navigation, filters, role restrictions, unavailable listings and file previews. Captures go to `evidence/`. The second script writes synthetic records: registration, licence submission and review, publication, patient feedback, moderation, password change and owner deletion. Use a fresh copy for another clean run.

The PHP workflows were exercised with local SQLite and separately with a disposable MariaDB 11.8.9 database on PHP 8.4.28. These are Chromium viewport tests with synthetic data, not deployment certification, physical-device tests, a real database migration or proof of message delivery.

## Package a clean source copy

For handoff, export only the maintained files. Run the following from a reviewed, clean checkout using Git. This source package is for developers and includes tests and documentation. It is **not** a public webroot.

```sh
git archive --format=zip --prefix=Herbal-Directory/ -o ../Herbal-source.zip HEAD -- .gitattributes .gitignore README.md Start.cmd start.sh Database/schema.sql Database-upgrade.sql assets checks docs document.php index.php login.php loginval.php media.php patval.php practval.php 'admin/*.php' 'patients/*.php' 'practitioners/*.php' includes/change-password.php includes/directory.php includes/herbal.php includes/layout.php includes/logout.php includes/medicine.php includes/overview.php includes/password.php includes/practitioner.php includes/profile.php includes/uploads.php
```

Check the file list before sharing. Only three SQL files are needed: the two MariaDB scripts above and the empty SQLite schema in `checks/sqlite.sql`. Do not include populated databases, backups, old uploads, local credentials or sessions. The first local startup creates fresh private upload directories, including `private/license` and `private/buslicense`. Use a separate private storage directory for an independently managed server.

The repository’s export rules exclude legacy uploads from Git archives. A clone still includes tracked files and may include historical versions. Do not forward a clone.
