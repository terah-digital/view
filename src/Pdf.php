<?php

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;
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
     * @param ResponseInterface $response
     * @param array             $data
     * @param string            $template
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, array $data=[], $template = '')
    {
        //todo: This is not quite right..
        $data       = ! empty($data) ? implode("\n", $data) : $response->getBody() . '';

        if ( empty($data) || preg_match('/^%PDF/', $data) )
        {
            $response->getBody()->write($data);

            return $response;
        }
        $data       = $this->wkhtml->fromString($data)->toString();
        $response->getBody()->write($data);

        return $response;
    }
}