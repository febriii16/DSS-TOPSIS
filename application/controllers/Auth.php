<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Auth controller extends MY_Controller for session handling
class Auth extends MY_Controller {
    public function __construct() {
        parent::__construct();
        // Ensure session library loaded (MY_Controller loads it)
        $this->load->library('session');
        $this->load->model('User_model');
    }

    // Show login page
    public function index() {
        $this->load->view('auth/login');
    }

    // Process login form
    public function proses_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->get_user_by_username($username);
        // Verify user exists and password matches
        if ($user && password_verify($password, $user->password)) {
            $data = [
                'id_user' => $user->id_user,
                'nama'    => $user->nama,
                'role'    => $user->role,
                'login'   => true
            ];
            $this->session->set_userdata($data);
            // Redirect to dashboard homepage
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
?>