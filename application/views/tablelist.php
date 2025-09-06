<style>
	.item_align{margin-left:100px;text-align:left;padding-bottom:10px;}
</style>

<h2><a href="{site_url}/main"><img src="{assets}images\section\left-arrow.png" alt="" style="width:20px;"></a>  Table List<h2>

<div align="right">
	<a href="{site_url}/main" class="btn btn-primary" role="button">Manage</a>	
	<a href="{site_url}/login/logout" class="btn btn-success" role="button">Log Out</a>	
</div>

<br/>
<div class="item_align">
	<button type="button" class="btn btn-primary" id="add_table" >Add New Table</button>
</div>

<div class="item_align">
	<div style="width:80%;">
		{array_list}
			<div style="float:left;width:200px;border:1px solid black;margin:5px" align="center">
				<h4>
					<span style="font-weight: bold;font-size:1.5em;margin-right:10px;">{table_number}</span>
					<span class="glyphicon glyphicon-remove" style="cursor: hand;cursor: pointer" onclick="deleteTable('{table_number}')"></span>
				</h4>
			</div>
		{/array_list}
	</div>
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
          <h4 class="modal-title">Add Table</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
		    
		    <div class="col-sm-8">
		      <input type="text" class="form-control" id="table_field" name="field[table_number]" placeholder="Table Number">
		    </div>		    
		  
		  </div>
		  
		  <input type = "hidden" id="action_field" name="field[action]"/>

		  <div class="form-group">
		  	<div class="col-sm-12">
			    <button type="button" class="btn btn-default" id="updateTable">Update</button>
	         	<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
         	</div>
		  </div>
          
        </div>
      </div>      
      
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
          <h4 class="modal-title">Delete Table</h4>
        </div>
        <div class="modal-body">
          <p>Would you like to delete this Table?</p>
        </div>
        <div class="modal-footer">
        	<button type="button" class="btn btn-default deleteTable" data-dismiss="modal">Delete</button>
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
	array_table = new Array(count);
	
	var i = 0;
	var old_order = 1000;
	var current_table = 0;
	
	<?php foreach($array_list as $table):?>
		array_table[i++] = [ '<?=$table['table_number']?>' ];
	<?php endforeach; ?>
	
	// END create user list array
	
	$('#add_table').click(function(){
		$('.modal-title').html("Add Table");
		$('#showAlert').click()
		$("#table_field").val("").focus()	
	})
	
	$('#updateTable').click(function(){		
		
		var length = array_table.length;
		table_insert = $("#table_field").val()

		const found = array_table.find( ele => ele == table_insert )
		if(typeof found !== "undefined"){
			alert('This Table exists, please put another Table !');	
			$("#table_field").val("").focus()
			return;
		}
		current_table = table_insert;

	
		$("#action_field").val("add")
		
		$('#myForm').submit();
	})
	
	window.deleteTable = function(table){
		current_table = table;		
		$("#myModal2").modal();
	}
	
	$('.deleteTable').click(function(){		
		
		$("#action_field").val("delete")
		$("#table_field").val(current_table)
		$('#myForm').submit();
	})
	
});	
</script>