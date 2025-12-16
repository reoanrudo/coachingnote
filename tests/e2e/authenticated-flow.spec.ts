import { test, expect } from '@playwright/test';
import path from 'path';
import fs from 'fs';

const email = process.env.E2E_EMAIL;
const password = process.env.E2E_PASSWORD;
const videoPath = process.env.E2E_VIDEO;
const hasCreds = Boolean(email && password);
const hasVideo = Boolean(videoPath && fs.existsSync(videoPath));

test.describe('認証済みフロー', () => {
  test.beforeAll(() => {
    test.skip(!hasCreds, 'E2E_EMAIL / E2E_PASSWORD を指定してください');
    test.skip(!hasVideo, 'E2E_VIDEO にアップロード用動画ファイルを指定してください');
  });

  test('動画アップロード→表示まで', async ({ page }) => {
    // ログイン
    const login = await page.goto('/login');
    expect(login?.status()).toBeLessThan(400);
    await page.fill('input[name="email"]', email!);
    await page.fill('input[name="password"]', password!);
    await page.click('button[type="submit"], button:has-text("ログイン")');
    await page.waitForLoadState('networkidle');

    // 動画作成ページへ
    const createRes = await page.goto('/videos/create');
    expect(createRes?.status()).toBeLessThan(400);

    await page.fill('input[name="title"]', `E2E動画 ${Date.now()}`);
    await page.fill('textarea[name="description"]', 'Playwright E2E でアップロードしたテスト動画です。');

    const resolved = path.resolve(videoPath!);
    await page.setInputFiles('input[type="file"][name="file"]', resolved);

    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle' }),
      page.click('button[type="submit"], button:has-text("アップロード")'),
    ]);

    // 詳細ページで動画プレイヤーが表示されることを確認
    await expect(page.locator('video')).toBeVisible();
    await expect(page).toHaveURL(/\/videos\/\d+/);
  });
});
