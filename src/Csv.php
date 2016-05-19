<?php

namespace Terah\View;

use League\Csv\Writer;

class Csv extends View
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
        $header     = array_map(function($lowerCaseAndUnderscoredWord){
            return ucwords(str_replace('_', ' ', $lowerCaseAndUnderscoredWord));
        }, array_keys($this->settings['data']));

        $tempPath       = tempnam(sys_get_temp_dir(), "csv_writer_");
        $csvWriter      = Writer::createFromPath(new \SplFileObject($tempPath, 'a+'), 'w');
        $csvWriter->setNewline("\r\n");
        $csvWriter->insertOne($header);
        $csvWriter->insertAll($data);
        return file_get_contents($tempPath);
    }
}