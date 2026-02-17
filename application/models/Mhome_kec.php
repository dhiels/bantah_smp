<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
Class Mhome  extends CI_Model
{
	function detailwilayah()
	{ 
		$kode_wilayah = $this->uri->segment(3);
		if($kode_wilayah==""){
			$qTemp = "WHERE expired_date IS NULL AND left(a.kode_wilayah,6) = '000000'";
		}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
			$qTemp = "WHERE expired_date IS NULL AND left(a.kode_wilayah,2) = left('".$kode_wilayah."',2) and a.id_level_wilayah < 3";
		}
		elseif(substr($kode_wilayah,2,6) != '0000' && substr($kode_wilayah,4,6) == '00'){
			$qTemp = "WHERE expired_date IS NULL AND left(a.kode_wilayah,4) = left('".$kode_wilayah."',4) and a.id_level_wilayah < 4";
		}
		elseif(substr($kode_wilayah,4,6) != '00'){
			$qTemp = "WHERE expired_date IS NULL AND left(a.kode_wilayah,6) = left('".$kode_wilayah."',4)||'00' and a.id_level_wilayah < 4";
		}
		$query = "
				SELECT 
					cast(a.kode_wilayah as CHAR(6)) AS kode_wilayah,
					cast(mst_kode_wilayah as CHAR(6)) AS mst_kode_wilayah,
					coalesce(nama,'Indonesia') AS nama 
					, b.lintang, b.bujur, b.zoom
					, a.id_level_wilayah
				FROM public.ref_mst_wilayah a
				left join public.ref_shape b on left(a.kode_wilayah,6) = b.kode_wilayah
					".$qTemp."
					and a.kode_wilayah not like '35%'
				";
		return $this->db->query($query);
	}

	function listmap()
	{ 
		$mst_kode_wilayah = $this->uri->segment(3);
		if($mst_kode_wilayah==""){
			$qTemp = "WHERE left(mst_kode_wilayah,6) = '000000'";
		}
		elseif(substr($mst_kode_wilayah,4,6) != "00" ){
			$qTemp = "WHERE left(mst_kode_wilayah,6) = left('".$mst_kode_wilayah."',4)||'00'";
		}
		else {
			$qTemp = "WHERE left(mst_kode_wilayah,6) = left('".$mst_kode_wilayah."',4)||'00'";
		}
			$query = "
						SELECT 
							cast(a.kode_wilayah as CHAR(6)) AS kode_wilayah,nama 
							, b.lintang, b.bujur, b.zoom
						FROM public.ref_mst_wilayah a
						left join public.ref_shape b on a.kode_wilayah = b.kode_wilayah
						".$qTemp."
							and expired_date is null
							and a.kode_wilayah not like '35%'		
						";
		return $this->db->query($query);
	}
	
	function shape()
	{ 
		$kode_wilayah = substr($this->uri->segment(3),0,4).'00';
		return $this->db->query("
			SELECT
				lintang,bujur,zoom 
			FROM public.ref_shape
			WHERE left(kode_wilayah,6) =
				case when right('$kode_wilayah',2) = '00' then left('$kode_wilayah',4)||'00' 
					when right('$kode_wilayah',2) != '00' then left('$kode_wilayah',4)||'00' 
					else '$kode_wilayah' end
			");
	}

	function dashboarddata()
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
			$qTemp  = "where kode_prop != '350000' group by left(kode_prop,6), prop";
			$qTemp1 = "left(kode_prop,6) kode_wilayah, prop wil";
		}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
			$qTemp  = "where left(kode_prop,6) = '".$kode_wilayah."' group by left(kode_kab,6), kab";
			$qTemp1 = "left(kode_kab,6) kode_wilayah, kab wil";
		}
		elseif(substr($kode_wilayah,4,6) == '00' && substr($kode_wilayah,2,6) != '0000' ) {
			$qTemp  = "where left(kode_kab,6) = '".$kode_wilayah."' group by left(kode_kec,6), kec";
			$qTemp1 = "left(kode_kec,6) kode_wilayah, kec wil";
		}
		elseif(substr($kode_wilayah,4,6) != '00'){
			$qTemp  = "where left(kode_kec,6) = '".$kode_wilayah."' group by left(kode_kec,6), kec";
			$qTemp1 = "left(kode_kec,6) kode_wilayah, kec wil";
		}
			$query = "
						select
							*, NTILE(4)over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end desc) kuantil
							, ROW_NUMBER()over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s)) end desc) num_
							, round(case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end::numeric,2) _persen
							, round(case when _n = 0 then 0 else (100 * cast(intervensi_n as float)/_n) end::numeric,2) _persen_n
							, round(case when _s = 0 then 0 else (100 * cast(intervensi_s as float)/_s) end::numeric,2) _persen_s
						from (
								select
									".$qTemp1."
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
									, sum(case when status_sekolah = 1 then 1 else 0 end) _n
									, sum(case when status_sekolah = 2 then 1 else 0 end) _s
									, sum(case when COALESCE(bangun_rl,0) > 0 then 1 else 0 end)bangun_rl
									, sum(COALESCE(bangun_rl,0))bangun_rl_jml
									, sum(case when COALESCE(bangun_rb,0) > 0 then 1 else 0 end)bangun_rb
									, sum(COALESCE(bangun_rb,0))bangun_rb_jml
									, sum(case when COALESCE(rehab_rl,0) > 0 then 1 else 0 end)rehab_rl
									, sum(COALESCE(rehab_rl,0))rehab_rl_jml
									, sum(case when COALESCE(rehab_rb,0) > 0 then 1 else 0 end)rehab_rb
									, sum(COALESCE(rehab_rb,0))rehab_rb_jml
									, sum(case when COALESCE(latkom,0) > 0 then 1 else 0 end)latkom
									, sum(COALESCE(latkom,0))latkom_jml
									, sum(case when COALESCE(latdik,0) > 0 then 1 else 0 end)latdik
									, sum(COALESCE(latdik,0))latdik_jml
									, sum(case when COALESCE(buku,0) > 0 then 1 else 0 end)buku
									, sum(COALESCE(buku,0))buku_jml
									, sum(case when COALESCE(blockgrant,0) > 0 then 1 else 0 end)blockgrant
									, sum(COALESCE(blockgrant,0))blockgrant_jml
									, sum(case when COALESCE(renov,0) > 0 then 1 else 0 end)renov
									, sum(COALESCE(renov,0))renov_jml
								from public.v_bantah_sekolah_intervensi a
								left join (
											select 
												sekolah_id,
												sum(case when klasifikasi = 'Bantuan Pembangunan Ruang Penunjang Lainnya'	then 1 else 0 end) bangun_rl,
												sum(case when klasifikasi = 'Bantuan Pembangunan Ruang Belajar'				then 1 else 0 end) bangun_rb,
												sum(case when klasifikasi = 'Bantuan Rehabilitasi Ruang Penunjang Lainnya'	then 1 else 0 end) rehab_rl,
												sum(case when klasifikasi = 'Bantuan Rehabilitasi Ruang Belajar'			then 1 else 0 end) rehab_rb,
												sum(case when klasifikasi = 'Bantuan Peralatan Komputer'					then 1 else 0 end) latkom,
												sum(case when klasifikasi = 'Bantuan Peralatan Pendidikan'					then 1 else 0 end) latdik,
												sum(case when klasifikasi = 'Bantuan Buku Literasi'							then 1 else 0 end) buku, 
												sum(case when klasifikasi = 'Bantuan Peningkatan Mutu - Blockgrant'			then 1 else 0 end) blockgrant,
												sum(case when klasifikasi = 'Renovasi Sekolah'								then 1 else 0 end) renov
											from bantah
											where tahun in (2020,2021,2022)
											group by sekolah_id
											) b on a.sekolah_id = b.sekolah_id
								".$qTemp."
								)a
						";

		return $this->db->query($query);
	}

	function dataMap()
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if(substr($kode_wilayah,4,6) == '00' && substr($kode_wilayah,2,6) != '0000' ) {
			$qTemp  = "where left(a.kode_wilayah,4)||'00' like '".$kode_wilayah."'";
			$qTemp1 = "where left(kode_wilayah,4)||'00' = '".$kode_wilayah."'";
		}
		elseif(substr($kode_wilayah,4,6) != '00'){
			$qTemp  = "where left(a.kode_wilayah,6) like '".$kode_wilayah."'";
			$qTemp1 = "where left(kode_wilayah,6) = '".$kode_wilayah."'";
		}
		$query = "
					select
						a.sekolah_id, a.nama, a.npsn, a.kec, a.status_sekolah, a.lintang, a.bujur, status_
						, case 
							when status_sekolah = 'Negeri' and status_id = 1 then 1
							when status_sekolah = 'Negeri' and status_id = 2 then 2
							when status_sekolah = 'Swasta' and status_id = 1 then 3
							when status_sekolah = 'Swasta' and status_id = 2 then 4 end status_id
						, case when b.jns_1 > 0 then 1 else 0 end jns_1
						, case when b.jns_2 > 0 then 1 else 0 end jns_2
						, case when b.jns_3 > 0 then 1 else 0 end jns_3
						, 0 jns_4
					from (
							select 
								a.sekolah_id, a.nama, a.npsn, b.nama kec ,case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah, lintang, bujur 
								,'Belum' status_, 1 status_id
							from public.sekolah a
							join public.ref_mst_wilayah b on left(a.kode_wilayah,6) = left(b.kode_wilayah,6) and b.id_level_wilayah < 4
							".$qTemp."
								and bentuk_pendidikan_id in (6,54) 
								and soft_delete = 0 
								and sekolah_id not in (select sekolah_id from public.bantah where sekolah_id is not null)
							union all
							select 
								a.sekolah_id, a.nama, a.npsn, b.nama kec ,case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah, lintang, bujur 
								,'Sudah' status_, 2 status_id
							from public.sekolah a
							join public.ref_mst_wilayah b on left(a.kode_wilayah,6) = left(b.kode_wilayah,6) and b.id_level_wilayah < 4
							".$qTemp."
								and sekolah_id in (select sekolah_id from public.bantah where sekolah_id is not null)
							)a
					left join 
						(
							select 
								a.sekolah_id
								, sum(case when tahun = 2020 then 1 else 0 end) jns_1
								, sum(case when tahun = 2021 then 1 else 0 end) jns_2
								, sum(case when tahun = 2022 then 1 else 0 end) jns_3
							from public.bantah a
							left join public.sekolah b on a.sekolah_id =  b.sekolah_id
							".$qTemp1."
							group by a.sekolah_id
							)b on a.sekolah_id = b.sekolah_id
					";
		return $this->db->query($query);
	}

	function dataMap2()
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if(substr($kode_wilayah,4,6) == '00' && substr($kode_wilayah,2,6) != '0000' ) {
			$qTemp  = "where left(a.kode_wilayah,4)||'00' like '".$kode_wilayah."'";
			$qTemp1 = "where left(kode_wilayah,4)||'00' = '".$kode_wilayah."'";
		}
		elseif(substr($kode_wilayah,4,6) != '00'){
			$qTemp  = "where left(a.kode_wilayah,6) like '".$kode_wilayah."'";
			$qTemp1 = "where left(kode_wilayah,6) = '".$kode_wilayah."'";
		}
		$query = "
					select 
						a.sekolah_id, 'Tahun '||cast(tahun as varchar(4))||' : '||jenis_detil|| case when left(jenis_detil,1) in ('0','1','2') then ' - (DAK)' else ' - (Dit. SMP)' end  jenis_
					from public.bantah a
					left join public.sekolah b on a.sekolah_id =  b.sekolah_id
					".$qTemp1."
					--ORDER BY sekolah_id ,tahun, jenis_detil
					";
		return $this->db->query($query);
	}

	function dataIndividu()
	{
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if(substr($kode_wilayah,4,6) == '00' && substr($kode_wilayah,2,6) != '0000' ) {
			$qTemp  = "where left(a.kode_wilayah,4)||'00' like '".$kode_wilayah."'";
			$qTemp1 = "where left(kode_wilayah,4)||'00' = '".$kode_wilayah."'";
		}
		elseif(substr($kode_wilayah,4,6) != '00'){
			$qTemp  = "where left(a.kode_wilayah,6) like '".$kode_wilayah."'";
			$qTemp1 = "where left(kode_wilayah,6) = '".$kode_wilayah."'";
		}
		$query = "
					select
						a.sekolah_id, nama, npsn, kec, status_sekolah, ROW_NUMBER()over(order by status_id desc, kec, status_sekolah, nama) rn_
						, coalesce(jns_1,0) AS jns_1
						, coalesce(jns_2,0) AS jns_2
						, coalesce(jns_3,0) AS jns_3
						, coalesce(dak,0) AS dak
						, coalesce(pus,0) AS pusat
					from (
							select 
								a.sekolah_id, a.nama, a.npsn, b.nama kec ,case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah, lintang, bujur 
								,'Sudah' status_, 2 status_id
							from public.sekolah a
							join public.ref_mst_wilayah b on left(a.kode_wilayah,6) = left(b.kode_wilayah,6) and b.id_level_wilayah < 4
							".$qTemp."
								and sekolah_id in (select sekolah_id from public.bantah where sekolah_id is not null)
							union all
							select 
								a.sekolah_id, a.nama, a.npsn, b.nama kec ,case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah, lintang, bujur 
								,'Belum' status_, 1 status_id
							from public.sekolah a
							join public.ref_mst_wilayah b on left(a.kode_wilayah,6) = left(b.kode_wilayah,6) and b.id_level_wilayah < 4
							".$qTemp."
								and bentuk_pendidikan_id in (6,54) 
								and soft_delete = 0 
								and sekolah_id not in (select sekolah_id from public.bantah where sekolah_id is not null)
							)a
					left join 
						(
							select 
								a.sekolah_id
								, sum(case when tahun = 2020 then 1 else 0 end) jns_1
								, sum(case when tahun = 2021 then 1 else 0 end) jns_2
								, sum(case when tahun = 2022 then 1 else 0 end) jns_3
								, sum(case when left(jenis_detil,1) in ('0','1','2') then 1 else 0 end) dak
								, sum(case when left(jenis_detil,1) not in ('0','1','2') then 1 else 0 end) pus
							from public.bantah a
							left join public.sekolah b on a.sekolah_id =  b.sekolah_id
							".$qTemp1."
							group by a.sekolah_id
							)b on a.sekolah_id = b.sekolah_id
							";
		return $this->db->query($query);
		
	}

	function graph_gauge()
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
			$qTemp = "where kode_prop != '350000'";
		}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
			$qTemp = "where left(kode_prop,6) = '".$kode_wilayah."'";
		}
		elseif(substr($kode_wilayah,2,6) != '0000' && substr($kode_wilayah,4,6) == '00') {
			$qTemp = "where left(kode_kab,6) = '".$kode_wilayah."'";
		}
		elseif(substr($kode_wilayah,4,6) != '00') {
			$qTemp = "where left(kode_kec,6) = '".$kode_wilayah."'";
		}
			$query = "
					select
						*, NTILE(4)over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end desc) kuantil
						, round(case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end::numeric,2) _persen
						, round(case when _n = 0 then 0 else (100 * cast(intervensi_n as float)/_n) end::numeric,2) _persen_n
						, round(case when _s = 0 then 0 else (100 * cast(intervensi_s as float)/_s) end::numeric,2) _persen_s
					from (
							select
										
								  sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
								, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
								, sum(case when status_sekolah = 1 then 1 else 0 end) _n
								, sum(case when status_sekolah = 2 then 1 else 0 end) _s
							from public.v_bantah_sekolah_intervensi 
							".$qTemp."
							)a
					";

		return $this->db->query($query);
	}

	function rekapitulasipersenlegend_das($kode_wilayah)
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
			$qTemp  = "left(kode_prop,6) kode, prop nama";
			$qTemp1 = "where left(kode_prop,6) != '350000' group by kode_prop, prop";
		}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
			$qTemp  = "left(kode_kab,6) kode, kab nama";
			$qTemp1 = "where left(kode_prop,6) = '".$kode_wilayah."' group by kode_kab, kab";
		}
		elseif(substr($kode_wilayah,4,6) == '00' && substr($kode_wilayah,2,6) != '0000'){
			$qTemp  = "kode_kec kode, kec nama";
			$qTemp1 = "where left(kode_kab,6) = '".$kode_wilayah."' group by kode_kec, kec";
		}
		elseif(substr($kode_wilayah,4,6) != '00'){
			$qTemp  = "kode_kec kode, kec nama";
			$qTemp1 = "where left(kode_kec,6) = '".$kode_wilayah."' group by kode_kec, kec";
		}
			$query = "
					select
						kuantil, max(_persen)max_, min(_persen) min_
					from (
							select
								*, NTILE(4)over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end desc) kuantil
								, case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end _persen
								, case when _n = 0 then 0 else (100 * cast(intervensi_n as float)/_n) end _persen_n
								, case when _s = 0 then 0 else (100 * cast(intervensi_s as float)/_s) end _persen_s
							from (
									select
										".$qTemp."
										, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
										, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
										, sum(case when status_sekolah = 1 then 1 else 0 end) _n
										, sum(case when status_sekolah = 2 then 1 else 0 end) _s
									from public.v_bantah_sekolah_intervensi 
									".$qTemp1."
									)a
							)a
					group by kuantil
					";
		return $this->db->query($query);	
	}
		
	function graph_jenjang($kode_wilayah)
	{
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
			$qTemp = "where kode_prop != '350000'";
		}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
			$qTemp = "where left(kode_prop,6) = '".$kode_wilayah."'";
		}
		elseif(substr($kode_wilayah,4,6) == '00' && substr($kode_wilayah,2,6) != '0000') {
			$qTemp = "where left(kode_kab,6) = left('".$kode_wilayah."',6)";
		}
		elseif(substr($kode_wilayah,4,6) != '00') {
			$qTemp = "where left(kode_kec,6) = left('".$kode_wilayah."',6)";
		}
			$query = "
					select
						*, NTILE(4)over(order by case when (jml) = 0 then 0 else (100 * cast(intervensi_ as float)/jml ) end desc) kuantil
						, round(case when (jml) = 0 then 0 else (100 * cast(intervensi_ as float)/jml ) end::numeric,2) _persen
					from (
							select
								  case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah
								, sum(case when sekolah_ter_intervensi > 0 then 1 else 0 end) intervensi_
								, sum(1) jml
							from public.v_bantah_sekolah_intervensi 
							".$qTemp."
							group by case when status_sekolah = 1 then 'Negeri' else 'Swasta' end
							)a
					";
		return $this->db->query($query);	
	}
		
	function graph_pie($kode_wilayah)
	{
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
			$qTemp = "where kode_prop != '350000'";
		}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
			$qTemp = "where left(kode_prop,6) = '".$kode_wilayah."'";
		}
		elseif(substr($kode_wilayah,2,6) != '0000' && substr($kode_wilayah,4,6) == '00') {
			$qTemp = "where left(kode_kab,6) = left('".$kode_wilayah."',6)";
		}
		elseif(substr($kode_wilayah,4,6) != '00') {
			$qTemp = "where left(kode_kec,6) = left('".$kode_wilayah."',6)";
		}
			$query = "
					select
						count(1) jml_sekolah,
						sum(case when _pusat = 1 and _dak = 1 then 1 else 0 end) _dak_pusat
						, sum(case when _pusat = 1 and _dak = 0 then 1 else 0 end) _pusat
						, sum(case when _pusat = 0 and _dak = 1 then 1 else 0 end) _dak
						, sum(case when _pusat = 0 and _dak = 0 then 1 else 0 end) belum
					FROM v_bantah_sekolah_intervensi
					".$qTemp."";
		
		return $this->db->query($query);	
	}
}
