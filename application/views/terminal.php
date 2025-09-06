<style>
	.percent{height: 120px;width: 350px;margin:2px;}
	.inner{padding-top:28px;font-size: 2.2em;}
	.amount{font-size: 2.4em; font-weight: bolder;}
	.custom_button{height: 50px;width: 710px;padding-top: 10px;font-size: 1.5em;margin-bottom: 2px;}
</style>

<div style="text-align:center;margin-top:100px;">
	
	<div id="layer1" class="layer">
		<h1 style="color: red;">Welcome to Payment Page</h1>
		<h2 style="font-weight: 300;">Please wait for next action</h2>
	</div>

	<div id="layer2" class="layer">
		<div>
			<div style="font-size: 1.8em;">Select tip</div>
			<div class="amount">$<span id="amount"></span></div>
		</div>
		<?php
			for ($i = 0; $i < count($percent); $i++) {
				if( ($i) % 2 == 0 ) echo "<br>";
				echo "	<div class='percent btn btn-primary'>
							<div class='inner'>{$percent[$i]}%</div>
							<div class='tip' title='$percent[$i]'></div>
						</div>";
			}

			
		?>

			<br><div class='custom_button btn btn-primary'>Custom</div>
			<br><div class='custom_button '>
					<input type="number" max="10"/>
					<span>
						<div class='btn btn-primary'>Submit</div>
					</span>
					
				</div>
			<br><div class='custom_button btn btn-primary' onclick="skipTip()">Skip</div>
	</div>

	<div id="layer3" class="layer">
		
	</div>


<!-- Modal -->
	<div class="modal fade" id="myModal" role="dialog">
	    <div class="modal-dialog modal-lg" id="common-modal">
	    
	      <!-- Modal content-->
	      <div class="modal-content">
	        <div class="modal-header">
	          <button type="button" class="close" data-dismiss="modal">&times;</button>
	          <h4 class="modal-title">Information</h4>
	        </div>
	        <div class="modal-body modal-body1"></div>
	        <div class="modal-footer">
				<span id="extra_button"></span>
	        	<button type="button" class="btn btn-default" id="submitCommonModal" style="display: none;">Submit</button>
	          	<button type="button" class="btn btn-default" id="closeButton" data-dismiss="modal">Close</button>
	        </div>
	      </div>
	      
	    </div>
	  </div>
<!-- END MODAL -->

<script>	
	$(".layer").hide();
	$("#layer1").show();

	$layer_1 = false;

	model_on = false;

	one_on = false;

	const cleanData = () => {
		$.ajax({
				type: "POST",
				url:  "{site_url}terminal/cleanDataStuff",
				data: {} ,
				success: function (data) {
					console.log("Clean")
				},
				error: function (err) {
					console.log("Cannot get Amount " + err);
				}
		})		
	}

	cleanData();

	setInterval( function() {
		checkAmount();

		// load amount
		if($layer_1) return;

		$.ajax({
				type: "POST",
				url:  "{site_url}terminal/getData",
				data: {'kind': "getAmount", 'type':'amount_order' },
				success: function (data) {
					data = data.trim();
					if( data.trim().length < 1 ) return;
					
					amount = parseFloat(data);

					$(".layer").hide();
					$("#layer2").show()
					$("#amount").html( data )

					// get
					$(".tip").each( function(index){
						percent = parseInt( $(this).attr("title") );
						$(this).html( "($" + (percent * amount / 100).toFixed(2) +")"  )
					})

					$layer_1 = true;
				},
				error: function (err) {
					console.log("Cannot get Amount " + err);
				}
		});
	}, 1000 );

	window.checkAmount = function() {
		$.ajax({
				type: "POST",
				url:  "{site_url}terminal/getData",
				data: {'kind': "getAmount", 'type':'amount_order' },
				success: function (data) {
					data = data.trim();
					if( data.trim().length < 1 ) {
						$("#layer1").show();
						$("#layer2").hide()
						$layer_1 = false;
						//$("#amount").html( data )
						$("#closeButton").click();	
					} 
					
				},
				error: function (err) {
					console.log("Cannot get Amount " + err);
				}	
			});		
	}

	// tip click
	$(".percent").click( function() {
		tip = $(this).find(".tip").html().slice(2);
		tip = parseFloat(tip);

		amount = parseFloat($("#amount").html())
				
		// call sale
		terminalJSON("sale", "", (amount * 100).toFixed(0), (tip * 100).toFixed(0));
	} )

	const skipTip = () => {
		amount = parseFloat($("#amount").html())
		// call sale
		terminalJSON("sale", "", (amount * 100).toFixed(0), 0 );
	}
	
	window.terminalJSON = function(type, invoice ="", amount = 0, tip = 0){
		model_on = true;
		displayModal("Wait","<img src='{assets}images/processing.gif' width=550px/>");

		open('POST',  "{site_url}loading/terminal_json", {"type": type, "invoice": invoice, 'amount': amount, 'tip': tip} , '_blank');	
		

	
	};

	setInterval(() => {

		if(!$layer_1) return;
		console.log("start\n" + !model_on + one_on)
		if( !model_on || one_on) return

		$.ajax({
				type: "POST",
				url:  "{site_url}terminal/getData",
				data: {'kind': "terminal" },
				success: function (data) {
					console.log(7777777+" " + data)
					// one_on = true;
					switch( data ) {
						case 'fail':
							changeModal("Issue happened","<h2>Transaction is fail. Please try again</h2>");
							break;

						case 'trans_done':
							model_on =false;
							$("#closeButton").click();	
							break;
					}
				},
				error: function (err) {
					console.log("Check Terminal " + err);
				}
		});

		
	}, 1000);

	window.open = function(verb, url, data, target) {
	  var form = document.createElement("form");
	  form.action = url;
	  form.method = verb;
	  form.target = target || "_self";
	  if (data) {
	    for (var key in data) {
	      var input = document.createElement("textarea");
	      input.name = key;
	      input.value = typeof data[key] === "object" ? JSON.stringify(data[key]) : data[key];
	      form.appendChild(input);
	    }
	  }
	  form.style.display = 'none';
	  document.body.appendChild(form);
	  form.submit();
	};

	window.changeModal = function( $title, $content){
		changeModalTitle($title);
		changeModalBody($content);
	};

	window.displayModal = function( $title, $content){
		changeModalTitle($title);
		changeModalBody($content);
		$("#myModal").modal();
	};

	window.changeModalTitle = function($title){
		$(".modal-title").html( $title );
	}

	window.changeModalBody = function($content){
		$(".modal-body1").html( $content );
	};
	
	

</script>