# CleanLinks Release Guide

CleanLinks is a WordPress.org plugin published under the `cleanlinks` slug. Keep release work conservative and source-of-truth driven.

## Current Release Model

- The current default branch is `main`.
- Check the [WordPress.org listing](https://wordpress.org/plugins/cleanlinks/) against the release tag and completed deployment before reporting availability.
- Prerelease GitHub releases build a ZIP artifact but do not publish to WordPress.org.
- Stable GitHub releases trigger `.github/workflows/deploy.yml`, which uses `10up/action-wordpress-plugin-deploy` with `SLUG=cleanlinks`.

Always verify the latest GitHub releases, tags, open PRs, milestones, and workflow status before release work.

## Version Prep Checklist

Before preparing a release PR or release tag, verify and update as needed:

- `cleanlinks.php` plugin header version.
- `readme.txt` stable tag and changelog.
- `README.md` public metadata when it mirrors WordPress.org content.
- `package.json` and `composer.json` versions when package metadata is part of the release.
- `.wordpress-org/blueprints/blueprint.json` if the release changes Playground behavior.
- `.wordpress-org/` icon and banner PNGs only through the CleanLinks PO/release path when owner-supplied WordPress.org artwork changes.
- Generated assets and translation files when source changes require them.

## Validation Checklist

Use the smallest reliable validation for the changed boundary, then broaden for release candidates:

- `git diff --check`
- `php -l` for touched PHP files
- `composer lint`
- `composer check-cs`
- `composer test`
- `npm run build` when assets or release packaging are affected
- `npm run lint:pkg-json`
- `npm run package:release -- /tmp/cleanlinks-release.zip` when validating a release ZIP locally
- `npm run validate:package -- /tmp/cleanlinks-release.zip` when revalidating an existing ZIP
- `composer lint-blueprint` when Playground metadata changes

If a validation command fails because of pre-existing unrelated debt, document the exact failure and keep the PR scoped.

## Uninstall And Recovery

Deleting CleanLinks through WordPress removes its current-site links, groups and settings. Back up the database first if that data may be needed. If cleanup stops, resolve the reported problem and retry deletion. If cleanup cannot be verified or is interrupted, restore a database backup before retrying; reinstalling the plugin or reverting its code does not restore deleted data.

## Local Release Package

Use `npm run package:release -- /tmp/cleanlinks-release.zip` as the authoritative local package command. The `npm run plugin-zip` command is an alias for the same builder. It mirrors the prerelease workflow by building npm assets, copying the release payload through `.distignore`, installing production-only Composer dependencies into the clean staging directory, and writing a validated ZIP. The builder never copies the developer's existing `vendor/` directory.

Keep the root `vendor/` directory available to `.distignore`: the stable deploy workflow installs production Composer dependencies in the checkout before `10up/action-wordpress-plugin-deploy` filters that checkout. The local builder uses its own `rsync` exclusion for `vendor/`, then reconstructs a clean production-only `vendor/` inside staging. Package generation fails early if `.distignore` would remove all Composer runtime files from the stable deploy path.

The generated ZIP must include runtime plugin files such as `cleanlinks.php`, `config/`, `src/`, `vendor/autoload.php`, `dist/`, `languages/`, `uninstall.php`, `readme.txt`, and the `.wordpress-org/` release assets. It must exclude development-only files such as `.git/`, `.github/`, `node_modules/`, `tests/`, source assets, Composer development packages, package manifests, CI/config files, source ZIPs, and nested release output. Package generation runs `scripts/validate-release-package.php` against the exact ZIP and fails when required files are missing or forbidden content is present.

The repository package-json lint configuration extends the WordPress preset but requires `GPL-3.0-or-later` for this plugin. This resolves the preset's GPL-2.0-only valid-value rule without changing or weakening the GPLv3-or-later terms in plugin metadata.

## Installed link checks

1. Record the validated ZIP's SHA-256. On a disposable site, activate it and compare the active plugin files with the archive. Check the actual plugin directory because the local builder zips the staging directory's contents.
2. Paste a synthetic destination accepted by WordPress, publish the link, reopen it and copy the branded URL. Include repeated parameters and encoded values such as `?item=one&item=two&value=%2F%2B`. Compare the stored destination and the first signed-out GET response with the original input. Expect a 301 and the exact `Location` with default filters. Do not follow the redirect.
3. Check a separate published link with no destination for a 302 to `home_url()`. Verify a draft does not redirect to its destination or increment its count.
4. On a second site, record a synthetic link's slug, destination, group, nofollow setting and count on the previous stable version. Replace the plugin through WordPress without deleting it. Confirm there is one active copy, compare the saved values before visiting the link, then repeat the redirect check on its original branded URL.

## GitHub Release Behavior

- Draft or prerelease GitHub releases must not be treated as production.
- A prerelease runs `.github/workflows/prerelease.yml` and uploads `cleanlinks.zip` only.
- A stable GitHub release runs `.github/workflows/deploy.yml`, deploys to WordPress.org SVN, and uploads `cleanlinks.zip`.
- Do not create tags, prereleases, stable releases, or WordPress.org deploys without explicit current owner approval.

## Milestones

- Milestones should represent active release trains and have due dates.
- Treat the `1.0.0` milestone as historical launch planning. Verify its current status and outstanding issues before proposing changes.
- Do not assign new work to `1.0.0` unless the owner explicitly reopens that release train.
- Before closing, renaming, or superseding the old milestone, confirm the intended next release line and due date policy with the owner.

## Stale PR Handling

Older draft PRs should be reviewed against current `main`, current issues, and current product direction before use.

- Do not merge stale drafts as-is.
- If still relevant, convert the scope into a current issue-backed branch/PR with fresh validation.
- If obsolete, ask for owner approval before closing the PR.
