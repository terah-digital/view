<?php declare(strict_types=1);

namespace Terah\View;

use Terah\Wkhtml\Wkhtml;

class Pdf extends ViewRenderer
{
    /** @var Wkhtml */
    protected $wkhtml = null;

    /** @var ViewRendererInterface */
    protected $preRenderer = null;

    /**
     * Pdf constructor.
     *
     * @param Wkhtml                     $wkhtml
     * @param ViewRendererInterface|null $preRenderer
     */
    public function __construct(Wkhtml $wkhtml, ViewRendererInterface $preRenderer=null)
    {
        $this->wkhtml       = $wkhtml;
        $this->preRenderer  = $preRenderer;
    }

    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString($data=null, $viewParams=[]) : string
    {
        if ( empty($data) || ( is_string($data) && preg_match('/^%PDF/', $data) ) )
        {
            return $data;
        }
        if ( ! empty($viewParams['orientation']) )
        {
            // With landscape orientation;
            $this->wkhtml->orientation($viewParams['orientation']);
        }
        if ( ! empty($viewParams['tempPath']) )
        {
            // Set the path to where wkhtml saves the file
            $this->wkhtml->tempPath($viewParams['tempPath']);
        }
        if ( ! empty($viewParams['tempFile']) )
        {
            // Set the filename to where wkhtml saves the file
            $this->wkhtml->tempFile($viewParams['tempFile']);
        }
        if ( ! empty($viewParams['xvfbBinary']) )
        {
            // Set the path to xvfb-run
            $this->wkhtml->xvfbBinary($viewParams['xvfbBinary']);
        }
        if ( ! empty($viewParams['xvfbArgs']) )
        {
            // Set the args for xvfb-run
            $this->wkhtml->xvfbArgs($viewParams['xvfbArgs']);
        }
        if ( ! empty($viewParams['wkhtmlArgs']) )
        {
            // Set the args for wkhtmltopdf
            $this->wkhtml->wkhtmlArgs($viewParams['wkhtmlArgs']);
        }
        if ( $this->preRenderer )
        {
            if ( ( ! isset($viewParams['preRenderer']) || $viewParams['preRenderer'] !== false ) && is_array($data) )
            {
                $data = $this->preRenderer->toString($data, $viewParams);
            }
        }

        return $this->wkhtml->fromString($data)->toString();
    }
}
