<?php

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;

/**
 * Class Json
 *
 * @package Terah\Json
 */
class Json extends ViewRenderer
{
    /**
     * @param ResponseInterface $response
     * @param array             $data
     * @param string            $template
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, array $data=[], $template = '')
    {
        if ( empty($data) )
        {
            $response->getBody()->write($data);
            return $response;
        }
        // Encode <, >, ', &, and " for RFC4627-compliant JSON, which may also be embedded into HTML.
        $data = json_encode($data, JSON_PRETTY_PRINT);
        $response->getBody()->write($data);

        return $response;
    }
}