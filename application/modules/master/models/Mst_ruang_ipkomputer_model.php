<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_ruang_ipkomputer_model extends MY_Model {
	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = true;
	}

	public function getLoad_RuanganBy($q) {
		$this->db->select("MSR_KODE", false);
		$this->db->select("MSR_NAMA", false);
		$this->db->select("MST_UNIT_INSTALASI_MINS_KODE", false);
		$this->db->select("MSR_ISAKTIF", false);
		$this->db->from('MST_RUANG');
		$this->db->where('MSR_ISAKTIF', '1', true);
		$this->db->where("(LOWER(MSR_NAMA) LIKE '%".strtolower($q)."%' OR LOWER(MSR_KODE) LIKE '%".strtolower($q)."%')", null, false);
		$this->db->order_by('MSR_NAMA', 'asc');

		$data = $this->db->get();
		
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function getIPKomputer($mpro_kode) {
		$this->db->select("MSR_NAMA", false);
		$this->db->select("MSR_KODE", false);
		$this->db->select("MSR_IP_KOMPUTER_EPRENS", false);
		$this->db->from('MST_RUANG');
		$this->db->where('MSR_KODE', $mpro_kode, true);
		$this->db->limit(1);

		$data = $this->db->get();
		
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function simpan($id, $data) {
		$query = "UPDATE MST_RUANG SET MSR_IP_KOMPUTER_EPRENS = '".$data."'
		WHERE MSR_KODE =  '".$id."'";
		$data = $this->db->query($query);
		return $data;
	}
	// end ip runagan

}
