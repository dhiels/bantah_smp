<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
Class MLogin extends CI_Model
{
	function cek(){
		$username = $this->input->post('username', TRUE);
		$password = $this->input->post('password', TRUE);
		$peran_id = 3;
		return $this->db->query("
								SELECT 
									COUNT(1) AS status 
								FROM pengguna a
								WHERE a.username = '$username' 
									AND a.password = SUBSTRING(encode(digest((E'$password')::bytea, 'sha1'), 'hex'), 1, 32)
								");
	}
	function detailakun(){
		$username = $this->input->post('username', TRUE);
		$password = $this->input->post('password', TRUE);
		$peran_id = 3;
		$sql = "
				SELECT 
					username pengguna_id,a.username,a.nama
					,'' alamat, '' no_telepon, '' no_hp,''lembaga_id,'' lembaga,'' peran, '' wilayah_akses, '' subdit_id, 3 peran_id
				FROM pengguna a
				WHERE a.username = '$username' 
					AND a.password = SUBSTRING(encode(digest((E'$password')::bytea, 'sha1'), 'hex'), 1, 32)
				";
		return $this->db->query($sql);
	}
	function ubahpassword(){
		$pengguna_id = $this->input->post('pengguna_id', TRUE);
		$passwordbaru = $this->input->post('passwordbaru', TRUE);
		$data = array(
			'password' => md5($passwordbaru),
			'last_update' => date("Y/m/d"),
			'updater_id' => $pengguna_id
		);
		$this->db->where(array('pengguna_id' => $pengguna_id, 'soft_delete' => 0));
		return $this->db->update('pengguna', $data);
	}
}