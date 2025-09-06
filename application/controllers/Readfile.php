<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Readfile extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
			
		$this->data['title_page'] = 'Read file';
			
	}
		 
	public function index($file_name = "")
	{
		$path = "./assets/";
		switch($file_name):
			case 'data':
				$file_name = "temp_xml";
				break;
			
			case 'info':
				$file_name = "info";
				break;
			
			case 'member':
				$file_name = "member";
				break;
			
			case 'dinner_price':
				$file_name = "price_dinner";
				break;		
			
			case 'lunch_price':
				$file_name = "price_lunch";
				break;
				
			case 'last_order':
				$file_name = "last_order";
				break;	
				
			case 'savefile':
					$file_content = $this->input->post('file_content');
					$search = array("<b>", "</b>", "<br>");
					$replace = array("&lt;b&gt;", "&lt;/b&gt;","&lt;br&gt;");
					$this->_getCookie('readFile');
					file_put_contents( $this->_getCookie('readFile') , str_replace($search, $replace, $file_content) );
					echo 'saved';
				return;
				break;
			default:
				redirect();
				break;
		endswitch;
		
		$tag = "xml";
		if( $file_name == 'last_order' )
			$tag = "txt";	
		
		$path = "./assets/xml/{$this->data['subdomain']}/{$file_name}.{$tag}";
		
		$this->_setCookie('readFile', $path);
		
		$this->data['file_content'] = file_get_contents($path);
						
		$this->_display('readfile');
	}
	
}









