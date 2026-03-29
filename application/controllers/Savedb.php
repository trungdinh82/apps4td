<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Savedb extends MY_Controller
{

	function Savedb()
	{
		parent::MY_Controller();
        	
		$this->data['title_page'] = 'Update DB';
		$CI =& get_instance();
		$CI->load->database();
	}
	 
    public function index()
	{
		//for delete
		if(strpos($this->_getCookie(),'dinh')){
			$super = true;
		}else{
			$super = false;
		}
		
	// save order table
		
		$this->my_model->set_table('orders');	        
	    $orderList = $this->my_model->getall(null,null,null);
		
		if( count($orderList) > 0){
			$field_array = array( 'ID', 'TYPE', 'NUMBER', 'WAITER', 'PACKAGE', 'TIMEDAY', 'CASHIER', 'CREDIT', 'CASH', 'TOTAL_NO_TAX', 'TAX', 'REFUND', 'REFUND_NOTE', 'NOTE', 'TIP_CASH', 'TIP_CREDIT', 'TIP_DETAILS');
			$content = '';
			
			
			foreach( $orderList as $row ){
				foreach($field_array as $field){
					$content.= $row->$field;
					if($field == 'NOTE'){
						$content .= "\n";
					}else{
						$content .= ":::";
					}
				}		
			}
			
			file_put_contents($this->data['backup_order_file'], $content);
		}

	// save items table
		
		$this->my_model->set_table('items');	        
	    // $itemList = $this->my_model->getall(null,null,null);
		$itemList = $this->my_model->query("select * from items");
		
		if( count($itemList->result()) > 0){		
			foreach ($itemList->result() as $row)
			{
				$field_array = array( 'ID','ORDER_ID','TIME_NUMBER','QUANTITY','QUANTITY_PAID','CREDIT','CASH','CODE','NAME','PRICE','DISCOUNT_PERCENT','DISCOUNT_QUANTITY','TIMEDATE');
				$content = '';
							
					foreach($field_array as $field){
						$content.= $row->$field;
						if($field == 'TIMEDATE'){
							$content .= "\n";
						}else{
							$content .= ":::";
						}
					}		
				
				
				
			}
			file_put_contents($this->data['backup_item_file'], $content);
		}
		
		echo 'done';	    
	    
	}

}