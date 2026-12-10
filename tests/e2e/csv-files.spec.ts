import { expect, test } from '@playwright/test';
import { add, open, ready } from './csv-converter';

// Quickstart scenarios 7 and 9.
test('files with the same columns share one mapping', async ({ page }) => {
    await open(page);
    await add(page, 'common-headings.csv', 'crm-export.csv');
    await ready(page);
    await expect(page.getByRole('heading', { name: 'Match your columns' })).toHaveCount(2);
});

test('the CSV settings read the file again', async ({ page }) => {
    await open(page);
    await add(page, 'semicolon-1252.csv');
    await ready(page);

    await expect(page.getByRole('cell', { name: 'Hélène Lefèvre', exact: true })).toBeVisible();
    await page.getByText('CSV settings').click();
    await page.getByRole('combobox', { name: 'Encoding' }).selectOption('utf-8');
    await expect(page.getByRole('cell', { name: 'Hélène Lefèvre', exact: true })).toBeHidden();
    await page.getByRole('combobox', { name: 'Encoding' }).selectOption('windows-1252');
    await expect(page.getByRole('cell', { name: 'Hélène Lefèvre', exact: true })).toBeVisible();
});
