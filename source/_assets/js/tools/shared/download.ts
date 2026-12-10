/**
 * Hands a tool's file to the browser as a download. The bytes become a Blob behind
 * an object URL, which a hidden link opens: nothing leaves the page. The viewer
 * passes a slice of the reader's own file, which is already a Blob.
 *
 * The link carries `data-turbo="false"` so Turbo never mistakes it for a
 * visit. The URL is revoked a minute later rather than at once, because
 * Safari starts reading it after the click has returned.
 */
export function saveFile(bytes: ArrayBuffer | Blob, filename: string, type: string): void {
    const url = URL.createObjectURL(new Blob([bytes], { type }));
    const link = document.createElement('a');

    link.href = url;
    link.download = filename;
    link.hidden = true;
    link.dataset['turbo'] = 'false';
    document.body.append(link);
    link.click();
    link.remove();

    setTimeout(() => URL.revokeObjectURL(url), 60_000);
}
