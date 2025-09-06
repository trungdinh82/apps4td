<?php
	
	
	function createRefundXmlObject( $amount='', $reason='', $user = '', $filename="./assets/xml/refund_xml.xml"){
			
		$endTag = "</Orders>";
		
		date_default_timezone_set("America/Chicago");	
		
		$reason = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $reason );
		
		// delete last tag first
		file_put_contents($filename, str_replace( $endTag ,'', file_get_contents($filename,true) ));
		
		$time_return = time();
		
		$str = "<order time='".( $time_return )."' user='".$user."' amount='".$amount."' reason='".$reason."' ></order>\n". $endTag;;
		
		file_put_contents($filename, $str, FILE_APPEND | LOCK_EX);
		return $time_return;
	}

	/*
	function createXmlObject( 	$cart_key, $cart_value, $user, $filename="temp_xml.xml", $subdomain ,
								$type='kitchen', $table ='', $addon = 0, $note_delimiter = "", 
								$dineOrTogo="", $package_info="", $print_to_kitchen="print", $hold_position_list){
			
		// compare this order with last one in file
		
		// for online
		if($subdomain)
			$subdomain .= '/';
		
		// for local
		$subdomain = '';
		
		$compare_file = "./assets/xml/{$subdomain}last_order.txt";
		
		$string_from_file = file_get_contents( $compare_file );	
		
		$string_from_variable = $user.'-'.$table.'-'.$addon.'-'.$dineOrTogo.'-'.$package_info.'-'.$print_to_kitchen;
		foreach($cart_key as $key1=>$item1){
			$string_from_variable.= '-'.$item1;
			$string_from_variable.= '-'.$cart_value[$key1];
		}
		
		if ( strcmp($string_from_file, $string_from_variable) == 0)
			return 0;
		else{
			file_put_contents($compare_file, $string_from_variable);
		}
		
		$endTag = "</Orders>";
		
		date_default_timezone_set("America/Chicago");	
		
		// delete last tag first
		file_put_contents($filename, str_replace( $endTag ,'', file_get_contents($filename,true) ));
		
		$package_info = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $package_info );
		
		$time_return = time();
		
		// check duplicate time
		$readname = file_get_contents($filename);
		
		do{
			$pos = strpos($readname, (string)$time_return);
			
			if ($pos === false) {
			   // false 
			} else {
			   $time_return += rand(1,20);
			}
		}while($pos);
		
		//$table = is_numeric($table) ? intval($table): '' ; 
		if(strlen($addon) > 2)
			$table = "";
		
		$str = "\n<order time='".( $time_return )."' type='".$type."' user='".$user."' table='".$table."' alert='' delete_reason='' product='' addon='".$addon."' package='".$dineOrTogo."' package_info='".$package_info."' print_to_kitchen='".$print_to_kitchen."' discount_type='' discount_price=''>\n";
		
		$count_nt = 0;
		
		foreach ($cart_key as $key=>$item)
		{
			$split = explode(": ", $item);
			
			$note = explode($note_delimiter, $split[3]);
			if( count($note) < 2 ){
				$note[1] = '';
			}else{
				$note[1] = (preg_replace('/[^A-Za-z0-9\-\,\$\.\:\s\(\)]/', '', $note[1] ));
			}
			
			if( is_array($hold_position_list) && in_array($count_nt, $hold_position_list) ){
				$hold = true;
			}else{
				$hold = false;
			}			
		    $str .= "\t<items quantity_paid='0' note='".$note[1]."' addon='0' hold='{$hold}' cooked=''>\n";
			
			$item_name = $split[1];
			
			$parts = explode("___", $note[0]);
			$color = $parts[0];
			
			$category = "";
			if($parts[1]){
				$category = $parts[1];
			}
			
			
		    // XML PART
		    // Please look carefully on the variable names. They are important for using addChild method.
		    $str .= "\t\t<code>".$split[0]."</code>\n";
			
			// $name = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $item_name );
			$name = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $item_name );
			$str .= "\t\t<name>".(strlen($name) > 2? ( $name):$split[0])."</name>\n";
			$str .= "\t\t<price>". floatval($split[2])."</price>\n";
			$str .= "\t\t<color>".$color."</color>\n";
			$str .= "\t\t<category>".$category."</category>\n";
			$str .= "\t\t<quantity>".$cart_value[$key]."</quantity>\n";
			
			$str .= "\t</items>\n";
			
			$count_nt++;
		}
		
		// add delivery fee
		if ( strcmp( $dineOrTogo, 'delivery')==0){
			$str .= '<items quantity_paid="0" note="">
	<code>OTH1</code>
	<name>Delivery Fee</name>
	<price>3.00</price>
	<color>#B07AC4</color>
	<quantity>1</quantity>
</items>';
		}
		
		$str .= "</order>\n". $endTag;
		
		file_put_contents($filename, $str, FILE_APPEND | LOCK_EX);
		
		return $time_return;
	}
	*/

	function createXmlObject( 	$cart_key, $cart_value, $user, $filename="temp_xml.xml", $subdomain ,
								$type='kitchen', $table ='', $addon = 0, $note_delimiter = "", 
								$dineOrTogo="", $package_info="", $print_to_kitchen="print", $hold_position_list){
			
		// compare this order with last one in file
		
		// for online
		if($subdomain)
			$subdomain .= '/';
		
		// for local
		$subdomain = '';
		
		$compare_file = "./assets/xml/{$subdomain}last_order.txt";
		
		$string_from_file = file_get_contents( $compare_file );	
		
		$string_from_variable = $user.'-'.$table.'-'.$addon.'-'.$dineOrTogo.'-'.$package_info.'-'.$print_to_kitchen;
		foreach($cart_key as $key1=>$item1){
			$string_from_variable.= '-'.$item1;
			$string_from_variable.= '-'.$cart_value[$key1];
		}
		
		if ( strcmp($string_from_file, $string_from_variable) == 0)
			return 0;
		else{
			file_put_contents($compare_file, $string_from_variable);
		}
		
		date_default_timezone_set("America/Chicago");	
		
		$xml_root = simplexml_load_file($filename);
		
		$package_info = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $package_info );
		
		$time_return = time();
		
		// check duplicate time
		$readname = file_get_contents($filename);
		
		do{
			$pos = strpos($readname, (string)$time_return);
			
			if ($pos === false) {
			   // false 
			} else {
			   $time_return += rand(1,20);
			}
		}while($pos);
		
		//$table = is_numeric($table) ? intval($table): '' ; 
		if(strlen($addon) > 2)
			$table = "";
		
		$order_file = $xml_root->addChild("order");	
		$order_file->addAttribute("time", $time_return );
		$order_file->addAttribute("type", $type );
		$order_file->addAttribute("user", $user );
		$order_file->addAttribute("table", $table );
		$order_file->addAttribute("alert", "" );
		$order_file->addAttribute("delete_reason", "" );
		$order_file->addAttribute("product", $addon );
		$order_file->addAttribute("addon", "" );
		$order_file->addAttribute("package", $dineOrTogo );
		$order_file->addAttribute("package_info", $package_info );
		$order_file->addAttribute("print_to_kitchen", $print_to_kitchen );
		$order_file->addAttribute("discount_type", "" );
		$order_file->addAttribute("discount_price", "");
		
		$count_nt = 0;
		
		foreach ($cart_key as $key=>$item)
		{
			$split = explode(": ", $item);
			
			$note = explode($note_delimiter, $split[3]);
			if( count($note) < 2 ){
				$note[1] = '';
			}else{
				$note[1] = (preg_replace('/[^A-Za-z0-9\-\,\$\.\:\s\(\)]/', '', $note[1] ));
			}
			
			if( is_array($hold_position_list) && in_array($count_nt, $hold_position_list) ){
				$hold = true;
			}else{
				$hold = false;
			}	

			$sub_order = $order_file->getChild("items");
			$sub_order->addAttribute("quantity_paid", 0);
			$sub_order->addAttribute("note", $note[1]);
			$sub_order->addAttribute("addon", "0");
			$sub_order->addAttribute("hold", "$hold");
			$sub_order->addAttribute("cooked", "");

			$item_name = $split[1];
			
			$parts = explode("___", $note[0]);
			$color = $parts[0];
			
			$category = "";
			if($parts[1]){
				$category = $parts[1];
			}
			
			
		    // XML PART
			// Please look carefully on the variable names. They are important for using addChild method.
			
			// $name = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $item_name );
			$name = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $item_name );
			$sub_order->getChild("code", $split[0]);
			$sub_order->getChild("name", (strlen($name) > 2? ( $name):$split[0]) );
			$sub_order->getChild("price", floatval($split[2]) );
			$sub_order->getChild("color", $color );
			$sub_order->getChild("category", $category );
			$sub_order->getChild("quantity", $cart_value[$key] );

			$count_nt++;
		}

		// add delivery fee
		if ( strcmp( $dineOrTogo, 'delivery')==0){
			$sub_order = $order_file->getChild("items");
			$sub_order->addAttribute("quantity_paid", 0);
			$sub_order->addAttribute("note", "");

			$sub_order->getChild("code", "OTH1");
			$sub_order->getChild("name", "Delivery Fee" );
			$sub_order->getChild("price", 3.00 );
			$sub_order->getChild("color", "#B07AC4" );
			$sub_order->getChild("category", "" );
			$sub_order->getChild("quantity", 1 );
		}
		
		$xml_root->asXML($filename);		
		
		return $time_return;
	}
	
	function get_client_ip() {
	    $exec = exec("http://localhost"); //the "hostname" is a valid command in both windows and linux
		$hostname = trim($exec); //remove any spaces before and after
		return $ip = gethostbyname($hostname);
	}
	
	function create_price_file( $filename ="" ){

		// $filename = '/assets/xml/'.$filename;
		
		$root = new SimpleXMLElement("<?xml version='1.0' encoding='utf-8'?><priceList />");
		// $root->addAttribute('newsPagePrefix', 'value goes here');
		if( strcmp($filename, 'dinner')==0){
			$filename = "price_dinner.xml";
			$content = file_get_contents( 'database_dinner.txt' );
		}else{
			$filename = "price_lunch.xml";
			$content = file_get_contents( 'database.txt' );
		}
		
		// $content = file_get_contents( 'database.txt' );
		
		$items = explode(';', $content);
		$i = 0;
		foreach( $items as $item){
			$parts = explode(":", $item);
			if( strlen( trim($parts[0]) ) < 2  ) continue;
			
			$newItem = $root->addChild('item');
			$newItem->addAttribute('number', ++$i );
			$newItem->addAttribute('category', trim($parts[0]) );
			$newItem->addAttribute('code', trim($parts[1]) );
			$newItem->addAttribute('name', trim( ucwords(strtolower($parts[2]))) );
			$newItem->addAttribute('price', trim($parts[3]) );
			$newItem->addAttribute('color', trim($parts[4]) );
			
		}
		 
		//Header('Content-Type: text/xml; encoding=utf-8', true);
		$root->asXML( $filename );
		
		// get format for price.xml
		$dom = new DOMDocument();
		$dom->loadXML( file_get_contents($filename) );
		$dom->formatOutput = true;
		$formattedXML = $dom->saveXML();
		
		$fp = fopen($filename,'w+');
		fwrite($fp, $formattedXML);
		fclose($fp);
		 
	}
	
	function sendmail( $subject=NULL, $message=NULL, $emailList=NULL)
	{
		$CI =& get_instance();
				
		if(!$message || !$subject) return FALSE;
	
		//$sender_email = "contact@4star.com";
		$sender_name = '4 Stars Restaurant';
		$sender_email = "trungdinh.info@gmail.com";
		
		$CI->load->library('email');
		
		$config['protocol'] = 'mail';
		$config['mailtype'] = 'html';
		
		$CI->email->initialize($config);
		
		$CI->email->from( $sender_email, $sender_name);
		$emailList = "trungdinh82@gmail.com";
		$CI->email->to( $emailList );
		
		$CI->email->subject($subject);
		$CI->email->message($message);
		
		if(!$CI->email->send())
		{
			echo 'There is problem happing for sending email. Sorry about this';
			exit;
		}
		print_r( $CI->email->print_debugger());
	}
