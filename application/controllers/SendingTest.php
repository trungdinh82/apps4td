<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SendingTest extends MY_Controller {

	
	 
	public function index()
	{
		// $file = $this->data['xml_info'];
		// $root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		
		// $root->info[0]->restart_duplicate_time += 1;
		// $root->asXml( $file );
		
		if($_POST) {
			// $str = json_decode($_POST);
			foreach($_POST as $key=>$val) {
				
				if( strlen($key) > 5 ) {
					// echo $key;
					$arrayKey = json_decode($key);

					switch( $arrayKey->command ) {
						case "post":
								echo $arrayKey->message . " - 123";
							break;
					}
					
				}
			}
		}else{
			echo "<script>setTimeout(function(){	window.close(); },100);</script>";
		}

		
		
	}
}
