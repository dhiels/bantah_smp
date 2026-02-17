<!DOCTYPE html>
<html>
	<head><?php $this->load->view('head');?></head>
	<body class="hold-transition skin-black-light layout-boxed sidebar-mini">
		<div class="wrapper">
			<header class="main-header"><?php $this->load->view('header');?></header>
			<aside class="main-sidebar"><?php $this->load->view('aside');?></aside>
			<div class="content-wrapper">
				<section class="content-header">
					<h1>Ubah Passowrd</h1>
					<ol class="breadcrumb">
						<li><a href="#"><i class="fa fa-home"></i> Ubah Password</a></li>
					</ol>
				</section>
				<section class="content"><?php $this->load->view('login/ubahpassword/main');?></section>
			</div>
			<footer class="main-footer"><?php $this->load->view('footer');?></footer>
		</div>
	</body>
</html>
