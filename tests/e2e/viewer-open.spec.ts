import { expect, test } from '@playwright/test';
import { add, list, open, row } from './viewer';

// Quickstart scenarios 1 to 3: a file opens, its records are listed in file
// order, the first is selected, and nothing from it leaves the page.
test('opens a file and shows its contacts, without sending anything', async ({ page }) => {
    const requests: string[] = [];
    page.on('request', (request) => requests.push(`${request.method()} ${request.url()} ${request.postData() ?? ''}`));

    await open(page);
    const before = requests.length;
    await add(page, 'icloud-groups.vcf');

    await expect(page.getByText('2 contacts', { exact: true })).toBeVisible();
    await expect(list(page).getByRole('button')).toHaveCount(2);
    await expect(page.getByRole('heading', { name: 'Alice Martin', level: 3 })).toBeVisible();
    await expect(page.getByText('Lead designer · Studio North')).toBeVisible();
    await expect(page.getByRole('tabpanel', { name: 'Overview' }).getByText('alice.martin@example.com')).toBeVisible();

    const after = requests.slice(before);
    for (const request of after) {
        expect(request).not.toMatch(/alice|martin|studio|555|example\.com/i);
    }
    expect(after.every((request) => request.startsWith('GET '))).toBe(true);
});

test('the sample is fetched only when asked for, and clear all empties the viewer', async ({ page }) => {
    const samples: string[] = [];
    page.on('request', (request) => request.url().includes('/assets/tools/viewer-') && samples.push(request.url()));

    await open(page);
    expect(samples).toEqual([]);

    await page.getByRole('button', { name: 'Try with sample contacts' }).click();
    await expect(page.getByText(/40 records in 2 files/)).toBeVisible();
    expect(samples).toHaveLength(2);

    await page.getByRole('button', { name: 'Clear all' }).click();
    await expect(page.getByRole('button', { name: 'Choose vCard files' })).toBeVisible();
    await expect(list(page)).toBeHidden();
});

test('values from a file are shown as text, never as markup', async ({ page }) => {
    await open(page);
    await add(page, 'hostile.vcf');

    await expect(row(page, /<img src=x/)).toBeVisible();
    await page.getByRole('tab', { name: 'Properties' }).click();
    await expect(page.getByRole('tabpanel', { name: 'Properties' }).getByText('canary-value-7731')).toBeVisible();
    await page.getByRole('tab', { name: 'Raw vCard' }).click();

    const viewer = page.locator('section[aria-labelledby="vcard-viewer-title"]');
    await expect(viewer.locator('img:not([src^="blob:"]), script, b')).toHaveCount(0);
    expect(await page.evaluate(() => (window as unknown as { __pwned?: number }).__pwned)).toBeUndefined();
});

test('a file with no vCard in it leads to the recovery state', async ({ page }) => {
    await open(page);
    await add(page, 'no-records.txt');

    await expect(page.getByText('No contacts could be read')).toBeVisible();
    await expect(page.getByRole('button', { name: 'Choose another file' })).toBeVisible();
});
