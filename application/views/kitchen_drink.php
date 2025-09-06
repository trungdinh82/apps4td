<audio id="player" controls="controls" autoplay="autoplay" hidden>
  <source id="mp3_src" src="" type="audio/mp3" />
</audio>


<style>
	tr {cursor:hand;cursor:pointer;}
	temp_but {margin-bottom:5px;}
	
	.frame_border{border: 4px solid black;border-radius: 15px;border-style:double}
	
</style>

<span class="pull-left" style="font-weight: bolder;">
	<div style="color:red;font-size:3.5em;">Drinks</div>
</span>

<span class="pull-right">
	<a href="javascript:stop_alert()" class="no_sound"><img src="{assets}images/nosound.jpg" style="width:60px;"/></a>
	&nbsp;&nbsp;
	
	<a href="javascript:void(0)" class="turnOnAlert">
		<img src="{assets}images/soundOff.png" style="height:60px;"/>
	</a>
	
	<a href="javascript:void(0)" class="turnOffAlert">
		<img src="{assets}images/soundOn.png" style="height:60px;"/>
	</a>
	
	&nbsp;&nbsp;

	<a href="{site_url}kitchen" class="btn btn-success" role="button">Refesh</a>
	<?php if($is_manager):?>
		&nbsp;&nbsp;
		<a href="{site_url}main" class="btn btn-warning" role="button">Manager</a>
		&nbsp;&nbsp;
	<?php endif;?>
	<!--button type="button" class="btn btn-primary" id="trig" >Testing Sound</button-->

	<a href="{site_url}login/logout" class="btn btn-success" role="button">Log Out</a>
</span>
<br clear="both"/>
<div style="height:10px;"></div>

<div id="loading_page" style="float:left;width:83%;"></div>
<div style="float:right;width:15%;border-style: dotted;border-radius: 15px;" align="center">
	<h3><font style="color:red;">Done Order</font> </h3><div style="margin-bottom:10px;">( Click an order in this box to review it on left side )</div>
	<div id="table_done_list"></div>
</div>

<br clear="both"/>
<!---------------------------End of Kitchen Page------------------------>

<script>

site_url = "{site_url}";
assets = "{assets}";

var speech_list = {speech_list};

$(function(){
	$.getScript( assets + "js/functions/kitchen_drink_js.js", function( data, textStatus, jqxhr ) {
		// success			
	});
});

</script>
