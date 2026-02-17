<?php foreach($detailwilayah->result() as $row2):
	$id_level_wilayah = $row2->id_level_wilayah;
endforeach;?>

<script type="text/javascript">
$(function () {
    $('#chartMen').highcharts({
        chart: {
            type: 'bar'
        },
		title: {
			text: 'Menurut Wilayah'
		},
		subtitle: {
			text: false
		},
        xAxis: {
            categories: [<?php foreach($dataShape->result_array() as $row):?>
				<?php if($id_level_wilayah<2){?>
					'<a href="<?php echo base_url(); ?>index.php/home/index/<?php echo $row["kode_wilayah"]; ?>"><?php echo $row["wil"];?></a>',
				<?php }else{?>
					'<?php echo $row["wil"];?>',
				<?php }?>
			<?php endforeach;?>],
            
            labels: {
                enabled:true,
				style: {
                    fontSize:'10px'
                }
            },
			distance: 1
        },
        yAxis: {
            min: 0,
            title: {
                text: null,
                align: 'high'
            },
            labels: {
                enabled:false
            }
        },
        tooltip: {
			headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
			pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
				'<td style="padding:0"><b>{point.y:.2f} </b></td></tr>',
			footerFormat: '</table>',
			shared: true,
			useHTML: true

		},
        plotOptions: {
            bar: {
                dataLabels: {
                    enabled: false
                }
            }
        },
        legend: {
            layout: 'vertical',
            align: 'right',
            verticalAlign: 'top',
            x: -40,
            y: 80,
            floating: true,
            borderWidth: 1,
            backgroundColor: ((Highcharts.theme && Highcharts.theme.legendBackgroundColor) || '#FFFFFF'),
            shadow: true
        },
        credits: {
            enabled: false
        },
		legend: {
            enabled: false
        },exporting: {
			enabled: false
		},
        series: [{
            name: '% Ter-intervensi',
            data: [
			<?php foreach($dataShape->result_array() as $row):?>
				{	
					y: <?php echo $row["_persen"];?>,
					<?php if($row["kuantil"]==4){?>
					color: '#E7844D' // color: '#d9534f'
					<?php }else if($row["kuantil"]==3){?>
					color: '#E1E54B' // color: '#f0ad4e'
					<?php }else if($row["kuantil"]==1){?>
					color: '#89C764' // color: '#5cb85c'
					<?php }else if($row["kuantil"]==2){?>
					color: '#6AADD7' // color: '#5bc0de'
					<?php }?>
				},
				<?php endforeach;?>
			]
        }]
    });
});
</script>

<div id="chartMen" style="width: 100%; height:628px;"></div>