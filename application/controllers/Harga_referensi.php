<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Harga_referensi extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->check_role(['admin']);
        $this->load->model('Harga_referensi_model');
    }

    // List all price references
    public function index()
    {
        $data['harga_referensi'] = $this->Harga_referensi_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('harga_referensi/index', $data);
        $this->load->view('template/footer');
    }

    // Show create form
    public function create()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('harga_referensi/form');
        $this->load->view('template/footer');
    }

    // Store new price reference
    public function store()
    {
        $data = [
            'pk' => $this->input->post('pk'),
            'harga_min' => $this->input->post('harga_min'),
            'harga_max' => $this->input->post('harga_max'),
            'nilai' => $this->input->post('nilai')
        ];
        $this->Harga_referensi_model->insert($data);
        $this->session->set_flashdata('success', 'Harga referensi berhasil ditambahkan');
        redirect('harga_referensi');
    }

    // Show edit form
    public function edit($id)
    {
        $data['harga_referensi'] = $this->Harga_referensi_model->get($id);
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('harga_referensi/form', $data);
        $this->load->view('template/footer');
    }

    // Update existing price reference
    public function update($id)
    {
        $data = [
            'pk' => $this->input->post('pk'),
            'harga_min' => $this->input->post('harga_min'),
            'harga_max' => $this->input->post('harga_max'),
            'nilai' => $this->input->post('nilai')
        ];
        $this->Harga_referensi_model->update($id, $data);
        $this->session->set_flashdata('success', 'Harga referensi berhasil diubah');
        redirect('harga_referensi');
    }

    // Delete price reference
    public function delete($id)
    {
        $this->Harga_referensi_model->delete($id);
        $this->session->set_flashdata('success', 'Harga referensi berhasil dihapus');
        redirect('harga_referensi');
    }
}
?>
