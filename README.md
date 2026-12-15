# Herbal Information System

Search for a practitioner by name, speciality or location. Open a profile to see the practice, district and listed medicines. Going back restores your search and page.

<p>
  <img src="docs/images/directory.png" width="284" alt="Search results for herbalists, with a location filter and pagination">
  <img src="docs/images/profile.png" width="284" alt="Practitioner profile with district, contact options and a medicine listing">
</p>

These screens come from the running PHP application with fictional records. A verified profile means an administrator reviewed the submitted documents. It is not a clinical endorsement.

## Try the clean QA release

Download [Herbal-source.zip](https://github.com/EmmanuelMmanda/PHP-Herbal-Information-System/releases/download/v0.1.0-qa.1/Herbal-source.zip) from [v0.1.0-qa.1](https://github.com/EmmanuelMmanda/PHP-Herbal-Information-System/releases/tag/v0.1.0-qa.1) and extract it outside your web server’s public directory. Open the **Herbal-Directory** folder. This standalone snapshot contains 68 files, no legacy uploads and no populated database. [SHA-256 checksum](https://github.com/EmmanuelMmanda/PHP-Herbal-Information-System/releases/download/v0.1.0-qa.1/Herbal-source.zip.sha256)

Prefer Git? Check out just the clean tag:

```sh
git clone --single-branch --depth 1 --branch v0.1.0-qa.1 https://github.com/EmmanuelMmanda/PHP-Herbal-Information-System.git herbal-qa
cd herbal-qa
```

Use PHP 8.2 or later with **PDO SQLite** and **fileinfo**. The PHP bundled with XAMPP works if those extensions are enabled. No Apache, MySQL or database import is needed.

**Windows:** double-click `Start.cmd`. **Linux or macOS:** run `sh start.sh`.

Open [http://127.0.0.1:18564/login.php](http://127.0.0.1:18564/login.php). The terminal prints the local account names and a password generated for this copy. Stop with **Ctrl+C**. Your changes stay on this computer.

| Sign in as | Try this |
| --- | --- |
| `visitor` | Search for **Herbalist**, open **Neema Mti**, then **Moringa leaves**. Write a review. |
| `practice` | Open **My medicines** and add a listing with an image. |
| `reviewer` | Check **Reviews**, inspect practitioner documents and manage listing visibility. |

Switch accounts through the top-right menu. Use fictional details only. The local preview does not send messages or call numbers.

## Development checkout

`master` is the maintained development branch, not the clean QA snapshot. Even a shallow checkout of `master` includes historical uploads. Do not serve or redistribute that checkout. For testing or sharing, use the ZIP or the tagged command above.

## Guides

- [Search, submit a listing, verify a practitioner and review feedback](docs/workflows.md)
- [Set up a private MariaDB instance, migrate files and test the application](docs/setup.md)
- [Original project artwork](https://github.com/EmmanuelMmanda/PHP-Herbal-Information-System/blob/master/images/git.PNG)

The application keeps the original PHP route names. The launcher serves only [the files in the build list](checks/export.php). For MariaDB, start with the [empty schema](Database/schema.sql) and apply [the field-width migration](Database-upgrade.sql). Never serve a checkout or distribute its historical uploads. Use the [source packaging guide](docs/setup.md#package-a-clean-source-copy).

Figtree is bundled locally under the [SIL Open Font License](assets/OFL-Figtree.txt).
