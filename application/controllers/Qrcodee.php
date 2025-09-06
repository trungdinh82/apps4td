<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qrcodee extends MY_Controller {

function __construct ()
	{	
		parent::__construct();
		$this->load->library('phpqrcode/qrlib');
		$this->load->helper('url');
	}
 
	public function index()
	{
		$this->load->view('qrcodetext.php');
	}
 
	public function qrcodeGenerator ( )
	{
		
		
		$qrtext = "chao cac ban";//$this->input->post('qrcode_text');
		
		if(isset($qrtext))
		{
 
			//file path for store images
		    $SERVERFILEPATH = base_url().'/qrcode/images/';
			$text = $qrtext;
			$text1= substr($text, 0,9);
			
			$folder = $SERVERFILEPATH;
			$file_name1 = $text1."-Qrcode" . rand(2,200) . ".png";
			$file_name = $folder.$file_name1;
			QRcode::png($text,$file_name);
			
			echo"<center><img src=".base_url().'/qrcode/images/'.$file_name1."></center";
		}
		else
		{
			echo 'No Text Entered';
		}	
	}
}
