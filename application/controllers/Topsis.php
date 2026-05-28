<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Topsis extends MY_Controller {
    public function __construct()
    {
        parent::__construct();
        // Admin and Owner can view calculations and ranking
        $this->check_role(['admin', 'owner']);
        $this->load->model('Topsis_model');
        $this->load->model('Periode_model');
    }

    // Main page showing step-by-step calculations
    public function index()
    {
        $data['periode'] = $this->Periode_model->get_all();

        // Get selected period
        $id_periode = $this->input->get('id_periode');
        if (!$id_periode) {
            $active_period = $this->Periode_model->get_active();
            $id_periode = $active_period ? $active_period->id_periode : ($data['periode'] ? $data['periode'][0]->id_periode : null);
        }
        $data['selected_periode'] = $id_periode;

        // Perform calculation dynamically
        $data['results'] = null;
        if ($id_periode) {
            $data['results'] = $this->Topsis_model->calculate($id_periode);
            
            // Automatically save/update rankings in database if calculations succeeded
            if ($data['results']) {
                $this->Topsis_model->save_rankings($id_periode, $data['results']);
            }
        }

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('topsis/index', $data);
        $this->load->view('template/footer');
    }

    // Clean page showing only final ranking and buying recommendation
    public function ranking()
    {
        $data['periode'] = $this->Periode_model->get_all();

        // Get selected period
        $id_periode = $this->input->get('id_periode');
        if (!$id_periode) {
            $active_period = $this->Periode_model->get_active();
            $id_periode = $active_period ? $active_period->id_periode : ($data['periode'] ? $data['periode'][0]->id_periode : null);
        }
        $data['selected_periode'] = $id_periode;

        // Fetch saved rankings from DB
        $data['ranking'] = [];
        if ($id_periode) {
            $data['ranking'] = $this->Topsis_model->get_saved_rankings($id_periode);
        }

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('topsis/ranking', $data);
        $this->load->view('template/footer');
    }

    // Printable report view
    public function print_report($id_periode)
    {
        $data['periode'] = $this->Periode_model->get($id_periode);
        if (!$data['periode']) {
            show_404();
        }
        $data['ranking'] = $this->Topsis_model->get_saved_rankings($id_periode);

        $this->load->view('topsis/print', $data);
    }
}
?>
