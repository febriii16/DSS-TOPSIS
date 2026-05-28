<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sub_kriteria extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        // Only admin can manage sub-criteria
        $this->check_role(['admin']);
        $this->load->model('Sub_kriteria_model');
        $this->load->model('Kriteria_model');
    }

    // List all sub-criteria
    public function index()
    {
        $data['sub_kriteria'] = $this->Sub_kriteria_model->get_all();
        $data['kriteria']     = $this->Kriteria_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('sub_kriteria/index', $data);
        $this->load->view('template/footer');
    }

    // Show create form
    public function create()
    {
        $data['kriteria'] = $this->Kriteria_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('sub_kriteria/form', $data);
        $this->load->view('template/footer');
    }

    // Store new sub-criteria
    public function store()
    {
        $data = [
            'id_kriteria' => $this->input->post('id_kriteria'),
            'nama_sub' => $this->input->post('nama_sub'),
            'nilai' => $this->input->post('nilai')
        ];
        $this->Sub_kriteria_model->insert($data);
        $this->session->set_flashdata('success', 'Sub-Kriteria berhasil ditambahkan');
        redirect('sub_kriteria');
    }

    // Show edit form
    public function edit($id)
    {
        $data['sub_kriteria'] = $this->Sub_kriteria_model->get($id);
        $data['kriteria'] = $this->Kriteria_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('sub_kriteria/form', $data);
        $this->load->view('template/footer');
    }

    // Update existing sub-criteria
    public function update($id)
    {
        $data = [
            'id_kriteria' => $this->input->post('id_kriteria'),
            'nama_sub' => $this->input->post('nama_sub'),
            'nilai' => $this->input->post('nilai')
        ];
        $this->Sub_kriteria_model->update($id, $data);
        $this->session->set_flashdata('success', 'Sub-Kriteria berhasil diubah');
        redirect('sub_kriteria');
    }

    // Delete sub-criteria
    public function delete($id)
    {
        $this->Sub_kriteria_model->delete($id);
        $this->session->set_flashdata('success', 'Sub-Kriteria berhasil dihapus');
        redirect('sub_kriteria');
    }
}
?>
