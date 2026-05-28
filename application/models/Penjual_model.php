<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjual_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /** Get all sellers */
    public function get_all()
    {
        return $this->db->order_by('id_penjual', 'ASC')
                        ->get('penjual')
                        ->result();
    }

    /** Get single seller by ID */
    public function get($id)
    {
        return $this->db->where('id_penjual', $id)
                        ->get('penjual')
                        ->row();
    }

    /** Insert new seller */
    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('penjual', $data);
    }

    /** Update existing seller */
    public function update($id, $data)
    {
        return $this->db->where('id_penjual', $id)
                        ->update('penjual', $data);
    }

    /** Delete seller */
    public function delete($id)
    {
        return $this->db->where('id_penjual', $id)
                        ->delete('penjual');
    }
}
?>
