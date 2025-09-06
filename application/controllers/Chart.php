<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chart extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
        	
		$this->data['title_page'] = 'Charting';
		$CI =& get_instance();
		$CI->load->database();		
	}
	 
	public function index()
	{
		
		$this->data['togo_list_name'] = $this->getTogoNameList();
		
		$this->_display('chart');
	}
	
	public function build_in(){
		
		$name = $this->input->post('name');
		// $this->my_model->set_table( $this->data['order_table'] );
		
		switch($name):
			
			case 'compare_year':
			
					$year = $this->input->post('year');
					
					$sql_item = "SELECT MONTHNAME(FROM_UNIXTIME(TIME_NUMBER)) as DATE_TYPE, ROUND( sum( if(DISCOUNT_TYPE='percent', PRICE * DISCOUNT_PRICE/100, DISCOUNT_PRICE)),2) as TOTAL_DISCOUNT FROM `".$this->data['item_table']."` WHERE DISCOUNT_PRICE IS NOT NULL AND YEAR(FROM_UNIXTIME(TIME_NUMBER))= {$year} GROUP BY DATE_TYPE";

					$sql_order = "SELECT ID, MONTHNAME(FROM_UNIXTIME(NUMBER)) as DATE_TYPE, ROUND(SUM(TOTAL_NO_TAX),2) as TOTAL FROM ".$this->data['order_table']." WHERE TYPE='payment' AND YEAR(FROM_UNIXTIME(NUMBER))= {$year} GROUP BY DATE_TYPE ORDER BY ID";
					
					$this->do_all($sql_item, $sql_order);				
			
				break;
				
			case 'compare_oneDay':
					$fromDate = $this->input->post('startDay');
					$toDate = $this->input->post('endDate');
					$weekday = $this->input->post('weekday');
					
					$fromDate_parts = explode('-',$fromDate);
					$fromDate = $this->dateToTimeStamp($fromDate_parts[2], $fromDate_parts[1], $fromDate_parts[0]);
					
					$toDate_parts = explode('-',$toDate);
					$toDate = $this->dateToTimeStamp($toDate_parts[2], $toDate_parts[1], $toDate_parts[0], true);
					
					$sql_item = "SELECT DATE(FROM_UNIXTIME(TIME_NUMBER)) AS DATE_TYPE, ROUND( sum( if(DISCOUNT_TYPE='percent', PRICE * DISCOUNT_PRICE/100, DISCOUNT_PRICE)),2) as TOTAL_DISCOUNT FROM `".$this->data['item_table']."` WHERE DISCOUNT_PRICE IS NOT NULL AND WEEKDAY(CONCAT(YEAR(DATE(FROM_UNIXTIME(TIME_NUMBER))),'-',MONTH(DATE(FROM_UNIXTIME(TIME_NUMBER))),'-',DAY(DATE(FROM_UNIXTIME(TIME_NUMBER))))) = {$weekday} AND `TIME_NUMBER` BETWEEN '{$fromDate}' and '{$toDate}' GROUP BY DATE_TYPE";

					$sql_order = "SELECT ID, DATE(FROM_UNIXTIME(NUMBER)) AS DATE_TYPE, CONCAT(MONTHNAME(DATE(FROM_UNIXTIME(NUMBER))),' ',DAY(DATE(FROM_UNIXTIME(NUMBER))),', ',YEAR(DATE(FROM_UNIXTIME(NUMBER)))) AS DATE_TYPE2, DAY(TIMEDAY) DAY, ROUND(SUM(TOTAL_NO_TAX),2) TOTAL FROM ".$this->data['order_table']." WHERE WEEKDAY(CONCAT(YEAR(DATE(FROM_UNIXTIME(NUMBER))),'-',MONTH(DATE(FROM_UNIXTIME(NUMBER))),'-',DAY(DATE(FROM_UNIXTIME(NUMBER))))) = {$weekday} AND `NUMBER` BETWEEN '{$fromDate}' and '{$toDate}' and TYPE='payment' GROUP BY DATE_TYPE ORDER BY ID";
					
					$this->do_all($sql_item, $sql_order);
					
				break;
		
			case 'compare_day':
					$fromDate = $this->input->post('startDay');
					$toDate = $this->input->post('endDate');
					
					$fromDate_parts = explode('-',$fromDate);
					$fromDate = $this->dateToTimeStamp($fromDate_parts[2], $fromDate_parts[1], $fromDate_parts[0]);
					
					$toDate_parts = explode('-',$toDate);
					$toDate = $this->dateToTimeStamp($toDate_parts[2], $toDate_parts[1], $toDate_parts[0], true);
					
					$sql_item = "SELECT DATE(FROM_UNIXTIME(TIME_NUMBER)) AS DATE_TYPE, ROUND( sum( if(DISCOUNT_TYPE='percent', PRICE * DISCOUNT_PRICE/100, DISCOUNT_PRICE)),2) as TOTAL_DISCOUNT FROM `".$this->data['item_table']."` WHERE DISCOUNT_PRICE IS NOT NULL AND `TIME_NUMBER` BETWEEN '{$fromDate}' and '{$toDate}' GROUP BY DATE_TYPE";
		
					$sql_order = "SELECT ID, DATE(FROM_UNIXTIME(NUMBER)) AS DATE_TYPE, CONCAT(MONTHNAME(DATE(FROM_UNIXTIME(NUMBER))),' ',DAY(DATE(FROM_UNIXTIME(NUMBER))),', ',YEAR(DATE(FROM_UNIXTIME(NUMBER)))) AS DATE_TYPE2, DAY(TIMEDAY) DAY, ROUND(SUM(TOTAL_NO_TAX),2) TOTAL FROM ".$this->data['order_table']." WHERE `NUMBER` BETWEEN '{$fromDate}' and '{$toDate}' and TYPE='payment' GROUP BY DATE_TYPE ORDER BY ID";
					
					$this->do_all($sql_item, $sql_order);
					
				break;
			
			case 'compare_month':
				
					$fromDate = $this->input->post('startDay');
					$toDate = $this->input->post('endDate');
					
					$fromDate_parts = explode('-',$fromDate);

					$month_array = array("January","February","March","April","May","June","July","August","September","October","November","December");
					$month_name =  intval($fromDate_parts[1]);
					$month_name = $month_array[ $month_name-1 ];

					$fromDate = $this->dateToTimeStamp(0, $fromDate_parts[1], $fromDate_parts[0]);
					
					$toDate_parts = explode('-',$toDate);
					$toDate = $this->dateToTimeStamp(31, $toDate_parts[1], $toDate_parts[0], true);
					
					$sql_item = "SELECT CONCAT(MONTHNAME(DATE(FROM_UNIXTIME(TIME_NUMBER))),' ',YEAR(DATE(FROM_UNIXTIME(TIME_NUMBER)))) AS DATE_TYPE, ROUND( sum( if(DISCOUNT_TYPE='percent', PRICE * DISCOUNT_PRICE/100, DISCOUNT_PRICE)),2) as TOTAL_DISCOUNT FROM `".$this->data['item_table']."` WHERE DISCOUNT_PRICE IS NOT NULL AND `TIME_NUMBER` BETWEEN '{$fromDate}' and '{$toDate}' GROUP BY DATE_TYPE";
					
					$sql_order = "SELECT ID, CONCAT(MONTHNAME(DATE(FROM_UNIXTIME(NUMBER))),' ',YEAR(DATE(FROM_UNIXTIME(NUMBER)))) AS DATE_TYPE, ROUND(SUM(TOTAL_NO_TAX),2) TOTAL FROM ".$this->data['order_table']." WHERE `NUMBER` BETWEEN '{$fromDate}' and '{$toDate}' and TYPE='payment' GROUP BY DATE_TYPE ORDER BY ID";

					$this->do_all($sql_item, $sql_order, $month_name);
				break;	
			
		endswitch;	
	}

	public function do_all($sql_item, $sql_order, $ignore = ""){
		
		// for item discount
		$array_discount = array();
		$new_item_record_list = $this->my_model->query( $sql_item );
		
		if( !empty($new_item_record_list) ){
			$new_item_record_list = $new_item_record_list->result_array();						

			foreach($new_item_record_list as $item_record){
				$array_discount[ $item_record['DATE_TYPE'] ] = $item_record['TOTAL_DISCOUNT'];
			}
		}
		
		$query = $this->my_model->query($sql_order);
		if( $query && $query->num_rows() > 0 )
		{
			$records = $query->result_array();						
			if( count($array_discount) > 0 ){
				
				if( strlen($ignore) > 0){					
					 if(strpos( $records[0]['DATE_TYPE'], $ignore ) === false){						
						unset($records[0]);
						$records = array_values($records);						
					 }
				}

				foreach($records as $key=>$oreder_record){
					if (array_key_exists( $oreder_record['DATE_TYPE'] , $array_discount)) {						
						$records[$key]['TOTAL'] -= ($array_discount[ $oreder_record['DATE_TYPE'] ]);
					}															
				}
			}
			
			$records = json_encode($records);
			echo ($records);	
		}
	}

	public function showhand(){
		echo '<script src="'.$this->data['assets'].'js/chart/echarts.common.min.js"></script>';
	}

}
