<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Harga_referensi_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /** Get all price references */
    public function get_all()
    {
        return $this->db->order_by('pk', 'ASC')
                        ->order_by('nilai', 'DESC')
                        ->get('harga_referensi')
                        ->result();
    }

    /** Get single price reference */
    public function get($id)
    {
        return $this->db->where('id_harga', $id)
                        ->get('harga_referensi')
                        ->row();
    }

    /** Find score based on PK and Price */
    public function get_nilai_by_harga($pk, $harga)
    {
        $row = $this->db->where('pk', $pk)
                        ->where('harga_min <=', $harga)
                        ->where('harga_max >=', $harga)
                        ->get('harga_referensi')
                        ->row();
        
        if ($row) {
            return $row->nilai;
        }

        // Return a default score (e.g. 1 or 3) if no range matches
        return 3; 
    }

    /** Insert new price reference */
    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('harga_referensi', $data);
    }

    /** Update existing price reference */
    public function update($id, $data)
    {
        return $this->db->where('id_harga', $id)
                        ->update('harga_referensi', $data);
    }

    /** Delete price reference */
    public function delete($id)
    {
        return $this->db->where('id_harga', $id)
                        ->delete('harga_referensi');
    }
}
?>
