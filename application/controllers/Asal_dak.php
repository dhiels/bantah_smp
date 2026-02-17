<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Asal_dak extends CI_Controller {

    function __construct() 
    {
        parent::__construct();

		$data = null;
		$this->load->model(array('Mdak'));
		
		$data['message'] = $this->session->flashdata('message');
		$data['message'] = $this->session->flashdata('message');

	}


    public function index() {
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['id_level_wil'] = !empty($this->uri->segment(4)) ? $this->uri->segment(4) : '1';
		$data['menu'] = 'home';
		$data['title'] = 'Bantuan Pemerintah';
		$data['kode_wil'] = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['detailwilayah'] = $this->Mdak->detailwilayah();
		$data['listmap'] = $this->Mdak->listmap();
		$data['shape'] = $this->Mdak->shape();
		$data['dataShape'] = $this->Mdak->dashboarddata($kode_wilayah);
		$data['dataMap'] = $this->Mdak->dataMap($kode_wilayah);
		$data['dataMap2'] = $this->Mdak->dataMap2($kode_wilayah);
		$data['dataInd'] = $this->Mdak->dataIndividu($kode_wilayah);
		$data['dashboardPie'] = $this->Mdak->graph_pie($kode_wilayah);
		$data['dashboardGauge'] = $this->Mdak->graph_gauge($kode_wilayah);
		$data['dashboardjenjang'] = $this->Mdak->graph_jenjang($kode_wilayah);
		$data['rekapitulasipersenlegendDas'] = $this->Mdak->rekapitulasipersenlegend_das($kode_wilayah);
		$this->load->view('dak/home',$data);
    }
	
    public function icon() {
		$this->load->view('icon/home');
    }
    
	public function detilBantuan() {
		$sekolahID = '';
		$data['dataMap3'] = $this->Mdak->dataMap3($sekolahID);
	}

}