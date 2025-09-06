var loaded = false;
var sound_remote = false;
var turn_on_alert = false;

$(".no_sound").hide();
$('.turnOffAlert').hide();

var array_time = '';
var arrayAlert = '';
var autoSound = false;

var togoDrink = localStorage.getItem("togoDrink");

if(togoDrink== null)
	togoDrink = false;

if(togoDrink==="true"){
	$("#togoDrink").prop("checked", true)
}else{
	$("#togoDrink").prop("checked", false)
}	

$("#togoDrink").click(function(){
	togoDrink = $(this).prop("checked");
	localStorage.setItem("togoDrink", togoDrink)
})

var no_speech = localStorage.getItem("no_speech");

if(no_speech== null)
	no_speech = false;

if(no_speech==="true"){
	$("#no_speech").prop("checked", true)
}else{
	$("#no_speech").prop("checked", false)
}	

$("#no_speech").click(function(){
	no_speech = $(this).prop("checked");
	localStorage.setItem("no_speech", no_speech)
})


window.loadlink = function(){
	
	// loading list
	$.ajax({
		type: "POST",
		url: site_url+'loading',
		data: {'type':'loading_for_kitchen', 'array_time':array_time, 'togoDrink': togoDrink, 'no_speech': no_speech },
		success: function (data) {
				//console.log(data) 
				// return
				// empty (file is cleaned)... no_valid_record: don't search any record
				if(data=='empty_data'){
					if( loaded ) window.location.assign( site_url + "kitchen");
					return;
				}else if( data=='no_valid_record')
					return;
				
				// stop sound from drink
				if(data.length < 900 ){
					return;
				}

				loaded = true;

				$("#loading_page").append(data);
				
				array_time = $("#loading_page .listTimeData").html(); 
				$("#loading_page .listTimeData").remove();
				
				if(autoSound)
					turn_on_alert = true;
				
				if( turn_on_alert ){
					start_alert();
				}else{
					//alert("open 3")
				}	

		},
		error: function (err) {
			// alert(err)
		}
	});
	
	// hide delete id list
	$.ajax({
		type: "POST",
		url: site_url+'loading',
		data: {'type':'loading_delele_id_list', 'kind_of':'kitchen'},
		success: function (data) {
				// empty (file is cleaned)... no_valid_record: don't search any record
				if( data != "nothing"){
					$(data).hide();
				}
				
		},
		error: function (err) {
			// alert(err)
		}
	});
	
	
	// check alert sound
	$.ajax({
		type: "POST",
		url: site_url+'/loading',
		data: {'type':'search_kitchenAlarm'},
		success: function (data) {
			
				if(data=="open"){
					sound_remote = true;
					start_alert();		
				}else 	
					if(sound_remote){	
						stop_alert();
					}	
					
		},
		error: function (err) {
			// alert(err)
		
		}
	});
	
	
	
}

var totalOrder = 0;
  var repeat_tooltip_max = 0;

window.checkAccount = function(){
	// reload page
	$.ajax({
		type: "POST",
		url: site_url+'/loading',
		data: {'type':'checkAccount'},
		success: function (data) {		
			// alert(data)	
			if(data == 'no'){
				location.reload();
			}else{
				if(data != 'yes'){
					location.reload();
				} else{
					$.ajax({
						type: "POST",
						url:  site_url+'/loading',
						data: {'type':'getTotalOrder'},
						success: function (total) {
							let pass = false;

							if(totalOrder != total){
								pass = true;
								totalOrder = total;
								repeat_tooltip_max = 0;
							}else 
								if( repeat_tooltip_max < 3 ){
									pass = true;
								}

							if(pass){
								//console.log(total)
								loadlink()
								repeat_tooltip_max++;
							}
			
						},
						error: function (err) {
							// alert(err)
						}
					});
					
					

				}
			}	
		},
		error: function (err) {
			// alert(err)
		
		}
	});
}


setInterval(function(){
	// this will run after every 5 seconds
	checkAccount();
	
	// hide when no child
	var children_count = $("div #loading_page > div").length
	if( children_count > 0 ){
		$("div #loading_page").addClass("frame_border")
	}else{
		$("div #loading_page").removeClass("frame_border")
	}
}, 1000);

setInterval(function(){
	// hide duplicate order
	var aDuplicate = []
	$('div.orderTable').each(function(){
		if(aDuplicate.indexOf($(this).attr('id')) > -1 ){
			$(this).remove();
		}else{
			aDuplicate.push($(this).attr('id'));	
		}
	});
}, 2000);


$('<audio id="chatAudio"><source src="'+assets+'extend/notify.ogg" type="audio/ogg"><source src="'+assets+'extend/notify.mp3" type="audio/mpeg"><source src="'+assets+'extend/notify.wav" type="audio/wav"></audio>').appendTo('body');

if( subdomain=="phohouse" ){
		$('<audio id="kitchen_alert" loop><source src="'+assets+'extend/goal_kitchen2.mp3" type="audio/mpeg"></audio>').appendTo('body');
		turn_of_time = 10000;
	}else{
		$('<audio id="kitchen_alert" loop><source src="'+assets+'extend/alert2.mp3" type="audio/mpeg"></audio>').appendTo('body');
		turn_of_time = 10000;
	}

$(".turnOnAlert, .turnOffAlert").click(function(){
	$(".turnOnAlert, .turnOffAlert").toggle();
	turn_on_alert = !turn_on_alert;
});


window.start_alert = function(){
	$('#kitchen_alert')[0].play();
	$(".turnOnAlert, .turnOffAlert").hide();
	$(".no_sound").show();
	
	// stop sound after 10 seconds
	setTimeout(function(){
		stop_alert()
	}, 10000)
};

window.stop_alert = function(){
	
	$(".no_sound").hide();

	if(sound_remote){
		$.ajax({
			type: "POST",
			url: site_url+'/loading',
			data: {'type':'stop_kitchenAlarm'},
			success: function (data) {
					
			},
			error: function (err) {
				// alert(err)
			
			}
		});
		sound_remote = false;
	}
	
	$('#kitchen_alert')[0].pause();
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

window.done_item = function (element, time, itemName){
	
	//get table rel attr
	let parentID = $(element).parent().parent().parent();

	if( $(element).css("fontSize") != "10px" ){
		$(element).css({"color":"red","fontSize":"10px"});

		if( parentID.attr("rel") == "1" ){
			parentID.parent().prev().find("button").click();
		}else{
			parentID.attr("rel", Number(parentID.attr("rel")) - 1);
		}
		
	}else{
		$(element).css({"color":"black","fontSize":"16px"});
		parentID.attr("rel", Number(parentID.attr("rel")) + 1);
	}

	if(alertServer) {
		// element.style.color = "red";
		temp = time + itemName + ',';
		
		if( arrayAlert.indexOf(temp) < 0 ){
			arrayAlert += temp;
			
			// alert( parseFloat( $(element).css("fontSize")))

			

			$.ajax({
				type: "POST",
				url: site_url+'loading',
				data: {'type':'alertWaiter', 'timeOrder':time, 'itemName':itemName},
				success: function (data) {
						
				},
				error: function (err) {
					//alert("Could not alert waiter");
				}
			});
		}else{
			// already click
			//alert("This item alerted !!!");
		}
	}
	
};


$temp_order = 0;
var a_order_temp = new Array(1000);

window.hideOrder = function(element, timeOrder){
	
	$temp_max = 10;
	$temp_order++;
	$note_content = $('#table_'+timeOrder+' h4 font').html();
	$('#table_done_list').html(  "<div class='temp_but temp_order_"+$temp_order+"'><button style='margin-bottom:10px;' class='btn btn-info' onclick='showBack("+$temp_order+")'>"+$note_content+"</button>"+"<div style='display:none;' ><div id='table_"+timeOrder+"' class='col-sm-2' style='color:#000000' >"+$('#table_'+timeOrder).html()+"</div></div></div>" + $('#table_done_list').html());
	
	// delete last one
	if( $('.temp_but').length > $temp_max ){
		$('.temp_but').last().remove();
		// delete last of list
		a_order_temp.pop();
	}
	
	if(  a_order_temp.indexOf( timeOrder ) < 0){
		
		// add to first of list
		a_order_temp.unshift(timeOrder);
		$(element).parent().parent().fadeOut(300).remove();
		
		// update data
		$.ajax({
			type: "POST",
			url: site_url+'loading',
			data: {'type':'hideOrderFromKitchen', 'timeOrder':timeOrder},
			success: function (data) {
					if( data == "success" ){
						 // add element to a_order_temp
						 a_order_temp.push(timeOrder);
		
						 $(element).parent().parent().fadeOut(300).remove();
					}else{
						// alert(data)
						// alert("This order does not exist! Plz check again");
					}
					
					$(element).parent().parent().fadeOut(300);
					
					
			},
			error: function (err) {
				//alert(err)
			}
		});
		
	}else{
		$(element).parent().parent().fadeOut(300).remove();

	}
	// console.log(a_order_temp)
};

window.alertDoneItem = function(element, timeOrder){
	
	
}

window.showBack = function(order){
	$id = '.temp_order_'+order;
	getTableBack = true;
	data = $($id+" div").html();
	$("#loading_page").html( data + $("#loading_page").html() );
	$($id).remove();
	getTableBack = !getTableBack;
};

// hide side menu
$("#myiconmenu").hide()


// convert text to speech
window.speechText = function(code, name){	
	
	let words = name;
	let lang = "en";

	for(let obj in speech_list){
		if( speech_list[obj].code == code ){
			words = speech_list[obj].speech;
			lang = speech_list[obj].lang;
			break;
		}			
	}

	$.ajax({
		type: "POST",
		url: site_url+'kitchen',
		data: {'type':'speech', 'words':words, "lang": lang},
		success: function (sourceUrl) {				
			var audio = $("#player");      
			$("#mp3_src").attr("src", sourceUrl);
			/****************/
			audio[0].pause();
			audio[0].load();//suspends and restores all audio element
		
			//audio[0].play(); changed based on Sprachprofi's comment below
			audio[0].oncanplaythrough = audio[0].play();
		},
		error: function (err) {
			alert(err)
		}
	});

}

$("#autoSound").click(function(){
	if( autoSound ){
		$(this).html("Auto Sound is <b style='color:blue'>OFF</b>")
	}else{	
		$(this).html("Auto Sound is <b style='color:red'>ON</b>")
	}
	autoSound = !autoSound;	
})

window_height = $(window).height();
table_height = window_height /2 -58;

window.get_current_time = function(){
	var current_time = new Date();
  var $curH = current_time.getHours();
  var $curM = current_time.getMinutes();
  var $curS = current_time.getSeconds();
  return ($curH*3600+$curM*60+$curS);
}



setInterval(function(){
	//set height for each order
	$(".orderTable").css("height", table_height + "px");
	$(".orderTitle").css("width", $(".orderTable").width()-8 + "px");

	//set time for each order
	let current_time = get_current_time();

	$(".tableTime").each(function(){
		let val = ($(this).html());
		val_part = val.split(":");

		if( Number(val_part[1]) < 59 ){
			val_part[1] = Number(val_part[1]) + 1;
			if( val_part[1] < 10 ){
				val_part[1] = "0" + val_part[1];
			}
		}else{
			val_part[0] = Number(val_part[0]) + 1;

			val_part[1] = 0;
		}

		if( val_part[0] < 10 && val_part[0].length < 2 ){
			val_part[0] = "0" + val_part[0];
		}

		val = val_part[0] + ":" + val_part[1];


		$(this).html(val);
		// console.log(val)
	
	})

	$("table.table").each(function(){
		if( $(this).attr("rel") == "0"){
			$(this).attr("rel", $(this).find("tr").length);
		}
	})
	
}, 1000);

Echeck = false


 
