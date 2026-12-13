#!/bin/sh
# Instalace WordPressu, aktivace šablony a základní nastavení.
# Spuštění: docker compose run --rm cli sh /scripts/setup.sh
set -e
URL="${WP_URL:-http://localhost:8080}"

if ! wp core is-installed 2>/dev/null; then
  wp core install --url="$URL" --title="DAP a.s." \
    --admin_user=admin --admin_password=admin --admin_email=admin@example.com --skip-email
fi

wp language core install cs_CZ --activate || true
wp option update timezone_string "Europe/Prague"
wp option update date_format "j. n. Y"
wp rewrite structure '/%postname%/' --hard
wp theme activate dap

# Úvodní stránka jako statická „Úvod“
HOME_ID=$(wp post list --post_type=page --name=uvod --field=ID)
[ -z "$HOME_ID" ] && HOME_ID=$(wp post create --post_type=page --post_title="Úvod" --post_name=uvod --post_status=publish --porcelain)
wp option update show_on_front page
wp option update page_on_front "$HOME_ID"

for P in "Služby:sluzby" "O nás:o-nas" "Certifikáty:certifikaty"; do
  T="${P%%:*}"; S="${P##*:}"
  [ -z "$(wp post list --post_type=page --name="$S" --field=ID)" ] && wp post create --post_type=page --post_title="$T" --post_name="$S" --post_status=publish
done

wp rewrite flush --hard
echo "Hotovo: $URL  (admin / admin – jen lokálně!)"
