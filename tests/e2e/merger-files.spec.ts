import { readFileSync } from 'node:fs';
import { expect, test } from '@playwright/test';
import { add, merge, mergeButton, open, section } from './merger';

// Quickstart scenarios 11, 12 and 14.
test('a file name a system cannot hold is refused before anything is built', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'b.vcf');
    const name = page.getByLabel('File name');

    for (const [value, message] of [
        ['../a', 'A file name cannot contain / or \\ or ..'],
        ['', 'Enter a file name.'],
        ['CON', '“CON” is reserved on Windows. Choose another name.'],
    ] as const) {
        await name.fill(value);
        await expect(section(page).getByText(message)).toBeVisible();
        await expect(mergeButton(page)).toBeDisabled();
    }

    await name.fill('List.VCF');
    const { download } = await merge(page);
    expect(download.suggestedFilename()).toBe('List.vcf');
});

test('download again after a rename keeps the bytes and takes the new name', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'b.vcf');
    const first = await merge(page);

    // The settings are behind the result, so the name is changed through the field's state.
    await section(page).evaluate((element) => {
        const data = (window as unknown as { Alpine: { $data: (el: Element) => { fname: string } } }).Alpine.$data(element);
        data.fname = 'renamed';
    });
    const [again] = await Promise.all([page.waitForEvent('download'), page.getByRole('button', { name: 'Download again' }).click()]);
    expect(again.suggestedFilename()).toBe('renamed.vcf');
    expect(readFileSync(await again.path()).equals(first.bytes)).toBe(true);
});

test('nothing read from a file leaves the page', async ({ page }) => {
    const requests: string[] = [];
    page.on('request', (request) => requests.push(`${request.method()} ${request.url()} ${request.postData() ?? ''}`));

    await open(page);
    const before = requests.length;
    await add(page, 'hostile.vcf', 'a.vcf');
    await page.getByLabel('Search the preview').fill('canary');
    await merge(page);

    const after = requests.slice(before);
    for (const request of after) {
        expect(request).not.toMatch(/canary|alice|martin|example\.com/i);
    }
    expect(after.every((request) => request.startsWith('GET '))).toBe(true);
    await expect(section(page).locator('img, script, b')).toHaveCount(0);
});
