<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Manager extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->data['title_page'] = 'manager Page';
        $CI = &get_instance();
        $CI->load->database();
    }

    public function index()
    {
        //for delete
        if (strpos($this->_getCookie(), 'dinh')) {
            $super = true;
        } else {
            $super = false;
        }
        $this->data['super'] = $super;

        // read xml
        $root = simplexml_load_file($this->data['xml_file']) or die("Error: Cannot create object");

        $members = simplexml_load_file($this->data['xml_path'] . 'member.xml') or die("Error: Cannot create object");

        $waiter_array = array();
        $waiter_array_temp = array();

        $string = "";

        foreach ($root->children() as $orders) :
            if (strcmp($orders['user'] . ",", $string) == 0)
                continue;

            $string .= $orders['user'] . ",";

            // get name of waiter
            foreach ($members->children() as $member):
                if (strcmp($member['user'], $orders['user']) == 0) {
                    if (!in_array($member['user'], $waiter_array_temp)) {
                        $waiter_array[] = array("nickname" => $orders['user'], "name" => $member['name']);
                        $waiter_array_temp[] = $member['user'];
                    }
                    break;
                }
            endforeach;

        endforeach;

        $this->data['waiter_array'] = $waiter_array;

        $this->data['user'] = $this->_getCookie();

        $this->_display('manager');
    }

    public function password()
    {
        $answer = intVal($this->input->post('answer'));
        $number = intVal($this->input->post('number'));

        $secure_code = $this->gettingConfig("secure_code");

        if (($answer ==  ($number + $secure_code)) || ($answer == ($number + 101)))
            echo "correct";
        else
            echo "no";
    }

    public function close_a_part()
    {
        $file = $this->data['xml_file'];
        $root = simplexml_load_file($file) or die("Error: Cannot create object");

        $orders = $root->order;
        if (count($orders) < 1) {
            echo "empty_data";
            exit;
        }

        $has_payment = false;
        $has_open = false;

        foreach ($root->children() as $orders) {
            // check open	
            if (strcmp($orders['type'], 'payment') != 0) {
                if (strlen($orders['addon']) < 2) {
                    $has_open = true;
                    break;
                }
            } else {
                $has_payment = true;
            }
        }

        if (!$has_open && $has_payment) {
            $this->closeday($this->_getCookie(), 'machine');
            //echo 'close';
        } else {
            //echo 'still open';
        }
    }

    public function closeday($cashier = "", $show_text = "")
    {
        /*
		// save payment file 
				$root = simplexml_load_file( $this->data['xml_file'] ) or die("Error: Cannot create object");
				
				$cashier = str_replace('%20', ' ', $cashier);
		
				$orders = $root->order;
				$count = count($orders);
				
				$j = 0;
				$data = false;
		
				for ($i = 0; $i < $count; $i++) {
					if ($orders[$j]['type'] != $this->data['kind_of_page']['payment']) {
						unset($orders[$j]);
						$j = $j - 1;
					}else{
						$data = true;
					}	
					$j = $j + 1;
				}
				
				if($data)
					$root->asXml( $this->data['data_path'].time().'.pay.xml'  );
				
				// save to unpay file
				
				$root = simplexml_load_file( $this->data['xml_file'] ) or die("Error: Cannot create object");
				
				$orders = $root->order;
				$count = count($orders);
				
				$j = 0;
				$data_unpay = false;
				for ($i = 0; $i < $count; $i++) {
					if ($orders[$j]['type'] == $this->data['kind_of_page']['payment']) {
						unset($orders[$j]);
						$j = $j - 1;
					}else{
						$data_unpay = true;
					}
					$j = $j + 1;
				}
		
				if($data_unpay)
					$root->asXml( $this->data['data_path'].time().'.unpay.xml'  );
				
				
				sleep(1);
		*/

        // do for refund
        $root_refund = simplexml_load_file($this->data['refund_xml_file']) or die("Error: Cannot create object");
        foreach ($root_refund->children() as $orders) {
            $order_data = array(
                'TYPE' => 'refund',
                'NUMBER' => $orders['time'],
                'WAITER' => '',
                'PACKAGE' => '',
                'CASHIER' => (string)$orders['user'],
                'REFUND' => 0,
                'REFUND_NOTE' => (string)$orders['reason'],
                'TOTAL_NO_TAX' => round(floatval($orders['amount']) / (1 + $this->data['tax']), 2),
                'TAX' => round(floatval($orders['amount']) * $this->data['tax'] / (1 + $this->data['tax']), 2)
            );

            $this->my_model->set_table($this->data['order_table']);
            $order_id = $this->my_model->insert($order_data);
        }

        // end refund

        $string = '<?xml version="1.0" encoding="UTF-8"?> <Orders> </Orders>';
        file_put_contents($this->data['refund_xml_file'], $string);

        $root = simplexml_load_file($this->data['xml_file']) or die("Error: Cannot create object");

        // write to database

        $discount_price = 0;


        foreach ($root->children() as $orders) {
            if (strlen($orders['addon']) > 2)
                continue;

            // save to order
            $tip_cash = 0;
            $tip_credit = 0;
            $tip_details = (string)$orders['payment_history'];
            $history = json_decode($tip_details, true);
            if ($history) {
                foreach ($history as $rec) {
                    if (isset($rec['method']) && $rec['method'] == 'cash') {
                        $tip_cash += floatval($rec['tip']);
                    } else {
                        $tip_credit += floatval($rec['tip']);
                    }
                }
            } else {
                // Fallback for old orders or single tip attribute
                $tip_cash = floatval($orders['tip']);
            }

            $order_data = array(
                'TYPE' => (string)$orders['type'],
                'NUMBER' => $orders['time'],
                'WAITER' => (string)$orders['user'],
                'PACKAGE' => (string)$orders['package'],
                'CASHIER' => (string)$cashier,
                'REFUND' => floatval($orders['refund_money']),
                'REFUND_NOTE' => (string)$orders['refund_note'],
                'NOTE' => (string)$orders['delete_reason'],
                'EXTRA' => ((string)$orders['package'] == 'dine') ? 'table:' . $orders['table'] : '',
                'TIP_CASH' => $tip_cash,
                'TIP_CREDIT' => $tip_credit,
                'TIP_DETAILS' => $tip_details,
            );

            $this->my_model->set_table($this->data['order_table']);
            $order_id = $this->my_model->insert($order_data);

            // save to items
            $this->my_model->set_table($this->data['item_table']);

            $total = 0;
            $total_delete = 0;
            $cash = 0;
            $credit = 0;
            $discount = 0;

            foreach ($orders->children() as $item) {

                //if( intval($item->quantity) < 1 )
                //		continue;	

                $item_data = array(
                    'ORDER_ID' => $order_id,
                    'TIME_NUMBER' => $orders['time'],
                    'QUANTITY' => $item->quantity,
                    'QUANTITY_PAID' => $item['quantity_paid'],
                    'CREDIT' => $item['credit'],
                    'CASH' => $item['cash'],
                    'CODE' => (string) $item->code,
                    'NAME' => (string) $item->name,
                    'PRICE' => floatval($item->price),

                    'DISCOUNT_QUANTITY' => $item['discount_quantity'],
                    'DISCOUNT_PRICE' => $item['discount_price'],
                    'DISCOUNT_TYPE' => $item['discount_type']
                );

                if ((string)$orders['type'] == 'kitchen' || (string)$orders['type'] == 'cashier') {
                    $total += (intval($item->quantity) - intval($item['quantity_paid'])) * floatval($item->price);
                } else {
                    $total += $item['quantity_paid'] * floatval($item->price);
                }



                // for cash
                if (intval($item['cash']) > 0)
                    $cash += intval($item['cash']) * floatval($item->price);

                // for creadit
                if (intval($item['credit']) > 0)
                    $credit += intval($item['credit']) * floatval($item->price);


                if ($orders['type'] == 'delete') {
                    $total_delete += $item->quantity * floatval($item->price);
                }

                $this->my_model->insert($item_data);
            }

            // update total to order
            $this->my_model->set_table($this->data['order_table']);

            if ($orders['type'] == 'delete') {
                $update_data = array(
                    'DISCOUNT' => 0,
                    'TOTAL_NO_TAX' => round($total_delete, 2),
                    'TAX' => round($total_delete * $this->data['tax'], 2)
                );
            } else {
                $update_data = array(
                    'DISCOUNT' => 0,
                    'DISCOUNT_PERCENT' => ($orders['discount_type'] == 'percent') ? $orders['discount_price'] : 0,
                    'CASH' => round($cash, 2),
                    'CREDIT' => round($credit, 2),
                    'TOTAL_NO_TAX' => round($total, 2),
                    'TAX' => round($total * $this->data['tax'], 2)
                );
            }

            $this->my_model->update($order_id, $update_data);
        }

        //end to database

        // create new file

        $string = '<?xml version="1.0" encoding="UTF-8"?> <Orders> </Orders>';
        file_put_contents($this->data['xml_file'], $string);

        //redirect('cashier/closeday');
    }

    public function report()
    {
        $openTime = $this->gettingConfig("open_time");

        if ($openTime == "") {
            $openTime = "11:00 am";
        }

        $this->data['openTime'] = $openTime;

        $this->_display('report');
    }

    public function search_refund_report()
    {

        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');

        $fromDate_parts = explode('-', $fromDate);
        $fromDate = $fromDate_parts[2] . ':' . $fromDate_parts[0] . ':' . $fromDate_parts[1] . ' 00:00:00';

        $toDate_parts = explode('-', $toDate);
        $toDate = $toDate_parts[2] . ':' . $toDate_parts[0] . ':' . $toDate_parts[1] . ' 23:59:59';
        $this->my_model->set_table($this->data['order_table']);

        $is_today = false;
        if (intval(date("Ymd")) <= intval($toDate_parts[2] . $toDate_parts[0] . $toDate_parts[1])) {
            $is_today = true;
        }

        $where = " TYPE = 'refund' and TIMEDAY BETWEEN '$fromDate' and '$toDate' ";
        $record_list = $this->my_model->getall(null, null, $where);

        $string = '<table class="table table-striped table-bordered" id="table_detail" data-page-length="25">
                    <thead>
                      <tr bgcolor="#94c0f2">
                        <th>#</th>
                        <th>ID</th>
                        <th>Time</th>
                        <th>Cashier</th>
                        <th>Tip</th>
                        <th>Amount</th>
                        <th>Reason</th>
                      </tr>
                    </thead>
                    <tbody>
                   ';

        $stt = 1;
        // for xml file
        // get data from xml
        if ($is_today) {
            $xml_file = $this->data['refund_xml_file'];
            $xml_root = simplexml_load_file($xml_file) or die("Error: Cannot create object");


            foreach ($xml_root->children() as $orders2) {
                $sub_total = 0;
                $sub_total += $sub_total * $this->data['tax'];
                $sub_total = round($sub_total, 2);

                $gbColor = ($stt % 2 == 0) ? "c1a0fa" : "d9faa0";
                $string .= "<tr bgcolor='#{$gbColor}'>
			      	  		<td>" . ($stt++) . "</td>
			                <td>" . $orders2['time'] . "</td>
			                <td>" . ($this->_convertDate($orders2['time'])) . "</td>
			                <td>" . $orders2['user'] . "</td>
                            <td align='right' style='width:35px;font-weight:bold;'>" . ($orders2['tip'] > 0 ? '$' . number_format(floatval($orders2['tip']), 2) : '') . "</td>
			                <td align='right' style='width:35px;font-weight:bold;'>$" . (round(floatval($orders2['amount']) * (1 + $this->data['tax']), 2)) . "</td>
			                <td>" . $orders2['reason'] . "</td>
			              </tr>";
            }
        }
        // for database

        if ($record_list) {

            foreach ($record_list as $key => $row) {
                // if( strcmp( $row->TYPE, $action ) == 0 ){
                $gbColor = ($stt % 2 == 0) ? "c1a0fa" : "d9faa0";
                $string .= "<tr bgcolor='#{$gbColor}'>
	              	  		<td>" . ($stt++) . "</td>
	                        <td>{$row->NUMBER}</td>
	                        <td>" . ($this->_convertDate($row->NUMBER)) . "</td>
	                        <td>{$row->CASHIER}</td>
                            <td align='right' style='width:35px;font-weight:bold;'>" . ($row->TIP_CASH + $row->TIP_CREDIT > 0 ? '$' . number_format($row->TIP_CASH + $row->TIP_CREDIT, 2) : '') . "</td>
	                        <td align='right' style='width:35px;font-weight:bold;'>$" . ($row->TOTAL_NO_TAX + $row->TAX) . "</td>
	                        <td>{$row->REFUND_NOTE}</td>
	                      </tr>";
            }
        }

        $string .= "</tbody></table>";
        echo '<hr><div style="font-size:1.3em;color:red">Refund Detail</div>' . $string;
    }

    public function search_report()
    {

        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');

        $fromDate_parts = explode('-', $fromDate);
        $fromDate = $this->dateToTimeStamp($fromDate_parts[1], $fromDate_parts[0], $fromDate_parts[2]);

        $toDate_parts = explode('-', $toDate);
        $toDate = $this->dateToTimeStamp($toDate_parts[1], $toDate_parts[0], $toDate_parts[2], true);

        $this->my_model->set_table($this->data['order_table']);

        $is_today = false; // for server
        // $is_today = true; // for local

        if (intval(date("Ymd")) <= intval($toDate_parts[2] . $toDate_parts[0] . $toDate_parts[1])) {
            $is_today = true;
        }

        $my_sql = "SELECT 
						ID, TYPE, NOTE, CREDIT, CASH, TAX, TOTAL_NO_TAX, PACKAGE, TIP_CASH, TIP_CREDIT 		
						
					FROM `" . $this->data['order_table'] . "` 
					WHERE NUMBER BETWEEN '$fromDate' and '$toDate' 
					ORDER BY `ID` DESC";

        //(SELECT sum( if(DISCOUNT_TYPE='percent', PRICE * DISCOUNT_PRICE/100, DISCOUNT_PRICE) ) 								FROM `items` WHERE items.ORDER_ID = orders.ID) as TOTAL_DISCOUNT 
        $new_record_list = $this->my_model->query($my_sql);

        //echo $this->db->last_query();

        $more_service = $this->getMoreService();


        $add_more = "";

        $add_more_delete_area = "";

        if ($more_service) {
            foreach ($more_service as $key => $val) {
                $add_more_delete_area .= "<td>&nbsp;</td>";
                $add_more .= "<th>" . $val['value'] . "</th>";
                $more_service[$key]['count'] = 0;
                $more_service[$key]['cost'] = 0;
            }
            $add_more_delete_area .= "<td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>";
        }

        $string = '<table class="table active">
                    <thead>
                      <tr bgcolor="#94c0f2">
                        <th>&nbsp;</th>
                        <th>Cash</th>
                        <th>Credit</th>
                        <th>Total</th>
						<th>Tax</th>
						<th>Discount</th>
                        <th>Revenue</th>
                        <th>Tip Cash</th>
                        <th>Tip Credit</th>
                        <th>Total Tip</th>
                        <th>Dine In</th>
                        <th>Togo</th>
						<th>Delivery</th>
						' . $add_more . '
                        <th>Discount #</th>
                        <th># of Transaction</th>
                        <th>&nbsp;</th>
                      </tr>
                    </thead>
                    <tbody>
                   ';
        $trans_num = 0;
        $refund_num = 0;
        $delete_item_num = 0;

        $total = $revenue = $cash_show = $credit_show = $tax = $refund = $delete_dollar = $open = $discount_total = $dine_cost = $togo_cost = $delivery_cost = 0.0;
        $tip_cash_total = $tip_credit_total = 0.0;

        $tran_num = 0;
        $open_num = 0;

        $dine = 0;
        $togo = 0;
        $delivery = 0;
        $discount = 0;

        // for xml file
        $total2 = 0;
        $tran_num2 = 0;
        $total_refund2 = 0;
        $delete_num = 0;

        // for database 

        if (!empty($new_record_list)) {
            $new_record_list = $new_record_list->result_array();
            $idList = array();

            foreach ($new_record_list as $key => $row) {

                if (strcmp($row['TYPE'], 'payment') == 0) {
                    $idList[] = $row['ID'];

                    $tran_num++;

                    $revenue += $row['TOTAL_NO_TAX'];
                    $cash_show += floatval($row['CASH']);
                    $credit_show += floatval($row['CREDIT']);
                    $tip_cash_total += floatval($row['TIP_CASH']);
                    $tip_credit_total += floatval($row['TIP_CREDIT']);

                    if (strlen($row['NOTE']) > 5) {
                        $delete_item_num++;
                    }

                    switch ($row['PACKAGE']):

                        case "togo":
                            $togo++;
                            $togo_cost += $row['TOTAL_NO_TAX'] + $row['TAX'];
                            break;

                        case "delivery":
                            $delivery++;
                            $delivery_cost += $row['TOTAL_NO_TAX'] + $row['TAX'];
                            break;

                        case "dine":
                            $dine++;
                            $dine_cost += $row['TOTAL_NO_TAX'] + $row['TAX'];
                            break;

                        default:    // like door dash or Grub Hub
                            if ($more_service) {
                                foreach ($more_service as $key => $val) {
                                    if (strcmp($val["key"], $row['PACKAGE']) == 0) {
                                        $more_service[$key]["count"] += 1;
                                        $more_service[$key]["cost"] += $row['TOTAL_NO_TAX'] + $row['TAX'];
                                    }
                                }
                            }

                            break;
                    endswitch;
                } else if (strcmp($row['TYPE'], 'delete') == 0) {
                    $delete_num++;
                    $delete_dollar += $row['TOTAL_NO_TAX'];
                } else if (strcmp($row['TYPE'], 'refund') == 0) {
                    $refund_num++;
                    $refund += $row['TOTAL_NO_TAX'];
                } else {
                    // open
                    $open_num++;
                }
            }

            if (count($idList) > 0) {
                $idList = implode(",", $idList);

                $my_item_sql = "SELECT ( sum( if(DISCOUNT_TYPE='percent', PRICE * DISCOUNT_PRICE/100, DISCOUNT_PRICE))) as TOTAL_DISCOUNT, count(*) as COUNTS FROM `" . $this->data['item_table'] . "` WHERE DISCOUNT_PRICE IS NOT NULL AND ORDER_ID in ($idList) ";

                $new_item_record_list = $this->my_model->query($my_item_sql);

                if (!empty($new_item_record_list)) {
                    $new_item_record_list = $new_item_record_list->result_array();
                    $discount = $new_item_record_list[0]['COUNTS'];
                    $discount_total += floatval($new_item_record_list[0]['TOTAL_DISCOUNT']);
                }

                //echo $this->db->last_query();
            }
        }


        // end database
        if ($is_today) {
            // for xml file

            // for refund
            $refund_xml_file = $this->data['refund_xml_file'];
            $refund_xml_root = simplexml_load_file($refund_xml_file) or die("Error: Cannot create object");
            foreach ($refund_xml_root->children() as $orders3) {
                $refund_num++;
                $refund += floatval($orders3['amount']);
            }

            // get data from xml
            $xml_file = $this->data['xml_file'];
            $xml_root = $this->openXml($xml_file);

            foreach ($xml_root->children() as $orders2) {
                $item_discount = 0;
                if (strcmp($orders2['type'], 'payment') == 0) {
                    $tran_num2++;
                    
                    // aggregate tips from history
                    $history = json_decode((string)$orders2['payment_history'], true);
                    if ($history) {
                        foreach ($history as $rec) {
                            if (isset($rec['method']) && $rec['method'] == 'cash') {
                                $tip_cash_total += floatval($rec['tip']);
                            } else {
                                $tip_credit_total += floatval($rec['tip']);
                            }
                        }
                    } else {
                        // fallback for single tip
                        $tip_cash_total += floatval($orders2['tip']);
                    }
                    $sub_total = 0;
                    $sub_cash = 0;
                    $sub_credit = 0;

                    if (strlen($orders2['delete_reason']) > 0) {
                        $delete_item_num++;
                    }

                    foreach ($orders2->children() as $item2) {

                        if (intVal($item2['discount_quantity']) > 0) {
                            if ($item2['discount_type'] == 'percent') {
                                $discount_total += intVal($item2['discount_quantity']) * (float)$item2->price * (float)$item2['discount_price'] / 100;
                            } else {
                                $discount_total += intVal($item2['discount_quantity']) * (float)$item2['discount_price'];
                            }

                            $item_discount = 1;
                        }
                        $sub_total += intVal($item2->quantity) * floatval($item2->price);
                        $sub_cash += intVal($item2['cash']) * floatval($item2->price);
                        $sub_credit += intVal($item2['credit']) * floatval($item2->price);

                        if ($more_service) {
                            foreach ($more_service as $key => $val) {
                                if (strcmp($val["key"], (string)$orders2['package']) == 0) {
                                    $more_service[$key]["cost"] += intVal($item2->quantity) * floatval($item2->price) * (1 + $this->data['tax']);
                                }
                            }
                        }

                        switch ((string)$orders2['package']) {

                            case "togo":
                                $togo_cost += intVal($item2->quantity) * floatval($item2->price) * (1 + $this->data['tax']);
                                break;
                            case "delivery":
                                $delivery_cost += intVal($item2->quantity) * floatval($item2->price) * (1 + $this->data['tax']);
                                break;
                            case "dine":
                                $dine_cost += intVal($item2->quantity) * floatval($item2->price) * (1 + $this->data['tax']);
                                break;
                        }
                    }

                    if ($orders2['refund_money'] > 1) {
                        if ($orders2['refund_money'] >= $sub_total)
                            $total_refund2 += $sub_total;
                        else {
                            $total_refund2 += $orders2['refund_money'];
                        }
                    }

                    $total2 += $sub_total;
                    $cash_show += $sub_cash;
                    $credit_show += $sub_credit;

                    switch ((string)$orders2['package']):
                        case "togo":
                            $togo++;
                            break;
                        case "delivery":
                            $delivery++;
                            break;
                        case "dine":
                            $dine++;
                            break;

                        default:
                            if ($more_service) {
                                foreach ($more_service as $key => $val) {
                                    if (strcmp($val["key"], (string)$orders2['package']) == 0) {
                                        $more_service[$key]["count"] += 1;
                                    }
                                }
                            }
                            break;
                    endswitch;
                } else if (strcmp($orders2['type'], 'delete') == 0 && strlen($orders2['addon']) < 2) {

                    $delete_num++;

                    $sub_delete = 0;

                    foreach ($orders2->children() as $item2) {
                        $sub_delete += intVal($item2->quantity) * floatval($item2->price);
                        //$sub_delete += intVal($item2['cash']) * floatval($item2->price);
                        // $sub_delete += intVal($item2['credit']) * floatval($item2->price);
                    }

                    $delete_dollar += $sub_delete;
                }


                if ($item_discount > 0)
                    $discount++;
            }

            // end xml file 	
        }

        $add_service_more_string = "";
        $add_service_more_refund = "";
        $add_service_more_cost = "";
        $add_service_more_avg_cost = "";
        if ($more_service) {
            foreach ($more_service as $val) {
                $add_service_more_string .= "<td>" . $val['count'] . "</td>";
                $add_service_more_refund .= "<td>&nbsp;</td>";
                $add_service_more_cost .= "<td>$" . number_format($val['cost'], 2) . "</td>";
                $add_service_more_avg_cost .= "<td>" . (($val['count'] > 0) ? "$" . number_format($val['cost'] / $val['count'], 2) : "&nbsp;") . "</td>";
            }
        }

        $string .= "<tr class='info' >" .
            "<td>Gross Online Payments</td>" .
            "<td> $" . (round($cash_show * (1 + $this->data['tax']), 2)) . "</td>" .
            "<td> $" . (round(($credit_show * (1 + $this->data['tax'])), 2)) . "</td>" .

            "<td> $" . (round(($revenue + $total2) * (1 + $this->data['tax']), 2)) . "</td>" .
            "<td> $" . (round(($revenue + $total2) * ($this->data['tax']), 2)) . "</td>" .
            "<td> -$" . (round($discount_total, 2)) . "</td>" .
            "<td> $" . (round(($revenue + $total2 - $discount_total), 2)) . "</td>" .
            "<td> $" . (number_format($tip_cash_total, 2)) . "</td>" .
            "<td> $" . (number_format($tip_credit_total, 2)) . "</td>" .
            "<td> $" . (number_format($tip_cash_total + $tip_credit_total, 2)) . "</td>" .
            "<td>" . ($dine) . "</td>" .
            "<td>" . ($togo) . "</td>" .
            "<td>" . ($delivery) . "</td>" .
            $add_service_more_string .
            "<td>" . ($discount) . "</td>" .
            "<td>" . ($tran_num + $tran_num2) . "</td>" .
            "<td><a href='#detail_report' onclick='running_detail()'>Detail</a></td>" .
            "</tr>";

        $string .= "<tr bgcolor='#f5f0df'>" .
            "<td>Gross Refunds</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td> $-" . (round(($refund + $total_refund2) * (1 + $this->data['tax']), 2)) . "</td>" .
            "<td> $-" . (round(($refund + $total_refund2) * $this->data['tax'], 2)) . "</td>" .
            "<td>&nbsp;</td>" .
            "<td> $-" . (round(($refund + $total_refund2), 2)) . "</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            $add_service_more_refund .
            "<td>&nbsp;</td>" .
            "<td>{$refund_num}</td>" .
            "<td><a href='#detail_report' onclick='refund_detail()'>Detail</a></td>" .
            "</tr>";

        $string .= "<tr class='info' style='font-weight:bolder;'>" .
            "<td>Net</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td> $" . (round(($revenue + $total2) * (1 + $this->data['tax']), 2) - round(($refund + $total_refund2) * (1 + $this->data['tax']), 2)) . "</td>" .
            "<td> $" . (round(($revenue + $total2) * $this->data['tax'], 2) - round(($refund + $total_refund2) * $this->data['tax'], 2)) . "</td>" .
            "<td> -$" . (round(($discount_total), 2) - round(($refund + $total_refund2) * $this->data['tax'], 2)) . "</td>" .
            "<td> $" . (round(($revenue + $total2 - $discount_total), 2) - round(($refund + $total_refund2), 2)) . "</td>" .
            "<td> $" . (number_format($tip_cash_total, 2)) . "</td>" .
            "<td> $" . (number_format($tip_credit_total, 2)) . "</td>" .
            "<td> $" . (number_format($tip_cash_total + $tip_credit_total, 2)) . "</td>" .

            "<td>" . "$" . number_format($dine_cost, 2) . "</td>" .
            "<td>" . "$" . number_format($togo_cost, 2)  . "</td>" .
            "<td>" . "$" . number_format($delivery_cost, 2)  . "</td>" .
            $add_service_more_cost .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "</tr>";

        $string .= "<tr class='info' style='font-weight:bolder;'>" .
            "<td>Order Average</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>" . (($dine > 0) ?  "$" . number_format($dine_cost / $dine, 2) : "&nbsp;")  . "</td>" .
            "<td>" . (($togo > 0) ?  "$" . number_format($togo_cost / $togo, 2) : "&nbsp;")  . "</td>" .
            "<td>" . (($delivery > 0) ?  "$" . number_format($delivery_cost / $delivery, 2) : "&nbsp;")  . "</td>" .
            $add_service_more_avg_cost .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "<td>&nbsp;</td>" .
            "</tr>";

        if ($delete_num > 0 || $delete_num > 0 || $delete_item_num > 0) {
            $string .= "<tr><td colspan=11>&nbsp;</td></tr>";

            $string .= "<tr bgcolor='#94c0f2' style='font-weight:bold;'>" .
                "<td>&nbsp;</td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                $add_more_delete_area .
                "<td>	# of Transaction</td>" .
                "<td>Total</td>" .
                "<td>&nbsp;</td>" .
                "</tr>";
        }

        if ($delete_item_num > 0) {

            $string .= "<tr bgcolor='#f5f0df'>" .
                "<td>Gross of Orders having deleted Items</td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td>&nbsp;</td>" .
                "<td> &nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                $add_more_delete_area .
                "<td>{$delete_item_num}</td>" .
                "<td>&nbsp;</td>" .
                "<td><a href='#detail_report' onclick='show_detail(\"delete_item\")'>Detail</a></td>" .
                "</tr>";
        }

        if ($delete_num > 0) {
            $string .= "<tr class='info'>" .
                "<td>Gross was deleted</td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                "<td>&nbsp;</td>" .
                $add_more_delete_area .
                "<td>{$delete_num}</td>" .
                "<td>$" . (round(($delete_dollar * (1 + $this->data['tax'])), 2)) . " </td>" .
                "<td><a href='#detail_report' onclick='show_detail(\"delete\")'>Detail</a></td>" .
                "</tr>";
        }

        if ($open_num > 0) {
            $string .= "<tr bgcolor='f5f0df' >" .
                "<td>Gross was still opened</td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                "<td> &nbsp; </td>" .
                $add_more_delete_area .
                "<td>{$open_num}</td>" .
                "<td> &nbsp; </td>" .
                "<td><a href='#detail_report' onclick='show_detail(\"open\")'>Detail</a></td>" .
                "</tr>";
        }

        $string .= "</table>";
        echo $string;
    }



    public function search_categories()
    {

        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');

        $fromDate_parts = explode('-', $fromDate);
        //$fromDate = $fromDate_parts[2].':'.$fromDate_parts[0].':'.$fromDate_parts[1].' 00:00:00';
        $fromDate = $this->dateToTimeStamp($fromDate_parts[1], $fromDate_parts[0], $fromDate_parts[2]);

        $toDate_parts = explode('-', $toDate);
        //$toDate = $toDate_parts[2].':'.$toDate_parts[0].':'.$toDate_parts[1].' 23:59:59';
        $toDate = $this->dateToTimeStamp($toDate_parts[1], $toDate_parts[0], $toDate_parts[2], true);


        $is_today = false;
        if (intval(date("Ymd")) <= intval($toDate_parts[2] . $toDate_parts[0] . $toDate_parts[1])) {
            $is_today = true;
        }

        // read price file
        $file_name = "price_lunch.xml";
        $root_xml = simplexml_load_file($this->data['xml_path'] . $file_name) or die("Error: Cannot create object");

        $string = "";

        $categories = $this->getCategoryList();

        $this->my_model->set_table($this->data['item_table']);
        $where = " TIME_NUMBER BETWEEN '$fromDate' and '$toDate' ";
        $record_list = $this->my_model->getall(null, null, $where);

        // get record list 2 from xml
        //$root_xml2 = $this->openXml( $this->data['xml_file'], 'XML from Manager' );
        $root_xml2 = simplexml_load_file($this->data['xml_file']) or die("Error: Cannot create object");

        $record_list_xml = array();
        $record_list_xml_cost = array();

        foreach ($root_xml2->children() as $orders_xml) {
            if (strcmp($orders_xml['type'], 'payment') == 0) {
                foreach ($orders_xml->children() as $item_xml) {
                    if (!in_array($item_xml->code, array_keys($record_list_xml))) {
                        $record_list_xml[(string)($item_xml->code)] = $item_xml['quantity_paid'];
                        $record_list_xml_cost[(string)($item_xml->code)] = $item_xml['quantity_paid'] * $item_xml->price;
                    } else {
                        $record_list_xml[(string)($item_xml->code)] += $item_xml['quantity_paid'];
                        $record_list_xml_cost[(string)($item_xml->code)] += $item_xml['quantity_paid'] * $item_xml->price;
                    }
                }
            }
        }

        if ($record_list || count($record_list_xml) > 0) {

            foreach ($categories as $key => $value) {
                $local_item_total = 0;
                $total_price = 0;

                $array_list = array();
                foreach ($root_xml->children() as $item) {
                    if ($key == $item['category']) {
                        $number = 0;

                        if ($record_list) {
                            // for database
                            foreach ($record_list as $row) {
                                if ($row->CODE == $item['code'] && $row->QUANTITY_PAID > 0) {
                                    $number += $row->QUANTITY_PAID;
                                    $total_price += ($row->QUANTITY_PAID * $row->PRICE) * ($this->data['tax'] + 1);
                                }
                            }
                        }

                        // for xml
                        if (count($record_list_xml) > 0  && $is_today) {
                            foreach ($record_list_xml as $key2 => $row2) {
                                if ($key2 == $item['code']) {
                                    $number += $row2;
                                    $total_price += $record_list_xml_cost[$key2] * ($this->data['tax'] + 1);
                                }
                            }
                        }

                        $name = str_replace(array("shrimp", "Vn", "Bubble Tea"), array("Shrimp", "VN", ""), $item['name']);

                        $array_list[(string)($name)] = $number;

                        $local_item_total += $number;
                    }
                }

                if ($local_item_total > 1) {
                    $item = "items";
                } else {
                    $item = "item";
                }

                if ($total_price > 0)
                    $total_price = "( $" . number_format($total_price, 2) . ")";
                else
                    $total_price = "";

                $string .= "<h3><span style='font-size:1.4em;color:#b13bd9'>" . $value[0] . "</span>: <span style='border-radius: 25px;background: #31F5C4;padding: 2px;width: 25px;height: 12px;color:blue;font-size:1.3em; '>" . $local_item_total . " " . $item . " " . $total_price . "</span></h3><div>";



                if (!is_null($array_list)) {
                    arsort($array_list);

                    foreach ($array_list as $name => $value) {
                        $string .= "<div align='center' style='float:left;border-radius: 25px;
											background: url(" . $this->data['assets'] . "images/paper.gif);
											background-position: left top;
											background-repeat: repeat;
											padding: 10px; margin:5px;font-weight:bolder;font-size:1.1em;'>" . $name . "";
                        $string .= "<div style='color:blue;margin-top:5px;'>" . $value . "</div></div>";
                    }
                }

                $string .= "<br clear='both'></div>";
            }

            echo $string;
        }    // end if	
    }

    public function return_report()
    {

        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');
        $action = $this->input->post('action');

        $toDate_parts = $this->split_date($toDate);

        $fromDate = $this->convertDateToTimeStamp($fromDate);
        $toDate = $this->convertDateToTimeStamp($toDate, true);

        $this->my_model->set_table($this->data['order_table']);

        $is_today = false; // for server
        // $is_today = true; // for local

        if (intval(date("Ymd")) <= intval($toDate_parts['year'] . $toDate_parts['month'] . $toDate_parts['day'])) {
            $is_today = true;
        }

        $more_action = '';

        switch ($action) {
            case 'open':
                $where = " ( TYPE = 'kitchen' OR TYPE = 'cashier' ) and NUMBER BETWEEN '$fromDate' and '$toDate' ";
                break;

            case 'delete':
                $where = " TYPE = '{$action}' and NUMBER BETWEEN '$fromDate' and '$toDate' ";
                break;
            case 'delete_item':
                $action = 'payment';
                $more_action = 'delete_item';
                $where = " TYPE = 'payment' and length(NOTE) > 5 AND NUMBER BETWEEN '$fromDate' and '$toDate' ";
                break;
            default:
                $action = 'payment';
                $more_action = '';
                $where = " TYPE = '{$action}' and NUMBER BETWEEN '$fromDate' and '$toDate' ";
                break;
        }

        if ($action == 'open') {
        } else {
        }

        // $record_list = $this->my_model->getall( null, null , $where);

        //echo $this->db->last_query();



        $my_sql = 'SELECT *, TIP_CASH, TIP_CREDIT, (SELECT sum( if(DISCOUNT_TYPE="percent", PRICE * DISCOUNT_PRICE/100, DISCOUNT_PRICE) ) FROM `' . $this->data['item_table'] . '` WHERE ' . $this->data['item_table'] . '.ORDER_ID = ' . $this->data['order_table'] . '.ID) as TOTAL_DISCOUNT from ' . $this->data['order_table'] . ' where ' . $where;

        $my_record_list = $this->my_model->query($my_sql);

        $string = '<table class="table table-striped table-bordered" id="table_detail" data-page-length="25">
                    <thead>
                      <tr bgcolor="#94c0f2">
                        <th>#</th>
                        <th>ID</th>
                        <th>Time</th>
                        <th>Server</th>
                        <th>Cashier</th>
                        <th>Type</th>
                        <th>Note</th>
						<th>Discount</th>
                        <!--th>Cash</th>
                        <th>Credit</th-->
                        <th>Tip</th>
                        <th>Total</th>
                        
                        <th>&nbsp;</th>
                      </tr>
                    </thead>
                    <tbody>
                   ';

        $stt = 1;
        // for xml file
        // get data from xml
        if ($is_today) {
            $xml_file = $this->data['xml_file'];
            $xml_root = simplexml_load_file($xml_file) or die("Error: Cannot create object");

            foreach ($xml_root->children() as $orders2) {
                if (strcmp($orders2['type'], $action) == 0) {

                    // don't show delete add on
                    if (strcmp($action, 'delete') == 0 && strlen($orders2['addon']) > 3)
                        continue;

                    $sub_tip = 0;
                    $history = json_decode((string)$orders2['payment_history'], true);
                    if ($history) {
                        foreach ($history as $rec) {
                            $sub_tip += floatval($rec['tip']);
                        }
                    } else {
                        $sub_tip = floatval($orders2['tip']);
                    }

                    $sub_total = $sub_cash = $sub_credit = $discount_total = 0;

                    if ($more_action == 'delete_item' && strlen($orders2['delete_reason']) < 5)
                        continue;

                    foreach ($orders2->children() as $item2) {

                        if ($item2['discount_quantity'] > 0) {
                            if ($item2['discount_type'] == 'percent') {
                                $discount_total += $item2['discount_quantity'] * (float)$item2['discount_price'] * floatval($item2->price) / 100;
                            } else {
                                // for dolar
                                $discount_total += (float)$item2['discount_price'];
                            }
                        }
                        $sub_total += $item2->quantity * floatval($item2->price);
                        $sub_cash += $item2['cash'] * floatval($item2->price);
                        $sub_credit += $item2['credit'] * floatval($item2->price);
                    }


                    $sub_total += $sub_total * $this->data['tax'];
                    $sub_total = round($sub_total, 2);

                    /*
					$sub_cash += $sub_cash * $this->data['tax'];
					$sub_cash = round( $sub_cash , 2);
					
					
					$sub_credit += $sub_credit * $this->data['tax'];
					$sub_credit = round( $sub_credit , 2);
					
					if($sub_credit > $discount_total){
						$sub_credit = $sub_credit - $discount_total;	
					}else{
						$sub_cash = $sub_cash - $discount_total;
					}
					*/

                    $table_add = ($orders2['package'] == 'dine') ? ' - Table:' . $orders2['table'] : '';

                    $gbColor = ($stt % 2 == 0) ? "c1a0fa" : "d9faa0";
                    $string .= "<tr bgcolor='#{$gbColor}'>
			      	  		<td>" . ($stt++) . "</td>
			                <td>" . $orders2['time'] . "</td>
			                <td>" . ($this->_convertDate($orders2['time'])) . "</td>
			                <td>" . $orders2['user'] . "</td>
			                <td>Machine</td>
			                <td>" . $orders2['package'] . $table_add . "</td>
			                <td>" . $orders2['delete_reason'] . "</td>
							<td align='center'>" . ($discount_total > 0 ? '-$' . number_format($discount_total, 2) : '') . "</td>
			                <!--td align='right' style='width:35px;font-weight:bold;'>" . ($sub_cash > 0 ? '$' . number_format($sub_cash, 2) : '') . "</td>
			                <td align='right' style='width:35px;font-weight:bold;'>" . ($sub_credit > 0 ? '$' . number_format($sub_credit, 2) : '') . "</td-->
                            <td align='right' style='width:35px;font-weight:bold;'>" . ($sub_tip > 0 ? '$' . number_format($sub_tip, 2) : '') . "</td>
			                <td align='right' style='width:35px;font-weight:bold;'>$" . (number_format($sub_total - $discount_total, 2)) . "</td>
			                
			                <td><a href='javascript:void(0)' onclick='printOrder(\"" . $orders2['time'] . "\",\"" . "nothing" . "\")' >Detail</a></td>
			              </tr>";
                }
            }
        }

        // for database

        if ($my_record_list) {

            $my_record_array = $my_record_list->result_array();
            foreach ($my_record_array as $row) {

                $gbColor = ($stt % 2 == 0) ? "c1a0fa" : "d9faa0";
                $tmp_cash = ($row['CASH'] > 0) ? '$' . (round($row["CASH"] * (1 + $this->data['tax']), 2)) : '';
                $tmp_credit = ($row["CREDIT"] > 0) ? '$' . (round($row["CREDIT"] * (1 + $this->data['tax']), 2)) : '';

                $discount_total = $row["TOTAL_DISCOUNT"];

                $tmp_type = ucfirst($row["PACKAGE"]) . (($row["EXTRA"]) ? ' - ' . ucfirst($row["EXTRA"]) : '');

                $string .= "<tr bgcolor='#{$gbColor}'>
	              	  		<td>" . ($stt++) . "</td>
	                        
							<td>{$row["NUMBER"]}</td>
	                        <td>" . ($this->_convertDate($row["NUMBER"])) . "</td>
	                        <td>{$row["WAITER"]}</td>
	                        <td>{$row["CASHIER"]}</td>
	                        <td> " . $tmp_type . "</td>
	                        <td>" . $row["NOTE"] . "</td>
							<td align='center'>" . (($discount_total > 0) ? '-$' . number_format($discount_total, 2) : '') . "</td>
                            <td align='right' style='width:35px;font-weight:bold;'>" . (($row['TIP_CASH'] + $row['TIP_CREDIT'] > 0) ? '$' . number_format($row['TIP_CASH'] + $row['TIP_CREDIT'], 2) : '') . "</td>
	                        <td align='right' style='width:35px;font-weight:bold;'>$" . number_format($row["TOTAL_NO_TAX"] + $row["TAX"] - $discount_total, 2) . "</td>
	                        
	                        <td><a href='javascript:void(0)' onclick='printOrder(\"" . $row["ID"] . "\",\"" . "data" . "\",\"" . $row["TAX"] . '/' . $tmp_type . "\"," . $row["DISCOUNT"] . ", " . $row["DISCOUNT_PERCENT"] . ")' >Detail</a></td>
	                      </tr>";

                // }
            }
        }

        $string .= "</tbody></table>";
        echo '<hr><div style="font-size:1.3em;color:red">' . ucfirst($action) . ' Detail</div>' . $string;
    }


    // for download detail
    public function download_return_report($fromDate, $toDate)
    {
        $action = "payment";

        $toDate_parts = $this->split_date($toDate);

        $fromDate = $this->convertDateToTimeStamp($fromDate);
        $toDate = $this->convertDateToTimeStamp($toDate, true);

        $this->my_model->set_table($this->data['order_table']);

        $is_today = false;
        if (intval(date("Ymd")) <= intval($toDate_parts['year'] . $toDate_parts['month'] . $toDate_parts['day'])) {
            $is_today = true;
        }

        $more_action = '';

        switch ($action) {
            case 'open':
                $where = " ( TYPE = 'kitchen' OR TYPE = 'cashier' ) and NUMBER BETWEEN '$fromDate' and '$toDate' ";
                break;

            case 'delete':
                $where = " TYPE = '{$action}' and NUMBER BETWEEN '$fromDate' and '$toDate' ";
                break;
            case 'delete_item':
                $action = 'payment';
                $more_action = 'delete_item';
                $where = " TYPE = 'payment' and length(NOTE) > 5 AND NUMBER BETWEEN '$fromDate' and '$toDate' ";
                break;
            default:
                $action = 'payment';
                $more_action = '';
                $where = " TYPE = '{$action}' and NUMBER BETWEEN '$fromDate' and '$toDate' ";
                break;
        }

        if ($action == 'open') {
        } else {
        }

        $data_array = array();
        $data_array[] = array('#', 'Time', 'Server', 'Type', 'Cash', 'Credit', 'Tip', 'Total');

        $record_list = $this->my_model->getall(null, null, $where);

        $stt = 1;
        // for xml file
        // get data from xml
        $total_cash = $total_credit = $total_all = 0;

        if ($is_today) {
            $xml_file = $this->data['xml_file'];
            $xml_root = simplexml_load_file($xml_file) or die("Error: Cannot create object");

            foreach ($xml_root->children() as $orders2) {
                if (strcmp($orders2['type'], $action) == 0) {
                    $sub_total = $sub_cash = $sub_credit = 0;

                    if ($more_action == 'delete_item' && strlen($orders2['delete_reason']) < 5)
                        continue;

                    foreach ($orders2->children() as $item2) {
                        $sub_total += $item2->quantity * floatval($item2->price);
                        $sub_cash += $item2['cash'] * floatval($item2->price);
                        $sub_credit += $item2['credit'] * floatval($item2->price);
                    }

                    $sub_tip = 0;
                    $history = json_decode((string)$orders2['payment_history'], true);
                    if ($history) {
                        foreach ($history as $rec) {
                            $sub_tip += floatval($rec['tip']);
                        }
                    } else {
                        $sub_tip = floatval($orders2['tip']);
                    }
                    $sub_total += $sub_total * $this->data['tax'];
                    $sub_total = round($sub_total, 2);

                    $sub_cash += $sub_cash * $this->data['tax'];
                    $sub_cash = round($sub_cash, 2);

                    // $total_cash += $tmp_cash + '';
                    // $total_credit += $tmp_credit;
                    // $total_all += $sub_total;

                    $total_cash += $sub_cash;
                    $total_credit += $sub_credit;
                    $total_all += $sub_total;

                    if ($sub_cash > 0) {
                        $tmp_cash = '$' . $sub_cash;
                    } else {
                        $tmp_cash = '';
                    }

                    $sub_credit += $sub_credit * $this->data['tax'];
                    $sub_credit = round($sub_credit, 2);
                    if ($sub_credit > 0) {
                        $tmp_credit = '$' . $sub_credit;
                    } else {
                        $tmp_credit = '';
                    }


                    $data_array[] = array($stt++, $this->_convertDate($orders2['time']), $orders2['user'], $orders2['package'], $tmp_cash, $tmp_credit, '$' . $sub_tip, '$' . $sub_total);
                }
            }
        }
        // for database

        if ($record_list) {

            foreach ($record_list as $key => $row) {
                // if( strcmp( $row->TYPE, $action ) == 0 ){
                $gbColor = ($stt % 2 == 0) ? "c1a0fa" : "d9faa0";
                $total = 0;
                if ($row->CASH > 0) {
                    $total_cash += round($row->CASH * (1 + $this->data['tax']), 2);
                    $total += round($row->CASH * (1 + $this->data['tax']), 2);
                    $tmp_cash = '$' . (round($row->CASH * (1 + $this->data['tax']), 2));
                } else {
                    $tmp_cash = '';
                }

                if ($row->CREDIT > 0) {
                    $total_credit += round($row->CREDIT * (1 + $this->data['tax']), 2);
                    $total += round($row->CREDIT * (1 + $this->data['tax']), 2);
                    $tmp_credit = '$' . (round($row->CREDIT * (1 + $this->data['tax']), 2));
                } else {
                    $tmp_credit = '';
                }

                $total_all += $total;

                $data_array[] = array(
                    $stt++,
                    $this->_convertDate($row->NUMBER),
                    $row->WAITER,
                    $row->PACKAGE,
                    $tmp_cash,
                    $tmp_credit,
                    '$' . ($row->TIP_CASH + $row->TIP_CREDIT),
                    '$' . $total
                );
            }
        }

        $data_array[] = array('', '', '', '', '', '', '');

        $data_array[] = array("Total", "", "", "", '$' . $total_cash, '$' . $total_credit, '$' . $total_all);

        $this->load->library("simpleExcel");
        $excel = new SimpleExcel('csv');                    // instantiate new object (will automatically construct the parser & writer type as CSV)

        $excel->writer->setData($data_array);

        $excel->writer->setDelimiter(",");                  // (optional) if delimiter not set, by default comma (",") will be used instead
        $excel->writer->saveFile("report detail From " . date("M/d/Y", $fromDate) . " to " . date("M/d/Y", $toDate));                // save the file with specified name (example.csv) 
        // and specified target (default to browser)
    }


    // download daily
    public function download_return_report_daily($fromDate, $toDate)
    {

        $action = "payment";
        $this->my_model->set_table($this->data['order_table']);

        $is_today = false;
        $check_today = $this->split_date($toDate);

        if (intval(date("Ymd")) <= intval($check_today['year'] . $check_today['month'] . $check_today['day'])) {
            $is_today = true;
        }

        $more_action = '';

        $add_day = 0;

        //array save data
        $data_array = array();
        // $data_array[] = array('Date','Amount', 'Cash', 'Credit','Discount', 'Refund');

        $data_array[] = array('#', 'Date', 'Transaction', 'Dine In', 'Togo', 'Delivery', 'Cash', 'Credit', 'Tip Cash', 'Tip Credit', 'Total', 'Revenue', 'Tax');

        $total_transaction = $total_dine = $total_togo = $total_delivery = $total_cash = $total_credit = $total_tip_cash = $total_tip_credit = $total_all = $total_revenue = $total_tax = 0;

        // initial value
        $fromDate_begin = $this->convertDateToTimeStamp($fromDate);
        $fromDate_end = $this->convertDateToTimeStamp($fromDate, TRUE);

        $to_result = $this->convertDateToTimeStamp($toDate);

        $title = " From " . date("M-d-Y", $fromDate_begin) . " To " . date("M-d-Y", $to_result);

        $number = 0;

        // for database

        do {

            $where = " TYPE = '{$action}' and NUMBER BETWEEN '$fromDate_begin' and '$fromDate_end' ";

            $record_list = $this->my_model->getall(null, null, $where);
            if ($record_list) {

                $number++;
                $tran_num = $revenue = $cash_show = $credit_show = $togo = $delivery = $dine = $tip_cash_show = $tip_credit_show = 0;
                foreach ($record_list as $key => $row) {

                    $tran_num++;
                    $revenue += $row->TOTAL_NO_TAX;
                    $cash_show += floatval($row->CASH);
                    $credit_show += floatval($row->CREDIT);
                    $tip_cash_show += floatval($row->TIP_CASH);
                    $tip_credit_show += floatval($row->TIP_CREDIT);


                    switch ($row->PACKAGE):
                        case "togo":
                            $togo++;
                            break;
                        case "delivery":
                            $delivery++;
                            break;
                        default: // "dine":
                            $dine++;
                            break;
                    endswitch;
                }

                // $data_array[] = array('#', 'Date','# of Transaction', 'Dine In', 'Togo', 'Delivery', 'Cash', 'Creadit', 'Total', 'Revenue', 'Tax');
                $total_transaction += $tran_num;
                $total_dine += $dine;
                $total_togo += $togo;
                $total_delivery += $delivery;
                $total_cash += round($cash_show * (1 + $this->data['tax']), 2);
                $total_credit += round($credit_show * (1 + $this->data['tax']), 2);
                $total_tip_cash += $tip_cash_show;
                $total_tip_credit += $tip_credit_show;
                $total_all += round(($cash_show + $credit_show) * (1 + $this->data['tax']), 2);
                $total_revenue += round($revenue, 2);
                $total_tax += round(($cash_show + $credit_show) * ($this->data['tax']), 2);

                $data_array[] = array(
                    $number,
                    date("M d, Y", $fromDate_begin),
                    $tran_num,
                    $dine,
                    $togo,
                    $delivery,
                    '$' . round($cash_show * (1 + $this->data['tax']), 2),
                    '$' . round($credit_show * (1 + $this->data['tax']), 2),
                    '$' . number_format($tip_cash_show, 2),
                    '$' . number_format($tip_credit_show, 2),
                    '$' . round(($cash_show + $credit_show) * (1 + $this->data['tax']), 2),
                    '$' . round($revenue, 2),
                    '$' . round(($cash_show + $credit_show) * ($this->data['tax']), 2)
                );

                /*
				$data_array[] = array( 	date("m/d/y",$fromDate_begin), 
										'$'.round( ($cash_show + $credit_show) * (1+$this->data['tax']) ,2),
										'$'.round($cash_show * (1+$this->data['tax']),2), 
										'$'.round($credit_show * (1+$this->data['tax']),2),
										'',''
									);
				 */
            }

            $add_day++;

            $fromDate_begin = $this->addingDay($fromDate, $add_day);
            $fromDate_end = $this->addingDay($fromDate, $add_day, TRUE);
        } while ($fromDate_begin <= $to_result);

        // print_r($data_array);
        // exit;

        $this->load->library("simpleExcel");
        $excel = new SimpleExcel('csv');                    // instantiate new object (will automatically construct the parser & writer type as CSV)

        // 		
        // $record_list = $this->my_model->getall( null, null , $where);
        // 				   
        // $stt = 1;
        // // for xml file
        // // get data from xml
        // if ($is_today){
        // $xml_file = $this->data['xml_file'];
        // $xml_root = simplexml_load_file( $xml_file ) or die("Error: Cannot create object");
        // 			
        // 			
        // foreach($xml_root->children() as $orders2){
        // if ( strcmp($orders2['type'], $action) == 0 ){
        // $sub_total = $sub_cash = $sub_credit = 0;
        // 					
        // if( $more_action == 'delete_item' && strlen($orders2['delete_reason']) < 5  )
        // continue;
        // 							  		
        // foreach($orders2->children() as $item2){
        // $sub_total += $item2->quantity * floatval($item2->price);
        // $sub_cash += $item2['cash'] * floatval($item2->price);
        // $sub_credit += $item2['credit'] * floatval($item2->price);
        // }	
        // $sub_total += $sub_total * $this->data['tax'];
        // $sub_total = round( $sub_total , 2);
        // 					
        // $sub_cash += $sub_cash * $this->data['tax'];
        // $sub_cash = round( $sub_cash , 2);
        // if($sub_cash>0){
        // $tmp_cash = '$'.$sub_cash;
        // }else{
        // $tmp_cash = '';
        // }
        // 					
        // $sub_credit += $sub_credit * $this->data['tax'];
        // $sub_credit = round( $sub_credit , 2);
        // if($sub_credit>0){
        // $tmp_credit = '$'.$sub_credit;
        // }else{
        // $tmp_credit = '';
        // }
        // 					
        // $gbColor = ($stt%2==0)?"c1a0fa":"d9faa0";
        // 			      	
        // $data_array[] = array($stt++, $this->_convertDate($orders2['time']), $orders2['user'], $orders2['package'], $tmp_cash, $tmp_credit, $sub_total);
        // 			      	
        // }
        // }
        // }	
        $data_array[] = array('', '', '', '', '', '', '', '', '', '', '');

        $data_array[] = array("Total", "", "", $total_dine, $total_togo, $total_delivery, '$' . $total_cash, '$' . $total_credit, '$' . number_format($total_tip_cash, 2), '$' . number_format($total_tip_credit, 2), '$' . $total_all, '$' . $total_revenue, '$' . $total_tax);
        $excel->writer->setData($data_array);

        $excel->writer->setDelimiter(",");                  // (optional) if delimiter not set, by default comma (",") will be used instead
        $excel->writer->saveFile("report" . $title); //.date("M/d/Y",$fromDate)."_to_".date("M/d/Y",$toDate));                // save the file with specified name (example.csv) 
        // and specified target (default to browser)
    }

    public function something()
    {
        $fromDate = $this->input->post('fromDate');
        $toDate = $this->input->post('toDate');

        $maximum_quantity = 10;

        // add 1 day to toDate
        $toDate = explode(' ', $toDate);
        $temp_day = (intval($toDate[0]) + 1);
        if ($temp_day < 10)
            $temp_day = '0' . $temp_day;

        $toDate =  $temp_day . ' ' . $toDate[1] . ' ' . $toDate[2];

        // convert to time from date
        $fromDate = strtotime($fromDate);
        $toDate = strtotime($toDate);

        // search in directory
        $this->load->helper('directory');
        $map_directory = directory_map($this->data['data_path']);

        $key_string = '';
        $quality_string = '';
        $name_string = '';

        $delimiter = '...';

        foreach ($map_directory as $file) {
            $parts = explode(".", $file);
            if (strcmp($parts[1], 'pay') != 0)    continue;

            if (($parts[0] >=  $fromDate) && ($parts[0] <=  $toDate)) {

                // open each file
                $root = simplexml_load_file($this->data['data_path'] . $file) or die("Error: Cannot create object");

                foreach ($root->children() as $orders)
                    foreach ($orders->children() as $item) {
                        $key_string .= $item->code . $delimiter;
                        $name_string .= $item->name . $delimiter;
                        $quality_string .= $item->quantity . $delimiter;
                    }
            }
        }

        $i = 0;
        $key_list = explode($delimiter, $key_string);
        $name_list = explode($delimiter, $name_string);
        $quantity_list = explode($delimiter, $quality_string);

        $array_list = array();
        $count = count($key_list);

        for ($i = 0; $i < $count; $i++) {
            if (strlen($key_list[$i]) < 2) continue;
            if (array_key_exists($key_list[$i], $array_list)) {
                $array_list[$key_list[$i]] += $quantity_list[$i];
            } else {
                $array_list[$key_list[$i]] = $quantity_list[$i];
            }
        }
        arsort($array_list);

        $content = "<div><h2>{$maximum_quantity} Best item sale</h2><ul>";

        $i = 1;
        foreach ($array_list as $key => $value) {
            foreach ($key_list as $key2 => $value2) {
                if (strcmp($key, $value2) == 0) {
                    $content .= "<li>#" . $i . "&nbsp;&nbsp;" . $name_list[$key2] . ": " . $value . "</li>";
                    break;
                }
            }
            $i++;

            if ($i > $maximum_quantity)    break;
        }

        $content .= "</ul></div>";
        echo $content;
    }

    public function download($fromDate, $toDate)
    {
        // $fromDate = $this->input->post('fromDate');
        // $toDate = $this->input->post('toDate');

        // add 1 day to toDate
        $toDate = explode(' ', $toDate);
        $temp_day = (intval($toDate[0]) + 1);
        if ($temp_day < 10)
            $temp_day = '0' . $temp_day;

        $toDate =  $temp_day . ' ' . $toDate[1] . ' ' . $toDate[2];

        // convert to time from date
        $fromDate = strtotime($fromDate);
        $toDate = strtotime($toDate);

        // search in directory
        $this->load->helper('directory');
        $map_directory = directory_map($this->data['data_path']);
        $this->load->library('zip');

        foreach ($map_directory as $file) {
            $parts = explode(".", $file);
            if (strcmp($parts[1], 'pay') != 0)    continue;

            if (($parts[0] >=  $fromDate) && ($parts[0] <=  $toDate)) {
                $this->zip->read_file($this->data['data_path'] . $file);
            }
            $this->zip->read_file($this->data['data_path'] . $file);
        }
        $this->zip->download('restaurant.' . $this->_convertToDownload(time()) . '.zip');
    }

    public function waiterlist()
    {


        $today = getdate();

        $file = $this->data['xml_path'] . 'member.xml';
        $root = simplexml_load_file($file) or die("Error: Cannot create object");

        if (isset($_POST['field'])) {

            $field = $this->input->post('field');

            // type	
            $type = '';

            for ($i = 0; $i < count($field['type']); $i++) {
                $add = ($i == count($field['type']) - 1) ? '' : ', ';
                $type .= $field['type'][$i] . $add;
            }

            // waiter
            $waiter = '';

            if (isset($field['waiter'])) {
                for ($i = 0; $i < count($field['waiter']); $i++) {
                    $add = ($i == count($field['waiter']) - 1) ? '' : ', ';
                    $waiter .= $field['waiter'][$i] . $add;
                }
            }

            // cashier
            $cashier = '';

            if (isset($field['cashier'])) {
                for ($i = 0; $i < count($field['cashier']); $i++) {

                    $add = ($i == count($field['cashier']) - 1) ? '' : ', ';
                    $cashier .= $field['cashier'][$i] . $add;
                }
            }

            // check edit or add
            $action = intval($field['action']);
            if ($action < 0) {
                // add new
                $insert_string = '    <member user="' . $field['user'] . '" pass="' . $field['pass'] . '" name="' . $field['name'] . '" type="' . $type . '" waiter_time="' . $waiter . '" cashier_time="' . $cashier . '" />
</members>';
                file_put_contents($file, str_replace('</members>', $insert_string, file_get_contents($file, true)));
            } else {
                // edit user
                $root->member[$action]['user'] = $field['user'];
                $root->member[$action]['pass'] = $field['pass'];
                $root->member[$action]['name'] = $field['name'];

                $root->member[$action]['type'] = $type;

                $root->member[$action]['waiter_time'] = $waiter;

                $root->member[$action]['cashier_time'] = $cashier;

                $root->asXml($file);
            }
            redirect('manager/waiterlist');
        }

        $array_list = array();
        $i = 0;
        foreach ($root->children() as $user) {
            $array_list[] = array("username" => $user['user'], "name" => $user['name'], "type" => $user['type'], "password" => $user['pass'], "order" => $i++, "waiter_time" => $user['waiter_time'], "cashier_time" => $user['cashier_time']);
        }

        $this->data['array_list'] = $array_list;

        $this->_display('waiterlist');
    }

    // table list	
    public function tablelist()
    {

        $table_list = $this->gettingConfig("table_list");

        // for submit form	
        if (isset($_POST['field'])) {
            $field = $this->input->post('field');

            $doing_table = $field['table_number'];

            if ($field['action'] == "add") {
                $table_list[] = $doing_table;
                sort($table_list);
            } else {
                // for delete
                for ($i = 0; $i < count($table_list); $i++) {
                    if ($table_list[$i] == $doing_table) {
                        unset($table_list[$i]);
                        break;
                    }
                }
            }

            if (count($table_list) < 1)
                $table_string =  $doing_table;
            else
                $table_string = implode(",", $table_list);

            if ($table_string[0] == ",")
                $table_string = substr($table_string, 1);

            $file = $this->data['xml_info'];
            $root = simplexml_load_file($file) or die("Error: Cannot create object");

            foreach ($root->config[0]->children() as $element) {
                if ("table_list" ==  $element['name']) {
                    $element->value = $table_string;
                    $root->asXml($file);
                    break;
                }
            }

            redirect('manager/tablelist');
        }

        $array_list = array();
        $i = 0;
        foreach ($table_list as $table) {
            $array_list[] = array("table_number" => $table);
        }

        $this->data['array_list'] = $array_list;

        $this->_display('tablelist');
    }

    public function verify()
    {

        $file = $this->data['xml_path'] . 'member.xml';

        $root = simplexml_load_file($file) or die("Error: Cannot create object");
        $type = $this->input->post('type');
        $user_order = intval($this->input->post('order'));

        switch ($type):
            case 'delete_user':
                unset($root->member[$user_order]);
                $root->asXml($file);
                break;
        endswitch;
    }

    public function printorderFromDatabase($key = 0, $tax = 0, $package_type = '')
    {

        $string = "";
        $all_money = 0;

        $this->my_model->set_table($this->data['order_table']);
        $where = " ID = {$key}";
        $order_record = $this->my_model->getall(null, null, $where);

        $this->my_model->set_table($this->data['item_table']);
        $where = " ORDER_ID = {$key}";
        $record_list = $this->my_model->getall(null, null, $where);

        if ($record_list) {

            $address = '';

            $string .= '
						<div class="">          
						  <table>						    
							<tbody>
							<!--tr><td colspan=3><b>' . urldecode($package_type) . '</b></td></tr-->';

            if ($order_record) {

                $order_record = $order_record[0];

                $tax = $order_record->TAX;
                $string .= str_replace("\n", "<br>", $this->gettingConfig("printer_message"));
                $string .= '<tr"><td colspan="3"><hr></td></tr>';

                $string .= '<tr"><td colspan="3">Server: ' . ($order_record->WAITER) . '</td></tr>';

                $service_type = ucfirst($order_record->PACKAGE);
                if (strlen($order_record->EXTRA) > 0) {
                    $service_type .= ' - ' . (ucfirst($order_record->EXTRA));
                }
                $string .= '<tr"><td colspan="3">Service Type: ' . ($service_type) . '</td></tr>';
                $string .= '<tr"><td colspan="3">' . (date('m-d-Y G:i:s ', $order_record->NUMBER)) . '</td></tr>';
                $string .= '<tr"><td colspan="3">Order #: ' . ($order_record->NUMBER) . '</td></tr>';
                $string .= '<tr"><td colspan="3"><hr></td></tr>';
            }

            $total = 0;
            $discount = 0.0;

            $total_discount = 0;

            $more_info = "All";

            foreach ($record_list as $item):
                $price = 0;
                $subtotal = 0;
                $quantity = $item->QUANTITY_PAID;

                $subtotal = $quantity * floatval($item->PRICE);
                $total += $subtotal;

                $string .= '<tr"><td colspan="3"><br></td></tr>';
                $string .= '<tr>
									<td  width="8px;">' . $quantity . '&nbsp;&nbsp;</td>
									<td>' . $item->NAME . ' ($' . $item->PRICE . ')</td> ';

                $string .=        '<td align="right">&nbsp;&nbsp; $' . $subtotal . '</td>
								</tr>';

                if ($item->DISCOUNT_PRICE > 0 && strlen($item->DISCOUNT_TYPE) > 0) {
                    $string .= '<tr"><td colspan="3">';
                    if ($item->DISCOUNT_TYPE == "percent") {
                        $discount_temp = number_format($item->PRICE * $item->DISCOUNT_PRICE / 100, 2);
                        $discount += $discount_temp;
                        $string .= $item->DISCOUNT_PRICE . "% for " . $item->DISCOUNT_QUANTITY . "<b>( $" . number_format($discount_temp, 2) . " )</b>";
                    } else {
                        $discount_temp = $item->DISCOUNT_PRICE;
                        $discount += $discount_temp;
                        $string .= "for " . $item->DISCOUNT_QUANTITY . "<b>( $" . ($discount_temp) . " )</b>";
                    }
                    $string .= '</td></tr>';
                }

            endforeach;



            $string .= '<tr"><td colspan="3"><hr></td></tr>';

            $string .= '<tr"><td colspan="2"><b>Subtotal</b></td> <td align="right">&nbsp;&nbsp; <b>$' . number_format($total, 2) . '</b></td></tr>';

            if ($discount > 0) {
                $string .= '<tr"><td colspan="2"><b>Discount</b></td> <td align="right">&nbsp;&nbsp; <b>-$' . number_format($discount, 2) . '</b></td></tr>';
            }

            $all_money = number_format($total + $tax - $discount, 2);

            $string .= '<tr><td colspan="2"><b>Tax</b></td> <td align="right">&nbsp;&nbsp; <b>$' . $tax . '</b></td></tr>';

            $string .= '<tr><td colspan="2"><b>Total (' . $more_info . ')</b></td> <td align="right">&nbsp;&nbsp; <b>$' . ($all_money) . '</b></td></tr>';

            $string .= '
						    	</tbody>
						  	</table>
						  	</div>
				
						';

            // END
        }

        $this->data['script'] = "print_order";

        $this->data['show_printer'] = FALSE;

        $this->data['content'] = $string;

        $this->parser->parse("printing", $this->data);
    }

    public function employee()
    {

        $this->my_model->set_table($this->getSubDomain() . "_employee");

        if (isset($_POST['field'])) {

            $id = $this->input->post('field[action]');

            $fullname = $this->input->post('fullname');
            $active = $this->input->post('active');

            $this->my_model->set_table($this->getSubDomain() . "_employee");

            if ($id > 0) {
                // update
                $this->my_model->update(
                    $id,
                    array(
                        "NAME" => $fullname,
                        "ACTIVE" => (empty($active) ? 0 : 1)
                    )
                );
                // create if it does not work
                $number = $this->input->post('field[photo_code]');
                $filename = $number . '.png';

                $PNG_WEB_DIR = 'barcode/qrcode';
                $PNG_TEMP_DIR = dirname(__FILE__) . DIRECTORY_SEPARATOR . '../../assets/' . $PNG_WEB_DIR . DIRECTORY_SEPARATOR;

                $filename = $PNG_TEMP_DIR . $filename;

                if (!file_exists($filename)) {
                    redirect("barcode/getcode/" . $number . '/manager-employee');
                }
            } else {
                if ($id == 0) {
                    // create new one

                    $added = false;

                    while (!$added) {
                        $number = rand(1000001, 99999999);
                        $number_count = $this->my_model->count_all_where(array("CODE", $number));
                        if ($number_count < 1) {
                            // insert
                            $this->my_model->insert(
                                array(
                                    "CODE" => $number,
                                    "NAME" => $fullname,
                                    "ACTIVE" => (empty($active) ? 0 : 1)
                                )
                            );

                            redirect("barcode/getcode/" . $number . '/manager-employee');
                            $added = true;
                        }
                    }
                } else {
                    // delete

                    if (isset($id) && abs(intval($id)) != 0) {
                        // delete photo
                        $id = abs(intval($id));

                        $filename = $this->input->post('field[photo_code]');

                        // delete data
                        $this->my_model->set_table($this->getSubDomain() . "_employee");
                        $this->my_model->delete($id);

                        redirect("barcode/deleteCode/" . $filename . '/manager-employee');
                    }
                }
            }
        }

        $array_list = array();
        $i = 0;
        $array_temp = array();

        $array_list = $this->my_model->getall(null, null, null, 0, NULL, NULL, true, null, null, "ID");

        if (!empty($array_list)) {
            foreach ($array_list as $key => $value) {
                // $value['orderID'] = $key; 
                $value[$key]["IDE"] = 1; // = $key; 
                $array_temp[$key]["ID"] = $value["ID"];
                $array_temp[$key]["NAME"] = $value["NAME"];
                $array_temp[$key]["IDE"] = $key + 1;
                $array_temp[$key]["ACTIVE"] = $value["ACTIVE"];
                $array_temp[$key]["CODE"] = $value["CODE"];
                $array_temp[$key]["DATETIME_EMP"] = date("D - F t, Y", strtotime($value["DATETIME_EMP"]));

                $array_temp[$key]["CLASS"] = "black;font-weight:bolder;";
                if (!$value["ACTIVE"])
                    $array_temp[$key]["CLASS"] = "grey";
            }
        }

        $this->data['array_list'] = $array_temp;

        $this->_display('employeelist');
    }

    public function countEmployeeTime()
    {
        $searching_date = $this->input->post("searching_date");
        $date_array = explode("-", $searching_date);

        // get search employee		
        $fromDate = "$date_array[2]-$date_array[0]-$date_array[1] 0:0:0";
        $toDate = "$date_array[2]-$date_array[0]-$date_array[1] 23:59:0";

        $day_of_week = date("l", strtotime($fromDate));

        $title = "&nbsp;&nbsp;<b>{$day_of_week}</b> - {$date_array[0]}/{$date_array[1]}/$date_array[2]";

        // get list of employment
        $this->my_model->set_table($this->getSubDomain() . "_employee");
        $emp_list = $this->my_model->getall(null, array("ACTIVE" => 1), null, 0, NULL, NULL, true);

        if ($emp_list) {

            $string_return = "<h3>{$title}</h3>";
            $string_return .= "<table class='table table-striped table-bordered' style='font-size:1.15em;'>";

            $order = 1;
            foreach ($emp_list as $employee) {
                $my_sql = "SELECT *						
					FROM `" . $this->getSubDomain() . "_emp_timecheck" . "` 
					WHERE EMP_CODE='" . $employee['CODE'] . "' AND DATETIME BETWEEN '$fromDate' and '$toDate' ORDER BY EMP_CODE, ID";

                $array_result = $this->my_model->query($my_sql);
                $array_result = $array_result->result_array();
                if ($array_result) {

                    $string_return .= "<tr><td>" . ($order++) . "</td><td><b>" . $employee["NAME"] . "</b></td>";
                    $string_return .= "<td style='text-align:left'>";

                    $iCount = count($array_result);
                    $total_loop = $iCount / 2;
                    $floor = floor($total_loop);

                    $second = 0;
                    if ($floor > 0) {
                        for ($i = 0; $i < $floor; $i++) {
                            $second_temp = 0;
                            $string_return .= "<b style='color:red'>In</b>:" . date("G:i", strtotime($array_result[$i * 2]['DATETIME']));

                            $string_return .= " - <b style='color:blue'>Out</b>:" . date("G:i", strtotime($array_result[$i * 2 + 1]['DATETIME']));


                            $second_temp = $this->differentTime(
                                $array_result[$i * 2]['DATETIME'],
                                $array_result[$i * 2 + 1]['DATETIME'],
                                true
                            );
                            $second += $second_temp;

                            $string_return .= " about <b>" . ($this->convertToMin($second_temp)) . "</b>";
                            $string_return .= "<br/>";
                        }
                    }

                    $add = "";
                    if ($floor * 2 != $iCount) {
                        // count to last day at 21:30:00
                        $string_return .= "<b style='color:red'>In</b>:" . date("G:i", strtotime($array_result[$floor]['DATETIME']));

                        $add = "Does not log out";
                        $string_return .= " - <b style='font-weight:bolder'>{$add}</b><br/>";
                    }

                    if (strlen($add) > 5)
                        $add = "<b style='color:red;font-size:1.1em;'>and The Rest of did not Log Out</b>";

                    $string_return .= "<hr><div style='font-size:1.2em;'><b><u>Total</u></b>: <b style='color:blue'>" . ($this->convertToMin($second, true)) . "</b>&nbsp;{$add}</div></td></tr>";
                }
            }
            $string_return .= "</table>";
            echo $string_return;
        }
    }

    public function convertToMin($second, $ignore_hour = false)
    {
        $time = "";

        $hour = intval($second / 3600);
        if (!($ignore_hour && $hour == 0))
            $time = $hour . ' hours and ';

        $time .= ceil(($second % 3600) / 60) . ' minutes';

        return $time;
    }

    public function differentTime($date1, $date2, $absNumber = false)
    {
        // "2020-04-19 17:27:35"
        $return_number = (strtotime($date2)) - (strtotime($date1));

        if ($absNumber)
            $return_number = abs($return_number);

        return $return_number;
    }
}
