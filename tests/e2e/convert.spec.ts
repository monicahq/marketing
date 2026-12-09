import { expect, test } from '@playwright/test';
import { add, download, goldenFile, open, ready } from './converter';

// Quickstart scenarios 2, 3 and 10: a file in, the same bytes out as the
// engine's golden file, and not one request carrying a contact's details.
test('converts a file to the same bytes as the golden file, without sending anything', async ({ page }) => {
    const requests: string[] = [];
    page.on('request', (request) => requests.push(`${request.method()} ${request.url()} ${request.postData() ?? ''}`));

    await open(page);
    const before = requests.length;
    await add(page, 'apple-icloud.vcf');
    await ready(page);

    await expect(page.getByText('1 file, 3 contacts ready')).toBeVisible();
    await expect(page.getByRole('table', { name: /Previewing 3 of 3 contacts/ })).toBeVisible();

    await page.getByRole('button', { name: 'Choose columns' }).click();
    await page.getByRole('button', { name: 'Select all' }).click();
    const bytes = await download(page);
    expect(bytes.equals(goldenFile('apple-icloud.standard.csv'))).toBe(true);
    await expect(page.getByText('Your CSV is ready')).toBeVisible();

    // The worker's own script is the only thing fetched after the page, and
    // nothing at all carries a value from the file.
    const after = requests.slice(before);
    for (const request of after) {
        expect(request).not.toMatch(/alice|martin|northwind|555|example\.com/i);
    }
    expect(after.every((request) => request.startsWith('GET '))).toBe(true);
});

test('the sample file converts, and start over clears everything', async ({ page }) => {
    await open(page);
    await page.getByRole('button', { name: 'Try it with a sample file' }).click();
    await ready(page);
    await expect(page.getByText('1 file, 6 contacts ready')).toBeVisible();
    await expect(page.getByRole('cell', { name: 'Lucía', exact: true })).toBeVisible();

    await page.getByRole('button', { name: 'Clear all' }).click();
    await expect(page.getByRole('button', { name: 'Browse files' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeHidden();
});

test('values from a file are shown as text, never as markup', async ({ page }) => {
    await open(page);
    await add(page, 'formula-injection.vcf');
    await ready(page);
    await expect(page.locator('section[aria-labelledby="vcard-converter-title"] table img, section[aria-labelledby="vcard-converter-title"] table script')).toHaveCount(0);
});
