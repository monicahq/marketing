import { expect, test } from '@playwright/test';
import { add, files, merge, mergeButton, open, section } from './merger';

// Quickstart scenario 9 and a tick made stale by a move.
test('incomplete records are left out only once the reader agrees', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'broken.vcf');

    await expect(page.getByText('2 records cannot be included')).toBeVisible();
    await expect(mergeButton(page)).toBeDisabled();
    await expect(section(page).getByText('Confirm that unreadable records can be left out.')).toBeVisible();

    await files(page).nth(1).getByRole('button', { name: 'Details' }).first().click();
    await expect(files(page).nth(1).getByText('No VERSION line')).toBeVisible();

    await page.getByText(/Continue with 4 readable contacts and leave out 2 incomplete records/).click();
    await expect(mergeButton(page)).toBeEnabled();

    const { bytes } = await merge(page);
    expect(bytes.toString('utf8').match(/BEGIN:VCARD/g)).toHaveLength(4);
    await expect(page.getByText('2 records could not be read and were left out')).toBeVisible();
});

test('moving a file after agreeing asks again', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'broken.vcf');
    await page.getByText(/Continue with/).click();
    await expect(mergeButton(page)).toBeEnabled();

    await section(page).getByRole('button', { name: 'Move broken.vcf up' }).click();
    await expect(page.getByLabel(/Continue with/)).not.toBeChecked();
    await expect(mergeButton(page)).toBeDisabled();
});
