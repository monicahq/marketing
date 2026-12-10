import { expect, test } from '@playwright/test';
import { open, url } from './converter';

// Quickstart scenarios 1, 11 and 12.
test('the page reads whole, with its structured data', async ({ page }) => {
    await open(page);
    await expect(page.getByRole('heading', { level: 1 })).toHaveText('Free vCard to CSV converter');
    await expect(page.locator('nav[aria-label="Breadcrumb"] li')).toHaveCount(2);

    const graph = JSON.parse((await page.locator('script[type="application/ld+json"]').first().textContent()) ?? '{}') as { '@graph': { '@type': string }[] };
    expect(graph['@graph'].map((node) => node['@type'])).toContain('WebApplication');
});

test('other pages never fetch the converter', async ({ page }) => {
    const scripts: string[] = [];
    page.on('request', (request) => request.resourceType() === 'script' && scripts.push(request.url()));
    await page.goto('/en/pricing/');
    await expect(page.locator('h1')).toBeVisible();
    await page.waitForLoadState('networkidle');
    expect(scripts.filter((script) => /controller|worker/.test(script))).toEqual([]);
});

test('a Turbo visit to the converter starts it', async ({ page }) => {
    await page.goto('/en/');
    await page.evaluate(() => (window as unknown as { Turbo: { visit: (url: string) => void } }).Turbo.visit('/en/tools/vcard-to-csv/'));
    await expect(page.locator('[data-vcard-converter]')).toHaveAttribute('data-ready', '');
    await page.getByRole('button', { name: 'Try it with a sample file' }).click();
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeVisible();
});

test('nothing scrolls sideways on a phone', async ({ page }) => {
    await page.setViewportSize({ width: 375, height: 800 });
    await open(page);
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(375);
});

test('the converter is reached and used with the keyboard alone', async ({ page }) => {
    await open(page);
    await page.getByRole('button', { name: 'Try it with a sample file' }).focus();
    await page.keyboard.press('Enter');
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeVisible();
    await page.getByRole('radio', { name: /^Google Contacts/ }).focus();
    await page.keyboard.press('ArrowDown');
    await expect(page.getByRole('radio', { name: /^Microsoft Outlook/ })).toBeChecked();
});

test('the French page speaks French and keeps the CSV headers English', async ({ page }) => {
    await page.goto('/fr/outils/vcard-en-csv/');
    await expect(page.locator('html')).toHaveAttribute('lang', 'fr');
    await page.getByRole('button', { name: /exemple/i }).click();
    await expect(page.getByRole('columnheader', { name: 'First Name' })).toBeVisible();
});

// Read from the served HTML: a browser driven with scripts turned off still
// parses <noscript> as if they ran, so it cannot show what a reader without
// JavaScript sees.
test('without JavaScript the page says the converter needs it', async ({ request }) => {
    const html = await (await request.get(url)).text();
    expect(html).toMatch(/<noscript>\s*<p[^>]*>The converter needs JavaScript/);
    expect(html).toMatch(/<section[^>]*class="js-only[^"]*"[^>]*data-md-skip/);
    expect(html).toContain('<style>.js-only { display: none !important }</style>');
});
