<style>
  .reportDate span{color:blue; font-weight:bolder; cursor:hand; cursor:pointer;margin-right:15px;}
  .input_day{width:100px;font-weight:bold;color:red;padding-left:5px;}
</style>

<link rel="stylesheet" href="{assets}css/jquery.dataTables.min.css">
<script src="{assets}js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="{assets}css/slidebars.css">
<link rel="stylesheet" href="{assets}css/stylebars.css">

<div id="whole_page" style="display:none">

	<div style="margin:10px 0px 10px 0px;">
		<button class="js-toggle-bottom-slidebar">
			<span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>&nbsp;&nbsp;
			<b>Menu</b>
		</button>
	</div>

	<div off-canvas="slidebar-4 bottom push">
		
		<div style="float:left;">
			<a href="{site_url}main" class="btn btn-danger" role="button">Main Page</a> 	&nbsp;&nbsp;
			<a href="{site_url}waiter" class="btn btn-success" role="button">Waiter</a>	&nbsp;&nbsp;
			<a href="{site_url}kitchen" class="btn btn-danger" role="button">Kitchen</a>	&nbsp;&nbsp;
			<a href="{site_url}cashier" class="btn btn-success" role="button">Cashier</a>	&nbsp;&nbsp;
			<a href="{site_url}manager" class="btn btn-danger" role="button">Manager</a>	&nbsp;&nbsp;
		</div>
				
		
		<div style="float:right">
			<a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>&nbsp;&nbsp;
			<button class="js-toggle-bottom-slidebar btn btn-danger">Close Menu</button>&nbsp;&nbsp;&nbsp;&nbsp;				
		</div>
		
		<br clear="both">
		<hr>
	</div>

	<div style="margin-bottom:10px;margin-top:10px;">
		  
			
	</div>

	<div class="reportDate" id="TopOfReport">
		<div style="margin-bottom:8px;">
		  <b>Date Range:</b> <span ref="today">Today</span> 
					  <span ref="yesterday">Yesterday</span>
					  <span ref="two_ago">2 Day Ago</span>
					  <span ref="seven_days">Last 7 days</span>
					  <span ref="thirty_days">Last 30 days</span>
		</div>
		<p style="font-weight: bold;">
			<b>Date from:</b> <input type="text" id="fromDate" class="input_day"> - {openTime} &nbsp;&nbsp;&nbsp;
			<b>to:</b> <input type="text" id="toDate" class="input_day"> - 11:59 pm&nbsp;&nbsp;| &nbsp;
			<button type="button" class="btn btn-primary" id="searchReport">Get Reports</button>
			<button type="button" class="btn btn-primary" id="download_running_detail">Download Detail</button>
			<button type="button" class="btn btn-primary" id="download_running_detail_daily">Download Summary</button>
		</p>
		<div>
			<button type="button" class="btn btn-primary" id="prevDay">Previous Day</button>
			<button type="button" class="btn btn-primary" id="nextDay">Next Day</button>
		</div>
	</div>
				
				


	<hr>
	<div class="reportDate">
		<ul class="nav nav-tabs">
		  <li class="active"><a data-toggle="tab" href="#payment">Payment Order</a></li>
		  <li><a data-toggle="tab" href="#best_sale">Best Sale</a></li>
		  <!--<li><a data-toggle="tab" href="#somethingelse">Something else</a></li>-->
		</ul>
		
		
		<div class="tab-content">
		  <div id="payment" class="tab-pane fade in active">
			<h3>Payment &nbsp; </h3>
			<p id="payment_report"></p>
			<div id="detail_report"></div>
		  </div>
		  <div id="best_sale" class="tab-pane fade">
			<!-- Categogy -->
			<div id="accordion">
			  &nbsp;
			</div>
			<!-- END category -->
		  </div>
		  <!--
		  <div id="somethingelse" class="tab-pane fade" style="padding:5px;">
					<button type="button" class="btn btn-primary" id="saveToUSB">Save to USB</button>
								  <p id="somethingelse_report"></p>
				</div>-->
		  
		</div>
		
	</div>
	<div align="right"> 
		<a href="#TopOfReport"><button type="button" class="btn btn-default" aria-label="Left Align">
			  <span class="glyphicon glyphicon-arrow-up glyphicon-align-left" aria-hidden="true"></span>
		</button></a>
	</div>

</div>

<script type="text/javascript">
    $(function () {
       $( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy', changeMonth: true, changeYear: true });
       $( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy', changeMonth: true, changeYear: true }).datepicker("setDate", new Date);
    });
</script>

<script>
    
/*
$number = Math.floor((Math.random() * 10000) + 10001);


var $answer = prompt("Please input RIGHT KEY ("+ $number+")");
$.post( '{site_url}manager/password', { 'answer': $answer, 'number' : $number},function(data){
		if( data != 'correct') location.reload();	
		else $('#whole_page').show();
});
*/
$('#whole_page').show();

var weekday = new Array(7);
weekday[0]=  "Sunday";
weekday[1] = "Monday";
weekday[2] = "Tuesday";
weekday[3] = "Wednesday";
weekday[4] = "Thursday";
weekday[5] = "Friday";
weekday[6] = "Saturday";

$(function(){
  
  i = 0;	
  $("#prevDay").click(function(){
  		i--;
  		$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", i);
    	$( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", i);
    	$('#searchReport').click();
  }); 	
  
  $("#nextDay").click(function(){
  		i++;
  		if(i>0) i = 0;
  		if( i==0){
  			$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", new Date());
          	$( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", new Date());
  		}else{
  			$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", i);
    		$( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", i);
  		}
  		$('#searchReport').click();
  		
  });
	
  $('.reportDate span').click(function(){
    attr = $(this).attr('ref');
    switch(attr){
      case 'today':
          $( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", new Date());
          $( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", new Date());
        break;
        
      case 'yesterday':
     		
			$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", -1);
      		$( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", -1);
			
        break; 
        
      case 'two_ago':
     		
			$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", -2);
      		$( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", -2);
			
        break;   
        
      case 'seven_days':
          $( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", -7);
          $( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", new Date());
        break; 
        
      case 'thirty_days':
          $( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", -30);
          $( "#toDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", new Date());
        break;      
      
    }
    
    $('#searchReport').click();
    
    
  });
	
	// for first search
	
	$('#searchReport').click(function(){
		fromDate = $('#fromDate').val();
		toDate = $('#toDate').val();
		$('#payment_report').html("<div align='center'><img src='{assets}images/loading.gif' /></div>");
		$('#accordion').html("<div align='center'><img src='{assets}images/loading.gif' /></div>");
		
		if( fromDate.length > 0 && toDate.length > 0){

	        $.ajax({
	              url: '{site_url}manager/search_report',
	              type: "post",
	              data: {'toDate':toDate, 'fromDate':fromDate},
	              success: function (data) {
	                if(!data) 
	                	data = "No record can find";
	                else{
	                
	                	var d1 = new Date(fromDate);
	                	var d2 = new Date(toDate);
						
	                	if( isNaN(d1.getDay()) ){
	                		tmp_fromDate = fromDate.replace("-", "/");
	                		tmp_fromDate = tmp_fromDate.replace("-", "/");
	                		
	                		tmp_toDate = toDate.replace("-", "/");
	                		tmp_toDate = tmp_toDate.replace("-", "/");
	                		
	                		var d1 = new Date(tmp_fromDate);
	                	    var d2 = new Date(tmp_toDate);
	                	}
	                	
	                	data = "<br><h4 style='color:red;'><b>From</b>: <span style='color:blue;'>"+weekday[d1.getDay()]+"</span>"+fromDate+" 11:00 am <b>To</b>: <span style='color:blue;'>"+weekday[d2.getDay()]+"</span>"+toDate+" 11:59 pm </h4>"+data;
	                
	                }
	                $('#detail_report').html('');
	                $('#payment_report').html(data);
	              },
	              error: function (err) {
	          // alert(err)
	              }
	        });
	        
	        
	        // get categories
	        //$('#accordion').html("<span class='icon-spinner icon-spin icon-large pull-right'></span>");
	        
			$.ajax({
	              url: '{site_url}manager/search_categories',
	              type: "post",
	              data: {'toDate':toDate, 'fromDate':fromDate},
	              success: function (data) {
	                if(!data) 
	                	data = "No record can find";
	                else{
	                	//data = "<br><h4 style='color:red;'><b>From</b>: "+fromDate+" 11:00 am <b>To</b>: "+toDate+" 11:59 pm </h4>"+data;
	                	var d1 = new Date(fromDate);
	                	var d2 = new Date(toDate);
	                	if( isNaN(d1.getDay()) ){
	                		tmp_fromDate = fromDate.replace("-", "/");
	                		tmp_fromDate = tmp_fromDate.replace("-", "/");
	                		
	                		tmp_toDate = toDate.replace("-", "/");
	                		tmp_toDate = tmp_toDate.replace("-", "/");
	                		
	                		var d1 = new Date(tmp_fromDate);
	                	    var d2 = new Date(tmp_toDate);
	                	}
	                	data = "<br><h4 style='color:red;'><b>From</b>: <span style='color:blue;'>"+weekday[d1.getDay()]+"</span>"+fromDate+" {openTime} <b>To</b>: <span style='color:blue;'>"+weekday[d2.getDay()]+"</span>"+toDate+" 11:59 pm </h4>"+data;
	                }
	                $('#accordion').html(data);
	                $( "#accordion" ).accordion( "refresh" );
	              },
	              error: function (err) {
	          //alert(err)
	              }
	        });
	        
		}else{
			alert("Please input choose date for From and To Input !")
		}
		
		
	});
	
	$('#saveToUSB').click(function(){
		fromDate = $('#fromDate').val();
		toDate = $('#toDate').val();
		
		window.location.assign("{site_url}manager/download/"+fromDate+"/"+toDate);
	});
	
	
	
	window.running_detail = function(){
		from = $( "#fromDate" ).val();
		to = $( "#toDate" ).val();
		$('#detail_report').html("<div align='center'><img src='{assets}images/loading.gif' /></div>");
		
		$.ajax({
	              url: '{site_url}manager/return_report',
	              type: "post",
	              data: {'toDate':toDate, 'fromDate':fromDate, 'type':'search_report', 'action':'payment'},
	              success: function (data) {
	                $('#detail_report').html(data).focus();
	                
	                $('#table_detail').DataTable();
	              },
	              error: function (err) {
	          // alert(err)
	              }
	        });
		
	}
	
	$("#download_running_detail").click(function(){
		from = $( "#fromDate" ).val();
		to = $( "#toDate" ).val();
	    if( from.length > 0 && to.length > 0){
	    	open("{site_url}manager/download_return_report/"+from+"/"+to );
	    }else{
	    	alert("Please input date for From and To input ?");
	    }
	   	
	}); 
	
	
	$("#download_running_detail_daily").click(function(){
		from = $( "#fromDate" ).val();
		to = $( "#toDate" ).val();
	    if( from.length > 0 && to.length > 0){
	    	open("{site_url}manager/download_return_report_daily/"+from+"/"+to );
	    }else{
	    	alert("Please input date for From and To input ?");
	    }
	   	
	});
	
	
	// print detail
	window.printOrder = function(key, type, tax){		
		if(type == 'data')
			open("{site_url}manager/printorderFromDatabase/"+key+'/'+tax, '_blank','height=450, width=400, directories=no,titlebar=no,toolbar=no,location=no,status=no,menubar=no');
		else
			open("{site_url}loading/print_payment2/"+key, '_blank','height=450, width=400, directories=no,titlebar=no,toolbar=no,location=no,status=no,menubar=no');
	};
	
	// for refund order
	window.refund_detail = function(){
		from = $( "#fromDate" ).val();
		to = $( "#toDate" ).val();
		$('#detail_report').html("<div align='center'><img src='{assets}images/loading.gif' /></div>");
		
		$.ajax({
	              url: '{site_url}manager/search_refund_report',
	              type: "post",
	              data: {'toDate':toDate, 'fromDate':fromDate},
	              success: function (data) {
	                $('#detail_report').html(data).focus();
	                
	                $('#table_detail').DataTable();
	              },
	              error: function (err) {
	          // alert(err)
	              }
	        });
		
	}
	
	// for delete order
	window.show_detail = function( detail_type ){
		from = $( "#fromDate" ).val();
		to = $( "#toDate" ).val();
		$('#detail_report').html("<div align='center'><img src='{assets}images/loading.gif' /></div>");
		
		$.ajax({
	              url: '{site_url}manager/return_report',
	              type: "post",
	              data: {'toDate':toDate, 'fromDate':fromDate, 'type':'search_report', 'action':detail_type},
	              success: function (data) {
	                $('#detail_report').html(data).focus();
	                
	                $('#table_detail').DataTable();
	              },
	              error: function (err) {
	          // alert(err)
	              }
	        });
		
	}
	
	$( "#accordion" ).accordion({
      heightStyle: "content"
    });
	
});		
	
	window.close_date = function(){
		
		$.ajax({
              url: '{site_url}configs/done_day',
              type: "post",
              data: {'action':"from_report"},
              success: function (data) {
                	// alert(data)
              },
              error: function (err) {
          			// alert(err)
              }
        });
	}
	
	close_date();
	
</script>

<script src="{assets}js/slidebars.js"></script>
<script src="{assets}js/scriptbars.js"></script>