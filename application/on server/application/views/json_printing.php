<html>
	<body>
		<script>
			window.open = function(verb, url, data, target) {
			  var form = document.createElement("form");
			  form.action = url;
			  form.method = verb;
			  form.target = target || "_self";
			  form.name = "mywindow";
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
			//alert(datas)
			
			//datas = ''
			//alert('{json_data}');
			//open('POST', "http://localhost:15500", { "printKey":"printerName--Epson___shrimp tost--no hanh___com bo-- ___canh heo-- ___canh cho--kho qua"});
			open('POST', "http://localhost:21085", { "printKey":{json_data}} );
			
			setTimeout(function(){	window.close(); },100);
			
		</script>
	</body>
</html>


