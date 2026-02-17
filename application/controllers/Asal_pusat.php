<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Asal_pusat extends CI_Controller {

    function __construct() 
    {
        parent::__construct();

		$data = null;
		$this->load->model(array('Mpusat'));
		
		$data['message'] = $this->session->flashdata('message');
		$data['message'] = $this->session->flashdata('message');

	}


    public function index() {
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['id_level_wil'] = !empty($this->uri->segment(4)) ? $this->uri->segment(4) : '1';
		$data['menu'] = 'home';
		$data['title'] = 'Bantuan Pemerintah';
		$data['kode_wil'] = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['detailwilayah'] = $this->Mpusat->detailwilayah();
		$data['listmap'] = $this->Mpusat->listmap();
		$data['shape'] = $this->Mpusat->shape();
		$data['dataShape'] = $this->Mpusat->dashboarddata($kode_wilayah);
		$data['dataMap'] = $this->Mpusat->dataMap($kode_wilayah);
		$data['dataMap2'] = $this->Mpusat->dataMap2($kode_wilayah);
		$data['dataInd'] = $this->Mpusat->dataIndividu($kode_wilayah);
		$data['dashboardPie'] = $this->Mpusat->graph_pie($kode_wilayah);
		$data['dashboardGauge'] = $this->Mpusat->graph_gauge($kode_wilayah);
		$data['dashboardjenjang'] = $this->Mpusat->graph_jenjang($kode_wilayah);
		$data['rekapitulasipersenlegendDas'] = $this->Mpusat->rekapitulasipersenlegend_das($kode_wilayah);
		$this->load->view('pusat/home',$data);
    }
	
    public function icon() {
		$this->load->view('icon/home');
    }
    

}