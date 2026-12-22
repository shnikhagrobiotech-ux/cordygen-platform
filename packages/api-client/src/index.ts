import type { HealthResponse } from '@cordygen/contracts';
export async function fetchBackendHealth(baseUrl: string): Promise<HealthResponse> {
  const res = await fetch(`${baseUrl}/api/v1/health`, { cache: 'no-store' });
  // 503 with a health payload means "degraded", which is still a valid health answer.
  const body = (await res.json().catch(() => null)) as HealthResponse | null;
  if (!body || typeof body.status !== 'string') throw new Error(`Backend health check failed: ${res.status}`);
  return body;
}
