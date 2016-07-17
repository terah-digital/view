<?php

namespace Terah\View;

use League\Csv\Writer;
use Psr\Http\Message\ResponseInterface;
use Slim\Http\Stream;

/**
 * Class Csv
 *
 * @package Terah\Csv
 */
class Csv extends ViewRenderer
{
    /** @var Writer */
    protected $csvWriter = null;

    /** @var bool  */
    protected $hasHeader = true;

    /**
     * Csv constructor.
     *
     * @param Writer $csvWriter
     * @param bool   $hasHeader
     */
    public function __construct(Writer $csvWriter, $hasHeader=true)
    {
        $this->csvWriter = $csvWriter;
        $this->hasHeader = $hasHeader;
    }

    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString($data=null, $viewParams=[])
    {
        if ( is_string($data) )
        {
            return $data;
        }
        if ( empty($data) )
        {
            return '';
        }
        $hasHeader = array_key_exists('hasHeader', $viewParams) && $viewParams['hasHeader'] === false ? false : true;
        if ( $hasHeader )
        {
            $header     = array_map(function($underScoredWord){
                return ucwords(str_replace('_', ' ', strtolower($underScoredWord)));
            }, array_keys($data));
            $this->csvWriter->setNewline("\r\n");
            $this->csvWriter->insertOne($header);
        }
        $this->csvWriter->insertAll($data);
        $file       = $this->csvWriter->getIterator()->getFilename();
        return file_get_contents($file);
    }
}