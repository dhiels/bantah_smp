<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Auth extends CI_Controller {
	function __construct()
    {
        parent::__construct();
    }
	function index() {
		if($this->session->userdata('isLogged')) {
			if($this->session->userdata('peran_id')==4){
				redirect('tambah');
			}else if($this->session->userdata('peran_id')==3){
				redirect('tambah');
			}else{
				$this->show_login(false,'<font class="text-red">Peran Anda tidak terdaftar di dalam sistem.</font>');
			}
		} else {
			$this->show_login(false,'Silahkan Log In terlebih dahulu.');
		}
	}
	function show_login($show_error = false, $info) 
	{
		// $this->load->helper('captcha');
		// $config = array(
            // 'img_path'      => 'captcha/',
            // 'img_url'       => base_url().'captcha/',
            // 'font_path'     => 'system/fonts/texb.ttf',
            // 'img_width'     => 200,
            // 'img_height'    => 70,
			// 'expiration'    => 7200,
            // 'word_length'   => 8,
            // 'font_size'     => 18,
			// 'img_id'        => 'Imageid',
			// 'pool'          => '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',
        // );
        // $captcha = create_captcha($config);
        // $data['captchaImg'] = $captcha['image'];
		// $data['kode_captcha'] = $captcha['word'];
		
		// $insert = array(
			// 'captcha_time'  => $captcha['time'],
			// 'ip_address'    => $this->input->ip_address(),
			// 'word'          => $captcha['word']
		// );
		$data['info'] = $info;
		$this->load->view('login/index',$data);
	}
	function login() {
		$status=0;
			$this->load->model('Mlogin');
			$cek = $this->Mlogin->cek();
			foreach($cek->result() as $row):
				$status = $row->status;
			endforeach;
			if($status>0){
				$detailakun = $this->Mlogin->detailakun();
				foreach($detailakun->result() as $row):
					$pengguna_id = $row->pengguna_id;
					$username = $row->username;
					$nama = $row->nama;
					$alamat = $row->alamat;
					$no_telepon = $row->no_telepon;
					$no_hp = $row->no_hp;
					$lembaga_id = $row->lembaga_id;
					$lembaga = $row->lembaga;
					$peran = $row->peran;
					$wilayah_akses = $row->wilayah_akses;
					$subdit_id = $row->subdit_id;
					$peran_id = $row->peran_id;
				endforeach;
				$newdata = array(
					'pengguna_id'=>$pengguna_id,
					'username'=>$username,
					'nama'=>$nama,
					'alamat'=>$alamat,
					'no_telepon'=>$no_telepon,
					'no_hp'=>$no_hp,
					'lembaga_id'=>$lembaga_id,
					'lembaga'=>$lembaga,
					'peran'=>$peran,
					'wilayah_akses'=>$wilayah_akses,
					'subdit_id'=>$subdit_id,
					'peran_id'=>$peran_id,
					'isLogged'=>TRUE
				);
				$this->session->set_userdata($newdata);
				if($this->session->userdata('peran_id')==4){
					redirect('tambah');
				}else if($this->session->userdata('peran_id')==3){
					redirect('tambah');
				}else{
					$this->show_login(false,'<font class="text-red">Peran Anda tidak terdaftar di dalam sistem.</font>');
				}
			}else{
				$this->show_login(false,'<font class="text-red">Username dan Password yang dimasukkan tidak terdaftar.</font>');
			}
	}
	function logout() {
		$this->session->sess_destroy();
		redirect('home');
	}
	function ubahpassword() {
		$this->load->model('Mlogin');
		$this->load->view('login/ubahpassword/index');
	}
	function prosesubahpassword() {
		$this->load->model('Mlogin');
		$status=0;
		$cek = $this->Mlogin->cek();
		foreach($cek->result() as $row):
			$status = $row->status;
		endforeach;
		if($status>0){
			if($this->Mlogin->ubahpassword()){
				$data['alert'] = "<div class='alert alert-info'><strong>Password berhasil diubah.</div>";
			}else{
				$data['alert'] = "<div class='alert alert-danger'><strong>Password gagal diubah.</div>";
			}
		}else{
			$data['alert'] = "<div class='alert alert-danger'><strong>Password gagal diubah. Data tidak ditemukan.</div>";
		}
		$this->load->view('login/ubahpassword/index',$data);
	}
}