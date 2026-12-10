import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { expect, type Page } from '@playwright/test';

export const fixtures = join(import.meta.dirname, '../fixtures/viewer');
export const url = '/en/tools/vcard-viewer/';

/** The viewer, once its script has started. */
export async function open(page: Page, path = url) {
    await page.goto(path);
    const viewer = page.locator('section[aria-labelledby="vcard-viewer-title"]');
    await expect(viewer).toHaveAttribute('data-ready', '');

    return viewer;
}

/** Adds fixtures through the file input, as the picker would. */
export async function add(page: Page, ...names: string[]) {
    await page.locator('section[aria-labelledby="vcard-viewer-title"] input[type="file"]').setInputFiles(names.map((name) => join(fixtures, name)));
}

export const list = (page: Page) => page.getByRole('list', { name: 'Contacts' });
export const row = (page: Page, name: string | RegExp) => list(page).getByRole('button', { name });

export function fixture(name: string): Buffer {
    return readFileSync(join(fixtures, name));
}
