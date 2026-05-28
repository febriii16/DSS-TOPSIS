<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kriteria extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        // Only admin can access criteria management
        $this->check_role(['admin']);
        $this->load->model('Kriteria_model');
    }

    // List all criteria
    public function index()
    {
        $data['kriteria'] = $this->Kriteria_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('kriteria/index', $data);
        $this->load->view('template/footer');
    }

    // Show create form
    public function create()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('kriteria/form');
        $this->load->view('template/footer');
    }

    // Store new criterion
    public function store()
    {
        $data = [
            'kode_kriteria' => $this->input->post('kode_kriteria'),
            'nama_kriteria' => $this->input->post('nama_kriteria'),
            'tipe' => $this->input->post('tipe'), // benefit or cost
            'bobot' => $this->input->post('bobot')
        ];
        $this->Kriteria_model->insert($data);
        $this->session->set_flashdata('success', 'Kriteria berhasil ditambahkan');
        redirect('kriteria');
    }

    // Show edit form
    public function edit($id)
    {
        $data['kriteria'] = $this->Kriteria_model->get($id);
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('kriteria/form', $data);
        $this->load->view('template/footer');
    }

    // Update existing criterion
    public function update($id)
    {
        $data = [
            'kode_kriteria' => $this->input->post('kode_kriteria'),
            'nama_kriteria' => $this->input->post('nama_kriteria'),
            'tipe' => $this->input->post('tipe'),
            'bobot' => $this->input->post('bobot')
        ];
        $this->Kriteria_model->update($id, $data);
        $this->session->set_flashdata('success', 'Kriteria berhasil diubah');
        redirect('kriteria');
    }

    // Delete criterion
    public function delete($id)
    {
        $this->Kriteria_model->delete($id);
        $this->session->set_flashdata('success', 'Kriteria berhasil dihapus');
        redirect('kriteria');
    }
}
?>
