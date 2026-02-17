<?php foreach($detailwilayah->result() as $row2):
	$id_level_wilayah = $row2->id_level_wilayah;
endforeach;?>

<script type="text/javascript">
$(function () {
	Highcharts.setOptions({
		colors: ['#f0ad4e','#5bc0de','#d9534f','#428bca','#31b0d5','#357ebd']
	});
    $(document).ready(function () {
        $('#chartPie').highcharts({
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false
            },
            title: {
                text: 'Menurut Asal Bantuan<br>Tahun 2020 s/d 2022'
            },
            tooltip: {
        	    pointFormat: '{series.name}: <b>{point.percentage:.2f}%</b> - <b>{point.y} Sekolah</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: false
						},
                    showInLegend: true
                }
            },
            series: [
			{
                type: 'pie',
                name: 'Prosentase',
                data: [
				<?php foreach($dashboardPie->result() as $row):?>
				{
					name: '<b>DAK</b>',
					y: <?php echo $row->_dak;?>,
					color: Highcharts.getOptions().colors[0] // Jane's color
				}, {
					name: '<b>Dit. SMP</b>',
					y: <?php echo $row->_pusat;?>,
					color: Highcharts.getOptions().colors[1] // John's color
				}, {
					name: '<b>Dit. SMP & DAK</b>',
					y: <?php echo $row->_dak_pusat;?>,
					color: Highcharts.getOptions().colors[3] // John's color
				}, {
					name: '<b>Belum Ter-intervensi</b>',
					y: <?php echo $row->belum;?>,
					color: Highcharts.getOptions().colors[2] // John's color
				}
				<?php endforeach;?>
                ]
            }],
			exporting: { enabled: false }
        });
    });
});
</script>

<div id="chartPie" style="width: 100%; height:500px;"></div>