<style>
	#addEmpt, #search_result{border:2px solid #0000ff;}
	.add_title{font-size:2em;padding:8px;font-style:italic;font-weight:bolder;}
	#fromDate{width:100px;font-weight:bolder;margin:5px;height:33px;padding-left:7px;}
	th, td{text-align:center;}
</style>

<div align="left">
	<a href="{site_url}main" class="btn btn-primary" role="button">Manage</a>	
	<a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>	
</div>

<br/>
<div style="padding-bottom:10px;" align="left">
	<button type="button" class="btn btn-primary" id="addEmp" >Add New Employee</button>
	<span style="">
		<button type="button" class="btn btn-info" id="searchEmp" >Search Employee</button>		
		<button type="button" class="btn btn-info" id="empList" >Employee List</button>
		
	</span>	
</div>

<div>
	<div id="searchList">
		Please choose date&nbsp;<input type="text" id="fromDate" class="input_day">		
		<button type="button" class="btn btn-primary" id="prevDay">Previous Day</button>
		<button type="button" class="btn btn-primary" id="nextDay">Next Day</button>
		<button type="button" class="btn btn-info" id="searchTime">Search</button>
	
		<div id="search_result"></div>
		<div id="table_list"></div>
	
	</div>
	<div id="addEmpt">
		<div class="add_title">
			Employee List
		</div>
		<table class="table table-striped table-bordered" style="font-size: 1.2em;width:40%">
			<thead style="color:red">
				<th>Order</th>
				<th>Full Name</th>
				<th>Tools</th>
			</thead>
			{array_list}
			<tr>
				<td><span>{IDE}</span></td>
				<td><span style="color:{CLASS}">{NAME}</span></td>
				<td><span style="color:{CLASS}">{DATETIME_EMP}</span></td>
				<td><div> &nbsp;
					<span class="glyphicon glyphicon-edit" style="cursor: hand;cursor: pointer" onclick="editEmp({ID},`{NAME}`,{ACTIVE}, {CODE})"></span> &nbsp;&nbsp;
					<span class="glyphicon glyphicon-remove" style="cursor: hand;cursor: pointer" onclick="deleteEmp({ID}, {CODE})"></span> &nbsp;&nbsp;
					<span class="glyphicon glyphicon-picture" style="cursor: hand;cursor: pointer" onclick="picture( {CODE}, `{NAME}` )"></span>
					</div>
				</td>
			</tr>
			{/array_list}
		</table>
	</div>
</div>

<style>
	body .my-model-style {
	    /* new custom width */
	    height: 200px;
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
		    <label for="fullname_field" class="col-sm-3 control-label">Full Name</label>
		    <div class="col-sm-6">
		      <input type="text" class="form-control" id="fullname_field"  name="fullname" placeholder="Full Name">
		    </div>
			<div class="col-sm-3">
				<label for="active_field" class="control-label">Active</label>
				<input type="checkbox" id="active_field"  name="active" value=1 style="width:30px;"/>
			</div>
		  </div>
		  
		  <div class="form-group">
		    
		    <div class="col-sm-9">
		      &nbsp;
		    </div>
		  </div>
		  
		  <div class="form-group">
		  	<div class="col-sm-12">
			    <button type="button" class="btn btn-default" id="updateEmp">Update</button>
	         	<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
         	</div>
		  </div>
          
        </div>
      </div>
      
      <input type="hidden" id="hiddenField" name="field[action]" value="">
	  <input type="hidden" id="photo_code" name="field[photo_code]" value="">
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
          <h4 class="modal-title">Delete Notice</h4>
        </div>
        <div class="modal-body">
          <p>Would you like to delete this Employee?</p>
        </div>
        <div class="modal-footer">
        	<button type="button" class="btn btn-default deleteEmp" data-dismiss="modal">Delete</button>
          	<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
  
<!-- Modal -->

<div style="display:none;">
	<div id="printPhoto" align="center">
		<h2><div></div></h2>
		<h3 style="font-weight:bolder"></h3>
		<div align="center" style="margin:10px;">
			<img src="" style="width:130px;padding-bottom:20px;"/>
		</div>	
		<br>
		&nbsp;
	</div>
</div>

<script src="{assets}js/jquery.print.min.js"></script>
<script>


$(function(){
	
	$("#searchEmp, #empList").click(function(){
		switching()
	})
	
	$("#searchList, #empList").hide()
	
	window.switching = function(){
		$('#addEmpt, #searchList, #empList, #searchEmp').toggle();
	}
	
	$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy', changeMonth: true, changeYear: true }).datepicker("setDate", new Date);
	
	i = 0;	
	$("#prevDay").click(function(){
		i--;
		$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", i);		
		$('#searchTime').click();
	}); 	
	  
	$("#nextDay").click(function(){
		i++;
		if(i>0) i = 0;
		if( i==0){
			$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", new Date());
		}else{
			$( "#fromDate" ).datepicker({ dateFormat: 'mm-dd-yy',  }).datepicker("setDate", i);	
		}	
		$('#searchTime').click();
	});
	
	$('#searchTime').click(function(){
		fromDate = $('#fromDate').val();
		
		$.ajax({
			url: "{site_url}manager/countEmployeeTime",
			type: "post",
			data: { "searching_date": fromDate },
			success: function(data){
				if(data.length > 150)
					$("#search_result").html(data)
				else
					$("#search_result").html( data +"<div style='font-size:1.8em;font-weight:bold;padding-left:15px;color:red;'>Closed this date</div>")
			},
			  error: function (err) {
				// alert(err)
			}
		})
		
	});
	
	
	// END create user list array
	
	$('#addEmp').click(function(){
		$('.modal-title').html("Add Employee Form");
		action_order = 0;
		$('#fullname_field').focus().val('');
		$("#active_field").prop("checked", true)
		$('#photo_code').val('')
		$('#showAlert').click()
	})
	
	window.editEmp = function(order, name, active, code){
		
		$('.modal-title').html("Edit Employee Form");
		
		action_order = order;
		$('#fullname_field').val(name);
		
		if(active){
			$("#active_field").prop("checked", true)
		}else{
			$("#active_field").prop("checked", false)
		}
		$('#photo_code').val( code )
		
		$('#showAlert').click();
	}
	
	$('#updateEmp').click(function(){
		
		var fullname = ($('#fullname_field').val()).trim();
		if( fullname.length < 2){
			alert('Full name should not be empty and length is longer than 2');
			$('#fullname_field').focus();
			return;
		}
		
		$('#hiddenField').val(action_order)

		$('#myForm').submit();
	})
	
	window.deleteEmp = function(order, code){
		$('.modal-title').html("Delete Employee Form");
		$('#hiddenField').val( parseInt(order) * -1 )
		$('#photo_code').val( code )
		
		$("#myModal2").modal();
	}
	
	$('.deleteEmp').click(function(){
		$('#myForm').submit();
	})
	
	window.picture = function( code, name ){
		$("#printPhoto div").first().html( name.toUpperCase() )
		$("#printPhoto h3").first().html( code )
		$("#printPhoto img").last().attr("src","{assets}barcode/qrcode/{subdomain}/"+code+".png")
		$("#printPhoto").print()
		// $("#printPhoto").parent().show()
	}
	
	window.table_list = function(){
		$.ajax({
			url: "{site_url}timecheck/countEmployeeTime2",
			type: "POST",
			success: function(data){
				var obj = JSON.parse(data)
				
				temp = "<table class='table table-striped'>";
				temp += "<tbody>";
								
				if( obj.length > 0){
					j = 0
					for(i in obj){
						if( obj[i].SIGN == 'Sign In' ){
							temp += "<tr><td>"+ parseInt(j+1)+"</td><td><b>"+obj[i].NAME+"</b> is  <b style='color:red'>"+obj[i].SIGN+"</b></td></tr>"
						}else{
							temp += "<tr><td>"+ parseInt(j+1)+"</td><td><b>"+obj[i].NAME+"</b> is  <b style='color:blue'>"+obj[i].SIGN+"</b></td></tr>"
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
	
});	
</script>