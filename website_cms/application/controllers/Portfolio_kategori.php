<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Portfolio_kategori extends CI_Controller {

    // application/controllers/Portfolio_kategori.php

public function __construct() {
    parent::__construct();
    $this->load->model('m_data');
    $this->load->library('form_validation');
    $this->load->library('session');
    $this->load->helper('url');

    // Cek sesi login
    if ($this->session->userdata('status') != "telah_login") {
        redirect(base_url() . 'login?alert=belum_login');
    }
}

    public function index() {
        $data['kategori'] = $this->m_data->get_data('portfolio_kategori')->result();
        $data['title'] = "Kategori Portfolio";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_portfolio_kategori_list', $data);
        $this->load->view('template/v_footer');
    }

    public function tambah() {
        $data['title'] = "Tambah Kategori Portfolio";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_portfolio_kategori_tambah', $data);
        $this->load->view('template/v_footer');
    }

    public function aksi_tambah() {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim');
        if ($this->form_validation->run() != false) {
            $nama = $this->input->post('nama_kategori');
            $slug = strtolower(url_title($nama, 'dash', TRUE));
            $data = ['nama_kategori' => $nama, 'slug_kategori' => $slug];
            $this->m_data->insert_data('portfolio_kategori', $data);
            redirect(base_url('dashboard/portfolio-kategori'));
        } else {
            $this->tambah();
        }
    }

    public function edit($id) {
        $where = ['id' => $id];
        $data['kategori'] = $this->m_data->get_data_by_condition('portfolio_kategori', $where)->row();
        $data['title'] = "Edit Kategori Portfolio";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_portfolio_kategori_edit', $data);
        $this->load->view('template/v_footer');
    }

    public function aksi_update() {
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required|trim');
        if ($this->form_validation->run() != false) {
            $id = $this->input->post('id');
            $nama = $this->input->post('nama_kategori');
            $slug = strtolower(url_title($nama, 'dash', TRUE));
            $where = ['id' => $id];
            $data = ['nama_kategori' => $nama, 'slug_kategori' => $slug];
            $this->m_data->update_data('portfolio_kategori', $data, $where);
            redirect(base_url('dashboard/portfolio-kategori'));
        } else {
            $id = $this->input->post('id');
            $this->edit($id);
        }
    }

    public function hapus($id) {
        $where = ['id' => $id];
        $this->m_data->delete_data('portfolio_kategori', $where);
        redirect(base_url('dashboard/portfolio-kategori'));
    }
}