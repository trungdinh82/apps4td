<div id="side_menu">
<!--link href="{assets}css/sidemenu/font-awesome.css" rel="stylesheet"-->
<!--
https://kit.fontawesome.com/553d2bcced.js
https://fontawesome.com/icons?d=gallery

-->
<link rel="stylesheet" type="text/css" href="{assets}css/sidemenu/iconmenu.css" />
<script src="{assets}js/jquery.min.js"></script>
<script src="{assets}js/sidemenu/fontsome.js"></script>

<script src="{assets}js/sidemenu/iconmenu.js">

    /***********************************************
    * DD Icon Menu- (c) Dynamic Drive DHTML code library (www.dynamicdrive.com)
    * This notice MUST stay intact for legal use
    * Visit Dynamic Drive at http://www.dynamicdrive.com/ for this script and 100s more
    ***********************************************/

</script>

<script>

    ddiconmenu.docinit({ // initialize an Icon Menu
        menuid:'myiconmenu', //main menu ID
        easing:"easeInOutCirc",
        dur:500 //<--no comma after last setting
    })

</script>


    <!-- Main Icon Menu -->

    <ul id="myiconmenu" class="iconmenu">
		<li><a class="fas fa-list-ul" href="#" rel="csslibrary"></a></li>
		<li><a class="fas fa-user" href="#" rel="ddcontentarea"></a></li>		
		<li><a class="fas fa-headphones" href="#" rel="[title]" title="Tech Support: <br>(210) 789.1156"></a></li>
		<li><a class="fas fa-person-booth" href="#" rel="sidemenu_entry_section"></a></li>
	</ul>

	<!- CSS Library sub menu -->

	<div id="csslibrary" class="iconsubmenu dropdownmenu">
		<ul class="ulmenu">						
			<?php if($is_manager): ?>
				<li><a href="#" rel="webtools">Manager</a></li>            
			<?php endif; ?>

			<li><a href="{site_url}waitermain">Server (Simple page)</a></li>
			<li><a href="{site_url}waitermain/extend">Server Extend</a></li>
			<?php if($homepage_permit): ?>
				<li><a href="{site_url}homepage">Home Page</a></li>
			<?php endif; ?>
			<li><a href="{site_url}homepage/index/plan2">Home Page Extend</a></li>
			<li><a href="{site_url}homepage/index/model">Home Page Design</a></li>

			
			<li><a href="{site_url}waitermain/mobi">Server Mobi</a></li>
            <li><a href="{site_url}server">Server Full Page</a></li>			
			<li><a href="{site_url}server_run_desk">Server Desk</a></li>
			<li><a href="{site_url}server_db">Server DB</a></li>

			<?php if($is_manager): ?>
				<li><a href="{site_url}kitchen">Kitchen</a></li>
			<?php endif; ?>
			
            <li><a href="{site_url}cashier">Cashier</a></li>
				
            <!-- <li><a href="{site_url}timecheck">Time Check</a></li>			 -->
			<li><a href="javascript:location.reload()">Refesh</a></li>
            <li><a href="{site_url}login/logout">Logout</a></li>
		</ul>
	</div>

	<!- General Content sub menu -->

	<div id="ddcontentarea" class="iconsubmenu mixedcontent">
        <p style="margin:5px 0 10px 0"><b>If you have any question <br>Please contact me with information below:</b></p>

			<ul>
				<li><a href="#" class="fas fa-headphones">&nbsp;(210) 789.1156</a></li>
                <li><a href="#" ><a href="https://www.facebook.com/trung.dinh.524/" class="fab fa-facebook">&nbsp;facebook</a></li>				
                <li><a href="#" ><a href="mailto:trungdinh.info@gmail.com?subject=From... ">&nbsp;trungdinh.info@gmail.com</a></li>				
				
			</ul>
		

        <!--
		<div class="column">
			<ul>
				<li><a href="#">DHTML Scripts</a></li>
				<li><a href="#">What's New</a></li>
				<li><a href="#">Revised</a></li>
			</ul>
		</div>
		<div class="column">
			<ul>
				<li><a href="#" rel="csslibrary">CSS Library</a></li>
				<li><a href="#">DHTML Forums</a></li>
				<li><a href="#" rel="webtools">Web Tools</a></li>
			</ul>
		</div-->
	</div>

	<!- Web Tools sub menu -->

	<div id="webtools" class="iconsubmenu dropdownmenu">
		<ul class="ulmenu">
			<li><a href="{site_url}manager/waiterlist">User List</a></li>
			<!-- <li><a href="{site_url}manager/employee">Employee</a></li> -->
			<li><a href="{site_url}manager/report">Report</a></li>
			<li><a href="{site_url}menu">Menu</a></li>
			<li><a href="{site_url}chart">Chart</a></li>			
		</ul>
    </div>	

	<div id="sidemenu_entry_section" class="iconsubmenu mixedcontent"></div>
    
    </script> 

    <!--script src="https://kit.fontawesome.com/553d2bcced.js" crossorigin="anonymous"></script>
    <i class="fas fa-user"></i-->
    
    <script>
        href = window.location.href
        var pos = href.indexOf("login")
        
		if( pos+5 == href.length ){
			$("#side_menu").hide()
        }
    </script>

    </div>    