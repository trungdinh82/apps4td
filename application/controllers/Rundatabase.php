<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rundatabase extends MY_Controller {

	/*function Run()
		{
			parent::MY_Controller();
	        	
			\$this->data['title_page'] = 'Run';
		}*/
	 
	public function index($file_name = "")
	{
		// create categories for menu	
		$this->load->helper("xml");
		create_price_file( $file_name );
		
		echo "Done";
	}
}
