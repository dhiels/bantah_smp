<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class home extends CI_Controller {

    function __construct() 
    {
        parent::__construct();

		$data = null;
		$this->load->model(array('mhome'));
		
		$data['message'] = $this->session->flashdata('message');
		$data['message'] = $this->session->flashdata('message');

	}


    public function index() {
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['id_level_wil'] = !empty($this->uri->segment(4)) ? $this->uri->segment(4) : '1';
		$data['menu'] = 'home';
		$data['title'] = 'Bantuan Pemerintah';
		$data['kode_wil'] = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['detailwilayah'] = $this->mhome->detailwilayah();
		// $data['listmap'] = $this->mhome->listmap();
		// $data['shape'] = $this->mhome->shape();
		$data['dataShape'] = $this->mhome->dashboarddata($kode_wilayah);
		$data['dataMap'] = $this->mhome->dataMap($kode_wilayah);
		$data['dataMap2'] = $this->mhome->dataMap2($kode_wilayah);
		$data['dataInd'] = $this->mhome->dataIndividu($kode_wilayah);
		$data['dashboardPie'] = $this->mhome->graph_pie($kode_wilayah);
		$data['dashboardGauge'] = $this->mhome->graph_gauge($kode_wilayah);
		$data['dashboardjenjang'] = $this->mhome->graph_jenjang($kode_wilayah);
		$data['rekapitulasipersenlegendDas'] = $this->mhome->rekapitulasipersenlegend_das($kode_wilayah);
		$this->load->view('home/home',$data);
    }
	
    public function icon() {
		$this->load->view('icon/home');
    }
    
	public function detilBantuan() {
		$sekolahID = '';
		$data['dataMap3'] = $this->mhome->dataMap3($sekolahID);
	}

}