<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<title>Penilaian SMP</title>
		<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
		<link rel="stylesheet" href="<?php echo base_url();?>assets/top/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="<?php echo base_url();?>assets/top/plugins/select2/select2.min.css">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
		<link rel="stylesheet" href="<?php echo base_url();?>assets/top/plugins/iCheck/square/blue.css">
		<link rel="stylesheet" href="<?php echo base_url();?>assets/top/dist/css/AdminLTE.min.css">
	</head>
	<body class="hold-transition login-page">
		<div class="login-box">
			<div class="login-logo">
				<a href="javascript:void(0)"><b>Program Intervensi</b>
					<p class="small">Bidang Penilaian SMP</p>
				</a>
			</div>
			<div class="login-box-body">
				<p class="login-box-msg text-info"><b><?php if(isset($info)){echo $info;}?></b></p>
				<form role="form" enctype="multipart/form-data" id="proses" action="<?php echo base_url();?>Auth/login/" method="post">
					<div class="form-group has-feedback">
						<input type="email" class="form-control" placeholder="Email" id="username" name="username" data-validation="required">
						<span class="glyphicon glyphicon-envelope form-control-feedback"></span>
					</div>
					<div class="form-group has-feedback">
						<input type="password" class="form-control" placeholder="Password" id="password" name="password" data-validation="required">
						<span class="glyphicon glyphicon-lock form-control-feedback"></span>
					</div>
					<div class="row">
						<div class="col-xs-12">
							<button type="submit" class="btn btn-primary btn-block btn-flat">Log In</button>
						</div>
					</div>
				</form>
			</div>
		</div>
		<script src="<?php echo base_url();?>assets/top/plugins/jQuery/jQuery-2.2.0.min.js"></script>
		<script src="<?php echo base_url();?>assets/top/bootstrap/js/bootstrap.min.js"></script>
		<script src="<?php echo base_url();?>assets/top/plugins/iCheck/icheck.min.js"></script>
		<script src="<?php echo base_url();?>assets/top/plugins/select2/select2.full.min.js"></script>
		<script src="<?php echo base_url();?>assets/formvalidation/form-validator/jquery.form-validator.js"></script>
		<script>
			var $messages = $('#error-message-wrapper');
				$.validate({
					modules: 'security',
					errorMessagePosition: $messages,
					scrollToTopOnError: false
				});
			$(function () {
				$('input').iCheck({
				checkboxClass: 'icheckbox_square-blue',
					radioClass: 'iradio_square-blue',
					increaseArea: '20%'
				});
				$(".select2").select2();
			});
		</script>
		
		
	</body>
</html>
