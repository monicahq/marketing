import { expect, test } from '@playwright/test';
import { open, url } from './csv-converter';

// Quickstart scenario 12.
test('the page reads whole, with its structured data', async ({ page }) => {
    await open(page);
    await expect(page.getByRole('heading', { level: 1 })).toHaveText('Free CSV to vCard converter');
    await expect(page.locator('nav[aria-label="Breadcrumb"] li')).toHaveCount(2);

    const graph = JSON.parse((await page.locator('script[type="application/ld+json"]').first().textContent()) ?? '{}') as { '@graph': { '@type': string }[] };
    expect(graph['@graph'].map((node) => node['@type'])).toContain('WebApplication');
    await expect(page.getByRole('link', { name: 'Convert vCard to CSV' })).toBeVisible();
});

test('a Turbo visit from the other converter starts this one', async ({ page }) => {
    await page.goto('/en/tools/vcard-to-csv/');
    await page.evaluate(() => (window as unknown as { Turbo: { visit: (url: string) => void } }).Turbo.visit('/en/tools/csv-to-vcard/'));
    await expect(page.locator('[data-csv-converter]')).toHaveAttribute('data-ready', '');
    await page.getByRole('button', { name: 'Try it with a sample file' }).click();
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeVisible();
});

test('nothing scrolls sideways on a phone, even with a file in', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 800 });
    await open(page);
    await page.getByRole('button', { name: 'Try it with a sample file' }).click();
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeVisible();
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(320);
});

test('the German page speaks German', async ({ page }) => {
    await page.goto('/de/werkzeuge/csv-zu-vcard/');
    await expect(page.locator('html')).toHaveAttribute('lang', 'de');
    await expect(page.locator('[data-csv-converter]')).toHaveAttribute('data-ready', '');
});

test('without JavaScript the page says the converter needs it', async ({ request }) => {
    const html = await (await request.get(url)).text();
    expect(html).toMatch(/<noscript>\s*<p[^>]*>The converter needs JavaScript/);
    expect(html).toMatch(/<section[^>]*class="js-only[^"]*"[^>]*data-md-skip/);
});
