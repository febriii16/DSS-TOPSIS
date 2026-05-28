<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->check_role(['admin']);
        $this->load->model('User_model');
    }

    // List all users
    public function index()
    {
        $data['users'] = $this->User_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('user/index', $data);
        $this->load->view('template/footer');
    }

    // Show create form
    public function create()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('user/form');
        $this->load->view('template/footer');
    }

    // Store new user
    public function store()
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'),
            'role' => $this->input->post('role') // admin, teknisi, owner
        ];

        // Check if username already exists
        $existing = $this->User_model->get_user_by_username($data['username']);
        if ($existing) {
            $this->session->set_flashdata('error', 'Username sudah digunakan oleh user lain.');
            redirect('user/create');
        }

        $this->User_model->create($data);
        $this->session->set_flashdata('success', 'User berhasil ditambahkan');
        redirect('user');
    }

    // Show edit form
    public function edit($id)
    {
        $data['user'] = $this->User_model->get_by_id($id);
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('user/form', $data);
        $this->load->view('template/footer');
    }

    // Update existing user
    public function update($id)
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'role' => $this->input->post('role')
        ];

        // If password is provided, add it
        $password = $this->input->post('password');
        if ($password !== '') {
            $data['password'] = $password;
        }

        // Check username duplication
        $existing = $this->User_model->get_user_by_username($data['username']);
        if ($existing && $existing->id_user != $id) {
            $this->session->set_flashdata('error', 'Username sudah digunakan oleh user lain.');
            redirect('user/edit/'.$id);
        }

        $this->User_model->update($id, $data);
        $this->session->set_flashdata('success', 'User berhasil diubah');
        redirect('user');
    }

    // Delete user
    public function delete($id)
    {
        // Don't let users delete themselves
        if ($id == $this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
            redirect('user');
        }

        // Query the DB directly to delete the user
        $this->db->where('id_user', $id)->delete('users');
        $this->session->set_flashdata('success', 'User berhasil dihapus');
        redirect('user');
    }
}
?>
