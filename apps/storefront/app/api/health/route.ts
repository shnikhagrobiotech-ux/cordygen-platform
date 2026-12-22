export function GET() { return Response.json({ status: 'ok', app: 'storefront', env: process.env.NEXT_PUBLIC_APP_ENV ?? 'local' }); }
