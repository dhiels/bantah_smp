<?php  $tem = 'top';  ?>
<!DOCTYPE html>
<html>

<?php $this->load->view('_head');?>

<body class="main-layout" style="height:0%">
	<?php $this->load->view('_header');?>

	<div class="container-fluid">
		<div class="row-fluid">
			<div class="span24" style="margin-left: 0;">
				<?php $this->load->view('_menuside');?>
			
				<div class="span21">
					<div class="row-fluid">
						<div class="span24" style="padding-top: 120px; padding-right: 10px; margin-left: 0;">
							<div class="row-fluid">
								<div class="span24">
									<div id="content-title">
										<h2 id="content-title-heading">Program Intervensi Tahun 2020</h2>
									</div>
								</div>
							</div>
							<div class="row-fluid">
								<div class="span19">
									<?php $this->load->view('tahun_2020/peta');?>     
								</div>
								<div class="span5">
									<div class="row-fluid">
										<div class="span24" align="center">
											<?php $this->load->view('tahun_2020/grafik/graph_sp_jenjang');?>     
										</div>
									</div>
								</div>
							</div>
							<div class="row-fluid">
								<div class="span24">
									<?php $this->load->view('tahun_2020/v_index');?>     
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

</body>
</html>
