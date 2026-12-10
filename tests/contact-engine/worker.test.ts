import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { DEFAULT_FIELDS, LIMITS, type ExportOptions } from '../../source/_assets/js/tools/contact-engine/types';
import { createHandler } from '../../source/_assets/js/tools/vcard-to-csv/handler';
import type { Reply } from '../../source/_assets/js/tools/vcard-to-csv/protocol';
import { synthetic } from '../../scripts/fixtures/synthetic.mjs';

const fixture = (name: string) => new File([readFileSync(join(import.meta.dirname, '../fixtures/vcard', name))], name);
const options: ExportOptions = { profile: 'standard', fields: [...DEFAULT_FIELDS], delimiter: ',', bom: true };

function setUp() {
    const replies: { reply: Reply; transfer: Transferable[] | undefined }[] = [];
    const handle = createHandler((reply, transfer) => replies.push({ reply, transfer }));

    return { replies, handle, last: () => replies.at(-1)?.reply };
}

describe('worker handler', () => {
    test('reads files, reports progress, then the summary, all under the request id', async () => {
        const { replies, handle, last } = setUp();
        await handle({ type: 'add', id: 7, files: [fixture('google.vcf'), new File([synthetic(1200)], 'big.vcf')] });

        const progress = replies.map((r) => r.reply).filter((r) => r.type === 'progress');
        expect(progress.length).toBeGreaterThan(2);
        expect(progress.every((r) => r.id === 7)).toBe(true);
        expect(progress.at(-1)).toMatchObject({ file: 1, files: 2, share: 1, contacts: 1200 });
        expect(last()).toMatchObject({ type: 'summary', id: 7, summary: { contacts: 1202 } });
    });

    test('refuses a file over the limit without reading it', async () => {
        const { handle, last } = setUp();
        const huge = new File([], 'huge.vcf');
        Object.defineProperty(huge, 'size', { value: LIMITS.bytes + 1 });
        huge.arrayBuffer = () => {
            throw new Error('read');
        };
        await handle({ type: 'add', id: 1, files: [huge] });
        expect(last()).toMatchObject({ type: 'summary', summary: { files: [{ name: 'huge.vcf', failed: true }], diagnostics: [{ code: 'file-too-large' }] } });
    });

    test('keeps reading the other files when one cannot be read', async () => {
        const { handle, last } = setUp();
        const folder = new File([], 'Contacts');
        folder.arrayBuffer = () => Promise.reject(new DOMException('A folder', 'NotReadableError'));
        await handle({ type: 'add', id: 1, files: [folder, fixture('google.vcf')] });
        expect(last()).toMatchObject({ type: 'summary', summary: { contacts: 2, files: [{ name: 'Contacts', failed: true }, { failed: false }] } });
    });

    test('previews, removes and exports, transferring the bytes', async () => {
        const { replies, handle, last } = setUp();
        await handle({ type: 'add', id: 1, files: [fixture('google.vcf'), fixture('rtl-cjk.vcf')] });
        await handle({ type: 'preview', id: 2, options, page: 0, query: '' });
        expect(last()).toMatchObject({ type: 'preview', id: 2, preview: { total: 5 } });

        await handle({ type: 'remove', id: 3, fileIndex: 0 });
        expect(last()).toMatchObject({ type: 'summary', id: 3, summary: { contacts: 3 } });

        await handle({ type: 'export', id: 4, options });
        const reply = last();
        expect(reply).toMatchObject({ type: 'export', id: 4, filename: 'contacts.csv', rows: 3 });
        expect(replies.at(-1)?.transfer).toEqual([reply?.type === 'export' ? reply.bytes : null]);
        expect(new TextDecoder().decode(reply?.type === 'export' ? reply.bytes : undefined)).toContain('نور');
    });

    test('answers an error, not a file, above the column limit', async () => {
        const { handle, last } = setUp();
        const emails = Array.from({ length: 260 }, (_, i) => `EMAIL:${i}@example.com`).join('\n');
        await handle({ type: 'add', id: 1, files: [new File([`BEGIN:VCARD\nFN:Wide\n${emails}\nEND:VCARD`], 'w.vcf')] });
        await handle({ type: 'export', id: 2, options });
        expect(last()).toEqual({ type: 'error', id: 2, code: 'too-many-columns', columns: 526 });
    });
});
