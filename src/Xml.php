<?php

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;

class Xml extends ViewRenderer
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
            return $response;
        }
        $xmlObj = new \SimpleXMLElement("<?xml version=\"1.0\"?><response></response>");
        $this->arrayToXml($data, $xmlObj);
        $response->getBody()->write($xmlObj->asXML());

        return $response;
    }

    /**
     * @param array $data
     * @param \SimpleXMLElement $xmlObj
     */
    protected function arrayToXml($data, &$xmlObj)
    {
        foreach ( $data as $key => $value )
        {
            if ( ! is_array($value) )
            {
                $xmlObj->addChild("$key", htmlspecialchars("$value"));
                continue;
            }
            if ( ! is_numeric($key) )
            {
                $subnode = $xmlObj->addChild("$key");
                $this->arrayToXml($value, $subnode);
                continue;
            }
            $subnode = $xmlObj->addChild("item{$key}");
            $this->arrayToXml($value, $subnode);
        }
    }
}