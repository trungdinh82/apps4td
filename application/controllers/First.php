<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class First extends MY_Controller {

	/*function First()
		{
			parent::MY_Controller();
	        	
			\$this->data['title_page'] = 'Home Page';
		}*/

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	 
	 
	public function index()
	{
		// create categories for menu	
			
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
		
		
		$this->data['sub_category'] = array(
		
					"appertizer" =>	array(
										"A01" => "Cream Cheese Puffs", 
										"A02" => "Vegetable Spring Rolls",
										"A03" => "Vietnamese Spring Rolls",
										"A04" => "Large Vietnamese Spring Rolls",
										"A05" => "Summer Rolls",
										"A06" => "Edamade",
										"A07" => "Shrimp Tempura"
								),
			
					"noodle_soup" =>  
									array(
											"P01" => "Vegetable",
											"P02" => "Tofu",
											"P03" => "Chicken",
											"P04" => "Steak",
											"P05" => "Meatballs",
											"P06" => "Fat Brisket",
											"P07" => "Tendon" 
									),
		
					"vermicelli" => array(),
					"rice" => array(),								
					"sag_noodle" => array(),
					"drunken_noodle" => array(),
					"padthai" => array(),
					"cryspy_noodle" => array(),
					"healthy" => array(),
					"hotpot" => array(),
					"drink" => array()
	
		);			
							
		$this->_displayMobile('first');
	}
}
