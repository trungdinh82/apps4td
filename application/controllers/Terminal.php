<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Terminal extends MY_Controller {

	
	 
	public function index()
	{
		// $percent = $this->dataInfo("percent");
		// if( !$percent )	$percent = 20;
		

		$this->data['percent'] = array(20, 25, 30, 40);


		$this->_display('terminal');
	}

	
	public function cleanDataStuff() {
		$this->dataInfo("tip"," ");
		$this->dataInfo("status", " ");
		$this->dataInfo("who_charge", " ");
	}

	public function cleanDataAll() {
		$this->dataInfo("amount_order", " ");
		$this->dataInfo("tip"," ");
		$this->dataInfo("status", " ");
		$this->dataInfo("who_charge", " ");
		$this->dataInfo("terminal_refnum", " ");
	}

	public function getData() {

		$kind = $this->input->post('kind');

		switch ($kind) {
			case 'getAmount':
					$type = $this->input->post('type');
					echo $this->dataInfo( $type );
				break;

			case 'terminal_refnum':
					echo $this->dataInfo("terminal_refnum");
				break;

			case 'terminal':
					echo $status = $this->dataInfo("status");

					if($status == "fail")
						$this->cleanDataStuff();

				break;	
		}
	}

	public function updateData() {
		
		$type = $this->input->post('type');
		$val = $this->input->post('val');
		$this->dataInfo( $type, $val);
	}

	public function receive_terminal() {

		if( $_POST ) { 
			$file = $this->data['xml_path']."payment.xml";
			$xml_root = simplexml_load_file($file);

			foreach( $_POST as $key=> $val) {
				if( strlen( $key ) > 4 ) {
					$arrayKey = json_decode( $key );
					
					
					if ($arrayKey->Type == "sale") {
						
						$order_file = $xml_root->addChild("order");	
						$order_file->addAttribute("refNum", $arrayKey->RefNum );
						$order_file->addAttribute("time", time() );
						$order_file->addAttribute("amount", $arrayKey->Amount );
						$order_file->addAttribute("tip", $arrayKey->Tip );
						$order_file->addAttribute("last4", $arrayKey->Last4 );
						$order_file->addAttribute("cardtype", $arrayKey->CardType );

						$xml_root->asXML($file);
						// echo "success";
						
						$search_array = array(
							"/><order",
							// "/></Payment>"
						);
				
						$replace_array = array(
							"/>\n\t<order",
							// "/>\n</Payment>"
						);
					
						$content = str_replace( $search_array, $replace_array, file_get_contents($file));
						file_put_contents( $file, $content);

						$this->dataInfo("tip", (string)$arrayKey->Tip);
						$this->dataInfo("status", "trans_done");

						$this->cleanDataAll();

						// Save it AFTER cleanDataAll so it survives for polling
						// Store both RefNum and Tip for audit trail
						$this->dataInfo("terminal_refnum", (string)$arrayKey->RefNum . "|" . (string)$arrayKey->Tip);

					}else if($arrayKey->Type == "fail"){
						$this->dataInfo("status", "fail");
					}
					
					
				}
			}
		}else{
			echo "<script>setTimeout(function(){	window.close(); },100);</script>";
		}
	}

}
