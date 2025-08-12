<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_data');
        $this->load->library('session');

        if ($this->session->userdata('status') != "telah_login") {
            redirect('login?alert=belum_login');
        }
    }

    public function index() {
        $data['kategori'] = $this->m_data->get_data('kategori')->result();
        $data['title'] = "Kategori";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('kategori/v_kategori', $data); // pastikan folder dan file view-nya benar
        $this->load->view('template/v_footer');
    }
}
