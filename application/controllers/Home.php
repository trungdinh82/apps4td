<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {

	function Home()
	{
		parent::MY_Controller();
        	
		$this->data['title_page'] = 'Home Page';
	}
	 
	public function index()
	{			
		$this->data['categories'] = array(
				"appertizer" 	=> "Appetizers",															
				"noodle_soup" 	=> "Phở - Noodle Soup",
				"vermicelli" 	=> "Rice Vermicelli",											
				"rice"			=> "Rice Plate",				
				"sag_noodle"	=> "Vietnamese Sag Noddle", 				
				"drunken_noodle"=> "Drunken Noodle", 				
				"padthai"		=> "Pad Thai Noodle", 				
				"cryspy_noodle"	=> "Crispy Noodle",				
				"healthy"		=> "Healthy Choice",				
				"hotpot"		=> "Hot Pot", 				
				"drink"			=> "Drinks" 
		);
		
		// read price.xml
		$root = simplexml_load_file( $this->data['xml_path']."price.xml" ) or die("Error: Cannot create object");
		
		$this->data['root_xml'] = $root;
		
		$this->_display('home');
	}

	public function createXML()
	{
		$this->load->helper("xml");	
		create_price_file();	
	}
}
