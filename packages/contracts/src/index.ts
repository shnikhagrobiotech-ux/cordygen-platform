export interface HealthResponse { status: 'ok' | 'degraded'; app: string; env: string; checks?: Record<string, string>; }
export interface ApiError { error: { code: string; message: string; request_id?: string } }
