# Cordygen Platform

Premium custom e-commerce ecosystem for Cordygen (Shnikh Agrobiotech Pvt. Ltd.).
Fresh monorepo, modular monolith backend. **M1.1: workspace + local infrastructure only.**

## Structure
- `apps/storefront` — Next.js public storefront (shell)
- `apps/customer` — Next.js customer dashboard (shell, separate boundary)
- `apps/backend` — Laravel modular monolith (`admin/ crm/ commerce/ cms/ ai/ integrations/` modules)
- `packages/` — ui, design-tokens, api-client, contracts
- `infrastructure/` — docker, nginx, deployment, backups
- `tests/` — e2e (Playwright), integration, security
- `docs/` — architecture, prd, api, decisions, acceptance

## Local setup (one command)
Prerequisites: Docker + Compose, Node 24 LTS.
```bash
make setup        # or: bash scripts/setup.sh
```
Local URLs: storefront http://localhost:3000 · customer http://localhost:3001 ·
backend health http://localhost:8000/api/v1/health · Mailpit http://localhost:8025 · S3 (SeaweedFS) http://localhost:8333

## Hard rules
- Local/sandbox/mock only. No live payment, shipping, WhatsApp or email credentials.
- Mock integrations refuse to run when `APP_ENV=production`.
- No secrets in git. `.env` is local-only; `.env.example` holds placeholders.
- Shopify / cordygen.in production is untouched by this repository.
- Branches: protected `main` + `development`, feature branches, CI + review before major merges.
