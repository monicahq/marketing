import { defineConfig } from 'vitest/config';

// The contact engine is plain TypeScript with no DOM, so its tests run in
// Node. A file of its own rather than a `test` block in vite.config.js,
// because that one loads the Jigsaw plugin, which would rebuild the site.
export default defineConfig({
    test: {
        include: ['tests/contact-engine/**/*.test.ts'],
        environment: 'node',
    },
});
