<?php

namespace Terah\View;

use function Terah\Assert\Assert;

class Image extends View
{
    /**
     * @return string
     */
    public function toString()
    {
        Assert($this->settings['data'])->string('The data passed to ' . __METHOD__ . ' must be a string');
        return $this->settings['data'];
    }
}