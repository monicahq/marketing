import { expect, test } from '@playwright/test';
import { add, download, open, previewRows, ready } from './converter';

// Quickstart scenarios 5 and 6.
test('no column means no download, and reset brings the nine back', async ({ page }) => {
    await open(page);
    await add(page, 'google.vcf');
    await ready(page);

    await page.getByRole('button', { name: 'Choose columns' }).click();
    await page.getByRole('button', { name: 'Select none' }).click();
    await expect(page.getByRole('button', { name: 'Choose at least one column' })).toBeDisabled();

    await page.getByRole('button', { name: 'Reset defaults' }).click();
    await expect(page.getByText('9 of 20 fields')).toBeVisible();
    await expect(page.getByRole('button', { name: /^Download CSV/ })).toBeEnabled();
});

test('semicolons and no BOM change the file, not the preview', async ({ page }) => {
    await open(page);
    await add(page, 'google.vcf');
    await ready(page);
    const firstCell = await previewRows(page).locator('td').first().textContent();

    await page.getByRole('button', { name: 'Semicolon' }).click();
    await page.getByText('UTF-8 BOM (Excel compatibility)').click();
    await expect(page.getByText('semicolon separated · UTF-8', { exact: false })).toBeVisible();
    expect(await previewRows(page).locator('td').first().textContent()).toBe(firstCell);

    const bytes = await download(page);
    expect(bytes.subarray(0, 3).equals(Buffer.from([0xef, 0xbb, 0xbf]))).toBe(false);
    expect(bytes.toString('utf8').split('\r\n')[0]).toContain(';');
});

test('the search filters the preview and keeps every contact in the file', async ({ page }) => {
    await open(page);
    await add(page, 'apple-icloud.vcf');
    await ready(page);

    await page.getByRole('searchbox', { name: 'Search the preview' }).fill('theo');
    await expect(page.getByText('1 contact matches in the preview. Every contact will be exported.').first()).toBeVisible();
    await expect(previewRows(page)).toHaveCount(1);
    await expect(page.getByRole('button', { name: 'Download CSV, 3 contacts' })).toBeEnabled();
});
