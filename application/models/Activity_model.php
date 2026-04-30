<?php
class Activity_model extends MY_Model {
	//put your code here
	function __construct() {
		parent::__construct();
	}
	
	function add_activity($params) {
		$qry = $this->ora_call_procedure('add_activity', $params);
		return $qry;
	}

	public function get_modul_id_by_url($url) {
		$this->db->select('mm_modulid, mm_isallow_online');
		$this->db->where('mm_action', $url, true);
		$data = $this->db->get('mst_modul');
		if ($data->num_rows() > 0) {
			$modul = $data->row(0);
			return $modul;
		}
		else {
			return null;
		}
	}

	public function get_modul_id_url_all($group_id = null) {
		// OPTIMIZED: Only load modules that user has access to
		// Uses SAME privilege logic as menu rendering (mst_modul -> mst_privileges -> trans_action)
		if ($group_id !== null) {
			$sql = "
				SELECT DISTINCT
					mm.mm_modulid,
					mm.mm_isallow_online,
					mm.mm_action,
					mm.mm_nama
				FROM mst_modul mm
				LEFT JOIN mst_privileges mp ON mp.mst_modul_mm_id = mm.mm_modulid
				LEFT JOIN trans_action ta ON ta.mst_privileges_mp_id = mp.mp_id
				WHERE mm.mm_action IS NOT NULL
				  AND mm.mm_isaktif = '1'
				  AND ta.mst_group_mg_id = ?
				ORDER BY mm.mm_modulid
			";
			$data = $this->db->query($sql, array($group_id));
		} else {
			// Fallback: load all modules (legacy behavior)
			$this->db->select('mm_modulid, mm_isallow_online, mm_action, mm_nama');
			$this->db->where('mm_action is not null', null, true);
			$data = $this->db->get('mst_modul');
		}

		if ($data->num_rows() > 0) {
			$modul = $data->result();
			return $modul;
		}
		else {
			return null;
		}
	}
}

?>
