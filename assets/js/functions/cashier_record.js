group_number = 0
current_group = 0
tax = 0.0825

function checkGroup(element) {
    $("#groupList div").removeClass("active_group")
    $(element).addClass("active_group")
    current_group = $(element).attr("ref")
}

function printEachGroup($list_item) {
    var content = "";
    var food_name = "";
    var food_cost = "";
    var food_val = 0;
    var table = ""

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

    add_style = "padding-top:10px;"
    table += "<tr><td colspan='2' style='" + add_style + "'>Sub Total</td><td style='" + add_style + "width:20%;text-align:right'>$" + subTotal
        .toFixed(2) + "</td></tr>";

    table += "<tr><td colspan='2'>Tax</td><td style='width:20%;text-align:right'>$" + (subTotal * tax)
        .toFixed(2) + "</td></tr>";

    var total = subTotal * (1 + tax);

    table += "<tr><td colspan='2'>Total</td><td style='width:20%;text-align:right'>$" + (total).toFixed(
        2) + "</td></tr>";

    table += "<tr><td colspan=3><hr></td></tr>";

    return {
        table: table,
        total: total
    }
}

function printGroup(groupNumberList) {

    if (!Array.isArray(groupNumberList)) {
        var temp = groupNumberList
        groupNumberList = []
        groupNumberList.push(temp)
    } else {
        if (groupNumberList.length == 0) {
            alert("Please check at leat 1 guess to print !!!")
            return
        }
    }

    var str = "<table>";
    var total = 0;
    for (var groupNumber of groupNumberList) {

        groupNumber += ""
        var printList = []

        var iCount = record_item_list.length

        for (var i = 0; i < iCount; i++) {
            var number = 0
            running = true

            if ((record_item_list[i].groupList.toString()).length < 1)
                continue

            position = (record_item_list[i].groupList.toString()).indexOf(groupNumber)

            while (position > -1) {
                number++
                if (record_item_list[i].groupList.length > position)
                    position = (record_item_list[i].groupList.toString()).indexOf(groupNumber, position + 1)
                else
                    position = -1
            }

            if (number > 0) {
                printList.push({ name: record_item_list[i].name, price: record_item_list[i].price, quantity: number })
            }
        }

        if (printList.length > 0) {
            str += "<tr><td colspan=3 ><u>Guess " + (parseInt(groupNumber) + 1) + "</u></td></tr>";
            str += printEachGroup(printList).table
            total += printEachGroup(printList).total
        }

    }

    if (str.length < 20) {
        alert("Guess table is empty")
        return
    } else {

        if (groupNumberList.length > 1) {
            str += "<tr><td colspan=3 ><u>Total of Guests</u>: <b>$" + (total).toFixed(2) + "</b></td></tr>";
        }
    }

    str += "</table>"


    $("#printBody").html(str);
    $("#printBill").print();
}

$("#create_group").on("click", function () {
    $(".part_group1").css({ "width": "57%", "border": "2px dotted grey", "border-radius": "30px", "margin": "3px" })
    $(".part_group2").css("width", "40%")

    // show record table
    $("#record_list").parent().show()

    $("#groupList").append(`
        <div ref="${group_number}" class='table_group hand' onclick='checkGroup(this)' >
            <table><tr >
                <td colspan=2 style='font-size:1.3em;font-weight:bolder'>
                <div style='padding-bottom:12px'><u>Guess ${group_number + 1}</u> &nbsp;&nbsp; 
                <a href='javascript:printGroup(${group_number++})' class='btn btn-success'>
                    <span class='glyphicon glyphicon-print'></span> Print </a> 
                </div></td></tr></table>
            <div class='price' onclick="guestMakePayment(this)"></div>
        </div>`);

    // create print group
    $(this).next().next().next().show()
    $(this).next().next().show().append("<input type='checkbox' value='" + (group_number - 1) + "' id='idee" + (group_number - 1) + "'/><label for='idee" + (group_number - 1) + "' style='font-size:1.5em;'>&nbsp " + (group_number) + "</label>&nbsp;&nbsp;&nbsp;&nbsp;");

    $("#save_group").show();

})

function guestMakePayment(element) {
    let refs = $(element)
        .parent()
        .find("a")
        .map(function () {
            return $(this).attr("ref");
        })
        .get();

    console.log(refs);
}

$("#print_group").click(function () {
    var groupList = []
    $(this).siblings().each(function (index, val) {
        if ($(this).is("input")) {
            if ($(this).is(":checked")) {
                groupList.push($(this).val())
            }
        }
    })

    // print group
    printGroup(groupList)
})

function delete_group_item(element, indexed, groupNumber) {

    var temp_groupList = (record_item_list[indexed].groupList + "").split(",")

    var subCount = temp_groupList.length
    var string_group = ""
    var deleted = false

    for (var j = 0; j < subCount; j++) {
        if (temp_groupList[j].trim() == groupNumber)
            if (!deleted) {
                deleted = true
                record_item_list[indexed].quantity += 1
            } else
                string_group += "," + temp_groupList[j].trim()
        else
            string_group += "," + temp_groupList[j].trim()
    }
    if (string_group.length > 1) {
        string_group = string_group.slice(1)
    }

    record_item_list[indexed].groupList = string_group

    // append price		
    var parent_tab = $(element).parent().parent()
    var parent_price = $(element).parent().parent()

    var price = ''
    if (totalOfGroup(groupNumber) > 0.1) {
        price = "$" + ((totalOfGroup(groupNumber) * (1 + tax)).toFixed(2))
    }

    parent_tab.parent().parent().next().html(price)
    parent_tab.remove()

    buildItemList()
}

function totalOfGroup(groupNumber) {
    var subtotal = 0
    var iCount = record_item_list.length

    for (var i = 0; i < iCount; i++) {
        var number = 0

        position = (record_item_list[i].groupList.toString()).indexOf(groupNumber)

        while (position > -1) {
            number++
            if (record_item_list[i].groupList.length > position)
                position = (record_item_list[i].groupList.toString()).indexOf(groupNumber, position + 1)
            else
                position = -1
        }

        subtotal += number * record_item_list[i].price

    }
    return subtotal
}

function add_to_group(indexed) {

    $("#loading_page2 #groupList div table").each(function (index, val) {

        if (index == current_group) {
            temp_content = "";
            var subTotal = 0

            record_item_list[indexed].quantity -= 1
            if (record_item_list[indexed].groupList.length < 1)
                record_item_list[indexed].groupList = current_group
            else {
                record_item_list[indexed].groupList += "," + current_group
            }

            temp_content += `<td style='font-size:1.5em;'>
                               <a href='#' ref='${indexed},${current_group}'  onclick='delete_group_item(this, ${indexed}, ${current_group} )' class='btn btn-info'> 
                                       ${record_item_list[indexed].name} 
                                       <span class='glyphicon glyphicon-trash'></span>
                                </a>
                            </td>`;

            $(this).append("<tr>" + temp_content + "</tr>")

            // append price			
            $(this).next().html("$" + ((totalOfGroup(current_group) * (1 + tax)).toFixed(2)))

        }

    })

    buildItemList()
}

function processItem(value, index) {

    if (value.quantity > 0) {

        for (var i = 0; i < value.quantity; i++)
            $("#record_list").append("<div style='padding: 5px 3px;'><a class='btn btn-primary group" + index + "' onclick='add_to_group(" + index + ")'>" + value.name + "</a></div>")
    }

}

function showButtonRest(element) {
    console.log($("#button_rest").is(":hidden"))
    if ($("#button_rest").is(":hidden")) {
        $(element).html('Hide more Function &nbsp;<span class="glyphicon glyphicon glyphicon-arrow-down" aria-hidden="true"></span>')
    } else {
        $(element).html('More Function &nbsp;<span class="glyphicon glyphicon glyphicon-arrow-down" aria-hidden="true"></span>')
    }
    $("#button_rest").toggle()
}


$("#save_group").on("click", function () {
    saveGroup();
});

function saveGroup() {
    var assignments = [];
    
    if (typeof record_item_list === 'undefined' || !record_item_list) {
        alert("Error: record_item_list is not defined.");
        return;
    }

    record_item_list.forEach(function(item, index) {
        if (item.groupList && item.groupList.toString().length > 0) {
            var groups = item.groupList.toString().split(",");
            groups.forEach(function(groupId) {
                assignments.push({
                    code: item.code,
                    note: item.note || "",
                    old_guest: item.guest || 0,
                    new_guest: parseInt(groupId) + 1, // Group index 0 corresponds to Guest 1
                    quantity: 1
                });
            });
        }
    });

    if (assignments.length === 0) {
        alert("No items assigned to groups.");
        return;
    }

    // Determine correct site URL
    var ajaxUrl = "";
    if (typeof site_url !== 'undefined' && site_url) {
        ajaxUrl = site_url;
    } else if (typeof siteUrl !== 'undefined' && siteUrl) {
        ajaxUrl = siteUrl;
    }

    // Ensure trailing slash for ajaxUrl if it's not empty
    if (ajaxUrl && ajaxUrl.length > 0 && ajaxUrl.substr(-1) !== '/') {
        ajaxUrl += '/';
    }

    $.ajax({
        url: ajaxUrl + "loading",
        type: "post",
        cache: false,
        data: {
            type: "update_guest_assignments",
            order_time: typeof time_order !== 'undefined' ? time_order : 0,
            assignments: assignments
        },
        success: function(res) {
            if (res.indexOf("success") > -1) {
                alert("Groups saved successfully!");
                location.reload(); // Reload to reflect changes
            } else {
                alert("Error saving groups: " + res);
            }
        },
        error: function(xhr, status, error) {
            alert("Connection error occurred while saving groups. (Status: " + status + ", Error: " + error + ")");
        }
    });
}

function buildItemList() {
    // console.log(record_item_list)
    $("#record_list").html("")
    record_item_list.forEach(processItem)
}

buildItemList()

var guest_list_array = [];

max_guest = 0;

if (guest_list.length > 0) {
    guest_list.forEach(function (guest) {
        let guest_array = guest.split(":")

        if (guest_array.length < 2 || guest_array[1] == "" || guest_array[2] == "")
            return

        guest_list_array.push({
            index: guest_array[0],
            guest: guest_array[1],
            quantity_item: guest_array[2]
        })


        if (guest_array[1] > max_guest) {
            max_guest = guest_array[1];
        }
    })
}

if (max_guest > 0) {
    for (let i = 0; i < max_guest; i++) {
        $("#create_group").trigger("click");
    }
}
console.log(record_item_list)
guest_list_array.forEach(function (guest) {
    if (guest.guest > 0) {
        $("#groupList .table_group:nth-child(" + guest.guest + ")").click()
        for (let j = 0; j < guest.quantity_item; j++) {
            $("#record_list a.group" + guest.index).eq(0).click()
        }
    }
})