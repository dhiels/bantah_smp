<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Tahun2020 extends CI_Controller {

    function __construct() 
    {
        parent::__construct();

		$data = null;
		$this->load->model(array('mtahun2020'));
		
		$data['message'] = $this->session->flashdata('message');
		$data['message'] = $this->session->flashdata('message');

	}


    public function index() {
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['id_level_wil'] = !empty($this->uri->segment(4)) ? $this->uri->segment(4) : '1';
		$data['menu'] = 'home';
		$data['title'] = 'Program Intervensi';
		$data['kode_wil'] = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['detailwilayah'] = $this->mtahun2020->detailwilayah();
		$data['listmap'] = $this->mtahun2020->listmap();
		$data['shape'] = $this->mtahun2020->shape();
		$data['dataShape'] = $this->mtahun2020->dashboarddata($kode_wilayah);
		$data['dataMap'] = $this->mtahun2020->dataMap($kode_wilayah);
		$data['dataInd'] = $this->mtahun2020->dataIndividu($kode_wilayah);
		$data['dashboardGauge'] = $this->mtahun2020->graph_gauge($kode_wilayah);
		$data['dashboardjenjang'] = $this->mtahun2020->graph_jenjang($kode_wilayah);
		$data['rekapitulasipersenlegendDas'] = $this->mtahun2020->rekapitulasipersenlegend_das($kode_wilayah);

		$this->load->view('tahun_2020/home',$data);
    }
	
}