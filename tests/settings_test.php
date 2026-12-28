<?php

require_once __DIR__ . '/../settings.php';

use mozfr\site\settings;

function check_setting($condition, $message)
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$config = settings::defaults();
$default_items = settings::menuItems($config);

check_setting(count($default_items) === 6, 'The default menu must contain six links.');
check_setting($default_items[0]['label'] === 'Accueil', 'Accueil must be the first default link.');
check_setting($default_items[2]['active'] === true, 'Forums must be the active default link.');
check_setting($default_items[1]['active'] === false, 'Other default links must not be active.');
check_setting(settings::matomoUrl($config) === 'https://piwik.mozfr.org/', 'The default Matomo URL is incorrect.');
check_setting(settings::matomoSiteId($config) === 9, 'The default Matomo site ID is incorrect.');
check_setting(settings::validMenuLinks(''), 'Empty menu input should be allowed.');
check_setting(settings::validMenuLinks("Nouvelles|https://blog.mozfr.org"), 'A valid menu line was rejected.');
check_setting(!settings::validMenuLinks('Not a link'), 'A line without a separator was accepted.');
check_setting(!settings::validMenuLinks('Bad|javascript:alert(1)'), 'A non-HTTP URL was accepted.');

$custom = $config;
$custom['mozfr_menu_links'] = "Home|https://example.com\nInvalid line\nBad|javascript:alert(1)";
check_setting(count(settings::menuItems($custom)) === 1, 'Invalid menu lines should be skipped.');

check_setting(
    settings::matomoUrl(['mozfr_matomo_url' => 'https://example.com/matomo']) === 'https://example.com/matomo/',
    'The Matomo URL should be normalized with a trailing slash.'
);
check_setting(settings::matomoSiteId(['mozfr_matomo_site_id' => 0]) === 9, 'An invalid site ID should use the default.');
check_setting(
    settings::matomoUrl(['mozfr_matomo_url' => 'javascript:alert(1)']) === 'https://piwik.mozfr.org/',
    'An invalid stored Matomo URL should use the default.'
);
check_setting(
    strpos(settings::optOutUrl($config), 'action=optOutJS') !== false,
    'The opt-out URL should use the Matomo opt-out action.'
);

$privacy = [
    'sitename' => 'Geckozone',
    'mozfr_blurb_text' => 'Bonjour %SITENAME%',
];
check_setting(
    settings::replaceSiteName($privacy, settings::get($privacy, 'mozfr_blurb_text')) === 'Bonjour Geckozone',
    'The site-name placeholder was not replaced.'
);

echo "Settings tests passed\n";
