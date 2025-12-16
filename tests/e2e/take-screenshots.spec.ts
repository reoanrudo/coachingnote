import { test, expect } from '@playwright/test';
import { join } from 'path';

const screenshotDir = join(process.cwd(), 'storage/app/screenshots');

const pages = [
  { name: 'homepage', url: '/', title: 'Homepage' },
  { name: 'login', url: '/login', title: 'Login Page' },
];

// Desktop screenshots (uses chromium project from config)
for (const page of pages) {
  test(`${page.title} - Desktop`, async ({ page: browserPage }) => {
    const response = await browserPage.goto(page.url, {
      waitUntil: 'domcontentloaded',
      timeout: 15000
    });

    // Verify page loads successfully
    const status = response?.status() || 0;
    expect(status).toBeLessThan(400);

    // Wait a bit for any dynamic content
    await browserPage.waitForTimeout(1000);

    // Take screenshot
    await browserPage.screenshot({
      path: join(screenshotDir, `${page.name}-desktop.png`),
      fullPage: true,
    });

    console.log(`✓ Screenshot saved: ${page.name}-desktop.png (status: ${status})`);
  });
}
