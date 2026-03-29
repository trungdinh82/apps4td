<link href="{assets}css/drop_menu.css" rel="stylesheet">


<style>
    div .btn {
        display: inline-block;
    }

    .showhand {
        cursor: pointer;
        cursor: hand;
    }

    #category {
        margin-top: 8px;
    }

    .buttonColor {
        color: blue;
    }

    .clear {
        clear: both;
    }

    .show_off {
        display: none;
    }

    #search_input {
        width: 250px;
        height: 35px;
        color: #555;
        border: 1px solid #ccc;
        border-radius: 4px;
        padding-left: 10px;
        padding-right: 3px;
    }

    .button_submit {
        font-size: 19px;
        padding-top: 8px;
        font-style: italic;
    }

    .number_text {
        color: yellow;
        text-shadow: -1px 0 black, 0 1px black, 1px 0 black, 0 -1px black;
        padding: 11px;
        font-size: 1.5em;
    }

    .number_text_bg {
        background-color: pink;

    }

    .cart_input {
        width: 20px;
        height: 20px;
        display: none;
    }

    #extra_note {
        display: none;
    }

    .itembox {
        width: 20px;
        height: 20px;
    }


    fieldset.scheduler-border {
        border: 2px groove #ddd !important;
        padding: 0 0.2em 0.2em 0.4em !important;
        margin: 1em 0 1.5em 0 !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
        box-shadow: 0px 0px 0px 0px #000;

    }

    legend.scheduler-border {
        font-size: 1.3em !important;
        font-weight: bold !important;
        text-align: left !important;
        width: auto;
        padding: 0 10px;
        border-bottom: none;
        margin-bottom: 3px;
    }
</style>

<button class="btn btn-primary" onclick="testJavaCommands()">testJavaCommands</button>
<button class="btn btn-primary" onclick="terminalTesting()">Terminal Testing</button>
<button class="btn btn-primary" onclick="testConnection()">Testing connection</button>

<div id="togo_list_name"></div>

<div style="display:none">{table_name_list}</div>

<div id="item_list_number" style="display: none">
    <span id="id_list_number">
        <b style="font-size:1.5em">Qty:&nbsp;</b>
        <?php
        $n = 10;
        for ($i = 1; $i <= $n; $i++) {
            echo "<span class='number_text hand' onClick='setQuantity(this,{$i})'>" . $i . "</span>";
        }
        ?>
    </span>
    <div id="extra_note_food">
        <select onchange="addFoodMoney(this)" style="font-size:1.4em">

            <?php
            if (isset($note_list) && is_array($note_list) && count($note_list) > 0) {
                echo "<option value='' >Select a Note</option>";
                foreach ($note_list as $note) {

                    if (is_array($note['stuff']) && count($note['stuff']) > 0) {
                        echo "<optgroup label='{$note['title']}'>";

                        foreach ($note['stuff'] as $note_list1) {
                            if ($note_list1["price"] == "0.00") {
                                $val = trim($note_list1["name"]);
                            } else {
                                $val = "Add $" . $note_list1["price"] . ": " . trim($note_list1["name"]);
                            }

                            echo "<option value='{$val}'>" . $val . " </option>";
                        }
                        echo "</optgroup>";
                    }
                }
            }
            ?>

        </select>

        <input type="text" placeholder="Note for new food" id="food_note" style="font-size:1.3em;width:60%" />
        <button style="font-size:1.15em;margin-right:15px;" class="btn btn-primary"
            onclick="submitFoodNote(this)">Submit</button>
    </div>
</div>
<div class="mainPage" id="allTop">
    <?php if (!$kitchen_pos): ?>

        <div style="font-weight: bolder;color:red;font-size:0.9em;font-style:italic;display: none;" id="alert_refesh">
            <div style="padding-top:10px;">Please Click
                <a href="{site_url}waiter" style="color:blue">here</a> to change to Dinner menu
            </div>
        </div>
</div>

<?php endif; ?>

<div align="right" class="showTablePage"
    style="color:white;position: fixed;z-index: 999;top:150px;right:20px;width:13%;font-size:1.5em">

    <button type="button" class="btn  btn-lg btn-primary orderPage">Return</button>
    <a href="{site_url}login/logout" class="btn btn-lg btn-success" role="button">Log Out</a>
</div>

<div id="myTablePage" class="showTablePage"></div>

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
<!-- MAIN PAGE -->
<div class="mainPage" style="padding:1px;">
    <div class="row">
        <!-- cart order -->
        <div class="col-sm-4">
            <div id="checkOutPage">

                <h3 class="well well-sm" style="background-color:#af0e0e" align="center">
                    <span class="pull-left common">
                        <span class="button_submit hand showMorePrint" title="Can print without Internet"
                            alt="Can print without Internet">
                            Instant Print
                        </span>
                        -
                        <span class="button_submit hand hint_class">
                            Hint
                            <div style="display:none">
                                <table style="font-size:1.3em;">

                                    <tr>
                                        <td style="font-weight:bold">Ctrl + S</td>
                                        <td>Submit Order </td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold">Ctrl + D</td>
                                        <td>Delete Last Item </td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold">Ctrl + B</td>
                                        <td>Back to Parent Page </td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold">Ctrl + "+"</td>
                                        <td>Increse Quantity of Newest Item</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold">Ctrl + "-"</td>
                                        <td>Decrease Quantity of Newest Item</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold">Ctrl + I</td>
                                        <td>Stand inside Input Food Name</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold">Inside Input<br>Food Name </td>
                                        <td>
                                            <br>
                                            <ul>
                                                <li> <b>2P3</b>: Create 2 items of P3 code </li>
                                                <li> <b>--note</b>: Create a note for newest item</li>
                                                <li> <b>--add5</b>: Convert to "Add $5.00:"</li>
                                                <li> <b>4P3--note</b>: create 4 items of P4 with note</li>
                                                <li> <b>P3.2P5.P6</b>: create 1 item of P3, 2 items of P5 and 1 P6</li>
                                                <br>
                                                <li> <b>==tb:table#</b>: Submit for table #</li>
                                                <li> <b>==table:table#</b>: Submit for table #<br></li>

                                                <li> <b>==tg:name</b>: Submit for Togo Order with Name is Customer Name
                                                </li>
                                                <li> <b>==togo:name</b>: Submit for Togo Order with Name is Customer
                                                    Name<br></li>

                                                <li> <b>==dd:name</b>: Submit for DoorDash Order with Name is Customer
                                                    Name</li>

                                                <li> <b>==gh:name</b>: Submit for GrubHub Order with Name is Customer
                                                    Name</li>
                                                <li> <b>==ue:name</b>: Submit for UberEat Order with Name is Customer
                                                    Name</li>

                                            </ul>
                                        </td>
                                    </tr>
                                </table>

                            </div>
                        </span>
                    </span>

                    <span class="pull-center common">Cart</span>
                    <span class="pull-right common button_submit hand" id="showMoreAdd">Func</span>



                    <button type="button" class='icon-spinner icon-spin icon-large pull-right' id="loadingSpin"
                        style="display:none;"></button>


                </h3>

                <div class="form-inline">

                    <div style="padding-top:1px;margin-bottom:15px;" align="right">
                        <?php if (!$kitchen_pos): ?>
                            <span style="display:none;cursor: hand;cursor: pointer;" class="add_more_feature">
                                <input type="radio" name="print_to_kitchen" value="print" id="print_to_kit"
                                    checked="checked" />
                                <label for="print_to_kit"
                                    style="cursor: hand;cursor: pointer;"><b>Print</b></label>&nbsp;&nbsp;
                                <input type="radio" name="print_to_kitchen" value="no_print" id="no_print_to_kit" />
                                <label for="no_print_to_kit" style="cursor: hand;cursor: pointer;"><b>No Print to
                                        Kitchen</b></label>&nbsp;&nbsp;&nbsp;&nbsp;
                            </span>
                        <?php endif; ?>
                        <br>

                        <!--button type="button" class="btn btn-danger add_more_feature" id="holdOrder" style="display:none;">Hold</button>
                              
                              <button type="button" class="btn btn-danger add_more_feature" id="openHolder" style="display:none;">Open Holder</button-->

                        <?php if (!$kitchen_pos): ?>



                            <button type="button" class="btn btn-danger add_more_feature hand showMorePrint"
                                style="display:none;">Instant Print</button>

                            <span id="showPrintReceipt_span"><button type="button" class="btn btn-danger add_more_feature"
                                    id="showPrintReceipt" style="display:none;">Print</button></span>

                            <button type="button" class="btn btn-danger add_more_feature" id="showAddon"
                                style="display:none;">Add on</button>
                        <?php endif; ?>

                        <div id="addonList" class="selectionList" style="display:none;margin-top:15px;"></div>

                        <div id="printList" class="selectionList" style="display:none;margin-top:15px;"></div>

                        <div id="holderList" class="selectionList" style="display:none;margin-top:15px;"></div>
                    </div>

                </div>

                <div style="overflow:auto;" id="cart-table">
                    <ul id="cartID" class="list-group"></ul>
                    <div style="background-color:#abdcf5;padding-left:20px;">
                        <div id="note_detail_title"></div>
                    </div>
                    <div id="cart_temp">
                        <ul class="list-group"></ul>
                    </div>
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
                    <span class="pull-left common button_submit hand" style="padding-top:0px;">

                        <span id="mytable">My Table</span>
                        <!-- <span><img src="{assets}images/avatar.jpg" style="border-radius:50px;width:35px;padding-bottom: 10px;padding-right: 5px; "/></span>  -->
                        <!--span style="font-weight: bolder;font-size: 1.3em;">{waiter_name}</span-->

                        <select style='font-weight:bold;font-size:1.1em;color:black' id='user_nickname'>
                            {waiter_nick_list}
                        </select>

                    </span>
                    <span class="pull-right common button_submit hand" id="getTable">Submit<span id="number-item"
                            style="font-weight: bolder;color:red;"></span>


                    </span>

                </h3>

                <!-- search 1  -->
                <div id="search_form">
                    <div class="">
                        <span style="font-size:1.3em;"><input type="text" id="search_input" onkeyup="checkup(event)"
                                placeholder="Input food name" style="width:290px;">
                        </span>
                        <span>
                            <button type="button" class="btn btn-danger" id="search_button" style="font-size:1.2em;">Add
                                Item</button>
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

                        $i = 0;    // iterater for color list
                        $n = count($bgArray) - 2;

                        if ($categories && is_array($categories)) {
                            $count = 1;
                            $break = 0;
                            foreach ($categories as $key => $element) {
                                $value = $element[0];
                                if (count(explode(" ", $value)) > 2) {
                                    $pos = strripos($value, ' ');
                                    $value = substr_replace($value, "<br>", $pos, 0);
                                    $value = ucfirst($value);
                                }
                                if ($break++ % 4 == 0)
                                    echo "<div class='row'></div>";

                                echo '<a href="#" ref="sub' . $key . '" alt="' . $element[2] . '">
											<div class="btn btn-' . $bgArray[$i] . ' col-sm-auto" style="width:24%;font-size:1.33em;font-weight:bold;height:70px;margin:1px;">
												<div style="padding-top:4px;font-weight:bold;" class="common2">' . ($count++) . '. ' . $value . '</div>
											</div>
										</a>';
                                $i = ($i > $n) ? 0 : $i + 1;
                            }
                        }

                        echo '
									<div class="btn btn-success col-sm-auto" style="width:12%;font-size:1.33em;font-weight:bold;height:70px;margin:1px;padding-top:17px;padding-right:20px;" id="plusItem">
										<div style="padding-top:4px;font-weight:bold;color:white" class="common2" > Custom </div>
									</div>

									<div class="btn btn-danger col-sm-auto" style="width:12%;font-size:1.33em;font-weight:bold;height:70px;margin:1px;padding-top:17px;display:none;" id="minusItem">
										<div style="padding-top:4px;font-weight:bold;color:white" class="common2" > Delete Last </div>
									</div>
								';


                        ?>
                    </div>

                    <div style="display: none;">
                        <?php

                        if ($root_xml && $categories && is_array($categories)) {

                            foreach ($categories as $subKey => $subValue) {
                                $kind = $subValue[1];
                                $count = 1;
                                echo '<div id="sub' . $subKey . '" class="row">';
                                $sub = false;
                                foreach ($root_xml->children() as $item) {
                                    if ($subKey == $item['category']) {

                                        $table_name = str_replace(array("Vietnamese", "Spring Roll", "spring Roll", "shrimp", "Pork Meatball", "Lemon Grass", "Bubble Tea", "Grilled", "Vn"), array("VN", "S/Roll", "S/Roll", "Shrimp", "MeatBall", "", "", "", "VN"), $item['name']);

                                        $color = "";
                                        $bg = "success";

                                        if (strpos(strtolower($table_name), 'hicken') > 0) {
                                            $color = "#ff0000";
                                            $bg = 'danger';
                                        } else if (strpos(strtolower($table_name), 'eef') > 0) {
                                            $color = "#009933";
                                            $bg = 'success';
                                        } else if (strpos(strtolower($table_name), 'hrimp') > 0) {
                                            $color = "#8f10e3";
                                            $bg = 'danger';
                                        } else if (strpos(strtolower($table_name), 'ombo') > 0) {
                                            $color = "gray";
                                            $bg = 'info';
                                        } else if (strpos(strtolower($table_name), 'ork') > 0) {
                                            $color = "#10aee3";
                                            $bg = 'success';
                                        }

                                        $menu = '';
                                        if ($ipad_menu_dropdown) {
                                            for ($i = 1; $i < 11; $i++) {
                                                $menu .= '<a href="#" onclick="addQuality(this)">' . $i . '</a>';
                                            }
                                        }
                                        $temp_price = floatval($item["price"]) > 0.1 ? "$" . number_format(floatval($item["price"]), 2) : "";

                                        echo '<span class="dropdown"><span class="dropbtn"><a href="#" onclick="addItemToCart(this)" ref="' . $item['code'] . ": " . $item['name'] . ": " . $item['price'] . ": " . $item['color'] . '___' . $kind . '"><div class="bg-' . $bg . ' col-sm-4 item_button" style="width:100%;margin-bottom:3px;"><div style="margin:0.5em;font-weight:bold;font-size:1.2em;color:' . $color . '" class="common2" align="left">' . ($item['code']) . '.&nbsp;' . $table_name . '</div></div></a></span>
											<span class="dropdown-content" style="left:0;">' . $menu . '</span></span>											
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

            <!-- POPULAR -->
            <?php if ($aBestItem && is_array($aBestItem) && count($aBestItem) > 0): ?>

                <div>
                    <fieldset class="scheduler-border">
                        <legend class="scheduler-border"><span>Popular</span></legend>
                        <?php

                        if ($categories && is_array($categories)) {

                            foreach ($categories as $subKey => $subValue) {
                                $kind = $subValue[1];
                                foreach ($aBestItem as $item) {
                                    if ($subKey == $item['category']) {
                                        $name = explode(" ", trim($item['name']));

                                        if (count($name) > 2)
                                            $name = $name[0] . " " . $name[1];
                                        else
                                            $name = $item['name'];

                                        echo '<span class="dropdown"><a href="#" onclick="addItemToCart(this)" ref="' . $item['code'] . ": " . $item['name'] . ": " . $item['price'] . ": " . $item['color'] . '___' . $kind . '"><div class="bg-primary col-sm-2 item_button" style="width:100%;margin-bottom:1px;"><div style="margin:0.2em;padding-top:3px;font-size:1.2em;height:31px;color:#F3F3F3" class="common2" align="left">' . $name . '</div></div></a></span>&nbsp;';
                                    }
                                }
                            }
                        }


                        ?>
                    </fieldset>
                </div>

            <?php endif; ?>
            <!-- END POPULAR -->

            <!-- Extra NOTE -->

            <!-- hide note list if none -->
            <div <?php if (!(isset($note_list) && is_array($note_list) && count($note_list) > 0))
                        echo " style='display:none' "; ?>>
                <div id="extra_note">
                    <fieldset class="scheduler-border">
                        <legend class="scheduler-border">
                            <div style="padding:10px;">
                                <span style="font-size:1em">Add Notes</span>
                                &nbsp;
                                &nbsp;
                                <a class='btn btn-danger' style="font-size:0.8em;" id="submit_extra_note">Submit</a>

                                &nbsp;
                                <a class='btn btn-info' style="font-size:0.8em;" id="del_last_note">Delete Last Note</a>

                                &nbsp;
                                <a class='btn btn-info' style="font-size:0.8em;" id="clear_note">Clear Note</a>

                            </div>


                        </legend>

                        <div style="background-color:#c8ebf7">
                            <div id="note_list">
                                <?php

                                if (isset($note_list) && is_array($note_list) && count($note_list) > 0) {
                                    $colour = "primary";
                                    foreach ($note_list as $note) {

                                        if (is_array($note['stuff']) && count($note['stuff']) > 0) {
                                            echo "<span class='{$note["code"]} note_list'><a class='btn btn-{$colour}' onclick='show_hide_button(this, `#button_note_list_place` )' style='font-size:1.3em;height:40px;'>{$note['title']}</a>&nbsp;&nbsp;<span style='display:none'>";

                                            foreach ($note['stuff'] as $note_list) {
                                                if ($note_list["price"] == "0.00") {
                                                    $price = " ";
                                                } else {
                                                    $price = "$" . $note_list["price"] . ": ";
                                                }

                                                echo "<button onclick='writeNoteContent(this)' style='font-size:1.2em;margin-top:8px;height:40px;' value='" . $price . trim($note_list["name"]) . "' >" . $price . trim($note_list["name"]) . " </button>&nbsp;&nbsp;";
                                            }
                                            echo "</span></span>";
                                        }
                                    }

                                    echo "<span class=' note_list'><a class='btn btn-primary' style='font-size:1.3em;height:40px;' id='extra_note_button'>Extra Note</a></span>";

                                    echo '<div><div id="button_note_list_place">&nbsp;</div></div>';
                                }
                                ?>

                            </div>
                        </div>
                    </fieldset>
                </div>
            </div>


            <!-- END Extra NOTE -->
            <style>
                .button_price {
                    width: 100px;
                    margin: 3px;
                }

                .fl {
                    float: left
                }
            </style>



        </div>
        <!-- end menu -->
    </div>
</div>

<!-- END MAIN PAGE -->

<!-- EXTENDED PAGE -->


<!-- END EXTENDED PAGE -->

<!-- EXTRA NOTE -->
<style>
    .button_note {
        margin: 3px;
        width: 108px;
        font-size: 1.3em;
    }

    ;
</style>
<div class="extra_note_combo" style="display:none">
    <div class="fl" style="border-right: 0.5px solid blue;padding:10px;margin-right:10px;">
        <h3 style="text-align:center;font-weight:bold">Price</h3>
        <button class='btn btn-info button_price button_note' value="0.50" onclick="note_price(this)">$0.50</button>
        <button class='btn btn-info button_price button_note' value="1.00" onclick="note_price(this)">$1.00</button><br>

        <?php
        for ($i = 1; $i <= 8; $i++) {
            echo "<button class='btn btn-info button_price button_note' value='" . number_format($i + 1, 2) . "' onclick='note_price(this)' >$" . number_format($i + 1, 2) . "</button>";
            if (($i) % 2 == 0)
                echo "<br>";
            else
                echo "&nbsp;";
        }
        ?>

    </div>

    <div class="fl" style="padding:10px;margin-right:10px;">

        <h3 style="font-weight:bold;padding-left:150px;">
            Item
            (
            <button class='btn btn-danger ' onclick="note_name_extra_func('No')">No</button> &nbsp;
            <button class='btn btn-danger ' onclick="note_name_extra_func('Only')">Only</button>
            <button class='btn btn-danger ' onclick="note_name_extra_func('Add')">Add</button>
            )
        </h3>

        <?php
        foreach ($extra_note_item as $items) {
            $item_list = explode(",", $items);
            echo "<div style='margin-bottom:15px;'>";
            foreach ($item_list as $key => $item) {
                echo "<button class='btn btn-primary button_note' onclick='note_name(this)'>" . $item . "</button>";
                if (($key + 1) % 5 == 0)
                    echo "<br/>";
            }
            echo "</div>";
        }
        ?>
        <br>
        <textarea placeholder="Item Note" cols=61 rows=3></textarea>
        <div class="btn btn-success button_note" onclick="note_submit(this)" style="margin-bottom:60px;">Submit</div>


    </div>

    <br clear="both" />
</div>
</div>

<!-- END EXTRA NOTE -->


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
                    <input type="text" class="form-control" id="inputName" style="height:50px; font-size:1.5em;"
                        placeholder="Name of new item">
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-addon">$</div>
                            <input type="number" min=0 class="form-control" id="inputAmount"
                                onkeyup="inputAmount(this, event)" placeholder="Amount"
                                style="height: 50px;width:120px; font-size:1.5em;">
                        </div>
                        <button type="button" class="btn btn-info" id="addCustom"
                            style="height: 49px;width:100px; font-size:1.5em;margin-left:5px;">Submit</button>
                    </div>
                </div>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-default" id="closeButtonCustom" data-dismiss="modal">Close</button>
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
                <span id="extra_button"></span>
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
                    <div id="buttons_id">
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
                            | &nbsp;
                            <input type="number" style="width:50px;font-weight:bold;" maxlength="4" placeholder="$"
                                step="0.5" id="add_more_money" />
                            <a href="javascript:void(0)" onclick="moreVal('add_more_money')"
                                class="btn btn-primary">Add</a>&nbsp;



                        </div>

                        <div style="margin-top:5px;margin-bottom:15px;">
                            Quantity:&nbsp;
                            <button>1</button>&nbsp;&nbsp;
                            <button>2</button>&nbsp;&nbsp;
                            <button>3</button>&nbsp;&nbsp;
                            <button>4</button>&nbsp;&nbsp;
                            <button>5</button>&nbsp;&nbsp;
                        </div>

                        <div id="button_list_add">

                            <?php if (isset($food_list) && !empty($food_list) && count($food_list) > 0): ?>
                                <?php
                                $colour = "primary";
                                for ($i = 0; $i < count($food_list); $i++) {
                                    if (strpos($food_list[$i], '--')) {
                                        if ($i != 0)
                                            echo "</span></span>";
                                        $new_content = '123' . $food_list[$i];
                                        $parts = explode('--', $new_content);

                                        //$colour = ( $colour == "primary" )?"success": "primary";

                                        echo "<span><a class='btn btn-{$colour}' onclick='show_hide_button(this, `#button_list_place` )'>{$parts[1]}</a>&nbsp;&nbsp;<span style='display:none'>";
                                        $i++;
                                    }

                                    if ($i < count($food_list)) {
                                        echo "<button onclick='writeContent(this)' style='font-size:1.1em;margin-top:15px;'> " . trim($food_list[$i]) . " </button>&nbsp;&nbsp;";
                                    }
                                }

                                echo "</span></span>";
                                ?>
                                <div>

                                    <div id="button_list_place">&nbsp;</div>
                                </div>

                            <?php endif; ?>

                        </div>
                    </div>

                    <div style="margin-top:15px;margin-bottom:5px">
                        <!--hr-->
                        <div style="float: left;">
                            <button class="btn btn-lg" style="border: 2px solid #4CAF50;">Togo</button>

                        </div>
                        <div style="float:right;">
                            <a href="javascript:deleteLastNote()" class="btn btn-danger" role="button">Delete last
                                note</a>
                        </div>
                        <div style="clear: both;"></div>

                        <hr>
                        <input type="checkbox" id="checkedTime" />
                        <label for="checkedTime">
                            <?php echo ($eating_time == "dinner") ? "Lunch" : "Dinner"; ?>
                            &nbsp;Portion
                        </label>

                        &nbsp;&nbsp;
                        <input type="checkbox" onclick="hideButtons(true)" id="hideButtons" />
                        <label for="hideButtons">
                            Hide buttons above
                        </label>



                    </div>
                </div>
                <!-- End Note -->

                <textarea class="form-control" rows="3" id="item_note" style="margin-top:4px;"
                    placeholder="Take a note here"></textarea>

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

                    {more_service}
                    <label class="radio-inline">
                        <input type="radio" name="dineOrTogo" value="{key}">{value}
                    </label>
                    {/more_service}

                    <?php if ($delivery_option): ?>
                        <label class="radio-inline">
                            <input type="radio" name="dineOrTogo" value="delivery">Delivery
                        </label>
                    <?php endif; ?>

                </div>

                <div id="select2way">
                    <hr>
                    <div id="for_dining" class="select2way">
                        <b>Please Choose Table:</b>
                        <div id="target_table_number" style="font-size:1.4em;margin-top:10px;"></div>
                    </div>
                    <div id="for_togo" class="select2way">
                        <b style="font-size:1.2em;">Please input:</b>&nbsp;&nbsp;
                        <input type="text" name="target_customer_name" placeholder="Name or Phone Number"
                            style="font-weight:bold;font-size: 1.2em;width: 320px;"
                            id="togo_addName_text" /><span></span>
                        <div id="togoNameList"></div>
                        <button class="btn btn-primary virtual_keyboard" style="margin-top:10px;">Virtual
                            Keyboard</button>
                        <div id="virtual_keyboard_togo" style="display:none;"></div>

                    </div>

                    <?php if ($delivery_option): ?>
                        <div id="for_delivery" class="select2way">
                            <b style="font-size:1.2em;">Please input:</b>&nbsp;&nbsp; <input type="text"
                                name="target_customer_address" placeholder="Address"
                                style="font-weight:bold;font-size: 1.2em;width: 320px;"
                                id="delivery_add_text" /><span></span>
                            <button class="btn btn-primary virtual_keyboard" style="margin-top:10px;">Virtual
                                Keyboard</button>
                            <div id="virtual_keyboard_delivery" style="display:none;"></div>
                        </div>
                    <?php endif; ?>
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
                {username}
            </span>
        </li>
        <?php if ($counting_turn): ?>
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

    var price_item_list = {price_item_list};

    var $ipad_menu_dropdown = {ipad_menu_dropdown};

    var note_extra_list = []

    $waiter_alert = '';
    <?php if ($waiter_alert): ?>
        $waiter_alert = true;
    <?php endif; ?>

    $table_name_list = [];
    <?php foreach ($table_name_list as $item): ?>
        $table_name_list.push('<?= $item ?>');
    <?php endforeach; ?>

    $delivery_option = false;
    <?php if ($waiter_alert): ?>
        $delivery_option = true;
    <?php endif; ?>

    $barcode_config = false;
    <?php if ($barcode_config): ?>
        $barcode_config = true;
    <?php endif; ?>

    $kitchen_show = false;
    <?php if ($kitchen_show): ?>
        $kitchen_show = true;
    <?php endif; ?>

    $kitchen_pos = false;
    <?php if ($kitchen_pos): ?>
        $kitchen_pos = true;
    <?php endif; ?>

    $tax = {tax};

    $(function() {

        $.getScript(assets + "js/functions/waiter_extend.js?v=20260329.5", function(data, textStatus, jqxhr) {
            // success
        });

        $.getScript(assets + "js/functions/control.js", function(data, textStatus, jqxhr) {
            // success
        });

        // add to side menu
        $("#sidemenu_entry_section").html($('.entry_section').html())

        // hide old design at cashier
        if (self != top) {
            $("#allTop").hide()
            $("#sidemenuId").hide()
        }
    });

    // end main function 

    function disableF5(e) {
        if (e.which == 116) {
            // let check = confirm("Do you want to refesh?")
            // if(!check)
            // 	e.preventDefault();
        }
    }

    $(document).on("keydown", disableF5)

    // Move Item Dialog HTML Structure
    function createMoveItemDialogHTML() {
        return (
            "<div id='moveItemDialog' style='display:none;position:fixed;top:0;left:0;width:100%;height:100%;background-color:rgba(0,0,0,0.5);z-index:9999;'>" +
                "<div style='position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:white;border-radius:8px;padding:20px;width:90%;height:90%;overflow-y:auto;box-shadow:0 4px 20px rgba(0,0,0,0.3);'>" +
                    "<div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;border-bottom:2px solid #eee;padding-bottom:10px;'>" +
                        "<h3 style='margin:0;color:#333;font-size:1.5em;'>Move Items Between Guests</h3>" +
                        "<button onclick='closeMoveItemDialog()' style='background:none;border:none;font-size:24px;color:#999;cursor:pointer;padding:5px;'>&times;</button>" +
                    "</div>" +
                    "<div id='guestBoxesContainer' style='display:flex;gap:15px;flex-wrap:wrap;justify-content:center;'>" +
                        "<!-- Guest boxes will be dynamically inserted here -->" +
                    "</div>" +
                    "<div style='text-align:center;margin-top:20px;padding-top:15px;border-top:1px solid #eee;'>" +
                        "<button onclick='closeMoveItemDialog()' style='background-color:#6c757d;color:white;border:none;padding:10px 20px;border-radius:4px;cursor:pointer;font-size:14px;'>Close</button>" +
                    "</div>" +
                "</div>" +
            "</div>"
        );
    }

    // Add the dialog HTML to the page
    $(document).ready(function() {
        $('body').append(createMoveItemDialogHTML());
    });
</script>