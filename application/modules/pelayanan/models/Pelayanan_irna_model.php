<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class pelayanan_irna_model extends MY_Model {

	private $isAdmin;
	private $groupUnitIn;
	private $stringUnitIn;
	private $sessionPoli;

	public function __construct() {
		parent::__construct();
		///$this->db = $this->load->database('pelayanan', TRUE);
		$this->isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		$this->groupUnitIn = $this->session->userdata('group_unit'); //get session user include (0101#02) / (010101#02)
		$this->stringUnitIn = str_replace('#', "', '", $this->groupUnitIn);
		$this->sessionPoli = "'" . $this->stringUnitIn . "'";
	}

	public function load_list_kunjungan_irna($param) {
		$where = "";
		$where_ruang = "";
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		} else {
			$where_ruang .= " AND TRK.TREGKEL_ID IS NULL ";
			$where_ruang .= " AND TSKP.REF_STATUS_KUNJ_KODE_BYR <> '10' ";
			if (!empty($param['norm'])) {
				$where_ruang .= " AND TKP.TKPAS_NOMR  = '" . str_replace('.', '', $param['norm']) . "' ";
			}
			if (!empty($param['nama'])) {
				$where_ruang .= " AND LOWER(MP.MPAS_NAMA) LIKE  LOWER('%" . $param['nama'] . "%')";
			}
			if (!empty($param['kode_sub_poliklinik'])) {
				$where_ruang .= " AND MR.MST_UNIT_INST_MINS_KD_REF = '" . $param['kode_sub_poliklinik'] . "' ";
			}else if($this->isAdmin == '0'){
				$where_ruang .= " AND MR.MST_UNIT_INST_MINS_KD_REF IN ('".str_replace('#', "', '", $this->session->userdata('group_all_unit'))."') ";
			}
		}
		if ($param['kode_akses_pacu'] != true) {
			$where .= " AND MR.REF_FUNGSI_RUANG_RFR_KODE <> '3' ";
		}

		$query = $this->db->query("
                SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
                        ,TKP.TKPAS_NOMR AS NORM
                        ,INITCAP(MPAS_NAMA) AS NAMA_PASIEN
                        ,TKP.TKPAS_NOREG AS NOREG
                        ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY  HH24:MI:SS') AS TANGGAL_REG
                        ,TO_CHAR(TKP.TKPAS_TGL_REG, 'YYYY-MM-DD') AS TANGGAL_REG_YMD
                        ,MR.MSR_NAMA AS NAMA_RUANG
                        ,MKR.MKRWT_NAMA AS NAMA_KAMAR
                        ,CASE 
                                WHEN COALESCE(TRR.TRRWT_ISTITIP, 0) = 1
                                        THEN RKT.RKLS_NAMA || ' (Titipan)'
                                ELSE RK.RKLS_NAMA
                                END NAMA_KELAS
                        ,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TANGAL_LAHIR
                        ,CASE 
                                WHEN TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
                                        THEN RSKP_B.RSKPAS_NAMA || ' (' || RSKP_R.RSKPAS_NAMA || ') '
                                ELSE CASE 
                                                WHEN TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
                                                        OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '15'
                                                        OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '16'
                                                        THEN RSKP_B.RSKPAS_NAMA || ' (' || RSKP_P.RSKPAS_NAMA || ') '
                                                ELSE RSKP_B.RSKPAS_NAMA
                                                END
                                END NAMA_STATUS_KUNJUNGAN
                        ,CASE 
                                WHEN TSHR.TSHRWT_ID IS NOT NULL
                                        THEN 1
                                ELSE 0
                                END KODE_STATUS_STOP_RAWAT
                        ,TCBBPJS.TCBYR_NOPST AS NO_PESERTA_BPJS
                        ,TCBBPJS.TCBYR_NOSJP AS NO_SEP_BPJS
                        ,TCBBPJS.TCBYR_ID AS ID_CARA_BAYAR
                        ,CASE WHEN COALESCE(TKP.MAP_PKT_TIND_RS_MPTRCB_ID_UBAH,TKP.MAP_PKT_TIND_RS_MPTRCB_ID) IS NULL THEN '0' ELSE '1' END AS IS_PAKET
                FROM TRANS_KUNJ_PASIEN TKP
                LEFT JOIN TRANS_CARA_BAYAR TCBBPJS ON TCBBPJS.TCBYR_JNS_BAYAR = '".__KODE_CARA_BAYAR_JKN."' AND TCBBPJS.TCBYR_NOREG = TKP.TKPAS_NOREG
                LEFT JOIN MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
                LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
                LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_B ON RSKP_B.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
                LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_P ON RSKP_P.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_PIUT
                LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP_R ON RSKP_R.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_RGN
                LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                LEFT JOIN (
                        SELECT MAX(TRR.TRRWT_ID) TRRWT_ID
                                ,TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                        FROM TRANS_RUANG_RAWAT TRR
                        LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                        LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                        WHERE COALESCE(TRR.TRRWT_ISBATAL, '0') = 0 " . $where . "
                        GROUP BY TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                        ) TBL_TRR ON TBL_TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TBL_TRR.TRRWT_ID
                LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
                LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
                LEFT JOIN REF_KELAS RKT ON RKT.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
                LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = 0
                        AND COALESCE(TRR.TRRWT_ISBATAL, '0') = 0
                        AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02' " . $where . " " . $where_ruang . "
                ORDER BY MSR_NAMA ASC
                        ,TKPAS_TGL_REG DESC
                        ,MKRWT_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_team_operasi($param) {
		$where = "";
		$tgl = !empty($param['tgl']) ? $param['tgl'] : date('d-m-Y H:i:s');

		if (!empty($param['kode_posisi'])) {
			$where .= " AND MFD.REF_FORMASI_TIND_RFTIND_KODE = '" . $param['kode_posisi'] . "' ";
		}
		if (!empty($param['nama_pegawai'])) {
			$where .= " AND LOWER(MPG.MPG_NAMA) LIKE LOWER('%" . $param['nama_pegawai'] . "%') ";
		}
		if (!empty($param['nama_pegawai_lengkap'])) {
			$where .= " AND LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) = '" . $param['nama_pegawai_lengkap'] . "' ";
		}

		if (!empty($param['kode_pegawai'])) {
			$where .= " AND MPG.MPG_KODE = '" . $param['kode_pegawai'] . "'";
		}

		$query = $this->db->query("
			SELECT TBL_MFD.*
				,CASE 
					WHEN TBL_MFD.IS_JADWAL = 1
						THEN '#FF800D'
					ELSE '#00000'
					END COLOR
			FROM (
				SELECT MFD.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
					,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
					,MPG.MPG_KODE||'~'||LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS KODE_NAMA_PEGAWAI
					,MPG.MPG_INISIAL AS INISIAL_PEGAWAI
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM MST_PRAKTEK_DOKTER MPD
								LEFT JOIN TRANS_PRAKTEK_DOKTER TPD ON TPD.MST_INSTALASI_MINS_KODE = MPD.MST_INSTALASI_MINS_KODE
									AND DATE_TRUNC('day', TPD.TPDKR_TGL) = DATE_TRUNC('day', TO_TIMESTAMP('$tgl', 'DD-MM-YYYY HH24:MI:SS'))
								WHERE COALESCE(MPD.MPDKR_ISAKTIF, '0') = '1'
									AND MPD.MST_PEG_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
									AND LOWER(MPD.MPDKR_HARI) = TRIM(LOWER(TO_CHAR(TO_DATE('$tgl', 'DD-MM-YYYY HH24:MI:SS'), 'DAY', 'nls_date_language = INDONESIAN')))
									AND (
										TO_CHAR(TO_DATE('$tgl', 'DD-MM-YYYY HH24:MI:SS'), 'HH24MISS') BETWEEN TO_CHAR(COALESCE(TPD.TPDKR_JAM_AWAL, MPD.MPDKR_JAM_AWAL), 'HH24MISS')
											AND TO_CHAR(COALESCE(TPD.TPDKR_JAM_AKHIR, MPD.MPDKR_JAM_AKHIR), 'HH24MISS')
										)
									AND MPD.MST_INSTALASI_MINS_KODE NOT IN ('012501', '062501')	
								) > 0
							THEN 1
						ELSE 0
						END IS_JADWAL
					,CASE 
						WHEN (
								SELECT COUNT(*)
								FROM TRANS_SIP_DOKTER TSD
								WHERE COALESCE(TSD.TSD_IS_AKTIF, '0') = '1'
									AND TSD.MST_PEGAWAI_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
									AND (
										DATE_TRUNC('day', TO_TIMESTAMP('$tgl', 'DD-MM-YYYY HH24:MI:SS')) >= DATE_TRUNC('day', TSD.TSD_TGL_AWAL)
										AND DATE_TRUNC('day', TO_TIMESTAMP('$tgl', 'DD-MM-YYYY HH24:MI:SS')) <= DATE_TRUNC('day', TSD.TSD_TGL_AKHIR)
										)
								) > 0
							THEN 1
						ELSE 0
						END IS_AKTIF_SIP
				FROM MAP_FORMASI_DKT MFD
				INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
				WHERE COALESCE(MFD.MFDR_ISAKTIF, 0) = 1
					AND MPG.MPG_TIPE_PEGAWAI = '1'
					$where
				ORDER BY MPG.MPG_NAMA ASC
				) TBL_MFD
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function loadJadwalDokter($param) {
		$where = "";
		$tgl = !empty($param['tgl']) ? $param['tgl'] : date('d-m-Y H:i:s');

		if (!empty($param['kode_pegawai'])) {
			$where .= " AND MPG.MPG_KODE = '" . $param['kode_pegawai'] . "' ";
		}

		$query = $this->db->query("
			SELECT 	MPG.MPG_KODE AS KODE_PEGAWAI
					,MPG.MPG_NAMA AS NAMA_PEGAWAI
					,MPD.MST_INSTALASI_MINS_KODE AS KODE_UNIT
					,MUI.MINS_NAMA AS NAMA_UNIT
					,MPD.MPDKR_HARI AS HARI
					,CASE WHEN TPD.TPDKR_ID IS NOT NULL
						THEN TO_CHAR(TPD.TPDKR_JAM_AWAL, 'HH24:MI:SS')
						ELSE TO_CHAR(MPD.MPDKR_JAM_AWAL, 'HH24:MI:SS')
						END JAM_AWAL
					,CASE WHEN TPD.TPDKR_ID IS NOT NULL
						THEN TO_CHAR(TPD.TPDKR_JAM_AKHIR, 'HH24:MI:SS')
						ELSE TO_CHAR(MPD.MPDKR_JAM_AKHIR, 'HH24:MI:SS')
						END JAM_AKHIR  	
					,CASE WHEN TO_CHAR(TO_DATE('$tgl','dd-mm-yyyy hh24:mi:ss'),'HH24MISS') between TO_CHAR(COALESCE(TPD.TPDKR_JAM_AWAL, MPD.MPDKR_JAM_AWAL), 'HH24MISS') and TO_CHAR(COALESCE(TPD.TPDKR_JAM_AKHIR, MPD.MPDKR_JAM_AKHIR), 'HH24MISS')
							THEN 1
							ELSE 0
							END IS_JADWAL  				
			FROM MAP_FORMASI_DKT MFD
			INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_PRAKTEK_DOKTER MPD ON MPD.MST_PEG_MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
				AND COALESCE(MPD.MPDKR_ISAKTIF, '0') = '1'
				AND LOWER(MPD.MPDKR_HARI) = TRIM(LOWER(TO_CHAR(TO_DATE('$tgl','dd-mm-yyyy hh24:mi:ss'), 'DAY', 'nls_date_language = INDONESIAN')))
			LEFT  JOIN TRANS_PRAKTEK_DOKTER TPD ON TPD.MST_INSTALASI_MINS_KODE = MPD.MST_INSTALASI_MINS_KODE
				AND DATE_TRUNC('day', TPD.TPDKR_TGL) = DATE_TRUNC('day', TO_TIMESTAMP('$tgl','dd-mm-yyyy hh24:mi:ss'))
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MPD.MST_INSTALASI_MINS_KODE	
			WHERE COALESCE(MFD.MFDR_ISAKTIF, '0') = '1'	
				AND COALESCE(MPG.MPG_ISAKTIF, '0') = '1'
				AND COALESCE(MPG.MPG_IS_MENINGGAL, '0') = '0' 
				$where
			ORDER BY MPG.MPG_NAMA ASC
				,TO_CHAR(COALESCE(TPD.TPDKR_JAM_AWAL, MPD.MPDKR_JAM_AWAL), 'HH24MISS')
				,TO_CHAR(COALESCE(TPD.TPDKR_JAM_AKHIR, MPD.MPDKR_JAM_AKHIR), 'HH24MISS') 			
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_tanggal_rencana($param) {
		$table = "";

		if (!empty($param['is_fast_track'])) {
			$table = " SELECT TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL";
		} else {
			$table = "SELECT CASE
							WHEN NOW() > (DATE_TRUNC('day', NOW()) + " . $param['max_time'] . " / 24)
								THEN TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS') + 2
							ELSE TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS') + 1
							END TANGGAL";
		}

		$query = $this->db->query("
            SELECT TO_CHAR(TANGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL
                    ,TO_CHAR(TANGGAL, 'DD-MM-YYYY') AS TANGGAL_RENCANA
                    ,TO_CHAR(TANGGAL, 'HH24:MI:SS') AS JAM_RENCANA
                    ,TO_CHAR(MHLN.MHLN_TANGGAL, 'DD-MM-YYYY') AS TANGGAL_LIBUR
                    ,RH.RHARI_KODE
                    ,CASE WHEN --RH.RHARI_KODE = '06' OR 
                        RH.RHARI_KODE = '07'
                        THEN 1
                        ELSE 0
                        END IS_WEEKEND
            FROM (
                    SELECT CASE 
                                    --WHEN RH.RHARI_KODE = '06'
                                    --        THEN CASE 
                                    --                        WHEN NOW() > (DATE_TRUNC('day', NOW()) + " . $param['max_time'] . " / 24)
                                    --                                THEN TB_TANGGAL.TANGGAL + 3
                                    --                        ELSE TB_TANGGAL.TANGGAL + 2
                                    --                        END
                                    WHEN RH.RHARI_KODE = '07'
                                            THEN CASE 
                                                            WHEN NOW() > (DATE_TRUNC('day', NOW()) + " . $param['max_time'] . " / 24)
                                                                    THEN TB_TANGGAL.TANGGAL + 2
                                                            ELSE TB_TANGGAL.TANGGAL + 1
                                                            END
                                    ELSE TANGGAL
                                    END TANGGAL
                    FROM (" . $table . ") TB_TANGGAL
                    INNER JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TB_TANGGAL.TANGGAL, 'D')
                    ) TBL
            LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON DATE_TRUNC('day', MHLN.MHLN_TANGGAL) = DATE_TRUNC('day', TBL.TANGGAL) AND COALESCE(MHLN.MHLN_ISAKTIF, '0') = '1'
            INNER JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL.TANGGAL, 'D')
        ");

		if ($query->num_rows() > 0) {
			$row = $query->row();
			if (!empty($row->TANGGAL_LIBUR) || $row->IS_WEEKEND == '1') {
				$param['tanggal'] = $row->TANGGAL;
				return $this->load_data_tanggal_rencana($param);
			} else {
				return $row;
			}
		} else {
			return FALSE;
		}
	}

	public function validateTglRencana($param = array()) {
		$jenis_op = !empty($param['jenis_op']) ? "'" . $param['jenis_op'] . "'" : "''";
		$jenis_wo = !empty($param['jenis_wo']) ? "'" . $param['jenis_wo'] . "'" : "''";
		$jam_maximum = str_replace(':', '', getStatusSettingGeneral('max_time_wo_operasi'));
		$jam_maximum_sedasi = str_replace(':', '', getStatusSettingGeneral('max_time_wo_sedasi'));

		if(empty(MIN_DAY_WO_OPERASI)){
			$query = $this->db->query("
				SELECT TO_CHAR(TBL_TGL.TGL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL
					,TO_CHAR(TBL_TGL.TGL, 'DD-MM-YYYY') AS TANGGAL_RENCANA
					,TO_CHAR(TBL_TGL.TGL, 'HH24:MI:SS') AS JAM_RENCANA
					,TO_CHAR(MHLN.MHLN_TANGGAL, 'DD-MM-YYYY') AS TANGGAL_LIBUR
					,CASE 
						WHEN RH.RHARI_KODE = '06' OR RH.RHARI_KODE = '07'
							THEN 1
						ELSE 0
						END IS_WEEKEND
				FROM (
					SELECT TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS') AS TGL
					) TBL_TGL
				INNER JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL_TGL.TGL, 'D')
				LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON DATE_TRUNC('day', MHLN.MHLN_TANGGAL) = DATE_TRUNC('day', TBL_TGL.TGL)
					AND COALESCE(MHLN.MHLN_ISAKTIF, '0') = '1'
			");
		}else if(!empty($param['is_fast_track'])){
			$query = $this->db->query("
				SELECT TO_CHAR(TBL_TGL.TGL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL
					,TO_CHAR(TBL_TGL.TGL, 'DD-MM-YYYY') AS TANGGAL_RENCANA
					,TO_CHAR(TBL_TGL.TGL, 'HH24:MI:SS') AS JAM_RENCANA
					,TO_CHAR(MHLN.MHLN_TANGGAL, 'DD-MM-YYYY') AS TANGGAL_LIBUR
					,CASE
						WHEN RH.RHARI_KODE = '06' OR RH.RHARI_KODE = '07'
							THEN 1
						ELSE 0
						END IS_WEEKEND
				FROM (
					SELECT TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS') + '".MIN_DAY_WO_OPERASI."' AS TGL
					) TBL_TGL
				INNER JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL_TGL.TGL, 'D')
				LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON DATE_TRUNC('day', MHLN.MHLN_TANGGAL) = DATE_TRUNC('day', TBL_TGL.TGL)
					AND COALESCE(MHLN.MHLN_ISAKTIF, '0') = '1'
			");
		}else{
			$query = $this->db->query("
				SELECT TO_CHAR(TBL_TGL.TGL, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL
					,TO_CHAR(TBL_TGL.TGL, 'DD-MM-YYYY') AS TANGGAL_RENCANA
					,TO_CHAR(TBL_TGL.TGL, 'HH24:MI:SS') AS JAM_RENCANA
					,TO_CHAR(MHLN.MHLN_TANGGAL, 'DD-MM-YYYY') AS TANGGAL_LIBUR
					,CASE 
						WHEN RH.RHARI_KODE = '06' OR RH.RHARI_KODE = '07'
							THEN 1
						ELSE 0
						END IS_WEEKEND
				FROM (
					SELECT 
						CASE WHEN ($jenis_wo = ".JENIS_WO_OPERASI." AND $jenis_op != ".JENIS_OP_ELEKTIF.") AND TBL_CD.CURRENT_DATE < NOW() THEN TBL_CD.CURRENT_DATE
							WHEN ($jenis_wo = ".JENIS_WO_OPERASI." AND $jenis_op != ".JENIS_OP_ELEKTIF.") AND TBL_CD.CURRENT_DATE >= NOW() THEN NOW()
							ELSE 
								CASE WHEN TO_CHAR(TBL_CD.CURRENT_DATE, 'HH24MISS') >= 
									(CASE WHEN $jenis_wo = ".JENIS_WO_TINDAKAN." THEN $jam_maximum_sedasi 
										ELSE $jam_maximum 
									END) 
									THEN TBL_CD.PLAN_DATE + 2 
									ELSE TBL_CD.PLAN_DATE + 1 
								END
						END TGL 
					FROM (
						SELECT TO_DATE('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS') AS CURRENT_DATE
						,DATE_TRUNC('hour', TO_TIMESTAMP('" . $param['tanggal'] . "', 'DD-MM-YYYY HH24:MI:SS')) + INTERVAL '1 hour' AS PLAN_DATE
						) TBL_CD
					) TBL_TGL
				INNER JOIN REF_HARI RH ON RH.RHARI_KODE_DB = TO_CHAR(TBL_TGL.TGL, 'D')
				LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON DATE_TRUNC('day', MHLN.MHLN_TANGGAL) = DATE_TRUNC('day', TBL_TGL.TGL)
					AND COALESCE(MHLN.MHLN_ISAKTIF, '0') = '1'
			");
			
		}

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	public function load_data_kepala_ruang($param) {
		$where = "";

		if (!empty($param['kode_ruang'])) {
			$where .= " AND MR.MSR_KODE = '" . $param['kode_ruang'] . "' ";
		}
		if (!empty($param['kode_unit_instalasi'])) {
			$where .= " AND MUI.MINS_KODE = '" . $param['kode_unit_instalasi'] . "' ";
		}

		$query = $this->db->query("
			SELECT MUI.MINS_KODE AS KODE_UNIT
				,MUI.MINS_NAMA AS NAMA_UNIT
				,MR.MSR_KODE AS KODE_RUANG
				,MR.MSR_NAMA AS NAMA_RUANG
				,COALESCE(MR.MST_PEGAWAI_MPG_KODE, MUI.MST_PEGAWAI_MPG_KODE_PJ) AS KODE_PEGAWAI
				,LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
			FROM MST_UNIT_INSTALASI MUI
			LEFT JOIN MST_RUANG MR ON MR.MST_UNIT_INST_MINS_KD_REF = MUI.MINS_KODE
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = COALESCE(MR.MST_PEGAWAI_MPG_KODE, MUI.MST_PEGAWAI_MPG_KODE_PJ)
			WHERE COALESCE(MUI.MINS_ISAKTIF, '0') = '1'
				$where
			ORDER BY MPG.MPG_NAMA ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function validitasWoOperasiRajal($param = array()) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		$query = $this->db->query("
			SELECT TKP.TKPAS_ID AS KODE_KUNJUNGAN
				,TKP.TKPAS_NOREG AS NOREG
				,TKP.TKPAS_NOREG_ASAL AS NOREG_ASAL
			FROM TRANS_KUNJ_PASIEN TKP
			WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
				AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '" . JNS_PLY_JALAN . "'
				AND SUBSTR(TKP.TKPAS_NOREG_ASAL, 0, 2) = '" . JNS_PLY_INAP . "'
				$where
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function validitasWoOperasi($param) {
		$where = "";

		if (!empty($param['norm'])) {
			$where .= " AND TWO.TWOPR_NOMR = '" . $param['norm'] . "' ";
		}
		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}
		if (!empty($param['tanggal_daftar'])) {
			$where .= "  AND TO_CHAR(COALESCE(TJO.TJOPR_TGL_DAFTAR, TWO.TWOPR_TGL_ORDER), 'DD-MM-YYYY') = '" . $param['tanggal_daftar'] . "' ";
		}
		if (!empty($param['tanggal_rencana'])) {
			$where .= "  AND TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'DD-MM-YYYY') = '" . $param['tanggal_rencana'] . "' ";
		}

		if (!empty($param['exclude_kode_wo'])) {
			$where .= " AND TWO.TWOPR_ID <> '" . $param['exclude_kode_wo'] . "' ";
		}

		if (!empty($param['jenis_wo'])) {
			$where .= "AND TWO.TWOPR_JENIS_WO = '" . $param['jenis_wo'] . "' ";
		}

		$query = $this->db->query("
			SELECT TWO.TWOPR_ID AS KODE_TRANSAKSI_WO
					,TWO.TWOPR_NOREG AS NOREG_PERUJUK
					,MUIP.MINS_NAMA AS NAMA_UNIT_INSTALASI_PERUJUK
					,TO_CHAR(COALESCE(TJO.TJOPR_TGL_DAFTAR, TWO.TWOPR_TGL_ORDER), 'DD-MM-YYYY HH24:MI:SS') AS TGL_DAFTAR
					,TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MULAI_RENCANA
					,TJO.TJOPR_DIAGNOSA AS DIAGNOSA
					,MICD9.ICD9CM_KETERANGAN AS KETERANGAN_ICD9
					,RSAO.RSAO_NAMA AS NAMA_STATUS_ANS
					,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
					,MKR.MKRWT_NAMA AS NAMA_KAMAR
					,LTRIM(MPGOPR.MPG_GELAR_DEPAN || ' ' || MPGOPR.MPG_NAMA || ' ' || MPGOPR.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_OPR
					,LTRIM(MPGANES.MPG_GELAR_DEPAN || ' ' || MPGANES.MPG_NAMA || ' ' || MPGANES.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_ANES
					,LTRIM(MPGKEPRU.MPG_GELAR_DEPAN || ' ' || MPGKEPRU.MPG_NAMA || ' ' || MPGKEPRU.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI_KEPRU
					,CASE 
						WHEN TWO.TWOPR_STATUS = '1'
							THEN 'Order'
						WHEN TWO.TWOPR_STATUS = '2'
							THEN 'Jadwal'
						WHEN TWO.TWOPR_STATUS = '3'
							THEN 'Selesai'
						END NAMA_STATUS_WO
				FROM TRANS_KUNJ_PASIEN TKP
				INNER JOIN TRANS_WO_OPERASI TWO ON TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
				INNER JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
				LEFT JOIN MST_ICD9CM MICD9 ON MICD9.ICD9CM_KODE = TJO.MST_ICD9CM_ICD9CM_KODE
				LEFT JOIN REF_STATUS_ANESTESI_OPR RSAO ON RSAO.RSAO_KODE = TWO.TWOPR_STATUS_ANESTESI
				LEFT JOIN MST_UNIT_INSTALASI MUIP ON MUIP.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = COALESCE(TJO.MST_UNIT_INST_MINS_KODE, TWO.MST_UNIT_INSTALASI_MINS_KODE1)
				LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = COALESCE(TJO.MST_KMR_RWT_MKRWT_KODE, TWO.MST_KAMAR_RAWAT_MKRWT_KODE)
				LEFT JOIN MST_PEGAWAI MPGOPR ON MPGOPR.MPG_KODE = TWO.MST_MPG_PEG_MPG_KD_OPR
				LEFT JOIN MST_PEGAWAI MPGANES ON MPGANES.MPG_KODE = TWO.MST_MPG_PEG_MPG_KD_ANES
				LEFT JOIN MST_PEGAWAI MPGKEPRU ON MPGKEPRU.MPG_KODE = TWO.MST_MPG_PEG_MPG_KD_KEPRU
				WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = 0
					AND COALESCE(TWO.TWOPR_IS_BATAL, '0') = 0
					AND TWO.TWOPR_STATUS <> '3'
					$where

        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_check_work_order_operasi($param) {
		$where = "";

		if (!empty($param['kode_kunjungan'])) {
			$where .= " AND TKP.TKPAS_ID = '" . $param['kode_kunjungan'] . "' ";
		}

		if (!empty($param['tanggal_daftar'])) {
			$where .= "  AND TO_CHAR(TWO.TWOPR_TGL_ORDER, 'DD-MM-YYYY') = '" . $param['tanggal_daftar'] . "' ";
		}

		if (!empty($param['jenis_wo'])) {
			$where .= " AND TWO.TWOPR_JENIS_WO = '" . $param['jenis_wo'] . "' ";
		}

		if (!empty($param['kode_wo'])) {
			$where .= " AND TWO.TWOPR_ID <> '" . $param['kode_wo'] . "' ";
		}

		$query = $this->db->query("
            SELECT  TWO.TWOPR_ID AS KODE_WO
                    ,CASE 
                            WHEN TWO.TWOPR_STATUS = '1'
                                    THEN 1
                            ELSE 0
                            END KODE_STATUS_WO
                    ,CASE 
                            WHEN TWO.TWOPR_STATUS = '1'
                                    THEN 'Order'
                            WHEN TWO.TWOPR_STATUS = '2'
                                    THEN 'Jadwal'
                            WHEN TWO.TWOPR_STATUS = '3'
                                    THEN 'Selesai'
                            END NAMA_STATUS_WO
            FROM TRANS_KUNJ_PASIEN TKP
            INNER JOIN TRANS_WO_OPERASI TWO ON TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = 0
                    AND COALESCE(TWO.TWOPR_IS_BATAL, '0') = 0 
                    AND TWO.TWOPR_STATUS <> '3' " . $where . "

        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function save_work_order_operasi($post) {
		$response = array(
			'sukses' => FALSE,
			'msg' => '',
			'kode_wo' => ''
		);
		$karu = array();

		if (!empty($post['input_kode_ruang_asal_op'])) {
			$query_karu = $this->db->query("SELECT MU.MU_USERID AS USER_ID
										,MU.MU_USERNAME AS USERNAME 
								FROM MST_RUANG MR
								JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MR.MST_PEGAWAI_MPG_KODE
								JOIN MST_USER MU ON MU.MST_PEG_MPG_KODE = MP.MPG_KODE
								WHERE MR.MSR_KODE = '". $post['input_kode_ruang_asal_op'] . "'");

			if ($query_karu->num_rows() > 0) {
				foreach ($query_karu->result() as $value) {
					$karu[] = $value->USER_ID;
				}
			}
		}
		if (!empty($post['input_kode_trans_wo_op']) && empty($this->isAdmin) &&
			!(!empty($karu) && in_array($this->session->userdata('userid'), $karu))) {
			$work_order = $this->db->query("
				SELECT TWO.TWOPR_USERINSERT AS USER_ID
					,MU.MU_USERNAME AS USERNAME
				FROM TRANS_WO_OPERASI TWO
				INNER JOIN MST_USER MU ON MU.MU_USERID = TWO.TWOPR_USERINSERT
				WHERE TWO.TWOPR_ID = '" . $post['input_kode_trans_wo_op'] . "'
			");
			if ($work_order->num_rows() > 0) {
				$work_order = $work_order->row();
				if ($work_order->USER_ID != $this->session->userdata('userid')) {
					$response['msg'] .= 'Anda tidak dapat mengubah order wo operasi ini. <br>Perubahan data hanya dapat dilakukan oleh <b>user login: ' . $work_order->USERNAME . '</b><br>';
				}
			}
		}

		$this->db->trans_begin();
		$kode_trans_wo = !empty($post['input_kode_trans_wo_op']) ? $post['input_kode_trans_wo_op'] : $this->ora_get_sequence('SC_TRANS_WO_OPERASI');

		if (empty($response['msg'])) {
			$tglRencana = "to_date('" . $post['input_tanggal_rencana_op'] . ' ' . $post['input_jam_rencana_op'] . "', 'dd-mm-yyyy hh24:MI:SS')";
			$tglRencanaSelesai = "to_date('" . $post['input_tanggal_rencana_selesai_op'] . ' ' . $post['input_jam_rencana_selesai_op'] . "', 'dd-mm-yyyy hh24:MI:SS')";

			$this->db->set('twopr_tgl_mulai_rencana', $tglRencana, FALSE);
			$this->db->set('twopr_tgl_selesai_rencana', $tglRencanaSelesai, FALSE);
			$this->db->set('mst_unit_instalasi_mins_kode', $post['input_kode_ruang_asal_op']);
			$this->db->set('trans_ruang_rawat_trrwt_id', $post['input_kode_trans_ruang_asal_op']);
			$this->db->set('mst_unit_instalasi_mins_kode1', $post['input_kode_unit_instalasi_op']);
			$this->db->set('mst_ruang_msr_kode', $post['slct_kode_ruang_op']);
			$this->db->set('mst_kamar_rawat_mkrwt_kode', $post['slct_kode_kamar_op']);
			$this->db->set('ref_kelas_rkls_kode', $post['slct_kode_kelas_op']);
			$this->db->set('twopr_status_anestesi', $post['slct_gala_op']);
			$this->db->set('twopr_is_setuju_dkt_opr', !empty($post['slct_verif_dokter_operator_op']) ? '1' : '0');
			$this->db->set('twopr_is_setuju_dkt_anes', !empty($post['slct_verif_dokter_anestesi_op']) ? '1' : '0');
			$this->db->set('twopr_is_setuju_dkt_kepru', !empty($post['slct_verif_kepala_ruang_op']) ? '1' : '0');
			$this->db->set('mst_mpg_peg_mpg_kd_opr', $post['slct_verif_dokter_operator_op'] ?? '');
			$this->db->set('mst_mpg_peg_mpg_kd_anes', $post['slct_verif_dokter_anestesi_op'] ?? '');
			$this->db->set('mst_mpg_peg_mpg_kd_kepru', $post['slct_verif_kepala_ruang_op'] ?? '');
			$this->db->set('twopr_is_emergency', !empty($post['slct_jenis_op']) ? $post['slct_jenis_op'] : '0');
			$this->db->set('twopr_jenis_wo', !empty($post['rad_jenis_ruang']) ? $post['rad_jenis_ruang'] : '1');
			$this->db->set('twopr_ket_emergency', !empty($post['text_keterangan_emergency']) ? $post['text_keterangan_emergency'] : '');
			$this->db->set('twopr_lastupdate', 'NOW()', FALSE);
			$this->db->set('twopr_userupdate', $this->session->userdata('userid'));
			if (!empty($post['rad_jenis_ruang']) && $post['rad_jenis_ruang'] == '3') {
				$this->db->set('twopr_jenis_operasi', '5');
			}
			else if (substr($post['input_noreg_asal_op'], 0, 2) == JNS_PLY_INAP) {
				$this->db->set('twopr_jenis_operasi', '1');
			} else {
				$this->db->set('twopr_jenis_operasi', '4');
			}
			if (!empty($post['input_kode_trans_wo_op'])) {
				$this->db->where('twopr_id', $kode_trans_wo);
				$this->db->update('trans_wo_operasi');
			} else {
				$this->db->set('twopr_id', $kode_trans_wo, FALSE);
				$this->db->set('trans_kunj_pasien_tkpas_id', $post['input_kode_kunjungan_asal_op']);
				$this->db->set('twopr_noreg', $post['input_noreg_asal_op']);
				$this->db->set('twopr_nomr', $post['input_norm_asal_op']);
				$this->db->set('twopr_tgl_order', "to_date('" . $post['input_tanggal_daftar_op'] . ' ' . $post['input_jam_daftar_op'] . "', 'dd-mm-yyyy hh24:MI:SS')", FALSE);
				$this->db->set('twopr_is_verif', '3');
				$this->db->set('twopr_status', '1');
				$this->db->set('twopr_insertdate', 'NOW()', FALSE);
				$this->db->set('twopr_userinsert', $this->session->userdata('userid'));
				$this->db->set('tr_opclose_shift_ttockrs_id', NULL);
				$this->db->set('twopr_iscito', '0');
				$this->db->set('mst_user_mu_id', $this->session->userdata('userid'));
				$this->db->set('twopr_is_tambahan', '0');
				$this->db->set('twopr_is_batal', '0');
				$this->db->insert('trans_wo_operasi');
			}

			$this->db->set('tjopr_tgl_daftar', "to_date('" . $post['input_tanggal_daftar_op'] . ' ' . $post['input_jam_daftar_op'] . "', 'dd-mm-yyyy hh24:MI:SS')", FALSE);
			$this->db->set('tjopr_tgl_rencana', $tglRencana, FALSE);
			if (!empty($post['input_tanggal_rencana_selesai_op'])) {
				$this->db->set('tjopr_tgl_selesai_rencana', $tglRencanaSelesai, FALSE);
			}
			$this->db->set('mst_unit_inst_mins_kode', $post['input_kode_unit_instalasi_op']);
			$this->db->set('mst_ruang_msr_kode', $post['slct_kode_ruang_op']);
			$this->db->set('mst_kmr_rwt_mkrwt_kode', $post['slct_kode_kamar_op']);
			$this->db->set('ref_kelas_rkls_kode', $post['slct_kode_kelas_op']);
			$this->db->set('tjopr_diagnosa', $post['text_nama_diagnosa_op']);
			$this->db->set('mst_icd9cm_icd9cm_kode', $post['input_icd9_op']);
			$this->db->set('tjopr_lastupdate', 'NOW()', FALSE);
			$this->db->set('tjopr_userupdate', $this->session->userdata('userid'));
			if (!empty($post['input_kode_trans_wo_op'])) {
				$this->db->where('trans_wo_operasi_twopr_id', $kode_trans_wo);
				$this->db->update('trans_jadwal_operasi');
			} else {
				$this->db->set('tjopr_id', $this->ora_get_sequence('SC_TRANS_JADWAL_OPERASI'), FALSE);
				$this->db->set('trans_wo_operasi_twopr_id', $kode_trans_wo);
				$this->db->insert('trans_jadwal_operasi');
			}

			if (isset($post['kode_row_op'])) {

				$jml_tindakan = count($post['kode_row_op']);
				for ($i = 0; $i < $jml_tindakan; $i++) {
					$id = $post['kode_row_op'][$i];
					$kode_trans_tindakan = !empty($post['kode_trans_op'][$id]) ? $post['kode_trans_op'][$id] : $this->ora_get_sequence('SC_TRANS_TINDAKAN_OPERASI');

					if (!empty($post['input_kode_status_ubah_op'][$id]) && empty($pot['input_kode_status_batal_op'][$id])) {
//						$this->db->set('ttopr_tindakan_operasi', $post['input_nama_tindakan_op'][$id]);
						$this->db->set('ttopr_tindakan_operasi', $post['input_nama_produk_op'][$id]);
						$this->db->set('mst_order_opr_motopr_kode', $post['input_kode_estimasi_waktu_op'][$id]);
						$this->db->set('ttopr_estimasi_waktu', $post['input_estimasi_waktu_op'][$id]);
						$this->db->set('mst_produk_mpro_kode', $post['input_kode_produk_op'][$id]);
						$this->db->set('ttopr_is_cito', isset($post['cbx_status_cito_op'][$id]) ? '1' : '0');
						$this->db->set('ttopr_status_batal', $post['slct_kode_status_batal_op'][$id] ?? '0');
						$this->db->set('ttopr_lastupdate', 'NOW()', FALSE);
						$this->db->set('ttopr_userupdate', $this->session->userdata('userid'));
						if (!empty($post['slct_kode_status_batal_op'][$id])) {
							$this->db->set('ref_alasan_rals_kode', $post['slct_kode_alasan_batal_op'][$id] ?? '');
							$this->db->set('ttopr_ket_batal', isset($post['input_ket_batal_op'][$id]) ? ($post['input_ket_batal_op'][$id]) : '');
							$this->db->set('ttopr_bataldate', 'NOW()', FALSE);
							$this->db->set('ttopr_userbatal', $this->session->userdata('userid'));
						}
						if (!empty($post['kode_trans_op'][$id])) {
							$this->db->where('ttopr_id', $kode_trans_tindakan);
							$this->db->update('trans_tindakan_operasi');
						} else {
							$this->db->set('ttopr_id', $kode_trans_tindakan, FALSE);
							$this->db->set('trans_wo_operasi_twopr_id', $kode_trans_wo);
							$this->db->set('ttopr_insertdate', 'NOW()', FALSE);
							$this->db->set('ttopr_userinsert', $this->session->userdata('userid'));
							$this->db->set('ttopr_is_verif', '3');
							$this->db->set('ttopr_is_wo', '1');
							$this->db->insert('trans_tindakan_operasi');
						}

						if (isset($post['kode_trans_team_op'][$id])) {
							$jml_perangkat = count($post['kode_trans_team_op'][$id]);
							for ($j = 0; $j < $jml_perangkat; $j++) {
								if (!empty($post['input_lead_op'][$id][$j])) {
									$this->db->set('tpopr_is_lead_operator', NULL);
									$this->db->set('tpopr_lastupdate', 'NOW()', FALSE);
									$this->db->set('tpopr_userupdate', $this->session->userdata('userid'));
									$this->db->where('tpopr_is_lead_operator', '1');
									$this->db->where('trans_wo_operasi_twopr_id', $kode_trans_wo);
									$this->db->update('trans_perangkat_operasi');
								}
								$this->db->set('ref_frm_tind_rftind_kode', $post['slct_kode_posisi_op'][$id][$j]);
								$this->db->set('mst_peg_mpg_kode', $post['slct_kode_dokter_op'][$id][$j]);
								$this->db->set('tpopr_is_lead_operator', !empty($post['input_lead_op'][$id][$j]) ? '1' : NULL);
								$this->db->set('tpopr_status_batal', $post['slct_kode_status_batal_op'][$id] ?? '0');
								$this->db->set('tpopr_lastupdate', 'NOW()', FALSE);
								$this->db->set('tpopr_userupdate', $this->session->userdata('userid'));
								if (!empty($post['slct_kode_status_batal_op'][$id])) {
									$this->db->set('ref_alasan_rals_kode', $post['slct_kode_alasan_batal_op'][$id] ?? '');
									$this->db->set('tpopr_ket_batal', $post['input_ket_batal_op'][$id] ?? '');
									$this->db->set('tpopr_bataldate', 'NOW()', FALSE);
									$this->db->set('tpopr_userbatal', $this->session->userdata('userid'));
								}
								if (!empty($post['kode_trans_team_op'][$id][$j])) {
									$this->db->where('tpopr_id', $post['kode_trans_team_op'][$id][$j]);
									$this->db->update('trans_perangkat_operasi');
								} else {
									$this->db->set('tpopr_id', $this->ora_get_sequence('SC_TRANS_PERANGKAT_OPERASI'), FALSE);
									$this->db->set('trans_wo_operasi_twopr_id', $kode_trans_wo);
									$this->db->set('tpopr_jns_perangkat', '1');
									$this->db->set('tpopr_insertdate', 'NOW()', FALSE);
									$this->db->set('tpopr_userinsert', $this->session->userdata('userid'));
									$this->db->set('trans_tind_opr_ttopr_id', $kode_trans_tindakan);
									$this->db->insert('trans_perangkat_operasi');
								}
							}
						}
					}
				}
			}

			if (isset($post['input_hapus_dokter_op'])) {
				foreach ($post['input_hapus_dokter_op'] as $value) {
					$this->db->where('tpopr_id', $value);
					$this->db->delete('TRANS_PERANGKAT_OPERASI');
				}
			}

			if (isset($post['input_old_kode_trans_wo_op']) && isset($post['input_is_ambil_op']) && $post['input_is_ambil_op'] === '1') {
				$this->db->set('twopr_is_batal', "1");
				$this->db->set('twopr_bataldate', "NOW()", FALSE);
				$this->db->set('twopr_userbatal', $this->session->userdata('userid'));
				$this->db->set('twopr_ket_batal', "By sistem");
				$this->db->where('twopr_id', $post['input_old_kode_trans_wo_op']);
				$this->db->update('trans_wo_operasi');
				if ($this->db->affected_rows() > 0) {
					$this->db->set('ttopr_bataldate', "NOW()", FALSE);
					$this->db->set('ttopr_status_batal', "1");
					$this->db->set('ttopr_userbatal', $this->session->userdata('userid'));
					$this->db->where('trans_wo_operasi_twopr_id', $post['input_old_kode_trans_wo_op']);
					$this->db->update('trans_tindakan_operasi');
					if ($this->db->affected_rows() < 1) {
						$response['sukses'] = FALSE;
					}
				} else {
					$response['sukses'] = FALSE;
				}
			}
		}

		if ($this->db->trans_status() === TRUE) {
			$this->db->trans_commit();
			$response['sukses'] = TRUE;
			$response['kode_wo'] = $kode_trans_wo;
			$response['msg'] .= '<b>Data berhasil disimpan/diubah</b>';
		} else {
			$this->db->trans_rollback();
			$response['msg'] .= '<b>Data gagal disimpan/diubah</b>';
		}
		return $response;
	}

	public function load_data_work_order_operasi($param) {
		$where = "";

		if (!empty($param['kode_wo'])) {
			$where .= " AND TWO.TWOPR_ID  = '" . $param['kode_wo'] . "' ";
		}

		$query = $this->db->query("
            SELECT TWO.TWOPR_NOREG AS NOREG_ASAL
				,TWO.TWOPR_NOMR AS NORM_ASAL
				,TWO.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN_ASAL
				,TWO.TRANS_RUANG_RAWAT_TRRWT_ID AS KODE_RUANG_RAWAT_ASAL
				,TWO.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_ASAL
				,TWO.TWOPR_ID AS KODE_WO
				,TJO.TJOPR_ID AS KODE_JADWAL
				,TO_CHAR(COALESCE(TJO.TJOPR_TGL_DAFTAR, TWO.TWOPR_TGL_ORDER), 'DD-MM-YYYY') AS TANGGAL_DAFTAR
				,TO_CHAR(COALESCE(TJO.TJOPR_TGL_DAFTAR, TWO.TWOPR_TGL_ORDER), 'HH24:MI:SS') AS JAM_DAFTAR
				,TO_CHAR(COALESCE(TJO.TJOPR_TGL_RENCANA, TWO.TWOPR_TGL_ORDER), 'DD-MM-YYYY') AS TANGGAL_RENCANA
				,TO_CHAR(COALESCE(TJO.TJOPR_TGL_RENCANA, TWO.TWOPR_TGL_ORDER), 'HH24:MI:SS') AS JAM_RENCANA
				,TO_CHAR(TJO.TJOPR_TGL_SELESAI_RENCANA, 'DD-MM-YYYY') AS TANGGAL_RENCANA_SELESAI
				,TO_CHAR(TJO.TJOPR_TGL_SELESAI_RENCANA, 'HH24:MI:SS') AS JAM_RENCANA_SELESAI
                ,ROUND((TJO.TJOPR_TGL_SELESAI_RENCANA - TJO.TJOPR_TGL_RENCANA) * 1440, -1) AS DURASI
				,INITCAP(TJO.TJOPR_DIAGNOSA) AS NAMA_DIAGNOSA
				,TJO.MST_ICD9CM_ICD9CM_KODE AS KODE_ICD9CM
				,MICD9.ICD9CM_KETERANGAN AS KET_ICD9CM
				,TWO.TWOPR_STATUS_ANESTESI AS STATUS_ANESTESI
				,TWO.MST_UNIT_INSTALASI_MINS_KODE1 AS KODE_UNIT
                ,MUI.MINS_NAMA AS KET_UNIT
				,TWO.MST_RUANG_MSR_KODE AS KODE_RUANG
				,TWO.MST_KAMAR_RAWAT_MKRWT_KODE AS KODE_KAMAR
				,COALESCE(MJKO.MJKOPR_IS_TOLERANSI, 0) AS IS_TOLERANSI
				,CASE 
					WHEN MJKO.MJKOPR_KODE IS NOT NULL
						THEN TO_CHAR(MJKO.MJKOPR_JAM_MULAI, 'HH24:MI:SS') || '-' || TO_CHAR(MJKO.MJKOPR_JAM_AKHIR, 'HH24:MI:SS')
					ELSE NULL
					END JADWAL_KAMAR
				,TWO.REF_KELAS_RKLS_KODE AS KODE_KELAS
				,COALESCE(TWO.TWOPR_IS_SETUJU_DKT_OPR, 0) AS IS_VERIF_OPERATOR
				,COALESCE(TWO.TWOPR_IS_SETUJU_DKT_ANES, 0) AS IS_VERIF_ANESTESI
				,COALESCE(TWO.TWOPR_IS_SETUJU_DKT_KEPRU, 0) AS IS_VERIF_KEPALA_RUANG
				,TWO.MST_MPG_PEG_MPG_KD_OPR AS KODE_DOKTER_OPERATOR
				,LTRIM(MPG_OPR.MPG_GELAR_DEPAN || ' ' || MPG_OPR.MPG_NAMA || ' ' || MPG_OPR.MPG_GELAR_BELAKANG) AS NAMA_DOKTER_OPERATOR
				,TWO.MST_MPG_PEG_MPG_KD_ANES AS KODE_DOKTER_ANESTESI
				,LTRIM(MPG_ANES.MPG_GELAR_DEPAN || ' ' || MPG_ANES.MPG_NAMA || ' ' || MPG_ANES.MPG_GELAR_BELAKANG) AS NAMA_DOKTER_ANESTESI
				,TWO.MST_MPG_PEG_MPG_KD_KEPRU AS KODE_KEPALA_RUANG
				,TWO.TWOPR_STATUS AS KODE_STATUS_WO
				,COALESCE(TWO.TWOPR_IS_BATAL, '0') AS IS_BATAL
				,COALESCE(TWO.TWOPR_IS_EMERGENCY, '0') AS IS_EMERGENCY
				,CASE 
					WHEN TWO.TWOPR_IS_EMERGENCY = '0' THEN 'Tindakan Elektif'
					WHEN TWO.TWOPR_IS_EMERGENCY = '1' THEN 'Tindakan Emergensi'
					WHEN TWO.TWOPR_IS_EMERGENCY = '2' THEN 'Tindakan Resusitasi'
					WHEN TWO.TWOPR_IS_EMERGENCY = '3' THEN 'Tindakan Urgensi'
					WHEN TWO.TWOPR_IS_EMERGENCY = '4' THEN 'Tindakan Semi Urgensi'
				END AS KET_IS_EMERGENCY
				,TWO.TWOPR_KET_EMERGENCY AS KET_EMERGENCY
				,TWO.TWOPR_JENIS_WO AS JENIS_WO
			FROM TRANS_WO_OPERASI TWO
			LEFT JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
			LEFT JOIN MST_ICD9CM MICD9 ON MICD9.ICD9CM_KODE = TJO.MST_ICD9CM_ICD9CM_KODE
			LEFT JOIN MST_JADWAL_KAMAR_OPR MJKO ON MJKO.MST_KMR_RWT_MKRWT_KODE = TWO.MST_KAMAR_RAWAT_MKRWT_KODE
				AND COALESCE(MJKO.MJKOPR_ISAKTIF, 0) = 1
				AND (
					COALESCE(TJO.TJOPR_TGL_DAFTAR, TWO.TWOPR_TGL_ORDER) >= MJKO.MJKOPR_TGL_AWAL
					AND COALESCE(TJO.TJOPR_TGL_DAFTAR, TWO.TWOPR_TGL_ORDER) <= MJKO.MJKOPR_TGL_AKHIR
					)
			LEFT JOIN MST_PEGAWAI MPG_OPR ON MPG_OPR.MPG_KODE = TWO.MST_MPG_PEG_MPG_KD_OPR
			LEFT JOIN MST_PEGAWAI MPG_ANES ON MPG_ANES.MPG_KODE = TWO.MST_MPG_PEG_MPG_KD_ANES
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE1
			WHERE 1=1 
			$where
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function load_data_formasi_work_order($param) {
		$where = "";

		if (!empty($param['kode_wo'])) {
			$where .= " AND TPO.TRANS_WO_OPERASI_TWOPR_ID = '" . $param['kode_wo'] . "' ";
		}

		$query = $this->db->query("
            SELECT TPO.TRANS_WO_OPERASI_TWOPR_ID
                    ,TPO.REF_FRM_TIND_RFTIND_KODE AS KODE_FORMASI
            FROM TRANS_PERANGKAT_OPERASI TPO
            WHERE TPO.TPOPR_JNS_PERANGKAT = '1' " . $where . "
            GROUP BY TPO.TRANS_WO_OPERASI_TWOPR_ID
                    ,TPO.REF_FRM_TIND_RFTIND_KODE
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

    public function load_data_tindakan_work_order_operasi($param) {
        $where = "";

        if (!empty($param['kode_wo'])) {
            $where .= " AND TTO.TRANS_WO_OPERASI_TWOPR_ID = '" . $param['kode_wo'] . "' ";
        }

        $query = $this->db->query("
            SELECT TTO.TRANS_WO_OPERASI_TWOPR_ID AS KODE_WO
                    ,TTO.TTOPR_ID AS KODE_TINDAKAN
                    ,TPO.TPOPR_ID AS KODE_PERANGKAT
                    ,'0' AS KODE_STATUS_UBAH
                    ,INITCAP(TTO.TTOPR_TINDAKAN_OPERASI) AS NAMA_TINDAKAN
                    ,TTO.MST_PRODUK_MPRO_KODE AS KODE_PRODUK
                    ,MPRO.MPRO_NAMA AS NAMA_PRODUK
                    ,TTO.MST_ORDER_OPR_MOTOPR_KODE AS KODE_ESTIMASI
                    ,TTO.TTOPR_ESTIMASI_WAKTU AS WAKTU_ESTIMASI
                    ,COALESCE(TTO.TTOPR_IS_CITO, 0) AS IS_CITO
                    ,TPO.REF_FRM_TIND_RFTIND_KODE AS KODE_FORMASI
                    ,TPO.MST_PEG_MPG_KODE AS KODE_DOKTER
                    ,COALESCE(TTO.TTOPR_STATUS_BATAL, 0) AS KODE_STATUS_BATAL
                    ,TTO.REF_ALASAN_RALS_KODE AS KODE_ALASAN_BATAL
                    ,TTO.TTOPR_KET_BATAL AS KET_BATAL
                    ,CASE 
                            WHEN COALESCE(TTO.TTOPR_STATUS_BATAL, 0) = 1
                                    THEN TTO.TTOPR_USERBATAL
                            ELSE CASE 
                                            WHEN TTO.TTOPR_USERUPDATE IS NOT NULL
                                                    THEN TTO.TTOPR_USERUPDATE
                                            ELSE TTO.TTOPR_USERINSERT
                                            END
                            END USER_ID
                    ,ROW_NUMBER() OVER (
                            PARTITION BY TTO.TTOPR_ID ORDER BY TTO.TTOPR_ID
                            ) AS NO_URUT
                    ,TPO.MST_PEG_MPG_KODE AS KODE_PEGAWAI
                    ,TPO.TPOPR_IS_LEAD_OPERATOR AS IS_LEAD
                    ,LTRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
            FROM TRANS_TINDAKAN_OPERASI TTO
            LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TTO.MST_PRODUK_MPRO_KODE
            LEFT JOIN TRANS_PERANGKAT_OPERASI TPO ON TPO.TRANS_TIND_OPR_TTOPR_ID = TTO.TTOPR_ID AND TPO.REF_FRM_TIND_RFTIND_KODE IN ('".RFTIND_KODE_OPERATOR."','".RFTIND_KODE_ANESTESI."')
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPO.MST_PEG_MPG_KODE
            WHERE TTO.TTOPR_TPPAS_ID IS NULL " . $where . "
            ORDER BY TTO.TTOPR_ID ASC
                    ,TPO.TPOPR_ID ASC
        ");

        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

	public function batalWoOperasi($param) {
		$response = array(
			'sukses' => TRUE,
			'msg' => ''
		);
		$karu = array();
		$userId = $this->session->userdata('userid');
		$kode_trans_wo = $param['kode_trans_wo'];

		if (!empty($param['kode_ruang_asal'])) {
			$query_karu = $this->db->query("SELECT MU.MU_USERID AS USER_ID
										,MU.MU_USERNAME AS USERNAME 
								FROM MST_RUANG MR
								JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MR.MST_PEGAWAI_MPG_KODE
								JOIN MST_USER MU ON MU.MST_PEG_MPG_KODE = MP.MPG_KODE
								WHERE MR.MSR_KODE = '". $param['kode_ruang_asal'] . "'");

			if ($query_karu->num_rows() > 0) {
				foreach ($query_karu->result() as $value) {
					$karu[] = $value->USER_ID;
				}	
			}
		}
		
		$data_wo = $this->db->query("
			SELECT TWO.TWOPR_USERINSERT AS USER_ID
					,MU.MU_USERNAME AS USERNAME 
			FROM TRANS_WO_OPERASI TWO 
			INNER JOIN MST_USER MU ON MU.MU_USERID = TWO.TWOPR_USERINSERT
			WHERE TWO.TWOPR_ID = '". $kode_trans_wo ."'
		")->row();

		$this->db->trans_begin();
		if (
			$data_wo->USER_ID == $userId
			|| (!empty($karu) && in_array($userId, $karu))
			|| !empty($this->isAdmin)
		) {
			$this->db->set('ref_alasan_rals_kode', $param['alasan_batal']);
			$this->db->set('twopr_ket_batal', $param['ket_batal']);
			$this->db->set('twopr_bataldate', "NOW()", FALSE);
			$this->db->set('twopr_is_batal', "1");
			$this->db->set('twopr_userbatal', $this->session->userdata('userid'));
			$this->db->where('twopr_id', $kode_trans_wo);
			$this->db->update('trans_wo_operasi');
			if ($this->db->affected_rows() > 0) {
				$this->db->set('ttopr_bataldate', "NOW()", FALSE);
				$this->db->set('ttopr_status_batal', "1");
				$this->db->set('ttopr_userbatal', $this->session->userdata('userid'));
				$this->db->where('trans_wo_operasi_twopr_id', $kode_trans_wo);
				$this->db->update('trans_tindakan_operasi');
				if ($this->db->affected_rows() < 1) {
					$response['sukses'] = FALSE;
				}
			} else {
				$response['sukses'] = FALSE;
			}
		} else {
			$response['sukses'] = FALSE;
			$response['msg'] .= 'Anda tidak dapat membatalkan order wo operasi ini. <br>Perubahan data hanya dapat dilakukan oleh <b>user login: ' . $data_wo->USERNAME . '</b><br>';
		}

		if ($this->db->trans_status() === TRUE && $response['sukses'] == TRUE) {
			$this->db->trans_commit();
			$response['msg'] .= '<b>Data berhasil disimpan/diubah</b>';
			return $response;
		} else {
			$this->db->trans_rollback();
			$response['msg'] .= '<b>Data gagal disimpan/diubah</b>';
			return $response;
		}
	}

	function checkJadwalOperasi($param) {
		$where = '';

		if (!empty($param['kode_jadwal'])) {
			$where .= " AND TJOP.TJOPR_ID != '" . $param['kode_jadwal'] ."'";
		}

		$sql = "SELECT
					TO_CHAR(TJOP.TJOPR_TGL_RENCANA,'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA_MULAI,
					TO_CHAR(TJOP.TJOPR_TGL_SELESAI_RENCANA,'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA_SELESAI,
					TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS DOKTER_OPERATOR
				FROM TRANS_JADWAL_OPERASI TJOP
				JOIN TRANS_WO_OPERASI TWOP ON TWOP.TWOPR_ID = TJOP.TRANS_WO_OPERASI_TWOPR_ID
				JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TWOP.MST_MPG_PEG_MPG_KD_OPR
				WHERE TJOP.MST_KMR_RWT_MKRWT_KODE = '".$param['kamar_operasi']."'
				AND TJOP.TJOPR_TGL_RENCANA < TO_DATE('".$param['tgl_akhir']."','DD-MM-YYYY HH24:MI:SS')
				AND TJOP.TJOPR_TGL_SELESAI_RENCANA > TO_DATE('".$param['tgl_awal']."','DD-MM-YYYY HH24:MI:SS')
				AND TWOP.TWOPR_IS_BATAL = '0'
				$where";

		$response = $this->db->query($sql)->result();
		return $response;
	}

	function checkJadwalOperasiDokter($param) {
		$where = '';

		if (!empty($param['kode_jadwal'])) {
			$where .= " AND TJO.TJOPR_ID != '" . $param['kode_jadwal'] ."'";
		}

		if (!empty($param['kode_dokter'])) {
			if(is_array($param['kode_dokter'])){
				$where .= " AND TPO.MST_PEG_MPG_KODE IN ('" . implode("','", $param['kode_dokter']) . "') ";
			}else{
				$where .= " AND TPO.MST_PEG_MPG_KODE = '".$param['kode_dokter']."' ";
			}
		}

		$sql = "SELECT DISTINCT TO_CHAR(TJO.TJOPR_TGL_RENCANA,'DD-MM-YYYY') AS TGL_RENCANA_MULAI,
					TO_CHAR(TJO.TJOPR_TGL_RENCANA,'HH24:MI') AS JAM_RENCANA_MULAI,
					TO_CHAR(TJO.TJOPR_TGL_SELESAI_RENCANA,'DD-MM-YYYY') AS TGL_RENCANA_SELESAI,
					TO_CHAR(TJO.TJOPR_TGL_SELESAI_RENCANA,'HH24:MI') AS JAM_RENCANA_SELESAI,
					TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS DOKTER_OPERATOR,
					MR.MSR_NAMA AS RUANG_OPERASI,
					MKR.MKRWT_NAMA AS KAMAR_OPERASI
				FROM TRANS_WO_OPERASI TWO
				JOIN TRANS_PERANGKAT_OPERASI TPO ON TPO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
				JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
				JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPO.MST_PEG_MPG_KODE
				LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TJO.MST_RUANG_MSR_KODE
				LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TJO.MST_KMR_RWT_MKRWT_KODE
				WHERE TWO.TWOPR_IS_BATAL = '0'
				AND TPO.TPOPR_STATUS_BATAL = '0'
				AND TJO.TJOPR_TGL_RENCANA < TO_DATE('".$param['tgl_akhir']."','DD-MM-YYYY HH24:MI:SS')
				AND TJO.TJOPR_TGL_SELESAI_RENCANA > TO_DATE('".$param['tgl_awal']."','DD-MM-YYYY HH24:MI:SS')
				$where
				ORDER BY TGL_RENCANA_MULAI, JAM_RENCANA_MULAI";

		$response = $this->db->query($sql)->result();
		return $response;
	}

	/**
	 * fungsi load kode ruang rawat
	 */
	function getKodeRuangRawat($idKunjungan, $akses) {
		$fungsiRuang = '';
		if ($akses === false) {
			$fungsiRuang = " AND REF_FUNGSI_RUANG_RFR_KODE <> '3' ";
		}
		$query = $this->db->query("
            SELECT COALESCE(TRR.MST_RUANG_MSR_KODE, TKP.MST_UNIT_INSTALASI_MINS_KODE) KODE_INSTALASI 
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            WHERE TKP.TKPAS_ID = '$idKunjungan' 
            AND COALESCE(TRR.TRRWT_ID,0) = (
                SELECT COALESCE(MAX(TRR2.TRRWT_ID),0) 
                FROM TRANS_RUANG_RAWAT TRR2
                LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR2.MST_RUANG_MSR_KODE
                WHERE TRR2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID 
                AND (TRR2.TRRWT_ISBATAL IS NULL OR TRR2.TRRWT_ISBATAL = '0')
               " . $fungsiRuang . " 
            )
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * FUNGSI LOAD DATA KUNJUNGAN
	 */
	public function loadDataKunjungan($idKunjungan, $akses) {
		$fungsiRuang = '';
		if ($akses === false) {
			$fungsiRuang = " AND REF_FUNGSI_RUANG_RFR_KODE <> '3' ";
		}

		$query = $this->db->query("
			SELECT TKPAS_ID
				,TKPAS_NOREG
				,TKP.MST_PEGAWAI_MPG_KODE AS PEGAWAI_TINDAKAN
				,TKP.MST_PEGAWAI_MPG_KODE AS KODE_DOKTER_KUNJUNGAN
				,(
					SELECT LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)
					FROM MST_PEGAWAI MPG
					WHERE MPG.MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
					) AS NAMA_DOKTER_KUNJUNGAN
				,TKP.TKPAS_ISMELAHIRKAN
				,TKP.TKPAS_STATUS_PRIVASI
				,TKP.TKPAS_IS_PRIVASI
				,TO_CHAR(TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG
				,TO_CHAR(TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG
				,TKPAS_NOMR
				,INITCAP(MP.MPAS_NAMA) AS MPAS_NAMA
				,MP.MPAS_NAMA_SUTRI
				,MP.MPAS_UMUR_PERKIRAAN
				,MP.MPAS_TGL_LHR
				,MP.MPAS_GENDER
				,MP.MPAS_NOTELP
				,MP.MPAS_STATUS_WNI
				,MP.MPAS_ALAMAT
				,MP.MPAS_RT
				,MP.MPAS_RW
				,MP.MPAS_KODEPOS
				,MP.MPAS_NAMA_IBU
				,MP.MPAS_NAMA_AYAH
				,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TGL_LHR
				,(EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR))*12 + EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR)))::INTEGER AS BULAN
				,RGD_KODE
				,RGD_NAMA
				,(
					SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ', ' ORDER BY TCB.REF_CR_BYR_RCB_KODE ASC)
					FROM TRANS_CARA_BAYAR TCB
					INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
					WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
					) AS DAFTAR
				,MSMF_NAMA
				,TCKP.MST_PASIEN_MPAS_NORM KODE_TCKP
				,INITCAP(TCKP.TCKPAS_ALERGI) TCKPAS_ALERGI
				,INITCAP(TCKP.TCKPAS_ALERGI_OBT) TCKPAS_ALERGI_OBT
				,INITCAP(TCKP.TCKPAS_CAT_KHUSUS) TCKPAS_CAT_KHUSUS
				,TRR.TRRWT_ISTITIP
				,CASE 
					WHEN TRR.TRRWT_ID IS NOT NULL
						THEN COALESCE(TRR.REF_KLS_RLKS_KODE_TITIP, TRR.REF_KELAS_RKLS_KODE)
					ELSE TKP.REF_KELAS_RKLS_KODE
					END RKLS_KODE
				,COALESCE(RK.RKLS_NAMA, RKP.RKLS_NAMA) AS RKLS_NAMA
				,RKT.RKLS_NAMA AS RKLS_NAMA_TITIP
				,COALESCE(MUI.MINS_KODE, MUI2.MINS_KODE) KODE_INSTALASI
				,MR.MST_UNIT_INST_MINS_KD_REF AS KODE_INSTALASI_INAP
				,CASE WHEN TMPDP.TMRPJPLY_ID IS NOT NULL THEN 1 ELSE 0 END IS_DPJP
				,CASE WHEN (
					SELECT COUNT(MPG.MPG_KODE)
					FROM MST_PEGAWAI MPG
					WHERE MPG.MPG_KODE = TKP.MST_PEGAWAI_MPG_KODE
					AND MPG.MPG_TIPE_PEGAWAI <> '3'
					AND MPG.MPG_TIPE_PEGAWAI <> '9'
					) > 0
					THEN 1
					ELSE 0
					END IS_DEFAULT_DPJP_KUNJUNGAN
				,COALESCE(MUI.MINS_NAMA, MUI2.MINS_NAMA) NAMA_INSTALASI
				,COALESCE(MUI.MINS_STATUS_BYR, MUI2.MINS_STATUS_BYR) KODE_STATUS_BAYAR
				,TRR.TRRWT_ID
				,TRR.MST_RUANG_MSR_KODE
				,MSR_KODE
				,MS.MSMF_KODE
				,MSR_NAMA
				,TRR.MST_KMR_RWT_MKRWT_KODE
				,MKRWT_NAMA
				,TRR.MST_BED_RWT_MBRWT_KODE
				,MBRWT_NO
				,MST_PEGAWAI_MPG_KODE_PRWT AS KODE_PRWT_PJ
				,MP.MPG_NAMA AS NAMA_PRWT_PJ
				,MST_PEGAWAI_MPG_KODE_PLKS AS KODE_PRWT_PLKS
				,PRWT_PLKS.MPG_NAMA AS NAMA_PRWT_PLKS
				,FLOOR((NOW() - MP.MPAS_TGL_LHR) / 365) UMUR_TAHUN
				,MUG.SET_GUDANG_SGBRGM_KODE AS SGBRGM_KODE
				,CASE 
					WHEN ROUND(((NOW() - TKP.TKPAS_TGL_REG) * 24)) <= 24
						THEN 1
					ELSE 0
					END IS_24JAM
				,COALESCE(TKP.TKPAS_IS_PENGUNCIAN_PASIEN, '0') AS IS_PENGUNCIAN_PASIEN
				,MR.REF_FUNGSI_RUANG_RFR_KODE AS REF_FUNGSI_RUANG
			FROM TRANS_KUNJ_PASIEN TKP
			INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN REF_GOLDAR RG ON MP.REF_GOLDAR_RGD_KODE = RG.RGD_KODE
			LEFT JOIN MST_SMF MS ON TKP.MST_SMF_MSMF_KODE = MS.MSMF_KODE
			LEFT JOIN TRANS_CAT_KHUSUS_PASIEN TCKP ON TCKP.MST_PASIEN_MPAS_NORM = TKP.TKPAS_NOMR
			LEFT JOIN MST_UNIT_INSTALASI MUI2 ON MUI2.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN REF_KELAS RKP ON RKP.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
			LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			LEFT JOIN MST_BED_RWT MB ON MB.MBRWT_KODE = TRR.MST_BED_RWT_MBRWT_KODE
			LEFT JOIN MST_KAMAR_RAWAT MK ON MK.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MR.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
			LEFT JOIN REF_KELAS RKT ON RKT.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
			--
			LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TMPDP.TRANS_KUNJ_TKPAS_ID = TKP.TKPAS_ID
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TRR.MST_PEGAWAI_MPG_KODE_PRWT
			LEFT JOIN MST_PEGAWAI PRWT_PLKS ON PRWT_PLKS.MPG_KODE = TRR.MST_PEGAWAI_MPG_KODE_PLKS
			LEFT JOIN MAP_UNIT_GUDANG MUG ON MUG.MST_UNIT_INST_MINS_KODE = COALESCE(MUI.MINS_KODE, MUI2.MINS_KODE)
				OR COALESCE(MUI.MINS_KODE, MUI2.MINS_KODE) LIKE MUG.MST_UNIT_INST_MINS_KODE || '__'
            WHERE TKP.TKPAS_ID = '" . $idKunjungan . "'
                    AND (
                            TKPAS_ISBATAL IS NULL
                            OR TKPAS_ISBATAL = '0'
                            )
                    AND COALESCE(TRR.TRRWT_ID, 0) = (
                            SELECT COALESCE(MAX(TRR2.TRRWT_ID), 0)
                            FROM TRANS_RUANG_RAWAT TRR2
                            INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR2.MST_RUANG_MSR_KODE
                            WHERE TRR2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                                    AND (
                                            TRR2.TRRWT_ISBATAL IS NULL
                                            OR TRR2.TRRWT_ISBATAL = '0'
                                            ) " . $fungsiRuang . "
                            )
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	//query di bawah ini tidak terpakai (masih dipakai IRD)
	public function getDataKunjungan($idKunjungan, $akses) {
		$fungsiRuang = '';
		if ($akses === false) {
			$fungsiRuang = " AND REF_FUNGSI_RUANG_RFR_KODE <> '3' ";
		}
		$data = $this->db->query("
            SELECT TKP.TKPAS_ID
                    ,TKP.TKPAS_NOREG
                    ,TKP.MST_PEGAWAI_MPG_KODE AS PEGAWAI_TINDAKAN
                    ,TKP.TKPAS_ISMELAHIRKAN
                    ,TO_CHAR(COALESCE(TKP_U.TKPAS_TGL_REG, TKP.TKPAS_TGL_REG), 'DD-MM-YYYY') AS TGL_REG_U
                    ,TO_CHAR(COALESCE(TKP_U.TKPAS_TGL_REG, TKP.TKPAS_TGL_REG), 'HH24:MI:SS') AS JAM_REG_U
                    ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG
                    ,TO_CHAR(TKP.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG
                    ,TKP.TKPAS_NOMR
                    ,TRR.TRRWT_ID
                    ,TRR.MST_RUANG_MSR_KODE
                    ,MSR_KODE
                    ,MSR_NAMA
                    ,TRR.MST_KMR_RWT_MKRWT_KODE
                    ,MKRWT_NAMA
                    ,TRR.MST_BED_RWT_MBRWT_KODE
                    ,MBRWT_NO
                    ,TRRWT_ISTITIP
                    ,CASE 
                            WHEN TRR.TRRWT_ID IS NOT NULL
                                    THEN COALESCE(TRR.REF_KLS_RLKS_KODE_TITIP, TRR.REF_KELAS_RKLS_KODE)
                            ELSE TKP.REF_KELAS_RKLS_KODE
                            END RKLS_KODE
                    ,COALESCE(RK.RKLS_NAMA, RKP.RKLS_NAMA) AS RKLS_NAMA
                    ,RKT.RKLS_NAMA AS RKLS_NAMA_TITIPAN
                    ,INITCAP(MP.MPAS_NAMA) AS MPAS_NAMA
                    ,MP.MPAS_NAMA_SUTRI
                    ,MP.MPAS_UMUR_PERKIRAAN
                    ,MP.MPAS_TGL_LHR
                    ,MP.MPAS_GENDER
                    ,MP.MPAS_NOTELP
                    ,MP.MPAS_STATUS_WNI
                    ,MP.MPAS_ALAMAT
                    ,MP.MPAS_RT
                    ,MP.MPAS_RW
                    ,MP.MPAS_KODEPOS
                    ,MP.MPAS_NAMA_IBU
                    ,MP.MPAS_NAMA_AYAH
                    ,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS TGL_LHR
                    ,(EXTRACT(YEAR FROM AGE(NOW(), MP.MPAS_TGL_LHR))*12 + EXTRACT(MONTH FROM AGE(NOW(), MP.MPAS_TGL_LHR)))::INTEGER AS BULAN
                    ,RGD_KODE
                    ,RGD_NAMA
                    ,MUI.MINS_KODE
                    ,MUI.MINS_NAMA
                    ,MUI.MINS_STATUS_BYR
                    ,DAFTAR
                    ,MS.MSMF_KODE 
                    ,MSMF_NAMA
                    ,TCKP.MST_PASIEN_MPAS_NORM KODE_TCKP
                    ,INITCAP(TCKP.TCKPAS_ALERGI) TCKPAS_ALERGI
                    ,INITCAP(TCKP.TCKPAS_ALERGI_OBT) TCKPAS_ALERGI_OBT
                    ,INITCAP(TCKP.TCKPAS_CAT_KHUSUS) TCKPAS_CAT_KHUSUS
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN TRANS_KUNJ_PASIEN TKP_U ON TKP_U.TKPAS_ID = TKP.TKPAS_ID_UTAMA
            INNER JOIN (
                    SELECT TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ,STRING_AGG(RCB.RCB_NAMA::TEXT, ', ' ORDER BY RCB.RCB_NAMA) DAFTAR
                            ,STRING_AGG(RCB.RCB_KODE::TEXT, ', ' ORDER BY RCB.RCB_KODE) DAFTARKODE
                    FROM TRANS_CARA_BAYAR TCB
                    INNER JOIN REF_CARA_BAYAR RCB ON TCB.REF_CR_BYR_RCB_KODE = RCB.RCB_KODE
                    GROUP BY TCB.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) TCBG ON TKP.TKPAS_ID_UTAMA = TCBG.TRANS_KUNJ_PASIEN_TKPAS_ID
            INNER JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            LEFT JOIN REF_GOLDAR RG ON MP.REF_GOLDAR_RGD_KODE = RG.RGD_KODE
            LEFT JOIN MST_SMF MS ON TKP.MST_SMF_MSMF_KODE = MS.MSMF_KODE
            LEFT JOIN TRANS_CAT_KHUSUS_PASIEN TCKP ON TCKP.MST_PASIEN_MPAS_NORM = TKP.TKPAS_NOMR
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN REF_KELAS RKP ON RKP.RKLS_KODE = TKP.REF_KELAS_RKLS_KODE
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_BED_RWT MB ON MB.MBRWT_KODE = TRR.MST_BED_RWT_MBRWT_KODE
            LEFT JOIN MST_KAMAR_RAWAT MK ON MK.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI_IRNA ON MUI_IRNA.MINS_KODE = MR.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
            LEFT JOIN REF_KELAS RKT ON RKT.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
            WHERE COALESCE(TRR.TRRWT_ID, 0) = (
                            SELECT COALESCE(MAX(TRR2.TRRWT_ID), 0)
                            FROM TRANS_RUANG_RAWAT TRR2
                            INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR2.MST_RUANG_MSR_KODE
                            WHERE TRR2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID_UTAMA
                                    AND (
                                            TRR2.TRRWT_ISBATAL IS NULL
                                            OR TRR2.TRRWT_ISBATAL = '0'
                                            ) " . $fungsiRuang . "
                            )
                    AND (
                            TKP.TKPAS_ISBATAL IS NULL
                            OR TKP.TKPAS_ISBATAL = '0'
                            )
                    AND TKP.TKPAS_ID = '" . $idKunjungan . "' 
        ");
		return $data;
	}

	/**
	 * FUNGSI LOAD PEMERIKSAAN AWAL
	 */
	public function loadPemeriksaanAwal($kode_kunjungan) {
		$data = $this->db->query("
			SELECT TMPA.TPAWAL_ID
				,TMPA.TPAWAL_NOREG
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
			FROM TRANS_MR_PEMERIKSAAN_AWAL TMPA
			LEFT JOIN MST_ICD10CODE MI ON MI.MICD10_KODE = TMPA.MST_ICD10CODE_MICD10_KODE
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPA.MST_PEGAWAI_MPG_KODE
			WHERE TMPA.TRANS_KUNJ_PASIEN_TKPAS_ID = '$kode_kunjungan'
            ");

		if ($data->num_rows() > 0) {
			return $data;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi pencarian list kunjungan by pop up pencarian
	 */
	public function appendListKunjunganPopUp($idKunjungan, $akses) {
		$fungsiRuang = '';
		if ($akses != true) {
			$fungsiRuang = " AND REF_FUNGSI_RUANG_RFR_KODE <> '3' ";
		}
		$query = $this->db->query("
             SELECT 
                   TKPAS_ID,
                   TKPAS_NOREG,
                   TKPAS_NOMR,
                   MPAS_NORM,
                   INITCAP(MPAS_NAMA) AS MPAS_NAMA,
                   RSKPAS_NAMA,
                   TKPAS_TGL_REG,
                   TSHR.TSHRWT_ID,
                   TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS MPAS_TGL_LHR,
                   MR.MSR_NAMA,
                   MKRWT_NAMA,
                   TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY  HH24:MI:SS') AS TKPAS_TGL_REG,
                   RK_TITIP.RKLS_NAMA AS NAMA_KELAS_TITIP, 
                   RK.RKLS_NAMA AS NAMA_KELAS,
                   TRR.TRRWT_ISTITIP,
                   DATE_TRUNC('day', COALESCE(TREGKEL.TREGKEL_TGLJAM_KELUAR, NOW())) - DATE_TRUNC('day', TKP.TKPAS_TGL_REG) LOS,
                   DATE_TRUNC('day', COALESCE(TREGKEL.TREGKEL_TGLJAM_KELUAR, NOW())) - DATE_TRUNC('day', TRR.TRRWT_TGL_MASUK) HP,
                   (SELECT max(TILP.TILP_LOS_TOTAL) FROM TRANS_INFO_LOS_PASIEN TILP WHERE TILP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID) AS LAST_KET_LOS,
                   TO_CHAR(TRP.TRPUL_TGL_RENCANA_PULANG, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_RENCANA_PULANG,
                   TRP.TRPUL_IS_VERIF AS IS_VERIF_RENCANA_PULANG
            FROM   TRANS_KUNJ_PASIEN TKP
            JOIN   MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
            JOIN   TRANS_STATUS_KUNJ_PASIEN  TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
            JOIN   REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
            LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_REGISTRASI_KELUAR TREGKEL ON TREGKEL.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
            LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
            LEFT JOIN REF_KELAS RK_TITIP ON RK_TITIP.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
            LEFT JOIN TRANS_RENCANA_PULANG TRP ON TRP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TRP.TRPUL_IS_BATAL = '0'
            WHERE COALESCE(TRR.TRRWT_ID,0) = (
                        SELECT COALESCE(MAX(TRRWT.TRRWT_ID),0) 
                        FROM TRANS_RUANG_RAWAT TRRWT
                        JOIN MST_RUANG MR ON MR.MSR_KODE = TRRWT.MST_RUANG_MSR_KODE
                        WHERE TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                        AND (TRRWT.TRRWT_ISBATAL IS NULL OR TRRWT.TRRWT_ISBATAL = '0')
                        " . $fungsiRuang . "
               )   
               AND TKP.TKPAS_ID = '$idKunjungan'          
        ");
		return $query;
	}

	/**
	 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
	 * @global pelayanan_irna ,askep
	 * @internal pencarian list kunjungan irna & askep
	 * @since 7/4/2014
	 * @return type
	 */
	public function loadPencarianListKunjungan($params) {
		$where = "";
		$akses = "";
		if ($params['akses'] != true) {
			$akses .= " AND REF_FUNGSI_RUANG_RFR_KODE <> '3' ";
		}
		if (!empty($params['norm'])) {
			$where .= " AND TKP.TKPAS_NOMR = '" . str_replace('.', '', $params['norm']) . "' ";
		}
		if (!empty($params['nama'])) {
			$where .= " AND LOWER(MP.MPAS_NAMA) LIKE  LOWER('%" . $params['nama'] . "%')";
		}
		if (!empty($params['kodeSubPoliklinik'])) {
			$where .= " AND MR.MST_UNIT_INST_MINS_KD_REF = '" . $params['kodeSubPoliklinik'] . "' ";
		} else {
			if ($this->isAdmin == '0') {
				$where .= " AND MR.MST_UNIT_INST_MINS_KD_REF IN ($this->sessionPoli)";
			}
		}
		$query = $this->db->query("
                    SELECT  TKPAS_ID
                            ,TKPAS_NOREG
                            ,TKPAS_NOMR
                            ,MPAS_NORM
                            ,INITCAP(MPAS_NAMA) AS MPAS_NAMA
                            ,RSKPAS_NAMA
                            ,TSHR.TSHRWT_ID
                            ,TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') AS MPAS_TGL_LHR
                            ,MR.MSR_NAMA
                            ,MKR.MKRWT_NAMA
                            ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY  HH24:MI:SS') AS TANGGAL_REGISTRASI
                            ,TO_CHAR(TRP.TRPUL_TGL_RENCANA_PULANG, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_RENCANA_PULANG
                            ,TRP.TRPUL_IS_VERIF AS IS_VERIF_RENCANA_PULANG
                            ,TKP.TKPAS_TGL_REG
                            ,RK_TITIP.RKLS_NAMA AS NAMA_KELAS_TITIP
                            ,RK.RKLS_NAMA AS NAMA_KELAS
                            ,TRR.TRRWT_ISTITIP
                            ,DATE_TRUNC('day', COALESCE(TRK.TREGKEL_TGLJAM_KELUAR, NOW())) - DATE_TRUNC('day', TKP.TKPAS_TGL_REG) LOS
                            ,DATE_TRUNC('day', COALESCE(TRK.TREGKEL_TGLJAM_KELUAR, NOW())) - DATE_TRUNC('day', TRR.TRRWT_TGL_MASUK) HP
                            ,(SELECT max(TILP.TILP_LOS_TOTAL) FROM TRANS_INFO_LOS_PASIEN TILP WHERE TILP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID) AS LAST_KET_LOS
                            ,CASE 
                                WHEN TRP.TRPUL_TGL_RENCANA_PULANG IS NOT NULL AND DATE_TRUNC('day', TRP.TRPUL_TGL_RENCANA_PULANG) = DATE_TRUNC('day', NOW()) THEN '1'
                                WHEN TRP.TRPUL_TGL_RENCANA_PULANG IS NOT NULL AND (DATE_TRUNC('day', TRP.TRPUL_TGL_RENCANA_PULANG) - DATE_TRUNC('day', NOW()) = 1) THEN '2' 
                                WHEN TRP.TRPUL_TGL_RENCANA_PULANG IS NOT NULL AND (DATE_TRUNC('day', TRP.TRPUL_TGL_RENCANA_PULANG) - DATE_TRUNC('day', NOW()) < 0) THEN '3' 
                                ELSE '0' 
                            END AS IS_LEWAT_HARI
                    FROM TRANS_KUNJ_PASIEN TKP
                    LEFT JOIN MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
                    LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
                            AND TSKP.REF_STATUS_KUNJ_KODE_BYR <> '10'
                    LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
                    LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    LEFT JOIN (
                            SELECT MAX(TRR.TRRWT_ID) TRRWT_ID
                                    ,TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                            FROM TRANS_RUANG_RAWAT TRR
                            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                            WHERE TRRWT_ISBATAL = '0' 
                            " . $akses . "
                            GROUP BY TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                            ) SUB_TRR ON SUB_TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = SUB_TRR.TRRWT_ID
                    LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                    LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TRR.MST_KMR_RWT_MKRWT_KODE
                    LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
                    LEFT JOIN REF_KELAS RK_TITIP ON RK_TITIP.RKLS_KODE = TRR.REF_KLS_RLKS_KODE_TITIP
                    LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    LEFT JOIN TRANS_RENCANA_PULANG TRP ON TRP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID AND TRP.TRPUL_IS_BATAL = '0'
                    WHERE TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
                            AND TRK.TREGKEL_ID IS NULL
                            AND TKP.TKPAS_ISBATAL = '0' " . $where . "
                    ORDER BY MSR_NAMA ASC
                            ,TKPAS_TGL_REG DESC
                            ,MKRWT_NAMA ASC  
                ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * FUNGSI LOAD DATA INOS BY NOREG
	 */
	public function getDataInos($idKunjungan) {
		$data = $this->db->query("
            SELECT  DISTINCT TINOS_ID, 
                    TO_CHAR(TINOS_TGL, 'DD-MM-YYYY HH24:MI') AS TGL_JAM, 
                    TINOS_IS_INFEKSI,
                    TINOS_STATUS_BATAL, 
                    TINOS_NOREG,
                    TIN.REF_JNS_INFKS_RJNFK_KD, 
                    RJI.RJINFEK_NAMA,
                    TIN.REF_STT_PSIN_INO_RSPI_KD, 
                    RSP.RSPI_NAMA,
                    TIN.REF_PYBB_INFKS_RPI_KD, 
                    RPI.RPI_NAMA,
                    TIN.TRNS_RNG_RWT_TRRWT_ID, 
                    COALESCE(MR.MSR_NAMA,MUI.MINS_NAMA) RUANG_INOS,
                    TIN.REF_ALASAN_RALS_KODE, 
                    RA.RALS_NAMA,
                    TIN.TINOS_KET_BATAL,
                    TIN.TINOS_USERUPDATE, 
                    TIN.TINOS_NOREG,
                    CASE WHEN TIN.TINOS_STATUS_BATAL = '1' THEN TIN.TINOS_USERBATAL 
                        WHEN (TIN.TINOS_STATUS_BATAL = '0' OR TIN.TINOS_STATUS_BATAL IS NULL) 
                            AND TIN.TINOS_USERUPDATE IS NULL THEN TIN.TINOS_USERINSERT 
                        WHEN (TIN.TINOS_STATUS_BATAL = '0' OR TIN.TINOS_STATUS_BATAL IS NULL) 
                            AND TIN.TINOS_USERUPDATE IS NOT NULL THEN TIN.TINOS_USERUPDATE END USER_ID
                FROM TRANS_MR_INFEKSI_NOSOKOMIAL TIN
                JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TIN.TRNS_KUNJ_PSIEN_TKPAS_ID
                LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                LEFT JOIN MST_USER MU ON MU.MU_USERID = TIN.TINOS_USERUPDATE
                LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TIN.REF_ALASAN_RALS_KODE
                LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TIN.TRNS_RNG_RWT_TRRWT_ID
                LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                LEFT JOIN REF_PENYEBAB_INFEKSI RPI ON RPI.RPI_KODE = TIN.REF_PYBB_INFKS_RPI_KD
                LEFT JOIN REF_STATUS_PASIEN_INOS RSP ON RSP.RSPI_KODE = TIN.REF_STT_PSIN_INO_RSPI_KD
                LEFT JOIN REF_JENIS_INFEKSI RJI ON RJI.RJINFEK_KODE = TIN.REF_JNS_INFKS_RJNFK_KD
                WHERE TIN.TRNS_KUNJ_PSIEN_TKPAS_ID = " . $idKunjungan . " ORDER BY TINOS_ID");
		return $data;
	}

	/**
	 * FUNGSI INSERT DATA INOS
	 */
	public function insertInos($new_data) {
		$data = $this->ora_call_procedure('PACK_PELAYANAN.P_NOSOKOMIAL', $new_data);
		return $data;
	}

	/**
	 * FUNGSI UPDATE DATA INOS
	 */
	public function updateInos($array) {
		$data = $this->ora_call_procedure('SP_UBAH_INOS', $array);
		return $data;
	}

	/**
	 * LOAD DATA GAS MEDIS WHERE KATEGORI_PLY = 5
	 */
	public function getDataGasMedis($idKunjungan) {
		$data = $this->db->query("SELECT 
                TPP.TPPAS_ID,
                TPP.TPPAS_KET_BATAL,
                TPP.MST_PRODUK_MPRO_KODE,
                MP.MPRO_NAMA,
                TPP.TPPAS_USERUPDATE,
                MU.MU_USERNAME,
                TPP.TPPAS_STATUS_BATAL,
                TPP.REF_ALASAN_RALS_KODE,
                RA.RALS_NAMA,
                TG.TMRGM_ID,
                TO_CHAR(TPP.TPPAS_TGL_PLY, 'DD-MM-YYYY') AS TGL_TINDAKAN,
                TO_CHAR(TPP.TPPAS_TGL_PLY, 'HH24:MI:SS') AS JAM_TINDAKAN,
                TG.TMRGM_HARGA,TG.TMRGM_QTY,
                TG.MST_UNIT_INSTALASI_MINS_KODE,
                TG.TRANS_RUANG_RAWAT_TRRWT_ID,
                TRR.MST_RUANG_MSR_KODE, 
                MR.MSR_NAMA,
                MUI.MINS_NAMA,
                CASE WHEN TG.TMRGM_STATUS_BATAL = '1' THEN TG.TMRGM_USERBATAL 
                        WHEN (TG.TMRGM_STATUS_BATAL = '0' OR TG.TMRGM_STATUS_BATAL IS NULL) 
                            AND TG.TMRGM_USERUPDATE IS NULL THEN TG.TMRGM_USERINSERT 
                        WHEN (TG.TMRGM_STATUS_BATAL = '0' OR TG.TMRGM_STATUS_BATAL IS NULL) 
                            AND TG.TMRGM_USERUPDATE IS NOT NULL THEN ''||TG.TMRGM_USERUPDATE ||'' 
                            END USER_ID
                FROM TRANS_PELAYANAN_PASIEN TPP  
                LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TPP.MST_UNIT_INSTALASI_MINS_KODE
                LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                LEFT JOIN MST_USER MU ON MU.MU_USERID = TPP.TPPAS_USERUPDATE
                LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TPP.REF_ALASAN_RALS_KODE
                LEFT JOIN TRANS_MR_GAS_MEDIS TG ON TG.TRANS_PELAYANAN_PAS_TPPAS_ID = TPP.TPPAS_ID       
                LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TG.TRANS_RUANG_RAWAT_TRRWT_ID
                LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $idKunjungan . " 
                AND MP.REF_KATEGORI_PLY_RKPL_KODE = 5
                AND COALESCE(TRR.TRRWT_ID,0) = (
                        SELECT COALESCE(MAX(TRRWT.TRRWT_ID),0) FROM TRANS_RUANG_RAWAT TRRWT
                        WHERE TRRWT.TRRWT_ID = TG.TRANS_RUANG_RAWAT_TRRWT_ID 
                        AND (TRRWT.TRRWT_ISBATAL IS NULL OR TRRWT.TRRWT_ISBATAL = '0')
               )   
               ORDER BY TPP.TPPAS_TGL_PLY ASC
               ");
		return $data;
	}

	/**
	 * FUNGSI INSERT TINDAKAN GAS MEDIS
	 */
	public function insert_tindakan($new_data) {
		$data = $this->ora_call_procedure('SP_INPUT_TINDAKAN', $new_data);
		return $data;
	}

	/**
	 * FUNGSI INSERT MANUAL TARIF VIA TINDAKAN
	 * by nanda
	 */
	public function insert_manual_tarif($new_data) {
		$data = $this->ora_call_procedure('SP_INPUT_TARIF_MANUAL', $new_data);
		return $data;
	}

	/**
	 * FUNGSI INSERT DATA GAS MEDIS
	 */
	public function insertDataGasMedis($new_data) {
		$data = $this->ora_call_procedure('SP_GAS_MEDIS', $new_data);
		return $data;
	}

	/**
	 * FUNGSI UPDATE DATA TINDAKAN
	 */
	public function ubahTindakan($array) {
		$data = $this->ora_call_procedure('SP_UBAH_TINDAKAN', $array);
		return $data;
	}

	public function getTransStopRawat($param) {
		$query = $this->db->query("
			SELECT TSHR.TSHRWT_ID AS KODE_TRANSAKSI
				,TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
				,TSHR.TSHRWT_NOREG AS NOREG
				,TSHR.TSHRWT_NOMR AS NORM
				,TO_CHAR(TSHR.TSHRWT_TGLJAM_STOP, 'DD-MM-YYYY HH24:MI:SS') AS TGL_STOP_RWT
				,TSHR.REF_CARA_KELUAR_RCK_KODE AS KODE_CARA_KELUAR
				,RCK.RCK_NAMA AS NAMA_CARA_KELUAR
				,TSHR.REF_KEADAAN_KELUAR_RKK_KODE AS KODE_KEADAAN_KELUAR
				,RKK.RKK_NAMA AS NAMA_KEADAAN_KELUAR
				,COALESCE(TSHR.TSHRWT_IS_MENINGGAL, '0') AS IS_MENINGGAL
				,TO_CHAR(TSHR.TSHRWT_TGLJAM_MENINGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TGL_MENINGGAL
				,TSHR.REF_SEBAB_MENINGGAL_RSM_KODE AS KODE_SEBAB_MENINGGAL
				,RSM.RSM_NAMA AS NAMA_SEBAB_MENINGGAL
				,TSHR.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
				,TRIM(MPG.MPG_GELAR_DEPAN || ' ' || INITCAP(MPG.MPG_NAMA) || ' ' || MPG.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
				,TSKP.TSKP_IS_INFEKSIUS AS IS_INFEKSIUS
				,TSKP.TSKP_KETERANGAN AS KET_KEMATIAN
				,TRM.TRM_KET_DIAG AS KET_DIAG
			FROM TRANS_STOP_HARI_RAWAT TSHR
			LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TSHR.MST_PEGAWAI_MPG_KODE
			LEFT JOIN REF_CARA_KELUAR RCK ON RCK.RCK_KODE = TSHR.REF_CARA_KELUAR_RCK_KODE
			LEFT JOIN REF_KEADAAN_KELUAR RKK ON RKK.RKK_KODE = TSHR.REF_KEADAAN_KELUAR_RKK_KODE
			LEFT JOIN REF_SEBAB_MENINGGAL RSM ON RSM.RSM_KODE = TSHR.REF_SEBAB_MENINGGAL_RSM_KODE
			LEFT JOIN TRANS_SURAT_KEMATIAN_PAS TSKP ON TSKP.TRANS_KUNJ_PASIEN_TKPAS_ID = TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN TRANS_RESUME_MEDIS TRM ON TRM.TRANS_KUNJ_PASIEN_TKPAS_ID = TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID
				AND COALESCE(TRM.TRM_IS_BATAL, '0') = '0'
			WHERE TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = '".$param['kode_kunjungan']."'
		");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi check tanggal tindakan terakhir
	 */
	function checkLastTanggalTindakan($idKunjungan) {
		$query = $this->db->query("
            SELECT TO_CHAR (MAX(TANGGAL_TINDAKAN),'DD-MM-YYYY HH24:MI:SS') LAST_TANGGAL FROM (
                SELECT  MAX(COALESCE(TPP.TPPAS_TGL_PLY, TKP.TKPAS_TGL_REG)) TANGGAL_TINDAKAN 
                FROM TRANS_PELAYANAN_PASIEN TPP
                JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TPP.TRANS_KUNJ_PASIEN_TKPAS_ID
                JOIN TRANS_KUNJ_PASIEN TKP_UTAMA ON  TKP_UTAMA.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                WHERE TPP.TRANS_KUNJ_PASIEN_TKPAS_ID IN(    
                                                            SELECT TKP_SUB_UTAMA.TKPAS_ID 
                                                            FROM TRANS_KUNJ_PASIEN TKP_SUB_UTAMA 
                                                            WHERE TKP_SUB_UTAMA.TKPAS_ID_UTAMA  = '$idKunjungan'
                                                        )
                AND (TPP.TPPAS_STATUS_BATAL IS NULL OR TPP.TPPAS_STATUS_BATAL = '0')
                AND TPP.TPPAS_ID IN (
                                        SELECT TRN_PLYNN_PSN_TPPAS_ID 
                                        FROM TRANS_PELAKSANA_PLY TPPLY 
                                        WHERE TPP.TPPAS_ID = TPPLY.TRN_PLYNN_PSN_TPPAS_ID
                                    )
            UNION
                SELECT MAX(COALESCE(TPBM.TPBRGM_TGL_JUAL, TKP.TKPAS_TGL_REG)) TANGGAL_TINDAKAN  
                FROM TRANS_PENJUALAN_BRG_MEDIS TPBM 
                JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TPBM.TRANS_KUNJ_TKPAS_ID
                JOIN TRANS_KUNJ_PASIEN TKP_UTAMA ON  TKP_UTAMA.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                WHERE TPBM.TRANS_KUNJ_TKPAS_ID IN(
                                                    SELECT TKP_SUB_UTAMA.TKPAS_ID 
                                                    FROM TRANS_KUNJ_PASIEN TKP_SUB_UTAMA 
                                                    WHERE TKP_SUB_UTAMA.TKPAS_ID_UTAMA  = '$idKunjungan'
						 )
                AND (TPBM.TPBRGM_ISBATAL IS NULL OR TPBM.TPBRGM_ISBATAL = '0')						 
                ) 
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * FUNGSI INSERT & UPDATE DATA MELAHIRKAN
	 */
	function crudKelahiranKehamilan($data) {
		$data = $this->ora_call_procedure('SP_KEHAMILAN_MELAHIRKAN', $data);
		return $data;
	}

	/**
	 * FUNGSI LOAD DATA AMBULAN WHERE KATEGORI_PLY = 6
	 */
	public function getDataAmbulance($idKunjungan) {
		$query = $this->db->query("
            SELECT TA.TAMBUL_ID
                    ,TO_CHAR(TA.TAMBUL_WAKTU_BERANGKAT, 'DD-MM-YYYY HH24:MI') AS WAKTU_BERANGKAT
                    ,TO_CHAR(TA.TAMBUL_WAKTU_KEMBALI, 'DD-MM-YYYY HH24:MI') AS WAKTU_KEMBALI
                    ,TA.MST_AMBULANCE_MAMBUL_KODE
                    ,MA.MAMBUL_NOPOL
                    ,TA.TAMBUL_KM
                    ,TA.TAMBUL_PEMAKAIAN
                    ,TA.TAMBUL_IS_JENAZAH
                    ,TA.TAMBUL_IS_DARURAT
                    ,TA.TAMBUL_IS_DLM_KOTA
                    ,TA.TAMBUL_IS_AIRPORT
                    ,MKTAMBUL_JML_KM
                    ,CASE WHEN COALESCE(TA.TAMBUL_IS_AIRPORT, '0') = '1' THEN 'Bandara'
                                    WHEN COALESCE(TA.TAMBUL_IS_DLM_KOTA, '0') = '1' THEN 'Kota'
                                    ELSE 'Luar Kota' 
                                    END NAMA_TUJUAN
                    ,CASE WHEN COALESCE(TA.TAMBUL_IS_JENAZAH, '0') = '1' THEN 'Jenazah'
                                    WHEN COALESCE(TA.TAMBUL_IS_DARURAT, '0') = '1' THEN 'Emergency'		
                                    ELSE 'Transportasi'
                                    END NAMA_KEADAAN
                    ,CASE WHEN COALESCE(TA.TAMBUL_PEMAKAIAN, '0') = '1' THEN 'Antar'
                               WHEN COALESCE(TA.TAMBUL_PEMAKAIAN, '0') = '2' THEN 'Jemput'
                               ELSE 'Antar - Jemput'
                               END NAMA_FUNGSI
                    ,COALESCE(TA.TAMBUL_KM, 0) + COALESCE(MKTAMBUL_JML_KM, 0) AS TOTAL_JARAK           
            FROM TRANS_AMBULANCE TA
            LEFT JOIN MST_KOTA_TUJUAN_AMBULANCE MKTA ON MKTA.MKTAMBUL_KODE = TA.MST_KT_TJN_AMB_MKTAMBUL_KODE
            LEFT JOIN MST_AMBULANCE MA ON MA.MAMBUL_KODE = TA.MST_AMBULANCE_MAMBUL_KODE
            WHERE COALESCE(TA.TAMBUL_ISBATAL, '0') = '0'
            AND TA.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $idKunjungan . " 
            ORDER BY TA.TAMBUL_ID
        ");
		return $query;
	}

	/**
	 * FUNGSI LOAD DATA LABU DARAH WHERE KATEGORI_PLY = 4
	 */
	public function getDataLabuDarah($kode_kunjungan) {
		$query = $this->db->query("
			SELECT TL.TLABUDRH_ID
				,TL.TLABUDRH_NOREG
				,TO_CHAR(TL.TLABUDRH_TGL_REQ, 'DD-MM-YYYY HH24:MI') AS TGL_REQ
				,TRR.MST_RUANG_MSR_KODE
				,MR.MSR_NAMA
				,TRR.REF_KELAS_RKLS_KODE
				,RK.RKLS_NAMA
				,TL.TLABUDRH_NO
				,TL.REF_GOLDAR_RGD_KODE
				,RG.RGD_NAMA
				,TL.TLABUDRH_RHESUS
				,TL.REF_GOLDAR_RGD_KODE_KONF
				,RG2.RGD_NAMA RGD_NAMA_KONF 
				,TL.TLABUDRH_RHESUS_KONF
				,CASE 
					WHEN TL.TLABUDRH_RHESUS = '2'
						THEN 'Negatif'
					ELSE 'Positif'
					END AS TLABUDRH_RHESUS_NAMA
				,TL.MST_PEGAWAI_MPG_KODE
				,MP.MPG_GELAR_DEPAN
				,INITCAP(MP.MPG_NAMA) MPG_NAMA
				,MP.MPG_GELAR_BELAKANG
				,TL.TLABUDRH_PENGAMBIL
				,TL.MST_UNIT_INSTALASI_MINS_KODE
				,INITCAP(MI.MINS_NAMA) MINS_NAMA
				,TPP.MST_PRODUK_MPRO_KODE
				,MPRO.MPRO_NAMA
			FROM TRANS_LABU_DARAH TL
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TL.TLABUDRH_TPPAS_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
			LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TL.TRANS_RUANG_RAWAT_TRRWT_ID
			LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
			LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
			LEFT JOIN REF_GOLDAR RG ON RG.RGD_KODE = TL.REF_GOLDAR_RGD_KODE
			LEFT JOIN REF_GOLDAR RG2 ON RG2.RGD_KODE = TL.REF_GOLDAR_RGD_KODE_KONF
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TL.MST_PEGAWAI_MPG_KODE
			LEFT JOIN MST_UNIT_INSTALASI MI ON MI.MINS_KODE = TL.MST_UNIT_INSTALASI_MINS_KODE
			WHERE COALESCE(TL.TLABUDRH_ISBATAL, '0') = '0'
				AND TL.TRANS_KUNJ_PASIEN_TKPAS_ID = '$kode_kunjungan'
			ORDER BY TL.TLABUDRH_ID
		");
		if($query->num_rows() > 0){
			return $query;
		}else{
			return FALSE;
		}
	}

	public function getDataWOLabuDarah($params) {
		$where = "";
		if (!empty($params['id_rencana'])) {
			$where .= " AND TL.TRANS_EMR_RENCANA_TIND_TERT_ID = '" . $params['id_rencana'] . "' ";
		}
		$data = $this->db->query("
				SELECT
					(SELECT COUNT(*) FROM DET_TRANS_LABU_DARAH WHERE TRANS_LABU_DARAH_TLABUDRH_ID = TL.TLABUDRH_ID AND DTLABUDRH_IS_RETUR = '0') AS JUMLAH_LABU,
					TL.REF_JENIS_DARAH_RJDRH_KODE AS KODE_JENIS_DARAH,
					RJDRH_NAMA AS NAMA_JENIS_DARAH,
					TL.TLABUDRH_IS_WASH,
					RJD.RJDRH_KODE_WASH,
					CASE WHEN TL.MST_PEGAWAI_MPG_KODE IS NULL THEN 1 ELSE 0 END IS_RESIDEN,
					TL.MST_PEGAWAI_MPG_KODE,
					TRIM(MP.MPG_GELAR_DEPAN || ' ' || INITCAP(MP.MPG_NAMA) || MP.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI,
					TL.MST_PEG_RES_MPRES_KODE,
					NULL::TEXT NAMA_RESIDEN,
					TL.TLABUDRH_NAMA_PEMINTA NAMA_RESIDEN_MANUAL,
					TL.TLABUDRH_ID,
					TL.TLABUDRH_NOREG,
					TO_CHAR(TL.TLABUDRH_TGL_REQ, 'DD-MM-YYYY HH24:MI') AS TGL_REQ,
					TO_CHAR(TL.TLABUDRH_TGL_PAKAI, 'DD-MM-YYYY HH24:MI') AS TGL_PAKAI,
					CASE WHEN TL.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL THEN TRR.MST_RUANG_MSR_KODE ELSE TL.MST_UNIT_INSTALASI_MINS_KODE END AS KODE_RUANG, 
					CASE WHEN TL.TRANS_RUANG_RAWAT_TRRWT_ID IS NOT NULL THEN MR.MSR_NAMA ELSE MI.MINS_NAMA END AS NAMA_RUANG,
					TL.TLABUDRH_NO,
					TL.REF_GOLDAR_RGD_KODE, 
					RG.RGD_NAMA,
					TL.TLABUDRH_RHESUS,
					TL.REF_GOLDAR_RGD_KODE_KONF, 
					RG2.RGD_NAMA RGD_NAMA_KONF,
					TL.TLABUDRH_RHESUS_KONF,
					TL.MST_PEGAWAI_MPG_KODE, 
					MP.MPG_GELAR_DEPAN,
					INITCAP(MP.MPG_NAMA) MPG_NAMA,
					MP.MPG_GELAR_BELAKANG,
					TL.TLABUDRH_PENGAMBIL,
					TL.MST_UNIT_INSTALASI_MINS_KODE, 
					INITCAP(MI.MINS_NAMA) MINS_NAMA,
					TPP.MST_PRODUK_MPRO_KODE, 
					MPRO.MPRO_NAMA,
					TLABUDRH_JUMLAH_PERMINTAAN,
					TLABUDRH_KETERANGAN,
					TLABUDRH_KET_DIAG,
					(CASE WHEN TLABUDRH_STATUS_VERIF = '1' THEN 'On Process' WHEN TLABUDRH_STATUS_VERIF = '2' THEN 'Ditolak' WHEN TLABUDRH_STATUS_VERIF = '3' THEN 'Selesai' ELSE 'Work Order' END) AS STATUS_VERIF
					,COALESCE(TLABUDRH_STATUS_VERIF, '0') KODE_STATUS_VERIF
					,TLABUDRH_NO_WO NO_WO_LABU
					,COALESCE(TL.TLABUDRH_ISBATAL, '0') TLABUDRH_ISBATAL
					,TL.REF_ALASAN_RALS_KODE
					,RALS.RALS_NAMA
					,TL.TLABUDRH_KET_BATAL
					,TL.TLABUDRH_BATALDATE
					,TL.TLABUDRH_USERBATAL
					,TL.TLABUDRH_KETERANGAN
					,TL.TLABUDRH_KETERANGAN_UPTD
					,TL.REF_JNS_INDIK_TRANSF_RJIT_KODE
					,RJIT.RJIT_NAMA
					,TL.TLABUDRH_JNS_SATUAN_KANTONG
					,TL.TLABUDRH_VOLUME_KANTONG
					,TL.TLABUDRH_IS_CITO
					,TL.TLABUDRH_JENIS_PEMERIKSAAN_DRH
					,(
						SELECT COUNT(TMCP.TMCP_ID) CT 
						FROM TRANS_MED_CHECK_PENDONOR TMCP
						WHERE TMCP.TRANS_LABU_DARAH_TLABUDRH_ID = TL.TLABUDRH_ID
							AND TMCP.TMCP_ISBATAL = '0' 
					) JML_DONOR_PENGGANTI
					,(
						SELECT STRING_AGG(TSKP.REF_STATUS_KUNJ_KODE_BYR::TEXT, '|' ORDER BY TSKP.TSKPAS_LASTUPDATE DESC)
						FROM TRANS_STATUS_KUNJ_PASIEN TSKP
						WHERE TSKPAS_NOREG = TL.TLABUDRH_NOREG
					) STR_KODE_BAYAR
				FROM TRANS_LABU_DARAH TL
				LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TL.TLABUDRH_TPPAS_ID
				LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
				LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TL.TRANS_RUANG_RAWAT_TRRWT_ID
				LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
				LEFT JOIN REF_GOLDAR RG ON RG.RGD_KODE = TL.REF_GOLDAR_RGD_KODE 
				LEFT JOIN REF_GOLDAR RG2 ON RG2.RGD_KODE = TL.REF_GOLDAR_RGD_KODE_KONF 
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TL.MST_PEGAWAI_MPG_KODE
				LEFT JOIN MST_UNIT_INSTALASI MI ON MI.MINS_KODE = TL.MST_UNIT_INSTALASI_MINS_KODE
				--LEFT JOIN MST_PEG_RESIDENT MPRES ON MPRES.MPRES_KODE = TL.MST_PEG_RES_MPRES_KODE
				LEFT JOIN REF_JENIS_DARAH RJD ON RJD.RJDRH_KODE = TL.REF_JENIS_DARAH_RJDRH_KODE
				LEFT JOIN REF_JENIS_INDIKASI_TRANSFUSI RJIT ON RJIT.RJIT_KODE = TL.REF_JNS_INDIK_TRANSF_RJIT_KODE
				LEFT JOIN REF_ALASAN RALS ON RALS.RALS_KODE = TL.REF_ALASAN_RALS_KODE
				WHERE TL.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $params['kode_kunjungan'] . "'
					--AND COALESCE(TL.TLABUDRH_ISBATAL, '0') = '0'
					AND TL.TLABUDRH_IS_KOMPONEN = '1'
					" . $where . "
				ORDER BY TLABUDRH_NO_WO, TL.TLABUDRH_ID");
		return $data;
	}

	public function getDataWOLabuDarah2($post) {
		/*$where = "";
		if (!empty($post['inputCariTglReqAwal']) || !empty($post['inputCariTglReqAkhir'])) {
			$where .= empty($where) ? " WHERE" : " AND";
			if (empty($post['inputCariTglReqAwal'])) {
				$where .= " TL.TLABUDRH_TGL_REQ = TO_DATE('" . $post['inputCariTglReqAkhir'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else if (empty($post['inputCariTglReqAkhir'])) {
				$where .= " TL.TLABUDRH_TGL_REQ = TO_DATE('" . $post['inputCariTglReqAwal'] . " 00:00','DD-MM-YYYY HH24:MI')";
			} else {
				$where .= " TL.TLABUDRH_TGL_REQ BETWEEN TO_DATE('" . $post['inputCariTglReqAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglReqAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
			}
		}
		if (!empty($post['inputCariNoRmWo'])) {
			$where .= empty($where) ? " WHERE" : " AND";
			$where .= " TL.TLABUDRH_NOMR = '" . formatRealNumber($post['inputCariNoRmWo']) . "'";
		}*/

		$clause = array();
		if (!empty($post['cbCariTglReq']) && !empty($post['inputCariTglReqAwal']) && !empty($post['inputCariTglReqAkhir'])) {
			$clause[] = "tl.tlabudrh_tgl_req between TO_DATE('" . $post['inputCariTglReqAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglReqAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
		}
		if (!empty($post['cbCariTglRegWo']) && !empty($post['inputCariTglRegAwalWo']) && !empty($post['inputCariTglRegAkhirWo'])) {
			$clause[] = "tkp.tkpas_tgl_reg BETWEEN TO_DATE('" . $post['inputCariTglRegAwalWo'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglRegAkhirWo'] . " 23:59','DD-MM-YYYY HH24:MI')";
		}
		if (!empty($post['cbCariNoRmWo']) && !empty($post['inputCariNoRmWo'])) {
			$clause[] = "tl.tlabudrh_nomr = '" . formatRealNumber($post['inputCariNoRmWo']) . "'";
		}
		if (!empty($post['cbCariNamaPasienWo']) && !empty($post['inputCariNamaPasienWo'])) {
			$clause[] = "LOWER(mpas.mpas_nama) LIKE LOWER('%" . str_replace("'", "''", trim($post['inputCariNamaPasienWo'])) . "%')";
		}
		if (!empty($post['cbCariNoRegistrasi']) && !empty($post['inputCariNoRegistrasi'])) {
			$clause[] = "tkp.tkpas_noreg = '" . $post['inputCariNoRegistrasi'] . "'";
		}
		if (!empty($post['cbCariNoSpkd']) && !empty($post['inputCariNoSpkd'])) {
			$clause[] = "tl.tlabudrh_no = '" . $post['inputCariNoSpkd'] . "'";
		}
		if (!empty($post['cbCariNoSampel']) && !empty($post['inputCariNoSampel'])) {
			$clause[] = "
				tl.tlabudrh_no = (
					select tl.tlabudrh_no
					from trans_labu_darah tl
					left join trans_sample_pasien_labu_darah tspld on tspld.trans_labu_drh_tlabudrh_id = tl.tlabudrh_id and tspld.tspld_no_sample is not null
					where tspld.tspld_no_sample = '" . $post['inputCariNoSampel'] . "'
			    )
			";
		}
		if (!empty($post['cbCariJenisIndikasiTransfusi']) && !empty($post['selectJenisIndikasiTransfusi'])) {
			$clause[] = "tl.ref_jns_indik_transf_rjit_kode='" . $post['selectJenisIndikasiTransfusi'] . "'";
		}
		if (!empty($post['cbCariTglRencanaTransfusi']) && !empty($post['inputCariTglRencanaTransfusiAwal']) && !empty($post['inputCariTglRencanaTransfusiAkhir'])) {
			$clause[] = "tl.tlabudrh_tgl_pakai BETWEEN TO_DATE('" . $post['inputCariTglRencanaTransfusiAwal'] . " 00:00','DD-MM-YYYY HH24:MI') AND TO_DATE('" . $post['inputCariTglRencanaTransfusiAkhir'] . " 23:59','DD-MM-YYYY HH24:MI')";
		}

		if (!empty($post['cbCetakKhususInst'])) {
			if (!empty($post['cetakKhususInst'])) {
				$kodeInstCetak = $post['cetakKhususInst'];
				$clause[] = "tkp.mst_unit_instalasi_mins_kode = '{$kodeInstCetak}'";
			}
		}

		if (!empty($post['cbNoHpPasienWo'])) {
			if (!empty($post['noHpPasienWo'])) {
				$noHpPasienWo = trim($post['noHpPasienWo']);
				$clause[] = "mpas.mpas_notelp = '{$noHpPasienWo}'";
			}
		}

		$addWhereOuter = "";
		if (!empty($post['cbJenisKunjungan'])) {
			if (!empty($post['jenisKunjungan'])) {

				$addWhereOuter .= "
				AND (";

				foreach ($post['jenisKunjungan'] as $key => $kodeJenisKunj) {
					if($key > 0) {
						$addWhereOuter .= 
						"OR ";
					}
					$addWhereOuter .= "';' || tbl.kode_kunj_ulang || ';' LIKE '%;'|| '{$kodeJenisKunj}'|| ';%'";
				}

				$addWhereOuter .= "
				)";
			}
		}

		$where = "";
		if (count($clause)) {
			$where .= 'WHERE ' . implode(' AND ', $clause);
		}
		$data = $this->db->query("
            select * from (
                select
                    (select count(*) from det_trans_labu_darah where trans_labu_darah_tlabudrh_id = tl.tlabudrh_id and dtlabudrh_is_retur = '0') as jumlah_labu,
                    tl.ref_jenis_darah_rjdrh_kode as kode_jenis_darah,
                    rjdrh_nama as nama_jenis_darah,
                    tl.tlabudrh_is_wash,
                    rjd.rjdrh_kode_wash,
                    case when tl.mst_pegawai_mpg_kode is null then 1 else 0 end is_residen,
                    tl.mst_pegawai_mpg_kode,
                    trim(mp.mpg_gelar_depan || ' ' || initcap(mp.mpg_nama) || mp.mpg_gelar_belakang) as nama_pegawai,
                    tl.mst_peg_res_mpres_kode,
                    NULL::TEXT nama_residen_nim,
                    NULL::TEXT nama_residen,
                    tl.tlabudrh_nama_peminta nama_residen_manual,
                    tl.tlabudrh_id,
                    tl.tlabudrh_noreg,
                    to_char(tl.tlabudrh_tgl_req,'dd-mm-yyyy') as tgl_req,
                    to_char(tl.tlabudrh_tgl_req,'dd-mm-yyyy hh24:mi:ss') as tgl_jam_req,
                    trr.mst_ruang_msr_kode, 
                    mr.msr_nama,
                    trr.ref_kelas_rkls_kode, 
                    trr.trrwt_id,
                    rk.rkls_nama,
                    tl.tlabudrh_no,
                    tl.ref_goldar_rgd_kode,
                    rg.rgd_nama,
                    tl.tlabudrh_rhesus,
                    case when tl.tlabudrh_rhesus = '1' then 'positif' when tl.tlabudrh_rhesus = '2' then 'negatif' else ' ' end as rhesus_nama,
                    tl.ref_goldar_rgd_kode_konf,
                    rg2.rgd_nama rgd_nama_konf,
                    tl.tlabudrh_rhesus_konf,
                    case when tl.tlabudrh_rhesus_konf = '1' then 'positif' when tl.tlabudrh_rhesus_konf = '2' then 'negatif' else ' ' end as rhesus_nama_konf,
                    mp.mpg_gelar_depan,
                    initcap(mp.mpg_nama) mpg_nama,
                    mp.mpg_gelar_belakang,
                    tl.tlabudrh_pengambil,
                    tl.mst_unit_instalasi_mins_kode kode_ruang, 
                    initcap(mi.mins_nama) mins_nama,
                    tpp.mst_produk_mpro_kode, 
                    mpro.mpro_nama,
                    tl.tlabudrh_jumlah_permintaan,
                    tl.tlabudrh_ket_diag,
                    (case when TLABUDRH_STATUS_VERIF = '1' then 'on process' when TLABUDRH_STATUS_VERIF = '2' then 'ditolak' when TLABUDRH_STATUS_VERIF = '3' then 'selesai' else 'work order' end) as status_verif
                    ,COALESCE(tlabudrh_status_verif, '0') kode_status_verif
                    ,tlabudrh_no_wo no_wo_labu
                    ,COALESCE(tl.tlabudrh_isbatal, '0') tlabudrh_isbatal
                    ,tl.ref_alasan_rals_kode
                    ,tl.tlabudrh_ket_batal
                    ,tl.tlabudrh_bataldate
                    ,tl.tlabudrh_userbatal
                    ,tl.tlabudrh_keterangan
                    ,to_char(tl.tlabudrh_tgl_pakai,'dd-mm-yyyy') as tgl_pakai
                    ,to_char(tl.tlabudrh_tgl_pakai,'hh24:mi:ss') as jam_pakai
                    ,to_char(tl.tlabudrh_tgl_pakai,'dd-mm-yyyy hh24:mi:ss') as tgl_jam_pakai
                    ,tl.trans_kunj_pasien_tkpas_id
                    ,tl.tlabudrh_nomr
                    ,tkp.tkpas_noreg
                    ,to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy') as tgl_reg
                    ,to_char(tkp.tkpas_tgl_reg,'dd-mm-yyyy hh24:mi:ss') as tgl_jam_reg
                    ,mpas.mpas_nama
                    ,mpas.ref_goldar_rgd_kode as kode_goldar_mpas
                    ,rg3.rgd_nama rgd_nama_mpas
                    ,mpas.mpas_rhesus
                    ,case when mpas.mpas_rhesus = '1' then 'positif' when mpas.mpas_rhesus = '2' then 'negatif' else ' ' end as rhesus_nama_mpas
                    ,to_char(mpas.mpas_tgl_lhr,'dd-mm-yyyy') as tgl_lahir
                    ,(
                        EXTRACT(YEAR FROM AGE(NOW(), mpas.mpas_tgl_lhr))::TEXT || ' th'
                        || ' ' || EXTRACT(MONTH FROM AGE(NOW(), mpas.mpas_tgl_lhr))::TEXT || ' bl'
                        || ' ' || EXTRACT(DAY FROM AGE(NOW(), mpas.mpas_tgl_lhr))::TEXT || ' hari'
                    ) as umur
                    ,mpas.mpas_alamat
                    ,rjit.rjit_nama as jenis_indikasi_transfusi
                    ,case
                        when (
                            select count(tcb.trans_kunj_pasien_tkpas_id)
                            from trans_cara_bayar tcb
                            where tcb.trans_kunj_pasien_tkpas_id = tkp.tkpas_id) > 0
                        then (
                            select STRING_AGG(rcb.rcb_nama::TEXT, ', ' ORDER BY tcb.tcbyr_no_urut asc)
                            from trans_cara_bayar tcb
                            inner join ref_cara_bayar rcb on rcb.rcb_kode = tcb.ref_cr_byr_rcb_kode
                            where tcb.trans_kunj_pasien_tkpas_id = tkp.tkpas_id
                        ) else (
                            select STRING_AGG(rcb.rcb_nama::TEXT, ', ' ORDER BY tcb.tcbyr_no_urut asc)
                            from trans_cara_bayar tcb
                            inner join ref_cara_bayar rcb on rcb.rcb_kode = tcb.ref_cr_byr_rcb_kode
                            where tcb.trans_kunj_pasien_tkpas_id = tkp.tkpas_id_utama
                        ) end cara_bayar
                    ,tl.tlabudrh_is_cito
                    ,tl.tlabudrh_jenis_pemeriksaan_drh
                    ,NULL::TEXT as kode_kunj_ulang
                    ,mpas_notelp as no_telp
                from trans_labu_darah tl
                    left join trans_pelayanan_pasien tpp on tpp.tppas_id = tl.tlabudrh_tppas_id
                    left join mst_produk mpro on mpro.mpro_kode = tpp.mst_produk_mpro_kode
                    left join trans_ruang_rawat trr on trr.trrwt_id = tl.trans_ruang_rawat_trrwt_id
                    left join mst_ruang mr on mr.msr_kode = trr.mst_ruang_msr_kode
                    left join ref_kelas rk on rk.rkls_kode = trr.ref_kelas_rkls_kode
                    left join ref_goldar rg on rg.rgd_kode = tl.ref_goldar_rgd_kode 
                    left join ref_goldar rg2 on rg2.rgd_kode = tl.ref_goldar_rgd_kode_konf 
                    left join mst_pegawai mp on mp.mpg_kode = tl.mst_pegawai_mpg_kode
                    left join mst_unit_instalasi mi on mi.mins_kode = tl.mst_unit_instalasi_mins_kode
                    --left join mst_peg_resident mpres on mpres.mpres_kode = tl.mst_peg_res_mpres_kode
                    left join ref_jenis_darah rjd on rjd.rjdrh_kode = tl.ref_jenis_darah_rjdrh_kode
                    left join ref_jenis_indikasi_transfusi rjit on rjit.rjit_kode = tl.ref_jns_indik_transf_rjit_kode
                    
                    join trans_kunj_pasien tkp on tkp.tkpas_id = tl.trans_kunj_pasien_tkpas_id
                    join mst_pasien mpas on mpas.mpas_norm = tl.tlabudrh_nomr
                    left join ref_goldar rg3 on rg3.rgd_kode = mpas.ref_goldar_rgd_kode 
                    " . $where . "
                    and tl.tlabudrh_is_komponen = '1'
                    order by tlabudrh_no_wo, tl.tlabudrh_id
            ) TBL
            WHERE 1 = 1
                {$addWhereOuter}
        ");
		return $data;
	}

	public function getDataWOLabuDarahCetakSpkd($idLabuDarah) {
		$data = $this->db->query("
			SELECT
				TL.TLABUDRH_NOMR \"noRm\",
				MPAS.MPAS_NAMA \"nama\",
				to_char(MPAS.MPAS_TGL_LHR, 'DD-MM-YYYY') \"tanggalLahir\",
				CASE WHEN MPAS.MPAS_GENDER = 'L' THEN 'Laki-Laki' WHEN MPAS.MPAS_GENDER = 'P' THEN 'Perempuan' END \"jk\",
				MPAS.MPAS_ALAMAT \"alamat\",
				CASE WHEN MPAS.MPAS_ALAMAT IS NOT NULL THEN initcap(MPAS.MPAS_ALAMAT) END || ', ' ||
				CASE WHEN RKL.RKL_NAMA IS NOT NULL THEN initcap(RKL.RKL_NAMA) END || ', ' ||
				CASE WHEN RKC_NAMA IS NOT NULL THEN initcap(RKC_NAMA) END || ', ' ||
				CASE WHEN RKO_NAMA IS NOT NULL THEN initcap(RKO_NAMA) END AS \"alamatFull\",
				CASE
					WHEN (
						SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID)
						FROM TRANS_CARA_BAYAR TCB
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPAS.TKPAS_ID) > 0
					THEN (
						SELECT STRING_AGG(TCB.REF_CR_BYR_RCB_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPAS.TKPAS_ID
					) ELSE (
						SELECT STRING_AGG(TCB.REF_CR_BYR_RCB_KODE::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPAS.TKPAS_ID_UTAMA
					) END \"kodeCaraBayar\",
				CASE
					WHEN (
						SELECT COUNT(TCB.TRANS_KUNJ_PASIEN_TKPAS_ID)
						FROM TRANS_CARA_BAYAR TCB
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPAS.TKPAS_ID) > 0
					THEN (
						SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPAS.TKPAS_ID
					) ELSE (
						SELECT STRING_AGG(RCB.RCB_NAMA::TEXT, ' , ' ORDER BY TCB.TCBYR_NO_URUT ASC)
						FROM TRANS_CARA_BAYAR TCB
						INNER JOIN REF_CARA_BAYAR RCB ON RCB.RCB_KODE = TCB.REF_CR_BYR_RCB_KODE
						WHERE TCB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKPAS.TKPAS_ID_UTAMA
					) END \"caraBayar\",
				COALESCE(MSR.MSR_NAMA, MUI.MINS_NAMA) \"perujuk\",
				(
					SELECT STRING_AGG(initcap(DTDAKHIR_KET_DIAG)::TEXT, ', ' ORDER BY DTDAKHIR_NO_URUT_INPUT_DKT ASC)
					FROM TRANS_MR_DIAGNOSA DTDAKHIR
					WHERE DTDAKHIR.TR_KUNJ_PAS_TKPAS_ID = TKPAS.TKPAS_ID
						AND DTDAKHIR_NO_URUT_INPUT_DKT IS NOT NULL
						AND DTDAKHIR_ISBATAL = '0'
						AND DTDAKHIR_IS_BATAL_DKT = '0'
				) \"diagnosis\",
				TL.TRANS_KUNJ_PASIEN_TKPAS_ID \"idKunjungan\",
			    TL.TLABUDRH_NOREG \"noreg\",
			    TL.TLABUDRH_NO \"noLabu\",
			    TL.TLABUDRH_ID \"idLabu\",
				TLABUDRH_NO_WO \"noWoLabu\",
				TL.REF_JENIS_DARAH_RJDRH_KODE \"kodeJenisDarah\",
				RJDRH_NAMA \"jenisDarah\",
			    RG.RGD_NAMA
			    	|| CASE WHEN TL.TLABUDRH_RHESUS IS NOT NULL THEN ' (' END
			    	|| CASE WHEN TL.TLABUDRH_RHESUS = '1' THEN 'positif' WHEN TL.TLABUDRH_RHESUS = '2' THEN 'negatif' END
			    	|| CASE WHEN TL.TLABUDRH_RHESUS IS NOT NULL THEN ')' END AS \"goldarRhesus\",
			    RG2.RGD_NAMA
			    	|| CASE WHEN TL.TLABUDRH_RHESUS_KONF IS NOT NULL THEN ' (' END
			    	|| CASE WHEN TL.TLABUDRH_RHESUS_KONF = '1' THEN 'positif' WHEN TL.TLABUDRH_RHESUS_KONF = '2' THEN 'negatif' END
			    	|| CASE WHEN TL.TLABUDRH_RHESUS_KONF IS NOT NULL THEN ')' END AS \"goldarRhesusKonf\",
			    TL.TLABUDRH_JUMLAH_PERMINTAAN \"jumlahPermintaan\",
			    TL.TLABUDRH_JUMLAH_PERMINTAAN || CASE WHEN TL.TLABUDRH_JNS_SATUAN_KANTONG IS NOT NULL THEN ' (' || TL.TLABUDRH_VOLUME_KANTONG || CASE WHEN TL.TLABUDRH_JNS_SATUAN_KANTONG = '1' THEN 'Kolf' WHEN TL.TLABUDRH_JNS_SATUAN_KANTONG = '2' THEN 'ml' END || ')'END AS \"jumlahPermintaanTeks\",
				TL.REF_JNS_INDIK_TRANSF_RJIT_KODE \"kodeIndikasiTransfusi\",
				RJIT.RJIT_NAMA \"indikasiTransfusi\",
			    TO_CHAR(TL.TLABUDRH_TGL_REQ, 'DD-MM-YYYY HH24:MI') \"tanggalPermintaan\",
			    TO_CHAR(TL.TLABUDRH_TGL_PAKAI, 'DD-MM-YYYY HH24:MI') \"tanggalPakai\",
			    CASE WHEN TL.MST_PEGAWAI_MPG_KODE IS NOT NULL THEN
			    	(
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ' AND NOT MP.MPG_GELAR_DEPAN = '-') THEN MP.MPG_GELAR_DEPAN END ||
						CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ' AND NOT MP.MPG_GELAR_DEPAN = '-') THEN ' ' END ||
						INITCAP(MP.MPG_NAMA) ||
						CASE WHEN (MP.MPG_GELAR_BELAKANG IS NOT NULL AND NOT MP.MPG_GELAR_BELAKANG = ' ' AND NOT MP.MPG_GELAR_BELAKANG = '-') THEN ', ' ||
						MP.MPG_GELAR_BELAKANG ELSE '' END
			    	)
			    	WHEN TL.MST_PEG_RES_MPRES_KODE IS NOT NULL THEN INITCAP(TL.TLABUDRH_NAMA_PEMINTA)
			    	ELSE INITCAP(TL.TLABUDRH_NAMA_PEMINTA) END AS \"namaPeminta\",
			    TL.TLABUDRH_KETERANGAN \"keterangan\",
			    TL.TLABUDRH_KETERANGAN_UPTD \"keteranganUptd\",
			    TL.TLABUDRH_IS_CITO \"isCito\",
			    CASE WHEN TL.TLABUDRH_JENIS_PEMERIKSAAN_DRH = '1' THEN 'Coombtest' WHEN TL.TLABUDRH_JENIS_PEMERIKSAAN_DRH = '2' THEN 'Pemeriksaan Rhesus' ELSE '' END AS \"pemeriksaan\"
			FROM TRANS_LABU_DARAH TL
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TL.MST_PEGAWAI_MPG_KODE
			--LEFT JOIN MST_PEG_RESIDENT MPRES ON MPRES.MPRES_KODE = TL.MST_PEG_RES_MPRES_KODE
			LEFT JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TL.TLABUDRH_NOMR
			LEFT JOIN REF_KELURAHAN RKL ON RKL.RKL_KODE = MPAS.REF_KELURAHAN_RKL_KODE
			LEFT JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = MPAS.REF_KECAMATAN_RKC_KODE
			LEFT JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = MPAS.REF_KOTAKAB_RKO_KODE
			LEFT JOIN TRANS_KUNJ_PASIEN TKPAS ON TKPAS.TKPAS_ID = TL.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN REF_GOLDAR RG ON RG.RGD_KODE = TL.REF_GOLDAR_RGD_KODE
			LEFT JOIN REF_GOLDAR RG2 ON RG2.RGD_KODE = TL.REF_GOLDAR_RGD_KODE_KONF
			LEFT JOIN REF_JENIS_DARAH RJD ON RJD.RJDRH_KODE = TL.REF_JENIS_DARAH_RJDRH_KODE
			LEFT JOIN REF_JENIS_INDIKASI_TRANSFUSI RJIT ON RJIT.RJIT_KODE = TL.REF_JNS_INDIK_TRANSF_RJIT_KODE
			LEFT JOIN TRANS_RUANG_RAWAT TRRWT ON TRRWT.TRRWT_ID = TL.TRANS_RUANG_RAWAT_TRRWT_ID
			LEFT JOIN MST_RUANG MSR ON MSR.MSR_KODE = TRRWT.MST_RUANG_MSR_KODE
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TL.MST_UNIT_INSTALASI_MINS_KODE
			WHERE TL.TLABUDRH_NO_WO = '$idLabuDarah'
			AND TL.TLABUDRH_IS_KOMPONEN = '1'
			AND COALESCE(TL.TLABUDRH_ISBATAL, '0') = '0'
			ORDER BY TLABUDRH_NO_WO, TL.TLABUDRH_ID
			");
		return $data;
	}

	public function getGoldarRhesus($idKunj) {
		$data = $this->db->query("
			SELECT
				MPAS_NORM,
				REF_GOLDAR_RGD_KODE,
				MPAS_RHESUS
			FROM TRANS_KUNJ_PASIEN TKPAS
			JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TKPAS.TKPAS_NOMR
			WHERE TKPAS_ID = $idKunj
		");
		return $data;
	}

	public function loadMstRs() {
		$where = "";
		if (defined('MRS_ID')) {
			$where .= " AND MRS_ID = ". MRS_ID;
		} else {
			$where .= " AND MRS_ID = 1";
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
				,MR.MRS_KODE_INSTITUSI AS KODE_INSTITUSI
				,MR.MRS_NAMA_INSTITUSI AS NAMA_INSTITUSI
				,MP.MPPKRS_KODE AS KODE_PPKRS
				,MP.MPPKRS_NAMA AS NAMA_PPKRS
			FROM MST_RS MR
			LEFT JOIN REF_KELURAHAN RK ON RK.RKL_KODE = MR.REF_KELURAHAN_RKL_KODE
			LEFT JOIN REF_JENIS_RS RJS ON RJS.RJRS_KODE = MR.REF_JENIS_RS_RJRS_KODE
			LEFT JOIN MST_PPKRS MP ON MP.MPPKRS_KODE = MR.MRS_KODE
			WHERE COALESCE(MR.MRS_ISAKTIF, 0) = 1 $where
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getDataSampleWOLabuDarah($idLabuDarah) {
		$data = $this->db->query("
			SELECT
				TSPLD_ID,
				TRANS_LABU_DRH_TLABUDRH_ID,
				TSPLD_NO_SAMPLE,
				TO_CHAR(TSPLD_TGL_AMBIL,'DD-MM-YYYY HH24:MI') AS TGL_AMBIL,
				(CASE WHEN TSPLD_STATUS_VERIF = '1' THEN 'Verif' ELSE 'Belum Verif' END) AS STATUS_VERIF
			FROM TRANS_SAMPLE_PASIEN_LABU_DARAH
			WHERE TRANS_LABU_DRH_TLABUDRH_ID = " . $idLabuDarah . " AND TSPLD_ISBATAL = '0'");
		return $data;
	}
	public function getDataSampleWOLabuDarah2($idLabuDarah, $noSampel='') {
		$data = $this->db->query("
			SELECT
				TSPLD_ID,
				TRANS_LABU_DRH_TLABUDRH_ID,
				TSPLD_NO_SAMPLE,
				TO_CHAR(TSPLD_TGL_AMBIL,'DD-MM-YYYY HH24:MI') AS TGL_AMBIL,
				(CASE WHEN TSPLD_STATUS_VERIF = '1' THEN 'Verif' ELSE 'Belum Verif' END) AS STATUS_VERIF
			FROM TRANS_SAMPLE_PASIEN_LABU_DARAH
			WHERE TRANS_LABU_DRH_TLABUDRH_ID = '$idLabuDarah'
			AND TSPLD_NO_SAMPLE = '$noSampel'
			AND TSPLD_ISBATAL = '0'
			");
		return $data;
	}

	public function getIdKunjNoregAsal($idKunj) {
		$query = $this->db->query("
			SELECT
				TKPAS_ASAL.TKPAS_ID,
				TKPAS_ASAL.TKPAS_NOREG
			FROM TRANS_KUNJ_PASIEN TKPAS
			JOIN TRANS_KUNJ_PASIEN TKPAS_ASAL ON TKPAS_ASAL.TKPAS_NOREG = TKPAS.TKPAS_NOREG_ASAL
			WHERE TKPAS.TKPAS_ID = '$idKunj'
		");
		$data = $query->row_array();
		return $data;
	}

	/**
	 * FUNGSI LOAD DATA DETAIL LABU DARAH
	 */
	public function getDetailLabuDarah($key) {
		$data = $this->db->query("
                    SELECT  DTLABUDRH_NO_KANTONG, 
                            DTLABUDRH_IS_RETUR, 
                            MPRO_NAMA 
                    FROM DET_TRANS_LABU_DARAH 
                    JOIN TRANS_LABU_DARAH ON TRANS_LABU_DARAH.TLABUDRH_ID = DET_TRANS_LABU_DARAH.TRANS_LABU_DARAH_TLABUDRH_ID
                    JOIN MST_PRODUK ON MST_PRODUK.MPRO_KODE = TRANS_LABU_DARAH.MST_PRODUK_MPRO_KODE
                    WHERE TRANS_LABU_DARAH_TLABUDRH_ID = '$key'
                ");
		return $data;
	}

	/**
	 * FUNGSI LOAD DETAIL JENIS DARAH
	 */
	public function getDetailDarah($labu, $jenis) {
		$data = $this->db->query("
                    SELECT TLD.DTLABUDRH_ID,
                    TO_CHAR(TLD.DTLABUDRH_TGL_PAKAI, 'DD-MM-YYYY HH24:MI') AS TGL_PAKAI,
                    TLD.DTLABUDRH_NO_KANTONG,
                    TLD.DTLABUDRH_IS_RETUR,
                    TLD.REF_JENIS_DARAH_RJDRH_KODE,RJD.RJDRH_NAMA
                    FROM DET_TRANS_LABU_DARAH TLD
                    LEFT JOIN REF_JENIS_DARAH RJD ON RJD.RJDRH_KODE = TLD.REF_JENIS_DARAH_RJDRH_KODE
                    WHERE TLD.TRANS_LABU_DARAH_TLABUDRH_ID=" . $labu . "
                    AND TLD.REF_JENIS_DARAH_RJDRH_KODE=" . $jenis . "
                    ORDER BY TLD.DTLABUDRH_ID");
		return $data;
	}

	public function updateKeteranganCheckoutIRNA($params=array()) {
		$ret = array('status'=>1,'message'=>'Perubahan berhasil disimpan');
		if (!empty($params['id_checkout'])) {
			$this->db->where('tregkel_id',$params['id_checkout']);
			$this->db->set('ref_alasan_rals_kode_pulang',$params['alasan_pulang_lambat']);
			$this->db->set('tregkel_ket_pulang',$params['ket_alasan_pulang_lambat']);
			$res = $this->db->update('trans_registrasi_keluar');
			if ($this->db->affected_rows() < 1) {
				$ret['status'] = 0;
				$ret['message'] = 'Perubahan belum disimpan';
			}
		}
		return $ret;
	}

	public function loadCheckout($idKunjungan) {
		$data = $this->db->query("
            SELECT TRK.*,
                   TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY') AS TGL_CHECKOUT,
                   TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'HH24:MI:SS') AS JAM_CHECKOUT,
                   TO_CHAR(TRK.TREGKEL_TGLJAM_MENINGGAL, 'DD-MM-YYYY') AS TGL_MENINGGAL,
                   TO_CHAR(TRK.TREGKEL_TGLJAM_MENINGGAL, 'HH24:MI:SS') AS JAM_MENINGGAL,
                   TRK.MST_ICD10CODE_MICD10_KODE AS KODE_DIAGNOSA_KELUAR,
                   INITCAP(TRK.TREGKEL_DIAGNOSA) TREGKEL_DIAGNOSA,
                   RCK.RCK_KODE,
                   RKK.RKK_KODE,
                   RSM.RSM_KODE,
                   RJD.RJDIAG_KODE,
                   MICO.MICD10_PENYAKIT,
                   TRR.MST_RUANG_MSR_KODE,
                   TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG_MASUK,
                   TO_CHAR(TKP.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG_MASUK,
                   TRK.TREGKEL_NO_SURAT_KEMATIAN AS NO_SURAT_KEMATIAN,
                   TRK.REF_ALASAN_RALS_KODE_PULANG AS KODE_ALASAN_PULANG_LAMBAT,
                   TRK.TREGKEL_KET_PULANG AS KET_ALASAN_PULANG_LAMBAT,
                   TRK.MST_PPKRS_MPPKRS_KODE AS KODE_PPKRS,
                   TRK.TREGKEL_NAMA_PPK AS NAMA_PPKRS
            FROM   TRANS_REGISTRASI_KELUAR TRK 
                   LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                   LEFT JOIN REF_CARA_KELUAR RCK ON TRK.REF_CARA_KELUAR_RCK_KODE = RCK.RCK_KODE
                   LEFT JOIN REF_KEADAAN_KELUAR RKK ON TRK.REF_KEADAAN_KELUAR_RKK_KODE = RKK.RKK_KODE
                   LEFT JOIN REF_SEBAB_MENINGGAL RSM ON TRK.REF_SEBAB_MENINGGAL_RSM_KODE = RSM.RSM_KODE
                   LEFT JOIN REF_JENIS_DIAGNOSA RJD ON TRK.REF_JENIS_DIAGNOSA_RJDIAG_KODE = RJD.RJDIAG_KODE
                   LEFT JOIN MST_ICD10CODE MICO ON TRK.MST_ICD10CODE_MICD10_KODE = MICO.MICD10_KODE
				   JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
            WHERE  TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjungan'
            AND COALESCE(TRR.TRRWT_ID,0) = (
                        SELECT COALESCE(MAX(TRR2.TRRWT_ID),0) 
                        FROM TRANS_RUANG_RAWAT TRR2
                        JOIN MST_RUANG MR ON MR.MSR_KODE = TRR2.MST_RUANG_MSR_KODE
                        WHERE TRR2.TRANS_KUNJ_PASIEN_TKPAS_ID = TRK.TRANS_KUNJ_PASIEN_TKPAS_ID
                        AND (TRR2.TRRWT_ISBATAL IS NULL OR TRR2.TRRWT_ISBATAL = '0')
                        AND REF_FUNGSI_RUANG_RFR_KODE <> '3'
                    )
        ");

		if (!$data->num_rows()) {
			$data = $this->db->query("SELECT
				MST_PEGAWAI_MPG_KODE_DKT AS KODE_DOKTER,
				(SELECT TRIM(MPG_GELAR_DEPAN||' '||MPG_NAMA||' '||MPG_GELAR_BELAKANG) FROM MST_PEGAWAI WHERE MPG_KODE = MST_PEGAWAI_MPG_KODE_DKT) AS NAMA_DOKTER,
				TRM_IS_MENINGGAL,
				TO_CHAR(TRM_TGLJAM_MENINGGAL, 'DD-MM-YYYY') AS TGL_MENINGGAL,
				TO_CHAR(TRM_TGLJAM_MENINGGAL, 'HH24:MI:SS') AS JAM_MENINGGAL,
				REF_CARA_KELUAR_RCK_KODE AS RCK_KODE,
				REF_KEADAAN_KELUAR_RKK_KODE AS RKK_KODE,
				INITCAP(TRM_KET_DIAG) AS TREGKEL_DIAGNOSA,
				REF_JENIS_DIAGNOSA_RJDIAG_KODE AS RJDIAG_KODE,
				REF_SEBAB_MENINGGAL_RSM_KODE AS RSM_KODE,
				MST_ICD10CODE.MICD10_PENYAKIT,
				MST_ICD10CODE.MICD10_KODE AS KODE_DIAGNOSA_KELUAR,
				(
					SELECT TSKP_NO_SURAT_KEMATIAN_LENGKAP 
					FROM TRANS_SURAT_KEMATIAN_PAS 
					WHERE TSKP_ISBATAL = '0' 
					AND TRANS_SURAT_KEMATIAN_PAS.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjungan'
				) AS NO_SURAT_KEMATIAN,
				TRM.MST_PPKRS_MPPKRS_KODE AS KODE_PPKRS,
				TRM.TRM_NAMA_PPK AS NAMA_PPKRS
			FROM TRANS_RESUME_MEDIS TRM
			LEFT JOIN MST_ICD10CODE ON MST_ICD10CODE.MICD10_KODE = TRM.MST_ICD10CODE_MICD10_KODE
			WHERE TRM.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjungan'");
		}

		return $data;
	}

	/*
	 * view instalasi rawat inap
	 */

	public function getPoliklinikIrna() {
		$data = $this->db->query("SELECT 
                MINS_NAMA,MINS_KODE,MINS_ISAKTIF 
                FROM MST_UNIT_INSTALASI 
                WHERE MINS_PARENT = '02' 
                ORDER BY MINS_NAMA ASC");
		return $data;
	}

	/*
	 * load alasan batal
	 */

	public function getAlasanBatal() {
		$data = $this->db->query("SELECT 
                RALS_KODE, RALS_NAMA, RALS_ISAKTIF 
                FROM REF_ALASAN 
                ORDER BY RALS_NAMA");
		return $data;
	}

	/*
	 * load jenis infeksi
	 */

	public function getJenisInfeksi() {
		$data = $this->db->query("
			SELECT RJINFEK_KODE
				,RJINFEK_NAMA
				,RJINFEK_ISAKTIF
			FROM REF_JENIS_INFEKSI
			WHERE COALESCE(RJINFEK_ISAKTIF, '0') = '1'
			ORDER BY RJINFEK_NAMA ASC
		");
		return $data;
	}

	/*
	 * load status pasien inos
	 */

	public function getStatusPasienInos() {
		$data = $this->db->query("
			SELECT RSPI_KODE
				,RSPI_NAMA
				,RSPI_ISAKTIF
			FROM REF_STATUS_PASIEN_INOS
			WHERE COALESCE(RSPI_ISAKTIF, '0') = '1'
			ORDER BY RSPI_NAMA
		");
		return $data;
	}

	/*
	 * load penyebab infeksi
	 */

	public function getSebabInfeksi() {
		$data = $this->db->query("
			SELECT RPI.RPI_KODE
				,RPI.RPI_NAMA
				,RPI.RPI_ISAKTIF
			FROM REF_PENYEBAB_INFEKSI RPI
			WHERE COALESCE(RPI.RPI_ISAKTIF, '0') = '1'
			ORDER BY RPI.RPI_NAMA ASC
		");
		return $data;
	}

	/**
	 * pencarian list kunjungan by id kunjungan
	 */
	public function appendListByIdKunj($params) {
		$data = $this->db->query("
                SELECT TKPAS_ID, TKPAS_NOREG, MPAS_NAMA FROM TRANS_KUNJ_PASIEN TKP LEFT JOIN MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM WHERE TKP.TKPAS_ID = '$params'
            ");
		return $data;
	}

	/*
	 * pencarian nama tindakan berdasarkan kata kunci (kode irna = 02 , kategori_ply = 1)
	 */

	public function getNamaTindakan($key) {
		$query = $this->db->query("SELECT MPRO_KODE, MPRO_NAMA 
                FROM MAP_PRODUK_INSTALASI A 
                RIGHT JOIN MST_PRODUK B on B.MPRO_KODE = A.MPIN_MPRO_KODE 
                WHERE MPRO_ISGROUP != '1' 
                AND MPIN_MINS_KODE = '02'
                OR MPRO_PARENT IN 
                    (SELECT MPIN_MPRO_KODE 
                    FROM MAP_PRODUK_INSTALASI 
                    WHERE MPIN_MINS_KODE = '02') 
                AND (LOWER(MPRO_NAMA) LIKE '%" . $key . "%' OR LOWER(MPRO_KODE) LIKE '%" . $key . "%')
                AND REF_KATEGORI_PLY_RKPL_KODE = 1
                ORDER BY MPRO_NAMA");
		return $query;
	}

	/*
	 * pencarian nama tindakan berdasarkan kata kunci (kode irna = 02 , kategori_ply = 1)
	 */

	public function getNamaTindakanOp($key) {
		$query = $this->db->query("
               SELECT MPRO_KODE
                    ,MPRO_NAMA
                    ,MOTOPR_KODE 
                    ,MOTOPR_NAMA
                    ,MOTOPR_KETERANGAN
                    ,MOTOPR_ESTIMASI_WAKTU
                FROM MST_PRODUK MPRO
                LEFT JOIN MST_ORDER_TIND_OPERASI MOTO ON MPRO.MPRO_KODE = MOTO.MST_PRODUK_MPRO_KODE
                WHERE 
                     REF_KATEGORI_PLY_RKPL_KODE = 1
                     AND MPRO_TIPE_TIND = '1'
                     AND MPRO_ISAKTIF = '1'
                     AND (LOWER(MPRO_NAMA) LIKE LOWER('%" . $key . "%') OR LOWER(MPRO_KODE) LIKE LOWER('%" . $key . "%'))
                     ORDER BY MPRO_NAMA
              ");
		return $query;
	}

	/**
	 * fungsi get all ruang oka
	 */
	public function getAllRuangOKA() {
		$isAdmin = $this->session->userdata('isadmin'); //session isAdmin
		$groupUnitIn = $this->session->userdata('group_unit'); //get session user include (0101#02) / (010101#02)
		$stringUnitIn = str_replace('#', "', '", $groupUnitIn);
		$stringUnitIn = "'" . $stringUnitIn . "'";
		$sql = '';

		if ($isAdmin == '0') {
			$sql .= " AND MSR_KODE IN ($stringUnitIn)";
		}
		$kodeSetting = getKonstantaString('kode_ruang_operasi');
		$query = $this->db->query("
            SELECT MSR_KODE, MSR_NAMA, MST_UNIT_INSTALASI_MINS_KODE 
                    FROM MST_RUANG 
                    WHERE REF_FUNGSI_RUANG_RFR_KODE = 4
                    AND MSR_KODE IN ('$kodeSetting')
                    " . $sql . "
                    ORDER BY MST_UNIT_INSTALASI_MINS_KODE,MSR_NAMA");
		return $query;
	}

	/*
	 * load nama ruang dengan fungsi ruang operasi
	 */

	public function getAllRuangOp() {
		$query = $this->db->query("
            SELECT MSR_KODE
                    ,MSR_NAMA
                    ,MST_UNIT_INSTALASI_MINS_KODE
                    ,MST_UNIT_INST_MINS_KD_REF
            FROM MST_RUANG
            WHERE REF_FUNGSI_RUANG_RFR_KODE = 4
                    AND MSR_ISAKTIF = '1'                    
            ORDER BY MST_UNIT_INSTALASI_MINS_KODE
                    ,MSR_NAMA
        ");
		return $query;
	}
	
	public function getUnitTindakan($param) {
		$where = "";

		if (!empty($param['kode_pelayanan'])) {
			$where .= " AND MINS_PARENT LIKE '" . $param['kode_pelayanan'] . "%' ";
		}
		
		$query = $this->db->query("
        	SELECT MINS_KODE, MINS_NAMA
            FROM MST_UNIT_INSTALASI
			WHERE MINS_LEVEL = '3'
				AND MINS_ISAKTIF = '1'
				AND MINS_PARENT != '0411'
				$where
				ORDER BY MINS_NAMA");
		return $query;
	}

	/*
	 * load nama kamar rawat di ruang tertentu
	 */

	public function getKamarOp($key) {
		$query = $this->db->query("SELECT MKRWT_KODE, MKRWT_NAMA, REF_KELAS_RLKS_KODE 
                FROM MST_KAMAR_RAWAT
                WHERE MST_RUANG_MSR_KODE = " . $key . "
                ORDER BY MKRWT_NAMA");
		return $query;
	}

	/*
	 * load data trans pelayanan pasien tindakan (kategori_ply = 1)
	 */

	public function getInputTindakan($key) {
		$data = $this->db->query("SELECT RFT.RFTIND_NAMA,
                TPP.TPPAS_ID, TPP.TPPAS_NOREG, TPP.TPPAS_TGL_PLY, TPP.TPPAS_HARGA, 
                TPP.TPPAS_STATUS_BATAL, TPP.REF_ALASAN_RALS_KODE, TPP.TPPAS_KET_BATAL, TPP.TPPAS_IS_CITO, 
                TPEL.TPPLY_ID, TPEL.TPPLY_ISPERSEN, TPEL.TPPLY_DISKON, 
                TPP.TPPAS_USERUPDATE,MU.MU_USERNAME,
                TO_CHAR(TPPAS_TGL_PLY, 'DD-MON-YY HH24:MI') AS TGL_JAM,
                MP.MPRO_NAMA, 
                RKT.RKTIND_NAMA, 
                PEG.MPG_GELAR_DEPAN, PEG.MPG_GELAR_BELAKANG, PEG.MPG_NAMA,
                MR.MSR_NAMA
                FROM TRANS_KUNJ_PASIEN TKP
                LEFT JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_NOREG = TKP.TKPAS_NOREG
                LEFT JOIN TRANS_PELAKSANA_PLY TPEL ON TPEL.TRN_PLYNN_PSN_TPPAS_ID = TPP.TPPAS_ID
                LEFT JOIN MST_USER MU ON MU.MU_USERID = TPP.TPPAS_USERUPDATE
                LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TPP.MST_PRODUK_MPRO_KODE
                LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MP.REF_KLAS_TIND_RKTIND_KODE
                LEFT JOIN MST_PEGAWAI PEG ON PEG.MPG_KODE = TPEL.MST_PEG_MPG_KODE
                LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE 
                JOIN TRANS_PELAKSANA_PLY TPLY ON TPP.TPPAS_ID = TPLY.TRN_PLYNN_PSN_TPPAS_ID
                JOIN REF_FORMASI_TINDAKAN RFT ON TPLY.REF_FRM_TND_RFTIND_KD = RFT.RFTIND_KODE
                WHERE TKP.TKPAS_NOREG = " . $key . " 
                AND REF_KATEGORI_PLY_RKPL_KODE = 1 
                ORDER BY TPP.TPPAS_ID");
		return $data;
	}

	/*
	 * view jenis gas medis
	 */

	public function getGasMedis() {
		$data = $this->db->query("
            SELECT MP.* FROM MST_PRODUK MP 
            WHERE mp.MPRO_PARENT <> '0' AND MP.MPRO_KODE 
            NOT IN(SELECT MP1.MPRO_KODE FROM MST_PRODUK MP1 
                    JOIN MST_PRODUK MP2 ON MP2.MPRO_KODE = MP1.MPRO_PARENT
                    WHERE MP2.MPRO_PARENT = '0') 
            AND REF_KATEGORI_PLY_RKPL_KODE = 5
            AND MPRO_ISAKTIF = '1'
            ORDER BY MPRO_NAMA ASC");
		return $data;
	}

	 public function getMediaKontrasCathlab() {
		$data = $this->db->query("
		SELECT 
		RMKC_KODE AS ID,
		RMKC_NAMA AS TEXT
		FROM REF_MEDIA_KONTRAS_CATHLAB
		WHERE RMKC_IS_AKTIF = 1
		ORDER BY RMKC_NO_URUT_TAMPIL");
		return $data;
	}

	public function getDataOperasi($param) {

		$where = " AND (TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['kode_kunjungan'] . "'";

		if (!empty($param['include_wo_noreg_asal'])) {
			$noreg_asal = $this->get_by('TRANS_KUNJ_PASIEN', "TKPAS_ID = '" . $param['kode_kunjungan'] . "'", true);
			if ($noreg_asal) {
				$where .= " OR TWO.TWOPR_NOREG = '" . $noreg_asal->TKPAS_NOREG_ASAL . "' )";
			}
		} else {
			$where .= ")";
		}

		// add by ratidian for ambil tindakan wo
		if (!empty($param['data_operasi_kunjungan_lain'])) {
			$where = " AND TWO.TRANS_KUNJ_PASIEN_TKPAS_ID != '" . $param['kode_kunjungan'] . "'";
			$where .= " AND DATE_TRUNC('day', TJO.TJOPR_TGL_RENCANA) >= DATE_TRUNC('day', NOW()) ";
			$where .= "AND TWOPR_IS_VERIF IN ('1', '3') 
						AND TWOPR_IS_BATAL = '0' 
						AND TWOPR_JENIS_WO IN ('1', '3')
						AND TWOPR_STATUS = '1'";

			if (!empty($param['norm'])) {
				$where .= " AND TWO.TWOPR_NOMR = '" . $param['norm'] . "'";
			}
		}

		$query = $this->db->query("
			SELECT TWO.TWOPR_ID AS KODE_TRANSAKSI
					,TWO.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
					,TWO.TWOPR_NOREG AS NOREG
					,TWO.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_ASAL
					,TO_CHAR(TWO.TWOPR_TGL_ORDER, 'DD-MM-YYYY HH24:MI') AS TGL_ORDER
					,TO_CHAR(COALESCE(TJO.TJOPR_TGL_RENCANA, TWO.TWOPR_TGL_ORDER), 'DD-MM-YYYY HH24:MI') AS TGL_RENCANA
					,TO_CHAR(COALESCE(TJO.TJOPR_TGL_SELESAI_RENCANA, TWO.TWOPR_TGL_ORDER), 'DD-MM-YYYY HH24:MI') AS TGL_SELESAI_RENCANA
					,TWO.TWOPR_NOREG_TUJUAN AS NOREG_PENUNJANG
					,TWO.TR_KUNJ_PAS_TKPAS_ID_OPR AS KODE_KUNJUNGAN_PENUNJANG
					,COALESCE(TJO.MST_RUANG_MSR_KODE, TWO.MST_RUANG_MSR_KODE) AS KODE_RUANG
					,MR.MSR_NAMA AS NAMA_RUANG
					,COALESCE(TJO.MST_KMR_RWT_MKRWT_KODE, TWO.MST_KAMAR_RAWAT_MKRWT_KODE) AS KODE_KAMAR
					,MK.MKRWT_NAMA AS NAMA_KAMAR
					,COALESCE(TJO.REF_KELAS_RKLS_KODE, TWO.REF_KELAS_RKLS_KODE) AS KODE_KELAS
					,RK.RKLS_NAMA AS NAMA_KELAS
					,TO_CHAR(TJO.TJOPR_TGL_MULAI, 'DD-MM-YYYY HH24:MI') AS TGL_MULAI
					,TO_CHAR(TJO.TJOPR_TGL_SELESAI, 'DD-MM-YYYY HH24:MI') AS TGL_SELESAI
					--,TO_CHAR(COALESCE(TJO.TJOPR_TGL_MULAI, TKP_OPR.TKPAS_TGL_REG), 'DD-MM-YYYY HH24:MI') AS TGL_MULAI
					--,CASE 
					--	WHEN TJO.TJOPR_ID IS NOT NULL
					--		THEN TO_CHAR(TJO.TJOPR_TGL_SELESAI, 'DD-MM-YYYY HH24:MI')
					--	ELSE TO_CHAR((
					--				SELECT MAX(TPP.TPPAS_TGL_PLY)
					--				FROM TRANS_PELAYANAN_PASIEN TPP
					--				WHERE COALESCE(TPP.TPPAS_STATUS_BATAL, '0') = '0'
					--					AND TPP.TRANS_KUNJ_PASIEN_TKPAS_ID = TWO.TR_KUNJ_PAS_TKPAS_ID_OPR
					--				), 'DD-MM-YYYY HH24:MI')
					--	END TGL_SELESAI
					,TWO.TWOPR_JENIS_OPERASI AS KODE_JENIS_OPERASI
					,CASE 
						WHEN TWO.TWOPR_JENIS_OPERASI = '1'
							THEN 'Operasi IBS'
						WHEN TWO.TWOPR_JENIS_OPERASI = '2'
							THEN 'Operasi OK (IGD)'
						WHEN TWO.TWOPR_JENIS_OPERASI = '3'
							THEN 'Operasi OK (ODC)' 
						WHEN TWO.TWOPR_JENIS_OPERASI = '4'
							THEN 'Operasi IBS (ODC)' 
						WHEN TWO.TWOPR_JENIS_OPERASI = '5'
							THEN 'Non Operatif' -- new status for Tindakan
						END NAMA_JENIS_OPERASI
					,CASE 
						WHEN TWO.TWOPR_STATUS = '3'
							OR (
								TWO.TWOPR_STATUS = '2'
								AND TWO.TWOPR_IS_VERIF = '1'
								)
							THEN '1'
						ELSE '0'
						END KODE_WO_STATUS
					,CASE 
						WHEN COALESCE(TWO.TWOPR_IS_BATAL, '0') = '1'
							THEN 'Batal'
						WHEN TWO.TWOPR_STATUS = '1'
							THEN 'Order'
						WHEN TWO.TWOPR_STATUS = '2'
							THEN 'Jadwal'
						WHEN TWO.TWOPR_STATUS = '3'
							THEN 'Selesai'
						END NAMA_WO_STATUS
					,COALESCE(TWO.TWOPR_IS_BATAL, '0') AS IS_BATAL
					,CASE 
						WHEN COALESCE(TWO.TWOPR_IS_BATAL, '0') = '1'
							THEN TWO.TWOPR_USERBATAL
						ELSE COALESCE(TWO.TWOPR_USERUPDATE, TWO.TWOPR_USERINSERT)
						END USER_ID
					,TWO.TWOPR_STATUS_ANESTESI AS STATUS_ANESTESI
					,CASE
						WHEN TWO.TWOPR_JENIS_WO = '3'
							THEN 'Ruang Tindakan'
						ELSE 'Ruang OK'
					END AS NAMA_JENIS_RUANG
					,TWO.TWOPR_JENIS_WO AS JENIS_WO
					,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
					,CASE 
						WHEN (SELECT COUNT(DISTINCT TELO.TELO_ID) FROM TRANS_EMR_LAPORAN_OPERASI TELO 
								WHERE TELO.TRANS_KUNJ_PASIEN_TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
								AND TELO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
								AND TELO.TELO_IS_BATAL = '0'
						) > 0 THEN 1
						ELSE 0
					END AS IS_LAP_OPERASI
				FROM TRANS_WO_OPERASI TWO
				LEFT JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
				LEFT JOIN TRANS_KUNJ_PASIEN TKP_OPR ON TKP_OPR.TKPAS_ID = TWO.TR_KUNJ_PAS_TKPAS_ID_OPR
				LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = COALESCE(TJO.MST_RUANG_MSR_KODE, TWO.MST_RUANG_MSR_KODE)
				LEFT JOIN MST_KAMAR_RAWAT MK ON MK.MKRWT_KODE = COALESCE(TJO.MST_KMR_RWT_MKRWT_KODE, TWO.MST_KAMAR_RAWAT_MKRWT_KODE)
				LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = COALESCE(TJO.REF_KELAS_RKLS_KODE, TWO.REF_KELAS_RKLS_KODE)
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE1
				LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TWO.REF_ALASAN_RALS_KODE
				LEFT JOIN MST_USER MU ON MU.MU_USERID = TWO.TWOPR_USERUPDATE
				WHERE TWOPR_JENIS_WO IN ('1', '3')
					$where
				ORDER BY TWOPR_ID ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/*
	 * load semua data jadwal operasi by trans wo id
	 */

	public function getDataJadwalOperasi($key) {
		$data = $this->db->query("SELECT DISTINCT TJO.TJOPR_ID,
                COALESCE(TO_CHAR(TJO.TJOPR_TGL_DAFTAR, 'DD-MM-YYYY'), TO_CHAR(TWO.TWOPR_TGL_ORDER, 'DD-MM-YYYY')) AS TGL_DAFTAR,
                COALESCE(TO_CHAR(TJO.TJOPR_TGL_DAFTAR, 'HH24:MI'), TO_CHAR(TWO.TWOPR_TGL_ORDER, 'HH24:MI')) AS JAM_DAFTAR,
                TO_CHAR(TJO.TJOPR_TGL_MULAI, 'DD-MM-YYYY') AS TGL_MULAI,
                TO_CHAR(TJO.TJOPR_TGL_MULAI, 'HH24:MI') AS JAM_MULAI,
                TO_CHAR(TJO.TJOPR_TGL_SELESAI, 'DD-MM-YYYY') AS TGL_SELESAI,
                TO_CHAR(TJO.TJOPR_TGL_SELESAI, 'HH24:MI') AS JAM_SELESAI,
                TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'DD-MM-YYYY') AS TGL_RENCANA,
                TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'HH24:MI') AS JAM_RENCANA,
                TJO.TJOPR_DURASI,
                INITCAP(TJO.TJOPR_DIAGNOSA) TJOPR_DIAGNOSA,
                TJO.MST_ICD9CM_ICD9CM_KODE,
                TJO.MST_RUANG_MSR_KODE, MR.MSR_NAMA,
                TJO.MST_KMR_RWT_MKRWT_KODE,MK.MKRWT_NAMA,
                TJO.REF_KELAS_RKLS_KODE,RK.RKLS_NAMA,
                TJO.MST_UNIT_INST_MINS_KODE,MUI.MINS_NAMA,
                TWO.TWOPR_USERUPDATE,
                CASE WHEN TWO.TWOPR_STATUS = '1' THEN 'Belum'
                      WHEN TWO.TWOPR_STATUS = '2' THEN 'Jadwal' 
                      WHEN TWO.TWOPR_STATUS = '3' THEN 'Selesai' 
                      END TWOPR_STATUS,
                MU.MU_USERNAME,
                TJO.TRANS_WO_OPERASI_TWOPR_ID
                FROM TRANS_WO_OPERASI TWO 
                LEFT JOIN TRANS_JADWAL_OPERASI TJO ON TWO.TWOPR_ID = TJO.TRANS_WO_OPERASI_TWOPR_ID
                LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TWO.MST_RUANG_MSR_KODE
                LEFT JOIN MST_KAMAR_RAWAT MK ON MK.MKRWT_KODE = TWO.MST_KAMAR_RAWAT_MKRWT_KODE
                LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TWO.REF_KELAS_RKLS_KODE
                LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE1
                LEFT JOIN MST_USER MU ON MU.MU_USERID = TWO.TWOPR_USERUPDATE
                WHERE TWO.TWOPR_ID = " . $key);
		return $data;
	}

	/*
	 * load semua data tim operator by trans wo id
	 */

	public function getDataOperatorOperasi($key) {
		$data = $this->db->query("
            SELECT TPO.TPOPR_ID,
                   TPO.TPOPR_JNS_PERANGKAT,
                   TPO.REF_FRM_TIND_RFTIND_KODE, 
                   RFT.RFTIND_NAMA,
                   TPO.MST_PEG_MPG_KODE,
                   MP.MPG_NAMA,
                   MP.MPG_GELAR_DEPAN,
                   MP.MPG_GELAR_BELAKANG,
                   TPO.MST_SET_INST_OPR_MSIOPR_KODE,
                   MSIO.MSIOPR_NAMA,
                   MSIO.MST_JNS_OPR_MJOPR_KODE, 
                   MJO.MJOPR_NAMA,
                   TPO.TPOPR_QTY,
                   TPO.TPOPR_STATUS_BATAL
                FROM TRANS_PERANGKAT_OPERASI TPO
                LEFT JOIN TRANS_WO_OPERASI TWO ON TWO.TWOPR_ID = TPO.TRANS_WO_OPERASI_TWOPR_ID
                LEFT JOIN REF_FORMASI_TINDAKAN RFT ON RFT.RFTIND_KODE = TPO.REF_FRM_TIND_RFTIND_KODE
                LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPO.MST_PEG_MPG_KODE
                LEFT JOIN MST_SET_INSTRUMEN_OPERASI MSIO ON MSIO.MSIOPR_KODE = TPO.MST_SET_INST_OPR_MSIOPR_KODE
                LEFT JOIN MST_JENIS_OPERASI MJO ON MJO.MJOPR_KODE = MSIO.MST_JNS_OPR_MJOPR_KODE
                WHERE TPO.TRANS_WO_OPERASI_TWOPR_ID = " . $key . " ORDER BY TPO.TPOPR_ID");

		return $data;
	}

	/*
	 * load semua data tindakan by trans wo id
	 */

	public function getDataTindakanOperasi($key) {
		$data = $this->db->query("
                SELECT 
                DISTINCT TTO.TTOPR_ID,
                TTO.MST_PRODUK_MPRO_KODE,
                MP.MPRO_NAMA, 
                TTO.MST_PAKET_TARIF_MPT_KODE,
                TTO.TTOPR_IS_CITO,
                TTO.TTOPR_STATUS_BATAL,
                CASE WHEN TTO.TTOPR_IS_VERIF = '1' THEN 'Selesai'
                     WHEN TTO.TTOPR_IS_VERIF = '2' THEN 'Batal' 
                     WHEN TTO.TTOPR_IS_VERIF = '3' THEN 'Belum di proses' 
                     END TTOPR_IS_VERIF
                FROM TRANS_TINDAKAN_OPERASI TTO
                JOIN TRANS_WO_OPERASI TWO ON TWO.TWOPR_ID = TTO.TRANS_WO_OPERASI_TWOPR_ID
                JOIN TRANS_PELAYANAN_PASIEN TPP ON TPP.TPPAS_ID = TTO.TTOPR_TPPAS_ID
                LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TTO.MST_PRODUK_MPRO_KODE
                WHERE TTO.TRANS_WO_OPERASI_TWOPR_ID = " . $key . " 
                AND TTO.TTOPR_STATUS_BATAL <> 1    
                ORDER BY TTO.TTOPR_ID");
		return $data;
	}

	/*
	 * load semua data order tindakan by trans wo id
	 */

	public function getDataOrderOperasi($key) {
		$data = $this->db->query("
                SELECT  DISTINCT TTO.TTOPR_ID, 
                        TWO.TWOPR_ID, TJO.TJOPR_ID,
                        TTO.MST_PRODUK_MPRO_KODE,
                        MP.MPRO_NAMA, 
                        TWO.MST_UNIT_INSTALASI_MINS_KODE1,
                        MUI.MINS_NAMA,
                        TWO.MST_KAMAR_RAWAT_MKRWT_KODE,
                        MK.MKRWT_NAMA,
                        TWO.MST_RUANG_MSR_KODE,
                        MR.MSR_NAMA,
                        TWO.TWOPR_STATUS,
                        TWO.REF_KELAS_RKLS_KODE,
                        TWO.TWOPR_STATUS_ANESTESI,
                        TTO.TTOPR_IS_CITO,
                        TTO.TTOPR_STATUS_BATAL,
                        TTO.TTOPR_KET_BATAL,
                        TTO.REF_ALASAN_RALS_KODE, 
                        RA.RALS_NAMA,
                        TO_CHAR(TJO.TJOPR_TGL_DAFTAR, 'DD-MM-YYYY') AS TGL_DAFTAR,
                        TO_CHAR(TJO.TJOPR_TGL_DAFTAR, 'HH24:MI') AS JAM_DAFTAR,
                        TO_CHAR(TJO.TJOPR_TGL_MULAI, 'DD-MM-YYYY HH24:MI') AS TGL_MULAI,
                        TO_CHAR(TJO.TJOPR_TGL_SELESAI, 'DD-MM-YYYY HH24:MI') AS TGL_SELESAI,
                        TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'DD-MM-YYYY') AS TGL_RENCANA,
                        TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'HH24:MI') AS JAM_RENCANA,
                        TJO.TJOPR_DURASI,
                        TJO.TJOPR_DIAGNOSA,
                        TJO.MST_ICD9CM_ICD9CM_KODE,
                        ICD.ICD9CM_KETERANGAN,
                        TWO.TWOPR_IS_VERIF,
                        CASE WHEN TTO.TTOPR_STATUS_BATAL = '1' THEN TTO.TTOPR_USERBATAL 
                            WHEN (TTO.TTOPR_STATUS_BATAL = '0' OR TTO.TTOPR_STATUS_BATAL IS NULL) 
                                AND TTO.TTOPR_USERUPDATE IS NULL THEN TTO.TTOPR_USERINSERT 
                            WHEN (TTO.TTOPR_STATUS_BATAL = '0' OR TTO.TTOPR_STATUS_BATAL IS NULL) 
                                AND TTO.TTOPR_USERUPDATE IS NOT NULL THEN TTO.TTOPR_USERUPDATE END USERID
                FROM TRANS_TINDAKAN_OPERASI TTO 
                LEFT JOIN TRANS_WO_OPERASI TWO ON TWO.TWOPR_ID = TTO.TRANS_WO_OPERASI_TWOPR_ID
                LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TTO.MST_PRODUK_MPRO_KODE
                LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE1
                LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TWO.MST_RUANG_MSR_KODE
                LEFT JOIN MST_KAMAR_RAWAT MK ON MK.MKRWT_KODE = TWO.MST_KAMAR_RAWAT_MKRWT_KODE
                LEFT JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID 
                LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TTO.REF_ALASAN_RALS_KODE
                LEFT JOIN MST_USER MU1 ON MU1.MU_USERID = TTO.TTOPR_USERINSERT
                LEFT JOIN MST_USER MU2 ON MU2.MU_USERID = TTO.TTOPR_USERUPDATE
                LEFT JOIN MST_USER MU3 ON MU3.MU_USERID = TTO.TTOPR_USERBATAL
                LEFT JOIN MST_ICD9CM ICD ON ICD.ICD9CM_KODE = TJO.MST_ICD9CM_ICD9CM_KODE
                WHERE TWO.TWOPR_ID = " . $key . " 
                AND TTOPR_TPPAS_ID IS NULL
                ORDER BY TTO.TTOPR_ID ASC");
		return $data;
	}

	/* TWO.TWOPR_ID = " . $key . " 
	 * update data order tindakan
	 */

	public function insertOrderTindakan($array) {
		$data = $this->ora_call_procedure('SP_ORDER_TINDAKAN', $array);
		return $data;
	}

	/**
	 * wo rujukan
	 * mengambil data tindakan berdasarkan sub poli
	 */
	function getNamaTindakanBySubPoli($sub_poli) {
		$data = $this->ora_call_procedure('PACK_PELAYANAN.P_GETPRODUK_BY_INSTALASI', array(
			':pKodeInstalasi' => $sub_poli,
			':retval' => ''
		));
		return $data;
	}

	/*
	 * cek apakah sudah ada data wo rujukan dengan poli dan tanggal
	 * tanggal = dd-mm-yyyy
	 */

	function checkValidationWoRujukan($noreg, $poliklinik, $tanggal) {
		$query = $this->db->query("
            SELECT TWPOLI_ID
            FROM TRANS_WO_POLI
            WHERE (TWPOLI_ISBATAL IS NULL OR TWPOLI_ISBATAL = '0')
            AND TWPOLI_NOREG = " . $noreg . "
            AND MST_UNIT_INST_MINS_KODE = " . $poliklinik . "
            AND TO_CHAR(TWPOLI_TGL_WO,'DD-MM-YYYY') = '$tanggal'
        ");
		if ($query->num_rows() > 0) {
			return FALSE;
		} else {
			return TRUE;
		}
	}

	/**
	 * fungsi crud wo rujukan
	 */
	public function crudWoRujukan($dataWoRujukan) {
		$nextval = '';
		$sukses = TRUE;
		if (!empty($dataWoRujukan['TWPOLI_ID'])) {
			$this->db->set('mst_unit_inst_mins_kode', $dataWoRujukan['MST_UNIT_INST_MINS_KODE']);
			$this->db->set('twpoli_tgl_wo', "to_date('" . $dataWoRujukan['TWPOLI_TGL_WO'] . "', 'dd-mm-yyyy hh24:MI:SS')", FALSE);
			$this->db->set('twpoli_isbatal', $dataWoRujukan['TWPOLI_ISBATAL']);
			$this->db->set('ref_alasan_rals_kode', $dataWoRujukan['REF_ALASAN_RALS_KODE']);
			$this->db->set('twpoli_ket_batal', $dataWoRujukan['TWPOLI_KET_BATAL']);
			$this->db->set('twpoli_lastupdate', 'NOW()', FALSE);
			$this->db->set('twpoli_userupdate', $dataWoRujukan['TWPOLI_USERUPDATE']);
			if ($dataWoRujukan['TWPOLI_ISBATAL'] == '1') {
				$this->db->set('twpoli_bataldate', 'NOW()', FALSE);
				$this->db->set('twpoli_userbatal', $dataWoRujukan['TWPOLI_USERBATAL']);
			}
			$this->db->where('twpoli_id', $dataWoRujukan['TWPOLI_ID']);
			$this->db->update('trans_wo_poli');
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
		} else {
			$nextval = $this->db->query("SELECT NEXTVAL('sc_trans_wo_penunjang') as nextval")->row()->nextval;
			$this->db->set('twpoli_id', $nextval);
			$this->db->set('trans_kunj_pasien_tkpas_id', $dataWoRujukan['TRANS_KUNJ_PASIEN_TKPAS_ID']);
			$this->db->set('twpoli_noreg', $dataWoRujukan['TWPOLI_NOREG']);
			$this->db->set('twpoli_nomr', $dataWoRujukan['TWPOLI_NOMR']);
			$this->db->set('mst_unit_ins_mns_kd_awl', $dataWoRujukan['MST_UNIT_INS_MNS_KD_AWL']);
			$this->db->set('trn_ruang_rwt_trrwt_id', $dataWoRujukan['TRN_RUANG_RWT_TRRWT_ID']);
			$this->db->set('mst_unit_inst_mins_kode', $dataWoRujukan['MST_UNIT_INST_MINS_KODE']);
			$this->db->set('twpoli_tgl_wo', "to_date('" . $dataWoRujukan['TWPOLI_TGL_WO'] . "', 'dd-mm-yyyy hh24:MI:SS')", FALSE);
			$this->db->set('twpoli_is_verif', $dataWoRujukan['TWPOLI_IS_VERIF']);
			$this->db->set('twpoli_isbatal', '0');
			$this->db->set('ref_alasan_rals_kode', $dataWoRujukan['REF_ALASAN_RALS_KODE']);
			$this->db->set('twpoli_ket_batal', $dataWoRujukan['TWPOLI_KET_BATAL']);
			$this->db->set('twpoli_insertdate', 'NOW()', FALSE);
			$this->db->set('twpoli_userinsert', $dataWoRujukan['TWPOLI_USERINSERT']);
			$this->db->insert('trans_wo_poli');
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
		}
		$response = array(
			'nextval' => $nextval,
			'sukses' => $sukses
		);
		return $response;
	}

	/**
	 * fungsi load data wo poli
	 */
	public function loadDataWoPoli($idWoPoli) {
		$query = $this->db->query("
            SELECT  TWP.TWPOLI_ID,
		TO_CHAR(TWP.TWPOLI_TGL_WO, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_LENGKAP,
		TO_CHAR(TWP.TWPOLI_TGL_WO, 'DD-MM-YYYY') AS TANGGAL_WO_POLI,
		TO_CHAR(TWP.TWPOLI_TGL_WO, 'HH24:MI:SS') AS JAM_WO_POLI,
		MUI.MINS_NAMA,
		CASE WHEN TWP.TWPOLI_ISBATAL = '1' THEN 'Ya'
			 ELSE 'Tidak' END STATUS_BATAL,
		RA.RALS_NAMA,
		INITCAP(TWP.TWPOLI_KET_BATAL) AS TWPOLI_KET_BATAL,
		CASE WHEN TWP.TWPOLI_ISBATAL = '1' THEN TWP.TWPOLI_USERBATAL
                     WHEN (TWP.TWPOLI_ISBATAL= '0' OR TWP.TWPOLI_ISBATAL IS NULL) AND TWP.TWPOLI_USERUPDATE IS NULL THEN TWP.TWPOLI_USERINSERT
                     WHEN (TWP.TWPOLI_ISBATAL = '0' OR TWP.TWPOLI_ISBATAL IS NULL) AND TWP.TWPOLI_USERUPDATE  IS NOT NULL THEN TWP.TWPOLI_USERUPDATE  
                     END USER_ID,
                SUBSTR(TWP.MST_UNIT_INST_MINS_KODE, 0,2) AS  RJPLY_KODE,
                SUBSTR(TWP.MST_UNIT_INST_MINS_KODE, 0, 4) AS MINS_KODE,
                TWP.MST_UNIT_INST_MINS_KODE,
                TWP.TWPOLI_ISBATAL,
                TWP.REF_ALASAN_RALS_KODE,
                TWP.TWPOLI_IS_VERIF
            FROM TRANS_WO_POLI TWP 
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TWP.REF_ALASAN_RALS_KODE
            JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWP.MST_UNIT_INS_MNS_KD_AWL
            WHERE TWP.TWPOLI_ID = " . $idWoPoli . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi load data wo rujukan
	 */
	public function loadDataWoRujukan($idKunjungan) {
		$query = $this->db->query("
            SELECT  TWP.TWPOLI_ID,
		TO_CHAR(TWP.TWPOLI_TGL_WO, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_LENGKAP,
		TO_CHAR(TWP.TWPOLI_TGL_WO, 'DD-MM-YYYY') AS TANGGAL_WO_POLI,
		TO_CHAR(TWP.TWPOLI_TGL_WO, 'HH24:MI:SS') AS JAM_WO_POLI,
		MUI.MINS_NAMA,
		CASE WHEN TWP.TWPOLI_ISBATAL = '1' THEN 'Ya'
			 ELSE 'Tidak' END STATUS_BATAL,
		RA.RALS_NAMA,
		INITCAP(TWP.TWPOLI_KET_BATAL) AS TWPOLI_KET_BATAL,
		CASE WHEN TWP.TWPOLI_ISBATAL = '1' THEN TWP.TWPOLI_USERBATAL
                     WHEN (TWP.TWPOLI_ISBATAL= '0' OR TWP.TWPOLI_ISBATAL IS NULL) AND TWP.TWPOLI_USERUPDATE IS NULL THEN TWP.TWPOLI_USERINSERT
                     WHEN (TWP.TWPOLI_ISBATAL = '0' OR TWP.TWPOLI_ISBATAL IS NULL) AND TWP.TWPOLI_USERUPDATE  IS NOT NULL THEN TWP.TWPOLI_USERUPDATE  
                     END USER_ID,
                SUBSTR(TWP.MST_UNIT_INST_MINS_KODE, 0,2) AS  RJPLY_KODE,
                SUBSTR(TWP.MST_UNIT_INST_MINS_KODE, 0, 4) AS MINS_KODE,
                TWP.MST_UNIT_INST_MINS_KODE,
                TWP.TWPOLI_ISBATAL,
                TWP.REF_ALASAN_RALS_KODE     	
            FROM TRANS_WO_POLI TWP 
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TWP.REF_ALASAN_RALS_KODE
            JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWP.MST_UNIT_INST_MINS_KODE
            WHERE TWP.TRANS_KUNJ_PASIEN_TKPAS_ID = " . $idKunjungan . "
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi wo
	 * ambil kode sari table set_konstanta_tabel
	 */
	function getKodeInstalasiPenunjangTujuan() {
		$this->db->select('sktbl_value');
		$this->db->from('set_konstanta_tabel');
		$this->db->where('sktbl_nama_var', 'combo_penunjang');
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$value = $query->row()->SKTBL_VALUE;
			if ($value != '') {
				return explode('|', $value);
			} else {
				return '';
			}
		} else {
			return '';
		}
	}

	/**
	 * fungsi mengambil semua data instalasi penunjang tujuan
	 */
	function getInstalasiPenunjangTujuan() {
		$arr_tab_kode = $this->getKodeInstalasiPenunjangTujuan();
		$this->db->select('MINS_KODE, MINS_NAMA');
		$this->db->from('mst_unit_instalasi');
		$this->db->where_in('MINS_KODE', $arr_tab_kode);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/**
	 * fungsi get tab penunjang by instalasi
	 */
	function getTabWoPenunjangByInstalasiPenunjangTujuan($kode_instalasi) {
		$this->db->select('RGTPEN_KODE as id_tab, RGTPEN_NAMA as nama_tab, MST_PRODUK_MPRO_KODE as produk');
		$this->db->from('ref_grup_tind_penunjang');
		$this->db->where('rgtpen_isaktif', '1');
		$this->db->where('mst_unit_instalasi_mins_kode', $kode_instalasi);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/**
	 * fungsi ambil data/list tindakan lab berdasarkan grup tindakan penunjnag / tab wo penunjang
	 */
	function getListTindakanByProdukGrupTindPenunjang($produk) {
		$this->db->select('MST_PRODUK.MST_PRODUK.MPRO_NAMA as nama_tindakan, MST_DET_TIND_PENUNJANG.MST_PROD_MPRO_KODE as kode_tindakan, REF_KLASIFIKASI_TINDAKAN.RKTIND_NAMA nama_klasifikasi, MST_TARIF.MT_TARIF as tarif');
		$this->db->from('mst_produk');
		$this->db->join('mst_det_tind_penunjang', 'MST_DET_TIND_PENUNJANG.MST_PROD_MPRO_KODE = MST_PRODUK.MPRO_KODE', 'right');
		$this->db->join('ref_klasifikasi_tindakan', 'REF_KLASIFIKASI_TINDAKAN.RKTIND_KODE = MST_PRODUK.REF_KLAS_TIND_RKTIND_KODE', 'left');
		$this->db->join('mst_tarif', 'MST_TARIF.MST_PRODUK_MPRO_KODE = MST_PRODUK.MPRO_KODE');
		$this->db->where('MST_PRODUK.MPRO_ISAKTIF', '1');
		$this->db->where('REF_KLASIFIKASI_TINDAKAN.RKTIND_ISAKTIF', '1');
		$this->db->like('MST_DET_TIND_PENUNJANG.MST_PROD_MPRO_KODE', $produk);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/**
	 * fungsi insert wo penunjang
	 */
	function insertWoPenunjang($data, $data_detail, $tanggal) {
		$this->db->trans_begin();
		$is_sukses = TRUE;
		$this->db->set('twpen_id', "NEXTVAL('sc_trans_wo_penunjang')", FALSE);
		$this->db->set('twpen_tgl_ply', "to_date('$tanggal','dd-mm-yyyy hh24:mi:ss')", FALSE);
		$this->db->insert('trans_wo_penunjang', $data);
		if ($this->db->affected_rows() < 1) {
			$is_sukses = FALSE;
		}
		$jumlah_detail = count($data_detail);
		$i = 0;
		while ($i < $jumlah_detail && $is_sukses == TRUE) {
			$this->db->set('tdwpen_id', "NEXTVAL('sc_trans_det_wo_penunjang')", FALSE);
			$this->db->set('trans_wo_penunjang_twpen_id', "CURRVAL('sc_trans_wo_penunjang')", FALSE);
			$this->db->set('tdwpen_tgl_kirim', "to_date('$tanggal','dd-mm-yyyy hh24:mi:ss')", FALSE);
			$this->db->insert('trans_det_wo_penunjang', $data_detail[$i]);
			if ($this->db->affected_rows() < 1) {
				$is_sukses = FALSE;
			}
			$i++;
		}
		if ($this->db->trans_status() === TRUE && $is_sukses == TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	/**
	 * fungsi get wo by noreg
	 */
	function getDataWoAllByNoReg($idKunjungan) {
		$this->db->select("TWPEN_ID as id, TO_CHAR(TWPEN_TGL_PLY, 'DD-MM-YYYY HH24:MI:SS') as tanggal, RALS_NAMA as alasan_batal, TWPEN_ISBATAL as is_batal, TWPEN_KET_BATAL as keterangan_batal, TWPEN_USERUPDATE as user_id, MPG_GELAR_DEPAN as gelar_depan, MPG_GELAR_BELAKANG as gelar_belakang, MPG_NAMA as nama_dokter, MINS_NAMA as tujuan", FALSE);
		$this->db->from('trans_wo_penunjang');
		$this->db->join('ref_alasan', 'TRANS_WO_PENUNJANG.REF_ALASAN_RALS_KODE= REF_ALASAN.RALS_KODE', 'LEFT');
		$this->db->join('mst_pegawai', 'MST_PEGAWAI.MPG_KODE = TRANS_WO_PENUNJANG.MST_PEG_MPG_KODE', 'LEFT');
		$this->db->join('mst_unit_instalasi', 'MST_UNIT_INSTALASI.MINS_KODE=TRANS_WO_PENUNJANG.MST_UNIT_INSTALASI_MINS_KODE');
		$this->db->where('trans_kunj_pasien_tkpas_id', $idKunjungan);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result();
		} else {
			return NULL;
		}
	}

	/**
	 * fungsi icd pemeriksaan awal
	 */
	function loadIcdPemeriksaanAwal($params) {
		$data = $this->db->query("
                SELECT REF_JENIS_DIAGNOSA_RJDIAG_KODE,MICD10_KODE,MICD10_PENYAKIT
                FROM TRANS_MR_PEMERIKSAAN_AWAL LEFT JOIN MST_ICD10CODE 
                ON TRANS_MR_PEMERIKSAAN_AWAL.MST_ICD10CODE_MICD10_KODE = MST_ICD10CODE.MICD10_KODE
                WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = '$params'
            ");
		return $data;
	}

	/**
	 * fungsi load data penanggung jawab
	 */
	function loadDataPenanggungJawab($params) {
		$data = $this->db->query("
                SELECT  TPIR_ID,
                        TPIR_ALAMAT,
                        TPIR_RT,TPIR_RW,
                        TPIR_TELP, 
                        TRANS_KUNJ_PASIEN_TKPAS_ID,
                        REF_HUBUNGAN_KELUARGA_RHK_KODE,
                        REF_PROPINSI_RPR_KODE,
                        REF_KOTAKAB_RKO_KODE,
                        REF_KECAMATAN_RKC_KODE,
                        REF_KELURAHAN_RKL_KODE,
                        TPIR_NAMA,
                        MP.MPAS_NAMA_SUTRI
                FROM    TRANS_PIC_IRNA TPI
                LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TPI.TPIR_NOMR
                WHERE   TPI.TRANS_KUNJ_PASIEN_TKPAS_ID = '$params'  
                        
            ");
		return $data;
	}

	/**
	 * fungsi load data ruang rawat
	 */
	function loadDataRuangRawat($params) {
		$data = $this->db->query("
                SELECT  TRRWT_ID,
                        TRR.MST_RUANG_MSR_KODE,
                        TRR.MST_SMF_MSMF_KODE,
                        TRR.MST_PEGAWAI_MPG_KODE,
                        TRR.MST_KMR_RWT_MKRWT_KODE,
                        TRR.MST_BED_RWT_MBRWT_KODE,
                        TRR.TRRWT_ISTITIP,
                        TRR.REF_KLS_RLKS_KODE_TITIP,
                        TRR.REF_KELAS_RKLS_KODE,
                        MR.MST_UNIT_INSTALASI_MINS_KODE,
                        TRR.TRRWT_NOMR_GABUNG,
                        TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                FROM    TRANS_RUANG_RAWAT TRR LEFT 
                JOIN TRANS_KUNJ_PASIEN TKP ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = '$params'
                AND COALESCE(TRR.TRRWT_ID,0) = (
                                SELECT COALESCE(MAX(TRRWT.TRRWT_ID),0) 
                                FROM TRANS_RUANG_RAWAT TRRWT
                                JOIN MST_RUANG MR ON MR.MSR_KODE = TRRWT.MST_RUANG_MSR_KODE
                                WHERE TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                                AND (TRRWT.TRRWT_ISBATAL IS NULL OR TRRWT.TRRWT_ISBATAL = '0')
                                AND REF_FUNGSI_RUANG_RFR_KODE <> '3'
                       )       
            ");
		return $data;
	}

	/**
	 * curd data kelahiran bayi
	 */
	public function crudDataKelahiran($query) {
		$data = $this->ora_call_procedure('SP_STATUS_BAYI_LAHIR', $query);
		return $data;
	}

	//fungsi jenis diagnosa pemeriksaan awal
	public function get_JenisDiagnosaAwal() {
		$data = $this->db->query("
                    SELECT RJDIAG_KODE, RJDIAG_NAMA FROM REF_JENIS_DIAGNOSA WHERE RJDIAG_KODE = '01'
            ");
		return $data;
	}

	//fungsi data pribadi pasien mutasi ruang rawat
	public function loadDataPasienMutasiKamarRawat($param) {
		$data = $this->db->query("
            SELECT  TKPAS_NOREG,
                    TKPAS_ID,
                    TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG,
                    TO_CHAR(TKP.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG,
                    TKPAS_NOMR,
                    INITCAP(MPAS_NAMA) MPAS_NAMA,
                    MPAS_GENDER,
                    INITCAP(MPAS_ALAMAT) MPAS_ALAMAT,
                    DAFTAR_KODE AS RCB_KODE,
                    DAFTAR_NAMA AS RCB_NAMA,
                    MP.MPAS_NORM_IBU,
                    TRK.TREGKEL_ID,
                    TSHR.TSHRWT_ID,
                    TSKP.REF_STATUS_KUNJ_KODE_BYR,
                    TSKP.REF_STATUS_KUNJ_KODE_RGN,
                    TSKP.REF_STATUS_KUNJ_KODE_PIUT
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
            LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
                  JOIN(
                            SELECT
                                TCB.TRANS_KUNJ_PASIEN_TKPAS_ID ,
                                STRING_AGG(RCB.RCB_NAMA::TEXT, ', ' ORDER BY TCB.TCBYR_NO_URUT) DAFTAR_NAMA,
                                STRING_AGG(RCB.RCB_KODE::TEXT, ', ' ORDER BY TCB.TCBYR_NO_URUT) DAFTAR_KODE
                            FROM
                                TRANS_CARA_BAYAR TCB INNER JOIN REF_CARA_BAYAR RCB
                                    ON TCB.REF_CR_BYR_RCB_KODE = RCB.RCB_KODE
                            GROUP BY
                                        TCB.TRANS_KUNJ_PASIEN_TKPAS_ID          
                                ) TCBG
                                    ON TKP.TKPAS_ID = TCBG.TRANS_KUNJ_PASIEN_TKPAS_ID
            WHERE TKP.TKPAS_ID = '" . $param['idKunjungan'] . "'
            $where 
        ");
		return $data;
	}

	/**
	 *  fungsi load data last mutasi kamar rawat
	 */
	public function loadDataLastMutasi($param) {
		$where = "";
		if (!empty($param['idKunjungan'])) {
			$where .= " AND TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $param['idKunjungan'] . "' ";
		}
		if (!empty($param['idTransRuangRawat'])) {
			$where .= " AND TRR.TRRWT_ID = '" . $param['idTransRuangRawat'] . "' ";
		}
		$data = $this->db->query("
				SELECT TRR.MST_PEGAWAI_MPG_KODE,
					TRRWT_ID,
					MINS_KODE,
					MINS_NAMA,
					MSMF_KODE,
					MSMF_NAMA,
					RK.RKLS_KODE,
					RK.RKLS_NAMA,
					MSR_KODE,
					MSR_NAMA,
					MKRWT_KODE,
					MKRWT_NAMA,
					MBRWT_KODE,
					MBRWT_NO,
					TO_CHAR(TRRWT_TGL_MASUK, 'DD-MM-YYYY') AS TGL_MUTASI,
					TO_CHAR(TRRWT_TGL_MASUK, 'HH24:MI:SS') AS JAM_MUTASI,
					TO_CHAR(TRRWT_TGL_MASUK, 'DD-MM-YYYY HH24:MI:SS') TGL_MASUK_MUTASI,
					TRR.REF_ALASAN_RALS_KODE,
					TRR.TRRWT_KET_BATAL,
					TRR.TRRWT_NOREG,
					TRR.TRANS_KUNJ_PASIEN_TKPAS_ID,
					TSKP.REF_STATUS_KUNJ_KODE_BYR,
					INITCAP(MP.MPAS_NAMA) MPAS_NAMA,
					TKP.MST_SMF_MSMF_KODE,
					(CASE WHEN TRR.TRRWT_ISTITIP = 2 THEN 1 ELSE 0 END) AS IS_FAST_TRACK,
					RK2.RKLS_NAMA AS KELAS_FASTTRACK,
					RK2.RKLS_KODE AS KODE_KELAS_FASTTRACK,
					TPMP.TPMP_ID
                FROM  TRANS_RUANG_RAWAT TRR
                    LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TRR.TRRWT_NOMR
                    LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TRR.TRRWT_NOREG
                    LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE    
                    LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
                    LEFT JOIN MST_SMF MS ON TRR.MST_SMF_MSMF_KODE = MS.MSMF_KODE
                    LEFT JOIN REF_KELAS RK ON TRR.REF_KELAS_RKLS_KODE = RK.RKLS_KODE
    				LEFT JOIN REF_KELAS RK2 ON TRR.REF_KLS_RLKS_KODE_TITIP = RK2.RKLS_KODE
                    LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
                    LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
                    LEFT JOIN TRANS_PERMINTAAN_MUTASI_PAS TPMP ON TPMP.TR_RUANG_RWT_TRRWT_ID_ASAL = TRR.TRRWT_ID
						AND TPMP.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                WHERE (TRR.TRRWT_ISBATAL = '0' OR TRR.TRRWT_ISBATAL IS NULL) 
                AND  TRR.TRRWT_TGL_KELUAR IS NULL
                $where
                ORDER BY TRR.TRRWT_ID DESC
            ");
		return $data;
	}

	/**
	 * fungsi load tujuan mutasi
	 */
	function loadTujuanMutasi($id) {
		$data = $this->db->query("
                 SELECT  TRANS_KUNJ_PASIEN_TKPAS_ID,
                        TRR.MST_PEGAWAI_MPG_KODE,
                        TRRWT_ID,
                        MINS_KODE,
                        MINS_NAMA,
                        MSMF_KODE,
                        MSMF_NAMA,
                        RKLS_KODE,
                        RKLS_NAMA,
                        MSR_KODE,
                        MSR_NAMA,
                        MKRWT_KODE,
                        MKRWT_NAMA,
                        MBRWT_KODE,
                        MBRWT_NO,
                        TO_CHAR(TRRWT_TGL_MASUK, 'DD-MM-YYYY') AS TGL_MUTASI,
                        TO_CHAR(TRRWT_TGL_MASUK, 'HH24:MI:SS') AS JAM_MUTASI,
                        TRR.REF_ALASAN_RALS_KODE,
                        INITCAP(TRR.TRRWT_KET_BATAL) TRRWT_KET_BATAL,
                        TRR.TRRWT_NOREG,
                        MP.MPAS_NAMA
                FROM TRANS_RUANG_RAWAT TRR 
                    LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TRR.TRRWT_NOMR
                    LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE    
                    LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
                    LEFT JOIN MST_SMF MS ON TRR.MST_SMF_MSMF_KODE = MS.MSMF_KODE
                    LEFT JOIN REF_KELAS RK ON TRR.REF_KELAS_RKLS_KODE = RK.RKLS_KODE
                    LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
                        LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
                WHERE TRR.TRANS_RRWT_ASAL = '$id' AND (TRR.TRRWT_ISBATAL = '0' OR TRR.TRRWT_ISBATAL IS NULL)
                ORDER BY TRR.TRRWT_ID DESC 
            ");
		return $data;
	}

	/**
	 * fungsi get unit asal mutasi
	 */
	function getUnitAsal($idTransRuangRawatAsal) {
		$data = $this->db->query(" 
                SELECT MST_RUANG_MSR_KODE FROM TRANS_RUANG_RAWAT WHERE TRRWT_ID = '$idTransRuangRawatAsal'
            ");
		return $data;
	}

	/**
	 * fungsi load ubah data mutasi irna
	 */
	function loadChangeMutasiKamar($idTransRuangRawat) {
		$data = $this->db->query("
                 SELECT TRR.TRANS_KUNJ_PASIEN_TKPAS_ID,
                        TRR.MST_PEGAWAI_MPG_KODE,
                        TRRWT_ID,
                        MINS_KODE,
                        MINS_NAMA,
                        MSMF_KODE,
                        MSMF_NAMA,
                        RKLS_KODE,
                        RKLS_NAMA,
                        MSR_KODE,
                        MSR_NAMA,
                        MKRWT_KODE,
                        MKRWT_NAMA,
                        MBRWT_KODE,
                        MBRWT_NO,
                        TO_CHAR(TRRWT_TGL_MASUK, 'DD-MM-YYYY') AS TGL_MUTASI,
                        TO_CHAR(TRRWT_TGL_MASUK, 'HH24:MI:SS') AS JAM_MUTASI,
                        TRR.REF_ALASAN_RALS_KODE_MUT,
                        INITCAP(TRR.TRRWT_KET_MUTASI) TRRWT_KET_KODE_MUTASI,
                        TRR.TRRWT_NOREG,
                        MP.MPAS_NAMA,
                        TRANS_RRWT_ASAL,
                        TRR.TRRWT_NOMR_GABUNG,
                        TRR.TRRWT_ISTITIP,
                        TRR.REF_KLS_RLKS_KODE_TITIP,
                        TRK.TREGKEL_ID,
                        TSHR.TSHRWT_ID,
                        TSKP.REF_STATUS_KUNJ_KODE_BYR,
                        TSKP.REF_STATUS_KUNJ_KODE_RGN,
                        TSKP.REF_STATUS_KUNJ_KODE_PIUT
                FROM TRANS_RUANG_RAWAT TRR 
                    LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TRR.TRRWT_NOMR
                    LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE    
                    LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
                    LEFT JOIN MST_SMF MS ON TRR.MST_SMF_MSMF_KODE = MS.MSMF_KODE
                    LEFT JOIN REF_KELAS RK ON TRR.REF_KELAS_RKLS_KODE = RK.RKLS_KODE
                    LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
                    LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
                    LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TRR.TRRWT_NOREG
                WHERE TRR.TRRWT_ID = '$idTransRuangRawat' AND (TRR.TRRWT_ISBATAL = '0' OR TRR.TRRWT_ISBATAL IS NULL)
                ORDER BY TRR.TRRWT_ID DESC 
            ");
		return $data;
	}

	/**
	 * fungsi load data table history mutasi
	 * @param type $params
	 * @return type
	 */
	function appendHistoryIrna($params) {
		$data = $this->db->query("
            SELECT TRR.*,
                   TO_CHAR(TRR.TRRWT_TGL_MASUK, 'DD-MM-YYYY') AS TGL_MASUK,
                   TO_CHAR(TRR.TRRWT_TGL_MASUK, 'HH24:MI:SS') AS JAM_MASUK,
                   TO_CHAR(TRR.TRRWT_TGL_KELUAR, 'DD-MM-YYYY') AS TGL_KELUAR,
                   TO_CHAR(TRR.TRRWT_TGL_KELUAR, 'HH24:MI:SS') AS JAM_KELUAR,
                   INITCAP(MP.MPAS_NAMA) MPAS_NAMA,
                   RK.RKLS_NAMA,
                   TRR.TRRWT_ISTITIP,
                   MR.MSR_NAMA,
                   MKR.MKRWT_NAMA,
                   MBR.MBRWT_NO,
                   TSKP.REF_STATUS_KUNJ_KODE_BYR,
                   TRR.TRANS_RRWT_ASAL,
                   RA.RALS_NAMA
                   FROM TRANS_RUANG_RAWAT TRR LEFT JOIN MST_PASIEN MP ON TRR.TRRWT_NOMR = MP.MPAS_NORM
                                              LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TRR.TRRWT_NOREG
                                              LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                                              LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
                                              LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE
                                              LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TRR.REF_KELAS_RKLS_KODE
                                              LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TRR.REF_ALASAN_RALS_KODE_MUT
                   WHERE TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = '$params' AND (TRR.TRRWT_ISBATAL = '0' OR TRR.TRRWT_ISBATAL IS NULL) ORDER BY TRR.TRRWT_ID DESC
        ");
		return $data;
	}

	function checkLamaTitip($params) {
		$ret = null;
		if (!empty($params['id'])) {
			$sql = "SELECT
                    TRR.TRRWT_ISFINAL_TITIP,
                    TRR.TRRWT_KET_FINAL_TITIP,
                    (SELECT RCB_MAKS_TITIP FROM REF_CARA_BAYAR WHERE RCB_KODE = (SELECT REF_CR_BYR_RCB_KODE FROM TRANS_CARA_BAYAR WHERE TCBYR_NOREG = TRR.TRRWT_NOREG AND TCBYR_NO_URUT = 1)) AS MAKS_TITIP
                FROM TRANS_RUANG_RAWAT TRR
                WHERE TRR.TRRWT_ID = " . $params['id'];
			$res = $this->db->query($sql)->row();
			if (!empty($res->MAKS_TITIP)) {
				$ret = $res;
			}
		}
		return $ret;
	}

	function saveFinalTitip($params) {
		$ret = null;
		if (!empty($params['id_final_titip'])) {
			$this->db->set('trrwt_isfinal_titip', $params['is_final_titip']);
			$this->db->set('trrwt_ket_final_titip', $params['ket_final_titip']);
			$this->db->where('trrwt_id', $params['id_final_titip']);
			$ret = $this->db->update('trans_ruang_rawat');
		}
		return $ret;
	}

	/**
	 * fungsi crud mutasi
	 */
	function crudMutasiIrna($dataMutasi) {
		$data = $this->ora_call_procedure('PACK_PELAYANAN.P_MUTASI_KMRRWT', $dataMutasi);
		return $data;
	}

	/**
	 * model mutasi irna
	 */
	function loadMutasiIrna($params) {
		if ($params == '3480031') {
			$data = $this->db->query("
	              SELECT TKPAS_ID,
	                       TKPAS_NOREG,
	                       TKPAS_NOMR,
	                       TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG,
	                       TO_CHAR(TKP.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG,
	                       INITCAP(MPAS_NAMA) MPAS_NAMA,
	                       MPAS_GENDER,
	                       INITCAP(MPAS_ALAMAT) MPAS_ALAMAT,
	                       DAFTAR AS RCB_NAMA,
	                       DAFTARKODE AS REF_CR_BYR_RCB_KODE,  
	                       TRR.*,
	                       TRR.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
	                       MUI.MINS_NAMA,
	                       MS.MSMF_NAMA,
	                       MR.MSR_KODE,
	                       MR.MSR_NAMA,
	                       MKR.MKRWT_KODE,
	                       MKR.MKRWT_NAMA,
	                       MBR.MBRWT_KODE,
	                       MBR.MBRWT_NO,
	                       RK.RKLS_NAMA,
	                       RPM.RPM_NAMA,
	                       INITCAP(RCM.RCM_NAMA) RCM_NAMA
	                FROM TRANS_KUNJ_PASIEN TKP LEFT JOIN  MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
	                    JOIN(
	                                SELECT
	                                    TCB.TRANS_KUNJ_PASIEN_TKPAS_ID ,
	                                    STRING_AGG(RCB.RCB_NAMA::TEXT, ', ' ORDER BY RCB.RCB_NAMA) DAFTAR,
	                                    STRING_AGG(RCB.RCB_KODE::TEXT, ', ' ORDER BY RCB.RCB_KODE) DAFTARKODE
	                                FROM
	                                    TRANS_CARA_BAYAR TCB INNER JOIN REF_CARA_BAYAR RCB
	                                        ON TCB.REF_CR_BYR_RCB_KODE = RCB.RCB_KODE
	                                GROUP BY
	                                            TCB.TRANS_KUNJ_PASIEN_TKPAS_ID          
	                                    ) TCBG
	                                        ON TKP.TKPAS_ID = TCBG.TRANS_KUNJ_PASIEN_TKPAS_ID
	                                                LEFT JOIN TRANS_RUANG_RAWAT TRR ON TKP.TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
	                                                LEFT JOIN REF_PROSEDUR_MASUK RPM ON TKP.REF_PROSEDUR_MASUK_RPM_KODE = RPM.RPM_KODE
	                                                LEFT JOIN REF_CARA_MASUK RCM ON TKP.REF_CARA_MASUK_RCM_KODE = RCM.RCM_KODE 
	                                                    LEFT JOIN MST_SMF MS ON TRR.MST_SMF_MSMF_KODE = MS.MSMF_KODE
	                                                    LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
	                                                        LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
	                                                    LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
	                                                    LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE
	                                                    LEFT JOIN REF_KELAS RK ON TRR.REF_KELAS_RKLS_KODE = RK.RKLS_KODE
	               WHERE TKPAS_ID = '$params'
	                     AND COALESCE(TRR.TRRWT_ID,0) = (
	                        SELECT COALESCE(MAX(TRR2.TRRWT_ID),0) 
	                        FROM TRANS_RUANG_RAWAT TRR2
	                        JOIN MST_RUANG MR ON MR.MSR_KODE = TRR2.MST_RUANG_MSR_KODE
	                        WHERE TRR2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID 
	                        AND (TRR2.TRRWT_ISBATAL IS NULL OR TRR2.TRRWT_ISBATAL = '0')
	                    )
	            ");
		} else {
			$data = $this->db->query("
              SELECT TKPAS_ID,
                       TKPAS_NOREG,
                       TKPAS_NOMR,
                       TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG,
                       TO_CHAR(TKP.TKPAS_TGL_REG, 'HH24:MI:SS') AS JAM_REG,
                       INITCAP(MPAS_NAMA) MPAS_NAMA,
                       MPAS_GENDER,
                       INITCAP(MPAS_ALAMAT) MPAS_ALAMAT,
                       DAFTAR AS RCB_NAMA,
                       DAFTARKODE AS REF_CR_BYR_RCB_KODE,  
                       TRR.*,
                       TRR.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
                       MUI.MINS_NAMA,
                       MS.MSMF_NAMA,
                       MR.MSR_KODE,
                       MR.MSR_NAMA,
                       MKR.MKRWT_KODE,
                       MKR.MKRWT_NAMA,
                       MBR.MBRWT_KODE,
                       MBR.MBRWT_NO,
                       RK.RKLS_NAMA,
                       RPM.RPM_NAMA,
                       INITCAP(RCM.RCM_NAMA) RCM_NAMA
                FROM TRANS_KUNJ_PASIEN TKP LEFT JOIN  MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
                    JOIN(
                                SELECT
                                    TCB.TRANS_KUNJ_PASIEN_TKPAS_ID ,
                                    STRING_AGG(RCB.RCB_NAMA::TEXT, ', ' ORDER BY RCB.RCB_NAMA) DAFTAR,
                                    STRING_AGG(RCB.RCB_KODE::TEXT, ', ' ORDER BY RCB.RCB_KODE) DAFTARKODE
                                FROM
                                    TRANS_CARA_BAYAR TCB INNER JOIN REF_CARA_BAYAR RCB
                                        ON TCB.REF_CR_BYR_RCB_KODE = RCB.RCB_KODE
                                GROUP BY
                                            TCB.TRANS_KUNJ_PASIEN_TKPAS_ID          
                                    ) TCBG
                                        ON TKP.TKPAS_ID = TCBG.TRANS_KUNJ_PASIEN_TKPAS_ID
                                                LEFT JOIN TRANS_RUANG_RAWAT TRR ON TKP.TKPAS_ID = TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                                                LEFT JOIN REF_PROSEDUR_MASUK RPM ON TKP.REF_PROSEDUR_MASUK_RPM_KODE = RPM.RPM_KODE
                                                LEFT JOIN REF_CARA_MASUK RCM ON TKP.REF_CARA_MASUK_RCM_KODE = RCM.RCM_KODE 
                                                    LEFT JOIN MST_SMF MS ON TRR.MST_SMF_MSMF_KODE = MS.MSMF_KODE
                                                    LEFT JOIN MST_RUANG MR ON TRR.MST_RUANG_MSR_KODE = MR.MSR_KODE
                                                        LEFT JOIN MST_UNIT_INSTALASI MUI ON MR.MST_UNIT_INSTALASI_MINS_KODE = MUI.MINS_KODE
                                                    LEFT JOIN MST_KAMAR_RAWAT MKR ON TRR.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE
                                                    LEFT JOIN MST_BED_RWT MBR ON TRR.MST_BED_RWT_MBRWT_KODE = MBR.MBRWT_KODE
                                                    LEFT JOIN REF_KELAS RK ON TRR.REF_KELAS_RKLS_KODE = RK.RKLS_KODE
               WHERE TKPAS_ID = '$params'
                     AND COALESCE(TRR.TRRWT_ID,0) = (
                        SELECT COALESCE(MAX(TRR2.TRRWT_ID),0) 
                        FROM TRANS_RUANG_RAWAT TRR2
                        JOIN MST_RUANG MR ON MR.MSR_KODE = TRR2.MST_RUANG_MSR_KODE
                        WHERE TRR2.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID 
                        AND (TRR2.TRRWT_ISBATAL IS NULL OR TRR2.TRRWT_ISBATAL = '0')
                        AND REF_FUNGSI_RUANG_RFR_KODE <> '3'
                    )
            ");
		}
		return $data;
	}

	public function loadSetNomorSuratKetLahir($param = array()) {
		$where_mrs = "";
		if (defined('MRS_ID')) {
			$where_mrs .= " AND MR.MRS_ID = ". MRS_ID;
		} else {
			$where_mrs .= " AND MR.MRS_ID = 1";
		}

		$query = $this->db->query("
            SELECT DISTINCT SNSU.SNSU_ID AS KODE_TRANSAKSI
				,SNSU.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
				,SNSU.MST_UNIT_MSU_KODE AS KODE_UNIT
				,SNSU.MST_MODUL_MM_ID AS MODUL_ID
				,SNSU.MST_KAT_NMR_SURAT_MKNS_KODE AS NOMOR_SURAT_UNIT
				,SNSU.SNSU_LABEL AS LABEL
				,SNSU.SNSU_RESETNO AS RESET_NO
				,CASE 
					WHEN TBL_TCNS.TCNS_NOMOR_TERAKHIR IS NOT NULL
						THEN 1
					ELSE 0
					END IS_COUNTER
				,COALESCE(TBL_TCNS.TCNS_NOMOR_TERAKHIR, 0) AS NOMOR_URUT_TERKAHIR
				,MKNS.MKNS_KODE_TAMPIL || '/' || (
					CASE 
						WHEN (
								SELECT MR.MRS_KODE_SURAT
								FROM MST_RS MR
								WHERE COALESCE(MR.MRS_ISAKTIF, '0') = '1' $where_mrs
								) IS NOT NULL
							THEN (
									SELECT MR.MRS_KODE_SURAT
									FROM MST_RS MR
									WHERE COALESCE(MR.MRS_ISAKTIF, '0') = '1' $where_mrs
									) || '.'
						ELSE ''
						END
					) || SNSU.SNSU_LABEL || '/' || (COALESCE(TBL_TCNS.TCNS_NOMOR_TERAKHIR, 0) + 1) || '/' || TO_CHAR(NOW(), 'YYYY') AS NO_SURAT
				,CASE 
					WHEN UPPER(SNSU.SNSU_RESETNO) = 'TAHUNAN'
						THEN TO_CHAR(DATE_TRUNC('day', NOW(), 'YEAR'), 'DD-MM-YYYY HH24:MI:SS')
					WHEN UPPER(SNSU.SNSU_RESETNO) = 'BULANAN'
						THEN TO_CHAR(DATE_TRUNC('day', NOW(), 'MONTH'), 'DD-MM-YYYY HH24:MI:SS')
					ELSE TO_CHAR(NOW(), 'DD-MM-YYYY HH24:MI:SS')
					END PERIODE
			FROM SET_NOMOR_SURAT_UNIT SNSU
			LEFT JOIN MST_KATEGORI_NOMOR_SURAT MKNS ON MKNS.MKNS_KODE = SNSU.MST_KAT_NMR_SURAT_MKNS_KODE
			LEFT JOIN (
				SELECT TCNS.SET_NMR_SRT_UNIT_SNSU_ID
					,MAX(TCNS.TCNS_NOMOR_TERAKHIR) AS TCNS_NOMOR_TERAKHIR
				FROM TMP_COUNTER_NOMOR_SURAT TCNS
				WHERE TO_CHAR(TCNS.TCNS_PERIODE, 'YYYY') = TO_CHAR(NOW(), 'YYYY')
				GROUP BY TCNS.SET_NMR_SRT_UNIT_SNSU_ID
				) TBL_TCNS ON TBL_TCNS.SET_NMR_SRT_UNIT_SNSU_ID = SNSU.SNSU_ID
			LEFT JOIN TMP_COUNTER_NOMOR_SURAT TCNS ON TCNS.SET_NMR_SRT_UNIT_SNSU_ID = TBL_TCNS.SET_NMR_SRT_UNIT_SNSU_ID
				AND TCNS.TCNS_NOMOR_TERAKHIR = TBL_TCNS.TCNS_NOMOR_TERAKHIR
			WHERE SNSU.SNSU_IS_PELAYANAN_PASIEN = '1'
				AND COALESCE(SNSU.SNSU_ISAKTIF, '0') = '1'
				AND (
					DATE_TRUNC('day', NOW()) >= DATE_TRUNC('day', SNSU.SNSU_TGL_AWAL)
					AND DATE_TRUNC('day', NOW()) <= DATE_TRUNC('day', SNSU.SNSU_TGL_AKHIR)
					)
				AND MST_KAT_NMR_SURAT_MKNS_KODE = 'KG0105'
			ORDER BY COALESCE(TBL_TCNS.TCNS_NOMOR_TERAKHIR, 0) DESC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	function insertTransMrBayiLahir($data) {
		$msg = '';
		$status = TRUE;
		$db_data_surat = $this->loadSetNomorSuratKetLahir();
		$tmbl = $this->db->query("
			SELECT TMBL.TMRBL_ID AS KODE_TRANSAKSI
			FROM TRANS_MR_BAYI_LAHIR TMBL
			WHERE TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $data['kode_kunjungan'] . "'
		");

		$this->db->trans_begin();
		$this->db->set('tmrbl_nomr_bayi', $data['norm']);
		$this->db->set('tmrbl_noreg_bayi', $data['noreg']);
		$this->db->set('tmrbl_gender', $data['jenis_kelamin']);
		$this->db->set('trans_kunj_pasien_tkpas_id', $data['kode_kunjungan']);
		$this->db->set('trans_mr_bayi_tbayi_id', $data['kode_trans_mr_bayi']);
		$this->db->set('tmrbl_tgl_lahir', "TO_DATE('" . $data['tgl_lahir'] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
		$this->db->set('trans_mr_kelahiran_tklahir_id', $data['kode_kelahiran']);
		$this->db->set('tmrbl_userupdate', $this->session->userdata('userid'));
		$this->db->set('tmrbl_lastupdate', 'NOW()', FALSE);
		if ($tmbl->num_rows() > 0) {
			$tmbl = $tmbl->row();
			$this->db->where('tmrbl_id', $tmbl->KODE_TRANSAKSI);
			$this->db->update('trans_mr_bayi_lahir');
		} else {
			if ($db_data_surat) {
				$data_surat = $db_data_surat->row();
				$this->db->set("tmrbl_no_surat", $data_surat->NO_SURAT);
			}
			$this->db->set('tmrbl_id', "NEXTVAL('sc_trans_mr_bayi_lahir')", FALSE);
			$this->db->insert('trans_mr_bayi_lahir');

			if ($this->db->affected_rows() < 1) {
				$status = FALSE;
			} else {
				if ($db_data_surat) {
					$data_surat = $db_data_surat->row();
	        		$nomor_terakhir = $data_surat->NOMOR_URUT_TERKAHIR + 1;
	        		foreach ($db_data_surat->result() as $value) {
	        			$periode = $value->PERIODE;
	        			$explode_periode = explode(' ', $periode);
	        			$this->db->set('tcns_lastupdate', 'NOW()', FALSE);
						$this->db->set('tcns_userupdate', $this->session->userdata('userid'));
						if (!empty($value->IS_COUNTER)) {
							$this->db->set('tcns_nomor_terakhir', $nomor_terakhir);
							$this->db->where('set_nmr_srt_unit_snsu_id', $value->KODE_TRANSAKSI);
							$this->db->where("DATE_TRUNC('day', TCNS_PERIODE) = TO_DATE('" . $explode_periode[0] . "', 'DD-MM-YYYY')", NULL, FALSE);
							$this->db->update('tmp_counter_nomor_surat');
						} else {
							$this->db->set('set_nmr_srt_unit_snsu_id', $value->KODE_TRANSAKSI);
							$this->db->set('tcns_periode', "TO_DATE('" . $value->PERIODE . "', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
							$this->db->set('tcns_nomor_terakhir', $nomor_terakhir);
							$this->db->insert('tmp_counter_nomor_surat');
						}
						if ($this->db->affected_rows() < 1) {
							$status = FALSE;
						}
	        		}
	        	}
			}
		}

        if ($this->db->trans_status() === FALSE || $status === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
	}

	public function loadDataPribadiIbu($kode_kunjungan) {
		$query = $this->db->query("
			SELECT TKP.TKPAS_NOREG AS NOREG
				,TKP.TKPAS_NOMR AS NORM
				,TKP.TKPAS_ID AS KODE_KUNJUNGAN
				,TMB.TBAYI_ID AS KODE_TRANS_MR_BAYI
				,TMK.TKLAHIR_ID AS KODE_KELAHIRAN
				,MP.MPAS_NAMA AS NAMA_PASIEN
				,MP.MPAS_NOTELP AS NO_TELP
				,MP.MPAS_STATUS_WNI AS STATUS_WNI
				,MP.MPAS_ALAMAT AS ALAMAT_KTP
				,MP.MPAS_RT AS RT_KTP
				,MP.MPAS_RW AS RW_KTP
				,MP.MPAS_KODEPOS AS KODE_POS_KTP
				,MP.MPAS_ALAMAT_KTP AS ALAMAT
				,MP.MPAS_RT_KTP AS RT
				,MP.MPAS_RW_KTP AS RW
				,MP.MPAS_KODEPOS_KTP AS KODE_POS
				,MP.MPAS_NAMA_SUTRI AS NAMA_SUTRI
				,MP.REF_SUKU_RSUKU_KODE AS KODE_SUKU
				,MP.REF_BAHASA_RBHS_KODE AS KODE_BAHASA
				,MP.REF_TITLE_RTTL_KODE AS KODE_TITLE
				,MP.REF_MARITAL_RMA_KODE AS KODE_MARITAL
				,MP.REF_AGAMA_RAG_KODE AS KODE_AGAMA
				,MP.REF_GOLDAR_RGD_KODE AS KODE_GOLDAR
				,MP.REF_NEGARA_RNE_KODE AS KODE_NEGARA
				,MP.REF_PROPINSI_RPR_KODE AS KODE_PROPINSI_KTP
				,MP.REF_KOTAKAB_RKO_KODE AS KODE_KABUPATEN_KTP
				,MP.REF_KECAMATAN_RKC_KODE AS KODE_KECAMATAN_KTP
				,MP.REF_KELURAHAN_RKL_KODE AS KODE_KELURAHAN_KTP
				,MP.REF_PROPINSI_RPR_KODE_KTP AS KODE_PROPINSI
				,MP.REF_KOTAKAB_RKO_KODE_KTP AS KODE_KABUPATEN
				,MP.REF_KECAMATAN_RKC_KODE_KTP AS KODE_KECAMATAN
				,MP.REF_KELURAHAN_RKL_KODE_KTP AS KODE_KELURAHAN
				,MP.REF_PEKERJAAN_RPK_KODE AS KODE_PEKERJAAN
				,MP.REF_PENDIDIKAN_RPE_KODE AS KODE_PENDIDIKAN
				,MP.REF_PEKERJAAN_RPK_KODE_SUTRI AS KODE_PEKERJAAN_SUTRI
				,MP.REF_PENDIDIKAN_RPE_KODE_SUTRI AS KODE_PENDIDIKAN_SUTRI
				,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI:SS') AS TGL_REG
				,TKP.TKPAS_IS_PASIEN_PRIVILEGES AS IS_PRIVILEGES
			FROM TRANS_KUNJ_PASIEN TKP
			INNER JOIN MST_PASIEN MP ON TKP.TKPAS_NOMR = MP.MPAS_NORM
			INNER JOIN TRANS_MR_BAYI TMB ON TMB.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			INNER JOIN TRANS_MR_KELAHIRAN TMK ON TMK.TRNS_KNJ_PSIEN_TKPS_ID = TKP.TKPAS_ID
			WHERE TKP.TKPAS_ID = '$kode_kunjungan'
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	//fungsi get dokter by poli
	public function showDropDownSmfByPoli($kodePoli) {
		$poliklinik = strlen($kodePoli);
		$pelayanan = substr($kodePoli, 0, 2);
		$join = "";
		if ($poliklinik == '4') {
			$poliklinik = substr($kodePoli, 0, 4);
			$join = " OR MDUI.MST_INSTALASI_MINS_KODE = '$poliklinik' ";
		} else if ($poliklinik == '6') {
			$poliklinik = substr($kodePoli, 0, 4);
			$subPoliklinik = substr($kodePoli, 0, 6);
			$join = " OR MDUI.MST_INSTALASI_MINS_KODE = '$poliklinik' OR  MDUI.MST_INSTALASI_MINS_KODE = '$subPoliklinik'";
		}

		$data = $this->db->query("
            SELECT  DISTINCT MPG_GELAR_DEPAN, 
                    MPG_GELAR_BELAKANG, 
                    MPG_KODE, 
                    MPG_NAMA 
            FROM MAP_DOKTER_UNIT_INSTALASI MDUI 
            JOIN MST_PEGAWAI MP ON MDUI.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE WHERE MDUI.MST_INSTALASI_MINS_KODE = '$pelayanan'  
            " . $join . "
            ORDER BY MPG_NAMA ASC
                
        ");
		return $data;
	}

	//fungsi load penolong perserta
	public function loadPenolongPersalinan($tipePegawai) {
		if ($tipePegawai === '01') {
			$p_pelaksana = 'cari_dr_operator';
			$whereIn = 'REF_FORMASI_TIND_RFTIND_KODE';
		} else if ($tipePegawai === 'B1') {
			$p_pelaksana = 'cari_bidan';
			$whereIn = 'REF_FORMASI_TIND_RFTIND_KODE';
		}
		$kode = getKonstanta($p_pelaksana);
		$this->db->select('MPG_KODE,MPG_GELAR_DEPAN,MPG_GELAR_BELAKANG,MPG_NAMA');
		$this->db->where_in('"' . $whereIn . '"', $kode);
		$this->db->join('map_formasi_dkt', 'MST_PEGAWAI.MPG_KODE=MAP_FORMASI_DKT.MST_PEGAWAI_MPG_KODE');
		$this->db->order_by('mpg_nama', 'ASC');
		$data = $this->db->get('MST_PEGAWAI');
		return $data;
	}

	/**
	 * fungsi load data roming in ibu
	 */
	function loadDataKamarRawatIbu($idKunjungan) {
		$data = $this->db->query("
                SELECT   TRR.MST_RUANG_MSR_KODE,
                         TRR.MST_KMR_RWT_MKRWT_KODE,
                         TRR.REF_KELAS_RKLS_KODE,
                         TRR.MST_BED_RWT_MBRWT_KODE,
                         MR.MST_UNIT_INSTALASI_MINS_KODE,
                         TMB.TBAYI_NOMR_IBU,
                         MR.MSR_STAT_RWTGAB,
                         MR.MSR_NAMA
                FROM TRANS_MR_BAYI_LAHIR TMBL 
                JOIN TRANS_MR_BAYI TMB ON TMBL.TRANS_MR_BAYI_TBAYI_ID = TMB.TBAYI_ID
                JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TMB.TRANS_KUNJ_PASIEN_TKPAS_ID
                JOIN (
                	SELECT MAX(TRR.TRRWT_ID) AS TRRWT_ID, 
                	       TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                	FROM TRANS_RUANG_RAWAT TRR
                	WHERE COALESCE(TRR.TRRWT_ISBATAL, '0') = 0
                	GROUP BY TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                )TRR_M ON TRR_M.TRANS_KUNJ_PASIEN_TKPAS_ID = TMB.TRANS_KUNJ_PASIEN_TKPAS_ID 
                LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TRR_M.TRRWT_ID
                JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE      
                WHERE TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $idKunjungan . "' 
            ");
		$exist = $data->row();
		if (empty($exist)) {
			$data = $this->db->query("
                SELECT * FROM ( 
                    SELECT TRR.MST_RUANG_MSR_KODE
                        ,TRR.MST_KMR_RWT_MKRWT_KODE
                        ,TRR.REF_KELAS_RKLS_KODE
                        ,TRR.MST_BED_RWT_MBRWT_KODE
                        ,MR.MST_UNIT_INSTALASI_MINS_KODE
                        ,MR.MSR_STAT_RWTGAB
                        ,MR.MSR_NAMA
                        ,TKP.TKPAS_NOMR AS TBAYI_NOMR_IBU
                    FROM TRANS_KUNJ_PASIEN TKP
                    INNER JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                    INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                    WHERE TKP.TKPAS_NOREG_ASAL = (
                            SELECT TRANS_MR_BAYI.TBAYI_NOREG_IBU
                            FROM TRANS_MR_BAYI_LAHIR
                            INNER JOIN TRANS_MR_BAYI ON TRANS_MR_BAYI.TBAYI_ID = TRANS_MR_BAYI_LAHIR.TRANS_MR_BAYI_TBAYI_ID
                            WHERE TRANS_MR_BAYI_LAHIR.TRANS_KUNJ_PASIEN_TKPAS_ID = (
                                    SELECT TKPAS_ID
                                    FROM TRANS_KUNJ_PASIEN
                                    WHERE TKPAS_NOREG = (
                                            SELECT TKPAS_NOREG_ASAL
                                            FROM TRANS_KUNJ_PASIEN
                                            WHERE TKPAS_ID = '$idKunjungan'
                                            )
                                    )
                            )
                        AND TKP.REF_JENIS_PELAYANAN_RJPLY_KODE = '02'
                        AND COALESCE(TRR.TRRWT_ID, 0) = (
                            SELECT COALESCE(MAX(TRRWT.TRRWT_ID), 0)
                            FROM TRANS_RUANG_RAWAT TRRWT
                            WHERE TRRWT.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                                AND (
                                    TRRWT.TRRWT_ISBATAL IS NULL
                                    OR TRRWT.TRRWT_ISBATAL = '0'
                                    )
                            )
                        ORDER BY TRR.TRRWT_ID DESC
                ) TBL_ROWNUM LIMIT 1
                        ");
		}
		return $data;
	}

	/**
	 * fungsi set cara masuk
	 */
	public function setCaraMasuk($idProsedurMasuk, $idPelayanan) {
		$data = $this->db->query("
                SELECT 
                    RCM_KODE, 
                    RCM_NAMA, 
                    REF_CARA_MASUK_RCM_KODE 
                FROM REF_CARA_MASUK RCM
                JOIN MAP_KEDATANGAN_PASIEN MKP ON MKP.REF_CARA_MASUK_RCM_KODE = RCM.RCM_KODE 
                WHERE MKP.MST_UNIT_INSTALASI_MINS_KODE ='$idPelayanan'
                AND MKP.REF_PROSEDUR_MASUK_RPM_KODE = '$idProsedurMasuk'
                GROUP BY RCM_KODE, RCM_NAMA, REF_CARA_MASUK_RCM_KODE    
            ");
		return $data;
	}

	/**
	 * fungsi cek map kedatangan pasien
	 */
	public function cekMapKedatanganPasien($idPelayanan, $idCaraBayar, $idProsedurMasuk, $idCaraMasuk) {
		$data = $this->mapKedatanganPasien($idPelayanan, $idProsedurMasuk, $idCaraMasuk, $idCaraBayar);
		if ($data->num_rows() > 0) {
			return $data;
		} else {
			return NULL;
		}
	}

	//select map kedatangan pasien
	public function mapKedatanganPasien($idPelayanan, $idProsedurMasuk, $idCaraMasuk, $idPaketJaminan) {
		$data = $this->db->query("
                    SELECT  MKPAS_ID 
                    FROM    MAP_KEDATANGAN_PASIEN
                    WHERE   MST_UNIT_INSTALASI_MINS_KODE = '$idPelayanan' 
                    AND     REF_PROSEDUR_MASUK_RPM_KODE = '$idProsedurMasuk' 
                    AND     REF_CARA_MASUK_RCM_KODE = '$idCaraMasuk'
                    AND     REF_CARA_BAYAR_RCB_KODE = '$idPaketJaminan'
                ");
		return $data;
	}

	/**
	 * fungsi load riwayat pasien
	 */
	public function loadRiwayatPasien($norm) {
		$query = $this->db->query("
            SELECT  TKP.TKPAS_ID
                    ,TKP.TKPAS_NOREG
                    ,TKP.TKPAS_NOMR
                    ,TO_CHAR(TKP.TKPAS_TGL_REG, 'DD-MM-YYYY') AS TGL_REG
                    ,INITCAP(MP.MPAS_NAMA) MPAS_NAMA
                    ,INITCAP(RJP.RJPLY_NAMA) RJPLY_NAMA
                    ,COALESCE(MUI.MINS_NAMA, MUI2.MINS_NAMA) SUB_PELAYANAN
                    ,TO_CHAR(TRK.TREGKEL_TGLJAM_KELUAR, 'DD-MM-YYYY') AS TGL_KELUAR
                    ,INITCAP(RSKP.RSKPAS_NAMA) RSKPAS_NAMA
                    ,TMD_SUB_QUERY.RJDIAG_NAMA
                    ,MR.MSR_NAMA
                    ,TMD_SUB_QUERY.RJDIAG_KODE
            FROM TRANS_KUNJ_PASIEN TKP
            LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
            LEFT JOIN REF_JENIS_PELAYANAN RJP ON RJP.RJPLY_KODE = TKP.REF_JENIS_PELAYANAN_RJPLY_KODE
            LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN (
                    SELECT TMD.REF_JNS_DGNS_RJDG_KD
                            ,TMD.TR_KUNJ_PAS_TKPAS_ID
                            ,RJD.RJDIAG_KODE
                            ,RJD.RJDIAG_NAMA
                    FROM TRANS_MR_DIAGNOSA TMD
                    LEFT JOIN REF_JENIS_DIAGNOSA RJD ON RJD.RJDIAG_KODE = TMD.REF_JNS_DGNS_RJDG_KD
                    WHERE (
                                    TMD.REF_JNS_DGNS_RJDG_KD = '02'
                                    OR TMD.REF_JNS_DGNS_RJDG_KD IS NULL
                                    )
                    ) TMD_SUB_QUERY ON TMD_SUB_QUERY.TR_KUNJ_PAS_TKPAS_ID = TKPAS_ID
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKP.TKPAS_NOREG
            LEFT JOIN REF_STATUS_KUNJ_PASIEN RSKP ON RSKP.RSKPAS_KODE = TSKP.REF_STATUS_KUNJ_KODE_BYR
            
            LEFT JOIN (
                    SELECT MAX(TRR.TRRWT_ID) TRRWT_ID
                            ,TRR.TRANS_KUNJ_PASIEN_TKPAS_ID
                    FROM TRANS_RUANG_RAWAT TRR
                    INNER JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
                    WHERE COALESCE(TRR.TRRWT_ISBATAL, '0') = 0 
                    GROUP BY TRANS_KUNJ_PASIEN_TKPAS_ID
                    ) SUB_TRR ON SUB_TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
            LEFT JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = SUB_TRR.TRRWT_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TRR.MST_RUANG_MSR_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = MR.MST_UNIT_INSTALASI_MINS_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI2 ON MUI2.MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
            WHERE TKP.TKPAS_NOMR = '$norm'
                  
            ORDER BY TKP.TKPAS_TGL_REG DESC
                ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi check update bed
	 */
	public function cekUpdateBed($noreg, $status) {
		$this->db->select('tmb_status_pakai');
		$this->db->where('tmb_noreg', $noreg);
		$this->db->where('tmb_status_pakai', $status);
		$query = $this->db->get('TRANS_UPDATE_BED');
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi check exist data stop harei rawat
	 */
	public function checkStopRawat($idKunjungan) {
		$this->db->select('tshrwt_id');
		$this->db->where('trans_kunj_pasien_tkpas_id', $idKunjungan);
		$query = $this->db->get('TRANS_STOP_HARI_RAWAT');
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi check exist data pemabayaran pelunasan
	 */
	public function checkPembayaranIrna($noreg) {
		$data = $this->db->query("
               SELECT   COALESCE(TSKPU.REF_STATUS_KUNJ_KODE_BYR, TSKP.REF_STATUS_KUNJ_KODE_BYR) AS REF_STATUS_KUNJ_KODE_BYR
                        ,COALESCE(TSKPU.REF_STATUS_KUNJ_KODE_RGN, TSKP.REF_STATUS_KUNJ_KODE_RGN) AS REF_STATUS_KUNJ_KODE_RGN
                        ,COALESCE(TSKPU.REF_STATUS_KUNJ_KODE_PIUT, TSKP.REF_STATUS_KUNJ_KODE_PIUT) AS REF_STATUS_KUNJ_KODE_PIUT
                FROM TRANS_KUNJ_PASIEN TKP
                LEFT JOIN TRANS_KUNJ_PASIEN TKPU ON TKPU.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TKPU.TKPAS_NOREG
                LEFT JOIN TRANS_TRANSFER_TAGIHAN TTT ON TTT.TTTGH_NOREG_ASAL = TKPU.TKPAS_NOREG
                LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKPU ON TSKPU.TSKPAS_NOREG = TTT.TTTGH_NOREG_TUJUAN
                WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = 0
                        AND COALESCE(TKPU.TKPAS_ISBATAL, '0') = 0
                        AND TKP.TKPAS_NOREG = '" . $noreg . "'
            ");
		return $data;
	}

	/**
	 * fungsi check mutasi
	 */
	public function checkIsMutasi($idKunjungan) {
		$query = $this->db->query("
                SELECT count(TRRWT_ID) JUMLAH FROM TRANS_RUANG_RAWAT WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjungan'
            ");
		return $query;
	}

	/**
	 * fungsi get ruangan backdate
	 */
	public function backdateTanggalTindakan($tanggalTindakan, $idKunjungan) {
		$query = $this->db->query("
			SELECT TRRWT_ID
				,MST_RUANG_MSR_KODE
				,MSR_NAMA
				,TRRWT_TGL_MASUK
				,TRRWT_TGL_KELUAR
				,CASE 
					WHEN TRRWT_ISTITIP = '1'
						THEN REF_KLS_RLKS_KODE_TITIP
					ELSE REF_KELAS_RKLS_KODE
					END KODE_KELAS
				,MST_UNIT_INSTALASI_MINS_KODE
			FROM TRANS_RUANG_RAWAT
			LEFT JOIN MST_RUANG ON MST_RUANG.MSR_KODE = TRANS_RUANG_RAWAT.MST_RUANG_MSR_KODE
			WHERE COALESCE(TRRWT_ISBATAL, '0') = '0'
				AND TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjungan'
				AND (
					TO_DATE('$tanggalTindakan', 'DD-MM-YYYY HH24:MI:SS') >= TRRWT_TGL_MASUK
					AND TO_DATE('$tanggalTindakan', 'DD-MM-YYYY HH24:MI:SS') <= COALESCE(TRRWT_TGL_KELUAR, NOW())
					)
            ");
		return $query;
	}

	/**
	 * fungsi cek diagnosa masuk
	 */
	public function cekDiagnosaMasuk($idKunjungan) {
		$this->db->select('dtdakhir_id');
		$this->db->where('tr_kunj_pas_tkpas_id', $idKunjungan);
		$this->db->where('ref_jns_dgns_rjdg_kd', '01');
		$query = $this->db->get('TRANS_MR_DIAGNOSA');
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi crud pemeriksaan awal
	 */
	public function crudPemeriksaanAwal($idPw, $pw) {
		$this->db->trans_begin();
		$sukses = TRUE;
		if ($idPw != '') {
			$this->db->set('tpawal_lastupdate', 'NOW()', FALSE);
			$this->db->where('tpawal_id', $idPw);
			$this->db->update('trans_mr_pemeriksaan_awal', $pw);
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
		} else {
			$this->db->set('tpawal_id', "NEXTVAL('sc_trans_pemeriksaan_awal')", FALSE);
			$this->db->set('tpawal_lastupdate', 'NOW()', FALSE);
			$this->db->insert('trans_mr_pemeriksaan_awal', $pw);
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
		}
		if ($this->db->trans_status() === TRUE && $sukses == TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	/**
	 * fungsi hapus icd pemeriksaan awal
	 */
	public function hapusIcdPemeriksaanAwal($idKunjungan, $idDiagnosa) {
		$this->db->trans_begin();
		$sukses = TRUE;

		$this->db->set('mst_icd10code_micd10_kode', NULL);
		$this->db->where('trans_kunj_pasien_tkpas_id', $idKunjungan);
		$this->db->update('trans_mr_pemeriksaan_awal');
		if ($this->db->affected_rows() < 1) {
			$sukses = FALSE;
		} else {
			$this->db->set('mst_icd10cd_micd10_kd', NULL);
			$this->db->where('dtdakhir_id', $idDiagnosa);
			$this->db->update('trans_mr_diagnosa');
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
		}
		if ($this->db->trans_status() === TRUE && $sukses == TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	/**
	 * fungsi get data id wo dan id jadwal wo
	 */
	public function getDataWo($idWo) {
		$query = $this->db->query("
            SELECT TJOPR_ID, TRANS_WO_OPERASI_TWOPR_ID  FROM TRANS_JADWAL_OPERASI WHERE TRANS_WO_OPERASI_TWOPR_ID = '$idWo' 
        ");
		return $query;
	}

	/**
	 * fungsi update order tindakan operasi
	 */
	public function updateWoOperasi($updateWo, $updateJadwal, $upTindakanOP, $inTindakanOp) {
		$this->db->trans_begin();
		$sukses = TRUE;
		$this->db->set('twopr_lastupdate', 'NOW()', FALSE);
		$this->db->set('twopr_userupdate', $updateWo['userId']);
		$this->db->set('mst_ruang_msr_kode', $updateWo['ruangOrderOP']);
		$this->db->set('mst_kamar_rawat_mkrwt_kode', $updateWo['kamarOrderOP']);
		$this->db->set('ref_kelas_rkls_kode', $updateWo['kelasOrderOP']);
		$this->db->set('twopr_status_anestesi', $updateWo['gaLaOrderOP']);
		$this->db->where('twopr_id', $updateWo['idWoOperasi']);
		$this->db->update('trans_wo_operasi');
		if ($this->db->affected_rows() < 1) {
			$sukses = FALSE;
		} else {
			$this->db->set('tjopr_lastupdate', 'NOW()', FALSE);
			$this->db->set('tjopr_userupdate', $updateJadwal['userId']);
			$this->db->set('tjopr_diagnosa', $updateJadwal['diagnosaOperasi']);
			$this->db->set('mst_icd9cm_icd9cm_kode', $updateJadwal['icd9Diagnosa']);
			$this->db->set('mst_ruang_msr_kode', $updateJadwal['ruangOrderOP']);
			$this->db->set('mst_kmr_rwt_mkrwt_kode', $updateJadwal['kamarOrderOP']);
			$this->db->set('ref_kelas_rkls_kode', $updateJadwal['kelasOrderOP']);
			$this->db->where('tjopr_id', $updateJadwal['idJadwalOperasi']);
			$this->db->update('trans_jadwal_operasi');
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			} else {
				for ($i = 0; $i < count($upTindakanOP); $i++) {
					$this->db->set("ttopr_userupdate", "NOW()", FALSE);
					$this->db->where('ttopr_id', $upTindakanOP[$i]['TTOPR_ID']);
					$this->db->update('trans_tindakan_operasi', $upTindakanOP[$i]);
					if ($this->db->affected_rows() < 1) {
						$sukses = FALSE;
					}
				}
			}
			//insert tindakan
			for ($j = 0; $j < count($inTindakanOp); $j++) {
				$this->db->set('ttopr_id', "NEXTVAL('sc_trans_tindakan_operasi')", FALSE);
				$this->db->set('ttopr_insertdate', 'NOW()', FALSE);
				$this->db->insert('trans_tindakan_operasi', $inTindakanOp[$j]);
			}
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
			if ($this->db->trans_status() === TRUE && $sukses == TRUE) {
				$this->db->trans_commit();
				return TRUE;
			} else {
				$this->db->trans_rollback();
				return FALSE;
			}
		}
	}

	/**
	 * fungsi show posisi pelaksana
	 */
	public function getPosisiPelaksana() {
		$query = $this->db->query("
            SELECT  RFTIND_KODE
                    ,RFTIND_NAMA
            FROM REF_FORMASI_TINDAKAN
            WHERE RFTIND_ISAKTIF = '1'
                    AND RFTIND_IS_PLY = '1'
        ");
		return $query;
	}

	/**
	 * fungsi show alat operasi
	 */
	public function getAlatOperasi() {
		$query = $this->db->query("
            SELECT  MJOPR_KODE, 
                    MJOPR_NAMA 
            FROM MST_JENIS_OPERASI 
            ORDER BY MJOPR_NAMA
        ");
		return $query;
	}

	/**
	 * fungsi show perawat operasi
	 */
	public function getPerawatOperasi() {
		$query = $this->db->query("
            SELECT  RJKTK_KODE,
                    RJKTK_NAMA
            FROM REF_JENIS_KETENAGAKERJAAN
            WHERE RJKTK_KODE = '27'
        ");
		return $query;
	}

	/**
	 * fungsi show nama perawat operasi
	 */
	public function getNamaPerawatOperasi() {
		$query = $this->db->query("
            SELECT  MP.MPG_KODE, 
                    MP.MPG_NAMA,
                    MP.MPG_INISIAL
            FROM TRANS_KETENAGAKERJAAN TK
            JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TK.MST_PEG_MPG_KODE
            WHERE TK.REF_JNS_TNGKRJ_RJKTK_KODE = '27'
            ORDER BY MP.MPG_NAMA ASC
        ");
		return $query;
	}

	/**
	 * fungsi get ket gcu
	 */
	public function getJenisSuratGCU() {
		$query = $this->db->query("
            SELECT RJSKET_KODE,RJSKET_NAMA FROM REF_JENIS_SURAT_KETERANGAN
        ");
		return $query;
	}

	public function cekKodeRuangRawat($idKunjungan) {
		$query = $this->db->query("
            SELECT MAX(TRR.TRRWT_ID)  TRRWT_ID
            FROM TRANS_RUANG_RAWAT TRR 
            WHERE TRR.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjungan'
            AND COALESCE(TRR.TRRWT_ISBATAL, '0') != 1
        ");
		return $query;
	}

	/**
	 * fungsi cek registrasi keluar
	 */
	public function cekExistKeluar($idKunjungan) {
		$this->db->select('tregkel_id');
		$this->db->where('trans_kunj_pasien_tkpas_id', $idKunjungan);
		$query = $this->db->get('TRANS_REGISTRASI_KELUAR');
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi alasan batal khusus tindakan
	 */
	public function getAlasanBatalTindakan() {
		$data = $this->db->query("
                SELECT  RALS_KODE, 
                        RALS_NAMA  
                FROM REF_ALASAN 
                WHERE (RALS_RJTRANS_KODE = '02' OR RALS_RJTRANS_KODE IS NULL) 
                AND RALS_ISAKTIF = '1'
                ORDER BY RALS_NAMA
            ");
		return $data;
	}

	/**
	 * fungsi insert team dokter operasi
	 */
	public function insertTeamOperasi($data) {
		$this->db->trans_begin();
		$sukses = TRUE;
		for ($i = 0; $i < count($data); $i++) {
			$this->db->set('tpopr_id', "NEXTVAL('sc_trans_perangkat_operasi')", FALSE);
			$this->db->set('tpopr_insertdate', 'NOW()', FALSE);
			$this->db->insert('trans_perangkat_operasi', $data[$i]);
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
		}
		if ($this->db->trans_status() === TRUE && $sukses == TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	/**
	 * fungsi update team dokter operasi
	 */
	public function updateTeamOperasi($data) {
		$this->db->trans_begin();
		$sukses = TRUE;
		for ($i = 0; $i < count($data); $i++) {
			$this->db->set('tpopr_lastupdate', 'NOW()', FALSE);
			$this->db->set('tpopr_bataldate', 'NOW()', FALSE);
			$this->db->where('tpopr_id', $data[$i]['TPOPR_ID']);
			$this->db->update('trans_perangkat_operasi', $data[$i]);
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			}
		}
		if ($this->db->trans_status() === TRUE && $sukses == TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function validationRegBayi($nama, $tgl_lahir, $norm_ibu) {
		$query = $this->db->query("
			SELECT TKP.TKPAS_NOMR
				,TMB.TBAYI_IS_GEMELI
				,UPPER(MP.MPAS_NAMA) MPAS_NAMA
			FROM TRANS_KUNJ_PASIEN TKP
			JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
			JOIN TRANS_MR_BAYI_LAHIR TMBL ON TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
			JOIN TRANS_MR_BAYI TMB ON TMB.TBAYI_ID = TMBL.TRANS_MR_BAYI_TBAYI_ID
			WHERE COALESCE(TKP.TKPAS_ISBATAL, '0') = '0'
				AND COALESCE(TMB.TBAYI_IS_GEMELI, '0') = '0'
				AND MP.MPAS_NORM_IBU = '".$norm_ibu."'
				AND TO_CHAR(MP.MPAS_TGL_LHR, 'DD-MM-YYYY') = '".$tgl_lahir."'
				AND LOWER(MP.MPAS_NAMA) LIKE LOWER('%".str_replace("'", "", $nama)."%')     
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi cek gemeli kelahiran
	 */
	function checkGemeli($idKunjunganIbu) {
		$query = $this->db->query("
            SELECT TMB.TBAYI_IS_GEMELI, TMB.TBAYI_JML_BAYI  FROM TRANS_MR_BAYI TMB WHERE  TMB.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjunganIbu'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi count bayi ibu
	 */
	function countBayiIbu($idKunjunganIbu) {
		$query = $this->db->query("
            SELECT COUNT(TMBL.TMRBL_ID) ROW_BAYI
            FROM TRANS_MR_BAYI_LAHIR TMBL 
            JOIN TRANS_MR_BAYI TMB ON TMB.TBAYI_ID = TMBL.TRANS_MR_BAYI_TBAYI_ID
            JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID
            WHERE TMB.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjunganIbu' 
            AND TMBL.TRANS_KUNJ_PASIEN_TKPAS_ID IS NOT NULL
            AND (TKP.TKPAS_ISBATAL IS NULL OR TKP.TKPAS_ISBATAL = '0') 
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi exsist data tem dokter operator
	 */
	function existDokterOperatorOP($idWoOperasi) {
		$query = $this->db->query("
            SELECT TPOPR_ID
            FROM TRANS_PERANGKAT_OPERASI TPO 
            LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPO.MST_PEG_MPG_KODE
            LEFT JOIN MAP_FORMASI_DKT MFD ON MP.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
            WHERE MFD.REF_FORMASI_TIND_RFTIND_KODE =  '01'
            AND TPO.TPOPR_JNS_PERANGKAT = '1'
            AND TPO.TRANS_WO_OPERASI_TWOPR_ID = '$idWoOperasi'
        ");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi update status wo operasi
	 */
	function updateStatusWo($updateWo) {
		$this->db->set('twopr_lastupdate', 'NOW()', FALSE);
		$this->db->set('twopr_status', $updateWo['TWOPR_STATUS']);
		$this->db->set('twopr_userupdate', $updateWo['TWOPR_USERUPDATE']);
		$this->db->where('twopr_id', $updateWo['TWOPR_ID']);
		$this->db->update('trans_wo_operasi');
		if ($this->db->affected_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi check exist wo operasi dalam satu hari
	 */
	public function checkExsistWoOperasiThisDay($idKunjungan, $tanggalDaftar, $paramJenisWo = '1') {
		$query = $this->db->query("
            SELECT *
            FROM TRANS_WO_OPERASI TWO
            JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
            WHERE COALESCE(TWO.TWOPR_IS_BATAL, '0') = 0
                    AND TWO.TWOPR_JENIS_WO = '$paramJenisWo'
                    AND TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $idKunjungan . "'
                    AND TO_CHAR(TWOPR_TGL_ORDER, 'DD-MM-YYYY') = '" . $tanggalDaftar . "'
					AND TWO.TWOPR_STATUS != '3'
        ");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi get dokter operator
	 */
	public function getDokterOperator() {
		$query = $this->db->query("
            SELECT  MPG.MPG_KODE, 
                    MPG.MPG_GELAR_DEPAN, 
                    MPG.MPG_GELAR_BELAKANG, 
                    INITCAP(MPG.MPG_NAMA) MPG_NAMA 
            FROM MAP_FORMASI_DKT MFD
            JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
            WHERE MFD.REF_FORMASI_TIND_RFTIND_KODE = '01'
            ORDER BY MPG.MPG_NAMA ASC
        ");
		return $query;
	}

	/**
	 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
	 * @global pelayanan_irj_helper
	 * @internal to load dokter anestesi & operator
	 * @since 4/23/2014
	 * @return type
	 */
	public function getDokterOperatorAnestesi() {
		$query = $this->db->query("
            SELECT  MPG.MPG_KODE, 
                    MPG.MPG_GELAR_DEPAN, 
                    MPG.MPG_GELAR_BELAKANG, 
                    INITCAP(MPG.MPG_NAMA) MPG_NAMA 
            FROM MAP_FORMASI_DKT MFD
            JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
            WHERE (MFD.REF_FORMASI_TIND_RFTIND_KODE = '01' OR MFD.REF_FORMASI_TIND_RFTIND_KODE = '02')
            ORDER BY MPG.MPG_NAMA ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
	 * @global pelayanan_irna
	 * @internal load id las wo operasi
	 * @since 7/10/2014
	 * @return type
	 */
	public function lastIdWoThisDay($idKunjungan, $tanggalWoOperasi) {
		$query = $this->db->query("
            SELECT MAX(TWO.TWOPR_ID) TWOPR_ID
            FROM TRANS_WO_OPERASI TWO
            WHERE TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $idKunjungan . "'
                    AND TO_CHAR(TWO.TWOPR_TGL_ORDER, 'DD-MM-YYYY') = '" . $tanggalWoOperasi . "'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	/**
	 * @author Esa Dwi Suryanta <dsuryanta.blogspot.com>
	 * @global global_pelayanan
	 * @internal pelayanan_irna
	 * @since 7/10/2014
	 * @return type
	 */
	public function loadDataOrderJadwalOperasi($param) {
		$where = "";
		if (isset($param['idWoOperasi'])) {
			$where .= " AND TWO.TWOPR_ID = '" . $param['idWoOperasi'] . "' ";
		}
		$query = $this->db->query("
            SELECT  TWO.TWOPR_NOREG
                    ,TWO.TWOPR_NOMR
                    ,TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,TWO.TRANS_RUANG_RAWAT_TRRWT_ID
                    ,TRR.MST_RUANG_MSR_KODE AS KODE_RUANG_ASAL
                    ,TWO.TWOPR_ID
                    ,TJO.TJOPR_ID
                    ,TO_CHAR(TJO.TJOPR_TGL_DAFTAR, 'DD-MM-YYYY') AS TANGGAL_DAFTAR
                    ,TO_CHAR(TJO.TJOPR_TGL_DAFTAR, 'HH24:MI:SS') AS JAM_DAFTAR
                    ,TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'DD-MM-YYYY') AS TANGGAL_RENCANA
                    ,TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'HH24:MI:SS') AS JAM_RENCANA
                    ,INITCAP(TJO.TJOPR_DIAGNOSA) TJOPR_DIAGNOSA
                    ,TJO.MST_ICD9CM_ICD9CM_KODE
                    ,MICD.ICD9CM_KETERANGAN
                    ,TWO.TWOPR_STATUS_ANESTESI
                    ,TWO.MST_RUANG_MSR_KODE AS KODE_RUANG_OPERASI
                    ,TWO.MST_KAMAR_RAWAT_MKRWT_KODE
                    ,TWO.REF_KELAS_RKLS_KODE
                    ,TRK.TREGKEL_ID
                    ,TSHR.TSHRWT_ID
                    ,REF_STATUS_KUNJ_KODE_BYR
                    ,REF_STATUS_KUNJ_KODE_RGN
                    ,REF_STATUS_KUNJ_KODE_PIUT
                    ,TWO.TWOPR_STATUS
                    ,TWO.TWOPR_IS_VERIF
                    ,TWOPR_IS_SETUJU_DKT_OPR
                    ,TWOPR_IS_SETUJU_DKT_ANES
                    ,TWOPR_IS_SETUJU_DKT_KEPRU
                    ,MST_MPG_PEG_MPG_KD_OPR
                    ,MST_MPG_PEG_MPG_KD_ANES
                    ,MST_MPG_PEG_MPG_KD_KEPRU
                    ,MST_USER_MU_ID
                    ,CASE 
                            WHEN TWO.TWOPR_STATUS = '3'
                                    OR (
                                            TWO.TWOPR_STATUS = '2'
                                            AND TWO.TWOPR_IS_VERIF = '1'
                                            )
                                    THEN '1'
                            ELSE '0'
                            END TWOPR_STATUS
            FROM TRANS_WO_OPERASI TWO
            INNER JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
            INNER JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TWO.TRANS_RUANG_RAWAT_TRRWT_ID
            LEFT JOIN MST_ICD9CM MICD ON MICD.ICD9CM_KODE = TJO.MST_ICD9CM_ICD9CM_KODE
            LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TWO.TWOPR_NOREG
            WHERE COALESCE(TWO.TWOPR_IS_BATAL, '0') = 0 " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi load data tindakan order operasi dengan perangkat operasi
	 */
	public function dataOrderTindakanWo($idWoOperasi) {
		$query = $this->db->query("
           SELECT   TPO.TPOPR_ID
                    ,TTO.TTOPR_ID
                    ,TTO.TTOPR_TINDAKAN_OPERASI
                    ,TTO.MST_PRODUK_MPRO_KODE
                    ,MP.MPRO_NAMA
                    ,TTO.TTOPR_IS_CITO
                    ,TPO.MST_PEG_MPG_KODE
                    ,TTO.TTOPR_STATUS_BATAL
                    ,TTO.REF_ALASAN_RALS_KODE
                    ,TTO.TTOPR_KET_BATAL
                    ,MPG.MPG_GELAR_DEPAN
                    ,MPG.MPG_GELAR_BELAKANG
                    ,INITCAP(MPG.MPG_NAMA) MPG_NAMA
                    ,RA.RALS_NAMA
                    ,CASE 
                            WHEN TTO.TTOPR_STATUS_BATAL = '1'
                                    THEN TTO.TTOPR_USERBATAL
                            WHEN (
                                            TTO.TTOPR_STATUS_BATAL = '0'
                                            OR TTO.TTOPR_STATUS_BATAL IS NULL
                                            )
                                    AND TTO.TTOPR_USERUPDATE IS NULL
                                    THEN TTO.TTOPR_USERINSERT
                            WHEN (
                                            TTO.TTOPR_STATUS_BATAL = '0'
                                            OR TTO.TTOPR_STATUS_BATAL IS NULL
                                            )
                                    AND TTO.TTOPR_USERUPDATE IS NOT NULL
                                    THEN TTO.TTOPR_USERUPDATE
                            END USER_ID
                    ,TTO.MST_ORDER_OPR_MOTOPR_KODE
                    ,TTO.TTOPR_ESTIMASI_WAKTU
            FROM TRANS_PERANGKAT_OPERASI TPO
            INNER JOIN TRANS_TINDAKAN_OPERASI TTO ON TTO.TTOPR_ID = TPO.TRANS_TIND_OPR_TTOPR_ID
            LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TTO.MST_PRODUK_MPRO_KODE
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPO.MST_PEG_MPG_KODE
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TTO.REF_ALASAN_RALS_KODE
            INNER JOIN MAP_FORMASI_DKT MFD ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE
            WHERE TTO.TTOPR_TPPAS_ID IS NULL
                    AND MFD.REF_FORMASI_TIND_RFTIND_KODE = '01'
                    AND TPO.TPOPR_JNS_PERANGKAT = '1'
                    AND (
                            TPO.TPOPR_STATUS_BATAL IS NULL
                            OR TPO.TPOPR_STATUS_BATAL = '0'
                            )
                    AND TTO.TRANS_WO_OPERASI_TWOPR_ID = '" . $idWoOperasi . "'
            ORDER BY TTO.TTOPR_ID ASC
                    ,TPOPR_ID ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi load data dokter PJ
	 */
	public function loadDokterPJ($idKunjungan) {
		$query = $this->db->query("
           SELECT   TMPDP.TMRPJPLY_ID,
                    TMPDP.MST_PEG_MPG_KODE,
                    MPG.MPG_GELAR_DEPAN ||' '|| INITCAP(MPG.MPG_NAMA) ||' '|| MPG.MPG_GELAR_BELAKANG AS NAMA_DOKTER,
                    TMPDP.TMRPJPLY_NAMA,
                    TMPDP.TRANS_KUNJ_TKPAS_ID,
                    TMPDP.TMRPJPLY_NOREG,
                    TMPDP.TMRPJPLY_NOMR
            FROM TRANS_MR_PJ_DOKTER_PLY TMPDP
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TMPDP.MST_PEG_MPG_KODE
            WHERE TRANS_KUNJ_TKPAS_ID = '$idKunjungan'
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi load history dokter PJ
	 */
	public function loadHistoryDokterPJ($idKunjungan) {
		$query = $this->db->query("
           SELECT   TUPP.TUPJPLY_ID,
                    TO_CHAR(TUPP.TUPJPLY_TANGGAL, 'DD-MM-YYYY HH24:MI:SS') AS TUPJPLY_TANGGAL,
                    TUPP.TR_MR_PJ_TMRPJPLY_ID_AWAL,
                    TUPP.MST_PEGAWAI_MPG_KODE_AWAL,
                    COALESCE(INITCAP(MPG.MPG_NAMA), INITCAP(TUPJPLY_NAMA)) AS NAMA_DOKTER,
                    MPG.MPG_GELAR_DEPAN, 
                    MPG.MPG_GELAR_BELAKANG,
                    RA.RALS_NAMA,
                    INITCAP(TUPP.TUPJPLY_KET_UBAH) TUPJPLY_KET_UBAH	   
             FROM TRANS_UBAH_PJ_PLY TUPP
             LEFT JOIN TRANS_MR_PJ_DOKTER_PLY TMPDP ON TUPP.TR_MR_PJ_TMRPJPLY_ID_AWAL = TMPDP.TMRPJPLY_ID 
             LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TUPP.MST_PEGAWAI_MPG_KODE_AWAL
             LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TUPP.REF_ALASAN_RALS_KODE
             WHERE TRANS_KUNJ_TKPAS_ID = '$idKunjungan'
             ORDER BY TUPJPLY_TANGGAL DESC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi save dokter PJ
	 */
	public function saveDokterPJ($dataDokterPJ) {
		$this->db->trans_begin();
		$sukses = TRUE;
		if (!empty($dataDokterPJ['idDokterPJ'])) {
			$this->db->set('mst_peg_mpg_kode', $dataDokterPJ['kodeDokter']);
			$this->db->set('tmrpjply_lastupdate', 'NOW()', FALSE);
			$this->db->set('tmrpjply_userupdate', $dataDokterPJ['userId']);
			$this->db->set('tmrpjply_nama', $dataDokterPJ['namaDokter']);
			$this->db->where('tmrpjply_id', $dataDokterPJ['idDokterPJ']);
			$this->db->update('trans_mr_pj_dokter_ply');
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			} else {
				$this->db->set('tupjply_id', "NEXTVAL('sc_trans_ubah_pj_ply')", FALSE);
				$this->db->set('tupjply_tanggal', 'NOW()', FALSE);
				$this->db->set('tr_mr_pj_tmrpjply_id_awal', $dataDokterPJ['idDokterPJ']);
				$this->db->set('mst_pegawai_mpg_kode_awal', $dataDokterPJ['kodeDokterAsal']);
				$this->db->set('ref_alasan_rals_kode', $dataDokterPJ['alasanUbah']);
				$this->db->set('tupjply_ket_ubah', $dataDokterPJ['keteranganUbah']);
				$this->db->set('tupjply_lastupdate', 'NOW()', FALSE);
				$this->db->set('tupjply_userupdate', $dataDokterPJ['userId']);
				$this->db->set('tupjply_nama', $dataDokterPJ['namaDokterAsal']);
				$this->db->insert('trans_ubah_pj_ply');
				if ($this->db->affected_rows() < 1) {
					$sukses = FALSE;
				}
			}
		} else {
			$this->db->set('tmrpjply_id', "NEXTVAL('sc_trans_mr_pj_dokter_ply')", FALSE);
			$this->db->set('mst_peg_mpg_kode', $dataDokterPJ['kodeDokter']);
			$this->db->set('tmrpjply_lastupdate', 'NOW()', FALSE);
			$this->db->set('tmrpjply_userupdate', $dataDokterPJ['userId']);
			$this->db->set('tmrpjply_nama', $dataDokterPJ['namaDokter']);
			$this->db->set('trans_kunj_tkpas_id', $dataDokterPJ['idKunjungan']);
			$this->db->set('tmrpjply_noreg', $dataDokterPJ['noreg']);
			$this->db->set('tmrpjply_nomr', $dataDokterPJ['norm']);
			$this->db->insert('trans_mr_pj_dokter_ply');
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

	/* by nova
	 * mengembalikan list PPK jika RCK_STATUS_RUJUKAN = 2 atau list Poli jika RCK_STATUS_RUJUKAN = 1
	 * untuk registrasi keluar, diakses ketika pasien keluar diujuk keluar RS atau ke poli dalam RS
	 */

	public function getListTujuanRujukan($key, $status) {
		$data = '';
		if ($status == 1) {
			$this->db->select('MINS_KODE AS "id"');
			$this->db->select('MINS_NAMA AS "text"');
			$this->db->where('mins_parent', '01');
			$this->db->like('LOWER(MINS_NAMA)', strtolower($key), 'both');
			$this->db->from('mst_unit_instalasi');
			$data = $this->db->get()->result_array();
		} else if ($status == 2 || $status == 3) {
			$this->db->select('MPPKRS_KODE AS "id"');
			$this->db->select('MPPKRS_NAMA AS "text"');
			$this->db->like('LOWER(MPPKRS_NAMA)', strtolower($key), 'both');
			$this->db->from('mst_ppkrs');
			$data = $this->db->get()->result_array();
		}
		return $data;
	}

	/*
	 * load nama ruang dengan fungsi ruang operasi
	 */

	public function getAllRuangCathLab() {
		$query = $this->db->query("SELECT MSR_KODE, MSR_NAMA, MST_UNIT_INSTALASI_MINS_KODE 
                FROM MST_RUANG 
                WHERE REF_FUNGSI_RUANG_RFR_KODE = '6'
                /*AND MSR_ISAKTIF = '1'*/
                ORDER BY MST_UNIT_INSTALASI_MINS_KODE,MSR_NAMA");
		return $query;
	}

	/*
	 * get data kamar cathlab dibawah instalasi 
	 */

	public function getAllKamarCathLab($param) {
		$where = "";
		if(!empty($param['idRuang'])){
			$where .= " AND MKR.MST_RUANG_MSR_KODE = '".$param['idRuang']."'";
		}
		$query = $this->db->query("
			SELECT MKRWT_KODE AS KODE_KAMAR
				,MKRWT_NAMA AS NAMA_KAMAR
			FROM MST_KAMAR_RAWAT MKR
			INNER JOIN MST_RUANG MSR ON MSR.MSR_KODE = MKR.MST_RUANG_MSR_KODE
			WHERE MSR.REF_FUNGSI_RUANG_RFR_KODE = '6'
				AND COALESCE(MKR.MKRWT_ISAKTIF, '0') = '1'
				$where
			ORDER BY MKR.MKRWT_NAMA ASC
        ");
        if($query->num_rows() > 0){
        	return $query;
        }else{
        	return FALSE;
        }
	}

	public function insertOrderWoCathLab($dataWoCathLab, $dataJadwalOperasi, $tanggalOrderOperasi, $tanggalRencana, $dataOrderTindakan) {
		$this->db->trans_begin();
		$sukses = TRUE;
		//insert trans_wo_operasi
		$this->db->set('twopr_id', "NEXTVAL('sc_trans_wo_operasi')", FALSE);
		$this->db->set('twopr_tgl_order', "to_date('$tanggalOrderOperasi', 'dd-mm-yyyy hh24:MI:SS')", FALSE);
		$this->db->set('twopr_tgl_mulai_rencana', "to_date('$tanggalRencana', 'dd-mm-yyyy hh24:MI:SS')", FALSE);
		$this->db->set('twopr_insertdate', 'NOW()', FALSE);
		$this->db->insert('trans_wo_operasi', $dataWoCathLab);
		if ($this->db->affected_rows() < 1) {
			$sukses = FALSE;
		} else {
			$this->db->set('tjopr_id', "NEXTVAL('sc_trans_jadwal_operasi')", FALSE);
			$this->db->set('trans_wo_operasi_twopr_id', "CURRVAL('sc_trans_wo_operasi')", FALSE);
			$this->db->set('tjopr_tgl_daftar', "to_date('$tanggalOrderOperasi', 'dd-mm-yyyy hh24:MI:SS')", FALSE);
			$this->db->set('tjopr_tgl_rencana', "to_date('$tanggalRencana', 'dd-mm-yyyy hh24:MI:SS')", FALSE);
			$this->db->set('tjopr_lastupdate', 'NOW()', FALSE);
			$this->db->insert('trans_jadwal_operasi', $dataJadwalOperasi);
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			} else {
				$i = 0;
				$tmpDataOrderTindakan = $dataOrderTindakan;


				while ($i < count($dataOrderTindakan) && $sukses == TRUE) {
					unset($tmpDataOrderTindakan[$i]['DETAIL_PERANGKAT']);

					$this->db->set('ttopr_id', "NEXTVAL('sc_trans_tindakan_operasi')", FALSE);
					$this->db->set('trans_wo_operasi_twopr_id', "CURRVAL('sc_trans_wo_operasi')", FALSE);
					$this->db->set('ttopr_insertdate', 'NOW()', FALSE);
					$this->db->insert('trans_tindakan_operasi', $tmpDataOrderTindakan[$i]);

					if ($this->db->affected_rows() < 1) {
						$sukses = FALSE;
					} else {
						$j = 0;
						while ($j < count($dataOrderTindakan[$i]['DETAIL_PERANGKAT']) && $sukses == TRUE) {
							$this->db->set('tpopr_id', "NEXTVAL('sc_trans_perangkat_operasi')", FALSE);
							$this->db->set('trans_wo_operasi_twopr_id', "CURRVAL('sc_trans_wo_operasi')", FALSE);
							$this->db->set('trans_tind_opr_ttopr_id', "CURRVAL('sc_trans_tindakan_operasi')", FALSE);
							$this->db->set('tpopr_insertdate', 'NOW()', FALSE);
							$this->db->insert('trans_perangkat_operasi', $dataOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]);
							if ($this->db->affected_rows() < 1) {
								$sukses = FALSE;
							}
							$j++;
						}
					}
					$i++;
				}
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

	public function getDataCathLab($idKunjungan) {
		$query = $this->db->query("
            SELECT  DISTINCT TWO.TWOPR_ID ID
                    ,TO_CHAR(TWO.TWOPR_TGL_ORDER, 'DD-MM-YYYY HH24:MI') AS TGL_ORDER
                    ,TO_CHAR(TJO.TJOPR_TGL_MULAI, 'DD-MM-YYYY HH24:MI') AS TGL_MULAI
                    ,TO_CHAR(TJO.TJOPR_TGL_SELESAI, 'DD-MM-YYYY HH24:MI') AS TGL_SELESAI
                    ,TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'DD-MM-YYYY HH24:MI') AS TGL_RENCANA
                    ,CASE WHEN TWO.TWOPR_STATUS = '1' THEN 'Order' 
                            WHEN TWO.TWOPR_STATUS = '2' THEN 'Jadwal'
                            WHEN TWO.TWOPR_STATUS = '3' THEN 'Selesai'
                            END STATUS_WO
                    ,TWO.REF_ALASAN_RALS_KODE
                    ,RA.RALS_NAMA
                    ,TWO.TWOPR_USERUPDATE
                    ,TWO.TWOPR_USERINSERT AS USER_INSERT
                    ,(
                    	SELECT SUB_MU.MU_NAMALENGKAP 
                    	FROM MST_USER SUB_MU 
                    	WHERE SUB_MU.MU_USERID = TWO.TWOPR_USERINSERT
                     ) AS USERNAME_LENGKAP_INSERT
                    ,MU.MU_USERNAME
                    ,TWO.MST_RUANG_MSR_KODE as RUANG_KODE
                    ,MR.MSR_NAMA as RUANG_TEXT
                    ,TWO.MST_KAMAR_RAWAT_MKRWT_KODE as KAMAR_KODE
                    ,MK.MKRWT_NAMA as KAMAR_TEXT
                    ,TWO.REF_KELAS_RKLS_KODE as KELAS_KODE
                    ,RK.RKLS_NAMA as KELAS_TEXT
                    ,TWO.MST_UNIT_INSTALASI_MINS_KODE1 as UNIT_KODE
                    ,SUBSTR(TWO.MST_UNIT_INSTALASI_MINS_KODE, 1, 2) AS KODE_PELAYANAN
                    ,MUI.MINS_NAMA as UNIT_TEXT
                    ,TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,TWO.TWOPR_IS_BATAL as STATUS_BATAL
                    ,TWO.TWOPR_ISCITO as STATUS_CITO
                    ,CASE 
                            WHEN TWO.TWOPR_STATUS = '3'
                                    OR (
                                            TWO.TWOPR_STATUS = '2'
                                            AND TWO.TWOPR_IS_VERIF = '1'
                                            )
                                    THEN '1'
                            ELSE '0'
                            END TWOPR_STATUS
                    ,CASE 
                            WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '10'
                                    OR TSKP.REF_STATUS_KUNJ_KODE_BYR = '18'
                                    OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
                                    OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
                                    THEN '1'
                            ELSE '0'
                            END STATUS_LUNAS
            FROM TRANS_WO_OPERASI TWO
            LEFT JOIN TRANS_TINDAKAN_OPERASI TTO ON TTO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
            LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TWO.MST_RUANG_MSR_KODE
            LEFT JOIN MST_KAMAR_RAWAT MK ON MK.MKRWT_KODE = TWO.MST_KAMAR_RAWAT_MKRWT_KODE
            LEFT JOIN REF_KELAS RK ON RK.RKLS_KODE = TWO.REF_KELAS_RKLS_KODE
            LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TWO.MST_UNIT_INSTALASI_MINS_KODE1
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TWO.REF_ALASAN_RALS_KODE
            LEFT JOIN MST_USER MU ON MU.MU_USERID = TWO.TWOPR_USERUPDATE
            INNER JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
            INNER JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TWO.TWOPR_NOREG = TSKP.TSKPAS_NOREG
            WHERE TWO.TRANS_KUNJ_PASIEN_TKPAS_ID = '" . $idKunjungan . "'
                   AND TWOPR_JENIS_WO = '2'
            ORDER BY TWOPR_ID ASC        
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function updateOrderWoCathLab($idWoOperasi, $updateDataWoOperasi, $updateDataJadwalOperasi, $updateOrderTindakan, $deleteTeamDokter) {
		$this->db->trans_begin();
		$sukses = TRUE;
		$this->db->set('twopr_lastupdate', 'NOW()', FALSE);
		$this->db->where('twopr_id', $idWoOperasi);
		$this->db->update('trans_wo_operasi', $updateDataWoOperasi);
		if ($this->db->affected_rows() < 1) {
			$sukses = FALSE;
		} else {
			$tglRencana = $updateDataJadwalOperasi['TJOPR_TGL_RENCANA'];

			unset($updateDataJadwalOperasi['TJOPR_TGL_RENCANA']);

			$this->db->set('tjopr_tgl_rencana', "TO_DATE('$tglRencana', 'DD-MM-YYYY HH24:MI:SS')", FALSE);
			$this->db->set('tjopr_lastupdate', 'NOW()', FALSE);
			$this->db->where('trans_wo_operasi_twopr_id', $idWoOperasi);
			$this->db->update('trans_jadwal_operasi', $updateDataJadwalOperasi);
			if ($this->db->affected_rows() < 1) {
				$sukses = FALSE;
			} else {
				$i = 0;
				while ($i < count($updateOrderTindakan) && $sukses == TRUE) {
					$tmpUpdateOrderTindakan = $updateOrderTindakan;
					unset($tmpUpdateOrderTindakan[$i]['DETAIL_PERANGKAT']);

					$tindakanOprId = $updateOrderTindakan[$i]['TTOPR_ID'];
					if (!empty($tindakanOprId)) {
						$this->db->set('ttopr_lastupdate', 'NOW()', FALSE);
						$this->db->set('mst_produk_mpro_kode', $updateOrderTindakan[$i]['MST_PRODUK_MPRO_KODE']);
						$this->db->set('ttopr_is_cito', $updateOrderTindakan[$i]['TTOPR_IS_CITO']);
						$this->db->set('ttopr_status_batal', $updateOrderTindakan[$i]['TTOPR_STATUS_BATAL']);
						$this->db->set('ref_alasan_rals_kode', $updateOrderTindakan[$i]['REF_ALASAN_RALS_KODE']);
						$this->db->set('ttopr_ket_batal', $updateOrderTindakan[$i]['TTOPR_KET_BATAL']);
						$this->db->set('ttopr_userupdate', $updateOrderTindakan[$i]['TTOPR_USERUPDATE']);
						$this->db->set('ttopr_userbatal', $updateOrderTindakan[$i]['TTOPR_USERBATAL']);
						$this->db->set('ttopr_tindakan_operasi', $updateOrderTindakan[$i]['TTOPR_TINDAKAN_OPERASI']);
						$this->db->set('mst_order_opr_motopr_kode', $updateOrderTindakan[$i]['MST_ORDER_OPR_MOTOPR_KODE']);
						$this->db->set('ttopr_estimasi_waktu', $updateOrderTindakan[$i]['TTOPR_ESTIMASI_WAKTU']);
						$this->db->where('ttopr_id', $tindakanOprId);
						$this->db->update('trans_tindakan_operasi', $tmpUpdateOrderTindakan[$i]);

						if ($this->db->affected_rows() < 1) {
							$sukses = FALSE;
						} else {
							$j = 0;
							while ($j < count($updateOrderTindakan[$i]['DETAIL_PERANGKAT']) && $sukses == TRUE) {

								$tpoprId = $updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TPOPR_ID'];
								$kodePegawaiDokter = $updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['MST_PEG_MPG_KODE'];

								if (!empty($tpoprId)) {
									$this->db->set('tpopr_lastupdate', 'NOW()', FALSE);
									$this->db->set('mst_peg_mpg_kode', $kodePegawaiDokter);
									$this->db->set('tpopr_userupdate', $this->session->userdata('userid'));
									$this->db->where('tpopr_id', $tpoprId);
									$this->db->update('trans_perangkat_operasi');
									if ($this->db->affected_rows() < 1) {
										$sukses = FALSE;
									}
								} else {
									$this->db->set('tpopr_id', "NEXTVAL('sc_trans_perangkat_operasi')", FALSE);
									$this->db->set('trans_wo_operasi_twopr_id', $idWoOperasi);
									$this->db->set('trans_tind_opr_ttopr_id', $updateOrderTindakan[$i]['TTOPR_ID']);
									$this->db->set('tpopr_insertdate', 'NOW()', FALSE);
									$this->db->set('tpopr_jns_perangkat', '1');
									$this->db->set('ref_frm_tind_rftind_kode', '01');
									$this->db->set('mst_peg_mpg_kode', $kodePegawaiDokter);
									$this->db->set('tpopr_status_batal', '0');
									$this->db->set('tpopr_userinsert', $updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['USER_ID']);
									$this->db->insert('trans_perangkat_operasi');
									if ($this->db->affected_rows() < 1) {
										$sukses = FALSE;
									}
								}
								$j++;
							}
						}
					} else {

						unset($tmpUpdateOrderTindakan[$i]['TTOPR_ID']);

						$this->db->set('ttopr_id', "NEXTVAL('sc_trans_tindakan_operasi')", FALSE);
						$this->db->set('trans_wo_operasi_twopr_id', $idWoOperasi);
						$this->db->set('ttopr_insertdate', 'NOW()', FALSE);
						$this->db->set('ttopr_status_batal', '0');
						$this->db->set('ttopr_userinsert', $this->session->userdata('userid'));
						/* $this->db->set('ttopr_is_verif', '3');
						  $this->db->set('ttopr_is_wo', '1'); */
						$this->db->insert('trans_tindakan_operasi', $tmpUpdateOrderTindakan[$i]);

						if ($this->db->affected_rows() < 1) {
							$sukses = FALSE;
						} else {
							$j = 0;
							while ($j < count($updateOrderTindakan[$i]['DETAIL_PERANGKAT']) && $sukses == TRUE) {
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TTOPR_ID']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TPOPR_ID']);


								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['USER_ID']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['MST_PRODUK_MPRO_KODE']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TTOPR_IS_CITO']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TTOPR_STATUS_BATAL']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['REF_ALASAN_RALS_KODE']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TTOPR_KET_BATAL']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TTOPR_USERUPDATE']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TTOPR_USERBATAL']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TTOPR_TINDAKAN_OPERASI']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['MST_ORDER_OPR_MOTOPR_KODE']);
								unset($updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]['TTOPR_ESTIMASI_WAKTU']);

								//print_r($updateOrderTindakan[$i]['DETAIL_PERANGKAT']);
								$this->db->set('tpopr_id', "NEXTVAL('sc_trans_perangkat_operasi')", FALSE);
								$this->db->set('trans_wo_operasi_twopr_id', $idWoOperasi);
								$this->db->set('trans_tind_opr_ttopr_id', "CURRVAL('sc_trans_tindakan_operasi')", FALSE);
								$this->db->set('tpopr_insertdate', 'NOW()', FALSE);
								$this->db->set('tpopr_jns_perangkat', '1');
								$this->db->set('ref_frm_tind_rftind_kode', '01');

								$this->db->set('tpopr_status_batal', '0');
								$this->db->set('tpopr_userinsert', $this->session->userdata('userid'));

								$this->db->insert('trans_perangkat_operasi', $updateOrderTindakan[$i]['DETAIL_PERANGKAT'][$j]);
								if ($this->db->affected_rows() < 1) {
									$sukses = FALSE;
								}
								$j++;
							}
						}
					}
					$i++;
				}

				//part delete
				if (!empty($deleteTeamDokter)) {
					for ($i = 0; $i < count($deleteTeamDokter); $i++) {
						$this->db->where('tpopr_id', $deleteTeamDokter[$i]['TPOPR_ID']);
						$this->db->delete('TRANS_PERANGKAT_OPERASI');
						if ($this->db->affected_rows() < 1) {
							$sukses = FALSE;
						}
					}
				}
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

	public function loadDataOrderJadwalCathLab($param) {
		$where = "";
		if (isset($param['idWoOperasi'])) {
			$where .= " AND TWO.TWOPR_ID = '" . $param['idWoOperasi'] . "' ";
		}
		$query = $this->db->query("
            SELECT  TWO.TWOPR_NOREG
                    ,TWO.TWOPR_NOMR
                    ,TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
                    ,TWO.TRANS_RUANG_RAWAT_TRRWT_ID
                    ,TRR.MST_RUANG_MSR_KODE AS KODE_RUANG_ASAL
                    ,TWO.TWOPR_ID
                    ,TJO.TJOPR_ID
                    ,TO_CHAR(TJO.TJOPR_TGL_DAFTAR, 'DD-MM-YYYY') AS TANGGAL_DAFTAR
                    ,TO_CHAR(TJO.TJOPR_TGL_DAFTAR, 'HH24:MI:SS') AS JAM_DAFTAR
                    ,TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'DD-MM-YYYY') AS TANGGAL_RENCANA
                    ,TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'HH24:MI:SS') AS JAM_RENCANA
                    ,INITCAP(TJO.TJOPR_DIAGNOSA) TJOPR_DIAGNOSA
                    ,TJO.MST_ICD9CM_ICD9CM_KODE
                    ,MICD.ICD9CM_KETERANGAN
                    ,TWO.TWOPR_STATUS_ANESTESI
                    ,TWO.MST_RUANG_MSR_KODE AS KODE_RUANG_OPERASI
                    ,TWO.MST_KAMAR_RAWAT_MKRWT_KODE
                    ,TWO.REF_KELAS_RKLS_KODE
                    ,TRK.TREGKEL_ID
                    ,TSHR.TSHRWT_ID
                    ,REF_STATUS_KUNJ_KODE_BYR
                    ,REF_STATUS_KUNJ_KODE_RGN
                    ,REF_STATUS_KUNJ_KODE_PIUT
                    ,TWO.TWOPR_STATUS
                    ,TWO.TWOPR_IS_VERIF
                    ,TWOPR_IS_SETUJU_DKT_OPR
                    ,TWOPR_IS_SETUJU_DKT_ANES
                    ,TWOPR_IS_SETUJU_DKT_KEPRU
                    ,MST_MPG_PEG_MPG_KD_OPR
                    ,MST_MPG_PEG_MPG_KD_ANES
                    ,MST_MPG_PEG_MPG_KD_KEPRU
                    ,MST_USER_MU_ID
                    ,CASE 
                            WHEN TWO.TWOPR_STATUS = '3'
                                    OR (
                                            TWO.TWOPR_STATUS = '2'
                                            AND TWO.TWOPR_IS_VERIF = '1'
                                            )
                                    THEN '1'
                            ELSE '0'
                            END TWOPR_STATUS
                    ,CASE 
                            WHEN TSKP.REF_STATUS_KUNJ_KODE_BYR = '10'
                                    OR TSKP.REF_STATUS_KUNJ_KODE_BYR = '18'
                                    OR TSKP.REF_STATUS_KUNJ_KODE_RGN = '12'
                                    OR TSKP.REF_STATUS_KUNJ_KODE_PIUT = '14'
                                    THEN '1'
                            ELSE '0'
                            END STATUS_LUNAS                            
            FROM TRANS_WO_OPERASI TWO
            INNER JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
            INNER JOIN TRANS_RUANG_RAWAT TRR ON TRR.TRRWT_ID = TWO.TRANS_RUANG_RAWAT_TRRWT_ID
            LEFT JOIN MST_ICD9CM MICD ON MICD.ICD9CM_KODE = TJO.MST_ICD9CM_ICD9CM_KODE
            LEFT JOIN TRANS_REGISTRASI_KELUAR TRK ON TRK.TRANS_KUNJ_PASIEN_TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN TRANS_STOP_HARI_RAWAT TSHR ON TSHR.TRANS_KUNJ_PASIEN_TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID
            LEFT JOIN TRANS_STATUS_KUNJ_PASIEN TSKP ON TSKP.TSKPAS_NOREG = TWO.TWOPR_NOREG
            WHERE COALESCE(TWO.TWOPR_IS_BATAL, '0') = 0
                     and TWOPR_JENIS_WO = '2'
                     " . $where . "
        ");
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return FALSE;
		}
	}

	/**
	 * fungsi load data tindakan order operasi dengan perangkat operasi
	 */
	public function dataOrderTindakanWoCathLab($idWoOperasi) {
		$query = $this->db->query("
           SELECT   TPO.TPOPR_ID as ID
                    ,TTO.TTOPR_ID as ID_TRANS_TINDAKAN_CATHLAB
                    ,TPO.TPOPR_ID as ID_TRANS_PERANGKAT_CATHLAB
                    ,(CASE
                          WHEN LAG(TTO.TTOPR_ID,1, NULL) OVER (ORDER BY TTO.TTOPR_ID ASC, TPOPR_ID ASC) = TTO.TTOPR_ID
                          THEN ''
                          ELSE
                              TO_CHAR(TTO.TTOPR_TINDAKAN_OPERASI)
                     END) as NAMA_TINDAKAN
                    ,TTO.MST_PRODUK_MPRO_KODE as TINDAKAN_CATHLAB_KODE
                    ,(CASE
                          WHEN LAG(TTO.TTOPR_ID,1, NULL) OVER (ORDER BY TTO.TTOPR_ID ASC, TPOPR_ID ASC) = TTO.TTOPR_ID
                          THEN ''
                          ELSE
                              TO_CHAR(MP.MPRO_NAMA)
                     END) as TINDAKAN_CATHLAB_TEXT
                    ,CASE 
                            WHEN TTO.TTOPR_IS_CITO = '1' THEN 'true'
                            ELSE
                                'false'
                     END STATUS_CITO
                    ,TPO.MST_PEG_MPG_KODE as TIM_DOKTER_KODE
                    ,INITCAP(replace(MPG.MPG_NAMA, '''', ' ')) || ' ' || MPG.MPG_GELAR_DEPAN || TRIM(' ' || MPG_GELAR_BELAKANG) as TIM_DOKTER_TEXT
                    ,CASE
                            WHEN TTO.TTOPR_STATUS_BATAL = '1' THEN 'true'
                            ELSE
                                'false'
                     END STATUS_BATAL
                    ,TTO.REF_ALASAN_RALS_KODE as ALASAN_BATAL_KODE
                    ,(CASE
                          WHEN LAG(TTO.TTOPR_ID,1, NULL) OVER (ORDER BY TTO.TTOPR_ID ASC, TPOPR_ID ASC) = TTO.TTOPR_ID
                          THEN ''
                          ELSE 
                              RA.RALS_NAMA
                     END) as ALASAN_BATAL_TEXT
                    ,(CASE
                          WHEN LAG(TTO.TTOPR_ID,1, NULL) OVER (ORDER BY TTO.TTOPR_ID ASC, TPOPR_ID ASC) = TTO.TTOPR_ID
                          THEN ''
                          ELSE
                              TTO.TTOPR_KET_BATAL
                     END) as KETERANGAN_BATAL
                    ,MPG.MPG_GELAR_DEPAN 
                    ,MPG.MPG_GELAR_BELAKANG
                    ,CASE 
                            WHEN TTO.TTOPR_STATUS_BATAL = '1'
                                    THEN TTO.TTOPR_USERBATAL
                            WHEN (
                                            TTO.TTOPR_STATUS_BATAL = '0'
                                            OR TTO.TTOPR_STATUS_BATAL IS NULL
                                            )
                                    AND TTO.TTOPR_USERUPDATE IS NULL
                                    THEN TTO.TTOPR_USERINSERT
                            WHEN (
                                            TTO.TTOPR_STATUS_BATAL = '0'
                                            OR TTO.TTOPR_STATUS_BATAL IS NULL
                                            )
                                    AND TTO.TTOPR_USERUPDATE IS NOT NULL
                                    THEN TTO.TTOPR_USERUPDATE
                            END USER_ID
                    ,TTO.MST_ORDER_OPR_MOTOPR_KODE as STANDAR_DURASI_KODE
                    ,(CASE
                          WHEN LAG(TTO.TTOPR_ID,1, NULL) OVER (ORDER BY TTO.TTOPR_ID ASC, TPOPR_ID ASC) = TTO.TTOPR_ID
                          THEN ''
                          ELSE
                              TO_CHAR(TTO.TTOPR_ESTIMASI_WAKTU)
                     END) as STANDAR_DURASI_TEXT
                    ,(CASE
                          WHEN LAG(TTO.TTOPR_ID,1, NULL) OVER (ORDER BY TTO.TTOPR_ID ASC, TPOPR_ID ASC) = TTO.TTOPR_ID
                          THEN '0'
                          ELSE
                               '1'
                     END) as IS_PARENT
                    ,(CASE
                          WHEN LAG(TTO.TTOPR_ID,1, NULL) OVER (ORDER BY TTO.TTOPR_ID ASC, TPOPR_ID ASC) = TTO.TTOPR_ID
                          THEN TO_CHAR(TTO.TTOPR_ID)
                          ELSE ''
                     END) as MY_PARENT_ID
                    ,(CASE
                          WHEN LAG(TTO.TTOPR_ID,1, NULL) OVER (ORDER BY TTO.TTOPR_ID ASC, TPOPR_ID ASC) = TTO.TTOPR_ID
                          THEN ''
                          ELSE TO_CHAR(TTO.TTOPR_ID)
                     END) as PARENT_ID
                    ,CASE 
                            WHEN TWO.TWOPR_STATUS = '3'
                                    THEN '1'
                            ELSE '0'
                            END STATUS_SELESAI
            FROM TRANS_PERANGKAT_OPERASI TPO
            INNER JOIN TRANS_TINDAKAN_OPERASI TTO ON TTO.TTOPR_ID = TPO.TRANS_TIND_OPR_TTOPR_ID
			INNER JOIN TRANS_WO_OPERASI TWO ON TWO.TWOPR_ID = TTO.TRANS_WO_OPERASI_TWOPR_ID
            LEFT JOIN MST_PRODUK MP ON MP.MPRO_KODE = TTO.MST_PRODUK_MPRO_KODE
            LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPO.MST_PEG_MPG_KODE
            LEFT JOIN REF_ALASAN RA ON RA.RALS_KODE = TTO.REF_ALASAN_RALS_KODE
            LEFT JOIN MAP_FORMASI_DKT MFD ON MPG.MPG_KODE = MFD.MST_PEGAWAI_MPG_KODE AND MFD.REF_FORMASI_TIND_RFTIND_KODE = '01'
            WHERE TTO.TTOPR_TPPAS_ID IS NULL
                    AND TPO.TPOPR_JNS_PERANGKAT = '1'
                    AND (
                            TPO.TPOPR_STATUS_BATAL IS NULL
                            OR TPO.TPOPR_STATUS_BATAL = '0'
                            )
                    AND TTO.TRANS_WO_OPERASI_TWOPR_ID = '" . $idWoOperasi . "'
            ORDER BY TTO.TTOPR_ID ASC
                    ,TPOPR_ID ASC
        ");
		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	/**
	 * update is_cancelled state TRANS_WO_OPERASI & TRANS_TINDAKAN_OPERASI 
	 *
	 * This function used to update IS_BATAL IN TRANS_WO_OPERASI & TRANS_TINDAKAN_OPERASI 
	 * 
	 * @access     public
	 * @param      array: idWo, ralsKode, keteranganBatal
	 * @return     query state
	 */
	public function batalWoCathLab($params = array('idWo' => '', 'ralsKode' => '', 'keteranganBatal' => '')) {

		$userId = $this->session->userdata('userid');
		$idWo = $params['idWo'];
		$ralsKode = $params['ralsKode'];
		$keteranganBatal = $params['keteranganBatal'];

		$this->db->trans_begin();
		$is_sukses = TRUE;
		$this->db->set('twopr_bataldate', "NOW()", FALSE);
		$this->db->set('twopr_is_batal', "1");
		$this->db->set('ref_alasan_rals_kode', $ralsKode);
		$this->db->set('twopr_ket_batal', $keteranganBatal);
		$this->db->set('twopr_userbatal', $userId);
		$this->db->where('twopr_id', $idWo);
		$this->db->update('trans_wo_operasi');
		if ($this->db->affected_rows() > 0) {
			$this->db->set('ttopr_bataldate', "NOW()", FALSE);
			$this->db->set('ttopr_status_batal', "1");
			$this->db->set('ref_alasan_rals_kode', $ralsKode);
			$this->db->set('ttopr_ket_batal', $keteranganBatal);
			$this->db->set('ttopr_userbatal', $userId);
			$this->db->where('trans_wo_operasi_twopr_id', $idWo);
			$this->db->update('trans_tindakan_operasi');
			if ($this->db->affected_rows() < 1) {
				$is_sukses = FALSE;
			}
		} else {
			$is_sukses = FALSE;
		}
		if ($this->db->trans_status() === TRUE && $is_sukses == TRUE) {
			$this->db->trans_commit();
			return TRUE;
		} else {
			$this->db->trans_rollback();
			return FALSE;
		}
	}

	public function getNamaTindakanCathLab($key) {
		$query = $this->db->query("
               SELECT MPRO_KODE, MPRO_NAMA 
                    ,MOTOPR_NAMA
                    ,MOTOPR_KETERANGAN
                    ,MOTOPR_ESTIMASI_WAKTU
                FROM MST_PRODUK MPRO
                INNER JOIN MST_ORDER_TIND_OPERASI MOTO ON MPRO.MPRO_KODE = MOTO.MST_PRODUK_MPRO_KODE
                WHERE 
                     REF_KATEGORI_PLY_RKPL_KODE = 1
                     AND MPRO_TIPE_TIND IN ('1', '4', '7')
                     AND MPRO_ISAKTIF = '1'
                     AND MOTOPR_ISAKTIF = '1'
                     AND (LOWER(MPRO_NAMA) LIKE LOWER('%" . $key . "%') OR LOWER(MPRO_KODE) LIKE LOWER('%" . $key . "%'))
                     ORDER BY MPRO_NAMA
              ");
		return $query;
	}

	/*
	 * accepted keys: 
	 * kodeKamar
	 * tanggal
	 * tipeVerif: 0 order | 1 terjadwal (sudah diverifikasi)
	 */

	public function getInfoEstimasiSisaWaktuKamarCathLab($params) {
		$kodeKamar = $params['kodeKamar'];
		$tanggalRencanaCathLab = $params['tanggal'];

		$criteriaTWO = array();
		if (!empty($params['notInIdWoCathLab'])) {
			$idWoCathLab = $params['notInIdWoCathLab'];
			$criteriaTWO[] = "TWOPR_ID NOT IN('$idWoCathLab')";
		}

		$whereTWO = "";
		if (!empty($criteriaTWO)) {
			$whereTWO = "WHERE " . implode(' AND ', $criteriaTWO);
		}

		/* TWOPR_IS_VERIF -> 1=OK, 2=BATAL, 3= BELUM DIPROSES */
		/* TWOPR_STATUS -> 1=BELUM, 2=JADWAL, 3= SELESAI */
		if (!empty($params['tipeVerif']) && $params['tipeVerif'] == 1) {
			$andWhere = "AND (
                                (
                                        TWOPR_IS_VERIF = '1'
                                        AND TWOPR_STATUS = '2'
                                )

                            )
                        ";
		} else {
			$andWhere = "AND (
                                TWOPR_IS_VERIF IN ('1','3')
                                AND TWOPR_STATUS != '3'
                            )
                        ";
		}

		$query = $this->db->query("
                     SELECT (
                        /* DURASI WAKTU YG TERSEDIA KAMAR*/
                         SELECT 
                             (TO_DATE(TO_CHAR(MJKO.MJKOPR_JAM_MULAI, 'DD-MM-YYYY') || TO_CHAR(MJKO.MJKOPR_JAM_AKHIR, 'HH24:MI:SS'), 'DD-MM-YYYYHH24:MI:SS') - MJKO.MJKOPR_JAM_MULAI)*24*60 SELISIH_MENIT
                         FROM MST_KAMAR_RAWAT MKR
                         LEFT JOIN MST_JADWAL_KAMAR_OPR MJKO ON MKR.MKRWT_KODE = MJKO.MST_KMR_RWT_MKRWT_KODE
                         WHERE MKR.MKRWT_KODE = '$kodeKamar'
                               AND TO_DATE('$tanggalRencanaCathLab', 'DD-MM-YYYY') BETWEEN DATE_TRUNC('day', MJKO.MJKOPR_TGL_AWAL) AND DATE_TRUNC('day', MJKO.MJKOPR_TGL_AKHIR)
                         )
                         -
                         
                         /* WAKTU YG TELAH DIPESAN HARI INI ATAU SESUAI PARAMETER TANGGAL RENCANA */
                         COALESCE((
                                SELECT SUM(ESTIMASI_WAKTU)
                                FROM(
                                            SELECT SUM(COALESCE(TTO.TTOPR_ESTIMASI_WAKTU, 0)) ESTIMASI_WAKTU
                                            FROM (
						SELECT * 
						FROM TRANS_WO_OPERASI
						$whereTWO
					    ) TWO
                                            LEFT JOIN TRANS_JADWAL_OPERASI TJO ON TWO.TWOPR_ID = TJO.TRANS_WO_OPERASI_TWOPR_ID
                                            LEFT JOIN TRANS_TINDAKAN_OPERASI TTO ON TWO.TWOPR_ID = TTO.TRANS_WO_OPERASI_TWOPR_ID
                                            WHERE DATE_TRUNC('day', TJO.TJOPR_TGL_RENCANA) = TO_DATE('$tanggalRencanaCathLab', 'DD-MM-YYYY')
                                                  AND TJO.MST_KMR_RWT_MKRWT_KODE = '$kodeKamar'
                                                  AND TWO.TWOPR_JENIS_WO = '2'
                                                  AND TWO.TWOPR_IS_BATAL != '1'
                                                  AND TTO.TTOPR_STATUS_BATAL != '1'
                                                  $andWhere
                                            GROUP BY TWOPR_ID
                                )
                         ), 0)
			     
                         SISA_DURASI
              ");
		//echo $this->db->last_query();
		return $query->row()->SISA_DURASI;
	}

	public function saveWoLabuDarah($data) {

		$response = array(
			'status' => FALSE,
			'msg' => "Parameter yang dikirimkan tidak valid!",
			'id' => array()
		);

		$id = array();
		if (!empty($data['input_wo_labu_darah_tgl_wo'])) {
			$this->db->trans_begin();
			if ($data['isRencana'] === TRUE) {
				$lastKey = 1;
			} else {
				$lastArray = array_slice($data['input_wo_labu_darah_tgl_wo'], -1, 1, TRUE);
				$lastKey = key($lastArray);
			}
			

			$groupWoLabu = '';
			$tmpRow = NULL;
			for ($i = 1; $i <= $lastKey; $i++) {
				if (!empty($data['input_wo_labu_darah_jenis_darah'][$i])) {


					foreach ($data['input_wo_labu_darah_jenis_darah'][$i] as $jdkey => $jdval) {
						if ($data['kunjId'] == $this->getIdKunjLabuDarah($data['input_wo_labu_darah_id'][$i][$jdkey]) OR empty($this->getIdKunjLabuDarah($data['input_wo_labu_darah_id'][$i][$jdkey]))) {
							if(empty($data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey])) {
								$response['msg'] = "Jumlah permintaan komponen darah tidak boleh berisi nol atau kosong.<br>Mohon lengkapi isian jumlah untuk melanjutkan proses simpan.";

								return $response;
							}

							$this->db->set('trans_kunj_pasien_tkpas_id', $data['kunjId']);
							$this->db->set('tlabudrh_noreg', $data['noreg']);
							$this->db->set('tlabudrh_nomr', $data['norm']);
							$this->db->set('mst_unit_instalasi_mins_kode', $data['instalasi']);

							$this->db->set('trans_ruang_rawat_trrwt_id', $data['input_wo_labu_darah_trans_ruang_rawat_id'][$i][0]);

							$this->db->set('ref_goldar_rgd_kode', $data['input_wo_labu_darah_goldar'][$i][0]);
							$this->db->set('tlabudrh_rhesus', $data['input_wo_labu_darah_rhesus'][$i][0]);
							$this->db->set('ref_goldar_rgd_kode_konf', $data['input_wo_labu_darah_goldar_uptd'][$i][0]);
							$this->db->set('tlabudrh_rhesus_konf', $data['input_wo_labu_darah_rhesus_uptd'][$i][0]);

							// is residen?
							if (!empty($data['input_wo_labu_darah_is_residen'][$i][0])) {
								// jika kode pegawai residen ada
								if (!empty($data['input_wo_labu_darah_dokter'][$i][0])) {
									$this->db->set('mst_peg_res_mpres_kode', $data['input_wo_labu_darah_dokter'][$i][0]);
									$this->db->set('tlabudrh_nama_peminta', "");
								} else {
									// jika kode pegawai residen tidak ada, simpan teks input manual dari user
									$this->db->set('mst_peg_res_mpres_kode', "");
									$this->db->set('tlabudrh_nama_peminta', $data['input_wo_labu_darah_nama_residen_manual'][$i][0]);
								}
								// set MST_PEGAWAI_MPG_KODE -> NULL
								$this->db->set('mst_pegawai_mpg_kode', "");
							} else {
								// bukan dokter residen
								$this->db->set('mst_pegawai_mpg_kode', $data['input_wo_labu_darah_dokter'][$i][0]);
								$this->db->set('mst_peg_res_mpres_kode', "");
								$this->db->set('tlabudrh_nama_peminta', "");
							}

							// is cito?
							if (!empty($data['input_wo_labu_darah_is_cito'][$i][0])) {
								$statusCito = $data['input_wo_labu_darah_is_cito'][$i][0];
								$this->db->set('tlabudrh_is_cito', $statusCito);
							} else { // tidak cito
								$this->db->set('tlabudrh_is_cito', '');
							}
							// pemeriksaan
							$this->db->set('tlabudrh_jenis_pemeriksaan_drh', $data['input_wo_labu_darah_pemeriksaan'][$i][0]);

							$this->db->set('ref_jenis_darah_rjdrh_kode', $data['input_wo_labu_darah_jenis_darah'][$i][$jdkey]);
							$this->db->set('ref_jns_indik_transf_rjit_kode', $data['input_wo_labu_darah_jenis_indikasi_transfusi'][$i][$jdkey]);

							$isWash = '0';
							// if (!empty($data['input_wo_labu_darah_is_wash'][$i][$jdkey])) {
							// 	$isWash = 1;
							// }
							$this->db->set('tlabudrh_is_wash', $isWash);

							$this->db->set('tlabudrh_jumlah_permintaan', $data['input_wo_labu_darah_jumlah_permintaan'][$i][$jdkey]);
							$this->db->set('tlabudrh_jns_satuan_kantong', $data['input_wo_labu_darah_satuan'][$i][$jdkey]);
							$this->db->set('tlabudrh_volume_kantong', $data['input_wo_labu_darah_volume'][$i][$jdkey]);
							$this->db->set('tlabudrh_keterangan', $data['input_wo_labu_darah_keterangan_permintaan'][$i][0]);
							$this->db->set('tlabudrh_keterangan_uptd', $data['input_wo_labu_darah_keterangan_uptd'][$i][0]);
							// $this->db->set('tlabudrh_ket_diag', $data['input_wo_labu_darah_keterangan_diagnosa'][$i][0]);
							$isBatal = !empty($data['input_wo_labu_darah_status_batal'][$i][0]) ? $data['input_wo_labu_darah_status_batal'][$i][0] : '0';
							$this->db->set('tlabudrh_isbatal', $isBatal);

							if ($isBatal == '1') {
								$kodeAlasanBatal = $data['input_wo_labu_darah_alasan_batal'][$i][0];
								$keteranganBatal = $data['input_wo_labu_darah_keterangan_batal'][$i][0];
								$batalDate = "NOW()";
								$userBatal = $this->session->userdata('userid');
							} else {
								$kodeAlasanBatal = '';
								$keteranganBatal = '';
								$batalDate = "NULL";
								$userBatal = '';
							}
							$this->db->set('ref_alasan_rals_kode', $kodeAlasanBatal);
							$this->db->set('tlabudrh_ket_batal', $keteranganBatal);
							$this->db->set('tlabudrh_bataldate', $batalDate, FALSE);
							$this->db->set('tlabudrh_userbatal', $userBatal);

							$this->db->set('tlabudrh_tgl_req', "TO_DATE('" . $data['input_wo_labu_darah_tgl_wo'][$i][0] . " " . $data['input_wo_labu_darah_jam_wo'][$i][0] . "','DD-MM-YYYY HH24:MI')", FALSE);
							
							if (!empty($data['input_wo_labu_darah_tgl_pakai'][$i][$jdkey]) && !empty($data['input_wo_labu_darah_jam_pakai'][$i][$jdkey])) {
								$this->db->set('tlabudrh_tgl_pakai', "TO_DATE('" . $data['input_wo_labu_darah_tgl_pakai'][$i][$jdkey] . " " . $data['input_wo_labu_darah_jam_pakai'][$i][$jdkey] . "','DD-MM-YYYY HH24:MI')", FALSE);
							}

							if ($tmpRow != $i) {
								$tmpRow = $i;
								$groupWoLabu = $data['input_wo_labu_darah_no_wo_labu'][$i][$jdkey];
							}

							// generate TLABUDRH_NO_WO (grouping)
							if (empty($groupWoLabu)) {
								$groupWoLabu = $this->db->query('SELECT F_GET_NO_WO_LABU() AS "noWo"')->row()->noWo;
							}

							// generate TLABUDARAH_NO (No. Permintaan), jika isi(dari uptd), jika kosong(dari irna) diisi sama dengan no wo
							if($data['input_wo_labu_darah_no_permintaan'][$i][0]) {
								$this->db->set('tlabudrh_no', $data['input_wo_labu_darah_no_permintaan'][$i][0]);
							} else {
								$this->db->set('tlabudrh_no', $groupWoLabu);
							}

							$this->db->set('tlabudrh_lastupdate', 'NOW()', FALSE);
							$this->db->set('tlabudrh_userupdate', $this->session->userdata('userid'));

							if (!empty($data['input_wo_labu_darah_id'][$i][$jdkey])) {
								$id[$i] = $data['input_wo_labu_darah_id'][$i][$jdkey];
								$this->db->where('tlabudrh_id', $data['input_wo_labu_darah_id'][$i][$jdkey]);
								$this->db->where('tlabudrh_status_verif', '0');
								$this->db->where("COALESCE(TLABUDRH_ISBATAL, '0') = '0'");
								$this->db->update('trans_labu_darah');
							} else {
								$this->db->set('tlabudrh_status_verif', 0);
								$this->db->set('tlabudrh_is_komponen', 1);
								$id[$i] = $this->ora_get_sequence('SC_TRANS_LABU_DARAH');
								$this->db->set('tlabudrh_no_wo', $groupWoLabu);
								$this->db->set('tlabudrh_insertdate', 'NOW()', FALSE);
								$this->db->set('tlabudrh_userinsert', $this->session->userdata('userid'));
								$this->db->set('tlabudrh_id', $id[$i]);
								$this->db->set('trans_emr_rencana_tind_tert_id', $data['idRencana']);
								$this->db->insert('trans_labu_darah');
							}

							// update catatan & catatan UPTD, tanpa cek status verif
							if (!empty($data['input_wo_labu_darah_id'][$i][$jdkey])) {
								$this->db->set('tlabudrh_keterangan', $data['input_wo_labu_darah_keterangan_permintaan'][$i][0]);
								$this->db->set('tlabudrh_keterangan_uptd', $data['input_wo_labu_darah_keterangan_uptd'][$i][0]);
								$id[$i] = $data['input_wo_labu_darah_id'][$i][$jdkey];
								$this->db->where('tlabudrh_id', $data['input_wo_labu_darah_id'][$i][$jdkey]);
								$this->db->update('trans_labu_darah');
							}

							// update mst_pasien, mantis 5642
							if ($data['input_wo_labu_darah_goldar_uptd'][$i][0] AND $data['input_wo_labu_darah_goldar_uptd'][$i][0] != '') {
								$this->db->set('ref_goldar_rgd_kode', $data['input_wo_labu_darah_goldar_uptd'][$i][0]);
								$this->db->set('mpas_rhesus', $data['input_wo_labu_darah_rhesus_uptd'][$i][0]);
								$this->db->where('mpas_norm', $data['norm']);
								$this->db->update('mst_pasien');
							}
						}
					}
				}
			}

			// delete section
			if (!empty($data['delLabuDarahId'])) {
				foreach ($data['delLabuDarahId'] as $val) {
					$this->db->set('tlabudrh_isbatal', '1');
					$this->db->set('tlabudrh_bataldate', 'NOW()', FALSE);
					$this->db->set('tlabudrh_userbatal', $this->session->userdata('userid'));
					$this->db->where('tlabudrh_id', $val);
					$this->db->update('trans_labu_darah');
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$response['msg'] = "Terjadi kesalahan saat menyimpan data. Data belum disimpan.";

			} else {
				$this->db->trans_commit();
				$response['msg'] = "Data berhasil disimpan.";
				$response['status'] = TRUE;
			}
		}
		$response['id'] = $id;

		return $response;
	}

	public function getJenisPelayanan($idKunj) {
		$query = $this->db->query("
			SELECT TKPAS.REF_JENIS_PELAYANAN_RJPLY_KODE JENIS_PELAYANAN
			FROM TRANS_KUNJ_PASIEN TKPAS
			WHERE TKPAS.TKPAS_ID = $idKunj
		");
		$result = $query->row_array();
		return $result['JENIS_PELAYANAN'];
	}

	public function getCaraBayarJaminan($idKunj) {
		$query = $this->db->query("
			SELECT TCBYR.REF_CR_BYR_RCB_KODE CARA_BAYAR_JAMINAN
			FROM TRANS_CARA_BAYAR TCBYR
			JOIN MAP_CARA_BAYAR_INACBG MCBINA ON MCBINA.REF_CR_BYR_RCB_KODE = TCBYR.REF_CR_BYR_RCB_KODE AND MCBINA.MCBINA_ISAKTIF = '1'
			WHERE TCBYR.TRANS_KUNJ_PASIEN_TKPAS_ID = $idKunj
		");
		$result = $query->row_array();
		return $result['CARA_BAYAR_JAMINAN'];
	}

	public function getIdKunjLabuDarah($idLabuDarah) {
		if ($idLabuDarah) {
			$query = $this->db->query("
				SELECT
					TLABUDRH.TLABUDRH_ID,
					TLABUDRH.TRANS_KUNJ_PASIEN_TKPAS_ID TKPAS_ID
				FROM TRANS_LABU_DARAH TLABUDRH
				WHERE TLABUDRH.TLABUDRH_ID = $idLabuDarah
			");
			$result = $query->row_array();
			return $result['TKPAS_ID'];
		}
	}

	public function saveSampleWoLabuDarah($data) {
		$id = array();
		if (!empty($data)) {
			$this->db->trans_begin();
			$lastArray = array_slice($data['input_sample_wo_labu_darah_tgl_wo'], -1, 1, TRUE);
			$lastKey = key($lastArray);

			for ($i = 0; $i <= $lastKey; $i++) {
				if (!empty($data['input_sample_wo_labu_darah_tgl_wo'][$i])) {
					$this->db->set('trans_labu_drh_tlabudrh_id', $data['idTransLabuDarahSample']);
					$this->db->set('tspld_tgl_ambil', "TO_DATE('" . $data['input_sample_wo_labu_darah_tgl_wo'][$i] . " " . $data['input_sample_wo_labu_darah_jam_wo'][$i] . "','DD-MM-YYYY HH24:MI')", FALSE);
					$this->db->set('tspld_status_verif', 0);

					if (!empty($data['input_sample_wo_labu_darah_id_sample'][$i])) {
						$id[$i] = $data['input_sample_wo_labu_darah_id_sample'][$i];
						$this->db->set('tspld_lastupdate', 'NOW()', FALSE);
						$this->db->set('tspld_userupdate', $this->session->userdata('userid'));
						$this->db->where('tspld_id', $data['input_sample_wo_labu_darah_id_sample'][$i]);
						$this->db->update('trans_sample_pasien_labu_darah');
					} else {
						$res = $this->db->query("SELECT (COUNT(*)+1) AS MAX_SAMPLE FROM TRANS_SAMPLE_PASIEN_LABU_DARAH WHERE TSPLD_NO_SAMPLE LIKE '" . date('ymd') . "%'")->row();
						$last_sample = $res->MAX_SAMPLE;
						$no_sample = date('ymd') . str_pad($last_sample, 4, '0', STR_PAD_LEFT);

						$id[$i] = $this->ora_get_sequence('SC_TRANS_SAMPLE_LABU_DARAH');
						$this->db->set('tspld_no_sample', $no_sample);

						$this->db->set('tspld_lastupdate', 'NOW()', FALSE);
						$this->db->set('tspld_userupdate', $this->session->userdata('userid'));
						$this->db->set('tspld_insertdate', 'NOW()', FALSE);
						$this->db->set('tspld_userinsert', $this->session->userdata('userid'));
						$this->db->set('tspld_id', $id[$i]);
						$this->db->insert('trans_sample_pasien_labu_darah');
					}
				}
			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
			} else {
				$this->db->trans_commit();
			}
		}
		return $id;
	}

	public function getDataCetakRequestKomponenDarah($idLabuDarah = '') {
		$sql = "SELECT
					TLD.TLABUDRH_ID,
					TRIM(MPG.MPG_GELAR_DEPAN||' '||MPG.MPG_NAMA||' '||MPG.MPG_GELAR_BELAKANG) AS DOKTER,
					TKP.TKPAS_NOMR,
					MP.MPAS_NAMA,
					MP.MPAS_ALAMAT,
					RKL.RKL_NAMA,
					RKC.RKC_NAMA,
					RKO.RKO_NAMA,
					TO_CHAR(TLD.TLABUDRH_TGL_REQ,'DD-MM-YYYY HH24:MI') AS TGL_REQ,
					TO_CHAR(MP.MPAS_TGL_LHR,'DD-MM-YYYY') AS TGL_LAHIR,
					TO_CHAR(MP.MPAS_TGL_LHR,'YYYY-MM-DD') AS TGL_LAHIR_REVERSE,
					(SELECT MSR_NAMA FROM MST_RUANG WHERE MSR_KODE = (SELECT MST_RUANG_MSR_KODE FROM TRANS_RUANG_RAWAT WHERE TRRWT_ID = TLD.TRANS_RUANG_RAWAT_TRRWT_ID)) AS RUANG,
					(SELECT MST_ICD10CD_MICD10_KD FROM TRANS_MR_DIAGNOSA WHERE TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID AND REF_JNS_DGNS_RJDG_KD = '01') AS KODE_DIAGNOSA_MASUK,
					(SELECT MST_ICD10CD_MICD10_KD FROM TRANS_MR_DIAGNOSA WHERE TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID AND REF_JNS_DGNS_RJDG_KD = '02') AS KODE_DIAGNOSA_UTAMA,
					(SELECT MICD10_PENYAKIT FROM MST_ICD10CODE WHERE MICD10_KODE = (SELECT MST_ICD10CD_MICD10_KD FROM TRANS_MR_DIAGNOSA WHERE TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID AND REF_JNS_DGNS_RJDG_KD = '01')) AS DIAGNOSA_MASUK,
					(SELECT MICD10_PENYAKIT FROM MST_ICD10CODE WHERE MICD10_KODE = (SELECT MST_ICD10CD_MICD10_KD FROM TRANS_MR_DIAGNOSA WHERE TR_KUNJ_PAS_TKPAS_ID = TKP.TKPAS_ID AND REF_JNS_DGNS_RJDG_KD = '02')) AS DIAGNOSA_UTAMA,
					RGD.RGD_NAMA ||
					CASE WHEN RGD.RGD_NAMA IS NOT NULL THEN
						CASE WHEN TLD.TLABUDRH_RHESUS_KONF = '1' THEN '+'
							WHEN TLD.TLABUDRH_RHESUS_KONF = '2' THEN '-'
							END
						END GOLDAR_RHESUS
				FROM TRANS_LABU_DARAH TLD
				LEFT JOIN TRANS_KUNJ_PASIEN TKP ON TKP.TKPAS_ID = TLD.TRANS_KUNJ_PASIEN_TKPAS_ID
				LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TLD.MST_PEGAWAI_MPG_KODE
				LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TKP.TKPAS_NOMR
				LEFT JOIN REF_KELURAHAN RKL ON RKL.RKL_KODE = MP.REF_KELURAHAN_RKL_KODE
				LEFT JOIN REF_KECAMATAN RKC ON RKC.RKC_KODE = MP.REF_KECAMATAN_RKC_KODE
				LEFT JOIN REF_KOTAKAB RKO ON RKO.RKO_KODE = MP.REF_KOTAKAB_RKO_KODE
				LEFT JOIN REF_GOLDAR RGD ON RGD.RGD_KODE = TLD.REF_GOLDAR_RGD_KODE_KONF
				WHERE TLD.TLABUDRH_ID = $idLabuDarah";
		$res = $this->db->query($sql)->row();
		return $res;
	}

	public function dbGetDataDistribusiWOLabuDarah($params = array()) {
		$no_wo_labu_darah = '';
		if (!empty($params['no_wo_labu_darah'])) {
			$no_wo_labu_darah = $params['no_wo_labu_darah'];
		}

		$query = $this->db->query("
			SELECT
				TABEL_LAMA.*,
				to_char(TABEL_LAMA.TGL_EXP, 'DD-MM-YYYY HH24:MI:SS') AS TGL_KADALUARSA,
				CASE 
					WHEN TABEL_LAMA.KODE_JENIS_DARAH NOT IN ('2', 'F', 'C', '5', '6')
						THEN CASE 
								WHEN TABEL_LAMA.TGL_EXP < NOW()
									THEN 'Sudah'
								WHEN TABEL_LAMA.TGL_EXP - 24 / 24 < NOW()
									THEN 'Hampir'
								ELSE 'Lama'
								END
					ELSE 
							 CASE 
								WHEN TABEL_LAMA.TGL_EXP < NOW()
									THEN 'Sudah'
								WHEN TABEL_LAMA.TGL_EXP - 12 / 24 < NOW()
									THEN 'Hampir'
								ELSE 'Lama'
								END
					END AS KET_KADALUARSA
			FROM (
				SELECT
					TPLD.REF_JENIS_DARAH_RJDRH_KODE AS KODE_JENIS_DARAH,
					RJD.RJDRH_NAMA  AS \"jenisDarahTeks\",
					DTUCRU.DTUCRU_KODE_LABU \"barcodeKantongDarah\",
					TPLD.TPLD_KODE_FISIK \"noKantongDarah\",
					TUCRU.TUCRU_HASIL \"hasil\",
					CASE WHEN TUCRU.TUCRU_HASIL = '1' THEN 'Compatible' WHEN TUCRU.TUCRU_HASIL = '2' THEN 'Incompatible' ELSE 'Tidak Diketahui' END \"hasilTeks\",
					to_char(TCU.TCU_TGL_CROSSMATCH, 'DD-MM-YYYY HH24:MI:SS') \"tanggalCrossmatch\",
					CASE WHEN TBL_DISTRIBUSI.TGL_DISTRIBUSI IS NOT NULL THEN TBL_DISTRIBUSI.TGL_DISTRIBUSI ELSE '-' END \"tglDistribusi\",
					CASE WHEN TBL_DISTRIBUSI.NO_DISTRIBUSI IS NOT NULL THEN TBL_DISTRIBUSI.NO_DISTRIBUSI ELSE '-' END \"noDistribusi\",
					CASE WHEN TBL_DISTRIBUSI.RETUR_TEKS IS NOT NULL THEN TBL_DISTRIBUSI.RETUR_TEKS ELSE '-' END \"returTeks\",
					CASE WHEN TPLD.TPLD_KODE_LABU_ASAL IS NOT NULL THEN 
						CASE
							WHEN RJD.RJDRH_KRITERIA_TGL_ED = '1' AND TPLD2.TPLD_TGL_AFTAF_DRH_LUAR_RS IS NOT NULL THEN -- berdasarkan tanggal aftap
					            (CASE
					                WHEN RJD.RJDRH_JENIS_WAKTU = '1' THEN TPLD2.TPLD_TGL_AFTAF_DRH_LUAR_RS + (RJD.RJDRH_MASA_ED/24)
					                WHEN RJD.RJDRH_JENIS_WAKTU = '2' THEN TPLD2.TPLD_TGL_AFTAF_DRH_LUAR_RS + RJD.RJDRH_MASA_ED
					                WHEN RJD.RJDRH_JENIS_WAKTU = '3' THEN (TPLD2.TPLD_TGL_AFTAF_DRH_LUAR_RS + (RJD.RJDRH_MASA_ED) * INTERVAL '1 month')
					            END)
							
							WHEN RJD.RJDRH_KRITERIA_TGL_ED = '1' AND TPLD2.TPLD_TGL_AFTAF_DRH_LUAR_RS IS NULL THEN -- berdasarkan tanggal aftap
					            (CASE
					                WHEN RJD.RJDRH_JENIS_WAKTU = '1' THEN TPLD.TPLD_TGL_PENERIMAAN + (RJD.RJDRH_MASA_ED/24)
					                WHEN RJD.RJDRH_JENIS_WAKTU = '2' THEN TPLD.TPLD_TGL_PENERIMAAN + RJD.RJDRH_MASA_ED
					                WHEN RJD.RJDRH_JENIS_WAKTU = '3' THEN (TPLD.TPLD_TGL_PENERIMAAN + (RJD.RJDRH_MASA_ED) * INTERVAL '1 month')
					            END)
							WHEN RJD.RJDRH_KRITERIA_TGL_ED = '2' THEN -- berdasarkan tanggal pengolahan
								(CASE
									WHEN RJD.RJDRH_JENIS_WAKTU = '1' THEN TPLD.TPLD_TGL_MUTASI_TERAKHIR + (RJD.RJDRH_MASA_ED / 24) 
									WHEN RJD.RJDRH_JENIS_WAKTU = '2' THEN TPLD.TPLD_TGL_MUTASI_TERAKHIR + RJD.RJDRH_MASA_ED 
									WHEN RJD.RJDRH_JENIS_WAKTU = '3' THEN (TPLD.TPLD_TGL_MUTASI_TERAKHIR + (RJD.RJDRH_MASA_ED) * INTERVAL '1 month') 
								END)
							END
					ELSE 
						CASE
							WHEN RJD.RJDRH_KRITERIA_TGL_ED = '1' AND TPLD.TPLD_TGL_AFTAF_DRH_LUAR_RS IS NOT NULL THEN -- berdasarkan tanggal aftap
					            (CASE
					                WHEN RJD.RJDRH_JENIS_WAKTU = '1' THEN TPLD.TPLD_TGL_AFTAF_DRH_LUAR_RS + (RJD.RJDRH_MASA_ED/24)
					                WHEN RJD.RJDRH_JENIS_WAKTU = '2' THEN TPLD.TPLD_TGL_AFTAF_DRH_LUAR_RS + RJD.RJDRH_MASA_ED
					                WHEN RJD.RJDRH_JENIS_WAKTU = '3' THEN (TPLD.TPLD_TGL_AFTAF_DRH_LUAR_RS + (RJD.RJDRH_MASA_ED) * INTERVAL '1 month')
					            END)
					        WHEN RJD.RJDRH_KRITERIA_TGL_ED = '1' AND TPLD.TPLD_TGL_AFTAF_DRH_LUAR_RS IS NULL THEN -- berdasarkan tanggal aftap
					            (CASE
					                WHEN RJD.RJDRH_JENIS_WAKTU = '1' THEN TPLD.TPLD_TGL_PENERIMAAN + (RJD.RJDRH_MASA_ED/24)
					                WHEN RJD.RJDRH_JENIS_WAKTU = '2' THEN TPLD.TPLD_TGL_PENERIMAAN + RJD.RJDRH_MASA_ED
					                WHEN RJD.RJDRH_JENIS_WAKTU = '3' THEN (TPLD.TPLD_TGL_PENERIMAAN + (RJD.RJDRH_MASA_ED) * INTERVAL '1 month')
					            END)
							WHEN RJD.RJDRH_KRITERIA_TGL_ED = '2' THEN -- berdasarkan tanggal pengolahan
								(CASE
									WHEN RJD.RJDRH_JENIS_WAKTU = '1' THEN TPLD.TPLD_TGL_MUTASI_TERAKHIR + (RJD.RJDRH_MASA_ED / 24) 
									WHEN RJD.RJDRH_JENIS_WAKTU = '2' THEN TPLD.TPLD_TGL_MUTASI_TERAKHIR + RJD.RJDRH_MASA_ED 
									WHEN RJD.RJDRH_JENIS_WAKTU = '3' THEN (TPLD.TPLD_TGL_MUTASI_TERAKHIR + (RJD.RJDRH_MASA_ED) * INTERVAL '1 month') 
								END)
							END
					END AS TGL_EXP,
					(
						SELECT
							CASE WHEN RGUS.RGUS_NAMA IS NOT NULL THEN RGUS.RGUS_NAMA ELSE '-' END
						FROM DET_TR_UJI_COCOK_SERASI_UPTD SUB_DTUCRU
						LEFT JOIN REF_UJI_GOLONGAN_DARAH_UPTD RUGDU ON RUGDU.RUGDU_KODE = SUB_DTUCRU.REF_UJI_GOL_DAR_RUGDU_KODE
						LEFT JOIN REF_KATEGORI_UJI_SAMPLE_UPTD RKUSU ON RKUSU.RKUSU_KODE = RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE AND RUGDU.RUGDU_ISAKTIF = '1'
						LEFT JOIN REF_GRADE_UJI_SERASI RGUS ON RGUS.RGUS_KODE = SUB_DTUCRU.REF_GRADE_UJI_SERASI_RGUS_KD AND RKUSU.RKUSU_ISAKTIF = '1'
						WHERE RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE = '05' -- 05: Mayor, 06: Minor, 07: Auto Control
						AND SUB_DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID
					) AS \"mayor\",
					(
						SELECT
							CASE WHEN RGUS.RGUS_NAMA IS NOT NULL THEN RGUS.RGUS_NAMA ELSE '-' END
						FROM DET_TR_UJI_COCOK_SERASI_UPTD SUB_DTUCRU
						LEFT JOIN REF_UJI_GOLONGAN_DARAH_UPTD RUGDU ON RUGDU.RUGDU_KODE = SUB_DTUCRU.REF_UJI_GOL_DAR_RUGDU_KODE
						LEFT JOIN REF_KATEGORI_UJI_SAMPLE_UPTD RKUSU ON RKUSU.RKUSU_KODE = RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE AND RUGDU.RUGDU_ISAKTIF = '1'
						LEFT JOIN REF_GRADE_UJI_SERASI RGUS ON RGUS.RGUS_KODE = SUB_DTUCRU.REF_GRADE_UJI_SERASI_RGUS_KD AND RKUSU.RKUSU_ISAKTIF = '1'
						WHERE RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE = '06' -- 05: Mayor, 06: Minor, 07: Auto Control
						AND SUB_DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID
					) AS \"minor\",
					(
						SELECT
							CASE WHEN RGUS.RGUS_NAMA IS NOT NULL THEN RGUS.RGUS_NAMA ELSE '-' END
						FROM DET_TR_UJI_COCOK_SERASI_UPTD SUB_DTUCRU
						LEFT JOIN REF_UJI_GOLONGAN_DARAH_UPTD RUGDU ON RUGDU.RUGDU_KODE = SUB_DTUCRU.REF_UJI_GOL_DAR_RUGDU_KODE
						LEFT JOIN REF_KATEGORI_UJI_SAMPLE_UPTD RKUSU ON RKUSU.RKUSU_KODE = RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE AND RUGDU.RUGDU_ISAKTIF = '1'
						LEFT JOIN REF_GRADE_UJI_SERASI RGUS ON RGUS.RGUS_KODE = SUB_DTUCRU.REF_GRADE_UJI_SERASI_RGUS_KD AND RKUSU.RKUSU_ISAKTIF = '1'
						WHERE RUGDU.REF_KAT_UJI_SAMPL_RKUSU_KODE = '07' -- 05: Mayor, 06: Minor, 07: Auto Control
						AND SUB_DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID
					) AS \"autoControl\"
				FROM TRANS_UJI_COCOK_SERASI_UPTD TUCRU
				LEFT JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TCU_ID = TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID
				LEFT JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUCRU ON DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID = TUCRU.TUCRU_ID AND DTUCRU.REF_UJI_GOL_DAR_RUGDU_KODE = 11
				LEFT JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD ON TPLD.TPLD_KODE_LABU = DTUCRU.DTUCRU_KODE_LABU
				LEFT JOIN REF_JENIS_DARAH RJD ON RJD.RJDRH_KODE = TPLD.REF_JENIS_DARAH_RJDRH_KODE
				LEFT JOIN TRANS_PENERIMAAN_LABU_DARAH TPLD2 ON TPLD2.TPLD_KODE_LABU = TPLD.TPLD_KODE_LABU_ASAL 
				LEFT JOIN (
					SELECT
						DTLABUDRH_KODE_LABU BARCODE,
						TO_CHAR(TDLD_TGL_DISTRIBUSI, 'DD-MM-YYYY HH24:MI:SS') TGL_DISTRIBUSI,
						TDLD_NO NO_DISTRIBUSI,
						CASE WHEN DTLABUDRH_IS_RETUR ='1' THEN 'Ya' ELSE 'Tidak' END RETUR_TEKS
					FROM TRANS_DISTRIBUSI_LABU_DARAH TDLD 
					JOIN DET_TRANS_LABU_DARAH DTLD ON DTLD.TR_DIST_LABU_DRH_TDLD_ID = TDLD.TDLD_ID
					JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_ID = DTLD.TRANS_LABU_DARAH_TLABUDRH_ID
					WHERE TLD.TLABUDRH_NO_WO = '$no_wo_labu_darah'
					AND COALESCE(DTLD.DTLABUDRH_IS_BATAL, '0') = '0'
					) TBL_DISTRIBUSI ON TBL_DISTRIBUSI.BARCODE = DTUCRU.DTUCRU_KODE_LABU
				WHERE COALESCE(TUCRU.TUCRU_ISBATAL, '0') = 0
					AND TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID IN (
						--SELECT DISTINCT TCU.TCU_ID
						--FROM TRANS_DISTRIBUSI_LABU_DARAH TDLD 
						--JOIN DET_TRANS_LABU_DARAH DTLD ON DTLD.TR_DIST_LABU_DRH_TDLD_ID = TDLD.TDLD_ID AND COALESCE(DTLD.DTLABUDRH_IS_BATAL, '0') = '0'
						--JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_ID = DTLD.TRANS_LABU_DARAH_TLABUDRH_ID
						--JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUCRU ON DTUCRU.DTUCRU_KODE_LABU = DTLD.DTLABUDRH_KODE_LABU AND DTUCRU.REF_UJI_GOL_DAR_RUGDU_KODE = 11
						--JOIN TRANS_UJI_COCOK_SERASI_UPTD TUCRU ON TUCRU.TUCRU_ID = DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID
						--JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TCU_ID = TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID
						--WHERE TLD.TLABUDRH_NO_WO = '20210700095'
						SELECT TCU.TCU_ID
						FROM TRANS_LABU_DARAH TLD
						JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TRANS_LABU_DRH_TLABUDRH_ID = TLD.TLABUDRH_ID
						WHERE TLD.TLABUDRH_NO_WO = '$no_wo_labu_darah'
					)
				ORDER BY TBL_DISTRIBUSI.TGL_DISTRIBUSI, \"jenisDarahTeks\"
			) TABEL_LAMA
		");

		return $query;
	}

	public function dbGetDataDistribusiWOLabuDarahBackup($params = array()) {
		$no_wo_labu_darah = '';
		if (!empty($params['no_wo_labu_darah'])) {
			$no_wo_labu_darah = $params['no_wo_labu_darah'];
		}

		$query = $this->db->query("
			SELECT 
				(
					SELECT SUB_RJD.RJDRH_NAMA 
					FROM REF_JENIS_DARAH SUB_RJD
					WHERE SUB_RJD.RJDRH_KODE = SUBSTR(DTLABUDRH_KODE_LABU, -2, 1)
				) AS \"jenisDarahTeks\"
				,DTLABUDRH_KODE_LABU \"barcodeKantongDarah\"
				,DTLABUDRH_NO_KANTONG \"noKantongDarah\"
				,TO_CHAR(TDLD_TGL_DISTRIBUSI, 'DD-MM-YYYY HH24:MI:SS') \"tglDistribusi\"
				,TDLD_NO \"noDistribusi\"
				,CASE WHEN DTLABUDRH_IS_RETUR ='1' THEN 'Ya' ELSE 'Tidak' END \"returTeks\"
				,TUCRU.TUCRU_HASIL \"hasil\"
				,CASE WHEN TUCRU.TUCRU_HASIL = '1' THEN 'Compatible' WHEN TUCRU.TUCRU_HASIL = '2' THEN 'Incompatible' ELSE 'Tidak Diketahui' END \"hasilTeks\"
				,to_char(TCU.TCU_TGL_CROSSMATCH, 'DD-MM-YYYY HH24:MI:SS') \"tanggalCrossmatch\"
			FROM TRANS_DISTRIBUSI_LABU_DARAH TDLD 
			JOIN DET_TRANS_LABU_DARAH DTLD ON DTLD.TR_DIST_LABU_DRH_TDLD_ID = TDLD.TDLD_ID
			JOIN TRANS_LABU_DARAH TLD ON TLD.TLABUDRH_ID = DTLD.TRANS_LABU_DARAH_TLABUDRH_ID
			JOIN DET_TR_UJI_COCOK_SERASI_UPTD DTUCRU ON DTUCRU.DTUCRU_KODE_LABU = DTLD.DTLABUDRH_KODE_LABU AND DTUCRU.REF_UJI_GOL_DAR_RUGDU_KODE = 11
			JOIN TRANS_UJI_COCOK_SERASI_UPTD TUCRU ON TUCRU.TUCRU_ID = DTUCRU.TR_UJI_COCOK_SERASI_TUCRU_ID
			JOIN TRANS_CROSSMATCH_UPTD TCU ON TCU.TCU_ID = TUCRU.TRANS_CROSSMATCH_UPTD_TCU_ID
			WHERE TLD.TLABUDRH_NO_WO = $no_wo_labu_darah
			AND COALESCE(DTLD.DTLABUDRH_IS_BATAL, '0') = '0'
			ORDER BY TDLD.TDLD_TGL_DISTRIBUSI, SUBSTR(DTLD.DTLABUDRH_KODE_LABU, -2)
		");

		return $query;
	}

	public function load_jenis_indikasi_transfusi() {
		$query = $this->db->query('
			SELECT
				RJIT.RJIT_KODE AS "KODE",
				RJIT.RJIT_NAMA AS "NAMA"
			FROM REF_JENIS_INDIKASI_TRANSFUSI RJIT
			WHERE RJIT.RJIT_ISAKTIF = \'1\'
			');
		return $query;
	}

	public function dbGetSettingMaxPas($params) {
		$kodeKamar = $params['kodeKamar'];
		$tanggalRencanaCathLab = $params['tanggal'];

		$andWhere = '';

		$query = $this->db->query("
			SELECT (
				SELECT COALESCE(MJKO.MJKOPR_MAX_PASIEN, 0) MAX_PASIEN
				FROM MST_KAMAR_RAWAT MKR
				LEFT JOIN MST_JADWAL_KAMAR_OPR MJKO ON MKR.MKRWT_KODE = MJKO.MST_KMR_RWT_MKRWT_KODE
				WHERE MKR.MKRWT_KODE = '$kodeKamar'
					  AND TO_DATE('$tanggalRencanaCathLab', 'DD-MM-YYYY') BETWEEN DATE_TRUNC('day', MJKO.MJKOPR_TGL_AWAL) AND DATE_TRUNC('day', MJKO.MJKOPR_TGL_AKHIR)
				) SETTING_MAX_QUOTA,	
				(
				/* MAKSIMAL PASIEN YG BOLEH DIDAFTARKAN*/
				SELECT COALESCE(MJKO.MJKOPR_MAX_PASIEN, 0) MAX_PASIEN
				FROM MST_KAMAR_RAWAT MKR
				LEFT JOIN MST_JADWAL_KAMAR_OPR MJKO ON MKR.MKRWT_KODE = MJKO.MST_KMR_RWT_MKRWT_KODE
				WHERE MKR.MKRWT_KODE = '$kodeKamar'
					  AND TO_DATE('$tanggalRencanaCathLab', 'DD-MM-YYYY') BETWEEN DATE_TRUNC('day', MJKO.MJKOPR_TGL_AWAL) AND DATE_TRUNC('day', MJKO.MJKOPR_TGL_AKHIR)
				) 
				-

				/* JUMLAH PASIEN YG TELAH DIDAFTARKAN HARI INI ATAU SESUAI PARAMETER TANGGAL RENCANA */
				COALESCE((
								   SELECT SUM(COUNT(COALESCE(TJO.TJOPR_ID, 0))) PASIEN_TERDAFTAR
								   FROM TRANS_WO_OPERASI TWO
								   LEFT JOIN TRANS_JADWAL_OPERASI TJO ON TWO.TWOPR_ID = TJO.TRANS_WO_OPERASI_TWOPR_ID
								   WHERE DATE_TRUNC('day', TJO.TJOPR_TGL_RENCANA) BETWEEN DATE_TRUNC('day', NOW()) AND TO_DATE('$tanggalRencanaCathLab', 'DD-MM-YYYY')
										 AND TJO.MST_KMR_RWT_MKRWT_KODE = '$kodeKamar'
										 AND TWO.TWOPR_JENIS_WO = '2'
										 AND TWO.TWOPR_IS_BATAL != '1'
										 AND (
											/* TWOPR_IS_VERIF -> 1=OK, 2=BATAL, 3= BELUM DIPROSES */
											TWOPR_IS_VERIF IN ('1','3') 
											/* TWOPR_STATUS -> 1=BELUM, 2=JADWAL, 3= SELESAI */
											AND TWOPR_STATUS != '3'
										)
								   GROUP BY TWOPR_ID
				), 0)
				SISA_QUOTA
              ");

		return $query;
	}

	public function dbGetLastNoSuratKematian($params = array()) {
		$idKunjungan = $params['idKunjungan'];

		$query = $this->db->query("
                SELECT * FROM (
                        SELECT ROW_NUMBER() OVER (PARTITION BY THRK.TRANS_KUNJ_PASIEN_TKPAS_ID ORDER BY THRK.THREGKEL_ID DESC) RN
                                ,THRK.TREGKEL_NO_SURAT_KEMATIAN AS NO_SURAT_KEMATIAN
                        FROM TRANS_HAPUS_REG_KELUAR THRK
                        WHERE THRK.TRANS_KUNJ_PASIEN_TKPAS_ID = '$idKunjungan'
                ) TBL_THRK
                WHERE TBL_THRK.RN = 1
                ");

		return $query;
	}

	public function getDiagnosaUtama($params = array()) {
		$kodeKunjungan = $params['kode_kunjungan'];

		$query = $this->db->query("
		SELECT DTDAKHIR_KET_DIAG AS NAMA_DIAGNOSA FROM TRANS_MR_DIAGNOSA 
		WHERE DTDAKHIR_ISBATAL = '0' 
				AND DTDAKHIR_NO_URUT_INPUT_DKT = 2
				AND DTDAKHIR_KET_DIAG IS NOT NULL
				AND TR_KUNJ_PAS_TKPAS_ID = $kodeKunjungan
		");

		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}

	public function getInfoKamarOp($param = array()) {
		$where = "";
		$kode_status_wo = array();

		if (!empty($param['input_tanggal_awal']) && !empty($param['input_tanggal_akhir'])) {
			$where .= " AND TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'YYYY-MM-DD') BETWEEN TO_CHAR(NOW(), 'YYYY-MM-DD') AND '" . dateReverse($param['input_tanggal_akhir']) . "' ";
		}
		if (!empty($param['slct_kode_jenis_wo'])) {
			$where .= " AND TWO.TWOPR_JENIS_WO = '" . $param['slct_kode_jenis_wo'] . "' ";
		}
		if (!empty($param['slct_kode_kamar'])) {
			$where .= " AND TJO.MST_KMR_RWT_MKRWT_KODE = '" . $param['slct_kode_kamar'] . "' ";
		} else if (!empty($param['slct_kode_ruang'])) {
			$where .= " AND TJO.MST_RUANG_MSR_KODE = '" . $param['slct_kode_ruang'] . "' ";
		}

		$query = $this->db->query("
				SELECT TWO.TWOPR_NOMR AS NORM
					,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
					,TWO.TWOPR_ID AS KODE_WO
					,TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_RENCANA
					,TO_CHAR(TJO.TJOPR_TGL_RENCANA, 'YYYY-MM-DD\"T\"HH24:MI:SS') AS TANGGAL_RENCANA_FC
					,TO_CHAR(TJO.TJOPR_TGL_SELESAI_RENCANA, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_RENCANA_SELESAI
					,TO_CHAR(TJO.TJOPR_TGL_SELESAI_RENCANA, 'YYYY-MM-DD\"T\"HH24:MI:SS') AS TANGGAL_RENCANA_SELESAI_FC
					,TWO.TWOPR_STATUS AS STATUS_WO
					,CASE WHEN TWO.TWOPR_STATUS = '1' THEN 'Order'
						WHEN TWO.TWOPR_STATUS = '2' THEN 'Jadwal'
						WHEN TWO.TWOPR_STATUS = '3' THEN 'Selesai'
						ELSE ''
					END AS NAMA_STATUS_WO
					,(
						SELECT STRING_AGG(COALESCE(TTO.TTOPR_TINDAKAN_OPERASI, MPRO.MPRO_NAMA)::TEXT, ' + ' ORDER BY TTO.TTOPR_ID ASC)
						FROM TRANS_TINDAKAN_OPERASI TTO
						LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TTO.MST_PRODUK_MPRO_KODE
						WHERE COALESCE(TTO.TTOPR_STATUS_BATAL, '0') = '0'
							AND TTO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
						) AS NAMA_TINDAKAN
					,(
						SELECT STRING_AGG(LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)::TEXT, ' + ' ORDER BY TPO.TRANS_TIND_OPR_TTOPR_ID ASC
									,TPO.TPOPR_ID ASC)
						FROM TRANS_TINDAKAN_OPERASI TTO
						INNER JOIN TRANS_PERANGKAT_OPERASI TPO ON TPO.TRANS_TIND_OPR_TTOPR_ID = TTO.TTOPR_ID
						INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPO.MST_PEG_MPG_KODE
						WHERE COALESCE(TTO.TTOPR_STATUS_BATAL, '0') = '0'
							AND COALESCE(TPO.TPOPR_STATUS_BATAL, '0') = '0'
							AND TPO.TPOPR_JNS_PERANGKAT = '1'
							AND TPO.REF_FRM_TIND_RFTIND_KODE = '01'
							AND TTO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
						) AS NAMA_DOKTER_OPERATOR
					,TJO.MST_RUANG_MSR_KODE AS KODE_RUANG
					,MR_TJO.MSR_NAMA AS NAMA_RUANG
					,TJO.MST_KMR_RWT_MKRWT_KODE AS KODE_KAMAR
					,COALESCE(MKR_TJO.MKRWT_NAMA, MUI_TJO.MINS_NAMA) AS NAMA_KAMAR
					,'0' AS IS_FAST_TRACK
					,(SELECT TKPAS_IS_FAST_TRACK FROM TRANS_KUNJ_PASIEN TKP WHERE TKP.TKPAS_ID = TWO.TRANS_KUNJ_PASIEN_TKPAS_ID) AS IS_COPY_FAST_TRACK
				FROM TRANS_WO_OPERASI TWO
				INNER JOIN TRANS_JADWAL_OPERASI TJO ON TJO.TRANS_WO_OPERASI_TWOPR_ID = TWO.TWOPR_ID
				LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TWO.TWOPR_NOMR
				LEFT JOIN MST_RUANG MR_TJO ON MR_TJO.MSR_KODE = TJO.MST_RUANG_MSR_KODE
				LEFT JOIN MST_UNIT_INSTALASI MUI_TJO ON TJO.MST_UNIT_INST_MINS_KODE = MUI_TJO.MINS_KODE
				LEFT JOIN MST_KAMAR_RAWAT MKR_TJO ON MKR_TJO.MKRWT_KODE = TJO.MST_KMR_RWT_MKRWT_KODE
				WHERE COALESCE(TWO.TWOPR_IS_BATAL, '0') = '0'
				$where
				ORDER BY TJO.TJOPR_TGL_RENCANA ASC
					,TJO.TJOPR_TGL_DAFTAR ASC
					,TJO.MST_RUANG_MSR_KODE ASC
					,TJO.MST_KMR_RWT_MKRWT_KODE ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function getInfoKamarOpFastTrack($param = array()) {
		$where = "";
		$kode_status_wo = array();

		if (!empty($param['input_tanggal_awal']) && !empty($param['input_tanggal_akhir'])) {
			$where .= " AND TO_CHAR(TJFT.TJFT_TGL_RENCANA_OPR, 'YYYY-MM-DD') BETWEEN TO_CHAR(NOW(), 'YYYY-MM-DD') AND '" . dateReverse($param['input_tanggal_akhir']) . "' ";
		}
		if (!empty($param['slct_kode_jenis_wo'])) {
			$where .= " AND TWO.TWOPR_JENIS_WO = '" . $param['slct_kode_jenis_wo'] . "' ";
		}
		if (!empty($param['slct_kode_kamar'])) {
			$where .= " AND TJFT.MST_KAMAR_RAWAT_MKRWT_KODE = '" . $param['slct_kode_kamar'] . "' ";
		} else if (!empty($param['slct_kode_ruang'])) {
			$where .= " AND TJFT.MST_RUANG_MSR_KODE = '" . $param['slct_kode_ruang'] . "' ";
		}

		$query = $this->db->query("
				SELECT TJFT.TJFT_NOMR AS NORM
						,INITCAP(MP.MPAS_NAMA) AS NAMA_PASIEN
						,TJFT.TJFT_ID AS KODE_WO_FAST_TRACK
						,TO_CHAR(TJFT.TJFT_TGL_RENCANA_OPR, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_RENCANA
						,TO_CHAR(TJFT.TJFT_TGL_RENCANA_OPR, 'YYYY-MM-DD\"T\"HH24:MI:SS') AS TANGGAL_RENCANA_FC
						,TO_CHAR(TJFT.TJFT_TGL_RENCANA_SELESAI_OPR, 'DD-MM-YYYY HH24:MI:SS') AS TANGGAL_RENCANA_SELESAI
						,TO_CHAR(TJFT.TJFT_TGL_RENCANA_SELESAI_OPR, 'YYYY-MM-DD\"T\"HH24:MI:SS') AS TANGGAL_RENCANA_SELESAI_FC
						,'Order' AS STATUS_WO
						,(
							SELECT STRING_AGG(COALESCE(TOFT.TOTFT_TINDAKAN_OPERASI, MPRO.MPRO_NAMA)::TEXT, ' + ' ORDER BY TOFT.TOTFT_ID ASC)
							FROM TRANS_ORDER_TIND_FAST_TRACK TOFT
							LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TOFT.MST_PRODUK_MPRO_KODE
							WHERE COALESCE(TOFT.TOTFT_STATUS_BATAL, '0') = '0'
								AND TOFT.TRANS_JDWL_FAST_TRACK_TJFT_ID = TJFT.TJFT_ID
						) AS NAMA_TINDAKAN
						,(
							SELECT STRING_AGG(LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)::TEXT, ' + ' ORDER BY TPFT.TRANS_JDWL_FAST_TRACK_TJFT_ID ASC
										,TPFT.TPOFT_ID ASC)
							FROM TRANS_ORDER_TIND_FAST_TRACK TOFT
							INNER JOIN TRANS_PERANGKAT_OPR_FAST_TRACK TPFT ON TPFT.TRANS_ORD_TIND_FT_TOTFT_ID = TOFT.TOTFT_ID
							INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPFT.MST_PEG_MPG_KODE
							WHERE COALESCE(TOFT.TOTFT_STATUS_BATAL, '0') = '0'
								AND COALESCE(TPFT.TPOFT_STATUS_BATAL, '0') = '0'
								AND TPFT.TPOFT_JNS_PERANGKAT = '1'
								AND TPFT.REF_FRM_TIND_RFTIND_KODE = '01'
								AND TOFT.TRANS_JDWL_FAST_TRACK_TJFT_ID = TJFT.TJFT_ID
						) AS NAMA_DOKTER_OPERATOR	
					,TJFT.MST_RUANG_MSR_KODE AS KODE_RUANG
					,MR.MSR_NAMA AS NAMA_RUANG
					,TJFT.MST_KAMAR_RAWAT_MKRWT_KODE AS KODE_KAMAR
					,COALESCE(MKR.MKRWT_NAMA, MUI.MINS_NAMA) AS NAMA_KAMAR
					,'1' AS IS_FAST_TRACK
					,'0' AS IS_COPY_FAST_TRACK
				FROM TRANS_JADWAL_FAST_TRACK TJFT
				LEFT JOIN MST_PASIEN MP ON MP.MPAS_NORM = TJFT.TJFT_NOMR
				LEFT JOIN MST_RUANG MR ON MR.MSR_KODE = TJFT.MST_RUANG_MSR_KODE
				LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TJFT.MST_UNIT_INSTALASI_MINS_KODE
				LEFT JOIN MST_KAMAR_RAWAT MKR ON MKR.MKRWT_KODE = TJFT.MST_KAMAR_RAWAT_MKRWT_KODE
				WHERE COALESCE(TJFT.TJFT_ISBATAL, '0') = '0'
				AND TJFT.TR_KUNJ_PAS_TKPAS_ID_IRNA IS NULL
				$where
				ORDER BY TJFT.TJFT_TGL_RENCANA_OPR ASC
					,TJFT.TJFT_TGL_RENCANA_IRNA ASC
					,TJFT.MST_RUANG_MSR_KODE ASC
					,TJFT.MST_KAMAR_RAWAT_MKRWT_KODE ASC
        ");

		if ($query->num_rows() > 0) {
			return $query;
		} else {
			return FALSE;
		}
	}

	public function checkJadwalOperasiFastTrack($param = array()) {

		$this->db->select("TJFT.TJFT_ID");
		$this->db->select("TO_CHAR(TJFT.TJFT_TGL_RENCANA_OPR,'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA_MULAI", FALSE);
		$this->db->select("TO_CHAR(TJFT.TJFT_TGL_RENCANA_SELESAI_OPR,'DD-MM-YYYY HH24:MI:SS') AS TGL_RENCANA_SELESAI", FALSE);
		$this->db->select("(
							SELECT STRING_AGG(LTRIM(MPG.MPG_GELAR_DEPAN || ' ' || MPG.MPG_NAMA || ' ' || MPG.MPG_GELAR_BELAKANG)::TEXT, ' + ' ORDER BY TPFT.TRANS_JDWL_FAST_TRACK_TJFT_ID ASC
										,TPFT.TPOFT_ID ASC)
							FROM TRANS_ORDER_TIND_FAST_TRACK TOFT
							INNER JOIN TRANS_PERANGKAT_OPR_FAST_TRACK TPFT ON TPFT.TRANS_ORD_TIND_FT_TOTFT_ID = TOFT.TOTFT_ID
							INNER JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPFT.MST_PEG_MPG_KODE
							WHERE COALESCE(TOFT.TOTFT_STATUS_BATAL, '0') = '0'
								AND COALESCE(TPFT.TPOFT_STATUS_BATAL, '0') = '0'
								AND TPFT.TPOFT_JNS_PERANGKAT = '1'
								AND TPFT.REF_FRM_TIND_RFTIND_KODE = '01'
								AND TOFT.TRANS_JDWL_FAST_TRACK_TJFT_ID = TJFT.TJFT_ID
						) AS DOKTER_OPERATOR");
		$this->db->from("TRANS_JADWAL_FAST_TRACK TJFT");
		$this->db->where("TJFT.MST_KAMAR_RAWAT_MKRWT_KODE", $param['kamar_operasi']);
		$this->db->where("TJFT.TJFT_TGL_RENCANA_OPR < TO_DATE('".$param['tgl_akhir']."','DD-MM-YYYY HH24:MI:SS')", NULL, FALSE);
		$this->db->where("TJFT.TJFT_TGL_RENCANA_SELESAI_OPR > TO_DATE('".$param['tgl_awal']."','DD-MM-YYYY HH24:MI:SS')", NULL, FALSE);

		if (!empty($param['kode_fast_track'])) {
			$this->db->where("TJFT.TJFT_ID != '" . $param['kode_fast_track'] . "'", FALSE, FALSE);
		}
		return $this->db->get()->result();
	}

	function getTindakanKendali($idKendali) {
		$kodePelayananRawatJalan = JNS_PLY_JALAN;
		$query = $this->db->query("
			SELECT
				TBL.*,
				-- pengecekan waktu pembayaran dihilangkan
				-- CASE WHEN TBL.REF_JENIS_PELAYANAN_RJPLY_KODE = '$kodePelayananRawatJalan' THEN
				-- 	CASE WHEN DATE_TRUNC('day', TBL.TKPAS_TGL_REG) = DATE_TRUNC('day', TBL.TKKD_TGL_PLY) THEN
				-- 		CASE WHEN TBL.TGL_BAYAR IS NOT NULL AND TBL.TGL_BAYAR > TBL.TKPAS_TGL_REG THEN
				-- 			CASE WHEN TBL.TKKD_TGL_PLY > TBL.TGL_BAYAR THEN '1'
				-- 			ELSE '0' END
				-- 		ELSE
				-- 			CASE WHEN TBL.TKKD_TGL_PLY > TBL.TKPAS_TGL_REG THEN '1'
				-- 			ELSE '0' END
				-- 		END
				-- 	ELSE '0' END
				-- ELSE '1' END AS VALID_TANGGAL,
				-- CASE WHEN TBL.REF_JENIS_PELAYANAN_RJPLY_KODE = '$kodePelayananRawatJalan' THEN
				-- 	CASE WHEN DATE_TRUNC('day', TBL.TKPAS_TGL_REG) = DATE_TRUNC('day', TBL.TKKD_TGL_PLY) THEN
				-- 		CASE WHEN TBL.TGL_BAYAR IS NOT NULL AND TBL.TGL_BAYAR > TBL.TKPAS_TGL_REG THEN
				-- 			CASE WHEN TBL.TKKD_TGL_PLY > TBL.TGL_BAYAR THEN ''
				-- 			ELSE 'Waktu tindakan kartu kendali (<b>' || to_char(TBL.TKKD_TGL_PLY, 'DD-MM-YYYY HH24:MI') || '</b>) tidak boleh lebih awal dari waktu pembayaran terakhir pasien (<b>' || to_char(TBL.TGL_BAYAR, 'DD-MM-YYYY HH24:MI') || '</b>). Silahkan hubungi dokter / perawat untuk merevisi.' END
				-- 		ELSE
				-- 			CASE WHEN TBL.TKKD_TGL_PLY > TBL.TKPAS_TGL_REG THEN ''
				-- 			ELSE 'Waktu tindakan kartu kendali (<b>' || to_char(TBL.TKKD_TGL_PLY, 'DD-MM-YYYY HH24:MI') || '</b>) tidak boleh lebih awal dari waktu registrasi pasien (<b>' || to_char(TBL.TKPAS_TGL_REG, 'DD-MM-YYYY HH24:MI') || '</b>). Silahkan hubungi dokter / perawat untuk merevisi.' END
				-- 		END
				-- 	ELSE 'Tanggal tindakan kartu kendali (<b>' || to_char(TBL.TKKD_TGL_PLY, 'DD-MM-YYYY') || '</b>) tidak boleh berbeda dengan tanggal registrasi pasien (<b>' || to_char(TBL.TKPAS_TGL_REG, 'DD-MM-YYYY') || '</b>). Silahkan hubungi dokter / perawat untuk merevisi.' END
				-- ELSE '' END AS PESAN
				'1' AS VALID_TANGGAL,
				'' AS PESAN
			FROM (
			SELECT
				TKKD.TKKD_ID,
				TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID TKPAS_ID,
				TKKD.TKKD_NOREG NOREG,
				TKKD.TKKD_NOMR NOMR,
				TKKD.MST_PRODUK_MPRO_KODE MPRO_KODE,
				TKKD.TKKD_QTY QTY,
				to_char(TKKD.TKKD_TGL_PLY, 'DD-MM-YYYY HH24:MI:SS') TGL_PLY,
				TKKD.REF_JENIS_PELAYANAN_RJPLY_KODE RJPLY_KODE,
				TKKD.MST_UNIT_INSTALASI_MINS_KODE MINS_KODE,
				TKKD.TRANS_RUANG_RAWAT_TRRWT_ID TRRWT_ID,
				TKKD.TKKD_IS_CONFIRM IS_CONFIRM,
				TKKD.TKKD_CONFIRMDATE CONFIRMDATE,
				TKKD.TKKD_USERCONFIRM USERCONFIRM,
				TKKD.TRN_PLYNN_PSN_TPPAS_ID TPPAS_ID,
				TKKD.TKKD_IS_TIND_MANUAL IS_TIND_MANUAL,
				TKKD.TKKD_NAMA_TINDAKAN NAMA_TINDAKAN,
				TKKD.TKKD_IS_CITO IS_CITO,
				TKKD.TKKD_IS_BATAL IS_BATAL,
				CASE WHEN TKKD.TRN_PLYNN_PSN_TPPAS_ID IS NOT NULL THEN '1' ELSE '0' END SUDAH_DIAMBIL,
				TKKD.TKKD_FOTO_LOG FOTO,
				CASE WHEN MPRO.MPRO_TIPE_TIND = 3 THEN '1' ELSE '0' END IS_VISIT,
				TKPAS.REF_JENIS_PELAYANAN_RJPLY_KODE,
				TKPAS.TKPAS_TGL_REG,
				TKKD.TKKD_TGL_PLY,
				(SELECT max(TPBYR.TPBYR_TGL_BAYAR) FROM TRANS_PEMBAYARAN TPBYR WHERE TPBYR.TRANS_KUNJ_PASIEN_TKPAS_ID = TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID AND COALESCE(TPBYR.TPBYR_ISBATAL, '0') = '0') TGL_BAYAR
			FROM TRANS_KARTU_KENDALI_DOKTER TKKD
			JOIN TRANS_KUNJ_PASIEN TKPAS ON TKPAS.TKPAS_ID = TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TKKD.MST_PRODUK_MPRO_KODE
			WHERE TKKD.TKKD_ID = $idKendali
				AND TKKD.TKKD_IS_BATAL = '0'
				AND TKKD.TRN_PLYNN_PSN_TPPAS_ID IS NULL
			) TBL
		");
		$data = $query->row_array();
		if ($data) {
			if ($data['IS_VISIT'] == '1') {
				$data['IS_VISIT'] = TRUE;
			} else {
				$data['IS_VISIT'] = FALSE;
			}

		}
		return $data;
	}

	function getPelaksanaTindakanKendali($idKendali) {
		$query = $this->db->query("
			SELECT
				TPKK.TPKK_ID,
				TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID TKKD_ID,
				TPKK.TRANS_PELAKSANA_PLY_TPPLY_ID TPPLY_ID,
				TPKK.REF_JNS_TNGKRJ_RJKTK_KODE RJTK_KODE,
				TPKK.MST_PEG_RESIDENT_MPRES_KODE MPRES_KODE,
				TPKK.MST_PEG_MPG_KODE MPG_KODE,
				TPKK.TPKK_IS_SUPERVISI IS_SUPERVISI,
				TPKK.REF_JNS_SUPERVISI_RJSV_KODE RJSV_KODE,
				TPKK.TPKK_IS_CONFIRM IS_CONFIRM,
				TPKK.TPKK_IS_BATAL IS_BATAL,
				TPKK.TPKD_CONFIRMDATE CONFIRMDATE,
				TPKK.REF_FRM_TND_RFTIND_KD RFTIND_KODE,
				TPKK.MST_PEG_MPG_KODE_SUPERVISI MPG_KODE_SUPERVISI,
				TPKK.TPKK_ISPERSEN IS_PERSEN,
				TPKK.TPKK_DISKON DISKON
			FROM TRANS_PLKS_KARTU_KENDALI TPKK
			WHERE TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID = $idKendali
				AND TPKK.TPKK_IS_BATAL = '0'
		");
		$data = $query->result_array();
		return $data;
	}

	function getTarifTindakan($produk, $isWna, $isCito, $kelas, $waktu) {
	    $this->load->model('pelayanan_penunjang/reg_penunjang_model');
	    $tarif = $this->reg_penunjang_model->getTarifProduk($produk, $isWna, $isCito, $kelas, $waktu);
	    return $tarif;
	}

	public function saveTindakanKendali($data) {
		$result = array();
		if ($data['param']) {
			foreach ($data['param'] as $key => $value) {
				if ($value['isPilih'] == '1' AND !empty($value['idKendali'])) {
					$dataKendali = $this->getTindakanKendali($value['idKendali']);
                                        $dataKendali['NOREG_ASAL'] = '';
					if ($data['app'] == 'pelayanan_jadwal_operasi' OR $data['app'] == 'pelayanan_irj') {
						$noregKartuKendali = $dataKendali['NOREG'];

						$dataKendali['TKPAS_ID'] = $data['kodeKunjungan'];
						$dataKendali['NOREG'] = $data['noreg'];

						// get mins kode
						$temp_noreg = $data['noreg'];
                                                $noregAsal = '';
						$queryMinsKode = $this->db->query("
							SELECT 
                                                            TKPAS.MST_UNIT_INSTALASI_MINS_KODE AS MINS_KODE
                                                            ,TKPAS.TKPAS_NOREG_ASAL AS NOREG_ASAL
							FROM TRANS_KUNJ_PASIEN TKPAS
							WHERE TKPAS.TKPAS_NOREG = '$temp_noreg'
						");
						$minsKode = $queryMinsKode->row_array();
						if (!empty($minsKode)) {
							if (!empty($minsKode['MINS_KODE'])) {
								$dataKendali['MINS_KODE'] = $minsKode['MINS_KODE'];
								$noregAsal = $minsKode['NOREG_ASAL'];
                                                                //jika IRJ dirujuk dari IRNA, cek ruang rawat IRNA
                                                                if (substr($temp_noreg, 0, 2) == JNS_PLY_JALAN && substr($noregAsal, 0, 2) == JNS_PLY_INAP) {
                                                                    $noregKartuKendali = $noregAsal;
                                                                    $dataKendali['NOREG_ASAL'] = $noregAsal;
                                                                }
							}
						}

						// get trrwt id
						$tglPelayanan = $dataKendali['TGL_PLY'];
						$queryTrrwtId = $this->db->query("
							SELECT TRRWT.TRRWT_ID TRRWT_ID
							FROM TRANS_RUANG_RAWAT TRRWT
							WHERE TRRWT.TRRWT_NOREG = '$noregKartuKendali'
								AND TRRWT.TRRWT_TGL_MASUK < to_date('$tglPelayanan', 'DD-MM-YYYY HH24:MI:SS')
								AND (TRRWT.TRRWT_TGL_KELUAR > to_date('$tglPelayanan', 'DD-MM-YYYY HH24:MI:SS') OR TRRWT.TRRWT_TGL_KELUAR IS NULL)
                                                                AND TRRWT.TRRWT_ISBATAL = '0'
							ORDER BY TRRWT.TRRWT_TGL_MASUK DESC
						");
						$trrwtId = $queryTrrwtId->row_array();
						if (!empty($trrwtId)) {
							if (!empty($trrwtId['TRRWT_ID'])) {
								$dataKendali['TRRWT_ID'] = $trrwtId['TRRWT_ID'];
							}
						}
					}
					if ($dataKendali AND $dataKendali['SUDAH_DIAMBIL'] == '0') {
						$tempMsg = 'Parameter tidak valid.';
						$tempStatus = FALSE;
						if ($dataKendali['VALID_TANGGAL'] == '1' OR $data['app'] == 'pelayanan_jadwal_operasi') {
							if ($dataKendali['IS_TIND_MANUAL'] == '0' AND !empty($dataKendali['MPRO_KODE'])) {
								$tarif = $this->getTarifTindakan($dataKendali['MPRO_KODE'], $data['isWna'], $dataKendali['IS_CITO'], $data['kelas'], $data['waktu']);
								if (!empty($tarif)) {
									$cekFormasiTindakan = $this->getFormasiTindakan($dataKendali['MPRO_KODE']);
									$cekGasMedis = $this->cekTindakanGasMedis($dataKendali['MPRO_KODE']);
									$dataPelaksana = $this->getPelaksanaTindakanKendali($value['idKendali']);
									if (!empty($cekFormasiTindakan) AND !empty($dataPelaksana)) {
										$flagFormasiPelaksana = TRUE;
										foreach ($dataPelaksana as $formasiPelaksana) {
											if (empty($formasiPelaksana['RFTIND_KODE'])) {
												$flagFormasiPelaksana = FALSE;
											}
										}
										$flagPresensiPelaksana = $this->cekPresensiPelaksanaKartuKendali($value['idKendali']);
										if ($dataPelaksana AND $flagFormasiPelaksana AND ($flagPresensiPelaksana OR $dataKendali['IS_VISIT'])) {
											$cekFormasiPelaksana = $this->cekFormasiPelaksanaTindakanIrna($value['idKendali'], $dataKendali['MPRO_KODE']);
											if (!empty($cekFormasiPelaksana['status'])) {
												$this->db->trans_begin();
												$idPelayanan = $this->ora_get_sequence('SC_TRANS_PLY_PASIEN');
												$this->db->set('tppas_id', $idPelayanan, FALSE);
												$this->db->set('trans_kunj_pasien_tkpas_id', $dataKendali['TKPAS_ID'], FALSE);
												$this->db->set('tppas_noreg', $dataKendali['NOREG']);
												$this->db->set('tppas_nomr', $dataKendali['NOMR']);
												$this->db->set('mst_produk_mpro_kode', $dataKendali['MPRO_KODE']);
												$this->db->set('tppas_qty', $dataKendali['QTY'], FALSE);
												$this->db->set('tppas_tgl_ply', 'to_date(\'' . $dataKendali['TGL_PLY'] . '\', \'DD-MM-YYYY HH24:MI:SS\')', FALSE);
												$this->db->set('tppas_is_cito', $dataKendali['IS_CITO']);
												$this->db->set('tppas_harga', intval($tarif), FALSE);
												$this->db->set('mst_unit_instalasi_mins_kode', $dataKendali['MINS_KODE']);
												if (
                                                                                                        (substr($dataKendali['NOREG'], 0, 2) == JNS_PLY_INAP OR $data['app'] == 'pelayanan_jadwal_operasi' OR substr($dataKendali['NOREG_ASAL'], 0, 2) == JNS_PLY_INAP)
                                                                                                        AND !empty($dataKendali['TRRWT_ID'])
                                                                                                ) {
													$this->db->set('trans_ruang_rawat_trrwt_id', $dataKendali['TRRWT_ID'], FALSE);											
												} else {
													$this->db->set('trans_ruang_rawat_trrwt_id', 'NULL', FALSE);
												}
												$this->db->set('tppas_lastupdate', 'NOW()', FALSE);
												$this->db->set('tppas_userupdate', $this->session->userdata('userid'));
												$this->db->set('tppas_insertdate', 'NOW()', FALSE);
												$this->db->set('tppas_userinsert', $this->session->userdata('userid'));
												$this->db->insert('trans_pelayanan_pasien');

												if (!empty($cekGasMedis)) {
													$newTransGas = array(
														':pTipe' => 'input',
														':pNoReg' => $dataKendali['NOREG'],
														':pNoMr' => $dataKendali['NOMR'],
														':pProdukKode' => $dataKendali['MPRO_KODE'],
														':pQty' => $dataKendali['QTY'],
														':pTglAwal' => dateInternational(explode(' ', $dataKendali['TGL_PLY'])[0]) . ' ' . explode(' ', $dataKendali['TGL_PLY'])[1],
														':pTglAkhir' => NULL,
														':pInstalasiKode' => $dataKendali['MINS_KODE'],
														':pTransRuangRawatId' => $dataKendali['TRRWT_ID'],
														':pKunjId' => $dataKendali['TKPAS_ID'],
														':pStatus' => '0',
														':pAlasanKode' => NULL,
														':pKodeGas' => '',
														':pKetBatal' => '',
														':pUserId' => $this->session->userdata('userid'),
														':pWna' => $data['isWna'],
														':pKelas' => $data['kelas'],
														':pTarif' => intval($tarif),
														':pIdPelayanan' => $idPelayanan,
														':retval' => ''
													);
													$simpanGasMedis = $this->insertDataGasMedis($newTransGas);
												}


												$this->db->set('trn_plynn_psn_tppas_id', $idPelayanan, FALSE);
												$this->db->set('tkkd_is_confirm', '1');
												$this->db->set('tkkd_confirmdate', 'NOW()', FALSE);
												$this->db->set('tkkd_userconfirm', $this->session->userdata('userid'));
												$this->db->set('tkkd_lastupdate', 'NOW()', FALSE);
												$this->db->set('tkkd_userupdate', $this->session->userdata('userid'));
												$this->db->where('tkkd_id', $value['idKendali']);
												$this->db->update('trans_kartu_kendali_dokter');

												foreach($dataPelaksana as $keyPelaksana => $valuePelaksana) {
													if (!empty($valuePelaksana['MPG_KODE'])) {
														$persen = (int) $valuePelaksana['IS_PERSEN'];
														if ($persen != 1) {
															$persen = 0;
														}
														$diskon = (int) $valuePelaksana['DISKON'];
														if ($persen == 1) {
															if ($diskon > 100) {
																$diskon = 100;
															} else if ($diskon < 0) {
																$diskon = 0;
															}
														}
														$idPelaksana = $this->ora_get_sequence('SC_TRANS_PELAKSANA_PLY');
														$this->db->set('tpply_id', $idPelaksana, FALSE);
														$this->db->set('tpply_lastupdate', 'NOW()', FALSE);
														$this->db->set('tpply_userupdate', $this->session->userdata('userid'));
														$this->db->set('ref_frm_tnd_rftind_kd', $valuePelaksana['RFTIND_KODE']);
														$this->db->set('trn_plynn_psn_tppas_id', $idPelayanan, FALSE);
														$this->db->set('mst_peg_mpg_kode', $valuePelaksana['MPG_KODE']);
														$this->db->set('mst_peg_res_mpres_kode', $valuePelaksana['MPRES_KODE']);
														if ($valuePelaksana['MPG_KODE'] == $value['kodePelaksanaKendali'] AND !empty($value['kodeSupervisiKendali']) AND !empty($value['jenisSupervisiKendali'])) {
															$this->db->set('tpply_status_supervisi', '1');
															$this->db->set('mst_peg_mpg_kode_supervisi', $value['kodeSupervisiKendali']);
															$this->db->set('ref_jns_supervisi_rjsv_kode', $value['jenisSupervisiKendali']);
														} else {
															$this->db->set('tpply_status_supervisi', '0');
															$this->db->set('mst_peg_mpg_kode_supervisi', 'NULL', FALSE);
															$this->db->set('ref_jns_supervisi_rjsv_kode', 'NULL', FALSE);
														}
														$this->db->set('tpply_ispersen', $persen, FALSE);
														$this->db->set('tpply_diskon', $diskon, FALSE);
														$this->db->insert('trans_pelaksana_ply');

														$this->db->set('trans_pelaksana_ply_tpply_id', $idPelaksana, FALSE);
														$this->db->where('tpkk_id', $valuePelaksana['TPKK_ID']);
														$this->db->update('trans_plks_kartu_kendali');
													}
												}

												if ($this->db->trans_status() === TRUE) {
													$this->db->trans_commit();
													$tempStatus = TRUE;
													$tempMsg = 'Data berhasil disimpan.';
												} else {
													$this->db->trans_rollback();
													$tempMsg = 'Proses simpan database gagal.';
												}
											} else {
												$tempMsg = $cekFormasiPelaksana['msg'];
											}
										} else if ($dataPelaksana AND ($flagPresensiPelaksana OR $dataKendali['IS_VISIT'])) {
											$tempMsg = 'Formasi pada pelaksana kartu kendali tidak ditemukan.';
										} else if ($dataPelaksana) {
											$tempMsg = 'Pelaksana kartu kendali belum melakukan presensi pada waktu tindakan.';
										} else {
											$tempMsg = 'Pelaksana kartu kendali tidak ditemukan.';
										}
									} else {
										$this->db->trans_begin();
										$idPelayanan = $this->ora_get_sequence('SC_TRANS_PLY_PASIEN');
										$this->db->set('tppas_id', $idPelayanan, FALSE);
										$this->db->set('trans_kunj_pasien_tkpas_id', $dataKendali['TKPAS_ID'], FALSE);
										$this->db->set('tppas_noreg', $dataKendali['NOREG']);
										$this->db->set('tppas_nomr', $dataKendali['NOMR']);
										$this->db->set('mst_produk_mpro_kode', $dataKendali['MPRO_KODE']);
										$this->db->set('tppas_qty', $dataKendali['QTY'], FALSE);
										$this->db->set('tppas_tgl_ply', 'to_date(\'' . $dataKendali['TGL_PLY'] . '\', \'DD-MM-YYYY HH24:MI:SS\')', FALSE);
										$this->db->set('tppas_is_cito', $dataKendali['IS_CITO']);
										$this->db->set('tppas_harga', intval($tarif), FALSE);
										$this->db->set('mst_unit_instalasi_mins_kode', $dataKendali['MINS_KODE']);
										if (
                                                                                        (substr($dataKendali['NOREG'], 0, 2) == JNS_PLY_INAP OR $data['app'] == 'pelayanan_jadwal_operasi' OR substr($dataKendali['NOREG_ASAL'], 0, 2) == JNS_PLY_INAP)
                                                                                        AND !empty($dataKendali['TRRWT_ID'])
                                                                                ) {
											$this->db->set('trans_ruang_rawat_trrwt_id', $dataKendali['TRRWT_ID'], FALSE);											
										} else {
											$this->db->set('trans_ruang_rawat_trrwt_id', 'NULL', FALSE);
										}
										$this->db->set('tppas_lastupdate', 'NOW()', FALSE);
										$this->db->set('tppas_userupdate', $this->session->userdata('userid'));
										$this->db->set('tppas_insertdate', 'NOW()', FALSE);
										$this->db->set('tppas_userinsert', $this->session->userdata('userid'));
										$this->db->insert('trans_pelayanan_pasien');

										if (!empty($cekGasMedis)) {
											$newTransGas = array(
												':pTipe' => 'input',
												':pNoReg' => $dataKendali['NOREG'],
												':pNoMr' => $dataKendali['NOMR'],
												':pProdukKode' => $dataKendali['MPRO_KODE'],
												':pQty' => $dataKendali['QTY'],
												':pTglAwal' => dateInternational(explode(' ', $dataKendali['TGL_PLY'])[0]) . ' ' . explode(' ', $dataKendali['TGL_PLY'])[1],
												':pTglAkhir' => NULL,
												':pInstalasiKode' => $dataKendali['MINS_KODE'],
												':pTransRuangRawatId' => $dataKendali['TRRWT_ID'],
												':pKunjId' => $dataKendali['TKPAS_ID'],
												':pStatus' => '0',
												':pAlasanKode' => NULL,
												':pKodeGas' => '',
												':pKetBatal' => '',
												':pUserId' => $this->session->userdata('userid'),
												':pWna' => $data['isWna'],
												':pKelas' => $data['kelas'],
												':pTarif' => intval($tarif),
												':pIdPelayanan' => $idPelayanan,
												':retval' => ''
											);
											$simpanGasMedis = $this->insertDataGasMedis($newTransGas);
										}

										$this->db->set('trn_plynn_psn_tppas_id', $idPelayanan, FALSE);
										$this->db->set('tkkd_is_confirm', '1');
										$this->db->set('tkkd_confirmdate', 'NOW()', FALSE);
										$this->db->set('tkkd_userconfirm', $this->session->userdata('userid'));
										$this->db->set('tkkd_lastupdate', 'NOW()', FALSE);
										$this->db->set('tkkd_userupdate', $this->session->userdata('userid'));
										$this->db->where('tkkd_id', $value['idKendali']);
										$this->db->update('trans_kartu_kendali_dokter');
										if ($this->db->trans_status() === TRUE) {
											$this->db->trans_commit();
											$tempStatus = TRUE;
											$tempMsg = 'Data berhasil disimpan.';
										} else {
											$this->db->trans_rollback();
											$tempMsg = 'Proses simpan database gagal.';
										}
									}
								} else {
									$tempMsg = 'Tarif belum disetting.';
								}
							} else if ($dataKendali['IS_TIND_MANUAL'] == '1' AND !empty($value['kodeProduk'])) {
								$tarif = $this->getTarifTindakan($value['kodeProduk'], $data['isWna'], $dataKendali['IS_CITO'], $data['kelas'], $data['waktu']);
								if (!empty($tarif)) {
									$cekFormasiTindakan = $this->getFormasiTindakan($value['kodeProduk']);
									$cekGasMedis = $this->cekTindakanGasMedis($value['kodeProduk']);
									$dataPelaksana = $this->getPelaksanaTindakanKendali($value['idKendali']);
									if (!empty($cekFormasiTindakan) AND !empty($dataPelaksana)) {
										$flagPresensiPelaksana = $this->cekPresensiPelaksanaKartuKendali($value['idKendali']);
										if ($dataPelaksana AND ($flagPresensiPelaksana OR $dataKendali['IS_VISIT'])) {
											$cekFormasiPelaksana = $this->cekFormasiPelaksanaTindakanIrna($value['idKendali'], $value['kodeProduk']);
											if (!empty($cekFormasiPelaksana['status'])) {
												$this->db->trans_begin();
												$idPelayanan = $this->ora_get_sequence('SC_TRANS_PLY_PASIEN');
												$this->db->set('tppas_id', $idPelayanan, FALSE);
												$this->db->set('trans_kunj_pasien_tkpas_id', $dataKendali['TKPAS_ID'], FALSE);
												$this->db->set('tppas_noreg', $dataKendali['NOREG']);
												$this->db->set('tppas_nomr', $dataKendali['NOMR']);
												$this->db->set('mst_produk_mpro_kode', $value['kodeProduk']);
												$this->db->set('tppas_qty', $dataKendali['QTY'], FALSE);
												$this->db->set('tppas_tgl_ply', 'to_date(\'' . $dataKendali['TGL_PLY'] . '\', \'DD-MM-YYYY HH24:MI:SS\')', FALSE);
												$this->db->set('tppas_is_cito', $dataKendali['IS_CITO']);
												$this->db->set('tppas_harga', intval($tarif), FALSE);
												$this->db->set('mst_unit_instalasi_mins_kode', $dataKendali['MINS_KODE']);
												if (
                                                                                                        (substr($dataKendali['NOREG'], 0, 2) == JNS_PLY_INAP OR $data['app'] == 'pelayanan_jadwal_operasi' OR substr($dataKendali['NOREG_ASAL'], 0, 2) == JNS_PLY_INAP)
                                                                                                        AND !empty($dataKendali['TRRWT_ID'])
                                                                                                ) {
													$this->db->set('trans_ruang_rawat_trrwt_id', $dataKendali['TRRWT_ID'], FALSE);											
												} else {
													$this->db->set('trans_ruang_rawat_trrwt_id', 'NULL', FALSE);
												}
												$this->db->set('tppas_lastupdate', 'NOW()', FALSE);
												$this->db->set('tppas_userupdate', $this->session->userdata('userid'));
												$this->db->set('tppas_insertdate', 'NOW()', FALSE);
												$this->db->set('tppas_userinsert', $this->session->userdata('userid'));
												$this->db->insert('trans_pelayanan_pasien');

												if (!empty($cekGasMedis)) {
													$newTransGas = array(
														':pTipe' => 'input',
														':pNoReg' => $dataKendali['NOREG'],
														':pNoMr' => $dataKendali['NOMR'],
														':pProdukKode' => $value['kodeProduk'],
														':pQty' => $dataKendali['QTY'],
														':pTglAwal' => dateInternational(explode(' ', $dataKendali['TGL_PLY'])[0]) . ' ' . explode(' ', $dataKendali['TGL_PLY'])[1],
														':pTglAkhir' => NULL,
														':pInstalasiKode' => $dataKendali['MINS_KODE'],
														':pTransRuangRawatId' => $dataKendali['TRRWT_ID'],
														':pKunjId' => $dataKendali['TKPAS_ID'],
														':pStatus' => '0',
														':pAlasanKode' => NULL,
														':pKodeGas' => '',
														':pKetBatal' => '',
														':pUserId' => $this->session->userdata('userid'),
														':pWna' => $data['isWna'],
														':pKelas' => $data['kelas'],
														':pTarif' => intval($tarif),
														':pIdPelayanan' => $idPelayanan,
														':retval' => ''
													);
													$simpanGasMedis = $this->insertDataGasMedis($newTransGas);
												}

												$this->db->set('trn_plynn_psn_tppas_id', $idPelayanan, FALSE);
												$this->db->set('tkkd_is_confirm', '1');
												$this->db->set('tkkd_confirmdate', 'NOW()', FALSE);
												$this->db->set('tkkd_userconfirm', $this->session->userdata('userid'));
												$this->db->set('tkkd_lastupdate', 'NOW()', FALSE);
												$this->db->set('tkkd_userupdate', $this->session->userdata('userid'));
												$this->db->where('tkkd_id', $value['idKendali']);
												$this->db->update('trans_kartu_kendali_dokter');

												
												foreach($dataPelaksana as $keyPelaksana => $valuePelaksana) {
													if (!empty($valuePelaksana['MPG_KODE'])) {
														$persen = (int) $valuePelaksana['IS_PERSEN'];
														if ($persen != 1) {
															$persen = 0;
														}
														$diskon = (int) $valuePelaksana['DISKON'];
														if ($persen == 1) {
															if ($diskon > 100) {
																$diskon = 100;
															} else if ($diskon < 0) {
																$diskon = 0;
															}
														}
														$idPelaksana = $this->ora_get_sequence('SC_TRANS_PELAKSANA_PLY');
														$this->db->set('tpply_id', $idPelaksana, FALSE);
														$this->db->set('tpply_lastupdate', 'NOW()', FALSE);
														$this->db->set('tpply_userupdate', $this->session->userdata('userid'));
														$this->db->set('ref_frm_tnd_rftind_kd', $value['kodeFormasiPelaksanaKendali']);
														$this->db->set('trn_plynn_psn_tppas_id', $idPelayanan, FALSE);
														$this->db->set('mst_peg_mpg_kode', $valuePelaksana['MPG_KODE']);
														$this->db->set('mst_peg_res_mpres_kode', $valuePelaksana['MPRES_KODE']);
														if ($valuePelaksana['MPG_KODE'] == $value['kodePelaksanaKendali'] AND !empty($value['kodeSupervisiKendali']) AND !empty($value['jenisSupervisiKendali'])) {
															$this->db->set('tpply_status_supervisi', '1');
															$this->db->set('mst_peg_mpg_kode_supervisi', $value['kodeSupervisiKendali']);
															$this->db->set('ref_jns_supervisi_rjsv_kode', $value['jenisSupervisiKendali']);
														} else {
															$this->db->set('tpply_status_supervisi', '0');
															$this->db->set('mst_peg_mpg_kode_supervisi', 'NULL', FALSE);
															$this->db->set('ref_jns_supervisi_rjsv_kode', 'NULL', FALSE);
														}
														$this->db->set('tpply_ispersen', $persen, FALSE);
														$this->db->set('tpply_diskon', $diskon, FALSE);
														$this->db->insert('trans_pelaksana_ply');

														$this->db->set('trans_pelaksana_ply_tpply_id', $idPelaksana, FALSE);
														$this->db->where('tpkk_id', $valuePelaksana['TPKK_ID']);
														$this->db->update('trans_plks_kartu_kendali');
													}
												}

												if ($this->db->trans_status() === TRUE) {
													$this->db->trans_commit();
													$tempStatus = TRUE;
													$tempMsg = 'Data berhasil disimpan.';
												} else {
													$this->db->trans_rollback();
													$tempMsg = 'Proses simpan database gagal.';
												}
											} else {
												$tempMsg = $cekFormasiPelaksana['msg'];
											}
										} else if ($dataPelaksana) {
											$tempMsg = 'Pelaksana kartu kendali belum melakukan presensi pada waktu tindakan.';
										} else {
											$tempMsg = 'Pelaksana kartu kendali tidak ditemukan.';
										}
									} else {
										$this->db->trans_begin();
										$idPelayanan = $this->ora_get_sequence('SC_TRANS_PLY_PASIEN');
										$this->db->set('tppas_id', $idPelayanan, FALSE);
										$this->db->set('trans_kunj_pasien_tkpas_id', $dataKendali['TKPAS_ID'], FALSE);
										$this->db->set('tppas_noreg', $dataKendali['NOREG']);
										$this->db->set('tppas_nomr', $dataKendali['NOMR']);
										$this->db->set('mst_produk_mpro_kode', $value['kodeProduk']);
										$this->db->set('tppas_qty', $dataKendali['QTY'], FALSE);
										$this->db->set('tppas_tgl_ply', 'to_date(\'' . $dataKendali['TGL_PLY'] . '\', \'DD-MM-YYYY HH24:MI:SS\')', FALSE);
										$this->db->set('tppas_is_cito', $dataKendali['IS_CITO']);
										$this->db->set('tppas_harga', intval($tarif), FALSE);
										$this->db->set('mst_unit_instalasi_mins_kode', $dataKendali['MINS_KODE']);
										if (
                                                                                        (substr($dataKendali['NOREG'], 0, 2) == JNS_PLY_INAP OR $data['app'] == 'pelayanan_jadwal_operasi' OR substr($dataKendali['NOREG_ASAL'], 0, 2) == JNS_PLY_INAP)
                                                                                        AND !empty($dataKendali['TRRWT_ID'])
                                                                                ) {
											$this->db->set('trans_ruang_rawat_trrwt_id', $dataKendali['TRRWT_ID'], FALSE);											
										} else {
											$this->db->set('trans_ruang_rawat_trrwt_id', 'NULL', FALSE);
										}
										$this->db->set('tppas_lastupdate', 'NOW()', FALSE);
										$this->db->set('tppas_userupdate', $this->session->userdata('userid'));
										$this->db->set('tppas_insertdate', 'NOW()', FALSE);
										$this->db->set('tppas_userinsert', $this->session->userdata('userid'));
										$this->db->insert('trans_pelayanan_pasien');

										if (!empty($cekGasMedis)) {
											$newTransGas = array(
												':pTipe' => 'input',
												':pNoReg' => $dataKendali['NOREG'],
												':pNoMr' => $dataKendali['NOMR'],
												':pProdukKode' => $value['kodeProduk'],
												':pQty' => $dataKendali['QTY'],
												':pTglAwal' => dateInternational(explode(' ', $dataKendali['TGL_PLY'])[0]) . ' ' . explode(' ', $dataKendali['TGL_PLY'])[1],
												':pTglAkhir' => NULL,
												':pInstalasiKode' => $dataKendali['MINS_KODE'],
												':pTransRuangRawatId' => $dataKendali['TRRWT_ID'],
												':pKunjId' => $dataKendali['TKPAS_ID'],
												':pStatus' => '0',
												':pAlasanKode' => NULL,
												':pKodeGas' => '',
												':pKetBatal' => '',
												':pUserId' => $this->session->userdata('userid'),
												':pWna' => $data['isWna'],
												':pKelas' => $data['kelas'],
												':pTarif' => intval($tarif),
												':pIdPelayanan' => $idPelayanan,
												':retval' => ''
											);
											$simpanGasMedis = $this->insertDataGasMedis($newTransGas);
										}

										$this->db->set('trn_plynn_psn_tppas_id', $idPelayanan, FALSE);
										$this->db->set('tkkd_is_confirm', '1');
										$this->db->set('tkkd_confirmdate', 'NOW()', FALSE);
										$this->db->set('tkkd_userconfirm', $this->session->userdata('userid'));
										$this->db->set('tkkd_lastupdate', 'NOW()', FALSE);
										$this->db->set('tkkd_userupdate', $this->session->userdata('userid'));
										$this->db->where('tkkd_id', $value['idKendali']);
										$this->db->update('trans_kartu_kendali_dokter');
										if ($this->db->trans_status() === TRUE) {
											$this->db->trans_commit();
											$tempStatus = TRUE;
											$tempMsg = 'Data berhasil disimpan.';
										} else {
											$this->db->trans_rollback();
											$tempMsg = 'Proses simpan database gagal.';
										}
									}
								} else {
									$tempMsg = 'Tarif belum disetting.';
								}
							}
						} else {
							$tempMsg = $dataKendali['PESAN'];
						}
						$result[] = array('idKendali' => $value['idKendali'], 'status' => $tempStatus, 'msg' => $tempMsg);
					}
				}
			}
		}
		return $result;
	}

	public function cekStatusBayarLunas($kodeKunjungan) {
		if($kodeKunjungan){
			$kodeStatusBayarLunas = STATUS_PASIEN_LUNAS;
			$kodePelayananRawatJalan = JNS_PLY_JALAN;
			$query = $this->db->query("
				SELECT
				TSKPAS.TSKPAS_NOREG,
				TSKPAS.TSKPAS_NOMR,
				TSKPAS.REF_STATUS_KUNJ_KODE_BYR
				FROM TRANS_STATUS_KUNJ_PASIEN TSKPAS
				JOIN TRANS_KUNJ_PASIEN TKPAS ON TKPAS.TKPAS_NOREG = TSKPAS.TSKPAS_NOREG
				WHERE TKPAS.TKPAS_ID = $kodeKunjungan
				AND TSKPAS.REF_STATUS_KUNJ_KODE_BYR = '$kodeStatusBayarLunas'
				AND NOT TKPAS.REF_JENIS_PELAYANAN_RJPLY_KODE = '$kodePelayananRawatJalan'
				");
			$result = $query->result_array();
		}
		if (!empty($result)) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function getFormasiTindakan($mproKode) {
		$query = $this->db->query("
			SELECT MPRO.REF_FRM_TND_RFTIND_KD RFTIND_KODE
			FROM MST_PRODUK MPRO
			WHERE MPRO_KODE = '$mproKode'
		");
		$result = $query->row_array();
		return $result['RFTIND_KODE'];
	}

	public function cekTindakanGasMedis($mproKode) {
		$query = $this->db->query("
			SELECT MPRO.MPRO_KODE
			FROM MST_PRODUK MPRO
			WHERE MPRO.MPRO_TIPE_TIND = '8'
				AND MPRO.MPRO_KODE = '$mproKode'
		");
		$result = $query->row_array();
		return $result['MPRO_KODE'];
	}

	public function getKartuKendaliIrna($params = array()) {
		$response = array(
			'status' => FALSE,
			'msg' => "Tidak ditemukan data dg parameter yang dikirim.",
			'data' => array()
		);
		$kodeKunjungan = $params['kodeKunjungan'];
		if (empty($kodeKunjungan)) {
			return $response;
		}

		$clauseJoinPelayananJadwalOperasi = "";
		$app = $params['app'];
		if ($app == 'pelayanan_jadwal_operasi') {
			$query_perujuk = $this->db->query("
				SELECT TWOPR.TRANS_KUNJ_PASIEN_TKPAS_ID TKPAS_ID
				FROM TRANS_WO_OPERASI TWOPR
				JOIN TRANS_KUNJ_PASIEN TKPAS ON TKPAS.TKPAS_NOREG = TWOPR.TWOPR_NOREG_TUJUAN
					AND TKPAS.TKPAS_ID = $kodeKunjungan
					AND TKPAS.TKPAS_ISBATAL = '0'
				WHERE TWOPR.TWOPR_IS_BATAL = '0'
			");
			$result_perujuk = $query_perujuk->row_array();
			if (!empty($result_perujuk)) {
				if (!empty($result_perujuk['TKPAS_ID'])) {
					$kodeKunjungan = $result_perujuk['TKPAS_ID'];
				}
			}
			if (!empty($params['kodeWo'])) {
				$kodeWo = $params['kodeWo'];
				$clauseJoinPelayananJadwalOperasi = "
					JOIN TRANS_EMR_LAPORAN_OPERASI TELO ON TELO.TELO_ID = TKKD.TR_EMR_LAP_OPERASI_TELO_ID
					JOIN TRANS_WO_OPERASI TWOPR ON TWOPR.TWOPR_ID = TELO.TRANS_WO_OPERASI_TWOPR_ID
						AND TWOPR.TWOPR_ID = $kodeWo
				";
			}
		}

		$clauseTeloId = "";
		if ($app == 'pelayanan_irj' OR $app == 'pelayanan_irna' OR $app == 'pelayanan_ird') {
			$clauseTeloId = "AND TKKD.TR_EMR_LAP_OPERASI_TELO_ID IS NULL";
		}

		$selectNamaFoto = '';
		$groupNamaFoto = '';
		$clauseIdKartuKendali = '';
		if (!empty($params['id']) AND $params['id'] != '') {
			$selectNamaFoto = ',TKKD.TKKD_FOTO_LOG FOTO_LOG, TKKD.TKKD_FOTO_LOG_2 FOTO_LOG_2';
			$id = $params['id'];
			$clauseIdKartuKendali = "AND TKKD.TKKD_ID = $id";
			$groupNamaFoto = ',TKKD.TKKD_FOTO_LOG, TKKD.TKKD_FOTO_LOG_2';
		}

		$query = $this->db->query("
			SELECT TKKD.TKKD_ID AS TR_ID_KARTU_KENDALI
				,TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID AS KODE_KUNJUNGAN
				,TKKD.TKKD_NOREG AS NOREG
				,TKKD.TKKD_NOMR AS NOMR
				,COALESCE(TKKD.MST_PRODUK_MPRO_KODE, TPPAS.MST_PRODUK_MPRO_KODE) AS KODE_PRODUK
				,MPRO.MPRO_NAMA AS NAMA_PRODUK
				,TKKD.TKKD_QTY AS QTY
				,TO_CHAR(TKKD.TKKD_TGL_PLY, 'DD-MM-YYYY HH24:MI') AS TGL_PLY
				,TKKD.REF_JENIS_PELAYANAN_RJPLY_KODE AS KODE_JENIS_PLY
				,TKKD.MST_UNIT_INSTALASI_MINS_KODE AS KODE_UNIT_INSTALASI
				,MUI.MINS_NAMA AS NAMA_UNIT_INSTALASI
				,TKKD.TRANS_RUANG_RAWAT_TRRWT_ID AS KODE_RUANG_RAWAT
				,TKKD.TKKD_IS_CONFIRM AS STATUS_CONFIRM
				,TKKD.TRN_PLYNN_PSN_TPPAS_ID AS TR_ID_PELAYANAN
				,TKKD.TKKD_CONFIRMDATE AS TGL_CONFIRM
				,TKKD.TKKD_USERCONFIRM AS USER_CONFIRM
				,TKKD.TKKD_IS_TIND_MANUAL AS STATUS_TINDAKAN_MANUAL
				,TKKD.TKKD_NAMA_TINDAKAN AS NAMA_TINDAKAN_MANUAL
				,TKKD.TKKD_IS_CITO AS STATUS_CITO
				,TKKD.TKKD_IS_BATAL AS STATUS_BATAL
				,TKKD.TKKD_KET_BATAL AS KETERANGAN_BATAL
				,TKKD.TKKD_BATALDATE AS TGL_BATAL
				-- ,MDP.MDPLY_NAMA AS NAMA_DIVISI
				,MPRO.REF_KLAS_TIND_RKTIND_KODE AS KODE_KLASIFIKASI
				,RKT.RKTIND_NAMA AS NAMA_KLASIFIKASI
				,TPPAS.TPPAS_HARGA AS HARGA
				,TRIM(STRING_AGG((CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ' AND NOT MP.MPG_GELAR_DEPAN = '-') THEN MP.MPG_GELAR_DEPAN END ||
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ' AND NOT MP.MPG_GELAR_DEPAN = '-') THEN ' ' END ||
					INITCAP(MP.MPG_NAMA) ||
					CASE WHEN (MP.MPG_GELAR_BELAKANG IS NOT NULL AND NOT MP.MPG_GELAR_BELAKANG = ' ' AND NOT MP.MPG_GELAR_BELAKANG = '-') THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END)::TEXT, ';' ORDER BY MP.MPG_NAMA)) || ';' || 
					NULL::TEXT AS NAMA_PELAKSANA
				,STRING_AGG(TPKK.MST_PEG_MPG_KODE::TEXT, '|' ORDER BY TPKK.TPKK_ID) AS KODE_PELAKSANA
				,CASE WHEN TKKD.TKKD_FOTO_LOG IS NOT NULL THEN '1' ELSE '0' END AS IS_FOTO
				,CASE WHEN TKKD.TKKD_FOTO_LOG IS NOT NULL AND TKKD.TKKD_FOTO_LOG_2 IS NOT NULL  THEN '2' WHEN TKKD.TKKD_FOTO_LOG IS NOT NULL THEN '1' ELSE '0' END AS JENIS_FOTO
				,MPRO.MPRO_TIPE_TIND AS TIPE_TIND
				,TPKK.MST_PEG_MPG_KODE_SUPERVISI MPG_KODE_SUPERVISI
				,TPKK.REF_JNS_SUPERVISI_RJSV_KODE RJSV_KODE
				,TRIM(STRING_AGG(CASE WHEN MP_SUPERVISI.MPG_NAMA IS NOT NULL THEN MP_SUPERVISI.MPG_GELAR_DEPAN || ' ' || MP_SUPERVISI.MPG_NAMA || ', ' || MP_SUPERVISI.MPG_GELAR_BELAKANG ELSE '' END::TEXT, ';' ORDER BY MP_SUPERVISI.MPG_NAMA)) AS NAMA_SUPERVISI
				$selectNamaFoto
			FROM TRANS_KARTU_KENDALI_DOKTER TKKD
			$clauseJoinPelayananJadwalOperasi
			LEFT JOIN TRANS_PELAYANAN_PASIEN TPPAS ON TPPAS.TPPAS_ID = TKKD.TRN_PLYNN_PSN_TPPAS_ID
			LEFT JOIN TRANS_PELAKSANA_PLY TPPLY ON TPPLY.TRN_PLYNN_PSN_TPPAS_ID = TPPAS.TPPAS_ID AND TPPLY.TPPLY_STATUS_SUPERVISI = '1'
			LEFT JOIN MST_PEGAWAI MP_SUPERVISI ON MP_SUPERVISI.MPG_KODE = TPPLY.MST_PEG_MPG_KODE_SUPERVISI
			LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_KODE = TKKD.MST_UNIT_INSTALASI_MINS_KODE
			LEFT JOIN TRANS_DIVISI_PASIEN TDP ON TDP.TRANS_KUNJ_PAS_TKPAS_ID = TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID
			-- LEFT JOIN MST_DIVISI_PELAYANAN MDP ON MDP.MDPLY_KODE = TDP.MST_DIV_PLY_MDPLY_KODE
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = COALESCE(TKKD.MST_PRODUK_MPRO_KODE, TPPAS.MST_PRODUK_MPRO_KODE)
			LEFT JOIN REF_KLASIFIKASI_TINDAKAN RKT ON RKT.RKTIND_KODE = MPRO.REF_KLAS_TIND_RKTIND_KODE
			LEFT JOIN TRANS_PLKS_KARTU_KENDALI TPKK ON TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID = TKKD.TKKD_ID AND TPKK.TPKK_IS_BATAL = '0'
			LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPKK.MST_PEG_MPG_KODE
			----LEFT JOIN MST_PEG_RESIDENT MPR ON MPR.MPRES_KODE = TPKK.MST_PEG_RESIDENT_MPRES_KODE
			WHERE TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID = $kodeKunjungan
				$clauseIdKartuKendali
				$clauseTeloId
			GROUP BY TKKD.TKKD_ID
				,TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID
				,TKKD.TKKD_NOREG
				,TKKD.TKKD_NOMR
				,COALESCE(TKKD.MST_PRODUK_MPRO_KODE, TPPAS.MST_PRODUK_MPRO_KODE)
				,MPRO.MPRO_NAMA
				,TKKD.TKKD_QTY
				,TKKD.TKKD_TGL_PLY
				,TKKD.REF_JENIS_PELAYANAN_RJPLY_KODE
				,TKKD.MST_UNIT_INSTALASI_MINS_KODE
				,MUI.MINS_NAMA
				,TKKD.TRANS_RUANG_RAWAT_TRRWT_ID
				,TKKD.TKKD_IS_CONFIRM
				,TKKD.TRN_PLYNN_PSN_TPPAS_ID
				,TKKD.TKKD_CONFIRMDATE
				,TKKD.TKKD_USERCONFIRM
				,TKKD.TKKD_IS_TIND_MANUAL
				,TKKD.TKKD_NAMA_TINDAKAN
				,TKKD.TKKD_IS_CITO
				,TKKD.TKKD_IS_BATAL
				,TKKD.TKKD_KET_BATAL
				,TKKD.TKKD_BATALDATE
				-- ,MDP.MDPLY_NAMA
				,MPRO.REF_KLAS_TIND_RKTIND_KODE
				,RKT.RKTIND_NAMA
				,TPPAS.TPPAS_HARGA
				,(CASE WHEN TKKD.TKKD_FOTO_LOG IS NOT NULL THEN '1' ELSE '0' END)
				,(CASE WHEN TKKD.TKKD_FOTO_LOG IS NOT NULL AND TKKD.TKKD_FOTO_LOG_2 IS NOT NULL  THEN '2' WHEN TKKD.TKKD_FOTO_LOG IS NOT NULL THEN '1' ELSE '0' END )
				,MPRO.MPRO_TIPE_TIND
				,TPKK.MST_PEG_MPG_KODE_SUPERVISI
				,TPKK.REF_JNS_SUPERVISI_RJSV_KODE
				$groupNamaFoto
			ORDER BY TKKD.TKKD_TGL_PLY
		");

		if($query->num_rows() > 0) {
			$response['status'] = TRUE;
			$response['msg'] = "";
			$response['data'] = $query->result_array();
		}

		return $response;
	}

	public function cekKartuKendaliIrna($idKunjungan) {
		$query = $this->db->query("
			SELECT
				TKKD.TKKD_ID,
				TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID TKPAS_ID,
				TKKD.TKKD_NOREG NOREG,
				TKKD.TKKD_NOMR NOMR,
				TKKD.MST_PRODUK_MPRO_KODE MPRO_KODE,
				TKKD.TRN_PLYNN_PSN_TPPAS_ID TPPAS_ID,
				TKKD.TKKD_IS_BATAL IS_BATAL
			FROM TRANS_KARTU_KENDALI_DOKTER TKKD
			WHERE TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID = $idKunjungan
				AND TKKD.TKKD_IS_BATAL = '0'
				AND TKKD.TRN_PLYNN_PSN_TPPAS_ID IS NULL
		");
		if ($query->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function getSettingFtp($namaFungsi) {
		$query = $this->db->query("
			SELECT
				SFSSERV.SFSSERV_LOKASI_SERVER,
				SFSSERV.SFSSERV_USERNAME,
				SFSSERV.SFSSERV_PASSWORD,
				SFSSERV.SFSSERV_PORT,
				SFSSERV.SFSSERV_FOLDER
			FROM SET_FILE_SHARING_SERVER SFSSERV
			WHERE SFSSERV.SFSSERV_ISAKTIF = '1'
			AND lower(SFSSERV.SFSSERV_NAMA_FUNGSI) = lower('$namaFungsi')
		");
		$result = $query->row_array();
		return $result;
	}

	public function getPelaksanaKendaliIrna($tkkdId, $inputMproKode) {
		$result = array(
			'kartuKendali' => array(),
			'pelaksana' => array(),
			'formasi' => array()
		);
		$queryKartuKendali = $this->db->query("
			SELECT
				TKKD.TKKD_ID,
				TKKD.TRANS_KUNJ_PASIEN_TKPAS_ID TKPAS_ID,
				TKKD.MST_PRODUK_MPRO_KODE MPRO_KODE,
				TKKD.MST_UNIT_INSTALASI_MINS_KODE MINS_KODE,
				to_char(TKKD.TKKD_TGL_PLY, 'DD-MM-YYYY HH24:MI') TGL_PLY,
				MPRO.MPRO_NAMA,
				MPRO.REF_FRM_TND_RFTIND_KD RFTIND_KODE
			FROM TRANS_KARTU_KENDALI_DOKTER TKKD
			LEFT JOIN MST_PRODUK MPRO ON MPRO.MPRO_KODE = TKKD.MST_PRODUK_MPRO_KODE
			WHERE TKKD_ID = $tkkdId
		");
		$result['kartuKendali'] = $queryKartuKendali->row_array();
		if (!$result['kartuKendali']['MPRO_KODE'] AND $inputMproKode) {
			$queryInputTindakan = $this->db->query("
				SELECT
					MPRO.MPRO_KODE,
					MPRO.MPRO_NAMA,
					MPRO.REF_FRM_TND_RFTIND_KD RFTIND_KODE
				FROM MST_PRODUK MPRO
				WHERE MPRO.MPRO_KODE = '$inputMproKode'
			");
			$inputTindakan = $queryInputTindakan->row_array();
			$result['kartuKendali']['MPRO_KODE'] = $inputTindakan['MPRO_KODE'];
			$result['kartuKendali']['MPRO_NAMA'] = $inputTindakan['MPRO_NAMA'];
			$result['kartuKendali']['RFTIND_KODE'] = $inputTindakan['RFTIND_KODE'];
		}
		if ($result['kartuKendali']) {
			$queryPelaksana = $this->db->query("
				SELECT
					TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID TKKD_ID,
					TPKK.TPKK_ID,
					TPKK.MST_PEG_MPG_KODE MPG_KODE,
					MPG.MPG_NAMA,
					TPKK.MST_PEG_RESIDENT_MPRES_KODE MPRES_KODE,
					NULL::TEXT MPRES_NAMA,
					NULL::TEXT MSMF_KODE,
					TPKK.REF_FRM_TND_RFTIND_KD RFTIND_KODE,
					TPKK.TPKK_IS_SUPERVISI IS_SUPERVISI,
					TPKK.MST_PEG_MPG_KODE_SUPERVISI MPG_KODE_SUPERVISI,
					CASE WHEN TPKK.TPKK_ISPERSEN = '1' THEN TPKK.TPKK_DISKON END AS DISKON
				FROM TRANS_PLKS_KARTU_KENDALI TPKK
				--LEFT JOIN MST_PEG_RESIDENT MPRES ON MPRES.MPRES_KODE = TPKK.MST_PEG_RESIDENT_MPRES_KODE
				LEFT JOIN MST_PEGAWAI MPG ON MPG.MPG_KODE = TPKK.MST_PEG_MPG_KODE
				WHERE TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID = $tkkdId
					AND COALESCE(TPKK.TPKK_IS_BATAL, '0') = '0'
				ORDER BY TPKK.TPKD_LASTUPDATE DESC
			");
			$result['pelaksana'] = $queryPelaksana->row_array();
			if ($result['pelaksana']['MPG_KODE']) {
				$kodePegawai = $result['pelaksana']['MPG_KODE'];
				$queryPelaksanaFormasiAll = $this->db->query("
					SELECT
						MFDR.REF_FORMASI_TIND_RFTIND_KODE RFTIND_KODE,
						RFTIND.RFTIND_NAMA RFTIND_NAMA
					FROM MAP_FORMASI_DKT MFDR
					JOIN REF_FORMASI_TINDAKAN RFTIND ON RFTIND.RFTIND_KODE = MFDR.REF_FORMASI_TIND_RFTIND_KODE
					WHERE MFDR.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
				");
				$result['pelaksana']['formasiAll'] = $queryPelaksanaFormasiAll->result_array();
			}
		}
		if ($result['kartuKendali']['RFTIND_KODE']) {
			$arrFormasi = explode('|', $result['kartuKendali']['RFTIND_KODE']);
			$addWhereFormasi = "WHERE RFTIND.RFTIND_KODE IN ('" . implode("', '", $arrFormasi) . "')";
			$queryFormasi = $this->db->query("
				SELECT
					RFTIND.RFTIND_KODE,
					RFTIND.RFTIND_NAMA,
					RFTIND.RFTIND_IS_RESIDEN IS_RESIDEN
				FROM REF_FORMASI_TINDAKAN RFTIND
				$addWhereFormasi
			");
			$result['formasi'] = $queryFormasi->result_array();
		}
		return $result;
	}

	public function cekFormasiPelaksanaTindakanIrna($tkkdId, $mproKode) {
		$result = array(
			'status' => FALSE,
			'msg' => ''
		);
		$queryTindakan = $this->db->query("
			SELECT
				MPRO.MPRO_KODE,
				MPRO.MPRO_NAMA,
				MPRO.REF_FRM_TND_RFTIND_KD RFTIND_KODE
			FROM MST_PRODUK MPRO
			WHERE MPRO.MPRO_KODE = '$mproKode'
		");
		$tindakan = $queryTindakan->row_array();
		$arrFormasiTindakan = explode('|', $tindakan['RFTIND_KODE']);
		$clauseNamaFormasiTindakan = "WHERE RFTIND_KODE IN ('" . implode("', '", $arrFormasiTindakan) . "')";
		$queryNamaFormasiTindakan = $this->db->query("
			SELECT
				STRING_AGG(RFTIND.RFTIND_NAMA::TEXT, '/' ORDER BY RFTIND.RFTIND_KODE) AS NAMA_FORMASI_TINDAKAN
			FROM REF_FORMASI_TINDAKAN RFTIND
			$clauseNamaFormasiTindakan
		");
		$namaFormasiTindakan = $queryNamaFormasiTindakan->row_array()['NAMA_FORMASI_TINDAKAN'];

		if ($tindakan['RFTIND_KODE']) {
			$queryAdaTidakPelaksana = $this->db->query("
				SELECT TPKK.TPKK_ID
				FROM TRANS_PLKS_KARTU_KENDALI TPKK
				WHERE TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID = $tkkdId
					AND TPKK.TPKK_IS_BATAL = '0'
			");
			$adaTidakPelaksana = $queryAdaTidakPelaksana->result_array();
			if ($adaTidakPelaksana) {
				$clauseFormasiTindakan = ",max(CASE WHEN TPKK.REF_FRM_TND_RFTIND_KD IN ('" . implode("', '", $arrFormasiTindakan) . "') THEN '1' ELSE '0' END) MEMENUHI";
				$clauseFormasiTindakanMap = ",max(CASE WHEN MFDR.REF_FORMASI_TIND_RFTIND_KODE IN ('" . implode("', '", $arrFormasiTindakan) . "') THEN '1' ELSE '0' END) MEMENUHI_MAP_DOKTER";
				$queryPelaksana = $this->db->query("
					SELECT 
						TPKK.TPKK_ID
						,TPKK.MST_PEG_MPG_KODE
						$clauseFormasiTindakan
						$clauseFormasiTindakanMap
					FROM TRANS_PLKS_KARTU_KENDALI TPKK
					LEFT JOIN MAP_FORMASI_DKT MFDR ON MFDR.MST_PEGAWAI_MPG_KODE = TPKK.MST_PEG_MPG_KODE
					WHERE TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID = $tkkdId
						AND TPKK.TPKK_IS_BATAL = '0'
					GROUP BY TPKK.TPKK_ID, TPKK.MST_PEG_MPG_KODE
				");
				$pelaksana = $queryPelaksana->result_array();
				$flagMemenuhi = TRUE;
				foreach ($pelaksana as $value) {
					if ($value['MEMENUHI'] == '0' AND $value['MEMENUHI_MAP_DOKTER'] == '0') {
						$flagMemenuhi = FALSE;
					}
				}
				if (empty($pelaksana)) {
					$flagMemenuhi = FALSE;
				}
				if ($flagMemenuhi) {
					$result['status'] = TRUE;
				} else {
					$result['status'] = FALSE;
					$result['msg'] = 'Terdapat pelaksana yang tidak memiliki formasi yang disyaratkan.<br>Tindakan <b>' . $tindakan['MPRO_NAMA'] . '</b> hanya dapat dilakukan oleh <b>' . $namaFormasiTindakan . '</b>';
				}
			} else {
				$result['status'] = TRUE;
			}
		} else {
			$result['status'] = TRUE;
		}
		return $result;
	}

	public function cekPresensiPelaksanaKartuKendali($tkkdId) {
		/* 2024-08-06 cek presensi untuk kartu kendali operasi, ambil unit noreg operasinya
		$query = $this->db->query("
			SELECT
				CASE WHEN count(*) = 0 THEN 1 ELSE 0 END AS PRESENSI
			FROM (
				SELECT
					TPKK.MST_PEG_MPG_KODE,
					max(CASE WHEN TK.MST_PEG_MPG_KODE IS NOT NULL AND TVK.TVK_ID IS NULL THEN 0 ELSE 1 END) PRESENSI
				FROM TRANS_PLKS_KARTU_KENDALI TPKK
				JOIN TRANS_KARTU_KENDALI_DOKTER TKKD ON TKKD.TKKD_ID = TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID
			    LEFT JOIN (
			        SELECT 
			            ROW_NUMBER() OVER (PARTITION BY MST_PEG_MPG_KODE ORDER BY TKTK_ID DESC) RN,
			            SUB_TK.MST_PEG_MPG_KODE,
			            SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
			        FROM TRANS_KETENAGAKERJAAN SUB_TK
			        JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
			        WHERE RJK.RJKTK_KEL_KETENAGAKERJAAN IN ('4', '5', '6', '7', '8')
			    ) TK ON TK.MST_PEG_MPG_KODE = TPKK.MST_PEG_MPG_KODE AND TK.RN = 1
			    LEFT JOIN TRANS_VALIDASI_KEDATANGAN TVK ON TVK.MST_PEGAWAI_MPG_KODE = TPKK.MST_PEG_MPG_KODE
					AND TKKD.TKKD_TGL_PLY BETWEEN (TVK.TVK_TANGGAL_DATANG - INTERVAL '2' HOUR) AND (TVK.TVK_TANGGAL_DATANG + INTERVAL '10' HOUR)
					AND TVK.MST_UNIT_INSTALASI_MINS_KODE = TKKD.MST_UNIT_INSTALASI_MINS_KODE
				WHERE TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID = $tkkdId
					AND COALESCE(TPKK.TPKK_IS_BATAL, '0') = '0'
				GROUP BY TPKK.MST_PEG_MPG_KODE
			) TBL
			WHERE TBL.PRESENSI = 0
		"); */
		if (!VERIF_KARTU_KENDALI_CEK_PRESENSI) {
			return TRUE;
		}
		$query = $this->db->query("
			SELECT
				CASE WHEN count(*) = 0 THEN 1 ELSE 0 END AS PRESENSI
			FROM (
				SELECT
					TPKK.MST_PEG_MPG_KODE,
					max(CASE WHEN TK.MST_PEG_MPG_KODE IS NOT NULL AND TVK.TVK_ID IS NULL THEN 0 ELSE 1 END) PRESENSI
				FROM TRANS_PLKS_KARTU_KENDALI TPKK
				JOIN TRANS_KARTU_KENDALI_DOKTER TKKD ON TKKD.TKKD_ID = TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID
				LEFT JOIN (
					SELECT
						SUB_TKKD.TKKD_ID,
						SUB_TELO.TELO_ID,
						SUB_TWOPR.TWOPR_ID,
						SUB_TWOPR.TWOPR_NOREG_TUJUAN NOREG_OPERASI,
						SUB_TKPAS.MST_UNIT_INSTALASI_MINS_KODE MINS_OPERASI
					FROM TRANS_KARTU_KENDALI_DOKTER SUB_TKKD
					JOIN TRANS_EMR_LAPORAN_OPERASI SUB_TELO ON SUB_TELO.TELO_ID = SUB_TKKD.TR_EMR_LAP_OPERASI_TELO_ID
					JOIN TRANS_WO_OPERASI SUB_TWOPR ON SUB_TWOPR.TWOPR_ID = SUB_TELO.TRANS_WO_OPERASI_TWOPR_ID
					JOIN TRANS_KUNJ_PASIEN SUB_TKPAS ON SUB_TKPAS.TKPAS_NOREG = SUB_TWOPR.TWOPR_NOREG_TUJUAN
					WHERE SUB_TKKD.TKKD_ID = $tkkdId
				) TBL_OPERASI ON TBL_OPERASI.TKKD_ID = TKKD.TKKD_ID
			    LEFT JOIN (
			        SELECT 
			            ROW_NUMBER() OVER (PARTITION BY MST_PEG_MPG_KODE ORDER BY TKTK_ID DESC) RN,
			            SUB_TK.MST_PEG_MPG_KODE,
			            SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
			        FROM TRANS_KETENAGAKERJAAN SUB_TK
			        JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = SUB_TK.REF_JNS_TNGKRJ_RJKTK_KODE
			        WHERE RJK.RJKTK_KEL_KETENAGAKERJAAN IN ('4', '5', '6', '7', '8')
			    ) TK ON TK.MST_PEG_MPG_KODE = TPKK.MST_PEG_MPG_KODE AND TK.RN = 1
			    LEFT JOIN TRANS_VALIDASI_KEDATANGAN TVK ON TVK.MST_PEGAWAI_MPG_KODE = TPKK.MST_PEG_MPG_KODE
					AND TKKD.TKKD_TGL_PLY BETWEEN (TVK.TVK_TANGGAL_DATANG - INTERVAL '2' HOUR) AND (TVK.TVK_TANGGAL_DATANG + INTERVAL '10' HOUR)
					AND ((TKKD.TR_EMR_LAP_OPERASI_TELO_ID IS NULL AND TVK.MST_UNIT_INSTALASI_MINS_KODE = TKKD.MST_UNIT_INSTALASI_MINS_KODE)
						OR (TKKD.TR_EMR_LAP_OPERASI_TELO_ID IS NOT NULL AND TVK.MST_UNIT_INSTALASI_MINS_KODE = TBL_OPERASI.MINS_OPERASI))
				WHERE TPKK.TRANS_KARTU_KEND_DKT_TKKD_ID = $tkkdId
					AND COALESCE(TPKK.TPKK_IS_BATAL, '0') = '0'
				GROUP BY TPKK.MST_PEG_MPG_KODE
			) TBL
			WHERE TBL.PRESENSI = 0
		");
		$result = $query->row_array();
		if ($result['PRESENSI'] == '1') {
			return TRUE;
		} else {
			return FALSE;
		}
	}
        
        /**
         * <p>DATA DETAIL PAKET TINDAKAN</p>
         */
        function loadDataDetailPaket($post) {
            
            $query = $this->db->query("
                SELECT
                    TRIM(MPTRCB_ID) AS ID_MAP
                    ,(SELECT MPTRS_NAMA FROM MST_PAKET_TINDAKAN_RS WHERE MPTRS_KODE = MST_PAKET_TIND_RS_MPTRS_KODE) AS NAMA_PAKET
                    ,COALESCE(REF_KELAS_RKLS_KODE,'') AS KODE_KELAS
                    ,COALESCE((SELECT RKLS_NAMA FROM REF_KELAS WHERE RKLS_KODE = REF_KELAS_RKLS_KODE),'Semua Kelas') AS NAMA_KELAS
                    ,COALESCE(MPTRCB_BIAYA_PAKET_TOTAL,0) AS TOT_PAKET
                    ,COALESCE(MPTRCB_BIAYA_PAKET_TINDAKAN,0) AS TIND
                    ,COALESCE(MPTRCB_BIAYA_PAKET_FARMASI,0) AS FARM
                    ,COALESCE(MPTRCB_BIAYA_PAKET_PENUNJANG,0) AS PENJ
                    ,COALESCE(MPTRCB_BIAYA_PAKET_AKOMODASI,0) AS AKO
                    ,COALESCE(MPTRCB_TOTAL_JS,0) AS TOT_JS
                    ,COALESCE(MPTRCB_TOTAL_JP,0) AS TOT_JP
                    ,COALESCE(MPTRCB_STANDAR_LOS,0) AS LOS
                FROM MAP_PAKET_TIND_RS_CB
                WHERE MST_PAKET_TIND_RS_MPTRS_KODE = '" . $post['kodePaket'] . "'
                AND REF_CARA_BAYAR_RCB_KODE = '" . $post['caraBayar'] . "'
                AND (SELECT TKPAS_TGL_REG FROM TRANS_KUNJ_PASIEN WHERE TKPAS_ID = " . $post['idKunj'] . ") BETWEEN MPTRCB_TANGGAL_AWAL AND MPTRCB_TANGGAL_AKHIR
                ORDER BY TO_NUMBER(MPTRCB_ID)
            ");
            
            $arr = array();
            foreach ($query->result() as $row) {
                $row->TOT_PAKET = number_format($row->TOT_PAKET, 0, '', '.');
                $row->TIND = number_format($row->TIND, 0, '', '.');
                $row->FARM = number_format($row->FARM, 0, '', '.');
                $row->PENJ = number_format($row->PENJ, 0, '', '.');
                $row->AKO = number_format($row->AKO, 0, '', '.');
                $row->TOT_JS = number_format($row->TOT_JS, 0, '', '.');
                $row->TOT_JP = number_format($row->TOT_JP, 0, '', '.');
                $row->LOS = number_format($row->LOS, 0, '', '.');
                
                $arr[] = $row;
            }
            return $arr;
        }

        /**
         * <p>DATA DETAIL ADJUSTMENT PAKET</p>
         */
        function loadDataAdjustPaket($idKunj) {
            
            $query = $this->db->query("
                SELECT
                    COUNT(TH.TRANS_PLYPAS_TPPAS_ID) AS CNT
                FROM TRANS_HIST_UBAH_TGH_JMN TH
                JOIN DET_TRANS_HIST_UBAH_TGH_JMN DTH ON DTH.TR_HIST_UB_TG_JMN_THUTJ_ID = TH.THUTJ_ID
                WHERE TH.THUTJ_ISAKTIF = '1'
                AND TH.TRANS_PLYPAS_TPPAS_ID IN (
                    SELECT TPPAS_ID 
                    FROM TRANS_PELAYANAN_PASIEN 
                    WHERE TPPAS_NOREG IN (
                        SELECT NOREG FROM TEMPORARY_REG WHERE TKPAS_ID = $idKunj
                    )
                )
            ");
            
            $cnt = 0;
            foreach ($query->result() as $row) {
                $cnt = $row->CNT;
            }
            return $cnt;
        }

        /**
         * <p>DAFTAR DETAIL PRODUK PAKET TINDAKAN</p>
         */
        function loadDataDetProdukPaket($post) {
            
            if ($post['tambahTind'] === '1') {
                $where = "WHERE QTY_PLY = 0 AND ID_KUNJ = " . $post['idKunj'];
            } else {
                $where = "WHERE QTY_PLY > 0";
            }
            
            $query = $this->db->query("
                SELECT
                    ID_KUNJ
                    ,NAMA_PROD
                    ,KODE_PROD
                    ,MAX_QTY
                FROM (
                    SELECT
                        TKP.TKPAS_ID AS ID_KUNJ
                        ,TKP2.TKPAS_ID AS ID_KUNJ_DET
                        ,(SELECT MPRO_NAMA FROM MST_PRODUK WHERE MPRO_KODE = DET.MST_PRODUK_MPRO_KODE) AS NAMA_PROD
                        ,DET.MST_PRODUK_MPRO_KODE AS KODE_PROD
                        ,DET.DMPTRS_NILAI AS MAX_QTY
                        ,COALESCE((
                            SELECT SUM(TPPAS_QTY)
                            FROM TRANS_PELAYANAN_PASIEN
                            WHERE TRANS_KUNJ_PASIEN_TKPAS_ID = TKP.TKPAS_ID
                            AND MST_PRODUK_MPRO_KODE = DET.MST_PRODUK_MPRO_KODE
                            AND TPPAS_STATUS_BATAL = '0'
                        ),0) AS QTY_PLY
                    FROM TRANS_KUNJ_PASIEN TKP
                    JOIN TRANS_KUNJ_PASIEN TKP2 ON TKP2.TKPAS_ID = TKP.TKPAS_ID_UTAMA
                    	AND TKP2.TKPAS_ISBATAL = '0'
                    JOIN DET_MST_PAKET_TINDAKAN_RS DET ON DET.MST_PAKET_TIND_RS_MPTRS_KODE = COALESCE(TKP2.MST_PKT_TIND_RS_MPTRS_KD_UBAH,TKP2.MST_PAKET_TIND_RS_MPTRS_KODE)
                        AND TKP2.TKPAS_TGL_REG BETWEEN DET.DMPTRS_TANGGAL_AWAL AND DET.DMPTRS_TANGGAL_AKHIR
                        AND DET.DMPTRS_JENIS_KOMPONEN_PAKET != '" . JENIS_KOMP_PAKET_PROMO . "'
                    JOIN MAP_PRODUK_INSTALASI MAP ON MAP.MPIN_MINS_KODE = TKP.MST_UNIT_INSTALASI_MINS_KODE
                        AND MAP.MPIN_MPRO_KODE = DET.MST_PRODUK_MPRO_KODE
                        AND MAP.MPIN_ISAKTIF = '1'
                    WHERE TKP.TKPAS_ISBATAL = '0'
                    AND TKP.TKPAS_ID = " . $post['idKunj'] . "
                )
                $where
                ORDER BY NAMA_PROD
            ");
            
            $arr = array();
            foreach ($query->result() as $row) {
                $row->KODE_PROD = $row->KODE_PROD;
                for($i=0;$i<$row->MAX_QTY;$i++) {
                    $arr[] = $row;
                }
            }
            return $arr;
        }

        /**
         * <p>DAFTAR NAMA PRODUK PAKET TINDAKAN</p>
         */
        function loadOptPaketTindakan($post) {
            
            $unit = '';
            $this->db->select('MST_UNIT_INSTALASI_MINS_KODE AS UNIT', FALSE);
            $this->db->from('trans_kunj_pasien');
            $this->db->where('tkpas_id', $post['idKunj']);
            $query = $this->db->get()->result_array();
            foreach ($query as $val) {
                $unit = $val['UNIT'];
            }
            $where = "";
            if (!empty($unit)) {
                $where .= "AND ("
                        . " '|' || MST_UNIT_INST_MINS_KODE || '|' LIKE '%|" . substr($unit, 0, 2) . "|%'"
                        . " OR '|' || MST_UNIT_INST_MINS_KODE || '|' LIKE '%|" . substr($unit, 0, 4) . "|%'"
                        . " OR '|' || MST_UNIT_INST_MINS_KODE || '|' LIKE '%|" . $unit . "|%'"
                        . " )";
            }
            
            $whereKelas = "";
            if ($post['kelas'] != KELAS_PLY_SEMUA) {
                $whereKelas .= "AND (REF_KELAS_RKLS_KODE = '" . KELAS_PLY_SEMUA . "' OR REF_KELAS_RKLS_KODE = '" . $post['kelas'] . "')";
            }
            if (!empty($post['caraBayar'])) {
                $whereKelas .= "AND REF_CARA_BAYAR_RCB_KODE = '" . $post['caraBayar'] . "'";
            }
            
            $query = $this->db->query("
                SELECT 
                    MPTRS_KODE AS KODE
                    ,MPTRS_NAMA AS NAMA 
                FROM MST_PAKET_TINDAKAN_RS 
                WHERE MPTRS_ISAKTIF = '1'
                $where
                AND MPTRS_KODE IN (
                    SELECT MST_PAKET_TIND_RS_MPTRS_KODE 
                    FROM MAP_PAKET_TIND_RS_CB 
                    WHERE MPTRCB_ISAKTIF = '1' 
                    $whereKelas
                    AND MPTRCB_TANGGAL_AWAL <= TO_DATE('" . $post['tglReg'] . "','DD-MM-YYYY')
                    AND MPTRCB_TANGGAL_AKHIR > TO_DATE('" . $post['tglReg'] . "','DD-MM-YYYY')
                )
                ORDER BY MPTRS_NAMA
            ");
            
            $html = "<option value=''>...</option>";
            foreach ($query->result() as $row) {
                $html .= "<option value='" . $row->KODE . "'>" . $row->NAMA . "</option>";
            }
            return $html;
        }

    /**
     * fungsi insert AMBIL WO LABU DARAH
     */
    function insertAmbilWoLabuDarah($data, $tanggal, $tlabudrh_id, $jml_ambil) {
        $labudarah_query = $this->db->query("SELECT * FROM TRANS_AMBIL_WO_LABU_DARAH WHERE TRANS_LABU_DARAH_TLABUDRH_ID ='".$tlabudrh_id."' ");
        $labudarah_count = $labudarah_query->num_rows();        
        if ($labudarah_count == 0) {
            $this->db->trans_begin();
            $is_sukses = TRUE;
            $this->db->set('tawld_id', "NEXTVAL('sc_trans_ambil_wo_labu_darah')", FALSE);
            $this->db->set('tawld_lastupdate', 'NOW()', FALSE);
            $this->db->set('tawld_userupdate', $this->session->userdata('userid'));
            $this->db->set('tawld_insertdate', 'NOW()', FALSE);
            $this->db->set('tawld_userinsert', $this->session->userdata('userid'));
            $this->db->set('tawld_tgl_rencana_ambil', "to_date('$tanggal','dd-mm-yyyy hh24:mi:ss')", FALSE);
            $this->db->insert('trans_ambil_wo_labu_darah', $data);
            if ($this->db->affected_rows() < 1) {
                $is_sukses = FALSE;
            }
            if ($this->db->trans_status() === TRUE && $is_sukses == TRUE) {
                $this->db->trans_commit();
                return TRUE;
            } else {
                $this->db->trans_rollback();
                return FALSE;
            }
        } else {
            $this->db->trans_begin();
            $is_sukses = TRUE;
            $this->db->set('tawld_lastupdate', 'NOW()', FALSE);
            $this->db->set('tawld_userupdate', $this->session->userdata('userid'));
            $this->db->set('tawld_tgl_rencana_ambil', "to_date('$tanggal','dd-mm-yyyy hh24:mi:ss')", FALSE);
            $this->db->set('tawld_jml_rencana_ambil', $jml_ambil);
            $this->db->where('trans_labu_darah_tlabudrh_id', $tlabudrh_id);
            $this->db->update('trans_ambil_wo_labu_darah');
            if ($this->db->affected_rows() < 1) {
                $is_sukses = FALSE;
            }
            if ($this->db->trans_status() === TRUE && $is_sukses == TRUE) {
                $this->db->trans_commit();
                return TRUE;
            } else {
                $this->db->trans_rollback();
                return FALSE;
            }
        }
    }

	public function getAllRuangOperasi($params = array()) {

		$this->db->select("MR.MSR_KODE");
		$this->db->select("MR.MSR_NAMA");
		$this->db->select("MR.MST_UNIT_INSTALASI_MINS_KODE");
		$this->db->select("MR.MST_UNIT_INST_MINS_KD_REF");

		$this->db->from("MST_RUANG MR");

		if (!empty($params['include_kamar'])) {
			$this->db->join("MST_KAMAR_RAWAT MKR", "MR.MSR_KODE = MKR.MST_RUANG_MSR_KODE", "LEFT");
			$this->db->where("MKR.MKRWT_ISAKTIF = '1'");
		}

		$this->db->where("MR.MSR_ISAKTIF = '1'");
		if (!empty($params['fungsi_ruang'])) {
			if (is_array($params['fungsi_ruang'])) {
				$fgsRuang = "'" . implode("','", $params['fungsi_ruang']) . "'";
			} else {
				$fgsRuang = "'".$params['fungsi_ruang']."'";
			}
			$this->db->where("MKR.REF_FUNGSI_RUANG_RFR_KODE IN (" . $fgsRuang . ") OR MR.REF_FUNGSI_RUANG_RFR_KODE IN (" . $fgsRuang . ") ");
		} else {
			$this->db->where("MR.REF_FUNGSI_RUANG_RFR_KODE = '4'");
		}

		$query = $this->db->get();
		return $query;
	}

	public function getJadwalKamarOperasi($params = array()) {
			if (empty($params['kamar_operasi'])) {
				return false;
			}

			$this->db->select("MJKO.MJKOPR_KODE");
			$this->db->select("MJKO.MST_KMR_RWT_MKRWT_KODE");
			$this->db->select("TO_CHAR(MJKO.MJKOPR_TGL_AWAL, 'DD-MM-YYYY HH24:MI') AS MJKOPR_TGL_AWAL", FALSE);
			$this->db->select("TO_CHAR(MJKO.MJKOPR_TGL_AKHIR, 'DD-MM-YYYY HH24:MI') AS MJKOPR_TGL_AKHIR", FALSE);
			$this->db->select("TO_CHAR(MJKO.MJKOPR_JAM_MULAI, 'DD-MM-YYYY HH24:MI') AS MJKOPR_JAM_MULAI", FALSE);
			$this->db->select("TO_CHAR(MJKO.MJKOPR_JAM_AKHIR, 'DD-MM-YYYY HH24:MI') AS MJKOPR_JAM_AKHIR", FALSE);
			$this->db->select("MJKO.MJKOPR_IS_TOLERANSI");
			$this->db->select("MJKO.REF_HARI_RHARI_KODE");
			$this->db->select("MJKO.MJKOPR_MAX_PASIEN");

			$this->db->from("MST_JADWAL_KAMAR_OPR MJKO");
			$this->db->join("MST_KAMAR_RAWAT MKR", "MJKO.MST_KMR_RWT_MKRWT_KODE = MKR.MKRWT_KODE", "LEFT");

			$this->db->where("MJKO.MJKOPR_ISAKTIF = '1'");
			$this->db->where("MKR.MKRWT_ISAKTIF = '1'");
			$this->db->where("MJKO.MST_KMR_RWT_MKRWT_KODE", $params['kamar_operasi']);

			if (!empty($params['tanggal'])) {
				$this->db->where("TO_DATE('" . $params['tanggal'] . "','DD-MM-YYYY') BETWEEN MJKO.MJKOPR_TGL_AWAL AND MJKO.MJKOPR_TGL_AKHIR", NULL, FALSE);
			} else {
				$this->db->where("AND NOW() BETWEEN MJKO.MJKOPR_TGL_AWAL AND MJKO.MJKOPR_TGL_AKHIR");
			}

		return $this->db->get();
	}



	/**
	 * fungsi alasan batal khusus operasi
	 */
	public function getAlasanBatalOperasi() {
		$data = $this->db->query("
				SELECT RALS_KODE, RALS_NAMA
				FROM REF_ALASAN 
				WHERE RALS_RJTRANS_KODE = '23'
				AND RALS_ISAKTIF = '1'
				ORDER BY RALS_NAMA");
		return $data;
	}

}
