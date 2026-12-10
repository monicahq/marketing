import { expect, test } from '@playwright/test';
import { add, open, ready } from './csv-converter';

// Quickstart scenarios 3 and 4, with the keyboard alone.
test('an unmatched column is matched from the keyboard', async ({ page }) => {
    await open(page);
    await add(page, 'crm-export.csv');
    await ready(page);

    const select = page.getByRole('combobox', { name: 'vCard field for Primary Email' });
    await expect(page.getByText(/Not matched yet/).first()).toBeVisible();
    await select.focus();
    await select.selectOption('email');
    await expect(select).toHaveValue('email');
    await expect(page.getByRole('combobox', { name: 'Which value Primary Email fills' })).toBeVisible();
    await expect(page.getByRole('combobox', { name: 'Label for Primary Email' })).toBeVisible();
});

test('two columns for one field block the download until one moves', async ({ page }) => {
    await open(page);
    await add(page, 'common-headings.csv');
    await ready(page);

    const company = page.getByRole('combobox', { name: /^vCard field for / }).nth(0);
    await company.selectOption('familyName');
    await expect(page.getByRole('button', { name: 'Fix the columns marked above' })).toBeDisabled();
    await expect(page.getByText(/Goes to the same field as/).first()).toBeVisible();

    await page.getByRole('button', { name: 'Match automatically again' }).click();
    await expect(page.getByRole('button', { name: /^Download vCard/ })).toBeVisible();
});
