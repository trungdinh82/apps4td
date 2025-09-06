<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barcode extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		
		// echo dirname(__FILE__).DIRECTORY_SEPARATOR;exit;		
		// C:\Xampp\htdocs\website\res\application\controllers\

		$PNG_WEB_DIR = '../../assets/barcode/qrcode/';
		$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.$PNG_WEB_DIR.$this->getSubDomain().DIRECTORY_SEPARATOR;
		$this->data['barcode_path'] = $PNG_TEMP_DIR;

	}
	 
	public function index($datas)
	{
		
		$barcode = $datas;//$this->input->get("barcode");
     
	}
	
	public function testing(){
		echo 123;
	}
	
	public function postcode(){
		$barcode = $this->input->post("barcode");
		$this->createCode($barcode);
	}
	
	public function getcode($datas, $return=""){
		$barcode = $datas;		
		$this->createCode($barcode);
		if(strlen($return) > 2)
			redirect( str_replace("-","/",$return));
	}

	public function deleteCode($file, $return=""){
		
		unlink( $this->data['barcode_path'].$file.'.png' );

		if(strlen($return) > 2)
			redirect( str_replace("-","/",$return));
	}

	
	public function createCode($barcode){
		
		$this->load->library("qrcode/qrlib");
		
		$data = $barcode;
		
		$errorCorrectionLevel = 'L';// L, M, Q, H
		$matrixPointSize = 4; // 1.. 10
		
		if (!file_exists($this->data['barcode_path']))
			mkdir($this->data['barcode_path']);
    
		$filename = $barcode;
		
        // user data
        $filename = $this->data['barcode_path'].$filename.'.png';
        QRcode::png($data, $filename, $errorCorrectionLevel, $matrixPointSize, 2); 
	}
	
}
