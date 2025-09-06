<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Response extends MY_Controller {

	function Response()
	{
			parent::MY_Controller();
	        	
			$this->data['title_page'] = 'Response Page';
			
			$CI =& get_instance();
			$CI->load->database();
	}
	 
	public function index()
	{
	}
	
	public function show_response($code = null) {
		if ( $code == 10021982){
			$this->_display('response');
		}else{
			echo 123;//redirect('login');
		}
	}
	public function chatting_room(){
		$this->_display('chatting_room');
	}
	
	public function loadchatting () {
		$limit = 7;
		$this->my_model->set_table( 'chat' );
		$recordList = $this->my_model->getall( null, null , null, 0, $limit, null, true, null, null, null, 'desc');
		
		//$this->db->last_query();
		
		echo json_encode(   array_reverse($recordList) );
	}
	
	public function addChatting() {
		
		$fContent = $this->input->post('fContent');
		
		if (strlen($fContent) > 5) {	// insert when having content
			
			$order_data = array(
		          'ACT'=> $this->input->post('fAct'),
		          'CONTENT' =>$fContent, 
		        );
		
			// insert record
			$this->my_model->set_table( 'chat' );
			$this->my_model->insert($order_data);
			
			
			$this->load->helper("xml");
			$carrierList = array('Verizon' => "vtext.com", "Tmobile"=>"tmomail.net", "Att"=>"txt.att.net");
			error_reporting(E_ALL);
			ini_set('display_errors',1);
			
			$phone_number = "2107891156";
			$phone_number .= "@".$carrierList['Tmobile'];
			
			$content = "Thank you for eating at 4 Stars Restaurant";
			
			$email = "2107891156@tmomail.net";
			
			mail("{$email}", "Pho 4 Star", "Your packaged has arrived!", "From: Pho 4 Star <admin@pho4star.com>\r\n");
			
			//sendmail("Pho 4 Stars Restaurant", $fContent, $phone_number);
		}
		
		echo "123123";exit;
	}
	
}
