<?php

namespace Terah\View;

use Slim\Views\PhpRenderer;

/**
 * Class Html
 *
 * @package Terah\View
 */
class Html extends ViewRenderer
{
    /** @var PhpRenderer */
    protected $renderer = null;

    /**
     * Html constructor.
     *
     * @param PhpRenderer $renderer
     */
    public function __construct(PhpRenderer $renderer)
    {
        $this->renderer = $renderer;
    }


    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     * @throws \Exception
     */
     public function toString($data=null, $viewParams=[])
     {
         $template = '';
         if ( array_key_exists('tmpl', $viewParams) )
         {
             $template = $viewParams['tmpl'];
         }
         elseif ( key($viewParams) === 0 )
         {
             $template = $viewParams[0];
         }
         return $this->renderer->fetch($template, $data);
     }
}