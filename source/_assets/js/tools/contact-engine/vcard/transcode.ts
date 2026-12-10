import { param } from '../content-line';
import type { RawCard } from '../split';
import type { ContentLine } from '../types';
import { decodeValue } from '../values';
import { fold } from './fold';

/**
 * One card rewritten into vCard 3.0 or 4.0, line by line (specs/011-vcard-
 * merger/research.md R6), for the vCard merger's "Convert to one version".
 *
 * It does not go through `Contact`, which keeps no photo, no group and no
 * custom property: every line is carried across with its group and its
 * parameters, and only what the target version cannot hold is left out and
 * reported (R7). Nothing is invented: a date is never given a year, a card
 * missing its name is not given one.
 */

export type TargetVersion = '3.0' | '4.0';

export type LossReason = 'not-in-target' | 'partial-date' | 'date-unreadable' | 'too-large' | 'nested-card' | 'charset-unsupported' | 'unreadable-line';

const REASONS: ReadonlySet<string> = new Set<LossReason>(['not-in-target', 'partial-date', 'date-unreadable', 'too-large', 'nested-card', 'charset-unsupported', 'unreadable-line']);

export interface Loss {
    property: string;
    reason: LossReason;
}

/** Properties the target version has no slot for (R7). */
const LOST: Record<TargetVersion, ReadonlySet<string>> = {
    '3.0': new Set(['KIND', 'GENDER', 'ANNIVERSARY', 'LANG', 'MEMBER', 'RELATED', 'CLIENTPIDMAP', 'XML']),
    '4.0': new Set(['LABEL', 'AGENT', 'MAILER', 'NAME', 'PROFILE', 'CLASS', 'SORT-STRING']),
};

const BINARY = new Set(['PHOTO', 'LOGO', 'SOUND', 'KEY']);
const STRUCTURED = new Set(['N', 'ADR', 'ORG', 'GENDER', 'CLIENTPIDMAP']);
const DATES = new Set(['BDAY', 'ANNIVERSARY', 'DEATHDATE']);
const URIS = new Set(['URL', 'SOURCE', 'FBURL', 'CALURI', 'CALADRURI', 'IMPP', 'MEMBER', 'RELATED']);
/** Written by the transcoder itself, or carried by the value it rewrites. */
const FRAMING = new Set(['BEGIN', 'END', 'VERSION']);
/** Parameters that describe the value's old encoding, never carried over. */
const DROPPED_PARAMS = new Set(['ENCODING', 'CHARSET']);

const MEDIA_TYPES: Record<string, string> = {
    JPEG: 'image/jpeg', JPG: 'image/jpeg', PNG: 'image/png', GIF: 'image/gif', WEBP: 'image/webp', BMP: 'image/bmp', TIFF: 'image/tiff',
    WAVE: 'audio/wav', WAV: 'audio/wav', MP3: 'audio/mpeg', OGG: 'audio/ogg', PGP: 'application/pgp-keys', X509: 'application/pkix-cert',
};

/**
 * The card's lines in the target version, framed by BEGIN, VERSION and END,
 * each folded and ending in CRLF, and every line left out with its reason.
 */
export function transcodeCard(card: RawCard, fileEncoding: string, target: TargetVersion): { text: string; losses: Loss[] } {
    const source = card.version ?? '3.0';
    const out: string[] = ['BEGIN:VCARD\r\n', `VERSION:${target}\r\n`];
    const losses: Loss[] = [];

    for (const name of card.nested) {
        losses.push({ property: name, reason: 'nested-card' });
    }

    for (let i = 0; i < card.unreadable; i++) {
        losses.push({ property: '', reason: 'unreadable-line' });
    }

    for (const line of card.lines) {
        if (FRAMING.has(line.name)) {
            continue;
        }

        const result = transcodeLine(line, source, fileEncoding, target);

        if (REASONS.has(result)) {
            losses.push({ property: line.name, reason: result as LossReason });
        } else {
            out.push(fold(result));
        }
    }

    out.push('END:VCARD\r\n');

    return { text: out.join(''), losses };
}

function transcodeLine(line: ContentLine, source: string, fileEncoding: string, target: TargetVersion): string | LossReason {
    if (LOST[target].has(line.name)) {
        return 'not-in-target';
    }

    const prefix = line.group === undefined ? line.name : `${line.group}.${line.name}`;

    if (BINARY.has(line.name)) {
        return binaryLine(line, prefix, target);
    }

    const decoded = decodeValue(line, fileEncoding);

    if (decoded.charsetUnsupported) {
        return 'charset-unsupported';
    }

    // A 2.1 value, or one that was quoted-printable, is plain text now and
    // takes the target's escaping; a 3.0 or 4.0 value is already escaped
    // the way both versions escape, and is kept as written.
    const plain = source === '2.1' || decoded.text !== line.value;
    const params = new Map(line.params);
    let value: string;

    if (DATES.has(line.name) && param(line, 'VALUE') === 'TEXT') {
        // A date written as words ("circa 1800"): 4.0 says so with
        // VALUE=text, 3.0 has no way to.
        if (target === '3.0') {
            return 'date-unreadable';
        }

        value = plain ? escapeText(decoded.text) : line.value;
    } else if (DATES.has(line.name)) {
        const date = dateLine(decoded.text, target);

        if (REASONS.has(date)) {
            return date;
        }

        params.delete('VALUE');
        value = date;
    } else if (line.name === 'TEL' && /^tel:/i.test(decoded.text)) {
        params.delete('VALUE');
        value = target === '4.0' ? decoded.text : decoded.text.replace(/^tel:/i, '');
        if (target === '4.0') params.set('VALUE', ['uri']);
    } else if (URIS.has(line.name)) {
        value = decoded.text.replace(/\\:/g, ':').replace(/[\x00-\x1f\x7f]/g, '');
    } else if (!plain) {
        value = line.value;
    } else if (STRUCTURED.has(line.name)) {
        value = components(decoded.text).map(escapeComponent).join(';');
    } else {
        value = escapeText(decoded.text);
    }

    return `${prefix}${writeParams(params, line.name, target)}:${value}`;
}

/** PHOTO, LOGO, SOUND, KEY: embedded as base64 the target's way, or kept as a link, never fetched. */
function binaryLine(line: ContentLine, prefix: string, target: TargetVersion): string | LossReason {
    if (line.droppedLength !== undefined) {
        return 'too-large';
    }

    const params = new Map(line.params);
    const encoding = param(line, 'ENCODING');
    const dataUri = /^data:([^;,]*)(?:;[^,]*)?;base64,(.*)$/is.exec(line.value.trim());
    let media: string | undefined;
    let base64: string | undefined;

    if (dataUri !== null) {
        media = dataUri[1] || undefined;
        base64 = dataUri[2];
    } else if (encoding === 'B' || encoding === 'BASE64') {
        const type = line.params.get('TYPE')?.find((value) => MEDIA_TYPES[value.toUpperCase()] !== undefined || value.includes('/'));
        media = type === undefined ? undefined : (MEDIA_TYPES[type.toUpperCase()] ?? type.toLowerCase());
        base64 = line.value;
    }

    for (const key of ['ENCODING', 'CHARSET', 'VALUE', 'TYPE', 'MEDIATYPE']) {
        params.delete(key);
    }

    const rest = writeParams(params, line.name, target);

    if (base64 === undefined) {
        // A link: a URI as written, whatever the version called it.
        const uri = line.value.trim().replace(/[\x00-\x1f\x7f]/g, '');

        return target === '3.0' ? `${prefix};VALUE=uri${rest}:${uri}` : `${prefix}${rest}:${uri}`;
    }

    const clean = base64.replace(/\s+/g, '');

    if (target === '4.0') {
        return `${prefix}${rest}:data:${media ?? 'application/octet-stream'};base64,${clean}`;
    }

    const subtype = media?.split('/')[1]?.toUpperCase();

    return `${prefix};ENCODING=b${subtype === undefined ? '' : `;TYPE=${subtype}`}${rest}:${clean}`;
}

/**
 * BDAY, ANNIVERSARY and DEATHDATE. A full date is written in the target's
 * form (3.0 extended, 4.0 basic), its time kept. A date without its year
 * exists only in 4.0: in 3.0 it is a loss, never a guessed year.
 */
function dateLine(text: string, target: TargetVersion): string | LossReason {
    const raw = text.trim();
    const full = /^(\d{4})-?(\d{2})-?(\d{2})(T.*)?$/.exec(raw);

    if (full !== null) {
        const [, year, month, day, time = ''] = full;

        return target === '3.0' ? `${year}-${month}-${day}${time}` : `${year}${month}${day}${time.replace(/:/g, '')}`;
    }

    const partial = /^(?:--(\d{2})-?(\d{2})|(\d{4})-(\d{2})|(\d{4})|--(\d{2})|---(\d{2}))$/.exec(raw);

    if (partial === null) {
        return 'date-unreadable';
    }

    if (target === '3.0') {
        return 'partial-date';
    }

    const [, md1, md2, ym1, ym2, y, m, d] = partial;

    if (md1 !== undefined) return `--${md1}${md2}`;
    if (ym1 !== undefined) return `${ym1}-${ym2}`;
    if (y !== undefined) return y;
    if (m !== undefined) return `--${m}`;

    return `---${d}`;
}

/**
 * The parameters in the target's spelling. TYPE and the preference are
 * rewritten (2.1 bare types, `TYPE=pref` against `PREF=1`); ENCODING and
 * CHARSET described the old value and go; everything else is kept as
 * written, custom parameters included.
 */
function writeParams(params: Map<string, string[]>, name: string, target: TargetVersion): string {
    let types = (params.get('TYPE') ?? []).map((type) => type.toLowerCase());
    let preferred = types.includes('pref');
    const pref = params.get('PREF')?.[0];

    if (pref !== undefined && Number(pref) === 1) {
        preferred = true;
    }

    types = types.filter((type) => type !== 'pref' && !(target === '4.0' && name === 'EMAIL' && type === 'internet'));

    const out: string[] = [];

    if (target === '3.0') {
        const tokens = [...types.map((type) => type.toUpperCase()), ...(preferred ? ['PREF'] : [])];
        if (tokens.length > 0) out.push(`TYPE=${tokens.join(',')}`);
    } else {
        if (types.length > 0) out.push(`TYPE=${types.join(',')}`);
        if (preferred) out.push('PREF=1');
    }

    for (const [key, values] of params) {
        if (key === 'TYPE' || key === 'PREF' || DROPPED_PARAMS.has(key) || values.length === 0) {
            continue;
        }

        out.push(`${key}=${values.map(quote).join(',')}`);
    }

    return out.map((token) => `;${token}`).join('');
}

/** A parameter value, quoted when it holds a separator. A double quote cannot be written in 3.0 and is dropped. */
function quote(value: string): string {
    const clean = value.replace(/"/g, '').replace(/[\x00-\x1f\x7f]/g, '');

    return /[;:,]/.test(clean) ? `"${clean}"` : clean;
}

/** A plain value's components, split on its unescaped semicolons, escapes removed. */
function components(value: string): string[] {
    const parts: string[] = [];
    let current = '';

    for (let i = 0; i < value.length; i++) {
        const char = value[i] ?? '';

        if (char === '\\' && value[i + 1] === ';') {
            current += ';';
            i++;
        } else if (char === ';') {
            parts.push(current);
            current = '';
        } else {
            current += char;
        }
    }

    parts.push(current);

    return parts;
}

/** Text escaping shared by 3.0 and 4.0: backslash, comma and line break. */
function escapeText(value: string): string {
    return value.replace(/\r\n?/g, '\n').replace(/\\/g, '\\\\').replace(/,/g, '\\,').replace(/\n/g, '\\n');
}

function escapeComponent(value: string): string {
    return escapeText(value).replace(/;/g, '\\;');
}
