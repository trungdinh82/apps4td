<?php


function createRefundXmlObject($amount = '', $reason = '', $user = '', $filename = "./assets/xml/refund_xml.xml")
{

    $endTag = "</Orders>";

    date_default_timezone_set("America/Chicago");

    $reason = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $reason);

    // delete last tag first
    file_put_contents($filename, str_replace($endTag, '', file_get_contents($filename, true)));

    $time_return = time();

    $str = "<order time='" . ($time_return) . "' user='" . $user . "' amount='" . $amount . "' reason='" . $reason . "' ></order>\n" . $endTag;;

    file_put_contents($filename, $str, FILE_APPEND | LOCK_EX);
    return $time_return;
}

// check xml
function isXml(string $value)
{
    $prev = libxml_use_internal_errors(true);

    $doc = simplexml_load_string($value);
    $errors = libxml_get_errors();

    libxml_clear_errors();
    libxml_use_internal_errors($prev);

    return false !== $doc && empty($errors);
}


function createXmlObject3(
    $cart_key,
    $cart_value,
    $user,
    $filename = "temp_xml.xml",
    $subdomain,
    $type = 'kitchen',
    $table = '',
    $addon = 0,
    $note_delimiter = "",
    $dineOrTogo = "",
    $package_info = "",
    $print_to_kitchen = "print",
    $hold_position_list
) {

    $filename2 = "temp_backup.xml";
    $filename2 = "./assets/xml/{$subdomain}/{$filename}";

    // createXmlObject2($cart_key, $cart_value, $user, $filename2, $subdomain ,'kitchen', $table, $addon, $note_delimiter, $dineOrTogo, $package_info , $print_to_kitchen, $hold_position_list);

    // compare this order with last one in file

    // for online
    if ($subdomain)
        $subdomain .= '/';

    // // for local
    // $subdomain = '';

    $compare_file = "./assets/xml/{$subdomain}last_order.txt";

    $string_from_file = file_get_contents($compare_file);

    if ((intval($addon) < 1))
        $addon = "";

    $string_from_variable = $user . '-' . $table . '-' . $addon . '-' . $dineOrTogo . '-' . $package_info . '-' . $print_to_kitchen;
    foreach ($cart_key as $key1 => $item1) {
        $string_from_variable .= '-' . $item1;
        $string_from_variable .= '-' . $cart_value[$key1];
    }

    if (strcmp($string_from_file, $string_from_variable) == 0)
        return 0;
    else {
        file_put_contents($compare_file, $string_from_variable);
    }

    $endTag = "</Orders>";

    date_default_timezone_set("America/Chicago");

    $file_content = str_replace($endTag, '', file_get_contents($filename, true));


    // delete last tag first
    // file_put_contents($filename, str_replace( $endTag ,'', file_get_contents($filename,true) ));

    $package_info = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $package_info);

    $time_return = time();

    // check duplicate time
    $readname = file_get_contents($filename);

    do {
        $pos = strpos($readname, (string)$time_return);

        if ($pos === false) {
            // false 
        } else {
            $time_return += rand(1, 20);
        }
    } while ($pos);

    //$table = is_numeric($table) ? intval($table): '' ; 
    if (strlen($addon) > 2)
        $table = "";

    $str = "\n<order time='" . ($time_return) . "' type='" . $type . "' user='" . $user . "' table='" . $table . "' alert='' delete_reason='' product='' addon='" . $addon . "' package='" . $dineOrTogo . "' package_info='" . ucwords(strtolower($package_info)) . "' print_to_kitchen='" . $print_to_kitchen . "' discount_type='' discount_price=''>\n";

    $count_nt = 0;

    foreach ($cart_key as $key => $item) {
        $split = explode(": ", $item);

        $note = explode($note_delimiter, $split[3]);
        if (count($note) < 2) {
            $note[1] = '';
        } else {
            $note[1] = str_replace("<br>", "----", $note[1]);
            $note[1] = (preg_replace('/[^A-Za-z0-9\-\,\$\.\:\s\(\)]/', '', $note[1]));
            $note[1] = str_replace("----", "<br>", $note[1]);
            $note[1] = htmlentities($note[1]);
        }

        if (is_array($hold_position_list) && in_array($count_nt, $hold_position_list)) {
            $hold = true;
        } else {
            $hold = false;
        }

        $str .= "\t<items quantity_paid='0' note='" . $note[1] . "' addon='0' hold='{$hold}' cooked=''>\n";

        $item_name = $split[1];

        $parts = explode("___", $note[0]);
        $color = $parts[0];
        $category = $parts[1];

        // XML PART
        // Please look carefully on the variable names. They are important for using addChild method.
        $str .= "\t\t<code>" . $split[0] . "</code>\n";

        // $name = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $item_name );
        $name = preg_replace('/[^A-Za-z0-9\$\.\-\s\(\)]/', '', $item_name);
        $str .= "\t\t<name>" . (strlen($name) > 2 ? ($name) : $split[0]) . "</name>\n";
        $str .= "\t\t<price>" . floatval($split[2]) . "</price>\n";
        $str .= "\t\t<color>" . $color . "</color>\n";
        $str .= "\t\t<category>" . $category . "</category>\n";
        $str .= "\t\t<quantity>" . $cart_value[$key] . "</quantity>\n";

        $str .= "\t</items>\n";

        $count_nt++;
    }

    $str .= "</order>\n" . $endTag;

    $file_content .= $str;

    // file_put_contents($filename, $str, FILE_APPEND | LOCK_EX);

    // $file_content2 = file_put_contents($filename, file_get_contents($filename,true) );

    if (isXml($file_content)) {
        // file_put_contents($filename, $file_content );

        // // save to backup
        // 
        // file_put_contents($backup_file, $file_content );

        //$backup_file = "./assets/xml/{$subdomain}temp_backup.xml";
        // save_backup( $file_content, $filename, $backup_file,  );
        $return_code = save_backup($file_content);

        if ($return_code == "redo")
            return $return_code;

        return $time_return;
    } else {
        return 0;
    }
}

function save_backup($content = "", $current = "", $backup = "", $temp_error = "")
{

    if (strlen($current) < 5 || strlen($backup) < 5 || strlen($temp_error) < 5) {

        $subdomain = getSubDomain();
        // for online
        if ($subdomain)
            $subdomain .= '/';

        $base_url = "./assets/xml/{$subdomain}";

        if (strlen($current) < 5) {
            $current = $base_url . "temp_xml.xml";
        }

        if (strlen($backup) < 5) {
            $backup = $base_url . "temp_backup.xml";
        }

        if (strlen($temp_error) < 5) {
            $temp_error = $base_url . "temp_error.xml";
        }
    }

    $time_out = 0;

    $last_order_file = "./assets/xml/{$subdomain}last_order.txt";

    // content is not xml
    if (!isXml($content)) {
        copy($backup, $current);
        file_put_contents($last_order_file, "");
        return "redo";
    }

    // write wrong in file
    $old_current_content = file_get_contents($current);
    $backup_content = file_get_contents($backup);

    if (strlen($backup_content) - strlen($old_current_content) > 10) {
        copy($backup, $current);
        file_put_contents($last_order_file, "");
        return "redo";
    }

    while (true) {

        file_put_contents($current, $content);
        $current_content = file_get_contents($current);

        if (isXml($current_content)) {

            // copy to backup file
            copy($current, $backup);

            break;
        } else {
            $time_out++;
        }

        if ($time_out == 3) {
            copy($backup, $current);
            break;
        }
    }
    return 1;
}

function replace_tag($content)
{
    $search_array = array(
        "<Orders> <order",
        "><order",
        "><items",
        "><code>",
        "><name>",
        "><price>",
        "><color>",
        "><category>",
        "><quantity>",
        "></items>",
        "></order>",
        "> <Orders>",
        "></Orders>"
    );

    $replace_array = array(
        "<Orders>\n\n<order",
        ">\n\n <order",
        ">\n\t <items",
        ">\n\t\t<code>",
        ">\n\t\t<name>",
        ">\n\t\t<price>",
        ">\n\t\t<color>",
        ">\n\t\t<category>",
        ">\n\t\t<quantity>",
        ">\n\t </items>",
        ">\n </order>",
        ">\n<Orders>",
        ">\n</Orders>"
    );

    $string = str_replace($search_array, $replace_array, $content);
    return $string;
}

function getSubDomain()
{

    if (strlen($_SERVER['SERVER_NAME']) > 3) {
        $url = $_SERVER['SERVER_NAME'];
    } else 	if (strlen($_SERVER['DOMAIN_NAME']) > 3) {
        $url = $_SERVER['DOMAIN_NAME'];
    } else 	if (strlen($_SERVER['HTTP_HOST']) > 3) {
        $url = $_SERVER['HTTP_HOST'];
    }

    $subdomain = $url;
    $subdomain = explode(".", $subdomain);
    $subdomain = $subdomain[0];

    if ($subdomain == '[::1]' || $subdomain == 'localhost')
        $subdomain = "";

    return $subdomain;
}

function createXmlObject(
    $cart_key,
    $cart_value,
    $user,
    $filename = "temp_xml.xml",
    $subdomain,
    $type = 'kitchen',
    $table = '',
    $addon = 0,
    $note_delimiter = "",
    $dineOrTogo = "",
    $package_info = "",
    $print_to_kitchen = "print",
    $hold_position_list
) {

    // compare this order with last one in file

    // check percent from dineOrTogo
    // split dineOrTogo by "_" and check if last part is number 
    $percent_part = 0;
    $dineOrTogo_parts = explode("_", $dineOrTogo);
    if (is_array($dineOrTogo_parts)) {
        $last_part = $dineOrTogo_parts[count($dineOrTogo_parts) - 1];
        if (is_numeric($last_part)) {
            // remove last part
            $percent_part = $last_part;
        }
    }

    // for online
    if ($subdomain)
        $subdomain .= '/';

    // for local
    $subdomain = '';

    $compare_file = "./assets/xml/{$subdomain}last_order.txt";

    $string_from_file = file_get_contents($compare_file);

    if ((intval($addon) < 1))
        $addon = "";

    $string_from_variable = $user . '-' . $table . '-' . $addon . '-' . $dineOrTogo . '-' . $package_info . '-' . $print_to_kitchen;
    foreach ($cart_key as $key1 => $item1) {
        $string_from_variable .= '-' . $item1;
        $string_from_variable .= '-' . $cart_value[$key1];
    }

    if (strcmp($string_from_file, $string_from_variable) == 0)
        return 0;
    else {
        file_put_contents($compare_file, $string_from_variable);
    }

    date_default_timezone_set("America/Chicago");

    $xml_root = simplexml_load_file($filename);

    $package_info = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $package_info);

    $time_return = time();

    // check duplicate time
    $readname = file_get_contents($filename);

    do {
        $pos = strpos($readname, (string)$time_return);

        if ($pos === false) {
            // false 
        } else {
            $time_return += rand(1, 20);
        }
    } while ($pos);

    //$table = is_numeric($table) ? intval($table): '' ; 
    if (strlen($addon) > 2)
        $table = "";

    $order_file = $xml_root->addChild("order");
    $order_file->addAttribute("time", $time_return);
    $order_file->addAttribute("type", $type);
    $order_file->addAttribute("user", $user);
    $order_file->addAttribute("table", $table);
    $order_file->addAttribute("alert", "");
    $order_file->addAttribute("delete_reason", "");
    $order_file->addAttribute("product", "");
    $order_file->addAttribute("addon", $addon);
    $order_file->addAttribute("package", $dineOrTogo);
    $order_file->addAttribute("package_info", ucwords(strtolower($package_info)));
    $order_file->addAttribute("print_to_kitchen", $print_to_kitchen);
    $order_file->addAttribute("discount_type", "");
    $order_file->addAttribute("discount_price", "");

    $count_nt = 0;

    foreach ($cart_key as $key => $item) {
        $split = explode(": ", $item);

        $note = explode($note_delimiter, $split[3]);
        if (count($note) < 2) {
            $note[1] = '';
        } else {
            $note[1] = str_replace("<br>", "----", $note[1]);
            $note[1] = (preg_replace('/[^A-Za-z0-9\-\,\$\.\:\s\(\)]/', '', $note[1]));
            $note[1] = str_replace("----", "<br>", $note[1]);
            $note[1] = htmlentities($note[1]);
        }

        if (is_array($hold_position_list) && in_array($count_nt, $hold_position_list)) {
            $hold = true;
        } else {
            $hold = false;
        }

        $sub_order = $order_file->addChild("items");
        $sub_order->addAttribute("quantity_paid", 0);
        $sub_order->addAttribute("note", $note[1]);
        $sub_order->addAttribute("addon", 0);
        $sub_order->addAttribute("hold", $hold);
        $sub_order->addAttribute("cooked", "");

        $item_name = $split[1];

        $parts = explode("___", $note[0]);
        $color = $parts[0];
        $category = $parts[1];
        $guest_number = (isset($parts[2])) ? $parts[2] : 0;

        $sub_order->addAttribute("guest", $guest_number);


        // XML PART
        // Please look carefully on the variable names. They are important for using addChild method.

        // $name = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $item_name );
        $name = preg_replace('/[^A-Za-z0-9\-\s\(\)]/', '', $item_name);
        $sub_order->addChild("code", $split[0]);
        $sub_order->addChild("name", (strlen($name) > 2 ? ($name) : $split[0]));

        //convert $split[2] string to float and time $percent_part if $percent_part > 0
        if ($percent_part > 0) {
            $price_value = floatval($split[2]);
            $price_value = $price_value * (1 + $percent_part / 100);
            $sub_order->addChild("price", round($price_value, 2));
        } else {
            $sub_order->addChild("price", floatval($split[2]));
        }

        // $sub_order->addChild("price", floatval($split[2]));
        $sub_order->addChild("color", $color);
        $sub_order->addChild("category", $category);
        $sub_order->addChild("quantity", $cart_value[$key]);

        $count_nt++;
    }

    // Use file_put_contents with LOCK_EX for thread safety
    $xml_content = $xml_root->asXML();
    $max_retries = 3;
    $retry_delay = 0.1; // 100ms

    for ($attempt = 1; $attempt <= $max_retries; $attempt++) {
        $check = file_put_contents($filename, $xml_content, LOCK_EX);

        if ($check !== false) {
            break; // Success
        }

        // If failed and not the last attempt, wait and retry
        if ($attempt < $max_retries) {
            usleep($retry_delay * 1000000); // Convert to microseconds
        }
    }

    if ($check === false) {
        error_log("Failed to write XML file after {$max_retries} attempts: {$filename}");
    }

    // $dom = new DOMDocument();
    // $dom->loadXML( $content );
    // $dom->formatOutput = true;
    // $formatted = $dom->saveXML();

    // $fp = fopen($filename, 'w+');
    // fwrite($fp, $formatted);
    // fclose($fp);

    //$backup_file = "./assets/xml/{$subdomain}temp_backup.xml";
    // save_backup( $file_content, $filename, $backup_file,  );
    // $return_code = save_backup( $xml_root->asXML($filename) );

    // if($return_code == "redo")
    // 	return $return_code;

    return $time_return;
}


function get_client_ip()
{
    $exec = exec("http://localhost"); //the "hostname" is a valid command in both windows and linux
    $hostname = trim($exec); //remove any spaces before and after
    return $ip = gethostbyname($hostname);
}

function create_price_file($filename = "")
{

    // $filename = '/assets/xml/'.$filename;

    $root = new SimpleXMLElement("<?xml version='1.0' encoding='utf-8'?><priceList />");
    // $root->addAttribute('newsPagePrefix', 'value goes here');
    if (strcmp($filename, 'dinner') == 0) {
        $filename = "price_dinner.xml";
        $content = file_get_contents('database_dinner.txt');
    } else {
        $filename = "price_lunch.xml";
        $content = file_get_contents('database.txt');
    }

    // $content = file_get_contents( 'database.txt' );

    $items = explode(';', $content);
    $i = 0;
    foreach ($items as $item) {
        $parts = explode(":", $item);
        if (strlen(trim($parts[0])) < 2) continue;

        $newItem = $root->addChild('item');
        $newItem->addAttribute('number', ++$i);
        $newItem->addAttribute('category', trim($parts[0]));
        $newItem->addAttribute('code', trim($parts[1]));
        $newItem->addAttribute('name', trim(ucwords(strtolower($parts[2]))));
        $newItem->addAttribute('price', trim($parts[3]));
        $newItem->addAttribute('color', trim($parts[4]));
    }

    //Header('Content-Type: text/xml; encoding=utf-8', true);
    $root->asXML($filename);

    // get format for price.xml
    $dom = new DOMDocument();
    $dom->loadXML(file_get_contents($filename));
    $dom->formatOutput = true;
    $formattedXML = $dom->saveXML();

    $fp = fopen($filename, 'w+');
    fwrite($fp, $formattedXML);
    fclose($fp);
}

function sendmail($subject = NULL, $message = NULL, $emailList = NULL)
{
    $CI = &get_instance();

    if (!$message || !$subject) return FALSE;

    //$sender_email = "contact@4star.com";
    $sender_name = '4 Stars Restaurant';
    $sender_email = "trungdinh.info@gmail.com";

    $CI->load->library('email');

    $config['protocol'] = 'mail';
    $config['mailtype'] = 'html';

    $CI->email->initialize($config);

    $CI->email->from($sender_email, $sender_name);
    $emailList = "trungdinh82@gmail.com";
    $CI->email->to($emailList);

    $CI->email->subject($subject);
    $CI->email->message($message);

    if (!$CI->email->send()) {
        echo 'There is problem happing for sending email. Sorry about this';
        exit;
    }
    print_r($CI->email->print_debugger());
}
