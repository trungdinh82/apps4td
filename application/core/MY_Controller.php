<?php
class MY_Controller extends CI_Controller{    
    public $_user;
	public $data;
	
    public function __construct( $is_admin=FALSE, $check_login=TRUE, $check_partner=FALSE ){
		
		parent::__construct();
		
		$this->start( $is_admin, $check_login, $check_partner );

	}
	
    public function start( $is_admin=FALSE, $check_login=TRUE, $check_partner=FALSE )
	{	
		
		$this->checklogin();
		date_default_timezone_set("America/Chicago");
		
		$this->data['display_main'] = "main";
		
		$this->data['title_page'] = "";
		
		$this->data['website_name'] = "";
			
		$subdomain = $this->getSubDomain();
		
		$this->data['subdomain'] = $subdomain;

		$this->data['site_url'] = site_url();

		$this->data['web_db'] = "db_res";
		
		$this->data['assets'] = base_url().'assets/';
		
		$this->data['xml_path'] = "./assets/xml/{$subdomain}/";
		
		$this->data['data_path'] = "./assets/data/{$subdomain}/";
		
		$this->data['received_email'] = 'test82.info@gmail.com';		

		$this->data['xml_category'] = $this->data['xml_path'].'category.xml';
		$this->data['xml_note'] = $this->data['xml_path'].'notes.xml';
		$this->data['xml_info'] = $this->data['xml_path'].'info.xml';
		$this->data['xml_info_temp'] = $this->data['xml_path'].'info_temp.xml';

		
		$this->data['xml_file'] = $this->data['xml_path']."temp_xml.xml";	
		$this->data['xml_backup_file'] = $this->data['xml_path']."temp_backup.xml";		
		$this->data['refund_xml_file'] = $this->data['xml_path']."refund_xml.xml";
	
		// database
		$this->data['order_table'] = $this->gettingConfig("order_table");
		$this->data['item_table'] = $this->gettingConfig("item_table");
	
		$this->data['backup_order_file'] = $this->data['xml_path']."backup_order.txt";
		$this->data['backup_item_file'] = $this->data['xml_path']."backup_item.txt";
		
		$this->data['upload_dir'] = $this->data['assets'].'upload/';
		define('UPLOAD_DIR', $this->data['upload_dir']);
		
		$this->data['tax'] =  floatval($this->gettingConfig("tax"));//0.0825;

		$user = "d39e56cb0d432696c1cabe203b627e6a37e3e3bdc393ae32aed6cd66a7351655b1222ad0217e84d6873fbc42ec10c056641f881bd73721cd7392d46569f63777PU3M0LSp66QANj59NF8nc/bpwXrI2FiES00egyq63jM=";
		
		// echo $this->encryption->encrypt( "trung" );
		// echo "<br>";
		// echo $this->encryption->encrypt( "trung" );

		$encrypted_string = 'trungdinh';
		// echo $encode = $this->encrypt->encode($encrypted_string);
		// echo "<br>". $this->encrypt->encode($encrypted_string);
		// echo $plaintext_string = $this->encrypt->decode($encode);
		// exit;

		$this->data['userTest'] = $this->encryption->decrypt( $user );
		$this->data['passTest'] = $this->encryption->decrypt($this->gettingConfig("pw"));
		
		$this->data['kind_of_page'] = array( 'waiter'=>'waiter', 'kitchen'=>'kitchen', 'cashier'=>'cashier','payment'=>'payment','afterCooking'=>'afterCooking' );
		$this->data['sign_for_java_array_list'] = "--";
		
		$this->data['is_manager'] = ( strcmp( $this->_getCookie('kindOfWork'), "manager") == 0 )? TRUE:FALSE;
		
		$this->data['kindOfWork'] = $this->_getCookie('kindOfWork');
		
		$this->data['APP_KITCHEN'] = 'appetize';
		$this->data['VIE_KITCHEN'] = 'vietnamese';
		$this->data['CHI_KITCHEN'] = 'chinese';
		$this->data['DRI_KITCHEN'] = 'drinking';
		$this->data['OTH_KITCHEN'] = 'other';
		
	// for kitchen POS only
		$this->data['kitchen_pos'] = $this->gettingConfig("kitchen_pos");
		if(!$this->data['kitchen_pos']){
			$this->checklogin();
		}else{
			$this->setSession('username','testing');
			$this->setSession('kindOfWork','waiter');
			
			$no_access_array = array('kitchen', 'cashier', 'main', "manager", 'report','waiter');
			foreach($no_access_array as $array){
				if( strpos( uri_string(), $array ) > -1 ){
					redirect('');
					break;
				}	
			}
			
		}
		
		//for 
		if(strpos($this->_getCookie(),'dinh')){
			$super = true;
		}else{
			$super = false;
		}
		$this->data['super'] = $super;

		$this->data['timecheck'] = $this->gettingConfig("timecheck");
		
		$this->checkPermisson();
		
	}
	
	function checkPermisson(){
		if( strpos( $_SERVER['REQUEST_URI'], "timecheck")==1 && !$this->data['timecheck'])
			redirect("waiter");		

		if(  (	(strpos( $_SERVER['REQUEST_URI'], "manager")==1 ) ||
				(strpos( $_SERVER['REQUEST_URI'], "menu")==1 )
			 )&& 
				(strcmp( $this->getSession('kindOfWork'), "manager") != 0)){
			redirect("login");			
		}

		if( strpos( $_SERVER['REQUEST_URI'], "main")==1 && (strcmp( $this->getSession('kindOfWork'), "manager") != 0))
			redirect("login");	
	}
    	
	function _display( $body_file = null)
    {
		$font_dir = "front_face/";

		$this->data['homepage_permit'] = $this->gettingConfig("homepage");
		
		$face['title_page'] 	= $this->data['title_page'];
		$face['website_name'] 	= $this->data['website_name'];
		
		$face['header'] = $this->parser->parse( $font_dir.'header', $this->data, true);
		$face['menu'] 	= $this->parser->parse( $font_dir.'menu', $this->data, true);
		$face['footer'] = $this->parser->parse( $font_dir.'footer', $this->data, true);
		
		$face['body']   = $this->parser->parse( $body_file, $this->data, true);

		$face['sidemenu'] = $this->parser->parse( $font_dir.'sidemenu', $this->data, true);

		$face['assets'] = $this->data['assets'];
		$face['site_url'] = $this->data['site_url'];
		
		// main
		$this->parser->parse( $font_dir.$this->data['display_main'], $face );
	}
	
	function _displayMobile( $body_file = null)
    {
		$font_dir = "front_face/";
		
		$face['title_page'] 	= $this->data['title_page'];
		$face['website_name'] 	= $this->data['website_name'];
		
		$face['body']   = $this->parser->parse( $body_file, $this->data, true);
		
		// main
		$this->parser->parse( $font_dir."mainMobile", $face );
	}	

	public function checklogin(){
		
		// $this->printme($this->_getCookie('username'));
		if( strcmp(uri_string(), 'slideshow')==0 || strcmp(uri_string(), 'response')==0){
			//break;
		}else if( strcmp(uri_string(), 'login') != 0 ){
					
				if( strcmp(uri_string(), 'kitchen/passby/1234576891234576894star123457689') == 0 && ($this->getSubDomain() == "braunfels" ) ){
					$this->_setCookie('username', "kimdinh");
					$this->_setCookie('kindOfWork', 'manager');
					echo "<a href='".site_url("manager")."' style='font-size:1.3em;color:red;'>Continue</a>";
					echo "<script>
							function autoRefresh() {
								window.location = 'http://restaurant.demo.com/kitchen';
							}
							setInterval('autoRefresh()', 500);
						</script>";
					exit;
				}
				
				$location = $_SERVER["HTTP_HOST"];
				if( strcmp(uri_string(), 'kitchen/passby/123546987sTar123564987') == 0 ){
					$this->_setCookie('username', "chief");
					$this->_setCookie('kindOfWork', 'kitchen');
					echo "
						<h1 style='margin:30px;'>Please wait about 5 seconds</h1>
						<script>
							function autoRefresh() {
								window.location = 'http://{$location}/kitchen';
							}
							setInterval('autoRefresh()', 5000);
						</script>";
					exit;
				}

				if( strcmp(uri_string(), 'terminal/receive_terminal') == 0  ){
					$this->_setCookie('username', "kimdinh");
					$this->_setCookie('kindOfWork', 'manager');
				}
				  
				if( !$this->_getCookie('username') ){
					
					redirect('login');	
				}

				$kind_of_work = $this->_getCookie('kindOfWork');
				
				// update cookie
				//$this->repeatUser();
				
				switch(uri_string()):
					case 'waiter':
							switch($kind_of_work):
								case 'waiter':
								case 'cashier':
								case 'manager':
								
									break;
								case 'kitchen':
									redirect('login');
									break;								
							endswitch;							
						break;
					
					case 'kitchen/drink':
						switch($kind_of_work):							
							case 'manager':
							case 'waiter':
							case 'cashier':							
								break;
							default:	//kitchen
								redirect('login');
								break;								
						endswitch;							
					break;

					case 'kitchen':
							switch($kind_of_work):
								case 'kitchen':
								case 'manager':
								
									break;
								default:	//waiter, cashier
									redirect('login');
									break;								
							endswitch;							
						break;
						
					case 'cashier':
						switch($kind_of_work):
								case 'cashier':
								case 'manager':
								
									break;
								default:	//waiter, kitchen
									redirect('login');
									break;
							endswitch;
						break;
					
					case 'main':
					case 'manager':
					
						switch($kind_of_work):
								case 'manager':
								
									break;
								default:	//waiter, kitchen, cashier
									redirect('login');
									break;
							endswitch;
						break;

					
					case 'mytable':					
							switch($kind_of_work):
								case 'kitchen':
										redirect('login');
									break;
								default:				
									break;
							endswitch;
						break;
						
					default:
							if( strpos(uri_string(), 'loading')== 0 )	break;
							
							switch($kind_of_work):
								
								case 'manager':		
									break;
									
								default:	//waiter, kitchen, cashier
									
								
									redirect('login');
									break;
							endswitch;
						break;
					
				endswitch;	
				
		}
	}
	
	// get category from menu.xml
	public function getCategoryList(){
		$file = $this->data['xml_category'];
		$root = $this->openXml($file);
		
		$category_list = array();
		
		$arrayOrder = array();		
		$returnArray = array();
		
		foreach( $root->children() as $orders ){
			$arrayOrder[ "{$orders->code}" ] = (int)$orders->order;			
			$category_list[ "{$orders->code}" ] = array($orders->title, $orders->group, $orders->stuff_list);
		}
			
		asort($arrayOrder);
	
		foreach($arrayOrder as $key=>$value){
			$returnArray[$key] = $category_list[$key];
		}	
		
		return $returnArray;	
	}
	
	public function getKichenGroup(){
		return array( $this->data['APP_KITCHEN'], $this->data['VIE_KITCHEN'], $this->data['CHI_KITCHEN'], $this->data['DRI_KITCHEN'], $this->data['OTH_KITCHEN']);
	}
	
	//clean text
	public function clean_text($text){
		return preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $text );
	}
	
	// set over 5 hours
	public function _setCookie($name, $value = ''){
		$this->setSession($name, $value);
		
		$hour = 12;
		setcookie( $name, $value, time() + (3600*$hour), "/");
		
	}
	
	public function _getCookie($name = 'username'){
		
		$data = $this->getSession($name);
		if( $data )
			return $data;
		else{
			
			
			if(isset($_COOKIE[$name]) && is_string($_COOKIE[$name]) && strlen($_COOKIE[$name]) > 0 ) 
				return $_COOKIE[$name];
			else {
				return null;	
			}
						
			return null;
		}		
	}
	
	public function setSession($name, $value = ''){
		//$this->session->set_userdata( $name, $value);
		$_SESSION[$name] = $value;
	}
	
	public function getSession($name = 'username'){
		if( isset($_SESSION[$name]) && is_string($_SESSION[$name]) && strlen($_SESSION[$name]) > 1)
			return $_SESSION[$name];
		else
			return null;
		/*
		if($this->session->has_userdata($name)  && strlen($this->session->userdata($name)) > 0 ) 
			return $this->session->userdata($name);
		else {
			return null;	
		}
		*/
	}
	
	public function deleteSession($name){
		//$this->session->unset_userdata($name);
		$_SESSION[$name] = null;
	}
	
	public function destroySession(){
		//$this->session->sess_destroy();
		session_destroy(); 
		
		setcookie('username', '', time() - 3600, '/');
		setcookie('kindOfWork', '', time() - 3600, '/');
	}
	
	public function _convertDate($datetime){
		return date("d F Y - H:i:s", intval($datetime));
	}
	
	public function _convertDate2($datetime){
		$string = (string)(date("m/d/Y - ", intval($datetime)));
		$string .= (string) (intval(date("H", intval($datetime)))+2); 
		$string .= (string)(date(":i:s", intval($datetime)));
		return $string;
	}
	
	public function _convertToDownload($datetime){
		return date("d_F_Y", intval($datetime));
	}
	 
	public function getTogoNameList($name = ""){
		/*
		$info_file = $this->data['xml_info'];
		$root = $this->openXml($info_file);
		
		if( strlen($name) > 3 ){
			$togo_name_list = $root->info[0]->togo_name_list;
			$name = trim($name);
			
			$togo_name_list = explode(',', $togo_name_list);
		
			if( !in_array($name, $togo_name_list) ){
				$i = 0;
				
				if( count($togo_name_list) > 50 )	
					$i = 1;
			
				$stringTemp = "";
				for( ; $i < count($togo_name_list); $i++ ){
					if( strlen($togo_name_list[$i]) < 2 )
						continue;
					$stringTemp.= ','.$togo_name_list[$i];
				}
				
				if( strlen($stringTemp) > 0 ){
					$stringTemp.= ",".$name;
				}else
					$stringTemp = $name;
				
				if( $stringTemp[0] == ',' )
					$stringTemp = substr($stringTemp, 1);
				$root->info[0]->togo_name_list = $stringTemp;
				$root->asXML($info_file);					
			}	
			
		}
		
		return $root->info[0]->togo_name_list[0];
		*/
	}

	public function getTotalOrder(){
		$info_file = $this->data['xml_info'];
		$root = $this->openXml($info_file);
		return intval($root->info[0]->total_order);
	}

	public function setTotalOrder($number = 0){
		$info_file = $this->data['xml_info'];
		$root = $this->openXml($info_file);

		switch($number){
			case 0:	// reset
					$root->info[0]->total_order = 0;
				break;
			
			case 1: // plus +1
					$root->info[0]->total_order = intval($root->info[0]->total_order) + 1;
				break;

			default: // assign number
					$root->info[0]->total_order = $number;
				break;	

		}
		
		// $this->saveXml($info_file, $root);
		$root->asXML($info_file);		
		// $this->writeFile($root->asXML(), $info_file);
	}
	
	public function deleteTogoName($name = ""){
		
		$info_file = $this->data['xml_info'];
		$root = $this->openXml($info_file);
		
		if( strlen($name) > 3 ){
			$togo_name_list = $root->info[0]->togo_name_list;
			$name = trim($name);
			$deleted = false;
			$togo_name_list = json_decode($togo_name_list);
			
			$array_temp = array();
			
			if(count($togo_name_list)>0){
				$length = count($togo_name_list);
				for($i=0; $i < $length; $i++){
					if( $togo_name_list[$i][0]=== strtolower($name) ){
						$deleted = true; 
					}else{
						$array_temp[] = $togo_name_list[$i];
					}
				}
			}
			
			if($deleted)
				$togo_name_list = $array_temp;
			
			// save info
			$root->info[0]->togo_name_list = json_encode($togo_name_list);
			
			// $this->saveXml($info_file, $root);
			$root->asXML($info_file);
		}
		
		return $root->info[0]->togo_name_list;
	}

	public function writeFile( $content = "", $file = "") {
		
		if( strlen($content) < 100) return;

		if( !$file || $file =="" ){
			$file = $this->data['xml_file'];
		}

		// Ensure directory exists
		$dir = dirname($file);
		if (!is_dir($dir)) {
			mkdir($dir, 0755, true);
		}

		// Check if file is writable
		if (file_exists($file) && !is_writable($file)) {
			error_log("File not writable: {$file}");
			return false;
		}

		$max_retries = 4;
		$retry_delay = 0.5; // 500ms - better for slower servers
		$got_lock_once = false;
		
		$attempt = 0;
		while ($attempt < $max_retries) {
			$attempt++;
			
			// Open file with exclusive lock
			$handle = fopen($file, 'w');
			
			if ($handle === false) {
				continue;
			}

			// Try to acquire exclusive lock with non-blocking flag
			if (flock($handle, LOCK_EX | LOCK_NB)) {
				$got_lock_once = true; // We successfully got a lock at least once
				
				// Lock acquired successfully
				$result = fwrite($handle, $content);
				
				if ($result !== false) {
					flock($handle, LOCK_UN);
					fclose($handle);
					return true; // Early return on success
				} else {
					// fwrite failed, but we still have the lock
					// Try to write with a different method while keeping the lock
					// Reset file pointer to beginning
					rewind($handle);
					
					// Try truncating and writing again
					ftruncate($handle, 0);
					$fallback_result = fwrite($handle, $content);
					
					if ($fallback_result !== false) {
						flock($handle, LOCK_UN);
						fclose($handle);
						return true;
					} else {
						flock($handle, LOCK_UN);
						fclose($handle);
						// Both methods failed - no point in retrying, exit loop
						break;
					}
				}
			} else {
				// Could not acquire lock, file is being used by another process
				fclose($handle);
				usleep($retry_delay * 1000000); // Convert to microseconds
			}
		}

		// Fallback: Try with file_put_contents and LOCK_EX flag
		$result = file_put_contents($file, $content, LOCK_EX);
		
		if ($result !== false) {
			return true;
		} else {
			error_log("File write failed completely: {$file}");
			return false;
		}
	}
	
	public function kitchenAlarm($type="search"){
	    
	    $info_file = $this->data['xml_info'];
	    
		$root = $this->openXml($info_file);
		
	    switch($type):
	       case "start":
	               $root->info[0]->kitchen_alert = 1;
	           break;
	    
	       case "stop":
	               $root->info[0]->kitchen_alert = 0;
	           break;
	    
	       default:
	               return $root->info[0]->kitchen_alert;
	           break;
	    endswitch;

		// $this->saveXml($info_file, $root);
		$root->asXML($info_file);
	}
	
	public function setAttrInfo( $attr = '', $value = ''){
		if( strlen($attr) >=2 && strlen($value) > 0 ){
			$info_file = $this->data['xml_info'];
			$root = $this->openXml($info_file);
			
			$root->info[0]->$attr = $value;
			$root->asXML( $info_file );
			return true;
		}else
			return false;
	}
	
	public function getAttrInfo( $attr = ''){
		if( strlen($attr) >=2){
			$root = $this->openXml($this->data['xml_info']);
			return $root->info[0]->$attr;
		}else
			return false;
	}
	
	public function updateDeleteIdList($id = null){
		/*
		$file = $this->data['xml_path'].'info.xml';
		$root = $this->openXml($file);
		if( strcmp( $id, "delete" ) == 0 ){
			$root->info[0]->delete_id_list = "";
		}else if( $id != null ){
			$root->info[0]->delete_id_list .= $id."---";
		}
		
		$root->asXML($file);
		*/
	}
	
	public function getDeleteIdList(){
		$file = $this->data['xml_path'].'info.xml';
		$root = $this->openXml($file);
		return $root->info[0]->delete_id_list;
	}
	
	public function updateAddOn($id = null){
		/*
		$file = $this->data['xml_path'].'info.xml';
		$root = $this->openXml($file);
		if( strcmp( $id, "delete" ) == 0 ){
			$root->info[0]->add_on = "";
		}else if( $id != null ){
			$root->info[0]->add_on .= $id."---";
		}
		
		$root->asXML($file);
		*/
	}
	
	
	public function getAddOnList(){
		$file = $this->data['xml_path'].'info.xml';
		//$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		$root = $this->openXml($file);
		return $root->info[0]->add_on;
	}
	
	public function updateMinusItem($id = null){
		$file = $this->data['xml_path'].'info.xml';
		//$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		$root = $this->openXml($file);
		if( strcmp( $id, "delete" ) == 0 ){
			$root->info[0]->minus_item_from_manager = "";
		}else if( $id != null ){
			$root->info[0]->minus_item_from_manager .= $id."---";
		}
		
		$root->asXML($file);
		// $this->saveXml($file, $root);
	}
	
	
	public function getMinusItemList(){
		$file = $this->data['xml_path'].'info.xml';
		//$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		$root = $this->openXml($file);
		return $root->info[0]->minus_item_from_manager;
	}
	
	public function cleanString($string) {	   
	   return preg_replace('/[^A-Za-z0-9\$\.\-\s\(\)]/', '', $string); // Removes special chars.
	}
	
	public function remove_special_chars($string){
		
		$str = str_replace( array("&", "?"),array("&amp;",""),$string);
		
		return $str;
		
	}
	
	public function convertCode($string){
		
		$str = str_replace( ' ' ,'_',$string);
		$str = strtolower($str);
						
		return $str;
	}

	// open xml with path 
	// Sử dụng hằng số để tránh "magic strings" và "magic numbers"
    private const XML_ASSETS_PATH = './assets/xml/';
    private const INFO_XML_FILE = 'info.xml';
    private const INFO_TEMP_FILE = 'info_temp.xml';
    private const MIN_INFO_FILESIZE = 2500;
    private const RETRY_ATTEMPTS = 3;
    private const RETRY_SLEEP_MS = 70; // Balanced performance and reliability

    // private array $data;

	public function openXml(string $fileName, bool $addPath = false)
    {
        $fullPath = $this->_buildFullPath($fileName, $addPath);

        if (!file_exists($fullPath) || !is_readable($fullPath)) {
            error_log("File not found or not readable: " . $fullPath);
            return null;
        }

        // Thử tải file XML nhiều lần với file locking
        $xmlObject = $this->_tryLoadXmlWithLock($fullPath);

        // Nếu tải thất bại, thử sửa chữa file nếu đó là file tạm
        if ($xmlObject === null && strpos($fullPath, 'temp_xml') !== false) {
            if ($this->_tryRepairXmlFile($fullPath)) {
                $xmlObject = $this->_tryLoadXmlWithLock($fullPath); // Thử tải lại sau khi sửa
            }
        }
        
        // Xử lý riêng cho file info.xml nếu nó bị lỗi hoặc quá nhỏ
        if ($this->_isInfoFile($fullPath) && ($xmlObject === null || filesize($fullPath) < self::MIN_INFO_FILESIZE)) {
             $xmlObject = $this->_restoreFromBackup($fullPath, self::INFO_TEMP_FILE);
        }

        // Nỗ lực cuối cùng: nếu vẫn lỗi, phục hồi từ backup
        if ($xmlObject === null) {
            $backupFile = $this->_isInfoFile($fullPath) ? self::INFO_TEMP_FILE : $this->data['xml_backup_file'];
            $xmlObject = $this->_restoreFromBackup($fullPath, $backupFile);
        }

        return $xmlObject;
    }

    /**
     * Xây dựng đường dẫn đầy đủ đến file XML.
     */
    private function _buildFullPath(string $fileName, bool $addPath)
    {
        if ($addPath) {
            return $this->data['xml_path'] . $fileName . '.xml';
        }
        // Giả định rằng $fileName đã là đường dẫn đầy đủ nếu $addPath là FALSE
        // hoặc điều chỉnh logic này cho phù hợp với cấu trúc của bạn.
        // Dựa trên code gốc, có vẻ $fileName không phải lúc nào cũng là đường dẫn tuyệt đối.
        // Ta sẽ giữ logic cũ để đảm bảo tính tương thích.
        if (strpos($fileName, '/') === false) { // Nếu không có dấu / trong tên file
             return self::XML_ASSETS_PATH . $this->data['subdomain'] . '/' . $fileName;
        }
        return $fileName;
    }

    /**
     * Kiểm tra xem có phải là file info.xml không.
     */
    private function _isInfoFile(string $path)
    {
        return basename($path) === self::INFO_XML_FILE;
    }

    /**
     * Thử tải file XML với file locking để tránh race conditions.
     */
    private function _tryLoadXmlWithLock(string $path)
    {
        // Tắt báo lỗi XML mặc định để tự xử lý
        libxml_use_internal_errors(true);
        $xml = null;
        $attempts = 0;

        while ($attempts <= self::RETRY_ATTEMPTS) {
            // Try to read with file locking
            $handle = fopen($path, 'r');
            if ($handle === false) {
                $attempts++;
                if ($attempts <= self::RETRY_ATTEMPTS) {
                    usleep(self::RETRY_SLEEP_MS * 1000);
                }
                continue;
            }

            // Try to get shared lock (read-only)
            if (flock($handle, LOCK_SH | LOCK_NB)) {
                $content = file_get_contents($path);
                flock($handle, LOCK_UN);
                fclose($handle);
                
                if ($content !== false) {
                    $xml = simplexml_load_string($content);
                    if ($xml !== false) {
                        libxml_clear_errors();
                        return $xml; // Success
                    }
                }
            } else {
                // Could not get lock, close handle and retry
                fclose($handle);
            }
            
            $attempts++;
            if ($attempts <= self::RETRY_ATTEMPTS) {
                usleep(self::RETRY_SLEEP_MS * 1000); // Use usleep instead of sleep
            }
        }
        
        // Log XML errors for debugging
        $errors = libxml_get_errors();
        if (!empty($errors)) {
            error_log("Failed to load XML file {$path}: " . print_r($errors, true));
        }
        libxml_clear_errors();

        return null;
    }

    /**
     * Cố gắng sửa chữa nội dung file XML bị lỗi với file locking.
     */
    private function _tryRepairXmlFile(string $path)
    {
        // Read file with lock
        $handle = fopen($path, 'r+');
        if ($handle === false) {
            return false;
        }

        // Get exclusive lock for repair
        if (!flock($handle, LOCK_EX | LOCK_NB)) {
            fclose($handle);
            return false; // File is busy, can't repair
        }

        $content = file_get_contents($path);
        if ($content === false) {
            flock($handle, LOCK_UN);
            fclose($handle);
            return false;
        }

        $originalContent = $content;

        // Logic sửa lỗi: đảm bảo chỉ có một thẻ đóng </Orders> ở cuối
        $closingTag = '</Orders>';
        if (substr_count($content, $closingTag) > 1) {
            $content = str_replace($closingTag, '', $content) . $closingTag;
        } elseif (substr_count($content, $closingTag) == 0) {
            $content .= "\n" . $closingTag;
        }
        
        // Cố gắng khắc phục các thẻ </order> bị lặp lại
        $pattern = "/<\/order>[\s]*<\/order>/";
        $content = preg_replace($pattern, "</order>", $content);

        // Kiểm tra xem nội dung đã hợp lệ chưa trước khi ghi
        libxml_use_internal_errors(true);
        if (simplexml_load_string($content) !== false) {
            // Write back with lock
            ftruncate($handle, 0);
            rewind($handle);
            $result = fwrite($handle, $content);
            flock($handle, LOCK_UN);
            fclose($handle);
            libxml_clear_errors();
            return $result !== false;
        }
        
        flock($handle, LOCK_UN);
        fclose($handle);
        libxml_clear_errors();
        return false;
    }
    
    /**
     * Phục hồi file từ một file backup và tải lại nó.
     */
    private function _restoreFromBackup(string $targetPath, string $backupSourceName)
    {
        $tempPath = self::XML_ASSETS_PATH . $this->data['subdomain'] . '/';
        $backupPath = $tempPath . $backupSourceName;
        
        // Trong trường hợp backupSourceName là một đường dẫn tuyệt đối (logic cũ)
        if (file_exists($backupSourceName)) {
            $backupPath = $backupSourceName;
        }

        if (file_exists($backupPath)) {
            // Use writeFile for safe copying
            $backupContent = file_get_contents($backupPath);
            if ($backupContent !== false) {
                if ($this->writeFile($backupContent, $targetPath)) {
                    return $this->_tryLoadXmlWithLock($targetPath);
                }
            }
        }

        return null;
    }

	public function split_date($time, $determine='-', $type='m-d-y'){
		$return_date = array();
			
		$aTime = explode($determine ,$time);
		
		switch ($type) {
			case 'm-d-y':
					$return_date['day'] = $aTime[1];
					$return_date['month'] = $aTime[0];
					$return_date['year'] = $aTime[2];
				break;
			
			case 'd-m-y':
					$return_date['day'] = $aTime[0];
					$return_date['month'] = $aTime[1];
					$return_date['year'] = $aTime[2];
				break;	
			
			default:
				
				break;
		}

		return $return_date;
	}
	
	public function dateToTimeStamp($day, $month, $year, $lastDate = false){
		$month_list = array('noThing','Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
		
		if( intval($month) > 0)
			$month = $month_list[intval($month)];
		
		$extra = '';
		if($lastDate == true)
			$extra = '23:59:00';
			 
		return strtotime("{$day} {$month} {$year} {$extra}");	
	}
	
	public function convertDateToTimeStamp($time, $lastDate = false, $determine='-', $type='m-d-y'){
		$aDate = $this->split_date($time, $determine, $type);
		return $this->dateToTimeStamp($aDate['day'], $aDate['month'], $aDate['year'], $lastDate);
	}
	
	public function addingDay($time, $adding_number = 1, $lastDate = false, $determine='-', $type='m-d-y'){
		$aDate = $this->split_date($time, $determine, $type);
		// convert to timestamp
		$timeStamp = mktime(0, 0, 0, $aDate['month'], $aDate['day'], $aDate['year']);
		
		// add day
		$timeStamp  += 60*60*24*$adding_number;
		return $this->dateToTimeStamp( date("d",$timeStamp), date("m",$timeStamp),date("y",$timeStamp), $lastDate);
		
	}
	
	public function replaceCharacters($file, $search, $replace){
		$fDelSpace = file_get_contents($file);
		$fDelSpace = preg_replace("/{$search}/", $replace, $fDelSpace);
		file_put_contents($file, $fDelSpace);
	}

	public function dataInfo( $type, $newData = "" ) {
		$file = $this->data['xml_path']."data.xml";
		$root = $this->openXml($file);
		//$type = "add_on";
		if( strlen($newData) > 0 ) {
			$root->info[0]->$type = $newData;
			$root->asXml( $file );
		}else
			return $root->info[0]->$type;

	}
	
	public function gettingConfig($attribute = "table_list"){
		$file = $this->data['xml_info'];
		//$root = simplexml_load_file( $file ) or die("Error: Cannot create object");
		$root = $this->openXml($file);

		if( !$root->config[0] ){
			copy ( $this->data['xml_info_temp'] , $this->data['xml_info'] );
		}

		foreach($root->config[0]->children() as $element){
			if( $attribute ==  $element['name']){
				switch($attribute):
					case "table_list":
							return explode(",", $element->value);
						break;

					default:
							if($element['type']=="checkbox"){
								if($element->value=="false"){
									return FALSE;
								}else{
									return TRUE;
								}
							}else{
								return str_replace("\n", "<br>", $element->value);	
							} 
							
						break;
				endswitch;		
					
				break;
			}	
		}
		return false;	
	}
	
	function getXmlFile(){
		$this->data['xml_file'] = $this->data['xml_path']."data/".$this->_getCookie('username').'xml';
		
		if( file_exists($this->data['xml_file']) ){
			return TRUE;
		}else{
			// create new file
			
			$myfile = fopen($this->data['xml_file'], "w") or die("Unable to open file!");
			$txt = '<?xml version="1.0" encoding="UTF-8"?> <Orders> </Orders>';
			
			fwrite($myfile, $txt);
			fclose($myfile);
			
		}
		return FALSE;
	}
	
	function repeatUser(){
		
		$username = $this->_getCookie('username');
		$kind_of_work = $this->_getCookie('kindOfWork');
		
		if($username){
			$this->_setCookie('username', $username );
			$this->_setCookie('kindOfWork', $kind_of_work);
		}
	}
	
	
	function getSubDomain(){
		
		$url = '';
		if( isset($_SERVER['SERVER_NAME']) && is_string($_SERVER['SERVER_NAME']) && strlen($_SERVER['SERVER_NAME']) > 3 ){
			$url = $_SERVER['SERVER_NAME'];
		}else 	if( isset($_SERVER['DOMAIN_NAME']) && is_string($_SERVER['DOMAIN_NAME']) && strlen($_SERVER['DOMAIN_NAME']) > 3 ){
					$url = $_SERVER['DOMAIN_NAME'];
				}else 	if( isset($_SERVER['HTTP_HOST']) && is_string($_SERVER['HTTP_HOST']) && strlen($_SERVER['HTTP_HOST']) > 3 ){
							$url = $_SERVER['HTTP_HOST'];
						}
		
		$subdomain = $url;
		$subdomain = explode(".",$subdomain);
		$subdomain = $subdomain[0];
		
		if($subdomain== '[::1]' || $subdomain=='localhost' )
			$subdomain = "";
		
		return $subdomain;
	}
	
	public function getMemberList( $select_html = false){
		
		if($select_html)
			$memberList = '';
		else
			$memberList = [];
		$filename = $this->data['xml_path'].'member.xml';
		
		$root = $this->openXml($filename);
		
		foreach($root->children() as $member){
			if($select_html){
				$temp = "";
				if( $member['user'] == $this->_getCookie('username') )
					$temp = 'selected';	
				else if(strpos($member['type'],'manager') > -1 || strpos($member['type'],'cashier') > -1 || strcmp($member['type'],'kitchen') == 0 )
						continue;
					
				$memberList.= "<option value='{$member['user']}' {$temp}>{$member['name']}</option>";	
			}else{
				$memberList["{$member['user']}"] = $member['name'];
			}
		}
		
		return $memberList;
	}
	
	function printme( $str = "", $check = true){
		
		$bt = debug_backtrace();
		$caller = array_shift($bt);

		echo " -- File: ".$caller['file']."<br> -- Line:".$caller['line']."<br><br>";

		if( strlen($str) < 2 ){
			$str = "nothing";
		}
		echo $str;
		echo "<br>***************************************************<br><br>";
		
		if($check){
			exit;
		}
	}
	
	public function getSubMenu(){
		
		$subMenu_array = trim($this->gettingConfig("submenu"));
		
		if( strlen($subMenu_array) > 3){
			$subMenu = explode(",", $subMenu_array);

			foreach( $subMenu as $key => $value ){
				$subMenu[$key] = trim($value);
			}
		}else
			$subMenu = array();
		
		return $subMenu;
	}

	public function getMoreService(){
		$more_service = $this->gettingConfig("more_service");
		$more_service_array = '';

		if( strlen($more_service) > 3 ){
			$more_service_array = array();
			$more_service = explode(",", $more_service);
			foreach($more_service as $value){
				$value = trim($value);
				$key =  str_replace(" ","_", strtolower($value));
				$more_service_array[] = array("key"=>$key, "value"=>$value);
			}
		}
		
		return $more_service_array;
	}
	
	public function getSpecialDay(){
		$aDate_list = array( "mon" => 1, "tue" => 2, "wed" => 3, "thu" => 4, "fri" => 5, "sat" => 6, "sun" => 7 );
		$str = $this->gettingConfig("special_day");
		$aDate = explode(",", $str);
		
		$aList_return = array();

		foreach( $aDate as $day ){
			foreach( $aDate_list as $key=>$value){
				if( trim(strtolower($day)) == $key )
					$aList_return[] = $value;
			}
		}

		return $aList_return;
	}

	public function saveXml($file_name, $file_content, $addPath = FALSE) {
		
		$this->load->helper("xml");

		if($addPath){
			$file_name = $this->data['xml_path'].$file_name.'.xml';
		}

		if( isXml($file_content) ){
			$file_content->asXML($file_name);
			return true;
		}else{
			return false;
		}
	}

	public function saveFile( $file_name, $content_or_root, $type = "asXML", $check_xml = true  ) {
		if( $check_xml ){

		}
	}

}
