<?php

	function split_date($time, $determine='-', $type='m-d-y'){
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
	
	function dateToTimeStamp($day, $month, $year, $lastDate = false){
		$month_list = array('noThing','Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
		
		if( intval($month) > 0)
			$month = $month_list[intval($month)];
		
		$extra = '';
		if($lastDate == true)
			$extra = '23:59:00';
			 
		return strtotime("{$day} {$month} {$year} {$extra}");	
	}
	
	function convertDateToTimeStamp($time, $lastDate = false, $determine='-', $type='m-d-y'){
		$aDate = $this->split_date($time, $determine, $type);
		return $this->dateToTimeStamp($day, $month, $year, $lastDate);
	}
	
	function addingDay($date="", $adding_number){
		
	}
	
	function replaceCharacters($file, $search, $replace){
		$fDelSpace = file_get_contents($file);
		$fDelSpace = preg_replace("/{$search}/", $replace, $fDelSpace);
		file_put_contents($file, $fDelSpace);
	}