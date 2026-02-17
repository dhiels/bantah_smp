	<div class="container-fluid">
		<div class="row-fluid">
			<header id="user-header" style="z-index:2000">
				<div id="logo" style="width:12%" >
					<a href="<?php echo base_url()?>" style="text-decoration: none;"><img src="<?php echo base_url()?>/assets/image/logo-dik.png">
					<h4>
						<span>KEMENDIKBUD</span>
						<span style="font-size: 15px;">Direktorat SMP </span>
					</h4>
					</a>
				</div>	
				<div id="content-title">
					<h2 id="content-title-heading"></h2>
				</div>
					<script>
						document.getElementById("content-title-heading").innerHTML = "<span class='rulycon-books'></span> Intervensi Bantuan Pemerintah";
					</script>
					<!--
					<div id="users-buttons">
						<?php if($this->session->userdata('isLogged')) {?>
						<a href="<?php echo base_url();?>Auth/logout" class="btn btn-info btn-round" style="border-radius: 20.3rem; padding: 0.5rem 2.25rem; font-size: 2rem; line-height: 1.5;">Logout</a>
						<?php } else {?>
						<a href="<?php echo base_url();?>Auth/" class="btn btn-info btn-round" style="border-radius: 20.3rem; padding: 0.5rem 3rem; font-size: 2.25rem; line-height: 1.5;">Login</a>
						<?php }?>
					</div>
					-->
			</header>
		</div>
	</div>
