<div align="right">
	<a href="{site_url}/main" class="btn btn-primary" role="button">Manage</a>	
	<a href="{site_url}/login/logout" class="btn btn-success" role="button">Log Out</a>	
</div>

<br/>
<div style="padding-bottom:10px;" align="right">
	<button type="button" class="btn btn-primary" id="add_user" >Add New User</button>
</div>
<div align="center">
	<table class="table table-striped table-bordered" style="font-size: 1.2em;width:70%">
		<thead style="color:red">
			<th></span>User Name</th>
			<th>Full Name</th>
			<!-- <th>Password</th> -->
			<th>Type</th>
			<th>Tools</th>
		</thead>
		{array_list}
		<tr>
			<td><span style="font-weight: bold;">{username}</span></td>
			<td><span>{name}</span></td>
			<!-- <td>{password}</td> -->
			<td>{type}</td>
			<td><div>
				<span class="glyphicon glyphicon-edit" style="cursor: hand;cursor: pointer" onclick="editUser({order})"></span>&nbsp;&nbsp;&nbsp;
				<span class="glyphicon glyphicon-remove" style="cursor: hand;cursor: pointer" onclick="deleteUser({order})"></span>
				</div>
			</td>
		</tr>
		{/array_list}
	</table>
</div>

<style>
	body .my-model-style {
	    /* new custom width */
	    height: 300px;
	}
	
</style>

<!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    <form method="post" id="myForm">
      <!-- Modal content-->
      <div class="modal-content my-model-style">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add user</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
		    <label for="username_field" class="col-sm-2 control-label">Username</label>
		    <div class="col-sm-4">
		      <input type="text" class="form-control" id="username_field" name="field[user]" placeholder="Username">
		    </div>
		    <label for="fullname_field" class="col-sm-3 control-label">Full Name</label>
		    <div class="col-sm-3">
		      <input type="text" class="form-control" id="fullname_field" name="field[name]" placeholder="Full Name">
		    </div>
		  </div>
		  <div class="form-group">
		    <label for="password_field" class="col-sm-2 control-label">Password</label>
		    <div class="col-sm-10">
		      <input type="text" class="form-control" id="password_field"  name="field[pass]" placeholder="Password">
		    </div>
		  </div>
		  <div class="form-group">
		    <label for="type_field" class="col-sm-2 control-label">Type</label>
		    <div class="col-sm-10">
		      	<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCheckbox1"  name="field[type][]" value="waiter"> Waiter
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCheckbox2" name="field[type][]" value="kitchen"> Kitchen
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCheckbox3" name="field[type][]" value="cashier"> Cashier
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCheckbox4" name="field[type][]" value="manager"> Manager
				    
				</label>
		    </div>
		  </div>
		  
		  <div class="form-group">
		    
		    <div class="col-sm-12">
		    	<label for="type_field" class="control-label">For Waiter &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
		      	<label class="checkbox-inline">
				  <input type="checkbox" id="inlineWaiterCheckbox11"  name="field[waiter][]" value="wai-mon"> Mon
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineWaiterCheckbox22"  name="field[waiter][]" value="wai-tue"> Tue
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineWaiterCheckbox33"  name="field[waiter][]" value="wai-wed"> Wed
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineWaiterCheckbox44"  name="field[waiter][]" value="wai-thu"> Thu
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineWaiterCheckbox55"  name="field[waiter][]" value="wai-fri"> Fri
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineWaiterCheckbox66"  name="field[waiter][]" value="wai-sat"> Sat
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineWaiterCheckbox77"  name="field[waiter][]" value="wai-sun"> Sun
				</label>
		    </div>
		  </div>
		  
		  <div class="form-group" >
		    
		    <div class="col-sm-12">
		      	<label for="type_field" class="control-label">For Cashier &nbsp;&nbsp;&nbsp;</label>
		      	
		      	<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCashierCheckbox11"  name="field[cashier][]" value="cash-mon"> Mon
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCashierCheckbox22"  name="field[cashier][]" value="cash-tue"> Tue
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCashierCheckbox33"  name="field[cashier][]" value="cash-wed"> Wed
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCashierCheckbox44"  name="field[cashier][]" value="cash-thu"> Thu
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCashierCheckbox55"  name="field[cashier][]" value="cash-fri"> Fri
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCashierCheckbox66"  name="field[cashier][]" value="cash-sat"> Sat
				</label>
				<label class="checkbox-inline">
				  <input type="checkbox" id="inlineCashierCheckbox77"  name="field[cashier][]" value="cash-sun"> Sun
				</label>
		    </div>
		  </div>
		  
		  <div class="form-group">
		  	<div class="col-sm-12">
			    <button type="button" class="btn btn-default" id="updateUser">Update</button>
	         	<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
         	</div>
		  </div>
          
        </div>
      </div>
      
      <input type="hidden" id="hiddenField" name="field[action]" value="add">
      </form>
    </div>
  </div>
  
<a data-toggle="modal" href="#myModal" id="showAlert" style="display: none;">show alert</a>

<!-- Modal -->
  <div class="modal fade" id="myModal2" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Delete User</h4>
        </div>
        <div class="modal-body">
          <p>Would you like to delete this User?</p>
        </div>
        <div class="modal-footer">
        	<button type="button" class="btn btn-default deleteUser" data-dismiss="modal">Delete</button>
          	<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
  
<!-- Modal -->

<script>
$(function(){
	
	// create user list array
	var count = <?=count($array_list)?>;
	array_user = new Array(count);
	
	var action_order = -1;
	
	var i = 0;
	var old_order = 1000;
	var current_order = 0;
	
	<?php foreach($array_list as $user):?>
		array_user[i++] = [ '<?=$user['username']?>', '<?=$user['password']?>', '<?=$user['name']?>', '<?=$user['type']?>', '<?=$user['waiter_time']?>', '<?=$user['cashier_time']?>' ];
	<?php endforeach; ?>
	
	// END create user list array
	
	$('#add_user').click(function(){
		$('.modal-title').html("Add User Form");
		action_order = -1;
		$('#username_field').val('');
		$('#password_field').val('');
		$('#fullname_field').val('');
		$('#inlineCheckbox1, #inlineCheckbox2, #inlineCheckbox3, #inlineCheckbox4').prop("checked", false);
		
		$('#showAlert').click()
	})
	
	window.editUser = function(order){
		action_order = order;
		$('.modal-title').html("Edit User Form");
		$('#username_field').val(array_user[order][0]);
		$('#password_field').val(array_user[order][1]);
		$('#fullname_field').val(array_user[order][2]);
		
		if( array_user[order][3].indexOf('waiter') != -1 ){
			$('#inlineCheckbox1').prop("checked", true);
		}else{
			$('#inlineCheckbox1').prop("checked", false);
		}
		
		if( array_user[order][3].indexOf('kitchen') != -1 ){
			$('#inlineCheckbox2').prop("checked", true);
		}else{
			$('#inlineCheckbox2').prop("checked", false);
		}
		
		if( array_user[order][3].indexOf('cashier') != -1 ){
			$('#inlineCheckbox3').prop("checked", true);
		}else{
			$('#inlineCheckbox3').prop("checked", false);
		}
		
		if( array_user[order][3].indexOf('manager') != -1 ){
			$('#inlineCheckbox4').prop("checked", true);
		}else{
			$('#inlineCheckbox4').prop("checked", false);
		}
		
		
		
		// for waiter time
		if( array_user[order][4].indexOf('wai-mon') != -1 ){
			$('#inlineWaiterCheckbox11').prop("checked", true);
		}else{
			$('#inlineWaiterCheckbox11').prop("checked", false);
		}
		
		if( array_user[order][4].indexOf('wai-tue') != -1 ){
			$('#inlineWaiterCheckbox22').prop("checked", true);
		}else{
			$('#inlineWaiterCheckbox22').prop("checked", false);
		}
		
		if( array_user[order][4].indexOf('wai-wed') != -1 ){
			$('#inlineWaiterCheckbox33').prop("checked", true);
		}else{
			$('#inlineWaiterCheckbox33').prop("checked", false);
		}
		
		if( array_user[order][4].indexOf('wai-thu') != -1 ){
			$('#inlineWaiterCheckbox44').prop("checked", true);
		}else{
			$('#inlineWaiterCheckbox44').prop("checked", false);
		}
		
		if( array_user[order][4].indexOf('wai-fri') != -1 ){
			$('#inlineWaiterCheckbox55').prop("checked", true);
		}else{
			$('#inlineWaiterCheckbox55').prop("checked", false);
		}
		
		if( array_user[order][4].indexOf('wai-sat') != -1 ){
			$('#inlineWaiterCheckbox66').prop("checked", true);
		}else{
			$('#inlineWaiterCheckbox66').prop("checked", false);
		}
		
		if( array_user[order][4].indexOf('wai-sun') != -1 ){
			$('#inlineWaiterCheckbox77').prop("checked", true);
		}else{
			$('#inlineWaiterCheckbox77').prop("checked", false);
		}
		
		
		
		// for cashier time
		if( array_user[order][5].indexOf('cash-mon') != -1 ){
			$('#inlineCashierCheckbox11').prop("checked", true);
		}else{
			$('#inlineCashierCheckbox11').prop("checked", false);
		}
		
		if( array_user[order][5].indexOf('cash-tue') != -1 ){
			$('#inlineCashierCheckbox22').prop("checked", true);
		}else{
			$('#inlineCashierCheckbox22').prop("checked", false);
		}
		
		if( array_user[order][5].indexOf('cash-wed') != -1 ){
			$('#inlineCashierCheckbox33').prop("checked", true);
		}else{
			$('#inlineCashierCheckbox33').prop("checked", false);
		}
		
		if( array_user[order][5].indexOf('cash-thu') != -1 ){
			$('#inlineCashierCheckbox44').prop("checked", true);
		}else{
			$('#inlineCashierCheckbox44').prop("checked", false);
		}
		
		if( array_user[order][5].indexOf('cash-fri') != -1 ){
			$('#inlineCashierCheckbox55').prop("checked", true);
		}else{
			$('#inlineCashierCheckbox55').prop("checked", false);
		}
		
		if( array_user[order][5].indexOf('cash-sat') != -1 ){
			$('#inlineCashierCheckbox66').prop("checked", true);
		}else{
			$('#inlineCashierCheckbox66').prop("checked", false);
		}
		
		if( array_user[order][5].indexOf('cash-sun') != -1 ){
			$('#inlineCashierCheckbox77').prop("checked", true);
		}else{
			$('#inlineCashierCheckbox77').prop("checked", false);
		}
		
		$('#showAlert').click();
	}
	
	$('#updateUser').click(function(){
		
		var username = ($('#username_field').val()).trim();
		if( username.length < 2){
			alert('Username should not be empty !');
			$('#username_field').focus();
			return;
		}
		
		// check if duplicate username
		var length = array_user.length;
		for(i=0; i < length; i++){
			if( i == action_order)	continue;
			if( username.localeCompare(array_user[i][0]) == 0 ){
				alert('This username exists, please put another username !');
				$('#username_field').val('').focus();
				return;
			}
		}
		
		
		var password = ($('#password_field').val()).trim();
		if( password.length < 4){
			alert('Password should not be empty and length is longer than 5');
			$('#password_field').focus();
			return;
		}
		
		var fullname = ($('#fullname_field').val()).trim();
		if( fullname.length < 2){
			alert('Full name should not be empty and length is longer than 2');
			$('#fullname_field').focus();
			return;
		}
		
		var check = false;
		
		if( $('#inlineCheckbox1').prop("checked") ){
			check = true;
		}	
		if( $('#inlineCheckbox2').prop("checked") ){
			check = true;
		}	
		if( $('#inlineCheckbox3').prop("checked") ){
			check = true;
		}
		if( $('#inlineCheckbox4').prop("checked") ){
			check = true;
		}	
		
		if(!check){
			alert('Please choose at least 1 type for user');
			return;
		}
		
		$('#hiddenField').val(action_order)
		
		$('#myForm').submit();
	})
	
	window.deleteUser = function(order){
		current_order = order;
		$("#myModal2").modal();
	}
	
	$('.deleteUser').click(function(){
		
		// set to delete right order when delete smaller number early
		if(current_order > old_order )
			window.location.href = '{site_url}/manager/waiterlist';
		
		// delete user
		$.ajax({
	      url: '{site_url}/manager/verify',
	      type: 'post',
	      data: {'type':'delete_user', 'order': current_order},
	      success: function(data){	       		
	       		$('table tr').eq(current_order+1).hide(1000);
	       		old_order = current_order;
	      }
	    });
	})
	
	
});	
</script>