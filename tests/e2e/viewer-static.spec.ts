import { expect, test } from '@playwright/test';
import { open, url } from './viewer';

// Quickstart scenarios 13 to 15: the page around the tool.
test('the page is whole without JavaScript, and says the viewer needs it', async ({ browser }) => {
    const context = await browser.newContext({ javaScriptEnabled: false });
    const page = await context.newPage();
    await page.goto(url);

    await expect(page.getByRole('heading', { name: 'Free vCard viewer', level: 1 })).toBeVisible();
    await expect(page.getByText(/The viewer needs JavaScript/)).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Questions people ask' })).toBeVisible();
    await context.close();
});

test('both converters link to the viewer, and the viewer to both', async ({ page }) => {
    await open(page);
    await expect(page.getByRole('link', { name: /vCard to CSV/ }).first()).toBeVisible();
    await expect(page.getByRole('link', { name: /CSV to vCard/ }).first()).toBeVisible();

    for (const path of ['/en/tools/vcard-to-csv/', '/en/tools/csv-to-vcard/']) {
        await page.goto(path);
        await expect(page.getByRole('link', { name: 'Open the vCard viewer' })).toHaveAttribute('href', url);
    }
});

test('on a narrow screen the record replaces the list, and back returns to it', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await open(page);
    await page.locator('section[aria-labelledby="vcard-viewer-title"] input[type="file"]').setInputFiles('tests/fixtures/viewer/duplicates.vcf');

    const list = page.getByRole('list', { name: 'Contacts' });
    await list.getByRole('button').nth(1).click();
    await expect(list).toBeHidden();
    await page.getByRole('button', { name: 'Back to contacts' }).click();
    await expect(list).toBeVisible();
    await expect(list.getByRole('button').nth(1)).toBeFocused();
});
