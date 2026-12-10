import { expect, test } from '@playwright/test';
import { acknowledge, add, download, goldenFile, goldenSettings, open, ready } from './csv-converter';

// Quickstart scenario 6: each version writes what its golden file holds.
for (const version of ['4.0', '2.1'] as const) {
    test(`writes vCard ${version}`, async ({ page }) => {
        await open(page);
        await add(page, 'many-values.csv');
        await ready(page);
        await goldenSettings(page);
        await page.getByRole('radio', { name: new RegExp(`^vCard ${version.replace('.', '\\.')}`) }).check();
        await expect(page.getByText(new RegExp(`^vCard ${version.replace('.', '\\.')} ·`))).toBeVisible();
        await acknowledge(page);

        const bytes = await download(page);
        expect(bytes.equals(goldenFile(`many-values.${version}.vcf`))).toBe(true);
    });
}
