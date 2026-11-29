#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"

# Bind Nginx to the port provided by Render (defaults to 10000 on Render)
sed -i "s/listen 80;/listen ${PORT};/g" /var/www/html/conf/nginx/nginx-site.conf
sed -i "s/listen \[::\]:80;/listen [::]:${PORT};/g" /var/www/html/conf/nginx/nginx-site.conf

# Default APP_URL to Render's injected external URL when not explicitly set
if [ -z "$APP_URL" ] && [ -n "$RENDER_EXTERNAL_URL" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

# Normalize Render's generateValue APP_KEY if it lacks Laravel's base64: prefix
if [ -n "$APP_KEY" ] && [[ "$APP_KEY" != base64:* ]] && [ "${#APP_KEY}" -ne 32 ]; then
    NORMALIZED_KEY=$(php -r '$k = getenv("APP_KEY"); $d = base64_decode($k, true); echo ($d !== false && strlen($d) === 32) ? "base64:" . $k : "base64:" . base64_encode(hash("sha256", $k, true));')
    export APP_KEY="$NORMALIZED_KEY"
fi

exec /start.sh
