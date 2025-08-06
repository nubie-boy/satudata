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
			gridTextFamily:"Roboto",
		});
		
		setTimeout(() => {
			document.querySelector('#data_menurut_tema svg').setAttribute('height', '500');
		}, 300);


	// if($('#grafik_data_menurut_unit_kerja').length > 0)
	// 	// Morris bar chart
	// 	Morris.Bar({
	// 		element: 'grafik_data_menurut_unit_kerja',
	// 		data: grafik_3,
	// 		xkey: 'unit_kerja',
	// 		ykeys: ['total'],
	// 		labels: ['Total'],
	// 		barColors:['#0092ee'],
	// 		parseTime: false,
	// 		barRatio: 0.4,
	// 		xLabelAngle: 60,
	// 		pointSize: 1,
	// 		barOpacity: 1,
	// 		pointStrokeColors:['#0092ee'],
	// 		behaveLikeLine: true,
	// 		grid: false,
	// 		gridTextColor:'#878787',
	// 		hideHover: 'auto',
	// 		resize: true,
	// 		gridTextFamily:"Roboto"
	// 	});

	// 	setTimeout(() => {
	// 		document.querySelector('#grafik_data_menurut_unit_kerja svg').setAttribute('height', '800');
	// 	}, 300);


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
			ykeys: ['total'],
			labels: ['Total'],
			barColors: ['#0092ee'],
			barRatio: 0.4,
			xLabelAngle: 25,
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




	if( $('#grafik_data_menurut_unit_kerja_2').length > 0 ) {		
		var hBar = new Chart(ctx2, {
			type:"horizontalBar",
			data:data2,
			
			options: {
				responsive: true,
				// maintainAspectRatio: false,
				tooltips: {
					mode:"label"
				},
				scales: {
					yAxes: [{
						stacked: true,
						gridLines: {
							color: "rgba(33,33,33,0)",
						},
						ticks: {
							fontSize: 14,
        					fontStyle: 'bold',
							fontFamily: "Roboto",
							fontColor:"#525252ff"
						}
					}],
					xAxes: [{
						stacked: true,
						gridLines: {
							color: "rgba(33,33,33,0)",
						},
						ticks: {
							max: 150,
							fontFamily: "Roboto",
							fontColor:"#878787"
						}
					}],
					
				},
				elements:{
					point: {
						hitRadius:40
					}
				},
				animation: {
					duration:	3000,
					onComplete: function () {
						const chartInstance = this.chart;
						const ctx = chartInstance.ctx;

						ctx.font = Chart.helpers.fontString(
							15,
							Chart.defaults.global.defaultFontStyle,
							Chart.defaults.global.defaultFontFamily
						);
						ctx.textAlign = 'left';
						ctx.textBaseline = 'middle';
						ctx.fillStyle = '#000';

						this.data.datasets.forEach(function (dataset, i) {
							const meta = chartInstance.controller.getDatasetMeta(i);
							meta.data.forEach(function (bar, index) {
								const value = dataset.data[index];
								ctx.fillText(value, bar._model.x + 10, bar._model.y);
							});
						});
					}
				},
				legend: {
					display: false,
				},
				tooltip: {
					backgroundColor:'rgba(33,33,33,1)',
					cornerRadius:0,
					footerFontFamily:"'Roboto'"
				}
				
			}
		});
	}

});
