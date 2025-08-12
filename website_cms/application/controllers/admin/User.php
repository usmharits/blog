<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('admin/login');
        }
        $this->load->model('M_user');
    }
    public function index() {
        $data = [
            'title' => 'Users',
            'show_sidebar' => true
        ];
        $this->render('admin/user/index', $data);
    }
    // TODO: Add CRUD methods
}
