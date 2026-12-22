# Version lock (M1.1, verified 22 Dec 2026)
| Component | Locked | Notes |
|---|---|---|
| Node.js | 24 LTS | Next 16 needs >=20.9; Node 20 EOL; 24 chosen per owner preference after compatibility check |
| Next.js | 16.5.3 | exact-pinned |
| React | 19.3.1 | pairs R3F 9 |
| TypeScript | 5.9.3 | 7.x exists; 5.9 is the mature Next-supported line |
| PHP | 8.4 (Docker/CI) | Laravel 13 supports 8.3-8.6 |
| Laravel | 13.x (see composer.lock) | security fixes to Mar 2028 |
| Filament | 5.12.x + Livewire 4 | see composer.lock |
| PostgreSQL | 18.7 | deliberate: 19.0 is a fresh major; 18 supported to 2030 |
| Tailwind CSS | 4.3.5 | Filament themes need >=4.1 |
| Three.js / R3F / GSAP | 0.187.0 / 9.8.2 / 3.15.1 | R3F v10 alpha excluded |
| Redis | 8-alpine | queue/cache |
| Playwright | 1.66.1 | e2e |
