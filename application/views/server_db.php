<style type="text/css">
    
    ul.dropdown-menu{background-color:#af0e0e}
    ul.dropdown-menu li{border: 1px solid #ffffff;margin-bottom: 1px;}
    ul.dropdown-menu li a{color:#ffffff;font-style:italic;font-size:1.15em;}
    a:hover {
        background-color: yellow;
    }

    .discount_price{background-color:#d9d2d2;width:25px;float:left;font-size:0.9em;font-weight:bolder;}
    #search_form{margin-bottom:10px;}
    .discount_item{padding-top:5px;color:red;}
    .discount_item a{display: inline;cursor:hand;cursor:pointer;}
    .sub_label{font-weight:bold;font-size:1.3em;}

</style>

<script type="text/javascript">
    $(document).ready(function(){
        $(".dropdown, .btn-group").hover(function(){            
            // var dropdownMenu = $(this).children(".dropdown-menu");
            // if(dropdownMenu.is(":visible")){
            //     dropdownMenu.parent().toggleClass("open");
            // }            
        });

    });     
</script>

<script src="{assets}js/dexie.js"></script>

<script>
    
      // Define your database
          //
          var db = new Dexie("db_res");
          db.version(1).stores({              
              orders: '++orderID, time, print_to_kitchen, type, table_info, service_charge, discount, discount_type',
              items: '++itemID, time, code, name, price, color, group, quantity, quantity_pay, quantity_credit, quantity_cash, status, note, note_list, discount_type, discount_value, discount_quantity',
              stuff: 'stuffID, exist_table_list'
          });

          var table_exist_list = []
          var table_list = [{tableList}];
          
</script>

<link rel="stylesheet" href="{assets}css/server.css">

<div class="mainPage" id="allTop" style="margin-top:5px;">       
    <div style="font-weight: bolder;color:red;font-size:1.5em;font-style:italic;display: none;" id="alert_refesh">
        <div style="padding-top:10px;">Please Click
            <a href="{site_url}waiter" style="color:blue">here</a> to change to Dinner menu
        </div>
    </div>
</div>

<div align="left" class="showTablePage">
    <br><br><br><br>    
    <a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>
    <button type="button" class="btn btn-primary orderPage">Return</button>
</div>

<div id="myTablePage" class="showTablePage"></div>

<div style="display:none;">
    <div id="printBill">
        <div align="center">{restaurant_info}</div>
        <hr>
        <div>Cashier: {username}</div>
        <div><?php echo date("m-d-Y H:i:s")?></div>
        <hr>
        <div id="printBody"></div>
    </div>
</div>

<!-- MAIN PAGE -->
<div class="mainPage" style="padding:1px;" id="full_page">
        <div class="row">

        <!-- start menu catelories-->
        <div class="col-sm-3">

            <!-- List categories -->
            <div id="listCategory">

                <h3 class="well well-sm" style="background-color:#af0e0e" align="center">
                    <span class="pull-center common" style="font-weight: bolder;">Categories</span>
                </h3>                

                <div id="category">
                    <div class="row" style="padding-left:13px;">
                        <?php
							$bgArray = array(
								// 'success', 
								'info', 								
								'warning',
								// 'primary',
								
								// 'secondary',
								// 'danger',
								
							);
							
							$i = 0;	// iterater for color list
							$n = count($bgArray) -2;
							
							if( $categories && is_array($categories)){
								$count = 1;
								$break = 0;
								$array_pass = ['rice vermicelli', 'drunken noodle','crispy noodle'];
								
								foreach( $categories as $key=>$element ){
									$value = $element[0];									
									if(  count( explode(" ", $value ) ) > 3){
										$pos = strripos($value, ' ');
										$value = substr_replace($value, "<br>", $pos, 0);
										$value = ucfirst($value);
									}else if( in_array( strtolower($value), $array_pass) ){
										$pos = strpos($value, ' ');
										$value = substr_replace($value, "<br>", $pos, 0);
										$value = ucfirst($value);	
										
									}
									if($break++%4==0)
										echo "<div class='row'></div>";
									
                                    echo '<a href="#" ref="sub'.$key.'" alt="'.$element[2].'">
                                        <div class="btn btn-'.$bgArray[$i].' col-sm-5 categories_button" style="color:#586163;font-size:1.15em;height:52px;">
                                            <div style="padding-top:3px;font-weight:bold;" class="common22"><span>'.($count++).'. '.$value.'</span></div>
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
									$group = ( $subValue[1] )?"___".$subValue[1]:"";
									
									echo '<div id="sub'.$subKey.'" class="row">';
									
									foreach( $root_xml->children() as $item ){
										if( $subKey == $item['category'] ){
											
											$table_name = str_replace(array("Vietnamese","Spring Roll","spring Roll","shrimp","Pork Meatball","Lemon Grass","Grilled","Vn"), array("VN","S/Roll","S/Roll","Shrimp","MeatBall","","","VN"), $item['name']);
											
											$color = "";
											$bg = "s btn-third";
											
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
                                            
                                            $cutting_num = 22;
											if( strlen($table_name) > $cutting_num ){
												$table_name = substr($table_name,0, $cutting_num).'..';
											}
											
											$temp_sub_menu = "";
											if( filter_var( $item['submenu'], FILTER_VALIDATE_BOOLEAN)){
												$array_temp = [];
												$iCount = count($extra_sub_list);
												foreach($extra_sub_list as $n=>$key){
													$array_temp[] = array( "name"=>$key, "value"=>(string)$item["{$key}"] );
												}
												$temp_sub_menu = json_encode($array_temp);
											}	
                                            
                                            $temp_price = floatval($item["price"]) > 0.1? "$".number_format(floatval($item["price"]),2):"";

											echo "<a href='#' onclick='addItemToCart(this)' ref='".$item["code"].': '.$item["name"].': '.$item["price"].': '.$item["color"].$group."' 
											ref2='".$temp_sub_menu."' ><div class='bg-".$bg." col-sm-5 item_button' style='margin:4px;padding:5px;width:32%;'><div style='margin:5px;font-weight:bold;font-size:1.1em;color:".$color."' class='common2' align='left'>".($count++).".&nbsp;".$table_name."</div><div style='color:grey' align='right'>{$temp_price}</div></div></a>";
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
        <!-- end menu catelories -->

        <!-- start subMenu -->

        <div class="col-sm-6" id="middle_menu">
            <h3 class="well well-sm" style="background-color:#af0e0e" align="center">
                <span class="pull-center common" id="submenu1">Sub Menu</span>
                <span class="pull-center common" id="submenu2" style="display:none;"><button class="btn-primary">Return</button></span>
                <span class="pull-left common button_submit hand" id="mytable">My Table</span>
                <span class="pull-right">
                    <span style="font-weight: bolder;font-size: 0.8em;" class="common">
                        {waiter_name}
                    </span>
                    <span>
                        <img src="{assets}images/avatar.jpg"
                            style="border-radius:50px;width:35px;padding-bottom: 10px;padding-right: 5px; " />
                    </span>
                    
                </span>    
            </h3>

            <!-- search 1  -->
            <div id="search_form">                
                <span style="font-size:1.3em;">
                    <input type="text" id="search_input" placeholder="Input food name" style="width:35%;"/>
                    <button class="btn btn-danger" id="search_button" style="width:10%;">Add Item</button>
                </span>    
            </div>
            <!-- end search -->

            <div class="form-inline" id="submenu">

            </div>
            <br clear="both">            
            <div id="inner_sub">
                
                <div></div>            
            </div>
        </div>

        <!--end subMenu -->

        <!-- cart order -->
        <div class="col-sm-3">
            <div id="checkOutPage">

                <h3 class="well well-sm" style="background-color:#af0e0e" align="center">
                    <span class="pull-center common">Cart</span>
                    <span class="pull-left">
                        <ul class="nav nav-tabs" style="text-align: right">
                            <li class="dropdown" id="dropdownMainLi">
                                <a class="dropdown-toggle fas fa-ellipsis-v" data-toggle="dropdown" href="#"
                                    style="padding: 0px;color:#ffffff;line-height:1.2">                                       
                                    <span class = "caret"></span>
                                </a>

                                <ul class="dropdown-menu">                                    
                                    <li><a class="common button_submit hand" id="showCustom">Create an Item</a></li>
                                    <li><a class="common button_submit hand" id="showKitchenPrint">Print to Kitchen</a></li>
                                    <li><a class="common button_submit hand" id="openTable">Open Table</a></li>                                    
                                    <li><a id="service_charge" style="display:none;"><span id="removeCharge" class="hide">Remove </span>Service Charge ({service_charge}%)</a></li>
                                    <li><a href="javascript:clearData()" id="cleaningData" style="display:none;">Clean Order</a></li>                                    
                                </ul>
                            </li>                
                        </ul>                            
                    </span>

                    <span class="pull-right common button_submit hand" id="getTable">Submit <span id="number-item"
                            style="font-weight: bolder;color:red;"></span> </span>

                    <button type="button" class='icon-spinner icon-spin icon-large pull-right' id="loadingSpin"
                        style="display:none;"></button>

                </h3>

                
                <div class="form-inline">
                    <div style="padding-top:1px;margin-bottom:15px;" align="right">
                        
                        <!-- SHOW PRINT TO KITCHEN OR NOT -->
                        
                        <div style="display:none;" class="menu_items hand" id="kitchenPrint">
                            <input type="radio" name="print_to_kitchen" value="print" id="print_to_kit"
                                checked="checked" />
                            <label for="print_to_kit" style="cursor: hand;cursor: pointer;"><b>Print</b></label>&nbsp;
                            <input type="radio" name="print_to_kitchen" value="no_print" id="no_print_to_kit" />
                            <label for="no_print_to_kit" style="cursor: hand;cursor: pointer;"><b>No Kitchen
                                    Print</b></label>&nbsp;
                        </div>                        
                        <!-- END SHOW PRINT TO KITCHEN OR NOT -->


                        <!-- <button type="button" class="btn btn-danger add_more_feature" id="openTable"
                            style="display:none;">Open Table</button> -->

                        <div id="openTableList" style="display:none;" class="menu_items"></div>

                        <div id="add_item_form" style="padding:5px 0px;display:none;border: 2px solid black;" class="menu_items" align="center">
                            <div class="form-inline">
                                <input type="text" class="form-control" id="inputName" placeholder="Name of new item"
                                    style="width:14em;">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-addon">$</div>
                                        <input type="number" class="form-control" id="inputAmount" placeholder="Amount"
                                            style="width:80px;" onkeydown="submitAmount(event)">
                                    </div>
                                </div>&nbsp;&nbsp;
                                <button type="button" class="btn btn-danger" id="addCustom">Add</button>
                            </div>
                        </div>

                        
                        <div id="discountForm" class="menu_items" align="left" style="padding-left:5px;display:none;border: 1px solid black;padding: 8px 8px 12px 7px;">
                            
                                <input type="radio" name="discount_option" value="percent" id="percent_discount" checked/>
                                <label for="percent_discount">Percent</label> &nbsp;
                                
                                <input type="radio" name="discount_option" value="dollar" id="dollar_discount"/>
                                <label for="dollar_discount">Dollar</label>
                                
                                
                                <div style="float:right">
                                    <div class="discount_price input-group-addon" style="display:none;padding: 6px 5px;" id="dollar_icon">$</div>                                    
                                    <div style="float:left;">
                                        <input type="number" class="form-control" id="discount_amount" placeholder="Amount" style="width:80px;height:26px;font-size:0.9em;font-weight:bold" min=0 max=100>
                                    </div>                                    
                                    <div class="discount_price input-group-addon" id="percent_icon" style="padding: 6px 5px;5px;">%</div>                                    
                                    &nbsp;&nbsp;
                                    <button class="btn btn-primary btn-sm" id="discount_submit">Save</button>                                    
                                    <button class="btn btn-primary btn-sm" id="discount_cancel">Cancel</button>
                                </div>
                        </div>

                    </div>
                </div>

                <div align="right" style="margin-bottom:5px;display:none" id="control_bar">
                    
                    <button class="btn btn-primary print_total" style="font-weight:bolder;font-size:1.1em;display:none;"></button> &nbsp; 
                    
                    <button class="btn btn-warning onOffPaymentbutton" style="font-weight:bolder;font-size:1.1em;display:none;" id="closePaymentWindow">Close</button>
                    <a href="javascript:clearData()" class="btn btn-danger onOffPaymentbutton" style="font-weight:bolder;font-size:1.1em">Clear</a>
                    <button class="btn btn-danger showMorePrint" style="font-weight:bolder;font-size:1.1em">Print</button>
                    <button class="btn btn-primary onOffPaymentbutton" id="doPaymentStep1" style="font-weight:bolder;font-size:1.1em;">Pay</button>        
                    <div style="padding:10px 0px;display:none" id="payment_option"> 
                        <span style="border:2px solid blue;padding:12px 2px;"> 						
                            <input type="radio" name="payment_option" checked="checked" value="credit" id="creditpayment"/>&nbsp;
                            <label for="creditpayment">Credit</label> &nbsp;&nbsp;                            
                            <input type="radio" name="payment_option" value="cash" id="cashpayment"/>&nbsp;
                            <label for="cashpayment">Cash</label>&nbsp;&nbsp;    

                            {add_more_service}

                            <a class="btn btn-primary btn-small" id="doPaymentStep2">Submit</a>
						</span>                                                
                    </div> 
                    
                </div>
                <div style="overflow:auto;" id="cart-table">
                    <ul id="cartID" class="list-group"></ul>
                </div>

            </div>
        </div>
        <!-- end cart order -->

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
                <button type="button" class="btn btn-default" id="submitCommonModal"
                    style="display: none;">Submit</button>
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
                <button type="button" class="btn btn-danger saveItem"
                    style="float:right;padding:5px;font-size:1.2em;font-weight:bold;" data-dismiss="modal">Save</button>
                <h3 class="modal-title modal-title2">Add "" item to Order?</h3>
                <hr>
                <div style="margin-top:20px;padding-bottom:25px;">
                    <span class="pull-left" style="font-size:1.1em;">
                        <b>Quantity to add</b>&nbsp;&nbsp;
                        <!-- select id="add_quanlity" ></select-->
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <button type="button" class="btn btn-default" id="decrement">
                            <span class="glyphicon glyphicon-arrow-down" aria-hidden="true"></span>
                        </button>
                        &nbsp;
                        <input type="text" style="width:32px; height:32px;font-size:1.3em;" id="add_quanlity" />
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
                    <div style="margin-top:5px;margin-bottom:15px;padding-left:71px;">
                        <button>Add</button>&nbsp;
                        <button>No</button> &nbsp;

                        <button>Less</button> &nbsp;
                        <button>Steam</button> &nbsp;

                    </div>

                    <div style="margin-top:5px;margin-bottom:15px;">
                        <b><u>Dollars</u></b>:&nbsp;&nbsp;&nbsp;&nbsp;
                        <button>$0.50</button>&nbsp;
                        <button>$1.00</button>&nbsp;
                        <button>$1.50</button>&nbsp;
                        <button>$2.00</button>&nbsp;
                        <button>$3.00</button>&nbsp;
                        | &nbsp;
                        <input type="number" style="width:50px;font-weight:bold;" maxlength="4" min="3.5"
                            placeholder="$" step="0.5" id="add_more_money" />
                        <a href="javascript:void(0)" onclick="moreVal('add_more_money')"
                            class="btn btn-primary">Add</a>&nbsp;

                    </div>

                    <div style="margin-top:5px;margin-bottom:15px;">
                        <b><u>Quantity</u></b>:&nbsp;&nbsp;
                        <button>1</button>&nbsp;&nbsp;
                        <button>2</button>&nbsp;&nbsp;
                        <button>3</button>&nbsp;&nbsp;
                        <button>4</button>&nbsp;&nbsp;
                        <button>5</button>&nbsp;&nbsp;
                    </div>

                    <div id="button_list_add">

					<?php

                        if( isset($note_list) && is_array($note_list) && count($note_list) > 0){
                            $colour = "primary";
                            foreach($note_list as $note){
                                
                                if( is_array($note['stuff']) && count($note['stuff']) > 0 ){
                                    echo "<span class='{$note["code"]} note_list'><a class='btn btn-{$colour}' onclick='show_hide_button(this, `.button_list`, `#button_list_place` )'>{$note['title']}</a>&nbsp;&nbsp;<span class='button_list' style='display:none'>";	
                                    
                                    foreach( $note['stuff'] as $note_list ){
                                        if( $note_list["price"] == "0.00" ){
                                            $price = " ";
                                        }else{
                                            $price = "$".$note_list["price"].":";
                                        }

                                        echo "<button onclick='writeContent(this)' style='font-size:1.1em;margin-top:15px;'>".$price.trim($note_list["name"])." </button>&nbsp;&nbsp;";
                                    }
                                    echo "</span></span>";
                                }                         
                            }

                            echo '<div><div id="button_list_place">&nbsp;</div></div>';
                        }
					?>

                    </div>
                    <div style="margin-top:15px;margin-bottom:5px">
                        <!--hr-->
                        <div style="float: left;">
                            <a class="btn btn-lg btn-warning" onclick="writeContent(this)">Togo </a>

                        </div>
                        <div style="float:right;">
                            <a href="javascript:deleteLastNote()" class="btn btn-danger" role="button">Delete last
                                note</a>
                        </div>
                        <div style="clear: both;"></div>

                        <hr>
                        <input type="checkbox" id="checkedTime" />
                        <label for="checkedTime">
                            <?php 	echo ($eating_time=="dinner")?"Lunch":"Dinner";	?>
                            &nbsp;Portion
                        </label>


                    </div>
                </div>
                <!-- End Note -->
                <div id="more_note"></div>
                <div style="width:75%;float:left;margin-right:5px">
                    <textarea class="form-control" rows="3" id="item_note" style="margin-top:4px;"
                        placeholder="Take a note here"></textarea>
                </div>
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
                    <label class="radio-inline">
                        <input type="radio" name="dineOrTogo" value="delivery">Delivery
                    </label>
                </div>

                <div id="select2way">
                    <hr>
                    <div id="for_dining" class="select2way">
                        <b>Please Choose Table:</b>
                        <div id="target_table_number" style="font-size:1.4em;margin-top:10px;"></div>
                    </div>
                    <div id="for_togo" class="select2way">
                        <b>Please input:</b> <br>

                        <input type="text" name="target_customer_name" placeholder="Name or Phone Number"
                            style="font-weight:bold;font-size: 1.2em;width: 320px;"
                            id="togo_addName_text" /><span></span>
                        <div><br>
                            <span style="color:blue;font-weigh:bold;font-size:1.4em;margin-top:10px;"> Recommended
                                name:</span><br>
                            <div id="togo_name_list"></div>
                        </div>
                    </div>
                    <div id="for_delivery" class="select2way">
                        <b>Please input:</b> <input type="text" name="target_customer_address" placeholder="Address"
                            style="font-weight:bold;font-size: 1.2em;width: 320px;" /><span></span>
                    </div>

                </div>
                <div id="itemListShow">

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" id="submitButton">Submit</button>
                <button type="button" class="btn btn-default closeModalType" data-dismiss="modal">Close</button>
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
                    {waiter_name}
                </span>   
            </li>                        
            <?php if($counting_turn):?>
                    <li><a href="javascript:void(0)" id="countTurn">Count Turn</li>
            <?php endif; ?>

            <li><a href="javascript:void(0)" class="showMorePrint">Instant Print</a></li>

            <li><a href="javascript:clearData()">Clean Order</a></li>
            
            <?php if($timecheck):?>
                <li><a href="{site_url}timecheck">
                        Time Check
                </a></li>
            <?php endif;?>    

            <li><a href="login" title="Log Out" alt="Log Out">
                <span class="glyphicon glyphicon-log-out" style="font-size:1.1em"></span>&nbsp; Log Out</a>
            </li>
            
        </ul>            
</div>

<!-- END FOR side menu ENTRY SECTION -->


<!-- COMMON Modal -->

<!-- Button trigger modal -->
<button type="button" class="btn btn-primary dialogModal" data-toggle="modal" data-target="#dialogModal" style="display:none">
  Launch demo modal
</button>

<!-- Modal -->
<div class="modal fade" id="dialogModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modal-title-id">Modal title</h5>
        <div style="display:none" id="dialogModal_key"></div>
        <div style="display:none" id="dialogModal_action"></div>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <h1 id="content_show"></h1>                       
      </div>
      <div class="modal-footer">
        <span class="pull-left">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" id="close-save">Close</button>
        </span>    
        <button type="button" class="btn btn-primary" id="agree-save">Agree</button>
      </div>
    </div>
  </div>
</div>



<!-- END COMMON Modal -->

<script src="{assets}js/jquery.print.min.js"></script>

<script>

$(".more_tool").click(function() {
    $(".more_tool").toggle()
})

$eating_time = "{eating_time}";

$item_change_list = {item_change_list};

$tax = {tax};

$temp_item = '';

$(function() {
    
    $list_sub_of_sub = {note_json};
    // console.log($list_sub_of_sub)

	$cart_key_pass = [];
    $cart_value_pass = [];
    
    $package_input_pass = "";
    $print_to_kitchen_pass = "";
    $code_number = "";
    $paided = "";


    $my_table_offline = "";

    $number_array = []

    // for note cart list
    var cart_extra = [];

    var cart_discount = [];
	var cart_key = [];
    var cart_value = [];    
    // var cart_key_value_temp = [];

    var cartLength = 0;
    var currentElement = "";
    var table_name = "";
    var discountTotalItem = 0;
    
    var status_of_add_table_button = true;

    var note_delimiter = "__note__";
    var group_delimiter = "___";

    var submit_type = '';

    var is_paid = false;

    // var load_item_flag = false;
    var addon_item_num = 0

    var is_service_charge = false;

    var payment_processing = false

    var package_input = '';

    var quantity_number = 0;

    var addon_key = 0
    var order_package_save = 0

    var discount_type = ''
    var discount_value = 0

	// auto complete
    var availableTags = [{multitags}];
    // check internet	
    $internet_fail = false;

    var discountItem = -1;

    document.onkeyup = function(e) {
        if (e.altKey && e.which == 73) {
            // focus search
            $("#search_input").focus();
        } else
        if (e.altKey && e.which == 83) {
            //submit
            $("#getTable").click();
        }
    };

    // stop show menu with desktop
    if ($(window).width() < 1030) {
        $('.dropdown-content').remove();
    } else {
        //$('#id_list_number').hide();
    }

    //  prevent enter key
    $('textarea').bind('keypress', function(e) {
        if ((e.keyCode || e.which) == 13) {
            return false;
        }
    });

    window.show_payment_option = function(value){
        if(value)
            $("#payment_option").show()
        else
            $("#payment_option").hide()
    }

    $("#search_input").autocomplete({
        source: availableTags
    });

    var category_touch = ""
    var note_item_name_list = []
    var note_item_notes_list = []

    window.remove_serviceCharge = function(){
        is_service_charge = !is_service_charge
        showCart()
    }

    $("#service_charge").click(function(){
        remove_serviceCharge()
    })

    $("#discountForm input[name=discount_option]").click(function(){
        var ide = $(this).val()
        $(".input-group-addon").hide()
        $("#"+ide+"_icon").show()
        $("#discount_amount").focus()
    })

    $("#discount_amount").focus(function(){
        $(this).val('')
    }).keydown(function(event) {
        if( event.keyCode == 27 ){      // ESC key
            menu_items("");
        }else if( event.keyCode == 13 )   {     // enter key
            $("#discount_submit").click();
        }
    });

    window.discount_item = function(i){
        discountItem = i;        
        $('#discountForm').fadeIn(500)        
        $("#discount_amount").focus()
        setDefaultFocus()
    }

    $("#submenu1").click(function(){
        $("#submenu2").fadeIn(1000)
        $("#listCategory, #checkOutPage, #submenu, #search_form, #submenu1").fadeOut(500)
    })

    $("#submenu2").click(function(){
        $(this).fadeOut(500)
        $("#listCategory, #checkOutPage, #submenu, #search_form, #submenu1").fadeIn(500)
    })
    
    $("#discount_cancel").click(function(){
        $("#discountForm").hide();
    })

    window.del_discountItem = function(i){        
        cart_discount.splice(i,1)
        showCart()
        
    }

    $("#discount_submit").click(function(){
        var discount_local_type = $("#discountForm input[name=discount_option]:checked").val()
        if( !notNull(discount_local_type, true) ){
            alert("Please choose Discount Option First?")
            return;
        }
        
        var discount_local_value = parseFloat($("#discountForm #discount_amount").val())
        
        if( isNaN(discount_local_value) || discount_local_value <= 0 ){
            alert("Please input value of discount before submitting?")
            return;
        }
        if( discountItem >= 0 ){
            var find = false;
            var n = cart_discount.length
            for( i = 0; i < n; i++){
                if( cart_discount[i].index == discountItem ){
                    cart_discount[i].type = discount_local_type
                    cart_discount[i].value = discount_local_value
                    find = true;
                    break;
                }
            }

            if(!find)
                cart_discount.push( {"index": discountItem , "type": discount_local_type, "value": discount_local_value} );

            // console.log(cart_discount)    
        }else{
            // for all order
            discount_type = discount_local_type
            discount_value = discount_local_value
        }        

        menu_items("");
        showCart()
    })

    // get sub category
    $("#category a").click(function() {   

        // empty sub list
        $("#inner_sub").html("")

        db.orders.where('type').anyOf('kitchen','cashier').and(function(order){
            return ( order.table_type == 'dine')
        }).each(function(order){       
            table_exist_list.push( parseInt(order.table_info));            
        })

        var note_list = $(this).attr("alt");
        category_touch = note_list    

        var attribute = $(this).attr("ref");
        // console.log(attribute)
        quantity_number = 1;

        var $content = $("#" + attribute).html();

        // open dialog
        //displayModal("Select item", $content+"<br clear='both'>");
        $('#submenu').html($content);

        //console.log($($content).contents().find('a'))//.contents().find("a").html("123"))
        show_payment_option(false)
        
    });

    window.show_hide_button = function(element, button_class_list_hide, button_class_list_copy) {
        var $content = $(element).next().show().html();
        $(element).next().hide();
        $(button_class_list_copy).html($content);
    }

    window.writeContent = function(element) {
        addNote('#item_note', $(element).text());
    }

    window.addNote = function(noteElement, contain_add) {
        // console.log(inList)
        note = $(noteElement).val();

        if (!inList) {            
            note += ', ';
        }

        if ( contain_add.indexOf('$') > -1  && contain_add.indexOf(':') > -1) {
            note += 'Add ' + contain_add + ', ';
        }else {
                note += contain_add;
                
            }

        inList = false;            

        if (note[0] == ',')
            note = note.slice(2);

        $(noteElement).val(note);

        if (contain_add.indexOf('$') > -1 || avoid_list.indexOf(contain_add) > -1)
            inList = true;

        $(noteElement).focus()
    }

    // add more money
    window.moreVal = function(ele) {
            val = $('#' + ele).val();

            if (val.length < 1) {
                $('#' + ele).val(1);
                return;
            }

            val = parseFloat(val);

            if (val <= 0)
                return;

            val = "$" + val.toFixed(2);
            // inList = true;
            addNote('#item_note', val);
        }



        // loading alert
        // temporary stop working
    <?php  if ($waiter_alert): ?>
        window.loadlink = function() {
            $.ajax({
                type: "POST",
                url: '{site_url}loading',
                data: {
                    'type': 'loading_for_alert_waiter'
                },
                success: function(data) {
                    if (data.length > 5) {

                        displayModal("Pick up your Food", data);

                        $('#chatAudio')[0].play();
                        $("#trig").hide();
                    }

                },
                error: function(err) {
                    // alert(err)

                }
            });
		}; 
	<?php endif; ?>

    // loading alert waiter when food is ready or size of tablet
    setInterval(function() {

        <?php if ($waiter_alert): ?>
            loadlink(); // this will run after every ? seconds
        <?php endif; ?>

    }, 8000);

    // sound to alert waiter
    $('<audio id="chatAudio"><source src="{assets}extend/notify.ogg" type="audio/ogg"><source src="{assets}extend/notify.mp3" type="audio/mpeg"><source src="{assets}extend/notify.wav" type="audio/wav"></audio>')
        .appendTo('body');

    window.loadOrderBack = function(key){
        // no internet
            var $key_array = $(".print_" + key).html()
            $key_array = JSON.parse($key_array);

            var array_key_temp = []
            var array_value_temp = []

            for (var i = 0; i < $key_array.length; i++) {
                array_key_temp.push($key_array[i].code + ": " + $key_array[i].name + ": " + $key_array[i].price)
                array_value_temp.push($key_array[i].quatity)
            }

            cart_key = array_key_temp
            cart_value = array_value_temp
            cartLength = cart_key.length

            showCart();           
            $('.orderPage').click(); 
    }

    window.printOrder = function(key, cashier_name, package) {
        // if ($internet_fail) {
        //     // no internet
        //     var $key_array = $(".print_" + key).html()
        //     $key_array = JSON.parse($key_array);

        //     var array_key_temp = []
        //     var array_value_temp = []

        //     for (var i = 0; i < $key_array.length; i++) {
        //         array_key_temp.push($key_array[i].code + ":" + $key_array[i].name + ":" + $key_array[i]
        //             .price)
        //         array_value_temp.push($key_array[i].quatity)
        //     }
        //     instantPrint(array_key_temp, array_value_temp, package)
        // } else {
            open('POST', "{site_url}loading/printorder", {
                "printKey": key,
                "cashier_name": cashier_name,
                'keyList': '',
                'discount_percent': 0,
                'discount_type': ''
            }, '_blank');
        // }
    };

    // print kitchen ticket
    window.printForKitchen = function(key, package) {
        // if ($internet_fail) {
        //     // no internet
        //     var $key_array = $(".print_" + key).html()
        //     $key_array = JSON.parse($key_array);

        //     var array_key_temp = []
        //     var array_value_temp = []

        //     for (var i = 0; i < $key_array.length; i++) {
        //         array_key_temp.push($key_array[i].code + ":" + $key_array[i].name + ":" + $key_array[i]
        //             .price)
        //         array_value_temp.push($key_array[i].quatity)
        //     }
        //     instantPrintKitchen(array_key_temp, array_value_temp, package)
        // } else {
            open('POST', "{site_url}loading/printkitchen_ticket", {
                "printKey": key
            }, '_blank');
        // }
    };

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

    window.instantPrint = function($array_key_temp, $array_value_temp, $package) {

        var content = "";
        var food_name = "";
        var food_cost = "";
        var food_val = 0;

        var table = "<table>";

        let total_discount_item = 0;
        var subTotal = 0;
        var n = $array_key_temp.length;
        var package_is_array = ( typeof $package !== "undefined" && Array.isArray($package) )? true: false
        
        for (var i = 0; i < n; i++) {
            var food_extra_note = 0;

            if( package_is_array && $package.length > 0 && !$package.includes(i) ){                
                continue;
            } 

            food_info = $array_key_temp[i].split(":");
            food_name = food_info[1];
            food_cost = parseFloat(food_info[2].trim());

            food_val = $array_value_temp[i];
                            
            for(j = 0; j < cart_extra.length; j++){
                if( cart_extra[j].code == i ){
                    for(k = 0; k < cart_extra[j].itemList.length; k++ ){
                        food_extra_note += cart_extra[j].itemList[k].price
                    }
                    
                    if( food_extra_note > 0 )                             
                        break;
                }
            }                
        
            table += "<tr><td style='width:15%'>" + food_val + "</td><td style='width:65%'>" + food_name +
                "</td><td style='width:20%;text-align:right'>$" + (( (food_cost + food_extra_note) * food_val ).toFixed(2)) +
                "</td></tr>";

            // get total discout from items
            var iCount = cart_discount.length;            
            for( k = 0; k < iCount; k++){
                if( cart_discount[k].index == i ){
                    table += "<tr><td style='width:15%'>&nbsp;</td>";

                    if( cart_discount[k].type == "percent" ){                                           
                        table += "</td><td style='width:65%'>       &nbsp;&nbsp;&nbsp; "+ cart_discount[k].value+"% Discount </td><td style='width:20%;text-align:right'></td></tr>";

                    }else{                                           
                        table += "</td><td style='width:65%'>       &nbsp;&nbsp;&nbsp; $"+ cart_discount[k].value+" Discount </td><td style='width:20%;text-align:right'></td></tr>";
                    }        
                                        
                    break;
                }
            }

            subTotal += (food_cost + food_extra_note) * food_val;

            content += $array_key_temp[i] + "--" + $array_value_temp[i] + "</n>";
        }

        let subTotal_temp = subTotal;

        table += "<tr><td colspan=3><hr></td></tr>";
        table += "<tr><td colspan='2'>Sub Total</td><td style='width:20%;text-align:right'>$" + subTotal
            .toFixed(2) + "</td></tr>";

        if(discountTotalItem > 0){
            table += "<tr><td colspan='2'>Discount From Items</td><td style='width:20%;text-align:right'>-$" + (discountTotalItem).toFixed(2) + "</td></tr>";
            subTotal -= discountTotalItem;
        }

        var discount_cost = 0
        if( discount_value > 0 && (discount_type == 'percent' || discount_type == 'dollar') ){
            
            if( discount_type == 'percent' ){
                discount_cost = subTotal_temp* discount_value/100
                table += "<tr><td colspan='2'>Discount ("+discount_value+"%)</td><td style='width:20%;text-align:right'>-$" + (discount_cost).toFixed(2) + "</td></tr>";
            }else if(discount_type == 'dollar'){
                discount_cost = discount_value                  
                table += "<tr><td colspan='2'>Discount</td><td style='width:20%;text-align:right'>-$" + (discount_value).toFixed(2) + "</td></tr>";
            }
            
        }

        var service_charge = 0

        if(is_service_charge){
            service_charge = subTotal_temp* {service_charge} / 100
            table += "<tr><td colspan='2'>Service Charge ({service_charge}%)</td><td style='width:20%;text-align:right'>$" + (service_charge)
            .toFixed(2) + "</td></tr>";
        }

        subTotal -= discount_cost;

        table += "<tr><td colspan='2'>Tax</td><td style='width:20%;text-align:right'>$" + ( (subTotal) * $tax)
            .toFixed(2) + "</td></tr>";

        var total = (subTotal ) * (1 + $tax) + service_charge;

        table += "<tr><td colspan='2'>Total</td><td style='width:20%;text-align:right'>$" + (total).toFixed(
            2) + "</td></tr>";

        table += "<tr><td colspan=3><hr></td></tr>";

        if (typeof $package !== "undefined" && !Array.isArray($package)) {            
            table += "<tr><td colspan=3><div align='right'><b>" + $package + "</b></div><hr></td></tr>";
        }

        if(!is_service_charge){
            table += '<tr><td colspan="3" style="font-size:1.05em;" align="center"> <div style="padding:4px 0px 5px 0px">THIS TOTAL DOES NOT INCLUDE <b>TIP</b><div style="padding-top:5px">THANK YOU !!!</div></div></td></tr> ';

            table += '<tr><td>Tip</td><td style="padding-left:45px;">Amount</td><td>Total</td></tr> ';

            table += "<tr><td>18%</td><td style='padding-left:45px;'>$" + (total * 0.18).toFixed(2) +
                "</td><td>$" + (total * 1.18).toFixed(2) + "</td></tr>";

            table += "<tr><td>20%</td><td style='padding-left:45px;'>$" + (total * 0.2).toFixed(2) +
                "</td><td>$" + (total * 1.2).toFixed(2) + "</td></tr>";

            table += "<tr><td>25%</td><td style='padding-left:45px;'>$" + (total * 0.25).toFixed(2) +
                "</td><td>$" + (total * 1.25).toFixed(2) + "</td></tr>";
        }
        

        table += "</table>";

        $("#printBody").html(table);

        $("#printBill").print();
    }

    window.instantPrintKitchen = function($array_key_temp, $array_value_temp, $package) {
        var content = "";
        var food_name = "";
        var food_cost = "";
        var food_val = 0;

        var table = "";

        var subTotal = 0;
        var n = $array_key_temp.length

        for (var i = 0; i < n; i++) {
            food_info = $array_key_temp[i].split(":");
            table += "<div style='font-size:1.3em'>(<b>" + $array_value_temp[i] + "</b>)&nbsp;" + food_info[
                1] + "</div>";
        }

        table += "<hr/>";
        table += "<div align='center' style='font-size:1.1em;font-weight:bold;'>Server: {username}"

        if (typeof $package !== "undefined") {
            table += "<br/>" + $package
        }

        table += "</div>"



        $("#printBody").html(table).print();
    }

    window.menu_items = function(item){
        var checkVisible = $(item).is(":visible")
        
        $(".menu_items").hide()
        
        if(item.length > 2){
            if( checkVisible )
                $(item).hide(200)
            else    
                $(item).show(200)
        }
    }

    $(".showMorePrint").on("click", function() {
        var indexList = []
        $("ul#cartID input[type='checkbox']:checked").each(function(){
            indexList.push( parseInt($(this).attr("index")) )
        })        
        
        instantPrint(cart_key, cart_value, indexList)
    });

    $("#showKitchenPrint").click(function() {
        show_payment_option(false)
        menu_items("#kitchenPrint")
        
    });

    window.discountOption = function(value){
        if(value.length > 2 && value=='remove'){
            discount_value = 0
            showCart()
            return
        }else{
            show_payment_option(false)
            menu_items("#discountForm")
            
            setDefaultFocus()

            $("#discount_amount").focus()
        }        
    }

    window.setDefaultFocus = function(){
        $("#percent_discount").prop("checked", true)
    }

    /*
    $("#trig").on("click",function(){
          // $('#chatAudio')[0].play();
    	  $(this).hide();
    });
    */


    // for searching food name by pressing key
    $('#search_input')
        .click(function() {
            $(this).val('');
        })
        .keypress(function(e) {
            var key = e.which;
            if (key == 13) { // the enter key code
                $('#search_button').click();
                return false;
            } // end if
        });

    $('#search_button').click(function() {
        // get list table to add
        order_number = $("#search_input").val();
        if (order_number.length < 1) return;
        $.ajax({
            url: '{site_url}loading',
            type: 'post',
            data: {
                'type': 'searchItem',
                'order_number': order_number
            },
            success: function(data) {
                if (data.length > 5) {
                    attr = data;
                    currentElement = attr;
                    addItem(currentElement, 1);
                    showCart();
                    $("#search_input").val('');
                }
            },
            error: function(err) {
                displayModal("Notice",
                    "Internet disconnects... Please do again after few seconds !");
            }
        });
    });


    const capitalize = (s) => {
        if (typeof s !== 'string') return ''
        return s.charAt(0).toUpperCase() + s.slice(1)
    }

// open common dialog
    window.openModal = function(key, title, content, action){
        $("#modal-title-id").html(title);
        $("#dialogModal_key").html(key);
        $("#dialogModal_action").html(action);

        $("#content_show").html(content);

        $(".dialogModal").click();
    }

    $("#agree-save").click(function(){        
        $("#close-save").click();
        let action = $("#dialogModal_action").html();
        
        switch(action){
            case "open_table":
                    openTable_next( $("#dialogModal_key").text() )
                break;
        }        
    })

    window.openTable = function(order_key){               
        $("#dialogModal_key").html(order_key);
        $("#dialogModal_action").html("open_table");
        $("#agree-save").click()

    }
    

    window.openTable_next = function(order_key){        
        // load data
        clearData()

        // save to addon key
        addon_key = parseInt(order_key)

        db.orders.where('time').equals( addon_key ).toArray(function(order){            
            
            if( order[0].table_type == 'dine' ){
                order_package_save = "Table: " + order[0].table_info
            }else{
                order_package_save = capitalize(order[0].table_type) + ": " + capitalize(order[0].table_info)
            }

            discount_value = order[0].discount;
            discount_type = order[0].discount_type;     
            is_service_charge = order[0].service_charge;
        })
        
        db.items.where('time').equals( parseInt(order_key)).toArray(function(item2){   
            
            var i;
            console.log(item2.length)
            addon_item_num = 0
            for( i in item2 ){
                addon_item_num++
                // "U9: Udon Katsu Chicken SOUP: 9.99: #cc7d37___chinese__note__tao okay
                if( item2[i].note_list.length > 5 ){
                    cart_extra.push( {code: i, itemList: JSON.parse(item2[i].note_list) })
                    // console.log(JSON.parse(item2[i].note_list))                    
                }

                // load_item_flag = true;
                addItem( itemToArray(item2[i]), item2[i].quantity ) 
                if( item2[i].discount_value > 0){                    
                    cart_discount.push( {"index": i , "type": item2[i].discount_type, "value": item2[i].discount_value } );
                }                
            }            
            
            showCart()
            
        })  
    }

    window.itemToArray = function(item){        
        var str = item.code + ": " + item.name + ": " + item.price + ": " + item.color + group_delimiter + item.group + note_delimiter + item.note
        return str
    }

    // for open tables
    $('#openTable').click(function() {
        var checkVisible = $("#openTableList").is(":visible")
        if(checkVisible){
            menu_items("#openTableList")
            return
        }
            

        var tableList = "<select class='form-control' onchange='openTable(this.value)' style='font-size:1.3em;'><option value='0'>--Please Select--</option>";
        
        db.orders.where('type').anyOf('kitchen','cashier').toArray(function(orders2){            
            for( const i in orders2 ){                                

                if( orders2[i].table_type == 'dine' ){
                
                    tableList += "<option value='"+orders2[i].time+"'>"+ orders2[i].table_info +"</option>";
                }else{
                    
                    tableList += "<option value='"+orders2[i].time+"'>"+ orders2[i].table_type +"--"+ orders2[i].table_info +"</option>";
                }
            }
            
            tableList += "</select>";
            $('#openTableList').html(tableList)
            
            menu_items("#openTableList")
        })
    });

    // add table number

    $('#addTable').click(function() {
        table_name = $(this).prev().val();
        if (table_name.length < 1) {
            $(".modal-title").html("<h3>Notice</h3>");
            $(".modal-body1").html("<span style='color:red;'>Please Input table name</span>");

            $("#myModal").modal();

            displayModal("Select item", $content + "<br clear='both'>");
        } else {
            // check exist of this table

            addTableButton();
            $.ajax({
                url: '{site_url}loading',
                type: 'post',
                data: {
                    'type': 'checkExistTable',
                    'table_name': table_name
                },
                success: function(data) {
                    if (!data) {

                        displayModal("<h3>Notice</h3>",
                            "<span style='color:red;'>This table is not available. Please input another</span>"
                        );

                        $(this).prev().focus();

                        status_of_add_table_button = false;
                        addTableButton();

                        return;
                    }
                }
            }); // end ajax

        }
    });

    window.submitAmount = function(e) {
        if( e.keyCode == 13 ) {
            $("#addCustom").click();
        }
    }

    // check amount input
    window.inputAmount = function(element, event) {
        //$('#inputAmount').keyup(function(event){

        value = $(element).val();
        //alert('-'+value+'-')
        if (!$.isNumeric(value)) {
            $(element).val('');
        } else {
            if(event.code.toLowerCase() == "enter"){
                $("#addCustom").click();
            }else{
                // use for auto decimal

                // if (event.code.toLowerCase() == "backspace") {
                //     value = value.slice(0, -1);
                // } 
                // else {
                //     if (value.indexOf('.') > -1) {
                //         value.replace('.', '');
                //         value = parseFloat(value);
                //         value = value * 10;
                //         value = value.toFixed(2);
                //     } else {
                //         value = value / 100;
                //     }
                // }

                $(element).val(value);
            }
        }
    };

    // hide or show custom item
    $('#showCustom').click(function() {
        menu_items("#add_item_form")
        $('#inputName, #inputAmount').val('');
        
        // $('#add_item_form').toggle(500);
    })

    $("#inputName").on("keypress",function(event){
        code = event.keyCode || event.which;
        if(code==13){
            $('#inputAmount').focus();
        }
    })

    // for add more custom item
    $('#addCustom').click(function() {

        check = false;

        name = $('#inputName').val();

        amount = $('#inputAmount').val();
        amount = parseFloat(amount);

        if (amount > 0) {
            if (name.length < 2) {
                name = "Custom";
            }

            check = true;
        } else {
            alert("Amount is invalid");
            $('#inputAmount').val('');
        }

        if (check) {
            var code = 9 + Math.floor(Math.random() * 9999);
            currentElement = "Xtra" + code + ": " + name + ": " + amount + ": #42f4f1___custom";
            addInCart(currentElement);

            menu_items("")
        }
    });


    // show dialog
    window.clearData = function() {
        cart_key = [];
        cart_value = [];
        cart_discount = [];
        cart_extra = [];
        
        // cart_key_value_temp = [];

        cartLength = 0;                
        addon_key = 0;
        addon_item_num = 0

        order_package_save = "";
        currentElement = "";
        is_paid = false;
        is_service_charge = false;
        table_name = "";
        discount_type = '';
        discount_value = 0;
        discountTotalItem = 0;

        payment_processing = false

        // open table
        $('#addTable').html('Add');
        status_of_add_table_button = true;

        var submit_type = '';
        package_input = '';

        $('input[name=print_to_kitchen]').eq(0).prop("checked", true);
        
        menu_items(""); // clear add on menu
        showCart();
        show_payment_option(false)
    };

    window.addItemToCart = function(element) { 
        if(payment_processing)       
            return;

    // show more list of sub menu
        $sub_content = ""
        var subList = category_touch.split(",")
        subList.forEach( ele =>{ 

                var temp_content = "<div>"
                ele = ele.trim()                

                for(i=0; i < $list_sub_of_sub.length; i++){
                    if($list_sub_of_sub[i].code == ele){
                        temp_content += "<font class='sub_label'>"+$list_sub_of_sub[i].title+"</font><span style='margin-left:10px;'>"    
                        $list_sub_of_sub[i].stuff.forEach( inside_ele =>{
                            temp_price = inside_ele.price > 0 ? " ($" + inside_ele.price + ")" : ""                            
                            temp_content += "<button value="+inside_ele.price+" style='margin:4px;font-size' class='btn btn-primary' onclick='add_item_for_sub(this)'>"+inside_ele.name+ temp_price +"</button>";
                        } )
                        temp_content += "</span>"
                        // console.log($list_sub_of_sub[i])

                    }
                    
                }
                
                $sub_content += temp_content + "</div>"
            }
        )
        
        if($sub_content.length > 50){
            $sub_content = '<hr  style="border: 1px solid black">' + $sub_content
            $("#inner_sub").html($sub_content)
        }
            
        
    // end show more list of sub menu


        attr = $(element).attr("ref");
        extra_attr = $(element).attr("ref2");

        // get item name
        var $item_pack = attr.split(": ")
        var item_name = $.trim($item_pack[1])
        
        if( note_item_name_list.indexOf(item_name) == -1 ){
            note_item_name_list.push(item_name)
            note_item_notes_list.push(category_touch)            
        }

        if (extra_attr.length > 1) {
            $temp_item = attr;
            old_array = attr.split(":");

            extra_attr = JSON.parse(extra_attr)

            temp = ''
            for (i = 0; i < extra_attr.length; i++) {
                attr = old_array[0] + ': ' + old_array[1] + ' ' + extra_attr[i].name.toUpperCase() + ': ' +
                    extra_attr[i].value

                temp += '<a href="#" onclick="addItemToCart(this)" ref="' + attr +
                    '" ref2=""><div class="btn-third col-sm-5 item_button" style="margin:6px;padding:10px;width:32%;"><div style="margin:5px;font-weight:bold;font-size:1.35em;" class="common2" align="left">' +
                    extra_attr[i].name.toUpperCase() + '</div><div style="color:grey" align="right">$'+(parseFloat(extra_attr[i].value).toFixed(2))+'</div></div></a>'

            }

            $("#submenu").html(temp)
        } else {

            currentElement = attr;

            quantity_number = 1;
            addItem(currentElement, quantity_number);
            showCart();
        }
    }

    window.addItem = function(item, quantity) {
        var i = 0;
        var j = 0;

        for (i = 0; i < cartLength; i++) {
            // code_from_cart = cart_key[i].split(note_delimiter);
            // code_from_item = item.split(note_delimiter);

            //if (code_from_cart[0] == code_from_item[0]) {
            if (cart_key[i] == item) {
                cart_value[i] += quantity;
                break;
            }
        };

        if (i == cartLength) {
            cartLength = cart_key.push(item);
            cart_value[i] = quantity;
        };

        // if(!load_item_flag){
        //     //for extra cart key value
        //     for (j = 0; j < cart_key_value_temp.length; j++) {
        //         if ( cart_key_value_temp[j].item == item) {
        //             cart_key_value_temp[j].value += quantity;
        //             break;
        //         }
        //     };

        //     if (j == cart_key_value_temp.length) {            
        //         cart_key_value_temp.push( { "item": item, "value" : quantity})
        //     };            
        // }
        // load_item_flag = false

        


        // console.log(123)
    };

    // window.deleteItem = function(item) {

    //     for (i = 0; i < cartLength; i++) {
    //         if (cart_key[i] == item) {
    //             if (cart_value[i] > 1) {
    //                 cart_value[i] -= 1;
    //             } else {
    //                 cart_value.splice(i, 1);
    //                 cart_key.splice(i, 1);
    //                 cartLength -= 1;
    //                 // checkOutButton();
    //             }
    //             break;
    //         }
    //     }

    //     // for extra cart key value
    //     for (i = 0; i < cart_key_value_temp.length; i++) {
    //         if (cart_key_value_temp[i].item == item) {
    //             if (cart_key_value_temp[i].value > 1) {
    //                 cart_key_value_temp[i].value -= 1;
    //             } else {
    //                 cart_key_value_temp.splice(i, 1);                    
    //             }
    //             break;
    //         }
    //     }
    // };

    window.findIndexDiscountItem = function(position){
        for( i = 0; i < cart_discount.length; i++){
            if( cart_discount[i].index == position )
                return i;
        }
        
        return -1;
    }

    window.reduceDiscountItemList = function(position){
        var index = findIndexDiscountItem(position)
        if(index >=0){
            cart_discount.splice(index,1)
            for( i = index; i < cart_discount.length; i++){                
                cart_discount[i].index -= 1            
            }            
        }
    }

    // db.items.where( {"time": 1630009697754} ).each( function(item2, index){
    //     console.log(item2)
    // })
    var okay = 0
    var test2 = db.items.where( {time: 1630009697754} ).eachPrimaryKey(function(key){

        // console.log(okay + " ," +key)
        okay++
    })
    
    // db.items.delete(3)

    window.updateCart = function(item, quanlity, position) {
      
        if (quanlity < 1) {
            // delete
            cart_value.splice(position, 1);
            cart_key.splice(position, 1);

            cartLength -= 1;
            // delete from discount item list
            reduceDiscountItemList(position)
            
            // delte load item number
            if( position < addon_item_num  ){
                // delete from database                                
                db.items.where( {"time": addon_key} ).toArray(function(item){                    
                    db.items.delete(item[position].itemID)

                    db.items.where( {"time": addon_key} ).count( function(count){
                        if(count == 0){
                            //delete order
                            db.orders
                                .where( {"time": addon_key} )
                                .delete()

                                clearFinish()
                        }
                    })
                })
                
                //delete from array
                addon_item_num--
            }
                

            // delete cart item in cart note        
            var position_note = -1    

            for (i = cart_extra.length - 1; i >= 0 ; i--) {

                if( position < parseInt(cart_extra[i].code) ){
                    cart_extra[i].code = parseInt(cart_extra[i].code) - 1                  
                }else   
                    if( position == parseInt(cart_extra[i].code) ){                       
                        cart_extra.splice(i, 1);                   
                        break;
                    }    
            }
    

        } else {            
            cart_value[position] = parseInt(quanlity)
        }

        // for extra cart key value
        // for (i = 0; i < cart_key_value_temp.length; i++) {
        //     if (cart_key_value_temp[i].item == item) {

        //         if (quanlity < 1) {
        //             if (cart_key_value_temp[i].value > 1) {
        //                 cart_key_value_temp[i].value -= 1;
        //             } else {
        //                 cart_key_value_temp.splice(i, 1);                    
        //             }
                    
        //         } else{
        //             cart_key_value_temp[i].value = parseInt(quanlity)
        //         }

        //         break;
                
        //     }
        // }

        showCart();
    }

    window.showCart = function() {        

        // console.log(addon_item_num)
        // console.log(cart_extra)
        // console.log(addon_item_num)

        // change title of service charge
        if(is_service_charge){
            $("#removeCharge").removeClass("hide")
        }else{
            $("#removeCharge").addClass("hide")
        }

        menu_items("");
        discountItem = -1;
        // console.log(addon_key)

        if(cartLength > 0){
            $("#service_charge, #cleaningData").show()            
        }else{
            $("#service_charge, #cleaningData").hide()
        }

        str = "";

        var $color = "#FFFACD";

        var car_display = (cartLength > 0) ? '(' + cartLength + ')' : '';
        $('#number-item').text(car_display);

        var total = 0;
        var total_discount_item = 0

        for (i = 0; i < cartLength; i++) {
            
            item = cart_key[i].split(note_delimiter);
            
            note = '';

            noteColor = '';
            if (item[1]) {
                note = item[1];
                noteColor = "<b>***&nbsp;</b>";
            }
            aKey = cart_key[i].split(": ");

            $color = ($color == "#E0FFFF") ? "#FFFACD" : "#E0FFFF";

            var food_extra_note = 0;
            for(j = 0; j < cart_extra.length; j++){
                if( cart_extra[j].code == i ){
                    for(k = 0; k < cart_extra[j].itemList.length; k++ ){
                        food_extra_note += cart_extra[j].itemList[k].price
                    }
                    
                    if( food_extra_note > 0 )                             
                        break;
                }
            }                

            total += (parseFloat(aKey[2]) + food_extra_note) * parseInt(cart_value[i]);

            if(payment_processing){
                
                // make payment
                if ($(document).width() < 799) {
                    str +=
                        "<li class='list-group-item ' style='padding:18px;color:red,font-size:1.1em;background-color:" +
                        $color + "'><span class='badge' style='font-size:1em;'>" + cart_value[i] + " x $" +
                        aKey[2] +
                        "&nbsp;<span class='glyphicon glyphicon-trash showhand' onclick='itemTool(\"delete\",\"" +
                        item[0] +
                        "\",0,"+i+")'></span></span><a style='font-size:1.3em;' href='#' onclick='showTool(\"" + item[
                            0] + "\",\"" + note + "\",\"" + aKey[1] + "\","+i+")'>" + (i + 1) + "." + noteColor +
                        aKey[1] + "</a></li>";
                } else {
                    var iCount = cart_value[i]                    

                    for( j = 1; j <= iCount; j++){
                        str +=
                        "<li class='list-group-item ' style='padding:18px;color:red,font-size:1.2em;background-color:" +
                        $color + "'><span class='badge' style='font-size:1em;'>1 x $" +
                        aKey[2] + "</span>  <input type='checkbox' rel='"+aKey[1]+"' value='"+ (1*aKey[2]) +"' index='"+i+"' onclick='checkprice(this)' />  &nbsp;&nbsp;<a style='font-size:1.1em;display:inline' href='#'>" + (i + 1) + (iCount>1?'.'+j:'') + "." + noteColor + aKey[1] + "</a></li>";
                    }
                    
                }

            }else{
                
                if ($(document).width() < 799) {
                    str +=
                        "<li class='list-group-item ' style='padding:18px;color:red,font-size:1.1em;background-color:" +
                        $color + "'><span class='badge' style='font-size:1em;'>" + cart_value[i] + " x $" +
                        aKey[2] +
                        "&nbsp;<span class='glyphicon glyphicon-trash showhand' onclick='itemTool(\"delete\",\"" +
                        item[0] +
                        "\",0,"+i+")'></span></span><a style='font-size:1.3em;' href='#' onclick='showTool(\"" + item[
                            0] + "\",\"" + note + "\",\"" + aKey[1] + "\","+i+")'>" + (i + 1) + "." + noteColor +
                        aKey[1] + "</a></li>";
                } else {
                    
                    var n = cart_discount.length
                    var str_temp = "";
                    var discount_temp_val = 0;

                    for( k = 0; k < n; k++){
                        if( cart_discount[k].index == i ){
                            if( cart_discount[k].type == "percent" ){
                                str_temp = cart_discount[k].value + "%"
                                discount_temp_val = parseFloat(( aKey[2] * cart_discount[k].value / 100).toFixed(2))
                            }else{
                                str_temp = "$" + cart_discount[k].value
                                discount_temp_val = cart_discount[k].value
                            }                            

                            str_temp = "<span> Discount : " + str_temp + " - &nbsp;<a onclick='del_discountItem("+k+")'><img src='{assets}images/section/delete.jpg' style='width:15px;'></a></span>";  
                            
                            break;
                        }
                    }

                    total_discount_item += discount_temp_val * cart_value[i]
                    
                    
                    if( str_temp.length < 1){
                        str_temp = "<a style='color:red' onclick='discount_item("+i+")'>Add Discount</a>";    
                    }

                    var extra_price = 0;
                    var extra_title = "";

                    for( k=0; k < cart_extra.length; k++ ){
                        if(cart_extra[k].code == i){
                            for( h=0; h < cart_extra[k].itemList.length; h++ ){
                                extra_title += "<div>"+ cart_extra[k].itemList[h].title +"</div>"
                                extra_price += cart_extra[k].itemList[h].price                                
                            }

                            // change price from cart_key[i]
                            // var temp_string = cart_key[i]
                            // cart_key[i] = temp_string.replace( aKey[2], parseFloat(aKey[2]+extra_price )                            

                            break;
                        }
                    }
                    
                    if( i < addon_item_num )
                        $color = "#ced2d9"

                    str +=
                        "<li class='list-group-item ' style='padding:18px;color:red,font-size:1.2em;background-color:" +
                        $color + "'><span class='badge' style='font-size:1em;'>" + cart_value[i] + " x $" +
                        (aKey[2] - discount_temp_val + extra_price).toFixed(2) +
                        "<div style='padding-top:5px;'><span class='glyphicon glyphicon-minus showhand' onclick='itemTool(\"minus\",\"" +
                        item[0] + "\"," + cart_value[i] +
                        ","+i+")' >&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-trash showhand' onclick='itemTool(\"delete\",\"" +
                        item[0] +
                        "\",0,"+i+")'>&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-plus showhand' onclick='itemTool(\"plus\",\"" +
                        item[0] + "\"," + cart_value[i] +
                        ","+i+")'></span></div></span>  <input type='checkbox' value='"+ (cart_value[i]*aKey[2]) +"' index='"+i+"' onclick='checkprice(this)' />  &nbsp;&nbsp;<a style='font-size:1.1em;display:inline' href='#' onclick='showTool(\"" +
                        item[0] + "\",\"" + note + "\",\"" + aKey[1] + "\","+i+")'>" + (i + 1) + "." + noteColor +
                        aKey[1] + "</a> "+extra_title+"<div class='discount_item'>" + str_temp + "</div></li>";
                }
            }

            

        }
        // console.log(cart_key)
        
        if (total > 0) {
            discountTotalItem = total_discount_item;

            let subtotal_temp = total; 
            
            // subtotal
            var temp_str = ""; //"<tr><td>Sub Total</td><td style='text-align:right'> <span style='color:blue'>$" +  total + "</span></td></tr>"

            if( total_discount_item > 0 ){
                temp_str += "<tr><td>Discount from Items</td><td style='text-align:right'> <span style='color:blue'>-$" +  (total_discount_item).toFixed(2) + "</span></td></tr>"
                total -= total_discount_item
            }

            var discount_cost = 0
            if( discount_value > 0 && (discount_type == 'percent' || discount_type == 'dollar') ){                
                if( discount_type == 'percent' ){
                    discount_cost = subtotal_temp* discount_value/100
                    temp_str += "<tr><td>Discount ("+discount_value+"%) - <button onclick='discountOption(`remove`)'>Remove</button></td><td style='text-align:right'> <span style='color:blue'>-$" +  (discount_cost).toFixed(2) + "</span></td></tr>"
                }else if(discount_type == 'dollar'){
                    discount_cost = discount_value
                    temp_str += "<tr><td>Discount - <button onclick='discountOption(`remove`)'>Remove</button></td><td style='text-align:right'> <span style='color:blue'>-$" +  (discount_value).toFixed(2) + "</span></td></tr>"
                }                
            }else{
                temp_str += "<tr><td>Discount - <button onclick='discountOption(`add`)'>Add</button></td><td style='text-align:right'> <span style='color:blue'>-$0.00</span></td></tr>"
            }

            
            var service_charge_cost = 0;
            if(is_service_charge){
                var service_charge_cost = subtotal_temp * {service_charge} / 100;
                temp_str += "<tr><td>Service Charge - <button onclick='remove_serviceCharge()'>Remove</button></td><td style='text-align:right'> <span style='color:blue'>$" +  (service_charge_cost).toFixed(2) + "</span></td></tr>";                
            }else{    
                temp_str += "<tr><td>Service Charge - <button onclick='remove_serviceCharge()'>Add</button></td><td style='text-align:right'> <span style='color:blue'>$0.00</span></td></tr>"
            }

            if(discount_cost > 0)
                total -= discount_cost;

            //temp_str += "<tr><td>Tax</td><td style='text-align:right'>   <span style='color:blue'>$" + (parseFloat(total * {tax})).toFixed(2) +"</span></td></tr>"    

            total += total * {tax} + service_charge_cost;

            total = total.toFixed(2);

            current_total = total;
            current_price = 0;

            temp_str += "<tr><td>Total</td><td style='text-align:right'>   <span style='color:blue'>$" + total +"</span></td></tr>"
            temp_str = "<li class='list-group-item ' style='color:red,font-size:1.2em;background-color:white;font-weight:bolder'><table style='width:90%'>"+ temp_str +"</table></li>"

            if( order_package_save.length > 2 ){
                temp_str += "<li style='font-weight:bolder;font-size:1.2em;padding: 5px 10px;text-decoration: underline;text-align:center'>"+ order_package_save +"</li>"
            }
            

            str = temp_str + str;

            $("#control_bar").show()
        } else {
            $("#control_bar").hide()
        }

        $("#cartID").html(str);   
        $(".print_total").hide()
    };

    current_total = 0
    current_price = 0
    // checkprice

    window.checkprice = function(element){
        
        var price = parseFloat( $(element).val() )
        var service_charge_cost = 0
        var index = $(element).attr("index")

        // get total note cost of item
        var food_extra_note = 0;
        for(j = 0; j < cart_extra.length; j++){
            if( cart_extra[j].code == index ){
                for(k = 0; k < cart_extra[j].itemList.length; k++ ){
                    food_extra_note += cart_extra[j].itemList[k].price
                }
                
                if( food_extra_note > 0 )                             
                    break;
            }
        }

        price += food_extra_note;
        

        if( $(element).is(":checked") ){
            if( current_price == parseFloat(current_total) )
                current_price = 0
            
            current_price += price            
            
        }else{
            // uncheck
            current_price -= price
            // $(element).prop("checked", false)              
        }

        current_price = parseFloat(current_price)

        if(current_price.toFixed(2) == "0.00" || current_price.toFixed(2) == "-0.00"){
            $(".print_total").hide(500)    
        }else{        

            var current_money = current_price
            var discount_cost = 0
            if( discount_value > 0 && (discount_type == 'percent' || discount_type == 'dollar') ){
                
                if( discount_type == 'percent' ){
                    discount_cost = current_money* discount_value/100
             
                }else if(discount_type == 'dollar'){
                    discount_cost = discount_value             
                }
                // console.log(discount_cost)
                // current_money -= discount_cost
            }

            if(is_service_charge){
               service_charge_cost = current_money * {service_charge} / 100
            }

            $(".print_total").html(  "Total: <b style='color:yellow;font-size:1.2em'>$" + ((current_money  - discountTotalItem - discount_cost)*(1+{tax}) +service_charge_cost).toFixed(2) + "</b>").show(500)     
            
        }

    }

    // delete item
    window.delete_item = function() {
        item = currentElement + note_delimiter + note;
        $('.cancelItem').click();
        updateCart(item, 0, current_position);
    };

    var avoid_list = new Array('Add', 'No', 'Less', 'Steam', '1', '2', '3', '4', '5', '$0.50', '$1.00', '$2.00', '$3.00', '$4.00', '$5.00', '$6.00');

    var quanlity_list = new Array('$0.50', '$1.00', '$1.50', '$2.00', '$3.00', '$4.00', '$5.00', '$6.00');

    inList = false

    window.deleteLastNote = function() {
        inList = false
        note = $('#item_note').val();
        newList = note.split(",");
        newList.pop();
        $('#item_note').val(newList.join());        
    }

    $("#add_stuff button").click(function() {
        
        contain = $.trim($(this).text());        

        note = $('#item_note').val();

        var countPass = 0;
        
        if (note.length > 1 && !inList){
            if(note.charAt(note.length-2)!=', ')
                note += ', '
            inList = false
        }

        // if( note.charAt(note.length-1)!=' ' )
        //     note += ' '

        // for quanlity_list  
        if (quanlity_list.indexOf(contain) > -1) {
            
            if( note.charAt( note.length-1 ) != ':' && !inList ) {
            
                if( note.charAt( note.length-1 ) == ',' || note.charAt( note.length-2 ) == ','){
                    note += ' Add ' +contain + ': '
                }else{
                    note += ', Add ' +contain + ': '
                }
            }
            inList = true        
        }else{
            countPass++
        }

        // for avoid_list 
        if (avoid_list.indexOf(contain) > -1){    
            // console.log("inside avoid_list" +contain) 

            if( note.charAt( note.length-1 ) != ':' && !inList  ){
                // for $
                if( note.charAt( note.length-1 ) != ',' && note.charAt( note.length-2 ) != ',' )
                    note += ', '

                if( isNaN(contain) ){
                    note += contain + ' '                    
                }else{
                    // number
                    note += contain + ' for '                    
                }
            }
            inList = true
        }else{
            countPass++
        }

        if( note.charAt(0)==',' ){
            if( note.charAt(1)==' ' )
                note = note.slice(2)
            else
                note = note.slice(1)
        }

        if( countPass == 2 )
            note += ' '

        $('#item_note').val(note);

        $("#item_note").focus()
    })

    window.changeNoteContent = function(content, add_all_content){
        if( add_all_content ){
            $("#item_note").val(content)
        }else{
            $("#item_note").val(function(index, val){
                return val + content
            })
        }
    }

    // save item from cart order
    $(".saveItem").click(function() {
        var item_object = getItemInfo_without()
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

        if ($("#checkedTime").prop("checked")) {
            $("#checkedTime").prop("checked", false);
            var item_price = $item_change_list[current_elementLocal[0]];
            if (typeof item_price != 'undefined') {
                current_elementLocal[2] = ' ' + item_price;
                current_elementLocal = current_elementLocal.join(':');
                currentElement = current_elementLocal;

                if (!(note.indexOf("DINNER Meal") > -1 || note.indexOf("LUNCH Meal") > -1)) {
                    if (note.length > 1)
                        note += ", ";

                    note += ($eating_time == 'lunch') ? "DINNER Meal" : 'LUNCH Meal';
                }

            } else {
                // create not from menu
                //alert('sorry')
            }
        }

        var note_parts = note.split(", ");

        // extra stuff on note
        for (var j = 0; j < note_parts.length; j++) {
            if (note_parts[j].length > 3) {

                if (note_parts[j].indexOf(".00:") > -1 || note_parts[j].indexOf(".50:") > -1) {
                    // split each part

                    var partDetail = note_parts[j].split(':');
                    if (partDetail[1].length > 2) {
                        priceDetail = parseFloat((partDetail[0].split('$'))[1]);
                        titleDetail = 'Add ' + partDetail[1].trim() + ' for(' + item_object.name + ')';

                        // add to cart
                        code = 9 + Math.floor(Math.random() * 9999);
                        newElement = "Xtra" + code + ": " + titleDetail + ": " + priceDetail +
                            ": #42f4f1___customNote";
                        addItem(newElement, 1);
                    }
                }
            }

        }

        note = note.replace(/:/g, "-");

        item = currentElement + note_delimiter + note;

        cart_value[ item_object.position ] = quanlity
        cart_key[ item_object.position ] = item_object.code +": "+ item_object.name +": "+item_object.price +": "+item_object.color + note_delimiter + note;
        showCart();
        //updateCart(item, quanlity);
    });

    $("#decrement").click(function() {
        value = $("#add_quanlity").val();
        value = parseInt(value);
        if (value < 1)
            value = 1;
        $("#add_quanlity").val(value - 1);
    });

    $("#increment").click(function() {
        value = $("#add_quanlity").val();
        value = parseInt(value);
        $("#add_quanlity").val(value + 1);
    });

    $("#add_quanlity").change(function() {
        //alert(this.val())
    });

    window.itemTool = function(type, element, value, position) {
        switch (type) {
            case 'plus':
                updateCart(element, value + 1, position);
                break;
            case 'minus':
                updateCart(element, value - 1, position);
                break;
            case 'delete':
                updateCart(element, 0, position);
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
        current_position = position;
		itemName = itemName.trim()

        inList = false
        $(".note_list").hide()
        $("#button_list_place").html('')
        // search name to show note list
        // console.log("showTool")
        if( note_item_name_list.indexOf(itemName) > -1 ){
            note_list =note_item_notes_list[ note_item_name_list.indexOf(itemName) ]            
            if( note_list.length > 1 ){
                
                var note_category = note_list.split(',')
                
                for( var i=0; i < note_category.length; i++){
                    
                    $("." + note_category[i]).show()
                }
            }
        }       
        

        currentElement = element;
        current_quanlity = cart_value[position]

        $("#add_quanlity").val(current_quanlity);

        //$('#add_quanlity').html(add_quanlity);

        $('#item_note').val(note);
        $('.modal-title2').html("<b>" + itemName + "</b>");

        $("#myModal2").modal();
    }

    $("#item_note").on("keypress",function(){
            inList = false
    })

    window.showNoteInCart = function(element) {
        $(element).hide();
        $(element).next().show(500);
    };

    window.saveTakeNote = function(element, item) {

        note_content = $(element).val();

        for (i = 0; i < cartLength; i++) {
            code_from_cart = cart_key[i].split(note_delimiter);
            code_from_item = item.split(note_delimiter);

            if (code_from_cart[0] == code_from_item[0]) {

                cart_key[i] = code_from_cart[0] + note_delimiter + note_content;
                //alert(note_content + split_note[0])
                break;
            }
        }
    }

    window.addInCart = function(item) {
        addItem(item, 1);
        showCart();
    };

    // window.deleteInCart = function(item) {
    //     deleteItem(item);
    //     showCart();
    // }

    $(".default").css("font-size", "1.2em").addClass("text-primary");

    // get table
    $("#getTable").click(function() {             
        is_paid = false
        first_step_finish();        
    });

    window.onOffPayment = function( turnKey ) {
        $("#listCategory, #middle_menu").fadeToggle(100);
        $(".onOffPaymentbutton").fadeToggle();
        show_payment_option(turnKey);
        payment_processing = turnKey;
        showCart();
    }

    $("#closePaymentWindow").click( function() {
        onOffPayment(false);
    })

    //doPayment
    $("#doPaymentStep1").click(function(){
        onOffPayment(true);
    })

    $("#doPaymentStep2").click(function(){        
        show_payment_option(false)        
        is_paid = true
        first_step_finish();        
    })

    const addon = ()=>{
        console.log(cart_extra)

        //update old items
        db.items.where( {time: addon_key} ).toArray(function(item2){
            for( i = 0; i < item2.length; i++ ){
                if( item2[i].quantity != cart_value[i] ){
                    // update quantity of item
                    db.items.update( item2[i].itemID, {"quantity": parseInt(cart_value[i])}  )
                }
            }           

            if( item2.length < cart_value.length ) {
                // update same item
                for( i = item2.length; i < cart_value.length; i++ ){
                    for( j = 0; j < item2.length; j++ ){
                        // if(  )
                    }
                }
            }
        })

        // add on new items to 
        if( addon_item_num < cart_value.length){
            
            indertDBItem(addon_item_num, addon_key)

            // update dumpicate order
            db.items.where( {time: addon_key} ).toArray(function(item2){                
                var delete_count = 0
                for( i = item2.length -1 ; i >= 0; i-- ){                
                    for( j = 0; j < i - delete_count ; j++){                        
                        if( 
                            i!= j 
                            && item2[i].code == item2[j].code
                            && item2[i].note == item2[j].note
                            && item2[i].note_list == item2[j].note_list                        
                        ){
                            db.items.update( item2[j].itemID, {"quantity": item2[j].quantity + item2[i].quantity  }  )
                            db.items.delete(item2[i].itemID)
                            delete_count++                        
                            break;
                        }                        
                    }
                }           

            })

            //     if( item2.length < cart_value.length ) {
            //         // update same item
            //         for( i = item2.length; i < cart_value.length; i++ ){
            //             for( j = 0; j < item2.length; j++ ){
            //                 // if(  )
            //             }
            //         }
            //     }
            // })

        }

        setTimeout( function(){
            clearFinish()
        }, 200);
        
        
    }
    // end addon

    window.first_step_finish = function(){
        alert(234);return
        if (cartLength < 1) {
            displayModal("<span style='color:red'>Notice</span>",
                "<h3>Please add at least 1 item before submitting !!!</h3>");
            return
        }

        // addon
        if( addon_key > 10 ){            
            addon()
            return
        }
        

        $listString = '<h4><u>Please review the order before continuing (<span style="color:blue">';
        if (cartLength == 1)
            $listString += cartLength + ' item ';
        else
            $listString += cartLength + ' items ';

        $listString += '</span>)</u></h4>';

        for (i = 0; i < cartLength; i++) {
            parts = cart_key[i].split(':');
            $listString += '<b><span style="color:red">(' + cart_value[i] + ')</span>' + parts[1] +
                '</b><br>';
        }

        $('#itemListShow').html($listString);
        
        $('.select2way').hide();
        $('#submitButton').hide();

        // get exist table
        $(".modal-title").html("Type of Order")
        
        selectOption(table_exist_list)			
        
    }
    // end first step

    window.selectOption = function(dataList) {
        var table_option = '';
        $('input[name=dineOrTogo]').prop('checked', false);
		
        var iNum = 0; 

        for(var i = 0; i < table_list.length; i++){			
            var checked = '';   // check first input            
			var next_line = ''; // next line line

			if (!dataList.includes(table_list[i])) {
				checked = (++iNum == 1) ? "checked" : '';
				next_line = (iNum % 7 == 0) ? "<br/>" : '';
				table_option += '<input ' + checked +
					' type="radio" name="table_number" id="number_'+table_list[i]+'" value="'+table_list[i]+'"/><label for="number_'+table_list[i]+'">&nbsp;'+( (table_list[i] < 10)? '0'+table_list[i] : table_list[i] )+'&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>' + next_line;
			} 
		}
		
        $("#target_table_number").html(table_option);
        $("#myModalType").modal();
    }
    //end select option


    // manage show off 
    $('#dineOrTogoControl input[name=dineOrTogo]').click(function() {

        // hide review
        $('#itemListShow').html('');

        package_input = '';

        var $type = $('input[name=dineOrTogo]:checked').val();

        $('div .select2way').hide();

        switch ($type) {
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


    $('#submitButton').click(function() {
        var $dineOrTogo = $('input[name=dineOrTogo]:checked').val();
        var valid_selected = "";

        switch ($dineOrTogo) {
            case 'dine':
                var table_number = $('input[name=table_number]:checked').val();
                package_input = 'dine--' + table_number;
                valid_selected = table_number;
                
                table_exist_list.push( parseInt(table_number))
                
                break;

            case 'togo':
                name = $('#togo_addName_text').val();

                if (name.length < 1) {
                    name = "togo";
                } else
                    $('.select2way input[name=target_customer_name]').next().html('');

                valid_selected = name;

                package_input = 'togo--' + name;
                break;

            case 'delivery':
                address = $('.select2way input[name=target_customer_address]').val();
                valid_selected = address;

                if (address.length < 10) {
                    $('.select2way input[name=target_customer_address]').next().html(
                        '<b style="color:red">Invalid Address</b>');
                    return;
                } else {
                    $('.select2way input[name=target_customer_address]').next().html('');
                }
                package_input = 'delivery--' + address;
                break;
        }
        $('.closeModalType').click();

        if (valid_selected.length < 1) {
            displayModal("Notice",
                "<h4 style='color:blue;'>Please choose type to submit again. <br><br><br>Thank you !!! </h4>"
            );
            return;
        }

        finishOrder();
    });
    
    const indertDBItem = (start, keyCode) =>{

        var split_note = [];
        var split_data = [];
        var split_stuff = [];
        var note = '';
        var code = '';
        var name = '';
        var price = 0.0;
        var color = '';
        var group = '';
        discount_type = "";
        discount = 0;

        // create items
        // U4: Udon Shrimp Soup: 12.99: #cc7d37___chinese__note__tester ok

        let discount_item_position;
        let discount_type_item;
        let discount_value_item;
        let discount_quantity_item;        

        for(var i = start; i  < cartLength; i++){
            split_note = cart_key[i].split( note_delimiter )
            
            note = '';
            if( typeof split_note[1] !== "undefined")
                note = split_note[1];

            // get data
            split_data = split_note[0].split(": ");
            code = split_data[0];
            name = split_data[1];
            price = parseFloat(split_data[2]);
            
            split_stuff = split_data[3].split('___');
            color = split_stuff[0];
            group = split_stuff[1];

            discount_item_position = findIndexDiscountItem(i);
            discount_type_item = (discount_item_position > -1) ? cart_discount[discount_item_position].type : "";
            discount_value_item = (discount_item_position > -1) ? cart_discount[discount_item_position].value : 0;
            discount_quantity_item = (discount_item_position > -1) ? cart_value[i] : 0;

            quantity_credit = quantity_cash = 0;

            if(is_paid){          

                if( payment_option == 'credit' ){
                    quantity_credit = cart_value[i]
                }else{
                    quantity_cash = cart_value[i]
                }
            }    
                // console.log(payment_option)

            // search note
            // note_list
            var noteList = "";

            for(cartNum = start; cartNum < cart_extra.length; cartNum++){            
                if( cart_extra[cartNum].code == i ){
                    noteList = JSON.stringify( cart_extra[cartNum].itemList )
                    break;
                }
            }    

            db.items.put({
                'time': keyCode,
                'code': code,
                'name': name,
                'price': price,
                'color': color,
                'group': group,
                'quantity': cart_value[i],
                'quantity_paid': 0,                
                'quantity_credit': quantity_credit,
                'quantity_cash': quantity_cash,              
                'status': "kitchen",  
                'note': note,
                'note_list': noteList,                
                'discount_type': discount_type_item,
                'discount_value': discount_value_item,
                'discount_quantity': discount_quantity_item,                
            })            
        }
    }

    const sleep = (ms) => {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    const clearFinish = ()=>{
        $('#select2way .select2way input[type=text]').val('');

        clearData();

        //contact with cashier page if this is child page
        if (self == top) {
            // is parent
            $('#openTableList').html('');
            //displayModal("<h3 style='color:blue;font-weight:bld;'>Data saved</h3>", "<h3>You can make new order now !!!</h3>");
        } else {
            parent.showCashierPage(data);
            $("#sidemenuId").hide()
        }
            
        $("#loadingSpin").hide();
        $("#getTable").show();

        $("#loadingSpin").hide();
        $("#getTable").show();
    }

    // finish order
    window.finishOrder = function() {

        // print_to_kitchen
        var print_to_kitchen = $('input[name=print_to_kitchen]:checked').val();
        
        package_input = $.trim(package_input);        
        
        //++orderID, time, print_to_kit, package_input, note_delimiter
        // save to DB
        var current_time = (new Date()).getTime(); 
        
        var package_array = package_input.split('--')
        var payment_type = "kitchen"
        var table_type = package_array[0]

        if(is_paid){
            payment_type = "payment"
            
            var payment_option = $("#payment_option input[type=radio]:checked").val()
            // console.log("--"+payment_option+"--")
            if( payment_option!= 'credit' && payment_option!= 'cash' ){
                table_type = payment_option
                payment_option = 'credit'
            }

            // for save items
            var quantity_credit = 0
            var quantity_cash = 0
        }

        // create Order
        db.orders.put({
            time: current_time,
            print_to_kitchen: print_to_kitchen,
            type: payment_type,
            table_type: table_type,
            table_info: notNull(package_array[1]),
            service_charge: is_service_charge,
            discount_type: discount_type,
            discount: discount_value
        })

        indertDBItem(0, current_time)
       
        clearFinish()
    };
    //end finish order
    
    $('.showTablePage').hide();

    $('.orderPage').click(function() {
        $('.showTablePage').hide();
        $('.mainPage').show();
    });

    window.notNull = function(value, bool){
        if( typeof value !== "undefined")
            return (bool) ? true : value
        else
            return (bool) ? false : ""
    }

    $('#countTurn').click(function() {
        $.ajax({
            type: "POST",
            url: '{site_url}loading',
            data: {
                'type': 'loading_turn_list'
            },
            success: function(data) {

                if (data.length > 4) {
                    displayModal("Waiter Turn", data);
                }
            },
            error: function(err) {
                // alert(err)
            }
        });
    });


    window.displayModal = function($title, $content) {
        changeModalTitle($title);
        changeModalBody($content);
        $("#myModal").modal();
    };

    window.changeModalTitle = function($title) {
        $(".modal-title").html($title);
    }

    window.changeModalBody = function($content) {
        $(".modal-body1").html($content);
    };

    $('#mytable').click(function() {        
        run_payment = true
        getMytableData(true)
    });

    window.getMytableData = function(returnData) {      
        $.ajax({
            url: '{site_url}mytable',
            type: 'post',
            data: {},
            success: function(data) {

                $my_table_offline = data

                if (returnData)
                    $('#myTablePage').html(data);

            },
            error: function(err) {
                if (returnData) {
                    displayModal("<h2>Notice",
                        "Internet disconnects... New orders will be updated later !</h2>"
                    );
                }
            }
        });
        

        if (returnData) {
            $('.mainPage').hide();
            $('.showTablePage').show();
        }

    }

    //setting time for eating from lunch to dinner
    setInterval(function() {        

        if ($eating_time != "dinner") {
            var date_time = new Date();
            var h = date_time.getHours();
            var m = date_time.getMinutes();            
            // auto refesh
            if (h == 15 && m > 31) {
                // refesh page
                //window.location.assign("{site_url}waiter");
                location.reload();
            } else if (h == 15 && m > 0 && m < 30) {
                $("#alert_refesh").show();
                //auto refresh
                if (cartLength < 1) {
                    //window.location.assign("{site_url}waiter");
                    location.reload();
                }
            }

        }
        
        checkAccount();

        // get data from my table	
        getMytableData(false)

        if( run_payment && !$internet_fail) done_payment()

    }, 6000);

    payment_list = []
    run_payment = true

    window.makePayment = function(element, key){
        var select_input = $(element).prev().prev()
        if( !select_input.is(":checked") ){
            select_input = $(element).prev().prev().prev().prev()
        }

        payment_list.push({ "id": key, "time":key, "payment_kind": select_input.val() })
        $(element).parent().fadeOut("slow")
    }

    window.done_payment = function(){
        // console.log(payment_list.length)
        if(payment_list.length > 0){
            run_payment = false
            // console.log(payment_list.length)
            for( var i = payment_list.length -1; i > -1; i--){
                // if(!payment_list[i])
                //     continue

                empty_list = true
                
                if( payment_list[i].key < 9999 ){
                    empty_list = false;
                    continue;          
                }

                var temp = i    
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {'type':'update_pay_a_part', 'itemList': payment_list[temp].time, 'discount_price':0, 'discount_type':' ', 'methodType': payment_list[temp].payment_kind},
                    success: function (data) {                            
                        
                        payment_list.splice(temp ,1) 
                        
                        if(temp==0){
                            if(empty_list)
                                payment_list = []  
                            run_payment = true
                        }
                        
                    },
                    error: function (err) {
                            // alert(err)
                            console.log("error at done payment")  
                    
                    }
                });
            }    
        }
    }

    window.loadPayment = function(element){
        $(element).next().show(500)
        $(element).hide(200)
    }

    window.checkAccount = function() {
        // reload page
        $.ajax({
            type: "POST",
            url: '{site_url}loading',
            data: {
                'type': 'checkAccount'
            },
            success: function(data) {
                
                if (data == 'no') {
                    location.reload();
                } else {
                    if (data != 'yes') {
                        location.reload();
                    }
                }
            },
            error: function(err) {
                // alert(err)

            }
        });
    }

    // change color of quanlity
    window.setQuantity = function(element, quantity) {
        $(".number_text").removeClass("number_text_bg");
        $(element).addClass("number_text_bg");
        quantity_number = quantity;
    };

    if (self != top) {
        $('#allTop div.cashier_link').html(
            '<span style="font-weight: bolder;"><a href="{site_url}waiter">Old Design</a> </span>');
    }

    // hide old design at cashier
    if (self != top){
        $("#allTop").hide()
        $("#sidemenuId").hide()        
    }

    $("#hide_bar").click(function(){
        $("#allTop").hide(500)
    })

    // add to side menu
    $("#sidemenu_entry_section").html($('.entry_section').html())

    window.printKitchenJSON = function(key){
		open('POST', "{site_url}loading/printkitchen_json", {"printKey":key}, '_blank');
	}

	window.printOrderJSON = function(key){
		open('POST', "{site_url}loading/printorder_json", {"printKey":key, "cashier_name": "trungdinh", "add_table":"", "split_num":0, "discount_percent":0, "discount_type":""}, '_blank');
    }
    
    // change for small screen
    if( $(window).width() <= 1024 ){
        $("#checkOutPage h3 span").eq(0).html("&nbsp")
        $("#control_bar button").css("padding","0px")
        $("#search_input").css({"width":"62%", "fontSize":"0.8em"})
        $("#search_button").css("width","34%")
    }

    window.add_item_for_sub = function(ele){
        
        var found = false
        //add sub item to last position of item cart

        // add if position of cart exist
        for(i=0; i < cart_extra.length; i++){            
            if( cart_extra[i].code == cart_key.length-1 ){

                // remove if sub item exist inside itemList
                var found_inside = false
                for( j=0; j < cart_extra[i].itemList.length; j++ ){
                    if( cart_extra[i].itemList[j].title == $(ele).text() ){
                        cart_extra[i].itemList.splice(j,1)
                        found_inside = true
                        break
                    }
                }

                // add if sub item exist inside itemList
                if(!found_inside)
                    cart_extra[i].itemList.push( { title:$(ele).text(), price: parseFloat(ele.value) } )

                found = true
                break;
            }
        }

        // add if position of cart does not exist
        if(!found){
            cart_extra.push( 
                {   code: cart_key.length-1, 
                    itemList: [ { title:$(ele).text(), price: parseFloat(ele.value) } ] 
                }
            )
        }

        showCart()
        // console.log(cart_extra)
        
    }

});


// end main function 
</script>