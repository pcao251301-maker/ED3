#!/bin/bash
# Uso: sudo bash deploy/deploy.sh /ruta/codigo /var/www/ed3
# Requiere Apache, PHP 8+, php-mysql, php-mbstring, MariaDB y rsync.
# La configuración privada config/database.local.php se conserva en destino.
set -euo pipefail
SOURCE=$(realpath "${1:?Indica la carpeta del código}")
TARGET=$(realpath -m "${2:-/var/www/ed3}")
[[ "$TARGET" == /var/www/ed3 ]] || { echo 'Destino no permitido'; exit 1; }
[[ "$SOURCE" != "$TARGET" && -f "$SOURCE/public/index.php" ]] || exit 1
STAMP=$(date +%Y%m%d-%H%M%S)
BACKUP="/var/backups/ed3/$STAMP"
mkdir -p "$BACKUP" "$TARGET"
mariadb-dump miraculous_db > "$BACKUP/database.sql"
tar -czf "$BACKUP/files.tar.gz" -C "$TARGET" .
while IFS= read -r -d '' file; do
    php -l "$file"
done < <(find "$SOURCE" -name '*.php' -not -path '*/.git/*' -print0) > "$BACKUP/php-lint.log"
rsync -a --exclude='.git' --exclude='config/database.local.php' --exclude='logs/' --exclude='tests/' "$SOURCE/" "$TARGET/"
mariadb miraculous_db < "$SOURCE/database/migrations/004_u4.sql"
chown -R poouser:www-data "$TARGET"
find "$TARGET" -type d -exec chmod 2755 {} +
find "$TARGET" -type f -exec chmod 644 {} +
mkdir -p "$TARGET/logs"
chown poouser:www-data "$TARGET/logs"
chmod 2775 "$TARGET/logs"
chmod 640 "$TARGET/config/database.local.php"
apache2ctl configtest
systemctl reload apache2
curl --fail --silent http://127.0.0.1/ > /dev/null
echo "Despliegue completado. Respaldo: $BACKUP"
