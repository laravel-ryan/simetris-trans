<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Set_printer_unit_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}

	public function getAllPrinterUnit() {
		$this->db->select('SPU.*', FALSE);
		$this->db->select('MUI.MINS_NAMA', FALSE);
		$this->db->select('MU.MSU_NAMA', FALSE);
		$this->db->select('RP.RPRINT_NAMA', FALSE);
		$this->db->select('RCD.RCDOK_NAMA', FALSE);
		$this->db->from("SET_PRINTER_UNIT SPU");
		$this->db->join("REF_PRINTER RP", "RP.RPRINT_KODE = SPU.REF_PRINTER_RPRINT_KODE", "inner");
		$this->db->join("REF_CETAK_DOK RCD", "RCD.RCDOK_KODE = SPU.REF_CTK_DOK_RCDOK_KODE", "inner");
		$this->db->join("MST_UNIT_INSTALASI MUI", "MUI.MINS_KODE = SPU.MST_UNIT_INSTALASI_MINS_KODE", "left");
		$this->db->join("MST_UNIT MU", "MU.MSU_KODE = SPU.MST_UNIT_MSU_KODE", "left");
		$this->db->order_by('TRIM(MUI.MINS_NAMA)', 'asc');
		$this->db->order_by('TRIM(MU.MSU_NAMA)', 'asc');

		$res = $this->db->get();

		if ($res->num_rows() > 0) {
			return $res->result();
		}
		else {
			return NULL;
		}
	}

	public function simpanPrinterUnit($data, $edited = array(), $deleted = array()) {
		$this->db->trans_begin();
		$userid = $this->session->userdata('userid') ;
		$res = array();

		try {
			if ($data) {
				foreach ($data as $key => $val) {
					list($mins_kode) = explode(' ~ ', $val['UNIT_INSTALASI']);
					list($mui_kode) = explode(' ~ ', $val['UNIT_SATKER']);
					list($rprint_kode) = explode(' ~ ', $val['PRINTER']);
					list($rcdok_kode) = explode(' ~ ', $val['DOKUMEN']);
					if( (!empty($mins_kode) || !empty($mui_kode))
					  && !empty($rprint_kode)
					  && !empty($rcdok_kode)
					  ) {
						$exist = $this->db->where('SPU_KODE',$val['SPU_KODE'])->get('SET_PRINTER_UNIT');
						$this->db->set('MST_UNIT_INSTALASI_MINS_KODE', $mins_kode); 
						$this->db->set('MST_UNIT_MSU_KODE', $mui_kode); 
						$this->db->set('REF_PRINTER_RPRINT_KODE', $rprint_kode); 
						$this->db->set('REF_CTK_DOK_RCDOK_KODE', $rcdok_kode); 
						$this->db->set('SPU_ISAKTIF', $val['SPU_ISAKTIF']); 
						$this->db->set('SPU_LASTUPDATE', 'sysdate', false); 
						$this->db->set('SPU_USERUPDATE', $userid, false); 
						if ($exist->num_rows() == 0) {
							// insert
							$this->db->set('SPU_KODE', $this->ora_get_sequence('SC_SET_PRINTER_UNIT')); 
							$this->db->insert('SET_PRINTER_UNIT');
						} else if (is_array($edited) && in_array($val['SPU_KODE'], $edited)) {
							// update
							$this->db->where('SPU_KODE', $val['SPU_KODE']);
							$this->db->update('SET_PRINTER_UNIT');
						}
						$this->db->_reset_select();
					}
				}
			} 
			if(is_array($deleted) && count($deleted) > 0) {
				foreach ($deleted as $del_kode) {
					$this->db->where('SPU_KODE', $del_kode);
					$this->db->delete('SET_PRINTER_UNIT');
				}
			}

			if ($this->db->trans_status() === TRUE) {
				$this->db->trans_commit();
				$res['status'] = 1;
				$res['msg'] = 'Berhasil menyimpan data.';
			} else {
				$this->db->trans_rollback();
				$res['status'] = 0;
				$res['msg'] = 'Gagal menyimpan data!'."\n".$e->getMessage();
			}

		}
		catch(Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = 'Gagal menyimpan data!'."\n".$e->getMessage();
		}
		return $res;
	}

}

/* End of file set_printer_unit_model.php */
/* Location: ./models/set_printer_unit_model.php */