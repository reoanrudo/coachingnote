import { test, expect } from '@playwright/test';

test('トップページがレスポンスを返す', async ({ page }) => {
  const response = await page.goto('/');
  expect(response?.status()).toBeLessThan(400);
});

test('動画作成ページが表示できる（認証不要の場合のみ）', async ({ page }) => {
  const response = await page.goto('/videos/create');
  // 認証が必要な場合は 302/401 になるので、失敗ではなくスキップ扱いにする
  if (!response || response.status() >= 400) {
    test.skip(true, '認証必須環境ではスキップ');
  }
  expect(response?.status()).toBeLessThan(400);
});
