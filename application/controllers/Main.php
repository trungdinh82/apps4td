<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends MY_Controller {

	/*function Main()
		{
			parent::MY_Controller();
	        	
			\$this->data['title_page'] = 'manager Page';
		}*/
	 
	public function index()
	{
			
		// $file = $this->data['xml_file'];		
		// $root = simplexml_load_file( $file ) or die("Error: Cannot create object");
			
		
		
		
		$this->_display('main');
	}
	
	
}
























