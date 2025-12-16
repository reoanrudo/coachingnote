import { test, expect } from '@playwright/test';

test.describe('動画ページUI確認', () => {
  test.beforeEach(async ({ page }) => {
    // 新規登録してログイン
    await page.goto('/register');
    const ts = Date.now();
    await page.fill('input[name="name"]', 'Video Tester');
    await page.fill('input[name="email"]', `video${ts}@test.com`);
    await page.fill('input[name="password"]', 'password123');
    await page.fill('input[name="password_confirmation"]', 'password123');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');
  });

  test('動画作成ページ', async ({ page }) => {
    await page.goto('/videos/create');
    await page.waitForLoadState('domcontentloaded');

    await page.screenshot({
      path: 'storage/app/screenshots/video-create-page.png',
      fullPage: true
    });

    // フォームが表示されているか確認
    await expect(page.locator('input[name="title"]')).toBeVisible();
  });

  test('動画詳細ページ - 新しいGoogle風UI', async ({ page }) => {
    await page.goto('/videos/1');
    await page.waitForLoadState('domcontentloaded');

    await page.screenshot({
      path: 'storage/app/screenshots/video-show-new-ui.png',
      fullPage: true
    });
  });

  test('動画詳細ページ - モバイル表示', async ({ page }) => {
    await page.setViewportSize({ width: 430, height: 932 });
    await page.goto('/videos/1');
    await page.waitForLoadState('domcontentloaded');

    await page.screenshot({
      path: 'storage/app/screenshots/video-show-mobile.png',
      fullPage: true
    });
  });
});
