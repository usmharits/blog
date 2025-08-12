<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['form', 'url']);
        $this->load->model('M_user');
    }

    public function login() {
        // If already logged in, redirect
        if ($this->session->userdata('logged_in')) {
            redirect('admin/dashboard');
        }
        $data = ['title' => 'Login'];
        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');
            if ($this->form_validation->run() == TRUE) {
                $username = $this->input->post('username');
                $password = $this->input->post('password');
                $user = $this->M_user->get_by_username($username);
                if ($user && password_verify($password, $user->password)) {
                    $this->session->set_userdata([
                        'user_id' => $user->id,
                        'username' => $user->username,
                        'name' => $user->name,
                        'role' => $user->role,
                        'logged_in' => TRUE
                    ]);
                    redirect('admin/dashboard');
                } else {
                    $data['error'] = 'Username or password is incorrect.';
                }
            }
        }
        $this->load->view('admin/auth/login', $data);
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('admin/login');
    }
}
