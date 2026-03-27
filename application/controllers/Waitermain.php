<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Waitermain extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->data['title_page'] = 'Server Page';
    }

    public function index()
    {
        //$server_page = $this->gettingConfig("server_page");

        //if(isset($server_page) && strlen($server_page)>4 )
        //redirect($server_page);

        //if( strlen($this->gettingConfig("submenu")) > 3)
        //	redirect("server");

        // for homepage
        $file = $this->data['xml_info'];
        $root = $this->openXml($file);

        $table_list = "";
        foreach ($root->config[0]->children() as $element) {

            if ($element->title == "Table List Plan") {
                $table_list = $element->value;
                break;
            }
        }
        $this->data['table_list'] = $table_list;
        // end homepage


        $this->data['categories'] = $this->getCategoryList();

        // read price.xml

        date_default_timezone_set("America/Chicago");

        $hour_minute = date('Gi') + 0;

        $day = date('N');

        $return_date_list = $this->getSpecialDay();
        $return_date_list[] = 6;
        $return_date_list[] = 7;
        if (in_array($day, $return_date_list))
            $dinner_time = 500;
        else {
            $dinner_time = 1500;
        }

        $food_list = $this->gettingConfig("food_note");
        $food_list = explode(",", $food_list);

        foreach ($food_list as $value) {
            $value = trim($value);
        }
        $this->data["food_list"] = $food_list;

        $this->data['table_name_list'] = $this->gettingConfig();
        $this->data['waiter_alert'] = $this->gettingConfig("waiter_alert");
        $this->data['counting_turn'] = $this->gettingConfig("counting_turn");

        $this->data['eating_time'] = "lunch";

        if ($hour_minute >= $dinner_time) {
            $file_name = "price_dinner.xml";
            $file_change_item_price = "price_lunch.xml";
            $this->data['eating_time'] = "dinner";
        } else {
            $file_name = "price_lunch.xml";
            $file_change_item_price = "price_dinner.xml";
        }
        //$file_name = 'price.xml';

        $root = simplexml_load_file($this->data['xml_path'] . $file_name) or die("Error: Cannot create object");

        $multitags = "";
        foreach ($root->children() as $item) {
            $multitags .= "'" . $item['name'] . "',";
        }
        $multitags = substr($multitags, 0, -1);

        $this->data['multitags'] = $multitags;

        //print_r($multitags);

        $this->data['root_xml'] = $root;

        // get item price change
        $price_change_item_list = simplexml_load_file($this->data['xml_path'] . $file_change_item_price) or die("Error: Cannot create object");

        $item_change_list = "{";

        foreach ($price_change_item_list->children() as $item_order) {
            $item_change_list .= '"' . $item_order['code'] . '":' . (floatval($item_order['price'])) . ',';
        }

        $item_change_list = substr($item_change_list, 0, -1);
        $this->data["item_change_list"] = $item_change_list . '}';

        $this->data['ipad_menu_dropdown'] = ($this->gettingConfig("ipad_menu_dropdown")) ? 1 : 2;

        $this->data['togo_list_name'] = $this->getTogoNameList();

        // check delivery
        $this->data['delivery_option'] = $this->gettingConfig("delivery");

        $this->data['barcode_config'] = $this->gettingConfig("barcode");

        $this->data['waiter_nick_list'] = $this->getMemberList(true);

        $this->data['kitchen_show'] = $this->gettingConfig("kitchen_print");

        // get restaurant info
        $this->data['restaurant_info'] = $this->gettingConfig("printer_message");

        $this->data["username"] = $this->_getCookie('username');

        // get all service
        $this->data['more_service'] = array();
        if ($this->getMoreService()) {
            $this->data['more_service'] = $this->getMoreService();
        }

        $this->_display('waiter_normal');
    }

    public function extend($type_menu_page = "", $extra_type = "")
    {

        $server_page = $this->gettingConfig("server_page");
        if ($server_page != "waitermain/extend") {
            if (isset($server_page) && strlen($server_page) > 4)
                redirect($server_page);

            if (strlen($this->gettingConfig("submenu")) > 3)
                redirect("server");
        }

        // for homepage

        $file = $this->data['xml_info'];

        $root = $this->openXml($file);

        $table_list = "";

        foreach ($root->config[0]->children() as $element) {
            if ($element->title == "Table List Plan") {
                $table_list = $element->value;
                break;
            }
        }

        $this->data['table_list'] = $table_list;

        // end homepage

        $drinkingCateList = array();

        $categories = $this->getCategoryList(true);
        foreach ($categories as $value) {
            if ($value[1][0] == "drinking" || $value[1][0] == "appetize") {
                $drinkingCateList[] = "sub" . str_replace(" ", "_", strtolower($value[0][0]));
            }
        }
        // array_shift ($drinkingCateList);

        $this->data['drinkingCateList'] = json_encode($drinkingCateList);

        $this->data['categories'] = $this->getCategoryList(true);
        // read price.xml

        date_default_timezone_set("America/Chicago");

        $hour_minute = date('Gi') + 0;
        $day = date('N');

        $return_date_list = $this->getSpecialDay();
        $return_date_list[] = 6;
        $return_date_list[] = 7;

        if (in_array($day, $return_date_list))
            $dinner_time = 500;
        else {
            $dinner_time = 1500;
        }
        $food_list = $this->gettingConfig("food_note");

        $food_list = explode(",", $food_list);

        foreach ($food_list as $value) {
            $value = trim($value);
        }

        $this->data["food_list"] = $food_list;

        $this->data['table_name_list'] = $this->gettingConfig();

        $this->data['waiter_alert'] = $this->gettingConfig("waiter_alert");

        $this->data['counting_turn'] = $this->gettingConfig("counting_turn");

        $this->data['eating_time'] = "lunch";

        if ($hour_minute >= $dinner_time) {

            $file_name = "price_dinner.xml";

            $file_change_item_price = "price_lunch.xml";

            $this->data['eating_time'] = "dinner";
        } else {
            $file_name = "price_lunch.xml";
            $file_change_item_price = "price_dinner.xml";
        }




        //$file_name = 'price.xml';
        $root = simplexml_load_file($this->data['xml_path'] . $file_name) or die("Error: Cannot create object");

        $aBestItem = [];
        $price_item_list = [];

        $multitags = "";


        foreach ($root->children() as $item) {
            $name = trim($item['name']);
            // <item number="2" category="bubble_tea" name="Mango" code="B1" price="4.99" color="#cc37ae" submenu="false"/>
            $price_item_list[$name] = trim($item['code']) . ": " . trim($item['name']) . ": " . strval($item['price']) . ": " . trim($item['color']);

            $multitags .= "'" . $name . "',";
            if ($item['bestItem'] == "true")
                $aBestItem[] = $item;
        }

        $multitags = substr($multitags, 0, -1);

        $this->data['price_item_list'] = json_encode($price_item_list);

        $this->data['multitags'] = $multitags;

        $this->data['aBestItem'] = $aBestItem;

        $this->data['root_xml'] = $root;

        // get item price change

        $price_change_item_list = simplexml_load_file($this->data['xml_path'] . $file_change_item_price) or die("Error: Cannot create object");

        $item_change_list = "{";

        foreach ($price_change_item_list->children() as $item_order) {

            $item_change_list .= '"' . $item_order['code'] . '":' . (floatval($item_order['price'])) . ',';
        }

        $item_change_list = substr($item_change_list, 0, -1);

        $this->data["item_change_list"] = $item_change_list . '}';

        $this->data['ipad_menu_dropdown'] = ($this->gettingConfig("ipad_menu_dropdown")) ? 1 : 2;

        $this->data['togo_list_name'] = $this->getTogoNameList();

        // check delivery

        $this->data['delivery_option'] = $this->gettingConfig("delivery");

        $this->data['barcode_config'] = $this->gettingConfig("barcode");

        $this->data['waiter_nick_list'] = $this->getMemberList(true);

        $this->data['kitchen_show'] = $this->gettingConfig("kitchen_print");

        // get restaurant info

        $this->data['restaurant_info'] = $this->gettingConfig("printer_message");

        $this->data["username"] = $this->_getCookie('username');

        // get all service
        $this->data['more_service'] = array();
        if ($this->getMoreService()) {
            $this->data['more_service'] = $this->getMoreService();
        }

        //get extra menu
        // get info from note stuff
        $note_info = $this->openXML($this->data['xml_note']);
        $note_array = array();

        if ($note_info) {
            foreach ($note_info->children() as $note) {
                $temp = strval($note->stuff);
                $temp = str_replace('$', '', $temp);

                $temp_array = explode("\n", $temp);
                $sub_note_array = array();

                if (count($temp_array) > 0) {
                    foreach ($temp_array as $record) {

                        $temp2_array = explode(':', trim($record));

                        $price = 0;
                        if (count($temp2_array) > 1) {
                            $price = $temp2_array[1];
                        }
                        $sub_note_array[] = array("name" => trim($temp2_array[0]), "price" => number_format($price, 2));
                    }
                }

                $note_array[] = array("code" => strval($note->code), "title" => ucfirst(strval($note->title)), "stuff" => $sub_note_array);
            }
        }

        $this->getSpecialDay();

        // get note list
        $this->data["note_list"] = $note_array;

        $array_exta_note = $this->gettingConfig("note_list");
        $array_exta_note = explode("<br>", $array_exta_note);

        $this->data["extra_note_item"] = $array_exta_note;

        switch ($type_menu_page):
            case "shortmenu":
                $group_title = ["Pho" => 7, "Vermicelli" => 3, "Special" => 3, "Banh mi" => 3];
                // print_r($group_title[1]);
                $this->_display('waiter_shortmenu_extend');
                break;
            case 'button':
                $this->_display('waiter_extend_button');
                break;

            case "tab":
                $this->_display('waiter_extend_tab');
                break;
            default:
                $this->_display('waiter_extend');
        endswitch;
    }

    public function mobi()
    {

        $file = $this->data['xml_info'];
        $root = $this->openXml($file);

        $table_list = "";
        foreach ($root->config[0]->children() as $element) {

            if ($element->title == "Table List Plan") {
                $table_list = $element->value;
                break;
            }
        }
        $this->data['table_list'] = $table_list;
        // end homepage


        $this->data['categories'] = $this->getCategoryList();

        // read price.xml

        date_default_timezone_set("America/Chicago");

        $hour_minute = date('Gi') + 0;

        $day = date('N');

        $return_date_list = $this->getSpecialDay();
        $return_date_list[] = 6;
        $return_date_list[] = 7;

        if (in_array($day, $return_date_list))
            $dinner_time = 500;
        else {
            $dinner_time = 1500;
        }

        $food_list = $this->gettingConfig("food_note");
        $food_list = explode(",", $food_list);

        foreach ($food_list as $value) {
            $value = trim($value);
        }
        $this->data["food_list"] = $food_list;

        $this->data['table_name_list'] = $this->gettingConfig();
        $this->data['waiter_alert'] = $this->gettingConfig("waiter_alert");
        $this->data['counting_turn'] = $this->gettingConfig("counting_turn");

        $this->data['eating_time'] = "lunch";

        if ($hour_minute >= $dinner_time) {
            $file_name = "price_dinner.xml";
            $file_change_item_price = "price_lunch.xml";
            $this->data['eating_time'] = "dinner";
        } else {
            $file_name = "price_lunch.xml";
            $file_change_item_price = "price_dinner.xml";
        }

        //$file_name = 'price.xml';

        $root = simplexml_load_file($this->data['xml_path'] . $file_name) or die("Error: Cannot create object");

        $multitags = "";
        foreach ($root->children() as $item) {
            $multitags .= "'" . $item['name'] . "',";
        }
        $multitags = substr($multitags, 0, -1);

        $this->data['multitags'] = $multitags;

        //print_r($multitags);

        $this->data['root_xml'] = $root;

        // get item price change
        $price_change_item_list = simplexml_load_file($this->data['xml_path'] . $file_change_item_price) or die("Error: Cannot create object");

        $item_change_list = "{";

        foreach ($price_change_item_list->children() as $item_order) {
            $item_change_list .= '"' . $item_order['code'] . '":' . (floatval($item_order['price'])) . ',';
        }

        $item_change_list = substr($item_change_list, 0, -1);
        $this->data["item_change_list"] = $item_change_list . '}';

        $this->data['ipad_menu_dropdown'] = ($this->gettingConfig("ipad_menu_dropdown")) ? 1 : 2;

        $this->data['togo_list_name'] = $this->getTogoNameList();

        // check delivery
        $this->data['delivery_option'] = $this->gettingConfig("delivery");

        $this->data['barcode_config'] = $this->gettingConfig("barcode");

        $this->data['waiter_nick_list'] = $this->getMemberList(true);

        $this->data['kitchen_show'] = $this->gettingConfig("kitchen_print");

        // get restaurant info
        $this->data['restaurant_info'] = $this->gettingConfig("printer_message");

        $this->data["username"] = $this->_getCookie('username');

        $this->_display('waiter_mobi');
    }

    public function createXML()
    {
        $this->load->helper("xml");
        create_price_file();
    }
}
