# Greenpeace Planet 4 Child Theme for GP Switzerland

Child theme for the Planet 4 Wordpress project.
The related master theme’s code lives at: 

[https://github.com/greenpeace/planet4-master-theme](https://github.com/greenpeace/planet4-master-theme).

Please check the master theme code for more information. 

## Custom Post Types

The theme registers four post types in [includes/custom-post-types.php](includes/custom-post-types.php). Their additional fields use Advanced Custom Fields (ACF).

* **Event** (`gpch_event`): Events have dates, a start time and a place. An optional redirect URL sends visitors to another page instead of the event detail page.
* **Magazine Article** (`gpch_magazinearticle`): Articles can be assigned to one issue and a Magazine Section. A title image is required for publication.
* **Magazine Issue** (`gpch_magazine_issue`): An issue has a number, title image and optional PDF. In its Magazine Layout block, add and reorder Magazine Tile blocks, selecting an assigned article or a published Call to Action and a tile size for each. Publishing an issue also publishes its linked draft, pending and scheduled articles after validation; private articles remain private.
* **Call to Action** (`gpch_cta`): Reusable content with an internal or external destination, action text, excerpt and featured image. Calls to Action have no public detail page and must be published separately from issues.

## User roles

Role changes run once per site and version on the next admin request. WordPress does not remove their assignments from user metadata; check and reassign affected users before deploying if either role is still in use.

For subsequent changes, update the role configuration in [includes/user-roles.php](includes/user-roles.php) and increment `$current_version`. Explicitly remove capabilities or roles when revoking them; deleting them from the configuration does not remove them from the database. 

## Development

### Coding standards

Using mostly WordPress coding standards, with a few exceptions. 

Make sure to use the configured code linters for PHP, JS, CSS and Markdown. See [package.json](package.json) for the commands.

### Stylesheets

The theme and editor stylesheets are generated using SCSS:

``` bash
sass src/scss/style.scss style.css --style=compressed
sass src/scss/editor-style.scss admin/css/editor-style.css --style=compressed
```

Custom block styles live alongside their blocks in `src/blocks/` and are built
with their scripts and block metadata using `npm run build`.
The Events block is native to the theme. Its event post type retains its
existing ACF fields; the block's own settings no longer use ACF. Migrate saved
ACF Events blocks using the instance repository's post-deploy task when the
theme and blocks plugin are deployed together.
The empty-state setting is a single paragraph of plain text.
Run `php tests/EventsBlockTest.php` and `node tests/EventsEditorTest.js`
for focused Events block regression checks.
The Action Divider block is native to the theme and does not require the GPCH
blocks plugin or ACF. Existing ACF Action Divider content must be migrated
using the instance repository's post-deploy task during the coordinated release.
In the editor, selecting the block reveals both editable question outcomes;
otherwise its preview shows the initial state. The CTA is editable directly in
the preview; link, icon and feedback settings are in the block sidebar.
Choose an icon visually in the sidebar; the searchable picker includes the
original block's Dashicons and retains existing icon values.
The icon picker can be searched and navigated with the keyboard; the selected
icon also appears in the CTA preview.
The block loads WordPress's button styles for its own button markup, including
on pages without a separate Buttons block.
Question responses fade in while the question's space remains reserved;
reduced-motion preferences disable the fade. Taller responses can still expand
the block to fit their content.
Its focused regression checks are `php tests/ActionDividerRenderTest.php`,
`node tests/ActionDividerViewTest.js`, `node tests/ActionDividerEditorTest.js`,
and `node tests/ActionDividerIconPickerTest.js`.
For sidebar layout checks, run `WORDPRESS_CORE_DIR=/path/to/wordpress node tests/ActionDividerLinkLayoutTest.js`
with a Playwright Chromium browser installed (or set `BROWSER_EXECUTABLE`).
Use the same environment to run `node tests/ActionDividerButtonLayoutTest.js`
for the button layout checks.
Run `node tests/ActionDividerTransitionTest.js` for the frontend transition checks.
Theme blocks use the shared GPCH inserter category, registered in
`includes/gutenberg-blocks.php` when the blocks plugin has not already registered it.
Their categories are defined in each block's `block.json`.
Run `php tests/BlockCategoriesTest.php` after a build to check category registration
and generated block metadata.

The P2P Share block's SMS, email and Bitly integrations use the existing child
theme options. The instance repository contains the post-deploy content migration;
content using the old plugin block name must be migrated before using this theme.
The original P2P translation domain and catalogs are retained for compatibility.
Its attribute schema is defined in `src/blocks/p2p-share/block.json`; translated
defaults are supplied to both PHP and the editor during registration. Rendering,
REST endpoints and share-link generation are kept in separate PHP classes. The
frontend continues to operate on the first P2P block in a post, matching the REST
endpoints' existing first-block lookup.
The PHP regression checks can be run with a local WordPress core checkout:

```bash
WORDPRESS_CORE_DIR=/path/to/wordpress php tests/P2PShareTest.php
for case in missing null empty empty-url valid; do php tests/P2PShareEmailTest.php "$case"; done
```

### Translations

1. Export a pot file using wp-cli (Don't use WPML for the .pot file, it will not contain the references where the strings are used). When used inside the dev environment: `npx wp-env run cli wp i18n make-pot wp-content/themes/planet4-child-theme-switzerland/ wp-content/themes/planet4-child-theme-switzerland/languages/planet4-child-theme-switzerland.pot`

If your most up to date translation is in WPML:

1. Scan the theme using for new translation strings using WPML. Make sure the scanning of Javascript is enabled if you need to find strings in JS.
2. Update the translations in WPML string translation
3. Export .po files for each language from WPML and save them to the theme's /languages folder:
3.1 Go to WPML String Translation
3.2 Filter by the translation domain you want to export
3.3 Select all strings
3.4 Export a .po file without translations and a separate one for each language. The export functionality is below the strings table.
4. Update the po files to also contain the references to where the strings are used using POEdit:
4.1 Open each .po file in POEdit
4.2 Go to Translation -> Update from .pot file and select the .pot file exported in 1.
4.3 Save

If your most up to date translations are in .po files, use the same process, but don't overwrite the .po files from WPML

5. Generate the JSON files needed to translate strings in JS files: `npx wp-env run cli wp i18n make-json wp-content/themes/planet4-child-theme-switzerland/languages/`
6. Rename the generated JSON files. The hashes are not needed, but make sure the language code is exactly the same as the language. So for us `de_CH`, `fr_FR` and `it_CH`. `de` for example doesn't work as a fallback. A valid name is for example: `planet4-child-theme-switzerland-de_CH-planet4-child-theme-switzerland-food-quiz-view-script`



## PHPStorm settings

### File watchers for SCSS

File > Settings > Tools > File Watchers

#### Main style.css

**File Type:** SCSS Style Sheet

**Scope:** Create a scope that:

* Includes `src/scss`
* Excludes  `/src/scss/editor-style.scss`

**Program:** sass

**Arguments:**

`--no-cache --update $FileName$:$ProjectFileDir$/$FileNameWithoutExtension$.css --style compressed`

**Output paths to refresh:**

`$ProjectFileDir$/$FileNameWithoutExtension$.css`

#### editor-style.css

**File Type:** SCSS Style Sheet

**Scope:** Create a scope that:

* Includes `src/scss`
* Excludes  `/src/scss/style.scss`

**Program:** sass

**Arguments:**
`--no-cache --update $FileName$:$ProjectFileDir$/admin/css/$FileNameWithoutExtension$.css --style compressed`

**Output paths to refresh:**
`$ProjectFileDir$/admin/css/$FileNameWithoutExtension$.css`
