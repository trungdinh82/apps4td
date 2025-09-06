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
		<tr class="code<?=$row[0]?>">
			<td><?=$row[3]?></td>
			<td><?=$row[1]?></td>			
			<td><?=$row[0]?></td>			
			<td class="convert_price"><?=$row[2]?></td>
			
			<td>
				<a href="javascript:deleteItem('<?=$row[0]?>')">
					<img src="<?=$image?>delete.jpg" style="height:25px;"> </a>&nbsp;&nbsp; 
				<a href="javascript:
				
				editItem( '<?=$row[0]?>', '<?=$row[1]?>', '<?=$row[2]?>', '<?=$row[3]?>')">
					<img src="<?=$image?>edit.jpg" style="height:25px"></a>

					&nbsp;&nbsp; 
				<a href="javascript:
				
				editItem( '<?=$row[0]?>', '<?=$row[1]?>', '<?=$row[2]?>', '<?=$row[3]?>')">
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
					      <span style="width:150px;">Order:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					      <input type="number" min=1 name="order" id="orderItem" class=" td_require" style="width:50px;"/><span style="color:red"></span>
					    </label><br>
					    
						<label>
					      <span style="width:150px;">Code:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					      <input type="text" name="code" id="codeItem" class=" td_require" style="width:50px;"><span style="color:red;"></span>
						</label> <br>

						<label>
					      <span style="width:150px;">Name:</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					      <input type="text" name="name" id="nameItem" class="td_require"><span style="color:red"></span>
					    </label><br>
					    
						
						<label>
							<span style="width:150px;">Sub Item</span> &nbsp;&nbsp;&nbsp;&nbsp;
							<input type="text" placeholder="Title" name="title_price" id="sub_item_title" class="price_check" style="width:140px;" min=0><span style="color:red"></span>
							&nbsp;&nbsp;$<input type="number" placeholder="Price" id="sub_item_price" name="price" class="price_check" style="width:80px;" min=0><span style="color:red"></span>&nbsp;
							<button id="create_sub">Create</button>
						</label>

						<div>
							<hr>
							<div style="font-size:1.2em;font-weight:bolder;">Sub List</div>
							<div id="sub_item_list"></div>

							<br clear="both"/>
						</div>

						

						
						
						<input type="hidden" id="hiddenItem" >
						
						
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



	window.deleteItem = function(code){
		$check = confirm("Do you want to delete this Item?");
		if($check){
			$.ajax({
	            type: "POST",
	            url: '<?=site_url()?>/loading/menu',
	            data: {'type':'deleteMenuItem_sub', 'code':code},
	            success: function (data) {
	            	$(".code"+code).hide(500);
	            },
	            error: function (err) {
					// alert(err)
				
	            }
			});
		}
		
	};
	
	window.priceConvert = function(price){
		console.log(price)
		priceConvert(price, "")
	}

	window.priceConvert = function(price, type){		
		let return_val = "";
		let price_tmp;
		if(price.length > 2){
			price_tmp = "{" + price +"}"
			let price_obj = JSON.parse(price_tmp);
			for(const item in title){
				if( type == "button" ){
					return_val += "<div style='padding-top:5px;'><button>"+ title + ": $"+ price_obj[title]+"</button> &nbsp; <a class='btn btn-danger'>Delete</a></div>"
				}else{
					return_val += "<div style='padding-top:5px;'><b>"+ title + "</b>: $"+ price_obj[title]+"</div>"
				}
			}
		}
			
		return return_val
	}

	item_order = 1;
	window.editItem = function(code, name, price, order ){
		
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
		
		// split price		
		itemListContent = priceConvert(price,"button");
		
		$order = $('#orderItem').val(order);
		$('#nameItem').val(name);
		// $('#price').val(price);

		
		$('#myModalItem').modal();
	};

	$("#create_sub").on("click", function(){
		let title = ($("#sub_item_title").val()).trim();
		
		let price = ($("#sub_item_price").val()).trim();

		if( title.length < 1 || price.length < 1  ){
			alert("Title / Price can't be empty")
			if( title.length < 1 ){
				$("#sub_item_title").focus()
			}else{
				$("#sub_item_price").focus()
			}
		}else{
			createButton(title, price)
			$("#sub_item_title, #sub_item_price").val("")
		}
	})

	var itemListContent = "";
	var itemListPrice = "";

	window.createButton = function(name, price){
		itemListContent += "<div style='padding-top:5px;'><button>"+ name + ": $"+ price+"</button> &nbsp; <a class='btn btn-danger'>Delete</a></div>"
		itemListPrice += name + ":" + price + ","
		$("#sub_item_list").html( itemListContent )
	}
	
	$('#submit_confirm').click(function(){
		$order = $('#orderItem').val();
		$name = $('#nameItem').val();
		$code = ($('#codeItem').val()).toUpperCase();
		$price = itemListPrice;

		$kind = $('#hiddenItem').val();
		
		$('.td_require').each(function(){
			
			if($(this).val().length < 1){
				$(this).next().text(' Invalid');		
			}else{
				$(this).next().text('');
			}
		});
		
		if( $kind == "new" ){
			// create note
			
			$.ajax({
	            type: "POST",
	            url: '<?=site_url()?>/loading/menu',
	            data: {'type':'createMenuItem_sub', 'order': $order, 'name':$name, 'code':$code, 'price':$price, 'catCode': '<?=$catCode?>'},
	            success: function (data) {
					
	            	if(data.length > 5){						
						item_order++;
						alert($code + " existed. Please create different one")						
	            		
	            	}else{
	            		console.log(data)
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
	            data: {'type':'editMenuItem_sub', 'order': $order, 'name':$name, 'code':$code, 'price':$price, 'catCode': '<?=$catCode?>'},
	            success: function (data) {
	            	 if(data=='1'){
						location.reload();
	            	 }
					 
					// console.log(456)
	            },
	            error: function (err) {
					// alert(err)
					// console.log(123)
				
	            }
			});
		}
		
	});
	
	$('#itemTableList').DataTable();
	
	validateTable('#myModalItem');

	setTimeout(() => {
		$(".convert_price").each(function(){	
			// console.log( $(this).val() )		
			// console.log(priceConvert( $(this).val() ))
			// $(this).html ( )
		})
	}, 3000);

</script>	
