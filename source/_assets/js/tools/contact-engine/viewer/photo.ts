import { param } from '../content-line';
import type { ContentLine, DiagnosticCode } from '../types';
import type { PhotoFormat, PhotoInfo } from './types';

/**
 * Photos in a card (specs/010-vcard-viewer/research.md R8). Only an image
 * carried inside the file is ever shown, and only once its own bytes say it
 * is a JPEG, PNG, GIF or WebP of a reasonable size: the type the card
 * declares is not believed, an SVG (which can carry script) is never shown,
 * and an address is never fetched.
 */

export const PHOTO_LIMITS = {
    /** Decoded bytes. */
    bytes: 5 * 1024 * 1024,
    /** Width times height, so a small file cannot unpack into a huge bitmap. */
    pixels: 16_000_000,
} as const;

/** Enough base64 to hold a PNG, GIF or WebP header, and the start of a JPEG. */
const PREFIX = 4096;

/** The base64 text of an embedded image, or null when the value is an address or not base64. */
function base64Of(line: ContentLine): string | null {
    const encoding = param(line, 'ENCODING');

    if (encoding === 'B' || encoding === 'BASE64') {
        return line.value;
    }

    const data = /^data:[^,]*;base64,/i.exec(line.value.trim());

    return data === null ? null : line.value.trim().slice(data[0].length);
}

function isAddress(line: ContentLine): boolean {
    const value = param(line, 'VALUE');

    return value === 'URI' || value === 'URL' || /^[a-z][a-z0-9+.-]*:/i.test(line.value.trim());
}

/** Bytes from base64, ignoring white space; null when it is not base64. */
export function fromBase64(text: string): Uint8Array | null {
    const clean = text.replace(/\s+/g, '');

    try {
        const binary = atob(clean);

        return Uint8Array.from(binary, (char) => char.charCodeAt(0));
    } catch {
        return null;
    }
}

/** The decoded size of a base64 text, without decoding it. */
export function base64Size(length: number, text = ''): number {
    const padding = text.endsWith('==') ? 2 : text.endsWith('=') ? 1 : 0;

    return Math.max(0, Math.floor((length * 3) / 4) - padding);
}

/** What the bytes are, read from their own signature, and the size the header states. */
export function inspect(bytes: Uint8Array): { format: PhotoFormat; width?: number; height?: number } | null {
    const at = (i: number) => bytes[i] ?? 0;
    const ascii = (from: number, length: number) => String.fromCharCode(...bytes.slice(from, from + length));

    if (at(0) === 0x89 && ascii(1, 3) === 'PNG' && at(4) === 0x0d && at(5) === 0x0a) {
        const view = new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength);

        return bytes.length >= 24 ? { format: 'png', width: view.getUint32(16), height: view.getUint32(20) } : { format: 'png' };
    }

    if (ascii(0, 6) === 'GIF87a' || ascii(0, 6) === 'GIF89a') {
        return { format: 'gif', width: at(6) | (at(7) << 8), height: at(8) | (at(9) << 8) };
    }

    if (ascii(0, 4) === 'RIFF' && ascii(8, 4) === 'WEBP') {
        const chunk = ascii(12, 4);

        if (chunk === 'VP8 ' && bytes.length >= 30) {
            return { format: 'webp', width: (at(26) | (at(27) << 8)) & 0x3fff, height: (at(28) | (at(29) << 8)) & 0x3fff };
        }

        if (chunk === 'VP8L' && bytes.length >= 25) {
            return { format: 'webp', width: 1 + (at(21) | ((at(22) & 0x3f) << 8)), height: 1 + ((at(22) >> 6) | (at(23) << 2) | ((at(24) & 0x0f) << 10)) };
        }

        if (chunk === 'VP8X' && bytes.length >= 30) {
            return { format: 'webp', width: 1 + (at(24) | (at(25) << 8) | (at(26) << 16)), height: 1 + (at(27) | (at(28) << 8) | (at(29) << 16)) };
        }

        return { format: 'webp' };
    }

    if (at(0) === 0xff && at(1) === 0xd8 && at(2) === 0xff) {
        return { format: 'jpeg', ...jpegSize(bytes) };
    }

    return null;
}

/** A JPEG's size, from its first start-of-frame marker, if the bytes reach it. */
function jpegSize(bytes: Uint8Array): { width?: number; height?: number } {
    let i = 2;

    while (i + 9 < bytes.length) {
        if (bytes[i] !== 0xff) {
            return {};
        }

        const marker = bytes[i + 1] ?? 0;
        const length = ((bytes[i + 2] ?? 0) << 8) | (bytes[i + 3] ?? 0);

        if (marker >= 0xc0 && marker <= 0xcf && marker !== 0xc4 && marker !== 0xc8 && marker !== 0xcc) {
            return { height: ((bytes[i + 5] ?? 0) << 8) | (bytes[i + 6] ?? 0), width: ((bytes[i + 7] ?? 0) << 8) | (bytes[i + 8] ?? 0) };
        }

        i += 2 + length;
    }

    return {};
}

function tooLarge(info: { width?: number; height?: number }): boolean {
    return info.width !== undefined && info.height !== undefined && info.width * info.height > PHOTO_LIMITS.pixels;
}

/**
 * What a PHOTO line holds, from the start of its value only: a card's photo
 * is looked at once while the file is read, and decoded in full only when the
 * page asks to show it.
 */
export function photoInfo(line: ContentLine): { info: PhotoInfo; code?: DiagnosticCode } {
    if (line.droppedLength !== undefined) {
        return { info: { kind: 'large', bytes: base64Size(line.droppedLength) }, code: 'photo-too-large' };
    }

    const base64 = base64Of(line);

    if (base64 === null) {
        return isAddress(line) ? { info: { kind: 'uri' }, code: 'photo-remote' } : { info: { kind: 'unsupported' }, code: 'photo-unsupported' };
    }

    const clean = base64.replace(/\s+/g, '');
    const bytes = base64Size(clean.length, clean);
    const head = fromBase64(clean.slice(0, PREFIX));
    const found = head === null ? null : inspect(head);

    if (found === null) {
        return { info: { kind: 'unsupported', bytes }, code: 'photo-unsupported' };
    }

    const info: PhotoInfo = { kind: 'embedded', format: found.format, bytes };

    if (found.width !== undefined && found.height !== undefined) {
        info.width = found.width;
        info.height = found.height;
    }

    if (bytes > PHOTO_LIMITS.bytes || tooLarge(found)) {
        return { info: { ...info, kind: 'large' }, code: 'photo-too-large' };
    }

    return { info };
}

/**
 * The photo's bytes, decoded in full and checked again (a JPEG's size may sit
 * past the prefix `photoInfo` looked at), or null when they should not be shown.
 */
export function photoBytes(line: ContentLine): { bytes: Uint8Array; format: PhotoFormat } | null {
    const base64 = base64Of(line);

    if (base64 === null || line.droppedLength !== undefined) {
        return null;
    }

    const bytes = fromBase64(base64);
    const found = bytes === null ? null : inspect(bytes);

    if (bytes === null || found === null || bytes.byteLength > PHOTO_LIMITS.bytes || tooLarge(found)) {
        return null;
    }

    return { bytes, format: found.format };
}

/** The line the viewer shows as the contact's picture: the first PHOTO, else the first LOGO. */
export function pictureLine(lines: readonly ContentLine[]): ContentLine | undefined {
    return lines.find((line) => line.name === 'PHOTO') ?? lines.find((line) => line.name === 'LOGO');
}
