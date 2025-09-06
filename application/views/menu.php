<style>
	#group_list span{
		cursor:pointer;
		cursor: hand;
	}

	.bolder{
		font-weight:bold;
		color:red;
		text-decoration: underline;
	}	
</style>

<link rel="stylesheet" href="{assets}css/jquery.dataTables.min.css">
<script src="{assets}js/jquery.dataTables.min.js"></script>
<script src="{assets}js/custom.js"></script>

<link rel="stylesheet" href="{assets}css/slidebars.css">
<link rel="stylesheet" href="{assets}css/stylebars.css">

<div style="margin:10px 0px 10px 0px;">
	<button class="js-toggle-bottom-slidebar">
		<span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>&nbsp;&nbsp;
		<b>Menu</b>
	</button>
</div>

<div off-canvas="slidebar-4 bottom push">
	
	<div style="float:left;">
		<a href="{site_url}/main" class="btn btn-danger" role="button">Main Page</a> 	&nbsp;&nbsp;
		<a href="{site_url}/waiter" class="btn btn-success" role="button">Waiter</a>	&nbsp;&nbsp;
		<a href="{site_url}/kitchen" class="btn btn-danger" role="button">Kitchen</a>	&nbsp;&nbsp;
		<a href="{site_url}/cashier" class="btn btn-success" role="button">Cashier</a>	&nbsp;&nbsp;
		<a href="{site_url}/manager" class="btn btn-danger" role="button">Manager</a>	&nbsp;&nbsp;
	</div>
			
	
	<div style="float:right;">
		<a href="{site_url}/login/logout" class="btn btn-success" role="button">Log Out</a>&nbsp;&nbsp;
		<button class="js-toggle-bottom-slidebar btn btn-danger">Close Menu</button>&nbsp;&nbsp;&nbsp;&nbsp;				
	</div>
	
	<br clear="both">
	<hr>
</div>


<div>
	<div>
		<div style="float:left;font-size:2.2em;" id="group_list">
			<span class="bolder">Category List</span> &nbsp;&nbsp;
			<span id="note_tag">Sub Menu</span> &nbsp;&nbsp;			
		</div>
		<div style="float:left;padding-left:10em;">
				<img src="{assets}images/section/add.png" style="height:35px;" class="hand" id="createCat" alt="Add category"  title="Add category">
				<img src="{assets}images/section/add.png" style="height:35px;display:none;" class="hand" id="createNote" alt="Add Note" title="Add Note">
		</div>
		
	</div>
	<br clear="both"/>
	<div>
		<div style="float:left;width: 34%;" id="menuID">
			
			<div style="padding-bottom:20px;">
				
				
				<br clear="both"/>
			</div>
			
			<?php  
				if(count($menu_list) > 0):
			?>

			<table class="table table-striped table-bordered" id="menuTableList" data-page-length="9">
			<thead>
				<tr>
				<th>Order</th>
				<th>Name</th>
				<th>Color</th>
				<th>&nbsp;</th>
				</tr>
			</thead>
			<tbody>
				
				<?php
					$count = 1;
					foreach($menu_list as $key=>$value):
						echo "<tr>";
						
						echo "<td>{$value['order']}</td><td><a href='#' ref='{$key}::{$value['title']}' class='showItemList'>{$value['title']}</a></td><td style='background-color:{$value['color']}'>&nbsp;&nbsp;</td> 
								<td>
									<a href='#' ref='{$value['title']}::{$key}::delete' class='manageCategory'>
										<image src='{$assets}images/section/delete.jpg' class='img-circle'  width='30'/> </a> &nbsp;&nbsp; 
									<a href='#' ref='{$value['title']}::{$key}::edit::{$value['color']}::{$value['group']}::{$value['order']}::{$value['stuff_list']}' class='manageCategory'>
										<image src='{$assets}images/section/edit.jpg' class='img-circle'  width='30'/> </a></td>";
							
						echo "</tr>";
					
					endforeach;
				?>
				
			</tbody>
			</table>
			<?php endif?>
		</div>
		
	</div>			

	<div id="itemList" style="width:60%;float:right;"> </div>
	<div id="noteList" style="width:98%;display:none;">
			<?php  
				if(count($note_list) > 0):
			?>

			<table class="table table-striped table-bordered" id="menuTableList" data-page-length="9">			
			<thead>
				<tr>
					<th>Order</th>
					<th>Name</th>
					<th>Stuff</th>
					<th>&nbsp;</th>
				</tr>
			</thead>
			<tbody>
				
				<?php
					$count = 1;
					foreach($note_list as $key=>$value):
						echo "<tr>";
						
						echo "<td>{$value['order']}</td><td><a href='#' ref='{$key}::{$value['title']}' class='showItemList'>{$value['title']}</a></td><td>{$value['stuff']}</td> 
								<td>
									<a href='#' ref='{$value['title']}::{$key}::delete' class='manageNote'>
										<image src='{$assets}images/section/delete.jpg' class='img-circle'  width='30'/> </a> &nbsp;&nbsp; 
									<a href='#' ref='{$value['title']}::{$key}::edit::{$value['stuff']}::{$value['order']}' class='manageNote'>
										<image src='{$assets}images/section/edit.jpg' class='img-circle'  width='30'/> </a></td>";
							
						echo "</tr>";
					
					endforeach;
				?>
				
			</tbody>
			</table>
			<?php endif?>			
	
	</div>			
		
	<br clear="both"/>	
	


<!-- Create Modal CATEGORY-->
  <div class="modal fade" id="myModalCreate" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h3 class="modal-title"><div id="modal-create" style="color:red;font-weight:bolder;text-decoration: underline;"></div><br><hr></h3>
           <div class="form-group" style="padding-left: 15px;">
			    <div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">
				  		<label>
					      	<span>Order</span> 
					      	<input type="number" id="category_order"  min=1 name="category_order" style="width:60px;margin-left:13px;">
					  
					    </label><br>
						<label>
					      	<span>Title</span> 
					      	<input type="text" name="category_title" style="margin-left:25px;">
					  
					      	<input type="hidden" name="category_code" value=""/>
					    </label>
						<br>
					    <label>
					      	<span style="width:120px;">Color</span> 
					      	<select style="width:60px;margin-left:15px;" id="category_color"></select>
							
							<select style="width:120px;" id="category_group"></select>			
					    </label>
						<br>
					    <label><br>
					      	<span style="width:120px;font-weight:bolder">Stuff List</span><br>
							<div style="font-size:1.2em;margin-top:10px;" id="checkNoteList">  
							<?php 
								if($note_list){
									foreach($note_list as $note_key=>$note_val){
										echo "&nbsp;&nbsp;<input type='checkbox' name='note_list' id='id_{$note_key}' value='".$note_key."' style='width: 20px; height:20px; '/>&nbsp;<label for='id_{$note_key}'>".$note_val['title']."</label>";
									}
								}									
							?>   
							</div>
					      	
					    </label>


					    <span style="color:red"></span>
				 </div>
				 
				 <div style="margin-top:10px;color:red;font-weight: bold;" class="error">&nbsp;</div>
			  </div>
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default" id="category_submit">Submit</button>
          <button type="button" class="btn btn-default" data-dismiss="modal" id="closeButton1">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- END Create Modal -->

<!-- Create Modal NOTE-->
<div class="modal fade" id="myModalCreateNote" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h3 class="modal-title"><div id="modal-create-note" style="color:red;font-weight:bolder;text-decoration: underline;"></div><hr></h3>
           <div class="form-group" style="padding-left: 15px;">
			    <div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">				  		
						<label>
					      	<span>Order</span> 
					      	<input type="number" id="note_order"  min=1 name="note_order" style="width:60px;margin-left:62px;">
					  
					    </label><br>
						<label>
					      	<span>Group Title</span> 
					      	<input type="text" name="note_title" style="margin-left:15px;width:180px;">
					  
					      	<input type="hidden" name="note_code" value=""/>
					    </label>
						
						<label>
						<br>
					      	<div style="float:left;width:300px;">
							  	<span>List of Stuff</span> with Structure as </span><br><br>
								<div style="font-size:0.8em;">
									<ul>
										<li>1. Item Name ':' $ number</li>
										<li>2. Separate with other by new line</li>
										<li>3. Write nothing with $0</li>
									</ul>	
										<div style="margin: 5px 0px;padding-top:20px;">As Example below:</div>
									<ul>											
										<li>Beef: $2.00</li>
										<li>Onion</li>
										<li>Veggie: $1.5</li>
										<li>Sauce: $1</li>
										<li>Sauce: $0.5</li>
									</ul>
								</div>
							</div>
							<div style="float:left">
								<textarea type="text" cols=20 rows=12 name="note_stuff"></textarea>
							</div>
							<br clear="both"/>
					    </label>
				 </div>
				 
				 <div style="margin-top:10px;color:red;font-weight: bold;" class="error note_error">&nbsp;</div>
			  </div>
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default" id="note_submit">Submit</button>
          <button type="button" class="btn btn-default" data-dismiss="modal" id="closeButton1">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- END Create Note Modal -->

<!-- Modal -->
	  <div class="modal fade" id="myModalInfo" role="dialog">
	    <div class="modal-dialog modal-small" id="common-modal">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-info">Information</h4>
	        </div>
	        <div class="modal-body modal-body-info"></div>
	        <div class="modal-footer">
	          	<button type="button" class="btn btn-default" id="closeButton2" data-dismiss="modal">Close</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>
<!-- END MODAL -->
	
</div>



<script>
	var order_count = 1;

	$aColor = new Array('ff99c2', 'ffff33', 'e0d16c', 'b3c6ff', '37a7cc', '3ecc37', '8137CC', 'cc7d37', 'cc37ae', '8acc18');
	
	<?php
		if( count($menu_list) != 0 )
			echo '$("#category_order").val( eval('.end($menu_list)["order"].' + order_count ) )';
	?>	
	
	window.setColor = function($sColor){
		
		$element = '#category_color';
		//set default for creating
		if($sColor.length < 2){
			$sColor = $aColor[0];
		}
		$str = "";
		$n = $aColor.length;
		for( $i = 0; $i < $n; $i++){
			
			$str += '<option ';
			
			if( '#'+$aColor[$i] == $sColor ){
				$str += 'selected '; 
			}
			
			$str += 'value="#'+$aColor[$i]+'" style="background-color: #'+$aColor[$i]+'"> &nbsp;&nbsp;&nbsp;'+($i+1)+'&nbsp;&nbsp;&nbsp; </option>';
			
			//<option value="#ffff33" style="background-color: #ffff33"> &nbsp;&nbsp;&nbsp;2&nbsp;&nbsp;&nbsp; </option>
		}
		$($element).html($str);
		$($element).css('background-color', $sColor);
	}
	
	window.capitalFirstLetter = function($string) {
		return $string.charAt(0).toUpperCase() + $string.slice(1);
	}
	
	$sGroup = Array();
	<?php foreach($groupList as $value):?>
		$sGroup.push('<?=$value ?>');
	<?php endforeach;?>
	
	window.setGroup = function( $currentGroup ){
		//category_group
		var temp = '';
		
		for(i=0; i < $sGroup.length; i++ ){
			
			temp += "<option ";
			
			if( $sGroup[i] == $currentGroup ){
				temp += 'selected '; 
			}
			
			temp += "value='"+$sGroup[i]+"'>"+ capitalFirstLetter($sGroup[i])+"</option>";	
		}
		$element = "#category_group";
		$($element).html(temp);
	}
	
	setGroup('');
	
	// show create popup for catelory
	$('#createCat').click(function(){
		
		// clear title
		$('#modal-create').html("Create New Category");
		$('input[name=category_title]').val('');
		$('input[name=category_code]').val('');
		
		// set color default
		setColor('');
		
		// open
		$('#myModalCreate').modal();
	})
	
	// show create popup for note
	$('#createNote').click(function(){
		
		// clear title
		$('#modal-create-note').html("Create New Note List");
		$('input[name=note_title]').val('');
		$('input[name=note_code]').val('');
		$('textarea[name=note_stuff]').val('');
		
		// open
		$('#myModalCreateNote').modal();
	})
	
	// submit create popup
	// create or edit category
	$('#category_submit').click(function(){

		var $note_list = $("input[name=note_list]:checked").map(function () {
			return this.value;
			}).get().join(",");
		

		$order = $('input[name=category_order]').val();
		$title = $('input[name=category_title]').val();
		$title = cleaning($title)	

		$code = $('input[name=category_code]').val();
		$color = $('#category_color').val();
		$group = $('#category_group').val();
		
		$number = 3;
		
		if($title.length < $number){
			$('#category_color').parent().next().html('<br>Length of title should be longer than 5');
			return;
		}else{
			$('#category_color').parent().next().html('');
		}

		
		
		if($title.length < $number){
			
			$('div .error').html( "Length of title should greater than "+ $number);
		
		}else{
			// save to DB
			$.ajax({
	            type: "POST",
	            url: '{site_url}/loading/menu',
	            data: {'type':'manageCat', 'order':$order, 'title':$title, 'code':$code, 'color':$color, 'group':$group, 'stuff_list': $note_list},
	            success: function (data) {					
						if(data.length < 2){
							$('.modal-body-info').html("Cannot create/edit. Please contact to admin");
							clear();
							$('#myModalInfo').modal();
						}else{
							// alert("create or edit")
							//$('.modal-info').html("This category is created");
							location.reload();
							// alert(data)
						}
							
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });
			$("#closeButton1").click();
						
		}
	})
	
	// submit create popup
	// create or edit note
	$('#note_submit').click(function(){
		$order = $('input[name=note_order]').val();
		$title = $('input[name=note_title]').val();
		$code = $('input[name=note_code]').val();
		$stuff = $('textarea[name=note_stuff]').val();

		var error = false

		if($title.length < 2){
			$('.note_error').html('<br>Title is invalid');
			$('input[name=note_title]').css("background-color","red");			
			error = true
		}else{
			$('input[name=note_order]').css("background-color","white");
		}

		if($stuff.length < 5){
			$('.note_error').html('<br>Stuff List is invalid');
			$('textarea[name=note_stuff]').css("background-color","red");
			error = true
		}else{
			$('textarea[name=note_stuff]').css("background-color","white");
		}
		
		if(error){			
			return		
		}else{
			// save to DB
			
			$.ajax({
	            type: "POST",
	            url: '{site_url}/loading/menu',
	            data: {'type':'manageNote', 'order':$order, 'title':$title, 'code':$code, 'stuff':$stuff},
	            success: function (data) {						
						if(data.length < 2){							
							$('.modal-body-info').html("Title is duplicate. Please input another title");
							clear();
							$('#myModalInfo').modal();
						}else{
							// alert("create or edit")							
							location.reload();							
						}
							
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });

			$("#closeButton1").click();
						
		}
	})

	$('.manageCategory').click(function(){
		$value = $(this).attr('ref');
		$parts = $value.split("::");
		
		$title = $parts[0];
		$code = $parts[1];
		$kind = $parts[2];

		if( $kind != "delete" ){
			$stuff_list = $parts[6];
			$("input[name=note_list]").each(function(index, val){
				if( $stuff_list.indexOf( $(this).val() ) > -1 ){
					$(this).prop("checked", true)
				}else{
					$(this).prop("checked", false)
				}
			})

			
			if(!isNaN($parts[5])){
				$('input[name=category_order]').val( $parts[5] );
			}
		}

		
		// clear title
		$('#modal-create').html( $kind.toUpperCase() );
		
		
		$('input[name=category_title]').val( $title );
		$('input[name=category_code]').val( $code );
		
		if( $parts[2].toLowerCase() == 'delete' ){
			
			$confirm = confirm("Would you like to delete this group?");
			
			if(!$confirm)
				return;


			// delete to DB
			$.ajax({
	            type: "POST",
	            url: '{site_url}/loading/menu',
	            data: {'type':'deleteCat', 'title':$title, 'code':$code},
	            success: function (data) {
						order_count -= 1					
						if(data.length < 2){
							$('.modal-body-info').html("Cannot delete this. Please contact to admin");
							clear();
							$('#myModalInfo').modal();
						}else{
							// delete-
							if(data == 'stop'){
								alert("This category is not empty");
							}else{
								location.reload();	
							}
						}
							
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });
			
		}else{
			
			// set color default
			$sColor = $parts[3];
			setColor($sColor);
			
			// set group default
			$sGroupElement = $parts[4];
			
			setGroup ($sGroupElement);
			
			
			// for create or edit
			$('#myModalCreate').modal();
		}	
		 
	})

	note_count = 1

	$('.manageNote').click(function(){
		$value = $(this).attr('ref');
		$parts = $value.split("::");
		
		$title = $parts[0];
		$code = $parts[1];
		$kind = $parts[2];

		$stuff = $parts[3];
		$order = $parts[4];
		
		$('input[name=note_order]').val( $parts[4] );
		
		// clear title
		$('#modal-create').html( $kind.toUpperCase() );		
		
		$('input[name=note_title]').val( $title );
		$('input[name=note_code]').val( $code );
		$('textarea[name=note_stuff]').val( $stuff );
		
		if( $parts[2].toLowerCase() == 'delete' ){			
			$confirm = confirm("Would you like to delete this Stuff List?");
			
			if(!$confirm)
				return;

			// delete to DB
			$.ajax({
	            type: "POST",
	            url: '{site_url}/loading/menu',
	            data: {'type':'deleteNote', 'code':$code, 'title':$title},
	            success: function (data) {
						note_count -= 1
					
						if(data.length < 2){
							$('.modal-body-info').html("Cannot delete this. Please contact to admin");
							clear();
							$('#myModalInfo').modal();
						}else{
							// delete							
							location.reload();								
						}
							
	            },
	            error: function (err) {
					// alert(err)
	            }
	        });
			
		}else{
									
			// for create or edit
			$('#modal-create-note').html("Edit Note List");
			$('#myModalCreateNote').modal();
		}
		
		 
	})
	
	window.data_saves = function(){
		
		
		<?php if(count($menu_list) > 0): ?> 
		// list category
			$data = data_save
			// $('#itemList').html("<h2>Loading...</h2>")		
			$.ajax({
				type: "POST",
				url: '{site_url}/loading/menu',
				data: {'type':'itemList', 'data':$data},
				success: function (data) {
						$('#itemList').html(data)
						
				},
				error: function (err) {
					alert("fail")
				}
			});		
		<?php endif; ?>	
	}

	data_save = ''
	window.saveDataOffline = function(){		
        sessionStorage.setItem('item_list_save', data_save );
		data_save = sessionStorage.getItem('item_list_save');		
    }

    window.getDataOffline = function(){
        if( sessionStorage.getItem('item_list_save') ){
            data_save = sessionStorage.getItem('item_list_save');
			if(data_save.length > 2){				
				data_saves()
			}	
        }        
    }
	
	getDataOffline()	

	// show item list of special category
	$('.showItemList').click(function(){		
		$data = $(this).attr('ref');
		data_save = $data
		saveDataOffline()
		// list category
		
		$('#itemList').html("<h2>Loading...</h2>")
		
		$.ajax({
            type: "POST",
            url: '{site_url}/loading/menu',
            data: {'type':'itemList', 'data':$data},
            success: function (data) {
					$('#itemList').html(data)
            },
            error: function (err) {

				 alert("fail")
            }
        });		
	});


	
	// select change
	$('#category_color').change(function(){
		$color = $(this).val();
		$(this).css("background-color", $color);
	})
	
	// select group change
	
	$('#closeButton1').click(function(){
			$('#category_color').parent().next().html('');
	});
	
	function clear(){
		$('#closeButton1').click(function(){
			$('#category_color').parent().next().html('');
		});
		
	}

	$('#menuTableList').DataTable();
	
	// hide fullscreen button
	$('#touching').parent().hide();

	// for group catelory or note
	$("#group_list span").on("click", function(){
		//$("#group_list span").removeClass("bolder");
		if( !$(this).hasClass("bolder") ){
			if($(this).text()=="Note List"){
				localStorage.setItem("checkNote", "yes");
			}else{				
				localStorage.setItem("checkNote", "no");
			}
			
			$(this).siblings().removeClass("bolder");
			$(this).addClass("bolder");
			
			$("#createCat, #createNote, #noteList, #menuID, #itemList").toggle();
		}else{
			localStorage.setItem("checkNote", "no");
		}		
	})

	if( localStorage.getItem("checkNote")=="yes" ){
		$("#note_tag").click();
	}

</script>
<script src="{assets}js/slidebars.js"></script>
<script src="{assets}js/scriptbars.js"></script>