import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { decodeFile } from '../../source/_assets/js/tools/contact-engine/decode';
import { bomLength, byteOffsets, exactBytes } from '../../source/_assets/js/tools/contact-engine/ranges';
import { splitCards } from '../../source/_assets/js/tools/contact-engine/split';

const bytesOf = (dir: string, name: string) => new Uint8Array(readFileSync(join(import.meta.dirname, '../fixtures', dir, name)));

/** Every card of the file, as the bytes `byteOffsets` points at. */
function slices(bytes: Uint8Array): { text: string; bytes: Uint8Array }[] | null {
    const decoded = decodeFile(bytes);
    const { cards } = splitCards(decoded.text, undefined, { ranges: true });
    const positions = cards.flatMap((card) => [card.range?.start ?? 0, card.range?.end ?? 0]);
    const offsets = byteOffsets(decoded.text, decoded.encoding, bomLength(bytes, decoded.encoding), positions);

    if (offsets === null) {
        return null;
    }

    return cards.map((card, i) => ({
        text: decoded.text.slice(card.range?.start, card.range?.end),
        bytes: bytes.slice(offsets[i * 2], offsets[i * 2 + 1]),
    }));
}

describe('byte offsets (specs/010-vcard-viewer R2)', () => {
    test.each([
        ['viewer', 'bom-crlf-multibyte.vcf'],
        ['viewer', 'lf-only.vcf'],
        ['viewer', 'versions.vcf'],
        ['viewer', 'broken.vcf'],
        ['viewer', 'icloud-groups.vcf'],
        ['vcard', 'utf16-bom.vcf'],
        ['vcard', 'latin1-no-charset.vcf'],
        ['vcard', 'rtl-cjk.vcf'],
        ['vcard', 'outlook-21-qp.vcf'],
    ])('every card of %s/%s slices to exactly its own bytes', (dir, name) => {
        const bytes = bytesOf(dir, name);
        const encoding = decodeFile(bytes).encoding;
        const cards = slices(bytes);

        expect(cards).not.toBeNull();

        for (const card of cards ?? []) {
            expect(new TextDecoder(encoding, { ignoreBOM: true }).decode(card.bytes)).toBe(card.text);
        }
    });

    test('the first card of a UTF-8 file with a BOM starts after the BOM', () => {
        const bytes = bytesOf('viewer', 'bom-crlf-multibyte.vcf');
        const first = slices(bytes)?.[0];

        expect([...(first?.bytes.slice(0, 5) ?? [])]).toEqual([...new TextEncoder().encode('BEGIN')]);
    });

    test('a four-byte character counts four bytes', () => {
        expect(byteOffsets('a𠀋b', 'utf-8', 0, [0, 1, 3, 4])).toEqual([0, 1, 5, 6]);
        expect(byteOffsets('é', 'utf-8', 3, [1])).toEqual([5]);
        expect(byteOffsets('ab', 'utf-16le', 2, [1])).toEqual([4]);
        expect(byteOffsets('ab', 'windows-1251', 0, [2])).toEqual([2]);
    });

    test('a multi-byte legacy encoding cannot be counted, so it answers null', () => {
        const bytes = bytesOf('viewer', 'shift-jis.vcf');
        const decoded = decodeFile(bytes);

        expect(decoded.encoding).toBe('shift_jis');
        expect(decoded.text).toContain('山田');
        expect(exactBytes(decoded.encoding)).toBe(false);
        expect(slices(bytes)).toBeNull();
    });
});
