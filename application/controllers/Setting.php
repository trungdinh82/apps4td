<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends MY_Controller {

	public function index()
	{
		$file = $this->data['xml_info'];
		$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		
		$aTextare = array();
		$aCheckbox = array();
		
		$count_textarea = 0;
		$count_checkbox = 0;
		
		$array_list = array();
		$count = 0;
		
		$skip_array = array('pw');

		$listShow = array(
				"retaurant_name",
				"printer_message",
				"printer_extra",
				"tip_percent",
				"special_day",
				"note_list"
			
			);


		foreach($root->config[0]->children() as $element){
			if( in_array($element['name'], $skip_array))
				continue;

			if( !in_array($element['name'], $listShow))
				continue;	
			
			switch( $element['type'] ):
				case "textarea":
						$aTextare[$count_textarea]["name"] = $element['name'];
						$aTextare[$count_textarea]["value"] = $element->value;
						$aTextare[$count_textarea]["title"] = $element->title;
						$count_textarea++;
					break;
					
				case "checkbox":
						if($element->value == "true")
							$aCheckbox[$count_checkbox]["value"] = "checked";
						else
							$aCheckbox[$count_checkbox]["value"] = "";
						
						$aCheckbox[$count_checkbox]["name"] = $element['name'];
						$aCheckbox[$count_checkbox]["title"] = $element->title;
						$count_checkbox++;
					break;
				
			endswitch;
		}

		$this->data['aTextare'] = $aTextare;
		$this->data['aCheckbox'] = $aCheckbox;
		
		$this->_display('setting');
	}
	
	
	
	public function password(){
		$answer = intVal($this->input->post('answer'));
		$number = intVal($this->input->post('number'));
		
		if( $answer ==  ($number+101) )
			echo "correct";
		else
			echo "no";
	}
	
	public function loading(){
		$name = $this->input->post('name');
		$value = $this->input->post('value');
		
		$file = $this->data['xml_info'];
		$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		foreach($root->config[0]->children() as $element){
			if( $name ==  $element['name']){
				$element->value = $value;
				$root->asXml( $file );	
				break;
			}	
		}	
		
	}
}
