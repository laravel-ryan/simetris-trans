<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Icd_10_code_model extends MY_Model {

	public $variable;

	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = false;
		
	}

	public function getDataBy($q) {
		if (!$q) {
			$this->db->limit(101);
		}
		$q = strtolower($q);
		$this->db->select('MICD10_KODE', FALSE);
		$this->db->select('MICD10_PENYAKIT', FALSE);
		$this->db->select('DBMS_LOB.substr(MICD10_DES, 4000) AS MICD10_DES', FALSE);
		$this->db->select('MICD10_INACBGS_KODE', FALSE);
		$this->db->select('MICD10_INACBGS_KODE_5', FALSE);
		$this->db->from('MST_ICD10CODE');
		if ($q) {
			$this->db->where("LOWER(MICD10_KODE) LIKE '$q%'",null,false);
			$this->db->or_where("LOWER(MICD10_PENYAKIT) LIKE '$q%'",null,false);
		}
		$this->db->order_by('LOWER(MICD10_KODE)', 'asc');

		$data = $this->db->get();
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

	public function simpan($inputs) {
		try {
			$this->db->trans_begin();
			$userid = $this->session->userdata('userid') ;
			$data = $inputs['updatedata'];
			if (!empty($data)) {
				foreach ($data as $key => $value) {
					if ($value) {
						$this->db->set('MICD10_DES', $value['micd10_des'], true);
						$this->db->set('MICD10_INACBGS_KODE', strtoupper($value['micd10_inacbgs_kode']), true);
						$this->db->set('MICD10_INACBGS_KODE_5', strtoupper($value['micd10_inacbgs_kode_5']), true);
						$this->db->where('MICD10_KODE',$value['micd10_kode']);
						$this->db->update('MST_ICD10CODE');
					}
				}
				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$res['status'] = 1;
					$res['msg'] = 'Berhasil mengupdate data.';
				} else {
					$this->db->trans_rollback();
					$res['status'] = 0;
					$res['msg'] = 'Gagal mengupdate data!';
				}
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = 'Error mengupdate data!';
		}
		return $res;
	}

}

/* End of file status_kunj_pasien_model.php */
/* Location: ./application/models/status_kunj_pasien_model.php */