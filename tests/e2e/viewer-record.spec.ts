import { readFileSync } from 'node:fs';
import { expect, test } from '@playwright/test';
import { add, fixture, open, row } from './viewer';

// Quickstart scenarios 6 to 9: the three views, diagnostics, and a download
// that is the record's own bytes.
test('properties keep custom ones, and raw shows the text as written', async ({ page }) => {
    await open(page);
    await add(page, 'icloud-groups.vcf');

    await page.getByRole('tab', { name: 'Properties' }).click();
    await expect(page.getByRole('tabpanel', { name: 'Properties' }).getByText('X-SOCIALPROFILE', { exact: true })).toBeVisible();
    await expect(page.getByText('Custom').first()).toBeVisible();

    // The tabs follow the arrow keys.
    await page.getByRole('tab', { name: 'Properties' }).press('ArrowRight');
    await expect(page.getByRole('tab', { name: 'Raw vCard' })).toBeFocused();
    await expect(page.getByLabel('The record’s text, as it is in the file')).toContainText('item1.X-ABLabel:_$!<Mobile>!$_');
});

test('downloads one record as exactly the bytes of the file', async ({ page }) => {
    await open(page);
    await add(page, 'bom-crlf-multibyte.vcf');
    await row(page, /山田 太郎/).click();

    const [file] = await Promise.all([page.waitForEvent('download'), page.getByRole('button', { name: 'Download vCard' }).click()]);
    // WebKit writes a space in a suggested name as an underscore.
    expect(file.suggestedFilename()).toMatch(/^山田[ _]太郎\.vcf$/);
    const bytes = readFileSync(await file.path());
    const source = fixture('bom-crlf-multibyte.vcf');
    expect(source.includes(bytes)).toBe(true);
    expect(bytes.toString('utf8')).toMatch(/^BEGIN:VCARD\r\n[\s\S]*END:VCARD\r\n$/);
});

test('a record whose bytes cannot be exact is not offered for download', async ({ page }) => {
    await open(page);
    await add(page, 'shift-jis.vcf');

    await expect(page.getByRole('button', { name: 'Download vCard' })).toBeDisabled();
    await expect(page.getByText(/cannot be saved exactly as it is in your file/)).toBeVisible();
});

test('a broken file shows what went wrong, record by record', async ({ page }) => {
    await open(page);
    await add(page, 'broken.vcf');

    await row(page, /Unreadable record 2/).click();
    await expect(page.getByText('This record could not be read', { exact: true })).toBeVisible();
    await expect(page.getByRole('tab', { name: 'Raw vCard' })).toHaveAttribute('aria-selected', 'true');

    await row(page, /No Version/).click();
    await expect(page.getByText(/This record has no VERSION property/)).toBeVisible();
    await expect(page.getByRole('note').getByText('Line 13')).toBeVisible();
});

test('embedded photos are shown from the file, a web address is never loaded', async ({ page }) => {
    const remote: string[] = [];
    page.on('request', (request) => !request.url().startsWith('blob:') && /photo|\.jpg|\.png/i.test(request.url()) && remote.push(request.url()));

    await open(page);
    await add(page, 'photos.vcf');
    await expect(page.locator('section[aria-labelledby="vcard-viewer-title"] img[src^="blob:"]').first()).toBeVisible();
    await row(page, /Remote Photo/).click();
    await expect(page.getByText('A web address, not loaded')).toBeVisible();
    expect(remote).toEqual([]);
});
