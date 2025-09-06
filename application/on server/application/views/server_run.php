
<link rel="stylesheet" href="{assets}css/server.css">
<div style="display:none">{table_name_list}</div>


<div class="mainPage" id="allTop" style="margin-top:10px;">
    <div class="cashier_link">
        <span class="pull-left">
            <div style="float:left">    
                <ul class="nav nav-tabs" style="text-align: right">
                    <li class="dropdown">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#"
                            style="color:#000000;font-weight: bolder;">
                            Tools
                            <span class="caret"></span>
                        </a>

                        <ul class="dropdown-menu">


                            <?php if($is_manager):?>
                            <li><a href="{site_url}main">Manager</a></li>
                            <?php endif;?>
                            <li><a href="{site_url}waiter">Refesh</a></li>
                            <!--li><a href="javascript:void(0)" id="trig">Testing Sound</a></li-->
                            <?php if($counting_turn):?>
                            <li><a href="javascript:void(0)" id="countTurn">Count Turn</li>
                            <?php endif; ?>

                            <li><a href="javascript:void(0)" class="showMorePrint">Instant Print</a></li>

                            <li><a href="javascript:void(0)" class="cleanOrder">Clean Order</a></li>

                            <li><a href="{site_url}login/logout">Log Out</a></li>
                        </ul>
                    </li>                
                </ul>
            </div>                            
        </span>
        <span class="pull-right">
            <div style="float:left;margin-right:320px;">
                <span class="more_tool">
                    <button class="btn-success" style="font-size:1.2em">Show More</button>
                </span>
                <span style="display:none" class="more_tool">
                    <a href="#" class="btn btn-info" id="hide_bar">
                        Hide this toolbar
                    </a> &nbsp;                                

                    <?php if($timecheck):?>
                    <a href="{site_url}timecheck" class="btn btn-info">
                        Time Check
                    </a>
                    &nbsp;
                    <?php endif;?>

                    <?php if($submenu):?>

                    <a href="{site_url}" class="btn btn-info">
                        Other Design
                    </a>
                    &nbsp;
                    <?php endif;?>

                    <a href="{site_url}cashier" class="btn btn-info">Link to Cashier</a>

                    <button class="btn-success" style="font-size:1.3em">&nbsp;Hide&nbsp;</button>
                </span>


            </div>
            <div style="float:left">
                <span>
                    <img src="{assets}images/avatar.jpg"
                        style="border-radius:50px;width:35px;padding-bottom: 10px;padding-right: 5px; " />
                </span>
                <span style="font-weight: bolder;font-size: 1.3em;">
                    {waiter_name}
                </span>
                &nbsp;&nbsp;&nbsp;
                <a href="login" title="Log Out" alt="Log Out">
                    <span class="glyphicon glyphicon-log-out" style="font-size:1.5em"></span>
                </a>
            </div>
            <br clear="both" />
        </span>

    </div>
    <br class="clear" />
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
        <div id="printBody">123</div>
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

                <!-- search 1  -->
                <div id="search_form">
                    <div class="">
                        <span style="font-size:1.3em;"><input type="text" id="search_input"
                                placeholder="Input food name" style="width:76%;">
                            <button type="button" class="btn btn-danger" id="search_button" style="width:22%;">Add
                                Item</button>

                    </div>
                </div>
                <!-- end search -->

                <div id="category">
                    <div class="row" style="padding-left:13px;">
                        <?php
							$bgArray = array(
								'success', 
								'info', 								
								'warning',
								'primary',
								
								'secondary',
								'danger',
								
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
											<div class="btn btn-'.$bgArray[$i].' col-sm-5 categories_button">
												<div style="padding-top:4px;font-weight:bold;" class="common22"><span>'.($count++).'. '.$value.'</span></div>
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
											
											$table_name = str_replace(array("Vietnamese","Spring Roll","spring Roll","shrimp","Pork Meatball","Lemon Grass","Bubble Tea","Grilled","Vn"), array("VN","S/Roll","S/Roll","Shrimp","MeatBall","","","","VN"), $item['name']);
											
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

        <div class="col-sm-6">
            <h3 class="well well-sm" style="background-color:#af0e0e" align="center">
                <span class="pull-center common">Sub Menu</span>
                <span class="pull-right common button_submit hand" id="mytable">My Table</span>                
            </h3>
            <div class="form-inline" id="submenu">

            </div>
        </div>

        <!--end subMenu -->

        <!-- cart order -->
        <div class="col-sm-3">
            <div id="checkOutPage">

                <h3 class="well well-sm" style="background-color:#af0e0e" align="center">
                    <span class="pull-center common">Cart</span>
                    <span class="pull-left common button_submit hand" id="showMoreAdd">Func</span>

                    <span class="pull-right common button_submit hand" id="getTable">Submit <span id="number-item"
                            style="font-weight: bolder;color:red;"></span> </span>

                    <button type="button" class='icon-spinner icon-spin icon-large pull-right' id="loadingSpin"
                        style="display:none;"></button>


                </h3>

                
                <div class="form-inline">
                    <div style="padding-top:1px;margin-bottom:15px;" align="right">
                        
                        <!-- SHOW PRINT TO KITCHEN OR NOT -->
                        <!-- <span style="display:none"> -->
                            <span style="display:none;cursor: hand;cursor: pointer;" class="add_more_feature">
                                <input type="radio" name="print_to_kitchen" value="print" id="print_to_kit"
                                    checked="checked" />
                                <label for="print_to_kit" style="cursor: hand;cursor: pointer;"><b>Print</b></label>&nbsp;
                                <input type="radio" name="print_to_kitchen" value="no_print" id="no_print_to_kit" />
                                <label for="no_print_to_kit" style="cursor: hand;cursor: pointer;"><b>No Kitchen
                                        Print</b></label>&nbsp;
                            </span>
                        <!-- </span>     -->
                        <!-- END SHOW PRINT TO KITCHEN OR NOT -->

                        <button type="button" class="btn btn-danger add_more_feature" id="showCustom"
                            style="display:none;">Custom</button>

                        <button type="button" class="btn btn-danger add_more_feature" id="showAddon"
                            style="display:none;">Add on</button>

                        <div id="addonList" style="display:none;margin-top:15px;"></div>
                    </div>
                </div>


                <div id="add_item_form" style="padding-bottom: 5px;">
                    <div class="form-inline">
                        <input type="text" class="form-control" id="inputName" placeholder="Name of new item"
                            style="width:12em;">
                        <div class="form-group">
                            <div class="input-group">
                                <div class="input-group-addon">$</div>
                                <input type="text" class="form-control" id="inputAmount" placeholder="Amount"
                                    style="width:80px;" onkeyup="inputAmount(this,event)">
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger" id="addCustom">Add</button>
                    </div>
                </div>
                

                <div align="right" style="margin-bottom:5px;display:none" id="control_bar">
                    <button class="btn btn-primary print_total" style="font-weight:bolder;font-size:1.1em;display:none;"></button> &nbsp;
                    <button class="btn btn-danger cleanOrder" style="font-weight:bolder;font-size:1.1em;">Clean
                        Order</button> &nbsp;
                    <button class="btn btn-danger showMorePrint" style="font-weight:bolder;font-size:1.1em">Instant
                        Print</button>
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

	$cart_key_pass = [];
    $cart_value_pass = [];
    $addon_key_pass = "";
    $package_input_pass = "";
    $print_to_kitchen_pass = "";
    $code_number = "";
    $paided = "";

    $array_save_json = [];

    window.saveDataOffline = function(){
        sessionStorage.setItem('offline_list', JSON.stringify($array_save_json) );
    }

    window.getDataOffline = function(){
        if( sessionStorage.getItem('offline_list') ){
            $array_save_json = JSON.parse( sessionStorage.getItem('offline_list') );
        }else{
            $array_save_json = [];
        }
        
    }

    // get $array_save_json from sessionStorage
    getDataOffline()

    $my_table_offline = "";

    $number_array = []

	var cart_key = [];
    var cart_value = [];

    var cartLength = 0;
    var currentElement = "";
    var table_name = "";
    var add_on = false;
    var status_of_add_table_button = true;
    var addon_key = 0;

    var note_delimiter = "__note__";
    var group_delimiter = "___";

    var submit_type = '';

    var package_input = '';

    var quantity_number = 0;

	// auto complete
    var availableTags = [{multitags}];
    // check internet	
    $internet_fail = false;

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

    

    $("#search_input").autocomplete({
        source: availableTags
    });

    var category_touch = ""
    var note_item_name_list = []
    var note_item_notes_list = []

    // get sub category
    $("#category a").click(function() {

        var note_list = $(this).attr("alt");
        category_touch = note_list    

        var attribute = $(this).attr("ref");
        quantity_number = 1;

        var $content = $("#" + attribute).html();

        // open dialog
        //displayModal("Select item", $content+"<br clear='both'>");
        $('#submenu').html($content);
        console.log($($content).contents().find('a'))//.contents().find("a").html("123"))
        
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
        console.log(inList)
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

    setInterval(function() {
        $.ajax({
            url: '{site_url}loading',
            type: 'post',
            data: {
                'type': 'internet_check'
            },
            success: function(data) {

                $internet_fail = false;

                if ($array_save_json.length > 0) {
                    for (k = $array_save_json.length - 1; k > -1; k--) {
                        $cart_key_pass = JSON.parse($array_save_json[k].cart_key);
                        $cart_value_pass = JSON.parse($array_save_json[k].cart_value);
                        $addon_key_pass = $array_save_json[k].addon_key;
                        $package_input_pass = $array_save_json[k].package_input;
                        $print_to_kitchen_pass = $array_save_json[k].print_to_kitchen;
                        $paided = $array_save_json[k].paided ;

                        finish_submit_offline(k);
                    }
                }

            },
            error: function(err) {
                $internet_fail = true;
            }
        });
    }, 1000);


    // loading alert waiter when food is ready or size of tablet
    setInterval(function() {

        <?php if ($waiter_alert): ?>
            loadlink(); // this will run after every ? seconds
        <?php endif; ?>

    }, 8000);

    // sound to alert waiter
    $('<audio id="chatAudio"><source src="{assets}extend/notify.ogg" type="audio/ogg"><source src="{assets}extend/notify.mp3" type="audio/mpeg"><source src="{assets}extend/notify.wav" type="audio/wav"></audio>')
        .appendTo('body');

    $(".cleanOrder").on("click", function() {
        clearData();
    });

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
        if ($internet_fail) {
            // no internet
            var $key_array = $(".print_" + key).html()
            $key_array = JSON.parse($key_array);

            var array_key_temp = []
            var array_value_temp = []

            for (var i = 0; i < $key_array.length; i++) {
                array_key_temp.push($key_array[i].code + ":" + $key_array[i].name + ":" + $key_array[i]
                    .price)
                array_value_temp.push($key_array[i].quatity)
            }
            instantPrint(array_key_temp, array_value_temp, package)
        } else {
            open('POST', "{site_url}loading/printorder", {
                "printKey": key,
                "cashier_name": cashier_name,
                'keyList': '',
                'discount_percent': 0,
                'discount_type': ''
            }, '_blank');
        }
    };

    // print kitchen ticket
    window.printForKitchen = function(key, package) {
        if ($internet_fail) {
            // no internet
            var $key_array = $(".print_" + key).html()
            $key_array = JSON.parse($key_array);

            var array_key_temp = []
            var array_value_temp = []

            for (var i = 0; i < $key_array.length; i++) {
                array_key_temp.push($key_array[i].code + ":" + $key_array[i].name + ":" + $key_array[i]
                    .price)
                array_value_temp.push($key_array[i].quatity)
            }
            instantPrintKitchen(array_key_temp, array_value_temp, package)
        } else {
            open('POST', "{site_url}loading/printkitchen_ticket", {
                "printKey": key
            }, '_blank');
        }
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

    window.loadOrderBackOffline = function(key){
        cart_key = JSON.parse($array_save_json[key].cart_key)
        cart_value = JSON.parse($array_save_json[key].cart_value)
        cartLength = cart_key.length
        showCart();           
        $('.orderPage').click(); 
    }

    window.printOrderOffline = function(key, $package) {
        instantPrint(
            JSON.parse($array_save_json[key].cart_key),
            JSON.parse($array_save_json[key].cart_value),
            $package
        )
    }

    window.printForKitchenOffline = function(key, $package) {
        instantPrintKitchen(
            JSON.parse($array_save_json[key].cart_key),
            JSON.parse($array_save_json[key].cart_value),
            $package
        )
    }

    window.instantPrint = function($array_key_temp, $array_value_temp, $package) {

        var content = "";
        var food_name = "";
        var food_cost = "";
        var food_val = 0;

        var table = "<table>";

        var subTotal = 0;
        var n = $array_key_temp.length

        for (var i = 0; i < n; i++) {
            food_info = $array_key_temp[i].split(":");
            food_name = food_info[1];
            food_cost = food_info[2].trim();

            food_val = $array_value_temp[i];

            table += "<tr><td style='width:15%'>" + food_val + "</td><td style='width:65%'>" + food_name +
                "</td><td style='width:20%;text-align:right'>$" + ((food_cost * food_val).toFixed(2)) +
                "</td></tr>";

            subTotal += food_cost * food_val;

            content += $array_key_temp[i] + "--" + $array_value_temp[i] + "</n>";
        }
        table += "<tr><td colspan=3><hr></td></tr>";
        table += "<tr><td colspan='2'>Sub Total</td><td style='width:20%;text-align:right'>$" + subTotal
            .toFixed(2) + "</td></tr>";

        table += "<tr><td colspan='2'>Tax</td><td style='width:20%;text-align:right'>$" + (subTotal * $tax)
            .toFixed(2) + "</td></tr>";

        var total = subTotal * (1 + $tax);

        table += "<tr><td colspan='2'>Total</td><td style='width:20%;text-align:right'>$" + (total).toFixed(
            2) + "</td></tr>";

        table += "<tr><td colspan=3><hr></td></tr>";

        if (typeof $package !== "undefined") {
            table += "<tr><td colspan=3><div align='right'><b>" + $package + "</b></div><hr></td></tr>";
        }

        table +=
            '<tr><td colspan="3" style="font-size:1.2em;" align="center"> <div style="padding:4px 0px 5px 0px">THIS TOTAL DOES NOT INCLUDE <b>TIP</b><div style="padding-top:5px">THANK YOU !!!</div></div></td></tr> ';

        table += '<tr><td>Tip</td><td style="padding-left:45px;">Amount</td><td>Total</td></tr> ';

        table += "<tr><td>18%</td><td style='padding-left:45px;'>$" + (total * 0.18).toFixed(2) +
            "</td><td>$" + (total * 1.18).toFixed(2) + "</td></tr>";

        table += "<tr><td>20%</td><td style='padding-left:45px;'>$" + (total * 0.2).toFixed(2) +
            "</td><td>$" + (total * 1.2).toFixed(2) + "</td></tr>";

        table += "<tr><td>25%</td><td style='padding-left:45px;'>$" + (total * 0.25).toFixed(2) +
            "</td><td>$" + (total * 1.25).toFixed(2) + "</td></tr>";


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

    $(".showMorePrint").on("click", function() {
        instantPrint(cart_key, cart_value, "")
    });

    $("#showMoreAdd").click(function() {
        $(".add_more_feature").fadeToggle(1000);
        // hide custom
        $("#add_item_form").hide();

        //hide addon
        $("#addonList").hide();
    });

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


    // for add on item
    $('#showAddon').click(function() {
        if( $internet_fail ){

        }else{
            // get list table to add
            $.ajax({
                url: '{site_url}loading',
                type: 'post',
                data: {
                    'type': 'getTableList'
                },
                success: function(data) {
                    var tableList =
                        "<select class='form-control' onchange='addon(this.value)' style='font-size:1.3em;'><option>--Please Select--</option>" +
                        data + "</select>";
                    add_on = true;
                    $('#addonList').html(tableList).show();
                }
            });

        }
        

    });

    window.addon = function(value) {
        addon_key = value;
    };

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

    // check amount input
    window.inputAmount = function(element, event) {
        //$('#inputAmount').keyup(function(event){

        value = $(element).val();
        //alert('-'+value+'-')
        if (!$.isNumeric(value)) {
            $(element).val('');
        } else {
            if (event.code.toLowerCase() == "backspace") {
                value = value.slice(0, -1);
            } else {
                if (value.indexOf('.') > -1) {
                    value.replace('.', '');
                    value = parseFloat(value);
                    value = value * 10;
                    value = value.toFixed(2);
                } else {
                    value = value / 100;
                }
            }

            $(element).val(value);
        }
    };

    // hide or show custom item
    $('#showCustom').click(function() {
        $('#inputName, #inputAmount').val('');
        $('#add_item_form').toggle(500);
    }).trigger('click');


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

            $('#showCustom').click();
        }
    });


    // show dialog
    window.clearData = function() {
        cart_key = [];
        cart_value = [];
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

        $('input[name=print_to_kitchen]').eq(0).prop("checked", true);
    };

    window.addItemToCart = function(element) {        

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
    };

    window.deleteItem = function(item) {

        for (i = 0; i < cartLength; i++) {
            if (cart_key[i] == item) {
                if (cart_value[i] > 1) {
                    cart_value[i] -= 1;
                } else {
                    cart_value.splice(i, 1);
                    cart_key.splice(i, 1);
                    cartLength -= 1;
                    // checkOutButton();
                }
                break;
            }
        }
    };

    window.updateCart = function(item, quanlity, position) {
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

    window.showCart = function() {

        str = "";

        var $color = "#FFFACD";

        var car_display = (cartLength > 0) ? '(' + cartLength + ')' : '';
        $('#number-item').text(car_display);

        var total = 0;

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

            total += parseFloat(aKey[2]) * parseInt(cart_value[i]);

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
                str +=
                    "<li class='list-group-item ' style='padding:18px;color:red,font-size:1.2em;background-color:" +
                    $color + "'><span class='badge' style='font-size:1em;'>" + cart_value[i] + " x $" +
                    aKey[2] +
                    "<div style='padding-top:5px;'><span class='glyphicon glyphicon-minus showhand' onclick='itemTool(\"minus\",\"" +
                    item[0] + "\"," + cart_value[i] +
                    ","+i+")' >&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-trash showhand' onclick='itemTool(\"delete\",\"" +
                    item[0] +
                    "\",0,"+i+")'>&nbsp;</span>&nbsp;&nbsp;&nbsp;&nbsp;<span class='glyphicon glyphicon-plus showhand' onclick='itemTool(\"plus\",\"" +
                    item[0] + "\"," + cart_value[i] +
                    ","+i+")'></span></div></span>  <input type='checkbox' value='"+ (cart_value[i]*aKey[2]) +"' onclick='checkprice(this)' />  &nbsp;&nbsp;<a style='font-size:1.1em;display:inline' href='#' onclick='showTool(\"" +
                    item[0] + "\",\"" + note + "\",\"" + aKey[1] + "\","+i+")'>" + (i + 1) + "." + noteColor +
                    aKey[1] + "</a></li>";
            }

        }

        if (total > 0) {
            total += total * {tax};
            total = total.toFixed(2);

            current_total = total
            current_price = 0

            str =
                "<li class='list-group-item ' style='color:red,font-size:1.2em;background-color:white;font-weight:bolder'>Subtal + Tax :   <span style='color:red'>$" +
                total + "</span></li>" + str;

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
        
        current_price = parseFloat(current_price)

        var price = parseFloat( $(element).val() )*(1+{tax})
        if( $(element).is(":checked") ){
            if( current_price == parseFloat(current_total) )
                current_price = 0

            current_price += price
            // $(element).prop("checked", true)
        }else{
            // uncheck
            current_price -= price
            // $(element).prop("checked", false)
        }
        var total = $("#current_price li:eq(0) span").html()
        if(current_price.toFixed(2) == "0.00" || current_price.toFixed(2) == "-0.00"){
            $(".print_total").hide(500)    
        }else{
            current_price = current_price.toFixed(2)
        
            $(".print_total").html(  "Sub Total: <b style='color:yellow;font-size:1.2em'>$" + current_price + "</b>").show(500)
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
        console.log("save item")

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
        current_position = position
		itemName = itemName.trim()

        inList = false
        $(".note_list").hide()
        $("#button_list_place").html('')
        // search name to show note list
        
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

    window.deleteInCart = function(item) {
        deleteItem(item);
        showCart();
    }

    $(".default").css("font-size", "1.2em").addClass("text-primary");


    $table_exist_list = "";

    // get table
    $("#getTable").click(function() {

        if (cartLength < 1) {
            displayModal("<span style='color:red'>Notice</span>",
                "<h3>Please add at least 1 item before submitting !!!</h3>");
            return;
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

        if (addon_key > 0) {
            // $("#target_table_number").val(addon_key);

            //package_input = 'dine--'+addon_key;

            finishOrder();
        } else {

            $('.select2way').hide();
            $('#submitButton').hide();

            // get exist table
            if ($internet_fail) {
                selectOption($table_exist_list)
            } else {
                $(".modal-title").html("Type of Order")
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'loading_exist_table'
                    },
                    success: function(dataList) {
                        // unecheck 3 radio
                        $table_exist_list = dataList;
                        selectOption($table_exist_list)
                    },
                    error: function(err) {
                        selectOption($table_exist_list)
                    }
                });
            }
        }
    });

    window.selectOption = function(dataList) {
        var table_option = '';
        $('input[name=dineOrTogo]').prop('checked', false);
        var i = 0; 
		
		<?php foreach($table_name_list as $item): ?>
            var tempString = '*' + '<?=$item; ?>' + '*';
			var checked = '';
			var next_line = '';

			if (dataList.indexOf(tempString) < 0) {
				checked = (++i == 1) ? "checked" : '';
				next_line = (i % 7 == 0) ? "<br/>" : '';
				table_option += '<input ' + checked +
					' type="radio" name="table_number" id="number_<?php echo $item; ?>" value="<?php echo $item; ?>"/><label for="number_<?php echo $item; ?>">&nbsp;<?php echo ($item < 10)? '0'.$item:$item; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>' + next_line;
			}; 
		<?php endforeach; ?>
		
        $("#target_table_number").html(table_option);
        $("#myModalType").modal();
    }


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
                $table_exist_list += table_number + "*"
                break;

            case 'togo':
                name = $('#togo_addName_text').val();

                if (name.length < 3) {
                    //$('.select2way input[name=target_customer_name]').next().html('<b style="color:red">Invalid Name or Phone Number</b>');
                    name = "togo";
                } else
                    $('.select2way input[name=target_customer_name]').next().html('');

                //name = name + ' ' +Math.floor(Math.random() * 100);

                //name = $('.select2way input[name=target_customer_name]').val();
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

    // finish order
    window.finishOrder = function() {

        // print_to_kitchen
        var print_to_kitchen = $('input[name=print_to_kitchen]:checked').val();

        //$("#getTable").hide();
        //$("#loadingSpin").show();

        package_input = $.trim(package_input);
        if (package_input.length < 8) {
            if (addon_key.length < 3) {
                displayModal("Notice",
                    "<h4 style='color:blue;'>Server is busy. <br><br>Please do again.<br><br>Thank you !!! </h4>"
                )
                return;
            }
        }

        if ($internet_fail) {

            $array_save_json.push({
                'cart_key': JSON.stringify(cart_key),
                'cart_value': JSON.stringify(cart_value),
                'addon_key': addon_key,
                'package_input': package_input,
                'print_to_kitchen': print_to_kitchen
            })

            $('#select2way .select2way input[type=text]').val('');
            clearData();
            $(".add_more_feature").fadeOut();
            $('#addonList').html('');
            displayModal("<h2 style='color:blue;font-weight:bld;'>Notice",
                "Internet disconnected... <br>Please don't use CASHIER page untill internet be back!<br>You can print from My Table Tag on Sub Menu Bar</h2>"
            );

        } else {
            
            $.ajax({
                url: '{site_url}loading',
                type: 'post',
                data: {
                    'type': 'save_cart',
                    'cart_key': cart_key,
                    'cart_value': cart_value,
                    'addon': addon_key,
                    'note_delimiter': note_delimiter,
                    'package_input': package_input,
                    'print_to_kit': print_to_kitchen
                },
                success: function(data) {
                    if (data.indexOf("invalid") > -1) {
                        displayModal("<span>Notice</span>",
                            "<h4>This table was reserved. Please set up to another table</h4>"
                        );
                    } else if (data.indexOf("no_create") > 0) {
                        displayModal("<span>Notice</span>",
                            "<h4>Server is busy. Could you submit order again?</h4>");
                    } else {
                        $('#select2way .select2way input[type=text]').val('');

                        clearData();

                        $(".add_more_feature").fadeOut();

                        //contact with cashier page if this is child page
                        if (self == top) {
                            // is parent
                            $('#addonList').html('');
                            //displayModal("<h3 style='color:blue;font-weight:bld;'>Data saved</h3>", "<h3>You can make new order now !!!</h3>");
                        } else {
                            parent.showCashierPage(data);
                        }

                    }

                    $("#loadingSpin").hide();
                    $("#getTable").show();
                    //alert(data)

                },
                error: function(request, status, error) {
                    alert("Disconnect with Internet");
                    
                }

            });
        } // does not submit because internet fail

        $("#loadingSpin").hide();
        $("#getTable").show();

    };

    window.finish_submit_offline = function(index) {

        if (!$number_array.includes(index)) {
            // make sure not duplicate in cart
            $number_array.push(index)
            if ($array_save_json.length == $number_array.length) {
                $array_save_json = [];
                $number_array = [];
            }
        } else {
            return false
        }

        var temp_id = index

        $.ajax({
            url: '{site_url}loading',
            type: 'post',
            data: {
                'type': 'save_cart',
                'cart_key': $cart_key_pass,
                'cart_value': $cart_value_pass,
                'addon': $addon_key_pass,
                'note_delimiter': note_delimiter,
                'package_input': $package_input_pass,
                'print_to_kit': $print_to_kitchen_pass
            },
            success: function(data) {
                if (data.indexOf("invalid") > -1) {
                    // fail	
                } else if (data.indexOf("no_create") > 0) {
                    // failt	
                } else {
                    //success
                    console.log(payment_list)
                    for (var j = 0; j < payment_list.length; j++) {
                        console.log(temp_id)
                        if (payment_list[j].id == temp_id) {
                            payment_list[j].time = data
                            break;    
                        }
                    }
                    
                    //console.log(index + data)
                    $array_save_json.splice(index, 1)

                    // save $array_save_json to sessionStorage
                    saveDataOffline()
                }

            },
            error: function(request, status, error) {
                // fail
            }

        });
    }

    $('.showTablePage').hide();

    $('.orderPage').click(function() {
        $('.showTablePage').hide();
        $('.mainPage').show();
    });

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

        if ($internet_fail && returnData) {
            $string_temp = ""

            if ($array_save_json.length > 0) {
                for (k = $array_save_json.length - 1; k > -1; k--) {

                    if (($array_save_json[k].addon_key).length > 0) {
                        $addon = "Add on " + $array_save_json[k].addon_key
                    } else {
                        $addon = $array_save_json[k].package_input

                    }

                    $string_temp += '<div><h4><b>For ' + $addon +'</b> &nbsp;&nbsp;'+
                                    '<button onclick="printForKitchenOffline(' + k + ', `' + $addon +'`)">Print Kitchen</button>&nbsp;&nbsp;'+
                                    '<button onclick="printOrderOffline(' + k +', `' + $addon +'`)">Print Receipt</button>&nbsp;&nbsp;'+
                                    '<button onclick="loadOrderBackOffline(' + k +')">Load Order Back</button>&nbsp;&nbsp;'+
                                    '<button onclick="loadPayment(this)" class="btn btn-primary">Load Payment Tool</button>'+
                                    '<span style="border:2px solid blue;display:none">'+
                                       '<input type="radio" name="payment'+k+'" checked="checked" value="credit" id="creditpayment'+k+'"/>&nbsp;'+
                                       '<label for="creditpayment'+k+'">Credit</label> &nbsp;&nbsp;'+
                                       '<input type="radio" name="payment'+k+'" value="cash" id="cashpayment'+k+'"/>&nbsp;'+
                                       '<label for="cashpayment'+k+'">Cash</label>&nbsp;&nbsp;'+
                                       '<button class="btn btn-primary" onclick="makePayment(this, '+k+')">Pay</button></span>'+
                                    '</h4><div class="" style="width:50%;"><table class="table table-striped table-bordered table-hover">'+
                                        '<thead><tr><th style="width:8%">Code</th><th style="width:4%">Quantity</th><th>Name</th></tr></thead><tbody>'

                    $cart_key_pass_temp = JSON.parse($array_save_json[k].cart_key);
                    $cart_value_pass_temp = JSON.parse($array_save_json[k].cart_value);

                    if ($cart_key_pass_temp.length > 0) {
                        $n = $cart_key_pass_temp.length
                        for (h = 0; h < $n; h++) {
                            // loop item
                            $keyList = $cart_key_pass_temp[h].split(": ")
                            $string_temp += '<tr onclick="this.style.color=`red`"><td>' + $keyList[0] +
                                '</td><td>' + $cart_value_pass_temp[h] + '</td><td>' + $keyList[1] +
                                '</td></tr>'
                        }
                    }

                    $string_temp += '</tbody></table></div><hr></div>'

                }
            }

            $string_temp = $string_temp + $my_table_offline

            $('#myTablePage').html($string_temp);
        } else {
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
        }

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
    }

    $("#hide_bar").click(function(){
        $("#allTop").hide(500)
    })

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

});

// end main function 
</script>