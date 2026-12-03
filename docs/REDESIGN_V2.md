# Site redesign 2.0.0

This branch is a rebuild from the original `main` branch, not an incremental update of the rejected `feature/visual-editor-redesign` branch.

## Release identity
- Version: `2.0.0`
- Git branch: `feature/site-redesign-v2.0.0`
- Planned archive name: `site-hotel-v2.0.0.zip`

## UI and editing principles
- Preserve the original TOPTIME visual identity and the existing homepage booking widget.
- Keep one consistent admin sidebar on every admin screen.
- Put admin language selection and favicon upload in Settings.
- Manage page publication and homepage selection in Pages.
- Edit page content on the public page itself: the logged-in administrator enables edit mode, then clicks text or images. The editor must not replace the site's page layout with a separate generic builder.
- Do not overwrite production configuration, uploaded media, database content, room data, or booking integrations during deployment.

## Current implementation scope
- A shared sidebar is used by existing admin screens.
- Admin language selection and favicon upload are placed in Settings.
- Built-in pages can be unpublished; custom pages can be created, published, unpublished, deleted, and selected as homepage.
- The homepage setting is honored by the public entry point.
- The live-site edit overlay supports editing existing plain-text elements and images, adding text/image blocks, and adjusting section background, alignment, content width and vertical spacing, plus moving sections up or down with the order saved per page.
- The homepage booking widget markup and original style rules are taken from `main` and have not been redesigned in this branch.
- Breadcrumb links use the site's muted alpine palette rather than Bootstrap's default blue underlined links.

## Validation required before deployment
This is not yet a production-ready release. Validate PHP syntax, database behavior against a copy of the real Beget schema, public routes, all admin actions, inline editor uploads, mobile layouts, booking widget behavior, and preservation of existing production configuration and data. Do not run installers on production.
