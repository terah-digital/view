<?php

namespace Terah\View;

use function Terah\Assert\Assert;
use Terah\Wkhtml\Wkhtml;

class Pdf extends Html
{
    public function toString()
    {
        $data           = null;
        $orientation    = '';
        $wkhtmlArgs     = '';
        $pdf_settings   = '';
        extract($this->settings);

        Assert($data)->string('The data passed to ' . __METHOD__ . ' must be a string');
        if ( is_string($data) && preg_match('/^%PDF/', $data) )
        {
            return $data;
        }

        return (new Wkhtml($pdf_settings))
            ->setLogger($this->logger)
            ->orientation($orientation)
            ->wkhtmlArgs($wkhtmlArgs)
            ->fromString($data)
            ->toString();
    }
}