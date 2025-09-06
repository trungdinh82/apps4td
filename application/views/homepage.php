<style>
  .draggable{cursor:hand;cursor:pointer; float: left; margin: 0 10px 10px 0;border-style: solid; border-width: medium;border-color: gray;}
  
  .tableTitle{font-size:2.8em;}
  .peopleNum{font-size:1em;}
  #saveButton{}
  #order_page{display:none}

</style>


<script>

site_url = "{site_url}";
assets = "{assets}";
var $table_list_full_info = {table_list};
var $table_list_number = [];
var all_table_element = "#drap_list div";
var delete_left_list = [];

var COLOR1 = "black";
var BORDER_COLOR1 = "gray";
var BG_COLOR1 = "white";

var COLOR2 = "blue";
var BORDER_COLOR2 = "red";
var BG_COLOR2 = "#b2c7c8";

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
	
	if( $( window ).width() < 500){
		location.href = "{site_url}homepage/index/mobi";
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
	var default_table = '<div class="ui-widget-content draggable square" onclick="table_click(this)" ondblclick = "edit(this)" align="middle" ref="1" style="width:85px;height:85px;border-radius:20px;"><table><tr><td class="tableTitle" width="85%">0</td><td valign="top" style="padding-top:10px;padding-right:3px;">2</td></tr></table></div>';
	
	setInterval(function(){ loadFunctions() }, 3000);
	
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
	if( ( $("#font_action").is(":visible" ) ) ){
		table_num = getTable(element);
		$("#table_number").html(table_num);
		
		setKey("table_index", table_num);

		document.getElementById("frameClass").contentWindow.call_from_parent_orderLoading();

		switchPage();
	}else{
		$("#saveButton").show();
	}	
}

window.otherOrder = function(){
	$("#table_number").html("Other")
	setKey("table_index", "other");
	document.getElementById("frameClass").contentWindow.call_from_parent_orderLoading();
	switchPage();
}
		
window.orderTable = function(element){
	getTable(element);
	switchPage();	
}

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

window.switchPage = function(){
	$("#order_page, #table_page").toggle();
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

	if( $shape > 0 && $shape < 5 ){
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

window.loadFunctions = function(){
	var table_list_exist = [];
	
	// load actived table
	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'loading_exist_table'},
		  success: function(data){ 
			   		
			var exist_tables = data.split("*");
			for(i = 0; i < exist_tables.length; i++ ){		
				if(exist_tables[i].length > 0){
					table_list_exist.push( parseInt(exist_tables[i]) );
				}
			}
			if( jQuery.inArray( 1, table_list_exist) > -1  ){
				// alert(4)
			}
			
			$(all_table_element).each(function(){
				if( jQuery.inArray( getTable(this), table_list_exist) > -1  ){
					$(this).css({"color":COLOR2, "border-color": BORDER_COLOR2, "background-color": BG_COLOR2});
				}else{
					$(this).css({"color":COLOR1, "border-color": BORDER_COLOR1, "background-color": BG_COLOR1});
				}
			})
						
		  }
	});
}
</script>

<div id="table_page">
	<div id="font_action" style="margin-top:10px;">
		<?php
			if($permit)
				echo '<button class="btn btn-lg btn-primary" onclick="switchAction()">Edit</button> &nbsp;&nbsp;';
		?>
		<button class="btn btn-lg btn-success" onclick="myTable()">My Table</button> &nbsp;&nbsp;
		<button class="btn btn-lg btn-danger" onclick="otherOrder()">Togo Order</button>&nbsp;&nbsp;
		
		<div style="margin-top:5px;">
			<button class="btn btn-lg btn-success" onclick="printOrder()">&nbsp;&nbsp;&nbsp;&nbsp;Print&nbsp;&nbsp;&nbsp;</button> &nbsp;&nbsp;
			<span id="printList"></span>
		</div>
		
		
	</div>
	
	<div id="back_action">
		<button id="close_back" class="btn btn-lg btn-success" onclick="switchAction()">Close</button> &nbsp;&nbsp;&nbsp;&nbsp;
		<button id="createTable" class="btn btn-lg btn-primary">Create</button>
		<button id="saveButton" class="btn btn-lg btn-danger">Save</button>
	</div>
	
	<div id="drap_list"></div>
</div>

<div id="order_page" style="position: fixed;z-index: 500;top:1px;left:1px;height:1000px;">
	<button class="btn btn-lg btn-primary" onclick="switchPage()"> Back </button> 
	&nbsp;&nbsp;
	<span style="font-size:2.3em;margin-top:50px;color:red">Table: <label id="table_number"></label></span>
	<iframe src="{site_url}/waitermain/extend" id="frameClass" scrolling="no" frameBorder="0"></iframe>
</div>

<div id="mytablePage" style="display:none">
	<div align="right" class="showTablePage" style="color:white;position: fixed;z-index: 999;top:150px;right:20px;width:13%;font-size:1.5em">
		
		<button type="button" class="btn  btn-lg btn-primary" onclick="returnOrderPage()" >Return</button>
		<a href="{site_url}login/logout" class="btn btn-lg btn-success" role="button">Log Out</a>
	</div>
	<div id="mytablePageInside"></div>
</div>
 
<script>
	
	$("#back_action").hide();
	$('#frameClass').width( $( document ).width()+"px").height( $( window ).height()+300 + "px");
</script>