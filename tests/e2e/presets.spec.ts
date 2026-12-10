import { expect, test } from '@playwright/test';
import { add, download, goldenFile, open, ready } from './converter';

// Quickstart scenario 7.
test('Outlook warns about the contacts it cannot hold whole, and Standard is one click away', async ({ page }) => {
    await open(page);
    await add(page, 'many-values.vcf');
    await ready(page);

    await page.getByRole('radio', { name: /^Microsoft Outlook/ }).check();
    await expect(page.getByText('1 contact has values Microsoft Outlook cannot hold')).toBeVisible();
    const bytes = await download(page);
    expect(bytes.equals(goldenFile('many-values.outlook.csv'))).toBe(true);

    await page.getByRole('button', { name: 'Use Standard CSV instead' }).click();
    await expect(page.getByRole('radio', { name: /^Standard CSV/ })).toBeChecked();
    await expect(page.getByText('semicolon separated', { exact: false })).toBeHidden();
});

test('Google Contacts writes the golden file', async ({ page }) => {
    await open(page);
    await add(page, 'thunderbird.vcf');
    await ready(page);

    await page.getByRole('radio', { name: /^Google Contacts/ }).check();
    await expect(page.getByText('contacts-google.csv')).toBeVisible();
    expect((await download(page)).equals(goldenFile('thunderbird.google.csv'))).toBe(true);
});
