<?php
defined('BASEPATH') OR define('BASEPATH', true);

/**
 * URL Helper - classic CI style
 */

if (!function_exists('base_url')) {
    function base_url($uri = '')
    {
        $base = '';
        if (isset($_SERVER['HTTP_HOST'])) {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $base = $protocol . '://' . $_SERVER['HTTP_HOST'];
            $script = dirname($_SERVER['SCRIPT_NAME']);
            if ($script !== '/' && $script !== '\\') {
                $base .= rtrim($script, '/');
            }
            $base .= '/';
        }
        return $base . ltrim($uri, '/');
    }
}

if (!function_exists('site_url')) {
    function site_url($uri = '')
    {
        return base_url('index.php/' . ltrim($uri, '/'));
    }
}

if (!function_exists('current_url')) {
    function current_url()
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    }
}

if (!function_exists('uri_string')) {
    function uri_string()
    {
        return isset($_SERVER['PATH_INFO']) ? trim($_SERVER['PATH_INFO'], '/') : '';
    }
}

if (!function_exists('anchor')) {
    function anchor($uri = '', $title = '', $attributes = '')
    {
        $title = (string) $title;
        $site_url = is_array($uri) ? site_url($uri) : (preg_match('#^(\w+:)?//#i', $uri) ? $uri : site_url($uri));
        
        if ($title === '') {
            $title = $site_url;
        }
        
        if ($attributes !== '') {
            $attributes = _stringify_attributes($attributes);
        }
        
        return '<a href="' . $site_url . '"' . $attributes . '>' . $title . '</a>';
    }
}

if (!function_exists('_stringify_attributes')) {
    function _stringify_attributes($attributes, $js = FALSE)
    {
        if (empty($attributes)) return '';
        if (is_string($attributes)) return ' ' . $attributes;
        
        $atts = '';
        foreach ($attributes as $key => $val) {
            $atts .= ' ' . $key . '="' . $val . '"';
        }
        return $atts;
    }
}
