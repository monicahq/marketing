import { expect, test } from '@playwright/test';
import { add, files, open, url } from './merger';

// Quickstart scenario 16, the links between the tools, and a narrow screen.
test('the page is whole without JavaScript, and says the merger needs it', async ({ browser }) => {
    const context = await browser.newContext({ javaScriptEnabled: false });
    const page = await context.newPage();
    await page.goto(url);

    await expect(page.getByRole('heading', { name: 'Free vCard merger', level: 1 })).toBeVisible();
    await expect(page.getByText(/The merger needs JavaScript/)).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Combining files is not the same as merging duplicates' })).toBeVisible();
    await expect(page.getByRole('heading', { name: 'Questions people ask' })).toBeVisible();
    await context.close();
});

test('the other tools link to the merger', async ({ page }) => {
    for (const path of ['/en/tools/vcard-to-csv/', '/en/tools/csv-to-vcard/', '/en/tools/vcard-viewer/']) {
        await page.goto(path);
        await expect(page.locator(`main a[href="${url}"]`).first()).toBeVisible();
    }
});

test('the merger fits a 320 pixel screen', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 720 });
    await open(page);
    await add(page, 'a.vcf', 'b.vcf');

    await expect(files(page)).toHaveCount(2);
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBeLessThanOrEqual(320);
});
