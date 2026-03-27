var loaded = false;
var sound_remote = false;
var turn_on_alert = false;

$(".no_sound").hide();
$(".turnOffAlert").hide();

var array_time = "";
var arrayAlert = "";
var autoSound = false;

window_height = $(window).height();
table_height = window_height / 2 - 58;

const tableGap = 25; // Giả sử khoảng cách giữa các hàng là 15px

var togoDrink = localStorage.getItem("togoDrink");

if (togoDrink == null) togoDrink = false;

if (togoDrink === "true") {
	$("#togoDrink").prop("checked", true);
} else {
	$("#togoDrink").prop("checked", false);
}

$("#togoDrink").click(function () {
	togoDrink = $(this).prop("checked");
	localStorage.setItem("togoDrink", togoDrink);
});

var no_speech = localStorage.getItem("no_speech");

if (no_speech == null) no_speech = false;

if (no_speech === "true") {
	$("#no_speech").prop("checked", true);
} else {
	$("#no_speech").prop("checked", false);
}

$("#no_speech").click(function () {
	no_speech = $(this).prop("checked");
	localStorage.setItem("no_speech", no_speech);
});

window.loadlink = function () {
	// loading list
	$.ajax({
		type: "POST",
		url: site_url + "loading",
		data: {
			type: "loading_for_kitchen",
			array_time: array_time,
			togoDrink: togoDrink,
			no_speech: no_speech,
		},
		success: function (data) {
			//console.log(data)
			// return
			// empty (file is cleaned)... no_valid_record: don't search any record
			if (data == "empty_data") {
				if (loaded) window.location.assign(site_url + "kitchen");
				return;
			} else if (data == "no_valid_record") return;

			// stop sound from drink
			if (data.length < 900) {
				return;
			}

			loaded = true;

			$("#loading_page").append(data);
			adjustOrderSpanning();
			// update summary after new orders loaded
			summary_quantity();

			array_time = $("#loading_page .listTimeData").html();
			$("#loading_page .listTimeData").remove();

			if (autoSound) turn_on_alert = true;

			if (turn_on_alert) {
				start_alert();
			} else {
				//alert("open 3")
			}
		},
		error: function (err) {
			// alert(err)
		},
	});

	// hide delete id list
	$.ajax({
		type: "POST",
		url: site_url + "loading",
		data: { type: "loading_delele_id_list", kind_of: "kitchen" },
		success: function (data) {
			// empty (file is cleaned)... no_valid_record: don't search any record
			if (data != "nothing") {
				$(data).hide();
			}
		},
		error: function (err) {
			// alert(err)
		},
	});

	// check alert sound
	$.ajax({
		type: "POST",
		url: site_url + "/loading",
		data: { type: "search_kitchenAlarm" },
		success: function (data) {
			if (data == "open") {
				sound_remote = true;
				start_alert();
			} else if (sound_remote) {
				stop_alert();
			}
		},
		error: function (err) {
			// alert(err)
		},
	});
};

var totalOrder = 0;
var repeat_tooltip_max = 0;

window.checkAccount = function () {
	// reload page
	$.ajax({
		type: "POST",
		url: site_url + "/loading",
		data: { type: "checkAccount" },
		success: function (data) {
			// alert(data)
			if (data == "no") {
				location.reload();
			} else {
				if (data != "yes") {
					location.reload();
				} else {
					$.ajax({
						type: "POST",
						url: site_url + "/loading",
						data: { type: "getTotalOrder" },
						success: function (total) {
							let pass = false;

							if (totalOrder != total) {
								pass = true;
								totalOrder = total;
								repeat_tooltip_max = 0;
							} else if (repeat_tooltip_max < 3) {
								pass = true;
							}

							if (pass) {
								//console.log(total)
								loadlink();
								repeat_tooltip_max++;
							}
						},
						error: function (err) {
							// alert(err)
						},
					});
				}
			}
		},
		error: function (err) {
			// alert(err)
		},
	});
};

setInterval(function () {
	// this will run after every 5 seconds
	checkAccount();

	// hide when no child
	var children_count = $("div #loading_page > div").length;
	if (children_count > 0) {
		$("div #loading_page").addClass("frame_border");
	} else {
		$("div #loading_page").removeClass("frame_border");
	}
}, 1000);

setInterval(function () {
	// hide duplicate order
	var aDuplicate = [];
	$("div.orderTable").each(function () {
		if (aDuplicate.indexOf($(this).attr("id")) > -1) {
			$(this).remove();
		} else {
			aDuplicate.push($(this).attr("id"));
		}
	});
}, 2000);

$(
	'<audio id="chatAudio"><source src="' +
		assets +
		'extend/notify.ogg" type="audio/ogg"><source src="' +
		assets +
		'extend/notify.mp3" type="audio/mpeg"><source src="' +
		assets +
		'extend/notify.wav" type="audio/wav"></audio>'
).appendTo("body");

if (subdomain == "phohouse") {
	$(
		'<audio id="kitchen_alert" loop><source src="' +
			assets +
			'extend/gon_voice.mp3" type="audio/mpeg"></audio>'
	).appendTo("body");
	turn_of_time = 10000;
} else {
	$(
		'<audio id="kitchen_alert" loop><source src="' +
			assets +
			'extend/alert3.mp3" type="audio/mpeg"></audio>'
	).appendTo("body");
	turn_of_time = 10000;
}

$(".turnOnAlert, .turnOffAlert").click(function () {
	$(".turnOnAlert, .turnOffAlert").toggle();
	turn_on_alert = !turn_on_alert;
});

window.start_alert = function () {
	$("#kitchen_alert")[0].play();
	$(".turnOnAlert, .turnOffAlert").hide();
	$(".no_sound").show();

	// stop sound after 10 seconds
	setTimeout(function () {
		stop_alert();
	}, 10000);
};

window.stop_alert = function () {
	$(".no_sound").hide();

	if (sound_remote) {
		$.ajax({
			type: "POST",
			url: site_url + "/loading",
			data: { type: "stop_kitchenAlarm" },
			success: function (data) {},
			error: function (err) {
				// alert(err)
			},
		});
		sound_remote = false;
	}

	$("#kitchen_alert")[0].pause();
	$(".turnOnAlert").show();
	$(".turnOffAlert").hide();
	turn_on_alert = false;
};

/*
$("#trig").on("click",function(){
	
	  $('#chatAudio')[0].play();
		$(this).hide();
})
*/

alertServer = false;

window.done_item = function (element, time, itemName) {
	//get table rel attr
	let parentID = $(element).parent().parent().parent();

	if ($(element).css("fontSize") != "10px") {
		$(element).css({ color: "red", fontSize: "10px" });

		if (parentID.attr("rel") == "1") {
			parentID.parent().prev().find("button").click();
		} else {
			parentID.attr("rel", Number(parentID.attr("rel")) - 1);
		}
	} else {
		$(element).css({ color: "black", fontSize: "16px" });
		parentID.attr("rel", Number(parentID.attr("rel")) + 1);
	}

	if (alertServer) {
		// element.style.color = "red";
		temp = time + itemName + ",";

		if (arrayAlert.indexOf(temp) < 0) {
			arrayAlert += temp;

			// alert( parseFloat( $(element).css("fontSize")))

			$.ajax({
				type: "POST",
				url: site_url + "loading",
				data: { type: "alertWaiter", timeOrder: time, itemName: itemName },
				success: function (data) {},
				error: function (err) {
					//alert("Could not alert waiter");
				},
			});
		} else {
			// already click
			//alert("This item alerted !!!");
		}
	}
};

$temp_order = 0;
var a_order_temp = new Array(1000);

window.hideOrder = function (element, timeOrder) {
	$temp_max = 10;
	$temp_order++;
	$note_content = $("#table_" + timeOrder + " h4 font").html();
	$("#table_done_list").html(
		"<div class='temp_but temp_order_" +
			$temp_order +
			"'><button style='margin-bottom:10px;' class='btn btn-info' onclick='showBack(" +
			$temp_order +
			")'>" +
			$note_content +
			"</button>" +
			"<div style='display:none;' ><div id='table_" +
			timeOrder +
			"' class='col-sm-2' style='color:#000000' >" +
			$("#table_" + timeOrder).html() +
			"</div></div></div>" +
			$("#table_done_list").html()
	);

	// delete last one
	if ($(".temp_but").length > $temp_max) {
		$(".temp_but").last().remove();
		// delete last of list
		a_order_temp.pop();
	}

	if (a_order_temp.indexOf(timeOrder) < 0) {
		// add to first of list
		a_order_temp.unshift(timeOrder);
		$(element).parent().parent().fadeOut(300).remove();

		// update data
		$.ajax({
			type: "POST",
			url: site_url + "loading",
			data: { type: "hideOrderFromKitchen", timeOrder: timeOrder },
			success: function (data) {
				if (data == "success") {
					// add element to a_order_temp
					a_order_temp.push(timeOrder);

					$(element).parent().parent().fadeOut(300).remove();
				} else {
					// alert(data)
					// alert("This order does not exist! Plz check again");
				}

				$(element).parent().parent().fadeOut(300);
			},
			error: function (err) {
				//alert(err)
			},
		});
	} else {
		$(element).parent().parent().fadeOut(300).remove();
	}
	// update summary when an order is hidden
	summary_quantity();
	// console.log(a_order_temp)
	adjustOrderSpanning();
};

window.alertDoneItem = function (element, timeOrder) {};

window.showBack = function (order) {
	$id = ".temp_order_" + order;
	getTableBack = true;
	data = $($id + " div").html();
	$("#loading_page").html(data + $("#loading_page").html());
	$($id).remove();
	getTableBack = !getTableBack;
	$(".col-sm-2").removeClass("col-sm-2");
};

// hide side menu
$("#myiconmenu").hide();

// convert text to speech
window.speechText = function (code, name) {
	let words = name;
	let lang = "en";

	for (let obj in speech_list) {
		if (speech_list[obj].code == code) {
			words = speech_list[obj].speech;
			lang = speech_list[obj].lang;
			break;
		}
	}

	$.ajax({
		type: "POST",
		url: site_url + "kitchen",
		data: { type: "speech", words: words, lang: lang },
		success: function (sourceUrl) {
			var audio = $("#player");
			$("#mp3_src").attr("src", sourceUrl);
			/****************/
			audio[0].pause();
			audio[0].load(); //suspends and restores all audio element

			//audio[0].play(); changed based on Sprachprofi's comment below
			audio[0].oncanplaythrough = audio[0].play();
		},
		error: function (err) {
			alert(err);
		},
	});
};

$("#autoSound").click(function () {
	if (autoSound) {
		$(this).html("Auto Sound is <b style='color:blue'>OFF</b>");
	} else {
		$(this).html("Auto Sound is <b style='color:red'>ON</b>");
	}
	autoSound = !autoSound;
});

window.get_current_time = function () {
	var current_time = new Date();
	var $curH = current_time.getHours();
	var $curM = current_time.getMinutes();
	var $curS = current_time.getSeconds();
	return $curH * 3600 + $curM * 60 + $curS;
};

setInterval(function () {
	//set height for each order
	// $(".orderTable").css("height", table_height + "px");
	// $(".orderTitle").css("width", $(".orderTable").width() - 8 + "px");

	//set time for each order
	let current_time = get_current_time();

	$(".tableTime").each(function () {
		let val = $(this).html();
		val_part = val.split(":");

		if (Number(val_part[1]) < 59) {
			val_part[1] = Number(val_part[1]) + 1;
			if (val_part[1] < 10) {
				val_part[1] = "0" + val_part[1];
			}
		} else {
			val_part[0] = Number(val_part[0]) + 1;

			val_part[1] = 0;
		}

		if (val_part[0] < 10 && val_part[0].length < 2) {
			val_part[0] = "0" + val_part[0];
		}

		val = val_part[0] + ":" + val_part[1];

		$(this).html(val);
		// console.log(val)
	});

	$("table.table").each(function () {
		if ($(this).attr("rel") == "0") {
			$(this).attr("rel", $(this).find("tr").length);
		}
	});
}, 1000);

// function thông báo có bao nhiêu món ăn đang hiển thị và số lượng của từng món để người nấu dễ theo dõi
// thông tin này sẽ được hiển thị bên phải màn hình như là 1 tab tên là "Summary order" và tab khác là "Order Done"

$(function () {
	// if (!regular_data.regular_kitchen) {
	// }

	// only add once
	if ($("#kitchen_summary_panel").length == 0) {
		var panel =
			"<div id='kitchen_summary_panel' style='position:fixed;right:0;top:60px;z-index:9999;width:300px;max-height:80vh;overflow:auto;background:#fff;border-left:1px solid #ddd;box-shadow:-2px 0 6px rgba(0,0,0,0.08);'>" +
			"<div style='display:flex;border-bottom:1px solid #eee;'>" +
			"<button id='summary_tab' class='summary_tab active' style='flex:1;padding:8px;border:0;background:#f7f7f7;cursor:pointer;'>Summary order</button>" +
			"<button id='done_tab' class='summary_tab' style='flex:1;padding:8px;border:0;background:#fff;cursor:pointer;'>Order Done</button>" +
			"</div>" +
			"<div id='summary_content' style='padding:8px;display:block;'></div>" +
			"<div id='done_content' style='padding:8px;display:none;'></div>" +
			"</div>";

		$("body").append(panel);

		// simple tab switch
		$("#summary_tab").on("click", function () {
			$(".summary_tab").css("background", "#fff");
			$(this).css("background", "#f7f7f7");
			$("#summary_content").show();
			$("#done_content").hide();
		});
		$("#done_tab").on("click", function () {
			$(".summary_tab").css("background", "#fff");
			$(this).css("background", "#f7f7f7");
			$("#summary_content").hide();
			$("#done_content").show();
		});
	}
});

var skipList = ["Steam Rice", "Fried Rice", "Egg Drop Soup", "Hot Sour Soup"];

// summary_quantity: scan visible orders and count dish names and quantities
window.summary_quantity = function () {
	try {
		var counts = {};

		// iterate through visible order tables; each order row may have a class or contain item names
		// assuming each dish row is a <tr> with a cell that contains the dish name and optionally quantity in parentheses or a .qty element
		$("#loading_page")
			.find("div.orderTable:visible")
			.each(function () {
				// inside each orderTable, find table rows
				$(this)
					.find("table.table tr")
					.each(function () {
						// try to find item name and qty
						var name = "";
						var qty = 1;

						// common patterns: <td class='name'>Dish</td> and <td class='qty'>2</td>
						var $nameCell = $(this).find(".name");
						var $qtyCell = $(this).find(".qty");

						if ($nameCell.length) {
							name = $.trim($nameCell.text());
						} else {
							// fallback: first <td>
							name = $.trim($(this).find("td").first().text());

							// check text with font < 15
							// let fontCheck = /font-size:\s*(\d+)px/;
							let tdSize = $.trim($(this).find("td").css("font-size"));
							tdSize = parseFloat(tdSize);
							if (tdSize && parseFloat(tdSize) < 15) {
								// skip this row if font size is less than 15px (likely not a dish name)
								return;
							}
						}

						if ($qtyCell.length) {
							var q = parseInt($.trim($qtyCell.text()));
							if (!isNaN(q)) qty = q;
						} else {
							// try to parse qty from name like "(2) Dish " or "Dish (2)"
							var qty = name.match(/\((\d+)\)/);
							// delete (number) in name
							name = name.replace(/^\s*\(\d+\)\s*/, "").trim();

							if (qty && qty.length > 1) {
								qty = parseInt(qty[1]);
							} else {
								qty = 1;
							}
						}

						// check if name include any word in skipList, just replace that word by empty string in name
						skipList.forEach(function (word) {
							let pattern = new RegExp("\\b" + word + "\\b", "i");
							name = name.replace(pattern, "").trim();
						});

						// if end of name is string with '(' with some ',' and ')', replace them by empty string
						name = name.replace(/\s*\([\s,]+\)\s*$/, "").trim();

						// console.log("Item:", name, "Qty:", qty);

						if (name.length) {
							if (typeof counts[name] === "undefined") counts[name] = 0;
							counts[name] += qty;
						}
					});
			});

		// render summary_content
		var $summary = $("#summary_content");
		$summary.empty();

		var totalTypes = Object.keys(counts).length;
		var totalItems = 0;
		// console.log(counts);
		for (var k in counts) totalItems += counts[k];

		let fontSize = "font-size:1.2em;";

		$summary.append(
			'<div style= "font-weight:700;margin-bottom:8px;' +
				fontSize +
				'">Total Item Types: ' +
				totalTypes +
				" — Quantity: " +
				totalItems +
				"<div style='color:blue;font-size:0.8em;' align='center'>Click on Item Title to Mark It Be Done</div>" +
				"</div>"
		);

		if (totalTypes === 0) {
			$summary.append('<div class="small">No active orders.</div>');
		} else {
			var list = $(
				'<ul style="list-style:none;padding:0;margin:0;max-height:60vh;overflow:auto;"></ul>'
			);
			for (var k in counts) {
				list.append(
					'<li class="hand" style="padding:6px 4px;border-bottom:1px solid #f1f1f1;' +
						fontSize +
						`;font-weight:1000;" onclick="doneMyItem('${k}')">` +
						'<span style="color:red;">' +
						counts[k] +
						"</span>&nbsp;" +
						"<span>" +
						k +
						"</span></li>"
				);
			}
			$summary.append(list);
		}

		// populate Order Done tab from #table_done_list (keep previous behavior)
		var $done = $("#done_content");
		$done.empty();
		if ($("#table_done_list").length) {
			// copy buttons (already include order note)
			$done.append($("#table_done_list").html());
		}
	} catch (e) {
		console.error("summary_quantity error", e);
	}
};

// call summary updater periodically
setInterval(function () {
	summary_quantity();
}, 1500);

// hide old done order
$("#bin_area").hide();

window.doneMyItem = function (name) {
	let name_find = name;
	// console.log("Done item:", name_find);

	$("#loading_page")
		.find("div.orderTable:visible")
		.each(function () {
			// inside each orderTable, find table rows
			$(this)
				.find("table.table tr")
				.click()
				.each(function () {
					// try to find item name and qty
					var name = "";
					var qty = 1;
					element = this;

					// common patterns: <td class='name'>Dish</td> and <td class='qty'>2</td>
					var $nameCell = $(this).find(".name");
					if ($nameCell.length) {
						name = $.trim($nameCell.text());
					} else {
						// fallback: first <td>
						element = $(this).find("td").first();
						name = $.trim($(this).find("td").first().text());
					}

					// remove number before name (2) chicken
					name = name.replace(/^\s*\(\d+\)\s*/, "").trim();

					// check if name include any word in skipList, just replace that word by empty string in name
					skipList.forEach(function (word) {
						let pattern = new RegExp("\\b" + word + "\\b", "i");
						name = name.replace(pattern, "").trim();
					});

					// if end of name is string with '(' with some ',' and ')', replace them by empty string
					name = name.replace(/\s*\([\s,]+\)\s*$/, "").trim();

					//compare name_find with name, if match, click on the row to mark as done
					// also check if qty_find > 1, then click multiple times
					// console.log(name, "name_find:", name_find);

					if (name_find.trim() == name) {
						// console.log($(element).html());
						// if (element.length > 10)
						$(element).click();
					}

					// if (name_find == name) {
					// 	console.log(name);
					// 	$(this).click();
					// }
				});
		});
};

// GỌI HÀM NÀY SAU KHI ĐƠN HÀNG ĐƯỢC TẢI VÀ ĐỊNH KỲ

window.adjustOrderSpanning = function () {
	const windowHeight = $(window).height();
	const baseHeight = windowHeight / 2 - 58; // 1 hàng
	const twoRowHeight = baseHeight * 2 + 15; // 2 hàng + gap
	const threeRowHeight = baseHeight * 3 + 30; // 3 hàng + gap

	$("#loading_page .orderTable").each(function () {
		if (regular_data.regular_kitchen) $(this).removeClass("col-sm-2");

		const $box = $(this);
		const contentHeight =
			$box.find("table").outerHeight(true) + $box.find("h4").outerHeight(true);

		// reset classes
		$box.removeClass("tall extraTall");

		if (contentHeight > twoRowHeight) {
			$box.addClass("extraTall");
		} else if (contentHeight > baseHeight) {
			$box.addClass("tall");
		}
		// nếu contentHeight <= baseHeight thì không cần làm gì (1 hàng)
	});
};

// tại class .time_stamp viết code để đếm thời gian tăng dần, nếu quá 5, 10, 15 phút thì đổi nền sang màu đỏ để cảnh báo
setInterval(function () {
	$(".time_stamp").each(function () {
		let timeText = parseInt($(this).attr("val")); // số phút
		$(this).attr("val", ++timeText);

		let hours = Math.floor(timeText / 60);
		let minutes = timeText % 60;

		if (hours < 10) hours = "0" + hours;
		if (minutes < 10) minutes = "0" + minutes;

		$(this).html(hours + ":" + minutes);

		const $row = $(this).closest("tr"); // đổi màu cả hàng

		// reset màu mặc định
		$row.css({ "background-color": "", color: "" });

		// áp dụng màu theo thời gian
		if (timeText >= 15) {
			$row.css({ "background-color": "red", color: "white" }); // ưu tiên cao
		} else if (timeText >= 10) {
			$row.css({ "background-color": "orange", color: "black" }); // sắp muộn
		} else if (timeText >= 5) {
			$row.css({ "background-color": "yellow", color: "black" }); // cần chú ý
		}
	});
}, 60000); // chạy mỗi 60 giây
