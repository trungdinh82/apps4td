var $table_list_number = [];
var all_table_element = "#drap_list div";

var COLOR1 = "black";
var BORDER_COLOR1 = "gray";

var COLOR2 = "blue";
var BORDER_COLOR2 = "red";
	

	
	
window.doingPackage = function(element){
  active_table = element;
  switchPage(); // from waiter.js
}

window.orderTable = function(element){
  active_table = getTable(element);
  switchPage(); // from waiter.js
}

window.togo_order = function(){
	active_table = "togo";
	switchPage(); // from waiter.js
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
		
		// save to session
		if(sessionStorage !== null && sessionStorage.length >0  ){
			aTable_object_list = JSON.parse(sessionStorage.objectTable)
		}else{
			aTable_object_list.push( {key: getTable(this),list:[]} )	
		}
	});	
	
}

window.loadFunctions = function(){
	changeActiveTable();
}	

window.loadTogo = function(){
	var togoList = [];
	
}

var togo_current_list_exist = [];

window.changeActiveTable = function(){
	var table_list_exist = [];
	var togo_list_exist = [];
	// load existed table
	$.ajax({
		  url: site_url + 'loading',
		  type: 'post',
		  data: {'type':'loading_exist_table'},
		  success: function(data){   
		  // alert(data)
			var exist_tables = data.split("*");
			var pack_element = "";
			
			var tag_temp = "--";
			var tag_payment = "---";
			
			var togo_delete_list = "";
			
			for(i = 0; i < exist_tables.length; i++ ){		
				
				if( exist_tables[i].search(tag_temp) < 0 ){
					// for dine only
					if(exist_tables[i].length > 0){
						table_list_exist.push( parseInt(exist_tables[i]) );
					}	
				}else{
					
					if( exist_tables[i].search(tag_payment) < 0 ){
						// for togo, delivery
						pack_element = exist_tables[i].split(tag_temp);
						togo_list_exist.push({id: pack_element[0], type:pack_element[1], info:pack_element[2]})		
					}else{
						togo_delete_list = exist_tables[i];	
					}
							
				}
				
			}
			
			if(togo_list_exist.length > 0){
				var pack_content = "";
				for(k = 0; k < togo_list_exist.length; k++ ){
					
					if( togo_current_list_exist.indexOf(togo_list_exist[k].id) == -1){
						pack_content += '<div class="tableImage item'+togo_list_exist[k].id+'"><span onclick="doingPackage(\'package'+togo_list_exist[k].id+'\')" ref="" ><div data-toggle="tooltip" data-placement="right" title="'+togo_list_exist[k].type+'" data-html="true"  ref="'+togo_list_exist[k].id+'"><image src="'+assets+'images/table/'+togo_list_exist[k].type+'.jpg" class="img-circle" ref="'+togo_list_exist[k].id+'" width="80" height="65"/></div><b style="color:blue;font-size:1.1em;margin:5px;"></b></span><b style="font-size:1.4em;">'+togo_list_exist[k].info+'</b></div>';
						togo_current_list_exist.push( togo_list_exist[k].id );
					}
				}
				
				if( pack_content.length > 5){
					$("#togo_drap_list").append(pack_content);
				}
			}
			
			// update togo already make payment
			for(j = 0; j < togo_current_list_exist.length; j++ ){
				if( togo_delete_list.indexOf(togo_current_list_exist[j]) > -1 ){
					$(".item"+togo_current_list_exist[j]).hide();
				}	
			}
			
			if( jQuery.inArray( 1, table_list_exist) > -1  ){
				// alert(4)
			}
			
			$(all_table_element).each(function(){
				if( jQuery.inArray( getTable(this), table_list_exist) > -1  ){
					$(this).css({"color":COLOR2, "border-color": BORDER_COLOR2});
				}else{
					$(this).css({"color":COLOR1, "border-color": BORDER_COLOR1});
				}
			})
			
			
		  }
	});
}

$( function() {
	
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
	var default_table = '<div class="ui-widget-content draggable square" onclick="orderTable(this)"  ondblclick="edit(this)" align="middle" ref="1" style="width:85px;height:85px;border-radius:20px;"><table><tr><td class="tableTitle" width="85%">0</td><td valign="top" style="padding-top:10px;padding-right:3px;">2</td></tr></table></div>';
	
	setInterval(function(){ loadFunctions() }, 800);
	
	if( $table_list_full_info.length > 0 ){
		var tag = "";
		for(i=0; i < $table_list_full_info.length; i++){
			tag = default_table + tag;
		}
		$("#drap_list").append(tag)
		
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
	
	
	
	getTableList();
	
	$("#saveButton").click(function(){
		var tableList = [];
		$( ".draggable" ).each(function(){
			table_name =  getTable(this);
			chair_number = getChair(this);
			
			position = $(this).position();
			style = $(this).attr("ref");
			
			var table = {"table_name":table_name, "chair_number":chair_number, "table_style":style, "left":position.left, "top":position.top};
			tableList.push(table);
		})
		
		$.ajax({
            type: "POST",
            url: '{site_url}configs/loading',
            data: {'name':'table_plan', 'value':JSON.stringify(tableList) },
            success: function (data) {
				// alert(data);
            },
            error: function (err) {
				// alert(err)
            }
        });
	})
	
});