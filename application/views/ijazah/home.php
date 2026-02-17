<!DOCTYPE html>
<html>

<?php $this->load->view('_head');?>

<?php
$min_number = 1;
$max_number = 15;

// generating random numbers
$angka1 = mt_rand($min_number, $max_number);
$angka2 = mt_rand($min_number, $max_number);
?>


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
										<h2 id="content-title-heading">Pencarian data Lulusan</h2>
									</div>
								</div>
							</div>
							<div class="row-fluid">
								<div class="span1">
									<div class="card-content">
										<div class="row">
											<div class="col-xs-12 col-md-12">
											</div>
										</div>
									</div>
								</div>
								<div class="span23">
									<div class="card-content">
										<div class="row">
											<div class="col-xs-12 col-md-12">
												<div class="form-group label-floating is-empty">
													<label class="control-label">&nbsp;</label>
												</div>
											</div>
											<div class="col-xs-12 col-md-12">
												<div class="form-group label-floating is-empty">
													<label class="control-label" style="font-size:20px;color:#000">Nama</label>
													<input type="text" width="375px" class="form-control" id="nama">
													<span class="material-input"></span>
												</div>
											</div>
											<div class="col-xs-12 col-md-12">
												<div class="form-group label-floating is-empty">
													<label class="control-label" style="font-size:20px;color:#000">NIK</label>
													<input type="text" class="form-control" id="nik">
													<span class="material-input"></span>
												</div>
											</div>
											<div class="col-xs-12 col-md-12">
												<div class="form-group label-floating is-empty">
													<label class="control-label" style="font-size:20px;color:#000">NISN</label>
													<input type="number" class="form-control" id="nisn">
													<span class="material-input"></span>
												</div>
											</div>
											<div class="col-xs-12 col-md-12">
												<div class="form-group label-floating is-empty">
													<label class="control-label" style="font-size:20px;color:#000">Tanggal Lahir</label>
													<input type="text" class="form-control" id="tglLahir">
													<span class="material-input"></span>
												</div>
											</div>
										</div>
										<div class="row">
											<div class="col-xs-12 col-md-12">
												<div class="form-group">
													<label class="control-label">&nbsp;</label>
													<label class="control-label">&nbsp;</label>
													<label class="control-label" id="captchaImg" style="font-size:36px;color:#000"><?php echo $angka1 ?> + <?php echo $angka2 ?></label><hr>
													<input type="text" width="375px" name="captcha" id="captcha" value="" style="font-size:18px" class="form-control" required autocomplete="off" placeholder="Masukkan Hasil Penjumlahan Angka diatas">
												</div>
											</div>
										</div>
										<button class="btn btn-primary pull-left" id="btnCari" disabled>Cari</button>
										
										<div class="clearfix"></div>
										<div class="hide" id="resultTable" style="margin: 10px 0">
										</div>
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<script src="<?= base_url('assets/js/jquery-3.2.1.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/loadingoverlay.min.js'); ?>"></script>


<script>
	$(document).ready(function () {
		$('#btnCari').on('click', onClickbtnCari);
		$('#captcha').keyup(function() {
		 var val=$(this).val();
		 var hasiljumlah=<?php echo $angka1+$angka2 ?>;

		 if (val==hasiljumlah)
		 {
		 	$('#btnCari').prop('disabled',false);
		 }
		 else
		 {
		 	$('#btnCari').prop('disabled',true);
		 }
		});
	})
	
	function onClickbtnCari() {
		const nama = $('#nama').val()
		const nik = $('#nik').val()
		const nisn = $('#nisn').val()
		const tglLahir = $('#tglLahir').val()
		const angka1 = $('#captcha').val();
		const angka2 = <?php echo $angka1+$angka2 ?>;

		if (angka1==angka2)
		{
			if (nama !== '' && nik !== '' && nisn !== '' ) {
				// $.LoadingOverlay('show') belum ada plugin
				fetch('https://118.98.166.135/api/dapodik/ijazah?nama=' + nama + '&nik=' + nik + '&nisn=' + nisn + '&tglLahir=' + tglLahir)
					.then(response => response.json())
					.then(result => {
						if (result && result.length !== 0) {
							data = {
								no_SKHUN: result[result.length - 1].no_SKHUN,
								no_peserta_ujian: result[result.length - 1].no_peserta_ujian,
								no_seri_ijazah: result[result.length - 1].no_seri_ijazah,
								peserta_didik_id: result[result.length - 1].peserta_didik_id,
								nama: result[result.length - 1].nama,
								jenis_kelamin: result[result.length - 1].jenis_kelamin,
								nisn: result[result.length - 1].nisn,
								nik: result[result.length - 1].nik,
								tempat_lahir: result[result.length - 1].tempat_lahir,
								tanggal_lahir: result[result.length - 1].tanggal_lahir,
								nama_ibu_kandung: result[result.length - 1].nama_ibu_kandung,
								tingkat_pendidikan_id: result[result.length - 1].tingkat_pendidikan_id,
								sekolah_id: result[result.length - 1].sekolah_id,
								sekolah_smp: result[result.length - 1].sekolah_smp,
								npsn_smp: result[result.length - 1].npsn_smp,
								status_sekolah: result[result.length - 1].status_sekolah,
								kelas : result[result.length - 1].kelas
							}
							$('#resultTable').removeClass('hide')
							$('#resultTable').empty()
							$('#resultTable').append('<div class="col-xs-12 col-md-12">'+
										'<div class="box-body box-profile">'+
										'<ul class="list-group list-group">'+
											'<li class="list-group-item"><b>No SKHUN</b> : ' + result[result.length - 1].no_SKHUN +'</li>'+
											'<li class="list-group-item"><b>Nomor Seri Ijazah</b> : ' + result[result.length - 1].no_seri_ijazah +'</li>'+
											'<li class="list-group-item"><b>Nama Lulusan</b> : ' + result[result.length - 1].nama +'</li>'+
											'<li class="list-group-item"><b>NISN</b> : ' + result[result.length - 1].nisn +'</li>'+
											'<li class="list-group-item"><b>Nama Sekolah</b> : ' + result[result.length - 1].sekolah_smp +'</li>'+
											'<li class="list-group-item"><b>NPSN</b> : ' + result[result.length - 1].npsn_smp +'</li>'+
											'<li class="list-group-item"><b>Status Sekolah</b> : ' + result[result.length - 1].status_sekolah +'</li>'+
											'<li class="list-group-item"><b>Nama Kelas</b> : ' + result[result.length - 1].kelas +'</li>'+
										'</ul>'+
										'</div>'+
										'</div>')

						} else {
							$('#resultTable').removeClass('hide')
							$('#resultTable').empty()
							$('#resultTable').append('<div class="row">' +
							'<div class="col-md-12"> <div class="label-floating is-empty"> <h4 class="control-label">Data tidak ditemukan</label> </div> </div>' +
							'</div>')						
						}
					})

			} else {
				alert('Wajib mengisi semua kolom!!')
			}
		}
		else{
			alert('Masukkan Angka Captcha diatas dengan benar!!')
		}
	}
</script>


</body>
</html>
