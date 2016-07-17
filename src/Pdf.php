<?php

namespace Terah\View;

use Terah\Wkhtml\Wkhtml;

class Pdf extends ViewRenderer
{
    /** @var Wkhtml */
    protected $wkhtml = null;
    /**
     * Pdf constructor.
     *
     * @param Wkhtml $wkhtml
     */
    public function __construct(Wkhtml $wkhtml)
    {
        $this->wkhtml = $wkhtml;
    }

    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString($data=null, $viewParams=[])
    {
        if ( empty($data) || preg_match('/^%PDF/', $data) )
        {
            return $data;
        }
        if ( array_key_exists('orientation', $viewParams) )
        {
            // With landscape orientation;
            $this->wkhtml->orientation($viewParams['orientation']);
        }
        if ( array_key_exists('tempPath', $viewParams) )
        {
            // Set the path to where wkhtml saves the file
            $this->wkhtml->tempPath($viewParams['tempPath']);
        }
        if ( array_key_exists('tempFile', $viewParams) )
        {
            // Set the filename to where wkhtml saves the file
            $this->wkhtml->tempFile($viewParams['tempFile']);
        }
        if ( array_key_exists('xvfbBinary', $viewParams) )
        {
            // Set the path to xvfb-run
            $this->wkhtml->xvfbBinary($viewParams['xvfbBinary']);
        }
        if ( array_key_exists('xvfbArgs', $viewParams) )
        {
            // Set the args for xvfb-run
            $this->wkhtml->xvfbArgs($viewParams['xvfbArgs']);
        }

        return $this->wkhtml->fromString($data)->toString();
    }
}