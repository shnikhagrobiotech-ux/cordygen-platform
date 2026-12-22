setup:
	bash scripts/setup.sh
up:
	docker compose up -d
down:
	docker compose down
test:
	npm run typecheck && npm run build
