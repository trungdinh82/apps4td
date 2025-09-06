<div>
	<div style="float:left">
		<h2><u>Items of <b>{cateName}</b></u></h2>
	</div>
	<div style="float:right;margin-top:15px;">
		<a href="javascript:editItem('','','','','')">
			<img src="<?=$image?>add.png" style="height:35px;">
		</a>
	</div>
	<span clear="both"></span>
</div>
<table class="table itemTableList table-striped table-bordered" id="itemTableList" data-page-length="10">
	<thead>
		<tr>
			<th>#</th>
			<th>Name</th>
			<th>Code</th>
			<th style="text-align:center">Price</th>			
			<th>Tools</th>
		</tr>
	</thead>
	<tbody>

<?php
	foreach($itemList as $key=>$row): ?>
		<tr class="code<?=$row[3]?>">
			<td><?=$row[4]?></td>
			<td><?=substr($row[0],0,50)?></td>
			<td><?=$row[3]?></td>
			
			<td>
			<?php
				if($row[5]=='true'){
					$string_temp = '';
					$sub_size = count($submenu); 
					foreach($submenu as $key=>$name){
						$string_temp .= '<b>'.ucfirst($name).'</b>: $'.$row[$key+1+5];
						if( $key +1 != $sub_size ){
							$string_temp .= " &nbsp;-&nbsp; ";
						}
					}
					echo $string_temp;		
				}else{
					echo "<b>Lunch:</b> $".$row[1]." &nbsp;-&nbsp;  <b>Dinner:</b> $".$row[2];
				}
			?>
			</td>		
			<td>
				<a href="javascript:deleteItem('<?=$row[3]?>')">
					<img src="<?=$image?>delete.jpg" style="height:25px;"> </a>&nbsp;&nbsp; 
				<a href="javascript:
				
				editItem( '<?=$row[0]?>', '<?=$row[3]?>', '<?=$row[1]?>', '<?=$row[2]?>', '<?=$row[4]?>', '<?=$row[5]?>'
					<?php
						$count = count($row);
						if($count > 6)
							for($i = 6; $i < $count; $i++){
								if( strlen($row[$i]) < 1 )
									echo ", '' ";
								else
									echo ", '".$row[$i]."'";
							}
						
					?>
				
				)">
					<img src="<?=$image?>edit.jpg" style="height:25px"></a>

					&nbsp;&nbsp; 
				<a href="javascript:
				
				editItem( '<?=$row[0]?>', '<?=$row[3]?>__copy', '<?=$row[1]?>', '<?=$row[2]?>', '<?=$row[4]?>', '<?=$row[5]?>'
					<?php
						$count = count($row);
						if($count > 6)
							for($i = 6; $i < $count; $i++){
								if( strlen($row[$i]) < 1 )
									echo ", '' ";
								else
									echo ", '".$row[$i]."'";
							}
						
					?>
				
				)">
					<img src="<?=$image?>copy.jpg" style="height:25px"></a>
			</td>
												
		</tr>
	<?php endforeach;?>
</table>	


<!-- Modal -->
  <div class="modal fade" id="myModalItem" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title modal-title1"><h3 id="modal_title">Item</h3><br><hr></h4>
           <div class="form-group" style="padding-left: 15px;">
			    <div style="margin-top:10px;font-size: 1.3em;font-weight: bolder">
				  		<label>
					      <span style="width:150px;">Order:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					      <input type="number" min=1 name="order" id="orderItem" class=" td_require"/><span style="color:red"></span>
					    </label>
					    <label>
					      <span style="width:150px;">Name:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					      <input type="text" name="name" id="nameItem" class="td_require"><span style="color:red"></span>
					    </label>
					    <label>
					      <span style="width:150px;">Code:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					      <input type="text" name="code" id="codeItem" class=" td_require"><span style="color:red"></span>
					    </label>
						
						
						<br>
						<label style="display: <?php if( empty($submenu) || count($submenu) < 1 ){ echo "none"; }?> ">
							<span style="width:150px;">
								<input type="checkbox" id="submenuItem" />
								Sub Menu
							</span> 
					    </label>
					    <br>
						<span id="first_price">
							<label>
							  <span style="width:150px;">Lunch Price:</span> &nbsp;&nbsp;$&nbsp;&nbsp;
							  <input type="number" name="lunch" id="lunchItem" class="td_price td_require" style="width:80px;" min=0><span style="color:red"></span>
								<label>	
								<span style="margin-left:10px;">
									<input type="checkbox" id="sameForDinner" /> 
									Same for Dinner
								</span>
								</label>
								
							</label>
							<label>
							  <span style="width:150px;">Dinner Price:</span> &nbsp;$&nbsp;&nbsp;
							  <input type="number" name="dinner" id="dinnerItem" class="td_price td_require" style="width:80px;" min=0><span style="color:red"></span>
							  <input type="hidden" id="hiddenItem" >
							</label>
						</span>
						<span id="second_price"><br>
							<?php if( is_array($submenu) && count($submenu) > 0 ){
								foreach($submenu as $value){
									echo '<label>
											  <span style="width:150px;">'.ucwords( $value ).':</span> &nbsp;$&nbsp;
											  <input type="number" ref="'.$value.'" class="subItem" style="width:80px;" min=0>&nbsp;&nbsp;<span style="color:red"></span>
											  <span style="color:red"></span>
											</label>';
								}
							}?>
						</span>

						
				 </div>
				 
				 <div style="margin-top:10px;color:red" class="confirmText">&nbsp;</div>
			  </div>
        </div>
        <div class="modal-body">
          <button type="button" class="btn btn-default" id="submit_confirm" data-dismiss="modal">Submit</button>
          <button type="button" class="btn btn-default cancel_submit" data-dismiss="modal">Cancel</button>
        </div>
      </div>
      
    </div>
  </div>
<!-- END Modal-->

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
	
<script>

	window.switchMenuSub =  function(){
		if( $("#submenuItem").prop("checked") ){
			$("#first_price").hide()
			$("#second_price").show()
		}else{
			$("#first_price").show()
			$("#second_price").hide()
		}
	}

	$('#submenuItem').change(function(){
		// read only
		// subChecked()
		switchMenuSub()
	})
	
	$("#sameForDinner").change(function(){
		if( $(this).prop("checked") ){
			$('#dinnerItem').val( $('#lunchItem').val() )
		}
	})
	
	window.subChecked = function(){
		if( $('#submenuItem').prop("checked") ){
			$(".td_price").prop("disabled", true)
		}else{
			$(".td_price").prop("disabled", false)
		}
	}

	// subChecked()

	window.deleteItem = function(code){
		$check = confirm("Do you want to delete this Item?");
		if($check){
			$.ajax({
	            type: "POST",
	            url: '<?=site_url()?>/loading/menu',
	            data: {'type':'deleteMenuItem', 'code':code},
	            success: function (data) {
	            	$(".code"+code).hide(500);
	            },
	            error: function (err) {
					// alert(err)
				
	            }
			});
		}
		
	};
	
	item_order = 1;
	window.editItem = function(name, code, lunch, dinner, order, submenu 
		<?php
			if(!empty($submenu)){
				$count = 0;
				foreach($submenu as $key){
					echo ', item'.$count++;
				}
			}
		?> ){
		
		// unblock 
		if(  submenu === "true" ){
			$('#submenuItem').prop("checked", true)
		}else{
			$('#submenuItem').prop("checked", false)
		}
		
		switchMenuSub()
		
		$("#sameForDinner").prop("checked", false)
		
		if(code.length < 1){
			
			order = <?=count($itemList)?> + item_order;			

			$('#modal_title').html('Create New Item');
			$('#hiddenItem').val('new');
			$('#codeItem').val(code).attr("readonly",false)
			
			$("#orderItem").attr("readonly",false)
			
		}else{
			if( code.indexOf('__copy') > -1 ){
				order = <?=count($itemList)?> + item_order;
				string_temp = code.match(/[a-zA-Z]+/)[0]
				code = string_temp + order				

				$('#modal_title').html('Submit to Copy Item');
				$('#hiddenItem').val('new');
				$('#codeItem').val(code).attr("readonly",false)
				
				$("#orderItem").attr("readonly",false)


			}else{
				$('#modal_title').html('Edit Item');
				$('#hiddenItem').val('edit');
				$('#codeItem').val(code).attr("readonly",true);
			}

			
		}
		
		$order = $('#orderItem').val(order);
		$('#nameItem').val(name);
		$('#lunchItem').val(lunch);
		$('#dinnerItem').val(dinner);
		
		$(".subItem").each(function(index){
			$(this).val( eval('item'+index) )
		})
		
		$('#myModalItem').modal();
	};

	
	
	$('#submit_confirm').click(function(){
		$order = $('#orderItem').val();
		$name = $('#nameItem').val();
		$code = $('#codeItem').val();
		$lunch = $('#lunchItem').val();
		$dinner = $('#dinnerItem').val();
		$kind = $('#hiddenItem').val();
		$submenu = $('#submenuItem').prop("checked")
		
		$count = 0;
		$array_sub = []
		
		if( $submenu == true ){
			
			$('.subItem').each(function(){
				
				if( $(this).val().length < 1 && $count < 0){
					alert("Please input price for \"" + $(this).attr("ref").toUpperCase() + "\" Sub Menu")
					$count++
					$(this).focus()
				}else{
					$array_sub.push({subName: $(this).attr("ref"), subValue:$(this).val()})
				}
			})
		}
		
		if($count > 0)
			return false;
		
		$count = 0;
		$('.td_require').each(function(){
			
			if($(this).val().length < 1 && $submenu != true ){
				$(this).next().text(' Invalid');
				$count++;
			}else{
				$(this).next().text('');
			}
		});
		
		if($count > 0)
			return false;
		
		$array_sub = JSON.stringify($array_sub);
		
		if( $kind == "new" ){
			// create note
			
			$.ajax({
	            type: "POST",
	            url: '<?=site_url()?>/loading/menu',
	            data: {'type':'createMenuItem', 'order': $order, 'name':$name, 'code':$code,'lunch':$lunch,'dinner':$dinner, 'catCode': '<?=$catCode?>', 'submenu': $submenu, 'subList': $array_sub },
	            success: function (data) {
					
	            	if(data.length > 5){
						
						item_order++;
						alert($code + " existed. Please create different one")
						
	            		// code existed
	            		// alert(data)
	            	}else{
	            		// append new line at end of table
	            		// get old and add new row to old
						// alert(data)

		            	// $table = $('.itemTableList').html();
		            	// $table += '<tr class="code'+$code+'"><td>'+$order+'</td><td>'+$name+'</td><td>'+$code+'</td><td>$ '+$lunch+'</td><td><a href="javascript:deleteItem(\''+$code+'\')"><img src="<?=$image?>delete.jpg" style="height:25px;"> </a> &nbsp;&nbsp; <a href="javascript:editItem(\''+$name+'\',\''+$code+'\',\''+$lunch+'\',\''+$dinner+'\',\''+$order+'\')"><img src="<?=$image?>edit.jpg" style="height:25px"></a> </td></tr>';
		            	// $('.itemTableList').html($table);
						location.reload();
	            	}
	            	
	            },
	            error: function (err) {
					// alert(err)
				
	            }
			});
		}else{
			// edit
			$.ajax({
	            type: "POST",
	            url: '<?=site_url()?>/loading/menu',
	            data: {'type':'editMenuItem', 'order': $order, 'name':$name, 'code':$code,'lunch':$lunch,'dinner':$dinner, 'submenu': $submenu, 'subList': $array_sub },
	            success: function (data) {
	            	 if(data=='12'){
	            		//$(".code"+$code).html('<td>'+$order+'</td><td>'+$name+'</td><td>'+$code+'</td><td>$ '+$lunch+'</td><td>$ '+$dinner+'</td><td><a href="javascript:deleteItem(\''+$code+'\')"><img src="<?=$image?>delete.jpg" style="height:25px;"> </a> &nbsp;&nbsp; <a href="javascript:editItem(\''+$name+'\',\''+$code+'\',\''+$lunch+'\',\''+$dinner+'\',\''+$order+'\')"><img src="<?=$image?>edit.jpg" style="height:25px"></a> </td>');
						location.reload();
	            	 }
	            	//alert(data)
	            },
	            error: function (err) {
					// alert(err)
				
	            }
			});
		}
		
	});
	
	$('#itemTableList').DataTable();
	
	validateTable('#myModalItem');
</script>	
