
<div style="margin:10px;">
	
	<button type="button" class="btn btn-primary" id="report" >Report</button>
	<button type="button" class="btn btn-primary" id="manage" >Manage</button>		
	&nbsp;&nbsp;&nbsp;&nbsp;
	<!-- <button type="button" class="btn btn-primary" id="doneday" >Done a day</button> -->
	
</div>

<div class="doneElement">
	<select id="choose_waiter">
			<option value="">-- Please choose a waiter --</option>
		{waiter_array}
			<option value="{nickname}">{name}</option>
		{/waiter_array}
			<option value="all_user">-- Show All --</option>
	</select>
</div>

<div class="reportDate">
    <p>
    	Date from: <input type="text" id="fromDate"> &nbsp;
    	to: <input type="text" id="toDate">
    	<button type="button" class="btn btn-primary" id="searchReport" >Search</button>
    </p>
    
</div>
              
        <script type="text/javascript">
            $(function () {
               $( "#fromDate" ).datepicker({ dateFormat: 'dd MM yy',  });
               $( "#toDate" ).datepicker({ dateFormat: 'dd MM yy',  }).datepicker("setDate", new Date().getDay+0); 
            });
        </script>

<hr>
<div class="reportDate">
	<ul class="nav nav-tabs">
	  <li class="active"><a data-toggle="tab" href="#payment">Payment Order</a></li>
	  <li><a data-toggle="tab" href="#pending">Pending Order</a></li>
	  <li><a data-toggle="tab" href="#somethingelse">Something else</a></li>
	</ul>
	
	<div class="tab-content">
	  <div id="payment" class="tab-pane fade in active">
	    <h3>Payment</h3>
	    <p id="payment_report"></p>
	  </div>
	  <div id="pending" class="tab-pane fade">
	    <h3>Pending Order</h3>
	    <hr>
	    <p id="pending_report"></p>
	  </div>
	  <div id="somethingelse" class="tab-pane fade">
	    <h4><p id="saveToUSB">Save Data to USB</p></h4>
	     <p id="somethingelse_report"></p>
	  </div>
	</div>
	
</div>

<!-- start doneElement -->
<div class="doneElement">
	<ul class="nav nav-tabs">
	  <li class="active"><a data-toggle="tab" href="#home">Home</a></li>
	  <li><a data-toggle="tab" href="#menu1">Edit Order</a></li>
	  <li><a data-toggle="tab" href="#menu2">Payment Order</a></li>
	</ul>
	
	<div class="tab-content">
	  <div id="home" class="tab-pane fade in active">
	    <h3>HOME</h3>
	    <p>Brief a little about function for this page</p>
	  </div>
	  <div id="menu1" class="tab-pane fade">
	    <h3>Edit Order</h3>
	    <hr>
	    <p id="order_delete_list"></p>
	  </div>
	  <div id="menu2" class="tab-pane fade">
	    <h3>Payment Order</h3>
	     <p id="payment_order_list"></p>
	  </div>
	</div>
	
	<!-- Modal -->
	  <!-- <div class="modal fade" id="myModal" role="dialog">
	    <div class="modal-dialog">
	 -->    
	      <!-- Modal content-->
	      <!-- <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title modal-title1">Would you like to be done all today?</h4>
	        </div>
	        <div class="modal-body">
	          <button type="button" class="btn btn-default doneAllday" data-dismiss="modal">Done</button>
	          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>
	  
	<a data-toggle="modal" href="#myModal" id="showAlert" style="display: none;">show alert</a>
	-->
</div>

<!-- End doneElement -->

<script>

$(function(){
	$('#choose_waiter').change(function(){
		
		nickname = $(this).val();
		
		if(!nickname){
			$('#order_delete_list, #payment_order_list').html("");
			return;
		} 
		
		// show list of chosen waiter
		$.ajax({
            type: "POST",
            url: '{site_url}loading',
            data: {'type':'loading_for_manage', 'nickname': nickname, 'paymentType':'no'},
            success: function (data) {
            	$('#order_delete_list').html(data);
            },
            error: function (err) {
				// alert(err)
            }
        });
        
        // show list of payment
		$.ajax({
            type: "POST",
            url: '{site_url}loading',
            data: {'type':'loading_for_manage', 'nickname': nickname, 'paymentType':'yes'},
            success: function (data) {
            	$('#payment_order_list').html(data);
            },
            error: function (err) {
				// alert(err)
            }
        });
     
	})
	
	window.deleteOrder = function(element, time){
		$.ajax({
            type: "POST",
            url: '{site_url}loading',
            data: {'type':'delete_order', 'time_id':time},
            success: function (data) {
            	if(data)
            		$(element).parent().hide();
            },
            error: function (err) {
				// alert(err)
            }
        });
	}
	
	// $('#doneday').click(function(){
		// $('#myModal').modal();
	// })
	
	// $('.doneAllday').click(function(){
		// window.location.assign("{site_url}manage/closeday")
	// })
	
	$('.reportDate, #manage').hide();
	
	$('#report').click(function(){
		$('.doneElement').hide();
		$('.reportDate').show();
		$(this).hide();
		$('#manage').show();
	})
	
	$('#manage').click(function(){
		$('.doneElement').show();
		$('.reportDate').hide();
		$(this).hide();
		$('#report').show();
	})
	
	$('#searchReport').click(function(){
		fromDate = $('#fromDate').val();
		toDate = $('#toDate').val();
		
		if( fromDate.length > 0 && toDate.length > 0){
			
			// for loading pay
			$.ajax({
	            type: "POST",
	            url: '{site_url}manage/search_report',
	            data: {'toDate':toDate, 'fromDate':fromDate, 'loading_type':'pay'},
	            success: function (data) {
	            	if(!data)	data = "No record can find";
	            	
	            	$('#payment_report').html(data);
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });
	        
	        // for loading unpay
	        $.ajax({
	            type: "POST",
	            url: '{site_url}manage/search_report',
	            data: {'toDate':toDate, 'fromDate':fromDate, 'loading_type':'unpay'},
	            success: function (data) {
	            	if(!data)	data = "No record can find";
	            		
	            	$('#pending_report').html(data);
	            		
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });
	       
	        // for something else
	        $.ajax({
	            type: "POST",
	            url: '{site_url}manage/something',
	            data: {'toDate':toDate, 'fromDate':fromDate},
	            success: function (data) {
	            	
	            	if(!data)	data = "No record can find";
	            		
	            	$('#somethingelse_report').html(data);
	            		
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });
	        
		}else{
			alert("Please input choose date for From or To Input !")
		}
	})
	
	$('#saveToUSB').click(function(){
		$.ajax({
	            type: "POST",
	            url: '{site_url}manage/download',
	            data: {'toDate':toDate, 'fromDate':fromDate},
	            success: function (data) {
	            	
	            	// if(!data)	data = "No record can find";
// 	            		
	            	// $('#somethingelse_report').html(data);
	            		
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });
	})
})		
	
</script>
