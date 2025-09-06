<style>
	#time_input{position: relative; top: -300px;}
	#input_account{width:300;height:50px;font-size:2em;}
	.buttonCheck{font-size:1.8em;}
	
	#table_list{margin-top:20px;padding-top:30px;}
	#table_list tr{font-size:1.5em;margin-top:20px;}
</style>
<input type="text" id="time_input"/>


<div style="margin:20px" align="center">
	<div style="font-size:1.5em; color:red;margin-bottom:5px;">
		<a href="{site_url}waiter">
			Come back to Server page
		</a>
	</div>	
					
	<h1>
		Please input your Account here 
	</h1>
	<input id="input_account" type="number" onkeyup="checkRun(event)" min=1000001 max=99999999 />
	<button class="btn-success buttonCheck">Check</button>
</div>

<div id="table_list"></div>


<div id="dialog" title="Notice"></div>

<script>
$(function(){
	
	stop = false
	
	$("#input_account").focus(function(){
		stop = true
	})
	
	$("#input_account").blur(function(){
		stop = false
	})
	

	$( "#dialog" ).dialog({
      autoOpen: false,
	  resizable: false,
      height: "auto",
      width: 700,
      modal: true,
      show: {
        effect: "blind",
        duration: 500
      },
      hide: {
        effect: "explode",
        duration: 800
      },
	  buttons: {
        "Close": function() {
          $( this ).dialog( "close" );
        }
      }
    });

	setInterval( 
		function(){
			if( !stop ){
				$("#time_input").focus()
			}
		} , 500 );
		
	$("#time_input").on("change", function(){
		checkaccount("#time_input")
	})	
	
	window.checkRun = function(event){
		var x = event.which || event.keyCode;
		if( x == 13 ){
			$("button").click()
		}
	}
	
	$("button").click(function(){
		checkaccount("#input_account")
	})
	
	window.checkaccount = function(ide){
		value = $(ide).val();
		
		if( value.length > 5 ){
			$.ajax({
					type: "POST",
					url: '{site_url}timecheck/gettingname',
					data: { "value": value },
					success: function (data) {
						
						if ( data == "fail" ){
							data = "You put <b>wrong Account</b>! Please input again."
							$(ide).focus()
							$( "#dialog" ).html(data)
							$( "#dialog" ).dialog( "open" )
						}
						
						// $( "#dialog" ).html(data)
						// $( "#dialog" ).dialog( "open" )
						table_list()
					},
					error: function (err) {
					
					}
			})
		}
		$(ide).val('')
	}
	
	window.table_list = function(){
		$.ajax({
			url: "{site_url}timecheck/getEmployeeCheckTime",
			type: "POST",
			success: function(data){				
				var obj = JSON.parse(data)
				
				temp = "<table class='table table-striped'>";
				temp += "<tbody>";
								
				if( obj.length > 0){
					j = 0
					for(i in obj){
						if( obj[i].SIGN == 'Sign In' ){
							$color = 'red'							
						}else{
							$color = 'blue'
						}
						
						if( obj[i].DATETIME ){
							temp += "<tr><td>"+ parseInt(j+1)+"</td><td><b>"+obj[i].NAME+"</b> is  <b style='color:"+$color+"'>"+obj[i].SIGN+"</b> at "+obj[i].DATETIME+"</td></tr>"
						}else{
							temp += "<tr><td>"+ parseInt(j+1)+"</td><td><b>"+obj[i].NAME+"</b> is  <b style='color:"+$color+"'>"+obj[i].SIGN+"</b></td></tr>"
						}
						
						j++;
					}
				}
				temp += "<tbody></table>"
				
				$("#table_list").html(temp)
			},
			error: function (err){
				
			}
		})
	}
	
	table_list()
	
})	
</script>