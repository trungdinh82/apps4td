<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends MY_Controller {

	/*function Payment()
		{
			parent::MY_Controller();
	        	
			\$this->data['title_page'] = 'Payment Page';
		}*/
	 
	public function index()
	{
							
		$this->_display('payment');
	}
}
