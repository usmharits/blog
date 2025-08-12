<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_data');
        $this->load->library('form_validation'); // Pindahkan ke construct agar selalu siap
        $this->load->library('session');
        $this->load->helper('url');
    }

    // Method untuk menampilkan halaman registrasi
    public function register() {
        $this->load->view('v_register');
    }

    // Method untuk memproses data dari form registrasi
    public function register_aksi() {
        // Aturan validasi
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[pengguna.pengguna_email]');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[pengguna.pengguna_username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
        $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password]');
        
        // [PERBAIKAN] Aturan untuk 'level' dihapus karena akan di-set otomatis

        if ($this->form_validation->run() != FALSE) {
            // Jika validasi BERHASIL
            $data = [
                'pengguna_nama'     => $this->input->post('nama'),
                'pengguna_email'    => $this->input->post('email'),
                'pengguna_username' => $this->input->post('username'),
                'pengguna_password' => md5($this->input->post('password')),
                'pengguna_level'    => 'penulis', // Level di-set otomatis menjadi 'penulis'
                'pengguna_status'   => 1 // Status di-set otomatis menjadi aktif (1)
            ];

            $this->m_data->insert_data('pengguna', $data);

            // Buat flashdata untuk pesan sukses
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
            
            // Arahkan ke halaman login
            redirect('login');
            
        } else {
            // Jika validasi GAGAL, kembali ke halaman registrasi
            // Pesan error dari validasi akan otomatis ditampilkan di view
            $this->load->view('v_register');
        }
    }
}