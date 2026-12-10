import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { expect, type Download, type Page } from '@playwright/test';

export const fixtures = join(import.meta.dirname, '../fixtures/merger');
export const url = '/en/tools/vcard-merger/';
export const section = (page: Page) => page.locator('section[aria-labelledby="vcard-merger-title"]');

/** The merger, once its script has started. */
export async function open(page: Page, path = url) {
    await page.goto(path);
    await expect(section(page)).toHaveAttribute('data-ready', '');

    return section(page);
}

/** Adds fixtures through the file input, as the picker would. */
export async function add(page: Page, ...names: string[]) {
    await section(page).locator('input[type="file"]').setInputFiles(names.map((name) => join(fixtures, name)));
}

export const files = (page: Page) => section(page).locator('[data-file]');
export const mergeButton = (page: Page) => section(page).locator('[data-merge]');

/** Presses the merge button and returns the file saved and its bytes. */
export async function merge(page: Page): Promise<{ download: Download; bytes: Buffer }> {
    const [download] = await Promise.all([page.waitForEvent('download'), mergeButton(page).click()]);

    return { download, bytes: readFileSync(await download.path()) };
}

export function fixture(name: string): Buffer {
    return readFileSync(join(fixtures, name));
}
