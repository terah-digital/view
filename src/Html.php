<?php

namespace Terah\View;

use Psr\Http\Message\ResponseInterface;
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
     * @param ResponseInterface $response
     * @param array             $data
     * @param string            $template
     * @return ResponseInterface
     */
    public function render(ResponseInterface $response, array $data = [], $template = '')
    {
        return $this->renderer->render($response, $template, $data);
    }
}