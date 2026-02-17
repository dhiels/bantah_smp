<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
Class Mjenis_renov  extends CI_Model
{
	function detailwilayah()
	{ 
		$kode_wilayah = $this->uri->segment(3);
		if($kode_wilayah==""){
			$kode_wilayah = '000000';
		}
		return $this->db->query("
		SELECT 
			cast(a.kode_wilayah as CHAR(6)) AS kode_wilayah,
			cast(mst_kode_wilayah as CHAR(6)) AS mst_kode_wilayah,
			coalesce(nama,'Indonesia') AS nama 
			, b.lintang, b.bujur, b.zoom
			, a.id_level_wilayah
		FROM public.ref_mst_wilayah a
		left join public.ref_shape b on left(a.kode_wilayah,6) = b.kode_wilayah and a.id_level_wilayah < 4
		WHERE expired_date IS NULL AND left(a.kode_wilayah,6) = '".$kode_wilayah."'
			and a.kode_wilayah not like '35%'
		");
	}

	function listmap()
	{ 
		$mst_kode_wilayah = $this->uri->segment(3);
		if($mst_kode_wilayah==""){
			$mst_kode_wilayah = '000000';
		}
		return $this->db->query("
		SELECT 
			cast(a.kode_wilayah as CHAR(6)) AS kode_wilayah,nama 
			, b.lintang, b.bujur, b.zoom
		FROM public.ref_mst_wilayah a
		left join public.ref_shape b on a.kode_wilayah = b.kode_wilayah
		WHERE left(mst_kode_wilayah,6) = '".$mst_kode_wilayah."'
			and expired_date is null
			and a.kode_wilayah not like '35%'		
		");
	}
	
	function shape()
	{ 
		$kode_wilayah = substr($this->uri->segment(3),0,4).'00';
		return $this->db->query("
			SELECT
				lintang,bujur,zoom 
			FROM public.ref_shape
			WHERE left(kode_wilayah,6) =
				case when right('$kode_wilayah',2) = '00' then left('$kode_wilayah',4)||'00'  -- concat_ws(left('$kode_wilayah',4),'00') 
					else '$kode_wilayah' end
			");
	}

	function dashboarddata()
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
			$query = "
						select
							*, NTILE(4)over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end desc) kuantil
							, ROW_NUMBER()over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s)) end desc) num_
							, round(case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end::numeric,2) _persen
							, round(case when _n = 0 then 0 else (100 * cast(intervensi_n as float)/_n) end::numeric,2) _persen_n
							, round(case when _s = 0 then 0 else (100 * cast(intervensi_s as float)/_s) end::numeric,2) _persen_s
						from (
								select
									left(kode_prop,6) kode_wilayah, prop wil
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
									, sum(case when status_sekolah = 1 then 1 else 0 end) _n
									, sum(case when status_sekolah = 2 then 1 else 0 end) _s
								from public.v_bantah_sekolah_intervensi_perklasifikasi 
								where kode_prop != '350000'
									and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
								group by left(kode_prop,6), prop
								)a
						";
						} 
			elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
				$query = "
						select
							*, NTILE(4)over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end desc) kuantil
							, ROW_NUMBER()over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end desc) num_
							, round(case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end::numeric,2) _persen
							, round(case when _n = 0 then 0 else (100 * cast(intervensi_n as float)/_n) end::numeric,2) _persen_n
							, round(case when _s = 0 then 0 else (100 * cast(intervensi_s as float)/_s) end::numeric,2) _persen_s
						from (
								select
									left(kode_kab,6) kode_wilayah, kab wil
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
									, sum(case when status_sekolah = 1 then 1 else 0 end) _n
									, sum(case when status_sekolah = 2 then 1 else 0 end) _s
								from public.v_bantah_sekolah_intervensi_perklasifikasi 
								where left(kode_prop,6) = '".$kode_wilayah."'
									and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
								group by left(kode_kab,6), kab
								)a
						";
						}
			elseif(substr($kode_wilayah,2,6) != '0000') {
				$query = "
						select
							*, NTILE(4)over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end desc) kuantil
							, ROW_NUMBER()over(order by case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end desc) num_
							, round(case when (_n + _s) = 0 then 0 else (100 * cast(intervensi_n+intervensi_s as float)/(_n + _s) ) end::numeric,2) _persen
							, round(case when _n = 0 then 0 else (100 * cast(intervensi_n as float)/_n) end::numeric,2) _persen_n
							, round(case when _s = 0 then 0 else (100 * cast(intervensi_s as float)/_s) end::numeric,2) _persen_s
						from (
								select
									left(kode_kec,6) kode_wilayah, kec wil
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
									, sum(case when status_sekolah = 1 then 1 else 0 end) _n
									, sum(case when status_sekolah = 2 then 1 else 0 end) _s
								from public.v_bantah_sekolah_intervensi_perklasifikasi 
								where left(kode_kab,6) = '".$kode_wilayah."'
									and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
								group by left(kode_kec,6), kec
								)a
							";
							}
							
		return $this->db->query($query);
	}

	function dataMap()
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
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
							where left(a.kode_wilayah,4)||'00' like '".$kode_wilayah."'
								and bentuk_pendidikan_id in (6,54) 
								and soft_delete = 0 
								and sekolah_id not in (select sekolah_id from public.bantah where sekolah_id is not null)
							union all
							select 
								a.sekolah_id, a.nama, a.npsn, b.nama kec ,case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah, lintang, bujur 
								,'Sudah' status_, 2 status_id
							from public.sekolah a
							join public.ref_mst_wilayah b on left(a.kode_wilayah,6) = left(b.kode_wilayah,6) and b.id_level_wilayah < 4
							where left(a.kode_wilayah,4)||'00' like '".$kode_wilayah."'
								and sekolah_id in (select sekolah_id from public.bantah where sekolah_id is not null)
							)a
					left join 
						(
							select 
								sekolah_id
								, sum(case when tahun = 2020 then 1 else 0 end) jns_1
								, sum(case when tahun = 2021 then 1 else 0 end) jns_2
								, sum(case when tahun = 2022 then 1 else 0 end) jns_3
							from public.bantah
							where left(kode_kab,4)||'00' = '".$kode_wilayah."'
							group by sekolah_id
							)b on a.sekolah_id = b.sekolah_id
					";
		return $this->db->query($query);
	}

	function dataMap2()
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		$query = "
					select 
						sekolah_id, 'Tahun '||cast(tahun as varchar(4))||' : '||jenis_detil|| case when left(jenis_detil,1) in ('0','1','2') then ' - (DAK)' else ' - (Dit. SMP)' end  jenis_
					from bantah
					where kode_kab = '".$kode_wilayah."'
					ORDER BY sekolah_id ,tahun, jenis_detil
					";
		return $this->db->query($query);
	}

	function dataMap3($sekolahID)
	{ 
		$query = "
					select 
						sekolah_id, 'Tahun '||cast(tahun as varchar(4))||' : '||jenis_detil|| case when left(jenis_detil,1) in ('0','1','2') then ' - (DAK)' else ' - (Dit. SMP)' end  jenis_
					from bantah
					where sekolah_Id = '".$sekolahID."'
					ORDER BY sekolah_id ,tahun, jenis_detil
					";
		return $this->db->query($query);
	}

	function dataIndividu()
	{
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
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
							where left(a.kode_wilayah,4)||'00' like '".$kode_wilayah."'
								and sekolah_id in (select sekolah_id from public.bantah where sekolah_id is not null)
							union all
							select 
								a.sekolah_id, a.nama, a.npsn, b.nama kec ,case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah, lintang, bujur 
								,'Belum' status_, 1 status_id
							from public.sekolah a
							join public.ref_mst_wilayah b on left(a.kode_wilayah,6) = left(b.kode_wilayah,6) and b.id_level_wilayah < 4
							where left(a.kode_wilayah,4)||'00' like '".$kode_wilayah."'
								and bentuk_pendidikan_id in (6,54) 
								and soft_delete = 0 
								and sekolah_id not in (select sekolah_id from public.bantah where sekolah_id is not null)
							)a
					left join 
						(
							select 
								sekolah_id
								, sum(case when tahun = 2020 then 1 else 0 end) jns_1
								, sum(case when tahun = 2021 then 1 else 0 end) jns_2
								, sum(case when tahun = 2022 then 1 else 0 end) jns_3
								, sum(case when left(jenis_detil,1) in ('0','1','2') then 1 else 0 end) dak
								, sum(case when left(jenis_detil,1) not in ('0','1','2') then 1 else 0 end) pus
							from public.bantah
							where left(kode_kab,4)||'00' = '".$kode_wilayah."'
							group by sekolah_id
							)b on a.sekolah_id = b.sekolah_id
							";
		return $this->db->query($query);
		
	}

	function graph_gauge()
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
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
							from public.v_bantah_sekolah_intervensi_perklasifikasi 
							where kode_prop != '350000'
								and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
							)a
					";
					}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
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
							from public.v_bantah_sekolah_intervensi_perklasifikasi 
							where left(kode_prop,6) = '".$kode_wilayah."'
								and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
							)a
					";
					}
		elseif(substr($kode_wilayah,2,6) != '0000') {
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
							from public.v_bantah_sekolah_intervensi_perklasifikasi 
							where left(kode_kab,6) = '".$kode_wilayah."'
								and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
							)a
					";
					}
		return $this->db->query($query);
	}

	function rekapitulasipersenlegend_das($kode_wilayah)
	{ 
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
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
										left(kode_prop,6) kode, prop nama
										, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
										, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
										, sum(case when status_sekolah = 1 then 1 else 0 end) _n
										, sum(case when status_sekolah = 2 then 1 else 0 end) _s
									from public.v_bantah_sekolah_intervensi_perklasifikasi 
									where left(kode_prop,6) != '350000'
										and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
									group by kode_prop, prop
									)a
							)a
					group by kuantil
					";
					}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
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
									left(kode_kab,6) kode, kab nama
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
									, sum(case when status_sekolah = 1 then 1 else 0 end) _n
									, sum(case when status_sekolah = 2 then 1 else 0 end) _s
								from public.v_bantah_sekolah_intervensi_perklasifikasi 
								where left(kode_prop,6) = '".$kode_wilayah."'
									and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
								group by kode_kab, kab
								)a
						)a
					group by kuantil
					";
					}
		elseif(substr($kode_wilayah,2,6) != '0000') {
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
									kode_kec kode, kec nama
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 1 then 1 else 0 end) intervensi_n
									, sum(case when sekolah_ter_intervensi > 0 and status_sekolah = 2 then 1 else 0 end) intervensi_s
									, sum(case when status_sekolah = 1 then 1 else 0 end) _n
									, sum(case when status_sekolah = 2 then 1 else 0 end) _s
								from public.v_bantah_sekolah_intervensi_perklasifikasi 
								where left(kode_kab,6) = '".$kode_wilayah."'
									and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
								group by kode_kec, kec
								)a
						)a
					group by kuantil
					";
					}
		return $this->db->query($query);	
	}
		
	function graph_jenjang($kode_wilayah)
	{
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
			$query = "
					select
						*, NTILE(4)over(order by case when (jml) = 0 then 0 else (100 * cast(intervensi_ as float)/jml ) end desc) kuantil
						, round(case when (jml) = 0 then 0 else (100 * cast(intervensi_ as float)/jml ) end::numeric,2) _persen
					from (
							select
								  case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah
								, sum(case when sekolah_ter_intervensi > 0 then 1 else 0 end) intervensi_
								, sum(1) jml
							from public.v_bantah_sekolah_intervensi_perklasifikasi 
							where kode_prop != '350000'
								and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
							group by case when status_sekolah = 1 then 'Negeri' else 'Swasta' end
							)a
					";
					}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
			$query = "
					select
						*, NTILE(4)over(order by case when (jml) = 0 then 0 else (100 * cast(intervensi_ as float)/jml ) end desc) kuantil
						, round(case when (jml) = 0 then 0 else (100 * cast(intervensi_ as float)/jml ) end::numeric,2) _persen
					from (
							select
								  case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah
								, sum(case when sekolah_ter_intervensi > 0 then 1 else 0 end) intervensi_
								, sum(1) jml
							from public.v_bantah_sekolah_intervensi_perklasifikasi 
							where left(kode_prop,6) = '".$kode_wilayah."'
								and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
							group by case when status_sekolah = 1 then 'Negeri' else 'Swasta' end
							)a
					";
					}
		elseif(substr($kode_wilayah,2,6) != '0000') {
			$query = "
					select
						*, NTILE(4)over(order by case when (jml) = 0 then 0 else (100 * cast(intervensi_ as float)/jml ) end desc) kuantil
						, round(case when (jml) = 0 then 0 else (100 * cast(intervensi_ as float)/jml ) end::numeric,2) _persen
					from (
							select
								  case when status_sekolah = 1 then 'Negeri' else 'Swasta' end status_sekolah
								, sum(case when sekolah_ter_intervensi > 0 then 1 else 0 end) intervensi_
								, sum(1) jml
							from public.v_bantah_sekolah_intervensi_perklasifikasi 
							where left(kode_kab,6) = left('".$kode_wilayah."',6)
								and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
							group by case when status_sekolah = 1 then 'Negeri' else 'Swasta' end
							)a
					";
					}
		return $this->db->query($query);	
	}
		
	function graph_pie($kode_wilayah)
	{
		$kode_wilayah = !empty($this->uri->segment(3)) ? $this->uri->segment(3) : '000000';
		if($kode_wilayah == '000000'){
			$query = "
					select
						count(1) jml_sekolah,
						sum(case when _pusat = 1 and _dak = 1 then 1 else 0 end) _dak_pusat
						, sum(case when _pusat = 1 and _dak = 0 then 1 else 0 end) _pusat
						, sum(case when _pusat = 0 and _dak = 1 then 1 else 0 end) _dak
						, sum(case when _pusat = 0 and _dak = 0 then 1 else 0 end) belum
					FROM v_bantah_sekolah_intervensi_perklasifikasi
					where kode_prop != '350000'
						and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
					";
					}
		elseif(substr($kode_wilayah,2,6) == '0000' && $kode_wilayah != '000000'){
			$query = "
					select
						count(1) jml_sekolah,
						sum(case when _pusat = 1 and _dak = 1 then 1 else 0 end) _dak_pusat
						, sum(case when _pusat = 1 and _dak = 0 then 1 else 0 end) _pusat
						, sum(case when _pusat = 0 and _dak = 1 then 1 else 0 end) _dak
						, sum(case when _pusat = 0 and _dak = 0 then 1 else 0 end) belum
					FROM v_bantah_sekolah_intervensi_perklasifikasi
					where left(kode_prop,6) = '".$kode_wilayah."'
						and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
					";
					}
		elseif(substr($kode_wilayah,2,6) != '0000') {
			$query = "
					select
						count(1) jml_sekolah,
						sum(case when _pusat = 1 and _dak = 1 then 1 else 0 end) _dak_pusat
						, sum(case when _pusat = 1 and _dak = 0 then 1 else 0 end) _pusat
						, sum(case when _pusat = 0 and _dak = 1 then 1 else 0 end) _dak
						, sum(case when _pusat = 0 and _dak = 0 then 1 else 0 end) belum
					FROM v_bantah_sekolah_intervensi_perklasifikasi
					where left(kode_kab,6) = left('".$kode_wilayah."',6)
						and coalesce(klasifikasi,'Renovasi Sekolah')= 'Renovasi Sekolah'
					";
					}
		return $this->db->query($query);	
	}
}
