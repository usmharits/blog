<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('admin/login');
        }
    }
    public function index() {
        $data = [
            'title' => 'Dashboard',
            'show_sidebar' => true
        ];
        $this->render('admin/dashboard/index', $data);
    }
}
