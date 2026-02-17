<script src="<?php echo base_url();?>assets/adminlte/plugins/dataTables/jszip.min.js"></script>
<script src="<?php echo base_url();?>assets/adminlte/plugins/dataTables/pdfmake.min.js"></script>
<script src="<?php echo base_url();?>assets/adminlte/plugins/dataTables/vfs_fonts.js"></script>
<script src="<?php echo base_url();?>assets/adminlte/plugins/dataTables/buttons.html5.min.js"></script>
<script src="<?php echo base_url();?>assets/adminlte/plugins/dataTables/buttons.print.min.js"></script>
<div class="row">
	<div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
		<?php if (isset($alert)){?><?php echo $alert;?><?php }?>
	</div>
	<div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
		<div class="box box-solid">
			<div class="box-header with-border">
				Formulir ubah password :
			</div>
			<div id="formload" class="box-body no-padding"><?php $this->load->view('login/ubahpassword/edit');?></div>
		</div>
	</div>
</div>