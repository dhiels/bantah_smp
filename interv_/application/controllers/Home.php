<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller {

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
		$data['title'] = 'Program Intervensi';
		$data['kode_wil'] = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$data['detailwilayah'] = $this->mhome->detailwilayah();
		$data['listmap'] = $this->mhome->listmap();
		$data['shape'] = $this->mhome->shape();
		$data['dataShape'] = $this->mhome->dashboarddata($kode_wilayah);
		$data['dataMap'] = $this->mhome->dataMap($kode_wilayah);
		$data['dataInd'] = $this->mhome->dataIndividu($kode_wilayah);
		// $data['dataShape_men'] = $this->mhome->dashboarddata_men($kode_wilayah);
		// $data['dataShape_das'] = $this->mhome->dashboarddata_das($kode_wilayah);
		$data['dashboardGauge'] = $this->mhome->graph_gauge($kode_wilayah);
		$data['dashboardjenjang'] = $this->mhome->graph_jenjang($kode_wilayah);
		$data['rekapitulasipersenlegendDas'] = $this->mhome->rekapitulasipersenlegend_das($kode_wilayah);
		// $data['rekapitulasipersenlegendMen'] = $this->mhome->rekapitulasipersenlegend_men($kode_wilayah);

		
		// $tmp1;
		// echo $kode_wilayah. "<br />";
		// echo substr($kode_wilayah,2,6). "<br />";
		// $tmp2 = substr($kode_wilayah,2,6);
		// if($kode_wilayah=="000000"){
				// echo "level nasional". "<br />";
			// } elseif(substr($kode_wilayah,2,6)=="0000" && $kode_wilayah <> "000000"){
				// echo "level propinsi". "<br />";
			// } elseif(substr($kode_wilayah,2,6)!="0000"){ 
				// echo "level kabupaten". "<br />";
			// } else {
				// echo "lainnya". "<br />";
			// }
		// echo $tmp2. "<br />";
		
		// foreach($data['dataShape']->result() as $dataList){
			// $tmp1[$dataList->kode_wilayah] = $this->mhome->dashboarddata($dataList->kode_wilayah)->result();
			// echo $dataList->kode_wilayah . "<br />";
			// print_r($tmp1[$dataList->kode_wilayah]);
			// echo "<br /><br /><br />";
		// }
		// die();

		$this->load->view('home/home',$data);
    }
	
    public function icon() {
		$this->load->view('icon/home');
    }

}