<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Mst_tempat_cooler_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function get_master_penyimpanan($kode_alat = NULL) {
		$clause = "";
		if (!empty($kode_alat)) {
			$clause = " where mtcbrs.mtcbrs_kode = '$kode_alat' ";
		}
		$query = $this->db->query("
			select
				mtcbrs.mtcbrs_kode \"alat_kode\",
				mtcbrs.mtcbrs_nama \"alat\",
				mtcbrs.mtcbrs_label \"label\",
				mtcbrs.mtcbrs_jml_rak::integer \"jumlah_rak\",
				mtcbrs.mtcbrs_nama_ruang \"ruangan\",
				mtcbrs.mtcbrs_no_inventaris \"no_inventaris\",
				mtcbrs.mtcbrs_peruntukan \"peruntukan_kode\",
				case when mtcbrs.mtcbrs_peruntukan = '0' then 'lain'
					when mtcbrs.mtcbrs_peruntukan = '1' then 'farmasi'
					when mtcbrs.mtcbrs_peruntukan = '2' then 'uptd'
					when mtcbrs.mtcbrs_peruntukan = '3' then 'lab'
					when mtcbrs.mtcbrs_peruntukan = '4' then 'pa'
					end \"peruntukan_radio\",
				case when mtcbrs.mtcbrs_peruntukan = '0' then 'Lain'
					when mtcbrs.mtcbrs_peruntukan = '1' then 'Farmasi'
					when mtcbrs.mtcbrs_peruntukan = '2' then 'Uptd'
					when mtcbrs.mtcbrs_peruntukan = '3' then 'Lab'
					when mtcbrs.mtcbrs_peruntukan = '4' then 'Pa'
					end \"peruntukan\",
				mtcbrs.mtcbrs_isaktif \"status_kode\",
				case when mtcbrs.mtcbrs_isaktif = '1' then 'Aktif' else 'Nonaktif' end \"status\"
			from mst_tempat_cooler_barang_rs mtcbrs
			$clause
			order by nullif(mtcbrs.mtcbrs_kode, '')::integer
		");
		if (!empty($kode_alat)) {
			$result = $query->row_array();
			return $result;
		} else {
			$result = $query->result_array();
			return $result;
		}
	}
	public function simpan_master_penyimpanan($param) {
		if (empty($param['nama'])) {
			return FALSE;
		}
		if (empty($param['label'])) {
			return FALSE;
		}
		if (empty($param['ruangan'])) {
			return FALSE;
		}
		$this->db->trans_start();
		$this->db->set('mtcbrs_nama', $param['nama']);
		$this->db->set('mtcbrs_label', $param['label']);
		$this->db->set('mtcbrs_nama_ruang', $param['ruangan']);
		if (isset($param['is_aktif'])) {
			$this->db->set('mtcbrs_isaktif', '1');
		} else {
			$this->db->set('mtcbrs_isaktif', '0');
		}
		$this->db->set('mtcbrs_no_inventaris', $param['no_inventaris']);
		if (!empty($param['peruntukan'])) {
			$peruntukan = '';
			if ($param['peruntukan'] == 'lain') {
				$peruntukan = '0';
			} else if ($param['peruntukan'] == 'farmasi') {
				$peruntukan = '1';
			} else if ($param['peruntukan'] == 'uptd') {
				$peruntukan = '2';
			} else if ($param['peruntukan'] == 'lab') {
				$peruntukan = '3';
			} else if ($param['peruntukan'] == 'pa') {
				$peruntukan = '4';
			}
			$this->db->set('mtcbrs_peruntukan', $peruntukan);
		}
		$this->db->set('mtcbrs_jml_rak', (int)$param['jumlah_rak']);
		$this->db->set('mtcbrs_lastupdate', 'current_timestamp', FALSE);
		$this->db->set('mtcbrs_userupdate', $this->session->userdata('userid'), FALSE);
		if (empty($param['kode'])) {
			$next_mtcbrs_kode = $this->ora_get_sequence('sc_mst_tempat_cooler_barang_rs');
			$this->db->set('mtcbrs_kode', $next_mtcbrs_kode);
			$this->db->set('mtcbrs_insertdate', 'current_timestamp', FALSE);
			$this->db->set('mtcbrs_userinsert', $this->session->userdata('userid'), FALSE);
			$this->db->insert('mst_tempat_cooler_barang_rs');
		} else {
			$this->db->where('mtcbrs_kode', $param['kode']);
			$this->db->update('mst_tempat_cooler_barang_rs');
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
}