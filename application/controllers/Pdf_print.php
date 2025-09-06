<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf_print extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
			
			$this->data['title_page'] = 'Printing';

	}
	 
	public function index(){
		
		$face = array(
			'assets'=>base_url().'assets/'

		);

		$this->parser->parse( "pdf_print", $face );
	}
}
		