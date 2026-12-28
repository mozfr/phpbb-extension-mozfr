<?php

namespace mozfr\site;

final class settings
{
    /**
     * Default extension configuration.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'mozfr_menu_enabled' => 1,
            'mozfr_menu_links' => implode("\n", [
                'Accueil|https://www.mozfr.org',
                'Nouvelles|https://blog.mozfr.org',
                'Forums|https://forums.mozfr.org',
                'Planète|https://planete.mozfr.org',
                'Participer|https://www.mozfr.org/participer/',
                'À propos|https://www.mozfr.org/manifesto/',
            ]),
            'mozfr_matomo_enabled' => 1,
            'mozfr_matomo_url' => 'https://piwik.mozfr.org/',
            'mozfr_matomo_site_id' => 9,
            'mozfr_privacy_blurb_enabled' => 1,
            'mozfr_blurb_title' => 'Analyse du trafic sur le site (Matomo)',
            'mozfr_blurb_text' => 'Nous utilisons Matomo pour mesurer et analyser la fréquentation de « %SITENAME% » afin de comprendre et d’améliorer le forum. Les données collectées sont stockées sur nos serveurs et les adresses IP sont anonymisées avant d’être enregistrées.',
            'mozfr_optout_text' => 'Vous pouvez refuser le suivi par Matomo en décochant la case suivante :',
            'mozfr_optout_fallback' => 'La case n’a pas pu s’afficher : votre navigateur bloque Matomo (bloqueur de publicité ou protection contre le pistage). Vos visites ne sont donc pas enregistrées.',
        ];
    }

    /**
     * Read a configuration value, falling back to the extension default.
     *
     * @param mixed $config
     * @return mixed
     */
    public static function get($config, string $key)
    {
        if (isset($config[$key])) {
            return $config[$key];
        }

        $defaults = self::defaults();

        return $defaults[$key] ?? null;
    }

    public static function matomoUrl($config): string
    {
        $url = trim((string) self::get($config, 'mozfr_matomo_url'));

        if ($url === '' || !self::isWebUrl($url)) {
            $defaults = self::defaults();
            $url = $defaults['mozfr_matomo_url'];
        }

        return rtrim($url, '/') . '/';
    }

    public static function matomoSiteId($config): int
    {
        $site_id = (int) self::get($config, 'mozfr_matomo_site_id');

        if ($site_id < 1) {
            $defaults = self::defaults();
            $site_id = (int) $defaults['mozfr_matomo_site_id'];
        }

        return $site_id;
    }

    /**
     * @return array{trackerUrl: string, siteId: int}
     */
    public static function matomoConfig($config): array
    {
        return [
            'trackerUrl' => self::matomoUrl($config),
            'siteId' => self::matomoSiteId($config),
        ];
    }

    public static function optOutUrl($config): string
    {
        return self::matomoUrl($config) . 'index.php?' . http_build_query([
            'module' => 'CoreAdminHome',
            'action' => 'optOutJS',
            'div' => 'matomo-opt-out',
            'showIntro' => '0',
            'language' => 'fr',
        ], '', '&');
    }

    /**
     * Parse Label|URL lines from the ACP menu-links setting.
     *
     * @param mixed $config
     * @return array<int, array{label: string, url: string, active: bool}>
     */
    public static function menuItems($config): array
    {
        $items = [];
        $lines = preg_split('/\R/', (string) self::get($config, 'mozfr_menu_links')) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $parts = explode('|', $line, 2);

            if (count($parts) !== 2) {
                continue;
            }

            $label = trim($parts[0]);
            $url = trim($parts[1]);

            if ($label === '' || !self::isWebUrl($url)) {
                continue;
            }

            $items[] = [
                'label' => $label,
                'url' => $url,
                'active' => parse_url($url, PHP_URL_HOST) === 'forums.mozfr.org',
            ];
        }

        return $items;
    }

    /**
     * Validate ACP menu input. Empty input is allowed and hides the menu items.
     */
    public static function validMenuLinks(string $value): bool
    {
        $lines = preg_split('/\R/', $value) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $parts = explode('|', $line, 2);

            if (count($parts) !== 2 || trim($parts[0]) === '' || !self::isWebUrl(trim($parts[1]))) {
                return false;
            }
        }

        return true;
    }

    public static function isWebUrl(string $url): bool
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        return is_string($scheme) && in_array(strtolower($scheme), ['http', 'https'], true);
    }

    /**
     * @param mixed $config
     * @param mixed $text
     */
    public static function replaceSiteName($config, $text): string
    {
        $site_name = (string) self::get($config, 'sitename');

        return str_replace('%SITENAME%', $site_name, (string) $text);
    }
}
