import { expect, test } from '@playwright/test';
import { acknowledge, add, converterSelector, download, goldenFile, goldenSettings, open, ready } from './csv-converter';

// Quickstart scenarios 1, 2 and 11: a spreadsheet in, the same bytes out as
// the engine's golden file, and not one request carrying a contact's details.
test('converts a CSV to the same bytes as the golden file, without sending anything', async ({ page }) => {
    const requests: string[] = [];
    page.on('request', (request) => requests.push(`${request.method()} ${request.url()} ${request.postData() ?? ''}`));

    await open(page);
    const before = requests.length;
    await add(page, 'common-headings.csv');
    await ready(page);
    await expect(page.getByText('1 file, 3 rows')).toBeVisible();

    await goldenSettings(page);
    await acknowledge(page);
    const bytes = await download(page);
    expect(bytes.equals(goldenFile('common-headings.3.0.vcf'))).toBe(true);
    await expect(page.getByText('Your vCard file is ready')).toBeVisible();

    const after = requests.slice(before);
    for (const request of after) {
        expect(request).not.toMatch(/alice|dupont|example\.com|555/i);
    }
    expect(after.every((request) => request.startsWith('GET '))).toBe(true);
});

test('the sample file converts, and start over clears everything', async ({ page }) => {
    await open(page);
    await page.getByRole('button', { name: 'Try it with a sample file' }).click();
    await ready(page);
    await expect(page.getByRole('cell', { name: 'Lucía García', exact: true })).toBeVisible();
    await expect(page.getByRole('button', { name: /^Download vCard, 6 contacts/ })).toBeDisabled();
    await acknowledge(page);
    await expect(page.getByRole('button', { name: /^Download vCard, 6 contacts/ })).toBeEnabled();

    await page.getByRole('button', { name: 'Clear all' }).click();
    await expect(page.getByRole('button', { name: 'Browse files' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeHidden();
});

test('values from a file are shown as text, never as markup', async ({ page }) => {
    await open(page);
    await add(page, 'injection.csv');
    await ready(page);
    await expect(page.locator(`${converterSelector} table img, ${converterSelector} table script`)).toHaveCount(0);
});
