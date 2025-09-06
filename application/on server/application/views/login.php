<style>
.vertical-center {
  min-height: 100%;  /* Fallback for browsers do NOT support vh unit */
  min-height: 60vh; /* These two lines are counted as one :-)       */

  display: flex;
  align-items: center;
  
}
	
</style>
<div style="width: 360px;" id="login_page" class="vertical-center" align="center">
<form class="form-signin" method="post">
    <div class="form-signin-heading common2" style="font-size:1.7em;margin-bottom:10px;">
	{restaurant_name}
	</div>
    <label for="inputUsername" class="sr-only">Username</label>
    <input type="text" id="inputUsername" class="form-control" name="username" placeholder="Username" required autofocus>
    <label for="inputPassword" class="sr-only">Password</label>
    <input type="password" id="inputPassword" class="form-control" name="password" placeholder="Password" required>
    <select name="type" class="form-control">
    	<option value=""> --- Please choose kind of work ---</option>
    	<option value="waiter" selected="selected">Waiter</option>
    	<option value="kitchen">Kitchen</option>
    	<option value="cashier">Cashier</option>
    	<option value="manager">Manager</option>
    </select>
    <br>
    <button class="btn btn-lg btn-primary btn-block" type="submit">Sign in</button>
  </form>
</div>  

<script>
	var width = $( document ).width();
	if( width > 200 )
		width = width/2 - 160;
	
	$('#login_page').css({'margin-left':width+"px"});
	
</script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/5cee53ce2135900bac1307c4/default';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->