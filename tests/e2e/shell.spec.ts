import { test, expect } from '@playwright/test';
test('storefront shell loads', async ({ page }) => {
  await page.goto('/');
  await expect(page.getByRole('heading', { name: /Cordygen Storefront/ })).toBeVisible();
});
test('health endpoint ok', async ({ request }) => {
  const res = await request.get('/api/health');
  expect(res.ok()).toBeTruthy();
});
