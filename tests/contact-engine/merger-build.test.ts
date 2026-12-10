import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import ICAL from 'ical.js';
import { describe, expect, test } from 'vitest';
import { buildMerge, MergeBlockedError } from '../../source/_assets/js/tools/contact-engine/merger/build';
import { MergeSession } from '../../source/_assets/js/tools/contact-engine/merger/session';
import type { MergeOutput, MergeSettings } from '../../source/_assets/js/tools/contact-engine/merger/types';

const bytesOf = (name: string) => new Uint8Array(readFileSync(join(import.meta.dirname, '../fixtures/merger', name)));
const preserve: MergeSettings = { mode: 'preserve', version: '3.0', revision: 1 };

async function open(...names: string[]) {
    const session = new MergeSession();
    const files = new Map<number, Uint8Array>();

    for (const name of names) {
        const bytes = bytesOf(name);
        const source = await session.add(name, bytes);
        files.set(source?.id ?? 0, bytes);
    }

    return { session, files };
}

/** What the page does with the parts: join the slices of its files. */
function join_(output: MergeOutput, files: Map<number, Uint8Array>): Uint8Array {
    const pieces = (output.parts ?? []).map((part) => ('bytes' in part ? Uint8Array.from(part.bytes) : (files.get(part.sourceId) ?? new Uint8Array()).slice(part.start, part.end)));
    const out = new Uint8Array(pieces.reduce((sum, piece) => sum + piece.length, 0));
    let offset = 0;

    for (const piece of pieces) {
        out.set(piece, offset);
        offset += piece.length;
    }

    return out;
}

const text = (bytes: Uint8Array, encoding = 'utf-8') => new TextDecoder(encoding, { ignoreBOM: true }).decode(bytes);
/** How many cards ical.js, a parser we did not write, reads: it answers one component alone, several as a list. */
const cards = (vcf: string) => {
    const parsed = ICAL.parse(vcf) as unknown[];

    return Array.isArray(parsed[0]) ? parsed.length : 1;
};

describe('merge build, preserve (research.md R4)', () => {
    test('every record is its source bytes exactly, files in order', async () => {
        const { session, files } = await open('a.vcf', 'b.vcf');
        const output = await buildMerge(session, preserve);
        const merged = text(join_(output, files));

        expect(output).toMatchObject({ count: 5, encoding: 'utf-8' });
        expect(output.bytes).toBeUndefined();
        expect(merged).toBe(text(bytesOf('a.vcf')) + text(bytesOf('b.vcf')));
        expect(output.size).toBe(join_(output, files).length);
    });

    test('no byte order mark inside, and a card without its last line break is separated', async () => {
        const { session, files } = await open('bom-no-final-break.vcf', 'a.vcf');
        const merged = join_(await buildMerge(session, preserve), files);
        const decoded = text(merged);

        expect([...merged.slice(0, 3)]).not.toEqual([0xef, 0xbb, 0xbf]);
        expect(decoded).not.toContain('﻿');
        expect(decoded).toContain('END:VCARD\r\nBEGIN:VCARD\r\nVERSION:3.0\r\nN:Martin');
        expect(cards(decoded)).toBe(4);
    });

    test('left out records are not in the file', async () => {
        const { session, files } = await open('a.vcf', 'broken.vcf');
        const output = await buildMerge(session, preserve);
        const merged = text(join_(output, files));

        expect(output.count).toBe(4);
        expect(merged).not.toContain('No Version');
        expect(merged).not.toContain('Clara Novak');
        expect(merged).toContain('Omar Ibrahim');
    });

    test('a single-byte file joined with ASCII stays in its encoding', async () => {
        const { session, files } = await open('ascii.vcf', 'latin1.vcf');
        const output = await buildMerge(session, preserve);

        expect(output.encoding).toBe('windows-1252');
        expect(text(join_(output, files), 'windows-1252')).toContain('Hélène Lefèvre');
    });

    test('a blocked plan builds nothing', async () => {
        const { session } = await open('a.vcf', 'latin1.vcf');

        await expect(buildMerge(session, preserve)).rejects.toBeInstanceOf(MergeBlockedError);
    });

    test('the same inputs give the same output', async () => {
        const { session, files } = await open('a.vcf', 'photos.vcf');

        expect(join_(await buildMerge(session, preserve), files)).toEqual(join_(await buildMerge(session, preserve), files));
    });
});

describe('merge build, convert (research.md R6)', () => {
    test('every record in the target version, UTF-8, read back by ical.js with the same count', async () => {
        for (const version of ['3.0', '4.0'] as const) {
            const { session } = await open('a.vcf', 'mixed-versions.vcf', 'photos.vcf', 'latin1.vcf');
            const output = await buildMerge(session, { mode: 'convert', version, revision: 2 });
            const vcf = text(new Uint8Array(output.bytes ?? new ArrayBuffer(0)));
            expect(output).toMatchObject({ count: 10, encoding: 'utf-8', versions: [version] });
            expect(cards(vcf)).toBe(10);
            expect(vcf.match(/^VERSION:(.*)$/gm)?.every((line) => line === `VERSION:${version}`)).toBe(true);
            expect(vcf).toContain('Hélène Lefèvre');
            expect(vcf).toContain('X-SOCIALPROFILE');
            expect(vcf).toContain('item1.X-ABLABEL:school');
            expect(vcf).toContain('Café on Tuesdays\\nThen lunch');
        }
    });
});
