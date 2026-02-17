<?php foreach($detailwilayah->result() as $row):
	$id_level_wilayah = $row->id_level_wilayah;
	$mst_kode_wilayah = $row->mst_kode_wilayah;
	$nama = $row->nama;
endforeach;?>

<script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
<!--
  <link rel="stylesheet" href="<?php echo base_url()?>assets/top/plugins/datatables/dataTables.bootstrap.css">
  <script src="<?php echo base_url();?>assets/top/plugins/datatables/dataTables.bootstrap.min.js"></script>

  <link rel="stylesheet" href="<?php echo base_url()?>assets/top/plugins/datatables/jquery.dataTables.min.css">
  <script src="<?php echo base_url();?>assets/top/plugins/datatables/jquery.dataTables.min.js"></script>
-->

<script type="text/javascript"> 
    $(document).ready(function () {
        $('#tabel').DataTable({
			paging: true,
			lengthChange: true,
			searching: true,
			ordering: true,
			info: true,
			autoWidth: true,
			iDisplayLength: 10,
			aLengthMenu: [[10, 25, -1], [10, 25, "All"]],
            dom: 'Bfrtip',
            buttons: [ 'excel', 'pdf', 'print']
        });
    });



</script>

<?php if($id_level_wilayah<2){?>
	<table id="tabel" class="table table-bordered table-striped">
		<thead class="bg-blue">
			<tr>
				<th rowspan="3" class="text-center">No.</th>
				<th rowspan="3" class="text-center">Wilayah</th>
				<th colspan="6" class="text-center">Menurut Status Sekolah</th>
				<th rowspan="3" class="text-center">Jumlah N+S</th>
				<th rowspan="3" class="text-center">Total Intervensi</th>
				<th rowspan="3" class="text-center">Total Persen</th>
			</tr>
			<tr>
				<th colspan="3" class="text-center">Negeri</th>
				<th colspan="3" class="text-center">Swasta</th>
			</tr>
			<tr>
				<th class="text-center">Jumlah Sekolah</th>
				<th class="text-center">Ter-Inetervensi</th>
				<th class="text-center">Persen</th>
				<th class="text-center">Jumlah Sekolah</th>
				<th class="text-center">Ter-Inetervensi</th>
				<th class="text-center">Persen</th>
			</tr>
		</thead>
		<tbody>
			<?php 
				$g_gol_1_n=0;$g_gol_2_n=0;
				$g_gol_3_n=0;$g_gol_4_n=0;
				$g_gol_yay_n=0;$g_gol_bpns_n=0;
				$g_jumlah_n=0;$g_usia_41_45_p_n=0;
				$g_usia_46_50_l_n=0;$g_usia_46_50_p_n=0;
				$g_usia_51_55_l_n=0;$g_usia_51_55_p_n=0;
				$g_usia_56_00_l_n=0;$g_usia_56_00_p_n=0;

				$g_gol_1_s=0;$g_gol_2_s=0;
				$g_gol_3_s=0;$g_gol_4_s=0;
				$g_gol_yay_s=0;$g_gol_bpns_s=0;
				$g_jumlah_s=0;$g_usia_41_45_p_s=0;
				$g_usia_46_50_l_s=0;$g_usia_46_50_p_s=0;
				$g_usia_51_55_l_s=0;$g_usia_51_55_p_s=0;
				$g_usia_56_00_l_s=0;$g_usia_56_00_p_s=0;

				$pr=0;

			foreach($dataShape->result() as $row):?>
			<tr>
				<th class="text-right"><?php echo $row->num_;?></th>
				<td class="text-left"><a href="<?php echo base_url();?>tahun2022/index/<?php echo $row->kode_wilayah;?>"><?php echo $row->wil;?></a></td>
				<th class="text-right"><?php echo number_format($row->_n);?></th>
				<th class="text-right"><?php echo number_format($row->intervensi_n);?></th>
				<th class="text-right"><?php echo number_format($row->_persen_n,2);?></th>

				<th class="text-right"><?php echo number_format($row->_s);?></th>
				<th class="text-right"><?php echo number_format($row->intervensi_s);?></th>
				<th class="text-right"><?php echo number_format($row->_persen_s,2);?></th>

				<th class="text-right 
						<?php if($row->kuantil == 4){?><?php echo "bg-green";?><?php }
								else if($row->kuantil == 3){?><?php echo "bg-light-blue";?><?php }
								else if($row->kuantil == 2){?><?php echo "bg-yellow";?><?php }
								else{?><?php echo "bg-red";?><?php }?>">
							<?php echo number_format($row->_n+$row->_s);?>
				</th>
				<th class="text-right 
						<?php if($row->kuantil == 4){?><?php echo "bg-green";?><?php }
								else if($row->kuantil == 3){?><?php echo "bg-light-blue";?><?php }
								else if($row->kuantil == 2){?><?php echo "bg-yellow";?><?php }
								else{?><?php echo "bg-red";?><?php }?>">
							<?php echo number_format($row->intervensi_n+$row->intervensi_s);?>
				</th>
				<th class="text-right 
						<?php if($row->kuantil == 4){?><?php echo "bg-green";?><?php }
								else if($row->kuantil == 3){?><?php echo "bg-light-blue";?><?php }
								else if($row->kuantil == 2){?><?php echo "bg-yellow";?><?php }
								else{?><?php echo "bg-red";?><?php }?>">
						<?php echo number_format($row->_persen,2);?>
				</th>

											
			</tr>
			<?php 
				$g_gol_1_n=$g_gol_1_n+$row->_n;
				$g_gol_2_n=$g_gol_2_n+$row->intervensi_n;

				$g_gol_1_s=$g_gol_1_s+$row->_s;
				$g_gol_2_s=$g_gol_2_s+$row->intervensi_s;

				$g_gol_3_n=$g_gol_3_n+$row->_n+$row->_s;
				$g_gol_3_s=$g_gol_3_s+$row->intervensi_n+$row->intervensi_s;

				endforeach;
			?>
		</tbody>
		<tfoot>
			<tr class="bg-gray">
				<th class="text-center"></th>
				<th class="text-center">Jumlah</th>
				<th class="text-right"><?php echo number_format($g_gol_1_n);?></th>
				<th class="text-right"><?php echo number_format($g_gol_2_n);?></th>
				<th class="text-right"></th>
				<th class="text-right"><?php echo number_format($g_gol_1_s);?></th>
				<th class="text-right"><?php echo number_format($g_gol_2_s);?></th>
				<th class="text-right"></th>

				<th class="text-right"><?php echo number_format($g_gol_3_n);?></th>
				<th class="text-right"><?php echo number_format($g_gol_3_s);?></th>
				<th class="text-right"></th>
			</tr>
		</tfoot>
	</table>
<?php } else { ?>
	<table id="tabel" class="table table-bordered table-striped">
		<thead class="bg-blue">
			<tr>
				<th class="text-center">No</th>
				<th class="text-center">NPSN</th>
				<th class="text-center">Nama</th>
				<th class="text-center">Status</th>
				<th class="text-center">Kecamatan</th>
				<th class="text-center">Supervisi<br>Klinis</th>
				<th class="text-center">Lokakarya<br>Praktik Baik</th>
				<th class="text-center">Sosialisasi<br>Kurikulum Merdeka</th>
				<th class="text-center">Bimtek<br>Kurikulum Merdeka</th>
				<th class="text-center">Pendampingan<br>Implementasi<br>Kurikulum Merdeka</th>
				<th class="text-center">Bimtek Peningkatan<br>Kualitas Pembelajaran</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($dataInd->result() as $row2): ?>
				<tr>
					<th><?php echo $row2->rn_;?></th>
					<th><a href="<?php echo base_url();?>home/profil/<?php echo $row2->sekolah_id;?>" target="_blank"><?php echo $row2->npsn;?></a></th>
					<td class="text-left"><?php echo $row2->nama;?></td>
					<th><?php echo $row2->status_sekolah;?></th>
					<td class="text-left"><?php echo $row2->kec;?></td>
					<th><?php $row2->jns_1;?><?php if($row2->jns_1==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></th>
					<td><?php $row2->jns_2;?><?php if($row2->jns_2==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></td>
					<th><?php $row2->jns_3;?><?php if($row2->jns_3==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></th>
					<th><?php $row2->jns_4;?><?php if($row2->jns_4==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></th>
					<th><?php $row2->jns_5;?><?php if($row2->jns_5==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></th>
					<th><?php $row2->jns_6;?><?php if($row2->jns_6==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></th>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php } ?>
