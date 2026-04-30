<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Mst_instansi_luar_uptd_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}
	public function get_negara() {
		$query = $this->db->query("
			select
				rne.rne_kode \"kode\",
				rne.rne_nama \"nama\"
			from ref_negara rne
			where rne.rne_isaktif = '1'
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_provinsi($kode_negara) {
		$query = $this->db->query("
			select
				rpr.rpr_kode \"kode\",
				rpr.rpr_nama \"nama\"
			from ref_propinsi rpr
			where rpr.rpr_isaktif = '1'
				and rpr.ref_negara_rne_kode = '$kode_negara'
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_kabupaten_kota($kode_provinsi) {
		$query = $this->db->query("
			select
				rko.rko_kode \"kode\",
				rko.rko_nama \"nama\"
			from ref_kotakab rko
			where rko.rko_isaktif = '1'
				and rko.ref_propinsi_rpr_kode = '$kode_provinsi'
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_instansi_luar($kode_instansi = NULL) {
		$clause = "";
		if (!empty($kode_instansi)) {
			$clause = " AND MIL.MIL_KODE = '$kode_instansi' ";
		}
		$query = $this->db->query("
			select
				mil.mil_kode \"kode\",
				mil.mil_nama \"nama\",
				mil.mil_alamat \"alamat\",
				mil.mil_alamat_surat \"alamat_surat\",
				mil.mil_kodepos \"kode_pos\",
				mil.mil_notelp \"no_telepon\",
				mil.mil_fax \"fax\",
				mil.mil_nonpwp \"no_npwp\",
				mil.ref_negara_rne_kode \"negara_kode\",
				rne.rne_nama \"negara\",
				mil.ref_propinsi_rpr_kode \"provinsi_kode\",
				rpr.rpr_nama \"provinsi\",
				mil.ref_kotakab_rko_kode \"kabupaten_kota_kode\",
				rko.rko_nama \"kabupaten_kota\",
				mil.mil_cp \"cp\",
				mil.mil_jenis_instansi \"jenis_kode\",
				case when mil.mil_jenis_instansi = '1' then 'pemerintah'
					when mil.mil_jenis_instansi = '2' then 'nonpemerintah'
					end \"jenis_radio\",
				case when mil.mil_jenis_instansi = '1' then 'Instansi Pemerintah'
					when mil.mil_jenis_instansi = '2' then 'Instansi Non Pemerintah'
					end \"jenis\",
				mil.mil_isaktif \"status_kode\",
				case when mil.mil_isaktif = '1' then 'Aktif'
					else 'Nonaktif'
					end \"status\"
			from mst_instansi_luar mil
			left join ref_negara rne on rne.rne_kode = mil.ref_negara_rne_kode 
			left join ref_propinsi rpr on rpr.rpr_kode = mil.ref_propinsi_rpr_kode
			left join ref_kotakab rko on rko.rko_kode = mil.ref_kotakab_rko_kode
			where mil.mst_application_ma_id = '31'
				$clause
		");
		if (!empty($kode_instansi)) {
			$result = $query->row_array();
			return $result;
		} else {
			$result = $query->result_array();
			return $result;
		}
	}
	public function simpan_instansi_luar($param) {
		if (empty($param['nama'])) {
			return FALSE;
		}
		$param['negara'] = ($param['negara'] === '') ? NULL : $param['negara'];
		$param['provinsi'] = ($param['provinsi'] === '') ? NULL : $param['provinsi'];
		$param['kabupaten_kota'] = ($param['kabupaten_kota'] === '') ? NULL : $param['kabupaten_kota'];
		$this->db->trans_start();
		$this->db->set('mst_application_ma_id', '31');
		$this->db->set('mil_nama', $param['nama']);
		$this->db->set('mil_alamat', $param['alamat']);
		$this->db->set('mil_alamat_surat', $param['alamat_surat']);
		$this->db->set('mil_kodepos', $param['kode_pos']);
		$this->db->set('mil_notelp', $param['no_telepon']);
		$this->db->set('mil_fax', $param['fax']);
		$this->db->set('mil_nonpwp', $param['no_npwp']);
		$this->db->set('ref_negara_rne_kode', $param['negara']);
		$this->db->set('ref_propinsi_rpr_kode', $param['provinsi']);
		$this->db->set('ref_kotakab_rko_kode', $param['kabupaten_kota']);
		$this->db->set('mil_cp', $param['cp']);
		if (!empty($param['jenis'])) {
			$jenis = '';
			if ($param['jenis'] == 'pemerintah') {
				$jenis = '1';
			} else if ($param['jenis'] == 'nonpemerintah') {
				$jenis = '2';
			}
			$this->db->set('mil_jenis_instansi', $jenis);
		}
		if (isset($param['is_aktif'])) {
			$this->db->set('mil_isaktif', '1');
		} else {
			$this->db->set('mil_isaktif', '0');
		}
		if (empty($param['kode'])) {
			$next_mil_kode = $this->ora_get_sequence('sc_mst_instansi_luar');
			$this->db->set('mil_kode', $next_mil_kode);
			$this->db->insert('mst_instansi_luar');
		} else {
			$this->db->where('mil_kode', $param['kode']);
			$this->db->update('mst_instansi_luar');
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