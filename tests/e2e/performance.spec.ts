import { join } from 'node:path';
import { existsSync } from 'node:fs';
import { execFileSync } from 'node:child_process';
import { expect, test } from '@playwright/test';
import { fixtures, open } from './converter';

const big = join(fixtures, 'generated/synthetic-10000.vcf');

test.beforeAll(() => {
    if (!existsSync(big)) {
        execFileSync('node', ['scripts/fixtures/synthetic.mjs']);
    }
});

// Quickstart scenarios 8 and 9 (SC-002, SC-003).
test('10,000 contacts are ready within 5 seconds, without freezing the page', async ({ page, browserName }) => {
    test.skip(browserName !== 'chromium', 'Long tasks are measured in Chromium, which reports them.');
    await open(page);
    await page.evaluate(() => {
        const w = window as unknown as { longest: number };
        w.longest = 0;
        new PerformanceObserver((list) => {
            for (const entry of list.getEntries()) {
                w.longest = Math.max(w.longest, entry.duration);
            }
        }).observe({ type: 'longtask', buffered: false });
    });

    const started = Date.now();
    await page.locator('input[type="file"]').setInputFiles(big);
    await expect(page.getByText('1 file, 10,000 contacts ready')).toBeVisible({ timeout: 5_000 });
    expect(Date.now() - started).toBeLessThan(5_000);
    await expect(page.getByRole('button', { name: 'Download CSV, 10,000 contacts' })).toBeEnabled();

    // The worker does the reading; the page only draws twenty rows. 50 ms is
    // the budget on a developer's machine. A shared CI runner, with other
    // tests in other workers, stretches drawing those rows past it now and
    // then, so CI allows 400 ms (150 ms still failed at 160 to 262 ms with
    // nothing on the page changed): still far under the seconds a parse on
    // the main thread would take, which is the regression this guards against.
    const budget = process.env['CI'] ? 400 : 50;
    expect(await page.evaluate(() => (window as unknown as { longest: number }).longest)).toBeLessThan(budget);
});

test('cancel stops the reading and keeps nothing', async ({ page }) => {
    await open(page);

    // The worker's script is held back, so the converter stays in its
    // reading state long enough to be cancelled however fast the machine.
    // Without this, a fast browser reads the file before the click lands.
    await page.route(/\/worker-[^/]+\.js$/, async (route) => {
        await new Promise((resolve) => setTimeout(resolve, 3_000));
        await route.continue().catch(() => undefined);
    });

    await page.locator('input[type="file"]').setInputFiles(big);
    await page.getByRole('button', { name: 'Cancel' }).click();
    await expect(page.getByRole('button', { name: 'Browse files' })).toBeVisible({ timeout: 1_000 });
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeHidden();

    // And stays cancelled: nothing from the abandoned worker arrives later.
    await page.waitForTimeout(3_500);
    await expect(page.getByRole('heading', { name: 'Your files' })).toBeHidden();
});
