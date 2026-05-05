sessionStorage.removeItem("table_index");
// localStorage.clear()

// Cấu trúc cart_combo mới thay thế cart_key và cart_value
var cart_combo = [];

/**
 * cart_combo structure:
 * {
 *   id: "combo_1",
 *   combo_items: [
 *     {
 *       id_item: "pho_tai",
 *       name_item: "Phở tái",
 *       price_item: 50000,
 *       status: "pending",
 *       order_item_id: "order_item_1",
 *       color: "brown",
 *       group: "Món chính",
 *       guests: [
 *         {
 *           guest_number: 1,
 *           guest_quantity: 1,
 *           note: "Thêm trứng và hành tây",
 *           extra_options: [
 *             {
 *               option_name: "Thêm trứng",
 *               price: 5000
 *             }
 *           ]
 *         }
 *       ]
 *     }
 *   ]
 * }
 */

var guest_number = 0;
var guest_active = 0; // Default to 0 for Shared Item
var guest_count = 0; // Track number of guests created
var show_move_item_button = false; // Track whether to show Move Item button
var selectedItemsToMove = []; // Track selected items for moving between guests
var existing_order_items = {}; // Lưu trữ mã HTML các món ăn cũ theo khách
var guest_assignments_changed = false; // Theo dõi nếu có sự thay đổi客 vị của món cũ
var cartLength = 0;

// Helper functions for cart_combo
function generateComboId() {
    return "combo_" + Date.now() + "_" + Math.random().toString(36).substr(2, 9);
}

function generateItemId() {
    return "item_" + Date.now() + "_" + Math.random().toString(36).substr(2, 9);
}

function generateOrderItemId() {
    return "order_" + Date.now() + "_" + Math.random().toString(36).substr(2, 9);
}

// Parse item string from old format to extract info
function parseItemString(itemString) {
    var parts = itemString.split(note_delimiter);
    var mainPart = parts[0];
    var notePart = parts[1] || "";

    var mainParts = mainPart.split(": ");
    if (mainParts.length < 4) {
        console.error("Invalid item string format:", itemString);
        return null;
    }

    var code = mainParts[0];
    var name = mainParts[1];
    var price = parseFloat(mainParts[2]);
    var colorAndGroup = mainParts[3];

    // Extract color and group from colorAndGroup
    var color = "#ffffff";
    var group = "Default";

    if (colorAndGroup.includes("___")) {
        var colorGroupParts = colorAndGroup.split("___");
        color = colorGroupParts[0];
        group = colorGroupParts[1] || "Default";
    } else {
        color = colorAndGroup;
    }

    return {
        code: code,
        name: name,
        price: price,
        color: color,
        group: group,
        note: notePart,
    };
}

// Convert cart_combo to total cart length
function getCartLength() {
    var total = 0;
    for (var combo of cart_combo) {
        for (var item of combo.combo_items) {
            for (var guest of item.guests) {
                total += guest.guest_quantity;
            }
        }
    }
    cartLength = total;
    return total;
}

// Add guest function
window.addGuest = function () {
    guest_count++;
    guest_active = guest_count;
    show_move_item_button = true; // Show Move Item button after adding guest

    // Refresh cart display to show new guest tab
    showCart();

    // Show notification
    // alert("Guest " + guest_count + " added! Click on the Guest " + guest_count + " tab to add items for this guest.");
};

// Update guest display for all items
function updateGuestDisplay() {
    // This function will be called to update the display with guest information
    // The actual guest information will be shown in the cart display
}

// Update the active guest indicator in the subtotal section
function updateActiveGuestIndicator() {
    var activeGuestTitle = getGuestTitle(guest_active);
    var indicator = $(".subtotal-section .active-guest-indicator");
    if (indicator.length > 0) {
        indicator.html(
            "New items will be added to: <strong style='color:" +
            getGuestBackgroundColor(guest_active) +
            ";'>" +
            activeGuestTitle +
            "</strong>"
        );
    }
}

// Select guest function
window.selectGuest = function (guestNumber) {
    guest_active = guestNumber;

    // Update all guest sections and headers for active state
    $(".guest-section").each(function () {
        var header = $(this).find(".guest-header");
        var headerOnClick = header.attr("onclick") || "";
        var match = headerOnClick.match(/\d+/);
        
        if (match) {
            var headerGuestNumber = parseInt(match[0]);
            if (headerGuestNumber === guestNumber) {
                // Active Tab: Brighter Teal background + Blue border
                header.css("background-color", "#00695c"); 
                $(this).css("border", "3px solid #007bff");
                $(this).css("transform", "scale(1.01)");
            } else {
                // Inactive Tab: Deep Teal background + Standard border
                header.css("background-color", "#004d40");
                $(this).css("border", "1px solid #004d40");
                $(this).css("transform", "scale(1)");
            }
        }
    });

    // Update the active guest indicator
    updateActiveGuestIndicator();

    // Show notification
    var guestTitle = getGuestTitle(guestNumber);
    console.log(
        "Selected guest: " + guestTitle + " (Guest number: " + guestNumber + ")"
    );
};

// Get guest title based on guest number
function getGuestTitle(guestNumber) {
    if (guestNumber === 0) {
        return "Shared Item";
    } else {
        return "Guest " + guestNumber;
    }
}

// Create tabbed cart interface
function createTabbedCartInterface(guestItems, guestTotals) {
    // Create array of all guests from 0 to guest_count
    var allGuestNumbers = [];
    for (var i = 0; i <= guest_count; i++) {
        allGuestNumbers.push(i);
    }

    // Also include any guests that have items but might be higher than guest_count
    var existingGuestNumbers = Object.keys(guestItems).map(Number);
    existingGuestNumbers.forEach(function(num) {
        if (!allGuestNumbers.includes(num)) {
            allGuestNumbers.push(num);
        }
    });

    // Also include any guests from existing_order_items
    var orderGuestNumbers = Object.keys(existing_order_items).map(Number);
    orderGuestNumbers.forEach(function(num) {
        if (!allGuestNumbers.includes(num)) {
            allGuestNumbers.push(num);
        }
    });

    // Sort the array
    allGuestNumbers.sort(function(a, b) { return a - b; });

    if (allGuestNumbers.length === 0) {
        return "<div style='text-align:center;padding:20px;color:#666;'>No items in cart</div>";
    }

    var str =
        "<div class='guest-sections-container' style='margin-bottom:10px;line-height:normal;'>";

    // Create separate sections for each guest
    allGuestNumbers.forEach(function(guestNumber) {
        var guestTitle = getGuestTitle(guestNumber);
        var guestTotal = guestTotals[guestNumber] || 0;
        var items = guestItems[guestNumber] || [];
        var isActive = guestNumber === guest_active;

        // Guest tab/header - Deep Teal background, White text
        var headerBg = isActive ? "#00695c" : "#004d40";
        var sectionBorder = isActive ? "3px solid #007bff" : "1px solid #004d40";

        str += "<div class='guest-section' style='margin-bottom:15px; border:" + sectionBorder + "; border-radius:8px; overflow:hidden; transition:all 0.3s ease;'>";
        str +=
            "<div class='guest-header' onclick='selectGuest(" +
            guestNumber +
            ")' " +
            "style='background-color:" + headerBg + "; color:white; padding:12px 15px; cursor:pointer; font-weight:bold; font-size:1.1em; text-align:center; transition:all 0.3s ease;'>" +
            guestTitle +
            " - $" +
            guestTotal.toFixed(2) +
            "</div>";

        // Guest items area - Light Gray background
        str +=
            "<div class='guest-items' style='background-color:#f0f0f0; padding:10px;'>";
        
        // Add new items (White background)
        if (items.length > 0) {
            items.forEach(function(item) {
                str += item.html;
            });
        }

        // Add existing items (Gray background)
        if (existing_order_items[guestNumber] && existing_order_items[guestNumber].length > 0) {
            existing_order_items[guestNumber].forEach(function(item) {
                var noteHtml = "";
                if (item.note && item.note.length > 2) {
                    noteHtml = "<br/><div style='font-size:0.65em;padding-top:2px;'>" + item.note.replace(/, /g, "<br/>").replace(/,/g, "<br/>") + "</div>";
                }

                str +=
                    "<div class='existing-item' style='padding:12px; margin-bottom:8px; border-radius:10px; background-color:#d3d3d3; border:1px solid #bcbcbc; box-shadow:inset 0 1px 3px rgba(0,0,0,0.1);'>" +
                    "<div style='display:flex; justify-content:space-between; align-items:center;'>" +
                    "<div style='flex:1;'>" +
                    "<div style='font-weight:bold; color:#333; font-size:1.1em;'>" + item.name + "</div>" +
                    noteHtml +
                    "</div>" +
                    "<div style='background-color:rgba(0,0,0,0.05); padding:4px 10px; border-radius:15px; font-weight:bold; color:#333; font-size:1em; border:1px solid rgba(0,0,0,0.1);'>" +
                    item.quantity + " x $" + item.price +
                    "</div>" +
                    "</div>" +
                    "</div>";
            });
        }
        
        if (items.length === 0 && (!existing_order_items[guestNumber] || existing_order_items[guestNumber].length === 0)) {
            str += "<div style='text-align:center; color:#999; font-style:italic; padding:10px;'>No items</div>";
        }

        str += "</div>"; // End guest-items

        str += "</div>"; // End guest-section
    });

    str += "</div>";

    return str;
}

// Get background color for guest
function getGuestBackgroundColor(guestNumber) {
    var colors = {
        0: "#495057", // Dark Gray for Shared Item
        1: "#0056b3", // Dark Blue for Guest 1
        2: "#1e7e34", // Dark Green for Guest 2
        3: "#e0a800", // Dark Yellow for Guest 3
        4: "#c82333", // Dark Red for Guest 4
        5: "#138496", // Dark Cyan for Guest 5
        6: "#5a32a3", // Dark Purple for Guest 6
        7: "#e55100", // Dark Orange for Guest 7
        8: "#1a7a7a", // Dark Teal for Guest 8
        9: "#c2185b", // Dark Pink for Guest 9
    };

    return colors[guestNumber] || "#495057";
}

// Initialize guest tabs functionality
function initializeGuestTabs() {
    // Add click handlers for tabs
    $(".nav-tabs a").click(function (e) {
        e.preventDefault();

        // Remove active class from all tabs and panes
        $(".nav-tabs li").removeClass("active");
        $(".tab-pane").removeClass("active");

        // Add active class to clicked tab
        $(this).parent().addClass("active");

        // Show corresponding tab pane
        var target = $(this).attr("href");
        $(target).addClass("active");

        // Set the active guest based on the tab clicked
        var guestNumber = parseInt(target.replace("#guest", ""));
        guest_active = guestNumber;

        // Refresh the subtotal section to update the active guest indicator
        updateActiveGuestIndicator();

        // Show notification about guest selection
        var guestTitle = getGuestTitle(guestNumber);
        console.log(
            "Selected guest: " + guestTitle + " (Guest number: " + guestNumber + ")"
        );
    });

    // Add some CSS for better guest section styling
    if (!$("#guest-sections-css").length) {
        $("head").append(
            "<style id='guest-sections-css'>" +
                ".guest-sections-container {" +
                "    margin-bottom: 20px;" +
                "}" +
                ".guest-section {" +
                "    margin-bottom: 15px;" +
                "}" +
                ".guest-header {" +
                "    transition: all 0.3s ease;" +
                "    box-shadow: 0 2px 4px rgba(0,0,0,0.1);" +
                "}" +
                ".guest-header:hover {" +
                "    transform: translateY(-2px);" +
                "    box-shadow: 0 4px 8px rgba(0,0,0,0.2);" +
                "}" +
                ".guest-items {" +
                "    box-shadow: 0 2px 4px rgba(0,0,0,0.1);" +
                "    overflow: hidden;" +
                "}" +
                ".cart-item {" +
                "    transition: all 0.2s ease;" +
                "    display: block !important;" +
                "    float: none !important;" +
                "    clear: both !important;" +
                "    width: 100% !important;" +
                "    box-sizing: border-box !important;" +
                "}" +
                ".cart-item:hover {" +
                "    transform: translateX(5px);" +
                "    box-shadow: 0 4px 8px rgba(0,0,0,0.15);" +
                "}" +
                ".guest-items::after {" +
                "    content: '';" +
                "    display: table;" +
                "    clear: both;" +
                "}" +
            "</style>"
        );
    }
}

// Find item in cart_combo by matching criteria
function findItemInCart(itemString) {
    var parsed = parseItemString(itemString);
    if (!parsed) return null;

    for (var comboIndex = 0; comboIndex < cart_combo.length; comboIndex++) {
        var combo = cart_combo[comboIndex];
        for (var itemIndex = 0; itemIndex < combo.combo_items.length; itemIndex++) {
            var item = combo.combo_items[itemIndex];
            if (
                item.id_item === parsed.code &&
                item.name_item === parsed.name &&
                item.price_item === parsed.price
            ) {
                return {
                    comboIndex: comboIndex,
                    itemIndex: itemIndex,
                    item: item,
                };
            }
        }
    }
    return null;
}

// Convert cart_combo to legacy cart_key and cart_value format for compatibility
function convertCartComboToLegacy() {
    var cart_key = [];
    var cart_value = [];

    for (var combo of cart_combo) {
        for (var cartItem of combo.combo_items) {
            for (var guest of cartItem.guests) {
                // Calculate total price including extra options
                var itemPrice = cartItem.price_item;
                var extraPrice = 0;
                for (var option of guest.extra_options) {
                    extraPrice += option.price;
                }
                var totalItemPrice = itemPrice + extraPrice;

                // Create item string in old format
                var itemString =
                    cartItem.id_item +
                    ": " +
                    cartItem.name_item +
                    ": " +
                    totalItemPrice +
                    ": " +
                    cartItem.color +
                    "___" +
                    cartItem.group +
                    "___" +
                    guest.guest_number;
                if (guest.note) {
                    itemString += note_delimiter + guest.note;
                }

                cart_key.push(itemString);
                cart_value.push(guest.guest_quantity);
            }
        }
    }

    return { cart_key, cart_value };
}

// Convert cart_combo data to legacy format (for offline sync)
function convertCartComboToLegacyFromData(cart_combo_data) {
    var cart_key = [];
    var cart_value = [];

    for (var combo of cart_combo_data) {
        for (var cartItem of combo.combo_items) {
            for (var guest of cartItem.guests) {
                // Calculate total price including extra options
                var itemPrice = cartItem.price_item;
                var extraPrice = 0;
                for (var option of guest.extra_options) {
                    extraPrice += option.price;
                }
                var totalItemPrice = itemPrice + extraPrice;

                // Create item string in old format
                var itemString =
                    cartItem.id_item +
                    ": " +
                    cartItem.name_item +
                    ": " +
                    totalItemPrice +
                    ": " +
                    cartItem.color +
                    "___" +
                    cartItem.group +
                    "___" +
                    guest.guest_number;
                if (guest.note) {
                    itemString += "__note__" + guest.note;
                }

                cart_key.push(itemString);
                cart_value.push(guest.guest_quantity);
            }
        }
    }

    return { cart_key, cart_value };
}
var currentElement = "";
var table_name = "";
var status_of_add_table_button = true;
var status_extra_note_food = false;
var addon_key = 0;

var minus_plus_shortcut = [];

var note_delimiter = "__note__";

var submit_type = "";

var package_input = "";

var quantity_number = 0;

var holdList = [];
var holdList_value = [];

var documentSize = $(document).width();

ipad_size = 799;
var focus_add_item = true;

var iterator_add = 0;

function setKey(key_name, key_value) {
    sessionStorage.setItem(key_name, key_value);
}

function getKey(key_name) {
    return sessionStorage.getItem(key_name);
}

// create virtual keyboard
keyboard_virtual = "1234567890qwertyuiopasdfghjklzxcvbnm";
combo_character = "<hr><div style='margin-top:10px;margin-left:3px;'>";

for (i = 0; i < keyboard_virtual.length; i++) {
    switch (i) {
        case 10:
            combo_character +=
                "</div><div style='margin-top:13px;margin-left:12px;'>";
            break;

        case 20:
            combo_character +=
                "</div><div style='margin-top:13px;margin-left:35px;'>";
            break;

        case 29:
            combo_character +=
                "</div><div style='margin-top:13px;margin-left:70px;'>";
            break;
    }
    combo_character +=
        "<button class='btn btn-primary btn-lg' style='margin-right:6px;padding:14px 18px;font-size:22px;'>" +
        keyboard_virtual[i] +
        "</button>";
}

combo_character +=
    "</div><div style='margin-top:13px;margin-left:60px;'><button class='btn btn-info btn-lg' style='width:300px;font-size:22px'>Space</button> <button class='btn btn-danger btn-lg' style='font-size:22px'>Back Space</button> </div>";

// virtual keyboard for togo and delivery
$("#virtual_keyboard_togo").html(combo_character);

if ($delivery_option) {
    $("#virtual_keyboard_delivery").html(combo_character);
    $("#virtual_keyboard_delivery button").click(function () {
        var character = $(this).html();

        var parent = $(this).parent().parent();

        if (parent.attr("id") == "virtual_keyboard_delivery") {
            // delivery
            var element = $("#delivery_add_text");
        } else {
            // togo
            var element = $("#togo_addName_text");
        }

        var input_content = element.val();

        if (character == "Space") {
            element.val(input_content + " ");
        } else if (character == "Back Space") {
            element.val(input_content.slice(0, -1));
        } else {
            element.val(input_content + character);
        }
        //togoTagSet( '#togo_addName_text','#togoNameList');
    });
}

$("#virtual_keyboard_togo button").click(function () {
    var character = $(this).html();

    var parent = $(this).parent().parent();

    if (parent.attr("id") == "virtual_keyboard_delivery") {
        // delivery
        var element = $("#delivery_add_text");
    } else {
        // togo
        var element = $("#togo_addName_text");
    }

    var input_content = element.val();

    if (character == "Space") {
        element.val(input_content + " ");
    } else if (character == "Back Space") {
        element.val(input_content.slice(0, -1));
    } else {
        element.val(input_content + character);
    }
    //togoTagSet( '#togo_addName_text','#togoNameList');
});

$(".virtual_keyboard").click(function () {
    $(this).hide().next().show();
});

window.extraNoteFood = function (ele) {
    var val = $(ele).is(":checked");
    status_extra_note_food = val;
};

$("#holdOrder").click(function () {
    $(".cart_input").show();
    $("#cartID .cart_input").each(function () {
        for (i = 0; i < holdList.length; i++) {
            if (holdList[i] == $(this).val()) {
                $(this).prop("checked", true);
                break;
            }
        }
    });
});

window.check_hold_order = function (element) {
    var value = $(element).val();

    if ($(element).prop("checked") == true) {
        holdList.push(value);
    } else {
        delete_hold_order(value);
    }
};

// New check_hold_order function for cart_combo structure
window.check_hold_order_combo = function (element) {
    // Get itemIndex from the element's data or calculate it
    var listItem = $(element).closest("li");
    var itemIndex = $("#cartID li").index(listItem);

    var currentPos = 0;
    var found = false;
    var itemString = "";

    // Find the item at the specified index and create item string
    for (var combo of cart_combo) {
        for (var cartItem of combo.combo_items) {
            for (var guest of cartItem.guests) {
                if (currentPos === itemIndex) {
                    // Calculate total price including extra options
                    var itemPrice = cartItem.price_item;
                    var extraPrice = 0;
                    for (var option of guest.extra_options) {
                        extraPrice += option.price;
                    }
                    var totalItemPrice = itemPrice + extraPrice;

                    itemString =
                        cartItem.id_item +
                        ": " +
                        cartItem.name_item +
                        ": " +
                        totalItemPrice +
                        ": " +
                        cartItem.color;
                    if (guest.note) {
                        itemString += note_delimiter + guest.note;
                    }
                    found = true;
                    break;
                }
                currentPos++;
            }
            if (found) break;
        }
        if (found) break;
    }

    if (found) {
        if ($(element).prop("checked") == true) {
            holdList.push('"' + itemString + '"');
        } else {
            delete_hold_order('"' + itemString + '"');
        }
    }
};

window.delete_hold_order = function (item) {
    for (i = 0; i < holdList.length; i++) {
        if (holdList[i] == item || holdList[i] == '"' + item + '"') {
            holdList.splice(i, 1);
            break;
        }
    }
};

// end virtual keyboard

// stop show menu with desktop

if ($(window).width() < 1030) $("#showPrintReceipt_span").hide();

if ($(window).width() < 1030 || $ipad_menu_dropdown != 1) {
    $(".dropdown-content").remove();
} else {
    //$('#id_list_number').hide();
}

//  prevent enter key
$("textarea").bind("keypress", function (e) {
    if ((e.keyCode || e.which) == 13) {
        return false;
    }
});

// auto complete

$("#search_input").autocomplete({
    source: availableTags,
});

// use for find similar name when input name for togo

// function togoTagSet(ide, insertId){
// togo_name_list = togoTags.split(',');
// var insertId = $(insertId);
// var insert_content = "";
// var ide_content = $(ide).val();

// if(ide_content == ""){
// insertId.html('');
// return;
// }

// for(i=0; i < togo_name_list.length; i++){
// if( togo_name_list[i].indexOf( ide_content ) > -1 ){
// insert_content += "<button onclick='insertName(this)' style='margin-top:4px;'>"+togo_name_list[i]+"</button>&nbsp;&nbsp;";
// }
// }
// insertId.html(insert_content);

// }

window.insertName = function (element) {
    $("#togo_addName_text").val($(element).html());
};

$("#togo_addName_text").keydown(function (e) {
    if (e.which == 13) {
        $("#submitButton").click();
    }
});

var multi_select = false;

window.multiSelect = function () {
    multi_select = !multi_select;
};

window.addFoodMoney = function (ele) {
    var first_input_val = $(ele).val();

    var second_input_val = $(ele).parent().find("input").eq(0);

    var add_comma = second_input_val.val().length < 1 ? "" : ", ";

    $(second_input_val)
        .val(second_input_val.val() + add_comma + first_input_val)
        .focus();
};

window.submitFoodNote = function (ele) {
    if (cart_combo.length == 0) return;

    var second_input_val = $(ele).parent().find("input").eq(0);
    var extra_note = second_input_val.val();

    // Get the last added item
    if (cart_combo.length > 0) {
        var lastCombo = cart_combo[cart_combo.length - 1];
        if (lastCombo.combo_items.length > 0) {
            var lastItem = lastCombo.combo_items[lastCombo.combo_items.length - 1];
            var lastGuest = lastItem.guests[lastItem.guests.length - 1];

            // do more detail at note
            var note_parts = extra_note.split(", ");

            // extra stuff on note
            for (var j = 0; j < note_parts.length; j++) {
                if (note_parts[j].length > 3) {
                    if (
                        note_parts[j].indexOf(".00:") > -1 ||
                        note_parts[j].indexOf(".50:") > -1
                    ) {
                        // split each part
                        var partDetail = note_parts[j].split(":");
                        if (partDetail[1].length > 2) {
                            var priceDetail = parseFloat(partDetail[0].split("$")[1]);
                            var titleDetail =
                                "Add " +
                                partDetail[1].trim() +
                                " for(" +
                                lastItem.name_item +
                                ")";

                            // Add as extra option
                            lastGuest.extra_options.push({
                                option_name: titleDetail,
                                price: priceDetail,
                            });
                        }
                    }
                }
            }

            extra_note = extra_note.replace(/:/g, "-");

            // Add to existing note
            if (lastGuest.note && lastGuest.note.length > 0) {
                lastGuest.note += ", " + extra_note;
            } else {
                lastGuest.note = extra_note;
            }
        }
    }

    second_input_val.val("");
    showCart();

    $("div #extra_note_food").hide();

    if (!multi_select) {
        $("#closeButton").click();
    }
};

// get sub category
$("#category a").click(function () {
    multi_select = false;
    status_extra_note_food = false;
    $("div #extra_note_food").hide();
    $("div #extra_note_food").hide();

    attribute = $(this).attr("ref");

    // get list of quantity number and add to sub list
    $("#item_list_number .number_text").eq(0).addClass("number_text_bg");
    quantity_number = 1;

    $content =
        "<div align='center'>" +
        $("#item_list_number").html() +
        "</div><br clear='both'>" +
        $("#" + attribute).html();

    // open dialog
    displayModal(
        `<b style='margin-right:20px;'>Select Multi Item  <input type='checkbox' onclick='multiSelect()' style='width:20px;height:20px; ' /> </b>
	<span>
		Extra Note  
		<input type='checkbox' onclick='extraNoteFood(this)' style='width:20px;height:20px;' id='extraNoteFood'/>
	</span>
	`,
        $content + "<br clear='both'>"
    );

    clear_note();
    // set first note list after choose note category
    $("#note_list a").first().click();

    // save table exist list
    $.ajax({
        type: "POST",
        url: site_url + "loading",
        data: { type: "loading_exist_table" },
        success: function (dataList) {
            tableExistList = dataList;
        },
        error: function (err) {
            //alert('No Internet');
        },
    });

    // save table exist option list
    $.ajax({
        url: site_url + "loading",
        type: "post",
        data: { type: "getTableList" },
        success: function (data) {
            tableOptionExistList = data;
        },
    });
});

// loading alert
// temporary stop working

if ($waiter_alert) {
    window.loadlink = function () {
        $.ajax({
            type: "POST",
            url: site_url + "loading",
            data: { type: "loading_for_alert_waiter" },
            success: function (data) {
                if (data.length > 5) {
                    displayModal("Pick up your Food", data);

                    $("#chatAudio")[0].play();
                    $("#trig").hide();
                }
            },
            error: function (err) {
                // alert(err)
            },
        });
    };
}

// loading alert waiter when food is ready or size of tablet
setInterval(function () {
    if ($waiter_alert) {
        loadlink(); // this will run after every ? seconds
    }
}, 8000);

// sound to alert waiter
$(
    '<audio id="chatAudio"><source src="' +
    assets +
    'extend/notify.ogg" type="audio/ogg"><source src="' +
    assets +
    'extend/notify.mp3" type="audio/mpeg"><source src="' +
    assets +
    'extend/notify.wav" type="audio/wav"></audio>'
).appendTo("body");

$(".cleanOrder").on("click", function () {
    clearData();
});

// print without internet

$(".showMorePrint").on("click", function () {
    var content = "";
    var food_name = "";
    var food_cost = "";
    var food_val = 0;

    var table = "<table>";

    var subTotal = 0;

    // Loop through cart_combo instead of cart_key/cart_value
    for (var combo of cart_combo) {
        for (var item of combo.combo_items) {
            for (var guest of item.guests) {
                food_name = item.name_item;
                food_cost = item.price_item;
                food_val = guest.guest_quantity;

                // Calculate total price including extra options
                var totalPrice = food_cost;
                for (var option of guest.extra_options) {
                    totalPrice += option.price;
                }

                table +=
                    "<tr><td style='width:15%'>" +
                    food_val +
                    "</td><td style='width:65%'>" +
                    food_name +
                    "</td><td style='width:20%;text-align:right'>$" +
                    (totalPrice * food_val).toFixed(2) +
                    "</td></tr>";

                subTotal += totalPrice * food_val;

                content +=
                    item.id_item +
                    ": " +
                    item.name_item +
                    ": " +
                    totalPrice +
                    ": " +
                    item.color +
                    "--" +
                    food_val +
                    "</n>";
            }
        }
    }
    table += "<tr><td colspan=3><hr></td></tr>";
    table +=
        "<tr><td colspan='2'>Sub Total</td><td style='width:20%;text-align:right'>$" +
        subTotal.toFixed(2) +
        "</td></tr>";

    table +=
        "<tr><td colspan='2'>Tax</td><td style='width:20%;text-align:right'>$" +
        (subTotal * $tax).toFixed(2) +
        "</td></tr>";

    var total = subTotal * (1 + $tax);

    table +=
        "<tr><td colspan='2'>Total</td><td style='width:20%;text-align:right'>$" +
        total.toFixed(2) +
        "</td></tr>";

    table += "<tr><td colspan=3><hr></td></tr>";

    table +=
        '<tr><td colspan="3" style="font-size:1.2em;" align="center"> <div style="padding:4px 0px 5px 0px">THIS TOTAL DOES NOT INCLUDE <b>TIP</b><div style="padding-top:5px">THANK YOU !!!</div></div></td></tr> ';

    table +=
        '<tr><td>Tip</td><td style="padding-left:45px;">Amount</td><td>Total</td></tr> ';

    table +=
        "<tr><td>18%</td><td style='padding-left:45px;'>$" +
        (total * 0.18).toFixed(2) +
        "</td><td>$" +
        (total * 1.18).toFixed(2) +
        "</td></tr>";

    table +=
        "<tr><td>20%</td><td style='padding-left:45px;'>$" +
        (total * 0.2).toFixed(2) +
        "</td><td>$" +
        (total * 1.2).toFixed(2) +
        "</td></tr>";

    table +=
        "<tr><td>25%</td><td style='padding-left:45px;'>$" +
        (total * 0.25).toFixed(2) +
        "</td><td>$" +
        (total * 1.25).toFixed(2) +
        "</td></tr>";

    table += "</table>";
    $("#printBody").html(table);

    //alert(content)
    $("#printBill").print();
});

//show
$("#showMoreAdd").click(function () {
    $(".add_more_feature").fadeToggle(1000);
    // hide custom
    $("#add_item_form").hide();

    //hide
    hide_selection();
});

window.on_off_submit = function () {
    var hasExisting = Object.keys(existing_order_items).length > 0;
    if (cart_combo.length < 1 && !hasExisting) {
        $("#getTable").hide();
    } else $("#getTable").show();
};

//$("#trig").on("click",function(){
//	  // $('#chatAudio')[0].play();
//	  $(this).hide();
//});

if (documentSize < ipad_size) {
    $(".ipadClass").hide();
}

// for searching food name by pressing key
$("#search_input")
    .click(function () {
        $(this).val("");
    })
    .keypress(function (e) {
        var key = e.which;
        if (key == 13) {
            // the enter key code
            $("#search_button").click();
            return false;
        } // end if
    });

// extra -- add for search
window.checkup = function (e) {
    if (isShift) return;

    var value = e.target.value.trim();

    if (value.toLowerCase().indexOf("add") == 2 && value.length == 6) {
        if (!isNaN(value.charAt(5))) {
            $("#search_input").val("--Add $" + value.charAt(5) + ".00: ");
        }
    }
};

$("#search_button").click(function () {
    // start '--' for note
    // start '==' for add table or togo service
    // #food name : add # of food name
    // food name or food code

    var extra_job = false;

    // work for ==
    if (self == top) {
        extra_job = true;
    } else if (parent.page_title().includes("cashier")) {
        extra_job = true;
    }

    order_number = $("#search_input").val().trim();

    if (order_number.length < 2) return;

    var element_list = [];

    var split_character = ".";

    if (order_number.indexOf(split_character) >= 2) {
        element_list = order_number.split(split_character);
    } else {
        if (order_number.indexOf("--") >= 2) {
            element_list = order_number.split("--");
            element_list[1] = "--" + element_list[1];
        } else {
            element_list[0] = order_number;
        }
    }

    for (iter = 0; iter < element_list.length; iter++) {
        order_number = element_list[iter].trim();

        // check extra note first ( start with -- )
        if (order_number.indexOf("--") == 0) {
            if (cartLength > 0) {
                note_extra_list[0] = order_number.slice("2");

                $("#submit_extra_note").click();
                $("#search_input").val("");
                return;
            } else {
                displayModal(
                    "Notice",
                    "<h3>Please add at least 1 item before adding note !!!</h3>"
                );
            }
        } else {
            // for post to table or togo
            if (order_number.indexOf("==") == 0 && extra_job) {
                var string = order_number.slice("2");

                parts = string.split(":");
                if (parts.length == 2) {
                    var kind = parts[0].trim().toLowerCase();

                    switch (kind) {
                        case "table":
                        case "tb":
                            if (parseInt(parts[1]) > 0) {
                                var table_number = parseInt(parts[1]);
                                package_input = "dine--" + table_number;
                            }
                            break;
                        case "tg":
                        case "togo":
                            kind = "togo";

                        default:
                            if (
                                kind.includes("togo") ||
                                kind.includes("ue") ||
                                kind.includes("gh") ||
                                kind.includes("dd")
                            ) {
                                if (parts[1].length > 1) {
                                    var deliver_name = parts[1].trim().toLowerCase();
                                    var firstLetter = deliver_name.charAt(0).toUpperCase();
                                    var remain = deliver_name.slice(1);
                                    deliver_name = firstLetter + remain;

                                    kind =
                                        kind == "dd"
                                            ? "door_dash"
                                            : kind == "ue"
                                                ? "uber_eat"
                                                : kind == "gh"
                                                    ? "grub_hub"
                                                    : "togo";
                                    package_input = kind + "--" + deliver_name;
                                }
                            } else {
                                displayModal(
                                    "<font style='color:red'>Error</font>",
                                    "<h2>Sorry - Wrong Syntax !!!</h2>"
                                );
                                return;
                            }
                            // console.log(parts[0] + "::" + parts[1] )
                            break;
                    }

                    if (cartLength < 1) {
                        displayModal(
                            "<span style='color:red'>Notice</span>",
                            "<h3>Please add at least 1 item before submitting !!!</h3>"
                        );
                        return;
                    }

                    $("#search_input").val("");
                    finishOrder();
                }

                // console.log("done quick order")
                return;
            }
        }
        // get list table to add

        var count = 1;

        // split number and name as 2P3
        if (parseInt(order_number) > 0) {
            count = parseInt(order_number);
            order_number = order_number.slice(count.toString().length);
        }

        if (price_item_list[order_number] === undefined) {
            var error = true;
            for (var item_name in price_item_list) {
                if (
                    price_item_list[item_name]
                        .toLowerCase()
                        .indexOf(order_number.toLowerCase() + ":") > -1
                ) {
                    order_number = item_name;
                    error = false;
                    break;
                }
            }

            if (error) return;
        } else {
            count = 1;
        }

        attr = price_item_list[order_number];
        currentElement = attr;
        addItem(currentElement, count);
    }

    showCart();
    $("#search_input").val("");
});

window.hide_selection = function () {
    $(".selectionList").hide();
    addon_key = "";
};

$("#openHolder").click(function () {
    // get list table to add
    hide_selection();

    $.ajax({
        url: site_url + "loading",
        type: "post",
        data: { type: "getTableList", kind: "holder" },
        success: function (data) {
            var tableList =
                "<b style='font-size:1.3em;'>Holder Tables:</b> &nbsp;<select class='form-control' onchange='openHolderTable(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>" +
                data +
                "</select>";
            $("#holderList").html(tableList).show();
        },
    });
});

// for add on item
$("#showAddon").click(function () {
    // stop focuss add item
    focus_add_item = false;
    // get list table to add
    hide_selection();

    // for testing
    if (serverOn) {
        data = tableOptionExistList;
        var tableList =
            "<b style='font-size:1.3em;'>Add on:</b> &nbsp;<select class='form-control' onclick='alert(4)' onchange='addon(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>" +
            data +
            "</select>";
        $("#addonList").html(tableList).show();
        return;
    }

    $.ajax({
        url: site_url + "loading",
        type: "post",
        data: { type: "getTableList" },
        success: function (data) {
            var tableList =
                "<b style='font-size:1.3em;'>Add on:</b> &nbsp;<select class='form-control' onchange='addon(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>" +
                data +
                "</select>";
            $("#addonList").html(tableList).show();
        },
        error: function (err) {
            data = tableOptionExistList;
            var tableList =
                "<b style='font-size:1.3em;'>Add on:</b> &nbsp;<select class='form-control' onchange='addon(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>" +
                data +
                "</select>";
            $("#addonList").html(tableList).show();
        },
    });
});

window.openHolderTable = function (tableNumber) {
    addon_key = tableNumber;

    //get holder item
    $.ajax({
        url: site_url + "loading",
        type: "post",
        data: {
            type: "getHolderItem",
            tableNumber: tableNumber,
            note_delimiter: note_delimiter,
        },
        success: function (data) {
            cart_combo = [];
            var itemList = JSON.parse(data);

            for (i = 0; i < itemList.length; i++) {
                addItem(itemList[i].code, parseInt(itemList[i].quantity));
            }
            callCart();
        },
    });
};

window.callCart = function () {
    showCart();
};

window.addon = function (value) {
    addon_key = value;
};

// for printing receipt
$("#showPrintReceipt").click(function () {
    // get list table to add
    hide_selection();
    $.ajax({
        url: site_url + "loading",
        type: "post",
        data: { type: "getTableList" },
        success: function (data) {
            var temp = "";
            if ($kitchen_show)
                temp =
                    "&nbsp;&nbsp;&nbsp;&nbsp;<input type='radio' name='printing_type' value='kitchen' id='printing_kitchen'/><label for='printing_kitchen'>Kitchen</label>";

            var tableList =
                "<b style='font-size:1.3em;'>Print:</b> &nbsp;&nbsp;<input type='radio' name='printing_type' value='receipt' id='printing_receipt' checked/><label for='printing_receipt'>Receipt</label>" +
                temp +
                "&nbsp;&nbsp;&nbsp;&nbsp;<select class='form-control' onchange='printReceipt(this.value)' style='font-size:1.3em;'><option value=0>- to table -</option>" +
                data +
                "</select>";
            $("#printList").html(tableList).show();
        },
    });
});

window.printReceipt = function (value) {
    var checkbox_name = $("input[name=printing_type]:checked").val();

    var $user_nickname = $("#user_nickname").val();

    if (checkbox_name == "kitchen") printForKitchen(value);
    else {
        printOrder(value, $user_nickname);
    }
    $("#showMoreAdd").click();
};

// add table number

$("#addTable").click(function () {
    table_name = $(this).prev().val();
    if (table_name.length < 1) {
        $(".modal-title").html("<h3>Notice</h3>");
        $(".modal-body1").html(
            "<span style='color:red;'>Please Input table name</span>"
        );

        $("#myModal").modal();

        displayModal("Select item", $content + "<br clear='both'>");
    } else {
        // check exist of this table

        addTableButton();
        $.ajax({
            url: site_url + "loading",
            type: "post",
            data: { type: "checkExistTable", table_name: table_name },
            success: function (data) {
                if (!data) {
                    displayModal(
                        "<h3>Notice</h3>",
                        "<span style='color:red;'>This table is not available. Please input another</span>"
                    );

                    $(this).prev().focus();

                    status_of_add_table_button = false;
                    addTableButton();

                    return;
                }
            },
        }); // end ajax
    }
});

// check amount input
window.inputAmount = function (element, event) {
    //$('#inputAmount').keyup(function(event){

    value = $(element).val();
    //alert('-'+value+'-')
    if (!$.isNumeric(value)) {
        $(element).val("");
    } else {
        if (event.code.toLowerCase() == "backspace") {
            value = value.slice(0, -1);
        } else {
            if (value.indexOf(".") > -1) {
                value.replace(".", "");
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

// add more money
window.moreVal = function (ele) {
    val = $("#" + ele).val();

    if (val.length < 1) {
        $("#" + ele).val(1);
        return;
    }

    val = parseFloat(val);

    if (val <= 0) return;

    val = "$" + val.toFixed(2);
    // inList = true;
    addNote("#item_note", val);
};

// for add more custom item
$("#addCustom").click(function () {
    check = false;

    itemName = $("#inputName").val();

    amount = $("#inputAmount").val();
    amount = parseFloat(amount);

    if (amount > 0) {
        if (itemName.length < 2) {
            itemName = "Custom";
        }

        check = true;
    } else {
        alert("Amount is invalid");
        $("#inputAmount").val("");
        return;
    }

    if (check) {
        var code = 9 + Math.floor(Math.random() * 9999);
        currentElement =
            "Xtra" + code + ": " + itemName + ": " + amount + ": #42f4f1___custom";
        addInCart(currentElement);
    }

    $("#inputName, #inputAmount").val("");
    $("#closeButtonCustom").click();
});

// show dialog
window.clearData = function (ignore_data = false) {
    if (!ignore_data) {
        cart_combo = [];
        cartLength = 0;
        // Reset guest information
        guest_count = 0;
        guest_active = 0; // Reset to Shared Item
        existing_order_items = {}; // Clear existing items when clearing data
    }

    currentElement = "";
    showCart();
    table_name = "";
    addon_key = 0;

    focus_add_item = true;

    note_extra_list = [];

    showNoteList();

    // open table
    $("#addTable").html("Add");
    status_of_add_table_button = true;

    var submit_type = "";
    package_input = "";

    $("input[name=print_to_kitchen]").eq(0).prop("checked", true);
    $("#cart_temp ul").html("");
};

window.addItemToCart = function (element) {
    var currentElement = $(element).attr("ref");

    if (qualitySet > 0) {
        quantity_number = qualitySet;
        qualitySet = 0;
    }

    quantity_number = quantity_number > 0 ? quantity_number : 1;

    addItem(currentElement, quantity_number);
    quantity_number = 0;

    if (!(status_extra_note_food || multi_select)) {
        $("#closeButton").click();
    }

    if (status_extra_note_food) {
        $("div #extra_note_food").show();
        $("div #extra_note_food #food_note").focus();
    }

    showCart();
};

window.addItem = function (item, quantity, extraNoteMoneyPosition = -1) {
    var parsed = parseItemString(item);
    if (!parsed) {
        console.error("Cannot parse item string:", item);
        return;
    }

    // Try to find existing item in cart_combo
    var found = false;
    for (var combo of cart_combo) {
        for (var cartItem of combo.combo_items) {
            if (
                cartItem.id_item === parsed.code &&
                cartItem.name_item === parsed.name &&
                cartItem.price_item === parsed.price
            ) {
                // Add to existing guest or create new guest
                if (cartItem.guests.length > 0) {
                    var lastGuest = cartItem.guests[cartItem.guests.length - 1];
                    if (
                        lastGuest.note === parsed.note &&
                        lastGuest.guest_number === guest_active
                    ) {
                        // Same note and same guest, increase quantity
                        lastGuest.guest_quantity += quantity;
                    } else {
                        // Different note or different guest, create new guest
                        cartItem.guests.push({
                            guest_number: guest_active,
                            guest_quantity: quantity,
                            note: parsed.note || "",
                            extra_options: [],
                        });
                    }
                } else {
                    // No guests, create first guest
                    cartItem.guests.push({
                        guest_number: guest_active,
                        guest_quantity: quantity,
                        note: parsed.note || "",
                        extra_options: [],
                    });
                }
                found = true;
                break;
            }
        }
        if (found) break;
    }

    if (!found) {
        // Create new combo with new item
        var newCombo = {
            id: generateComboId(),
            combo_items: [
                {
                    id_item: parsed.code,
                    name_item: parsed.name,
                    price_item: parsed.price,
                    status: "pending",
                    order_item_id: generateOrderItemId(),
                    color: parsed.color,
                    group: parsed.group,
                    guests: [
                        {
                            guest_number: guest_active,
                            guest_quantity: quantity,
                            note: parsed.note || "",
                            extra_options: [],
                        },
                    ],
                },
            ],
        };

        if (
            extraNoteMoneyPosition > -1 &&
            extraNoteMoneyPosition < cart_combo.length
        ) {
            cart_combo.splice(extraNoteMoneyPosition, 0, newCombo);
        } else {
            cart_combo.push(newCombo);
        }
    }

    // Update cartLength
    cartLength = getCartLength();
};

window.deleteItem = function (item) {
    var parsed = parseItemString(item);
    if (!parsed) {
        console.error("Cannot parse item string:", item);
        return;
    }

    for (var comboIndex = 0; comboIndex < cart_combo.length; comboIndex++) {
        var combo = cart_combo[comboIndex];
        for (var itemIndex = 0; itemIndex < combo.combo_items.length; itemIndex++) {
            var cartItem = combo.combo_items[itemIndex];
            if (
                cartItem.id_item === parsed.code &&
                cartItem.name_item === parsed.name &&
                cartItem.price_item === parsed.price
            ) {
                // Find guest with matching note
                for (
                    var guestIndex = 0;
                    guestIndex < cartItem.guests.length;
                    guestIndex++
                ) {
                    var guest = cartItem.guests[guestIndex];
                    if (guest.note === parsed.note) {
                        if (guest.guest_quantity > 1) {
                            guest.guest_quantity -= 1;
                        } else {
                            // Remove guest
                            cartItem.guests.splice(guestIndex, 1);

                            // If no guests left, remove item
                            if (cartItem.guests.length === 0) {
                                combo.combo_items.splice(itemIndex, 1);

                                // If no items left, remove combo
                                if (combo.combo_items.length === 0) {
                                    cart_combo.splice(comboIndex, 1);
                                }
                            }
                        }
                        cartLength = getCartLength();
                        return;
                    }
                }
            }
        }
    }
};

window.updateCart = function (item, quantity, position) {
    if (quantity < 1) {
        // delete item completely
        deleteItem(item);
    } else {
        // Update quantity - need to find item by position in flat structure
        var currentPos = 0;
        var found = false;

        for (var combo of cart_combo) {
            for (var cartItem of combo.combo_items) {
                for (var guest of cartItem.guests) {
                    if (currentPos === position) {
                        guest.guest_quantity = parseInt(quantity);
                        found = true;
                        break;
                    }
                    currentPos++;
                }
                if (found) break;
            }
            if (found) break;
        }
    }

    cartLength = getCartLength();
    showCart();
};

window.showCart = function () {
    console.log("showCart called. cart_combo:", cart_combo);
    console.log("existing_order_items:", existing_order_items);
    // clear note select list
    if (cartLength < 1) $("#minusItem").hide();
    else $("#minusItem").show();

    itemBoxSelected = [];

    var cart_num = getCartLength();
    cart_num = cart_num > 0 ? "(" + cart_num + ")" : "";

    $("#number-item").text(cart_num);

    var total = 0;
    var itemIndex = 0;

    // Group items by guest
    var guestItems = {};
    var guestTotals = {};

    for (var combo of cart_combo) {
        for (var cartItem of combo.combo_items) {
            for (var guest of cartItem.guests) {
                var guestNumber = guest.guest_number || 0;
                var guestTitle = getGuestTitle(guestNumber);

                // Initialize guest arrays if not exists
                if (!guestItems[guestNumber]) {
                    guestItems[guestNumber] = [];
                    guestTotals[guestNumber] = 0;
                }

                // Calculate total price including extra options
                var itemPrice = cartItem.price_item;
                var extraPrice = 0;
                for (var option of guest.extra_options) {
                    extraPrice += option.price;
                }
                var totalItemPrice = itemPrice + extraPrice;

                total += totalItemPrice * guest.guest_quantity;
                guestTotals[guestNumber] += totalItemPrice * guest.guest_quantity;

                var note_temp = guest.note ? guest.note.replaceAll(",", "<br>") : "";

                // Create item string for compatibility with existing functions
                var itemString =
                    cartItem.id_item +
                    ": " +
                    cartItem.name_item +
                    ": " +
                    totalItemPrice +
                    ": " +
                    cartItem.color;
                if (guest.note) {
                    itemString += note_delimiter + guest.note;
                }

                // Create item HTML with improved styling for colored backgrounds
                var itemHtml =
                    "<div class='cart-item' style='background-color:rgba(255,255,255,0.95);margin-bottom:8px;border-radius:8px;padding:12px;box-shadow:0 2px 4px rgba(0,0,0,0.2);border:1px solid rgba(255,255,255,0.3);display:block;clear:both;'>" +
                    "<div style='display:flex;justify-content:space-between;align-items:center;'>" +
                    "<div style='flex:1;'>" +
                    "<div style='font-weight:bold;font-size:1.1em;color:#333;margin-bottom:4px;'>" +
                    "<a href='#' onclick='showToolCombo(" +
                    itemIndex +
                    ")' style='color:#333;text-decoration:none;cursor:pointer;transition:color 0.2s ease;' onmouseover='this.style.color=\"#007bff\"' onmouseout='this.style.color=\"#333\"'>" +
                    cartItem.name_item +
                    "</a>" +
                    "</div>" +
                    (note_temp
                        ? "<div class='cart_note' style='font-size:0.7em;color:#666;font-style:italic;'>" +
                        note_temp +
                        "</div>"
                        : "") +
                    "</div>" +
                    "<div style='display:flex;align-items:center;gap:12px;'>" +
                    "<div style='background-color:rgba(0,0,0,0.1);padding:6px 10px;border-radius:15px;font-weight:bold;color:#333;border:1px solid rgba(0,0,0,0.1);'>" +
                    guest.guest_quantity +
                    " x $" +
                    totalItemPrice.toFixed(2) +
                    "</div>" +
                    "<div style='display:flex;gap:8px;'>" +
                    "<span class='glyphicon glyphicon-minus showhand' onclick='itemToolCombo(\"minus\"," +
                    itemIndex +
                    ")' style='cursor:pointer;color:#dc3545;font-size:1.2em;padding:4px;border-radius:3px;background-color:rgba(220,53,69,0.1);border:1px solid rgba(220,53,69,0.2);'></span>" +
                    "<span class='glyphicon glyphicon-trash showhand' onclick='itemToolCombo(\"delete\"," +
                    itemIndex +
                    ")' style='cursor:pointer;color:#dc3545;font-size:1.2em;padding:4px;border-radius:3px;background-color:rgba(220,53,69,0.1);border:1px solid rgba(220,53,69,0.2);'></span>" +
                    "<span class='glyphicon glyphicon-plus showhand' onclick='itemToolCombo(\"plus\"," +
                    itemIndex +
                    ")' style='cursor:pointer;color:#28a745;font-size:1.2em;padding:4px;border-radius:3px;background-color:rgba(40,167,69,0.1);border:1px solid rgba(40,167,69,0.2);'></span>" +
                    "</div>" +
                    "<div style='display:flex;gap:8px;'>" +
                    "<input type='checkbox' class='itembox' onclick='itemBox(" +
                    itemIndex +
                    ")' style='transform:scale(1.2);' />" +
                    "<input type='checkbox' class='cart_input' onclick='check_hold_order_combo(this)' style='transform:scale(1.2);' />" +
                    "</div>" +
                    "</div>" +
                    "</div>" +
                    "</div>";

                guestItems[guestNumber].push({
                    html: itemHtml,
                    itemIndex: itemIndex,
                    itemString: itemString,
                    quantity: guest.guest_quantity,
                });

                // Update shortcut for last item
                if (itemIndex === cartLength - 1) {
                    minus_plus_shortcut[0] = itemString;
                    minus_plus_shortcut[1] = guest.guest_quantity;
                    minus_plus_shortcut[2] = itemIndex;
                }

                itemIndex++;
            }
        }
    }

    // Create tabbed interface
    var str = createTabbedCartInterface(guestItems, guestTotals);

    if (self != top && parent.page_title() == "cashier") {
        // offline in cashier

        var dataInside = [];

        for (var combo of cart_combo) {
            for (var cartItem of combo.combo_items) {
                for (var guest of cartItem.guests) {
                    // Calculate total price including extra options
                    var itemPrice = cartItem.price_item;
                    var extraPrice = 0;
                    for (var option of guest.extra_options) {
                        extraPrice += option.price;
                    }
                    var totalItemPrice = itemPrice + extraPrice;

                    dataInside.push({
                        quantity_paid: "",
                        credit: "",
                        cash: "",
                        note: guest.note || "",
                        code: cartItem.id_item,
                        name: cartItem.name_item,
                        price: totalItemPrice.toFixed(2),
                        quantity: guest.guest_quantity,
                    });
                }
            }
        }

        var dataHash = {
            key: "random number",
            create: "local",
            type: "cashier",
            user: "",
            table: "",
            alert: "",
            delete_reason: "",
            package: "",
            package_info: "",
            discount_type: "",
            discount_price: "",
            val: dataInside,
        };

        // console.log(dataHash)
    }

    if (total > 2) {
        total += total * $tax;
        total = total.toFixed(2);
        var activeGuestTitle = getGuestTitle(guest_active);
        str =
            "<div class='subtotal-section' style='background-color:white;padding:15px;margin-bottom:10px;border-radius:5px;box-shadow:0 2px 4px rgba(0,0,0,0.1);'>" +
            "<div style='display:flex;justify-content:space-between;align-items:center;'>" +
            "<div>" +
            "<span style='color:red;font-size:1.3em;font-weight:bolder;'>Subtotal + Tax: $" +
            total +
            "</span>" +
            "<div class='active-guest-indicator' style='font-size:0.9em;color:#666;margin-top:3px;'>New items will be added to: <strong style='color:" +
            getGuestBackgroundColor(guest_active) +
            ";'>" +
            activeGuestTitle +
            "</strong></div>" +
            "</div>" +
            "<div style='display:flex;gap:10px;'>" +
            "<button type='button' class='btn btn-primary btn-sm' onclick='addGuest()' style='background-color:#007bff;border:none;padding:8px 16px;border-radius:4px;color:white;font-weight:bold;'>Add Guest</button>" +
            (show_move_item_button
                ? "<button type='button' class='btn btn-secondary btn-sm' onclick='showMoveItemDialog()' style='background-color:#6c757d;border:none;padding:8px 16px;border-radius:4px;color:white;font-weight:bold;'>Move Item</button>"
                : "") +
            "</div>" +
            "</div>" +
            "</div>" +
            str;
    }

    $("#cartID").html(str);

    on_off_submit();
    if (cartLength < 1) {
        $("#extra_note").hide();
    } else {
        $("#extra_note").show();
    }
};

// delete item
window.delete_item = function () {
    item = currentElement + note_delimiter + note;
    $(".cancelItem").click();
    updateCart(item, 0);
};

var avoid_list = new Array(
    "Add",
    "No",
    "Less",
    "Steam",
    "1",
    "2",
    "3",
    "4",
    "5"
);

var inList = false;

window.deleteLastNote = function () {
    note = $("#item_note").val();
    newList = note.split(",");
    newList.pop();
    $("#item_note").val(newList.join());
};

window.addNote = function (noteElement, contain_add) {
    note = $(noteElement).val();

    if (inList) {
        inList = false;
    } else {
        note += ", ";
    }

    if (contain_add.indexOf("$") > -1) {
        note += ", Add " + contain_add + ": ";
    } else {
        note += contain_add;

        if (avoid_list.indexOf(contain_add) == -1) {
            inList = false;
        } else {
            note += " ";
        }
    }

    if (note[0] == ",") note = note.slice(2);

    note = note.replace(", ,", ",");
    note = note.replace("  ", " ");
    note = note.replace(" ,", ",");

    $(noteElement).val(note);
    $("#item_note").focus();

    if (contain_add.indexOf("$") > -1 || avoid_list.indexOf(contain_add) > -1)
        inList = true;
};

$("#add_stuff button").click(function () {
    contain = $(this).text();
    addNote("#item_note", contain);
});

window.addSpecific = function () {
    textAreaVal = $("#item_note").val();
    if (textAreaVal.length < 5) return;

    quality = $("#numberID").val();

    more_noteVal = $("#more_note").html();
    more_noteVal +=
        "<br><span><button>" +
        textAreaVal +
        " for (" +
        quality +
        ")" +
        "</button>&nbsp;<a href='javascript:delete_siblingNote(this)' class='btn btn-danger'>X</a></span>";

    $("#item_note").val("");
    $("#more_note").html(more_noteVal);
};

window.delete_siblingNote = function (ele) {
    $(ele).css("color", "red");
};

window.show_hide_button = function (element, button_class_list_copy) {
    $content = $(element).next().html();
    $(button_class_list_copy).html($content);
};

window.writeContent = function (element) {
    addNote("#item_note", $(element).text());
};

// save item from cart order
$(".saveItem").click(function () {
    var item_object = getItemInfo_without();
    item_price = item_object.price;

    var value = "";
    $("#more_note button").each(function () {
        if ($(this).text().length > 0) value += $(this).text() + "---";
    });

    var local_price = 0;

    quanlity = parseInt($("#add_quanlity").val());

    //$('#item_note').val().replace(/\r\n|\r|\n/g," ");

    note = $("#item_note").val();

    var priceDetail;
    var titleDetail;
    var code;
    var newElement;

    var price_local;

    // get item name
    var current_elementLocal = currentElement.split(":");
    elementName = current_elementLocal[1];
    price_local = current_elementLocal[2];

    if ($("#checkedTime").prop("checked")) {
        $("#checkedTime").prop("checked", false);

        if (typeof $item_change_list[current_elementLocal[0]] !== "undefined") {
            item_price = $item_change_list[current_elementLocal[0]];
            price_local = item_price;
            current_elementLocal[2] = " " + item_price;
            current_elementLocal = current_elementLocal.join(":");
            currentElement = current_elementLocal;
            if (
                !(note.indexOf("DINNER Meal") > -1 || note.indexOf("LUNCH Meal") > -1)
            ) {
                if (note.length > 1) note += ", ";

                note += $eating_time == "lunch" ? "DINNER Meal" : "LUNCH Meal";
            }
        } else {
            // create not from menu
            // alert('sorry')
        }
    }
    var note_parts = note.split(", ");

    // extra stuff on note
    for (var j = 0; j < note_parts.length; j++) {
        if (note_parts[j].length > 3) {
            if (
                note_parts[j].indexOf(".00:") > -1 ||
                note_parts[j].indexOf(".50:") > -1
            ) {
                // split each part

                var partDetail = note_parts[j].split(":");
                if (partDetail[1].length > 2) {
                    priceDetail = parseFloat(partDetail[0].split("$")[1]);
                    // titleDetail = 'Add ' + partDetail[1].trim()+ ' for('+ item_object.name + ')';

                    // // add to cart
                    // code = 9 + Math.floor(Math.random() * 9999);
                    // newElement = "Xtra"+code+": "+titleDetail+": "+priceDetail+": #42f4f1___customNote";

                    // addItem(newElement, quanlity, current_position+1);
                    item_price = parseFloat(item_price) + priceDetail;
                    item_price = item_price.toFixed(2);
                }
            }
        }
    }

    note = note.replace(/:/g, "-");

    // Update cart_combo instead of cart_key/cart_value
    var currentPos = 0;
    var found = false;

    for (var combo of cart_combo) {
        for (var cartItem of combo.combo_items) {
            for (var guest of cartItem.guests) {
                if (currentPos === item_object.position) {
                    // Update quantity and note
                    guest.guest_quantity = quanlity;
                    guest.note = note;

                    // Update item price if changed
                    cartItem.price_item = parseFloat(item_price);

                    found = true;
                    break;
                }
                currentPos++;
            }
            if (found) break;
        }
        if (found) break;
    }

    cartLength = getCartLength();
    showCart();
});

$("#decrement").click(function () {
    value = $("#add_quanlity").val();
    value = parseInt(value);
    if (value < 1) value = 1;
    $("#add_quanlity").val(value - 1);
});

$("#increment").click(function () {
    value = $("#add_quanlity").val();
    value = parseInt(value);
    $("#add_quanlity").val(value + 1);
});

$("#add_quanlity").change(function () {
    //alert(this.val())
});

window.itemTool = function (type, element, value, postion) {
    switch (type) {
        case "plus":
            updateCart(element, value + 1, postion);
            break;
        case "minus":
            updateCart(element, value - 1, postion);
            break;
        case "delete":
            updateCart(element, 0, postion);
            break;
    }
    clear_note();
};

// New itemTool function for cart_combo structure
window.itemToolCombo = function (type, itemIndex) {
    var currentPos = 0;
    var found = false;

    for (var comboIndex = 0; comboIndex < cart_combo.length; comboIndex++) {
        var combo = cart_combo[comboIndex];
        for (
            var cartItemIndex = 0;
            cartItemIndex < combo.combo_items.length;
            cartItemIndex++
        ) {
            var cartItem = combo.combo_items[cartItemIndex];
            for (
                var guestIndex = 0;
                guestIndex < cartItem.guests.length;
                guestIndex++
            ) {
                var guest = cartItem.guests[guestIndex];

                if (currentPos === itemIndex) {
                    switch (type) {
                        case "plus":
                            guest.guest_quantity += 1;
                            break;
                        case "minus":
                            if (guest.guest_quantity > 1) {
                                guest.guest_quantity -= 1;
                            } else {
                                // Remove guest
                                cartItem.guests.splice(guestIndex, 1);

                                // If no guests left, remove item
                                if (cartItem.guests.length === 0) {
                                    combo.combo_items.splice(cartItemIndex, 1);

                                    // If no items left, remove combo
                                    if (combo.combo_items.length === 0) {
                                        cart_combo.splice(comboIndex, 1);
                                    }
                                }
                            }
                            break;
                        case "delete":
                            // Remove guest
                            cartItem.guests.splice(guestIndex, 1);

                            // If no guests left, remove item
                            if (cartItem.guests.length === 0) {
                                combo.combo_items.splice(cartItemIndex, 1);

                                // If no items left, remove combo
                                if (combo.combo_items.length === 0) {
                                    cart_combo.splice(comboIndex, 1);
                                }
                            }
                            break;
                    }
                    found = true;
                    break;
                }
                currentPos++;
            }
            if (found) break;
        }
        if (found) break;
    }

    cartLength = getCartLength();
    showCart();
    clear_note();
};

window.getItemInfo_without = function () {
    return getItemInfo_Step2(current_position);
};

window.getItemInfo = function (position) {
    return getItemInfo_Step2(position);
};

window.getItemInfo_Step2 = function (position) {
    // Find item at position in cart_combo
    var currentPos = 0;

    for (var combo of cart_combo) {
        for (var cartItem of combo.combo_items) {
            for (var guest of cartItem.guests) {
                if (currentPos === position) {
                    // Calculate total price including extra options
                    var itemPrice = cartItem.price_item;
                    var extraPrice = 0;
                    for (var option of guest.extra_options) {
                        extraPrice += option.price;
                    }
                    var totalItemPrice = itemPrice + extraPrice;

                    var info_object = {
                        position: position,
                        code: cartItem.id_item,
                        name: cartItem.name_item,
                        price: totalItemPrice.toFixed(2),
                        color: cartItem.color,
                        note: guest.note || "",
                        key:
                            cartItem.id_item +
                            ": " +
                            cartItem.name_item +
                            ": " +
                            totalItemPrice +
                            ": " +
                            cartItem.color,
                    };

                    return info_object;
                }
                currentPos++;
            }
        }
    }

    // Return empty object if not found
    return {
        position: position,
        code: "",
        name: "",
        price: "0",
        color: "#ffffff",
        note: "",
        key: "",
    };
};

var current_position;

window.showTool = function (element, note, itemName, position) {
    current_position = position;

    //$(element).next().show(500);
    $("#button_list_add span a:first").click();
    currentElement = element;

    // For backward compatibility, try to find quantity
    var current_quanlity = 1;
    var itemInfo = getItemInfo_Step2(position);
    if (itemInfo && itemInfo.position === position) {
        // Find the actual quantity from cart_combo
        var currentPos = 0;
        for (var combo of cart_combo) {
            for (var cartItem of combo.combo_items) {
                for (var guest of cartItem.guests) {
                    if (currentPos === position) {
                        current_quanlity = guest.guest_quantity;
                        break;
                    }
                    currentPos++;
                }
            }
        }
    }

    $("#add_quanlity").val(current_quanlity);

    //$('#add_quanlity').html(add_quanlity);

    $("#item_note").val(note);
    $(".modal-title2").html("<b>" + itemName + "</b>");

    $("#add_more_money").val("");

    $("#myModal2").modal();

    // dont hide buttons from note
    hideButtons(false);
};

// New showTool function for cart_combo structure
window.showToolCombo = function (itemIndex) {
    current_position = itemIndex;

    var currentPos = 0;
    var found = false;
    var itemData = null;

    // Find the item data at the specified index
    for (var combo of cart_combo) {
        for (var cartItem of combo.combo_items) {
            for (var guest of cartItem.guests) {
                if (currentPos === itemIndex) {
                    itemData = {
                        combo: combo,
                        item: cartItem,
                        guest: guest,
                        itemIndex: itemIndex,
                    };
                    found = true;
                    break;
                }
                currentPos++;
            }
            if (found) break;
        }
        if (found) break;
    }

    if (itemData) {
        // Set current element for compatibility
        currentElement =
            itemData.item.id_item +
            ": " +
            itemData.item.name_item +
            ": " +
            itemData.item.price_item +
            ": " +
            itemData.item.color;
        if (itemData.guest.note) {
            currentElement += note_delimiter + itemData.guest.note;
        }

        $("#button_list_add span a:first").click();
        $("#add_quanlity").val(itemData.guest.guest_quantity);
        $("#item_note").val(itemData.guest.note || "");
        $(".modal-title2").html("<b>" + itemData.item.name_item + "</b>");
        $("#add_more_money").val("");

        $("#myModal2").modal();

        // dont hide buttons from note
        hideButtons(false);
    }
};

window.showNoteInCart = function (element) {
    $(element).hide();
    $(element).next().show(500);
};

/*
window.saveTakeNote = function (element, item) {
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
};
*/

window.addInCart = function (item) {
    addItem(item, 1);
    showCart();
};

window.deleteInCart = function (item) {
    deleteItem(item);
    showCart();
};

$(".default").css("font-size", "1.2em").addClass("text-primary");

// for active scroll for cart list in cashier page
if (self !== top) {
    // console.log("in self page called from cashier page");
    $("#checkOutPage").css({ overflow: "auto", height: "850px" });
} else {
    // console.log("do nothing in waiter top");
}

// get table
$("#getTable").click(function () {
    if (cartLength < 1) {
        displayModal(
            "<span style='color:red'>Notice</span>",
            "<h3>Please add at least 1 item before submitting !!!</h3>"
        );
        return;
    }

    $listString =
        '<h4><u>Please review the order before continuing (<span style="color:blue">';

    var cart_num = getCartLength();
    cart_num = cart_num > 0 ? cart_num : "";

    if (cart_num == 1) $listString += cart_num + " item ";
    else $listString += cart_num + " items ";

    $listString += "</span>)</u></h4>";

    for (var combo of cart_combo) {
        for (var cartItem of combo.combo_items) {
            for (var guest of cartItem.guests) {
                $listString +=
                    '<b><span style="color:red;font-size:1.4em;">(' +
                    guest.guest_quantity +
                    ")</span>&nbsp;" +
                    cartItem.name_item +
                    "</b><br>";
            }
        }
    }

    $("#itemListShow").html($listString);

    if (self != top) {
        // from inside home page or cashier

        if (getLocalStore("table_index", true)) {
            table_num = getKey("table_index");

            keyID = "table:" + table_num;

            if (table_num.length > 3) {
                keyID = "time:" + table_num;
            }

            if (table_num == "other") {
                // for others case
            } else {
                // for table only and add on
                // search time  key
                $.ajax({
                    type: "POST",
                    url: site_url + "loading",
                    data: { type: "searchTimeKey", searchingKey: keyID },
                    success: function (key) {
                        if (key == 0) {
                            // create table
                            package_input = "dine--" + table_num;
                        } else {
                            addon_key = key;
                        }
                        finishOrder();
                    },
                    error: function (err) {
                        //alert('No Internet');
                        
                        // displayModal(
                        //     "Internet issue",
                        //     "There is no internet at this time... Offline status is turned on"
                        // );
                    },
                });

                return;
            }
        }
    }

    if (addon_key > 0) {
        // $("#target_table_number").val(addon_key);

        //package_input = 'dine--'+addon_key;

        finishOrder();
    } else {
        $(".select2way").hide();
        $("#submitButton").hide();
        // get exist table

        if (serverOn) {
            tableListOption();
            return;
        }

        $.ajax({
            type: "POST",
            url: site_url + "loading",
            data: { type: "loading_exist_table" },
            success: function (dataList) {
                tableListOption(dataList);
            },
            error: function (err) {
                // alert(err)
                //alert('No Internet');
                //displayModal("Internet issue", "There is no internet at this time... Offline status is turned on");
                tableListOption();
            },
        });
    }
});

var tableListOption = function(dataList) {
    if (typeof dataList === 'undefined') dataList = "";
    if (dataList.length < 1) dataList = tableExistList;

    var table_option = "";
    // unecheck 3 radio
    $("input[name=dineOrTogo]").prop("checked", false);

    $countTotal = 1;
    for (i = 0; i < $table_name_list.length; i++) {
        var tempString = "*" + $table_name_list[i] + "*";
        var checked = "";
        var next_line = "";
        var perform = "";

        if ($table_name_list[i].length < 2) perform = "0" + $table_name_list[i];
        else perform = $table_name_list[i];

        if (dataList.indexOf(tempString) < 0) {
            checked = ""; //( $countTotal == 1)?"checked":'';
            next_line = $countTotal % 7 == 0 ? "<br/>" : "";

            $countTotal++;

            table_option +=
                "<input " +
                checked +
                ' type="radio" name="table_number" id="number_' +
                $table_name_list[i] +
                '" value="' +
                $table_name_list[i] +
                '"/><label for="number_' +
                $table_name_list[i] +
                '">&nbsp;' +
                perform +
                "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>" +
                next_line;
        }
    }

    table_option +=
        '<br><input type="radio" name="table_number" id="new_table" value="100">&nbsp;Create a Table &nbsp;<input type="text" oninput="this.value= this.value.replace(/[^a-zA-Z0-9 ]/g, ``) " id="new_table_input" onkeyup="addNewTable(this)"/>';
    $("#target_table_number").html(table_option);

    $("#myModalType .modal-content .modal-title").html("Type Of Order");
    $("#myModalType").modal();
};

window.addNewTable = function (element) {
    $("#new_table").prop("checked", true);
    $("#new_table").val($(element).val());
};
// manage show off
$("#dineOrTogoControl input[name=dineOrTogo]").click(function () {
    // hide review

    focus_add_item = false;

    $("#itemListShow").html("");

    package_input = "";

    var $type = $("input[name=dineOrTogo]:checked").val();

    $("div .select2way").hide();

    switch ($type) {
        case "dine":
            $("div #for_dining").show();
            break;

        case "togo":
        case "door_dash":
        case "uber_eat":
        case "grub_hub":
        case "favor_15":
            $("div #for_togo").show();
            $("#togo_addName_text").focus();
            break;

        case "delivery":
            $("div #for_delivery").show();
            break;
    }
    $("#submitButton").show();
});

$("#submitButton").click(function () {
    var $dineOrTogo = $("input[name=dineOrTogo]:checked").val();
    var valid_selected = "";

    switch ($dineOrTogo) {
        case "dine":
            var table_number = $("input[name=table_number]:checked").val();

            if (typeof table_number == "undefined") {
                alert("Error", "Please choose a table before submitting !");
                return;
            } else $("#new_table_input").val("");

            package_input = "dine--" + table_number;
            valid_selected = table_number;
            break;

        case "togo":
            name = $("#togo_addName_text").val();

            if (name.length < 3) {
                //$('.select2way input[name=target_customer_name]').next().html('<b style="color:red">Invalid Name or Phone Number</b>');
                //return;
                name = "togo";
            } //else

            $(".select2way input[name=target_customer_name]").next().html("");

            valid_selected = name;

            package_input = "togo--" + name;

            $.post(
                site_url + "loading",
                { type: "togo_name_list", newName: name },
                function (datas, status) {
                    togoTags = datas;
                }
            );

            break;

        case "door_dash":
        case "uber_eat":
        case "grub_hub":
        case "favor_15":
            name = $("#togo_addName_text").val();
            $(".select2way input[name=target_customer_name]").next().html("");
            package_input = $dineOrTogo + "--" + name;
            valid_selected = "delivery_service";

            break;

        case "delivery":
            address = $(".select2way input[name=target_customer_address]").val();
            valid_selected = address;

            if (address.length < 10) {
                $(".select2way input[name=target_customer_address]")
                    .next()
                    .html('<b style="color:red">Invalid Address</b>');
                return;
            } else {
                $(".select2way input[name=target_customer_address]").next().html("");
            }
            package_input = "delivery--" + address;
            break;
    }
    $(".closeModalType").click();

    if (valid_selected.length < 1) {
        displayModal(
            "Notice",
            "<h4 style='color:blue;'>Please choose type to submit again. <br><br><br>Thank you !!! </h4>"
        );
        return;
    }

    finishOrder();
});

// finish order
window.finishOrder = function () {
    $hold_position_list = [];

    // 1. Đồng bộ thay đổi khách hàng cho món cũ nếu có
    if (guest_assignments_changed) {
        var assignments = [];
        var order_time = (addon_key && String(addon_key).length > 3) ? String(addon_key) : getLocalStore("table_index");

        if (order_time && order_time.length > 3) {
            Object.keys(existing_order_items).forEach(function (guestNum) {
                existing_order_items[guestNum].forEach(function (item) {
                    var current_old_guest = item.old_guest_number;
                    if (typeof current_old_guest === 'undefined') current_old_guest = item.guest_number;

                    if (parseInt(guestNum) !== parseInt(current_old_guest)) {
                        assignments.push({
                            code: item.code,
                            note: item.note || "",
                            new_guest: guestNum,
                            old_guest: current_old_guest,
                            quantity: 1
                        });
                    }
                });
            });

            if (assignments.length > 0) {
                $.ajax({
                    url: site_url + "loading",
                    type: "post",
                    async: false,
                    data: {
                        type: "update_guest_assignments",
                        xml_file: (typeof $xml_file !== 'undefined') ? $xml_file : "",
                        order_time: order_time,
                        assignments: assignments
                    },
                    success: function (res) {
                        console.log("Guest assignments updated:", res);
                        guest_assignments_changed = false;
                    },
                    error: function(xhr, status, error) {
                        console.error("Move items error:", error);
                        alert("Error: Connection failed while moving items.");
                    }
                });
            }
        }
    }

    // Convert cart_combo to legacy format for compatibility
    var legacyCart = convertCartComboToLegacy();
    var cart_key = legacyCart.cart_key;
    var cart_value = legacyCart.cart_value;

    if (holdList.length > 0) {
        for (i = 0; i < holdList.length; i++) {
            for (j = 0; j < cart_key.length; j++) {
                if (
                    cart_key[j] == holdList[i] ||
                    '"' + cart_key[j] + '"' == holdList[i]
                ) {
                    $hold_position_list.push(j);
                }
            }
        }
    }
    // print_to_kitchen
    var $print_to_kitchen = $("input[name=print_to_kitchen]:checked").val();

    //$("#getTable").hide();
    //$("#loadingSpin").show();

    package_input = $.trim(package_input);
    if (package_input.length < 7) {
        if (addon_key.length < 3) {
            displayModal(
                "Notice",
                "<h4 style='color:blue;'>Server is busy. <br><br>Please do again.<br><br>Thank you !!! </h4>"
            );
            return;
        }
    }

    var user_nickname = "";
    if (self == top) {
        user_nickname = $("#user_nickname").val();
    } else if (getLocalStore("homepageUserNick")) {
        user_nickname = getLocalStore("homepageUserNick");
    } else user_nickname = $("#user_nickname").val();

    // FOR SERVER
    if (serverOn) {
        // No Internet case
        // displayModal(
        //     "Notice",
        //     "<h3>Internet disconnects... Offline state is on !</h3>"
        // );

        var tempList = {
            cart_key: cart_key,
            cart_value: cart_value,
            cart_combo: cart_combo, // Add cart_combo for future use
            addon: addon_key,
            note_delimiter: note_delimiter,
            package_input: package_input,
            print_to_kit: $print_to_kitchen,
            user_nickname: user_nickname,
            hold_position_list: $hold_position_list,
        };

        offline_saveOrder(tempList);

        $("#select2way .select2way input[type=text]").val("");
        $(".add_more_feature").fadeOut();

        clearData();
        return;
    }
    // END FOR SERVER

    // add when on/ off internet
    if (self != top && parent.page_title() == "cashier") {
        // offline in cashier
        // return;
    }

    console.log({
        cart_key,
        cart_value,
        cart_combo,
        addon: addon_key,
    });

    $.ajax({
        url: site_url + "loading",
        type: "post",
        data: {
            type: "save_cart",
            cart_key: cart_key,
            cart_value: cart_value,
            addon: addon_key,
            note_delimiter: note_delimiter,
            package_input: package_input,
            print_to_kit: $print_to_kitchen,
            user_nickname: user_nickname,
            hold_position_list: $hold_position_list,
        },
        success: function (data) {
            var d = (data === null || data === undefined) ? "" : String(data);
            if (d == "redo") {
                displayModal(
                    "<span>Notice</span>",
                    "<h3>Server is busy. Please resubmit. <br><br>Thank you</h3>"
                );
            } else if (d == "0") {
                displayModal(
                    "<span>Notice</span>",
                    "<h4>Duplicate data was prevented. If you still want to submit this.<br><br>Please click on <a onclick='fix_duplicate()'>here</a> and submit again<br><br>Thank you</h4>"
                );
            } else if (d.indexOf("invalid") > -1) {
                displayModal(
                    "<span>Notice</span>",
                    "<h4>This table was reserved. Please set up to another table</h4>"
                );
            } else if (d.indexOf("no_create") > -1) {
                displayModal(
                    "<span>Notice</span>",
                    "<h4>Server is busy. Could you submit order again after 1 minute?</h4>"
                );
            } else {
                // create rqcode
                if (addon_key < 1) {
                    if ($barcode_config) {
                        $.post(
                            site_url + "barcode/postcode",
                            { barcode: d },
                            function (datas, status) {
                                console.log("create bar_code successful");
                            }
                        );
                    }
                }

                $("#select2way .select2way input[type=text]").val("");

                clearData();

                $(".add_more_feature").fadeOut();

                //contact with cashier page if this is child page
                if (self == top) {
                    // is parent
                    $("#addonList").html("");
                    //displayModal("<h3 style='color:blue;font-weight:bld;'>Data saved</h3>", "<h3>You can make new order now !!!</h3>");
                } else {
                    $("#addonList").hide();

                    switch (parent.page_title()) {
                        case "homepage":
                            // for home page
                            parent.switchPage();
                            break;
                        case "cashier":
                            // for cashier page
                            parent.showCashierPage(d);
                            // Cập nhật snapshot offline ngay sau khi submit online thành công
                            if (typeof parent.cashier_updateOfflineCache === 'function') {
                                parent.cashier_updateOfflineCache();
                            }
                            break;
                        default:
                            break;
                    }

                    //session
                    setKey("table_index", null);
                }

                // print ticket alert(data)
            }

            $("#loadingSpin").hide();
            $("#getTable").show();

            // hide virtual key board
            $(".virtual_keyboard").show().next().hide();
        },
        error: function (err) {
            // displayModal(
            //     "Notice",
            //     "<h3>Internet disconnects... Offline state is on !</h3>"
            // );

            // Enhanced offline save
            var tempList = {
                cart_key: cart_key,
                cart_value: cart_value,
                cart_combo: cart_combo, // Add cart_combo for future use
                addon: addon_key,
                note_delimiter: note_delimiter,
                package_input: package_input,
                print_to_kit: $print_to_kitchen,
                user_nickname: user_nickname,
                hold_position_list: $hold_position_list,
            };

            offline_saveOrder(tempList);

            clearData();
        },
    });
};

window.getLocalStore = function (name, bool = false) {
    if (getKey(name) && getKey(name) != "null") {
        // alert(getKey(name)=="null")
        if (!bool) return getKey(name);

        if (bool) return true;
    }

    return false;
};

window.fix_duplicate = function () {
    var minuElement = "Minus: icon : 0: #42f4f1___customNote";
    addItem(minuElement, 1);
    $("#closeButton").click();
};

$(".showTablePage").hide();

$("#mytable").click(function () {
    $.ajax({
        url: site_url + "mytable",
        type: "post",
        data: {},
        success: function (data) {
            $(".mainPage").hide();
            $(".showTablePage").show();
            $("#myTablePage").html(data);
            //printForKitchen(123)
        },
        error: function (err) {
            displayModal(
                "Notice",
                "Internet disconnects... Please do again after few seconds !"
            );
        },
    });
});

$(".orderPage").click(function () {
    $(".showTablePage").hide();
    $(".mainPage").show();
});

$("#countTurn").click(function () {
    $.ajax({
        type: "POST",
        url: site_url + "loading",
        data: { type: "loading_turn_list" },
        success: function (data) {
            if (data.length > 4) {
                displayModal("Waiter Turn", data);
            }
        },
        error: function (err) {
            // alert(err)
        },
    });
});

window.displayModal = function ($title, $content) {
    changeModalTitle($title);
    changeModalBody($content);
    $("#myModal").modal();
};

window.changeModalTitle = function ($title) {
    $(".modal-title").html($title);
};

window.changeModalBody = function ($content) {
    $(".modal-body1").html($content);
};

//setting time for eating from lunch to dinner
setInterval(function () {
    if ($eating_time != "dinner") {
        var date_time = new Date();
        var h = date_time.getHours();
        var m = date_time.getMinutes();

        // auto refesh
        if (h == 15 && m > 31) {
            // refesh page
            //window.location.assign( site_url + "waiter");
            location.reload();
        } else if (h == 15 && m > 0 && m < 30) {
            $("#alert_refesh").show();
            //auto refresh
            if (cartLength < 1) {
                //window.location.assign( site_url + "waiter");
                location.reload();
            }
        }
    }
    checkAccount();
}, 6000);

window.checkAccount = function () {
    // reload page
    $.ajax({
        type: "POST",
        url: site_url + "loading",
        data: { type: "checkAccount" },
        success: function (data) {
            if (data == "no") {
                location.reload();
            } else {
                if (data != "yes") {
                    location.reload();
                }
            }
        },
        error: function (err) {
            // alert(err)
        },
    });
};

// change color of quanlity
window.setQuantity = function (element, quantity) {
    $(".number_text").removeClass("number_text_bg");
    $(element).addClass("number_text_bg");
    quantity_number = quantity;
};

var qualitySet = 0;
window.addQuality = function (element) {
    qualitySet = parseInt($(element).text());
    $(element).parent().prev().find(">:first-child").click();
};

if (self != top) {
    $("#allTop div.cashier_link").html(
        '<span style="font-weight: bolder;"><a href="' +
        site_url +
        'server"><img src="' +
        assets +
        'images/new_image.png" style="height:30px;"/>New Look</a> </span>'
    );
}

on_off_submit();

window.open = function (verb, url, data, target) {
    var form = document.createElement("form");
    form.action = url;
    form.method = verb;
    form.target = target || "_self";
    form.name = "mywindow";
    if (data) {
        for (var key in data) {
            var input = document.createElement("textarea");
            input.name = key;
            input.value =
                typeof data[key] === "object" ? JSON.stringify(data[key]) : data[key];
            form.appendChild(input);
        }
    }
    form.style.display = "none";
    document.body.appendChild(form);
    form.submit();
};

window.printOrder = function (key, cashier_name) {
    open(
        "POST",
        site_url + "loading/printorder",
        {
            printKey: key,
            cashier_name: cashier_name,
            keyList: "",
            discount_percent: 0,
            discount_type: "",
        },
        "_blank"
    );
};

window.printOrder = function (key, cashier_name) {
    open(
        "POST",
        site_url + "loading/printorder",
        {
            printKey: key,
            cashier_name: cashier_name,
            keyList: "",
            discount_percent: 0,
            discount_type: "",
        },
        "_blank"
    );
};

// print kitchen ticket
window.printForKitchen = function (key) {
    open(
        "POST",
        site_url + "loading/printkitchen_ticket",
        { printKey: key },
        "_blank"
    );
};

window.printOrderJSON = function (key, cashier_name) {
    open(
        "POST",
        site_url + "loading/printorder_json",
        {
            printKey: key,
            cashier_name: cashier_name,
            keyList: "",
            discount_percent: 0,
            discount_type: "",
            add_table: "",
            split_num: 1,
        },
        "_blank"
    );
};

window.printKitchenJSON = function (key) {
    open(
        "POST",
        site_url + "loading/printkitchen_json",
        { printKey: key },
        "_blank"
    );
};

// note list
$("#note_list span a").first().trigger("click");

window.writeNoteContent = function (element) {
    var note_value = $(element).text();
    if (note_value.includes(": ")) {
        note_value = " Add " + note_value;
    }

    // remove if note exist
    if (note_extra_list.includes(note_value)) {
        for (i = 0; i < note_extra_list.length; i++) {
            if (note_extra_list[i] == note_value) {
                note_extra_list.splice(i, 1);
                break;
            }
        }
    } else {
        note_extra_list.push(note_value);
    }

    showNoteList();
};

$("#submit_extra_note").click(function () {
    if (note_extra_list.length < 1) {
        alert("Please add a note before submitting");
        return;
    }

    // If no items selected, apply to last item
    if (itemBoxSelected.length < 1 && cart_combo.length > 0) {
        var lastCombo = cart_combo[cart_combo.length - 1];
        if (lastCombo.combo_items.length > 0) {
            itemBoxSelected.push(getCartLength() - 1);
        }
    }

    // Apply notes to selected items
    for (k = itemBoxSelected.length - 1; k >= 0; k--) {
        var position = itemBoxSelected[k];
        var currentPos = 0;
        var found = false;

        // Find the item at the specified position
        for (var combo of cart_combo) {
            for (var cartItem of combo.combo_items) {
                for (var guest of cartItem.guests) {
                    if (currentPos === position) {
                        // Apply extra notes to this guest
                        var note_parts = note_extra_list;
                        var extra_price = 0;

                        // Process price additions
                        for (j = 0; j < note_parts.length; j++) {
                            if (note_parts[j].length > 3) {
                                if (
                                    note_parts[j].indexOf(".00:") > -1 ||
                                    note_parts[j].indexOf(".50:") > -1
                                ) {
                                    var partDetail = note_parts[j].split(":");
                                    if (partDetail[1].length > 2) {
                                        var priceDetail = parseFloat(partDetail[0].split("$")[1]);
                                        extra_price += priceDetail;

                                        // Add as extra option
                                        guest.extra_options.push({
                                            option_name: partDetail[1].trim(),
                                            price: priceDetail,
                                        });
                                    }
                                }
                            }
                        }

                        // Combine notes
                        var extra_note = "";
                        for (i = 0; i < note_extra_list.length - 1; i++) {
                            extra_note += note_extra_list[i] + ",";
                        }
                        extra_note += note_extra_list[note_extra_list.length - 1];
                        extra_note = extra_note.replace(/:/g, "-");

                        // Add to existing note
                        var old_note = guest.note || "";
                        if (old_note.length > 0) old_note += ",";
                        guest.note = old_note + extra_note;

                        found = true;
                        break;
                    }
                    currentPos++;
                }
                if (found) break;
            }
            if (found) break;
        }
    }

    clear_note();
    showCart();
});

$("#clear_note").click(function () {
    clear_note();
});

$("#del_last_note").click(function () {
    note_extra_list.pop();
    showNoteList();
});

window.showNoteList = function () {
    var contain = "";
    for (i = 0; i < note_extra_list.length; i++) {
        contain +=
            '<div style="font-size:1.3em;padding: 1px; font-style:bolder">' +
            note_extra_list[i] +
            "</div>";
    }

    $("#note_detail_title").html(contain);
};

$("#plusItem").click(function () {
    // displayModal("Customer an item", $("#add_item_form").html());
    $("#myModalCustom").modal();
});

$("#minusItem").click(function () {
    if (cart_combo.length > 0) {
        // Find the last item in cart_combo
        var lastCombo = cart_combo[cart_combo.length - 1];
        if (lastCombo.combo_items.length > 0) {
            var lastItem = lastCombo.combo_items[lastCombo.combo_items.length - 1];
            if (lastItem.guests.length > 0) {
                var lastGuest = lastItem.guests[lastItem.guests.length - 1];

                // Create item string for compatibility
                var itemString =
                    lastItem.id_item +
                    ": " +
                    lastItem.name_item +
                    ": " +
                    lastItem.price_item +
                    ": " +
                    lastItem.color;
                if (lastGuest.note) {
                    itemString += note_delimiter + lastGuest.note;
                }

                itemTool("delete", itemString, 0, getCartLength() - 1);
            }
        }
    }
    showCart();
});

window.clear_note = function () {
    note_extra_list = [];
    $("#note_detail_title").html("");
};

var extra_more_note = "";

window.note_price = function (ele) {
    extra_more_note = $(ele).val();
};

window.focusInputFromParent = function () {
    $("#search_input").focus();
};

window.call_from_parent_orderLoading = function (from = "") {
    table_num = getLocalStore("table_index");
    var ignore_data = false;

    if (from == "cashier") {
        ignore_data = true;
    }

    clearData(ignore_data);

    // check table or time
    key = "table:" + table_num;
    if (table_num.length > 3) {
        key = "time:" + table_num;
    }

    if (table_num != "other") {
        $.ajax({
            type: "POST",
            url: site_url + "loading",
            data: { type: "getDataFromSearchingKey", searchingKey: key },
            success: function (data) {
                data = JSON.parse(data);
                // console.log(data)

                if (data.length > 0) {
                    existing_order_items = {};
                    var maxGuestInOrder = 0;

                    for (i = 0; i < data.length; i++) {
                        var guestNum = (data[i][4] && data[i][4] > 0) ? parseInt(data[i][4]) : 0;
                        if (guestNum > maxGuestInOrder) maxGuestInOrder = guestNum;

                        var note = "";
                        if (data[i][3] && data[i][3].length > 2) {
                            note = "<br/><div style='font-size:0.65em;padding-top:2px;'>" + data[i][3].replace(/, /g, "<br/>").replace(/,/g, "<br/>") + "</div>";
                        }

                        var itemObj = {
                            name: data[i][0],
                            price: data[i][1],
                            quantity: data[i][2],
                            note: data[i][3],
                            guest_number: guestNum,
                            code: data[i][5] || null
                        };

                        if (!existing_order_items[guestNum]) {
                            existing_order_items[guestNum] = [];
                        }
                        itemObj.old_guest_number = guestNum; // Lưu lại guest ban đầu từ server
                        existing_order_items[guestNum].push(itemObj);
                    }

                    // Auto-add guests if needed
                    while (guest_count < maxGuestInOrder) {
                        addGuest();
                    }

                    // Always default to Shared Item (guest 0) when opening a table,
                    // even if we just auto-added guests.
                    selectGuest(0);

                    $("#checkOutPage").css({ height: "850px" });
                    // Hiển thị giỏ hàng sẽ tự động bao gồm các món ăn cũ đã được phân loại
                    showCart();
                }
            },
            error: function (err) {
                //alert('No Internet');
                // displayModal(
                //     "Internet issue",
                //     "There is no internet at this time... Offline status is turned on"
                // );
            },
        });
    }
};

note_name_extra = ""; // just for No or More
window.note_name_extra_func = function (str) {
    note_name_extra = str;
};

window.note_name = function (ele) {
    var item_name = $(ele).text();
    extraNoteFunc(item_name, note_name_extra + " ");
    note_name_extra = "";
};

// $(".extra_note_combo div:eq(1) button").click(function(){
// 	var item_name = $(this).text();
// 	extraNoteFunc( item_name, "Extra " )
// })

window.note_submit = function (ele) {
    // var note_name = $.trim( $(".extra_note_name").val() );
    var note_id = $(ele).prev();
    var note_name = $.trim($(note_id).val());
    if (note_name.length < 2) {
        alert("Please input Note before submitting !");
        return;
    }
    $(note_id).val("");

    extraNoteFunc(note_name);
};

$("#extra_note_button").click(function () {
    multi_select = false;
    displayModal(
        "<b>Select Multi Notes  <input type='checkbox' onclick='multiSelect()' style='width:20px;height:20px; ' /> </b>",
        $(".extra_note_combo").html()
    );
});

window.extraNoteFunc = function (note_name, extraVal = "") {
    var note = "";

    if (extra_more_note) note = "Add $" + extra_more_note + ": ";
    else {
        note = extraVal;
    }

    if (extraVal.indexOf("Only") == -1) note += note_name;
    else note = note_name + " " + note;

    extra_more_note = "";
    note_name_extra = "";

    note_extra_list.push(note);

    showNoteList();

    if (!multi_select) $("#closeButton").click();
};

/**
 * Button click
 */

window.hideButtons = function (check = false) {
    if (check) {
        if ($("#hideButtons").is(":checked")) {
            $("#buttons_id").hide();
        } else {
            $("#buttons_id").show();
        }
    } else {
        $("#buttons_id").show();
        $("#hideButtons").prop("checked", false);
    }
};

var itemBoxSelected = [];

window.itemBox = function (order) {
    itemBoxSelected.push(order);
};

// Legacy onlineRun function - now uses enhanced sync
var onlineRun = function() {
    console.log("Legacy onlineRun called");
    if (ORDER_OFFLINE_LIST.length > 0 && isOnline && !syncInProgress) {
        syncOfflineOrders();
    }
};

$(".hint_class").click(function () {
    var content = $(this).find("div").html();
    displayModal("Short cut", content);
});

var isCtrl = false;
var isShift = false;

document.onkeyup = function (e) {
    isCtrl = false;
    isShift = false;
};

var save_list = 0;
var num_keyList = [];
var hold_key = false;

document.onkeydown = function (e) {
    // if( e.keyCode!= 16 )
    // 	console.log(e.keyCode)
    // var isCtrl = false;

    if (e.keyCode == 17) isCtrl = true;

    if (e.keyCode == 16) isShift = true;

    if (e.keyCode == 27) {
        $("#closeButton, .closeModalType").click();
    }

    if (self != top) {
        // go back to parent page
        if (e.keyCode == 66 && isCtrl == true) {
            console.log(e.keyCode);
            switch (parent?.page_title()) {
                case "homepage":
                case "cashier":
                    window.parent.switchPage();
                    break;
                default:
                    break;
            }
            return;
        }
    }

    if (isShift || hold_key) {
        //code from a-z
        if (e.keyCode >= 65 && e.keyCode <= 90) {
            var isStop = false;
            $("#category a div div").each(function () {
                if (!isStop) {
                    var name = $(this).html().split(".");
                    name = name[1].trim();
                    // alert(e.key == name)
                    if (e.key == name[0]) {
                        isStop = true;
                        $(this).parent().parent().click();
                        $("#search_input").blur();

                        save_list = 0;
                        $("#myModal a div div").each(function () {
                            save_list++;
                        });

                        //reset numlist
                        num_keyList = [];
                        return;
                    }
                }
            });
        } else {
            // console.log("save list **" + save_list)

            // code from 1 - 9
            if (save_list > 0) {
                if (num_keyList.length > 2) num_keyList = [];

                switch (e.keyCode) {
                    case 48:
                    case 45:
                        // num 0
                        num_keyList.push(0);

                        break;

                    case 49:
                    case "35":
                        // num 1
                        num_keyList.push(1);
                        break;

                    case 50:
                    case 40:
                        // num 2
                        num_keyList.push(2);
                        break;

                    case 51:
                    case 34:
                        // num 3
                        num_keyList.push(3);
                        break;

                    case 52:
                    case 37:
                        // num 4
                        num_keyList.push(4);
                        break;

                    case 53:
                    case 12:
                        // num 5
                        num_keyList.push(5);
                        break;

                    case 54:
                    case 39:
                        // num 6
                        num_keyList.push(6);
                        break;

                    case 55:
                    case 36:
                        // num 7
                        num_keyList.push(7);
                        break;

                    case 56:
                    case 38:
                        // num 8
                        num_keyList.push(8);
                        break;

                    case 57:
                    case 33:
                        // num 9
                        num_keyList.push(9);
                        break;

                    default:
                        break;
                }

                if (save_list > 9) {
                    if (num_keyList.length >= 2) {
                        if (num_keyList[0] == 0) num_keyList.shift();

                        var num = num_keyList.join("");

                        $("#myModal a div div").each(function () {
                            var subName = $(this).html();

                            if (subName.indexOf(num + ".") > 0) {
                                $(this).parent().parent().click();
                                num_keyList = [];
                                hold_key = false; // for second number
                            }
                        });
                    } else if (num_keyList.length == 1) {
                        hold_key = true;
                    }
                } else {
                    if (num_keyList.length == 1) {
                        var num = num_keyList.join("");

                        $("#myModal a div div").each(function () {
                            var subName = $(this).html();

                            if (subName.indexOf(num + ".") > 0) {
                                $(this).parent().parent().click();
                                num_keyList = [];
                            }
                        });
                    }
                }
            }
        }

        // console.log(save_list)
    }

    if (isCtrl == true) {
        switch (e.keyCode) {
            case 73:
                // ctrl + I : focus on input food tab
                $("#search_form, #search_input").focus();
                break;

            case 83:
                // ctrl + S : submit order
                $("#getTable").click();
                break;

            case 68:
                //run code for CTRL+D -- ie, save!
                $("#minusItem").click();
                break;

            case 107:
                //Plus item
                itemTool(
                    "plus",
                    minus_plus_shortcut[0],
                    minus_plus_shortcut[1],
                    minus_plus_shortcut[2]
                );
                break;

            case 109:
                //Minus item
                itemTool(
                    "minus",
                    minus_plus_shortcut[0],
                    minus_plus_shortcut[1],
                    minus_plus_shortcut[2]
                );
                break;
        }
        return false;
    }

    if (e.which == 116) {
        // var check = confirm("Do you want to refesh?")
        // if(!check)
        // 	e.preventDefault();
    }
};

// on off local test
var serverOn = false;
var tableExistList = "";
var tableOptionExistList = "";

// Enhanced offline functionality
var isOnline = navigator.onLine;
var syncInProgress = false;

// Network status detection
window.addEventListener("offline", function(e) {
    console.log("Network went offline");
    isOnline = false;
    updateOfflineIndicator();
    // displayModal(
    //     "Notice",
    //     "<h3>Internet disconnected... Offline mode activated!</h3>"
    // );
});

window.addEventListener("online", function(e) {
    console.log("Network came back online");
    isOnline = true;
    updateOfflineIndicator();
    displayModal(
        "Notice",
        "<h3>Internet reconnected... Syncing offline orders!</h3>"
    );
    syncOfflineOrders();
});

// for local test
if (serverOn) {
    setInterval(onlineRun, 2000);
}

// Enhanced offline order management
var ORDER_OFFLINE_LIST = JSON.parse(
    localStorage.getItem("ORDER_OFFLINE_LIST") || "[]"
);

// Save offline orders to localStorage
var saveOfflineOrders = function() {
    localStorage.setItem(
        "ORDER_OFFLINE_LIST",
        JSON.stringify(ORDER_OFFLINE_LIST)
    );
    console.log("Offline orders saved:", ORDER_OFFLINE_LIST.length);
};

// Load offline orders from localStorage
var loadOfflineOrders = function() {
    ORDER_OFFLINE_LIST = JSON.parse(
        localStorage.getItem("ORDER_OFFLINE_LIST") || "[]"
    );
    console.log("Offline orders loaded:", ORDER_OFFLINE_LIST.length);
    return ORDER_OFFLINE_LIST;
};

// Enhanced offline save function
var offline_saveOrder = function(tempList) {
    // Add timestamp for tracking
    tempList.timestamp = new Date().toISOString();
    tempList.orderId =
        "offline_" + Date.now() + "_" + Math.random().toString(36).substr(2, 9);

    // Refresh memory from localStorage to prevent overwriting with stale data
    loadOfflineOrders();

    ORDER_OFFLINE_LIST.push(JSON.stringify(tempList));
    saveOfflineOrders();
    console.log('[Waiter Offline] Saved order to localStorage:', tempList.orderId);

    // Trigger parent Cashier UI refresh for instant visibility
    if (typeof parent.cashier_refreshOfflineUI === "function") {
        console.log('[Waiter Offline] Notifying parent Cashier to refresh UI...');
        parent.cashier_refreshOfflineUI();
    } else {
        console.log('[Waiter Offline] Parent refresh function not found.');
    }

    // TRUNG: Quay lại màn hình list Cashier sau khi tạo đơn offline
    if (self != top && typeof parent.showCashierPage === "function") {
        console.log('[Waiter Offline] Returning to Cashier list page...');
        parent.showCashierPage();
        return; 
    }

    console.log("Order saved offline:", tempList.orderId);
    updateOfflineIndicator();
    displayModal(
        "Offline Mode",
        "<h4>Order saved locally. Will sync when internet returns.</h4>"
    );
};

// Enhanced sync function
var syncOfflineOrders = function() {
    if (syncInProgress || ORDER_OFFLINE_LIST.length === 0) {
        return;
    }

    syncInProgress = true;
    console.log("Starting sync of", ORDER_OFFLINE_LIST.length, "offline orders");

    var ordersToSync = [].concat(ORDER_OFFLINE_LIST);
    var successCount = 0;
    var failCount = 0;

    var processNext = function(index) {
        if (index >= ordersToSync.length) {
            saveOfflineOrders();
            syncInProgress = false;

            if (successCount > 0) {
                var msg = "Successfully synced " + successCount + " orders";
                if (failCount > 0) msg += " (" + failCount + " failed)";
                displayModal("Sync Complete", "<h4>" + msg + "</h4>");
            }
            console.log("Sync completed. Success:", successCount, "Failed:", failCount);
            return;
        }

        try {
            var itemOffLineList = JSON.parse(ordersToSync[index]);
            var orderAge = new Date() - new Date(itemOffLineList.timestamp);
            var maxAge = 24 * 60 * 60 * 1000;

            if (orderAge > maxAge) {
                ORDER_OFFLINE_LIST.splice(ORDER_OFFLINE_LIST.indexOf(ordersToSync[index]), 1);
                saveOfflineOrders();
                processNext(index + 1);
                return;
            }

            syncSingleOrder(itemOffLineList).then(function(result) {
                if (result.success) {
                    successCount++;
                    // Robust removal: Find the exact order by orderId
                    var targetId = itemOffLineList.orderId;
                    for (var i = 0; i < ORDER_OFFLINE_LIST.length; i++) {
                        try {
                            if (JSON.parse(ORDER_OFFLINE_LIST[i]).orderId === targetId) {
                                ORDER_OFFLINE_LIST.splice(i, 1);
                                saveOfflineOrders();
                                if (self != top && typeof parent.displayOfflineOrdersOnly === "function") {
                                    parent.displayOfflineOrdersOnly();
                                }
                                break;
                            }
                        } catch(e) {}
                    }
                } else {
                    failCount++;
                }
                setTimeout(function() { processNext(index + 1); }, 500);
            });
        } catch (error) {
            failCount++;
            processNext(index + 1);
        }
    };

    processNext(0);
};

var syncSingleOrder = function(orderData) {
    return new Promise(function(resolve) {
        var cart_key = orderData.cart_key;
        var cart_value = orderData.cart_value;

        if (orderData.cart_combo && orderData.cart_combo.length > 0) {
            var legacyFormat = convertCartComboToLegacyFromData(
                orderData.cart_combo
            );
            cart_key = legacyFormat.cart_key;
            cart_value = legacyFormat.cart_value;
        }

        $.ajax({
            url: site_url + "loading",
            type: "post",
            data: {
                type: "save_cart",
                cart_key: cart_key,
                cart_value: cart_value,
                cart_combo: JSON.stringify(orderData.cart_combo || []), // Send cart_combo for future use
                addon: orderData.addon,
                note_delimiter: orderData.note_delimiter,
                package_input: orderData.package_input,
                print_to_kit: orderData.print_to_kit,
                user_nickname: orderData.user_nickname,
                hold_position_list: orderData.hold_position_list,
            },
            success: function (data) {
                var d = (data === null || data === undefined) ? "" : String(data);
                if (d == "redo" || d.indexOf("no_create") > -1) {
                    resolve({ success: false, error: "Server busy" });
                } else if (d == "0" || d.indexOf("invalid") > -1) {
                    // "0" = Duplicate prevented; "invalid" = Table reserved/occupied
                    // In these cases, the order is likely already on the server or the table is active.
                    // We should treat this as a "success" for the purpose of removing it from the offline cache.
                    console.log("Order already on server or table active, removing from cache:", orderData.orderId);
                    resolve({ success: true, alreadyExists: true });
                } else {
                    console.log("Order synced successfully:", orderData.orderId);
                    resolve({ success: true, orderId: data });
                }
            },
            error: function (err) {
                console.error("Sync failed for order:", orderData.orderId, err);
                resolve({ success: false, error: "Network error" });
            },
        });
    });
};

// Manual sync function (can be called by user)
window.manualSync = function() {
    if (!isOnline) {
        displayModal("Notice", "<h4>No internet connection. Cannot sync.</h4>");
        return;
    }

    if (ORDER_OFFLINE_LIST.length === 0) {
        displayModal("Notice", "<h4>No offline orders to sync.</h4>");
        return;
    }

    displayModal("Syncing", "<h4>Syncing offline orders...</h4>");
    syncOfflineOrders();
};

// Check offline orders status
window.checkOfflineOrders = function() {
    var count = ORDER_OFFLINE_LIST.length;
    if (count > 0) {
        displayModal(
            "Offline Orders",
            `<h4>You have ${count} offline order(s) waiting to sync.</h4><button onclick="manualSync()" class="btn btn-primary">Sync Now</button>`
        );
    } else {
        displayModal("Offline Orders", "<h4>No offline orders.</h4>");
    }
};

// Create offline status indicator
var createOfflineIndicator = function() {
    // Remove existing indicator if any
    $("#offline-indicator").remove();

    var status = isOnline ? "Online" : "Offline";
    var color = isOnline ? "#28a745" : "#dc3545";
    var count = ORDER_OFFLINE_LIST.length;
    var html = '<div id="offline-indicator" style="position: fixed; top: 10px; right: 10px; z-index: 9999; background: ' + color + '; color: white; padding: 8px 12px; border-radius: 5px; font-size: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">';
    html += '<span id="offline-status">' + status + '</span>';
    if (count > 0) {
        html += '<span id="offline-count" style="margin-left: 8px; background: rgba(255,255,255,0.2); padding: 2px 6px; border-radius: 3px;">' + count + '</span>';
        html += '<button onclick="manualSync()" style="margin-left: 8px; background: rgba(255,255,255,0.2); border: none; color: white; padding: 2px 6px; border-radius: 3px; cursor: pointer;">Sync</button>';
    }
    html += '</div>';
    var indicator = $(html);

    $("body").append(indicator);
};

// Update offline indicator
var updateOfflineIndicator = function() {
    var indicator = $("#offline-indicator");
    if (indicator.length) {
        indicator.css("background", isOnline ? "#28a745" : "#dc3545");
        $("#offline-status").text(isOnline ? "Online" : "Offline");

        var countElement = $("#offline-count");
        var syncButton = indicator.find("button");

        if (ORDER_OFFLINE_LIST.length > 0) {
            if (countElement.length) {
                countElement.text(ORDER_OFFLINE_LIST.length);
            } else {
                indicator.append(
                    `<span id="offline-count" style="margin-left: 8px; background: rgba(255,255,255,0.2); padding: 2px 6px; border-radius: 3px;">${ORDER_OFFLINE_LIST.length}</span>`
                );
            }

            if (!syncButton.length) {
                indicator.append(
                    `<button onclick="manualSync()" style="margin-left: 8px; background: rgba(255,255,255,0.2); border: none; color: white; padding: 2px 6px; border-radius: 3px; cursor: pointer;">Sync</button>`
                );
            }
        } else {
            countElement.remove();
            syncButton.remove();
        }
    }
};

// Get HTML for items belonging to a specific guest
function getGuestItemsHTML(guestNumber) {
    var itemsHTML = "";
    var hasItems = false;

    // Add new items from cart_combo
    cart_combo.forEach(function (combo, comboIndex) {
        combo.combo_items.forEach(function (cartItem, itemIndex) {
            cartItem.guests.forEach(function (guest, guestIndex) {
                if (guest.guest_number === guestNumber) {
                    hasItems = true;
                    var itemId = comboIndex + "_" + itemIndex + "_" + guestIndex;
                    var isSelected = selectedItemsToMove.indexOf(itemId) > -1;
                    var itemBg = isSelected ? "#cfe2ff" : "#ffffff";
                    var itemBorder = isSelected ? "#0d6efd" : "#dee2e6";
                    var labelColor = isSelected ? "#0d6efd" : "#198754";

                    itemsHTML += "<div id='item_" + itemId + "' " +
                        "onclick='handleItemSelectionClick(\"" + itemId + "\", event)' " +
                        "style='padding:12px; margin-bottom:8px; border:2px solid " + itemBorder + "; border-radius:8px; cursor:pointer; background-color:" + itemBg + "; transition:all 0.2s; position:relative;'>";
                    itemsHTML += "<div style='display:flex; justify-content:space-between; align-items:flex-start;'>";
                    itemsHTML += "<div style='font-weight:bold; font-size:1.05em;'>" + cartItem.name_item + " (x" + guest.guest_quantity + ")</div>";
                    itemsHTML += "<div style='font-size:0.75em; padding:2px 6px; border-radius:4px; background-color:" + labelColor + "; color:white; font-weight:bold;'>NEW</div>";
                    itemsHTML += "</div>";
                    itemsHTML += "<div style='font-size:0.9em; font-weight:bold; margin-top:2px;'>$" + (parseFloat(cartItem.price_item) * guest.guest_quantity).toFixed(2) + "</div>";
                    if (guest.note && guest.note.length > 0) {
                        itemsHTML += "<div style='font-size:0.8em; color:#666; font-style:italic; margin-top:2px;'>Note: " + guest.note + "</div>";
                    }
                    if (isSelected) {
                        itemsHTML += "<div style='font-size:0.85em; color:#0d6efd; font-weight:bold; margin-top:4px;'>✓ Selected</div>";
                    }
                    itemsHTML += "</div>";
                }
            });
        });
    });


    // Add existing items from existing_order_items
    if (existing_order_items[guestNumber] && existing_order_items[guestNumber].length > 0) {
        hasItems = true;
        existing_order_items[guestNumber].forEach(function (item, i) {
            var itemId = "old_" + guestNumber + "_" + i;
            var isSelected = selectedItemsToMove.indexOf(itemId) > -1;
            var itemBg = isSelected ? "#fff3cd" : "#ced4da"; // Món cũ có nền xám sậm hơn (#ced4da)
            var itemBorder = isSelected ? "#ffc107" : "#adb5bd";
            var labelColor = isSelected ? "#856404" : "#495057";

            itemsHTML += "<div id='item_" + itemId + "' " +
                "onclick='handleItemSelectionClick(\"" + itemId + "\", event)' " +
                "style='padding:12px; margin-bottom:8px; border:2px solid " + itemBorder + "; border-radius:8px; cursor:pointer; background-color:" + itemBg + "; transition:all 0.2s; position:relative;'>";
            itemsHTML += "<div style='display:flex; justify-content:space-between; align-items:flex-start;'>";
            itemsHTML += "<div style='font-weight:bold; font-size:1.05em; color:" + (isSelected ? "#000" : "#444") + ";'>" + item.name + " (x" + item.quantity + ")</div>";
            itemsHTML += "<div style='font-size:0.75em; padding:2px 6px; border-radius:4px; background-color:" + labelColor + "; color:white; font-weight:bold;'>ORDERED</div>";
            itemsHTML += "</div>";
            itemsHTML += "<div style='font-size:0.9em; font-weight:bold; margin-top:2px;'>$" + (parseFloat(item.price) * parseInt(item.quantity)).toFixed(2) + "</div>";
            if (item.note && item.note.length > 2) {
                itemsHTML += "<div style='font-size:0.8em; color:#666; font-style:italic; margin-top:2px;'>Note: " + item.note.replace(/<br\/>/g, ", ") + "</div>";
            }
            if (isSelected) {
                itemsHTML += "<div style='font-size:0.85em; color:#856404; font-weight:bold; margin-top:4px;'>✓ Selected</div>";
            }
            itemsHTML += "</div>";
        });
    }

    if (!hasItems) {
        itemsHTML = "<div style='text-align:center; color:#999; font-style:italic; padding:20px;'>No items for this guest</div>";
    }

    return itemsHTML;
}


// Show Move Item Dialog function
window.showMoveItemDialog = function (isRefresh = false) {
    // Reset selection only if explicitly opening for the first time
    if (!isRefresh) {
        selectedItemsToMove = [];
    }

    // Get all guest numbers (0 for Shared Item + all created guests)
    var allGuestNumbers = [0]; // Always include Shared Item (guest 0)
    for (var i = 1; i <= guest_count; i++) {
        allGuestNumbers.push(i);
    }

    // Create guest boxes HTML
    var guestBoxesHTML = "";
    allGuestNumbers.forEach(function(guestNumber) {
        var guestTitle = getGuestTitle(guestNumber);
        var guestColor = getGuestBackgroundColor(guestNumber);
        var itemsHTML = getGuestItemsHTML(guestNumber);

        guestBoxesHTML += `
            <div class="guest-box" data-guest-number="${guestNumber}" style="
                flex: 1;
                min-width: 200px;
                max-width: 300px;
                border: 2px solid ${guestColor};
                border-radius: 8px;
                background: linear-gradient(to bottom, ${guestColor}20, white);
                margin: 5px;
                cursor: pointer;
                transition: all 0.2s;
            " onclick="handleGuestBoxClick(${guestNumber})">
                <div style="
                    background-color: ${guestColor};
                    color: white;
                    padding: 10px;
                    text-align: center;
                    font-weight: bold;
                    border-radius: 6px 6px 0 0;
                    margin: -2px -2px 10px -2px;
                ">
                    ${guestTitle}
                </div>
                <div class="guest-items-container" style="
                    padding: 10px;
                    height: 90%;
                    overflow-y: auto;
                ">
                    ${itemsHTML}
                </div>
            </div>
        `;
    });

    // Update the dialog content and show it
    $("#guestBoxesContainer").html(guestBoxesHTML);
    $("#moveItemDialog").show();

    // Initialize selection info
    updateSelectionInfo();
};

// Function to merge identical items within the same guest
function mergeIdenticalItemsInGuests() {
    cart_combo.forEach(function(combo, comboIndex) {
        combo.combo_items.forEach(function(cartItem, itemIndex) {
            // Group guests by guest_number
            var guestGroups = {};

            // Group existing guests by guest_number
            cartItem.guests.forEach(function(guest) {
                var guestNum = guest.guest_number || 0;
                if (!guestGroups[guestNum]) {
                    guestGroups[guestNum] = [];
                }
                guestGroups[guestNum].push(guest);
            });

            // Process each guest group
            Object.keys(guestGroups).forEach(function(guestNum) {
                var guests = guestGroups[guestNum];

                // Group guests by their key properties (name, price, note, extra_options)
                var itemGroups = {};

                guests.forEach(function(guest) {
                    // Create a key based on item properties
                    var extra_options_str = "";
                    if (guest.extra_options && guest.extra_options.length > 0) {
                        var sortedOptions = [].concat(guest.extra_options).sort(function(a, b) {
                            return a.option_name.localeCompare(b.option_name);
                        });
                        extra_options_str = JSON.stringify(sortedOptions);
                    }

                    var itemKey = JSON.stringify({
                        name: cartItem.name_item,
                        price: parseFloat(cartItem.price_item),
                        note: guest.note || "",
                        extra_options: extra_options_str
                    });

                    if (!itemGroups[itemKey]) {
                        itemGroups[itemKey] = [];
                    }
                    itemGroups[itemKey].push(guest);
                });

                // Merge groups with identical properties
                var mergedGuests = [];
                Object.keys(itemGroups).forEach(function(itemKey) {
                    var group = itemGroups[itemKey];
                    if (group.length > 1) {
                        // Merge guests with identical properties
                        var mergedGuest = {};
                        for (var prop in group[0]) {
                            if (group[0].hasOwnProperty(prop)) {
                                mergedGuest[prop] = group[0][prop];
                            }
                        }
                        var totalQty = 0;
                        for (var k = 0; k < group.length; k++) {
                            totalQty += (group[k].guest_quantity || 1);
                        }
                        mergedGuest.guest_quantity = totalQty;
                        mergedGuests.push(mergedGuest);
                    } else {
                        // Keep single guest as is
                        mergedGuests.push(group[0]);
                    }
                });

                // Update the guests array for this item (ES5 way)
                var remainingGuests = [];
                for (var j = 0; j < cartItem.guests.length; j++) {
                    if ((cartItem.guests[j].guest_number || 0) != guestNum) {
                        remainingGuests.push(cartItem.guests[j]);
                    }
                }
                cartItem.guests = remainingGuests.concat(mergedGuests);
            });
        });
    });
}

// Close Move Item Dialog function
window.closeMoveItemDialog = function () {
    // Merge identical items within the same guest before closing
    mergeIdenticalItemsInGuests();

    $("#moveItemDialog").hide();

    // Refresh the main cart display
    showCart();
};

// Select item to move function
window.selectItemToMove = function (
    itemKey,
    comboIndex,
    itemIndex,
    guestIndex,
    itemIndexInQuantity
) {
    // Toggle selection
    var index = selectedItemsToMove.indexOf(itemKey);
    if (index > -1) {
        // Remove from selection
        selectedItemsToMove.splice(index, 1);
    } else {
        // Add to selection
        selectedItemsToMove.push(itemKey);
    }

    // Update visual appearance
    updateItemSelection(itemKey);

    // Show selection count
    updateSelectionInfo();
};

// Update visual appearance of selected item
function updateItemSelection(itemKey) {
    var itemElement = document.getElementById("item_" + itemKey);
    var isSelected = selectedItemsToMove.includes(itemKey);

    if (itemElement) {
        var isOld = itemKey.indexOf("old_") === 0;
        if (isSelected) {
            itemElement.style.border = "2px solid " + (isOld ? "#ffc107" : "#0d6efd");
            itemElement.style.backgroundColor = isOld ? "#fff3cd" : "#cfe2ff";
        } else {
            itemElement.style.border = "2px solid " + (isOld ? "#adb5bd" : "#dee2e6");
            itemElement.style.backgroundColor = isOld ? "#ced4da" : "#ffffff";
        }

        // Update selection indicator
        var indicator = itemElement.querySelector(".selection-indicator");
        if (!indicator) {
            indicator = document.createElement("div");
            indicator.className = "selection-indicator";
            indicator.style.cssText =
                "font-size: 0.8em; color: #007bff; font-weight: bold; margin-top: 2px;";
            itemElement.appendChild(indicator);
        }

        indicator.textContent = isSelected ? "✓ Selected" : "";
        indicator.style.display = isSelected ? "block" : "none";
    }
}

// Update selection information
function updateSelectionInfo() {
    var count = selectedItemsToMove.length;
    var infoElement = document.getElementById("selectionInfo");

    if (!infoElement) {
        // Create info element if it doesn't exist
        var container = document.querySelector("#guestBoxesContainer");
        if (container) {
            infoElement = document.createElement("div");
            infoElement.id = "selectionInfo";
            infoElement.style.cssText =
                "font-size: 0.9em; color: #666; margin-top: 10px; text-align: center; padding: 10px; background-color: #f8f9fa; border-radius: 4px;";
            container.parentNode.insertBefore(infoElement, container.nextSibling);
        } else {
            console.log(
                "guestBoxesContainer not found, skipping selection info creation"
            );
            return;
        }
    }

    if (infoElement) {
        if (count > 0) {
            infoElement.textContent = count + " item(s) selected. Click on another guest box to move them.";
            infoElement.style.color = "#007bff";
        } else {
            infoElement.textContent = "Select items to move between guests.";
            infoElement.style.color = "#666";
        }
    }
}

// Move selected items to target guest
function moveSelectedItems(targetGuestNumber) {
    if (selectedItemsToMove.length === 0) {
        alert("Please select items to move first.");
        return;
    }

    var itemsToDeleteFromExisting = [];
    var itemsToDeleteFromCart = [];

    // Process each selected item
    selectedItemsToMove.forEach(function(itemId) {
        if (itemId.startsWith("old_")) {
            // Move an already ordered item: "old_" + sourceGuest + "_" + itemIndex
            var parts = itemId.split("_");
            var sourceGuest = parseInt(parts[1]);
            var itemIndexSource = parseInt(parts[2]);

            if (existing_order_items[sourceGuest] && existing_order_items[sourceGuest][itemIndexSource]) {
                var itemToMove = existing_order_items[sourceGuest][itemIndexSource];
                
                if (sourceGuest !== targetGuestNumber) {
                    // Mark for deletion from source
                    itemsToDeleteFromExisting.push({ guest: sourceGuest, index: itemIndexSource });
                    
                    // Add to target
                    if (!existing_order_items[targetGuestNumber]) {
                        existing_order_items[targetGuestNumber] = [];
                    }
                    
                    // Đảm bảo old_guest_number lưu đúng guest gốc (trước khi clone)
                    if (typeof itemToMove.old_guest_number === 'undefined') {
                        itemToMove.old_guest_number = sourceGuest;
                    }
                    
                    // Clone item và cập nhật guest number mới
                    var newItem = {};
                    for (var k in itemToMove) {
                        if (itemToMove.hasOwnProperty(k)) newItem[k] = itemToMove[k];
                    }
                    newItem.guest_number = targetGuestNumber;
                    // Giữ nguyên old_guest_number (không thay đổi) để finishOrder biết guest gốc
                    existing_order_items[targetGuestNumber].push(newItem);
                    guest_assignments_changed = true; // Đánh dấu có thay đổi cần đồng bộ
                }
            }
        } else {
            // Move a new item from cart_combo: comboIndex + "_" + itemIndex + "_" + guestIndex
            var parts = itemId.split("_");
            var cIdx = parseInt(parts[0]);
            var iIdx = parseInt(parts[1]);
            var gIdxSource = parseInt(parts[2]);

            if (cart_combo[cIdx] && cart_combo[cIdx].combo_items[iIdx]) {
                var cartItem = cart_combo[cIdx].combo_items[iIdx];
                var guestSource = cartItem.guests[gIdxSource];

                if (guestSource && guestSource.guest_number !== targetGuestNumber) {
                    // Find or create target guest entry in cartItem.guests
                    var targetGuestEntry = cartItem.guests.find(function(g) { return g.guest_number === targetGuestNumber; });
                    
                    if (targetGuestEntry) {
                        // Merge quantity if same note and options (Simplified for now)
                        if ((targetGuestEntry.note || "") === (guestSource.note || "")) {
                            targetGuestEntry.guest_quantity += guestSource.guest_quantity;
                        } else {
                            cartItem.guests.push(Object.assign({}, guestSource, { guest_number: targetGuestNumber }));
                        }
                    } else {
                        // Create new entry for target guest
                        var newGuestEntry = Object.assign({}, guestSource);
                        newGuestEntry.guest_number = targetGuestNumber;
                        cartItem.guests.push(newGuestEntry);
                    }
                    
                    // Mark for deletion from source
                    itemsToDeleteFromCart.push({ cartItem: cartItem, guestIndex: gIdxSource });
                }
            }
        }
    });

    // Clean up deleted existing items (sort descending by index to avoid shifting issues)
    itemsToDeleteFromExisting.sort(function(a, b) { return b.index - a.index; });
    itemsToDeleteFromExisting.forEach(function(del) {
        existing_order_items[del.guest].splice(del.index, 1);
    });

    // Clean up deleted cart_combo items (sort descending by guestIndex per cartItem)
    itemsToDeleteFromCart.sort(function(a, b) { return b.guestIndex - a.guestIndex; });
    itemsToDeleteFromCart.forEach(function(del) {
        del.cartItem.guests.splice(del.guestIndex, 1);
    });

    // Clear selection
    selectedItemsToMove = [];

    // Refresh the dialog (full refresh)
    showMoveItemDialog(false);

    // Refresh the main cart display
    showCart();
}

// Handle item selection in the move dialog
window.handleItemSelectionClick = function(itemId, event) {
    // Prevent the click from bubbling up to the guest box (which triggers moveSelectedItems)
    if (event) {
        if (event.stopPropagation) event.stopPropagation();
        if (event.preventDefault) event.preventDefault();
    }

    var index = selectedItemsToMove.indexOf(itemId);
    if (index > -1) {
        selectedItemsToMove.splice(index, 1);
    } else {
        selectedItemsToMove.push(itemId);
    }
    
    // Refresh the dialog to update visuals for both old and new items
    showMoveItemDialog(true);
};

// Handle guest box click for moving selected items to that guest
window.handleGuestBoxClick = function (targetGuestNumber) {
    if (selectedItemsToMove.length === 0) {
        return; // Do nothing if no items selected
    }

    // Confirm move action
    moveSelectedItems(targetGuestNumber);
};

// Initialize offline indicator when page loads
$(document).ready(function() {
    createOfflineIndicator();

    // Update indicator every 5 seconds
    setInterval(function() {
        updateOfflineIndicator();
    }, 5000);
});
