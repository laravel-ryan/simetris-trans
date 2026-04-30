<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class mst_tuslag_model extends MY_Model {

	public function __construct() {
		parent::__construct();
	}
	
	public function get_seting_standar_tuslag(){
		$sql ="
		SELECT 
		(
			CASE MST_STANDAR_TUSLAG.MSTUSLAG_JNS_OBAT
			WHEN '1'
			THEN 'Barang Jadi'
			WHEN '2'
			THEN 'Barang Racikan'
			END
			) JENIS_OBAT
		,(
			CASE MST_STANDAR_TUSLAG.MSTUSLAG_STATUS
			WHEN '1'
			THEN 'Dikenakan Tuslag'
			WHEN '2'
			THEN 'Tidak Dikenakan Tuslag'
			END
			) STATUS_TUSLAG
		,(MST_UNIT_INSTALASI.MINS_NAMA || ' - ' || MST_STANDAR_TUSLAG.MST_UNIT_INST_MINS_KODE)  AS INSTALASI
		,(SET_GUDANG_BARANG_MEDIS.SGBRGM_NAMA || ' - ' ||MST_STANDAR_TUSLAG.ST_GD_BR_MDS_SGBRGM_KODE) AS GUDANG
		,MST_STANDAR_TUSLAG.MSTUSLAG_KODE
		,MST_STANDAR_TUSLAG.MST_UNIT_INST_MINS_KODE
		,MST_STANDAR_TUSLAG.ST_GD_BR_MDS_SGBRGM_KODE
		,MST_STANDAR_TUSLAG.MSTUSLAG_JNS_OBAT
		,TO_CHAR(MST_STANDAR_TUSLAG.MSTUSLAG_TGL_AWAL, 'DD/MM/YYYY') AS MSTUSLAG_TGL_AWAL
		,TO_CHAR(MST_STANDAR_TUSLAG.MSTUSLAG_TGL_AKHIR , 'DD/MM/YYYY') AS MSTUSLAG_TGL_AKHIR
		,MST_STANDAR_TUSLAG.MSTUSLAG_STATUS
		,MST_STANDAR_TUSLAG.MSTUSLAG_NILAI
		,MST_STANDAR_TUSLAG.MSTUSLAG_ISAKTIF
		,MST_STANDAR_TUSLAG.MSTUSLAG_LASTUPDATE
		,MST_STANDAR_TUSLAG.MSTUSLAG_USERUPDATE

		FROM MST_STANDAR_TUSLAG
		INNER JOIN MST_UNIT_INSTALASI ON MST_UNIT_INSTALASI.MINS_KODE = MST_STANDAR_TUSLAG.MST_UNIT_INST_MINS_KODE
		INNER JOIN SET_GUDANG_BARANG_MEDIS ON SET_GUDANG_BARANG_MEDIS.SGBRGM_KODE = MST_STANDAR_TUSLAG.ST_GD_BR_MDS_SGBRGM_KODE ORDER BY INSTALASI  ASC";
		
		return $this->db->query($sql)->result_array();

	}

	public function insert_standar_tuslag($data) {
		$this->db->trans_begin();
		$sql ="INSERT INTO MST_STANDAR_TUSLAG (
			MSTUSLAG_KODE
			,MST_UNIT_INST_MINS_KODE
			,ST_GD_BR_MDS_SGBRGM_KODE
			,MSTUSLAG_JNS_OBAT
			,MSTUSLAG_TGL_AWAL
			,MSTUSLAG_TGL_AKHIR
			,MSTUSLAG_STATUS
			,MSTUSLAG_NILAI
			,MSTUSLAG_ISAKTIF
			,MSTUSLAG_LASTUPDATE
			,MSTUSLAG_USERUPDATE
			)
		VALUES (
			SC_MST_STANDAR_TUSLAG.NEXTVAL
			,?
			,?
			,?
			,to_date(?, 'dd/mm/yyyy')
			,to_date(?, 'dd/mm/yyyy')
			,?
			,?
			,?
			,SYSDATE
			,?
		)";

		$this->db->query($sql,$data);

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return 1;
		} else {
			$this->db->trans_rollback();
			return 2;
		}

	}

	public function update_standar_tuslag($data){
		$this->db->trans_begin();
		$sql="UPDATE 
			MST_STANDAR_TUSLAG
			SET 
			MST_UNIT_INST_MINS_KODE = ?
			,ST_GD_BR_MDS_SGBRGM_KODE = ?
			,MSTUSLAG_JNS_OBAT = ?
			,MSTUSLAG_TGL_AWAL = to_date(?, 'dd/mm/yyyy')
			,MSTUSLAG_TGL_AKHIR = to_date(?, 'dd/mm/yyyy')
			,MSTUSLAG_STATUS = ?
			,MSTUSLAG_NILAI = ?
			,MSTUSLAG_ISAKTIF = ?
			,MSTUSLAG_LASTUPDATE = SYSDATE
			,MSTUSLAG_USERUPDATE = ?
			WHERE MSTUSLAG_KODE = ?";
		$o = $this->db->query($sql,$data);
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return 1;
		} else {
			$this->db->trans_rollback();
			return 2;
		}

	}
	
	public function get_seting_standar_embalase(){
		$this->db->select('SER.*', FALSE);
		$this->db->select("CASE SER.SER_JENIS_R_OBAT WHEN '1' THEN 'Resep Racikan' ELSE 'Resep Non Racikan' END AS JENIS_R_OBAT", FALSE);
		$this->db->select("UPPER(RJPLY_NAMA) || ' - ' || RJPLY_KODE AS INSTALASI", FALSE);
		$this->db->select("TO_CHAR(SER.SER_TGL_AWAL, 'DD/MM/YYYY') AS SER_TGL_AWAL", FALSE);
		$this->db->select("TO_CHAR(SER.SER_TGL_AKHIR, 'DD/MM/YYYY') AS SER_TGL_AKHIR", FALSE);

		$this->db->from('SET_EMBALACE_RESEP SER');
		$this->db->join('REF_JENIS_PELAYANAN RJP', 'RJP.RJPLY_KODE = SER.REF_JENIS_PELAYANAN_RJPLY_KODE', 'inner');
		$this->db->order_by('RJP.RJPLY_KODE', 'asc');
		$this->db->order_by('SER.SER_TGL_AWAL', 'asc');
		$this->db->order_by('SER.SER_TGL_AKHIR', 'asc');
		$this->db->order_by('SER.SER_JENIS_R_OBAT', 'asc');
		
		return $this->db->get()->result_array();

	}

	public function simpanEmbalase($data) {
		$res = array(
			'status' => 1,
			'msg' => '',
			'data' => array(),
		);
		$this->db->trans_begin();
		if (!empty($data)) {
			try {
				foreach ($data as $key => $value) {
					if ($value['EDITED'] == 1 || $value['NEW'] == 1) {
						$_INSTALASI = explode("-", $value['INSTALASI']);
						$RJPLY_KODE = trim($_INSTALASI[1]);

						$SER_JENIS_R_OBAT = '1'; // default
						switch (strtolower($value['JENIS_R_OBAT'])) {
							case 'resep non racikan':
								$SER_JENIS_R_OBAT = '0';
								break;
							case 'resep racikan':
								$SER_JENIS_R_OBAT = '1';
								break;
						}

						$this->db->set('REF_JENIS_PELAYANAN_RJPLY_KODE', $RJPLY_KODE, TRUE);
						$this->db->set('SER_JENIS_R_OBAT', $SER_JENIS_R_OBAT, TRUE);
						$this->db->set('SER_NOMINAL_EMBALACE', $value['SER_NOMINAL_EMBALACE'], TRUE);
						$this->db->set('SER_TGL_AWAL', "TO_DATE('".$value['SER_TGL_AWAL']."','DD/MM/YYYY')", FALSE);
						$this->db->set('SER_TGL_AKHIR', "TO_DATE('".$value['SER_TGL_AKHIR']."','DD/MM/YYYY')", FALSE);
						$this->db->set('SER_LASTUPDATE', 'SYSDATE', FALSE);
						$this->db->set('SER_USERUPDATE', $this->session->userdata('userid'), TRUE);

						if (!empty($value['SER_ID'])) { // update
							$this->db->where('SER_ID', $value['SER_ID'], TRUE);
							$this->db->update('SET_EMBALACE_RESEP');
						} else {
							$this->db->set('SER_ID', $this->ora_get_sequence('SC_SET_EMBALACE_RESEP'), TRUE);
							$this->db->insert('SET_EMBALACE_RESEP');
						}

						if ($this->db->trans_status() === TRUE) {
							$this->db->trans_commit();
							$res['status'] = 1;
							$res['msg'] = 'Berhasil menyimpan data.';
						} else {
							$this->db->trans_rollback();
							$res['status'] = 0;
							$res['msg'] = 'Gagal menyimpan data!';
						}
					}
				}
			} catch (Exception $e) {
				$this->db->trans_rollback();
				$res['status'] = 0;
				$res['msg'] = 'Error menyimpan data!';
				$res['error'] = $e->getMessage();
				$res['data'] = $data;
			}
		}

		return $res;
	}
	
	
}