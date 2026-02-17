				<div class="span3 sidebar" style="height:1500px;">
					<div class="user-header">
						<div class="pull-left image">
							<img src="<?php echo base_url();?>assets/image/personlogin.png" class="img-circle" alt="User Image">
						</div>
						<div class="pull-left image">
						<ul id="user-menu">
							<li id="menu-beranda"><a href="<?php echo base_url()?>"><span class="rulycon-home-2"></span>Beranda</a></li>
							<li class="menu-header">Program Per Asal</li>
							<li id="sekolah-asal">
								<div class="accordion" id="accordion_asal">
									<div class="accordion-group">
										<div class="accordion-heading">
											<a class="accordion-toggle" data-parent="#accordion_asal" href="<?php echo base_url()?>asal_pusat/">
												<span class="rulycon-office"></span>Dit. SMP
												<span class="rulycon-menu-2 pull-right"></span>
											</a>
											<a class="accordion-toggle" data-parent="#accordion_asal" href="<?php echo base_url()?>asal_dak/">
												<span class="rulycon-library"></span>DAK
												<span class="rulycon-menu-2 pull-right"></span>
											</a>
										</div>
									</div>
								</div>
							</li>
							<!--
							<li class="menu-header">Program Per Jenis</li>
							<li id="sekolah-asal">
								<div class="accordion" id="accordion_jenis">
									<div class="accordion-group">
										<div class="accordion-heading">
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_renov/">
												<span class="rulycon-home"></span>Renovasi Sekolah
											</a>
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_mutu/">
												<span class="rulycon-stats"></span>Peningkatan Mutu
											</a>
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_bangun_rb/">
												<span class="rulycon-library"></span>Pembangunan Ruang Belajar
											</a>
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_bangun_rl/">
												<span class="rulycon-office"></span>Pembangunan Ruang Lainnya
											</a>
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_rehab_rb/">
												<span class="rulycon-paint-format"></span>Rehab Ruang Belajar
											</a>
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_rehab_rl/">
												<span class="rulycon-wrench"></span>Rehab Ruang Lainnya
											</a>
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_latkom/">
												<span class="rulycon-laptop"></span>Peralatan Komputer
											</a>
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_latdik/">
												<span class="rulycon-calculate"></span>Peralatan Pendidikan
											</a>
											<a class="accordion-toggle" data-parent="#accordion_jenis" href="<?php echo base_url()?>jenis_literasi/">
												<span class="rulycon-book"></span>Buku Literasi
											</a>
										</div>
									</div>
								</div>
							</li>
							-->
							<?php if($this->session->userdata('isLogged')) {?>
							<li class="menu-header">Manajemen</li>
							<li id="menajemen">
								<div class="accordion" id="accordion1">
									<div class="accordion-group">
										<div class="accordion-heading">
											<a class="accordion-toggle" data-parent="#accordion1" href="<?php echo base_url()?>/tambah/">
												<span class="rulycon-signup"></span>Intervensi Sekolah
											</a>
											<a class="accordion-toggle" data-parent="#accordion1" href="<?php echo base_url()?>/tambah/">
												<span class="rulycon-cogs"></span>Referensi Program
											</a>
										</div>
									</div>
								</div>
							</li>
							<?php }?>
						</ul>
						</div>
					</div>
					<footer class="footer">
						<div class="pull-right hidden-xs">
							<strong>Copyright &copy; 2023 by DitSMP</strong><br>All rights reserved.
						</div>
						<div class="pull-center hidden-xs">
							<b>Version</b> 1.0.0
						</div>
						<div class="pull-center hidden-xs">
							&nbsp;
						</div>
					</footer>
				</div>
