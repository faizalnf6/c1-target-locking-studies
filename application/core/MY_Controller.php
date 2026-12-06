<?php
defined('BASEPATH') OR define('BASEPATH', true);

/**
 * Base Controller - classic CI style
 * All controllers extend this (or a simulated CI_Controller)
 */
class MY_Controller
{
    public $data = array();
    
    public function __construct()
    {
        // In real CI this would call parent::__construct() and load libraries
        $this->data['site_name'] = 'Target Locking Studies';
        $this->data['site_tagline'] = 'Research on Target Selection & Locking Techniques';
    }
    
    /**
     * Load a view (classic CI style)
     */
    protected function load_view($view, $data = array(), $return = FALSE)
    {
        $data = array_merge($this->data, $data);
        
        // Extract data for the view
        extract($data);
        
        $view_file = APPPATH . 'views/' . $view . '.php';
        
        if (!file_exists($view_file)) {
            die('View not found: ' . $view);
        }
        
        if ($return) {
            ob_start();
            include $view_file;
            return ob_get_clean();
        }
        
        include $view_file;
    }
    
    /**
     * Render page with layout
     */
    protected function render($view, $data = array())
    {
        $data = array_merge($this->data, $data);
        $data['content'] = $this->load_view($view, $data, TRUE);
        $this->load_view('layouts/main', $data);
    }
}
