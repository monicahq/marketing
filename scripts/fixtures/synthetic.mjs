/**
 * Writes synthetic files for the converters' performance tests:
 * tests/fixtures/vcard/generated/synthetic-<count>.vcf, plus photo-large.vcf
 * (a few cards carrying multi-megabyte photos), and
 * tests/fixtures/csv/generated/synthetic-<count>.csv for the CSV to vCard
 * converter. Gitignored, because they are large and this script makes the
 * same bytes every time from the same seed.
 *
 *     node scripts/fixtures/synthetic.mjs            # 100, 1000, 10000, 50000
 *     node scripts/fixtures/synthetic.mjs 2500       # just that count
 *     node scripts/fixtures/synthetic.mjs --viewer   # the viewer's files only
 *     node scripts/fixtures/synthetic.mjs --merger   # the merger's files only
 *
 * `--viewer` writes tests/fixtures/viewer/generated/synthetic-viewer-<count>.vcf
 * (1000, 5000, 50000) for checking the vCard viewer by hand. They are left out
 * of the default run, which the browser tests start on CI, because no test
 * reads them and writing them there slows the tests running beside it.
 *
 * `--merger` writes tests/fixtures/merger/generated/merger-<total>-<n>.vcf,
 * three files per total (5000 and 50000), for checking the vCard merger by
 * hand. Left out of the default run for the same reason.
 *
 * Every name, address and number is made up.
 */
import { mkdirSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join(dirname(fileURLToPath(import.meta.url)), '../..');
const out = join(root, 'tests/fixtures/vcard/generated');
const csvOut = join(root, 'tests/fixtures/csv/generated');
const viewerOut = join(root, 'tests/fixtures/viewer/generated');
const mergerOut = join(root, 'tests/fixtures/merger/generated');

const FIRST = ['Alice', 'Théo', 'Lucie', 'Jordan', 'Amara', 'Kenji', 'Sofia', 'Mateo', 'Noor', 'Ingrid', 'Ravi', 'Zoé', 'Mei', 'Lukas', 'Camille', 'Hana', 'Diego', 'Elif', 'Aisha', 'Yuki'];
const LAST = ['Martin', 'Nakamura', 'Okafor', 'García', 'Dubois', 'Lindqvist', 'Haddad', 'Kowalski', 'Moreau', 'Patel', 'Rossi', 'Silva', 'Novak', 'Fischer', 'Chen', 'Mensah'];
const CITY = ['Montréal', 'Lyon', 'Berlin', 'Lisboa', 'Utrecht', 'Osaka', 'Accra', 'Porto'];

/** A small deterministic generator (Park and Miller), so runs are comparable. */
function random(seed) {
    let state = seed;
    return () => {
        state = (state * 16807) % 2147483647;
        return (state - 1) / 2147483646;
    };
}

export function synthetic(count, seed = 11) {
    const r = random(seed);
    const pick = (list) => list[Math.floor(r() * list.length)];
    const digits = (n) => Array.from({ length: n }, () => Math.floor(r() * 10)).join('');
    const cards = [];

    for (let i = 1; i <= count; i++) {
        const first = pick(FIRST);
        const last = pick(LAST);
        const slug = `${first}.${last}.${i}`.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase();
        const lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            `N:${last};${first};;;`,
            `FN:${first} ${last}`,
            `EMAIL;TYPE=INTERNET;TYPE=HOME:${slug}@example.com`,
            `TEL;TYPE=CELL:+1 555 ${digits(3)} ${digits(4)}`,
        ];

        if (r() < 0.5) lines.push(`EMAIL;TYPE=INTERNET;TYPE=WORK:${slug}@work.example`);
        if (r() < 0.4) lines.push(`TEL;TYPE=HOME:+1 555 ${digits(3)} ${digits(4)}`);
        if (r() < 0.6) lines.push(`ADR;TYPE=HOME:;;${1 + Math.floor(r() * 200)} Example Street;${pick(CITY)};;${digits(5)};`);
        if (r() < 0.7) lines.push(`BDAY:${r() < 0.2 ? '--' : 1950 + Math.floor(r() * 55) + '-'}${String(1 + Math.floor(r() * 12)).padStart(2, '0')}-${String(1 + Math.floor(r() * 28)).padStart(2, '0')}`);
        if (r() < 0.3) lines.push(`NOTE:Met in ${pick(CITY)}\\, talked about books.`);

        lines.push('END:VCARD');
        cards.push(lines.join('\r\n'));
    }

    return cards.join('\r\n') + '\r\n';
}

/**
 * A CSV of `count` rows in the headings people's spreadsheets use, several
 * emails and phones on some rows, a note with a line break on a few.
 */
export function syntheticCsv(count, seed = 13) {
    const r = random(seed);
    const pick = (list) => list[Math.floor(r() * list.length)];
    const digits = (n) => Array.from({ length: n }, () => Math.floor(r() * 10)).join('');
    const rows = ['First Name,Last Name,Email,Work Email,Mobile,Home Phone,Company,City,Birthday,Notes'];

    for (let i = 1; i <= count; i++) {
        const first = pick(FIRST);
        const last = pick(LAST);
        const slug = `${first}.${last}.${i}`.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase();
        const birthday = r() < 0.7 ? `${1950 + Math.floor(r() * 55)}-${String(1 + Math.floor(r() * 12)).padStart(2, '0')}-${String(1 + Math.floor(r() * 28)).padStart(2, '0')}` : '';
        const note = r() < 0.2 ? `"Met in ${pick(CITY)}, talked about books.\nCall back in spring."` : '';

        rows.push(
            [
                first,
                last,
                `${slug}@example.com`,
                r() < 0.5 ? `${slug}@work.example` : '',
                `+1 555 ${digits(3)} ${digits(4)}`,
                r() < 0.4 ? `+1 555 ${digits(3)} ${digits(4)}` : '',
                r() < 0.3 ? 'Example Company' : '',
                pick(CITY),
                birthday,
                note,
            ].join(','),
        );
    }

    return rows.join('\r\n') + '\r\n';
}

/** Three cards, each with a photo of about `megabytes`, folded at 75 columns. */
export function largePhotos(megabytes = 4) {
    const r = random(7);
    const bytes = Buffer.alloc(megabytes * 1024 * 1024, 0).map(() => Math.floor(r() * 256));
    const b64 = bytes.toString('base64');
    const folded = b64.match(/.{1,74}/g).map((line) => ' ' + line).join('\r\n');

    return [1, 2, 3]
        .map((i) => ['BEGIN:VCARD', 'VERSION:3.0', `FN:Photo Person ${i}`, `EMAIL:photo${i}@example.com`, 'PHOTO;ENCODING=b;TYPE=JPEG:' + folded.slice(1), 'END:VCARD'].join('\r\n'))
        .join('\r\n') + '\r\n';
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
    const viewer = process.argv.includes('--viewer');
    const merger = process.argv.includes('--merger');
    const counts = process.argv.slice(2).filter((arg) => !arg.startsWith('--')).map(Number);

    if (merger) {
        mkdirSync(mergerOut, { recursive: true });

        for (const total of counts.length > 0 ? counts : [5000, 50000]) {
            // Three files, as a reader with an old phone, a new one and a work account would have.
            const parts = [Math.floor(total / 2), Math.floor(total / 3)];
            parts.push(total - parts[0] - parts[1]);
            parts.forEach((count, index) => {
                writeFileSync(join(mergerOut, `merger-${total}-${index + 1}.vcf`), synthetic(count, 17 + index));
                console.log(`merger-${total}-${index + 1}.vcf`);
            });
        }

        process.exit(0);
    }

    if (viewer) {
        mkdirSync(viewerOut, { recursive: true });

        for (const count of counts.length > 0 ? counts : [1000, 5000, 50000]) {
            writeFileSync(join(viewerOut, `synthetic-viewer-${count}.vcf`), synthetic(count));
            console.log(`synthetic-viewer-${count}.vcf`);
        }

        process.exit(0);
    }

    mkdirSync(out, { recursive: true });

    for (const count of counts.length > 0 ? counts : [100, 1000, 10000, 50000]) {
        writeFileSync(join(out, `synthetic-${count}.vcf`), synthetic(count));
        console.log(`synthetic-${count}.vcf`);
    }

    writeFileSync(join(out, 'photo-large.vcf'), largePhotos());
    console.log('photo-large.vcf');

    mkdirSync(csvOut, { recursive: true });

    for (const count of counts.length > 0 ? counts : [1000, 10000, 50000]) {
        writeFileSync(join(csvOut, `synthetic-${count}.csv`), syntheticCsv(count));
        console.log(`synthetic-${count}.csv`);
    }

}
