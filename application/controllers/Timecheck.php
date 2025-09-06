<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Timecheck extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
        	
		$this->data['title_page'] = 'Timecheck';
		$CI =& get_instance();
		$CI->load->database();
		
	}
	 
	public function index()
	{
		$this->_display('timecheck');
		
	}
	
	public function gettingname(){
		$val = $this->input->post("value");
		$this->my_model->set_table(  $this->getSubDomain()."_employee" );
		$record_return = $this->my_model->getdetail( null, array("CODE"=>$val, "ACTIVE"=>1));
		if( !empty( $record_return ) ){
			
			// insert 
			$this->my_model->set_table(  $this->getSubDomain()."_emp_timecheck");
			$this->my_model->insert( array( "EMP_CODE"=>$val ) );
				
			// get search employee
			$today = date("d:m:Y");
			$today = explode(":", $today);
			$fromDate = "$today[2]-$today[1]-$today[0] 0:0:0";
			$toDate = "$today[2]-$today[1]-$today[0] 23:59:0";
			
			$my_sql = "SELECT *						
						FROM `".$this->getSubDomain()."_emp_timecheck"."` 
						WHERE EMP_CODE='{$val}' and DATETIME BETWEEN '$fromDate' and '$toDate'";
			$count = $this->my_model->query( $my_sql );
			
			$string = null;
			if( !empty($count) ){
				$current_time = date("M d, Y - G:i:s");
				$name = strtoupper( $record_return->NAME) ;
				if( $count->result_id->num_rows%2 == 0 ){
					$string .= $name." signed out";
				}else{
					$string .= $name." signed in";
				}
				
				$string = "<b>{$string}</b> at ". $current_time;
				
			}else{
				$string = "This account does not exist";
			}

			echo $string;
		}else{
			echo "fail";
		}			
	}
	
	public function getEmployeeCheckTime(){
		// get search employee
		$today = date("d:m:Y");
		$today = explode(":", $today);
		$fromDate = "$today[2]-$today[1]-$today[0] 0:0:0";
		$toDate = "$today[2]-$today[1]-$today[0] 23:59:0";
		
		$my_sql = "SELECT NAME, CODE, if( count(*)%2 = 0, 'Sign Out', 'Sign In') as SIGN
					FROM `".$this->getSubDomain()."_emp_timecheck"."`,  
					     `".$this->getSubDomain()."_employee"."` 
					WHERE 	EMP_CODE=CODE AND
							DATETIME BETWEEN '$fromDate' and '$toDate'
					GROUP BY EMP_CODE
				";
			
		$array_result = $this->my_model->query( $my_sql );		
		$array_temp = array();
		
		if( !empty($array_result) ){			
			$array_result = $array_result->result_array();
			for($i=0; $i < count($array_result); $i++){
				$array_temp[$i]["NAME"] = $array_result[$i]["NAME"];
				$array_temp[$i]["SIGN"] = $array_result[$i]["SIGN"];
				
				
				// find last time of each employee
					
				 $my_sql2 = "SELECT ID, DATETIME
								FROM `".$this->getSubDomain()."_emp_timecheck"."`
								WHERE 	EMP_CODE = '".$array_result[$i]["CODE"]."' AND
										DATETIME BETWEEN '$fromDate' and '$toDate'
								ORDER BY ID DESC	
								LIMIT 0, 1
							";
							
				$record_result = $this->my_model->query( $my_sql2 );					
				$timedate = "";
				
				if( !empty($record_result) ){
					$record_result = $record_result->result_array();
					// for server (cali time)
					$timedate = date("G:i:s", strtotime($record_result[0]["DATETIME"])+7200);
					
					// for texas time
					$timedate = date("G:i:s", strtotime($record_result[0]["DATETIME"]));
					$timedate = "{$timedate}";
				}					
				
				$array_temp[$i]["DATETIME"] = $timedate;
				
			}
		}
		
		echo json_encode($array_temp);					
	}
	
	public function countEmployeeTime(){
		// get search employee
		$today = date("d:m:Y");
		$today = explode(":", $today);
		$fromDate = "$today[2]-$today[1]-$today[0] 0:0:0";
		$toDate = "$today[2]-$today[1]-$today[0] 23:59:0";
		
		$my_sql = "SELECT NAME, if( count(*)%2 = 0, 'Sign Out', 'Sign In') as SIGN
					FROM `".$this->getSubDomain()."_emp_timecheck"."`,  
					     `".$this->getSubDomain()."_employee"."` 
					WHERE 	EMP_CODE=CODE AND
							DATETIME BETWEEN '$fromDate' and '$toDate'
					GROUP BY EMP_CODE
				";
				
		$array_result = $this->my_model->query( $my_sql );		
		
		if( !empty($array_result) ){
			$array_result = $array_result->result_array();
		}
		
		echo json_encode($array_result);					
	}
	
	


}
