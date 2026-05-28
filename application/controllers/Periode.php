<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Periode extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->check_role(['admin', 'teknisi', 'owner']);
        $this->load->model('Periode_model');
        $this->load->model('Unit_ac_model');
        $this->load->model('Penjual_model');
        $this->load->model('Penilaian_model');
    }

    // ========================================
    // MASTER: Periode Penilaian
    // ========================================

    // List all periods with unit count
    public function index()
    {
        $periodes = $this->Periode_model->get_all();
        // Attach unit count to each periode
        foreach ($periodes as $p) {
            $p->jumlah_unit = $this->Unit_ac_model->count_by_periode($p->id_periode);
        }
        $data['periode'] = $periodes;
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('periode/index', $data);
        $this->load->view('template/footer');
    }

    // Show create form (Admin only)
    public function create()
    {
        $this->check_role(['admin']);
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('periode/form');
        $this->load->view('template/footer');
    }

    // Store new period (Admin only)
    public function store()
    {
        $this->check_role(['admin']);
        $data = [
            'nama_periode'    => $this->input->post('nama_periode'),
            'tanggal_mulai'   => $this->input->post('tanggal_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai'),
            'status'          => $this->input->post('status')
        ];

        if ($data['status'] === 'proses') {
            $this->db->update('periode_penilaian', ['status' => 'selesai'], ['status' => 'proses']);
        }

        $this->Periode_model->insert($data);
        $insert_id = $this->db->insert_id();
        $this->session->set_flashdata('success', 'Periode penilaian berhasil dibuat. Silakan tambahkan unit AC.');
        redirect('periode/detail/' . $insert_id);
    }

    // Show edit form (Admin only)
    public function edit($id)
    {
        $this->check_role(['admin']);
        $data['periode'] = $this->Periode_model->get($id);
        if (!$data['periode']) show_404();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('periode/form', $data);
        $this->load->view('template/footer');
    }

    // Update existing period (Admin only)
    public function update($id)
    {
        $this->check_role(['admin']);
        $data = [
            'nama_periode'    => $this->input->post('nama_periode'),
            'tanggal_mulai'   => $this->input->post('tanggal_mulai'),
            'tanggal_selesai' => $this->input->post('tanggal_selesai'),
            'status'          => $this->input->post('status')
        ];

        if ($data['status'] === 'proses') {
            $this->db->where('id_periode !=', $id)
                     ->where('status', 'proses')
                     ->update('periode_penilaian', ['status' => 'selesai']);
        }

        $this->Periode_model->update($id, $data);
        $this->session->set_flashdata('success', 'Periode penilaian berhasil diubah');
        redirect('periode/detail/' . $id);
    }

    // Delete period (Admin only)
    public function delete($id)
    {
        $this->check_role(['admin']);
        $this->Periode_model->delete($id);
        $this->session->set_flashdata('success', 'Periode penilaian berhasil dihapus');
        redirect('periode');
    }

    // ========================================
    // DETAIL PAGE: Periode + Unit AC List
    // ========================================

    // Show detail page for a periode — lists all child unit_ac
    public function detail($id)
    {
        $data['periode'] = $this->Periode_model->get($id);
        if (!$data['periode']) show_404();

        $units = $this->Unit_ac_model->get_by_periode($id);
        // Attach assessment status to each unit
        foreach ($units as $u) {
            $u->is_assessed = $this->Penilaian_model->is_assessed($u->id_unit);
        }
        $data['unit'] = $units;

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('periode/detail', $data);
        $this->load->view('template/footer');
    }

    // ========================================
    // CHILD CRUD: Unit AC (within Periode)
    // ========================================

    // Show form to add a new unit AC under this periode
    public function add_unit($id_periode)
    {
        $this->check_role(['admin']);
        $data['periode'] = $this->Periode_model->get($id_periode);
        if (!$data['periode']) show_404();
        $data['penjual'] = $this->Penjual_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('periode/unit_form', $data);
        $this->load->view('template/footer');
    }

    // Store a new unit AC under this periode
    public function store_unit($id_periode)
    {
        $this->check_role(['admin']);
        $data = [
            'kode_unit'        => $this->input->post('kode_unit'),
            'merk'             => $this->input->post('merk'),
            'pk'               => $this->input->post('pk'),
            'tipe_ac'          => $this->input->post('tipe_ac'),
            'freon'            => $this->input->post('freon'),
            'tahun_produksi'   => $this->input->post('tahun_produksi'),
            'harga_penawaran'  => $this->input->post('harga_penawaran'),
            'estimasi_service' => $this->input->post('estimasi_service'),
            'estimasi_jual'    => $this->input->post('estimasi_jual'),
            'id_penjual'       => $this->input->post('id_penjual'),
            'id_periode'       => $id_periode
        ];
        $this->Unit_ac_model->insert($data);
        $this->session->set_flashdata('success', 'Unit AC berhasil ditambahkan ke periode ini.');
        redirect('periode/detail/' . $id_periode);
    }

    // Show form to edit an existing unit AC
    public function edit_unit($id_periode, $id_unit)
    {
        $this->check_role(['admin']);
        $data['periode'] = $this->Periode_model->get($id_periode);
        if (!$data['periode']) show_404();
        $data['unit'] = $this->Unit_ac_model->get($id_unit);
        if (!$data['unit']) show_404();
        $data['penjual'] = $this->Penjual_model->get_all();
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('periode/unit_form', $data);
        $this->load->view('template/footer');
    }

    // Update an existing unit AC
    public function update_unit($id_periode, $id_unit)
    {
        $this->check_role(['admin']);
        $data = [
            'kode_unit'        => $this->input->post('kode_unit'),
            'merk'             => $this->input->post('merk'),
            'pk'               => $this->input->post('pk'),
            'tipe_ac'          => $this->input->post('tipe_ac'),
            'freon'            => $this->input->post('freon'),
            'tahun_produksi'   => $this->input->post('tahun_produksi'),
            'harga_penawaran'  => $this->input->post('harga_penawaran'),
            'estimasi_service' => $this->input->post('estimasi_service'),
            'estimasi_jual'    => $this->input->post('estimasi_jual'),
            'id_penjual'       => $this->input->post('id_penjual')
        ];
        $this->Unit_ac_model->update($id_unit, $data);
        $this->session->set_flashdata('success', 'Unit AC berhasil diubah.');
        redirect('periode/detail/' . $id_periode);
    }

    // Delete a unit AC
    public function delete_unit($id_periode, $id_unit)
    {
        $this->check_role(['admin']);
        $this->Unit_ac_model->delete($id_unit);
        $this->session->set_flashdata('success', 'Unit AC berhasil dihapus dari periode ini.');
        redirect('periode/detail/' . $id_periode);
    }
}
?>
