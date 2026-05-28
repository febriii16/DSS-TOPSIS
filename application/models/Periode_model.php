<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Periode_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /** Get all assessment periods */
    public function get_all()
    {
        return $this->db->order_by('id_periode', 'DESC')
                        ->get('periode_penilaian')
                        ->result();
    }

    /** Get single assessment period */
    public function get($id)
    {
        return $this->db->where('id_periode', $id)
                        ->get('periode_penilaian')
                        ->row();
    }

    /** Get active period (currently processing) */
    public function get_active()
    {
        return $this->db->where('status', 'proses')
                        ->get('periode_penilaian')
                        ->row();
    }

    /** Insert new period */
    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('periode_penilaian', $data);
    }

    /** Update existing period */
    public function update($id, $data)
    {
        return $this->db->where('id_periode', $id)
                        ->update('periode_penilaian', $data);
    }

    /** Delete period */
    public function delete($id)
    {
        return $this->db->where('id_periode', $id)
                        ->delete('periode_penilaian');
    }
}
?>
