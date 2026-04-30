<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Map_unit_instalasi_produk_model extends MY_Model {
	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = false;
	}

	public function getProdukByUnit($mins_kode) {
		$this->db->from('MAP_PRODUK_INSTALASI');
		$this->db->join('MST_PRODUK', 'MST_PRODUK.MPRO_KODE = MAP_PRODUK_INSTALASI.MPIN_MPRO_KODE', 'left');
		$this->db->where('MPIN_MINS_KODE', $mins_kode);
		$this->db->order_by('MPRO_NAMA', 'asc');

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
			$mins_kode = $inputs['unit']['mins_kode'];
			// $deleteSql = "
			// 	DELETE FROM MAP_PRODUK_INSTALASI WHERE MPIN_MINS_KODE = '$mins_kode'
			// ";
			// $this->db->query($deleteSql);
			if (!empty($inputs['produk'])) {
				foreach ($inputs['produk'] as $key => $value) {
					$is_aktif = $value['is_aktif'] == 'true' ? '1' : '0';
					$mpro_kode = $value['mpro_kode'];
					if (!empty($value['mpin_id'])) {
						$mpin_id = $value['mpin_id'];
						$updateSql = "
							UPDATE MAP_PRODUK_INSTALASI 
							SET
								MPIN_MPRO_KODE = '$mpro_kode',
								MPIN_MINS_KODE = '$mins_kode',
								MPIN_ISAKTIF = $is_aktif,
								MPIN_LASTUPDATE = sysdate,
								MPIN_USERUPDATE = $userid
							WHERE MPIN_ID = $mpin_id
						";
						$result = $this->db->query($updateSql);
					}
					else {
						$insertSql = "
							INSERT INTO MAP_PRODUK_INSTALASI (
								MPIN_ID,MPIN_MPRO_KODE,MPIN_MINS_KODE,MPIN_ISAKTIF,MPIN_LASTUPDATE,MPIN_USERUPDATE
								)
							VALUES (SC_MAP_PRODUK_INSTALASI.nextval, '$mpro_kode', '$mins_kode', $is_aktif, sysdate, $userid)
						";

						$result = $this->db->query($insertSql);
					}
				}
				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$res['status'] = 1;
					$res['msg'] = 'Berhasil mengupdate data.';
				} else {
					$this->db->trans_rollback();
					$res['status'] = 0;
					$res['msg'] = 'Gagal mengupdate!';
				}
			}
			else {
				$this->db->trans_commit();
				$res['status'] = 1;
				$res['msg'] = 'Berhasil mengupdate data.';
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = 'Error mengupdate data tarif!';
		}
		return $res;
	}
}
