<?php

namespace mozfr\site\acp;

use mozfr\site\settings;

class main_module
{
    public $u_action;
    public $tpl_name;
    public $page_title;

    public function main($id, $mode)
    {
        global $phpbb_container;

        $config = $phpbb_container->get('config');
        $template = $phpbb_container->get('template');
        $request = $phpbb_container->get('request');
        $language = $phpbb_container->get('language');

        $language->add_lang(['common', 'info_acp_mozfr_site'], 'mozfr/site');

        $this->tpl_name = 'acp_mozfr_site';
        $this->page_title = $language->lang('ACP_MOZFR_SITE_TITLE');

        add_form_key('mozfr_site');

        if ($request->is_set_post('submit')) {
            if (!check_form_key('mozfr_site')) {
                trigger_error($language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
            }

            $menu_links = trim($request->variable('menu_links', '', true));

            if (!settings::validMenuLinks($menu_links)) {
                trigger_error($language->lang('ACP_MOZFR_SITE_INVALID_MENU') . adm_back_link($this->u_action), E_USER_WARNING);
            }

            $matomo_url = trim($request->variable('matomo_url', '', true));

            if (!settings::isWebUrl($matomo_url)) {
                trigger_error($language->lang('ACP_MOZFR_SITE_INVALID_MATOMO_URL') . adm_back_link($this->u_action), E_USER_WARNING);
            }

            $matomo_url = rtrim($matomo_url, '/') . '/';
            $matomo_site_id = $request->variable('matomo_site_id', 0);

            if ($matomo_site_id < 1) {
                trigger_error($language->lang('ACP_MOZFR_SITE_INVALID_SITE_ID') . adm_back_link($this->u_action), E_USER_WARNING);
            }

            $config->set('mozfr_menu_enabled', $request->variable('menu_enabled', 0) ? 1 : 0);
            $config->set('mozfr_menu_links', $menu_links);
            $config->set('mozfr_matomo_enabled', $request->variable('matomo_enabled', 0) ? 1 : 0);
            $config->set('mozfr_matomo_url', $matomo_url);
            $config->set('mozfr_matomo_site_id', $matomo_site_id);
            $config->set('mozfr_privacy_blurb_enabled', $request->variable('privacy_blurb_enabled', 0) ? 1 : 0);
            $config->set('mozfr_blurb_title', trim($request->variable('blurb_title', '', true)));
            $config->set('mozfr_blurb_text', $request->variable('blurb_text', '', true));
            $config->set('mozfr_optout_text', $request->variable('optout_text', '', true));
            $config->set('mozfr_optout_fallback', $request->variable('optout_fallback', '', true));

            trigger_error($language->lang('ACP_MOZFR_SITE_SAVED') . adm_back_link($this->u_action));
        }

        $template->assign_vars([
            'U_ACTION' => $this->u_action,
            'MENU_ENABLED' => (bool) settings::get($config, 'mozfr_menu_enabled'),
            'MENU_LINKS' => settings::get($config, 'mozfr_menu_links'),
            'MATOMO_ENABLED' => (bool) settings::get($config, 'mozfr_matomo_enabled'),
            'MATOMO_URL' => settings::matomoUrl($config),
            'MATOMO_SITE_ID' => settings::matomoSiteId($config),
            'PRIVACY_BLURB_ENABLED' => (bool) settings::get($config, 'mozfr_privacy_blurb_enabled'),
            'BLURB_TITLE' => settings::get($config, 'mozfr_blurb_title'),
            'BLURB_TEXT' => settings::get($config, 'mozfr_blurb_text'),
            'OPTOUT_TEXT' => settings::get($config, 'mozfr_optout_text'),
            'OPTOUT_FALLBACK' => settings::get($config, 'mozfr_optout_fallback'),
        ]);
    }
}
