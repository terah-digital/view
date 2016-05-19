<?php

namespace Terah\View;

class Js extends View
{
    /**
     * @return string
     */
    public function toString()
    {
        $data           = null;
        $format         = '';
        $layout         = '';
        $template       = null;
        $attachment     = '';
        $fileName       = '';
        $emailTo        = '';
        $orientation    = '';
        $wkhtmlArgs     = '';
        $pdf_settings   = '';
        extract($this->settings);

        if ( is_string($data) )
        {
            return $data;
        }
        if ( empty($data) )
        {
            return '';
        }
        return json_encode($this->_output_data, JSON_PRETTY_PRINT);
    }
}