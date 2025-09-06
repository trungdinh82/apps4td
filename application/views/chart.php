<style>

input{width:170px;}
.class_all{display:none;}
#filter{width:250px;}
</style>

<script src="{assets}js/angular.min.js"></script>

<script>

$(function() {	
    $.ajax({
            type: "POST",
            url: '{site_url}/chart/showhand',
            data: {'name':'compare_year'},
            success: function (html_data) {
				$("#whole_page").append(html_data);
            },
            error: function (err) {				
				// alert(4)
            }
        });
});

// $number = Math.floor((Math.random() * 10000) + 10001);

// var $answer = prompt("Please input RIGHT KEY ("+ $number+")");
// $.post( '{site_url}manager/password', { 'answer': $answer, 'number' : $number},function(data){
// 		if( data != 'correct') location.reload();	
// 		else $('#whole_page').show();
// });


window.onload = function () {
	$("#whole_page").show()
	var chart;
	
	var startDay = 0;
	var endDay = 0;
	var special_value = 0;
	
	var buttonName = '';
	var mix = false;
	
	labelList = [];
	dataList = [];
	
	var myChart;
	
	window.cleanData = function(){
		
		if(mix){
			for(i=0; i<3; i++){
				labelList.push(' ');
				dataList.push(' ');
			}
		}else{
			//reset
			labelList = [];
			dataList = [];	
		}
		
		
	}
	
	window.getDate = function( className ){
		startDay = $('.'+className+' input:eq(0)').val();
		endDay = $('.'+className+' input:eq(1)').val();
		cleanData();
	}

	$('#compare_day').click(function(){
		buttonName = 'compare_day';
		$('.class_all').hide();
		$('.compare_day').show(500);
	});	
	
	$('#compare_month').click(function(){
		buttonName = 'compare_month';
		$('.class_all').hide();
		$('.compare_month').show(500);
	});
	
	$('#compare_oneDay').click(function(){
		buttonName = 'compare_oneDay';
		$('.class_all').hide();
		$('.compare_oneDay').show(500);
	});
	
	$('#compare_year').click(function(){
		buttonName = 'compare_year';
		$('.class_all').hide();
		$('.compare_year').show(500);
	});
	
	$('#mix').click(function(){
		var mixValue = $(this).text();
		mix = !mix;
		if(mixValue=='Mix'){
			$(this).removeClass('btn-danger').addClass('btn-success').text('UnMix');
		}else{
			$(this).removeClass('btn-warning').addClass('btn-success').text('Mix');
		}
	});
		
	$('#filter').click(function(){
		$("#spinner").show()	

		switch(buttonName){
			case 'compare_day':
					compare_day();
				break;
			
			case 'compare_month':
					compare_month();
				break;
				
			case 'compare_oneDay':
					compare_oneDay();
				break;
			case 'compare_year':
					compare_year();
				break;	
		}
		
	});
	
	window.build_pie_chart = function(title, legendData, seriesData, selected){
		
		option = {
			title : {
				text: title,
				subtext: '',//'Sub title',
				x:'center'
			},
			tooltip : {
				trigger: 'item',
				formatter: "{a} of {b} : ${c} ({d}%)"
			},
			legend: {
				type: 'scroll',
				orient: 'vertical',
				right: 10,
				top: 20,
				bottom: 20,
				data: legendData,

				selected: selected
			},
			series : [
				{
					name: 'Revenue',
					type: 'pie',
					radius : '55%',
					center: ['40%', '50%'],
					data: seriesData,
					itemStyle: {
						emphasis: {
							shadowBlur: 10,
							shadowOffsetX: 0,
							shadowColor: 'rgba(0, 0, 0, 0.5)'
						}
					}
				}
			]
		};
		drawChart(option);
	}
	
	window.build_bar_Chart = function(title, labelList, dataList){
		// specify chart configuration item and data
		option = {
			title : {
				text: title,
				subtext: ''//'Sub title'
			},
			tooltip : {
				trigger: 'axis',
				formatter: "{a} of {b}: ${c}" //<br/>
			},
			legend: {
				data:['legend 1','legend 1']
			},
			toolbox: {
				show : true,
				feature : {
					dataView : {show: true, readOnly: false},
					magicType : {show: true, type: ['line', 'bar']},
					restore : {show: true},
					saveAsImage : {show: true}
				}
			},
			calculable : true,
			xAxis : [
				{
					type : 'category',
					data : labelList
				}
			],
			yAxis : [
				{
					type : 'value'
				}
			],
			series : [
				{
					name:'Revenue',
					type:'bar',
					data: dataList ,
					markPoint : {
						data : [
							{type : 'max', name: 'Max Revenue'},
							{type : 'min', name: 'Min Revenue'}
						]
					},
					markLine : {
						data : [
							{type : 'average', name: 'Average'}
						]
					}
				}
			]
		};


		// use configuration item and data specified to show chart
		drawChart(option);
	}
	
	window.drawChart = function(option){
		// based on prepared DOM, initialize echarts instance
		var myChart = echarts.init(document.getElementById('main'));
		myChart.setOption(option);
	}
	
	window.compare_year = function(){
		
		special_value = $('.compare_year select:eq(0)').val();
		
		title = "Revenue of year "+special_value;
		
		cleanData();
		
		$.ajax({
            type: "POST",
            url: '{site_url}/chart/build_in',
            data: {'name':'compare_year', 'year':special_value},
            success: function (html_data) {
				$("#spinner").hide()
				if(html_data.length > 0){
					console.log(html_data)
					
					datas = JSON.parse(html_data);
					length = datas.length;
					var selected = [];
					
					for( i = 0; i < length; i++){
						name = datas[i]['DATE_TYPE'];
						
						labelList.push( name );
						dataList.push({
								name: name, 
								value: (parseFloat(datas[i]['TOTAL'])).toFixed(2)								
							});	
						selected[name] = i < 3;
					}
					//alert(dataList)
					build_pie_chart(title, labelList, dataList, selected);
				}else{
					alert("Data is empty")
				}			
            },
            error: function (err) {
				// alert(err)
				// alert(4)
				$("#spinner").hide()
            }
        });
	
	}
	
	window.compare_oneDay = function(){
		getDate('compare_oneDay');
		special_value = $('.compare_oneDay select:eq(0)').val();
		
		weekdayList = [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday','Sunday' ];
		
		title = "Revenue of every "+weekdayList[special_value] +" (from " + startDay + " to " + endDay +")";
		
		$.ajax({
            type: "POST",
            url: '{site_url}/chart/build_in',
            data: {'name':'compare_oneDay', 'startDay':startDay, 'endDate':endDay, 'weekday':special_value},
            success: function (html_data) {
				$("#spinner").hide()
				if(html_data.length > 0){
					//alert(html_data)
					
					datas = JSON.parse(html_data);
					length = datas.length;
					
					for( i = 0; i < length; i++){
						labelList.push( datas[i]['DATE_TYPE2'] );						
						dataList.push( (parseFloat(datas[i]['TOTAL'])).toFixed(2) );						
					}
					build_bar_Chart(title, labelList, dataList);
				}else{
					alert("Data is empty")
				}				
            },
            error: function (err) {
				// alert(err)
				$("#spinner").hide()
            }
        });
		
	}
	
	window.compare_day = function(){
		getDate('compare_day');
		
		title = "Detail Revenue of Days (from " + startDay + " to " + endDay +")";
		
		$.ajax({
            type: "POST",
            url: '{site_url}/chart/build_in',
            data: {'name':'compare_day', 'startDay':startDay, 'endDate':endDay},
            success: function (html_data) {
				$("#spinner").hide()
				if(html_data.length > 0){
					//alert(html_data)
					datas = JSON.parse(html_data);
					length = datas.length;
					
					for( i = 0; i < length; i++){
						labelList.push( datas[i]['DATE_TYPE2'] );
						dataList.push( (parseFloat(datas[i]['TOTAL'])).toFixed(2) );				
					}
					build_bar_Chart(title, labelList, dataList);
				}else{
					alert("Data is empty")
				}			
            },
            error: function (err) {
				// alert(err)
				$("#spinner").hide()
            }
        });
	};	
	
	
	window.compare_month = function(){
		
		getDate('compare_month');
		
		title = "Detail Revenue of Months from " + startDay + " to " + endDay;
		
		$.ajax({
            type: "POST",
            url: '{site_url}/chart/build_in',
            data: {'name':'compare_month', 'startDay':startDay, 'endDate':endDay},
            success: function (html_data) {
				$("#spinner").hide()
				console.log(html_data)
				if(html_data.length > 0){
					
					datas = JSON.parse(html_data);
					length = datas.length;
					for( i = 0; i < length; i++){
						labelList.push( datas[i]['DATE_TYPE'] );
						dataList.push( (parseFloat(datas[i]['TOTAL'])).toFixed(2) );
					}
					build_bar_Chart(title, labelList, dataList);
				}else{
					alert("Data is empty")
				}			
            },
            error: function (err) {
				// alert(err)
				$("#spinner").hide()
            }
        });
	};
}
</script>



<div id="whole_page" style="display:none">

	<div class="row" style="margin-top:10px;" ng-app="myApp" ng-controller="myCtrl" >
	<div class="col-md-3">
		<h2>Chart Report</h2>
		<a href="javascript:void(0)" class="btn btn-warning" id="compare_day">Days</a>
		&nbsp;
		<a href="javascript:void(0)" class="btn btn-warning" id="compare_month">Month</a>
		&nbsp;
		<a href="javascript:void(0)" class="btn btn-warning" id="compare_oneDay">Weekday</a>
		&nbsp;
		<a href="javascript:void(0)" class="btn btn-warning" id="compare_year">Year</a>
		<br>
		
		<a href="javascript:void(0)" class="btn btn-danger" id="mix" style="margin-top:10px;">Mix</a>
		
		<hr>
		<div class="compare_day class_all">
			<input type="date" id="startDate" value="">
			&nbsp;
			<input type="date" id="endDate" value="">
		</div>
		<div class="compare_month class_all">
			<input type="month" value="">
			&nbsp;
			<input type="month" value="">
		</div>
		<div class="compare_oneDay class_all">
			
			<input type="date">
			&nbsp;
			<input type="date">
			<br>
			<select>
				<option ng-repeat="day in weekDays" value="{{ day.values }}" ng-selected="2021">{{ day.name }}</option>
			</select>	
		</div>
		
		<div class="compare_year class_all">
			<select>
				<option ng-repeat="year in year_list" value="{{ year }}" >{{year}}</option>
			</select>
		</div>
		
		
		<hr>
		<button class="btn btn-primary" id="filter">Search</button>
	</div>
	<!--div class="col-md-9" id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div!-->
		<div class="col-md-9" id="main" style="height:600px;"></div>
	</div>  
</div>

<div id="spinner" style="display:none;">
	<img src="{assets}images/spinner.gif" style="position: absolute;top:10em;left:50em;"/>
</div>


<script>
	
// for angular
	
	var app = angular.module("myApp", []);

	app.controller("myCtrl", function($scope) {
		var year_list = [];
		
		var future_year = 2031;
		for(i=2017; i<future_year;i++ ){
			year_list.push(i);
		}
		
		var weekDays =  
			[	{values:0, name:'Monday'},
				{values:1, name:'Tueday'},
				{values:2, name:'Wednesday'},
				{values:3, name:'Thursday'},
				{values:4, name:'Friday'},
				{values:5, name:'Saturday'},
				{values:6, name:'Sunday'}	];
		
		$scope.year_list = year_list;
		$scope.weekDays = weekDays;
	});

</script>

