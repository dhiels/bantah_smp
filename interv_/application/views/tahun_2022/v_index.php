<?php
$didlevelwilayah = 0;
foreach ($detailwilayah->result() as $row):
    $didlevelwilayah = $row->id_level_wilayah;
endforeach;
?>

<?php //$this->load->view('home/slide');?>


<script src="<?php echo base_url();?>assets/js/highcharts.js"></script>
<script src="<?php echo base_url();?>assets/js/highcharts-3d.js"></script>


	<div class="row-fluid">
	&nbsp;
	</div>
	<div class="row-fluid">
		<div align="center" class="alert-rentangjudul" role="alert">
			<p>Dashboard</p>
		</div>
		<div class="row-fluid">
			<div class="span24">
				<div class="row-fluid">
					<?php if ($didlevelwilayah < 2) {?>
					<div class="span9"><?php $this->load->view('tahun_2022/grafik/graph_sp_wilayah');?></div>
					<div class="span15"><?php $this->load->view('tahun_2022/tabel');?></div>
					<?php }else{?>
					<div class="span24"><?php $this->load->view('tahun_2022/tabel');?></div>
					<?php }?>
				</div>
			</div>
			<div class="span1">&nbsp;</div>
			<div class="span8">
				<div class="row-fluid">
				</div>
			</div>
		</div>
	</div>
	<div class="row-fluid">
	&nbsp;
	</div>
