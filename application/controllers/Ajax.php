<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ajax extends MY_Controller {

	function Ajax()
	{
		parent::MY_Controller();
			
		$this->data['title_page'] = 'Ajax Page';
		
		$CI =& get_instance();
		$CI->load->database();
	}
	 
	public function index()
	{
		
		//$this->_display('login');
	}
	
}
