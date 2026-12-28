<?php

namespace mozfr\site;

class ext extends \phpbb\extension\base
{
    /**
     * Check the minimum phpBB and PHP versions.
     *
     * @return bool
     */
    public function is_enableable()
    {
        $config = $this->container->get('config');

        return phpbb_version_compare($config['version'], '3.3.0', '>=')
            && phpbb_version_compare(PHP_VERSION, '7.4.0', '>=');
    }
}
