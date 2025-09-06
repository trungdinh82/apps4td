<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cashier2 extends MY_Controller {

	function Home()
	{
		parent::MY_Controller();
        	
		$this->data['title_page'] = 'Cashier Page';
	}
	 
	public function index()
	{
		$this->data['table_name_list'] = $this->gettingConfig();	
			
		$this->data['cahsier_name']  = $this->_getCookie();	
		$this->data['add_script'] = 'functions/cashier';
		$this->data['user'] = $this->_getCookie('username');	

		$this->data['kitchen_print'] = 'display:none;';
		
		if($this->gettingConfig("kitchen_print")){
			$this->data['kitchen_print'] = '';
		}
		
		$this->_display('cashier2');
	}
	
	public function closeday(){
		$this->data['content'] =  	"<div style='padding:15px;' align='center'>All orders are closed. Thank you and have a nice time</div>".
									"<div align='center' style='font-size:1.2em;color:red;'><a href='".$this->data['site_url']."/cashier'>Go Back</a></div>";
		$this->_display('only1');
	}
}
