import { expect, test } from '@playwright/test';

// Proves the harness itself: the production build is served, a page renders
// in its language, and its one script runs (Turbo swaps the body on a click
// instead of loading a new document).
test('a page renders in its language and its script runs', async ({ page }) => {
    await page.goto('/fr/');
    await expect(page.locator('html')).toHaveAttribute('lang', 'fr');
    await expect(page.locator('h1')).toBeVisible();

    await page.evaluate(() => ((window as unknown as { marker: boolean }).marker = true));
    await page.locator('header a[href="/fr/tarifs/"]').first().click();
    await expect(page).toHaveURL(/\/fr\/tarifs\/$/);
    expect(await page.evaluate(() => (window as unknown as { marker?: boolean }).marker)).toBe(true);
});
