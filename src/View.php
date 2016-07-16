<?php

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;

/**
 * Class ViewRenderer
 */
abstract class ViewRenderer implements \Terah\View\ViewRendererInterface
{
    /**
     * @param ResponseInterface $response
     * @param array             $data
     * @param string            $template
     * @return ResponseInterface
     */
    abstract public function render(ResponseInterface $response, array $data = [], $template = '');
}