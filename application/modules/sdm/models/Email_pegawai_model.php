<?php

class Email_pegawai_model extends MY_Model {

	function __construct() {
		parent::__construct();
	}

	function get_email_pegawai($params=array()){
		$this->db = $this->load->database('dbemail',true);
		$this->db->select('*');
		$this->db->from('user_register');
		$this->db->where('mpg_kode', $params['mpg_kode']);
		$data = $this->db->get();
		return $data->row();
	}

	function reset_password_email_pegawai($dataPegawai=array()){
		$this->db = $this->load->database('dbemail',true);
		$this->db->trans_begin();
		$this->db->set("password","ENCRYPT('123456', CONCAT('$6$', SUBSTRING(SHA(RAND()), -16)))",FALSE);
		$this->db->where('email', $dataPegawai->username);
		$this->db->update('virtual_users');
		if($this->db->trans_status() === FALSE){
			$this->db->trans_rollback();
			return 0;
		}else{
			$this->db->trans_commit();
			$object = array(
				'email' => $dataPegawai->username,
				'user_reset' => $this->session->userdata('username')?$this->session->userdata('username'):'',
			);
			$this->db->insert('log_reset_email', $object);
			return 1;
		}
	}


	function update_email_db_live($dataPegawai = array()){
		$this->db = $this->load->database('default',true);
		$object = array(
			'MPG_EMAIL_INSTANSI' =>$dataPegawai['email']->username,
		);
		$this->db->where('MPG_KODE', $dataPegawai['mpg_kode']);
		$this->db->update('MST_PEGAWAI', $object);
	}




}
