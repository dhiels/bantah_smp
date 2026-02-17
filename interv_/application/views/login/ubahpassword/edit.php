<script src="<?php echo base_url();?>assets/formvalidation/form-validator/jquery.form-validator.js"></script>
<link rel="stylesheet" href="<?php echo base_url();?>assets/adminlte/plugins/iCheck/all.css">
<script src="<?php echo base_url();?>assets/adminlte/plugins/iCheck/icheck.min.js"></script>
<form role="form" enctype="multipart/form-data" id="proses" action="<?php echo base_url();?>Clogin/prosesubahpassword/" method="post">
	<input type="hidden" id="pengguna_id" name="pengguna_id" value="<?php echo $this->session->userdata("pengguna_id");?>">
	<input type="hidden" id="username" name="username" value="<?php echo $this->session->userdata("username");?>">
	<input type="hidden" id="peran_id" name="peran_id" value="<?php echo $this->session->userdata("peran_id");?>">
	<div class="form-group col-lg-7 col-md-7 col-sm-12 col-xs-12">
		<label for="password">Password Lama</label>
		<input type="password" class="form-control" id="password" name="password" placeholder="Password Lama" maxlength="100" data-validation="required" value="">
	</div>
	<div class="form-group col-lg-7 col-md-7 col-sm-12 col-xs-12">
		<label for="passwordbaru">Password Baru</label>
		<input type="password" class="form-control" id="passwordbaru" name="passwordbaru" placeholder="Password Baru" maxlength="100" data-validation="required" value="">
	</div>
	<div class="form-group col-lg-7 col-md-7 col-sm-12 col-xs-12">
		<label for="retypepasswordbaru">Ulangi Password Baru</label>
		<input type="password" class="form-control" id="retypepasswordbaru" name="retypepasswordbaru" placeholder="Ulangi Password Baru" maxlength="80" data-validation="confirmation required" data-validation-confirm="passwordbaru">
		<p class="text-warning">Nb : Isian <b>Password Baru</b> dan <b>Ulangi Password Baru</b> harus sesuai</p>
	</div>
	<div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<button class="btn btn-warning btn-flat" type="submit">Ubah Password</button>
	</div>
</form>
<script>
    var $messages = $('#error-message-wrapper');
    $.validate({
        modules: 'security',
        errorMessagePosition: $messages,
        scrollToTopOnError: false
    });
</script>