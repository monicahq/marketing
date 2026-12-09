import { defineConfig, devices } from '@playwright/test';

// The browser tests run against the production build, the same files that are
// deployed, so `npm run build` has to have run first. Jigsaw's own server is
// what `npm run serve` uses, pointed at build_production/ and told not to
// rebuild.
const port = 8123;

export default defineConfig({
    testDir: 'tests/e2e',
    forbidOnly: !!process.env.CI,
    retries: process.env.CI ? 1 : 0,
    // A CI job runs one engine, so every core of the runner goes to it rather
    // than Playwright's default of half.
    ...(process.env['CI'] ? { workers: '100%' } : {}),
    reporter: process.env.CI ? [['github'], ['list']] : 'list',
    use: {
        baseURL: `http://127.0.0.1:${port}`,
        trace: 'retain-on-failure',
    },
    projects: [
        { name: 'chromium', use: { ...devices['Desktop Chrome'] } },
        { name: 'firefox', use: { ...devices['Desktop Firefox'] } },
        { name: 'webkit', use: { ...devices['Desktop Safari'] } },
    ],
    webServer: {
        command: `vendor/bin/jigsaw serve production --no-build --host=127.0.0.1 --port=${port}`,
        url: `http://127.0.0.1:${port}/en/`,
        reuseExistingServer: !process.env.CI,

        // PHP's server logs every request to stderr, which would bury the
        // test report. A server that fails to start still fails the run, on
        // the `url` above never answering.
        stderr: 'ignore',
    },
});
