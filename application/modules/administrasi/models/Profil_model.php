<?php

	class profil_model extends MY_Model{
		public function __construct() {
			parent::__construct();
		}
		
		public function getUserById($userId){
			$qry = $this->ora_call_procedure_cursor("VIEW_USER", array(
					":ptipe" => "byid",
					":pparam" => $userId,
					":pcursor" => "",
					));
			return $qry;
		}

		function updateNewPassword($userId, $password){
			if(!empty($userId) && !empty($password)){
				$this->db->set('mu_new_password', password_hash($password, PASSWORD_BCRYPT, array('cost' => 13)));
				$this->db->set('mu_lastupdate_password', 'current_date', FALSE);
				$this->db->where('mu_userid', $userId);
				$this->db->update('mst_user');
				return TRUE;
			}else{
				return FALSE;
			}
		}

		public function checkUserPassword($username,$password){
			$this->db->select('*');
			$this->db->from('mst_user');
			$this->db->where('mu_userid',$username);
			$this->db->where('mu_password',$password);
			$sql = $this->db->get()->result();
			return $sql;
		}
		
		public function updatePassword($userid,$password){
			$qry = $this->ora_call_procedure("SP_USER", array(
					":ptipe" => "editPassword",
					":puserid" => $userid,
					":pusername" => "",
					":ppassword" => $this->encrypt->sha1($password),
					":pPasswordNew" => password_hash($password, PASSWORD_BCRYPT, array('cost' => 13)),
					":pnamalengkap" => "",
					":pgroupid" => "",
					":pisaktif" => "",
					":pislogin" => "",
					":puserupdate" => "",
					":punitkode" => "",
					":pemail" => "",
					":ppegawai" => "",
					":pisresiden" => "",
					":retval" => ""
					));
			
			return $qry;
		}

		function saveKodeVerifikasi($data,$kodeVerifikasi,$logdata){

			$this->db = $this->load->database('sendTelegram', TRUE);

			$this->db->_protect_identifiers = false;

			$nomerTujuan = !empty($data['MPG_HP'])?$data['MPG_HP']:'';
			$user = !empty($data['MPG_KODE'])?$data['MPG_KODE']:'';
			$datalog = serialize($logdata);

			$this->db->set("user",$user,true);
			$this->db->set("no",$nomerTujuan,true);
			$this->db->set("kode",$kodeVerifikasi,true);
			$this->db->set("datalog",$datalog,true);

			$this->db->set("expired","DATE_ADD(NOW(), INTERVAL 2 MINUTE)",false);
			$result = $this->db->insert("kode_verifikasi");
		}


		function veriflogin($data,$kodeVerifikasi){
			$this->db = $this->load->database('sendTelegram', TRUE);
			$this->db->_protect_identifiers = false;
			$user = !empty($data['MPG_KODE'])?$data['MPG_KODE']:'';
			$this->db->where("user",$user, TRUE);
			$this->db->order_by("expired","DESC");
			$this->db->limit(1);
			$data =$this->db->get("kode_verifikasi");
			$checkode = $data->row();
			$waktusekarang = date("Y-m-d H:i:s");
			if($waktusekarang > $checkode->expired){
				return 0;
			}else{
				if($kodeVerifikasi == $checkode->kode){
					return 1;
				}else{
					return 0;
				}  
			}
		}
}

?>