<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ijazah extends CI_Controller {

    public function index() {
		$data['title'] = 'Pencarian Informasi Kelulusan';
		$this->load->view('ijazah/home',$data);
    }
}
