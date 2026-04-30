<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Map_user_referensi_model extends MY_Model {

	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = false;
	}
	
	function simpanUserJenisPersediaan($data, $upd_userid){
		$this->db->trans_begin();
		$userid = $this->session->userdata('userid') ;
		$old_identifier = $this->db->_protect_identifiers;
		$this->db->_protect_identifiers = true;
		$ret = array(
			'status' => 0,
			'msg' => ''
		);
		
		try {
			$update = array();
			foreach ($data as $val) {
				if($val['kode_referensi']) {
					if(trim($val['id_map']) == '' || !$val['id_map']) {
						$val['id_map'] = $this->ora_get_sequence('SC_MAP_USER_JENIS_PERSEDIAAN');
					}
					$update[] = array(
						'MUJP_ID' => $val['id_map'],
						'MST_USER_MU_ID' => $val['userid'] ? $val['userid'] : $upd_userid,
						'REF_JNS_TRPERS_RJTP_KODE' => $val['kode_referensi'],
						'MUJP_ISAKTIF' => $val['is_aktif'] == 'true' ? 1 : 0,
						'MUJP_USERUPDATE' => $userid,
					);
				}
			}
			
			$this->db->delete('MAP_USER_JENIS_PERSEDIAAN', array('MST_USER_MU_ID' => $upd_userid));
			
			$this->db->insert_batch('MAP_USER_JENIS_PERSEDIAAN', $update);
			
			$this->db->set('MUJP_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->where("MST_USER_MU_ID", $upd_userid, FALSE);
			$this->db->update("MAP_USER_JENIS_PERSEDIAAN");
			
			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$ret = array(
					'status' => 1,
					'msg' => 'Data berhasil disimpan'
				);
			} else {
				$this->db->trans_rollback();
				$ret['msg'] = 'Gagal menyimpan data. Hubungi Administrator!';
			}
		}
		catch(Exception $e) {
			$this->db->trans_rollback();
			$ret['msg'] = $e->getMessage();
		}
		$this->db->_protect_identifiers = $old_identifier;
		return $ret;
	}

}

/* End of file Map_user_referensi_model.php */
/* Location: ./models/Map_user_referensi_model.php */