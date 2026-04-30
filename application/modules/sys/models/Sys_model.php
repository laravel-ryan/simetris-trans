<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sys_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	public function saveToSysLog($params=array()) {
		$this->db->set('LGS_ID', 'SEC_SYSLOG.NEXTVAL', FALSE);
		$this->db->set('LGS_AKSI', $params['aksi'], TRUE);
		$this->db->set('LGS_DATA', json_encode($params['data']), TRUE);
		$this->db->set('LGS_USERNAME', $params['user'], TRUE);
		$this->db->set('LGS_MODUL', $params['modul'], TRUE);
		$this->db->set('LGS_APLIKASI', $params['aplikasi'], TRUE);
		$this->db->set('LGS_IPADDRESS', $params['ipaddress'], TRUE);
		$this->db->set('LGS_ISSUKSES', $params['issukses'], TRUE);
		$this->db->set('LGS_TIME', 'SYSDATE', FALSE);
		// $this->db->insert('SYS_LOG');
	}

	public function saveWSLogToDb($params=array()) {
		if (!empty($params['tipe_request'])) {
			$this->db = $this->load->database('dblog', true);
			$tlwss_id = $this->ora_get_sequence('SC_TRANS_LOG_WS_SISTEM');

			if (empty($params['response'])) {
				$params['response'] = '';
			}
			$this->db->set('TLWSS_ID', $tlwss_id);
			$this->db->set('TLWSS_TANGGAL','SYSDATE',FALSE);
			$this->db->set('TLWSS_LASTUPDATE','SYSDATE',FALSE);
			$this->db->set('TLWSS_TIPE_REQUEST',$params['tipe_request']);
			$this->db->set('TLWSS_URL',$params['url']);
			$this->db->set('TLWSS_FUNGSI_SERVER',$params['fungsi_server']);
			$this->db->set('TLWSS_FUNGSI_CLIENT',$params['fungsi_client']);
			$this->db->set('TLWSS_PARAMETER_KIRIM',substr($params['parameter_kirim'],0,3999));
			$this->db->set('TLWSS_RESPONSE',substr($params['response'],0,3999));
			if(!empty($params['is_save_clob']) && $params['is_save_clob'] == 1){
				$content = str_replace("'", "''", $params['response']);
				$chunked_content = str_split($content,3999);
				$processed_chunked_content = "to_clob('".implode("')||to_clob('", $chunked_content)."')";
				$this->db->set('TLWSS_RESPONSE_CLOB',$processed_chunked_content,FALSE);
			}
			$this->db->set('TLWSS_USERUPDATE',$params['user']);
			if (!empty($params['tipe_ws'])) {
				$this->db->set('TIPE_WS',$params['tipe_ws'], TRUE);
			}
			if (!empty($params['no_reg'])) {
				$this->db->set('TLWSS_NOREG',$params['no_reg'], TRUE);
			}
			if (!empty($params['waktu'])) {
				$this->db->set('TLWSS_JAM_PELAYANAN', "TO_DATE('" . date('d-m-Y H:i:s',$params['waktu']/1000) . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			}
			$paramData = json_decode($params['parameter_kirim'], true);
			if ($paramData && is_array($paramData)) {
				if (!empty($paramData['kodebooking'])) {
					$this->db->set('TLWSS_KODE_BOOKING',$paramData['kodebooking'], TRUE);
				}
				if (!empty($paramData['taskid'])) {
					$this->db->set('TLWSS_TASK_ID',$paramData['taskid'], TRUE);
				}
			}
			$query = $this->db->insert('TRANS_LOG_WS_SISTEM');
			
			$this->db = $this->load->database('default', true);
		}
	}
}

/* End of file sys_model.php */
/* Location: ./models/sys_model.php */