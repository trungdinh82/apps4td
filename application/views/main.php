<style>
	.tableImage{margin:5px 20px 5px 20px;float:left;text-align:center;padding-left:80px;padding-top:50px;}
	.common3{font-size:1.3em;margin:10px;}
</style>	

<div align="center" class="common2"><h1 style="font-weight: bolder">Management</h1></div>

<div align="right" style="margin-right:200px;">
	<a href="{site_url}login/logout"><image src="{assets}images/section/logout.jpg" width="40" height="40" title="LogOut" style="margin-right: 10px;"/>
		<br><b class="common2 common3">Logout</b>
	</a>
</div>

<div>
	<a href="{site_url}waiter"><div class="tableImage""><image src="{assets}images/section/waiter.jpg" class="img-circle"  width="160" height="130"/>
	<br><b class="common2 common3">Waiter</b></div>
	</a>
	
	<a href="{site_url}kitchen">
	<div class="tableImage" ><image src="{assets}images/section/chief.jpg" class="img-circle"  width="160" height="130"/>
	<br><b class="common2 common3">Kitchen</b></div>
	</a>
	
	<a href="{site_url}cashier">
	<div class="tableImage" ><image src="{assets}images/section/cashier.jpg" class="img-circle"  width="160" height="130"/>
	<br><b class="common2 common3">Cashier</b></div>
	</a>
	
	<? if($super):?>
	<a href="{site_url}manager/waiterlist">
	<div class="tableImage" ><image src="{assets}images/section/user.jpg" class="img-circle"  width="160" height="130"/>
	<br><b class="common2 common3">User</b></div>
	</a>
	<?endif;?>
	
	<?php if($timecheck):?>
	<a href="{site_url}manager/employee">
	<div class="tableImage" ><image src="{assets}images/section/employee.jpg" class="img-circle"  width="160" height="130"/>
	<br><b class="common2 common3">Employees</b></div>
	</a>
	<?php endif;?>
	
	
	<a href="{site_url}setting">
	<div class="tableImage" ><image src="{assets}images/section/manager.jpg" class="img-circle"  width="160" height="130"/>
	<br><b class="common2 common3">Setting</b></div>
	</a>
	
	<a href="{site_url}manager/report">
  <div class="tableImage" ><image src="{assets}images/section/report.jpg" class="img-circle"  width="160" height="130"/>
  <br><b class="common2 common3">Report</b></div>
  </a>

  <a href="{site_url}chart">
  <div class="tableImage" ><image src="{assets}images/section/chart.png" class="img-circle"  width="160" height="130"/>
  <br><b class="common2 common3">Report</b></div>
  </a>
  
  <a href="{site_url}slideshow"  target="_blank">
  <div class="tableImage" ><image src="{assets}images/section/slideshow.jpg" class="img-circle"  width="160" height="130"/>
  <br><b class="common2 common3">Slide Show</b></div>
  </a>
  
  <a href="{site_url}menu"  target="_blank">
  <div class="tableImage" ><image src="{assets}images/section/menu.jpg" class="img-circle"  width="160" height="130"/>
  <br><b class="common2 common3">Menu</b></div>
  </a>

  <a href="{site_url}manager/tablelist"  target="_blank">
  <div class="tableImage" ><image src="{assets}images/section/table.jpg" class="img-circle"  width="160" height="130"/>
  <br><b class="common2 common3">Table</b></div>
  </a>

</div>