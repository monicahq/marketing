import { defineConfig } from 'vitest/config';

// The contact engine and the press page's query are plain TypeScript with no
// DOM, so their tests run in Node. A file of its own rather than a `test` block in vite.config.js,
// because that one loads the Jigsaw plugin, which would rebuild the site.
export default defineConfig({
    test: {
        include: ['tests/contact-engine/**/*.test.ts', 'tests/press/**/*.test.ts'],
        environment: 'node',
    },
});
