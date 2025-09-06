<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Homepage extends MY_Controller {
 
	public function index( $mobi = "")
	{
		// reset plan
		$reset_floor_plan = "reset_plan";
		
		$file = $this->data['xml_info'];
		$root = $this->openXml( $file );
		
		$table_list = "";

		if( $mobi == "mobi" ){
			$name = "table_list";
		}else{
			$name = "table_plan";		
		}

		$table_list_temp = "";
		foreach($root->config[0]->children() as $element){			
			if($element['name'] == "table_list"){
				$table_list_temp = $element->value;
			}

			if( $element['name'] == $name ){
				$table_list = $element->value;
			}
		}
		
		if( $mobi == $reset_floor_plan || strlen($table_list) < 10 ){
			echo 4;
			$table_list_temp = explode(",",$table_list_temp);
			$table_string = [];

			$i = 0;
			$j = 0;
			foreach($table_list_temp as $key=> $table) {
				
				$j = $key % 7;

				if( $key%7 == 0 ) $i += 3;
				
				$table_string[] = '{"table_name": '.$table.' ,"chair_number": 4,"table_style":"1","left": '.( 250 + $j * 150   ).' ,"top": '.( 50 * $i).'}';
			}
			$table_string = join(",", $table_string);
			$table_list = "[". $table_string . "]";		
			
			//save to file
			foreach($root->config[0]->children() as $element){						
				if($element['name'] == "table_plan"){
					$element->value = $table_list;
					$root->asXML ($file);
					break;
				}
			}
		}

		$table_list_array = json_decode($table_list, true);

		if( $mobi == "mobi" )
			// $table_list = explode(",", $table_list);
			$table_list = "[".$table_list."]";

		$this->data['table_list'] = $table_list;
				
		if( strcmp($this->getSession(), $this->data['userTest'])==0 ){
			$this->data["permit"] = true;
		}else{
			$this->data["permit"] = false;
		}

		$this->data['cashier_name']  = $this->_getCookie();

		$list_of_table = $this->gettingConfig("table_list");
		$this->data["list_of_table"] = $list_of_table;

		$this->data["user_permission"] = ($this->gettingConfig("user_permission"))?1:2;
		$this->data["cashier_homepage_permission"] = ($this->gettingConfig("cashier_homepage_permission"))?1:2;
		

		switch( $mobi ):
			case "mobi":
					$this->_display('homepage_mobi');
				break;

			case "plan2":
					$this->_display('homepage_extend');
				break;	
				
			case "model":
					$this->_display('homepage_model');
				break;		

			default:
				$this->_display('homepage');
		endswitch;
			
	}
	
	public function save_table() {
		$name = $this->input->post('name');
		$value = $this->input->post('value');
		
		$file = $this->data['xml_info'];
		$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		foreach($root->config[0]->children() as $element){
			if( $name ==  $element['name']) {
				$element->value = $value;
				$root->asXml( $file );	
				break;
			}
		}
	}
}
