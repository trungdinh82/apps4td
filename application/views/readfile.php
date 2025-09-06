<div style="display:none;" id="top_config">
	<textarea style="width:450px;height:450px" id="file_content">{file_content}</textarea>
	
	<br>
	<button id="submit">Save</button>
</div>
<script>
	
	var answer = prompt("Please input password");
	$.post( '{site_url}/configs/password', { pass: answer},function(data){
			if(!data)
				window.location.assign("{site_url}/readfile");
			else
				$("#top_config").show();	
	});	

	$('#submit').click(function(){
		var file_content = $('#file_content').val();
		$.ajax({
	            type: "POST",
	            url: '{site_url}/readfile/index/savefile',
	            data: {'file_content':file_content},
	            success: function (html) {
	            		alert(html)
	            },
	            error: function (err) {
					// alert(err)
				
	            }
			});
		
		});
	
</script>