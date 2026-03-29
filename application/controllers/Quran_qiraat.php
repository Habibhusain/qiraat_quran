<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quran_qiraat extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_quran_qiraat');
    }

    public function index($hal = 1)
    {
        $hal = (int) $hal;

        $total = $this->M_quran_qiraat->count_total_halaman();

        // Validasi agar tidak keluar batas
        if ($hal < 1)      $hal = 1;
        if ($hal > $total) $hal = $total;

        $data['hal']            = $hal;
        $data['total_halaman']  = $total;
        $data['quran']          = $this->M_quran_qiraat->get_quran_text($hal);

        $this->load->view('quran_qiraat/index', $data);
    }

    public function get_qiraat_ajax()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $sura   = $this->input->post('sura');
        $aya    = $this->input->post('aya');
        $qiraat = $this->M_quran_qiraat->get_qiraat_by_aya($sura, $aya);

        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'sura'   => $sura,
            'aya'    => $aya,
            'data'   => $qiraat,
        ]);
    }
}