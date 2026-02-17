				<div class="span3 sidebar" style="height:1500px;">
					<div class="user-header">
						<div class="pull-left image">
							<img src="<?php echo base_url();?>assets/image/personlogin.png" class="img-circle" alt="User Image">
						</div>
						<div class="pull-left image">
						<ul id="user-menu">
							<li id="menu-beranda"><a href="<?php echo base_url()?>"><span class="rulycon-home-2"></span>Beranda</a></li>
							<li class="menu-header">Program Per Tahun</li>
							<li id="sekolah-smp">
								<div class="accordion" id="accordion3">
									<div class="accordion-group">
										<div class="accordion-heading">
											<a class="accordion-toggle" data-parent="#accordion3" href="<?php echo site_url()?>/tahun2020/">
												<span class="rulycon-history"></span>Tahun 2020
												<span class="rulycon-menu-2 pull-right"></span>
											</a>
											<a class="accordion-toggle" data-parent="#accordion3" href="<?php echo site_url()?>/tahun2021/">
												<span class="rulycon-history"></span>Tahun 2021
												<span class="rulycon-menu-2 pull-right"></span>
											</a>
											<a class="accordion-toggle" data-parent="#accordion3" href="<?php echo site_url()?>/tahun2022/">
												<span class="rulycon-history"></span>Tahun 2022
												<span class="rulycon-menu-2 pull-right"></span>
											</a>
										</div>
									</div>
								</div>
							</li>
							<?php if($this->session->userdata('isLogged')) {?>
							<li class="menu-header">Manajemen</li>
							<li id="menajemen">
								<div class="accordion" id="accordion1">
									<div class="accordion-group">
										<div class="accordion-heading">
											<a class="accordion-toggle" data-parent="#accordion1" href="<?php echo site_url()?>/Tambah/">
												<span class="rulycon-signup"></span>Intervensi Sekolah
											</a>
											<a class="accordion-toggle" data-parent="#accordion1" href="<?php echo site_url()?>/Tambah/">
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
							<strong>Copyright &copy; 2022 by DitSMP Bidang Penilaian.</strong><br>All rights reserved.
						</div>
						<div class="pull-center hidden-xs">
							<b>Version</b> 1.0.0
						</div>
						<div class="pull-center hidden-xs">
							&nbsp;
						</div>
					</footer>
				</div>
