<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_quran_qiraat extends CI_Model {

    public function get_quran_text($hal)
    {
        return $this->db->order_by('sura', 'ASC')
                        ->order_by('aya',  'ASC')
                        ->where('hal', $hal)
                        ->get('quran_text')->result();
    }

    public function get_qiraat_by_aya($sura, $aya)
    {
        return $this->db->where('sura', $sura)
                        ->where('aya',  $aya)
                        ->get('qiraat')->result();
    }

    /**
     * Ambil total halaman unik dari tabel quran_text
     * (umumnya 604 untuk mushaf standar)
     */
    public function count_total_halaman()
    {
        return $this->db->distinct()
                        ->select('hal')
                        ->get('quran_text')
                        ->num_rows();
    }
}