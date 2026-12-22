import { EnvBadge, TokenSwatches } from '@cordygen/ui';
import { fetchBackendHealth } from '@cordygen/api-client';
export const dynamic = 'force-dynamic';
export default async function Page() {
  const env = process.env.NEXT_PUBLIC_APP_ENV ?? 'local';
  const backend = process.env.BACKEND_URL ?? 'http://localhost:8000';
  let health = 'unreachable';
  try { health = (await fetchBackendHealth(backend)).status; } catch { health = 'unreachable'; }
  return (<main style={{ fontFamily: 'system-ui, sans-serif', padding: 32, maxWidth: 880, margin: '0 auto' }}>
    <h1>Cordygen Storefront <EnvBadge env={env} /></h1>
    <p>Application shell only (M1.1). No final design, no product content.</p>
    <p>Backend health: <strong>{health}</strong></p>
    <TokenSwatches />
  </main>);
}
