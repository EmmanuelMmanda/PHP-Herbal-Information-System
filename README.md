# Herbal Information System

Search for a practitioner by name, speciality or location. Open a profile to see the practice, district and listed medicines. Going back restores your search and page.

<p>
  <img src="docs/images/directory.png" width="284" alt="Search results for herbalists, with a location filter and pagination">
  <img src="docs/images/profile.png" width="284" alt="Practitioner profile with district, contact options and a medicine listing">
</p>

These screens come from the running PHP application with fictional records. A verified profile means an administrator reviewed the submitted documents. It is not a clinical endorsement.

## Run locally

Install PHP 8.2 or later with **PDO SQLite** and **fileinfo**. You can use the PHP bundled with XAMPP. Keep this repository outside the public web directory. Apache, MySQL and a database import are not needed for local use.

```sh
git clone --depth 1 https://github.com/EmmanuelMmanda/PHP-Herbal-Information-System.git
cd PHP-Herbal-Information-System
```

**Windows:** double-click [Start.cmd](Start.cmd). **Linux or macOS:** run `sh start.sh`.

Open [http://127.0.0.1:18564/login.php](http://127.0.0.1:18564/login.php). The terminal prints the local account names and a password generated for this copy. Stop with **Ctrl+C**. Your changes stay on this computer.

| Sign in as | Try this |
| --- | --- |
| `visitor` | Search for **Herbalist**, open **Neema Mti**, then **Moringa leaves**. Write a review. |
| `practice` | Open **My medicines** and add a listing with an image. |
| `reviewer` | Check **Reviews**, inspect practitioner documents and manage listing visibility. |

Switch accounts through the top-right menu. Use fictional details only. The local preview does not send messages or call numbers.

## Guides

- [Search, submit a listing, verify a practitioner and review feedback](docs/workflows.md)
- [Set up a private MariaDB instance, migrate files and test the application](docs/setup.md)
- [Original project artwork](https://github.com/EmmanuelMmanda/PHP-Herbal-Information-System/blob/master/images/git.PNG)

The application keeps the original PHP route names. The launcher serves only [the files in the build list](checks/export.php). For MariaDB, start with the [empty schema](Database/schema.sql) and apply [the field-width migration](Database-upgrade.sql). Never serve a checkout or distribute its historical uploads. Use the [source packaging guide](docs/setup.md#package-a-clean-source-copy).

Figtree is bundled locally under the [SIL Open Font License](assets/OFL-Figtree.txt).
