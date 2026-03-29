<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Loading extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->data['title_page'] = 'Loading Data';
    }

    public function xml_append(SimpleXMLElement $to, SimpleXMLElement $from)
    {
        $toDom = dom_import_simplexml($to);
        $fromDom = dom_import_simplexml($from);
        $toDom->appendChild($toDom->ownerDocument->importNode($fromDom, true));
    }

    public function menu($type = "")
    {

        // open info.xml file
        $filename = $this->data['xml_category'];
        $root = $this->openXml($filename);

        switch ($this->input->post("type")):

            case 'createMenuItem':

                // get info
                $order = $this->input->post("order");
                $name = $this->input->post("name");
                $code = $this->input->post("code");
                $lunch_price = $this->input->post("lunch");
                $dinner_price = $this->input->post("dinner");
                $catCode = $this->input->post("catCode");

                $submenu = $this->input->post("submenu");
                $subList = $this->input->post("subList");
                $subList = json_decode($subList);

                $cat = '';
                $color = '';

                // get color of category
                foreach ($root->children() as $orders) {
                    if ($orders->code == $catCode) {
                        $color = (string)$orders->color;
                        break;
                    }
                }

                // open xml
                $lunch_file = $this->data['xml_path'] . 'price_lunch.xml';
                $dinner_file = $this->data['xml_path'] . 'price_dinner.xml';

                $root_lunch = $this->openXml($lunch_file);
                $root_dinner = $this->openXml($dinner_file);

                // check code exist
                $exist = FALSE;

                foreach ($root_lunch->children() as $lunch) {
                    if ($lunch['code'] == $code) {
                        $exist = TRUE;
                        break;
                    }
                }

                if (!$exist) {
                    // Add a child for lunch
                    $item = $root_lunch->addChild("item");
                    $item->addAttribute('number', $order);
                    $item->addAttribute('category', $catCode);
                    $item->addAttribute('name', $name);
                    $item->addAttribute('code', $code);
                    $item->addAttribute('price', $lunch_price);
                    $item->addAttribute('color', $color);
                    $item->addAttribute('submenu', $submenu);

                    foreach ($subList as $record) {
                        $item->addAttribute(trim("{$record->subName}"), $record->subValue);
                    }

                    // $root_lunch->asXML($lunch_file);
                    $this->writeFile($root_lunch->asXML(), $lunch_file);

                    // Add a child for dinner
                    $item = $root_dinner->addChild("item");
                    $item->addAttribute('number', $order);
                    $item->addAttribute('category', $catCode);
                    $item->addAttribute('name', $name);
                    $item->addAttribute('code', $code);
                    $item->addAttribute('price', $dinner_price);
                    $item->addAttribute('color', $color);
                    $item->addAttribute('submenu', $submenu);

                    foreach ($subList as $record) {
                        $item->addAttribute(trim("{$record->subName}"), $record->subValue);
                    }

                    // $root_dinner->asXML($dinner_file);
                    $this->writeFile($root_dinner->asXML(), $dinner_file);
                } else {
                    echo "This code existed. Please use another code OR contact to Admin.";
                }



                break;

            case 'editMenuItem':
                $order = $this->input->post("order");
                $name = $this->input->post("name");
                $code_temp = $this->input->post("code");
                $code = $this->input->post("code_temp");

                $lunch_price = $this->input->post("lunch");
                $dinner_price = $this->input->post("dinner");
                $submenu = $this->input->post("submenu");
                $subList = $this->input->post("subList");
                $subList = json_decode($subList);

                $catCode = $this->input->post("catCode");
                $bestItem = $this->input->post("bestItem");

                $speech_text = $this->input->post("speech_text");
                $speech_lang = $this->input->post("speech_lang");

                // open xml
                $lunch_file = $this->data['xml_path'] . 'price_lunch.xml';
                $dinner_file = $this->data['xml_path'] . 'price_dinner.xml';

                $root_lunch = $this->openXml($lunch_file);
                $root_dinner = $this->openXml($dinner_file);

                // for lunch
                foreach ($root_lunch->children() as $lunch) {
                    if ($lunch['code'] == $code) {
                        if ($code != $code_temp)
                            $lunch['code'] = $code_temp;

                        $lunch['number'] = $order;
                        $lunch['name'] = $name;
                        $lunch["price"] = $lunch_price;
                        $lunch["submenu"] = $submenu;
                        $lunch["bestItem"] = $bestItem;
                        $lunch["speech_text"] = $speech_text;
                        $lunch["speech_lang"] = $speech_lang;
                        $lunch["category"] = $catCode;

                        foreach ($subList as $record) {
                            $lunch[trim("{$record->subName}")] = $record->subValue;
                        }

                        // $root_lunch->asXML( $lunch_file );
                        $this->writeFile($root_lunch->asXML(), $lunch_file);
                        echo 1;

                        break;
                    }
                }

                // for dinner
                foreach ($root_dinner->children() as $dinner) {
                    if ($dinner['code'] == $code) {
                        if ($code != $code_temp)
                            $dinner['code'] = $code_temp;

                        $dinner['number'] = $order;
                        $dinner['name'] = $name;
                        $dinner['price'] = $dinner_price;
                        $dinner["submenu"] = $submenu;
                        $dinner["bestItem"] = $bestItem;
                        $dinner["speech_text"] = $speech_text;
                        $dinner["speech_lang"] = $speech_lang;
                        $dinner["category"] = $catCode;

                        foreach ($subList as $record) {
                            $dinner[trim("{$record->subName}")] = $record->subValue;
                        }

                        // $root_dinner->asXml( $dinner_file );
                        $this->writeFile($root_dinner->asXml(), $dinner_file);
                        echo 2;

                        break;
                    }
                }



                break;

            case 'deleteMenuItem':
                $code = $this->input->post("code");

                // open xml
                $lunch_file = $this->data['xml_path'] . 'price_lunch.xml';
                $dinner_file = $this->data['xml_path'] . 'price_dinner.xml';

                $root_lunch = $this->openXml($lunch_file);
                $root_dinner = $this->openXml($dinner_file);

                //Use XPath to find target node for removal

                // for lunch
                $result = $root_lunch->xpath("//item");

                while (list(, $node) = each($result)) {
                    if ((string)$node['code'] == $code) {

                        $domRef = dom_import_simplexml($node); //Select position 0 in XPath array

                        $domRef->parentNode->removeChild($domRef);

                        // file_put_contents( $lunch_file  , $root_lunch->saveXML() );	
                        $this->writeFile($root_lunch->saveXML(), $lunch_file);
                        echo 1;
                        break;
                    }
                }

                // for dinner
                $result = $root_dinner->xpath("//item");

                while (list(, $node) = each($result)) {
                    if ((string)$node['code'] == $code) {

                        $domRef = dom_import_simplexml($node); //Select position 0 in XPath array

                        $domRef->parentNode->removeChild($domRef);

                        file_put_contents($dinner_file, $root_dinner->saveXML());
                        echo 2;
                        break;
                    }
                }

                break;

            case 'itemList':
                $data = $this->input->post("data");
                $data = explode("::", $data);
                $categoryCode = $data[0];

                $this->datasub['cateName'] = $data[1];

                // open lunch and dinner price file xml

                $root_lunch = @$this->openXml($this->data['xml_path'] . 'price_lunch.xml');
                $root_dinner = @$this->openXml($this->data['xml_path'] . 'price_dinner.xml');

                $this->datasub['submenu'] = $this->getSubMenu();

                $itemList = array();

                //get lunch List
                foreach ($root_lunch->children() as $lunch) {
                    if ($lunch['category'] == $categoryCode) {
                        $itemList["{$lunch['code']}"] = array($lunch['name'], $lunch['price']);
                    }
                }


                // get dinner List
                foreach ($root_dinner->children() as $dinner) {
                    if ($dinner['category'] == $categoryCode) {
                        foreach ($itemList as $key => $value) {
                            if ($dinner['code'] == $key) {
                                array_push($itemList["{$dinner['code']}"], $dinner['price'], $dinner['code'], $dinner['number'], $dinner['submenu']);

                                foreach ($this->datasub['submenu'] as $subMenu_record) {
                                    array_push($itemList["{$dinner['code']}"], $dinner["{$subMenu_record}"]);
                                }

                                array_push($itemList["{$dinner['code']}"], $dinner["bestItem"], $dinner["speech_text"], $dinner["speech_lang"]);

                                break;
                            }
                        }
                    }
                }

                // save catalog list
                $cat_file = $this->data['xml_category'];

                $cat_root = $this->openXML($cat_file);

                $cat_list = array();

                foreach ($cat_root->children() as $orders) {
                    $cat_list["{$orders->code}"] = strval($orders->title);
                }

                $this->datasub["cat_list"] = $cat_list;

                $this->datasub['itemList'] = $itemList;
                $this->datasub['catCode'] = $categoryCode;
                $this->datasub['image'] = $this->data['assets'] . "images/section/";


                // write Item table

                $str = $this->parser->parse('menuItem', $this->datasub, true);

                echo $str;

                break;

            case 'deleteCat':

                $code = $this->input->post("code");
                $elementExist = false;
                // check empty
                $root_lunch = $this->openXml($this->data['xml_path'] . 'price_lunch.xml');

                foreach ($root_lunch->children() as $lunch) {
                    if ($lunch['category'] == $code) {
                        $elementExist = true;
                        break;
                    }
                }

                if ($elementExist) {
                    echo "stop";
                } else {
                    $title = $this->input->post("title");
                    $code = $this->input->post("code");

                    $filename = $this->data['xml_category'];
                    $root = $this->openXml($filename);
                    $result = $root->xpath("//submenu");

                    while (list(, $node) = each($result)) {
                        if ((string)$node->title == $title && (string)$node->code == $code) {

                            $domRef = dom_import_simplexml($node); //Select position 0 in XPath array

                            $domRef->parentNode->removeChild($domRef);

                            file_put_contents($filename, $root->saveXML());

                            echo "delete";
                            break;
                        }
                    }
                }




                break;

            case 'manageCat':
                $order = $this->input->post("order");

                $title = $this->input->post("title");
                $title = str_replace('&', '-', $title);
                $title = $this->remove_special_chars($title);

                $code = $this->input->post("code");
                $code = $this->remove_special_chars($code);

                $color = $this->input->post("color");
                $group = $this->input->post("group");
                $stuff_list = $this->input->post("stuff_list");

                $menu_list = array();
                //$note = str_replace( '$' ,'' ,'('.$item['note'].')');
                $done = FALSE;

                foreach ($root->children() as $orders) {
                    // edit category

                    if (strlen($code) > 2) {
                        if ((string)$orders->code == $code) {

                            $itemList = array();
                            $oldCode = (string)$orders->code;
                            $newCode = $this->convertCode($title);

                            // save data to category xml			

                            $orders->order = $order;
                            $orders->title = $title;
                            $orders->code = $newCode;
                            $orders->color = $color;
                            $orders->group = $group;
                            $orders->stuff_list = $stuff_list;

                            $root->asXml($filename);


                            // change code of lunch and dinner price

                            // open lunch and dinner price file xml
                            $root_lunch = $this->openXml($this->data['xml_path'] . 'price_lunch.xml');

                            //change at lunch
                            $gotted = false;

                            if ($root_lunch) {
                                $root_dinner = $this->openXml($this->data['xml_path'] . 'price_dinner.xml');

                                foreach ($root_lunch->children() as $lunch) {
                                    if ($lunch['category'] == $oldCode) {
                                        $lunch['category'] = $newCode;
                                        $lunch['color'] = $color;
                                        $gotted = true;
                                    }
                                }

                                if ($gotted)
                                    $this->saveXML($root_lunch, 'price_lunch', true);

                                //change at dinner
                                $gotted = false;
                                foreach ($root_dinner->children() as $dinner) {
                                    if ($dinner['category'] == $oldCode) {
                                        $dinner['category'] = $newCode;
                                        $dinner['color'] = $color;
                                        $gotted = true;
                                    }
                                }

                                if ($gotted)
                                    $this->saveXML($root_dinner, 'price_dinner', true);
                            }
                            $done = TRUE;
                            echo 'edit';
                            break;
                        }
                    } else {
                        $menu_list[] = $orders->title;
                    }
                }

                $error = FALSE;
                if (in_array($title, $menu_list)) {
                    $error = TRUE;
                }

                if (!$error && !$done) {
                    //create new

                    // create code
                    $code = $this->convertCode($title);

                    $endTag = "</menu>";

                    file_put_contents($filename, str_replace($endTag, '', file_get_contents($filename, true)));

                    $string = "\t<submenu>\n\t\t<order>{$order}</order>\n\t\t<title>{$title}</title>\n\t\t<code>{$code}</code>\n\t\t<color>{$color}</color>\n\t\t<group>{$group}</group>\n\t\t\t<stuff_list>{$stuff_list}</stuff_list>\n\t</submenu>\n</menu>";

                    file_put_contents($filename, $string, FILE_APPEND | LOCK_EX);

                    echo "create";
                }

                break;

            case 'manageNote':
                $order = $this->input->post("order");

                $title = $this->input->post("title");
                $title = str_replace('&', '-', $title);
                $title = $this->remove_special_chars($title);

                $code = $this->input->post("code");
                $code = $this->remove_special_chars($code);

                $stuff = $this->input->post("stuff");
                $stuff = htmlentities($stuff);

                $menu_list = array();

                $done = FALSE;

                $filename = $this->data['xml_note'];
                $root = $this->openXml($filename);

                foreach ($root->children() as $orders) {
                    // edit category

                    if (strlen($code) > 0) {
                        if ((string)$orders->code == $code) {

                            $itemList = array();
                            $newCode = $this->convertCode($title);

                            // save data to category xml			

                            $orders->order = $order;
                            $orders->title = $title;

                            // update category
                            if ((string)$orders->code != $newCode) {
                                $temp_file = $this->data['xml_category'];
                                $root2 = $this->openXml($temp_file);
                                if ($root2) {
                                    $changed = false;
                                    foreach ($root2->children() as $temp_cat) {
                                        if ($temp_cat->stuff_list) {
                                            if (strpos($temp_cat->stuff_list, (string)$orders->code) !== false) {
                                                $temp_cat->stuff_list = str_replace((string)$orders->code, $newCode, $temp_cat->stuff_list);
                                                $changed = true;
                                            }
                                        }
                                        $changed = true;
                                    }

                                    if ($changed) {
                                        $root2->asXml($temp_file);
                                    }
                                }
                            }
                            $orders->code = $newCode;

                            $orders->stuff = $stuff;

                            $root->asXml($filename);

                            $done = TRUE;
                            echo 'edit';
                            break;
                        }
                    } else {
                        $menu_list[] = $orders->title;
                    }
                }

                $error = FALSE;
                if (in_array($title, $menu_list)) {
                    $error = TRUE;
                }

                if (!$error && !$done) {
                    //create new

                    // create code						
                    $code = $this->convertCode($title);

                    $endTag = "</notes>";

                    file_put_contents($filename, str_replace($endTag, '', file_get_contents($filename, true)));

                    $string = "\n\t<note>\n\t\t<order>{$order}</order>\n\t\t<title>{$title}</title>\n\t\t<code>{$code}</code>\n\t\t<stuff>{$stuff}</stuff>\n\t</note>\n</notes>";

                    file_put_contents($filename, $string, FILE_APPEND | LOCK_EX);

                    echo "create";
                }

                break;

            case 'deleteNote':

                $title = $this->input->post("title");
                $code = $this->input->post("code");

                $filename = $this->data['xml_note'];
                $root = $this->openXml($filename);
                $result = $root->xpath("//note");

                while (list(, $node) = each($result)) {
                    if ((string)$node->title == $title && (string)$node->code == $code) {

                        $domRef = dom_import_simplexml($node); //Select position 0 in XPath array

                        $domRef->parentNode->removeChild($domRef);

                        file_put_contents($filename, $root->saveXML());

                        echo "delete";
                        break;
                    }
                }

                break;


        endswitch;
    }


    public function print_payment2($key = 0)
    {

        $file = $this->data['xml_file'];
        $root = $this->openXml($file);

        $string = "";
        $discount = 0;
        $total = 0;

        $this->data['show_printer'] = TRUE;

        if ($key == 0)
            $key = $this->input->post('printKey');

        $cashier = $this->input->post('cashier_name');


        foreach ($root->children() as $orders) {

            if (strcmp($orders['time'], $key) == 0 && $orders['type'] == 'payment' && $orders['type'] != 'delete') {

                $service_charge = $orders['service_charge'];

                $string .= '
						<div class="">          
							<table>								
							<tbody>';

                if ($this->data['show_printer']) {
                    $string .= '<tr"><td colspan="3"><hr>Cashier: ' . $cashier . '</td></tr>';
                    $string .= '<tr"><td colspan="3">Server: ' . ($orders['user']) . '</td></tr>';

                    $table_add = ($orders['package'] == 'dine') ? ' - Table ' . $orders['table'] : '';

                    $string .= '<tr"><td colspan="3">Service Type: ' . ($orders['package']) . $table_add . '</td></tr>';

                    $string .= '<tr"><td colspan="3">' . (date('m-d-Y G:i:s ')) . '</td></tr>';

                    $string .= '<tr"><td colspan="3">Order #: ' . ($orders['time']) . '</td></tr>';

                    $string .= '<tr"><td colspan="3"><hr></td></tr>';
                } else {
                    $string .= '<tr"><td colspan="3">&nbsp;<br>&nbsp;<br>&nbsp;</td></tr>';
                }

                foreach ($orders->children() as $item) {

                    $subtotal = 0;
                    if (floatval($item->price) == 0)
                        continue;

                    if (intval($item['discount_quantity']) > 0) {
                        if ((string)$item['discount_type'] == 'dollar') {
                            $discount += intval($item['discount_price']);
                        } else {
                            $discount += (floatval($item->price) * intval($item['discount_quantity']) * floatval($item['discount_price'])) / 100;
                        }
                    }

                    $subtotal = round(intval($item->quantity) * floatval($item->price), 2);
                    $total += intval($item->quantity) * floatval($item->price);

                    $string .= '<tr>
									<td  width="8px;">' . $item->quantity . '&nbsp;&nbsp;</td>
									<td>' . $item->name . '</td>
									
									<td align="right">&nbsp;&nbsp; $' . $subtotal . '</td>
								</tr>';
                }

                $string .= '<tr"><td colspan="3"><hr></td></tr>';
                $string .= '<tr"><td colspan="2"><b>Subtotal</b></td> <td align="right">&nbsp;&nbsp; <b>$' . number_format($total, 2) . '</b></td></tr>';

                $tax = round(($total * $this->data['tax'] * 100) / 100, 2);
                $all_money = round(($total + $tax) * 100 / 100, 2);

                if ($discount > 0) {
                    $string .= '<tr"><td colspan="2"><b>Discount</b></td> <td align="right">&nbsp;&nbsp; <b>-$' . (number_format((float)$discount, 2)) . '</b></td></tr>';
                    $all_money -= $discount;
                }

                $string .= '<tr><td colspan="2"><b>Tax</b></td> <td align="right">&nbsp;&nbsp; <b>$' . number_format($tax, 2) . '</b></td></tr>';
                $service_charge_message = "";

                if ($service_charge > 0) {
                    $service_charge_temp = round($total * $service_charge / 100, 2);
                    $string .= '<tr><td colspan="2"><b>Service Charge (' . $service_charge . '%)</b></td> <td align="right">&nbsp;&nbsp; <b>$' . $service_charge_temp . '</b></td></tr>';
                    $all_money = $all_money + $service_charge_temp;
                    $string .= '<tr><td colspan="2"><b>Total</b></td> <td align="right">&nbsp;&nbsp; <b>$' . (number_format($all_money, 2)) . '</b></td></tr>';
                } else {
                    $service_charge_message = "<span>THIS TOTAL DOES NOT INCLUDE <b>TIP</b><br>";
                    $string .= '<tr><td colspan="2"><b>Total</b></td> <td align="right">&nbsp;&nbsp; <b>$' . (number_format($all_money, 2)) . '</b></td></tr>';
                }

                $percent_tip_to_print = $this->gettingConfig("percent_tip_to_print");

                if ($percent_tip_to_print) {
                    $string .= '<tr><td colspan="3"><hr></td></tr> ';

                    $string .= '<tr><td colspan="3" style="font-size:1.2em;" align="center"> ' . $service_charge_message . 'THANK YOU !!!</span><br><br> </td></tr> ';

                    $string .= '<tr><td>Tip</td><td style="padding-left:45px;">Amount</td><td>Total</td></tr> ';

                    $string .= '<tr">
						<td>18%</td>
						<td style="padding-left:45px;">$' . (number_format($all_money * (0.18), 2)) . '</td>
						<td>$' . (number_format($all_money * (1 + 0.18), 2)) . '</td>
						</tr>';

                    $string .= '<tr">
						<td>20%</td>
						<td style="padding-left:45px;">$' . (number_format($all_money * (0.2), 2)) . '</td>
						<td>$' . (number_format($all_money * (1 + 0.2), 2)) . '</td>
						</tr>';

                    $string .= '<tr">
						<td>25%</td>
						<td style="padding-left:45px;">$' . (number_format($all_money * (0.25), 2)) . '</td>
						<td>$' . (number_format($all_money * (1 + 0.25), 2)) . '</td>
						</tr>';
                }    // end percent_tip_to_print

                $string .= '
						    	</tbody>
						  	</table>
						  	</div>
				
						';

                // END

                break;
            }
        }

        $this->data['script'] = "print_order";

        $this->data['content'] = $string;

        if (strlen($string) < 5) {
        } else {
        }

        // get restaurant info

        $this->data['restaurant_info'] = str_replace("\n", "<br>", $this->gettingConfig("printer_message"));

        $this->parser->parse("printing", $this->data);
    }

    public function printorder($key = 0)
    {

        $file = $this->data['xml_file'];
        $root = $this->openXml($file);

        $font_size = "12px";
        $string = "";
        $all_money = 0;
        $total = 0;
        $split_num = 1;
        $percent_split_word = "";


        if ($key == 0) {
            $repeat = false;
            $show_one = true;

            $this->data['show_printer'] = TRUE;
            $key = $this->input->post('printKey');
            $cashier = $this->input->post('cashier_name');
            $add_table = $this->input->post('add_table');
            $split_num = $this->input->post('split_num');
            $deliver_percent_more = $this->input->post('deliver_percent_more');

            if (strlen($deliver_percent_more) > 0) {
                $deliver_percent_more = floatval($deliver_percent_more) / 100;
            } else {
                $deliver_percent_more = 0;
            }


            if (!($split_num && $split_num > 0)) {
                $split_num = 1;
            } else {
                $percent_split_word = '<span style="font-weight:bolder;font-size:1.1em;padding-left:5px;"> - &nbsp;&nbsp;&nbsp;&nbsp;' . ((int)(100 / $split_num)) . "% of </span>";
            }

            if (isset($add_table) && strlen($add_table) > 0) {
                $repeat = true;
            } else {
                $add_table = "none";
            }


            $discount_price = $this->input->post('discount_percent');
            $discount_type = $this->input->post('discount_type');

            if ($discount_type == 'percent')
                $discount_price = $discount_price / 100;
        } else {
            $show_one = true;
            $repeat = false;
            $add_table = "none";
            $discount_price = 0;
            $keyList = '';
            $this->data['show_printer'] = FALSE;
            $deliver_percent_more = 0;
        }

        $keyList = $this->input->post('keyList');
        $array_item = array();

        // split item - keylist exist
        if (strlen($keyList) > 5) {
            $keyList = explode(',', str_replace(array("\"", "[", "]"), array('', '', ''), $keyList));
            foreach ($keyList as $value) {
                $parts = explode('_', $value);
                if (!in_array($parts[1], array_keys($array_item)))
                    $array_item[$parts[1]] = 1;
                else
                    $array_item[$parts[1]] += 1;
            }
        }

        date_default_timezone_set("America/Chicago");

        $memberList = $this->getMemberList();

        foreach ($root->children() as $orders) {

            if (strcmp($orders['time'], $key) == 0 || (strcmp($orders['table'], $add_table) == 0 && $orders['type'] != 'payment' && $orders['type'] != 'delete')) {

                $bPaid = ($orders['type'] == 'payment');
                // min 5%
                if ($discount_price < 0.05) {

                    $discount_type = $orders['discount_type'];

                    if ($discount_type == 'percent') {
                        $discount_price = $orders['discount_price'] / 100;
                    } else {
                        // dollar
                        $discount_price = $orders['discount_price'];
                    }
                }
                $address = '';

                if ($orders['package'] == 'delivery') {
                    $address = $orders['package_info'];
                }
                // START 
                // get service_charge
                $service_charge = $orders['service_charge'];

                if ($show_one) {
                    $string .= '
							<div class="">          
							  <table>
								<!--thead>
								  <tr>
									<th width="8px;">&nbsp;</th>
									<th>Name</th>
									
									<th>Amount</th>
								  </tr>
								</thead-->
								<tbody>';

                    if ($this->data['show_printer']) {

                        if ($this->gettingConfig("service_info")) {
                            $string .= '<tr"><td colspan="3"><hr>Cashier: ' . $cashier . '</td></tr>';
                            $tmp = @($memberList["{$orders['user']}"]) ? $memberList["{$orders['user']}"] : 'Admin';
                            $string .= '<tr"><td colspan="3">Server: ' . (strtoupper($tmp)) . '</td></tr>';
                        }

                        if (strlen($address) > 3) {
                            $string .= '<tr"><td colspan="3">To Address: ' . ($address) . '</td></tr>';
                        }

                        $string .= '<tr"><td colspan="3" align="center">' . (date('m-d-Y G:i:s ')) . '</td></tr>';

                        $string .= '<tr"><td colspan="3"><hr></td></tr>';
                    } else {
                        $string .= '<tr"><td colspan="3">&nbsp;<br>&nbsp;<br>&nbsp;</td></tr>';
                    }
                }

                $show_one = false;


                $discount = 0.0;

                $more_info = "All";
                $array_exit = false;

                foreach ($orders->children() as $item):

                    if (floatval($item->price) == 0)
                        continue;

                    if (intval($item['quantity_paid']) == intval($item->quantity))
                        continue;

                    $price = 0;
                    $subtotal = 0;
                    $quantity = 0;

                    if (count($array_item) > 0) {
                        $more_info = "Part";
                        if (in_array($item->code, array_keys($array_item))) {

                            $max_quatity = intval($item->quantity);
                            $amount_remain = $max_quatity - $item['quantity_paid'];
                            if ($amount_remain >= $quantity) {
                                $quantity = $array_item[strval($item->code)];
                                unset($array_item[strval($item->code)]);
                                $array_exit = true;
                            } else {
                                $array_item[strval($item->code)] -= $amount_remain;
                                $quantity = $amount_remain;
                            }
                        } else {
                            continue;
                        }
                    } else {
                        if ($array_exit)    continue;

                        $quantity = intval($item->quantity) - intval($item['quantity_paid']);
                    }

                    if ($quantity < 0)
                        $quantity = 0;

                    if ($quantity < 1)
                        continue;


                    $subtotal = round($quantity * floatval($item->price) * (1 + $deliver_percent_more), 2);
                    $total += $subtotal;

                    $note = $item['note'];
                    if (strlen($note) > 2) {
                        $note = "<div style='font-size:10px;padding-left:8px;'>" . $note . "</note";
                        $note = str_replace(", ", "<br/>", $note);
                        $note = str_replace(",", "<br/>", $note);
                    }

                    $string .= '<tr>
									<td  width="8px;">' . $quantity . '&nbsp;&nbsp;</td>
									<td>' . $item->name . $note . '</td>
									
									<td align="right">&nbsp;&nbsp; $' . $subtotal . '</td>
								</tr>';

                    if ($discount_price > 0) {
                        $discount_temp = 0;

                        if ($discount_type == 'percent') {
                            $discount_temp = round($discount_price * $quantity * floatval($item->price), 2);
                        } else {
                            $discount_temp = $discount_price;
                        }

                        $discount += $discount_temp;
                    }

                endforeach;

                if ($repeat) {
                    $repeat = !$repeat;
                    continue;
                }

                $string .= '<tr"><td colspan="3"><hr></td></tr>';

                if ($split_num > 1) {
                    $string .= '<tr"><td colspan="2"><b>Subtotal</b>' . $percent_split_word . '$' . $total . '</b></td> <td align="right">&nbsp;&nbsp; <b>$' . number_format($total / $split_num, 2) . '</b></td></tr>';
                } else {
                    $string .= '<tr"><td colspan="2"><b>Subtotal</b>' . $percent_split_word . '</td> <td align="right">&nbsp;&nbsp; <b>$' . $total . '</b></td></tr>';
                }


                $total = ($total / $split_num);

                $tax = round(($total * $this->data['tax'] * 100) / 100, 2);
                $all_money = round(($total + $tax) * 100 / 100, 2);


                if ($discount > 0) {
                    if ($discount_type == 'percent') {
                        $string .= '<tr"><td colspan="2"><b>Discount &nbsp; (' . ($discount_price * 100) . '%)</b></td> <td align="right">&nbsp;&nbsp; <b>-$' . (number_format((float)$discount, 2)) . '</b></td></tr>';
                    } else {
                        $discount = $discount_price;
                        $string .= '<tr"><td colspan="2"><b>Discount</b></td> <td align="right">&nbsp;&nbsp; <b>-$' . (number_format((float)$discount, 2)) . '</b></td></tr>';
                    }


                    $all_money -= $discount;
                }

                $string .= '<tr><td colspan="2"><b>Tax</b></td> <td align="right">&nbsp;&nbsp; <b>$' . number_format($tax, 2) . '</b></td></tr>';

                if ($service_charge > 0) {
                    $service_charge_temp = round($total * $service_charge / 100, 2);
                    $string .= '<tr><td colspan="2"><b>Service Charge (' . $service_charge . '%)</b></td> <td align="right">&nbsp;&nbsp; <b>$' . $service_charge_temp . '</b></td></tr>';
                    $all_money = $all_money + $service_charge_temp;
                    $string .= '<tr><td colspan="2"><b>Total (' . $more_info . ')</b></td> <td align="right">&nbsp;&nbsp; <b>$' . (number_format($all_money, 2)) . '</b></td></tr>';
                } else {
                    $string .= '<tr><td colspan="2"><b>Total (' . $more_info . ')</b></td> <td align="right">&nbsp;&nbsp; <b>$' . (number_format($all_money, 2)) . '</b></td></tr>';
                }

                if ($this->data['show_printer']) {
                    $string .= '<tr><td colspan="3"><div style="padding-top:3px;">Order: ' . $orders['time'] . '</div></td></tr>';
                    $string .= '<tr><td colspan="3">Thank you! Have a great day!</td></tr>';

                    if (strlen($orders['table']) > 0) {
                        // for table
                        $tmp1 = "Table: ";
                        $tmp2 = $orders['table'];
                        if ($add_table != 'none')
                            $tmp2 .= ' and ' . $add_table;
                    } else {
                        // for togo and delivery						
                        $tmp1 = "";

                        $tmp2 = ucfirst($orders['package_info']);
                    }
                    $string .= '<tr"><td colspan="3" align="right">' . $tmp1 . '<span style="font-size:1.3em;font-weight:bolder;">' . $tmp2 . '</span></td></tr>';
                }

                if ($this->gettingConfig("barcode")) {
                    $file_path = $this->data['assets'] . 'barcode/qrcode/' . $orders['time'] . '.png';
                    //if(file_exists($file_path))
                    $string .= '<tr><td colspan="3" align="right"><img src="' . $file_path . '" style="width:50px;"/> </td></tr> ';
                }

                $percent_tip_to_print = $this->gettingConfig("percent_tip_to_print");

                if ($percent_tip_to_print) {
                    $tip_percent_list = $this->gettingConfig("tip_percent");
                    if (strlen($tip_percent_list) > 3) {
                        $tipList = explode(",", $tip_percent_list);
                    } else {
                        $tipList = array(18, 20, 25);
                    }

                    $string .= '<tr><td colspan="3"><hr></td></tr> ';

                    $string .= '<tr><td colspan="3" style="font-size:' . $font_size . ';" align="center"> <!--br><span>THIS TOTAL DOES NOT INCLUDE <b>TIP</b><br><br-->THANK YOU !!!</span><br></td></tr> ';

                    $string .= '<tr><td>Tip</td><td style="padding-left:45px;">Amount</td><td>Total</td></tr> ';

                    foreach ($tipList as $value) {
                        $value = (float)$value;
                        $string .= '<tr">
								<td>' . $value . '%</td>
								<td style="padding-left:45px;">$' . (number_format($all_money * ($value / 100), 2)) . '</td>
								<td>$' . (number_format($all_money * (1 + $value / 100), 2)) . '</td>
								</tr>';
                    }
                }    // end percent_tip_to_print

                $print_extra = $this->gettingConfig("printer_extra");
                if ($print_extra) {
                    $string .= '<tr><td colspan="3"  align="center"> <br>
						' . ($print_extra) . '</span><br></td></tr> ';
                }

                $string .= '
						    	</tbody>
						  	</table>
						  	</div>
				
						';

                // END

                break;
            }
        }

        $this->data['script'] = "print_order";

        $this->data['content'] = $string;

        if (strlen($string) < 5) {
        } else {
        }

        // get restaurant info

        $this->data['restaurant_info'] = str_replace("\n", "<br>", $this->gettingConfig("printer_message"));

        $this->parser->parse("printing", $this->data);
    }

    public function printorder_json($key = 0)
    {

        $file = $this->data['xml_file'];
        $root = $this->openXml($file);

        $string = "";
        $all_money = 0;
        $total = 0;
        $split_num = 1;
        $percent_split_word = "";

        $order_array = array();

        $repeat = false;
        $show_one = true;

        $this->data['show_printer'] = TRUE;
        $key = $this->input->post('printKey');

        $order_array["cashier_name"] = $this->input->post('cashier_name');

        $add_table = $this->input->post('add_table');

        $order_array["split_num"] = $this->input->post('split_num');


        if (!($split_num && $split_num > 0)) {
            $split_num = 1;
        } else {
            $percent_split_word = '<span style="font-weight:bolder;font-size:1.1em;padding-left:5px;"> - &nbsp;&nbsp;&nbsp;&nbsp;' . ((int)(100 / $split_num)) . "% of </span>";
        }

        if (isset($add_table) && strlen($add_table) > 0) {
            $repeat = true;
        } else {
            $add_table = "none";
        }

        $discount_price = $this->input->post('discount_percent');
        $discount_type = $this->input->post('discount_type');

        if ($discount_type == 'percent')
            $discount_price = $discount_price / 100;


        $keyList = $this->input->post('keyList');
        $array_item = array();

        // split item - keylist exist
        if (strlen($keyList) > 5) {
            $keyList = explode(',', str_replace(array("\"", "[", "]"), array('', '', ''), $keyList));
            foreach ($keyList as $value) {
                $parts = explode('_', $value);
                if (!in_array($parts[1], array_keys($array_item)))
                    $array_item[$parts[1]] = 1;
                else
                    $array_item[$parts[1]] += 1;
            }
        }

        date_default_timezone_set("America/Chicago");

        $memberList = $this->getMemberList();

        foreach ($root->children() as $orders) {
            if (strcmp($orders['time'], $key) == 0 || (strcmp($orders['table'], $add_table) == 0 && $orders['type'] != 'payment' && $orders['type'] != 'delete')) {
                if ($discount_price < 0.1) {

                    $discount_type = $orders['discount_type'];

                    if ($discount_type == 'percent') {
                        $discount_price = $orders['discount_price'] / 100;
                    } else {
                        // dollar
                        $discount_price = $orders['discount_price'];
                    }
                }
                $address = '';

                if ($orders['package'] == 'delivery') {
                    $address = $orders['package_info'];
                }

                if (strlen($orders['table']) < 1) {
                    $order_array["package"] = "Togo";
                } else {
                    $order_array["package"] = "Table: " . $orders['table'];
                }

                // START 
                // get service_charge
                $service_charge = $orders['service_charge'];

                $tmp = @($memberList["{$orders['user']}"]) ? $memberList["{$orders['user']}"] : 'Admin';
                $order_array["server_name"] = strtoupper($tmp);
                $order_array["local_time"] = date('m-d-Y G:i:s ');

                $food_array = array();

                $discount = 0.0;

                $more_info = "All";
                foreach ($orders->children() as $item):

                    if (floatval($item->price) == 0)
                        continue;

                    $price = 0;
                    $subtotal = 0;
                    $quantity = 0;


                    if (count($array_item) > 0) {
                        $more_info = "Part";
                        if (in_array($item->code, array_keys($array_item))) {
                            $quantity = $array_item[strval($item->code)];
                        } else {
                            continue;
                        }
                    } else {
                        $quantity = $item->quantity;
                    }

                    if ($quantity < 0)
                        $quantity = 0;

                    if ($quantity < 1)
                        continue;

                    $subtotal = $quantity * floatval($item->price);
                    $total += $subtotal;

                    $food_array[] = array("quantity" => intval($quantity), "name" => (string)$item->name, "subtotal" => $subtotal);


                    if (strlen($orders['discount_price'] > 0) || $discount_price > 0) {

                        if ($orders['discount_type'] == 'percent') {
                            if ($item['discount_quantity'] > 0) {
                                $discount += round($orders['discount_price'] * $item['discount_quantity'] * floatval($item->price) / 100, 2);

                                $food_array[] = array("quantity" => 0, "name" => $orders['discount_price'] . '% for ' . $item['discount_quantity'], "subtotal" => (round($orders['discount_price'] * $item['discount_quantity'] * floatval($item->price) / 100, 2)));
                            }
                        }
                    }

                endforeach;

                $order_array['foods'] = $food_array;

                if ($repeat) {
                    $repeat = !$repeat;
                    continue;
                }

                $string .= '<tr"><td colspan="2"><b>Subtotal</b>' . $percent_split_word . '</td> <td align="right">&nbsp;&nbsp; <b>$' . $total . '</b></td></tr>';

                $total = ($total / $split_num);
                $order_array["subtotal"] = array("title" => "Subtotal", "total" => $total);

                $tax = round(($total * $this->data['tax'] * 100) / 100, 2);
                $all_money = round(($total + $tax) * 100 / 100, 2);

                $order_array["discount"] = array("title" => 'Discount', "total" => 0);

                if ($discount_price > 0) {
                    if ($discount_type == 'percent') {

                        $discount = round($total * $discount_price, 2);

                        $order_array["discount"] = array("title" => 'Discount ' . ($discount_price * 100) . '%', "total" => (number_format($discount, 2)));
                    } else {

                        $discount = $discount_price;

                        $order_array["discount"] = array("title" => 'Discount', "total" => (number_format((float)$discount, 2)));
                    }
                    $all_money -= $discount;
                }

                $order_array["tax"] = array("title" => 'Tax', "total" => $tax);

                if ($service_charge > 0) {
                    $service_charge_temp = round($total * $service_charge / 100, 2);

                    $all_money = $all_money + $service_charge_temp;

                    $order_array["service_charge"] = array("title" => 'Service Charge (' . $service_charge . '%)', "total" => $service_charge_temp);

                    $order_array["total"] = array("title" => "Total (" . $more_info . ")", "total" => $all_money);
                } else {
                    $order_array["service_charge"] = array("title" => '', "total" => '');

                    $order_array["total"] = array("title" => "Total (" . $more_info . ")", "total" => $all_money);
                }


                $percent_tip_to_print = $this->gettingConfig("percent_tip_to_print");

                $tip_table = array();

                if ($percent_tip_to_print) {

                    $tip_table[] = array("tip" => 18, "amount" => (number_format($all_money * (0.18), 2)), "total" => (number_format($all_money * (1 + 0.18), 2)));

                    $tip_table[] = array("tip" => 20, "amount" => (number_format($all_money * (0.2), 2)), "total" => (number_format($all_money * (1 + 0.2), 2)));


                    $tip_table[] = array("tip" => 25, "amount" => (number_format($all_money * (0.25), 2)), "total" => (number_format($all_money * (1 + 0.25), 2)));
                }    // end percent_tip_to_print

                $order_array["percent_tip"] = $tip_table;

                // END

                break;
            }
        }
        $printer_name = $this->gettingConfig("printer_name");
        $printer_list = explode(",", $printer_name);

        $printer_name = "";

        if (count($printer_list) > 0) {
            foreach ($printer_list as $printer) {
                $print_info = explode(":", $printer);
                if (strcmp($print_info[0], "vietnamese") == 0) {
                    $printer_name = $print_info[1];
                    break;
                }
            }    // end for
        }

        $array_test = array(
            "type" => "order",
            "printers" => $printer_name,
            "order" => array($order_array)
        );

        $this->data['json_data'] = json_encode($array_test);
        $this->parser->parse("json_printing", $this->data);
    }

    public function terminal_json()
    {
        $array_test = array();
        $type = $this->input->post('type');

        switch ($type) {
            case 'sale':
                $array_test = array(
                    "type" => "sale",
                    "amount" => $this->input->post('amount'),
                    "tip" => $this->input->post('tip')
                );
                break;

            case 'void':
                $array_test = array(
                    "type" => "void",
                    "invoice" => $this->input->post('invoice')
                );
                break;

            case 'adjust':
                $array_test = array(
                    "type" => "adjust",
                    "invoice" => $this->input->post('invoice'),
                    "tip" => $this->input->post('tip')
                );
                break;
        }

        if (count($array_test) > 0) {
            $this->data['json_data'] = json_encode($array_test);
            $this->parser->parse("json_printing", $this->data);
        }
    }

    public function printorder_with_discount($key = 0)
    {
        $file = $this->data['xml_file'];
        $root = $this->openXml($file);

        $string = "";
        $all_money = 0;

        $this->data['show_printer'] = TRUE;
        $key = $this->input->post('printKey');
        $cashier = $this->input->post('cashier_name');
        $discount_price = $this->input->post('discount_percent');
        $discount_type = $this->input->post('discount_type');

        if ($discount_type == 'percent')
            $discount_price = $discount_price / 100;

        $keyList = $this->input->post('keyList');
        $array_item = array();

        // split item - keylist exist
        if (strlen($keyList) > 5) {
            $keyList = explode(',', str_replace(array("\"", "[", "]"), array('', '', ''), $keyList));
            foreach ($keyList as $value) {
                $parts = explode('_', $value);
                if (!in_array($parts[1], array_keys($array_item)))
                    $array_item[$parts[1]] = 1;
                else
                    $array_item[$parts[1]] += 1;
            }
        }

        date_default_timezone_set("America/Chicago");

        foreach ($root->children() as $orders) {
            if (strcmp($orders['time'], $key) == 0) {
                //min 5%
                if ($discount_price < 0.05) {

                    $discount_type = $orders['discount_type'];

                    if ($discount_type == 'percent') {
                        $discount_price = $orders['discount_price'] / 100;
                    } else {
                        // dollar
                        $discount_price = $orders['discount_price'];
                    }
                }
                $address = '';

                if ($orders['package'] == 'delivery') {
                    $address = $orders['package_info'];
                }
                // START 
                // get service_charge
                $service_charge = $orders['service_charge'];

                $string .= '
						<div class="">          
						  <table>
						    <!--thead>
						      <tr>
						        <th width="8px;">&nbsp;</th>
						        <th>Name</th>
						        
						        <th>Amount</th>
						      </tr>
						    </thead-->
						    <tbody>';

                if ($this->data['show_printer']) {

                    if ($this->gettingConfig("service_info")) {
                        $string .= '<tr"><td colspan="3"><hr>Cashier: ' . $cashier . '</td></tr>';
                        $tmp = @($memberList["{$orders['user']}"]) ? $memberList["{$orders['user']}"] : 'Admin';
                        $string .= '<tr"><td colspan="3">Server: ' . (strtoupper($tmp)) . '</td></tr>';
                    }

                    if (strlen($address) > 3) {
                        $string .= '<tr"><td colspan="3">To Address: ' . ($address) . '</td></tr>';
                    }

                    $string .= '<tr"><td colspan="3">' . (date('m-d-Y G:i:s ')) . '</td></tr>';

                    $string .= '<tr"><td colspan="3"><hr></td></tr>';
                } else {
                    $string .= '<tr"><td colspan="3">&nbsp;<br>&nbsp;<br>&nbsp;</td></tr>';
                }

                $total = 0;
                $discount = 0.0;

                $more_info = "All";


                foreach ($orders->children() as $item):
                    $price = 0;
                    $subtotal_local = 0;
                    $quantity = 0;
                    $quantity_rest = 0;

                    $more_info = "";
                    $exit_discount = false;

                    if (in_array($item->code, array_keys($array_item))) {
                        $quantity = $array_item[strval($item->code)];
                        // $quantity_rest = intval($item->quantity) - intval($item['quantity_paid']) - $quantity; 	

                        $max_quatity = intval($item->quantity);
                        $amount_remain = $max_quatity - intval($item['quantity_paid']);

                        if ($amount_remain == 0)
                            continue;

                        if ($amount_remain >= $quantity) {
                            $quantity = $array_item[strval($item->code)];
                            unset($array_item[strval($item->code)]);
                            $array_exit = true;
                        } else {
                            $array_item[strval($item->code)] -= $amount_remain;
                            $quantity = $amount_remain;;
                        }
                        $exit_discount = true;
                    } else {
                        // continue;
                        // item not discount

                        $max_quatity = intval($item->quantity);
                        $quantity = intval($item->quantity) - intval($item['quantity_paid']);
                        $amount_remain = $quantity;
                    }

                    if ($quantity <= 0) {
                        continue;
                    }

                    // $subtotal_local = ($quantity+$quantity_rest) * floatval($item->price);
                    $subtotal_local = ($amount_remain) * floatval($item->price);
                    $total += $subtotal_local;

                    $string .= '<tr>								
								<td  width="8px;">' . ($amount_remain) . '&nbsp;&nbsp;</td>
								<td>' . $item->name . '</td>
								
								<td align="right">&nbsp;&nbsp; $' . $subtotal_local . '</td>
							</tr>';

                    if ($discount_type == 'percent' && $exit_discount) {
                        if ($quantity > 0) {
                            $discount += round($discount_price * 100 * $quantity * floatval($item->price) / 100, 2);

                            $string .= '<tr>
										<td  width="8px;">&nbsp;</td>
										<td>' . ($discount_price * 100) . '% discount for ' . $quantity . ' <b>( $' . number_format($discount_price * 100 * $quantity * floatval($item->price) / 100, 2) . ' )</b></td>
										<td align="right">&nbsp;&nbsp;</td></tr>';
                        }
                    }

                endforeach;

                $string .= '<tr"><td colspan="3"><hr></td></tr>';

                $string .= '<tr"><td colspan="2"><b>Subtotal</b></td> <td align="right">&nbsp;&nbsp; <b>$' . $total . '</b></td></tr>';

                $tax = round(($total * $this->data['tax'] * 100) / 100, 2);
                $all_money = round(($total + $tax) * 100 / 100, 2);


                if ($discount_type == 'percent') {
                    //$discount = round( $total * $discount_price, 2);
                    $string .= '<tr"><td colspan="2"><b>Discount ' . ($discount_price * 100) . '%</b></td> <td align="right">&nbsp;&nbsp; <b>-$' . (number_format($discount, 2)) . '</b></td></tr>';
                } else {
                    $discount = $discount_price;
                    $string .= '<tr"><td colspan="2"><b>Discount</b></td> <td align="right">&nbsp;&nbsp; <b>-$' . (number_format((float)$discount, 2)) . '</b></td></tr>';
                }

                $all_money -= $discount;


                $string .= '<tr><td colspan="2"><b>Tax</b></td> <td align="right">&nbsp;&nbsp; <b>$' . $tax . '</b></td></tr>';

                if (strlen($more_info) > 0)
                    $more_info = "({$more_info})";

                if ($service_charge > 0) {
                    $service_charge_temp = round($total * $service_charge / 100, 2);
                    $string .= '<tr><td colspan="2"><b>Service Charge (' . $service_charge . '%)</b></td> <td align="right">&nbsp;&nbsp; <b>$' . $service_charge_temp . '</b></td></tr>';
                    $all_money = $all_money + $service_charge_temp;
                    $string .= '<tr><td colspan="2"><b>Total ' . $more_info . '</b></td> <td align="right">&nbsp;&nbsp; <b>$' . ($all_money) . '</b></td></tr>';
                } else {
                    $string .= '<tr><td colspan="2"><b>Total ' . $more_info . '</b></td> <td align="right">&nbsp;&nbsp; <b>$' . ($all_money) . '</b></td></tr>';
                }

                if ($this->data['show_printer']) {
                    $string .= '<tr><td colspan="3"><div style="padding-top:3px;">Order: ' . $orders['time'] . '</div></td></tr>';
                    $string .= '<tr><td colspan="3">Thank you! Have a great day!</td></tr>';
                    $string .= '<tr"><td colspan="3">&nbsp;</td></tr>';

                    $tmp = (strlen($orders['table']) > 0) ? $orders['table'] : ucfirst($orders['package']);

                    $string .= '<tr"><td colspan="3" align="right">Table: <span style="font-size:1.4em;font-weight:bolder;">' . $tmp . '</span></td></tr>';
                }

                $string .= '<tr><td colspan="3"><hr></td></tr> ';

                $string .= '<tr><td colspan="3" style="font-size:1.2em;" align="center"> <br><span>Please pay your server. <br>THANK YOU !!!</span><br><br> </td></tr> ';

                $string .= '<tr><td>Tip</td><td style="padding-left:45px;">Amount</td><td>Total</td></tr> ';

                $string .= '<tr">
					<td>18%</td>
					<td style="padding-left:45px;">$' . (number_format($all_money * (0.18), 2)) . '</td>
					<td>$' . (number_format($all_money * (1 + 0.18), 2)) . '</td>
					</tr>';

                $string .= '<tr">
					<td>20%</td>
					<td style="padding-left:45px;">$' . (number_format($all_money * (0.2), 2)) . '</td>
					<td>$' . (number_format($all_money * (1 + 0.2), 2)) . '</td>
					</tr>';

                $string .= '<tr">
					<td>25%</td>
					<td style="padding-left:45px;">$' . (number_format($all_money * (0.25), 2)) . '</td>
					<td>$' . (number_format($all_money * (1 + 0.25), 2)) . '</td>
					</tr>';

                $string .= '
						    	</tbody>
						  	</table>
						  	</div>
				
						';

                // END

                break;
            }
        }

        $this->data['script'] = "print_order";

        $this->data['content'] = $string;

        if (strlen($string) < 5) {
        } else {
        }

        // get restaurant info
        $this->data['restaurant_info'] = $this->gettingConfig("printer_message");

        $this->parser->parse("printing", $this->data);
    }
    // print kitchen ticket

    public function printkitchen_json($key = 0)
    {
        $printKey = $this->input->post('printKey');

        $json_array = array();

        // set time Lunch or Dinner
        date_default_timezone_set("America/Chicago");

        $hour_minute = date('Gi') + 0;

        $day = date('N');
        if ($day == 6 || $day == 7)
            $dinner_time = 700;
        else {
            $dinner_time = 1500;
        }

        $this->data['eating_time'] = "lunch";

        $time_note = 'Lunch';

        if ($hour_minute > $dinner_time) {
            $time_note = 'Dinner';
            $this->data['eating_time'] = "dinner";
        }

        $json_array['type'] = $this->data['eating_time'];

        // get Printer
        // key : printerName
        $printer_name = $this->gettingConfig("printer_name");
        $printer_list = explode(",", $printer_name);

        $one_printer = false;
        $printer_array = array();
        if (count($printer_list) > 0) {
            foreach ($printer_list as $printer):
                $print_info = explode(":", $printer);
                if (strcmp($print_info[0], "multi_kitchen") == 0) {
                    if (strcmp(trim($print_info[1]), "not") != 0 && strlen($print_info[1]) > 4)
                        $one_printer = true;
                }
                $printer_array[] = array($print_info[0] => trim($print_info[1]));
            endforeach;
        }

        $file = $this->data['xml_file'];
        $root = $this->openXml($file);

        foreach ($root->children() as $orders):
            if ($orders['time'] == $printKey) {

                $appetize_array = array();
                $chinese_array = array();
                $vietnam_array = array();
                $extra_array = array();

                if ($orders['package'] == 'dine')
                    $json_array['package'] = "Dine";
                else {
                    $json_array['package'] = "Togo";
                }

                $json_array['time'] = date("H:i:s");

                foreach ($orders->children() as $item):

                    if (strcmp($item->category, $this->data['DRI_KITCHEN']) == 0)
                        continue;

                    if (strlen($item['note']) > 1) {
                        $note = str_replace('$', '', '(' . $item['note'] . ')');
                    } else {
                        $note = '';
                    }

                    $tmp = '(' . $item->quantity . ') ' . $item->name . $note;

                    switch ($item->category):

                        case $this->data['APP_KITCHEN']:
                            $appetize_array[] = $tmp;
                            break;

                        case $this->data['VIE_KITCHEN']:
                            $vietnam_array[] = $tmp;
                            break;

                        case $this->data['OTH_KITCHEN']:
                            $extra_array[] = $tmp;
                            break;

                        // for chinese
                        default:
                            $chinese_array[] = $tmp;
                            break;
                    endswitch;

                endforeach;

                if ($one_printer) {
                    $json_array['arrayFood'] = array("multi_kitchen" => array_merge($appetize_array, $vietnam_array, $chinese_array, $extra_array));
                } else {
                    $json_array['arrayFood'] = array(
                        'appetize' => $appetize_array,
                        'vietnamese' => $vietnam_array,
                        'chinese' => $chinese_array,
                        'extra' => $extra_array,
                        "multi_kitchen" => ""
                    );
                }

                $json_array['server'] = $orders['user'];
            }

        endforeach;

        $array_test = array(
            "type" => "kitchen",
            "printers" => $printer_array,
            "foods" => $json_array['arrayFood']
        );
        echo $this->data['json_data'] = json_encode($array_test);

        $this->parser->parse("json_printing", $this->data);
    }

    public function printkitchen_ticket($key = 0)
    {

        // set time Lunch or Dinner
        date_default_timezone_set("America/Chicago");

        $hour_minute = date('Gi') + 0;

        $day = date('N');
        if ($day == 6 || $day == 7)
            $dinner_time = 700;
        else {
            $dinner_time = 1500;
        }

        $this->data['eating_time'] = "lunch";

        $time_note = 'Lunch';

        if ($hour_minute > $dinner_time) {
            $time_note = 'Dinner';
            $this->data['eating_time'] = "dinner";
        }
        $time_note = " - <b style='color:red'>{$time_note}</b>";

        $file = $this->data['xml_file'];
        $root = $this->openXml($file);

        $temp_str = "<style>td{font-size:1.3em;}</style>";

        if ($key < 1)
            $printKey = $this->input->post('printKey');
        else
            $printKey = $key;

        $itemCout = 0;

        $aKey = array();
        $aKey_type = array();
        foreach ($root->children() as $item) {
            if (strlen($item['addon']) > 2 && @$aKey_type[(string)$item['addon']]) {
                @$aKey[(string)$item['addon']] = $aKey_type[(string)$item['addon']];
            } else {
                if (strlen($item['table']) > 0)
                    $aKey_type[(string)$item['time']] = $item['table'];
                else
                    $aKey_type[(string)$item['time']] = "TOGO";
            }
        }

        foreach ($root->children() as $orders):
            if ($orders['time'] == $printKey) {

                $appetize = "";
                $chinese = "";
                $vietnam = "";
                $extra = "";

                $dining = false;

                if ($orders['package'] == 'dine') {
                    $orders['package'] = 'Table: ' . $orders['table'];
                    $dining = true;
                } else if (strlen($orders['addon']) > 2) {
                    if ($aKey[(string)$orders['addon']] == "TOGO")
                        $orders['package'] = 'Add on for ' . $aKey[(string)$orders['addon']];
                    else
                        $orders['package'] = 'Add on for Table: ' . $aKey[(string)$orders['addon']];
                } else {
                    // for togo or delivery
                    $orders['package'] = '<h1>' . strtoupper($orders['package']) . '</h1>' . ' for ' . strtoupper($orders['package_info']);
                }

                // search table for add on

                $temp_str .= '
							<br><br>
							<div id="table_' . $orders['time'] . '" class="col-sm-2">
																	
							<div class="">          
							  <table class="table table-bordered table-hover">
							    <thead>
							      <tr>									        
							        <th>
										<h4>' . date("H:i:s") . '
							        </h4></th>
							        
							      </tr>
							    </thead>
							    <tbody>';

                foreach ($orders->children() as $item):

                    if ((strcmp($item->category, 'drink') == 0 ||
                        strcmp($item->category, 'bbt') == 0 ||
                        strcmp(substr($item->code, 0, 2), 'DR') == 0 ||
                        strcmp(substr($item->code, 0, 2), 'BB') == 0 ||
                        strcmp(substr($item->code, 0, 2), 'DR') == 0 ||
                        strcmp($item->category, 'customNote') == 0
                    ) && $dining)
                        continue;

                    if (strlen($item['note']) > 2) {
                        $note = str_replace(", ", "<br>", $item['note']);
                        $note = str_replace(",", "<br>", $item['note']);

                        $note = '<div style="font-size:0.8em;padding-left:30px;">' . $note . '</div>';
                    } else {
                        $note = '';
                    }

                    $extra_price = '';

                    if (strcmp($item->category, 'custom') == 0)
                        $extra_price = ' $' . number_format((float)$item->price, 2) . ' ';

                    $tmp = '<tr onclick="done_item(this, \'' . $orders['time'] . '\', \'' . $item->name . '\')" bgcolor="' . $item->color . '">
							<td style="font-size: 1.25em;font-weight:bolder;">(' . $item->quantity . ')&nbsp;' . $extra_price . $item->name . $note . '</td>
						</tr>';
                    $itemCout++;

                    switch ($item->category):

                            // food appetize
                        case "appetizer":
                            $appetize .= $tmp;
                            break;

                        // for viet nam food		
                        case "noodle_soup":
                        case "rice_vermicelli":
                        case "rice_plate":
                            $vietnam .= $tmp;
                            break;

                        // for extra
                        case "side_dish":
                        case "extra_stuff":
                        case "dessert":
                        case "custom":
                            $extra .= $tmp;
                            break;

                        // for chinese
                        default:
                            $chinese .= $tmp;
                            break;
                    endswitch;

                endforeach;

                if (strlen($appetize) > 5)
                    $appetize = "<tr><td><hr></td></tr><tr><td><!--div align='center'>--- APPETIZER --- </div--></td></tr>" . $appetize;

                if (strlen($vietnam) > 5)
                    $vietnam = "<tr><td><hr></td></tr><tr><td><!--div align='center'>--- VIETNAMESE ---</div--></td></tr>" . $vietnam;

                if (strlen($chinese) > 5)
                    $chinese = "<tr><td><hr></td></tr><tr><td><!--div align='center'>--- CHINESE ---</div--></td></tr>" . $chinese;

                if (strlen($extra) > 5)
                    $extra = "<tr><td><hr></td></tr><tr><td><!--div align='center'>--- EXTRA ---</div--></td></tr>" . $extra;

                $temp_str .= $appetize . $vietnam . $chinese . $extra . '
						    	</tbody>
						  	</table>
						  	</div>
							</div>	
						';

                $temp_str .= '<br><hr><h3> <font>Server: ' . $orders['user'] . '</font>' . $time_note . '</h3>';

                $temp_str .= '<div align="center">
								<h2>' . $orders['package'] . '</h2>
							</div>';

                if ($itemCout < 5 && strtoupper($orders['package']) != "TOGO")
                    $temp_str .= "<br><br>&nbsp;-";
                break;
            }

        endforeach;

        $this->data['script'] = "print_order";

        $this->data['content'] = $temp_str;

        $this->data['show_printer'] = TRUE;

        // get restaurant info
        $this->data['restaurant_info'] = ''; //$this->gettingConfig("printer_message");

        $this->parser->parse("printing", $this->data);
    }

    public function index()
    {

        $file = $this->data['xml_file'];
        $root = $this->openXml($file);

        switch ($this->input->post("type")):

            case 'getTotalOrder':
                echo $this->getTotalOrder();
                break;

            case 'getting_total_price':
                $id_list = $this->input->post('id_list');

                $memberList = $this->getMemberList();
                $zero_table = false;

                // start foreach of id list
                $index_list = 0;
                if (is_array($id_list)) {
                    foreach ($id_list as $id):
                        foreach ($root->children() as $orders):

                            if (strcmp($orders['time'], $id) != 0 || $orders['type'] == 'delete')    continue;

                            $all_money = 0;
                            $string = '<div align="left" style="font-size:0.7em;">';

                            if (strcmp($orders['user'], $this->data['userTest']) == 0)
                                $string .= '<div align="center">Waiter: ' . $orders['user'] . '</div><hr>';
                            else
                                $string .= '<div align="center">Admin</div><hr>';

                            $service_charge = 1;
                            if ($orders['service_charge'] > 0) {
                                $service_charge += intval($orders['service_charge']) / 100;
                            }

                            $total = 0;
                            $firt_stt = 0;



                            // start foreach of $orders->children

                            foreach ($orders->children() as $item):

                                if (floatval($item->price) == 0)
                                    continue;

                                $price = 0;
                                $subtotal = 0;

                                $quantity = intval($item->quantity) - intval($item['quantity_paid']);

                                if ($quantity < 1)
                                    continue;

                                $string .= "({$quantity}) " . $item->name . "<br>";

                                $subtotal = $quantity * floatval($item->price);
                                $total += $subtotal;

                                $sub_total_send = $total;

                                $tax = round($total * $this->data['tax'], 2);
                                $tax_send = $tax;

                                $all_money = $total * $service_charge + $tax;

                                $info_detail[] = array(
                                    'name' => $item->name,
                                    //'quantity' => $quantity,
                                    'price' => $item->price,
                                    'code' => $item->code,
                                );

                            endforeach;

                            if ($all_money < 1.0) {
                                $zero_table = true;
                                $orders['type'] = "payment";
                            }

                            $extra_note = "";
                            if ($service_charge > 1)
                                $extra_note = "<br>(Service Charge added)";

                            $string .= '<hr><div align="center">Total: $<b>' . (number_format($all_money, 2, '.', '')) . $extra_note . '</b></div></div>';

                            if ($this->gettingConfig("barcode")) {
                                $file_check = './assets/barcode/qrcode/' . $id . '.png';
                                if (file_exists($file_check))
                                    $string .= '<div align="right"><img src="' . $this->data['assets'] . 'barcode/qrcode/' . $id . '.png" />';
                            }

                            $order_info = array(
                                'time' => $orders['time'],
                                'user' => $orders['user'],
                                'table' => $orders['table'],
                                'service_charge' => (strlen($orders['service_charge']) > 0 ? $orders['service_charge'] : 0),
                                'tax' => $this->data['tax'],
                                'info_detail_list' => $info_detail
                            );

                            $id_list[$index_list++] = array('id' => $id, 'total' => $string, 'order_info' => $order_info, 'total_price' => '<div style="color:red;font-weight:bolder;background-color:white;margin-top:10px;">$' . number_format($all_money, 2) . '</div>');

                        // end foreach of $orders->children
                        endforeach;

                        if ($zero_table)
                            // $root->asXML($file);
                            $this->writeFile($root->asXML());

                    endforeach;        // end foreach of id list

                }    // end if

                $myJSON = json_encode($id_list);
                echo $myJSON;
                break;

            case 'exist_data_table':
                $barcode = $this->input->post('barcode');
                foreach ($root->children() as $orders) {
                    if (strcmp($orders['time'], $barcode) == 0) {
                        if (strcmp($orders['type'], "payment") == 0)
                            break;

                        if (strlen($orders['table']) > 0)
                            echo "Table " . $orders['table'];
                        else
                            echo "Togo of " . $orders['package_info'];
                    }
                }
                break;

            case 'checkAccount':
                $return_value = 'no';
                if ($this->_getCookie('username')) {
                    $return_value = 'yes';
                }

                echo $return_value;

                break;

            case 'start_kitchenAlarm':
                $this->kitchenAlarm("start");
                echo "done";
                break;

            case 'stop_kitchenAlarm':
                $this->kitchenAlarm("stop");
                echo "done";
                break;

            case 'search_kitchenAlarm':

                $return = $this->kitchenAlarm();

                if ($return > 0)
                    $return = "open";
                else
                    $return = "stop";

                echo $return;
                break;

            case 're_print':

                $string = '';

                $stt = 1;
                $grand_total_tip = 0;

                // for xml file
                // get data from xml
                $xml_file = $this->data['xml_file'];
                $xml_root = $this->openXml($xml_file);
                $action = 'payment';

                foreach ($xml_root->children() as $orders2) {
                    if (strcmp($orders2['type'], $action) == 0) {
                        
                        $grand_total_tip += isset($orders2['tip']) ? floatval($orders2['tip']) : 0;
                        
                        $sub_total = 0;
                        $sub_temp_percent = 0;
                        $discount_value = 0;
                        $cash = 0;
                        $credit = 0;
                        foreach ($orders2->children() as $item2) {
                            if ($item2['discount_quantity'] > 0) {
                                if ($item2['discount_type'] == 'percent') {
                                    $discount_value += ($item2['discount_price'] / 100) * $item2['discount_quantity'] * floatval($item2->price);
                                } else {
                                    $discount_value += $item2['discount_price'];
                                }
                            }

                            $cash += intval($item2['cash']) * floatval($item2->price);
                            $credit += intval($item2['credit']) * floatval($item2->price);
                            $sub_total += $item2->quantity * floatval($item2->price);
                        }

                        $sub_total += $sub_total * $this->data['tax'];
                        $sub_total = round($sub_total, 2);

                        $discount_value = number_format($discount_value, 2);

                        $sub_total -= $discount_value;
                        $sub_total = number_format($sub_total, 2);

                        if ($discount_value <= 0)
                            $discount_value = "";
                        else
                            $discount_value = '-$' . $discount_value;

                        $cash = number_format($cash * ($this->data['tax'] + 1), 2);
                        if ($cash <= 0)
                            $cash = "";
                        else
                            $cash = '$' . $cash;

                        $credit = number_format($credit * ($this->data['tax'] + 1), 2);
                        if ($credit <= 0)
                            $credit = "";
                        else
                            $credit = '$' . $credit;


                        $gbColor = ($stt % 2 == 0) ? "c1a0fa" : "d9faa0";

                        $package = ($orders2['package'] != 'dine') ? $orders2['package'] . ': ' . $orders2['package_info']  : '';

                        $history = isset($orders2['payment_history']) ? json_decode((string)$orders2['payment_history'], true) : array();
                        $tip_inputs = "";
                        if (empty($history)) {
                            // Old order or first-time setup
                            $tip_amount = isset($orders2['tip']) ? number_format(floatval($orders2['tip']), 2) : '0.00';
                            $tip_inputs = "<input class='form-control tip-input' type='text' style='width: 80px; display: inline-block;' value='{$tip_amount}' onkeydown='formatTip(this, event)' onchange='update_tip(this, \"{$orders2['time']}\")'>";
                        } else {
                            foreach ($history as $idx => $rec) {
                                $method = ucfirst($rec['method']);
                                $short_ref = !empty($rec['ref']) ? " (".substr($rec['ref'], -4).")" : "";
                                $val = isset($rec['tip']) ? number_format(floatval($rec['tip']), 2) : '0.00';
                                $tip_inputs .= "<div style='white-space:nowrap; margin-bottom:2px;'>
                                    <span style='font-size:0.8em; color:#666;'>$method$short_ref:</span><br>
                                    <input class='form-control tip-input' type='text' style='width: 80px; display: inline-block;' value='{$val}' onkeydown='formatTip(this, event)' onchange='update_tip(this, \"{$orders2['time']}\", $idx)'>
                                </div>";
                            }
                        }
                        // Add a small button to add manual cash tip if needed
                        $tip_inputs .= "<div style='margin-top:5px;'><button class='btn btn-xs btn-default' onclick='add_manual_tip(\"{$orders2['time']}\")' title='Add Cash Tip'>+ Tip</button></div>";

                        $string = "<tr bgcolor='#{$gbColor}'>
					      	  		<td>" . ($stt++) . "</td>
					                <td>" . $orders2['time'] . "</td>
					                <td>" . ($this->_convertDate($orders2['time'])) . "</td>
					                <td>" . $orders2['user'] . "</td>
					                <td>" . $orders2['table'] . "</td>
					                <td>" . $package . "</td>
									<td align='center'>" . $discount_value . "</td>
									<td align='center'>" . ($cash) . "</td>
									<td align='center'>" . ($credit) . "</td>
									<td align='center'>" . $tip_inputs . "</td>
					                <td align='right' style='width:35px;font-weight:bold;'>$" . ($sub_total) . "</td>
					                <td>
										<ul>
											<li><a href='javascript:void(0)' onclick='printOrder2(\"" . $orders2['time'] . "\")' >Print Order</a></li>
											<li><a href='javascript:void(0)' onclick='printForKitchen(\"" . $orders2['time'] . "\")' >Kitchen Print</a></li>
											<li><a href='javascript:void(0)' onclick='avoidTicket(this, \"" . $orders2['time'] . "\")' >Avoid this ticket</a></li>
											<li><a href='javascript:void(0)' onclick='openTicket(\"" . $orders2['time'] . "\")' >Open ticket</a></li>
										</ul>	
									</td>
					              </tr>" . $string;
                    }
                }

                $string = '<div class="alert alert-info" style="font-size:1.4em; font-weight:bold; margin-bottom:15px; text-align:right; background-color: #f7f7f7; border: 1px solid #ddd;">
                            <span style="color:#333;">Today\'s TOTAL TIPS:</span> 
                            <span style="color:#d9534f; font-size:1.2em;">$' . number_format($grand_total_tip, 2) . '</span>
                          </div>' . $string;

                $string = '<table class="table table-striped table-bordered" id="table_detail" data-page-length="25">
	                    <thead>
	                      <tr bgcolor="#94c0f2">
	                        <th>#</th>
	                        <th>ID</th>
	                        <th>Time</th>
	                        <th>Waiter</th>
	                        <th>Table</th>
	                        <th>Type</th>
							<th>Discount</th>
							<th>Cash</th>
							<th>Credit</th>
							<th>Tip</th>
	                        <th>Amount</th>
	                        <th>&nbsp;</th>
	                      </tr>
	                    </thead>
	                    <tbody>
	                   ' . $string . "</tbody></table>";

                echo '<hr><div style="font-size:1.3em;color:red">' . ucfirst($action) . ' Detail</div>' . $string;

                break;

            case 'save_tip':
                $time_id = $this->input->post('time_id');
                $tip_amount = $this->input->post('tip_amount');
                $index = $this->input->post('index');
                $xml_file = $this->data['xml_file'];

                if (file_exists($xml_file)) {
                    $xml_root = simplexml_load_file($xml_file);
                    $found = false;
                    $refNum = "";

                    foreach ($xml_root->children() as $order) {
                        if (strcmp($order['time'], $time_id) == 0) {
                            $history = isset($order['payment_history']) ? json_decode((string)$order['payment_history'], true) : array();
                            
                            if (isset($index) && is_numeric($index) && isset($history[$index])) {
                                $history[$index]['tip'] = floatval($tip_amount);
                                if (!empty($history[$index]['ref'])) {
                                    $refNum = $history[$index]['ref'];
                                }
                                $order['payment_history'] = json_encode($history);
                                
                                // Update aggregate tip
                                $total_tip = 0;
                                foreach($history as $h) $total_tip += floatval($h['tip']);
                                $order['tip'] = $total_tip;
                                
                            } else {
                                // Fallback for old records without history
                                $order['tip'] = $tip_amount;
                                if (isset($order['refNum'])) {
                                    $refNum = (string)$order['refNum'];
                                }
                            }
                            $found = true;
                            break;
                        }
                    }

                    if ($found) {
                        $this->writeFile($xml_root->asXML(), $xml_file);
                        if (!empty($refNum)) {
                            echo "success_adjust|" . $refNum;
                        } else {
                            echo "success";
                        }
                    } else {
                        echo "Order not found";
                    }
                } else {
                    echo "File not found";
                }
                break;

            case 'add_manual_tip':
                $time_id = $this->input->post('time_id');
                $xml_file = $this->data['xml_file'];
                if (file_exists($xml_file)) {
                    $xml_root = simplexml_load_file($xml_file);
                    foreach ($xml_root->children() as $order) {
                        if (strcmp($order['time'], $time_id) == 0) {
                            $history = isset($order['payment_history']) ? json_decode((string)$order['payment_history'], true) : array();
                            $history[] = array(
                                "time" => time(),
                                "method" => "cash",
                                "amount" => 0,
                                "tip" => 0,
                                "ref" => ""
                            );
                            $order['payment_history'] = json_encode($history);
                            break;
                        }
                    }
                    $this->writeFile($xml_root->asXML(), $xml_file);
                    echo "success";
                }
                break;

            case 'save_refund_transaction':
                $this->load->helper("xml");

                $amount = $this->input->post('amount');
                $reason = $this->input->post('reason');

                createRefundXmlObject($amount, $reason, $this->_getCookie());
                echo "done";
                break;

            case 'printkitchen_recent_ticket':
                $file = $this->data['xml_file'];
                $root = $this->openXml($file);

                $target = $root->xpath("//order[last()]");
                if ($target) {
                    echo intval($target[0]['time']);
                } else {
                    echo "empty";
                }
                break;

            case 'format_copy_file':

                $this->load->helper("xml");
                $subdomain = $this->getSubDomain();
                // for online
                if ($subdomain)
                    $subdomain .= '/';

                $base_url = "./assets/xml/{$subdomain}";

                $current_file = $base_url . "temp_xml.xml";
                $backup_file = $base_url . "temp_backup.xml";

                //if( $this->startDuplicateXML() ){
                $content = file_get_contents($current_file);
                $content = replace_tag($content);

                // file_put_contents( $file, $content );
                $this->writeFile($content);

                if (isXml($content)) {
                    //copy backup file
                    copy($current_file, $backup_file);
                }
                // 		$this->endDuplicateXML();
                //}

                break;

            case 'change_table_number':
                $table_number = $this->input->post('table_number');
                $key = $this->input->post('key');

                // check exits
                $exist = false;

                foreach ($root->children() as $orders) {

                    if (strcmp($orders['type'], 'payment') != 0 && $orders['table'] == $table_number && strlen($orders['table']) == strlen($table_number)) {
                        $exist = true;
                        break;
                    }
                }

                if (! $exist) {
                    foreach ($root->children() as $orders) {
                        if (strcmp($orders['time'], $key) == 0) {
                            if (is_numeric($table_number)) {
                                // for table
                                $orders['table'] = $table_number;
                                $orders['package'] = "dine";
                                $orders['package_info'] = "";
                                echo "success";
                            } else {
                                //for togo
                                $orders['table'] = "";
                                $orders['package_info'] = ucfirst($table_number);
                                $orders['package'] = "togo";
                                echo "togo";
                            }

                            // $root->asXml($file);
                            $this->writeFile($root->asXML(), $file);

                            break;
                        }
                    }
                } else {
                    echo "Sorry, this table exists. Please choose another one.";
                }

                break;

            // from cashier page
            case 'update_delete_list':
                $itemList = $this->input->post('itemList');
                $reason = $this->input->post('reason');
                $reason = preg_replace('/[^A-Za-z0-9\-\$\.\s\(\)\,]/', '', $reason);

                $array_value = array();

                foreach ($itemList as $value) {
                    if (in_array($value, array_keys($array_value))) {
                        $array_value["{$value}"] += 1;
                    } else {
                        $array_value["{$value}"] = 1;
                    }
                }

                $item_key = $this->input->post('element');

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['time'], $item_key) == 0) {
                        $reason_string = '';

                        foreach ($orders->children() as $item) {
                            if (in_array($item->code, array_keys($array_value)) && $item->quantity > 0) {
                                $quantity = intval($array_value[(string)$item->code]);

                                $array_value[(string)$item->code] = $quantity - $item->quantity;
                                $item->quantity -= $quantity;

                                if ($item->quantity < 0)
                                    $item->quantity = 0;

                                if ($quantity - $item->quantity < 1)
                                    unset($array_value[(string)$item->code]);

                                $reason_string .= ' - ' . $quantity . ' ' . $item->name;
                            }
                        }
                        $reason_string .= '<br>Reason: ' . $reason;

                        if (strlen($orders['delete_reason']) < 3) {
                            // no delete before
                            $orders['delete_reason'] = 'Delete' . $reason_string;
                        } else {
                            $orders['delete_reason'] .= '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $reason_string;
                        }

                        break;
                    }
                }

                // $root->asXml($file);
                $this->writeFile($root->asXML(), $file);

                // check item null or not
                $count = 0;

                $total = 0;

                $root2 = $this->openXml($file);
                foreach ($root2->children() as $orders) {
                    if (strcmp($orders['time'], $item_key) == 0) {
                        foreach ($orders->children() as $item) {
                            if ($item->quantity > 0) {

                                $count++;

                                $total += intval($item->quantity) - intval($item['quantity_paid']);
                            }
                        }
                    }
                    if ($count > 0)
                        break;
                }

                if ($count > 0) {
                    if ($total == 0) {
                        foreach ($root2->children() as $orders) {
                            if (strcmp($orders['time'], $item_key) == 0) {
                                $orders['type'] = 'payment';

                                // $root2->asXML($file);
                                $this->writeFile($root2->asXML(), $file);

                                echo "exit";
                                break;
                            }
                        }
                    } else {
                        echo "success";
                        $this->setTotalOrder(1);
                    }
                } else {
                    foreach ($root2->children() as $orders) {
                        if (strcmp($orders['time'], $item_key) == 0) {
                            foreach ($orders->children() as $item) {
                                if (in_array($item->code, array_keys($array_value))) {
                                    $item->quantity = $array_value[(string)$item->code];
                                } else {
                                    $item->quantity = 1;
                                }
                            }

                            $orders['type'] = 'delete';

                            // $root2->asXml($file);
                            $this->writeFile($root2->asXML(), $file);

                            echo "exit";
                            break;
                        }
                    }
                }

                break;

            case 'loading_turn_list':
                $array_name = array();

                foreach ($root->children() as $orders) {
                    $username =  (string) $orders['user'];

                    if (strlen($orders['addon']) > 3 || strcmp($orders['package'], 'togo') == 0 || $orders['type'] == 'delete')
                        continue;

                    if (in_array($username, array_keys($array_name))) {
                        $array_name[$username] += 1;
                    } else {
                        $array_name[$username] = 1;
                    }
                }
                $string = '';
                foreach ($array_name as $name => $turn) {
                    $string .= "<b>" . ucwords($name) . "</b>:&nbsp;<span style='color:red'>" . $turn . '</span><br><br>';
                }

                echo $string;

                break;

            case "turn_kitchen_on":
                $key = $this->input->post('key');

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['time'], $key) == 0) {
                        $orders['print_to_kitchen'] = 'print';

                        // $root->asXML($file);
                        $this->writeFile($root->asXML());

                        $this->setTotalOrder(1);
                        break;
                    }
                }
                break;

            //search timekey
            //search timekey
            case 'searchTimeKey':
                $keyArray = $this->input->post('searchingKey');
                $keyArray = explode(":", $keyArray);
                $key = $keyArray[0];
                $key_val = trim($keyArray[1]);

                $return_key = 0;

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['type'], 'delete') != 0  && strcmp($orders['type'], 'payment') != 0 && strlen($orders['addon']) < 1  && strcmp($orders[$key], $key_val) == 0) {
                        $return_key = $orders['time'];
                        break;
                    }
                }
                echo $return_key;

                break;

            case "getDataFromSearchingKey":
                $keyArray = $this->input->post('searchingKey');
                $keyArray = explode(":", $keyArray);
                $key = $keyArray[0];
                $key_val = trim($keyArray[1]);

                $return_data = [];

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['type'], 'delete') != 0  && strcmp($orders['type'], 'payment') != 0 && strlen($orders['addon']) < 1  && strcmp($orders[$key], $key_val) == 0) {
                        foreach ($orders->children() as $item) {
                            // $remain = ($item->quantity) - ($item['quantity_paid']);
                            $max_quatity = intval($item->quantity);
                            $amount_remain = $max_quatity - $item['quantity_paid'];
                            if ($amount_remain > 0 && $item->price > 0) {
                                $return_data[] = array(strval($item->name), strval($item->price), strval($amount_remain), strval($item['note']), strval($item['guest']), strval($item->code));
                            }
                        }
                        break;
                    }
                }
                echo json_encode($return_data);
                break;

            // for waiter
            case 'loading_exist_table_to_merge':
                $key = $this->input->post('key');
                $table_list = "";

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['type'], 'delete') != 0  && strcmp($orders['type'], 'payment') != 0 && strlen($orders['addon'] < 1  && strcmp($orders['time'], $key) != 0)) {
                        $table_list .= $orders['table'] . ':';
                    }
                }

                echo $table_list;
                break;

            case 'loading_exist_table':

                $table_list = "*";

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['type'], 'delete') != 0  && strcmp($orders['type'], 'payment') != 0 && strlen($orders['addon'] < 1)) {
                        $table_list .= $orders['table'] . '*';
                    }
                }

                echo $table_list;
                break;

            case 'loading_exist_table_with_info':

                $table_list = array();

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['type'], 'delete') != 0  && strcmp($orders['type'], 'payment') != 0 && strlen($orders['addon'] < 1 && (int)$orders['table'] > 0)) {

                        $total = 0;
                        $all_money = 0;

                        $service_charge = 1;

                        if ($orders['service_charge'] > 0) {
                            $service_charge += intval($orders['service_charge']) / 100;
                        }

                        foreach ($orders->children() as $item):

                            if (floatval($item->price) == 0)
                                continue;

                            $price = 0;
                            $subtotal = 0;

                            $quantity = intval($item->quantity) - intval($item['quantity_paid']);

                            if ($quantity < 1)
                                continue;

                            $subtotal = $quantity * floatval($item->price);
                            $total += $subtotal;

                            $tax = round($total * $this->data['tax'], 2);
                            $tax_send = $tax;

                            $all_money = $total * $service_charge + $tax;
                        endforeach;

                        $table_list[] = array("table_time" => (string)$orders['time'], "table_number" => (int)$orders['table'], "table_total" => $all_money, "timming" => date("H:i:s", intval($orders['time'])));
                    }
                }
                echo json_encode($table_list);
                break;

            case 'get_cashier_offline_unpaid_orders':
                $offline_list = array();
                foreach ($root->children() as $orders) {
                    if (strcmp($orders['type'], 'delete') != 0 && strcmp($orders['type'], 'payment') != 0 && strlen($orders['addon']) < 1) {
                        
                        $cart_key = array();
                        $cart_value = array();
                        
                        foreach ($orders->children() as $item) {
                            $remain = intval($item->quantity) - intval($item['quantity_paid']);
                            if (floatval($item->price) == 0 || $remain < 1) continue;
                            
                            // Format: "code: name: price: color___group___guest"
                            $guest = isset($item['guest']) ? $item['guest'] : '0';
                            $key_str = $item->code . ': ' . $item->name . ': ' . $item->price . ': ' . '___0___' . $guest;
                            $cart_key[] = $key_str;
                            $cart_value[] = $remain;
                        }

                        if (count($cart_key) > 0) {
                            $time_id_str = (string)$orders['time'];
                            $offline_order = array(
                                'orderId' => 'online_' . $time_id_str,
                                'time_id' => $time_id_str,
                                'package_input' => (string)$orders['package'] . '--' . (string)$orders['table'],
                                'cart_key' => $cart_key,
                                'cart_value' => $cart_value,
                                'cart_combo' => array(),
                                'addon' => (string)$orders['addon'],
                                'note_delimiter' => (string)$orders['note_delimiter'],
                                'timestamp' => intval($orders['time']) * 1000, 
                                'user_nickname' => (string)$orders['user']
                            );
                            $offline_list[] = $offline_order;
                        }
                    }
                }
                echo json_encode($offline_list);
                break;

            case 'loading_exist_table_to_move':

                $tableID = $this->input->post("table");
                $table_list = array();

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['type'], 'delete') != 0  && strcmp($orders['type'], 'payment') != 0 && strlen($orders['addon'] < 1)) {
                        if (strcmp($orders['time'], $tableID) == 0)
                            continue;

                        if (strcmp($orders['package'], "dine") == 0)
                            $table_list[] = array(strval($orders['table']), intval($orders['time']));
                        else
                            $table_list[] = array(strval($orders['package_info']), intval($orders['time']));
                    }
                }

                echo json_encode($table_list);
                break;

            case 'checkExistTable':
                $table_name = $this->input->post("table_name");
                $check = TRUE;

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['table'], $table_name) == 0 && strcmp($orders['type'], "payment") != 0) {
                        $check = FALSE;
                        break;
                    }
                }

                echo $check;

                break;

            case 'searchItem':
                $order_number = strtoupper($this->input->post('order_number'));

                // read xml price

                $hour_minute = date('Gi') + 0;

                $day = date('N');
                if ($day == 5 || $day == 6 || $day == 7)
                    $dinner_time = 900;
                else {
                    $dinner_time = 1500;
                }

                if ($hour_minute > $dinner_time) {
                    $price_file = "price_dinner.xml";
                } else {
                    $price_file = "price_lunch.xml";
                }

                $root2 = $this->openXml($this->data['xml_path'] . $price_file);

                foreach ($root2->children() as $item) {
                    if (strlen($order_number) > 4 && strpos(strtolower($item['name']), strtolower($order_number)) !== FALSE) {
                        echo $item['code'] . ': ' . $item['name'] . ': ' . $item['price'] . ': ' . $item['color'];
                        break;
                    } else if (($item['number'] == $order_number) || (strtolower($item['code']) == strtolower($order_number))) {
                        echo $item['code'] . ': ' . $item['name'] . ': ' . $item['price'] . ': ' . $item['color'];
                        break;
                    }
                }
                break;

            case 'emptyItem':
                $order_number = strtoupper($this->input->post('order_number'));

                $price_file = "price_lunch.xml";

                $root2 = $this->openXml($this->data['xml_path'] . $price_file);

                foreach ($root2->children() as $item) {
                    if (strlen($order_number) > 4 && strpos(strtolower($item['name']), strtolower($order_number)) !== FALSE  && $item['category'] != "drink" && $item['category'] != "bbt") {
                        //echo $item['code'].': '.$item['name'].': '.$item['price'].': '.$item['color'];
                        // write file

                        echo $item['code'];
                    }
                }
                break;

            case 'minus_quantity':
                $return = false;

                $time_id = $this->input->post('time_id');
                $code = $this->input->post('code');

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['time'], $time_id) == 0) {
                        foreach ($orders->children() as $item) {
                            if (strcmp($item->code, $code) == 0) {
                                $item->quantity -= 1;
                                if ($item->quantity < 0)
                                    $item->quantity = 0;

                                // $root->asXml($file);
                                $this->writeFile($root->asXML(), $file);

                                $this->updateMinusItem($time_id . '__' . $code);
                                return;
                            }
                        }
                    }
                }
                echo "nothing";
                return;

                break;

            /*
			case 'check_addon_or_minus':
					$addOnList = $this->getAddOnList();
					// echo $addOnList;
					if( strlen($addOnList) > 5 ){
						// reset add on
						$this->updateAddOn("delete");
						echo "something";
					}else{
						
						if( strlen( $this->getMinusItemList() ) > 5 ){
							$this->updateMinusItem("delete");
							echo "something";
						}else{	
							echo "nothing";
						}	
					}					
				break;
			*/

            case 'open_order_again':
                // mark delele

                // change type to delete

                $time = $this->input->post("time_id");
                //Use XPath to find target node for removal

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['time'], $time) == 0 && strlen($orders['addon']) < 2) {

                        $orders['type'] = "cashier";
                        if (strlen($orders['table']) > 0)
                            $orders['package'] = "dine";

                        foreach ($orders->children() as $item) {
                            $item['quantity_paid'] = 0;
                            $item['cash'] = 0;
                            $item['credit'] = 0;
                        }

                        //    $root->asXML($file);
                        $this->writeFile($root->asXML());

                        break;
                    }
                }

                echo "ok";

                break;

            // change type to delete
            case 'delete_order':
                // mark delele

                // change type to delete

                $time = $this->input->post("time_id");
                $reason = $this->input->post("reason");
                //Use XPath to find target node for removal

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['time'], $time) == 0 && strlen($orders['addon']) < 2) {

                        $orders['type'] = "delete";
                        //$orders['table'] = '';
                        if ($reason)
                            $orders['delete_reason'] = $reason;

                        $orders['delete_user'] = $this->_getCookie();
                        //    $root->asXML($file);
                        $this->writeFile($root->asXML());

                        break;
                    }
                }

                echo "ok";

                break;

            // delete away
            case 'delete_away':

                $time = $this->input->post("time_id");
                //Use XPath to find target node for removal

                $target = $root->xpath("//order[@time=$time]");

                //If target does not exist (already deleted by someone/thing else), halt
                if ($target) {

                    // save to delete first
                    $this->updateDeleteIdList($target[0]['type'] . ":::" . $time);

                    //Import simpleXml reference into Dom & do removal (removal occurs in simpleXML object)
                    $domRef = dom_import_simplexml($target[0]); //Select position 0 in XPath array

                    $domRef->parentNode->removeChild($domRef);

                    // file_put_contents( $file  , $root->saveXML() );
                    $this->writeFile($root->saveXML(), $file);
                }

                echo "ok";
                break;

            case 'refund_money':
                // mark refund

                $time = $this->input->post("time_id");
                $amount = $this->input->post("amount");
                $note = $this->input->post("note");

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['time'], $time) == 0 && strlen($orders['addon']) < 2) {
                        $orders['refund_money'] = $amount;
                        $orders['refund_note'] = $note;
                        //    $root->asXML($file);
                        $this->writeFile($root->asXML());
                        break;
                    }
                }

                /*
          
          $target = $root->xpath("//order[@time=$time]");
          
          //If target does not exist (already deleted by someone/thing else), halt
          if($target){
            
            // save to delete first
            $this->updateDeleteIdList($target[0]['type'].":::".$time);
              
            //Import simpleXml reference into Dom & do removal (removal occurs in simpleXML object)
            $domRef = dom_import_simplexml($target[0]); //Select position 0 in XPath array
            
            $domRef->parentNode->removeChild($domRef);
      
            file_put_contents( $file  , $root->saveXML() );
          }
          
          */

                echo "ok";
                break;

            case 'getAlreadyItem':
                $tableNumber = $this->input->post('tableNumber');
                $note_delimiter = $this->input->post('note_delimiter');

                $arrayList = array();

                foreach ($root->children() as $orders) {
                    if (intval($orders['time']) == $tableNumber) {
                        foreach ($orders->children() as $item) {
                            if ($item['hold'] == true) {
                                $note = '';
                                if (strlen($item['note']) > 2)
                                    $note = $note_delimiter . $item['note'];

                                $arrayList[] = array('code' => ($item->code . ': ' . $item->name . ': ' . $item->price . ': ' . $item->color . '___' . $item->category), 'quantity' => "{$item->quantity}");
                            }
                        }
                    }
                }

                echo json_encode($arrayList);
                break;

            case 'getAlreadyCook':
                $tableNumber = $this->input->post('tableNumber');
                $type = strpos($tableNumber, "ackage") > 0 ? "other" : "table";
                if ($type == "other") {
                    $tableNumber = substr($tableNumber, 7);
                }
                $note_delimiter = $this->input->post('note_delimiter');

                $arrayList = array();

                foreach ($root->children() as $orders) {
                    if (($orders['type'] == $this->data['kind_of_page']['payment']) ||
                        $orders['type'] == 'delete'
                    )


                        continue;

                    if ((intval($orders['table']) == $tableNumber && $type == "table") ||
                        (intval($orders['time']) == $tableNumber && $type == "other")
                    ) {
                        foreach ($orders->children() as $item) {
                            if ($item['hold'] == 1)

                                continue;

                            $note = '';

                            if (strlen($item['note']) > 2)
                                $note = $note_delimiter . $item['note'];

                            $arrayList[] = array('code' => ($item->code . ': ' . $item->name . ': ' . $item->price . ': ' . $item->color . '___' . $item->category), 'quantity' => "{$item->quantity}", 'timeOrder' => intval($orders['time']));
                        }
                        break;
                    }
                }

                echo json_encode($arrayList);
                break;

            case 'getHolderItem':
                $tableNumber = $this->input->post('tableNumber');
                $note_delimiter = $this->input->post('note_delimiter');

                $arrayList = array();

                foreach ($root->children() as $orders) {
                    if (intval($orders['time']) == $tableNumber) {
                        foreach ($orders->children() as $item) {
                            if ($item['hold'] == true) {
                                $note = '';
                                if (strlen($item['note']) > 2)
                                    $note = $note_delimiter . $item['note'];

                                $arrayList[] = array('code' => ($item->code . ': ' . $item->name . ': ' . $item->price . ': ' . $item->color . '___' . $item->category), 'quantity' => "{$item->quantity}");
                            }
                        }
                    }
                }

                echo json_encode($arrayList);
                break;


            // get table list
            case 'getTableList':
                $string = "";

                foreach ($root->children() as $orders):
                    if (($orders['type'] == $this->data['kind_of_page']['payment']) || $orders['type'] == 'delete')     continue;

                    if (!$this->gettingConfig("sharing_table") && ($orders['user'] != $this->_getCookie()))
                        continue;

                    //if( strlen($orders['table']) < 1 ) continue;
                    if (strlen($orders['addon']) > 3) continue;

                    if (strlen($orders['table']) < 1) {
                        $table = $orders['package'] . '-' . $orders['package_info'];
                        $number = 25;
                        if (strlen($table) > $number) {
                            $table = substr($table, 0, $number) . '...';
                        }
                    } else {
                        $table = $orders['table'];
                    }
                    $string .= '<option value=' . $orders['time'] . ' >' . $table . '</option>';
                endforeach;

                echo $string;
                break;

            // loading_for_manage
            case 'loading_for_manage':
                $order_number = 1;
                $string = '';
                // print_r($_POST);
                $nickname = $this->input->post('nickname');

                $payment = $this->input->post('paymentType');

                // $super = $this->input->post('super');
                $super = $this->data['super'];

                foreach ($root->children() as $orders):

                    if (strlen($orders['addon']) > 2 || $orders['type'] == 'delete')
                        continue;

                    if (strcmp($payment, 'no') == 0 && strcmp($orders['type'], $this->data['kind_of_page']['payment']) == 0) {
                        continue;
                    } else if (strcmp($payment, 'yes') == 0 && strcmp($orders['type'], $this->data['kind_of_page']['payment']) != 0) {
                        continue;
                    }

                    if (strcmp($nickname, 'all_user') != 0 && strcmp($nickname, $orders['user']) != 0)
                        continue;

                    $display = "";

                    if (strcmp($payment, 'no') == 0) {

                        $display = ' style="display:none" ';
                        $button = '<button type="button" class="btn btn-primary" onclick="deleteOrder(this, \'' . $orders['time'] . '\')" >Delete this Order</button>';
                    } else {
                        // for already payment
                        $button = '<input type="text" id="amount_' . $orders['time'] . '" placeholder="Refund Amount" />&nbsp;'
                            . '<input type="text" id="reason_' . $orders['time'] . '" placeholder="Reason" />&nbsp;'
                            . '<button type="button" class="btn btn-primary" onclick="refundMoney(this, \'' . $orders['time'] . '\')" >Refund</button>';
                    }

                    // add delete away button		
                    if ($super)
                        $button .= '&nbsp;&nbsp;<button type="button" class="btn btn-primary" onclick="deleteAway(this, \'' . $orders['time'] . '\')" >Delete Away</button>';


                    if (strlen($orders['table']) < 1) {
                        $table_name = $orders['package'] . ' for ' . $orders['package_info'];
                    } else {
                        $table_name = 'Table: ' . $orders['table'];
                    }

                    $table_name = ' - Waiter: ' . $orders['user'] . ' - ' . ucfirst($table_name);

                    if ($orders['refund_money'] > 0) {
                        $refund = "<span style='color:red;font-weight:bolder;'>Refund: $" . $orders['refund_money'] . ' - Reason: ' . $orders['refund_note'] . '</span><br>';
                    } else {
                        $refund = '';
                    }

                    $string .= '
									<div>
									<h4>#' . ($order_number++) . $table_name . ' - (' . ($this->_convertDate($orders['time'])) . ') - Order ID: ' . $orders['time'] . '</h4>' . $refund . $button . '
									<div class="">          
									  <table class="table table-striped table-bordered table-hover">
									    <thead>
									      <tr>
									        <th>Code</th>
									        <th>Name</th>
									        <th>Quantity</th>
									        <th ' . $display . '>Amount</th>
									      </tr>
									    </thead>
									    <tbody>';
                    $total = 0;
                    foreach ($orders->children() as $item):
                        $price = 0;
                        $subtotal = 0;
                        $subtotal = $item->quantity * floatval($item->price);

                        $more_cost_from_discount = 0.0;
                        if ($item['discount_quantity'] > 0 && $item['discount_percent'] > 0) {
                            $more_cost_from_discount = round($item['discount_quantity'] * $item->price * $item['discount_percent'] / 100, 2);
                        }

                        $total += $subtotal - $more_cost_from_discount;

                        if (strcmp($payment, 'no') == 0) {
                            $show_quatity = '<span class="badge">' . $item->quantity . '</span>&nbsp;&nbsp;&nbsp;&nbsp; <button class="btn btn-primary"" onclick="minusQuantity(this,\'' . $orders['time'] . '\', \'' . $item->code . '\')"> - </button>';
                        } else {
                            $show_quatity = $item->quantity;
                        }

                        $hide_minus_button = "";
                        $play_more_cost_from_discount = "";

                        if ($more_cost_from_discount > 0) {
                            $play_more_cost_from_discount = "<span style='color:red'>  - \${$more_cost_from_discount} ( Discount {$item['discount_percent']}% of {$item['discount_quantity']} Quantity)</span>";
                        }

                        $string .= '<tr class="' . $orders['time'] . '_' . $item->code . '">
											<td>' . $item->code . '</td>
											<td>' . $item->name . '</td>
											<td>' . $show_quatity . '</td>
											<td ' . $display . '>' . $item->quantity . ' x $' . $item->price . ' = $' . $subtotal . $play_more_cost_from_discount . '</td>
										</tr>';

                    endforeach;
                    $tax = round($total * $this->data['tax'], 2);
                    $all_money = $total + $tax;

                    $string .= '<tr ' . $display . '><td colspan="4" align="right">Total + Tax = $' . $all_money . '</td></tr>';
                    $string .= '
								    	</tbody>
								  	</table>
								  	</div>
									<hr>
									</div>	
						
								';

                endforeach;

                echo $string;

                break;

            // load order for payment
            case 'loading_for_payment':

                $orders = $root->order;
                if (count($orders) < 1) {
                    echo "empty_data";
                    exit;
                }

                // get array time
                $array_time_string = $this->input->post("array_time");
                $array_time = explode($this->data['sign_for_java_array_list'], $array_time_string);


                $time_array = $array_time_string;
                $string = "";

                $order_number = count($array_time);

                $no_valid_record = true;

                foreach ($root->children() as $orders):
                    if (in_array($orders['time'], $array_time) || ($orders['type'] != $this->data['kind_of_page']['payment']) || $orders['type'] == 'delete')     continue;

                    $no_valid_record = false;

                    $time_array .= $orders['time'] . $this->data['sign_for_java_array_list'];
                    $string .= '
									<div>
									<h4>#' . ($order_number++) . ' (' . ($this->_convertDate($orders['time'])) . ') </h4>									
									<div class="">          
									  <table class="table table-striped table-bordered table-hover">
									    <thead>
									      <tr>
									        <th>Code</th>
									        <th>Name</th>
									        <th>Quantity</th>
									        <th>Amount</th>
									      </tr>
									    </thead>
									    <tbody>';
                    $total = 0;
                    foreach ($orders->children() as $item):
                        $price = 0;
                        $subtotal = 0;
                        $subtotal = $item->quantity * floatval($item->price);
                        $total += $subtotal;

                        $string .= '<tr onclick="done_item(this)" ondblclick="">
											<td>' . $item->code . '</td>
											<td>' . $item->name . '</td>
											<td>' . $item->quantity . '</td>
											<td>' . $item->quantity . ' x $' . $item->price . ' = $' . $subtotal . '</td>
										</tr>';

                    endforeach;
                    $tax = $total * $this->data['tax'];
                    $all_money = $total + $tax;

                    $string .= '<tr><td colspan="4" align="right">Total + Tax = $' . $all_money . '</td></tr>';
                    $string .= '
								    	</tbody>
								  	</table>
								  	</div>
									<hr>
									</div>	
						
								';

                endforeach;

                if ($no_valid_record) {
                    echo "no_valid_record";
                    return;
                }

                $string .= "<div class='listTimeData'>" . $time_array . "</div>";
                echo $string;



                break;

            // for hide order when cook done
            case 'makePayment':

                $timeOrder = $this->input->post("timeOrder");


                $find = false;
                foreach ($root->children() as $orders):

                    if (($orders['time'] == $timeOrder) && ($orders['type'] != $this->data['kind_of_page']['payment'])) {
                        $orders['type'] = $this->data['kind_of_page']['payment'];
                        $find = true;
                        break;
                    }
                endforeach;

                if ($find) {

                    // $root->asXml( $file );
                    $this->writeFile($root->asXML(), $file);

                    echo "success";
                } else {
                    echo "fail";
                }

                break;

            //update_pay_a_part
            case 'update_pay_a_part':
                $itemList = $this->input->post("itemList");

                $discount_price = $this->input->post("discount_price");
                $discount_type = $this->input->post("discount_type");
                $methodType = $this->input->post("methodType");

                $id = null;

                if (strlen($itemList) > 12) {

                    $itemList = explode(',', $itemList);
                    $array_list = array();

                    foreach ($itemList as $value) {
                        $parts = explode('_', $value);

                        if ($id == null)    $id = $parts[0] . "#";

                        if (array_key_exists($parts[1], $array_list)) {
                            $array_list[$parts[1]] += 1;
                        } else {
                            $array_list[$parts[1]] = 1;
                        }
                    }

                    // print_r($array_list);
                    // return;

                    $id = substr($id, 1, -1);

                    foreach ($root->children() as $orders) {

                        if (strcmp($orders['time'], $id) == 0) {

                            /*
								if($discount_price > 1){
									if( strlen($orders['discount_type']) < 2){
										$orders['discount_type'] = $discount_type;
										$orders['discount_price'] = $discount_price;
									}
								}*/

                            // each item
                            foreach ($orders->children() as $item) {
                                $max_quatity = intval($item->quantity);
                                $amount_remain = $max_quatity - $item['quantity_paid'];

                                if ($amount_remain < 1)
                                    continue;

                                // print_r($array_list);



                                if (! array_key_exists((string)$item->code, $array_list))
                                    continue;

                                $amount = $array_list[(string)$item->code];

                                if ($discount_price > 1) {
                                    if (strcmp($discount_type, "percent") == 0) {
                                        $item['discount_type'] = "percent";
                                        $item['discount_price'] = $discount_price;
                                    } else {
                                        if (($amount_remain * $item->price) > $discount_price) {
                                            $item['discount_price'] = $discount_price;
                                            $discount_price = 0;
                                        } else {
                                            $item['discount_price'] = $amount_remain * $item->price;
                                            $discount_price -= $amount_remain * $item->price;
                                        }

                                        $item['discount_type'] = "dollar";
                                    }

                                    $item['discount_quantity'] += $amount;
                                }

                                if ($amount_remain >= $amount) {
                                    $item['quantity_paid'] += $amount;
                                    unset($array_list[(string)$item->code]);
                                } else {
                                    $item['quantity_paid'] += $amount_remain;
                                    $array_list[(string)$item->code] -= $amount_remain;
                                }

                                if (strcmp($methodType, 'cash') == 0) {
                                    $item['cash'] += $amount;
                                    if ($item['cash'] > $max_quatity)
                                        $item['cash'] = $max_quatity;
                                } else {
                                    $item['credit'] += $amount;
                                    if ($item['credit'] > $max_quatity)
                                        $item['credit'] = $max_quatity;
                                }

                                if ($discount_price > 1) {
                                    //$item['discount_quantity'] += $amount;
                                }

                                /*
									foreach($array_list as $key=>$amount){
										if()
										if( strcmp($item->code, $key) == 0){
											
											if( $item['quantity_paid'] >= $max_quatity )
												continue;
											
											if($discount_price > 1){
												if( strcmp($discount_type, "percent") == 0 ){
													$item['discount_type'] = "percent";
													$item['discount_price'] = $discount_price;
												}else{
													
													if( ($amount_remain * $item->price) > $discount_price ){
														$item['discount_price'] = $discount_price;
														$discount_price = 0;
														
													}else{
														$item['discount_price'] = $amount_remain * $item->price;
														$discount_price -= $amount_remain * $item->price;
														
													}
													
													$item['discount_type'] = "dollar";
												}	
												
												$item['discount_quantity'] += $amount;
											}
											
											$item['quantity_paid'] += $amount;
											
											if( strcmp($methodType, 'cash')==0 ){
												$item['cash'] += $amount;
												if( $item['cash'] > $max_quatity )
													$item['cash'] = $max_quatity;
											}else{
												$item['credit'] += $amount;
												if( $item['credit'] > $max_quatity )
													$item['credit'] = $max_quatity;
											}
											
											if($discount_price > 1){
												//$item['discount_quantity'] += $amount;
											}
																					
											break;
										}
									}
									*/
                            }
                            break;
                        }
                    }
                } else {
                    // pay all

                    $id = $itemList;
                    foreach ($root->children() as $orders) {
                        if (strcmp($orders['time'], $id) == 0 || strcmp($orders['addon'], $id) == 0) {

                            $orders['type'] = $this->data['kind_of_page']['payment'];

                            if (strcmp($orders['addon'], $id) == 0) {
                                $orders['type'] = 'delete';
                                continue;
                            }


                            if (strcmp($methodType, "cash") != 0 && strcmp($methodType, "credit") != 0) {
                                $orders['package'] = $methodType;
                                $methodType = "credit";
                            }

                            foreach ($orders->children() as $item) {
                                if (strlen($orders['more_service']) > 0) {
                                    // pay for service delivery										
                                    $item['quantity_paid'] = $item->quantity;
                                    $item['credit'] = $item->quantity;
                                } else {
                                    // pay cash or credit
                                    // normal pay
                                    // for amount										
                                    $amount_remain = $item->quantity - $item['quantity_paid'];

                                    if ($amount_remain < 1)
                                        continue;

                                    // for discount
                                    if ($discount_price > 1) {
                                        if (strcmp($discount_type, "percent") == 0) {
                                            $item['discount_type'] = "percent";
                                            $item['discount_price'] = $discount_price;
                                        } else {

                                            if (($amount_remain * $item->price) > $discount_price) {
                                                $item['discount_price'] = $discount_price;
                                                $discount_price = 0;
                                            } else {
                                                $item['discount_price'] = $amount_remain * $item->price;
                                                $discount_price -= $amount_remain * $item->price;
                                            }

                                            $item['discount_type'] = "dollar";
                                        }

                                        $item['discount_quantity'] += $amount_remain;
                                    }


                                    // for way of payment									
                                    if (strcmp($methodType, 'cash') == 0) {
                                        $item['cash'] += $amount_remain;
                                    } else {
                                        $item['credit'] += $amount_remain;
                                    }

                                    $item['quantity_paid'] = $item->quantity;
                                }
                            }

                            //break;
                        }
                    }
                    echo "close";
                }

                // save terminal refnum if exists
                $terminal_refnum_full = $this->input->post("terminal_refnum"); // Format: "ref|tip"
                $ref = "";
                $tip = 0.00;
                if (!empty($terminal_refnum_full)) {
                    $parts = explode("|", $terminal_refnum_full);
                    $ref = trim($parts[0]);
                    if (isset($parts[1])) {
                        $tip = floatval($parts[1]) / 100; // Terminal usually returns cents
                    }
                }

                // If not terminal, it might be cash tip (added manually later, but for now we record the payment)
                // We need to calculate how much was paid in this session
                // We can't easily re-sum here because items are updated in-place above.
                // However, we can use the methodType and record the event.

                foreach ($root->children() as $orders) {
                    if (strcmp($orders['time'], $id) == 0 || strcmp($orders['addon'], $id) == 0) {
                        
                        // Link the refNum at order level for quick access (backward compatibility)
                        if (!empty($ref))  $orders['refNum'] = $ref;

                        // Initialize history if empty
                        $history = isset($orders['payment_history']) ? json_decode((string)$orders['payment_history'], true) : array();
                        if (!is_array($history)) $history = array();

                        // Create transaction record
                        $record = array(
                            "time" => time(),
                            "method" => $methodType,
                            "amount" => 0, // In a real scenario, we'd sum this during item processing above
                            "tip" => $tip,
                            "ref" => $ref
                        );

                        $history[] = $record;
                        $orders['payment_history'] = json_encode($history);

                        // Update aggregate tip
                        $total_tip = 0;
                        foreach($history as $h) {
                            $total_tip += floatval($h['tip']);
                        }
                        $orders['tip'] = $total_tip;

                        break;
                    }
                }

                // save file	
                // $root->asXml( $file );		
                $this->writeFile($root->asXML(), $file);

                $this->setTotalOrder(1);

                break;

            case 'moving_items':
                $dataList = $this->input->post("dataList");
                $switchTable = $this->input->post("switchTable");
                $aTemp = explode("_", $switchTable);

                $aCode = array();

                $from_record = $aTemp[0];
                $to_record = $aTemp[2];

                if ($aTemp[1] == 'tonew') {
                    $tableLocal = $to_record;
                    $this->load->helper("xml");
                    $new_id = createXmlObject(
                        [],
                        [],
                        $this->getSession(),
                        $this->data['xml_file'],
                        $this->getSubDomain(),
                        'cashier',
                        $tableLocal,
                        '',
                        '',
                        'dine',
                        '',
                        'print',
                        ''
                    );
                    $to_record = $new_id;
                }

                if (count($dataList) > 0) {
                    foreach ($dataList as $val) {
                        $aTemp = explode("_", $val);
                        if (in_array($aTemp[1], array_keys($aCode)))
                            $aCode[$aTemp[1]] += 1;
                        else
                            $aCode[$aTemp[1]] = 1;
                    }
                }

                $root = $this->openXml($this->data['xml_file']);


                $to_data = $root->xpath("order[@time=$to_record]");
                $from_data = $root->xpath("order[@time=$from_record]");
                //$xml_record = $root->xpath("order[@time='{$timeOrder}' and @type != 'delete' ] ");
                if ($from_data && $to_data) {

                    $code_list = array_keys($aCode);
                    foreach ($code_list as $code) {
                        $item_exist = false;
                        foreach ($to_data[0] as $to_record) {
                            if (strcmp(strval($to_record->code), $code) == 0) {
                                if (strlen($to_record['note']) < 1) {
                                    $to_record->quantity += $aCode[$code];
                                    $item_exist = true;
                                    break;
                                }
                            }
                        }

                        foreach ($from_data[0] as $from_record) {
                            if (strcmp(strval($from_record->code), $code) == 0) {

                                $temp_quanlity = ($aCode[$code] > intval($from_record->quantity)) ? intval($from_record->quantity) : $aCode[$code];

                                if (!$item_exist) {
                                    $to_order = $to_data[0]->addChild('items');
                                    $to_order->addAttribute('note', $from_record['note']);
                                    $to_order->addAttribute('quantity_paid', 0);
                                    $to_order->addchild('code', $from_record->code);
                                    $to_order->addchild('name', $from_record->name);
                                    $to_order->addchild('price', $from_record->price);
                                    $to_order->addchild('color', $from_record->color);
                                    $to_order->addchild('category', $from_record->category);
                                    $to_order->addchild('quantity', $temp_quanlity);
                                }

                                if ($aCode[$code] > intval($from_record->quantity)) {
                                    $aCode[$code] -= intval($from_record->quantity);
                                    $from_record->quantity = 0;
                                } else {
                                    $from_record->quantity -= $aCode[$code];
                                    $aCode[$code] = 0;
                                    break;
                                }
                            }
                        }
                    }
                    // $root->asXML($file);
                    $this->writeFile($root->asXML());
                }

                $this->setTotalOrder(1);

                break;

            case 'loading_for_cashier_a_recored':

                // get array time
                $timeOrder = $this->input->post("timeOrder");

                $string = "<div>";

                $item_number = 0;

                $service_charge = 0;
                $sub_total_send = 0;
                $tax_send = 0;

                $delivery_percent_more = $this->gettingConfig("delivery_percent_more");
                if ($delivery_percent_more) {
                    $delivery_percent_more = '<span data-tip="Use for DOORDASH or GRUBHUG only"><input type="number" id="percent_for_delivery" style="margin-left:0.3em;width:3em;" value="0" step="5" min="0"/>%</span>';
                } else {
                    $delivery_percent_more = "";
                }

                // use xpath
                $xml_record = $root->xpath("order[@time='{$timeOrder}' and @type != 'delete' ] ");

                $orders = current($xml_record);

                if ($orders) {

                    // foreach($root->children() as $orders):

                    // if( strcmp($orders['time'], $timeOrder) !=0 || $orders['type']== 'delete')	continue;

                    if ($orders['service_charge'] > 0) {
                        $service_charge_text = "Remove Service Charge";
                        $service_charge = $orders['service_charge'];
                    } else {
                        $service_charge_text = "Service Charge (18%)";
                    }

                    $table_add = strlen($orders['table']) > 0 ? " - Table: " . $orders['table'] : "";

                    $string .= '
									<div id="table_' . $orders['time'] . '" style="float:left;width:80%" class="part_group1">
									<h4 id="button_list"><span class="common2">&nbsp;[' . $orders['user'] . '] ' . $table_add . '</span>&nbsp;&nbsp; 
										
										
										<button onclick="ask_payment_way(this, \'' . $orders['time'] . '\')" class="btn btn-danger">Payment</button>&nbsp;
										
										
										
										<button id="uncheck_button" class="btn btn-warning" onclick="clearSelection()">Select/UnSelect</button>&nbsp;
										<button onclick="showButtonRest(this)" class="btn btn-success">More Function &nbsp;<span class="glyphicon glyphicon glyphicon-arrow-down" aria-hidden="true"></span></button>
										' . $delivery_percent_more . '
										<button onclick="addon(\'' . $orders['time'] . '\',true)" class="btn btn-warning">Add On</button>
										<button onclick="printOrder(\'' . $orders['time'] . '\')" class="btn btn-danger">Print Order</button>
										
										<div id="button_rest" style="display:none;margin-top:5px;padding-left:9.4em;">						
											<button onclick="moveItem(\'' . $orders['time'] . '\')" class="btn btn-success">Move Items</button>			
											<button onclick="discount_order(this, \'' . $orders['time'] . '\')" class="btn btn-warning">Discount</button>&nbsp;
											<button onclick="divideOrder(\'' . $orders['time'] . '\')" class="btn btn-success">Split Order</button>&nbsp;
											<button onclick="merged_table(\'' . $orders['time'] . '\')" class="btn btn-danger">Print Merged Table</button>
											<button onclick="serviceCharge(\'' . $orders['time'] . '\')" class="btn btn-success service_charge">' . $service_charge_text . '</button>
										</div>

									</h4>
									<div id="button_accept" style="display:none;"><button onclick="accept_delete(\'' . $orders['time'] . '\')" class="btn btn-success">Accept to delete</button></div>
									<h5 style="font-size:1.2em;color:red" >Discount: <span id="discount_' . $orders['time'] . '">0%</span></h5>									
									<div id="allTable" style="width:100%">          
									  <table class="table table-striped table-inverse table-bordered" id="table_' . $orders['time'] . '">
									    <thead class="thead-inverse common">
									      <tr class="common2">
									        <th style="width:10%">Code</th>
									        <th>Name</th>
									        <th style="width:10%">Quantity</th>
									        <th style="text-align:right;width:8%">Amount</th>
									        <th style="width:10%">&nbsp;</th>
									      </tr>
									    </thead>
									    <tbody>';
                    $total = 0;
                    $firt_stt = 0;

                    $color1 = "ffa79e";
                    $color2 = "6981b5";
                    $tr_number = 0;


                    echo "  <script>
                                        var time_order = " . $timeOrder . ";
                                        var siteUrl = '" . $this->data['site_url'] . "';
                                        var record_item_list = [];
                                        var guest_list = [];
                                </script>";

                    $item_array = array();
                    $xml_index = -1;
                    foreach ($orders->children() as $item) {
                        $xml_index++;
                        $item_array[] = array('item' => $item, 'xml_index' => $xml_index);
                    }

                    // Sort by guest number (0 = Shared Item comes first, then Guest 1, Guest 2, etc.)
                    usort($item_array, function($a, $b) {
                        $guest_a = isset($a['item']['guest']) ? intval($a['item']['guest']) : 0;
                        $guest_b = isset($b['item']['guest']) ? intval($b['item']['guest']) : 0;
                        if ($guest_a == $guest_b) {
                            return $a['xml_index'] - $b['xml_index'];
                        }
                        return $guest_a - $guest_b;
                    });

                    $display_index = -1;
                    foreach ($item_array as $item_data):
                        $item = $item_data['item'];
                        $display_index++;
                        
                        if (floatval($item->price) == 0)
                            continue;

                        $quantity = intval($item->quantity) - intval($item['quantity_paid']);
                        if ($quantity < 0)
                            $quantity = 0;

                        // for guest
                        if (strlen($item['guest']) > 0) {
                            $guest_number = $item['guest'];
                            echo "<script>guest_list.push('{$display_index}:{$guest_number}:{$quantity}');</script>";
                        }

                        $price = 0;
                        $subtotal = 0;

                        $subtotal = $quantity * floatval($item->price);
                        $total += $subtotal;


                        $random = 0;
                        $class = ' handRow ';

                        $guest_text = "";
                        if (isset($item['guest']) && intval($item['guest']) > 0) {
                            $guest_text = " - <span style='color:blue;'>Guest " . $item['guest'] . "</span>";
                        }
                        
                        $note_text = (strlen($item['note']) > 0) ? " - " . $item['note'] : "";
                        $full_note = $note_text . $guest_text;
                        $note = (strlen($full_note) > 0) ? "<span style='font-style:italic;font-weight:bolder;'> (" . ltrim($full_note, ' - ') . ")</span>" : "";


                        if ($quantity > 1) {
                            $random = rand(10000, 99999);

                            $string .= '<tr style="cursor:hand;cursor:pointer" onclick="showHideRow(' . $random . ')" class="head_' . $random . '">
											<td><span class="glyphicon glyphicon-plus pull-left" aria-hidden="true"></span>&nbsp;&nbsp;&nbsp;<span class="pull-center">' . $item->code . '</span></td>
											<td>' . $item->name . $note . '</td>
											<td style="text-align:center;">' . $quantity . ' </td>
											<td align="right">$' . $subtotal . ' </td>
											<td align="right">&nbsp; </td>
										</tr>';
                            $class .= "hide_{$random} hideRow ";
                        }
                        /*
							if($note.length() > 0 && $note.indexOf('DINNER Meal') > -1)
								$note = 'DINNER Meal';
							else 
								if($note.length() > 0 && $note.indexOf('LUNCH Meal') > -1)
									$note = 'LUNCH Meal';
							//$note = ($quantity == 1)?$note:"";
							*/
                        while (($quantity--) > 0) {
                            $item_number++;
                            $main_color = ($tr_number++ % 2 == 0) ? $color1 : $color2;

                            $moreSpace = (strlen($class) > 12) ? "&nbsp;&nbsp;&nbsp;&nbsp; -- " : '';

                            $firt_stt += 1;
                            $stt = '_' . $item->code . '_' . $firt_stt;
                            $stt_no_dot = '_' . str_replace(".", "", $item->code) . '_' . $firt_stt;
                            $string .= '<tr style="background-color:#' . $main_color . '" class="' . $class . '" id="' . $orders['time'] . $stt_no_dot . '" ref="' . $random . '">
												<td class="sothutu" style="width:120px;" onclick="done_item(this, \'' . $orders['time'] . '\',\'' . $orders['time'] . $stt . '\', ' . floatval($item->price) . ' )">' . $moreSpace . $item->code . '</td>
												<td onclick="done_item(this, \'' . $orders['time'] . '\',\'' . $orders['time'] . $stt . '\', ' . floatval($item->price) . ' )">' . $item->name . $note . '</td>
												<td style="text-align:center;width:30px;"> 1 </td>
												<td style="width:200px;text-align:right"> $' . $item->price . ' </td>
												<td style=""> <button type="button" class="btn btn-default" aria-label="Left Align" onclick="delete_item(this, \'' . $item->code . '\')">
													<span class="glyphicon glyphicon glyphicon-trash" aria-hidden="true"></span> Delete </button>
												</td>
											</tr>';
                            echo "
									<script> 
										existed = false;
										iCount = record_item_list.length; 	
										if(iCount == 0)
											record_item_list.push({code:'" . $item->code . "', note:'" . $this->cleanString($item['note']) . "', guest:'" . (isset($item['guest']) ? $item['guest'] : 0) . "', name:'" . (substr($item->name . $note, 0, 18)) . "', quantity:1, price:$item->price, groupList:''  }) 
										else{	
										for( var i = 0; i < iCount; i++){ 
											if( record_item_list[i].name == '" . (substr($item->name . $note, 0, 18)) . "' && record_item_list[i].code == '" . $item->code . "' && record_item_list[i].note == '" . $this->cleanString($item['note']) . "' ){ 
												record_item_list[i].quantity +=1; 
												existed = true;													
												break;
											}
										}
										if(!existed)
											record_item_list.push({code:'" . $item->code . "', note:'" . $this->cleanString($item['note']) . "', guest:'" . (isset($item['guest']) ? $item['guest'] : 0) . "', name:'" . (substr($item->name . $note, 0, 18)) . "', quantity:1, price:$item->price, groupList:''  }) 
										}	 
									</script>";
                        }
                    endforeach;

                    $sub_total_send = $total;

                    $tax = round($total * $this->data['tax'], 2);
                    $tax_send = $tax;
                    $all_money = $total + $tax;

                    $show_service_charge = '';
                    if ($service_charge > 0) {
                        $service_temp = round($total * $service_charge / 100, 2);
                        $show_service_charge = '<span class="service_charge_class"><br>  Service Charge (' . $service_charge . '%):  $' . number_format($service_temp, 2) . '</span>';
                        $all_money += $service_temp;
                    } else {
                        $show_service_charge = '<span class="service_charge_class"></span>';
                    }

                    $string .=    '<tr class="common2">	<td colspan="2" align="right" ><span style="font-weight:bolder;" id="' . $orders['time'] . 'subtotal"></span></td>'
                        . '<td colspan="2" align="right">Subtotal: $<span>' . number_format($total, 2) . '</span><br>  Tax: $<span class="tax_class">' . number_format($tax, 2) . '</span>' . $show_service_charge . ' <br>Total: $<span class="total_money">' . number_format($all_money, 2) . '</span></td>	<td>&nbsp;</td></tr>';
                    $string .= '
								    	</tbody>
								  	</table>
									
									  <div align="center">
										
									  <span style="font-size:1.3em;font-weight:bolder">Cash Return<span>&nbsp;
									  
									  <a href="javascript:money_change(10)" class="btn btn-success  btn-lg" role="button">$10</a>&nbsp;
									  <a href="javascript:money_change(20)" class="btn btn-success  btn-lg" role="button">$20</a>&nbsp;
									  <a href="javascript:money_change(30)" class="btn btn-success  btn-lg" role="button">$30</a>&nbsp;
									  <a href="javascript:money_change(40)" class="btn btn-success  btn-lg" role="button">$40</a>&nbsp;
									  <a href="javascript:money_change(50)" class="btn btn-success  btn-lg" role="button">$50</a>&nbsp;
									  <a href="javascript:money_change(60)" class="btn btn-success  btn-lg" role="button">$60</a>&nbsp;									  
									  <a href="javascript:money_change(80)" class="btn btn-success  btn-lg" role="button">$80</a>&nbsp;									  
									  <a href="javascript:money_change(100)" class="btn btn-success  btn-lg" role="button">$100</a>									
									  <hr>
									  <b>Custom</b>
									  <a href="javascript:money_change_custom(1)" class="btn btn-primary  btn-lg" role="button">1</a>
									  <a href="javascript:money_change_custom(2)" class="btn btn-primary  btn-lg" role="button">2</a>
									  <a href="javascript:money_change_custom(3)" class="btn btn-primary  btn-lg" role="button">3</a>
									  <a href="javascript:money_change_custom(4)" class="btn btn-primary  btn-lg" role="button">4</a>
									  <a href="javascript:money_change_custom(5)" class="btn btn-primary  btn-lg" role="button">5</a>
									  <a href="javascript:money_change_custom(6)" class="btn btn-primary  btn-lg" role="button">6</a>
									  <a href="javascript:money_change_custom(7)" class="btn btn-primary  btn-lg" role="button">7</a>
									  <a href="javascript:money_change_custom(8)" class="btn btn-primary  btn-lg" role="button">8</a>
									  <a href="javascript:money_change_custom(9)" class="btn btn-primary  btn-lg" role="button">9</a>
									  <a href="javascript:money_change_custom(0)" class="btn btn-primary  btn-lg" role="button">0</a>&nbsp;&nbsp;
									  
									  <span class="cash_return_value" style="display:none;">
										  <a href="#" style="font-size:1em;" class="btn btn-danger  btn-lg cash_return_value" role="button" onclick="money_change_custom_count(this)"></a>&nbsp;
										  <span style="font-size:0.7em;"><-- Click here</span>
										  <a href="#" style="font-size:1em;" class="btn btn-warning  btn-lg" role="button" onclick="back_value()">Clear</a>&nbsp;
									  </span>
								  </div>
									
									</div>
									</div>
									<div style="float:left; margin: 8px 5px 5px 25px;" class="part_group2">
									<style>
										.table_group{border:1px solid blue;margin:10px;float:left}
										.active_group{border:3px solid red;}										
										#loading_page2 #groupList div table{width:100%}
										#groupList{width:100%}
										#create_group{margin-left:20px;}
										#record_list{border:5px solid grey;}
										.price{background-color:grey;font-size:1.8em;font-weight:bold;text-align: center}
									</style>

									<script>
										$(function(){										
											$.getScript( "' . $this->data['assets'] . '" + "js/functions/cashier_record.js" )
										})	
									</script>

										<div>
											<div style="float:left;display:none;">
												<div style="font-size:1.5em;font-weight:bold;">Items List</div>
												<div id="record_list"></div>
											</div>
											<div style="float:left;width:63%">

                                                
                                                
												<a class="btn btn-info" id="create_group" style="color:yellow;font-weight:bolder;font-size:1.2em;margin-bottom:5px;">Create Group to Print</a>

												<br>
												<span style="border: 1px solid #000000;margin-left:15px;margin-top:10px;padding: 11px 5px;display:none">											
													<a class="btn btn-info" id="print_group" style="color:black;font-weight:bolder;">Print</a>
												</span>

                                                <a class="btn btn-info" id="save_group" style="color:yellow;font-weight:bolder;font-size:1.2em;margin-bottom:5px; display:none;">Save Group</a>
																					
												<div style="margin:10px;" id="groupList"></div>
											</div>	
										</div>
									
									</div>

									<br clear="both">

									<!--
									<div align="center">
										
										<span style="font-size:2em;font-weight:bolder">Cash Return<span>&nbsp;
										
										<a href="javascript:money_change(10)" class="btn btn-success  btn-lg" role="button">$10</a>&nbsp;
										<a href="javascript:money_change(20)" class="btn btn-success  btn-lg" role="button">$20</a>&nbsp;
										<a href="javascript:money_change(30)" class="btn btn-success  btn-lg" role="button">$30</a>&nbsp;
										<a href="javascript:money_change(40)" class="btn btn-success  btn-lg" role="button">$40</a>&nbsp;
										<a href="javascript:money_change(50)" class="btn btn-success  btn-lg" role="button">$50</a>&nbsp;
										<a href="javascript:money_change(60)" class="btn btn-success  btn-lg" role="button">$60</a>&nbsp;
										<a href="javascript:money_change(70)" class="btn btn-success  btn-lg" role="button">$70</a>&nbsp;
										<a href="javascript:money_change(80)" class="btn btn-success  btn-lg" role="button">$80</a>&nbsp;
										<a href="javascript:money_change(90)" class="btn btn-success  btn-lg" role="button">$90</a>&nbsp;
										<a href="javascript:money_change(100)" class="btn btn-success  btn-lg" role="button">$100</a>									
										<hr>
										<b>Cash Return Custom</b>
										<a href="javascript:money_change_custom(1)" class="btn btn-primary  btn-lg" role="button">1</a>
										<a href="javascript:money_change_custom(2)" class="btn btn-primary  btn-lg" role="button">2</a>
										<a href="javascript:money_change_custom(3)" class="btn btn-primary  btn-lg" role="button">3</a>
										<a href="javascript:money_change_custom(4)" class="btn btn-primary  btn-lg" role="button">4</a>
										<a href="javascript:money_change_custom(5)" class="btn btn-primary  btn-lg" role="button">5</a>
										<a href="javascript:money_change_custom(6)" class="btn btn-primary  btn-lg" role="button">6</a>
										<a href="javascript:money_change_custom(7)" class="btn btn-primary  btn-lg" role="button">7</a>
										<a href="javascript:money_change_custom(8)" class="btn btn-primary  btn-lg" role="button">8</a>
										<a href="javascript:money_change_custom(9)" class="btn btn-primary  btn-lg" role="button">9</a>
										<a href="javascript:money_change_custom(0)" class="btn btn-primary  btn-lg" role="button">0</a>&nbsp;&nbsp;
										
										<span class="cash_return_value" style="display:none;">
											<a href="#" style="font-size:1em;" class="btn btn-danger  btn-lg cash_return_value" role="button" onclick="money_change_custom_count(this)"></a>&nbsp;
											<span style="font-size:0.7em;"><-- Click here</span>
											<a href="#" style="font-size:1em;" class="btn btn-warning  btn-lg" role="button" onclick="back_value()">Clear</a>&nbsp;
										</span>
									</div>
									-->
								';
                    // break;

                    // endforeach;
                }

                $string = substr($string, 0, -1);
                $string .= "</div>";

                if ($item_number < 1) {

                    foreach ($root->children() as $orders):
                        if (strcmp($orders['time'], $timeOrder) == 0) {
                            $orders['type'] = "payment";

                            // if($this->startDuplicateXML()){
                            // $root->asXml($file);
                            $this->writeFile($root->asXml());
                            // $this->endDuplicateXML();
                            // }

                            break;
                        }

                    endforeach;
                    echo "no_record";
                } else {
                    $string .= '<div id="hide_service" style="display: none;"><span class="service_charge">' . $service_charge . '</span><span class="subtotal_send">' . $sub_total_send . '</span><span class="tax_send">' . $tax_send . '</span></div>';
                    echo $string;
                }


                break;

            // load order for cashier
            case 'loading_for_service_only':

                $orders = $root->order;
                if (count($orders) < 1) {
                    echo "empty_data";
                    exit;
                }
                // get array time
                $array_time_string = $this->input->post("array_time");
                $array_time = explode($this->data['sign_for_java_array_list'], $array_time_string);

                $time_array = $array_time_string;
                $string = "<div class='table_list_show'>";

                $order_number = count($array_time);

                $no_valid_record = true;

                foreach ($root->children() as $orders):

                    // dont show invalid table
                    if (strlen($orders['addon']) < 2 && strlen($orders['package']) < 2 && strlen($orders['table']) < 1)     continue;

                    if (in_array($orders['time'], $array_time) || ($orders['type'] == $this->data['kind_of_page']['payment']) || strlen($orders['addon']) > 1 || $orders['type'] == 'delete')     continue;

                    if (strlen($orders['table']) > 0)     continue;

                    $no_valid_record = false;

                    $time_array .= $orders['time'] . $this->data['sign_for_java_array_list'];

                    $table = (strlen($orders['table']) > 0) ? $orders['table'] : $orders['package'];

                    $table .= '--' . $orders['package_info'];

                    $string .= $table . '::' . $orders['user'] . "::" . $orders['time'] . "::" . date("H:i:s", intval($orders['time'])) . ';';

                endforeach;

                $string = substr($string, 0, -1);
                $string .= "</div>";

                if ($no_valid_record) {
                    echo "no_valid_record";
                    return;
                }

                $string .= "<div class='listTimeData'>" . $time_array . "</div>";
                echo $string;

                break;

            // load order for cashier
            case 'service_price_list':

                $orders = $root->order;
                if (count($orders) < 1) {
                    echo "empty_data";
                    exit;
                }
                // get array time
                $array_time_string = $this->input->post("array_time");
                $array_time = explode($this->data['sign_for_java_array_list'], $array_time_string);

                $order_number = count($array_time);

                $return_array = [];
                foreach ($root->children() as $orders):
                    $total = 0;
                    if (in_array($orders['time'], $array_time)) {
                        foreach ($orders->children() as $item):
                            $quantity_remain = $item->quantity - $item['quantity_paid'];
                            $total += floatval($item->price) * $quantity_remain;
                        endforeach;
                        $return_array[] = array("key" => strval($orders['time']), "total" => strval($total * (1 + $this->data['tax'])));
                    }
                endforeach;

                echo json_encode($return_array);

                break;

            // load order for cashier
            case 'loading_for_cashier':

                $orders = $root->order;
                if (count($orders) < 1) {
                    echo "empty_data";
                    exit;
                }
                // get array time
                $array_time_string = $this->input->post("array_time");
                $array_time = explode($this->data['sign_for_java_array_list'], $array_time_string);

                $time_array = $array_time_string;
                $string = "<div class='table_list_show'>";

                $order_number = count($array_time);

                $no_valid_record = true;

                foreach ($root->children() as $orders):

                    // dont show invalid table
                    if (strlen($orders['addon']) < 2 && strlen($orders['package']) < 2 && strlen($orders['table']) < 1)     continue;

                    if (in_array($orders['time'], $array_time) || ($orders['type'] == $this->data['kind_of_page']['payment']) || strlen($orders['addon']) > 1 || $orders['type'] == 'delete')     continue;

                    $no_valid_record = false;

                    $time_array .= $orders['time'] . $this->data['sign_for_java_array_list'];

                    $table = (strlen($orders['table']) > 0) ? $orders['table'] : $orders['package'];

                    $table .= '--' . $orders['package_info'];

                    $string .= $table . '::' . $orders['user'] . "::" . $orders['time'] . "::" . date("H:i:s", intval($orders['time'])) . ';';

                endforeach;

                $string = substr($string, 0, -1);
                $string .= "</div>";

                if ($no_valid_record) {
                    echo "no_valid_record";
                    return;
                }

                $string .= "<div class='listTimeData'>" . $time_array . "</div>";
                echo $string;

                break;

            // send to cashier from waiter
            case 'sendToCashier':

                $timeOrder = $this->input->post("timeOrder");

                $notice = "fail";
                foreach ($root->children() as $orders):

                    if (($orders['time'] == $timeOrder) && ($orders['type'] == $this->data['kind_of_page']['afterCooking'])) {
                        $orders['type'] = $this->data['kind_of_page']['cashier'];

                        // $root->asXml( $file );
                        $this->writeFile($root->asXML(), $file);

                        $notice = "success";

                        break;
                    }
                endforeach;

                echo $notice;

                break;

            // service_charge

            case 'service_charge_func':
                $timeOrder = $this->input->post("timeOrder");

                $service_percent = 18;

                foreach ($root->children() as $orders):

                    if (($orders['time'] == $timeOrder)) {
                        if ($orders['service_charge'] > 0) {
                            $orders['service_charge'] = '';
                            $notice = "Service Charge ({$service_percent}%)";
                        } else {
                            $orders['service_charge'] = "{$service_percent}";
                            $notice = "Remove Service Charge:::{$service_percent}";
                        }

                        // $root->asXml( $file );
                        $this->writeFile($root->asXML(), $file);

                        echo $notice;

                        break;
                    }
                endforeach;

                break;

            // for hide order when cook done and change to rest place between kitchen and cashier
            case 'hideOrderFromKitchen':
                $timeOrder = $this->input->post("timeOrder");

                $notice = "fail";
                foreach ($root->children() as $orders):

                    if (($orders['time'] == $timeOrder) && ($orders['type'] == $this->data['kind_of_page']['kitchen'])) {

                        $orders['type'] = 'cashier';

                        // $root->asXml( $file );
                        $this->writeFile($root->asXML(), $file);

                        $notice = "success";

                        break;
                    }
                endforeach;

                // using while auto delete order at another when this window close order

                foreach ($root->children() as $orders):

                    if (($orders['time'] == $timeOrder) && ($orders['type'] == $this->data['kind_of_page']['kitchen'])) {
                        if (strlen($orders['addon']) > 3) {

                            $root2 = $this->openXml($file);

                            $target = $root2->xpath("//order[@time=$timeOrder]");

                            //If target does not exist (already deleted by someone/thing else), halt
                            if ($target) {

                                // save to delete first
                                $this->updateDeleteIdList($target[0]['type'] . ":::" . $timeOrder);

                                //Import simpleXml reference into Dom & do removal (removal occurs in simpleXML object)
                                $domRef = dom_import_simplexml($target[0]); //Select position 0 in XPath array

                                $domRef->parentNode->removeChild($domRef);

                                // file_put_contents( $file  , $root2->saveXML() );
                                $this->writeFile($root2->saveXML(), $file);
                            }
                        } else {
                            $orders['type'] = 'cashier';

                            // $root->asXml( $file );
                            $this->writeFile($root->asXML(), $file);
                        }

                        $notice = "success";

                        break;
                    }
                endforeach;


                echo $notice;
                break;

            // loading_delele_id_list
            case "loading_delele_id_list":
                $kind_of = $this->input->post('kind_of');

                $string = $this->getDeleteIdList();

                $id_list = "";

                if (strpos($string, $kind_of) !== false) {
                    $string_list = explode("---", $string);
                    foreach ($string_list as $records) {
                        $record = explode(":::", $records);
                        if (strcmp($record[0], $kind_of) == 0)
                            $id_list .= " #table_" . $record[1] . ",";
                    }
                }

                if (strlen($id_list) > 4) {
                    echo $id_list = substr($id_list, 0, -1);
                } else {
                    echo "nothing";
                }

                break;

            // load order for kitchen
            case 'loading_for_kitchen':

                $site_urlLocal = site_url();

                $orders = $root->order;
                if (count($orders) < 1) {
                    echo "empty_data";
                    exit;
                }

                $hour_minute = date('Gi') + 0;

                $day = date('N');
                if ($day == 6 || $day == 7)
                    $dinner_time = 700;
                else {
                    $dinner_time = 1500;
                }

                $this->data['eating_time'] = "lunch";

                $time_note = 'Lunch';

                if ($hour_minute > $dinner_time) {
                    $time_note = 'Dinner';
                    $this->data['eating_time'] = "dinner";
                }
                $time_note = " - <b style='color:red'>{$time_note}</b> - ";

                $togoDrink = $this->input->post("togoDrink");
                $no_speech = $this->input->post("no_speech");

                // get array time
                $array_time_string = $this->input->post("array_time");
                $array_time = explode($this->data['sign_for_java_array_list'], $array_time_string);

                $table_list_check = array();

                $time_array = $array_time_string;
                $string = "";

                $order_number = count($array_time);

                // get boolean of translate language at kitchen					
                $translate_check = $this->gettingConfig("translate_in_kitchen");
                $price_xml = "";
                if ($translate_check) {
                    $price_xml = $this->openXml($this->data['xml_path'] . "price_dinner.xml");
                }

                $no_valid_record = true;

                $root_addon = $root;

                $table_state = 0;
                $addon_element = null;
                $duplicate = false;

                foreach ($root->children() as $orders):
                    $togo_check = ($orders['package'] != "dine" && strlen($orders['addon']) < 1 && $togoDrink == "true") ? true : false;

                    if (strcmp($orders['print_to_kitchen'], 'no_print') == 0) {
                        continue;
                    }

                    $exist_1_item = false;
                    $temp_str = "";

                    if (in_array($orders['time'], $array_time) || ($orders['type'] != $this->data['kind_of_page']['kitchen']) || $orders['type'] == 'delete')
                        continue;

                    $no_valid_record = false;

                    // check duplicate
                    if (in_array($orders['time'], $table_list_check) || in_array($orders['table'], $table_list_check)) {
                        continue;
                    } else {
                        $continue = false;

                        // pass same table
                        if ($table_state != 0 && strcmp($table_state, $orders['table']) == 0)
                            continue;
                        else
                            $table_state = $orders['table'];

                        // pass same add on
                        if (strlen($orders['addon']) > 2) {

                            $array_item_name = array();


                            if (isset($addon_element) && strcmp($addon_element['addon'], $orders['addon'] == 0)) {
                                $temp_order = $orders;

                                foreach ($temp_order->children() as $item):
                                    $array_item_name[] = array('code' => $item->code, 'quantity' => $item->quantity);
                                endforeach;

                                $j = 0;
                                $pass = false;

                                foreach ($addon_element->children() as $item_addon) {
                                    if (
                                        strcmp($item_addon->code, $array_item_name[$j]['code']) == 0 &&
                                        strcmp($item_addon->quantity, $array_item_name[$j]['quantity']) == 0
                                    )
                                        $j++;
                                    else
                                        break;
                                }

                                if ($j == count($array_item_name)) {
                                    // save to list to delete order
                                    $continue = true;
                                    $duplicate = true;
                                    $orders['type'] = 'delete';
                                } else {
                                    $addon_element = $orders;
                                }
                            } else {
                                $addon_element = $orders;
                            }
                        }

                        if ($continue)
                            continue;

                        //$addon_element = $orders;

                        if (strlen($orders['table']) > 0)
                            $table_list_check[] = $orders['table'];
                        else
                            $table_list_check[] = $orders['time'];
                    }

                    // check auto print
                    if ($this->gettingConfig("kitchenAutoPrint")) {
                        $orderLocal = $orders['time'];

                        $string123 = <<< TESTING
							<script> 
								if( !getTableBack )
									open('POST', "${site_urlLocal}loading/printkitchen_ticket", {"printKey":${orderLocal}}, '_blank'); 
								
							</script>
TESTING;
                        echo $string123;
                    }

                    $time_array .= $orders['time'] . $this->data['sign_for_java_array_list'];

                    $package = '';

                    // search table for add on
                    if (strlen($orders['table']) < 1) {
                        foreach ($root_addon->children() as $orders_addon):
                            if (strcmp($orders_addon['time'], $orders['addon']) == 0) {
                                $tmp = (strlen($orders_addon['table']) < 1) ? '&nbsp;&nbsp;&nbsp;&nbsp;<span><img src="' . $this->data['assets'] . 'images/delivery.png" style="width:50px;"/><br> <span style="color:black">' . substr(strtoupper($orders_addon['package_info']), 0, 11) . '</span> </span>' : "Table " . $orders_addon['table'];

                                $package = '<font style="color:red">Add On</font>: <br>' . $tmp;
                                break;
                            }
                        endforeach;
                    }

                    if (strlen($package) < 2)
                        $package = (strcmp($orders['package'], 'dine') != 0) ? 'For <br> &nbsp;&nbsp;&nbsp;&nbsp; <span style="color:red;font-weight:bold"><img src="' . $this->data['assets'] . 'images/delivery.png" style="width:50px;"/> <br><span style="color:black;">' . substr(strtoupper($orders['package_info']), 0, 15) . '</span></span>' : 'For<br>Table:' . $orders['table'];


                    $temp_str .= '
									<div id="table_' . $orders['time'] . '" class="orderTable col-sm-2" >
									<h4 class="common2" style="border: 2px solid #2f2d2dff">#' . ($order_number++) . ' <font>[' . $orders['user'] . '] - ' . $package . '</font>' . $time_note . ' 
										<button onclick="hideOrder(this,\'' . $orders['time'] . '\')" class="btn btn-info">Done</button>
									</h4>										
									<div class="">         
									  <table class="table table-bordered table-hover">
									    <thead>
									      <tr>									        
									        <th colspan="2" style=" text-align: center;"><span class="common2 time_stamp" style="font-size:1.3em;" val=1>
									        	00:01
									        </span></th>
									        
									      </tr>
									    </thead>
									    <tbody>';
                    $body = "";
                    $appetize = "";
                    $aItems = array();

                    $temp_count = 0;
                    foreach ($orders->children() as $item):
                        $tmp = "";

                        if ($togo_check) {
                            if (
                                strcmp($item->category, 'customNote') == 0 ||
                                floatval($item->price) ==  0 ||

                                floatval($item->quantity) ==  0
                            )
                                continue;
                            else {
                                $aItems[(string)$item->color . ($temp_count++)] = $item; //array('note'=>$item['note'],  );
                            }
                        } else {
                            if (
                                strcmp($item->category, 'drinking') == 0 ||
                                strcmp($item->category, 'drink') == 0 ||
                                strcmp($item->category, 'bbt') == 0 ||
                                strcmp($item->category, 'customNote') == 0 ||
                                floatval($item->price) ==  0 ||
                                strcmp(substr($item->code, 0, 2), 'DR') == 0 ||
                                floatval($item->quantity) ==  0
                            )
                                continue;
                            else {
                                $aItems[(string)$item->color . ($temp_count++)] = $item; //array('note'=>$item['note'],  );
                            }
                        }



                    endforeach;

                    //print_r($aItems);

                    //ksort($aItems);

                    foreach ($aItems as $item) {

                        if ($item['addon'] > 0)
                            continue;

                        if ((int)$item->quantity > 0)
                            $exist_1_item = true;

                        if (strlen($item['note']) > 1) {
                            $note = '&nbsp;<b style="color:red;font-size:1.1em;">(' . $item['note'] . ')</b>';

                            $note = str_replace("Steam Rice", "<span style='color:blue'>Steam Rice</span>", $note);
                            $note = str_replace("Fried Rice", "<span style='color:blue'>Fried Rice</span>", $note);
                            $note = str_replace("Egg Drop Soup", "<span style='color:blue'>Egg Drop Soup</span>", $note);
                            $note = str_replace("Hot Sour Soup", "<span style='color:blue'>Hot Sour Soup</span>", $note);

                            $note = str_replace("Togo", '&nbsp;<span><img src="' . $this->data['assets'] . 'images/delivery.png" style="width:50px;"/> </span>&nbsp;', $note);
                        } else {
                            $note = '';
                        }

                        if ($no_speech == "true") {
                            $speech = "";
                        } else {
                            $speech = '<td onclick="speechText(`' . strval($item->code) . '`, `' . strval($item->name) . '`)"><img src="' . $this->data['assets'] . 'images/sound.png" style="width:25px;padding-top:20px;" date_check="speech" data_item="' . $item->name . '" bgcolor="' . $item->color . '" /></td>';
                        }

                        $temp_name = $item->name;
                        if ($translate_check) {

                            $target = $price_xml->xpath("//item[@code='{$item->code}']");
                            if ($target && strlen($target[0]['speech_text']) > 3 && strlen($speech) > 3) {
                                $temp_name = $target[0]['speech_text'];
                            }
                        }

                        $tmp = '<tr bgcolor="' . $item->color . '">
										<td onclick="done_item(this, \'' . $orders['time'] . '\', \'' . $item->name . '\')" style="font-size: 1.25em;font-weight:bolder;"><span style="font-size:1.3em;font-weight:bold;">(' . $item->quantity . ')</span>&nbsp;' . $temp_name . $note . '</td>' . $speech . '
									</tr>';

                        if (strcmp(substr($item->code, 0, 1), 'A') == 0) {
                            $appetize .= $tmp;
                        } else
                            $body .= $tmp;
                    }

                    $temp_str .= $appetize . $body . '
								    	</tbody>
								  	</table>
								  	</div>
									<hr>
									<br><br>
									</div>	
						
								';

                    if ($exist_1_item)
                        $string .= $temp_str;

                endforeach;

                if ($duplicate) {
                    // save file
                    // $root->asXml( $file );		
                    $this->writeFile($root->asXML(), $file);
                }

                if ($no_valid_record) {
                    echo "no_valid_record";
                    return;
                }

                $string .= "<div class='listTimeData'>" . $time_array . "</div>";
                echo $string;



                break;

            case 'loading_for_kitchen_drink':

                $orders = $root->order;
                if (count($orders) < 1) {
                    echo "empty_data";
                    exit;
                }

                // get array time
                $array_time_string = $this->input->post("array_time");
                $array_time = explode($this->data['sign_for_java_array_list'], $array_time_string);

                $table_list_check = array();

                $time_array = $array_time_string;
                $string = "";

                $order_number = count($array_time);

                $no_valid_record = true;

                $root_addon = $root;

                $table_state = 0;
                $addon_element = null;
                $duplicate = false;



                foreach ($root->children() as $orders):

                    if (strcmp($orders['print_to_kitchen'], 'no_print') == 0) {
                        continue;
                    }

                    $exist_1_item = false;
                    $temp_str = "";

                    if (in_array($orders['time'], $array_time) || ($orders['type'] != $this->data['kind_of_page']['kitchen']) || $orders['type'] == 'delete')
                        continue;

                    $no_valid_record = false;

                    // check duplicate
                    if (in_array($orders['time'], $table_list_check) || in_array($orders['table'], $table_list_check)) {
                        continue;
                    } else {
                        $continue = false;

                        // pass same table
                        if ($table_state != 0 && strcmp($table_state, $orders['table']) == 0)
                            continue;
                        else
                            $table_state = $orders['table'];

                        // pass same add on
                        if (strlen($orders['addon']) > 2) {

                            $array_item_name = array();


                            if (isset($addon_element) && strcmp($addon_element['addon'], $orders['addon'] == 0)) {
                                $temp_order = $orders;

                                foreach ($temp_order->children() as $item):
                                    $array_item_name[] = array('code' => $item->code, 'quantity' => $item->quantity);
                                endforeach;

                                $j = 0;
                                $pass = false;

                                foreach ($addon_element->children() as $item_addon) {
                                    if (
                                        strcmp($item_addon->code, $array_item_name[$j]['code']) == 0 &&
                                        strcmp($item_addon->quantity, $array_item_name[$j]['quantity']) == 0
                                    )
                                        $j++;
                                    else
                                        break;
                                }

                                if ($j == count($array_item_name)) {
                                    // save to list to delete order
                                    $continue = true;
                                    $duplicate = true;
                                    $orders['type'] = 'delete';
                                } else {
                                    $addon_element = $orders;
                                }
                            } else {
                                $addon_element = $orders;
                            }
                        }

                        if ($continue)
                            continue;

                        //$addon_element = $orders;

                        if (strlen($orders['table']) > 0)
                            $table_list_check[] = $orders['table'];
                        else
                            $table_list_check[] = $orders['time'];
                    }

                    $time_array .= $orders['time'] . $this->data['sign_for_java_array_list'];

                    $package = '';

                    // search table for add on
                    if (strlen($orders['table']) < 1) {
                        foreach ($root_addon->children() as $orders_addon):
                            if (strcmp($orders_addon['time'], $orders['addon']) == 0) {
                                $tmp = (strlen($orders_addon['table']) < 1) ? '&nbsp;&nbsp;&nbsp;&nbsp;<span><img src="' . $this->data['assets'] . 'images/delivery.png" style="width:50px;"/><br> <span style="color:black">' . substr(strtoupper($orders_addon['package_info']), 0, 11) . '</span> </span>' : "Table " . $orders_addon['table'];

                                $package = 'Add On: <br>' . $tmp;
                                break;
                            }
                        endforeach;
                    }

                    if (strlen($package) < 2)
                        $package = (strcmp($orders['package'], 'dine') != 0) ? 'For <br> &nbsp;&nbsp;&nbsp;&nbsp; <span style="color:red;font-weight:bold"><img src="' . $this->data['assets'] . 'images/delivery.png" style="width:50px;"/> <br><span style="color:black;">' . substr(strtoupper($orders['package_info']), 0, 15) . '</span></span>' : 'For<br>Table:' . $orders['table'];


                    $temp_str .= '
									<div id="table_' . $orders['time'] . '" class="col-sm-2 orderTable" style="color:#000000;">
									<h4 class="common2" >#' . ($order_number++) . ' <font>[' . $orders['user'] . '] - ' . $package . '</font> 
										<button onclick="hideOrder(this,\'' . $orders['time'] . '\')" class="btn btn-info">Done</button>
									</h4>										
									<div class="">          
									  <table class="table table-bordered table-hover">
									    <thead>
									      <tr>									        
									        <th>(Quanlity) Name<br><h4 class="common2">
									        	' . date("H:i:s") . '
									        </h4></th>
									        
									      </tr>
									    </thead>
									    <tbody>';
                    $body = "";
                    $appetize = "";
                    $aItems = array();

                    $temp_count = 0;

                    foreach ($orders->children() as $item):
                        $tmp = "";

                        if (strcmp($item->category, 'drinking') != 0)
                            continue;
                        else {
                            $aItems[(string)$item->color . ($temp_count++)] = $item; //array('note'=>$item['note'],  );
                        }

                    endforeach;

                    foreach ($aItems as $item) {
                        if ($item['addon'] > 0)
                            continue;

                        if (strlen($item['note']) > 1) {
                            $note = '&nbsp;<b style="color:red;font-size:1.1em;">(' . $item['note'] . ')</b>';

                            $note = str_replace("Togo", '&nbsp;<span><img src="' . $this->data['assets'] . 'images/delivery.png" style="width:50px;"/> </span>&nbsp;', $note);
                        } else {
                            $note = '';
                        }


                        $temp_name = $item->name;

                        $tmp = '<tr bgcolor="#9fc5e8">
										<td onclick="done_item(this, \'' . $orders['time'] . '\', \'' . $item->name . '\')" style="font-size: 1.3em;font-weight:bolder;"><span style="font-size:1.3em;font-weight:bold;">(' . $item->quantity . ')</span>&nbsp;' . $temp_name . $note . '</td>
									</tr>';

                        if (strcmp(substr($item->code, 0, 1), 'A') == 0) {
                            $appetize .= $tmp;
                        } else
                            $body .= $tmp;
                    }

                    if (count($aItems) > 0)
                        $exist_1_item = true;

                    $temp_str .= $appetize . $body . '
								    	</tbody>
								  	</table>
								  	</div>
									<hr>
									<br><br>
									</div>	
						
								';

                    if ($exist_1_item)
                        $string .= $temp_str;

                endforeach;

                if ($duplicate) {
                    // save file
                    // $root->asXml( $file );	
                    $this->writeFile($root->asXML(), $file);
                }

                if ($no_valid_record) {
                    echo "no_valid_record";
                    return;
                }

                $string .= "<div class='listTimeData'>" . $time_array . "</div>";
                echo $string;



                break;

            case 'review_exist_table':

                $array_time = $this->input->post("array_time");

                if (is_array($array_time) && count($array_time) > 0) {
                    $array_return = [];
                    foreach ($root->children() as $orders):
                        if (in_array($orders['time'], $array_time) && $orders['type'] == 'payment') {
                            $array_return[] = (int)$orders['time'];
                        }
                    endforeach;
                    if (count($array_return) > 0) {
                        $myJSON = json_encode($array_return);
                        echo $myJSON;
                    }
                }

                break;

            case 'alertWaiter':
                $timeOrder = trim($this->input->post('timeOrder'));
                $itemName = trim($this->input->post('itemName'));

                $find = false;

                foreach ($root->children() as $orders):
                    if (strcmp($orders['time'], $timeOrder) == 0) {
                        $orders['alert'] = 'waiter';
                        $orders['product'] = $itemName;
                        $find = true;
                    }
                endforeach;

                if ($find)
                    // $root->asXml( $file );
                    $this->writeFile($root->asXML(), $file);
                echo "success";

                break;

            // load item to alert user this item to be done
            case 'loading_for_alert_waiter':
                // load item to waiter and reset it into null

                $find = false;

                $string = '<div><strong>';

                foreach ($root->children() as $orders):
                    if ($orders['type'] == 'delete')
                        continue;

                    if (strcmp($orders['user'], $this->_getCookie()) == 0 && strcmp($orders['type'], 'kitchen') == 0 &&  strcmp($orders['alert'], 'waiter') == 0) {
                        $string .= $orders['product'] . ' ,';

                        // $orders['product'] = '';
                        $orders['alert'] = '';

                        $find = true;
                    }
                endforeach;

                if ($find) {
                    // $root->asXml( $file );
                    $this->writeFile($root->asXML(), $file);

                    $string = substr($string, 0, -1);
                    $string .= "</strong> already cooked.\nPlease take it at kitchen. </div>";
                    echo $string;
                } else {
                    echo 'no';
                }

                break;

            case 'togo_name_list':
                //return value
                $root_info = $this->openXml($this->data['xml_info']);
                $newName = $this->input->post('newName');
                $togo_name_list = $this->getTogoNameList($newName);

                echo $togo_name_list;

                break;

            case 'update_guest_assignments':
                $file = $this->input->post('xml_file');
                if (empty($file)) {
                    $subdomain = $this->getSubDomain();
                    if ($subdomain) $subdomain .= '/';
                    $file = "./assets/xml/{$subdomain}temp_xml.xml";
                }

                $order_time = trim($this->input->post('order_time'));
                $assignments = $this->input->post('assignments');

                if (empty($assignments) || empty($order_time)) {
                    echo "error: Missing data";
                    break;
                }

                $xml_path = $file;
                $xml = $this->openXml($xml_path);
                if ($xml === null) {
                    echo "error: File not found";
                    break;
                }

                $updated = false;
                if ($assignments && is_array($assignments)) {
                    foreach ($assignments as $asn) {
                        if (isset($asn['code'])) {
                            $code = (string)$asn['code'];
                            $old_guest = (string)$asn['old_guest'];
                            $new_guest = (string)$asn['new_guest'];
                            $note = isset($asn['note']) ? $this->cleanString($asn['note']) : "";

                            foreach ($xml->children() as $orders) {
                                // Kiểm tra cả đơn hàng gốc (time) và các đơn hàng bổ sung (addon)
                                if (
                                    (string)$orders['time'] == $order_time || 
                                    (string)$orders['addon'] == $order_time
                                ) {
                                    foreach ($orders->items as $item) {
                                        if (
                                            (string)$item->code == $code &&
                                            $this->cleanString((string)$item['note']) == $note &&
                                            (string)$item['guest'] == $old_guest
                                        ) {
                                            $qty = intval($item->quantity);
                                            if ($qty > 1) {
                                                // Tách 1 đơn vị sang guest mới
                                                $item->quantity = $qty - 1;
                                                
                                                $newItem = $orders->addChild('items');
                                                // Copy attributes
                                                foreach ($item->attributes() as $attr_name => $attr_value) {
                                                    $newItem->addAttribute($attr_name, (string)$attr_value);
                                                }
                                                // Copy child nodes
                                                foreach ($item->children() as $child_name => $child_val) {
                                                    if ($child_name != 'quantity') {
                                                        $newItem->addChild($child_name, (string)$child_val);
                                                    }
                                                }
                                                $newItem->addChild('quantity', '1');
                                                $newItem['guest'] = $new_guest;
                                            } else {
                                                $item['guest'] = $new_guest;
                                            }
                                            $updated = true;
                                            break; // Chỉ di chuyển 1 món mỗi lần
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if ($updated) {
                    $this->writeFile($xml->asXML(), $xml_path);
                    echo "success";
                } else {
                    echo "no_change";
                }
                break;

            case 'save_cart':

                $this->load->helper("xml");

                // Get and validate input data
                $cart_value = $this->input->post('cart_value');
                $cart_key = $this->input->post('cart_key');
                $hold_position_list = $this->input->post('hold_position_list');
                $addon = $this->input->post('addon');
                $note_delimiter = $this->input->post('note_delimiter');
                $print_to_kitchen = $this->input->post('print_to_kit');
                $user_nickname = $this->input->post('user_nickname');

                // Validate required data
                if (empty($cart_value) || empty($cart_key)) {
                    error_log("save_cart: Missing required cart data");
                    echo "error: Missing cart data";
                    break;
                }

                // Set default user nickname if not provided
                if (!$user_nickname || strlen($user_nickname) < 2) {
                    $user_nickname = $this->_getCookie();
                }

                // Parse package input
                $package_input = $this->input->post('package_input');
                $package_parts = explode("--", $package_input);
                $table_name = $package_info = '';
                $dineOrTogo = $package_parts[0];

                // Handle dine-in orders
                if ($package_parts[0] == 'dine') {
                    $table_name = $package_parts[1];

                    // Check for duplicate table (only for addon < 10)
                    if ($addon < 10) {
                        $duplicate = $this->_checkDuplicateTable($file, $table_name);
                        if ($duplicate) {
                            echo "invalid";
                            break;
                        }
                    }
                } else {
                    // Handle to-go orders
                    if (count($package_parts) < 2) {
                        $package_parts[1] = '';
                    }
                    $package_info = $package_parts[1];
                }

                // Create the XML object
                $type_send = $this->data['kind_of_page']['kitchen'];
                if (is_array($hold_position_list) && count($hold_position_list) > 0) {
                    $type_send = $this->data['kind_of_page']['kichen_holder'];
                }

                $new_id = createXmlObject(
                    $cart_key,
                    $cart_value,
                    $user_nickname,
                    $file,
                    $this->getSubDomain(),
                    $type_send,
                    $table_name,
                    $addon,
                    $note_delimiter,
                    $dineOrTogo,
                    $package_info,
                    $print_to_kitchen,
                    $hold_position_list
                );

                // Check if XML creation failed
                if ($new_id === false) {
                    error_log("save_cart: Failed to create XML object");
                    echo "error: Failed to save order";
                    break;
                }

                // Handle addon to existing order
                if ($addon > 0 && intval($new_id) > 0) {
                    $addon_success = $this->_addToExistingOrder($file, $addon, $cart_key, $cart_value, $note_delimiter);
                    if (!$addon_success) {
                        error_log("save_cart: Failed to add to existing order: {$addon}");
                    }
                }

                // Add name to togo name list for to-go orders
                if ($package_parts[0] == 'togo') {
                    $this->getTogoNameList($package_parts[1]);
                }

                // Update total order count
                $this->setTotalOrder(1);

                echo $new_id;
                break;

        endswitch;
    }

    /**
     * Check if a table already has an active order
     */
    private function _checkDuplicateTable($file, $table_name)
    {
        $root_dup = $this->openXml($file);
        if ($root_dup === null) {
            return false;
        }

        foreach ($root_dup->children() as $orders) {
            if (
                strcmp($orders['table'], $table_name) == 0 &&
                strcmp($orders['type'], 'payment') != 0 &&
                strcmp($orders['type'], 'delete') != 0 &&
                strcmp($orders['package'], 'dine') == 0
            ) {
                return true;
            }
        }
        return false;
    }

    /**
     * Add items to an existing order (addon functionality)
     */
    private function _addToExistingOrder($file, $addon, $cart_key, $cart_value, $note_delimiter)
    {
        $root = $this->openXml($file);
        if ($root === null) {
            error_log("Failed to open XML file for addon: {$file}");
            return false;
        }

        foreach ($root->children() as $orders) {
            if (strcmp($orders['time'], $addon) == 0) {

                // If this is cashier, saving to xml to insert
                if (strcmp($orders['type'], $this->data['kind_of_page']['cashier']) == 0) {
                    $this->updateAddOn($addon);
                }

                foreach ($cart_key as $key => $item) {
                    $split = explode(": ", $item);
                    $price_and_note = explode($note_delimiter, $split[3]);

                    $note = "";
                    if (count($price_and_note) > 1) {
                        $note = $this->cleanString($price_and_note[1]);
                    }

                    // Split color, category and guest_number
                    $part_detail = explode('___', $price_and_note[0]);
                    $color = $part_detail[0];
                    $category = $part_detail[1];
                    $guest_number = (isset($part_detail[2])) ? $part_detail[2] : 0;

                    // Check if item already exists for the SAME guest
                    $is_exist = false;
                    foreach ($orders as $row) {
                        if (
                            strcmp($row->code, $split[0]) == 0 &&
                            strcmp($row['note'], $note) == 0 &&
                            strcmp($row['guest'], $guest_number) == 0
                        ) {
                            $row->quantity += $cart_value[$key];
                            $is_exist = true;
                            break;
                        }
                    }

                    if ($is_exist) {
                        continue;
                    }

                    // Add new item
                    $items = $orders->addChild('items');

                    if (count($price_and_note) > 1) {
                        $items->addAttribute('note', $this->cleanString($price_and_note[1]));
                    } else {
                        $items->addAttribute('note', '');
                    }

                    $items->addAttribute('guest', $guest_number);
                    $items->addAttribute('addon', 1);
                    $items->addchild('code', $split[0]);
                    $items->addchild('name', $this->cleanString($split[1]));
                    $items->addchild('price', $split[2]);
                    $items->addchild('quantity', $cart_value[$key]);

                    $items->addchild('color', $color);
                    $items->addchild('category', $category);
                }

                // Save the updated XML with proper file path
                $this->writeFile($root->asXML(), $file);
                return true;
            }
        }

        error_log("Could not find order with time: {$addon}");
        return false;
    }
}
