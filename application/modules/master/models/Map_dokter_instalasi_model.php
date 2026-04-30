<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Map_dokter_instalasi_model extends MY_Model {

	public $variable;

	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = true;
		
	}

	public function getDokterInstalasi($mpg_kode) {
		$this->db->select('MINS_NAMA', false);
		$this->db->select('MST_PEGAWAI_MPG_KODE', false);
		$this->db->select('MDUI_ISAKTIF', false);
		$this->db->select('MST_INSTALASI_MINS_KODE', false);
		$this->db->select('MDUI_ID', false);
		$this->db->select('MDUI_JENIS', false);
		$this->db->select("TO_CHAR(MDUI_TGL_AWAL,'DD/MM/YYYY') AS MDUI_TGL_AWAL", false);
		$this->db->select("TO_CHAR(MDUI_TGL_AKHIR,'DD/MM/YYYY') AS MDUI_TGL_AKHIR", false);
		$this->db->from('MAP_DOKTER_UNIT_INSTALASI MDUI');
		$this->db->join('MST_UNIT_INSTALASI MUI', 'MUI.MINS_KODE = MDUI.MST_INSTALASI_MINS_KODE', 'left');
		$this->db->where('MST_PEGAWAI_MPG_KODE', $mpg_kode, true);
		$this->db->order_by('MUI.MINS_KODE','ASC');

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
				DELETE FROM MAP_DOKTER_UNIT_INSTALASI WHERE MST_PEGAWAI_MPG_KODE = '$mpg_kode'
			";
			$this->db->query($deleteSql);
			if (!empty($inputs['instalasi'])) {
				foreach ($inputs['instalasi'] as $key => $value) {
					$mdui_id = !empty($value['mdui_id']) ? $value['mdui_id'] : 'SC_MAP_DOKTER_UNIT_INSTALASI.nextval';
					$is_aktif = $value['is_aktif'] == 'true' ? '1' : '0';
					$mins_kode = $value['mins_kode'];
					$mdui_jenis = $value['mdui_jenis'];
					$mdui_tgl_awal = $value['tgl_awal'].' '.'00:00:00';
					$mdui_tgl_akhir = $value['tgl_akhir'].' '.'23:59:59';
					$insertSql = "
						INSERT INTO MAP_DOKTER_UNIT_INSTALASI
						(MDUI_ID, MST_INSTALASI_MINS_KODE, MST_PEGAWAI_MPG_KODE, MDUI_ISAKTIF, MDUI_LASTUPDATE, MDUI_USERUPDATE, MDUI_JENIS, MDUI_TGL_AWAL, MDUI_TGL_AKHIR)
						VALUES ($mdui_id, '$mins_kode', '$mpg_kode', '$is_aktif', SYSDATE, $userid, ".($mdui_jenis > 0 ? "'$mdui_jenis'" : "NULL").",TO_DATE('".$mdui_tgl_awal."','DD-MM-YYYY HH24:MI:SS'),TO_DATE('".$mdui_tgl_akhir."','DD-MM-YYYY HH24:MI:SS'))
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
					$res['msg'] = 'Gagal mengupdate!';
				}
			} else {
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
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = 'Gagal menghapus resep!';
		}
		return $res;
	}

}

/* End of file map_dokter_instalasi_model.php */
/* Location: ./application/models/map_dokter_instalasi_model.php */