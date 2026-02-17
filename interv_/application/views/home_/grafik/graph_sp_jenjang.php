<script type="text/javascript">
const var1 = [<?php foreach($dashboardjenjang->result_array() as $row):?>
				'<?php echo number_format($row["intervensi_"], 0, ", ", "."); ?>',
				<?php endforeach;?>]
// console.log(var1)

const var2 = [<?php foreach($dashboardjenjang->result_array() as $row):?>
				'<?php echo $row["status_sekolah"];?>',
				<?php endforeach;?>]
// console.log(var2);
			
const var3 = [<?php foreach($dashboardjenjang->result_array() as $row):?>
				'<?php echo number_format($row["jml"], 0, ", ", "."); ?>',
				<?php endforeach;?>]
//console.log(var3);
// var rates = {'Category1':20,
                 // 'Category2':25,
                 // 'Category3':75};

// var var3 = var1.reduce((a, v) => ({ ...a, [v]: 0}), {})
// var var4 = var2.reduce((a, v) => ({ ...a, [v]: 0}), {})


let newObj1 = {};
for (let i = 0; i < var2.length; i++) {
  newObj1[var2[i]] = var1[i];
}

let newObj2 = {};
for (let i = 0; i < var2.length; i++) {
  newObj2[var2[i]] = var3[i];
}

$(function () {
	Highcharts.setOptions({
        colors: ['#FF9655','#64E572'],
		var1: [<?php foreach($dashboardjenjang->result_array() as $row):?>
				<?php echo $row["intervensi_"];?>,
				<?php endforeach;?>],
		var9: [<?php foreach($dashboardjenjang->result_array() as $row):?>
				<?php echo $row["jml"];?>,
				<?php endforeach;?>]
    });
    var chartJenjang = $('#chartJenjang').highcharts({
		chart: {
			type: 'column'
		},
		title: {
			text: 'Menurut Status Sekolah'
		},
		xAxis: {
			categories: [<?php foreach($dashboardjenjang->result_array() as $row):?>
				'<?php echo $row["status_sekolah"];?>',
				<?php endforeach;?>
			],
			crosshair: true
		},
		yAxis: {
			min: 0,
			title: {
				text: 'dalam persen'
			}
		},
		tooltip: {
			// headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
			//pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
				//'<td style="padding:0"><b>{point.y:.2f}% -  </b></td></tr>',
			// pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
				// '<td style="padding:0"><b>{series.data.usul_diterima}</b></td></tr>',
			// footerFormat: '</table>',
			shared: true,
			// useHTML: true
			formatter: function() {
                var s = '<b>'+ this.x +'</b><br/>';
                $.each(this.points, function(i, point) {
                    s += '<span style="color:'+point.series.color+'">'+point.series.name+'</span>: <b>'+point.y+'</b><br/>'
                });

				s = '<table><tr>'
				s += `<td style="font-size:1.2em">Sekolah Terintervensi: ${this.y}% - ${newObj1[this.x]}</td><br/>`
				s += `<td style="font-size:1.2em">Sekolah Keseluruhan: ${newObj2[this.x]}</td>`
				s += '</tr></table>'
				
                return s;
            },
		},
		plotOptions: {
			column: {
				pointPadding: 1,
				borderWidth: 5
			}
		},
		series: [{
			name: 'Sekolah Terintervensi',
			data: [<?php foreach($dashboardjenjang->result_array() as $row):?>
				<?php echo number_format($row["_persen"],2);?>,
				<?php endforeach;?>]
		}, {
			name: 'Sekolah Keseluruhan',
			data: [<?php foreach($dashboardjenjang->result_array() as $row):?>
				<?php echo 100;?>,
				<?php endforeach;?>]
		}]
    });
	//console.log(chartJenjang);
});
</script>

<div id="chartJenjang" style="width: 100%; height:469px;"></div>
