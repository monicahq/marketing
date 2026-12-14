# Data model: Send sign up buttons to the registration form

No new data. Two existing values change:

- **`links.getStarted`** (`config.php`): the destination of every sign up and get started button. From `https://my.monicahq.com/preview` to `https://my.monicahq.com/register`. One value for every locale.
- **Comparison price rows** (`lang/<locale>.php`, under `compareDex`, `compareFolk`, `compareMesh`): a three-cell row (label, competitor, Monica). The Monica cell loses its last sentence; the other cells and the rest of the cell are unchanged.

Plus one new `changes.php` entry: `at` (UTC), `summary`, `pages` (`all`, `compareDex`, `compareFolk`, `compareMesh`).
