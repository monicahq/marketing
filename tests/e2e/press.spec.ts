import { expect, type Page, test } from '@playwright/test';

// The press page against the built site. Expected counts are read from the
// page's own rows, so a mention added to the catalogue does not break them.

const rows = (page: Page) => page.locator('[data-row]');
const visible = (page: Page) => page.locator('[data-row]:visible');
const results = (page: Page) => page.locator('[data-results]');
const search = (page: Page) => page.getByRole('searchbox');
const filter = (page: Page, name: string) => page.getByRole('combobox', { name, exact: true });

/** The script is fetched after the page, so wait until it has drawn. */
async function open(page: Page, address: string) {
    const script = page.waitForResponse((response) => /controller.*\.js/.test(response.url()));
    await page.goto(address);
    await script;
}

test('reads whole without JavaScript, and offers no filter', async ({ browser }) => {
    const context = await browser.newContext({ javaScriptEnabled: false });
    const page = await context.newPage();
    await page.goto('/en/press/');

    const total = Number(await page.locator('dl dd').first().textContent());
    expect(await visible(page).count()).toBe(total);
    expect(new Set(await rows(page).evaluateAll((all) => all.map((row) => row.id))).size).toBe(total);
    await expect(page.locator('[data-filters]')).toBeHidden();
    await context.close();
});

test('combines a search with filters, in an address that gives the same result elsewhere', async ({ page, context }) => {
    await open(page, '/en/press/');
    await search(page).fill('DOCKER');
    await filter(page, 'Language').selectOption('de');

    await expect(page).toHaveURL(/\?q=DOCKER&language=de$/);
    const ids = await visible(page).evaluateAll((all) => all.map((row) => row.id));
    expect(ids).toContain('deployn-monica');
    expect(ids).not.toContain('db-tech-monica-docker');
    await expect(results(page)).toHaveText(`${ids.length} of ${await rows(page).count()} mentions`);
    // Categories with nothing left go, and the others count what they show.
    await expect(page.getByRole('heading', { name: /^Videos 1$/ })).toBeVisible();
    await expect(page.getByRole('heading', { name: /^Personal stories/ })).toBeHidden();

    const other = await context.newPage();
    await open(other, page.url());
    await expect(results(other)).toHaveText(await results(page).innerText());
    await expect(search(other)).toHaveValue('DOCKER');
    await expect(filter(other, 'Language')).toHaveValue('de');
});

test('finds a tag no row shows, and a word without its accent', async ({ page }) => {
    await open(page, '/en/press/');
    await search(page).fill('carddav');
    const tagged = page.locator('#ergaster-2026-monica-crm-is-back');
    await expect(tagged).toBeVisible();
    await expect(tagged).not.toContainText(/carddav/i);
    await expect(page.locator('#deployn-monica')).toBeHidden();

    await search(page).fill('codigo revision');
    await expect(visible(page)).toHaveCount(0);
    await search(page).fill('REVIEW CODIGO');
    await expect(visible(page)).toHaveAttribute('id', 'code-with-luis-monica');
});

test('ignores a filter value that does not exist', async ({ page }) => {
    await open(page, '/en/press/?country=zz&language=es');
    await expect(filter(page, 'Country')).toHaveValue('');
    await expect(filter(page, 'Language')).toHaveValue('es');
    expect(await visible(page).evaluateAll((all) => all.every((row) => row.getAttribute('data-language') === 'es'))).toBe(true);
});

test('says when nothing matches, and clears everything at once', async ({ page }) => {
    await open(page, '/en/press/?q=nothing-like-this');
    await expect(page.getByText('Nothing matches')).toBeVisible();

    await page.locator('[data-empty]').getByRole('button').click();
    await expect(visible(page)).toHaveCount(await rows(page).count());
    await expect(page.getByText('Nothing matches')).toBeHidden();
    await expect(search(page)).toBeFocused();
    await expect(page).toHaveURL(/\/en\/press\/$/);
});

test('finds the selection again after a visit to another page', async ({ page }) => {
    await open(page, '/en/press/');
    await filter(page, 'Category').selectOption('videos');
    const before = await results(page).innerText();

    await page.locator('footer').getByRole('link', { name: 'Team', exact: true }).click();
    await expect(page).toHaveURL(/\/en\/team\/$/);
    await page.goBack();

    await expect(page).toHaveURL(/\?category=videos$/);
    await expect(filter(page, 'Category')).toHaveValue('videos');
    await expect(results(page)).toHaveText(before);

    // The restored page still listens.
    await filter(page, 'Category').selectOption('');
    await expect(visible(page)).toHaveCount(await rows(page).count());
});

test('leads from the introduction to the list and to the press kit, by keyboard', async ({ page }) => {
    await open(page, '/en/press/');
    await page.getByRole('link', { name: 'Explore all mentions' }).press('Enter');
    await expect(page.locator('#mentions')).toBeFocused();
    await page.getByRole('link', { name: 'Press kit' }).press('Enter');
    await expect(page.locator('#kit')).toBeFocused();
});
