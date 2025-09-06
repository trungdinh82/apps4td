<html>
<head>

<script src="{assets}js/jquery.min.js"></script>
<script src="{assets}js/jquery-ui.js"></script>
<script src="{assets}js/jquery.print.min.js"></script>
<style>
	.title{width:400px;height:50px;font-size:1.3em;}
	.price{width:100px;height:50px;font-size:1.3em;}

	button{font-size:1.3em;margin:5px;}
	#person_get, #person_pay, #tax {width:300px;height:50px;font-size:1.3em;}
</style>

</head>
<body style="padding:50px;">

<button id="create_more">Create More</button>
<button id="submit">Submit</button>
<hr>
<input placeholder="From Person" id="person_get"/>
<input placeholder="To Person" id="person_pay"/>
<input placeholder="tax" id="tax" value="0" />

<div>

<div style="padding:15px;" id="body"></div>

</div>

<div id="copy" style="display:none;">
	<input placeholder="Title" class="title"/>&nbsp;&nbsp;&nbsp;	
	<input placeholder="$" class="price"/><br>
</div>

<hr>
<div style="display:none;">
    <div id="printBill">
        <div align="center"><b>INVOICE</b></div>
        <hr>
        <div>INVOICE DATE: <span id="invoice_date" style="font-weight:bolder"><?php echo date("m-d-Y H:i:s")?></span></div>
		<div>Bill from: <span id="bill_from" style="font-weight:bolder"></span></div>
        <div>Bill to: <span id="bill_to" style="font-weight:bolder"></span></div>
		<hr>
        <div id="printBody"></div>
    </div>
</div>


<script>

	array_val = []

	$("#create_more").on("click", function(){
		var content = $("#copy").html()
		$("#body").append(content)
	})

	$("#submit").on("click", function(){
		array_val = []

		$("#bill_from").html( $("#person_get").val().toUpperCase() )
		$("#bill_to").html( $("#person_pay").val().toUpperCase() )

		even = ""
		odd = ""
		$("#body input").each(function(index, value){
			if(index%2==0){
				even = $(this).val()				
			}else{
				odd = $(this).val()	
			}

			if( even.length > 0 && odd.length > 0 ){
				
				array_val.push({"title": even, "price": odd})
				even = ""
				odd = ""
			}
		})

		instantPrint()
	})

	window.instantPrint = function() {
		var n = array_val.length
		var subTotal = 0.0
		var tax = parseFloat($("#tax").val())
		
		var table = "<table style='width:99%'>";

		for (var i = 0; i < n; i++) {
			
			table += "<tr><td style='width:80%'>" + array_val[i].title + "</td><td style='text-align:right'>$" + array_val[i].price +
				"</td></tr>";

			subTotal += parseFloat(array_val[i].price);
			if( i!= n-1 ){
				table += "<tr><td colspan=2>&nbsp;</td></tr>";
			}
			
		}
		table += "<tr><td colspan=2><hr></td></tr>";
		table += "<tr><td >Sub Total</td><td style='text-align:right'>$" + subTotal
			.toFixed(2) + "</td></tr>";

		table += "<tr><td >Tax</td><td style='text-align:right'>$" + (subTotal * tax)
			.toFixed(2) + "</td></tr>";

		var total = subTotal * (1 + tax);

		table += "<tr><td >Total</td><td style='text-align:right'>$" + (total).toFixed(
			2) + "</td></tr>";

		table += "</table>";

		$("#printBody").html(table);

		$("#printBill").print();
		
	}

</script>

</body>
</html>