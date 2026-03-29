<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_qiraat extends CI_Model {

    public function get_quran_text()
    {
        return $this->db->order_by('sura', 'ASC')
                        ->order_by('aya', 'ASC')
                        ->get('quran_text')->result();
    }

    // Dipanggil via AJAX berdasarkan sura + aya
    public function get_qiraat_by_aya($sura, $aya)
    {
        return $this->db->where('sura', $sura)
                        ->where('aya', $aya)
                        ->get('qiraat')->result();
    }
}