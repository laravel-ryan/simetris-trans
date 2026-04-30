<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Email_pegawai extends MY_Controller {

	public function __construct() {
		parent::__construct();
		
		$this->menu['top_menu'] = TRUE;
		$model = array('sdm/email_pegawai_model');
		$this->load->model($model);
	}

	public function index() {
		
	}

	public function x()
	{
		
		if($this->input->post('reset')){
			$mpg_kode = base64_decode(base64_decode($this->uri->segment(4)));
			if(is_numeric($mpg_kode)){
				$filter = array('mpg_kode' => base64_decode(base64_decode($this->uri->segment(4))));
				$data['dataEmail'] = $this->email_pegawai_model->get_email_pegawai($filter);
				$update = $this->email_pegawai_model->reset_password_email_pegawai($data['dataEmail']);
				if($update){
					$filter['email']=$data['dataEmail'];
					$this->email_pegawai_model->update_email_db_live($filter);
					$data['afterreset']=1;
				}
				
			}

		}else if($this->uri->segment(4)){
			$mpg_kode = base64_decode(base64_decode($this->uri->segment(4)));
			if(is_numeric($mpg_kode)){
				$filter = array('mpg_kode' => base64_decode(base64_decode($this->uri->segment(4))));
				$data['dataEmail'] = $this->email_pegawai_model->get_email_pegawai($filter);
				
			}

		}

		$this->load->view('popup_reset_email', $data, FALSE);


	}


}

