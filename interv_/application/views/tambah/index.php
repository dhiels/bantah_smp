<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidang Penilaian SMP</title>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/2.4.2/css/AdminLTE.min.css" integrity="sha512-q9nIhZw8YJrWmfFgHUSsLGwRK6U/rWUp87f3QV+cR43cr6mrsoUShWgIHS2s9VX3XCxg31+QgcJG5ruhA+y5LA==" crossorigin="anonymous" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/css/select2.min.css" integrity="sha512-2L0dEjIN/DAmTV5puHriEIuQU/IL3CoPm/4eyZp3bM8dnaXri6lK8u6DC5L96b+YSs9f3Le81dDRZUSYeX4QcQ==" crossorigin="anonymous" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/2.4.2/css/skins/_all-skins.min.css" integrity="sha512-D231SkmJ+61oWzyBS0Htmce/w1NLwUVtMSA05ceaprOG4ZAszxnScjexIQwdAr4bZ4NRNdSHH1qXwu1GwEVnvA==" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-blue layout-fixed sidebar-mini">
<div class="wrapper">
<header class="main-header">


<a href="<?php echo base_url();?>" class="logo">
	<span class="logo-mini"><b>DitSMP</b></span>
	<span class="logo-lg"><b>Bidang</b>Penilaian</span>
</a>
<nav class="navbar navbar-static-top" role="navigation">
	<a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
		<span class="sr-only">Toggle navigation</span>
	</a>
	<div class="navbar-custom-menu">
		<ul class="nav navbar-nav">
			<li class="dropdown user user-menu">
				<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<img src="<?php echo base_url();?>assets/image/personlogin.png" class="user-image" alt="User Image">
					<span class="hidden-xs"><?php echo $this->session->userdata("nama");?></span>
				</a>
				<ul class="dropdown-menu">
					<li class="user-header">
						<img src="<?php echo base_url();?>assets/image/personlogin.png" class="img-circle" alt="User Image">
						<p>
							<?php echo $this->session->userdata("nama");?>
							<small><?php echo $this->session->userdata("lembaga");?></small>
					</li>
					<li class="user-footer">
						<div class="pull-left">
							<a href="<?php echo base_url();?>Auth/ubahpassword/" class="btn btn-warning btn-flat">Ubah Password</a>
						</div>
						<div class="pull-right">
							<a href="<?php echo base_url();?>Auth/logout/" class="btn btn-default btn-flat">Log out</a>
						</div>
					</li>
				</ul>
			</li>
		</ul>
	</div>
</nav>


</header>

<aside class="main-sidebar">

<section class="sidebar">
	<div class="user-panel">
		<div class="pull-left image">
			<img src="<?php echo base_url();?>assets/image/personlogin.png" class="img-circle" alt="User Image">
		</div>
		<div class="pull-left info">
			<p><?php echo $this->session->userdata("nama");?></p>
			<a href="#"><i class="fa fa-circle text-success"></i> Online</a>
		</div>
	</div>
	<ul class="sidebar-menu">
		<?php if($this->session->userdata('peran_id')==4){?>
		<li class="header">MENU UTAMA</li>
		<li class="active"><a href="<?php echo base_url();?>UploadDinas/"><i class="fa fa-home"></i> <span>Beranda</span></a></li>
		<li class="active"><a href="<?php echo base_url();?>UploadDinas/daftarGTK/"><i class="fa fa-list-alt"></i> <span>Daftar GTK</span></a></li>
		<li class="active"><a href="<?php echo base_url();?>"><i class="fa fa-check-square-o"></i> <span>Status Dokumen</span></a></li>
		<?php }else if($this->session->userdata('peran_id')==3){?>
		<li class="header">MANAJEMEN</li>
		<li><a href="<?php echo base_url();?>Tambah/"><i class="fa fa-newspaper-o"></i> <span>Intervensi Sekolah</span></a></li>
		<li class="header">REFERENSI</li>
		<li><a href="<?php echo base_url();?>Tambah/"><i class="fa fa-newspaper-o"></i> <span>Referensi Program</span></a></li>
		<?php }?>
	</ul>
</section>

</aside>




			<div class="content-wrapper">
				<section class="content-header">
					<h1>Tambah Sekolah</h1>
					<ol class="breadcrumb">
						<li><a href="#"><i class="fa fa-home"></i> Tambah Sekolah</a></li>
					</ol>
				</section>
				<section class="content">
				
				



    <div class="container">
        <section class="content">
            <div class="row">
                <div class="col-md-8">
					<div class="form-group">
						<label>Provinsi</label>
						<select class="form-control select2" id="pt" style="width: 100%;"></select>
					</div>
					<div class="form-group hide" id="prodi-group">
						<label>Kabupaten/Kota</label>
						<select class="form-control select2" id="prodi" style="width: 100%;"></select>
					</div>
					<div class="form-group hide" id="sekolah-group">
						<label>Sekolah</label>
						<select class="form-control select2" id="sekolah" style="width: 100%;"></select>
					</div>
					<div class="form-group hide" id="tahun-group">
						<label>Tahun</label>
						<select class="form-control select2" id="tahun" style="width: 100%;"></select>
					</div>
					<div class="form-group hide" id="jenis-group">
						<label>Jenis</label>
						<select class="form-control select2" id="jenis" style="width: 100%;"></select>
					</div>
					<div class="hide" id="resultTable" style="margin: 10px 0"></div>
					<div class="hide" id="info"></div>
					<button type="button" class="hide btn btn-block btn-primary btn-lg" id="submit">Cek</button>
					<button type="button" class="hide btn btn-block btn-success btn-lg" id="simpan">Simpan</button>
					<button type="button" class="hide btn btn-block btn-danger btn-lg" id="batal">Batal</button>
				</div>
                <div class="col-md-4">
                </div>
            </div>
        </section>
    </div>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js" integrity="sha512-+NqPlbbtM1QqiK8ZAo4Yrj2c4lNQoGv8P79DPtKzj++l5jnN39rHA/xsqn8zE9l0uSoxaCdrOgFs6yjyfbBxSg==" crossorigin="anonymous"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-loading-overlay/2.1.7/loadingoverlay.min.js" integrity="sha512-hktawXAt9BdIaDoaO9DlLp6LYhbHMi5A36LcXQeHgVKUH6kJMOQsAtIw2kmQ9RERDpnSTlafajo6USh9JUXckw==" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.min.js" integrity="sha512-jhV1NyiaGUuhKDn+6sd6nLLKNMUslj3hf7gDf3FcG1F2Fg1W7v6VO5Il1pxCKJeE4+X+/Ktuqx+v/HHpZJ2NOA==" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/fastclick/1.0.6/fastclick.min.js" integrity="sha512-qH+R6YL4/40iiIrnN5aNZ1sEeEalNAdnzP9jfsxFPBdIslTkwUddkSazjVWhJ3f/3Y26QF6aql0xeneuVw0h/Q==" crossorigin="anonymous"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/2.4.2/js/adminlte.min.js" integrity="sha512-aQlnN+/nqvyH83xEN8RjyYPXGKUAX7kysVzpz6vl/4z8AAuRutyQkAp0CgY5KuRUC6y9CE1sMp+GhRn3etMtSQ==" crossorigin="anonymous"></script>
    <script>
        let prop_id = '',
            kab_id = '',
            sekolah_id = '',
            tahun = '',
            jenis = '',
            data = {}
			
        $(document).ready(function () {
            $('#pt').select2({
                placeholder: 'Pilih Propinsi',
                ajax: {
                    url: '<?= site_url('Tambah/get_prov') ?>',
                    type: 'GET',
                    data: function (x) {
                        return { q: x.term }
                    },
                    delay: 250,
                    processResults: function (a) {
                        const data = $.map(a, function (obj) {
                            obj.id = obj.id || obj.id
                            obj.text = obj.text || obj.nama

                            return obj
                        })
                        return {
                            results: data
                        }
                    },
                    cache: true
                }
            })
                .on('select2:select', function (e) {
                    prop_id = e.params.data.id

                    $('#prodi-group').removeClass('hide')
                    $('#sekolah-group').addClass('hide')
                    $('#tahun-group').addClass('hide')
                    $('#jenis-group').addClass('hide')
					$('#simpan').addClass('hide')
					$('#batal').addClass('hide')
					$('#resultTable').addClass('hide')
					$('#info').addClass('hide')
                    $('#prodi').select2({
                        placeholder: 'Pilih Kab./Kota',
                        ajax: {
								url: '<?= site_url('Tambah/get_Kab') ?>',
								type: 'GET',
								data: function (z) {
									return {
											q: z.term, r: e.params.data.id
										}
									},
								delay: 250,
								processResults: function (a) {
									const data = $.map(a, function (obj) {
										obj.id = obj.id || obj.id
										obj.text = obj.text || obj.nama
										return obj
									})
									return {
										results: data
										}
									},
								cache: true
								}
						})
						.on('select2:select', function (e) {
							kab_id = e.params.data.id

							$('#sekolah-group').removeClass('hide')
							$('#tahun-group').addClass('hide')
                    		$('#jenis-group').addClass('hide')
							$('#simpan').addClass('hide')
							$('#batal').addClass('hide')
							$('#resultTable').addClass('hide')
							$('#info').addClass('hide')
							$('#sekolah').select2({
									placeholder: 'Pilih Sekolah',
									ajax: {
										url: '<?= site_url('Tambah/get_sekolah') ?>',
										type: 'GET',
										data: function (z) {
											return {
												q: z.term, r: e.params.data.id
											}
										},
										delay: 250,
										processResults: function (a) {
											const data = $.map(a, function (obj) {
												obj.id = obj.id || obj.id
												obj.text = obj.npsn +' - '+ obj.text || obj.nama +' - '+ obj.nama.npsn

												return obj
											})
											return {
												results: data
											}
										},
										cache: true
									}
								})
								.on('select2:select', function (e) {
									sekolah_id = e.params.data.id
									
									$('#tahun-group').removeClass('hide')
									$('#jenis-group').addClass('hide')
									$('#simpan').addClass('hide')
									$('#batal').addClass('hide')
									$('#resultTable').addClass('hide')
									$('#info').addClass('hide')
									$('#tahun').select2({
										placeholder: 'Pilih Tahun',
										ajax: {
											url: '<?= site_url('Tambah/get_tahun') ?>',
											type: 'GET',
											data: function (z) {
												return {
													q: z.term, r: e.params.data.id
												}
											},
											delay: 250,
											processResults: function (a) {
												const data = $.map(a, function (obj) {
													obj.id = obj.id || obj.id
													obj.text = obj.text || obj.nama 

													return obj
												})
												return {
													results: data
												}
											},
											cache: true
										}
									})
									.on('select2:select', function (e) {
										tahun = e.params.data.id

										$('#simpan').addClass('hide')
										$('#batal').addClass('hide')
										$('#resultTable').addClass('hide')
										$('#info').addClass('hide')
										$('#jenis-group').removeClass('hide')
										$('#jenis').select2({
											placeholder: 'Pilih Jenis Program',
											ajax: {
												url: '<?= site_url('Tambah/get_jenis') ?>',
												type: 'GET',
												data: function (z) {
													return {
														q: z.term, r: e.params.data.id
													}
												},
												delay: 250,
												processResults: function (a) {
													const data = $.map(a, function (obj) {
														obj.id = obj.id || obj.id
														obj.text = obj.text || obj.nama 

														return obj
													})
													return {
														results: data
													}
												},
												cache: true
											}
										})
											.on('select2:select', function (e) {
												jenis = e.params.data.id
												jenisx = e.params.data.text

												$('#simpan').addClass('hide')
												$('#batal').addClass('hide')
												$('#resultTable').addClass('hide')
												$('#info').addClass('hide')
												$('#submit').removeClass('hide')
												})
										})
								})
						})
				})
                $('#submit').on('click', onSubmit)

			$('#simpan').on('click', function () {
				// console.log('#simpan')
				// console.log(data)

				fetch('<?= site_url('Tambah/insert_Result'); ?>', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
					},
					body: JSON.stringify(data)
				})
					.then(response => response.json())
					.then(result => {
						if (result.success === true) {
							// console.log('insert berhasil')

							data.npsn = ''
							data.nama = ''
							data.npsn_valid = ''
							data.kode_wilayah = ''
							data.jenis_id = ''
							data.jenis_x = ''
							data.sekolah_id = ''
							data.tahun = ''

							$('#info').html('<div><h3 id="content-title-heading">Insert data berhasil</h3></div>')
							$('#info').removeClass('hide')

							setTimeout(() => {
								location.reload()
							}, 1000)

							$('#simpan').addClass('hide')
							$('#batal').addClass('hide')
						}
					})
					.catch(error => {
						console.error('Error:', error);
					});
			})

			$('#batal').on('click', function () {
				location.reload();
			})
        })
		
        function onSubmit() {
			if (sekolah_id !== '' && tahun !== '' && jenis !== '') {
                //$.LoadingOverlay('show')

				const params = {
					sekolah_id: sekolah_id,
					tahun: tahun,
					jenis: jenis,
					jenisx: jenisx
				};

				fetch('<?= site_url('Tambah/get_Result'); ?>', {
					method: 'POST',
					headers: {
						'Content-Type': 'application/json',
					},
					body: JSON.stringify(params),
				})
					.then(response => response.json())
					.then(result => {
						if (result.length === 1) {
							// console.log(result)

							$('#resultTable').removeClass('hide')
							$('#resultTable').empty()
							$('#resultTable').append('<table class="table table-bordered"><thead>' +
							'<th>NPSN</th>' +
							'<th>Nama</th>' +
							'<th>Tahun</th>' +
							'<th>Jenis Intervensi</th>' +
							'</thead>' +
							'<tbody><tr>' +
							'<td>' + result[0].npsn + '</td>' +
							'<td>' + result[0].nama + '</td>' +
							'<td>' + result[0].tahun + '</td>' +
							'<td>' + result[0].jenis_x + '</td>' +
							'</tr></tbody></table>')

							data.npsn = result[0].npsn
							data.nama = result[0].nama
							data.npsn_valid = result[0].npsn_valid
							data.kode_wilayah = result[0].kode_wilayah
							data.jenis_id = result[0].jenis_id
							data.sekolah_id = result[0].sekolah_id
							data.tahun = result[0].tahun
							data.jenis_x = result[0].jenis_x

							$('#submit').addClass('hide')
							$('#simpan').removeClass('hide')
							$('#batal').removeClass('hide')
						} else {
							$('#submit').addClass('hide')
							$('#info').html('<div><h3 id="content-title-heading">Sekolah ini sudah mendapatkan program '+ params.jenisx +' pada tahun ' + params.tahun +
								'</h3></div>')
							$('#info').removeClass('hide')
						}
					})
					.catch(error => {
						console.error('Error:', error);
					});

				// alert('/sekolah ' + sekolah_id + '/TAHUN ' + tahun + '/JENIS ' + jenis)

			} else {
				alert('lengkapi')
			}
        }
		
    </script>


				</section>
			</div>
			<footer class="main-footer">

				<div class="pull-right hidden-xs">
					<b>Version</b> 1.0.0
				</div>
				<strong>Copyright &copy; 2022 by DitSMP Bidang Penilaian.</strong> All rights reserved.
			
			</footer>


</div>
</body>
</html>