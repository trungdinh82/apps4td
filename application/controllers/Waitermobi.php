<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Waitermobi extends MY_Controller {

	/*function Waiter()
		{
			parent::__construct();
	        	------------------------------------------
			\$this->data['title_page'] = 'Home Page';
		}*/
	 
	public function index()
	{
		// for homepage
		$file = $this->data['xml_info'];
		$root = $this->openXml( $file );
		
		$table_list = "";
		foreach($root->config[0]->children() as $element){
			
			if( $element->title == "Table List Plan"){
				$table_list = $element->value;
				break;
			}
		}
		$this->data['table_list'] = $table_list;
		// end homepage
		
		
		$this->data['categories'] = $this->getCategoryList();
		
		// read price.xml
		
		date_default_timezone_set("America/Chicago");	
		
		$hour_minute = date('Gi')+0; 
		
		$day = date('N');
		if( $day == 6 || $day == 7 )
			$dinner_time = 1000;
		else{
			$dinner_time = 1500;
		}
		
		$food_list = $this->gettingConfig("food_note");
		$food_list = explode(",", $food_list);
		
		foreach ($food_list as $value) {
			$value = trim($value);
		}
		$this->data["food_list"] = $food_list;

		$this->data['table_name_list'] = $this->gettingConfig();
		$this->data['waiter_alert'] = $this->gettingConfig("waiter_alert");
		$this->data['counting_turn'] = $this->gettingConfig("counting_turn");
		
		$this->data['eating_time'] = "lunch";
		
		if( $hour_minute >= $dinner_time ){
			$file_name = "price_dinner.xml";
			$file_change_item_price = "price_lunch.xml";
			$this->data['eating_time'] = "dinner";
		}else{
			$file_name = "price_lunch.xml";
			$file_change_item_price = "price_dinner.xml";
		}
		
		//$file_name = 'price.xml';
		
		$root = simplexml_load_file( $this->data['xml_path'].$file_name ) or die("Error: Cannot create object");
		
		$multitags = "";
		foreach($root->children() as $item ){
			$multitags.= "'".$item['name']."',";
		}
		$multitags = substr($multitags, 0,-1);
		
		$this->data['multitags'] = $multitags;

		//print_r($multitags);
		
		$this->data['root_xml'] = $root;
		
		// get item price change
		$price_change_item_list = simplexml_load_file( $this->data['xml_path'].$file_change_item_price ) or die("Error: Cannot create object");
		
		$item_change_list = "{";
		
		foreach($price_change_item_list->children() as $item_order){
			$item_change_list.= '"'.$item_order['code'].'":'.(floatval($item_order['price'])).',';
		}
		
		$item_change_list = substr($item_change_list,0,-1);
		$this->data["item_change_list"] = $item_change_list.'}';
		
		$this->data['ipad_menu_dropdown'] = ($this->gettingConfig("ipad_menu_dropdown"))?1:2;
		
		$this->data['togo_list_name'] = $this->getTogoNameList();
		
		// check delivery
		$this->data['delivery_option'] = $this->gettingConfig("delivery");
		
		$this->data['barcode_config'] = $this->gettingConfig("barcode");
		
		$this->data['waiter_nick_list'] = $this->getMemberList(true);
		
		$this->data['kitchen_show'] = $this->gettingConfig("kitchen_print");
		$this->_display('waiter_normal_mobi');
	}

	public function createXML()
	{
		$this->load->helper("xml");	
		create_price_file();	
	}
}
