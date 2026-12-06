<?php
defined('BASEPATH') OR define('BASEPATH', true);

require_once APPPATH . 'core/MY_Controller.php';
require_once APPPATH . 'models/Study_model.php';

/**
 * Home Controller
 */
class Home extends MY_Controller
{
    /** @var Study_model */
    public $study_model;

    public function __construct()
    {
        parent::__construct();
        $this->study_model = new Study_model();
    }
    
    /**
     * Default home page
     */
    public function index()
    {
        $data = array(
            'title' => 'Home',
            'featured_studies' => $this->study_model->get_featured(3),
            'categories' => $this->study_model->get_categories(),
            'stats' => $this->study_model->get_stats()
        );
        
        $this->render('home/index', $data);
    }
    
    /**
     * About page
     */
    public function about()
    {
        $data = array(
            'title' => 'About'
        );
        
        $this->render('home/about', $data);
    }
}
