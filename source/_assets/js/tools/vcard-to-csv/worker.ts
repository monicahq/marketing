import { createHandler } from './handler';
import type { Reply, Request } from './protocol';

/**
 * The converter's worker: reading, converting and writing happen here, off
 * the page's thread, so a file of fifty thousand contacts never freezes the
 * page, and cancelling is terminating this worker.
 *
 * The worker's global scope is typed by hand, because the TypeScript library
 * that describes it cannot be loaded beside the DOM's in one project.
 */
const scope = self as unknown as {
    postMessage(message: Reply, transfer?: Transferable[]): void;
    onmessage: ((event: MessageEvent<Request>) => void) | null;
};

const handle = createHandler((reply, transfer) => scope.postMessage(reply, transfer ?? []));

// One request at a time, in the order sent: a preview asked for while files
// are still being read waits for them rather than describing half a batch.
let queue = Promise.resolve();

scope.onmessage = (event) => {
    queue = queue.then(() => handle(event.data));
};
