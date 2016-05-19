<?php

namespace Terah\View;

use function Terah\Assert\Assert;

class Json extends View
{
    /**
     * @return string
     */
    public function toString()
    {
        $data = $this->settings['data'];
        if ( is_string($data) )
        {
            return $data;
        }
        if ( empty($data) )
        {
            return '';
        }
        return json_encode($data, JSON_PRETTY_PRINT);
    }
}