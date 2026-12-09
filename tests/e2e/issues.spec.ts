import { expect, test } from '@playwright/test';
import { add, open, ready } from './converter';

// Quickstart scenario 4, and an unreadable file kept beside a valid one.
test('lists what went wrong, card by card, and never a value', async ({ page }) => {
    await open(page);
    await add(page, 'mixed-broken.vcf');
    await ready(page);

    await expect(page.getByText('1 contact could not be read. You can still download the others.')).toBeVisible();
    await page.getByRole('button', { name: 'Show details' }).click();
    const issues = page.getByRole('table', { name: 'Issues found while reading your files' });
    await expect(issues).toBeVisible();
    await expect(issues.getByText('This card holds nothing that can be exported, so it was skipped.')).toBeVisible();
    await expect(issues.getByRole('cell', { name: 'mixed-broken.vcf' }).first()).toBeVisible();
});

test('keeps the contacts of a good file beside one that is not a vCard', async ({ page }) => {
    await open(page);
    await add(page, 'not-a-vcard.vcf', 'google.vcf');
    await ready(page);

    await expect(page.getByText('Could not be read', { exact: true }).locator('visible=true')).toBeVisible();
    await expect(page.getByText('2 files, 2 contacts ready')).toBeVisible();
    await expect(page.getByRole('button', { name: /^Download CSV, 2 contacts/ })).toBeEnabled();
});

test('a batch with no contact cannot be downloaded, and says why', async ({ page }) => {
    await open(page);
    await add(page, 'not-a-vcard.vcf');
    await ready(page);

    await expect(page.getByText('No contacts could be read')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Nothing to download' })).toBeDisabled();
});
