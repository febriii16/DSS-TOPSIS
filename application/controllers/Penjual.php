<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjual extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        // Only admin can manage sellers
        $this->check_role(['admin']);
        $this->load->model('Penjual_model');
    }

    // List all sellers
    public function index()
    {
        $data['penjual'] = $this->Penjual_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('penjual/index', $data);
        $this->load->view('template/footer');
    }

    // Show create form
    public function create()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('penjual/form');
        $this->load->view('template/footer');
    }

    // Store new seller
    public function store()
    {
        $data = [
            'nama_penjual' => $this->input->post('nama_penjual'),
            'no_hp' => $this->input->post('no_hp'),
            'alamat' => $this->input->post('alamat')
        ];
        $this->Penjual_model->insert($data);
        $this->session->set_flashdata('success', 'Penjual berhasil ditambahkan');
        redirect('penjual');
    }

    // Show edit form
    public function edit($id)
    {
        $data['penjual'] = $this->Penjual_model->get($id);
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('penjual/form', $data);
        $this->load->view('template/footer');
    }

    // Update existing seller
    public function update($id)
    {
        $data = [
            'nama_penjual' => $this->input->post('nama_penjual'),
            'no_hp' => $this->input->post('no_hp'),
            'alamat' => $this->input->post('alamat')
        ];
        $this->Penjual_model->update($id, $data);
        $this->session->set_flashdata('success', 'Penjual berhasil diubah');
        redirect('penjual');
    }

    // Delete seller
    public function delete($id)
    {
        $this->Penjual_model->delete($id);
        $this->session->set_flashdata('success', 'Penjual berhasil dihapus');
        redirect('penjual');
    }
}
?>
