import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { expect, type Download, type Page } from '@playwright/test';

export const fixtures = join(import.meta.dirname, '../fixtures/vcard');
export const golden = join(import.meta.dirname, '../contact-engine/golden');
export const url = '/en/tools/vcard-to-csv/';

/** The preview's rows, apart from the issues table's. */
export const previewRows = (page: Page) => page.getByRole('region', { name: 'Preview table, scrolls sideways' }).locator('tbody tr');

/** The converter, once its script has started. */
export async function open(page: Page, path = url) {
    await page.goto(path);
    const converter = page.locator('section[aria-labelledby="vcard-converter-title"]');
    await expect(converter).toHaveAttribute('data-ready', '');

    return converter;
}

/** Adds fixtures through the file input, as the picker would. */
export async function add(page: Page, ...names: string[]) {
    await page.locator('input[type="file"]').setInputFiles(names.map((name) => join(fixtures, name)));
}

export async function ready(page: Page) {
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeVisible();
}

export async function download(page: Page, name: RegExp = /^Download CSV/): Promise<Buffer> {
    const [file] = await Promise.all([page.waitForEvent('download'), page.getByRole('button', { name }).click()]);

    return read(file);
}

async function read(file: Download): Promise<Buffer> {
    const path = await file.path();

    return readFileSync(path);
}

export function goldenFile(name: string): Buffer {
    return readFileSync(join(golden, name));
}
