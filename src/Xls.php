<?php

namespace Terah\View;

use XLSXWriter;
use Psr\Http\Message\ResponseInterface;

class Xls extends View
{
    /**
     * @param ResponseInterface $response
     * @param array             $data
     * @param string            $template
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, array $data=[], $template = '')
    {
        $data = $this->settings['data'];
        if ( is_string($data) )
        {
            return $data;
        }
        $xlsWriter                  = new \XLSXWriter();
        if ( empty($data) )
        {
            return $xlsWriter->writeToString();
        }
        $headerRow                  = (array)$data[0];
        $header                     = [];
        foreach ( $headerRow as $field => $value )
        {
            $header[ucwords(str_replace('_', ' ', $field))] = 'string';
        }
        $xlsWriter->writeSheetHeader('Sheet1', $header);
        foreach ( $data as $idx => $row )
        {
            $xlsWriter->writeSheetRow('Sheet1', (array)$row);
        }
        return $xlsWriter->writeToString();
    }
}