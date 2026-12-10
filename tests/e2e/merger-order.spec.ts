import { expect, test } from '@playwright/test';
import { add, fixture, files, merge, open, section } from './merger';

// Quickstart scenario 3, removal and the repeated file.
test('moving a file with the keyboard changes the order of the output', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'b.vcf');

    await section(page).getByRole('button', { name: 'Move b.vcf up' }).click();
    await expect(section(page).locator('[aria-live="polite"]')).toHaveText('b.vcf moved to position 1');
    await expect(files(page).first()).toContainText('b.vcf');

    const { bytes } = await merge(page);
    const b = fixture('b.vcf');
    expect(bytes.toString('utf8').startsWith(b.toString('utf8').split(/\r?\n/)[0] ?? '')).toBe(true);
    expect(bytes.toString('utf8').indexOf('Noor')).toBeLessThan(bytes.toString('utf8').indexOf('Théo'));
});

test('removing a file moves the keyboard to the next one', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'b.vcf', 'ascii.vcf');

    await section(page).getByRole('button', { name: 'Remove b.vcf' }).click();
    await expect(files(page)).toHaveCount(2);
    await expect(section(page).getByRole('button', { name: 'Remove ascii.vcf' })).toBeFocused();
});

test('the same file added twice is flagged as a possible repeat', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf');
    await add(page, 'a.vcf');

    await expect(files(page)).toHaveCount(2);
    await expect(files(page).nth(1).getByText('Possible repeat')).toBeVisible();
    await expect(files(page).nth(0).getByText('Possible repeat')).toBeHidden();
});

test('clear all asks first', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'b.vcf');

    await section(page).locator('[data-clear]').click();
    await expect(page.getByText('Remove all 2 files from this page?')).toBeVisible();
    await page.getByRole('button', { name: 'Keep files' }).click();
    await expect(files(page)).toHaveCount(2);

    await section(page).locator('[data-clear]').click();
    await section(page).locator('[data-clear-confirm]').click();
    await expect(files(page)).toHaveCount(0);
});
