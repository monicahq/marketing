import type { LossReason, TargetVersion } from '../vcard/transcode';
import type { ViewerSource } from '../viewer/types';

/**
 * The vCard merger's types (specs/011-vcard-merger/data-model.md). The files
 * and their records are the viewer's (`ViewerSource`, `ViewerRecord`); the
 * merger only adds their order, the settings, the plan and the output.
 */

export type MergeMode = 'preserve' | 'convert';

export interface MergeSettings {
    mode: MergeMode;
    /** Read only when `mode` is `convert`. */
    version: TargetVersion;
    /** Raised by the page on every change to the files, their order, the mode or the version. */
    revision: number;
}

/** Why a record cannot go in the file (research.md R2). */
export type LeftOutCode = 'card-unterminated' | 'version-missing' | 'version-unknown';

export interface RecordIssue {
    ordinal: number;
    /** A record left out, or one included with a warning. */
    kind: 'left-out' | 'warning';
    code: string;
}

/** A file as the merger lists it: the viewer's summary and what the merge makes of it. */
export interface MergeSource extends ViewerSource {
    included: number;
    leftOut: number;
    withWarnings: number;
    /** The first issues, in record order; `issueCount` says how many there are. */
    issues: RecordIssue[];
    issueCount: number;
}

export interface LeftOut {
    sourceId: number;
    ordinal: number;
    code: LeftOutCode;
}

export interface MergeLoss {
    sourceId: number;
    ordinal: number;
    property: string;
    reason: LossReason;
}

export type MergeBlock = 'too-few-files' | 'encoding-mixed' | 'range-unreliable';

export interface MergePlan {
    revision: number;
    files: number;
    readableFiles: number;
    /** Records that go in the file: the output's count. */
    readable: number;
    leftOut: LeftOut[];
    /** Included records with a warning or a note; never added to `readable`. */
    withWarnings: number;
    versions: string[];
    encodings: string[];
    blocked: MergeBlock | null;
    /** Convert only. */
    losses: MergeLoss[];
    lossContacts: number;
}

/** A byte range of the reader's own file, or a few bytes the merger adds (a byte order mark, a line break). */
export type OutputPart = { sourceId: number; start: number; end: number } | { bytes: number[] };

export interface MergeOutput {
    revision: number;
    /** Preserve: the page joins these from its `File`s (research.md R4). */
    parts?: OutputPart[];
    /** Convert: UTF-8 with CRLF. */
    bytes?: ArrayBuffer;
    encoding: string;
    count: number;
    size: number;
    versions: string[];
}
