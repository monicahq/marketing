import { expect, test } from '@playwright/test';
import { add, list, open, row } from './viewer';

// Quickstart scenarios 4 and 5: search, sort and filters, together.
test('search finds a contact by a folded name or by phone digits', async ({ page }) => {
    await open(page);
    await add(page, 'bom-crlf-multibyte.vcf', 'duplicates.vcf');
    const search = page.getByRole('searchbox', { name: 'Search contacts' });

    await search.fill('elise');
    await expect(list(page).getByRole('button')).toHaveCount(1);
    await expect(row(page, /Élise Fabre/)).toBeVisible();

    await search.fill('155500000');
    await expect(row(page, /Jean Dupont/)).toBeVisible();
    await expect(list(page).getByRole('button')).toHaveCount(1);

    await search.fill('nobody at all');
    await expect(page.getByText('No contact matches')).toBeVisible();
    await page.getByRole('button', { name: 'Clear search and filters' }).first().click();
    await expect(list(page).getByRole('button')).toHaveCount(8);
});

test('filters in a group widen the list, filters across groups narrow it', async ({ page }) => {
    await open(page);
    await add(page, 'duplicates.vcf', 'lf-only.vcf');
    await page.getByRole('button', { name: 'Filters', exact: true }).click();

    // duplicates.vcf: Jean Dupont with an email, Jean Dupont with a phone,
    // and three more; lf-only.vcf: two cards, one with an email.
    const rows = () => list(page).getByRole('button').count();
    await expect.poll(rows).toBe(7);
    await page.getByRole('button', { name: /^Has email/ }).click();
    await expect.poll(rows).toBeLessThan(7);
    const withEmail = await rows();
    await page.getByRole('button', { name: /^Has phone/ }).click();
    await expect.poll(rows).toBeGreaterThan(withEmail);

    await page.getByRole('button', { name: /^lf-only\.vcf/ }).click();
    await expect(list(page).getByRole('button').filter({ hasText: 'Jean Dupont' })).toHaveCount(0);
    await expect(list(page).getByRole('button', { name: /Line Feed/ })).toBeVisible();
    await expect(page.getByRole('button', { name: 'Filters (3)' })).toBeVisible();
});

test('sorting by name keeps duplicates in file order, and the direction flips', async ({ page }) => {
    await open(page);
    await add(page, 'bom-crlf-multibyte.vcf');
    const names = () => list(page).getByRole('button').locator('span.truncate:first-child').allTextContents();
    const direction = page.getByRole('button', { name: /^Sort direction/ });

    await expect(direction).toBeDisabled();
    await page.getByRole('combobox', { name: 'Sort by' }).selectOption('displayName');
    await expect.poll(names).toEqual(['Élise Fabre', 'Zoë Ångström', '山田 太郎']);
    await direction.click();
    await expect.poll(names).toEqual(['山田 太郎', 'Zoë Ångström', 'Élise Fabre']);
});
