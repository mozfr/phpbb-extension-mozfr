# MozFR Site Integration for phpBB

A small, site-specific phpBB extension for the MozFR board. It adds:

- a mozfr.org-style top navigation menu;
- the Matomo tracking snippet near the bottom of public pages;
- the Matomo privacy-policy blurb only on phpBB's privacy policy page.

All PHP, templates, language files, and assets live in the extension. **No phpBB core or prosilver files are edited.**

## Requirements

- phpBB 3.3.0 or newer (the target board is phpBB 3.3.20);
- PHP 7.4 or newer (the target server uses PHP 8.4);
- the standard phpBB extension autoloader and template event system.

## Installation

1. Copy the contents of this directory into:

   ```text
   ext/mozfr/site/
   ```

   The resulting files should include `ext/mozfr/site/composer.json`, `ext/mozfr/site/event/listener.php`, and `ext/mozfr/site/styles/all/template/event/`.

2. In the ACP, go to **Customise → Manage extensions** and enable **MozFR Site Integration**.
3. Open **Extensions → MozFR Site Integration → Settings**.
4. Configure the menu and Matomo values, then purge the phpBB cache.

## ACP configuration

### Top menu

The menu links use one `Label|URL` pair per line. Only valid HTTP and HTTPS URLs are accepted. The default links are:

```text
Accueil|https://www.mozfr.org
Nouvelles|https://blog.mozfr.org
Forums|https://forums.mozfr.org
Planète|https://planete.mozfr.org
Participer|https://www.mozfr.org/participer/
À propos|https://www.mozfr.org/manifesto/
```

The Forums link is marked as active by the extension.

The header is rendered by the extension's `overall_header_body_before` event, immediately after the opening `<body>` tag and before the forum wrapper, so it appears at the very top of the page. It includes the mozfr logo on the left and the Firefox download button on the right. Its stylesheet is scoped to `.mozfr-top-menu` and does not alter prosilver selectors.

To edit the links, open **Extensions → MozFR Site Integration → Settings → Top menu → Menu links** in the ACP. Enter one `Label|URL` pair per line, save the settings, and purge the phpBB cache.

### Matomo

The ACP provides the Matomo base URL and site ID. The defaults match the current board:

- base URL: `https://piwik.mozfr.org/`;
- site ID: `9`.

The tracking snippet is rendered by `overall_footer_after`, near the bottom of public pages using `overall_footer.html`. The ACP/admin footer is not covered by this public template event.

### Privacy-policy blurb

The blurb is rendered by `overall_footer_page_body_after` only when phpBB's existing privacy-page condition is true:

```twig
S_AGREEMENT and AGREEMENT_TITLE == lang('PRIVACY')
```

The ACP fields for the heading, explanation, opt-out instruction, and fallback text are escaped as text. Use `%SITENAME%` in the blurb text where the board name should appear; the listener replaces it with the configured board name.

The opt-out script URL is derived from the configured Matomo base URL.

## Migrating from Custom Code

1. Back up the board and record the current Custom Code values.
2. Install and enable this extension, then enter the same menu and Matomo values in its ACP settings.
3. Test the menu, a public page footer, the privacy policy page, and the Matomo opt-out control on a staging board.
4. Disable the old Custom Code extension and remove its old Matomo header/footer injections. Otherwise the tracking snippet or privacy blurb can be rendered twice.
5. Purge the phpBB cache and recheck the pages.

Do not copy the extension's event files into `styles/prosilver/` or edit `overall_footer.html`; that would defeat the update-safety requirement.

## Update safety

The extension owns all of its files under `ext/mozfr/site/`. phpBB core updates replace core/prosilver files, not this extension directory. Extension updates should still be reviewed and tested separately, and style-level template event overrides should be checked when changing styles.

## Checks

From this directory:

```bash
find . -name '*.php' -not -path './vendor/*' -print0 | xargs -0 -n1 php -l
php tests/settings_test.php
composer validate --no-check-publish
```

The standalone settings test covers default links, URL validation, menu parsing, Matomo defaults, opt-out URL generation, and the `%SITENAME%` placeholder. A full phpBB installation is not required for that test.

## Scope and testing note

This extension is intentionally site-specific rather than a general arbitrary-code editor. ACP text is escaped, menu URLs are restricted to HTTP(S), and Matomo configuration is JSON-encoded for safe JavaScript output.

The files have been prepared and statically checked in the workspace; they have not been installed on a live phpBB board here. Test on staging before deploying to the production forum.

## License

[GPL v2](license.txt)
