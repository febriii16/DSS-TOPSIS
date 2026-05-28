<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Topsis_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Kriteria_model');
        $this->load->model('Unit_ac_model');
        $this->load->model('Penilaian_model');
    }

    /** Perform complete TOPSIS calculation for a specific period */
    public function calculate($id_periode)
    {
        // 1. Fetch criteria and units
        $criteria = $this->Kriteria_model->get_all();
        $units = $this->Unit_ac_model->get_by_periode($id_periode);

        if (empty($criteria) || empty($units)) {
            return null;
        }

        // Filter out units that have not been fully assessed yet
        $assessed_units = [];
        foreach ($units as $u) {
            if ($this->Penilaian_model->is_assessed($u->id_unit)) {
                $assessed_units[] = $u;
            }
        }

        if (empty($assessed_units)) {
            return null;
        }

        // 2. Build Decision Matrix (X)
        $matrix_x = []; // [id_unit][id_kriteria] => nilai
        foreach ($assessed_units as $u) {
            $assessments = $this->Penilaian_model->get_by_unit($u->id_unit);
            foreach ($criteria as $k) {
                $matrix_x[$u->id_unit][$k->id_kriteria] = isset($assessments[$k->id_kriteria]) ? (float)$assessments[$k->id_kriteria]->nilai : 0.0;
            }
        }

        // 3. Calculate Dividers for Normalization (Euclidean norm per criterion)
        $dividers = [];
        foreach ($criteria as $k) {
            $sum_sq = 0.0;
            foreach ($assessed_units as $u) {
                $sum_sq += pow($matrix_x[$u->id_unit][$k->id_kriteria], 2);
            }
            $dividers[$k->id_kriteria] = sqrt($sum_sq);
        }

        // 4. Build Normalized Decision Matrix (R)
        $matrix_r = [];
        foreach ($assessed_units as $u) {
            foreach ($criteria as $k) {
                $div = $dividers[$k->id_kriteria];
                $matrix_r[$u->id_unit][$k->id_kriteria] = ($div > 0) ? ($matrix_x[$u->id_unit][$k->id_kriteria] / $div) : 0.0;
            }
        }

        // 5. Build Weighted Normalized Decision Matrix (Y)
        $matrix_y = [];
        foreach ($assessed_units as $u) {
            foreach ($criteria as $k) {
                $matrix_y[$u->id_unit][$k->id_kriteria] = $matrix_r[$u->id_unit][$k->id_kriteria] * (float)$k->bobot;
            }
        }

        // 6. Determine Ideal Positive (A+) and Ideal Negative (A-) Solutions
        $ideal_positive = []; // [id_kriteria] => val
        $ideal_negative = []; // [id_kriteria] => val

        foreach ($criteria as $k) {
            $col_values = [];
            foreach ($assessed_units as $u) {
                $col_values[] = $matrix_y[$u->id_unit][$k->id_kriteria];
            }

            if ($k->tipe === 'benefit') {
                $ideal_positive[$k->id_kriteria] = max($col_values);
                $ideal_negative[$k->id_kriteria] = min($col_values);
            } else { // cost
                $ideal_positive[$k->id_kriteria] = min($col_values);
                $ideal_negative[$k->id_kriteria] = max($col_values);
            }
        }

        // 7. Calculate Separation Measures (D+ and D-) and Preference Score (V)
        $distance_positive = []; // [id_unit] => val
        $distance_negative = []; // [id_unit] => val
        $preference = [];        // [id_unit] => val

        foreach ($assessed_units as $u) {
            $sum_pos = 0.0;
            $sum_neg = 0.0;
            foreach ($criteria as $k) {
                $sum_pos += pow($matrix_y[$u->id_unit][$k->id_kriteria] - $ideal_positive[$k->id_kriteria], 2);
                $sum_neg += pow($matrix_y[$u->id_unit][$k->id_kriteria] - $ideal_negative[$k->id_kriteria], 2);
            }
            $distance_positive[$u->id_unit] = sqrt($sum_pos);
            $distance_negative[$u->id_unit] = sqrt($sum_neg);

            $denom = $distance_positive[$u->id_unit] + $distance_negative[$u->id_unit];
            $preference[$u->id_unit] = ($denom > 0) ? ($distance_negative[$u->id_unit] / $denom) : 0.0;
        }

        // 8. Sort and Rank Alternatives
        $sorted_units = $assessed_units;
        usort($sorted_units, function($a, $b) use ($preference) {
            if ($preference[$a->id_unit] == $preference[$b->id_unit]) {
                return 0;
            }
            return ($preference[$a->id_unit] > $preference[$b->id_unit]) ? -1 : 1;
        });

        // Pack all details
        return [
            'units' => $assessed_units,
            'criteria' => $criteria,
            'matrix_x' => $matrix_x,
            'matrix_r' => $matrix_r,
            'matrix_y' => $matrix_y,
            'ideal_positive' => $ideal_positive,
            'ideal_negative' => $ideal_negative,
            'distance_positive' => $distance_positive,
            'distance_negative' => $distance_negative,
            'preference' => $preference,
            'sorted_units' => $sorted_units
        ];
    }

    /** Save calculations rankings to database */
    public function save_rankings($id_periode, $results)
    {
        if (!$results || empty($results['sorted_units'])) {
            return false;
        }

        $this->db->trans_start();
        
        // Clear previous rankings for this period
        $this->db->where('id_periode', $id_periode)->delete('ranking');

        // Insert new rankings
        $rank = 1;
        foreach ($results['sorted_units'] as $u) {
            $pref_val = $results['preference'][$u->id_unit];
            $insert_data = [
                'id_periode' => $id_periode,
                'id_unit' => $u->id_unit,
                'nilai_preferensi' => $pref_val,
                'ranking' => $rank++,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->db->insert('ranking', $insert_data);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    /** Get saved rankings for a period */
    public function get_saved_rankings($id_periode)
    {
        return $this->db->select('ranking.*, unit_ac.kode_unit, unit_ac.merk, unit_ac.pk, unit_ac.tipe_ac, unit_ac.harga_penawaran, unit_ac.estimasi_service, unit_ac.estimasi_jual, penjual.nama_penjual')
                        ->from('ranking')
                        ->join('unit_ac', 'unit_ac.id_unit = ranking.id_unit')
                        ->join('penjual', 'penjual.id_penjual = unit_ac.id_penjual', 'left')
                        ->where('ranking.id_periode', $id_periode)
                        ->order_by('ranking.ranking', 'ASC')
                        ->get()
                        ->result();
    }
}
?>
