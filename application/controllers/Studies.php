<?php
defined('BASEPATH') OR define('BASEPATH', true);

require_once APPPATH . 'core/MY_Controller.php';
require_once APPPATH . 'models/Study_model.php';

/**
 * Studies Controller - catalog of target locking research
 */
class Studies extends MY_Controller
{
    /** @var Study_model */
    public $study_model;

    public function __construct()
    {
        parent::__construct();
        $this->study_model = new Study_model();
    }
    
    /**
     * List all studies
     */
    public function index()
    {
        $data = array(
            'title' => 'All Studies',
            'studies' => $this->study_model->get_all(),
            'categories' => $this->study_model->get_categories()
        );
        
        $this->render('studies/index', $data);
    }
    
    /**
     * Filter by category
     */
    public function category($slug = '')
    {
        $category = $this->study_model->get_category_by_slug($slug);
        
        if (!$category) {
            // simple 404 style
            $data = array('title' => 'Category Not Found');
            $this->render('studies/not_found', $data);
            return;
        }
        
        $data = array(
            'title' => $category['name'] . ' Studies',
            'category' => $category,
            'studies' => $this->study_model->get_by_category($slug),
            'categories' => $this->study_model->get_categories()
        );
        
        $this->render('studies/category', $data);
    }
    
    /**
     * View single study
     */
    public function view($id = 0)
    {
        $study = $this->study_model->get_by_id((int)$id);
        
        if (!$study) {
            $data = array('title' => 'Study Not Found');
            $this->render('studies/not_found', $data);
            return;
        }
        
        $data = array(
            'title' => $study['title'],
            'study' => $study,
            'related' => $this->study_model->get_related($study['category_slug'], $study['id'], 3)
        );
        
        $this->render('studies/view', $data);
    }
}
