import { expect, test } from '@playwright/test';
import ICAL from 'ical.js';
import { add, files, merge, mergeButton, open, section } from './merger';

// Quickstart scenarios 6, 7 and 8.
test('two encodings cannot be preserved together, and converting fixes it', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'latin1.vcf');

    await expect(page.getByText('These files cannot be combined as they are')).toBeVisible();
    await expect(section(page).getByText(/utf-8, windows-1252/)).toBeVisible();
    await expect(mergeButton(page)).toBeDisabled();

    await section(page).getByRole('button', { name: 'Convert to one version' }).click();
    await expect(mergeButton(page)).toBeEnabled();
    const { bytes } = await merge(page);
    expect(bytes.toString('utf8')).toMatch(/VERSION:3\.0/);
});

test('converting to 3.0 lists what is lost, and waits for the tick', async ({ page }) => {
    await open(page);
    await add(page, 'mixed-versions.vcf', 'photos.vcf');

    await section(page).locator('label', { has: page.locator('input[value="convert"]') }).click();
    const losses = page.getByRole('table', { name: 'Properties lost in conversion' });
    for (const property of ['KIND', 'GENDER', 'ANNIVERSARY']) {
        await expect(losses.getByRole('cell', { name: property, exact: true })).toBeVisible();
    }
    await expect(mergeButton(page)).toBeDisabled();

    await page.getByText('I understand these properties will be left out').click();
    const { bytes } = await merge(page);
    const text = bytes.toString('utf8');
    const parsed = ICAL.parse(text) as unknown[];
    expect(Array.isArray(parsed[0]) ? parsed.length : 1).toBe(7);
    expect(text.match(/VERSION:3\.0/g)).toHaveLength(7);
    expect(text).toMatch(/X-SOCIALPROFILE/);
    expect(text).toMatch(/PHOTO/);
});

test('a tick on the losses does not survive a move', async ({ page }) => {
    await open(page);
    await add(page, 'mixed-versions.vcf', 'photos.vcf');
    await section(page).locator('label', { has: page.locator('input[value="convert"]') }).click();
    await page.getByText('I understand these properties will be left out').click();
    await expect(mergeButton(page)).toBeEnabled();

    await section(page).getByRole('button', { name: 'Move photos.vcf up' }).click();
    await expect(page.getByLabel('I understand these properties will be left out')).not.toBeChecked();
    await expect(mergeButton(page)).toBeDisabled();
    await expect(files(page).first()).toContainText('photos.vcf');
});
