<?php

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;

interface ViewRendererInterface
{
    /**
     * @param ResponseInterface $response
     * @param array             $data
     * @param string            $template
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, array $data = [], $template='');

}