<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class jenis_renov extends CI_Controller {

    function __construct() 
    {
        parent::__construct();

		$data = null;
		$this->load->model(array('Mjenis_renov'));
		
		$data['message'] = $this->session->flashdata('message');
		$data['message'] = $this->session->flashdata('message');

	}


    public function index() {
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['id_level_wil'] = !empty($this->uri->segment(4)) ? $this->uri->segment(4) : '1';
		$data['menu'] = 'jenis_renov';
		$data['title'] = 'Bantuan Pemerintah';
		$data['kode_wil'] = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['detailwilayah'] = $this->Mjenis_renov->detailwilayah();
		$data['listmap'] = $this->Mjenis_renov->listmap();
		$data['shape'] = $this->Mjenis_renov->shape();
		$data['dataShape'] = $this->Mjenis_renov->dashboarddata($kode_wilayah);
		$data['dataMap'] = $this->Mjenis_renov->dataMap($kode_wilayah);
		$data['dataMap2'] = $this->Mjenis_renov->dataMap2($kode_wilayah);
		$data['dataInd'] = $this->Mjenis_renov->dataIndividu($kode_wilayah);
		$data['dashboardPie'] = $this->Mjenis_renov->graph_pie($kode_wilayah);
		$data['dashboardGauge'] = $this->Mjenis_renov->graph_gauge($kode_wilayah);
		$data['dashboardjenjang'] = $this->Mjenis_renov->graph_jenjang($kode_wilayah);
		$data['rekapitulasipersenlegendDas'] = $this->Mjenis_renov->rekapitulasipersenlegend_das($kode_wilayah);
		$this->load->view('home/home',$data);
    }
	
    public function icon() {
		$this->load->view('icon/home');
    }
    
	public function detilBantuan() {
		$sekolahID = '';
		$data['dataMap3'] = $this->Mjenis_renov->dataMap3($sekolahID);
	}

}