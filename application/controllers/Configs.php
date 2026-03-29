<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Configs extends MY_Controller {

	public function index()
	{
		$file = $this->data['xml_info'];
		$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		
		$aTextare = array();
		$aCheckbox = array();
		
		$count_textarea = 0;
		$count_checkbox = 0;
		
		$array_list = array();
		$count = 0;
		
		$skip_array = array('pw');
		
		foreach($root->config[0]->children() as $element){
			if( in_array($element['name'], $skip_array))
				continue;
			
			switch( $element['type'] ):
				case "textarea":
						$aTextare[$count_textarea]["name"] = $element['name'];
						$aTextare[$count_textarea]["value"] = $element->value;
						$aTextare[$count_textarea]["title"] = $element->title;
						$count_textarea++;
					break;
					
				case "checkbox":
						if($element->value == "true")
							$aCheckbox[$count_checkbox]["value"] = "checked";
						else
							$aCheckbox[$count_checkbox]["value"] = "";
						
						$aCheckbox[$count_checkbox]["name"] = $element['name'];
						$aCheckbox[$count_checkbox]["title"] = $element->title;
						$count_checkbox++;
					break;
				
			endswitch;
		}

		$this->data['aTextare'] = $aTextare;
		$this->data['aCheckbox'] = $aCheckbox;
		
		$this->_display('configs');
	}
	
	public function help(){
		
		$string = "<h1 style='margin:30px;'>";
		
		$string .= "<div>";
		$string .= "copyfolder(des, src)";
		$string .= "</div><br/>";
		
		$string .= "<div>";
		$string .= "read/data-info";
		$string .= "</div><br/>";
		
		$string .= "<div>";
		$string .= "create_table";
		$string .= "</div><br/>";
				
		$string .= "<div>";
		$string .= "ALTER TABLE `table` ADD PRIMARY KEY(`ID`); ALTER TABLE `table` CHANGE `ID` `ID` INT(12) NOT NULL AUTO_INCREMENT;";
		$string .= "</div><br/>";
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
	
	public function password(){
		$answer = intVal($this->input->post('answer'));
		$number = intVal($this->input->post('number'));
		
		if( $answer ==  ($number+101) )
			echo "correct";
		else
			echo "no";
	}
	
	public function loading(){
		$name = $this->input->post('name');
		$value = $this->input->post('value');
		
		$file = $this->data['xml_info'];
		$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		foreach($root->config[0]->children() as $element){
			if( $name ==  $element['name']){
				$element->value = $value;
				$root->asXml( $file );	
				break;
			}	
		}	
		
	}
	
	// create 5 table "chat, orders and items, _employee, _emp_timecheck" 
	public function create_table(){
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
		  $table = $CI->gettingConfig("order_table");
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
		  $table = $CI->gettingConfig("item_table");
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
	

	public function done_day(){
		
		// midnight of yesterday
		$midnight_time = intval(strtotime("midnight"));
		
		$CI =& get_instance();
		$CI->load->database();

		$file = $this->data['xml_file'];

		$xml_root = $this->openXml($file);
			
		// close 
		$cashier = 'machine';
		
		// do for refund
		$root_refund = $this->openXml($this->data['refund_xml_file']);
		
		$first_order = 0;
		
		foreach($root_refund->children() as $key=>$orders){
				if($key==1)
					$first_order = $orders['time'];
				
				$order_data = array(
		          'TYPE'=>'refund',
		          'NUMBER' =>$orders['time'], 
		          'WAITER'=>'', 
		          'PACKAGE'=>'', 
		          'CASHIER'=> (string)$orders['user'],
		          'REFUND' => 0,
		          'REFUND_NOTE' => (string)$orders['reason'],
		          'TOTAL_NO_TAX' => round(floatval($orders['amount'])/(1+$this->data['tax']),2),
			      'TAX' => round(floatval($orders['amount'])*$this->data['tax']/(1+$this->data['tax']),2)
		        );
				
				$this->my_model->set_table( $this->data['order_table'] );
		        $order_id = $this->my_model->insert($order_data);
		}	
			
		$string = '<?xml version="1.0" encoding="UTF-8"?> <Orders> </Orders>';
		file_put_contents( $this->data['refund_xml_file'] , $string);

		// end refund	

		$root = $this->openXml($file);
		
		// write to database
		
		$discount_price = 0;

		// check duplication in data to save to order_id_list 
		$order_id_list = [];
		foreach($root->children() as $orders){
			
			// except add element
			if( strlen( $orders['addon']) > 2 )
	          continue;
		  
		    $order_id_list[] = $orders['time'];
		  
		}
		
		$order_string = "";
		
		foreach($order_id_list as $record){
				$order_string .= $record.",";
		}
		
		// reset order_id_list before saving 
		$order_id_list = [];
		
		if( strlen($order_string) > 5 ){
			$order_string = substr($order_string,0,-1);
			$mysql_duplicate_record = "SELECT NUMBER from ".$this->data['order_table']." WHERE NUMBER in ({$order_string}) GROUP BY NUMBER";
			$query = $this->my_model->query($mysql_duplicate_record);
			
			if( $query && $query->num_rows() > 0 ){
				$query_array_temp = $query->result_array();

				foreach($query_array_temp as $value)
					$order_id_list[] = $value['NUMBER'];
			}
		}
		
		// end check duplication in data in save to order_id_list
		
		foreach($root->children() as $orders){
			
			// out of for loop 
			if( intval($orders['time']) >= $midnight_time )
				break;
			
	        if( strlen( $orders['addon']) > 2 )
	          continue;
			
			// don't insert if this item had already in database
			if( in_array($orders['time'], $order_id_list) )
				continue;
			
	        // save to order
	          
	        $order_data = array(
	          'TYPE'=>(string)$orders['type'],
	          'NUMBER' =>$orders['time'], 
	          'WAITER'=>(string)$orders['user'], 
	          'PACKAGE'=>(string)$orders['package'], 
	          'CASHIER'=> (string)$cashier,
	          'REFUND' => floatval($orders['refund_money']),
	          'REFUND_NOTE' => (string)$orders['refund_note'],
			  'NOTE' => (string)$orders['delete_reason'],
			  'EXTRA'=> ((string)$orders['package']=='dine')?'table:'.$orders['table']:''
	        );
	        
	        $this->my_model->set_table( $this->data['order_table'] );
	        $order_id = $this->my_model->insert($order_data);
	        
	        // save to items
	        $this->my_model->set_table( $this->data['item_table'] );
	        
	        $total = 0;
	        $total_delete = 0;
			$cash = 0;
			$credit = 0;
			$discount = 0;
			
	        foreach($orders->children() as $item){
			  
				  //if( intval($item->quantity) < 1 )
				  //		continue;	
				  	
		          $item_data = array(
		            'ORDER_ID' => $order_id,
					'TIME_NUMBER' =>$orders['time'],		
		            'QUANTITY' => $item->quantity, 
		            'QUANTITY_PAID' => $item['quantity_paid'], 
		            'CREDIT' => $item['credit'],
		            'CASH' => $item['cash'], 
		            'CODE' =>(string) $item->code, 
		            'NAME' =>(string) $item->name, 
		            'PRICE' => floatval($item->price),

		            'DISCOUNT_QUANTITY' => $item['discount_quantity'],
					'DISCOUNT_PRICE' => $item['discount_price'],
					'DISCOUNT_TYPE' => $item['discount_type']
		          );
		          
				  if( (string)$orders['type']=='kitchen' || (string)$orders['type']=='cashier'){
				  		$total += ( intval($item->quantity) - intval($item['quantity_paid'])) * floatval($item->price) ;
				  }else{
				  		$total += $item['quantity_paid'] * floatval($item->price) ;	
				  }
				  
		          
				  
				  // for cash
		          if( intval($item['cash']) > 0 )
				  	$cash += intval($item['cash']) * floatval($item->price) ; 
		          
				  // for creadit
				  if( intval($item['credit']) > 0 )				  
				  	$credit += intval($item['credit']) * floatval($item->price) ;
				  
				  /*
				  // for discount
				  if( $orders['discount_price'] > 0 ){
					  if( $orders['discount_type'] == 'dollar' ){



						  $discount = $orders['discount_price'];
					  }else 
						  if( $orders['discount_type'] == 'percent' ){
							if( $item['discount_quantity'] > 0){
								$discount += $item['discount_quantity'] * floatval($item->price) * $orders['discount_price'] / 100; 
							}
						  }  

				  }
				  */

		          if ( $orders['type'] == 'delete'){
		          		$total_delete += $item->quantity * floatval($item->price) ;
		          }
		          
		          $this->my_model->insert($item_data);
	        }
	        
	        // update total to order
	        $this->my_model->set_table( $this->data['order_table'] );
	        
			if ( $orders['type'] == 'delete'){
	          		$update_data = array(
	          		  'DISCOUNT' => 0,	
			          'TOTAL_NO_TAX' => round( $total_delete,2 ),
			          'TAX' => round( $total_delete * $this->data['tax'], 2)
			        );
	        }else{
					$update_data = array(
	        		  'DISCOUNT' => 0,
					  'DISCOUNT_PERCENT' => 0, 	
	          		  
					  'CASH'=> round( $cash, 2),
	          		  'CREDIT'=> round( $credit, 2),	
			          'TOTAL_NO_TAX' => round( $total,2 ),
			          'TAX' => round( $total * $this->data['tax'], 2)
			        );
	        }
	        
	        $this->my_model->update( $order_id, $update_data );
	        

	    } // end foreach
		
		//echo $mysql_duplicate_record;
		
		// delete payment records
			
		//Use XPath to find target node for removal
	  
		//If target does not exist (already deleted by someone/thing else), halt
		
		$target = true;
		$deleted = false;
		
		$file = $this->data['xml_file'];
		$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		$root2 = simplexml_load_file( $file ) or die("Error: Cannot create object");
		
		do{
			$target = $root->xpath("//order[@time<{$midnight_time}]");	
			if($target){
				//Import simpleXml reference into Dom & do removal (removal occurs in simpleXML object)
				$domRef = dom_import_simplexml($target[0]); //Select position 0 in XPath array
						
				$domRef->parentNode->removeChild($domRef);
	
				file_put_contents( $file  , $root->saveXML() );	
				$deleted = true;
			}			
		}while($target);
		
		// create back up with folder and save them in day_between time
		
		$folder = $this->data['xml_path'].'..backup/';
		
		// create folder if it does not exist
		if (!file_exists($folder) && !is_dir($folder)) {
			mkdir($folder);   			
		}
		
		$filesList = scandir($folder);		
		foreach($filesList as $file){
			if( strpos($file,".xm") > 0 ){
				
				$parts = explode(".xm", $file);
				$day_between =  $this->data['backup_day']; 
				$day_between = $day_between * 60*60*24;
				if( intval(time()- $day_between) > intval($parts[0]) ){
					unlink( $folder.$file );
				}
			}
		}
		
		// create back update
		if( strlen($root->children()) != strlen($root2->children()) ){
			$folder = $this->data['xml_path'].'backup/';
			// create file
			
			file_put_contents( $folder.( time() ).'.xml'  , $root2->saveXML() );
		}
		
		// reset xml
		// echo $deleted;exit;
		//&& $deleted
		$this->setTotalOrder(0);
		if( strlen($root->children())  < 1 ){
			
			$string = '<?xml version="1.0" encoding="UTF-8"?> <Orders>  </Orders>';
			
			file_put_contents( $this->data['xml_file'] , $string);		
			file_put_contents( $this->data['xml_path']."temp_backup.xml" , $string);
			
			$this->setTotalOrder(0);
			
			// delete all barcode
			$this->delete_barcode();
		}else{
			// delete empty line
			
			// open xml file - if there are some records close
			$iCount = 0;
		
			$file = $this->data['xml_file'];
			
			//file is opened using fopen() function 
			$my_file = fopen( $file, "rw"); 
			  
			// prints a single line at a time until end of file is reached 
			$data = "";
			while (! feof ($my_file)) 
			  { 
				$temp = fgets($my_file);
				if(strlen($temp) > 3){
					$iCount++;
					$data .= $temp;
				}
			  } 
			  
			// file is closed using fclose() function 
			fclose($my_file); 
			
			if($iCount > 100){
				file_put_contents( $file, $data);	
			}		
		}
		echo "Done";
		//redirect("configs");
	}
	
	public function delete_barcode(){
		$this->load->helper('directory');
		$path = './assets/barcode/qrcode/';
		$map = directory_map( $path );
		foreach($map as $fileName)
			unlink( $path.$fileName );
		
		redirect();
	}


	public function format_xml(){
		
		//$file_name = "./assets/xml/".$this->getSubDomain()."/temp_xml.xml";
		$file_name = "./assets/xml/".$this->getSubDomain()."/price_dinner.xml";

		$search_array = array(
			"<Orders> <order",
			"><order",
			"><items", 
			"><code>", 
			"><name>", 
			"><price>", 
			"><color>", 
			"><category>",
			"><quantity>", 
			"></items>",
			"></order>",
			"> <Orders>",
			"></Orders>"
		);

		$replace_array = array(
			"<Orders>\n\n<order",
			">\n\n <order",			
			">\n\t <items",
			">\n\t\t<code>",
			">\n\t\t<name>",
			">\n\t\t<price>",
			">\n\t\t<color>",
			">\n\t\t<category>",
			">\n\t\t<quantity>",
			">\n\t </items>",
			">\n </order>",
			">\n<Orders>",
			">\n</Orders>"
		);

		$string = str_replace( $search_array, $replace_array, file_get_contents($file_name));
		file_put_contents($file_name, $string);
		echo "<script>window.close()</script>";
	}

}
