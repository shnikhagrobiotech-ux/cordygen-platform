#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
[ -f .env ] || cp .env.example .env
if ! grep -q '^APP_KEY=base64:' .env; then
  KEY="base64:$(head -c 32 /dev/urandom | base64)"
  if grep -q '^APP_KEY=' .env; then sed -i.bak "s|^APP_KEY=.*|APP_KEY=$KEY|" .env && rm -f .env.bak; else echo "APP_KEY=$KEY" >> .env; fi
fi
node scripts/validate-env.mjs
docker compose up -d --build
echo "Waiting for backend..."
for i in $(seq 1 40); do curl -fs http://localhost:8000/api/v1/health >/dev/null 2>&1 && break || sleep 5; done
docker compose exec -T backend php artisan tinker --execute="try { (new Aws\S3\S3Client(['version'=>'latest','region'=>env('AWS_DEFAULT_REGION'),'endpoint'=>env('AWS_ENDPOINT'),'use_path_style_endpoint'=>true,'credentials'=>['key'=>env('AWS_ACCESS_KEY_ID'),'secret'=>env('AWS_SECRET_ACCESS_KEY')]]))->createBucket(['Bucket'=>env('AWS_BUCKET')]); echo 'bucket-created'; } catch (Throwable \$e) { echo 'bucket:'.\$e->getMessage(); }"
docker compose exec -T backend php artisan migrate --force
docker compose exec -T backend php artisan db:seed --force || true
echo "Storefront http://localhost:3000 | Customer http://localhost:3001 | Backend http://localhost:8000/api/v1/health | Mailpit http://localhost:8025 | S3 http://localhost:8333"
