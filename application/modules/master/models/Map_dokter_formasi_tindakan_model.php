<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Map_dokter_formasi_tindakan_model extends MY_Model {

	public $variable;

	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = true;
		
	}

	public function getFormasiTindakanByDokter($mpg_kode) {
		$this->db->from('MAP_FORMASI_DKT');
		$this->db->join('REF_FORMASI_TINDAKAN', 'REF_FORMASI_TINDAKAN.RFTIND_KODE = MAP_FORMASI_DKT.REF_FORMASI_TIND_RFTIND_KODE', 'left');
		$this->db->where('MST_PEGAWAI_MPG_KODE', $mpg_kode);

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
			$mpg_kode = $inputs['dokter']['mpg_kode'];
			$deleteSql = "
				DELETE FROM MAP_FORMASI_DKT WHERE MST_PEGAWAI_MPG_KODE = '$mpg_kode'
			";
			$this->db->query($deleteSql);
			if (!empty($inputs['formasi_tindakan'])) {
				foreach ($inputs['formasi_tindakan'] as $key => $value) {
					$mfdr_id = !empty($value['mfdr_id']) ? $value['mfdr_id'] : 'SC_MAP_DOKTER_FORMASI_TINDAKAN.nextval';
					$is_aktif = $value['is_aktif'] == 'true' ? '1' : '0';
					$rftind_kode = $value['rftind_kode'];
					$insertSql = "
						INSERT INTO MAP_FORMASI_DKT (MFDR_ID, MFDR_ISAKTIF, MFDR_LASTUPDATE, MFDR_USERUPDATE, REF_FORMASI_TIND_RFTIND_KODE, MST_PEGAWAI_MPG_KODE)
						VALUES ($mfdr_id, '$is_aktif', SYSDATE, $userid, '$rftind_kode', '$mpg_kode')
					";
					$result = $this->db->query($insertSql);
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
			else {
				$this->db->trans_commit();
				$res['status'] = 1;
				$res['msg'] = 'Berhasil mengupdate data.';
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = 'Error mengupdate data!';
		}
		return $res;
	}

}

/* End of file map_dokter_formasi_tindakan_model.php */
/* Location: ./application/models/map_dokter_formasi_tindakan_model.php */