<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sidemenu extends MY_Controller {

	public function index()
	{
		// create categories for menu	
		//$this->load->helper("xml");
		//echo get_client_ip();
		$this->parser->parse( "sidemenu", $this->data );
	}
}
