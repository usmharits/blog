<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Layanan extends CI_Controller {

    // application/controllers/Layanan.php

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

    // Menampilkan daftar layanan
    public function index() {
        $data['layanan'] = $this->m_data->get_data('layanan')->result();
        $data['title'] = "Manajemen Layanan";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_layanan_list', $data);
        $this->load->view('template/v_footer');
    }

    // Menampilkan form tambah
    public function tambah() {
        $data['title'] = "Tambah Layanan Baru";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_layanan_tambah', $data);
        $this->load->view('template/v_footer');
    }

    // Aksi tambah data
    public function aksi_tambah() {
        $this->form_validation->set_rules('judul', 'Judul Layanan', 'required|trim');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required|trim');
        $this->form_validation->set_rules('icon', 'Ikon', 'required|trim');
        
        if ($this->form_validation->run() != false) {
            $judul = $this->input->post('judul');
            $slug = strtolower(url_title($judul, 'dash', TRUE));
            $data = [
                'judul_layanan'     => $judul,
                'slug_layanan'      => $slug,
                'deskripsi_layanan' => $this->input->post('deskripsi'),
                'icon_layanan'      => $this->input->post('icon'),
                'urutan'            => $this->input->post('urutan'),
                'status'            => $this->input->post('status')
            ];
            $this->m_data->insert_data('layanan', $data);
            redirect(base_url('dashboard/layanan'));
        } else {
            $this->tambah();
        }
    }
    
    // Menampilkan form edit
    public function edit($id) {
        $where = ['id' => $id];
        $data['layanan'] = $this->m_data->get_data_by_condition('layanan', $where)->row();
        $data['title'] = "Edit Layanan";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_layanan_edit', $data);
        $this->load->view('template/v_footer');
    }

    // Aksi update data
    public function aksi_update() {
        $this->form_validation->set_rules('judul', 'Judul Layanan', 'required|trim');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required|trim');
        $this->form_validation->set_rules('icon', 'Ikon', 'required|trim');
        
        $id = $this->input->post('id');

        if ($this->form_validation->run() != false) {
            $where = ['id' => $id];
            $judul = $this->input->post('judul');
            $slug = strtolower(url_title($judul, 'dash', TRUE));
            $data = [
                'judul_layanan'     => $judul,
                'slug_layanan'      => $slug,
                'deskripsi_layanan' => $this->input->post('deskripsi'),
                'icon_layanan'      => $this->input->post('icon'),
                'urutan'            => $this->input->post('urutan'),
                'status'            => $this->input->post('status')
            ];
            $this->m_data->update_data('layanan', $data, $where);
            redirect(base_url('dashboard/layanan'));
        } else {
            $this->edit($id);
        }
    }

    // Aksi hapus data
    public function hapus($id) {
        $where = ['id' => $id];
        $this->m_data->delete_data('layanan', $where);
        redirect(base_url('dashboard/layanan'));
    }
}