<link rel="stylesheet" href="<?php echo base_url();?>assets/top/font-awesome/css/font-awesome.min.css">
<link rel="stylesheet" href="<?php echo base_url();?>assets/top/ionicons/css/ionicons.min.css">

<link rel="stylesheet" href="<?php echo base_url();?>assets/leaflet/leaflet.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/leaflet/MarkerCluster.css" />
<link rel="stylesheet" href="<?php echo base_url();?>assets/leaflet/MarkerCluster.Default.css" />
<script src="<?php echo base_url();?>assets/leaflet/leaflet.js"></script>
<script src="<?php echo base_url();?>assets/leaflet/leaflet.markercluster-src.js"></script>
<script src="<?php echo base_url();?>assets/leaflet/lib/Leaflet.zoomslider/src/L.Control.Zoomslider.js"></script>
<script src="<?php echo base_url();?>assets/leaflet/L.TileLayer.Multi.js"></script>
<script src="<?php echo base_url();?>assets/js/functionbutton.js"></script>
<script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v0.0.4/Leaflet.fullscreen.min.js'></script>
<link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v0.0.4/leaflet.fullscreen.css' rel='stylesheet' />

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
<div style="width:100%;height:450px;" class="img-rounded" id="map"></div>
<script language="javascript">
    var Sudah = new L.LayerGroup();
    var Belum = new L.LayerGroup();

	var colors = ['#24CBE5','#ED561B','#DDDF00','#058DC7','#50B432']
	//var colors = ['#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4', '#058DC7', '#50B432', '#ED561B', '#DDDF00', '#24CBE5', '#64E572', '#FF9655', '#FFF263', '#6AF9C4']
    var map = L.map('map', {zoomControl: false, layers: [Sudah, Belum]}).setView([<?php echo $dlintang; ?>,<?php echo $dbujur; ?>], (<?php if($didlevelwilayah<2) echo $dzoom+1; else echo $dzoom;?>));
    var bounds = new L.LatLngBounds();
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
		attribution: '&copy; OpenStreetMaps | Direktorat SMP'
	}).addTo(map);

    //Zoom
    new L.Control.Zoom({position: 'bottomright'}).addTo(map);

	var btn = L.functionButtons([{
		content: '<?php if($didlevelwilayah!=0){?><i class="rulycon-undo-2"></i>&nbsp;<?php }?><strong><?php echo $dnama;?></strong>'
	}]);
	btn.on('clicked', function(data) {
			<?php if($didlevelwilayah!=0){?>
				window.location = "<?php echo base_url().'home/index/'.$dmst_wilayah.'/';?>";
			<?php }?>
		});
	map.addControl(btn);



<?php if ($didlevelwilayah < 2) {?>
    //Legenda
    var legend = L.control({position: 'bottomleft'});
    legend.onAdd = function (map) {
        var div = L.DomUtil.create('div', 'info legend'),
                labels = [
							'% Ter-intervensi<br>'
							<?php $colors2 = array('#232D32','#89C764','#6AADD7','#E1E54B','#E7844D');?>
							<?php $i=1; foreach($rekapitulasipersenlegendDas->result() as $row):?>
								<?php echo ", '<i style=\"background:".$colors2[$i]."\"></i> ";?><?php echo number_format($row->min_,2)."-".number_format($row->max_,2)." '";?>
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
        L.control.layers(baseLayers, overlays, {position: 'bottomright'}).addTo(map);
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
						var popup = L.popup();
						peta.on('click', function(e){
						popup
								.setLatLng(e.latlng)
								// .setContent("<ul class='list-group'>" +
										// "<li class='list-group-item'>"+
										// "<a href='<?php echo base_url(); ?>index.php/home/index/<?php echo $row->kode_wilayah; ?>'>"+
										// "<?php echo $row->wil; ?>"+
										// "</a>"+
										// "<b><?php echo " (".number_format($row->_persen,2)."%)"; ?></b></li>" +
										// "<li class='list-group-item list-group-item-success'>Sekolah Terintervensi : <?php echo number_format($row->intervensi_n+$row->intervensi_s); ?></li>" +
										// "<li class='list-group-item list-group-item-info'>Sekolah Keseluruhan : <?php echo number_format($row->_n+$row->_s)." (".number_format($row->_persen,2)."%)"; ?></li>" +
										// "</ul>")
								 .setContent('<div class="col-xs-12 col-md-12">'+
										'<div class="box-body box-profile">'+
										'<ul class="list-group list-group">'+
											'<li class="list-group-item bg-blue"><a href="<?php echo base_url(); ?>home/index/<?php echo $row->kode_wilayah; ?>"><?php echo $row->wil; ?></a></li>'+
											'<li class="list-group-item text-success"><b>Sekolah Terintervensi</b> : <?php echo number_format($row->intervensi_n+$row->intervensi_s); ?></li>'+
											'<li class="list-group-item text-danger"><b>Sekolah Keseluruhan</b> : <?php echo number_format($row->_n+$row->_s)." (".number_format($row->_persen,2)."%)"; ?></li>'+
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
							var popup = L.popup();
							peta.on('click', function(e){
							popup
									.setLatLng(e.latlng)
									.setContent("<ul class='list-group'>" +
											"<li class='list-group-item'>"+
											"<?php echo $row->wil; ?>"+
											"<b><?php echo " (".number_format($row->_persen,2)."%)"; ?></b></li>" +
											"<li class='list-group-item list-group-item-success'>Sekolah Terintervensi : <?php echo number_format($row->intervensi_n+$row->intervensi_s); ?></li>" +
											"<li class='list-group-item list-group-item-info'>Sekolah Keseluruhan : <?php echo number_format($row->_n+$row->_s)." (".number_format($row->_persen,2)."%)"; ?></li>" +
											"</ul>")
									.openOn(map);
							});
					}
					}).addTo(map);
					});
		<?php $i++; endforeach; ?>
		
		<?php foreach ($dataMap->result() as $row): ?>
				var title = '<div>' +
						'<h5><a href="<?php echo base_url(); ?>home/profil/<?php echo $row->sekolah_id; ?>" target="_blank"><?php echo $row->npsn; ?> - <?php echo $row->nama; ?></a></h5>' +
						'<div >' +
						'<?php echo $row->kec; ?><br/>' +
						'<li class="list-group-item text-success">Pembelajaran Paradigma Baru (2021) : <?php if($row->jns_1==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></li>' +
						'<li class="list-group-item text-success">Webinar (2021) : <?php if($row->jns_2==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></li>' +
						'<li class="list-group-item text-success">Workshop PIK (2021) : <?php if($row->jns_1==3){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></li>' +
						'<li class="list-group-item text-success">Bimtek Masa Pandemi (2020) : <?php if($row->jns_4==1){?><i class="rulycon-checkmark text-info"></i><?php }else{?><i class="rulycon-close text-red"></i><?php }?></li>' +
						'</div>'+
						'</div>';
						var marker = L.marker(L.latLng(<?php echo $row->lintang; ?>,<?php echo $row->bujur; ?>), {icon: L.icon({iconUrl:<?php if($row->status_id==1){?>'<?php echo base_url()."assets/leaflet/images/marker-icon-red.png";?>'<?php }else if($row->status_id==2){?>'<?php echo base_url()."assets/leaflet/images/marker-icon-green.png";?>'<?php }else if($row->status_id==3){?>'<?php echo base_url()."assets/leaflet/images/markerred.png";?>'<?php }else if($row->status_id==4){?>'<?php echo base_url()."assets/leaflet/images/markergreen.png";?>'<?php }?>})});
						marker.bindPopup(title);
						marker.addTo(<?php echo $row->status_; ?>);
						bounds.extend(marker.getLatLng());
		<?php endforeach; ?>
			map.addLayer(marker);

		
<?php } ?>


</script>