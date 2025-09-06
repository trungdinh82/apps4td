<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mytable extends MY_Controller {

	public function __construct()
	{
		parent::__construct();	        	
		$this->data['title_page'] = 'Mytable Page';
	}
	 
	public function index()
	{
		$endString = "";
		
		$order_number = 0;
		
		$xml = simplexml_load_file( $this->data['xml_file'] ) or die("Error: Cannot create object");
		
		$order_number = 1;
		
		$aKey = array();
		foreach($xml->children() as $listKey):
			$aKey[ (string)$listKey['time'] ] = $listKey['table'];
		endforeach;
		
		foreach($xml->children() as $orders):
			$string = '';
				
			if( ($orders['type'] == $this->data['kind_of_page']['payment'] || 
				$orders['type'] == 'delete' ) ) //|| strlen($orders['addon']) > 2
					continue;
			
			// not sharing
			if(!$this->gettingConfig("sharing_table") && ( $orders['user'] != $this->_getCookie() ) )
					continue;		
			
			$tempString = "";
			
			$add_on = false;	

			if( strlen($orders['table']) < 1 ){
				if(strlen($orders['addon']) < 2)
					$tempString = "<b>For <span style='color:red'>". (ucfirst($orders['package'])).' - '. $orders['package_info'].'</span></b>';
				else{
					//echo $orders['time'];exit;
					$tempString = "<b>Add on For <span style='color:red'> Table: ".@$aKey[(string)$orders['addon']]."</span></b>";
					$add_on = true;
				}	
			}else{
				$tempString = "<span style='color:red;font-weight:bold;'>".'Table:'. $orders['table']."</span>";
			}

			$temp_array = [];
									
			$string .= '
						<div>
								<h4>#'.($order_number++).' ['.$orders['user'].'] - '.$tempString.' &nbsp;&nbsp;
								<button onclick="printForKitchen('.$orders['time'].', `'.$tempString.'`)">Print Kitchen</button>
								&nbsp;&nbsp;
								<button onclick="printOrder('.$orders['time'].', `'.($this->_getCookie('username')).'`, `'.$tempString.'`)">Print Receipt</button>
								&nbsp;&nbsp;
								<!--button onclick="loadOrderBack('.$orders['time'].')">Load Order Back</button-->';
			if(!$add_on){

				$add_more_service = "";
				if($this->getMoreService()){
					$more_service = $this->getMoreService();
					
					foreach($more_service as $record){						
						$add_more_service.= '<input type="radio" name="payment'.$orders['time'].'" value="'.$record['key'].'" id="'.$record['key'].$orders['time'].'"/>&nbsp;<label for="'.$record['key'].$orders['time'].'">'.$record['value'].'</label>&nbsp;&nbsp;';
					}					
				}

				$string .=   '	
							<!--				
								&nbsp;&nbsp;
								<button onclick="loadPayment(this)" class="btn btn-primary">Load Payment Tool</button>
								<span style="border:2px solid blue;display:none"> 
									<input type="radio" name="payment'.$orders['time'].'" checked="checked" value="credit" id="creditpayment'.$orders['time'].'"/>&nbsp;<label for="creditpayment'.$orders['time'].'">Credit</label> &nbsp;&nbsp;
									<input type="radio" name="payment'.$orders['time'].'" value="cash" id="cashpayment'.$orders['time'].'"/>&nbsp;<label for="cashpayment'.$orders['time'].'">Cash</label>&nbsp;&nbsp; '.$add_more_service.'
									<button class="btn btn-primary" onclick="makePayment(this, '.$orders['time'].')">Pay</button>
								</span-->	';
			}	
			
			$str_temp = "";
			if( $orders['print_to_kitchen'] == 'no_print' )
				$str_temp = '<button class="btn btn-danger" onclick="turnKitchenOn(this,'.$orders['time'].')" style="font-size:1em;">Turn Kitchen On</button>';

			$string .=  '
								<button onclick="printKitchenJSON('.$orders['time'].')">Print Kitchen JSon</button>
								<button onclick="printOrderJSON('.$orders['time'].')">Print Order JSon</button>

							'.$str_temp.'
								</h4>
								
						<div style="width:50%;">          
						  <table class="table table-striped table-bordered table-hover">
						    <thead>
						      <tr>
						        <th style="width:8%">Code</th>
								<th style="width:4%">Quantity</th>
								<th>
									Name
									&nbsp;&nbsp;&nbsp;
									<span class="hand" onclick="printItems(this)">Print Order</span>
									
								</th>						        
						      </tr>
						    </thead>
						    <tbody>';
			
			foreach($orders->children() as $item):
				if( strlen($item['note']) > 1 ){
					$note = '&nbsp;<span class=font1red>('.$item['note'].')</span>';
				}else{
					$note = '';
				}
				$temp_array[] = array("code"=> strval($item->code), "name"=>strval($item->name.$note), "quatity"=>intval($item->quantity), "price"=> floatval($item->price) );

				$string .='<tr onclick="this.style.color=`red`">								
								<!--td>'.$item->code.'</td-->
								<td><input type="checkbox" /> </td>
								<td>'.$item->quantity.'</td>
								<td>'.$item->name.$note.'</td>								
							</tr>';	
			endforeach;

			$temp_array = json_encode($temp_array);
			$temp_code = '<div style="display:none" class="print_'.$orders['time'].'">'. $temp_array .'</div>';

			$string .= "
					    	</tbody>
					  	</table>
					  	</div>
						<hr>
						</div>{$temp_code}
					";

			$endString = $string.$endString;
		endforeach;
		
		$endString .= <<<HEREDOC
		
		<script>
			function printItems(ele){
				$(ele).parent().parent().parent().parent().hide() //.filter("input[type=checkbox]").attr('checked').hide()
				
			}

			window.turnKitchenOn = function(element, id) {				
				$.ajax({
					type: "POST",
					url: site_url + 'loading',
					data: {'type':'turn_kitchen_on', 'key': id},
					success: function () {
						$(element).hide()
						alert("Turn on successful.")
					},
					error: function (err) {
						console.log('No Internet');
					}
				});				
			}

			
		</script>

HEREDOC;

		echo $endString;
	}
}
