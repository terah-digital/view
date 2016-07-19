<?php

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;

interface ViewRendererInterface
{
    /**
     * @param ResponseInterface $response
     * @param array             $viewParams
     * @param null              $data
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, $viewParams=[], $data = null);

    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString($data=null, $viewParams=[]);
}
