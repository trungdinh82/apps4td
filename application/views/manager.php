<link rel="stylesheet" href="{assets}css/slidebars.css">
<link rel="stylesheet" href="{assets}css/stylebars.css">

<div style="margin:10px 0px 20px 0px;">
	<div style="float:left;">
		<button class="js-toggle-bottom-slidebar" id="TopOf">
			<span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>&nbsp;&nbsp;
			<b>Menu</b>
		</button>
	</div>
	<!-- <div style="float:right;">
		<span><button type="button" class="btn btn-primary doneday" >Done a day</button></span>
	</div> -->
	<br clear="both"/>	
</div>

<div off-canvas="slidebar-4 bottom push">
	<div style="float:left;">
		<a href="{site_url}/waiter" class="btn btn-success" role="button">Waiter</a>	&nbsp;&nbsp;
		<a href="{site_url}/kitchen" class="btn btn-danger" role="button">Kitchen</a>	&nbsp;&nbsp;
		<a href="{site_url}/cashier" class="btn btn-success" role="button">Cashier</a>	&nbsp;&nbsp;
		<?php if($is_manager):?>
			&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<a href="{site_url}/main" class="btn btn-warning" role="button">Main</a>
		<?php endif;?>	
	</div>

	<div style="float:right">
		<!--button type="button" class="btn btn-primary" id="trig" >Testing Sound</button-->	
		<!-- <span><button type="button" class="btn btn-primary doneday">Done a day</button></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -->
		
		<a href="{site_url}/login/logout" class="btn btn-success" role="button">Log Out</a>&nbsp;&nbsp;		
		<button class="js-toggle-bottom-slidebar btn btn-danger">Close Menu</button>&nbsp;&nbsp;	&nbsp;&nbsp;	
			
	</div>		
	
	
	<br clear="both">
	<hr>
</div>

<div class="doneElement" style="margin-bottom:10px; ">
	<select id="choose_waiter">
			<option value="">-- Please choose a waiter --</option>
			{waiter_array}
				<option value="{nickname}">{name}</option>
			{/waiter_array}
			<option value="all_user">-- Show All --</option>
	</select>
</div>

<!-- start doneElement -->
<div class="doneElement">
	<ul class="nav nav-tabs">
	  <li class="active"><a data-toggle="tab" href="#home">Home</a></li>
	  <li ><a data-toggle="tab" href="#menu1">Edit Order</a></li>
	  <li><a data-toggle="tab" href="#menu2">Payment Order</a></li>
	</ul>
	
	<div class="tab-content common2">
	  <div id="home" class="tab-pane fade in active ">
    	<br>
    	<div class="form-group">
		    <label for="select_id">Link to:</label>
	    	<select class="form-control" id="select_id" onchange="linkto(this)">
		    	<option value=""> --- Please choose page to link to --- </option>
		    	<option value="waiter">Waiter</option>
		    	<option value="kitchen">Kitchen</option>
		    	<option value="cashier">Cashier</option>
		    </select>
	  	</div>
	  </div>
	  <div id="menu1" class="tab-pane fade">
	    <hr>
	    <p id="order_delete_list"></p>
	  </div>
	  <div id="menu2" class="tab-pane fade">
	  	<hr>	
	    <p id="payment_order_list"></p>
	  </div>
	</div>
	
	
	
	
	
	<!-- Modal -->
	  <!-- <div class="modal fade" id="myModal" role="dialog">
	    <div class="modal-dialog"> -->
	    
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
	  
	<a data-toggle="modal" href="#myModal" id="showAlert" style="display: none;">show alert</a> -->

</div>

<!-- End doneElement -->

<script>

$(function(){
	$('#choose_waiter').change(function(){
		
		// get waiter value
		nickname = $(this).val();
		
		if(!nickname){
			$('#order_delete_list, #payment_order_list').html("");
			return;
		} 
		
		// show list of chosen waiter
		$.ajax({
            type: "POST",
            url: '{site_url}/loading',
            data: {'type':'loading_for_manage', 'nickname': nickname, 'paymentType':'no', 'super':'{super}'},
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
            url: '{site_url}/loading',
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
            url: '{site_url}/loading',
            data: {'type':'delete_order', 'time_id':time},
            success: function (data) {
            	if(data)
            		$(element).parent().hide();
            },
            error: function (err) {
				// alert(err)
            }
        });
	};
	
	window.deleteAway = function(element, time){
		$.ajax({
            type: "POST",
            url: '{site_url}/loading',
            data: {'type':'delete_away', 'time_id':time},
            success: function (data) {
            	if(data)
            		$(element).parent().hide();
            },
            error: function (err) {
				// alert(err)
            }
        });
	};
	
	window.refundMoney = function(element, time){
    var amount = $('#amount_'+time).val();
    var note = $('#reason_'+time).val();
    
    amount = parseFloat(amount);
    if( isNaN(amount) ){
      alert('Please input amount of refund before submitting');
      $('#amount_'+time).val('').focus();
      return;
    }
      
    $.ajax({
            type: "POST",
            url: '{site_url}/loading',
            data: {'type':'refund_money', 'time_id':time, 'amount':amount, 'note':note  },
            success: function (data) {
              if(data){
                //alert('Refund was accepted');
                //window.location.assign("{site_url}/manager");
                
                // insert note
                if ( $('#amount_'+time).prev().is('br') ){
                	$('#amount_'+time).prev().remove();
                	$('#amount_'+time).prev().remove();
                }
                
                $('#amount_'+time).prev().after("<span style='color:red;font-weight:bolder;'>Refund: $"+amount+" - Reason: "+note+"</span><br>");
              	
              	// reset input
              	$('#amount_'+time+' ,#reason_'+time).val('');
              	
              }  
            },
            error: function (err) {
        // alert(err)
            }
        });
  };
	
	// $('.doneday').click(function(){
		// $('#myModal').modal();
	// });
	
	// $('.doneAllday').click(function(){
		// window.location.assign("{site_url}/manager/closeday/{user}");
	// });
	
	$('#manage').hide();

	
	$('#manage').click(function(){
		$('.doneElement').show();
		$('.reportDate').hide();
		$(this).hide();
		$('#report').show();
	});
	
	
	$('#manage_waiter').click(function(){
		window.location.assign("{site_url}/manager/waiterlist");
	});
	
	window.linkto = function(element){
		window.location.href = "{site_url}/"+$(element).val();
	};
	
	window.minusQuantity = function(element, time_id, code){
		$.ajax({
            type: "POST",
            url: '{site_url}/loading',
            data: {'type':'minus_quantity', 'time_id':time_id, 'code':code},
            success: function (data) {
            	if( data < 1 ){
            		$('.'+time_id+'_'+code).hide();
            	}else{
            		$(element).prev().html(data);
            	}
            	
            	 
            },
            error: function (err) {
				// alert(err)
            }
        });
	};
	
})		
	
</script>
<script src="{assets}js/slidebars.js"></script>
<script src="{assets}js/scriptbars.js"></script>