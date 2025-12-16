import { test, expect } from '@playwright/test';

test.describe('新しいGoogle風UI確認', () => {
  test('ログインしてダッシュボードを表示', async ({ page }) => {
    // ログイン
    await page.goto('/login');
    await page.fill('input[name="email"]', 'test@example.com');
    await page.fill('input[name="password"]', 'password');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');

    // スクリーンショット
    await page.screenshot({
      path: 'storage/app/screenshots/dashboard.png',
      fullPage: true
    });

    expect(page.url()).toContain('dashboard');
  });

  test('トップページのスクリーンショット', async ({ page }) => {
    await page.goto('/');
    await page.screenshot({
      path: 'storage/app/screenshots/home.png',
      fullPage: true
    });
  });

  test('ログインページのスクリーンショット', async ({ page }) => {
    await page.goto('/login');
    await page.screenshot({
      path: 'storage/app/screenshots/login.png',
      fullPage: true
    });
  });
});
