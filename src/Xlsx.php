<?php

namespace Terah\View;

use XLSXWriter;
use Psr\Http\Message\ResponseInterface;

class Xlsx extends ViewRenderer
{
    /** @var XLSXWriter */
    protected $xlsxWriter = null;


    public function __construct(XLSXWriter $xlsxWriter)
    {
        $this->xlsxWriter = $xlsxWriter;
    }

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
        $headerRow                  = (array)$data[0];
        $header                     = [];
        foreach ( $headerRow as $field => $value )
        {
            $header[ucwords(str_replace('_', ' ', strtolower($field)))] = 'string';
        }
        $this->xlsxWriter->writeSheetHeader('Sheet1', $header);
        foreach ( $data as $idx => $row )
        {
            $this->xlsxWriter->writeSheetRow('Sheet1', (array)$row);
        }
        $response->getBody()->write($this->xlsxWriter->writeToString());

        return $response;
    }
}