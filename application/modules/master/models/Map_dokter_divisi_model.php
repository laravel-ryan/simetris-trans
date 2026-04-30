<?php 
/*
* Created By  : Ibnu Hermawan
* History     :   
* - Version 1.0 : 2015-01-07 - Class Added. (Ibnu Hermawan)
*/

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Map_dokter_divisi_model extends MY_Model {

	public $variable;

	public function __construct() {
		parent::__construct();
		$this->db->_protect_identifiers = false;
		
	}

	public function simpan($inputs) {
		try {
			$this->db->trans_begin();
			$userid = $this->session->userdata('userid') ;
			$mpg_kode = $inputs['dokter']['mpg_kode'];
			$deleteSql = "
				DELETE FROM MAP_DOKTER_DIVISI WHERE MST_PEGAWAI_MPG_KODE = '$mpg_kode'
			";
			$this->db->query($deleteSql);
			if (!empty($inputs['mapPelayanan'])) {
				foreach ($inputs['mapPelayanan'] as $key => $value) {
					$mdd_id = !empty($value['mdd_id']) ? $value['mdd_id'] : 'SC_MAP_DOKTER_DIVISI.nextval';
					$is_aktif = $value['is_aktif'] == 'true' ? '1' : '0';
					$kode_div_plyn = $value['kode_div_plyn'];
					$nama_div_plyn = $value['nama_div_plyn'];
					$mdd_tgl_awal = $value['tgl_awal'];
					$mdd_tgl_akhir = $value['tgl_akhir'];
					$insertSql = "
						INSERT INTO MAP_DOKTER_DIVISI
						(MDD_ID, MST_PEGAWAI_MPG_KODE, MST_DIV_PLY_MDPLY_KODE, MDD_ISAKTIF, MDD_LASTUPDATE, MDD_USERUPDATE, MDD_TGL_AWAL, MDD_TGL_AKHIR)
						VALUES ($mdd_id, '$mpg_kode', '$kode_div_plyn','$is_aktif', SYSDATE, $userid, TO_DATE('".$mdd_tgl_awal."','DD-MM-YYYY'), TO_DATE('".$mdd_tgl_akhir."','DD-MM-YYYY'))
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
					$res['msg'] = '1Gagal mengupdate!';
				}
			} else {
				if ($this->db->trans_status() === TRUE) {
					$this->db->trans_commit();
					$res['status'] = 1;
					$res['msg'] = 'Berhasil mengupdate data.';
				} else {
					$this->db->trans_rollback();
					$res['status'] = 0;
					$res['msg'] = '2Gagal mengupdate!';
				}
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$res['status'] = 0;
			$res['msg'] = '3Gagal mengupdate!';
		}
		return $res;
	}

	public function getDokterDivisi($mpg_kode) {
		$this->db->select('MDPLY_NAMA');
		$this->db->select('MST_PEGAWAI_MPG_KODE');
		$this->db->select('MDD_ISAKTIF');
		$this->db->select('MST_UNIT_INS_MINS_KODE');
		$this->db->select('MDD_ID');
		$this->db->select('MDPLY_KODE');
		$this->db->select("TO_CHAR(MDD_TGL_AWAL,'DD/MM/YYYY') AS MDD_TGL_AWAL");
		$this->db->select("TO_CHAR(MDD_TGL_AKHIR,'DD/MM/YYYY') AS MDD_TGL_AKHIR");
		$this->db->from('MAP_DOKTER_DIVISI mdd');
		$this->db->join('MST_DIVISI_PELAYANAN mdp', 'mdp.MDPLY_KODE = mdd.MST_DIV_PLY_MDPLY_KODE', 'left');
		$this->db->where('MST_PEGAWAI_MPG_KODE', $mpg_kode);

		$data = $this->db->get();
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return NULL;
		}
	}

}

/* End of file map_dokter_divisi_model.php */
/* Location: ./application/models/map_dokter_divisi_model.php */