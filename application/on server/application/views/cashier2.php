<!-- FB Box -->

<!--div class="fb-customerchat"
 page_id="2101632906514925"
 minimized="true">
</div-->

<script>
/*
  window.fbAsyncInit = function() {
    FB.init({
      appId            : '912333495590130',
      autoLogAppEvents : true,
      xfbml            : true,
      version          : 'v2.11'
    });
  };
(function(d, s, id){
     var js, fjs = d.getElementsByTagName(s)[0];
     if (d.getElementById(id)) {return;}
     js = d.createElement(s); js.id = id;
     js.src = "https://connect.facebook.net/en_US/sdk.js";
     fjs.parentNode.insertBefore(js, fjs);
   }(document, 'script', 'facebook-jssdk'));
 */  
 
</script>

<div><input type="text" style="width:0.01px;height:0.01px;" id="scanner"/></div>
<style>
	.tableImage{margin:10px;float:left;text-align:center}
	
	.rcorners3 {
	    border-radius: 25px;
	    background: url({assets}images/paper.gif);
	    background-position: left top;
	    background-repeat: repeat;
	    padding: 20px; 	    
	}
	
	.refund_confirm{display:none;}
	
	#loading_page div{font-size:1.2em;cursor:hand;cursor:pointer;margin:20px;}
	#switch_loading{display:none}
	.hideRow{display:none;}
	.handRow{cursor:hand;cursor:pointer;}
	
	.fl{float:left;}
	.clear{clear:both;}
	#allTable{font-size:1.2em;}
	.hand {cursor:hand;cursor:pointer;}
	.tableBox{display:none;border-style: double;margin:5px;padding:5px;border-bottom: 4px solid black;background-color: lightgrey;}
	
	.kitchen_print{ {kitchen_print} }
	#loading_frame{display:none;}
	#cashierShow{display:none;}
	iframe{
		overflow:hidden;
	}
	
	.textDecoration{text-decoration: line-through;}
	
	
	.large.tooltip-inner {
		max-width: 300px;
		width: 300px;
	}
</style>

<link rel="stylesheet" href="{assets}css/slidebars.css">
<link rel="stylesheet" href="{assets}css/stylebars.css">

<link rel="stylesheet" href="{assets}css/jquery.calculator.css">

</script>
<!--script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.4/angular.min.js"></script!-->
<script src="{assets}js/angular.min.js"></script>

<div ng-app="myApp" ng-controller="myCtrl">	
<form ng-submit="sendPost()" novalidate>		
	<div style="margin:10px 0px 10px 0px;">
		<div align="center" style="margin-bottom: 15px;">
			<img src="{assets}images/cashier.jpg" style="height: 80px;"/>
		</div>
		
		<div style="float:left;">
			<button class="js-toggle-bottom-slidebar" id="TopOf" style="height:50px;width:100px;">
				<span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>&nbsp;&nbsp;
				<b>Menu</b>
			</button>
			<input type="text" id="basicCalculator" style="width:0.01px;height:0.01px;">
			
			<img src="{assets}images/section/message.gif" style="width:100px;" class="hand" id="message_id"/>
			
			<a href="javascript:void(0)" id="serverShow">
				<image src="{assets}images/section/waiter.jpg" class="img-circle" height="60px" width="60px"/>
			</a>
			
			<a href="javascript:void(0)" id="cashierShow">
				<image src="{assets}images/section/cashier.jpg" class="img-circle"  width="60px" height="60px"/>
			</a>
			
		</div>
		<div style="float:right;margin-bottom: 10px;">
			<button type="button" class="btn btn-danger" id="switch_loading">Return</button>	&nbsp;&nbsp;
		
			<button type="button" class="btn btn-info" id="re_print">Re Print</button>	&nbsp;&nbsp;
		
		</div>
		<br clear="both"/>
	</div>

	<div id="divide_section" class="hideRow">
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="2" checked>2 way</label>
		</div>
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="3">3 way</label>
		</div>
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="4">4 way</label>
		</div>
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="5">5 way</label>
		</div>
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="6">6 way</label>
		</div>
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="7">7 way</label>
		</div>
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="8">8 way</label>
		</div>
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="9">9 way</label>
		</div>
		<div class="radio">
		  <label><input type="radio" name="wayToSplit" value="10">10 way</label>
		</div>
	</div>

	<div off-canvas="slidebar-4 bottom push">
		<div style="float:left;">
				
			<button type="button" class="btn btn-info" role="button" id="refund_button" >Refund</button> &nbsp;&nbsp;
		
			<a href="{site_url}/waiter2" class="btn btn-danger" role="button">Waiter</a>	&nbsp;&nbsp;
			
			<?php if($is_manager):?>
				<!--a href="{site_url}/manager" class="btn btn-info" role="button">Manager</a>&nbsp;&nbsp; -->
				
				<a href="{site_url}/main" class="btn btn-success" role="button">Main</a>&nbsp;&nbsp;
			<?php endif;?>
			<a href="{site_url}/slideshow" target="_blank" class="btn btn-warning" role="button">Slide Show</a>&nbsp;&nbsp;
			
			<a href="javascript:start_kitchenAlarm()"><img src="{assets}images/sound.jpg" style="height:40px;"/> </a> - Kitchen Alert -
			<a href="javascript:stop_kitchenAlarm()"><img src="{assets}images/nosound.jpg" style="height:40px;"/></a>
		</div>

		<div style="float:right">
			<!--button type="button" class="btn btn-primary" id="trig" >Testing Sound</button-->	
			<a href="{site_url}/cashier" class="btn btn-warning" role="button">Refesh</a>	&nbsp;&nbsp;
			
			<!-- <span><button type="button" class="btn btn-primary doneday">Done a day</button></span> &nbsp;&nbsp;> -->
			
			<a href="{site_url}/login/logout" class="btn btn-success" role="button">Log Out</a>&nbsp;&nbsp;
			
			<button class="js-toggle-bottom-slidebar btn btn-danger">Close Menu</button>&nbsp;&nbsp;	&nbsp;&nbsp;	
				
		</div>		
		
		
		<br clear="both">
		<hr>
		
		<style>
			.contact_width{width:800px;}
		</style>

		<div style="padding-left:5px;">
			<div>
				<input type="checkbox" ng-model="contact_form" id="contactCheck"/>
				<label for="contactCheck" style="font-size:1.2em;font-weight:bolder;">Contact</label> 
			</div>
			
			<div ng-show="contact_form">
				
				<div class="row contact_width">
					<div class="col-md-12 bg-primary" ng-repeat="row in contentTable track by $index" style="font-size:1.1em;">
						<div ng-if="row.ACT == 'server' ">
							<b style="color:yellow" >(F)</b>: {{row.CONTENT}}</div>
						<div ng-if="row.ACT != 'server' " align="right">
							<b style="color:red" >(A)</b> {{row.CONTENT}}</div>	
					</div>
					<div style="padding-top:20px;">
						<input type="text" style="height:30px; font-size:1.2em;width:655px;margin-top:5px;color:#000000" required  ng-model="texting" placeholder="Enter your message" />
						<button type="submit" class="btn btn-primary" style="height:30px; width:140px;  font-size:1.1em; padding-bottom:25px;">Send</button>
					</div>
					
				</div>
				
			</div>
		</div>
		
	</div>

<div align="right">
	

</div>

<div style="display:none;" id="method_way">
	<div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">
  		For: 
  		<label class="radio-inline">
	      <input type="radio" name="methodPayName" value="credit" checked>Credit
	    </label>
	    <label class="radio-inline">
	      <input type="radio" name="methodPayName" value="cash" >Cash
	    </label>
	   
  	</div>

</div>

<div style="display:none;" id="barcode_complete">
	<div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">
		<div style="float:left">
			<div style="padding-left:10px;"><button class="btn btn-primary btn-lg" onclick="close_order('credit')">Credit</button></div>
			<div><img src="{assets}barcode/icon/credit.png"/></div>
		</div>
		<div style="float:right">
			<div style="padding-left:10px;"><button class="btn btn-warning btn-lg" onclick="close_order('cash')">Cash</button></div>
			<div><img src="{assets}barcode/icon/cash.png"/></div>
		</div>
		<br clear="both"/>
  	</div>
</div>

<!-- DELETE ITEM Modal -->
  <div class="modal fade" id="myModal_itemDelete" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title modal-title3"><h3>Delete Item</h3><br><hr></h4>
           <div class="form-group" style="padding-left: 15px;">
			  		<input type="text" id="delete_item_reason" style="width: 350px;"/>
					<input type="hidden" id="delete_item_code" />
					<div id="delete_item_error" style="color:red;font-size: 1.2em;margin-top:15px;"></div>
					<div id="virtual_keyboard_delete"></div>
			  </div>
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default" id="delete_item_submit">Submit</button>
          <button type="button" class="btn btn-default cancel_submit" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- END DELETE ITEM Modal-->

<!-- DONE DAY -->
<!-- Modal -->
	  <div class="modal fade" id="myModalDoneday" role="dialog">
	    <div class="modal-dialog">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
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
	  
	<a data-toggle="modal" href="#myModalDoneday" id="showAlert" style="display: none;">show alert</a>

<!-- END DONE DAY -->

<!-- Modal -->
  <div class="modal fade" id="myModalRefund" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title modal-title1">Refund Order<br><hr></h4>
           <div class="form-group" style="padding-left: 15px;">
			    <div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">
				  		<label>
					      <span style="width:150px;">Amount</span> <input type="text" name="methodRefund" id="refund_amount">
					    </label>
					    <label>
					      <span style="width:150px;">Reason</span> <input type="text" name="methodRefund" id="refund_reason">
					    </label>
				 </div>
				 
				 <div style="margin-top:10px;color:red" class="refund_confirm">&nbsp;</div>
			  </div>
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default" id="refund_submit">Submit</button>
          <button type="button" class="btn btn-default refund_confirm" id="refund_submit_confirm" data-dismiss="modal">Confirm</button>
          <button type="button" class="btn btn-default cancel_submit" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- END Modal Refund-->


<!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title modal-title1">Select Discount Percent</h4>
           <div class="form-group" style="padding-left: 15px;">
			    <div class="radio">
			      <label><input type="radio" name="discount_type" id="first_discount_radio" value="0" checked>0%</label>
			    </div>
				<div class="radio">
			      <label><input type="radio" name="discount_type" value="10">10%</label>
			    </div>
			    <div class="radio">
			      <label><input type="radio" name="discount_type" value="15">15%</label>
			    </div>
				<div class="radio">
			      <label><input type="radio" name="discount_type" value="20">20%</label>
			    </div>
			    <div class="radio">
			      <label><input type="radio" name="discount_type" value="25">25%</label>
			    </div>
			    
				<div class="radio">
			      <label>
					<input type="radio" name="discount_type" value="-2">
					<input type="text" class="discount_percent_text discount_input" placeholder="Percentage (%)" value="" onclick="this.value = ''">
				  </label>
			    </div>
				
				<div class="radio">
			      <label>
					<input type="radio" name="discount_type" value="-1">
					<input type="text" class="discount_text discount_input" placeholder="Amount ($)" value="" onclick="this.value = ''">
				  </label>
			    </div>
			  </div>
			  <div>
				<hr>
					<h4 class="modal-title modal-title1">Print</h4>
					<div style="padding:10px 0px 0px 15px;">
						<input type="radio" id="all_order" name="discount_print_type" value="all" checked/>
						<label for="all_order">All Order</label>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<input type="radio" id="part_order" name="discount_print_type" value="part"/>
						<label for="part_order">Item Order</label>
					</div>
			  </div>
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default discount_submit" data-dismiss="modal">Submit</button>
          <button type="button" class="btn btn-default cancel_submit" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- END Modal -->

<!-- Modal -->
  <div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title modal-title2">Do you want to appply discount to this order?</h4>
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default paypart_done" >Submit</button>
          <button type="button" class="btn btn-default cancel_submit" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- END Modal -->

<!-- Modal Infor -->
	  <div class="modal fade" id="myModal-info" role="dialog">
	    <div class="modal-dialog">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title-info">Information</h4>
	        </div>
	        <div class="modal-body modal-body-info">
	          <p>Data is saved. <br><br>You can make new order now !!!</p>
	        </div>
	        <div class="modal-footer">
	        	<button type="button" class="btn btn-default" id="submitButton" style="display:none">Submit</button>
	          	<button type="button" class="btn btn-default" id="closeButton" data-dismiss="modal">Close</button>
	        </div>
	      </div>	      
	    </div>
	  </div>
<!-- END MODAL Info-->
<div style="font-size: 1.2em;display:none;margin-bottom:10px;" id="error_info"><a href="{site_url}/cashier" style="color:red;">Please click here to update Data in case</a> - <span id="error_info2" style="color:blue;"></span></div>

<!-- FOR PRINT option from server page -->
<div style="display:none" id="print_option">
	<input type="radio" id="noprint" name="print_option_name" value="noprint" checked>&nbsp;<label for="noprint">No Print</label><br>
	<input type="radio" id="kitchen" name="print_option_name" value="kitchen">&nbsp;<label for="kitchen">Kitchen Ticket</label><br>
	<input type="radio" id="order" name="print_option_name" value="order">&nbsp;<label for="order">Order Ticket</label><br><br>
	<input type="button" value="Submit" onclick="printOption()" class="btn btn-primary"/>
</div>
<!-- END FOR PRINT option from server page -->

<div>
	<div id="loading_frame">
		 <iframe src="{site_url}waiter" id="frameClass" scrolling="no" frameBorder="0"></iframe>
	</div>
	
	<div class="fl rcorners3" id="loading_page" style="width:100%;margin-bottom:200px;"></div>
	
	<div id="loading_page2" style="width:100%;display: none;"></div>
	
	<div id="payment_list" style="display:none;margin-bottom:200px;">&nbsp;</div>

	<div align="right"> 
		<a href="#TopOf"><button type="button" class="btn btn-default" aria-label="Left Align">
			  <span class="glyphicon glyphicon-arrow-up glyphicon-align-left" aria-hidden="true"></span>
		</button></a>
	</div>
</div>
<br class="clear">	
-------------------------End of Cashier Page------------------------

	

<!--div style="display: none">
	<form id="myform" method="post" action="{site_url}/loading2/printorder" >
		<input name="textPrint" id="textPrint" />
	</form>
</div-->
</form>


<script>
	// angularjs
	
	var $act = "";
	var $seen = false;
	
	var app = angular.module("myApp", []);
	app.controller("myCtrl", function($scope, $http, $interval) {
		var tableList = [];
		$scope.result = 0;
		
		// load chatting
		
		var stop = $interval(function() {
			/*
			$http.get( "{site_url}/ajax/loadchatting") .then(
				function(response){	// success
					$act = response.data[response.data.length-1].ACT;
					$seen = response.data[response.data.length-1].SEEN;
					if( $act == 'admin' && $seen ) {
						$('#message_id').show(500);
					}else{
						$('#message_id').hide(500);
					}
					
					$scope.contentTable = response.data;
				}
			);
			*/
		}, 2000);
		
		$scope.sendPost = function () {
			//$interval.cancel(stop);
			
			$scope.contentTable = [];
			
			var data = $.param({
                fContent: $scope.texting,
				fAct: 'server'
            });
        
            var config = {
                headers : {
                    'Content-Type': 'application/x-www-form-urlencoded;charset=utf-8;'
                }
            }
			
		// add chatting
			$http.post( "{site_url}/ajax/addChatting", data, config ) .then(
				function(response){	// success
					$scope.result = response.data;
					$scope.texting = '';
			}, function(response){	// fail
					//$scope.result = 456;
			});
			
						
		};
	});
	
</script>	


<script>

$(function(){
  
  var loaded = false;
  var array_time = '';
  
  var keyList = [];
  var priceList = [];
  
  var pay_part_element = '';
  var pay_part_key = '';
  
  var discount_id;
  
  // send to payment
  var discount_price = 0;
  var discount_type = '';
  var discount_print_type = 'all';
  
  var subtotal_global = 0;
  
  var submit_type = '';
  var methodType = '';
  var main_id = '';
  var main_element = '';
  
  var item_delete_list = [];

  var time_key = '';
  
  var current_time = 0; 
  var service_charge = 0;
  var subtotal_main = 0;	
  var tax_main = 0;
  
  var reset_page = 0;
  var reset_time = 60*30; // 30 minutes
  var barcode = 0;
  
  
  // create virtual keyboard
	keyboard_virtual = '1234567890qwertyuiopasdfghjklzxcvbnm';
	combo_character = "<hr><div style='margin-top:10px;margin-left:3px;'>";	
	
	for(i=0; i < keyboard_virtual.length; i++){
		
		switch(i){
			case 10:
					combo_character += "</div><div style='margin-top:8px;margin-left:7px;'>";
				break;
			
			case 20:
					combo_character += "</div><div style='margin-top:8px;margin-left:35px;'>";
				break;

			case 29:
					combo_character += "</div><div style='margin-top:7px;margin-left:60px;'>";
				break;		
		}
		combo_character += "<button class='btn btn-primary btn-lg' style='margin-right:7px;'>"+keyboard_virtual[i]+"</button>";
	}
	combo_character += "</div><div style='margin-top:7px;margin-left:60px;'><button class='btn btn-info btn-lg' style='width:300px;'>Space</button> <button class='btn btn-danger btn-lg'>Back Space</button> </div>";
	
	// virtual keyboard for togo and delivery
	$('#virtual_keyboard_delete').html(combo_character);
	
	$('#virtual_keyboard_delete button').click(function(){
		var character = $(this).html();
		
		var parent = $(this).parent().parent();
		
		if( parent.attr('id') == 'virtual_keyboard_delete' ){
			// delete
			var element = $('#delete_item_reason');
		}else{
			// another
			//var element = $('#togo_addName_text');
		}
		
		var input_content = element.val();
		
		if( character == 'Space' ){
			element.val( input_content + ' ' );
		}else 
			if( character == 'Back Space' ){
				element.val( input_content.slice(0, -1) );
			}else{
				element.val( input_content + character );	
			}
	});
  
  // set current time to after hour to refesh when done payment
  window.get_current_time = function(){
  	var current_time = new Date();
	var $curH = current_time.getHours();
	var $curM = current_time.getMinutes();
	var $curS = current_time.getSeconds();
	return ($curH*3600+$curM*60+$curS);
  }
  
  current_time = get_current_time();
  
	$('.doneday').click(function(){
		$('#myModalDoneday').modal();
	});
	
	$('.doneAllday').click(function(){
		window.location.assign("{site_url}/manager/closeday/{user}");
	});
	
	$("#switch_loading").click(function(){
		
		// refesh after 1 hours
		$time = 3600;	// 1 hour
		if( (get_current_time() - current_time) > $time ){
			window.location.assign("{site_url}/cashier");
			return;
		}
		
		$("#loading_page2,#payment_list").html('').hide();
		$("#loading_page").fadeIn(3000);
		$('#loading_frame').hide();
		
		$('#re_print, #switch_loading').show();
		$(this).hide();
		
		//$(this).hide();
		// reset list after returning
		keyList = [];
  		priceList = [];
		switch_loading= 0;
		subtotal_global = 0;
	});
	
	$('.discount_input').keypress(function(){
		$(this).prev().prop( "checked", true );
	});
	
	window.open = function(verb, url, data, target) {
	  var form = document.createElement("form");
	  form.action = url;
	  form.method = verb;
	  form.target = target || "_self";
	  if (data) {
	    for (var key in data) {
	      var input = document.createElement("textarea");
	      input.name = key;
	      input.value = typeof data[key] === "object" ? JSON.stringify(data[key]) : data[key];
	      form.appendChild(input);
	    }
	  }
	  form.style.display = 'none';
	  document.body.appendChild(form);
	  form.submit();
	};
	
	window.showCloseTable = function(){
		$('.tableBox').hide(1000);
		$('.tableImage').show();
	}
	
	window.printOrder = function(key, element){
		$(element).addClass('textDecoration');
		//console.log(discount_price+","+discount_type)
		showCloseTable();
		
		if( (discount_price > 0 && discount_print_type == "all" && keyList.length > 0) || (discount_price > 0 &&  discount_type=='dollar' && discount_print_type != "part" ) ){
			open('POST', "{site_url}/loading2/printorder_with_discount", {"printKey":key, "cashier_name":"{cahsier_name}", 'keyList':keyList, 'discount_percent': discount_price, 'discount_type': discount_type}, '_blank');
		}else{
			open('POST', "{site_url}/loading2/printorder", {"printKey":key, "cashier_name":"{cahsier_name}", 'keyList':keyList, 'discount_percent': discount_price, 'discount_type': discount_type}, '_blank');	
		}		
	};
	
	// print kitchen ticket
	window.printForKitchen = function(key){
		showCloseTable();
		open('POST', "{site_url}/loading2/printkitchen_ticket", {"printKey":key}, '_blank');
	};
	
	// print payment list
	window.printOrder2 = function(key){
		open('POST', "{site_url}/loading2/printorder", {"printKey":key, "cashier_name":"{cahsier_name}", 'keyList':'', 'discount_print_type':'part', 'discount_percent': 0}, '_blank');
	};
	
	window.changeTable = function(key){
		showCloseTable();
		time_key = key;
		var table_option='';
		$.ajax({
	            type: "POST",
	            url: '{site_url}/loading2',
	            data: {'type':'loading_exist_table'},
	            success: function (dataList) {
	            		
						var i = 0;
						<?php foreach($table_name_list as $item): ?>
							var tempString = '*'+<?=$item; ?>+'*';
							var checked = '';
							var next_line = '';
														
							if( dataList.indexOf(tempString) < 0 ){								
								checked = (++i == 1)?"checked":'';
								next_line = ( i%7 == 0 )?"<br/>":'';
								table_option += '<input '+checked+' type="radio" name="table_number" id="number_<?php echo $item; ?>" value="<?php echo $item; ?>"/><label for="number_<?php echo $item; ?>">&nbsp;<?php echo ($item < 10)? '0'.$item:$item; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>'+next_line;
							};
						<?php endforeach; ?>
						
						$("#submitButton").show();
						submit_type = "change_table_number";
						
						displayModal("Change Table Number", table_option);
	            },
	            error: function (err) {
					// alert(err)
				
	            }
			});
	}
	
	window.loadlink = function(){
		$.ajax({
            type: "POST",
            url: '{site_url}/loading2',
            data: {'type':'loading_for_cashier', 'array_time':array_time},
            success: function (data) {
            	
        		// empty (file is cleaned)... no_valid_record: don't search any record
        		if(data=='empty_data'){
        			if( loaded ) window.location.assign("{site_url}/cashier");
        			return;
        		}else if( data=='no_valid_record')
        			return;
        		
        		loaded = true;
        	
				$("#loading_page").append(data);
				
				var table_list = $("#loading_page .table_list_show").html();
				table_list = table_list.split(';');
				
				var i = 0;
				
				// avoid duplication table
				var $duplicate = ',';
				
				for(;i < table_list.length; i++ ){
					var parts = table_list[i].split('::');
					var info = parts[0].split('--');
					
					// avoid duplicate
					if( $duplicate.indexOf( ','+info[0]+',') > 0 && info[0]!='togo' && info[0]!='delivery'){
						continue;
					}else{
						//if( info[0]=='togo' || info[0]=='delivery' )
						//	continue;
						//else	
							$duplicate += info[0]+','; 
					}
					
					var more = '';
					if(info[1].length > 2) 
						more = '<br>To: '+info[1];
					else	
						more = '';
						
					//$("#loading_page").append('<div class="tableImage"><div onclick="doingTable(this)" ref="'+parts[2]+'" ref2="'+info[0]+'" class="check_duplicate" ><image src="{assets}images/table/'+info[0]+'.jpg" class="img-circle" alt="Cinque Terre" width="130" height="100"/><br><b style="color:blue;font-size:1.2em;margin:5px;">'+parts[1]+more+'</b></div><a href="#" onclick="printOrder('+parts[2]+')" style="font-weight:bolder">Print Order</a></div>');
					//$("#loading_page").append('<div class="tableImage"><div onclick="doingTable(this)" ref="'+parts[2]+'" ref2="'+info+'" class="check_duplicate" ><div style="font-size:2.5em;">'+info[0]+'</div><b style="color:blue;font-size:1.2em;margin:5px;">'+parts[1]+more+'</b></div><a href="#" onclick="printOrder('+parts[2]+')" style="font-weight:bolder">Print Order</a></div>');
					
					// check duplicate
					var aDuplicate = []
					
					if(aDuplicate.indexOf(parts[2]) > -1 ){
						continue;
					}else{
						aDuplicate.push( parts[2] );
					}	
					
					$change_table = ( (info[0]).length < 4 )?'<a href="#" onclick="changeTable('+parts[2]+')" style="color:red;font-size:1.1em;">Change Table #</a>':"";
					
					// show togo or delivery only
					
					tooltipString = "Data is updating...";
					
					if( info[0]=='togo' || info[0]=='delivery' ){
						//$("#loading_page").append('<div class="tableImage"><span onclick="doingTable(this)" ref="'+parts[2]+'" ref2="'+info+'" class="check_duplicate" ><div><image src="{assets}images/table/'+info[0]+'.jpg" class="img-circle" ref="'+parts[2]+'" width="110" height="79"/></div><b style="color:blue;font-size:1.1em;margin:5px;">'+parts[1]+more+'</b></span><br>'+$change_table+'<span class="timing_count" ref="'+parts[3]+'">&nbsp;</span><br><br><a href="#" onclick="printOrder('+parts[2]+', this)" style="font-weight:bolder;font-size:1.1em;">Print Order</a><br><br><a href="#" onclick="printForKitchen('+parts[2]+')" style="font-weight:bolder;font-size:1.1em;">Print to Kitchen</a><br><span><a href="#" onclick="ask_payment_way(this,'+parts[2]+')" style="font-weight:bolder;font-size:1.1em;color:blue;">Make Payment</a><span></div>');
						$("#loading_page").append('<div class="tableImage"><span onclick="doingTable(this)" ref="'+parts[2]+'" ref2="'+info+'" class="check_duplicate" ><div data-toggle="tooltip" data-placement="right" title="'+tooltipString+'" data-html="true"  ref="'+parts[2]+'"><image src="{assets}images/table/'+info[0]+'.jpg" class="img-circle" ref="'+parts[2]+'" width="60" height="49"/></div><b style="color:blue;font-size:1.1em;margin:5px;">'+more+'</b></span><br><span class="timing_count" ref="'+parts[3]+'">&nbsp;</span><br><a href="#" onclick="printOrder('+parts[2]+', this)" style="font-weight:bolder;font-size:1.1em;">Print Order</a><br><span class="kitchen_print"><br><a href="#" onclick="printForKitchen('+parts[2]+')" style="font-weight:bolder;font-size:1.1em;">Print to Kitchen</a><br></span><img src="{assets}images/scrolling.gif" class="tableImage"  style="height:30px;width:30px;margin-top:10px;margin-left:55px;" onclick="showtable(this)"/><span class="tableBox"><br><span><a href="#" onclick="ask_payment_way(this,'+parts[2]+')" style="font-weight:bolder;font-size:1.1em;color:blue;">Make Payment</a><div align="center" onclick="closeTable()">X</div><span></span></div>');
					}else{
						
						//$("#loading_page").append('<div class="tableImage"><span onclick="doingTable(this)" ref="'+parts[2]+'" ref2="'+info+'" class="check_duplicate"><div style="font-size:4.2em;" class="table_number" ref="'+parts[2]+'" data-toggle="tooltip" data-placement="right" title="'+tooltipString+'" data-html="true" > '+info[0]+' </div><b style="color:blue;font-size:1.1em;margin:5px;">'+parts[1]+more+'</b></span><br><span class="timing_count" ref="'+parts[3]+'">&nbsp;</span><br><a href="#" onclick="printOrder('+parts[2]+', this)" style="font-weight:bolder;font-size:1.1em;">Print Order</a><br><span class="kitchen_print"><br><a href="#" onclick="printForKitchen('+parts[2]+')" style="font-weight:bolder;font-size:1.1em;">Print to Kitchen</a><br></span><img src="{assets}images/scrolling.gif" class="tableImage" style="height:30px;width:30px;margin-top:10px;margin-left:30px;" onclick="showtable(this)"/><span class="tableBox">'+$change_table+'<br><br><span><a href="#" onclick="ask_payment_way(this,'+parts[2]+')" style="font-weight:bolder;font-size:1.1em;color:blue;">Make Payment</a><div align="center" onclick="closeTable()">X</div><span></span></div>');
						
						$("#loading_page").append('<div class="tableImage"><span onclick="doingTable(this)" ref="'+parts[2]+'" ref2="'+info+'" class="check_duplicate"><div style="font-size:4.2em;" class="table_number" ref="'+parts[2]+'" data-toggle="tooltip" data-placement="right" title="'+tooltipString+'" data-html="true" > '+(info[0]).toUpperCase()+' </div></span><span class="timing_count" ref="'+parts[3]+'">&nbsp;</span><br><a href="#" onclick="printOrder('+parts[2]+', this)" style="font-weight:bolder;font-size:1.1em;">Print Order</a><br><span class="kitchen_print"><br><a href="#" onclick="printForKitchen('+parts[2]+')" style="font-weight:bolder;font-size:1.1em;">Print to Kitchen</a><br></span><img src="{assets}images/scrolling.gif" class="tableImage" style="height:30px;width:30px;margin-top:10px;margin-left:30px;" onclick="showtable(this)"/><span class="tableBox">'+$change_table+'<br><br><span><a href="#" onclick="ask_payment_way(this,'+parts[2]+')" style="font-weight:bolder;font-size:1.1em;color:blue;">Make Payment</a><div align="center" onclick="closeTable()">X</div><span></span></div>');
					}
					
				}
				
				
				array_time = $("#loading_page .listTimeData").html();
				
				// remove loading data
				$("#loading_page .table_list_show").remove();
				$("#loading_page .listTimeData").remove();
				
				// check duplicate table
				var number_list = ',';
				$('.check_duplicate').each(function(index){
					table_number = $(this).attr("ref2");
					if( number_list.indexOf( ','+table_number+',') < 0 )
						number_list += table_number+",";
					else{
						//window.location.assign("{site_url}/cashier");
						$('#error_info2').html('Duplication<br>');
						$('#error_info').show();
					}	
				});	
            },
            error: function (err) {
				 //alert(err)
            }
        });
        
        // hide delete id list
		$.ajax({
            type: "POST",
            url: '{site_url}/loading2',
            data: {'type':'loading_delele_id_list', 'kind_of':'cashier'},
            success: function (data) {
            		// empty (file is cleaned)... no_valid_record: don't search any record
            		if( data != "nothing"){
            			$(data).hide();
            		}
            },
            error: function (err) {
				// alert(err)
            }
        });
		
	};
	
	window.checkAccount = function(){
		// reload page
		$.ajax({
			type: "POST",
			url: '{site_url}/loading2',
			data: {'type':'checkAccount'},
			success: function (data) {
			
				if(data == 'no'){
					location.reload();
				}else{
					if(data != 'yes'){
						//location.reload();
						window.location.assign("{site_url}/login");
					} else{
						loadlink(); 
					}
				}	
			},
			error: function (err) {
				// alert(err)
			
			}
		});
	}
	
	// return tooltip
	
	setInterval(function(){
		id_list = [];
	    $('[data-toggle="tooltip"]').each(function(){
			id = $(this).attr('ref');
			id_list.push(id);
		})
		//alert(id_list.length)
		$.post("{site_url}/loading2",{type: "getting_total_price", id_list:id_list},
					function(datas, status){
						//var json =JSON.stringify(datas);
						
						var dataList = JSON.parse(datas);
		
						$('[data-toggle="tooltip"]').each(function(){
							ide = $(this).attr('ref');
							
							for(i=0; i<dataList.length; i++){
								if( ide == dataList[i].id ){
									$(this).attr('data-original-title', dataList[i].total);
								}
							}
						});
						
						$('[data-toggle="tooltip"]').tooltip({
							template: '<div class="tooltip" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner large"></div></div>'
						});
					});
	}, 4000);
	
	
	
	setInterval(function(){
	    // this will run after every 5 seconds
		checkAccount();
		review_exist_table();
	}, 5000);
	
	

	scanner_time = 1000;
	setInterval(function(){
		
		scanner = $('#scanner').val();
		
		if( (scanner=='cash' || scanner=='credit') && barcode.length > 7 ){
			close_order(scanner);
			$('#scanner').val('');
			return;
		}	
	    
		if( scanner.length > 7 ){
			scanner_time = 10000;
			barcode = scanner;
			
			// check exist
			$.post("{site_url}/loading2",{type: "exist_data_table", barcode:barcode},
					function(datas, status){
						// show model
						if( datas.length > 2 ){
							displayModal('Method to pay for <span style="font-weight:bolder;color:blue;font-size:1.3em;">'+datas+'</span>', $('#barcode_complete').html() );
						}else{
							barcode = 0;
							displayModal('<span style="color:red">Note</span>', "<h3>This order does not exist or already make a payment</h3>" );
						}
						
					});
			
			
		}else{
			$('#scanner').focus();
			scanner_time = 1000;
		}
		$('#scanner').val('');

	}, scanner_time);
	
	
	
	
	$('<audio id="chatAudio"><source src="{assets}extend/notify.ogg" type="audio/ogg"><source src="{assets}extend/notify.mp3" type="audio/mpeg"><source src="{assets}extend/notify.wav" type="audio/wav"></audio>').appendTo('body');
	
	/*
	$("#trig").on("click",function(){
	    
	      $('#chatAudio')[0].play();
	      $(this).hide();
	});
	*/
	
	// re print
	$('#re_print').click(function(){
		
		$('#payment_list, #switch_loading').show();
		$(this).hide();
		$("#loading_page, #loading_page2, #loading_frame").hide();
		
		$.ajax({
            type: "POST",
            url: '{site_url}/loading2',
            data: {'type':'re_print'},
            success: function (data) {
            	
            		if(data){
            			$("#payment_list").html(data);
            		}
            },
            error: function (err) {
				// alert(err)
            }
        });
	});
	
	// click to image
	window.doingTable = function(element){
		showCloseTable();
		reset_page = 0;
		
		resetDiscount();
		//reset delete list
		item_delete_list = [];
		
		ref = $(element).attr("ref");
		
		// check add on
		$.ajax({
            type: "POST",
            url: '{site_url}/loading2',
            data: {'type':'loading_for_cashier_a_recored', 'timeOrder': ref},
            success: function (data) {
            	
            		// empty (file is cleaned)... no_valid_record: don't search any record
            		switch(data){
            			case "nothing":
            			
            				break;
            			
            			case "no_record":
            					window.location.assign("{site_url}/cashier");
            				break;
            			default:
            					// $("#loading_page1").hide();
		            			$("#switch_loading").show();
		            			$("#loading_page2").html(data).fadeIn("slow");
		            			discount_price = 0;
		            			$('.show_service_charge').show();
		            			service_charge = parseInt($('#hide_service .service_charge').html());
		            			subtotal_main = parseFloat($('#hide_service .subtotal_send').html());
		            			tax_main = parseFloat($('#hide_service .tax_send').html());
		            			
            				break;	
            		}
            },
            error: function (err) {
				// alert(err)
            }
        });
		
		$("#loading_page").hide();
		
	};
	
	$('.cancel_submit').click(function(){
		// reset for any form
		$('#refund_submit').show();
		$('.refund_confirm').hide();
		$('#delete_item_reason').val();
		
		$("input[type=text][name=methodRefund]").val('');
		
	})
	
	window.discount_order = function(element, key){
		
		// show modal		
		discount_id = key;
		$("#myModal").modal();
	};
	
	$('.discount_submit').click(function(){
		$("#first_discount_radio").prop('checked');
				
		var discount = $("input[type=radio][name=discount_type]:checked").val();
		
		discount_print_type = $("input[type=radio][name=discount_print_type]:checked").val();

		if( (isNaN(discount) || discount < 1) && discount != -1 && discount != -2)
			discount = 0;
		
		if(discount == -1){
			discount_type = "dollar";
			discount = parseInt($(".discount_text").val());
			
			if(discount  < 1 || isNaN(discount) )
				discount = 0;
			
		}else{ 	
			if(discount == -2){
				discount = parseInt($(".discount_percent_text").val());
			
				if(discount  < 1 || isNaN(discount) )
					discount = 0;
			}
			
			discount_type = "percent";
				
		}
		discount_price = discount;
		
		if(discount_type=="percent")
			$("#discount_"+discount_id).html(discount_price+"%");
		else	// dollar
			$("#discount_"+discount_id).html(discount_price);
		
		
		$("#table_"+discount_id+" tr:eq(-2) td:eq(1)").click().click();
	
		
		
	});
	
	
	// reset discount after making payment of some items
	window.resetDiscount = function(){
		
		discount_price = 0;
		discount_type = '';
		
		$("#discount_"+discount_id).html(discount_price);
		$("#table_"+discount_id+" tr:eq(-2) td:eq(1)").click().click();
	}
	
	window.close_order = function(type){
		//alert(type + "  "+barcode)
		main_id = barcode;
		discount_price = 0;
		methodType = type;
		closeModel();
		makePayment();
		barcode = 0;
	}
	
	window.makePayment = function(){
	 
		element = main_element;
		key = main_id;
		
		pay_part_element = element;
		pay_part_key = key;
				
		var length = keyList.length;
		
		var string = '';
		
		var arrKey = [];
		
		if( (length) > 0){
			// pay a part
			string = '';
			
			for (i=0; i < (length); i++) {
				if( (keyList[i].indexOf(key)) < 0) continue;
				
				string += ('#'+keyList[i]);
				if( i != (length-1) )
					string += ',';
				arrKey.push(i);
			};// end for
		
			for(i = (arrKey.length); i>-1; i--){
				keyList.splice(i, 1);
				priceList.splice(i, 1);
			};
		}
		
		if( string.length < 2 )
			string = main_id;
		
		//alert('itemList:'+ string +'--discount_price:'+discount_price+'--discount_type:'+discount_type+'--methodType:' +methodType)
		//return
		$.ajax({
            type: "POST",
            url: '{site_url}/loading2',
            data: {'type':'update_pay_a_part', 'itemList':string, 'discount_price':discount_price,'discount_type':discount_type, 'methodType': methodType},
            success: function (data) {
					if( (data.length) > 0 && data=='close' ){
					  
						// remove table
						// remove circle talbe
						$('#loading_page span[ref='+key+']').parent('div').remove();
						$("#switch_loading").click();
					}else{
						// for a part
						
						var total = parseFloat($('.total_money').text());
						$('.total_money').parent().html('<b style="color:red">Total (with Tax): $<span class="total_money">'+ (total-subtotal_global*(1+discount_price/100)).toFixed(2) +'</span></b>');

						if( (total-subtotal_global) < 1 ){
							submit_type = "payment";
							$("#submitButton").click();
						}
					}
					
					resetDiscount();
					
            },
            error: function (err) {
				      // alert(err)
			
            }
        });
		
		if(length>0){
			// pay a part
			$(string).remove();
			$('#'+key+'subtotal').text("$0.00");	
		}else{
			// pay all
			
		}
		
	
		
	};
	
	window.divideOrder = function(key){
		
		amount = $('#table_'+key+' .total_money').text();
		subtotal_global = amount;
		
		$("#submitButton").show();
		submit_type = "split_order";
		
		displayModal('Would you like to split into?', $('#divide_section').html() );
		
		// if( (split) > 1 ){
			// alert( '$'+((amount/split).toFixed(2)) )
		// };
	};
		
	window.clearSelection = function(){
		//for(i=0; i< keyList.length; i++){
			//alert(keyList[i])
		//
		id_list = '#' + keyList.join(", #");
		$(id_list).css({"color":"black", "font-weight":"normal"})
		
		keyList = [];
		priceList = [];
		$('#allTable td').eq(0).click().click();
	}	
		
	window.done_item = function (element, time, key, price){
		// element.style.color = "red";
				
		var length = keyList.length;
		var i = 0;
		var subtotal = 0.0;
		var discount_total = 0.0;
		
		if( (length) > 0){
			 // alert(keyList.toString())
			for (i=0; i < (length); i++) {
				
				if( (keyList[i].indexOf(time)) < 0) continue;
				
				subtotal += priceList[i];
			}
			
			for (i=0; i < (length); i++) {
				
				if( keyList[i].indexOf(time) < 0) continue;
								
				if( keyList[i] == key ){
					subtotal -= priceList[i];
					
					$(element).parent().css("color","black");
					$(element).parent().css("font-weight","normal");
					
					keyList.splice(i, 1);
					priceList.splice(i, 1);
					
					break;
				}
			}
				
			if( i == length ){
				// alert(2)
				$(element).parent().css("color","red");
				$(element).parent().css("font-weight","bolder");
				
				keyList.push(key);
				priceList.push(price);
				subtotal += price;
			}
		
		}else{
			$(element).parent().css("color","red");
			$(element).parent().css("font-weight","bolder");
			
			keyList.push(key);
			priceList.push(price);
			subtotal += price;
		}
		
		result = 'Subtotal: $<span id="subtotalValue'+time+'" >'+ subtotal.toFixed(2) + "</span><br>";
		
		var discount = parseInt($("#discount_"+time).text());
		
		if(discount_type=='percent'){
			discount_total = subtotal * (discount/100);
			result += 'Discount ('+(discount)+'%): $'+ discount_total.toFixed(2)+ "<br>";
		}else{
			discount_total = discount;
			result += 'Discount: $'+ discount_total.toFixed(2)+ "<br>";
		}
		
		result += 'Tax: $' + (subtotal*{tax}).toFixed(2)+ "<br>";
		
		subtotal_global = (subtotal + subtotal*{tax} - discount_total).toFixed(2);
		
		if(service_charge > 0){
			service_temp = (subtotal*service_charge/100).toFixed(2);
			result += 'Service charge ('+service_charge+'%): $' + service_temp + "<br>";
			subtotal_global = (parseFloat(subtotal_global) + parseFloat(service_temp)).toFixed(2);
		}
		
		result += 'Total: $' + subtotal_global ;
				
		$('#'+time+'subtotal').html(result);
		
		if(priceList.length > 0)
			$('#uncheck_button').prop("disabled",false);
		else
			$('#uncheck_button').prop( "disabled", true );
	};
	
	var delete_element = '';
	
	// delete item
	window.delete_item = function(element, code){
		$('#button_accept').show();
		
		$(element).parent().parent().remove();
		item_delete_list.push(code);
	}
	
	$('#delete_item_submit').click(function(){
		
		var reason = ($("#delete_item_reason").val()).trim();
		var number = 5;
		if ( reason.length > number ){
				// update delete list
				$.ajax({
		            type: "POST",
		            url: '{site_url}/loading2',
		            data: {'type':'update_delete_list', 'itemList':item_delete_list, 'reason': reason,'element':delete_element},
		            success: function (data) {						
							if(data=='success'){
								$('#delete_item_reason').val('');
								$('.cancel_submit').click();
								$('#switch_loading').click();
								return;
							}else{
								if(data=='exit'){
									window.location.assign("{site_url}/cashier");
								}
							}
		            },
		            error: function (err) {
						       alert(err)
					
		            }
		        });
				
				
		}else{
				$('#delete_item_error').html('Minimum length of reason is ' + number);
		}
	});
	
	window.accept_delete = function(element){
		// // save value
		$('#delete_item_reason').val('');	// reset value
		delete_element = element;
		$('#myModal_itemDelete').modal();
	}
	
	// for transaction
	window.ask_transaction = function(element, timeOrder){
		
	};
	
	// alert for way to pay
	window.ask_payment_way = function(element, timeOrder){
		showCloseTable();
		var method_way = $("#method_way").html();
		$("#submitButton").show();
		submit_type = "confirm_to_pay";
			
		main_id = timeOrder;
		main_element = element;
		displayModal('Method to pay', method_way );
	};
	
	window.closeTable = function(){
		showCloseTable();
	}
	
	// for dialog button
	window.closeModel = function(){
		submit_type = '';
		$("#closeButton").click();
	};
	
	
	$("#submitButton").click(function(){
		if( subtotal_global < 1 )
			subtotal_global = $('.total_money').text();
		
		switch( submit_type ){
			
			case 'confirm_for_refund_method':
					var amount = $('input[name=methodRefund]').eq(0).val();
					var reason = $('input[name=methodRefund]').eq(1).val();
					//alert(amount+" "+reason)
				break;
			
			case 'change_table_number':
					$table_number = $('input[name=table_number]:checked').val();	
					$.ajax({
			            type: "POST",
			            url: '{site_url}/loading2',
			            data: {'type':'change_table_number','table_number':$table_number, 'key': time_key },
			            success: function (data) {
								closeModel();
								if (data=='success'){
									//window.location.assign("{site_url}/cashier");
									//$('img').each(function(){
									$('.table_number').each(function(){	
										attr = $(this).attr('ref');
										if ( attr==time_key ){
											//$(this).attr('src','{assets}images/table/'+$table_number+'.jpg');
											$(this).html($table_number);
										}
									});
								}else{
									displayModal("Error", data);
								}
			            },
			            error: function (err) {
							// alert(err)
						
			            }
					});
				break;
				
			case 'split_order':
					$("#submitButton").hide();
					var split_way = $("input[type=radio][name=wayToSplit]:checked").val();
					changeModalTitle("What money to pay for 1 of "+split_way+" ways is:");
					changeModalBody("<h3 style='color:red'>$"+ ( subtotal_global / split_way).toFixed(2) +"</h3>");
				break;
			
			case 'payment':				
					closeModel();
					makePayment();
					$("#submitButton").hide();
				break;
			
			case 'confirm_to_pay':
					// get type of method
					submit_type = "payment";
					// get type of payment method
					methodType = $("input[type=radio][name=methodPayName]:checked").val();
					
					changeModalTitle("Confirmation");
					changeModalBody("<h3 style='color:red'>Would you want to make a payment?</h3>");
				break;
		}
		
		// alert(submit_type+" "+ subtotal_global)
	});
	
	
	window.displayModal = function( $title, $content){
		changeModalTitle($title);
		changeModalBody($content);
		$("#myModal-info").modal();
	};
	
	window.changeModalTitle = function($title){
		$(".modal-title-info").html( $title );
	}
	
	window.changeModalBody = function($content){
		$(".modal-body-info").html( $content );
	}
	
	$('#refund_button').click(function(){
		$('#myModalRefund').modal();
	});
	
	
	// for refunding
	$('#refund_submit').click(function(){
		
		// check value		
		var amount = $("input[type=text][name=methodRefund]").eq(0).val();
		var reason = $("input[type=text][name=methodRefund]").eq(1).val();
		var str_length = 10;
		
		reason = reason.trim();
		amount = parseFloat(amount);
		
		if ( !isNaN(amount) && reason.length > str_length ){
			$("input[type=text][name=methodRefund]").eq(0).val(amount);
			$('.refund_confirm').eq(0).html("<h3>Are you sure you want to make this transaction?</h3>");
			$(this).hide();
			$('.refund_confirm').show();
		}else{
			str = "Please input right";
			error_number = 0;
			
			if(isNaN(amount)){ 
				$("input[type=text][name=methodRefund]").eq(0).val('');
				str += " Amount ";
				error_number = 1;
			}
			if(reason.length < str_length ){ 
				$("input[type=text][name=methodRefund]").eq(1).val('');
				if(error_number > 0)
					str += " and ";
				str += " Reason ";
			}
			
			$('.refund_confirm').eq(0).html("<h3>"+str+"</h3>").show();
		}
		
	});
	
	$('#refund_submit_confirm').click(function(){
		
		var amount = $("input[type=text][name=methodRefund]").eq(0).val();
		var reason = $("input[type=text][name=methodRefund]").eq(1).val();
		amount = parseFloat(amount);
		
		$.ajax({
		      url: '{site_url}/loading2',
		      type: 'post',
		      data: {'type':'save_refund_transaction','amount':amount, 'reason':reason},
		      success: function(data){      		
		       		if ( data.indexOf('done') > 0 ){
		       			displayModal("<h3 style='color:red'>Info</h3>", "<h4>Transaction was successfully done !</h4>");
		       			$(".cancel_submit").click();
		       		}
		      },
	            error: function (err) {
	            	//alert(err)
					displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
	            }
		});
		
	});
	
	// $("#countCashBack").click(function(){
		// //var amount = $("#firstAmount").val();
		// alert(23)
	// });
	
	window.showHideRow = function(number){
		$(".hide_"+number).fadeToggle();
	};
	
	window.getcashback = function(){
		total_money = $('.total_money').text();
		
		if(subtotal_global > 0){
			total_money = subtotal_global;
		}
		
		money_back = $('#cashback').val() - total_money;
		money_back = money_back.toFixed(2);
		if( money_back < 0 ){
			$('#cash_remain').html("Please input right Amount !");
		}else{
			$('#cash_remain').html("Give back to Customer: $"+money_back);
		}
		
	}
	
	
	
		
	
	// how long table stayed
	setInterval(function(){
		
		var current_date = new Date();
		var $currentH = current_date.getHours();
		var $currentM = current_date.getMinutes();
		var $currentS = current_date.getSeconds();
		
		var $string = '';
		
		$(".timing_count").each(function(){
			h = $currentH;
			m = $currentM;
			s = $currentS;
			
			$couting = $(this).attr('ref');
			parts = $couting.split(":");
			$remember = 0;
			$string = '';
			
			if ( (s - parseInt(parts[2])) < 0 ){
				s += 60;
				$remember = 1;
			}
			
			if( (s - parseInt(parts[2])) < 10 ){
				if((s - parseInt(parts[2]))<0){
					$string += "0"+(s - parseInt(parts[2]));
				}
				
			}else{
				$string += (s - parseInt(parts[2]));	
			}			
			
			$string = '';
			
			$second_min = $remember + parseInt(parts[1]);
			
			if( (m - $second_min) < 0 ){
				m += 60;
				$remember = 1;
			}else{
				$remember = 0;
			}
			
/*
			if( (m - $second_min) < 10 ){
				$string = "0"+(m - $second_min)+":"+$string;
			}else{
				$string = (m - $second_min)+":"+$string;
			}*/
			
			extra_hour = 0;
			remain_min = m - $second_min;
			
			if( remain_min < 10 ){
				$string = "0"+ remain_min;
			}else{
				if ( remain_min > 59 ){
					extra_hour = Math.floor(remain_min/60);
					remain_min = remain_min - extra_hour * 60;
				}
				$string = remain_min;
			}
			
			// testing
			extra_hour = 0;
			
			if( (extra_hour + h - $remember - parseInt(parts[0])) > 0 ){
				$string = ( extra_hour + h - $remember - parseInt(parts[0]))+":"+$string;
			}
			
			$(this).html("Stayed: "+$string+" mins");
			
			
		});
	}, 60000);
	
	
	
	/*
	//setting time for eating from lunch to dinner
	setInterval(function(){
		var date_time = new Date();
		var h = date_time.getHours();
		// auto refesh
		if( h > 12 && h < 23){
			$.ajax({
	            type: "POST",
	            url: '{site_url}/manager/close_a_part',
	            data: {'type':'whoiscashiers'},
	            success: function (data) {
	            	//alert(data);
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });
		}
				
		
	}, 30000);
	*/
	
	// show/hide message bubble
	$('#message_id').hide();
	
	var show_up = 0;
	$('.js-toggle-bottom-slidebar').click( function () {
		show_up++;
		if( $('#contactCheck:checked').val() ){
				$('#contactCheck').click();
		}
	});
	
			
	// message click
	
	$('#message_id').click( function() {
		if( show_up%2 == 0 ){
			$('#TopOf').click();
			show_up++;
			if( !$('#contactCheck:checked').val() ){
				$('#contactCheck').click();
			}
		}
	});
	
	
	//service charge
	window.serviceCharge = function(timeOrder){
		$.ajax({
		      url: '{site_url}/loading2',
		      type: 'post',
		      data: {'type':'service_charge_func','timeOrder':timeOrder},
		      success: function(data){      
			      	if( data.indexOf("Remove") > -1 ){
						Parts = data.split(':::');
						$('.service_charge').html(Parts[0]);
						service_charge = Parts[1];
						service_temp = Math.round( subtotal_main*service_charge/100  * 100) / 100;
						$('.service_charge_class').show().html("<br>  Service Charge ("+service_charge+"%):  $"+ service_temp );	
						total_money = subtotal_main + service_temp + tax_main;
						$('.total_money').html( total_money );
				    }else{
				    	$('.service_charge').html(data);
				    	service_charge = 0;
				    	$('.service_charge_class').hide();
				    	total_money = subtotal_main + tax_main;
						$('.total_money').html( total_money );
					}		
					
		      },
	            error: function (err) {
	            	//alert(err)
					displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
	            }
		});
	}
	
	// kitchen alert
	
	window.start_kitchenAlarm = function(){
		$.ajax({
            type: "POST",
            url: '{site_url}/loading2',
            data: {'type':'start_kitchenAlarm'},
            success: function (dataList) {
            		displayModal("Notice", "<h4><span style='color:red'>Open</span> alert for kitchen successfully</h4>");
            },
            error: function (err) {
				// alert(err)
			
            }
		});
	}

	window.stop_kitchenAlarm = function(){
		$.ajax({
            type: "POST",
            url: '{site_url}/loading2',
            data: {'type':'stop_kitchenAlarm'},
            success: function (dataList) {
            		displayModal("Notice", "<h4><span style='color:red'>Stop</span> alert for kitchen successfully</h4>");
            },
            error: function (err) {
				// alert(err)
			
            }
		});
	}
	
	window.money_change = function(val){
		
		total_amount = parseFloat( $('.total_money').text() );
		
		if( subtotal_global > 1 ){
			val -= subtotal_global;
		}else{
			val -= total_amount;
		}	
		if(val > 0)
			displayModal("<h4>Cash Return</h4>", "<h2>Returned amount: <span style='color: red; font-weight: bolder;'>$" + val.toFixed(2) + "</span></h2>");
	}
	
	window.money_change_custom_count = function(element){
		
		val = $(element).text();
		if(val.length <2)
			return;
		
		total_amount = parseFloat( $('.total_money').text() );
		val = parseInt(val.substring(1));
		
		if( subtotal_global > 1 ){
			val -= subtotal_global;
		}else{
			val -= total_amount;
		}	
		if(val > 0)
			displayModal("<h4>Cash Return</h4>", "<h2>Returned amount: <span style='color: red; font-weight: bolder;'>$" + val.toFixed(2) + "</span></h2>");
		else{
			displayModal("<h4>Cash Return</h4>", "<h2>Not enough money to pay</h2>");
			return;
		}		
		// reset
		$(element).text('');
		$('.cash_return_value').hide();
		
	}
	
	
	
	setInterval(function(){
		// hide duplicate order
		var aDuplicate = []
		$('#loading_page div.tableImage span:eq(0)').each(function(){
			
			if(aDuplicate.indexOf($(this).attr('ref')) > -1 ){
				$(this).parent().remove();
			}else{
				aDuplicate.push($(this).attr('ref'));	
			}
		});
		
		if(reset_page++ > reset_time){
			location.reload();
		}
	}, 1000);
	
	window.showtable = function(element){
		showCloseTable();
		$(element).hide().next().show(500);
	}
	
	//switch between cashier and server
	$('#frameClass').width("100%").height("680px");
	$('#serverShow').click(function(){
		$('#loading_frame').show();
		$('#payment_list').hide();
		$('#loading_page').hide();
		
		if( ($('#switch_loading').is(':visible'))=== true){
			$('#switch_loading').click();			
		}
		
		$(this).hide();
		$('#cashierShow').show();
	});
	$('#cashierShow').click(function(){
		$('#loading_frame').hide();
		$('#loading_page').show();
		$(this).hide();
		$('#serverShow').show();
	});
	
// return from server page	
	var time_from_waiter = 0;
	window.showCashierPage = function(ide){
		$('#cashierShow').click();
		time_from_waiter = ide;
		
		displayModal("<h4>Print Option</h4>", "<h2>What kind of action  to do</h2><br>"+$('#print_option').html());
	}
	
	window.printOption = function(){
		var name = $('input[name=print_option_name]:checked').val();
		switch(name){
			case 'kitchen':
					printForKitchen(time_from_waiter);
				break;
			case 'order':
					printOrder(time_from_waiter);
				break;
			
			case 'noprint':
				break;
		}
		// close modal
		$('#closeButton').click();
		
	}
// end from server page
	
	window.loadingPage = function(fageName){
		$('#payment_list,#loading_page2,#loading_page,#loading_frame').hide();
		$('#'+fageName).show();
	}
	
	window.money_change_custom = function(value){
		$('.cash_return_value').show();
		
		cash_return_value = $('a.cash_return_value');
		
		if(isNaN(cash_return_value.text())){
			value = (cash_return_value.text()).substring(1)+''+value;
		}
		
		cash_return_value.text( '$'+value)	
	}
	
	window.back_value = function(){
		//cash_return_value = $('a.cash_return_value').text().slice(0, -1);
		$('a.cash_return_value').text('');
	}
	
	// review page
	window.review_exist_table = function(){
		var exist_table_list = [];
		
		$('#loading_page .tableImage .check_duplicate').each(function(){
			ref = $(this).attr('ref');
			exist_table_list.push(ref);	
		});
		
		if(exist_table_list.length > 0){
			
			$.ajax({
				type: "POST",
				url: '{site_url}/loading2',
				data: {'type':'review_exist_table', 'array_time':exist_table_list},
				success: function (data){
					
					if(data.length > 1){
						var myObj = JSON.parse(data);
						
						$('#loading_page .tableImage .check_duplicate').each(function(){
							reff = $(this).attr('ref');
							reff = parseInt(reff);
							
							if( $.inArray(reff, myObj) > -1 ){
								$(this).parent().remove();
							}
						});	
					}
					
					
					
				},
				error: function (err) {
					 //alert(err)
				}
			})
		}}
	
});
</script>

<script src="{assets}js/jquery.calculator.plugin.min.js"></script>
<script src="{assets}js/jquery.calculator.min.js"></script>

<script>
$(function () {
	$.calculator.setDefaults({showOn: 'both', buttonImageOnly: true, buttonImage: '{assets}images/calculator.png'});
	$('#basicCalculator').calculator();
	//$('#sciCalculator').calculator({layout: $.calculator.scientificLayout});
});
</script>

<script src="{assets}js/slidebars.js"></script>
<script src="{assets}js/scriptbars.js"></script>