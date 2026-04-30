<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Mst_kantong_darah_model extends MY_Model {
	public function __construct() {
		parent::__construct();
		//$this->db = $this->load->database('uptd', TRUE);
	}
    public function cek_password($password) {
        if (empty($password)) {
            return FALSE;
        }
        $userid = $this->session->userdata('userid');
        $sha1 = sha1($password);
        $query = $this->db->query("
            select mu.mu_password
            from mst_user mu
            where mu.mu_userid = $userid
                and mu.mu_isaktif = '1'
                and mu.mu_password = '$sha1'
        ");
        $result = $query->row_array();
        if (!empty($result)) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
	public function get_jenis_kantong() {
		$query = $this->db->query("
				select
					rjku.rjku_kode \"kode\",
					rjku.rjku_nama \"nama\"
				from ref_jenis_kantong_uptd rjku
				where rjku.rjku_isaktif = '1'
				order by rjku.rjku_isdefault desc, rjku.rjku_kode
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_antikoagulan() {
		$query = $this->db->query("
			select
				rald.rald_kode \"kode\",
				rald.rald_nama \"nama\"
			from ref_antikogulan_labu_darah rald
			where rald.rald_isaktif = '1'
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_barang($key) {
		if (empty($key)) {
			return NULL;
		}
		$query = $this->db->query("
			select
				mb.mb_kode \"id\",
				mb.mb_kode || ' - ' || trim(mb.mb_nama) \"text\"
			from mst_barang mb
			where mb.mb_isaktif = '1'
				and (lower(mb.mb_nama) like lower('%$key%') or lower(mb.mb_nama) like lower('%$key%'))
			order by trim(mb.mb_nama)
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_pabrikan($key) {
		if (empty($key)) {
			return NULL;
		}
		$query = $this->db->query("
			select
				mpbrk.mpbrk_kode \"id\",
				mpbrk.mpbrk_kode || ' - ' || mpbrk.mpbrk_nama \"text\"
			from mst_pabrik mpbrk
			where mpbrk.mpbrk_isaktif = '1'
				and (lower(mpbrk.mpbrk_kode) like lower('%$key%') or lower(mpbrk.mpbrk_nama) like lower('%$key%'))
			order by mpbrk.mpbrk_nama
		");
		$result = $query->result_array();
		return $result;
	}
	public function get_master_merk_kantong_darah($param) {
		$clause = "";
		if (!empty($param['merk_kode'])) {
			$merk_kode = $param['merk_kode'];
			$clause = " AND mkld.mkld_kode = '$merk_kode' ";
		}
		$query = $this->db->query("
			select
				mkld.mkld_kode as \"merk_kode\",
				mkld.mkld_nama_barang as \"merk\",
				mkld.mst_barang_mb_kode as \"barang_kode\",
				mb.mb_nama as \"barang\",
				mkld.mst_pabrik_mpbrk_kode as \"pabrikan_kode\",
				mpbrk.mpbrk_nama as \"pabrikan\",
				mkld.ref_antikog_labu_darah_rald_kd as \"antikoagulan_kode\",
				rald.rald_nama as \"antikoagulan\",
				mkld.mkld_no_ce as \"no_ce\",
				mkld.mkld_no_reg_akl as \"no_reg_akl\",
				mkld.mkld_volume as \"kapasitas_volume\",
				mkld.ref_jns_kant_uptd_rjku_kode as \"jenis_kantong_kode\",
				rjku.rjku_nama as \"jenis_kantong\",
				mkld.mkld_berat_komp_sel_drh_merah as \"berat_sel_darah_merah\",
				mkld.mkld_berat_komp_trombosit as \"berat_trombosit\",
				mkld.mkld_berat_komp_plasma as \"berat_plasma\",
				mkld.mkld_is_aktif as \"status_aktif_kode\",
				case when trim(mkld.mkld_is_aktif) = '1' then 'Aktif'
					else 'Nonaktif' end as \"status_aktif\"
			from mst_kantong_labu_darah mkld
			left join mst_barang mb on mb.mb_kode = mkld.mst_barang_mb_kode
			left join mst_pabrik mpbrk on mpbrk.mpbrk_kode = mkld.mst_pabrik_mpbrk_kode
			join ref_antikogulan_labu_darah rald on rald.rald_kode = mkld.ref_antikog_labu_darah_rald_kd
			left join ref_jenis_kantong_uptd rjku on rjku.rjku_kode = mkld.ref_jns_kant_uptd_rjku_kode
			where trim(coalesce(mkld.mkld_is_batal, '0')) != '1'
				$clause
		");
		if (!empty($param['merk_kode'])) {
			$result = $query->row_array();
		} else {
			$result = $query->result_array();
		}
		return $result;
	}
	public function simpan_master_merk_kantong_darah($param) {
		if (empty($param['merk'])) {
			return FALSE;
		}
		if (empty($param['antikoagulan'])) {
			return FALSE;
		}
		$this->db->trans_start();
		$this->db->set('mkld_nama_barang', $param['merk']);
		$this->db->set('mst_barang_mb_kode', $param['barang']);
		$this->db->set('mst_pabrik_mpbrk_kode', $param['pabrikan']);
		$this->db->set('ref_antikog_labu_darah_rald_kd', $param['antikoagulan']);
		$this->db->set('mkld_no_ce', $param['no_ce']);
		$this->db->set('mkld_no_reg_akl', $param['no_reg_akl']);
		$this->db->set('mkld_volume', $param['kapasitas_volume']);
		$this->db->set('ref_jns_kant_uptd_rjku_kode', $param['jenis_kantong']);
		if (isset($param['is_berat_sel_darah_merah'])) {
			$this->db->set('mkld_berat_komp_sel_drh_merah', $param['berat_sel_darah_merah']);
		} else {
			$this->db->set('mkld_berat_komp_sel_drh_merah', NULL);
		}
		if (isset($param['is_berat_trombosit'])) {
			$this->db->set('mkld_berat_komp_trombosit', $param['berat_trombosit']);
		} else {
			$this->db->set('mkld_berat_komp_trombosit', NULL);
		}
		if (isset($param['is_berat_plasma'])) {
			$this->db->set('mkld_berat_komp_plasma', $param['berat_plasma']);
		} else {
			$this->db->set('mkld_berat_komp_plasma', NULL);
		}
        if (isset($param['status_aktif'])) {
            $this->db->set('mkld_is_aktif', '1');
        } else {
            $this->db->set('mkld_is_aktif', '0');
        }
		$this->db->set('mkld_lastupdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('mkld_userupdate', $this->session->userdata('userid'), FALSE);
		
		if (empty($param['merk_kode'])) {
			$next_mkld_kode = $this->ora_get_sequence('sc_mst_kantong_labu_darah');
			$this->db->set('mkld_kode', $next_mkld_kode);
			$this->db->set('mkld_insertdate', 'CURRENT_TIMESTAMP', FALSE);
			$this->db->set('mkld_userinsert', $this->session->userdata('userid'), FALSE);
			$this->db->set('mkld_is_batal', '0');
			$this->db->insert('mst_kantong_labu_darah');
		} else {
			$this->db->where('mkld_kode', $param['merk_kode']);
			$this->db->update('mst_kantong_labu_darah');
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
	public function batal_master_merk_kantong_darah($param) {
		if (empty($param['merk_kode'])) {
			return FALSE;
		}
		$this->db->trans_start();
		$this->db->set('dmkld_is_batal', '1');
		$this->db->set('dmkld_ket_batal', 'master merk kantong dibatalkan');
		$this->db->set('dmkld_bataldate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('dmkld_userbatal', $this->session->userdata('userid'), FALSE);
		$this->db->where('mst_kant_labu_darah_mkld_kd', $param['merk_kode']);
		$this->db->where_not_in('dmkld_is_batal', array('1'));
		$this->db->update('det_mst_kantong_labu_darah');

		$this->db->set('mkld_is_batal', '1');
		$this->db->set('mkld_ket_batal', $param['alasan']);
		$this->db->set('mkld_bataldate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('mkld_userbatal', $this->session->userdata('userid'), FALSE);
		$this->db->where('mkld_kode', $param['merk_kode']);
		$this->db->update('mst_kantong_labu_darah');
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function get_lot($param) {
		if (empty($param['merk_kode'])) {
			return NULL;
		}
		$merk_kode = $param['merk_kode'];
		$clause = " and dmkld.mst_kant_labu_darah_mkld_kd = '$merk_kode' ";
		if (!empty($param['lot_kode'])) {
			$lot_kode = $param['lot_kode'];
			$clause .= " AND dmkld.dmkld_kode = '$lot_kode' ";
		}
		$query = $this->db->query("
			SELECT
				dmkld.mst_kant_labu_darah_mkld_kd \"merk_kode\",
				mkld.mkld_nama_barang \"merk\",
				dmkld.dmkld_kode \"lot_kode\",
				dmkld.dmkld_no_lot \"lot\",
				to_char(dmkld.dmkld_tgl_ed, 'DD-MM-YYYY HH24:MI:SS') \"tgl_expired\",
				to_char(dmkld.dmkld_tgl_ed, 'YYYY-MM-DD HH24:MI:SS') \"tgl_expired_sort\",
				dmkld.dmkld_is_aktif \"status_aktif_kode\",
				CASE WHEN dmkld.dmkld_is_aktif = '1' THEN 'Aktif'
					ELSE 'Nonaktif' END \"status_aktif\"
			from det_mst_kantong_labu_darah dmkld
			join mst_kantong_labu_darah mkld on mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
			where not dmkld.dmkld_is_batal = '1'
				$clause
		");
		if (!empty($param['lot_kode'])) {
			$result = $query->row_array();
		} else {
			$result = $query->result_array();
		}
		return $result;
	}
	public function cek_lot($param) {
		if (empty($param['merk_kode'])) {
			return NULL;
		}
		if (empty($param['lot'])) {
			return NULL;
		}
		$merk_kode = $param['merk_kode'];
		$clause = " and dmkld.mst_kant_labu_darah_mkld_kd = '$merk_kode' ";
		$lot = $param['lot'];
		$clause .= " and lower(trim(dmkld.dmkld_no_lot)) = lower(trim('$lot')) ";
		if (!empty($param['lot_kode'])) {
			$lot_kode = $param['lot_kode'];
			$clause .= " and not dmkld.dmkld_kode = '$lot_kode' ";
		}
		$query = $this->db->query("
			SELECT
				dmkld.mst_kant_labu_darah_mkld_kd \"merk_kode\",
				mkld.mkld_nama_barang \"merk\",
				dmkld.dmkld_kode \"lot_kode\",
				dmkld.dmkld_no_lot \"lot\",
				to_char(dmkld.dmkld_tgl_ed, 'DD-MM-YYYY HH24:MI:SS') \"tgl_expired\",
				to_char(dmkld.dmkld_tgl_ed, 'YYYY-MM-DD HH24:MI:SS') \"tgl_expired_sort\",
				dmkld.dmkld_is_aktif \"status_aktif_kode\",
				CASE WHEN dmkld.dmkld_is_aktif = '1' THEN 'Aktif'
					ELSE 'Nonaktif' END \"status_aktif\"
			from det_mst_kantong_labu_darah dmkld
			join mst_kantong_labu_darah mkld on mkld.mkld_kode = dmkld.mst_kant_labu_darah_mkld_kd
			where not dmkld.dmkld_is_batal = '1'
				$clause
		");
		$result = $query->result_array();
		return $result;
	}
	public function simpan_lot($param) {
		if (empty($param['merk_kode'])) {
			return FALSE;
		}
		if (empty($param['lot'])) {
			return FALSE;
		}
		if (empty($param['tgl_expired'])) {
			return FALSE;
		}
		$this->db->trans_start();
		$this->db->set('dmkld_no_lot', $param['lot']);
		$this->db->set('dmkld_tgl_ed', "to_date('" . $param['tgl_expired'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('mst_kant_labu_darah_mkld_kd', $param['merk_kode']);
        if (isset($param['status_aktif'])) {
            $this->db->set('dmkld_is_aktif', '1');
        } else {
            $this->db->set('dmkld_is_aktif', '0');
        }
		$this->db->set('dmkld_lastupdate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('dmkld_userupdate', $this->session->userdata('userid'), FALSE);
		if (empty($param['lot_kode'])) {
			$next_dmkld_kode = $this->ora_get_sequence('sc_det_mst_kantong_labu_darah');
			$this->db->set('dmkld_kode', $next_dmkld_kode);
			$this->db->set('dmkld_insertdate', 'CURRENT_TIMESTAMP', FALSE);
			$this->db->set('dmkld_userinsert', $this->session->userdata('userid'), FALSE);
			$this->db->set('dmkld_is_batal', '0');
			$this->db->insert('det_mst_kantong_labu_darah');
		} else {
			$this->db->where('dmkld_kode', $param['lot_kode']);
			$this->db->update('det_mst_kantong_labu_darah');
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
	public function batal_lot($param) {
		if (empty($param['lot_kode'])) {
			return FALSE;
		}
		$this->db->trans_start();
		$this->db->set('dmkld_is_batal', '1');
		$this->db->set('dmkld_ket_batal', $param['alasan']);
		$this->db->set('dmkld_bataldate', 'CURRENT_TIMESTAMP', FALSE);
		$this->db->set('dmkld_userbatal', $this->session->userdata('userid'), FALSE);
		$this->db->where('dmkld_kode', $param['lot_kode']);
		$this->db->update('det_mst_kantong_labu_darah');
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