#!/bin/bash
# backup_worker.sh

TRIGGER="/home/fk8eyqgp/backups_recuperodati/backup.trigger"
BACKUP_DIR="/home/fk8eyqgp/backups_recuperodati"

# Credenziali MySQL
MYSQL_USER="fk8eyqgp_recuperodati"
MYSQL_PASS="cloud67@Lake@piece@"  # <=== Sostituisci qui con la tua password MySQL
DB_NAME="fk8eyqgp_recuperodati"

if [ -f "$TRIGGER" ]; then
  /usr/bin/mysqldump \
    --no-tablespaces \
    --single-transaction \
    -u"$MYSQL_USER" \
    -p"$MYSQL_PASS" \
    "$DB_NAME" \
  | /usr/bin/gzip > "$BACKUP_DIR/db_$(date +%Y%m%d_%H%M%S).sql.gz"
  /usr/bin/rm "$TRIGGER"
fi

/usr/bin/find "$BACKUP_DIR" -type f -mtime +30 -delete
