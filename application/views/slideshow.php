<link rel="stylesheet" href="{assets}projects/slideshow/supersized.css" type="text/css" media="screen" />
<script type="text/javascript" src="{assets}projects/slideshow/supersized.3.1.3.min.js"></script>

<script type="text/javascript">  
	
	jQuery(function($){
		$.supersized({
		
			//Functionality
			slideshow               :   1,		//Slideshow on/off
			autoplay				:	1,		//Slideshow starts playing automatically
			start_slide             :   0,		//Start slide (0 is random)
			random					: 	1,		//Randomize slide order (Ignores start slide)
			slide_interval          :   25000,	//Length between transitions
			transition              :   6, 		//0-None, 1-Fade, 2-Slide Top, 3-Slide Right, 4-Slide Bottom, 5-Slide Left, 6-Carousel Right, 7-Carousel Left
			transition_speed		:	17000,	//Speed of transition
			new_window				:	1,		//Image links open in new window/tab
			pause_hover             :   0,		//Pause slideshow on hover
			keyboard_nav            :   1,		//Keyboard navigation on/off
			performance				:	1,		//0-Normal, 1-Hybrid speed/quality, 2-Optimizes image quality, 3-Optimizes transition speed // (Only works for Firefox/IE, not Webkit)
			image_protect			:	1,		//Disables image dragging and right click with Javascript
			image_path				:	'{assets}projects/slideshow/', //Default image path

			//Size & Position
			min_width		        :   0,		//Min width allowed (in pixels)
			min_height		        :   0,		//Min height allowed (in pixels)
			vertical_center         :   1,		//Vertically center background
			horizontal_center       :   1,		//Horizontally center background
			fit_portrait         	:   1,		//Portrait images will not exceed browser height
			fit_landscape			:   0,		//Landscape images will not exceed browser width
			
			//Components
			navigation              :   1,		//Slideshow controls on/off
			thumbnail_navigation    :   1,		//Thumbnail navigation
			slide_counter           :   1,		//Display slide numbers
			slide_captions          :   1,		//Slide caption (Pull from "title" in slides array)
			slides 					:  	[		//Slideshow Images
			
												<?php if($list_image_submit):?>
												{list_image_submit}
												  {image : '{MAINPATH}{PATH}', title : '{TITLE}', url : 'javascript:void(0)'},  
												{/list_image_submit}				  		
												<?php endif;?>
										]
										
		}); 
    });
    
    $('#touching').hide();
	
</script>

<style type="text/css">

	/*Demo Styles*/
	p{ padding:0 30px 30px 30px; color:#fff; font:11pt "Helvetica Neue", "Helvetica", Arial, sans-serif; text-shadow: #000 0px 1px 0px; line-height:200%; }
		p a{ font-size:10pt; text-decoration:none; outline: none; color:#ddd; background:#222; border-top:1px solid #333; padding:5px 8px; -moz-border-radius:3px; -webkit-border-radius:3px; border-radius:3px; -moz-box-shadow: 0px 1px 1px #000; -webkit-box-shadow: 0px 1px 1px #000; box-shadow: 0px 1px 1px #000; }
			p a:hover{ background-color:#427cb4; border-color:#5c94cb; color:#fff; }
	h3{ padding:30px 30px 20px 30px; }
	
	#content{ position:absolute; top:20px; left:20px; background:#111; background:rgba(0,0,0,0.65); width:320px; text-align:left; height: 160px;}
	.stamp{ float: right; margin: 15px 30px 0 0;}
	
</style>



<!--div id="content" style="font-size:1em;color:#ffffff">
<div align="center">
	<h3 >Pho 4 Star 
		<div style="padding-top:10px;">830 NW Loop 410 #101</div> 
	</h3>
</div>
</div-->

<!--Thumbnail Navigation-->
<div id="prevthumb"></div> <div id="nextthumb"></div>

<!--Control Bar-->
<div id="controls-wrapper" style="margin: 30px;">
<div id="controls" style="margin-bottom: 20px;">

	<!--Slide counter-->
	<!--div id="slidecounter">
		<span class="slidenumber"></span>/<span class="totalslides"></span>
	</div-->
				
	<!--Slide captions displayed here-->
	<div id="slidecaption" align="center" style="font-size:5em;padding-left:0em;position: absolute;left: -10px;top: -500px;"></div>
	<!--Navigation-->
	<!--div id="navigation">
		<img id="prevslide" src="{assets}projects/slideshow/back_dull.png"/>
		<img id="pauseplay" src="{assets}projects/slideshow/pause_dull.png"/>
		<img id="nextslide" src="{assets}projects/slideshow/forward_dull.png"/>
	</div-->
	
	<!--Logo in bar-->
	
	
</div>
</div>