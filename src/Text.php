<?php

namespace Terah\View;

class Text extends View
{
    /**
     * @return string
     */
    public function toString()
    {
        $data = $this->settings['data'];

        // Just output scalars
        if ( is_scalar($data) )
        {
            return (string)$data;
        }
        // Empty or associative arrays are outputted as json
        if ( is_array($data) )
        {
            reset($data);
            if ( empty($data) || is_string(key($data)) || ( isset($data[0]) && ! is_string($data[0]) ) )
            {
                return json_encode($data, JSON_PRETTY_PRINT);
            }
            return implode("\n", $data) . "\n";
        }
        return json_encode($data, JSON_PRETTY_PRINT);
    }
}