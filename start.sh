#!/bin/sh
set -eu
cd "$(dirname "$0")"
umask 077
php -r 'exit(PHP_VERSION_ID >= 80200 && extension_loaded("pdo_sqlite") && extension_loaded("fileinfo") ? 0 : 1);' || {
  echo 'PHP 8.2+ with pdo_sqlite and fileinfo is required.' >&2
  exit 1
}
public=$(php checks/export.php)
if [ ! -f private/preview.sqlite ]; then
  php checks/prepare.php > checks/login.local
fi
cat checks/login.local
echo "Open http://127.0.0.1:18564/login.php   •   Stop: Ctrl+C"
exec php -d session.save_path="$PWD/sessions" -S 127.0.0.1:18564 -t "$public" "$PWD/checks/router.php"
