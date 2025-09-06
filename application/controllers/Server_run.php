<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Server_run extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
			
			$this->data['title_page'] = 'Server Page';

	}
	 
	public function index()
	{
		
		$this->data['categories'] = $this->getCategoryList(true);		
		// read price.xml
		
		date_default_timezone_set("America/Chicago");	
		
		$hour_minute = date('Gi')+0; 
		
		$day = date('N');
		if( $day == 6 || $day == 7 )
			$dinner_time = 1000;
		else{
			$dinner_time = 1500;
		}
		
	// for old version
		$food_list = $this->gettingConfig("food_note");
		$food_list = explode(",", $food_list);
		
		foreach ($food_list as $value) {
			$value = trim($value);
		}
		$this->data["food_list"] = $food_list;

		$this->data['table_name_list'] = $this->gettingConfig();
		$this->data['waiter_alert'] = $this->gettingConfig("waiter_alert");
		$this->data['counting_turn'] = $this->gettingConfig("counting_turn");

		$this->data['counting_turn'] = $this->gettingConfig("counting_turn");
		$this->data['submenu'] = strlen($this->gettingConfig("submenu")) > 3?true:false;
		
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
		
		$root = $this->openXml( $this->data['xml_path'].$file_name );
		
		$multitags = "";
		foreach($root->children() as $item ){
			$multitags.= "'".$item['name']."',";
		}
		$multitags = substr($multitags, 0,-1);
		
		$this->data['multitags'] = $multitags;

		$this->data['root_xml'] = $root;
		
		// get item price change
		$price_change_item_list = $this->openXml( $this->data['xml_path'].$file_change_item_price );
		
		$item_change_list = "{";
		
		foreach($price_change_item_list->children() as $item_order){
			$item_change_list.= '"'.$item_order['code'].'":'.(floatval($item_order['price'])).',';
		}
		
		$item_change_list = substr($item_change_list,0,-1);
		$this->data["item_change_list"] = $item_change_list.'}';
		
		/*
		// get name of waiter
		$username = '';
		$member_xml = simplexml_load_file( $this->data['xml_path'].'member.xml' ) or die("Error: Cannot create object");
		foreach( $member_xml->children() as $member){
			if( strcmp( $this->_getCookie('username'), $member['user'] )==0 ){
				$username = ucwords($member['name']);
				break;
			}
		}
		*/
		
		if( strlen($this->_getCookie('username')) <2 ){
			redirect('login');
		}
		
		
		$this->data['waiter_name'] = $this->_getCookie('username');
		$this->data['togo_list_name'] = $this->getTogoNameList();
		
		$this->data["username"] = $this->_getCookie('username');
		
		// get info from note stuff
		$note_info = $this->openXML( $this->data['xml_note'] );
		$note_array = array();

		if($note_info && strlen( $note_info ) > 100 ){
			foreach($note_info->children() as $note){		
				$temp = strval($note->stuff);		
				$temp = str_replace('$', '', $temp);

				$temp_array = explode("\n",$temp);
				$sub_note_array = array();

				if( count($temp_array) > 5 ){
					foreach($temp_array as $record ){

						$temp2_array = explode(':', trim($record));
						
						$price = 0;
						if( count($temp2_array) > 1 ){
							$price = $temp2_array[1];
						}
						$sub_note_array[] = array("name"=>trim($temp2_array[0]), "price"=> number_format($price,2) );
					}
				}
				
				$note_array[] = array( "code"=> strval($note->code), "title"=>ucfirst(strval($note->title)),  "stuff"=> $sub_note_array );
			}
		}
		// get note list
		$this->data["note_list"] = $note_array;
		$this->data['note_json'] = json_encode($note_array);

		// get subMenu
		$this->data["extra_sub_list"] = $this->getSubMenu();
	
		// get restaurant info
		$this->data['restaurant_info'] = $this->gettingConfig("printer_message");
		
		$this->_display('server_run');
	}

	public function createXML()
	{
		$this->load->helper("xml");	
		create_price_file();	
	}
}
