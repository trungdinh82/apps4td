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
</script>

<style>
	tr {cursor:hand;cursor:pointer;}
	temp_but {margin-bottom:5px;}
	
</style>
<br>
<div align="right">
	<a href="javascript:stop_alert()" class="no_sound"><img src="{assets}images/nosound.jpg" style="width:60px;"/></a>
	&nbsp;&nbsp;
	
	<a href="javascript:void(0)" class="turnOnAlert">
		<img src="{assets}images/soundOff.png" style="height:60px;"/>
	</a>
	
	<a href="javascript:void(0)" class="turnOffAlert">
		<img src="{assets}images/soundOn.png" style="height:60px;"/>
	</a>
&nbsp;&nbsp;&nbsp;
	<a href="{site_url}kitchen" class="btn btn-success" role="button">Refesh</a>
	<?php if($is_manager):?>
		&nbsp;&nbsp;
		<a href="{site_url}main" class="btn btn-warning" role="button">Manager</a>
		&nbsp;&nbsp;
	<?php endif;?>
	<!--button type="button" class="btn btn-primary" id="trig" >Testing Sound</button-->

	<a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>
</div>
<br>

<div id="loading_page" style="float:left;width:83%"></div>
<div style="float:right;width:15%;border-style: dotted;" align="center">
	<h3><font style="color:red;">Done Order</font> </h3><div style="margin-bottom:10px;">( Click an order in this box to review it on left side )</div>
	<div id="table_done_list"></div>
</div>

<br clear="both"/>
-------------------------End of Kitchen Page------------------------

<script>

$(function(){
	var loaded = false;
	var sound_remote = false;
	var turn_on_alert = false;

	$(".no_sound").hide();
	$('.turnOffAlert').hide();
	
	var array_time = '';
	var arrayAlert = '';
	
	window.loadlink = function(){
		// loading list
		$.ajax({
            type: "POST",
            url: '{site_url}loading',
            data: {'type':'loading_for_kitchen', 'array_time':array_time},
            success: function (data) {
            		// empty (file is cleaned)... no_valid_record: don't search any record
            		if(data=='empty_data'){
            			if( loaded ) window.location.assign("{site_url}kitchen");
            			return;
            		}else if( data=='no_valid_record')
            			return;

            		loaded = true;	
            		
					$("#loading_page").append(data);
					
					array_time = $("#loading_page .listTimeData").html(); 
					$("#loading_page .listTimeData").remove();
					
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
            url: '{site_url}loading',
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
            url: '{site_url}/loading',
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
	
	window.checkAccount = function(){
		// reload page
		$.ajax({
			type: "POST",
			url: '{site_url}/loading',
			data: {'type':'checkAccount'},
			success: function (data) {
			
				if(data == 'no'){
					location.reload();
				}else{
					if(data != 'yes'){
						location.reload();
					} else{
						loadlink(); 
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
	}, 5000);
	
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
	
	$('<audio id="chatAudio"><source src="{assets}extend/notify.ogg" type="audio/ogg"><source src="{assets}extend/notify.mp3" type="audio/mpeg"><source src="{assets}extend/notify.wav" type="audio/wav"></audio>').appendTo('body');
	
	$('<audio id="kitchen_alert" loop><source src="{assets}extend/alert2.mp3" type="audio/mpeg"></audio>').appendTo('body');

	$(".turnOnAlert, .turnOffAlert").click(function(){
		$(".turnOnAlert, .turnOffAlert").toggle();
		turn_on_alert = !turn_on_alert;
	});

	
	window.start_alert = function(){
		$('#kitchen_alert')[0].play();
		$(".turnOnAlert, .turnOffAlert").hide();
        $(".no_sound").show();
	};

	window.stop_alert = function(){
		
		$(".no_sound").hide();

		if(sound_remote){
			$.ajax({
				type: "POST",
				url: '{site_url}/loading',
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
	
	
	
	window.done_item = function (element, time, itemName){
		// element.style.color = "red";
		temp = time + itemName + ',';
		
		if( arrayAlert.indexOf(temp) < 0 ){
			arrayAlert += temp;
			
			$(element).css({"color":"red","fontSize":"0.7em"});
			
			$.ajax({
	            type: "POST",
	            url: '{site_url}loading',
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
	            url: '{site_url}loading',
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
					alert(err)
	            }
	        });
	        
		}else{
			$(element).parent().parent().fadeOut(300).remove();

		}
        console.log(a_order_temp)
	};
	
	window.alertDoneItem = function(element, timeOrder){
		
		
	}
	
	window.showBack = function(order){
		$id = '.temp_order_'+order;
		
		data = $($id+" div").html();
		$("#loading_page").html( data + $("#loading_page").html() );
		$($id).remove();
	};

	
});

</script>
