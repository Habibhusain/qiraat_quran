<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qiraat extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_qiraat');
    }

    public function index()
    {
        $data['quran'] = $this->M_qiraat->get_quran_text();
        $this->load->view('qiraat/index', $data);
    }

    // Endpoint AJAX — kembalikan JSON data qiraat
    public function get_qiraat_ajax()
    {
        // Hanya izinkan request AJAX
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $sura = $this->input->post('sura');
        $aya  = $this->input->post('aya');

        $qiraat = $this->M_qiraat->get_qiraat_by_aya($sura, $aya);

        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'success',
            'sura'   => $sura,
            'aya'    => $aya,
            'data'   => $qiraat,
        ]);
    }
}