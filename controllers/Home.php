<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    public function index() {
        $this->load->model('Ukm_model');
        $data['ukm_list'] = $this->Ukm_model->get_all_ukm();
        $this->load->view('public/home', $data);
    }
}
