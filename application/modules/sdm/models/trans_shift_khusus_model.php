<?php

/**
 * @author Esa Dwi Suryanta 
 * @global validasi_presensi
 * @since 4/7/2020
 * @return type
 */
class Trans_shift_khusus_model extends MY_Model {

	private $session_unit = '';

	public function __construct() {
		parent::__construct();
		$this->session_unit = "'" . str_replace('#', "', '", $this->session->userdata('group_unit')) . "'";
	}

	public function getRefShift($param = array()){
		$where = "";
		$tgl_berlaku = !empty($param['tgl_berlaku']) ? $param['tgl_berlaku']: date('d-m-Y');

		if(!empty($param['kode_shift'])){
			$where .= " AND RS.RSK_KODE = '".$param['kode_shift']."' ";
		}
		if(!empty($param['nama_shift'])){
			$where .= " AND LOWER(RS.RSK_KODE) LIKE '%".strtolower($param['nama_shift'])."%' ";
		}
		if(!empty($param['kode_unit'])){
			$where .= " AND RJS.MST_UNIT_MSU_KODE LIKE '".$param['kode_unit']."%' ";
		}

		$query = $this->db->query("
			SELECT RS.RSK_KODE AS KODE
				,RS.RSK_NAMA AS NAMA
				,RS.REF_JNS_SHIFT_RJS_KODE AS KODE_JNS_SHIFT
				,RJS.RJS_NAMA AS NAMA_JNS_SHIFT
				,TO_CHAR(RS.RSK_JAM_MULAI, 'HH24:MI:SS') AS JAM_MULAI
				,TO_CHAR(RS.RSK_JAM_SELESAI, 'HH24:MI:SS') AS JAM_SELESAI
				,RS.RSK_STATUS_WAKTU AS KODE_STATUS_WAKTU
				,CASE 
					WHEN RS.RSK_STATUS_WAKTU = '1'
						THEN 'Pagi'
					WHEN RS.RSK_STATUS_WAKTU = '2'
						THEN 'Siang'
					WHEN RS.RSK_STATUS_WAKTU = '3'
						THEN 'Malam'
					WHEN RS.RSK_STATUS_WAKTU = '4'
						THEN 'Subuh'
					END NAMA_STATUS_WAKTU
				,TO_CHAR(RS.RSK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
				,TO_CHAR(RS.RSK_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
				,RS.RSK_STATUS_LIBUR_NAS AS KODE_STATUS_LIBUR
				,RS.RSK_STATUS_CUTI_BERSAMA AS KODE_STATUS_CUTI
				,RJS.MST_UNIT_MSU_KODE AS KODE_UNIT
				,RJS.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
			FROM REF_SHIFT RS
			LEFT JOIN REF_JENIS_SHIFT RJS ON RJS.RJS_KODE = RS.REF_JNS_SHIFT_RJS_KODE
			WHERE NVL(RS.RSK_ISAKTIF, '0') = '1'
				AND NVL(RJS.RJS_ISAKTIF, '0') = '1'
				AND TRUNC(TO_DATE('".$tgl_berlaku ."', 'DD-MM-YYYY')) BETWEEN TRUNC(RS.RSK_TGL_AWAL) AND TRUNC(RS.RSK_TGL_AKHIR)
				$where
			ORDER BY RS.RSK_NAMA ASC
		");

		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}

	public function getPegawai($param = array()){
		$where = "";
		$tgl_berlaku = !empty($param['tgl_berlaku']) ? $param['tgl_berlaku']: date('d-m-Y');

		if(!empty($param['kode_status_pegawai'])){
			$where .= " AND TBL_MPG.STATUS_PEGAWAI = '".$param['kode_status_pegawai']."' ";
		}
		if(!empty($param['nama_pegawai'])){
			$where .= " AND LOWER(TBL_MPG.NAMA_PEGAWAI) LIKE '%".strtolower($param['nama_pegawai'])."%' ";
		}
		if(!empty($param['kode_unit'])){
			$where .= " AND TBL_MPG.KODE_UNIT = '".$param['kode_unit']."' ";
		}

		$query = $this->db->query("
			SELECT TBL_MPG.*
			FROM (
				SELECT MPG.MPG_KODE AS KODE_PEGAWAI
					,MPG.MPG_NAMA AS NAMA_PEGAWAI
					,TRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA )|| ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_LKP
					,'1' STATUS_PEGAWAI
					,NVL(MPG.MPG_ISAKTIF, '0') AS IS_AKTIF
					,MSU.MSU_KODE AS KODE_UNIT
				FROM MST_PEGAWAI MPG
				LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
					AND TRUNC(TO_DATE('".$tgl_berlaku ."', 'DD-MM-YYYY')) BETWEEN TRUNC(TUP.TUP_TGL_SKMULAI) AND TRUNC(TUP.TUP_TGL_SKAKHIR)
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
				WHERE NVL(MPG.MPG_IS_MENINGGAL, '0') = '0'
				
				UNION ALL
				
				SELECT MPR.MPRES_KODE AS KODE_PEGAWAI
					,MPR.MPRES_NAMA AS NAMA_PEGAWAI
					,INITCAP(MPR.MPRES_NAMA) AS NAMA_PEGAWAI_LKP
					,'2' STATUS_PEGAWAI
					,NVL(MPR.MPRES_ISAKTIF, '0') AS IS_AKTIF
					,MSU.MSU_KODE AS KODE_UNIT
				FROM MST_PEG_RESIDENT MPR
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MPR.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = MUI.MINS_MSU_KODE
				) TBL_MPG
			WHERE ROWNUM <= 100	
			$where
			ORDER BY TBL_MPG.NAMA_PEGAWAI ASC
		");

		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}

	public function saveShift($data = array()){
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);

		$db_ref_shift = $this->getRefShift(array('tgl_berlaku' => $data['input_tgl_awal_tsp'], 'kode_shift' => $data['input_kode_group_tsp']));
		$status_pegawai = isset($data['rad_status_pegawai_tsp']) ? $data['rad_status_pegawai_tsp']:'0';
		if($db_ref_shift === FALSE){
			$response['msg'] = 'Data shift tidak ditemukan, silahkan setting shift terlebih dahulu.';
		}else if(empty($db_ref_shift->row()->KODE_UNIT_INSTALASI)){
			$response['msg'] = 'Data shift (Instalasi) tidak ditemukan, silahkan setting shift (Instalasi) terlebih dahulu.';
		}else{
			$db_ref_shift= $db_ref_shift->row();
			$this->db->set('TSPC_IS_PEGAWAI', $status_pegawai); 
			$this->db->set('MST_PEGAWAI_MPG_KODE', (!empty($status_pegawai) ? $data['input_kode_pegawai_tsp']:'')); 
			$this->db->set('MST_PEG_RESIDENT_MPRES_KODE',(empty($status_pegawai) ? $data['input_kode_pegawai_tsp']:'')); 
			$this->db->set('TSPK_TGL_SHIFT_AWAL', "TO_DATE('" . $data['input_tgl_awal_tsp'] . "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('TSPK_TGL_SHIFT_AKHIR', "TO_DATE('" . $data['input_tgl_akhir_tsp'] . "', 'DD-MM-YYYY')", FALSE);
			$this->db->set('MST_UNIT_INSTALASI_MINS_KODE', $db_ref_shift->KODE_UNIT_INSTALASI); 
			$this->db->set('REF_SHIFT_RSK_KODE', $data['input_kode_group_tsp']); 
			$this->db->set('TSPK_LASTUPDATE', 'SYSDATE', FALSE);
			$this->db->set('TSPK_USERUPDATE', $this->session->userdata('userid'));
			if(!empty($data['input_kode_transaksi'])){
				$this->db->where('TSPK_ID', $data['input_kode_transaksi']);
				$this->db->update('TRANS_SHIFT_POLI_KHUSUS');
			}else{
				$this->db->set('TSPK_ID', 'SC_TRANS_SHIFT_POLI_KHUSUS.nextval', false);
				$this->db->set('TSPK_INSERTDATE', 'SYSDATE', FALSE);
				$this->db->set('TSPK_USERINSERT', $this->session->userdata('userid'));
				$this->db->insert('TRANS_SHIFT_POLI_KHUSUS');
			}
			if ($this->db->affected_rows() > 0) {
				$response['sukses'] = TRUE;
				$response['msg'] = 'Data berhasil disimpan/diubah.';
			}else{
				$response['msg'] = 'Data gagal disimpan/diubah.';
			}
		}

		return $response;
	}





















	public function getShift($param = array()){
		$clause = array();
		$where = "";

		if (!empty($param['input_tgl_awal']) && !empty($param['input_tgl_akhir'])) {
			$where .= " AND (TO_CHAR(TSPK.TSPK_TGL_SHIFT_AWAL, 'YYYY-MM-DD') BETWEEN '" . dateReverse($param['input_tgl_awal']) . "' AND '" . dateReverse($param['input_tgl_akhir']) . "') ";
		}
		if (!empty($param['slct_status_pegawai'])) {
			$clause[] = " (CASE WHEN NVL(TSPK.TSPC_IS_PEGAWAI, '0') = '1' THEN 1 ELSE 2 END) = '".$param['slct_status_pegawai']."' ";
		}
		if (!empty($param['input_kode_pegawai'])) {
			$clause[] = " (CASE WHEN NVL(TSPK.TSPC_IS_PEGAWAI, '0') = '1' THEN TSPK.MST_PEGAWAI_MPG_KODEELSE TSPK.MST_PEG_RESIDENT_MPRES_KODE END) = '".$param['input_kode_pegawai']."' ";
		}
		if (!empty($param['slct_kode_sub_instalasi'])) {
			$clause[] = " TSPK.MST_UNIT_INSTALASI_MINS_KODE LIKE '".$param['slct_kode_sub_instalasi']."%' ";
		}else if (!empty($param['slct_kode_instalasi'])) {
			$clause[] = " TSPK.MST_UNIT_INSTALASI_MINS_KODE LIKE '".$param['slct_kode_instalasi']."%' ";
		}else if (!empty($param['slct_kode_pelayanan'])) {
			$clause[] = " TSPK.MST_UNIT_INSTALASI_MINS_KODE LIKE '".$param['slct_kode_pelayanan']."%' ";	
		}
		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT TSPK.TSPK_ID AS KODE_TRANSAKSI
				,NVL(TSPK.TSPC_IS_PEGAWAI, '0') AS IS_PEGAWAI
				,CASE WHEN NVL(TSPK.TSPC_IS_PEGAWAI, '0') = '1'
					THEN TSPK.MST_PEGAWAI_MPG_KODE
					ELSE TSPK.MST_PEG_RESIDENT_MPRES_KODE
					END KODE_PEGAWAI
				,CASE WHEN NVL(TSPK.TSPC_IS_PEGAWAI, '0') = '1'
					THEN TRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)
					ELSE MPR.MPRES_NAMA
					END NAMA_PEGAWAI
				,TO_CHAR(TSPK.TSPK_TGL_SHIFT_AWAL, 'DD-MM-YYYY') AS TGL_SHIFT_AWAL
				,TO_CHAR(TSPK.TSPK_TGL_SHIFT_AKHIR, 'DD-MM-YYYY') AS TGL_SHIFT_AKHIR
				,TSPK.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
				,TSPK.REF_SHIFT_RSK_KODE AS KOE_REF_SHIFT
				,RS.RSK_NAMA AS NAMA_REF_SHIFT
				,RS.REF_JNS_SHIFT_RJS_KODE AS KODE_JNS_SHIFT
				,RJS.RJS_NAMA AS NAMA_JNS_SHIFT
				,TO_CHAR(RS.RSK_JAM_MULAI, 'HH24:MI:SS') AS JAM_MULAI
				,TO_CHAR(RS.RSK_JAM_SELESAI, 'HH24:MI:SS') AS JAM_SELESAI
			FROM TRANS_SHIFT_POLI_KHUSUS TSPK
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TSPK.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TSPK.MST_PEG_RESIDENT_MPRES_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MPR.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN REF_SHIFT RS ON RS.RSK_KODE = TSPK.REF_SHIFT_RSK_KODE
			LEFT JOIN REF_JENIS_SHIFT RJS ON RJS.RJS_KODE = RS.REF_JNS_SHIFT_RJS_KODE
			$where
			ORDER BY MUI.MINS_NAMA ASC
				,NVL(MPG.MPG_NAMA, MPR.MPRES_NAMA) ASC
		");

		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}
}