<link rel="stylesheet" href="<?php echo base_url();?>assets/top/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/top/ionicons/css/ionicons.min.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.3/leaflet.css" integrity="sha512-mD70nAW2ThLsWH0zif8JPbfraZ8hbCtjQ+5RU1m4+ztZq6/MymyZeB55pWsi4YAX+73yvcaJyk61mzfYMvtm9w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.3/leaflet.js" integrity="sha512-Dqm3h1Y4qiHUjbhxTuBGQsza0Tfppn53SHlu/uj1f+RT+xfShfe7r6czRf5r2NmllO2aKx+tYJgoxboOkn1Scg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="<?php echo base_url();?>assets/js/functionbutton.js"></script>
<script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v0.0.4/Leaflet.fullscreen.min.js'></script>
<link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v0.0.4/leaflet.fullscreen.css' rel='stylesheet' />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/css/select2.min.css" integrity="sha512-2L0dEjIN/DAmTV5puHriEIuQU/IL3CoPm/4eyZp3bM8dnaXri6lK8u6DC5L96b+YSs9f3Le81dDRZUSYeX4QcQ==" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.5/js/select2.min.js" integrity="sha512-jhV1NyiaGUuhKDn+6sd6nLLKNMUslj3hf7gDf3FcG1F2Fg1W7v6VO5Il1pxCKJeE4+X+/Ktuqx+v/HHpZJ2NOA==" crossorigin="anonymous"></script>

<?php
$dkode_wilayah = "";
$dmst_wilayah = "";
$dnama = "";
$dlintang = 0;
$dbujur = 0;
$didlevelwilayah = 0;
foreach ($detailwilayah->result() as $row):
    $dkode_wilayah = $row->kode_wilayah;
	$dmst_wilayah = $row->mst_kode_wilayah;
    $dnama = $row->nama;
    $dlintang = $row->lintang;
    $dbujur = $row->bujur;
    $dzoom = $row->zoom-1;
    $didlevelwilayah = $row->id_level_wilayah;
endforeach;

$dKdWilNow = "";
$dKdWilNow = substr($this->uri->segment(3),4,6);
$dCount = 0;
// var_dump(count($dataMap->result_array()));
// var_dump($detailwilayah->result_array());

$namaKec = "";
// $kodeKec = "";
foreach ($dataMap->result() as $row2):
	$namaKec = $row2->kec;
	$kodeKec = $row2->kode_wilayah;
endforeach;
// echo $dKdWilNow;
// echo $dnama ;
// echo $dkode_wilayah;

?>
<style>
	.info {
		padding: 6px 8px;
		font: 14px/16px Arial, Helvetica, sans-serif;
		background: white;
		background: rgba(255,255,255,0.8);
		box-shadow: 0 0 15px rgba(0,0,0,0.2);
		border-radius: 5px;
	}
	.legend {
		text-align: left;
		line-height: 18px;
		color: #555;
	}
	.legend i {
		width: 18px;
		height: 18px;
		float: left;
		margin-right: 8px;
		opacity: 0.7;
	}
</style>

<select class="form-control select2" name="layers" id="layers" style="width: 35%; <?php if ($didlevelwilayah <> 2) {?> visibility: hidden; <?php }?> "></select>
<br><br>
<div style="width:100%;height:450px;" class="img-rounded" id="map"></div>
<script language="javascript">
	
      const layersSelect = document.getElementById("layers");
      layersSelect.add(new Option("Semua Sekolah", "0"));
      const arrayLength = <?php echo json_encode($dataMap->result_array()); ?>;
	  
		for (let i = 0; i < arrayLength.length; i++) {
			layersSelect.add(new Option(arrayLength[i].npsn+' - '+arrayLength[i].nama, arrayLength[i].npsn));
 		}
	
      const arrayLength2 = <?php echo json_encode($dataMap2->result_array()); ?>;
	
	
    var map = '';
    var Sudah = new L.LayerGroup();
    var Belum = new L.LayerGroup();

	var colors = ['#24CBE5','#ED561B','#DDDF00','#058DC7','#50B432']
	//var colors = ['#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4']
    
	map = L.map('map', {zoomControl: false, layers: [Sudah, Belum]}).setView([<?php echo $dlintang; ?>,<?php echo $dbujur; ?>], (<?php if($didlevelwilayah<2) echo $dzoom+1; else echo $dzoom;?>));

	var bounds = new L.LatLngBounds();
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
		attribution: '&copy; OpenStreetMaps | Direktorat SMP'
	}).addTo(map);

    //Zoom
    new L.Control.Zoom({position: 'bottomright'}).addTo(map);

	var btn = L.functionButtons([{
		<?php if($dkode_wilayah == "000000"){?>
			content: '<?php if($didlevelwilayah!=0){?><i class="rulycon-undo-2"></i>&nbsp;<?php }?><strong><?php echo $dnama;?></strong>'
		<?php } else { ?>
			<?php if($dKdWilNow <> "00"){ ?>
				content: '<?php if($didlevelwilayah!=0){?><i class="rulycon-undo-2"></i>&nbsp;<?php }?><strong><?php echo $namaKec;?></strong>'
			<?php } else { ?>
				content: '<?php if($didlevelwilayah!=0){?><i class="rulycon-undo-2"></i>&nbsp;<?php }?><strong><?php echo $dnama;?></strong>'
			<?php } ?>
		<?php }?>
	}]);
	btn.on('clicked', function(data) {
			<?php if($didlevelwilayah!=0){?>
				<?php if($dKdWilNow == "00"){?>
					window.location = "<?php echo base_url().'home/index/'.$dmst_wilayah.'/';?>";
				<?php } else {?>
					window.location = "<?php echo base_url().'home/index/'.substr($kodeKec,0,4).'00'.'/';?>";
				<?php }?>
			<?php }?>
		});
	map.addControl(btn);

<?php if ($didlevelwilayah < 2) {?>
    //Legenda
    var legend = L.control({position: 'bottomleft'});
    legend.onAdd = function (map) {
        var div = L.DomUtil.create('div', 'info legend'),
                labels = [
							'Prosentase Sekolah terintervensi<br>'
							<?php $colors2 = array('#232D32','#89C764','#6AADD7','#E1E54B','#E7844D');?>
							<?php $i=1; foreach($rekapitulasipersenlegendDas->result() as $row):?>
								<?php echo ", '<i style=\"background:".$colors2[$i]."\"></i> ";?><?php echo number_format($row->min_,2)."% s/d ".number_format($row->max_,2)."% '";?>
							<?php $i++; endforeach;?>
							];
        div.innerHTML = labels.join('<br>');
        return div;
    };
    legend.addTo(map);
<?php }else{?>
    var legend = L.control({position: 'bottomleft'});
    legend.onAdd = function (map) {
        var div = L.DomUtil.create('div', 'info legend'),
                labels = [
							  '<img src=<?php echo base_url()."assets/leaflet/images/marker-icon-red.png";?> style="width: 15%; height: 15%">Negeri - Belum'
							, '<img src=<?php echo base_url()."assets/leaflet/images/marker-icon-green.png";?> style="width: 15%; height: 15%">Negeri - Sudah'
							, '<img src=<?php echo base_url()."assets/leaflet/images/markerred.png";?>>Swasta - Belum'
							, '<img src=<?php echo base_url()."assets/leaflet/images/markergreen.png";?>>Swasta - Sudah'
							];
        div.innerHTML = labels.join('<br>');
        return div;
    };
    legend.addTo(map);
<?php }?>
	
    //Add Layer
<?php  if ($didlevelwilayah == 2) { ?>
        var baseLayers = {};
        var overlays = {"Sudah": Sudah, "Belum": Belum};
        L.control.layers(baseLayers, overlays, {position: 'topleft'}).addTo(map);
<?php  } ?>

    //Geojson (Boundary)
<?php if ($didlevelwilayah < 2) { ?>
	<?php $i=0; foreach ($dataShape->result() as $row): ?>
				$.getJSON("<?php echo base_url(); ?>assets/geojson/<?php echo $row->kode_wilayah; ?>.geojson", function(result){
				L.geoJson(result, {
				onEachFeature: function (feature, peta) {
				var style = {
				fillColor: <?php if($row->kuantil==1){?>'#89C764'<?php }else if($row->kuantil==2){?>'#6AADD7'<?php }else if($row->kuantil==3){?>'#E1E54B'<?php }else{?>'#E7844D'<?php }?>,
						color: "#273746",
						weight: 1,
						opacity: 0.9,
						fillOpacity: 0.6
				};
						peta.setStyle(style);
						var popup = L.popup({maxWidth:850});
						peta.on('click', function(e){
						popup
								.setLatLng(e.latlng)
								.setContent('<div class="col-xs-12 col-md-12">'+
										'<div class="box-body box-profile">'+
										'<ul class="list-group list-group">'+
											'<li class="list-group-item bg-blue"><a href="<?php echo base_url(); ?>home/index/<?php echo $row->kode_wilayah; ?>"><?php echo $row->wil; ?></a></li>'+
											'<li class="list-group-item text-success"><b>Sekolah Terintervensi</b> : <?php echo number_format($row->intervensi_n+$row->intervensi_s)." <b>(".number_format($row->_persen,2)."%)</b>"; ?></li>'+
											'<li class="list-group-item text-red"><b>Sekolah Keseluruhan</b> : <?php echo number_format($row->_n+$row->_s); ?></li>'+
											'<li class="list-group-item text-info"><b>Sekolah Penggerak</b> : <?php echo number_format($row->penggerak); ?></li>'+
											'<br>'+
											'<li class="list-group-item text-info">Pembangunan Ruang Kelas Baru : <?php echo number_format($row->bangun_rb_jml); ?> ruang, pada <?php echo number_format($row->bangun_rb); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Pembangunan Ruang Penunjang Lainnya : <?php echo number_format($row->bangun_rl_jml); ?> ruang, pada <?php echo number_format($row->bangun_rl); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Rehab Ruang Kelas Baru : <?php echo number_format($row->rehab_rb_jml); ?> ruang, pada <?php echo number_format($row->rehab_rb); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Rehab Ruang Penunjang Lainnya : <?php echo number_format($row->rehab_rl_jml); ?> ruang, pada <?php echo number_format($row->rehab_rl); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Peralatan Komputer : <?php echo number_format($row->latkom_jml); ?> Alat, pada <?php echo number_format($row->latkom); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Peralatan Pendidikan Lainnya : <?php echo number_format($row->latdik_jml); ?> Alat, pada <?php echo number_format($row->latdik); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Buku Literasi : <?php echo number_format($row->buku_jml); ?> Buku, pada <?php echo number_format($row->buku); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Blockgrant : <?php echo number_format($row->blockgrant_jml); ?> Paket, pada <?php echo number_format($row->blockgrant); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Renovasi Sekolah : <?php echo number_format($row->renov); ?> Sekolah</li>'+
										'</ul>'+
										'</div>'+
										'</div>')
								.openOn(map);
						});
				}
				}).addTo(map);
				});
	<?php $i++; endforeach; ?>
<?php } else { ?>
		<?php $i=0; foreach ($dataShape->result() as $row): ?>
					$.getJSON("<?php echo base_url(); ?>assets/geojson/<?php echo $row->kode_wilayah; ?>.geojson", function(result){
					L.geoJson(result, {
					onEachFeature: function (feature, peta) {
					var style = {
					fillColor: <?php if($row->kuantil==1){?>'#89C764'<?php }else if($row->kuantil==2){?>'#6AADD7'<?php }else if($row->kuantil==3){?>'#E1E54B'<?php }else{?>'#E7844D'<?php }?>,
							color: "#273746",
							weight: 1,
							opacity: 0.9,
							fillOpacity: 0.6
					};
							peta.setStyle(style);
							var popup = L.popup({maxWidth:850});
							peta.on('click', function(e){
							popup
									.setLatLng(e.latlng)
									.setContent('<div class="col-xs-12 col-md-12">'+
										'<div class="box-body box-profile">'+
										'<ul class="list-group list-group">'+
											'<?php if($dKdWilNow == "00"){?>'+
												'<li class="list-group-item bg-blue"><a href="<?php echo base_url(); ?>home/index/<?php echo $row->kode_wilayah; ?>"><?php echo $row->wil; ?></a></li>'+
											'<?php } else {?>'+
												'<li class="list-group-item bg-blue"><?php echo $row->wil; ?></li>'+
											'<?php }?>'+
											'<li class="list-group-item text-success"><b>Sekolah Terintervensi</b> : <?php echo number_format($row->intervensi_n+$row->intervensi_s)." <b>(".number_format($row->_persen,2)."%)</b>"; ?></li>'+
											'<li class="list-group-item text-red"><b>Sekolah Keseluruhan</b> : <?php echo number_format($row->_n+$row->_s); ?></li>'+
											'<li class="list-group-item text-info"><b>Sekolah Penggerak</b> : <?php echo number_format($row->penggerak); ?></li>'+
											'<br>'+
											'<li class="list-group-item text-info">Pembangunan Ruang Kelas Baru : <?php echo number_format($row->bangun_rb_jml); ?> ruang, pada <?php echo number_format($row->bangun_rb); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Pembangunan Ruang Penunjang Lainnya : <?php echo number_format($row->bangun_rl_jml); ?> ruang, pada <?php echo number_format($row->bangun_rl); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Rehab Ruang Kelas Baru : <?php echo number_format($row->rehab_rb_jml); ?> ruang, pada <?php echo number_format($row->rehab_rb); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Rehab Ruang Penunjang Lainnya : <?php echo number_format($row->rehab_rl_jml); ?> ruang, pada <?php echo number_format($row->rehab_rl); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Peralatan Komputer : <?php echo number_format($row->latkom_jml); ?> Alat, pada <?php echo number_format($row->latkom); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Peralatan Pendidikan Lainnya : <?php echo number_format($row->latdik_jml); ?> Alat, pada <?php echo number_format($row->latdik); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Buku Literasi : <?php echo number_format($row->buku_jml); ?> Buku, pada <?php echo number_format($row->buku); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Blockgrant : <?php echo number_format($row->blockgrant_jml); ?> Paket, pada <?php echo number_format($row->blockgrant); ?> Sekolah</li>'+
											'<li class="list-group-item text-info">Renovasi Sekolah : <?php echo number_format($row->renov); ?> Sekolah</li>'+
										'</ul>'+
										'</div>'+
										'</div>')
									.openOn(map);
							});
					}
					}).addTo(map);
					});
		<?php $i++; endforeach; ?>
		
		<?php foreach ($dataMap->result() as $row){ ?>
				var title = 
						'<div>' +
						'<h5><a href="https://sekolah.data.kemdikbud.go.id/index.php/Chome/profil/<?php echo $row->sekolah_id; ?>" target="_blank"><?php echo $row->npsn; ?> - <?php echo $row->nama; ?></a></h5>' +
							'<div>' +
								'<?php echo $row->kec; ?><br/>' +
									'<?php foreach ($dataMap2->result() as $row2){ if ($row->sekolah_id == $row2->sekolah_id) { ?>' +
										'<li class="list-group-item text-success"><?php echo $row2->jenis_; ?></li>' +
									'<?php } } ?>' +
							'</div>'+
						'</div>';
				var marker = L.marker(L.latLng(<?php echo $row->lintang; ?>,<?php echo $row->bujur; ?>), {icon: L.icon({iconUrl:<?php if($row->status_id==1){?>'<?php echo base_url()."assets/leaflet/images/marker-icon-red.png";?>'<?php }else if($row->status_id==2){?>'<?php echo base_url()."assets/leaflet/images/marker-icon-green.png";?>'<?php }else if($row->status_id==3){?>'<?php echo base_url()."assets/leaflet/images/markerred.png";?>'<?php }else if($row->status_id==4){?>'<?php echo base_url()."assets/leaflet/images/markergreen.png";?>'<?php }?>})});
					marker.bindPopup(title,{maxWidth:850});
					marker.addTo(<?php echo $row->status_; ?>);
					bounds.extend(marker.getLatLng());
		<?php } ?>
		map.addLayer(marker);

	$(document).ready(function () {
		$('#layers').select2({
			placeholder: 'Semua Sekolah'
		})
			
		document.getElementById("layers").onchange = (e) => {
			if (e.target.value == 0) {
				location.reload()
			} else {
				$('#map').remove()
				$('div.span19').append('<div style="width:100%;height:450px;" class="img-rounded" id="map"></div>');
				
				function sekolah(datamap) {
					return datamap.npsn == e.target.value;
				}

				let sekolahByNpsn = arrayLength.find(sekolah);
				
				let iconUrl_ = '';
				if (sekolahByNpsn.status_id == 1) {
					iconUrl_ = '<?php echo base_url()."assets/leaflet/images/marker-icon-red.png";?>'
				} else if (sekolahByNpsn.status_id == 2) {
					iconUrl_ = '<?php echo base_url()."assets/leaflet/images/marker-icon-green.png";?>'
				} else if (sekolahByNpsn.status_id == 3) {
					iconUrl_ = '<?php echo base_url()."assets/leaflet/images/markerred.png";?>'
				} else if (sekolahByNpsn.status_id == 4) {
					iconUrl_ = '<?php echo base_url()."assets/leaflet/images/markergreen.png";?>'
				}
				
				let x = '';
				for (const aL of arrayLength2) {
					if (aL.sekolah_id == sekolahByNpsn.sekolah_id) {
						x += '<li class="list-group-item text-success">' + aL.jenis_ + '</li>'
					}
				}
				
				let tittle_ = 
					'<div>' +
					'<h5><a href="https://sekolah.data.kemdikbud.go.id/index.php/Chome/profil/'+sekolahByNpsn.sekolah_id+'" target="_blank">'+sekolahByNpsn.npsn+' - '+sekolahByNpsn.nama+'</a></h5>' +
						'<div>' + sekolahByNpsn.kec + '</div>'+
						x +
					'</div>';
				
				map = L.map('map', {zoomControl: false, layers: [Sudah, Belum]}).setView([sekolahByNpsn.lintang, sekolahByNpsn.bujur], 13);
				let bounds1 = new L.LatLngBounds();
				L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
					attribution: '&copy; OpenStreetMaps | Direktorat SMP'
				}).addTo(map);
					
				let marker1 = L.marker(L.latLng(sekolahByNpsn.lintang, sekolahByNpsn.bujur),{icon: L.icon({iconUrl: iconUrl_})});
				marker1.bindPopup(tittle_,{maxWidth:850});
				bounds1.extend(marker1.getLatLng());
				map.addLayer(marker1);
			}
		};
	})
	  
<?php } ?>


</script>