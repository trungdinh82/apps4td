<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slideshow extends MY_Controller {

	 
	public function index()
	{
		// read directory
		$this->load->helper('directory');
		$image_list = directory_map( "./assets/images/projects/slideshow" );
		
		$list_image_submit = array();
		foreach($image_list as $key=>$value){
			//if($key>3) continue;
			$title = explode(".", $value);
			$title = $title[0];	
			$list_image_submit[$key] = array("MAINPATH"=>$this->data['assets']."images/projects/slideshow/","TITLE"=>$title, "PATH"=>$value);
			
		}
		$this->data['list_image_submit'] = $list_image_submit;
					
		$this->_display('slideshow');
	}
	
}
