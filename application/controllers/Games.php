<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Games extends MY_Controller {
	 
	public function index()
	{
		
		$this->_display('game');
	}
	
}
