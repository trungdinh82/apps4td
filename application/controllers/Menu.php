<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends MY_Controller {

	function Home()
	{
		parent::MY_Controller();
        	
		$this->data['title_page'] = 'Menu';
	}
	 
	public function index()
	{
		$file = $this->data['xml_category'];

		$root = $this->openXML( $file );
		
		$menu_list = array();
		
		foreach( $root->children() as $orders){			
			$menu_list["{$orders->code}"] = array('order'=> intval($orders->order), 'title'=>strval($orders->title), 'color'=>strval($orders->color), 'group'=>strval($orders->group), 'stuff_list'=>strval($orders->stuff_list) );
		}	

		$this->data["menu_list"] = $menu_list;
// print_r($menu_list);exit;
		// for note list

		$file = $this->data['xml_note'];

		$root = $this->openXML( $file );
		
		$note_list = array();
		
		foreach( $root->children() as $orders){						
			$note_list["{$orders->code}"] = array('order'=> intval($orders->order), 'title'=>strval($orders->title), 'stuff'=>strval($orders->stuff) );
		}	

		$this->data["note_list"] = $note_list;
		
		$this->data["groupList"] = $this->getKichenGroup();
					
		$this->_display('menu');
	
	}
}
