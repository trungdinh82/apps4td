
<style>
  .draggable{cursor:hand;cursor:pointer; float: left; margin: 0 10px 10px 0;border-style: solid; border-width: medium;border-color: gray;}
  
  .tableTitle{font-size:2.8em;}
  .peopleNum{font-size:1em;}
  .hideRow{display:none;}
  
  #saveButton{}
  #order_page{display:none}
  #font_action button{width:173px;text-align: left;}
  
  .cost{font-weight:bold;padding-left:25px;color:#264b4a}
  .tableImage{margin:14px;float:left;text-align:center;height:130px;}
  .hand{cursor:hand;cursor: pointer;}
  #font_action div{margin-bottom:6px;}
</style>

<div id="payment_page" style="width:100%;display: none;">
	<div align="center"><button class="btn btn-primary btn-lg" onclick="switchPage()">Back to Table Page</button></div>
	<div id="payment_action"></div>
</div>

<div id="password_alert" style="display: none;">
	<div align="center">		
		<label style="font-size:1.7em;"><input type="checkbox" style=" width: 20px; height: 20px; margin-right:10px;"/>Save Data</label>
		<input type="password" style="font-size:2em;width:120px;" onkeydown="passKeyCheck(this, event)"/>
		<button class="btn btn-primary btn-lg" style="margin-bottom:13px;" onclick="getPass(this)">Submit</button>
	</div>
	
</div>

<div id="table_page">
	<div>
		<div id="font_action" style="margin-top:10px;position:fixed;width:10%;left: 38px;">
			<?php
				if($permit)
					echo '<button class="btn btn-lg btn-primary" onclick="switchAction()">Edit</button>';
			?>

			<div style="height:35px;">
				<div id="welcome_tab">
					<div class="username" style="font-size:1.5em;display:inline" align="left"></div>
					<span style="font-size:1.3em;display:inline;padding-left:10px"><a href="javascript:logOutUser()">Not you</a></span>
					
				</div>
			</div>
			

			<div style="margin-top:5px;">
				<button class="btn btn-lg btn-success" onclick="myTable()">1. My Table</button>
			</div>
			<div style="margin-top:5px;">
				<button class="btn btn-lg btn-danger" onclick="otherOrder()">2. Order</button>
			</div>

			<div style="margin-top:5px;">
				<button class="btn btn-lg btn-success" style="width:170px;" onclick="changeTo('change_table', 5)"  id="change_table">3. Change Table</button>
			</div>

			<!--div style="margin-top:5px;">
				<button class="btn btn-lg btn-success" onclick="changeTo('kitchen_print',3)" id="kitchen_print">Kitchen Print</button>
			</div-->

			<div style="margin-top:5px;">
				<button class="btn btn-lg btn-success" onclick="changeTo('order_print',4)" id="order_print">4. Order Print</button>
			</div>

			<div style="margin-top:5px;">
				<button class="btn btn-lg btn-success" onclick="userCheck('payment')" id="payment">5. Order Detail</button>
			</div>

			<div style="margin-top:5px;">
				<button class="btn btn-lg btn-success" onclick="userCheck('short_payment')" id="short_payment">6. Fast Payment</button>
			</div>

			<div style="margin-top:5px;">
				<button class="btn btn-lg btn-success tipManagement" onclick="tip_step1()" >7. Tip Management</button>
			</div>

			<?php if($subdomain=="restaurant"): ?>
			<div style="margin-top:5px;">
				<button class="btn btn-lg btn-success" onclick="changeTo('kitchen_print',3)" id="kitchen_print">8. Kitchen Print</button>
			</div>			
			<?php endif; ?>
			
		</div>
		
		<div id="back_action">
			
			<button id="close_back" class="btn btn-lg btn-success" onclick="switchAction()">Close</button> &nbsp;&nbsp;&nbsp;&nbsp;
			<button id="createTable" class="btn btn-lg btn-primary">Create</button>
			<button id="saveButton" class="btn btn-lg btn-danger">Save</button>
			
		</div>
		
		<div id="drap_list"></div>
	</div>	
	<div style="position:fixed;width:22%;top: 10px; right: 0;border-style: groove;" id="togo_action">		</div>
</div>	

<div id="order_page" style="position: fixed;z-index: 500;top:1px;left:1px;height:1000px;">
	
		<button class="btn btn-lg btn-primary" onclick="switchPage()"> Back </button> 
		&nbsp;&nbsp;
		<span style="font-size:2.3em;margin-top:50px;color:red">Table: <label id="table_number"></label></span>
	
	<iframe src="{site_url}/waitermain/extend" id="frameClass" scrolling="no" frameBorder="0"></iframe>
</div>

<div id="mytablePage" class="hideRow">
	<div align="right" class="showTablePage" style="color:white;position: fixed;z-index: 999;top:150px;right:20px;width:13%;font-size:1.5em">
		
		<button type="button" class="btn  btn-lg btn-primary" onclick="returnOrderPage()" >Return</button>
		<a href="{site_url}login/logout" class="btn btn-lg btn-success" role="button">Log Out</a>
	</div>
	<div id="mytablePageInside"></div>
</div>

<div id="myTipManagement" class="hideRow">
	<div align="right" class="showTablePage" style="color:white;position: fixed;z-index: 999;top:10px;right:20px;width:18%;font-size:1.5em">
		
		<button type="button" class="btn  btn-lg btn-primary" onclick="returnOrderPage()" >Return</button>
		<button type="button" class="btn  btn-lg btn-primary" onclick="refeshTip()" >Update Page</button>
		<a href="{site_url}login/logout" class="btn btn-lg btn-success" role="button">Log Out</a>
	</div>
	<div id="myTipManagementInside"></div>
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
	<div align="right">
		<br>
		<button class="btn btn-primary" onclick="printFromSplit()">Print</button>
	</div>
</div>


<!-- METHOD Pay -->
<div class="hideRow" id="method_way">
	<div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">
  		
  		<label class="radio-inline">
	      <input type="radio" name="methodPayName" value="credit" checked>Credit
	    </label>
	    <label class="radio-inline">
	      <input type="radio" name="methodPayName" value="cash" >Cash
	    </label>

  	</div>
</div>
<!-- END METHOD Pay -->

<!-- DELETE ITEM Modal -->
<div class="modal fade" id="myModal_itemDelete" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title modal-title3"><h3 class="action_form_title">Delete Item</h3><br><hr></h4>
           <div class="form-group" style="padding-left: 15px;">
			  		<label>Reason: </label>
					<input type="text" id="delete_item_reason" style="width:450px;font-size:1.7em;"/>
					<input type="hidden" id="delete_item_code" />
					<div id="delete_item_error" style="color:red;font-size: 1.2em;margin-top:15px;"></div>
					<button class="btn btn-primary virtual_keyboard" style="margin-top:10px;">Virtual Keyboard</button>
					<div id="virtual_keyboard_delete" class="hideRow"></div>
			  </div>
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default" id="action_form_submit">Submit</button>
          <button type="button" class="btn btn-default cancel_submit" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- END DELETE ITEM Modal-->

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
			      <label><input type="radio" name="discount_type" value="5">5%</label>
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


<script>

site_url = "{site_url}";
assets = "{assets}";
var user_permission = {user_permission};
var cashier_homepage_permission = {cashier_homepage_permission};
var $table_list_full_info = {table_list};
var $table_list_number = [];
var all_table_element = "#drap_list div";
var delete_left_list = [];
var dataList = null;
var array_time = '';
var submit_type = "";
var double_click = false;
var refesh = false;
var exist_table = ""
var table_local_time = 0;
var next_step = "";
var temp_note = "";
var print_click = false;

var COLOR1 = "black";
var BORDER_COLOR1 = "gray";
var BG_COLOR1 = "white";

var COLOR2 = "blue";
var BORDER_COLOR2 = "red";
var BG_COLOR2 = "#b2c7c8";

var CLICK_KEY = "order";

var CLICK_LIST = ['order', 'payment', 'short_payment', 'kitchen_print', 'order_print', 'change_table']

var dragging = false;

var userInfoLabel = "USER_INFO";

function setKey( key_name, key_value ){
	sessionStorage.setItem( key_name , key_value);
}

function getKey( key_name ){
	return sessionStorage.getItem( key_name );
}

function logOutUser(){
	setKey(userInfoLabel, "");
	$("#welcome_tab").hide();
}



function printOrder(){
	// turn on, off printer list
	if(  $('#printList').html().length > 10 ){
		$('#printList').html("");
		return;
	}

	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'getTableList'},
		  success: function(data){
							
				var tableList = "<select onchange='printReceipt(this.value)' style='font-size:1.5em;width:150px;, height:45px;'><option value=0>- to table -</option>"+data+"</select>";
				$('#printList').html(tableList).show();
		  }
	});
}

function printReceipt(value){	
	document.getElementById("frameClass").contentWindow.printOrder(value,"cashier");	
	$('#printList').html("")
}

const reset_double_click = () => {
	double_click = false;
	CLICK_KEY = "order";
}

const tip_step1 = () =>{
	next_step = "tip2";
	if( getKey(userInfoLabel) ){
		final_after_password( getKey(userInfoLabel) )
	}else
		passwordPage();	
}

const passKeyCheck = (ele, e) => {
	// console.log()
	if( e.keyCode == 13 ) {
		
		$(ele).next().click()
	}
	
}

$( function() {
	
	if( getKey(userInfoLabel) ) {
		let returnObj = JSON.parse(getKey(userInfoLabel));
		let username = returnObj["name"][0].toUpperCase() + returnObj["name"].substr(1);
		$("#welcome_tab div").html( username );
		$("#welcome_tab").show()
	}else {
		$("#welcome_tab").hide()
	}
	
	getTableList();

	window.getTable = function(element){
		return parseInt($(element).find('td:eq(0)').html());
	}
	
	window.setTable = function(element, value){
		$(element).find('td:eq(0)').html(value);
	}
	
	window.getChair = function(element){
		return parseInt($(element).find('td:eq(1)').html());
	}
	
	window.setChair = function(element, value){
		$(element).find('td:eq(1)').html(value);
	}
	
	// load table
	var default_table = '<div class="ui-widget-content draggable square" onclick="table_click(this)" ondblclick = "edit(this)" align="middle" ref="1" style="width:115px;height:115px;border-radius:20px;"><table><tr><td class="tableTitle" width="85%">0</td><td valign="top" style="padding-top:10px;padding-right:3px;">2</td></tr></table><span class="cost"></span><br><h5 style="margin-top:15px;padding-left:22px;" class="timing_count" ref="0">1m</h5></div>';

	setInterval(function(){ loadFunctions() }, 1000);
	
	if( $table_list_full_info.length > 0 ){
		var tag = "";
		for(i=0; i < $table_list_full_info.length; i++){
			tag = default_table + tag;
		}
		$("#drap_list").append(tag)
		// $( ".draggable" ).draggable({ scroll: true });
		$( ".draggable" ).draggable();
		
		var count = 0;
		$( all_table_element).each(function(){
			setShape(this, parseInt( $table_list_full_info[count].table_style ));
			
			table_name = $table_list_full_info[count].table_name;
			setTable(this, table_name );
			
			chair_number = $table_list_full_info[count].chair_number;
			setChair(this, chair_number) 
			
			// set position
			$(this).offset({top:$table_list_full_info[count].top,left:$table_list_full_info[count].left});
			
			count++;
		})
	}
	
	window.tip_step2 = function(userNick, userType = ""){
		$.ajax({
			type: "POST",
			url: '{site_url}loading',
			data: {'type':'re_print', "userNick": userNick, "userType" : userType},
			success: function (data) {
				
					if(data){
						$('#table_page').hide();
						$('#mytablePage').hide();
						$('#myTipManagement').show();
						$("#myTipManagementInside").html(data);
					}
			},
			error: function (err) {
				// alert(err)
			}
		});
	}
		
	$("#saveButton").click(function(){
		var tableList = [];
		$( ".draggable" ).each(function(){
			table_name =  getTable(this);
			chair_number = getChair(this);
			
			position = $(this).position();
			style = $(this).attr("ref");
			
			var existed = false;
			
			var deleteSize = delete_left_list.length;
			
			if( deleteSize > 0 ){
				for( i = 0; i < deleteSize; i++){
					var offset = delete_left_list[i];
					offset = offset.split(',');
					if( offset[0] == position.top && offset[1] == position.left ){
						existed = true;
						
						break;
					}
				}
			}
			
			if(!existed){
				var table = {"table_name":table_name, "chair_number":chair_number, "table_style":style, "left":position.left, "top":position.top};
				tableList.push(table);
			}
			
		})
		
		$.ajax({
            type: "POST",
            url: '{site_url}/homepage/save_table',
            data: {'name':'table_plan', 'value':JSON.stringify(tableList) },
            success: function (data) {
				 alert("Successful");
            },
            error: function (err) {
				// alert(err)
			
            }
        });
		
			
	})
	
	$("#createTable").click(function(){
		$("#drap_list").append(default_table)
		$( ".draggable" ).draggable({ scroll: true });  

		// show save button
		$("#saveButton").show();
	});
	
	$("#saveButton").hide();
	
});

const passwordPage = () => {
	if( user_permission == 1 )
		displayModal( "Please input password",$("#password_alert").html() );
	else
		tip_step2("normal")
}

var final_after_password = ( data ) => {
	let returnObj = JSON.parse(data);
	
	switch(next_step){
		case 'tip2':
				tip_step2( returnObj["user"], returnObj["type"] );
				temp_note = returnObj;
			break;
		
		case 'order_page':
				setKey("homepageUserNick", returnObj["user"] );
				changeOrderPage();	
			break;

		case 'payment':
		case 'short_payment':
				if( returnObj["type"].includes("cashier") ){
					let num = (next_step == "short_payment")? 2 : 1;
					changeTo(next_step,num)
				}else{
					displayModal( "<span style='color:red'>Your account cannot access...  :( </span>",$("#password_alert").html() );
				}
			break;


	}
	next_step = "";
}

var submitCheckedPassword = (pass, checkbox = false, popup = false) => {
	// check password
	$.ajax({
		type: "POST",
		url: '{site_url}loading',
		data: {'type':'userCheck', 'pass': pass, 'tableLocalTime': table_local_time },
		success: function (data) {								
			
			if( !data.includes('not') ){
				if(checkbox){
					setKey(userInfoLabel, data);
					let returnObj = JSON.parse(data);
					let username = returnObj["name"][0].toUpperCase() + returnObj["name"].substr(1);
					$("#welcome_tab div").html( username );
					$("#welcome_tab").show();
				}
				final_after_password( data )

				if( popup )
					$("#closeButton").click();				
			}else{
				displayModal("Error", "<h2>You don't have permission to access...  :( </h2>");
			}
			
		},
		error: function (err) {
			// alert(err)
			$("#closeButton").click();
		}
	});	

	table_local_time = 0;
}

var getPass = (ele)=>{
	let val = $(ele).prev().val();
	let checkbox = $(ele).prev().prev().find("input").is(":checked")
		
	if( val.length > 2 ){
		submitCheckedPassword(val, checkbox, true);
	}else{
		alert("Password does not match");
	}
	
}

var changeOrderPage = () => {

	document.getElementById("frameClass").contentWindow.call_from_parent_orderLoading()
	switchPage("order");
}

var editing = getKey("edit");

window.page_title = function() {
	return "homepage";
}

window.table_click = function( element ){

	// convert table to ID time
	
	table_num = getTable(element);	
	table_time = dataList.filter( item => {
		return item.table_number == table_num;
	})

	if( !table_time[0] && CLICK_KEY!= 'order'){		
		alert("This one does not have data yet.")		
	}

	switch( CLICK_KEY ){
		case CLICK_LIST[1]:	// payment
				
				print_click = false;
				
				if( table_time[0] ){
					openPayment( table_time[0].table_time )
				}				
			break;
		
		case CLICK_LIST[2]:	// short payment				
				if( table_time[0] ){
					ask_payment_way( '', table_time[0].table_time )
				}

			break;

		case CLICK_LIST[3]:	// kitchen print
				if( table_time[0] ){
					printForKitchen( table_time[0].table_time )
				}
			break;	

		case CLICK_LIST[4]:	// order print	
			
				print_click = true;

				if( table_time[0] ){
					printOrder( table_time[0].table_time )
				}
			break;	

		case CLICK_LIST[5]:	// change table				
				if( table_time[0] ) {
					change_table_step1( table_num )
				}
			break;		

		default:	// order			

				if( ( $("#font_action").is(":visible" ) ) ){
					
					table_num = getTable(element);
					$("#order_page span").first().html("Table: " + table_num)
					$("#table_number").html(table_num);
					
					setKey("table_index", table_num);
					
					if( user_permission == 1 ){
						if(table_time[0]){
							table_local_time = table_time[0].table_time;
						}

						next_step = "order_page";

						if( getKey(userInfoLabel) ){
							let returnObj = JSON.parse(getKey(userInfoLabel));
							submitCheckedPassword( returnObj['pass'] );
						}else
							passwordPage();
						
					}else{
						changeOrderPage();
					}

					
				}else{
					$("#saveButton").show();
				}
			break;
	}
	if(!double_click){
		defaultColor()
		CLICK_KEY = CLICK_LIST[0];
	}
}



// change table
const change_table_step1 = (table_num, togo = false) => {	
	let tableList = [];
	for(i=0; i < $table_list_full_info.length; i++){
		tableList.push( parseInt($table_list_full_info[i]["table_name"]) );
	}
	
	tableList.sort(function(a, b){return a - b});
	
	let table_option = '';

	if( togo ) {	// togo service
		table_time = table_num
	} 
	else {	//table service
		table_time = dataList.filter( item => {
			return item.table_number == table_num;
		})
		table_time = table_time[0].table_time
	}

	$.ajax({
		type: "POST",
		url: '{site_url}loading',
		data: {'type':'loading_exist_table'},
		success: function (dataList) {
			dataList += table_num + '*';
			let j = 0;
			for(i=0; i < tableList.length; i++){
				let table_item = tableList[i];

				if( dataList.indexOf('*'+table_item+'*') > -1 ) {
					j++;
					continue;
				}				
				
				let table_item_str = ( parseInt(table_item) < 10 )?'0'+table_item: table_item;
				
				let next_line = ( (i+1-j)%7 == 0 )?"<br/>":'';

				table_option += '<input type="radio" name="table_number" id="number_'+table_item+'" value="'+table_item+'" '+` onclick="moveTable( ${table_item}, ${table_time} )"  `+' /><label style="font-size:1.6em;" for="number_'+table_item+'">&nbsp;'+ table_item_str +'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>'+ next_line;
					
			}
			displayModal(`Change Table <b style='color:red'>${table_num}</b> to Table`, table_option);
		},
		error: function (err) {
			// alert(err)
		
		}
	});	
}

const moveTable = ( des_table_num, from_table_time ) => {
	$.ajax({
		type: "POST",
		url: '{site_url}loading',
		data: {'type':'change_table_number','table_number':des_table_num, 'key': from_table_time },
		success: function (data) {				
					
			if (data=='togo'){
				// window.location.assign("{site_url}cashier");
				console.log(4)
				location.reload();
			}
			else	
				if (data=='success'){										
					if( refesh )
						location.reload();
				}else{
					displayModal("Error", data);
				}
				
		}, 
		error: function (err) {
			// alert(err)
			displayModal("Error", data);
		}
	});

	closeModel();	
}

const service_click = (id, server_title, service = 'togo') => {

	switch( CLICK_KEY ){
		case CLICK_LIST[1]:	// payment
				openPayment( id )
				
			break;

		case CLICK_LIST[2]:	// short payment
				// if( service != 'togo' ){	// service like door dash, uber eat, grub hub
				// 	// showCloseTable();
				// 	$("#submitButton").show();
				// 	submit_type = "payment";
				// 	main_id = id;
										
				// 	// get type of payment method
				// 	methodType = 'credit';			
				// 	displayModal('Confirmation', "<h3 style='color:red'>Would you want to make a payment?</h3>" );
				// 	// get type of method
					
					
				// }else 	// for togo
					ask_payment_way( '', id )
			break;

		case CLICK_LIST[3]:	// kitchen print
				printForKitchen(id)
			break;
		
		case CLICK_LIST[4]:	// order print	
				printOrder( id )
			break;

		case CLICK_LIST[5]:	// change table
			refesh = true;
			change_table_step1( id, true )
			break;	
		

		default:	
				setKey("table_index", id);
				document.getElementById("frameClass").contentWindow.call_from_parent_orderLoading();

				$("#order_page span").first().html( server_title )

				switchPage("order");
			break;
	}	
	
	if(!double_click){
		defaultColor()
		CLICK_KEY = CLICK_LIST[0];
	}
}



const openPayment = (table_code) => {
	$.ajax({
		type: "POST",
		url: '{site_url}loading',
		data: {'type':'loading_for_cashier_a_recored', 'timeOrder': table_code},
		success: function (data) {
			
				// empty (file is cleaned)... no_valid_record: don't search any record
				
				switch(data){
					case "nothing":
					
						break;
					
					case "no_record":							
					case "<script>var record_item_list = [] <\/script>no_record":
							//location.reload();
							alert("Order does not exist");
						break;

					default:							
							switchPage("payment");
							$("#payment_action").html(data);
							$("#create_group").hide();
						break;	
				}
		},
		error: function (err) {
			// alert(err)
		}
	});
}

window.otherOrder = function(){
	$("#order_page span").first().html( "Other Service" )
	$("#table_number").html("Other")
	setKey("table_index", "other");
	document.getElementById("frameClass").contentWindow.call_from_parent_orderLoading();
	switchPage("order");
}
		
// window.orderTable = function(element){
// 	getTable(element);
// 	switchPage();	
// }

window.returnOrderPage = function(){
	$('#table_page').show();
	$('#mytablePage').hide();
	$('#myTipManagement').hide();
	if(!double_click)
		defaultColor()
}

window.myTable = function(){
	
	$.ajax({
		  url: site_url + 'mytable',
		  type: 'post',
		  data: {},
		  success: function(data){
				$('#table_page').hide();
				$('#myTipManagement').hide();
				$('#mytablePage').show();
				$('#mytablePageInside').html(data);
				
				//printForKitchen(123)
		  },error: function (err) {
				displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
		  }
		 });
}

window.switchPage = function( page = "table"){
	$("#order_page, #table_page, #payment_page").hide();	
	$("#" + page + "_page").show();
	if( page == "table" && !double_click)
		defaultColor();
}

window.switchAction = function(){
	$("#font_action, #back_action").toggle();
}


window.setShape = function(element, $shape){

	if( $shape == 1 ){
		setStyle(element,"115px", "115px", "20px","12px", "0px");			
	}

	if( $shape == 2 ){	
		setStyle(element,"130px", "130px", "115px","15px", "10px");
	}

	if( $shape == 3 ){	
		setStyle(element,"180px", "115px", "20px","-50px", "-5px");
	}

	if( $shape == 4 ){	
		setStyle(element,"115px", "160px", "20px","10px", "20px");
	}
	
	if( $shape == 5 ){	
		setStyle(element,"110px", "100px", "20px","12px", "0px");
	}

	if( $shape == 6 ){	
		setStyle(element,"160px", "160px", "115px","15px", "10px");
	}

	if( $shape == 7 ){	
		setStyle(element,"190px", "115px", "20px","60px", "0px");
	}

	if( $shape == 8 ){	
		setStyle(element,"115px", "190px", "20px","10px", "30px");
	}

	if( $shape == 9 ){	
		setStyle(element,"260px", "115px", "20px","10px", "30px");
	}

	if( $shape == 10 ){	
		setStyle(element,"115px", "260px", "20px","10px", "30px");
	}

	// setStyle(element,"115px", "115px", "20px","12px", "0px");	

	if( $shape > 0 && $shape < 11 ){
		$(element).attr("ref", $shape);
	}	
}
  
window.setStyle = function(element, width, height, radius, padLeft, padTop){
	  $(element).css({"width":width, "height": height, "padding-left":padLeft, "padding-top":padTop, "border-radius": radius});
}

window.getTableList = function(){
	$( all_table_element ).each(function(){
		$table_list_number.push( getTable(this) );
	});
}

window.edit = function(ele){	

	var stopReturn = false;
	
	var $path = prompt("Would you like to Edit or Delete Table: \n( 1: Edit - 2: Delete )");
	
	if( $path && $path.length > 0 && $path.length < 2 && $path < 3 && $path > 0){
		if($path == 2){

			// Delete table
			offset = $(ele).offset();
			ele.remove();
			delete_left_list.push( offset.top + "," + offset.left )
			
			stopReturn = true;
		}else{
			// null
			
			if(!$path)
				stopReturn = true;
			
		}
	}

	if(stopReturn || !$path)
		return;


	var $shape = prompt(`What is kind of table \n\n 1: square (2 chairs) - 2: round (4 chairs) - 3: Horizontal (4 chairs) \n\n4: Vertical (4 chairs) - 5: square (6 chairs) - 6: round (6 chairs) \n\n 7: Horizontal (6 chairs) - 8: Vertical (6 chairs) - 9: Horizontal (8 chairs)  \n 10: Vertical (8 chairs)
	`);
	
	// offset = $(ele).offset();
	// position = $(ele).position();
	// alert(  offset.left + ", " + offset.top +" and "+ position.left + ", " + position.top)
	if( $shape && $shape.length > 0 && $shape.length < 2){
		setShape(ele, $shape);
	}
	
	var $table_name = prompt("Please input Table name:");
	
	var $chair_number = prompt("Please input number of chair:");
	
	if( $table_name && $chair_number && $table_name.length > 0 && $chair_number.length > 0 ){
		$(ele).find('td:eq(0)').html($table_name);
		$(ele).find('td:eq(1)').html($chair_number);
	}	
	
	// if( $shape || ($table_name && $chair_number) )
		// $("#saveButton").show();
}

window.printForKitchen = function(key){
	open('POST', site_url + "loading/printkitchen_ticket", {"printKey":key}, '_blank');
};

window.printKitchenJSON = function(key){
	// ope n('POST', site_url + "loading/printkitchen_json", {"printKey":key}, '_blank');
}

const userCheck = (verify = "") =>{
	// payment => changeTo('payment',1)
	// short_payment => changeTo('short_payment',2)
	next_step = verify;

	if( getKey(userInfoLabel) ){
		final_after_password( getKey(userInfoLabel) )
	}else{
		if(cashier_homepage_permission==1){
			displayModal( "Please input password",$("#password_alert").html() );
		}else{
			if(verify=="") return;

			switch( verify ){
				case "payment":
						changeTo('payment',1);
					break;
				
				case "short_payment":
						changeTo('short_payment',2);
					break;
				default	:
					displayModal( "Please input password",$("#password_alert").html() );
					break;

			}
		}
	}
		
}

const changeTo = (type='order', number) =>{
	if( number ==1 || number ==2 ) {
		userCheck()
	}
	defaultColor();
	if( CLICK_KEY == CLICK_LIST[number] ){
		if(double_click){
			CLICK_KEY = CLICK_LIST[0];
		}else{
			$("#"+type).css({"background-color":"red", "color":"white"});			
		}
		double_click = !double_click;
		
	}else{
		
		$("#"+type).css({"background-color":"yellow", "color":"red"});
		CLICK_KEY = CLICK_LIST[number];
		double_click = false;
	}
}

const defaultColor = () =>{
	$("#payment, #short_payment, #kitchen_print, #order_print, #change_table").css({"background-color":"#5cb85c", "color":"white"});

	// CLICK_KEY = CLICK_LIST[0];
}

const countTiming = (timingCount) => {
	var current_date = new Date();
	var $currentH = current_date.getHours();
	var $currentM = current_date.getMinutes();
	
	var $string = '';
	
	h = $currentH;
	m = $currentM;
	parts = timingCount.split(":");

	let current_time = $currentM + $currentH * 60
	let user_time = parseInt(parts[1]) + parseInt(parts[0]) *60
	let sub_time = current_time - user_time
	
	if( parseInt(sub_time/60) > 0 ){
		$string = parseInt(sub_time/60) + "h ";
		sub_time = sub_time % 60;
	} 
		
	if( parseInt(sub_time) > 0 ) {
		$string += parseInt(sub_time);
	}else
		$string = 1;
	
	return $string;
}

// review page
window.review_exist_table = function(){
	var exist_table_list = [];
	
	// remove same time table
	$('#togo_action .tableImage .check_duplicate').each(function(){
		ref = $(this).attr('ref');
		if( exist_table_list.indexOf(ref) > -1 ){
			$(this).parent().remove()				
		}else{
			exist_table_list.push(ref);	
		}			
	});

	if(exist_table_list.length > 0){
	
		$.ajax({
			type: "POST",
			url: '{site_url}loading',
			data: {'type':'review_exist_table', 'array_time':exist_table_list},
			success: function (data){
				
				if(data.length > 1){
					var myObj = JSON.parse(data);
					
					$('#togo_action .tableImage .check_duplicate').each(function(){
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
	}
}


// get price to togo, service list
const service_price = () => {

	$.ajax({
		type: "POST",
		url: '{site_url}loading',
		data: {'type':'service_price_list', 'array_time':array_time},
		success: function (data){ 
			if(data!='empty_data'){
				let price_list = JSON.parse(data);
				$("#togo_action span.service_money").each(function(){
					let ref = $(this).attr("ref");
					for( i=0; i < price_list.length; i++) {
						if( ref == price_list[i].key ) {
							if( Number.parseFloat(price_list[i].total)  < 0.5 )
								$(this).parent().hide()
							else		
								$(this).html( Number.parseFloat(price_list[i].total).toFixed(2) );
							break;
						}
					}
				})
			}
		},
		error: function (err) {
				//alert(err)
		}
	});
}

window.loadFunctions = function(){
	var table_list_exist = [];
	// load actived table
	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'loading_exist_table_with_info'},
		  success: function(datas){ 
			// alert(datas)
			dataList = JSON.parse(datas);

			dataList.map( item =>{
				table_list_exist.push(item.table_number);
			})

			$("h5.timing_count").html("").hide()
			$(all_table_element).each(function(){
				if( jQuery.inArray( getTable(this), table_list_exist) > -1  ){

					// get current item
					let current = dataList.filter( item => {
						return item.table_number == getTable(this) 
					})
					$(this).css({"color":COLOR2, "border-color": BORDER_COLOR2, "background-color": BG_COLOR2});
					$(this).find("span.cost").html( "$"+current[0].table_total.toFixed(2) ).show().offset( { top: $(this).offset().top+ $(this).height()/2 + 35, left: $(this).offset().left +25 })

					time_return = countTiming( current[0].timming )
					$(this).find("h5.timing_count").html( time_return + "m").show()
					
				}else{
					$(this).css({"color":COLOR1, "border-color": BORDER_COLOR1, "background-color": BG_COLOR1});
					$(this).find("span.cost").hide()
				}

				
			})
						
		  }
	});

	// loading togo order
	// togo_action
	
	$.ajax({
		type: "POST",
		url: '{site_url}loading',
		data: {'type':'loading_for_service_only', 'array_time':array_time},
		success: function (data) {
			// alert(data)
			// empty (file is cleaned)... no_valid_record: don't search any record
			if(data=='empty_data'){			
				return;
			}else if( data=='no_valid_record')
				return;
			
			loaded = true;
		
			$("#togo_action").append(data);
			
			var table_list = $("#togo_action .table_list_show").html();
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
				let pass_service = info[0].toUpperCase();

				if(info[1] && info[1].length > 1){ 
					more = '<br>To: '+info[1];
					pass_service += ": " + info[1];
				}else	
					more = '';						
				
				// check duplicate
				var aDuplicate = []
				
				if(aDuplicate.indexOf(parts[2]) > -1 ){
					continue;
				}else{
					aDuplicate.push( parts[2] );
				}				
				
				$("#togo_action").append(`
					<div class="tableImage">
						<span onclick="service_click(${parts[2]},'${pass_service}', '${info[0]}')" ref="${parts[2]}" ref2="${info}" class="check_duplicate hand" >
							<image style="padding-bottom:2px;" src="{assets}images/table/${info[0]}.jpg" class="img-circle" ref="${parts[2]}" width="100" height="100"/>
							<b style="color:blue;font-size:1em;margin:5px;">${more}</b><br>
						</span>$<span class="service_money" ref="${parts[2]}">1</span>
					</div>`);
				
			}

			array_time = $("#togo_action .listTimeData").html();
				
			// remove loading data
			$("#togo_action .table_list_show").remove();
			$("#togo_action .listTimeData").remove();
			
		},
		error: function (err) {
				//alert(err)
		}
	});

	review_exist_table();

	//price for service
	service_price();

	togo_action_content = $("#togo_action").html();
	if( togo_action_content.length < 100 )
		$("#togo_action").hide()
	else
		$("#togo_action").show()
}



$( function() {
	// START Payment SECTION
	var loaded = false;	
	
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
	
	var reset_time = 60*30; // 30 minutes
	var barcode = 0;
	
	var time_order_detail = 0;	

	var action_form = '';

	var totalOrder = 0;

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
	
	window.accept_delete = function(element){
		// show keyboard button and hide keyboard list
		$(".virtual_keyboard").show().next().hide();
		
		// // save value		
		
		action_form = "accept_delete";
		
		$('#delete_item_reason').val('');	// reset value
		check_element = element;
		$(".action_form_title").html("Delete Item")
		$('#myModal_itemDelete').modal();
	}

	window.showCloseTable = function(){
		$('.tableBox').hide(1000);
		$('.tableImage').show();
	}
	
	window.delete_action = function(){
		// update delete list
		
		var reason = ($("#delete_item_reason").val()).trim();
		
		$.ajax({
			type: "POST",
			url: '{site_url}loading',
			data: {'type':'update_delete_list', 'itemList':item_delete_list, 'reason': reason,'element':check_element},
			success: function (data) {								
					if(data=='success'){
						$('#delete_item_reason').val('');
						$('.cancel_submit').click();
						$('#switch_loading').click();
						$('.virtual_keyboard').show().next().hide();
						return;
					}else{
						if(data=='exit'){
							$("#payment_page").hide();
							$("#order_page").hide();
							$("#table_page").show();
						}
					}
			},
			error: function (err) {
						alert(err)
			
			}
		});
	}

	window.printOrderSplit = function(split_num){
		showCloseTable();
		console.log("printKey: "+time_order_detail, "cashier_name: "+"{cashier_name}", 'keyList:'+keyList, 'discount_percent:'+ discount_price, 'discount_type:'+ discount_type, 'split_num:'+split_num);
		// return;
		if( (discount_price > 0 && discount_print_type == "all" && keyList.length > 0) || (discount_price > 0 &&  discount_type=='dollar' && discount_print_type != "part" ) ){
			open('POST', "{site_url}loading/printorder_with_discount", {"printKey":time_order_detail, "cashier_name":"{cashier_name}", 'keyList':keyList, 'discount_percent': discount_price, 'discount_type': discount_type, 'split_num':split_num}, '_blank');
		}else{
			open('POST', "{site_url}loading/printorder", {"printKey":time_order_detail, "cashier_name":"{cashier_name}", 'keyList':keyList, 'discount_percent': discount_price, 'discount_type': discount_type, 'split_num':split_num}, '_blank');	
		}

	} 
	window.printOrder = function(key){		
		

		if(print_click) {
			// clear discount for normal print (not inside detail payment)
			discount_price = 0;
			discount_type = '';
			keyList = [];
		}
		
		showCloseTable();
		
		if( (discount_price > 0 && discount_print_type == "all" && keyList.length > 0) || (discount_price > 0 &&  discount_type=='dollar' && discount_print_type != "part" ) ){
			
			// console.log('discount_percent', discount_price, 'discount_type', discount_type)
			open('POST', "{site_url}loading/printorder_with_discount", {"printKey":key, "cashier_name":"{cashier_name}", 'keyList':keyList, 'discount_percent': discount_price, 'discount_type': discount_type}, '_blank');
		}else{
			// console.log(2)
			// console.log('discount_percent', discount_price, 'discount_type', discount_type)
			open('POST', "{site_url}loading/printorder", {"printKey":key, "cashier_name":"{cashier_name}", 'keyList':keyList, 'discount_percent': discount_price, 'discount_type': discount_type, 'deliver_percent_more': 0}, '_blank');
		}		
	};

	// delete item
	window.delete_item = function(element, code){
		$('#button_accept').show();
		
		$(element).parent().parent().remove();
		item_delete_list.push(code);
	}
	
	$('#action_form_submit').click(function(){
		var reason = ($("#delete_item_reason").val()).trim();
		var number = 5;
		if ( reason.length <=  number ){
			$('#delete_item_error').html('Minimum length of reason is ' + number);
			return;
		}

		switch(action_form){
			case "accept_delete":				
					delete_action();	
					$('.cancel_submit').click();				
				break;
				
			case "avoid_ticket":
					acceptAvoidTicket()					
				break;	
		}

	});

	// alert for way to pay
	window.ask_payment_way = function(element, timeOrder){		
		showCloseTable();
		var method_way = $("#method_way").html();
		$("#submitButton").show();
		submit_type = "confirm_to_pay";
			
		main_id = timeOrder;
		displayModal('Method to pay', method_way );
	};

	window.clearSelection = function(){
		$("#allTable tr td.sothutu").click()
	}	

	window.moveItem = function(table){

		if(keyList.length < 1){			
			alert("Please select items before moving to?")
			return;
		}

		var table_option='';
		$.ajax({
				type: "POST",
				url: '{site_url}loading',
				data: {'type':'loading_exist_table_to_move', 'table': table},
				success: function (dataList) {
					dataList = JSON.parse(dataList)
					// console.log(dataList)
					i = 0;
					dataList.map( obj =>{						
						checked = (++i == 1)?"checked":'';
						next_line = ( i%7 == 0 )?"<br/>":'';						

						table_option += '<input ' + checked + ' type="radio" name="table_item_number" id="number_'+obj[1]+'" value="'+table+'_to_'+obj[1]+'"/><label for="number_'+obj[1]+'">&nbsp; '+obj[0]+' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>'+next_line;

					})

					table_option += '<input type="radio" name="table_item_number" id="number_new" value=""/><label for="number_new"><input type=number click="alert(3)"/> </label>';

					$("#submitButton").show();
					submit_type = "moving_items";					
					displayModal("Moving Items to", table_option);
						
				},
				error: function (err) {
					// alert(err)
				
				}
			});		
		}	

	window.printFromSplit = function(){
		var split_way = $("input[type=radio][name=wayToSplit]:checked").val();	
		print_split(split_way)
	}

	//service charge
	window.serviceCharge = function(timeOrder){
		$.ajax({
			url: '{site_url}loading',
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
					
					// to reset price at tooltip
					repeat_tooltip_max = 1;
					
			},
				error: function (err) {
					//alert(err)
					displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
				}
		});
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

	window.merged_table = function(key){
		showCloseTable();
		time_key = key;
		
		$.ajax({
				type: "POST",
				url: '{site_url}loading',
				data: {'type':'loading_exist_table_to_merge', 'key': key},
				success: function (dataList) {
						var table_option='';
						dataList = dataList.split(':');
						//alert(dataList.length)
						var checked = '';
						var next_line = '';
							
						for( i = 0; i < dataList.length-1; i++ ){
							//alert(i+'  '+dataList[i])
							checked = ( (i+1) == 1)?"checked":'';
							next_line = ( i%7 == 0 && i!= 0 )?"<br/>":'';
							table_option += '<input '+checked+' type="radio" name="table_number" id="number_'+dataList[i]+'" value="'+dataList[i]+'"/><label for="number_'+dataList[i]+'">&nbsp;'+dataList[i]+'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>'+next_line;
						}
						
						$("#submitButton").show();
						submit_type = "merge_table";
						
						displayModal("Merge to Table", table_option);
				},
				error: function (err) {
					// alert(err)
				
				}
			});
	}

	window.divideOrder = function(key){
		time_order_detail = key
		amount = $('#table_'+key+' .total_money').text();
		subtotal_global = amount;
		
		$("#submitButton").show();
		submit_type = "split_order";
		
		displayModal('Would you like to split into?', $('#divide_section').html() );
	};
		
	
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
			result += 'Discount ('+(discount)+'%): -$'+ discount_total.toFixed(2)+ "<br>";
		}else{
			discount_total = discount;
			result += 'Discount: -$'+ discount_total.toFixed(2)+ "<br>";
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
	};

	window.showHideRow = function(number){
		$(".hide_"+number).fadeToggle();
	};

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

	window.print_split = function(split_num){
		closeModel();
		printOrderSplit( split_num );
	}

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

	window.discount_order = function(element, key){
		
		// show modal		
		discount_id = key;
		$("#myModal").modal();
	};
	
	$('.discount_submit').click(function(){
		
		$("#first_discount_radio").prop('checked');
				
		var discount = $("input[type=radio][name=discount_type]:checked").val();
		
		discount_print_type = $("input[type=radio][name=discount_print_type]:checked").val();
		
		if(discount_print_type == 'all')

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

	// create virtual keyboard
	keyboard_virtual = '1234567890qwertyuiopasdfghjklzxcvbnm';
	combo_character = "<hr><div style='margin-top:10px;margin-left:3px;'>";	
	
	for(i=0; i < keyboard_virtual.length; i++){
		
		switch(i){
			case 10:
					combo_character += "</div><div style='margin-top:13px;margin-left:12px;'>";
				break;
			
			case 20:
					combo_character += "</div><div style='margin-top:13px;margin-left:35px;'>";
				break;

			case 29:
					combo_character += "</div><div style='margin-top:13px;margin-left:70px;'>";
				break;		
		}
		combo_character += "<button class='btn btn-primary btn-lg' style='margin-right:6px;padding:13px 17px;font-size:22px;'>"+keyboard_virtual[i]+"</button>";
	}
	
	combo_character += `</div>
		<div style='margin-top:13px;margin-left:30px;'>
			<button class='btn btn-info btn-lg' style='width:250px;font-size:22px'>Space</button> 
			<button class='btn btn-danger btn-lg' style='font-size:22px'>Back Space</button> 
			<button class='btn btn-success btn-lg' style='font-size:22px'>Hide</button> 
		</div>`;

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
		
		switch(character) {
			case "Space":
					element.val( input_content + ' ' );
				break;
			
			case "Back Space":	
					element.val( input_content.slice(0, -1) );
				break;

			case "Hide":	
					$(".virtual_keyboard").show().next().hide();
				break;	

			default:
				element.val( input_content + character );
		}
	});
  
	$('.virtual_keyboard').click(function(){
		$(this).hide().next().show();
	});
	
  // end virtual keyboard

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
            url: '{site_url}loading',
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

	// avoid a ticket
	window.avoidTicket = function(element, timeLine){
		
		
		return
		$.ajax({
            type: "POST",
            url: '{site_url}/loading',
            data: {'type':'delete_order', 'time_id':timeLine},
            success: function (data) {
            	if(data)
            		$(element).parent().parent().parent().parent().hide();
            },
            error: function (err) {
				// alert(err)
            }
        });        
	}
	
	var current_element = "";
	
	// click to image
	window.doingTable = function(element){
		
		// current_element = element;
		
		resetDiscount();
		//reset delete list
		item_delete_list = [];

		time_order_detail = main_id;
		// check add on
		$.ajax({
            type: "POST",
            url: '{site_url}loading',
            data: {'type':'loading_for_cashier_a_recored', 'timeOrder': main_id},
            success: function (data) {
            	
					// empty (file is cleaned)... no_valid_record: don't search any record
            		switch(data){
            			case "nothing":
            			
            				break;
            			
            			case "no_record":							
						case "<script>var record_item_list = [] <\/script>no_record":
								$("#payment_page").hide();
								$("#order_page").hide();
								$("#table_page").show();
							break;	
            			default:
		            			discount_price = 0;
		            			$('.show_service_charge').show();
		            			service_charge = parseInt($('#hide_service .service_charge').html());
		            			subtotal_main = parseFloat($('#hide_service .subtotal_send').html());
		            			tax_main = parseFloat($('#hide_service .tax_send').html());
		            			$("#payment_action").html(data);
            				break;	
            		}
            },
            error: function (err) {
				// alert(err)
            }
        });
	
	};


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
		// console.log(string);
		if( string.length < 2 )
			string = main_id;
		// console.log(string);//return
		// alert('itemList:'+ string +'--discount_price:'+discount_price+'--discount_type:'+discount_type+'--methodType:' +methodType)
		//return
		$.ajax({
			type: "POST",
			url: '{site_url}loading',
			data: {'type':'update_pay_a_part', 'itemList':string, 'discount_price':discount_price,'discount_type':discount_type, 'methodType': methodType},
			success: function (data) {
				
					resetDiscount();
					if( (data.length) > 0 && data=='close' ){
						$("#payment_page").hide();
						$("#order_page").hide();
						$("#table_page").show();
					}else{					
						// for a part							
						 doingTable(current_element);
						return;
						
					}
					
					
					
			},
			error: function (err) {
					// alert(err)
			
			}
		});
		
		if(length>0){
			// pay a part			
			//$(string.replace(".","") ).remove();
			$(string.replace(".","") ).remove();
			$('#'+key+'subtotal').text("$0.00");	
		}else{
			// pay all
			
		}
	};
	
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

	window.refeshTip = function() {
		$('.tipManagement').click();
		alert("Tip updated")
	}
	
	// for dialog button
	window.closeModel = function(){
		submit_type = '';
		$("#closeButton").click();
		if(!double_click)
			defaultColor()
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
			
			case 'merge_table':
					$table_number = $('input[name=table_number]:checked').val();
					printMergeOrder(time_key, $table_number);
				break;
				
			case 'moving_items':					
					let switchTable = $('input[name=table_item_number]:checked').val();					
					$.ajax({
						url: '{site_url}loading',
							type: "post",
							data: {'type': 'moving_items', 'dataList':keyList, 'switchTable': switchTable},
							success: function (data) {
								//  alert(data);return
								$("#closeButton").click();
								$("#payment_page").hide();
								$("#order_page").hide();
								$("#table_page").show();								
							},
						error: function (err) {
								console.log("error moving")
						}
					});
				break;	
			
			case 'change_table_number':
					$table_number = $('input[name=table_number]:checked').val();	
					
					$.ajax({
						type: "POST",
						url: '{site_url}loading',
						data: {'type':'change_table_number','table_number':$table_number, 'key': time_key },
						success: function (data) {
								closeModel();
								if (data=='togo'){
									window.location.assign("{site_url}cashier");
								}
								else	
									if (data=='success'){										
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
							displayModal("Error", data);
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
	});



	// END Payment SECTION

	window.openTicket = function(ide) {
		var response = confirm("Would you like to Reopen this Order?");
		if (response == true) {
			$.ajax({
				type: "POST",
				url: '{site_url}/loading',
				data: { 'type': 'open_order_again', 'time_id': ide },
				success: function(data) {
					if (data) {
						alert("Open Successfully");
						refeshTip();
					}
				}
			});
		}
	}

	window.printOrder2 = function(timeOrder) {
		open('POST', "{site_url}loading/print_order_kitchen2", { "timeOrder": timeOrder }, '_blank');
	};

	window.printForKitchen = function(timeOrder) {
		open('POST', "{site_url}loading/print_order_kitchen", { "timeOrder": timeOrder }, '_blank');
	};

	window.avoidTicket = function(element, ide) {
		var reason = prompt("Reason for voiding this ticket? (Minimum 6 characters)");
		if (reason != null && reason.trim().length > 5) {
			$.ajax({
				type: "POST",
				url: '{site_url}/loading',
				data: { 'type': 'delete_order', 'time_id': ide, 'reason': reason.trim() },
				success: function(data) {
					if (data) {
						alert("Order voided successfully");
						refeshTip();
					}
				}
			});
		} else if (reason != null) {
			alert("Minimum length of reason is 6 characters");
		}
	}

	window.update_tip = function(element, time_id, index = null) {
		var tip_amount = $(element).val();
		$.ajax({
			type: "POST",
			url: '{site_url}loading',
			data: { 'type': 'save_tip', 'time_id': time_id, 'tip_amount': tip_amount, 'index': index },
			success: function(data) {
				if (data == "success") {
					$(element).css('background-color', '#d4edda');
					setTimeout(function(){ $(element).css('background-color', ''); }, 1000);
				} else if (data.startsWith("success_adjust|")) {
					$(element).css('background-color', '#d4edda');
					setTimeout(function(){ $(element).css('background-color', ''); }, 1000);
					var refNum = data.split("|")[1];
					// Terminal Adjust request
					if (typeof terminalJSON === "function") {
						terminalJSON("adjust", refNum, 0, tip_amount);
					} else {
						alert("Terminal integration not available on this page.");
					}
				} else {
					alert("Failed to save tip.");
				}
			}
		});
	}

	window.formatTip = function(el, e) {
		// Only allow numbers, backspace, tab, enter, and arrow keys
		const allowedKeys = [8, 9, 13, 37, 38, 39, 40, 46];
		const isNumber = (e.keyCode >= 48 && e.keyCode <= 57) || (e.keyCode >= 96 && e.keyCode <= 105);
		
		if (!isNumber && !allowedKeys.includes(e.keyCode)) {
			e.preventDefault();
			return;
		}

		if (isNumber) {
			e.preventDefault();
			let char = e.key;
			let val = el.value.replace(/[^0-9]/g, "");
			// Handle leading zeros by parsing to int then back to string
			val = (parseInt(val + char, 10)).toString();
			el.value = (parseFloat(val) / 100).toFixed(2);
		} else if (e.keyCode === 8) {
			e.preventDefault();
			let val = el.value.replace(/[^0-9]/g, "");
			val = val.slice(0, -1);
			if (val === "" || isNaN(parseInt(val))) val = "0";
			el.value = (parseFloat(val) / 100).toFixed(2);
		}
	}

	window.refresh_tip_management = function() {
		// Try to use the stored data from the last successful login
		if (typeof temp_note !== "undefined" && temp_note["user"]) {
			tip_step2(temp_note["user"], temp_note["type"]);
		} else {
			// Fallback: Re-prompt if we don't have the user token
			tip_step1();
		}
	}

	window.add_manual_tip = function(time_id) {
		$.ajax({
			type: "POST",
			url: '{site_url}loading',
			data: { 'type': 'add_manual_tip', 'time_id': time_id },
			success: function(data) {
				if (data == "success") {
					// Refresh the list to show the new record without password prompt
					refresh_tip_management();
				}
			}
		});
	}

	window.terminalJSON = function(type, invoice = "", amount = 0, tip = 0) {
		var form = document.createElement("form");
		form.action = "{site_url}loading/terminal_json";
		form.method = "POST";
		form.target = "_blank";
		
		var data = { "type": type, "invoice": invoice, 'amount': amount, 'tip': tip };
		for (var key in data) {
			var input = document.createElement("textarea");
			input.name = key;
			input.value = data[key];
			form.appendChild(input);
		}
		form.style.display = 'none';
		document.body.appendChild(form);
		form.submit();
	};

})

</script>


 
<script>
	if( $( window ).width() < 500){
		location.href = site_url + "homepage/index/mobi";
	}

	$("#back_action").hide();
	$('#frameClass').width( $( document ).width()+"px").height( $( window ).height()+300 + "px");

	// close day
	window.close_date = function(){
		$.ajax({
              url: '{site_url}configs/done_day',
              type: "post",
              data: {'action':"from_report"},
              success: function (data) {
                	// alert(data)
					console.log("data closed")					
              },
              error: function (err) {
          			// alert(err)
					  console.log(err)
              }
        });
	}
	close_date();
</script>