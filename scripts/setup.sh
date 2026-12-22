#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
[ -f .env ] || cp .env.example .env
node scripts/validate-env.mjs
docker compose up -d --build
docker compose exec backend php artisan migrate --force
docker compose exec backend php artisan db:seed --force || true
echo "Storefront http://localhost:3000 | Customer http://localhost:3001 | Backend http://localhost:8000/api/v1/health | Mailpit http://localhost:8025 | MinIO http://localhost:9001"
