<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Message extends MY_Controller {

	/*function Message()
		{
			parent::MY_Controller();
	        	
			\$this->data['title_page'] = 'Home Page';
		}*/
	 
	public function index()
	{

		$phone_number = "2107891156";
		$carrier = "Tmobile";	
	
		$this->load->helper("xml");
		$carrierList = array('Verizon' => "vtext.com", "Tmobile"=>"tmomail.net", "Att"=>"txt.att.net");
		error_reporting(E_ALL);
		ini_set('display_errors',1);
		
		
		$email = $phone_number."@".$carrierList[$carrier];
		
		$content = "Thank you for eating at 4 Stars Restaurant";
		
		$email = "2107891156@tmomail.net";
		
		//include("vertifyEmail.php");
		//$ve = new VerifyEmail("2107891156@tmomail.net", "2107891156@tmomail.net");

		//var_dump($ve->verify());
		//echo $ve->verify();

		//echo '<pre>';print_r($ve->get_debug());
		
		mail("{$email}", "Pho 4 Star", "Your packaged has arrived!", "From: Pho 4 Star <admin@pho4star.com>\r\n");
		
		sendmail("Pho 4 Stars Restaurant", $content, $phone_number);
		echo "send";
		
	}
}
