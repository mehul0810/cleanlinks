# CleanLinks 1.2 management design contract

Status: proposed; visual and information-architecture approval pending (#74).
Baseline: release/1.2.0 at 741dc6389bd6d685a5854c00fdad577d67483208. The [shared command contract](docs/1.2/114-foundation.md) describes the available backend, not a completed management interface.

## Product direction

Help WordPress users create, inspect and manage short links with destination-first forms and dependable saved-state feedback. Keep WordPress admin chrome and its menu. Recommend All Links as the landing surface, with Add Link and Bulk Create as primary task entries; Groups and existing Export remain dedicated WordPress admin surfaces. There is no new analytics dashboard, settings area or custom sidebar.

Prefer WordPress system typography, native control sizes, restrained blue primary actions, gray page background and white working surfaces. One primary action per state. Use normal tables on desktop and labeled stacked rows at narrow widths. A saved short URL is a result, while a proposed URL is explicitly a preview.

## Source and control map

| Control or information | Current source / command boundary |
| --- | --- |
| Title, ID, slug, status | cleanlinks CPT via PostTypeRegistrar; LinkCommands reads and writes saved state |
| Saved short URL / Copy | WordPress get_permalink; never an unsaved slug |
| Destination | cleanlink_redirect_url; UrlValidator and LinkMetadataCommand |
| Nofollow | cleanlink_redirect_nofollow; existing X-Robots-Tag behavior |
| Lifetime clicks | cleanlink_redirect_count; AccessCounter |
| Redirect | Existing Redirector; fixed default behavior, no new selector |
| Group membership | cleanlinks_groups taxonomy; TaxoNomy |
| Export | Admin/Export, ExportQuery and ExportCsvSerializer; published links only, manage_options |
| Bulk preview / results | #53 owns parsing and zero-write preview. LinkCommands::execute_rows saves 1-50 rows per request and returns individual outcomes. |

Do not show time series, recent clicks, health, unique clicks, 30-day totals, UTM builders or analytics export. Historical concept requests for these surfaces are superseded by the updated issues.

## Screen and state specification

| Surface | Desktop composition | Narrow composition | Required states |
| --- | --- | --- | --- |
| All Links (#115) | Heading + Add Link; secondary Bulk Create; search/status/group filters; table with title, saved URL, destination, status, groups and lifetime clicks; pagination | Search first, filters wrap; labeled list rows; row actions remain reachable | Empty, filtered empty, loading, permission failure, copy success/failure |
| Single create (#51) | Destination full-width first; editable suggested title and slug next; proposed short URL labeled Preview; existing groups; advanced nofollow disclosure; Create link and Save draft according to role | One column, input labels above, action row wraps; results stay in reading order | Invalid field, expired session with input retained, slug conflict, submitting, confirmed saved ID/URL, Create another |
| Edit (#50) | Saved URL/copy, destination form, status/groups, lifetime clicks and fixed redirect semantics together; Save changes; explicit status/trash actions | Saved summary then form then actions; no fixed obstruction | Unchanged, dirty, rejected save, stale edit conflict, unpublish retains count, restore, explicit slug-change confirmation |
| Bulk input (#53) | Paste URLs or Upload CSV; supported headers/template/limits and duplicate policy before input | One column with source choice then input | Encoding/size/type/header error; input retained |
| Mapping and preview (#53) | Map destination/title/slug/groups; zero-write preview with row number, proposed values, ready/error/duplicate reason; select valid rows; publication choice | Row summary with expandable details and selectable controls | Invalid rows mixed with valid, duplicate slug defaults to skip, correction/removal, concurrent conflict at commit |
| Import and results (#53) | Progress with exact persisted counts; cancel stops remaining rows; final saved IDs/URLs, skipped/failed reasons, error CSV and retry failed only | Status summary and labeled row results | Interrupted/resumed, retry without duplicate creation, cancelled with already-created rows retained, partial failure |
| Groups | Native taxonomy surface retained, existing membership semantics | Core WordPress responsive behavior | Empty, duplicate, validation, permission denied |
| Export | Existing export action with precise published-only scope and actual schema; no analytics choice | One-column scope/action | Permission denied, download start and failure; no fabricated completion |

## Permissions, feedback and accessibility

Use current CPT create_posts and object-level edit_post checks. Published and private status choices require publish_posts. Group assignment checks taxonomy assign_terms; group administration checks manage_categories. Export retains manage_options. Hiding controls is only presentation: server authorization is authoritative.

Keep search, filters and pagination when returning from an edit. Show the number of selected rows before a bulk action, confirm destructive actions and report partial successes. Keep the existing editor reachable where commands are unavailable. Never silently retry an uncertain save through the legacy editor.

After a save, show the persisted status and place Copy short URL beside the confirmed published URL. Drafts are not public redirects. Retry unchanged requests with the same key; reconcile an uncertain expired request before creating another link. On stale edits, preserve input and offer to compare it with the saved record.

Show field errors next to their controls and link them from a focusable error summary. Preserve typed values after validation or session failure. Announce persisted success, copying, progress and failures through appropriate live regions. Label every input; use semantic buttons, tables and headings. Status must be readable without color. Maintain visible keyboard focus and logical order. Unsaved navigation offers stay/leave; saved URL changes require explicit confirmation explaining that shared links can break.

Desktop review target: 1440 x 1024. Narrow review target: 390 x 844. Subsequent #55/#56 proof must include 320px reflow, 200% zoom, long destination/slug/group names, empty/error/busy/success states, keyboard-only use, focus restoration and screen-reader feedback.

## Design approval

Before changing production UI, navigation, copy or CSS, present desktop and narrow mockups for the surfaces above and obtain owner approval of the layout, navigation and copy (#74). This proposal does not constitute approval. Upgrade, package and HTTP redirect verification remain separate (#116).
