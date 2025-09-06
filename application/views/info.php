<style>

.title{font-size:1.2em; font-weight:bolder;}
</style>


<div style="padding-left:15px;">
	<h3>Create a field</h3>
	<form method="post">
	<table>
		<tr>
			<td>Title</td>
			<td><input type="text" class="input" name="GR[TITLE]" value=""/></td>
		</tr>
		<tr>
			<td>Code</td>
			<td><input type="text" name="GR[CODE]" value=""/></td>
		</tr>
		<tr>
			<td>Title</td>
			<td>
				<select name="GR[TYPE]">
					
				<option value="checkbox">Check Box</option>
				<option value="textarea">Text Area</option>
					
				</select>
			</td>
		</tr>
		<tr>
			<td>Value</td>
			<td>
				<textarea style="width: 350px;height:130px;" name="GR[VALUE]"></textarea>
			</td>
		</tr>
		<tr>
			<td colspan="2" align="right"><input type = "submit" name = "submit"></td>
			
		</tr>
	</table>
	</form>

</div>
<br>

<div style="padding-top: 2em;display:none;" id="top_config">
	<table class="table table-striped">
		<thead class="thead-inverse">
			<tr>
				<th>Name</th>
				<th>Value</th>
			</tr>
		</thead>
		<tbody>
			<tr>
					<td colspan="2">
						<a href="{site_url}configs/done_day" class="btn btn-info" style="margin-right: 10px;">Done Order</a>
						<a href="{site_url}manager/closeday/machine/machine" class="btn btn-success" style="margin-right: 10px;">Done a day</a>
						<a href="{site_url}configs/create_table" target="_blank" class="btn btn-warning" style="margin-right: 10px;">Create Table at First</a>
						<a href="{site_url}configs/format_xml" target="_blank" class="btn btn-warning" style="margin-right: 10px;">Format XML</a>
						
						<a href="{site_url}/main" class="btn btn-warning" style="margin-right: 10px;">Main</a>
					</td>
				</tr>
			
			{aCheckbox}
				<tr>
					<td class="title">{title}</td>
					<td><input type="checkbox" {value} class="change_element" ref="{name}" style="width:30px; height:30px;"/></td>
				</tr>	
			{/aCheckbox}
				
			{aTextare}
				<tr>
					<td class="title">{title}</td>
					<td><textarea class="change_element" ref="{name}" style="width: 550px;">{value}</textarea></td>
				</tr>	
			{/aTextare}
				
		</tbody>
	</table>
</div>


<!-- Modal Infor -->
	  <div class="modal fade" id="myModal-info" role="dialog">
	    <div class="modal-dialog">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title-info">Information</h4>
	        </div>
	        <div class="modal-body modal-body-info">
	          <p><h3 style="color:blue">Data is saved.</h3> </p>
	        </div>
	        <div class="modal-footer">
	          	<button type="button" class="btn btn-default" id="closeButton" data-dismiss="modal">Close</button>
	        </div>
	      </div>	      
	    </div>
	  </div>
<!-- END MODAL Info-->

<script>
	/*
	$number = Math.floor((Math.random() * 10000) + 10001);
	
	var $answer = prompt("Please input RIGHT KEY ("+ $number+")");
	$.post( '{site_url}configs/password', { 'answer': $answer, 'number' : $number},function(data){
			if( data != 'correct') location.reload();	
			else $('#top_config').show();
	});
	*/
	$('#top_config').show();
	
	$('.change_element').change(function(){
		var name = $(this).attr('ref');
		
		// checkbox
		if($(this).is('input:checkbox')){
			value = $(this).prop( "checked" );
		}else{
			// textarea
			value = $(this).val();
		}
		
		$.ajax({
            type: "POST",
            url: '{site_url}/configs/loading',
            data: {'type':'', 'name':name, 'value':value },
            success: function (data) {
					$("#myModal-info").modal();
					// alert("Data saved");
            },
            error: function (err) {
				// alert(err)
			
            }
        });
		
	});

</script>




