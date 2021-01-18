<?php declare(strict_types=1);

namespace Terah\View;

/**
 * Class Css
 *
 * @package Terah\View
 */
class Css extends ViewRenderer
{
    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString(?array $data=null, array $viewParams=[]) : string
    {
        return (string)$data;
    }
}
