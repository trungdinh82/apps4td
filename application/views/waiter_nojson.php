<link href="{assets}css/drop_menu.css" rel="stylesheet">

<!-- FB Box -->
<!--
<div class="fb-customerchat"
 page_id="2101632906514925"
 minimized="true">
</div>
-->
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

if(typeof(EventSource) !== "undefined") {
  // Yes! Server-sent events support!
  // Some code.....
  //alert('support')
} else {
  // Sorry! No server-sent events support..
}
   
</script>



<style>
	div .btn{}
	.showhand{cursor:pointer;cursor:hand;}
	#category{margin-top:8px;}
	.buttonColor{color:blue;}
	.clear{clear:both;}
	.show_off{display:none;}
	
	#search_input {width:250px;height:35px;color: #555; border: 1px solid #ccc; border-radius: 4px;padding-left:10px;padding-right:3px;}
	.button_submit{font-size:19px;padding-top:8px;font-style:italic;}
	
	.number_text{
		color: yellow;
    	text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;
    	padding: 11px;
    	font-size:1.5em;
	}
	
	.number_text_bg{
		background-color: pink;
		
	}
	
</style>

<div id="togo_list_name"></div>

<div style="display:none">{table_name_list}</div>

<div id="item_list_number" style="display: none">
	<span id="id_list_number">
	<b style="font-size:1.5em">Qty:&nbsp;</b>
	<?php
		$n = 10;
		for($i=1; $i <= $n; $i++){
			echo "<span class='number_text hand' onClick='setQuantity(this,{$i})'>".$i."</span>";
		}
	?>
	</span>
</div>


<div class="mainPage" id="allTop" >
	<div class="cashier_link">
		<span class="pull-left">
		<ul class = "nav nav-tabs" style="text-align: right">
		   <li class = "dropdown">
		      <a class = "dropdown-toggle" data-toggle = "dropdown" href = "#" style="color:#000000;font-weight: bolder;">
		         Tools 
		         <span class = "caret"></span>
		      </a>
		      
		      <ul class = "dropdown-menu">
		      	
		      	
		      	<?php if($is_manager):?>
					<li><a href="{site_url}main">Manager</a></li>
				<?php endif;?>
				<li><a href="{site_url}waiter">Refesh</a></li>
		         <!--li><a href="javascript:void(0)" id="trig">Testing Sound</a></li-->
		         <?php if($counting_turn):?>
		         	<li><a href="javascript:void(0)" id="countTurn" >Count Turn</li>
		         <?php endif; ?>	
		         
		         <li><a href="{site_url}login/logout" >Log Out</a></li>
		      </ul>
		   </li>
		</ul>
		</span>
		<span class="pull-right">
			
			<div style="padding-top:15px;padding-right:10px;font-size:1.1em;">
				<?php if( $kindOfWork == 'manager' || $kindOfWork == 'cashier' ):?>
					<span class="ipadClass">
						<span style="font-weight: bolder;">
						<a href="{site_url}server">
							<img src="{assets}images/new_image.png" style="height:30px;"/>
							New Look
						</a> </span>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					</span>
					
					<span style="font-weight: bolder;"><a href="{site_url}cashier">Link to Cashier</a> </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
				<?php endif;?>
			
				<span><img src="{assets}images/avatar.jpg" style="border-radius:50px;width:35px;padding-bottom: 10px;padding-right: 5px; "/></span> 
				<!--span style="font-weight: bolder;font-size: 1.3em;">{waiter_name}</span-->
				
				<select style='font-weight:bold;font-size:1.3em;' id='user_nickname'>
					{waiter_nick_list}
				</select>
			</div>
		</span>
		
	</div>
	<br class="clear"/>
	<div style="font-weight: bolder;color:red;font-size:0.9em;font-style:italic;display: none;" id="alert_refesh">
		<div style="padding-top:10px;">Please Click 
			<a href="{site_url}waiter" style="color:blue">here</a> to change to Dinner menu
		</div>
	</div>
</div>

<div align="right" class="showTablePage">
	<br><br><br><br>	
	<button type="button" class="btn btn-primary orderPage">Return</button>
	<a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>
</div>

<div id="myTablePage" class="showTablePage"></div>


<!-- MAIN PAGE -->
<div class="mainPage" style="padding:1px;">
	<div class="row">
			<!-- cart order -->
			<div class="col-sm-4">
				<div id="checkOutPage">
										
					<h3 class="well well-sm" style="background-color:#af0e0e" align="center">
						<span class="pull-center common">Cart</span>
						<span class="pull-right common button_submit hand" id="showMoreAdd">Func</span>
						
						<button type="button" class='icon-spinner icon-spin icon-large pull-right' id="loadingSpin" style="display:none;"></button>
						
						
					</h3>
										
					<div class="form-inline">
						 
						  <div style="padding-top:1px;margin-bottom:15px;" align="right">
						  	  <span style="display:none;cursor: hand;cursor: pointer;" class="add_more_feature">
						  		<input type="radio" name="print_to_kitchen" value="print" id="print_to_kit" checked="checked"/>
						  		<label for="print_to_kit" style="cursor: hand;cursor: pointer;"><b>Print</b></label>&nbsp;&nbsp;
						  		<input type="radio" name="print_to_kitchen" value="no_print" id="no_print_to_kit"/>
						  		<label for="no_print_to_kit" style="cursor: hand;cursor: pointer;"><b>No Print to Kitchen</b></label>&nbsp;&nbsp;&nbsp;&nbsp;
						  	  </span>
						  	
							  <button type="button" class="btn btn-danger add_more_feature" id="showCustom" style="display:none;">Custom</button>
							  
							  <span id="showPrintReceipt_span"><button type="button" class="btn btn-danger add_more_feature" id="showPrintReceipt" style="display:none;">Print</button></span>
							  
							  <button type="button" class="btn btn-danger add_more_feature" id="showAddon" style="display:none;">Add on</button>
							  
							  
							  <div id="addonList" style="display:none;margin-top:15px;"></div>
							  
							  <div id="printList" style="display:none;margin-top:15px;"></div>
							</div>							
						  
					</div>
						
					
					<div id="add_item_form" style="padding-bottom: 5px;" class="add_more_feature" style="display:none;">
						<div class="form-inline">
						  <input type="text" class="form-control" id="inputName" placeholder="Name of new item">
						  <div class="form-group">
							<div class="input-group">
							  <div class="input-group-addon">$</div>
							  <input type="text" class="form-control" id="inputAmount" placeholder="Amount" style="width:80px;" onkeyup="inputAmount(this,event)" >
							</div>
						  </div>
						  <button type="button" class="btn btn-danger" id="addCustom" >Add</button>
						</div>
					</div>	
					<div style="overflow:auto;" id="cart-table">
						<ul id="cartID" class="list-group"></ul>
					</div>
				
				</div>
			</div>
			<!-- end cart order -->
			
			<!-- start menu -->
			<div class="col-sm-8">
				
				
				<!-- List categories -->
				<div id="listCategory">
					
					<h3 class="well well-sm" style="background-color:#af0e0e" align="center">
						<span class="pull-center common" style="font-weight: bolder;">Categories</span>
						<span class="pull-left common button_submit hand" id="mytable" >My Table</span>
						<span class="pull-right common button_submit hand" id="getTable">Submit <span id="number-item" style="font-weight: bolder;color:red;"></span> </span>
					</h3>
					
					<!-- search 1  -->
				<div id="search_form">
					<div class="">
						<span style="font-size:1.3em;"><input type="text" id="search_input" placeholder="Input food name" style="width:290px;">
						</span>
						<span>
							<button type="button" class="btn btn-danger" id="search_button">Add Item</button>
						</span>
					</div>	
				</div>	
				<!-- end search -->
					
					<div id="category">
						<div class="row" style="padding-left:13px;">
						<?php
							$bgArray = array(
								//'success', 
								'info', 
								'warning' 
								//'danger'
							);
							
							$i = 0;	// iterater for color list
							$n = count($bgArray) -2;
							
							if( $categories && is_array($categories)){
								$count = 1;
								$break = 0;
								foreach( $categories as $key=>$value ){
									if(  count( explode(" ", $value ) )> 2){
										$pos = strripos($value, ' ');
										$value = substr_replace($value, "<br>", $pos, 0);
										$value = ucfirst($value);
									}
									if($break++%4==0)
										echo "<div class='row'></div>";
									
									echo '<a href="#" ref="sub'.$key.'" >
											<div class="btn btn-'.$bgArray[$i].' col-sm-3" style="font-size:1.33em;font-weight:bold;height:63px;width:188px;margin:2px;">
												<div style="padding-top:4px;font-weight:bold;" class="common2">'.($count++).'. '.$value.'</div>
											</div>
										</a>';
									$i = ($i > $n)? 0: $i + 1;
								}	
							}	
						?>
						</div>
						
						<div style="display: none;">
						<?php
			
							if( $root_xml && $categories && is_array($categories) ){
								
								foreach( $categories as $subKey=>$subValue ){
									$count = 1;
									echo '<div id="sub'.$subKey.'" class="row">';
									$sub = false;
									foreach( $root_xml->children() as $item ){
										if( $subKey == $item['category'] ){
											
											$table_name = str_replace(array("Vietnamese","Spring Roll","spring Roll","shrimp","Pork Meatball","Lemon Grass","Bubble Tea","Grilled","Vn"), array("VN","S/Roll","S/Roll","Shrimp","MeatBall","","","","VN"), $item['name']);
											
											$color = "";
											$bg = "success";
											
											if( strpos (strtolower($table_name),'hicken') > 0 ){
												$color = "#ff0000";
												$bg = 'danger';
											}else if( strpos (strtolower($table_name),'eef') > 0 ){
												$color = "#009933";
												$bg = 'success';
											}else if( strpos (strtolower($table_name),'hrimp') > 0 ){
												$color = "#8f10e3";
												$bg = 'danger';
											}else if( strpos (strtolower($table_name),'ombo') > 0 ){
												$color = "gray";
												$bg = 'info';
											}else if( strpos (strtolower($table_name),'ork') > 0 ){
												$color = "#10aee3";
												$bg = 'success';
											}
											//echo $item['code'];
											$more_than_one = explode('.',$item['code']);
											
											$show_number = $count;
											if( isset($more_than_one[1]) && intval($more_than_one[1]) > 0 ){
												$show_number .= '.'.$more_than_one[1];
												$sub = true;
											}else{
												
												if($sub){
													$sub = false;
													$show_number = ++$count;
													$count++;
												}else{
													$show_number = $count++;
												}
											}
											echo '<span class="dropdown"><span class="dropbtn"><a href="#" onclick="addItemToCart(this)" ref="'.$item['code'].": ".$item['name'].": ".$item['price'].": ".$item['color'].'___'.$item['category'].'"><div class="bg-'.$bg.' col-sm-4 item_button" style="width:100%;margin-bottom:3px;"><div style="margin:0.5em;font-weight:bold;font-size:1.2em;color:'.$color.'" class="common2" align="left">'.($show_number).'.&nbsp;'.$table_name.'</div></div></a></span>
											<span class="dropdown-content" style="left:0;">
											<a href="#" onclick="addQuality(this)">1</a>
											<a href="#" onclick="addQuality(this)">2</a>
											<a href="#" onclick="addQuality(this)">3</a>
											<a href="#" onclick="addQuality(this)">4</a>
											<a href="#" onclick="addQuality(this)">5</a>
											<a href="#" onclick="addQuality(this)">6</a>
											<a href="#" onclick="addQuality(this)">7</a>
											<a href="#" onclick="addQuality(this)">8</a>
											<a href="#" onclick="addQuality(this)">9</a>
											<a href="#" onclick="addQuality(this)">10</a>
										  </span></span>
											';
										}
									}									
									echo '</div>';
								}	
							}
						
						?>
						</div>
						
					</div>
				</div>
				
			</div>
			<!-- end menu -->
	</div>
</div>

<!-- END MAIN PAGE -->

<!-- EXTENDED PAGE -->


	
<!-- END EXTENDED PAGE -->


<!-- Modal -->
	  <div class="modal fade" id="myModal" role="dialog">
	    <div class="modal-dialog modal-lg" id="common-modal">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title">Information</h4>
	        </div>
	        <div class="modal-body modal-body1"></div>
	        <div class="modal-footer">
	        	<button type="button" class="btn btn-default" id="submitCommonModal" style="display: none;">Submit</button>
	          	<button type="button" class="btn btn-default" id="closeButton" data-dismiss="modal">Close</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>
<!-- END MODAL -->


<!-- MODAL 2 -->
  <div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title modal-title2">Add "" item to Order?</h4>
          
          <div style="margin-top:20px;padding-bottom:25px;">
          	<span class="pull-left" style="font-size:1.1em;">
          		<b>Quantity to add</b>&nbsp;&nbsp;
           		<!-- select id="add_quanlity" ></select-->
           		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           		<button type="button" class="btn btn-default"  id="decrement">
           			<span class="glyphicon glyphicon-arrow-down" aria-hidden="true"></span>
           		</button>
           		&nbsp;
           		<input type="text" style="width:32px; height:32px;font-size:1.3em;" id="add_quanlity"/>
           		&nbsp;
           		<button type="button" class="btn btn-default" id="increment">
           			<span class="glyphicon glyphicon-arrow-up" aria-hidden="true"></span>
           		</button>
				
          	</span>
            <span class="pull-right showhand font1red" style="font-size:1.3em;" onclick="delete_item()">
          		<span class="glyphicon glyphicon-remove-sign" aria-hidden="true"></span>&nbsp;Delete Item
          	</span>
            
          </div>
		  <br>
		  
		  <!--  Note Stuff -->
          <div id="add_stuff">
				<hr>
				<div style="margin-top:5px;margin-bottom:15px;padding-left:63px;">
					<button>Add</button>&nbsp;
					<button>No</button> &nbsp;
					
					<button>Less</button> &nbsp;
					<button>Steam</button> &nbsp;
					
				</div>
				
				<div style="margin-top:5px;margin-bottom:15px;">	
					Dollars:&nbsp;&nbsp;&nbsp;
					<button>$0.50</button>&nbsp;
					<button>$1.00</button>&nbsp;
					<button>$2.00</button>&nbsp;
					<button>$3.00</button>&nbsp;
					<button>$4.00</button>&nbsp;
					<button>$5.00</button>&nbsp;
					<button>$6.00</button>
					
				</div>
				
				<div style="margin-top:5px;margin-bottom:15px;">	
					Quantity:&nbsp;
					<button>1</button>&nbsp;&nbsp;
					<button>2</button>&nbsp;&nbsp;
					<button>3</button>&nbsp;&nbsp;
					<button>4</button>&nbsp;&nbsp;
					<button>5</button>&nbsp;&nbsp;
				</div>
				
				<div>
              <?php if(isset($food_list) && count($food_list > 0)):?>
              	<?php 
					$colour = "primary";
					for($i=0; $i < count($food_list); $i++){
						if(strpos( $food_list[$i], '--')){
							if( $i != 0)
								echo "</span></span>";
							$new_content = '123'.$food_list[$i];
							$parts = explode('--',$new_content);
							
							//$colour = ( $colour == "primary" )?"success": "primary";
							
							echo "<span><a class='btn btn-{$colour}' onclick='show_hide_button(this, `.button_list`, `#button_list_place` )'>{$parts[1]}</a>&nbsp;&nbsp;<span class='button_list' style='display:none'>";							
							$i++;
						}
						
						if( $i < count($food_list) ){
							echo "<button onclick='writeContent(this)' style='font-size:1.1em;margin-top:15px;'> ".trim($food_list[$i])." </button>&nbsp;&nbsp;";
						}	
					}
					
					echo "</span></span>";
				?>
				<div>
					
					<div id="button_list_place">&nbsp;</div>
				</div>
					
              <?php endif;?>
			    
			    </div>
				<div style="margin-top:15px;margin-bottom:5px">
					<!--hr-->
					<div style="float: left;">
						<button class="btn btn-primary">Togo</button>
						
					</div>
					<div style="float:right;" >
						<a href="javascript:deleteLastNote()" class="btn btn-danger" role="button">Delete last note</a>
					</div>
					<div style="clear: both;"></div>
				
					<hr>
					<input type="checkbox" id="checkedTime"/>
					<label for="checkedTime">
					<?php 	if($eating_time=="dinner")
								echo "Lunch";
							else
								echo "Dinner";	
					?>&nbsp;Portion</label>
					
					
				</div>
          </div>
          <!-- End Note -->
           
          <textarea class="form-control" rows="3" id="item_note" style="margin-top:4px;" placeholder="Take a note here"></textarea>
          
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default saveItem" data-dismiss="modal">Save</button>
          <button type="button" class="btn btn-default cancelItem" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>

<!-- end modal 2 -->

<!-- MODAL 3 -->
    <div class="modal fade" id="myModalType" role="dialog">
	    <div class="modal-dialog" id="common-modal">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title">Type Of Order</h4>
	        </div>
	        <div class="modal-body modal-body3">
				<div style="margin-top:10px;font-weight: bold;font-size:1.2em;" id="dineOrTogoControl">
			  		For: 
			  		<label class="radio-inline">
				      <input type="radio" name="dineOrTogo" id="dineRadio" value="dine">Dine In
				    </label>
				    <label class="radio-inline">
				      <input type="radio" name="dineOrTogo" value="togo">Togo
				    </label>
					
					<?php if($delivery_option):?>
				    <label class="radio-inline">
				      <input type="radio" name="dineOrTogo" value="delivery">Delivery
				    </label>
					<?php endif;?>
			  	
				</div>
			  	
			  	<div id="select2way">
			  		<hr>
			  		<div id="for_dining" class="select2way">
			  			<b>Please Choose Table:</b> <div id="target_table_number" style="font-size:1.4em;margin-top:10px;"></div>	
			  		</div>
			  		<div id="for_togo" class="select2way">
						<b style="font-size:1.2em;">Please input:</b>&nbsp;&nbsp;
						<input type="text" name="target_customer_name" placeholder="Name or Phone Number" style="font-weight:bold;font-size: 1.2em;width: 320px;" id="togo_addName_text"/><span></span>
						<div id="togoNameList"></div>
						<button class="btn btn-primary virtual_keyboard" style="margin-top:10px;">Virtual Keyboard</button>
						<div id="virtual_keyboard_togo" style="display:none;"></div>
						
			  		</div>
			  		
					<?php if($delivery_option):?>
					<div id="for_delivery" class="select2way">
			  			<b style="font-size:1.2em;">Please input:</b>&nbsp;&nbsp; <input type="text" name="target_customer_address" placeholder="Address" style="font-weight:bold;font-size: 1.2em;width: 320px;" id="delivery_add_text"/><span></span>
						<button class="btn btn-primary virtual_keyboard" style="margin-top:10px;">Virtual Keyboard</button>
						<div id="virtual_keyboard_delivery" style="display:none;"></div>
					</div>
			  		<?php endif;?>
			  	</div>
			  	<div id="itemListShow">
			  		
			  	</div>
	        	
	        </div>
	        <div class="modal-footer">
	        	<button type="button" class="btn btn-default" id="submitButton" >Submit</button>
	          	<button type="button" class="btn btn-default closeModalType" data-dismiss="modal" >Close</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>

<!-- end modal 3 -->

<script>

$eating_time = "{eating_time}";

$item_change_list = {item_change_list};

$(function(){
	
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
	$('#virtual_keyboard_togo <?php if($delivery_option) echo ", #virtual_keyboard_delivery";?>').html(combo_character);
	
	$('#virtual_keyboard_togo button <?php if($delivery_option) echo ", #virtual_keyboard_delivery button";?>').click(function(){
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
		togoTagSet( '#togo_addName_text','#togoNameList');	
	});

	$('.virtual_keyboard').click(function(){
		$(this).hide().next().show();
	});
	
// end virtual keyboard
	
	// stop show menu with desktop
	
	if( $( window ).width() < 1030 )
		$('#showPrintReceipt_span').hide();
	
	if( $( window ).width() < 1030 || {ipad_menu_dropdown}!=1){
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
	var availableTags = [{multitags}];
    $( "#search_input" ).autocomplete({
      source: availableTags
    });
	
	// use for find similar name when input name for togo
	var togoTags = '{togo_list_name}';
    
	function togoTagSet(ide, insertId){
		togo_name_list = togoTags.split(',');
		var insertId = $(insertId);
		var insert_content = "";
		var ide_content = $(ide).val();
		
		if(ide_content == ""){
			insertId.html('');
			return;
		}	
			
		
		for(i=0; i < togo_name_list.length; i++){
			if( togo_name_list[i].indexOf( ide_content ) > -1 ){
				insert_content += "<button onclick='insertName(this)' style='margin-top:4px;'>"+togo_name_list[i]+"</button>&nbsp;&nbsp;"; 
			}
		}
		insertId.html(insert_content);
			
	}
	
	window.insertName = function(element){
		$('#togo_addName_text').val($(element).html());
	}
	
	$('#togo_addName_text').keyup(function(){
		togoTagSet( '#togo_addName_text','#togoNameList');
	});
	
	// get sub category
	$("#category a").click(function(){
		
		attribute = $(this).attr("ref");
		
		// get list of quantity number and add to sub list
		$("#item_list_number .number_text").eq(0).addClass("number_text_bg");
		quantity_number = 1;
		
		$content = "<div align='center'>" + $("#item_list_number").html() +"</div><br clear='both'>" + $("#"+attribute).html();
		
		// open dialog
		displayModal("Select item", $content+"<br clear='both'>");
	});

    // loading alert
    // temporary stop working
    <?php if($waiter_alert): ?>
	    window.loadlink = function(){
			$.ajax({
	            type: "POST",
	            url: '{site_url}loading',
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
	<?php endif; ?>
	
	// loading alert waiter when food is ready or size of tablet
	setInterval(function(){
		
		/*
		if($( window ).height() >780){
			$('#cart-table').height(320);
			$('.item_button').height(78);
		}else{
			$('#cart-table').height(410);
			$('.item_button').height(53);
		}
		*/
		
		<?php if($waiter_alert): ?>
	    	loadlink(); // this will run after every ? seconds
	    <?php endif; ?>
	    	
	}, 8000);
    
    // sound to alert waiter
    $('<audio id="chatAudio"><source src="{assets}extend/notify.ogg" type="audio/ogg"><source src="{assets}extend/notify.mp3" type="audio/mpeg"><source src="{assets}extend/notify.wav" type="audio/wav"></audio>').appendTo('body');
	
	$("#showMoreAdd").click(function(){
		$(".add_more_feature").fadeToggle(1000);
		// hide custom
		$("#add_item_form").hide();
		
		//hide
		$("#addonList, #printList").hide();
	});
	
	window.on_off_submit = function(){
		if(cart_key.length < 1){
			$('#getTable').hide();
			//alert(cart_key.length)
		}else
			$('#getTable').show();
	}
	
	/*
	$("#trig").on("click",function(){
	      // $('#chatAudio')[0].play();
		  $(this).hide();
	});
	*/
	
	var cart_key = [];
	var cart_value = [];
	
	var cartLength = 0;
	var currentElement = "";
	var table_name = "";
	var add_on = false;
	var status_of_add_table_button = true;
	var addon_key = 0;
	
	var note_delimiter = "__note__";
	
	var submit_type = '';
	
	var package_input = '';
	
	var quantity_number = 0;
	
	var documentSize = $( document ).width();
	
	ipad_size = 799;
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
		// get list table to add
		order_number = $("#search_input").val();
		if(order_number.length < 1) return;
		$.ajax({
		      url: '{site_url}loading',
		      type: 'post',
		      data: {'type':'searchItem','order_number':order_number},
		      success: function(data){      		
		       		if(data.length > 5){
		       			attr = data;
						currentElement = attr;
						addItem(currentElement,1);
						showCart();
						$("#search_input").val('');
		       		}
		      },
	            error: function (err) {
					displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
	            }
		});
	});
	
	
	// for add on item
	$('#showAddon').click(function(){
		// get list table to add
		$('#printList').hide();
		$.ajax({
		      url: '{site_url}loading',
		      type: 'post',
		      data: {'type':'getTableList'},
		      success: function(data){      		
		       		var tableList = "<b style='font-size:1.3em;'>Add on:</b> &nbsp;<select class='form-control' onchange='addon(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>"+data+"</select>";
		       		add_on = true;	// set up for submitting
		       		$('#addonList').html(tableList).show();
					$('#add_item_form').hide();
		      }
		});

	});
	
	window.addon = function(value){
		addon_key = value;
	};
	
	// for printing receipt
	$('#showPrintReceipt').click(function(){
		// get list table to add
		$('#addonList').hide();
		$.ajax({
		      url: '{site_url}loading',
		      type: 'post',
		      data: {'type':'getTableList'},
		      success: function(data){      		
		       		var tableList = "<b style='font-size:1.3em;'>Print:</b> &nbsp;&nbsp;<input type='radio' name='printing_type' value='receipt' id='printing_receipt' checked/><label for='printing_receipt'>Receipt</label><?php if($kitchen_show): ?>&nbsp;&nbsp;&nbsp;&nbsp;<input type='radio' name='printing_type' value='kitchen' id='printing_kitchen'/><label for='printing_kitchen'>Kitchen</label><?php endif;?>&nbsp;&nbsp;&nbsp;&nbsp;<select class='form-control' onchange='printReceipt(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>"+data+"</select>";
					add_on = false;
		       		$('#printList').html(tableList).show();
					$('#add_item_form').hide();
		      }
		});

	});
	
	window.printReceipt = function(value){
		
		var checkbox_name = $('input[name=printing_type]:checked').val();
		
		var $user_nickname = $('#user_nickname').val();
		open('POST', "{site_url}loading/printorder", {"printKey":value, "cashier_name":$user_nickname, 'keyList':'', 'discount_percent': 0, 'discount_type': ''}, '_blank');
		
		if( checkbox_name == 'kitchen' )
			printForKitchen(value);
		else
			printOrder(value, $user_nickname);
		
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
		      url: '{site_url}loading',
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
	
	// hide or show custom item
	$('#showCustom').click(function(){
		$('#inputName, #inputAmount').val('');
		$('#add_item_form').toggle(500);
		$('#addonList, #printList').hide();
	}).trigger('click');
	
	
	// for add more custom item
	$('#addCustom').click(function(){
		
		check = false;
		
		name = $('#inputName').val();
		
		amount = $('#inputAmount').val();
		amount = parseFloat(amount);
		
		if(amount>0){
			if( name.length < 2 ){
				name = "Custom";
			}
			
			check = true;
		}else{
			alert("Amount is invalid");
			$('#inputAmount').val('');
		}	
		
		if( check ){
			var code = 9 + Math.floor(Math.random() * 9999);
			currentElement = "Xtra"+code+": "+name+": "+amount+": #42f4f1___custom";
			addInCart(currentElement);
			
			$('#showCustom').click();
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
		table_name = "";
		addon_key = 0;
		
		// open table
		$('#addTable').html('Add');
		status_of_add_table_button = true;
		
		var submit_type = '';
		package_input = '';
		
		$('input[name=print_to_kitchen]').eq(0).prop( "checked", true );
	};

	window.addItemToCart = function(element){
		attr = $(element).attr("ref");
		currentElement = attr;
		
		if(qualitySet > 0){
			quantity_number = qualitySet;
			qualitySet = 0;
		}	
		addItem(currentElement,quantity_number);
		quantity_number = 0;
		
		$("#closeButton").click();
		showCart();
	}
	
	window.addItem = function (item, quantity){

		for( i = 0; i<cartLength; i++){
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
					// checkOutButton();
				}
				break;
			}
		}
	};
	
	window.updateCart = function(item, quanlity){
		for(var i = 0; i<cartLength; i++){
			code_from_cart = cart_key[i].split(note_delimiter);
			code_from_cart = code_from_cart[0].split(':');
			
			code_from_item = item.split(note_delimiter);
			code_from_item = code_from_item[0].split(':');
			
			if( code_from_cart[0] == code_from_item[0] && code_from_cart[1] == code_from_item[1] ){
					
				if( quanlity < 1 ){
					// delete
					cart_value.splice(i,1);
					cart_key.splice(i,1);
					cartLength -=1;
					// checkOutButton();
				}else{
					// update
					cart_value[i] = parseInt(quanlity);
					cart_key[i] = item;
					break;	
				}
			}
		};
		showCart();
	}
	
	window.showCart = function(){
		str = "";
		
		var $color = "#FFFACD";
		
		var car_display = (cartLength>0)?'('+cartLength+')':'';
		$('#number-item').text(car_display);
		
		var total = 0;

		for(i=0; i<cartLength; i++){
			item = cart_key[i].split(note_delimiter);
			
			note = '';
			
			noteColor = '';
			if(item[1]){
				note = item[1];
				noteColor = "<b>***&nbsp;</b>";
			}
			aKey = cart_key[i].split(": ");
			
			$color = ( $color=="#E0FFFF" )?"#FFFACD":"#E0FFFF";
			
			total += parseFloat(aKey[2]) * parseInt(cart_value[i]);
			
			if( documentSize < ipad_size ){
				str += 	"<li class='list-group-item ' style='padding:18px;color:red,font-size:1.2em;background-color:"+$color+"' ><span class='badge' style='font-size:1em;' onclick='itemTool(\"delete\",\""+item[0]+"\",0)' >"+cart_value[i]+" x $"+aKey[2]+"&nbsp;<span class='glyphicon glyphicon-trash showhand' ></span></span><a style='font-size:1.3em;' href='#' onclick='showTool(\""+item[0]+"\",\""+note+"\",\""+aKey[1]+"\")'>"+(i+1)+"."+noteColor+aKey[1]+"</a></li>";		
			}else{
				str += 	"<li class='list-group-item ' style='padding:18px;color:red,font-size:1.2em;background-color:"+$color+"'><span class='badge' style='font-size:1em;'>"+cart_value[i]+" x $"+aKey[2]+"<div style='padding-top:5px;'><span class='glyphicon glyphicon-minus showhand' onclick='itemTool(\"minus\",\""+item[0]+"\","+cart_value[i]+")' >&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-trash showhand' onclick='itemTool(\"delete\",\""+item[0]+"\",0)'>&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-plus showhand' onclick='itemTool(\"plus\",\""+item[0]+"\","+cart_value[i]+")'></span></div></span><a style='font-size:1.3em;' href='#' onclick='showTool(\""+item[0]+"\",\""+note+"\",\""+aKey[1]+"\")'>"+(i+1)+"."+noteColor+aKey[1]+"</a></li>";	
			}
			
			
		}
		
		if(total > 2){
			total += total * {tax};
			total = total.toFixed(2);
			str = 	"<li class='list-group-item ' style='color:red,font-size:1.2em;background-color:white;font-weight:bolder'>Subtal + Tax :   <span style='color:red'>$"+total+"</span></li>" + str;	
		}
		
		$("#cartID").html(str);
		on_off_submit();
		
	};
	
	// delete item
	window.delete_item = function(){
		item = currentElement + note_delimiter + note;
		$('.cancelItem').click();
		updateCart(item, 0);
	};
	
	var avoid_list = new Array('Add','No','Less','Steam','1','2','3','4','5', '$0.50', '$1.00', '$2.00', '$3.00', '$4.00', '$5.00', '$6.00');
	
	var quanlity_list = new Array( '$0.50', '$1.00', '$2.00', '$3.00', '$4.00', '$5.00', '$6.00');
	
	var inList = false;
	
	window.deleteLastNote = function(){
		note = $('#item_note').val();
		newList = note.split(",");
		newList.pop();
		$('#item_note').val(newList.join());
	}
	
	window.addNote = function( noteElement, contain_add ){
		
		note = $(noteElement).val();
		
		if(note.length < 1)
			if( quanlity_list.indexOf(contain_add) > -1 )
				$(noteElement).val('Add ' + contain_add +":");
			else
				$(noteElement).val(contain_add);
		else{
			
			if(inList){
				inList = false;
			}else{
				note = note + ',';
			}
			
			if( quanlity_list.indexOf(contain_add) > -1 )
				$(noteElement).val(note + ' Add ' + contain_add +":");
			else
				$(noteElement).val(note + ' ' + contain_add);
		}	
		
		if( avoid_list.indexOf(contain_add) > -1 || contain_add== ',')
			inList = true;
		
	}
	
	$("#add_stuff button").click(function(){
		contain = $(this).text();
		addNote('#item_note', contain);
	})
	
	window.show_hide_button = function(element, button_class_list_hide, button_class_list_copy ){
		$content = $(element).next().show().html();
		$(element).next().hide();
		$(button_class_list_copy).html( $content );
	}
	
	window.writeContent = function(element){
		addNote('#item_note', $(element).text());
	}
	
	// save item from cart order
	$(".saveItem").click(function(){
		
		var local_price = 0;
		
		quanlity = parseInt($('#add_quanlity').val());
		
		//$('#item_note').val().replace(/\r\n|\r|\n/g," ");
		
		note = $('#item_note').val();
		
		var priceDetail;
		var titleDetail;
		var code;
		var newElement;
		
		// get item name
		var current_elementLocal = currentElement.split(":");
		elementName = current_elementLocal[1];
		
		if($("#checkedTime").prop( "checked" )){
			$("#checkedTime").prop("checked", false);
			var item_price = $item_change_list[current_elementLocal[0]];
			if (typeof item_price != 'undefined'){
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
				//alert('sorry')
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
						titleDetail = 'Add ' + partDetail[1].trim()+ ' for('+ elementName + ')';
						
						// add to cart
						code = 9 + Math.floor(Math.random() * 9999);
						newElement = "Xtra"+code+": "+titleDetail+": "+priceDetail+": #42f4f1___customNote";
						addItem(newElement, 1);
					}
				}
			}
			
		}
		
		note = note.replace(/:/g, "-");
		
		item = currentElement + note_delimiter + note;
		
		updateCart(item, quanlity);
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
	
	window.itemTool = function(type, element, value){
		switch(type){
			case 'plus':
					updateCart(element, value + 1);
				break;
			case 'minus':
					updateCart(element, value - 1);
				break;
			case 'delete':
					updateCart(element, 0);
				break;		
		}
	}
	
	window.showTool = function(element, note, itemName){
		//$(element).next().show(500);
		 
		currentElement = element;
		current_quanlity = getItemValue(currentElement, note);

		/*
		var i = 1;
		var add_quanlity = "<option value=0>Delete</option>";
		
		for(; i < 11; i++){
			if(current_quanlity==i){
				add_quanlity += "<option value="+i+" selected>"+i+"</option>";
			}else{
				add_quanlity += "<option value="+i+" >"+i+"</option>";
			}
		}
		*/
		
		$("#add_quanlity").val(current_quanlity);
		
		//$('#add_quanlity').html(add_quanlity);
		
		$('#item_note').val(note);
		$('.modal-title2').html("<b>"+itemName+"</b>");
		
		$("#myModal2").modal();
	}
	
	window.getItemValue = function(item, note){
		for(i=0; i<cartLength; i++){
			code_from_cart = cart_key[i].split(note_delimiter);
			code_from_item = item.split(note_delimiter);
			
			if( code_from_cart[0] == code_from_item[0] ){
				return cart_value[i];
			}	
		}
		
		return 0;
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

	$(".default").css("font-size","1.2em").addClass("text-primary");
	
	
	// get table
	$("#getTable").click(function(){
		if(cartLength < 1){
			displayModal("<span style='color:red'>Notice</span>", "<h3>Please add at least 1 item before submitting !!!</h3>");
			return;
		}
		
		$listString = '<h4><u>Please review the order before continuing (<span style="color:blue">';
		if( cartLength == 1)
			$listString += cartLength + ' item ';
		else
			$listString += cartLength + ' items ';
		
		$listString += '</span>)</u></h4>';	
		
		for(i=0; i < cartLength; i++){
			parts = cart_key[i].split(':');
			$listString += '<b><span style="color:red;font-size:1.4em;">('+cart_value[i]+')</span>&nbsp;'+parts[1]+'</b><br>';
		}
		
		$('#itemListShow').html($listString);
		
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
	            url: '{site_url}loading',
	            data: {'type':'loading_exist_table'},
	            success: function (dataList) {
	            		// unecheck 3 radio
						$('input[name=dineOrTogo]').prop('checked', false);
	            	
						var i = 0;
						<?php foreach($table_name_list as $item): ?>
							var tempString = '*'+'<?=$item; ?>'+'*';
							var checked = '';
							var next_line = '';
														
							if( dataList.indexOf(tempString) < 0 ){								
								checked = (++i == 1)?"checked":'';
								next_line = ( i%7 == 0 )?"<br/>":'';
								table_option += '<input '+checked+' type="radio" name="table_number" id="number_<?php echo $item; ?>" value="<?php echo $item; ?>"/><label for="number_<?php echo $item; ?>">&nbsp;<?php echo (  strlen($item) < 2)? '0'.$item:$item; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>'+next_line;
							};
						<?php endforeach; ?>
						
						table_option += '<br><input type="radio" name="table_number" id="new_table" value="100">&nbsp;Create a Table &nbsp;<input type="text" id="new_table_input" onkeyup="addNewTable(this)"/>'
						$("#target_table_number").html(table_option);
						
												
						$("#myModalType").modal();
	            },
	            error: function (err) {
					// alert(err)
				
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
						$('.select2way input[name=target_customer_name]').next().html('<b style="color:red">Invalid Name or Phone Number</b>');
						return;
					}else
						$('.select2way input[name=target_customer_name]').next().html('');
					
					valid_selected = name;
					
					package_input = 'togo--'+name;
					
					$.post("{site_url}loading",{ 'type': "togo_name_list", 'newName': name},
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
		
		$.ajax({
	      url: '{site_url}loading',
	      type: 'post',
	      data: {'type':'save_cart', 'cart_key': cart_key, 'cart_value': cart_value, 'addon':addon_key, 'note_delimiter':note_delimiter, 'package_input':package_input, 'print_to_kit':$print_to_kitchen, 'user_nickname': user_nickname },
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
								<?php if($barcode_config):?>
									$.post("{site_url}barcode/postcode",{barcode: data},
									function(datas, status){
										console.log('create bar_code successful');
									});
								<?php endif;?>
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
								parent.showCashierPage(data);
							}
						}
	      		
	      		$("#loadingSpin").hide();
				$("#getTable").show();
	      		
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
		      url: '{site_url}mytable',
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
            url: '{site_url}loading',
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
				//window.location.assign("{site_url}waiter");
				location.reload();
			}else if( h == 15 && m > 0 && m < 30){
				$("#alert_refesh").show();
				//auto refresh
				if( cartLength  < 1 ){
					//window.location.assign("{site_url}waiter");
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
			url: '{site_url}loading',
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
		$('#allTop div.cashier_link').html('<span style="font-weight: bolder;"><a href="{site_url}server"><img src="{assets}images/new_image.png" style="height:30px;"/>New Look</a> </span>');
	}

	on_off_submit();
	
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
	
	window.printOrder = function(key, cashier_name){
		open('POST', "{site_url}loading/printorder", {"printKey":key, "cashier_name": cashier_name, 'keyList':'', 'discount_percent': 0, 'discount_type': ''}, '_blank');	
	};
	
	// print kitchen ticket
	window.printForKitchen = function(key){
		open('POST', "{site_url}loading/printkitchen_ticket", {"printKey":key}, '_blank');
	};
	
});
// end main function 


</script>