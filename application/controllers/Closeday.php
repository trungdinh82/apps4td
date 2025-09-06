<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Closeday extends MY_Controller {

	/*function Closeday()
		{
			parent::MY_Controller();
	        	
			\$this->data['title_page'] = 'Close Page';
		}*/
	 
	public function index()
	{
							
		$this->_display('cashier');
	}
	
	public function check(){
		// save payment file 
		$root = simplexml_load_file( $this->data['xml_file'] ) or die("Error: Cannot create object");
		
		$orders = $root->order;
		$count = count($orders);
		
		$j = 0;
		$data = FALSE;

		for ($i = 0; $i < $count; $i++) {
		    if ($orders[$j]['type'] != $this->data['kind_of_page']['payment']) {
		        unset($orders[$j]);
		        $j = $j - 1;
				$data = TRUE;
		    }
		    $j = $j + 1;
		}
	
                
                
		if($data)
			$root->asXml( $this->data['data_path'].time().'.pay.xml'  );
		
		// save to unpay file
		
		$root = simplexml_load_file( $this->data['xml_file'] ) or die("Error: Cannot create object");
		
		$orders = $root->order;
		$count = count($orders);
		
                
		$j = 0;
		$data_unpay = FALSE;
		for ($i = 0; $i < $count; $i++) {
		    if ($orders[$j]['type'] == $this->data['kind_of_page']['payment']) {
		        unset($orders[$j]);
		        $j = $j - 1;
				$data_unpay = TRUE;
		    }
		    $j = $j + 1;
		}

		if($data_unpay)
			$root->asXml( $this->data['data_path'].time().'.unpay.xml'  );
		
		// create new file
		$string = '<?xml version="1.0" encoding="UTF-8"?><Orders> </Orders>';
		file_put_contents( $this->data['xml_file'] , $string);
		// echo "<a href='".site_url('manage')."'>Back to Manage</a>";
		redirect('manage');	
	}
}









