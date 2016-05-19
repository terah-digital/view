<?php

namespace Terah\View;

class Xml extends View
{
    /**
     * @return string
     */
    public function toString()
    {
        $data           = null;
        extract($this->settings);

        if ( is_string($data) )
        {
            return $data;
        }
        if ( empty($data) )
        {
            return '';
        }
        $xmlObj = new \SimpleXMLElement("<?xml version=\"1.0\"?><response></response>");
        if ( is_object($data) )
        {
            $data = method_exists($data, 'toArray') ? $data->toArray() : (array)$data;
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