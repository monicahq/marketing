import { describe, expect, it } from 'vitest';

import { matches, type Query, read, type Row, searchable, write } from '../../source/_assets/js/tools/press/query';

const none: Query = { q: '', category: '', language: '', country: '', year: '', version: '' };
const row: Row = {
    category: 'tutorials',
    language: 'fr',
    country: 'BE',
    year: '2021',
    version: '',
    text: searchable(['Un Échange sur Synology', 'Noémie', 'docker portainer']),
};

describe('matches', () => {
    it.each([
        ['nothing asked', {}, true],
        ['capitals and no accent', { q: 'ECHANGE' }, true],
        ['an accent the text lacks', { q: 'sýnology' }, true],
        ['words in another order', { q: '  portainer   echange ' }, true],
        ['one word of two missing', { q: 'synology podman' }, false],
        ['a filter that fits', { language: 'fr' }, true],
        ['a filter that does not', { language: 'es' }, false],
        ['one filter of two', { language: 'fr', year: '2020' }, false],
        ['a filter that fits and a search that does not', { country: 'BE', q: 'podman' }, false],
        ['a version the mention does not state', { version: '6' }, false],
    ])('%s', (_, asked, expected) => {
        expect(matches(row, { ...none, ...asked })).toBe(expected);
    });

    it('finds Chinese text', () => {
        expect(matches({ ...row, text: searchable(['年最具潜力与创新力开源项目']) }, { ...none, q: '开源' })).toBe(true);
    });
});

describe('the address', () => {
    const offered = { category: ['', 'videos'], language: ['', 'es'], country: ['', 'MX'], year: ['', '2018'], version: ['', '6'] };

    it('ignores a value no filter offers and keeps the others', () => {
        expect(read('?country=zz&language=es&q=crm', offered)).toEqual({ ...none, language: 'es', q: 'crm' });
    });

    it('comes back as it was written', () => {
        const query = { ...none, q: 'échange & co', category: 'videos', year: '2018' };
        expect(read(write('', query), offered)).toEqual(query);
    });

    it('drops what was cleared and keeps what is not ours', () => {
        expect(write('?q=old&year=2018&ref=x', none)).toBe('?ref=x');
        expect(write('?q=old', none)).toBe('');
    });
});
