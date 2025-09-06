<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Upload extends MY_Controller {

	function Upload()
	{
		parent::MY_Controller();
        	
		$this->data['title_page'] = 'Upload Page';
		$this->load->helper(array('form'));
	}
	 
	public function index()
    {
        $this->load->view('upload_form_view', array('error' => ' ' ));
    }
	
    public function file_upload()
    {
        $config['upload_path'] = $this->data['data_path'];
		$config['allowed_types'] = 'gif|jpg|png|zip|rar';
        $config['max_size']    = '100';
        $this->load->library('upload', $config);
        if ( ! $this->upload->do_upload())
        {
            $error = array('error' => $this->upload->display_errors());
            $this->load->view('upload_form_view', $error);
        }
        else
        {
            $data = array('upload_data' => $this->upload->data());
            $zip = new ZipArchive;
            $file = $data['upload_data']['full_path'];
            chmod($file,0777);
            if ($zip->open($file) === TRUE) {
                    $zip->extractTo( $this->data['data_path'] );
                    $zip->close();
                    echo 'ok';
            } else {
                    echo 'failed';
            }
            $this->load->view('upload_success_view', $data);
        }
    }
}
