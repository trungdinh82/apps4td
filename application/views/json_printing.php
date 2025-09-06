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
			
			// alert(json_data)
			// open('POST', "http://localhost:15500", { "printKey":{json_data}} );
			open('POST', "http://localhost:15500", { "printKey":{json_data}} );
			// console.log(`{json_data}`)
			
			setTimeout(function(){	window.close(); },100);
			
		</script>
	</body>
</html>


