import { expect, test } from '@playwright/test';
import { add, fixture, files, merge, mergeButton, open, section } from './merger';

// Quickstart scenarios 1, 2, 4, 5 and 13.
test('two files become one, in order, each record as written', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'b.vcf');

    await expect(files(page)).toHaveCount(2);
    await expect(page.getByText('Duplicate contacts are kept. This tool combines files, not people.')).toBeVisible();
    await expect(mergeButton(page)).toHaveText(/Merge and download 5 contacts/);

    const { download, bytes } = await merge(page);
    expect(download.suggestedFilename()).toBe('merged-contacts.vcf');

    const text = bytes.toString('utf8');
    // Alice is in both files with the same UID: both records are kept.
    expect(text.match(/FN:Alice Martin/g)).toHaveLength(2);
    expect(text.match(/BEGIN:VCARD/g)).toHaveLength(5);
    // Preserved: a's records exactly, then b's.
    const a = fixture('a.vcf');
    expect(bytes.subarray(0, a.length).equals(a)).toBe(true);
    await expect(page.getByRole('heading', { name: 'Your combined file is ready' })).toBeVisible();
});

test('one readable file can be previewed, but not merged', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf');

    await expect(page.getByText('Add at least one more file to combine')).toBeVisible();
    await expect(section(page).getByText('Alice Martin')).toBeVisible();
    await expect(mergeButton(page)).toBeDisabled();
});

test('a BOM in a later file and a missing final line break are handled', async ({ page }) => {
    await open(page);
    await add(page, 'bom-no-final-break.vcf', 'a.vcf');

    const { bytes } = await merge(page);
    // The output starts with the first file's BOM only, and no BOM sits inside.
    expect(bytes.subarray(3).includes(Buffer.from([0xef, 0xbb, 0xbf]))).toBe(false);
    expect(bytes.toString('utf8')).toMatch(/END:VCARD\r\nBEGIN:VCARD/);
});

test('start over empties the merger and puts the keyboard on Browse files', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'b.vcf');
    await merge(page);

    await page.getByRole('button', { name: 'Start over' }).click();
    await expect(files(page)).toHaveCount(0);
    await expect(page.getByRole('button', { name: 'Browse files' })).toBeFocused();
});
