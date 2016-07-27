<?php

namespace Terah\View;

/**
 * Class Html
 *
 * @package Terah\View
 */
class Html extends ViewRenderer
{
    /**
     * @var string
     */
    protected $templatePath;

    /**
     * @var array
     */
    protected $attributes;

    /**
     * @var string
     */
    protected $defaultLayout;

    /**
     * @var string
     */
    protected $defaultLayoutPath;

    /**
     * @var string
     */
    protected $defaultExtension;

    /**
     * @var array
     */
    protected $variables;

    /**
     * Html constructor.
     *
     * @param string $templatePath
     * @param array  $attributes
     * @param string $defaultLayout
     * @param string $defaultLayoutPath
     * @param string $defaultExtension
     */
    public function __construct($templatePath='', $attributes=[], $defaultLayout='index', $defaultLayoutPath='layouts', $defaultExtension='php')
    {
        $this->templatePath         = $templatePath;
        $this->attributes           = $attributes;
        $this->defaultLayout        = $defaultLayout;
        $this->defaultLayoutPath    = $defaultLayoutPath;
        $this->defaultExtension     = $defaultExtension;
    }

    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString($data=null, $viewParams=[])
    {
        return $this->renderWithLayout($data, $viewParams);
    }

    /**
     * @param array $attributes
     * @param array $viewParams
     * @return string
     * @throws \Exception
     */
    public function renderWithLayout(array $attributes=[], array $viewParams=[])
    {
        $this->variables['body_template'] = $this->renderTemplate($attributes, $viewParams);
        $bufferLevel    = ob_get_level();
        try
        {
            $layout     = $this->defaultLayout;
            if ( ! empty($viewParams['layout']) )
            {
                $layout = $viewParams['layout'];
            }
            $fullPath   = $this->getTemplateFilePath($layout, 'layouts');
            if ( empty($fullPath) )
            {
                throw new \InvalidArgumentException("Empty template file path specified");
            }
            if ( ! file_exists($fullPath) )
            {
                throw new \InvalidArgumentException("Invalid template file path specified: " . $fullPath);
            }
            return $this->renderTemplateFile($fullPath);
        }
        catch( \Exception $e )
        {
            while ( $bufferLevel && ob_get_level() >= $bufferLevel )
            {
                ob_end_clean();
            }
            throw $e;
        }
    }

    /**
     * @param array $attributes
     * @param array $viewParams
     * @return string
     * @throws \Exception
     */
    public function renderTemplate(array $attributes=[], array $viewParams=[])
    {
        $bufferLevel    = ob_get_level();
        try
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
            if ( empty($template) )
            {
                throw new \InvalidArgumentException("Empty template file specified");
            }
            $this->variables    = is_array($attributes) ? $attributes : (array)$attributes;
            $this->variables    = array_merge($this->attributes, $this->variables);
            $fullPath       = $this->getTemplateFilePath($template);
            if ( empty($fullPath) )
            {
                throw new \InvalidArgumentException("Empty template file path specified");
            }
            if ( ! file_exists($fullPath) )
            {
                throw new \InvalidArgumentException("Invalid template file path specified: " . $fullPath);
            }
            return $this->renderTemplateFile($fullPath);
        }
        catch( \Exception $e )
        {
            while ( $bufferLevel && ob_get_level() >= $bufferLevel )
            {
                ob_end_clean();
            }
            throw $e;
        }
    }

    /**
     * @param string $fullPath
     * @param array $attributes
     * @return string
     */
    protected function renderTemplateFile($fullPath, $attributes=[])
    {
        extract($this->variables);
        extract($attributes);
        /** @noinspection PhpUnusedLocalVariableInspection */
        $view = $this;
        ob_start();
        /** @noinspection PhpIncludeInspection */
        require $fullPath;
        return ob_get_clean();
    }


    /**
     * @param string $relPath
     * @param array $attributes
     * @return string
     */
    public function inc($relPath, array $attributes=[])
    {
        $fullPath  = $this->getTemplateFilePath($relPath);
        return $this->renderTemplateFile($fullPath, $attributes);
    }

    /**
     * @param string $value
     * @return string
     */
    public function esc($value)
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE);
    }

    /**
     * @param string $file
     * @param null $path
     * @return string
     * @throws \Exception
     */
    protected function getTemplateFilePath($file, $path=null)
    {
        $path           = empty($path) ? '' : str_replace('//', '/', "{$path}/");
        return "{$this->templatePath}{$path}{$file}{$this->defaultExtension}";
    }
}