<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kitchen extends MY_Controller
{

    function __construct()
    {
        parent::__construct();

        $this->data['title_page'] = 'Kitchen Page';
    }

    public function index($name = '')
    {
        switch ($this->input->post("type")) {
            case "speech":
                $this->loadingkitchen("speech");
                exit;
                break;
        }

        // loading list of 

        $array_speech_list = array();
        $file_name = "price_dinner.xml";
        $root = $this->openXml($this->data['xml_path'] . $file_name);

        foreach ($root->children() as $item) {
            if (strlen(strval($item['speech_text'])) > 2) {
                $array_speech_list[] = array("code" => strval($item['code']), "speech" => strval($item['speech_text']), "lang" => strval($item['speech_lang']));
            }
        }

        $this->data['speech_list'] = json_encode($array_speech_list);

        // name is new load kitchen_new.php, ele load kitchen
        // echo $name;
        $this->data['regular_kitchen'] = true;

        if ($name == 'old') {
            $this->data['regular_kitchen'] = false;
            // $this->_display('kitchen_old');
        } else {
        }
        $this->_display('kitchen');
    }

    public function drink()
    {
        $this->_display('kitchen_drink');
    }

    public function loadingkitchen($type)
    {
        $words = $this->input->post("words");
        $lang = $this->input->post("lang");
        switch ($type) {
            case "speech":
                // Name of the MP3 file generated using the MD5 hash
                $words = urlencode($words);

                $file  = md5($words);

                // Save the MP3 file in this folder with the .mp3 extension
                $file = "assets/audio/" . $file . ".mp3";

                // If the MP3 file exists, do not create a new request
                if (!file_exists($file)) {
                    $mp3 = file_get_contents('http://translate.google.com/translate_tts?q=' . $words . "&ie=UTF-8&tl=" . $lang . "&client=tw-ob");
                    file_put_contents($file, $mp3);
                }

                echo base_url() . $file;
                break;
        }
    }

    public function passby($key = '') {}
}
