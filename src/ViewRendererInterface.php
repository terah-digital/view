<?php declare(strict_types=1);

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
    public function render(ResponseInterface $response, $viewParams=[], $data = null) : ResponseInterface;

    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString($data=null, $viewParams=[]) : string;
}
