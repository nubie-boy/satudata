/*Morris Init*/
$(function() {
	"use strict";

	if($('#data_statistik_publish').length > 0)
		Morris.Line({
			element: 'data_statistik_publish',
			data: grafik_1,
			xkey: 'period',
			ykeys: ['total',],
			labels: ['Total'],
			parseTime: false,
			pointSize: 2,
			fillOpacity: 0,
			lineWidth:2,
			pointStrokeColors:['#0092ee'],
			behaveLikeLine: true,
			grid: false,
			hideHover: 'auto',
			lineColors: ['#0092ee'],
			resize: true,
			gridTextColor:'#878787',
			gridTextFamily:"Roboto"
			
		});

	if($('#data_menurut_tema').length > 0)
		// Morris bar chart
		Morris.Bar({
			element: 'data_menurut_tema',
			data: grafik_2,
			xkey: 'tema',
			ykeys: ['total'],
			labels: ['Total'],
			barColors:['#0092ee'],
			parseTime: false,
			barRatio: 0.4,
			xLabelAngle: 50,
			pointSize: 1,
			barOpacity: 1,
			pointStrokeColors:['#0092ee'],
			behaveLikeLine: true,
			grid: false,
			gridTextColor:'#878787',
			hideHover: 'auto',
			resize: true,
			gridTextFamily:"Roboto"
		});

		setTimeout(() => {
			document.querySelector('#data_menurut_tema svg').setAttribute('height', '600');
		}, 100);


	if($('#grafik_data_menurut_unit_kerja').length > 0)
		// Morris bar chart
		Morris.Bar({
			element: 'grafik_data_menurut_unit_kerja',
			data: grafik_3,
			xkey: 'unit_kerja',
			ykeys: ['total'],
			labels: ['Total'],
			barColors:['#0092ee'],
			parseTime: false,
			barRatio: 0.4,
			xLabelAngle: 50,
			pointSize: 1,
			barOpacity: 1,
			pointStrokeColors:['#0092ee'],
			behaveLikeLine: true,
			grid: false,
			gridTextColor:'#878787',
			hideHover: 'auto',
			resize: true,
			gridTextFamily:"Roboto"
		});

		setTimeout(() => {
			document.querySelector('#grafik_data_menurut_unit_kerja svg').setAttribute('height', '600');
		}, 100);


	if($('#grafik_publikasi_infografis').length > 0)
		// Morris bar chart
		Morris.Bar({
			element: 'grafik_publikasi_infografis',
			data: grafik_4,
			xkey: 'tahun',
			ykeys: ['publikasi', 'infografis'],
			labels: ['Publikasi', 'Infografis'],
			barColors:['#0092ee', '#f75b36'],
			barOpacity:1,
			hideHover: 'auto',
			grid: false,
			resize: true,
			gridTextColor:'#878787',
			gridTextFamily:"Roboto"
		});

	
	if($('#grafik_download_data').length > 0)
		// Morris bar chart
		Morris.Bar({
			element: 'grafik_download_data',
			data: grafik_5,
			xkey: 'bulan',
			ykeys: ykeys,
			labels: labels,
			barColors: barColors,
			barRatio: 0.4,
			xLabelAngle: 35,
			pointSize: 1,
			barOpacity: 1,
			pointStrokeColors:['#0092ee'],
			behaveLikeLine: true,
			grid: false,
			gridTextColor:'#878787',
			hideHover: 'auto',
			resize: true,
			gridTextFamily:"Roboto"
		});

});
