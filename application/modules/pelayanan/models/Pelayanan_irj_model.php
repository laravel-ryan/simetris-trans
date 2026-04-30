<?php

class pelayanan_irj_model extends MY_Model {

	private $global_is_admin = '';
	private $global_group_unit = '';
	private $global_unit = '';
	private $global_array_group_unit = array();

	public function __construct() {
		parent::__construct();
		$this->db = $this->load->database('pelayanan', TRUE);
		$this->global_is_admin = $this->session->userdata('isadmin');
		$this->global_group_unit = str_replace('#', "', '", $this->session->userdata('group_unit'));
		$this->global_unit = "'" . $this->global_group_unit . "'";
		$this->global_array_group_unit = explode('#', $this->session->userdata('group_unit'));
	}

	public function load_data_list_kunjungan($param) {
		$where = " AND ROWNUM <= 1000";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		} else {
			if (!empty($param['norm'])) {
				$where .= " AND TKP.TKPAS_NOMR = '" . str_replace('.', '', $param['norm']) . "' ";
			}
			if (!empty($param['nama'])) {
				$where .= " AND LOWER(MP.MPAS_NAMA) LIKE LOWER ('%" . $param['nama'] . "%') ";
			}
			if (!empty($param['tanggal_reg'])) {
				$where .= " AND TO_CHAR(TKP.TKPAS_TGL_REG,'DD-MM-YYYY') = '" . $param['tanggal_reg'] . "'";
			}
			if (isset($param['kode_status_datang']) && $param['kode_status_datang'] !== '' && $param['kode_status_datang'] !== NULL) {
				$where .= " AND NVL(TKP.TKPAS_ISDATANG, 0) = '" . $param['kode_status_datang'] . "' ";
			}
			if (!empty($param['kode_sub_instalasi'])) {
				$where .= " AND TKP.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['kode_sub_instalasi'] . "' ";
			}else if($this->global_is_admin == '0'){
//				$where .= " AND TKP.MST_UNIT_INSTALASI_MINS_KODE IN ('".str_replace('#', "', '", $this->session->userdata('group_all_unit'))."') ";
				$where .= "AND F_CEK_HAK_AKSES_INSTALASI(TKP.MST_UNIT_INSTALASI_MINS_KODE,".$this->session->userdata('userid').") = 1";
			}
			if (isset($param['kode_dpjp']) && $param['kode_dpjp'] != '') {
				$where .= " AND DPJP.MST_PEG_MPG_KODE = '" . $param['kode_dpjp'] . "' ";
			}
		}

		$query = $this->db->query("
			SELECT * FROM (
				SELECT /*+ CURSOR_SHARING_EXACT */ 
					TKP.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'YYYY-MM-DD') AS TANGGAL_REG_YMD
					,TCBBPJS.TCBYR_NOPST AS NO_PESERTA
					,TCBBPJS.TCBYR_NOSJP AS NO_SEP_BPJS
					,TCBBPJS.TCBYR_ID AS ID_CARA_BAYAR
					,MDP.MDPLY_NAMA AS NAMA_DIVISI
					,NVL(TKP.TKPAS_ISDATANG, 0) AS IS_DATANG
					,CASE 
						WHEN NVL(TKP.TKPAS_ISDATANG, 0) = 1
							THEN 'checked'
						ELSE ' '
						END IS_CHECKED_DATANG
					,NVL(DTDBM.DTDBMR_IS_SAMPAI, 0) AS IS_SAMPAI
					,CASE 
						WHEN NVL(DTDBM.DTDBMR_IS_SAMPAI, 0) = 1
							THEN 'checked'
						ELSE ' '
						END IS_CHECKED_SAMPAI
					,NVL(DTDBM.DTDBMR_IS_AMBIL, 0) AS IS_AMBIL
					,CASE 
						WHEN NVL(DTDBM.DTDBMR_IS_AMBIL, 0) = 1
							THEN 'checked'
						ELSE ' '
						END IS_CHECKED_AMBIL
					,TKP.TKPAS_NOMR AS NORM
					,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
					,TKP.TKPAS_NOREG AS NOREG
					,CASE 
						WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE
							THEN CASE 
									WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '10'
										THEN 1
									ELSE 0
									END
						ELSE CASE 
								WHEN TSKPU.REF_STATUS_KUNJ_KODE_BYR = '10'
									THEN 1
								ELSE 0
								END
						END KODE_STATUS_BAYAR
					,CASE 
						WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE
							THEN CASE 
									WHEN TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
										THEN RSKP_B.RSKPAS_NAMA || ' (' || RSKP_R.RSKPAS_NAMA || ') '
									ELSE CASE 
											WHEN TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
												OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15'
												OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16'
												THEN RSKP_B.RSKPAS_NAMA || ' (' || RSKP_P.RSKPAS_NAMA || ') '
											ELSE RSKP_B.RSKPAS_NAMA
											END
									END
						ELSE CASE 
								WHEN TSKPU.REF_STATUS_KUNJ_KODE_RGN = '12'
									THEN RSKPU_B.RSKPAS_NAMA || ' (' || RSKPU_R.RSKPAS_NAMA || ') '
								ELSE CASE 
										WHEN TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '14'
											OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '15'
											OR TSKPU.REF_STATUS_KUNJ_KODE_PIUT = '16'
											THEN RSKPU_B.RSKPAS_NAMA || ' (' || RSKPU_P.RSKPAS_NAMA || ') '
										ELSE RSKPU_B.RSKPAS_NAMA
										END
								END
						END NAMA_STATUS_BAYAR
					,TKP.TKPAS_ID AS KODE_KUNJUNGAN
					,TKP.TKPAS_ID_UTAMA AS KODE_KUNJUNGAN_UTAMA
					,TKP.TKPAS_IS_PASIEN_PAKET_TIND AS IS_PAKET_TIND
					,CASE 
						WHEN TRK.TREGKEL_ID IS NOT NULL
							THEN 1
						ELSE 0
						END KODE_STATUS_REG_KELUAR
					,CASE 
						WHEN TSKP.REF_STATUS_KUNJ_KODE_PLY = '07'
							AND NVL(TKP.TKPAS_ISDATANG, '0') = '1'
							THEN 'disabled'
						ELSE ''
						END DISABLE_IS_DATANG
					,CASE 
						WHEN (
								SELECT COUNT(TPPLY.TPPLY_ID)
								FROM TRANS_PELAYANAN_PASIEN TPP
								INNER JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
								WHERE NVL(TPP.TPPAS_STATUS_BATAL, '0') = '0'
									AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
									AND TPPLY.REF_FRM_TND_RFTIND_KD = '09'
									AND TPPLY.MST_PEG_MPG_KODE_SUPERVISI IS NULL
								) > 0
							THEN 1
						ELSE 0
						END INVALID_RESIDEN
					,NVL(TDP.TDP_NO_URUT_DOKTER, TKP.TKPAS_NO_URUT_DOKTER) AS NO_URUT_DOKTER
					,TRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_DPJP
					,NVL(TKP.TKPAS_IS_FINGER, '0') AS IS_FINGER
					,(
						SELECT LISTAGG(RCB.RCB_NAMA, ', ') WITHIN GROUP (ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
					) AS CARA_BAYAR
					,(
						SELECT LISTAGG(DISTINCT RCB.RCB_TIPE_JAMINAN, ', ') WITHIN GROUP (ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
					) AS GROUP_BAYAR
					,ROW_NUMBER() OVER (PARTITION BY TKP.TKPAS_ID, TDP.MST_DIV_PLY_MDPLY_KODE, TDP.MST_PEGAWAI_MPG_KODE ORDER BY TDP.TDP_ID ASC) RN
				FROM TRANS_KUNJ_PASIEN TKP
				LEFT JOIN TRANS_CARA_BAYAR TCBBPJS ON TCBBPJS.TCBYR_JNS_BAYAR = '".__KODE_CARA_BAYAR_JKN."' AND TCBBPJS.TCBYR_NOREG = TKP.TKPAS_NOREG
				LEFT JOIN TRANS_MR_PJ_DOKTER_PLY DPJP ON DPJP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_DIVISI_PASIEN TDP ON TDP.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
				AND TDP.TDP_NO_URUT_DOKTER IS NOT NULL 
				AND TDP.MST_PEGAWAI_MPG_KODE = DPJP.MST_PEG_MPG_KODE
				AND TDP.TDP_IS_BATAL = '0'
				LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = DPJP.MST_PEG_MPG_KODE
				LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
				LEFT JOIN DET_TRANS_DIST_BERKAS_MR DTDBM ON DTDBM.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TKP.MST_DIV_PLY_MDPLY_KODE
				LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_B ON RSKP_B.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_P ON RSKP_P.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_PIUT
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_R ON RSKP_R.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_RGN
				LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TKPU.TKPAS_NOREG
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU_B ON RSKPU_B.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_BYR
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU_P ON RSKPU_P.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_PIUT
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKPU_R ON RSKPU_R.RSKPAS_KODE = TSKPU.REF_STATUS_KUNJ_KODE_RGN
				WHERE NVL(TKP.TKPAS_ISBATAL, 0) = 0
					AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
					$where
				ORDER BY NO_URUT_DOKTER ASC, MPG.MPG_NAMA ASC
			) TBL_TKP
			WHERE TBL_TKP.RN = 1
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_item_kunjungan($param) {
		$where_ruang = "";

		if (isset($param['kode_unit_pacu']) && in_array($param['kode_unit_pacu'], $this->global_array_group_unit) == false) {
			$where_ruang .= " AND MSR.REF_FUNGSI_RUANG_RFR_KODE <> '3' ";
		}

		$query = $this->db->query("
			SELECT TBL_TKP.*
					,CASE 
						WHEN TBL_TKP.IS_CARA_BAYAR > 0
							THEN (
									SELECT LISTAGG(TCB.REF_CR_BYR_RCB_KODE, ' , ') WITHIN
									GROUP (
											ORDER BY TCB.TCBYR_NO_URUT ASC
											)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN
									)
						ELSE (
								SELECT LISTAGG(TCB.REF_CR_BYR_RCB_KODE, ' , ') WITHIN
								GROUP (
										ORDER BY TCB.TCBYR_NO_URUT ASC
										)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN_UTAMA
								)
						END KODE_CARA_BAYAR
					,CASE 
						WHEN TBL_TKP.IS_CARA_BAYAR > 0
							THEN (
									SELECT LISTAGG(RCB.RCB_NAMA, ' , ') WITHIN
									GROUP (
											ORDER BY TCB.TCBYR_NO_URUT ASC
											)
									FROM TRANS_CARA_BAYAR TCB
									INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN
									)
						ELSE (
								SELECT LISTAGG(RCB.RCB_NAMA, ' , ') WITHIN
								GROUP (
										ORDER BY TCB.TCBYR_NO_URUT ASC
										)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN_UTAMA
								)
						END NAMA_CARA_BAYAR
					,CASE 
						WHEN TBL_TKP.IS_CARA_BAYAR > 0
							THEN (
									SELECT LISTAGG(TCB.TCBYR_NOSJP, ' , ') WITHIN
									GROUP (
											ORDER BY TCB.TCBYR_NO_URUT ASC
											)
									FROM TRANS_CARA_BAYAR TCB
									WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN
									)
						ELSE (
								SELECT LISTAGG(TCB.TCBYR_NOSJP, ' , ') WITHIN
								GROUP (
										ORDER BY TCB.TCBYR_NO_URUT ASC
										)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN_UTAMA
								)
						END LABEL_NO_SEP
					,CASE 
						WHEN TBL_TKP.IS_CARA_BAYAR > 0
							THEN (
									CASE 
										WHEN (
												SELECT LISTAGG(RCB.RCB_TIPE_JAMINAN, ' , ') WITHIN
												GROUP (
														ORDER BY TCB.TCBYR_NO_URUT ASC
														)
												FROM TRANS_CARA_BAYAR TCB
												INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
												WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN
												) LIKE '%1%'
											THEN 1
										ELSE 0
										END
									)
						ELSE (
								CASE 
									WHEN (
											SELECT LISTAGG(RCB.RCB_TIPE_JAMINAN, ' , ') WITHIN
											GROUP (
													ORDER BY TCB.TCBYR_NO_URUT ASC
													)
											FROM TRANS_CARA_BAYAR TCB
											INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
											WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN_UTAMA
											) LIKE '%1%'
										THEN 1
									ELSE 0
									END
								)
						END IS_JKN
					,MSR.MSR_KODE AS KODE_RUANG
					,MSR.MSR_NAMA AS NAMA_RUANG
					,MKR.MKRWT_KODE AS KODE_KAMAR
					,MKR.MKRWT_NAMA AS NAMA_KAMAR
					,MBR.MBRWT_KODE AS KODE_BED
					,MBR.MBRWT_NO AS NO_BED
					,NVL(TRR.TRRWT_ISTITIP, '0') AS IS_TITIP
					,RK.RKLS_KODE AS KODE_KELAS
					,RK.RKLS_NAMA AS NAMA_KELAS
					,RKT.RKLS_KODE AS KODE_KELAS_TITIP
					,RKT.RKLS_NAMA AS NAMA_KELAS_TITIP
					,NVL(RKT.RKLS_KODE, RK.RKLS_KODE) AS KODE_MAP_KELAS
					,NVL(RKT.RKLS_NAMA, RK.RKLS_NAMA) AS NAMA_MAP_KELAS
					,CASE WHEN TBL_TKP.KODE_PEYANANAN <> '" . JNS_PLY_INAP . "'
						THEN MUI_TKP.MINS_KODE
						ELSE MUI.MINS_KODE
						END KODE_MAP_UNIT_INSTALASI
					,CASE WHEN TBL_TKP.KODE_PEYANANAN <> '" . JNS_PLY_INAP . "'
						THEN MUI_TKP.MINS_NAMA
						ELSE MUI.MINS_NAMA 
						END NAMA_MAP_UNIT_INSTALASI
					,CASE WHEN TBL_TKP.KODE_PEYANANAN <> '" . JNS_PLY_INAP . "'
						THEN NVL(MUI_TKP.MINS_STATUS_BYR, 0)
						ELSE NVL(MUI.MINS_STATUS_BYR, 0)
						END KODE_MAP_STATUS_BAYAR
					,CASE WHEN TBL_TKP.KODE_PEYANANAN <> '" . JNS_PLY_INAP . "'
						THEN NVL(MUI_TKP.MINS_BACKDATE_PLY, 0)
						ELSE NVL(MUI.MINS_BACKDATE_PLY, 0)  
						END KODE_MAP_BACKDATE_PLY
					,CASE WHEN TBL_TKP.KODE_PEYANANAN <> '" . JNS_PLY_INAP . "'
						THEN NVL(MUI_TKP.MINS_MAX_BACKDATE_PLY, 0)
						ELSE NVL(MUI.MINS_MAX_BACKDATE_PLY, 0) 
						END KODE_MIN_MAX_BACKDATE
					,CASE WHEN TBL_TKP.KODE_PEYANANAN <> '" . JNS_PLY_INAP . "'
						THEN TO_CHAR((SYSDATE - MUI_TKP.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS')
						ELSE TO_CHAR((SYSDATE - MUI.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS')
						END TGL_MIN_BACKDATE
					,CASE WHEN TBL_TKP.KODE_PEYANANAN <> '" . JNS_PLY_INAP . "'
						THEN TO_CHAR((SYSDATE + MUI_TKP.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS')
						ELSE TO_CHAR((SYSDATE + MUI.MINS_MAX_BACKDATE_PLY), 'DD-MM-YYYY HH24:MI:SS') 
						END TGL_MAX_BACKDATE
					,CASE WHEN TBL_TKP.KODE_PEYANANAN <> '" . JNS_PLY_INAP . "'
						THEN NVL(MUI_TKP.MINS_IS_EMR, '0')
						ELSE NVL(MUI.MINS_IS_EMR, '0')
						END IS_EMR
					,TO_CHAR(TBL_TKP.DTDBMR_TGL_SAMPAI, 'DD-MM-YYYY') AS TGL_SAMPAI
					,TO_CHAR(TBL_TKP.DTDBMR_TGL_SAMPAI, 'HH24:MI:SS') AS JAM_SAMPAI
					,CASE 
						WHEN TTT.TTTGH_ID IS NOT NULL
							THEN TO_CHAR(TPT.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
						WHEN TBL_TKP.KODE_PEYANANAN_UTAMA <> '01'
							AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = 10
							THEN TO_CHAR(TPU.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
						WHEN TBL_TKP.KODE_PEYANANAN_UTAMA = '01'
							AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = 10
							THEN TO_CHAR(TP.TPBYR_TGL_BAYAR, 'DD-MM-YYYY HH24:MI:SS')
						END KODE_MAP_TANGGAL_BAYAR
					,CASE 
						WHEN TTT.TTTGH_ID IS NOT NULL
							THEN 1
						WHEN TBL_TKP.KODE_PEYANANAN_UTAMA <> '01'
							AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = 10
							THEN 1
						WHEN TBL_TKP.KODE_PEYANANAN_UTAMA <> '01'
							AND TSKPU.REF_STATUS_KUNJ_KODE_BYR <> 10
							THEN 0
						WHEN TBL_TKP.KODE_PEYANANAN_UTAMA = '01'
							AND TSKPU.REF_STATUS_KUNJ_KODE_BYR = 10
							THEN 1
						WHEN TBL_TKP.KODE_PEYANANAN_UTAMA = '01'
							AND TSKPU.REF_STATUS_KUNJ_KODE_BYR <> 10
							THEN 0
						END KODE_MAP_KUNJ_BAYAR
					,RSKP.RSKPAS_NAMA AS NAMA_STATUS_KUNJ_BAYAR
					,TSKPU.REF_STATUS_KUNJ_KODE_BYR AS KODE_STATUS_KUNJ_BAYAR
					,DECODE(TSKP.REF_STATUS_KUNJ_KODE_BYR,'" . STATUS_PASIEN_BLM_BAYAR . "',0,'" . STATUS_PASIEN_UANG_MUKA . "',0,1) AS STAT_KUNJ_LUNAS
					,(
						SELECT LISTAGG(DISTINCT MDP.MDPLY_NAMA, ', ')
						FROM TRANS_DIVISI_PASIEN TDP
						JOIN MST_DIVISI_PELAYANAN MDP ON TDP.MST_DIV_PLY_MDPLY_KODE = MDP.MDPLY_KODE
						WHERE TDP.TDP_NOREG = TBL_TKP.NOREG
					) AS DIVISI_AGG
				FROM (
					SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
						,TO_CHAR(TKP.TKPAS_TGL_REG, 'YYYY-MM-DD') AS TANGGAL_REG_YMD
						,TCBBPJS.TCBYR_NOPST AS NO_PESERTA_BPJS
						,TCBBPJS.TCBYR_NOSJP AS NO_SEP_BPJS
						,TCBBPJS.TCBYR_ID AS ID_CARA_BAYAR
						,TKP.TKPAS_IS_PASIEN_PAKET_TIND AS IS_PAKET_TIND
						,NVL(TKP.MST_PKT_TIND_RS_MPTRS_KD_UBAH,TKP.MST_PAKET_TIND_RS_MPTRS_KODE) AS KODE_PAKET_TIND
						,(SELECT REF_KELAS_RKLS_KODE FROM MAP_PAKET_TIND_RS_CB WHERE MPTRCB_ID = NVL(TKP.MAP_PKT_TIND_RS_MPTRCB_ID_UBAH,TKP.MAP_PKT_TIND_RS_MPTRCB_ID)) AS KELAS_PAKET_TIND
						,TKPU.TKPAS_ID AS KODE_KUNJUNGAN_UTAMA
						,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REGISTRASI
						,TO_CHAR(TKPU.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REGISTRASI_UTAMA
						,TKP.TKPAS_NOREG AS NOREG
						,TKPU.TKPAS_NOREG AS NOREG_UTAMA
						,TKP.TKPAS_NOMR AS NORM
						,MP.MPAS_RHESUS AS MPAS_RHESUS
						,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_PEYANANAN
						,TKPU.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_PEYANANAN_UTAMA
						,TKP.MST_PEGAWAI_MPG_KODE AS KODE_DOKTER_KUNJUNGAN
						,(
							SELECT LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)
							FROM MST_PEGAWAI MPG
							WHERE MPG.MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
							) AS NAMA_DOKTER_KUNJUNGAN
						,NVL2(TMPDP.TMRPJPLY_ID, 1, 0) AS IS_DPJP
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
						,NVL(TKP.TKPAS_ISMELAHIRKAN, 0) AS IS_MELAHIRKAN
						,NVL(TKPU.TKPAS_ISMELAHIRKAN, 0) AS IS_MELAHIRKAN_UTAMA
						,TKP.MST_SMF_MSMF_KODE AS KODE_SMF
						,TKPU.MST_SMF_MSMF_KODE AS KODE_SMF_UTAMA
						,MS.MSMF_NAMA AS NAMA_SMF
						,MSU.MSMF_NAMA AS NAMA_SMF_UTAMA
						,CASE 
							WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
								THEN 1
							ELSE 0
							END IS_PELAYANAN_IRJ
						,NVL(TKP.TKPAS_RUJUK_STATUS, 0) AS KODE_STATUS_RUJUK
						,TKP.MST_UNIT_INS_MINS_KODE_PERUJUK AS KODE_UNIT_ASAL_RUJUK
						,MUIP.MINS_NAMA AS NAMA_UNIT_ASAL_RUJUK
						,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
						,MP.MPAS_NAMA_SUTRI AS NAMA_SUTRI
						,MP.MPAS_UMUR_PERKIRAAN AS UMUR_PERKIRAAN
						,TRUNC(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR)) AS UMUR_BULAN
						,CASE 
							WHEN UPPER(MP.MPAS_GENDER) = 'L'
								THEN 'Laki-Laki'
							WHEN UPPER(MP.MPAS_GENDER) = 'P'
								THEN 'Perempuan'
							ELSE 'Belum Tahu'
							END GENDER
						,UPPER(MP.MPAS_GENDER) AS JENIS_KELAMIN
						,NVL(MP.MPAS_NOTELP, '-') AS NO_TELP
						,NVL(MP.MPAS_STATUS_WNI, 0) AS KODE_STATUS_WNI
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
						,NVL(MP.MPAS_RT, '-') AS RT
						,NVL(MP.MPAS_RW, '-') AS RW
						,NVL(MP.MPAS_KODEPOS, '-') AS KODE_POS
						,INITCAP(NVL(MP.MPAS_NAMA_IBU, '-')) AS NAMA_IBU
						,INITCAP(NVL(MP.MPAS_NAMA_AYAH, '-')) AS NAMA_AYAH
						,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TANGGAL_LAHIR
						,MP.REF_GOLDAR_RGD_KODE AS KODE_GOLDAR
						,CASE 
							WHEN MP.REF_GOLDAR_RGD_KODE IS NOT NULL
								THEN RG.RGD_NAMA
							ELSE '-'
							END NAMA_GOLDAR
						,CASE 
							WHEN TRUNC(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR) / 12) <> 0
								THEN TRUNC(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR) / 12) || ' th ' || TRUNC(MOD(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR), 12)) || ' bl ' || TRUNC(SYSDATE - ADD_MONTHS(MP.MPAS_TGL_LHR, TRUNC(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR) / 12) * 12 + TRUNC(MOD(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR), 12)))) || ' hari '
							WHEN TRUNC(MOD(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR), 12)) <> 0
								THEN TRUNC(MOD(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR), 12)) || ' bl ' || TRUNC(SYSDATE - ADD_MONTHS(MP.MPAS_TGL_LHR, TRUNC(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR) / 12) * 12 + TRUNC(MOD(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR), 12)))) || ' hari '
							ELSE TRUNC(SYSDATE - ADD_MONTHS(MP.MPAS_TGL_LHR, TRUNC(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR) / 12) * 12 + TRUNC(MOD(MONTHS_BETWEEN(SYSDATE, MP.MPAS_TGL_LHR), 12)))) || ' hari '
							END UMUR_DETAIL
						,(
							SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID)
							FROM TRANS_CARA_BAYAR TCB
							WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
							) IS_CARA_BAYAR
						,TCKP.MST_PASIEN_MPAS_NORM AS KODE_CATATAN_KHUSUS
						,TCKP.TCKPAS_ALERGI AS ALERGI
						,TCKP.TCKPAS_ALERGI_OBT AS ALERGI_OBAT
						,TCKP.TCKPAS_CAT_KHUSUS AS CATATAN_KHUSUS
						,(
							SELECT MAX(TRR.TRRWT_ID)
							FROM TRANS_RUANG_RAWAT TRR
							INNER JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
							WHERE TRR.TRRWT_ISBATAL = '0'
								AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = NVL(TWP.TRANS_KUNJ_PASIEN_TKPAS_ID, TKP.TKPAS_ID)
								$where_ruang
							) AS KODE_RUANG_RAWAT
						,TKP.MST_UNIT_INSTALASI_MINS_KODE
						,TKP.REF_KELAS_RKLS_KODE
						,(
							SELECT MIN(DTDBM.DTDBMR_TGL_SAMPAI)
							FROM DET_TRANS_DIST_BERKAS_MR DTDBM
							WHERE NVL(DTDBM.DTDBMR_IS_SAMPAI, '0') = '1'
								AND DTDBM.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
							) AS DTDBMR_TGL_SAMPAI
						,NVL2(TSHRU.TSHRWT_ID, 1, 0) AS KODE_STATUS_STOP_HR
						,TO_CHAR(TSHRU.TSHRWT_TGLJAM_STOP, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_STOP_RAWAT
						,TRK.TREGKEL_ID AS KODE_TRANS_REG_KELUAR
						,TRKU.TREGKEL_ID AS KODE_TRANS_REG_KELUAR_UTAMA
						,TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_REG_KELUAR
						,NVL(TKP.TKPAS_ISDATANG, 0) AS IS_DATANG
						,(
							SELECT TO_CHAR(MIN(TKPT.TKPAS_TGL_REG), 'DD-MM-YYYY HH24:MI:SS')
							FROM TRANS_KUNJ_PASIEN TKPT
							WHERE NVL(TKPT.TKPAS_ISBATAL, '0') = '0'
								AND TKPT.TKPAS_NOREG_ASAL = TKP.TKPAS_NOREG
								AND TKPT.TKPAS_NOREG <> TKP.TKPAS_NOREG
								AND TKPT.REF_JENIS_PELAYANAN_RJPLY_KODE <> '04'
							) AS TGL_REG_RUJUK_TUJUAN
						,CASE 
							WHEN NVL(TKPA.TKPAS_RUJUK_STATUS, 0) = 1
								THEN CASE 
										WHEN (
												90 - ROUND((
														(
															CASE 
																WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "'
																	THEN NVL(TRK.TREGKEL_TGLJAM_KELUAR, SYSDATE)
																ELSE TKP.TKPAS_TGL_REG
																END
															) - TKPA.TKPAS_TGL_RUJUK
														), 0)
												) > 0
											AND (
												90 - ROUND((
														(
															CASE 
																WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "'
																	THEN NVL(TRK.TREGKEL_TGLJAM_KELUAR, SYSDATE)
																ELSE TKP.TKPAS_TGL_REG
																END
															) - TKPA.TKPAS_TGL_RUJUK
														), 0)
												) < 45
											THEN 90 - ROUND((
														(
															CASE 
																WHEN TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "'
																	THEN NVL(TRK.TREGKEL_TGLJAM_KELUAR, SYSDATE)
																ELSE TKP.TKPAS_TGL_REG
																END
															) - TKPA.TKPAS_TGL_RUJUK
														), 0)
										END
							END SISA_MASA_BERLAKU_SEP
						,NVL(TKP.TKPAS_IS_FAST_TRACK, '0') AS IS_FAST_TRACK
						,(
							SELECT MAX(TP.TPBYR_NOBAYAR)
							FROM TRANS_PEMBAYARAN TP
							WHERE NVL(TP.TPBYR_ISBATAL, '0') = '0'
								AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
								AND TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
							) AS TPBYR_NOBAYAR
						,(
							SELECT MAX(TP.TPBYR_NOBAYAR)
							FROM TRANS_PEMBAYARAN TP
							WHERE NVL(TP.TPBYR_ISBATAL, '0') = '0'
								AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
								AND TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
							) AS TPBYR_NOBAYAR_UTAMA
						,(
							SELECT MAX(TP.TPBYR_NOBAYAR)
							FROM TRANS_TRANSFER_TAGIHAN TTT
							INNER JOIN TRANS_PEMBAYARAN TP ON TP.TRANS_KUNJ_PASIEN_TKPAS_ID = TTT.TRANS_KUNJ_TKPAS_ID_TUJ
							WHERE NVL(TTT.TTTGH_ISBATAL, '0') = '0'
								AND NVL(TP.TPBYR_ISBATAL, '0') = '0'
								AND TP.TPBYR_JENIS_PEMBAYARAN = '2'
								AND TTT.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
							) AS TPBYR_NOBAYAR_TRANSFER
					FROM TRANS_KUNJ_PASIEN TKP
					LEFT JOIN TRANS_CARA_BAYAR TCBBPJS ON TCBBPJS.TCBYR_JNS_BAYAR = '".__KODE_CARA_BAYAR_JKN."' AND TCBBPJS.TCBYR_NOREG = TKP.TKPAS_NOREG
					INNER JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
					LEFT JOIN TRANS_KUNJ_PASIEN TKPA ON TKPA.TKPAS_NOREG = NVL(TKP.TKPAS_NOREG_ASAL, TKP.TKPAS_NOREG)
					LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TKP.MST_SMF_MSMF_KODE
					LEFT JOIN MST_SMF MSU ON MSU.MSMF_KODE = TKPU.MST_SMF_MSMF_KODE
					LEFT JOIN MST_UNIT_INSTALASI MUIP ON MUIP.MINS_KODE = TKP.MST_UNIT_INS_MINS_KODE_PERUJUK
					LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
					LEFT JOIN REF_KELURAHAN RKL ON RKL.RKL_KODE = MP.REF_KELURAHAN_RKL_KODE
					LEFT JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = MP.REF_KECAMATAN_RKC_KODE
					LEFT JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = MP.REF_KOTAKAB_RKO_KODE
					LEFT JOIN REF_PROPINSI RPR ON RPR.RPR_KODE = MP.REF_PROPINSI_RPR_KODE
					LEFT JOIN REF_GOLDAR RG ON RG.RGD_KODE = MP.REF_GOLDAR_RGD_KODE
					LEFT JOIN TRANS_CAT_KHUSUS_PASIEN TCKP ON TCKP.MST_PASIEN_MPAS_NORM = MP.MPAS_NORM
					LEFT JOIN TRANS_JADWAL_FAST_TRACK TJFT ON TJFT.TRANS_KUNJ_PAS_TKPAS_ID_IRJ = TKP.TKPAS_ID
						AND TJFT.TJFT_ISBATAL = '0'
					LEFT JOIN TRANS_STOP_HARI_RAWAT TSHRU ON TSHRU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
					LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					LEFT JOIN TRANS_REGISTRASI_KELUAR TRKU ON TRKU.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
					LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
					LEFT JOIN TRANS_WO_POLI TWP ON TWP.TRANS_KUNJ_TKPAS_ID_POLI = TKP.TKPAS_ID
						AND NVL(TWP.TWPOLI_ISBATAL, '0') = '0'
					WHERE TKP.TKPAS_ISBATAL = '0'
						AND TKPU.TKPAS_ISBATAL = '0'
						AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
					) TBL_TKP
				LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TKP.KODE_RUANG_RAWAT
				LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
				LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
				LEFT JOIN MST_BED_RWT MBR ON MBR.MBRWT_KODE = TRR.MST_BED_RWT_MBRWT_KODE
				LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = NVL(TRR.REF_KELAS_RKLS_KODE, TBL_TKP.REF_KELAS_RKLS_KODE)
				LEFT JOIN REF_KELAS RKT ON RKT.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = NVL(MSR.MST_UNIT_INST_MINS_KD_REF, TBL_TKP.MST_UNIT_INSTALASI_MINS_KODE)
				LEFT JOIN MST_UNIT_INSTALASI MUI_TKP ON MUI_TKP.MINS_KODE = TBL_TKP.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TRANS_KUNJ_PAS_TKPAS_ID = TBL_TKP.KODE_KUNJUNGAN
					AND NVL(TTT.TTTGH_ISBATAL, 0) = 0
				LEFT JOIN TRANS_PEMBAYARAN TP ON TP.TPBYR_NOBAYAR = TBL_TKP.TPBYR_NOBAYAR
				LEFT JOIN TRANS_PEMBAYARAN TPU ON TPU.TPBYR_NOBAYAR = TBL_TKP.TPBYR_NOBAYAR_UTAMA
				LEFT JOIN TRANS_PEMBAYARAN TPT ON TPT.TPBYR_NOBAYAR = TBL_TKP.TPBYR_NOBAYAR_TRANSFER
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TBL_TKP.NOREG
				LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TBL_TKP.NOREG_UTAMA
				LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function save_status_datang($param) {
		$response = array(
			'sukses' => true,
			'msg' => '',
			'error' => ''
		);
		$this->db->trans_begin();
		$this->db->set('tkpas_isdatang', $param['kode_status_datang']);
		$this->db->set('tkpas_jam_datang', 'SYSDATE', FALSE);
		$this->db->where('tkpas_noreg', $param['noreg']);
		$this->db->update('trans_kunj_pasien');
		if ($this->db->affected_rows() > 0) {
			if (intval($param['kode_status_datang']) === 1) {
				$this->db->set('ref_status_kunj_kode_ply', '06');
			} else {
				$this->db->set('ref_status_kunj_kode_ply', '05');
			}
			$this->db->where('tskpas_noreg', $param['noreg']);
			$this->db->update('trans_status_kunj_pasien');
			if ($this->db->affected_rows() > 0) {
				
			} else {
				$response['sukses'] = false;
				$response['error'] = 'Data status kunjungan gagal disimpan/diubah';
			}
		} else {
			$response['sukses'] = false;
			$response['error'] = 'Data kunjungan gagal disimpan/diubah';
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

	public function save_status_sampai_berkas($param) {
		$response = array(
			'sukses' => true,
			'msg' => '',
			'error' => ''
		);
		$this->db->trans_begin();
		if (intval($param['kode_status_sampai']) === 1) {
			$this->db->set('dtdbmr_tgl_sampai', "to_date('" . $param['tanggal_berkas_sampai'] . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
			$this->db->set('dtdbmr_is_sampai', '1');
		} else {
			$this->db->set('dtdbmr_tgl_sampai', NULL);
			$this->db->set('dtdbmr_is_sampai', '0');
		}
		$this->db->where('dtdbmr_noreg', $param['noreg']);
		$this->db->update('det_trans_dist_berkas_mr');
		if ($this->db->affected_rows() > 0) {
			
		} else {
			$response['sukses'] = false;
			$response['error'] = 'Data status kunjungan gagal disimpan/diubah';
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

	public function save_status_kembali_berkas($param) {
		$response = array(
			'sukses' => true,
			'msg' => '',
			'error' => ''
		);
		$this->db->trans_begin();
		if (intval($param['kode_status_kembali']) === 1) {
			$this->db->set('dtdbmr_tgl_ambil', "to_date('" . $param['tanggal_berkas_kembali'] . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
			$this->db->set('dtdbmr_is_ambil', '1');
		} else {
			$this->db->set('dtdbmr_tgl_ambil', NULL);
			$this->db->set('dtdbmr_is_ambil', '0');
		}
		$this->db->where('dtdbmr_noreg', $param['noreg']);
		$this->db->update('det_trans_dist_berkas_mr');
		if ($this->db->affected_rows() > 0) {
			
		} else {
			$response['sukses'] = false;
			$response['error'] = 'Data status kunjungan gagal disimpan/diubah';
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

	public function load_check_status_ubah_poliklinik($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		$query = $this->db->query("
             SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
                    ,TKP.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
                    ,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
                    ,TKPU.TKPAS_ID AS KODE_KUNJUNGAN_UTAMA
                    ,TKPU.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI_UTAMA
                    ,MUIU.MINS_NAMA AS NAMA_UNIT_INSTALASI_UTAMA
                    ,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
            INNER JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
            LEFT JOIN MST_UNIT_INSTALASI MUIU ON MUIU.MINS_KODE = TKPU.MST_UNIT_INSTALASI_MINS_KODE
            INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            WHERE NVL(TKP.TKPAS_ISBATAL, 0) = 0
            " . $where . "   
        ");
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return FALSE;
		}
	}

	public function load_data_divisi_list_kunjungan($param) {
		$where = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		$query = $this->db->query("
            SELECT MDP.MDPLY_KODE AS KODE
                    ,MDP.MDPLY_NAMA AS NAMA
                    ,NVL(MDP.MDPLY_ISDEFAULT, 0) AS IS_DEFAULT
            FROM MST_DIVISI_PELAYANAN MDP
            LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.MST_UNIT_INSTALASI_MINS_KODE = MDP.MST_UNIT_INS_MINS_KODE
            WHERE NVL(MDP.MDPLY_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY MDP.MDPLY_NAMA
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function save_divisi_list_kunjungan($param) {
		$this->db->set('mst_div_ply_mdply_kode', $param['kode_divisi']);
		$this->db->where('tkpas_id', $param['kode_kunjungan']);
		$this->db->update('trans_kunj_pasien');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function load_data_dokter_gcu() {
		$where = "";

		if ($this->kode_unit_gcu) {
			$where .= " AND MDUI.MST_INSTALASI_MINS_KODE = '" . getKonstantaString('kode_poliklinik_gcu') . "' ";
		}

		$query = $this->db->query("
            SELECT DISTINCT MPG.MPG_KODE AS KODE_PEGAWAI
                    ,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
                    ,MPG.MPG_NAMA
            FROM MAP_DOKTER_UNIT_INSTALASI MDUI
            INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MDUI.MST_PEGAWAI_MPG_KODE
                    AND NVL(MDUI.MDUI_ISAKTIF, 0) = 1
                    AND NVL(MPG.MPG_ISAKTIF, 0) = 1 " . $where . "
            ORDER BY MPG.MPG_NAMA
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_general_checkup($param = array()) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = " . $this->db->escape($param['kode_kunjungan']);
		}

		if (!empty($param['kode_trans_surat'])) {
			$where .= " AND TSKG.TSKGCU_ID = " . $this->db->escape($param['kode_trans_surat']);
		}

		$query = $this->db->query("
            SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
				,TKP.TKPAS_NOREG AS NOREG
				,TKP.TKPAS_NOMR AS NORM
				,UPPER(MP.MPAS_NAMA) AS NAMA_PASIEN
				,CASE 
					WHEN UPPER(MP.MPAS_GENDER) = 'L'
						THEN 'Laki-Laki'
					WHEN UPPER(MP.MPAS_GENDER) = 'P'
						THEN 'Perempuan'
					ELSE '-'
					END AS JENIS_KELAMIN
				,TRUNC(((TRUNC(SYSDATE) - TRUNC(MP.MPAS_TGL_LHR)) / 365.25), 0) AS UMUR
				,MP.REF_PEKERJAAN_RPK_KODE AS KODE_PEKERJAAN
				,RPK.RPK_NAMA AS NAMA_PEKERJAAN
				,TMPA.TPAWAL_BB AS BERAT_BADAN
				,TMPA.TPAWAL_TB AS TINGGI_BADAN
				,TMPA.TPAWAL_IMT AS IMT
				,TSKG.TSKGCU_ID AS KODE_TRANS_SURAT
				,TO_CHAR(TSKG.TSKGCU_TGL_SURAT, 'DD-MM-YYYY') AS TGL_SURAT
				,TO_CHAR(TSKG.TSKGCU_TGL_SURAT, 'HH24:MI:SS') AS JAM_SURAT
				,TSKG.REF_JNS_SRT_KET_RJSKET_KODE AS KODE_JENIS_SURAT
				,RJSKET.RJSKET_NAMA AS NAMA_JENIS_SURAT
				,TSKG.TSKGCU_KETERANGAN AS KET_SURAT
				,TSKG.MST_PEGAWAI_MPG_KODE AS KODE_DOKTER
				,MPG.MPG_NIP AS NIP_DOKTER
				,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER
				,TO_CHAR(TSKG.TSKGCU_LASTUPDATE, 'DD-MM-YYYY') AS TGL_UPDATE
				,TO_CHAR(TSKG.TSKGCU_LASTUPDATE, 'HH24:MI:SS') AS JAM_UPDATE
				,TSKG.TSKGCU_USERUPDATE AS USER_UPDATE
				,TSKG.TRANS_PELAYANAN_PAS_TPPAS_ID AS KODE_TRANS_PELAYANAN
				,TPP.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
				,MPRO.MPRO_NAMA AS NAMA_PRODUK
				,TSKG.TSKGCU_NO_SURAT AS NO_SURAT
				,TSKG.NAMA_SURAT AS NAMA_SURAT
				,TRIM(TSKG.KET_HASIL) AS HASIL_SURAT
				,CASE 
					WHEN TSKG.TSKGCU_ALAMAT_KTP IS NOT NULL
						THEN TSKG.TSKGCU_ALAMAT_KTP
					ELSE LTRIM(MP.MPAS_ALAMAT || CASE 
								WHEN MP.MPAS_RT IS NOT NULL
									THEN ' ' || 'RT' || ' ' || MP.MPAS_RT
								ELSE ''
								END || CASE 
								WHEN MP.MPAS_RW IS NOT NULL
									THEN ' ' || 'RW' || ' ' || MP.MPAS_RW
								ELSE ''
								END || CASE 
								WHEN MP.REF_KELURAHAN_RKL_KODE IS NOT NULL
									THEN ', ' || RKL.RKL_NAMA
								ELSE ''
								END || CASE 
								WHEN MP.REF_KECAMATAN_RKC_KODE IS NOT NULL
									THEN ', ' || RKC.RKC_NAMA
								ELSE ''
								END || CASE 
								WHEN MP.REF_KOTAKAB_RKO_KODE IS NOT NULL
									THEN ', ' || RKO.RKO_NAMA
								ELSE ''
								END || CASE 
								WHEN MP.REF_PROPINSI_RPR_KODE IS NOT NULL
									THEN ', ' || RPR.RPR_NAMA
								ELSE ''
								END)
					END ALAMAT_SURAT
				,MUI.MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
				,MUI.MINS_MSU_KODE AS KODE_MSU
				,TSKG.TSKGCU_JENIS_SURAT AS KODE_JENIS_SURAT
				,CASE 
					WHEN TSKG.TSKGCU_JENIS_SURAT = '1'
						THEN 'Surat Keterangan Sehat'
					WHEN TSKG.TSKGCU_JENIS_SURAT = '0'
						THEN 'Surat Keterangan Lain'
					END NAMA_JENIS_SURAT
			FROM TRANS_KUNJ_PASIEN TKP
			LEFT JOIN TRANS_MR_PEMERIKSAAN_AWAL TMPA ON TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN REF_KELURAHAN RKL ON RKL.RKL_KODE = MP.REF_KELURAHAN_RKL_KODE
			LEFT JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = MP.REF_KECAMATAN_RKC_KODE
			LEFT JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = MP.REF_KOTAKAB_RKO_KODE
			LEFT JOIN REF_PROPINSI RPR ON RPR.RPR_KODE = MP.REF_PROPINSI_RPR_KODE
			LEFT JOIN TRANS_SURAT_KETERANGAN_GCU TSKG ON TSKG.TRANS_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID
				AND NVL(TSKG.TSKGCU_IS_BATAL, 0) = 0
			LEFT JOIN REF_JENIS_SURAT_KETERANGAN RJSKET ON RJSKET.RJSKET_KODE = TSKG.REF_JNS_SRT_KET_RJSKET_KODE
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TSKG.MST_PEGAWAI_MPG_KODE
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TSKG.TRANS_PELAYANAN_PAS_TPPAS_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
			LEFT JOIN REF_PEKERJAAN RPK ON RPK.RPK_KODE = MP.REF_PEKERJAAN_RPK_KODE
			LEFT JOIN (
                    SELECT TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,MAX(TRR.TRRWT_ID) AS TRRWT_ID
                    FROM TRANS_RUANG_RAWAT TRR
                    WHERE NVL(TRR.TRRWT_ISBATAL, '0') = '0'
                    GROUP BY TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TBL_TRR ON TBL_TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TRR.TRRWT_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = (
                            CASE 
                                    WHEN TRR.TRRWT_ID IS NOT NULL
                                            THEN MR.MST_UNIT_INST_MINS_KD_REF
                                    ELSE TKP.MST_UNIT_INSTALASI_MINS_KODE
                                    END
                            )
			WHERE NVL(TKP.TKPAS_ISBATAL, 0) = 0
				--AND NVL(TSKG.TSKGCU_IS_BATAL, 0) = 0 
				" . $where . "
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_tindakan_general_checkup($param = array()) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
            SELECT DISTINCT (TPP.TPPAS_ID) AS KODE_TRANSAKSI
                    ,MP.MPRO_NAMA AS NAMA_PRODUK
            FROM TRANS_PELAYANAN_PASIEN TPP
            JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
            JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
            WHERE NVL(TPP.TPPAS_STATUS_BATAL, 0) = 0
            " . $where . "
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function save_general_checkup($data) {
		$no_urut = $this->load_no_urut_general_checkup($data);
		$this->db->set('tskgcu_tgl_surat', "to_date('" . $data['tanggalGCU'] . ' ' . $data['jamGCU'] . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
		//$this->db->set('tskgcu_keterangan', NULL);
		$this->db->set('mst_pegawai_mpg_kode', $data['dokterGCU']);
		$this->db->set('tskgcu_lastupdate', "SYSDATE", FALSE);
		$this->db->set('tskgcu_userupdate', $this->session->userdata('userid'));
		$this->db->set('trans_pelayanan_pas_tppas_id', $data['kodeTindakanGCU']);
		$this->db->set('tskgcu_no_surat', (!empty($data['idGCU']) ? $data['noSuratGCU'] : $no_urut->NO_URUT . '/' . date('d/m/Y') . '/SKK/'.MRS_NICK_NAME));
		$this->db->set('nama_surat', $data['jenisSuratGCU']);
		$this->db->set('ket_hasil', $data['keteranganGCU']);
		$this->db->set('tskgcu_alamat_ktp', str_replace("'", "''", $data['alamatGCU']));
		$this->db->set('tskgcu_jenis_surat', $data['kodeJenisSurat'] ?? '1');
		if (!empty($data['idGCU'])) {
			$this->db->where('tskgcu_id', $data['idGCU']);
			$this->db->update('trans_surat_keterangan_gcu');
		} else {
			$this->db->set('tskgcu_insertdate', "SYSDATE", FALSE);
			$this->db->set('tskgcu_userinsert', $this->session->userdata('userid'));
			$this->db->set('tskgcu_id', 'SC_TRANS_SURAT_KETERANGAN_GCU.nextval', FALSE);
			$this->db->set('trans_kunj_pas_tkpas_id', $data['idKunjunganGCU']);
			$this->db->set('tskgcu_noreg', $data['noregGCU']);
			$this->db->set('tskgcu_nomr', $data['normGCU']);
			$this->db->insert('trans_surat_keterangan_gcu');
		}

		if(!empty($data['isPemeriksaanAwal'])){
			$getPemeriksaanAwal = $this->get_by("TRANS_MR_PEMERIKSAAN_AWAL", "TRANS_KUNJ_PASIEN_TKPAS_ID = $data[idKunjunganGCU]", true);
			$this->db->set('tpawal_bb', $data['input_berat_badan_pa']);
			$this->db->set('tpawal_tb', $data['input_tinggi_badan_pa']);

			$this->db->set('tpawal_lastupdate', 'SYSDATE', FALSE);
			$this->db->set('tpawal_userupdate', $this->session->userdata('userid'));
			if ($getPemeriksaanAwal) {
				$this->db->where('trans_kunj_pasien_tkpas_id', $data['idKunjunganGCU'], true);
				$this->db->update('trans_mr_pemeriksaan_awal');
			} else {
				$this->db->set('tpawal_id', 'SC_TRANS_PEMERIKSAAN_AWAL.nextval', false);
				$this->db->set('tpawal_noreg', $data['noregGCU'], true);
				$this->db->set('tpawal_nomr', $data['normGCU'], true);
				$this->db->set('trans_kunj_pasien_tkpas_id', $data['idKunjunganGCU'], true);
				$this->db->set('tpawal_insertdate', 'SYSDATE', FALSE);
				$this->db->set('tpawal_userinsert', $this->session->userdata('userid'));
				$this->db->insert('trans_mr_pemeriksaan_awal');
			}
		}

		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function load_no_urut_general_checkup($param = array()) {
		// $query = $this->db->query("
		// 	SELECT LPAD((COUNT(TSKGCU_ID) + 1), 2, 0) AS NO_URUT
		// 	FROM TRANS_SURAT_KETERANGAN_GCU TSKG
		// 	WHERE TRUNC(TSKGCU_TGL_SURAT) = TRUNC(SYSDATE)
        // ");
        $query = $this->db->query("
			SELECT LPAD((COUNT(TSKGCU_ID) + 1), 3, 0) AS NO_URUT
			FROM TRANS_SURAT_KETERANGAN_GCU TSKG
			WHERE TO_CHAR(TSKGCU_TGL_SURAT,'DD-MM-YYYY') = '".$param['tanggalGCU']."'");

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function loadMstUnitInstalasiLevel($param = array()) {
		$where = "";

		$query = $this->db->query("
			SELECT MUI.MINS_KODE AS KODE
				,MUI.MINS_NAMA AS NAMA
				,MUI.MINS_LABEL AS LABEL
			FROM (
				SELECT DISTINCT MUI.MINS_KODE
				FROM MST_UNIT_INSTALASI MUI CONNECT BY PRIOR MUI.MINS_KODE = MUI.MINS_PARENT
				ORDER SIBLINGS BY MUI.MINS_KODE
				) TBL_MUI
			INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TBL_MUI.MINS_KODE
				AND MUI.MINS_ISAKTIF = '1'
				AND MUI.MINS_LEVEL = '3'
			" . $where . "	
			ORDER BY TBL_MUI.MINS_KODE ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadRefKunjunganUlang($param = array()) {
		$where = "";

		if (!empty($param['kode'])) {
			$where .= " AND RKKB.RKKBER_KODE = '" . $param['kode'] . "' ";
		}
		if (!empty($param['kode_unit_instalasi'])) {
			$where .= " AND (RKKB.MST_INSTALASI_MINS_KODE IS NULL OR SUBSTR(RKKB.MST_INSTALASI_MINS_KODE, 1, 2) = '" . $param['kode_unit_instalasi'] . "' OR SUBSTR(RKKB.MST_INSTALASI_MINS_KODE, 1, 4) = '" . $param['kode_unit_instalasi'] . "' OR RKKB.MST_INSTALASI_MINS_KODE = '" . $param['kode_unit_instalasi'] . "') ";
		}

		$query = $this->db->query("
			SELECT RKKB.RKKBER_KODE AS KODE
				,RKKB.RKKBER_NAMA AS NAMA
				,RKKB.RKKBER_ISI_PESAN AS PESAN
				,NVL(RKKB.RKKBER_ISAKTIF, '0') AS IS_AKTIF
				,RKKB.RKKBER_GRUP AS KODE_GROUP
				,RKKB.MST_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
				,NVL(RKKB.RKKBER_IS_TRACER, '0') AS IS_TRACER
			FROM REF_KODE_KUNJ_BERULANG RKKB
			WHERE NVL(RKKB.RKKBER_ISAKTIF, '0') = '1'
				AND NVL(RKKB.RKKBER_IS_INPUT_KUNJ_BERULANG, '0') = '1'
				AND SUBSTR(RKKB.MST_INSTALASI_MINS_KODE, 1, 2) != '02'
				$where
			ORDER BY RKKB.RKKBER_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadRefAlasan($param = array()) {
		$where = "";

		if (!empty($param['nama'])) {
			$where .= " AND LOWER(RA.RALS_NAMA) LIKE '%" . strtolower($param['nama']) . "%' ";
		}

		$query = $this->db->query("
			SELECT RA.RALS_KODE AS KODE
				,RA.RALS_NAMA AS NAMA
				,NVL(RA.RALS_ISAKTIF, '0') AS IS_AKTIF
			FROM REF_ALASAN RA
			WHERE (
					RA.RALS_RJTRANS_KODE = '02'
					OR RA.RALS_RJTRANS_KODE IS NULL
					)
				AND NVL(RA.RALS_ISAKTIF, '0') = '1'
				" . $where . "
			ORDER BY RALS_NAMA
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataReminder($param = array()) {
		$where = "";

		if (!empty($param['norm'])) {
			$where .= " AND TKP.TKPAS_NOMR = '" . $param['norm'] . "' ";
		}
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
			SELECT TBL_TRKB.*
				,MUI.MINS_KODE AS KODE_UNIT_INSTALASI
				,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
			FROM (
				SELECT TRKB.TRKBER_ID AS KODE_TRANS_REMINDER
					,NVL(TKP.TKPAS_ID, TRKB.TRANS_KUNJ_TKPAS_ID) AS KODE_KUNJUNGAN
					,NVL(TKP.TKPAS_NOREG, TRKB.TRKBER_NOREG) AS NOREG
					,NVL(TKP.TKPAS_NOMR, TRKB.TRKBER_NOMR) AS NORM
					,REPLACE(MP.MPAS_NOTELP, '+62', '0') AS NO_HP
					,CASE WHEN TRKB.TRKBER_HARI IS NOT NULL AND TRKB.TRKBER_HARI <> 0
						THEN TRKB.TRKBER_HARI
						ELSE 1
						END HARI
					,TO_CHAR(TRKB.TRKBER_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
					,TRKB.TRKBER_USERUPDATE AS USER_UPDATE
					,TRKB.TRKBER_TMKBER_ID AS KODE_TRANS_ULANG
					,TRIM(RT.RTTL_NAMA || ' ' || UPPER(MP.MPAS_NAMA)) AS NAMA_PASIEN
					,TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_PELAYANAN
					,RJP.RJPLY_NAMA AS NAMA_PELAYANAN
					,(
						SELECT MAX(TRR.TRRWT_ID)
						FROM TRANS_RUANG_RAWAT TRR
						WHERE NVL(TRR.TRRWT_ISBATAL, '0') = '0'
							AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						) AS TRRWT_ID
					,TKP.MST_UNIT_INSTALASI_MINS_KODE AS MINS_KODE
					,CASE 
						WHEN (
								row_number() OVER (
									ORDER BY TRKB.TRKBER_ID DESC
										,TKP.TKPAS_ID DESC
									)
								) = 1
							THEN 1
						ELSE 0
						END ON_GOING
					,TMPDP.MST_PEG_MPG_KODE AS KODE_PEGAWAI_DPJP	
				FROM TRANS_KUNJ_PASIEN TKP
				LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN TRANS_REMINDER_KUNJ_BERULANG TRKB ON TRKB.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
				LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
				LEFT JOIN REF_TITLE RT ON RT.RTTL_KODE = MP.REF_TITLE_RTTL_KODE
				LEFT JOIN REF_JENIS_PELAYANAN RJP ON RJP.RJPLY_KODE = TKP.REF_JENIS_PELAYANAN_RJPLY_KODE
				WHERE NVL(TKP.TKPAS_ISBATAL, '0') = '0'
					AND (
						TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
						OR TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "'
						)
					$where
				) TBL_TRKB
			LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TRKB.TRRWT_ID
			LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = NVL(MSR.MST_UNIT_INST_MINS_KD_REF, TBL_TRKB.MINS_KODE)
			WHERE TBL_TRKB.ON_GOING = 1
			ORDER BY TBL_TRKB.KODE_TRANS_REMINDER ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadDataKunjUlang($param = array()) {
		$clause = array();
		$where = "";

		if (!empty($param['norm'])) {
			$clause[] = " TMKB.TMKBER_NOMR = '" . $param['norm'] . "' ";
		}
		if (!empty($param['tgl_rencana'])) {
			$clause[] = " TO_CHAR(TMKB.TMKBER_TGL_RENC_KUNJ, 'DD-MM-YYYY') = '" . $param['tgl_rencana'] . "' ";
		}
		if (isset($param['is_batal'])) {
			$clause[] = " NVL(TMKB.TMKBER_IS_BATAL, 0) = '" . $param['is_batal'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
            SELECT TMKB.TMKBER_ID AS KODE_TRANS_KUNJ_ULANG
				,TMKB.TR_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
				,TMKB.TMKBER_NOREG AS NOREG
				,TMKB.TMKBER_NOMR AS NORM
				,TO_CHAR(TMKB.TMKBER_TGL_RENC_KUNJ, 'DD-MM-YYYY') AS TGL_RENCANA_KUNJUNGAN
				,TO_CHAR(TMKB.TMKBER_TGL_RENC_KUNJ, 'HH24:MI') AS JAM_RENCANA_KUNJUNGAN
				,TMKB.TMKBER_KET_RENC_KUNJ AS KET_RENCANA_KUNJUNGAN
				,TMKB.TMKBER_RCTKU_KODE AS KODE_RENCANA_TINDAKAN
				,TMKB.TMKBER_KET_RENCANA_TIND AS RENCANA_TINDAKAN
				,TMKB.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
				,TMKB.MST_UNIT_INST_MINS_KODE AS KODE_UNIT_INSTALASI
				,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
				,TO_CHAR(TMKB.TMKBER_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_UPDATE
				,TMKB.TMKBER_USERUPDATE AS USER_UPDATE
				,NVL(TMKB.TMKBER_IS_BATAL, 0) AS IS_BATAL
				,NVL(TMKB.TMKBER_IS_BATAL, 0) AS IS_BATAL_DATABASE
				,TMKB.REF_ALASAN_RALS_KODE AS KODE_ALASAN_BATAL
				,RA.RALS_NAMA AS NAMA_ALASAN_BATAL
				,TMKB.TMKBER_KET_BATAL AS KET_BATAL
				,TO_CHAR(TMKB.TMKBER_INSERTDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_INSERT
				,TMKB.TMKBER_USERINSERT AS USER_INSERT
				,TO_CHAR(TMKB.TMKBER_BATALDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_BATAL
				,TMKB.TMKBER_USERBATAL AS USER_BATAL
				,TMKB.REF_KODE_KUNJ_BER_RKKBER_KODE AS KODE_REF_KUNJ_ULANG
				,RKKB.RKKBER_NAMA AS NAMA_REF_KUNJ_ULANG
				,RKKB.RKKBER_ISI_PESAN AS PESAN_REF_KUNJ_ULANG
				,TLDTG.TLDMSGW_ID AS KODE_TRANS_LOG
				,TLDTG.TLDMSGW_ID_GATEWAY AS ID_GATEWAY
				,TMKB.TMKBER_KUNJ_KE AS NO_URUT_KUNJUNGAN
				,CASE 
					WHEN NVL(TMKB.TMKBER_IS_BATAL, 0) = 1
						THEN TMKB.TMKBER_USERBATAL
					ELSE NVL(TMKB.TMKBER_USERUPDATE, TMKB.TMKBER_USERINSERT)
					END USER_ID
				,'0' AS IS_UBAH
				,TRKB.TRKBER_ID AS KODE_TRANS_REMINDER
				,CASE WHEN TRUNC(SYSDATE) > TRUNC(TMKB.TMKBER_TGL_RENC_KUNJ) OR NVL(TMKB.TMKBER_IS_BATAL, 0) = 1 
					THEN 1
					ELSE 0
					END IS_DISABLE
				,NVL(RKKB.RKKBER_IS_TRACER, '0') AS IS_TRACER	
				,TCD.TCDOK_ID AS KODE_TRANS_CETAK	
			FROM TRANS_MR_KUNJ_BERULANG TMKB
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMKB.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TMKB.MST_UNIT_INST_MINS_KODE
			LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TMKB.REF_ALASAN_RALS_KODE
			LEFT JOIN REF_KODE_KUNJ_BERULANG RKKB ON RKKB.RKKBER_KODE = TMKB.REF_KODE_KUNJ_BER_RKKBER_KODE
			LEFT JOIN TRANS_LOG_DATA_TO_GATEWAY TLDTG ON TLDTG.TR_MR_KUNJ_TMKBER_ID = TMKB.TMKBER_ID
		
			LEFT JOIN TRANS_REMINDER_KUNJ_BERULANG TRKB ON TRKB.TRKBER_TMKBER_ID = TMKB.TMKBER_ID
			LEFT JOIN TRANS_CETAK_DOK TCD ON TCD.TCDOK_ID = TMKB.TRANS_CETAK_DOK_TCDOK_ID
				AND NVL(TCD.TCDOK_IS_BATAL_TRACER, '0') = '0'
				$where
			ORDER BY TMKB.TMKBER_KUNJ_KE DESC, TMKBER_TGL_RENC_KUNJ DESC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadServerGateway($param = array()) {
		$query = $this->db->query("
			SELECT SSG.SSMSGW_IP
				,SSG.SSMSGW_DBNAME
				,SSG.SSMSGW_USERNAME
				,SSG.SSMSGW_PASS
			FROM SET_SMS_GATEWAY SSG
			WHERE SSMSGW_ISAKTIF = '1'
				AND SSMSGW_DBNAME = '" . SMSGW_VAR_NAME . "'
        ");

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function connectServerGateway($param = array()) {
		// $db_mysql['mysql']['hostname'] = "{$param->SSMSGW_IP}";
		// $db_mysql['mysql']['username'] = "{$param->SSMSGW_USERNAME}";
		// $db_mysql['mysql']['password'] = "{$param->SSMSGW_PASS }";
		// $db_mysql['mysql']['database'] = "{$param->SSMSGW_DBNAME }";
		// $db_mysql['mysql']['dbdriver'] = 'mysql';
		// $db_mysql['mysql']['dbprefix'] = '';
		// $db_mysql['mysql']['pconnect'] = TRUE;
		// $db_mysql['mysql']['db_debug'] = TRUE;
		// $db_mysql['mysql']['cache_on'] = FALSE;
		// $db_mysql['mysql']['cachedir'] = '';
		// $db_mysql['mysql']['char_set'] = 'utf8';
		// $db_mysql['mysql']['dbcollat'] = 'utf8_general_ci';
		// $db_mysql['mysql']['swap_pre'] = '';
		// $db_mysql['mysql']['autoinit'] = TRUE;
		// $db_mysql['mysql']['stricton'] = FALSE;
		// $mysql = $this->load->database($db_mysql['mysql'], TRUE);
		$mysql = null;
		return $mysql;
	}

	public function getKuotaKunjunganUlangByRefGroup($param = array()) {
		$query = $this->db->query("
			SELECT COUNT(TMKB.TMKBER_ID) KUOTA_TERISI
			FROM TRANS_MR_KUNJ_BERULANG TMKB
			LEFT JOIN REF_KODE_KUNJ_BERULANG RKKB ON RKKB.RKKBER_KODE = TMKB.REF_KODE_KUNJ_BER_RKKBER_KODE
			WHERE NVL(TMKB.TMKBER_IS_BATAL, 0) = 0
				AND RKKB.RKKBER_GRUP = '" . $param['kode_group'] . "'
				AND TRUNC(TMKB.TMKBER_TGL_RENC_KUNJ) = TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY')
		");

		if ($query->num_rows() > 0) {
			return $query->row()->KUOTA_TERISI;
		} else {
			return 0;
		}
	}

	public function getKuotaKunjunganUlangByRef($param = array()) {
		$query = $this->db->query("
			SELECT COUNT(TMKB.TMKBER_ID) KUOTA_TERISI
			FROM TRANS_MR_KUNJ_BERULANG TMKB
			WHERE NVL(TMKB.TMKBER_IS_BATAL, 0) = 0
				AND TMKB.REF_KODE_KUNJ_BER_RKKBER_KODE = '" . $param['kode_ref'] . "'
				AND TRUNC(TMKB.TMKBER_TGL_RENC_KUNJ) = TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY')
		");

		if ($query->num_rows() > 0) {
			return $query->row()->KUOTA_TERISI;
		} else {
			return 0;
		}
	}

	public function saveKunjunganUlang($param = array()) {
		$response = array(
			'connection' => FALSE,
			'sukses' => FALSE,
			'msg' => array()
		);
		$this->load->model('emr/emr_model');
		$data = $param['data'];
		// $mysql = $this->load->database('dbgateway', TRUE);
		$data_detail = $param['data_detail'];
		$db_kunjungan = $this->emr_model->loadResumeMedis(array('kode_kunjungan' => $data['input_kode_trans_kunjungan']))->row();

		$this->db->trans_begin();
		if ($db_kunjungan) {
			$response['connection'] = TRUE;
			if (!empty($data_detail)) {
				foreach ($data_detail as $value) {
					if (!empty($value['IS_UBAH'])) {
						$pesan = 'Kepada Yth. ' . $db_kunjungan->NAMA_PASIEN;
						$pesan .= ' ' . $value['KET_RENCANA_KUNJUNGAN'];
						$pesan .= ' pada tanggal ' . $value['TGL_RENCANA_KUNJUNGAN'] . ', jam ' . $value['JAM_RENCANA_KUNJUNGAN'];
						$pesan .= ' di poliklinik ' . $value['NAMA_UNIT_INSTALASI'];
						$pesan .= !empty($value['NAMA_PEGAWAI']) ? ' dengan ' . $value['NAMA_PEGAWAI'] : '';
						$pesan .= ' ' . RS_NAMA;

						/*if (ENVIRONMENT === 'production') {
							$send_notifikasi = send_via_wa($data['input_no_hp_kunj_ulang'], $pesan);
						}else{
							$send_notifikasi = send_via_wa(MPAS_NOTELP, $pesan);
						}*/

						$is_tracer = $this->dbIsJenisKunjunganCetakTracer($value['KODE_REF_KUNJ_ULANG']);
						$kode_trans_kunjungan_ulang = !empty($value['KODE_TRANS_KUNJ_ULANG']) ? $value['KODE_TRANS_KUNJ_ULANG'] : $this->ora_get_sequence('SC_TRANS_MR_KUNJ_BERULANG');
						if(!empty($value['KODE_TRANS_CETAK']) && empty($is_tracer)){
							$this->db->set('tcdok_is_batal_tracer', '1');
							$this->db->where("tcdok_id", $value['KODE_TRANS_CETAK']);
							$this->db->update('trans_cetak_dok');
						}else if(!empty($is_tracer)){
							$this->db->set('tcdok_lastupdate', "SYSDATE", FALSE);
							$this->db->set('tcdok_userupdate', $this->session->userdata('userid'));
							$this->db->set('tcdok_tgl_cetak', "TO_DATE('" . $value['TGL_RENCANA_KUNJUNGAN'] . ' ' . $value['JAM_RENCANA_KUNJUNGAN'] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
							$this->db->set('tcdok_ip_comp_peminta', $_SERVER['REMOTE_ADDR']);
							if(!empty($value['KODE_TRANS_CETAK'])){
								$this->db->where('tcdok_id', $value['KODE_TRANS_CETAK']);
								$this->db->update('trans_cetak_dok');
							}else{
								$value['KODE_TRANS_CETAK'] = $this->ora_get_sequence('SC_TRANS_CETAK_DOK');
								$this->db->set('tcdok_id', $value['KODE_TRANS_CETAK']);
								$this->db->set('tcdok_rcdok_kode', getKonstantaString('cetak_tracer_kemo'));
								$this->db->set('tcdok_tkpas_id', $db_kunjungan->KODE_TRANS_KUNJUNGAN);
								$this->db->set('tcdok_noreg', $db_kunjungan->NOREG);
								$this->db->set('tcdok_mr', $db_kunjungan->NORM);
								$this->db->set('tcdok_cetak_ke', '1');
								$this->db->set('tcdok_noresep', '');
								$this->db->set('tcdok_nofaktur', '');
								$this->db->set('tcdok_is_sukses', '0');
								$this->db->set('tcdok_isi_cetak', '');
								$this->db->set('ref_printer_rprint_kode', '');
								$this->db->set('tcdok_jml_cetak', 1);
								$this->db->set('tcdok_is_batal_tracer', '0');
								$this->db->insert('trans_cetak_dok');
							}
						}

						$this->db->set('tmkber_tgl_renc_kunj', "TO_DATE('" . $value['TGL_RENCANA_KUNJUNGAN'] . ' ' . $value['JAM_RENCANA_KUNJUNGAN'] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
						$this->db->set('tmkber_ket_renc_kunj', $value['KET_RENCANA_KUNJUNGAN']);
						$this->db->set('mst_pegawai_mpg_kode', $value['KODE_PEGAWAI']);
						$this->db->set('tmkber_lastupdate', 'SYSDATE', FALSE);
						$this->db->set('tmkber_userupdate', $this->session->userdata('userid'));
						$this->db->set('tmkber_is_batal', $value['IS_BATAL']);
						$this->db->set('ref_kode_kunj_ber_rkkber_kode', $value['KODE_REF_KUNJ_ULANG']);
						$this->db->set('tmkber_kunj_ke', $value['NO_URUT_KUNJUNGAN']);
						$this->db->set('tmkber_rctku_kode', $value['KODE_RENCANA_TINDAKAN']);
						$this->db->set('tmkber_ket_rencana_tind', $value['RENCANA_TINDAKAN']);
						$this->db->set('trans_cetak_dok_tcdok_id', $value['KODE_TRANS_CETAK']);
						if (!empty($value['IS_BATAL'])) {
							$this->db->set('ref_alasan_rals_kode', $value['KODE_ALASAN_BATAL']);
							$this->db->set('tmkber_ket_batal', $value['KET_BATAL']);
							$this->db->set('tmkber_bataldate', 'SYSDATE', FALSE);
							$this->db->set('tmkber_userbatal', $this->session->userdata('userid'));
						}
						if (!empty($value['KODE_TRANS_KUNJ_ULANG'])) {
							$this->db->where('tmkber_id', $value['KODE_TRANS_KUNJ_ULANG']);
							$this->db->update('trans_mr_kunj_berulang');
						} else {
							$this->db->set('tmkber_id', $kode_trans_kunjungan_ulang);
							$this->db->set('tr_kunj_pasien_tkpas_id', $db_kunjungan->KODE_TRANS_KUNJUNGAN);
							$this->db->set('tmkber_noreg', $db_kunjungan->NOREG);
							$this->db->set('tmkber_nomr', $db_kunjungan->NORM);
							$this->db->set('mst_unit_inst_mins_kode', $value['KODE_UNIT_INSTALASI']);
							$this->db->set('tr_opclose_shift_ttockrs_id', NULL);
							$this->db->set('tmkber_insertdate', 'SYSDATE', FALSE);
							$this->db->set('tmkber_userinsert', $this->session->userdata('userid'));
							$this->db->insert('trans_mr_kunj_berulang');
						}

						$this->db->set('trkber_nohp', $data['input_no_hp_kunj_ulang']);
						$this->db->set('trkber_hari', $data['input_waktu_kunj_ulang']);
						$this->db->set('trkber_lastupdate', 'SYSDATE', FALSE);
						$this->db->set('trkber_userupdate', $this->session->userdata('userid'));
						if (!empty($value['KODE_TRANS_REMINDER'])) {
							$this->db->where('trkber_id', $value['KODE_TRANS_REMINDER']);
							$this->db->where('trkber_nomr', $db_kunjungan->NORM);
							$this->db->update('trans_reminder_kunj_berulang');
						} else {
							$this->db->set('trans_kunj_tkpas_id', $db_kunjungan->KODE_TRANS_KUNJUNGAN);
							$this->db->set('trkber_noreg', $db_kunjungan->NOREG);
							$this->db->set('trkber_nomr', $db_kunjungan->NORM);
							$this->db->set('trkber_id', $this->ora_get_sequence('SC_TRANS_REMINDER_KUNJUNGAN'));
							$this->db->set('trkber_tmkber_id', $kode_trans_kunjungan_ulang);
							$this->db->insert('trans_reminder_kunj_berulang');
						}

						$this->db->set('tldmsgw_tgl', "TO_DATE('" . $value['TGL_RENCANA_KUNJUNGAN'] . ' ' . $value['JAM_RENCANA_KUNJUNGAN'] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
						$this->db->set('tldmsgw_isi', str_replace(array("'", '"'), "", $pesan));
						$this->db->set('tldmsgw_nohp', $data['input_no_hp_kunj_ulang']);
						$this->db->set('tldmsgw_is_sukses', '1');
						$this->db->set('tldmsgw_lastupdate', 'SYSDATE', FALSE);
						$this->db->set('tldmsgw_userupdate', $this->session->userdata('userid'));
						$this->db->set('trans_kunj_pas_tkpas_id', $db_kunjungan->KODE_TRANS_KUNJUNGAN);
						if (!empty($value['KODE_TRANS_KUNJ_ULANG'])) {
							$this->db->where('tr_mr_kunj_tmkber_id', $value['KODE_TRANS_KUNJ_ULANG']);
							$this->db->update('trans_log_data_to_gateway');
						} else {
							$this->db->set('tldmsgw_id', $this->ora_get_sequence('SC_TRANS_LOG_DATA_TO_GATEWAY'));
							$this->db->set('tr_mr_kunj_tmkber_id', $kode_trans_kunjungan_ulang);
							$this->db->insert('trans_log_data_to_gateway');
						}

						/*if ($value['KODE_REF_KUNJ_ULANG'] === RKKBER_KODE_KTRL_LANJUTAN) {
							$db_reservasi = $this->emr_model->loadResumeReservasi(array('kode_kunjungan_awal' => $db_kunjungan->KODE_TRANS_KUNJUNGAN, 'tgl' => $value['TGL_RENCANA_KUNJUNGAN']));
							$db_no_reservasi = $this->emr_model->getKodeTransRsv(array('tgl' => date('d-m-Y')))->row();
							$db_jadwal_dokter = $this->emr_model->loadJadwalDokter(array('kode_kunjungan' => $db_kunjungan->KODE_TRANS_KUNJUNGAN, 'kode_pegawai' => $value['KODE_PEGAWAI'], 'kode_unit' => $value['KODE_UNIT_INSTALASI'], 'tgl' => $value['TGL_RENCANA_KUNJUNGAN']));
							$db_berlaku_rujukan = $this->emr_model->getMasaBerlakuRujukan(array('kode_kunjungan' => $db_kunjungan->KODE_TRANS_KUNJUNGAN, 'tanggal' => $value['TGL_RENCANA_KUNJUNGAN']))->row();

							if ($db_jadwal_dokter === FALSE) {
								$response['msg'][] = 'Dokter tidak mempunyai jadwal poliklinik pada tanggal ' . $value['TGL_RENCANA_KUNJUNGAN'] . '.<br>';
							} else if ($db_kunjungan->IS_BRIDGING_SEP == '1' && $db_berlaku_rujukan->IS_AKTIF_RUJUK == '0') {
								$response['msg'][] = 'Masa berlaku surat rujukan pada tanggal ' . $db_berlaku_rujukan->TGL_RUJUK . ' telah habis, silahkan dibuatkan Surat Rujuk Balik.<br>';
							} else {
								$db_jadwal_dokter = $db_jadwal_dokter->row();
								if (empty($db_jadwal_dokter->KUOTA_SISA)) {
									$response['msg'][] = 'Kuota Dokter sudah habis pada tanggal ' . $value['TGL_RENCANA_KUNJUNGAN'] . '.<br>';
								} else {
									$this->db->set('trsv_tanggal', "TO_DATE('" . date('d-m-Y') . ' ' . $db_jadwal_dokter->JAM_AWAL . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
									$this->db->set('trsv_is_pasien_baru', '0');
									$this->db->set('trsv_nomr', $db_kunjungan->NORM);
									$this->db->set('trsv_nama', $db_kunjungan->NAMA_PASIEN);
									$this->db->set('trsv_tempat_lahir', $db_kunjungan->TMP_LAHIR);
									$this->db->set('trsv_tgl_lahir', "TO_DATE('" . $db_kunjungan->TGL_LAHIR . ' 00:00:00' . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
									$this->db->set('trsv_jk', $db_kunjungan->GENDER);
									$this->db->set('trsv_notelp', $db_kunjungan->NO_TELP);
									$this->db->set('ref_cr_reservasi_rcr_kode', RCR_KODE_INTERNAL);
									$this->db->set('ref_jenis_pelayanan_rjply_kode', JNS_PLY_JALAN);
									$this->db->set('mst_smf_msmf_kode', $db_kunjungan->KODE_SMF_PEGAWAI_DKT);
									$this->db->set('mst_unit_instalasi_mins_kode', $db_jadwal_dokter->KODE_UNIT);
									$this->db->set('ref_kelas_rkls_kode', $db_kunjungan->KODE_KELAS_PST);
									$this->db->set('trsv_tgl_rencana', "TO_DATE('" . $value['TGL_RENCANA_KUNJUNGAN'] . ' ' . $db_jadwal_dokter->JAM_AWAL . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
									$this->db->set('trsv_tgl_batas_konfirmasi', "TO_DATE('" . $value['TGL_RENCANA_KUNJUNGAN'] . ' ' . $db_jadwal_dokter->JAM_AWAL . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
									$this->db->set('mst_pegawai_mpg_kode', $db_jadwal_dokter->KODE_PEGAWAI);
									$this->db->set('trsv_urutan_reservasi', $db_no_reservasi->NO_URUT_RESERVASI);
									$this->db->set('trsv_urutan_lvl_cito', '0');
									$this->db->set('trsv_pic', $db_kunjungan->NAMA_PASIEN);
									$this->db->set('trsv_notelp_pic', $db_kunjungan->NO_TELP);
									$this->db->set('trsv_ket_reservasi', 'RESERVASI KUNJUNGAN BERULANG');
									$this->db->set('trsv_isbatal', $value['IS_BATAL']);
									$this->db->set('trsv_lastupdate', 'SYSDATE', FALSE);
									$this->db->set('trsv_userupdate', $this->session->userdata('userid'));
									$this->db->set('trsv_alamat', $db_kunjungan->ALAMAT_PASIEN_LENGKAP);
									$this->db->set('trsv_is_verif', '0');
									$this->db->set('ref_cara_bayar_rcb_kode', $db_kunjungan->KODE_CARA_BAYAR);
									if ($db_kunjungan->KODE_JENIS_PELAYANAN == JNS_PLY_INAP && $db_kunjungan->IS_BRIDGING_SEP == '1') {
										$this->db->set('trsv_nosurat', $db_kunjungan->NO_SJP);
									} else if ($db_kunjungan->KODE_JENIS_PELAYANAN == JNS_PLY_JALAN) {
										$this->db->set('trsv_nosurat', $db_kunjungan->NO_SURAT_RUJUKAN);
									}
									$this->db->set('trsv_nopst', $db_kunjungan->NO_PST);
									$this->db->set('trsv_genderpst', $db_kunjungan->GENDER_PST);
									$this->db->set('trsv_namapst', $db_kunjungan->NAMA_PST);
									$this->db->set('trsv_tgl_lahir_pst', $db_kunjungan->TGL_LAHIR_PST);
									$this->db->set('trsv_is_tambahan_kuota', '0');
									if ($db_kunjungan->KODE_JENIS_PELAYANAN == JNS_PLY_INAP) {
										$this->db->set('trsv_tgl_rujuk', "TO_DATE('" . $db_kunjungan->TGL_AWAL_CARA_BAYAR . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
										$this->db->set('mst_ppkrs_mppkrs_kode', MPPKRS_KODE);
										$this->db->set('trsv_ppk_nama', str_replace("'", "''", MPPKRS_NAMA));
									} else {
										$this->db->set('trsv_tgl_rujuk', "TO_DATE('" . $db_kunjungan->TGL_JAMINAN . "', 'dd-MM-yyyy hh24:MI:SS')", FALSE);
										$this->db->set('mst_ppkrs_mppkrs_kode', $db_kunjungan->KODE_PPK_1);
										$this->db->set('trsv_ppk_nama', $db_kunjungan->NAMA_PPK_1);
									}
									$this->db->set('mst_icd10code_micd10_kode', $db_kunjungan->KODE_ICD10_TMD);
									$this->db->set('trsv_nama_jns_peserta', $db_kunjungan->NAMA_JNS_PST);
									$this->db->set('ref_gol_peserta_rgp_kode', $db_kunjungan->KODE_GOL_PST);
									$this->db->set('ref_kelas_rkls_kode_peserta', $db_kunjungan->KODE_KELAS_PST);
									$this->db->set('trsv_ket_diagnosa', $db_kunjungan->DIAG_UTAMA_TMD);
									$this->db->set('ref_hub_peserta_rhpst_kode', $db_kunjungan->KODE_HUB_PST);
									if ($db_reservasi) {
										$db_reservasi = $db_reservasi->row();
										$this->db->where('trsv_id', $db_reservasi->KODE_TRANSAKSI);
										$this->db->update('trans_reservasi');
									} else {
										$this->db->set('trsv_id', $db_no_reservasi->NO_RESERVASI);
										$this->db->set('trsv_insertdate', 'SYSDATE', FALSE);
										$this->db->set('trsv_userinsert', $this->session->userdata('userid'));
										$this->db->insert('trans_reservasi');
									}
								}
							}
						}*/
					}
				}
			}
		}

		if ($this->db->trans_status() === TRUE && empty($response['msg'])) {
			$this->db->trans_commit();
			$response['msg'][] = 'Data berhasil disimpan/diubah.';
			$response['sukses'] = TRUE;
		} else {
			$this->db->trans_rollback();
			$response['msg'][] = 'Data gagal disimpan/diubah.';
		}
		return $response;
	}

	public function senderUlangSms() {
		$query = $this->db->query("
			SELECT TRKB.TRKBER_NOHP
					,TLDTG.TLDMSGW_ISI
					,TO_CHAR(TMKB.TMKBER_TGL_RENC_KUNJ, 'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA
					,TO_CHAR((TMKB.TMKBER_TGL_RENC_KUNJ - NVL(TRKB.TRKBER_HARI, 0)), 'DD-MM-YYYY HH24:MI:SS') AS TGL_KIRIM
					,TO_CHAR((TMKB.TMKBER_TGL_RENC_KUNJ - NVL(TRKB.TRKBER_HARI, 0)), 'YYYY-MM-DD HH24:MI:SS') AS TGL_KIRIM_MYSQL
					,TLDTG.TLDMSGW_ID_GATEWAY
					,TMKB.TMKBER_ID
			FROM TRANS_MR_KUNJ_BERULANG TMKB 
			INNER JOIN TRANS_REMINDER_KUNJ_BERULANG TRKB ON TRKB.TRANS_KUNJ_TKPAS_ID = TMKB.TR_KUNJ_PASIEN_TKPAS_ID
			INNER JOIN TRANS_LOG_DATA_TO_GATEWAY TLDTG ON TLDTG.TR_MR_KUNJ_TMKBER_ID = TMKB.TMKBER_ID
			WHERE TO_DATE(TMKB.TMKBER_TGL_RENC_KUNJ)> TO_DATE(SYSDATE)
			AND NVL(TMKB.TMKBER_IS_BATAL, '0') = '0'
			AND TRKB.TRKBER_NOHP <> '-'
			AND TMKB.TMKBER_ID IN(test)
		");
		if ($query) {
			// $mysql = $ci->load->database('dbgateway', TRUE);
			// foreach ($query->result() as $value) {
			// 	$kode_transaksi = '';
			// 	$pesan = str_split($value->TLDMSGW_ISI, 153);
			// 	foreach ($pesan as $rp => $vp) {
			// 		$udh = '050003A7' . sprintf("%02s", count($pesan)) . sprintf("%02s", ($rp + 1));
			// 		if ($rp == 0) {
			// 			if (count($pesan) > 1) {
			// 				$mysql->set('UDH', $udh);
			// 				$mysql->set('MultiPart', 'true');
			// 			}
			// 			$mysql->set('DestinationNumber', $value->TRKBER_NOHP);
			// 			$mysql->set('TextDecoded', $vp);
			// 			$mysql->set('SendingDateTime', $value->TGL_KIRIM_MYSQL);
			// 			$mysql->set('InsertIntoDB', date("Y-m-d H:i:s"));
			// 			$mysql->insert('outbox');
			// 			$kode_transaksi = $mysql->insert_id();
			// 		} else {
			// 			echo 'dua karakter';
			// 			$mysql->set('UDH', $udh);
			// 			$mysql->set('TextDecoded', $vp);
			// 			$mysql->set('ID', $kode_transaksi);
			// 			$mysql->set('SequencePosition', ($rp + 1));
			// 			$mysql->insert('outbox_multipart');
			// 		}
			// 	}

			// 	$this->db->set('tldmsgw_id', $this->ora_get_sequence('SC_TRANS_LOG_DATA_TO_GATEWAY'));
			// 	$this->db->set('tldmsgw_tgl', "TO_DATE('" . $value->TGL_RENCANA . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			// 	$this->db->set('tldmsgw_isi', $value->TLDMSGW_ISI);
			// 	$this->db->set('tldmsgw_nohp', $value->TRKBER_NOHP);
			// 	$this->db->set('tldmsgw_is_sukses', '1');
			// 	$this->db->set('tldmsgw_lastupdate', 'SYSDATE', FALSE);
			// 	$this->db->set('tldmsgw_userupdate', $this->session->userdata('userid'));
			// 	$this->db->set('tr_mr_kunj_tmkber_id', $value->TMKBER_ID);
			// 	$this->db->set('tldmsgw_id_gateway', $kode_transaksi);
			// 	$this->db->insert('trans_log_data_to_gateway');
			// }
		}
	}

	public function simpanRiwayatCatKhusus($param) {
		$query = $this->db->query("SELECT * FROM TRANS_CAT_KHUSUS_PASIEN WHERE MST_PASIEN_MPAS_NORM = '" . $param['MST_PASIEN_MPAS_NORM'] . "' ");
		$this->db->set('tckpas_alergi', $param['TCKPAS_ALERGI']);
		$this->db->set('tckpas_alergi_obt', $param['TCKPAS_ALERGI_OBT']);
		$this->db->set('tckpas_cat_khusus', $param['TCKPAS_CAT_KHUSUS']);
		$this->db->set('tckpas_lastupdate', $param['TCKPAS_LASTUPDATE'], FALSE);
		$this->db->set('tckpas_userupdate', $param['TCKPAS_USERUPDATE']);
		if ($query->num_rows() > 0) {
			$this->db->where('mst_pasien_mpas_norm', $param['MST_PASIEN_MPAS_NORM']);
			$this->db->update('trans_cat_khusus_pasien');
		} else {
			$this->db->set('mst_pasien_mpas_norm', $param['MST_PASIEN_MPAS_NORM']);
			$this->db->insert('trans_cat_khusus_pasien');
		}
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function hapusRCK($param) {
		$this->db->where('mst_pasien_mpas_norm', $param['norm']);
		$this->db->delete('TRANS_CAT_KHUSUS_PASIEN');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function loadRCK($param) {
		$query = $this->db->query("
            SELECT MST_PASIEN_MPAS_NORM AS NORM
                    ,INITCAP(TCKPAS_CAT_KHUSUS) AS CATATAN_KHUSUS
                    ,INITCAP(TCKPAS_ALERGI) AS ALERGI
                    ,INITCAP(TCKPAS_ALERGI_OBT) AS ALERGI_OBAT
            FROM TRANS_CAT_KHUSUS_PASIEN
            WHERE MST_PASIEN_MPAS_NORM = '" . $param['norm'] . "'
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadTransKunjunganSampleLabUnit($param = array()) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
			SELECT TBL_TKP.TKPAS_ID AS KODE_TRANS_KUNJUNGAN
					,TBL_TKP.TKPAS_NOREG AS NOREG
					,TBL_TKP.TKPAS_NOMR AS NORM
					,TBL_TKP.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_UNIT_PELAYANAN
					,CASE 
						WHEN TBL_TKP.TRRWT_ID IS NOT NULL
							THEN MR.MST_UNIT_INST_MINS_KD_REF
						ELSE TBL_TKP.MST_UNIT_INSTALASI_MINS_KODE
						END AS KODE_UNIT_INSTALASI
					,TRR.MST_RUANG_MSR_KODE AS KODE_RUANG
				FROM (
					SELECT TKP.*
						,(
							SELECT MAX(TRR.TRRWT_ID)
							FROM TRANS_RUANG_RAWAT TRR
							WHERE NVL(TRR.TRRWT_ISBATAL, '0') = '0'
								AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
							) AS TRRWT_ID
					FROM TRANS_KUNJ_PASIEN TKP
					WHERE NVL(TKP.TKPAS_ISBATAL, '0') = '0'
						" . $where . "
					) TBL_TKP
				LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TKP.TRRWT_ID
				LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadTransKirimSampleLabUnit($param = array()) {
		$clause = array();
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$clause[] = " TKSLU.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT TKSLU.TKSLU_ID AS KODE_TRANSAKSI
				,TKSLU.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_TRANS_KUNJUNGAN
				,TKSLU.TKSLU_NOREG AS NOREG
				,TKSLU.TKSLU_NOMR AS NORM
				,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD/MM/YYYY HH24:MI') AS TGL_REG
				,UPPER(MP.MPAS_NAMA) AS NAMA_PASIEN
				,TKSLU.TRANS_WO_PENUNJANG_TWPEN_ID AS KODE_TRANS_WO
				,TKSLU.MST_UNIT_INST_MINS_KODE_ASAL AS KODE_UNIT_ASAL
				,MUIA.MINS_NAMA AS NAMA_UNIT_ASAL
				,TKSLU.MST_UNIT_INST_MINS_KODE_TUJ AS KODE_UNIT_TUJUAN
				,MUIT.MINS_NAMA AS NAMA_UNIT_TUJUAN
				,TKSLU.MST_RUANG_MSR_KODE AS KODE_RUANG
				,MR.MSR_NAMA AS NAMA_RUANG
				,TO_CHAR(TKSLU.TKSLU_TGL_KIRIM, 'DD-MM-YYYY HH24:MI:SS') AS TGL_KIRIM
				,NVL(TKSLU.TKSLU_IS_KIRIM_ULANG, '0') AS IS_KIRIM_ULANG
				,TO_CHAR(TKSLU.TKSLU_TGL_KIRIM_ULANG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_KIRIM_ULANG
				,NVL(TKSLU.TKSLU_USERUPDATE, TKSLU.TKSLU_USERINSERT) AS USER_ID
			FROM TRANS_KIRIM_SAMPLE_LAB_UNIT TKSLU
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TKSLU.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKSLU.TKSLU_NOMR
			LEFT JOIN MST_UNIT_INSTALASI MUIA ON MUIA.MINS_KODE = TKSLU.MST_UNIT_INST_MINS_KODE_ASAL
			LEFT JOIN MST_UNIT_INSTALASI MUIT ON MUIT.MINS_KODE = TKSLU.MST_UNIT_INST_MINS_KODE_TUJ
			LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TKSLU.MST_RUANG_MSR_KODE
			" . $where . "
			ORDER BY TKSLU.TKSLU_ID ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function saveTransKirimSampleLabUnit($param = array()) {
		$data_result_sample = $this->loadTransKirimSampleLabUnit($param);
		if ($data_result_sample === FALSE) {
			$data_result = $this->loadTransKunjunganSampleLabUnit($param);
			$data = $data_result->row();
			$this->db->set('tkslu_id', $this->ora_get_sequence('SC_TRANS_KIRIM_SAMPLE_LAB_UNIT'));
			$this->db->set('trans_kunj_pasien_tkpas_id', $data->KODE_TRANS_KUNJUNGAN);
			$this->db->set('tkslu_noreg', $data->NOREG);
			$this->db->set('tkslu_nomr', $data->NORM);
			$this->db->set('trans_wo_penunjang_twpen_id', NULL);
			$this->db->set('mst_unit_inst_mins_kode_asal', $data->KODE_UNIT_INSTALASI);
			$this->db->set('mst_unit_inst_mins_kode_tuj', KODE_UNIT_PK);
			$this->db->set('mst_ruang_msr_kode', $data->KODE_RUANG);
			$this->db->set('tkslu_tgl_kirim', 'SYSDATE', FALSE);
			$this->db->set('tkslu_is_kirim_ulang', '0');
			//$this->db->set('tkslu_tgl_kirim_ulang', 'SYSDATE', FALSE);
			$this->db->set('tkslu_insertdate', 'SYSDATE', FALSE);
			$this->db->set('tkslu_userinsert', $this->session->userdata('userid'));
			$this->db->set('tkslu_lastupdate', 'SYSDATE', FALSE);
			$this->db->set('tkslu_userupdate', $this->session->userdata('userid'));
			$this->db->insert('trans_kirim_sample_lab_unit');
			if ($this->db->affected_rows() > 0) {
				return TRUE;
			} else {
				return FALSE;
			}
		} else {
			return TRUE;
		}
	}

	public function loadRefCetakDok($param = array()) {
		$query = $this->db->query("	
			SELECT NVL(RCD.RCDOK_JML_CETAK, 1) AS JML_CETAK
			FROM REF_CETAK_DOK RCD
			WHERE NVL(RCD.RCDOK_ISAKTIF, '0') = '1'
				AND RCD.RCDOK_KODE = '" . $param['kode'] . "'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadMstPpkrs($param = array()) {
		$where = "";

		$query = $this->db->query("
			SELECT TKP.MST_PPKRS_MPPKRS_KODE AS KODE_PPKRS_PERUJUK
				,MPPKRS.MPPKRS_NAMA AS NAMA_PPKRS_PERUJUK
				,MPPKRS.MPPKRS_ALAMAT AS ALAMAT_PPKRS_PERUJUK
			FROM TRANS_KUNJ_PASIEN TKP
			LEFT JOIN MST_PPKRS MPPKRS ON MPPKRS.MPPKRS_KODE = TKP.MST_PPKRS_MPPKRS_KODE
			WHERE NVL(TKP.TKPAS_ISBATAL, '0') = '0'
				AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getPoliklinikByJenisPelayanan($key) {
		$query = $this->ora_call_procedure_cursor('VIEW_INSTALASI', array(
			':pTipe' => 'byparent',
			':pParam' => $key,
			':pCursor' => ''
		));
		return $query;
	}

	public function getSubPoliklinikByPoliklinik($kode_unit) {
		$query = $this->db->query("
            SELECT MUI.MINS_KODE
                    ,MUI.MINS_NAMA
            FROM MST_UNIT_INSTALASI MUI
            WHERE NVL(MUI.MINS_ISAKTIF, '0') = '1'
                    AND MUI.MINS_PARENT = '" . $kode_unit . "'
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function cariPasien($param) {
		$where = "";

		if (!empty($param['tgl_awal']) && !empty($param['tgl_akhir'])) {
			$where .= " AND (t.TKPAS_TGL_REG between '" . $param['tgl_awal'] . "' AND '" . $param['tgl_akhir'] . "')";
		}

		if (!empty($param['no_reg'])) {
			$where .= " AND t.TKPAS_NOREG = '" . $param['no_reg'] . "'";
		}

		if (!empty($param['no_rm'])) {
			$where .= " AND t.TKPAS_NOMR = '" . $param['no_rm'] . "'";
		}

		if (!empty($param['cari_nama'])) {
			$where .= " AND p.MPAS_NAMA like '%" . $param['cari_nama'] . "%'";
		}

		if (!empty($param['sub_poli'])) {
			$where .= " AND t.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['sub_poli'] . "'";
		}

		$query = $this->db->query("
            SELECT t.TKPAS_ID
                    ,t.TKPAS_NOREG
                    ,t.TKPAS_TGL_REG
                    ,p.MPAS_NORM
                    ,p.MPAS_NAMA
                    ,p.MPAS_TGL_LHR
                    ,p.MPAS_GENDER
                    ,p.MPAS_UMUR_PERKIRAAN
                    ,d.RGD_NAMA
                    ,b.RCB_NAMA
                    ,mui.MINS_NAMA
                    ,rstp1.RSKPAS_NAMA AS PELAYANAN
                    ,rstp2.RSKPAS_NAMA AS BAYAR
            FROM TRANS_KUNJ_PASIEN t
            LEFT JOIN MST_PASIEN p ON p.MPAS_NORM = t.TKPAS_NOMR
            LEFT JOIN REF_GOLDAR d ON d.RGD_KODE = p.REF_GOLDAR_RGD_KODE
            LEFT JOIN MST_UNIT_INSTALASI mui ON mui.MINS_KODE = t.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN TRANS_CARA_BAYAR tcb ON tcb.TCBYR_NOREG = t.TKPAS_NOREG
            LEFT JOIN REF_CARA_BAYAR b ON b.RCB_KODE = tcb.REF_CR_BYR_RCB_KODE
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN tstp ON tstp.TSKPAS_NOREG = t.TKPAS_NOREG
            LEFT JOIN REF_STATUS_KUNJ_PASIEN rstp1 ON rstp1.RSKPAS_KODE = tstp.REF_STATUS_KUNJ_KODE_PLY
            LEFT JOIN REF_STATUS_KUNJ_PASIEN rstp2 ON rstp2.RSKPAS_KODE = tstp.REF_STATUS_KUNJ_KODE_BYR
            WHERE NVL(t.TKPAS_ISBATAL, '0') = '0'
            " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	public function loadPemeriksaanAwal($kode_kunjungan) {
		$query = $this->db->query("
            SELECT TPAWAL_ID
                    ,TPAWAL_BB
                    ,TPAWAL_TB
                    ,TPAWAL_TD
                    ,TPAWAL_IMT
                    ,TPAWAL_NADI
                    ,TPAWAL_RESPIRASI
                    ,INITCAP(TPAWAL_ANAMNESA) TPAWAL_ANAMNESA
                    ,TPAWAL_SUHU
            FROM TRANS_MR_PEMERIKSAAN_AWAL
            WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $kode_kunjungan . "'
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function get_showNamaTindakan($kode_unit) {
		$query = $this->db->query("
            SELECT MPRO_KODE
                    ,MPRO_NAMA
            FROM MAP_PRODUK_INSTALASI a
            RIGHT JOIN MST_PRODUK b ON B.MPRO_KODE = A.MPIN_MPRO_KODE
            WHERE MPRO_ISGROUP != '1'
                    AND MPIN_MINS_KODE = '$kode_unit'
                    OR MPRO_PARENT IN (
                            SELECT MPIN_MPRO_KODE
                            FROM MAP_PRODUK_INSTALASI
                            WHERE MPIN_MINS_KODE = '$kode_unit'
                            )
            ORDER BY MPRO_NAMA ASC
        ");
		return $query;
	}

	public function crudPemeriksaanAwal($kode_transaksi, $data) {
		$this->db->set('tpawal_lastupdate', "SYSDATE", FALSE);
		if (!empty($kode_transaksi)) {
			$this->db->where('tpawal_id', $kode_transaksi);
			$this->db->update('trans_mr_pemeriksaan_awal', $data);
		} else {
			$this->db->set('tpawal_id', 'SC_TRANS_PEMERIKSAAN_AWAL.nextval', FALSE);
			$this->db->set('tpawal_insertdate', 'SYSDATE', FALSE);
			$this->db->set('tpawal_userinsert', $this->session->userdata('userid'));
			$this->db->insert('trans_mr_pemeriksaan_awal', $data);
		}
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function get_icd_info($kode_icd10) {
		$this->db->select('micd10_penyakit', FALSE);
		$this->db->from('mst_icd10code');
		$this->db->where('micd10_kode', $kode_icd10);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return NULL;
		}
	}

	public function getNamaPelaksana($kode_formasi, $kode_unit) {
		$kode_pelayanan = substr($kode_unit, 0, 2);
		$kode_instalasi = substr($kode_unit, 0, 4);
		$kode_sub_instalasi = substr($kode_unit, 0, 6);

		$this->db->select('MPG_KODE,MPG_GELAR_DEPAN,MPG_GELAR_BELAKANG,INITCAP(MPG_NAMA) MPG_NAMA, MPG_INISIAL');
		if ($kode_pelayanan == JNS_PLY_JALAN && ($kode_formasi == '01' || $kode_formasi == '02' || $kode_formasi == '09' )) {
			$this->db->join('map_dokter_unit_instalasi', 'MAP_DOKTER_UNIT_INSTALASI.MST_PEGAWAI_MPG_KODE = MST_PEGAWAI.MPG_KODE');
			$this->db->where('mst_instalasi_mins_kode', $kode_pelayanan);
			$this->db->or_where('MST_INSTALASI_MINS_KODE', $kode_instalasi);
			$this->db->or_where('MST_INSTALASI_MINS_KODE', $kode_sub_instalasi);
		}
		if ($kode_formasi != '09') {
			$this->db->join('map_formasi_dkt', 'MST_PEGAWAI.MPG_KODE=MAP_FORMASI_DKT.MST_PEGAWAI_MPG_KODE');
			$this->db->where('ref_formasi_tind_rftind_kode', $kode_formasi);
		} else {
			$this->db->where('mpg_tipe_pegawai', '3');
		}
		$this->db->where('mpg_isaktif', '1');
		$this->db->order_by('mpg_nama', 'ASC');
		$data = $this->db->get('MST_PEGAWAI');

		return $data;
	}

	public function hapusKondisiAKhir($kode_transaksi) {
		$this->db->where('tregkel_id', $kode_transaksi);
		$this->db->delete('TRANS_REGISTRASI_KELUAR');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function infoRs() {
		$where = "";
		if (defined('MRS_ID')) {
			$where .= " AND MRS_ID = ". MRS_ID;
		} else {
			$where .= " AND MRS_ID = 1";
		}
		return $this->db->query("SELECT * FROM MST_RS WHERE MRS_ISAKTIF = 1 $where ")->row();
	}

	public function cariTambahRujukan($param) {
		$where = "";
		$where_unit = "";

		if (!empty($param['tanggalRegAwalRujukan']) && !empty($param['tanggalRegAkhirRujukan'])) {
			$where .= " AND (TO_CHAR(TKP.TKPAS_TGL_REG, 'YYYY-MM-DD') BETWEEN '" . dateReverse($param['tanggalRegAwalRujukan']) . "' AND '" . dateReverse($param['tanggalRegAkhirRujukan']) . "') ";
		}
		if (!empty($param['noregRujukan'])) {
			$where .= " AND TKP.TKPAS_NOREG = '" . $param['noregRujukan'] . "'";
		}
		if (!empty($param['normRujukan'])) {
			$where .= " AND TKP.TKPAS_NOMR = '" . str_replace('.', '', $param['normRujukan']) . "'";
		}
		if (!empty($param['namaRujukan'])) {
			$where .= " AND LOWER(MP.MPAS_NAMA)  LIKE '%" . $param['namaRujukan'] . "%' ";
		}

		if(!empty($param['subRuangRujukan'])){
			$where_unit .= " WHERE MUI.MINS_KODE = '".$param['subRuangRujukan']."' ";
		}else if(!empty($param['ruangRujukan'])){
			$where_unit .= " WHERE MUI.MINS_PARENT = '".$param['subRuangRujukan']."' ";
		}else if(!empty($param['kodePelayananRujukan'])){
			$where_unit .= " WHERE SUBSTR(MUI.MINS_PARENT, 0, 2) = '".$param['kodePelayananRujukan']."' ";
		}else{
			$where_unit .= " WHERE (SUBSTR(MUI.MINS_PARENT, 0, 2) = '".JNS_PLY_INAP."' OR SUBSTR(MUI.MINS_PARENT, 0, 2) = '".JNS_PLY_DARURAT."') ";
		}

		$minsTujuan =$param['minsTujuan'];

		$query = $this->db->query("
			SELECT TBL_TKP.*
				,MUI.MINS_KODE AS KODE_UNIT_INSTALASI
				,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
				,TRR.MST_RUANG_MSR_KODE AS KODE_RUANG
				,MR.MSR_NAMA AS NAMA_RUANG
			FROM (
				SELECT TKP.TKPAS_ID AS KODE_TRANS_KUNJUNGAN
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
					,TKP.TKPAS_NOREG AS NOREG
					,TKP.TKPAS_NOMR AS NORM
					,INITCAP(MP.MPAS_NAMA) AS NAMA
					,TKP.MST_UNIT_INSTALASI_MINS_KODE
					,(
						SELECT MAX(TRR.TRRWT_ID)
						FROM TRANS_RUANG_RAWAT TRR
						WHERE NVL(TRR.TRRWT_ISBATAL, '0') = '0'
							AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
						) AS TRRWT_ID,
						TETP.TETP_NOREG
				FROM TRANS_KUNJ_PASIEN TKP
				INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
				INNER JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
					AND TSKP.REF_STATUS_KUNJ_KODE_REG <> '03'
					AND TSKP.REF_STATUS_KUNJ_KODE_BYR <> '10'
					AND TSKP.REF_STATUS_KUNJ_KODE_BYR <> '18'
					AND TSKP.REF_STATUS_KUNJ_KODE_RGN <> '12'
					AND TSKP.REF_STATUS_KUNJ_KODE_PIUT <> '14'					
			   
				LEFT JOIN TRANS_EMR_TRANSFER_PASIEN TETP ON TETP.TETP_NOREG = TKP.TKPAS_NOREG  
								AND TETP.MST_UNIT_INST_MINS_KODE_ASAL LIKE '02%'
								AND TETP.MST_UNIT_INST_MINS_KODE_TUJ = '$minsTujuan'

				WHERE NVL(TKP.TKPAS_ISBATAL, '0') = '0'
					$where
					
				ORDER BY TKP.TKPAS_TGL_REG DESC
				) TBL_TKP
			LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TKP.TRRWT_ID
			LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = NVL(MR.MST_UNIT_INST_MINS_KD_REF, TBL_TKP.MST_UNIT_INSTALASI_MINS_KODE)
			$where_unit
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getWoPoli($param) {
		$where = '';

		if (!empty($param['tanggalAwalAmbilRujukan']) && !empty($param['tanggalAkhirAmbilRujukan'])) {
			$where .= " AND (TO_CHAR(TWP.TWPOLI_TGL_WO, 'YYYY-MM-DD') BETWEEN '" . dateReverse($param['tanggalAwalAmbilRujukan']) . "' AND '" . dateReverse($param['tanggalAkhirAmbilRujukan']) . "') ";
		}
		if (!empty($param['noregAmbilRujukan'])) {
			$where .= " AND TWP.TWPOLI_NOREG= '" . $param['noregAmbilRujukan'] . "' ";
		}
		if (!empty($param['normAmbilRujukan'])) {
			$where .= " AND TWP.TWPOLI_NOMR = '" . str_replace('.', '', $param['normAmbilRujukan']) . "' ";
		}
		if (!empty($param['namaAmbilRujukan'])) {
			$where .= " AND LOWER(MP.MPAS_NAMA) LIKE LOWER('%" . $param['namaAmbilRujukan'] . "%')";
		}
		if (!empty($param['detailSubWoRujukan'])) {
			$where .= " AND TWP.MST_UNIT_INST_MINS_KODE = '" . $param['detailSubWoRujukan'] . "' ";
		} else if (!empty($param['poliRuangAmbilRujukan'])) {
			$where .= " AND TWP.MST_UNIT_INST_MINS_KODE LIKE '" . $param['poliRuangAmbilRujukan'] . "%' ";
		} else if (!empty($param['jenisPelayananAmbilRujukan'])) {
			$where .= " AND TWP.MST_UNIT_INST_MINS_KODE LIKE '" . $param['jenisPelayananAmbilRujukan'] . "%' ";
		}
		if (intval($this->global_is_admin) === 0) {
			$where .= " AND TWP.MST_UNIT_INST_MINS_KODE IN ($this->global_unit) ";
		}

		$query = $this->db->query("
			SELECT TWP.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_TRANS_KUNJUNGAN
				,TWP.TWPOLI_ID AS KODE_TRANS_WO
				,TWP.TWPOLI_NOREG AS NOREG
				,TWP.TWPOLI_NOREG_TUJUAN AS NOREG_TUJUAN
				,TWP.TWPOLI_NOMR AS NORM
				,INITCAP(MP.MPAS_NAMA) AS NAMA
				,TO_CHAR(TWP.TWPOLI_TGL_WO, 'DD-MM-YYYY HH24:MI:SS') TGL_WO
				,TWP.MST_UNIT_INS_MNS_KD_AWL AS KODE_UNIT_INSTALASI_ASAL
				,MUIA.MINS_NAMA AS NAMA_UNIT_INSTALASI_ASAL
				,TWP.MST_UNIT_INST_MINS_KODE AS KODE_UNIT_INSTALASI_TUJUAN
				,MUIT.MINS_NAMA AS NAMA_UNIT_INSTALASI_TUJUAN
				,NVL(TWP.TWPOLI_IS_VERIF, '0') AS IS_VERIF
				,TSKP.REF_STATUS_KUNJ_KODE_PLY AS KODE_STATUS_PLY
			FROM TRANS_WO_POLI TWP
			LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
				AND NVL(TKP.TKPAS_ISBATAL, '0') = '0'
			LEFT JOIN MST_UNIT_INSTALASI MUIA ON MUIA.MINS_KODE = TWP.MST_UNIT_INS_MNS_KD_AWL
			LEFT JOIN MST_UNIT_INSTALASI MUIT ON MUIT.MINS_KODE = TWP.MST_UNIT_INST_MINS_KODE
			LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TWP.TWPOLI_NOMR
			LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TWP.TWPOLI_NOREG
				AND TSKPU.REF_STATUS_KUNJ_KODE_REG <> '03'
				AND TSKPU.REF_STATUS_KUNJ_KODE_BYR <> '10'
				AND TSKPU.REF_STATUS_KUNJ_KODE_BYR <> '18'
				AND TSKPU.REF_STATUS_KUNJ_KODE_RGN <> '12'
				AND TSKPU.REF_STATUS_KUNJ_KODE_PIUT <> '14'
			LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TWP.TWPOLI_NOREG_TUJUAN
			LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
			WHERE NVL(TWP.TWPOLI_ISBATAL, '0') = '0'
				AND TRK.TREGKEL_ID IS NULL
				AND (
					TWP.TWPOLI_IS_VERIF = '3'
					OR TWP.TWPOLI_IS_VERIF = '1'
					)
				$where
			ORDER BY TWP.TWPOLI_TGL_WO DESC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadAmbilRujukanIrna() {
		$where = "";

		$is_admin = $this->session->userdata('isadmin');
		$group_unit = $this->session->userdata('group_unit');
		$string_group_unit = "'" . str_replace('#', "', '", $group_unit) . "'";

		if ($is_admin == '0') {
			$where .= " AND TWP.MST_UNIT_INSTALASI_MINS_KODE IN ($string_group_unit)";
		}

		$query = $this->db->query("
            SELECT TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') TGL_REG
                    ,TWP.TWPOLI_NOREG
                    ,TWP.TWPOLI_NOMR
                    ,INITCAP(MP.MPAS_NAMA) MPAS_NAMA
                    ,MR.MSR_NAMA
                    ,TWP.TWPOLI_IS_VERIF
                    ,TWP.TWPOLI_ID
                    ,MUI.MINS_NAMA
                    ,TSKP.REF_STATUS_KUNJ_KODE_PLY
                    ,TWP.TWPOLI_NOREG_TUJUAN
            FROM TRANS_WO_POLI TWP
            LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TWP.TWPOLI_NOMR
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWP.MST_UNIT_INST_MINS_KODE
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TWP.TWPOLI_NOREG_TUJUAN
            WHERE NVL(TWP.TWPOLI_ISBATAL, '0') = '0'
                    AND NVL(TKP.TKPAS_ISBATAL, '0') = '0'
                    AND (
                            TWP.TWPOLI_IS_VERIF = '3'
                            OR TWP.TWPOLI_IS_VERIF = '1'
                            ) " . $where . "
            ORDER BY TWP.TWPOLI_TGL_WO DESC
        ");

		return $query;
	}

	public function loadDataWoPoli($kode_trans_wo) {
		$query = $this->db->query("
			SELECT TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
				,TWP.TWPOLI_NOMR
				,TWP.MST_UNIT_INS_MNS_KD_AWL
				,TWP.MST_UNIT_INST_MINS_KODE
				,TWP.TWPOLI_NOREG
				,CASE 
					WHEN TKPA.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_INAP . "'
						THEN CASE 
								WHEN TRR.TRRWT_ISTITIP = '1'
									THEN TRR.REF_KLS_RLKS_KODE_TITIP
								ELSE TRR.REF_KELAS_RKLS_KODE
								END
					ELSE TKPA.REF_KELAS_RKLS_KODE
					END REF_KELAS_RKLS_KODE
			FROM TRANS_WO_POLI TWP
			LEFT JOIN TRANS_KUNJ_PASIEN TKPA ON TKPA.TKPAS_ID = TWP.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TWP.TRN_RUANG_RWT_TRRWT_ID
			WHERE TWP.TWPOLI_ID = '$kode_trans_wo'
        ");
        if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function updateWoPoli($data) {
		$this->db->set('twpoli_noreg_tujuan', $data['TWPOLI_NOREG_TUJUAN']);
		$this->db->set('trans_kunj_tkpas_id_poli', $data['TRANS_KUNJ_TKPAS_ID_POLI']);
		$this->db->set('twpoli_is_verif', $data['TWPOLI_IS_VERIF']);
		$this->db->set('twpoli_lastupdate', "SYSDATE", FALSE);
		$this->db->where('twpoli_id', $data['TWPOLI_ID']);
		$this->db->update('trans_wo_poli');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function getDataBatalRujukan($kode_trans_wo) {
		$query = $this->db->query("
            SELECT TWPOLI_NOREG_TUJUAN
                    ,TRANS_KUNJ_TKPAS_ID_POLI
            FROM TRANS_WO_POLI
            WHERE TWPOLI_ID = '$kode_trans_wo'
        ");

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function batalRujukanIrna($kode_trans_wo, $user_id, $noreg, $kode_kunjungan) {
		$sukses = TRUE;
		$this->db->trans_begin();

		$this->db->set('tkpas_isbatal', '1');
		$this->db->where('tkpas_id', $kode_kunjungan);
		$this->db->update('trans_kunj_pasien');
		if ($this->db->affected_rows() > 0) {
			$this->db->set('twpoli_lastupdate', "SYSDATE", FALSE);
			$this->db->set('twpoli_noreg_tujuan', NULL);
			$this->db->set('trans_kunj_tkpas_id_poli', NULL);
			$this->db->set('twpoli_is_verif', '3');
			$this->db->set('twpoli_userupdate', $user_id);
			$this->db->where('twpoli_id', $kode_trans_wo);
			$this->db->update('trans_wo_poli');
			if ($this->db->affected_rows() > 0) {
				$this->db->set('ref_status_kunj_kode_reg', '04');
				$this->db->where('tskpas_noreg', $noreg);
				$this->db->update('trans_status_kunj_pasien');
				if ($this->db->affected_rows() < 1) {
					$sukses = FALSE;
				}
			} else {
				$sukses = FALSE;
			}
		} else {
			$sukses = FALSE;
		}

		if ($this->db->trans_status() === FALSE && $sukses == FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function getPrinter($kode_printer) {
		$query = $this->db->query("
            SELECT RPRINT_NAMA
                    ,RPRINT_IPADDR
                    ,RPRINT_NOINVENT
                    ,RPRINT_JNS
                    ,RPRINT_DESC
            FROM REF_PRINTER
            WHERE RPRINT_NOINVENT = '" . $kode_printer . "'
        ");
		return $query;
	}

	public function getDataPribadiPasienRujukanPoli($kode_kunjungan) {
		$query = $this->db->query("
            SELECT TKP.TKPAS_ID
                    ,TKP.TKPAS_NOREG
                    ,TKP.TKPAS_NOMR
                    ,TRR.MST_RUANG_MSR_KODE
                    ,TRR.TRRWT_ID
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            WHERE NVL(TKP.TKPAS_ISBATAL, '0') = '0'
                    AND NVL(TRR.TRRWT_ID, 0) = (
                            SELECT NVL(MAX(TRRWT.TRRWT_ID), 0)
                            FROM TRANS_RUANG_RAWAT TRRWT
                            WHERE TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                                    AND NVL(TRRWT.TRRWT_ISBATAL, '0') = '0'
                            )
                    AND TKP.TKPAS_ID = '$kode_kunjungan'
        ");

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function dbIsJenisKunjunganCetakTracer($jenisKunjungan) {
		$this->db->select("NVL(RKKBER_IS_TRACER, 0) AS IS_TRACER", FALSE);
		$this->db->where("rkkber_kode", $jenisKunjungan);
		$query = $this->db->get("REF_KODE_KUNJ_BERULANG");

		if ($query->num_rows() > 0) {
			return $query->row()->IS_TRACER;
		} else {
			return FALSE;
		}
	}

	public function dbGetRefTindakanKunjunganUlang($param = array()) {

		$criteria = array();
		if (!empty($param['kode_kunjungan_ulang'])) {
			$kode_kunjungan_ulang = $param['kode_kunjungan_ulang'];
			$criteria[] = "RCTKU_RKKBER_KODE = '$kode_kunjungan_ulang'";
		}

		if (!empty($param['kode_unit_instalasi'])) {
			$kode_unit_instalasi = $param['kode_unit_instalasi'];
			// kode_unit_instalasi					: 6 digit
			// setting MST_UNIT_INSTALASI_MINS_KODE	: 4 digit
			$criteria[] = "'$kode_unit_instalasi' LIKE MST_UNIT_INSTALASI_MINS_KODE || '%' ";
		}

		$where = "";
		if (!empty($criteria)) {
			$where .= "AND " . implode(" AND ", $criteria);
		}

		$query = $this->db->query("
			SELECT RRTKU.RCTKU_KODE AS KODE
				,RRTKU.RCTKU_NAMA_TINDAKAN AS NAMA
				,RCTKU_RKKBER_KODE AS KODE_JENIS_KUNJUNGAN
			FROM REF_RENCANA_TIND_KUNJ_ULANG RRTKU
			WHERE NVL(RRTKU.RCTKU_ISAKTIF, '0') = '1'
				" . $where . "
			ORDER BY RCTKU_RKKBER_KODE, RRTKU.RCTKU_NAMA_TINDAKAN
		");

		return $query;
	}

	public function dbGetQuotaJenisKunjungan($jenisKunjungan) {

		$query = $this->db->query("
				SELECT CASE WHEN (
							SELECT RKKBER_GRUP
							FROM REF_KODE_KUNJ_BERULANG SUB_RKKB
							WHERE RKKBER_KODE = '$jenisKunjungan'
							) IS NOT NULL 
								THEN (
									SELECT MIN(NVL(RKKB.RKKBER_KUOTA, 0)) TOTAL_QUOTA
									FROM REF_KODE_KUNJ_BERULANG RKKB
									JOIN (
										SELECT SUB_RKKB.RKKBER_GRUP
										FROM REF_KODE_KUNJ_BERULANG SUB_RKKB
										WHERE SUB_RKKB.RKKBER_KODE = '$jenisKunjungan'
									) KUNJ_GROUP ON KUNJ_GROUP.RKKBER_GRUP = RKKB.RKKBER_GRUP
									GROUP BY RKKB.RKKBER_GRUP				
									)
								ELSE (
									SELECT NVL(SUB_RKKB.RKKBER_KUOTA, 0) TOTAL_QUOTA
									FROM REF_KODE_KUNJ_BERULANG SUB_RKKB
									WHERE RKKBER_KODE = '$jenisKunjungan'
									)

						END TOTAL_QUOTA
				FROM DUAL
			");

		if ($query->num_rows() > 0) {
			return $query->row()->TOTAL_QUOTA;
		} else {
			return 0;
		}
	}

	public function load_data_tanggal_rencana($param) {
		$where = "";
		$tanggal = $param['tanggal'];

		$setting_minus_day = 1;
		if (!empty($param['setting_minus_day'])) {
			$setting_minus_day = $param['setting_minus_day'];
		}

		$query = $this->db->query("
			SELECT TO_CHAR(TANGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL
				,TO_CHAR(TANGGAL, 'DD-MM-YYYY') AS TANGGAL_RENCANA
				,TO_CHAR(TANGGAL, 'HH24:MI:SS') AS JAM_RENCANA
				,TO_CHAR(MHLN.MHLN_TANGGAL, 'DD-MM-YYYY') AS TANGGAL_LIBUR
				,RH.RHARI_KODE
				,CASE WHEN RH.RHARI_KODE = '06' OR RH.RHARI_KODE = '07'
					THEN 1
					ELSE 0
					END IS_WEEKEND	
			FROM (
				SELECT CASE 
						WHEN RH.RHARI_KODE = '01'
							THEN TB_TANGGAL.TANGGAL - 3
						ELSE TANGGAL
						END TANGGAL
				FROM (
					SELECT 
						   TO_DATE('$tanggal', 'DD-MM-YYYY HH24:MI:SS') - $setting_minus_day AS TANGGAL
					FROM DUAL
					) TB_TANGGAL
				INNER JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TB_TANGGAL.TANGGAL, 'D')
				) TBL
			LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = TRUNC(TBL.TANGGAL)
				AND NVL(MHLN.MHLN_ISAKTIF, '0') = '1'
			INNER JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL.TANGGAL, 'D')" . $where . "
        ");

		if ($query->num_rows() > 0) {
			$row = $query->row();
			if (!empty($row->TANGGAL_LIBUR) || $row->IS_WEEKEND == '1') {
				$param['tanggal'] = $row->TANGGAL;
				$param['setting_minus_day'] = $setting_minus_day;

				return $this->load_data_tanggal_rencana($param);
			} else {
				return $row;
			}
		} else {
			return FALSE;
		}
	}

	public function dbCekStatusBatalKunjunganUlang($post) {
		$response = array(
			'status' => FALSE,
			'msg' => '',
			'batal' => FALSE,
		);
		if (empty($post['KODE_TRANS_LOG']) || empty($post['ID_GATEWAY'])) {
			$response['msg'] = 'Parameter yang dikirim tidak valid. Cek status batal tidak dapat dilakukan.';
		}else{
			// $mysql = $this->load->database('dbgateway', TRUE);
			// $db = $mysql->query("SELECT * FROM sentitems WHERE ID = '" . $post['ID_GATEWAY'] . "'");
			// if ($db->num_rows() > 0) {
			// 	$response['status'] = TRUE;
			// 	$response['batal'] = TRUE;
			// }
		}
		return $response;
	}

	public function dbIsExistKunjungan($params = array()) {
		$criteria = array();

		$noRm = '';
		if (!empty($params['NORM'])) {
			$noRm = $params['NORM'];
		}
		$criteria[] = "TMKBER_NOMR = '$noRm'";

		$tglRencanaKunjungan = '';
		if (!empty($params['TGL_RENCANA_KUNJUNGAN'])) {
			$tglRencanaKunjungan = $params['TGL_RENCANA_KUNJUNGAN'];
		}
		$criteria[] = "TO_CHAR(TMKBER_TGL_RENC_KUNJ, 'DD-MM-YYYY') = '$tglRencanaKunjungan'";

		$addWhere = "AND " . implode(" AND ", $criteria);

		$sql = "
			SELECT TMKBER_ID
			FROM TRANS_MR_KUNJ_BERULANG
			WHERE NVL(TMKBER_IS_BATAL, 0) = 0
			$addWhere
			";
		$query = $this->db->query($sql);

		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function loadRefDokFastTrack() {
		$where = "";
		$clause = array();

		$clause[] = " NVL(RDFT.RDFT_ISAKTIF, '0') = '1' ";

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT RDFT.RDFT_KODE AS KODE
				,RDFT.RDFT_NAMA AS NAMA
				,RDFT.RDFT_DESKRIPSI AS DESKRIPSI
				,NVL(RDFT.RDFT_ISAKTIF, '0') AS IS_AKTIF
			FROM REF_DOKUMEN_FAST_TRACK RDFT
			$where
			ORDER BY RDFT.RDFT_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadJadwalFastTrack($param = array()) {
		$where = "";
		$clause = array();

		if (!empty($param['kode_kunjungan'])) {
			$clause[] = " TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT TJFT.TJFT_ID AS KODE_TRANSAKSI
				,NVL(TJFT.TRANS_KUNJ_PAS_TKPAS_ID_IRJ, TKP.TKPAS_ID) AS KODE_KUNJUNGAN_IRJ
				,NVL(TJFT.TJFT_NOREG_IRJ, TKP.TKPAS_NOREG) AS NOREG_IRJ
				,TJFT.TR_KUNJ_PAS_TKPAS_ID_IRNA AS KODE_KUNJUNGAN_IRNA
				,NVL(TJFT.TJFT_NOMR, TKP.TKPAS_NOMR) AS NORM
				,TO_CHAR(TJFT.TJFT_TGL_DAFTAR_FAST_TRACK, 'DD-MM-YYYY HH24:MI:SS') AS TGL_DAFTAR_WO
				,TO_CHAR(TJFT.TJFT_TGL_RENCANA_IRNA, 'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA_IRNA
				,TO_CHAR(TJFT.TJFT_TGL_RENCANA_OPR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA_OPERASI
				,TO_CHAR(TJFT.TJFT_TGL_RENCANA_SELESAI_OPR, 'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA_SELESAI_OPERASI
			    	,ROUND((TJFT.TJFT_TGL_RENCANA_SELESAI_OPR - TJFT.TJFT_TGL_RENCANA_OPR) * 1440, -1) AS DURASI
				,TJFT.TJFT_DIAGNOSA AS DIAGNOSA
				,TJFT.TJFT_TINDAKAN AS TINDAKAN
				,TJFT.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
				,NVL(TJFT.TJFT_ISBATAL, '0') AS IS_BATAL
				,TJFT.TJFT_KET_BATAL AS KETERANGAN_BATAL
				,TJFT.MST_PEGAWAI_MPG_KODE_ANS KODE_PEGAWAI_ANS
				,LTRIM(MPGA.MPG_GELAR_DEPAN || ' ' || MPGA.MPG_NAMA || ' ' || MPGA.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_ANS
				,NVL(TJFT.TJFT_IS_VERIF_DPJP, '0') AS IS_VERIF_DPJP
				,TO_CHAR(TJFT.TJFT_TGL_VERIF_DPJP, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF_DPJP
				,TJFT.TJFT_USER_VERIF_DPJP AS USER_VERIF_DPJP
				,NVL(TJFT.TJFT_IS_VERIF_ANS, '0') AS IS_VERIF_ANS
				,TO_CHAR(TJFT.TJFT_TGL_VERIF_ANS, 'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIF_ANS
				,TJFT.TJFT_STATUS_ANESTESI AS STATUS_ANS
				,TJFT.MST_RUANG_MSR_KODE AS KODE_RUANG
				,MSR.MSR_NAMA AS NAMA_RUANG
				,TJFT.MST_KAMAR_RAWAT_MKRWT_KODE AS KODE_KAMAR
				,MKR.MKRWT_NAMA AS NAMA_KAMAR
				,TJFT.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
				,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
				,TR.TRSV_ID AS KODE_TRANS_RESERVASI
				,NVL(TKP.TKPAS_ISDATANG, '0') AS IS_DATANG
				,NVL(TJFT_IS_OPERATIF, '0') AS IS_OPERATIF
				,CASE 
					WHEN (
							SELECT COUNT(*)
							FROM TRANS_RESERVASI TR
							WHERE TR.TRANS_KUNJ_PAS_TKPAS_ID_AWAL = TKP.TKPAS_ID
								AND NVL(TR.TRSV_ISBATAL, '0') = '0'
							) > 0
						THEN 1
					ELSE 0
					END IS_RESERVASI
			FROM TRANS_KUNJ_PASIEN TKP
			LEFT JOIN TRANS_JADWAL_FAST_TRACK TJFT ON TJFT.TRANS_KUNJ_PAS_TKPAS_ID_IRJ = TKP.TKPAS_ID
				AND NVL(TJFT.TJFT_ISBATAL, '0') = '0'
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TJFT.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_PEGAWAI MPGA ON MPGA.MPG_KODE = TJFT.MST_PEGAWAI_MPG_KODE_ANS
			LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TJFT.MST_RUANG_MSR_KODE
			LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TJFT.MST_KAMAR_RAWAT_MKRWT_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TJFT.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN TRANS_RESERVASI TR ON TR.TRANS_KUNJ_PAS_TKPAS_ID_AWAL = TJFT.TRANS_KUNJ_PAS_TKPAS_ID_IRJ
				AND NVL(TR.TRSV_ISBATAL, '0') = '0'
			$where
			ORDER BY TJFT.TJFT_ID DESC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadTransDokFastTrack($param = array()) {
		$where = "";
		$clause = array();

		if (!empty($param['kode_trans_jadwal'])) {
			$clause[] = " TSDFT.TRANS_JDWL_FAST_TRACK_TJFT_ID = '" . $param['kode_trans_jadwal'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT *
			FROM (
				SELECT '' AS KODE_TRANSAKSI
					,RDFT.RDFT_KODE AS KODE_DOKUMEN
					,RDFT.RDFT_NAMA AS NAMA_DOKUMEN
					,'0' AS STS_DOKUMEN
					,'' AS TGL
				FROM REF_DOKUMEN_FAST_TRACK RDFT
				WHERE NVL(RDFT.RDFT_ISAKTIF, '0') = '1'
					AND RDFT.RDFT_KODE NOT IN (
						SELECT TSDFT.REF_DOK_FAST_TRACK_RDFT_KODE
						FROM TRANS_JADWAL_FAST_TRACK TJFT
						INNER JOIN TRANS_STATUS_DOK_FAST_TRACK TSDFT ON TSDFT.TRANS_JDWL_FAST_TRACK_TJFT_ID = TJFT.TJFT_ID
						WHERE NVL(TJFT.TJFT_ISBATAL, '0') = '0'  
							AND TJFT.TRANS_KUNJ_PAS_TKPAS_ID_IRJ = '" . $param['kode_kunjungan'] . "'
						)

				UNION

				SELECT TO_CHAR(TSDFT.TSDFT_ID) AS KODE_TRANSAKSI
					,TSDFT.REF_DOK_FAST_TRACK_RDFT_KODE AS KODE_DOKUMEN
					,RDFT.RDFT_NAMA AS NAMA_DOKUMEN
					,NVL(TSDFT.TSDFT_STATUS_DOKUMEN, '0') AS STS_DOKUMEN
					,TO_CHAR(TSDFT.TSDFT_TANGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL
				FROM TRANS_JADWAL_FAST_TRACK TJFT
				INNER JOIN TRANS_STATUS_DOK_FAST_TRACK TSDFT ON TSDFT.TRANS_JDWL_FAST_TRACK_TJFT_ID = TJFT.TJFT_ID
				INNER JOIN REF_DOKUMEN_FAST_TRACK RDFT ON RDFT.RDFT_KODE = TSDFT.REF_DOK_FAST_TRACK_RDFT_KODE
				WHERE NVL(RDFT.RDFT_ISAKTIF, '0') = '1'
					AND NVL(TJFT.TJFT_ISBATAL, '0') = '0'  
					AND TJFT.TRANS_KUNJ_PAS_TKPAS_ID_IRJ = '" . $param['kode_kunjungan'] . "'
			)
			ORDER BY NAMA_DOKUMEN ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadOrderJadwalFastTrack($param = array()) {
		$where = "";
		$clause = array();

		if (!empty($param['kode_trans_jadwal'])) {
			$clause[] = " TOTFT.TRANS_JDWL_FAST_TRACK_TJFT_ID = '" . $param['kode_trans_jadwal'] . "' ";
		}

		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$query = $this->db->query("
			SELECT TOTFT.TOTFT_ID AS KODE_TRANS_ORDER
				,TOTFT.TRANS_JDWL_FAST_TRACK_TJFT_ID AS KODE_TRANS_JADWAL
				,TOTFT.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
				,MPRO.MPRO_NAMA AS NAMA_PRODUK
				,TOTFT.MST_ORDER_OPR_MOTOPR_KODE AS KODE_DURASI
				,MOTP.MOTOPR_ESTIMASI_WAKTU AS NAMA_DURASI
				,TOTFT.TOTFT_TINDAKAN_OPERASI AS NAMA_TINDAKAN
				,NVL(TOTFT.TOTFT_STATUS_BATAL, '0') AS IS_BATAL
				,TOTFT.TOTFT_KET_BATAL AS KET_BATAL
				,CASE 
					WHEN NVL(TOTFT.TOTFT_STATUS_BATAL, '0') = '1'
						THEN TOTFT.TOTFT_USERBATAL
					ELSE NVL(TOTFT.TOTFT_USERUPDATE, TOTFT.TOTFT_USERINSERT)
					END USER_ID
				,TPOFT.TPOFT_ID AS KODE_TRANS_PERANGKAT
				,TPOFT.TPOFT_JNS_PERANGKAT AS JNS_PERANGKAT
				,TPOFT.REF_FRM_TIND_RFTIND_KODE AS KODE_FORMASI
				,RFT.RFTIND_NAMA AS NAMA_FORMASI
				,TPOFT.MST_PEG_MPG_KODE AS KODE_PEGAWAI
				,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
				,TPOFT.REF_SPESIALIS_RSPS_KODE AS KODE_SPESIALIS
				,TPOFT.MST_SET_INST_OPR_MSIOPR_KODE AS KODE_MST_INSTRUMEN
				,NVL(TPOFT.TPOFT_QTY, '0') AS QTY
				,ROW_NUMBER() OVER (
					PARTITION BY TOTFT.TRANS_JDWL_FAST_TRACK_TJFT_ID
					,TOTFT.TOTFT_ID ORDER BY TOTFT.TOTFT_ID ASC
						,TPOFT.TPOFT_ID ASC
					) AS NO_URUT
				,TPOFT.TPOFT_IS_LEAD_OPERATOR AS IS_LEAD_OPERATOR
				,TOTFT.TOTFT_ESTIMASI_WAKTU AS ESTIMASI_WAKTU
			FROM TRANS_ORDER_TIND_FAST_TRACK TOTFT
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TOTFT.MST_PRODUK_MPRO_KODE
			LEFT JOIN MST_ORDER_TIND_OPERASI MOTP ON MOTP.MOTOPR_KODE = TOTFT.MST_ORDER_OPR_MOTOPR_KODE
			LEFT JOIN TRANS_PERANGKAT_OPR_FAST_TRACK TPOFT ON TPOFT.TRANS_ORD_TIND_FT_TOTFT_ID = TOTFT.TOTFT_ID
			LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = TPOFT.REF_FRM_TIND_RFTIND_KODE
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPOFT.MST_PEG_MPG_KODE
			$where
			ORDER BY TOTFT.TOTFT_ID ASC
				,TPOFT.TPOFT_ID ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function saveJadwalFastTrack($data) {
		$response = array(
			'valid' => TRUE,
			'sukses' => FALSE,
			'msg' => ''
		);

		$fasttrack = $this->loadJadwalFastTrack(array('kode_kunjungan' => $data['kode_kunjungan']))->row();
		$is_verif_opr = !empty($data['input_verif_dokter_jft']) ? '1' : '0';
		$is_verif_ans = !empty($data['input_verif_dokter_ans_jft']) ? '1' : '0';
		$kode_trans_jadwal = !empty($fasttrack->KODE_TRANSAKSI) ? $fasttrack->KODE_TRANSAKSI : $this->ora_get_sequence('SC_TRANS_JADWAL_FAST_TRACK');

		$this->db->trans_begin();
		if (!empty($fasttrack->KODE_KUNJUNGAN_IRNA)) {
			$response['valid'] = FALSE;
			$response['msg'] .= 'Data tidak dapat dirubah, pasien sudah melakukan registrasi rawat inap.<br>';
		} else if (empty($fasttrack->KODE_TRANS_RESERVASI) && !empty($fasttrack->IS_RESERVASI)) {
			$response['valid'] = FALSE;
			$response['msg'] .= 'Pasien sudah dilakukan reservasi.<br>';
		}

		$this->db->set('trans_kunj_pas_tkpas_id_irj', $fasttrack->KODE_KUNJUNGAN_IRJ);
		$this->db->set('tjft_noreg_irj', $fasttrack->NOREG_IRJ);
		$this->db->set('tjft_nomr', $fasttrack->NORM);
		$this->db->set('tjft_tgl_rencana_irna', "TO_DATE('" . $data['input_tgl_reg_irna_jft'] . ' ' . $data['input_jam_reg_irna_jft'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('tjft_tgl_rencana_opr', "TO_DATE('" . $data['input_tgl_operasi_jft'] . ' ' . $data['input_jam_operasi_jft'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('tjft_tgl_rencana_selesai_opr', "TO_DATE('" . $data['input_tanggal_rencana_selesai_jft'] . ' ' . $data['input_jam_rencana_selesai_jft'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('tjft_diagnosa', $data['text_diagnosa_jft']);
		$this->db->set('mst_pegawai_mpg_kode', $data['input_verif_dokter_jft']);
		$this->db->set('tjft_updatedate', 'SYSDATE', FALSE);
		$this->db->set('tjft_userupdate', $this->session->userdata('userid'));
		$this->db->set('mst_pegawai_mpg_kode_ans', $data['input_verif_dokter_ans_jft']);
		$this->db->set('tjft_is_verif_dpjp', $is_verif_opr);
		if (!empty($is_verif_opr)) {
			$this->db->set('tjft_tgl_verif_dpjp', 'SYSDATE', FALSE);
			$this->db->set('tjft_user_verif_dpjp', $this->session->userdata('userid'));
		} else {
			$this->db->set('tjft_tgl_verif_dpjp', NULL);
			$this->db->set('tjft_user_verif_dpjp', NULL);
		}
		$this->db->set('tjft_is_verif_ans', $is_verif_ans);
		if (!empty($is_verif_ans)) {
			$this->db->set('tjft_tgl_verif_ans', 'SYSDATE', FALSE);
			$this->db->set('tjft_user_verif_ans', $this->session->userdata('userid'));
		} else {
			$this->db->set('tjft_tgl_verif_ans', NULL);
			$this->db->set('tjft_user_verif_ans', NULL);
		}
		$this->db->set('tjft_status_anestesi', ($data['slct_gala_jft'] ?? ''));
		$this->db->set('mst_ruang_msr_kode', ($data['slct_kode_ruang_jft'] ?? ''));
		$this->db->set('mst_kamar_rawat_mkrwt_kode', ($data['slct_kode_kamar_jft'] ?? ''));
		$this->db->set('mst_unit_instalasi_mins_kode', $data['input_kode_unit_jft']);
		$this->db->set('tjft_is_operatif', $data['slct_status_jft']);
		if (!empty($fasttrack->KODE_TRANSAKSI)) {
			$this->db->where('tjft_id', $kode_trans_jadwal);
			$this->db->update('trans_jadwal_fast_track');
		} else {
			$this->db->set('tjft_id', $kode_trans_jadwal);
			$this->db->set('tjft_insertdate', 'SYSDATE', FALSE);
			$this->db->set('tjft_userinsert', $this->session->userdata('userid'));
			$this->db->set('tjft_tgl_daftar_fast_track', 'SYSDATE', FALSE);
			$this->db->insert('trans_jadwal_fast_track');
		}

		if (isset($data['input_kode_trans_dok_jft'])) {
			foreach ($data['input_kode_trans_dok_jft'] as $row => $value) {
				$this->db->set('trans_jdwl_fast_track_tjft_id', $kode_trans_jadwal);
				$this->db->set('ref_dok_fast_track_rdft_kode', $data['input_kode_ref_dok_jft'][$row]);
				$this->db->set('tsdft_status_dokumen', (isset($data['cbx_kode_ref_dok_jft'][$row]) ? '1' : '2'));
				if (isset($data['cbx_kode_ref_dok_jft'][$row])) {
					$this->db->set('tsdft_tanggal', 'SYSDATE', FALSE);
				} else {
					$this->db->set('tsdft_tanggal', NULL);
				}
				$this->db->set('tsdft_lastupdate', 'SYSDATE', FALSE);
				$this->db->set('tsdft_userupdate', $this->session->userdata('userid'));
				if (!empty($data['input_kode_trans_dok_jft'][$row])) {
					$this->db->where('tsdft_id', $data['input_kode_trans_dok_jft'][$row]);
					$this->db->update('trans_status_dok_fast_track');
				} else {
					$this->db->set('tsdft_id', $this->ora_get_sequence('SC_TRANS_STATUS_DOK_FAST_TRACK'));
					$this->db->set('tsdft_insertdate', 'SYSDATE', FALSE);
					$this->db->set('tsdft_userinsert', $this->session->userdata('userid'));
					$this->db->insert('trans_status_dok_fast_track');
				}
			}
		}

		if (isset($data['input_kode_row_jft'])) {
			foreach ($data['input_kode_row_jft'] as $row => $value) {
				$idx = $data['input_kode_row_jft'][$row];
				$is_batal = isset($data['cbx_status_batal_jft'][$idx]) ? '1' : '0';
				$kode_trans_tindakan = !empty($data['input_kode_trans_tindakan_jft'][$idx]) ? $data['input_kode_trans_tindakan_jft'][$idx] : $this->ora_get_sequence('SC_TRANS_ORDER_TIND_FAST_TRACK');

				$this->db->set('trans_jdwl_fast_track_tjft_id', $kode_trans_jadwal);
				$this->db->set('mst_produk_mpro_kode', $data['input_kode_tindakan_jft'][$idx]);
				$this->db->set('mst_order_opr_motopr_kode', $data['input_kode_durasi_jft'][$idx]);
				$this->db->set('totft_tindakan_operasi', $data['input_nama_tindakan_jft'][$idx]);
				$this->db->set('totft_estimasi_waktu', $data['input_durasi_jft'][$idx]);
				$this->db->set('totft_status_batal', $is_batal);
				$this->db->set('totft_lastupdate', 'SYSDATE', FALSE);
				$this->db->set('totft_userupdate', $this->session->userdata('userid'));
				if (!empty($is_batal)) {
					$this->db->set('totft_ket_batal', $data['input_ket_batal_jft'][$idx]);
					$this->db->set('totft_bataldate', 'SYSDATE', FALSE);
					$this->db->set('totft_userbatal', $this->session->userdata('userid'));
				}
				if (!empty($data['input_kode_trans_tindakan_jft'][$idx])) {
					$this->db->where('totft_id', $data['input_kode_trans_tindakan_jft'][$idx]);
					$this->db->update('trans_order_tind_fast_track');
				} else {
					$this->db->set('totft_id', $kode_trans_tindakan);
					$this->db->set('totft_insertdate', 'SYSDATE', FALSE);
					$this->db->set('totft_userinsert', $this->session->userdata('userid'));
					$this->db->insert('trans_order_tind_fast_track');
				}

				foreach ($data['input_kode_trans_perangkat_jft'][$idx] as $rtp => $vtp) {
					if (!empty($data['input_lead_op_jft'][$idx][$rtp])) {
						$this->db->set('tpoft_is_lead_operator', NULL);
						$this->db->set('tpoft_lastupdate', 'SYSDATE', FALSE);
						$this->db->set('tpoft_userupdate', $this->session->userdata('userid'));
						$this->db->where('tpoft_is_lead_operator', '1');
						$this->db->where('trans_jdwl_fast_track_tjft_id', $kode_trans_jadwal);
						$this->db->update('trans_perangkat_opr_fast_track');
					}
					$this->db->set('tpoft_is_lead_operator', !empty($data['input_lead_op_jft'][$idx][$rtp]) ? '1' : NULL);
					$this->db->set('trans_jdwl_fast_track_tjft_id', $kode_trans_jadwal);
					$this->db->set('trans_ord_tind_ft_totft_id', $kode_trans_tindakan);
					$this->db->set('tpoft_jns_perangkat', '1');
					$this->db->set('ref_frm_tind_rftind_kode', $data['slct_kode_formasi_jft'][$idx][$rtp]);
					$this->db->set('mst_peg_mpg_kode', $data['input_kode_pegawai_jft'][$idx][$rtp]);
					$this->db->set('tpoft_status_batal', $is_batal);
					$this->db->set('tpoft_lastupdate', 'SYSDATE', FALSE);
					$this->db->set('tpoft_userupdate', $this->session->userdata('userid'));
					if (!empty($is_batal)) {
						$this->db->set('tpoft_ket_batal', $data['input_ket_batal_jft'][$idx]);
						$this->db->set('tpoft_bataldate', 'SYSDATE', FALSE);
						$this->db->set('tpoft_userbatal', $this->session->userdata('userid'));
					}
					if (!empty($data['input_kode_trans_perangkat_jft'][$idx][$rtp])) {
						$this->db->where('tpoft_id', $data['input_kode_trans_perangkat_jft'][$idx][$rtp]);
						$this->db->update('trans_perangkat_opr_fast_track');
					} else {
						$this->db->set('tpoft_id', $this->ora_get_sequence('SC_TRANS_PRKT_OPR_FAST_TRACK'));
						$this->db->set('tpoft_insertdate', 'SYSDATE', FALSE);
						$this->db->set('tpoft_userinsert', $this->session->userdata('userid'));
						$this->db->insert('trans_perangkat_opr_fast_track');
					}
				}
			}
		}

		if (isset($data['input_kode_trans_prkt_batal'])) {
			foreach ($data['input_kode_trans_prkt_batal'] as $value) {
				$this->db->where('tpoft_id', $value);
				$this->db->delete('TRANS_PERANGKAT_OPR_FAST_TRACK');
			}
		}

		if ($this->db->trans_status() === TRUE && $response['valid'] === TRUE) {
			$this->db->trans_commit();
			$response['msg'] .= 'Data berhasil disimpan/diubah.';
			$response['sukses'] = TRUE;
		} else {
			$this->db->trans_rollback();
			$response['msg'] .= 'Data gagal disimpan/diubah.';
		}
		return $response;
	}

	public function batalJadwalFastTrack($data) {
		$response = array(
			'valid' => TRUE,
			'sukses' => FALSE,
			'msg' => ''
		);

		$fasttrack = $this->loadJadwalFastTrack(array('kode_kunjungan' => $data['kode_kunjungan']));
		$this->db->trans_begin();

		if ($fasttrack) {
			$fasttrack = $fasttrack->row();
			if (!empty($fasttrack->KODE_TRANS_RESERVASI)) {
				$response['msg'] .= 'Data tidak dapat dirubah, pasien sudah melakukan reservasi rawat inap.<br>';
				$response['valid'] = FALSE;
			} else {
				$this->db->set('tjft_isbatal', '1');
				$this->db->set('tjft_ket_batal', $data['keterangan_batal']);
				$this->db->set('tjft_bataldate', 'SYSDATE', FALSE);
				$this->db->set('tjft_userbatal', $this->session->userdata('userid'));
				$this->db->where('tjft_id', $fasttrack->KODE_TRANSAKSI);
				$this->db->update('trans_jadwal_fast_track');

				$this->db->set('totft_status_batal', '1');
				$this->db->set('totft_ket_batal', $data['keterangan_batal']);
				$this->db->set('totft_bataldate', 'SYSDATE', FALSE);
				$this->db->set('totft_userbatal', $this->session->userdata('userid'));
				$this->db->where('trans_jdwl_fast_track_tjft_id', $fasttrack->KODE_TRANSAKSI);
				$this->db->update('trans_order_tind_fast_track');

				$this->db->set('tpoft_status_batal', '1');
				$this->db->set('tpoft_ket_batal', $data['keterangan_batal']);
				$this->db->set('tpoft_bataldate', 'SYSDATE', FALSE);
				$this->db->set('tpoft_userbatal', $this->session->userdata('userid'));
				$this->db->where('trans_jdwl_fast_track_tjft_id', $fasttrack->KODE_TRANSAKSI);
				$this->db->update('trans_perangkat_opr_fast_track');
			}
		} else {
			$response['msg'] .= 'Data tidak valid, silahkan refresh halaman.<br>';
			$response['valid'] = FALSE;
		}

		if ($this->db->trans_status() === TRUE && $response['valid'] === TRUE) {
			$this->db->trans_commit();
			$response['msg'] .= 'Data berhasil dibatalkan.';
			$response['sukses'] = TRUE;
		} else {
			$this->db->trans_rollback();
			$response['msg'] .= 'Data gagal dibatalkan.';
		}

		return $response;
	}

	public function validasiTglFastTrack($param = array()) {

		$query = $this->db->query("
			SELECT TO_CHAR(MST_TGL.TGL, 'DD-MM-YYYY HH24:MI:SS') AS TGL
				,CASE 
					WHEN RH.RHARI_KODE = '06'
						THEN 1
					ELSE 0
					END IS_SATURDAY
				,CASE 
					WHEN RH.RHARI_KODE = '07'
						THEN 1
					ELSE 0
					END IS_SUNDAY
				,CASE 
					WHEN MHLN.MHLN_ID IS NOT NULL
						THEN 1
					ELSE 0
					END IS_DAY_OFF
			FROM (
				SELECT TO_DATE('" . $param['tgl'] . "', 'DD-MM-YYYY HH24:MI:SS') AS TGL
				FROM DUAL
				) MST_TGL
			INNER JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(MST_TGL.TGL, 'D')
			LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = TRUNC(MST_TGL.TGL)
				AND NVL(MHLN.MHLN_ISAKTIF, '0') = '1'
		");

		if ($query->num_rows() > 0) {
			return $query;
			/*dibuka atas intrusksi bapak arifin per tanggal 4/29/2021 1:53*/
			/*$row = $query->row();
			if (!empty($row->IS_SUNDAY) || !empty($row->IS_DAY_OFF)) {
				$new_date = $this->db->query("SELECT TO_CHAR((TO_DATE('$row->TGL', 'DD-MM-YYYY HH24:MI:SS') + 1), 'DD-MM-YYYY HH24:MI:SS') AS TGL FROM DUAL")->row();
				$param['tgl'] = $new_date->TGL;
				return $this->validasiTglFastTrack($param);
			} else {
				return $query;
			}*/
		} else {
			return FALSE;
		}
	}

	public function loadRujukanAntarPoli($param = array()) {
		$clause = array();
		$where  = "";
		$where_rujukan = '';
		$where_kunjungan = '';

		if (!empty($param['kode_transaksi'])) {
			$clause[] = " TBL_TRAP.KODE_TRANSAKSI = '" . $param['kode_transaksi'] . "' ";
		}else{
			if (!empty($param['input_tgl_awal_arp']) && !empty($param['input_tgl_akhir_arp'])) {
				$where_rujukan .= " AND (TO_CHAR(TKP.TKPAS_TGL_REG, 'YYYY-MM-DD') BETWEEN '" . dateReverse($param['input_tgl_awal_arp']) . "' AND '" . dateReverse($param['input_tgl_akhir_arp']) . "') ";
			}
			if (!empty($param['input_noreg_arp'])) {
				$where_rujukan .= " AND TKP.TKPAS_NOREG = '" . $param['input_noreg_arp'] . "' ";
			}
			if (!empty($param['input_norm_arp'])) {
				$where_rujukan .= " AND TKP.TKPAS_NOMR = '" . str_replace('.', '', $param['input_norm_arp']) . "' ";
			}
			if (!empty($param['input_nama_arp'])) {
				$where_rujukan .= " AND LOWER(MPAS.MPAS_NAMA) LIKE LOWER ('%" . $param['input_nama_arp'] . "%') ";
			}
			if ($this->global_is_admin == 0) {
				//$where_rujukan .= " AND MUI.MINS_KODE IN ($this->global_unit) ";
			}
			if (!empty($param['tkpas_id'])) {
				$where_rujukan .= " AND TKP.TKPAS_ID = '" . $param['tkpas_id'] . "' ";
			} else {
				if (!empty($param['is_rujukan'])) {
					$clause[] = " TBL_TRAP.KODE_TRANSAKSI IS NOT NULL";
					if (!empty($param['slct_kode_sub_instalasi_arp'])) {
						$where_rujukan .= "  AND MUI.MINS_KODE = '" . $param['slct_kode_sub_instalasi_arp'] . "' ";
					} else if (!empty($param['slct_kode_instalasi_arp'])) {
						$where_rujukan .= "  AND SUBSTR(MUI.MINS_KODE, 1, 4)  = '" . $param['slct_kode_sub_instalasi_arp'] . "' ";
					}else{
						$where_rujukan .= "  AND SUBSTR(MUI.MINS_KODE, 1, 2)  = '" . $param['slct_kode_pelayanan_arp'] . "' ";
					}
				}else{
					if (!empty($param['slct_kode_sub_instalasi_arp'])) {
						$where_rujukan .= "  AND TKP.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['slct_kode_sub_instalasi_arp'] . "' ";
					} else if (!empty($param['slct_kode_instalasi_arp'])) {
						$where_rujukan .= "  AND SUBSTR(TKP.MST_UNIT_INSTALASI_MINS_KODE, 1, 4)  = '" . $param['slct_kode_sub_instalasi_arp'] . "' ";
					}else{
						$where_rujukan .= "  AND SUBSTR(TKP.MST_UNIT_INSTALASI_MINS_KODE, 1, 2)  = '" . $param['slct_kode_pelayanan_arp'] . "' ";
					}
				}
			}

			$where_kunjungan = $where_rujukan;
			if (empty($param['is_rujukan'])) {
				$where_rujukan .= " AND SUBSTR(MUI.MINS_KODE, 1, 2)  = '" . $param['kode_jns_ply_tujuan'] . "' ";
			}
		}
		
		if (count($clause) > 0) {
			$where .= " WHERE " . implode(" AND ", $clause);
		}

		$jumlah_hari_kedaluarsa = 20; //diubah dari 17 ke 20 pada 2025-02-21. SS Harum

		$query = $this->db->query("
			SELECT TBL_TRAP.*
				,CASE 
					WHEN TBL_TRAP.KODE_KUNJUNGAN_TUJUAN IS NOT NULL
						AND TBL_TRAP.IS_BATAL_TUJUAN <> '1'
						THEN 'Sudah Diambil'
					WHEN TBL_TRAP.IS_GROUPING = 1
						THEN 'Sudah Grouping'
					WHEN TBL_TRAP.IS_KADALUARSA = 1
						THEN 'Kadaluarsa'
					ELSE 'Belum Diambil'
					END STATUS_RUJUKAN
				,CASE 
					WHEN TBL_TRAP.IS_GROUPING = 1
						THEN 'Sudah Grouping'
					WHEN TBL_TRAP.IS_KADALUARSA_REG = 1
						THEN 'Kadaluarsa'
					WHEN TBL_TRAP.KODE_KUNJUNGAN_TUJUAN IS NOT NULL
						AND TBL_TRAP.IS_BATAL_TUJUAN <> '1'
						THEN 'Sudah Diambil'
					ELSE 'Belum Diambil'
					END STATUS_RUJUKAN_REG
				,CASE 
					WHEN TBL_TRAP.KODE_KUNJUNGAN_TUJUAN IS NOT NULL
						AND TBL_TRAP.IS_BATAL_TUJUAN <> '1'
						THEN 0
					WHEN TBL_TRAP.IS_GROUPING = 1
						THEN 0
					WHEN TBL_TRAP.IS_KADALUARSA = 1
						THEN 0
					ELSE 1
					END IS_AMBIL
				,CASE 
					WHEN TBL_TRAP.IS_GROUPING = 1
						THEN 0
					WHEN TBL_TRAP.IS_KADALUARSA_REG = 1
						THEN 0
					ELSE 1
					END IS_AMBIL_REG
			FROM (
				SELECT TRAP.TRAP_ID AS KODE_TRANSAKSI
					,TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
					,TRAP.TRAP_NOREG AS NOREG
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
					,TKP.TKPAS_TGL_REG AS TKPAS_TGL_REG
					,TRAP.TRAP_NOMR AS NORM
					,MPAS.MPAS_NAMA AS NAMA_PASIEN
					,MPAS.MPAS_ALAMAT AS ALAMAT
					,MPAS.MPAS_RT AS RT
					,MPAS.MPAS_RW AS RW
					,MPAS.MPAS_NOTELP AS NO_TELP
					,MPAS.REF_PROPINSI_RPR_KODE AS KODE_PROPINSI
					,MPAS.REF_KOTAKAB_RKO_KODE AS KODE_KABUPATEN
					,MPAS.REF_KECAMATAN_RKC_KODE AS KODE_KECAMATAN
					,MPAS.REF_KELURAHAN_RKL_KODE AS KODE_KELURAHAN
					,TRAP.TRAP_ALASAN_RUJUKAN AS ALASAN_RUJUKAN
					,TRAP.MST_PEGAWAI_MPG_KODE_ASAL AS KODE_PEGAWAI_ASAL
					,TRIM(MPGA.MPG_GELAR_DEPAN || ' ' || MPGA.MPG_NAMA || ' ' || MPGA.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_ASAL
					,TRAP.MST_UNIT_INST_MINS_KODE_ASAL AS KODE_UNIT_ASAL
					,MUIA.MINS_NAMA AS NAMA_UNIT_ASAL
					,MUIA.MINS_MSMF_KODE AS KODE_SMF_ASAL
					,TKP.REF_KELAS_RKLS_KODE AS KODE_KELAS_ASAL
					,TRAP.MST_PEGAWAI_MPG_KODE_TUJ AS KODE_PEGAWAI_TUJUAN
					,TRIM(MPGT.MPG_GELAR_DEPAN || ' ' || MPGT.MPG_NAMA || ' ' || MPGT.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_TUJUAN
					,TRAP.MST_UNIT_INST_MINS_KODE_TUJ AS KODE_UNIT_TUJUAN
					,MUI.MINS_NAMA AS NAMA_UNIT_TUJUAN
					,MUI.MINS_MSMF_KODE AS KODE_SMF_TUJUAN
					,TO_CHAR(TRAP.TRAP_TGL_RUJUKAN, 'DD-MM-YYYY HH24:MI:SS') AS TGL_RUJUKAN
					,TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID_TUJ AS KODE_KUNJUNGAN_TUJUAN
					,TRAP.TRAP_NOREG_TUJ AS NOREG_TUJUAN
					,TKPT.TKPAS_ISBATAL AS IS_BATAL_TUJUAN
					,TRAP.TRAP_JAWABAN_RUJUKAN AS JAWABAN_RUJUKAN
					,TRAP.TRAP_TEMUAN_KLINIS AS TEMUAN_KLINIS
					,TRAP.TRAP_PEMERIKSAAN_KHUSUS_LAIN AS PEMERIKSAAN_KHUSUS_LAIN
					,TRAP.TRAP_KESIMPULAN AS KESIMPULAN
					,TRAP.TRAP_JENIS_RUJUKAN AS JENIS_RUJUKAN
					,TRAP.TRAP_KONDISI_KLINIS AS KONDISI_KLINIS
					,TO_CHAR(TRAP.TRAP_DR_INSERTDATE, 'DD-MM-YYYY HH24:MI:SS') AS TGL_INSERT_DOKTER
					,TRAP.TRAP_DR_USERINSERT AS USER_INSERT_DOKTER
					,CASE 
						WHEN (
								SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								INNER JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TRANS_KUNJ_PAS_TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								INNER JOIN TRANS_HASIL_GROUP_INACBG THGI ON THGI.TRANS_KUNJ_TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								WHERE NVL(TVI.TVERIFINA_ISBATAL, '0') = '0'
									AND RCB.RCB_TIPE_JAMINAN = '1'
									AND TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = (SELECT TKPAS_ID_UTAMA FROM TRANS_KUNJ_PASIEN WHERE TKPAS_ID = TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID)
								) > 0
							THEN 1
						ELSE 0
						END IS_GROUPING
					,CASE 
						WHEN TRUNC(SYSDATE) <> TRUNC(TKP.TKPAS_TGL_REG)
							THEN 1
						ELSE 0
						END IS_KADALUARSA
					,CASE 
						WHEN TRUNC(SYSDATE) - TRUNC(TKP.TKPAS_TGL_REG) > $jumlah_hari_kedaluarsa
							THEN 1
						ELSE 0
						END IS_KADALUARSA_REG
					,TRAP.MST_DIV_PLY_MDPLY_KODE AS KODE_DIVISI
					,MDP.MDPLY_NAMA AS NAMA_DIVISI
					,NVL(TKP.TKPAS_IS_PASIEN_PRIVILEGES, '0') AS IS_PRIVILEGES
					,'1' AS IS_EMR
				FROM TRANS_RUJUKAN_ANTAR_POLI TRAP
				LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID
				LEFT JOIN TRANS_KUNJ_PASIEN TKPT ON TKPT.TKPAS_ID = TRAP.TRANS_KUNJ_PASIEN_TKPAS_ID_TUJ
				LEFT JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TRAP.TRAP_NOMR
				LEFT JOIN MST_PEGAWAI MPGA ON MPGA.MPG_KODE = TRAP.MST_PEGAWAI_MPG_KODE_ASAL
				LEFT JOIN MST_UNIT_INSTALASI MUIA ON MUIA.MINS_KODE = TRAP.MST_UNIT_INST_MINS_KODE_ASAL
				LEFT JOIN MST_PEGAWAI MPGT ON MPGT.MPG_KODE = TRAP.MST_PEGAWAI_MPG_KODE_TUJ
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TRAP.MST_UNIT_INST_MINS_KODE_TUJ
				LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TRAP.MST_DIV_PLY_MDPLY_KODE
				WHERE NVL(TRAP.TRAP_ISBATAL, '0') = '0' 
					$where_rujukan
				
				UNION
				
				SELECT NULL AS KODE_TRANSAKSI
					,TKP.TKPAS_ID AS KODE_KUNJUNGAN
					,TKP.TKPAS_NOREG AS NOREG
					,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
					,TKP.TKPAS_TGL_REG AS TKPAS_TGL_REG
					,TKP.TKPAS_NOMR AS NORM
					,MPAS.MPAS_NAMA AS NAMA_PASIEN
					,MPAS.MPAS_ALAMAT AS ALAMAT
					,MPAS.MPAS_RT AS RT
					,MPAS.MPAS_RW AS RW
					,MPAS.MPAS_NOTELP AS NO_TELP
					,MPAS.REF_PROPINSI_RPR_KODE AS KODE_PROPINSI
					,MPAS.REF_KOTAKAB_RKO_KODE AS KODE_KABUPATEN
					,MPAS.REF_KECAMATAN_RKC_KODE AS KODE_KECAMATAN
					,MPAS.REF_KELURAHAN_RKL_KODE AS KODE_KELURAHAN
					,'' AS ALASAN_RUJUKAN
					,'' AS KODE_PEGAWAI_ASAL
					,'' AS NAMA_PEGAWAI_ASAL
					,TKP.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_ASAL
					,MUI.MINS_NAMA AS NAMA_UNIT_ASAL
					,TKP.MST_SMF_MSMF_KODE AS KODE_SMF_ASAL
					,TKP.REF_KELAS_RKLS_KODE AS KODE_KELAS_ASAL
					,'' AS KODE_PEGAWAI_TUJUAN
					,'' AS NAMA_PEGAWAI_TUJUAN
					,'' AS KODE_UNIT_TUJUAN
					,'' AS NAMA_UNIT_TUJUAN
					,'' AS KODE_SMF_TUJUAN
					,'' AS TGL_RUJUKAN
					,NULL AS KODE_KUNJUNGAN_TUJUAN
					,'' AS NOREG_TUJUAN
					,'0' AS IS_BATAL_TUJUAN
					,'' AS JAWABAN_RUJUKAN
					,'' AS TEMUAN_KLINIS
					,'' AS PEMERIKSAAN_KHUSUS_LAIN
					,'' AS KESIMPULAN
					,'' AS JENIS_RUJUKAN
					,'' AS KONDISI_KLINIS
					,'' AS TGL_INSERT_DOKTER
					,NULL AS USER_INSERT_DOKTER
					,CASE 
						WHEN (
								SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID)
								FROM TRANS_CARA_BAYAR TCB
								INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
								INNER JOIN TRANS_VERIFIKASI_INACBG TVI ON TVI.TRANS_KUNJ_PAS_TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								INNER JOIN TRANS_HASIL_GROUP_INACBG THGI ON THGI.TRANS_KUNJ_TKPAS_ID = TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
								WHERE NVL(TVI.TVERIFINA_ISBATAL, '0') = '0'
									AND RCB.RCB_TIPE_JAMINAN = '1'
									AND TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = (SELECT TKPAS_ID_UTAMA FROM TRANS_KUNJ_PASIEN WHERE TKPAS_ID = TKP.TKPAS_ID)
								) > 0
							THEN 1
						ELSE 0
						END IS_GROUPING
					,CASE 
						WHEN TRUNC(SYSDATE) - TRUNC(TKP.TKPAS_TGL_REG) > 3
							THEN 1
						ELSE 0
						END IS_KADALUARSA
					,CASE 
						WHEN TRUNC(SYSDATE) - TRUNC(TKP.TKPAS_TGL_REG) > $jumlah_hari_kedaluarsa
							THEN 1
						ELSE 0
						END IS_KADALUARSA_REG
					,'' AS KODE_DIVISI
					,'' AS NAMA_DIVISI
					,NVL(TKP.TKPAS_IS_PASIEN_PRIVILEGES, '0') AS IS_PRIVILEGES
					,'0' AS IS_EMR
				FROM TRANS_KUNJ_PASIEN TKP
				LEFT JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKP.TKPAS_NOMR
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN MST_SMF MS ON MS.MSMF_KODE = TKP.MST_SMF_MSMF_KODE
				WHERE NVL(TKP.TKPAS_ISBATAL, '0') = '0'
					$where_kunjungan
				) TBL_TRAP $where
			ORDER BY TBL_TRAP.TKPAS_TGL_REG DESC
				,TBL_TRAP.IS_EMR DESC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadMapPemeriksaanInstalasi($param = array()) {
		$where = "";

		if (!empty($param['kode_unit'])) {
			$where .= " AND MPI.MST_INSTALASI_MINS_KODE LIKE '" . $param['kode_unit'] . "%' ";
		}
		if (!empty($param['kode_pemeriksaan'])) {
			$where .= " AND MPI.MAP_PMRKS_PROD_MPPR_ID = '" . $param['kode_pemeriksaan'] . "' ";
		}

		$query = $this->db->query("
			SELECT MPI.MST_INSTALASI_MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
				,MPP.MPPR_ID AS KODE_PEMERIKSAAN
				,MPP.MPPR_NAMA AS NAMA_PEMERIKSAAN
				,MPP.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
				,MPRO.MPRO_NAMA AS NAMA_PRODUK
				,MPP.REF_FRM_TND_RFTIND_KD AS KODE_FORMASI
				,RFT.RFTIND_NAMA AS NAMA_FORMASI
				,MPP.MST_PEG_MPG_KODE_DEFAULT AS KODE_PEGAWAI
				,TRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
				,MPP.REF_JNS_TNGKRJ_RJKTK_KODE AS KODE_TENAGA_KERJA
			FROM MAP_PEMERIKSAAN_INSTALASI MPI
			INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MPI.MST_INSTALASI_MINS_KODE
			INNER JOIN MAP_PEMERIKSAAN_PRODUK MPP ON MPP.MPPR_ID = MPI.MAP_PMRKS_PROD_MPPR_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = MPP.MST_PRODUK_MPRO_KODE
			LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = MPP.REF_FRM_TND_RFTIND_KD
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MPP.MST_PEG_MPG_KODE_DEFAULT
			WHERE NVL(MPI.MPINS_ISAKTIF, '0') = '1'
				AND NVL(MPP.MPPR_ISAKTIF, '0') = '1'
				$where
			ORDER BY MPI.MST_INSTALASI_MINS_KODE ASC
				,MPI.MPINS_URUTAN ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			if (!empty($param['kode_unit']) && strlen($param['kode_unit']) === 6) {
				$param['kode_unit'] = substr($param['kode_unit'], 0, 4);
				$this->loadMapPemeriksaanInstalasi($param);
			} else if (!empty($param['kode_unit']) && strlen($param['kode_unit']) === 4) {
				$param['kode_unit'] = substr($param['kode_unit'], 0, 2);
				$this->loadMapPemeriksaanInstalasi($param);
			} else {
				return FALSE;
			}
		}
	}

	public function duplicatePasienRujukanAntarPoli($param = array()) {
		$where = "";

		$query = $this->db->query("
			SELECT MP.*
				,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TGL_LAHIR
			FROM MST_PASIEN MP
			WHERE MP.MPAS_NORM = '" . $param['norm'] . "'
				$where
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function duplicateCaraBayarRujukanAntarPoli($param = array()) {
		$where = "";

		$query = $this->db->query("
			SELECT TCB.*
				,TO_CHAR(TCBYR_TGL_LAHIR_PST, 'YYYY-MM-DD') AS TGL_LAHIR_PST
				,TO_CHAR(TCB.TCBYR_TGL_JAMINAN, 'DD-MM-YYYY') AS TGL_JAMINAN
			FROM (
				SELECT CASE 
						WHEN (
								SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID)
								FROM TRANS_CARA_BAYAR TCB
								WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
								) > 0
							THEN TKP.TKPAS_ID
						ELSE TKP.TKPAS_ID_UTAMA
						END TKPAS_ID
				FROM TRANS_KUNJ_PASIEN TKP
				WHERE NVL(TKP.TKPAS_ISBATAL, '0') = '0'
					AND TKP.TKPAS_NOREG = '" . $param['noreg'] . "'
					$where	
				) TKP
			INNER JOIN TRANS_CARA_BAYAR TCB ON TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			ORDER BY TCB.TCBYR_NO_URUT ASC	
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getRegCurrentDate($param = array()){
		$query = $this->db->query("
			SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
				,TKP.TKPAS_NOREG AS NOREG
				,TKP.TKPAS_NOMR AS NORM
				,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
			FROM TRANS_KUNJ_PASIEN TKP
			WHERE NVL(TKP.TKPAS_ISBATAL, '0') = '0'
				AND TRUNC(TKP.TKPAS_TGL_REG) = TRUNC(SYSDATE)
				AND TKP.TKPAS_NOMR = '".$param['norm']."'
				AND TKP.MST_UNIT_INSTALASI_MINS_KODE = '".$param['kode_unit']."'
		");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function simpanKunjunganRujukanAntarPoli($data) {
		$this->db->set('trap_id', $this->ora_get_sequence('SC_TRANS_RUJUKAN_ANTAR_POLI'));
		$this->db->set('trans_kunj_pasien_tkpas_id', $data->KODE_KUNJUNGAN); 
		$this->db->set('trap_noreg', $data->NOREG); 
		$this->db->set('trap_nomr', $data->NORM); 
		$this->db->set('trap_alasan_rujukan', $data->ALASAN_RUJUKAN); 
		$this->db->set('mst_pegawai_mpg_kode_asal', $data->KODE_PEGAWAI_ASAL); 
		$this->db->set('mst_unit_inst_mins_kode_asal', $data->KODE_UNIT_ASAL); 
		$this->db->set('mst_pegawai_mpg_kode_tuj', $data->KODE_PEGAWAI_TUJUAN); 
		$this->db->set('mst_unit_inst_mins_kode_tuj', $data->KODE_UNIT_TUJUAN); 
		$this->db->set('trap_lastupdate', 'SYSDATE', FALSE);
		$this->db->set('trap_userupdate', $this->session->userdata('userid'));
		$this->db->set('trans_kunj_pasien_tkpas_id_tuj', $data->KODE_KUNJUNGAN_TUJUAN); 
		$this->db->set('trap_noreg_tuj', $data->NOREG_TUJUAN); 
		$this->db->set('trap_tgl_rujukan', "TO_DATE('" . $data->TGL_RUJUKAN . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('mst_div_ply_mdply_kode', $data->KODE_DIVISI); 
		$this->db->set('trap_kondisi_klinis', $data->KONDISI_KLINIS); 
		$this->db->set('trap_jenis_rujukan', $data->JENIS_RUJUKAN); 
		$this->db->set('trap_dr_insertdate', "TO_DATE('" . $data->TGL_INSERT_DOKTER . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('trap_dr_userinsert', $data->USER_INSERT_DOKTER); 
		$this->db->set('TRAP_IS_DARI_REGISTRASI ', '1'); 
		$this->db->insert('trans_rujukan_antar_poli');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function ubahKunjunganRujukanAntarPoli($param = null) {
		$this->db->set('trans_kunj_pasien_tkpas_id_tuj', $param->KODE_KUNJUNGAN_TUJUAN);
		$this->db->set('trap_jenis_rujukan', $param->JENIS_RUJUKAN);
		$this->db->set('trap_noreg_tuj', $param->NOREG_TUJUAN);
		$this->db->set('trap_lastupdate', 'SYSDATE', FALSE);
		$this->db->set('trap_userupdate', $this->session->userdata('userid'));
		$this->db->where('trans_kunj_pasien_tkpas_id', $param->KODE_KUNJUNGAN);
		$this->db->where('trap_id', $param->KODE_TRANSAKSI);
		$this->db->update('trans_rujukan_antar_poli');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function ubahRujukanAntarPoli($param){
		$db = $this->loadRujukanAntarPoli(array('kode_transaksi' => $param['input_kode_trans_ubah_arp']))->row();
		$this->db->set('mst_unit_inst_mins_kode_tuj', $param['slct_sub_poli_tujuan_baru_ubah_arp']); 
		$this->db->set('trap_lastupdate', 'SYSDATE', FALSE);
		$this->db->set('trap_userupdate', $this->session->userdata('userid'));
		$this->db->set('mst_div_ply_mdply_kode', $param['input_divisi_tujuan_baru_ubah_arp']); 
		$this->db->set('mst_unit_inst_mins_kode_lama', $db->KODE_UNIT_TUJUAN); 
		$this->db->set('mst_div_ply_mdply_kode_lama', $db->KODE_DIVISI); 
		$this->db->set('trap_alasan_ubah', $param['text_alasan_ubah_arp']); 
		$this->db->where('trap_id', $db->KODE_TRANSAKSI); 
		$this->db->update('trans_rujukan_antar_poli');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function loadMapStandarTarif($param = array()) {
		$where = "";

		if (!empty($param['kode_unit'])) {
			$where .= " AND MST.MST_UNIT_INSTALASI_MINS_KODE = '" . $param['kode_unit'] . "' ";
		}
		if (!empty($param['kode_cara_bayar'])) {
			$where .= " AND MST.REF_CARA_BAYAR_RCB_KODE = '" . $param['kode_cara_bayar'] . "' ";
		}

		$query = $this->db->query("
			SELECT MST.MAP_PEMERIKSAAN_PRODUK_MPPR_ID AS KODE_PEMERIKSAAN
				,MPP.MPPR_NAMA AS NAMA_PEMERIKSAAN
				,MST.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
				,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
				,MST.REF_CARA_BAYAR_RCB_KODE AS KODE_CARA_BAYAR
				,RCB.RCB_NAMA AS NAMA_CARA_BAYAR
				,MST.REF_KELAS_RKLS_KODE AS KODE_KELAS
				,RK.RKLS_NAMA AS NAMA_KELAS
			FROM MAP_STANDAR_TARIF MST
			INNER JOIN MAP_PEMERIKSAAN_PRODUK MPP ON MPP.MPPR_ID = MST.MAP_PEMERIKSAAN_PRODUK_MPPR_ID
			INNER JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MST.MST_UNIT_INSTALASI_MINS_KODE
			INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = MST.REF_CARA_BAYAR_RCB_KODE
			INNER JOIN REF_KELAS RK ON RK.RKLS_KODE = MST.REF_KELAS_RKLS_KODE
			WHERE ROWNUM = 1
				AND NVL(MST.MSTDTRF_ISAKTIF, '0') = '1'
				$where
			ORDER BY TO_NUMBER(MST.MSTDTRF_ID) ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			if (!empty($param['kode_unit']) && strlen($param['kode_unit']) === 6) {
				$param['kode_unit'] = substr($param['kode_unit'], 0, 4);
				return $this->loadMapStandarTarif($param);
			} else if (!empty($param['kode_unit']) && strlen($param['kode_unit']) === 4) {
				$param['kode_unit'] = substr($param['kode_unit'], 0, 2);
				return $this->loadMapStandarTarif($param);
			} else {
				return FALSE;
			}
		}
	}

	public function loadRefCaraMasuk($param = array()) {
		$where = "";

		if (!empty($param['kode_cara_masuk'])) {
			$where .= " AND RCM.RCM_KODE = '" . $param['kode_cara_masuk'] . "' ";
		}

		$query = $this->db->query("
			SELECT RCM.RCM_KODE AS KODE
				,RCM.RCM_NAMA AS NAMA
			FROM REF_CARA_MASUK RCM
			WHERE NVL(RCM.RCM_ISAKTIF, '0') = '1'
				$where
			ORDER BY RCM.RCM_NAMA ASC
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function dataHariLibur($tgl) {
		$query = $this->db->query("
			SELECT * FROM MST_HARI_LIBUR_NASIONAL WHERE TO_CHAR(MHLN_TANGGAL, 'DD-MM-YYYY') = '$tgl' AND MHLN_ISAKTIF = '1'
			");
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	public function simpanRujukanPoli($param) {
		$this->db->set('twpoli_id', 'SC_TRANS_WO_PENUNJANG.nextval', FALSE);
		$this->db->set('trans_kunj_pasien_tkpas_id', $param['KODE_TRANS_KUNJUNGAN']);
		$this->db->set('twpoli_noreg', $param['NOREG']);
		$this->db->set('twpoli_nomr', $param['NORM']);
		$this->db->set('mst_unit_ins_mns_kd_awl', $param['KODE_UNIT_INSTALASI']);
		$this->db->set('trn_ruang_rwt_trrwt_id', $param['TRRWT_ID']);
		$this->db->set('mst_unit_inst_mins_kode', $param['KODE_UNIT_INSTALASI_TUJUAN']);
		$this->db->set('twpoli_tgl_wo', "TO_DATE('" . $param['TGL_WO'] . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
		$this->db->set('twpoli_is_verif', '3');
		$this->db->set('twpoli_isbatal', '0');
		$this->db->set('twpoli_insertdate', 'SYSDATE', FALSE);
		$this->db->set('twpoli_userinsert', $this->session->userdata('userid'));
		$this->db->insert('trans_wo_poli');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		}else{
			return FALSE;
		}	
	}

	public function save_status_finger($param) {
		$this->db->set('tkpas_is_finger', '1');
		$this->db->where('tkpas_id', $param['kode_kunjungan']);
		$this->db->update('trans_kunj_pasien');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function getRencanaTindakan($param = array()) {
		$where = "";

		if (!empty($param['norm'])) {
			$where .= " AND TERT.TERT_NOMR = '" . trim($param['norm']) . "' ";
		}

		$query = $this->db->query("
			SELECT 
				TERT.TERT_ID AS ID_RENCANA,
				TERT.TR_MR_KUNJ_BERULANG_TMKBER_ID AS ID_BERULANG,
				MP.MPAS_NORM AS NORM,
				MP.MPAS_NAMA AS NAMA_PASIEN,
				TO_CHAR(TERT.TERT_TANGGAL_RENCANA, 'DD-MM-YYYY') AS TGL_RENCANA,
				TO_CHAR(TERT.TERT_TANGGAL_RENCANA, 'HH24:MI:SS') AS JAM_RENCANA,
				TERT.TERT_RKKBER_KODE AS KODE_JENIS,
				RKKB.RKKBER_NAMA AS NAMA_JENIS,
				TERT.MST_PRODUK_MPRO_KODE AS KODE_PRODUK,
				TERT.TERT_NAMA_TINDAKAN AS NAMA_TINDAKAN,
				TROD.TROD_DIAGNOSA AS DIAGNOSA,
				TROD.MST_PRODUK_MPRO_KODE AS KODE_TINDAKAN_OP,
				TROD.TROD_NAMA_TINDAKAN AS NAMA_TINDAKAN_OP,
				MOTO.MOTOPR_KODE AS KODE_ESTIMASI_WAKTU_OP,
				MOTO.MOTOPR_ESTIMASI_WAKTU AS ESTIMASI_WAKTU_OP,
				MOTO.MOTOPR_KETERANGAN AS KET_ESTIMASI_WAKTU_OP,
				MOTO.MOTOPR_NAMA AS NAMA_ESTIMASI_WAKTU_OP,
				TERT.MST_PEGAWAI_MPG_KODE AS KODE_DOKTER,
				TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_DOKTER,
				TERT.TERT_STATUS AS STATUS,
				CASE 
					WHEN TERT.TERT_STATUS = '1' THEN 'Dilakukan'
					WHEN TERT.TERT_STATUS = '2' THEN 'Batal dilakukan'
					WHEN TERT.TERT_STATUS = '0' THEN 'Belum dilakukan'
				END NAMA_STATUS,
				TO_CHAR(TERT.TERT_TANGGAL_REALISASI, 'DD-MM-YYYY') AS TGL_REALISASI,
				CASE 
					WHEN TERT.TERT_STATUS = '1' THEN 'verified' 
					WHEN TERT.TERT_STATUS = '2' THEN 'canceled' 
					ELSE 'saved' 
				END \"DT_RowClass\"
			FROM TRANS_EMR_RENCANA_TINDAKAN TERT
			JOIN MST_PASIEN MP ON MP.MPAS_NORM = TERT.TERT_NOMR
			LEFT JOIN TRANS_RENCANA_OPERASI_DKT TROD ON TROD.TRANS_EMR_RENCANA_TIND_TERT_ID = TERT.TERT_ID
			LEFT JOIN MST_ORDER_TIND_OPERASI MOTO ON MOTO.MST_PRODUK_MPRO_KODE = TROD.MST_PRODUK_MPRO_KODE
			LEFT JOIN REF_KODE_KUNJ_BERULANG RKKB ON RKKB.RKKBER_KODE = TERT.TERT_RKKBER_KODE
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TERT.MST_PEGAWAI_MPG_KODE
			WHERE TERT.TERT_IS_BATAL = '0'
			AND TERT.TERT_STATUS = '0'
			$where
			ORDER BY TERT.TERT_TANGGAL_RENCANA
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

}
