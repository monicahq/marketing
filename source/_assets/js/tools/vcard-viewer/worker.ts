import { createHandler } from './handler';
import type { Reply, Request } from './protocol';

/**
 * The viewer's worker: reading, indexing and searching happen here, off the
 * page's thread, so a file of fifty thousand contacts never freezes the page.
 *
 * The worker's global scope is typed by hand, because the TypeScript library
 * that describes it cannot be loaded beside the DOM's in one project.
 */
const scope = self as unknown as {
    postMessage(message: Reply, transfer?: Transferable[]): void;
    onmessage: ((event: MessageEvent<Request>) => void) | null;
};

const { handle, cancel } = createHandler((reply, transfer) => scope.postMessage(reply, transfer ?? []));

// One request at a time, in the order sent, except a cancel: it has to reach
// the read it stops, which pauses for it every few hundred cards.
let queue = Promise.resolve();

scope.onmessage = (event) => {
    const request = event.data;

    if (request.type === 'cancel') {
        cancel(request.of);

        return;
    }

    queue = queue.then(() => handle(request));
};
