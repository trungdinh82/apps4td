<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
			
		$this->data['title_page'] = 'Login Page';

	}
	 
	public function index()
	{
		$this->setSession('username');
		$this->setSession('kindOfWork');
		
		if( $this->input->post("username") ){
			$username = trim(strtolower($this->input->post("username")));
			$password = trim($this->input->post("password"));
			$type = $this->input->post("type");

			if( strlen($type) < 1 )
				redirect('login');
			
			// load member
			$member_xml = $this->openXml( $this->data['xml_path'].'member.xml' );
			
			// special case
			if( strcmp( $username, $this->data['userTest']) == 0 && strcmp($password, $this->data['passTest']) == 0 ){
				
				$this->setSession('username', $username);
				$this->setSession('kindOfWork', 'manager');
				if( $type=='manager')	$type = 'main';
				
				redirect($type);
			}
			$today = strtolower( date("D") ); 
			
			$return = FALSE;
			
			foreach( $member_xml->children() as $member){
				
				if( strcmp( trim(strtolower($member['user'])), $username) == 0 && 
					strcmp(trim(strtolower($member['pass'])), strtolower($password)) == 0 && 
					(strlen ($member['type']) > 2) ){

						switch($type){

							case "drink":
								if( strpos($member['type'], 'manager')!== false ){
									$this->setSession('username', $username);
									$this->setSession('kindOfWork', 'manager' );
								}else 	
									if( strpos($member['type'], 'waiter')!== false){
										$this->setSession('username', $username);
										$this->setSession('kindOfWork', 'waiter' );											
									}else
										if( strpos($member['type'], 'cashier')!== false){
											$this->setSession('username', $username);
											$this->setSession('kindOfWork', 'cashier' );											
										}else{
											$type = "login";
										}
								redirect("kitchen/drink"); 
							break;	

							case "kitchen":
								if( strpos($member['type'], 'manager')!== false ){
									$this->setSession('username', $username);
									$this->setSession('kindOfWork', 'manager' );
								}else 	
									if( strpos($member['type'], 'kitchen')!== false){
										$this->setSession('username', $username);
										$this->setSession('kindOfWork', 'kitchen' );											
									}else{
										$type = "login";
									}
								redirect($type); 
							break;

							case "waiter":
									if( strpos($member['type'], 'manager')!== false ){
										$this->setSession('username', $username);
										$this->setSession('kindOfWork', 'manager' );
									}else 	
										if( strpos($member['type'], 'cashier')!== false && strpos($member['cashier_time'], '-'.$today)!== false){
											$this->setSession('username', $username);
											$this->setSession('kindOfWork', 'cashier' );											
										}else 	
											if( strpos($member['type'], 'waiter')!== false && strpos($member['waiter_time'], '-'.$today)!== false){
												$this->setSession('username', $username);
												$this->setSession('kindOfWork', 'waiter' );	
											}
									
									$server_page = $this->gettingConfig("server_page");
									if( strtolower(trim($server_page)) == 'waiter' )
										$type = 'waiter';
									else{
										$type = 'server';
									}			
									
									redirect($type); 
								break;
							
							case "cashier":
									if( strpos($member['type'], 'manager')!== false ){
										$this->setSession('username', $username);
										$this->setSession('kindOfWork', 'manager' );
									}else 	
										if( strpos($member['type'], 'cashier')!== false && strpos($member['cashier_time'], '-'.$today)!== false){
											$this->setSession('username', $username);
											$this->setSession('kindOfWork', 'cashier' );											
										}else{
											$type = "login";
										}
										
									redirect($type); 
								break;	

							case "manager":
									if( strpos($member['type'], 'manager')!== false ){
										$this->setSession('username', $username);
										$this->setSession('kindOfWork', 'manager' );
									}else{
											$type = "login";
										}
									redirect($type); 
								break;
						}
					
				}
			}	
		}	

		$this->data['restaurant_name'] = ucfirst($this->gettingConfig("retaurant_name"));
		
		$this->_display('login');
	}
	
	public function logOut()
	{
		//$this->deleteSession('username');
		//$this->deleteSession('kindOfWork');
		
		$this->destroySession();
		redirect('login');
	}
}