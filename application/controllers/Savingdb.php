<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Savingdb extends MY_Controller {

	function Savingdb()
	{
		parent::MY_Controller();
        	
		$this->data['title_page'] = 'Cashier Page';
	}
	 
	public function index()
	{
		$CI =& get_instance();
		$CI->load->database();
		
		// saving orders table
		$this->my_model->set_table( $this->data['order_table'] );
		
		$str = '<?xml version="1.0" encoding="UTF-8"?>
	<Orders> ';
		
		$offset = 0;
		
		$db = $this->my_model->getall(null, null , null, $offset, 200);
		while( $db && count($db) > 0 ){
			$array = json_decode(json_encode($db), True);
			foreach( $array as $record):
				$str.= "\n\t<order";
				foreach( $record as $key=>$field ){
					$str.= " ".$key."='".$field."'";
				}
				$str.= " >";
			endforeach;
			$offset+=200;
		}
		$str.= "\n</Orders>";
		
		file_put_contents( $this->data['data_path'].'order_'.date('j-m-Y').'.xml', $str);
		/*
		// saving items table
		$this->my_model->set_table( $this->data['item_table'] );
		$db = $this->my_model->getall();
		
		$array = json_decode(json_encode($db), True);
		
		$str = '<?xml version="1.0" encoding="UTF-8"?>
<Items> ';
		foreach( $array as $record):
			$str.= "\n\t<item";
			foreach( $record as $key=>$field ){
				$str.= " ".$key."='".$field."'";
			}
			$str.= " />";
		endforeach;
		
		$str.= "\n</Items>";
		
		file_put_contents( $this->data['data_path'].'item_'.date('j-m-Y').'.xml', $str);
		*/
		echo "Done";
	}
}
