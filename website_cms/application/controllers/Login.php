<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_login');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    // Menampilkan form login
    public function index() {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('status') == 'telah_login') {
            redirect('dashboard');
        }

        // Jika belum login, tampilkan form login
        $this->load->view('v_login');
    }

    // Proses login
    public function aksi() {
        // Validasi input
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run()) {
            $username = $this->input->post('username', true);
            $password = $this->input->post('password', true);

            $where = array(
                'pengguna_username' => $username,
                'pengguna_password' => md5($password),
                'pengguna_status'   => 1
            );

            $cek = $this->m_login->cek_login('pengguna', $where);

            if ($cek->num_rows() > 0) {
                $data = $cek->row();

                // Set session
                $data_session = array(
                    'id'       => $data->pengguna_id,
                    'username' => $data->pengguna_username,
                    'nama'     => $data->pengguna_nama,
                    'level'    => $data->pengguna_level,
                    'status'   => 'telah_login'
                );

                $this->session->set_userdata($data_session);

                redirect('dashboard');
            } else {
                // Gagal login
                redirect('login?alert=gagal');
            }

        } else {
            // Validasi gagal, tampilkan form login
            $this->load->view('v_login');
        }
    }

    // Logout
    public function logout() {
        $this->session->sess_destroy();
        redirect('login?alert=logout');
    }
}
