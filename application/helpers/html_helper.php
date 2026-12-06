<?php
defined('BASEPATH') OR define('BASEPATH', true);

/**
 * HTML Helper - classic CI style
 */

if (!function_exists('heading')) {
    function heading($data = '', $h = '1', $attributes = '')
    {
        return '<h' . $h . _stringify_attributes($attributes) . '>' . $data . '</h' . $h . '>';
    }
}

if (!function_exists('br')) {
    function br($count = 1)
    {
        return str_repeat('<br />', $count);
    }
}

if (!function_exists('nbs')) {
    function nbs($num = 1)
    {
        return str_repeat('&nbsp;', $num);
    }
}

if (!function_exists('meta')) {
    function meta($name = '', $content = '', $type = 'name', $newline = "\n")
    {
        if (!is_array($name)) {
            $name = array(array('name' => $name, 'content' => $content, 'type' => $type));
        } elseif (isset($name['name'])) {
            $name = array($name);
        }
        
        $str = '';
        foreach ($name as $meta) {
            $type = (isset($meta['type']) && $meta['type'] !== 'name') ? 'http-equiv' : 'name';
            $name = isset($meta['name']) ? $meta['name'] : '';
            $content = isset($meta['content']) ? $meta['content'] : '';
            $str .= '<meta ' . $type . '="' . $name . '" content="' . $content . '" />' . $newline;
        }
        return $str;
    }
}

if (!function_exists('doctype')) {
    function doctype($type = 'html5')
    {
        static $doctypes = array(
            'html5' => '<!DOCTYPE html>',
            'xhtml1-strict' => '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">',
        );
        return isset($doctypes[$type]) ? $doctypes[$type] : FALSE;
    }
}
