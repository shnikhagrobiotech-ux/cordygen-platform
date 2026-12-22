export function GET() { return Response.json({ status: 'ok', app: 'customer', env: process.env.NEXT_PUBLIC_APP_ENV ?? 'local' }); }
