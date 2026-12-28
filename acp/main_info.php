<?php

namespace mozfr\site\acp;

class main_info
{
    public function module()
    {
        return [
            'filename' => '\mozfr\site\acp\main_module',
            'title' => 'ACP_MOZFR_SITE_TITLE',
            'modes' => [
                'settings' => [
                    'title' => 'ACP_MOZFR_SITE_SETTINGS',
                    'auth' => 'ext_mozfr/site && acl_a_board',
                    'cat' => ['ACP_MOZFR_SITE_TITLE'],
                ],
            ],
        ];
    }
}
