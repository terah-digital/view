<?php declare(strict_types=1);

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

    /** @var string */
    protected $currentExtension;

    /** @var string */
    protected $layoutExtension;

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
    public function __construct(string $templatePath='', array $attributes=[], string $defaultLayout='index', string $defaultLayoutPath='layouts', string $defaultExtension='php')
    {
        $this->templatePath         = $templatePath;
        $this->attributes           = $attributes;
        $this->defaultLayout        = $defaultLayout;
        $this->defaultLayoutPath    = $defaultLayoutPath;
        $this->defaultExtension     = $defaultExtension;
        $this->currentExtension     = $defaultExtension;
        $this->layoutExtension      = $defaultExtension;
    }

    /**
     * @param null  $data
     * @param array $viewParams
     * @return string
     */
    public function toString($data=null, $viewParams=[]) : string
    {
        $data = is_null($data) ? [] : $data;

        return $this->renderWithLayout($data, $viewParams);
    }

    /**
     * @param array $attributes
     * @param array $viewParams
     * @return string
     * @throws \Exception
     */
    public function renderWithLayout(array $attributes=[], array $viewParams=[]) : string
    {
        $this->variables['body_template']   = $this->renderTemplate($attributes, $viewParams);
        if ( ! empty($viewParams['tmpl_callback']) && is_callable($viewParams['tmpl_callback']) )
        {
            $this->variables['body_template'] = $viewParams['tmpl_callback']->__invoke($this->variables['body_template']);
        }
        $bufferLevel                        = ob_get_level();
        try
        {
            $layout                     = $this->defaultLayout;
            $this->currentExtension     = $this->defaultExtension;
            $this->layoutExtension      = $this->defaultExtension;
            if ( ! empty($viewParams['layout']) )
            {
                $layout                     = $viewParams['layout'];
            }
            if ( ! empty($viewParams['ext']) )
            {
                $this->currentExtension     = $viewParams['ext'];
            }
            if ( ! empty($viewParams['layout_ext']) )
            {
                $this->layoutExtension      = $viewParams['layout_ext'];
            }
            $fullPath   = $this->getTemplateFilePath($layout, 'layouts', $this->layoutExtension);
            if ( empty($fullPath) )
            {
                throw new \InvalidArgumentException("Empty template file path specified");
            }
            if ( ! file_exists($fullPath) )
            {
                throw new \InvalidArgumentException("Invalid template file path specified: " . $fullPath);
            }
            $output                     = $this->renderTemplateFile($fullPath);
            $this->currentExtension     = $this->defaultExtension;
            $this->layoutExtension      = $this->defaultExtension;

            return $output;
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
    public function renderTemplate(array $attributes=[], array $viewParams=[]) : string
    {
        $bufferLevel    = ob_get_level();
        try
        {
            $template   = '';
            if ( array_key_exists('tmpl', $viewParams) )
            {
                $template = $viewParams['tmpl'];
            }
            if ( array_key_exists('template', $viewParams) )
            {
                $template = $viewParams['template'];
            }
            elseif ( key($viewParams) === 0 )
            {
                $template = $viewParams[0];
            }
            if ( array_key_exists('ext', $viewParams) )
            {
                $this->currentExtension = $viewParams['ext'];
            }
            if ( empty($template) )
            {
                throw new \InvalidArgumentException("Empty template file specified");
            }
            $this->variables    = is_array($attributes) ? $attributes : (array)$attributes;
            $this->variables    = array_merge($this->attributes, $this->variables);
            $fullPath       = $this->getTemplateFilePath($template, '');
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
    protected function renderTemplateFile(string $fullPath, array $attributes=[]) : string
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
     * @param string $ext
     * @return string
     */
    public function inc($relPath, array $attributes=[], $ext='') : string
    {
        $fullPath  = $this->getTemplateFilePath($relPath, '', $ext);

        if ( empty($fullPath) )
        {
            throw new \InvalidArgumentException("Empty template file path specified");
        }
        if ( ! file_exists($fullPath) )
        {
            throw new \InvalidArgumentException("Invalid template file path specified: " . $fullPath);
        }

        return $this->renderTemplateFile($fullPath, $attributes);
    }

    /**
     * @param string $value
     * @return string
     */
    public function esc($value) : string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE);
    }

    /**
     * @param string $file
     * @param string $path
     * @param string $ext
     * @return string
     * @throws \Exception
     */
    public function getTemplateFilePath(string $file, string $path='', string $ext='') : string
    {
        $path           = empty($path)  ? '' : str_replace('//', '/', "{$path}/");
        $ext            = empty($ext)   ? $this->currentExtension : $ext;

        return "{$this->templatePath}{$path}{$file}.{$ext}";
    }
}