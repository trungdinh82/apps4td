<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Getip extends MY_Controller {

	/*function Getip()
	
			parent::MY_Controller();

			$this->data['title_page'] = 'Home Page';
		}*/

	public function index()
	{
		// create categories for menu	
		//$this->load->helper("xml");
		//echo get_client_ip();
		echo $this->input->ip_address();
	}
}
