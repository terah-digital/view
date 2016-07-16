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
     * @param ResponseInterface $response
     * @param array             $data
     * @param string            $template
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, array $data=[], $template = '')
    {
        if ( is_string($data) )
        {
            $response->getBody()->write($data);
            return $response;
        }
        if ( empty($data) )
        {
            $response->getBody()->write($data);
            return $response;
        }
        $header         = array_map(function($underScoredWord){
            return ucwords(str_replace('_', ' ', strtolower($underScoredWord)));
        }, array_keys($data));
        $this->csvWriter->setNewline("\r\n");
        $this->csvWriter->insertOne($header);
        $this->csvWriter->insertAll($data);
        $file = $this->csvWriter->getIterator()->getFilename();
        $body = new Stream(fopen($file, 'rb'));

        return $response->withBody($body);
    }
}