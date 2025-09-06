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
	
	.number_text{
		color: yellow;
    	text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;
    	padding: 7px;
    	font-size:1.3em;
	}
	
	.number_text_bg{
		background-color: pink;
		
	}
	.cart_input{width:20px;height:20px;display:none;}
	#extra_note{display:none;}
	.menu_button{width:33%;background: ;font-size:.9em;color:red;font-weight:bolder;}
	.cartalog_item{height:43px;}
</style>

<div id="togo_list_name"></div>

<div style="display:none">{table_name_list}</div>

<div id="item_list_number" style="display: none">
	<span id="id_list_number">
	<b style="font-size:1.3em">Qty:&nbsp;</b>
	<?php
		$n = 10;
		for($i=1; $i <= $n; $i++){
			echo "<span class='number_text hand' onClick='setQuantity(this,{$i})'>".$i."</span>";
		}
	?>
	</span>
</div>
<div class="mainPage" id="allTop" >
	<?php if(!$kitchen_pos):?>
	<div style="font-weight: bolder;color:red;font-size:0.9em;font-style:italic;display: none;" id="alert_refesh">
		<div style="padding-top:10px;">Please Click 
			<a href="{site_url}waiter" style="color:blue">here</a> to change to Dinner menu
		</div>
	</div>
</div>
	<?php endif;?>
	
<div align="right" class="showTablePage">
	<br><br><br><br>	
	<button type="button" class="btn btn-primary orderPage">Return</button>
	<a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>
</div>

<div id="myTablePage" class="showTablePage"></div>

<div style="display:none;">
	<div id="printBill">
		<div align="center">{restaurant_info}</div>
		<hr>
		<div>Cashier: {username}</div>
		<div><?php echo date("m-d-Y H:i:s")?></div>
		<hr>
		<div id="printBody">123</div>
	</div>
</div>

<style>
	.fl{float:left}	
	#menu_board a{height:60px;font-weight:bolder;font-size:1.2em;width:32%;}
	
	#cart_bar a{height:38px;font-weight:bolder;font-size:1.2em;width:38%;}
</style>

<!-- MAIN PAGE -->
<div class="mainPage" style="padding:1px;">
	<div class="row">
			
			<!-- start menu -->
			<div class="col-xs-12">
				
				<div id="menu_board" >
					<a class="btn btn-primary" id="mytable" style="padding-top:15px;">My Table</a>
					<a class="btn btn-primary" id="review_order">Review<br> Order</a>
					<a class="btn btn-primary getTable" style="padding-top:15px;width:33%;">Submit &nbsp;<span class="number-item" style="font-weight: bolder;color:yellow;"></span></a>
					<br clear="both"/>
				</div>

				<div id="cart_bar" style="display:none;">
					<a class="btn btn-primary back_to_main" style="width:20%">
						<img style="width:30px;height:20px;" src="{assets}images/section/left-arrow.png" />
					</a>
					<a class="btn btn-primary" id="showMoreAdd">Func</a>
					<a class="btn btn-primary getTable">Submit <span class="number-item" style="font-weight: bolder;color:yellow;"></span></a>
					
					<button type="button" class='icon-spinner icon-spin icon-large pull-right' id="loadingSpin" style="display:none;"></button>
					<br clear="both"/>
					
				</div>	

				<!-- List categories -->
				<div id="listCategory">
					
						<!-- search 1  -->
					<div id="search_form">
						<div class="" style="margin-top:5px;">
							<span style="font-size:1.4em;"><input type="text" id="search_input" placeholder="Input food name" style="width:54%;">
							</span>
							<span>
								<button style="font-size:1.3em;height:1.8em;margin-bottom:8px;" class="btn btn-danger" id="search_button">&nbsp;Add&nbsp;</button>
							</span>
							<span>
								<button style="font-size:1.3em;height:1.8em;margin-bottom:8px;" class="btn btn-success" onclick="note_for_last_item()">Note</button>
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
								foreach( $categories as $key=>$element ){
									$value = $element[0];
									if(  count( explode(" ", $value ) )> 2){
										$pos = strripos($value, ' ');
										// $value = substr_replace($value, "<br>", $pos, 0);
										$value = ucfirst($value);
									}
									if($break++%4==0)
										echo "<div class='row'></div>";
									
									echo '<a href="#" ref="sub'.$key.'" alt="'.$element[2].'">
											<div class="btn btn-'.$bgArray[$i].' col-xs-6 cartalog_item" style="margin-bottom:2px;">
												<div style="padding-top:2px;font-size:1.17em;text-align:left" class="">'.($count++).'. '.$value.'</div>
											</div>
										</a>';
									$i = ($i > $n)? 0: $i + 1;
								}	
							}						
							echo '	<div class="btn btn-success col-xs-3 cartalog_item" id="plusItem">
										<div style="padding-top:2px;font-size:1.17em;text-align:left" class="" >Custom</div>
									</div>
									<div class="btn btn-danger col-xs-3 cartalog_item" onclick="minusItem()">
										<div style="padding-top:2px;font-size:1.17em;text-align:left" class="" >Delete</div>
									</div>
							';
						?>
						</div>
						
						<div style="display: none;">
						<?php
			
							if( $root_xml && $categories && is_array($categories) ){
								
								foreach( $categories as $subKey=>$subValue ){
									$kind = $subValue[1];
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
											
											$menu = '';
											if($ipad_menu_dropdown){
												for($i=1; $i<11; $i++){
													$menu.= '<a href="#" onclick="addQuality(this)">'.$i.'</a>';
												}
											}
											$temp_price = floatval($item["price"]) > 0.1? "$".number_format(floatval($item["price"]),2):"";
											
											echo '<span class="dropdown"><span class="dropbtn"><a href="#" onclick="addItemToCart(this)" ref="'.$item['code'].": ".$item['name'].": ".$item['price'].": ".$item['color'].'___'.$kind.'"><div class="bg-'.$bg.' col-xs-9 item_button" style="width:150px;;margin-bottom:2px;margin-top:2px;height:35px;"><div style="font-weight:bold;font-size:.9em;color:'.$color.'" class="common2" align="left">'.($show_number).'.&nbsp;'.$table_name.'</div></div></a></span>
											<span class="dropdown-content" style="left:0;">'.$menu.'</span></span>											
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
				<!-- Extra NOTE -->
				<div id="extra_note">
				<hr>				
					<h3>
						<span style="font-size:1.2em">Add Notes</span>
						&nbsp;
						&nbsp;
						<a class='btn btn-danger' style="font-size:0.8em;" id="submit_extra_note">Submit</a>
						&nbsp;
						<a class='btn btn-danger' style="font-size:0.8em;" id="clear_note">Clear Note</a>
						

					</h3>
										
					<div style="background-color:#c8ebf7">
						<div id="note_list">
								<?php

									if( isset($note_list) && is_array($note_list) && count($note_list) > 0){
										$colour = "primary";
										foreach($note_list as $note){
											
											if( is_array($note['stuff']) && count($note['stuff']) > 0 ){
												echo "<span class='{$note["code"]} note_list'><a class='btn btn-{$colour}' onclick='show_hide_button(this, `.button_list`, `#button_note_list_place` )'>{$note['title']}</a>&nbsp;&nbsp;<span class='button_list' style='display:none'>";	
												
												foreach( $note['stuff'] as $note_list ){
													if( $note_list["price"] == "0.00" ){
														$price = " ";
													}else{
														$price = " Add $".$note_list["price"].": ";
													}

													echo "<button onclick='writeNoteContent(this)' style='font-size:1.1em;margin-top:15px;'>".$price.trim($note_list["name"])." </button>&nbsp;&nbsp;";
												}
												echo "</span></span>";
											}                         
										}

										echo '<div><div id="button_note_list_place">&nbsp;</div></div>';
									}
								?>

							</div>	
					</div>
				</div>
				
				<!-- END Extra NOTE -->
				
				
				<!-- cart order -->
			<div class="col-xs-12">
				<div id="checkOutPage" style="display:none;">
					<div style="overflow:auto;" id="cart-table">		

						
						
						<div class="form-inline add_more_feature" style="display:none;" id="extra_more_feature">
						 
							<div style="padding-top:1px;margin-bottom:15px;" align="right">
								<?php if(!$kitchen_pos):?>	
								<span style="display:none;cursor: hand;cursor: pointer;" class="add_more_feature">
									<input type="radio" name="print_to_kitchen" value="print" id="print_to_kit" checked="checked"/>
									<label for="print_to_kit" style="cursor: hand;cursor: pointer;"><b>Print</b></label>&nbsp;&nbsp;
									<input type="radio" name="print_to_kitchen" value="no_print" id="no_print_to_kit"/>
									<label for="no_print_to_kit" style="cursor: hand;cursor: pointer;"><b>No Print to Kitchen</b></label>&nbsp;&nbsp;&nbsp;&nbsp;
								</span>
								<?php endif;?>
								

								<!--button type="button" class="btn btn-danger add_more_feature" id="holdOrder" style="display:none;">Hold</button>
								
								<button type="button" class="btn btn-danger add_more_feature" id="openHolder" style="display:none;">Open Holder</button-->
								
								<?php if(!$kitchen_pos):?>
								<span id="showPrintReceipt_span"><button type="button" class="btn btn-danger add_more_feature" id="showPrintReceipt" style="display:none;">Print</button></span>
								
								<button type="button" class="btn btn-danger add_more_feature" id="showAddon" style="display:none;">Add on</button>
								<?php endif;?>
								
								<div id="addonList" class="selectionList" style="display:none;margin-top:15px;"></div>
								
								<div id="printList" class="selectionList" style="display:none;margin-top:15px;"></div>
								
								<div id="holderList" class="selectionList" style="display:none;margin-top:15px;"></div>
								</div>							
							
						</div>

						<div style="overflow:auto;" id="cart-table">						
							<ul id="cartID" class="list-group"></ul>						
							
							
							<div id="cart_temp">
								<ul class="list-group"></ul>
							</div>
						</div>	
					</div>
					
					
				
				</div>
				
				
				<div style="background-color:#abdcf5;padding-left:20px;">
					<div id="note_detail_title"></div>			
				</div>



			</div>
			<!-- end cart order -->

			</div>
			<!-- end menu -->
	</div>
</div>

<h4 style="background-color:grey;color:white;bottom:-15px;width:97%;" id="notification"></h4>

<!-- END MAIN PAGE -->

<!-- EXTENDED PAGE -->


	
<!-- END EXTENDED PAGE -->

<!-- Modal Custom item -->
<div class="modal fade" id="myModalCustom" role="dialog">
	    <div class="modal-dialog modal-lg" id="common-modal">
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title-custom">Custom an Item</h4>
	        </div>
	        <div class="modal-body modal-body-custom">
				<div class="form-inline">
					
					<div class="form-group">
						<div class="input-group">
							<input type="text" class="form-control" id="inputName" style="height:35px;width:180px; font-size:1.1em;" placeholder="Name of new item">
							<div class="input-group-addon">$</div>
							<input type="number" min=0 class="form-control" id="inputAmount" onkeyup="inputAmount(this, event)" placeholder="Amount" style="height: 35px;width:120px; font-size:1.1em;" >
						</div>					
					</div>
				</div>									

			</div>
			
	        <div class="modal-footer">
	        	
	          	<button type="button" class="btn btn-default" id="closeButtonCustom" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-info" id="addCustom" style="height: 35px;width:80px; font-size:1.1em;margin-left:5px;">Submit</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>
<!-- END MODAL Custom item-->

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
          
		  <!--button type="button" class="cancelItem" style="float:right;padding:5px;font-size:1.2em;;" data-dismiss="modal">X</button-->
		  
		  
		  <button type="button" class="btn btn-danger saveItem" style="float:right;padding:5px;font-size:1.2em;font-weight:bold;" data-dismiss="modal">Save</button>
		  <button type="button" class="btn btn-info cancelItem" style="float:right;padding:5px;font-size:1.2em;font-weight:bold;margin-right:5px;" data-dismiss="modal">Cancel</button>&nbsp;
		  <h3 class="modal-title modal-title2">Add "" item to Order?</h3>
          <hr>
          <div style="margin-top:8px;padding-bottom:8px;">
          	<span class="pull-left" style="font-size:1.1em;">
          		<b>Quantity</b>&nbsp;&nbsp;
           		<!-- select id="add_quanlity" ></select-->
           		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           		<button type="button" class="btn btn-default"  id="decrement">
           			<span class="glyphicon glyphicon-arrow-down" aria-hidden="true"></span>
           		</button>
           		&nbsp;
           		<input type="text" style="width:32px; height:25px;font-size:1.3em;" id="add_quanlity"/>
           		&nbsp;
           		<button type="button" class="btn btn-default" id="increment">
           			<span class="glyphicon glyphicon-arrow-up" aria-hidden="true"></span>
           		</button>
				
          	</span>
          </div>
		  		<br clear="both">  
		  <!--  Note Stuff -->
          <div id="add_stuff">				
				
				<div style="margin-top:5px;margin-bottom:15px;">						
					<button>$0.50</button>&nbsp;
					<button>$3.00</button>&nbsp;
					<button>$4.00</button>&nbsp;
					| &nbsp;
					<input type="number" style="width:50px;font-weight:bold;" maxlength="4" placeholder="$" step="0.5" id="add_more_money" />
					<a href="javascript:void(0)" onclick="moreVal('add_more_money')" class="btn btn-primary">Add</a>&nbsp;


					
				</div>				
				
				<div id="button_list_add">

              <?php if( isset($food_list) && !empty($food_list) && count($food_list) > 0):?>
              	<?php 
					$colour = "primary";
					for($i=0; $i < count($food_list); $i++){
						if(strpos( $food_list[$i], '--')){
							if( $i != 0)
								echo "</span></span>";
							$new_content = '123'.$food_list[$i];
							$parts = explode('--',$new_content);
							
							//$colour = ( $colour == "primary" )?"success": "primary";
							
							echo "<span><a class='btn btn-{$colour}' onclick='show_hide_button(this, `.button_list`, `#button_list_place` )' style='margin:1px;padding:4px;'>{$parts[1]}</a>&nbsp;<span class='button_list' style='display:none'>";							
							$i++;
						}
						
						if( $i < count($food_list) ){
							echo "<button onclick='writeContent(this)' style='font-size:1.1em;margin-top:8px;'> ".trim($food_list[$i])." </button>&nbsp;";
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
						<button class="btn btn-danger" style="border: 2px solid #4CAF50;">Togo</button>
						
					</div>
					<div style="float:right;" >
						<a href="javascript:deleteLastNote()" class="btn btn-danger" role="button">Delete last note</a>
					</div>
					<div style="clear: both;"></div>
				
					<hr>
					<input type="checkbox" id="checkedTime"/>
					<label for="checkedTime">
						<?php 	echo ($eating_time=="dinner")?"Lunch":"Dinner";	?>
						&nbsp;Portion
					</label>
					
					
				</div>
          </div>
          <!-- End Note -->
           
          <textarea class="form-control" rows="3" id="item_note" style="margin-top:4px;" placeholder="Take a note here"></textarea>

		  <button type="button" class="btn btn-danger saveItem" style="margin:5px;float:right;padding:5px;font-size:1.2em;font-weight:bold;" data-dismiss="modal">Save</button>
          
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

<!-- FOR side menu ENTRY SECTION -->
<div class="entry_section hidden">
        <p style="margin:5px 0 10px 0"><b>Server Section</b></p>

        <ul>
            <li>
                <span>
                    <img src="{assets}images/avatar.jpg"
                        style="border-radius:50px;width:35px;padding-bottom: 10px;padding-right: 5px; " />
                </span>
                <span style="font-weight: bolder;font-size: 1.3em;">
                    {username}
                </span>   
            </li>                        
            <?php if($counting_turn):?>
                    <li><a href="javascript:void(0)" id="countTurn">Count Turn</li>
            <?php endif; ?>
            
			<li><a href="{site_url}waiter">Refesh</a></li>
			
			<li><a href="javascript:void(0)" class="showMorePrint">Instant Print</a></li>
			
			<li><a href="javascript:void(0)" class="cleanOrder">Clean Order</a></li>
			
            <li><a href="login" title="Log Out" alt="Log Out">
                <span class="glyphicon glyphicon-log-out" style="font-size:1.1em"></span>&nbsp; Log Out</a>
            </li>
            
        </ul>            
</div>

<!-- END FOR side menu ENTRY SECTION -->


<script src="{assets}js/jquery.print.min.js"></script>
<script>

site_url = "{site_url}";
assets = "{assets}";



$eating_time = "{eating_time}";
$item_change_list = {item_change_list};

var availableTags = [{multitags}];
var togoTags = '{togo_list_name}';

var $ipad_menu_dropdown = {ipad_menu_dropdown};

var note_extra_list = []

$waiter_alert = '';
<?php if($waiter_alert): ?>
	$waiter_alert = true;
<?php endif; ?>

$table_name_list = [];
<?php foreach($table_name_list as $item): ?>
	$table_name_list.push('<?=$item?>');
<?php endforeach; ?>

$delivery_option = false;
<?php if($waiter_alert): ?>
	$delivery_option = true;
<?php endif; ?>

$barcode_config = false;
<?php if($barcode_config):?>
	$barcode_config = true;
<?php endif; ?>

$kitchen_show = false;
<?php if($kitchen_show):?>
	$kitchen_show = true;
<?php endif;?>

$kitchen_pos = false;
<?php if($kitchen_pos):?>
	$kitchen_pos = true;
<?php endif;?>

$tax = {tax};



$(function(){
	$.getScript( assets + "js/functions/waiter_mobi.js", function( data, textStatus, jqxhr ) {
		// success
	});

	// add to side menu
    $("#sidemenu_entry_section").html($('.entry_section').html())

	// hide old design at cashier
    if (self != top){
        $("#allTop").hide()
        $("#sidemenuId").hide()        
    }
});

// end main function 


</script> 