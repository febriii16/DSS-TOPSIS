<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unit_ac_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /** Get all units with penjual and periode details */
    public function get_all()
    {
        return $this->db->select('unit_ac.*, penjual.nama_penjual, periode_penilaian.nama_periode')
                        ->from('unit_ac')
                        ->join('penjual', 'penjual.id_penjual = unit_ac.id_penjual', 'left')
                        ->join('periode_penilaian', 'periode_penilaian.id_periode = unit_ac.id_periode', 'left')
                        ->order_by('unit_ac.id_unit', 'DESC')
                        ->get()
                        ->result();
    }

    /** Get all units by a specific period ID */
    public function get_by_periode($id_periode)
    {
        return $this->db->select('unit_ac.*, penjual.nama_penjual, periode_penilaian.nama_periode')
                        ->from('unit_ac')
                        ->join('penjual', 'penjual.id_penjual = unit_ac.id_penjual', 'left')
                        ->join('periode_penilaian', 'periode_penilaian.id_periode = unit_ac.id_periode', 'left')
                        ->where('unit_ac.id_periode', $id_periode)
                        ->order_by('unit_ac.id_unit', 'DESC')
                        ->get()
                        ->result();
    }

    /** Get single unit */
    public function get($id)
    {
        return $this->db->select('unit_ac.*, penjual.nama_penjual, periode_penilaian.nama_periode')
                        ->from('unit_ac')
                        ->join('penjual', 'penjual.id_penjual = unit_ac.id_penjual', 'left')
                        ->join('periode_penilaian', 'periode_penilaian.id_periode = unit_ac.id_periode', 'left')
                        ->where('unit_ac.id_unit', $id)
                        ->get()
                        ->row();
    }

    /** Count units belonging to a specific period */
    public function count_by_periode($id_periode)
    {
        return $this->db->where('id_periode', $id_periode)
                        ->count_all_results('unit_ac');
    }

    /** Insert new unit */
    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('unit_ac', $data);
    }

    /** Update existing unit */
    public function update($id, $data)
    {
        return $this->db->where('id_unit', $id)
                        ->update('unit_ac', $data);
    }

    /** Delete unit */
    public function delete($id)
    {
        return $this->db->where('id_unit', $id)
                        ->delete('unit_ac');
    }
}
?>
