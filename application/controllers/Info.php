<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Info extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
        	
		$this->data['title_page'] = 'Information';
		$CI =& get_instance();
		$CI->load->database();	
	
	}
	
	public function index()
	{
		$this->my_model->set_table( "restaurant_configs" );
		
		if (isset($_POST['submit'])) {						
		    $this->my_model->insert($_POST["GR"]);			
		}

		$record_list = $this->my_model->getall( null, null , null, 0, NULL, NULL, true, NULL, NULL, "ID", $type='asc' );
				
		
		$aTextare = array();
		$aCheckbox = array();
		
		$count_textarea = 0;
		$count_checkbox = 0;
		
		$array_list = array();
		$count = 0;
		
		$skip_array = array('pw');
		
		if( $record_list ){          
			foreach($record_list as $key=>$record){
				if( in_array($record['CODE'], $skip_array))
					continue;

				switch( $record['TYPE'] ):
					case "textarea":
							$aTextare[$count_textarea]["name"] = $record['CODE'];
							$aTextare[$count_textarea]["value"] = $record['VALUE'];
							$aTextare[$count_textarea]["title"] = $record['TITLE'];
							$count_textarea++;
						break;
						
					case "checkbox":
							if($record['VALUE'] == "true")
								$aCheckbox[$count_checkbox]["value"] = "checked";
							else
								$aCheckbox[$count_checkbox]["value"] = "";
							
							$aCheckbox[$count_checkbox]["name"] = $record['CODE'];
							$aCheckbox[$count_checkbox]["title"] = $record['TITLE'];
							$count_checkbox++;
						break;
					
				endswitch;	
			}
		
		}

		$this->data['aTextare'] = $aTextare;
		$this->data['aCheckbox'] = $aCheckbox;
				
		$this->_display('info');
	}
	
	
}
























