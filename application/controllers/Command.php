<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Command extends CI_Controller {

	public function index()
	{
	
		$cost = "tinh la 1 gia tao";
		$string = <<< TESTING

		<script>
		/*
			return_true = true;
			do{
				number = Math.floor((Math.random() * 10000) + 10001);
				var answer = prompt("Please input RIGHT KEY ("+ number+")");
				
				if( number+1212 == answer ){
					alert(4)
					return_true = false
				}else {
					alert("Sorry input again")
				}
			}while( return_true )	
			*/
		</script>
		<style>
			div{margin-top:15px;}
			a:visited {color: blue}
		</style>

		<h2>Command Page</h2>
		<div style="margin:20px;font-size:1.3em;">
			<div>1. <a href="command/next/new_to_old" target="_blank">Copy info from New to Old</a></div>
			<div>2. <a href="command/next/old_to_new" target="_blank">Copy info from Old to New</a></div>
			<div>3. <a href="command/next/format_xml" target="_blank">Format xml</a> --  <a href="command/next/format_xml/price_lunch" target="_blank">Price lunch xml</a> -- <a href="command/next/format_xml/price_dinner" target="_blank">Price Dinner xml</a></div>
			<div>4. <a href="command/next/recover_xml" target="_blank">Recover xml from special character</a></div>
			<div>5. <a href="command/next/create_table" target="_blank">Create Table</a></div>
			<div>6. <a href="command/next/copyfoler" target="_blank">Copy folder to create new (1: src-to-des) or (2: des) - <font style="color:red">Make sure changing TABLE NAME</font></a></div>
		</div>


TESTING;
		echo $string;
	}

	public function copyfoler( $des = "", $src="default" ){
		$this->load->helper('directory');
		echo "<h1>";
		
		if( strlen($des) < 2 ){
			echo "Please input Destination name";
			exit;	// cancel
		}	
		
		$path = "./assets/xml/";
		
		if( file_exists($path.$des) ){
			echo "Directory exists";
			exit;
		}else{
			@mkdir( $path.$des );	
		}
		@mkdir( $path.$des );
		
		$map_dir = directory_map( $path.$src, 1);
		foreach( $map_dir as $file ){
			copy( $path.$src.'/'.$file, $path.$des.'/'.$file );
		}
		echo "Done to create Directory";
	}

	function getSubDomain(){
		
		if( strlen($_SERVER['SERVER_NAME']) > 3 ){
			$url = $_SERVER['SERVER_NAME'];
		}else 	if( strlen($_SERVER['DOMAIN_NAME']) > 3 ){
					$url = $_SERVER['DOMAIN_NAME'];
				}else 	if( strlen($_SERVER['HTTP_HOST']) > 3 ){
							$url = $_SERVER['HTTP_HOST'];
						}
		
		$subdomain = $url;
		$subdomain = explode(".",$subdomain);
		$subdomain = $subdomain[0];
		
		if($subdomain== '[::1]' || $subdomain=='localhost' )
			$subdomain = "";
		
		return $subdomain;
	}

	function format_xml($file_name="price_dinner") {

		$search_array = array(
			"<Orders> <order",
			"><order",
			"><item", 
			"><code>", 
			"><name>", 
			"><price>", 
			"><color>", 
			"><category>",
			"><quantity>", 
			"></items>",
			"></order>",
			"> <Orders>",
			"></Orders>",
			"</priceList>"
		);

		$replace_array = array(
			"<Orders>\n\n<order",
			">\n\n <order",			
			">\n\t <item",
			">\n\t\t<code>",
			">\n\t\t<name>",
			">\n\t\t<price>",
			">\n\t\t<color>",
			">\n\t\t<category>",
			">\n\t\t<quantity>",
			">\n\t </items>",
			">\n </order>",
			">\n<Orders>",
			">\n</Orders>",
			"\n</priceList>"
		);
		
		$string = str_replace( $search_array, $replace_array, file_get_contents($file_name));
		file_put_contents($file_name, $string);
	}

	public function create_table($domain = ""){

		if( strlen( $domain ) < 2) {

			echo "<script>alert('Please add domain name')</script>";
			exit;
		}


		$CI =& get_instance();
		$CI->load->database();
		
		$string = "";
		
		// create chatting if not exist
		  $check_table_sql = "show tables like 'chat'";
		  $result = $CI->my_model->query( $check_table_sql );	
		  
		  if( intVal($result->result_id->num_rows) == 0 ){
			  // create chat
			  $sql = "CREATE TABLE `chat` (
					  `ID` int(12) NOT NULL AUTO_INCREMENT,
					  `ACT` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
					  `CONTENT` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
					  `TIMESTYLE` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
					  `SEEN` tinyint(1) NOT NULL,
					   PRIMARY KEY (`ID`)
					) ENGINE=InnoDB DEFAULT CHARSET=latin1;";
			  $result = $CI->my_model->query( $sql );	
			  $string.= "'CHAT' table created <br/>";
		  }
		
		// create employee table	
				  
		  $sub_domain = $this->getSubDomain();
		  $table = $sub_domain."_employee";
		  $check_table_sql = "show tables like '{$table}'";
		  $result = $CI->my_model->query( $check_table_sql );	
		  
		  if( intVal($result->result_id->num_rows) == 0 ){
			  // create employee table
			  $sql = "CREATE TABLE `{$table}` (
					  `ID` int(12) NOT NULL AUTO_INCREMENT,
					  `CODE` int(8) NOT NULL,
					  `NAME` varchar(255) NOT NULL,
					  `ACTIVE` tinyint(1) DEFAULT 1,
					  `DATETIME_EMP` timestamp NOT NULL DEFAULT current_timestamp(),
					  PRIMARY KEY (`ID`)
					) ENGINE=InnoDB DEFAULT CHARSET=latin1;";
			  $result = $CI->my_model->query( $sql );
			  $string.= "'{$table}' table created <br/>";
		  }

		// create employee time check table					  
		  $sub_domain = $this->getSubDomain();
		  $table = $sub_domain."_emp_timecheck";
		  $check_table_sql = "show tables like '{$table}'";
		  $result = $CI->my_model->query( $check_table_sql );	
		  
		  if( intVal($result->result_id->num_rows) == 0 ){
			  // create employee time table
			  $sql = "CREATE TABLE `{$table}` (
					  `ID` int(12) NOT NULL AUTO_INCREMENT,
					  `EMP_CODE` int(12) NOT NULL,
					  `DATETIME` timestamp NOT NULL DEFAULT current_timestamp(),
					  PRIMARY KEY (`ID`)
					) ENGINE=InnoDB DEFAULT CHARSET=latin1;";
			  $result = $CI->my_model->query( $sql );	
			  $string.= "'{$table}' table created <br/>";
		  }	
		
		// create orders table	
		$table = $sub_domain."_orders";
		  $check_table_sql = "show tables like '{$table}'";
		  $result = $CI->my_model->query( $check_table_sql );	
		  
		  if( intVal($result->result_id->num_rows) == 0 ){
			  // create order_table
			  $sql = "CREATE TABLE `{$table}` (
					  `ID` int(12) NOT NULL AUTO_INCREMENT,
					  `TYPE` varchar(255) NOT NULL,
					  `NUMBER` int(12) NOT NULL,
					  `WAITER` varchar(255) NOT NULL,
					  `PACKAGE` varchar(255) NOT NULL,
					  `TIMEDAY` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
					  `CASHIER` varchar(255) NOT NULL,
					  `CREDIT` float NOT NULL,
					  `CASH` float NOT NULL,
					  `TOTAL_NO_TAX` float NOT NULL,
					  `TAX` float NOT NULL,
					  `REFUND` float DEFAULT NULL,
					  `REFUND_NOTE` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
					  `NOTE` varchar(255) DEFAULT NULL,
					  `DISCOUNT` float NOT NULL DEFAULT '0',
					  `DISCOUNT_PERCENT` int(3) NOT NULL,
					  `EXTRA` varchar(255) NOT NULL,
					  `TIP_CASH` float NOT NULL DEFAULT 0,
					  `TIP_CREDIT` float NOT NULL DEFAULT 0,
					  `TIP_DETAILS` text NULL,
					   PRIMARY KEY (`ID`)
					) ENGINE=InnoDB DEFAULT CHARSET=latin1;";
			  $result = $CI->my_model->query( $sql );	
			  $string.= "'{$table}' table created <br/>";
		  }	


		// create items table
		  $table = $sub_domain."_items";
		  $check_table_sql = "show tables like '{$table}'";
		  $result = $CI->my_model->query( $check_table_sql );		
		  
		  if( intVal($result->result_id->num_rows) == 0 ){
			  // create item table
			  $sql = "CREATE TABLE `{$table}` (
					  `ID` int(12) NOT NULL AUTO_INCREMENT,
					  `ORDER_ID` int(12) NOT NULL,
					  `QUANTITY` int(2) NOT NULL,
					  `QUANTITY_PAID` int(2) DEFAULT NULL,
					  `CREDIT` int(2) DEFAULT '0',
					  `CASH` int(2) DEFAULT '0',
					  `CODE` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
					  `NAME` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
					  `PRICE` float NOT NULL,
					  `DISCOUNT_QUANTITY` int(2) DEFAULT '0',
					  `DISCOUNT_TYPE` varchar(10) DEFAULT NULL,
					  `DISCOUNT_PRICE` int(4) DEFAULT NULL,
					  `TIMEDATE` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
					  `TIME_NUMBER` int(12) NOT NULL DEFAULT '0',
					   PRIMARY KEY (`ID`)
					) ENGINE=InnoDB DEFAULT CHARSET=latin1;";
			  $result = $CI->my_model->query( $sql );	
			  $string.= "'{$table}' table created <br/>";
		  }
		  
		  echo $string = "<div align='center' style='margin-top:20px;'>{$string}<h1>Done</h1></div>";
	}

	function next($text, $extra = ""){
        $path = "./assets/xml/".$this->getSubDomain().'/';
		
		switch($text){
			case "old_to_new":
					copy ( $path.'info_temp.xml' , $path.'info.xml' );
				break;

			case "new_to_old":
					copy ( $path.'info.xml' , $path.'info_temp.xml' );
				break;	

			case "format_xml":
					if( strlen($extra) < 4)
						$extra = "temp_xml";
					
					$this->format_xml( $path.$extra.".xml" );
				break;
				
			case "recover_xml":
					$this->recover_xml();
				break;
				
			case "create_table":
					$this->create_table($extra);
				break;
				
			case "copyfoler":
					$extra = explode("-to-", $extra);
					if( isset($extra[1]))	
						$this->copyfoler( $extra[1], $extra[0]);
					else if( strlen($extra[0]) > 2 )
						$this->copyfoler( $extra[0] );
				break;	

				
				
				
		}
		
		//echo "<script>window.close()</script>";
	}
	


}