<?php

if (!defined('IN_PHPBB')) {
    exit;
}

if (empty($lang) || !is_array($lang)) {
    $lang = [];
}

$lang = array_merge($lang, [
    'ACP_MOZFR_SITE_TITLE' => 'MozFR Site Integration',
    'ACP_MOZFR_SITE_SETTINGS' => 'Settings',
    'ACP_MOZFR_SITE_EXPLAIN' => 'Configure the MozFR menu and Matomo without changing phpBB core files.',
    'ACP_MOZFR_SITE_MENU' => 'Top menu',
    'ACP_MOZFR_SITE_MENU_ENABLED' => 'Enable the top menu',
    'ACP_MOZFR_SITE_MENU_LINKS' => 'Menu links',
    'ACP_MOZFR_SITE_MENU_LINKS_EXPLAIN' => 'One link per line, in the format Label|URL. Only HTTP and HTTPS URLs are accepted.',
    'ACP_MOZFR_SITE_MATOMO' => 'Matomo',
    'ACP_MOZFR_SITE_MATOMO_ENABLED' => 'Enable Matomo tracking',
    'ACP_MOZFR_SITE_MATOMO_URL' => 'Matomo base URL',
    'ACP_MOZFR_SITE_MATOMO_URL_EXPLAIN' => 'Enter a valid HTTP or HTTPS URL. A trailing slash is added automatically.',
    'ACP_MOZFR_SITE_MATOMO_SITE_ID' => 'Matomo site ID',
    'ACP_MOZFR_SITE_PRIVACY' => 'Privacy policy blurb',
    'ACP_MOZFR_SITE_PRIVACY_ENABLED' => 'Show the Matomo blurb on the privacy policy page',
    'ACP_MOZFR_SITE_BLURB_TITLE' => 'Blurb heading',
    'ACP_MOZFR_SITE_BLURB_TEXT' => 'Blurb text',
    'ACP_MOZFR_SITE_BLURB_TEXT_EXPLAIN' => 'Use %SITENAME% where the board name should appear.',
    'ACP_MOZFR_SITE_OPTOUT_TEXT' => 'Opt-out instruction',
    'ACP_MOZFR_SITE_OPTOUT_FALLBACK' => 'Opt-out fallback text',
    'ACP_MOZFR_SITE_SAVED' => 'MozFR site settings saved.',
    'ACP_MOZFR_SITE_INVALID_MENU' => 'Each menu line must use Label|URL and contain a valid HTTP or HTTPS URL.',
    'ACP_MOZFR_SITE_INVALID_MATOMO_URL' => 'Enter a valid HTTP or HTTPS Matomo base URL.',
    'ACP_MOZFR_SITE_INVALID_SITE_ID' => 'The Matomo site ID must be a positive integer.',
]);
