<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Portfolio extends CI_Controller {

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

    // Menampilkan daftar portfolio
    public function index() {
        $data['portfolio'] = $this->db->select('portfolio.*, portfolio_kategori.nama_kategori')
            ->from('portfolio')
            ->join('portfolio_kategori', 'portfolio.id_kategori = portfolio_kategori.id', 'left')
            ->order_by('id', 'DESC')
            ->get()
            ->result();
        $data['title'] = "Manajemen Portfolio";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_portfolio_list', $data);
        $this->load->view('template/v_footer');
    }

    // Menampilkan form tambah
    public function tambah() {
        $data['title'] = "Tambah Portfolio Baru";
        $data['kategori_portfolio'] = $this->m_data->get_data('portfolio_kategori')->result();
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_portfolio_tambah', $data);
        $this->load->view('template/v_footer');
    }

    // Aksi tambah data
    public function aksi_tambah() {
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        $this->form_validation->set_rules('id_kategori', 'Kategori Portfolio', 'required');
        $this->form_validation->set_rules('tema', 'Tema Tampilan', 'required');

        if ($this->form_validation->run() != false) {
            $config['upload_path']   = 'assets/portfolio_pict/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $config['max_size']      = 2048;
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar_utama')) {
                $gambar = $this->upload->data();
                $data_portfolio = [
                    'judul'          => $this->input->post('judul'),
                    'deskripsi'      => $this->input->post('deskripsi'),
                    'id_kategori'    => $this->input->post('id_kategori'),
                    'klien'          => $this->input->post('klien'),
                    'tanggal_proyek' => $this->input->post('tanggal_proyek'),
                    'link_proyek'    => $this->input->post('link_proyek'),
                    'tema'           => $this->input->post('tema'),
                    'gambar_utama'   => $gambar['file_name']
                ];
                $this->m_data->insert_data('portfolio', $data_portfolio);
                redirect(base_url('dashboard/portfolio'));
            } else {
                $this->tambah();
            }
        } else {
            $this->tambah();
        }
    }

    // Menampilkan form edit
    public function edit($id) {
        $where = ['id' => $id];
        $data['portfolio'] = $this->m_data->get_data_by_condition('portfolio', $where)->row();
        $data['kategori_portfolio'] = $this->m_data->get_data('portfolio_kategori')->result();
        $data['title'] = "Edit Portfolio";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_portfolio_edit', $data);
        $this->load->view('template/v_footer');
    }

    // [DIKOREKSI TOTAL] Method aksi_update diperbaiki
    public function aksi_update() {
        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        $this->form_validation->set_rules('id_kategori', 'Kategori Portfolio', 'required');
        $this->form_validation->set_rules('tema', 'Tema Tampilan', 'required');
        
        $id = $this->input->post('id');

        if ($this->form_validation->run() != false) {
            $where = ['id' => $id];
            $data = [
                'judul'          => $this->input->post('judul'),
                'deskripsi'      => $this->input->post('deskripsi'),
                'id_kategori'    => $this->input->post('id_kategori'),
                'klien'          => $this->input->post('klien'),
                'tanggal_proyek' => $this->input->post('tanggal_proyek'),
                'link_proyek'    => $this->input->post('link_proyek'),
                'tema'           => $this->input->post('tema'),
            ];
            $this->m_data->update_data('portfolio', $data, $where);

            // Cek jika ada file gambar baru yang diupload
            if (!empty($_FILES['gambar_utama']['name'])) {
                $config['upload_path']   = 'assets/portfolio_pict/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
                $config['max_size']      = 2048;
                $this->load->library('upload', $config);

                if ($this->upload->do_upload('gambar_utama')) {
                    // Hapus gambar lama
                    $item_lama = $this->m_data->get_data_by_condition('portfolio', $where)->row();
                    if ($item_lama && $item_lama->gambar_utama != "" && file_exists('./assets/portfolio_pict/' . $item_lama->gambar_utama)) {
                        unlink('assets/portfolio_pict/' . $item_lama->gambar_utama);
                    }
                    
                    // Update dengan gambar baru
                    $gambar_baru = $this->upload->data();
                    $data_gambar = ['gambar_utama' => $gambar_baru['file_name']];
                    $this->m_data->update_data('portfolio', $data_gambar, $where);
                }
            }
            redirect(base_url('dashboard/portfolio'));
        } else {
            // Jika validasi gagal, kembali ke halaman edit
            $this->edit($id);
        }
    }

    // Aksi untuk menghapus data
    public function hapus($id) {
        $where = ['id' => $id];
        $item = $this->m_data->get_data_by_condition('portfolio', $where)->row();
        if ($item && $item->gambar_utama != "" && file_exists('assets/portfolio_pict/' . $item->gambar_utama)) {
            unlink('assets/portfolio_pict/' . $item->gambar_utama);
        }
        $this->m_data->delete_data('portfolio', $where);
        redirect(base_url('dashboard/portfolio'));
    }
}