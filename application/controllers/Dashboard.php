<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        // Protect dashboard by login (automatic check via MY_Controller parent constructor)
    }

    public function index()
    {
        // Get summary counts
        $data['count_kriteria'] = $this->db->count_all('kriteria');
        $data['count_sub']      = $this->db->count_all('sub_kriteria');
        $data['count_penjual']  = $this->db->count_all('penjual');
        $data['count_unit']     = $this->db->count_all('unit_ac');
        $data['count_periode']  = $this->db->count_all('periode_penilaian');
        $data['count_users']    = $this->db->count_all('users');

        // Fetch recent unit evaluations for the premium bottom table
        $data['recent_units']   = $this->db->select('unit_ac.*, periode_penilaian.nama_periode, penjual.nama_penjual')
                                           ->from('unit_ac')
                                           ->join('periode_penilaian', 'periode_penilaian.id_periode = unit_ac.id_periode', 'left')
                                           ->join('penjual', 'penjual.id_penjual = unit_ac.id_penjual', 'left')
                                           ->order_by('unit_ac.id_unit', 'DESC')
                                           ->limit(5)
                                           ->get()
                                           ->result();

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('dashboard/index', $data);
        $this->load->view('template/footer');
    }
}