<div align="right" class="mainPage" id="allTop" >
	<div>
		<ul class = "nav nav-tabs" style="text-align: right">
		   <li class = "dropdown">
		      <a class = "dropdown-toggle " data-toggle = "dropdown" href = "#">
		         Tools 
		         <span class = "caret"></span>
		      </a>
		      
		      <ul class = "dropdown-menu">
		      	<?php if($is_manager):?>
					<li><a href="{site_url}/manager">Manager</a></li>
				<?php endif;?>
		         <li><a href="javascript:void(0)" id="trig">Testing Sound</a></li>
		         <li><a href="javascript:void(0)" id="mytable">My Table</a></li>
		         <li><a href="{site_url}/login/logout" >Log Out</a></li>
		      </ul>
		   </li>
		</ul>
	</div>
</div>

<div align="right" class="showTablePage">	
	<button type="button" class="btn btn-primary" id="orderPage">Order Page</button>
	<a href="{site_url}/login/logout" class="btn btn-success" role="button">Log Out</a>
</div>

<div id="myTablePage" class="showTablePage"></div>
<!--
	For category
-->

<div class="mainPage">

	<div id="listCategory">
		<div class="well well-sm">
			<span class="checkOut default"><a href="#">CheckOut</a></span>
		</div>
		
		<!-- search 1  -->
		<div id="search_form">
			<form class="form-inline">
			<div class="form-group">
			    <input type="text" class="form-control" id="search_input" placeholder="Input number order of food">
			    <button type="button" class="form-control btn btn-primary" id="search_button">Add Item</button>
			</div>	
			</form>
		</div>	
		<!-- end search -->
		
		<h3 class="well" align="center">Categories</h3>
		
		<div class="row" id="category" style="margin:20px;">
			<?php
				if( $categories && is_array($categories)){
					
					foreach( $categories as $key=>$value ){
						echo '<div class="col-sm-3 btn btn-default" style="margin:5px;padding:17px; font-size:1.4em;height:70px"><a href="#" ref="sub'.$key.'" >'.$value.'</a></div>';
					}
				}	
			?>
		</div>
	</div>
	
	<!--
		For sub
	-->
	<div id="subCategories"  style="display: none;">
		<div class="well well-sm">
			<div style="float:left" class="backCategory default"><a href="#">Back</a></div>
			<div style="float:right" class="checkOut default" align="right"><a href="#">CheckOut</a></div>
			<br clear="both">
		</div>
		
		<!-- search 2  -->
		<div id="search_form2">
			<form class="form-inline">
			<div class="form-group">
			    <input type="text" class="form-control" id="search_input2" placeholder="Input number order of food">
			    <button type="button" class="form-control btn btn-primary" id="search_button2">Search Item</button>
			</div>	
			</form>
		</div>	
		<!-- end search -->
		
		<h3 class="well" align="center">Sub Category</h3>
		
		<?php
			
			if( $root_xml && $categories && is_array($categories) ){
				foreach( $categories as $subKey=>$subValue ){
					
					echo '<ul id="sub'.$subKey.'" class="subCategory list-group" style="display: none;">';
					
					foreach( $root_xml->children() as $item ){
						if( $subKey == $item['category'] ){
							echo '<li class="list-group-item"><a href="#" ref="'.$item['code'].": ".$item['name'].": ".$item['price'].'" class="addToTemp">'.$item['name'].'</a></li>';
						}
					}		
					
					echo '</ul>';
				}	
			}
		
		?>
	
	</div>
	
	<div id="checkOutPage" style="display: none;">
		<div class="well well-sm">
			<div style="float:left" class="backCategory default"><a href="#">Back</a></div>
			<div style="float:right" class="default" align="right"><a href="#" id="sendOut">Submit</a></div>
			<br clear="both">
		</div>
		
		<!-- search 3  -->
		<div id="search_form3">
			<form class="form-inline">
			<div class="form-group">
			    <input type="text" class="form-control" id="search_input3" placeholder="Input number order of food">
			    <button type="button" class="form-control btn btn-primary" id="search_button3">Search Item</button>
			</div>	
			</form>
		</div>	
		<!-- end search -->
		
		
		<h3 class="well" align="center">Cart Order</h3>
		
		<div class="form-inline">
			  
			  <!--  for add table -->
			  <input type="text" class="form-control" id="inputTableName" placeholder="Table Name" style="width:110px;">
			  <button type="button" class="btn btn-primary" id="addTable" >Add</button>
			  <button type="button" class="btn btn-primary" id="showCustom" >Add Custom</button>
			  
			  <button type="button" class="btn btn-primary" id="showAddon" >Add on</button>
			  <div id="addonList"></div>
		</div>
			
		
		<div id="add_item_form"><br>
			<div class="form-inline">
			  <input type="text" class="form-control" id="inputName" placeholder="Name of new item">
			  <div class="form-group">
			    <div class="input-group">
			      <div class="input-group-addon">$</div>
			      <input type="text" class="form-control" id="inputAmount" placeholder="Amount" style="width:80px;">
			    </div>
			  </div>
			  <button type="button" class="btn btn-primary" id="addCustom" >Add</button>
			</div>
		</div>	
		
		<ul id="cartID" class="list-group"></ul>
	</div>
	
	
	<!-- Modal -->
	  <div class="modal fade" id="myModal" role="dialog">
	    <div class="modal-dialog">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title modal-title1">Add "" item to Order?</h4>
	          <br>
	          <b>Quatity to add</b>&nbsp;&nbsp;
	           <select id="add_quanlity">
	          	<?php
	          		for( $i = 1; $i < 11; $i++){
	          			echo "<option value=".$i.">".$i."</option>";
	          		}
	          	?>
	          </select>
	          
	          <textarea class="form-control" rows="3" id="item_note" style="margin-top:4px;" placeholder="Take a note here" ></textarea>
	          
	        </div>
	        <div class="modal-body">
	          <button type="button" class="btn btn-default addItem" data-dismiss="modal">Add</button>
	          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>
	  
	<a data-toggle="modal" href="#myModal" id="showAlert" style="display: none;">show alert</a>
	
	<!-- Modal -->
	  <div class="modal fade" id="myModal2" role="dialog">
	    <div class="modal-dialog">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title">Information</h4>
	        </div>
	        <div class="modal-body">
	          <p>Data is saved. <br><br>You can make new order now !!!</p>
	        </div>
	        <div class="modal-footer">
	          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>
	  
	<!-- Modal -->
	  <div class="modal fade" id="myModal3" role="dialog">
	    <div class="modal-dialog">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title">Alert</h4>
	        </div>
	        <div class="modal-body modal3">
	          
	        </div>
	        <div class="modal-footer">
	          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>  
	
</div>

<script>

$(function(){
	
	 var availableTags = [{multitags}];
    $( "#search_input, #search_input2, #search_input3" ).autocomplete({
      source: availableTags
    });
  
	
	window.loadlink = function(){
		
		$.ajax({
            type: "POST",
            url: '{site_url}/loading',
            data: {'type':'loading_for_alert_waiter'},
            success: function (data) {
					
					if( data.length > 5 ){
						$(".modal3").html(data);
						$("#myModal3").modal();
						
						$('#chatAudio')[0].play();
						$("#trig").hide();
					}
					
            },
            error: function (err) {
				// alert(err)
			
            }
        });
		
		
		
	}
	
	setInterval(function(){
	    loadlink() // this will run after every 5 seconds
	}, 8000);
	
	
	$('<audio id="chatAudio"><source src="{assets}extend/notify.ogg" type="audio/ogg"><source src="{assets}extend/notify.mp3" type="audio/mpeg"><source src="{assets}extend/notify.wav" type="audio/wav"></audio>').appendTo('body');
	
	$("#trig").on("click",function(){
	      // $('#chatAudio')[0].play();
		  $(this).hide();
	}) 
	
	
	var cart_key = [];
	var cart_value = [];
	
	var cartLength = 0;
	var currentElement = "";
	var table_name = "";
	var add_on = false;
	var status_of_add_table_button = true;
	var addon_key = 0;
	
	var note_delimiter = "__note__";
	
	
	// for searching
	$('#search_input, #search_input2, #search_input3').click(function(){
		$(this).val('');
	});
	
	$('#search_button, #search_button2, #search_button3').click(function(){
		// get list table to add
		order_number = $(this).prev().val();
		if(order_number.length < 1) return;
		$.ajax({
		      url: '{site_url}/loading',
		      type: 'post',
		      data: {'type':'searchItem','order_number':order_number},
		      success: function(data){      		
		       		if(data.length > 5){
		       			attr = data;
						currentElement = attr;
						attr = attr.split(": ");
						$(".modal-title1").html("Add <b>"+attr[1]+"</b> to order? <br> Quantity in order: <b>"+getItemValue(currentElement)+"</b>");		
						$("#showAlert").click();
		       		}
		      }
		});

	});
	
	
	// for add on item
	$('#showAddon').click(function(){
		// get list table to add
		$.ajax({
		      url: '{site_url}/loading',
		      type: 'post',
		      data: {'type':'getTableList'},
		      success: function(data){      		
		       		var tableList = "<select class='form-control' onchange='addon(this.value)'>"+data+"</select>";
		       		add_on = true;
		       		$('#addonList').html(tableList);
		      }
		     });
		
		// $('#addonList')
	});
	
	window.addon = function(value){
		addon_key = value;
	};
	
	// add table number
	$('#addTable').click(function(){
		table_name = $(this).prev().val();
		if(table_name.length < 1){
			alert("Please input name of table!");
			$(this).prev().focus();
		}else{
			if(status_of_add_table_button){
				$('#inputTableName').prop( "disabled", true );
				$(this).html('Edit');
				status_of_add_table_button = false;
			}else{
				$('#inputTableName').prop( "disabled", false );
				$(this).html('Add');
				status_of_add_table_button = true;
			}
			
		}
	});
	
	// hide or show custom item
	$('#showCustom').click(function(){
		$('#inputName, #inputAmount').val('');
		$('#add_item_form').toggle(500);
	}).trigger('click');
	
	
	// for add more custom item
	$('#addCustom').click(function(){
		
		check = false;
		
		name = $('#inputName').val();
		
		amount = $('#inputAmount').val();
		amount = parseFloat(amount);
		
		if( name.length > 2 ){
			if(amount>0){
				check = true;
			}else{
				alert("Amount is invalid");
				$('#inputAmount').val('');
			}		
		}else{
			alert("Please input name of item");
			$('#inputName').val('');
		}
		
		if( check ){
			var code = 9 + Math.floor(Math.random() * 9999);
			currentElement = "Xtra"+code+": "+name+": "+amount;
			$('#showCustom').click();
			
			$(".modal-title1").html("Add <b>"+name+"</b> to order? <br> Quantity in order: <b>"+getItemValue(currentElement)+"</b>");		
			
			$("#showAlert").click();
			
			// show checkout button
			$('#sendOut').show();
		}
	});
	
	// show dialog
	window.clearData = function (){
		cart_key 	= [];
		cart_value 	= [];
		cartLength = 0;
		add_on = false;
		currentElement = "";
		showCart();
		
		// open table
		$('#inputTableName').prop( "disabled", false );
		$('#addTable').html('Add');
		status_of_add_table_button = true;
		
		$('#inputTableName').val('');
		$(".backCategory").click();
	};
	
// show checkOut
	$(".checkOut").click(function(){
		$("#subCategories").hide();
		$("#listCategory").hide();
		$("#checkOutPage").show(200);
		
		checkOutButton();
	});
	
	window.checkOutButton = function(){
		if(cartLength < 1){
			$("#sendOut").hide();
		}else{
			$("#sendOut").show();
		}
	};

// save current element
	$(".addToTemp").click(function(){
		attr = $(this).attr("ref");
		currentElement = attr;
		attr = attr.split(": ");
		$(".modal-title1").html("Add <b>"+attr[1]+"</b> to order? <br> Quantity in order: <b>"+getItemValue(currentElement)+"</b>");		
		$("#showAlert").click();
	});
	
	$("#category a").click(function(){
		// hide category and all sub categories
		$("#listCategory").hide(200);
		$("#checkOutPage").hide();
		$(".subCategory").hide();
		
		$("#subCategories").show(200);
		
		
		//show only sub we need		
		attribute = $(this).attr("ref");
		
		$("#"+attribute).show();
		
	});
	
	
	// add item
	$(".addItem").click(function(){
		quantity = parseInt( $("#add_quanlity").val() );
		item_note = $("#item_note").val();
		currentElement = currentElement + note_delimiter +item_note;
		addItem(currentElement,quantity);
		showCart();
		
		// reset
		$("#add_quanlity").val( 1 ).attr('selected', true);
		$("#item_note").val("");
	});
	
	// show all catefory
	$(".backCategory").click(function(){
		$("#subCategories").hide();
		$("#listCategory").show(200);
		$("#checkOutPage").hide();
	});
	
	window.addItem = function (item, quantity){
		i = 0;
		for(; i<cartLength; i++){
			code_from_cart = cart_key[i].split(note_delimiter);
			code_from_item = item.split(note_delimiter);
			
			if( code_from_cart[0] == code_from_item[0] ){
				cart_value[i] += quantity;
				break;
			}
		};
		
		if(i == cartLength){
			cartLength = cart_key.push(item);
			cart_value[i] = quantity;
		};
	};
	
	window.deleteItem = function (item){

		for(i=0; i<cartLength; i++){
			if( cart_key[i] == item ){
				if(cart_value[i] > 1){
					cart_value[i] -= 1;	
				}else{
					cart_value.splice(i,1);
					cart_key.splice(i,1);
					cartLength -=1;
					checkOutButton();
				}
				break;
			}
		}
	};
	
	window.getItemValue = function(item){
		for(i=0; i<cartLength; i++){
			if( cart_key[i] == item )
				return cart_value[i];	
		}
		
		return 0;
	};
	
	window.showCart = function(){
		str = "";
		
		for(i=0; i<cartLength; i++){
			item = cart_key[i].split(note_delimiter);
			note = item[1];
			aKey = cart_key[i].split(": ");
			
			str += 	"<li class='list-group-item ' style='font-size:1.2em;background-color:white'><span class='badge'>"+cart_value[i]+"</span> "+aKey[1]+" &nbsp; <button class='btn btn-primary' onclick='addInCart(\""+cart_key[i]+"\")'> + </button>&nbsp; <button class='btn btn-primary' onclick='deleteInCart(\""+cart_key[i]+"\")'> - </button> &nbsp; <button class='btn btn-primary' onclick='showNoteInCart(this)'> Note </button> <input type='text' value='"+note+"' style='width:200px;display:none' onkeyup='saveTakeNote(this, \""+cart_key[i]+"\")' /> </li>";		
		
		}
		
		$("#cartID").html(str);
	};
	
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
	
	$("li").mouseover(function(){
		$(this).addClass("active");
	});
	
	$("li").css("font-size", "1.2em").hover(function(){
    		$(this).css("background-color", "pink");
    }, function(){
    		$(this).css("background-color", "white");
	});
	
	$(".default").css("font-size","1.2em").addClass("text-primary");
	
	$("#sendOut").click(function(){
		
		if(table_name.length < 1 && addon_key == 0){
			alert("Please add table to complete order !");
			$('#inputTableName').focus();
		}else{
			$.ajax({
		      url: '{site_url}/loading',
		      type: 'post',
		      data: {'type':'save_cart', 'cart_key': cart_key, 'cart_value': cart_value, 'table_name':table_name, 'addon':addon_key, 'note_delimiter':note_delimiter},
		      success: function(data){
		       		clearData();
		       		$('#addonList').html('');
					$("#myModal2").modal();
		      }
		     });
		}
		
	});	
	
	$('.showTablePage').hide();
	
	$('#mytable').click(function(){
		$.ajax({
		      url: '{site_url}/mytable',
		      type: 'post',
		      data: {},
		      success: function(data){
		       		$('.mainPage').hide();
		       		$('.showTablePage').show();
		       		$('#myTablePage').html(data);
		      }
		     });
	});
	
	$('#orderPage').click(function(){
		$('.showTablePage').hide();
		$('.mainPage').show();
	});
})		
</script>