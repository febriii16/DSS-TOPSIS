<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penilaian_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /** Get assessment rows for a unit, indexed by id_kriteria */
    public function get_by_unit($id_unit)
    {
        $rows = $this->db->where('id_unit', $id_unit)
                         ->get('penilaian')
                         ->result();
        
        $result = [];
        foreach ($rows as $row) {
            $result[$row->id_kriteria] = $row;
        }
        return $result;
    }

    /** Check if a unit has been assessed */
    public function is_assessed($id_unit)
    {
        // Must have assessments for all criteria (total count of criteria)
        $total_criteria = $this->db->count_all('kriteria');
        $assessed_count = $this->db->where('id_unit', $id_unit)
                                   ->count_all_results('penilaian');
        
        return ($assessed_count >= $total_criteria && $total_criteria > 0);
    }

    /** Save or update assessments for a unit */
    public function save($id_unit, $assessments)
    {
        // Start transaction
        $this->db->trans_start();

        // Delete existing assessments for this unit
        $this->db->where('id_unit', $id_unit)->delete('penilaian');

        // Insert new assessments
        foreach ($assessments as $id_kriteria => $data) {
            $insert_data = [
                'id_unit' => $id_unit,
                'id_kriteria' => $id_kriteria,
                'id_sub' => isset($data['id_sub']) ? $data['id_sub'] : null,
                'nilai' => $data['nilai'],
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('penilaian', $insert_data);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}
?>
