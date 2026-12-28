<?php

namespace mozfr\site\migrations;

use mozfr\site\settings;

require_once __DIR__ . '/../settings.php';

class v100 extends \phpbb\db\migration\migration
{
    public static function depends_on()
    {
        return ['\phpbb\db\migration\data\v330\v330'];
    }

    public function update_data()
    {
        $data = [];

        foreach (settings::defaults() as $key => $value) {
            $data[] = ['config.add', [$key, $value]];
        }

        return $data;
    }

    public function revert_data()
    {
        $data = [];

        foreach (array_keys(settings::defaults()) as $key) {
            $data[] = ['config.remove', [$key]];
        }

        return $data;
    }
}
