<?php

namespace mozfr\site\event;

use mozfr\site\settings;
use phpbb\config\config;
use phpbb\language\language;
use phpbb\template\template;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
    /** @var config */
    protected $config;

    /** @var template */
    protected $template;

    /** @var language */
    protected $language;

    public function __construct(config $config, template $template, language $language)
    {
        $this->config = $config;
        $this->template = $template;
        $this->language = $language;
    }

    public static function getSubscribedEvents()
    {
        return [
            'core.user_setup_after' => 'load_language',
            'core.page_header_after' => 'assign_template_vars',
        ];
    }

    public function load_language()
    {
        $this->language->add_lang('common', 'mozfr/site');
    }

    public function assign_template_vars()
    {
        $json_flags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
            | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        $matomo_config = json_encode(settings::matomoConfig($this->config), $json_flags);

        if ($matomo_config === false) {
            // Invalid UTF-8 in a custom value must not remove the tracker settings.
            $matomo_config = json_encode(settings::matomoConfig([]), $json_flags);
        }

        $this->template->assign_vars([
            'MOZFR_MENU_ENABLED' => (bool) settings::get($this->config, 'mozfr_menu_enabled'),
            'MOZFR_MATOMO_ENABLED' => (bool) settings::get($this->config, 'mozfr_matomo_enabled'),
            'MOZFR_MATOMO_CONFIG_JSON' => $matomo_config,
            'MOZFR_MATOMO_OPT_OUT_URL' => settings::optOutUrl($this->config),
            'MOZFR_PRIVACY_BLURB_ENABLED' => (bool) settings::get($this->config, 'mozfr_privacy_blurb_enabled'),
            'MOZFR_BLURB_TITLE' => settings::replaceSiteName(
                $this->config,
                settings::get($this->config, 'mozfr_blurb_title')
            ),
            'MOZFR_BLURB_TEXT' => settings::replaceSiteName(
                $this->config,
                settings::get($this->config, 'mozfr_blurb_text')
            ),
            'MOZFR_OPTOUT_TEXT' => settings::replaceSiteName(
                $this->config,
                settings::get($this->config, 'mozfr_optout_text')
            ),
            'MOZFR_OPTOUT_FALLBACK' => settings::replaceSiteName(
                $this->config,
                settings::get($this->config, 'mozfr_optout_fallback')
            ),
        ]);

        if (settings::get($this->config, 'mozfr_menu_enabled')) {
            foreach (settings::menuItems($this->config) as $item) {
                $this->template->assign_block_vars('mozfr_menu_items', [
                    'LABEL' => $item['label'],
                    'URL' => $item['url'],
                    'ACTIVE' => $item['active'],
                ]);
            }
        }
    }
}
