<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends MY_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('admin/login');
        }
        $this->load->model('M_category');
    }
    public function index() {
        $data = [
            'title' => 'Categories',
            'show_sidebar' => true
        ];
        $this->render('admin/category/index', $data);
    }
    // TODO: Add CRUD methods
}
