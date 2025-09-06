<html>
	<style>
		body{margin:0px;padding:0px;}
		table td{font-size:13px;}
	</style>
	<body>
		<div <?php //if($restaurant_info) echo 'style="margin-top: 10px;margin-bottom: 15px;"'; ?>>
		<div align="center" style="padding-top:10px;font-size:13px;">
				<?php if( $show_printer ):?>
					{restaurant_info}<br>
				<?php endif;?>
				{content}
				
			</div>
		</div>
		
		
		<script>
			
			<?php if( $show_printer ):?>
			
			window.print();
			setInterval(function(){	window.close(); },2000);
			<?php endif;?>

			
		</script>
		
	</body>
</html>


