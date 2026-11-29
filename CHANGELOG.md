# Changelog

## [Unreleased] — from 015404d to c5e3b88 (2026-11-29)

### Added
- Composer autoloading (PSR-4) under the `Sunnysideup\Columns\` namespace, with the code now living in `src/`.
- A legacy class-name remapping config (`database.legacy.yml`) and `.upgrade.yml` mappings, so existing database records that reference the old class names are pointed at the new namespaced classes.

### Changed
- The module is upgraded from Silverstripe 3 to Silverstripe 6. It now requires `silverstripe/recipe-cms` `^6.0` instead of `silverstripe/cms` and `silverstripe/framework` `~3.6`.
- The page and controller extensions are namespaced (`Sunnysideup\Columns\Model\SilverstripeColumnsPageExtension` and `Sunnysideup\Columns\Control\SilverstripeColumnsPageControllerExtension`). The page extension now extends `Extension` rather than `DataExtension`. Page controllers are registered through `PageController` instead of `Page_Controller`.
- The composer package type is now `silverstripe-vendormodule`, and the `installer-name` setting is removed.
- The sidebar include in the content section template now uses the namespaced include path.
- Code is updated to the current coding style, using `getOwner()` and short array syntax.
- Docs and the example config refer to `app/_config` instead of `mysite/_config`. The test now runs `dev/build` through `vendor/bin/sake`.

### Removed
- Support for Silverstripe 3.
- A dead, unreachable block after the `return` in `NumberOfColumns`.

### Fixed
- Config-key lookups for `field_labels_right` now use the class reference rather than a bare string.

### Dependencies
- Removed: `silverstripe/cms` (~3.6) and `silverstripe/framework` (~3.6) as direct requirements.
- Added: `silverstripe/recipe-cms` `^6.0`. **MAJOR jump: Silverstripe 3 → 6.**

### ⚠️ Review carefully
- **Major framework upgrade (SS3 → SS6).** Expect breaking behaviour across the site.
- **Class renames and namespacing.** Any project code or config that references `SilverstripeColumnsPageExtension` or `SilverstripeColumnsPageControllerExtension` by the old names will break.
- **Database changes.** `dev/build` is needed. The `Image` relations (`SummaryImage` and `SidebarImage`) are still declared as plain `'Image'` strings, which may not resolve under SS6. The class-name remapping must be applied correctly.
- **Config files look broken.** `_config/config.yml` ends with a stray `---` and `{  }`. `database.legacy.yml` contains a raw `/** ... */` block comment, which is invalid YAML. Both could fail on config load.
- **Config templates and renamed lookups.** `RootURLController` is still referenced by its un-namespaced string. The `Sunnysideup\Columns\IncludesSidebar` template include path may not match the actual template location.
- **Leftover files.** `upgrade_notes` and `README.old.md` are included in the repository.
- **Existing bug carried over.** `IsNotHome()` has an assignment (`$link = '/'`) where a comparison was probably intended, so it always returns true.


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
