<!DOCTYPE html>
<html lang="en">
  <head>
    {header}
    
    
    <style>
    	#grad {
		  -webkit-box-shadow: 5px 6px 12px -4px rgba(0,0,0,0.75);
-moz-box-shadow: 5px 6px 12px -4px rgba(0,0,0,0.75);
box-shadow: 5px 6px 12px -4px rgba(0,0,0,0.75);
		}
    	
    	#top, #bottom, #left, #right {
			background: red;
			}
			#left, #right {
				position: fixed;
				top: 0; bottom: 0;
				width: 5px;
				}
				#left { left: 0; }
				#right { right: 0; }
				
			#top, #bottom {
				position: fixed;
				left: 0; right: 0;
				height: 5px;
				}
				#top { top: 0; }
				#bottom { bottom: 0; }
				
		@media 
		
		/* Fairly small screens including iphones */
		only screen and (max-width: 500px),
		
		/* iPads */
		only screen and (min-device-width: 768px) and (max-device-width: 1024px) 
		
		{
			#top, #bottom, #left, #right { display: none; }
		}
    	
    </style>
  </head>
  <body style="background-color: #f9f5f5;border:2px;">
  	<div class="container-fluid"> 
  			<div style="padding-left:17px;">{body}</div>
			<span id="sidemenuId">{sidemenu}</span>
	</div> 
  </body>
</html>