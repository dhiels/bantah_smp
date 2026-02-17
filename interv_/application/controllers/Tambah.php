<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Tambah extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model(array('mtambah'));
		$tokenKey = $this->session->userdata("tokenKey");
		if($this->session->userdata('isLogged')!=TRUE) {
			redirect("Auth");
		}
	}

    // function __construct() 
    // {
        // parent::__construct();

		// $data = null;
		// $this->load->model(array('mtambah'));
		// $data['message'] = $this->session->flashdata('message');
	// }


    public function index() {
		$this->load->view('tambah/index');
    }
	
	public function get_prov() {
		$json = [];
		$query = $this->mtambah->refProp($this->input->get("q"));
		$json = $query->result();		
		header('Content-Type: application/json');
		echo json_encode($json);
	}

	public function get_Kab() {
		$json = [];
		$query = $this->mtambah->refkab($this->input->get("q"),$this->input->get("r"));
		$json = $query->result();
		header('Content-Type: application/json');
		echo json_encode($json);
	}

	public function get_Sekolah() {
		$json = [];
		$query = $this->mtambah->refsekolah($this->input->get("q"),$this->input->get("r"));
		$json = $query->result();
		header('Content-Type: application/json');
		echo json_encode($json);
	}

	public function get_tahun() {
		$json = [];
		$query = $this->mtambah->reftahun();
		$json = $query->result();
		header('Content-Type: application/json');
		echo json_encode($json);
	}
	
	public function get_jenis() {
		$json = [];
		$query = $this->mtambah->refjenis($this->input->get("q"),$this->input->get("r"));
		$json = $query->result();
		header('Content-Type: application/json');
		echo json_encode($json);
	}
	
	public function get_Result() {
		$json = [];
		$input = json_decode(file_get_contents("php://input"), true);
		$query = $this->mtambah->getResult($input['sekolah_id'], $input['tahun'], $input['jenis']);
		$json = $query->result();
		header('Content-Type: application/json');
		echo json_encode($json);
	}

	public function insert_Result() {
		$json = [];
		$input = json_decode(file_get_contents("php://input"), true);
		$query = $this->mtambah->insertResult($input['npsn'], $input['nama'], $input['kode_wilayah'], $input['jenis_id'], $input['sekolah_id'], $input['tahun']);
		if ($query) {
			$json['success'] = true;
		}
		header('Content-Type: application/json');
		echo json_encode($json);
	}
}