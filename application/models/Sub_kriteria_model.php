<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sub_kriteria_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /** Get all sub-criteria joined with kriteria */
    public function get_all()
    {
        return $this->db->select('sub_kriteria.*, kriteria.nama_kriteria, kriteria.kode_kriteria')
                        ->from('sub_kriteria')
                        ->join('kriteria', 'kriteria.id_kriteria = sub_kriteria.id_kriteria', 'left')
                        ->order_by('kriteria.id_kriteria', 'ASC')
                        ->order_by('sub_kriteria.nilai', 'DESC')
                        ->get()
                        ->result();
    }

    /** Get single sub-criteria by ID */
    public function get($id)
    {
        return $this->db->where('id_sub', $id)
                        ->get('sub_kriteria')
                        ->row();
    }

    /** Get sub-criteria by criteria ID */
    public function get_by_kriteria($id_kriteria)
    {
        return $this->db->where('id_kriteria', $id_kriteria)
                        ->order_by('nilai', 'DESC')
                        ->get('sub_kriteria')
                        ->result();
    }

    /** Insert new sub-criteria */
    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('sub_kriteria', $data);
    }

    /** Update existing sub-criteria */
    public function update($id, $data)
    {
        return $this->db->where('id_sub', $id)
                        ->update('sub_kriteria', $data);
    }

    /** Delete sub-criteria */
    public function delete($id)
    {
        return $this->db->where('id_sub', $id)
                        ->delete('sub_kriteria');
    }

    /**
     * Find sub-kriteria by matching nama_sub (case-insensitive) within a specific kriteria.
     * Returns the matching row, or the "Lainnya" row, or null.
     */
    public function get_by_nama($id_kriteria, $nama)
    {
        // Try exact match (case-insensitive)
        $row = $this->db->where('id_kriteria', $id_kriteria)
                        ->where('LOWER(nama_sub)', strtolower(trim($nama)))
                        ->get('sub_kriteria')
                        ->row();
        if ($row) return $row;

        // Try partial match (brand name contained in sub name or vice versa)
        $subs = $this->get_by_kriteria($id_kriteria);
        $nama_lower = strtolower(trim($nama));
        foreach ($subs as $s) {
            $sub_lower = strtolower($s->nama_sub);
            if (strpos($nama_lower, $sub_lower) !== false || strpos($sub_lower, $nama_lower) !== false) {
                return $s;
            }
        }

        // Fall back to "Lainnya" if it exists
        $fallback = $this->db->where('id_kriteria', $id_kriteria)
                             ->where('LOWER(nama_sub)', 'lainnya')
                             ->get('sub_kriteria')
                             ->row();
        return $fallback;
    }

    /**
     * Find sub-kriteria for Usia (age) by calculating age from tahun_produksi.
     * Matches against sub_kriteria names like "1 Tahun", "2 Tahun", ">5 Tahun", etc.
     */
    public function get_by_usia($id_kriteria, $tahun_produksi)
    {
        $usia = date('Y') - intval($tahun_produksi);
        if ($usia < 1) $usia = 1;

        $subs = $this->get_by_kriteria($id_kriteria);

        // Try exact match for "X Tahun"
        foreach ($subs as $s) {
            if (preg_match('/^(\d+)\s*tahun/i', $s->nama_sub, $m)) {
                if (intval($m[1]) === $usia) {
                    return $s;
                }
            }
        }

        // If usia >= 5, match ">5 Tahun" or ">=5 Tahun" or "5+ Tahun" patterns
        if ($usia >= 5) {
            foreach ($subs as $s) {
                if (preg_match('/[>≥+]/', $s->nama_sub) || preg_match('/5\s*tahun/i', $s->nama_sub)) {
                    // Check if it looks like the ">5" fallback option
                    if (preg_match('/[>≥]/', $s->nama_sub)) {
                        return $s;
                    }
                }
            }
        }

        // Last resort: return the lowest-valued sub (oldest = worst score)
        $lowest = null;
        foreach ($subs as $s) {
            if ($lowest === null || $s->nilai < $lowest->nilai) {
                $lowest = $s;
            }
        }
        return $lowest;
    }
}
?>
