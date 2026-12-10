import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { describe, expect, test } from 'vitest';
import { splitCards } from '../../source/_assets/js/tools/contact-engine/split';
import { inspect, photoBytes, photoInfo, pictureLine } from '../../source/_assets/js/tools/contact-engine/viewer/photo';

const cards = splitCards(readFileSync(join(import.meta.dirname, '../fixtures/viewer/photos.vcf'), 'utf8'), undefined, { binary: 'keep' }).cards;
const photoOf = (fn: string) => {
    const card = cards.find((c) => c.lines.some((line) => line.name === 'FN' && line.value === fn));

    return pictureLine(card?.lines ?? []);
};

describe('photos (R8)', () => {
    test.each([
        ['Jpeg Photo', 'jpeg'],
        ['Gif Photo', 'gif'],
        ['Webp Photo', 'webp'],
        ['Legacy Photo', 'png'],
    ])('%s is shown, recognised by its own bytes', (fn, format) => {
        const line = photoOf(fn)!;

        expect(photoInfo(line)).toEqual({ info: expect.objectContaining({ kind: 'embedded', format, width: expect.any(Number) }) });
        expect(photoBytes(line)?.format).toBe(format);
    });

    test('an SVG is never shown, whatever it claims', () => {
        expect(photoInfo(photoOf('Svg Photo')!)).toEqual({ info: expect.objectContaining({ kind: 'unsupported' }), code: 'photo-unsupported' });
        expect(photoBytes(photoOf('Svg Photo')!)).toBeNull();
    });

    test('the declared type is not believed: a PNG labelled JPEG is a PNG', () => {
        expect(photoInfo(photoOf('Lying Photo')!).info.format).toBe('png');
    });

    test('a header saying 25 megapixels is too large to show', () => {
        expect(photoInfo(photoOf('Huge Photo')!)).toEqual({ info: expect.objectContaining({ kind: 'large', width: 5000, height: 5000 }), code: 'photo-too-large' });
        expect(photoBytes(photoOf('Huge Photo')!)).toBeNull();
    });

    test('an address is never fetched: it is only described', () => {
        expect(photoInfo(photoOf('Remote Photo')!)).toEqual({ info: { kind: 'uri' }, code: 'photo-remote' });
        expect(photoBytes(photoOf('Remote Photo')!)).toBeNull();
    });

    test('a value over 5 MiB is too large, from its length alone', () => {
        const line = { name: 'PHOTO', params: new Map([['ENCODING', ['b']]]), value: '/9j/' + 'A'.repeat(8 * 1024 * 1024), line: 1 };

        expect(photoInfo(line)).toMatchObject({ info: { kind: 'large', format: 'jpeg' }, code: 'photo-too-large' });
    });

    test('inspect ignores what is not an image', () => {
        expect(inspect(new TextEncoder().encode('<svg xmlns="http://www.w3.org/2000/svg"/>'))).toBeNull();
        expect(inspect(new Uint8Array([0xff, 0xd8]))).toBeNull();
    });
});
