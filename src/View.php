<?php

namespace Terah\View;

use function Terah\Assert\Assert;
use Terah\ColourLog\LoggerTrait;


class View
{
    use LoggerTrait;

//    protected static $defaultConfig = [
//        'default_layout'                => 'index',
//        'default_ext'                   => 'php',
//    ];
//
//    /** @var array  */
//    protected $formats             = ['html', 'json', 'xml', 'csv', 'xls', 'txt', 'png', 'js', 'css'];
//    protected $secondary_formats   = ['pdf', 'zip'];
//
//    protected $format              = null;
//
//    /** @var string  */
//    protected $attachment_name     = 'report';
//
//
//    /** @var string */
//    protected $response_type       = null;
//
//    /** @var array */
//    protected $direct_render       = ['json', 'xml', 'xls', 'csv', 'txt', 'png', 'js', 'css'];
//
//    /** @var string|array */
//    protected $output_data         = null;
//
//    /** @var array */
//    protected $view_data           = [];

    /** @var array */
    protected $settings            = [
        'default_layout'                => 'index',
        'default_ext'                   => 'php',
        'template_path'                 => 'templates',
        'layout_dir'                    => 'layouts',
    ];

//    /**
//     * @param array $config
//     */
//    public static function setDefaultConfig(array $config)
//    {
//        static::$defaultConfig = array_merge(static::$defaultConfig, $config);
//    }

    /**
     * @param $format
     * @param $settings
     * @return Css|Csv|Html|Js|Json|Pdf|Text|Xls|Xml
     * @throws \HttpException
     */
    public static function getViewByFormat($format, $settings)
    {
        switch (strtolower($format))
        {
            case 'pdf':

                return new Pdf($settings);

            case 'json':

                return new Json($settings);

            case 'xml':

                return new Xml($settings);

            case 'csv':

                return new Csv($settings);

            case 'xls':

                return new Xls($settings);

            case 'css':

                return new Css($settings);

            case 'js':

                return new Js($settings);

            case 'txt':

                return new Text($settings);

            case 'html':
            case '':

                return new Html($settings);

            default:

                throw new \HttpException("Unsupported format.");
        }
    }

    /**
     * View constructor.
     *
     * @param array $settings
     */
    public function __construct(array $settings)
    {
        $this->settings($settings);
    }

    /**
     * @param array $settings
     * @return $this
     */
    public function settings(array $settings)
    {
        $this->settings    = array_merge($this->settings, $settings);
        return $this;
    }

    /**
     * 
     */
    public function reset()
    {
//        $this->skip_templating     = false;
//        $this->view_data           = [];
//        $this->format              = null;
//        $this->attachment_name     = 'report';
//        $this->orientation         = 'portrait';
    }

//    /**
//     * @param string $format
//     * @param string $default
//     * @return $this
//     */
//    public function format($format, $default=null)
//    {
//        $format = $format ? $format : $default;
//        if ( strpos($format, '/') )
//        {
//            list($prefix, $format) = explode('/', $format);
//        }
//        if ( strpos($format, '.') !== false )
//        {
//            list($type, $format) = explode('.', $format);
//            Assert($type)->inArray($this->formats);
//            Assert($format)->inArray($this->secondary_formats);
//            $this->format          = $type;
//            $this->response_type   = $format;
//            return $this;
//        }
//        if ( in_array($format, $this->secondary_formats) )
//        {
//            $this->format          = 'html';
//            $this->response_type   = $format;
//            return $this;
//        }
//        Assert($format)->inArray($this->formats);
//        $this->format          = $format;
//        $this->response_type   = $format;
//        return $this;
//    }

//    /**
//     * @param string $file
//     * @param null|string $type
//     * @return bool
//     */
//    public function templateExists($file, $type=null)
//    {
//        $fullPath  = $this->getTemplateFilePath($file, $type, true);
//        return file_exists($fullPath);
//    }
//
//    /**
//     * @param null  $file
//     * @param array $params
//     * @param null  $layout
//     * @param bool  $forceWithLayout
//     *
//     * @return array
//     */
//    public function renderWithLayout($file=null, $params=[], $layout=null, $forceWithLayout=false)
//    {
//        $bufferLevel    = ob_get_level();
//        try
//        {
//            $params         = is_array($params) ? $params : (array)$params;
//            $this->replace($params);
//            if ( ! is_null($file) )
//            {
//                $fullPath = $this->getTemplateFilePath($file, null, true);
//                Assert($file)->notEmpty("The file name cannot be empty.");
//                Assert($fullPath)->file("The template file ({$fullPath}) does not exist");
//                $this->set('body_template', $this->renderTemplate($fullPath));
//            }
//            $layout    = ! is_null($layout) ? $layout : $this->settings['default_layout'];
//            $fullPath = $this->getTemplateFilePath($layout, 'layouts', true);
//            Assert($layout)->notEmpty("The file name cannot be empty.");
//            Assert($fullPath)->file("The template file ({$fullPath}) does not exist");
//            return $this->renderTemplate($fullPath);
//        }
//        catch( \Exception $e )
//        {
//            while ( ob_get_level() >= $bufferLevel )
//            {
//                ob_end_clean();
//            }
//            $this->logger->error($e->getMessage());
//            throw new InternalServerErrorHttpException;
//        }
//    }
//
//    public function renderTemplate($fullPath, $params=[])
//    {
//        extract($this->view_data);
//        extract($params);
//        $view = $this;
//        ob_start();
//        require $fullPath;
//        return ob_get_clean();
//    }
//
//    public function render()
//    {
//
//    }
//
//    public function inc($relPath, $params=[])
//    {
//        $fullPath  = $this->getTemplateFilePath($relPath, null, true);
//        return $this->renderTemplate($fullPath, $params);
//    }
//
//    public function actionToMethod($action)
//    {
//        $map = [
//            'list'      => 'GET',
//            'view'      => 'GET',
//            'edit'      => 'PUT',
//            'create'    => 'POST',
//            'delete'    => 'DELETE',
//        ];
//        $action = strtolower($action);
//        return array_key_exists($action, $map) ? $map[$action] : null;
//    }
//
//    public function doPreload($action)
//    {
//        return strtolower($action) === 'edit' ? 'true' : 'false';
//    }
//
//    public function getAction($action, $resource, $resourceId, $extension='json')
//    {
//        $action = strtolower($action);
//        return $action === 'edit' ?  "/{$resource}/{$resourceId}.{$extension}" : "/{$resource}.{$extension}";
//    }
//
//    /**
//     * Set data key to value
//     * @param string $key   The data key
//     * @param mixed  $value The data value
//     */
//    public function set($key, $value)
//    {
//        $this->view_data[$key] = $value;
//    }
//
//    /**
//     * Add data to set
//     * @param array $items Key-value array of data to append to this set
//     */
//    public function replace($items)
//    {
//        foreach ( $items as $key => $value )
//        {
//            $this->set($key, $value); // Ensure keys are normalized
//        }
//    }
//
//    /**
//     * Fetch set data
//     * @return array This set's key-value data array
//     */
//    public function all()
//    {
//        return $this->view_data;
//    }
//
//    /**
//     * Fetch set data keys
//     * @return array This set's key-value data array keys
//     */
//    public function keys()
//    {
//        return array_keys($this->view_data);
//    }
//
//    /**
//     * @param string $file
//     * @param null $path
//     * @param bool $fullPath
//     * @return string
//     */
//    protected function _getTemplateFilePath($file, $path=null, $fullPath=false)
//    {
//        $templateDir    = $fullPath ? $this->settings['templates_path'] : '';
//        $format         = $this->format;
//        $path           = empty($path) ? '' : str_replace('//', '/', "{$path}/");
//        return "{$templateDir}{$path}{$file}.{$format}.{$this->settings['default_ext']}";
//    }

    /**
     * @return string
     */
    public function __toString()
    {
        return $this->render();
    }

    /**
     * @return string
     */
    public function toString()
    {
        Assert($this->settings['data'])->string('The data passed to ' . __METHOD__ . ' must be a string');
        return $this->settings['data'];
    }
}

