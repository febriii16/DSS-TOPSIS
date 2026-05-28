<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penilaian extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        // Admin and Teknisi can manage assessments
        $this->check_role(['admin', 'teknisi']);
        $this->load->model('Unit_ac_model');
        $this->load->model('Penilaian_model');
        $this->load->model('Periode_model');
        $this->load->model('Kriteria_model');
        $this->load->model('Sub_kriteria_model');
        $this->load->model('Harga_referensi_model');
    }

    // List units and assessment status
    public function index()
    {
        // Get all periods for filter
        $data['periode'] = $this->Periode_model->get_all();

        // Get selected period from query string or use the currently active period
        $id_periode = $this->input->get('id_periode');
        if (!$id_periode) {
            $active_period = $this->Periode_model->get_active();
            $id_periode = $active_period ? $active_period->id_periode : ($data['periode'] ? $data['periode'][0]->id_periode : null);
        }

        $data['selected_periode'] = $id_periode;

        // Fetch units under selected period
        $units = [];
        if ($id_periode) {
            $units = $this->Unit_ac_model->get_by_periode($id_periode);
        }

        // Add assessment status to each unit
        foreach ($units as $u) {
            $u->is_assessed = $this->Penilaian_model->is_assessed($u->id_unit);
        }

        $data['unit'] = $units;

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('penilaian/index', $data);
        $this->load->view('template/footer');
    }

    // Show input form for a unit
    public function input($id_unit)
    {
        $data['unit'] = $this->Unit_ac_model->get($id_unit);
        if (!$data['unit']) {
            show_404();
        }

        // Fetch all criteria
        $kriteria = $this->Kriteria_model->get_all();
        
        // Group sub-criteria for each criterion + auto-resolve values
        $auto_values = []; // Stores auto-resolved sub-kriteria for C4, C5, C6

        foreach ($kriteria as $k) {
            if ($k->kode_kriteria === 'C6') {
                // C6 (Harga) — fully automatic via Harga Referensi
                $k->sub = [];
                $k->auto = true;
                $auto_values['C6'] = [
                    'nilai' => $this->Harga_referensi_model->get_nilai_by_harga($data['unit']->pk, $data['unit']->harga_penawaran),
                    'label' => 'Dihitung otomatis dari PK (' . $data['unit']->pk . ') dan Harga Penawaran (Rp ' . number_format($data['unit']->harga_penawaran, 0, ',', '.') . ')'
                ];
            } elseif ($k->kode_kriteria === 'C5') {
                // C5 (Brand) — auto-match from unit_ac.merk
                $k->sub = $this->Sub_kriteria_model->get_by_kriteria($k->id_kriteria);
                $matched_sub = $this->Sub_kriteria_model->get_by_nama($k->id_kriteria, $data['unit']->merk);
                $k->auto = true;
                $auto_values['C5'] = [
                    'id_sub' => $matched_sub ? $matched_sub->id_sub : null,
                    'nama'   => $matched_sub ? $matched_sub->nama_sub : 'Tidak ditemukan',
                    'nilai'  => $matched_sub ? $matched_sub->nilai : 0,
                    'label'  => 'Otomatis dari merk unit: ' . $data['unit']->merk,
                    'merk'   => $data['unit']->merk
                ];
            } elseif ($k->kode_kriteria === 'C4') {
                // C4 (Usia Unit) — auto-calculate from tahun_produksi
                $k->sub = $this->Sub_kriteria_model->get_by_kriteria($k->id_kriteria);
                $matched_sub = $this->Sub_kriteria_model->get_by_usia($k->id_kriteria, $data['unit']->tahun_produksi);
                $usia = date('Y') - intval($data['unit']->tahun_produksi);
                $k->auto = true;
                $auto_values['C4'] = [
                    'id_sub' => $matched_sub ? $matched_sub->id_sub : null,
                    'nama'   => $matched_sub ? $matched_sub->nama_sub : 'Tidak ditemukan',
                    'nilai'  => $matched_sub ? $matched_sub->nilai : 0,
                    'label'  => 'Otomatis dari tahun produksi (' . $data['unit']->tahun_produksi . ') — Usia: ' . $usia . ' tahun',
                    'usia'   => $usia
                ];
            } else {
                // C1, C2, C3 — manual input by technician
                $k->sub = $this->Sub_kriteria_model->get_by_kriteria($k->id_kriteria);
                $k->auto = false;
            }
        }
        $data['kriteria'] = $kriteria;
        $data['auto_values'] = $auto_values;

        // Fetch existing assessments if any
        $data['existing'] = $this->Penilaian_model->get_by_unit($id_unit);

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('penilaian/input', $data);
        $this->load->view('template/footer');
    }

    // Save assessment data
    public function save($id_unit)
    {
        $unit = $this->Unit_ac_model->get($id_unit);
        if (!$unit) {
            show_404();
        }

        $kriteria = $this->Kriteria_model->get_all();
        $assessments = [];

        foreach ($kriteria as $k) {
            if ($k->kode_kriteria === 'C6') {
                // C6 (Harga) — fully automatic
                $nilai_c6 = $this->Harga_referensi_model->get_nilai_by_harga($unit->pk, $unit->harga_penawaran);
                $assessments[$k->id_kriteria] = [
                    'id_sub' => null,
                    'nilai' => $nilai_c6
                ];
            } elseif ($k->kode_kriteria === 'C5') {
                // C5 (Brand) — auto-match from unit merk
                $matched = $this->Sub_kriteria_model->get_by_nama($k->id_kriteria, $unit->merk);
                $assessments[$k->id_kriteria] = [
                    'id_sub' => $matched ? $matched->id_sub : null,
                    'nilai'  => $matched ? $matched->nilai : 1
                ];
            } elseif ($k->kode_kriteria === 'C4') {
                // C4 (Usia Unit) — auto-calculate from tahun_produksi
                $matched = $this->Sub_kriteria_model->get_by_usia($k->id_kriteria, $unit->tahun_produksi);
                $assessments[$k->id_kriteria] = [
                    'id_sub' => $matched ? $matched->id_sub : null,
                    'nilai'  => $matched ? $matched->nilai : 1
                ];
            } else {
                // C1, C2, C3 — manual input by technician
                $id_sub = $this->input->post('kriteria_' . $k->id_kriteria);
                if (!$id_sub) {
                    $this->session->set_flashdata('error', 'Semua kriteria wajib diisi!');
                    redirect('penilaian/input/' . $id_unit);
                }

                // Look up score of selected sub-criteria
                $sub = $this->Sub_kriteria_model->get($id_sub);
                $assessments[$k->id_kriteria] = [
                    'id_sub' => $id_sub,
                    'nilai' => $sub ? $sub->nilai : 0
                ];
            }
        }

        // Save to database
        if ($this->Penilaian_model->save($id_unit, $assessments)) {
            $this->session->set_flashdata('success', 'Penilaian unit AC ' . $unit->kode_unit . ' berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan penilaian.');
        }

        redirect('penilaian?id_periode=' . $unit->id_periode);
    }
}
?>
