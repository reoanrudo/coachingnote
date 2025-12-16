import { test, expect } from '@playwright/test';

test.describe('動画コーチングノートUI', () => {
  test.beforeEach(async ({ page }) => {
    // ログイン
    await page.goto('/login');
    await page.fill('input[name="email"]', 'test@example.com');
    await page.fill('input[name="password"]', 'password');
    await page.click('button[type="submit"]');
    await page.waitForURL('**/dashboard');
  });

  test('動画詳細ページ - Google風UI', async ({ page }) => {
    await page.goto('/videos/1');

    // ページが読み込まれるのを待つ
    await page.waitForLoadState('domcontentloaded');

    // スクリーンショット
    await page.screenshot({
      path: 'storage/app/screenshots/video-page-new-ui.png',
      fullPage: true
    });

    // UIの確認
    await expect(page.locator('.header')).toBeVisible();
    await expect(page.locator('.toolbar')).toBeVisible();
    await expect(page.locator('.side-panel')).toBeVisible();
  });

  test('ダッシュボード', async ({ page }) => {
    await page.goto('/dashboard');
    await page.screenshot({
      path: 'storage/app/screenshots/dashboard-logged-in.png',
      fullPage: true
    });
  });

  test('動画作成ページ', async ({ page }) => {
    await page.goto('/videos/create');
    await page.screenshot({
      path: 'storage/app/screenshots/video-create.png',
      fullPage: true
    });
  });
});
