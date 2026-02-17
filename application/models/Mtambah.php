<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
Class Mtambah extends CI_Model
{
	function refProp($r)
	{
		if (!empty($r) || $r != "") {
			$sql = "
					select
						left(kode_wilayah,6) as id, nama , nama as text
					from public.ref_mst_wilayah 
					where id_level_wilayah = 1
						and expired_date is null
						and kode_wilayah not like '35%'
						and lower(nama) LIKE '%".$r."%'
					order by nama
			";
		} else {
			$sql = "
					select
						left(kode_wilayah,6) as id, nama , nama as text
					from public.ref_mst_wilayah 
					where id_level_wilayah = 1
						and expired_date is null
						and kode_wilayah not like '35%'
					order by nama
					limit 10
			";
		}
		return $this->db->query($sql);
	}

	function refKab($q,$r)
	{
		if($q != "")
		{
			$sql = "
					select
						left(kode_wilayah,6) as id, nama , nama as text
					from public.ref_mst_wilayah 
					where id_level_wilayah = 2
						and expired_date is null
						and left(mst_kode_wilayah,6) = '".$r."'
						and lower(nama) like '%".$q."%'
					order by nama
					limit 10
					";
		}
		else	
 		{
			$sql = "
					select
						left(kode_wilayah,6) as id, nama , nama as text
					from public.ref_mst_wilayah 
					where id_level_wilayah = 2
						and expired_date is null
						and left(mst_kode_wilayah,6) = '".$r."'
					order by nama
					limit 10
					";
		}

		return $this->db->query($sql);
	}
	
	function refSekolah($q,$r)
	{
		if($q != "")
		{
			$sql = "
					select
						sekolah_id as id, nama, nama as text, npsn
					from public.sekolah
					where bentuk_pendidikan_id = 6
						and Soft_delete = 0
						and left(kode_wilayah,4)||'00' = '".$r."'
						and (lower(nama) like '%".$q."%' or npsn like '%".$q."%')
					order by status_sekolah, nama
					limit 10
					";
		}
		else	
 		{
			$sql = "
					select
						sekolah_id as id, nama, nama as text, npsn
					from public.sekolah
					where bentuk_pendidikan_id = 6
						and Soft_delete = 0
						and left(kode_wilayah,4)||'00' = '".$r."'
					order by status_sekolah, nama
					limit 10
					";
		}

		return $this->db->query($sql);
	}
	function reftahun()
	{
		$sql = "
				select
					distinct tahun as id, 'Tahun '||cast(tahun as varchar) as text, 'Tahun '||cast(tahun as varchar) as nama
				from public.ref_intervensi 
				";
		return $this->db->query($sql);
	}
	
	function refjenis($q,$r)
	{
		if($q != "")
		{
			$sql = "
					select 
						jenis_intervensi_id as id, jenis_intervensi as nama, jenis_intervensi as text
					from public.ref_intervensi 
					where tahun = ".$r."
						and jenis_intervensi like '%".$q."%'
			";
		} else {
			$sql = "
					select 
						jenis_intervensi_id as id, jenis_intervensi as nama, jenis_intervensi as text
					from public.ref_intervensi 
					where tahun = ".$r."
			";
		}
		return $this->db->query($sql);
	}
	
	function getResult($sekolahID,$tahunID,$jenisID)
	{
		$sql = "
				select 
					0 no_, npsn, '' prop, '' kab, nama, ''region, '' jenis, npsn npsn_valid, null prop_valid, null kab_valid, kode_wilayah, $jenisID jenis_id, sekolah_id, null jenis_lemb, $tahunID tahun
					, (select jenis_intervensi from public.ref_intervensi where jenis_intervensi_id = $jenisID) jenis_x
				from sekolah a
				where sekolah_id = '$sekolahID'
				and not exists (
				select
					1
				from public.intervensi_2021 a1
				where a1.tahun = $tahunID
					and a1.jenis_intervensi_id = $jenisID
					and a1.sekolah_id =  '$sekolahID'
					and a.sekolah_id = a1.sekolah_id)
				";
		return $this->db->query($sql);
	}

	function insertResult($npsn, $nama, $kode_wilayah, $jenis_id, $sekolah_id, $tahun)
	{
		$dateT = time(); //'2022-02-22 16:21:53.850';
		$t = date("Y-m-d H:i:s",$dateT);
		$updater = $this->session->userdata('username');

		$sql =  "
			--declare dateT TIMESTAMP := now();
			insert into intervensi_2021 (npsn, sekolah, npsn_valid, kode_wilayah, jenis_intervensi_id, sekolah_id, tahun, create_date, last_update, updater_id)
			values ('$npsn', '$nama', '$npsn', '$kode_wilayah', $jenis_id, '$sekolah_id', $tahun, '$t', '$t', '$updater')
		";
		return $this->db->query($sql);
	}
}
