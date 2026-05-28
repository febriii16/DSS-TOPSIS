<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kriteria_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /** Get all criteria */
    public function get_all()
    {
        return $this->db->order_by('id_kriteria', 'ASC')
                        ->get('kriteria')
                        ->result();
    }

    /** Get single criterion by ID */
    public function get($id)
    {
        return $this->db->where('id_kriteria', $id)
                        ->get('kriteria')
                        ->row();
    }

    /** Insert new criterion */
    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('kriteria', $data);
    }

    /** Update existing criterion */
    public function update($id, $data)
    {
        return $this->db->where('id_kriteria', $id)
                        ->update('kriteria', $data);
    }

    /** Delete a criterion */
    public function delete($id)
    {
        return $this->db->where('id_kriteria', $id)
                        ->delete('kriteria');
    }
}
?>
