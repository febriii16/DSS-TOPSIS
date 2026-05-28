<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unit_ac extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        // Admin, Teknisi, and Owner can view units, but only admin can edit/create
        $this->check_role(['admin', 'teknisi', 'owner']);
        $this->load->model('Unit_ac_model');
        $this->load->model('Penjual_model');
        $this->load->model('Periode_model');
    }

    // List all AC units
    public function index()
    {
        $data['unit'] = $this->Unit_ac_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('unit_ac/index', $data);
        $this->load->view('template/footer');
    }

    // Show create form (Admin only)
    public function create()
    {
        $this->check_role(['admin']);
        $data['penjual'] = $this->Penjual_model->get_all();
        $data['periode'] = $this->Periode_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('unit_ac/form', $data);
        $this->load->view('template/footer');
    }

    // Store new AC unit (Admin only)
    public function store()
    {
        $this->check_role(['admin']);
        $data = [
            'kode_unit' => $this->input->post('kode_unit'),
            'merk' => $this->input->post('merk'),
            'pk' => $this->input->post('pk'),
            'tipe_ac' => $this->input->post('tipe_ac'),
            'freon' => $this->input->post('freon'),
            'tahun_produksi' => $this->input->post('tahun_produksi'),
            'harga_penawaran' => $this->input->post('harga_penawaran'),
            'estimasi_service' => $this->input->post('estimasi_service'),
            'estimasi_jual' => $this->input->post('estimasi_jual'),
            'id_penjual' => $this->input->post('id_penjual'),
            'id_periode' => $this->input->post('id_periode')
        ];
        $this->Unit_ac_model->insert($data);
        $this->session->set_flashdata('success', 'Unit AC bekas berhasil ditambahkan');
        redirect('unit_ac');
    }

    // Show edit form (Admin only)
    public function edit($id)
    {
        $this->check_role(['admin']);
        $data['unit'] = $this->Unit_ac_model->get($id);
        $data['penjual'] = $this->Penjual_model->get_all();
        $data['periode'] = $this->Periode_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('unit_ac/form', $data);
        $this->load->view('template/footer');
    }

    // Update existing AC unit (Admin only)
    public function update($id)
    {
        $this->check_role(['admin']);
        $data = [
            'kode_unit' => $this->input->post('kode_unit'),
            'merk' => $this->input->post('merk'),
            'pk' => $this->input->post('pk'),
            'tipe_ac' => $this->input->post('tipe_ac'),
            'freon' => $this->input->post('freon'),
            'tahun_produksi' => $this->input->post('tahun_produksi'),
            'harga_penawaran' => $this->input->post('harga_penawaran'),
            'estimasi_service' => $this->input->post('estimasi_service'),
            'estimasi_jual' => $this->input->post('estimasi_jual'),
            'id_penjual' => $this->input->post('id_penjual'),
            'id_periode' => $this->input->post('id_periode')
        ];
        $this->Unit_ac_model->update($id, $data);
        $this->session->set_flashdata('success', 'Unit AC bekas berhasil diubah');
        redirect('unit_ac');
    }

    // Delete AC unit (Admin only)
    public function delete($id)
    {
        $this->check_role(['admin']);
        $this->Unit_ac_model->delete($id);
        $this->session->set_flashdata('success', 'Unit AC bekas berhasil dihapus');
        redirect('unit_ac');
    }
}
?>
