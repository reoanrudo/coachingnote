import { test, expect } from '@playwright/test';

test.describe('UIスクリーンショット', () => {
  test('ログインページ', async ({ page }) => {
    await page.goto('/login');
    await page.screenshot({
      path: 'storage/app/screenshots/01-login.png',
      fullPage: true
    });
  });

  test('登録ページ', async ({ page }) => {
    await page.goto('/register');
    await page.screenshot({
      path: 'storage/app/screenshots/02-register.png',
      fullPage: true
    });
  });

  test('ホームページ', async ({ page }) => {
    await page.goto('/');
    await page.screenshot({
      path: 'storage/app/screenshots/03-home.png',
      fullPage: true
    });
  });

  test('登録してログイン', async ({ page }) => {
    // 新規ユーザーで登録
    await page.goto('/register');
    const timestamp = Date.now();
    await page.fill('input[name="name"]', 'Playwright User');
    await page.fill('input[name="email"]', `playwright${timestamp}@test.com`);
    await page.fill('input[name="password"]', 'password123');
    await page.fill('input[name="password_confirmation"]', 'password123');

    await page.screenshot({
      path: 'storage/app/screenshots/04-register-filled.png',
      fullPage: true
    });

    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');

    await page.screenshot({
      path: 'storage/app/screenshots/05-after-register.png',
      fullPage: true
    });
  });
});
