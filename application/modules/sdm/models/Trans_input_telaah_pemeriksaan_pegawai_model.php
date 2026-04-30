<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Trans_input_telaah_pemeriksaan_pegawai_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}

	public function cariPegawai($param) {
		$clauseInternal = '';
		$clauseEksternal = '';
		if (!empty($param['cariSatker'])) {
			$clauseInternal .= " AND TUP.MSU_KODE = '" . $param['cariSatker'] . "'";
			$clauseEksternal .= " AND TUP.MSU_KODE = '" . $param['cariSatker'] . "'";
		}
		if (!empty($param['cariKodePegawai'])) {
			$clauseInternal .= " AND MPG.MPG_KODE = '" . $param['cariKodePegawai'] . "'";
			$clauseEksternal .= " AND MPG.MPG_KODE = '" . $param['cariKodePegawai'] . "'";
		}
		if (!empty($param['cariNamaPegawai'])) {
			$clauseInternal .= " AND lower(MPG.MPG_NAMA) LIKE lower('%" . $param['cariNamaPegawai'] . "%')";
			$clauseEksternal .= " AND lower(MPG.MPG_NAMA) LIKE lower('%" . $param['cariNamaPegawai'] . "%')";
		}
		if (!empty($param['cariNoRm'])) {
			$clauseInternal .= " AND TKPAS.TKPAS_NOMR = '" . $param['cariNoRm'] . "'";
			$clauseEksternal .= " AND MPG.MPG_NORM = '" . $param['cariNoRm'] . "'";
		}
		$query = $this->db->query("
			SELECT
				TBL2.MSU_NAMA \"namaSatker\",
				TBL2.MPG_KODE \"kodePegawai\",
				TBL2.MPG_NAMA \"namaPegawai\",
				TBL2.NORM \"norm\",
				TBL2.TGL_KUNJUNGAN \"tglKunjungan\",
				TBL2.TGL_KUNJUNGAN_SORT \"tglKunjunganSort\",
				TBL2.POLI \"poli\",
				TBL2.RS \"rs\"
			FROM
			(
				SELECT
					TBL.MSU_NAMA,
					TBL.MPG_KODE,
					TBL.MPG_NAMA,
					TBL.NORM,
					to_char(TBL.TGL_KUNJUNGAN, 'DD-MM-YYYY') TGL_KUNJUNGAN,
					to_char(TBL.TGL_KUNJUNGAN, 'YYYY-MM-DD') TGL_KUNJUNGAN_SORT,
					TBL.POLI,
					TBL.RS,
					row_number() over (PARTITION BY TBL.MPG_KODE ORDER BY TBL.TGL_KUNJUNGAN DESC) RN
				FROM
				(
					SELECT
						MSU.MSU_NAMA,
						MPG.MPG_KODE,
						MPG.MPG_NAMA,
						TKPAS.TKPAS_NOMR NORM,
						TKPAS.TKPAS_TGL_REG TGL_KUNJUNGAN,
						CASE WHEN TKPAS.REF_JENIS_PELAYANAN_RJPLY_KODE = '02' THEN MSR.MSR_NAMA ELSE MUI.MINS_NAMA END POLI,
						'RS' RS
					FROM TRANS_KUNJ_PASIEN TKPAS
					JOIN MST_PEGAWAI MPG ON MPG.MPG_NORM = TKPAS.TKPAS_NOMR
					LEFT JOIN (
						SELECT
							SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
							SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
							row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
						FROM TRANS_UNIT_PEGAWAI SUB_TUP
						WHERE SUB_TUP.TUP_ISAKTIF = '1'
							AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
							AND (SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
					) TUP ON TUP.MPG_KODE = MPG.MPG_KODE AND TUP.RN = 1
					LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MSU_KODE
					LEFT JOIN (
						SELECT
							SUB_TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID TKPAS_ID,
							SUB_TRRWT.MST_RUANG_MSR_KODE MSR_KODE,
							row_number() over (PARTITION BY SUB_TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID ORDER BY SUB_TRRWT.TRRWT_TGL_MASUK DESC) RN
						FROM TRANS_RUANG_RAWAT SUB_TRRWT
						WHERE NOT SUB_TRRWT.TRRWT_ISBATAL = '1'
					) TRRWT ON TRRWT.TKPAS_ID = TKPAS.TKPAS_ID AND TRRWT.RN = 1
					LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRRWT.MSR_KODE
					JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKPAS.MST_UNIT_INSTALASI_MINS_KODE
					WHERE TKPAS.TKPAS_ID = TKPAS.TKPAS_ID_UTAMA
						AND NOT TKPAS.TKPAS_ISBATAL = '1'
						$clauseInternal
					UNION ALL
					SELECT
						MSU.MSU_NAMA,
						TDKLRSP.MST_PEGAWAI_MPG_KODE MPG_KODE,
						MPG.MPG_NAMA,
						MPG.MPG_NORM NORM,
						TDKLRSP.TDKLRSP_TANGGAL_PERIKSA TGL_KUNJUNGAN,
						TDKLRSP.TDKLRSP_POLI_PERIKSA POLI,
						'LUAR' RS
					FROM TRANS_DATA_KES_LUAR_RS_PEG TDKLRSP
					JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TDKLRSP.MST_PEGAWAI_MPG_KODE 
					LEFT JOIN (
						SELECT
							SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
							SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
							row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
						FROM TRANS_UNIT_PEGAWAI SUB_TUP
						WHERE SUB_TUP.TUP_ISAKTIF = '1'
							AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
							AND (SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
					) TUP ON TUP.MPG_KODE = MPG.MPG_KODE AND TUP.RN = 1
					LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MSU_KODE
					WHERE NOT TDKLRSP.TDKLRSP_IS_BATAL = '1'
						$clauseEksternal
				) TBL
			) TBL2
			WHERE TBL2.RN = 1
			ORDER BY TBL2.MPG_NAMA
		");
		$result = $query->result_array();
		return $result;
	}

	public function loadRiwayatPemeriksaan($kodePegawai) {
		$query = $this->db->query("
			SELECT
				TBL.ID_KUNJUNGAN,
				TBL.NOREG,
				TBL.MPG_KODE,
				TBL.MPG_NAMA,
				TBL.NORM,
				TBL.TGL_KUNJUNGAN,
				TBL.TGL_KUNJUNGAN_SORT,
				TBL.POLI,
				TBL.RS,
				TBL.ID_TELAAH,
				TBL.TELAAH_FILE,
				TBL.TELAAH_KESIMPULAN,
				TBL.TELAAH_REKOMENDASI,
				TBL.NAMA_TELAAH,
				TBL.TANGGAL_TELAAH,
				CASE WHEN TBL.DIAGNOSA IS NOT NULL THEN '1' ELSE '0' END AS IS_DIAGNOSA,
				CASE WHEN TBL.LAB IS NOT NULL THEN '1' ELSE '0' END AS IS_LAB,
				CASE WHEN TBL.RADIOLOGI IS NOT NULL THEN '1' ELSE '0' END AS IS_RADIOLOGI,
				CASE WHEN TBL.TINDAKAN IS NOT NULL THEN '1' ELSE '0' END AS IS_TINDAKAN
			FROM
			(
				SELECT
					to_char(TKPAS.TKPAS_ID) ID_KUNJUNGAN,
					TKPAS.TKPAS_NOREG NOREG,
					MPG.MPG_KODE,
					MPG.MPG_NAMA,
					TKPAS.TKPAS_NOMR NORM,
					to_char(TKPAS.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI') TGL_KUNJUNGAN,
					to_char(TKPAS.TKPAS_TGL_REG, 'YYYY-MM-DD HH24:MI') TGL_KUNJUNGAN_SORT,
					CASE WHEN TKPAS.REF_JENIS_PELAYANAN_RJPLY_KODE = '02' THEN MSR.MSR_NAMA ELSE MUI.MINS_NAMA END POLI,
					'RS' RS,
					TTKPP.TTKPP_ID ID_TELAAH,
					TTKPP.TTKPP_FILE_TELAAH TELAAH_FILE,
					TTKPP.TTKPP_KESIMPULAN TELAAH_KESIMPULAN,
					TTKPP.TTKPP_REKOMENDASI TELAAH_REKOMENDASI,
					MPG_TELAAH.MPG_NAMA NAMA_TELAAH,
					to_char(TTKPP.TTKPP_TANGGAL_TELAAH, 'DD-MM-YYYY HH24:MI') TANGGAL_TELAAH,
					(
						SELECT
							listagg(DTDAKHIR.DTDAKHIR_ID, '; ') WITHIN GROUP (ORDER BY DTDAKHIR.DTDAKHIR_LASTUPDATE DESC)
						FROM TRANS_MR_DIAGNOSA DTDAKHIR
						WHERE nvl(DTDAKHIR.DTDAKHIR_IS_BATAL_DKT, '0') = '0'
							AND DTDAKHIR.DTDAKHIR_NO_URUT_INPUT_DKT IS NOT NULL
							AND DTDAKHIR.TR_KUNJ_PAS_TKPAS_ID = TKPAS.TKPAS_ID
					) DIAGNOSA,
					(
						SELECT
							listagg(SUB_TKPAS.TKPAS_ID, '; ') WITHIN GROUP (ORDER BY SUB_TKPAS.TKPAS_TGL_REG DESC)
						FROM TRANS_KUNJ_PASIEN SUB_TKPAS
						JOIN TRANS_WO_PENUNJANG TWPEN ON TWPEN.TRANS_KUNJ_TKPAS_ID_PEN = SUB_TKPAS.TKPAS_ID AND NOT TWPEN.TWPEN_ISBATAL = '1'
						WHERE SUB_TKPAS.TKPAS_NOREG_ASAL = TKPAS.TKPAS_NOREG
							AND nvl(SUB_TKPAS.TKPAS_ISBATAL, '0') = '0'
							AND TWPEN.MST_UNIT_INSTALASI_MINS_KODE LIKE '0403%'
					) LAB,
					(
						SELECT
							listagg(SUB_TKPAS.TKPAS_ID, '; ') WITHIN GROUP (ORDER BY SUB_TKPAS.TKPAS_TGL_REG DESC)
						FROM TRANS_KUNJ_PASIEN SUB_TKPAS
						JOIN TRANS_WO_PENUNJANG TWPEN ON TWPEN.TRANS_KUNJ_TKPAS_ID_PEN = SUB_TKPAS.TKPAS_ID AND NOT TWPEN.TWPEN_ISBATAL = '1'
						WHERE SUB_TKPAS.TKPAS_NOREG_ASAL = TKPAS.TKPAS_NOREG
							AND nvl(SUB_TKPAS.TKPAS_ISBATAL, '0') = '0'
							AND TWPEN.MST_UNIT_INSTALASI_MINS_KODE LIKE '0407%'
					) RADIOLOGI,
					(
						SELECT
							listagg(TPPAS.TPPAS_ID, '; ') WITHIN GROUP (ORDER BY TPPAS.TPPAS_TGL_PLY DESC)
						FROM TRANS_PELAYANAN_PASIEN TPPAS
						LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPPAS.MST_PRODUK_MPRO_KODE
						WHERE TPPAS.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPAS.TKPAS_ID
							AND TPPAS.TPPAS_STATUS_BATAL = '0'
							AND MPRO.REF_KATEGORI_PLY_RKPL_KODE = '1'
					) TINDAKAN
				FROM TRANS_KUNJ_PASIEN TKPAS
				JOIN MST_PEGAWAI MPG ON MPG.MPG_NORM = TKPAS.TKPAS_NOMR
				LEFT JOIN (
					SELECT
						SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
						SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
						row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
					FROM TRANS_UNIT_PEGAWAI SUB_TUP
					WHERE SUB_TUP.TUP_ISAKTIF = '1'
						AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
						AND (SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
				) TUP ON TUP.MPG_KODE = MPG.MPG_KODE AND TUP.RN = 1
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MSU_KODE
				LEFT JOIN (
					SELECT
						SUB_TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID TKPAS_ID,
						SUB_TRRWT.MST_RUANG_MSR_KODE MSR_KODE,
						row_number() over (PARTITION BY SUB_TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID ORDER BY SUB_TRRWT.TRRWT_TGL_MASUK DESC) RN
					FROM TRANS_RUANG_RAWAT SUB_TRRWT
					WHERE NOT SUB_TRRWT.TRRWT_ISBATAL = '1'
				) TRRWT ON TRRWT.TKPAS_ID = TKPAS.TKPAS_ID AND TRRWT.RN = 1
				LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRRWT.MSR_KODE
				JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKPAS.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN TRANS_TELAAH_KES_PEG_K3 TTKPP ON TTKPP.TTKPP_ID_DATA = to_char(TKPAS.TKPAS_ID) AND nvl(TTKPP.TTKPP_IS_DATA_LUAR_RS, '0') = '0' AND TTKPP.TTKPP_IS_BATAL = '0'
				LEFT JOIN MST_PEGAWAI MPG_TELAAH ON MPG_TELAAH.MPG_KODE = TTKPP.MST_PEGAWAI_MPG_KODE
				WHERE TKPAS.TKPAS_NOREG_ASAL IS NULL
					AND nvl(TKPAS.TKPAS_ISBATAL, '0') = '0'
					AND MPG.MPG_KODE = '$kodePegawai'
				UNION ALL
				SELECT
					TDKLRSP.TDKLRSP_ID ID_KUNJUNGAN,
					'-' NOREG,
					TDKLRSP.MST_PEGAWAI_MPG_KODE MPG_KODE,
					MPG.MPG_NAMA,
					MPG.MPG_NORM NORM,
					to_char(TDKLRSP.TDKLRSP_TANGGAL_PERIKSA, 'DD-MM-YYYY HH24:MI') TGL_KUNJUNGAN,
					to_char(TDKLRSP.TDKLRSP_TANGGAL_PERIKSA, 'YYYY-MM-DD HH24:MI') TGL_KUNJUNGAN_SORT,
					TDKLRSP.TDKLRSP_POLI_PERIKSA POLI,
					'LUAR' RS,
					TTKPP.TTKPP_ID ID_TELAAH,
					TTKPP.TTKPP_FILE_TELAAH TELAAH_FILE,
					TTKPP.TTKPP_KESIMPULAN TELAAH_KESIMPULAN,
					TTKPP.TTKPP_REKOMENDASI TELAAH_REKOMENDASI,
					MPG_TELAAH.MPG_NAMA NAMA_TELAAH,
					to_char(TTKPP.TTKPP_TANGGAL_TELAAH, 'DD-MM-YYYY HH24:MI') TANGGAL_TELAAH,
					NULL DIAGNOSA,
					NULL LAB,
					NULL RADIOLOGI,
					NULL TINDAKAN
				FROM TRANS_DATA_KES_LUAR_RS_PEG TDKLRSP
				JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TDKLRSP.MST_PEGAWAI_MPG_KODE 
				LEFT JOIN (
					SELECT
						SUB_TUP.MST_PEGAWAI_MPG_KODE MPG_KODE,
						SUB_TUP.MST_UNIT_MSU_KODE MSU_KODE,
						row_number() over (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) RN
					FROM TRANS_UNIT_PEGAWAI SUB_TUP
					WHERE SUB_TUP.TUP_ISAKTIF = '1'
						AND SUB_TUP.TUP_TGL_SKMULAI < SYSDATE
						AND (SUB_TUP.TUP_TGL_SKAKHIR > SYSDATE OR SUB_TUP.TUP_TGL_SKAKHIR IS NULL)
				) TUP ON TUP.MPG_KODE = MPG.MPG_KODE AND TUP.RN = 1
				LEFT JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MSU_KODE
				LEFT JOIN TRANS_TELAAH_KES_PEG_K3 TTKPP ON TTKPP.TTKPP_ID_DATA = TDKLRSP.TDKLRSP_ID AND TTKPP.TTKPP_IS_DATA_LUAR_RS = '1' AND TTKPP.TTKPP_IS_BATAL = '0'
				LEFT JOIN MST_PEGAWAI MPG_TELAAH ON MPG_TELAAH.MPG_KODE = TTKPP.MST_PEGAWAI_MPG_KODE
				WHERE NOT TDKLRSP.TDKLRSP_IS_BATAL = '1'
					AND MPG.MPG_KODE = '$kodePegawai'
			) TBL
			ORDER BY TBL.TGL_KUNJUNGAN_SORT DESC
		");

		$result = $query->result_array();
		return $result;
	}

	function loadRiwayatPemeriksaanTelaahMandiri($kode_pegawai){
		$sql="SELECT TTKPK.TTKPP_ID AS ID, 
		TO_CHAR(TTKPK.TTKPP_TANGGAL_TELAAH, 'DD-MM-YYYY HH24:MI:SS') TGL_TELAAH,
		TTKPK.TTKPP_KESIMPULAN KESIMPULAN,
		TTKPK.TTKPP_REKOMENDASI REKOMENDASI
		FROM TRANS_TELAAH_KES_PEG_K3 TTKPK
		WHERE TTKPK.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."'
		AND TTKPK.TTKPP_ID_DATA = 'telaah_mandiri'
		AND TTKPK.TTKPP_IS_BATAL != '1'
		ORDER BY TTKPK.TTKPP_TANGGAL_TELAAH DESC";
		$query= $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}

	function loadRiwayatHasilPemeriksaanK3($kode_pegawai){
		$sql="SELECT TO_CHAR(A.THPK_TGL_PERIKSA, 'DD-MM-YYYY') TGL_TELAAH, A.* FROM TRANS_HASIL_PEMERIKSAAN_K3 A WHERE A.MST_PEGAWAI_MPG_KODE = '".$kode_pegawai."' ORDER BY A.THPK_ID";
		// echo '<pre>';var_dump($sql);echo '</pre>';die();
		$query= $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}

	function loadRiwayatHasilPemeriksaanK3ById($id){
		$sql="SELECT TO_CHAR(A.THPK_TGL_PERIKSA, 'DD-MM-YYYY') TGL_TELAAH, A.* FROM TRANS_HASIL_PEMERIKSAAN_K3 A WHERE A.THPK_ID = '".$id."' ORDER BY A.THPK_ID";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function loadRiwayatPemeriksaanTelaahMandiriById($id_telaah){
		$sql="SELECT TTKPK.TTKPP_ID AS ID, 
		TO_CHAR(TTKPK.TTKPP_TANGGAL_TELAAH, 'DD-MM-YYYY HH24:MI:SS') TGL_TELAAH,
		TTKPK.TTKPP_KESIMPULAN KESIMPULAN,
		TTKPK.TTKPP_REKOMENDASI REKOMENDASI
		FROM TRANS_TELAAH_KES_PEG_K3 TTKPK
		WHERE TTKPK.TTKPP_ID = '".$id_telaah."'";
		$query= $this->db->query($sql);
		$result = $query->row_array();
		return $result;
	}

	function getKodePegawaiPemeriksaan($rs, $idPemeriksaan) {
		$result = array();
		if ($rs == 'RS') {
			$queryRs = $this->db->query("
				SELECT
					MPG.MPG_KODE
				FROM TRANS_KUNJ_PASIEN TKPAS
				JOIN MST_PEGAWAI MPG ON MPG.MPG_NORM = TKPAS.TKPAS_NOMR
				WHERE TKPAS.TKPAS_ID = '$idPemeriksaan'
			");
			$result = $queryRs->row_array();
		} else if ($rs == 'LUAR') {
			$queryLuar = $this->db->query("
				SELECT
					TDKLRSP.MST_PEGAWAI_MPG_KODE MPG_KODE
				FROM TRANS_DATA_KES_LUAR_RS_PEG TDKLRSP
				WHERE TDKLRSP.TDKLRSP_ID = '$idPemeriksaan'
			");
			$result = $queryLuar->row_array();
		}
		return $result['MPG_KODE'];
	}

	public function simpanTelaah($param) {
		$this->db->trans_begin();
		$this->db->set('TTKPP_IS_BATAL', '1');
		$this->db->set('TTKPP_KET_BATAL', 'update telaah');
		$this->db->set('TTKPP_BATALDATE', 'SYSDATE', FALSE);
		$this->db->set('TTKPP_USERBATAL', $this->session->userdata('userid'));
		$this->db->set('TTKPP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TTKPP_USERUPDATE', $this->session->userdata('userid'));
		$this->db->where('TTKPP_ID_DATA', $param['hiddenTelaahIdKunjungan']);
    	$this->db->update('TRANS_TELAAH_KES_PEG_K3');

		$isLuarRs = '0';
		if ($param['hiddenTelaahRs'] == 'RS') {
			$isLuarRs = '0';
		} else if ($param['hiddenTelaahRs'] == 'LUAR') {
			$isLuarRs = '1';
		}
		$kodePegawai = $this->getKodePegawaiPemeriksaan($param['hiddenTelaahRs'], $param['hiddenTelaahIdKunjungan']);
		$nextTtkppId = $this->ora_get_guid();
		$this->db->set('TTKPP_ID', $nextTtkppId);
		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$this->db->set('TTKPP_TANGGAL_TELAAH', 'SYSDATE', FALSE);
		$this->db->set('TTKPP_FILE_TELAAH', $param['fileName']);
		$this->db->set('SET_FILE_SHAR_SERV_SFSSERV_KOD', $param['kodeSettingFtp']);
		$this->db->set('TTKPP_IS_DATA_LUAR_RS', $isLuarRs);
		$this->db->set('TTKPP_ID_DATA', $param['hiddenTelaahIdKunjungan']);
		$this->db->set('TTKPP_IS_BATAL', '0');
		$this->db->set('TTKPP_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->set('TTKPP_USERINSERT', $this->session->userdata('userid'));
		$this->db->set('TTKPP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TTKPP_USERUPDATE', $this->session->userdata('userid'));
		$this->db->set('TTKPP_KESIMPULAN', $param['telaahKesimpulan']);
		$this->db->set('TTKPP_REKOMENDASI', $param['telaahRekomendasi']);
    	$this->db->insert('TRANS_TELAAH_KES_PEG_K3');
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_complete();
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}			
	}

	public function simpanTHasilPemeriksaani($param) {
		$this->db->trans_begin();
		$kodePegawai = $param['kodePegawai'];
		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$this->db->set('MST_PEGAWAI_MPG_KODE_K3', $kodePegawai);
		$this->db->set('THPK_TGL_PERIKSA', "TO_DATE('{$param['tglHasilPemeriksaan']}', 'DD-MM-YYYY')", FALSE);
		$this->db->set('THPK_SISTOLE', $param['THPK_SISTOLE']);
		$this->db->set('THPK_DIASTOLE', $param['THPK_DIASTOLE']);
		$this->db->set('THPK_BB', $param['THPK_BB']);
		$this->db->set('THPK_TB', $param['THPK_TB']);
		$this->db->set('THPK_LINGKAR_PINGGANG', $param['THPK_LINGKAR_PINGGANG']);
		$this->db->set('THPK_GDS', $param['THPK_GDS']);
		$this->db->set('THPK_KOLESTEROL', $param['THPK_KOLESTEROL']);
		$this->db->set('THPK_KESIMPULAN', $param['THPK_KESIMPULAN']);
		$this->db->set('THPK_REKOMENDASI', $param['THPK_REKOMENDASI']);
		$this->db->set('THPK_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->set('THPK_USERINSERT', $this->session->userdata('userid'));
		$this->db->set('THPK_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('THPK_USERUPDATE', $this->session->userdata('userid'));

		if($param['idHasilPemeriksaanK3'] != ''){
			$this->db->where('THPK_ID',$param['idHasilPemeriksaanK3']);
			$this->db->update('TRANS_HASIL_PEMERIKSAAN_K3');    
		}
		else{
			$nextTtkppId = $this->ora_get_guid();
			$this->db->set('THPK_ID', $nextTtkppId);
			$this->db->insert('TRANS_HASIL_PEMERIKSAAN_K3');
		}
		
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_complete();
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}            
	}

	public function simpanTelaahMandiri($param) {

		$this->db->trans_begin();

		$isLuarRs = '2';

		$kodePegawai = $param['kodePegawai'];
		
		$this->db->set('MST_PEGAWAI_MPG_KODE', $kodePegawai);
		$this->db->set('TTKPP_TANGGAL_TELAAH', 'SYSDATE', FALSE);
		$this->db->set('SET_FILE_SHAR_SERV_SFSSERV_KOD', $param['kodeSettingFtp']);
		$this->db->set('TTKPP_IS_DATA_LUAR_RS', $isLuarRs);
		$this->db->set('TTKPP_ID_DATA', 'telaah_mandiri');
		$this->db->set('TTKPP_IS_BATAL', '0');
		$this->db->set('TTKPP_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->set('TTKPP_USERINSERT', $this->session->userdata('userid'));
		$this->db->set('TTKPP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TTKPP_USERUPDATE', $this->session->userdata('userid'));
		$this->db->set('TTKPP_KESIMPULAN', $param['kesimpulanTelaahMandiri']);
		$this->db->set('TTKPP_REKOMENDASI', $param['rekomendasiTelaahMandiri']);
		if($param['fileName'] != ''){
			$this->db->set('TTKPP_FILE_TELAAH', $param['fileName']);
		}


		if($param['idTelaahMandiri'] != ''){
			$this->db->where('TTKPP_ID_DATA', 'telaah_mandiri');
			$this->db->where('TTKPP_ID',$param['idTelaahMandiri']);
			$this->db->update('TRANS_TELAAH_KES_PEG_K3');	
		}
		else{
			$nextTtkppId = $this->ora_get_guid();
			$this->db->set('TTKPP_ID', $nextTtkppId);
			$this->db->insert('TRANS_TELAAH_KES_PEG_K3');
		}
    	
		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_complete();
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}			
	}

	public function getNamaFileTelaah($idPemeriksaan) {
		$sql = "
			SELECT
				TTKPP.TTKPP_FILE_TELAAH
			FROM TRANS_TELAAH_KES_PEG_K3 TTKPP
			WHERE TTKPP.TTKPP_ID = '$idPemeriksaan'
		";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		return $result['TTKPP_FILE_TELAAH'];
	}

	public function getNamaFileHasilPemeriksaanLuar($idPemeriksaan) {
		$query = $this->db->query("
			SELECT TDKLRSP.TDKLRSP_FILE_HASIL_PERIKSA
			FROM TRANS_DATA_KES_LUAR_RS_PEG TDKLRSP
			WHERE TDKLRSP.TDKLRSP_ID = '$idPemeriksaan'
		");
		$result = $query->row_array();
		return $result['TDKLRSP_FILE_HASIL_PERIKSA'];
	}

	public function getKunjunganLab($idPemeriksaan) {
		$query = $this->db->query("
			SELECT
				TKPAS.TKPAS_ID,
				TKPAS.TKPAS_NOREG NOREG,
				to_char(TKPAS.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI') TGL,
				MINS.MINS_NAMA NAMA_UNIT
			FROM TRANS_KUNJ_PASIEN TKPAS
			JOIN TRANS_WO_PENUNJANG TWPEN ON TWPEN.TRANS_KUNJ_TKPAS_ID_PEN = TKPAS.TKPAS_ID AND NOT TWPEN.TWPEN_ISBATAL = '1'
			LEFT JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TWPEN.MST_UNIT_INSTALASI_MINS_KODE
			WHERE TKPAS.TKPAS_NOREG_ASAL = (SELECT SUB_TKPAS.TKPAS_NOREG FROM TRANS_KUNJ_PASIEN SUB_TKPAS WHERE SUB_TKPAS.TKPAS_ID = $idPemeriksaan)
				AND nvl(TKPAS.TKPAS_ISBATAL, '0') = '0'
				AND TWPEN.MST_UNIT_INSTALASI_MINS_KODE LIKE '0403%'
		");
		$result = $query->result_array();
		return $result;
	}

	public function getKunjunganRadiologi($idPemeriksaan) {
		$query = $this->db->query("
			SELECT
				TKPAS.TKPAS_ID,
				TKPAS.TKPAS_NOREG NOREG,
				to_char(TKPAS.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI') TGL,
				TDWPEN.TDWPEN_ID,
				MPRO.MPRO_NAMA,
				MINS.MINS_NAMA NAMA_UNIT
			FROM TRANS_KUNJ_PASIEN TKPAS
			JOIN TRANS_WO_PENUNJANG TWPEN ON TWPEN.TRANS_KUNJ_TKPAS_ID_PEN = TKPAS.TKPAS_ID AND NOT TWPEN.TWPEN_ISBATAL = '1'
			JOIN TRANS_DET_WO_PENUNJANG TDWPEN ON TDWPEN.TRANS_WO_PENUNJANG_TWPEN_ID = TWPEN.TWPEN_ID AND nvl(TDWPEN.TDWPEN_ISBATAL, '0') = '0'
			JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TDWPEN.MST_PRODUK_MPRO_KODE 
			LEFT JOIN MST_UNIT_INSTALASI MINS ON MINS.MINS_KODE = TWPEN.MST_UNIT_INSTALASI_MINS_KODE
			WHERE TKPAS.TKPAS_NOREG_ASAL = (SELECT SUB_TKPAS.TKPAS_NOREG FROM TRANS_KUNJ_PASIEN SUB_TKPAS WHERE SUB_TKPAS.TKPAS_ID = $idPemeriksaan)
				AND nvl(TKPAS.TKPAS_ISBATAL, '0') = '0'
				AND TWPEN.MST_UNIT_INSTALASI_MINS_KODE LIKE '0407%'
		");
		$result = $query->result_array();
		return $result;
	}

	public function getTelaahById($id_telaah) {
		$query = $this->db->query("
		SELECT * FROM TRANS_TELAAH_KES_PEG_K3 WHERE TTKPP_ID = '".$id_telaah."'
		");
		$sql = "SELECT * FROM TRANS_TELAAH_KES_PEG_K3 WHERE TTKPP_ID = '".$id_telaah."'";
		$result = $query->row_array();
		return $result;
	}

	public function cariNamaPegawai($idSatker = '') {
		$addWhere = "";
		if (!empty($idSatker)) {
			$addWhere = " AND MSU.MSU_KODE = '$idSatker' ";
		}
		$query = $this->db->query("
			SELECT
				TBL.MST_PEGAWAI_MPG_KODE \"kode\",
				TBL.NAMA \"nama\",
				TBL.MPG_NORM \"norm\"
			FROM
			(
				SELECT
					TUP.MST_PEGAWAI_MPG_KODE,
					MPG.MPG_NAMA ||
						CASE WHEN MPG.MPG_NIP IS NOT NULL THEN ' - ' || MPG.MPG_NIP END ||
						CASE WHEN MSU.MSU_NAMA IS NOT NULL THEN ' - ' || MSU.MSU_NAMA END AS NAMA,
					MPG.MPG_NORM,
					row_number() over (PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI DESC) RN
				FROM TRANS_UNIT_PEGAWAI TUP
				JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
				JOIN MST_UNIT MSU ON MSU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
					$addWhere
				WHERE TUP.TUP_ISAKTIF = '1'
					AND TUP.TUP_TGL_SKMULAI < SYSDATE
					AND (TUP.TUP_TGL_SKAKHIR > SYSDATE OR TUP.TUP_TGL_SKAKHIR IS NULL)
			) TBL
			WHERE TBL.RN = 1
		");
		$result = $query->result_array();
		return $result;
	}
}