<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Controller ini KHUSUS untuk mengelola Halaman di dalam Dashboard Admin
class Page extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_data');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->helper('url');
        date_default_timezone_set('Asia/Jakarta');

        // Wajib! Cek apakah user sudah login sebagai admin
        if ($this->session->userdata('status') != "telah_login") {
            redirect(base_url() . 'login?alert=belum_login');
        }
    }

    // Method default: menampilkan daftar semua halaman (READ)
    public function index() {
        $data['halaman'] = $this->m_data->get_data('halaman')->result();
        
        // Ganti nama file template header dan sidebar sesuai dengan punya Anda
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_pages', $data); // View untuk menampilkan daftar halaman
        $this->load->view('template/v_footer');
    }

    // Menampilkan form tambah
    public function tambah() {
        $this->load->view('template/v_header');
        $this->load->view('template/v_sidebar');
        $this->load->view('dashboard/v_pages_tambah');
        $this->load->view('template/v_footer');
    }

    // Aksi untuk menyimpan data dari form tambah (CREATE)
    public function aksi_tambah() {
        $this->form_validation->set_rules('judul', 'Judul Halaman', 'required|trim');
        $this->form_validation->set_rules('konten', 'Konten', 'required|trim');

        if ($this->form_validation->run() != false) {
            $judul = $this->input->post('judul');
            $konten = $this->input->post('konten');
            $slug = strtolower(url_title($judul, 'dash', TRUE));

            $data = [
                'halaman_judul' => $judul,
                'halaman_slug' => $slug,
                'halaman_konten' => $konten
            ];

            $this->m_data->insert_data($data, 'halaman');
            redirect(base_url('dashboard/pages'));
        } else {
            $this->tambah();
        }
    }

    // Menampilkan form edit
    public function edit($id) {
        $where = ['halaman_id' => $id];
        $data['halaman'] = $this->m_data->get_data_by_condition('halaman', $where)->result();
        $this->load->view('template/v_header');
        $this->load->view('template/v_sidebar');
        $this->load->view('dashboard/v_pages_edit', $data);
        $this->load->view('template/v_footer');
    }

    // Aksi untuk update data dari form edit (UPDATE)
    public function update() {
        $this->form_validation->set_rules('judul', 'Judul Halaman', 'required|trim');
        $this->form_validation->set_rules('konten', 'Konten', 'required|trim');

        if ($this->form_validation->run() != false) {
            $id = $this->input->post('id');
            $judul = $this->input->post('judul');
            $konten = $this->input->post('konten');
            $slug = strtolower(url_title($judul, 'dash', TRUE));

            $where = ['halaman_id' => $id];
            $data = [
                'halaman_judul' => $judul,
                'halaman_slug' => $slug,
                'halaman_konten' => $konten
            ];
            
            $this->m_data->update_data($where, $data, 'halaman');
            redirect(base_url('dashboard/pages'));
        } else {
            $id = $this->input->post('id');
            $this->edit($id);
        }
    }

    // Aksi untuk hapus data (DELETE)
    public function hapus($id) {
        $where = ['halaman_id' => $id];
        $this->m_data->delete_data($where, 'halaman');
        redirect(base_url('dashboard/pages'));
    }
}