var cart_key = [];
var cart_value = [];

var cartLength = 0;
var currentElement = "";
var table_name = "";
var status_of_add_table_button = true;
var addon_key = 0;

var note_delimiter = "__note__";

var submit_type = '';

var package_input = '';

var quantity_number = 0;

var holdList = [];
var holdList_value = [];

var documentSize = $( document ).width();

ipad_size = 799;

var iterator_add = 0;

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
	combo_character += "<button class='btn btn-primary btn-lg' style='margin-right:6px;padding:14px 18px;font-size:22px;'>"+keyboard_virtual[i]+"</button>";
}

combo_character += "</div><div style='margin-top:13px;margin-left:60px;'><button class='btn btn-info btn-lg' style='width:300px;font-size:22px'>Space</button> <button class='btn btn-danger btn-lg' style='font-size:22px'>Back Space</button> </div>";

// virtual keyboard for togo and delivery
$('#virtual_keyboard_togo').html(combo_character);

if($delivery_option){
	$('#virtual_keyboard_delivery').html(combo_character);
	$('#virtual_keyboard_delivery button').click(function(){
		var character = $(this).html();
		
		var parent = $(this).parent().parent();
		
		if( parent.attr('id') == 'virtual_keyboard_delivery' ){
			// delivery
			var element = $('#delivery_add_text');
		}else{
			// togo
			var element = $('#togo_addName_text');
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
		//togoTagSet( '#togo_addName_text','#togoNameList');	
	});
}

$("#review_order").click(function(){
	gotoCart();
})

$(".back_to_main").click(function(){
	backtoMain();
})

$('#virtual_keyboard_togo button').click(function(){
	var character = $(this).html();
	
	var parent = $(this).parent().parent();
	
	if( parent.attr('id') == 'virtual_keyboard_delivery' ){
		// delivery
		var element = $('#delivery_add_text');
	}else{
		// togo
		var element = $('#togo_addName_text');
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
	//togoTagSet( '#togo_addName_text','#togoNameList');	
});

$('.virtual_keyboard').click(function(){
	$(this).hide().next().show();
});

$('#holdOrder').click(function(){
	$('.cart_input').show();
	$('#cartID .cart_input').each(function(){
		for(i=0; i < holdList.length; i++){
			if( holdList[i] == $(this).val() ){
				$(this).prop('checked', true);
				break;
			}	
		}
	})
})

window.check_hold_order = function(element){
	var value = $(element).val();
	
	if( $(element). prop("checked") == true){
		holdList.push(value);
	}else{
		delete_hold_order(value);
	}
}

window.delete_hold_order = function(item){
	for(i=0; i < holdList.length; i++){
		if( holdList[i] == item || holdList[i] == '"'+item+'"'){
			holdList.splice(i,1);
			break;
		}	
	}
}

// end virtual keyboard


$("#plusItem").click(function(){
	// displayModal("Customer an item", $("#add_item_form").html());
	$("#myModalCustom").modal();
})

window.minusItem = function(){
	let leng = cart_key.length;		
	itemTool("delete", cart_key[leng-1], 0, leng-1);
	showCart();
	$("#notification").html("");
}

window.call_from_parent_orderLoading = function(){
	table_num = localStorage.getItem( "table_index" );	
	clearData();

	if(table_num)
		$("#notification").css({"bottom":"340px"})

	if( table_num != "other" ){
		$.ajax({
			type: "POST",
			url: site_url + "loading",
			data: {'type':'getDataFromSearchingKey', 'searchingKey': 'table:' + table_num },
			success: function (data) {
				data = JSON.parse(data)
				if(data.length > 0){
					let str = "";
					
					for(i = 0; i < data.length; i++){
						str += 	"<li class='list-group-item ' style='padding:18px;color:red,font-size:1.2em;background-color:#faebd7'><span class='badge' style='font-size:1em;'>"+data[i][2][0]+" x $"+data[i][1][0]+"</span><span style='font-size:1.3em;font-weight:bold;color:gray'>"+data[i][0][0]+"</span></li>";
					}
					$("#checkOutPage").css({"height":"850px"})
					$("#cart_temp ul").html(str);
					$("#cart_temp").show();
					$("#review_order").click();					
				}

			},
			error: function (err) {

				//alert('No Internet');
				displayModal("Internet issue", "There is no internet at this time... Offline status is turned on");
				
			}
		});
	}
}

// for add more custom item
$('#addCustom').click(function(){
	check = false;
	
	itemName = $('#inputName').val();
	
	amount = $('#inputAmount').val();
	amount = parseFloat(amount);
	
	if(amount>0){
		if( itemName.length < 2 ){
			itemName = "Custom";
		}
		
		check = true;
	}else{
		
		alert("Amount is invalid");
		$('#inputAmount').val('');
		return;
	}	
	
	if( check ){
		var code = 9 + Math.floor(Math.random() * 9999);
		currentElement = "Xtra"+code+": "+itemName+": "+amount+": #42f4f1___custom";
		addInCart(currentElement);
	}

	$('#inputName, #inputAmount').val('');
	$("#closeButtonCustom").click()
});

// stop show menu with desktop

if( $( window ).width() < 1030 )
	$('#showPrintReceipt_span').hide();

if( $( window ).width() < 1030 || $ipad_menu_dropdown != 1){
	$('.dropdown-content').remove();	
}else{
	//$('#id_list_number').hide();
}

//  prevent enter key
$('textarea').bind('keypress', function(e) {
  if ((e.keyCode || e.which) == 13) {
   
	return false;
  }
});

// auto complete

$( "#search_input" ).autocomplete({
  source: availableTags
});


window.insertName = function(element){
	$('#togo_addName_text').val($(element).html());
}

$('#togo_addName_text').keyup(function(){
	//togoTagSet( '#togo_addName_text','#togoNameList');
});

var multi_select = false;

window.multiSelect = function(){
	multi_select = !multi_select;
}

// get sub category
$("#category a").click(function(){
	multi_select = false;
	attribute = $(this).attr("ref");
	
	// get list of quantity number and add to sub list
	$("#item_list_number .number_text").eq(0).addClass("number_text_bg");
	quantity_number = 1;
	
	$content = "<div align='center'>" + $("#item_list_number").html() +"</div><br clear='both'>" + $("#"+attribute).html();
	
	// open dialog
	displayModal("<b>Select Multi Item  <input type='checkbox' onclick='multiSelect()' style='width:20px;height:20px; ' /> </b>", $content+"<br clear='both'>");
});

// loading alert
// temporary stop working

if($waiter_alert){
	window.loadlink = function(){
		$.ajax({
			type: "POST",
			url: site_url + 'loading',
			data: {'type':'loading_for_alert_waiter'},
			success: function (data) {
					if( data.length > 5 ){
												
						displayModal("Pick up your Food", data);
						
						$('#chatAudio')[0].play();
						$("#trig").hide();
					}
					
			},
			error: function (err) {
				// alert(err)
			
			}
		});
	};
}	


// loading alert waiter when food is ready or size of tablet
setInterval(function(){
	
	if($waiter_alert){
		loadlink(); // this will run after every ? seconds
	}
		
}, 8000);

// sound to alert waiter
$('<audio id="chatAudio"><source src="'+assets+'extend/notify.ogg" type="audio/ogg"><source src="'+assets+'extend/notify.mp3" type="audio/mpeg"><source src="'+assets+'extend/notify.wav" type="audio/wav"></audio>').appendTo('body');

$(".cleanOrder").on("click", function(){
	clearData();
});	


// print without internet	

$(".showMorePrint").on("click", function(){
	var content = "";
	var food_name = "";
	var food_cost = "";
	var food_val = 0;
	
	var table ="<table>";
	
	var subTotal = 0;
	for(var i=0; i<cartLength; i++){
		food_info = cart_key[i].split(":");
		food_name = food_info[1];
		food_cost = food_info[2].trim();
		
		food_val = cart_value[i];
		
		table += "<tr><td style='width:15%'>"+food_val+"</td><td style='width:65%'>"+food_name+"</td><td style='width:20%;text-align:right'>$"+ ((food_cost * food_val).toFixed(2))+"</td></tr>";
		
		subTotal += food_cost * food_val;
		
		content += cart_key[i]+"--"+cart_value[i]+"</n>";
	}
	table += "<tr><td colspan=3><hr></td></tr>";
	table += "<tr><td colspan='2'>Sub Total</td><td style='width:20%;text-align:right'>$"+subTotal.toFixed(2)+"</td></tr>";
	
	table += "<tr><td colspan='2'>Tax</td><td style='width:20%;text-align:right'>$"+(subTotal*$tax).toFixed(2)+"</td></tr>";
	
	var total = subTotal*(1+$tax);
	
	table += "<tr><td colspan='2'>Total</td><td style='width:20%;text-align:right'>$"+(total).toFixed(2)+"</td></tr>";
	
	table += "<tr><td colspan=3><hr></td></tr>";
	
	table +='<tr><td colspan="3" style="font-size:1.2em;" align="center"> <div style="padding:4px 0px 5px 0px">THIS TOTAL DOES NOT INCLUDE <b>TIP</b><div style="padding-top:5px">THANK YOU !!!</div></div></td></tr> ';

	table +='<tr><td>Tip</td><td style="padding-left:45px;">Amount</td><td>Total</td></tr> ';

	table +="<tr><td>18%</td><td style='padding-left:45px;'>$"+(total*0.18).toFixed(2)+"</td><td>$"+(total*1.18).toFixed(2)+"</td></tr>";
	
	table +="<tr><td>20%</td><td style='padding-left:45px;'>$"+(total*0.2).toFixed(2)+"</td><td>$"+(total*1.2).toFixed(2)+"</td></tr>";
	
	table +="<tr><td>25%</td><td style='padding-left:45px;'>$"+(total*0.25).toFixed(2)+"</td><td>$"+(total*1.25).toFixed(2)+"</td></tr>";

	
	table += "</table>";
	$("#printBody").html(table);
	
	//alert(content)
	 $("#printBill").print();
});

//show
$("#showMoreAdd").click(function(){
	$(".add_more_feature").fadeToggle(1000);
		
	//hide
	hide_selection();
});

window.on_off_submit = function(){
	if(cart_key.length < 0){
		$('.getTable').hide();
		//alert(cart_key.length)
	}else
		$('.getTable').show();
}

//$("#trig").on("click",function(){
//	  // $('#chatAudio')[0].play();
//	  $(this).hide();
//});

if(documentSize < ipad_size){
	$('.ipadClass').hide();
}
// for searching food name by pressing key
$('#search_input')
	.click(function(){
		$(this).val('');
	})
	.keypress(function (e) {
		var key = e.which;
		if(key == 13) { // the enter key code
			$('#search_button').click();
			return false;  
		}	// end if
	}); 

$('#search_button').click(function(){
	// start '--' for note
	// #food name : add # of food name
	// food name or food code

	order_number = $("#search_input").val();

	if(order_number.length < 1) return;

	// check extra note first ( start with -- )
	if( order_number.indexOf("--") == 0 ){
		let note = order_number.slice("2");
		note_extra_list[0] = note;
		
		$("#submit_extra_note").click();
		$("#search_input").val('');
		return;
	}

	// get list table to add

	let count = 1;
	if( parseInt(order_number) > 0 ){
		count = parseInt(order_number);
		order_number = order_number.slice(count.toString().length);
	}

	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'searchItem','order_number':order_number},
		  success: function(data){    
					
				if(data.length > 5){
					parts = data.split(":");
					order_number = $.trim(parts[1]);
					
					attr = data;
					currentElement = attr;

					addItem(currentElement, count);
					
					showCart();
					
					$("#search_input").val(order_number);
					
					call_notice_bar(order_number);
				}else{
					displayModal("Notice", "<div style='font-size:1.8em;'>"+order_number+ " can not find </div>");
				}
		  },
			error: function (err) {
				displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
			}
	});
});

window.hide_selection = function(){
	$('.selectionList').hide();
}

$('#openHolder').click(function(){
	// get list table to add
	hide_selection();
	
	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'getTableList', 'kind':'holder'},
		  success: function(data){      		
				var tableList = "<b style='font-size:1.3em;'>Holder Tables:</b> &nbsp;<select class='form-control' onchange='openHolderTable(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>"+data+"</select>";
				$('#holderList').html(tableList).show();
		  }
	});
})

// for add on item
$('#showAddon').click(function(){
	// get list table to add
	hide_selection();
	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'getTableList'},
		  success: function(data){      		
				var tableList = "<select class='form-control' onchange='addon(this.value)' style='font-size:1.3em;width:150px'><option value=0>- Add to -</option>"+data+"</select>";
				$('#addonList').html(tableList).show();
		  }
	});

});

window.openHolderTable = function(tableNumber){
	addon_key = tableNumber;
	
	//get holder item
	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'getHolderItem', 'tableNumber':tableNumber, 'note_delimiter':note_delimiter},
		  success: function(data){  
				cart_key = [];
				cart_value = [];
				var itemList = JSON.parse(data);
				
				for( i = 0; i < itemList.length; i++){
					// cart_key.push( itemList[i].code );
					// cart_value.push( parseInt(itemList[i].quantity) );		
					addItem(itemList[i].code, parseInt(itemList[i].quantity));
				}
				callCart();	
		  }	
	});
}

window.callCart = function(){
	showCart();
}

window.addon = function(value){
	addon_key = value;
};

// for printing receipt
$('#showPrintReceipt').click(function(){
	// get list table to add
	hide_selection();
	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'getTableList'},
		  success: function(data){
				var temp = '';
				if($kitchen_show)
					temp = "&nbsp;&nbsp;&nbsp;&nbsp;<input type='radio' name='printing_type' value='kitchen' id='printing_kitchen'/><label for='printing_kitchen'>Kitchen</label>";
				
				var tableList = "<b style='font-size:1.3em;'>Print:</b> &nbsp;&nbsp;<input type='radio' name='printing_type' value='receipt' id='printing_receipt' checked/><label for='printing_receipt'>Receipt</label>"+temp+"&nbsp;&nbsp;&nbsp;&nbsp;<select class='form-control' onchange='printReceipt(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>"+data+"</select>";
				$('#printList').html(tableList).show();
		  }
	});

});

window.printReceipt = function(value){
	
	var checkbox_name = $('input[name=printing_type]:checked').val();
	
	var $user_nickname = $('#user_nickname').val();
	
	if( checkbox_name == 'kitchen' )
		printForKitchen(value);
	else{
		printOrder(value, $user_nickname);
	}
	$('#showMoreAdd').click();
	
};

// add table number

$('#addTable').click(function(){
	table_name = $(this).prev().val();
	if(table_name.length < 1){
		$(".modal-title").html("<h3>Notice</h3>");
		$(".modal-body1").html( "<span style='color:red;'>Please Input table name</span>" );
		
		$("#myModal").modal();
		
		displayModal("Select item", $content+"<br clear='both'>");
	}else{
		// check exist of this table
		
		addTableButton();
		$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'checkExistTable', 'table_name':table_name },
		  success: function(data){      		
				if(!data){

					displayModal("<h3>Notice</h3>", "<span style='color:red;'>This table is not available. Please input another</span>");
					
					$(this).prev().focus();
					
					status_of_add_table_button = false;
					addTableButton();
					
					return;
				}
		  }
		 });// end ajax
					
	}
});

// check amount input
window.inputAmount = function(element, event){
//$('#inputAmount').keyup(function(event){
	
	value = $(element).val();
	//alert('-'+value+'-')
	if( !$.isNumeric(value) ){
		$(element).val('');
	}else{
		if(event.code.toLowerCase()=="backspace"){
			value = value.slice(0,-1);
		}else{
			if( value.indexOf('.') > -1 ){
				value.replace('.','');
				value = parseFloat(value);
				value = value*10;
				value = value.toFixed(2);
			}else{
				value = value/100;
			}
		}
		
		$(element).val(value);
	}
};

// add more money
window.moreVal = function(ele){
	val = $('#'+ele).val();
	
	if( val.length < 1 ){
		$('#'+ele).val(1);
		return;
	}
	
	val = parseFloat(val);
	
	if(val <= 0)
		return;

	val = "$"+ val.toFixed(2);
	// inList = true;
	addNote('#item_note', val);
}

// show dialog
window.clearData = function (){
	cart_key 	= [];
	cart_value 	= [];
	cartLength = 0;
	currentElement = "";
	showCart();
	table_name = "";
	addon_key = 0;
	
	// open table
	$('#addTable').html('Add');
	status_of_add_table_button = true;
	
	var submit_type = '';
	package_input = '';
	
	$('input[name=print_to_kitchen]').eq(0).prop( "checked", true );

	$(".back_to_main").click();
	$("#cart_temp ul").html("");
};

window.addItemToCart = function(element){
	
	let currentElement = $(element).attr("ref");
	
	if(qualitySet > 0){
		quantity_number = qualitySet;
		qualitySet = 0;
	}	

	quantity_number = quantity_number > 0 ? quantity_number: 1;	
	
	// show notification
	let parts = currentElement.split(": ");
	let item_name = parts[1];
	call_notice_bar(item_name);

	// setTimeout(function(){ 
	// 	$("#notification").html("");
	// }, 15000)

	addItem(currentElement,quantity_number);
	quantity_number = 0;
	
	if(!multi_select)
		$("#closeButton").click();

	showCart();
}

window.call_notice_bar = function(item_name){
	
	$("#notification").html(`<div>${item_name} <br> <a class="btn btn-primary" style='color:white;font-weight:bold;font-size:.8em;' onclick='minusItem()'>Delete</a>&nbsp;&nbsp;<a class="btn btn-primary" style='color:white;font-weight:bold;font-size:.8em;' onclick='gotoCart()'>Cart</a>&nbsp;&nbsp;<a class="btn btn-primary" style='color:white;font-weight:bold;font-size:.8em;' onclick='note_for_last_item()'>Add Note</a>&nbsp;&nbsp; <a onclick='plusQuantity()' class="btn btn-primary">+</a> </div>`)
	
}

window.gotoCart = function(){ 
	$("#category, #menu_board").hide();
	$("#cart_bar, #checkOutPage").show();	

	$("#notification").html(`<a class="btn btn-primary" onclick="backtoMain()" style="width:80%;height:35px;color:white;font-size:1.1em;">Back</a><a href="#showMoreAdd"class="btn btn-primary" style="width:20%;height:35px;color:white;font-size:1.1em;">Top</a>`)
}

window.backtoMain = function(){
	$("#category, #menu_board").show();
	$("#cart_bar, #checkOutPage").hide();
	$("#notification").show().html("")
}



window.note_for_last_item = function(){

	// active note hiding
	noteAction()

	let minus = 0;
	let i = 0;
	let itemName = "";
	do{
		minus++;
		i = cartLength - minus;
		aKey = cart_key[i].split(": ");
		itemName = aKey[1];		
	}while( itemName.indexOf("Add")==0 )
	
	item = cart_key[i].split(note_delimiter);		
	note = '';	
	if(item[1]){
		note = item[1];		
	}
	aKey = cart_key[i].split(": ");
	showTool( item[0] , note , aKey[1],i)
}

window.addItem = function (item, quantity){
	for( i = 0; i<cartLength; i++){
		if (cart_key[i] == item) {
			cart_value[i] += quantity;
			break;
		}
	};
	
	if(i == cartLength){
		cartLength = cart_key.push(item);
		cart_value[i] = quantity;
	};
};

window.plusQuantity = function() {
	let minus = 0;
	let i = 0;
	let itemName = "";
	do{
		minus++;
		i = cartLength - minus;
		aKey = cart_key[i].split(": ");
		itemName = aKey[1];		
	}while( itemName.indexOf("Add")==0 )
	
	item = cart_key[i];	
	addItem(item, 1);
	showCart();
}

window.deleteItem = function (item){
	for(i=0; i<cartLength; i++){
		if( cart_key[i] == item ){
			if(cart_value[i] > 1){
				cart_value[i] -= 1;	
			}else{
				cart_value.splice(i,1);
				cart_key.splice(i,1);
				cartLength -=1;
				// checkOutButton();
			}
			break;
		}
	}
};

window.updateCart = function(item, quanlity, position){
	if (quanlity < 1) {
		// delete
		cart_value.splice(position, 1);
		cart_key.splice(position, 1);
		cartLength -= 1;            
	} else {            
		cart_value[position] = parseInt(quanlity)
	}

	showCart();
}

window.showCart = function(){
	str = "";	
	var $color = "#FFFACD";		

	let cart_num = 0;
	for( const num in cart_value ){		
		cart_num += parseInt(cart_value[num]);
	}

	cart_num = (cart_num>0)?'('+cart_num+')':'';

	$('.number-item').text(cart_num);
	
	var total = 0;

	for(i=0; i<cartLength; i++){
		item = cart_key[i].split(note_delimiter);
		
		note = '';
		
		noteColor = '';
		if(item[1]){
			note = item[1];
			noteColor = "";//"<b>***&nbsp;</b>";
		}
		aKey = cart_key[i].split(": ");
	
		$color = ( $color=="#E0FFFF" )?"#FFFACD":"#E0FFFF";
		
		total += parseFloat(aKey[2]) * parseInt(cart_value[i]);
		
		if( documentSize < ipad_size ){
			let note_temp = note.replaceAll(",", "<br>")
			str += 	"<li class='list-group-item ' style='padding:18px;color:red,font-size:1.2em;background-color:"+$color+"'><span class='badge' style='font-size:1em;'>"+cart_value[i]+" x $"+aKey[2]+"<div style='padding-top:5px;'><span class='glyphicon glyphicon-minus showhand' onclick='itemTool(\"minus\",\""+item[0]+"\","+cart_value[i]+","+i+")' >&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-trash showhand' onclick='itemTool(\"delete\",\""+item[0]+"\",0,"+i+")'>&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-plus showhand' onclick='itemTool(\"plus\",\""+item[0]+"\","+cart_value[i]+","+i+")'></span></div></span><span><input type='checkbox' class='itembox' onclick='itemBox("+i+")' />&nbsp;&nbsp;&nbsp;</span><a style='font-size:1.3em;display:inline' href='#' onclick='showTool(\""+item[0]+"\",\""+note+"\",\""+aKey[1]+"\","+i+")'>"+(i+1)+"."+noteColor+aKey[1]+"</a> &nbsp;<div class='cart_note'>"+note_temp+"</div><input type='checkbox' class='cart_input' onclick='check_hold_order(this)' value='\""+item[0]+"\"'/></li>";			
		}else{
			let note_temp = note.replaceAll(",", "<br>")
			str += 	"<li class='list-group-item ' style='padding:18px;color:red,font-size:1.2em;background-color:"+$color+"'><span class='badge' style='font-size:1em;'>"+cart_value[i]+" x $"+aKey[2]+"<div style='padding-top:5px;'><span class='glyphicon glyphicon-minus showhand' onclick='itemTool(\"minus\",\""+item[0]+"\","+cart_value[i]+","+i+")' >&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-trash showhand' onclick='itemTool(\"delete\",\""+item[0]+"\",0,"+i+")'>&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-plus showhand' onclick='itemTool(\"plus\",\""+item[0]+"\","+cart_value[i]+","+i+")'></span></div></span><span><input type='checkbox' class='itembox' onclick='itemBox("+i+")' />&nbsp;&nbsp;&nbsp;</span><a style='font-size:1.3em;display:inline' href='#' onclick='showTool(\""+item[0]+"\",\""+note+"\",\""+aKey[1]+"\","+i+")'>"+(i+1)+"."+noteColor+aKey[1]+"</a> &nbsp;<div class='cart_note'>"+note_temp+"</div><input type='checkbox' class='cart_input' onclick='check_hold_order(this)' value='\""+item[0]+"\"'/></li>";	
		}
		
		
	}

	str+="<div style='height:50px'>&nbsp;</div>"
	
	if(total > 2){
		total += total * $tax;
		total = total.toFixed(2);
		str = 	"<li class='list-group-item ' style='color:red,font-size:1.2em;background-color:white;font-weight:bolder'>Subtal + Tax :   <span style='color:red'>$"+total+"</span></li>" + str;	
	}
	
	$("#cartID").html(str);
	on_off_submit();
	
	// show hide notification
	if($("#checkOutPage").is(":visible") ){		
		if( cartLength > 5 )
			$("#notification").hide();
	}else{
		$("#notification").show();
	}

};

// delete item
window.delete_item = function(){
	item = currentElement + note_delimiter + note;
	$('.cancelItem').click();
	updateCart(item, 0);
};

var avoid_list = new Array('Add','No','Less','Steam','1','2','3','4','5');

var inList = false;

window.deleteLastNote = function(){
	note = $('#item_note').val();
	newList = note.split(",");
	newList.pop();
	$('#item_note').val(newList.join());
}

window.addNote = function( noteElement, contain_add ){
	
	note = $(noteElement).val();
	
	if(inList){
		inList = false;
	}else{
		note += ', ';
	}
	
	if( contain_add.indexOf('$') > -1  ){
		note += 'Add ' + contain_add +": ";
	}else{
		note += contain_add;
		
		if(avoid_list.indexOf(contain_add) == -1){
			inList = false;
		}	
	}	
	
	if( note[0] == ',' )
		note = note.slice(2);
	
	$(noteElement).val(note);
	
	if( contain_add.indexOf('$') > -1 || avoid_list.indexOf(contain_add) > -1)
		inList = true;
	
}

$("#add_stuff button").click(function(){
	contain = $(this).text();
	addNote('#item_note', contain);
})

window.addSpecific = function(){
	textAreaVal = $("#item_note").val();
	if(textAreaVal.length < 5)
		return;
	
	quality = $("#numberID").val();
	
	more_noteVal = $("#more_note").html();
	more_noteVal += "<br><span><button>"+textAreaVal+" for ("+quality+")"+"</button>&nbsp;<a href='javascript:delete_siblingNote(this)' class='btn btn-danger'>X</a></span>";
	
	$("#item_note").val('');
	$("#more_note").html( more_noteVal );
}

window.delete_siblingNote = function(ele){
	
	$(ele).css("color","red")
	
	
}

window.show_hide_button = function(element, button_class_list_hide, button_class_list_copy ){
	$content = $(element).next().show().html();
	$(element).next().hide();
	$(button_class_list_copy).html( $content );
}

window.writeContent = function(element){
	addNote('#item_note', $(element).text());
}

//hide stuff while typing 1
$('#item_note').focus(function(){
	noteAction(true);
})

//hide stuff while typing 2
const noteAction = (action = false) =>{
	if( action ){
		$("#add_stuff").hide();
	}else{
		$("#add_stuff").show();
	}
} 

// save item from cart order
$(".saveItem").click(function(){
	var item_object = getItemInfo_without()
	item_price = item_object.price

	var value = "";
	$("#more_note button").each(function(){
		
		if( $(this).text().length > 0 )
			value += $(this).text()+"---";
	});		
	
	var local_price = 0;
	
	quanlity = parseInt($('#add_quanlity').val());
	
	//$('#item_note').val().replace(/\r\n|\r|\n/g," ");
	
	note = $('#item_note').val();
	
	var priceDetail;
	var titleDetail;
	var code;
	var newElement;

	var price_local;
	
	// get item name
	var current_elementLocal = currentElement.split(":");
	elementName = current_elementLocal[1];
	price_local = current_elementLocal[2];
	
	if($("#checkedTime").prop( "checked" )){
		$("#checkedTime").prop("checked", false);
		
		item_price = $item_change_list[current_elementLocal[0]];
		// alert(item_price)
		if (typeof item_price != 'undefined'){
			price_local = item_price;
			current_elementLocal[2] = ' '+item_price;
			current_elementLocal = current_elementLocal.join(':');
			currentElement = current_elementLocal;
			if( !( note.indexOf("DINNER Meal") > -1 || note.indexOf("LUNCH Meal") > -1 ) ){
				if(note.length > 1)
					note += ", ";
				
				note += ($eating_time=='lunch')?"DINNER Meal":'LUNCH Meal';
			}
			
		}else{
			// create not from menu
			// alert('sorry')
		}
	}
	var note_parts = note.split(", ");
	
	// extra stuff on note
	for( var j=0; j< note_parts.length; j++){
		if(note_parts[j].length > 3){
			
			if( note_parts[j].indexOf(".00:") > -1 || note_parts[j].indexOf(".50:") > -1 ){
				// split each part
				
				var partDetail = note_parts[j].split(':');
				if(partDetail[1].length > 2){
					priceDetail = parseFloat((partDetail[0].split('$'))[1]);
					titleDetail = 'Add ' + partDetail[1].trim()+ ' for('+ item_object.name + ')';
					
					// add to cart
					code = 9 + Math.floor(Math.random() * 9999);
					newElement = "Xtra"+code+": "+titleDetail+": "+priceDetail+": #42f4f1___customNote";
					addItem(newElement, quanlity);
				}
			}
		}
		
	}
	
	note = note.replace(/:/g, "-");
	
	item = currentElement + note_delimiter + note;

	cart_value[ item_object.position ] = quanlity
	cart_key[ item_object.position ] = item_object.code +": "+ item_object.name +": "+item_price +": "+item_object.color + note_delimiter + note;
	showCart();
	
});

$("#decrement").click(function(){
	value = $("#add_quanlity").val();
	value = parseInt(value);
	if(value < 1)
		value = 1;
	$("#add_quanlity").val(value-1);
});

$("#increment").click(function(){
	value = $("#add_quanlity").val();
	value = parseInt(value);
	$("#add_quanlity").val(value+1);
});

$("#add_quanlity").change(function(){
	//alert(this.val())
});

window.itemTool = function(type, element, value, postion){
	switch(type){
		case 'plus':
				updateCart(element, value + 1, postion);
			break;
		case 'minus':
				updateCart(element, value - 1, postion);
			break;
		case 'delete':
				updateCart(element, 0, postion);
			break;		
	}
}

window.getItemInfo_without = function(){
	return getItemInfo_Step2(current_position)
}

window.getItemInfo = function(position){
	return getItemInfo_Step2(position)
}

window.getItemInfo_Step2 = function(position){
	var array_info = cart_key[position].split(note_delimiter);
	var key_info = array_info[0].split(": ")
	var info_object = { "position" : position, "code" : key_info[0], "name": key_info[1], "price": key_info[2], "color": key_info[3], "note": array_info[1], "key": array_info[0]};

	return info_object;
}

var current_position;

window.showTool = function(element, note, itemName, position) {

	// active note hiding
	noteAction()

	current_position = position;

	//$(element).next().show(500);
	$("#button_list_add span a:first").click();	
	currentElement = element;		
	current_quanlity = cart_value[position]
	
	$("#add_quanlity").val(current_quanlity);
	
	//$('#add_quanlity').html(add_quanlity);
	
	$('#item_note').val(note);
	$('.modal-title2').html("<b>"+itemName+"</b>");
	
	$("#add_more_money").val("");
	
	$("#myModal2").modal();
}

window.showNoteInCart = function(element){
	$(element).hide();
	$(element).next().show(500);
};

window.saveTakeNote = function(element, item){
	
	note_content = $(element).val();
	
	for(i=0; i<cartLength; i++){
		code_from_cart = cart_key[i].split(note_delimiter);
		code_from_item = item.split(note_delimiter);
		
		if( code_from_cart[0] == code_from_item[0] ){
			
			cart_key[i] = code_from_cart[0] + note_delimiter + note_content;
			//alert(note_content + split_note[0])
			break;
		}
	}	
}	

window.addInCart = function(item){
	addItem(item, 1);
	showCart();
};

window.deleteInCart = function(item){
	deleteItem(item);
	showCart();
}

$(".default").css("font-size","1.2em").addClass("text-primary");

// for active scroll for cart list in cashier page
if(self!==top){
	console.log("in self page called from cashier page");
	$("#checkOutPage").css({"overflow":"auto","height":"650px"});
}else{
	console.log("do nothing in waiter top");
}

// get table
$(".getTable").click(function(){
	if(cartLength < 1){
		displayModal("<span style='color:red'>Notice</span>", "<h3>Please add at least 1 item before submitting !!!</h3>");
		return;
	}
	
	$listString = '<h4><u>This order has <span style="color:blue">';
	if( cartLength == 1)
		$listString += cartLength + ' item ';
	else
		$listString += cartLength + ' items ';
	
	$listString += '</span> </u></h4>';	
	
	for(i=0; i < cartLength; i++){
		parts = cart_key[i].split(':');
		$listString += '<b><span style="color:red;font-size:1.4em;">('+cart_value[i]+')</span>&nbsp;'+parts[1]+'</b><br>';
	}
	
	$('#itemListShow').html($listString);
	
	if(self !=top){
		// from inside home page
		// console.log("inside")

		if( localStorage.getItem( "table_index" ) ){
			table_num = localStorage.getItem( "table_index" );

			if( table_num == "other" ){
				// for others case
			}else{
				// for table only and add on				
				// search time  key
				$.ajax({
					type: "POST",
					url: site_url + 'loading',
					data: {'type':'searchTimeKey', 'searchingKey': 'table:' + table_num },
					success: function (key) {
						
						if( key == 0 ){						
							// create table
							package_input = 'dine--'+table_num;
						}else{
							addon_key = key;						
						}
						finishOrder();
					},
					error: function (err) {

						//alert('No Internet');
						displayModal("Internet issue", "There is no internet at this time... Offline status is turned on");
						
					}
				});

				return;
			}			
		}
	}

	if(addon_key > 0){
		// $("#target_table_number").val(addon_key);
		
		//package_input = 'dine--'+addon_key;
		
		finishOrder();
	}else{
		var table_option='';
		$('.select2way').hide();
		$('#submitButton').hide();
		// get exist table
		$.ajax({
			type: "POST",
			url: site_url + 'loading',
			data: {'type':'loading_exist_table'},
			success: function (dataList) {
					// unecheck 3 radio
					$('input[name=dineOrTogo]').prop('checked', false);
					
					$countTotal = 1;
					for( i=0; i < $table_name_list.length; i++){
						var tempString = '*'+ $table_name_list[i] +'*';
						var checked = '';
						var next_line = '';
						var perform = '';
						
						if($table_name_list[i].length < 2)
							perform	= '0'+$table_name_list[i];
						else
							perform = $table_name_list[i];	
													
						if( dataList.indexOf(tempString) < 0 ){								
							checked = ( $countTotal == 1)?"checked":'';
							next_line = ( $countTotal%4 == 0 )?"<br/>":'';
							
							$countTotal++;
							
							table_option += '<input '+checked+' type="radio" name="table_number" id="number_'+$table_name_list[i]+'" value="'+$table_name_list[i]+'"/><label for="number_'+$table_name_list[i]+'">&nbsp;'+perform+'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>'+next_line;
						};
					}
					
					table_option += '<br><input type="radio" name="table_number" id="new_table" value="100">&nbsp;Create a Table &nbsp;<input type="text" id="new_table_input" onkeyup="addNewTable(this)"/>'
					$("#target_table_number").html(table_option);
					
											
					$("#myModalType").modal();
			},
			error: function (err) {
				// alert(err)
				alert('No Internet');
			
			}
		});
	}
});

window.addNewTable = function(element){
	$('#new_table').prop( "checked", true )
	$('#new_table').val($(element).val());
}
// manage show off 
$('#dineOrTogoControl input[name=dineOrTogo]').click(function(){
	
	// hide review
	$('#itemListShow').html('');
	
	package_input = '';
	
	var $type = $('input[name=dineOrTogo]:checked').val();
	
	$('div .select2way').hide();
				
	switch($type){
		case 'dine':
				$('div #for_dining').show();
			break;
		case 'togo':
				$('div #for_togo').show();
			break;
			
		case 'delivery':	
				$('div #for_delivery').show();
			break;
	}
	$('#submitButton').show();
});


$('#submitButton').click(function(){
	var $dineOrTogo = $('input[name=dineOrTogo]:checked').val();
	var valid_selected = "";
	
	switch($dineOrTogo){
		case 'dine':
				var table_number = $('input[name=table_number]:checked').val();
				
				if( table_number.length < 1)
						return;
				else
					$('#new_table_input').val('');
				
				package_input = 'dine--'+table_number;
				valid_selected = table_number;
			break;
			
		case 'togo':
				name = $('#togo_addName_text').val();
				
				if( name.length < 3 ){
					//$('.select2way input[name=target_customer_name]').next().html('<b style="color:red">Invalid Name or Phone Number</b>');
					//return;
					name = "togo";
				}//else
				
				$('.select2way input[name=target_customer_name]').next().html('');
				
				valid_selected = name;
				
				package_input = 'togo--'+name;
				
				$.post( site_url + "loading",{ 'type': "togo_name_list", 'newName': name},
						function(datas, status){
							togoTags = datas;
						});
				
			break;
			
		case 'delivery':					
				address = $('.select2way input[name=target_customer_address]').val();
				valid_selected = address;
				
				if( address.length < 10 ){
					$('.select2way input[name=target_customer_address]').next().html('<b style="color:red">Invalid Address</b>');
					return;
				}else{
					$('.select2way input[name=target_customer_address]').next().html('');
				}
				package_input = 'delivery--'+address;
			break;
	}
	$('.closeModalType').click();
	
	if(valid_selected.length < 1){
		displayModal("Notice", "<h4 style='color:blue;'>Please choose type to submit again. <br><br><br>Thank you !!! </h4>");	
		return;
	}
	
	finishOrder();
});

// finish order
window.finishOrder = function(){
	
	$hold_position_list = [];
	
	if( holdList.length > 0 ){
		
		for( i = 0; i < holdList.length; i++ ){
			for( j = 0; j < cart_key.length; j++){
				if( cart_key[j] == holdList[i] || '"'+cart_key[j]+'"' == holdList[i] ){
					$hold_position_list.push( j );
				}
			}
		}
	}
	// print_to_kitchen
	var $print_to_kitchen = $('input[name=print_to_kitchen]:checked').val();
	
	//$("#getTable").hide();
	//$("#loadingSpin").show();
	
	package_input = $.trim(package_input);
	if( package_input.length < 8){
		if(addon_key.length<3){
			displayModal("Notice", "<h4 style='color:blue;'>Server is busy. <br><br>Please do again.<br><br>Thank you !!! </h4>")
			return;
		}
	}
	
	var user_nickname = $('#user_nickname').val();
	//alert(cart_key)
	// return
	$.ajax({
	  url: site_url + 'loading',
	  type: 'post',
	  data: {'type':'save_cart', 'cart_key': cart_key, 'cart_value': cart_value, 'addon':addon_key, 'note_delimiter':note_delimiter, 'package_input':package_input, 'print_to_kit':$print_to_kitchen, 'user_nickname': user_nickname, 'hold_position_list' : $hold_position_list },
	  success: function(data){
			if( data == 0 ){
				displayModal("<span>Notice</span>", "<h4>Duplicate data was prevented. If you still want to submit this.<br><br>Please click on <a onclick='fix_duplicate()'>here</a> and submit again<br><br>Thank you</h4>");
			}else 
				if( data.indexOf("invalid") > -1){
					displayModal("<span>Notice</span>", "<h4>This table was reserved. Please set up to another table</h4>");
				}
				else 
					if( data.indexOf("no_create") > -1 ){
							displayModal("<span>Notice</span>", "<h4>Server is busy. Could you submit order again after 1 minute?</h4>");	
					}else{
						// create rqcode
						if( addon_key < 1 ){
							if($barcode_config){
								$.post( site_url + "barcode/postcode",{barcode: data},
								function(datas, status){
									console.log('create bar_code successful');
								});
							}
						}	
						
						$('#select2way .select2way input[type=text]').val('');
				
						clearData();
						
						$(".add_more_feature").fadeOut();
						
						//contact with cashier page if this is child page
						if(self==top){
							// is parent
							$('#addonList').html('');
							//displayModal("<h3 style='color:blue;font-weight:bld;'>Data saved</h3>", "<h3>You can make new order now !!!</h3>");
						}else{
							
							$("#addonList").hide();
							if( localStorage.getItem( "table_index" ) ){
								// for home page
								parent.switchPage()
								localStorage.setItem( "table_index", null );
							}else{
								// for cashier page
								parent.showCashierPage(data);
							}
						}
						
						// print ticket alert(data)
						
					}
			
			$("#loadingSpin").hide();
			$(".getTable").show();
			
			// hide virtual key board
			$('.virtual_keyboard').show().next().hide();
			
	  },
	  error: function (err) {
				displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
			}
	});
	
};

window.fix_duplicate = function(){
	var minuElement = "Minus: icon : 0: #42f4f1___customNote";
	addItem(minuElement, 1);
	$('#closeButton').click();
}

$('.showTablePage').hide();

$('#mytable').click(function(){
	$.ajax({
		  url: site_url + 'mytable',
		  type: 'post',
		  data: {},
		  success: function(data){
				$('.mainPage').hide();
				$('.showTablePage').show();
				$('#myTablePage').html(data);
				//printForKitchen(123)
		  },error: function (err) {
				displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
		  }
		 });
});

$('.orderPage').click(function(){
	$('.showTablePage').hide();
	$('.mainPage').show();
});

$('#countTurn').click(function(){
	$.ajax({
		type: "POST",
		url: site_url + 'loading',
		data: {'type':'loading_turn_list'},
		success: function (data) {

				if( data.length > 4){
					displayModal("Waiter Turn", data);
				}
		},
		error: function (err) {
			// alert(err)
		}
	});
});


window.displayModal = function( $title, $content){
	changeModalTitle($title);
	changeModalBody($content);
	$("#myModal").modal();
};

window.changeModalTitle = function($title){
	$(".modal-title").html( $title );
}

window.changeModalBody = function($content){
	$(".modal-body1").html( $content );
};



//setting time for eating from lunch to dinner
setInterval(function(){
	if( $eating_time != "dinner" ){
		var date_time = new Date();
		var h = date_time.getHours();
		var m = date_time.getMinutes();
		
		// auto refesh
		if( h == 15 && m > 31 ){
			// refesh page
			//window.location.assign( site_url + "waiter");
			location.reload();
		}else if( h == 15 && m > 0 && m < 30){
			$("#alert_refesh").show();
			//auto refresh
			if( cartLength  < 1 ){
				//window.location.assign( site_url + "waiter");
				location.reload();
			}	
		}
			
	}
	 checkAccount();
}, 6000);


window.checkAccount = function(){
	// reload page
	$.ajax({
		type: "POST",
		url: site_url + 'loading',
		data: {'type':'checkAccount'},
		success: function (data) {
		
			if(data == 'no'){
				location.reload();
			}else{
				if(data != 'yes'){
					location.reload();
				} 
			}	
		},
		error: function (err) {
			// alert(err)
		
		}
	});
}

// change color of quanlity
window.setQuantity = function(element, quantity){
	$(".number_text").removeClass("number_text_bg");
	$(element).addClass("number_text_bg");
	quantity_number = quantity;
};

var qualitySet = 0;
window.addQuality = function(element){
	qualitySet = parseInt($(element).text());
	$(element).parent().prev().find(">:first-child").click();
}

if(self!=top){
	$('#allTop div.cashier_link').html('<span style="font-weight: bolder;"><a href="'+site_url+'server"><img src="'+assets+'images/new_image.png" style="height:30px;"/>New Look</a> </span>');
}

on_off_submit();

window.open = function(verb, url, data, target) {
  var form = document.createElement("form");
  form.action = url;
  form.method = verb;
  form.target = target || "_self";
  form.name = "mywindow";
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

window.printOrder = function(key, cashier_name){
	open('POST', site_url + "loading/printorder", {"printKey":key, "cashier_name": cashier_name, 'keyList':'', 'discount_percent': 0, 'discount_type': ''}, '_blank');	
};

// print kitchen ticket
window.printForKitchen = function(key){
	open('POST', site_url + "loading/printkitchen_ticket", {"printKey":key}, '_blank');
};

window.printKitchenJSON = function(key){
	open('POST', site_url + "loading/printkitchen_json", {"printKey":key}, '_blank');
}

