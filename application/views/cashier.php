<?php if ($barcode_config): ?>
    <div><input type="text" style="width:0.01px;height:0.01px;" id="scanner" /></div>
<?php endif; ?>
<style>
    .tableImage {
        margin: 10px;
        float: left;
        text-align: center;
        height: 230px;
    }
    #loading_page>.tableImage {
        width: 170px;
        height: 300px;
        position: relative;
        overflow: visible;
        margin-left: 12px !important;
        margin-right: 30px !important;
    }
    #loading_page>.tableImage:not(.offline-card) .table_number {
        font-size: 5.2em !important;
    }
    #loading_page>.tableImage:not(.offline-card) span.timing_count {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 102px;
    }
    #loading_page>.tableImage:not(.offline-card) .cashier-order-total-tab {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 126px;
        margin-left: auto !important;
        margin-right: auto !important;
    }
    #loading_page>.tableImage:not(.offline-card) a[onclick*='printOrder'],
    #loading_page>.tableImage:not(.offline-card) .kitchen_print {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 66px;
        margin: 0 !important;
    }
    #loading_page>.tableImage:not(.offline-card) a[onclick*='ask_payment_way'],
    #loading_page>.tableImage:not(.offline-card) a[onclick*='ask_payment_delivery'] {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 38px;
        margin: 0 !important;
    }
    #loading_page>.tableImage:not(.offline-card) img.tableImage {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        bottom: 7px;
        margin: 0 !important;
    }
    .online-view-pay-wrap {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 10px;
        text-align: center;
    }
    .cashier-view-pay-btn {
        padding: 2px 10px;
        font-weight: bold;
        font-size: 0.85em;
    }
    .cashier-native-total {
        font-size: 1.2em !important;
        font-weight: bold !important;
        color: #c9302c !important;
        background: #fff;
        width: 110px;
        display: inline-block;
    }
    .cashier-togo-total-clean {
        background: transparent !important;
        width: auto !important;
        display: inline !important;
        padding: 0 !important;
    }

    .rcorners3 {
        border-radius: 25px;
        background: url({assets}images/paper.gif);
        background-position: left top;
        background-repeat: repeat;
        padding: 20px;
    }

    .refund_confirm {
        display: none;
    }

    #loading_page div {
        font-size: 1.2em;
        cursor: hand;
        cursor: pointer;
        margin-right: 20px;
        border: 1px black #ffffff
    }

    #switch_loading {
        display: none
    }

    .hideRow {
        display: none;
    }

    .handRow {
        cursor: hand;
        cursor: pointer;
    }

    .fl {
        float: left;
    }

    .clear {
        clear: both;
    }

    #allTable {
        font-size: 1.2em;
    }

    .hand {
        cursor: hand;
        cursor: pointer;
    }

    .tableBox {
        display: none;
        border-style: double;
        margin: 5px;
        padding: 5px;
        border-bottom: 4px solid black;
        background-color: lightgrey;
    }

    .kitchen_print {
        display: inline;
    }

    #loading_frame {
        display: none;
    }

    #cashierShow {
        display: none;
    }

    iframe {
        overflow: hidden;
    }

    .textDecoration {
        text-decoration: line-through;
        color: blue;
        font-size: 0.8em;
    }


    .large.tooltip-inner {
        max-width: 300px;
        width: 300px;
    }


    [data-tip] {
        position: relative;

    }

    [data-tip]:before {
        content: '';
        /* hides the tooltip when not hovered */
        display: none;
        content: '';
        border-left: 5px solid transparent;
        border-right: 5px solid transparent;
        border-bottom: 5px solid #1a1a1a;
        position: absolute;
        top: 30px;
        left: 35px;
        z-index: 8;
        font-size: 0;
        line-height: 0;
        width: 0;
        height: 0;
    }

    [data-tip]:after {
        display: none;
        content: attr(data-tip);
        position: absolute;
        top: -35px;
        left: 0px;
        padding: 5px 8px 10px;
        background: #1a1a1a;
        color: #fff;
        z-index: 9;
        font-size: 1em;
        height: 18px;
        line-height: 18px;
        -webkit-border-radius: 3px;
        -moz-border-radius: 3px;
        border-radius: 3px;
        white-space: nowrap;
        word-wrap: normal;
    }

    [data-tip]:hover:before,
    [data-tip]:hover:after {
        display: block;
    }
</style>

<link rel="stylesheet" href="{assets}css/slidebars.css">
<link rel="stylesheet" href="{assets}css/stylebars.css">

<link rel="stylesheet" href="{assets}css/jquery.calculator.css">

<script src="{assets}js/jquery.print.min.js"></script>
<!--script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.4/angular.min.js"></script!-->
<script src="{assets}js/angular.min.js"></script>

<div>
    <form>
        <div style="margin:10px 0px 10px 0px;">
            <!-- <div align="center" style="margin-bottom: 15px;">
			
		</div> -->

            <div style="float:left;padding-left:3px;">
                <!-- <button class="js-toggle-bottom-slidebar" id="TopOf" style="height:50px;width:100px;">
				<span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>&nbsp;&nbsp;
				<b>Menu</b>
			</button> -->


                <img src="{assets}images/section/message.gif" style="width:100px;" class="hand" id="message_id" />

                <input type="text" id="basicCalculator" style="width:0.01px;height:0.01px;">

                <a class="btn btn-primary" style="border: 2px solid red;border-radius: 100px;height:62px;width:62px;font-weight:bolder;font-size:1.2em;background-color:#3b65d1" id="addOnOrder" onclick="addonOrder()">Add<br>On</a>

                <a href="{site_url}cashier/index/new" class="btn btn-primary" style="border: 2px solid red;border-radius: 20px;height:62px;width:80px;font-weight:bolder;font-size:1.2em;background-color:#3b65d1">New <br>Version</a>

                <a href="javascript:void(0)" id="serverShow">
                    <image src="{assets}images/section/waiter.jpg" class="img-circle" height="60px" width="60px" />
                </a>

                <a href="javascript:void(0)" id="cashierShow">
                    <image src="{assets}images/section/cashier.jpg" class="img-circle" width="60px" height="60px" />
                </a>

                <span id="cashier_photo">
                    <img src="{assets}images/cashier.png" style="height: 60px;" />
                </span>



            </div>
            <div style="float:right;margin-bottom: 10px;margin-top:20px;">
                <span id="offline_indicator" style="display:none; background-color:#dc3545; color:white; font-weight:bold; font-size:1.1em; padding:8px 15px; border-radius:8px; border: 2px solid #8b0000; box-shadow: 0px 0px 10px #dc3545;">&#10060; OFFLINE</span> &nbsp;&nbsp;
                <button type="button" class="btn btn-info" id="re_print">Re Print</button> &nbsp;&nbsp;
                <button type="button" class="btn btn-success" id="tip_management">Tip Management</button> &nbsp;&nbsp;
                <button type="button" class="btn btn-danger" id="switch_loading">Return</button> &nbsp;&nbsp;

            </div>
            <br clear="both" />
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

        <div off-canvas="slidebar-4 bottom push">
            <div style="float:left;">

                <button type="button" class="btn btn-info" role="button" id="refund_button">Refund</button> &nbsp;&nbsp;

                <a href="{site_url}waiter" class="btn btn-danger" role="button">Waiter</a> &nbsp;&nbsp;

                <?php if ($is_manager): ?>
                    <!--a href="{site_url}manager" class="btn btn-info" role="button">Manager</a>&nbsp;&nbsp; -->

                    <a href="{site_url}main" class="btn btn-success" role="button">Main</a>&nbsp;&nbsp;
                <?php endif; ?>
                <a href="{site_url}slideshow" target="_blank" class="btn btn-warning" role="button">Slide Show</a>&nbsp;&nbsp;

                <a href="javascript:start_kitchenAlarm()"><img src="{assets}images/sound.jpg" style="height:40px;" /> </a> - Kitchen Alert -
                <a href="javascript:stop_kitchenAlarm()"><img src="{assets}images/nosound.jpg" style="height:40px;" /></a>
            </div>

            <div style="float:right">
                <!--button type="button" class="btn btn-primary" id="trig" >Testing Sound</button-->
                <a href="{site_url}cashier" class="btn btn-warning" role="button">Refesh</a> &nbsp;&nbsp;

                <!-- <span><button type="button" class="btn btn-primary doneday">Done a day</button></span> &nbsp;&nbsp;> -->

                <a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>&nbsp;&nbsp;

                <button class="js-toggle-bottom-slidebar btn btn-danger">Close Menu</button>&nbsp;&nbsp; &nbsp;&nbsp;

            </div>


            <br clear="both">
            <hr>

            <style>
                .contact_width {
                    width: 800px;
                }
            </style>

            <div style="padding-left:5px;">
                <div>
                    <input type="checkbox" ng-model="contact_form" id="contactCheck" />
                    <label for="contactCheck" style="font-size:1.2em;font-weight:bolder;">Contact</label>
                </div>

                <div ng-show="contact_form">

                    <div class="row contact_width">
                        <div class="col-md-12 bg-primary" ng-repeat="row in contentTable track by $index" style="font-size:1.1em;">
                            <div ng-if="row.ACT == 'server' ">
                                <b style="color:yellow">(F)</b>: {{row.CONTENT}}
                            </div>
                            <div ng-if="row.ACT != 'server' " align="right">
                                <b style="color:red">(A)</b> {{row.CONTENT}}
                            </div>
                        </div>
                        <div style="padding-top:20px;">
                            <input type="text" style="height:30px; font-size:1.2em;width:655px;margin-top:5px;color:#000000" required ng-model="texting" placeholder="Enter your message" />
                            <button type="submit" class="btn btn-primary" style="height:30px; width:140px;  font-size:1.1em; padding-bottom:25px;">Send</button>
                        </div>

                    </div>

                </div>
            </div>

        </div>

        <div align="right">


        </div>

        <div style="display:none;" id="method_way">
            <div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">

                <label class="radio-inline">
                    <input type="radio" name="methodPayName" value="credit" checked>Credit
                </label>
                <label class="radio-inline">
                    <input type="radio" name="methodPayName" value="cash">Cash
                </label>

                <!--{more_service}
		<label class="radio-inline">
	      <input type="radio" name="methodPayName" value="{key}" >{value}
	    </label>		
		{/more_service}-->

            </div>

        </div>

        <div style="display:none;" id="barcode_complete">
            <div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">
                <div style="float:left">
                    <div style="padding-left:10px;"><button class="btn btn-primary btn-lg" onclick="close_order('credit')">Credit</button></div>
                    <div><img src="{assets}barcode/icon/credit.png" /></div>
                </div>
                <div style="float:right">
                    <div style="padding-left:10px;"><button class="btn btn-warning btn-lg" onclick="close_order('cash')">Cash</button></div>
                    <div><img src="{assets}barcode/icon/cash.png" /></div>
                </div>
                <br clear="both" />
            </div>
        </div>

        <!-- DELETE ITEM Modal -->
        <div class="modal fade" id="myModal_itemDelete" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title modal-title3">
                            <h3 class="action_form_title">Delete Item</h3><br>
                            <hr>
                        </h4>
                        <div class="form-group" style="padding-left: 15px;">
                            <label>Reason: </label>
                            <input type="text" id="delete_item_reason" style="width:450px;font-size:1.7em;" />
                            <input type="hidden" id="delete_item_code" />
                            <div id="delete_item_error" style="color:red;font-size: 1.2em;margin-top:15px;"></div>
                            <button class="btn btn-primary virtual_keyboard" style="margin-top:10px;">Virtual Keyboard</button>
                            <div id="virtual_keyboard_delete" style="display:none"></div>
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

        <!-- DONE DAY -->
        <!-- Modal -->
        <div class="modal fade" id="myModalDoneday" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title modal-title1">Would you like to be done all today?</h4>
                    </div>
                    <div class="modal-body">
                        <button type="button" class="btn btn-default doneAllday" data-dismiss="modal">Done</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>
                </div>

            </div>
        </div>

        <a data-toggle="modal" href="#myModalDoneday" id="showAlert" style="display: none;">show alert</a>

        <!-- END DONE DAY -->

        <!-- Modal -->
        <div class="modal fade" id="myModalRefund" role="dialog">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title modal-title1">Refund Order<br>
                            <hr>
                        </h4>
                        <div class="form-group" style="padding-left: 15px;">
                            <div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">
                                <label>
                                    <span style="width:150px;">Amount</span> <input type="text" name="methodRefund" id="refund_amount">
                                </label>
                                <label>
                                    <span style="width:150px;">Reason</span> <input type="text" name="methodRefund" id="refund_reason">
                                </label>
                            </div>

                            <div style="margin-top:10px;color:red" class="refund_confirm">&nbsp;</div>
                        </div>
                    </div>
                    <div class="modal-body">
                        <button type="button" class="btn btn-default" id="refund_submit">Submit</button>
                        <button type="button" class="btn btn-default refund_confirm" id="refund_submit_confirm" data-dismiss="modal">Confirm</button>
                        <button type="button" class="btn btn-default cancel_submit" data-dismiss="modal">Cancel</button>
                    </div>
                </div>

            </div>
        </div>
        <!-- END Modal Refund-->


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
                                <input type="radio" id="all_order" name="discount_print_type" value="all" checked />
                                <label for="all_order">All Others</label>
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                <input type="radio" id="part_order" name="discount_print_type" value="part" />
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
                        <button type="button" class="btn btn-default paypart_done">Submit</button>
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
        <div style="font-size: 1.2em;display:none;margin-bottom:10px;" id="error_info"><a href="{site_url}cashier" style="color:red;">Please click here to update Data in case</a> - <span id="error_info2" style="color:blue;"></span></div>

        <!-- FOR PRINT option from server page -->
        <div style="display:none" id="print_option">
            <input type="radio" id="noprint" name="print_option_name" value="noprint" checked>&nbsp;<label for="noprint">No Print</label><br>
            <input type="radio" id="kitchen" name="print_option_name" value="kitchen">&nbsp;<label for="kitchen">Kitchen Ticket</label><br>
            <input type="radio" id="order" name="print_option_name" value="order">&nbsp;<label for="order">Bill Ticket</label><br>
            <input type="radio" id="kitchen_order" name="print_option_name" value="kitchen_order">&nbsp;<label for="kitchen_order">Both Kitchen and Bill Ticket</label><br><br>
            <input type="button" value="Submit" onclick="printOption()" class="btn btn-primary" />
        </div>
        <!-- END FOR PRINT option from server page -->

        <div>
            <div id="loading_frame">
                <iframe src="{site_url}{server_link}" id="frameClass" scrolling="yes" frameBorder="0"></iframe>
            </div>

            <div class="fl rcorners3" id="loading_page" style="width:100%;margin-bottom:200px;"></div>

            <div id="loading_page2" style="width:100%;display: none;"></div>

            <div id="payment_list" style="display:none;margin-bottom:200px;">&nbsp;</div>

            <div align="right">
                <a href="#TopOf"><button type="button" class="btn btn-default" aria-label="Left Align">
                        <span class="glyphicon glyphicon-arrow-up glyphicon-align-left" aria-hidden="true"></span>
                    </button></a>
            </div>
        </div>

        <div style="display:none;">
            <div id="printBill">
                <div align="center">{restaurant_info}</div>
                <hr>
                <div>Cashier: {username}</div>
                <div><?php echo date("m-d-Y H:i:s") ?></div>
                <hr>
                <div id="printBody">123</div>
            </div>
        </div>

        <br class="clear">

        <!-- FOR side menu ENTRY SECTION -->
        <div class="entry_section hidden">
            <p style="margin:5px 0 10px 0"><b>Cashier Section</b></p>

            <p style="padding-left:25px;">
                <a href="javascript:start_kitchenAlarm()"><img src="{assets}images/sound.jpg" style="height:20px;" /> </a> - Kitchen Alert -
                <a href="javascript:stop_kitchenAlarm()"><img src="{assets}images/nosound.jpg" style="height:20px;" /></a>
            </p>

            <ul>

                <!-- <li><a href="javascript:void(0)" id="refund_button" class="showMorePrint">Refund</a></li> -->

                <?php if ($timecheck): ?>
                    <!-- <li><a href="{site_url}timecheck">
                        Time Check
                </a></li> -->
                <?php endif; ?>

                <li><a href="login" title="Log Out" alt="Log Out">
                        <span class="glyphicon glyphicon-log-out" style="font-size:1.1em"></span>&nbsp; Log Out</a>
                </li>

            </ul>
        </div>

        <!---------------------------End of Cashier Page-------------------------->



        <!--div style="display: none">
	<form id="myform" method="post" action="{site_url}loading/printorder" >
		<input name="textPrint" id="textPrint" />
	</form>
</div-->
    </form>

    <script>
        $(function() {

            // reset for cashier.. not homepage
            localStorage.setItem("table_index", null);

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

            var barcode = 0;

            var time_order_detail = 0;

            var action_form = '';

            var totalOrder = 0;
            var repeat_tooltip_max = 0;

            // create virtual keyboard
            keyboard_virtual = '1234567890qwertyuiopasdfghjklzxcvbnm';
            combo_character = "<hr><div style='margin-top:10px;margin-left:3px;'>";

            for (i = 0; i < keyboard_virtual.length; i++) {

                switch (i) {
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
                combo_character += "<button class='btn btn-primary btn-lg' style='margin-right:6px;padding:13px 17px;font-size:22px;'>" + keyboard_virtual[i] + "</button>";
            }

            combo_character += `</div>
		<div style='margin-top:13px;margin-left:30px;'>
			<button class='btn btn-info btn-lg' style='width:250px;font-size:22px'>Space</button> 
			<button class='btn btn-danger btn-lg' style='font-size:22px'>Back Space</button> 
			<button class='btn btn-success btn-lg' style='font-size:22px'>Hide</button> 
		</div>`;

            // virtual keyboard for togo and delivery
            $('#virtual_keyboard_delete').html(combo_character);

            $('#virtual_keyboard_delete button').click(function() {
                var character = $(this).html();

                var parent = $(this).parent().parent();

                if (parent.attr('id') == 'virtual_keyboard_delete') {
                    // delete
                    var element = $('#delete_item_reason');
                } else {
                    // another
                    //var element = $('#togo_addName_text');
                }

                var input_content = element.val();

                switch (character) {
                    case "Space":
                        element.val(input_content + ' ');
                        break;

                    case "Back Space":
                        element.val(input_content.slice(0, -1));
                        break;

                    case "Hide":
                        $(".virtual_keyboard").show().next().hide();
                        break;

                    default:
                        element.val(input_content + character);
                }
            });

            $('.virtual_keyboard').click(function() {
                $(this).hide().next().show();
            });

            // end virtual keyboard

            // set current time to after hour to refesh when done payment
            window.get_current_time = function() {
                var current_time = new Date();
                var $curH = current_time.getHours();
                var $curM = current_time.getMinutes();
                var $curS = current_time.getSeconds();
                return ($curH * 3600 + $curM * 60 + $curS);
            }

            current_time = get_current_time();

            window.instantPrint = function($list_item) {

                var content = "";
                var food_name = "";
                var food_cost = "";
                var food_val = 0;
                var $tax = {tax}
                var table = "<table>";

                var subTotal = 0;
                var n = $list_item.length

                for (var i = 0; i < n; i++) {

                    food_name = $list_item[i].name;
                    food_cost = $list_item[i].price;

                    food_val = $list_item[i].quantity;

                    table += "<tr><td style='width:15%'>" + food_val + "</td><td style='width:65%'>" + food_name +
                        "</td><td style='width:20%;text-align:right'>$" + ((food_cost * food_val).toFixed(2)) +
                        "</td></tr>";

                    subTotal += food_cost * food_val;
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

            $('.doneday').click(function() {
                $('#myModalDoneday').modal();
            });

            $('.doneAllday').click(function() {
                window.location.assign("{site_url}manager/closeday/{user}");
            });

            $("#switch_loading").click(function() {

                // refesh after 1 hours
                $time = 3600; // 1 hour
                if ((get_current_time() - current_time) > $time) {
                    window.location.assign("{site_url}cashier");
                    return;
                }

                $("#loading_page2,#payment_list").html('').hide();
                $("#loading_page").fadeIn(3000);
                $('#loading_frame').hide();

                $('#re_print, #tip_management, #switch_loading').show();
                $(this).hide();

                //$(this).hide();
                // reset list after returning
                keyList = [];
                priceList = [];
                switch_loading = 0;
                subtotal_global = 0;
            });

            $('.discount_input').keypress(function() {
                $(this).prev().prop("checked", true);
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

            window.showCloseTable = function() {
                $('.tableBox').hide(1000);
                $('.tableImage').show();
            }

            window.printOrderSplit = function(split_num) {
                showCloseTable();

                if ((discount_price > 0 && discount_print_type == "all" && keyList.length > 0) || (discount_price > 0 && discount_type == 'dollar' && discount_print_type != "part")) {
                    open('POST', "{site_url}loading/printorder_with_discount", {
                        "printKey": time_order_detail,
                        "cashier_name": "{cahsier_name}",
                        'keyList': keyList,
                        'discount_percent': discount_price,
                        'discount_type': discount_type,
                        'split_num': split_num
                    }, '_blank');
                } else {
                    open('POST', "{site_url}loading/printorder", {
                        "printKey": time_order_detail,
                        "cashier_name": "{cahsier_name}",
                        'keyList': keyList,
                        'discount_percent': discount_price,
                        'discount_type': discount_type,
                        'split_num': split_num
                    }, '_blank');
                    console.log('keyList:' + keyList)
                }

            }
            window.printOrder = function(key, element) {
                $(element).addClass('textDecoration');
                $deliver_percent_more = $('#percent_for_delivery').val();
                //console.log(discount_price+","+discount_type)

                showCloseTable();

                if ((discount_price > 0 && discount_print_type == "all" && keyList.length > 0) || (discount_price > 0 && discount_type == 'dollar' && discount_print_type != "part")) {
                    open('POST', "{site_url}loading/printorder_with_discount", {
                        "printKey": key,
                        "cashier_name": "{cahsier_name}",
                        'keyList': keyList,
                        'discount_percent': discount_price,
                        'discount_type': discount_type
                    }, '_blank');
                } else {
                    open('POST', "{site_url}loading/printorder", {
                        "printKey": key,
                        "cashier_name": "{cahsier_name}",
                        'keyList': keyList,
                        'discount_percent': discount_price,
                        'discount_type': discount_type,
                        'deliver_percent_more': $deliver_percent_more
                    }, '_blank');
                }
            };

            window.printOrder_json2 = function(key, element) {
                $(element).addClass('textDecoration');
                if (discount_price > 0 && discount_print_type == "all")
                    discount_print_all = 1;
                else
                    discount_print_all = 0;

                open('POST', "{site_url}loading/printorder_json", {
                    "printKey": key,
                    "cashier_name": "{cahsier_name}",
                    'keyList': keyList,
                    'discount_percent': discount_price,
                    'discount_type': discount_type,
                    'discount_print_all': discount_print_all
                }, '_blank');

            };

            window.printOrder_json = function(key) {

                if (discount_price > 0 && discount_print_type == "all")
                    discount_print_all = 1;
                else
                    discount_print_all = 0;

                open('POST', "{site_url}loading/printorder_json", {
                    "printKey": key,
                    "cashier_name": "{cahsier_name}",
                    'keyList': keyList,
                    'discount_percent': discount_price,
                    'discount_type': discount_type,
                    'discount_print_all': discount_print_all
                }, '_blank');

            };

            window.printMergeOrder = function(key, add_table, element) {
                $(element).addClass('textDecoration');

                showCloseTable();
                open('POST', "{site_url}loading/printorder", {
                    "printKey": key,
                    "add_table": add_table,
                    "cashier_name": "{cahsier_name}",
                    'keyList': keyList,
                    'discount_percent': discount_price,
                    'discount_type': discount_type
                }, '_blank');

            };

            // print kitchen ticket
            window.printForKitchen = function(key) {
                showCloseTable();
                open('POST', "{site_url}loading/printkitchen_ticket", {
                    "printKey": key
                }, '_blank');
            };

            // print payment list
            window.printOrder2 = function(key) {
                open('POST', "{site_url}loading/print_payment2", {
                    "printKey": key,
                    "cashier_name": "{cahsier_name}",
                    'keyList': '',
                    'discount_print_type': 'part',
                    'discount_percent': 0
                }, '_blank');
            };

            window.changeTable = function(key) {
                showCloseTable();
                time_key = key;
                var table_option = '';
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'loading_exist_table'
                    },
                    success: function(dataList) {

                        var i = 0;
                        <?php foreach ($table_name_list as $item): ?>
                            var tempString = '*' + '<?= $item; ?>' + '*';
                            var checked = '';
                            var next_line = '';

                            if (dataList.indexOf(tempString) < 0) {
                                checked = (++i == 1) ? "checked" : '';
                                next_line = (i % 7 == 0) ? "<br/>" : '';
                                table_option += '<input ' + checked + ' type="radio" name="table_number" id="number_<?php echo $item; ?>" value="<?php echo $item; ?>"/><label for="number_<?php echo $item; ?>">&nbsp;<?php echo ($item < 10) ? '0' . $item : $item; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>' + next_line;
                            };
                        <?php endforeach; ?>

                        table_option += `<br><br><input type="radio" name="table_number" id="new_table" value="100">&nbsp;Togo Pick up Name &nbsp;<input type="text" oninput="this.value= this.value.replace(/[^a-zA-Z0-9 ]/g, '') " id="new_table_input" onkeyup="addNewTable(this)" />`;

                        $("#submitButton").show();
                        submit_type = "change_table_number";

                        displayModal("Change Table Number", table_option);
                    },
                    error: function(err) {
                        // alert(err)

                    }
                });
            }

            window.addNewTable = function(element) {
                $('#new_table').prop("checked", true)
                $('#new_table').val($(element).val());
            }

            window.page_title = function() {
                return "cashier";
            }

            window.addon = function(key, insideRecord = false) {

                if (insideRecord)
                    $("#serverShow").click();

                $("#serverShow").click();
                sessionStorage.setItem("table_index", key);
                document.getElementById("frameClass").contentWindow.call_from_parent_orderLoading()
                closeTable();
            }

            window.loadlink = function() {

                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'loading_for_cashier',
                        'array_time': array_time
                    },
                    success: function(data) {
                        // empty (file is cleaned)... no_valid_record: don't search any record
                        if (data == 'empty_data') {
                            if (loaded) window.location.assign("{site_url}cashier");
                            return;
                        } else if (data == 'no_valid_record')
                            return;

                        loaded = true;

                        $("#loading_page").append(data);

                        var table_list = $("#loading_page .table_list_show").html();
                        table_list = table_list.split(';');

                        var i = 0;

                        // avoid duplication table
                        var $duplicate = ',';

                        for (; i < table_list.length; i++) {
                            var parts = table_list[i].split('::');
                            var info = parts[0].split('--');

                            // avoid duplicate
                            if ($duplicate.indexOf(',' + info[0] + ',') > 0 && info[0] != 'togo' && info[0] != 'delivery') {
                                continue;
                            } else {
                                //if( info[0]=='togo' || info[0]=='delivery' )
                                //	continue;
                                //else	
                                $duplicate += info[0] + ',';
                            }

                            var more = '';
                            if (info[1].length > 2)
                                more = '<br>To: ' + info[1];
                            else
                                more = '';

                            // check duplicate
                            var aDuplicate = []

                            if (aDuplicate.indexOf(parts[2]) > -1) {
                                continue;
                            } else {
                                aDuplicate.push(parts[2]);
                            }

                            $change_table = '<div><a href="#" onclick="changeTable(' + parts[2] + ')" style="color:red;font-size:1.1em;">Change Table or Name</a></div>';

                            // show togo or delivery only

                            tooltipString = "Data is updating...";

                            $add_more = "";
                            if ("{subdomain}" == "blanco") {
                                $add_more = '<button class="btn btn-success" style="margin-bottom:8px;font-weight:bolder;" onclick="printOrder(' + parts[2] + ', this)" >Small Print</button><br><a onclick="printOrder_json2(' + parts[2] + ', this)" style="font-weight:bolder;" class="btn btn-primary">New Print </a><br>';
                            } else {
                                $add_more = '<a href="#" onclick="printOrder(' + parts[2] + ', this)" style="font-weight:bolder;font-size:1.1em;margin-bottom:0px;">Print Order</a>';
                            }

                            if ("{subdomain}" == "phonhd") {
                                $add_more += "<br>";
                            }


                            //<span class="kitchen_print"><a href="#" onclick="printForKitchen('+parts[2]+')" style="font-weight:bolder;font-size:1.1em;">Print to Kitchen</a></span>

                            if ("{subdomain}" == "pho32") {
                                $add_more2 = '<span class="kitchen_print"><br><a href="#" onclick="printForKitchen(' + parts[2] + ')" style="font-weight:bolder;font-size:1.1em;">Print to Kitchen</a></span>';
                            } else {
                                $add_more2 = '';
                            }

                            if (info[0] == 'togo' || info[0] == 'delivery') {
                                $("#loading_page").append('<div class="tableImage"><span onclick="doingTable(this)" ref="' + parts[2] + '" ref2="' + info + '" class="check_duplicate" ><div data-toggle="tooltip" data-placement="right" title="' + tooltipString + '" data-html="true"  ref="' + parts[2] + '"><image style="padding-bottom:10px;" src="{assets}images/table/' + info[0] + '.jpg" class="img-circle" ref="' + parts[2] + '" width="70" height="70"/>  		<b style="color:blue;font-size:1em;margin:5px;">' + more + '</b><br></div></span><span></span><span class="timing_count" ref="' + parts[3] + '">&nbsp;</span><br>' + $add_more + $add_more2 + '<br><div style="padding-top:5px"><a href="#" onclick="ask_payment_way(this,' + parts[2] + ')" style="font-weight:bold;color:blue;">Make Payment</a></div><img src="{assets}images/scrolling.gif" class="tableImage"  style="height:30px;width:30px;margin-top:10px;margin-left:55px;" onclick="showtable(this)"/><span class="tableBox">' + $change_table + '<br><span onclick="hasPaid(this)">Has Paid<br></span><br><span><div align="center" onclick="closeTable()">X</div><span></span></div>');
                            } else
                                // for delivery service
                                if (info[0] == 'door_dash' || info[0] == 'grub_hub' || info[0] == 'uber_eat' || info[0] == 'uber_eat' || info[0] == 'uber_eat' || info[0] == 'favor_15') {
                                    $("#loading_page").append('<div class="tableImage"><span onclick="doingTable(this)" ref="' + parts[2] + '" ref2="' + info + '" class="check_duplicate" ><div data-toggle="tooltip" data-placement="right" title="' + tooltipString + '" data-html="true"  ref="' + parts[2] + '"><image style="padding-bottom:10px;" src="{assets}images/table/' + info[0] + '.jpg" class="img-circle" ref="' + parts[2] + '" width="70" height="70"/><b style="color:blue;font-size:1em;margin:5px;">' + more + '</b><br></div></span><span></span><span class="timing_count" ref="' + parts[3] + '">&nbsp;</span><br>' + $add_more + $add_more2 + '<br><div style="padding-top:5px"><a href="#" onclick="ask_payment_delivery(this,' + parts[2] + ', \'' + info[0] + '\')" style="font-weight:bold;color:blue;">Close Order</a></div><img src="{assets}images/scrolling.gif" class="tableImage"  style="height:30px;width:30px;margin-top:10px;margin-left:55px;" onclick="showtable(this)"/><span class="tableBox">' + $change_table + '<br><span onclick="hasPaid(this)">Has Paid<br></span><span><div align="center" onclick="closeTable()">X</div><span></span></div>');
                                }
                            else {
                                // for table

                                $("#loading_page").append('<div class="tableImage"><span onclick="doingTable(this)" ref="' + parts[2] + '" ref2="' + info + '" class="check_duplicate"><div style="font-size:4.2em;" class="table_number" ref="' + parts[2] + '" data-toggle="tooltip" data-placement="right" title="' + tooltipString + '" data-html="true" > ' + (info[0]).toUpperCase() + ' </div></span><img style="display:none"/><span></span><span class="timing_count" ref="' + parts[3] + '">&nbsp;</span><br>' + $add_more + $add_more2 + '<div style="padding-top:5px"><a href="#" onclick="ask_payment_way(this,' + parts[2] + ')" style="font-weight:bold;color:blue;">Make Payment</a></div><img src="{assets}images/scrolling.gif" class="tableImage" style="height:30px;width:30px;margin-top:10px;margin-left:30px;" onclick="showtable(this)"/><span class="tableBox">' + $change_table + '<br><span onclick="hasPaid(this)">Has Paid<br></span><span><div align="center" onclick="closeTable()">X</div><span></span></div>');
                            }

                        }


                        array_time = $("#loading_page .listTimeData").html();

                        // remove loading data
                        $("#loading_page .table_list_show").remove();
                        $("#loading_page .listTimeData").remove();
                        if (typeof cashier_enhanceOnlineCards === "function") {
                            cashier_enhanceOnlineCards();
                        }
                        if (typeof cashier_updateOfflineCache === "function" && navigator.onLine) {
                            cashier_updateOfflineCache();
                        }
                        if (typeof cashier_updateTableTotalCache === "function" && navigator.onLine) {
                            cashier_updateTableTotalCache();
                        }

                        // check duplicate table
                        var number_list = ',';
                        $('.check_duplicate').each(function(index) {
                            table_number = $(this).attr("ref2");
                            if (number_list.indexOf(',' + table_number + ',') < 0)
                                number_list += table_number + ",";
                            else {
                                //window.location.assign("{site_url}cashier");
                                $('#error_info2').html('Duplication<br>');
                                $('#error_info').show();
                            }
                        });
                    },
                    error: function(err) {
                        //alert(err)
                    }
                });

                // hide delete id list
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'loading_delele_id_list',
                        'kind_of': 'cashier'
                    },
                    success: function(data) {
                        // empty (file is cleaned)... no_valid_record: don't search any record
                        if (data != "nothing") {
                            $(data).hide();
                        }
                    },
                    error: function(err) {
                        // alert(err)
                    }
                });

            };

            window.hasPaid = function(ele) {
                $('<image src="{assets}images/paid.png" width="35px" />').insertAfter($(ele).parent().parent().find("img").first());
                $(ele).hide();
                closeTable();
            }

            var checkAccount_pause_until = 0;
            var checkAccount_hard_stop = false;
            var checkAccount_in_flight = false;
            function canRunOnlineJobs() {
                if (!navigator.onLine) return false;
                if (typeof noInternet === 'function' && noInternet()) return false;
                if (localStorage.getItem("internet_on") == 2) return false;
                if (typeof document !== 'undefined' && document.hidden) return false;
                if (checkAccount_hard_stop && Date.now() < checkAccount_pause_until) return false;
                return true;
            }
            window.checkAccount = function() {
                if (!canRunOnlineJobs()) return;
                if (checkAccount_hard_stop && Date.now() >= checkAccount_pause_until) {
                    checkAccount_hard_stop = false;
                }
                if (checkAccount_in_flight) return;
                checkAccount_in_flight = true;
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
                                //location.reload();
                                window.location.assign("{site_url}login");
                            } else {
                                localStorage.setItem("internet_on", 1);
                                checkAccount_hard_stop = false;
                                loadlink();
                            }
                        }
                        checkAccount_in_flight = false;
                    },
                    error: function(err) {
                        localStorage.setItem("internet_on", 2);
                        checkAccount_hard_stop = true;
                        checkAccount_pause_until = Date.now() + 15000;
                        checkAccount_in_flight = false;
                    }
                });
            }

            // return tooltip

            window.getTooltip = function() {
                id_list = [];
                $('[data-toggle="tooltip"]').each(function() {
                    id = $(this).attr('ref');
                    id_list.push(id);
                })

                // check db before updating
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'getTotalOrder'
                    },
                    success: function(total) {
                        let pass = false;

                        if (totalOrder != total) {
                            pass = true;
                            totalOrder = total;
                            repeat_tooltip_max = 0;
                        } else
                        if (repeat_tooltip_max < 3) {
                            pass = true;
                        }

                        if (pass) {
                            $.post("{site_url}loading", {
                                    type: "getting_total_price",
                                    id_list: id_list
                                },
                                function(datas, status) {
                                    repeat_tooltip_max++;

                                    var dataList = JSON.parse(datas);
                                    if (Array.isArray(dataList)) {
                                        $('[data-toggle="tooltip"]').each(function() {
                                            ide = $(this).attr('ref');

                                            for (i = 0; i < dataList.length; i++) {
                                                if (ide == dataList[i].id) {
                                                    $(this).attr('data-original-title', dataList[i].total);
                                                    $(this).parent().next().html(dataList[i].total_price)
                                                }
                                            }
                                        });

                                        $('[data-toggle="tooltip"]').tooltip({
                                            template: '<div class="tooltip" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner large"></div></div>'
                                        });
                                    }

                                });
                        }

                    },
                    error: function(err) {
                        // alert(err)
                    }
                });


            }

            <?php if ($barcode_config): ?>

                scanner_time = 1000;
                setInterval(function() {
                    if (typeof document !== 'undefined' && document.hidden) return;

                    scanner = $('#scanner').val();

                    if ((scanner == 'cash' || scanner == 'credit') && barcode.length > 7) {
                        close_order(scanner);
                        $('#scanner').val('');
                        return;
                    }

                    if (scanner.length > 7) {
                        scanner_time = 10000;
                        barcode = scanner;

                        // check exist
                        $.post("{site_url}loading", {
                                type: "exist_data_table",
                                barcode: barcode
                            },
                            function(datas, status) {
                                // show model
                                if (datas.length > 2) {
                                    displayModal('Method to pay for <span style="font-weight:bolder;color:blue;font-size:1.3em;">' + datas + '</span>', $('#barcode_complete').html());
                                } else {
                                    barcode = 0;
                                    displayModal('<span style="color:red">Note</span>', "<h3>This order does not exist or already make a payment</h3>");
                                }

                            });


                    } else {
                        if ($("#loading_page").is(':visible')) {
                            $('#scanner').focus();
                            return false; // stop keyboard auto turn on
                        }

                        scanner_time = 1000;
                    }
                    $('#scanner').val('');

                }, scanner_time);
            <?php endif; ?>



            $('<audio id="chatAudio"><source src="{assets}extend/notify.ogg" type="audio/ogg"><source src="{assets}extend/notify.mp3" type="audio/mpeg"><source src="{assets}extend/notify.wav" type="audio/wav"></audio>').appendTo('body');

            /*
            $("#trig").on("click",function(){
                
                  $('#chatAudio')[0].play();
                  $(this).hide();
            });
            */

            $("#print_last_tran").click(function() {
                $.ajax({
                    url: '{site_url}loading',
                    type: 'post',
                    data: {
                        'type': 'printkitchen_recent_ticket'
                    },
                    success: function(data) {
                        if (data != 'empty')
                            printForKitchen(data)
                    }
                });
            })


            // re print
            $('#re_print, #tip_management').click(function() {

                $('#payment_list, #switch_loading').show();
                $('#re_print, #tip_management').hide();
                $("#loading_page, #loading_page2, #loading_frame").hide();

                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 're_print'
                    },
                    success: function(data) {

                        if (data) {
                            $("#payment_list").html(data);
                        }
                    },
                    error: function(err) {
                        // alert(err)
                    }
                });
            });

            // avoid a ticket
            window.avoidTicket = function(element, timeLine) {
                var reason = prompt("Reason for voiding this ticket? (Minimum 6 characters)");
                if (reason != null && reason.trim().length > 5) {
                    $.ajax({
                        type: "POST",
                        url: '{site_url}/loading',
                        data: {
                            'type': 'delete_order',
                            'time_id': timeLine,
                            'reason': reason.trim()
                        },
                        success: function(data) {
                            if (data) {
                                alert("Order voided successfully");
                                $('#re_print').click(); // Refresh the list
                            }
                        },
                        error: function(err) {
                            // alert(err)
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
                    data: {
                        'type': 'save_tip',
                        'time_id': time_id,
                        'tip_amount': tip_amount,
                        'index': index
                    },
                    success: function(data) {
                        if (data == "success") {
                            $(element).css('background-color', '#d4edda');
                            setTimeout(function() {
                                $(element).css('background-color', '');
                            }, 1000);
                        } else if (data.startsWith("success_adjust|")) {
                            $(element).css('background-color', '#d4edda');
                            setTimeout(function() {
                                $(element).css('background-color', '');
                            }, 1000);
                            var refNum = data.split("|")[1];
                            if (typeof terminalJSON === "function") {
                                terminalJSON("adjust", refNum, 0, tip_amount);
                            } else {
                                alert("Terminal integration not available.");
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
                // Direct AJAX call to reload the tip table
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: { 'type': 're_print' },
                    success: function(data) {
                        if (data) {
                            $("#payment_list").html(data);
                            // Ensure the container is shown
                            $('#payment_list, #switch_loading').show();
                            $('#re_print, #tip_management').hide();
                        }
                    }
                });
            }

            window.add_manual_tip = function(time_id) {
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'add_manual_tip',
                        'time_id': time_id
                    },
                    success: function(data) {
                        if (data == "success") {
                            // Refresh the list immediately
                            refresh_tip_management();
                        }
                    }
                });
            }

            var current_element = "";

            // click to image
            window.doingTable = function(element) {
                current_element = element;
                showCloseTable();
                reset_page = 0;

                resetDiscount();
                //reset delete list
                item_delete_list = [];

                ref = $(element).attr("ref");

                // addon at cashier
                if (addonKey) {
                    addonOrder();
                    addon(ref);
                    return;
                }

                time_order_detail = ref;
                // check add on
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'loading_for_cashier_a_recored',
                        'timeOrder': ref
                    },
                    success: function(data) {
                        // empty (file is cleaned)... no_valid_record: don't search any record
                        //	alert(data)
                        switch (data) {
                            case "nothing":

                                break;

                            case "no_record":
                            case "<script>var record_item_list = [] <\/script>no_record":
                                location.reload();
                                break;
                            default:
                                // $("#loading_page1").hide();
                                $("#switch_loading").show();
                                $("#loading_page2").html(data).fadeIn("slow");
                                discount_price = 0;
                                $('.show_service_charge').show();
                                service_charge = parseInt($('#hide_service .service_charge').html());
                                subtotal_main = parseFloat($('#hide_service .subtotal_send').html());
                                tax_main = parseFloat($('#hide_service .tax_send').html());

                                break;
                        }
                    },
                    error: function(err) {
                        // alert(err)
                    }
                });

                $("#loading_page").hide();

            };

            $('.cancel_submit').click(function() {
                // reset for any form
                $('#refund_submit').show();
                $('.refund_confirm').hide();
                $('#delete_item_reason').val();

                $("input[type=text][name=methodRefund]").val('');

            })

            window.discount_order = function(element, key) {

                // show modal		
                discount_id = key;
                $("#myModal").modal();
            };

            $('.discount_submit').click(function() {
                $("#first_discount_radio").prop('checked');

                var discount = $("input[type=radio][name=discount_type]:checked").val();

                discount_print_type = $("input[type=radio][name=discount_print_type]:checked").val();

                if (discount_print_type == 'all')
                    clearSelection()

                if ((isNaN(discount) || discount < 1) && discount != -1 && discount != -2)
                    discount = 0;

                if (discount == -1) {
                    discount_type = "dollar";
                    discount = parseInt($(".discount_text").val());

                    if (discount < 1 || isNaN(discount))
                        discount = 0;

                } else {
                    if (discount == -2) {
                        discount = parseInt($(".discount_percent_text").val());

                        if (discount < 1 || isNaN(discount))
                            discount = 0;
                    }

                    discount_type = "percent";

                }
                discount_price = discount;

                if (discount_type == "percent")
                    $("#discount_" + discount_id).html(discount_price + "%");
                else // dollar
                    $("#discount_" + discount_id).html(discount_price);


                $("#table_" + discount_id + " tr:eq(-2) td:eq(1)").click().click();



            });


            // reset discount after making payment of some items
            window.resetDiscount = function() {

                discount_price = 0;
                discount_type = '';

                $("#discount_" + discount_id).html(discount_price);
                $("#table_" + discount_id + " tr:eq(-2) td:eq(1)").click().click();
            }

            window.close_order = function(type) {
                //alert(type + "  "+barcode)
                main_id = barcode;
                discount_price = 0;
                methodType = type;
                closeModel();
                makePayment();
                barcode = 0;
            }

            window.makePayment = function() {

                element = main_element;
                key = main_id;

                pay_part_element = element;
                pay_part_key = key;

                var length = keyList.length;

                var string = '';

                var arrKey = [];

                if ((length) > 0) {
                    // pay a part
                    string = '';

                    for (i = 0; i < (length); i++) {
                        if ((keyList[i].indexOf(key)) < 0) continue;

                        string += ('#' + keyList[i]);
                        if (i != (length - 1))
                            string += ',';
                        arrKey.push(i);
                    }; // end for

                    for (i = (arrKey.length); i > -1; i--) {
                        keyList.splice(i, 1);
                        priceList.splice(i, 1);
                    };
                }

                if (string.length < 2)
                    string = main_id;

                if (!navigator.onLine && typeof window.cashier_queueOfflineTablePayment === 'function') {
                    if (length > 0) {
                        alert('Partial payment is not supported while offline. Pay the full table or reconnect.');
                        return;
                    }
                    window.cashier_queueOfflineTablePayment(main_id, methodType);
                    closeModel();
                    resetDiscount();
                    $("#submitButton").hide();
                    repeat_tooltip_max = 0;
                    $('#loading_page span[ref=' + key + ']').parent('div').remove();
                    $("#switch_loading").click();
                    $('#offline_indicator').show();
                    alert('Payment saved offline. Will complete when internet returns.');
                    return;
                }

                //alert('itemList:'+ string +'--discount_price:'+discount_price+'--discount_type:'+discount_type+'--methodType:' +methodType)
                //return
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'update_pay_a_part',
                        'itemList': string,
                        'discount_price': discount_price,
                        'discount_type': discount_type,
                        'methodType': methodType,
                        'terminal_refnum': (typeof terminal_refnum_global !== 'undefined') ? terminal_refnum_global : ""
                    },
                    success: function(data) {
                        resetDiscount();
                        if ((data.length) > 0 && data == 'close') {

                            // remove table
                            // remove circle talbe
                            $('#loading_page span[ref=' + key + ']').parent('div').remove();
                            $("#switch_loading").click();
                        } else {

                            // for a part

                            doingTable(current_element);
                            $("#switch_loading").click();
                            setTimeout(function() {
                                var refEl = $('#loading_page span[ref=' + key + ']').first();
                                if (refEl.length > 0) {
                                    doingTable(refEl[0]);
                                }
                            }, 450);
                            if (typeof window.cashier_updateOfflineCache === 'function') {
                                setTimeout(function() {
                                    window.cashier_updateOfflineCache();
                                }, 500);
                            }
                            if (typeof window.cashier_updateTableTotalCache === 'function') {
                                setTimeout(function() {
                                    window.cashier_updateTableTotalCache();
                                }, 600);
                            }
                            if (typeof window.cashier_enhanceOnlineCards === 'function') {
                                setTimeout(function() {
                                    window.cashier_enhanceOnlineCards();
                                }, 700);
                            }
                            return;


                            /*
                            var total = parseFloat($('.total_money').text());
                            $('.total_money').parent().html('<b style="color:red">Total (with Tax): $<span class="total_money">'+ (total-subtotal_global*(1+discount_price/100)).toFixed(2) +'</span></b>');

                            if( (total-subtotal_global) < 1 ){
                            	submit_type = "payment";
                            	$("#submitButton").click();
                            }
                            */
                        }

                    },
                    error: function(err) {
                        // alert(err)

                    }
                });

                if (length > 0) {
                    // pay a part
                    $(string).remove();
                    $('#' + key + 'subtotal').text("$0.00");
                } else {
                    // pay all

                }



            };

            window.divideOrder = function(key) {

                amount = $('#table_' + key + ' .total_money').text();
                subtotal_global = amount;

                $("#submitButton").show();
                submit_type = "split_order";

                displayModal('Would you like to split into?', $('#divide_section').html());

                // if( (split) > 1 ){
                // alert( '$'+((amount/split).toFixed(2)) )
                // };
            };

            window.clearSelection = function() {
                //for(i=0; i< keyList.length; i++){
                //alert(keyList[i])
                //
                //id_list = '#' + keyList.join(", #");

                // $(id_list).css({"color":"black", "font-weight":"normal"})

                $("#allTable tr td.sothutu").click()

                // keyList = [];
                // priceList = [];
                // $('#allTable tr td(0)').click().click();
            }

            window.done_item = function(element, time, key, price) {
                // element.style.color = "red";

                var length = keyList.length;
                var i = 0;
                var subtotal = 0.0;
                var discount_total = 0.0;

                if ((length) > 0) {
                    // alert(keyList.toString())
                    for (i = 0; i < (length); i++) {

                        if ((keyList[i].indexOf(time)) < 0) continue;

                        subtotal += priceList[i];
                    }

                    for (i = 0; i < (length); i++) {

                        if (keyList[i].indexOf(time) < 0) continue;

                        if (keyList[i] == key) {
                            subtotal -= priceList[i];

                            $(element).parent().css("color", "black");
                            $(element).parent().css("font-weight", "normal");

                            keyList.splice(i, 1);
                            priceList.splice(i, 1);

                            break;
                        }
                    }

                    if (i == length) {
                        // alert(2)
                        $(element).parent().css("color", "red");
                        $(element).parent().css("font-weight", "bolder");

                        keyList.push(key);
                        priceList.push(price);
                        subtotal += price;
                    }

                } else {
                    $(element).parent().css("color", "red");
                    $(element).parent().css("font-weight", "bolder");

                    keyList.push(key);
                    priceList.push(price);
                    subtotal += price;
                }

                result = 'Subtotal: $<span id="subtotalValue' + time + '" >' + subtotal.toFixed(2) + "</span><br>";

                var discount = parseInt($("#discount_" + time).text());

                if (discount_type == 'percent') {
                    discount_total = subtotal * (discount / 100);
                    result += 'Discount (' + (discount) + '%): $' + discount_total.toFixed(2) + "<br>";
                } else {
                    discount_total = discount;
                    result += 'Discount: $' + discount_total.toFixed(2) + "<br>";
                }

                result += 'Tax: $' + (subtotal*{tax}).toFixed(2) + "<br>";

                subtotal_global = (subtotal + subtotal*{tax} - discount_total).toFixed(2);

                if (service_charge > 0) {
                    service_temp = (subtotal * service_charge / 100).toFixed(2);
                    result += 'Service charge (' + service_charge + '%): $' + service_temp + "<br>";
                    subtotal_global = (parseFloat(subtotal_global) + parseFloat(service_temp)).toFixed(2);
                }

                result += 'Total: $' + subtotal_global;

                $('#' + time + 'subtotal').html(result);

                // if(priceList.length > 0)
                // 	$('#uncheck_button').prop("disabled",false);
                // else
                // 	$('#uncheck_button').prop( "disabled", true );
            };

            var check_element = '';
            var check_ide = '';

            // delete item
            window.delete_item = function(element, code) {
                $('#button_accept').show();

                $(element).parent().parent().remove();
                item_delete_list.push(code);
            }

            $('#action_form_submit').click(function() {
                var reason = ($("#delete_item_reason").val()).trim();
                var number = 5;
                if (reason.length <= number) {
                    $('#delete_item_error').html('Minimum length of reason is ' + number);
                    return;
                }

                switch (action_form) {
                    case "accept_delete":
                        delete_action()
                        repeat_tooltip_max = 0;
                        break;

                    case "avoid_ticket":
                        acceptAvoidTicket()
                        break;
                }

            });

            window.acceptAvoidTicket = function() {
                var reason = ($("#delete_item_reason").val()).trim();

                $.ajax({
                    type: "POST",
                    url: '{site_url}/loading',
                    data: {
                        'type': 'delete_order',
                        'time_id': check_ide,
                        'reason': reason
                    },
                    success: function(data) {
                        if (data) {
                            check_ide = ''
                            $(check_element).parent().parent().parent().parent().hide();
                            $('.cancel_submit').click()
                        }
                    },
                    error: function(err) {
                        // alert(err)
                    }
                });
            }

            window.delete_action = function() {
                // update delete list

                var reason = ($("#delete_item_reason").val()).trim();

                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'update_delete_list',
                        'itemList': item_delete_list,
                        'reason': reason,
                        'element': check_element
                    },
                    success: function(data) {
                        if (data == 'success') {
                            $('#delete_item_reason').val('');
                            $('.cancel_submit').click();
                            $('#switch_loading').click();
                            $('.virtual_keyboard').show().next().hide();
                            return;
                        } else {
                            if (data == 'exit') {
                                window.location.assign("{site_url}cashier");
                            }
                        }
                    },
                    error: function(err) {
                        alert(err)

                    }
                });
            }

            window.openTicket = function(ide) {
                var response = confirm("Would you like to Reopen this Order?");

                if (response == true) {
                    $.ajax({
                        type: "POST",
                        url: '{site_url}/loading',
                        data: {
                            'type': 'open_order_again',
                            'time_id': ide
                        },
                        success: function(data) {
                            if (data) {
                                // location.reload();
                                array_time = ''
                                $("#loading_page").html('');
                                alert("Open Successfully")
                                $('#tip_management').click(); // Refresh the tip management list
                            }
                        },
                        error: function(err) {
                            // alert(err)
                        }
                    });
                }

            }

            window.avoidTicket = function(element, ide) {
                action_form = "avoid_ticket";

                $('#delete_item_reason').val(''); // reset value
                check_element = element;
                check_ide = ide;
                $(".action_form_title").html("Avoid this Order")
                $('#myModal_itemDelete').modal();
            }

            window.accept_delete = function(element) {
                // show keyboard button and hide keyboard list
                $(".virtual_keyboard").show().next().hide();

                // // save value		

                action_form = "accept_delete";

                $('#delete_item_reason').val(''); // reset value
                check_element = element;
                $(".action_form_title").html("Delete Item")
                $('#myModal_itemDelete').modal();
            }

            // for transaction
            window.ask_transaction = function(element, timeOrder) {

            };

            // alert for way to pay
            window.ask_payment_way = function(element, timeOrder) {
                showCloseTable();
                var method_way = $("#method_way").html();
                $("#submitButton").show();
                submit_type = "confirm_to_pay";

                main_id = timeOrder;
                main_element = element;
                displayModal('Method to pay', method_way);
            };

            // get type of method
            window.ask_payment_delivery = function(element, timeOrder, packaged) {
                showCloseTable();
                var method_way = $("#method_way").html();
                $("#submitButton").show();

                main_id = timeOrder;
                main_element = element;
                submit_type = "payment";
                // get type of payment method
                methodType = packaged;
                displayModal('Method to pay', method_way);
                changeModalTitle("Confirmation for Delivery");
                changeModalBody("<h3 style='color:red'>Would you want to close this order?</h3>");
            }

            window.closeTable = function() {
                showCloseTable();
            }

            // for dialog button
            window.closeModel = function() {
                submit_type = '';
                $("#closeButton").click();
            };


            $("#submitButton").click(function() {
                if (subtotal_global < 1)
                    subtotal_global = $('.total_money').text();

                switch (submit_type) {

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
                            data: {
                                'type': 'moving_items',
                                'dataList': keyList,
                                'switchTable': switchTable
                            },
                            success: function(data) {
                                $("#closeButton").click();
                                $("#switch_loading").click()
                                repeat_tooltip_max = 0;
                            },
                            error: function(err) {
                                console.log("error moving")
                            }
                        });
                        break;

                    case 'change_table_number':
                        $table_number = $('input[name=table_number]:checked').val();
                        $.ajax({
                            type: "POST",
                            url: '{site_url}loading',
                            data: {
                                'type': 'change_table_number',
                                'table_number': $table_number,
                                'key': time_key
                            },
                            success: function(data) {
                                closeModel();
                                if (data == 'togo') {
                                    window.location.assign("{site_url}cashier");
                                } else
                                if (data == 'success') {
                                    //$('img').each(function(){
                                    $('.table_number').each(function() {
                                        attr = $(this).attr('ref');
                                        if (attr == time_key) {
                                            //$(this).attr('src','{assets}images/table/'+$table_number+'.jpg');
                                            $(this).html($table_number);
                                        }
                                    });
                                } else {
                                    displayModal("Error", data);
                                }

                            },
                            error: function(err) {
                                // alert(err)

                            }
                        });
                        break;

                    case 'split_order':
                        $("#submitButton").hide();
                        var split_way = $("input[type=radio][name=wayToSplit]:checked").val();
                        changeModalTitle("What money to pay for 1 of " + split_way + " ways is:");
                        changeModalBody("<h3 style='color:red'>$" + (subtotal_global / split_way).toFixed(2) + "</h3>");
                        break;

                    case 'payment':
                        closeModel();
                        makePayment();
                        $("#submitButton").hide();
                        repeat_tooltip_max = 0;
                        break;

                    case 'confirm_to_pay':
                        // // get type of method
                        // submit_type = "payment";
                        // // get type of payment method
                        // methodType = $("input[type=radio][name=methodPayName]:checked").val();

                        methodType = $("input[type=radio][name=methodPayName]:checked").val();
                        if (methodType == "credit") {
                            changeAmount();
                        } else {
                            // cash
                            done_payment();
                        }

                        break;
                }

                // alert(submit_type+" "+ subtotal_global)
            });

            window.terminal_refnum_global = "";

            window.done_payment = function() {
                var execute_payment = function() {
                    closeModel();
                    makePayment();
                    $("#submitButton").hide();
                    repeat_tooltip_max = 0;
                    wait_for_terminal = false;
                };

                if (methodType == 'credit') {
                    // Fetch the refnum from Terminal.php
                    $.ajax({
                        type: "POST",
                        url: "{site_url}terminal/getData",
                        data: { 'kind': "terminal_refnum" },
                        success: function(data) {
                            terminal_refnum_global = data.trim();
                            execute_payment();
                        },
                        error: function() {
                            terminal_refnum_global = "";
                            execute_payment();
                        }
                    });
                } else {
                    terminal_refnum_global = "";
                    execute_payment();
                }
            }

            let interval_getamount;
            let wait_for_terminal = false;

            window.startTerminalAmount = function() {
                interval_getamount = setInterval(() => {
                    $.ajax({
                        type: "POST",
                        url: "{site_url}terminal/getData",
                        data: {
                            'kind': "getAmount",
                            "type": "amount_order"
                        },
                        success: function(data) {
                            data = data.trim();

                            if (data.length < 1) {
                                wait_for_terminal = false;
                                done_payment();
                            } else {
                                // wait
                            }

                        },
                        error: function(err) {
                            console.log("Cannot get Amount " + err);
                        }
                    });
                }, 2000);
            }

            window.stopTerminalAmount = function() {
                clearInterval(interval_getamount);
            }



            window.changeAmount = function() {

                $.ajax({
                    type: "POST",
                    url: "{site_url}terminal/updateData",
                    data: {
                        "type": "amount_order",
                        "val": subtotal_global
                    },
                    success: function(data) {
                        changeModalTitle("Confirmation");
                        changeModalBody("<h3 style='color:red'>Please give purchase device to customer - <button onclick='cancelTerminal()'><font style='color:blue'>Cancel</font></button></h3>");

                        setTimeout(() => {
                            startTerminalAmount();
                        }, 3000)

                    },
                    error: function(err) {
                        console.log("Cannot get Amount " + err);
                    }
                })
            }

            window.cancelTerminal = function() {
                $.ajax({
                    type: "POST",
                    url: "{site_url}terminal/updateData",
                    data: {
                        "type": "amount_order",
                        "val": " "
                    },
                    success: function(data) {
                        closeModel();
                    },
                    error: function(err) {
                        console.log("Cannot get Amount " + err);
                    }
                })
            }

            window.print_split = function(split_num) {
                closeModel();
                printOrderSplit(split_num);
            }

            window.displayModal = function($title, $content) {
                changeModalTitle($title);
                changeModalBody($content);
                $("#myModal-info").modal();
            };

            window.changeModalTitle = function($title) {
                $(".modal-title-info").html($title);
            }

            window.changeModalBody = function($content) {
                $(".modal-body-info").html($content);
            }

            $('#refund_button').click(function() {
                $('#myModalRefund').modal();
            });


            // for refunding
            $('#refund_submit').click(function() {

                // check value		
                var amount = $("input[type=text][name=methodRefund]").eq(0).val();
                var reason = $("input[type=text][name=methodRefund]").eq(1).val();
                var str_length = 10;

                reason = reason.trim();
                amount = parseFloat(amount);

                if (!isNaN(amount) && reason.length > str_length) {
                    $("input[type=text][name=methodRefund]").eq(0).val(amount);
                    $('.refund_confirm').eq(0).html("<h3>Are you sure you want to make this transaction?</h3>");
                    $(this).hide();
                    $('.refund_confirm').show();
                } else {
                    str = "Please input right";
                    error_number = 0;

                    if (isNaN(amount)) {
                        $("input[type=text][name=methodRefund]").eq(0).val('');
                        str += " Amount ";
                        error_number = 1;
                    }
                    if (reason.length < str_length) {
                        $("input[type=text][name=methodRefund]").eq(1).val('');
                        if (error_number > 0)
                            str += " and ";
                        str += " Reason ";
                    }

                    $('.refund_confirm').eq(0).html("<h3>" + str + "</h3>").show();
                }

            });

            $('#refund_submit_confirm').click(function() {

                var amount = $("input[type=text][name=methodRefund]").eq(0).val();
                var reason = $("input[type=text][name=methodRefund]").eq(1).val();
                amount = parseFloat(amount);

                $.ajax({
                    url: '{site_url}loading',
                    type: 'post',
                    data: {
                        'type': 'save_refund_transaction',
                        'amount': amount,
                        'reason': reason
                    },
                    success: function(data) {
                        if (data.indexOf('done') > 0) {
                            displayModal("<h3 style='color:red'>Info</h3>", "<h4>Transaction was successfully done !</h4>");
                            $(".cancel_submit").click();
                        }
                    },
                    error: function(err) {
                        //alert(err)
                        displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
                    }
                });

            });

            // $("#countCashBack").click(function(){
            // //var amount = $("#firstAmount").val();
            // alert(23)
            // });

            window.showHideRow = function(number) {
                $(".hide_" + number).fadeToggle();
            };

            window.getcashback = function() {
                total_money = $('.total_money').text();

                if (subtotal_global > 0) {
                    total_money = subtotal_global;
                }

                money_back = $('#cashback').val() - total_money;
                money_back = money_back.toFixed(2);
                if (money_back < 0) {
                    $('#cash_remain').html("Please input right Amount !");
                } else {
                    $('#cash_remain').html("Give back to Customer: $" + money_back);
                }

            }

            // how long table stayed
            setInterval(function() {

                var current_date = new Date();
                var $currentH = current_date.getHours();
                var $currentM = current_date.getMinutes();
                var $currentS = current_date.getSeconds();

                var $string = '';

                $(".timing_count").each(function() {
                    h = $currentH;
                    m = $currentM;
                    s = $currentS;

                    $couting = $(this).attr('ref');
                    parts = $couting.split(":");
                    $remember = 0;
                    $string = '';

                    if ((s - parseInt(parts[2])) < 0) {
                        s += 60;
                        $remember = 1;
                    }

                    if ((s - parseInt(parts[2])) < 10) {
                        if ((s - parseInt(parts[2])) < 0) {
                            $string += "0" + (s - parseInt(parts[2]));
                        }

                    } else {
                        $string += (s - parseInt(parts[2]));
                    }

                    $string = '';

                    $second_min = $remember + parseInt(parts[1]);

                    if ((m - $second_min) < 0) {
                        m += 60;
                        $remember = 1;
                    } else {
                        $remember = 0;
                    }

                    /*
                    			if( (m - $second_min) < 10 ){
                    				$string = "0"+(m - $second_min)+":"+$string;
                    			}else{
                    				$string = (m - $second_min)+":"+$string;
                    			}*/

                    extra_hour = 0;
                    remain_min = m - $second_min;

                    if (remain_min < 10) {
                        $string = "0" + remain_min;
                    } else {
                        if (remain_min > 59) {
                            extra_hour = Math.floor(remain_min / 60);
                            remain_min = remain_min - extra_hour * 60;
                        }
                        $string = remain_min;
                    }

                    // testing
                    extra_hour = 0;

                    if ((extra_hour + h - $remember - parseInt(parts[0])) > 0) {
                        $string = (extra_hour + h - $remember - parseInt(parts[0])) + ":" + $string;
                    }

                    $(this).html("Stayed: " + $string + " mins");


                });
            }, 60000);


            // show/hide message bubble
            $('#message_id').hide();

            var show_up = 0;
            $('.js-toggle-bottom-slidebar').click(function() {
                show_up++;
                if ($('#contactCheck:checked').val()) {
                    $('#contactCheck').click();
                }
            });


            // message click

            $('#message_id').click(function() {
                if (show_up % 2 == 0) {
                    $('#TopOf').click();
                    show_up++;
                    if (!$('#contactCheck:checked').val()) {
                        $('#contactCheck').click();
                    }
                }
            });


            //service charge
            window.serviceCharge = function(timeOrder) {
                $.ajax({
                    url: '{site_url}loading',
                    type: 'post',
                    data: {
                        'type': 'service_charge_func',
                        'timeOrder': timeOrder
                    },
                    success: function(data) {
                        if (data.indexOf("Remove") > -1) {
                            Parts = data.split(':::');
                            $('.service_charge').html(Parts[0]);
                            service_charge = Parts[1];
                            service_temp = Math.round(subtotal_main * service_charge / 100 * 100) / 100;
                            $('.service_charge_class').show().html("<br>  Service Charge (" + service_charge + "%):  $" + service_temp);
                            total_money = subtotal_main + service_temp + tax_main;
                            $('.total_money').html(total_money);
                        } else {
                            $('.service_charge').html(data);
                            service_charge = 0;
                            $('.service_charge_class').hide();
                            total_money = subtotal_main + tax_main;
                            $('.total_money').html(total_money);
                        }

                        // to reset price at tooltip
                        repeat_tooltip_max = 1;

                    },
                    error: function(err) {
                        //alert(err)
                        displayModal("Notice", "Internet disconnects... Please do again after few seconds !");
                    }
                });
            }

            // kitchen alert

            window.start_kitchenAlarm = function() {
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'start_kitchenAlarm'
                    },
                    success: function(dataList) {
                        displayModal("Notice", "<h4><span style='color:red'>Open</span> alert for kitchen successfully</h4>");
                    },
                    error: function(err) {
                        // alert(err)

                    }
                });
            }

            window.stop_kitchenAlarm = function() {
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'stop_kitchenAlarm'
                    },
                    success: function(dataList) {
                        displayModal("Notice", "<h4><span style='color:red'>Stop</span> alert for kitchen successfully</h4>");
                    },
                    error: function(err) {
                        // alert(err)

                    }
                });
            }

            window.money_change = function(val) {

                total_amount = parseFloat($('.total_money').text());

                if (subtotal_global > 1) {
                    val -= subtotal_global;
                } else {
                    val -= total_amount;
                }
                if (val > 0)
                    displayModal("<h4>Cash Return</h4>", "<h2>Returned amount: <span style='color: red; font-weight: bolder;'>$" + val.toFixed(2) + "</span></h2>");
            }

            window.money_change_custom_count = function(element) {

                val = $(element).text();
                if (val.length < 2)
                    return;

                total_amount = parseFloat($('.total_money').text());
                val = parseInt(val.substring(1));

                if (subtotal_global > 1) {
                    val -= subtotal_global;
                } else {
                    val -= total_amount;
                }
                if (val > 0)
                    displayModal("<h4>Cash Return</h4>", "<h2>Returned amount: <span style='color: red; font-weight: bolder;'>$" + val.toFixed(2) + "</span></h2>");
                else {
                    displayModal("<h4>Cash Return</h4>", "<h2>Not enough money to pay</h2>");
                    return;
                }
                // reset
                $(element).text('');
                $('.cash_return_value').hide();

            }

            // hide duplicate order by table only
            window.hideOrderByTable = function() {
                var arrayL = []
                $("#loading_page div.tableImage span.check_duplicate").each(function() {
                    table = $(this).attr('ref2');
                    if (table.indexOf('togo') == -1) {
                        if (arrayL.indexOf(table) == -1) {
                            arrayL.push(table);
                        } else {
                            $(this).parent().remove();
                        }
                    }
                })
            }

            // hide duplicate order	by timeday
            window.hideOrderByID = function() {
                var aDuplicate = []
                $('#loading_page div.tableImage span:eq(0)').each(function() {

                    if (aDuplicate.indexOf($(this).attr('ref')) > -1) {
                        $(this).parent().remove();
                    } else {
                        aDuplicate.push($(this).attr('ref'));
                    }
                });
            }

            //load tables without wait for few second
            var count_loaded = false
            if (!count_loaded && navigator.onLine && localStorage.getItem("internet_on") != 2) {
                checkAccount();
                count_loaded = true
            }

            var online_jobs_tick = 0;
            // this will run after every few seconds
            setInterval(function() {
                if (!canRunOnlineJobs()) return;
                online_jobs_tick++;
                checkAccount();
                if (online_jobs_tick % 2 == 0) {
                    review_exist_table();
                    getTooltip()
                    hideOrderByTable()
                    hideOrderByID()
                }
            }, 7000);

            setInterval(function() {
                if (!canRunOnlineJobs()) return;
                format_copy_file();
                //testing_file();
            }, 15000);

            window.format_copy_file = function() {
                $.ajax({
                    url: '{site_url}loading',
                    type: 'post',
                    data: {
                        'type': 'format_copy_file'
                    },
                    success: function(data) {
                        // console.log(data)
                    }
                });
            }

            window.testing_file = function() {
                $.ajax({
                    url: '{site_url}loading',
                    type: 'post',
                    data: {
                        'type': 'testing_file'
                    },
                    success: function(data) {
                        console.log(data)
                    }
                });
            }

            window.showtable = function(element) {
                showCloseTable();
                $(element).hide().next().show(500);
            }

            //switch between cashier and server
            $('#frameClass').width("100%").height("870px");

            $('#serverShow').click(function() {
                active_window = false; // active window to use ctrol + i at server page

                sessionStorage.removeItem("table_index", null);
                document.getElementById("frameClass").contentWindow.call_from_parent_orderLoading('cashier');

                $('#loading_frame').show();
                $('#payment_list').hide();
                $('#loading_page').hide();

                if (($('#switch_loading').is(':visible')) === true) {
                    $('#switch_loading').click();
                }

                document.getElementById("frameClass").contentWindow.focusInputFromParent();

                $(this).hide();
                $('#cashierShow').show();
            });

            $('#cashierShow').click(function() {
                active_window = true; // unactive window to use ctrol + i at server page

                $('#loading_frame').hide();
                $('#loading_page').show();
                $(this).hide();
                $('#serverShow').show();
            });





            window.switchPage = function() {
                $('#cashierShow').click();
            }

            // return from server page	
            var time_from_waiter = 0;
            window.showCashierPage = function(ide) {
                $('#cashierShow').click();
                time_from_waiter = ide;

                if ("{showCashierPrint}")
                    displayModal("<h4>Print Option</h4>", "<h2>What kind of action  to do</h2><br>" + $('#print_option').html());
            }

            window.printOption = function() {
                var name = $('input[name=print_option_name]:checked').val();
                switch (name) {
                    case 'kitchen':
                        $.ajax({
                            url: '{site_url}loading',
                            type: 'post',
                            data: {
                                'type': 'printkitchen_recent_ticket'
                            },
                            success: function(data) {
                                if (data != 'empty')
                                    printForKitchen(data)
                            }
                        });
                        showCloseTable();
                        break;
                    case 'order':
                        printOrder(time_from_waiter);
                        break;
                    case 'kitchen_order':
                        printForKitchen(time_from_waiter);

                        setTimeout(function() {
                            printOrder(time_from_waiter);
                        }, 5000);

                        break;

                    case 'noprint':
                        break;
                }
                // close modal
                $('#closeButton').click();

            }
            // end from server page

            window.addEventListener("keydown", (e) => {
                // console.log(e.keyCode); // WARNING: `this` is not `my_element`
                if (e.ctrlKey && e.keyCode == 73) {
                    // open order page
                    $("#serverShow").click();
                    document.getElementById("frameClass").contentWindow.focusInputFromParent()

                }
            });

            active_window = true;
            setInterval(function() {
                if (active_window && !(typeof document !== 'undefined' && document.hidden)) window.focus()
            }, 20000)

            window.loadingPage = function(pageName) {
                $('#payment_list,#loading_page2,#loading_page,#loading_frame').hide();
                $('#' + pageName).show();
            }

            window.terminalJSON = function(type, invoice = "", amount = 0, tip = 0) {
                open('POST', "{site_url}loading/terminal_json", {
                    "type": type,
                    "invoice": invoice,
                    'amount': amount,
                    'tip': tip
                }, '_blank');
            };

            window.money_change_custom = function(value) {
                $('.cash_return_value').show();

                cash_return_value = $('a.cash_return_value');

                if (isNaN(cash_return_value.text())) {
                    value = (cash_return_value.text()).substring(1) + '' + value;
                }

                cash_return_value.text('$' + value)
            }

            window.back_value = function() {
                //cash_return_value = $('a.cash_return_value').text().slice(0, -1);
                $('a.cash_return_value').text('');
            }

            window.merged_table = function(key) {
                showCloseTable();
                time_key = key;

                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'loading_exist_table_to_merge',
                        'key': key
                    },
                    success: function(dataList) {
                        var table_option = '';
                        dataList = dataList.split(':');
                        //alert(dataList.length)
                        var checked = '';
                        var next_line = '';

                        for (i = 0; i < dataList.length - 1; i++) {
                            //alert(i+'  '+dataList[i])
                            checked = ((i + 1) == 1) ? "checked" : '';
                            next_line = (i % 7 == 0 && i != 0) ? "<br/>" : '';
                            table_option += '<input ' + checked + ' type="radio" name="table_number" id="number_' + dataList[i] + '" value="' + dataList[i] + '"/><label for="number_' + dataList[i] + '">&nbsp;' + dataList[i] + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>' + next_line;
                        }

                        $("#submitButton").show();
                        submit_type = "merge_table";

                        displayModal("Merge to Table", table_option);
                    },
                    error: function(err) {
                        // alert(err)

                    }
                });
            }

            // review exist tables and remove extra ones
            window.review_exist_table = function() {
                var exist_table_list = [];

                // remove same time table
                $('#loading_page .tableImage .check_duplicate').each(function() {
                    ref = $(this).attr('ref');
                    if (exist_table_list.indexOf(ref) > -1) {
                        $(this).parent().remove()
                    } else {
                        exist_table_list.push(ref);
                    }
                });

                if (exist_table_list.length > 0) {

                    $.ajax({
                        type: "POST",
                        url: '{site_url}loading',
                        data: {
                            'type': 'review_exist_table',
                            'array_time': exist_table_list
                        },
                        success: function(data) {

                            if (data.length > 1) {
                                var myObj = JSON.parse(data);

                                $('#loading_page .tableImage .check_duplicate').each(function() {
                                    reff = $(this).attr('ref');
                                    reff = parseInt(reff);

                                    if ($.inArray(reff, myObj) > -1) {
                                        $(this).parent().remove();
                                    }
                                });
                            }
                        },
                        error: function(err) {
                            //alert(err)
                        }
                    })
                }
            }

            window.moveItem = function(table) {
                // alert(table_num)
                if (keyList.length < 1) {
                    alert("Please select items before moving to?")
                    return;
                }

                var table_option = '<b style="color:red">Existing Table</b><br><br>';
                $.ajax({
                    type: "POST",
                    url: '{site_url}loading',
                    data: {
                        'type': 'loading_exist_table_to_move',
                        'table': table
                    },
                    success: function(dataList) {
                        dataList = JSON.parse(dataList)
                        // console.log(dataList)
                        i = 0;

                        let exist_table = [table];

                        dataList.map(obj => {
                            checked = (++i == 1) ? "checked" : '';
                            next_line = (i % 7 == 0) ? "<br/>" : '';

                            table_option += '<input ' + checked + ' type="radio" name="table_item_number" id="number_' + obj[1] + '" value="' + table + '_to_' + obj[1] + '"/><label for="number_' + obj[1] + '">&nbsp; ' + obj[0] + ' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>' + next_line;

                            // add to exist table
                            exist_table.push(obj[0]);
                        })

                        table_option += "<br/><hr> <b style='color:red'>New Table</b><br><br>";

                        i = 0;
                        let local_table;
                        let table_formated;

                        <?php foreach ($table_name_list as $item): ?>

                            local_table = '<?= $item ?>';
                            table_formated = local_table < 10 ? "0" + local_table : local_table;
                            if (!exist_table.includes(local_table)) {

                                next_line = (++i % 7 == 0) ? "<br/>" : '';
                                table_option += '<input type="radio" name="table_item_number" id="number_' + local_table + local_table + '" value="' + table + '_tonew_' + local_table + '"/><label for="number_' + local_table + local_table + '">&nbsp; ' + table_formated + ' &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>' + next_line;
                            }


                        <?php endforeach ?>

                        $("#submitButton").show();
                        submit_type = "moving_items";
                        displayModal("Moving Items to", table_option);

                    },
                    error: function(err) {
                        // alert(err)

                    }
                });
            }

            // align for cashier photo	
            $("#cashier_photo").css("padding-left", ($(document).width() / 2 - 400) + 'px')

            window.printFromSplit = function() {
                var split_way = $("input[type=radio][name=wayToSplit]:checked").val();
                print_split(split_way)

            }

            addonKey = false;

            addonOrder = () => {
                if (!addonKey) {
                    $("#addOnOrder").css("background-color", "red")
                } else {
                    $("#addOnOrder").css("background-color", "#3b65d1")
                }
                addonKey = !addonKey;
            }

            // add to side menu
            $("#sidemenu_entry_section").html($('.entry_section').html())

            // close day
            window.close_date = function() {

                $.ajax({
                    url: '{site_url}configs/done_day',
                    type: "post",
                    data: {
                        'action': "from_report"
                    },
                    success: function(data) {
                        // alert(data)
                        // console.log(data)
                        console.log("Close successfully")
                    },
                    error: function(err) {
                        // alert(err)
                        console.log(err)
                    }
                });
            }

            close_date();

            /**
             * offline internet
             */

            offline_red_color = false;
            function updateOfflineBadge() {
                if (!navigator.onLine) {
                    $("#offline").show();
                    $("#offline").css("color", offline_red_color ? "red" : "blue");
                    offline_red_color = !offline_red_color;
                } else {
                    $("#offline").hide();
                }
            }
            setInterval(updateOfflineBadge, 2000);

            /**
             * for offline Orders
             */

            offlineTime = 10000;
            setInterval(function() {
                if (noInternet()) {
                    if (!navigator.onLine) return;
                    $.ajax({
                        type: "POST",
                        url: '{site_url}loading',
                        data: {
                            'type': 'loading_offline_data'
                        },
                        success: function(data) {
                            // console.log( data )
                            saveDataHash(data)
                        },
                        error: function(err) {
                            // stop retry spam while internet is disconnected
                            localStorage.setItem("internet_on", 2);
                        }
                    })
                }

            }, offlineTime)

            if (!navigator.onLine) {
                localStorage.setItem("internet_on", 2);
            } else if (!localStorage.getItem("internet_on")) {
                localStorage.setItem("internet_on", 1);
            }
            window.addEventListener("offline", function() {
                localStorage.setItem("internet_on", 2);
            });
            window.addEventListener("online", function() {
                localStorage.setItem("internet_on", 1);
                checkAccount_hard_stop = false;
                checkAccount_pause_until = 0;
            });

            window.noInternet = function() {
                return localStorage.getItem("internet_on") == 2;
            }

            window.getDataHash = function() {
                if (localStorage.getItem("dataHash"))
                    return JSON.parse(localStorage.getItem("dataHash"));
                else
                    return [];
            }

            window.saveDataHash = function(datas, status = "save") {
                switch (status) {
                    case "insert":
                        let dataHash = getDataHash();
                        dataHash.push(datas);
                        datas = JSON.stringify(dataHash);
                        break;

                    default:

                        break;
                }

                // save data
                localStorage.setItem("dataHash", datas);
                console.log(JSON.parse(datas))
            }

        });
    </script>

    <script src="{assets}js/jquery.calculator.plugin.min.js"></script>
    <script src="{assets}js/jquery.calculator.min.js"></script>

    <script>
        $(function() {
            $.calculator.setDefaults({
                showOn: 'both',
                buttonImageOnly: true,
                buttonImage: '{assets}images/calculator.png'
            });
            $('#basicCalculator').calculator();
            //$('#sciCalculator').calculator({layout: $.calculator.scientificLayout});
        });
    </script>

    <script src="{assets}js/slidebars.js"></script>
    <script src="{assets}js/functions/cashier_offline_engine.js?v=20260329.26"></script>
    <script>
        window.cashier_site_url = '{site_url}';
        // Inline core functions to prevent "Parent refresh function not found" errors
        window.cashier_refreshOfflineUI = function() {
            console.log('[Cashier Parent] Manual refresh triggered from iframe');
            if (typeof displayOfflineOrdersOnly === 'function') {
                $('#offline_indicator').show();
                displayOfflineOrdersOnly();
            } else {
                console.log('[Cashier Parent] cashier.js not loaded, forcing reload...');
                location.assign(window.cashier_site_url + 'cashier');
            }
        };

        window.cashier_navigate = function() {
            var url = window.cashier_site_url + 'cashier';
            console.log('[Cashier Nav] Navigating to: ' + url);
            window.location.assign(url);
        };
    </script>
    <script src="{assets}js/scriptbars.js"></script>

    <script>window.cashier_site_url = '{site_url}';</script>
    <script src="{assets}js/functions/cashier.js?v=20260329.31"></script>
    <script>
        setTimeout(function() {
            if (navigator.onLine && typeof cashier_updateOfflineCache === 'function') {
                cashier_updateOfflineCache();
            }
            if (navigator.onLine && typeof cashier_updateTableTotalCache === 'function') {
                cashier_updateTableTotalCache();
            }
            if (typeof cashier_enhanceOnlineCards === 'function') {
                cashier_enhanceOnlineCards();
            }
        }, 600);
    </script>