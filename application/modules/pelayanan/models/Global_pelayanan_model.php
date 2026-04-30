<?php

/**
 * @author Esa Dwi Suryanta 
 * @global laporan_pelayanan_hemodialisa
 * @internal view kepala instalasi hemodialisa
 * @since 3/27/2014
 * @return type
 */
class global_pelayanan_model extends MY_Model {

	private $global_kode_map_perawat = '';
	private $global_is_admin = '';
	private $global_group_unit = '';
	private $global_unit = '';
	private $global_check_is_pegawai_pelaksana = array();
	private $global_check_is_map_poli_pelaksana = array();
	private $global_array_group_unit = array();
	private $kode_tingkat_kelas_1 = 4; //tingkat kelas I
	private $kode_tingkat_kelas_2 = 3;
	private $kode_tingkat_kelas_3 = 2;
	private $kode_tipe_produk_operasi = array('1', '2', '4', '7', '9', '10', '11', '12');

	public function __construct() {
		parent::__construct();
		//$this->db = $this->load->database('pelayanan', TRUE);
		$this->global_kode_map_perawat = '31';
		$this->global_is_admin = $this->session->userdata('isadmin');
		$this->global_group_unit = str_replace('#', "', '", $this->session->userdata('group_unit'));
		$this->global_unit = "'" . $this->global_group_unit . "'";
		$this->global_check_is_pegawai_pelaksana = array('01', '02');
		$this->global_check_is_map_poli_pelaksana = array('01', '02', '03', '06', '09', 'TW', 'OT', 'OP', 'PSM', 'P1', 'DU');
		$this->global_array_group_unit = explode('#', $this->session->userdata('group_unit'));
	}

    public function get_data_kunjungan($idKunjungan) {
        $sql = "SELECT
                    TKP.TKPAS_ID AS IDKUNJ,
                    MP.MPAS_NORM AS NORM,
                    TKP.TKPAS_NOREG AS NOREG,
                    TCB.TCBYR_ID AS TCBID,
                    MP.MPAS_NAMA AS NAMA,
                    MP.MPAS_ALAMAT AS ALAMAT,
                    TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY HH24:MI') AS TGL_REG,
                    MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI,
                    MUI.MINS_DESKRIPSI AS NAMA_SUB_UNIT_INSTALASI,
                    TKP.TKPAS_NO_URUT_DOKTER AS NO_URUT_DOKTER,
                    TKP.TKPAS_IS_DILUAR_KUOTA AS IS_DILUAR_KUOTA,
                    (SELECT CASE WHEN MPG_NICK IS NOT NULL THEN MPG_NICK ELSE MPG_NAMA END FROM MST_PEGAWAI WHERE MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE) AS NAMA_DOKTER
                FROM TRANS_KUNJ_PASIEN TKP 
                JOIN TRANS_CARA_BAYAR TCB ON TCB.TCBYR_NOREG = TKP.TKPAS_NOREG AND TCB.TCBYR_NO_URUT = 1
                JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
                JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                WHERE TKP.TKPAS_ID = '".$idKunjungan."'";
        $res = $this->db->query($sql)->row_array();
        return $res;
    }

	public function loadKepalaHemodialisa() {
		$query = $this->db->query("
            SELECT  MPG_GELAR_DEPAN || ' ' || MPG_NAMA || ' ' || MPG_GELAR_BELAKANG AS MPG_NAMA
                    ,MPG_NIP
            FROM SET_KONSTANTA_TABEL SKT
            INNER JOIN MST_PEGAWAI MP ON MP.MPG_KODE = SKT.SKTBL_VALUE
            WHERE SKT.SKTBL_NAMA_VAR = 'kepala_hemodialisa'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	function infoRs() {
		$where = "";
		if (defined('MRS_ID')) {
			$where .= " AND MRS_ID = ". MRS_ID;
		} else {
			$where .= " AND MRS_ID = 1";
		}
		$query = $this->db->query("
            SELECT *
            FROM MST_RS
            WHERE MRS_ISAKTIF = 1 $where
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadPemeriksaanAwal($kode_kunjungan) {
		$query = $this->db->query("
			SELECT TBL_TKP.*
				,TMD.DTDAKHIR_ID AS KODE_TRANS_DIAGNOSA
				,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'DD-MM-YYYY') AS TANGGAL_DIAGNOSA
				,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'HH24:MI:SS') AS JAM_DIAGNOSA
				,TMD.REF_JNS_DGNS_RJDG_KD AS KODE_JENIS_DIAGNOSA
				,RJD.RJDIAG_NAMA AS NAMA_JENIS_DIAGNOSA
				,TMD.DTDAKHIR_JENIS_KASUS AS KODE_JENIS_KASUS
				,TMD.MST_ICD10CD_MICD10_KD AS KODE_DIAGNOSA_ICD10
				,MICD10.MICD10_PENYAKIT AS NAMA_DIAGNOSA_ICD10
				,TMD.DTDAKHIR_KET_DIAG AS KET_DIAGNOSA_ICD10
			FROM (
				SELECT TMPA.TPAWAL_ID
					,TMPA.TPAWAL_NOREG
					,TKP.TKPAS_NOREG
					,TKP.TKPAS_NOMR
					,TKP.TKPAS_ID
					,INITCAP(TMPA.TPAWAL_ALERGI) AS TPAWAL_ALERGI
					,INITCAP(TMPA.TPAWAL_ALERGI_OBAT) AS TPAWAL_ALERGI_OBAT
					,TMPA.TPAWAL_BB
					,TMPA.TPAWAL_TB
					,TMPA.TPAWAL_IMT
					,TMPA.TPAWAL_TD
					,TMPA.TPAWAL_SUHU
					,TMPA.MST_PEGAWAI_MPG_KODE
					,TRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG) AS MPG_NAMA
					,TMPA.TPAWAL_NADI
					,TMPA.TPAWAL_RESPIRASI
					,COALESCE(TMPA.REF_PENYEBAB_SAKIT_RPS_KODE, TKP.REF_PENYEBAB_SAKIT_RPS_KODE) AS REF_PENYEBAB_SAKIT_RPS_KODE
					,TMPA.TPAWAL_KONDISI_UMUM
					,INITCAP(TMPA.TPAWAL_KESADARAN) AS TPAWAL_KESADARAN
					,INITCAP(TMPA.TPAWAL_CT) AS TPAWAL_CT
					,TMPA.TPAWAL_KEPALA
					,TMPA.TPAWAL_LEHER
					,TMPA.TPAWAL_THORAX
					,TMPA.TPAWAL_EXTREMITAS
					,TMPA.TPAWAL_STATUS_LOCALIS
					,TMPA.REF_JENIS_DIAGNOSA_RJDIAG_KODE
					,TMPA.REF_JENIS_KASUS_RJKS_KODE
					,TMPA.MST_ICD10CODE_MICD10_KODE
					,TMPA.TPAWAL_ABDOMEN
					,TMPA.REF_TINGKAT_GAWAT_RTGWT_KODE
					,INITCAP(TMPA.TPAWAL_KET_DIAG) TPAWAL_KET_DIAG
					,INITCAP(MI.MICD10_PENYAKIT) MICD10_PENYAKIT
					,INITCAP(TPAWAL_ANAMNESA) TPAWAL_ANAMNESA
					,TKP.MST_SMF_MSMF_KODE
					,(
						SELECT TMD.DTDAKHIR_ID
						FROM TRANS_MR_DIAGNOSA TMD
						WHERE COALESCE(TMD.DTDAKHIR_ISBATAL, '0') = '0'
							AND TMD.REF_JNS_DGNS_RJDG_KD = '01'
							AND TMD.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
							AND (
								SELECT COUNT(TUMD.TRANS_MR_DIAG_DTDAKHIR_ID)
								FROM TRANS_UBAH_MR_DIAGNOSA TUMD
								WHERE TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
									AND TUMD.TUMSDIAG_STATUS_UBAH = '2'
								) = 0
						) AS DTDAKHIR_ID
				FROM TRANS_KUNJ_PASIEN TKP
				LEFT JOIN TRANS_MR_PEMERIKSAAN_AWAL TMPA ON TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN MST_ICD10CODE MI ON MI.MICD10_KODE = TMPA.MST_ICD10CODE_MICD10_KODE
				LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPA.MST_PEGAWAI_MPG_KODE
				WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
					AND TKP.TKPAS_ID = '$kode_kunjungan'
				) TBL_TKP
			LEFT JOIN TRANS_MR_DIAGNOSA TMD ON TMD.DTDAKHIR_ID = TBL_TKP.DTDAKHIR_ID
			LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TMD.REF_JNS_DGNS_RJDG_KD
			LEFT JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TMD.MST_ICD10CD_MICD10_KD
            ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadDataMelahirkan($idKunjungan) {
		$query = $this->db->query("
			SELECT TKP.TKPAS_ID
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.TKLAHIR_ID
								ELSE TMKU.TKLAHIR_ID
								END
					ELSE TMKT.TKLAHIR_ID
					END TKLAHIR_ID
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.TKLAHIR_NOMR
								ELSE TMKU.TKLAHIR_NOMR
								END
					ELSE TMKT.TKLAHIR_NOMR
					END TKLAHIR_NOMR
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.TKLAHIR_NOREG
								ELSE TMKU.TKLAHIR_NOREG
								END
					ELSE TMKT.TKLAHIR_NOREG
					END TKLAHIR_NOREG
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.TRNS_KNJ_PSIEN_TKPS_ID
								ELSE TMKU.TRNS_KNJ_PSIEN_TKPS_ID
								END
					ELSE TMKT.TRNS_KNJ_PSIEN_TKPS_ID
					END TRNS_KNJ_PSIEN_TKPS_ID
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TO_CHAR(TMK.TKLAHIR_TGL, 'DD-MM-YYYY')
								ELSE TO_CHAR(TMKU.TKLAHIR_TGL, 'DD-MM-YYYY')
								END
					ELSE TO_CHAR(TMKT.TKLAHIR_TGL, 'DD-MM-YYYY')
					END TGL_LAHIR
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TO_CHAR(TMK.TKLAHIR_TGL, 'HH24:MI:SS')
								ELSE TO_CHAR(TMKU.TKLAHIR_TGL, 'HH24:MI:SS')
								END
					ELSE TO_CHAR(TMKT.TKLAHIR_TGL, 'HH24:MI:SS')
					END JAM_LAHIR
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN COALESCE(TMK.TKLAHIR_IS_RS, 0)
								ELSE COALESCE(TMKU.TKLAHIR_IS_RS, 0)
								END
					ELSE COALESCE(TMKT.TKLAHIR_IS_RS, 0)
					END TKLAHIR_IS_RS
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN COALESCE(TMK.TKLAHIR_IS_DOKTER, 0)
								ELSE COALESCE(TMKU.TKLAHIR_IS_DOKTER, 0)
								END
					ELSE COALESCE(TMKT.TKLAHIR_IS_DOKTER, 0)
					END TKLAHIR_IS_DOKTER
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.MST_PEGAWAI_MPG_KODE
								ELSE TMKU.MST_PEGAWAI_MPG_KODE
								END
					ELSE TMKT.MST_PEGAWAI_MPG_KODE
					END MST_PEGAWAI_MPG_KODE
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG)
								ELSE LTRIM(MPGU.MPG_GELAR_DEPAN || ' ' || INITCAP(MPGU.MPG_NAMA) || ' ' || MPGU.MPG_GELAR_BELAKANG)
								END
					ELSE LTRIM(MPGT.MPG_GELAR_DEPAN || ' ' || INITCAP(MPGT.MPG_NAMA) || ' ' || MPGT.MPG_GELAR_BELAKANG)
					END MPG_NAMA
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.TKLAHIR_MGTS
								ELSE TMKU.TKLAHIR_MGTS
								END
					ELSE TMKT.TKLAHIR_MGTS
					END TKLAHIR_MGTS
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.REF_ONSET_KONSTRAKSI_ROK_KODE
								ELSE TMKU.REF_ONSET_KONSTRAKSI_ROK_KODE
								END
					ELSE TMKT.REF_ONSET_KONSTRAKSI_ROK_KODE
					END REF_ONSET_KONSTRAKSI_ROK_KODE
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.RF_CR_MLHRKN_RCMLHR_KD
								ELSE TMKU.RF_CR_MLHRKN_RCMLHR_KD
								END
					ELSE TMKT.RF_CR_MLHRKN_RCMLHR_KD
					END RF_CR_MLHRKN_RCMLHR_KD
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN RCM.RCMLAHIR_NAMA
								ELSE RCMU.RCMLAHIR_NAMA
								END
					ELSE RCMT.RCMLAHIR_NAMA
					END RCMLAHIR_NAMA
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.RF_KMP_MLHRKN_RKMLHR_KD
								ELSE TMKU.RF_KMP_MLHRKN_RKMLHR_KD
								END
					ELSE TMKT.RF_KMP_MLHRKN_RKMLHR_KD
					END RF_KMP_MLHRKN_RKMLHR_KD
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN RKM.RKMLAHIR_NAMA
								ELSE RKMU.RKMLAHIR_NAMA
								END
					ELSE RKMT.RKMLAHIR_NAMA
					END RKMLAHIR_NAMA
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.TKLAHIR_IS_TRANSFUSI
								ELSE TMKU.TKLAHIR_IS_TRANSFUSI
								END
					ELSE TMKT.TKLAHIR_IS_TRANSFUSI
					END TKLAHIR_IS_TRANSFUSI
				,CASE 
					WHEN TMK.TKLAHIR_ID IS NOT NULL
						OR TMKU.TKLAHIR_ID IS NOT NULL
						THEN CASE 
								WHEN TMK.TKLAHIR_ID IS NOT NULL
									THEN TMK.TKLAHIR_CC_TRANSFUSI
								ELSE TMKU.TKLAHIR_CC_TRANSFUSI
								END
					ELSE TMKT.TKLAHIR_CC_TRANSFUSI
					END TKLAHIR_CC_TRANSFUSI
				,MP.*
				,TKP.TKPAS_IS_PASIEN_PRIVILEGES AS IS_PRIVILEGES
			FROM TRANS_KUNJ_PASIEN TKP
			INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN TRANS_MR_KELAHIRAN TMK ON TMK.TRNS_KNJ_PSIEN_TKPS_ID = TKP.TKPAS_ID
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMK.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_CARA_MELAHIRKAN RCM ON RCM.RCMLAHIR_KODE = TMK.RF_CR_MLHRKN_RCMLHR_KD
			LEFT JOIN REF_KOMP_MELAHIRKAN RKM ON RKM.RKMLAHIR_KODE = TMK.RF_KMP_MLHRKN_RKMLHR_KD
			LEFT JOIN REF_ONSET_KONSTRAKSI ROK ON ROK.ROK_KODE = TMK.REF_ONSET_KONSTRAKSI_ROK_KODE
			LEFT JOIN TRANS_MR_KELAHIRAN TMKU ON TMKU.TKLAHIR_NOREG = TKP.TKPAS_NOREG_ASAL
			LEFT JOIN MST_PEGAWAI MPGU ON MPGU.MPG_KODE = TMKU.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_CARA_MELAHIRKAN RCMU ON RCMU.RCMLAHIR_KODE = TMKU.RF_CR_MLHRKN_RCMLHR_KD
			LEFT JOIN REF_KOMP_MELAHIRKAN RKMU ON RKMU.RKMLAHIR_KODE = TMKU.RF_KMP_MLHRKN_RKMLHR_KD
			LEFT JOIN REF_ONSET_KONSTRAKSI ROKU ON ROKU.ROK_KODE = TMKU.REF_ONSET_KONSTRAKSI_ROK_KODE
			LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
				AND TKPT.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
			LEFT JOIN TRANS_MR_KELAHIRAN TMKT ON TMKT.TRNS_KNJ_PSIEN_TKPS_ID = TKPT.TKPAS_ID
			LEFT JOIN MST_PEGAWAI MPGT ON MPGT.MPG_KODE = TMKT.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_CARA_MELAHIRKAN RCMT ON RCMT.RCMLAHIR_KODE = TMKT.RF_CR_MLHRKN_RCMLHR_KD
			LEFT JOIN REF_KOMP_MELAHIRKAN RKMT ON RKMT.RKMLAHIR_KODE = TMKT.RF_KMP_MLHRKN_RKMLHR_KD
			LEFT JOIN REF_KOMP_MELAHIRKAN RKMT ON RKMT.RKMLAHIR_KODE = TMKT.RF_KMP_MLHRKN_RKMLHR_KD
			WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
				AND TKP.TKPAS_ID = '$idKunjungan'
        ");

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadDataListPasienBayi($idKunjungan) {
		$query = $this->db->query("
			SELECT ROW_NUMBER() OVER () AS NO_URUT
				,TBL_TKP.*
			FROM (
				SELECT DISTINCT TKP.TKPAS_NOREG
					,COALESCE(COALESCE(TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID, TMBLU.TRANS_KUNJ_PASIEN_TKPAS_ID),TMBLT.TRANS_KUNJ_PASIEN_TKPAS_ID) AS KODE_KUNJUNGAN_BAYI
					,COALESCE(COALESCE(TMBL.TMRBL_NOREG_BAYI, TMBLU.TMRBL_NOREG_BAYI),TMBLT.TMRBL_NOREG_BAYI) AS NOREG_BAYI
					,CASE 
						WHEN TMBL.TMRBL_ID IS NOT NULL
							OR TMBLU.TMRBL_ID IS NOT NULL
							THEN CASE 
									WHEN TMBL.TMRBL_ID IS NOT NULL
										THEN TMBL.TMRBL_ID
									ELSE TMBLU.TMRBL_ID
									END
						ELSE TMBLT.TMRBL_ID
						END TMRBL_ID
					,CASE 
						WHEN TMBL.TMRBL_ID IS NOT NULL
							OR TMBLU.TMRBL_ID IS NOT NULL
							THEN CASE 
									WHEN TMBL.TMRBL_ID IS NOT NULL
										THEN TMBL.TMRBL_NOMR_BAYI
									ELSE TMBLU.TMRBL_NOMR_BAYI
									END
						ELSE TMBLT.TMRBL_NOMR_BAYI
						END MPAS_NORM
					,CASE 
						WHEN TMBL.TMRBL_ID IS NOT NULL
							OR TMBLU.TMRBL_ID IS NOT NULL
							THEN CASE 
									WHEN TMBL.TMRBL_ID IS NOT NULL
										THEN CASE 
												WHEN MP.MPAS_GENDER = 'L'
													OR MP.MPAS_GENDER = 'l'
													THEN 'Laki-Laki'
												WHEN MP.MPAS_GENDER = 'P'
													OR MP.MPAS_GENDER = 'p'
													THEN 'Perempuan'
												ELSE '-'
												END
									ELSE CASE 
											WHEN MPU.MPAS_GENDER = 'L'
												OR MPU.MPAS_GENDER = 'l'
												THEN 'Laki-Laki'
											WHEN MPU.MPAS_GENDER = 'P'
												OR MPU.MPAS_GENDER = 'p'
												THEN 'Perempuan'
											ELSE '-'
											END
									END
						ELSE CASE 
								WHEN MPT.MPAS_GENDER = 'L'
									OR MPT.MPAS_GENDER = 'l'
									THEN 'Laki-Laki'
								WHEN MPT.MPAS_GENDER = 'P'
									OR MPT.MPAS_GENDER = 'p'
									THEN 'Perempuan'
								ELSE '-'
								END
						END MPAS_GENDER
					,CASE 
						WHEN TMBL.TMRBL_ID IS NOT NULL
							OR TMBLU.TMRBL_ID IS NOT NULL
							THEN CASE 
									WHEN TMBL.TMRBL_ID IS NOT NULL
										THEN INITCAP(MP.MPAS_NAMA)
									ELSE INITCAP(MPU.MPAS_NAMA)
									END
						ELSE INITCAP(MPT.MPAS_NAMA)
						END MPAS_NAMA
					,CASE 
						WHEN TMBL.TMRBL_ID IS NOT NULL
							OR TMBLU.TMRBL_ID IS NOT NULL
							THEN CASE 
									WHEN TMBL.TMRBL_ID IS NOT NULL
										THEN TKPB.TKPAS_ISBATAL
									ELSE TKPBU.TKPAS_ISBATAL
									END
						ELSE TKPBT.TKPAS_ISBATAL
						END TKPAS_ISBATAL
				FROM TRANS_KUNJ_PASIEN TKP
				LEFT JOIN TRANS_MR_BAYI TMB ON TMB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_MR_BAYI_LAHIR TMBL ON TMBL.TRANS_MR_BAYI_TBAYI_ID = TMB.TBAYI_ID
				LEFT JOIN TRANS_KUNJ_PASIEN TKPB ON TKPB.TKPAS_ID = TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID
				LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TMBL.TMRBL_NOMR_BAYI
				LEFT JOIN TRANS_MR_BAYI TMBU ON TMBU.TBAYI_NOREG_IBU = TKP.TKPAS_NOREG_ASAL
				LEFT JOIN TRANS_MR_BAYI_LAHIR TMBLU ON TMBLU.TRANS_MR_BAYI_TBAYI_ID = TMBU.TBAYI_ID
				LEFT JOIN TRANS_KUNJ_PASIEN TKPBU ON TKPBU.TKPAS_ID = TMBLU.TRANS_KUNJ_PASIEN_TKPAS_ID
				LEFT JOIN MST_PASIEN MPU ON MPU.MPAS_NORM = TMBLU.TMRBL_NOMR_BAYI
				LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
					AND TKPT.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
				LEFT JOIN TRANS_MR_BAYI TMBT ON TMBT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPT.TKPAS_ID
				LEFT JOIN TRANS_MR_BAYI_LAHIR TMBLT ON TMBLT.TRANS_MR_BAYI_TBAYI_ID = TMBT.TBAYI_ID
				LEFT JOIN TRANS_KUNJ_PASIEN TKPBT ON TKPBT.TKPAS_ID = TMBLT.TRANS_KUNJ_PASIEN_TKPAS_ID
				LEFT JOIN MST_PASIEN MPT ON MPT.MPAS_NORM = TMBLT.TMRBL_NOMR_BAYI
				WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
					AND TKP.TKPAS_ID = '" . $idKunjungan . "'
				) TBL_TKP       
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_ambil_bayi_ibu($param) {
		$where = "";

		if (!empty($param['norm'])) {
			$where .= " AND MP.MPAS_NORM_IBU = '" . $param['norm'] . "' ";
		}

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT MP.MPAS_NORM AS NORM
                    ,TKP.TKPAS_ID AS KODE_KUNJUNGAN
                    ,TKP.TKPAS_NOREG AS NOREG
                    ,INITCAP(MP.MPAS_NAMA) AS NAMA
                    ,UPPER(MP.MPAS_GENDER) AS GENDER
                    ,CASE 
                            WHEN UPPER(MP.MPAS_GENDER) = 'L'
                                    THEN 'Laki-Laki'
                            WHEN UPPER(MP.MPAS_GENDER) = 'P'
                                    THEN 'Perempuan'
                            ELSE 'Tidak Tahu'
                            END JENIS_KELAMIN
                    ,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TANGGAL_LAHIR
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    THEN 1
                            ELSE 0
                            END IS_AMBIL
                    ,COALESCE(TMB.TBAYI_NOREG_IBU, '-') AS NOREG_IBU
            FROM MST_PASIEN MP
            INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
            LEFT JOIN TRANS_MR_BAYI_LAHIR TMBL ON TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_MR_BAYI TMB ON TMB.TBAYI_ID = TMBL.TRANS_MR_BAYI_TBAYI_ID
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) = 0
                    AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE <> 01 " . $where . "
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function save_ambil_bayi($data) {
		$kode_transaksi = $this->ora_get_sequence('SC_TRANS_MR_BAYI_LAHIR');
		$this->db->set('tmrbl_id', $kode_transaksi, FALSE);
		$this->db->set('tmrbl_nomr_bayi', $data->NORM);
		$this->db->set('tmrbl_noreg_bayi', $data->NOREG);
		$this->db->set('tmrbl_gender', $data->GENDER);
		$this->db->set('trans_kunj_pasien_tkpas_id', $data->KODE_KUNJUNGAN);
		$this->db->set('trans_mr_bayi_tbayi_id', $data->TBAYI_ID);
		$this->db->set('tmrbl_userupdate', $this->session->userdata('userid'));
		$this->db->set('tmrbl_lastupdate', 'NOW()', FALSE);
		$this->db->insert('trans_mr_bayi_lahir');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function loadDataKehamilan($idKunjungan) {
		$query = $this->db->query("
            SELECT CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMK.THML_ID
                                                    ELSE TMKU.THML_ID
                                                    END
                            ELSE TMKT.THML_ID
                            END THML_ID
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMK.THML_HAMIL_KE
                                                    ELSE TMKU.THML_HAMIL_KE
                                                    END
                            ELSE TMKT.THML_HAMIL_KE
                            END THML_HAMIL_KE
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMK.THML_LAHIR_KE
                                                    ELSE TMKU.THML_LAHIR_KE
                                                    END
                            ELSE TMKT.THML_LAHIR_KE
                            END THML_LAHIR_KE
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMK.THML_ANTENATAL
                                                    ELSE TMKU.THML_ANTENATAL
                                                    END
                            ELSE TMKT.THML_ANTENATAL
                            END THML_ANTENATAL
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TO_CHAR(TMK.THML_TGL_LAHIR_SEBELUM, 'DD-MM-YYYY')
                                                    ELSE TO_CHAR(TMKU.THML_TGL_LAHIR_SEBELUM, 'DD-MM-YYYY')
                                                    END
                            ELSE TO_CHAR(TMKT.THML_TGL_LAHIR_SEBELUM, 'DD-MM-YYYY')
                            END TGL_HAMIL
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TO_CHAR(TMK.THML_TGL_LAHIR_SEBELUM, 'HH24:MI:SS')
                                                    ELSE TO_CHAR(TMKU.THML_TGL_LAHIR_SEBELUM, 'HH24:MI:SS')
                                                    END
                            ELSE TO_CHAR(TMKT.THML_TGL_LAHIR_SEBELUM, 'HH24:MI:SS')
                            END JAM_HAMIL
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMK.THML_ABORSI
                                                    ELSE TMKU.THML_ABORSI
                                                    END
                            ELSE TMKT.THML_ABORSI
                            END THML_ABORSI
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMK.THML_ALASAN_ABORSI
                                                    ELSE TMKU.THML_ALASAN_ABORSI
                                                    END
                            ELSE TMKT.THML_ALASAN_ABORSI
                            END THML_ALASAN_ABORSI
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMK.THML_JML_LAHIR_HIDUP
                                                    ELSE TMKU.THML_JML_LAHIR_HIDUP
                                                    END
                            ELSE TMKT.THML_JML_LAHIR_HIDUP
                            END THML_JML_LAHIR_HIDUP
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMB.TBAYI_ID
                                                    ELSE TMBU.TBAYI_ID
                                                    END
                            ELSE TMBT.TBAYI_ID
                            END TBAYI_ID
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN COALESCE(TMB.TBAYI_IS_GEMELI, 0)
                                                    ELSE COALESCE(TMBU.TBAYI_IS_GEMELI, 0)
                                                    END
                            ELSE COALESCE(TMBT.TBAYI_IS_GEMELI, 0)
                            END TBAYI_IS_GEMELI
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMB.TBAYI_JML_BAYI
                                                    ELSE TMBU.TBAYI_JML_BAYI
                                                    END
                            ELSE TMBT.TBAYI_JML_BAYI
                            END TBAYI_JML_BAYI
                    ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN TMB.TRANS_KEAD_LAHIR_RKL_KODE
                                                    ELSE TMBU.TRANS_KEAD_LAHIR_RKL_KODE
                                                    END
                            ELSE TMBT.TRANS_KEAD_LAHIR_RKL_KODE
                            END TRANS_KEAD_LAHIR_RKL_KODE
                            
                            ,CASE 
                            WHEN TMK.THML_ID IS NOT NULL
                                    OR TMKU.THML_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.THML_ID IS NOT NULL
                                                            THEN RKL.RKL_NAMA
                                                    ELSE RKLU.RKL_NAMA
                                                    END
                            ELSE RKLT.RKL_NAMA
                            END RKL_NAMA
					,UPPER(MPAS.MPAS_GENDER) AS JENIS_KELAMIN 		
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR
            /*part data kunjungan*/
            LEFT JOIN TRANS_MR_KEHAMILAN TMK ON TMK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_MR_BAYI TMB ON TMB.TRANS_KUNJ_PASIEN_TKPAS_ID = TMK.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN REF_KEADAAN_LAHIR RKL ON RKL.RKL_KODE = TMB.TRANS_KEAD_LAHIR_RKL_KODE

             /*part data kunjungan utama*/
            LEFT JOIN TRANS_MR_KEHAMILAN TMKU ON TMKU.THML_NOREG = TKP.TKPAS_NOREG_ASAL
            LEFT JOIN TRANS_MR_BAYI TMBU ON TMBU.TRANS_KUNJ_PASIEN_TKPAS_ID = TMKU.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN REF_KEADAAN_LAHIR RKLU ON RKLU.RKL_KODE = TMBU.TRANS_KEAD_LAHIR_RKL_KODE

            /*part data kunjungan transfer*/
            LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
                    AND TKPT.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
            LEFT JOIN TRANS_MR_KEHAMILAN TMKT ON TMKT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPT.TKPAS_ID
            LEFT JOIN TRANS_MR_BAYI TMBT ON TMBT.TRANS_KUNJ_PASIEN_TKPAS_ID = TMKT.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN REF_KEADAAN_LAHIR RKLT ON RKLT.RKL_KODE = TMBT.TRANS_KEAD_LAHIR_RKL_KODE
            
            /*part data parameter*/
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND TKP.TKPAS_ID = '" . $idKunjungan . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadDataKelahiran($idKunjungan) {
		$query = $this->db->query("
                SELECT  TMBL.TMRBL_ID
                        ,TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID
                        ,TMB.TBAYI_NOMR_IBU
                        ,INITCAP(MP.MPAS_NAMA) TKLAHIR_NAMA_IBU
                        ,INITCAP(MP.MPAS_NAMA_SUTRI) TKLAHIR_NAMA_AYAH
                        ,TMK.TKLAHIR_MGTS
                        ,TMBL.TMRBL_ANAK_KE
                        ,TMBL.TMRBL_BB_LAHIR
                        ,TMBL.TMRBL_PJ_LAHIR
                        ,TMBL.TMRBL_LK_LAHIR
                        ,TMBL.TMRBL_KEADAAN_BAYI
                        ,TMK.RF_CR_MLHRKN_RCMLHR_KD
                        ,TMBL.TMRBL_DIAGNOSA_BAYI
                        ,TMK.TKLAHIR_IS_RS
                        ,TMK.TKLAHIR_IS_DOKTER
                        ,TMK.MST_PEGAWAI_MPG_KODE
                        ,TMBL.TMRBL_NO_SURAT
                        ,TMBL.TMRBL_STATUS_INFEKSI
                        ,TMBL.REF_PNYBAB_INFKS_RPI_KD
                        ,TMBL.TMRBL_STATUS_TUNA
                        ,TMBL.REF_JNS_KTUNA_RJTUNA_KD
                        ,TMBL.REF_SEBAB_KTUNA_RSKTUNA_KD
                        ,TMBL.REF_KMTAN_PRINTL_RKPERI_KD
                        ,RKP.RKPERI_NAMA
                        ,RSM.RSM_NAMA
                        ,RCM.RCMLAHIR_NAMA
                        ,MP.MPG_NAMA
                        ,MP.MPG_GELAR_DEPAN
                        ,MP.MPG_GELAR_BELAKANG
                        ,RPI.RPI_NAMA
                        ,RSK.RSKTUNA_NAMA
                        ,RJK.RJTUNA_NAMA
                        ,TMBL.REF_SEBAB_MNGL_RSM_KODE
                FROM TRANS_MR_BAYI_LAHIR TMBL
                LEFT JOIN TRANS_MR_BAYI TMB ON TMBL.TRANS_MR_BAYI_TBAYI_ID = TMB.TBAYI_ID
                LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TMB.TBAYI_NOMR_IBU
                LEFT JOIN TRANS_MR_KELAHIRAN TMK ON TMB.TBAYI_NOREG_IBU = TMK.TKLAHIR_NOREG
                LEFT JOIN REF_KEMATIAN_PERINATAL RKP ON RKP.RKPERI_KODE = TMBL.REF_KMTAN_PRINTL_RKPERI_KD
                LEFT JOIN REF_SEBAB_MENINGGAL RSM ON RSM.RSM_KODE = TMBL.REF_SEBAB_MNGL_RSM_KODE
                LEFT JOIN REF_CARA_MELAHIRKAN RCM ON RCM.RCMLAHIR_KODE = TMK.RF_CR_MLHRKN_RCMLHR_KD
                LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TMK.MST_PEGAWAI_MPG_KODE
                LEFT JOIN REF_PENYEBAB_INFEKSI RPI ON RPI.RPI_KODE = TMBL.REF_PNYBAB_INFKS_RPI_KD
                LEFT JOIN REF_SEBAB_KETUNAAN RSK ON RSK.RSKTUNA_KODE = TMBL.REF_SEBAB_KTUNA_RSKTUNA_KD
                LEFT JOIN REF_JENIS_KETUNAAN RJK ON RJK.RJTUNA_KODE = TMBL.REF_JNS_KTUNA_RJTUNA_KD
                WHERE TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjungan'        
            ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadInstalasiHierarchy() {
		$query = $this->db->query("
            WITH RECURSIVE MU_HIER AS (
                SELECT MSU_KODE, MSU_PARENT, MSU_NAMA, 0 AS LVL
                FROM MST_UNIT WHERE MSU_PARENT IS NULL
                UNION ALL
                SELECT MU.MSU_KODE, MU.MSU_PARENT, MU.MSU_NAMA, MU_HIER.LVL + 1
                FROM MST_UNIT MU
                INNER JOIN MU_HIER ON MU_HIER.MSU_KODE = MU.MSU_PARENT
            )
            SELECT MSU_KODE
                    ,REPLACE(LPAD('- ', (LVL * 2), '#'), '#', '&nbsp;') || MSU_NAMA AS MSU_NAMA
            FROM MU_HIER
            ORDER BY MSU_KODE
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadNoExtensiHierarchy() {
		$query = $this->db->query("
            WITH RECURSIVE MU_HIER AS (
                SELECT MSU_KODE, MSU_PARENT, 0 AS LVL
                FROM MST_UNIT WHERE MSU_PARENT IS NULL
                UNION ALL
                SELECT MU.MSU_KODE, MU.MSU_PARENT, MU_HIER.LVL + 1
                FROM MST_UNIT MU
                INNER JOIN MU_HIER ON MU_HIER.MSU_KODE = MU.MSU_PARENT
            )
            SELECT  DISTINCT(MINOER_ID) MINOER_ID
                    ,MU.MSU_KODE
                    ,REPLACE(LPAD('- ', (LVL * 2), '#'), '#', '&nbsp;') || MINOER_NAMA_JABSAT AS MINOER_NAMA_JABSAT
            FROM MU_HIER MU
            INNER JOIN MST_INFO_NOEXT_RUANG MINR ON MINR.MST_UNIT_MSU_KODE = MU.MSU_KODE
            ORDER BY MU.MSU_KODE
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadJenisPelayanan($param) {
		$where_arr = array();
		if (!empty($param['kode_unit'])) {

			$where_arr[] = array(
				'value'=>" MUI.MINS_KODE = '" . $param['kode_unit'] . "' ",
				'operator' =>'AND'
			);
		}

		if (!empty($param['exclude_kode_unit'])) {
			$where_arr [] = array(
				'value'=>" MUI.MINS_KODE NOT IN (" . implode(",", $param['exclude_kode_unit']) . ")",
				'operator'=>'AND');
		}

		$where = "WHERE MUI.MINS_PARENT = '0'
		AND MUI.MINS_ISAKTIF = '1'";
		foreach ($where_arr as $key => $value) {
			$where .= $value['operator']." ".$value['value']." ";
		}

		$query = $this->db->query("
            SELECT  MUI.MINS_KODE
                    ,UPPER(MUI.MINS_NAMA) MINS_NAMA
            FROM MST_UNIT_INSTALASI MUI
            ".$where."
            ORDER BY MUI.MINS_NAMA
        ");
		return $query->result_array();
	}
	
	public function loadJenisPelayananSession($param) {
		$where = "";

		if ($this->global_is_admin == '0') {
			// $arrUnitSatkerUser = explode("#", $this->session->userdata('group_all_unit'));
			// //remove duplicates
			// $strUnit = implode('#', array_unique($arrUnitSatkerUser));
			// $strUnit = trim($strUnit, '#');
			
			// $where .= "AND '#' || '$strUnit' || '#' LIKE '%#' || MINS_KODE || '#%'";			

			$userId = $this->session->userdata('userid');
			$where .= "AND F_CEK_HAK_AKSES_INSTALASI(MUI.MINS_KODE,'$userId') = 1";
		}

		if (!empty($param['kode_unit'])) {
			$where .= " AND MUI.MINS_KODE = '" . $param['kode_unit'] . "' ";
		}

		if (!empty($param['exclude_kode_unit'])) {
			$where .= " AND MUI.MINS_KODE NOT IN (" . implode(",", $param['exclude_kode_unit']) . ")";
		}

		$query = $this->db->query("
            SELECT  MUI.MINS_KODE
                    ,UPPER(MUI.MINS_NAMA) MINS_NAMA
            FROM MST_UNIT_INSTALASI MUI
            WHERE MUI.MINS_PARENT = '0'
                    AND MUI.MINS_ISAKTIF = '1' " . $where . "
            ORDER BY MUI.MINS_NAMA
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadProdukComplete($kodeProduk) {
		$query = $this->db->query("
           SELECT   MP.MPRO_KODE
                    ,MP.MPRO_NAMA
            FROM MST_PRODUK MP
            WHERE MP.MPRO_ISAKTIF = '1'
                    AND (
                            LOWER(MP.MPRO_KODE) LIKE LOWER('%" . $kodeProduk . "%')
                            OR LOWER(MP.MPRO_NAMA) LIKE LOWER('%" . $kodeProduk . "%')
                            )
            ORDER BY MP.MPRO_NAMA ASC

           ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataPemeriksaanAwal($param) {
		$query = $this->db->query("
            SELECT  TMPA.TPAWAL_ID
                    ,TMPA.TPAWAL_NOREG
                    ,INITCAP(TMPA.TPAWAL_ALERGI) AS TPAWAL_ALERGI
                    ,INITCAP(TMPA.TPAWAL_ALERGI_OBAT) AS TPAWAL_ALERGI_OBAT
                    ,TMPA.TPAWAL_BB
                    ,TMPA.TPAWAL_TB
                    ,TMPA.TPAWAL_IMT
                    ,TMPA.TPAWAL_TD
                    ,TMPA.TPAWAL_SUHU
                    ,TMPA.MST_PEGAWAI_MPG_KODE
                    ,MPG.MPG_GELAR_DEPAN||' '||INITCAP(MPG.MPG_NAMA)||' '||MPG.MPG_GELAR_BELAKANG AS MPG_NAMA
                    ,TMPA.TPAWAL_NADI
                    ,TMPA.TPAWAL_RESPIRASI
                    ,TMPA.REF_PENYEBAB_SAKIT_RPS_KODE
                    ,TMPA.TPAWAL_KONDISI_UMUM
                    ,INITCAP(TMPA.TPAWAL_KESADARAN) AS TPAWAL_KESADARAN
                    ,INITCAP(TMPA.TPAWAL_CT) AS TPAWAL_CT
                    ,TMPA.TPAWAL_KEPALA
                    ,TMPA.TPAWAL_LEHER
                    ,TMPA.TPAWAL_THORAX
                    ,TMPA.TPAWAL_EXTREMITAS
                    ,TMPA.TPAWAL_STATUS_LOCALIS
                    ,TMPA.REF_JENIS_DIAGNOSA_RJDIAG_KODE
                    ,TMPA.REF_JENIS_KASUS_RJKS_KODE
                    ,TMPA.MST_ICD10CODE_MICD10_KODE
                    ,TMPA.TPAWAL_ABDOMEN
                    ,TMPA.REF_TINGKAT_GAWAT_RTGWT_KODE
                    ,INITCAP(TMPA.TPAWAL_KET_DIAG) TPAWAL_KET_DIAG
                    ,INITCAP(MICD10_PENYAKIT) MICD10_PENYAKIT
                    ,INITCAP(TPAWAL_ANAMNESA) TPAWAL_ANAMNESA
                    ,TKP.MST_SMF_MSMF_KODE 
                    ,MS.MSMF_NAMA
            FROM TRANS_MR_PEMERIKSAAN_AWAL TMPA
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPA.MST_PEGAWAI_MPG_KODE
            LEFT JOIN MST_ICD10CODE MI ON MI.MICD10_KODE = TMPA.MST_ICD10CODE_MICD10_KODE
            LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TKP.MST_SMF_MSMF_KODE 
            WHERE TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['idKunjungan'] . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadDiagnosaIcd10($idKunjungan) {
		$query = $this->db->query("
            SELECT  RJD.RJDIAG_NAMA
                    ,RJK.RJKS_NAMA
                    ,TMD.MST_ICD10CD_MICD10_KD
                    ,MICD10.MICD10_PENYAKIT
                    ,TMD.DTDAKHIR_KET_DIAG
                    ,TMD.DTDAKHIR_USERUPDATE
            FROM TRANS_MR_DIAGNOSA TMD
            INNER JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TMD.REF_JNS_DGNS_RJDG_KD
            INNER JOIN REF_JENIS_KASUS RJK ON RJK.RJKS_KODE = TMD.DTDAKHIR_JENIS_KASUS
            INNER JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TMD.MST_ICD10CD_MICD10_KD
            WHERE TMD.TR_KUNJ_PAS_TKPAS_ID = '$idKunjungan'
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadProsedurIcd9Cm($idKunjungan) {
		$query = $this->db->query("
             SELECT RJT.RJTIND_NAMA
                    ,TO_CHAR(TMCT.TMRCTIND_TGL, 'DD-MM-YYYY HH24:MI:SS') AS TMRCTIND_TGL
                    ,MP.MPRO_NAMA
                    ,TMCT.MST_ICD9CM_MICD9CM_KODE
                    ,MICD9.ICD9CM_KETERANGAN
                    ,TMCT.TMRCTIND_USERUPDATE
            FROM TRANS_MR_CODING_TIND TMCT
            LEFT JOIN REF_JENIS_TINDAKAN RJT ON RJT.RJTIND_KODE = TMCT.REF_JNS_TIND_RJTIND_KODE
            LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TMCT.MST_PRODUK_MPRO_KODE
            LEFT JOIN MST_ICD9CM MICD9 ON MICD9.ICD9CM_KODE = TMCT.MST_ICD9CM_MICD9CM_KODE
            WHERE TMCT.TRANS_KUNJ_TKPAS_ID = '$idKunjungan'
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataInos($idKunjungan) {
		$query = $this->db->query("
           SELECT   DISTINCT TINOS_ID
                    ,TINOS_TGL
                    ,TO_CHAR(TINOS_TGL, 'DD-MM-YYYY HH24:MI') AS TGL_JAM
                    ,TINOS_IS_INFEKSI
                    ,CASE 
                            WHEN TINOS_IS_INFEKSI = '1'
                                    THEN 'Ya'
                            ELSE 'Tidak'
                            END STATUS_INFEKSI
                    ,TINOS_STATUS_BATAL
                    ,CASE 
                            WHEN TINOS_STATUS_BATAL = '1'
                                    THEN 'Ya'
                            ELSE 'Tidak'
                            END STATUS_BATAL
                    ,CASE 
                            WHEN COALESCE(TINOS_STATUS_BATAL, '0') = '1'
                                    THEN '#cc0000'
                            ELSE '#000000'
                            END COLOR
                    ,TINOS_NOREG
                    ,TIN.REF_JNS_INFKS_RJNFK_KD
                    ,RJI.RJINFEK_NAMA
                    ,TIN.REF_STT_PSIN_INO_RSPI_KD
                    ,RSP.RSPI_NAMA
                    ,TIN.REF_PYBB_INFKS_RPI_KD
                    ,RPI.RPI_NAMA
                    ,TIN.TRNS_RNG_RWT_TRRWT_ID
                    ,COALESCE(MR.MSR_NAMA, MUI.MINS_NAMA) RUANG_INOS
                    ,TIN.REF_ALASAN_RALS_KODE
                    ,RA.RALS_NAMA
                    ,TIN.TINOS_KET_BATAL
                    ,TIN.TINOS_USERUPDATE
                    ,TIN.TINOS_NOREG
                    ,CASE 
                            WHEN COALESCE(TIN.TINOS_STATUS_BATAL, '0') = '1'
                                    THEN TIN.TINOS_USERBATAL
                            ELSE COALESCE(TIN.TINOS_USERUPDATE, TIN.TINOS_USERINSERT)
                            END USER_ID
            FROM TRANS_MR_INFEKSI_NOSOKOMIAL TIN
            INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TIN.TRNS_KUNJ_PSIEN_TKPAS_ID
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN MST_USER MU ON MU.MU_USERID = TIN.TINOS_USERUPDATE
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TIN.REF_ALASAN_RALS_KODE
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TIN.TRNS_RNG_RWT_TRRWT_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN REF_PENYEBAB_INFEKSI RPI ON RPI.RPI_KODE = TIN.REF_PYBB_INFKS_RPI_KD
            LEFT JOIN REF_STATUS_PASIEN_INOS RSP ON RSP.RSPI_KODE = TIN.REF_STT_PSIN_INO_RSPI_KD
            LEFT JOIN REF_JENIS_INFEKSI RJI ON RJI.RJINFEK_KODE = TIN.REF_JNS_INFKS_RJNFK_KD
            WHERE TIN.TRNS_KUNJ_PSIEN_TKPAS_ID = '" . $idKunjungan . "'
            ORDER BY TINOS_TGL
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDokterPenanggungJawab($param) {
		$query = $this->db->query("
			SELECT TKP.TKPAS_ID
				,TKP.TKPAS_NOREG
				,TKP.TKPAS_NOMR
				,TMPDP.TMRPJPLY_ID
				,TMPDP.MST_PEG_MPG_KODE
				,MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG AS MPG_NAMA
				,TMPDP.TMRPJPLY_NAMA
				,COALESCE(TMPDP.TMRPJPLY_IS_INPUT_IRM, '0') AS TMRPJPLY_IS_INPUT_IRM
				,(
					SELECT COUNT(*)
					FROM TRANS_MR_PJ_DOKTER_PLY_LAIN TMPDPL
					WHERE COALESCE(TMPDPL.TMRPJPLYL_IS_BATAL, '0') = '0'
						AND TMPDPL.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
					) IS_RABER
			FROM TRANS_KUNJ_PASIEN TKP
			LEFT JOIN (
				SELECT TMPDP.TRANS_KUNJ_TKPAS_ID
					,MIN(TMPDP.TMRPJPLY_ID) AS TMRPJPLY_ID
				FROM TRANS_MR_PJ_DOKTER_PLY TMPDP
				WHERE TMPDP.TRANS_KUNJ_TKPAS_ID = '" . $param['idKunjungan'] . "'
				GROUP BY TMPDP.TRANS_KUNJ_TKPAS_ID
				) TMPDP_SUB ON TMPDP_SUB.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TMRPJPLY_ID = TMPDP_SUB.TMRPJPLY_ID
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPDP.MST_PEG_MPG_KODE
			WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
				AND TKP.TKPAS_ID = '" . $param['idKunjungan'] . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadHistoryDokterPenanggungJawab($param) {
		$query = $this->db->query("
           SELECT TUPP.TUPJPLY_ID
                ,TO_CHAR(TUPP.TUPJPLY_TANGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TUPJPLY_TANGGAL
                ,TUPP.TR_MR_PJ_TMRPJPLY_ID_AWAL
                ,TUPP.MST_PEGAWAI_MPG_KODE_AWAL
                ,CASE 
                        WHEN TUPP.MST_PEGAWAI_MPG_KODE_AWAL IS NOT NULL
                                THEN MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
                        ELSE INITCAP(TUPP.TUPJPLY_NAMA)
                        END MPG_NAMA
                ,RA.RALS_NAMA
                ,INITCAP(TUPP.TUPJPLY_KET_UBAH) TUPJPLY_KET_UBAH
        FROM TRANS_UBAH_PJ_PLY TUPP
        LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TUPP.TR_MR_PJ_TMRPJPLY_ID_AWAL = TMPDP.TMRPJPLY_ID
        LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TUPP.MST_PEGAWAI_MPG_KODE_AWAL
        LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TUPP.REF_ALASAN_RALS_KODE
        WHERE TRANS_KUNJ_TKPAS_ID = '" . $param['idKunjungan'] . "'
        ORDER BY TUPJPLY_TANGGAL DESC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadRegistrasiKeluar($kode_kunjungan) {
		$query = $this->db->query("
			SELECT DISTINCT TRK.TREGKEL_ID AS KODE_TRANSAKSI
				,TRK.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
				,TRK.TREGKEL_NOREG AS NOREG
				,TRK.TREGKEL_NOMR AS NORM
				,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
				,TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY') AS TGL_KELUAR
				,TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'HH24:MI:SS') AS JAM_KELUAR
				,TRK.REF_CARA_KELUAR_RCK_KODE AS KODE_CARA_KELUAR
				,RCK.RCK_NAMA AS NAMA_CARA_KELUAR
				,RCK.RCK_STATUS_RUJUKAN AS KODE_STATUS_RUJUKAN
				,TRK.REF_KEADAAN_KELUAR_RKK_KODE AS KODE_KEADAAN_KELUAR
				,RKK.RKK_NAMA AS NAMA_KEADAAN_KELUAR
				,COALESCE(TRK.TREGKEL_IS_MENINGGAL, '0') AS IS_MENINGGAL
				,TO_CHAR(TRK.TREGKEL_TGLJAM_MENINGGAL, 'DD-MM-YYYY') AS TGL_MENINGGAL
				,TO_CHAR(TRK.TREGKEL_TGLJAM_MENINGGAL, 'HH24:MI:SS') AS JAM_MENINGGAL
				,TRK.REF_SEBAB_MENINGGAL_RSM_KODE AS KODE_SEBAB_MENINGGAL
				,RSM.RSM_NAMA AS NAMA_SEBAB_MENINGGAL
				,TRK.REF_JENIS_DIAGNOSA_RJDIAG_KODE AS KODE_JENIS_DIAGNOSA
				,RJD.RJDIAG_NAMA AS NAMA_JENIS_DIAGNOSA
				,TRK.TREGKEL_DIAGNOSA AS NAMA_DIAGNOSA
				,TRK.MST_ICD10CODE_MICD10_KODE AS KODE_ICD10
				,MICD10.MICD10_PENYAKIT AS NAMA_ICD10
				,TRK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,TRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)) AS NAMA_PEGAWAI
				,TRK.MST_PPKRS_MPPKRS_KODE AS KODE_PPKRS
				,MPPKRS.MPPKRS_NAMA AS NAMA_PPKRS
				,TRK.TREGKEL_POLI_TUJUAN AS POLI_TUJUAN_PPKRS
				,TRK.TREGKEL_KET_DIAG AS KETERANGAN_DIAGNOSA
				,TRK.TREGKEL_NAMA_PPK AS NAMA_PPK
				,TRK.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
				,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
				,TRK.TREGKEL_KET_KELUAR AS KETERANGAN_KELUAR
				,COALESCE(TRK.TREGKEL_IS_BATCH, '0') AS IS_BATCH
				,TRK.TREGKEL_ALASAN AS ALASAN
				,COALESCE(TRK.TREGKEL_IS_JADWAL_PENUNJANG, '0') AS IS_JADWAL_PENUNJANG
				,TRK.TREGKEL_STATUS_KUNJ_BERIKUTNYA AS STATUS_KUNJ_BERIKUTNYA
				,TSKP.TSKP_NO_SURAT_KEMATIAN_LENGKAP AS NO_SURAT_KEMATIAN
				,TO_CHAR(TRM.TRM_TANGGAL_KUNJUNGAN, 'DD-MM-YYYY') AS TGL_KUNJUNGAN_RSM
				,TRM.MST_PPKRS_MPPKRS_KODE AS KODE_PPKRS_RSM
				,MPPKRS_TRM.MPPKRS_NAMA AS NAMA_PPKRS_RSM
				,TRM.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_RSM
				,TRM.REF_PROGNOSIS_RP_KODE AS KODE_PROGNOSIS_RSM
				,TRM.TRM_GAMBAR AS GAMBAR_RSM
				,RP.RP_NAMA AS NAMA_PROGNOSIS_RSM
				,TSKDP.TSKDP_PERTIMBANGAN_SKDP AS PERTIMBANGAN_SKDP
				,MKPR.MKPRS_JENIS AS JENIS_MAP_KELUAR
				,TMPDP.MST_PEG_MPG_KODE AS KODE_DPJP
				,TRIM(MPG_TMPDP.MPG_GELAR_DEPAN || ' ' || MPG_TMPDP.MPG_NAMA || ' ' || MPG_TMPDP.MPG_GELAR_BELAKANG) AS NAMA_DPJP
				,CASE 
					WHEN TSKDP.TSKDP_ID IS NOT NULL
						AND (
							SELECT COUNT(TMD.TR_KUNJ_PAS_TKPAS_ID)
							FROM TRANS_MR_DIAGNOSA TMD
							WHERE COALESCE(TMD.DTDAKHIR_IS_BATAL_DKT, '0') = '0'
								AND TMD.TR_KUNJ_PAS_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
								AND LPAD(TMD.DTDAKHIR_NO_URUT_INPUT_DKT, 2, 0) = '02'
							) > 0
						THEN 1
					ELSE 0
					END IS_SKDP
				,CASE 
					WHEN TRK.TREGKEL_ID IS NOT NULL
						THEN 1
					ELSE 0
					END IS_RESUME_IGD
				,CASE 
					WHEN TRK.TREGKEL_ID IS NOT NULL
						AND TMPDP.TMRPJPLY_ID IS NOT NULL
						AND (
							SELECT COUNT(TMD.TR_KUNJ_PAS_TKPAS_ID)
							FROM TRANS_MR_DIAGNOSA TMD
							WHERE COALESCE(TMD.DTDAKHIR_IS_BATAL_DKT, '0') = '0'
								AND TMD.TR_KUNJ_PAS_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
								AND LPAD(TMD.DTDAKHIR_NO_URUT_INPUT_DKT, 2, 0) = '02'
							) > 0
						THEN 1
					ELSE 0
					END IS_BLANGKO_RAJAL
				,TSKP.TSKP_ID AS KODE_TRANSAKSI_SURAT_KEMATIAN	
				,TSKP.TSKP_STATUS_DIMANDIKAN AS STATUS_DIMANDIKAN		
				,TSKP.TSKP_IS_INFEKSIUS AS IS_INFEKSIUS
				,COALESCE(TSKP.TSKP_IS_PERLU_DIOUTOPSI, '0')	AS IS_PERLU_OTOPSI
				,COALESCE(TSKP.TSKP_IS_KASUS_POLISI, '0') AS IS_KASUS_POLISI
				,TSKP.TSKP_JENIS_INFEKSIUS AS JENIS_INFEKSIUS
				,CASE 
					WHEN TPI.TPIR_ID IS NOT NULL
						THEN 1
					ELSE 0
					END IS_PUNYA_KELUARGA
				,COALESCE(TKP.TKPAS_IS_PRB, '0') AS IS_PRB
				,TCB.TCBYR_KODE_PPK_I AS KODE_PPK_I
				,TCB.TCBYR_NAMA_PPK_I AS NAMA_PPK_I
				,TRM.TRM_ID AS KODE_TRANS_RSM_MEDIS
				,TRBR.TRBRS_ID AS KODE_TRANSAKSI_RUJUK_BALIK_RS
			FROM TRANS_REGISTRASI_KELUAR TRK
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = TRK.REF_CARA_KELUAR_RCK_KODE
			LEFT JOIN REF_KEADAAN_KELUAR RKK ON RKK.RKK_KODE = TRK.REF_KEADAAN_KELUAR_RKK_KODE
			LEFT JOIN REF_SEBAB_MENINGGAL RSM ON RSM.RSM_KODE = TRK.REF_SEBAB_MENINGGAL_RSM_KODE
			LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TRK.REF_JENIS_DIAGNOSA_RJDIAG_KODE
			LEFT JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TRK.MST_ICD10CODE_MICD10_KODE
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TRK.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_PPKRS MPPKRS ON MPPKRS.MPPKRS_KODE = TRK.MST_PPKRS_MPPKRS_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TRK.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN TRANS_RESUME_MEDIS TRM ON TRM.TRANS_KUNJ_PASIEN_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
				AND COALESCE(TRM.TRM_IS_BATAL, '0') = '0'
			LEFT JOIN TRANS_SKDP TSKDP ON TSKDP.TRANS_KUNJ_PAS_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN REF_PROGNOSIS RP ON RP.RP_KODE = TRM.REF_PROGNOSIS_RP_KODE
			LEFT JOIN MST_PPKRS MPPKRS_TRM ON MPPKRS_TRM.MPPKRS_KODE = TRM.MST_PPKRS_MPPKRS_KODE
			LEFT JOIN MAP_KELUAR_PASIEN_RS MKPR ON MKPR.REF_CARA_KELUAR_RCK_KODE = TRK.REF_CARA_KELUAR_RCK_KODE
				AND MKPR.REF_KEADAAN_KELUAR_RKK_KODE = TRK.REF_KEADAAN_KELUAR_RKK_KODE
				AND (
					DATE_TRUNC('day', TRK.TREGKEL_TGLJAM_KELUAR) BETWEEN DATE_TRUNC('day', MKPR.MKPRS_TGL_AWAL)
						AND DATE_TRUNC('day', MKPR.MKPRS_TGL_AKHIR)
					)
			LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID   
			LEFT JOIN MST_PEGAWAI MPG_TMPDP ON MPG_TMPDP.MPG_KODE = TMPDP.MST_PEG_MPG_KODE		
			LEFT JOIN TRANS_SURAT_KEMATIAN_PAS TSKP ON TSKP.TRANS_KUNJ_PASIEN_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID AND TSKP.TSKP_ISBATAL = '0'
			LEFT JOIN TRANS_PIC_IRNA TPI ON TPI.TRANS_KUNJ_PASIEN_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN TRANS_CARA_BAYAR TCB ON TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN TRANS_RUJUK_BALIK_RS TRBR ON TRBR.TRANS_KUNJ_PASIEN_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
				AND COALESCE(TRBR.TRBRS_ISBATAL, '0') = '0'
			WHERE TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $this->db->escape($kode_kunjungan) . "
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDiagnosaMeninggalRegistrasiKeluar($idKunjungan) {
		$query = $this->db->query("
            SELECT  TDM.REF_JNS_DGNS_RJDG_KD
                    ,RJD.RJDIAG_NAMA
                    ,TDM.MST_ICD10CD_MICD10_KD
                    ,MICD10.MICD10_PENYAKIT
                    ,INITCAP(TDM.TDIAGM_KET_DIAG) AS TDIAGM_KET_DIAG
                    ,TDM.TDIAGM_USERUPDATE
            FROM TRANS_DIAGNOSA_MENINGGAL TDM
            LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TDM.REF_JNS_DGNS_RJDG_KD
            LEFT JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TDM.MST_ICD10CD_MICD10_KD
            WHERE TDM.TR_KUNJ_PAS_TKPAS_ID = '$idKunjungan'
                    ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataMelahirkanRiwayat($idKunjungan) {
		$query = $this->db->query("
            SELECT  TMK.TKLAHIR_ID
                    ,TO_CHAR(TMK.TKLAHIR_TGL, 'DD-MM-YYYY') AS TGL_LAHIR
                    ,TO_CHAR(TMK.TKLAHIR_TGL, 'HH24:MI:SS') AS JAM_LAHIR
                    ,TMK.TKLAHIR_IS_RS
                    ,TMK.TKLAHIR_IS_DOKTER
                    ,MP.MPG_GELAR_DEPAN
                    ,MP.MPG_GELAR_BELAKANG
                    ,MP.MPG_NAMA
                    ,TMK.TKLAHIR_MGTS
                    ,RCM.RCMLAHIR_NAMA
                    ,RKM.RKMLAHIR_NAMA
                    ,TMK.TKLAHIR_IS_TRANSFUSI
                    ,TMK.TKLAHIR_CC_TRANSFUSI
                    ,TMKL.THML_ID
                    ,TMKL.THML_HAMIL_KE
                    ,TMKL.THML_LAHIR_KE
                    ,TMKL.THML_ANTENATAL
                    ,TO_CHAR(TMKL.THML_TGL_LAHIR_SEBELUM, 'DD-MM-YYYY') AS TGL_HAMIL
                    ,TO_CHAR(TMKL.THML_TGL_LAHIR_SEBELUM, 'HH24:MI:SS') AS JAM_HAMIL
                    ,TMKL.THML_ABORSI
                    ,TMKL.THML_ALASAN_ABORSI
                    ,THML_JML_LAHIR_HIDUP
                    ,TMB.TBAYI_IS_GEMELI
                    ,TMB.TBAYI_JML_BAYI
                    ,RKL.RKL_NAMA
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN TRANS_MR_KELAHIRAN TMK ON TMK.TRNS_KNJ_PSIEN_TKPS_ID = TKP.TKPAS_ID
            LEFT JOIN REF_KOMP_MELAHIRKAN RKM ON RKM.RKMLAHIR_KODE = TMK.RF_KMP_MLHRKN_RKMLHR_KD
            LEFT JOIN REF_CARA_MELAHIRKAN RCM ON RCM.RCMLAHIR_KODE = TMK.RF_CR_MLHRKN_RCMLHR_KD
            LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TMK.MST_PEGAWAI_MPG_KODE
            LEFT JOIN TRANS_MR_KEHAMILAN TMKL ON TMKL.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_MR_BAYI TMB ON TMB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN REF_KEADAAN_LAHIR RKL ON RKL.RKL_KODE = TMB.TRANS_KEAD_LAHIR_RKL_KODE
            WHERE TKP.TKPAS_ID = '$idKunjungan'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadDataCetakanTindakanMedis($cari) {
		$where = '';
		if (!empty($cari['kodeRuang'])) {
			$where .= " AND TPP.MST_UNIT_INSTALASI_MINS_KODE LIKE '" . $cari['kodeRuang'] . "%' ";
		}
		$query = $this->db->query("
            SELECT *
            FROM (
                    SELECT MAIN_TPP.*
                            ,SUB_TPP.TPPAS_HARGA
                    FROM (
                            SELECT TPPLY.MST_PEG_MPG_KODE
                                    ,TPP.MST_PRODUK_MPRO_KODE
                                    ,MPRO_NAMA
                                    ,MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG AS MPG_NAMA
                                    ,SUM(TPP.TPPAS_QTY) AS TPPAS_QTY
                            FROM TRANS_PELAYANAN_PASIEN TPP
                            LEFT JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
                            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
                            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0  " . $where . "
                                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $cari['idKunjungan'] . "'
                            GROUP BY TPPLY.MST_PEG_MPG_KODE
                                    ,TPP.MST_PRODUK_MPRO_KODE
                                    ,MPRO.MPRO_NAMA
                                    ,MPG.MPG_NAMA
                                    ,MPG.MPG_GELAR_DEPAN
                                    ,MPG.MPG_GELAR_BELAKANG
                            ORDER BY TPP.MST_PRODUK_MPRO_KODE ASC
                            ) MAIN_TPP
                    LEFT JOIN (
                            SELECT SUM(TPP.TPPAS_HARGA) AS TPPAS_HARGA
                                    ,TPP.MST_PRODUK_MPRO_KODE
                            FROM TRANS_PELAYANAN_PASIEN TPP
                            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0  " . $where . "
                                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $cari['idKunjungan'] . "'
                            GROUP BY TPP.MST_PRODUK_MPRO_KODE
                            ORDER BY TPP.MST_PRODUK_MPRO_KODE ASC
                            ) SUB_TPP ON SUB_TPP.MST_PRODUK_MPRO_KODE = MAIN_TPP.MST_PRODUK_MPRO_KODE
                    WHERE MAIN_TPP.MST_PEG_MPG_KODE IS NOT NULL

                    UNION

                    SELECT MAIN_TPP.*
                            ,SUB_TPP.TPPAS_HARGA
                    FROM (
                            SELECT TPPLY.MST_PEG_MPG_KODE
                                    ,TPP.MST_PRODUK_MPRO_KODE
                                    ,MPRO_NAMA
                                    ,MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG AS MPG_NAMA
                                    ,SUM(TPP.TPPAS_QTY) AS TPPAS_QTY
                            FROM TRANS_PELAYANAN_PASIEN TPP
                            LEFT JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
                            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
                            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0  " . $where . "
                                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $cari['idKunjungan'] . "'
                            GROUP BY TPPLY.MST_PEG_MPG_KODE
                                    ,TPP.MST_PRODUK_MPRO_KODE
                                    ,MPRO.MPRO_NAMA
                                    ,MPG.MPG_NAMA
                                    ,MPG.MPG_GELAR_DEPAN
                                    ,MPG.MPG_GELAR_BELAKANG
                            ORDER BY TPP.MST_PRODUK_MPRO_KODE ASC
                            ) MAIN_TPP
                    LEFT JOIN (
                            SELECT SUM(TPP.TPPAS_HARGA) AS TPPAS_HARGA
                                    ,TPP.MST_PRODUK_MPRO_KODE
                            FROM TRANS_PELAYANAN_PASIEN TPP
                            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0 " . $where . "
                                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $cari['idKunjungan'] . "'
                            GROUP BY TPP.MST_PRODUK_MPRO_KODE
                            ORDER BY TPP.MST_PRODUK_MPRO_KODE ASC
                            ) SUB_TPP ON SUB_TPP.MST_PRODUK_MPRO_KODE = MAIN_TPP.MST_PRODUK_MPRO_KODE
                    WHERE MAIN_TPP.MST_PEG_MPG_KODE IS NULL 
                    )
            ORDER BY MST_PRODUK_MPRO_KODE ASC  
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataPersonalCetakanTindakanMedis($cari) {
		$where = '';
		if (!empty($cari['kodeRuang'])) {
			$where .= " AND TRR2.MST_RUANG_MSR_KODE = '" . $cari['kodeRuang'] . "' ";
		}
		$query = $this->db->query("
            SELECT  TKP.TKPAS_NOMR
                    ,TKP.TKPAS_NOREG
                    ,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE
                    ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD/MM/YYYY HH24:MI:SS') AS TKPAS_TGL_REG
                    ,INITCAP(MP.MPAS_NAMA) MPAS_NAMA
                    ,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS MPAS_TGL_LHR
                    ,DATE_TRUNC('day', ((DATE_TRUNC('day', NOW()) - DATE_TRUNC('day', MP.MPAS_TGL_LHR)) / 365.25), 0) UMUR
                    ,INITCAP(MP.MPAS_ALAMAT) MPAS_ALAMAT
                    ,COALESCE(MR.MSR_NAMA, MUI.MINS_NAMA) AS POLIKLINIK_RUANG
                    ,COALESCE(RK1.RKLS_NAMA, RK2.RKLS_NAMA) AS NAMA_KELAS
                    ,COALESCE(MR_ASAL.MSR_NAMA, MUI.MINS_NAMA) AS POLIKLINIK_RUANG_ASAL
                    ,COALESCE(RK_ASAL_TITIP.RKLS_NAMA, RK_ASAL.RKLS_NAMA) AS NAMA_KELAS_ASAL
                    ,RCB_KODE
                    ,RCB_NAMA
                    ,INITCAP(TMPA.TPAWAL_KET_DIAG) TPAWAL_KET_DIAG
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN (
                    SELECT tcb.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,STRING_AGG(b.RCB_NAMA::TEXT, ', ' ORDER BY b.RCB_NAMA) RCB_NAMA
                            ,STRING_AGG(b.RCB_KODE::TEXT, ', ' ORDER BY b.RCB_KODE) RCB_KODE
                    FROM TRANS_CARA_BAYAR tcb
                    INNER JOIN REF_CARA_BAYAR b ON tcb.REF_CR_BYR_RCB_KODE = b.RCB_KODE
                    GROUP BY tcb.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TCB ON TKP.TKPAS_ID_UTAMA = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN TRANS_MR_PEMERIKSAAN_AWAL TMPA ON TMPA.TPAWAL_NOREG = TKP.TKPAS_NOREG
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN REF_KELAS RK1 ON RK1.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
            LEFT JOIN REF_KELAS RK2 ON RK2.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
            LEFT JOIN TRANS_WO_OPERASI TWO ON TWO.TR_KUNJ_PAS_TKPAS_ID_OPR = TKP.TKPAS_ID AND TWO.TWOPR_JENIS_WO = '1'
            LEFT JOIN TRANS_RUANG_RAWAT TRR_ASAL ON TRR_ASAL.TRRWT_ID = TWO.TRANS_RUANG_RAWAT_TRRWT_ID
            LEFT JOIN MST_RUANG MR_ASAL ON MR_ASAL.MSR_KODE = TRR_ASAL.MST_RUANG_MSR_KODE
            LEFT JOIN REF_KELAS RK_ASAL ON RK_ASAL.RKLS_KODE = TRR_ASAL.REF_KELAS_RKLS_KODE
            LEFT JOIN REF_KELAS RK_ASAL_TITIP ON RK_ASAL_TITIP.RKLS_KODE = TRR_ASAL.REF_KLS_RLKS_KODE_TITIP
            WHERE COALESCE(TRR.TRRWT_ID, 0) = (
                            SELECT COALESCE(MAX(TRR2.TRRWT_ID), 0)
                            FROM TRANS_RUANG_RAWAT TRR2
                            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR2.MST_RUANG_MSR_KODE
                            WHERE TRR2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                                    AND (
                                            TRR2.TRRWT_ISBATAL IS NULL
                                            OR TRR2.TRRWT_ISBATAL = '0'
                                            ) " . $where . "
                            )
                    AND TKP.TKPAS_ID = '" . $cari['idKunjungan'] . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadRuangTindakanMedis($idKunjungan) {
		$query = $this->db->query("
			SELECT DISTINCT MR.MSR_KODE AS KODE_RUANG
				,MR.MSR_NAMA AS NAMA_RUANG
				,MUI.MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
			FROM TRANS_RUANG_RAWAT TRR
			INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MR.MST_UNIT_INST_MINS_KD_REF
			WHERE COALESCE(TRR.TRRWT_ISBATAL, '0') = '0'
				AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $idKunjungan . "'
			ORDER BY MR.MSR_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadInputTindakan($param) {
		$where = "";
		if (isset($param['kodeFilterBulan'])) {
			if (!empty($param['kodeFilterBulan'])) {
				$where .= " AND TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM') = '" . $param['kodeFilterBulan'] . "' ";
			}
		}
		$query = $this->db->query("
            SELECT TPP.TPPAS_ID
                ,TPPLY.TPPLY_ID
                ,TPP.TPPAS_NOREG
                ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY HH24:MI') AS TPPAS_TGL_PLY
                ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY') AS TGL_PLY
                ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'HH24:MI') AS JAM_PLY
                ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'YYYYMMDDHH24MI') AS TGL_PELAYANAN
                ,MUI.MINS_NAMA
                ,MP.MPRO_KODE
                ,TPP.MST_PRODUK_MPRO_KODE
                ,MP.MPRO_NAMA
                ,CASE 
                        WHEN MP.REF_FRM_TND_RFTIND_KD IS NOT NULL
                                OR MP.REF_JNS_TENAGAKERJA_KD IS NOT NULL
                                THEN MP.REF_FRM_TND_RFTIND_KD || '_' || MP.REF_JNS_TENAGAKERJA_KD
                        ELSE NULL
                        END RFTIND_KODE_DEFAULT
                ,COALESCE(MP.MPRO_INPUT_MANUAL, 0) MPRO_INPUT_MANUAL
                ,RKT.RKTIND_NAMA
                ,TPP.TPPAS_HARGA
                ,TPPLY.REF_FRM_TND_RFTIND_KD
                ,RFT.RFTIND_NAMA
                ,TPPLY.MST_PEG_MPG_KODE
                ,CASE 
                        WHEN TPPLY.REF_FRM_TND_RFTIND_KD IS NOT NULL
                                THEN CASE 
                                                WHEN MPG.MPG_GELAR_DEPAN IS NOT NULL
                                                        THEN RFT.RFTIND_NAMA || '/' || MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
                                                ELSE RFT.RFTIND_NAMA || '/' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
                                                END
                        ELSE NULL
                        END MPG_NAMA
                ,MP.REF_FRM_TND_RFTIND_KD AS IS_REQUIRED
                ,TPPLY.TPPLY_ISPERSEN
                ,TPPLY.TPPLY_DISKON
                ,TPP.TPPAS_IS_CITO
                ,TPP.TPPAS_STATUS_BATAL
                ,TPP.REF_ALASAN_RALS_KODE
                ,RA.RALS_NAMA
                ,TPP.TPPAS_KET_BATAL
                ,TPPLY.TPPLY_USERUPDATE
                ,PELAKSANA.PEL AS PEL
                ,THUTJ.THUTJ_ID
                ,DTHUTJ.DTHUTJ_ID
                ,COALESCE(DTHUTJ.DTHUTJ_TGH_JSRS, 0) AS DTHUTJ_TGH_JSRS
                ,COALESCE(DTHUTJ.DTHUTJ_TGH_JSBHP, 0) AS DTHUTJ_TGH_JSBHP
                ,COALESCE(DTHUTJ.DTHUTJ_TGH_JSALAT, 0) AS DTHUTJ_TGH_JSALAT
                ,COALESCE(DTHUTJ.DTHUTJ_TGH_JPOPERATOR, 0) AS DTHUTJ_TGH_JPOPERATOR
                ,COALESCE(DTHUTJ.DTHUTJ_TGH_JPANESTHESI, 0) AS DTHUTJ_TGH_JPANESTHESI
                ,COALESCE(DTHUTJ.DTHUTJ_TGH_JPPARAMEDIK, 0) AS DTHUTJ_TGH_JPPARAMEDIK
                ,TBL_TDP.TDP_ID
                ,TBL_TDP.MST_DIV_PLY_MDPLY_KODE
                ,TBL_TDP.MDPLY_NAMA
                ,INITCAP(TPP.TPPAS_KETERANGAN) AS TPPAS_KETERANGAN
        FROM TRANS_PELAYANAN_PASIEN TPP
        LEFT JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
        LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
        LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
        LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TPP.REF_ALASAN_RALS_KODE
        LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
        LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TPP.MST_UNIT_INSTALASI_MINS_KODE
        LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MP.REF_KLAS_TIND_RKTIND_KODE
        LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
        LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = TPPLY.REF_FRM_TND_RFTIND_KD
        LEFT JOIN TRANS_HIST_UBAH_TGH_JMN THUTJ ON THUTJ.TRANS_PLYPAS_TPPAS_ID = TPP.TPPAS_ID
                AND THUTJ.THUTJ_ISAKTIF = '1'
        LEFT JOIN DET_TRANS_HIST_UBAH_TGH_JMN DTHUTJ ON DTHUTJ.TR_HIST_UB_TG_JMN_THUTJ_ID = THUTJ.THUTJ_ID
        LEFT JOIN (
                SELECT TRN_PLYNN_PSN_TPPAS_ID
                        ,count(TRN_PLYNN_PSN_TPPAS_ID) AS PEL
                FROM TRANS_PELAYANAN_PASIEN TPP
                INNER JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
                WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['idKunjungan'] . "' " . $where . "
                GROUP BY TRN_PLYNN_PSN_TPPAS_ID
                ) PELAKSANA ON PELAKSANA.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
        LEFT JOIN (
                SELECT TPP.TPPAS_ID
                        ,STRING_AGG(TDP.TDP_ID::TEXT, ',' ORDER BY TDP.TDP_ID ASC) AS TDP_ID
                        ,STRING_AGG(TDP.MST_DIV_PLY_MDPLY_KODE::TEXT, ',' ORDER BY TDP.TDP_ID ASC) AS MST_DIV_PLY_MDPLY_KODE
                        ,STRING_AGG(MDP.MDPLY_NAMA::TEXT, ' , ' ORDER BY TDP.TDP_ID ASC) AS MDPLY_NAMA
                FROM TRANS_PELAYANAN_PASIEN TPP
                INNER JOIN TRANS_DIVISI_PASIEN TDP ON TDP.TRANS_PLY_PAS_TPPAS_ID = TPP.TPPAS_ID
                INNER JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TDP.MST_DIV_PLY_MDPLY_KODE
                WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['idKunjungan'] . "' " . $where . "
                GROUP BY TPP.TPPAS_ID
                ) TBL_TDP ON TBL_TDP.TPPAS_ID = TPP.TPPAS_ID
        WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['idKunjungan'] . "'
                AND REF_KATEGORI_PLY_RKPL_KODE = 1 " . $where . "
        ORDER BY TPP.TPPAS_TGL_PLY ASC
                ,TPP.TPPAS_ID ASC
                ,TPPLY.TPPLY_ID ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function dataLastBayar($idKunjungan) {
		$query = $this->db->query("
            SELECT CASE 
                            WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                                    THEN TP.TGL_BAYAR
                            ELSE TPU.TGL_BAYAR
                            END TGL_BAYAR
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
            LEFT JOIN (
                    SELECT TP.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,MAX(TO_CHAR(TP.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')) AS TGL_BAYAR
                    FROM TRANS_PEMBAYARAN TP
                    WHERE COALESCE(TP.TPBYR_ISBATAL, 0) = 0
                            AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
                    GROUP BY TP.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN (
                    SELECT TPU.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,MAX(TO_CHAR(TPU.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')) AS TGL_BAYAR
                    FROM TRANS_PEMBAYARAN TPU
                    WHERE COALESCE(TPU.TPBYR_ISBATAL, 0) = 0
                            AND TPU.TPBYR_JENIS_PEMBAYARAN = '2'
                    GROUP BY TPU.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TPU ON TPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPU.TKPAS_ID
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND COALESCE(TKPU.TKPAS_ISBATAL, 0) = 0
                    AND TKP.TKPAS_ID = '" . $idKunjungan . "' 
        ");
		return $query;
	}

	public function checkKodeCaraBayar($noreg) {
		$query = $this->db->query("
            SELECT COALESCE(TCB.TCBYR_ID,TCB2.TCBYR_ID) AS TCBYR_ID  
            FROM TRANS_KUNJ_PASIEN
            LEFT JOIN TRANS_CARA_BAYAR TCB ON TRANS_KUNJ_PASIEN.TKPAS_NOREG = TCB.TCBYR_NOREG AND NOW() >= TCB.TCBYR_TGL_AWAL AND NOW() <= COALESCE(TCB.TCBYR_TGL_AKHIR,NOW()+1) AND (TCB.TCBYR_NO_URUT = 1 OR TCB.TCBYR_NO_URUT IS NULL)
            LEFT JOIN TRANS_CARA_BAYAR TCB2 ON TRANS_KUNJ_PASIEN.TKPAS_NOREG_ASAL = TCB2.TCBYR_NOREG AND NOW() >= TCB2.TCBYR_TGL_AWAL AND NOW() <= COALESCE(TCB2.TCBYR_TGL_AKHIR,NOW()+1) AND (TCB2.TCBYR_NO_URUT = 1 OR TCB2.TCBYR_NO_URUT IS NULL)
            WHERE TRANS_KUNJ_PASIEN.TKPAS_NOREG = '" . $noreg . "' LIMIT 1 -- AND ROWNUM removed 
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadExistTindakan($idKunjungan, $kodeProduk, $tanggalTindakan) {
		$query = $this->db->query("
           SELECT *
                FROM TRANS_PELAYANAN_PASIEN
                WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $idKunjungan . "'
                        AND MST_PRODUK_MPRO_KODE = '" . $kodeProduk . "'
                        AND TPPAS_TGL_PLY = TO_DATE('" . $tanggalTindakan . "', 'DD-MM-YYYY HH24:MI:SS')
                        AND (
                                TPPAS_STATUS_BATAL IS NULL
                                OR TPPAS_STATUS_BATAL = '0'
                                )
        ");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function loadMappingPosisiPelaksana($kodeProduk) {
		$query = $this->db->query("
            SELECT MPRO.MPRO_KODE
                    ,MPRO.MPRO_NAMA
                    ,CASE 
                            WHEN MPRO.REF_FRM_TND_RFTIND_KD IS NOT NULL
                                    OR MPRO.REF_JNS_TENAGAKERJA_KD IS NOT NULL
                                    THEN MPRO.REF_FRM_TND_RFTIND_KD || '_' || MPRO.REF_JNS_TENAGAKERJA_KD
                            ELSE NULL
                            END REF_FRM_TND_RFTIND_KD
            FROM MST_PRODUK MPRO
            WHERE MPRO.MPRO_ISAKTIF = '1'
            AND MPRO_KODE = '" . $kodeProduk . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadPosisiPelaksanaByMapping($cari = array()) {
		$where = '';
		if (!empty($cari['kodeMappingPosisi']) && $cari['kodeMappingPosisi']) {
			$explode_mapping_posisi = explode('_', $cari['kodeMappingPosisi']);
			if ($explode_mapping_posisi) {
				$explode_posisi = explode('|', $explode_mapping_posisi[0]);
				$count_posisi = count($explode_posisi);
				if ($count_posisi > 1) {
					$where .= " AND (";
					for ($i = 0; $i < $count_posisi; $i++) {
						if ($i == 0) {
							$where .= " RFTIND_KODE = '" . $explode_posisi[$i] . "' ";
						} else {
							$where .= " OR RFTIND_KODE = '" . $explode_posisi[$i] . "' ";
						}
					}
					$where .= " )";
				} else {
					for ($i = 0; $i < $count_posisi; $i++) {
						$where .= " AND RFTIND_KODE = '" . $explode_posisi[$i] . "'";
					}
				}
			}
		}
		if (!empty($cari['kodePosisi'])) {
			$where .= " AND RFTIND_KODE = '" . $cari['kodePosisi'] . "' ";
		}
		$query = $this->db->query("
           SELECT RFT.RFTIND_KODE
                    ,RFT.RFTIND_NAMA
                    ,COALESCE(RFT.RFTIND_IS_DOKTER, 0) AS RFTIND_IS_DOKTER
                    ,COALESCE(RFT.RFTIND_IS_RESIDEN, 0) AS RFTIND_IS_RESIDEN
            FROM REF_FORMASI_TINDAKAN RFT
            WHERE RFT.RFTIND_ISAKTIF = '1'
                    AND RFT.RFTIND_IS_PLY = '1' " . $where . "
            ORDER BY RFT.RFTIND_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadPelaksanaTindakan($param) {
		$where = "";
		if (in_array($param['kodePosisi'], $this->global_check_is_pegawai_pelaksana)) {
			if ($param['kodeMappingPosisi']) {
				$explode_mapping_posisi = explode('_', $param['kodeMappingPosisi']);
				if ($explode_mapping_posisi[1]) {
					$explode_mapping_pelaksana = explode('|', $explode_mapping_posisi[1]);
					$count_pelaksana = count($explode_mapping_pelaksana);
					if ($count_pelaksana > 1) {
						$where .= " AND (";
						for ($i = 0; $i < $count_pelaksana; $i++) {
							if ($i == 0) {
								$where .= " TK.REF_JNS_TNGKRJ_RJKTK_KODE = '" . $explode_mapping_pelaksana[$i] . "' ";
							} else {
								$where .= " OR TK.REF_JNS_TNGKRJ_RJKTK_KODE = '" . $explode_mapping_pelaksana[$i] . "' ";
							}
						}
						$where .= " )";
					} else {
						for ($i = 0; $i < $count_pelaksana; $i++) {
							$where .= " AND TK.REF_JNS_TNGKRJ_RJKTK_KODE = '" . $explode_mapping_pelaksana[$i] . "' ";
						}
					}
					$where .= " AND TK.TKTK_ISAKTIF = '1' ";
				}
			}
		}
		if ($param['kodePosisi']) {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE = '" . $param['kodePosisi'] . "'";
		}
		if ($param['kodePoliklinik']) {
			if (in_array($param['kodePosisi'], $this->global_check_is_map_poli_pelaksana)) {
				$where .= " AND (MDUI.MST_INSTALASI_MINS_KODE = '" . substr($param['kodePoliklinik'], 0, 2) . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . substr($param['kodePoliklinik'], 0, 4) . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . substr($param['kodePoliklinik'], 0, 6) . "' ) ";
				$where .= " AND MDUI.MDUI_ISAKTIF = '1' ";
			}
		}
		$query = $this->db->query("
            SELECT DISTINCT(MPG.MPG_KODE) AS MPG_KODE
                    ,MPG.MPG_NAMA AS MPG_NAMA_PEGAWAI
                    ,CASE 
                            WHEN MPG.MPG_GELAR_DEPAN IS NOT NULL
                                    THEN MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || MPG.MPG_GELAR_BELAKANG
                            ELSE INITCAP(MPG.MPG_NAMA) || MPG.MPG_GELAR_BELAKANG
                            END MPG_NAMA
            FROM MST_PEGAWAI MPG
            INNER JOIN MAP_FORMASI_DKT MFD ON MFD.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
            LEFT JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MPG.MPG_KODE
            LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
            LEFT JOIN MAP_DOKTER_UNIT_INSTALASI MDUI ON MDUI.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
            WHERE MPG.MPG_ISAKTIF = '1' 
            AND MFD.MFDR_ISAKTIF = '1' " . $where . "
            ORDER BY MPG_NAMA_PEGAWAI    
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataMappingPosisi($idKunjungan) {
		$query = $this->db->query("
            SELECT MFD.REF_FORMASI_TIND_RFTIND_KODE
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN MAP_FORMASI_DKT MFD ON MFD.MST_PEGAWAI_MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
            WHERE TKP.TKPAS_ID = '" . $idKunjungan . "'
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadGeneralProsedurMasuk() {
		$query = $this->db->query("
             SELECT  RPM_KODE
                    ,RPM_NAMA
            FROM REF_PROSEDUR_MASUK
            WHERE COALESCE(RPM_ISAKTIF, 0) = 1
            ORDER BY RPM_NAMA
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadAllRuangWithoutSession() {
		$query = $this->db->query("
            SELECT MSR_KODE
                    ,MSR_NAMA
            FROM MST_RUANG
            WHERE MSR_ISAKTIF = '1'
                    AND (REF_FUNGSI_RUANG_RFR_KODE = '1' OR REF_FUNGSI_RUANG_RFR_KODE = '2')
            ORDER BY MSR_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadAlasanBatalTindakan() {
		$query = $this->db->query("
           SELECT   RALS_KODE
                    ,RALS_NAMA
            FROM REF_ALASAN
            WHERE (
                            RALS_RJTRANS_KODE = '02'
                            OR RALS_RJTRANS_KODE IS NULL
                            )
                    AND RALS_ISAKTIF = '1'
            ORDER BY RALS_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadCheckHariLiburNasional($serverDate, $paramDate) {
		$query = $this->db->query("
            SELECT COUNT(MHLN_ID)
            FROM MST_HARI_LIBUR_NASIONAL
            WHERE DATE_TRUNC('day', MHLN_TANGGAL) BETWEEN TO_DATE('" . $serverDate . "', 'DD-MM-YYYY')
                            AND TO_DATE('" . $paramDate . "', 'DD-MM-YYYY');
        ");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function loadCheckWeekendDay($paramDate) {
		$query = $this->db->query("
            SELECT TO_CHAR(TO_DATE('" . $paramDate . "','DD-MM-YYYY'),'D') AS KODE_HARI  
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_ruang_with_session($param) {
		$where = "";
		if ($this->global_is_admin != '1') {
			$where .= " AND MR.MSR_KODE IN ($this->global_unit)";
		}
		if (isset($param['is_aktif'])) {
			if ($param['is_aktif'] == TRUE) {
				$where .= " AND MR.MSR_ISAKTIF  = '1' ";
			}
		}
		if (isset($param['kode_unit'])) {
			if (!empty($param['kode_unit'])) {
				$where = " AND MR.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['kode_unit'] . "' ";
			}
		}
		$query = $this->db->query("
           SELECT   MR.MSR_KODE AS KODE_RUANG
                    ,MR.MSR_NAMA AS NAMA_RUANG
            FROM MST_RUANG MR
            WHERE MR.REF_FUNGSI_RUANG_RFR_KODE = '1' " . $where . "
            ORDER BY MR.MSR_NAMA    
        ");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function getSessionGroupAllMstUnit($param){
		$where = "";
		
		if(!empty($param['kode_unit_parent'])){
			$clause[] = " MUI.MINS_PARENT = '" . $param['kode_unit_parent'] . "' ";
		}
		if(!empty($param['is_aktif'])){
			$clause[] = " MUI.MINS_ISAKTIF = '" . $param['is_aktif'] . "' ";
		}else{
			$clause[] = " MINS_ISAKTIF = '1' ";
		}
		if($this->global_is_admin == '0'){
			$groupUnitIn = $this->session->userdata('group_all_unit'); //get session user include (0101#02) / (010101#02)
			$arrGroupUnitIn = explode('#', $groupUnitIn);
			if(count($arrGroupUnitIn) >= 1000){
				$strGroupUnitIn = "";
				foreach ($arrGroupUnitIn as $val) {
					if(empty($strGroupUnitIn)){
						$strGroupUnitIn .= "('insta','".$val."')";
					}else{
						$strGroupUnitIn .= ", ('insta','".$val."')";
					}
				}
				$clause[] = " ('insta', MINS_KODE) IN($strGroupUnitIn)";
			}else{
				$clause[] = " MINS_KODE IN ('".str_replace('#', "', '", $groupUnitIn)."')";
			}
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT MUI.MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
				,MR.MSR_KODE AS KODE_RUANG
				,MR.MSR_NAMA AS NAMA_RUANG
			FROM MST_UNIT_INSTALASI MUI
			LEFT JOIN MST_RUANG MR ON MR.MST_UNIT_INST_MINS_KD_REF = MUI.MINS_KODE
			$where 
			ORDER BY MUI.MINS_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadPoliklinikWithSession($param) {
		$where = "";
		$clause = array();
		$param['session'] = isset($param['session']) ? $param['session'] : '1';

		if (!empty($param['is_aktif'])) {
			$clause[] = " MINS_ISAKTIF = '1' ";
		}
		if (!empty($param['parent'])) {
			$clause[] = " MINS_PARENT = '" . $param['parent'] . "' ";
		}
		if (!empty($param['exclude_kode'])) {
			$clause[] = " MINS_KODE NOT IN (" . implode(",", $param['exclude_kode']) . ")";
		}
		if ($this->global_is_admin == '0' && !empty($param['session'])) {
			// $clause[] = " MINS_KODE IN ($this->global_unit)";

			// $arrUnitSatkerUser = explode("#", $this->session->userdata('group_all_unit'));
			// //remove duplicates
			// $strUnit = implode('#', array_unique($arrUnitSatkerUser));
			// $strUnit = trim($strUnit, '#');
			
			// $clause[] = "'#' || '$strUnit' || '#' LIKE '%#' || MINS_KODE || '#%'";

			$userId = $this->session->userdata('userid');
			$clause[] = " F_CEK_HAK_AKSES_INSTALASI(MUI.MINS_KODE,'$userId') = 1";
		}
		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT MUI.MINS_KODE
				,MUI.MINS_NAMA
				,MR.MSR_KODE
				,MR.MSR_NAMA
			FROM MST_UNIT_INSTALASI MUI
			LEFT JOIN MST_RUANG MR ON MR.MST_UNIT_INST_MINS_KD_REF = MUI.MINS_KODE
			$where
			ORDER BY MUI.MINS_NAMA ASC
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadPoliklinik($param) {
		$where = "";
		$clause = array();

		if (!empty($param['is_aktif'])) {
			$clause[] = " MINS_ISAKTIF = '1' ";
		}
		if (!empty($param['parent'])) {
			$clause[] = " MINS_PARENT = '" . $param['parent'] . "' ";
		}
		if (!empty($param['exclude_kode'])) {
			$clause[] = " MINS_KODE NOT IN (" . implode(",", $param['exclude_kode']) . ")";
		}
		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT MUI.MINS_KODE
				,MUI.MINS_NAMA
				,MR.MSR_KODE
				,MR.MSR_NAMA
			FROM MST_UNIT_INSTALASI MUI
			LEFT JOIN MST_RUANG MR ON MR.MST_UNIT_INST_MINS_KD_REF = MUI.MINS_KODE
			$where
			ORDER BY MUI.MINS_NAMA ASC
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function checkKodeTransRuangRawat($cari) {
		$where = "";
		if (!empty($cari['idKunjungan'])) {
			$where .= " AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $cari['idKunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT TRR.TRRWT_ID
                    ,TRR.MST_BED_RWT_MBRWT_KODE AS KODE_BED
                    ,MBR.MBRWT_NO AS NO_BED
                    ,CASE 
                            WHEN TRR.TRRWT_NOMR_GABUNG IS NOT NULL
                                    THEN 1
                            ELSE 0
                            END IS_GABUNG
                    ,TRR.TRRWT_NOMR_GABUNG AS NORM_RAWAT_GABUNG
            FROM (
                    SELECT MAX(TRR.TRRWT_ID) TRRWT_ID
                    FROM TRANS_RUANG_RAWAT TRR
                    WHERE COALESCE(TRR.TRRWT_ISBATAL, 0) = 0 " . $where . "
                    ) TBL_TRR
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TRR.TRRWT_ID
            LEFT JOIN MST_BED_RWT MBR ON MBR.MBRWT_KODE = TRR.MST_BED_RWT_MBRWT_KODE
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function checkStatusBedRawat($param) {
		$where = "";
		if (!empty($param['noreg'])) {
			$where .= " AND TUB.TMB_NOREG = '" . $param['noreg'] . "' ";
		}
		if (!empty($param['kode_bed'])) {
			$where .= " AND TUB.MST_BED_RWT_MBRWT_KODE = '" . $param['kode_bed'] . "' ";
		}
		if (isset($param['statusBed'])) {
			$where .= " AND TUB.TMB_STATUS_PAKAI = '" . $param['statusBed'] . "' ";
		}
		$query = $this->db->query("
            SELECT TUB.TMB_STATUS_PAKAI
            FROM TRANS_UPDATE_BED TUB
            INNER JOIN MST_BED_RWT MBR ON MBR.MBRWT_KODE = TUB.MST_BED_RWT_MBRWT_KODE
            WHERE COALESCE(MBR.MBRWT_ISAKTIF, 0) = '1' " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function checkLastTanggalTindakan($cari) {
		$where = '';
		if (!empty($cari['idKunjungan'])) {
			$where .= " TKP_SUB_UTAMA.TKPAS_ID_UTAMA = '" . $cari['idKunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT TO_CHAR(MAX(TPPAS_TGL_PLY), 'DD-MM-YYYY HH24:MI:SS') TPPAS_TGL_PLY
            FROM (
                    SELECT MAX(COALESCE(TPP.TPPAS_TGL_PLY, TKP.TKPAS_TGL_REG)) TPPAS_TGL_PLY
                    FROM TRANS_PELAYANAN_PASIEN TPP
                    INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
                    INNER JOIN TRANS_KUNJ_PASIEN TKP_UTAMA ON TKP_UTAMA.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID IN (
                                    SELECT TKP_SUB_UTAMA.TKPAS_ID
                                    FROM TRANS_KUNJ_PASIEN TKP_SUB_UTAMA
                                    WHERE " . $where . "
                                    )
                            AND COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0
                            AND TPP.TPPAS_ID IN (
                                    SELECT TRN_PLYNN_PSN_TPPAS_ID
                                    FROM TRANS_PELAKSANA_PLY TPPLY
                                    WHERE TPP.TPPAS_ID = TPPLY.TRN_PLYNN_PSN_TPPAS_ID
                                    )

                    UNION

                    SELECT MAX(COALESCE(TPBM.TPBRGM_TGL_JUAL, TKP.TKPAS_TGL_REG)) TPPAS_TGL_PLY
                    FROM TRANS_PENJUALAN_BRG_MEDIS TPBM
                    INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TPBM.TRANS_KUNJ_TKPAS_ID
                    INNER JOIN TRANS_KUNJ_PASIEN TKP_UTAMA ON TKP_UTAMA.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    WHERE TPBM.TRANS_KUNJ_TKPAS_ID IN (
                                    SELECT TKP_SUB_UTAMA.TKPAS_ID
                                    FROM TRANS_KUNJ_PASIEN TKP_SUB_UTAMA
                                    WHERE " . $where . "
                                    )
                            AND COALESCE(TPBM.TPBRGM_ISBATAL, 0) = 0
                    )
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function checkCheckoutDate($cari) {
		$where = '';
		if (!empty($cari['idKunjungan'])) {
			$where .= " TRK.TRANS_KUNJ_PASIEN_TKPAS_ID  = '" . $cari['idKunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT  DISTINCT (TRK.TRANS_KUNJ_PASIEN_TKPAS_ID) AS TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,TRK.TREGKEL_ID
                    ,TRK.TREGKEL_NOREG
                    ,TRK.TREGKEL_NOMR
                    ,TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS TREGKEL_TGLJAM_KELUAR
                    ,TRK.REF_CARA_KELUAR_RCK_KODE
                    ,TRK.REF_KEADAAN_KELUAR_RKK_KODE
                    ,TRK.TREGKEL_IS_MENINGGAL
                    ,TO_CHAR(TRK.TREGKEL_TGLJAM_MENINGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TREGKEL_TGLJAM_MENINGGAL
                    ,TRK.REF_SEBAB_MENINGGAL_RSM_KODE
                    ,TRK.REF_JENIS_DIAGNOSA_RJDIAG_KODE
                    ,TRK.TREGKEL_DIAGNOSA
                    ,TRK.MST_ICD10CODE_MICD10_KODE
                    ,TRK.MST_PEGAWAI_MPG_KODE
                    ,TO_CHAR(TRK.TREGKEL_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TREGKEL_LASTUPDATE
                    ,TRK.TREGKEL_USERUPDATE
                    ,TRK.MST_PPKRS_MPPKRS_KODE
                    ,TRK.TREGKEL_KET_DIAG
                    ,TRK.TR_OPCLOSE_SHIFT_TTOCKRS_ID
            FROM TRANS_REGISTRASI_KELUAR TRK WHERE " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function backDateTanggalTindakan($cari) {
		$where = "";
		if (!empty($cari['idKunjungan'])) {
			$where .= " AND TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $cari['idKunjungan'] . "' ";
		}
		$query = $this->db->query("
           SELECT   TRRWT_ID
                    ,MST_RUANG_MSR_KODE
                    ,MSR_NAMA
                    ,CASE 
                            WHEN TRRWT_ISTITIP = '1'
                                    THEN REF_KLS_RLKS_KODE_TITIP
                            ELSE REF_KELAS_RKLS_KODE
                            END KODE_KELAS
                    ,MST_UNIT_INSTALASI_MINS_KODE
            FROM TRANS_RUANG_RAWAT
            LEFT JOIN MST_RUANG ON MST_RUANG.MSR_KODE = TRANS_RUANG_RAWAT.MST_RUANG_MSR_KODE
            WHERE COALESCE(TRRWT_ISBATAL, 0) = 0
                    AND TO_DATE('" . $cari['tanggalTindakan'] . "', 'DD-MM-YYYY HH24:MI:SS') >= TRRWT_TGL_MASUK
                    AND TO_DATE('" . $cari['tanggalTindakan'] . "', 'DD-MM-YYYY HH24:MI:SS') <= TRRWT_TGL_KELUAR " . $where . "
                   
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataGasMedis($cari) {
		$where = "";
		if (!empty($cari['idKunjungan'])) {
			$where .= " TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $cari['idKunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT  TPP.TPPAS_ID
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY') AS TPPAS_TGL_PLY
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'HH24:MI:SS') AS TPPAS_JAM_PLY
                    ,TPP.MST_PRODUK_MPRO_KODE
                    ,MP.MPRO_NAMA
                    ,TPP.TPPAS_QTY
                    ,TPP.TPPAS_HARGA
                    ,COALESCE(MR.MSR_NAMA, MUI.MINS_NAMA) AS MSR_NAMA
                    ,CASE 
                            WHEN TPP.TPPAS_STATUS_BATAL = '1'
                                    THEN 'Ya'
                            ELSE TPP.TPPAS_STATUS_BATAL
                            END TPPAS_STATUS_BATAL
                    ,CASE 
                            WHEN TPP.TPPAS_STATUS_BATAL = '1'
                                    THEN RA.RALS_NAMA
                            ELSE TPP.REF_ALASAN_RALS_KODE
                            END REF_ALASAN_RALS_KODE
                    ,TPP.TPPAS_KET_BATAL
                    ,CASE 
                            WHEN TPP.TPPAS_STATUS_BATAL = '1'
                                    THEN TPP.TPPAS_USERBATAL
                            ELSE CASE 
                                            WHEN TPP.TPPAS_USERUPDATE IS NOT NULL
                                                    THEN TPP.TPPAS_USERUPDATE
                                            ELSE TPP.TPPAS_USERINSERT
                                            END
                            END USER_ID
            FROM TRANS_PELAYANAN_PASIEN TPP
            INNER JOIN TRANS_MR_GAS_MEDIS TMGD ON TMGD.TRANS_PELAYANAN_PAS_TPPAS_ID = TPP.TPPAS_ID
            INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TPP.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TPP.REF_ALASAN_RALS_KODE
            WHERE " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function checkExsistDokterPj($cari) {
		$where = "";
		if (isset($cari['idKunjungan'])) {
			if (!empty($cari['idKunjungan'])) {
				$where .= " TRANS_KUNJ_TKPAS_ID = '" . $cari['idKunjungan'] . "' ";
			}
		}
		$query = $this->db->query("
            SELECT * FROM TRANS_MR_PJ_DOKTER_PLY WHERE " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function loadCheckListAllowRawatGabung($cari) {
		$query = $this->db->query("
            SELECT  TRR.TRRWT_ID
                    ,TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,TRR.TRRWT_NOMR_GABUNG
                    ,MR.MSR_STAT_RWTGAB
                    ,MR.MST_UNIT_INSTALASI_MINS_KODE
                    ,TRR.MST_RUANG_MSR_KODE
                    ,MR.MSR_NAMA
                    ,TRR.MST_KMR_RWT_MKRWT_KODE
                    ,TRR.MST_BED_RWT_MBRWT_KODE
                    ,TRR.TRRWT_ISTITIP
                    ,TRR.REF_KLS_RLKS_KODE_TITIP
                    ,TRR.REF_KELAS_RKLS_KODE
                    ,TRR.MST_SMF_MSMF_KODE
                    ,TRR.MST_PEGAWAI_MPG_KODE
					,TKP.TKPAS_NOREG
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN (
                    SELECT MAX(TRR.TRRWT_ID) AS TRRWT_ID
                            ,TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    FROM TRANS_RUANG_RAWAT TRR
                    INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                    WHERE COALESCE(TRR.TRRWT_ISBATAL, 0) = 0
                            AND REF_FUNGSI_RUANG_RFR_KODE <> '3'
                            AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $cari['idKunjungan'] . "'
                    GROUP BY TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) SUB_TRR ON SUB_TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            INNER JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = SUB_TRR.TRRWT_ID
            INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND TKP.TKPAS_ID = '" . $cari['idKunjungan'] . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadBedRawatWithCondition($param) {
		$where = "";
		$union = "";

		if (!empty($param['isRawatGabung']) == '0') {
			$where .= " AND (TUB.TMB_STATUS_PAKAI IS NULL OR TUB.TMB_STATUS_PAKAI IN ('0','2','3','4'))";
		}
		if (isset($param['noreg'])) {
			$union = " UNION  
						SELECT MBR.MBRWT_KODE AS KODE_BED
								,MBR.MBRWT_NO AS NO_BED
						FROM TRANS_UPDATE_BED TUB 
						INNER JOIN MST_BED_RWT MBR ON MBR.MBRWT_KODE = TUB.MST_BED_RWT_MBRWT_KODE
						WHERE TUB.TMB_NOREG = '" . $param['noreg'] . "' ";
		}

		$query = $this->db->query("
			SELECT DISTINCT TBL_MBR.* 
			FROM(
				SELECT MBR.MBRWT_KODE AS KODE_BED
					,MBR.MBRWT_NO AS NO_BED
				FROM MST_BED_RWT MBR
				LEFT JOIN TRANS_UPDATE_BED TUB ON TUB.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE
				WHERE MBR.MBRWT_ISAKTIF = '1'
					AND MBR.MST_KAMAR_RAWAT_MKRWT_KODE = '" . $param['kodeKamar'] . "'
					$where	
						
				$union	
			)TBL_MBR
			ORDER BY TBL_MBR.NO_BED ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataObatRacikan($cari) {
		$where = '';
		$query = $this->db->query("
            SELECT  TRK.TRANS_OBAT_ALKES_TOBTAL_ID
                    ,TOA.TOBTAL_NAMA_OBAT
                    ,TRK.TRACIK_ID
                    ,TRK.MST_BRNG_MEDIS_MBMDS_KODE
                    ,MBM.MBMDS_NAMA_DAGANG
                    ,TRK.TRACIK_OBAT_NON_MASTER
                    ,COALESCE(TRK.TRACIK_QTY, 0) AS TRACIK_QTY
                    ,TRK.TRACIK_KET
                    ,TRK.TRACIK_SATUAN
                    ,TRK.REF_STN_BRG_RSBRG_KODE
                    ,TRK.MST_PABRIK_MPBRK_KODE
                    ,MBM.REF_SATUAN_BARANG_RSBRG_KODE
                    ,RSB.RSBRG_NAMA
                    ,MTBM.MTRFBM_HARGA_JUAL
                    ,MTBM.MTRFBM_HDASAR
                    ,(TRK.TRACIK_QTY * MTBM.MTRFBM_HARGA_JUAL) AS SUB_HARGA
            FROM TRANS_RACIKAN TRK
            INNER JOIN TRANS_OBAT_ALKES TOA ON TOA.TOBTAL_ID = TRK.TRANS_OBAT_ALKES_TOBTAL_ID
            LEFT JOIN MST_BARANG_MEDIS MBM ON MBM.MBMDS_KODE = TRK.MST_BRNG_MEDIS_MBMDS_KODE
            LEFT JOIN TRANS_RESEP TRP ON TRP.TRESEP_ID = TOA.TRANS_RESEP_TRESEP_ID
            LEFT JOIN MST_TARIF_BARANG_MEDIS MTBM ON MTBM.MST_BARANG_MEDIS_MBMDS_KODE = MBM.MBMDS_KODE
                AND NOW() >= MTBM.MTRFBM_TGL_AWAL AND NOW() <= COALESCE(MTBM.MTRFBM_TGL_AKHIR+1,NOW()+1)
                AND COALESCE(MTBM.MTRFBM_ISAKTIF, 0) = 1
            LEFT JOIN REF_SATUAN_BARANG RSB ON RSB.RSBRG_KODE = MBM.REF_SATUAN_BARANG_RSBRG_KODE
            WHERE COALESCE(TRK.TRACIK_ISBATAL, 0) = 0
                    AND TRK.TRANS_OBAT_ALKES_TOBTAL_ID = '" . $cari['idObatAlkes'] . "'
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadAllProduk($param) {
		$where = "";
		if (isset($param['kodePoliklinik'])) {
			if (!empty($param['kodePoliklinik'])) {
				$length = strlen($param['kodePoliklinik']);
				if ($length == 2) {
					$where .= " AND MPI.MPIN_MINS_KODE LIKE '" . $param['kodePoliklinik'] . "%' ";
				} else if ($length == 4) {
					$where = " AND (MPI.MPIN_MINS_KODE = '" . substr($param['kodePoliklinik'], 0, 2) . "' OR MPI.MPIN_MINS_KODE = '" . substr($param['kodePoliklinik'], 0, 4) . "') ";
				} else if ($length == 6) {
					$where = " AND (MPI.MPIN_MINS_KODE = '" . substr($param['kodePoliklinik'], 0, 2) . "' OR MPI.MPIN_MINS_KODE = '" . substr($param['kodePoliklinik'], 0, 4) . "' OR MPI.MPIN_MINS_KODE = '" . substr($param['kodePoliklinik'], 0, 6) . "') ";
				}
			}
		}
		$query = $this->db->query("
            SELECT *
                FROM (
                        SELECT MPRO_KODE
                                ,MPRO_NAMA
                        FROM MST_PRODUK MP
                        WHERE MPRO_KODE IN (
                                        SELECT MPI.MPIN_MPRO_KODE
                                        FROM MAP_PRODUK_INSTALASI MPI
                                        WHERE MPIN_ISAKTIF = '1' " . $where . "
                                        )
                                AND MP.REF_KATEGORI_PLY_RKPL_KODE = '1'
                                AND MP.MPRO_ISGROUP != '1'
                                AND MP.MPRO_ISAKTIF = '1'

                        UNION

                        SELECT MPRO_KODE
                                ,MPRO_NAMA
                        FROM MST_PRODUK MP
                        WHERE MPRO_PARENT IN (
                                        SELECT MPI.MPIN_MPRO_KODE
                                        FROM MAP_PRODUK_INSTALASI MPI
                                        WHERE MPIN_ISAKTIF = '1' " . $where . "
                                        )
                                AND MP.REF_KATEGORI_PLY_RKPL_KODE = '1'
                                AND MP.MPRO_ISGROUP != '1'
                                AND MP.MPRO_ISAKTIF = '1'
                        )
                ORDER BY MPRO_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function fungsiCheckValidationServer($param) {
		$where = "";
		$query = $this->db->query("
            SELECT  CASE 
                            WHEN TTG.TTTGH_ID IS NOT NULL
                                    THEN TTG.TRANS_KUNJ_TKPAS_ID_TUJ
                            ELSE CASE 
                                            WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $param['kodePelayanan']['irj'] . "'
                                                    THEN TKP.TKPAS_ID
                                            ELSE TKPU.TKPAS_ID
                                            END
                            END TKPAS_ID
                    ,CASE 
                            WHEN TTG.TTTGH_ID IS NOT NULL
                                    THEN TSKPT.REF_STATUS_KUNJ_KODE_BYR
                            ELSE CASE 
                                            WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $param['kodePelayanan']['irj'] . "'
                                                    THEN TSKP.REF_STATUS_KUNJ_KODE_BYR
                                            ELSE TSKPU.REF_STATUS_KUNJ_KODE_BYR
                                            END
                            END REF_STATUS_KUNJ_KODE_BYR
                    ,CASE 
                            WHEN TTG.TTTGH_ID IS NOT NULL
                                    THEN RSKPT.RSKPAS_NAMA||' ('|| TTG.TTTGH_NOREG_TUJUAN||') '
                            ELSE CASE 
                                            WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $param['kodePelayanan']['irj'] . "'
                                                    THEN RSKP.RSKPAS_NAMA
                                            ELSE RSKPU.RSKPAS_NAMA||' ('||TKPU.TKPAS_NOREG||') '
                                            END
                            END RSKPAS_NAMA
                    ,CASE 
                            WHEN TTG.TTTGH_ID IS NOT NULL
                                    THEN TO_CHAR(TPT.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
                            ELSE CASE 
                                            WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $param['kodePelayanan']['irj'] . "'
                                                    THEN TO_CHAR(TP.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
                                            ELSE TO_CHAR(TPU.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
                                            END
                            END TPBYR_TGL_BAYAR
                            
                    ,CASE 
                            WHEN TTG.TTTGH_ID IS NOT NULL
                                    THEN TO_CHAR(TPT.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
                            ELSE CASE 
                                            WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $param['kodePelayanan']['irj'] . "'
                                                    THEN TO_CHAR(TP.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')
                                            ELSE TO_CHAR(TPU.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')
                                            END
                            END VALIDASI_TPBYR_TGL_BAYAR
                    ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TKPAS_TGL_REG
                    ,TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE 
                    ,MUI.MINS_STATUS_BYR
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
            LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
            LEFT JOIN (
                    SELECT TP.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,MAX(TP.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
                    FROM TRANS_PEMBAYARAN TP
                    WHERE COALESCE(TP.TPBYR_ISBATAL, 0) = 0
                            AND TP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['idKunjungan'] . "'
                    GROUP BY TP.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
            LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU ON RSKPU.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_BYR
            LEFT JOIN (
                    SELECT TPU.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,MAX(TPU.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
                    FROM TRANS_KUNJ_PASIEN TKP
                    LEFT JOIN TRANS_PEMBAYARAN TPU ON TPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                            AND TKP.TKPAS_ID = '" . $param['idKunjungan'] . "'
                    GROUP BY TPU.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TPU ON TPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPU.TKPAS_ID
            LEFT JOIN TRANS_TRANSFER_TAGIHAN TTG ON TTG.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPT ON TSKPT.TSKPAS_NOREG = TTG.TTTGH_NOREG_TUJUAN
            LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPT ON RSKPT.RSKPAS_KODE = TSKPT.REF_STATUS_KUNJ_KODE_BYR
            LEFT JOIN (
                    SELECT TPT.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,MAX(TPT.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_TRANSFER_TAGIHAN TTG ON TTG.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
                    LEFT JOIN TRANS_PEMBAYARAN TPT ON TPT.TRANS_KUNJ_PASIEN_TKPAS_ID = TTG.TRANS_KUNJ_TKPAS_ID_TUJ
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                            AND COALESCE(TTG.TTTGH_ISBATAL, 0) = 0
                            AND TKP.TKPAS_ID = '" . $param['idKunjungan'] . "'
                    GROUP BY TPT.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TPT ON TPT.TRANS_KUNJ_PASIEN_TKPAS_ID = TTG.TRANS_KUNJ_TKPAS_ID_TUJ
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND COALESCE(TTG.TTTGH_ISBATAL, 0) = 0
                    AND TKP.TKPAS_ID = '" . $param['idKunjungan'] . "' " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadKelasConfiguration($param) {
		$where = "";
		$query = $this->db->query("
            SELECT RKLS_KODE
                    ,RKLS_NAMA
            FROM REF_KELAS
            WHERE RKLS_ISAKTIF = '1'
            AND RKLS_PARENT = '0'
            ORDER BY RKLS_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadGroupTindakanWithMonth($param) {
		$where = "";
		$query = $this->db->query("
             SELECT TBL_BULAN.KODE_BULAN
                            ,TBL_BULAN.NAMA_BULAN||' '||TBL_BULAN.TAHUN AS NAMA_BULAN
             FROM (
                    SELECT TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM') AS KODE_BULAN
                            ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'Month', 'nls_date_language = INDONESIAN') AS NAMA_BULAN
                            ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'YYYY') AS TAHUN
                    FROM TRANS_PELAYANAN_PASIEN TPP
                    WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0
                            AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['idKunjungan'] . "'
                    GROUP BY TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM')
                            ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'Month', 'nls_date_language = INDONESIAN')
                            ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'YYYY')
                    ORDER BY TAHUN ASC
                            ,KODE_BULAN ASC
                            ,NAMA_BULAN ASC
                    )TBL_BULAN   
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadTagihanInputTindakan($param) {
		$query = $this->db->query("
            SELECT TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,SUM(TPP.TPPAS_HARGA) AS TPPAS_HARGA
            FROM TRANS_PELAYANAN_PASIEN TPP
            JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0
                    AND REF_KATEGORI_PLY_RKPL_KODE = '1'
                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['idKunjungan'] . "'
            GROUP BY TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadDokterFormasiWithConfiguration($param) {
		$where = '';
		if (isset($param['kode_formasi'])) {
			$count_kode_formasi = count($param['kode_formasi']);
			$i = 0;
			if ($count_kode_formasi > 1) {
				$where .= " AND (";
				while ($i < $count_kode_formasi) {
					if ($i == 0) {
						$where .= " MFD.REF_FORMASI_TIND_RFTIND_KODE = '" . $param['kode_formasi'][$i] . "' ";
					} else {
						$where .= " OR MFD.REF_FORMASI_TIND_RFTIND_KODE = '" . $param['kode_formasi'][$i] . "' ";
					}
					$i++;
				}
				$where .= " )";
			} else {
				while ($i < $count_kode_formasi) {
					$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE = '" . $param['kode_formasi'][$i] . "' ";
					$i++;
				}
			}
		}
		if (isset($param['kode_smf'])) {
			if ($param['kode_smf']) {
				$where .= " AND MPG.MST_SMF_MSMF_KODE = '" . $param['kode_smf'] . "'  ";
			}
		}
		$query = $this->db->query("
            SELECT  DISTINCT(MPG.MPG_KODE) AS MPG_KODE
                    ,MPG.MPG_NAMA AS MPG_NAMA_PEGAWAI
                    ,CASE WHEN MPG_GELAR_DEPAN IS NOT NULL
                        THEN MPG.MPG_GELAR_DEPAN ||' '||INITCAP(MPG.MPG_NAMA)||' '||MPG.MPG_GELAR_BELAKANG
                        ELSE INITCAP(MPG.MPG_NAMA)||' '||MPG.MPG_GELAR_BELAKANG
                        END MPG_NAMA
            FROM MAP_FORMASI_DKT MFD
            INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
            WHERE MFD.MFDR_ISAKTIF = 1
                    AND MPG.MPG_ISAKTIF = 1" . $where . "
            ORDER BY MPG_NAMA_PEGAWAI
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadMaxKunjunganWithConfiguration($param) {
		$where = "";
		if (!empty($param['idKunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['idKunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT  TKP.TKPAS_ID
                    ,TKP.TKPAS_NOREG
                    ,TKP.TKPAS_NOMR
                    ,TRR.TRRWT_ID
                    ,TRR.MST_RUANG_MSR_KODE
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN (
                    SELECT MAX(TRR.TRRWT_ID) AS TRRWT_ID
                            ,TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    FROM TRANS_RUANG_RAWAT TRR
                    WHERE COALESCE(TRR.TRRWT_ISBATAL, 0) = 0
                    GROUP BY TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) SUB_TRR ON SUB_TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = SUB_TRR.TRRWT_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND MR.REF_FUNGSI_RUANG_RFR_KODE <> '3' " . $where . "        
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadKepalaRuangWithConfiguration($param) {
		$where = "";
		if (isset($param['kodeRuang'])) {
			$where .= " AND MR.MSR_KODE = '" . $param['kodeRuang'] . "' ";
		}
		$query = $this->db->query("
            SELECT MPG.MPG_KODE
                    ,CASE 
                            WHEN MPG.MPG_GELAR_DEPAN IS NOT NULL
                                    THEN MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
                            ELSE INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
                            END MPG_NAMA
            FROM MST_RUANG MR
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MR.MST_PEGAWAI_MPG_KODE
            WHERE MR.MSR_ISAKTIF = 1 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadJadwalPakaiRuangOperasi($param) {
		$where = "";
		if (isset($param['kodeKamar'])) {
			if (!empty($param['kodeKamar'])) {
				$where .= " AND MJKO.MST_KMR_RWT_MKRWT_KODE = '" . $param['kodeKamar'] . "'  ";
			}
		}
		if (isset($param['tanggal'])) {
			if (!empty($param['tanggal'])) {
				$where .= " AND (TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS') >= MJKO.MJKOPR_TGL_AWAL AND TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS') <= MJKO.MJKOPR_TGL_AKHIR) ";
			}
		}
		$query = $this->db->query("
            SELECT  MJKO.MJKOPR_KODE
                    ,MJKO.MST_KMR_RWT_MKRWT_KODE
                    ,MKR.MKRWT_NAMA
                    ,TO_CHAR(MJKO.MJKOPR_TGL_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS MJKOPR_TGL_AWAL
                    ,TO_CHAR(MJKO.MJKOPR_TGL_AKHIR, 'DD-MM-YYYY HH24:MI:SS') AS MJKOPR_TGL_AKHIR
                    ,TO_CHAR(MJKO.MJKOPR_JAM_MULAI, 'HH24:MI:SS') AS MJKOPR_JAM_MULAI
                    ,TO_CHAR(MJKO.MJKOPR_JAM_AKHIR, 'HH24:MI:SS') AS MJKOPR_JAM_AKHIR
                    ,MJKO.MJKOPR_IS_TOLERANSI
            FROM MST_JADWAL_KAMAR_OPR MJKO
            LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = MJKO.MST_KMR_RWT_MKRWT_KODE
            WHERE MJKO.MJKOPR_ISAKTIF = '1'
                    AND MKR.MKRWT_ISAKTIF = '1' " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadSettingEstimasiWaktuTindakan($param) {
		$where = "";
		if (!empty($param['kode_produk'])) {
			$where .= " AND MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "' ";
		}
		$query = $this->db->query("
            SELECT  MOTOPR_KODE
                    ,MST_PRODUK_MPRO_KODE
                    ,MOTOPR_NAMA
                    ,MOTOPR_KETERANGAN
                    ,MOTOPR_ESTIMASI_WAKTU
            FROM MST_ORDER_TIND_OPERASI
            WHERE MOTOPR_ISAKTIF = '1' " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadRefCaraBayarWithConfiguration($param) {
		$where = "";
		if (isset($param['level'])) {
			$where .= " AND RCB.RCB_LEVEL = '" . $param['level'] . "' ";
		}
		
		if(isset($param['orderBy'])) {
			$orderBy = $param['orderBy'];
		} else {
			$orderBy = "RCB.RCB_NAMA";
		}

		$query = $this->db->query("
            SELECT RCB.RCB_KODE
                    ,RCB.RCB_NAMA
            FROM REF_CARA_BAYAR RCB
            WHERE RCB.RCB_ISAKTIF = '1' " . $where . "
            ORDER BY {$orderBy}
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getRefCaraBayarTree($param = array()){
		$query = $this->db->query("
			SELECT RCB.RCB_KODE
				,REPLACE(LPAD('- ', (LENGTH(RCB.RCB_PARENT) * 2), '#'), '#', '&nbsp;') || RCB.RCB_NAMA AS RCB_NAMA
			FROM (
                    WITH RECURSIVE RCB_HIER AS (
                        SELECT RCB_KODE, RCB_PARENT, RCB_NAMA, RCB_TIPE_JAMINAN
                        FROM REF_CARA_BAYAR WHERE RCB_PARENT IS NULL
                        UNION ALL
                        SELECT RCB.RCB_KODE, RCB.RCB_PARENT, RCB.RCB_NAMA, RCB.RCB_TIPE_JAMINAN
                        FROM REF_CARA_BAYAR RCB
                        INNER JOIN RCB_HIER ON RCB_HIER.RCB_KODE = RCB.RCB_PARENT
                    )
                    SELECT * FROM RCB_HIER
                ) RCB
			ORDER SIBLINGS BY RCB.RCB_KODE
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadRefHariWithConfiguration($date) {
		$where = "";
		if (!empty($date)) {
			$where .= " WHERE RHARI_KODE_DB = TO_CHAR(TO_DATE('" . $date . "','DD-MM-YYYY'),'D')";
		}
		$query = $this->db->query("
            SELECT  RHARI_KODE
                    ,RHARI_NAMA
                    ,RHARI_KODE_DB
            FROM REF_HARI " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadMstPpkrsWithConfiguration($param) {
		$where = "";
		if (isset($param['kodeNamaPpkrs'])) {
			if (!empty($param['kodeNamaPpkrs'])) {
				$where .= " AND (MPPKRS_KODE LIKE '" . $param['kodeNamaPpkrs'] . "%' OR LOWER(MPPKRS_NAMA) LIKE LOWER('%" . $param['kodeNamaPpkrs'] . "%') )";
			}
		}
		if (isset($param['kodePpkrs'])) {
			if (!empty($param['kodePpkrs'])) {
				$where .= " AND MPPKRS_KODE = '" . $param['kodePpkrs'] . "' ";
			}
		}
		$query = $this->db->query("
            SELECT  MPPKRS_KODE
                    ,MPPKRS_KODE || ' - ' || MPPKRS_NAMA || ' - ' || MPPKRS_ALAMAT AS MPPKRS_NAMA
            FROM MST_PPKRS
            WHERE MPPKRS_ISAKTIF = '1' " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function validasiSaveKondisiAkhir($param = array()) {
		$where = "";

		$query = $this->db->query("
			SELECT TBL_TKP.* 
					,TMD.MST_ICD10CD_MICD10_KD AS KODE_ICD10
					,MICD10.MICD10_PENYAKIT AS NAMA_ICD10
					,TMD.DTDAKHIR_KET_DIAG AS KET_DIAGNOSA
			FROM(
				SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
					,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_PELAYANAN
					,TMPDP.TMRPJPLY_ID AS KODE_TRANS_DPJP
					,TMPDP.MST_PEG_MPG_KODE AS KODE_PEG_DPJP 
					,TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_PEG_DPJP
					,(
								SELECT COUNT(*)
								FROM TRANS_MR_PJ_DOKTER_PLY_LAIN TMPDPL
								WHERE COALESCE(TMPDPL.TMRPJPLYL_IS_BATAL, '0') = '0'
									AND TMPDPL.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
								) IS_RABER
					,TS.TSKDP_ID AS KODE_TRANS_SKDP
					,TS.TSKDP_NO_SURAT AS NO_SURAT
					,TS.TSKDP_NO_SURAT_LENGKAP AS NO_SURAT_LENGKAP 
					,TRK.TREGKEL_ID AS KODE_TRANS_KELUAR  
					,TRM.TRM_ID AS KODE_TRANS_RESUME
					,(
						SELECT MAX(TMD.DTDAKHIR_ID) 
						FROM TRANS_MR_DIAGNOSA TMD
						WHERE COALESCE(TMD.DTDAKHIR_ISBATAL, '0') = '0'
							AND TMD.REF_JNS_DGNS_RJDG_KD = '02'
							AND TMD.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
							AND (SELECT COUNT(TUMD.TRANS_MR_DIAG_DTDAKHIR_ID) 
									FROM TRANS_UBAH_MR_DIAGNOSA TUMD 
									WHERE TUMD.TUMSDIAG_STATUS_UBAH = '2' 
									AND  TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
									) = 0
					) AS DTDAKHIR_ID
					,CASE WHEN (
						SELECT COUNT(TKP_IRNA.TKPAS_NOREG_ASAL) 
						FROM TRANS_KUNJ_PASIEN TKP_IRNA
						WHERE TKP_IRNA.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
							AND COALESCE(TKP_IRNA.TKPAS_ISBATAL, '0') = '0'
							AND TKP_IRNA.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'				
					)> 0 THEN 1 ELSE 0 END IS_RUJUK_RANAP
					,(
						SELECT TO_CHAR(MAX(TPP.TPPAS_TGL_PLY), 'DD-MM-YYYY HH24:MI:SS') 
		   				FROM TRANS_PELAYANAN_PASIEN TPP
						WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
							AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					)AS TGL_TINDAKAN_MAX
			FROM TRANS_KUNJ_PASIEN TKP
			LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPDP.MST_PEG_MPG_KODE
			LEFT JOIN TRANS_SKDP TS ON TS.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN TRANS_RESUME_MEDIS TRM ON TRM.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				AND COALESCE(TRM.TRM_IS_BATAL, '0') = '0'
			WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
				AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
			)TBL_TKP
			LEFT JOIN TRANS_MR_DIAGNOSA TMD ON TMD.DTDAKHIR_ID = TBL_TKP.DTDAKHIR_ID
			LEFT JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TMD.MST_ICD10CD_MICD10_KD
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadRujukanAntarPoli($param = array()) {
		$where = "";
		$clause = array();

		$clause[] = " TRAP.TRAP_ISBATAL = '0' ";

		if (!empty($param['kode_transaksi'])) {
			$clause[] = " TRAP.TRAP_ID = '" . $param['kode_transaksi'] . "' ";
		}
		if (!empty($param['kode_kunjungan'])) {
			$clause[] = " TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		if (!empty($param['kode_kunjungan_tujuan'])) {
			$clause[] = " TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID_TUJ = '" . $param['kode_kunjungan_tujuan'] . "' ";
		}
		if (!empty($param['kode_unit_tujuan'])) {
			$clause[] = " TRAP.MST_UNIT_INST_MINS_KODE_TUJ = '" . $param['kode_unit_tujuan'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT TRAP.TRAP_ID AS KODE_TRANSAKSI
				,TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
				,TRAP.TRAP_NOREG AS NOREG
				,TRAP.TRAP_NOMR AS NORM
				,TRAP.MST_UNIT_INST_MINS_KODE_ASAL AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
				,TRAP.TRAP_ALASAN_RUJUKAN AS ALASAN_RUJUKAN
				,TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID_TUJ AS KODE_KUNJUNGAN_TUJUAN
				,TRAP.TRAP_NOREG_TUJ AS NORE_TUJUAN
				,TRAP.MST_UNIT_INST_MINS_KODE_TUJ AS KODE_UNIT_TUJUAN
				,MUIT.MINS_NAMA AS NAMA_UNIT_TUJUAN
				,TRAP.TRAP_JAWABAN_RUJUKAN AS JAWABAN_RUJUKAN
				,TRAP.TRAP_TEMUAN_KLINIS AS TEMUAN_KLINIS
				,TRAP.TRAP_PEMERIKSAAN_KHUSUS_LAIN AS PEMERIKSAAN_KHUSUS_LAIN
				,TRAP.TRAP_KESIMPULAN AS KESIMPULAN
			FROM TRANS_RUJUKAN_ANTAR_POLI TRAP
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TRAP.MST_UNIT_INST_MINS_KODE_ASAL
			LEFT JOIN MST_UNIT_INSTALASI MUIT ON MUIT.MINS_KODE = TRAP.MST_UNIT_INST_MINS_KODE_TUJ
			$where
			ORDER BY TRAP.TRAP_ID ASC	
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function saveKondisiAkhir($param) {
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);

		$db_kunjungan = $this->validasiSaveKondisiAkhir(array('kode_kunjungan' => $param['kode_kunjungan']))->row();
		
		$this->db->trans_begin();
		if (empty($db_kunjungan->KODE_TRANS_DPJP)) {
			$response['msg'] .= 'Silahkan melengkapi data dokter penanggung jawab.<br>';
		}else if (!empty($db_kunjungan->IS_RUJUK_RANAP) && $param['slct_kode_cara_keluar_ka'] != RCK_KODE_RUJUK_RANAP) {
			$response['msg'] .= 'Cara keluar yang anda masukkan salah, status pasien dirujuk rawat inap.<br>';
		}else{
			$dt_tgl_keluar = $param['input_tgl_ka'] . ' ' . $param['input_jam_ka'];
			$dt_is_meninggal = !empty($param['is_meninggal']) ? $param['is_meninggal'] : '0';
			$dt_tgl_meninggal = $param['input_tgl_meninggal_ka'] . ' ' . $param['input_jam_meninggal_ka'];
			$dt_kode_keadaan_keluar = $param['slct_kode_keadaan_keluar_ka'];

			if (!empty($dt_is_meninggal)) {
				$exp_tgl_awal = explode(" ",$db_kunjungan->TGL_REG);
				$exp_tgl_akhir = explode(" ",$dt_tgl_meninggal);
				$jml_jam = round((strtotime(dateReverse($exp_tgl_akhir[0]).' '.$exp_tgl_akhir[1]) - strtotime(dateReverse($exp_tgl_awal[0]).' '.$exp_tgl_awal[1]))/3600, 1);
				$dt_kode_keadaan_keluar = ($jml_jam < 48) ? RKK_KODE_MENINGGAL_KRG_48:RKK_KODE_MENINGGAL_LBH_48;
			}

			$this->db->set('mpas_is_meninggal', $dt_is_meninggal);
			if (!empty($dt_is_meninggal)) {
				$this->db->set("mpas_tgl_meninggal", "TO_DATE('" . $dt_tgl_meninggal . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			} else {
				$this->db->set("mpas_tgl_meninggal", NULL);
			}
			$this->db->where('mpas_norm', $param['norm']);
			$this->db->update('mst_pasien');

			if (!empty($db_kunjungan->KODE_TRANS_DPJP)) {
				$this->db->set("tmrpjply_tgl_selesai", "TO_DATE('" . $dt_tgl_keluar . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('tmrpjply_lastupdate', 'NOW()', FALSE);
				$this->db->set('tmrpjply_userupdate', $this->session->userdata('userid'));
				$this->db->where('tmrpjply_id', $db_kunjungan->KODE_TRANS_DPJP);
				$this->db->update('trans_mr_pj_dokter_ply');
			}

			if (!empty($db_kunjungan->IS_RABER)) {
				$this->db->set("tmrpjplyl_tgl_selesai", "TO_DATE('" . $dt_tgl_keluar . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('tmrpjplyl_lastupdate', 'NOW()', FALSE);
				$this->db->set('tmrpjplyl_userupdate', $this->session->userdata('userid'));
				$this->db->where('trans_kunj_tkpas_id', $db_kunjungan->KODE_KUNJUNGAN);
				$this->db->update('trans_mr_pj_dokter_ply_lain');
			}

			$this->db->set('ref_status_kunj_kode_reg', '03');
			$this->db->where('tskpas_noreg', $param['noreg']);
			$this->db->update('trans_status_kunj_pasien');

			$this->db->set("tregkel_tgljam_keluar", "TO_DATE('" . $dt_tgl_keluar . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('ref_cara_keluar_rck_kode', $param['slct_kode_cara_keluar_ka']);
			$this->db->set('ref_keadaan_keluar_rkk_kode', $param['slct_kode_keadaan_keluar_ka']);
			$this->db->set('tregkel_is_meninggal', $dt_is_meninggal);
			if (!empty($dt_is_meninggal)) {
				$this->db->set("tregkel_tgljam_meninggal", "TO_DATE('" . $dt_tgl_meninggal . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			} else {
				$this->db->set("tregkel_tgljam_meninggal", NULL);
			}
			$this->db->set('ref_sebab_meninggal_rsm_kode', isset($param['slct_kode_sebab_meninggal_ka']) ? $param['slct_kode_sebab_meninggal_ka'] : '');
			$this->db->set('ref_jenis_diagnosa_rjdiag_kode', !empty($param['is_meninggal']) ? RJDIAG_KODE_KEMATIAN : '');
			$this->db->set('tregkel_lastupdate', 'NOW()', FALSE);
			$this->db->set('tregkel_userupdate', $this->session->userdata('userid'));
			$this->db->set('mst_ppkrs_mppkrs_kode', isset($param['input_kode_ppkrs_ka']) ? $param['input_kode_ppkrs_ka'] : '');
			$this->db->set('tregkel_ket_diag', isset($param['txt_ket_diag_meninggal_ka']) ? $param['txt_ket_diag_meninggal_ka'] : '');
			$this->db->set('tregkel_nama_ppk', isset($param['input_nama_ppkrs_ka']) ? $param['input_nama_ppkrs_ka'] : '');
			$this->db->set('mst_unit_instalasi_mins_kode', isset($param['input_kode_instalasi_ka']) ? $param['input_kode_instalasi_ka'] : '');
			$this->db->set('tregkel_status_kunj_berikutnya', isset($param['slct_jenis_kunjungan_ka']) ? $param['slct_jenis_kunjungan_ka'] : '');
			if ($db_kunjungan->KODE_TRANS_KELUAR) {
				$this->db->where('trans_kunj_pasien_tkpas_id', $param['kode_kunjungan']);
				$this->db->update('trans_registrasi_keluar');
			} else {
				$this->db->set('tregkel_id', $this->ora_get_sequence('SC_TRANS_REGISTRASI_KELUAR'));
				$this->db->set('trans_kunj_pasien_tkpas_id', $param['kode_kunjungan']);
				$this->db->set('tregkel_noreg', $param['noreg']);
				$this->db->set('tregkel_nomr', $param['norm']);
				$this->db->insert('trans_registrasi_keluar');
			}
		}

		if ($this->db->trans_status() === TRUE && empty($response['msg'])) {
			$this->db->trans_commit();
			$response['msg'] .= 'Data berhasil disimpan/diubah.';
			$response['sukses'] = TRUE;
		} else {
			$this->db->trans_rollback();
			$response['msg'] .= 'Data gagal disimpan/diubah.';
		}
		return $response;
	}

	public function getRegistrasiKeluar($param = array()) {
		$where = "";
		$clause = array();

		if (!empty($param['kode_kunjungan'])) {
			$clause[] = " TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT
				TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN,
				TREGKEL_NOREG AS NOREG,
				TREGKEL_NOMR AS NOMR,
				TREGKEL_TGLJAM_KELUAR AS TGLJAM_KELUAR,
				REF_CARA_KELUAR_RCK_KODE AS KODE_CARA_KELUAR,
				REF_KEADAAN_KELUAR_RKK_KODE AS KODE_KEADAAN_KELUAR,
				TREGKEL_IS_MENINGGAL AS IS_MENINGGAL,
				TREGKEL_TGLJAM_MENINGGAL AS TGLJAM_MENINGGAL,
				REF_SEBAB_MENINGGAL_RSM_KODE AS KODE_SEBAB_MENINGGAL,
				REF_JENIS_DIAGNOSA_RJDIAG_KODE AS KODE_JENIS_DIAGNOSA,
				TREGKEL_DIAGNOSA AS DIAGNOSA,
				MST_ICD10CODE_MICD10_KODE AS KODE_ICD10,
				TREGKEL_KET_DIAG AS KET_DIAG,
				MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
				MST_PPKRS_MPPKRS_KODE AS KODE_PPKRS,
				TR_OPCLOSE_SHIFT_TTOCKRS_ID AS TTOCKRS_ID,
				TREGKEL_NO_SURAT_KEMATIAN AS NO_SURAT_KEMATIAN
			FROM TRANS_REGISTRASI_KELUAR TRK
			$where
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function hapus_data_kondisi_akhir($param) {
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'report' => array()
		);

		$db_kunjungan = $this->db->query("
			SELECT TKP.TKPAS_ID
				,TKP.TKPAS_NOREG
				,TKP.TKPAS_NOMR
				,COALESCE(MPAS.MPAS_IS_MENINGGAL, '0') AS IS_MENINGGAL
				,TMPDP.TMRPJPLY_ID
				,TRAP.TRAP_ID
				,TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID_TUJ
				,(
					SELECT COUNT(*)
					FROM TRANS_MR_PJ_DOKTER_PLY_LAIN TMPDPL
					WHERE COALESCE(TMPDPL.TMRPJPLYL_IS_BATAL, '0') = '0'
						AND TMPDPL.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
					) IS_RABER
			FROM TRANS_KUNJ_PASIEN TKP
			LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN TRANS_RUJUKAN_ANTAR_POLI TRAP ON TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			WHERE TKP.TKPAS_NOREG = '" . $param['noreg'] . "'
		")->row();
		$db_reg_keluar = $this->getRegistrasiKeluar(array('kode_kunjungan' => $db_kunjungan->TKPAS_ID));

		$this->db->trans_begin();

		if (!empty($db_kunjungan->TMRPJPLY_ID)) {
			$this->db->set('tmrpjply_lastupdate', 'NOW()', FALSE);
			$this->db->set('tmrpjply_userupdate', $this->session->userdata('userid'));
			$this->db->set("tmrpjply_tgl_selesai", NULL);
			$this->db->where('tmrpjply_id', $db_kunjungan->TMRPJPLY_ID);
			$this->db->update('trans_mr_pj_dokter_ply');
		}

		if (!empty($db_kunjungan->IS_RABER)) {
			$this->db->set('tmrpjplyl_lastupdate', 'NOW()', FALSE);
			$this->db->set('tmrpjplyl_userupdate', $this->session->userdata('userid'));
			$this->db->set("tmrpjplyl_tgl_selesai", NULL);
			$this->db->where('trans_kunj_tkpas_id', $db_kunjungan->TKPAS_ID);
			$this->db->update('trans_mr_pj_dokter_ply_lain');
		}

		if (!empty($db_kunjungan->IS_MENINGGAL)) {
			$this->db->set('mpas_lastupdate', 'NOW()', FALSE);
			$this->db->set('mpas_userupdate', $this->session->userdata('userid'));
			$this->db->set("mpas_is_meninggal", '0');
			$this->db->set("mpas_tgl_meninggal", NULL);
			$this->db->where('mpas_norm', $db_kunjungan->TKPAS_NOMR);
			$this->db->update('mst_pasien');
		}

		$this->db->set('tskpas_lastupdate', 'NOW()', FALSE);
		$this->db->set('tskpas_userupdate', $this->session->userdata('userid'));
		$this->db->set('ref_status_kunj_kode_reg', '01');
		$this->db->where('tskpas_noreg', $db_kunjungan->TKPAS_NOREG);
		$this->db->update('trans_status_kunj_pasien');

		$this->db->where('tregkel_noreg', $db_kunjungan->TKPAS_NOREG);
		$this->db->delete('TRANS_REGISTRASI_KELUAR');

		if ($this->db->affected_rows() > 0) {
			if (!empty($db_reg_keluar)) {
				$row_reg_keluar = $db_reg_keluar->row();

				$this->db->set('trans_kunj_pasien_tkpas_id', $row_reg_keluar->KODE_KUNJUNGAN);
				$this->db->set('thregkel_noreg', $row_reg_keluar->NOREG);
				$this->db->set('thregkel_nomr', $row_reg_keluar->NOMR);
				$this->db->set('thregkel_tgljam_keluar', $row_reg_keluar->TGLJAM_KELUAR);
				$this->db->set('ref_cara_keluar_rck_kode', $row_reg_keluar->KODE_CARA_KELUAR);
				$this->db->set('ref_keadaan_keluar_rkk_kode', $row_reg_keluar->KODE_KEADAAN_KELUAR);
				$this->db->set('thregkel_is_meninggal', $row_reg_keluar->IS_MENINGGAL);
				$this->db->set('thregkel_tgljam_meninggal', $row_reg_keluar->TGLJAM_MENINGGAL);
				$this->db->set('ref_sebab_meninggal_rsm_kode', $row_reg_keluar->KODE_SEBAB_MENINGGAL);
				$this->db->set('ref_jenis_diagnosa_rjdiag_kode', $row_reg_keluar->KODE_JENIS_DIAGNOSA);
				$this->db->set('thregkel_diagnosa', $row_reg_keluar->DIAGNOSA);
				$this->db->set('mst_icd10code_micd10_kode', $row_reg_keluar->KODE_ICD10);
				$this->db->set('thregkel_ket_diag', $row_reg_keluar->KET_DIAG);
				$this->db->set('mst_pegawai_mpg_kode', $row_reg_keluar->KODE_PEGAWAI);
				$this->db->set('mst_ppkrs_mppkrs_kode', $row_reg_keluar->KODE_PPKRS);
				$this->db->set('tr_opclose_shift_ttockrs_id', $row_reg_keluar->TTOCKRS_ID);
				$this->db->set('thregkel_deletedate', 'NOW()', FALSE);
				$this->db->set('thregkel_userdelete', $this->session->userdata('userid'));
				$this->db->set('thregkel_lastupdate', 'NOW()', FALSE);
				$this->db->set('thregkel_userupdate', $this->session->userdata('userid'));
				$this->db->set('tregkel_no_surat_kematian', $row_reg_keluar->NO_SURAT_KEMATIAN);

				$this->db->set('thregkel_id', "NEXTVAL('sc_trans_hapus_reg_keluar')", FALSE);
				$this->db->insert('trans_hapus_reg_keluar');
			}
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['sukses'] = FALSE;
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}

	public function loadKamarRawatOperasi($param) {
		$where = "";
		if (!empty($param['kodeRuang'])) {
			$where .= " AND MST_RUANG_MSR_KODE = '" . $param['kodeRuang'] . "' ";
		}
		$query = $this->db->query("
            SELECT  MKRWT_KODE
                    ,MKRWT_NAMA
            FROM MST_KAMAR_RAWAT
            INNER JOIN MST_RUANG ON MST_KAMAR_RAWAT.MST_RUANG_MSR_KODE = MST_RUANG.MSR_KODE
            WHERE MKRWT_ISAKTIF = '1'
                    AND REF_FUNGSI_RUANG_RFR_KODE = '4' " . $where . "
            ORDER BY MKRWT_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function dataDiagnosaPasienInacbg($param) {
		$query = $this->db->query("
            SELECT A.REF_JNS_DGNS_RJDG_KD JENIS_DIAGNOSA
                    ,A.MST_ICD10CD_MICD10_KD KODE_ICD10
                    ,C.MICD10_INACBGS_KODE KODE_ICD10_INACBG
            FROM TRANS_MR_DIAGNOSA A
            INNER JOIN SET_URUTAN_KELOMPOK_DIAG B ON B.REF_JNS_DGNS_RJDG_KD = A.REF_JNS_DGNS_RJDG_KD
            INNER JOIN MST_ICD10CODE C ON C.MICD10_KODE = A.MST_ICD10CD_MICD10_KD
            LEFT JOIN TRANS_UBAH_MR_DIAGNOSA D ON D.TRANS_MR_DIAG_DTDAKHIR_ID = A.DTDAKHIR_ID
            WHERE A.DTDAKHIR_NOREG = '" . $param['noreg'] . "'
                    AND B.SET_KEL_DIAG_SKDIAG_KODE = '01'
                    AND B.SUKDIAG_GRUP = 2
                    AND COALESCE(D.TUMSDIAG_ID, 0) = (
                            SELECT COALESCE(MAX(TUMSDIAG_ID), 0)
                            FROM TRANS_UBAH_MR_DIAGNOSA
                            WHERE TRANS_MR_DIAG_DTDAKHIR_ID = A.DTDAKHIR_ID
                            )
                    AND (
                            D.TUMSDIAG_STATUS_UBAH <> '2'
                            OR D.TUMSDIAG_STATUS_UBAH IS NULL
                            )
            ORDER BY B.SUKDIAG_NO_URUT ASC
        ");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function dataTindakanPasienInacbg($param) {
		$query = $this->db->query("
            SELECT A.MST_ICD9CM_MICD9CM_KODE KODE_ICD9
                        ,C.ICD9CM_INACBGS_KODE KODE_ICD9_INACBG
                FROM TRANS_MR_CODING_TIND A
                INNER JOIN REF_JENIS_TINDAKAN B ON B.RJTIND_KODE = A.REF_JNS_TIND_RJTIND_KODE
                INNER JOIN MST_ICD9CM C ON C.ICD9CM_KODE = A.MST_ICD9CM_MICD9CM_KODE
                LEFT JOIN TRANS_UBAH_CODING_TIND D ON D.TR_MR_COD_TIND_TMRCTIND_ID = A.TMRCTIND_ID
                WHERE A.TMRCTIND_NOREG = '" . $param['noreg'] . "'
                        AND COALESCE(D.TUCTIND_ID, 0) = (
                                SELECT COALESCE(MAX(TUCTIND_ID), 0)
                                FROM TRANS_UBAH_CODING_TIND
                                WHERE TR_MR_COD_TIND_TMRCTIND_ID = A.TMRCTIND_ID
                                )
                        AND (
                                D.TUCTIND_STATUS_UBAH <> '2'
                                OR D.TUCTIND_STATUS_UBAH IS NULL
                                )
                ORDER BY B.RJTIND_NO_URUT ASC
        ");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function loadNoPesertaPenjaminan($param) {
		$where = "";
		if (!empty($param['noreg'])) {
			$where .= " WHERE TCB.TCBYR_NOREG = '" . $param['noreg'] . "' ";
		}
		$query = $this->db->query("
            SELECT  TCB.TCBYR_NOMR
                    ,TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,TCB.TCBYR_NOREG
                    ,TCB.TCBYR_NOPST
            FROM TRANS_CARA_BAYAR TCB
            INNER JOIN MAP_CARA_BAYAR_INACBG MCBI ON MCBI.REF_CR_BYR_RCB_KODE = TCB.REF_CR_BYR_RCB_KODE " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadHierarchyPoliRuang($param) {
		$where = "";
		if (isset($param['kodeParent'])) {
			$count = count($param['kodeParent']);
			if ($count > 1) {
				$where .= " AND (";
				for ($i = 0; $i < $count; $i++) {
					if ($i == 0) {
						$where .= " MUI.MINS_PARENT LIKE '" . $param['kodeParent'][$i] . "%' ";
					} else {
						$where .= " OR MUI.MINS_PARENT LIKE '" . $param['kodeParent'][$i] . "%' ";
					}
				}
				$where .= " )";
			} else {
				for ($i = 0; $i < $count; $i++) {
					$where .= " AND MUI.MINS_PARENT LIKE '" . $param['kodeParent'][$i] . "%' ";
				}
			}
		}
		$query = $this->db->query("
            SELECT *
            FROM (
                    SELECT DISTINCT(MUI.MINS_KODE)
                            ,REPLACE(LPAD('- ', (LENGTH(MUI.MINS_PARENT)*2), '#'), '#', '&nbsp') || MINS_NAMA AS MINS_NAMA
                            ,MUI.MINS_PARENT
                            ,MUI.MINS_ISAKTIF
                    FROM (
                    WITH RECURSIVE MUI_HIER AS (
                        SELECT * FROM MST_UNIT_INSTALASI WHERE MINS_PARENT IS NULL
                        UNION ALL
                        SELECT MUI.*
                        FROM MST_UNIT_INSTALASI MUI
                        INNER JOIN MUI_HIER ON MUI_HIER.MINS_KODE = MUI.MINS_PARENT
                    )
                    SELECT * FROM MUI_HIER
                ) MUI
                    ORDER SIBLINGS BY MUI.MINS_KODE
                    ) MUI 
            WHERE MUI.MINS_ISAKTIF = '1' " . $where . "       
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function saveDokterPenanggungJawab($kodeTransaksi, $data, $dataDetail) {
		$this->db->trans_begin();
		$sukses = TRUE;
		if ($kodeTransaksi !== NULL) {
			$this->db->set('tmrpjply_lastupdate', 'NOW()', FALSE);
			$this->db->where('tmrpjply_id', $kodeTransaksi);
			$this->db->update('trans_mr_pj_dokter_ply', $data);
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			} else {
				$this->db->set('tupjply_id', "NEXTVAL('sc_trans_ubah_pj_ply')", FALSE);
				$this->db->set('tupjply_tanggal', 'NOW()', FALSE);
				$this->db->set('tupjply_lastupdate', 'NOW()', FALSE);
				$this->db->insert('trans_ubah_pj_ply', $dataDetail);
				if ($this->db->affected_rows() < 1) {
					$sukses = FALSE;
				}
			}
		} else {
			$this->db->set('tmrpjply_id', "NEXTVAL('sc_trans_mr_pj_dokter_ply')", FALSE);
			$this->db->set('tmrpjply_lastupdate', 'NOW()', FALSE);
			$this->db->insert('trans_mr_pj_dokter_ply', $data);
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
		}
		if ($this->db->trans_status() === TRUE && $sukses === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function data_perawat($kode_nama_pegawai) {
		$query = $this->db->query("
            SELECT MPG.MPG_KODE
                    ,MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG_GELAR_BELAKANG AS MPG_NAMA
                    ,MPG.MPG_INISIAL
            FROM TRANS_KETENAGAKERJAAN TK
            INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TK.MST_PEG_MPG_KODE
            WHERE TK.REF_JNS_TNGKRJ_RJKTK_KODE = '" . $this->global_kode_map_perawat . "'
                    AND (
                            TK.MST_PEG_MPG_KODE = '" . $kode_nama_pegawai . "'
                            OR LOWER(MPG.MPG_NAMA) LIKE LOWER('%" . $kode_nama_pegawai . "%')
                            )
            ORDER BY MPG.MPG_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return NULL;
		}
	}

	public function data_flexible_smf($param) {
		$query = $this->db->query("
           SELECT MS.MSMF_KODE
                    ,MS.MSMF_NAMA
            FROM MST_SMF MS
            WHERE MSMF_ISAKTIF = '1'
            ORDER BY MSMF_NAMA
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return NULL;
		}
	}

	public function data_user_login($param) {
		$where = "";
		if (isset($param['user_id'])) {
			if (!empty($param['user_id'])) {
				$where .= " AND MU.MU_USERID = '" . $param['user_id'] . "' ";
			}
		}
		if (isset($param['kodeDokter'])) {
			if (!empty($param['kodeDokter'])) {
				$where .= " AND MU.MST_PEG_MPG_KODE = '" . $param['kodeDokter'] . "' ";
			}
		}
		$query = $this->db->query("
           SELECT DISTINCT (MU.MU_USERID) AS MU_USERID
                    ,MU.MU_USERNAME
                    ,MPG.MPG_KODE
                    ,MPG.MPG_NIP
                    ,MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG AS MPG_NAMA
                    ,INITCAP(MPG.MPG_ALAMAT) AS MPG_ALAMAT
                    ,TUP.MST_UNIT_MSU_KODE
                    ,MUT.MSU_NAMA
                    ,CASE 
                            WHEN SUBSTR(MU.MST_UNIT_MSU_KODE, 0, 2) = '00'
                                    THEN '1'
                            ELSE '0'
                            END IS_DIREKSI
                    ,MPG.MST_SMF_MSMF_KODE        
            FROM MST_USER MU
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MU.MST_PEG_MPG_KODE
            LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
            LEFT JOIN MST_UNIT MUT ON MUT.MSU_KODE = TUP.MST_UNIT_MSU_KODE
            WHERE TUP.TUP_ISAKTIF = '1' " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function getDiagnosaMasuk($kode_kunjungan){
		$query = $this->db->query("
			SELECT TMD.DTDAKHIR_ID AS KODE_TRANSAKSI
				,TMD.DTDAKHIR_USERUPDATE AS USER_ID
				,TMD.DTDAKHIR_JENIS_KASUS AS JENIS_KASUS
				,TMD.MST_ICD10CD_MICD10_KD AS KODE_ICD10
				,TMD.REF_JNS_DGNS_RJDG_KD AS KODE_JENIS_DIAGNOSA
				,TMD.DTDAKHIR_KET_DIAG AS KET_DIAGNOSA
				,COALESCE(TMD.DTDAKHIR_ISKLAIM, '0') AS IS_KLAIM
				,COALESCE(TMD.DTDAKHIR_IS_INPUT_IRM, '0') AS IS_INPUT_RM
			FROM TRANS_MR_DIAGNOSA TMD
			WHERE COALESCE(TMD.DTDAKHIR_ISBATAL, '0') = '0'
				AND TMD.REF_JNS_DGNS_RJDG_KD = '01'
				AND (
					SELECT COUNT(TUMD.TRANS_MR_DIAG_DTDAKHIR_ID)
					FROM TRANS_UBAH_MR_DIAGNOSA TUMD
					WHERE TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
						AND TUMD.TUMSDIAG_STATUS_UBAH = '2'
					) = 0
				AND TR_KUNJ_PAS_TKPAS_ID = '$kode_kunjungan'	
		");

		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}



	public function save_pemeriksaan_awal($data) {
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);
		$db_bayar = $this->db->query("SELECT TSKP.REF_STATUS_KUNJ_KODE_BYR FROM TRANS_STATUS_KUNJ_PASIEN TSKP WHERE TSKP.TSKPAS_NOREG = '".$data['noRegPemeriksaanAwal']."' ")->row();
		$db_periksa = $this->loadPemeriksaanAwal($data['kode_kunjungan']);
		$db_diagnosa = $this->getDiagnosaMasuk($data['kode_kunjungan']);

		if($db_periksa === FALSE){
			$response['msg'] .= 'Data tidak valid, kunjungan tidak ditemukan.<br>Data gagal disimpan/diubah';
		}else{
			$this->db->trans_begin();
			$this->db->set('tpawal_bb', isset($data['bB']) ? $data['bB']:'');
			$this->db->set('tpawal_tb', isset($data['tB']) ? $data['tB']:'');
			$this->db->set('tpawal_td', isset($data['tekananDarah']) ? $data['tekananDarah']:'');
			$this->db->set('tpawal_imt', isset($data['mit']) ? $data['mit']:'');
			$this->db->set('tpawal_suhu', isset($data['suhu']) ? $data['suhu']:'');
			$this->db->set('tpawal_nadi', isset($data['frekuensiNadi']) ? $data['frekuensiNadi']:'');
			$this->db->set('tpawal_respirasi', isset($data['inputFrekuensiNafas']) ? $data['inputFrekuensiNafas']:'');
			$this->db->set('tpawal_kondisi_umum', isset($data['keadaanUmum']) ? $data['keadaanUmum']:'');
			$this->db->set('tpawal_kesadaran', isset($data['kesadaran']) ? $data['kesadaran']:'');
			$this->db->set('tpawal_kepala', isset($data['kepala']) ? $data['kepala']:'');
			$this->db->set('tpawal_leher', isset($data['leher']) ? $data['leher']:'');
			$this->db->set('tpawal_thorax', isset($data['thorax']) ? $data['thorax']:'');
			$this->db->set('tpawal_abdomen', isset($data['abdomen']) ? $data['abdomen']:'');
			$this->db->set('tpawal_extremitas', isset($data['extrimitas']) ? $data['extrimitas']:'');
			$this->db->set('tpawal_status_localis', isset($data['statusLocalis']) ? $data['statusLocalis']:'');
			$this->db->set('tpawal_lastupdate', 'NOW()', FALSE);
			$this->db->set('tpawal_userupdate',  $this->session->userdata('userid'));
			$this->db->set('ref_penyebab_sakit_rps_kode', isset($data['sebabSakitPw']) ? $data['sebabSakitPw']:'');
			$this->db->set('ref_tingkat_gawat_rtgwt_kode', isset($data['tingkatGawat']) ? $data['tingkatGawat']:'');
			$this->db->set('mst_pegawai_mpg_kode', isset($data['dokterPemeriksaAwal']) ? $data['dokterPemeriksaAwal']:'');
			$this->db->set('tpawal_anamnesa', isset($data['ketAnamnesa']) ? $data['ketAnamnesa']:'');
			if(!empty($db_periksa->TPAWAL_ID)){
				$this->db->where('tpawal_id', $db_periksa->TPAWAL_ID);
				$this->db->update('trans_mr_pemeriksaan_awal');
			}else{
				$this->db->set('tpawal_id', $this->ora_get_sequence('SC_TRANS_PEMERIKSAAN_AWAL'), FALSE);
				$this->db->set('tpawal_noreg', $db_periksa->TKPAS_NOREG);
				$this->db->set('tpawal_nomr', $db_periksa->TKPAS_NOMR);
				$this->db->set('trans_kunj_pasien_tkpas_id', $db_periksa->TKPAS_ID);
				$this->db->set('tpawal_insertdate', 'NOW()', FALSE);
				$this->db->set('tpawal_userinsert', $this->session->userdata('userid'));
				$this->db->insert('trans_mr_pemeriksaan_awal');
			}

			if(substr($db_periksa->TKPAS_NOREG, 0,2) == JNS_PLY_DARURAT && !empty($data['smfPelayananAwal'])){
				if($db_bayar->REF_STATUS_KUNJ_KODE_BYR != '10'){
					$this->db->set('mst_smf_msmf_kode', $data['smfPelayananAwal']);
					$this->db->where('tkpas_id', $db_periksa->TKPAS_ID);
					$this->db->update('trans_kunj_pasien');
				}else{
					$response['msg'] .= 'Data smf tidak bisa dirubah, sudah melakukan bayar pelunasan.<br>';
				}
			}

			if(substr($db_periksa->TKPAS_NOREG, 0,2) == JNS_PLY_DARURAT && !empty($data['slct_jenis_diagnosa_pa'])){
				if($db_diagnosa !== FALSE && ($db_diagnosa->row()->IS_KLAIM == '1' || $db_diagnosa->row()->IS_INPUT_RM == '1')){
					$response['msg'] .= 'Data diagnosa masuk tidak dapat diubah, sudah diverifikasi oleh rekam medik.';
				}else{
					if($db_diagnosa){
						$db_diagnosa = $db_diagnosa->row();
						$this->db->set('tumsdiag_id', $this->ora_get_sequence('SC_TRANS_UBAH_MR_DIAGNOSA'), FALSE);
						$this->db->set('trans_mr_diag_dtdakhir_id', $db_diagnosa->KODE_TRANSAKSI);
						$this->db->set('ref_alasan_rals_kode', '99');
						$this->db->set('tumsdiag_keterangan', 'ubah dari pelayanan pemeriksaan_awal');
						$this->db->set('tumsdiag_lastupdate', 'NOW()', FALSE);
						$this->db->set('tumsdiag_userupdate',  $this->session->userdata('userid'));
						$this->db->set('ref_jns_dgns_rjdg_kd', $db_diagnosa->KODE_JENIS_DIAGNOSA);
						$this->db->set('tumsdiag_jenis_kasus', $db_diagnosa->JENIS_KASUS);
						$this->db->set('mst_icd10cd_micd10_kd', $db_diagnosa->KODE_ICD10);
						$this->db->set('tumsdiag_ket_diag', $db_diagnosa->KET_DIAGNOSA);
						$this->db->set('tumsdiag_status_ubah', '1');
						$this->db->set('tuskpas_sysdate', 'NOW()', FALSE);
						$this->db->set('tuskpas_usersys', $db_diagnosa->USER_ID);
						$this->db->insert('trans_ubah_mr_diagnosa');
					}

					$this->db->set("dtdakhir_lastupdate", "TO_DATE('" . $data['input_tanggal_diagnosa_pa'] . ' ' . $data['input_jam_diagnosa_pa'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('dtdakhir_userupdate', $this->session->userdata('userid'));
					$this->db->set('mst_icd10cd_micd10_kd', $data['input_kode_diagnosa_pa']);
					$this->db->set('ref_jns_dgns_rjdg_kd', $data['slct_jenis_diagnosa_pa']);
					$this->db->set('dtdakhir_jenis_kasus', $data['slct_jenis_kasus_pa']);
					$this->db->set('dtdakhir_ket_diag', $data['text_ket_diagnosa_pa']);
					if (!empty($data['input_kode_trans_diagnosa_pa'])) {
						$this->db->where('dtdakhir_id', $data['input_kode_trans_diagnosa_pa']);
						$this->db->update('trans_mr_diagnosa');
					} else {
						$this->db->set('dtdakhir_id', $this->ora_get_sequence('SC_TRANS_MR_DIAGNOSA'), FALSE);
						$this->db->set('dtdakhir_noreg', $db_periksa->TKPAS_NOREG);
						$this->db->set('tr_kunj_pas_tkpas_id', $db_periksa->TKPAS_ID);
						// $this->db->set('dtdakhir_nomr', $db_periksa->TKPAS_NOMR);
						$this->db->set('dtdakhir_nomr', str_pad(str_replace(".", "", $db_periksa->TKPAS_NOMR), 8, "0", STR_PAD_LEFT));
						$this->db->set('dtdakhir_isklaim', '0');
						$this->db->set('dtdakhir_is_input_irm', '0');
						$this->db->insert('trans_mr_diagnosa');
					}
				}
			}

			if ($this->db->trans_status() === TRUE) {
				$response['msg'] .= 'Data berhasil disimpan/diubah';
				$response['sukses'] = TRUE;
				$this->db->trans_commit();
			} else {
				$response['msg'] .= 'Data gagal disimpan/diubah';
				$this->db->trans_rollback();
			}
		}

		return $response;
	}

	public function load_all_setting_produk($param) {
		$response = array(
			'query_exist_tindakan' => FALSE,
			'query_map_produk' => FALSE
		);
		$query_exist_tindakan = $this->db->query("
            SELECT *
            FROM TRANS_PELAYANAN_PASIEN
            WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['id_kunjungan'] . "'
                    AND MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "'
                    AND TPPAS_TGL_PLY = TO_DATE('" . $param['tanggal_tindakan'] . "', 'DD-MM-YYYY HH24:MI:SS')
                    AND COALESCE(TPPAS_STATUS_BATAL, 0) = 0  
        ");
		if ($query_exist_tindakan->num_rows() > 0) {
			$response['query_exist_tindakan'] = TRUE;
		}
		$query_map_produk = $this->db->query("
            SELECT MPRO.MPRO_KODE
                    ,MPRO.MPRO_NAMA
                    ,COALESCE(MPRO.MPRO_INPUT_MANUAL, 0) AS MPRO_INPUT_MANUAL
                    ,RKT.RKTIND_NAMA
                    ,CASE 
                            WHEN MPRO.REF_FRM_TND_RFTIND_KD IS NOT NULL
                                    OR MPRO.REF_JNS_TENAGAKERJA_KD IS NOT NULL
                                    THEN MPRO.REF_FRM_TND_RFTIND_KD || '_' || MPRO.REF_JNS_TENAGAKERJA_KD
                            ELSE NULL
                            END REF_FRM_TND_RFTIND_KD
                   ,MPRO.REF_FRM_TND_RFTIND_KD AS IS_REQUIRED    
                   ,MKL.MKL_KODE
                   ,MKL.MKL_NAMA   
            FROM MST_PRODUK MPRO
            LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MPRO.REF_KLAS_TIND_RKTIND_KODE
            LEFT JOIN MST_KEGIATAN_LOGBOOK MKL ON MKL.MKL_KODE = MPRO.MST_KEG_LOGB_MKL_KODE
            WHERE MPRO.MPRO_ISAKTIF = '1'
                    AND COALESCE(MKL.MKL_ISAKTIF, 1) = 1 
                    AND MPRO.MPRO_KODE = '" . $param['kode_produk'] . "'
        ");
		if ($query_map_produk->num_rows() > 0) {
			$response['query_map_produk'] = $query_map_produk->row();
		}
		return $response;
	}

	public function load_global_penolong_persalinan($param) {
		$query = $this->db->query("
            SELECT MPG.MPG_KODE
                    ,CASE 
                            WHEN MPG.MPG_GELAR_DEPAN IS NOT NULL
                                    THEN MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
                            ELSE INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
                            END MPG_NAMA
            FROM MST_PEGAWAI MPG
            INNER JOIN MAP_FORMASI_DKT MFD ON MFD.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
            WHERE MPG.MPG_ISAKTIF = '1'
                    AND MFD.MFDR_ISAKTIF = '1'
                    AND MFD.REF_FORMASI_TIND_RFTIND_KODE = '" . $param['kode_posisi'] . "'
            ORDER BY MPG.MPG_NAMA 
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_check_status_melahirkan($param) {
		$where = "";
		if (!empty($param['id_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['id_kunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT CASE 
                            WHEN TMK.TKLAHIR_ID IS NOT NULL
                                    OR TMKU.TKLAHIR_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.TKLAHIR_ID IS NOT NULL
                                                            THEN TMK.TRNS_KNJ_PSIEN_TKPS_ID
                                                    ELSE TMKU.TRNS_KNJ_PSIEN_TKPS_ID
                                                    END
                            ELSE CASE 
                                            WHEN TMKT.TKLAHIR_ID IS NOT NULL
                                                    THEN TMKT.TRNS_KNJ_PSIEN_TKPS_ID
                                            ELSE TKP.TKPAS_ID
                                            END
                            END TKPAS_ID
                    ,CASE 
                            WHEN TMK.TKLAHIR_ID IS NOT NULL
                                    OR TMKU.TKLAHIR_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.TKLAHIR_ID IS NOT NULL
                                                            THEN TMK.TKLAHIR_NOREG
                                                    ELSE TMKU.TKLAHIR_NOREG
                                                    END
                            ELSE CASE 
                                            WHEN TMKT.TKLAHIR_ID IS NOT NULL
                                                    THEN TMKT.TKLAHIR_NOREG
                                            ELSE TKP.TKPAS_NOREG
                                            END
                            END TKPAS_NOREG
                    ,TKP.TKPAS_NOMR
                    ,INITCAP(MP.MPAS_NAMA) AS MPAS_NAMA
                    ,INITCAP(MP.MPAS_NAMA_SUTRI) AS MPAS_NAMA_SUTRI
                    ,CASE 
                            WHEN TMK.TKLAHIR_ID IS NOT NULL
                                    OR TMKU.TKLAHIR_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.TKLAHIR_ID IS NOT NULL
                                                            THEN TMK.TKLAHIR_ID
                                                    ELSE TMKU.TKLAHIR_ID
                                                    END
                            ELSE TMKT.TKLAHIR_ID
                            END TKLAHIR_ID
                    ,CASE 
                            WHEN TMK.TKLAHIR_ID IS NOT NULL
                                    OR TMKU.TKLAHIR_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.TKLAHIR_ID IS NOT NULL
                                                            THEN TMKL.THML_ID
                                                    ELSE TMKLU.THML_ID
                                                    END
                            ELSE TMKLT.THML_ID
                            END THML_ID
                    ,CASE 
                            WHEN TMK.TKLAHIR_ID IS NOT NULL
                                    OR TMKU.TKLAHIR_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMK.TKLAHIR_ID IS NOT NULL
                                                            THEN TMB.TBAYI_ID
                                                    ELSE TMBU.TBAYI_ID
                                                    END
                            ELSE TMBT.TBAYI_ID
                            END TBAYI_ID
                    ,CASE 
                            WHEN UPPER(MP.MPAS_GENDER) = 'P'
                                    THEN 1
                            ELSE 0
                            END MPAS_GENDER
                    ,(EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR))) AGE
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            LEFT JOIN TRANS_MR_KELAHIRAN TMK ON TMK.TRNS_KNJ_PSIEN_TKPS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_MR_KELAHIRAN TMKU ON TMKU.TKLAHIR_NOREG = TKP.TKPAS_NOREG_ASAL
            LEFT JOIN TRANS_MR_KEHAMILAN TMKL ON TMKL.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_MR_KEHAMILAN TMKLU ON TMKLU.THML_NOREG = TKP.TKPAS_NOREG_ASAL
            LEFT JOIN TRANS_MR_BAYI TMB ON TMB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_MR_BAYI TMBU ON TMBU.TBAYI_NOREG_IBU = TKP.TKPAS_NOREG_ASAL
            LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
                    AND TKPT.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
            LEFT JOIN TRANS_MR_KELAHIRAN TMKT ON TMKT.TRNS_KNJ_PSIEN_TKPS_ID = TKPT.TKPAS_ID
            LEFT JOIN TRANS_MR_KEHAMILAN TMKLT ON TMKLT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPT.TKPAS_ID
            LEFT JOIN TRANS_MR_BAYI TMBT ON TMBT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPT.TKPAS_ID
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function save_global_tab_melahirkan($param, $data_kunjungan, $data_kelahiran, $data_kehamilan, $data_bayi) {
		$response = array(
			'sukses' => TRUE,
			'msg' => ''
		);
		$this->db->trans_begin();
		$this->db->where('tkpas_id', $param['data']['id_kunjungan']);
		$this->db->update('trans_kunj_pasien', $data_kunjungan);
		if ($this->db->affected_rows() > 0) {
			$id_kehamilan = '';
			if ($param['data']['THML_TGL_LAHIR_SEBELUM']) {
				$this->db->set("thml_tgl_lahir_sebelum", "TO_DATE('" . $param['data']['THML_TGL_LAHIR_SEBELUM'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			}
			$this->db->set('thml_lastupdate', 'NOW()', FALSE);
			if ($param['data']['THML_ID']) {
				$id_kehamilan = $param['data']['THML_ID'];
				$this->db->where('thml_id', $id_kehamilan);
				$this->db->update('trans_mr_kehamilan', $data_kehamilan);
			} else {
				$id_kehamilan = $this->ora_get_sequence('SC_TRANS_MR_KEHAMILAN');
				$this->db->set('thml_id', $id_kehamilan, FALSE);
				$this->db->insert('trans_mr_kehamilan', $data_kehamilan);
			}
			if ($this->db->affected_rows() > 0) {
				if ($param['data']['TKLAHIR_TGL']) {
					$this->db->set("tklahir_tgl", "TO_DATE('" . $param['data']['TKLAHIR_TGL'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				}
				$this->db->set('tklahir_lastupdate', 'NOW()', FALSE);
				$this->db->set('trans_mr_kehamilan_thml_id', $id_kehamilan, FALSE);
				if ($param['data']['TKLAHIR_ID']) {
					$this->db->where('tklahir_id', $param['data']['TKLAHIR_ID']);
					$this->db->update('trans_mr_kelahiran', $data_kelahiran);
				} else {
					$this->db->set('tklahir_id', "NEXTVAL('sc_trans_mr_kelahiran')", FALSE);
					$this->db->insert('trans_mr_kelahiran', $data_kelahiran);
				}
				if ($this->db->affected_rows() > 0) {
					$this->db->set('tbayi_lastupdate', 'NOW()', FALSE);
					$this->db->set('trans_mr_kehamilan_thml_id', $id_kehamilan, FALSE);
					if ($param['data']['TBAYI_ID']) {
						$this->db->where('tbayi_id', $param['data']['TBAYI_ID']);
						$this->db->update('trans_mr_bayi', $data_bayi);
					} else {
						$this->db->set('tbayi_id', "NEXTVAL('sc_trans_mr_bayi')", FALSE);
						$this->db->insert('trans_mr_bayi', $data_bayi);
					}
					if ($this->db->affected_rows() > 1) {
						$response['sukses'] = FALSE;
						$response['msg'] = 'Data status bayi gagal disimpan/diubah';
					}
				} else {
					$response['sukses'] = FALSE;
					$response['msg'] = 'Data kelahiran gagal disimpan/diubah';
				}
			} else {
				$response['sukses'] = FALSE;
				$response['msg'] = 'Data kehamilan gagal disimpan/diubah';
			}
		} else {
			$response['sukses'] = FALSE;
			$response['msg'] = 'Data kunjungan gagal diubah';
		}
		if ($this->db->trans_status() === TRUE && $response['sukses'] === TRUE) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
			return $response;
		} else {
			$this->db->trans_rollback();
			return $response;
		}
	}

	public function load_global_tab_kelahiran($param) {
		$where = "";
		if (!empty($param['id_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['id_kunjungan'] . "' ";
		}

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT TKP.TKPAS_ID
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMB.TBAYI_NOMR_IBU
                                                    ELSE TMBU.TBAYI_NOMR_IBU
                                                    END
                            ELSE CASE 
                                            WHEN TMBLT.TMRBL_ID IS NOT NULL
                                                    THEN TMBT.TBAYI_NOMR_IBU
                                            ELSE MP.MPAS_NORM_IBU
                                            END
                            END MPAS_NORM_IBU
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN UPPER(MPB.MPAS_NAMA)
                                                    ELSE UPPER(MPBU.MPAS_NAMA)
                                                    END
                            ELSE CASE 
                                            WHEN TMBLT.TMRBL_ID IS NOT NULL
                                                    THEN UPPER(MPBT.MPAS_NAMA)
                                            ELSE UPPER(MP.MPAS_NAMA_IBU)
                                            END
                            END MPAS_NAMA_IBU
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN MPB.MPAS_NOIDENT
                                                    ELSE MPBU.MPAS_NOIDENT
                                                    END
                            ELSE CASE 
                                            WHEN TMBLT.TMRBL_ID IS NOT NULL
                                                    THEN MPBT.MPAS_NOIDENT
                                            ELSE ''
                                            END
                            END MPAS_NOIDENT_IBU
                    ,CASE 
							WHEN TMBL.TMRBL_ID IS NOT NULL
								OR TMBLU.TMRBL_ID IS NOT NULL
								THEN CASE 
									WHEN TMBL.TMRBL_ID IS NOT NULL
										THEN UPPER(MPB.MPAS_ALAMAT) || CASE 
											WHEN MPB.MPAS_RT IS NOT NULL
												THEN ',' || ' RT.' || MPB.MPAS_RT
											ELSE ''
											END || CASE 
											WHEN MPB.MPAS_RW IS NOT NULL
												THEN ' RW.' || MPB.MPAS_RW
											ELSE ''
											END || CASE 
											WHEN MPB.REF_KELURAHAN_RKL_KODE IS NOT NULL
												THEN ' ' || UPPER(RKELB.RKL_NAMA)
											ELSE ''
											END || CASE 
											WHEN MPB.REF_KECAMATAN_RKC_KODE IS NOT NULL
												THEN ', ' || UPPER(RKECB.RKC_NAMA )
											ELSE ''
											END || CASE 
											WHEN MPB.REF_KOTAKAB_RKO_KODE IS NOT NULL
												THEN ', ' || UPPER(RKABB.RKO_NAMA)
											ELSE ''
											END || CASE 
											WHEN MPB.REF_PROPINSI_RPR_KODE IS NOT NULL
												THEN ', ' || UPPER(RPROB.RPR_NAMA)
											ELSE ''
											END
									ELSE UPPER(MPBU.MPAS_ALAMAT) || CASE 
										WHEN MPBU.MPAS_RT IS NOT NULL
											THEN ',' || ' RT.' || MPBU.MPAS_RT
										ELSE ''
										END || CASE 
										WHEN MPBU.MPAS_RW IS NOT NULL
											THEN ' RW.' || MPBU.MPAS_RW
										ELSE ''
										END || CASE 
										WHEN MPBU.REF_KELURAHAN_RKL_KODE IS NOT NULL
											THEN ' ' || UPPER(RKELBU.RKL_NAMA)
										ELSE ''
										END || CASE 
										WHEN MPBU.REF_KECAMATAN_RKC_KODE IS NOT NULL
											THEN ', ' || UPPER(RKECBU.RKC_NAMA) 
										ELSE ''
										END || CASE 
										WHEN MPBU.REF_KOTAKAB_RKO_KODE IS NOT NULL
											THEN ', ' || UPPER(RKABBU.RKO_NAMA)
										ELSE ''
										END || CASE 
										WHEN MPBU.REF_PROPINSI_RPR_KODE IS NOT NULL
											THEN ', ' || UPPER(RPROBU.RPR_NAMA)
										ELSE ''
										END
									END
							ELSE CASE 
								WHEN TMBLT.TMRBL_ID IS NOT NULL
									THEN UPPER(MPBT.MPAS_ALAMAT) || CASE 
										WHEN MPBT.MPAS_RT IS NOT NULL
											THEN ',' || ' RT.' || MPBT.MPAS_RT
										ELSE ''
										END || CASE 
										WHEN MPBT.MPAS_RW IS NOT NULL
											THEN ' RW.' || MPBT.MPAS_RW
										ELSE ''
										END || CASE 
										WHEN MPBT.REF_KELURAHAN_RKL_KODE IS NOT NULL
											THEN ' ' || UPPER(RKELBT.RKL_NAMA) 
										ELSE ''
										END || CASE 
										WHEN MPBT.REF_KECAMATAN_RKC_KODE IS NOT NULL
											THEN ', ' || UPPER(RKECBT.RKC_NAMA) 
										ELSE ''
										END || CASE 
										WHEN MPBT.REF_KOTAKAB_RKO_KODE IS NOT NULL
											THEN ', ' || UPPER(RKABBT.RKO_NAMA)
										ELSE ''
										END || CASE 
										WHEN MPBT.REF_PROPINSI_RPR_KODE IS NOT NULL
											THEN ', ' || UPPER(RPROBT.RPR_NAMA)
										ELSE ''
										END
								ELSE UPPER(MP.MPAS_ALAMAT) || CASE 
									WHEN MP.MPAS_RT IS NOT NULL
										THEN ',' || ' RT.' || MP.MPAS_RT
									ELSE ''
									END || CASE 
									WHEN MP.MPAS_RW IS NOT NULL
										THEN ' RW.' || MP.MPAS_RW
									ELSE ''
									END || CASE 
									WHEN MP.REF_KELURAHAN_RKL_KODE IS NOT NULL
										THEN ' ' || UPPER(RKEL.RKL_NAMA) 
									ELSE ''
									END || CASE 
									WHEN MP.REF_KECAMATAN_RKC_KODE IS NOT NULL
										THEN ', ' || UPPER(RKEC.RKC_NAMA) 
									ELSE ''
									END || CASE 
									WHEN MP.REF_KOTAKAB_RKO_KODE IS NOT NULL
										THEN ', ' || UPPER(RKAB.RKO_NAMA)
									ELSE ''
									END || CASE 
									WHEN MP.REF_PROPINSI_RPR_KODE IS NOT NULL
										THEN ', ' || UPPER(RPRO.RPR_NAMA)
									ELSE ''
									END
								END
							END ALAMAT_IBU
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN UPPER(COALESCE(MP.MPAS_NAMA_AYAH,MPB.MPAS_NAMA_SUTRI))
                                                    ELSE UPPER(MPBU.MPAS_NAMA_SUTRI)
                                                    END
                            ELSE CASE 
                                            WHEN TMBLT.TMRBL_ID IS NOT NULL
                                                    THEN UPPER(MPBT.MPAS_NAMA_SUTRI)
                                            ELSE UPPER(MP.MPAS_NAMA_AYAH)
                                            END
                            END MPAS_NAMA_AYAH
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMK.TKLAHIR_MGTS
                                                    ELSE TMKU.TKLAHIR_MGTS
                                                    END
                            ELSE TMKT.TKLAHIR_MGTS
                            END TKLAHIR_MGTS
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN COALESCE(TMK.TKLAHIR_IS_RS, 0)
                                                    ELSE COALESCE(TMKU.TKLAHIR_IS_RS, 0)
                                                    END
                            ELSE COALESCE(TMKT.TKLAHIR_IS_RS, 0)
                            END TKLAHIR_IS_RS
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN COALESCE(TMK.TKLAHIR_IS_DOKTER, 0)
                                                    ELSE COALESCE(TMKU.TKLAHIR_IS_DOKTER, 0)
                                                    END
                            ELSE COALESCE(TMKT.TKLAHIR_IS_DOKTER, 0)
                            END TKLAHIR_IS_DOKTER
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMK.MST_PEGAWAI_MPG_KODE
                                                    ELSE TMKU.MST_PEGAWAI_MPG_KODE
                                                    END
                            ELSE TMKT.MST_PEGAWAI_MPG_KODE
                            END MST_PEGAWAI_MPG_KODE
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMK.RF_CR_MLHRKN_RCMLHR_KD
                                                    ELSE TMKU.RF_CR_MLHRKN_RCMLHR_KD
                                                    END
                            ELSE TMKT.RF_CR_MLHRKN_RCMLHR_KD
                            END RF_CR_MLHRKN_RCMLHR_KD
                            
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN RCM.RCMLAHIR_NAMA
                                                    ELSE RCMU.RCMLAHIR_NAMA
                                                    END
                            ELSE RCMT.RCMLAHIR_NAMA
                            END RCMLAHIR_NAMA         
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
                                                    ELSE MPGU.MPG_GELAR_DEPAN || ' ' || INITCAP(MPGU.MPG_NAMA) || ' ' || MPGU.MPG_GELAR_BELAKANG
                                                    END
                            ELSE MPGT.MPG_GELAR_DEPAN || ' ' || INITCAP(MPGT.MPG_NAMA) || ' ' || MPGT.MPG_GELAR_BELAKANG
                            END MPG_NAMA
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_ID
                                                    ELSE TMBLU.TMRBL_ID
                                                    END
                            ELSE TMBLT.TMRBL_ID
                            END TMRBL_ID
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_NOMR_BAYI
                                                    ELSE TMBLU.TMRBL_NOMR_BAYI
                                                    END
                            ELSE CASE 
                                            WHEN TMBLT.TMRBL_ID IS NOT NULL
                                                    THEN TMBLT.TMRBL_NOMR_BAYI
                                            ELSE TKP.TKPAS_NOMR
                                            END
                            END TMRBL_NOMR_BAYI
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_NOREG_BAYI
                                                    ELSE TMBLU.TMRBL_NOREG_BAYI
                                                    END
                            ELSE CASE 
                                            WHEN TMBLT.TMRBL_ID IS NOT NULL
                                                    THEN TMBLT.TMRBL_NOREG_BAYI
                                            ELSE TKP.TKPAS_NOREG
                                            END
                            END TMRBL_NOREG_BAYI
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN COALESCE(TMBL.TMRBL_KEADAAN_BAYI, 1)
                                                    ELSE COALESCE(TMBLU.TMRBL_KEADAAN_BAYI, 1)
                                                    END
                            ELSE COALESCE(TMBLT.TMRBL_KEADAAN_BAYI, 1)
                            END TMRBL_KEADAAN_BAYI
                    , MP.MPAS_GENDER TMRBL_GENDER
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_APGAR
                                                    ELSE TMBLU.TMRBL_APGAR
                                                    END
                            ELSE TMBLT.TMRBL_APGAR
                            END TMRBL_APGAR
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_BB_LAHIR
                                                    ELSE TMBLU.TMRBL_BB_LAHIR
                                                    END
                            ELSE TMBLT.TMRBL_BB_LAHIR
                            END TMRBL_BB_LAHIR
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_PJ_LAHIR
                                                    ELSE TMBLU.TMRBL_PJ_LAHIR
                                                    END
                            ELSE TMBLT.TMRBL_PJ_LAHIR
                            END TMRBL_PJ_LAHIR
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_LK_LAHIR
                                                    ELSE TMBLU.TMRBL_LK_LAHIR
                                                    END
                            ELSE TMBLT.TMRBL_LK_LAHIR
                            END TMRBL_LK_LAHIR
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_ANAK_KE
                                                    ELSE TMBLU.TMRBL_ANAK_KE
                                                    END
                            ELSE TMBLT.TMRBL_ANAK_KE
                            END TMRBL_ANAK_KE
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN COALESCE(TMBL.TMRBL_STATUS_INFEKSI, 0)
                                                    ELSE COALESCE(TMBLU.TMRBL_STATUS_INFEKSI, 0)
                                                    END
                            ELSE COALESCE(TMBLT.TMRBL_STATUS_INFEKSI, 0)
                            END TMRBL_STATUS_INFEKSI
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN COALESCE(TMBL.TMRBL_STATUS_TUNA, 0)
                                                    ELSE COALESCE(TMBLU.TMRBL_STATUS_TUNA, 0)
                                                    END
                            ELSE COALESCE(TMBLT.TMRBL_STATUS_TUNA, 0)
                            END TMRBL_STATUS_TUNA
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID
                                                    ELSE TMBLU.TRANS_KUNJ_PASIEN_TKPAS_ID
                                                    END
                            ELSE CASE 
                                            WHEN TMBLT.TMRBL_ID IS NOT NULL
                                                    THEN TMBLT.TRANS_KUNJ_PASIEN_TKPAS_ID
                                            ELSE TKP.TKPAS_ID
                                            END
                            END TRANS_KUNJ_PASIEN_TKPAS_ID

                    ,CASE 
							WHEN TMBL.TMRBL_ID IS NOT NULL
								OR TMBLU.TMRBL_ID IS NOT NULL
								THEN CASE 
										WHEN TMBL.TMRBL_ID IS NOT NULL
											THEN TMK.MST_PEGAWAI_MPG_KODE
										ELSE TMKU.MST_PEGAWAI_MPG_KODE
										END
							ELSE TMKT.MST_PEGAWAI_MPG_KODE
							END KODE_PENOLONG_PERSALINAN
					,CASE 
							WHEN TMBL.TMRBL_ID IS NOT NULL
								OR TMBLU.TMRBL_ID IS NOT NULL
								THEN CASE 
										WHEN TMBL.TMRBL_ID IS NOT NULL
											THEN MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG
										ELSE MPGU.MPG_GELAR_DEPAN || ' ' || INITCAP(MPGU.MPG_NAMA) || ' ' || MPGU.MPG_GELAR_BELAKANG
										END
							ELSE MPGT.MPG_GELAR_DEPAN || ' ' || INITCAP(MPGT.MPG_NAMA) || ' ' || MPGT.MPG_GELAR_BELAKANG
							END NAMA_PENOLONG_PERSALINAN
					,CASE 
							WHEN TMBL.TMRBL_ID IS NOT NULL
								OR TMBLU.TMRBL_ID IS NOT NULL
								THEN CASE 
										WHEN TMBL.TMRBL_ID IS NOT NULL
											THEN TMPDPB.MST_PEG_MPG_KODE
										ELSE TMPDPU.MST_PEG_MPG_KODE
										END
							ELSE TMPDPT.MST_PEG_MPG_KODE
							END KODE_PJ_DOKTER_PLY
					,CASE 
							WHEN TMBL.TMRBL_ID IS NOT NULL
								OR TMBLU.TMRBL_ID IS NOT NULL
								THEN CASE 
										WHEN TMBL.TMRBL_ID IS NOT NULL
											THEN PJ.MPG_GELAR_DEPAN || ' ' || INITCAP(PJ.MPG_NAMA) || ' ' || PJ.MPG_GELAR_BELAKANG
										ELSE PJU.MPG_GELAR_DEPAN || ' ' || INITCAP(PJU.MPG_NAMA) || ' ' || PJU.MPG_GELAR_BELAKANG
										END
							ELSE PJT.MPG_GELAR_DEPAN || ' ' || INITCAP(PJT.MPG_NAMA) || ' ' || PJT.MPG_GELAR_BELAKANG
							END NAMA_PJ_DOKTER_PLY
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TRANS_MR_BAYI_TBAYI_ID
                                                    ELSE TMBLU.TRANS_MR_BAYI_TBAYI_ID
                                                    END
                            ELSE TMBLT.TRANS_MR_BAYI_TBAYI_ID
                            END TRANS_MR_BAYI_TBAYI_ID
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_DIAGNOSA_BAYI
                                                    ELSE TMBLU.TMRBL_DIAGNOSA_BAYI
                                                    END
                            ELSE TMBLT.TMRBL_DIAGNOSA_BAYI
                            END TMRBL_DIAGNOSA_BAYI
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.REF_PNYBAB_INFKS_RPI_KD
                                                    ELSE TMBLU.REF_PNYBAB_INFKS_RPI_KD
                                                    END
                            ELSE TMBLT.REF_PNYBAB_INFKS_RPI_KD
                            END REF_PNYBAB_INFKS_RPI_KD
                     ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN RPI.RPI_NAMA
                                                    ELSE RPIU.RPI_NAMA
                                                    END
                            ELSE RPIT.RPI_NAMA
                            END RPI_NAMA           
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.REF_SEBAB_KTUNA_RSKTUNA_KD
                                                    ELSE TMBLU.REF_SEBAB_KTUNA_RSKTUNA_KD
                                                    END
                            ELSE TMBLT.REF_SEBAB_KTUNA_RSKTUNA_KD
                            END REF_SEBAB_KTUNA_RSKTUNA_KD
                            

                   ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN RSK.RSKTUNA_NAMA
                                                    ELSE RSKU.RSKTUNA_NAMA
                                                    END
                            ELSE RSKT.RSKTUNA_NAMA
                            END RSKTUNA_NAMA         
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.REF_JNS_KTUNA_RJTUNA_KD
                                                    ELSE TMBLU.REF_JNS_KTUNA_RJTUNA_KD
                                                    END
                            ELSE TMBLT.REF_JNS_KTUNA_RJTUNA_KD
                            END REF_JNS_KTUNA_RJTUNA_KD
                      ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN RJK.RJTUNA_NAMA
                                                    ELSE RJKU.RJTUNA_NAMA
                                                    END
                            ELSE RJKT.RJTUNA_NAMA
                            END RJTUNA_NAMA
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.REF_SEBAB_MNGL_RSM_KODE
                                                    ELSE TMBLU.REF_SEBAB_MNGL_RSM_KODE
                                                    END
                            ELSE TMBLT.REF_SEBAB_MNGL_RSM_KODE
                            END REF_SEBAB_MNGL_RSM_KODE
                            
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN RSM.RSM_NAMA
                                                    ELSE RSMU.RSM_NAMA
                                                    END
                            ELSE RSMT.RSM_NAMA
                            END RSM_NAMA 	       
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.REF_KMTAN_PRINTL_RKPERI_KD
                                                    ELSE TMBLU.REF_KMTAN_PRINTL_RKPERI_KD
                                                    END
                            ELSE TMBLT.REF_KMTAN_PRINTL_RKPERI_KD
                            END REF_KMTAN_PRINTL_RKPERI_KD
                            
                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN RKP.RKPERI_NAMA
                                                    ELSE RKPU.RKPERI_NAMA
                                                    END
                            ELSE RKPT.RKPERI_NAMA
                            END RKP_NAMA        


                    ,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.TMRBL_NO_SURAT
                                                    ELSE TMBLU.TMRBL_NO_SURAT
                                                    END
                            ELSE TMBLT.TMRBL_NO_SURAT
                            END TMRBL_NO_SURAT
                    ,CASE 
							WHEN TMBL.TMRBL_ID IS NOT NULL
								OR TMBLU.TMRBL_ID IS NOT NULL
								THEN CASE 
										WHEN TMBL.TMRBL_ID IS NOT NULL
											THEN CASE 
													WHEN TO_CHAR(TMK.TKLAHIR_TGL, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
														THEN initcap(TRIM(UPPER(TO_CHAR(TMK.TKLAHIR_TGL, 'DAY', 'nls_date_language = INDONESIAN'))))
														ELSE initcap(TRIM(UPPER(TO_CHAR(MP.MPAS_TGL_LHR, 'DAY', 'nls_date_language = INDONESIAN'))))
													END
										ELSE CASE 
												WHEN TO_CHAR(TMKU.TKLAHIR_TGL, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
													THEN initcap(TRIM(UPPER(TO_CHAR(TMKU.TKLAHIR_TGL, 'DAY', 'nls_date_language = INDONESIAN'))))
													ELSE initcap(TRIM(UPPER(TO_CHAR(MP.MPAS_TGL_LHR, 'DAY', 'nls_date_language = INDONESIAN'))))
												END
										END
							ELSE CASE 
									WHEN TO_CHAR(TMKT.TKLAHIR_TGL, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
										THEN initcap(TRIM(UPPER(TO_CHAR(TMKT.TKLAHIR_TGL, 'DAY', 'nls_date_language = INDONESIAN'))))
										ELSE initcap(TRIM(UPPER(TO_CHAR(MP.MPAS_TGL_LHR, 'DAY', 'nls_date_language = INDONESIAN'))))
									END
							END HARI_LAHIR
					,CASE 
							WHEN TMBL.TMRBL_ID IS NOT NULL
								OR TMBLU.TMRBL_ID IS NOT NULL
								THEN CASE 
										WHEN TMBL.TMRBL_ID IS NOT NULL
											THEN CASE 
													WHEN TO_CHAR(TMBL.TMRBL_TGL_LAHIR, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
														THEN TO_CHAR(TMBL.TMRBL_TGL_LAHIR, 'DD-MM-YYYY')
														ELSE TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
													END
										ELSE CASE 
												WHEN TO_CHAR(TMBLU.TMRBL_TGL_LAHIR, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
													THEN TO_CHAR(TMBLU.TMRBL_TGL_LAHIR, 'DD-MM-YYYY')
													ELSE TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
												END
										END
							ELSE CASE 
									WHEN TO_CHAR(TMBLT.TMRBL_TGL_LAHIR, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
										THEN TO_CHAR(TMBLT.TMRBL_TGL_LAHIR, 'DD-MM-YYYY')
										ELSE TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
									END
							END TGL_LAHIR
					,CASE 
							WHEN TMBL.TMRBL_ID IS NOT NULL
								OR TMBLU.TMRBL_ID IS NOT NULL
								THEN CASE 
										WHEN TMBL.TMRBL_ID IS NOT NULL
											THEN CASE 
													WHEN TO_CHAR(TMBL.TMRBL_TGL_LAHIR, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
														THEN TO_CHAR(TMBL.TMRBL_TGL_LAHIR, 'HH24:MI:SS')
														ELSE TO_CHAR(MP.MPAS_TGL_LHR, 'HH24:MI:SS')
													END
										ELSE CASE 
												WHEN TO_CHAR(TMBLU.TMRBL_TGL_LAHIR, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
													THEN TO_CHAR(TMBLU.TMRBL_TGL_LAHIR, 'HH24:MI:SS')
													ELSE TO_CHAR(MP.MPAS_TGL_LHR, 'HH24:MI:SS')
												END
										END
							ELSE CASE 
									WHEN TO_CHAR(TMBLT.TMRBL_TGL_LAHIR, 'DD-MM-YYYY') = TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY')
										THEN TO_CHAR(TMBLT.TMRBL_TGL_LAHIR, 'HH24:MI:SS')
										ELSE TO_CHAR(MP.MPAS_TGL_LHR, 'HH24:MI:SS')
									END
							END JAM_LAHIR
					,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMBL.REF_LETAK_POS_BAYI_RLPB_KODE
                                                    ELSE TMBLU.REF_LETAK_POS_BAYI_RLPB_KODE
                                                    END
                            ELSE TMBLT.REF_LETAK_POS_BAYI_RLPB_KODE
                            END REF_LETAK_POS_BAYI_RLPB_KODE
					,CASE 
                            WHEN TMBL.TMRBL_ID IS NOT NULL
                                    OR TMBLU.TMRBL_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN TMBL.TMRBL_ID IS NOT NULL
                                                            THEN TMK.TKLAHIR_ID
                                                    ELSE TMKU.TKLAHIR_ID
                                                    END
                            ELSE TMKT.TKLAHIR_ID
                            END TKLAHIR_ID
                                
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            LEFT JOIN REF_KELURAHAN RKEL ON RKEL.RKL_KODE = MP.REF_KELURAHAN_RKL_KODE
			LEFT JOIN REF_KECAMATAN RKEC ON RKEC.RKC_KODE = MP.REF_KECAMATAN_RKC_KODE
			LEFT JOIN REF_KOTAKAB RKAB ON RKAB.RKO_KODE = MP.REF_KOTAKAB_RKO_KODE
			LEFT JOIN REF_PROPINSI RPRO ON RPRO.RPR_KODE = MP.REF_PROPINSI_RPR_KODE
            
            /*part data kunjungan*/
            LEFT JOIN TRANS_MR_BAYI_LAHIR TMBL ON TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            
            LEFT JOIN REF_KEMATIAN_PERINATAL RKP ON RKP.RKPERI_KODE = TMBL.REF_KMTAN_PRINTL_RKPERI_KD
            LEFT JOIN REF_SEBAB_MENINGGAL RSM ON RSM.RSM_KODE = TMBL.REF_SEBAB_MNGL_RSM_KODE
            LEFT JOIN REF_PENYEBAB_INFEKSI RPI ON RPI.RPI_KODE = TMBL.REF_PNYBAB_INFKS_RPI_KD
            LEFT JOIN REF_SEBAB_KETUNAAN RSK ON RSK.RSKTUNA_KODE = TMBL.REF_SEBAB_KTUNA_RSKTUNA_KD
            LEFT JOIN REF_JENIS_KETUNAAN RJK ON RJK.RJTUNA_KODE = TMBL.REF_JNS_KTUNA_RJTUNA_KD
            LEFT JOIN TRANS_MR_BAYI TMB ON TMB.TBAYI_ID = TMBL.TRANS_MR_BAYI_TBAYI_ID
            LEFT JOIN MST_PASIEN MPB ON MPB.MPAS_NORM = TMB.TBAYI_NOMR_IBU            
            LEFT JOIN REF_KELURAHAN RKELB ON RKELB.RKL_KODE = MPB.REF_KELURAHAN_RKL_KODE
			LEFT JOIN REF_KECAMATAN RKECB ON RKECB.RKC_KODE = MPB.REF_KECAMATAN_RKC_KODE
			LEFT JOIN REF_KOTAKAB RKABB ON RKABB.RKO_KODE = MPB.REF_KOTAKAB_RKO_KODE
			LEFT JOIN REF_PROPINSI RPROB ON RPROB.RPR_KODE = MPB.REF_PROPINSI_RPR_KODE
            LEFT JOIN TRANS_MR_KELAHIRAN TMK ON TMK.TRNS_KNJ_PSIEN_TKPS_ID = TMB.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDPB ON TMPDPB.TRANS_KUNJ_TKPAS_ID = TMK.TRNS_KNJ_PSIEN_TKPS_ID
            LEFT JOIN REF_CARA_MELAHIRKAN RCM ON RCM.RCMLAHIR_KODE = TMK.RF_CR_MLHRKN_RCMLHR_KD
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMK.MST_PEGAWAI_MPG_KODE
            LEFT JOIN MST_PEGAWAI PJ ON PJ.MPG_KODE = TMPDPB.MST_PEG_MPG_KODE
            
            /*part data kunjungan utama*/
            LEFT JOIN TRANS_MR_BAYI_LAHIR TMBLU ON TMBLU.TMRBL_NOREG_BAYI = TKP.TKPAS_NOREG_ASAL

            
            LEFT JOIN REF_KEMATIAN_PERINATAL RKPU ON RKPU.RKPERI_KODE = TMBLU.REF_KMTAN_PRINTL_RKPERI_KD
            LEFT JOIN REF_SEBAB_MENINGGAL RSMU ON RSMU.RSM_KODE = TMBLU.REF_SEBAB_MNGL_RSM_KODE
            LEFT JOIN REF_PENYEBAB_INFEKSI RPIU ON RPIU.RPI_KODE = TMBLU.REF_PNYBAB_INFKS_RPI_KD
            LEFT JOIN REF_SEBAB_KETUNAAN RSKU ON RSKU.RSKTUNA_KODE = TMBLU.REF_SEBAB_KTUNA_RSKTUNA_KD
            LEFT JOIN REF_JENIS_KETUNAAN RJKU ON RJKU.RJTUNA_KODE = TMBLU.REF_JNS_KTUNA_RJTUNA_KD
            LEFT JOIN TRANS_MR_BAYI TMBU ON TMBU.TBAYI_ID = TMBLU.TRANS_MR_BAYI_TBAYI_ID
            LEFT JOIN MST_PASIEN MPBU ON MPBU.MPAS_NORM = TMBU.TBAYI_NOMR_IBU
            LEFT JOIN REF_KELURAHAN RKELBU ON RKELBU.RKL_KODE = MPBU.REF_KELURAHAN_RKL_KODE
			LEFT JOIN REF_KECAMATAN RKECBU ON RKECBU.RKC_KODE = MPBU.REF_KECAMATAN_RKC_KODE
			LEFT JOIN REF_KOTAKAB RKABBU ON RKABBU.RKO_KODE = MPBU.REF_KOTAKAB_RKO_KODE
			LEFT JOIN REF_PROPINSI RPROBU ON RPROBU.RPR_KODE = MPBU.REF_PROPINSI_RPR_KODE
            LEFT JOIN TRANS_MR_KELAHIRAN TMKU ON TMKU.TRNS_KNJ_PSIEN_TKPS_ID = TMBU.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDPU ON TMPDPU.TRANS_KUNJ_TKPAS_ID = TMKU.TRNS_KNJ_PSIEN_TKPS_ID
            LEFT JOIN REF_CARA_MELAHIRKAN RCMU ON RCMU.RCMLAHIR_KODE = TMKU.RF_CR_MLHRKN_RCMLHR_KD
            LEFT JOIN MST_PEGAWAI MPGU ON MPGU.MPG_KODE = TMKU.MST_PEGAWAI_MPG_KODE
            LEFT JOIN MST_PEGAWAI PJU ON PJ.MPG_KODE = TMPDPU.MST_PEG_MPG_KODE
            LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
                    AND TKPT.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
                    
            /*part data kunjungan transfer*/        
            LEFT JOIN TRANS_MR_BAYI_LAHIR TMBLT ON TMBLT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPT.TKPAS_ID
            
            LEFT JOIN REF_KEMATIAN_PERINATAL RKPT ON RKPT.RKPERI_KODE = TMBLT.REF_KMTAN_PRINTL_RKPERI_KD
            LEFT JOIN REF_SEBAB_MENINGGAL RSMT ON RSMT.RSM_KODE = TMBLT.REF_SEBAB_MNGL_RSM_KODE
            LEFT JOIN REF_PENYEBAB_INFEKSI RPIT ON RPIT.RPI_KODE = TMBLT.REF_PNYBAB_INFKS_RPI_KD
            LEFT JOIN REF_SEBAB_KETUNAAN RSKT ON RSKT.RSKTUNA_KODE = TMBLT.REF_SEBAB_KTUNA_RSKTUNA_KD
            LEFT JOIN REF_JENIS_KETUNAAN RJKT ON RJKT.RJTUNA_KODE = TMBLT.REF_JNS_KTUNA_RJTUNA_KD
            LEFT JOIN TRANS_MR_BAYI TMBT ON TMBT.TBAYI_ID = TMBLT.TRANS_MR_BAYI_TBAYI_ID
            LEFT JOIN MST_PASIEN MPBT ON MPBT.MPAS_NORM = TMBT.TBAYI_NOMR_IBU
            LEFT JOIN REF_KELURAHAN RKELBT ON RKELBT.RKL_KODE = MPBT.REF_KELURAHAN_RKL_KODE
			LEFT JOIN REF_KECAMATAN RKECBT ON RKECBT.RKC_KODE = MPBT.REF_KECAMATAN_RKC_KODE
			LEFT JOIN REF_KOTAKAB RKABBT ON RKABBT.RKO_KODE = MPBT.REF_KOTAKAB_RKO_KODE
			LEFT JOIN REF_PROPINSI RPROBT ON RPROBT.RPR_KODE = MPBT.REF_PROPINSI_RPR_KODE
            LEFT JOIN TRANS_MR_KELAHIRAN TMKT ON TMKT.TRNS_KNJ_PSIEN_TKPS_ID = TMBT.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDPT ON TMPDPT.TRANS_KUNJ_TKPAS_ID = TMKT.TRNS_KNJ_PSIEN_TKPS_ID
            LEFT JOIN REF_CARA_MELAHIRKAN RCMT ON RCMT.RCMLAHIR_KODE = TMKT.RF_CR_MLHRKN_RCMLHR_KD
            LEFT JOIN MST_PEGAWAI MPGT ON MPGT.MPG_KODE = TMKT.MST_PEGAWAI_MPG_KODE
            LEFT JOIN MST_PEGAWAI PJT ON PJ.MPG_KODE = TMPDPT.MST_PEG_MPG_KODE
            
            /*part data parameter*/
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function save_global_tab_kelahirkan($param, $data) {
		$this->db->trans_begin();
		$sukses = TRUE;
		$this->db->set('tmrbl_lastupdate', 'NOW()', FALSE);
		if ($param['TMRBL_ID']) {
			$this->db->where('tmrbl_id', $param['TMRBL_ID']);
			$this->db->update('trans_mr_bayi_lahir', $data);
		} else {
			$this->db->set('tmrbl_id', "NEXTVAL('sc_trans_mr_bayi_lahir')", FALSE);
			$this->db->insert('trans_mr_bayi_lahir', $data);
		}
		if ($this->db->affected_rows() > 1) {
			$sukses = FALSE;
		}
		if ($this->db->trans_status() === TRUE && $sukses === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function global_user_id($param) {
		$query = $this->db->query("
             SELECT   DISTINCT(MU.MU_USERID) AS MU_USERID
                    ,MU.MU_USERNAME
                    ,MPG.MPG_KODE
                    ,MPG.MPG_NIP
                    ,MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG AS MPG_NAMA
                    ,INITCAP(MPG.MPG_ALAMAT) AS MPG_ALAMAT
                    ,TUP.MST_UNIT_MSU_KODE
                    ,MUT.MSU_NAMA
                    ,TK.REF_JNS_TNGKRJ_RJKTK_KODE
            FROM MST_USER MU
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MU.MST_PEG_MPG_KODE
            LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
            LEFT JOIN MST_UNIT MUT ON MUT.MSU_KODE = TUP.MST_UNIT_MSU_KODE
            LEFT JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MPG.MPG_KODE
            WHERE TUP.TUP_ISAKTIF = '1'
                    AND MU.MU_USERID = '" . $param['user_id'] . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_global_last_bayar($param) {
		$where = "";
		$query = $this->db->query("
            SELECT TKP.TKPAS_ID
                    ,CASE 
                            WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
                                    THEN TO_CHAR(TP.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')
                            ELSE TO_CHAR(TPU.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')
                            END TPBYR_TGL_BAYAR
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
            LEFT JOIN (
                    SELECT TP.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,MAX(TP.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
                    FROM TRANS_PEMBAYARAN TP
                    WHERE COALESCE(TP.TPBYR_ISBATAL, 0) = 0
                            AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
                            AND TP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['id_kunjungan'] . "'
                    GROUP BY TP.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN (
                    SELECT TPU.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,MAX(TPU.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
                    FROM TRANS_PEMBAYARAN TPU
                    LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID_UTAMA = TPU.TRANS_KUNJ_PASIEN_TKPAS_ID
                    WHERE COALESCE(TPU.TPBYR_ISBATAL, 0) = 0
                            AND TPU.TPBYR_JENIS_PEMBAYARAN = '2'
                            AND TKPU.TKPAS_ID = '" . $param['id_kunjungan'] . "'
                    GROUP BY TPU.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TPU ON TPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPU.TKPAS_ID
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND COALESCE(TKPU.TKPAS_ISBATAL, 0) = 0
                    AND TKP.TKPAS_ID = '" . $param['id_kunjungan'] . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_global_input_tindakan($param) {
		$response = array(
			'data_group_bulan' => FALSE,
			'data_total' => FALSE,
			'data' => FALSE
		);
		$where = "";

		//part parameter condition
		if (!empty($param['id_kunjungan'])) {
			$where .= " AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['id_kunjungan'] . "' ";
		}
		if (!empty($param['kode_bulan'])) {
			$where .= " AND TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM') = '" . $param['kode_bulan'] . "' ";
		}

		//part list service action
		$query = $this->db->query("
            SELECT TPP.TPPAS_ID AS id_pelayanan
                    ,TPP.TRANS_KUNJ_PASIEN_TKPAS_ID AS id_kunjungan
                    ,TPP.TPPAS_NOREG AS noreg
                    ,TPP.TPPAS_NOMR AS norm
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY HH24:MI:SS') AS tgl_pelayanan
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY HH24:MI:SS') AS jam_pelayanan
                    ,TPP.MST_PRODUK_MPRO_KODE AS kode_produk
                    ,MPRO.MPRO_NAMA AS nama_produk
                    ,COALESCE(MPRO.MPRO_INPUT_MANUAL, 0) AS is_manual
                    ,COALESCE(TPP.TPPAS_IS_CITO, 0) AS is_cito
                    ,TPP.TPPAS_QTY AS qty
                    ,TPP.TPPAS_HARGA AS harga
                    ,TPP.TRANS_RUANG_RAWAT_TRRWT_ID AS id_ruang_rawat
                    ,COALESCE(TRR.MST_RUANG_MSR_KODE, TPP.MST_UNIT_INSTALASI_MINS_KODE) AS kode_poli_ruang
                    ,COALESCE(MR.MSR_NAMA, MUI.MINS_NAMA) AS nama_poli_ruang
                    ,COALESCE(TPP.TPPAS_STATUS_BATAL, 0) AS status_batal
                    ,TPP.REF_ALASAN_RALS_KODE AS kode_alasan_batal
                    ,RA.RALS_NAMA AS nama_alasan_batal
                    ,TPP.TPPAS_KET_BATAL AS keterangan_batal
                    ,CASE 
                            WHEN TPP.TPPAS_USERBATAL IS NOT NULL
                                    THEN TPP.TPPAS_USERBATAL
                            ELSE CASE 
                                            WHEN TPP.TPPAS_USERUPDATE IS NOT NULL
                                                    THEN TPP.TPPAS_USERUPDATE
                                            ELSE TPP.TPPAS_USERINSERT
                                            END
                            END user_id
                    ,MPRO.REF_KLAS_TIND_RKTIND_KODE AS kode_klasifikasi
                    ,RKT.RKTIND_NAMA AS nama_klasifikasi
                    ,CASE 
                            WHEN MPRO.REF_FRM_TND_RFTIND_KD IS NOT NULL
                                    OR MPRO.REF_JNS_TENAGAKERJA_KD IS NOT NULL
                                    THEN MPRO.REF_FRM_TND_RFTIND_KD || '_' || MPRO.REF_JNS_TENAGAKERJA_KD
                            ELSE NULL
                            END kode_set_formasi
                    ,TPPLY.TPPLY_ID AS id_pelaksana
                    ,COALESCE(TPPLY.TPPLY_ISPERSEN, 0) AS is_persen
                    ,CASE 
                            WHEN TPPLY.TPPLY_ISPERSEN = '1'
                                    THEN ((TPP.TPPAS_HARGA * TPPLY.TPPLY_DISKON) / 100)
                            ELSE COALESCE(TPPLY.TPPLY_DISKON, 0)
                            END diskon
                    ,RFT.RFTIND_KODE AS kode_formasi
                    ,RFT.RFTIND_NAMA AS nama_formasi
                    ,TPPLY.MST_PEG_MPG_KODE AS kode_pegawai
                    ,CASE 
                            WHEN MPG.MPG_GELAR_DEPAN IS NOT NULL
                                    THEN MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || MPG.MPG_GELAR_BELAKANG
                            ELSE INITCAP(MPG.MPG_NAMA) || MPG.MPG_GELAR_BELAKANG
                            END nama_pegawai
                    ,TPPLY.MST_PEG_RES_MPRES_KODE AS kode_pegawai_residen
                    ,MPR.MPRES_NAMA AS nama_pegawai_residen
                    ,CASE WHEN TPPLY.MST_PEG_MPG_KODE IS NOT NULL
                        THEN
                            CASE WHEN MPG.MPG_GELAR_DEPAN IS NOT NULL
                                THEN RFT.RFTIND_NAMA||' / '||MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || MPG.MPG_GELAR_BELAKANG
                                ELSE
                                    RFT.RFTIND_NAMA||' / '||INITCAP(MPG.MPG_NAMA) || MPG.MPG_GELAR_BELAKANG
                                END
                        ELSE
                            RFT.RFTIND_NAMA||' / '||MPR.MPRES_NAMA
                        END nama_pelaksana     
                    ,THUTJ.THUTJ_ID AS id_obat
                    ,DTHUTJ.DTHUTJ_ID AS id_detail_obat
                    ,COALESCE(DTHUTJ.DTHUTJ_TGH_JSRS, 0) AS js_rs
                    ,COALESCE(DTHUTJ.DTHUTJ_TGH_JSBHP, 0) AS js_hp
                    ,COALESCE(DTHUTJ.DTHUTJ_TGH_JSALAT, 0) AS js_alat
                    ,COALESCE(DTHUTJ.DTHUTJ_TGH_JPOPERATOR, 0) AS jp_op
                    ,COALESCE(DTHUTJ.DTHUTJ_TGH_JPANESTHESI, 0) AS jp_an
                    ,COALESCE(DTHUTJ.DTHUTJ_TGH_JPPARAMEDIK, 0) AS jp_pm
            FROM TRANS_PELAYANAN_PASIEN TPP
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TPP.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TPP.REF_ALASAN_RALS_KODE
            LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MPRO.REF_KLAS_TIND_RKTIND_KODE
            LEFT JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
            LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = TPPLY.REF_FRM_TND_RFTIND_KD
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
            LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TPPLY.MST_PEG_RES_MPRES_KODE
            LEFT JOIN TRANS_HIST_UBAH_TGH_JMN THUTJ ON THUTJ.TRANS_PLYPAS_TPPAS_ID = TPP.TPPAS_ID
                    AND THUTJ.THUTJ_ISAKTIF = '1'
            LEFT JOIN DET_TRANS_HIST_UBAH_TGH_JMN DTHUTJ ON DTHUTJ.TR_HIST_UB_TG_JMN_THUTJ_ID = THUTJ.THUTJ_ID
            WHERE REF_KATEGORI_PLY_RKPL_KODE = 1 " . $where . "
            ORDER BY TPP.TPPAS_TGL_PLY ASC
                    ,TPP.TPPAS_ID ASC
                    ,TPPLY.TPPLY_ID ASC
        ");
		if ($query->num_rows() > 0) {
			$response['data'] = $query->result_array();

			//part group month
			$query_group_bulan = $this->db->query("
             SELECT  TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM') AS KODE_BULAN
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'Month', 'nls_date_language = INDONESIAN') AS NAMA_BULAN
            FROM TRANS_PELAYANAN_PASIEN TPP
            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0 " . $where . "
            GROUP BY TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM')
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'Month', 'nls_date_language = INDONESIAN')
            ORDER BY KODE_BULAN ASC
                    ,NAMA_BULAN ASC
            ");
			if ($query_group_bulan->num_rows() > 0) {
				$response['data_group_bulan'] = $query_group_bulan->result_array();
			}

			//part group total cash
			$query_total = $this->db->query("
            SELECT TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,SUM(TPP.TPPAS_HARGA) AS TPPAS_HARGA
            FROM TRANS_PELAYANAN_PASIEN TPP
            INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0
                    AND REF_KATEGORI_PLY_RKPL_KODE = '1' " . $where . "
            GROUP BY TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
            ");
			if ($query_total->num_rows() > 0) {
				$response['data_total'] = $query_total->row();
			}
		}
		return $response;
	}

	public function load_general_data_kunjungan_pasien($param) {
		$where = "";
		$where_ruang = "";

		if (isset($param['kode_unit_pacu']) && in_array($param['kode_unit_pacu'], $this->global_array_group_unit) == false) {
			$where_ruang .= " AND REF_FUNGSI_RUANG_RFR_KODE <> '3' ";
		}
		if (isset($param['kode_ruang']) && !empty($param['kode_ruang'])) {
			$where_ruang .= " AND TRR.MST_RUANG_MSR_KODE = '" . $param['kode_ruang'] . "' ";
		}
		if (!empty($param['kode_kunjungan'])) {
			$where .= "  AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
			SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
				,TKPU.TKPAS_ID AS KODE_KUNJUNGAN_UTAMA
				,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REGISTRASI
				,TO_CHAR(TKPU.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REGISTRASI_UTAMA
				,TKP.TKPAS_NOREG AS NOREG
				,TKPU.TKPAS_NOREG AS NOREG_UTAMA
				,TKP.TKPAS_NOMR AS NORM
				,TKP.MST_PEGAWAI_MPG_KODE AS KODE_DOKTER_KUNJUNGAN
				,(
					SELECT LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)
					FROM MST_PEGAWAI MPG
					WHERE MPG.MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
					) AS NAMA_DOKTER_KUNJUNGAN
				,CASE 
					WHEN (
							SELECT COUNT(MPG.MPG_KODE)
							FROM MST_PEGAWAI MPG
							WHERE MPG.MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
								AND MPG.MPG_TIPE_PEGAWAI <> '3'
								AND MPG.MPG_TIPE_PEGAWAI <> '9'
							) > 0
						THEN 1
					ELSE 0
					END IS_DEFAULT_DPJP_KUNJUNGAN
				,TKPU.MST_PEGAWAI_MPG_KODE AS KODE_DOKTER_KUNJUNGAN_UTAMA
				,COALESCE(TKP.TKPAS_ISMELAHIRKAN, 0) AS IS_MELAHIRKAN
				,COALESCE(TKPU.TKPAS_ISMELAHIRKAN, 0) AS IS_MELAHIRKAN_UTAMA
				,TKP.MST_SMF_MSMF_KODE AS KODE_SMF
				,TKPU.MST_SMF_MSMF_KODE AS KODE_SMF_UTAMA
				,MS.MSMF_NAMA AS NAMA_SMF
				,MSU.MSMF_NAMA AS NAMA_SMF_UTAMA
				,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_UNIT_PELAYANAN
				,TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_UNIT_PELAYANAN_UTAMA
				,RJP.RJPLY_NAMA AS NAMA_UNIT_PELAYANAN
				,RJPU.RJPLY_KODE AS NAMA_UNIT_PELAYANAN_UTAMA
				,CASE 
					WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
						THEN 1
					ELSE 0
					END IS_PELAYANAN_IRJ
				,COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) AS KODE_STATUS_RUJUK
				,CASE 
					WHEN COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) = 1
						THEN CASE 
								WHEN TWPOLI_ID IS NOT NULL
									THEN MR_TWP.MSR_NAMA
								ELSE MUI_TKPU.MINS_NAMA
								END
					ELSE '-'
					END NAMA_UNIT_ASAL_RUJUK
				,COALESCE(MUI.MINS_MAX_BACKDATE_PLY, 0) AS KODE_MIN_MAX_BACKDATE
				,TO_CHAR((NOW() - MUI.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS') AS TGL_MIN_BACKDATE
				,TO_CHAR((NOW() + MUI.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS') AS TGL_MAX_BACKDATE
				,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
				,MP.MPAS_NAMA_SUTRI AS NAMA_SUTRI
				,MP.MPAS_UMUR_PERKIRAAN AS UMUR_PERKIRAAN
				,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_LAHIR
				,DATE_TRUNC('day', (EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR)) * 12 + EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR)))) AS UMUR_BULAN
				,CASE 
					WHEN (EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR))) <> 0
						THEN (EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR))) || ' th ' || (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))) || ' bl ' || DATE_TRUNC('day', NOW() - (MP.MPAS_TGL_LHR + INTERVAL '1 month' * ((EXTRACT(YEAR FROM AGE(NOW()), MP.MPAS_TGL_LHR))) * 12 + (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))))) || ' hari '
					WHEN (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))) <> 0
						THEN (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))) || ' bl ' || DATE_TRUNC('day', NOW() - (MP.MPAS_TGL_LHR + INTERVAL '1 month' * ((EXTRACT(YEAR FROM AGE(NOW()), MP.MPAS_TGL_LHR))) * 12 + (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))))) || ' hari '
					ELSE DATE_TRUNC('day', NOW() - (MP.MPAS_TGL_LHR + INTERVAL '1 month' * ((EXTRACT(YEAR FROM AGE(NOW()), MP.MPAS_TGL_LHR))) * 12 + (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))))) || ' hari '
					END UMUR_DETAIL
				,CASE 
					WHEN UPPER(MP.MPAS_GENDER) = 'L'
						THEN 'Laki-Laki'
					WHEN UPPER(MP.MPAS_GENDER) = 'P'
						THEN 'Perempuan'
					ELSE 'Belum Tahu'
					END GENDER
				,UPPER(MP.MPAS_GENDER) AS JENIS_KELAMIN
				,COALESCE(MP.MPAS_NOTELP, '-') AS NO_TELP
				,COALESCE(MP.MPAS_STATUS_WNI, 0) AS KODE_STATUS_WNI
				,INITCAP(MP.MPAS_ALAMAT) AS ALAMAT
				,INITCAP(MP.MPAS_ALAMAT) || CASE 
					WHEN MP.MPAS_RT IS NOT NULL
						THEN ' RT.' || MP.MPAS_RT
					ELSE ''
					END || CASE 
					WHEN MP.MPAS_RW IS NOT NULL
						THEN ' RW.' || MP.MPAS_RW
					ELSE ''
					END || CASE 
					WHEN MP.REF_KELURAHAN_RKL_KODE IS NOT NULL
						THEN ' ' || RKL.RKL_NAMA
					ELSE ''
					END || CASE 
					WHEN MP.REF_KECAMATAN_RKC_KODE IS NOT NULL
						THEN ' ' || RKC.RKC_NAMA
					ELSE ''
					END || CASE 
					WHEN MP.REF_KOTAKAB_RKO_KODE IS NOT NULL
						THEN ' ' || RKO.RKO_NAMA
					ELSE ''
					END || CASE 
					WHEN MP.REF_PROPINSI_RPR_KODE IS NOT NULL
						THEN ' ' || RPR.RPR_NAMA
					ELSE ''
					END AS ALAMAT_LENGKAP
				,COALESCE(MP.MPAS_RT, '-') AS RT
				,COALESCE(MP.MPAS_RW, '-') AS RW
				,COALESCE(MP.MPAS_KODEPOS, '-') AS KODE_POS
				,INITCAP(COALESCE(MP.MPAS_NAMA_IBU, '-')) AS NAMA_IBU
				,INITCAP(COALESCE(MP.MPAS_NAMA_AYAH, '-')) AS NAMA_AYAH
				,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TANGGAL_LAHIR
				,MP.REF_GOLDAR_RGD_KODE AS KODE_GOLDAR
				,CASE 
					WHEN MP.REF_GOLDAR_RGD_KODE IS NOT NULL
						THEN RG.RGD_NAMA
					ELSE '-'
					END NAMA_GOLDAR
				,CASE WHEN (SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID) FROM TRANS_CARA_BAYAR TCB WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID)  > 0
					THEN (
						SELECT STRING_AGG(TCB.REF_CR_BYR_RCB_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					)
					ELSE (
						SELECT STRING_AGG(TCB.REF_CR_BYR_RCB_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
					)
					END KODE_CARA_BAYAR	
				 ,CASE WHEN (SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID) FROM TRANS_CARA_BAYAR TCB WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID)  > 0
					THEN (
						SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					)
					ELSE (
						SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
					)
					END NAMA_CARA_BAYAR		
				 ,CASE WHEN (SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID) FROM TRANS_CARA_BAYAR TCB WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID)  > 0
					THEN (
						CASE 
						WHEN (
								SELECT STRING_AGG(RCB.RCB_TIPE_JAMINAN::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
								) LIKE '%1%'
							THEN 1
						ELSE 0
						END
					)
					ELSE (
						CASE 
						WHEN (
								SELECT STRING_AGG(RCB.RCB_TIPE_JAMINAN::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
								) LIKE '%1%'
							THEN 1
						ELSE 0
						END
					)	
					END IS_JKN	
				,TCKP.MST_PASIEN_MPAS_NORM AS KODE_CATATAN_KHUSUS
				,TCKP.TCKPAS_ALERGI AS ALERGI
				,TCKP.TCKPAS_ALERGI_OBT AS ALERGI_OBAT
				,TCKP.TCKPAS_CAT_KHUSUS AS CATATAN_KHUSUS
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN TBL_TRR.TRRWT_ID
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN TRR_TWP.TRRWT_ID
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN TRR_TWO.TRRWT_ID
					ELSE NULL
					END KODE_RUANG_RAWAT
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN TRR.MST_RUANG_MSR_KODE
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN TRR_TWP.MST_RUANG_MSR_KODE
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN TRR_TWO.MST_RUANG_MSR_KODE
					ELSE NULL
					END KODE_RUANG
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN MR.MSR_NAMA
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN MR_TWP.MSR_NAMA
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN MR_TWO.MSR_NAMA
					ELSE NULL
					END NAMA_RUANG
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN TRR.MST_KMR_RWT_MKRWT_KODE
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN TRR_TWP.MST_KMR_RWT_MKRWT_KODE
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN TRR_TWO.MST_KMR_RWT_MKRWT_KODE
					ELSE NULL
					END KODE_KAMAR
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN MKR.MKRWT_NAMA
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN MKR_TWP.MKRWT_NAMA
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN MKR_TWO.MKRWT_NAMA
					ELSE NULL
					END NAMA_KAMAR
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN TRR.MST_BED_RWT_MBRWT_KODE
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN TRR_TWP.MST_BED_RWT_MBRWT_KODE
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN TRR_TWO.MST_BED_RWT_MBRWT_KODE
					ELSE NULL
					END KODE_BED
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN MBR.MBRWT_NO
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN MBR_TWP.MBRWT_NO
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN MBR_TWO.MBRWT_NO
					ELSE NULL
					END NO_BED
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN COALESCE(TRR.TRRWT_ISTITIP, 0)
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN COALESCE(TRR_TWP.TRRWT_ISTITIP, 0)
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN COALESCE(TRR_TWO.TRRWT_ISTITIP, 0)
					ELSE '0'
					END IS_TITIP
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN TRR.REF_KELAS_RKLS_KODE
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN TRR_TWP.REF_KELAS_RKLS_KODE
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN TRR_TWO.REF_KELAS_RKLS_KODE
					ELSE NULL
					END KODE_KELAS
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN RK.RKLS_NAMA
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN RK_TWP.RKLS_NAMA
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN RK_TWO.RKLS_NAMA
					ELSE NULL
					END NAMA_KELAS
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN TRR.REF_KLS_RLKS_KODE_TITIP
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN TRR_TWP.REF_KLS_RLKS_KODE_TITIP
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN TRR_TWO.REF_KLS_RLKS_KODE_TITIP
					ELSE NULL
					END KODE_KELAS_TITIP
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN RKT.RKLS_NAMA
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN RKT_TWP.RKLS_NAMA
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN RKT_TWO.RKLS_NAMA
					ELSE NULL
					END NAMA_KELAS_TITIP
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN CASE 
								WHEN COALESCE(TRR.TRRWT_ISTITIP, 0) IN (
										1
										,2
										)
									THEN TRR.REF_KLS_RLKS_KODE_TITIP
								ELSE TRR.REF_KELAS_RKLS_KODE
								END
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN CASE 
								WHEN COALESCE(TRR_TWP.TRRWT_ISTITIP, 0) IN (
										1
										,2
										)
									THEN TRR_TWP.REF_KLS_RLKS_KODE_TITIP
								ELSE TRR_TWP.REF_KELAS_RKLS_KODE
								END
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN CASE 
								WHEN COALESCE(TRR_TWO.TRRWT_ISTITIP, 0) IN (
										1
										,2
										)
									THEN TRR_TWO.REF_KLS_RLKS_KODE_TITIP
								ELSE TRR_TWO.REF_KELAS_RKLS_KODE
								END
					ELSE TKP.REF_KELAS_RKLS_KODE
					END KODE_MAP_KELAS
				,CASE 
					WHEN TBL_TRR.TRRWT_ID IS NOT NULL
						THEN CASE 
								WHEN COALESCE(TRR.TRRWT_ISTITIP, 0) IN (
										1
										,2
										)
									THEN RKT.RKLS_NAMA
								ELSE RK.RKLS_NAMA
								END
					WHEN TRR_TWP.TRRWT_ID IS NOT NULL
						THEN CASE 
								WHEN COALESCE(TRR_TWP.TRRWT_ISTITIP, 0) IN (
										1
										,2
										)
									THEN RKT_TWP.RKLS_NAMA
								ELSE RK_TWP.RKLS_NAMA
								END
					WHEN TRR_TWO.TRRWT_ID IS NOT NULL
						THEN CASE 
								WHEN COALESCE(TRR_TWO.TRRWT_ISTITIP, 0) IN (
										1
										,2
										)
									THEN RKT_TWO.RKLS_NAMA
								ELSE RK_TWO.RKLS_NAMA
								END
					ELSE RKK.RKLS_NAMA
					END NAMA_MAP_KELAS
				,CASE 
					WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
						THEN MR.MST_UNIT_INST_MINS_KD_REF
					ELSE TKP.MST_UNIT_INSTALASI_MINS_KODE
					END KODE_MAP_UNIT_INSTALASI
				,MUI.MINS_NAMA AS NAMA_MAP_UNIT_INSTALASI
				,COALESCE(MUI.MINS_STATUS_BYR, 0) AS KODE_MAP_STATUS_BAYAR
				,COALESCE(MUI.MINS_BACKDATE_PLY, 0) AS KODE_MAP_BACKDATE_PLY
				,CASE 
					WHEN TTT.TTTGH_ID IS NOT NULL
						THEN 1
					WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE <> '01'
						AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = 10
						THEN 1
					WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE <> '01'
						AND TSKPU.REF_STATUS_KUNJ_KODE_BYR <> 10
						THEN 0
					WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
						AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = 10
						THEN 1
					WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
						AND TSKPU.REF_STATUS_KUNJ_KODE_BYR <> 10
						THEN 0
					END KODE_MAP_KUNJ_BAYAR
				,CASE 
					WHEN TTT.TTTGH_ID IS NOT NULL
						THEN (
								SELECT TO_CHAR(MAX(TP.TPBYR_TGL_BAYAR), 'DD-MM-YYYY HH24:MI:SS')
								FROM TRANS_TRANSFER_TAGIHAN TTT
								INNER JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TTT.TRANS_KUNJ_TKPAS_ID_TUJ
								WHERE TTT.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
									AND COALESCE(TTT.TTTGH_ISBATAL, '0') = '0'
									AND COALESCE(TP.TPBYR_ISBATAL, '0') = '0'
									AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
								)
					WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE <> '01'
						AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = 10
						THEN (
								SELECT TO_CHAR(MAX(TP.TPBYR_TGL_BAYAR), 'DD-MM-YYYY HH24:MI:SS')
								FROM TRANS_PEMBAYARAN TP
								WHERE TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
									AND COALESCE(TP.TPBYR_ISBATAL, '0') = '0'
									AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
								)
					WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
						AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = 10
						THEN (
								SELECT TO_CHAR(MAX(TP.TPBYR_TGL_BAYAR), 'DD-MM-YYYY HH24:MI:SS')
								FROM TRANS_PEMBAYARAN TP
								WHERE TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
									AND COALESCE(TP.TPBYR_ISBATAL, '0') = '0'
									AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
								)
					ELSE ''
					END KODE_MAP_TANGGAL_BAYAR
				,CASE WHEN TSHRU.TSHRWT_ID IS NOT NULL THEN 1 ELSE 0 END AS KODE_STATUS_STOP_HR
				,TO_CHAR(TSHRU.TSHRWT_TGLJAM_STOP, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_STOP_RAWAT
				,TRKU.TREGKEL_ID AS KODE_TRANS_REG_KELUAR
				,TO_CHAR(COALESCE(TRKU.TREGKEL_TGLJAM_KELUAR, TRK.TREGKEL_TGLJAM_KELUAR), 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REG_KELUAR
				,TWO.TWOPR_ID AS KODE_WO_OPERASI
				,TWO.MST_RUANG_MSR_KODE AS KODE_RUANG_OPERASI
				,MRO.MSR_NAMA AS NAMA_RUANG_OPERASI
				,TWO.MST_KAMAR_RAWAT_MKRWT_KODE AS KODE_KAMAR_OPERASI
				,MKRO.MKRWT_NAMA AS NAMA_KAMAR_OPERASI
				,TWO.MST_UNIT_INSTALASI_MINS_KODE1 AS KODE_UNIT_INSTALASI_OPERASI
				,MUIO.MINS_NAMA AS NAMA_UNIT_INSTALASI_OPERASI
				,COALESCE(TKP.TKPAS_ISDATANG, 0) AS IS_DATANG
				,(
					SELECT TO_CHAR(MIN(TKPT.TKPAS_TGL_REG), 'DD-MM-YYYY HH24:MI:SS')
					FROM TRANS_KUNJ_PASIEN TKPT
					WHERE COALESCE(TKPT.TKPAS_ISBATAL, '0') = '0'
						AND TKPT.REF_JENIS_PELAYANAN_RJPLY_KODE <> '04'
						AND TKPT.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
						AND TKPT.TKPAS_NOREG <> TKP.TKPAS_NOREG
					) AS TGL_REG_RUJUK_TUJUAN
				,(
					SELECT TO_CHAR(MIN(DTDBM.DTDBMR_TGL_SAMPAI), 'DD-MM-YYYY')
					FROM DET_TRANS_DIST_BERKAS_MR DTDBM
					WHERE COALESCE(DTDBM.DTDBMR_IS_SAMPAI, '0') = '1'
						AND DTDBM.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
					) AS TGL_SAMPAI
				,(
					SELECT TO_CHAR(MIN(DTDBM.DTDBMR_TGL_SAMPAI), 'HH24:MI:SS')
					FROM DET_TRANS_DIST_BERKAS_MR DTDBM
					WHERE COALESCE(DTDBM.DTDBMR_IS_SAMPAI, '0') = '1'
						AND DTDBM.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
					) AS JAM_SAMPAI
				,RSKP.RSKPAS_NAMA AS NAMA_STATUS_KUNJ_BAYAR
				,MP.MPAS_RHESUS
				,CASE 
					WHEN TMPDP.TMRPJPLY_ID IS NOT NULL
						THEN 1
					ELSE 0
					END IS_DPJP
				,COALESCE(TKP.TKPAS_IS_FAST_TRACK, '0') AS IS_FAST_TRACK
				,CASE 
					WHEN COALESCE(TKPA.TKPAS_RUJUK_STATUS, 0) = 1
						THEN CASE 
								WHEN (
										90 - ROUND((
												(
													CASE 
														WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
															THEN COALESCE(TRK.TREGKEL_TGLJAM_KELUAR, NOW())
														ELSE TKP.TKPAS_TGL_REG
														END
													) - TKPA.TKPAS_TGL_RUJUK
												), 0)
										) > 0
									AND (
										90 - ROUND((
												(
													CASE 
														WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
															THEN COALESCE(TRK.TREGKEL_TGLJAM_KELUAR, NOW())
														ELSE TKP.TKPAS_TGL_REG
														END
													) - TKPA.TKPAS_TGL_RUJUK
												), 0)
										) < 45
									THEN 90 - ROUND((
												(
													CASE 
														WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
															THEN COALESCE(TRK.TREGKEL_TGLJAM_KELUAR, NOW())
														ELSE TKP.TKPAS_TGL_REG
														END
													) - TKPA.TKPAS_TGL_RUJUK
												), 0)
								END
					END SISA_MASA_BERLAKU_SEP
				,COALESCE(MUI.MINS_IS_EMR, '0') AS IS_EMR	
			FROM TRANS_KUNJ_PASIEN TKP
			INNER JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
			LEFT JOIN TRANS_KUNJ_PASIEN TKPA ON TKPA.TKPAS_NOREG = COALESCE(TKP.TKPAS_NOREG_ASAL, TKP.TKPAS_NOREG)
			LEFT JOIN REF_JENIS_PELAYANAN RJP ON RJP.RJPLY_KODE = TKP.REF_JENIS_PELAYANAN_RJPLY_KODE
			LEFT JOIN REF_JENIS_PELAYANAN RJPU ON RJPU.RJPLY_KODE = TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TKP.MST_SMF_MSMF_KODE
			LEFT JOIN MST_SMF MSU ON MSU.MSMF_KODE = TKPU.MST_SMF_MSMF_KODE
			LEFT JOIN REF_KELAS RKK ON RKK.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI_TKPU ON MUI_TKPU.MINS_KODE = TKPU.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN TRANS_STOP_HARI_RAWAT TSHRU ON TSHRU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
			LEFT JOIN TRANS_REGISTRASI_KELUAR TRKU ON TRKU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
			LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
			INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN REF_GOLDAR RG ON RG.RGD_KODE = MP.REF_GOLDAR_RGD_KODE
			LEFT JOIN REF_KELURAHAN RKL ON RKL.RKL_KODE = MP.REF_KELURAHAN_RKL_KODE
			LEFT JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = MP.REF_KECAMATAN_RKC_KODE
			LEFT JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = MP.REF_KOTAKAB_RKO_KODE
			LEFT JOIN REF_PROPINSI RPR ON RPR.RPR_KODE = MP.REF_PROPINSI_RPR_KODE
			LEFT JOIN TRANS_CAT_KHUSUS_PASIEN TCKP ON TCKP.MST_PASIEN_MPAS_NORM = MP.MPAS_NORM
			LEFT JOIN (
				SELECT TKP.TKPAS_ID
					,MAX(TRR.TRRWT_ID) AS TRRWT_ID
				FROM TRANS_KUNJ_PASIEN TKP
				INNER JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
				WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
					AND COALESCE(TRR.TRRWT_ISBATAL, 0) = 0
					$where
					$where_ruang	
				GROUP BY TKP.TKPAS_ID
				) TBL_TRR ON TBL_TRR.TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TRR.TRRWT_ID
			LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = COALESCE(MR.MST_UNIT_INST_MINS_KD_REF, TKP.MST_UNIT_INSTALASI_MINS_KODE)
			LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
			LEFT JOIN MST_BED_RWT MBR ON MBR.MBRWT_KODE = TRR.MST_BED_RWT_MBRWT_KODE
			LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
			LEFT JOIN REF_KELAS RKT ON RKT.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
			LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
			LEFT JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
				AND COALESCE(TTT.TTTGH_ISBATAL, 0) = 0
			LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_ID = TTT.TRANS_KUNJ_TKPAS_ID_TUJ
			LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPT ON TSKPT.TSKPAS_NOREG = TKPT.TKPAS_NOREG
			LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
			LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
			LEFT JOIN TRANS_WO_POLI TWP ON TWP.TRANS_KUNJ_TKPAS_ID_POLI = TKP.TKPAS_ID
				AND COALESCE(TWP.TWPOLI_ISBATAL, 0) = 0
			LEFT JOIN TRANS_RUANG_RAWAT TRR_TWP ON TRR_TWP.TRRWT_ID = TWP.TRN_RUANG_RWT_TRRWT_ID
			LEFT JOIN MST_RUANG MR_TWP ON MR_TWP.MSR_KODE = TRR_TWP.MST_RUANG_MSR_KODE
			LEFT JOIN MST_KAMAR_RAWAT MKR_TWP ON MKR_TWP.MKRWT_KODE = TRR_TWP.MST_KMR_RWT_MKRWT_KODE
			LEFT JOIN MST_BED_RWT MBR_TWP ON MBR_TWP.MBRWT_KODE = TRR_TWP.MST_BED_RWT_MBRWT_KODE
			LEFT JOIN REF_KELAS RK_TWP ON RK_TWP.RKLS_KODE = TRR_TWP.REF_KELAS_RKLS_KODE
			LEFT JOIN REF_KELAS RKT_TWP ON RKT_TWP.RKLS_KODE = TRR_TWP.REF_KLS_RLKS_KODE_TITIP
			LEFT JOIN TRANS_WO_OPERASI TWO ON TWO.TR_KUNJ_PAS_TKPAS_ID_OPR = TKP.TKPAS_ID
				AND COALESCE(TWO.TWOPR_IS_BATAL, 0) = 0
			LEFT JOIN TRANS_RUANG_RAWAT TRR_TWO ON TRR_TWO.TRRWT_ID = TWO.TRANS_RUANG_RAWAT_TRRWT_ID
			LEFT JOIN MST_RUANG MR_TWO ON MR_TWO.MSR_KODE = TRR_TWO.MST_RUANG_MSR_KODE
			LEFT JOIN MST_KAMAR_RAWAT MKR_TWO ON MKR_TWO.MKRWT_KODE = TRR_TWO.MST_KMR_RWT_MKRWT_KODE
			LEFT JOIN MST_BED_RWT MBR_TWO ON MBR_TWO.MBRWT_KODE = TRR_TWO.MST_BED_RWT_MBRWT_KODE
			LEFT JOIN REF_KELAS RK_TWO ON RK_TWO.RKLS_KODE = TRR_TWO.REF_KELAS_RKLS_KODE
			LEFT JOIN REF_KELAS RKT_TWO ON RKT_TWO.RKLS_KODE = TRR_TWO.REF_KLS_RLKS_KODE_TITIP
			LEFT JOIN MST_RUANG MRO ON MRO.MSR_KODE = TWO.MST_RUANG_MSR_KODE
			LEFT JOIN MST_KAMAR_RAWAT MKRO ON MKRO.MKRWT_KODE = TWO.MST_KAMAR_RAWAT_MKRWT_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUIO ON MUIO.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE1
			WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
				$where
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_general_data_kunjungan_utama($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
			SELECT TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_PELAYANAN
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TANGGAL_REGISTRASI
					,CASE 
						WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '04'
							AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
							THEN COALESCE(MUI_TKPU.MINS_STATUS_BYR, 1)
						ELSE COALESCE(MUI.MINS_STATUS_BYR, 1)
						END KODE_MAP_STATUS_BAYAR
					,TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_PELAYANAN_UTAMA
					,(
						SELECT COALESCE(TCB.TCBYR_ID, TCBU.TCBYR_ID) AS TCBYR_ID
						FROM TRANS_KUNJ_PASIEN TKPC
						LEFT JOIN TRANS_CARA_BAYAR TCB ON TCB.TCBYR_NOREG = TKPC.TKPAS_NOREG
							AND NOW() >= TCB.TCBYR_TGL_AWAL
							AND NOW() <= COALESCE(TCB.TCBYR_TGL_AKHIR, NOW() + 1)
							AND (
								TCB.TCBYR_NO_URUT = 1
								OR TCB.TCBYR_NO_URUT IS NULL
								)
						LEFT JOIN TRANS_CARA_BAYAR TCBU ON TCBU.TCBYR_NOREG = TKPC.TKPAS_NOREG_ASAL
							AND NOW() >= TCBU.TCBYR_TGL_AWAL
							AND NOW() <= COALESCE(TCBU.TCBYR_TGL_AKHIR, NOW() + 1)
							AND (
								TCBU.TCBYR_NO_URUT = 1
								OR TCBU.TCBYR_NO_URUT IS NULL
								)
						WHERE TKPC.TKPAS_ID = TKP.TKPAS_ID
							LIMIT 1 -- AND ROWNUM removed
						) AS KODE_TRANS_CARA_BAYAR_UTAMA
					,TO_CHAR(TSHR_TKPU.TSHRWT_TGLJAM_STOP, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_STOP_RAWAT
					,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
						THEN TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS')
						ELSE TO_CHAR(TRK_TKPU.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS')
						END TANGGAL_REG_KELUAR
					,CASE WHEN TSHR_TKPU.TSHRWT_ID IS NOT NULL THEN 1 ELSE 0 END AS KODE_STATUS_STOP_HR
					,CASE 
						WHEN TTT.TTTGH_ID IS NOT NULL
							THEN CASE 
									WHEN TSKPT.REF_STATUS_KUNJ_KODE_RGN = '12'
										OR TSKPT.REF_STATUS_KUNJ_KODE_PIUT = '14'
										OR TSKPT.REF_STATUS_KUNJ_KODE_PIUT = '15'
										OR TSKPT.REF_STATUS_KUNJ_KODE_PIUT = '16'
										THEN 1
									ELSE 0
									END
						ELSE CASE 
								WHEN COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) = 0
									OR (
										TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
										AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
										)
									THEN CASE 
											WHEN TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
												OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
												OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15'
												OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16'
												THEN 1
											ELSE 0
											END
								ELSE CASE 
										WHEN TSKPU.REF_STATUS_KUNJ_KODE_RGN = '12'
											OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '14'
											OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '15'
											OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '16'
											THEN 1
										ELSE 0
										END
								END
						END IS_PIUTANG_KERINGANAN
					,CASE 
						WHEN TTT.TTTGH_ID IS NOT NULL
							THEN TO_CHAR(TTT.TTTGH_TGL, 'DD-MM-YYYY HH24:MI:SS')
						ELSE CASE 
								WHEN COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) = 1
									THEN CASE 
											WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
												AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
												THEN CASE 
														WHEN TBL_TP.TPBYR_TGL_BAYAR IS NOT NULL
															THEN TO_CHAR(TBL_TP.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
														ELSE TO_CHAR(COALESCE(TPIUTP_TKP.TPIUTP_TGL, TKPP_TKP.TKPP_TGL), 'DD-MM-YYYY HH24:MI:SS')
														END
											ELSE CASE 
													WHEN TTT_TKPU.TTTGH_ID IS NOT NULL
														THEN TO_CHAR(TTT_TKPU.TTTGH_TGL, 'DD-MM-YYYY HH24:MI:SS')
													ELSE CASE 
															WHEN TBL_TPU.TPBYR_TGL_BAYAR IS NOT NULL
																THEN TO_CHAR(TBL_TPU.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
															ELSE TO_CHAR(COALESCE(TPIUTP_TKPU.TPIUTP_TGL, TKPP_TKPU.TKPP_TGL), 'DD-MM-YYYY HH24:MI:SS')
															END
													END
											END
								ELSE CASE 
										WHEN TBL_TP.TPBYR_TGL_BAYAR IS NOT NULL
											THEN TO_CHAR(TBL_TP.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
										ELSE TO_CHAR(COALESCE(TPIUTP_TKP.TPIUTP_TGL, TKPP_TKP.TKPP_TGL), 'DD-MM-YYYY HH24:MI:SS')
										END
								END
						END KODE_MAP_TANGGAL_BAYAR
					,CASE 
						WHEN TTT.TTTGH_ID IS NOT NULL
							THEN TO_CHAR(TTT.TTTGH_TGL, 'YYYYMMDDHH24MI')
						ELSE CASE 
								WHEN COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) = 1
									THEN CASE 
											WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
												AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
												THEN CASE 
														WHEN TBL_TP.TPBYR_TGL_BAYAR IS NOT NULL
															THEN TO_CHAR(TBL_TP.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')
														ELSE TO_CHAR(COALESCE(TPIUTP_TKP.TPIUTP_TGL, TKPP_TKP.TKPP_TGL), 'YYYYMMDDHH24MI')
														END
											ELSE CASE 
													WHEN TTT_TKPU.TTTGH_ID IS NOT NULL
														THEN TO_CHAR(TTT_TKPU.TTTGH_TGL, 'YYYYMMDDHH24MI')
													ELSE CASE 
															WHEN TBL_TPU.TPBYR_TGL_BAYAR IS NOT NULL
																THEN TO_CHAR(TBL_TPU.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')
															ELSE TO_CHAR(COALESCE(TPIUTP_TKPU.TPIUTP_TGL, TKPP_TKPU.TKPP_TGL), 'YYYYMMDDHH24MI')
															END
													END
											END
								ELSE CASE 
										WHEN TBL_TP.TPBYR_TGL_BAYAR IS NOT NULL
											THEN TO_CHAR(TBL_TP.TPBYR_TGL_BAYAR, 'YYYYMMDDHH24MI')
										ELSE TO_CHAR(COALESCE(TPIUTP_TKP.TPIUTP_TGL, TKPP_TKP.TKPP_TGL), 'YYYYMMDDHH24MI')
										END
								END
						END VALIDASI_TANGGAL_BAYAR
					,CASE 
						WHEN TTT.TTTGH_ID IS NOT NULL
							THEN 1
						ELSE CASE 
								WHEN COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) = 1
									THEN CASE 
											WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
												AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
												THEN CASE 
														WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '10'
															OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
															OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
															OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15'
															OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16'
															THEN 1
														ELSE 0
														END
											ELSE CASE 
													WHEN TTT_TKPU.TTTGH_ID IS NOT NULL
														THEN 1
													ELSE CASE 
															WHEN TSKPU.REF_STATUS_KUNJ_KODE_BYR = '10'
																OR TSKPU.REF_STATUS_KUNJ_KODE_RGN = '12'
																OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '14'
																OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '15'
																OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '16'
																THEN 1
															ELSE 0
															END
													END
											END
								ELSE CASE 
										WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '10'
											OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
											OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
											OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15'
											OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16'
											THEN 1
										ELSE 0
										END
								END
						END KODE_MAP_STATUS_KUNJ_BAYAR
					,CASE 
						WHEN TTT.TTTGH_ID IS NOT NULL
							THEN CASE 
									WHEN TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
										THEN UPPER(RSKP_B.RSKPAS_NAMA) || '(' || UPPER(RSKP_K.RSKPAS_NAMA) || ')'
									WHEN TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
										OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15'
										OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16'
										THEN UPPER(RSKP_B.RSKPAS_NAMA) || '(' || UPPER(RSKP_P.RSKPAS_NAMA) || ')'
									ELSE UPPER(RSKP_B.RSKPAS_NAMA)
									END
						ELSE CASE 
								WHEN COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) = 1
									THEN CASE 
											WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
												AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
												THEN CASE 
														WHEN TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
															THEN UPPER(RSKP_B.RSKPAS_NAMA) || '(' || UPPER(RSKP_K.RSKPAS_NAMA) || ')'
														WHEN TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
															OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15'
															OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16'
															THEN UPPER(RSKP_B.RSKPAS_NAMA) || '(' || UPPER(RSKP_P.RSKPAS_NAMA) || ')'
														ELSE UPPER(RSKP_B.RSKPAS_NAMA)
														END
											ELSE CASE 
													WHEN TSKPU.REF_STATUS_KUNJ_KODE_RGN = '12'
														THEN UPPER(RSKPU_B.RSKPAS_NAMA) || '(' || UPPER(RSKPU_K.RSKPAS_NAMA) || ')'
													WHEN TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '14'
														OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '15'
														OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '16'
														THEN UPPER(RSKPU_B.RSKPAS_NAMA) || '(' || UPPER(RSKPU_P.RSKPAS_NAMA) || ')'
													ELSE UPPER(RSKPU_B.RSKPAS_NAMA)
													END
											END
								ELSE CASE 
										WHEN TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
											THEN UPPER(RSKP_B.RSKPAS_NAMA) || '(' || UPPER(RSKP_K.RSKPAS_NAMA) || ')'
										WHEN TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
											OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15'
											OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16'
											THEN UPPER(RSKP_B.RSKPAS_NAMA) || '(' || UPPER(RSKP_P.RSKPAS_NAMA) || ')'
										ELSE UPPER(RSKP_B.RSKPAS_NAMA)
										END
								END
						END NAMA_MAP_STATUS_KUNJ_BAYAR
					,CASE WHEN TVIU.TVERIFINA_ID IS NOT NULL THEN 1 ELSE 0 END AS IS_VERIF_INACBG
					,CASE WHEN TTT.TTTGH_ID IS NOT NULL THEN 1 ELSE 0 END AS IS_TRANSFER
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_REQ_MODIF_KUNJ_LAB TRMKL
								WHERE TRMKL.TRMKL_JENIS = '1'
									AND TRMKL_IS_SELESAI = '0'
									AND TRMKL.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
								) > 0
							THEN 1
						ELSE 0
						END IS_REG_MODIF
					,CASE WHEN TMPDP.TMRPJPLY_ID IS NOT NULL THEN 1 ELSE 0 END AS IS_DPJP
					,COALESCE(TKP.TKPAS_ISDATANG, '0') AS IS_DATANG
					,CASE WHEN ROUND(24 * (NOW() - TKP.TKPAS_TGL_REG)) > 12
						THEN 0
						ELSE 1
						END IS_ENABLE_IGD
					,(
						SELECT count(DISTINCT TWO.TWOPR_ID) 
						FROM TRANS_WO_OPERASI TWO 
						JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TTTGH_NOREG_ASAL = TWO.TWOPR_NOREG AND TTT.TTTGH_ISBATAL = '0'
						JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TTT.TTTGH_NOREG_TUJUAN
						WHERE TWO.TWOPR_NOREG = TKP.TKPAS_NOREG_ASAL 
						AND TWO.TWOPR_IS_BATAL = '0'
						AND TSKP.REF_STATUS_KUNJ_KODE_BYR NOT IN ('10','18')
					) AS IS_HAVE_WO
				FROM TRANS_KUNJ_PASIEN TKP
				LEFT JOIN TRANS_PIUTANG_PERORANGAN TPIUTP_TKP ON TPIUTP_TKP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					AND COALESCE(TPIUTP_TKP.TPIUTP_ISBATAL, 0) = 0
				LEFT JOIN TRANS_KERINGANAN_PLY_PASIEN TKPP_TKP ON TKPP_TKP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					AND COALESCE(TKPP_TKP.TKPP_ISBATAL, 0) = 0
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_B ON RSKP_B.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_P ON RSKP_P.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_PIUT
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_K ON RSKP_K.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_RGN
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_B ON RSKP_B.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_P ON RSKP_P.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_PIUT
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_K ON RSKP_K.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_RGN
				LEFT JOIN (
					SELECT TKP.TKPAS_ID
						,MAX(TP.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
					FROM TRANS_KUNJ_PASIEN TKP
					INNER JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
						AND COALESCE(TP.TPBYR_ISBATAL, 0) = 0
						AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
						$where
					GROUP BY TKP.TKPAS_ID
					) TBL_TP ON TBL_TP.TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
				LEFT JOIN TRANS_VERIFIKASI_INACBG TVIU ON TVIU.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID_UTAMA
					AND COALESCE(TVIU.TVERIFINA_ISBATAL, 0) = 0
				LEFT JOIN TRANS_PIUTANG_PERORANGAN TPIUTP_TKPU ON TPIUTP_TKPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
					AND COALESCE(TPIUTP_TKPU.TPIUTP_ISBATAL, 0) = 0
				LEFT JOIN TRANS_KERINGANAN_PLY_PASIEN TKPP_TKPU ON TKPP_TKPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
					AND COALESCE(TKPP_TKPU.TKPP_ISBATAL, 0) = 0
				LEFT JOIN MST_UNIT_INSTALASI MUI_TKPU ON MUI_TKPU.MINS_KODE = TKPU.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN TRANS_TRANSFER_TAGIHAN TTT_TKPU ON TTT_TKPU.TRANS_KUNJ_PAS_TKPAS_ID = TKPU.TKPAS_ID
					AND COALESCE(TTT_TKPU.TTTGH_ISBATAL, 0) = 0
				LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR_TKPU ON TSHR_TKPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPU.TKPAS_ID
				LEFT JOIN TRANS_REGISTRASI_KELUAR TRK_TKPU ON TRK_TKPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPU.TKPAS_ID
				LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU_B ON RSKPU_B.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU_P ON RSKPU_P.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_PIUT
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU_K ON RSKPU_K.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_RGN
				LEFT JOIN (
					SELECT TKP.TKPAS_ID_UTAMA
						,MAX(TP.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
					FROM TRANS_KUNJ_PASIEN TKP
					INNER JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
					WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
						AND COALESCE(TP.TPBYR_ISBATAL, 0) = 0
						AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
						$where
					GROUP BY TKP.TKPAS_ID_UTAMA
					) TBL_TPU ON TBL_TPU.TKPAS_ID_UTAMA = TKP.TKPAS_ID_UTAMA
				LEFT JOIN (
					SELECT TKP.TKPAS_ID
						,MAX(TP.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
					FROM TRANS_KUNJ_PASIEN TKP
					INNER JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
					INNER JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TTT.TRANS_KUNJ_TKPAS_ID_TUJ
					WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
						AND COALESCE(TTT.TTTGH_ISBATAL, 0) = 0
						AND COALESCE(TP.TPBYR_ISBATAL, 0) = 0
						AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
						$where
					GROUP BY TKP.TKPAS_ID
					) TBL_TPT ON TBL_TPT.TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
					AND COALESCE(TTT.TTTGH_ISBATAL, 0) = 0
				LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_ID = TTT.TRANS_KUNJ_TKPAS_ID_TUJ
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPT ON TSKPT.TSKPAS_NOREG = TKPT.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPT_B ON RSKPT_B.RSKPAS_KODE = TSKPT.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPT_P ON RSKPT_P.RSKPAS_KODE = TSKPT.REF_STATUS_KUNJ_KODE_PIUT
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPT_K ON RSKPT_K.RSKPAS_KODE = TSKPT.REF_STATUS_KUNJ_KODE_RGN
				LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
				WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
					AND COALESCE(TKPU.TKPAS_ISBATAL, 0) = 0
					$where
       ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_data_rs($param = array()) {
		$where = "";
		if (defined('MRS_ID')) {
			$where .= " AND MR.MRS_ID = ". MRS_ID;
		} else {
			$where .= " AND MR.MRS_ID = 1";
		}
		$query = $this->db->query("
            SELECT MR.MRS_KODE AS KODE_RS
                    ,MR.MRS_NAMA AS NAMA_RS
                    ,MR.MRS_ALAMAT AS ALAMAT_RS
                    ,MR.REF_KELURAHAN_RKL_KODE AS KODE_KELURAHAN_RS
                    ,RK.RKL_NAMA AS NAMA_KELURAHAN_RS
                    ,MR.MRS_TELP1 AS NO_TELP_1_RS
                    ,MR.MRS_TELP2 AS MO_TELP_2_RS
                    ,MR.MRS_FAX1 AS NO_FAX_1_RS
                    ,MR.MRS_FAX2 AS NO_FAX_2_RS
                    ,MR.MRS_EMAIL AS EMAIL_RS
                    ,MR.MRS_WEBSITE AS WEBSITE_RS
                    ,MR.REF_JENIS_RS_RJRS_KODE AS KODE_JENIS_RS
                    ,RJS.RJRS_NAMA AS NAMA_JENIS_RS
                    ,MR.REF_KELAS_RS_RKRS_KODE AS KODE_KELAS_RS
                    ,MR.MRS_KOTA AS NAMA_KOTA
                    ,MR.MRS_FILE_LOGO AS LOGO_RS
                    ,MR.MRS_KODE_UNIT_ORG AS KODE_UNIT_ORG
					,MR.MRS_NAMA_UNIT_ORG AS NAMA_UNIT_ORG
                    ,MR.MRS_KODE_INSTITUSI AS KODE_INSTITUSI
                    ,MR.MRS_NAMA_INSTITUSI AS NAMA_INSTITUSI
            FROM MST_RS MR
            LEFT JOIN REF_KELURAHAN RK ON RK.RKL_KODE = MR.REF_KELURAHAN_RKL_KODE
            LEFT JOIN REF_JENIS_RS RJS ON RJS.RJRS_KODE = MR.REF_JENIS_RS_RJRS_KODE
            WHERE COALESCE(MR.MRS_ISAKTIF, 0) = 1 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_general_ref_alasan($param) {
		$where = "";
		$query = $this->db->query("
            SELECT RALS_KODE AS KODE
                    ,RALS_NAMA AS NAMA
            FROM REF_ALASAN
            WHERE (
                            RALS_RJTRANS_KODE = '02'
                            OR RALS_RJTRANS_KODE IS NULL
                            )
                    AND COALESCE(RALS_ISAKTIF, 0) = '1' " . $where . "
            ORDER BY RALS_NAMA
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_no_urut($param) {
		$response = array(
			'NO_URUT_POLI' => NULL,
			'NO_URUT_PASIEN' => NULL,
			'NO_URUT_TAHUNAN' => NULL,
			'NO_URUT_KUNJUNGAN_PASIEN' => NULL,
			'error' => ''
		);
		$query_get_year = $this->db->query("
            SELECT TO_CHAR(NOW(), 'MM') AS BULAN
                    ,TO_CHAR(NOW(), 'YYYY') AS TAHUN
            
        ")->row();
		if ($query_get_year) {
			$query_no_urut_poli = $this->db->query("
                SELECT LPAD((COUNT(*) + 1), 3, '0') AS NO_URUT_POLI
                FROM TRANS_KUNJ_PASIEN TKP
                WHERE TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') = TO_CHAR(NOW(), 'DD-MM-YYYY')
                        AND TKP.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['kode_ruang'] . "'
            ")->row();
			if ($query_no_urut_poli) {
				$response['NO_URUT_POLI'] = $query_no_urut_poli->NO_URUT_POLI;
				$query_no_urut_pasien = $this->db->query("
                    SELECT LPAD((COUNT(*) + 1), 3, '0') AS NO_URUT_PASIEN
                    FROM TRANS_KUNJ_PASIEN TKP
                    WHERE TKP.TKPAS_NOMR = '" . $param['norm'] . "'
                            AND TKP.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['kode_ruang'] . "'
                ")->row();
				if ($query_no_urut_pasien) {
					$response['NO_URUT_PASIEN'] = $query_no_urut_pasien->NO_URUT_PASIEN;
					$where_reset = "";
					$query_status_reset = $this->db->query("
                        SELECT LOWER(MUI.MINS_RESETNO) AS STATUS_RESET
                        FROM MST_UNIT_INSTALASI MUI
                        WHERE COALESCE(MUI.MINS_ISAKTIF, 0) = 1
                        AND MUI.MINS_KODE = '" . $param['kode_ruang'] . "'
                    ")->row();
					if ($query_status_reset) {
						if ($query_status_reset->STATUS_RESET === 'tahunan') {
							$where_reset .= " AND TO_CHAR(TKPAS_TGL_REG, 'YYYY') = '" . $query_get_year->TAHUN . "' ";
						} else if ($query_status_reset->STATUS_RESET === 'bulanan') {
							$where_reset .= " AND TO_CHAR(TKPAS_TGL_REG, 'MM') = '" . $query_get_year->BULAN . "' ";
							$where_reset .= " AND TO_CHAR(TKPAS_TGL_REG, 'YYYY') = '" . $query_get_year->TAHUN . "' ";
						}
					}
					$query_no_urut_kunjungan_pasien = $this->db->query("
                        SELECT LPAD((COUNT(*) + 1), 3, '0') AS NO_URUT_KUNJUNGAN_PASIEN
                        FROM TRANS_KUNJ_PASIEN TKP
                        WHERE TKP.TKPAS_NOMR = '" . $param['norm'] . "'
                                AND TKP.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['kode_ruang'] . "' " . $where_reset . "
                    ")->row();
					if ($query_no_urut_kunjungan_pasien) {
						$response['NO_URUT_KUNJUNGAN_PASIEN'] = $query_no_urut_kunjungan_pasien->NO_URUT_KUNJUNGAN_PASIEN;
						$query_no_urut_tahunan = $this->db->query("
                        SELECT LPAD(MAX(COALESCE(TO_NUMBER(SUBSTR(TKP.TKPAS_NOREG, 11, 8)), 0)) + 1, 8, 0) AS NO_URUT_TAHUNAN
                        FROM TRANS_KUNJ_PASIEN TKP
                        WHERE TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . substr($param['kode_ruang'], 0, 2) . "'
                                AND TO_CHAR(TKP.TKPAS_TGL_REG, 'YYYY') = '" . $query_get_year->TAHUN . "'
                    ")->row();
						if ($query_no_urut_tahunan) {
							$response['NO_URUT_TAHUNAN'] = $query_get_year->TAHUN . $query_no_urut_tahunan->NO_URUT_TAHUNAN;
						} else {
							$response['error'] = 'Gagal mengambil no urut tahunan';
						}
					} else {
						$response['error'] = 'Gagal mengambil no urut kunjungan';
					}
				} else {
					$response['error'] = 'Gagal mengambil no urut pasien';
				}
			} else {
				$response['error'] = 'Gagal mengambil no urut poli';
			}
		} else {
			$response['error'] = 'Gagal mengambil tahun server';
		}
		return $response;
	}

	public function load_general_data_kunjungan_operasi($param) {
            $where = "";

            if (!empty($param['kode_kunjungan'])) {
                $where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'  ";
            }

            if (!empty($param['kode_wo'])) {
                $where .= " AND TWO.TWOPR_ID = '" . $param['kode_wo'] . "'  ";
            }

            $query = $this->db->query("
                    SELECT 
                        TWO.TWOPR_ID AS KODE_WO
                        ,TWO.TWOPR_NOREG_TUJUAN AS NOREG
                        ,TWO.TR_KUNJ_PAS_TKPAS_ID_OPR AS KODE_KUNJUNGAN
                        ,TO_CHAR(TWO.TWOPR_TGL_ORDER, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_ORDER
                        ,TO_CHAR(TJO.TJOPR_TGL_MULAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MULAI
                        ,TO_CHAR(TJO.TJOPR_TGL_SELESAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_SELESAI 
                        ,TWO.TWOPR_NOMR AS NORM
                        ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REGISTRASI
                        ,COALESCE(TJO.MST_UNIT_INST_MINS_KODE, TWO.MST_UNIT_INSTALASI_MINS_KODE1) AS KODE_UNIT
                        ,COALESCE(MUI_TJO.MINS_NAMA, MUI_TWO.MINS_NAMA) AS NAMA_UNIT
                        ,COALESCE(TJO.MST_RUANG_MSR_KODE, TWO.MST_RUANG_MSR_KODE) AS KODE_RUANG
                        ,COALESCE(MR_TJO.MSR_NAMA, MR_TWO.MSR_NAMA) AS NAMA_RUANG
                        ,COALESCE(TJO.MST_KMR_RWT_MKRWT_KODE, TWO.MST_KAMAR_RAWAT_MKRWT_KODE) AS KODE_KAMAR
                        ,COALESCE(MKR_TJO.MKRWT_NAMA, MKR_TWO.MKRWT_NAMA) AS NAMA_KAMAR
                        ,COALESCE(TJO.REF_KELAS_RKLS_KODE, TWO.REF_KELAS_RKLS_KODE) AS KODE_KELAS
                        ,COALESCE(RK_TJO.RKLS_NAMA, RK_TWO.RKLS_NAMA) AS NAMA_KELAS
                        ,COALESCE(COALESCE(MUI_TJO.MINS_BACKDATE_PLY, MUI_TWO.MINS_BACKDATE_PLY), 0) AS KODE_MAP_BACKDATE_PLY
                        ,CASE 
                            WHEN TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                            THEN COALESCE(MUI_TKPU.MINS_STATUS_BYR, 1)
                            ELSE CASE 
                                    WHEN TJO.TJOPR_ID IS NOT NULL
                                    THEN COALESCE(MUI_TJO.MINS_STATUS_BYR, 1)
                                    ELSE COALESCE(MUI_TWO.MINS_STATUS_BYR, 1)
                                END
                        END KODE_MAP_STATUS_BAYAR
                        ,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
                        ,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TANGGAL_LAHIR
                        ,CASE 
                            WHEN (EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR))) <> 0
                            THEN (EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR))) || ' th ' || (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))) || ' bl ' || DATE_TRUNC('day', NOW() - (MP.MPAS_TGL_LHR + INTERVAL '1 month' * ((EXTRACT(YEAR FROM AGE(NOW()), MP.MPAS_TGL_LHR))) * 12 + (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))))) || ' hari '
                            WHEN (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))) <> 0
                            THEN (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))) || ' bl ' || DATE_TRUNC('day', NOW() - (MP.MPAS_TGL_LHR + INTERVAL '1 month' * ((EXTRACT(YEAR FROM AGE(NOW()), MP.MPAS_TGL_LHR))) * 12 + (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))))) || ' hari '
                            ELSE DATE_TRUNC('day', NOW() - (MP.MPAS_TGL_LHR + INTERVAL '1 month' * ((EXTRACT(YEAR FROM AGE(NOW()), MP.MPAS_TGL_LHR))) * 12 + (EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR))))) || ' hari '
                        END UMUR_DETAIL
                        ,CASE 
                            WHEN UPPER(MP.MPAS_GENDER) = 'L'
                            THEN 'Laki-Laki'
                            WHEN UPPER(MP.MPAS_GENDER) = 'P'
                            THEN 'Perempuan'
                            ELSE '-'
                        END GENDER
                        ,MP.REF_GOLDAR_RGD_KODE AS KODE_GOLDAR
                        ,INITCAP(COALESCE(RG.RGD_NAMA, '-')) AS NAMA_GOLDAR
                        ,TCKP.MST_PASIEN_MPAS_NORM AS KODE_CATATAN_KHUSUS
                        ,COALESCE(TCKP.TCKPAS_ALERGI, '-') AS ALERGI
                        ,COALESCE(TCKP.TCKPAS_ALERGI_OBT, '-') AS ALERGI_OBAT
                        ,COALESCE(TCKP.TCKPAS_CAT_KHUSUS, '-') AS CATATAN_KHUSUS
                        ,COALESCE(MP.MPAS_STATUS_WNI, 0) AS KODE_STATUS_WNI
                        ,TWO.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN_ASAL
                        ,TWO.TWOPR_NOREG AS NOREG_ASAL
                        ,TO_CHAR(TKPU.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REGISTRASI_ASAL
                        ,(
                            SELECT STRING_AGG(TCB.REF_CR_BYR_RCB_KODE::TEXT, ' ORDER BY TCB.TCBYR_NO_URUT ASC)
                            FROM TRANS_CARA_BAYAR TCB
                            WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
                        ) AS KODE_CARA_BAYAR_ASAL
                        ,(
                            SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' ORDER BY TCB.TCBYR_NO_URUT ASC)
                            FROM TRANS_CARA_BAYAR TCB
                            INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
                            WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
                        ) AS NAMA_CARA_BAYAR_ASAL
                        ,CASE 
                            WHEN (
                                SELECT STRING_AGG(RCB.RCB_TIPE_JAMINAN::TEXT, ' ORDER BY TCB.TCBYR_NO_URUT ASC)
                                FROM TRANS_CARA_BAYAR TCB
                                INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
                                WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
                            ) LIKE '%1%'
                            THEN 1
                            ELSE 0
                        END IS_JKN
                        ,TWO.TRANS_RUANG_RAWAT_TRRWT_ID AS KODE_TRANS_RUANG
                        ,TRR_TWO.MST_KMR_RWT_MKRWT_KODE AS KODE_KAMAR_RAWAT_ASAL
                        ,MKR_TRR.MKRWT_NAMA AS NAMA_KAMAR_RAWAT_ASAL
                        ,TRR_TWO.MST_BED_RWT_MBRWT_KODE AS KODE_BED_ASAL
                        ,MBR_TRR.MBRWT_NO AS NO_BED_ASAL
                        ,CASE 
                            WHEN TWO.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL
                            THEN MR_TRR_TWO.MSR_NAMA
                            ELSE MUI_TKPU.MINS_NAMA
                        END NAMA_RUANG_POLI_PERUJUK
                        ,CASE 
                            WHEN TWO.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL
                            THEN RK_TRR_TWO.RKLS_NAMA
                            ELSE RK_TKPU.RKLS_NAMA
                        END NAMA_KELAS_PERUJUK
                        ,COALESCE(RKT_TRR_TWO.RKLS_NAMA, '-') AS NAMA_KELAS_TITIP_PERUJUK
                        ,COALESCE(TRR_TWO.TRRWT_ISTITIP, 0) AS IS_TITIP
                        ,CASE 
                            WHEN TWO.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL
                            THEN MR_TRR_TWO.MST_UNIT_INST_MINS_KD_REF
                            ELSE TKP.MST_UNIT_INSTALASI_MINS_KODE
                        END KODE_UNIT_ASAL
                        ,CASE 
                            WHEN TWO.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL
                            THEN MUI_MR.MINS_NAMA
                            ELSE MUI_TKPU.MINS_NAMA
                        END NAMA_UNIT_ASAL
                        ,CASE 
                            WHEN TWO.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL
                            THEN TRR_TWO.REF_KELAS_RKLS_KODE
                            ELSE TKPU.REF_KELAS_RKLS_KODE
                        END KODE_KELAS_ASAL
                        ,CASE 
                            WHEN TWO.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL
                            THEN RK_TRR_TWO.RKLS_NAMA
                            ELSE RK_TKPU.RKLS_NAMA
                        END NAMA_KELAS_ASAL
                        ,COALESCE(TRR_TWO.TRRWT_ISTITIP, 0) AS IS_TITIP_ASAL
                        ,TRR_TWO.REF_KLS_RLKS_KODE_TITIP AS KODE_KELAS_TITIP_ASAL
                        ,COALESCE(RKT_TRR_TWO.RKLS_NAMA, '-') AS NAMA_KELAS_TITIP_ASAL
                        ,CASE 
                            WHEN TTT.TTTGH_ID IS NOT NULL
                            THEN TO_CHAR(TTT.TTTGH_TGL, 'DD-MM-YYYY HH24:MI:SS')
                            ELSE CASE 
                                    WHEN TKP.TKPAS_RUJUK_STATUS = '1'
                                    THEN CASE
                                            WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                                                AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                                            THEN TO_CHAR(TBL_TP.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
                                            ELSE CASE 
                                                    WHEN TTT_TKPU.TTTGH_ID IS NOT NULL
                                                    THEN TO_CHAR(TTT_TKPU.TTTGH_TGL, 'DD-MM-YYYY HH24:MI:SS')
                                                    ELSE TO_CHAR(TBL_TPU.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
                                                END
                                            END
                                    ELSE TO_CHAR(TBL_TP.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
                                END
                        END KODE_MAP_TANGGAL_BAYAR
                        ,CASE 
                            WHEN TTT.TTTGH_ID IS NOT NULL
                            THEN 1
                            ELSE CASE 
                                    WHEN TKP.TKPAS_RUJUK_STATUS = '1'
                                    THEN CASE 
                                            WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                                                AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                                            THEN CASE 
                                                    WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '" . STATUS_PASIEN_LUNAS . "'
                                                    THEN 1
                                                    ELSE 0
                                                END
                                        ELSE CASE 
                                                WHEN TTT_TKPU.TTTGH_ID IS NOT NULL
                                                THEN 1
                                                ELSE CASE 
                                                        WHEN TSKPU.REF_STATUS_KUNJ_KODE_BYR = '" . STATUS_PASIEN_LUNAS . "'
                                                        THEN 1
                                                        ELSE 0
                                                    END
                                            END
                                        END
                                    ELSE CASE 
                                            WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '" . STATUS_PASIEN_LUNAS . "'
                                            THEN 1
                                            ELSE 0
                                        END
                                END
                        END KODE_MAP_STATUS_KUNJ_BAYAR
                        ,CASE 
                            WHEN TTT.TTTGH_ID IS NOT NULL
                            THEN UPPER(RSKP.RSKPAS_NAMA)
                            ELSE CASE 
                                    WHEN TKP.TKPAS_RUJUK_STATUS = '1'
                                    THEN CASE 
                                            WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                                                AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                                            THEN UPPER(RSKP.RSKPAS_NAMA)
                                            ELSE UPPER(RSKPU.RSKPAS_NAMA)
                                        END
                                    ELSE UPPER(RSKP.RSKPAS_NAMA)
                                END
                        END NAMA_MAP_STATUS_KUNJ_BAYAR
                        ,CASE 
                            WHEN TSHR_TKPU.TSHRWT_ID IS NOT NULL
                            THEN 1
                            ELSE 0
                        END KODE_MAP_STOP_RAWAT
                        ,TO_CHAR(TRK_TKPU.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REG_KELUAR
                        ,TKP.MST_PEGAWAI_MPG_KODE AS KODE_DOKTER_REG
                        ,CASE 
                            WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
                            THEN 1
                            ELSE 0
                        END KODE_MAP_IS_IRJ
                        ,CASE 
                            WHEN TJO.TJOPR_ID IS NOT NULL
                            THEN COALESCE(MUI_TJO.MINS_MAX_BACKDATE_PLY, 0)
                            ELSE COALESCE(MUI_TWO.MINS_MAX_BACKDATE_PLY, 0)
                        END KODE_MIN_MAX_BACKDATE
                        ,CASE 
                            WHEN TJO.TJOPR_ID IS NOT NULL
                            THEN TO_CHAR((NOW() - MUI_TJO.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS')
                            ELSE TO_CHAR((NOW() - MUI_TWO.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS')
                        END TGL_MIN_BACKDATE
                        ,CASE 
                            WHEN TJO.TJOPR_ID IS NOT NULL
                            THEN TO_CHAR((NOW() + MUI_TJO.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS')
                            ELSE TO_CHAR((NOW() + MUI_TWO.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS')
                        END TGL_MAX_BACKDATE
                        ,(
                            SELECT TO_CHAR(MIN(TKPT.TKPAS_TGL_REG), 'DD-MM-YYYY HH24:MI:SS')
                            FROM TRANS_KUNJ_PASIEN TKPT
                            WHERE TKPT.TKPAS_ISBATAL = '0'
                            AND TKPT.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
                        ) AS TGL_REG_RUJUK_TUJUAN
                        ,CASE 
                            WHEN TJO.TJOPR_TGL_MULAI IS NOT NULL
                                AND TJO.TJOPR_TGL_SELESAI IS NOT NULL
                            THEN 1
                            ELSE 0
                        END IS_TGL_REALISASI
                        ,TWOPR_JENIS_OPERASI AS JENIS_OPERASI
                        ,TKPU.MST_PAKET_TIND_RS_MPTRS_KODE AS KODE_PAKET_TINDAKAN
                        ,(SELECT MPTRS_NAMA FROM MST_PAKET_TINDAKAN_RS WHERE MPTRS_KODE = TKPU.MST_PAKET_TIND_RS_MPTRS_KODE) AS NAMA_PAKET_TINDAKAN
                        ,TRIM(MPT_TKPU.MPTRCB_ID) AS KODE_MAPPING_PAKET_TIND
                    FROM TRANS_WO_OPERASI TWO
                    LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWO.TR_KUNJ_PAS_TKPAS_ID_OPR
                    LEFT JOIN TRANS_CAT_KHUSUS_PASIEN TCKP ON TCKP.MST_PASIEN_MPAS_NORM = TWO.TWOPR_NOMR
                    LEFT JOIN MST_UNIT_INSTALASI MUI_TWO ON MUI_TWO.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE1
                    LEFT JOIN MST_RUANG MR_TWO ON MR_TWO.MSR_KODE = TWO.MST_RUANG_MSR_KODE
                    LEFT JOIN MST_KAMAR_RAWAT MKR_TWO ON MKR_TWO.MKRWT_KODE = TWO.MST_KAMAR_RAWAT_MKRWT_KODE
                    LEFT JOIN REF_KELAS RK_TWO ON RK_TWO.RKLS_KODE = TWO.REF_KELAS_RKLS_KODE
                    LEFT JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
                    LEFT JOIN MST_UNIT_INSTALASI MUI_TJO ON MUI_TJO.MINS_KODE = TJO.MST_UNIT_INST_MINS_KODE
                    LEFT JOIN MST_RUANG MR_TJO ON MR_TJO.MSR_KODE = TJO.MST_RUANG_MSR_KODE
                    LEFT JOIN MST_KAMAR_RAWAT MKR_TJO ON MKR_TJO.MKRWT_KODE = TJO.MST_KMR_RWT_MKRWT_KODE
                    LEFT JOIN REF_KELAS RK_TJO ON RK_TJO.RKLS_KODE = TJO.REF_KELAS_RKLS_KODE
                    LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TWO.TWOPR_NOMR
                    LEFT JOIN REF_GOLDAR RG ON RG.RGD_KODE = MP.REF_GOLDAR_RGD_KODE
                    LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
                    LEFT JOIN TRANS_REGISTRASI_KELUAR TRK_TKPU ON TRK_TKPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPU.TKPAS_ID
                    LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR_TKPU ON TSHR_TKPU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPU.TKPAS_ID
                    LEFT JOIN REF_KELAS RK_TKPU ON RK_TKPU.RKLS_KODE = TKPU.REF_KELAS_RKLS_KODE
                    LEFT JOIN MST_UNIT_INSTALASI MUI_TKPU ON MUI_TKPU.MINS_KODE = TKPU.MST_UNIT_INSTALASI_MINS_KODE

                    /*Paket tindakan */
                    LEFT JOIN MAP_PAKET_TIND_RS_CB MPT_TKPU ON MPT_TKPU.MPTRCB_ID = TKPU.MAP_PKT_TIND_RS_MPTRCB_ID
                    LEFT JOIN REF_KELAS RKT_TKPU ON MPT_TKPU.REF_KELAS_RKLS_KODE = RKT_TKPU.RKLS_KODE

                    LEFT JOIN TRANS_RUANG_RAWAT TRR_TWO ON TRR_TWO.TRRWT_ID = TWO.TRANS_RUANG_RAWAT_TRRWT_ID
                    LEFT JOIN MST_RUANG MR_TRR_TWO ON MR_TRR_TWO.MSR_KODE = TRR_TWO.MST_RUANG_MSR_KODE
                    LEFT JOIN MST_UNIT_INSTALASI MUI_MR ON MUI_MR.MINS_KODE = MR_TRR_TWO.MST_UNIT_INST_MINS_KD_REF
                    LEFT JOIN MST_KAMAR_RAWAT MKR_TRR ON MKR_TRR.MKRWT_KODE = TRR_TWO.MST_KMR_RWT_MKRWT_KODE
                    LEFT JOIN MST_BED_RWT MBR_TRR ON MBR_TRR.MBRWT_KODE = TRR_TWO.MST_BED_RWT_MBRWT_KODE
                    LEFT JOIN REF_KELAS RK_TRR_TWO ON RK_TRR_TWO.RKLS_KODE = TRR_TWO.REF_KELAS_RKLS_KODE
                    LEFT JOIN REF_KELAS RKT_TRR_TWO ON RKT_TRR_TWO.RKLS_KODE = TRR_TWO.REF_KLS_RLKS_KODE_TITIP
                    LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
                    LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
                    LEFT JOIN (
                        SELECT 
                            TWO.TWOPR_ID
                            ,MAX(TP.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
                        FROM TRANS_WO_OPERASI TWO
                        INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWO.TR_KUNJ_PAS_TKPAS_ID_OPR
                        INNER JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                        WHERE COALESCE(TWO.TWOPR_IS_BATAL, 0) = 0
                        AND TKP.TKPAS_ISBATAL = '0'
                        AND TP.TPBYR_ISBATAL = '0'
                        AND TP.TPBYR_JENIS_PEMBAYARAN = '" . JENIS_BAYAR_LUNAS . "'
                        $where
                        GROUP BY TWO.TWOPR_ID
                    ) TBL_TP ON TBL_TP.TWOPR_ID = TWO.TWOPR_ID
                    LEFT JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
                        AND TTT.TTTGH_ISBATAL = '0'
                    LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_ID = TTT.TRANS_KUNJ_TKPAS_ID_TUJ
                    LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPT ON TSKPT.TSKPAS_NOREG = TKPT.TKPAS_NOREG
                    LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPT ON RSKPT.RSKPAS_KODE = TSKPT.REF_STATUS_KUNJ_KODE_BYR
                    LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
                    LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU ON RSKPU.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_BYR
                    LEFT JOIN (
                        SELECT 
                            TWO.TWOPR_ID
                            ,MAX(TP.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
                        FROM TRANS_WO_OPERASI TWO
                        INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
                        INNER JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                        WHERE COALESCE(TWO.TWOPR_IS_BATAL, 0) = 0
                        AND TKP.TKPAS_ISBATAL = '0'
                        AND TP.TPBYR_ISBATAL = '0'
                        AND TP.TPBYR_JENIS_PEMBAYARAN = '" . JENIS_BAYAR_LUNAS . "'
                        $where
                        GROUP BY TWO.TWOPR_ID
                    ) TBL_TPU ON TBL_TPU.TWOPR_ID = TWO.TWOPR_ID
                    LEFT JOIN TRANS_TRANSFER_TAGIHAN TTT_TKPU ON TTT_TKPU.TRANS_KUNJ_PAS_TKPAS_ID = TKPU.TKPAS_ID
                        AND TTT_TKPU.TTTGH_ISBATAL = '0'
                    LEFT JOIN (
                        SELECT 
                            TWO.TWOPR_ID
                            ,MAX(TP.TPBYR_TGL_BAYAR) AS TPBYR_TGL_BAYAR
                        FROM TRANS_WO_OPERASI TWO
                        INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
                        INNER JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
                        INNER JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TTT.TRANS_KUNJ_TKPAS_ID_TUJ
                        WHERE COALESCE(TWO.TWOPR_IS_BATAL, 0) = 0
                        AND TKP.TKPAS_ISBATAL = '0'
                        AND TTT.TTTGH_ISBATAL = '0'
                        AND TP.TPBYR_ISBATAL = '0'
                        AND TP.TPBYR_JENIS_PEMBAYARAN = '" . JENIS_BAYAR_LUNAS . "'
                        $where
                        GROUP BY TWO.TWOPR_ID
                    ) TBL_TPT ON TBL_TPT.TWOPR_ID = TWO.TWOPR_ID
                    WHERE COALESCE(TWO.TWOPR_IS_BATAL, 0) = 0
                    $where
            ");

            if ($query->num_rows() > 0) {
                return $query;
            } else {
                return FALSE;
            }
	}

	public function load_general_data_rujukan_asal($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT 
                    --part data kunjungan
                    TKP.TKPAS_ID AS KODE_KUNJUNGAN
                    ,TKP.TKPAS_NOREG AS NOREG

                    --part data kunjungan utama
                    ,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
                    ,TKPU.TKPAS_ID AS KODE_KUNJUNGAN_ASAL
                    ,TKPU.TKPAS_NOREG AS NOREG_ASAL
                    ,CASE 
                            WHEN TWO.TWPOLI_ID IS NOT NULL
                                    THEN TWO.MST_UNIT_INS_MNS_KD_AWL
                            ELSE TKPU.MST_UNIT_INSTALASI_MINS_KODE
                            END KODE_UNIT_ASAL
                    ,CASE 
                            WHEN TWO.TWPOLI_ID IS NOT NULL
                                    THEN COALESCE(MUI_TWO.MINS_NAMA, '-')
                            ELSE COALESCE(MUIU.MINS_NAMA, '-')
                            END NAMA_UNIT_ASAL
                    ,TSKPU.REF_STATUS_KUNJ_KODE_BYR AS KODE_STATUS_BAYAR_ASAL
                    ,RSKPU.RSKPAS_NAMA AS NAMA_STATUS_BAYAR_ASAL

            --part data kunjungan		
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR

            --part data kunjungan utama
            LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
            LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU ON RSKPU.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_BYR
            LEFT JOIN TRANS_WO_POLI TWO ON TWO.TRANS_KUNJ_TKPAS_ID_POLI = TKP.TKPAS_ID
                    AND COALESCE(TWO.TWPOLI_ISBATAL, 0) = 0
            LEFT JOIN MST_UNIT_INSTALASI MUI_TWO ON MUI_TWO.MINS_KODE = TWO.MST_UNIT_INS_MNS_KD_AWL
            LEFT JOIN MST_UNIT_INSTALASI MUIU ON MUIU.MINS_KODE = TKPU.MST_UNIT_INSTALASI_MINS_KODE

            --part data param
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 
            AND COALESCE(TKP.TKPAS_RUJUK_STATUS, 0) = 1 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_general_master_divisi($param) {
		$where = "";
		if (!empty($param['kode_sub_instalasi'])) {
			$where .= " AND MDP.MDPLY_KODE IN ('" . implode("','", $param['kode_sub_instalasi']) . "') ";
		} else {
			if (!empty($param['kode_instalasi'])) {
				$where .= " AND MDP.MST_UNIT_INS_MINS_KODE = '" . $param['kode_instalasi'] . "'";
			}
		}
		$query = $this->db->query("
            SELECT NULL AS KODE_HIST_DIVISI
                   ,NULL AS KODE_KUNJUNGAN
                   ,NULL AS NOREG
                   ,NULL AS NORM
                   ,NULL AS KODE_PELAYANAN
                   ,MDP.MDPLY_KODE AS KODE_DIVISI
                   ,MDP.MST_UNIT_INS_MINS_KODE AS KODE_INSTALASI
                   ,MDP.MDPLY_NAMA AS NAMA_DIVISI
                   ,NULL AS USER_UPDATE    
                   ,COALESCE(MDP.MDPLY_ISDEFAULT, 0) AS IS_DEFAULT
            FROM MST_DIVISI_PELAYANAN MDP
            WHERE COALESCE(MDP.MDPLY_ISAKTIF, 0) = '1' " . $where . "
            ORDER BY MDP.MDPLY_NAMA
        ");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function load_ref_jenis_operasi($param) {
		$where = "";

		$query = $this->db->query("
            SELECT RJP.RJO_KODE AS KODE
                    ,RJP.RJO_NAMA AS NAMA
            FROM REF_JENIS_OPERASI RJP
            WHERE COALESCE(RJP.RJO_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY RJP.RJO_KODE
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_master_produk_operasi($param) {
		$where = "";

		if (!empty($param['kode_produk']) && !empty($param['nama_produk'])) {
			$where .= " AND (LOWER(MPRO_NAMA) LIKE LOWER('%" . $param['nama_produk'] . "%') OR LOWER(MPRO_KODE) LIKE LOWER('%" . $param['kode_produk'] . "%')) ";
		} else {
			if (!empty($param['kode_produk'])) {
				$where .= " AND MP.MPRO_KODE = '" . $param['kode_produk'] . "' ";
			}
		}

		$query = $this->db->query("
            SELECT MP.MPRO_KODE AS KODE_PRODUK
                    ,MP.MPRO_NAMA AS NAMA_PRODUK
                    ,MOTO.MOTOPR_KODE AS KODE_ESTIMASI_WAKTU
                    ,MOTO.MOTOPR_NAMA AS NAMA_ESTIMASI_WAKTU
                    ,MOTO.MOTOPR_KETERANGAN AS KETERANGAN_ESTIMASI_WAKTU
                    ,MOTO.MOTOPR_ESTIMASI_WAKTU AS ESTIMASI_WAKTU
            FROM MST_PRODUK MP
            LEFT JOIN MST_ORDER_TIND_OPERASI MOTO ON MOTO.MST_PRODUK_MPRO_KODE = MP.MPRO_KODE
                    AND COALESCE(MOTO.MOTOPR_ISAKTIF, 0) = 1
            WHERE COALESCE(MP.MPRO_ISAKTIF, 0) = 1
                    AND MP.MPRO_TIPE_TIND = 1
                    AND MP.REF_KATEGORI_PLY_RKPL_KODE = 1 " . $where . "
            ORDER BY MP.MPRO_NAMA
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_general_referensi_kelas($param) {
		$where = "";
		$query = $this->db->query("
            SELECT RK.RKLS_KODE AS KODE
				,RK.RKLS_NAMA AS NAMA
			FROM REF_KELAS RK
			WHERE COALESCE(RK.RKLS_ISAKTIF, 0) = 1 " . $where . "
			ORDER BY RK.RKLS_KODE
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_all_ref_cara_keluar($param) {
		$where = "";

		$query = $this->db->query("
            SELECT RCK.RCK_KODE AS KODE
				,RCK.RCK_NAMA AS NAMA
				,RCK.RCK_STATUS_RUJUKAN AS KODE_STATUS_RUJUKAN
				,COALESCE(RCK.RCK_IS_MENINGGAL, '0') AS IS_MENINGGAL
			FROM REF_CARA_KELUAR RCK
			WHERE COALESCE(RCK.RCK_ISAKTIF, 0) = 1
			ORDER BY RCK.RCK_NAMA
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_tanggal($param) {
		$where = "";
		$query = $this->db->query("
            SELECT TO_CHAR(DT, 'DD') AS TANGGAL
                    ,TO_CHAR(DT, 'MM') AS BULAN
                    ,TO_CHAR(DT, 'YYYY') AS TAHUN
                    FROM (
                            SELECT GENERATE_SERIES(
                    TO_DATE('" . $param['tanggal_awal'] . "', 'dd-mm-yyyy'),
                    TO_DATE('" . $param['tanggal_akhir'] . "', 'dd-mm-yyyy'),
                    INTERVAL '1 day'
                )::DATE AS DT
                ) TBL_DT
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_group_tanggal_by_bulan($param) {
		$where = "";
		$query = $this->db->query("
            SELECT *
            FROM (
                    SELECT COUNT(TANGGAL) AS JUMLAH_TANGGAL
                            ,BULAN
                            ,NAMA_BULAN
                            ,TAHUN
                    FROM (
                            SELECT TO_CHAR(DT, 'DD') AS TANGGAL
                                    ,TO_CHAR(DT, 'MM') AS BULAN
                                    ,TO_CHAR(DT, 'YYYY') AS TAHUN
                                    ,UPPER(TO_CHAR(DT, 'Month', 'nls_date_language = INDONESIAN')) AS NAMA_BULAN
                            FROM (
                                    SELECT GENERATE_SERIES(
                                        TO_DATE('" . $param['tanggal_awal'] . "', 'dd-mm-yyyy'),
                                        TO_DATE('" . $param['tanggal_akhir'] . "', 'dd-mm-yyyy'),
                                        INTERVAL '1 day'
                                    )::DATE AS DT
                                    ) TBL_DT2
                            )
                    GROUP BY BULAN
                            ,NAMA_BULAN
                            ,TAHUN
                    )
            ORDER BY BULAN
                    ,TAHUN
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_list_bulan($param) {
		$where = "";

		$query = $this->db->query("
            SELECT LPAD(gs::TEXT, 2, '0') AS KODE_BULAN
                    ,TO_CHAR(TO_DATE(gs::TEXT, 'MM'), 'Month') AS NAMA_BULAN
            FROM GENERATE_SERIES(1, 12) gs
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_list_tahun($param) {
		$where = "";

		$query = $this->db->query("
            SELECT gs AS KODE_TAHUN
            FROM GENERATE_SERIES(EXTRACT(YEAR FROM NOW())::INT, 2014, -1) gs
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_team_operasi($param) {
		$where = "";

		if (!empty($param['kode_formasi'])) {
			$where .= " AND RFT.RFTIND_KODE = '" . $param['kode_formasi'] . "' ";
		} else {
			$where .= " AND RFT.RFTIND_KODE IN ('01', '02') ";
		}

		$query = $this->db->query("
            SELECT RFT.RFTIND_KODE AS KODE_FORMASI
                    ,RFT.RFTIND_NAMA AS NAMA_FORMASI
            FROM REF_FORMASI_TINDAKAN RFT
            WHERE COALESCE(RFT.RFTIND_ISAKTIF, 0) = 1
                    AND COALESCE(RFT.RFTIND_IS_PLY, 0) = 1
                    AND RFT.RFTIND_KODE IN (
                            '01'
                            ,'02'
                            ) " . $where . "
            ORDER BY RFT.RFTIND_NAMA
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_list_data_riwayat_pasien($param) {
		$where = "";

		$norm = '';
		if (!empty($param['norm'])) {
			$norm = str_replace('.', '', $param['norm']);

			$where .= " AND TKP.TKPAS_NOMR = '" . $norm . "' ";
		}

		$union = "";
		if (!empty($param['union_db_old'])) {
			$union .= "
                        UNION

                        SELECT NULL AS KODE_KUNJUNGAN
								,NULL AS KODE_KUNJUNGAN_UTAMA
								,TO_CHAR(REGM.TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
								,REGM.TGL_REG AS TGL_REG_SORT
								,REGM.NORM
								,REGM.NOREG
								,REGM.NOREG AS NOREG_UTAMA
								,NULL KODE_CARA_BAYAR
								,NULL CARA_BAYAR
								,NULL NO_JAMINAN
								,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
								,INST.KET_INST NAMA_JENIS_PELAYANAN
								,DSI.KET_DTL_SUBINST NAMA_SUB_INSTALASI
								,NULL TGL_KELUAR
								,NULL KODE_DIAG_UTAMA
								,NULL NAMA_DIAG_UTAMA
								,NULL NAMA_STATUS_BAYAR
								,NULL KODE_PPKRS
								,NULL PPKRS_NAMA
								,NULL PPKRS_ALAMAT
								,NULL NOSURAT
								,NULL TGL_RUJUK
								,NULL KODE_MICD10_PERUJUK
								,NULL KODE_PROSEDUR_MASUK
								,NULL KODE_CARA_MASUK
								,NULL NO_PESERTA
								,NULL KODE_GOL_PESERTA
								,NULL NAMA_GOL_PESERTA
								,NULL KODE_HUB_PESERTA
								,NULL KODE_KELAS_HAK
								,NULL NAMA_KELAS_HAK
								,NULL NOMOR_PST
								,NULL KODE_GENDER_PST
								,NULL NAMA_PST
								,NULL TGL_LAHIR_PST
								,NULL TGL_JAMINAN
								,NULL CATATAN_BAYAR
								,NULL NAMA_JNS_PESERTA
								,NULL KODE_PPK_I
								,NULL NAMA_PPK_I
								,NULL TGL_CREATE_JAMINAN
								,'0' AS IS_DATANG
								,'0' AS IS_VERIF_INACBG 
								,'0' AS IS_GROUPING
								,'' AS NO_SURAT
                        FROM MST_PASIEN MP
                        JOIN SIMRSOLD.REGISTRASI_MASUK REGM ON MP.MPAS_NORM = REGM.NORM
                        LEFT JOIN SIMRSOLD.INSTALASI INST ON REGM.KD_INST = INST.KD_INST
                        LEFT JOIN SIMRSOLD.DTL_SUB_INST DSI ON REGM.KD_DTL_SUB_INST = DSI.KD_DTL_SUB_INST AND REGM.KD_SUB_INST = DSI.KD_SUB_INST AND REGM.KD_INST = DSI.KD_INST
                        WHERE REGM.NORM = '$norm'
                    ";
		}

		if (!empty($param['isGetNonBakuTempel'])) {
			$where .= "
					AND	(
						SELECT COUNT(*)
						FROM TRANS_CARA_BAYAR
						WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					) > 0
					";
		}

		$query = $this->db->query("
			SELECT ROW_NUMBER() OVER () AS NO
				,TBL_RIWAYAT.*
			FROM (
				SELECT TBL_TKP.TKPAS_ID AS KODE_KUNJUNGAN
					,TBL_TKP.TKPAS_ID_UTAMA AS KODE_KUNJUNGAN_UTAMA
					,TO_CHAR(TBL_TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
					,TBL_TKP.TKPAS_TGL_REG TGL_REG_SORT
					,TBL_TKP.TKPAS_NOMR AS NORM
					,TBL_TKP.TKPAS_NOREG AS NOREG
					,TKPU.TKPAS_NOREG AS NOREG_UTAMA
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(RCB.RCB_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(RCB.RCB_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END KODE_CARA_BAYAR
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END CARA_BAYAR
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.TCBYR_NOSJP::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.TCBYR_NOSJP::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END NO_JAMINAN
					,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
					,RJP.RJPLY_NAMA AS NAMA_JENIS_PELAYANAN
					,CASE 
						WHEN TBL_TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
							THEN MUIR.MINS_NAMA
						ELSE MUI.MINS_NAMA
						END NAMA_SUB_INSTALASI
					,CASE 
						WHEN TBL_TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '04'
							THEN TO_CHAR(TRKU.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS')
						ELSE TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS')
						END TGL_KELUAR
					,CASE 
						WHEN COALESCE((
									SELECT TUMSDIAG_STATUS_UBAH
									FROM TRANS_UBAH_MR_DIAGNOSA
									WHERE TUMSDIAG_ID = TBL_TKP.TUMSDIAG_ID
									), '0') <> '2'
							THEN (
									SELECT MST_ICD10CD_MICD10_KD
									FROM TRANS_MR_DIAGNOSA
									WHERE DTDAKHIR_ID = TBL_TKP.DTDAKHIR_ID
									)
						ELSE ''
						END KODE_DIAG_UTAMA
					,CASE 
						WHEN COALESCE((
									SELECT TUMSDIAG_STATUS_UBAH
									FROM TRANS_UBAH_MR_DIAGNOSA
									WHERE TUMSDIAG_ID = TBL_TKP.TUMSDIAG_ID
									), '0') <> '2'
							THEN (
									SELECT COALESCE(MICD10.MICD10_PENYAKIT, TMD.DTDAKHIR_KET_DIAG)
									FROM TRANS_MR_DIAGNOSA TMD
									INNER JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TMD.MST_ICD10CD_MICD10_KD
									WHERE TMD.DTDAKHIR_ID = TBL_TKP.DTDAKHIR_ID
									)
						ELSE ''
						END NAMA_DIAG_UTAMA
					,CASE 
						WHEN TBL_TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
							AND TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE = '01'
							THEN RSKP.RSKPAS_NAMA
						ELSE RSKPU.RSKPAS_NAMA
						END NAMA_STATUS_BAYAR
					,TBL_TKP.MST_PPKRS_MPPKRS_KODE KODE_PPKRS
					,MPPKRS.MPPKRS_NAMA PPKRS_NAMA
					,MPPKRS.MPPKRS_ALAMAT PPKRS_ALAMAT
					,TBL_TKP.TKPAS_NOSURAT NOSURAT
					,TO_CHAR(TBL_TKP.TKPAS_TGL_RUJUK, 'DD-MM-YYYY') TGL_RUJUK
					,TBL_TKP.TKPAS_MICD10_KODE_PERUJUK KODE_MICD10_PERUJUK
					,TBL_TKP.REF_PROSEDUR_MASUK_RPM_KODE KODE_PROSEDUR_MASUK
					,TBL_TKP.REF_CARA_MASUK_RCM_KODE KODE_CARA_MASUK
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.TCBYR_NOPST::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.TCBYR_NOPST::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END NO_PESERTA
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.REF_GOL_PESERTA_RGP_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.REF_GOL_PESERTA_RGP_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END KODE_GOL_PESERTA
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(RGP.RGP_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									LEFT JOIN REF_GOL_PESERTA RGP ON RGP.RGP_KODE = TCB.REF_GOL_PESERTA_RGP_KODE
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(RGP.RGP_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								LEFT JOIN REF_GOL_PESERTA RGP ON RGP.RGP_KODE = TCB.REF_GOL_PESERTA_RGP_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END NAMA_GOL_PESERTA
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.REF_HUB_PESERTA_RHPST_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.REF_HUB_PESERTA_RHPST_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END KODE_HUB_PESERTA
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.REF_KELAS_RKLS_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.REF_KELAS_RKLS_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END KODE_KELAS_HAK
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(RK.RKLS_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TCB.REF_KELAS_RKLS_KODE
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(RK.RKLS_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TCB.REF_KELAS_RKLS_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END NAMA_KELAS_HAK
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(UPPER(TCB.TCBYR_NOPST)::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(UPPER(TCB.TCBYR_NOPST)::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END NOMOR_PST
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(UPPER(TCB.TCBYR_GENDERPST)::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(UPPER(TCB.TCBYR_GENDERPST)::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END KODE_GENDER_PST
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.TCBYR_NAMAPST::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.TCBYR_NAMAPST::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END NAMA_PST
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TO_CHAR(TCB.TCBYR_TGL_LAHIR_PST, 'DD-MM-YYYY')::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TO_CHAR(TCB.TCBYR_TGL_LAHIR_PST, 'DD-MM-YYYY')::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END TGL_LAHIR_PST
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TO_CHAR(TCB.TCBYR_TGL_JAMINAN, 'DD-MM-YYYY')::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TO_CHAR(TCB.TCBYR_TGL_JAMINAN, 'DD-MM-YYYY')::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END TGL_JAMINAN
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.TCBYR_CATATAN::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.TCBYR_CATATAN::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END CATATAN_BAYAR
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.TCBYR_NAMA_JNS_PESERTA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.TCBYR_NAMA_JNS_PESERTA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END NAMA_JNS_PESERTA
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.TCBYR_KODE_PPK_I::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.TCBYR_KODE_PPK_I::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END KODE_PPK_I
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(TCB.TCBYR_NAMA_PPK_I::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(TCB.TCBYR_NAMA_PPK_I::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						END NAMA_PPK_I
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
								SELECT TO_CHAR(MIN((
									SELECT MIN(SUB_TCB.TCBYR_TGL_JAMINAN) TCBYR_TGL_JAMINAN
									FROM TRANS_CARA_BAYAR SUB_TCB
									WHERE SUB_TCB.TCBYR_NOSJP = TCB.TCBYR_NOSJP
								)), 'DD-MM-YYYY')
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								)
						ELSE (
							SELECT TO_CHAR(MIN((
									SELECT MIN(SUB_TCB.TCBYR_TGL_JAMINAN) TCBYR_TGL_JAMINAN
									FROM TRANS_CARA_BAYAR SUB_TCB
									WHERE SUB_TCB.TCBYR_NOSJP = TCB.TCBYR_NOSJP
								)), 'DD-MM-YYYY')
							FROM TRANS_CARA_BAYAR TCB
							WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
							GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
							)
						END TGL_CREATE_JAMINAN
					,COALESCE(TBL_TKP.TKPAS_ISDATANG, '0') AS IS_DATANG
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									CASE WHEN (
										SELECT COUNT(TCB.TCBYR_NOSJP)
										FROM TRANS_CARA_BAYAR TCB
										INNER JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TVERIFINA_NOMR = TCB.TCBYR_NOMR 
												AND TVI.TVERIFINA_NOJMN = TCB.TCBYR_NOSJP
										WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
												AND COALESCE(TVI.TVERIFINA_ISBATAL, '0') = '0'
										GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									) > 0 THEN '1' ELSE '0' END
								)
						ELSE (
								CASE WHEN (
									SELECT COUNT(TCB.TCBYR_NOSJP)
									FROM TRANS_CARA_BAYAR TCB
									INNER JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TVERIFINA_NOMR = TCB.TCBYR_NOMR 
												AND TVI.TVERIFINA_NOJMN = TCB.TCBYR_NOSJP
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
											AND COALESCE(TVI.TVERIFINA_ISBATAL, '0') = '0'
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								) > 0 THEN '1' ELSE '0' END
							)
						END IS_VERIF_INACBG
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_CARA_BAYAR
								WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
								) > 0
							THEN (
									CASE WHEN (
										SELECT COUNT(TCB.TCBYR_NOSJP)
										FROM TRANS_CARA_BAYAR TCB
										INNER JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TVERIFINA_NOMR = TCB.TCBYR_NOMR 
												AND TVI.TVERIFINA_NOJMN = TCB.TCBYR_NOSJP
										INNER JOIN TRANS_HASIL_GROUP_INACBG THGI ON THGI.TRANS_KUNJ_TKPAS_ID = TVI.TRANS_KUNJ_PAS_TKPAS_ID		
										WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
												AND COALESCE(TVI.TVERIFINA_ISBATAL, '0') = '0'
										GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
									) > 0 THEN 1 ELSE 0 END
								)
						ELSE (
								CASE WHEN (
									SELECT COUNT(TCB.TCBYR_NOSJP)
									FROM TRANS_CARA_BAYAR TCB
									INNER JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TVERIFINA_NOMR = TCB.TCBYR_NOMR 
												AND TVI.TVERIFINA_NOJMN = TCB.TCBYR_NOSJP
									INNER JOIN TRANS_HASIL_GROUP_INACBG THGI ON THGI.TRANS_KUNJ_TKPAS_ID = TVI.TRANS_KUNJ_PAS_TKPAS_ID			
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
											AND COALESCE(TVI.TVERIFINA_ISBATAL, '0') = '0'
									GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								) > 0 THEN 1 ELSE 0 END
							)
						END IS_GROUPING	
					,TBL_TKP.TKPAS_NOSURAT AS NO_SURAT
				FROM (
					SELECT TKP.*
						,(
							SELECT MAX(TRR.TRRWT_ID)
							FROM TRANS_RUANG_RAWAT TRR
							WHERE TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
								AND COALESCE(TRR.TRRWT_ISBATAL, '0') = '0'
							) AS TRRWT_ID
						,(
							SELECT MAX(TMD.DTDAKHIR_ID)
							FROM TRANS_MR_DIAGNOSA TMD
							WHERE TMD.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
								AND TMD.REF_JNS_DGNS_RJDG_KD = '02'
							) AS DTDAKHIR_ID
						,(
							SELECT MAX(TUMD.TUMSDIAG_ID)
							FROM TRANS_MR_DIAGNOSA TMD
							INNER JOIN TRANS_UBAH_MR_DIAGNOSA TUMD ON TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
							WHERE TMD.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
								AND TMD.REF_JNS_DGNS_RJDG_KD = '02'
							) AS TUMSDIAG_ID
					FROM TRANS_KUNJ_PASIEN TKP
					WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
					$where
					) TBL_TKP
				INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TBL_TKP.TKPAS_NOMR
				INNER JOIN REF_JENIS_PELAYANAN RJP ON RJP.RJPLY_KODE = TBL_TKP.REF_JENIS_PELAYANAN_RJPLY_KODE
				INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TBL_TKP.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TBL_TKP.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TKP.TRRWT_ID
				LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
				LEFT JOIN MST_UNIT_INSTALASI MUIR ON MUIR.MINS_KODE = MR.MST_UNIT_INST_MINS_KD_REF
				INNER JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
					AND COALESCE(TKPU.TKPAS_ISBATAL, '0') = '0'
				LEFT JOIN TRANS_REGISTRASI_KELUAR TRKU ON TRKU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPU.TKPAS_ID
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU ON RSKPU.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN MST_PPKRS MPPKRS ON MPPKRS.MPPKRS_KODE = TBL_TKP.MST_PPKRS_MPPKRS_KODE
				$union
				ORDER BY TGL_REG_SORT DESC
				) TBL_RIWAYAT
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_inos_riwayat_pasien($param) {
		$clause = array();
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$clause[] = " TMIN.TRNS_KUNJ_PSIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'  ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
            SELECT ROW_NUMBER() OVER () AS NO
                    ,TO_CHAR(TMIN.TINOS_TGL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_INFEKSI
                    ,RJI.RJINFEK_NAMA AS NAMA_JENIS_INFEKSI
                    ,RSPI.RSPI_NAMA AS NAMA_STATUS_INOS
                    ,COALESCE(TMIN.TINOS_IS_INFEKSI, 0) AS IS_INFEKSI
                    ,RPI.RPI_NAMA AS NAMA_SEBAB_INFEKSI
                    ,MR.MSR_NAMA AS NAMA_RUANG
                    ,COALESCE(TMIN.TINOS_STATUS_BATAL, 0) AS IS_BATAL
                    ,RA.RALS_NAMA AS NAMA_ALASAN_BATAL
                    ,TMIN.TINOS_KET_BATAL AS KET_BATAL
                    ,CASE WHEN TMIN.TINOS_USERBATAL IS NOT NULL
                            THEN TMIN.TINOS_USERBATAL
                            ELSE COALESCE(TMIN.TINOS_USERUPDATE, TMIN.TINOS_USERINSERT)
                            END USER_ID	
            FROM TRANS_MR_INFEKSI_NOSOKOMIAL TMIN
            LEFT JOIN REF_JENIS_INFEKSI RJI ON RJI.RJINFEK_KODE = TMIN.REF_JNS_INFKS_RJNFK_KD
            LEFT JOIN REF_STATUS_PASIEN_INOS RSPI ON RSPI.RSPI_KODE = TMIN.REF_STT_PSIN_INO_RSPI_KD
            LEFT JOIN REF_PENYEBAB_INFEKSI RPI ON RPI.RPI_KODE = TMIN.REF_PYBB_INFKS_RPI_KD
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TMIN.TRNS_RNG_RWT_TRRWT_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TMIN.REF_ALASAN_RALS_KODE
            " . $where . "
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_coding_icd9_riwayat_pasien($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TMCT.TRANS_KUNJ_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT ROW_NUMBER() OVER () AS NO
                    ,TMCT.TMRCTIND_ID AS KODE_TRANS_ICD9CM
                    ,TO_CHAR(TMCT.TMRCTIND_TGL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_TINDAKAN
                    ,RJT.RJTIND_NAMA AS NAMA_JENIS_TINDAKAN
                    ,CASE 
                            WHEN TMCT.MST_PRODUK_MPRO_KODE IS NOT NULL
                                    THEN 0
                            ELSE 1
                            END IS_MANUAL
                    ,COALESCE(MPRO_TMCT.MPRO_NAMA, TMCT.TMRCTIND_TIND_TAMB) AS NAMA_TINDAKAN
                    ,MICD9.ICD9CM_KETERANGAN AS KET_DIAGNOSA_ICD9
                    ,TMCT.TMRCTIND_USERUPDATE AS USER_ID
                    ,COALESCE(TMCT.TMRCTIND_ISKLAIM, 0) AS IS_KLAIM
                    ,COALESCE(TMCT.TMRCTIND_IS_INPUT_IRM, 0) AS IS_IRM
                    ,TBL_TUCT.TUCTIND_ID AS KODE_TRANS_HIST_ICD9CM
                    ,CASE 
                            WHEN TUCT.TUCTIND_STATUS_UBAH = '2'
                                    THEN 1
                            ELSE 0
                            END IS_BATAL
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN TRANS_MR_CODING_TIND TMCT ON TMCT.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN REF_JENIS_TINDAKAN RJT ON RJT.RJTIND_KODE = TMCT.REF_JNS_TIND_RJTIND_KODE
            LEFT JOIN MST_PRODUK MPRO_TMCT ON MPRO_TMCT.MPRO_KODE = TMCT.MST_PRODUK_MPRO_KODE
            LEFT JOIN MST_ICD9CM MICD9 ON MICD9.ICD9CM_KODE = TMCT.MST_ICD9CM_MICD9CM_KODE
            LEFT JOIN (
                    SELECT TKP.TKPAS_ID
                            ,TMCT.TMRCTIND_ID
                            ,MAX(TUCT.TUCTIND_ID) AS TUCTIND_ID
                    FROM TRANS_KUNJ_PASIEN TKP
                    LEFT JOIN TRANS_MR_CODING_TIND TMCT ON TMCT.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
                    LEFT JOIN TRANS_UBAH_CODING_TIND TUCT ON TUCT.TR_MR_COD_TIND_TMRCTIND_ID = TMCT.TMRCTIND_ID
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    " . $where . "
                    GROUP BY TKP.TKPAS_ID
                            ,TMCT.TMRCTIND_ID
                    ) TBL_TUCT ON TBL_TUCT.TKPAS_ID = TKP.TKPAS_ID
                    AND TBL_TUCT.TMRCTIND_ID = TMCT.TMRCTIND_ID
            LEFT JOIN TRANS_UBAH_CODING_TIND TUCT ON TUCT.TUCTIND_ID = TBL_TUCT.TUCTIND_ID
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
             " . $where . "
            ORDER BY TMCT.REF_JNS_TIND_RJTIND_KODE ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_reg_keluar_riwayat_pasien($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG_KELUAR
                    ,RCK.RCK_NAMA AS NAMA_CARA_KELUAR
                    ,RKK.RKK_NAMA AS NAMA_KEADAAN_KELUAR
                    ,COALESCE(TRK.TREGKEL_IS_MENINGGAL, 0) AS IS_MENINGGAL
                    ,TO_CHAR(TRK.TREGKEL_TGLJAM_MENINGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MENINGGAL
                    ,RSM.RSM_NAMA AS NAMA_SEBAB_MENINGGAL
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = TRK.REF_CARA_KELUAR_RCK_KODE
            LEFT JOIN REF_KEADAAN_KELUAR RKK ON RKK.RKK_KODE = TRK.REF_KEADAAN_KELUAR_RKK_KODE
            LEFT JOIN REF_SEBAB_MENINGGAL RSM ON RSM.RSM_KODE = TRK.REF_SEBAB_MENINGGAL_RSM_KODE
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
            " . $where . "
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_diagnosa_meninggal_riwayat_pasien($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT RJD.RJDIAG_NAMA AS NAMA_JENIS_DIAGNOSA
                    ,MICD10.MICD10_PENYAKIT AS NAMA_DIAGNOSA
                    ,TDM.TDIAGM_KET_DIAG AS KET_DIAGNOSA
                    ,TDM.TDIAGM_USERUPDATE AS USER_ID
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN TRANS_DIAGNOSA_MENINGGAL TDM ON TDM.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TDM.REF_JNS_DGNS_RJDG_KD
            LEFT JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TDM.MST_ICD10CD_MICD10_KD
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
            " . $where . "
            ORDER BY TDM.TDIAGM_NOURUT ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_pemeriksaan_awal_riwayat_pasien($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT  TMPA.TPAWAL_ID AS KODE_TRANS_PEMERIKSAAN_AWAL
                    ,MSMF.MSMF_NAMA AS NAMA_SMF
                    ,TMPA.MST_PEGAWAI_MPG_KODE AS KODE_DOKTER
                    ,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER
                    ,TMPA.TPAWAL_BB AS BERAT_BADAN
                    ,TMPA.TPAWAL_TB AS TINGGI_BADAN
                    ,TMPA.TPAWAL_IMT AS IMT
                    ,TMPA.TPAWAL_TD AS TEKANAN_DARAH
                    ,TMPA.TPAWAL_SUHU AS SUHU
                    ,TMPA.TPAWAL_NADI AS NADI
                    ,TMPA.TPAWAL_RESPIRASI AS RESPIRASI
                    ,TMPA.REF_TINGKAT_GAWAT_RTGWT_KODE AS KODE_TINGKAT_GAWAT
                    ,RTG.RTGWT_NAMA AS NAMA_TINGKAT_GAWAT
                    ,RTG.RTGWT_RGB AS RGB_TINGKAT_GAWAT
                    ,RTG.RTGWT_WARNA_FONT AS RGB_FONT
                    ,RPS.RPS_NAMA AS NAMA_SEBAB_SAKIT
                    ,TMPA.TPAWAL_KONDISI_UMUM AS KONDISI_UMUM
                    ,TMPA.TPAWAL_KESADARAN AS KESADARAN
                    ,TMPA.TPAWAL_KEPALA AS KEPALA
                    ,TMPA.TPAWAL_LEHER AS LEHER
                    ,TMPA.TPAWAL_THORAX AS THORAX
                    ,TMPA.TPAWAL_ABDOMEN AS ABDOMEN
                    ,TMPA.TPAWAL_EXTREMITAS AS EXTRIMITAS
                    ,TMPA.TPAWAL_STATUS_LOCALIS AS STATUS_LOCALIS
                    ,TMPA.TPAWAL_ANAMNESA AS ANAMNESA
            FROM TRANS_MR_PEMERIKSAAN_AWAL TMPA
            LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN MST_SMF MSMF ON MSMF.MSMF_KODE = TKP.MST_SMF_MSMF_KODE
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPA.MST_PEGAWAI_MPG_KODE
            LEFT JOIN REF_TINGKAT_GAWAT RTG ON RTG.RTGWT_KODE = TMPA.REF_TINGKAT_GAWAT_RTGWT_KODE
            LEFT JOIN REF_PENYEBAB_SAKIT RPS ON RPS.RPS_KODE = TMPA.REF_PENYEBAB_SAKIT_RPS_KODE
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
            " . $where . "
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function mst_unit_inst_without_session($param) {
		$where = "";

		if (!empty($param['kode_level'])) {
			$where .= " AND MUI.MINS_LEVEL = '" . $param['kode_level'] . "' ";
		}
		if (!empty($param['kode_pelayanan'])) {
			$where .= "  AND MUI.MINS_KODE LIKE '" . $param['kode_pelayanan'] . "%' ";
		}
		if (!empty($param['nama_unit'])) {
			$where .= " AND LOWER(MUI.MINS_NAMA) LIKE '%" . strtolower($param['nama_unit']) . "%' ";
		}
		if (!empty($param['kode_unit'])) {
			if (is_array($param['kode_unit'])) {
				$where .= " AND MUI.MINS_KODE IN (" . implode(',', $param['kode_unit']) . ") ";
			} else {
				$where .= " AND MUI.MINS_KODE = '" . $param['kode_unit'] . "' ";
			}
		}
		if (!empty($param['exclude_kode_unit'])) {
			$where .= " AND MUI.MINS_KODE <> '" . $param['exclude_kode_unit'] . "' ";
		}

		$query = $this->db->query("
            SELECT MUI.MINS_KODE AS KODE_UNIT_INSTALASI
                    ,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI 
            FROM MST_UNIT_INSTALASI MUI
            WHERE COALESCE(MUI.MINS_ISAKTIF, 0) = 1
            " . $where . "
            ORDER BY MUI.MINS_NAMA ASC 
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function simpan_no_telp($param) {
		$this->db->set('mpas_notelp', $param['no_telp']);
		$this->db->set('mpas_lastupdate', 'NOW()', FALSE);
		$this->db->set('mpas_userupdate', $this->session->userdata('userid'));
		$this->db->where('mpas_norm', $param['norm']);
		$this->db->update('mst_pasien');
		if ($this->db->affected_rows()) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function load_master_diagnosa_icd9($param) {
		$where = "";

		if (!empty($param['tgl_reg'])) {
			$where .= " AND (DATE_TRUNC('day', TO_DATE('" . $param['tgl_reg'] . "', 'DD-MM-YYYY HH24:MI:SS')) >= DATE_TRUNC('day', MPI9.MPI9CM_TGL_AWAL) AND DATE_TRUNC('day', TO_DATE('" . $param['tgl_reg'] . "', 'DD-MM-YYYY HH24:MI:SS')) <= DATE_TRUNC('day', MPI9.MPI9CM_TGL_AKHIR)) ";
		}

		if (!empty($param['kode_produk'])) {
			$where .= " AND MPI9.MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "' ";
		}

		$query = $this->db->query("
			SELECT DISTINCT MI.ICD9CM_KODE AS KODE
				,MI.ICD9CM_KETERANGAN AS KETERANGAN
			FROM MST_ICD9CM MI
			LEFT JOIN MAP_PRODUK_ICD_9CM MPI9 ON MPI9.MST_ICD9CM_MICD9CM_KODE = MI.ICD9CM_KODE
				AND COALESCE(MPI9.MPI9CM_ISAKTIF, '0') = '1'
			WHERE (
					LOWER(REPLACE(MI.ICD9CM_KODE, '.')) LIKE LOWER('%" . $param['kode_diagnosa'] . "%')
					OR LOWER(REPLACE(MI.ICD9CM_KETERANGAN, '.')) LIKE LOWER('%" . $param['kode_diagnosa'] . "%')
					)
			$where		
			ORDER BY MI.ICD9CM_KETERANGAN ASC	
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_tindakan_icd9($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKPU.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT  TKP.TKPAS_NOREG AS NOREG
                    ,TPP.TPPAS_ID AS KODE_PELAYANAN
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_PELAYANAN
                    ,TPP.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
                    ,MP.MPRO_NAMA AS NAMA_PRODUK
                    ,TPPLY.MST_PEG_MPG_KODE AS KODE_DOKTER
                    ,TPPLY.MPG_NAMA AS NAMA_DOKTER
            FROM TRANS_KUNJ_PASIEN TKPU
            INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID_UTAMA = TKPU.TKPAS_ID
            INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            LEFT JOIN (
                    SELECT TPP.TPPAS_ID
                            ,STRING_AGG(TPPLY.MST_PEG_MPG_KODE::TEXT, ' , ' ORDER BY MPG.MPG_NAMA) AS MST_PEG_MPG_KODE
                            ,STRING_AGG(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG::TEXT, ' , ' ORDER BY MPG.MPG_NAMA) AS MPG_NAMA
                    FROM TRANS_KUNJ_PASIEN TKPU
                    INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID_UTAMA = TKPU.TKPAS_ID
                    INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                    LEFT JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
                    LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
                    WHERE COALESCE(TKPU.TKPAS_ISBATAL, 0) = 0
                            AND COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 
                            AND MP.REF_KATEGORI_PLY_RKPL_KODE = '1' " . $where . "
                    GROUP BY TPP.TPPAS_ID
                    ) TPPLY ON TPPLY.TPPAS_ID = TPP.TPPAS_ID
            WHERE COALESCE(TKPU.TKPAS_ISBATAL, 0) = 0
                    AND COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0  
                    AND MP.REF_KATEGORI_PLY_RKPL_KODE = '1' " . $where . "
            ORDER BY TPP.TPPAS_TGL_PLY ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_tindakan_icd9_transfer($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT TKP.TKPAS_NOREG AS NOREG_ASAL
                    ,TPP.TPPAS_NOREG AS NOREG
                    ,TPP.TPPAS_ID AS KODE_PELAYANAN
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_PELAYANAN
                    ,TPP.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
                    ,MP.MPRO_NAMA AS NAMA_PRODUK
                    ,TBL_TPPLY.MPG_KODE AS KODE_DOKTER
                    ,CASE 
                            WHEN TBL_TPPLY.MPG_NAMA IS NOT NULL
                                    THEN TBL_TPPLY.MPG_NAMA
                            ELSE ' '
                            END NAMA_DOKTER
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TRANS_KUNJ_TKPAS_ID_TUJ = TKP.TKPAS_ID
            INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TTT.TRANS_KUNJ_PAS_TKPAS_ID
            INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            LEFT JOIN (
                    SELECT TPP.TPPAS_ID
                            ,STRING_AGG(MPG.MPG_KODE::TEXT, ' , ' ORDER BY MPG.MPG_NAMA) AS MPG_KODE
                            ,STRING_AGG((LTRIM(MPG.MPG_KODE || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG), ' , ')::TEXT, ' , ' ORDER BY MPG.MPG_NAMA) AS MPG_NAMA
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TRANS_KUNJ_TKPAS_ID_TUJ = TKP.TKPAS_ID
                    INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TTT.TRANS_KUNJ_PAS_TKPAS_ID
                    INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                    INNER JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
                    INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                            AND COALESCE(TTT.TTTGH_ISBATAL, 0) = 0 
                            AND MP.REF_KATEGORI_PLY_RKPL_KODE = '1' " . $where . "
                    GROUP BY TPP.TPPAS_ID
                    ) TBL_TPPLY ON TBL_TPPLY.TPPAS_ID = TPP.TPPAS_ID
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND COALESCE(TTT.TTTGH_ISBATAL, 0) = 0
                    AND MP.REF_KATEGORI_PLY_RKPL_KODE = '1' " . $where . "
            ORDER BY TPP.TPPAS_TGL_PLY ASC           
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_coding_icd9($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " TMCT.TRANS_KUNJ_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		if (!empty($param['kode_coding'])) {
			$where .= " TMCT.TMRCTIND_ID = '" . $param['kode_coding'] . "' ";
		}
		$query = $this->db->query("
            SELECT --part coding diagnosa icd9
                    TMCT.TMRCTIND_ID AS KODE_CODING
                    ,TMCT.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
                    ,CASE 
                            WHEN TUCT_MIN.TUCTIND_ID IS NOT NULL
                                    THEN TO_CHAR(TUCT_MIN.TUCTIND_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS')
                            ELSE TO_CHAR(TMCT.TMRCTIND_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS')
                            END INSERT_DATE
                    ,CASE 
                            WHEN TUCT_MIN.TUCTIND_ID IS NOT NULL
                                    THEN TUCT_MIN.TUCTIND_USERUPDATE
                            ELSE TMCT.TMRCTIND_USERUPDATE
                            END USER_INSERT
                    ,TO_CHAR(TMCT.TMRCTIND_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE
                    ,TMCT.TMRCTIND_USERUPDATE AS USER_UPDATE
                    ,TMCT.REF_JNS_TIND_RJTIND_KODE AS KODE_JENIS_TINDAKAN
                    ,TMCT.MST_ICD9CM_MICD9CM_KODE AS KODE_ICD9
                    ,MI.ICD9CM_KETERANGAN AS KETERANGAN_ICD9
                    ,TMCT.TRANS_PLY_PAS_TPPAS_ID AS KODE_PELAYANAN
                    ,TMCT.TMRCTIND_NOREG AS NOREG
                    ,TMCT.TMRCTIND_NOMR AS NORM
                    ,TMCT.TRANS_KUNJ_TKPAS_ID AS KODE_KUNJUNGAN
                    ,TMCT.TR_OPCLOSE_SHIFT_TTOCKRS_ID AS KODE_CLOSE_SHIFT
                    ,TO_CHAR(TMCT.TMRCTIND_TGL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_CODING
                    ,TMCT.TMRCTIND_TIND_TAMB AS NAMA_PRODUK
                    ,COALESCE(TMCT.TMRCTIND_ISKLAIM, 0) AS IS_KLAIM
                    ,COALESCE(TMCT.TMRCTIND_IS_INPUT_IRM, 0) AS IS_IRM
                    --part histori coding diagnosa icd9
                    ,TUCT_MAX.TUCTIND_ID AS HISTORI_KODE_CODING
                    ,TUCT_MAX.TR_MR_COD_TIND_TMRCTIND_ID AS HISTORI_KODE_PELAYANAN
                    ,TUCT_MAX.TUCTIND_STATUS_UBAH AS HISTORI_KODE_STATUS_UBAH
                    ,TUCT_MAX.REF_ALASAN_RALS_KODE AS HISTORI_KODE_ALASAN_BATAL
                    ,CASE 
                            WHEN TUCT_MAX.TUCTIND_STATUS_UBAH = '1'
                                    THEN TUCT_MAX.TUCTIND_KETERANGAN
                            ELSE NULL
                            END HISTORI_KETERANGAN_UBAH
                    ,CASE 
                            WHEN TUCT_MAX.TUCTIND_STATUS_UBAH = '2'
                                    THEN TUCT_MAX.TUCTIND_KETERANGAN
                            ELSE NULL
                            END HISTORI_KETERANGAN_BATAL
                    ,TO_CHAR(TUCT_MAX.TUCTIND_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS HISTTORI_LAST_UPDATE
                    ,TUCT_MAX.TUCTIND_USERUPDATE AS HISTORI_USER_UPDATE
                    ,TUCT_MAX.REF_JNS_TIND_RJTIND_KODE AS HISTORI_KODE_JENIS_TINDAKAN
                    ,TUCT_MAX.MST_ICD9CM_MICD9CM_KODE AS HISTORI_KODE_ICD9
                    ,TUCT_MAX.MST_PRODUK_MPRO_KODE AS HISTORI_KODE_PRODUK
                    ,TUCT_MAX.TUCTIND_TIND_TAMB AS HISTORI_NAMA_PRODUK
                    ,TUCT_MAX.TUCTIND_SYSDATE AS HISTORI_TANGGAL_SISTEM
                    ,TUCT_MAX.TUCTIND_USERSYS AS HISTORI_USER_SISTEM
                    ,TUCT_MAX.TUCTIND_TGL_TIND AS HISTORI_TANGGAL_CODING
					,TMCT.TMRCTIND_DESKRIPSI_TIND AS DESKRIPSI
            FROM TRANS_MR_CODING_TIND TMCT
            LEFT JOIN MST_ICD9CM MI ON MI.ICD9CM_KODE = TMCT.MST_ICD9CM_MICD9CM_KODE
            LEFT JOIN (
                    SELECT MAX(TUCT.TUCTIND_ID) AS TUCTIND_ID
                            ,TMCT.TMRCTIND_ID
                    FROM TRANS_MR_CODING_TIND TMCT
                    LEFT JOIN TRANS_UBAH_CODING_TIND TUCT ON TUCT.TR_MR_COD_TIND_TMRCTIND_ID = TMCT.TMRCTIND_ID
                    WHERE " . $where . "
                    GROUP BY TMCT.TMRCTIND_ID
                    ) TBL_MAX_TUCT ON TBL_MAX_TUCT.TMRCTIND_ID = TMCT.TMRCTIND_ID
            LEFT JOIN TRANS_UBAH_CODING_TIND TUCT_MAX ON TUCT_MAX.TUCTIND_ID = TBL_MAX_TUCT.TUCTIND_ID
            LEFT JOIN (
                    SELECT MIN(TUCT.TUCTIND_ID) AS TUCTIND_ID
                            ,TMCT.TMRCTIND_ID
                    FROM TRANS_MR_CODING_TIND TMCT
                    LEFT JOIN TRANS_UBAH_CODING_TIND TUCT ON TUCT.TR_MR_COD_TIND_TMRCTIND_ID = TMCT.TMRCTIND_ID
                    WHERE " . $where . "
                    GROUP BY TMCT.TMRCTIND_ID
                    ) TBL_MIN_TUCT ON TBL_MIN_TUCT.TMRCTIND_ID = TMCT.TMRCTIND_ID
            LEFT JOIN TRANS_UBAH_CODING_TIND TUCT_MIN ON TUCT_MIN.TUCTIND_ID = TBL_MIN_TUCT.TUCTIND_ID
            WHERE " . $where . "
            ORDER BY TMCT.REF_JNS_TIND_RJTIND_KODE
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_histori_coding_icd9($param) {
		$where = "";
		$query = $this->db->query("
            SELECT ROW_NUMBER() OVER () AS NO
                    ,TUCT.TUCTIND_ID AS KODE_HISTORI
                    ,TUCT.TR_MR_COD_TIND_TMRCTIND_ID AS KODE_CODING
                    ,TUCT.TUCTIND_STATUS_UBAH AS KODE_STATUS_UBAH
                    ,TUCT.REF_ALASAN_RALS_KODE AS KODE_ALASAN
                    ,COALESCE(RA.RALS_NAMA, '-') AS NAMA_ALASAN

                    ,CASE 
                            WHEN TUCT.TUCTIND_STATUS_UBAH = '1'
                                    THEN COALESCE(TUCT.TUCTIND_KETERANGAN, '-')
                            ELSE '-'
                            END KETERANGAN_UBAH
                    ,CASE 
                            WHEN TUCT.TUCTIND_STATUS_UBAH = '2'
                                    THEN COALESCE(TUCT.TUCTIND_KETERANGAN, '-')
                            ELSE '-'
                            END KETERANGAN_BATAL
                    ,TO_CHAR(TUCT.TUCTIND_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE
                    ,TUCT.TUCTIND_USERUPDATE AS USER_UPDATE
                    ,TUCT.REF_JNS_TIND_RJTIND_KODE AS KODE_JENIS_TINDAKAN
                    ,RJT.RJTIND_NAMA AS NAMA_JENIS_TINDAKAN
                    ,TUCT.MST_ICD9CM_MICD9CM_KODE AS KODE_ICD9
                    ,MI.ICD9CM_KETERANGAN AS NAMA_ICD9
                    ,TUCT.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
                    ,CASE WHEN TUCT.MST_PRODUK_MPRO_KODE IS NOT NULL
                            THEN MP.MPRO_NAMA
                            ELSE COALESCE(TUCT.TUCTIND_TIND_TAMB,'-')
                            END NAMA_PRODUK 		
                    ,TO_CHAR(TUCT.TUCTIND_SYSDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_SYSTEM 
                    ,TUCT.TUCTIND_USERSYS AS USER_SYSTEM
                    ,TO_CHAR(TUCT.TUCTIND_TGL_TIND, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_CODING
            FROM TRANS_UBAH_CODING_TIND TUCT
            INNER JOIN MST_ICD9CM MI ON MI.ICD9CM_KODE = TUCT.MST_ICD9CM_MICD9CM_KODE
            LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TUCT.MST_PRODUK_MPRO_KODE
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TUCT.REF_ALASAN_RALS_KODE 
            INNER JOIN REF_JENIS_TINDAKAN RJT ON RJT.RJTIND_KODE = TUCT.REF_JNS_TIND_RJTIND_KODE
            WHERE TUCT.TR_MR_COD_TIND_TMRCTIND_ID = '" . $param['kode_coding'] . "' " . $where . "
            ORDER BY TUCT.TUCTIND_ID DESC   
        ");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function save_coding_diagnosa_icd9($data) {
		$response = array(
			'valid' => false,
			'sukses' => true,
			'msg' => '',
			'report' => array()
		);
		$this->db->trans_begin();
		$i = 0;
		while ($i < count($data) && $response['sukses'] === true) {
			$data_histori = $data[$i]['HISTORI_CODING'];

			$this->db->set('mst_produk_mpro_kode', $data[$i]['MST_PRODUK_MPRO_KODE']);
			$this->db->set('tmrctind_lastupdate', $data[$i]['TMRCTIND_LASTUPDATE'], FALSE);
			$this->db->set('tmrctind_userupdate', $data[$i]['TMRCTIND_USERUPDATE']);
			$this->db->set('ref_jns_tind_rjtind_kode', $data[$i]['REF_JNS_TIND_RJTIND_KODE']);
			$this->db->set('mst_icd9cm_micd9cm_kode', $data[$i]['MST_ICD9CM_MICD9CM_KODE']);
			$this->db->set('trans_ply_pas_tppas_id', $data[$i]['TRANS_PLY_PAS_TPPAS_ID']);
			$this->db->set('tmrctind_noreg', $data[$i]['TMRCTIND_NOREG']);
			$this->db->set('tmrctind_nomr', $data[$i]['TMRCTIND_NOMR']);
			$this->db->set('trans_kunj_tkpas_id', $data[$i]['TRANS_KUNJ_TKPAS_ID']);
			$this->db->set('tr_opclose_shift_ttockrs_id', $data[$i]['TR_OPCLOSE_SHIFT_TTOCKRS_ID']);
			$this->db->set("tmrctind_tgl", "TO_DATE('" . $data[$i]['TMRCTIND_TGL'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('tmrctind_tind_tamb', $data[$i]['TMRCTIND_TIND_TAMB']);
			if (!empty($data_histori) && $data_histori['TUCTIND_STATUS_UBAH'] == '2') {
				$this->db->set('tmrctind_isbatal', '1');
			}else{
				$this->db->set('tmrctind_isbatal', '0');
			}
			if (!empty($data[$i]['TMRCTIND_ID'])) {
				$this->db->where('tmrctind_id', $data[$i]['TMRCTIND_ID']);
				$this->db->update('trans_mr_coding_tind');
			} else {
				$this->db->set('tmrctind_isklaim', $data[$i]['TMRCTIND_ISKLAIM']);
				$this->db->set('tmrctind_is_input_irm', $data[$i]['TMRCTIND_IS_INPUT_IRM']);
				$this->db->set('tmrctind_id', "NEXTVAL('sc_trans_mr_coding_tind')", FALSE);
				$this->db->insert('trans_mr_coding_tind');
			}

			if ($this->db->affected_rows() > 0) {
				array_push($response['report'], 'Data transaksi coding ICD9 berhasil disimpan/diubah baris ke -' . $i);
				if (!empty($data_histori)) {
					$this->db->set('tr_mr_cod_tind_tmrctind_id', $data_histori['TR_MR_COD_TIND_TMRCTIND_ID']);
					$this->db->set('tuctind_status_ubah', $data_histori['TUCTIND_STATUS_UBAH']);
					$this->db->set('ref_alasan_rals_kode', $data_histori['REF_ALASAN_RALS_KODE']);
					$this->db->set('tuctind_keterangan', $data_histori['TUCTIND_KETERANGAN']);
					$this->db->set("tuctind_lastupdate", "TO_DATE('" . $data_histori['TUCTIND_LASTUPDATE'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('tuctind_userupdate', $data_histori['TUCTIND_USERUPDATE']);
					$this->db->set('ref_jns_tind_rjtind_kode', $data_histori['REF_JNS_TIND_RJTIND_KODE']);
					$this->db->set('mst_icd9cm_micd9cm_kode', $data_histori['MST_ICD9CM_MICD9CM_KODE']);
					$this->db->set('mst_produk_mpro_kode', $data_histori['MST_PRODUK_MPRO_KODE']);
					$this->db->set('tuctind_tind_tamb', $data_histori['TUCTIND_TIND_TAMB']);
					$this->db->set('tuctind_sysdate', $data_histori['TUCTIND_SYSDATE'], FALSE);
					$this->db->set('tuctind_usersys', $data_histori['TUCTIND_USERSYS']);
					$this->db->set("tuctind_tgl_tind", "TO_DATE('" . $data_histori['TUCTIND_TGL_TIND'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set("tuctind_id", "NEXTVAL('sc_trans_ubah_coding_tind')", FALSE);
					$this->db->insert('trans_ubah_coding_tind');
					if ($this->db->affected_rows() > 0) {
						array_push($response['report'], 'Data transaksi histori coding ICD9 berhasil disimpan/diubah baris ke -' . $i);
					} else {
						array_push($response['report'], 'Data transaksi histori coding ICD9 gagal disimpan/diubah baris ke -' . $i);
						$response['sukses'] = false;
						break;
					}
				} else {
					array_push($response['report'], 'Data transaksi histori coding ICD9 belum ada baris ke -' . $i);
				}
			} else {
				array_push($response['report'], 'Data transaksi coding ICD9 gagal disimpan/diubah baris ke -' . $i);
				$response['sukses'] = false;
				break;
			}
			$i++;
		}
		if ($this->db->trans_status() === TRUE && $response['sukses'] === true) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}

	public function load_master_dokter_unit_instalasi($param) {
		$tanggal_sip = "";
		$where = "";
		$where_habsen = "";

		if (!empty($param['tanggal_tindakan'])) {
			$tanggal_sip = " TO_DATE('" . $param['tanggal_tindakan'] . "', 'DD-MM-YYYY HH24:MI:SS') ";
			$where_habsen = " AND DATE_TRUNC('day', H.TR_DATE) = DATE_TRUNC('day', TO_DATE('" . $param['tanggal_tindakan'] . "', 'DD-MM-YYYY HH24:MI:SS')) ";
		} else if (!empty($param['tanggal_registrasi'])) {
			$tanggal_sip = " TO_DATE('" . $param['tanggal_registrasi'] . "', 'DD-MM-YYYY HH24:MI:SS') ";
			$where_habsen = " AND DATE_TRUNC('day', H.TR_DATE) = DATE_TRUNC('day', TO_DATE('" . $param['tanggal_registrasi'] . "', 'DD-MM-YYYY HH24:MI:SS')) ";
		} else {
			$tanggal_sip = "NOW()";
			$where_habsen = " AND DATE_TRUNC('day', H.TR_DATE) = DATE_TRUNC('day', NOW()) ";
		}

		if (!empty($param['kode_unit_instalasi'])) {
			$length_kode_unit = strlen($param['kode_unit_instalasi']);
			if ($length_kode_unit == 6) {
				$where .= " AND (MDUI.MST_INSTALASI_MINS_KODE = '" . $param['kode_unit_instalasi'] . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . substr($param['kode_unit_instalasi'], 0, 4) . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . substr($param['kode_unit_instalasi'], 0, 2) . "')";
			} else if ($length_kode_unit == 4) {
				$where .= " AND (MDUI.MST_INSTALASI_MINS_KODE = '" . $param['kode_unit_instalasi'] . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . substr($param['kode_unit_instalasi'], 0, 2) . "')";
			} else if ($length_kode_unit == 2) {
				$where .= " AND MDUI.MST_INSTALASI_MINS_KODE = '" . $param['kode_unit_instalasi'] . "'";
			}
			if ($param['is_supervisi'] == TRUE) {
				//$where .= " AND TBL_H.MPG_KODE IS NOT NULL";
			}
		}

		if ($param['is_supervisi'] == TRUE) {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE IN ('01', '02') ";
		} else {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE IN ('01', '02', '09') ";
		}

		$query = $this->db->query("
            SELECT DISTINCT (MPG.MPG_KODE) AS KODE_PEGAWAI
                    ,INITCAP(MPG.MPG_NAMA) AS NAMA_PEGAWAI
                    ,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_LENGKAP
                    ,CASE 
                            WHEN COALESCE(RFT.RFTIND_IS_DOKTER, 0) = 1
                                    AND MPG.MPG_TIPE_PEGAWAI <> 3
                                    THEN 1
                            ELSE 0
                            END IS_SIP
                    ,CASE 
                            WHEN TSD.TSD_ID IS NOT NULL
                                    THEN CASE 
                                                    WHEN DATE_TRUNC('day', " . $tanggal_sip . ") >= DATE_TRUNC('day', TSD.TSD_TGL_AWAL)
                                                            AND DATE_TRUNC('day', " . $tanggal_sip . ") <= DATE_TRUNC('day', TSD.TSD_TGL_AKHIR)
                                                            THEN 1
                                                    ELSE 0
                                                    END
                            ELSE 0
                            END IS_AKTIF_SIP
                    ,CASE 
                            WHEN COALESCE(RFT.RFTIND_IS_DOKTER, 0) = 1
                                    AND MPG.MPG_TIPE_PEGAWAI <> 3
                                    AND TSD.TSD_ID IS NOT NULL
                                    AND DATE_TRUNC('day', " . $tanggal_sip . ") >= DATE_TRUNC('day', TSD.TSD_TGL_AWAL)
                                    AND DATE_TRUNC('day', " . $tanggal_sip . ") <= DATE_TRUNC('day', TSD.TSD_TGL_AKHIR)
                                    THEN 1
                            ELSE 0
                            END IS_AMBIL
                    ,COALESCE(TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY'), '-') AS TGL_AWAL_SIP
                    ,COALESCE(TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY'), '-') AS TGL_AKHIR_SIP
                    ,TBL_MDUI.MST_INSTALASI_MINS_KODE AS KODE_UNIT_DOKTER
                    /*,CASE 
                            WHEN TBL_H.MPG_KODE IS NOT NULL
                                    THEN 1
                            ELSE 0
                            END IS_ABSEN
                    ,CASE 
                            WHEN TBL_H.MPG_KODE IS NOT NULL
                                    THEN '#000000'
                            ELSE CASE 
                                            WHEN COALESCE(RFT.RFTIND_IS_DOKTER, 0) = 1
                                                    AND MPG.MPG_TIPE_PEGAWAI <> 3
                                                    THEN '#f00'
                                            ELSE '#000000'
                                            END
                            END COLOR*/
            FROM MST_PEGAWAI MPG
            LEFT JOIN MAP_FORMASI_DKT MFD ON MFD.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
            LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = MFD.REF_FORMASI_TIND_RFTIND_KODE
            LEFT JOIN MAP_DOKTER_UNIT_INSTALASI MDUI ON MDUI.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
            LEFT JOIN (
                    SELECT TSD.TSD_ID
                            ,TSD.MST_PEGAWAI_MPG_KODE
                            ,ROW_NUMBER() OVER (
                                    PARTITION BY TSD.MST_PEGAWAI_MPG_KODE ORDER BY TSD.TSD_TGL_AKHIR DESC
                                    ) AS NO_URUT
                    FROM TRANS_SIP_DOKTER TSD
                    WHERE COALESCE(TSD.TSD_IS_AKTIF, 0) = 1
                    ORDER BY TSD.MST_PEGAWAI_MPG_KODE ASC
                            ,TSD.TSD_TGL_AKHIR DESC
                    ) TBL_TSD ON TBL_TSD.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
                    AND TBL_TSD.NO_URUT = 1
            LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.TSD_ID = TBL_TSD.TSD_ID
            LEFT JOIN (
                    SELECT MDUI.MST_PEGAWAI_MPG_KODE
                            ,STRING_AGG(MDUI.MST_INSTALASI_MINS_KODE::TEXT, ',' ORDER BY MDUI.MST_INSTALASI_MINS_KODE ASC) AS MST_INSTALASI_MINS_KODE
                    FROM MAP_DOKTER_UNIT_INSTALASI MDUI
                    WHERE COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
                    GROUP BY MDUI.MST_PEGAWAI_MPG_KODE
                    ) TBL_MDUI ON TBL_MDUI.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
            /*LEFT JOIN (
                    SELECT MPG.MPG_KODE
                            ,MPG.MPG_HANDKEY
                    FROM MST_PEGAWAI MPG
                    INNER JOIN MAP_FORMASI_DKT MFD ON MFD.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
                            AND COALESCE(MFD.MFDR_ISAKTIF, 0) = 1
                    INNER JOIN HABSEN H ON LPAD(H.EMPL_CODE, 4, '0') = MPG.MPG_HANDKEY
                    WHERE COALESCE(MPG.MPG_ISAKTIF, 0) = 1 " . $where_habsen . "
                    ) TBL_H ON TBL_H.MPG_KODE = MPG.MPG_KODE*/
            WHERE COALESCE(MPG.MPG_ISAKTIF, 0) = 1
                    AND COALESCE(MFD.MFDR_ISAKTIF, 0) = 1
                    AND COALESCE(MDUI.MDUI_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY NAMA_PEGAWAI
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_dpjp($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= "  AND TKP.TKPAS_ID = " . $this->db->escape($param['kode_kunjungan']);
		}

		if (!empty($param['kode_transaksi'])) {
			$where .= "  AND TMPDP.TMRPJPLY_ID = " . $this->db->escape($param['kode_transaksi']);
		}

		$query = $this->db->query("
			SELECT TMPDP.TMRPJPLY_ID AS KODE_TRANSAKSI
					,TMPDP.MST_PEG_MPG_KODE AS KODE_DOKTER
					,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER
					,MPG.MPG_TIPE_PEGAWAI AS TIPE_PEGAWAI
					,TMPDP.TMRPJPLY_NAMA AS NAMA_DOKTER_MANUAL_RESIDEN
					,TMPDP.REF_JNS_PJ_DKT_RJPJD_KODE AS KODE_JENIS_DOKTER_DPJP
					,COALESCE(RJPD.RJPJD_NAMA, '-') AS NAMA_JENIS_DOKTER_DPJP
					,TO_CHAR(TMPDP.TMRPJPLY_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE
					,TMPDP.TMRPJPLY_USERUPDATE AS USER_UPDATE
					,TMPDP.MST_PEG_RES_MPRES_KODE AS KODE_DOKTER_RESIDEN
					,INITCAP(COALESCE(MPR.MPRES_NAMA, TMPDP.TMRPJPLY_NAMA)) AS NAMA_DOKTER_RESDIEN
					,TMPDP.TRANS_KUNJ_TKPAS_ID AS KODE_KUNJUNGAN
					,TMPDP.TMRPJPLY_NOREG AS NOREG
					,TMPDP.TMRPJPLY_NOMR AS NORM
					,COALESCE(TMPDP.TMRPJPLY_IS_INPUT_IRM, 0) AS IS_INPUT_RM
					,COALESCE(TMPDP.TMRPJPLY_DOKTER_SK, '-') AS NAMA_DOKTER_SK
					,CASE 
						WHEN TMPDP.MST_PEG_MPG_KODE IS NOT NULL
							THEN 0
						ELSE 1
						END IS_RESIDEN
					,TO_CHAR(COALESCE(TMPDP.TMRPJPLY_TGL_MULAI, TKP.TKPAS_TGL_REG), 'DD-MM-YYYY HH24:MI:SS') AS TGL_MULAI
					,TO_CHAR(TMPDP.TMRPJPLY_TGL_SELESAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_SELESAI
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_SIP_DOKTER TSD
								WHERE COALESCE(TSD.TSD_IS_AKTIF, '0') = '1'
									AND (
										DATE_TRUNC('day', NOW()) >= DATE_TRUNC('day', TSD.TSD_TGL_AWAL)
										AND DATE_TRUNC('day', NOW()) <= DATE_TRUNC('day', TSD.TSD_TGL_AKHIR)
										)
									AND TSD.MST_PEGAWAI_MPG_KODE = TMPDP.MST_PEG_MPG_KODE
								) > 0
							THEN 1
						ELSE 0
						END IS_AKTIF_SIP
					,MPG.MST_SMF_MSMF_KODE AS KODE_SMF
					,(
						SELECT COUNT(*)
						FROM TRANS_CARA_BAYAR TCB
						INNER JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TVERIFINA_NOMR = TCB.TCBYR_NOMR
							AND TVI.TVERIFINA_NOJMN = TCB.TCBYR_NOSJP
							AND COALESCE(TVI.TVERIFINA_ISBATAL, '0') = '0'
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						) AS IS_VERIF_INACBG
				FROM TRANS_KUNJ_PASIEN TKP
				INNER JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPDP.MST_PEG_MPG_KODE
				LEFT JOIN REF_JNS_PJ_DOKTER RJPD ON RJPD.RJPJD_KODE = TMPDP.REF_JNS_PJ_DKT_RJPJD_KODE
				LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TMPDP.MST_PEG_RES_MPRES_KODE
				WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 $where
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_dpjp_history($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= "  AND TMPDP.TRANS_KUNJ_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		if (!empty($param['kode_transaksi'])) {
			$where .= "  AND TMPDP.TMRPJPLY_ID = '" . $param['kode_transaksi'] . "' ";
		}

		if (isset($param['is_pengganti'])) {
			$where .= " AND COALESCE(TUPP.TUPJPLY_IS_PENGGANTI, '0') = '" . $param['is_pengganti'] . "' ";
		}

		$query = $this->db->query("
			SELECT TBL_TUPP.*
					,CASE 
						WHEN TBL_TUPP.KODE_DOKTER_PENGGANTI IS NOT NULL
							THEN (
									SELECT LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG)
									FROM MST_PEGAWAI MPG
									WHERE MPG.MPG_KODE = TBL_TUPP.KODE_DOKTER_PENGGANTI
									)
						ELSE (
								SELECT LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG)
								FROM TRANS_MR_PJ_DOKTER_PLY TMPDP
								LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPDP.MST_PEG_MPG_KODE
								WHERE TMPDP.TMRPJPLY_ID = TBL_TUPP.KODE_TRANSAKSI
								)
						END NAMA_DOKTER_PENGGANTI
				FROM (
					SELECT TUPP.TUPJPLY_ID AS KODE_DET_TRANSAKSI
						,TUPP.TR_MR_PJ_TMRPJPLY_ID_AWAL AS KODE_TRANSAKSI
						,TUPP.MST_PEGAWAI_MPG_KODE_AWAL AS KODE_DOKTER
						,CASE 
							WHEN TUPP.MST_PEGAWAI_MPG_KODE_AWAL IS NOT NULL
								THEN LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG)
							ELSE INITCAP(TUPP.TUPJPLY_NAMA)
							END NAMA_DOKTER
						,TUPP.MST_PEG_RES_MPRES_KODE AS KODE_DOKTER_RESIDEN
						,INITCAP(MPR.MPRES_NAMA) AS NAMA_DOKTER_RESDIEN
						,TUPP.REF_JNS_PJ_DKT_RJPJD_KODE AS KODE_JENIS_DOKTER_DPJP
						,RJPD.RJPJD_NAMA AS NAMA_JENIS_DOKTER_DPJP
						,TO_CHAR(TUPP.TUPJPLY_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_UPDATE
						,TUPP.TUPJPLY_USERUPDATE AS USER_UPDATE
						,TUPP.TUPJPLY_DOKTER_SK AS NAMA_DOKTER_SK
						,TUPP.REF_ALASAN_RALS_KODE AS KODE_ASALAN
						,INITCAP(RA.RALS_NAMA) AS NAMA_ALASAN
						,INITCAP(TUPP.TUPJPLY_KET_UBAH) AS KETERANGAN
						,0 AS IS_UBAH
						,TO_CHAR(TUPP.TUPJPLY_TGL_MULAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MULAI
						,TO_CHAR(TUPP.TUPJPLY_TGL_SELESAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_SELESAI
						,COALESCE(TUPP.TUPJPLY_IS_PENGGANTI, '0') AS IS_PENGGANTI
						,LEAD(TUPP.MST_PEGAWAI_MPG_KODE_AWAL, 1) OVER (
							ORDER BY TUPP.TUPJPLY_ID ASC
							) AS KODE_DOKTER_PENGGANTI
					FROM TRANS_UBAH_PJ_PLY TUPP
					INNER JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TMRPJPLY_ID = TUPP.TR_MR_PJ_TMRPJPLY_ID_AWAL
					INNER JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TMPDP.TRANS_KUNJ_TKPAS_ID
					LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TUPP.MST_PEGAWAI_MPG_KODE_AWAL
					LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TUPP.REF_ALASAN_RALS_KODE
					LEFT JOIN REF_JNS_PJ_DOKTER RJPD ON RJPD.RJPJD_KODE = TUPP.REF_JNS_PJ_DKT_RJPJD_KODE
					LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TUPP.MST_PEG_RES_MPRES_KODE
					WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0' $where
					ORDER BY TUPP.TUPJPLY_ID ASC
					) TBL_TUPP
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_dpjp_raber($param) {
		$clause = array();
		$where = "";

		$clause[] = " TMPDPL.TMRPJPLYL_IS_BATAL = '0' ";

		if (!empty($param['kode_kunjungan'])) {
			$clause[] = " TMPDPL.TRANS_KUNJ_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		if (!empty($param['kode_transaksi'])) {
			$clause[] = " TMPDPL.TMRPJPLYL_ID = '" . $param['kode_transaksi'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT TMPDPL.TMRPJPLYL_ID AS KODE_TRANSAKSI
				,TMPDPL.TRANS_KUNJ_TKPAS_ID AS KODE_TRANS_KUNJUNGAN
				,TMPDPL.TMRPJPLYL_NOREG AS NOREG
				,TMPDPL.TMRPJPLYL_NOMR AS NORM
				,TMPDPL.MST_PEG_MPG_KODE AS KODE_PEGAWAI
				,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
				,TMPDPL.REF_JNS_PJ_DKT_RJPJD_KODE AS KODE_JENIS_PJ
				,RJPD.RJPJD_NAMA AS NAMA_JENIS_PJ
				,COALESCE(TMPDPL.TMRPJPLYL_IS_INPUT_IRM, '0') AS IS_IRM
				,TMPDPL.MST_PEG_RES_MPRES_KODE AS KODE_RESIDEN
				,MPR.MPRES_NAMA AS NAMA_RESIDEN
				,TMPDPL.TMRPJPLYL_DOKTER_SK AS NAMA_DOKTER_SK
				,TO_CHAR(TMPDPL.TMRPJPLYL_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
				,TMPDPL.TMRPJPLYL_USERUPDATE AS USER_UPDATE
				,TO_CHAR(TMPDPL.TMRPJPLYL_TGL_MULAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MULAI
				,TO_CHAR(TMPDPL.TMRPJPLYL_TGL_SELESAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_SELESAI
				,(
					SELECT COUNT(*)
					FROM TRANS_CARA_BAYAR TCB
					INNER JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TVERIFINA_NOMR = TCB.TCBYR_NOMR
						AND TVI.TVERIFINA_NOJMN = TCB.TCBYR_NOSJP
						AND COALESCE(TVI.TVERIFINA_ISBATAL, '0') = '0'
					WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TMPDPL.TRANS_KUNJ_TKPAS_ID
					) AS IS_VERIF_INACBG
			FROM TRANS_MR_PJ_DOKTER_PLY_LAIN TMPDPL
			INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPDPL.MST_PEG_MPG_KODE
			LEFT JOIN REF_JNS_PJ_DOKTER RJPD ON RJPD.RJPJD_KODE = TMPDPL.REF_JNS_PJ_DKT_RJPJD_KODE
			LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TMPDPL.MST_PEG_RES_MPRES_KODE $where
			ORDER BY TMPDPL.TMRPJPLYL_ID ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function save_dpjp($param) {
		$response = array(
			'sukses' => FALSE,
			'is_input_rm' => FALSE,
			'msg' => ''
		);

		$dpjp = !empty($param['dpjp']) ? $param['dpjp'] : array();
		$raber = !empty($param['raber']) ? $param['raber'] : array();

		$db_dpjp = $this->load_dpjp(array('kode_kunjungan' => $dpjp['kode_kunjungan']));
		$db_jns_dpjp = $this->loadRefJenisDpjp(array('is_utama' => '1'));
		$db_rsm_medis = $this->getKeadaanKeluarRsmMedis(array('kode_kunjungan' => $dpjp['kode_kunjungan']));

		$db_kunjungan = $this->db->query("SELECT TKP.TKPAS_ID, TKP.TKPAS_NOREG, TKP.TKPAS_NOMR FROM TRANS_KUNJ_PASIEN TKP WHERE TKP.TKPAS_ID = '" . $dpjp['kode_kunjungan'] . "' ")->row();
		if ($db_dpjp) {
			$db_dpjp = $db_dpjp->row();
			$response['is_input_rm'] = $db_dpjp->IS_INPUT_RM;
		}

		$this->db->trans_begin();
		// if (empty($response['is_input_rm'])) {

			if (!empty($dpjp['slct_kode_dokter_dpjp'])) {
				$tgl_mulai_dpjp = $dpjp['input_tgl_dpjp'] . ' ' . $dpjp['input_jam_dpjp'];
				$this->db->set('mst_peg_mpg_kode', $dpjp['slct_kode_dokter_dpjp']);
				foreach ($db_jns_dpjp->result() as $value) {
					$this->db->set('ref_jns_pj_dkt_rjpjd_kode', $value->KODE);
				}
				$this->db->set('tmrpjply_lastupdate', 'NOW()', FALSE);
				$this->db->set('tmrpjply_userupdate', $this->session->userdata('userid'));
				$this->db->set('mst_peg_res_mpres_kode', NULL);
				$this->db->set('tmrpjply_nama', $dpjp['slct_nama_dokter_dpjp']);
				$this->db->set('tmrpjply_tgl_mulai', "TO_DATE('" . $tgl_mulai_dpjp . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				if ($db_dpjp) {
					$this->db->where('tmrpjply_id', $db_dpjp->KODE_TRANSAKSI);
					$this->db->update('trans_mr_pj_dokter_ply');
				} else {
					$this->db->set('tmrpjply_id', "NEXTVAL('sc_trans_mr_pj_dokter_ply')", FALSE);
					$this->db->set('trans_kunj_tkpas_id', $db_kunjungan->TKPAS_ID);
					$this->db->set('tmrpjply_noreg', $db_kunjungan->TKPAS_NOREG);
					$this->db->set('tmrpjply_nomr', $db_kunjungan->TKPAS_NOMR);
					$this->db->set('tmrpjply_is_input_irm', '0');
					$this->db->set('tmrpjply_tgl_selesai', NULL);
					$this->db->insert('trans_mr_pj_dokter_ply');
				}
				if (!empty($db_dpjp)) {
					$this->db->set('tupjply_id', "NEXTVAL('sc_trans_ubah_pj_ply')", FALSE);
					$this->db->set('tupjply_tanggal', 'NOW()', FALSE);
					$this->db->set('tr_mr_pj_tmrpjply_id_awal', $db_dpjp->KODE_TRANSAKSI);
					$this->db->set('mst_pegawai_mpg_kode_awal', $db_dpjp->KODE_DOKTER);
					$this->db->set('ref_alasan_rals_kode', $dpjp['slct_kode_alasan_dpjp']);
					$this->db->set('tupjply_ket_ubah', $dpjp['input_keterangan_dpjp']);
					$this->db->set('tupjply_lastupdate', "TO_DATE('" . $db_dpjp->LAST_UPDATE . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('tupjply_userupdate', $db_dpjp->USER_UPDATE);
					$this->db->set('ref_jns_pj_dkt_rjpjd_kode', $db_dpjp->KODE_JENIS_DOKTER_DPJP);
					$this->db->set('mst_peg_res_mpres_kode', $db_dpjp->KODE_DOKTER_RESIDEN);
					$this->db->set('tupjply_nama', $db_dpjp->NAMA_DOKTER);
					$this->db->set('tupjply_dokter_sk', $db_dpjp->NAMA_DOKTER_SK);
					$this->db->set('tupjply_tgl_mulai', "TO_DATE('" . $db_dpjp->TGL_MULAI . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('tupjply_tgl_selesai', "TO_DATE('" . $tgl_mulai_dpjp . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('tupjply_is_batal', '0');
					$this->db->set('tupjply_is_pengganti', $dpjp['is_ganti_dpjp']);
					$this->db->insert('trans_ubah_pj_ply');
				}
				if($db_rsm_medis){
					$this->db->set('mst_pegawai_mpg_kode_dkt', $dpjp['slct_kode_dokter_dpjp']);
					$this->db->set('trm_nama_dokter', $dpjp['slct_nama_dokter_dpjp']);
					$this->db->set('trm_lastupdate', 'NOW()', FALSE);
					$this->db->set('trm_userupdate', $this->session->userdata('userid'));
					$this->db->where('trans_kunj_pasien_tkpas_id', $db_kunjungan->TKPAS_ID);
					$this->db->update('trans_resume_medis');
				}
			}

			if (!empty($raber['input_kode_trans_raber_dpjp'])) {
				$tgl_mulai_raber = $raber['input_tgl_raber_dpjp'] . ' ' . $raber['input_jam_raber_dpjp'];
				$kode_alasan_raber = !empty($raber['slct_kode_alasan_dpjp']) ? $raber['slct_kode_alasan_dpjp'] : '';
				$keterangan_raber = !empty($raber['input_keterangan_dpjp']) ? $raber['input_keterangan_dpjp'] : '';
				foreach ($raber['input_kode_trans_raber_dpjp'] as $row => $value) {
					$kode_jenis = $raber['slct_jenis_raber_dpjp'][$row];
					$kode_dokter = $raber['slct_kode_raber_dpjp'][$row];
					if (!empty($kode_jenis) && !empty($kode_dokter)) {
						$this->db->set('mst_peg_mpg_kode', $kode_dokter);
						$this->db->set('ref_jns_pj_dkt_rjpjd_kode', $kode_jenis);
						$this->db->set('mst_peg_res_mpres_kode', NULL);
						$this->db->set('tmrpjplyl_nama', $raber['slct_nama_raber_dpjp'][$row]);
						$this->db->set('tmrpjplyl_lastupdate', 'NOW()', FALSE);
						$this->db->set('tmrpjplyl_userupdate', $this->session->userdata('userid'));
						$this->db->set('tmrpjplyl_tgl_mulai', "TO_DATE('" . $tgl_mulai_raber . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
						if(!empty($raber['input_tgl_akhir_raber_dpjp'][$row])){
							$this->db->set('tmrpjplyl_tgl_selesai', "TO_DATE('" . $raber['input_tgl_akhir_raber_dpjp'][$row] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
						}else{
							$this->db->set('tmrpjplyl_tgl_selesai', NULL);
						}
						if (!empty($value)) {
							$this->db->where('tmrpjplyl_id', $value);
							$this->db->update('trans_mr_pj_dokter_ply_lain');
						} else {
							$this->db->set('tmrpjplyl_id', "NEXTVAL('sc_trans_mr_pj_dokter_ply_lain')", FALSE);
							$this->db->set('trans_kunj_tkpas_id', $db_kunjungan->TKPAS_ID);
							$this->db->set('tmrpjplyl_noreg', $db_kunjungan->TKPAS_NOREG);
							$this->db->set('tmrpjplyl_nomr', $db_kunjungan->TKPAS_NOMR);
							$this->db->set('tmrpjplyl_is_input_irm', '0');
							$this->db->set('tmrpjplyl_is_batal', '0');
							$this->db->insert('trans_mr_pj_dokter_ply_lain');
						}
						if (!empty($value)) {
							$db_raber = $this->load_dpjp_raber(array('kode_transaksi' => $value))->row();
							if ($db_raber->KODE_PEGAWAI != $value) {
								$this->db->set('tupjplyl_id', "NEXTVAL('sc_trans_ubah_pj_ply_lain')", FALSE);
								$this->db->set('tupjplyl_tanggal', 'NOW()', FALSE);
								$this->db->set('tr_mr_pj_tmrpjplyl_id_awal', $db_raber->KODE_TRANSAKSI);
								$this->db->set('ref_jns_pj_dkt_rjpjd_kode', $db_raber->KODE_JENIS_PJ);
								$this->db->set('tupjplyl_nama', $db_raber->NAMA_PEGAWAI);
								$this->db->set('tupjplyl_dokter_sk', $db_raber->NAMA_DOKTER_SK);
								$this->db->set('mst_pegawai_mpg_kode_awal', $db_raber->KODE_PEGAWAI);
								$this->db->set('ref_alasan_rals_kode', $kode_alasan_raber);
								$this->db->set('tupjplyl_ket_ubah', $keterangan_raber);
								$this->db->set('tupjplyl_lastupdate', "TO_DATE('" . $db_raber->TGL_UPDATE . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
								$this->db->set('tupjply_userupdate', $db_raber->USER_UPDATE);
								$this->db->set('tupjplyl_tgl_mulai', "TO_DATE('" . $db_raber->TGL_MULAI . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
								$this->db->set('tupjplyl_tgl_selesai', "TO_DATE('" . $tgl_mulai_raber . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
								$this->db->set('tupjplyl_is_batal', '0');
								$this->db->set('tupjplyl_is_pengganti', $raber['is_ganti_raber_dpjp']);
								$this->db->insert('trans_ubah_pj_ply_lain');
							}
						}
					}
				}
			}

			if (!empty($param['hapus_raber'])) {
				foreach ($param['hapus_raber'] as $value) {
					$this->db->set('tmrpjplyl_lastupdate', 'NOW()', FALSE);
					$this->db->set('tmrpjplyl_userupdate', $this->session->userdata('userid'));
					$this->db->set('tmrpjplyl_is_batal', '1');
					$this->db->where('tmrpjplyl_id', $value);
					$this->db->update('trans_mr_pj_dokter_ply_lain');
				}
			}
		// } else {
		// 	$response['msg'] = 'Data tidak dapat dirubah, sudah diverifikasi rekam medik';
		// }

		if ($this->db->trans_status() === TRUE) {
			$response['sukses'] = TRUE;
			$response['msg'] = 'Data berhasil disimpan/diubah';
			$this->db->trans_commit();
		} else {
			$response['msg'] = 'Data gagal disimpan/diubah';
			$this->db->trans_rollback();
		}
		return $response;
	}

	public function saveDpjpDefault($param) {
		$response = array(
			'sukses' => FALSE,
			'msg' => ''
		);

		$kunjungan = $this->db->query("
			SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
				,TKP.TKPAS_NOREG AS NOREG
				,TKP.TKPAS_NOMR AS NORM
				,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
				,TKP.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
				,TKP.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI 
				,LTRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
		FROM TRANS_KUNJ_PASIEN TKP
		INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
		WHERE TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' 
		")->row();

		$pegawai = $this->loadDataDokterSupervisi(array(
			'kode_pegawai' => $kunjungan->KODE_PEGAWAI,
			'kode_unit_instalasi' => $kunjungan->KODE_UNIT_INSTALASI,
			'tanggal_registrasi' => $kunjungan->TGL_REG,
		));

		if ($pegawai) {
			$pegawai = $pegawai->row();
			$this->db->set('tmrpjply_id', "NEXTVAL('sc_trans_mr_pj_dokter_ply')", FALSE);
			$this->db->set('mst_peg_mpg_kode', $kunjungan->KODE_PEGAWAI);
			$this->db->set('ref_jns_pj_dkt_rjpjd_kode', '0');
			$this->db->set('tmrpjply_lastupdate', 'NOW()', FALSE);
			$this->db->set('tmrpjply_userupdate', $this->session->userdata('userid'));
			$this->db->set('tmrpjply_nama', $kunjungan->NAMA_PEGAWAI);
			$this->db->set('trans_kunj_tkpas_id', $kunjungan->KODE_KUNJUNGAN);
			$this->db->set('tmrpjply_noreg', $kunjungan->NOREG);
			$this->db->set('tmrpjply_nomr', $kunjungan->NORM);
			$this->db->set('tmrpjply_is_input_irm', '0');
			$this->db->set('tmrpjply_tgl_mulai', 'NOW()', FALSE);
			$this->db->insert('trans_mr_pj_dokter_ply');
			if ($this->db->affected_rows()) {
				$response['sukses'] = 'Data berhasil disimpan.';
			} else {
				$response['sukses'] = 'Data gagal disimpan.';
			}
		} else {
			$response['msg'] = 'Mapping dokter tidak ditemukan, silahkan menghubungi administrator IT.';
		}

		return $response;
	}

	public function batalRaberDpjp($param) {
		$this->db->set('tmrpjplyl_lastupdate', 'NOW()', FALSE);
		$this->db->set('tmrpjplyl_userupdate', $this->session->userdata('userid'));
		$this->db->set('tmrpjplyl_is_batal', '1');
		$this->db->where('tmrpjplyl_id', $param['kode_transaksi']);
		$this->db->update('trans_mr_pj_dokter_ply_lain');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function load_general_input_tindakan($param) {
		$where = "";
		$paging = "";

		if (!empty($param['kode_bulan'])) {
			$where .= " AND TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM') = '" . $param['kode_bulan'] . "' ";
		}

		if (!empty($param['kode_tahun'])) {
			$where .= " AND TO_CHAR(TPP.TPPAS_TGL_PLY, 'YYYY') = '" . $param['kode_tahun'] . "' ";
		}

		if (!empty($param['no_page']) && !empty($param['jml_per_page'])) {
			$end_page = intval($param['no_page']) * intval($param['jml_per_page']);
			$start_page = $end_page - intval($param['jml_per_page']);
			$paging .= "  WHERE NO_URUT > " . $start_page . " AND NO_URUT <= " . $end_page . " ";
		}

		$query = $this->db->query("
            SELECT *
			FROM (
				SELECT ROW_NUMBER() OVER () AS NO_URUT
					,TBL_TPP.*
				FROM (
					SELECT
						/*PART TINDAKAN*/
						TPP.TPPAS_ID AS KODE_PELAYANAN
						,TPP.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
						,TPP.TPPAS_NOREG AS NOREG
						,TPP.TPPAS_NOMR AS NORM
						,TPP.MST_PAKET_TARIF_MPT_KODE AS KODE_PAKET_TARIF
						,TPP.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
						,MPRO.MPRO_NAMA AS NAMA_PRODUK
						,MPRO.REF_KLAS_TIND_RKTIND_KODE AS KODE_KLASIFIKASI
						,RKT.RKTIND_NAMA AS NAMA_KLASIFIKASI
						,COALESCE(TPP.TPPAS_QTY, 0) AS QTY
						,TO_CHAR(TPP.TPPAS_TGL_PLY, 'YYYYMMDDHH24MI') AS VALIDASI_TGL_PELAYANAN
						,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY') AS TGL_PELAYANAN
						,TO_CHAR(TPP.TPPAS_TGL_PLY, 'HH24:MI') AS JAM_PELAYANAN
						,COALESCE(TPP.TPPAS_IS_CITO, 0) AS IS_CITO
						,TPP.TPPAS_HARGA AS HARGA
						,TPP.TRANS_RUANG_RAWAT_TRRWT_ID AS KODE_RUANG_RAWAT
						,CASE 
							WHEN TPP.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL
								THEN COALESCE(TRR.REF_KLS_RLKS_KODE_TITIP, TRR.REF_KELAS_RKLS_KODE)
							ELSE TKP.REF_KELAS_RKLS_KODE
							END KODE_KELAS
						,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_JENIS_PELAYANAN
						,CASE 
							WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = 02
								THEN MR.MST_UNIT_INST_MINS_KD_REF
							ELSE TPP.MST_UNIT_INSTALASI_MINS_KODE
							END KODE_UNIT_INSTALASI
						,CASE 
							WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = 02
								THEN (
										SELECT MUI_TPP.MINS_NAMA
										FROM MST_UNIT_INSTALASI MUI_TPP
										WHERE MUI_TPP.MINS_KODE = MR.MST_UNIT_INST_MINS_KD_REF
										)
							ELSE MUI.MINS_NAMA
							END NAMA_UNIT_INSTALASI
						,COALESCE(MUI.MINS_MAX_BACKDATE_PLY, 0) AS KODE_MIN_MAX_BACKDATE
						,TO_CHAR((TPP.TPPAS_TGL_PLY - MUI.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS') AS TGL_MIN_BACKDATE
						,TO_CHAR((TPP.TPPAS_TGL_PLY + MUI.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS') AS TGL_MAX_BACKDATE
						,MKR.MKRWT_KODE AS KODE_KAMAR
						,COALESCE(TPP.TPPAS_STATUS_BATAL, 0) AS KODE_STATUS_BATAL
						,TPP.REF_ALASAN_RALS_KODE AS KODE_ALASAN_BATAL
						,RA.RALS_NAMA AS NAMA_ALASAN_BATAL
						,TPP.TPPAS_KET_BATAL AS KETERANGAN_BATAL
						,TO_CHAR(TPP.TPPAS_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE
						,TPP.TPPAS_USERUPDATE AS USER_UPDATE
						,TO_CHAR(TPP.TPPAS_INSERTDATE, 'DD-MM-YYYY HH24:MI:SS') AS INSERT_DATE
						,TPP.TPPAS_USERINSERT AS USER_INSERT
						,TO_CHAR(TPP.TPPAS_BATALDATE, 'DD-MM-YYYY HH24:MI:SS') AS BATAL_DATE
						,TPP.TPPAS_USERBATAL AS USER_BATAL
						,TPP.TR_OPCLOSE_SHIFT_TTOCKRS_ID AS KODE_CLOSE_SHIFT_PELAYANAN
						,COALESCE(TPP.TPPAS_IS_AUTOCHARGE, 0) AS IS_AUTO_CHARGE
						,TPP.TPPAS_KETERANGAN AS KETERANGAN_PELAYANAN
						,CASE 
							WHEN COALESCE(TPP.TPPAS_STATUS_BATAL, 0) <> 1
								THEN COALESCE(TPP.TPPAS_USERUPDATE, TPP.TPPAS_USERINSERT)
							ELSE TPP.TPPAS_USERBATAL
							END USER_ID
						/*PART UBAH JAMINAN*/
						,THUTJ.THUTJ_ID AS KODE_THUTJ_ID
						,THUTJ.TRANS_PLYPAS_TPPAS_ID AS KODE_PELAYANAN_THUTJ_ID
						,TO_CHAR(THUTJ.THUTJ_TGL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_THUTJ_ID
						,THUTJ.REF_ALASAN_RALS_KODE AS KODE_ALASAN_BATAL_THUTJ_ID
						,THUTJ.THUTJ_KET_UBAH AS KETERANGAN_UBAH_THUTJ_ID
						,THUTJ.THUTJ_NAMA_PIC AS NAMA_PIC
						,COALESCE(THUTJ.THUTJ_ISAKTIF, 0) AS IS_AKTIF_THUTJ_ID
						,TO_CHAR(THUTJ.THUTJ_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE_THUTJ_ID
						,THUTJ.THUTJ_USERUPDATE AS USER_UPDATE_THUTJ_ID
						,THUTJ.TR_OPCLOSE_SHIFT_TTOCKRS_ID AS SHIFT_THUTJ_ID
						,THUTJ.THUTJ_KET_BATAL AS KETERANGAN_BATAL_THUTJ_ID
						,THUTJ.TRANS_TAG_TTGH_ID AS KODE_TAGIHAN_THUTJ_ID
						/*PART DETAIL UBAH JAMINAN*/
						,DTHUTJ.DTHUTJ_ID AS KODE_DTHUTJ
						,DTHUTJ.TR_HIST_UB_TG_JMN_THUTJ_ID AS KODE_UBAH_JAMINAN_DTHUTJ
						,DTHUTJ.TRANS_PLYNN_PASIEN_TPPAS_ID AS KODE_PELAYANAN_DTHUTJ
						,DTHUTJ.DTHUTJ_NOREG AS NOREG_DTHUTJ
						,DTHUTJ.DTHUTJ_NOMR AS NORM_DTHUTJ
						,DTHUTJ.TRANS_CR_BYR_TCBYR_ID AS KODE_CARA_BAYAR
						,DTHUTJ.MST_PROD_MPRO_KODE AS KODE_PRODUK_DTHUTJ
						,COALESCE(DTHUTJ.DTHUTJ_TGH_JSRS, 0) AS JS_RS
						,COALESCE(DTHUTJ.DTHUTJ_TGH_JSBHP, 0) AS JS_BHP
						,COALESCE(DTHUTJ.DTHUTJ_TGH_JSALAT, 0) AS JS_ALAT
						,COALESCE(DTHUTJ.DTHUTJ_TGH_JPOPERATOR, 0) AS JP_OPERATOR
						,COALESCE(DTHUTJ.DTHUTJ_TGH_JPANESTHESI, 0) AS JP_ANESTESI
						,COALESCE(DTHUTJ.DTHUTJ_TGH_JPPARAMEDIK, 0) AS JP_PARAMEDIK
						,COALESCE((DTHUTJ.DTHUTJ_TGH_JSRS + DTHUTJ.DTHUTJ_TGH_JSBHP + DTHUTJ.DTHUTJ_TGH_JSALAT + DTHUTJ.DTHUTJ_TGH_JPOPERATOR + DTHUTJ.DTHUTJ_TGH_JPANESTHESI + DTHUTJ.DTHUTJ_TGH_JPPARAMEDIK), 0) AS TARIF_OBAT
						,COALESCE(DTHUTJ.DTHUTJ_JMN_TOTAL, 0) AS JMN_TOTAL
						,COALESCE(DTHUTJ.DTHUTJ_SJMN_TOTAL, 0) AS SJMN_TOTAL
						,COALESCE(DTHUTJ.DTHUTJ_SFAS_TOTAL, 0) AS SFAS_TOTAL
						,COALESCE(DTHUTJ.DTHUTJ_CS_JSRS, 0) AS CS_RS
						,TO_CHAR(DTHUTJ.DTHUTJ_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE_DTHUTJ
						,DTHUTJ.DTHUTJ_USERUPDATE AS USER_UPDATE_DTHUTJ
						,DTHUTJ.DTHUTJ_IS_INPUT_UBAH_JMN AS IS_INPUT_UBAH_JAMINAN
						,(
							SELECT STRING_AGG(TDP.TDP_ID::TEXT, ',' ORDER BY TDP.TDP_ID ASC)
							FROM TRANS_DIVISI_PASIEN TDP
							WHERE TDP.TRANS_PLY_PAS_TPPAS_ID = TPP.TPPAS_ID
							) AS KODE_HIST_DIVISI
						,(
							SELECT STRING_AGG(TDP.MST_DIV_PLY_MDPLY_KODE::TEXT, ',' ORDER BY TDP.TDP_ID ASC)
							FROM TRANS_DIVISI_PASIEN TDP
							WHERE TDP.TRANS_PLY_PAS_TPPAS_ID = TPP.TPPAS_ID
							) AS KODE_DIVISI
						,(
							SELECT STRING_AGG(MDP.MDPLY_NAMA::TEXT, ',' ORDER BY TDP.TDP_ID ASC)
							FROM TRANS_DIVISI_PASIEN TDP
							LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TDP.MST_DIV_PLY_MDPLY_KODE
							WHERE TDP.TRANS_PLY_PAS_TPPAS_ID = TPP.TPPAS_ID
							) AS NAMA_DIVISI
						,(
							SELECT STRING_AGG(TDP.TDP_TANGGAL_DIRUJUK::TEXT, ',' ORDER BY TDP.TDP_ID ASC)
							FROM TRANS_DIVISI_PASIEN TDP
							WHERE TDP.TRANS_PLY_PAS_TPPAS_ID = TPP.TPPAS_ID
							) AS TGL_RUJUK_DIVISI
						/*PART SET MAPPING*/
						,COALESCE(MPRO.MPRO_INPUT_MANUAL, 0) AS IS_MANUAL
						,MPRO.REF_FRM_TND_RFTIND_KD AS KODE_SET_FORMASI_PRODUK
						,MPRO.REF_JNS_TENAGAKERJA_KD AS KODE_SET_TENAGA_KERJA_PRODUK
						,CASE 
							WHEN MPRO.REF_FRM_TND_RFTIND_KD IS NOT NULL
								OR MPRO.REF_JNS_TENAGAKERJA_KD IS NOT NULL
								THEN 1
							ELSE 0
							END IS_REQUIRED
						,MPRO.MST_KEG_LOGB_MKL_KODE AS KODE_SET_KEGIATAN_LOG_PRODUK
						,MKL.MKL_NAMA AS NAMA_SET_KEGIATAN_LOG_PRODUK
						,MKL.MKL_KETERANGAN AS KET_SET_KEGIATAN_LOG_PRODUK
						/*PART CHILD ARRAY*/
						,NULL AS DATA_POSISI
						,NULL AS DATA_PELAKSANA_JASA
						,NULL AS DATA_LOGBOOK_JASA
						,NULL AS DATA_PELAKSANA_NON_JASA
						,NULL AS DATA_LOGBOOK_NON_JASA
						/*PART DIAGNOSA ICD9CM*/
						,TPP.MST_ICD9CM_MICD9CM_KODE AS KODE_ICD9CM
						,MICD9.ICD9CM_KETERANGAN AS KET_ICD9CM
						,TPP.MST_TIND_IDI_MTIDI_KODE AS KODE_IDI
						,MTI.MTIDI_NAMA_TINDAKAN AS NAMA_IDI
						,CASE 
								WHEN COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 1
									AND COALESCE(TPP.TPPAS_IS_AUTOCHARGE, 0) = 1
									THEN 0
								ELSE 1
								END IS_TAMPIL
					FROM TRANS_PELAYANAN_PASIEN TPP
					LEFT JOIN MST_ICD9CM MICD9 ON MICD9.ICD9CM_KODE = TPP.MST_ICD9CM_MICD9CM_KODE
					LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
					LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
					LEFT JOIN MST_KEGIATAN_LOGBOOK MKL ON MKL.MKL_KODE = MPRO.MST_KEG_LOGB_MKL_KODE
					LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MPRO.REF_KLAS_TIND_RKTIND_KODE
					LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
					LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
					LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
					LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TPP.MST_UNIT_INSTALASI_MINS_KODE
					LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TPP.REF_ALASAN_RALS_KODE
					LEFT JOIN TRANS_HIST_UBAH_TGH_JMN THUTJ ON THUTJ.TRANS_PLYPAS_TPPAS_ID = TPP.TPPAS_ID
						AND COALESCE(THUTJ.THUTJ_ISAKTIF, 0) = '1'
					LEFT JOIN DET_TRANS_HIST_UBAH_TGH_JMN DTHUTJ ON DTHUTJ.TR_HIST_UB_TG_JMN_THUTJ_ID = THUTJ.THUTJ_ID
						AND DTHUTJ.DTHUTJ_URUTAN = 1
					LEFT JOIN MST_TINDAKAN_IDI MTI ON MTI.MTIDI_KODE = TPP.MST_TIND_IDI_MTIDI_KODE
					WHERE MPRO.REF_KATEGORI_PLY_RKPL_KODE = '1'
						AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'
						$where	
					ORDER BY TPP.TPPAS_TGL_PLY ASC
						,TPP.TPPAS_ID ASC
					) TBL_TPP
					WHERE TBL_TPP.IS_TAMPIL = 1
				) $paging
        ");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function load_data_bulan_tindakan($param) {
		$where = "";
		$query = $this->db->query("
             SELECT TBL_BULAN.KODE_BULAN
				,TBL_BULAN.NAMA_BULAN || ' ' || TBL_BULAN.TAHUN AS NAMA_BULAN
				,TBL_BULAN.TAHUN
			FROM (
				SELECT TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM') AS KODE_BULAN
					,TO_CHAR(TPP.TPPAS_TGL_PLY, 'Month', 'nls_date_language = INDONESIAN') AS NAMA_BULAN
					,TO_CHAR(TPP.TPPAS_TGL_PLY, 'YYYY') AS TAHUN
				FROM TRANS_PELAYANAN_PASIEN TPP
				LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
				WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0
					AND MPRO.REF_KATEGORI_PLY_RKPL_KODE = '1'
					AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' " . $where . "
				GROUP BY TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM')
					,TO_CHAR(TPP.TPPAS_TGL_PLY, 'Month', 'nls_date_language = INDONESIAN')
					,TO_CHAR(TPP.TPPAS_TGL_PLY, 'YYYY')
				ORDER BY TAHUN ASC
					,KODE_BULAN ASC
					,NAMA_BULAN ASC
				) TBL_BULAN  
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function list_month_between($param = array()) {

		$query = $this->db->query("
			SELECT TO_CHAR(DT, 'MM') AS KODE_BULAN
				,TO_CHAR(DT, 'YYYY') AS TAHUN
				,TO_CHAR(DT, 'MM-YYYY') AS KODE_BULAN_TAHUN
				,TRIM(TO_CHAR(DT, 'Month')) || ' ' || TO_CHAR(DT, 'YYYY') AS NAMA_BULAN
			FROM (
				SELECT GENERATE_SERIES(
				DATE_TRUNC('month', TO_TIMESTAMP('" . $param['tgl_reg'] . "', 'DD-MM-YYYY HH24:MI:SS')),
				DATE_TRUNC('month', COALESCE((
					SELECT TRK.TREGKEL_TGLJAM_KELUAR
					FROM TRANS_REGISTRASI_KELUAR TRK
					WHERE TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'
					), NOW())),
				INTERVAL '1 month'
			)::DATE AS DT
			) TBL_MONTHS
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_general_sum_tindakan($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		if (!empty($param['kode_bulan'])) {
			$where .= " AND TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM') = '" . $param['kode_bulan'] . "' ";
		}
		if (!empty($param['kode_tahun'])) {
			$where .= " AND TO_CHAR(TPP.TPPAS_TGL_PLY, 'YYYY') = '" . $param['kode_tahun'] . "' ";
		}
		$query = $this->db->query("
			SELECT TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
				,SUM(CASE 
						WHEN COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
							THEN COALESCE(TPP.TPPAS_HARGA, 0)
						ELSE 0
						END) AS TPPAS_HARGA
				,COUNT(TPP.TRANS_KUNJ_PASIEN_TKPAS_ID) AS JUMLAH
			FROM TRANS_PELAYANAN_PASIEN TPP
			INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
			WHERE REF_KATEGORI_PLY_RKPL_KODE = '1'
				" . $where . "
			GROUP BY TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_general_pelaksana_jasa($param) {
		$clause = array();
		$where = "";

		if (!empty($param['kode_pelayanan'])) {
			$clause[] = " TPPLY.TRN_PLYNN_PSN_TPPAS_ID = '" . $param['kode_pelayanan'] . "' ";
		}

		if (!empty($param['kode_trans_pelaksana'])) {
			$clause[] = " TPPLY.TPPLY_ID = '" . $param['kode_trans_pelaksana'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
                    SELECT DISTINCT 
                        TBL_TPPLY.*
                        ,COALESCE(TDST.TDST_IS_VERIF, 0) AS IS_VERIF_SKOR
                        ,CASE 
                            WHEN TDST.TDST_ID IS NOT NULL AND IS_DOKTER = '1'
                            THEN 1
                            ELSE 0
                        END IS_BACTH
                    FROM (
                        SELECT TPPLY.TPPLY_ID AS KODE_TRANSAKSI
                            ,COALESCE(TPPLY.TPPLY_ISPERSEN, 0) AS IS_PERSEN
                            ,COALESCE(TPPLY.TPPLY_DISKON, 0) DISKON
                            ,TO_CHAR(TPPLY.TPPLY_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE
                            ,TPPLY.TPPLY_USERUPDATE AS USER_UPDATE
                            ,TPPLY.REF_FRM_TND_RFTIND_KD AS KODE_FORMASI
                            ,RFT.RFTIND_NAMA AS NAMA_FORMASI
                            ,RFT.RFTIND_IS_DOKTER AS IS_DOKTER
                            ,TPPLY.TRN_PLYNN_PSN_TPPAS_ID AS KODE_TRANSAKSI_PELAYANAN
                            ,TPPLY.MST_PEG_MPG_KODE AS KODE_DOKTER
                            ,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER
                            ,TPPLY.MAP_FOR_TIND_JASA_MFTINDJ_KODE AS KODE_MAP_TINDAKAN_JASA
                            ,TPPLY.TPPLY_ID || 
                                CASE 
                                    WHEN (
                                        SELECT COUNT(*)
                                        FROM TRANS_PELAKSANA_PLY_RESIDEN TPPR
                                        WHERE TPPR.TR_PELAKSANA_PLY_TPPLY_ID = TPPLY.TPPLY_ID
                                    ) > 0
                                    THEN ','
                                    ELSE ''
                                END || 
                                (
                                    SELECT STRING_AGG(TPPR.TPPRES_ID::TEXT, ' ORDER BY TPPR.TPPRES_ID ASC)
                                    FROM TRANS_PELAKSANA_PLY_RESIDEN TPPR
                                    LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TPPR.MST_PEG_RES_MPRES_KODE
                                    WHERE TPPR.TR_PELAKSANA_PLY_TPPLY_ID = TPPLY.TPPLY_ID
                                ) KODE_TRANS_RESIDEN
                            ,TPPLY.MST_PEG_RES_MPRES_KODE || 
                                    CASE 
                                        WHEN (
                                            SELECT COUNT(*)
                                            FROM TRANS_PELAKSANA_PLY_RESIDEN TPPR
                                            WHERE TPPR.TR_PELAKSANA_PLY_TPPLY_ID = TPPLY.TPPLY_ID
                                        ) > 0
                                        THEN ','
                                        ELSE ''
                                    END || 
                                    (
                                        SELECT STRING_AGG(COALESCE(MPR.MPRES_KODE, ' ')::TEXT, ' ORDER BY TPPR.TPPRES_ID ASC)
                                        FROM TRANS_PELAKSANA_PLY_RESIDEN TPPR
                                        LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TPPR.MST_PEG_RES_MPRES_KODE
                                        WHERE TPPR.TR_PELAKSANA_PLY_TPPLY_ID = TPPLY.TPPLY_ID
                                    ) KODE_DOKTER_RESIDEN
                            ,COALESCE(MPR.MPRES_NAMA, TPPLY.TPPLY_NAMA) || 
                                CASE 
                                    WHEN (
                                        SELECT COUNT(*)
                                        FROM TRANS_PELAKSANA_PLY_RESIDEN TPPR
                                        WHERE TPPR.TR_PELAKSANA_PLY_TPPLY_ID = TPPLY.TPPLY_ID
                                    ) > 0
                                    THEN ','
                                    ELSE ''
                                END || 
                                (
                                    SELECT STRING_AGG(COALESCE(MPR.MPRES_NAMA, TPPR.TPPRES_NAMA)::TEXT, ' ORDER BY TPPR.TPPRES_ID ASC)
                                    FROM TRANS_PELAKSANA_PLY_RESIDEN TPPR
                                    LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TPPR.MST_PEG_RES_MPRES_KODE
                                    WHERE TPPR.TR_PELAKSANA_PLY_TPPLY_ID = TPPLY.TPPLY_ID
                                ) NAMA_DOKTER_RESIDEN
                            ,INITCAP(TPPLY.TPPLY_NAMA) AS NAMA_DOKTER_RESIDEN_MANUAL
                            ,TPPLY.MST_PEG_MPG_KODE_LAIN AS KODE_DOKTER_LAIN
                            ,LTRIM(MPGL.MPG_GELAR_DEPAN || ' ' || INITCAP(MPGL.MPG_NAMA) || ' ' || MPGL.MPG_GELAR_BELAKANG) AS NAMA_DOKTER_LAIN
                            ,COALESCE(RFT.RFTIND_IS_SUPERVISI_DOKTER, 0) AS STATUS_SUPERVISI
                            ,COALESCE(TPPLY.TPPLY_STATUS_SUPERVISI, 0) AS KODE_IS_SUPERVISI
                            ,COALESCE(TPPLY.TPPLY_STATUS_VERIF_BERKAS, 0) AS KODE_IS_VERIF_BERKAS
                            ,TPPLY.MST_PEG_MPG_KODE_SUPERVISI AS KODE_DOKTER_SUPERVISI
                            ,LTRIM(MPGS.MPG_GELAR_DEPAN || ' ' || INITCAP(MPGS.MPG_NAMA) || ' ' || MPGS.MPG_GELAR_BELAKANG) AS NAMA_DOKTER_SUPERVISI
                            ,TO_CHAR(TPPLY.TPPLY_TGL_SUPERVISI, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_SUPERVISI
                            ,TPPLY.TPPLY_USER_SUPERVISI AS USER_SUPERVISI
                            ,MPGS.MPG_TIPE_PEGAWAI AS KODE_TIPE_PEGAWAI_SUPERVISI
                            ,TPPLY.REF_JNS_SUPERVISI_RJSV_KODE AS KODE_JENIS_SUPERVISI
                            ,RJS.RJSV_NAMA AS NAMA_JENIS_SUPERVISI
                            ,TPPLY.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI
                            ,MDP.MDPLY_NAMA AS NAMA_DIVISI
                            ,TPPLY.TRANS_DIV_PASIEN_TDP_ID AS KODE_TRANS_DIVISI
                            ,COALESCE(TPPLY.TPPLY_URUTAN_PELAKSANA,0) AS TPPLY_URUTAN_PELAKSANA
                        FROM TRANS_PELAKSANA_PLY TPPLY
                        LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = TPPLY.REF_FRM_TND_RFTIND_KD
                        LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
                        LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TPPLY.MST_PEG_RES_MPRES_KODE
                        LEFT JOIN MST_PEGAWAI MPGL ON MPGL.MPG_KODE = TPPLY.MST_PEG_MPG_KODE_LAIN
                        LEFT JOIN MST_PEGAWAI MPGS ON MPGS.MPG_KODE = TPPLY.MST_PEG_MPG_KODE_SUPERVISI
                        LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TPPLY.TRN_PLYNN_PSN_TPPAS_ID
                        LEFT JOIN REF_JENIS_SUPERVISI RJS ON RJS.RJSV_KODE = TPPLY.REF_JNS_SUPERVISI_RJSV_KODE
                        LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TPPLY.MST_DIV_PLY_MDPLY_KODE
                        $where
                        -- ORDER BY TPPLY.TPPLY_ID ASC
                    ) TBL_TPPLY
                    LEFT JOIN TRANS_DETAIL_SKOR_TINDAKAN TDST ON TDST.TRN_PLYNN_PSN_TPPAS_ID = TBL_TPPLY.KODE_TRANSAKSI_PELAYANAN
                    AND TDST.TDST_IS_BATAL = '0'
                    AND TDST.MST_PEGAWAI_MPG_KODE = CASE 
                        WHEN TBL_TPPLY.KODE_IS_SUPERVISI = '1'
                            AND TBL_TPPLY.KODE_DOKTER_SUPERVISI IS NOT NULL
                            AND TBL_TPPLY.KODE_TIPE_PEGAWAI_SUPERVISI <> '3'
                        THEN TBL_TPPLY.KODE_DOKTER_SUPERVISI
                        ELSE TBL_TPPLY.KODE_DOKTER
                    END
                    ORDER BY (CASE 
						WHEN TBL_TPPLY.TPPLY_URUTAN_PELAKSANA = 0 THEN TO_NUMBER(TBL_TPPLY.KODE_TRANSAKSI) 
						ELSE TBL_TPPLY.TPPLY_URUTAN_PELAKSANA 
					END) ASC
                ");

		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function load_general_back_date_pelayanan($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		$query = $this->db->query("
			SELECT TRR.TRRWT_ID AS KODE_RUANG_RAWAT
				,TRR.MST_RUANG_MSR_KODE AS KODE_RUANG
				,MR.MSR_NAMA AS NAMA_RUANG
				,MUI.MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
				,TRR.MST_KMR_RWT_MKRWT_KODE AS KODE_KAMAR
				,COALESCE(TRR.TRRWT_ISTITIP, 0) AS IS_TITIP
				,CASE 
					WHEN COALESCE(TRR.TRRWT_ISTITIP, 0) = '1'
						THEN TRR.REF_KLS_RLKS_KODE_TITIP
					ELSE COALESCE(TRR.REF_KLS_RLKS_KODE_TITIP, TRR.REF_KELAS_RKLS_KODE)
					END KODE_KELAS
				,CASE 
					WHEN COALESCE(TRR.TRRWT_ISTITIP, 0) = '1'
						THEN RKT.RKLS_NAMA
					ELSE COALESCE(RKT.RKLS_NAMA, RK.RKLS_NAMA)
					END NAMA_KELAS
				,COALESCE(MUI.MINS_MAX_BACKDATE_PLY, 0) AS KODE_MIN_MAX_BACKDATE
				,TO_CHAR((NOW() - MUI.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS') AS TGL_MIN_BACKDATE
				,TO_CHAR((NOW() + MUI.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS') AS TGL_MAX_BACKDATE
			FROM TRANS_RUANG_RAWAT TRR
			LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			LEFT JOIN REF_KELAS RKT ON RKT.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
			LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MR.MST_UNIT_INST_MINS_KD_REF
			WHERE COALESCE(TRR.TRRWT_ISBATAL, 0) = 0
				AND TO_DATE('" . $param['tanggal_tindakan'] . "', 'DD-MM-YYYY HH24:MI:SS') >= TRRWT_TGL_MASUK
				AND TO_DATE('" . $param['tanggal_tindakan'] . "', 'DD-MM-YYYY HH24:MI:SS') <= COALESCE(TRRWT_TGL_KELUAR, NOW()) $where
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_general_produk_tindakan_pelayanan($param) {
		$where = "";
		$kode_unit = array();
		$tgl_berlaku = !empty($param['tanggal_tindakan']) ? $param['tanggal_tindakan'] : date('d-m-Y');

		if (!empty($param['nama_produk'])) {
			$where .= " AND (LOWER(MP.MPRO_NAMA) LIKE LOWER('%" . str_replace("'", "''", $param['nama_produk']) . "%') ";
			$where .= " OR MP.MPRO_KODE LIKE '%". str_replace("'", "''", $param['nama_produk']) ."%') ";
		}
		if (!empty($param['kode_icd9'])) {
			$where .= " AND MPI9.MST_ICD9CM_MICD9CM_KODE = '" . $param['kode_icd9'] . "' ";
		}
		if (!empty($param['is_all'])) {
			$where .= " AND MPI.MPIN_MINS_KODE LIKE '" . substr($param['kode_unit_instalasi'], 0, 2) . "%'";
		} else if (!empty($param['kode_unit_instalasi'])) {
			if (isset($param['include_produk_operasi'])) {
				array_push($kode_unit, MSR_KODE_IBS);
			}
			array_push($kode_unit, substr($param['kode_unit_instalasi'], 0, 2), substr($param['kode_unit_instalasi'], 0, 4), $param ['kode_unit_instalasi']);
			$where .= " AND MPI.MPIN_MINS_KODE IN ('" . implode("','", $kode_unit) . "')";

			$data_result_fungsi_ruang = $this->load_fungsi_master_ruang(array('kode_unit_instalasi' => $param['kode_unit_instalasi']));
			if ($data_result_fungsi_ruang) {
				$data_fungsi_ruang = $data_result_fungsi_ruang->row();
				if ($data_fungsi_ruang->KODE_FUNGSI_RUANG == '4') {
					$where .= " AND MP.MPRO_TIPE_TIND IN ('" . implode("','", $this->kode_tipe_produk_operasi) . "') ";
				}
			}
		}

		$default_kategori_ply = array('1');
		if(!empty($param['kategori_ply'])) {
			$kategori_ply = is_array($param['kategori_ply'])? $param['kategori_ply']: array($param['kategori_ply']);
			$default_kategori_ply = array_unique(array_merge($default_kategori_ply, $kategori_ply));

		}

		$str_kategori_ply = "'" . implode("', '", $default_kategori_ply) . "'";
		$where .= " AND MP.REF_KATEGORI_PLY_RKPL_KODE IN($str_kategori_ply)";

		if (!empty($param['exclude_visit']) AND $param['exclude_visit'] == '1') {
			$where .= " AND NOT MP.MPRO_TIPE_TIND = 3";
		}

		$query = $this->db->query("
			SELECT DISTINCT MPRO_KODE AS KODE_PRODUK
					,MPRO_NAMA AS NAMA_PRODUK
					,REF_KLAS_TIND_RKTIND_KODE AS KODE_KLASIFIKASI
					,RKTIND_NAMA AS NAMA_KLASIFIKASI
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM MAP_PRODUK_TINDAKAN_IDI MPTI
								WHERE COALESCE(MPTI.MPTIDI_ISAKTIF, '0') = '1'
									AND MPTI.MST_PRODUK_MPRO_KODE = TBL_MP.MPRO_KODE
								) = 1
							THEN (
									SELECT MPTI.MST_TIND_IDI_MTIDI_KODE
									FROM MAP_PRODUK_TINDAKAN_IDI MPTI
									WHERE COALESCE(MPTI.MPTIDI_ISAKTIF, '0') = '1'
										AND MPTI.MST_PRODUK_MPRO_KODE = TBL_MP.MPRO_KODE
									)
						ELSE ''
						END KODE_IDI_DEFAULT
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM MAP_PRODUK_TINDAKAN_IDI MPTI
								WHERE COALESCE(MPTI.MPTIDI_ISAKTIF, '0') = '1'
									AND MPTI.MST_PRODUK_MPRO_KODE = TBL_MP.MPRO_KODE
								) = 1
							THEN (
									SELECT MTI.MTIDI_NAMA_TINDAKAN
									FROM MAP_PRODUK_TINDAKAN_IDI MPTI
									INNER JOIN MST_TINDAKAN_IDI MTI ON MTI.MTIDI_KODE = MPTI.MST_TIND_IDI_MTIDI_KODE
									WHERE COALESCE(MPTI.MPTIDI_ISAKTIF, '0') = '1'
										AND MPTI.MST_PRODUK_MPRO_KODE = TBL_MP.MPRO_KODE
									)
						ELSE ''
						END NAMA_IDI_DEFAULT
				FROM (
					SELECT MP.MPRO_KODE
						,MP.MPRO_NAMA
						,MP.REF_KLAS_TIND_RKTIND_KODE
						,RKT.RKTIND_NAMA
						,MPI.MPIN_MINS_KODE
					FROM MST_PRODUK MP
					INNER JOIN MAP_PRODUK_INSTALASI MPI ON MPI.MPIN_MPRO_KODE = MP.MPRO_PARENT
						AND COALESCE(MPI.MPIN_ISAKTIF, '0') = '1'
					LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MP.REF_KLAS_TIND_RKTIND_KODE
						AND COALESCE(RKT.RKTIND_ISAKTIF, 0) = '1'
					LEFT JOIN MAP_PRODUK_ICD_9CM MPI9 ON MPI9.MST_PRODUK_MPRO_KODE = MP.MPRO_KODE
						AND COALESCE(MPI9.MPI9CM_ISAKTIF, 0) = 1
						AND (
							TO_DATE('$tgl_berlaku', 'DD-MM-YYYY') >= DATE_TRUNC('day', MPI9CM_TGL_AWAL)
							AND TO_DATE('$tgl_berlaku', 'DD-MM-YYYY') <= DATE_TRUNC('day', MPI9CM_TGL_AKHIR)
							)
					WHERE COALESCE(MP.MPRO_ISAKTIF, 0) = '1'
						AND COALESCE(MP.MPRO_ISGROUP, 0) <> '1'
						$where

					UNION

					SELECT MP.MPRO_KODE
						,MPRO_NAMA
						,MP.REF_KLAS_TIND_RKTIND_KODE
						,RKT.RKTIND_NAMA
						,MPI.MPIN_MINS_KODE
					FROM MST_PRODUK MP
					INNER JOIN MAP_PRODUK_INSTALASI MPI ON MPI.MPIN_MPRO_KODE = MP.MPRO_KODE
						AND COALESCE(MPI.MPIN_ISAKTIF, '0') = '1'
					LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MP.REF_KLAS_TIND_RKTIND_KODE
						AND COALESCE(RKT.RKTIND_ISAKTIF, 0) = '1'
					LEFT JOIN MAP_PRODUK_ICD_9CM MPI9 ON MPI9.MST_PRODUK_MPRO_KODE = MP.MPRO_KODE
						AND COALESCE(MPI9.MPI9CM_ISAKTIF, '0') = '1'
						AND (
							TO_DATE('$tgl_berlaku', 'DD-MM-YYYY') >= DATE_TRUNC('day', MPI9CM_TGL_AWAL)
							AND TO_DATE('$tgl_berlaku', 'DD-MM-YYYY') <= DATE_TRUNC('day', MPI9CM_TGL_AKHIR)
							)
					WHERE COALESCE(MP.MPRO_ISAKTIF, 0) = '1'
						AND COALESCE(MP.MPRO_ISGROUP, '0') <> '1'
						$where
					) TBL_MP
				ORDER BY MPRO_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function load_general_mapping_by_produk($param) {
		$where = "";
		if (!empty($param['kode_produk'])) {
			$where .= " AND MPRO.MPRO_KODE  = '" . $param['kode_produk'] . "' ";
		}
		$query = $this->db->query("
            SELECT MPRO.MPRO_KODE AS KODE_PRODUK
                    ,MPRO.MPRO_NAMA AS NAMA_PRODUK
                    ,COALESCE(MPRO.MPRO_INPUT_MANUAL, 0) AS INPUT_MANUAL
                    ,MPRO.REF_FRM_TND_RFTIND_KD AS KODE_MAP_FORMASI
                    ,MPRO.REF_JNS_TENAGAKERJA_KD AS KODE_MAP_TENAGA_KERJA
                    ,MPRO.MST_KEG_LOGB_MKL_KODE AS KODE_MAP_KEGIATAN
                    ,MKL.MKL_NAMA AS NAMA_KEGIATAN
                    ,MKL.MKL_KETERANGAN AS KETERANGAN_KEGIATAN
                    ,MPRO.REF_KLAS_TIND_RKTIND_KODE AS KODE_KLASIFIKASI
                    ,RKT.RKTIND_NAMA AS NAMA_KLASIFIKASI
            FROM MST_PRODUK MPRO
            LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MPRO.REF_KLAS_TIND_RKTIND_KODE
            LEFT JOIN MST_KEGIATAN_LOGBOOK MKL ON MKL.MKL_KODE = MPRO.MST_KEG_LOGB_MKL_KODE
            WHERE COALESCE(MPRO.MPRO_ISAKTIF, 0) = 1 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_general_mapping_formasi($param) {
		$where = "";
		if (!empty($param['kode_formasi'])) {
			$array_kode_formasi = explode('|', $param['kode_formasi']);
			$where .= " AND RFT.RFTIND_KODE IN ('" . implode("','", $array_kode_formasi) . "') ";
		}
		if (isset($param['is_pelayanan'])) {
			$where .= " AND RFT.RFTIND_IS_PLY = '" . $param['is_pelayanan'] . "' ";
		}
		$query = $this->db->query("
            SELECT RFT.RFTIND_KODE AS KODE_FORMASI
                    ,RFT.RFTIND_NAMA AS NAMA_FORMASI
                    ,COALESCE(RFT.RFTIND_IS_DOKTER, 0) AS IS_DOKTER
                    ,COALESCE(RFT.RFTIND_IS_RESIDEN, 0) AS IS_RESIDEN
                    ,RFT.REF_JNS_TNGKRJ_RJKTK_KODE AS KODE_TENAGA_KERJA
                    ,RFT.RFTIND_IS_PLY AS IS_PLY
                    ,COALESCE(RFT.RFTIND_IS_SUPERVISI_DOKTER, 0) AS IS_SUPERVISI
            FROM REF_FORMASI_TINDAKAN RFT
            WHERE COALESCE(RFT.RFTIND_ISAKTIF, 0) = '1' " . $where . "
            ORDER BY RFT.RFTIND_NAMA     
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_general_exsist_general($param) {
            $where = "";
            $query = $this->db->query("
                SELECT TPPAS_ID
                FROM TRANS_PELAYANAN_PASIEN
                WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = " . $param['kode_kunjungan'] . "
                AND MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "'
                AND TPPAS_TGL_PLY = TO_DATE('" . $param['tanggal_tindakan'] . "', 'DD-MM-YYYY HH24:MI:SS')
                AND TPPAS_STATUS_BATAL = '0'
                $where
            ");
            if ($query->num_rows() > 0) {
                return $query;
            } else {
                return FALSE;
            }
	}

	public function getLocCodeUnitInstalasi($kode_instalasi) {
		$where = "";

		$query = $this->db->query("
			SELECT MUI.MINS_LOC_KODE AS LOC_CODE
				,MUI.MINS_LOC_KODE_DEFAULT AS LOC_CODE_DEFAULT
			FROM MST_UNIT_INSTALASI MUI
			WHERE MUI.MINS_KODE = '$kode_instalasi'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getMapPelaksanaDokter($param = array()) {
		$where = "";
		$presensi = "";
		$loc_code = '';

		$db_loc = $this->getLocCodeUnitInstalasi($param['kode_unit_instalasi']);
		if ($db_loc) {
			$loc_code = str_replace("|", "','", $db_loc->row()->LOC_CODE);
		}

		if (!empty($param['kode_formasi'])) {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE = '" . $param['kode_formasi'] . "'";
			if (in_array($param['kode_formasi'], array(RFTIND_KODE_OPERATOR, RFTIND_KODE_ANESTESI))) {
				if (!empty($param['kode_map_tenaga_kerja'])) {
					$where .= " AND TK.REF_JNS_TNGKRJ_RJKTK_KODE IN ('" . implode("','", explode('|', $param['kode_map_tenaga_kerja'])) . "') ";
				} else if (!empty($param['kode_tenaga_kerja'])) {
					$where .= " AND  TK.REF_JNS_TNGKRJ_RJKTK_KODE IN ('" . implode("','", explode('|', $param['kode_tenaga_kerja'])) . "') ";
				}
			}
		}
		if (!empty($param['kode_unit_instalasi'])) {
			if (substr($param['kode_unit_instalasi'], 0, 2) !== JNS_PLY_JALAN) {
				$presensi .= " AND (TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS') BETWEEN (TVK.TVK_TANGGAL_DATANG - INTERVAL '2' HOUR) AND (TVK.TVK_TANGGAL_DATANG + INTERVAL '10' HOUR))";
			}
			if (strlen($param['kode_unit_instalasi']) === 2 || substr($param['kode_unit_instalasi'], 0, 2) !== JNS_PLY_JALAN) {
				$where .= " AND MDUI.MST_INSTALASI_MINS_KODE LIKE '" . substr($param['kode_unit_instalasi'], 0, 2) . "%' ";
			} else {
				$where .= " AND (MDUI.MST_INSTALASI_MINS_KODE = '" . substr($param['kode_unit_instalasi'], 0, 2) . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . substr($param['kode_unit_instalasi'], 0, 4) . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . $param['kode_unit_instalasi'] . "' ) ";
			}
		}
		if (!empty($param['nama_pegawai'])) {
			$where .= " AND LOWER(MPG_NAMA) LIKE LOWER('%" . $param['nama_pegawai'] . "%') ";
		}
		if (!empty($param['kode_pegawai'])) {
			$where .= " AND MFD.MST_PEGAWAI_MPG_KODE = '" . $param['kode_pegawai'] . "' ";
		}

		$query = $this->db->query("
			SELECT TBL_MFD.*
				,CASE 
					WHEN TBL_MFD.TGL_PRESENSI IS NOT NULL
						THEN 1
					ELSE 0
					END IS_ABSEN
				,CASE 
					WHEN TBL_MFD.TGL_PRESENSI_OPERASI IS NOT NULL
						THEN 1
					ELSE 0
					END IS_ABSEN_OPERASI
				,CASE 
					WHEN TBL_MFD.IS_SIP = 1
						THEN CASE 
								WHEN TBL_MFD.TGL_PRESENSI IS NOT NULL
									THEN CASE 
											WHEN TBL_MFD.TGL_PRESENSI_OPERASI IS NOT NULL 
												AND TBL_MFD.IS_MESIN_OPERASI = 0
												THEN CASE 
														WHEN TBL_MFD.TGL_PRESENSI > TBL_MFD.TGL_PRESENSI_OPERASI
															AND (
																TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TBL_MFD.TGL_PRESENSI_OPERASI
																	AND TBL_MFD.TGL_PRESENSI
																)
															THEN '#FF800D'
														WHEN TBL_MFD.TGL_PRESENSI < TBL_MFD.TGL_PRESENSI_OPERASI
															AND (
																TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TBL_MFD.TGL_PRESENSI
																	AND TBL_MFD.TGL_PRESENSI_OPERASI
																)
															THEN '#FF800D'
														ELSE '#000000'
														END
											ELSE '#000000'
											END
								ELSE '#f00'
								END
					ELSE '#000000'
					END COLOR
				,CASE 
					WHEN TBL_MFD.IS_SIP = 1
						THEN CASE 
								WHEN TBL_MFD.TSD_ID_MAX IS NULL
									THEN 'SIP dokter belum disetting, silahkan menghubungi SDM.'
								WHEN TBL_MFD.TSD_ID_MAX IS NOT NULL
									AND TBL_MFD.TGL_AWAL_SIP IS NULL
									THEN 'SIP dokter sudah habis (' || TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY') || ' s/d ' || TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY') || '), silahkan menghubungi SDM.'
								WHEN TBL_MFD.TGL_PRESENSI IS NULL
									THEN 'Dokter belum melakukan presensi.'
								WHEN TBL_MFD.TGL_PRESENSI_OPERASI IS NOT NULL
									AND TBL_MFD.IS_MESIN_OPERASI = 0
									THEN CASE 
											WHEN TBL_MFD.TGL_PRESENSI > TBL_MFD.TGL_PRESENSI_OPERASI
												AND (
													TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TBL_MFD.TGL_PRESENSI_OPERASI
														AND TBL_MFD.TGL_PRESENSI
													)
												THEN 'Dokter tidak bisa dimasukkan sebagai pelaksana, sudah melakukan presensi di ruang operasi.'
											WHEN TBL_MFD.TGL_PRESENSI < TBL_MFD.TGL_PRESENSI_OPERASI
												AND (
													TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TBL_MFD.TGL_PRESENSI
														AND TBL_MFD.TGL_PRESENSI_OPERASI
													)
												THEN 'Dokter tidak bisa dimasukkan sebagai pelaksana, sudah melakukan presensi di ruang operasi.'
											END
								END
					END MSG
			FROM (
				SELECT DISTINCT MPG.MPG_KODE AS KODE_PEGAWAI
					,MPG.MPG_NAMA AS NAMA_PEGAWAI
					,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_LENGKAP
					,MPG.MPG_TIPE_PEGAWAI AS TIPE_PEGAWAI
					,MPG.MST_SMF_MSMF_KODE AS KODE_SMF
					,MS.MST_SMF_MSMF_KODE_LAIN AS KODE_SMF_LAIN
					,CASE 
						WHEN COALESCE(RFT.RFTIND_IS_DOKTER, '0') = '1'
							AND COALESCE(RFT.RFTIND_IS_RESIDEN, '0') = '0'
							THEN 1
						ELSE 0
						END IS_SIP
					,CASE 
						WHEN TSD.TSD_ID IS NOT NULL
							THEN 1
						ELSE 0
						END IS_AKTIF_SIP
					,TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_AWAL_SIP
					,TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_AKHIR_SIP
					,(
						SELECT MAX(TSD.TSD_ID)
						FROM TRANS_SIP_DOKTER TSD
						WHERE TSD.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
						) AS TSD_ID_MAX
					,(
						SELECT STRING_AGG(MDUI.MST_INSTALASI_MINS_KODE::TEXT, ',' ORDER BY MDUI.MST_INSTALASI_MINS_KODE)
						FROM MAP_DOKTER_UNIT_INSTALASI MDUI
						WHERE MDUI.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
							AND COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
						) AS KODE_UNIT_DOKTER
					,(
						SELECT MIN(TVK.TVK_TANGGAL_DATANG)
						FROM TRANS_VALIDASI_KEDATANGAN TVK
						WHERE TVK.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
							AND COALESCE(TVK.TVK_STATUS_VALIDASI, '0') = '1'
							AND TVK.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['kode_unit_instalasi'] . "'
							AND DATE_TRUNC('day', TVK.TVK_TANGGAL_DATANG) = DATE_TRUNC('day', TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS'))
								$presensi
						) AS TGL_PRESENSI
					,(
						SELECT MIN(TVK.TVK_TANGGAL_DATANG)
						FROM TRANS_VALIDASI_KEDATANGAN TVK
						WHERE TVK.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
							AND COALESCE(TVK.TVK_STATUS_VALIDASI, '0') = '1'
							AND TVK.MST_UNIT_INSTALASI_MINS_KODE LIKE '04%'
							AND DATE_TRUNC('day', TVK.TVK_TANGGAL_DATANG) = DATE_TRUNC('day', TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS'))
							AND TVK.TVK_TANGGAL_DATANG <= TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS')
						) AS TGL_PRESENSI_OPERASI
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM REF_MESIN_PRESENSI RMP
								WHERE COALESCE(RMP.RMPRE_ISAKTIF, '0') = '1'
									AND RMP.RMPRE_STATUS_MESIN = '2'
									AND RMP.RMPRE_LOC_CODE IN ('$loc_code')
								) > 0
							THEN 1
						ELSE 0
						END IS_MESIN_OPERASI	
				FROM MAP_FORMASI_DKT MFD
				INNER JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = MFD.REF_FORMASI_TIND_RFTIND_KODE
				INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
				LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MPG.MST_SMF_MSMF_KODE
				LEFT JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
					AND TK.TKTK_ISAKTIF = '1'
				LEFT JOIN MAP_DOKTER_UNIT_INSTALASI MDUI ON MDUI.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
					AND COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
				LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
					AND (
						DATE_TRUNC('day', TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS')) >= DATE_TRUNC('day', TSD.TSD_TGL_AWAL)
						AND DATE_TRUNC('day', TO_DATE('" . $param['tgl_berlaku'] . "', 'DD-MM-YYYY HH24:MI:SS')) <= DATE_TRUNC('day', TSD.TSD_TGL_AKHIR)
						)
				WHERE COALESCE(MFD.MFDR_ISAKTIF, '0') = '1'
					AND COALESCE(MPG.MPG_ISAKTIF, '0') = '1'
					AND COALESCE(MPG.MPG_IS_MENINGGAL, '0') = '0'
					$where
				) TBL_MFD
			LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.TSD_ID = TBL_MFD.TSD_ID_MAX
			ORDER BY TBL_MFD.NAMA_PEGAWAI ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_general_mapping_pelaksana_dokter($param) {
		$where = "";
		$absen = "";
		$where_dokter = "";

		$is_presensi = isset($param['is_presensi']) ? $param['is_presensi'] : '1';
		$tgl_berlaku = !empty($param['tanggal_tindakan']) ? $param['tanggal_tindakan'] : (!empty($param['tanggal_registrasi']) ? $param['tanggal_registrasi'] : date('d-m-Y H:i:s'));
		$kode_formasi = isset($param['kode_formasi']) ? $param['kode_formasi'] : '';
		$kode_instalasi = isset($param['kode_unit_instalasi']) ? $param['kode_unit_instalasi'] : '';
		$sumber = isset($param['sumber']) ? $param['sumber'] : '';
		$idKunj = isset($param['kode_kunjungan']) ? $param['kode_kunjungan'] : '';

		// tabel trans_validasi_kedatangan tidak ada di dev — skip query validasi kedatangan
		$arrVal = array();

		$arrCek = $this->cekMapCaraBayar($tgl_berlaku, $idKunj, $kode_instalasi);
		$arrPeg = $arrCek['arrPeg'];
		$caraBayar = $arrCek['caraBayar'];
		$arrCaraBayar = $arrCek['arrCaraBayar'];

		if (!empty($kode_formasi)) {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE = '$kode_formasi' ";
		} else {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE IN ('01', '02', '09') ";
		}
		if (!empty($kode_formasi) && in_array($kode_formasi, $this->global_check_is_pegawai_pelaksana)) {
			if (!empty($param['kode_map_tenaga_kerja'])) {
				$where .= " AND TK.REF_JNS_TNGKRJ_RJKTK_KODE IN ('" . implode("','", explode('|', $param['kode_map_tenaga_kerja'])) . "') ";
			} else if (!empty($param['kode_tenaga_kerja'])) {
				$where .= " AND  TK.REF_JNS_TNGKRJ_RJKTK_KODE IN ('" . implode("','", explode('|', $param['kode_tenaga_kerja'])) . "') ";
			}
		}
		if (!empty($param['keyword_nama_pegawai'])) {
			$where .= " AND LOWER(MPG_NAMA) LIKE LOWER('%" . $param['keyword_nama_pegawai'] . "%') ";
		}
		if (!empty($param['kode_pegawai'])) {
			$where .= " AND MPG_KODE = '" . $param['kode_pegawai'] . "' ";
		}
		if (!empty($kode_instalasi) && substr($kode_instalasi, 0, 2) === JNS_PLY_JALAN && !empty($param['level_unit'])) {
			$where .= " AND MUI.MINS_LEVEL = '" . $param['level_unit'] . "' ";
		}
		if (!empty($kode_instalasi) && substr($kode_instalasi, 0, 2) === JNS_PLY_JALAN) {
			$where_dokter .= " AND (MDUI.MST_INSTALASI_MINS_KODE = '" . substr($kode_instalasi, 0, 2) . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . substr($kode_instalasi, 0, 4) . "' OR MDUI.MST_INSTALASI_MINS_KODE = '" . $kode_instalasi . "' ) ";
		} else if (!empty($kode_instalasi)) {
			$where_dokter .= " AND MDUI.MST_INSTALASI_MINS_KODE LIKE '" . substr($kode_instalasi, 0, 2) . "%' ";
		}

		$where .= $where_dokter;

		$sql = "SELECT 
                        TBL_MPG.MPG_KODE AS KODE_PEGAWAI
                        ,TBL_MPG.MPG_NAMA AS NAMA_PEGAWAI
                        ,TBL_MPG.MPG_NAMA_LENGKAP AS NAMA_PEGAWAI_LENGKAP
                        ,TBL_MPG.MPG_TIPE AS TIPE_PEGAWAI
                        ,CASE 
                            WHEN TBL_MPG.MPG_TIPE = '1' OR TBL_MPG.MPG_TIPE = '2'
                            THEN 1
                            ELSE 0
                        END IS_SIP
                        ,CASE
                            WHEN TBL_MPG.MPG_TIPE = '1'
                            THEN CASE WHEN TBL_MPG.TSD_ID IS NOT NULL THEN 1 ELSE 0 END
                            WHEN TBL_MPG.MPG_TIPE = '2'
                            THEN CASE WHEN TBL_MPG.MDUI_ID IS NOT NULL THEN 1 ELSE 0 END
                            ELSE 0
                        END IS_AKTIF_SIP
                        ,CASE
                            WHEN TBL_MPG.MPG_TIPE = '1'
                            THEN TO_CHAR(CASE WHEN TSD.TSD_ID IS NOT NULL THEN TSD.TSD_TGL_AWAL ELSE TSD_MAX.TSD_TGL_AWAL END, 'DD-MM-YYYY')
                            WHEN TBL_MPG.MPG_TIPE = '2'
                            THEN TO_CHAR(CASE WHEN TBL_MPG.MDUI_ID IS NOT NULL THEN MDUI.MDUI_TGL_AWAL ELSE MDUI_MAX.MDUI_TGL_AWAL END, 'DD-MM-YYYY')
                            ELSE ''
                        END TGL_AWAL_SIP
                        ,CASE
                            WHEN TBL_MPG.MPG_TIPE = '1'
                            THEN TO_CHAR(CASE WHEN TSD.TSD_ID IS NOT NULL THEN TSD.TSD_TGL_AKHIR ELSE TSD_MAX.TSD_TGL_AKHIR END, 'DD-MM-YYYY')
                            WHEN TBL_MPG.MPG_TIPE = '2'
                            THEN TO_CHAR(CASE WHEN TBL_MPG.MDUI_ID IS NOT NULL THEN MDUI.MDUI_TGL_AKHIR ELSE MDUI_MAX.MDUI_TGL_AKHIR END, 'DD-MM-YYYY')
                            ELSE ''
                        END TGL_AKHIR_SIP
                        ,TBL_MPG.MPG_MAP_UNIT AS KODE_UNIT_DOKTER
                        ,TBL_MPG.MPG_ABSEN AS IS_ABSEN
                        ,CASE 
                            WHEN TBL_MPG.MPG_ABSEN = 1
                            THEN '#000000'
                            ELSE CASE 
                                    WHEN TBL_MPG.MPG_TIPE = '1' OR TBL_MPG.MPG_TIPE = '2'
                                    THEN '#f00'
                                    ELSE '#000000'
                                END
                        END COLOR
                        ,CASE 
                            WHEN TBL_MPG.MPG_TIPE = '1'
                            THEN CASE 
                                WHEN TSD.TSD_ID IS NULL
                                THEN CASE 
                                        WHEN TSD_MAX.TSD_ID IS NOT NULL
                                        THEN 'SIP dokter sudah habis (' || TO_CHAR(TSD_MAX.TSD_TGL_AWAL, 'DD-MM-YYYY') || ' s/d ' || TO_CHAR(TSD_MAX.TSD_TGL_AKHIR, 'DD-MM-YYYY') || '), silahkan menghubungi SDM'
                                        ELSE 'SIP dokter belum disetting, silahkan menghubungi SDM'
                                    END
                                ELSE '-'
                            END
                            WHEN TBL_MPG.MPG_TIPE = '2'
                            THEN CASE 
                                    WHEN MDUI.MDUI_ID IS NULL
                                    THEN CASE 
                                            WHEN MDUI_MAX.MDUI_ID IS NOT NULL
                                            THEN 'Map pegawai belum disetting (' || TO_CHAR(MDUI_MAX.MDUI_TGL_AWAL, 'DD-MM-YYYY') || ' s/d ' || TO_CHAR(MDUI_MAX.MDUI_TGL_AKHIR, 'DD-MM-YYYY') || '), silahkan menghubungi Administrator IT'
                                            ELSE 'Map pegawai belum disetting, silahkan menghubungi Administrator IT'
                                        END
                                    ELSE '-'
                                END
                            ELSE '-'
                        END MSG
                        ,TBL_MPG.MST_SMF_MSMF_KODE AS KODE_SMF
                        ,TBL_MPG.MST_SMF_MSMF_KODE_LAIN AS KODE_SMF_LAIN
                    FROM (
                        SELECT TBL_MFD.*
                                ,CASE 
                                    WHEN TBL_MFD.RFTIND_KODE NOT IN ('01','02')
                                    THEN 1
                                    ELSE 0
                                END MPG_ABSEN
                                ,(
                                    SELECT STRING_AGG(MDUI.MST_INSTALASI_MINS_KODE::TEXT, ',' ORDER BY MDUI.MST_INSTALASI_MINS_KODE ASC) AS MST_INSTALASI_MINS_KODE
                                    FROM MAP_DOKTER_UNIT_INSTALASI MDUI
                                    WHERE COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
                                    AND MDUI.MST_PEGAWAI_MPG_KODE = TBL_MFD.MPG_KODE
                                    AND (
                                        DATE_TRUNC('day', TBL_MFD.TGL_TINDAKAN) >= DATE_TRUNC('day', MDUI.MDUI_TGL_AWAL)
                                        AND DATE_TRUNC('day', TBL_MFD.TGL_TINDAKAN) <= DATE_TRUNC('day', MDUI.MDUI_TGL_AKHIR)
                                    )
                                    GROUP BY MDUI.MST_PEGAWAI_MPG_KODE
                                ) AS MPG_MAP_UNIT
                                ,CASE 
                                    WHEN TBL_MFD.MPG_TIPE = '1'
                                    THEN TSD.TSD_ID
                                    ELSE NULL
                                END TSD_ID
                                ,CASE 
                                    WHEN TBL_MFD.MPG_TIPE = '1'
                                    THEN (
                                        SELECT MAX(TSD.TSD_ID) AS TSD_ID
                                        FROM TRANS_SIP_DOKTER TSD
                                        WHERE TSD.MST_PEGAWAI_MPG_KODE = TBL_MFD.MPG_KODE
                                        GROUP BY TSD.MST_PEGAWAI_MPG_KODE
                                    )
                                    ELSE NULL
                                END TSD_ID_MAX
                                ,CASE 
                                WHEN TBL_MFD.MPG_TIPE = '2'
                                THEN (
                                    SELECT MDUI.MDUI_ID
                                    FROM MAP_DOKTER_UNIT_INSTALASI MDUI
                                    WHERE COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
                                    AND MDUI.MST_PEGAWAI_MPG_KODE = TBL_MFD.MPG_KODE
                                    AND (
                                        DATE_TRUNC('day', TBL_MFD.TGL_TINDAKAN) >= DATE_TRUNC('day', MDUI.MDUI_TGL_AWAL)
                                        AND DATE_TRUNC('day', TBL_MFD.TGL_TINDAKAN) <= DATE_TRUNC('day', MDUI.MDUI_TGL_AKHIR)
                                    )
                                    $where_dokter
                                )
                                ELSE NULL
                                END MDUI_ID
                                ,CASE
                                    WHEN TBL_MFD.MPG_TIPE = '2'
                                    THEN (
                                        SELECT MAX(MDUI.MDUI_ID)
                                        FROM MAP_DOKTER_UNIT_INSTALASI MDUI
                                        WHERE COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
                                        AND MDUI.MST_PEGAWAI_MPG_KODE = TBL_MFD.MPG_KODE
                                        $where_dokter
                                    )
                                    ELSE NULL
                                END MDUI_ID_MAX
                        FROM (
                            SELECT DISTINCT 
                                MPG.MPG_KODE
                                ,LTRIM(MPG.MPG_HANDKEY, '0') AS MPG_HANDKEY
                                ,INITCAP(MPG.MPG_NAMA) AS MPG_NAMA
                                ,TRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS MPG_NAMA_LENGKAP
                                ,CASE
                                    WHEN MPG.MPG_TIPE_PEGAWAI <> '3'
                                    THEN CASE
                                            WHEN COALESCE(RFT.RFTIND_IS_DOKTER, '0') = '1'
                                            THEN '1' /*dokter*/
                                            ELSE '2' /*by name*/
                                        END
                                    ELSE '3' /*no name*/
                                END MPG_TIPE
                                ,MPG.MST_SMF_MSMF_KODE
                                ,MSMF.MST_SMF_MSMF_KODE_LAIN
                                ,CASE
                                    WHEN MPG.MPG_TIPE_PEGAWAI = '3' AND COALESCE(RFT.RFTIND_IS_DOKTER, '0') = '1'
                                    THEN COALESCE(MPG.MPS_IS_SMF_DEFAULT, '0')
                                    ELSE '1'
                                END IS_SMF_DEFAULT
                                ,TO_TIMESTAMP('$tgl_berlaku', 'DD-MM-YYYY HH24:MI:SS') AS TGL_TINDAKAN
                                ,RFT.RFTIND_KODE
                            FROM MAP_FORMASI_DKT MFD
                            INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
                                AND COALESCE(MPG.MPG_ISAKTIF, '0') = '1'
                            LEFT JOIN MST_SMF MSMF ON MSMF.MSMF_KODE = MPG.MST_SMF_MSMF_KODE
                            LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = MFD.REF_FORMASI_TIND_RFTIND_KODE
                            LEFT JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MPG.MPG_KODE
                                AND TK.TKTK_ISAKTIF = '1'
                            LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
                            LEFT JOIN MAP_DOKTER_UNIT_INSTALASI MDUI ON MDUI.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
                                AND COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
                            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MDUI.MST_INSTALASI_MINS_KODE
                            WHERE COALESCE(MFD.MFDR_ISAKTIF, '0') = '1'
                            $where
                        ) TBL_MFD
                        LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.MST_PEGAWAI_MPG_KODE = TBL_MFD.MPG_KODE
                        AND COALESCE(TSD.TSD_IS_AKTIF, '0') = '1'
                        AND (
                            DATE_TRUNC('day', TBL_MFD.TGL_TINDAKAN) >= DATE_TRUNC('day', TSD.TSD_TGL_AWAL)
                            AND DATE_TRUNC('day', TBL_MFD.TGL_TINDAKAN) <= DATE_TRUNC('day', TSD.TSD_TGL_AKHIR)
                        )
                    ) TBL_MPG
                    LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.TSD_ID = TBL_MPG.TSD_ID
                    LEFT JOIN TRANS_SIP_DOKTER TSD_MAX ON TSD_MAX.TSD_ID = TBL_MPG.TSD_ID_MAX
                    LEFT JOIN MAP_DOKTER_UNIT_INSTALASI MDUI ON MDUI.MDUI_ID = TBL_MPG.MDUI_ID
                    LEFT JOIN MAP_DOKTER_UNIT_INSTALASI MDUI_MAX ON MDUI_MAX.MDUI_ID = TBL_MPG.MDUI_ID_MAX
                    WHERE IS_SMF_DEFAULT = '1'
                    ORDER BY TBL_MPG.MPG_NAMA ASC
                ";

		if (!empty($kode_instalasi) && substr($kode_instalasi, 0, 2) == '01' && $sumber == 'modal_rujukan_internal') {
			$tanggal = date('d-m-Y');
			$mst_instalasi_mins_kode = $kode_instalasi;
			$sql_jadwal_dokter = "SELECT PEGAWAI.*, MDP.MDPLY_NAMA AS NAMA_DIVISI FROM
                        (
                            SELECT
                                (CASE WHEN B.NAMA IS NULL THEN A.NAMA ELSE B.NAMA END) AS NAMA_DOKTER,
                                (CASE WHEN B.MST_PEG_MPG_KODE IS NULL THEN A.MST_PEG_MPG_KODE ELSE B.MST_PEG_MPG_KODE END) AS MPG_KODE,
                                (CASE WHEN A.JAM_AWAL IS NULL THEN B.JAM_AWAL ELSE A.JAM_AWAL END) AS JAM_AWAL,
                                (CASE WHEN A.JAM_AKHIR IS NULL THEN B.JAM_AKHIR ELSE A.JAM_AKHIR END) AS JAM_AKHIR,
                                (CASE WHEN A.KUOTA IS NULL THEN B.KUOTA ELSE A.KUOTA END) AS KUOTA,
                                COALESCE((CASE WHEN A.KUOTA_ONLINE IS NULL THEN B.KUOTA_ONLINE ELSE A.KUOTA_ONLINE END),0) AS KUOTA_ONLINE,
                                (CASE WHEN A.SHIFT IS NULL THEN B.SHIFT ELSE A.SHIFT END) AS SHIFT,
                                B.KODE_DIVISI
                            FROM (
                                SELECT
                                    (MPG_NAMA || ', ' || MPG_GELAR_DEPAN || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                                    TPD.MST_PEG_MPG_KODE,
                                    TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                                    TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                                    TPD.TPDKR_KUOTA AS KUOTA,
                                    TPD.TPDKR_KUOTA_ONLINE AS KUOTA_ONLINE,
                                    COALESCE(TPD.TPDKR_SHIFT,1) AS SHIFT
                                FROM TRANS_PRAKTEK_DOKTER  TPD
                                JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = '1'
                                WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                                AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                            ) A
                            RIGHT JOIN
                            (
                                SELECT
                                    (MPG_NAMA || ', ' || MPG_GELAR_DEPAN || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                                    MPD.MST_PEG_MPG_KODE,
                                    TO_CHAR(MPD.MPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                                    TO_CHAR(MPD.MPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR, 
                                    MPD.MPDKR_KUOTA AS KUOTA,
                                    MPD.MPDKR_KUOTA_ONLINE AS KUOTA_ONLINE,
                                    MPD.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI,
                                    MPD.MPDKR_SHIFT AS SHIFT
                                FROM MST_PRAKTEK_DOKTER MPD
                                JOIN REF_HARI RH ON RH.RHARI_NAMA = UPPER(MPD.MPDKR_HARI)
                                JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = '1'
                                WHERE MPD.MPDKR_ISAKTIF = '1'
                                AND TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D') = RH.RHARI_KODE_DB
                                AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN COALESCE(MPD.MPDKR_TGL_MULAI, TO_DATE('20210101','YYYYMMDD')) AND COALESCE(MPD.MPDKR_TGL_AKHIR, CURRENT_DATE + INTERVAL '90 days')
                                AND MPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                                EXCEPT
                                SELECT
                                    (MPG_NAMA || ', ' || MPG_GELAR_DEPAN || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                                    TPD.MST_PEG_MPG_KODE,
                                    TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                                    TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                                    COALESCE(TPD.TPDKR_KUOTA,0) AS KUOTA,
                                    COALESCE(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                                    (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = '1' LIMIT 1) AS KODE_DIVISI,
                                    COALESCE(TPD.TPDKR_SHIFT,1) AS SHIFT
                                FROM TRANS_PRAKTEK_DOKTER  TPD
                                JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = '1'
                                WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                                AND TPD.REF_STAT_DOK_RSD_KODE IN (2,3)
                                AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                            ) B
                            ON A.MST_PEG_MPG_KODE = B.MST_PEG_MPG_KODE
                            UNION
                            SELECT
                                (MPG_NAMA || ', ' || MPG_GELAR_DEPAN || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                                TPD.MST_PEG_MPG_KODE,
                                TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                                TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                                COALESCE(TPD.TPDKR_KUOTA,0) AS KUOTA,
                                COALESCE(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                                COALESCE(TPD.TPDKR_SHIFT,1) AS SHIFT,
                                (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = '1' LIMIT 1) AS KODE_DIVISI
                            FROM TRANS_PRAKTEK_DOKTER  TPD
                            JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = '1'
                            WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                            AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                            AND TPD.REF_STAT_DOK_RSD_KODE = 1
                            UNION
                            SELECT
                                (MP.MPG_NAMA || ', ' || MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA, --pengganti
                                TPD.MST_PEG_MPG_KODE_GANTI,
                                TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                                TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                                COALESCE(TPD.TPDKR_KUOTA,0) AS KUOTA,
                                COALESCE(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                                COALESCE(TPD.TPDKR_SHIFT,1) AS SHIFT,
                                (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = TPD.MST_PEG_MPG_KODE
                                 AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = '1' LIMIT 1) AS KODE_DIVISI
                            FROM TRANS_PRAKTEK_DOKTER  TPD
                            JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE_GANTI AND MP.MPG_ISAKTIF = '1'
                            JOIN MST_PEGAWAI MP2 ON MP2.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP2.MPG_ISAKTIF = '1'
                            WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                            AND TPD.REF_STAT_DOK_RSD_KODE = 3
                            AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                            EXCEPT
                            SELECT
                                (MPG_NAMA || ', ' || MPG_GELAR_DEPAN || ' ' || MPG_GELAR_BELAKANG) AS NAMA,
                                TPD.MST_PEG_MPG_KODE,
                                TO_CHAR(TPD.TPDKR_JAM_AWAL,'HH24:MI') AS JAM_AWAL,
                                TO_CHAR(TPD.TPDKR_JAM_AKHIR,'HH24:MI') AS JAM_AKHIR,
                                COALESCE(TPD.TPDKR_KUOTA,0) AS KUOTA,
                                COALESCE(TPD.TPDKR_KUOTA_ONLINE,0) AS KUOTA_ONLINE,
                                COALESCE(TPD.TPDKR_SHIFT,1) AS SHIFT,
                                (SELECT MST_DIV_PLY_MDPLY_KODE FROM MST_PRAKTEK_DOKTER WHERE MST_PEG_MPG_KODE = MP.MPG_KODE AND MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode' AND MPDKR_ISAKTIF = '1' LIMIT 1) AS KODE_DIVISI
                            FROM TRANS_PRAKTEK_DOKTER  TPD
                            JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPD.MST_PEG_MPG_KODE AND MP.MPG_ISAKTIF = '1'
                            WHERE TO_CHAR(TPDKR_TGL,'DD-MM-YYYY') = '$tanggal'
                            AND TPD.REF_STAT_DOK_RSD_KODE = 2
                            AND TPD.MST_INSTALASI_MINS_KODE = '$mst_instalasi_mins_kode'
                        ) PEGAWAI
                        INNER JOIN TRANS_SIP_DOKTER TSD ON TSD.MST_PEGAWAI_MPG_KODE = PEGAWAI.MPG_KODE AND TSD.TSD_IS_AKTIF = '1' AND TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TSD.TSD_TGL_AWAL AND TSD.TSD_TGL_AKHIR
                        LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = PEGAWAI.KODE_DIVISI
                        WHERE PEGAWAI.KODE_DIVISI IS NOT NULL";
			$sql = "SELECT * FROM ($sql) A RIGHT JOIN ( $sql_jadwal_dokter ) B ON A.KODE_PEGAWAI = B.MPG_KODE WHERE KODE_PEGAWAI IS NOT NULL ORDER BY NAMA_PEGAWAI, SHIFT ASC";
		}

		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {

			foreach ($query->result() as $row) {

				$row->CEK_CARA_BYR = 1;
				if ($row->IS_ABSEN == 1 || $arrVal[$row->KODE_PEGAWAI] > 0) { //sudah absen
					$row->IS_ABSEN = 1;
					$row->COLOR = '#000000';
					if (array_key_exists($row->KODE_PEGAWAI, $arrPeg)) { //ada di map daftar dokter cara bayar
						if (array_key_exists($row->KODE_PEGAWAI, $arrCaraBayar)) { //cara bayar boleh
							$row->CEK_CARA_BYR = 1;
							$row->COLOR = '#000000';
						} else {
							$row->CEK_CARA_BYR = 0;
							$row->COLOR = '#A0A0FF';
							$row->MSG = 'Dokter tidak diperbolehkan melayani pasien ' . $caraBayar . '.';
						}
					} else {
						$row->CEK_CARA_BYR = 1;
						$row->COLOR = '#000000';
					}
				} else if ($row->TIPE_PEGAWAI == '1' || $row->TIPE_PEGAWAI == '2' ) { //medis / non blm absen
					$row->COLOR = '#FF0000';
					$row->MSG = 'Dokter belum melakukan presensi.';
				} else { //residen, ksm
					$row->COLOR = '#000000';
					$row->MSG = '';
				}
			}
			return $query;

		} else {
			return FALSE;
		}
	}

        function cekMapCaraBayar($tglTind, $idKunj, $instalasi) {
            
            //map dokter per cara bayar
            $arrPeg = array();
            $this->db->select("REF_CARA_BAYAR_RCB_KODE AS CARA_BYR", FALSE);
            $this->db->select("MST_PEGAWAI_MPG_KODE AS KODE_PEG", FALSE);
            $this->db->from("map_dokter_cara_bayar");
            $this->db->where("TO_DATE('$tglTind', 'DD-MM-YYYY HH24:MI:SS') BETWEEN MDCB_TGL_AWAL AND MDCB_TGL_AKHIR", '', FALSE);
            $query = $this->db->get()->result_array();
            foreach ($query as $row) {
                $arrPeg[$row['KODE_PEG']][$row['CARA_BYR']] = 1;
            }
            
            //cek id kunj
            if (substr($instalasi,0,2) === __JENIS_PELAYANAN_PENUNJANG) { //operasi
                $this->db->select("TKPAS_ID_UTAMA AS ID_KUNJ", FALSE);
                $this->db->from("trans_kunj_pasien");
                $this->db->where("tkpas_id", $idKunj, FALSE);
                $query = $this->db->get()->result_array();
                foreach ($query as $row) {
                    $idKunj = $row['ID_KUNJ'];
                }
            }
            
            //cek cara bayar kunj
            $data = $this->db->query("
                SELECT
                    TCB.TCBYR_NOREG
                    ,RCB.RCB_NAMA AS CARA_BYR
                    ,MAP.MST_PEGAWAI_MPG_KODE AS KODE_PEG_CB
                    ,MAP_JNS.MST_PEGAWAI_MPG_KODE AS KODE_PEG_JNS
                    ,MAP_PARENT.MST_PEGAWAI_MPG_KODE AS KODE_PEG_PAR
                FROM TRANS_CARA_BAYAR TCB
                JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
                LEFT JOIN MAP_DOKTER_CARA_BAYAR MAP ON MAP.REF_CARA_BAYAR_RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
                LEFT JOIN MAP_DOKTER_CARA_BAYAR MAP_JNS ON MAP_JNS.REF_CARA_BAYAR_RCB_KODE = TCB.TCBYR_JNS_BAYAR
                LEFT JOIN MAP_DOKTER_CARA_BAYAR MAP_PARENT ON MAP_PARENT.REF_CARA_BAYAR_RCB_KODE = RCB.RCB_PARENT
                WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = '{$idKunj}'
            ");
            $arrCaraBayar = array();
            $caraBayar = '';
            foreach ($data->result() as $row) {
                $caraBayar = $row->CARA_BYR;
                if (!empty($row->KODE_PEG_CB)) {
                    $arrCaraBayar[$row->KODE_PEG_CB] = 1;
                }
                if (!empty($row->KODE_PEG_JNS)) {
                    $arrCaraBayar[$row->KODE_PEG_JNS] = 1;
                }
                if (!empty($row->KODE_PEG_PAR)) {
                    $arrCaraBayar[$row->KODE_PEG_PAR] = 1;
                }
            }

            return array(
                'arrPeg' => $arrPeg,
                'arrCaraBayar' => $arrCaraBayar,
                'caraBayar' => $caraBayar
            );
        }

	public function loadDataDokterSupervisi($param = array()) {
		$where = "";
		$absen = "";
		$paging = "";
		$sip = "";
		$selectColor = "";
		$selectAbsen = "";

		$is_presensi = isset($param['is_presensi']) ? $param['is_presensi'] : '1';
		$tgl_berlaku = !empty($param['tanggal_tindakan']) ? $param['tanggal_tindakan'] : (!empty($param['tanggal_registrasi']) ? $param['tanggal_registrasi'] : date('d-m-Y H:i:s'));
		$kode_formasi = isset($param['kode_formasi']) ? $param['kode_formasi'] : '';
		$kode_instalasi = isset($param['kode_unit_instalasi']) ? $param['kode_unit_instalasi'] : '';

		if (substr($kode_instalasi, 0, 2) === JNS_PLY_JALAN) {
			$absen .= " AND DATE_TRUNC('day', TVK.TVK_TANGGAL_DATANG) = DATE_TRUNC('day', TO_DATE(" . $this->db->escape(substr($tgl_berlaku, 0, 19)) . ", 'DD-MM-YYYY HH24:MI:SS')) ";
		} else if ($is_presensi === '1') {
			$absen .= " AND (TO_DATE(" . $this->db->escape(substr($tgl_berlaku, 0, 19)) . ", 'DD-MM-YYYY HH24:MI:SS') BETWEEN (TVK.TVK_TANGGAL_DATANG - INTERVAL '2' HOUR) AND (TVK.TVK_TANGGAL_DATANG + INTERVAL '10' HOUR)) ";
		}

		if (!empty($kode_formasi)) {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE = " . $this->db->escape($kode_formasi);
		} else {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE IN ('" . RFTIND_KODE_OPERATOR . "','" . RFTIND_KODE_ANESTESI . "') ";
		}
		if (substr($kode_instalasi, 0, 2) === JNS_PLY_JALAN) {
			$where .= " AND (MDUI.MST_INSTALASI_MINS_KODE = " . $this->db->escape(substr($kode_instalasi, 0, 2)) . " OR MDUI.MST_INSTALASI_MINS_KODE = " . $this->db->escape(substr($kode_instalasi, 0, 4)) . " OR MDUI.MST_INSTALASI_MINS_KODE = " . $this->db->escape(substr($kode_instalasi, 0, 6)) . " ) ";
		} else {
			$where .= " AND MDUI.MST_INSTALASI_MINS_KODE LIKE '" . $this->db->escape_like_str(substr($kode_instalasi, 0, 2)) . "%' ESCAPE '!'";
		}
		if (!empty($param['nama_pegawai'])) {
			$where .= " AND LOWER(MPG.MPG_NAMA) LIKE '%" . $this->db->escape_like_str(strtolower($param['nama_pegawai'])) . "%' ESCAPE '!'";
		}
		if (!empty($param['kode_pegawai'])) {
			$where .= " AND MFD.MST_PEGAWAI_MPG_KODE = " . $this->db->escape($param['kode_pegawai']); 
		}
		
		if (!empty($param['user_id'])) {
			$where .= " AND MU.MU_USERID = " . $this->db->escape($param['user_id']); 
		}

		if(!empty($param['exclude_kode_pegawai'])){
			$where .= " AND MFD.MST_PEGAWAI_MPG_KODE NOT IN (" . implode(",", $this->db->escape($param['exclude_kode_pegawai'])) . ") ";
		}
		if (!empty($param['kode_smf'])) {
			$where .= " AND (MPG.MST_SMF_MSMF_KODE = " . $this->db->escape($param['kode_smf']) . " OR '|'||MS.MST_SMF_MSMF_KODE_LAIN||'|' LIKE  '%|" . $this->db->escape_like_str($param['kode_smf']) . "|%' ESCAPE '!') ";
		}

		//ES
		if($param['is_tindakan_berulang']=="1"){
			$where .= " AND MPAKB.REF_KD_KUNJ_ULANG_RKKBER_KODE IS NOT NULL ";
			// // // if($this->session->userdata('isresiden') != "1"){
			// // // 	$where .= " AND MPAKB.MST_PEGAWAI_MPG_KODE= '".$this->session->userdata('kode_dokter')."'  ";   
			// // // }
		} 
		if (isset($param['start']) && isset($param['limit'])) {
			$paging .= " WHERE NO >= " . $this->db->escape_str($param['start']) . " AND NO <= " . $this->db->escape_str($param['limit']) . "";
		} 

		// Added by Ratidian, get only active SIP
		if (isset($param['aktif_sip'])) {
			$sip = " AND COALESCE(TSD.TSD_IS_AKTIF, '0') = '1' ";
		}

		// Added by Deffi: ga perlu proses IS_ABSEN
		if (empty($param['without_cek_absen'])) {
			$selectColor .= ",CASE WHEN TBL_MFD.IS_ABSEN = 1 THEN '#000000' ELSE '#f00' END COLOR";
			$selectAbsen .= ",CASE 
							WHEN (
									SELECT COUNT(*)
									FROM TRANS_VALIDASI_KEDATANGAN TVK
									WHERE TVK.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
										AND COALESCE(TVK.TVK_STATUS_VALIDASI, '0') = '1'
										AND TVK.MST_UNIT_INSTALASI_MINS_KODE = " . $this->db->escape($kode_instalasi) . "
										$absen
									) > 0
								THEN 1
							ELSE 0
							END IS_ABSEN";
		}
                
		$query = $this->db->query("
			SELECT /*+ CURSOR_SHARING_EXACT */
			*
			FROM (
				SELECT TBL_MFD.*
					,CASE WHEN TSD.TSD_ID IS NOT NULL THEN 1 ELSE 0 END AS IS_AKTIF_SIP
					,TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_AWAL_SIP
					,TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_AKHIR_SIP
					$selectColor
					,CASE 
						WHEN TSD.TSD_ID IS NOT NULL
							THEN ''
						ELSE CASE 
								WHEN TSDM.TSD_ID IS NOT NULL
									THEN 'SIP dokter sudah habis (' || TO_CHAR(TSDM.TSD_TGL_AWAL, 'DD-MM-YYYY') || ' s/d ' || TO_CHAR(TSDM.TSD_TGL_AKHIR, 'DD-MM-YYYY') || ') , silahkan menghubungi SDM'
								ELSE 'SIP dokter belum disetting, silahkan menghubungi SDM'
								END
						END MSG
					,ROW_NUMBER() OVER (
						ORDER BY NAMA_PEGAWAI ASC
						) AS NO
				FROM (
					SELECT DISTINCT MFD.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
						,INITCAP(MPG.MPG_NAMA) AS NAMA_PEGAWAI
						,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_LENGKAP
						,CASE 
							WHEN MPG.MPG_TIPE_PEGAWAI <> '3'
								THEN CASE 
										WHEN COALESCE(RFT.RFTIND_IS_DOKTER, '0') = '1'
											THEN '1'
										ELSE '2'
										END
							ELSE '3'
							END TIPE_PEGAWAI
						$selectAbsen
						,CASE 
							WHEN MPG.MPG_TIPE_PEGAWAI <> '3'
								THEN 1
							ELSE 0
							END IS_SIP
						,TSD.TSD_ID AS KODE_TRANS_SIP
						,(
							SELECT MAX(TSD.TSD_ID)
							FROM TRANS_SIP_DOKTER TSD
							WHERE COALESCE(TSD.TSD_IS_AKTIF, '0') = '1'
								AND TSD.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
							GROUP BY TSD.MST_PEGAWAI_MPG_KODE
							) AS KODE_TRANS_SIP_MAX
						,MPG.MST_SMF_MSMF_KODE AS KODE_SMF
					FROM MAP_FORMASI_DKT MFD
					INNER JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = MFD.REF_FORMASI_TIND_RFTIND_KODE
					INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE AND COALESCE(MPG.MPG_ISAKTIF, '0') = '1'
					LEFT JOIN MST_USER MU ON MPG.MPG_KODE = MU.MST_PEG_MPG_KODE

					LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MPG.MST_SMF_MSMF_KODE	
					LEFT JOIN MAP_DOKTER_UNIT_INSTALASI MDUI ON MDUI.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
						AND COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
					LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
						$sip
						AND (
							DATE_TRUNC('day', TO_DATE(" . $this->db->escape(substr($tgl_berlaku, 0, 19)) . ", 'DD-MM-YYYY HH24:MI:SS')) >= DATE_TRUNC('day', TSD.TSD_TGL_AWAL)
							AND DATE_TRUNC('day', TO_DATE(" . $this->db->escape(substr($tgl_berlaku, 0, 19)) . ", 'DD-MM-YYYY HH24:MI:SS')) <= DATE_TRUNC('day', TSD.TSD_TGL_AKHIR)
							)
					LEFT JOIN MAP_PEG_AKSES_KUNJ_BERULANG MPAKB ON MPAKB.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE		
					WHERE COALESCE(MFD.MFDR_ISAKTIF, '0') = '1' 
						$where
					) TBL_MFD
				LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.TSD_ID = TBL_MFD.KODE_TRANS_SIP
				LEFT JOIN TRANS_SIP_DOKTER TSDM ON TSDM.TSD_ID = TBL_MFD.KODE_TRANS_SIP_MAX
				ORDER BY NAMA_PEGAWAI ASC
				) $paging	
		");
 
 
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataDokterSupervisi2($param = array()) {
		$where = "";
		$absen = "";
		$paging = "";
		$sip = "";
		$selectColor = "";
		$selectAbsen = "";
		
		$is_presensi = isset($param['is_presensi']) ? $param['is_presensi'] : '1';
		$tgl_berlaku = !empty($param['tanggal_tindakan']) ? $param['tanggal_tindakan'] : (!empty($param['tanggal_registrasi']) ? $param['tanggal_registrasi'] : date('d-m-Y H:i:s'));
		$kode_formasi = isset($param['kode_formasi']) ? $param['kode_formasi'] : '';
		$kode_instalasi = isset($param['kode_unit_instalasi']) ? $param['kode_unit_instalasi'] : '';

		if (substr($kode_instalasi, 0, 2) === JNS_PLY_JALAN) {
			$absen .= " AND DATE_TRUNC('day', TVK.TVK_TANGGAL_DATANG) = DATE_TRUNC('day', TO_DATE(" . $this->db->escape(substr($tgl_berlaku, 0, 19)) . ", 'DD-MM-YYYY HH24:MI:SS')) ";
		} else if ($is_presensi === '1') {
			$absen .= " AND (TO_DATE(" . $this->db->escape(substr($tgl_berlaku, 0, 19)) . ", 'DD-MM-YYYY HH24:MI:SS') BETWEEN (TVK.TVK_TANGGAL_DATANG - INTERVAL '2' HOUR) AND (TVK.TVK_TANGGAL_DATANG + INTERVAL '10' HOUR)) ";
		}

		if (!empty($kode_formasi)) {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE = " . $this->db->escape($kode_formasi);
		} else {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE IN ('" . RFTIND_KODE_OPERATOR . "','" . RFTIND_KODE_ANESTESI . "') ";
		}
		if (substr($kode_instalasi, 0, 2) === JNS_PLY_JALAN) {
			$where .= " AND MDUI.MST_INSTALASI_MINS_KODE = " . $this->db->escape(substr($kode_instalasi, 0, 6));
		} else {
			$where .= " AND MDUI.MST_INSTALASI_MINS_KODE LIKE '" . $this->db->escape_like_str(substr($kode_instalasi, 0, 2)) . "%' ESCAPE '!'";
		}
		if (!empty($param['nama_pegawai'])) {
			$where .= " AND LOWER(MPG.MPG_NAMA) LIKE '%" . $this->db->escape_like_str(strtolower($param['nama_pegawai'])) . "%' ESCAPE '!'";
		}
		if (!empty($param['kode_pegawai'])) {
			$where .= " AND MFD.MST_PEGAWAI_MPG_KODE = " . $this->db->escape($param['kode_pegawai']); 
		}
		
		if (!empty($param['user_id'])) {
			$where .= " AND MU.MU_USERID = " . $this->db->escape($param['user_id']); 
		}

		if(!empty($param['exclude_kode_pegawai'])){
			$where .= " AND MFD.MST_PEGAWAI_MPG_KODE NOT IN (" . implode(",", $this->db->escape($param['exclude_kode_pegawai'])) . ") ";
		}
		if (!empty($param['kode_smf'])) {
			$where .= " AND (MPG.MST_SMF_MSMF_KODE = " . $this->db->escape($param['kode_smf']) . " OR '|'||MS.MST_SMF_MSMF_KODE_LAIN||'|' LIKE  '%|" . $this->db->escape_like_str($param['kode_smf']) . "|%' ESCAPE '!') ";
		}

		//ES
		if($param['is_tindakan_berulang']=="1"){
			$where .= " AND MPAKB.REF_KD_KUNJ_ULANG_RKKBER_KODE IS NOT NULL ";
			// // // if($this->session->userdata('isresiden') != "1"){
			// // // 	$where .= " AND MPAKB.MST_PEGAWAI_MPG_KODE= '".$this->session->userdata('kode_dokter')."'  ";   
			// // // }
		} 
		if (isset($param['start']) && isset($param['limit'])) {
			$paging .= " WHERE NO >= " . $this->db->escape_str($param['start']) . " AND NO <= " . $this->db->escape_str($param['limit']) . "";
		} 

		// Added by Ratidian, get only active SIP
		if (isset($param['aktif_sip'])) {
			$sip = " AND COALESCE(TSD.TSD_IS_AKTIF, '0') = '1' ";
		}

		// Added by Deffi: ga perlu proses IS_ABSEN
		if (empty($param['without_cek_absen'])) {
			$selectColor .= ",CASE WHEN TBL_MFD.IS_ABSEN = 1 THEN '#000000' ELSE '#f00' END COLOR";
			$selectAbsen .= ",CASE 
							WHEN (
									SELECT COUNT(*)
									FROM TRANS_VALIDASI_KEDATANGAN TVK
									WHERE TVK.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
										AND COALESCE(TVK.TVK_STATUS_VALIDASI, '0') = '1'
										AND TVK.MST_UNIT_INSTALASI_MINS_KODE = " . $this->db->escape($kode_instalasi) . "
										$absen
									) > 0
								THEN 1
							ELSE 0
							END IS_ABSEN";
		}

		$query = $this->db->query("
			SELECT /*+ CURSOR_SHARING_EXACT */
			*
			FROM (
				SELECT TBL_MFD.*
					,CASE WHEN TSD.TSD_ID IS NOT NULL THEN 1 ELSE 0 END AS IS_AKTIF_SIP
					,TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_AWAL_SIP
					,TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_AKHIR_SIP
					$selectColor
					,CASE 
						WHEN TSD.TSD_ID IS NOT NULL
							THEN ''
						ELSE CASE 
								WHEN TSDM.TSD_ID IS NOT NULL
									THEN 'SIP dokter sudah habis (' || TO_CHAR(TSDM.TSD_TGL_AWAL, 'DD-MM-YYYY') || ' s/d ' || TO_CHAR(TSDM.TSD_TGL_AKHIR, 'DD-MM-YYYY') || ') , silahkan menghubungi SDM'
								ELSE 'SIP dokter belum disetting, silahkan menghubungi SDM'
								END
						END MSG
					,ROW_NUMBER() OVER (
						ORDER BY NAMA_PEGAWAI ASC
						) AS NO
				FROM (
					SELECT DISTINCT MFD.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
						,INITCAP(MPG.MPG_NAMA) AS NAMA_PEGAWAI
						,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_LENGKAP
						,CASE 
							WHEN MPG.MPG_TIPE_PEGAWAI <> '3'
								THEN CASE 
										WHEN COALESCE(RFT.RFTIND_IS_DOKTER, '0') = '1'
											THEN '1'
										ELSE '2'
										END
							ELSE '3'
							END TIPE_PEGAWAI
						$selectAbsen
						,CASE 
							WHEN MPG.MPG_TIPE_PEGAWAI <> '3'
								THEN 1
							ELSE 0
							END IS_SIP
						,TSD.TSD_ID AS KODE_TRANS_SIP
						,(
							SELECT MAX(TSD.TSD_ID)
							FROM TRANS_SIP_DOKTER TSD
							WHERE COALESCE(TSD.TSD_IS_AKTIF, '0') = '1'
								AND TSD.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
							GROUP BY TSD.MST_PEGAWAI_MPG_KODE
							) AS KODE_TRANS_SIP_MAX
						,MPG.MST_SMF_MSMF_KODE AS KODE_SMF
					FROM MAP_FORMASI_DKT MFD
					INNER JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = MFD.REF_FORMASI_TIND_RFTIND_KODE
					INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE AND COALESCE(MPG.MPG_ISAKTIF, '0') = '1'
					LEFT JOIN MST_USER MU ON MPG.MPG_KODE = MU.MST_PEG_MPG_KODE

					LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MPG.MST_SMF_MSMF_KODE	
					LEFT JOIN MAP_DOKTER_UNIT_INSTALASI MDUI ON MDUI.MST_PEGAWAI_MPG_KODE = MPG.MPG_KODE
						AND COALESCE(MDUI.MDUI_ISAKTIF, '0') = '1'
					LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
						$sip
						AND (
							DATE_TRUNC('day', TO_DATE(" . $this->db->escape(substr($tgl_berlaku, 0, 19)) . ", 'DD-MM-YYYY HH24:MI:SS')) >= DATE_TRUNC('day', TSD.TSD_TGL_AWAL)
							AND DATE_TRUNC('day', TO_DATE(" . $this->db->escape(substr($tgl_berlaku, 0, 19)) . ", 'DD-MM-YYYY HH24:MI:SS')) <= DATE_TRUNC('day', TSD.TSD_TGL_AKHIR)
							)
					LEFT JOIN MAP_PEG_AKSES_KUNJ_BERULANG MPAKB ON MPAKB.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE		
					WHERE COALESCE(MFD.MFDR_ISAKTIF, '0') = '1' 
						$where
					) TBL_MFD
				LEFT JOIN TRANS_SIP_DOKTER TSD ON TSD.TSD_ID = TBL_MFD.KODE_TRANS_SIP
				LEFT JOIN TRANS_SIP_DOKTER TSDM ON TSDM.TSD_ID = TBL_MFD.KODE_TRANS_SIP_MAX
				ORDER BY NAMA_PEGAWAI ASC
				) $paging	
		");
 
 
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function map_rekening_unit($kode_sub_unit_instalasi, $max_try = 10) {
		$query = $this->db->query("
            SELECT *
            FROM (
                    SELECT MRU.MRUNIT_ID
                            ,MRU.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
                            ,MRU.MST_REKENING_MREK_KODE AS KODE_REKENING
                            ,COALESCE(MRU.MRUNIT_NOURUT, 1) AS NO_URUT
                    FROM MAP_REKENING_UNIT MRU
                    WHERE COALESCE(MRU.MRUNIT_ISAKTIF, 0) = 1
                            AND NOW() >= MRU.MRUNIT_TGL_AWAL_VA
                            AND NOW() <= MRU.MRUNIT_TGL_AKHIR_VA
                            AND MRU.MST_UNIT_INSTALASI_MINS_KODE = '" . $kode_sub_unit_instalasi . "'
                    ORDER BY MRU.MST_UNIT_INSTALASI_MINS_KODE ASC
                            ,COALESCE(MRU.MRUNIT_NOURUT, 1) ASC
                    ) TBL_ROWNUM LIMIT 1
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {

			$max_try--;
			if($max_try <= 0) {
				return FALSE;
			}

			$query = $this->map_rekening_unit(substr($kode_sub_unit_instalasi, 0, 4), $max_try);
			if ($query) {
				return $query;
			} else {
				$query = $this->map_rekening_unit(substr($kode_sub_unit_instalasi, 0, 2), $max_try);
				if ($query) {
					return $query;
				} else {
					return FALSE;
				}
			}
		}
	}

	public function save_general_tindakan($data) {
		$response = array(
			'sukses' => true,
			'msg' => array(),
			'report' => array()
		);

		$dt_tindakan = array_values($data['data_tindakan']);
		$dt_kunjungan = $data['data_kunjungan'];
		$dt_id_autocharge = '';
		$dt_id_autocharge_lama = '';
		$db_kunjungan = $this->getStatusBayarByKunjungan($dt_kunjungan['kode_kunjungan'])->row();

		$this->db->trans_begin();
		foreach ($dt_tindakan as $value) {
			$dt_jaminan = $value['DATA_UBAH_JAMINAN'];
			$dt_pelayanan = $value['DATA_PELAYANAN'];
			$dt_pelaksana = $value['DATA_PELAKSANA_JASA'];
			$dt_detail_jaminan = $value['DATA_DETAIL_UBAH_JAMINAN'];
			
			if (!empty($dt_pelayanan)) {
				$dt_id_pelayanan = !empty($dt_pelayanan['TPPAS_ID']) ? ($dt_pelayanan['TPPAS_ID']) : $this->ora_get_sequence('SC_TRANS_PLY_PASIEN');
				$dt_is_autocharge = $dt_pelayanan['IS_AUTO_CHARGE'];

				if ($dt_pelayanan['IS_EDIT_SUPERVISI'] != '1') {

					if(!empty($dt_is_autocharge)){
						$db_pelaksana = $this->getPelayananByPelaksana($dt_id_pelayanan);
						if($db_pelaksana){
							foreach ($db_pelaksana->result() as $row_plk => $val_plk) {
								$kode_produk = $dt_pelayanan['MST_PRODUK_MPRO_KODE'];
								$kode_formasi = !empty($dt_pelaksana[$row_plk]['REF_FRM_TND_RFTIND_KD']) ? $dt_pelaksana[$row_plk]['REF_FRM_TND_RFTIND_KD'] : '';
								$kode_pegawai = !empty($dt_pelaksana[$row_plk]['MST_PEG_MPG_KODE']) ? $dt_pelaksana[$row_plk]['MST_PEG_MPG_KODE'] : '';
								if ($val_plk->MST_PRODUK_MPRO_KODE != $kode_produk || $val_plk->REF_FRM_TND_RFTIND_KD != $kode_formasi || $val_plk->MST_PEG_MPG_KODE != $kode_pegawai) {
									$dt_id_autocharge = $this->ora_get_sequence('SC_TRANS_PLY_PASIEN');
									$dt_is_autocharge = TRUE;
									$dt_id_autocharge_lama = $dt_pelayanan['TPPAS_ID'];
									$this->db->set('tppas_status_batal', '1');
									$this->db->set('ref_alasan_rals_kode', '99');
									$this->db->set('tppas_ket_batal', 'ubah data auto charge');
									$this->db->set('tppas_bataldate', 'NOW()', FALSE);
									$this->db->set('tppas_userbatal', $this->session->userdata('userid'));
									$this->db->where('tppas_id', $dt_pelayanan['TPPAS_ID']);
									$this->db->update('trans_pelayanan_pasien');
								}else{
									$dt_is_autocharge  = FALSE;
								}
							}
						}
					}

					$this->db->set('trans_kunj_pasien_tkpas_id', $dt_pelayanan['TRANS_KUNJ_PASIEN_TKPAS_ID']);
					$this->db->set('tppas_noreg', $dt_pelayanan['TPPAS_NOREG']);
					$this->db->set('tppas_nomr', $dt_pelayanan['TPPAS_NOMR']);
					$this->db->set('mst_produk_mpro_kode', $dt_pelayanan['MST_PRODUK_MPRO_KODE']);
					$this->db->set('tppas_qty', $dt_pelayanan['TPPAS_QTY']);
					$this->db->set("tppas_tgl_ply", "TO_DATE('" . $dt_pelayanan['TPPAS_TGL_PLY'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('tppas_is_cito', $dt_pelayanan['TPPAS_IS_CITO']);
					$this->db->set('tppas_harga', $dt_pelayanan['TPPAS_HARGA']);
					$this->db->set('mst_unit_instalasi_mins_kode', $dt_pelayanan['MST_UNIT_INSTALASI_MINS_KODE']);
					$this->db->set('trans_ruang_rawat_trrwt_id', $dt_pelayanan['TRANS_RUANG_RAWAT_TRRWT_ID']);
					$this->db->set('tppas_keterangan', $dt_pelayanan['TPPAS_KETERANGAN']);
					$this->db->set('tppas_status_batal', $dt_pelayanan['TPPAS_STATUS_BATAL']);
					$this->db->set('ref_alasan_rals_kode', $dt_pelayanan['REF_ALASAN_RALS_KODE']);
					$this->db->set('tppas_ket_batal', $dt_pelayanan['TPPAS_KET_BATAL']);
					$this->db->set('mst_icd9cm_micd9cm_kode', $dt_pelayanan['MST_ICD9CM_MICD9CM_KODE']);
					$this->db->set('mst_tind_idi_mtidi_kode', $dt_pelayanan['MST_TIND_IDI_MTIDI_KODE']);
					$this->db->set('tppas_status_pelayanan', $dt_pelayanan['TPPAS_STATUS_PELAYANAN']);
					if(!empty($dt_is_autocharge)){
						$this->db->set('tppas_id', $dt_id_autocharge, FALSE);
						$this->db->insert('trans_pelayanan_pasien');
					}else if (!empty($dt_pelayanan['TPPAS_ID'])) {
						$this->db->set('tppas_lastupdate', $dt_pelayanan['TPPAS_LASTUPDATE'], FALSE);
						$this->db->set('tppas_userupdate', $dt_pelayanan['TPPAS_USERUPDATE']);
						if (!empty($dt_pelayanan['TPPAS_STATUS_BATAL'])) {
							$this->db->set('tppas_bataldate', $dt_pelayanan['TPPAS_BATALDATE'], FALSE);
							$this->db->set('tppas_userbatal', $dt_pelayanan['TPPAS_USERBATAL']);
						}
						$this->db->where('tppas_id', $dt_pelayanan['TPPAS_ID']);
						$this->db->update('trans_pelayanan_pasien');
					}else{
						$this->db->set('tppas_insertdate', $dt_pelayanan['TPPAS_INSERTDATE'], FALSE);
						$this->db->set('tppas_userinsert', $dt_pelayanan['TPPAS_USERINSERT']);
						$this->db->set('tppas_id', $dt_id_pelayanan, FALSE);
						$this->db->insert('trans_pelayanan_pasien');
					}

					if (!empty($dt_pelayanan['MPRO_INPUT_MANUAL'])) {
						$kode_trans_ubah_jaminan = !empty($dt_jaminan['THUTJ_ID']) ? ($dt_jaminan['THUTJ_ID']) : $this->ora_get_sequence('SC_TRANS_HIST_UBAH_TGH_JMN');
						if (!empty($dt_jaminan['THUTJ_TGL'])) {
							$this->db->set("thutj_tgl", "TO_DATE('" . $dt_jaminan['THUTJ_TGL'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
						} else {
							$this->db->set('thutj_tgl', $dt_pelayanan['THUTJ_TGL']);
						}
						$this->db->set('ref_alasan_rals_kode', $dt_jaminan['REF_ALASAN_RALS_KODE']);
						$this->db->set('thutj_nama_pic', $dt_jaminan['THUTJ_NAMA_PIC']);
						$this->db->set('thutj_isaktif', $dt_jaminan['THUTJ_ISAKTIF']);
						$this->db->set('thutj_lastupdate', $dt_jaminan['THUTJ_LASTUPDATE'], FALSE);
						$this->db->set('thutj_userupdate', $dt_jaminan['THUTJ_USERUPDATE']);
						$this->db->set('thutj_ket_batal', $dt_jaminan['THUTJ_KET_BATAL']);
						if (!empty($dt_jaminan['THUTJ_ID'])) {
							$this->db->where('thutj_id', $kode_trans_ubah_jaminan);
							$this->db->update('trans_hist_ubah_tgh_jmn');
						} else {
							$this->db->set('thutj_id', $kode_trans_ubah_jaminan, FALSE);
							$this->db->set('trans_plypas_tppas_id', $dt_id_pelayanan);
							$this->db->insert('trans_hist_ubah_tgh_jmn');
						}
						
						$this->db->set('dthutj_noreg', $dt_detail_jaminan['DTHUTJ_NOREG']);
						$this->db->set('dthutj_nomr', $dt_detail_jaminan['DTHUTJ_NOMR']);
						$this->db->set('trans_cr_byr_tcbyr_id', $dt_detail_jaminan['TRANS_CR_BYR_TCBYR_ID']);
						$this->db->set('mst_prod_mpro_kode', $dt_detail_jaminan['MST_PROD_MPRO_KODE']);
						$this->db->set('dthutj_tgh_jsrs', $dt_detail_jaminan['DTHUTJ_TGH_JSRS']);
						$this->db->set('dthutj_tgh_jsbhp', $dt_detail_jaminan['DTHUTJ_TGH_JSBHP']);
						$this->db->set('dthutj_tgh_jsalat', $dt_detail_jaminan['DTHUTJ_TGH_JSALAT']);
						$this->db->set('dthutj_tgh_jpoperator', $dt_detail_jaminan['DTHUTJ_TGH_JPOPERATOR']);
						$this->db->set('dthutj_tgh_jpanesthesi', $dt_detail_jaminan['DTHUTJ_TGH_JPANESTHESI']);
						$this->db->set('dthutj_tgh_jpparamedik', $dt_detail_jaminan['DTHUTJ_TGH_JPPARAMEDIK']);
						$this->db->set('dthutj_lastupdate', $dt_detail_jaminan['DTHUTJ_LASTUPDATE'], FALSE);
						$this->db->set('dthutj_userupdate', $dt_detail_jaminan['DTHUTJ_USERUPDATE']);
						$this->db->set('dthutj_is_input_ubah_jmn', $dt_detail_jaminan['DTHUTJ_IS_INPUT_UBAH_JMN']);
						$this->db->set('dthutj_urutan', $dt_detail_jaminan['DTHUTJ_URUTAN']);
						$this->db->set('dthutj_item_num', $dt_detail_jaminan['DTHUTJ_ITEM_NUM']);
						$this->db->set('tr_hist_ub_tg_jmn_thutj_id', $kode_trans_ubah_jaminan);
						$this->db->set('trans_plynn_pasien_tppas_id', $dt_id_pelayanan);
						if (!empty($dt_detail_jaminan['TR_HIST_UB_TG_JMN_THUTJ_ID'])) {
							$this->db->where('tr_hist_ub_tg_jmn_thutj_id', $dt_detail_jaminan['TR_HIST_UB_TG_JMN_THUTJ_ID']);
							$this->db->update('det_trans_hist_ubah_tgh_jmn');
						} else {
							$this->db->set('dthutj_id', $this->ora_get_sequence('SC_DET_TRANS_HIST_UBAH_TGH_JMN'), FALSE);
							$this->db->insert('det_trans_hist_ubah_tgh_jmn');
						}
					}
				}

				if (!empty($dt_pelaksana)) {
					foreach ($dt_pelaksana as $value_dokter) {
						if (!empty($value_dokter['REF_FRM_TND_RFTIND_KD'])) {
							$kode_residen = explode(',', $value_dokter['MST_PEG_RES_MPRES_KODE']);
							$nama_residen = explode(',', str_replace("'", "''", $value_dokter['TPPLY_NAMA']));
							$kode_trans_pelaksana = !empty($value_dokter['TPPLY_ID']) ? $value_dokter['TPPLY_ID'] : $this->ora_get_sequence('SC_TRANS_PELAKSANA_PLY');
							if (!empty($dt_is_autocharge)) {
								$kode_trans_pelaksana = $this->ora_get_sequence('SC_TRANS_PELAKSANA_PLY');
							}
							
							$this->db->set('tpply_ispersen', $value_dokter['TPPLY_ISPERSEN']);
							$this->db->set('tpply_diskon', $value_dokter['TPPLY_DISKON']);
							$this->db->set('ref_frm_tnd_rftind_kd', $value_dokter['REF_FRM_TND_RFTIND_KD']);
							$this->db->set('mst_peg_mpg_kode', $value_dokter['MST_PEG_MPG_KODE']);
							$this->db->set('mst_peg_res_mpres_kode', isset($kode_residen[0]) ? $kode_residen[0] : '');
							$this->db->set('tpply_nama', isset($nama_residen[0]) ? $nama_residen[0] : '');
							$this->db->set('tpply_lastupdate', $value_dokter['TPPLY_LASTUPDATE'], FALSE);
							$this->db->set('tpply_userupdate', $value_dokter['TPPLY_USERUPDATE']);
							$this->db->set('mst_peg_mpg_kode_supervisi', $value_dokter['MST_PEG_MPG_KODE_SUPERVISI']);
							$this->db->set('tpply_status_supervisi', $value_dokter['TPPLY_STATUS_SUPERVISI']);
							if (!empty($value_dokter['TPPLY_STATUS_SUPERVISI'])) {
								$this->db->set('tpply_tgl_supervisi', $value_dokter['TPPLY_TGL_SUPERVISI'], FALSE);
								$this->db->set('tpply_user_supervisi', $value_dokter['TPPLY_USER_SUPERVISI']);
							} else {
								$this->db->set('tpply_tgl_supervisi', '');
								$this->db->set('tpply_user_supervisi', '');
							}
							$this->db->set('tpply_status_verif_berkas', $value_dokter['TPPLY_STATUS_VERIF_BERKAS']);
							$this->db->set('ref_jns_supervisi_rjsv_kode', $value_dokter['REF_JNS_SUPERVISI_RJSV_KODE']);
							$this->db->set('mst_div_ply_mdply_kode', $value_dokter['MST_DIV_PLY_MDPLY_KODE']);
							if (!empty($value_dokter['MST_DIV_PLY_MDPLY_KODE'])) {
								$data_trans_divisi = $this->loadTransDivisiPasien(array('kode_trans_pelayanan' => $dt_id_pelayanan, 'kode_divisi' => $value_dokter['MST_DIV_PLY_MDPLY_KODE']));
								if ($data_trans_divisi) {
									$trans_divisi = $data_trans_divisi->row();
									$this->db->set('trans_div_pasien_tdp_id', $trans_divisi->KODE_TRANSAKSI);
								}
							}

							#n_n
							#08/01/2025
							#add no urut dokter
							$this->db->set('tpply_urutan_pelaksana', $value_dokter['TPPLY_URUTAN_PELAKSANA']);
							#n_n

							if (!empty($dt_is_autocharge) || empty($value_dokter['TPPLY_ID'])) {
								$this->db->set('trn_plynn_psn_tppas_id', !empty($dt_id_autocharge) ? $dt_id_autocharge : $dt_id_pelayanan);
								$this->db->set('tpply_id', $kode_trans_pelaksana, FALSE);
								$this->db->set('tpply_status_verif_tind', '1');
								$this->db->set('tpply_tgl_verif_tind', 'NOW()', FALSE);
								$this->db->insert('trans_pelaksana_ply');
							} else {
								$this->db->set('trn_plynn_psn_tppas_id', $dt_id_pelayanan);
								$this->db->where('tpply_id', $kode_trans_pelaksana);
								$this->db->update('trans_pelaksana_ply');
							}

							if (count(explode(',', $value_dokter['TPPRES_ID'])) > 1) {
								$this->db->where('tr_pelaksana_ply_tpply_id', $kode_trans_pelaksana);
								$this->db->delete('TRANS_PELAKSANA_PLY_RESIDEN');
							}
							if (!empty($value_dokter['TPPLY_NAMA'])) {
								foreach ($nama_residen as $row_residen => $value_residen) {
									if (!empty($row_residen)) {
										$this->db->set('tppres_id', "NEXTVAL('sc_trans_pelaksana_ply_residen')", FALSE);
										$this->db->set('trn_plynn_psn_tppas_id', !empty($dt_id_autocharge) ? $dt_id_autocharge : $dt_id_pelayanan);
										$this->db->set('mst_peg_res_mpres_kode', $kode_residen[$row_residen]);
										$this->db->set('tppres_nama', $value_residen);
										$this->db->set('tppres_lastupdate', 'NOW()', FALSE);
										$this->db->set('tppres_userupdate', $this->session->userdata('userid'));
										$this->db->set('tr_pelaksana_ply_tpply_id', $kode_trans_pelaksana);
										$this->db->insert('trans_pelaksana_ply_residen');
									}
								}
							}
							if (!empty($dt_is_autocharge)) {
								$this->db->set('mst_pegawai_mpg_kode_spv', $value_dokter['MST_PEG_MPG_KODE_SUPERVISI']);
								$this->db->where('tkpas_id', $dt_pelayanan['TRANS_KUNJ_PASIEN_TKPAS_ID']);
								$this->db->update('trans_kunj_pasien');
							}
						}
					}
				} 
			}
		}

		if (!empty($data['hapus_jasa'])) {
			$dt_hapus = explode(',', $data['hapus_jasa']);
			foreach ($dt_hapus as $value) {
				$this->db->where('tpply_id', $value);
				$this->db->delete('TRANS_PELAKSANA_PLY');
			}
		}

		if (!empty($data['hapus_non_jasa'])) {
			$dt_hapus_non_jasa = explode(',', $data['hapus_non_jasa']);
			foreach ($dt_hapus_non_jasa as $value) {
				$this->db->where('tpplynj_id', $value);
				$this->db->delete('TRANS_PELAKSANA_PLY_NONJASA');
			}
		}

		if ($db_kunjungan->JUMLAH_PELAYANAN == 0 || ($db_kunjungan->JUMLAH_PELAYANAN > 0 && 
				($db_kunjungan->KODE_STATUS_PELAYANAN == '05' || $db_kunjungan->KODE_STATUS_PELAYANAN == '06'))) {
			$this->db->set('ref_status_kunj_kode_ply', (!empty($db_kunjungan->JUMLAH_PELAYANAN)) ? '07':'05');
			$this->db->where('tskpas_noreg', $db_kunjungan->NOREG);
			$this->db->update('trans_status_kunj_pasien');
		}

		if ($this->db->trans_status() === TRUE && $response['sukses'] === true) {
			$this->db->trans_commit();
			array_splice($response['msg'], 0, 0, 'Data berhasil disimpan/diubah');
			if (!empty($db_kunjungan->IS_JAMINAN) &&  !empty($dt_is_autocharge)) {
				$resultBayarAutoCharge = $this->updateBayarAutoCharge($db_kunjungan, $dt_id_autocharge_lama);

				if(!empty($resultBayarAutoCharge['msg'])) {
					$response['msg'] = $response['msg'] . '.<br>Perhatian: ' . $resultBayarAutoCharge['msg'];
				}
			}
		} else {
			$this->db->trans_rollback();
			array_splice($response['msg'], 0, 0, 'Data gagal disimpan/diubah');
		}

		return $response;
	}

	public function updateBayarAutoCharge($db_kunjungan, $dt_autocharge){
		$response = array(
			'msg' => '' 
		);
		$db_bayar = $this->getTransBayarAutoCharge($dt_autocharge);
		$db_tagihan = $this->getResumeTagihanByNoreg($db_kunjungan->NOREG);
		$db_rekening = $this->map_rekening_unit($db_kunjungan->KODE_UNIT_INSTALASI);

		if(!$db_rekening) {
			$response['msg'] = 'Map rekening unit belum disetting.';

			return $response;
		}
		if($db_bayar !== FALSE && $db_rekening !== FALSE){
			$db_bayar = $db_bayar->row();
			$db_rekening = $db_rekening ->row();
			$pack_batal= $this->ora_call_procedure("BAYAR.BATAL_BAYAR_TGH", array(
				":pNoReg" => $db_bayar->TPBYR_NOREG,
				":pNobayar" => $db_bayar->TPBYR_NOBAYAR,
				":pJenisByr" => $db_bayar->TPBYR_JENIS_PEMBAYARAN,
				":pIdKunj" => $db_bayar->TRANS_KUNJ_PASIEN_TKPAS_ID,
				":pRefAlasan" => "99",
				":pKetBatal" => "ubah data auto charge",
				":pUserId" => $this->session->userdata('userid'),
				":o_out" => ""
			));
			if ($pack_batal != '1') {
				$response['msg'] = 'Gagal batal bayar.';
			}else{
				$this->ora_call_procedure('PACK_PELAYANAN.P_HITUNG_TAGIHAN', array(':pNoreg' => $db_kunjungan->KODE_KUNJUNGAN));
				$this->ora_call_procedure('PACK_PERHITUNGAN_PAKET.P_HITUNG_TAGIHAN_PAKET', array(':jenisPly' => $db_kunjungan->KODE_JENIS_PELAYANAN, ':pNoReg' => $db_kunjungan->NOREG, ':pReturn' => ''));
				if($db_tagihan){
					$db_tagihan = $db_tagihan->row();
					if ($db_tagihan->TOTAL_TAGIHAN_BAYAR == 1) {
						$response['msg'] = 'Ada tagihan yang harus dibayar pasien, silahkan cek di modul pembayaran.';
					}else{
						$this->ora_call_procedure('BAYAR.BAYAR_TGH', array(
							':pNoReg' =>$db_bayar->TPBYR_NOREG,
							':pNoRM' => $db_kunjungan->NORM,
							':pIdKunj' => $db_bayar->TRANS_KUNJ_PASIEN_TKPAS_ID,
							':pNorek' => $db_rekening->KODE_REKENING,
							':pJenisByr' => JENIS_BAYAR_LUNAS,
							':pTipeByr' => TIPE_BAYAR_TUNAI,
							':pKodeByr' => STATUS_PASIEN_LUNAS,
							':pNamaByr' => $db_kunjungan->NAMA_PASIEN,
							':pNoSlip' => NULL,
							':pCharge' => 0,
							':pJmlByr' => 0,
							':pByrTot' => 0,
							':pBank' => NULL,
							':pJnsKartu' => NULL,
							':pNamaKartu' => NULL,
							':pNoKartu' => NULL,
							':pNoRef' => NULL,
							':pIdKasir' => NULL,
							':pUserId' => !empty($db_bayar->TPBYR_USERUPDATE) ? $db_bayar->TPBYR_USERUPDATE : $db_bayar->TPBYR_USERINSERT,
							':pSubPoli' => $db_kunjungan->KODE_UNIT_INSTALASI,
							':pWaktuByr' => date('d-m-Y H:i:s'),
							':pKeterangan' => 'ubah auto charge tindakan',
							':o_out' => ''
						));
					}
				}

			}
		}
		return $response;
	}

	public function getResumeTagihanByNoreg($noreg){
		$query = $this->db->query("
			SELECT TTT.TTOTTGH_NOREG
				,SUM(COALESCE(TTT.TTOTTGH_TOTAL_TAG_HARUS_BYR, 0)) AS TOTAL_TAGIHAN_BAYAR
			FROM TRANS_TOTAL_TAGIHAN TTT
			WHERE TTT.TTOTTGH_NOREG = '$noreg'
			GROUP BY TTT.TTOTTGH_NOREG
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getPelayananByPelaksana($kode_trans_pelayanan){
		$query = $this->db->query("
			SELECT TPP.MST_PRODUK_MPRO_KODE
				,TPPLY.REF_FRM_TND_RFTIND_KD
				,TPPLY.MST_PEG_MPG_KODE
			FROM TRANS_PELAYANAN_PASIEN TPP
			INNER JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
			WHERE TPP.TPPAS_ID = '$kode_trans_pelayanan'
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getStatusBayarByKunjungan($kode_kunjungan){
		$query = $this->db->query("
			SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
				,TKP.TKPAS_NOREG AS NOREG
				,TKP.TKPAS_NOMR AS NORM
				,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_JENIS_PELAYANAN
				,TSKP.REF_STATUS_KUNJ_KODE_PLY AS KODE_STATUS_PELAYANAN
				,TKP.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
				,(
					SELECT COUNT(*)
					FROM TRANS_PELAYANAN_PASIEN TPP
					INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
					WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
						AND MP.REF_KATEGORI_PLY_RKPL_KODE = '1'
						AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					) AS JUMLAH_PELAYANAN
				,MP.MPAS_NAMA AS NAMA_PASIEN
				,(
					SELECT COUNT(*)
					FROM TRANS_CARA_BAYAR TCB
					INNER JOIN MAP_CARA_BAYAR_INACBG MCBI ON MCBI.REF_CR_BYR_RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
						AND COALESCE(MCBI.MCBINA_ISAKTIF, '0') = '1'
					WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					) AS IS_JAMINAN
			FROM TRANS_KUNJ_PASIEN TKP
			LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
			WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
				AND TKP.TKPAS_ID = '$kode_kunjungan'	
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getTransBayarAutoCharge($kode_trans_pelayanan){
		$query = $this->db->query("
			SELECT DISTINCT TP.*
			FROM TRANS_TAGIHAN TG
			JOIN TRANS_PEMBAYARAN TP ON TP.TPBYR_NOBAYAR = TG.TTGH_TPBYR_NOBAYAR
				AND TP.TPBYR_ISBATAL = '0'
			WHERE TG.TRANS_PLY_PASIEN_TPPAS_ID = '$kode_trans_pelayanan'
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function delete_general_pelaksana($param) {
		$response = array(
			'valid' => false,
			'sukses' => true,
			'msg' => '',
			'report' => array()
		);

		$this->db->trans_begin();

		//part jasa
		if (!empty($param['kode_jasa']) && $response['sukses'] === true) {
			$i = 0;
			while ($i < count($param['kode_jasa']) && $response['sukses'] === true) {
				$this->db->where('tpply_id', $param['kode_jasa'][$i]);
				$this->db->delete('TRANS_PELAKSANA_PLY');
				if ($this->db->affected_rows() > 0) {
					array_push($response['report'], 'Data transaksi pelaksana jasa berhasil dihapus baris ke-' . $i);
				} else {
					$response['sukses'] = false;
					array_push($response['report'], 'Data transaksi pelaksana jasa gagal dihapus baris ke-' . $i);
					break;
				}
				$i++;
			}
		}

		//part non jasa
		if (!empty($param['kode_non_jasa']) && $response['sukses'] === true) {
			$j = 0;
			while ($j < count($param['kode_non_jasa']) && $response['sukses'] === true) {
				$this->db->where('tpplynj_id', $param['kode_non_jasa'][$j]);
				$this->db->delete('TRANS_PELAKSANA_PLY_NONJASA');
				if ($this->db->affected_rows() > 0) {
					array_push($response['report'], 'Data transaksi pelaksana non jasa berhasil dihapus baris ke-' . $j);
				} else {
					$response['sukses'] = false;
					array_push($response['report'], 'Data transaksi pelaksana non jasa gagal dihapus baris ke-' . $j);
					break;
				}
				$j++;
			}
		}

		if ($this->db->trans_status() === true && $response['sukses'] === true) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}

	public function load_general_data_hist_divisi($param) {
		$where = "";
		if (!empty($_POST['kode_hist_sub_instalasi'])) {
			$array_kode_hist_sub_instalasi = explode(',', $param['kode_hist_sub_instalasi']);
			$where .= " WHERE TDP.TDP_ID IN ('" . implode("','", $array_kode_hist_sub_instalasi) . "') ";
		}
		$query = $this->db->query("
            SELECT TDP.TDP_ID AS KODE_HIST_DIVISI
                    ,TDP.TRANS_KUNJ_PAS_TKPAS_ID AS KODE_KUNJUNGAN
                    ,TDP.TDP_NOREG AS NOREG
                    ,TDP.TDP_NOMR AS NORM
                    ,TDP.TRANS_PLY_PAS_TPPAS_ID AS KODE_PELAYANAN
                    ,MDP.MDPLY_KODE AS KODE_DIVISI
                    ,MDP.MST_UNIT_INS_MINS_KODE AS KODE_INSTALASI
                    ,MDP.MDPLY_NAMA AS NAMA_DIVISI
                    ,TDP.TDP_USERUPDATE AS USER_UPDATE
            FROM MST_DIVISI_PELAYANAN MDP
            LEFT JOIN TRANS_DIVISI_PASIEN TDP ON TDP.MST_DIV_PLY_MDPLY_KODE = MDP.MDPLY_KODE " . $where . "
            ORDER BY TDP.TDP_ID ASC
        ");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function save_general_auto_logbook($data) {
		$response = array(
			'sukses' => true,
			'msg' => '',
			'error' => '',
			'report' => array()
		);
		$this->db->trans_begin();
		if (!empty($data)) {
			//part data logbook
			foreach ($data as $key => $value) {
				if ($response['sukses'] === true) {

					$TLB_ID = NULL;
					$TLB_IS_VERIF = NULL;

					//part check update transaksi
					if (!empty($value['TPPLY_ID'])) {

						//part check transaksi pelaksana
						$data_result_pelaksana = $this->db->query("
                        SELECT TPPLY.MST_PEG_MPG_KODE
                        FROM TRANS_PELAKSANA_PLY TPPLY
                        WHERE TPPLY.TPPLY_ID = '" . $value['TPPLY_ID'] . "'
                    ")->row();

						//part check transaksi logbook
						if ($data_result_pelaksana) {
							$data_result_logbook = $this->db->query("
                            SELECT TL.TLB_ID
                                    ,COALESCE(TL.TLB_IS_VERIF, 0) AS TLB_IS_VERIF
                            FROM TRANS_LOGBOOK TL
                            WHERE TL.TLB_SOURCE_DATA = '1'
                                    AND TL.TRANS_KUNJ_PAS_TKPAS_ID = '" . $value['TRANS_KUNJ_PAS_TKPAS_ID'] . "'
                                    AND TL.MST_KEG_LOGB_MKL_KODE = '" . $value['MST_KEG_LOGB_MKL_KODE'] . "'
                                    AND TO_CHAR(TL.TLB_TANGGAL, 'DD-MM-YYYY HH24:MI:SS') = '" . $value['TLB_TANGGAL'] . "'
                                    AND TL.MST_PEGAWAI_MPG_KODE= '" . $data_result_pelaksana->MST_PEG_MPG_KODE . "'    
                                    LIMIT 1 -- AND ROWNUM removed
                            ORDER BY TL.TLB_ID DESC
                        ")->row();
							if ($data_result_logbook) {
								$TLB_ID = $data_result_logbook->TLB_ID;
								$TLB_IS_VERIF = $data_result_logbook->TLB_IS_VERIF;
							}
						}
					}

					//part insert & update transaksi logbook & delete
					if (intval($TLB_IS_VERIF) !== 1) {
						if (!empty($value['MST_PEGAWAI_MPG_KODE'])) {
							if (!empty($value['MST_KEG_LOGB_MKL_KODE'])) {
								if (!empty($value['TRANS_KUNJ_PAS_TKPAS_ID'])) {
									if (!empty($value['TLB_TANGGAL'])) {

										//part case transaksi insert & update
										if (intval($value['TPPAS_STATUS_BATAL']) !== 1) {
											$this->db->set("tlb_tanggal", "TO_DATE('" . $value['TLB_TANGGAL'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
											$this->db->set('mst_pegawai_mpg_kode', $value['MST_PEGAWAI_MPG_KODE']);
											$this->db->set('mst_peg_res_mpres_kode', $value['MST_PEG_RES_MPRES_KODE']);
											$this->db->set('tlb_nama_pegawai', $value['TLB_NAMA_PEGAWAI']);
											$this->db->set('mst_unit_inst_mins_kode', $value['MST_UNIT_INST_MINS_KODE']);
											$this->db->set('mst_unit_msu_kode', $value['MST_UNIT_MSU_KODE']);
											$this->db->set('mst_ruang_msr_kode', $value['MST_RUANG_MSR_KODE']);
											$this->db->set('mst_kmr_rwt_mkrwt_kode', $value['MST_KMR_RWT_MKRWT_KODE']);
											$this->db->set('trans_kunj_pas_tkpas_id', $value['TRANS_KUNJ_PAS_TKPAS_ID']);
											$this->db->set('mst_keg_logb_mkl_kode', $value['MST_KEG_LOGB_MKL_KODE']);
											$this->db->set('tlb_nama_kegiatan', $value['TLB_NAMA_KEGIATAN']);
											$this->db->set('tlb_keterangan_kegiatan', $value['TLB_KETERANGAN_KEGIATAN']);
											$this->db->set('tlb_is_verif', $value['TLB_IS_VERIF']);
											$this->db->set('mst_peg_mpg_kode_verif', $value['MST_PEG_MPG_KODE_VERIF']);
											$this->db->set('tlb_lastupdate', $value['TLB_LASTUPDATE'], FALSE);
											$this->db->set('tlb_userupdate', $value['TLB_USERUPDATE']);
											if (!empty($value['TLB_TANGGAL_AKHIR'])) {
												$this->db->set("tlb_tanggal_akhir", "TO_DATE('" . $value['TLB_TANGGAL_AKHIR'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
											} else {
												$this->db->set('tlb_tanggal_akhir', $value['TLB_TANGGAL_AKHIR']);
											}
											if (!empty($value['TLB_TANGGAL_VERIF'])) {
												$this->db->set("tlb_tanggal_verif", "TO_DATE('" . $value['TLB_TANGGAL_VERIF'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
											} else {
												$this->db->set('tlb_tanggal_verif', $value['TLB_TANGGAL_VERIF']);
											}
											$this->db->set('tlb_qty', $value['TLB_QTY']);
											$this->db->set('ref_lvl_kesltn_rlk_kode', $value['REF_LVL_KESLTN_RLK_KODE']);
											$this->db->set('ref_lvl_prioritas_rlp_kode', $value['REF_LVL_PRIORITAS_RLP_KODE']);
											$this->db->set('tlb_source_data', $value['TLB_SOURCE_DATA']);
											$this->db->set('tlb_id_source', $value['TLB_ID_SOURCE']);
											$this->db->set('tlb_output', $value['TLB_OUTPUT']);
										}
										if (!empty($TLB_ID)) {
											$this->db->where('tlb_id', $TLB_ID);
											if (intval($value['TPPAS_STATUS_BATAL']) !== 1) {
												$this->db->update('trans_logbook');
											} else {
												$this->db->delete('TRANS_LOGBOOK');
											}
										} else {
											$TLB_ID = $this->ora_get_sequence('SC_TRANS_LOGBOOK');
											$this->db->set('tlb_id', $TLB_ID, FALSE);
											$this->db->insert('trans_logbook');
										}
										if ($this->db->affected_rows() > 0) {
											array_push($response['report'], 'Data transaksi berhasil disimpan/diubah baris ke -' . $key);
										} else {
											$response['sukses'] = false;
											array_push($response['report'], 'Data transaksi gagal disimpan/diubah baris ke -' . $key);
											break;
										}
									} else {
										$response['sukses'] = false;
										array_push($response['report'], 'Data transaksi tidak valid (tanggal kegiatan kosong) baris ke -' . $key);
									}
								} else {
									$response['sukses'] = false;
									array_push($response['report'], 'Data transaksi tidak valid (kode kunjungan kosong) baris ke -' . $key);
								}
							} else {
								$response['sukses'] = false;
								array_push($response['report'], 'Data transaksi tidak valid (kode kegiatan kosong) baris ke -' . $key);
							}
						} else {
							$response['sukses'] = false;
							array_push($response['report'], 'Data transaksi tidak valid (kode pegawai kosong) baris ke -' . $key);
						}
					}
				}
			}
		}
		if ($this->db->trans_status() === true && $response['sukses'] === true) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}
	
	# n_n
	# 03/02/2025
	# Pengurutan tindakan dokter by no urut pelaksana
	
	public function load_data_tindakan_medis($param) {
		$where = '';
		if (!empty($param['kode_ruang'])) {
			$where .= " AND COALESCE(MR.MST_UNIT_INST_MINS_KD_REF, TPP.MST_UNIT_INSTALASI_MINS_KODE) LIKE '" . $param['kode_ruang'] . "%' ";
		}
		$query = $this->db->query("
            SELECT *
            FROM (
                    SELECT MAIN_TPP.*
                            ,SUB_TPP.TPPAS_HARGA
                    FROM (
                            SELECT TPPLY.MST_PEG_MPG_KODE
                                    ,TPP.MST_PRODUK_MPRO_KODE
                                    ,MPRO_NAMA
                                    ,MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG AS MPG_NAMA
									,CASE
										WHEN TPPLY.REF_FRM_TND_RFTIND_KD IN('01','02') THEN TPPLY.TPPLY_URUTAN_PELAKSANA 
										ELSE NULL 
									END NO_URUT
                                    ,SUM(TPP.TPPAS_QTY) AS TPPAS_QTY
                            FROM TRANS_PELAYANAN_PASIEN TPP
                            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
                            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                            LEFT JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
                            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
                            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0  " . $where . "
                                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'
                            GROUP BY TPPLY.MST_PEG_MPG_KODE
                                    ,TPP.MST_PRODUK_MPRO_KODE
                                    ,MPRO.MPRO_NAMA
                                    ,MPG.MPG_NAMA
                                    ,MPG.MPG_GELAR_DEPAN
                                    ,MPG.MPG_GELAR_BELAKANG
									,CASE
										WHEN TPPLY.REF_FRM_TND_RFTIND_KD IN('01','02') THEN TPPLY.TPPLY_URUTAN_PELAKSANA 
										ELSE NULL 
									END
                            ORDER BY TPP.MST_PRODUK_MPRO_KODE ASC
                            ) MAIN_TPP
                    LEFT JOIN (
                            SELECT SUM(TPP.TPPAS_HARGA) AS TPPAS_HARGA
                                    ,TPP.MST_PRODUK_MPRO_KODE
                            FROM TRANS_PELAYANAN_PASIEN TPP
                            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
                            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0  " . $where . "
                                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'
                            GROUP BY TPP.MST_PRODUK_MPRO_KODE
                            ORDER BY TPP.MST_PRODUK_MPRO_KODE ASC
                            ) SUB_TPP ON SUB_TPP.MST_PRODUK_MPRO_KODE = MAIN_TPP.MST_PRODUK_MPRO_KODE
                    WHERE MAIN_TPP.MST_PEG_MPG_KODE IS NOT NULL

                    UNION

                    SELECT MAIN_TPP.*
                            ,SUB_TPP.TPPAS_HARGA
                    FROM (
                            SELECT TPPLY.MST_PEG_MPG_KODE
                                    ,TPP.MST_PRODUK_MPRO_KODE
                                    ,MPRO_NAMA
                                    ,MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG AS MPG_NAMA
									,CASE
										WHEN TPPLY.REF_FRM_TND_RFTIND_KD IN('01','02') THEN TPPLY.TPPLY_URUTAN_PELAKSANA 
										ELSE NULL 
									END NO_URUT
                                    ,SUM(TPP.TPPAS_QTY) AS TPPAS_QTY
                            FROM TRANS_PELAYANAN_PASIEN TPP
                            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
                            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                            LEFT JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
                            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPPLY.MST_PEG_MPG_KODE
                            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0  " . $where . "
                                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'
                            GROUP BY TPPLY.MST_PEG_MPG_KODE
                                    ,TPP.MST_PRODUK_MPRO_KODE
                                    ,MPRO.MPRO_NAMA
                                    ,MPG.MPG_NAMA
                                    ,MPG.MPG_GELAR_DEPAN
                                    ,MPG.MPG_GELAR_BELAKANG
									,CASE
										WHEN TPPLY.REF_FRM_TND_RFTIND_KD IN('01','02') THEN TPPLY.TPPLY_URUTAN_PELAKSANA 
										ELSE NULL 
									END
                            -- ORDER BY TPP.MST_PRODUK_MPRO_KODE ASC
							ORDER BY TPPLY.TPPLY_URUTAN_PELAKSANA ASC
                            ) MAIN_TPP
                    LEFT JOIN (
                            SELECT SUM(TPP.TPPAS_HARGA) AS TPPAS_HARGA
                                    ,TPP.MST_PRODUK_MPRO_KODE
                            FROM TRANS_PELAYANAN_PASIEN TPP
                            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
                            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                            WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 0 " . $where . "
                                    AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'
                            GROUP BY TPP.MST_PRODUK_MPRO_KODE
                            ORDER BY TPP.MST_PRODUK_MPRO_KODE ASC
                            ) SUB_TPP ON SUB_TPP.MST_PRODUK_MPRO_KODE = MAIN_TPP.MST_PRODUK_MPRO_KODE
                    WHERE MAIN_TPP.MST_PEG_MPG_KODE IS NULL 
                    )
            -- ORDER BY MST_PRODUK_MPRO_KODE ASC  
			ORDER BY MST_PRODUK_MPRO_KODE,NO_URUT ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_fungsi_master_ruang($param) {
		$where = "";
		if (!empty($param['kode_unit_instalasi'])) {
			$where .= " AND MR.MSR_KODE = '" . $param['kode_unit_instalasi'] . "' ";
		}
		$query = $this->db->query("
            SELECT MR.REF_FUNGSI_RUANG_RFR_KODE AS KODE_FUNGSI_RUANG
            FROM MST_RUANG MR 
            WHERE COALESCE(MR.MSR_ISAKTIF, 0) = 1 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_pagination_tindakan($param) {
		$where = "";

		if (!empty($param['kode_bulan'])) {
			$where .= " AND TO_CHAR(TPP.TPPAS_TGL_PLY, 'MM') = '" . $param['kode_bulan'] . "' ";
		}

		$query = $this->db->query("
            SELECT TPP.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
                    ,COUNT(TPP.TRANS_KUNJ_PASIEN_TKPAS_ID) AS JUMLAH
            FROM TRANS_PELAYANAN_PASIEN TPP
            INNER JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            WHERE MPRO.REF_KATEGORI_PLY_RKPL_KODE = '1'
            AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' " . $where . "
            GROUP BY TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
        ");

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_data_jenis_diagnosa($param) {
		$where = "";

		if (!empty($param['kode_jenis_diagnosa'])) {
			$where .= " AND RJD.RJDIAG_KODE = '" . $param['kode_jenis_diagnosa'] . "' ";
		}

		$query = $this->db->query("
            SELECT RJD.RJDIAG_KODE AS KODE
                    ,RJD.RJDIAG_NAMA AS NAMA
            FROM REF_JENIS_DIAGNOSA RJD
            WHERE COALESCE(RJD.RJDIAG_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY RJD.RJDIAG_KODE ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_map_produk_icd9($param) {
		$where = "";

		if (!empty($param['kode_produk'])) {
			$where .= " AND MPI9.MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "' ";
		}

		$query = $this->db->query("
            SELECT MPI9.MST_ICD9CM_MICD9CM_KODE AS KODE_ICD9 
                    ,MICD9.ICD9CM_KETERANGAN AS KET_ICD9
            FROM MAP_PRODUK_ICD_9CM MPI9
            INNER JOIN  MST_ICD9CM MICD9 ON MICD9.ICD9CM_KODE = MPI9.MST_ICD9CM_MICD9CM_KODE
            WHERE COALESCE(MPI9.MPI9CM_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY MICD9.ICD9CM_KETERANGAN ASC 
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_bukti_pembayaran($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		if (!empty($param['no_bayar'])) {
			$where .= " AND TP.TPBYR_NOBAYAR = '" . $param['no_bayar'] . "' ";
		}

		$query = $this->db->query("
            SELECT TP.TPBYR_NOBAYAR AS NO_BAYAR
                    ,TP.TPBYR_NOREG AS NOREG
                    ,TP.TPBYR_NOMR AS NORM
                    ,TO_CHAR(TP.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_BAYAR
                    ,TP.TPBYR_JENIS_PEMBAYARAN AS JENIS_BAYAR
                    ,CASE 
                            WHEN TP.TPBYR_JENIS_PEMBAYARAN = " . JENIS_BAYAR_LUNAS . "
                                    THEN 'Pelunasan'
                            WHEN TP.TPBYR_JENIS_PEMBAYARAN = " . JENIS_BAYAR_RETUR . "
                                    THEN 'Retur'
                            ELSE 'Uang Muka'
                            END NAMA_JENIS_BAYAR
                    ,TP.TPBYR_NAMA_PEMBAYAR AS NAMA_BAYAR
                    ,TP.TPBYR_TIPE_PEMBAYARAN AS TIPE_BAYAR
                    ,CASE 
                            WHEN TP.TPBYR_TIPE_PEMBAYARAN = " . TIPE_BAYAR_TUNAI . "
                                    THEN 'Tunai'
                            WHEN TP.TPBYR_TIPE_PEMBAYARAN = " . TIPE_BAYAR_NONTUNAI . "
                                    THEN 'Non Tunai'
                            ELSE 'Deposit'
                            END NAMA_TIPE_BAYAR
                    ,TP.TPBYR_NO_KARTU AS NO_KARTU
                    ,TP.TPBYR_PEMILIK_KARTU AS PEMILIK_KARTU
                    ,TP.TPBYR_NOREF AS NO_REFERENSI
                    ,TP.TPBYR_NOSLIP AS NO_SLIP
                    ,TP.TPBYR_TOTAL_BAYAR AS TOTAL_BAYAR
                    ,TP.TPBYR_CHARGE AS CHARGE
                    ,TP.TPBYR_TOTAL_ALL AS TOTAL_ALL
                    ,TP.MST_BANK_MBA_KODE AS KODE_BANK
                    ,MB.MBA_NAMA AS NAMA_BANK
                    ,TP.MST_REKENING_MREK_KODE AS KODE_REKENING
                    ,TP.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
                    ,TP.TPBYR_KETERANGAN AS KETERANGAN
                    ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
                    ,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
                    ,MP.MPAS_ALAMAT AS ALAMAT
                    ,INITCAP(MP.MPAS_ALAMAT) || CASE 
                            WHEN MP.MPAS_RT IS NOT NULL
                                    THEN ' RT.' || MP.MPAS_RT
                            ELSE ''
                            END || CASE 
                            WHEN MP.MPAS_RW IS NOT NULL
                                    THEN '/' || MP.MPAS_RW
                            ELSE ''
                            END || CASE 
                            WHEN MP.REF_KELURAHAN_RKL_KODE IS NOT NULL
                                    THEN ' ' || RKL.RKL_NAMA
                            ELSE ''
                            END || CASE 
                            WHEN MP.REF_KECAMATAN_RKC_KODE IS NOT NULL
                                    THEN ' ' || RKC.RKC_NAMA
                            ELSE ''
                            END || CASE 
                            WHEN MP.REF_KOTAKAB_RKO_KODE IS NOT NULL
                                    THEN ' ' || RKO.RKO_NAMA
                            ELSE ''
                            END || CASE 
                            WHEN MP.REF_PROPINSI_RPR_KODE IS NOT NULL
                                    THEN ' ' || RPR.RPR_NAMA
                            ELSE ''
                            END AS ALAMAT_LENGKAP
                    ,TCB.REF_CR_BYR_RCB_KODE AS KODE_CARA_BAYAR
                    ,RCB.RCB_NAMA AS NAMA_CARA_BAYAR
                    ,TCB.TCBYR_NOPST AS NO_PESERTA
                    ,TCB.TCBYR_NOSJP AS NO_SJP
                    ,TCB.REF_GOL_PESERTA_RGP_KODE AS KODE_GOL_PESERTA
                    ,RGP.RGP_NAMA AS NAMA_GOL_PESERTA
                    ,MUI.MINS_PARENT AS KODE_UNIT_INSTALASI
                    ,MUIP.MINS_NAMA AS NAMA_UNIT_INSTALASI
                    ,TKP.MST_UNIT_INSTALASI_MINS_KODE AS KODE_SUB_UNIT_INSTALASI
                    ,MUI.MINS_NAMA AS NAMA_SUB_UNIT_INSTALASI
                    ,TTO.REF_KELAS_RKLS_KODE_JMN AS KODE_KELAS_JMN
                    ,RK_JMN.RKLS_NAMA AS NAMA_KELAS_JMN
                    ,CASE 
                            WHEN RK_TAG.RKLS_TINGKAT > RK_JMN.RKLS_TINGKAT
                                    THEN 'Naik Kelas'
                            WHEN RK_TAG.RKLS_TINGKAT = RK_JMN.RKLS_TINGKAT
                                    THEN 'Sesuai Hak'
                            WHEN RK_TAG.RKLS_TINGKAT < RK_JMN.RKLS_TINGKAT
                                    THEN 'Turun Kelas'
                            ELSE 'Sesuai Hak'
                            END NAMA_STATUS_KELAS
                    ,COALESCE(RK_TKP.RKLS_PARENT, RK_TKP.RKLS_KODE) AS KODE_KELAS
                    ,COALESCE(RKP_TKP.RKLS_NAMA, RK_TKP.RKLS_NAMA) AS NAMA_KELAS
                    ,CASE 
                            WHEN COALESCE(TP.TPBYR_ISBATAL, 0) = 1
                                    THEN TP.TPBYR_USERBATAL
                            ELSE COALESCE(TP.TPBYR_USERUPDATE, TP.TPBYR_USERINSERT)
                            END AS KODE_USER
                    ,MU.MU_USERNAME AS NAMA_USER
                    ,MU.MU_NAMALENGKAP AS NAMA_USER_LENGKAP
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN REF_KELAS RK_TKP ON RK_TKP.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
            LEFT JOIN REF_KELAS RKP_TKP ON RKP_TKP.RKLS_KODE = RKP_TKP.RKLS_PARENT
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUIP ON MUIP.MINS_KODE = MUI.MINS_PARENT
            LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            LEFT JOIN REF_KELURAHAN RKL ON RKL.RKL_KODE = MP.REF_KELURAHAN_RKL_KODE
            LEFT JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = MP.REF_KECAMATAN_RKC_KODE
            LEFT JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = MP.REF_KOTAKAB_RKO_KODE
            LEFT JOIN REF_PROPINSI RPR ON RPR.RPR_KODE = MP.REF_PROPINSI_RPR_KODE
            LEFT JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN MST_USER MU ON MU.MU_USERID = CASE 
                            WHEN COALESCE(TP.TPBYR_ISBATAL, 0) = 1
                                    THEN TP.TPBYR_USERBATAL
                            ELSE COALESCE(TP.TPBYR_USERUPDATE, TP.TPBYR_USERINSERT)
                            END
            LEFT JOIN MST_BANK MB ON MB.MBA_KODE = TP.MST_BANK_MBA_KODE
            LEFT JOIN MST_REKENING MR ON MR.MREK_KODE = TP.MST_REKENING_MREK_KODE
            LEFT JOIN TRANS_CARA_BAYAR TCB ON TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    AND COALESCE(TCB.TCBYR_NO_URUT, 0) = 1
            LEFT JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
            LEFT JOIN REF_GOL_PESERTA RGP ON RGP.RGP_KODE = TCB.REF_GOL_PESERTA_RGP_KODE
            LEFT JOIN TRANS_TOTAL_TAGIHAN TTO ON TTO.TTOTTGH_NOREG = TCB.TCBYR_NOREG
                    AND TTO.TRANS_CARA_BAYAR_TCBYR_ID = TCB.TCBYR_ID
            LEFT JOIN REF_KELAS RK_TAG ON RK_TAG.RKLS_KODE = TTO.REF_KELAS_RKLS_KODE_TAG
            LEFT JOIN REF_KELAS RK_JMN ON RK_JMN.RKLS_KODE = TTO.REF_KELAS_RKLS_KODE_JMN
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND COALESCE(TP.TPBYR_ISBATAL, 0) = 0 " . $where . "
            ORDER BY TP.TPBYR_TGL_BAYAR DESC            
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	function load_general_catatan_cathlab($kode_wo){
		$query = $this->db->query("
			SELECT
			TCRC.TCRC_ID AS ID_CATATAN_CATHLAB,
			TCRC.TRANS_WO_OPERASI_TWOPR_ID AS TRANS_WO_OPERASI,
			TCRC.REF_MEDIA_KONT_CATH_RMKC_KODE AS MEDIA_KONTRAS_CATHLAB,
			RMKC.RMKC_NAMA AS MEDIA_KONTRAS_CATHLAB_TEXT,
			TCRC.TCRC_NILAI AS NILAI
			FROM TRANS_CATATAN_RADIO_CATHLAB TCRC
			LEFT JOIN REF_MEDIA_KONTRAS_CATHLAB RMKC ON RMKC.RMKC_KODE = TCRC.REF_MEDIA_KONT_CATH_RMKC_KODE
			WHERE TCRC.TRANS_WO_OPERASI_TWOPR_ID = $kode_wo
			ORDER BY RMKC.RMKC_NO_URUT_TAMPIL
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_general_gas_medis($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT TPP.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
                    ,TPP.TPPAS_ID AS KODE_PELAYANAN 
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY') AS TANGGAL_PELAYANAN
                    ,TO_CHAR(TPP.TPPAS_TGL_PLY, 'HH24:MI:SS') AS JAM_PELAYANAN
                    ,TPP.TRANS_RUANG_RAWAT_TRRWT_ID AS KODE_RUANG_RAWAT
                    ,COALESCE(TRR.TRRWT_ISTITIP, 0)  AS IS_TITIP
                    ,CASE WHEN TPP.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL	
                                    THEN
                                            CASE WHEN COALESCE(TRR.TRRWT_ISTITIP, 0) = 1
                                                            THEN TRR.REF_KLS_RLKS_KODE_TITIP
                                                            ELSE TRR.REF_KELAS_RKLS_KODE
                                                            END
                                    ELSE TKP.REF_KELAS_RKLS_KODE
                                    END KODE_KELAS

                    ,CASE WHEN TPP.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL
                                    THEN
                                            CASE WHEN COALESCE(TRR.TRRWT_ISTITIP, 0) = 1
                                                            THEN RKT_TRR.RKLS_NAMA
                                                            ELSE RK_TRR.RKLS_NAMA
                                                            END
                                    ELSE RK_TKP.RKLS_NAMA
                                    END NAMA_KELAS
                    ,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
                                    THEN TRR.MST_RUANG_MSR_KODE
                                    ELSE TPP.MST_UNIT_INSTALASI_MINS_KODE
                                    END KODE_UNIT
                    ,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
                                    THEN MR.MSR_NAMA
                                    ELSE MUI.MINS_NAMA
                                    END NAMA_UNIT
                    ,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
                                    THEN TRR.MST_KMR_RWT_MKRWT_KODE
                                    ELSE NULL
                                    END KODE_KAMAR 
                    ,CASE WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
                                    THEN MKR.MKRWT_NAMA
                                    ELSE NULL
                                    END NAMA_KAMAR   
                    ,TPP.MST_PRODUK_MPRO_KODE AS KODE_PRODUK					
                    ,MPRO.MPRO_NAMA AS NAMA_PRODUK	 
                    ,COALESCE(TPP.TPPAS_QTY, 0) AS QTY 
                    ,TPP.TPPAS_HARGA AS HARGA
                    ,COALESCE(TPP.TPPAS_STATUS_BATAL, 0) AS KODE_STATUS_BATAL  
                    ,TPP.REF_ALASAN_RALS_KODE AS KODE_ALASAN_BATAL 
                    ,RA.RALS_NAMA AS NAMA_ASALAN_BATAL		
                    ,INITCAP(TPP.TPPAS_KET_BATAL) AS KET_BATAL
                    ,CASE WHEN COALESCE(TPP.TPPAS_STATUS_BATAL, 0) = 1
                                    THEN TPP.TPPAS_USERBATAL
                                    ELSE COALESCE(TPP.TPPAS_USERUPDATE, TPP.TPPAS_USERINSERT)
                                    END USER_ID	 
                    ,'0' AS KODE_STATUS_UBAH			
            FROM TRANS_PELAYANAN_PASIEN TPP
            INNER JOIN TRANS_MR_GAS_MEDIS TMGM ON TMGM.TRANS_PELAYANAN_PAS_TPPAS_ID = TPP.TPPAS_ID
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TPP.TRANS_RUANG_RAWAT_TRRWT_ID
            LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TPP.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
            LEFT JOIN REF_KELAS RK_TKP ON RK_TKP.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
            LEFT JOIN REF_KELAS RK_TRR ON RK_TRR.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
            LEFT JOIN REF_KELAS RKT_TRR ON RKT_TRR.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TPP.REF_ALASAN_RALS_KODE
            WHERE MPRO.REF_KATEGORI_PLY_RKPL_KODE = '5' " . $where . "
            ORDER BY TPP.TPPAS_TGL_PLY ASC    
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	function save_general_catatan_cathlab($data, $aksi){
		$this->db->trans_begin();
		if(!empty($data[0]['kode_wo'] && $aksi == 'ubah')){
			$this->db->where('trans_wo_operasi_twopr_id',$data[0]['kode_wo']);
			$this->db->delete('TRANS_CATATAN_RADIO_CATHLAB');
		}
		foreach ($data as $key => $value) {
			$this->db->set('trans_wo_operasi_twopr_id',$value['kode_wo']);
			$this->db->set('ref_media_kont_cath_rmkc_kode',$value['media_kontras_catatan_cathlab']);
			$this->db->set('tcrc_nilai',$value['nilai_catatan_cathlab']);
			$this->db->set('tcrc_lastupdate', 'NOW()', FALSE);
			$this->db->set('tcrc_userupdate', $value['userid']);
			if(empty($data['id_catatan_cathlab'])){
				$id_catatan = $this->ora_get_guid();
				$this->db->set('tcrc_id', $id_catatan);
				$this->db->set('tcrc_insertdate', 'NOW()', FALSE);
				$this->db->set('tcrc_userinsert', $value['userid']);
				$this->db->insert('trans_catatan_radio_cathlab');
			}
			else{
				$this->db->where('tcrc_id', $data['id_catatan_cathlab']);
				$this->db->update('trans_catatan_radio_cathlab');
			}
			if(!($this->db->trans_status())){
				$this->db->trans_rollback();
				return FALSE;
			}
		}
		$this->db->trans_commit();
		return TRUE;
	}

	public function save_general_gas_medis($data) {
		$response = array(
			'sukses' => true,
			'msg' => ''
		);
		$this->db->trans_begin();
		if (!empty($data)) {
			$i = 0;
			while ($i < count($data) && $response['sukses'] == true) {

				//part transaksi trans_pelayanan
				if (!empty($data[$i]['TPPAS_ID'])) {
					$TPPAS_ID = $data[$i]['TPPAS_ID'];
				} else {
					$TPPAS_ID = $this->ora_get_sequence('SC_TRANS_PLY_PASIEN');
				}
				$this->db->set('trans_kunj_pasien_tkpas_id', $data[$i]['TRANS_KUNJ_PASIEN_TKPAS_ID']);
				$this->db->set('tppas_noreg', $data[$i]['TPPAS_NOREG']);
				$this->db->set('tppas_nomr', $data[$i]['TPPAS_NOMR']);
				$this->db->set('mst_produk_mpro_kode', $data[$i]['MST_PRODUK_MPRO_KODE']);
				$this->db->set('tppas_qty', $data[$i]['TPPAS_QTY']);
				$this->db->set("tppas_tgl_ply", "TO_DATE('" . $data[$i]['TPPAS_TGL_PLY'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				$this->db->set('tppas_is_cito', $data[$i]['TPPAS_IS_CITO']);
				$this->db->set('tppas_harga', $data[$i]['TPPAS_HARGA']);
				$this->db->set('mst_unit_instalasi_mins_kode', $data[$i]['MST_UNIT_INSTALASI_MINS_KODE']);
				$this->db->set('trans_ruang_rawat_trrwt_id', $data[$i]['TRANS_RUANG_RAWAT_TRRWT_ID']);
				$this->db->set('tppas_status_batal', $data[$i]['TPPAS_STATUS_BATAL']);
				$this->db->set('tppas_is_autocharge', $data[$i]['TPPAS_IS_AUTOCHARGE']);
				$this->db->set('tppas_keterangan', $data[$i]['TPPAS_KETERANGAN']);
				if (!empty($data[$i]['TPPAS_ID'])) {
					if ($data[$i]['TPPAS_STATUS_BATAL'] == '1') {
						$this->db->set('ref_alasan_rals_kode', $data[$i]['REF_ALASAN_RALS_KODE']);
						$this->db->set('tppas_ket_batal', $data[$i]['TPPAS_KET_BATAL']);
						$this->db->set('tppas_bataldate', $data[$i]['TPPAS_BATALDATE'], FALSE);
						$this->db->set('tppas_userbatal', $data[$i]['TPPAS_USERBATAL']);
					} else {
						$this->db->set('tppas_lastupdate', $data[$i]['TPPAS_LASTUPDATE'], FALSE);
						$this->db->set('tppas_userupdate', $data[$i]['TPPAS_USERUPDATE']);
					}
					$this->db->where('tppas_id', $TPPAS_ID);
					$this->db->update('trans_pelayanan_pasien');
				} else {
					$this->db->set('tppas_insertdate', $data[$i]['TPPAS_INSERTDATE'], FALSE);
					$this->db->set('tppas_userinsert', $data[$i]['TPPAS_USERINSERT']);
					$this->db->set('tppas_id', $TPPAS_ID, FALSE);
					$this->db->insert('trans_pelayanan_pasien');
				}
				if ($this->db->affected_rows() > 0) {

					//part transaksi_mr_gas_medis
					$this->db->set('tmrgm_noreg', $data[$i]['TPPAS_NOREG']);
					$this->db->set('tmrgm_nomr', $data[$i]['TPPAS_NOMR']);
					$this->db->set('mst_produk_mpro_kode', $data[$i]['MST_PRODUK_MPRO_KODE']);
					$this->db->set('tmrgm_qty', $data[$i]['TPPAS_QTY']);
					$this->db->set("tmrgm_tgl_awal", "TO_DATE('" . $data[$i]['TPPAS_TGL_PLY'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
					$this->db->set('tmrgm_harga', $data[$i]['TPPAS_HARGA']);
					$this->db->set('mst_unit_instalasi_mins_kode', $data[$i]['MST_UNIT_INSTALASI_MINS_KODE']);
					$this->db->set('trans_ruang_rawat_trrwt_id', $data[$i]['TRANS_RUANG_RAWAT_TRRWT_ID']);
					$this->db->set('tmrgm_status_batal', $data[$i]['TPPAS_STATUS_BATAL']);
					$this->db->set('trans_kunj_tmrgm_tkpas_id', $data[$i]['TRANS_KUNJ_PASIEN_TKPAS_ID']);
					$this->db->set('trans_pelayanan_pas_tppas_id', $TPPAS_ID);
					if (!empty($data[$i]['TPPAS_ID'])) {
						if ($data[$i]['TPPAS_STATUS_BATAL'] == '1') {
							$this->db->set('ref_alasan_rals_kode', $data[$i]['REF_ALASAN_RALS_KODE']);
							$this->db->set('tmrgm_ket_batal', $data[$i]['TPPAS_KET_BATAL']);
							$this->db->set('tmrgm_bataldate', $data[$i]['TPPAS_BATALDATE'], FALSE);
							$this->db->set('tmrgm_userbatal', $data[$i]['TPPAS_USERBATAL']);
						} else {
							$this->db->set('tmrgm_lastupdate', $data[$i]['TPPAS_LASTUPDATE'], FALSE);
							$this->db->set('tmrgm_userupdate', $data[$i]['TPPAS_USERUPDATE']);
						}
						$this->db->where('trans_pelayanan_pas_tppas_id', $TPPAS_ID);
						$this->db->update('trans_mr_gas_medis');
					} else {
						$this->db->set('tmrgm_insertdate', $data[$i]['TPPAS_INSERTDATE'], FALSE);
						$this->db->set('tmrgm_userinsert', $data[$i]['TPPAS_USERINSERT']);
						$TMRGM_ID = $this->ora_get_sequence('SC_TRANS_MR_GAS_MEDIS');
						$this->db->set('tmrgm_id', $TMRGM_ID, FALSE);
						$this->db->insert('trans_mr_gas_medis');
					}
					if ($this->db->affected_rows() < 1) {
						$response['sukses'] = false;
					}
				} else {
					$response['sukses'] = false;
				}
				$i++;
			}
		}
		if ($this->db->trans_status() === TRUE && $response['sukses'] === true) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}

	public function load_general_data_diagnosa_icd10($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT TMD.DTDAKHIR_ID AS KODE_TRANSAKSI
                    ,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE
                    ,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'DD-MM-YYYY') AS TANGGAL
                    ,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'HH24:MI:SS') AS JAM
                    ,TMD.DTDAKHIR_USERUPDATE AS USER_ID
                    ,TMD.MST_ICD10CD_MICD10_KD AS KODE_ICD10
                    ,COALESCE(MICD10.MICD10_PENYAKIT, '-') AS NAMA_PENYAKIT_ICD10
                    ,TMD.REF_JNS_DGNS_RJDG_KD AS KODE_JENIS_DIAGNOSA
                    ,RJD.RJDIAG_NAMA AS NAMA_JENIS_DIAGNOSA
                    ,TMD.DTDAKHIR_NOMR AS NORM
                    ,TMD.DTDAKHIR_NOREG AS NOREG
                    ,TMD.TR_KUNJ_PAS_TKPAS_ID AS KODE_KUNJUNGAN
                    ,TMD.DTDAKHIR_JENIS_KASUS AS KODE_JENIS_KASUS
                    ,CASE 
                            WHEN COALESCE(TMD.DTDAKHIR_JENIS_KASUS, 0) = 1
                                    THEN 'Baru'
                            ELSE 'Lama'
                            END NAMA_JENIS_KASUS
                    ,INITCAP(TMD.DTDAKHIR_KET_DIAG) AS KETERANGAN_DIAGNOSA
                    ,COALESCE(TMD.DTDAKHIR_ISKLAIM, 0) AS IS_KLAIM
                    ,COALESCE(TMD.DTDAKHIR_IS_INPUT_IRM, 0) AS IS_INPUT_RM
                    ,CASE 
                            WHEN COALESCE(TUMD.TUMSDIAG_STATUS_UBAH, 0) = 2
                                    THEN 1
                            ELSE 0
                            END KODE_STATUS_BATAL
                    ,'0' AS KODE_STATUS_UBAH        
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
            INNER JOIN TRANS_MR_DIAGNOSA TMD ON TMD.TR_KUNJ_PAS_TKPAS_ID = TKPU.TKPAS_ID
            LEFT JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TMD.MST_ICD10CD_MICD10_KD
            LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TMD.REF_JNS_DGNS_RJDG_KD
            LEFT JOIN (
                    SELECT TUMD.TRANS_MR_DIAG_DTDAKHIR_ID
                            ,MAX(TUMD.TUMSDIAG_ID) AS TUMSDIAG_ID
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    INNER JOIN TRANS_MR_DIAGNOSA TMD ON TMD.TR_KUNJ_PAS_TKPAS_ID = TKPU.TKPAS_ID
                    INNER JOIN TRANS_UBAH_MR_DIAGNOSA TUMD ON TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 " . $where . "
                    GROUP BY TUMD.TRANS_MR_DIAG_DTDAKHIR_ID
                    ) TBL_TUMD ON TBL_TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
            LEFT JOIN TRANS_UBAH_MR_DIAGNOSA TUMD ON TUMD.TUMSDIAG_ID = TBL_TUMD.TUMSDIAG_ID
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 " . $where . "
            ORDER BY TMD.REF_JNS_DGNS_RJDG_KD ASC    
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function simpan_data_perkiraan_inacbg($param) {
		//part check
		$query = $this->db->query("
            SELECT TKPINAPLY_ID
            FROM TRANS_KIRIM_INACBG_PLY
            WHERE TRANS_KUNJ_PAS_TKPAS_ID = '" . $param['kode_kunjungan'] . "'
        ")->row();
		//part set data
		$this->db->set('trans_kunj_pas_tkpas_id', $param['kode_kunjungan']);
		$this->db->set('tkpinaply_noreg', $param['noreg']);
		$this->db->set('tkpinaply_nomr', $param['norm']);
		$this->db->set('tkpinaply_tgl_test', 'NOW()', FALSE);
		$this->db->set('tkpinaply_no_penjaminan', $param['no_peserta']);
		$this->db->set('tkpinaply_kode_grouper', $param['kode_grouper']);
		$this->db->set('tkpinaply_tarif_inacbg', $param['tarif']);
		$this->db->set('tkpinaply_lastupdate', 'NOW()', FALSE);
		$this->db->set('tkpinaply_userupdate', $param['kode_user_id']);
		if ($query) {
			$kode_hasil_kirim = $query->TKPINAPLY_ID;
			$this->db->where('tkpinaply_id', $kode_hasil_kirim);
			$this->db->update('trans_kirim_inacbg_ply');
		} else {
			$kode_hasil_kirim = $this->ora_get_sequence('SC_TRANS_KIRIM_INACBG_PLY');
			$this->db->set('tkpinaply_id', $kode_hasil_kirim, FALSE);
			$this->db->insert('trans_kirim_inacbg_ply');
		}
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function load_tarif_inacbg($param) {
		$response = array(
			//part tingkat kelas 
			'kode_tingkat_kelas_hak' => '',
			//part standart tarif
			'tarif_kelas_1' => '',
			'tarif_kelas_2' => '',
			'tarif_kelas_3' => '',
			'selisih_kelas_1' => '',
			'selisih_kelas_2' => '',
			'selisih_kelas_3' => '',
			//perkiraan inacbg
			'kode_grouper_perkiraan' => '',
			'tarif_perkiraan' => '',
			'diagnosa_perkiraan' => '',
			//part inacbg
			'kode_grouper' => '',
			'tarif_inacbg' => '',
			'tarif_sp_proc' => '',
			'tarif_sp_drugs' => '',
			'tarif_sp_investigation' => '',
			'tarif_sp_prosthesis' => '',
			'tarif_hot' => '',
			'tarif_alkes' => '',
			'tagihan_inacbg' => '',
			'diagnosa' => '',
			'tarif_proporsi' => '',
			'total' => '',
			'msg' => ''
		);

		$grouper = $this->db->query("
                    SELECT TKPI.TKPINACBG_KODE_GROUPER
                            ,COALESCE(TKPI.TKPINACBG_TARIF_INACBG, 0) AS TKPINAPLY_TARIF_INACBG
                            ,INITCAP(COALESCE(MTI.MTINACBG_DESC, '-')) AS MTINACBG_DESC
                            ,COALESCE(MTI.MTINACBG_KLS_1, 0) AS TARIF_KELAS_1
                            ,COALESCE(MTI.MTINACBG_KLS_2, 0) AS TARIF_KELAS_2
                            ,COALESCE(MTI.MTINACBG_KLS_3, 0) AS TARIF_KELAS_3
                            ,COALESCE(COALESCE(MTI.MTINACBG_KLS_1, 0) - COALESCE(MTI.MTINACBG_KLS_2, 0), 0) AS SELISIH_KELAS_1
                            ,COALESCE(COALESCE(MTI.MTINACBG_KLS_2, 0) - COALESCE(MTI.MTINACBG_KLS_3, 0), 0) AS SELISIH_KELAS_2
                            ,COALESCE(COALESCE(MTI.MTINACBG_KLS_1, 0) - COALESCE(MTI.MTINACBG_KLS_3, 0), 0) AS SELISIH_KELAS_3
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    INNER JOIN TRANS_KIRIM_PERKIRAAN_INACBG TKPI ON TKPI.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
                    LEFT JOIN MST_TARIF_INACBG MTI ON MTI.MTINACBG_INACBG_KODE = TKPI.TKPINACBG_KODE_GROUPER
                            AND COALESCE(TKPU.TKPAS_TGL_REG, NOW()) >= MTI.MTINACBG_TGL_AWAL
                            AND COALESCE(TKPU.TKPAS_TGL_REG, NOW()) <= MTI.MTINACBG_TGL_AKHIR
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                            AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
                ");
		if ($grouper->num_rows() > 0) {
			$grouper = $grouper->row();
			$response['kode_grouper_perkiraan'] = $grouper->TKPINACBG_KODE_GROUPER;
			$response['tarif_perkiraan'] = number_format($grouper->TKPINAPLY_TARIF_INACBG, 2);
			$response['diagnosa_perkiraan'] = $grouper->MTINACBG_DESC;
			$response['tarif_kelas_1'] = number_format($grouper->TARIF_KELAS_1, 2);
			$response['tarif_kelas_2'] = number_format($grouper->TARIF_KELAS_2, 2);
			$response['tarif_kelas_3'] = number_format($grouper->TARIF_KELAS_3, 2);
			$response['selisih_kelas_1'] = number_format($grouper->SELISIH_KELAS_1, 2);
			$response['selisih_kelas_2'] = number_format($grouper->SELISIH_KELAS_2, 2);
			$response['selisih_kelas_3'] = number_format($grouper->SELISIH_KELAS_3, 2);
		}

		$inacbg = $this->db->query("
                    SELECT THGI.THGINA_KODE_GROUPER
                            ,COALESCE(THGI.THGINA_TARIF_INACBG, 0) AS THGINA_TARIF_INACBG
                            ,COALESCE(THGI.THGINA_TARIF_SP_PROC, 0) AS THGINA_TARIF_SP_PROC
                            ,COALESCE(THGI.THGINA_TARIF_SP_DRUGS, 0) AS THGINA_TARIF_SP_DRUGS
                            ,COALESCE(THGI.THGINA_TARIF_SP_INVESTIGATION, 0) AS THGINA_TARIF_SP_INVESTIGATION
                            ,COALESCE(THGI.THGINA_TARIF_SP_PROSTHESIS, 0) AS THGINA_TARIF_SP_PROSTHESIS
                            ,COALESCE(THGI.THGINA_TARIF_HOT, 0) AS THGINA_TARIF_HOT
                            ,COALESCE(THGI.THGINA_TARIF_ALKES, 0) AS THGINA_TARIF_ALKES
                            ,COALESCE(THGI.THGINA_TAGIHAN_INACBG, 0) AS THGINA_TAGIHAN_INACBG
                            ,INITCAP(COALESCE(MTI.MTINACBG_DESC, '-')) AS MTINACBG_DESC
                            ,COALESCE(TTG.TTOTTGH_JMN_PAKET, 0) AS TARIF_PROPORSI
                            ,COALESCE(THGI.THGINA_TARIF_INACBG, 0) + COALESCE(THGI.THGINA_TARIF_SP_PROC, 0) + COALESCE(THGI.THGINA_TARIF_SP_DRUGS, 0) + COALESCE(THGI.THGINA_TARIF_SP_INVESTIGATION, 0) + COALESCE(THGI.THGINA_TARIF_SP_PROSTHESIS, 0) + COALESCE(THGI.THGINA_TARIF_HOT, 0) AS TOTAL
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    LEFT JOIN TRANS_TOTAL_TAGIHAN TTG ON TTG.TRANS_KUNJ_PAS_TKPAS_ID_UTAMA = TKP.TKPAS_ID_UTAMA
                    INNER JOIN TRANS_HASIL_GROUP_INACBG THGI ON THGI.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    LEFT JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID_UTAMA
                            AND COALESCE(TVI.TVERIFINA_ISBATAL, 0) = 0
                    LEFT JOIN MST_TARIF_INACBG MTI ON MTI.MTINACBG_INACBG_KODE = THGI.THGINA_KODE_GROUPER
                            AND COALESCE(TKPU.TKPAS_TGL_REG, NOW()) >= MTI.MTINACBG_TGL_AWAL
                            AND COALESCE(TKPU.TKPAS_TGL_REG, NOW()) <= MTI.MTINACBG_TGL_AKHIR
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                            AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
                ");
		if ($inacbg->num_rows() > 0) {
			$inacbg = $inacbg->row();
			$response['kode_grouper'] = $inacbg->THGINA_KODE_GROUPER;
			$response['tarif_inacbg'] = number_format($inacbg->THGINA_TARIF_INACBG, 2);
			$response['tarif_sp_proc'] = number_format($inacbg->THGINA_TARIF_SP_PROC, 2);
			$response['tarif_sp_drugs'] = number_format($inacbg->THGINA_TARIF_SP_DRUGS, 2);
			$response['tarif_sp_investigation'] = number_format($inacbg->THGINA_TARIF_SP_INVESTIGATION, 2);
			$response['tarif_sp_prosthesis'] = number_format($inacbg->THGINA_TARIF_SP_PROSTHESIS, 2);
			$response['tarif_hot'] = number_format($inacbg->THGINA_TARIF_HOT, 2);
			$response['tarif_alkes'] = number_format($inacbg->THGINA_TARIF_ALKES, 2);
			$response['tagihan_inacbg'] = number_format($inacbg->THGINA_TAGIHAN_INACBG, 2);
			$response['diagnosa'] = $inacbg->MTINACBG_DESC;
			$response['tarif_proporsi'] = number_format($inacbg->TARIF_PROPORSI, 2);
			$response['total'] = number_format($inacbg->TOTAL, 2);
		}

		return $response;
	}

	public function load_history_diagnosa_icd10($param) {
		$where = "";
		$query = $this->db->query("
            SELECT TUMD.TUMSDIAG_ID AS KODE_UBAH_DIAGNOSA
                    ,TUMD.TRANS_MR_DIAG_DTDAKHIR_ID AS KODE_DIAGNOSA
                    ,TUMD.REF_ALASAN_RALS_KODE AS KODE_ALASAN
                    ,INITCAP(COALESCE(RA.RALS_NAMA, '-')) AS NAMA_ALASAN
                    ,INITCAP(COALESCE(TUMD.TUMSDIAG_KETERANGAN, '-')) AS KETERANGAN
                    ,TUMD.REF_JNS_DGNS_RJDG_KD AS KODE_JENIS_DIAGNOSA
                    ,INITCAP(COALESCE(RJD.RJDIAG_NAMA, '-')) AS NAMA_JENIS_DIAGNOSA
                    ,TUMD.TUMSDIAG_JENIS_KASUS AS KODE_JENIS_KASUS
                    ,CASE 
                            WHEN COALESCE(TUMD.TUMSDIAG_JENIS_KASUS, 0) = 0
                                    THEN 'Lama'
                            ELSE 'Baru'
                            END NAMA_JENIS_KASUS
                    ,COALESCE(TUMD.MST_ICD10CD_MICD10_KD, '-') AS KODE_ICD10
                    ,COALESCE(MICD10.MICD10_PENYAKIT, '-') AS NAMA_ICD10
                    ,INITCAP(COALESCE(TUMD.TUMSDIAG_KET_DIAG, '-')) AS KETERANGAN_DIAGNOSA
                    ,COALESCE(TUMD.TUMSDIAG_STATUS_UBAH, 0) AS KODE_STATUS_UBAH
                    ,CASE 
                            WHEN COALESCE(TUMD.TUMSDIAG_STATUS_UBAH, 0) = 2
                                    THEN 1
                            ELSE 0
                            END KODE_STATUS_BATAL
                    ,TO_CHAR(TUMD.TUMSDIAG_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_UBAH
                    ,CASE 
                            WHEN TUMD.TUMSDIAG_USERUPDATE IS NOT NULL
                                    THEN TO_CHAR(TUMD.TUMSDIAG_USERUPDATE)
                            ELSE '-'
                            END KODE_USER_UBAH
            FROM TRANS_UBAH_MR_DIAGNOSA TUMD
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TUMD.REF_ALASAN_RALS_KODE
            LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TUMD.REF_JNS_DGNS_RJDG_KD
            LEFT JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TUMD.MST_ICD10CD_MICD10_KD
            WHERE TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = '" . $param['kode_diagnosa'] . "' " . $where . "
            ORDER BY TUMD.TUMSDIAG_ID DESC    
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_diagnosa_icd10($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT TMD.DTDAKHIR_ID AS KODE_TRANSAKSI
                    ,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_DIAGNOSA
                    ,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'DD-MM-YYYY') AS TANGGAL
                    ,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'HH24:MI:SS') AS JAM
                    ,TMD.DTDAKHIR_USERUPDATE AS USER_ID
                    ,TMD.MST_ICD10CD_MICD10_KD AS KODE_ICD10
                    ,COALESCE(MICD10.MICD10_PENYAKIT, '-') AS NAMA_PENYAKIT_ICD10
                    ,TMD.REF_JNS_DGNS_RJDG_KD AS KODE_JENIS_DIAGNOSA
                    ,RJD.RJDIAG_NAMA AS NAMA_JENIS_DIAGNOSA
                    ,TMD.DTDAKHIR_NOMR AS NORM
                    ,TMD.DTDAKHIR_NOREG AS NOREG
                    ,TMD.TR_KUNJ_PAS_TKPAS_ID AS KODE_KUNJUNGAN
                    ,TMD.DTDAKHIR_JENIS_KASUS AS KODE_JENIS_KASUS
                    ,CASE 
                            WHEN COALESCE(TMD.DTDAKHIR_JENIS_KASUS, 0) = 1
                                    THEN 'Baru'
                            ELSE 'Lama'
                            END NAMA_JENIS_KASUS
                    ,INITCAP(TMD.DTDAKHIR_KET_DIAG) AS KETERANGAN_DIAGNOSA
                    ,COALESCE(TMD.DTDAKHIR_ISKLAIM, 0) AS IS_KLAIM
                    ,COALESCE(TMD.DTDAKHIR_IS_INPUT_IRM, 0) AS IS_INPUT_RM
                    ,CASE 
                            WHEN COALESCE(TUMD.TUMSDIAG_STATUS_UBAH, 0) = 2
                                    THEN 1
                            ELSE 0
                            END KODE_STATUS_BATAL
                    ,'0' AS KODE_STATUS_UBAH
                    ,TUMD.REF_ALASAN_RALS_KODE AS KODE_ALASAN
                    ,RA.RALS_NAMA AS NAMA_ALASAN
                    ,CASE WHEN COALESCE(TUMD.TUMSDIAG_STATUS_UBAH, 0) = 2
                            THEN INITCAP(COALESCE(TUMD.TUMSDIAG_KETERANGAN, '-'))
                            ELSE ''
                            END KETERANGAN
                    ,CASE WHEN TUMD.TUMSDIAG_ID IS NOT NULL
                            THEN 1
                            ELSE 0
                            END IS_UBAH
					,TMD.DTDAKHIR_NO_URUT_INPUT_DKT AS NO_URUT_DOKTER		
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN TRANS_MR_DIAGNOSA TMD ON TMD.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN MST_ICD10CODE MICD10 ON MICD10.MICD10_KODE = TMD.MST_ICD10CD_MICD10_KD
            LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TMD.REF_JNS_DGNS_RJDG_KD
            LEFT JOIN (
                    SELECT TUMD.TRANS_MR_DIAG_DTDAKHIR_ID
                            ,MAX(TUMD.TUMSDIAG_ID) AS TUMSDIAG_ID
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_MR_DIAGNOSA TMD ON TMD.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
                    INNER JOIN TRANS_UBAH_MR_DIAGNOSA TUMD ON TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 " . $where . "
                    GROUP BY TUMD.TRANS_MR_DIAG_DTDAKHIR_ID
                    ) TBL_TUMD ON TBL_TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
            LEFT JOIN TRANS_UBAH_MR_DIAGNOSA TUMD ON TUMD.TUMSDIAG_ID = TBL_TUMD.TUMSDIAG_ID
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TUMD.REF_ALASAN_RALS_KODE
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0 " . $where . "
            ORDER BY TMD.REF_JNS_DGNS_RJDG_KD ASC
					,TMD.DTDAKHIR_NO_URUT_INPUT_DKT ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function save_coding_diagnosa_icd10($data) {
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'error' => ''
		);
		$this->db->trans_begin();
		foreach ($data as $key => $value) {
			if ($response['sukses'] === TRUE) {
				//part transaksi history ubah diagnosa
				if (!empty($value['DTDAKHIR_ID'])) {
					$query = $this->db->query("
                        SELECT TMD.DTDAKHIR_ID
                                ,TO_CHAR(TMD.DTDAKHIR_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS DTDAKHIR_LASTUPDATE
                                ,TMD.DTDAKHIR_USERUPDATE
                                ,TMD.REF_JNS_DGNS_RJDG_KD
                                ,TMD.DTDAKHIR_JENIS_KASUS
                                ,TMD.MST_ICD10CD_MICD10_KD
                                ,TMD.DTDAKHIR_KET_DIAG
                                ,COALESCE(TMD.DTDAKHIR_IS_INPUT_IRM, 0) AS DTDAKHIR_IS_INPUT_IRM
                        FROM TRANS_MR_DIAGNOSA TMD
                        WHERE TMD.DTDAKHIR_ID = '" . $value['DTDAKHIR_ID'] . "'
                    ")->row();
					if ($query) {
						if (intval($query->DTDAKHIR_IS_INPUT_IRM) !== 1) {
							$kode_trans_ubah_diagnosa = $this->ora_get_sequence('SC_TRANS_UBAH_MR_DIAGNOSA');
							$this->db->set('tumsdiag_id', $kode_trans_ubah_diagnosa, FALSE);
							$this->db->set('trans_mr_diag_dtdakhir_id', $query->DTDAKHIR_ID);
							$this->db->set('ref_alasan_rals_kode', $value['REF_ALASAN_RALS_KODE']);
							$this->db->set('tumsdiag_keterangan', $value['TUMSDIAG_KETERANGAN']);
							$this->db->set("tumsdiag_lastupdate", "TO_DATE('" . $query->DTDAKHIR_LASTUPDATE . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
							$this->db->set('tumsdiag_userupdate', $query->DTDAKHIR_USERUPDATE);
							$this->db->set('ref_jns_dgns_rjdg_kd', $query->REF_JNS_DGNS_RJDG_KD);
							$this->db->set('tumsdiag_jenis_kasus', $query->DTDAKHIR_JENIS_KASUS);
							$this->db->set('mst_icd10cd_micd10_kd', $query->MST_ICD10CD_MICD10_KD);
							$this->db->set('tumsdiag_ket_diag', $query->DTDAKHIR_KET_DIAG);
							$this->db->set('tumsdiag_status_ubah', $value['TUMSDIAG_STATUS_UBAH']);
							$this->db->set('tuskpas_sysdate', 'NOW()', FALSE);
							$this->db->set('tuskpas_usersys', $value['TUSKPAS_USERSYS']);
							$this->db->insert('trans_ubah_mr_diagnosa');
							if ($this->db->affected_rows() < 1) {
								$response['sukses'] = FALSE;
								$response['error'] = 'Gagal transaksi ubah diagnosa ke-' . $key;
							}
						}
					}
				}

				if ($response['sukses'] === TRUE) {
					if (empty($value['DTDAKHIR_ID']) || intval($query->DTDAKHIR_IS_INPUT_IRM) !== 1) {
						$this->db->set("dtdakhir_lastupdate", "TO_DATE('" . $value['DTDAKHIR_LASTUPDATE'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
						$this->db->set('dtdakhir_userupdate', $value['DTDAKHIR_USERUPDATE']);
						if (!empty($value['MST_ICD10CD_MICD10_KD']) && $value['MST_ICD10CD_MICD10_KD'] !== 'null') {
							$this->db->set('mst_icd10cd_micd10_kd', $value['MST_ICD10CD_MICD10_KD']);
						}
						$this->db->set('ref_jns_dgns_rjdg_kd', $value['REF_JNS_DGNS_RJDG_KD']);
						// $this->db->set('dtdakhir_nomr', $value['DTDAKHIR_NOMR']);
						$this->db->set('dtdakhir_nomr', str_pad(str_replace(".", "", $value['DTDAKHIR_NOMR']), 8, "0", STR_PAD_LEFT));
						$this->db->set('dtdakhir_noreg', $value['DTDAKHIR_NOREG']);
						$this->db->set('tr_kunj_pas_tkpas_id', $value['TR_KUNJ_PAS_TKPAS_ID']);
						$this->db->set('dtdakhir_jenis_kasus', $value['DTDAKHIR_JENIS_KASUS']);
						$this->db->set('dtdakhir_ket_diag', $value['DTDAKHIR_KET_DIAG']);
						$this->db->set('dtdakhir_isklaim', $value['DTDAKHIR_ISKLAIM']);
						$this->db->set('dtdakhir_is_input_irm', $value['DTDAKHIR_IS_INPUT_IRM']);
						if($value['TUMSDIAG_STATUS_UBAH'] == '2'){
							$this->db->set('dtdakhir_isbatal', '1');
						}else{
							$this->db->set('dtdakhir_isbatal', '0');
						}
						if (!empty($value['DTDAKHIR_ID'])) {
							$this->db->where('dtdakhir_id', $value['DTDAKHIR_ID']);
							$this->db->update('trans_mr_diagnosa');
						} else {
							$kode_trans_diagnosa = $this->ora_get_sequence('SC_TRANS_MR_DIAGNOSA');
							$this->db->set('dtdakhir_id', $kode_trans_diagnosa, FALSE);
							$this->db->insert('trans_mr_diagnosa');
						}
						if ($this->db->affected_rows() < 1) {
							$response['sukses'] = FALSE;
							$response['error'] = 'Gagal transaksi diagnosa ke-' . $key;
						}
					}
				}
			}
		}
		if ($this->db->trans_status() === TRUE && $response['sukses'] === TRUE) {
			$this->db->trans_commit();
			$response['msg'] = 'Data berhasil disimpan/diubah';
		} else {
			$this->db->trans_rollback();
			$response['msg'] = 'Data gagal disimpan/diubah';
		}
		return $response;
	}

	public function load_data_verifikasi_inacbg($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TVI.TRANS_KUNJ_PAS_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT TVI.TVERIFINA_ID AS KODE_VERIF_INACBG
                    ,TVI.TRANS_KUNJ_PAS_TKPAS_ID AS KODE_KUNJUNGAN
            FROM TRANS_VERIFIKASI_INACBG TVI
            WHERE COALESCE(TVI.TVERIFINA_ISBATAL, 0) = 0 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_hitung_kelas_tagihan_inacbg($param) {
		$response = array(
			'kode_kelas_tagihan' => '',
			'kode_tingkat_kelas_tagihan' => '',
			'status' => '',
			'msg' => '',
			'report' => array()
		);

		$where = "";
		if (!empty($param['noreg'])) {
			$where .= "  AND TKP.TKPAS_NOREG = '" . $param['noreg'] . "' ";
		}

		$query_not_irna = $this->db->query("
            SELECT TKP.REF_KELAS_RKLS_KODE AS KODE_KELAS
                    ,RK_TKP.RKLS_TINGKAT AS KODE_TINGKAT_KELAS
                    ,TCB.REF_KELAS_RKLS_KODE AS KODE_KELAS_HAK
                    ,RK_TCB.RKLS_TINGKAT AS KODE_TINGKAT_KELAS_HAK
                    ,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_JENIS_PELAYANAN
                    ,COALESCE(RCB.RCB_MAKS_TITIP, 0) AS MAKS_TITIP
                    ,TCB.REF_CR_BYR_RCB_KODE AS KODE_CARA_BAYAR
                    ,TCB.REF_GOL_PEG_RGPG_KODE AS KODE_GOL_PESERTA
                    ,TKP.MST_UNIT_INSTALASI_MINS_KODE AS KODE_SUB_INSTALASI
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN REF_KELAS RK_TKP ON RK_TKP.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
            INNER JOIN TRANS_CARA_BAYAR TCB ON TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
            INNER JOIN REF_KELAS RK_TCB ON RK_TCB.RKLS_KODE = TCB.REF_KELAS_RKLS_KODE
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND RCB.RCB_GROUP = 3
                    AND RCB.RCB_KODE IN (
                            SELECT MCBI.REF_CR_BYR_RCB_KODE
                            FROM MAP_CARA_BAYAR_INACBG MCBI
                            WHERE COALESCE(MCBI.MCBINA_ISAKTIF, 0) = 1
                            ) " . $where . "
            ORDER BY TCB.TCBYR_NO_URUT ASC
        ");

		if ($query_not_irna->num_rows() > 0) {
			$not_irna = $query_not_irna->row();
			$kode_kelas = $not_irna->KODE_KELAS;
			$kode_tingkat_kelas = $not_irna->KODE_TINGKAT_KELAS;
			$kode_kelas_hak = $not_irna->KODE_KELAS_HAK;
			$kode_tingkat_kelas_hak = $not_irna->KODE_TINGKAT_KELAS_HAK;
			$max_titipan = $not_irna->MAKS_TITIP;
			$kode_cara_bayar = $not_irna->KODE_CARA_BAYAR;
			$kode_gol_peserta = $not_irna->KODE_GOL_PESERTA;
			$kode_sub_instalasi = $not_irna->KODE_SUB_INSTALASI;
			if ($not_irna->KODE_JENIS_PELAYANAN == '02') {
				$query_irna = $this->db->query("
                    SELECT TRR.REF_KELAS_RKLS_KODE AS KODE_KELAS
                            ,COALESCE(TRR.TRRWT_ISTITIP, 0) AS IS_TITIP
                            ,RK.RKLS_TINGKAT AS KODE_KELAS_TINGKAT
                            ,TO_CHAR(TRR.TRRWT_TGL_MASUK, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_MASUK
                            ,TO_CHAR(TRR.TRRWT_TGL_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_KELUAR
                            ,TO_DATE(COALESCE(TRR.TRRWT_TGL_KELUAR, NOW()), 'DD-MM-YYYY') - TO_DATE(COALESCE(TRR.TRRWT_TGL_MASUK, NOW()), 'DD-MM-YYYY') AS LAMA_HARI
                            ,TRR.TRRWT_NOURUT AS NO_URUT
                            ,CASE 
                                    WHEN MSKJ.REF_KELAS_RKLS_KODE_RWT IS NOT NULL
                                            THEN 1
                                    ELSE 0
                                    END IS_KELAS_23
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    INNER JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
                    LEFT JOIN (
                            SELECT DISTINCT REF_KELAS_RKLS_KODE_RWT
                            FROM MAP_SETARA_KELAS_JMN MSKJ
                            WHERE COALESCE(MSKJ.MSKJ_ISAKTIF, 0) = 1
                            ) MSKJ ON MSKJ.REF_KELAS_RKLS_KODE_RWT = TRR.REF_KELAS_RKLS_KODE
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                            AND COALESCE(TRR.TRRWT_ISBATAL, 0) = 0 " . $where . "
                ");
				if ($query_irna->num_rows() > 0) {

					//proses setara kelas
					$kode_kelas_map_setara = NULL;
					$data_kelas = array();
					foreach ($query_irna->result() as $row => $value) {
						$data_kelas[$row]['IS_TITIP'] = $value->IS_TITIP;
						$data_kelas[$row]['KODE_KELAS_TINGKAT'] = $value->KODE_KELAS_TINGKAT;
						$data_kelas[$row]['LAMA_HARI'] = $value->LAMA_HARI;
						if ($value->IS_KELAS_23 == 1) {
							if ($kode_kelas_map_setara === NULL) {
								$kode_kelas_map_setara = $this->hirarki_kode_ply_rawat_dijamin($kode_cara_bayar, $kode_sub_instalasi, $kode_gol_peserta);
							}
							if ($kode_kelas_map_setara !== NULL) {
								$query_map_kelas = $this->db->query("
                                    SELECT MSKJ.REF_KELAS_RKLS_KODE_TAG_INA AS KODE_KELAS_SETARA
                                            ,RK.RKLS_TINGKAT AS KODE_KELAS_TINGKAT
                                    FROM MAP_SETARA_KELAS_JMN MSKJ
                                    LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = MSKJ.REF_KELAS_RKLS_KODE_JMN_INA
                                    WHERE COALESCE(MSKJ.MSKJ_ISAKTIF, 0) = 1
                                            AND MSKJ.MST_PLYRWT_MPLYD_KODE = '" . $kode_kelas_map_setara . "'
                                            AND MSKJ.REF_KELAS_RKLS_KODE_RWT = '" . $value->KODE_KELAS . "'
                                ");
								if ($query_map_kelas->num_rows() > 0) {
									$map_kelas = $query_map_kelas->row();
									$data_kelas[$row]['KODE_KELAS'] = $map_kelas->KODE_KELAS_SETARA;
								} else {
									$data_kelas[$row]['KODE_KELAS'] = $value->KODE_KELAS;
									$response['msg'] = 'Tidak dapat setara kelas II/III';
									$response['report'][] = 'Tidak dapat setara kelas II/III dengan ' . $kode_cara_bayar . ' ' . $kode_sub_instalasi . ' ' . $kode_gol_peserta;
								}
							} else {
								$data_kelas[$row]['KODE_KELAS'] = $value->KODE_KELAS;
								$response['msg'] = 'Tidak dapat setara kelas II/III';
								$response['report'][] = 'Tidak dapat setara kelas II/III dengan ' . $kode_cara_bayar . ' ' . $kode_sub_instalasi . ' ' . $kode_gol_peserta;
							}
						} else {
							$data_kelas[$row]['KODE_KELAS'] = $value->KODE_KELAS;
						}
					}

					//kelas rawat pertama
					$kode_kelas_rawat_1 = $data_kelas[0]['KODE_KELAS'];
					$kode_tingat_kelas_rawat_1 = $data_kelas[0]['KODE_KELAS_TINGKAT'];
					$lama_rawat_1 = $data_kelas[0]['LAMA_HARI'];
					$is_titip_rawat_1 = FALSE;
					if ($data_kelas[0]['IS_TITIP'] == 1) {
						$is_titip_rawat_1 = TRUE;
					}

					//pengakuan kelas rawat pertama
					if ($is_titip_rawat_1 === TRUE) {
						if ($max_titipan) {
							if ($lama_rawat_1 > $max_titipan) {
								$kode_kelas_rawat_1_diakui = $kode_kelas_rawat_1;
								$kode_tingat_kelas_rawat_1_diakui = $kode_tingat_kelas_rawat_1;
							} else {
								$kode_kelas_rawat_1_diakui = $kode_kelas_hak;
								$kode_tingat_kelas_rawat_1_diakui = $kode_tingkat_kelas_hak;
							}
						} else {
							$kode_kelas_rawat_1_diakui = $kode_kelas_hak;
							$kode_tingat_kelas_rawat_1_diakui = $kode_tingkat_kelas_hak;
						}
					} else {
						$kode_kelas_rawat_1_diakui = $kode_kelas_rawat_1;
						$kode_tingat_kelas_rawat_1_diakui = $kode_tingat_kelas_rawat_1;
					}

					//kelas hak
					$pernah_dikelas_hak = FALSE;
					$pernah_diatas_kelas1 = FALSE;
					$kode_kelas_max_non_titipan_1 = NULL;
					$kode_tingkat_kelas_max_non_titipan_1 = NULL;
					foreach ($data_kelas as $row => $value) {
						if ($value['KODE_KELAS_TINGKAT'] > $kode_tingkat_kelas_hak) {
							$pernah_dikelas_hak = TRUE;
						}
						if ($value['KODE_KELAS_TINGKAT'] > $this->kode_tingkat_kelas_1) {
							$pernah_diatas_kelas1 = TRUE;
						}
						if ($value['KODE_KELAS_TINGKAT'] > $kode_tingkat_kelas_max_non_titipan_1) {
							$kode_kelas_max_non_titipan_1 = $value['KODE_KELAS'];
							$kode_tingkat_kelas_max_non_titipan_1 = $value['KODE_KELAS_TINGKAT'];
						}
					}

					//kelas tertinggi
					$kode_kelas_max = $kode_kelas_rawat_1_diakui;
					$kode_tingkat_kelas_max = $kode_tingat_kelas_rawat_1_diakui;
					if ($kode_tingkat_kelas_max_non_titipan_1 !== NULL) {
						if ($kode_tingkat_kelas_max_non_titipan_1 > $kode_tingkat_kelas_max) {
							$kode_kelas_max = $kode_kelas_max_non_titipan_1;
							$kode_tingkat_kelas_max = $kode_tingkat_kelas_max_non_titipan_1;
						}
					}
					$response['kode_kelas_tagihan'] = $kode_kelas_max;
					$response['kode_tingkat_kelas_tagihan'] = $kode_tingkat_kelas_max;
				} else {
					$response['msg'] = 'Data tidak valid, ruang rawat tidak ditemukan';
				}
			} else {
				$response['kode_kelas_tagihan'] = $kode_kelas;
				$response['kode_tingkat_kelas_tagihan'] = $kode_tingkat_kelas;
				$response['report'][] = 'Non rawat inap, tagihan kelas rawat di kunjungan';
			}
		} else {
			$response['msg'] = 'Data tidak valid, cara bayar/kelas tidak ditemukan';
		}
		return $response;
	}

	function hirarki_kode_ply_rawat_dijamin($kode_cara_bayar, $kode_sub_instalasi, $kode_gol_peserta) {
		$explode_kode_cara_bayar = explode('.', $kode_cara_bayar);
		$kode_cara_bayar_1 = $explode_kode_cara_bayar[0];
		$kode_cara_bayar_2 = $explode_kode_cara_bayar [0] . '.' . $explode_kode_cara_bayar[1];
		$kode_cara_bayar_3 = $explode_kode_cara_bayar [0] . '.' . $explode_kode_cara_bayar [1] . '.' . $explode_kode_cara_bayar[2];
		$kode_sub_instalasi_1 = substr($kode_sub_instalasi, 0, 2);
		$kode_sub_instalasi_2 = substr($kode_sub_instalasi, 0, 4);
		$kode_sub_instalasi_3 = substr($kode_sub_instalasi, 0, 6);

		$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_3, $kode_sub_instalasi_3, $kode_gol_peserta);
		if ($kode) {
			return $kode;
		} else {
			$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_2, $kode_sub_instalasi_3, $kode_gol_peserta);
			if ($kode) {
				return $kode;
			} else {
				$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_1, $kode_sub_instalasi_3, $kode_gol_peserta);
				if ($kode) {
					return $kode;
				} else {
					$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_3, $kode_sub_instalasi_2, $kode_gol_peserta);
					if ($kode) {
						return $kode;
					} else {
						$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_2, $kode_sub_instalasi_2, $kode_gol_peserta);
						if ($kode) {
							return $kode;
						} else {
							$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_1, $kode_sub_instalasi_2, $kode_gol_peserta);
							if ($kode) {
								return $kode;
							} else {
								$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_3, $kode_sub_instalasi_1, $kode_gol_peserta);
								if ($kode) {
									return $kode;
								} else {
									$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_2, $kode_sub_instalasi_1, $kode_gol_peserta);
									if ($kode) {
										return $kode;
									} else {
										$kode = $this->load_kode_mst_rawat_dijamin($kode_cara_bayar_1, $kode_sub_instalasi_1, $kode_gol_peserta);
										if ($kode) {
											return $kode;
										} else {
											return NULL;
										}
									}
								}
							}
						}
					}
				}
			}
		}
	}

	public function load_kode_mst_rawat_dijamin($kode_cara_bayar, $kode_sub_instalasi, $kode_gol_peserta) {
		$query = $this->db->query("
            SELECT MPLYD_KODE
            FROM MST_PLYRWT_DIJAMIN
            WHERE REF_CARA_BAYAR_RCB_KODE = '" . $kode_cara_bayar . "'
                    AND MST_UNIT_INSTALASI_MINS_KODE = '" . $kode_sub_instalasi . "'
                    AND REF_GOL_PESERTA_RGP_KODE = '" . $kode_gol_peserta . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row()->MPLYD_KODE;
		} else {
			return FALSE;
		}
	}

	public function saveStopHariRawat($data) {
		$response = array(
			'sukses' => TRUE,
			'msg' => ''
		);

		$db_kunjungan = $this->db->query("
			SELECT TBL_TKP.*
				,TRR.MST_BED_RWT_MBRWT_KODE
				,MR.MST_UNIT_INST_MINS_KD_REF
			FROM (
				SELECT TKP.TKPAS_ID
					,TKP.TKPAS_NOREG
					,TKP.TKPAS_NOMR
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
					,TRK.TREGKEL_ID
					,COALESCE(MPAS.MPAS_IS_MENINGGAL, '0') AS MPAS_IS_MENINGGAL
					,(
						SELECT MAX(TRR.TRRWT_ID)
						FROM TRANS_RUANG_RAWAT TRR
						WHERE COALESCE(TRR.TRRWT_ISBATAL, '0') = '0'
							AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						) AS TRRWT_ID
					,TMPDP.TMRPJPLY_ID
					,(
						SELECT COUNT(*)
						FROM TRANS_MR_PJ_DOKTER_PLY_LAIN TMPDPL
						WHERE COALESCE(TMPDPL.TMRPJPLYL_IS_BATAL, '0') = '0'
							AND TMPDPL.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
						) IS_RABER
				FROM TRANS_KUNJ_PASIEN TKP
				INNER JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR
				LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
				WHERE TKP.TKPAS_ID = '" . $data['kode_kunjungan'] . "'
				) TBL_TKP
			INNER JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TKP.TRRWT_ID
			INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
		")->row();

		$db_status_bed = $this->checkStatusBedRawat(array('noreg' => $db_kunjungan->TKPAS_NOREG));
		$data_status_bed = $this->db->query("
				SELECT TUB.TMB_NOREG AS NOREG
				     ,TUB.TMB_STATUS_PAKAI AS STATUS_PAKAI
				     ,TUB.MST_BED_RWT_MBRWT_KODE AS KODE_BED
				FROM TRANS_UPDATE_BED TUB
				WHERE TUB.TMB_NOREG = '". $db_kunjungan->TKPAS_NOREG . "'
				AND TUB.MST_BED_RWT_MBRWT_KODE IN 
				(
					SELECT * FROM 
					(
						SELECT MST_BED_RWT_MBRWT_KODE
						FROM TRANS_RUANG_RAWAT
						WHERE COALESCE(TRRWT_ISBATAL, '0') = '0'
						AND TRANS_KUNJ_PASIEN_TKPAS_ID = '". $db_kunjungan->TKPAS_ID ."'
						ORDER BY TRRWT_ID DESC
					) TBL_ROWNUM LIMIT 1
				)
				");
		
		$dt_status_pakai = !empty($data['is_meninggal']) ? '0' : '2';
		$dt_tgl_stop_rawat = $data['mstop_ipt_tgl'].' '.$data['mstop_ipt_jam'];
		$dt_tgl_meninggal = $data['mstop_ipt_tgl_meninggal'].' '.$data['mstop_ipt_jam_meninggal'];
		$dt_kode_keadaan_keluar = $data['mstop_slct_keadaan_keluar'];

		if (!empty($data['is_meninggal'])) {
			$exp_tgl_awal = explode(" ",$db_kunjungan->TGL_REG);
			$exp_tgl_akhir = explode(" ",$dt_tgl_meninggal);
			$jml_jam = round((strtotime(dateReverse($exp_tgl_akhir[0]).' '.$exp_tgl_akhir[1]) - strtotime(dateReverse($exp_tgl_awal[0]).' '.$exp_tgl_awal[1]))/3600, 1);
			$dt_kode_keadaan_keluar = ($jml_jam < 48) ? RKK_KODE_MENINGGAL_KRG_48:RKK_KODE_MENINGGAL_LBH_48;
		}

		$this->db->trans_begin();
		$this->db->set("trrwt_tgl_keluar", "TO_DATE('" . $dt_tgl_stop_rawat . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->where('trrwt_id', $db_kunjungan->TRRWT_ID);
		$this->db->update('trans_ruang_rawat');

		if (!empty($db_kunjungan->TMRPJPLY_ID)) {
			$this->db->set("tmrpjply_tgl_selesai", "TO_DATE('" . $dt_tgl_stop_rawat . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->where('tmrpjply_id', $db_kunjungan->TMRPJPLY_ID);
			$this->db->update('trans_mr_pj_dokter_ply');
		}

		if (!empty($db_kunjungan->IS_RABER)) {
			$this->db->set("tmrpjplyl_tgl_selesai", "TO_DATE('" . $dt_tgl_stop_rawat . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->where('trans_kunj_tkpas_id', $db_kunjungan->TKPAS_ID);
			$this->db->update('trans_mr_pj_dokter_ply_lain');
		}

		if ($db_status_bed == TRUE && empty($db_kunjungan->TREGKEL_ID)) {
			$this->db->set('tmb_status_pakai', $dt_status_pakai);
			$this->db->where('tmb_noreg', $db_kunjungan->TKPAS_NOREG);
			$this->db->where('mst_bed_rwt_mbrwt_kode', $db_kunjungan->MST_BED_RWT_MBRWT_KODE);
			$this->db->where('TMB_STATUS_PAKAI != ', '4');
			$this->db->update('trans_update_bed');

			if ($this->db->affected_rows() > 0 && !empty($data_status_bed->row())) {
				$id_log_tub = $this->ora_get_guid();
				$row_status_bed = $data_status_bed->row();
				$this->db->set('ltub_id', $id_log_tub);
				$this->db->set('mst_bed_rwt_mbrwt_kode', $row_status_bed->KODE_BED);
				$this->db->set('ltub_nama_fungsi', 'pelayanan stop hari rawat insert');
				$this->db->set('mst_modul_mm_modulid', MODUL_ID_PELAYANAN_IRNA);
				$this->db->set('ltub_noreg_awal', $db_kunjungan->TKPAS_NOREG);
				$this->db->set('ltub_status_pakai_awal', $row_status_bed->STATUS_PAKAI);
				$this->db->set('ltub_noreg_akhir', $db_kunjungan->TKPAS_NOREG);
				$this->db->set('ltub_status_pakai_akhir', $dt_status_pakai);
				$this->db->set('ltub_lastupdate', 'NOW()', FALSE);
				$this->db->set('ltub_userupdate', $this->session->userdata('userid'));
				$this->db->set('ltub_no_urut_proses', "NEXTVAL('sc_log_trans_update_bed')", FALSE);
				$this->db->insert('log_trans_update_bed');
			}
		}

		$this->db->set('mpas_is_meninggal', $data['is_meninggal']);
		if (!empty($data['is_meninggal'])) {
			$this->db->set("mpas_tgl_meninggal", "TO_DATE('" . $dt_tgl_meninggal . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		} else {
			$this->db->set('mpas_tgl_meninggal', NULL);
		}
		$this->db->where('mpas_norm', $db_kunjungan->TKPAS_NOMR);
		$this->db->update('mst_pasien');

		$this->db->set("tshrwt_tgljam_stop", "TO_DATE('" . $dt_tgl_stop_rawat . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('ref_cara_keluar_rck_kode', $data['mstop_slct_cara_keluar']);
		$this->db->set('ref_keadaan_keluar_rkk_kode', $dt_kode_keadaan_keluar);
		$this->db->set('tshrwt_is_meninggal', $data['is_meninggal']);
		if ($data['is_meninggal'] == '1') {
			$this->db->set("tshrwt_tgljam_meninggal", "TO_DATE('" . $dt_tgl_meninggal	 . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('ref_sebab_meninggal_rsm_kode', $data['mstop_slct_sebab_meninggal']);
		} else {
			$this->db->set('tshrwt_tgljam_meninggal', NULL);
			$this->db->set('ref_sebab_meninggal_rsm_kode', NULL);
		}
		$this->db->set('mst_pegawai_mpg_kode', $data['mstop_ipt_dokter']);
		$this->db->set('tshrwt_lastupdate', 'NOW()', FALSE);
		$this->db->set('tshrwt_userupdate', $this->session->userdata('userid'));
		if (!empty($data['mstop_ipt_kode_trans'])) {
			$this->db->where('tshrwt_id', $data['mstop_ipt_kode_trans']);
			$this->db->update('trans_stop_hari_rawat');
		} else {
			$this->db->set('tshrwt_id', "NEXTVAL('sc_trans_stop_hari_rawat')", FALSE);
			$this->db->set('trans_kunj_pasien_tkpas_id', $db_kunjungan->TKPAS_ID);
			$this->db->set('tshrwt_noreg', $db_kunjungan->TKPAS_NOREG);
			$this->db->set('tshrwt_nomr', $db_kunjungan->TKPAS_NOMR);
			$this->db->insert('trans_stop_hari_rawat');
		}

		if ($this->db->trans_status() === TRUE) {
			$response['msg'] = 'Data berhasil disimpan/diubah';
			$this->db->trans_commit();
		} else {
			$response['msg'] = 'Data gagal disimpan/diubah';
			$this->db->trans_rollback();
		}
		return $response;
	}

	public function deleteStopHariRawat($data) {
		$response = array(
			'sukses' => TRUE,
			'msg' => '',
			'error' => ''
		);
		$query = $this->db->query("
			SELECT TKP.TKPAS_ID
				,TKP.TKPAS_NOMR
				,TRK.TREGKEL_ID
				,COALESCE(MPAS.MPAS_IS_MENINGGAL, '0') AS MPAS_IS_MENINGGAL
				,TMPDP.TMRPJPLY_ID
				,(
					SELECT COUNT(*)
					FROM TRANS_MR_PJ_DOKTER_PLY_LAIN TMPDPL
					WHERE COALESCE(TMPDPL.TMRPJPLYL_IS_BATAL, '0') = '0'
						AND TMPDPL.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
					) IS_RABER
			FROM TRANS_KUNJ_PASIEN TKP
			INNER JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
			WHERE TKP.TKPAS_ID = '" . $data['TKPAS_ID'] . "'
		")->row();

		$data_status_bed = $this->db->query("
				SELECT TUB.TMB_NOREG AS NOREG
				     ,TUB.TMB_STATUS_PAKAI AS STATUS_PAKAI
				     ,TUB.MST_BED_RWT_MBRWT_KODE AS KODE_BED
				FROM TRANS_UPDATE_BED TUB
				WHERE TUB.TMB_NOREG = '". $data['TMB_NOREG'] . "'
				AND TUB.MST_BED_RWT_MBRWT_KODE = '" . $data['MST_BED_RWT_MBRWT_KODE'] . "'"
		);

		$this->db->trans_begin();

		if (!empty($query->MPAS_IS_MENINGGAL)) {
			$this->db->set("mpas_is_meninggal", '0');
			$this->db->set("mpas_tgl_meninggal", NULL);
			$this->db->where('mpas_norm', $query->TKPAS_NOMR);
			$this->db->update('mst_pasien');
		}

		if (!empty($query->TMRPJPLY_ID)) {
			$this->db->set("tmrpjply_tgl_selesai", NULL);
			$this->db->where('tmrpjply_id', $query->TMRPJPLY_ID);
			$this->db->update('trans_mr_pj_dokter_ply');
		}

		if (!empty($query->IS_RABER)) {
			$this->db->set("tmrpjplyl_tgl_selesai", NULL);
			$this->db->where('trans_kunj_tkpas_id', $query->TKPAS_ID);
			$this->db->update('trans_mr_pj_dokter_ply_lain');
		}

		if ($data['IS_GABUNG'] != 1 && empty($query->TREGKEL_ID)) {
			$this->db->set('tmb_status_pakai', '1');
			//$this->db->set('tmb_noreg', $data['TMB_NOREG']);
			$this->db->where('tmb_noreg', $data['TMB_NOREG']);
			$this->db->where('mst_bed_rwt_mbrwt_kode', $data['MST_BED_RWT_MBRWT_KODE']);
			$this->db->update('trans_update_bed');

			if ($this->db->affected_rows() > 0 && !empty($data_status_bed->row())) {
				$id_log_tub = $this->ora_get_guid();
				$row_status_bed = $data_status_bed->row();
				$this->db->set('ltub_id', $id_log_tub);
				$this->db->set('mst_bed_rwt_mbrwt_kode', $row_status_bed->KODE_BED);
				$this->db->set('ltub_nama_fungsi', 'pelayanan stop hari rawat batal');
				$this->db->set('mst_modul_mm_modulid', MODUL_ID_PELAYANAN_IRNA);
				$this->db->set('ltub_noreg_awal', $data['TMB_NOREG']);
				$this->db->set('ltub_status_pakai_awal', $row_status_bed->STATUS_PAKAI);
				$this->db->set('ltub_noreg_akhir', $data['TMB_NOREG']);
				$this->db->set('ltub_status_pakai_akhir', '1');
				$this->db->set('ltub_lastupdate', 'NOW()', FALSE);
				$this->db->set('ltub_userupdate', $this->session->userdata('userid'));
				$this->db->set('ltub_no_urut_proses', "NEXTVAL('sc_log_trans_update_bed')", FALSE);
				$this->db->insert('log_trans_update_bed');
			}
		}

		$this->db->set('trrwt_tgl_keluar', NULL);
		$this->db->where('trrwt_id', $data['TRRWT_ID']);
		$this->db->update('trans_ruang_rawat');

		$this->db->where('tshrwt_id', $data['TSHRWT_ID']);
		$this->db->delete('TRANS_STOP_HARI_RAWAT');

		if ($this->db->trans_status() === TRUE) {
			$response['msg'] = 'Data berhasil dihapus';
			$this->db->trans_commit();
		} else {
			$response['sukses'] = FALSE;
			$response['msg'] = 'Data gagal dihapus';
			$this->db->trans_rollback();
		}
		return $response;
	}

	public function validasiSimpanStopRawat($param = array()) {
		$query = $this->db->query("
			SELECT TKP.TKPAS_ID AS KODE_TRANS_KUNJUNGAN
					,TKP.TKPAS_NOMR AS NORM
					,TKP.TKPAS_NOREG AS NOREG
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
					,TO_CHAR(TSHR.TSHRWT_TGLJAM_STOP, 'DD-MM-YYYY HH24:MI:SS') AS TGL_STOP
					,TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG_KELUAR
					,TMPDP.TMRPJPLY_ID AS KODE_TRANS_DPJP
					,TRR.TRRWT_ID AS KODE_TRANS_RUANG
					,TO_CHAR(TRR.TRRWT_TGL_MASUK, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MASUK_RUANG
					,TO_CHAR(TRR.TRRWT_TGL_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_KELUAR_RUANG
					,TRR.MST_RUANG_MSR_KODE AS KODE_RUANG
					,TRR.MST_KMR_RWT_MKRWT_KODE AS KODE_KAMAR
					,TRR.MST_BED_RWT_MBRWT_KODE AS KODE_BED
					,MBR.MBRWT_NO AS NO_BED
					,CASE 
						WHEN TRR.TRRWT_NOMR_GABUNG IS NOT NULL
							THEN 1
						ELSE 0
						END IS_GABUNG
					,TRR.TRRWT_NOMR_GABUNG AS NORM_GABUNG
					,(
						SELECT TO_CHAR(MAX(TPP.TPPAS_TGL_PLY), 'DD-MM-YYYY HH24:MI:SS')
						FROM TRANS_KUNJ_PASIEN TKPA
						INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPA.TKPAS_ID
						INNER JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
						WHERE TKPA.TKPAS_ID_UTAMA = TKP.TKPAS_ID
							AND COALESCE(TKPA.TKPAS_ISBATAL, '0') = '0'
							AND COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
							AND MPRO.REF_KATEGORI_PLY_RKPL_KODE <> '6'
							AND TPP.MST_UNIT_INSTALASI_MINS_KODE NOT LIKE '0405%'
						) AS TGL_PELAYANAN
					,(
						SELECT TO_CHAR(MAX(TPP.TPPAS_TGL_PLY), 'DD-MM-YYYY HH24:MI:SS')
						FROM TRANS_KUNJ_PASIEN TKPA
						INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPA.TKPAS_ID
						INNER JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
						WHERE TKPA.TKPAS_ID_UTAMA = TKP.TKPAS_ID
							AND COALESCE(TKPA.TKPAS_ISBATAL, '0') = '0'
							AND COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
							AND (
								MPRO.REF_KATEGORI_PLY_RKPL_KODE = '6'
								OR TPP.MST_UNIT_INSTALASI_MINS_KODE LIKE '0405%'
								)
						) AS TGL_PLY_MENINGGAL
					,(
						SELECT TO_CHAR(MAX(TPBM.TPBRGM_TGL_JUAL), 'DD-MM-YYYY HH24:MI:SS')
						FROM TRANS_KUNJ_PASIEN TKPA
						INNER JOIN TRANS_PENJUALAN_BRG_MEDIS TPBM ON TPBM.TRANS_KUNJ_TKPAS_ID = TKPA.TKPAS_ID
						WHERE TKPA.TKPAS_ID_UTAMA = TKP.TKPAS_ID
							AND COALESCE(TKPA.TKPAS_ISBATAL, '0') = '0'
							AND COALESCE(TPBM.TPBRGM_ISBATAL, '0') = '0'
						) AS TGL_PENJUALAN_BRG_MEDIS
				FROM TRANS_KUNJ_PASIEN TKP
				LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN (
					SELECT TKP.TKPAS_ID
						,MAX(TRR.TRRWT_ID) AS TRRWT_ID
					FROM TRANS_KUNJ_PASIEN TKP
					INNER JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
						AND COALESCE(TRR.TRRWT_ISBATAL, 0) = 0
						AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
					GROUP BY TKP.TKPAS_ID
					) TBL_TRR ON TBL_TRR.TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TRR.TRRWT_ID
				LEFT JOIN MST_BED_RWT MBR ON MBR.MBRWT_KODE = TRR.MST_BED_RWT_MBRWT_KODE
				WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
					AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataSpv($param = array()) {
		$response = array(
			'is_akses' => FALSE,
			'data' => array(),
			'msg' => ''
		);
		$query_user = $this->db->query("
            SELECT MU.MST_PEG_MPG_KODE AS KODE_PEGAWAI
            FROM MST_USER MU
            WHERE COALESCE(MU.MU_ISAKTIF, '0') = '1'
                    AND MU.MU_USERNAME = '" . strtolower($param['user']) . "'
                    AND MU.MU_PASSWORD = '" . $this->encrypt->sha1($param['password']) . "'
        ");
		if ($query_user->num_rows() > 0) {
			foreach ($query_user->result() as $value) {
				$query_spv = $this->db->query("
                    SELECT MSPU.MSPU_ID AS KODE_TRANSAKSI
                            ,MSPU.MST_UNIT_INST_MINS_KODE AS KODE_UNIT_INSTALASI
                            ,MSPU.MST_RUANG_MSR_KODE AS KODE_RUANG
                            ,MSPU.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
                    FROM MST_SUPERVISOR_PLY_UNIT MSPU
                    WHERE COALESCE(MSPU.MSPU_ISAKTIF, '0') = '1'
                            AND MSPU.MST_PEGAWAI_MPG_KODE = '" . $value->KODE_PEGAWAI . "'
                ");
				if ($query_spv->num_rows() > 0) {
					$response['is_akses'] = TRUE;
					$response['data'] = $query_spv;
				} else {
					$response['msg'] = 'User tidak mempunyai hak supervisor';
				}
			}
		} else {
			$response['msg'] = 'User & password tidak terdaftar di database';
		}
		return $response;
	}

	/*
	 * data default pengantar kultur
	 */

	public function dataDefaultPengantarKultur($idKunj) {
		$query = $this->db->query("
            SELECT 
            TKP.TKPAS_ID AS ID_KUNJ,
            TKP.TKPAS_NOREG AS NO_REG,
            TKP.TKPAS_NOMR AS NO_RM,
            MPAS.MPAS_NAMA AS NAMA_PASIEN,
            DPJP.MST_PEG_MPG_KODE AS KODE_DPJP,
            TRIM(MPG.MPG_GELAR_DEPAN ||' '|| INITCAP(MPG.MPG_NAMA) ||' '|| MPG.MPG_GELAR_BELAKANG) AS NAMA_DPJP
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR
            LEFT JOIN TRANS_MR_PJ_DOKTER_PLY DPJP ON DPJP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = DPJP.MST_PEG_MPG_KODE
            WHERE TKP.TKPAS_ID = '$idKunj'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	/*
	 * data icd10 by kode
	 */

	public function dataIcd10ByKode($kodeICD10) {
		$query = $this->db->query("
            SELECT MICD10_KODE AS ID, TRIM(MICD10_KODE||' - '||MICD10_PENYAKIT) AS TEXT FROM MST_ICD10CODE WHERE MICD10_KODE = '$kodeICD10'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	/*
	 * data jenis sample
	 */

	public function dataJenisSample() {
		$query = $this->db->query("
            SELECT 
            RJDMPI_KODE AS KODE,
            RJDMPI_NAMA AS NAMA
            FROM REF_JENIS_SAMPEL_MPI 
            WHERE RJDMPI_ISAKTIF = '1'
            ORDER BY RJDMPI_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * mengambil data detail jenis sample
	 */

	public function dataDetailJenisSample($kode) {
		$query = $this->db->query("
            SELECT
            DRJDMPI_KODE AS KODE,
            DRJDMPI_NAMA AS NAMA
            FROM DET_REF_JENIS_SAMPEL_MPI
            WHERE REF_JNS_SAMPLE_MPI_RJDMPI_KD = '$kode'
            AND DRJDMPI_ISAKTIF = '1'
            ORDER BY DRJDMPI_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * pencarian master barang medis
	 */

	public function dataDataBarangMedis($key) {
		$query = $this->db->query("
           SELECT * FROM (             
                    SELECT 
                    MBMDS_KODE AS KODE,
                    MBMDS_NAMA AS NAMA
                    FROM V_MST_BARANG_MEDIS 
                    WHERE (LOWER(REPLACE(MBMDS_KODE,'.','')) LIKE LOWER('%$key%') OR LOWER(REPLACE(MBMDS_NAMA,'.','')) LIKE LOWER('%$key%'))
                    ORDER BY MBMDS_NAMA ASC
            ) TBL_ROWNUM LIMIT 100
        ");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * data barang medis by kode
	 */

	public function dataBarangMedisByKode($kode) {
		$query = $this->db->query("
            SELECT 
            MBMDS_KODE AS ID,
            MBMDS_NAMA AS TEXT
            FROM V_MST_BARANG_MEDIS 
            WHERE MBMDS_KODE = '$kode'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	/*
	 * data jenis pemeriksaan kultur
	 */

	public function dataJenisPemeriksaanKultur() {
		$query = $this->db->query("
            SELECT RJPK_KODE AS KODE, RJPK_NAMA AS NAMA FROM V_REF_JENIS_PEMERIKSAAN_KULTUR
        ");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * ***************************************************************************        
	 * * BEGIN PART SOURCE CODE WORK ORDER LABU DARAH                           **
	 * * @author restiaka                                                       ** 
	 * ***************************************************************************
	 */

	public function load_sub_instalasi_by_keyword($param) {
		if (!empty($param['kode_parent_instalasi']) && $param['kode_parent_instalasi'] == '02') { //IRNA
			$query = $this->db->query("
                    SELECT MSR_KODE AS KODE, MSR_NAMA AS NAMA FROM MST_RUANG WHERE MSR_ISAKTIF = 1 AND LOWER(MSR_NAMA) LIKE LOWER('%" . $param['keyword_sub_instalasi'] . "%')
                    AND REF_FUNGSI_RUANG_RFR_KODE IN(1,2,3)
                    ORDER BY MSR_NAMA ASC
                ");
		} else { //IRJ/IGD
			$query = $this->db->query("
                    SELECT MINS_KODE AS KODE, MINS_NAMA AS NAMA FROM MST_UNIT_INSTALASI WHERE MINS_ISAKTIF = 1 AND LOWER(MINS_NAMA) LIKE LOWER('%" . $param['keyword_sub_instalasi'] . "%')
                    AND MINS_KODE LIKE '" . $param['kode_parent_instalasi'] . "%'
                    ORDER BY MINS_NAMA ASC
                ");
		}
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_jenis_darah_by_keyword($param = '') {
		if (!empty($param['keyword'])) {
			$this->db->like('LOWER(rjdrh_nama)', strtolower($param['keyword']), 'both');
		}
		$this->db->select('rjdrh_kode AS "KODE", rjdrh_nama AS "NAMA", rjdrh_kode_wash AS "KODE_WASH"', FALSE);
		$this->db->where('rjdrh_isaktif', '1');
		return $this->db->get('ref_jenis_darah');
	}

	/*
	 * data informasi kunjungan 
	 */

	function dataKunjunganById($idKunj) {
		$query = $this->db->query("
			SELECT 
			TKP.TKPAS_ID AS TKPAS_ID,
			TKP.TKPAS_NOREG AS NO_REG,
			TKP.TKPAS_NOMR AS NO_RM,
			MPAS.MPAS_NAMA AS NAMA_PASIEN,
			COALESCE(MPAS.MPAS_STATUS_WNI, '0') AS IS_WNA,
			TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS WAKTU_REG,
			TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG,
			TO_CHAR(TKP.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG,
			COALESCE(TRR.REF_KELAS_RKLS_KODE, TKP.REF_KELAS_RKLS_KODE) AS KODE_KELAS,
			MUI.MINS_NAMA AS NAMA_INSTALASI,
			TRR.TRRWT_ID AS TRRWT_ID,
			(
				SELECT 
				DIAGNOSA_UTAMA_MASUK
				FROM (
						SELECT 
						TMD.REF_JNS_DGNS_RJDG_KD,
						TMD.DTDAKHIR_KET_DIAG AS DIAGNOSA_UTAMA_MASUK
						FROM TRANS_MR_DIAGNOSA TMD
						WHERE TMD.TR_KUNJ_PAS_TKPAS_ID = " . $this->db->escape($idKunj) . "
						AND TMD.DTDAKHIR_NO_URUT_INPUT_DKT = '2'
						AND COALESCE(TMD.DTDAKHIR_ISBATAL, '0') = '0'
						ORDER BY TMD.REF_JNS_DGNS_RJDG_KD DESC
					) TBL_ROWNUM LIMIT 1
			) AS DIAGNOSA_UTAMA_MASUK,
			(
				
				SELECT 
				STRING_AGG(TMD.DTDAKHIR_KET_DIAG::TEXT, '; ' ORDER BY TMD.DTDAKHIR_KET_DIAG)
				FROM TRANS_MR_DIAGNOSA TMD
				WHERE TMD.TR_KUNJ_PAS_TKPAS_ID = " . $this->db->escape($idKunj) . "
				AND COALESCE(TMD.DTDAKHIR_ISBATAL, '0') = '0'
				GROUP BY TMD.TR_KUNJ_PAS_TKPAS_ID
			) AS DIAGNOSA_UTAMA_MASUK_SEKUNDER,
			CASE WHEN (
				SELECT COUNT(TRM_ID) FROM TRANS_RESUME_MEDIS WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			) > 0 THEN 1 ELSE 0 END IS_INPUT_RESUME,
			CASE WHEN ((SELECT COUNT(TRAP_ID) FROM TRANS_RUJUKAN_ANTAR_POLI WHERE TRANS_KUNJ_PASIEN_TKPAS_ID_TUJ = TKP.TKPAS_ID AND TRAP_ISBATAL = '0' AND TRAP_JENIS_RUJUKAN = '2') > 0) AND ((SELECT COUNT(TCB2.TCBYR_ID) FROM TRANS_CARA_BAYAR TCB2 WHERE TCB2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB2.TCBYR_JNS_BAYAR = '".__KODE_CARA_BAYAR_JKN."') >= 1) THEN 1 ELSE 0 END IS_RUJUKAN_KONTROL_POLI,
			CASE WHEN ((SELECT COUNT(TRAP_ID) FROM TRANS_RUJUKAN_ANTAR_POLI WHERE TRANS_KUNJ_PASIEN_TKPAS_ID_TUJ = TKP.TKPAS_ID AND TRAP_ISBATAL = '0' AND TRAP_JENIS_RUJUKAN = '2') > 0) AND ((SELECT COUNT(TCB2.TCBYR_ID) FROM TRANS_CARA_BAYAR TCB2 WHERE TCB2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB2.TCBYR_JNS_BAYAR = '".__KODE_CARA_BAYAR_JKN."') >= 1) THEN 'Mohon maaf, Kunjungan di poli '||MUI.MINS_NAMA||' adalah kunjungan konsultasi. Order WO Penunjang hanya bisa dibuat dari poli utama'
			END STATUS_RUJUKAN_KONTROL_POLI,
			TPJ.MST_PEG_MPG_KODE AS DPJP,
			TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_DPJP,
			COALESCE(MRU.MST_UNIT_INST_MINS_KD_REF, TKP.MST_UNIT_INSTALASI_MINS_KODE) AS KODE_INSTALASI,
			CASE WHEN TVI.TVERIFINA_ID IS NOT NULL THEN 1 ELSE 0 END IS_VERIF_INACBG,
			CASE WHEN TSKP.REF_STATUS_KUNJ_KODE_REG = '03' OR TSKP.REF_STATUS_KUNJ_KODE_REG = '04' THEN 1 ELSE 0 END IS_KELUAR,
			CASE WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '10' THEN 1 ELSE 0 END IS_LUNAS,
			CASE WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '18' THEN 1 ELSE 0 END IS_TRANSFER,
			CASE WHEN TSKP.REF_STATUS_KUNJ_KODE_RGN = '12' THEN 1 ELSE 0 END IS_KERINGANAN,
			CASE WHEN TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16' THEN 1 ELSE 0 END IS_PIUTANG,
			CASE WHEN TSHR.TSHRWT_ID IS NOT NULL THEN 1 ELSE 0 END IS_STOP_HR,
			CASE WHEN TSHR.TSHRWT_ID IS NOT NULL AND COALESCE(TSHR.TSHRWT_IS_MENINGGAL,'0') = '0' THEN 1 ELSE 0 END IS_STOP_HR_MENINGGAL,
			CASE 
				WHEN TVI.TVERIFINA_ID IS NOT NULL THEN 0
				WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01' AND (TSKP.REF_STATUS_KUNJ_KODE_BYR = '18' OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16') THEN 0
				WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '18' OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16' OR TSKP.REF_STATUS_KUNJ_KODE_BYR = '10' OR TSHR.TSHRWT_ID IS NOT NULL THEN 0
				ELSE 1		
			END IS_BOLEH_AMBIL,
			CASE 
				WHEN TVI.TVERIFINA_ID IS NOT NULL THEN 'sudah dilakukan verifikasi inacbg'
				WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '01' AND (TSKP.REF_STATUS_KUNJ_KODE_BYR = '18' OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16') THEN 'sudah dilakukan : - Transfer Tagihan, atau - Piutang, atau - Keringanan'
				WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '18' OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15' OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16' OR TSKP.REF_STATUS_KUNJ_KODE_BYR = '10' OR TSHR.TSHRWT_ID IS NOT NULL THEN 'sudah dilakukan : - Stop Hari Rawat, atau - Pelunasan, atau - Registrasi Keluar, atau - Transfer Tagihan, atau - Piutang, atau - Keringanan'
				ELSE ''		
			END STATUS_BOLEH_AMBIL,
			CASE 
				WHEN (SELECT COUNT(TCB2.TCBYR_ID) FROM TRANS_CARA_BAYAR TCB2 WHERE TCB2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TCB2.TCBYR_JNS_BAYAR = '".__KODE_CARA_BAYAR_JKN."') >= 1 
				THEN 1
				ELSE 0
			END IS_JKN
			FROM TRANS_KUNJ_PASIEN TKP
			JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN MST_RUANG MRU ON MRU.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			LEFT JOIN TRANS_VERIFIKASI_INACBG TVI ON (TVI.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID_UTAMA OR TVI.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID) AND COALESCE(TVI.TVERIFINA_ISBATAL, '0') = '0'
			LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
			LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TPJ ON TPJ.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPJ.MST_PEG_MPG_KODE
			WHERE TKP.TKPAS_ID = " . $this->db->escape($idKunj) . "
			AND COALESCE(TRR.TRRWT_ID, 1) = (
				SELECT 
				COALESCE(MAX(TRRWT_ID), 1)
				FROM TRANS_RUANG_RAWAT WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				AND COALESCE(TRRWT_ISBATAL, '0') = '0'
			)
			");
		if ($query->num_rows() > 0) {
			return $query->row_array();
		} else {
			return FALSE;
		}
	}

	/*
	 * data order penunjang
	 */

	public function dataWoPenunjangByPerujuk($param) {
		$addWhere = "";
		if (!empty($param['ID_KUNJ_PERUJUK'])) {
			$addWhere .= " AND TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $this->db->escape($param['ID_KUNJ_PERUJUK']);
			$addWhere .= " 
							AND TWO.TWPEN_ID IN(
							SELECT 
							DISTINCT
							TWO2.TWPEN_ID
							FROM TRANS_WO_PENUNJANG TWO2
							JOIN TRANS_DET_WO_PENUNJANG TDWO2 ON TDWO2.TRANS_WO_PENUNJANG_TWPEN_ID = TWO2.TWPEN_ID
							WHERE TWO2.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $this->db->escape($param['ID_KUNJ_PERUJUK']) . "
							AND COALESCE(TDWO2.TDWPEN_IS_WO, '0') = '1' 
						)";
		}
		if (!empty($param['ID_WO'])) {
			$addWhere .= " AND TWO.TWPEN_ID = " . $this->db->escape($param['ID_WO']);
		}
		$query = $this->db->query("
			SELECT 
			'idWop_'||TWO.TWPEN_ID AS \"DT_RowId\",
			CASE 
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '1' AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '1' THEN 'cancel' 
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '1' AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '0' THEN 'verified' 
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '0' AND SUBSTR(COALESCE(TWO.TWPEN_ISBATAL, '0'), 1, 1) = '1' THEN 'cancel'
				ELSE '' 
			END \"DT_RowClass\",
			TWO.TWPEN_ID AS ID_WO,
			TWO.TRANS_KUNJ_PASIEN_TKPAS_ID AS ID_KUNJ_ASAL,
			TWO.TRANS_RUANG_RAWAT_TRRWT_ID AS ID_RUANG_RAWAT,
			MUI.MINS_KODE AS KODE_DETAIL_INSTALSI,
			MUI.MINS_NAMA AS NAMA_DETAIL_INSTALASI,
			MUI.MINS_PARENT AS KODE_INSTALASI,
			TO_CHAR(TWO.TWPEN_TGL_ORDER, 'DD-MM-YYYY HH24:MI:SS') AS TGL_JAM_ORDER,
			TO_CHAR(TWO.TWPEN_TGL_ORDER, 'DD-MM-YYYY') AS TGL_ORDER,
			TO_CHAR(TWO.TWPEN_TGL_ORDER, 'HH24:MI:SS') AS JAM_ORDER,
			TWO.TWPEN_NOSAMPLE AS NO_ORDER,
			CASE 
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '1' AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '1' THEN 1
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '1' AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '0' THEN 1
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '0' AND SUBSTR(COALESCE(TWO.TWPEN_ISBATAL, '0'), 1, 1) = '1' THEN 1
				ELSE 0
			END IS_VERIF,
			CASE 
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '1' AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '1' THEN 'Batal Registrasi' 
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '1' AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '0' THEN 'Sudah Verif' 
				WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '0' AND SUBSTR(COALESCE(TWO.TWPEN_ISBATAL, '0'), 1, 1) = '1' THEN 'Batal Wo'
				ELSE 'Belum Verif' 
			END STATUS_VERIF,
			SUBSTR(COALESCE(TWO.TWPEN_ISBATAL, '0'), 1, 1) AS IS_BATAL,
			CASE WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '1' THEN TO_CHAR(TWO.TWPEN_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') END TGL_JAM_VERIF,
			TO_CHAR(TKPA.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_JAM_REG_ASAL,
			TO_CHAR(TKPA.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG_ASAL,
			TO_CHAR(TKPA.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG_ASAL,
			CASE WHEN COALESCE(TKP.TKPAS_ISBATAL, '0') = '1' THEN 1 ELSE 0 END IS_BATAL_REG,
			COALESCE(TWO.TWPEN_IS_NEXT_KUNJUNGAN, '0') AS IS_RENCANA_KUNJ,
			TO_CHAR(TWO.TWPEN_TGL_RENCANA, 'DD-MM-YYYY') AS TGL_RENCANA,
			TWO.TWPEN_KETERANGAN_KLINIS AS KETERANGAN_KLINIS
			FROM TRANS_WO_PENUNJANG TWO
			JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE
			JOIN TRANS_KUNJ_PASIEN TKPA ON TKPA.TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWO.TRANS_KUNJ_TKPAS_ID_PEN
			WHERE TWO.TWPEN_ID IS NOT NULL
			--AND CASE /*tidak batal wo sebelum verif*/
			--	WHEN COALESCE(TWO.TWPEN_IS_VERIF, '0') = '0' AND TWO.TRANS_KUNJ_TKPAS_ID_PEN IS NULL AND SUBSTR(COALESCE(TWO.TWPEN_ISBATAL, '0'), 1, 1) = '1' THEN 0
			--	ELSE 1
			--END = 1
			$addWhere
			ORDER BY TWO.TWPEN_TGL_ORDER DESC
		");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/*
	 * data order penunjang
	 */

	public function dataDetWoPenunjangById($idWo) {
		$this->db->select('TWO.TWPEN_ID AS ID_WO', FALSE);        
        $this->db->select('TDWO.TDWPEN_ID AS ID_DET_WO', FALSE);        
        $this->db->select('MPRO.MPRO_KODE AS KODE_PRODUK', FALSE);        
        $this->db->select('MPRO.MPRO_NAMA AS NAMA_PRODUK', FALSE);        
        $this->db->select('TDWO.TDWPEN_QTY AS QTY', FALSE);        
        $this->db->select('COALESCE(TDWO.TDWPEN_IS_WO, \'0\') AS IS_WO', FALSE);       
        $this->db->select('TDWO.TDWPEN_KETERANGAN AS KETERANGAN', FALSE);       
        $this->db->select('TDWO.TDWPEN_KET_VERIF AS KETERANGAN_VERIF', FALSE);       
        $this->db->select('CASE WHEN COALESCE(TDWO.TDWPEN_ISCITO, \'0\') = \'1\' THEN 1 ELSE 0 END IS_CITO', FALSE);       
        $this->db->select('TDWO.TDWPEN_HARGA AS TARIF', FALSE);       
        $this->db->select('TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE AS KODE_GROUP', FALSE);       
        $this->db->select('TDWO.MST_PKT_PROD_MPPRO_KODE AS KODE_PAKET', FALSE);
        $this->db->select('MPP.MPPRO_NAMA_PAKET AS NAMA_PAKET', FALSE);
        $this->db->select('MPP.MPPRO_JENIS_PAKET_PRODUK AS JENIS_PAKET', FALSE);
        $this->db->select('COALESCE(TDWO.TDWPEN_ISBATAL, \'0\') AS IS_BATAL', FALSE);       
        $this->db->select('CASE 
            WHEN COALESCE(TWO.TWPEN_IS_VERIF, \'0\') = \'1\' AND COALESCE(TDWO.TDWPEN_IS_VERIF, \'0\') = \'1\' AND COALESCE(TDWO.TDWPEN_IS_WO, \'0\') = \'0\' AND COALESCE(TDWO.TDWPEN_ISBATAL, \'0\') = \'1\' THEN \'deleted additional\' 
            WHEN COALESCE(TWO.TWPEN_IS_VERIF, \'0\') = \'1\' AND COALESCE(TDWO.TDWPEN_IS_VERIF, \'0\') = \'1\' AND COALESCE(TDWO.TDWPEN_ISBATAL, \'0\') = \'1\' THEN \'deleted verified\' 
            WHEN COALESCE(TDWO.TDWPEN_IS_VERIF, \'0\') = \'1\' AND COALESCE(TWO.TWPEN_IS_VERIF, \'0\') = \'1\' AND COALESCE(TDWO.TDWPEN_IS_WO, \'0\') = \'0\' THEN \'additional\' 
            WHEN COALESCE(TDWO.TDWPEN_IS_VERIF, \'0\') = \'1\' AND COALESCE(TWO.TWPEN_IS_VERIF, \'0\') = \'1\' THEN \'verified\' 
            WHEN COALESCE(TDWO.TDWPEN_IS_VERIF, \'0\') = \'0\' AND COALESCE(TWO.TWPEN_IS_VERIF, \'0\') = \'1\' THEN \'cancel\' 
            WHEN MPP.MPPRO_JENIS_PAKET_PRODUK = \'1\' THEN \'grouppaket\'
            ELSE \'\' 
        END "DT_RowClass"', FALSE);       
        $this->db->select('COALESCE(MDTP.MDTLAB_PERLU_CAT_TINDAKAN, \'0\') AS IS_CAT', FALSE);       
        $this->db->select('CASE WHEN COALESCE(MDTP.MDTLAB_PERLU_CAT_TINDAKAN, \'0\') = \'1\' THEN COALESCE(MDTP.MDTLAB_NOTIF_USER, \'harus diisi\') END NOTIF_CAT', FALSE);
        $this->db->select('MDTP.REF_JNS_TIND_RS_JDW_RJTRST_KD AS TIND_RS_JDW', FALSE); 
        $this->db->select('MDTP.MDTLAB_JENIS_FORM_KHUSUS AS JENIS_FORM_KHUSUS', FALSE);        
        $this->db->select("CASE 
	    	WHEN MDTP.MDTLAB_JENIS_FORM_KHUSUS = '".FORM_KHUSUS_PA."' AND DTIFPA.DTIFPA_ID IS NOT NULL THEN DTIFPA.DTIFPA_TGL 
    	ELSE  NULL END DATE_TINDAKAN");//hafidz
        $this->db->from("TRANS_WO_PENUNJANG TWO");
        $this->db->join("TRANS_DET_WO_PENUNJANG TDWO", "TDWO.TRANS_WO_PENUNJANG_TWPEN_ID = TWO.TWPEN_ID");
        $this->db->join("MST_PRODUK MPRO", "MPRO.MPRO_KODE = TDWO.MST_PRODUK_MPRO_KODE");
        $this->db->join('MST_PAKET_PRODUK MPP', 'MPP.MPPRO_KODE = TDWO.MST_PKT_PROD_MPPRO_KODE', 'LEFT');
        $this->db->join("MST_DET_TIND_PENUNJANG MDTP", "MDTP.MST_PROD_MPRO_KODE = TDWO.MST_PRODUK_MPRO_KODE AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE");

        $this->db->join("DET_TRANS_INPUT_FORM_PA DTIFPA ", "DTIFPA.TR_DET_WO_PNJNG_TDWPEN_ID = TDWO.TDWPEN_ID AND TDWO.TDWPEN_ISBATAL = '0'", "LEFT");//hafidz

        $this->db->where("TWO.TWPEN_ID", $idWo, FALSE);
        $this->db->order_by("TDWO.TDWPEN_ID", "ASC");

        $res = $this->db->get();

        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return NULL;
        }
	}

	/*
	 * proses batal wo penunjang
	 */

	function batalWoPenunjang($dataBatal) {
		$status = TRUE;
		$message = '';
		$userId = $this->session->userdata('userid');

		$query1 = $this->db->query("
			SELECT 
			COALESCE(TWPEN_IS_VERIF, '0') AS IS_VERIF
			FROM TRANS_WO_PENUNJANG 
			WHERE TWPEN_ID = '" . $dataBatal['TWPEN_ID'] . "' 
			AND TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $dataBatal['TRANS_KUNJ_PASIEN_TKPAS_ID'] . "'
			");
		if ($query1->num_rows() > 0) {
			if ($query1->row()->IS_VERIF == '0') {
				$this->db->trans_begin();

				$this->db->set('twpen_isbatal', '1');
				$this->db->set('ref_alasan_rals_kode', $dataBatal['REF_ALASAN_RALS_KODE']);
				$this->db->set('twpen_ket_batal', $dataBatal['TWPEN_KET_BATAL']);
				$this->db->set('twpen_userbatal', $userId);
				$this->db->set('twpen_bataldate', 'NOW()', FALSE);
				$this->db->where('twpen_id', $dataBatal['TWPEN_ID']);
				$this->db->where('trans_kunj_pasien_tkpas_id', $dataBatal['TRANS_KUNJ_PASIEN_TKPAS_ID']);
				$this->db->where("(TWPEN_IS_VERIF IS NULL OR TWPEN_IS_VERIF = '0')");
				$this->db->update('trans_wo_penunjang');
				if ($this->db->affected_rows() > 0) {
					$this->db->set('tdwpen_isbatal', '1');
					$this->db->set('ref_alasan_rals_kode', $dataBatal['REF_ALASAN_RALS_KODE']);
					$this->db->set('tdwpen_ket_batal', $dataBatal['TWPEN_KET_BATAL']);
					$this->db->set('tdwpen_userbatal', $userId);
					$this->db->set('tdwpen_bataldate', 'NOW()', FALSE);
					$this->db->where('trans_wo_penunjang_twpen_id', $dataBatal['TWPEN_ID']);
					$this->db->where("(TDWPEN_ISBATAL IS NULL OR TDWPEN_ISBATAL = '0')");
					$this->db->update('trans_det_wo_penunjang');
				} else {
					$status = FALSE;
					$message = 'Data Order tidk ditemukan atau sudah diverifikasi';
				}
				if ($this->db->trans_status() === FALSE || $status == FALSE) {
					$this->db->trans_rollback();
					$status = FALSE;
				} else {
					$this->db->trans_commit();
					$status = TRUE;
				}
			} else {
				$status = FALSE;
				$message = 'Work Order sudah diverifikasi/diambil tidak dapat dibatalkan';
			}
		} else {
			$status = FALSE;
			$message = 'Work Order tidak ditemukan atau sudah dibatalkan';
		}
		return array(
			'status' => $status,
			'message' => $message
		);
	}

	function dataCetakLabelWoPenunjang($idTrans, $idKunj) {
		$query = $this->db->query("
			SELECT
			TWO.TRANS_KUNJ_PASIEN_TKPAS_ID AS ID_KUNJ_ASAL,
			TWO.MST_UNIT_INSTALASI_MINS_KODE AS KODE_INSTALASI,
			TWO.TWPEN_NOREG AS NO_REG_ASAL,
			TWO.TWPEN_NOMR AS NO_RM,
			TO_CHAR(TWO.TWPEN_TGL_ORDER, 'DD/MM/YYYY HH24:MI') AS TGL_ORDER, 
			UPPER(MPAS.MPAS_NAMA) AS NAMA_PASIEN,
			TO_CHAR(MPAS.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TGL_LAHIR,
			TO_CHAR(MPAS.MPAS_TGL_LHR, 'DD/MM/YYYY') AS TGL_LAHIR_STR,
			TWO.TWPEN_NOSAMPLE AS NO_SAMPLE,
			UPPER(TDWO.TDWPEN_SAMPLERS) AS NO_SAMPLE_RS,
			DATE_TRUNC('day', ( (DATE_TRUNC('day', NOW()) - DATE_TRUNC('day', MPAS.MPAS_TGL_LHR)) / 365.25),0) UMUR,
			COALESCE(SIP.SIPEN_IS_UNIT,'0') AS IS_UNIT,
			SIP.SIPEN_PRINTER_LABEL AS JENIS_PRINTER
			FROM TRANS_WO_PENUNJANG TWO
			JOIN TRANS_DET_WO_PENUNJANG TDWO ON TDWO.TRANS_WO_PENUNJANG_TWPEN_ID = TWO.TWPEN_ID
			JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TWO.TWPEN_NOMR
			LEFT JOIN SET_INSTALASI_PENUNJANG SIP ON SIP.MST_UNIT_INS_MSIN_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE
			WHERE TWO.TWPEN_ID = '$idTrans'
			AND TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunj'
			AND (TWO.TWPEN_ISBATAL = '0' OR TWO.TWPEN_ISBATAL IS NULL)
			");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	function countGroupCetak($idWo) {
		$query = $this->db->query("
			SELECT 
			DISTINCT
			--TDWO.MST_PRODUK_MPRO_KODE,
			--RGTP.RGTPEN_KODE,
			--RGTPP.RGTPEN_KODE,
			--COALESCE(RGTPP.RGTPEN_KODE, RGTP.RGTPEN_KODE) AS KODE_GROUP,
			CASE 
				WHEN TDWO.MST_PRODUK_MPRO_KODE IN('01.12.1140',  '01.12.102', '01.12.268', '01.12.275') THEN COALESCE(RGTPP.RGTPEN_KODE, RGTP.RGTPEN_KODE)||'-'||TDWO.MST_PRODUK_MPRO_KODE
				ELSE COALESCE(RGTPP.RGTPEN_KODE, RGTP.RGTPEN_KODE)
			END GROUP_CETAK
			FROM TRANS_WO_PENUNJANG TWO
			JOIN TRANS_DET_WO_PENUNJANG TDWO ON TDWO.TRANS_WO_PENUNJANG_TWPEN_ID = TWO.TWPEN_ID
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTPP ON RGTPP.RGTPEN_KODE = RGTP.RGTPEN_PARENT
			WHERE TWO.TWPEN_ID = '$idWo'
			AND COALESCE(TDWO.TDWPEN_ISBATAL, '0') = '0'
			");
		return $query->num_rows();
	}

	function dataCetakBarcodeTabung($idWo) {
		$query = $this->db->query("
			SELECT 
			DISTINCT
			COALESCE(RGTPP.RGTPEN_KODE, RGTP.RGTPEN_KODE)||'-'||COALESCE(MJTS.MJTS_LABEL, '') AS GROUP_CETAK_TS,
			COALESCE(MJTS.MJTS_LABEL, '') AS LABEL_TS
			FROM TRANS_WO_PENUNJANG TWO
			JOIN TRANS_DET_WO_PENUNJANG TDWO ON TDWO.TRANS_WO_PENUNJANG_TWPEN_ID = TWO.TWPEN_ID
			LEFT JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.MST_PROD_MPRO_KODE = TDWO.MST_PRODUK_MPRO_KODE AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN MST_JENIS_TEMPAT_SAMPLE MJTS ON MJTS.MJTS_KODE = MDTP.MST_JNS_TMP_SAMPLE_MJTS_KODE
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTPP ON RGTPP.RGTPEN_KODE = RGTP.RGTPEN_PARENT
			WHERE TWO.TWPEN_ID = '$idWo'
			AND COALESCE(TDWO.TDWPEN_ISBATAL, '0') = '0'
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function dataCetakBarcodeSampleTabung($idWo) {
		$query = $this->db->query("
			SELECT 
			STRING_AGG(MPRO.MPRO_LABEL::TEXT, '#' 
		   		ORDER BY 
				  	COALESCE(RGTP2.RGTPEN_NOURUT, RGTP.RGTPEN_NOURUT),
				  	COALESCE(RGTP.RGTPEN_NOURUT, 0),
				  	COALESCE(MDTP.MDTLAB_NOURUT, 0),
				 	RGTP2.RGTPEN_NAMA ASC,
				 	RGTP.RGTPEN_NAMA ASC,
				 	MPRO.MPRO_NAMA ASC
		 	) AS LABEL_TINDAKAN,
			
			TRIM(RJS.RJSMPL_KODE||'_'||COALESCE(MJTS.MJTS_KODE, '')) AS KODE_SAMPLE,
			CASE WHEN MJTS.MJTS_LABEL IS NOT NULL THEN TRIM(RJS.RJSMPL_NAMA||' ('||COALESCE(MJTS.MJTS_LABEL, '')||')')
				ELSE RJS.RJSMPL_NAMA 
			END NAMA_SAMPLE,
			RJS.RJSMPL_KODE_LIS AS KODE_ADD,
			COALESCE(MJTS.MJTS_LABEL, '') AS LABEL_TS,
			CASE WHEN SUM(COALESCE(TDWO.TDWPEN_ISCITO, '0')) > 0 THEN '1' ELSE '0' END IS_CITO,
			COALESCE(RGTP2.RGTPEN_NOURUT, RGTP.RGTPEN_NOURUT) AS URUT
			FROM TRANS_WO_PENUNJANG TWO
			JOIN TRANS_DET_WO_PENUNJANG TDWO ON TDWO.TRANS_WO_PENUNJANG_TWPEN_ID = TWO.TWPEN_ID
			JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TDWO.MST_PRODUK_MPRO_KODE
			LEFT JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.MST_PROD_MPRO_KODE = TDWO.MST_PRODUK_MPRO_KODE 
				AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN MST_JENIS_TEMPAT_SAMPLE MJTS ON MJTS.MJTS_KODE = MDTP.MST_JNS_TMP_SAMPLE_MJTS_KODE
			LEFT JOIN REF_JENIS_SAMPLE RJS ON RJS.RJSMPL_KODE = MDTP.REF_JNS_SMPL_RJSMPL_KOD
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = TDWO.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP2 ON RGTP2.RGTPEN_KODE = RGTP.RGTPEN_PARENT
			WHERE TWO.TWPEN_ID = '$idWo'
			AND COALESCE(TDWO.TDWPEN_ISBATAL, '0') = '0'
			AND MPRO.MPRO_LABEL IS NOT NULL
			AND RJS.RJSMPL_NAMA IS NOT NULL

			GROUP BY 
			TRIM(RJS.RJSMPL_KODE||'_'||COALESCE(MJTS.MJTS_KODE, '')),
			CASE WHEN MJTS.MJTS_LABEL IS NOT NULL THEN TRIM(RJS.RJSMPL_NAMA||' ('||COALESCE(MJTS.MJTS_LABEL, '')||')')
				ELSE RJS.RJSMPL_NAMA 
			END,
			RJS.RJSMPL_KODE_LIS,
			COALESCE(MJTS.MJTS_LABEL, ''),
			COALESCE(RGTP2.RGTPEN_NOURUT, RGTP.RGTPEN_NOURUT)
			
			ORDER BY COALESCE(RGTP2.RGTPEN_NOURUT, RGTP.RGTPEN_NOURUT) ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function cekSampleWoPenunjangA($idWo) {
		$produkLabelA = getKonstantaStringQuote('produk_label_a');
		$query = $this->db->query("
			SELECT 
			COUNT(TDWO.TDWPEN_ID) AS JUMLAH
			FROM TRANS_WO_PENUNJANG TWO
			JOIN TRANS_DET_WO_PENUNJANG TDWO ON TDWO.TRANS_WO_PENUNJANG_TWPEN_ID = TWO.TWPEN_ID
			WHERE TWO.TWPEN_ID = '$idWo'
			AND (TWO.TWPEN_ISBATAL = '0' OR TWO.TWPEN_ISBATAL IS NULL)
			AND (TDWO.TDWPEN_ISBATAL = '0' OR TDWO.TDWPEN_ISBATAL IS NULL)
			AND TDWO.MST_PRODUK_MPRO_KODE IN($produkLabelA)
			");
		if ($query->num_rows() > 0) {
			if ($query->row()->JUMLAH > 0) {
				return TRUE;
			} else {
				return FALSE;
			}
		} else {
			return FALSE;
		}
	}

	public function loadRefJenisSupervisi($param = array()) {
		$where = "";

		if (!empty($param['kode_produk'])) {
			$produk = $this->db->query("SELECT MPRO.MPRO_TIPE_TIND FROM MST_PRODUK MPRO WHERE MPRO.MPRO_KODE = '" . $param['kode_produk'] . "'")->row();
			$where .= " AND RJS.RJSV_TIPE_TIND = '" . $produk->MPRO_TIPE_TIND . "' ";
		} else {
			return FALSE;
		}

		$query = $this->db->query("
                    SELECT *
                    FROM (
                        SELECT 
                            RJS.RJSV_KODE AS KODE
                            ,RJS.RJSV_NAMA AS NAMA
                            ,RJS.RJSV_TIPE_TIND AS KODE_TIPE_TIND
                            ,RJS.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_JENIS_PELAYANAN
                            ,RJS.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
                            ,COALESCE(RJS.RJSV_IS_INPUT_DOKTER, '0') AS IS_DOKTER
                            ,CASE 
                                WHEN '|' || RJS.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 6) . "|%' 
                                THEN 1
                                WHEN '|' || RJS.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 4) . "|%' 
                                    AND (
                                        SELECT COUNT(*)
                                        FROM REF_JENIS_SUPERVISI RJSP
                                        WHERE RJSP.RJSV_ISAKTIF = '1'
                                        AND RJSP.RJSV_KODE != RJS.RJSV_KODE
                                        AND RJSP.RJSV_NAMA = RJS.RJSV_NAMA
                                        AND RJSP.RJSV_TIPE_TIND = RJS.RJSV_TIPE_TIND
                                        AND (
                                            RJSP.REF_JENIS_PELAYANAN_RJPLY_KODE IS NULL
                                            OR '|' || RJSP.REF_JENIS_PELAYANAN_RJPLY_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 2) . "|%'
                                        )
                                        AND '|' || RJSP.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 6) . "|%' 
                                    ) = 0
                                THEN 1
                                WHEN '|' || RJS.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 2) . "|%' 
                                    AND (
                                        SELECT COUNT(*)
                                        FROM REF_JENIS_SUPERVISI RJSP
                                        WHERE RJSP.RJSV_ISAKTIF = '1'
                                        AND RJSP.RJSV_KODE != RJS.RJSV_KODE
                                        AND RJSP.RJSV_NAMA = RJS.RJSV_NAMA
                                        AND RJSP.RJSV_TIPE_TIND = RJS.RJSV_TIPE_TIND
                                        AND (
                                            RJSP.REF_JENIS_PELAYANAN_RJPLY_KODE IS NULL
                                            OR '|' || RJSP.REF_JENIS_PELAYANAN_RJPLY_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 2) . "|%'
                                        )
                                        AND (
                                            '|' || RJSP.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 4) . "|%' 
                                            OR '|' || RJSP.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 6) . "|%' 
                                        )
                                    ) = 0
                                THEN 1
                                WHEN RJS.MST_UNIT_INSTALASI_MINS_KODE IS NULL
                                    AND (
                                        SELECT COUNT(*)
                                        FROM REF_JENIS_SUPERVISI RJSP
                                        WHERE RJSP.RJSV_ISAKTIF = '1'
                                        AND RJSP.RJSV_KODE != RJS.RJSV_KODE
                                        AND RJSP.RJSV_NAMA = RJS.RJSV_NAMA
                                        AND RJSP.RJSV_TIPE_TIND = RJS.RJSV_TIPE_TIND
                                        AND (
                                            RJSP.REF_JENIS_PELAYANAN_RJPLY_KODE IS NULL
                                            OR '|' || RJSP.REF_JENIS_PELAYANAN_RJPLY_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 2) . "|%'
                                        )
                                        AND (
                                            '|' || RJSP.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 2) . "|%' 
                                            OR '|' || RJSP.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 4) . "|%' 
                                            OR '|' || RJSP.MST_UNIT_INSTALASI_MINS_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 6) . "|%' 
                                        )
                                    ) = 0
                                THEN 1
                                ELSE 0
                            END IS_TAMPIL
                            ,COALESCE(RJS.RJSV_IS_CEK_PRESENSI, '0') AS IS_PRESENSI	
                        FROM REF_JENIS_SUPERVISI RJS
                        WHERE RJS.RJSV_ISAKTIF = '1'
                        AND (
                            RJS.REF_JENIS_PELAYANAN_RJPLY_KODE IS NULL
                            OR '|' || RJS.REF_JENIS_PELAYANAN_RJPLY_KODE || '|' LIKE '%|" . substr($param['kode_unit_instalasi'], 0, 2) . "|%'
                        )
                        $where
                        ORDER BY RJS.RJSV_NAMA ASC
                    )
                    WHERE IS_TAMPIL = 1
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	function dataInstalasiWoPenunjang($kode = '', $ruangInstalasi = '') {
		if(empty($kode)){
			$kode = JNS_PLY_PENUNJANG;
		}
		$addWhere = '';
		if(!empty($ruangInstalasi)){
			$idMap = NULL;
			$map = $this->mapDefaultInstalasiWop($ruangInstalasi);
			if(!empty($map)){
				$idMap = $map->MUIWP_ID;
			}
			if(!empty($idMap)){
				$addWhere .= "
				AND MUI2.MINS_PARENT IN(
					/*lab*/
					SELECT 
					MUI3.MINS_PARENT AS KODE_PARENT
					FROM MAP_UNIT_INST_WO_PENUNJANG MUIP
					JOIN MST_UNIT_INSTALASI MUI3 ON MUI3.MINS_KODE = MUIP.MST_UNIT_INST_MINS_KODE_LAB
					WHERE MUIP.MUIWP_ID = " . $this->db->escape($idMap) . "
					
					UNION		
					/*rad*/
					SELECT 
					MUI3.MINS_PARENT AS KODE_PARENT
					FROM MAP_UNIT_INST_WO_PENUNJANG MUIP
					JOIN MST_UNIT_INSTALASI MUI3 ON MUI3.MINS_KODE = MUIP.MST_UNIT_INST_MINS_KODE_RAD
					WHERE MUIP.MUIWP_ID = " . $this->db->escape($idMap) . "
					
					UNION
					/*pa*/
					SELECT 
					MUI3.MINS_PARENT AS KODE_PARENT
					FROM MAP_UNIT_INST_WO_PENUNJANG MUIP
					JOIN MST_UNIT_INSTALASI MUI3 ON MUI3.MINS_KODE = MUIP.MST_UNIT_INST_MINS_KODE_PA
					WHERE MUIP.MUIWP_ID = " . $this->db->escape($idMap) . "
					
					UNION
					/*jan*/
					SELECT 
					MUI3.MINS_PARENT AS KODE_PARENT
					FROM MAP_UNIT_INST_WO_PENUNJANG MUIP
					JOIN MST_UNIT_INSTALASI MUI3 ON MUI3.MINS_KODE = MUIP.MST_UNIT_INST_MINS_KODE_JAN
					WHERE MUIP.MUIWP_ID = " . $this->db->escape($idMap) . "
					UNION
					/*PA 2*/
					SELECT 
					MUI3.MINS_PARENT AS KODE_PARENT
					FROM MAP_UNIT_INST_WO_PENUNJANG MUIP
					JOIN MST_UNIT_INSTALASI MUI3 ON MUI3.MINS_KODE = MUIP.MST_UNIT_INST_MINS_KODE_PA2
					WHERE MUIP.MUIWP_ID = " . $this->db->escape($idMap) . "

					UNION
					/*UPTD*/
					SELECT 
					MUI3.MINS_PARENT AS KODE_PARENT
					FROM MAP_UNIT_INST_WO_PENUNJANG MUIP
					JOIN MST_UNIT_INSTALASI MUI3 ON MUI3.MINS_KODE = MUIP.MST_UNIT_INST_MINS_KODE_UPTD
					WHERE MUIP.MUIWP_ID = " . $this->db->escape($idMap) . "
				)";
			}else{
				$addWhere .= " AND MUI2.MINS_PARENT IN('')";
			}
		}
		$query = $this->db->query("
			SELECT 
			MUI.MINS_KODE AS KODE,
			MUI.MINS_NAMA AS NAMA
			FROM MST_UNIT_INSTALASI MUI
			WHERE MUI.MINS_ISAKTIF = '1'
			AND MUI.MINS_LEVEL = '2'
			AND MUI.MINS_PARENT = '" . JNS_PLY_PENUNJANG . "'
			AND MUI.MINS_KODE IN(
				SELECT DISTINCT MUI2.MINS_PARENT 
				FROM MST_UNIT_INSTALASI MUI2
				JOIN SET_INSTALASI_PENUNJANG SIP2 ON SIP2.MST_UNIT_INS_MSIN_KODE = MUI2.MINS_KODE
				WHERE MUI2.MINS_ISAKTIF = '1'
				AND SIP2.SIPEN_IS_ALLOW_WO = '1'
				$addWhere
			)
			ORDER BY KODE ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function dataDetailInstalasiWoPenunjang($kode, $isParent = TRUE, $checkPrevilage = FALSE) {
		$addWhere = "";
		if($isParent == TRUE){
			$addWhere .= " AND MUI.MINS_PARENT = " . $this->db->escape($kode);
		}else{
			$addWhere .= " AND MUI.MINS_KODE = " . $this->db->escape($kode);
		}
		if($checkPrevilage == TRUE){
			$isAdmin = $this->session->userdata('isadmin');
			$groupUnitIn = $this->session->userdata('group_all_unit');
			$arrGroupUnitIn = explode('#', $groupUnitIn);
			if ($isAdmin == '0') {
				$strGroupUnitIn = "";
				foreach ($arrGroupUnitIn as $val) {
					if(empty($strGroupUnitIn)){
						$strGroupUnitIn .= "('insta','".$val."')";
					}else{
						$strGroupUnitIn .= ", ('insta','".$val."')";
					}
				}
				$addWhere .= " AND ('insta', MINS_KODE) IN (".$strGroupUnitIn.")";
			}
		}
		$query = $this->db->query("
			SELECT 
			MUI.MINS_KODE AS KODE,
			MUI.MINS_NAMA AS NAMA,
			SIP.SIPEN_IS_ALLOW_JADWAL_WO AS IS_ALLOW_JADWAL_WO
			FROM MST_UNIT_INSTALASI MUI
			JOIN SET_INSTALASI_PENUNJANG SIP ON SIP.MST_UNIT_INS_MSIN_KODE = MUI.MINS_KODE
			WHERE MUI.MINS_ISAKTIF = '1'
			AND MUI.MINS_LEVEL = '3'
			AND SIP.SIPEN_IS_ALLOW_WO = '1'
			$addWhere
			ORDER BY KODE ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	public function loadRefKeadaanKeluar($param = array()) {
		$where = "";

		if (isset($param['is_meninggal'])) {
			$where .= " AND COALESCE(RKK.RKK_IS_MENINGGAL, '0') = '" . $param['is_meninggal'] . "' ";
		}

		$query = $this->db->query("
			SELECT RKK.RKK_KODE AS KODE
				,RKK.RKK_NAMA AS NAMA
				,COALESCE(RKK.RKK_IS_KEMBALI_HASIL, '0') AS IS_KBL_HASIL
				,COALESCE(RKK.RKK_IS_MENINGGAL, '0') AS IS_MENINGGAL
				,RKK.RKK_STATUS_KUNJ_BERIKUTNYA AS KODE_STATUS_KUNJ_BERIKUTNYA
			FROM REF_KEADAAN_KELUAR RKK
			WHERE COALESCE(RKK.RKK_ISAKTIF, '0') = '1' $where
			ORDER BY RKK.RKK_NAMA ASC	
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadMstPegResiden($param = array()) {
		$where = "";
		$paging = "";

		if (!empty($param['kode_pegawai'])) {
			$where .= " AND MPR.MPRES_KODE IN ('" . str_replace(',', "','", $param['kode_pegawai']) . "') ";
		}
		if (!empty($param['nama_pegawai'])) {
			$where .= " AND LOWER(MPR.MPRES_NAMA) LIKE  '%" . strtolower($param['nama_pegawai']) . "%' ";
		}
		if (!empty($param['kode_unit_instalasi'])) {
			$where .= " AND (MPR.MST_UNIT_INSTALASI_MINS_KODE = '" . substr($param['kode_unit_instalasi'], 0, 2) . "' OR MPR.MST_UNIT_INSTALASI_MINS_KODE = '" . substr($param['kode_unit_instalasi'], 0, 4) . "' OR MPR.MST_UNIT_INSTALASI_MINS_KODE = '" . substr($param['kode_unit_instalasi'], 0, 6) . "') ";
		}
		if (!empty($param['tanggal_registrasi'])) {
			$where .= " AND (DATE_TRUNC('day', TO_DATE('" . $param['tanggal_registrasi'] . "', 'DD-MM-YYYY HH24:MI:SS')) >= DATE_TRUNC('day', MPR.MPRES_NO_TGL_AWAL) AND DATE_TRUNC('day', TO_DATE('" . $param['tanggal_registrasi'] . "', 'DD-MM-YYYY HH24:MI:SS')) <= DATE_TRUNC('day', MPR.MPRES_NO_TGL_AKHIR)) ";
		}
		if (!empty($param['kode_smf']) || !empty($param['kode_smf_lain'])) {
			$where .= " AND (MPR.MST_SMF_MSMF_KODE = '" . $param['kode_smf'] . "' OR MPR.MST_SMF_MSMF_KODE IN ('" . implode("','", explode('|', $param['kode_smf_lain'])) . "') ) ";
		} else if (!empty($param['grup_smf'])) {
			$where .= " AND MPR.MST_SMF_MSMF_KODE IN ('" . implode("','", $param['grup_smf']) . "') ";
		}

		if (isset($param['start']) && isset($param['limit'])) {
			$paging .= " WHERE NO >= " . $param['start'] . " AND NO <= " . $param['limit'] . "";
		}

		$query = $this->db->query("
			SELECT * 
			FROM(
				SELECT MPR.MPRES_KODE AS KODE
					,INITCAP(MPR.MPRES_NAMA) AS NAMA
					,MPR.MST_SMF_MSMF_KODE AS KODE_SMF
					,MS.MSMF_NAMA AS NAMA_SMF
					,MPR.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
					,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
					,ROW_NUMBER() OVER (
							ORDER BY MPR.MPRES_NAMA ASC
							) AS NO
				FROM MST_PEG_RESIDENT MPR
				LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MPR.MST_SMF_MSMF_KODE
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MPR.MST_UNIT_INSTALASI_MINS_KODE
				WHERE COALESCE(MPR.MPRES_ISAKTIF, '0') = '1' $where
				ORDER BY MPR.MPRES_NAMA ASC
			)$paging
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadRefJenisDpjp($param = array()) {
		$where = "";

		if (isset($param['is_utama'])) {
			$where .= " AND COALESCE(RJPD.RJPJD_IS_UTAMA, '0') = '" . $param['is_utama'] . "' ";
		} else {
			$where .= " AND COALESCE(RJPD.RJPJD_IS_UTAMA, '0') = '0' ";
		}

		$query = $this->db->query("
			SELECT RJPD.RJPJD_KODE AS KODE
				,RJPD.RJPJD_NAMA AS NAMA
				,COALESCE(RJPD.RJPJD_IS_UTAMA, '0') AS IS_UTAMA
			FROM REF_JNS_PJ_DOKTER RJPD
			WHERE COALESCE(RJPD.RJPJD_ISAKTIF, '0') = '1' $where
			ORDER BY RJPD.RJPJD_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function defaultTglTindakanOperasi($param = array()) {
		$query = $this->db->query("
			SELECT TO_CHAR(TJO.TJOPR_TGL_MULAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MULAI
					,TO_CHAR(TJO.TJOPR_TGL_SELESAI, 'DD-MM-YYYY HH24:MI:SS') AS TGL_SELESAI
			FROM TRANS_WO_OPERASI TWO
			INNER JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
			WHERE COALESCE(TWO.TWOPR_IS_BATAL, '0') = '0'
				AND TWO.TR_KUNJ_PAS_TKPAS_ID_OPR = '" . $param['kode_kunjungan'] . "'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/*
	 * part hapus
	 * fungsi akan dihapus ketika semua perubahan dpjp sudah aktif
	 */

	public function load_data_dokter_penanggung_jawab($param) {
		$where = "";
		$query = $this->db->query("
            SELECT TMPDP.TMRPJPLY_ID AS KODE_TRANSAKSI_DPJP
                    ,TMPDP.MST_PEG_MPG_KODE AS KODE_DOKTER
                    ,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER
                    ,TMPDP.TMRPJPLY_NAMA AS NAMA_DOKTER_MANUAL_RESIDEN
                    ,TMPDP.REF_JNS_PJ_DKT_RJPJD_KODE AS KODE_JENIS_DOKTER_DPJP
                    ,COALESCE(RJPD.RJPJD_NAMA, '-') AS NAMA_JENIS_DOKTER_DPJP
                    ,TO_CHAR(TMPDP.TMRPJPLY_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LAST_UPDATE
                    ,TMPDP.TMRPJPLY_USERUPDATE AS USER_UPDATE
                    ,TMPDP.MST_PEG_RES_MPRES_KODE AS KODE_DOKTER_RESIDEN
                    ,INITCAP(COALESCE(MPR.MPRES_NAMA, '-')) AS NAMA_DOKTER_RESDIEN
                    ,TMPDP.TRANS_KUNJ_TKPAS_ID AS KODE_KUNJUNGAN
                    ,TMPDP.TMRPJPLY_NOREG AS NOREG
                    ,TMPDP.TMRPJPLY_NOMR AS NORM
                    ,COALESCE(TMPDP.TMRPJPLY_IS_INPUT_IRM, 0) AS IS_INPUT_RM
                    ,COALESCE(TMPDP.TMRPJPLY_DOKTER_SK, '-') AS NAMA_DOKTER_SK
                    ,CASE WHEN TMPDP.MST_PEG_MPG_KODE IS NOT NULL
                        THEN 0
                        ELSE 1
                        END IS_RESIDEN
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN (
                    SELECT TKP.TKPAS_ID
                            ,MIN(TMPDP.TMRPJPLY_ID) AS TMRPJPLY_ID
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
                    WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                            AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
                    GROUP BY TKP.TKPAS_ID
                    ) TMPDP_SUB ON TMPDP_SUB.TKPAS_ID = TKP.TKPAS_ID
            INNER JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TMRPJPLY_ID = TMPDP_SUB.TMRPJPLY_ID
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPDP.MST_PEG_MPG_KODE
            LEFT JOIN REF_JNS_PJ_DOKTER RJPD ON RJPD.RJPJD_KODE = TMPDP.REF_JNS_PJ_DKT_RJPJD_KODE
            LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TMPDP.MST_PEG_RES_MPRES_KODE
            WHERE COALESCE(TKP.TKPAS_ISBATAL, 0) = 0
                    AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadTransDivisiPasien($param = array()) {
		$clause = array();
		$where = "";

		$clause[] = " TDP.TDP_IS_BATAL = '0' ";

		if (!empty($param['kode_trans_pelayanan'])) {
			$clause[] = " TDP.TRANS_PLY_PAS_TPPAS_ID = '" . $param['kode_trans_pelayanan'] . "' ";
		}

		if (!empty($param['kode_divisi'])) {
			$clause[] = " TDP.MST_DIV_PLY_MDPLY_KODE = '" . $param['kode_divisi'] . "' ";
		}

		if (!empty($param['kode_kunjungan'])) {
			$clause[] = " TDP.TRANS_KUNJ_PAS_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT TDP.TDP_ID AS KODE_TRANSAKSI
				,TDP.TRANS_KUNJ_PAS_TKPAS_ID AS KODE_KUNJUNGAN
				,TDP.TDP_NOREG AS NOREG
				,TDP.TDP_NOMR AS NORM
				,TO_CHAR(TDP.TDP_TANGGAL_DIRUJUK, 'DD-MM-YYYY HH24:MI:SS') AS TGL_DIRUJUK
				,TDP.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI
				,MDP.MDPLY_NAMA AS NAMA_DIVISI
				,CASE WHEN TDP.MST_PEGAWAI_MPG_KODE IS NOT NULL THEN MDP.MDPLY_NAMA || ' - ' ||
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ' AND NOT MP.MPG_GELAR_DEPAN = '-') THEN MP.MPG_GELAR_DEPAN END ||
						CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ' AND NOT MP.MPG_GELAR_DEPAN = '-') THEN ' ' END ||
						INITCAP(MP.MPG_NAMA) ||
						CASE WHEN (MP.MPG_GELAR_BELAKANG IS NOT NULL AND NOT MP.MPG_GELAR_BELAKANG = ' ' AND NOT MP.MPG_GELAR_BELAKANG = '-') THEN ', ' ||
						MP.MPG_GELAR_BELAKANG ELSE '' END
					ELSE MDP.MDPLY_NAMA END AS NAMA_DIVISI_DOKTER
				,TO_CHAR(TDP.TDP_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
				,TDP.TDP_USERUPDATE AS USER_UPDATE
				,TDP.TRANS_PLY_PAS_TPPAS_ID AS KODE_TRANS_PLY
				,COALESCE(MDP.MDPLY_ISDEFAULT, 0) AS IS_DEFAULT
			FROM TRANS_DIVISI_PASIEN TDP
			LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TDP.MST_DIV_PLY_MDPLY_KODE
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TDP.MST_PEGAWAI_MPG_KODE 
			$where
			ORDER BY TDP.TDP_ID ASC	
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadMstDivisi($param = array()) {
		$where = "";

		if (!empty($param['kode_unit'])) {
			$where .= " AND MDP.MST_UNIT_INS_MINS_KODE = '" . $param['kode_unit'] . "' ";
		}

		if (!empty($param['kode_divisi'])) {
			is_array($param['kode_divisi']) ? $where .= " AND MDP.MDPLY_KODE IN ('" . implode("','", $param['kode_divisi']) . "') " : $where .= " AND MDP.MDPLY_KODE = '" . $param['kode_divisi'] . "' ";
		}

		$query = $this->db->query("
			SELECT MDP.MDPLY_KODE AS KODE
				,MDP.MDPLY_NAMA AS NAMA
				,MDP.MST_UNIT_INS_MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
				,COALESCE(MDP.MDPLY_ISDEFAULT, 0) AS IS_DEFAULT
				,MDP.MST_SUB_SMF_MSSMF_KODE AS KODE_SUB_SMF
				,MSS.MSSMF_NAMA AS NAMA_SUB_SMF
			FROM MST_DIVISI_PELAYANAN MDP
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MDP.MST_UNIT_INS_MINS_KODE
			LEFT JOIN MST_SUB_SMF MSS ON MSS.MSSMF_KODE = MDP.MST_SUB_SMF_MSSMF_KODE
			WHERE COALESCE(MDP.MDPLY_ISAKTIF, '0') = '1' $where
			ORDER BY MDP.MDPLY_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function saveTransDivisi($param = array()) {
		$this->db->trans_begin();

		if (!empty($param['data'])) {
			foreach ($param['data'] as $value) {
				$this->db->set('trans_kunj_pas_tkpas_id', $value['KODE_KUNJUNGAN']);
				$this->db->set('tdp_noreg', $value['NOREG']);
				$this->db->set('tdp_nomr', $value['NORM']);
				$this->db->set('mst_div_ply_mdply_kode', $value['KODE_DIVISI']);
				$this->db->set('tdp_lastupdate', 'NOW()', FALSE);
				$this->db->set('tdp_userupdate', $this->session->userdata('userid'));
				$this->db->set('tdp_tanggal_dirujuk', "TO_DATE('" . $value['TGL_DIRUJUK'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
				if (!empty($value['KODE_TRANSAKSI'])) {
					$this->db->where('tdp_id', $value['KODE_TRANSAKSI']);
					$this->db->update('trans_divisi_pasien');
				} else {
					$this->db->set('tdp_id', "NEXTVAL('sc_trans_divisi_pasien')", FALSE);
					$this->db->set('tdp_insertdate', 'NOW()', FALSE);
					$this->db->set('tdp_userinsert', $this->session->userdata('userid'));
					$this->db->insert('trans_divisi_pasien');
				}
			}
		}

		if (!empty($param['hapus_divisi'])) {
			foreach ($param['hapus_divisi'] as $value) {
				$this->db->where('tdp_id', $value);
				$this->db->delete('TRANS_DIVISI_PASIEN');
			}
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function setJamPelayanan($param = array()) {
		$jam_awal_tind_kerja = '07:30:00';
		$jam_akhir_tind_kerja = '16:00:00';
		$jam_awal_visite_1 = '06:00:00';
		$jam_akhir_visite_1 = '12:00:00';
		$jam_awal_visite_2 = '12:01:00';
		$jam_akhir_visite_2 = '16:00:00';
		$jam_awal_visite_3 = '16:01:00';
		$jam_akhir_visite_3 = '20:00:00';

		$query = $this->db->query("
			SELECT CASE 
					WHEN TBL_TKP.KODE_TIPE IN (
							'1'
							,'2'
							,'4'
							,'6'
							,'7'
							,'10'
							,'11'
							)
						THEN CASE 
								WHEN '" . $param['is_cito'] . "'  = '1'
									THEN '3'
								WHEN TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') >= TO_DATE('" . $jam_awal_tind_kerja . "', 'HH24:MI:SS')
									AND TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') <= TO_DATE('" . $jam_akhir_tind_kerja . "', 'HH24:MI:SS')
									THEN '1'
								ELSE '2'
								END
					WHEN TBL_TKP.KODE_TIPE = '3'
						THEN CASE 
								WHEN TBL_TKP.TGL_TINDAKAN <= TBL_TKP.TGL_REG + 1
									THEN '4'
								WHEN MHLN.MHLN_ID IS NOT NULL
									OR TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'D') = '7'
									OR TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'D') = '1'
									THEN '9'
								WHEN TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') >= TO_DATE('" . $jam_awal_visite_1 . "', 'HH24:MI:SS')
									AND TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') <= TO_DATE('" . $jam_akhir_visite_1 . "', 'HH24:MI:SS')
									THEN '5'
								WHEN TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') >= TO_DATE('" . $jam_awal_visite_2 . "', 'HH24:MI:SS')
									AND TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') <= TO_DATE('" . $jam_akhir_visite_2 . "', 'HH24:MI:SS')
									THEN '6'
								WHEN TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') >= TO_DATE('" . $jam_awal_visite_3 . "', 'HH24:MI:SS')
									AND TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') <= TO_DATE('" . $jam_akhir_visite_3 . "', 'HH24:MI:SS')
									THEN '7'
								ELSE '8'
								END
					ELSE '0'
					END KODE_JENIS_KOMPONEN
				,CASE 
					WHEN TBL_TKP.KODE_TIPE IN (
							'1'
							,'2'
							,'4'
							,'6'
							,'7'
							,'10'
							,'11'
							)
						THEN CASE 
								WHEN '" . $param['is_cito'] . "'  = '1'
									THEN 'Tindakan Emergency'
								WHEN TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') >= TO_DATE('" . $jam_awal_tind_kerja . "', 'HH24:MI:SS')
									AND TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') <= TO_DATE('" . $jam_akhir_tind_kerja . "', 'HH24:MI:SS')
									THEN 'Tindakan dalam Jam Kerja'
								ELSE 'Tindakan diluar Jam Kerja'
								END
					WHEN TBL_TKP.KODE_TIPE = '3'
						THEN CASE 
								WHEN TBL_TKP.TGL_TINDAKAN <= TBL_TKP.TGL_REG + 1
									THEN 'Asesmen 24 Jam'
								WHEN MHLN.MHLN_ID IS NOT NULL
									OR TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'D') = '7'
									OR TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'D') = '1'
									THEN 'Visite di Luar Jam Kerja'
								WHEN TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') >= TO_DATE('" . $jam_awal_visite_1 . "', 'HH24:MI:SS')
									AND TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') <= TO_DATE('" . $jam_akhir_visite_1 . "', 'HH24:MI:SS')
									THEN 'Visite Jam kerja 1'
								WHEN TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') >= TO_DATE('" . $jam_awal_visite_2 . "', 'HH24:MI:SS')
									AND TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') <= TO_DATE('" . $jam_akhir_visite_2 . "', 'HH24:MI:SS')
									THEN 'Visite Jam kerja 2'
								WHEN TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') >= TO_DATE('" . $jam_awal_visite_3 . "', 'HH24:MI:SS')
									AND TO_DATE(TO_CHAR(TBL_TKP.TGL_TINDAKAN, 'HH24:MI:SS'), 'HH24:MI:SS') <= TO_DATE('" . $jam_akhir_visite_3 . "', 'HH24:MI:SS')
									THEN 'Visite Jam kerja 3'
								ELSE 'Visite di luar Jam'
								END
					ELSE 'Non Tindakan/Non Visite/Non Penunjang'
					END NAMA_JENIS_KOMPONEN
			FROM (
				SELECT (
						SELECT MPRO.MPRO_TIPE_TIND
						FROM MST_PRODUK MPRO
						WHERE MPRO.MPRO_KODE = '" . $param['kode_produk'] . "'
						) AS KODE_TIPE
					,(
						SELECT TO_DATE('" . $param['tgl_tindakan'] . "', 'DD-MM-YYYY HH24:MI:SS')
						
						) AS TGL_TINDAKAN
					,TKP.TKPAS_TGL_REG AS TGL_REG
				FROM TRANS_KUNJ_PASIEN TKP
				WHERE TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' 
				) TBL_TKP
			LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON DATE_TRUNC('day', MHLN.MHLN_TANGGAL) = DATE_TRUNC('day', TBL_TKP.TGL_TINDAKAN)
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function validasiTglKondisiAkhir($param = array()) {
		$query = $this->db->query("
			SELECT TO_CHAR(MAX(TPP.TPPAS_TGL_PLY), 'DD-MM-YYYY HH24:MI:SS') AS TGL_TINDAKAN
			FROM TRANS_PELAYANAN_PASIEN TPP
			WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
				AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadMstIdi($param = array()) {
		$clause = array();
		$where = "";

		if (!empty($param['kode'])) {
			$clause[] = " MTI.MTIDI_KODE = '" . $param['kode'] . "' ";
		}
		if (!empty($param['kode_smf'])) {
			$clause[] = " MTI.MST_SMF_MSMF_KODE = '" . $param['kode_smf'] . "' ";
		}
		if (!empty($param['tgl_tindakan'])) {
			$clause[] = " (TO_DATE('" . $param['tgl_tindakan'] . "', 'DD-MM-YYYY') BETWEEN DATE_TRUNC('day', MPTI.MPTIDI_TGL_AWAL) AND DATE_TRUNC('day', MPTI.MPTIDI_TGL_AKHIR))";
		}
		if (!empty($param['kode_produk'])) {
			$clause[] = " MPTI.MST_PRODUK_MPRO_KODE = '" . $param['kode_produk'] . "' ";
		}
		if (!empty($param['kode_nama'])) {
			$clause[] = " (LOWER(MTI.MTIDI_KODE_APP ) = '" . strtolower($param['kode_nama']) . "' OR LOWER(MTI.MTIDI_NAMA_TINDAKAN) LIKE '%" . strtolower($param['kode_nama']) . "%') ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT MTI.MTIDI_KODE AS KODE
				,MTI.MTIDI_NAMA_TINDAKAN AS NAMA
				,MTI.MTIDI_KET_TINDAKAN AS KETERANGAN
				,MTI.MST_SMF_MSMF_KODE AS KODE_SMF
				,MS.MSMF_NAMA AS NAMA_SMF
				,TO_CHAR(MPTI.MPTIDI_TGL_AWAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_AWAL
				,TO_CHAR(MPTI.MPTIDI_TGL_AKHIR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_AKHIR
				,MTI.MTIDI_KODE_APP AS KODE_APP
			FROM MST_TINDAKAN_IDI MTI
			LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = MTI.MST_SMF_MSMF_KODE
			LEFT JOIN MAP_PRODUK_TINDAKAN_IDI MPTI ON MPTI.MST_TIND_IDI_MTIDI_KODE = MTI.MTIDI_KODE
				AND MPTI.MPTIDI_ISAKTIF = '1'
			$where
			ORDER BY MTI.MTIDI_NAMA_TINDAKAN ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	function mapDefaultInstalasiWop($instalasi) {
		if (!empty($instalasi)) {
			$query = $this->db->query("
				SELECT 
				*
				FROM MAP_UNIT_INST_WO_PENUNJANG MUIP
				WHERE MUIP.MST_UNIT_INST_MINS_KODE = " . $this->db->escape($instalasi) . "
				AND MUIP.MUIWP_ISAKTIF = '1'
				ORDER BY MUIP.MUIWP_ID ASC
				");
			if ($query->num_rows() > 0) {
				return $query->row();
			} else {
				if (strlen($instalasi) == 6) {
					return $this->mapDefaultInstalasiWop(substr($instalasi, 0, 4));
				} else if (strlen($instalasi) == 4) {
					return $this->mapDefaultInstalasiWop(substr($instalasi, 0, 2));
				} else {
					return NULL;
				}
			}
		} else {
			return NULL;
		}
	}

	function saveEksternalDoc($newTrans, $idTrans = '') {
		$waktuTindakan = '';
		if(!empty($newTrans['THTD_TANGGAL'])){
			$waktuTindakan = $newTrans['THTD_TANGGAL'];
		}
		unset($newTrans['THTD_TANGGAL']);
		if (!empty($idTrans)) {
			unset($newTrans['THTD_USERINSERT']);
			if(!empty($waktuTindakan)){
				$this->db->set("thtd_tanggal", "TO_DATE('$waktuTindakan', 'DD-MM-YYYY HH24:MI')", FALSE);
			}
			$this->db->set("thtd_tgl_verif", "NOW()", FALSE);
			$this->db->set("thtd_lastupdate", "NOW()", FALSE);
			$this->db->where("thtd_id", $idTrans);
			$this->db->where("trans_kunj_pasien_tkpas_id", $newTrans['TRANS_KUNJ_PASIEN_TKPAS_ID']);
			$this->db->update('trans_hasil_tindakan_dokter', $newTrans);
			if ($this->db->affected_rows() > 0) {
				return $idTrans;
			} else {
				return NULL;
			}
		} else {
			$idTrans = $this->ora_get_sequence('SC_TRANS_HASIL_TINDAKAN_DOKTER');
			$this->db->set("thtd_id", $idTrans);
			if(!empty($waktuTindakan)){
				$this->db->set("thtd_tanggal", "TO_DATE('$waktuTindakan', 'DD-MM-YYYY HH24:MI')", FALSE);
			}
			$this->db->set("thtd_tgl_verif", "NOW()", FALSE);
			$this->db->set("thtd_insertdate", "NOW()", FALSE);
			$this->db->set("thtd_lastupdate", "NOW()", FALSE);
			$this->db->insert('trans_hasil_tindakan_dokter', $newTrans);
			if ($this->db->affected_rows() > 0) {
				return $idTrans;
			} else {
				return NULL;
			}
		}
	}

	function batalEksternalDoc($eksdocId, $idKunj) {
		$userId = $this->session->userdata('userid');
		$status = TRUE;
		$this->db->trans_begin();
		$this->db->where("thtd_id", $eksdocId);
		$this->db->where("trans_kunj_pasien_tkpas_id", $idKunj);
		$this->db->set("thtd_is_batal", '1');
		$this->db->set("thtd_userbatal", $userId);
		$this->db->set("thtd_tgl_batal", "NOW()", FALSE);
		$this->db->update('trans_hasil_tindakan_dokter');
		if ($this->db->affected_rows() > 0) {
			$this->db->where("tr_hsl_tdk_dkt_thtd_id", $eksdocId);
			$this->db->set("dthtdf_is_batal", '1');
			$this->db->set("dthtdf_userbatal", $userId);
			$this->db->set("dthtdf_bataldate", "NOW()", FALSE);
			$this->db->update('det_trans_hasil_tind_dkt_file');
			if ($this->db->affected_rows() <= 0) {
				$status = FALSE;
			}
		} else {
			$status = FALSE;
		}
		if ($this->db->trans_status() === FALSE || $status === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function addEksternalDocDetail($newFile) {
		$idTransFile = $this->ora_get_sequence('SC_DET_TRANS_HASIL_TIND_DKT_FL');
		$this->db->set("dthtdf_id", $idTransFile);
		$this->db->set("dthtdf_insertdate", "NOW()", FALSE);
		$this->db->set("dthtdf_lastupdate", "NOW()", FALSE);
		$this->db->insert('det_trans_hasil_tind_dkt_file', $newFile);
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function refKategoryFile() {
		$query = $this->db->query("
			SELECT 
			RKFH_KODE AS KODE,
			RKFH_NAMA AS NAMA
			FROM REF_KATEGORI_FILE_HASIL
			WHERE RKFH_ISAKTIF ='1'
			AND (RKFH_TIPE = NULL OR RKFH_TIPE != '2')
			ORDER BY RKFH_NAMA ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return NULL;
		}
	}

	function refKategoryFileKode2() {
		$query = $this->db->query("
			SELECT 
			RKFH_KODE AS KODE,
			RKFH_NAMA AS NAMA
			FROM REF_KATEGORI_FILE_HASIL
			WHERE RKFH_ISAKTIF ='1'
			AND (RKFH_TIPE = NULL OR RKFH_TIPE != '2')
			ORDER BY RKFH_NAMA ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return NULL;
		}
	}

	function isDicomTrans($idTrans) {
		$query = $this->db->query("SELECT COUNT(*) AS JUMLAH FROM DET_TRANS_HASIL_TIND_DKT_FILE WHERE TR_HSL_TDK_DKT_THTD_ID = '$idTrans' AND DTHTDF_JENIS_FILE = '1'");
		if ($query->num_rows() > 0) {
			if ($query->row()->JUMLAH > 0) {
				return TRUE;
			} else {
				return FALSE;
			}
		} else {
			return FALSE;
		}
	}

	function batalEksternalDocDetail($idFile, $idTrans) {
		$userId = $this->session->userdata('userid');
		$this->db->where("dthtdf_id", $idFile);
		$this->db->where("tr_hsl_tdk_dkt_thtd_id", $idTrans);
		$this->db->set("dthtdf_is_batal", '1');
		$this->db->set("dthtdf_userbatal", $userId);
		$this->db->set("dthtdf_bataldate", "NOW()", FALSE);
		$this->db->update('det_trans_hasil_tind_dkt_file');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function dataEksternalDoc($idKunj, $katEksDoc = '', $idTransDoc = '',$rmHistory = '') {
		$addWhere = "";
		if(!empty($rmHistory)){
			$addWhere .= "AND (THTD.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $this->db->escape($idKunj) . "OR THTD.THTD_NOMR = " . $this->db->escape($rmHistory) . ")";
		}else{
			$addWhere .= "AND THTD.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $this->db->escape($idKunj);
		}
		if(!empty($katEksDoc)){
			$addWhere .= " AND RKFH.RKFH_KODE = " . $this->db->escape($katEksDoc);
		}
		if(!empty($idTransDoc)){
			$addWhere .= " AND THTD.THTD_ID = " . $this->db->escape($idTransDoc);
		}
		$query = $this->db->query("
			SELECT 
			'idEksdoc_'||THTD.THTD_ID AS \"DT_RowId\",
			CASE WHEN THTD.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunj' THEN 1 ELSE 0 END IS_MINE,
			CASE WHEN THTD.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunj' THEN '' ELSE 'Histori' END STATUS_MINE,
			TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY') AS TGL_KUNJUNGAN,
			THTD.THTD_ID AS ID_TRANS,
			THTD.THTD_NOMR AS NO_RM,
			THTD.TRANS_KUNJ_PASIEN_TKPAS_ID AS ID_KUNJ,
			THTD.THTD_NOREG AS NO_REG,
			MPAS.MPAS_NAMA AS NAMA_PASIEN,
			DBMS_LOB.substr(THTD.THTD_HASIL) AS EKSPERTISE,
			THTD.THTD_IS_DALAM_RS AS IS_DALAMRS,
			TPP.TPPAS_ID AS ID_TINDAKAN,
			MPRO.MPRO_KODE AS KODE_PRODUK,
			MPRO.MPRO_NAMA AS NAMA_PRODUK,
			THTD.REF_KAT_FILE_HASIL_RKFH_KODE AS KODE_KATEGORI,
			RKFH.RKFH_NAMA AS NAMA_KATEGORI,
			TO_CHAR(THTD.THTD_TANGGAL, 'DD-MM-YYYY') AS TGL_TINDAKAN,
			TO_CHAR(THTD.THTD_TANGGAL, 'HH24:MI') AS JAM_TINDAKAN,
			TO_CHAR(THTD.THTD_TANGGAL, 'DD-MM-YYYY HH24:MI') AS DATE_TINDAKAN,
			CASE WHEN (
				SELECT COUNT(DTHTDF_ID) 
				FROM DET_TRANS_HASIL_TIND_DKT_FILE 
				WHERE TR_HSL_TDK_DKT_THTD_ID = THTD.THTD_ID 
				AND DTHTDF_JENIS_FILE = '1') > 0 THEN 1 ELSE 0 
			END IS_DICOM
			FROM TRANS_HASIL_TINDAKAN_DOKTER THTD
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = THTD.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = THTD.TRANS_PLY_PASIEN_TPPAS_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
			LEFT JOIN REF_KATEGORI_FILE_HASIL RKFH ON RKFH.RKFH_KODE = THTD.REF_KAT_FILE_HASIL_RKFH_KODE
			LEFT JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = THTD.THTD_NOMR
			WHERE COALESCE(THTD.THTD_IS_BATAL, '0') = '0'			
			$addWhere
			ORDER BY THTD.THTD_TANGGAL DESC, THTD.THTD_ID ASC
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	function updateKategoriDetailEksDoc($idTrans, $kategori) {
		$this->db->set('ref_kat_file_hasil_rkfh_kode', $kategori);
		$this->db->where('tr_hsl_tdk_dkt_thtd_id', $idTrans);
		$this->db->update('det_trans_hasil_tind_dkt_file');
	}

	function dataEksternalDocDetail($idTrans) {
		$this->db->select('DTHF.DTHTDF_ID AS ID_TRANS', FALSE);
        $this->db->select('CASE 
                WHEN DTHF.DTHTDF_JENIS_FILE = \'1\' THEN \'dicom\'
                WHEN DTHF.DTHTDF_JENIS_FILE = \'2\' THEN \'video\'
                WHEN DTHF.DTHTDF_JENIS_FILE = \'3\' THEN \'image\'
                WHEN DTHF.DTHTDF_JENIS_FILE = \'4\' THEN \'doc\'
            END JENIS_FILE', FALSE);
        $this->db->select('DTHF.DTHTDF_ID_ALAT AS STUDY_ID', FALSE);
        $this->db->select('DTHF.DTHTDF_ID_FILE AS SERIES_ID', FALSE);
        $this->db->select('DTHF.DTHTDF_NAMA_FILE AS SOP_ID', FALSE);
        $this->db->select('DTHF.DTHTDF_LOKASI_FILE AS LOKASI_FILE', FALSE);
        $this->db->select('DTHF.DTHTDF_NAMA_FILE AS NAMA_FILE', FALSE);
        $this->db->select('DTHF.REF_KAT_FILE_HASIL_RKFH_KODE AS KODE_KATEGORI', FALSE);
        $this->db->select('DTHF.SET_FILE_SHAR_SERV_SFSSERV_KOD AS KODE_SET_FILE', FALSE);

        $this->db->from("DET_TRANS_HASIL_TIND_DKT_FILE DTHF");
        $this->db->where("tr_hsl_tdk_dkt_thtd_id", $idTrans, false);
        $this->db->where("COALESCE(DTHF.DTHTDF_IS_BATAL, '0') = '0'", null, false);
        $this->db->order_by('dthtdf_id', 'ASC');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return NULL;
        }
	}

	public function headerMntPenunjang($param = array()) {
		$where = "";

		if (!empty($param['slct_jml_hari_mtp'])) {
			$where .= " AND DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER) BETWEEN DATE_TRUNC('day', COALESCE(TBL_TKP.TWPEN_TGL_ORDER, NOW()) - " . $param['slct_jml_hari_mtp'] . ") AND DATE_TRUNC('day', COALESCE(TBL_TKP.TWPEN_TGL_ORDER, NOW()))";
		}

		$query = $this->db->query("
			SELECT DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER) AS TPPAS_TGL_PLY
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'DD-MM-YYYY') AS TANGGAL_LENGKAP
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'DD') AS TANGGAL
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'MM') AS BULAN
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'YYYY') AS TAHUN
				,CASE 
					WHEN MHLN.MHLN_TANGGAL IS NOT NULL
						THEN 1
					ELSE 0
					END IS_LIBUR
				,CASE 
					WHEN RH.RHARI_KODE = '06'
						OR RH.RHARI_KODE = '07'
						THEN 1
					ELSE 0
					END IS_WEEKEND
			FROM (
				SELECT TKP.TKPAS_ID
					,TKP.TKPAS_NOREG
					,(
						SELECT MAX(TWP.TWPEN_TGL_ORDER)
						FROM TRANS_WO_PENUNJANG TWP
						WHERE COALESCE(TWP.TWPEN_ISBATAL, 0) = 0
							AND TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						) AS TWPEN_TGL_ORDER
				FROM TRANS_KUNJ_PASIEN TKP
				WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
					AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
				) TBL_TKP
			INNER JOIN TRANS_WO_PENUNJANG TWP ON TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
			LEFT JOIN TRANS_DET_WO_PENUNJANG TDWP ON TDWP.TRANS_WO_PENUNJANG_TWPEN_ID = TWP.TWPEN_ID
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TDWP.TDWPEN_TPPAS_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = COALESCE(TPP.MST_PRODUK_MPRO_KODE, TDWP.MST_PRODUK_MPRO_KODE)
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.MST_PROD_MPRO_KODE = TDWP.MST_PRODUK_MPRO_KODE
				AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = TDWP.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = MDTP.REF_GRP_TND_PNJG_RGTPN_KD
			LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON DATE_TRUNC('day', MHLN.MHLN_TANGGAL) = DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER)
			LEFT JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TWP.TWPEN_TGL_ORDER, 'D')
			WHERE COALESCE(TWP.TWPEN_ISBATAL, 0) = 0
				AND COALESCE(TDWP.TDWPEN_ISBATAL, '0') = '0'
				AND COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
				AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '0' 
				AND TWP.TWPEN_TGL_ORDER IS NOT NULL $where
			GROUP BY DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER)
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'DD-MM-YYYY')
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'DD')
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'MM')
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'YYYY')
				,(
					CASE 
						WHEN MHLN.MHLN_TANGGAL IS NOT NULL
							THEN 1
						ELSE 0
						END
					)
				,(
					CASE 
						WHEN RH.RHARI_KODE = '06'
							OR RH.RHARI_KODE = '07'
							THEN 1
						ELSE 0
						END
					)
			ORDER BY DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER) DESC	           
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadResumeGroupByProdukMntPenunjang($param = array()) {
		$where = "";

		if (!empty($param['slct_jml_hari_mtp'])) {
			$where .= " AND DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER) BETWEEN DATE_TRUNC('day', COALESCE(TBL_TKP.TWPEN_TGL_ORDER, NOW()) - " . $param['slct_jml_hari_mtp'] . ") AND DATE_TRUNC('day', COALESCE(TBL_TKP.TWPEN_TGL_ORDER, NOW()))";
		}

		$query = $this->db->query("
			SELECT MPRO.MPRO_KODE AS KODE_PRODUK
				,MPRO.MPRO_NAMA AS NAMA_PRODUK
				,RGTP.RGTPEN_KODE AS KODE_KELOMPOK
				,RGTP.RGTPEN_NAMA AS NAMA_KELOMPOK
			FROM (
				SELECT TKP.TKPAS_ID
					,TKP.TKPAS_NOREG
					,(
						SELECT MAX(TWP.TWPEN_TGL_ORDER)
						FROM TRANS_WO_PENUNJANG TWP
						WHERE COALESCE(TWP.TWPEN_ISBATAL, 0) = 0
							AND TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						) AS TWPEN_TGL_ORDER
				FROM TRANS_KUNJ_PASIEN TKP
				WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
					AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
				) TBL_TKP
			INNER JOIN TRANS_WO_PENUNJANG TWP ON TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
			LEFT JOIN TRANS_DET_WO_PENUNJANG TDWP ON TDWP.TRANS_WO_PENUNJANG_TWPEN_ID = TWP.TWPEN_ID
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TDWP.TDWPEN_TPPAS_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = COALESCE(TPP.MST_PRODUK_MPRO_KODE, TDWP.MST_PRODUK_MPRO_KODE)
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.MST_PROD_MPRO_KODE = COALESCE(TPP.MST_PRODUK_MPRO_KODE, TDWP.MST_PRODUK_MPRO_KODE)
				AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = TDWP.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = MDTP.REF_GRP_TND_PNJG_RGTPN_KD
			WHERE COALESCE(TWP.TWPEN_ISBATAL, 0) = 0
				AND COALESCE(TDWP.TDWPEN_ISBATAL, '0') = '0'
				AND COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
				AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
				AND TWP.TWPEN_TGL_ORDER IS NOT NULL $where
			GROUP BY MPRO.MPRO_KODE
				,MPRO.MPRO_NAMA
				,RGTP.RGTPEN_KODE
				,RGTP.RGTPEN_NAMA
			ORDER BY MPRO.MPRO_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadResumeGroupByProdukTglMntPenunjang($param = array()) {
		$where = "";

		if (!empty($param['slct_jml_hari_mtp'])) {
			$where .= " AND DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER) BETWEEN DATE_TRUNC('day', COALESCE(TBL_TKP.TWPEN_TGL_ORDER, NOW()) - " . $param['slct_jml_hari_mtp'] . ") AND DATE_TRUNC('day', COALESCE(TBL_TKP.TWPEN_TGL_ORDER, NOW()))";
		}

		$query = $this->db->query("
			SELECT MPRO.MPRO_KODE AS KODE_PRODUK
				,MPRO.MPRO_NAMA AS NAMA_PRODUK
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'DD-MM-YYYY') AS TANGGAL
				,COUNT(COALESCE(TPP.MST_PRODUK_MPRO_KODE, TDWP.MST_PRODUK_MPRO_KODE)) AS JML
				,DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER)
			FROM (
				SELECT TKP.TKPAS_ID
					,TKP.TKPAS_NOREG
					,(
						SELECT MAX(TWP.TWPEN_TGL_ORDER)
						FROM TRANS_WO_PENUNJANG TWP
						WHERE COALESCE(TWP.TWPEN_ISBATAL, 0) = 0
							AND TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						) AS TWPEN_TGL_ORDER
				FROM TRANS_KUNJ_PASIEN TKP
				WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
					AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
				) TBL_TKP
			INNER JOIN TRANS_WO_PENUNJANG TWP ON TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
			LEFT JOIN TRANS_DET_WO_PENUNJANG TDWP ON TDWP.TRANS_WO_PENUNJANG_TWPEN_ID = TWP.TWPEN_ID
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TDWP.TDWPEN_TPPAS_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = COALESCE(TPP.MST_PRODUK_MPRO_KODE, TDWP.MST_PRODUK_MPRO_KODE)
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.MST_PROD_MPRO_KODE = COALESCE(TPP.MST_PRODUK_MPRO_KODE, TDWP.MST_PRODUK_MPRO_KODE)
				AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = TDWP.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = MDTP.REF_GRP_TND_PNJG_RGTPN_KD
			WHERE COALESCE(TWP.TWPEN_ISBATAL, 0) = 0
				AND COALESCE(TDWP.TDWPEN_ISBATAL, '0') = '0'
				AND COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
				AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
				AND TWP.TWPEN_TGL_ORDER IS NOT NULL $where
			GROUP BY MPRO.MPRO_KODE
				,MPRO.MPRO_NAMA
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'DD-MM-YYYY')
				,DATE_TRUNC('day', TWP.TWPEN_TGL_ORDER)	
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadWoMntPenunjang($param = array()) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		if (!empty($param['tgl'])) {
			$where .= " AND TO_CHAR(TWP.TWPEN_TGL_ORDER, 'DD-MM-YYYY') ='" . $param['tgl'] . "' ";
		}

		$query = $this->db->query("
			SELECT TWP.TWPEN_ID AS KODE_TRANSAKSI
				,TO_CHAR(TWP.TWPEN_TGL_ORDER, 'DD-MM-YYYY HH24:MI:SS') AS TGL_ORDER
				,TWP.TWPEN_NOSAMPLE AS NO_SAMPLE
				,TWP.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_PENUNJANG
				,MUI.MINS_NAMA AS NAMA_UNIT_PENUNJANG
				,TO_CHAR(TWP.TWPEN_TGL_RENCANA, 'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA
				,TO_CHAR(TWP.TWPEN_TGL_VERIF, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF
				,COALESCE(TWP.TWPEN_IS_VERIF, '0') AS IS_VERIF
			FROM TRANS_WO_PENUNJANG TWP
			INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWP.MST_UNIT_INSTALASI_MINS_KODE
			WHERE COALESCE(TWP.TWPEN_ISBATAL, 0) = 0
				AND TWP.TWPEN_TGL_ORDER IS NOT NULL $where
			ORDER BY TWP.TWPEN_TGL_ORDER ASC		
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDetailWoMntPenunjang($param = array()) {
		$where = "";

		if (!empty($param['kode_transaksi'])) {
			$where .= " AND TWP.TWPEN_ID = '" . $param['kode_transaksi'] . "' ";
		}

		$query = $this->db->query("		
			SELECT MPRO.MPRO_KODE AS KODE_PRODUK
				,MPRO.MPRO_NAMA AS NAMA_PRODUK
				,CASE WHEN TDWP.TDWPEN_QTY IS NOT NULL THEN TDWP.TDWPEN_QTY ELSE COALESCE(TPP.TPPAS_QTY, '0') END AS QTY
				,CASE WHEN TDWP.TDWPEN_ISCITO IS NOT NULL THEN TDWP.TDWPEN_ISCITO ELSE COALESCE(TPP.TPPAS_IS_CITO, '0') END AS IS_CITO
				,COALESCE(TDWP.TDWPEN_IS_VERIF, '0') AS IS_VERIF
			FROM TRANS_WO_PENUNJANG TWP
			LEFT JOIN TRANS_DET_WO_PENUNJANG TDWP ON TDWP.TRANS_WO_PENUNJANG_TWPEN_ID = TWP.TWPEN_ID
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TDWP.TDWPEN_TPPAS_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = COALESCE(TPP.MST_PRODUK_MPRO_KODE, TDWP.MST_PRODUK_MPRO_KODE)
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN MST_DET_TIND_PENUNJANG MDTP ON MDTP.MST_PROD_MPRO_KODE = TDWP.MST_PRODUK_MPRO_KODE
				AND MDTP.REF_GRP_TND_PNJG_RGTPN_KD = TDWP.REF_GRUP_TIND_PEN_RGTPEN_KODE
			LEFT JOIN REF_GRUP_TIND_PENUNJANG RGTP ON RGTP.RGTPEN_KODE = MDTP.REF_GRP_TND_PNJG_RGTPN_KD
			WHERE COALESCE(TWP.TWPEN_ISBATAL, 0) = 0
				AND COALESCE(TDWP.TDWPEN_ISBATAL, '0') = '0'
				AND COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
				AND COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
				AND TWP.TWPEN_TGL_ORDER IS NOT NULL $where
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadRefStatusAnestesi($param = array()) {
		$where = "";

		$query = $this->db->query("
                SELECT RSAO.RSAO_KODE AS KODE
                    ,RSAO.RSAO_NAMA AS NAMA 
                FROM REF_STATUS_ANESTESI_OPR RSAO
                WHERE COALESCE(RSAO.RSAO_ISAKTIF, '0') = '1'
                $where
                ORDER BY RSAO.RSAO_NAMA ASC
            ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadInstalasiOperasi($param = array()) {
		$where = "";

		if (!empty($param['kode_pelayanan'])) {
			$where .= " AND SUBSTR(MUI.MINS_KODE, 0, 2) = '" . $param['kode_pelayanan'] . "' ";
		}

		$query = $this->db->query("
			SELECT *
			FROM (
				SELECT MUI.MINS_KODE AS KODE_UNIT_INSTALASI
					,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
					,MSR.MSR_KODE AS KODE_RUANG
					,MSR.MSR_NAMA AS NAMA_RUANG
				FROM MST_UNIT_INSTALASI MUI
				LEFT JOIN MST_RUANG MSR ON MSR.MST_UNIT_INST_MINS_KD_REF = MUI.MINS_KODE
					AND COALESCE(MSR.MSR_ISAKTIF, '0') = '1'
				WHERE COALESCE(MUI.MINS_ISAKTIF, '0') = '1'
					AND MSR.REF_FUNGSI_RUANG_RFR_KODE IN (
						'4'
						,'6'
						,'7'
						)
					$where	

				UNION

				SELECT MUI.MINS_KODE AS KODE_UNIT_INSTALASI
					,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
					,MSR.MSR_KODE AS KODE_RUANG
					,MSR.MSR_NAMA AS NAMA_RUANG
				FROM MST_UNIT_INSTALASI MUI
				LEFT JOIN MST_RUANG MSR ON MSR.MST_UNIT_INST_MINS_KD_REF = MUI.MINS_KODE
					AND COALESCE(MSR.MSR_ISAKTIF, '0') = '1'
				WHERE COALESCE(MUI.MINS_ISAKTIF, '0') = '1'
					AND MUI.MINS_KODE = '" . MINS_KODE_IBS_JALAN . "'
					$where
				)
			ORDER BY NAMA_UNIT_INSTALASI ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getLocCodeUnit($kode_unit) {
		$query = $this->db->query("
			SELECT MUI.MINS_LOC_KODE AS KODE_LOKASI_MESIN
			FROM MST_UNIT_INSTALASI MUI
			WHERE COALESCE(MUI.MINS_ISAKTIF, '0') = '1'
				AND MUI.MINS_KODE = '$kode_unit'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getSerialNumberMesin($kode_unit) {
		$where = "";

		if (!empty($kode_unit)) {
			$where .= " AND RMP.RMPRE_LOC_CODE IN('" . implode("','", $kode_unit) . "')";
		}

		$query = $this->db->query("
			SELECT RMP.RMPRE_SERIAL_NUMBER AS SERIAL_NUMBER 
				,RMP.RMPRE_LOC_CODE AS KODE_LOKASI
			FROM REF_MESIN_PRESENSI RMP
			WHERE COALESCE(RMP.RMPRE_ISAKTIF, '0') = '1'
				AND RMP.RMPRE_SERIAL_NUMBER IS NOT NULL
				$where
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getStatusTransaksiPasien($param = array()) {
		$query = $this->db->query("
			SELECT CASE 
					WHEN (
							SELECT COUNT(TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID)
							FROM TRANS_MR_PEMERIKSAAN_AWAL TMPA
							WHERE TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
							) > 0
						THEN 1
					ELSE 0
					END IS_PERIKSA_AWAL
				,CASE 
					WHEN (
							SELECT COUNT(TMPDP.TRANS_KUNJ_TKPAS_ID)
							FROM TRANS_MR_PJ_DOKTER_PLY TMPDP
							WHERE TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
							) > 0
						THEN 1
					ELSE 0
					END IS_DPJP
				,CASE 
					WHEN (
							SELECT COUNT(TPP.TRANS_KUNJ_PASIEN_TKPAS_ID)
							FROM TRANS_PELAYANAN_PASIEN TPP
							WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
								AND TPP.TPPAS_STATUS_BATAL = '0'
								AND TPP.TPPAS_IS_AUTOCHARGE = '0'
							) > 0
						THEN 1
					ELSE 0
					END IS_TINDAKAN
				,CASE 
					WHEN (
							SELECT COUNT(TLD.TRANS_KUNJ_PASIEN_TKPAS_ID)
							FROM TRANS_LABU_DARAH TLD
							WHERE TLD.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
								AND TLD.TLABUDRH_ISBATAL = '0'
							) > 0
						THEN 1
					ELSE 0
					END IS_LABU_DARAH
				,CASE 
					WHEN (
							SELECT COUNT(TWO.TRANS_KUNJ_PASIEN_TKPAS_ID)
							FROM TRANS_WO_OPERASI TWO
							WHERE TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
								AND TWO.TWOPR_IS_BATAL = '0'
								AND TWO.TWOPR_JENIS_WO = '1'
							) > 0
						THEN 1
					ELSE 0
					END IS_WO_OPERASI
				,CASE 
					WHEN (
							SELECT COUNT(TMGM.TRANS_KUNJ_TMRGM_TKPAS_ID)
							FROM TRANS_MR_GAS_MEDIS TMGM
							WHERE TMGM.TRANS_KUNJ_TMRGM_TKPAS_ID = TKP.TKPAS_ID
								AND TMGM.TMRGM_STATUS_BATAL = '0'
							) > 0
						THEN 1
					ELSE 0
					END IS_GAS_MEDIS
				,CASE 
					WHEN (
							SELECT COUNT(TMD.TR_KUNJ_PAS_TKPAS_ID)
							FROM TRANS_MR_DIAGNOSA TMD
							WHERE TMD.TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
								AND COALESCE(TMD.DTDAKHIR_ISBATAL, '0') = '0'
								AND (
									SELECT COUNT(TUMD.TRANS_MR_DIAG_DTDAKHIR_ID)
									FROM TRANS_UBAH_MR_DIAGNOSA TUMD
									WHERE TUMD.TRANS_MR_DIAG_DTDAKHIR_ID = TMD.DTDAKHIR_ID
										AND TUMD.TUMSDIAG_STATUS_UBAH = '2'
									) = 0
							) > 0
						THEN 1
					ELSE 0
					END IS_ICD10
				,CASE 
					WHEN (
							SELECT COUNT(TMCT.TRANS_KUNJ_TKPAS_ID)
							FROM TRANS_MR_CODING_TIND TMCT
							WHERE TMCT.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
								AND COALESCE(TMCT.TMRCTIND_ISBATAL, '0') = '0'
								AND (
									SELECT COUNT(TUCT.TR_MR_COD_TIND_TMRCTIND_ID)
									FROM TRANS_UBAH_CODING_TIND TUCT
									WHERE TUCT.TR_MR_COD_TIND_TMRCTIND_ID = TMCT.TMRCTIND_ID
										AND TUCT.TUCTIND_STATUS_UBAH = '2'
									) = 0
							) > 0
						THEN 1
					ELSE 0
					END IS_ICD9
				,CASE WHEN (
					SELECT COUNT(TR.TRANS_KUNJ_PASIEN_TKPAS_ID) 
					FROM TRANS_RESEP TR
					WHERE TR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						AND TR.TRESEP_ISBATAL = '0'
				) > 0 THEN 1 ELSE 0 END AS IS_RESEP
				,CASE WHEN (
					SELECT COUNT(TSKG.TRANS_KUNJ_PAS_TKPAS_ID) 
					FROM TRANS_SURAT_KETERANGAN_GCU TSKG
					WHERE TSKG.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
				)> 0 THEN 1 ELSE 0 END AS IS_GCU
				,CASE WHEN (
					SELECT COUNT(TWO.TRANS_KUNJ_PASIEN_TKPAS_ID)
					FROM TRANS_WO_PENUNJANG TWO
					WHERE TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						AND TWO.TWPEN_ISBATAL = '0'
					)> 0 THEN 1 ELSE 0 END AS IS_WO_PENUNJANG
				,0 AS IS_PENGANTAR_KULTUR
				,CASE WHEN (
					SELECT COUNT(TJFT.TRANS_KUNJ_PAS_TKPAS_ID_IRJ)
					FROM TRANS_JADWAL_FAST_TRACK TJFT
					WHERE TJFT.TRANS_KUNJ_PAS_TKPAS_ID_IRJ = TKP.TKPAS_ID
						AND TJFT.TJFT_ISBATAL = '0'
					)> 0 THEN 1 ELSE 0 END AS IS_FAST_TRACK
				,CASE WHEN (
					SELECT COUNT(TRK.TRANS_KUNJ_PASIEN_TKPAS_ID)
					FROM TRANS_REGISTRASI_KELUAR TRK
					WHERE TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					)> 0 THEN 1 ELSE 0 END AS IS_REG_KELUAR
				,CASE WHEN (
					SELECT COUNT(TMKB.TR_KUNJ_PASIEN_TKPAS_ID)
					FROM TRANS_MR_KUNJ_BERULANG TMKB
					WHERE TMKB.TR_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						AND TMKB.TMKBER_IS_BATAL = '0'
					)>0 THEN 1 ELSE 0 END AS IS_KUNJUNGAN_ULANG
				,CASE WHEN (
					SELECT COUNT(TSKI.TRANS_KUNJ_PAS_TKPAS_ID)
					FROM TRANS_SURAT_KET_ISTIRAHAT TSKI
					WHERE TSKI.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
					)>0 THEN 1 ELSE 0 END AS IS_SURAT_KET_SAKIT
				,CASE WHEN (
					SELECT COUNT(TSKR.TRANS_KUNJ_PAS_TKPAS_ID)
					FROM TRANS_SURAT_KET_RINAP TSKR
					WHERE TSKR.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
					)> 0 THEN 1 ELSE 0 END AS IS_SURAT_KET_INAP
				,CASE WHEN (
					SELECT COUNT(TMK.TRANS_KUNJ_PASIEN_TKPAS_ID) 
					FROM TRANS_MR_KEHAMILAN TMK
					WHERE TMK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				)> 0 THEN 1 ELSE 0 END IS_KEHAMILAN	
				,CASE WHEN (
					SELECT COUNT(TMK.TRNS_KNJ_PSIEN_TKPS_ID) 
					FROM TRANS_MR_KELAHIRAN TMK
					WHERE TMK.TRNS_KNJ_PSIEN_TKPS_ID = TKP.TKPAS_ID
				)> 0 THEN 1 ELSE 0 END IS_KELAHIRAN
				,CASE WHEN (
					SELECT COUNT(TMIN.TRNS_KUNJ_PSIEN_TKPAS_ID) 
					FROM TRANS_MR_INFEKSI_NOSOKOMIAL TMIN
					WHERE TMIN.TRNS_KUNJ_PSIEN_TKPAS_ID = TKP.TKPAS_ID
				)> 0 THEN 1 ELSE 0 END IS_INOS
				,CASE WHEN (
					SELECT COUNT(TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID) 
					FROM TRANS_STOP_HARI_RAWAT TSHR
					WHERE TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				)> 0 THEN 1 ELSE 0 END IS_STOP_RAWAT
				,CASE WHEN (
					SELECT COUNT(TA.TRANS_KUNJ_PASIEN_TKPAS_ID) 
					FROM TRANS_AMBULANCE TA
					WHERE TA.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				)> 0 THEN 1 ELSE 0 END IS_AMBULANCE
				,CASE WHEN (
					SELECT COUNT(TWP.TRANS_KUNJ_PASIEN_TKPAS_ID) 
					FROM TRANS_WO_POLI TWP
					WHERE TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						AND COALESCE(TWP.TWPOLI_ISBATAL, '0') = '0'
				)> 0 THEN 1 ELSE 0 END IS_WO_POLI
				,CASE WHEN (
					SELECT COUNT(TWO.TRANS_KUNJ_PASIEN_TKPAS_ID) 
					FROM TRANS_WO_OPERASI TWO
					WHERE TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						AND TWO.TWOPR_IS_BATAL = '0'
						AND TWO.TWOPR_JENIS_OPERASI = '2'
				)> 0 THEN 1 ELSE 0 END IS_WO_CATHLAB
				,CASE WHEN (
					SELECT COUNT(TSHG.TRANS_KUNJ_PAS_TKPAS_ID)
					FROM TRANS_SURAT_HASIL_GENOSE TSHG
					WHERE TSHG.TSHG_IS_BATAL = '0'
						AND TSHG.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
				)> 0 THEN 1 ELSE 0 END IS_GENOSE
			FROM TRANS_KUNJ_PASIEN TKP
			WHERE TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getJnsSuratKeterangan($param = array()){
		$query = $this->db->query("
			SELECT RJSK.RJSKET_KODE AS KODE
					,RJSK.RJSKET_NAMA AS NAMA
			FROM REF_JENIS_SURAT_KETERANGAN RJSK
			WHERE COALESCE(RJSK.RJSKET_ISAKTIF, '0') = '1'
				AND RJSK.RJSKET_KODE <> '001'
			ORDER BY RJSK.RJSKET_NAMA ASC 
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getRefHubKeluarga($param = array()){
		$where = "";

		$query  = $this->db->query("
			SELECT RHK.RHK_KODE AS KODE
				,RHK.RHK_NAMA AS NAMA
			FROM REF_HUBUNGAN_KELUARGA RHK
			WHERE COALESCE(RHK.RHK_ISAKTIF, '0') = '1'
			$where
			ORDER BY RHK.RHK_NAMA ASC
		");

		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}

	public function getKabupaten($param = array()){
		$where = "";

		if(!empty($param['kode_propinsi'])){
			$where .= " AND RK.REF_PROPINSI_RPR_KODE = '".$param['kode_propinsi']."' ";
		}

		$query = $this->db->query("
			SELECT RK.RKO_KODE AS KODE
				,RK.RKO_NAMA AS NAMA
				,RK.REF_PROPINSI_RPR_KODE AS KODE_PROPINSI
			FROM REF_KOTAKAB RK
			WHERE COALESCE(RK.RKO_ISAKTIF, '0') = '1'
			$where
			ORDER BY RK.RKO_NAMA ASC
		");

		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}

	public function getKecamatan($param = array()){
		$where = "";

		if(!empty($param['kode_kabupaten'])){
			$where .= " AND RK.REF_KOTAKAB_RKO_KODE = '".$param['kode_kabupaten']."' ";
		}

		$query = $this->db->query("
			SELECT RK.RKC_KODE AS KODE
					,RK.RKC_NAMA AS NAMA
					,RK.REF_KOTAKAB_RKO_KODE AS KODE_KABUPATEN 
			FROM REF_KECAMATAN RK
			WHERE COALESCE(RK.RKC_ISAKTIF, '0') = '1'
			$where
			ORDER BY RK.RKC_NAMA ASC
		");

		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}

	public function getKelurahan($param = array()){
		$where = "";

		if(!empty($param['kode_kecamatan'])){
			$where .= " AND RK.REF_KECAMATAN_RKC_KODE = '".$param['kode_kecamatan']."' ";
		}

		$query = $this->db->query("
			SELECT RK.RKL_KODE AS KODE
				,RK.RKL_NAMA AS NAMA
				,RK.REF_KECAMATAN_RKC_KODE AS KODE_KECAMATAN
			FROM REF_KELURAHAN RK
			WHERE COALESCE(RK.RKL_ISAKTIF, '0') = '1'
			$where
			ORDER BY RK.RKL_NAMA ASC
		");

		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}

	function checkAccessHiddenHasil($userId, $kodeProduk = '') {
		$addWhere = '';
		if(!empty($kodeProduk)){
			$addWhere .= " AND VL.SUVHL_KODE_PRODUK LIKE '%$kodeProduk%'";
		}
		$query = $this->db->query("
			SELECT 
			VL.SUVHL_ID,
			VL.SUVHL_KODE_PRODUK AS KODE_PRODUK
			FROM MST_GROUP_USER GU
			JOIN SET_USER_VIEW_HASIL_LAB VL ON VL.SUVHL_MG_ID = GU.MST_GRUP_MG_ID
			WHERE GU.MST_USER_MU_ID = '$userId'
			AND VL.SUVHL_ISAKTIF = '1'
			AND VL.SUVHL_IS_PEMERIKSAAN_RAHASIA = '1'
			$addWhere
		");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	public function getGenose($param = array()){
		$where = "";

		if(!empty($param['kode_transaksi'])){
			$where .= " AND TSHG.TSHG_ID = '".$param['kode_transaksi']."' ";
		}else if(!empty($param['kode_kunjungan'])){
			$where .= " AND TSHG.TRANS_KUNJ_PAS_TKPAS_ID = '".$param['kode_kunjungan']."' ";
		}
		$query = $this->db->query("
			SELECT TSHG.TSHG_ID AS KODE_TRANSAKSI
				,TSHG.TRANS_PELAYANAN_PAS_TPPAS_ID AS KODE_TRANSAKSI_PELAYANAN
				,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY HH24:MI:SS') AS TGL_PLY
				,TPP.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
				,MP.MPRO_NAMA AS NAMA_PRODUK
				,TSHG.TRANS_KUNJ_PAS_TKPAS_ID AS KODE_KUNJUNGAN
				,TSHG.TSHG_NAMA_PASIEN AS NAMA_PASIEN
				,TSHG.TSHG_NOREG AS NOREG
				,TSHG.TSHG_NOMR AS NORM
				,TSHG.TSHG_NO_SURAT AS NO_SURAT
				,TO_CHAR(TSHG.TSHG_TGL_SURAT, 'DD-MM-YYYY HH24:MI:SS') AS TGL_SURAT
				,TSHG.REF_JNS_SRT_KET_RJSKET_KODE AS KODE_JNS_SURAT
				,RJSK.RJSKET_NAMA AS NAMA_JNS_SURAT
				,TSHG.TSHG_HASIL AS HASIL
				,TSHG.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,TRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
				,COALESCE(TSHG.TSHG_IS_BATAL, '0') AS IS_BATAL
				,COALESCE(TSHG.TSHG_IS_PASIEN, '0') AS IS_PASIEN
				,CASE WHEN COALESCE(TSHG.TSHG_IS_PASIEN, '0') = '1'
					THEN 'Pasien'
					ELSE 'Non Pasien'
					END STATUS_PASIEN
				,TSHG.TSHG_JENIS_KELAMIN AS JENIS_KELAMIN
				,CASE 
					WHEN UPPER(TSHG.TSHG_JENIS_KELAMIN) = 'L'
						THEN 'Laki-Laki'
					WHEN UPPER(TSHG.TSHG_JENIS_KELAMIN) = 'P'
						THEN 'Perempuan'
					END NAMA_JENIS_KELAMIN
				,TSHG.TSHG_UMUR AS UMUR
				,TSHG.TSHG_PROBABILITY AS PROBABILITY
				,TSHG.TSHG_PROSENTASE AS PROSENTASE
				,TSHG.TSHG_KEPERLUAN AS KEPERLUAN
			FROM TRANS_SURAT_HASIL_GENOSE TSHG
			LEFT JOIN REF_JENIS_SURAT_KETERANGAN RJSK ON RJSK.RJSKET_KODE = TSHG.REF_JNS_SRT_KET_RJSKET_KODE
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TSHG.MST_PEGAWAI_MPG_KODE
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TSHG.TRANS_PELAYANAN_PAS_TPPAS_ID
			LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
			WHERE COALESCE(TSHG.TSHG_IS_BATAL, '0') = '0'
			$where
			ORDER BY TSHG.TSHG_ID ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getTindakanGenose($param = array()){
		$where = "";

		if(!empty($param['nama_tindakan'])){
			$where = " AND LOWER(MP.MPRO_NAMA) LIKE '%".strtolower($param['nama_tindakan'])."%' ";
		}

		$query = $this->db->query("
			SELECT TPP.TPPAS_ID AS KODE_TRANSAKSI
				,TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY HH24:MI:SS') AS TGL_PLY
				,TPP.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
				,MP.MPRO_NAMA AS NAMA_PRODUK
			FROM (
				SELECT TKP.TKPAS_ID
					,TKP.TKPAS_ID_UTAMA
				FROM TRANS_KUNJ_PASIEN TKP
				WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
					AND TKP.TKPAS_ID = '".$param['kode_kunjungan']."'
				
				UNION
				
				SELECT TKP.TKPAS_ID
					,TKP.TKPAS_ID_UTAMA
				FROM TRANS_KUNJ_PASIEN TKP
				WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
					AND TKP.TKPAS_ID_UTAMA = '".$param['kode_kunjungan']."'
				) TBL_TKP
			INNER JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.TKPAS_ID
			INNER JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
			LEFT JOIN TRANS_SURAT_HASIL_GENOSE TSHG ON TSHG.TRANS_KUNJ_PAS_TKPAS_ID = TBL_TKP.TKPAS_ID_UTAMA
				AND TSHG.TRANS_PELAYANAN_PAS_TPPAS_ID = TPP.TPPAS_ID
				AND COALESCE(TSHG.TSHG_IS_BATAL, '0') = '0'
			WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
				AND TSHG.TSHG_ID IS NULL
				AND MP.MPRO_KODE = '".getKonstantaString('produk_genose')."'
				$where
			ORDER BY MP.MPRO_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getNoUrutGenose($param = array()){
		$query = $this->db->query("
			SELECT LPAD((COUNT(TSHG.TSHG_ID) + 1), 2, 0) AS NO_URUT
			FROM TRANS_SURAT_HASIL_GENOSE TSHG
			WHERE DATE_TRUNC('day', TSHG.TSHG_TGL_SURAT) = DATE_TRUNC('day', NOW())
		");
		if($query->num_rows() > 0){
			return $query->row();
		}else{
			return FALSE;
		}
	}

	public function saveGenose($data){
		$db_nomor = $this->getNoUrutGenose();
		$this->db->set('trans_pelayanan_pas_tppas_id', $data['mgenose_input_tindakan']); 
		$this->db->set('tshg_nama_pasien', $data['mgenose_input_nama']); 
		$this->db->set('tshg_no_surat', (!empty($data['mgenose_input_kode_transaksi']) ? $data['mgenose_input_no_surat'] : $db_nomor->NO_URUT . '/' . date('d/m/Y') . '/SKK/'.MRS_NICK_NAME));
		$this->db->set('tshg_tgl_surat', "TO_DATE('" . $data['mgenose_input_tgl_surat'] . ' ' . $data['mgenose_input_jam_surat'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('ref_jns_srt_ket_rjsket_kode', '004'); 
		$this->db->set('tshg_hasil', $data['mgenose_rad_hasil']); 
		$this->db->set('mst_pegawai_mpg_kode', $data['mgenose_input_dokter']); 
		$this->db->set('tshg_lastupdate', 'NOW()', FALSE);
		$this->db->set('tshg_userupdate',  $this->session->userdata('userid'));
		$this->db->set('tshg_is_pasien', $data['mgenose_rad_jns']); 
		$this->db->set('tshg_jenis_kelamin', $data['mgenose_rad_gender']); 
		$this->db->set('tshg_umur', $data['mgenose_input_umur']); 
		$this->db->set('tshg_probability', $data['mgenose_input_probability']); 
		$this->db->set('tshg_prosentase', $data['mgenose_input_prosentase']); 
		$this->db->set('tshg_file_hasil', $data['mgenose_rad_hasil']); 
		$this->db->set('tshg_keperluan', $data['mgenose_keperluan']); 
		if(!empty($data['mgenose_input_kode_transaksi'])){
			$this->db->where('tshg_id', $data['mgenose_input_kode_transaksi']); 
			$this->db->update('trans_surat_hasil_genose');
		}else{
			$this->db->set('tshg_id', "NEXTVAL('sc_trans_surat_hasil_genose')", FALSE);
			$this->db->set('trans_kunj_pas_tkpas_id', $data['kode_kunjungan']); 
			$this->db->set('tshg_noreg', $data['noreg']); 
			$this->db->set('tshg_nomr', $data['norm']); 
			$this->db->set('tshg_is_batal', '0'); 
			$this->db->insert('trans_surat_hasil_genose');
		}
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		}else{
			return FALSE;
		}
	}

	public function deleteGenose($data){
		$this->db->set('tshg_is_batal', '1'); 
		$this->db->set('tshg_tgl_batal', 'NOW()', FALSE);
		$this->db->set('tshg_user_batal',  $this->session->userdata('userid'));
		$this->db->where('tshg_id', $data['kode_transaksi']); 
		$this->db->update('trans_surat_hasil_genose');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		}else{
			return FALSE;
		}
	}

	public function getMstPasien($param = array()) {
		$query = $this->db->query("
			SELECT MPAS.MPAS_NORM AS NORM
				,MPAS.MPAS_NAMA AS NAMA
				,TO_CHAR(MPAS.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TGL_LHR
				,MPAS.MPAS_ALAMAT AS ALAMAT
			FROM MST_PASIEN MPAS
			WHERE
				AND MPAS.MPAS_NAMA LIKE '%" . strtoupper($param['nama_pasien']) . "%'
			ORDER BY MPAS.MPAS_NAMA ASC		
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getMstUnitInstalasi($param = array()) {
		$where = '';

		if ($param['kode_unit_parent']) {
			$where .= " AND MINS_PARENT = '" . $param['kode_unit_parent'] . "'  ";
		}
		if ($this->global_is_admin == '0') {
			$where .= " AND MINS_KODE IN ($this->global_unit)";
		}

		$query = $this->db->query("
			SELECT MINS_KODE AS KODE
				,MINS_NAMA AS NAMA
			FROM MST_UNIT_INSTALASI
			WHERE MINS_ISAKTIF = '1'
			$where
			ORDER BY MINS_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getKunjunganPasien($param = array()) {
		$where = '';
		$clause = array();

		if(!empty($param['input_kode_kunjungan_cp'])){
			$clause[] = " TBL_TKP.KODE_KUNJUNGAN = '".$param['input_kode_kunjungan_cp']."' ";
		}else if(!empty($param['input_noreg_cp'])){
			$clause[] = " TBL_TKP.NOREG = '".$param['input_noreg_cp']."' ";
		}else{
			if(!empty($param['input_tgl_reg_awal_cp']) && !empty($param['input_tgl_reg_akhir_cp'])){
				$clause[] = " (TO_CHAR(TBL_TKP.TKPAS_TGL_REG, 'YYYY-MM-DD') BETWEEN '" . dateReverse($param['input_tgl_reg_awal_cp']) . "' AND '" . dateReverse($param['input_tgl_reg_akhir_cp']) . "') ";
			}
			if(!empty($param['input_norm_cp'])){
				$clause[] = " TBL_TKP.NORM = '".str_replace(".", "", $param['input_norm_cp'])."' ";
			}
			if(!empty($param['input_nama_cp'])){
				$clause[] = " LOWER(TBL_TKP.NAMA_PASIEN) LIKE '%" . strtolower($param['input_nama_cp']) . "%' ";
			}
			if(!empty($param['slct_kode_sub_instalasi_cp'])){
				$clause[] = " MUI.MINS_KODE = '".$param['slct_kode_sub_instalasi_cp']."' ";
			}else if(!empty($param['slct_kode_instalasi_cp'])){
				$clause[] = " MUI.MINS_PARENT = '".$param['slct_kode_instalasi_cp']."' ";
			}else if(!empty($param['slct_kode_pelayanan_cp'])){
				$clause[] = " TBL_TKP.KODE_JENIS_PELAYANAN = '".$param['slct_kode_pelayanan_cp']."' ";
			}
			if(!empty($param['slct_kode_status_bayar_cp'])){
				$clause[] = " TBL_TKP.KODE_STATUS_BAYAR = '".$param['slct_kode_status_bayar_cp']."' ";
			}
			if(!empty($param['slct_kode_status_ply_cp'])){
				$clause[] = " TBL_TKP.KODE_STATUS_PLY = '".$param['slct_kode_status_ply_cp']."' ";
			}
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT TBL_TKP.*
				,MUI.MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
			FROM (
				SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
					,TKP.TKPAS_NOMR AS NORM
					,MP.MPAS_NAMA AS NAMA_PASIEN
					,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TGL_LAHIR
					,MP.MPAS_GENDER AS KODE_JNS_KELAMIN
					,CASE 
						WHEN UPPER(MP.MPAS_GENDER) = 'L'
							THEN 'Laki-Laki'
						WHEN UPPER(MP.MPAS_GENDER) = 'P'
							THEN 'Perempuan'
						END NAMA_JNS_KELAMIN
					,DATE_TRUNC('day', ((DATE_TRUNC('day', NOW()) - DATE_TRUNC('day', MP.MPAS_TGL_LHR)) / 365.25), 0) UMUR
					,TKP.TKPAS_NOREG AS NOREG
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG
					,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_JENIS_PELAYANAN
					,RJP.RJPLY_NAMA AS NAMA_JENIS_PELAYANAN
					,RSKP_PLY.RSKPAS_KODE AS KODE_STATUS_PLY
					,RSKP_PLY.RSKPAS_NAMA AS NAMA_STATUS_PLY
					,TSKP.REF_STATUS_KUNJ_KODE_BYR AS KODE_STATUS_BAYAR
					,RSKP.RSKPAS_NAMA AS NAMA_STATUS_BAYAR
					,CASE 
						WHEN (
								SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
								) > 0
							THEN (
									SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' + ' ORDER BY TCB.TCBYR_NO_URUT ASC)
									FROM TRANS_CARA_BAYAR TCB
									INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
									)
						ELSE (
								SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' + ' ORDER BY TCB.TCBYR_NO_URUT ASC)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
								)
						END NAMA_CARA_BAYAR
					,TRK.TREGKEL_ID
					,TKP.TKPAS_TGL_REG
					,TKP.MST_UNIT_INSTALASI_MINS_KODE
					,(
						SELECT MAX(TRR.TRRWT_ID)
						FROM TRANS_RUANG_RAWAT TRR
						WHERE COALESCE(TRR.TRRWT_ISBATAL, '0') = '0'
							AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						) AS TRRWT_ID
				FROM TRANS_KUNJ_PASIEN TKP
				INNER JOIN REF_JENIS_PELAYANAN RJP ON RJP.RJPLY_KODE = TKP.REF_JENIS_PELAYANAN_RJPLY_KODE
				INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
				INNER JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
				INNER JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_PLY ON RSKP_PLY.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_PLY
				LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
				) TBL_TKP
			LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TKP.TRRWT_ID
			LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = COALESCE(MSR.MST_UNIT_INST_MINS_KD_REF, TBL_TKP.MST_UNIT_INSTALASI_MINS_KODE)
			$where	
			ORDER BY TBL_TKP.TKPAS_TGL_REG DESC
				,MUI.MINS_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function dataRencanaWoPenunjang($noreg){
		$query = $this->db->query("
			SELECT 
			TO_CHAR(TWO.TWPEN_TGL_RENCANA, 'DD-MM-YYYY') AS TGL_RENCANA,
			TO_CHAR(TWO.TWPEN_TGL_RENCANA, 'YYYY-MM-DD') AS DATE_RENCANA
			FROM TRANS_WO_PENUNJANG TWO
			WHERE TWO.TWPEN_NOREG = '$noreg'
			AND TWO.TWPEN_IS_NEXT_KUNJUNGAN = '1'
			AND TWO.TRANS_KUNJ_TKPAS_ID_PEN IS NULL
			ORDER BY TO_CHAR(TWO.TWPEN_TGL_RENCANA, 'YYYY-MM-DD') DESC
			");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return NULL;
		}
	}

	public function getMapCaraKeluar($param = array()) {
		$where = "";
		$tgl_berlaku = !empty($param['tgl_reg']) ? $param['tgl_reg'] : date('d-m-Y H:i:s');

		if (!empty($param['kode_jenis_pelayanan'])) {
			$where .= " AND MKPR.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . $param['kode_jenis_pelayanan'] . "' ";
		}
		if (!empty($param['nama'])) {
			$where .= " AND LOWER(RCK.RCK_NAMA) LIKE '%" . strtolower($param['nama']) . "%' ";
		}
		if (!empty($param['kode_cara_keluar'])) {
			$where .= " AND MKPR.REF_CARA_KELUAR_RCK_KODE = '" . $param['kode_cara_keluar'] . "' ";
		}

		$query = $this->db->query("
			SELECT DISTINCT MKPR.REF_CARA_KELUAR_RCK_KODE AS KODE_CARA_KELUAR
				,RCK.RCK_NAMA AS NAMA_CARA_KELUAR
				,CASE 
					WHEN COALESCE(RCK.RCK_STATUS_RUJUKAN, '0') <> '0'
						THEN 1
					ELSE 0
					END IS_RUJUKAN
				,COALESCE(RCK.RCK_STATUS_RUJUKAN, '0') AS STATUS_RUJUKAN
				,COALESCE(RCK.RCK_IS_MENINGGAL, '0') AS IS_MENINGGAL
				,RCK.RCK_URUTAN AS URUTAN
				,MKPR.MKPRS_JENIS AS JENIS_MAP_KELUAR
			FROM MAP_KELUAR_PASIEN_RS MKPR
			LEFT JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = MKPR.REF_CARA_KELUAR_RCK_KODE
			WHERE COALESCE(MKPR.MKPRS_ISAKTIF, '0') = '1'
				AND (
					DATE_TRUNC('day', TO_DATE('$tgl_berlaku', 'DD-MM-YYYY HH24:MI:SS')) BETWEEN DATE_TRUNC('day', MKPR.MKPRS_TGL_AWAL)
						AND DATE_TRUNC('day', MKPR.MKPRS_TGL_AKHIR)
					) $where
			ORDER BY RCK.RCK_URUTAN ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getMapKeadaanKeluar($param = array()) {
		$where = "";
		$tgl_berlaku = !empty($param['tgl_reg']) ? $param['tgl_reg'] : date('d-m-Y H:i:s');

		if (!empty($param['kode_cara_keluar'])) {
			$where .= " AND MKPR.REF_CARA_KELUAR_RCK_KODE = '" . $param['kode_cara_keluar'] . "' ";
		}

		$query = $this->db->query("
			SELECT DISTINCT RKK.RKK_KODE AS KODE_KEADAAN_KELUAR
				,RKK.RKK_NAMA AS NAMA_KEADAAN_KELUAR
				,COALESCE(RKK.RKK_IS_MENINGGAL, '0') AS IS_MENINGGAL
				,COALESCE(RKK.RKK_IS_KEMBALI_HASIL, '0') AS IS_KEMBALI_HASIL
				,RKK.RKK_STATUS_KUNJ_BERIKUTNYA AS KODE_STATUS_KUNJ_BERIKUTNYA
				,RKK.RKK_URUTAN AS URUTAN
			FROM MAP_KELUAR_PASIEN_RS MKPR
			LEFT JOIN REF_JENIS_PELAYANAN RJP ON RJP.RJPLY_KODE = MKPR.REF_JENIS_PELAYANAN_RJPLY_KODE
			LEFT JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = MKPR.REF_CARA_KELUAR_RCK_KODE
			LEFT JOIN REF_KEADAAN_KELUAR RKK ON RKK.RKK_KODE = MKPR.REF_KEADAAN_KELUAR_RKK_KODE
			WHERE COALESCE(MKPR.MKPRS_ISAKTIF, '0') = '1'
				AND (
					DATE_TRUNC('day', TO_DATE('$tgl_berlaku', 'DD-MM-YYYY HH24:MI:SS')) BETWEEN DATE_TRUNC('day', MKPR.MKPRS_TGL_AWAL)
						AND DATE_TRUNC('day', MKPR.MKPRS_TGL_AKHIR)
					) $where
			ORDER BY RKK.RKK_URUTAN ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getKeadaanKeluarRsmMedis($param){
		$query = $this->db->query("
			SELECT TRM.REF_CARA_KELUAR_RCK_KODE AS KODE_CARA_KELUAR
				,RCK.RCK_NAMA AS NAMA_CARA_KELUAR
				,TRM.REF_KEADAAN_KELUAR_RKK_KODE AS KODE_KEADAAN_KELUAR
				,RKK.RKK_NAMA AS NAMA_KEADAAN_KELUAR
				,COALESCE(TRM.TRM_IS_MENINGGAL, '0') AS IS_MENINGGAL
				,TO_CHAR(TRM.TRM_TGLJAM_MENINGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MENINGGAL
				,TRM.REF_SEBAB_MENINGGAL_RSM_KODE AS KODE_SEBAB_MENINGGAL
				,RSM.RSM_NAMA AS NAMA_SEBAB_MENINGGAL
				,TRM.REF_JENIS_DIAGNOSA_RJDIAG_KODE AS KODE_JENIS_DIAG
				,RJD.RJDIAG_NAMA AS NAMA_JENIS_DIAG
				,TRM.TRM_KET_DIAG AS KET_DIAG
				,TSKP.TSKP_IS_INFEKSIUS AS IS_INFEKSIUS
				,TSKP.TSKP_KETERANGAN AS KET_KEMATIAN
				,TSKP.TSKP_NO_SURAT_KEMATIAN_LENGKAP AS NO_SURAT_KEMATIAN_LKP
				,TRM.MST_PEGAWAI_MPG_KODE_DKT AS KODE_PEGAWAI_DKT
				,TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_DKT
			FROM TRANS_RESUME_MEDIS TRM
			LEFT JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = TRM.REF_CARA_KELUAR_RCK_KODE
			LEFT JOIN REF_KEADAAN_KELUAR RKK ON RKK.RKK_KODE = TRM.REF_KEADAAN_KELUAR_RKK_KODE
			LEFT JOIN REF_SEBAB_MENINGGAL RSM ON RSM.RSM_KODE = TRM.REF_SEBAB_MENINGGAL_RSM_KODE
			LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TRM.REF_JENIS_DIAGNOSA_RJDIAG_KODE
			LEFT JOIN TRANS_SURAT_KEMATIAN_PAS TSKP ON TSKP.TRANS_KUNJ_PASIEN_TKPAS_ID = TRM.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TRM.MST_PEGAWAI_MPG_KODE_DKT
			WHERE COALESCE(TRM.TRM_IS_BATAL, '0') = '0'
				AND TRM.TRANS_KUNJ_PASIEN_TKPAS_ID = '".$param['kode_kunjungan']."'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	function saveLaporanTindakanNonOperasi($newTrans, $idTrans = '') {
		$userId = $this->session->userdata('userid');
		$waktuTindakan = '';
		if(!empty($newTrans['TELNO_TANGGAL'])){
			$waktuTindakan = $newTrans['TELNO_TANGGAL'];
		}
		unset($newTrans['TELNO_TANGGAL']);
		if (!empty($idTrans)) {
			$idTrans = str_pad($idTrans, 32);
			unset($newTrans['TELNO_INSERTDATE']);
			$clobText = $newTrans['TELNO_KESIMPULAN'] ?? null;
			unset($newTrans['TELNO_KESIMPULAN']);
			$this->db->trans_begin();

			$this->db->set("telno_lastupdate", "NOW()", FALSE);
			$this->db->where("telno_id", $idTrans);
			$this->db->where("trans_kunj_pasien_tkpas_id", $newTrans['TRANS_KUNJ_PASIEN_TKPAS_ID']);
			$this->db->update('trans_emr_laporan_non_operasi', $newTrans);

			if ($clobText !== null) {
			    $sql = "UPDATE TRANS_EMR_LAPORAN_NON_OPERASI
			            SET TELNO_KESIMPULAN = EMPTY_CLOB()
			            WHERE TELNO_ID = :id
			              AND TRANS_KUNJ_PASIEN_TKPAS_ID = :tkpas
			            RETURNING TELNO_KESIMPULAN INTO :kesimpulan";
			    $stmt = oci_parse($this->db->conn_id, $sql);

			    $lob = oci_new_descriptor($this->db->conn_id, OCI_D_LOB);

			    oci_bind_by_name($stmt, ":id", $idTrans);
			    oci_bind_by_name($stmt, ":tkpas", $newTrans['TRANS_KUNJ_PASIEN_TKPAS_ID']);
			    oci_bind_by_name($stmt, ":kesimpulan", $lob, -1, OCI_B_CLOB);

			    oci_execute($stmt, OCI_NO_AUTO_COMMIT);
			    if (!$stmt) {
				    $e = oci_error($stmt);
				    print_r('OCI Execute error: '.$e['message']);
				    $lob->free();
				    oci_free_statement($stmt);
				    $this->db->trans_rollback();
				    return null;
				}

				// cek apakah row match
				if (oci_num_rows($stmt) < 1) {
				    print_r('RETURNING tidak match baris manapun. Cek WHERE.');
				    $lob->free();
				    oci_free_statement($stmt);
				    $this->db->trans_rollback();
				    return null;
				}

			    $lob->save($clobText);

			    oci_free_statement($stmt);
			    $lob->free();
			}

			$sql = "
			  UPDATE DET_TRANS_EMR_LAP_NON_OPR
			     SET DTELNO_LASTUPDATE = NOW(),
			         DTELNO_USERUPDATE = ?, 
			         DTELNO_TANGGAL    = TO_DATE(?, 'DD-MM-YYYY HH24:MI')
			   WHERE TRANS_EMR_LAP_NON_OPR_TELNO_ID = ?
			";

			$this->db->query($sql, [
			  (int)$userId,
			  $waktuTindakan,
			  $idTrans
			]);

			if ($this->db->trans_status() === FALSE) {
			    $this->db->trans_rollback();
			    return NULL;
			} else {
			    $this->db->trans_commit();
			    return trim($idTrans);
			}
		} else {
		    $clobText = $newTrans['TELNO_KESIMPULAN'] ?? null;
			unset($newTrans['TELNO_KESIMPULAN']);

			$idTrans = $this->ora_get_sequence('SC_TR_EMR_LAPORAN_NON_OPERASI');


			$this->db->set("telno_id", $idTrans);
			$this->db->set("telno_lastupdate", "NOW()", false);
			$this->db->set("telno_insertdate", "NOW()", false);
			$this->db->insert('trans_emr_laporan_non_operasi', $newTrans);

			if (!$this->db->affected_rows()) {
			    return null;
			}

			if ($clobText !== null) {
				$idTrans = str_pad($idTrans, 32);
			    $conn = $this->db->conn_id;
			    $sql = "UPDATE TRANS_EMR_LAPORAN_NON_OPERASI SET TELNO_KESIMPULAN = :kesimpulan WHERE TELNO_ID = :id";
			    $stmt = oci_parse($conn, $sql);

			    $lob = oci_new_descriptor($conn, OCI_D_LOB);
			    oci_bind_by_name($stmt, ":id", $idTrans);
			    oci_bind_by_name($stmt, ":kesimpulan", $lob, -1, OCI_B_CLOB);

			    $lob->writeTemporary($clobText, OCI_TEMP_CLOB);
			    oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

			    $lob->free();
			    oci_free_statement($stmt);
			}

			return (string) $idTrans;

		}
	}

	function verifLaporanTindakanNonOperasi($idTrans, $isVerif = 0) {
		if (!empty($idTrans)) {
			$this->db->set("telno_is_verif", $isVerif);
			$this->db->set("telno_user_verif", $this->session->userdata('userid'));
			$this->db->set("telno_lastupdate", "NOW()", FALSE);
			$this->db->set("telno_tgl_verif", "NOW()", FALSE);
			$this->db->where("telno_id", $idTrans);
			$this->db->update('trans_emr_laporan_non_operasi');
			if ($this->db->affected_rows() > 0) {
				return trim($idTrans);
			} else {
				return NULL;
			}
		}
	}

	function dataLaporanNonOperasi($idKunj, $no_reg = '', $no_rm = '') {
	    $userId = $this->session->userdata('userid');

	    $addWhere = "";
	    $addWhere = "WHERE TELNO.TELNO_NOMR = " . $this->db->escape($no_rm) . "
                 AND (TELNO.TELNO_IS_BATAL IS NULL OR TELNO.TELNO_IS_BATAL <> '1')";

	    $query = $this->db->query("
	        SELECT 
	            'idLaporanNonOperasi_'||TELNO.TELNO_ID AS \"DT_RowId\",
	            CASE WHEN TELNO.TELNO_USERINSERT = " . $this->db->escape($userId) . " THEN 1 ELSE 0 END IS_MINE,
	            TELNO.TELNO_ID AS ID_TRANS,
	            (
	                SELECT TO_CHAR(MAX(DTELNO.DTELNO_TANGGAL), 'DD-MM-YYYY HH24:MI')
	                FROM DET_TRANS_EMR_LAP_NON_OPR DTELNO
	                WHERE DTELNO.TRANS_EMR_LAP_NON_OPR_TELNO_ID = TELNO.TELNO_ID
	            ) AS DATE_TINDAKAN,
	            TELNO.TRANS_KUNJ_PASIEN_TKPAS_ID AS ID_KUNJ,
	            TELNO.TELNO_JENIS_TIND_NON_OPERASI AS TELNO_JENIS_TIND_NON_OP_KODE,
	            CASE 
	                WHEN TELNO_JENIS_TIND_NON_OPERASI = '1' THEN 'Cathlab'
	                WHEN TELNO_JENIS_TIND_NON_OPERASI = '2' THEN 'Endoskopi'
	                WHEN TELNO_JENIS_TIND_NON_OPERASI = '3' THEN 'Penunjang Jantung'
	                WHEN TELNO_JENIS_TIND_NON_OPERASI = '4' THEN 'Penunjang Elektromedik'
	                WHEN TELNO_JENIS_TIND_NON_OPERASI = '5' THEN 'Pemeriksaan lain'
	                WHEN TELNO_JENIS_TIND_NON_OPERASI = '6' THEN 'Tindakan Khusus Mata'
	                WHEN TELNO_JENIS_TIND_NON_OPERASI = '7' THEN 'Tindakan Khusus THT'
	                ELSE '' 
	            END AS TELNO_JENIS_TIND_NON_OPERASI,

	            TELNO.TELNO_KESIMPULAN AS EKSPERTISE,

	            TELNO.REF_KAT_FILE_HASIL_RKFH_KODE AS TELNO_JENIS_TIND_NON_OP_KAT,
	            TELNO.TR_DET_WO_PNJNG_TDWPEN_ID AS PENUNJANG_ID,
	            TELNO.TRANS_WO_OPERASI_TWOPR_ID AS OPERASI_ID,
	            TWPEN.TWPEN_NOSAMPLE AS NO_ORDER_PENUNJANG,
	            TWOPR.TWOPR_NOREG AS NO_REG_OPERASI,
	            RKFH.RKFH_NAMA AS KATEGORI_NAMA,
	            TELNO.TELNO_IS_VERIF AS TELNO_IS_VERIF,
	            CASE 
	                WHEN TELNO_IS_VERIF = '1' THEN 'Sudah Verif'
	                WHEN TELNO_IS_VERIF = '0' THEN 'Belum Verif'
	                ELSE 'Belum Verif' 
	            END AS STATUS_VERIF_LAPORAN,
	            MU.MU_NAMALENGKAP AS NAMA_USER_INPUT
	        FROM TRANS_EMR_LAPORAN_NON_OPERASI TELNO
	        LEFT JOIN REF_KATEGORI_FILE_HASIL RKFH ON RKFH.RKFH_KODE = TELNO.REF_KAT_FILE_HASIL_RKFH_KODE
	        LEFT JOIN TRANS_DET_WO_PENUNJANG TDWPEN ON TDWPEN.TDWPEN_ID = TELNO.TR_DET_WO_PNJNG_TDWPEN_ID
	        LEFT JOIN TRANS_WO_PENUNJANG TWPEN ON TWPEN.TWPEN_ID = TDWPEN.TRANS_WO_PENUNJANG_TWPEN_ID
	        LEFT JOIN TRANS_WO_OPERASI TWOPR ON TWOPR.TWOPR_ID = TELNO.TRANS_WO_OPERASI_TWOPR_ID
	        LEFT JOIN MST_USER MU ON MU.MU_USERID = TELNO.TELNO_USERINSERT
	        $addWhere
	        ORDER BY TELNO.TELNO_ID ASC
	    ");
	    if ($query->num_rows() > 0) {
	        return $query->result();
	    } else {
	        return NULL;
	    }
	}

	function updateLaporanNonOperasiPhoto($newFile){
		if (!empty($newFile['idTrans'])) {
			$this->db->set("telno_id_photo", $newFile['TELNO_ID_PHOTO']);
			$this->db->set("telno_file_upload", $newFile['TELNO_FILE_UPLOAD']);
			$this->db->where("telno_id", $newFile['idTrans']);
			$this->db->update('trans_emr_laporan_non_operasi');

			if ($this->db->affected_rows() > 0) {
				return $idTrans;
			} else {
				return NULL;
			}
		} else {
			return FALSE;
		}
	}

	function simpanDataPhotoRadiologi($idKunj, $dataPhoto) {
		$userId = $this->session->userdata('userid');
		$dataOrder = $this->dataNoOrderByIdKunj($idKunj);
		if (!empty($dataOrder)) {
			$this->db->trans_begin();
			/*
			 * delete data lama yg manual dan belum diambil
			 */
			$this->db->where('trans_kunj_pasien_tkpas_id', $idKunj);
			$this->db->where('tphr_is_auto', '0');
			$this->db->where('tphr_is_ambil', '0');
			$this->db->delete('TRANS_PHOTO_HASIL_RIS');

			/*
			 * insert data baru
			 */
			$newPhoto = array(
				'TRANS_KUNJ_PASIEN_TKPAS_ID' => $dataOrder->ID_KUNJ,
				'TPHR_NOREG' => $dataOrder->NO_REG,
				'TPHR_NOMR' => $dataOrder->NO_RM,
				'TR_WO_PNJNG_TWPEN_ID' => $dataOrder->ID_WO,
				'TPHR_IS_AMBIL' => '0',
				'TPHR_TGL_AMBIL' => NULL,
				'TPHR_NAMA' => NULL,
				'TPHR_RHK' => NULL
			);

			$i = 0;
			while ($i < count($dataPhoto)) {
				$idTrans = $this->ora_get_sequence('SC_TRANS_PHOTO_HASIL_RIS');
				$this->db->set('tphr_id', $idTrans);
				$this->db->set('tphr_id_alat', $dataPhoto[$i]['studyIuid']);
				$this->db->set('mst_modal_ris_mmris_kode', $dataPhoto[$i]['studyModality']);
				$this->db->set('tphr_is_auto', '0');
				$this->db->set("tphr_lastupdate", "NOW()", FALSE);
				$this->db->set('tphr_userupdate', $userId);
				$this->db->insert('trans_photo_hasil_ris', $newPhoto);
				$i++;
			}
			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				return FALSE;
			} else {
				$this->db->trans_commit();
				return TRUE;
			}
		} else {
			return FALSE;
		}
	}

	function addLaporanNonOperasiDetail($newFile){
		$waktuTindakan = '';
		if(!empty($newFile['DTELNO_TANGGAL'])){
			$waktuTindakan = $newFile['DTELNO_TANGGAL'];
		}
		$idTransFile = $this->ora_get_sequence('SC_DET_TRANS_EMR_LAP_NON_OPR');
		if(!empty($waktuTindakan)){
			$this->db->set("dtelno_tanggal", "TO_DATE('$waktuTindakan', 'DD-MM-YYYY HH24:MI')", FALSE);
		}
		unset($newFile['DTELNO_TANGGAL']);
		$this->db->set("dtelno_id", $idTransFile);
		$this->db->set("dtelno_insertdate", "NOW()", FALSE);
		$this->db->set("dtelno_lastupdate", "NOW()", FALSE);
		$this->db->insert('det_trans_emr_lap_non_opr', $newFile);
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function dataLaporanNonOperasiDetail($idTrans) {
		$this->db->select('TRIM(DTELNO.DTELNO_ID) AS ID_TRANS', FALSE);
        $this->db->select('DTELNO.DTELNO_FILE_UPLOAD AS LOKASI_FILE', FALSE);
        $this->db->select('DTELNO.DTELNO_ID_PHOTO AS NAMA_FILE', FALSE);
        $this->db->from("DET_TRANS_EMR_LAP_NON_OPR DTELNO");
        $this->db->where("trans_emr_lap_non_opr_telno_id", $idTrans, false);
        $this->db->order_by('dtelno_id', 'ASC');

        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return $query->result_array();
        } else {
            return NULL;
        }
	}

	function batalLaporanNonOperasiDetail($idFile, $idTrans) {
		$userId = $this->session->userdata('userid');
		$this->db->where("dtelno_id", $idFile);
		$this->db->where("trans_emr_lap_non_opr_telno_id", $idTrans);
		$this->db->delete('DET_TRANS_EMR_LAP_NON_OPR');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function batalLaporanNonOperasi($telnoId, $idKunj) {
        $this->db->trans_begin();

        $sql = "
            UPDATE TRANS_EMR_LAPORAN_NON_OPERASI
            SET TELNO_IS_BATAL = '1'
            WHERE TELNO_ID = ?
        ";
        $this->db->query($sql, [$telnoId]);

        if ($this->db->trans_status() === FALSE || $this->db->affected_rows() === 0) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }
}
