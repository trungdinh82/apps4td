<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Download extends MY_Controller {

	function Download()
	{
			parent::MY_Controller();
	        	
			$this->data['title_page'] = 'Download Page';
			
			$CI =& get_instance();
			$CI->load->database();
	}
	 
	public function index()
	{
		
		$this->my_model->set_table('orders');
		
		
	}
	
}
