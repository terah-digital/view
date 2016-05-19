<?php

namespace Terah\View;

use function Terah\Assert\Assert;

class Html extends View
{
    /**
     * @return string
     * @throws \Exception
     */
    public function toString()
    {
        $data           = null;

        $layout         = '';
        $template       = null;
        $default_ext    = '';
        $default_layout = '';
        $template_dir   = '';
        extract($this->settings);

        $bufferLevel    = ob_get_level();
        try
        {
            if ( ! is_null($template) )
            {
                Assert($template)->notEmpty("The file name cannot be empty.");
                $fullPath               = "{$template_dir}{$template}.html.{$default_ext}";
                Assert($fullPath)->file("The template file ({$fullPath}) does not exist");
                $data['body_template']  = $this->renderTemplate($fullPath, $data);
            }
            $layout                 = ! is_null($layout) ? $layout : $default_layout;
            Assert($layout)->notEmpty("The file name cannot be empty.");
            $fullPath               = "{$template_dir}layouts/{$layout}.html.{$default_ext}";
            Assert($fullPath)->file("The template file ({$fullPath}) does not exist");
            return $this->renderTemplate($fullPath, $data);
        }
        catch( \Exception $e )
        {
            while ( ob_get_level() >= $bufferLevel )
            {
                ob_end_clean();
            }
            throw $e;
        }
    }

    /**
     * @param string $fullPath
     * @param array $params
     * @return string
     */
    public function renderTemplate($fullPath, $params=[])
    {
        extract($params);
        $view = $this;
        ob_start();
        require $fullPath;
        return ob_get_clean();
    }
}