var $table_list_number = [];
var all_table_element = "#drap_list div";
var delete_left_list = [];
var dataList = null;

var COLOR1 = "black";
var BORDER_COLOR1 = "gray";
var BG_COLOR1 = "white";

var COLOR2 = "blue";
var BORDER_COLOR2 = "red";
var BG_COLOR2 = "#b2c7c8";

var PAYMENT_KEY = "PAYMENT_KEY";
setKey(PAYMENT_KEY, false);

var dragging = false;

function setKey( key_name, key_value ){
	localStorage.setItem( key_name , key_value);
}

function getKey( key_name ){
	return localStorage.getItem( key_name );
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

$( function() {
	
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
	var default_table = '<div class="ui-widget-content draggable square" onclick="table_click(this)" ondblclick = "edit(this)" align="middle" ref="1" style="width:85px;height:85px;border-radius:20px;"><table><tr><td class="tableTitle" width="85%">0</td><td valign="top" style="padding-top:10px;padding-right:3px;">2</td></tr></table><span class="cost"></span><br><h5 style="margin-top:15px;" class="timing_count" ref="0">Stayed 13 mins</h5></div>';
	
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


var editing = getKey("edit");

window.table_click = function( element ){

	if( getKey(PAYMENT_KEY) == "true" ) {
		// make payment
		table_num = getTable(element);
		let table_time = dataList.filter( item => {
			return item.table_number == table_num;
		})
		if( table_time[0] ){
			// alert("make payment: " + table_time[0].table_time)
			openPayment( table_time[0].table_time )
		}else{
			alert("This one does not have data yet.")
		}
		
		$("#payment").html("Payment").css({"background-color":"#5cb85c", "color":"white"})
		setKey(PAYMENT_KEY, false)
	}
	else {
		if( ( $("#font_action").is(":visible" ) ) ){
			table_num = getTable(element);
			$("#table_number").html(table_num);
			
			setKey("table_index", table_num);

			document.getElementById("frameClass").contentWindow.call_from_parent_orderLoading();

			switchPage("order");
		}else{
			$("#saveButton").show();
		}	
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
}

window.myTable = function(){
	
	$.ajax({
		  url: site_url + 'mytable',
		  type: 'post',
		  data: {},
		  success: function(data){
				$('#table_page').hide();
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
}

window.switchAction = function(){
	$("#font_action, #back_action").toggle();
}


window.setShape = function(element, $shape){

	if( $shape == 1 ){
		setStyle(element,"85px", "75px", "20px","12px", "0px");			
	}

	if( $shape == 2 ){	
		setStyle(element,"130px", "130px", "85px","15px", "10px");
	}

	if( $shape == 3 ){	
		setStyle(element,"130px", "75px", "20px","20px", "0px");
	}

	if( $shape == 4 ){	
		setStyle(element,"85px", "130px", "20px","10px", "20px");
	}
	
	if( $shape == 5 ){	
		setStyle(element,"110px", "100px", "20px","12px", "0px");
	}

	if( $shape == 6 ){	
		setStyle(element,"160px", "160px", "85px","15px", "10px");
	}

	if( $shape == 7 ){	
		setStyle(element,"170px", "75px", "20px","60px", "0px");
	}

	if( $shape == 8 ){	
		setStyle(element,"85px", "170px", "20px","13px", "45px");
	}

	setStyle(element,"115px", "115px", "20px","12px", "0px");	

	if( $shape > 0 && $shape < 9 ){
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


	var $shape = prompt("What is kind of table \n 1: square (2 chairs) - 2: round (4 chairs) - 3: Vertical (4 chairs) \n 4: Horizontal (4 chairs) - 5: square (6 chairs) - 6: round (6 chairs) \n 7: Vertical (6 chairs) - 8: Horizontal (6 chairs)  ");
	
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

const changeToMakePayment = () =>{
	if( getKey(PAYMENT_KEY)== "true" ){
		setKey(PAYMENT_KEY, false);
		$("#payment").html("Payment").css({"background-color":"#5cb85c", "color":"white"})
	}else{
		$("#payment").html("On Payment").css({"background-color":"yellow", "color":"red"});
		setKey(PAYMENT_KEY, true);
	}
	
}

const countTiming = (timingCount) => {
		
	var current_date = new Date();
	var $currentH = current_date.getHours();
	var $currentM = current_date.getMinutes();
	var $currentS = current_date.getSeconds();
	
	var $string = '';
	
	h = $currentH;
	m = $currentM;
	s = $currentS;
	
	parts = timingCount.split(":");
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
	
	return $string;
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
					$(this).find("h5.timing_count").html("Stayed " + time_return + " mins").show()
					
				}else{
					$(this).css({"color":COLOR1, "border-color": BORDER_COLOR1, "background-color": BG_COLOR1});
					$(this).find("span.cost").hide()
				}

				
			})
						
		  }
	});
}

$( function() {
	// START Payment SECTION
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
	window.printOrder = function(key, element){
		$(element).addClass('textDecoration');
		$deliver_percent_more = $('#percent_for_delivery').val();
		//console.log(discount_price+","+discount_type)
		
		showCloseTable();
		
		if( (discount_price > 0 && discount_print_type == "all" && keyList.length > 0) || (discount_price > 0 &&  discount_type=='dollar' && discount_print_type != "part" ) ){
			open('POST', "{site_url}loading/printorder_with_discount", {"printKey":key, "cashier_name":"{cashier_name}", 'keyList':keyList, 'discount_percent': discount_price, 'discount_type': discount_type}, '_blank');
		}else{
			open('POST', "{site_url}loading/printorder", {"printKey":key, "cashier_name":"{cashier_name}", 'keyList':keyList, 'discount_percent': discount_price, 'discount_type': discount_type, 'deliver_percent_more': $deliver_percent_more}, '_blank');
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
					delete_action()					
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
		main_element = element;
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
					console.log(dataList)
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
			clearSelection()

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
	combo_character += "</div><div style='margin-top:13px;margin-left:60px;'><button class='btn btn-info btn-lg' style='width:300px;font-size:22px'>Space</button> <button class='btn btn-danger btn-lg' style='font-size:22px'>Back Space</button> </div>";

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
		
		// alert(submit_type+" "+ subtotal_global)
	});



	// END Payment SECTION
})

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
				console.log(data)
				
		  },
		  error: function (err) {
				  // alert(err)
				  console.log(err)
		  }
	});
}
close_date();