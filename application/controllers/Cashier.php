<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cashier extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
			
		$this->data['title_page'] = 'Cashier Page';
			
	}
	 
	public function index($extra_view="")
	{	
		$this->data['server_link'] = $this->gettingConfig("server_page");
		$this->data['table_name_list'] = $this->gettingConfig();	
			
		$this->data['cahsier_name']  = $this->_getCookie();	
		$this->data['add_script'] = 'functions/cashier';
		$this->data['user'] = $this->_getCookie('username');	

		$this->data['kitchen_print'] = 'display:none;';
		
		if($this->gettingConfig("kitchen_print")){
			$this->data['kitchen_print'] = '';
		}
		
		$this->data['barcode_config'] = $this->gettingConfig("barcode");
		
		$this->data['restaurant_info'] = $this->gettingConfig("printer_message");
		$this->data["username"] = $this->_getCookie('username');
		
		$this->data['more_service'] = array();
		if($this->getMoreService()){
			$this->data['more_service'] = $this->getMoreService();
		}
		
		$this->data['showCashierPrint'] = $this->gettingConfig("showCashierPrint");
		
		switch( $extra_view ){
			case "new":
					$this->data['action_list'] = array( 
								"add_on"      => "Add <br>On",
								"change_table"=> "Change <br>Table",
								"print_order" => "Print <br>Order",
								"fast_payment"=> "Fast <br>Payment",
							);
					if( $this->data['subdomain'] == "restaurant" ){
						$this->data['action_list']["print_kitchen"] = "Print <br>Kitchen";
					}	

					$this->_display('cashier_new');
				break;

			case "testing":
					$this->_display('cashier_testing');
				break;

			default:
					$this->_display('cashier');
				break;
		}
		
	}
	
	public function closeday(){
		$this->data['content'] =  	"<div style='padding:15px;' align='center'>All orders are closed. Thank you and have a nice time</div>".
									"<div align='center' style='font-size:1.2em;color:red;'><a href='".$this->data['site_url']."/cashier'>Go Back</a></div>";
		$this->_display('only1');
	}
}
