
<div data-role="page" id="main">
	
	<a href="#" id="opendialog" data-role="button">Open Dialog</a>

<!--NOTE: blankContent is set to TRUE, and the content goes IN the div. -->
<div id="inlinecontent" style="display:none" 
  data-options='{"mode":"blank","headerText":"Yo","headerClose":true,"blankContent":true}'>

    <ul data-role='listview'><li>Some</li><li>List</li><li>Items</li></ul>
    <a rel='close' data-role='button' href='#'>Close</a>
</div>
	
	<div data-role="header"><a class="checkout ui-btn-icon-right ui-icon-carat-r" href="#">Home Page</a>
	<h1>Menu</h1>
	<a class="checkout checkoutMain" href="#checkout">Checkout</a></div>
	
	<div data-role="content">
		<ul data-filter="true" data-filter-placeholder="Search..." data-inset="true" data-role="listview">
			
			<?php
				if( $categories && is_array($categories)){
					
					foreach( $categories as $key=>$value ){?>
						
						<li><a href="#<?=$key?>"><?=$value?></a></li>	
					<?php }
				}	
			?>
		</ul>
	</div>
</div>


<!-- SUB category -->
<?php

	if( $categories && is_array($categories)):		
		foreach( $categories as $key=>$value ): ?>
			
			<div class="item" data-role="page" id="<?=$key?>">
				<div data-role="header"><a href="#main">Back</a>
					<h1><?=$value?></h1>
					<a class="checkout" href="#checkout">CheckOut</a>
				</div>
			
				<?php if( is_array($sub_category[$key])):	?>
					 <div data-role="content">
						<ul data-filter="true" data-filter-placeholder="Search..." data-inset="true" data-role="listview">
						
				<?php	foreach( $sub_category[$key] as $itemKey=>$itemValue ): ?>
							<li><a href="#" ref="<?=$itemKey?>"><?=$itemValue?></a></li>
				<?php endforeach ?>		
					</ul>
				</div>
			</div>
					
				<?php 
				endif;
		endforeach;
	endif;	
?>


<!-- END SUB category -->


<div data-role="page" id="checkout">
	<div data-role="header"><a href="#main">Back</a>
		<h1>CheckOut -Click item to delete</h1>
		<a class="done" href="#done">Done</a>
	</div>

	<div class="ui-content" data-role="content" id="checkout_content">&nbsp;</div>

	<div data-role="footer">
		<h1>Click item to delete itself </h1>
	</div>
</div>


<script>
	$(document).delegate('#opendialog', 'click', function() {
  // NOTE: The selector is the hidden DIV element.
  $('#inlinecontent').simpledialog2();
})
	var cart_key = [];
	var cart_value = [];
	var cartLength = 0;
	
	
	$( document ).ready(function() {
		
		// add item
		$(".item li a").click(function(){
			//val = $(this).attr("ref");
			//addItem(attribute);
			$('#inlinecontent').simpledialog2();
		})
		
		// show list item
		$(".checkout").click(function(){
			showCart("checkout_content");
		})
		
	});
	
	function deleteItem( name ){
		
		var reCount = 0;
		var i = 0;
		var deleted = 1;
		var reArray = new Array();
		
		for( ; i<count; i++){
			if( (arrayList[i] == name) && (deleted == 1) ){
				deleted = 2;
				continue;
			}
			reArray[reCount++] = arrayList[i];
		}
		
		arrayList = reArray;
		count--;
		
		$(".checkoutMain").click();
	}
	
	function showCart(idShow){
		str = "";

		for(i=0; i<cartLength; i++){
			str += 	cart_key[i]+": "+cart_value[i]+"<br>";		
		}
		
		$("#"+idShow).html(str);
	}
	
	function addItem(item){
		i = 0;
		for(; i<cartLength; i++){
			if( cart_key[i] == item ){
				cart_value[i] += 1;
				break;
			}
		}
		
		if(i == cartLength){
			cartLength = cart_key.push(item);
			cart_value[i] = 1;
		}
	}
	
</script></body>