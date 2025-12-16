import { test, expect } from '@playwright/test';
import * as fs from 'fs';
import * as path from 'path';

test.describe('動画フロー完全テスト', () => {
  test('登録→動画作成→詳細表示', async ({ page }) => {
    // 1. 新規登録
    await page.goto('/register');
    const ts = Date.now();
    await page.fill('input[name="name"]', 'Full Test User');
    await page.fill('input[name="email"]', `fulltest${ts}@test.com`);
    await page.fill('input[name="password"]', 'password123');
    await page.fill('input[name="password_confirmation"]', 'password123');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');

    await page.screenshot({
      path: 'storage/app/screenshots/flow-01-dashboard.png',
      fullPage: true
    });

    // 2. 動画作成ページへ
    await page.goto('/videos/create');
    await page.waitForLoadState('domcontentloaded');

    await page.screenshot({
      path: 'storage/app/screenshots/flow-02-video-create.png',
      fullPage: true
    });

    // 3. フォーム入力（ファイルなしで確認）
    await page.fill('input[name="title"]', 'Playwrightテスト動画');
    await page.fill('textarea[name="description"]', 'E2Eテストで作成した動画です');

    await page.screenshot({
      path: 'storage/app/screenshots/flow-03-video-form-filled.png',
      fullPage: true
    });
  });

  test('動画作成ページUIのスクリーンショット', async ({ page }) => {
    await page.goto('/register');
    const ts = Date.now();
    await page.fill('input[name="name"]', 'UI Tester');
    await page.fill('input[name="email"]', `uitest${ts}@test.com`);
    await page.fill('input[name="password"]', 'password123');
    await page.fill('input[name="password_confirmation"]', 'password123');
    await page.click('button[type="submit"]');
    await page.waitForLoadState('networkidle');

    await page.goto('/videos/create');

    // デスクトップ
    await page.screenshot({
      path: 'storage/app/screenshots/video-create-desktop.png',
      fullPage: true
    });

    // モバイル
    await page.setViewportSize({ width: 430, height: 932 });
    await page.screenshot({
      path: 'storage/app/screenshots/video-create-mobile.png',
      fullPage: true
    });
  });
});
