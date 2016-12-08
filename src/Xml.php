<?php

namespace Terah\View;

class Xml extends ViewRenderer
{
    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString($data=null, $viewParams=[])
    {
        $container = array_key_exists('container', $viewParams) ? $viewParams['container'] : 'response';
        $xmlObj = new \SimpleXMLElement("<?xml version=\"1.0\"?><{$container}></{$container}>");

        if ( empty($data) )
        {
            return $xmlObj->asXML();
        }
        $this->arrayToXml($data, $xmlObj);

        return $xmlObj->asXML();
    }

    /**
     * @param array $data
     * @param \SimpleXMLElement $xmlObj
     */
    protected function arrayToXml($data, &$xmlObj)
    {
        foreach ( $data as $key => $value )
        {
            $value = is_object($value) ? (array)$value : $value;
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