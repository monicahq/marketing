import type { FixedType, TargetKey } from '../types';

/**
 * The headings the converter recognises (specs/009-csv-to-vcard/research.md
 * R5). A heading is compared once folded (lower case, accents removed, every
 * run of punctuation and spaces one space), and only for equality: there is
 * no fuzzy matching, so a heading that is not here stays unassigned.
 *
 * These are data, not interface copy: they describe what other people's
 * files say, in the languages the site speaks, so they live here rather than
 * in lang/. A test checks that no folded heading points at two targets.
 */

export interface Alias {
    key: TargetKey | 'ignore';
    fixedType?: FixedType;
    /** Columns sharing a slot describe one value, so they share one group (Outlook's "Home City" and "Home Street"). */
    slot?: string;
    group?: number;
}

export function fold(heading: string): string {
    return heading
        .normalize('NFD')
        .replace(/\p{M}/gu, '')
        .toLocaleLowerCase('en')
        .replace(/[^\p{L}\p{N}]+/gu, ' ')
        .trim();
}

export type Entry = readonly [TargetKey | 'ignore', readonly string[], FixedType?];

/**
 * Words that mean one thing in one of the site's languages and another in a
 * second are left out: "apelido" (a nickname in Brazil, a surname in
 * Portugal), "aniversario" (a birthday in Portuguese, an anniversary in
 * Spanish), and "title" (a job or an honorific), which Outlook's own files
 * settle below.
 */
export const PLAIN: readonly Entry[] = [
    ['givenName', ['first name', 'firstname', 'given name', 'forename', 'prénom', 'vorname', 'nombre', 'nombre de pila', 'nome', 'primeiro nome', 'voornaam', '名', '名字', 'имя']],
    ['familyName', ['last name', 'lastname', 'surname', 'family name', 'nom', 'nom de famille', 'nachname', 'familienname', 'apellido', 'apellidos', 'sobrenome', 'último nome', 'achternaam', '姓', '姓氏', 'фамилия']],
    ['additionalName', ['middle name', 'middle names', 'additional name', 'additional names', 'deuxième prénom', 'autres prénoms', 'zweiter vorname', 'segundo nombre', 'nome do meio', 'tweede voornaam', '中间名', 'отчество']],
    ['namePrefix', ['name prefix', 'prefix', 'honorific prefix', 'civilité', 'anrede', 'tratamiento', 'tratamento', 'aanhef', '称谓', 'обращение']],
    ['nameSuffix', ['name suffix', 'suffix', 'honorific suffix', 'suffixe', 'namenszusatz', 'sufijo', 'sufixo', 'achtervoegsel', '后缀', 'суффикс']],
    ['fullName', ['full name', 'fullname', 'display name', 'name', 'contact name', 'nom complet', 'vollständiger name', 'anzeigename', 'nombre completo', 'nome completo', 'volledige naam', 'naam', '姓名', '全名', 'полное имя', 'фио']],
    ['nickname', ['nickname', 'nick name', 'surnom', 'spitzname', 'apodo', 'alcunha', 'bijnaam', '昵称', 'прозвище', 'ник']],
    ['email', ['email', 'e mail', 'email address', 'e mail address', 'mail', 'courriel', 'adresse e mail', 'adresse email', 'e mail adresse', 'correo', 'correo electrónico', 'endereço de e mail', 'e mailadres', '电子邮件', '邮箱', 'электронная почта', 'почта']],
    ['email', ['home email', 'personal email', 'e mail personnel', 'email personnel', 'e mail privat', 'correo personal', 'e mail pessoal', 'e mail privé', '个人邮箱', 'личная почта'], 'home'],
    ['email', ['work email', 'business email', 'office email', 'e mail professionnel', 'email professionnel', 'e mail geschäftlich', 'correo del trabajo', 'e mail comercial', 'e mail werk', '工作邮箱', 'рабочая почта'], 'work'],
    ['emailType', ['email type', 'email label', 'e mail type', 'type d e mail', 'type de courriel', 'e mail typ', 'tipo de correo', 'tipo de e mail', 'e mail soort', '邮箱类型', 'тип почты']],
    ['phoneType', ['phone type', 'phone label', 'telephone type', 'type de téléphone', 'telefontyp', 'tipo de teléfono', 'tipo de telefone', 'telefoontype', '电话类型', 'тип телефона']],
    ['addressType', ['address type', 'address label', 'type d adresse', 'adresstyp', 'tipo de dirección', 'tipo de endereço', 'adrestype', '地址类型', 'тип адреса']],
    ['urlType', ['website type', 'website label', 'url type', 'type de site web', 'website typ', 'tipo de sitio web', 'tipo de site', 'websitetype', '网站类型', 'тип сайта']],
    ['phone', ['phone', 'telephone', 'phone number', 'tel', 'téléphone', 'telefon', 'telefonnummer', 'teléfono', 'telefone', 'telefoon', 'telefoonnummer', '电话', 'телефон']],
    ['phone', ['mobile', 'mobile phone', 'cell', 'cell phone', 'cellphone', 'mobile number', 'portable', 'téléphone portable', 'téléphone mobile', 'mobil', 'mobiltelefon', 'handy', 'mobilnummer', 'móvil', 'celular', 'teléfono móvil', 'telemóvel', 'mobiel', 'mobiele telefoon', '手机', 'мобильный', 'мобильный телефон'], 'cell'],
    ['phone', ['work phone', 'business phone', 'office phone', 'téléphone professionnel', 'téléphone bureau', 'telefon geschäftlich', 'teléfono del trabajo', 'telefone comercial', 'telefoon werk', '工作电话', 'рабочий телефон'], 'work'],
    ['phone', ['home phone', 'téléphone domicile', 'telefon privat', 'teléfono de casa', 'telefone residencial', 'telefoon thuis', '家庭电话', 'домашний телефон'], 'home'],
    ['phone', ['fax', 'télécopie', 'telefax'], 'fax'],
    ['addressStreet', ['address', 'street', 'street address', 'address line 1', 'adresse', 'rue', 'straße', 'anschrift', 'dirección', 'calle', 'endereço', 'morada', 'rua', 'adres', 'straat', '地址', '街道', 'адрес', 'улица']],
    ['addressExtended', ['address line 2', 'extended address', 'complément d adresse', 'adresszusatz', 'complemento', 'адрес 2']],
    ['addressPoBox', ['po box', 'p o box', 'post office box', 'boîte postale', 'postfach', 'apartado de correos', 'caixa postal', 'postbus', '邮政信箱', 'абонентский ящик']],
    ['addressLocality', ['city', 'town', 'locality', 'ville', 'stadt', 'ort', 'ciudad', 'localidad', 'cidade', 'localidade', 'plaats', 'woonplaats', '城市', 'город']],
    ['addressRegion', ['region', 'state', 'province', 'county', 'state province', 'région', 'bundesland', 'provincia', 'estado', 'região', 'distrito', 'provincie', '省', '省份', 'регион', 'область']],
    ['addressPostalCode', ['postal code', 'postcode', 'zip', 'zip code', 'zipcode', 'code postal', 'postleitzahl', 'plz', 'código postal', 'cep', '邮编', '邮政编码', 'индекс', 'почтовый индекс']],
    ['addressCountry', ['country', 'country region', 'pays', 'land', 'país', '国家', 'страна']],
    ['url', ['website', 'web site', 'web page', 'webpage', 'url', 'homepage', 'home page', 'site', 'site web', 'site internet', 'webseite', 'sitio web', 'página web', 'página', '网站', '网址', 'сайт', 'веб сайт']],
    ['company', ['company', 'company name', 'organization', 'organisation', 'organization name', 'organization 1 name', 'employer', 'entreprise', 'société', 'firma', 'unternehmen', 'empresa', 'compañía', 'organización', 'organização', 'bedrijf', 'organisatie', '公司', '单位', 'компания', 'организация']],
    ['department', ['department', 'organization department', 'organization 1 department', 'département', 'abteilung', 'departamento', 'afdeling', '部门', 'отдел']],
    ['title', ['job title', 'jobtitle', 'position', 'job', 'organization title', 'organization 1 title', 'poste', 'fonction', 'berufsbezeichnung', 'cargo', 'puesto', 'functie', 'functietitel', '职位', '职务', 'должность']],
    ['role', ['role', 'rôle', 'rolle', 'rol', 'função', '角色', 'роль']],
    ['birthday', ['birthday', 'birth date', 'birthdate', 'date of birth', 'dob', 'date de naissance', 'anniversaire', 'geburtstag', 'geburtsdatum', 'cumpleaños', 'fecha de nacimiento', 'data de nascimento', 'verjaardag', 'geboortedatum', '生日', '出生日期', 'день рождения', 'дата рождения']],
    ['anniversary', ['anniversary', 'wedding anniversary', 'anniversaire de mariage', 'jahrestag', 'hochzeitstag', 'aniversario de boda', 'aniversário de casamento', 'trouwdag', '纪念日', 'годовщина']],
    ['note', ['notes', 'note', 'comments', 'comment', 'remarks', 'remarques', 'commentaires', 'notizen', 'anmerkungen', 'bemerkungen', 'kommentar', 'notas', 'comentarios', 'observações', 'comentários', 'notities', 'opmerkingen', '备注', '注释', 'заметки', 'примечание', 'комментарий']],
    ['category', ['categories', 'category', 'groups', 'group', 'tags', 'labels', 'group membership', 'catégories', 'groupes', 'étiquettes', 'kategorien', 'gruppen', 'categorías', 'grupos', 'etiquetas', 'categorias', 'categorieën', 'groepen', '分组', '标签', '类别', 'категории', 'группы', 'метки']],
    ['uid', ['uid', 'vcard uid']],
];

/** Read only when the file is Outlook's own export (see `outlookContext`). */
export const OUTLOOK: readonly Entry[] = [
    ['namePrefix', ['title']],
    ['phone', ['business phone', 'business phone 2', 'company main phone'], 'work'],
    ['phone', ['home phone 2'], 'home'],
    ['phone', ['business fax', 'home fax', 'other fax'], 'fax'],
    ['phone', ['other phone', 'primary phone', 'car phone', 'pager', 'callback', 'radio phone', 'isdn']],
    ['url', ['web page']],
    ['category', ['categories']],
    // Outlook's own bookkeeping: its defaults ("Normal", "False", "SMTP") and copies of other columns.
    ['ignore', ['priority', 'private', 'sensitivity', 'initials', 'e mail type', 'e mail 2 type', 'e mail 3 type', 'e mail display name', 'e mail 2 display name', 'e mail 3 display name']],
];

const OUTLOOK_SIGNATURE = ['e mail address', 'business street', 'home street', 'mobile phone', 'business phone'];

function table(entries: readonly Entry[]): Map<string, Alias> {
    const map = new Map<string, Alias>();

    for (const [key, headings, fixedType] of entries) {
        for (const heading of headings) {
            map.set(fold(heading), fixedType === undefined ? { key } : { key, fixedType });
        }
    }

    return map;
}

export const PLAIN_ALIASES = table(PLAIN);
export const OUTLOOK_ALIASES = table(OUTLOOK);

/** Whether the headings are Outlook's export: three of its signature headings at least. */
export function outlookContext(folded: readonly string[]): boolean {
    return OUTLOOK_SIGNATURE.filter((heading) => folded.includes(heading)).length >= 3;
}

const ADDRESS_PARTS: Record<string, TargetKey> = {
    type: 'addressType',
    label: 'addressType',
    'po box': 'addressPoBox',
    extended: 'addressExtended',
    'extended address': 'addressExtended',
    street: 'addressStreet',
    city: 'addressLocality',
    region: 'addressRegion',
    'postal code': 'addressPostalCode',
    country: 'addressCountry',
};

const OUTLOOK_ADDRESS_PARTS: Record<string, TargetKey | null> = {
    street: 'addressStreet',
    'street 2': 'addressExtended',
    // A third street line has nowhere to go: it stays unassigned, so its data is reported.
    'street 3': null,
    city: 'addressLocality',
    state: 'addressRegion',
    'postal code': 'addressPostalCode',
    'country region': 'addressCountry',
    'address po box': 'addressPoBox',
};

const OUTLOOK_KINDS: Record<string, FixedType | undefined> = { business: 'work', home: 'home', other: undefined };

/**
 * The numbered headings: the vCard to CSV converter's Standard CSV
 * (`Email 2 Type`, `Address 1 City`), Google Contacts' (`E-mail 2 - Value`,
 * `Address 1 - City`), and Outlook's addresses and email addresses. A
 * folded heading, or null.
 */
export function numbered(folded: string, outlook: boolean): Alias | null {
    let match = /^(email|e mail|phone|website) (\d+)(?: (type|value|label))?$/.exec(folded);

    if (match !== null) {
        const kind = match[1] === 'phone' ? 'phone' : match[1] === 'website' ? 'url' : 'email';
        const isType = match[3] === 'type' || match[3] === 'label';

        return { key: isType ? (`${kind}Type` as TargetKey) : kind, group: Number(match[2]) };
    }

    match = /^address (\d+) (.+)$/.exec(folded);

    if (match !== null) {
        if (match[2] === 'formatted') {
            return { key: 'ignore' };
        }

        const key = ADDRESS_PARTS[match[2] ?? ''];

        return key === undefined ? null : { key, group: Number(match[1]) };
    }

    if (!outlook) {
        return null;
    }

    match = /^e mail(?: (\d+))? address$/.exec(folded);

    if (match !== null) {
        return { key: 'email', group: Number(match[1] ?? 1) };
    }

    match = /^(business|home|other) (.+)$/.exec(folded);

    if (match !== null) {
        const key = OUTLOOK_ADDRESS_PARTS[match[2] ?? ''];

        if (key === null || key === undefined) {
            return null;
        }

        const fixedType = OUTLOOK_KINDS[match[1] ?? ''];

        return { key, slot: `address:${match[1]}`, ...(fixedType === undefined ? {} : { fixedType }) };
    }

    return null;
}
