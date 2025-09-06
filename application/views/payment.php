<div align="right">
	<button type="button" class="btn btn-primary" id="trig" >Testing Sound</button>	&nbsp;&nbsp;&nbsp;
	<a href="{site_url}/login/logout" class="btn btn-success" role="button">Log Out</a>	
</div>

<div id="loading_page"></div>

---------------------End of Payment Page-----------------------  


<script>

$(function(){
	var loaded = false;
	
	window.loadlink = function(){
		
		$.ajax({
            type: "POST",
            url: '{site_url}/loading',
            data: {'type':'loading_for_payment', 'array_time':array_time},
            success: function (data) {
            		// empty (file is cleaned)... no_valid_record: don't search any record
            		if(data=='empty_data'){
            			if( loaded ) window.location.assign("{site_url}/payment");
            			return;
            		}else if( data=='no_valid_record')
            			return;
            	
            		loaded = true;
            	
					$("#loading_page").append(data);
					
					array_time = $("#loading_page .listTimeData").html(); 
					$("#loading_page .listTimeData").remove();
					
					if( data.length > (array_time.length+100) ){
						$('#chatAudio')[0].play();
						$("#trig").hide();
					}
					
            },
            error: function (err) {
				// alert(err)
            }
        });
		
	}
	
	setInterval(function(){
	    loadlink() // this will run after every 5 seconds
	}, 3000);
	
	$('<audio id="chatAudio"><source src="{assets}extend/notify.ogg" type="audio/ogg"><source src="{assets}extend/notify.mp3" type="audio/mpeg"><source src="{assets}extend/notify.wav" type="audio/wav"></audio>').appendTo('body');
	
	$("#trig").on("click",function(){
	    
	      $('#chatAudio')[0].play();
	      $(this).hide();
	})
	
	var array_time = '';
	
	window.done_item = function (element){
		element.style.color = "red";
		
	}
	
	window.hideOrder = function(element, timeOrder){
		
		$.ajax({
            type: "POST",
            url: '{site_url}/loading',
            data: {'type':'makePayment', 'timeOrder':timeOrder},
            success: function (data) {
					if( data == "success" )
						$(element).parent().parent().fadeOut(300);
					else{
						alert("This order does not exist! Plz check again");
					}
            },
            error: function (err) {
				alert(err)
            }
        });
        
		
	}
	
})
</script>





