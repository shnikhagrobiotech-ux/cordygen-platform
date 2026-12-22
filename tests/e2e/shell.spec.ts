import { test, expect } from '@playwright/test';
test('storefront shell loads in browser', async ({ page }) => {
  await page.goto(process.env.E2E_STOREFRONT_URL ?? 'http://localhost:3000/');
  await expect(page.getByRole('heading', { name: /Cordygen Storefront/ })).toBeVisible();
  await expect(page.getByText(/Backend health:/)).toBeVisible();
});
test('customer portal shell loads in browser', async ({ page }) => {
  await page.goto(process.env.E2E_CUSTOMER_URL ?? 'http://localhost:3001/');
  await expect(page.getByRole('heading', { name: /Cordygen Customer/ })).toBeVisible();
});
test('health endpoints return ok JSON', async ({ request }) => {
  for (const url of ['http://localhost:3000/api/health', 'http://localhost:3001/api/health']) {
    const res = await request.get(url);
    expect(res.ok()).toBeTruthy();
    expect((await res.json()).status).toBe('ok');
  }
});
