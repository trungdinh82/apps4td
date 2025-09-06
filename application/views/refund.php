<style>
.vertical-center {
  min-height: 100%;  /* Fallback for browsers do NOT support vh unit */
  min-height: 60vh; /* These two lines are counted as one :-)       */

  display: flex;
  align-items: center;
  
}
	
</style>
<div style="width: 460px;" id="refund_page" class="vertical-center" align="center">
<form class="form-signin" method="post" id="refund_form">
    <h2 class="form-signin-heading common2">Refund Form</h2>
    	<div>
    		<input type="text" id="input_amount" name="amount" placeholder="Put Amount Here" required style="width:400px;">
    	</div>
    	
    	<div>
    		<input type="text" id="input_reason" name="reason" placeholder="Put Reason here" required style="width:400px;">
    	</div>
    	
	    <button class="btn btn-lg btn-primary btn-block" style="width: 100px;" type="button" id="submit_form"> Submit</button>
  </form>
</div>  

<script>
	var width = $( document ).width();
	if( width > 200 )
		width = width/2 - 160;
	
	$('#refund_page').css({'margin-left':width+"px"});
	$('#submit_form').click(function(){
		var amount = $('#input_amount').val();
		amount = parseFloat(amount);
		if (isNaN(amount)){
			alert("Please input right amount for Refund?");
			return;
		}
		
		var reason = $('#input_reason').val();
		if (reason.length < 5){
			alert("Please input Reason for Refund?");
			return;
		}
		
		var check = confirm("Would you like to make this Transaction?")
		if(check){
			$('#refund_form').submit();
		}
	})
	
</script>