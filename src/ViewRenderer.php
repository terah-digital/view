<?php declare(strict_types=1);

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;

/**
 * Class ViewRenderer
 */
abstract class ViewRenderer implements ViewRendererInterface
{
    /**
     * @param ResponseInterface $response
     * @param array             $viewParams
     * @param mixed             $data
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, $viewParams=[], $data=null) : ResponseInterface
    {
        $data   = ! is_null($data) ? $data : $response->getBody() . '';
        $response->getBody()->write($this->toString($data, $viewParams));

        return $response;
    }

    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    abstract public function toString($data=null, $viewParams=[]) : string;
}
