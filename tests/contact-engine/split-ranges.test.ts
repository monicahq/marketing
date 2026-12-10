import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { decodeFile } from '../../source/_assets/js/tools/contact-engine/decode';
import { BINARY_LIMIT, splitCards } from '../../source/_assets/js/tools/contact-engine/split';

const text = (dir: string, name: string) => decodeFile(new Uint8Array(readFileSync(join(import.meta.dirname, '../fixtures', dir, name)))).text;

describe('splitCards ranges (specs/010-vcard-viewer R1)', () => {
    test('each range runs from BEGIN:VCARD to the end of the END:VCARD line break, CRLF kept', () => {
        const source = text('viewer', 'bom-crlf-multibyte.vcf');
        const { cards } = splitCards(source, undefined, { ranges: true });

        expect(cards).toHaveLength(3);

        for (const card of cards) {
            const raw = source.slice(card.range?.start, card.range?.end);
            expect(raw.startsWith('BEGIN:VCARD\r\n')).toBe(true);
            expect(raw.endsWith('END:VCARD\r\n')).toBe(true);
        }

        // Together the ranges cover the whole file, in order.
        expect(cards.map((card) => source.slice(card.range?.start, card.range?.end)).join('')).toBe(source);
    });

    test('LF and CR line breaks are kept as written', () => {
        const lf = 'BEGIN:VCARD\nVERSION:3.0\nFN:A\nEND:VCARD\n';
        const cr = 'BEGIN:VCARD\rVERSION:3.0\rFN:B\rEND:VCARD';

        expect(lf.slice(splitCards(lf, undefined, { ranges: true }).cards[0]?.range?.start, splitCards(lf, undefined, { ranges: true }).cards[0]?.range?.end)).toBe(lf);
        expect(splitCards(cr, undefined, { ranges: true }).cards[0]?.range).toEqual({ start: 0, end: cr.length });
    });

    test('folded lines stay inside the range, unfolded in the lines', () => {
        const source = 'BEGIN:VCARD\r\nVERSION:3.0\r\nNOTE:one\r\n  two\r\nEND:VCARD\r\n';
        const card = splitCards(source, undefined, { ranges: true }).cards[0];

        expect(source.slice(card?.range?.start, card?.range?.end)).toBe(source);
        expect(card?.lines.find((line) => line.name === 'NOTE')?.value).toBe('one two');
    });

    test('an unterminated card ends where the next one begins', () => {
        const source = text('viewer', 'broken.vcf');
        const { cards } = splitCards(source, undefined, { ranges: true });
        const never = cards[1];

        expect(never?.unterminated).toBe(true);
        expect(never?.range?.end).toBe(cards[2]?.range?.start);
        expect(source.slice(never?.range?.start, never?.range?.end)).toContain('FN:Never Ended');
    });

    test('text before the first card and between cards is outside every range', () => {
        const source = 'junk\r\nBEGIN:VCARD\r\nFN:A\r\nEND:VCARD\r\n\r\nBEGIN:VCARD\r\nFN:B\r\nEND:VCARD\r\n';
        const { cards } = splitCards(source, undefined, { ranges: true });

        expect(cards[0]?.range?.start).toBe(6);
        expect(source.slice(cards[1]?.range?.start, cards[1]?.range?.end)).toBe('BEGIN:VCARD\r\nFN:B\r\nEND:VCARD\r\n');
    });

    test('without the option the result is the converters’ one, with no range', () => {
        const source = text('vcard', 'apple-icloud.vcf');

        expect(splitCards(source).cards.every((card) => card.range === undefined)).toBe(true);
        expect(splitCards(source, undefined, { ranges: true }).cards.map((card) => card.lines)).toEqual(splitCards(source).cards.map((card) => card.lines));
    });
});

describe('splitCards binary values (R3)', () => {
    test('skip, the default, leaves photos out and lists them', () => {
        const card = splitCards(text('vcard', 'apple-icloud.vcf')).cards[0];

        expect(card?.binary).toContain('PHOTO');
        expect(card?.lines.some((line) => line.name === 'PHOTO')).toBe(false);
    });

    test('keep turns a folded photo into one line with its whole value', () => {
        const card = splitCards(text('vcard', 'apple-icloud.vcf'), undefined, { binary: 'keep' }).cards[0];
        const photo = card?.lines.find((line) => line.name === 'PHOTO');

        expect(card?.binary).toEqual([]);
        expect(photo?.params.get('ENCODING')).toEqual(['b']);
        expect(photo?.value).toMatch(/^AAECAwQF[A-Za-z0-9+/=]+\/$/);
        expect(card?.lines.some((line) => line.name === 'X-SOCIALPROFILE')).toBe(true);
    });

    test('keep reads a 2.1 base64 value written on unindented lines, up to the blank line', () => {
        const card = splitCards(text('viewer', 'photos.vcf'), undefined, { binary: 'keep' }).cards.find((c) => c.version === '2.1');
        const photo = card?.lines.find((line) => line.name === 'PHOTO');

        expect(photo?.value.startsWith('iVBORw0KGgo')).toBe(true);
        expect(card?.lines.map((line) => line.name)).toEqual(['VERSION', 'FN', 'PHOTO']);
    });

    test('a value past the limit keeps its length, not its text', () => {
        const big = 'A'.repeat(BINARY_LIMIT + 10);
        const card = splitCards(`BEGIN:VCARD\r\nVERSION:3.0\r\nPHOTO;ENCODING=b:${big.slice(0, 100)}\r\n ${big.slice(100)}\r\nFN:After\r\nEND:VCARD\r\n`, undefined, { binary: 'keep' }).cards[0];
        const photo = card?.lines.find((line) => line.name === 'PHOTO');

        expect(photo?.value).toBe('');
        expect(photo?.droppedLength).toBe(big.length);
        expect(card?.lines.at(-1)?.name).toBe('FN');
    });
});
