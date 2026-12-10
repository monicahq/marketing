import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { expect, type Page } from '@playwright/test';

export const fixtures = join(import.meta.dirname, '../fixtures/csv');
export const golden = join(import.meta.dirname, '../contact-engine/golden-vcard');
export const url = '/en/tools/csv-to-vcard/';

export const converterSelector = 'section[aria-labelledby="csv-converter-title"]';

/** The CSV to vCard converter, once its script has started. */
export async function open(page: Page, path = url) {
    await page.goto(path);
    const converter = page.locator(converterSelector);
    await expect(converter).toHaveAttribute('data-ready', '');

    return converter;
}

/** Adds fixtures through the file input, as the picker would. */
export async function add(page: Page, ...names: string[]) {
    await page.locator(`${converterSelector} input[type="file"]`).setInputFiles(names.map((name) => join(fixtures, name)));
}

export async function ready(page: Page) {
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeVisible();
}

/** The golden files' settings: dates read day first, and names made up for rows without one. */
export async function goldenSettings(page: Page) {
    await page.getByLabel('Dates like 03/04/1990 mean').selectOption('dmy');
    await page.getByText('Name contacts without a name after their company, email or phone').click();
}

/** Accepts what will be left out, when the converter asks. */
export async function acknowledge(page: Page) {
    const label = page.getByText('I understand, download the rest');

    if (await label.isVisible()) {
        await label.click();
        await expect(page.getByRole('checkbox', { name: 'I understand, download the rest' })).toBeChecked();
    }
}

export async function download(page: Page): Promise<Buffer> {
    const [file] = await Promise.all([page.waitForEvent('download'), page.getByRole('button', { name: /^Download vCard/ }).click()]);

    return readFileSync(await file.path());
}

export function goldenFile(name: string): Buffer {
    return readFileSync(join(golden, name));
}
