<?php

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;

class Text extends ViewRenderer
{
    /**
     * @param ResponseInterface $response
     * @param array             $data
     * @param string            $template
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, array $data=[], $template='')
    {
        // Just output scalars
        if ( is_scalar($data) )
        {
            $response->getBody()->write((string)$data);

            return $response;
        }
        // Empty or associative arrays are outputted as json
        if ( is_array($data) )
        {
            reset($data);
            if ( empty($data) || is_string(key($data)) || ( isset($data[0]) && ! is_string($data[0]) ) )
            {
                $response->getBody()->write((string)json_encode($data, JSON_PRETTY_PRINT));

                return $response;

            }
            $response->getBody()->write(implode("\n", $data) . "\n");

            return $response;
        }
        $response->getBody()->write((string)json_encode($data, JSON_PRETTY_PRINT));

        return $response;
    }
}