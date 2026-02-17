<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Tahun2021 extends CI_Controller {

    function __construct() 
    {
        parent::__construct();

		$data = null;
		$this->load->model(array('mtahun2021'));
		
		$data['message'] = $this->session->flashdata('message');
		$data['message'] = $this->session->flashdata('message');

	}


    public function index() {
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['id_level_wil'] = !empty($this->uri->segment(4)) ? $this->uri->segment(4) : '1';
		$data['menu'] = 'home';
		$data['title'] = 'Program Intervensi';
		$data['kode_wil'] = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['detailwilayah'] = $this->mtahun2021->detailwilayah();
		$data['listmap'] = $this->mtahun2021->listmap();
		$data['shape'] = $this->mtahun2021->shape();
		$data['dataShape'] = $this->mtahun2021->dashboarddata($kode_wilayah);
		$data['dataMap'] = $this->mtahun2021->dataMap($kode_wilayah);
		$data['dataInd'] = $this->mtahun2021->dataIndividu($kode_wilayah);
		$data['dashboardGauge'] = $this->mtahun2021->graph_gauge($kode_wilayah);
		$data['dashboardjenjang'] = $this->mtahun2021->graph_jenjang($kode_wilayah);
		$data['rekapitulasipersenlegendDas'] = $this->mtahun2021->rekapitulasipersenlegend_das($kode_wilayah);

		$this->load->view('tahun_2021/home',$data);
    }
	
}