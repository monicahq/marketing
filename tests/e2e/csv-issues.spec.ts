import { expect, test } from '@playwright/test';
import { add, open, ready } from './csv-converter';

// Quickstart scenarios 5 and 8.
test('lists what went wrong, row by row, and never a value', async ({ page }) => {
    await open(page);
    await add(page, 'ragged-rows.csv');
    await ready(page);

    await page.getByRole('button', { name: 'Show details' }).click();
    const issues = page.getByRole('table', { name: 'Issues found while reading your files' });
    await expect(issues.getByText('This row has more cells than there are columns. The extra cells were left out.')).toBeVisible();
    await expect(issues.getByRole('cell', { name: 'ragged-rows.csv' }).first()).toBeVisible();
    await expect(issues).not.toContainText('rosa@example.com');
});

test('a date read two ways waits for the reader to choose the order', async ({ page }) => {
    await open(page);
    await add(page, 'ambiguous-dates.csv');
    await ready(page);

    await expect(page.getByRole('cell', { name: '1990-04-03' })).toBeHidden();
    await page.getByLabel('Dates like 03/04/1990 mean').selectOption('dmy');
    await expect(page.getByRole('cell', { name: '1990-04-03' })).toBeVisible();
});

test('a spreadsheet is refused with a way out, beside a good file', async ({ page }) => {
    await open(page);
    await add(page, 'report.xlsx', 'common-headings.csv');
    await ready(page);

    await expect(page.getByText('Could not be read', { exact: true }).filter({ visible: true })).toBeVisible();
    await page.getByRole('button', { name: 'Show details' }).click();
    await expect(page.getByText(/save it as CSV UTF-8/)).toBeVisible();
    await expect(page.getByRole('button', { name: /^Download vCard, 3 contacts/ })).toBeVisible();
});

test('a batch with no contact cannot be downloaded, and says why', async ({ page }) => {
    await open(page);
    await add(page, 'email-only.csv');
    await ready(page);

    await expect(page.getByText('No contacts can be made yet')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Nothing to download' })).toBeDisabled();
    await page.getByText('Name contacts without a name after their company, email or phone').click();
    await expect(page.getByRole('button', { name: /^Download vCard, 3 contacts/ })).toBeVisible();
});
