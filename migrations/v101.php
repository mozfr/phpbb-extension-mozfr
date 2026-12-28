<?php

namespace mozfr\site\migrations;

class v101 extends \phpbb\db\migration\migration
{
    public static function depends_on()
    {
        return ['\mozfr\site\migrations\v100'];
    }

    public function update_data()
    {
        return [
            ['module.add', [
                'acp',
                'ACP_CAT_DOT_MODS',
                'ACP_MOZFR_SITE_TITLE',
            ]],
            ['module.add', [
                'acp',
                'ACP_MOZFR_SITE_TITLE',
                [
                    'module_basename' => '\mozfr\site\acp\main_module',
                    'modes' => ['settings'],
                ],
            ]],
        ];
    }
}
