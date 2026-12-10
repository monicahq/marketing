import { expect, test } from '@playwright/test';
import { add, merge, open, section } from './merger';

// Quickstart scenario 10.
test('search narrows the preview, never the file', async ({ page }) => {
    await open(page);
    await add(page, 'a.vcf', 'b.vcf');

    const preview = page.getByRole('list', { name: 'Contacts in export order' });
    await expect(preview.getByRole('listitem')).toHaveCount(5);

    await page.getByLabel('Search the preview').fill('martin');
    await expect(section(page).getByText('2 contacts match · 5 in your file')).toBeVisible();
    await expect(preview.getByRole('listitem')).toHaveCount(2);

    await page.getByLabel('Search the preview').fill('zzzz');
    await expect(page.getByText('No contact in the preview matches')).toBeVisible();
    await page.getByRole('button', { name: 'Clear search' }).click();
    await expect(preview.getByRole('listitem')).toHaveCount(5);

    await page.getByLabel('Search the preview').fill('martin');
    const { bytes } = await merge(page);
    expect(bytes.toString('utf8').match(/BEGIN:VCARD/g)).toHaveLength(5);
});
