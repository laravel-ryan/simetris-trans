<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class laporan_jadwal_dinas_model extends MY_Model {

    public function __construct() {
        parent::__construct();
        
        $this->db = $this->load->database('sdm', true);
    }

    function getDataLaporan($kodePegawai, $revTglAwal, $revTglAkhir) {
        $query = $this->db->query("
            SELECT
                PEG.MPG_KODE MPG_KODE
                ,CASE 
                    WHEN TRIM(PEG.MPG_GELAR_DEPAN) IS NOT NULL
                        THEN TRIM(PEG.MPG_GELAR_DEPAN) || ' '
                    ELSE
                        NULL
                END AS MPG_GELAR_DEPAN
                ,CASE 
                    WHEN TRIM(PEG.MPG_GELAR_BELAKANG) IS NOT NULL
                        THEN ', ' || TRIM(PEG.MPG_GELAR_BELAKANG)
                    ELSE
                        NULL
                END AS MPG_GELAR_BELAKANG
                ,PEG.MPG_NAMA
                ,TO_CHAR(DT, 'DD-MM-YYYY') DT
                ,(
                    CASE WHEN
                    (
                      SELECT DISTINCT (MHLN.MHLN_TANGGAL)
                      FROM MST_HARI_LIBUR_NASIONAL MHLN
                      WHERE MHLN.MHLN_TANGGAL = DT
                    ) IS NOT NULL THEN
                        (CASE WHEN
                            (SELECT 
                                DISTINCT RSK_STATUS_LIBUR_NAS
                            FROM REF_SHIFT 
                            WHERE RSK_KODE = 
                                NVL(
                                (SELECT DISTINCT REF_SHIFT_RSK_KODE
                                FROM TRANS_UBAH_SHIFT
                                WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                                AND DT BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR),

                                (SELECT DISTINCT TRANS_SHIFT_RSK_KODE
                                FROM TRANS_SHIFT_PEGAWAI 
                                WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                                AND DT BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR)
                                ) 
                            ) = '1' THEN 'L'
                        ELSE 
                            NULL
                        END
                        )
                    ELSE
                        NULL
                    END
                ) AS STATUS_LIBUR
                ,NVL(
                  (SELECT DISTINCT
                      CASE WHEN msh.mshari_tipe_shift = '1' THEN
                              case when 
                                    (SELECT DISTINCT
                                            CASE WHEN TAP.TABPEG_ID IS NULL THEN 
                                                NULL
                                            ELSE
                                                RSA.RSA_SINGKATAN
                                            END
                                    FROM TRANS_ABSENSI_PEGAWAI TAP
                                    LEFT JOIN REF_STATUS_ABSEN RSA ON TAP.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
                                    WHERE TAP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                                        AND TAP.TABPEG_ISBATAL = '0'
                                        AND to_date(to_char(DT, 'DD-MM-YYYY ') || '23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TABPEG_TGL_AWAL AND TABPEG_TGL_AKHIR+1
                                    ) IS NOT NULL 
                                    THEN 
                                    (SELECT DISTINCT
                                                RSA.RSA_SINGKATAN
                                    FROM TRANS_ABSENSI_PEGAWAI TAP
                                    LEFT JOIN REF_STATUS_ABSEN RSA ON TAP.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
                                    WHERE TAP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                                        AND TAP.TABPEG_ISBATAL = '0'
                                        AND to_date(to_char(DT, 'DD-MM-YYYY ') || '23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TABPEG_TGL_AWAL AND TABPEG_TGL_AKHIR+1
                                    ) 
                              else
                                    CASE 
                                        WHEN RS.RSK_STATUS_WAKTU = '1' THEN 'P'
                                        WHEN RS.RSK_STATUS_WAKTU = '2' THEN 'S'
                                        WHEN RS.RSK_STATUS_WAKTU = '3' THEN 'M'
                                        WHEN RS.RSK_STATUS_WAKTU = '4' THEN 'U'
                                    ELSE    
                                        '-'
                                    END
                              end
                      ELSE
                        'L'
                      END
                  FROM TRANS_UBAH_SHIFT TUS
                  LEFT JOIN REF_SHIFT RS ON TUS.REF_SHIFT_RSK_KODE = RS.RSK_KODE
                  LEFT JOIN MST_SHIFT_HARI MSH ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
                  LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
                  WHERE TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                  AND DT BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR
                  AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
                  ),

                  (SELECT DISTINCT
                      CASE WHEN msh.mshari_tipe_shift = '1' THEN
                              case when 
                                    (SELECT DISTINCT
                                            CASE WHEN TAP.TABPEG_ID IS NULL THEN 
                                                NULL
                                            ELSE
                                                RSA.RSA_SINGKATAN
                                            END
                                    FROM TRANS_ABSENSI_PEGAWAI TAP
                                    LEFT JOIN REF_STATUS_ABSEN RSA ON TAP.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
                                    WHERE TAP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                                        AND TAP.TABPEG_ISBATAL = '0'
                                        AND to_date(to_char(DT, 'DD-MM-YYYY ') || '23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TABPEG_TGL_AWAL AND TABPEG_TGL_AKHIR+1
                                    ) IS NOT NULL 
                                    then 
                                    (SELECT DISTINCT
                                                RSA.RSA_SINGKATAN
                                    FROM TRANS_ABSENSI_PEGAWAI TAP
                                    LEFT JOIN REF_STATUS_ABSEN RSA ON TAP.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
                                    WHERE TAP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                                        AND TAP.TABPEG_ISBATAL = '0'
                                        AND to_date(to_char(DT, 'DD-MM-YYYY ') || '23:59:59', 'DD-MM-YYYY HH24:MI:SS') BETWEEN TABPEG_TGL_AWAL AND TABPEG_TGL_AKHIR+1
                                    ) 
                              else
                                    CASE 
                                        WHEN RS.RSK_STATUS_WAKTU = '1' THEN 'P'
                                        WHEN RS.RSK_STATUS_WAKTU = '2' THEN 'S'
                                        WHEN RS.RSK_STATUS_WAKTU = '3' THEN 'M'
                                        WHEN RS.RSK_STATUS_WAKTU = '4' THEN 'U'
                                    ELSE    
                                        '-'
                                    END
                              end
                      ELSE
                        'L'
                      END
                  FROM TRANS_SHIFT_PEGAWAI TSP
                  LEFT JOIN REF_SHIFT RS ON TSP.TRANS_SHIFT_RSK_KODE = RS.RSK_KODE
                  LEFT JOIN MST_SHIFT_HARI MSH ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
                  LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
                  WHERE TSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
                  AND DT BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR
                  AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB)
                  ) AS SINGKATAN_WAKTU
                FROM (
                      SELECT TO_DATE('$revTglAwal', 'YYYY-MM-DD') + LEVEL - 1 DT, '$kodePegawai' AS KODE_PEGAWAI
                      FROM DUAL CONNECT BY LEVEL <= TO_DATE('$revTglAkhir', 'YYYY-MM-DD') - TO_DATE('$revTglAwal', 'YYYY-MM-DD') + 1
                      ) TMP_TANGGAL
                JOIN MST_PEGAWAI PEG ON TMP_TANGGAL.KODE_PEGAWAI = PEG.MPG_KODE
                --WHERE PEG.MPG_ISAKTIF = '1'
            ");
        
        return $query;
    }
	
	function dataLaporan($params) {
		$addWhere = "";
		if(!empty($params['idUnit'])){
			$strInRm = "'" . implode("', '", $params['idUnit']) . "'";
            $addWhere .= " AND TUP.MST_UNIT_MSU_KODE IN ($strInRm)";
		}
		$query = $this->db->query("
				SELECT DISTINCT MPG_KODE,
				MPG_NAMA,
				MPG_NIP,
				TRIM(MPG_GELAR_DEPAN) AS MPG_GELAR_DEPAN,
				MPG_GELAR_BELAKANG,
				MST_UNIT_MSU_KODE,
				TUP.TUP_TGL_SKMULAI,
				TUP.TUP_TGL_SKAKHIR,
				TO_CHAR(TMP_TANGGAL.DT, 'DD-MM-YYYY') AS DT,
				(
					CASE 
						WHEN (
								SELECT DISTINCT (MHLN.MHLN_TANGGAL)
								FROM MST_HARI_LIBUR_NASIONAL MHLN
								WHERE MHLN.MHLN_TANGGAL = DT
								) IS NOT NULL
							THEN (
									CASE 
										WHEN (
												SELECT DISTINCT RSK_STATUS_LIBUR_NAS
												FROM REF_SHIFT
												WHERE RSK_KODE = NVL((
														SELECT DISTINCT REF_SHIFT_RSK_KODE
														FROM TRANS_UBAH_SHIFT
														WHERE MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
															AND DT BETWEEN TUSHIFT_TGL_AWAL AND TUSHIFT_TGL_AKHIR
														), (
														SELECT DISTINCT TRANS_SHIFT_RSK_KODE
														FROM TRANS_SHIFT_PEGAWAI
														WHERE MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
															AND DT BETWEEN TSP_TGL_AWAL AND TSP_TGL_AKHIR)
														)
												) = '1'
											THEN 'L'
										ELSE NULL
										END
									)
						ELSE NULL
						END
					) AS STATUS_LIBUR,  
				NVL((
						SELECT DISTINCT CASE 
								WHEN msh.mshari_tipe_shift = '1'
									THEN CASE 
											WHEN (
													SELECT DISTINCT CASE 
															WHEN TAP.TABPEG_ID IS NULL
																THEN NULL
															ELSE RSA.RSA_SINGKATAN
															END
													FROM TRANS_ABSENSI_PEGAWAI TAP
													LEFT JOIN REF_STATUS_ABSEN RSA ON TAP.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
													WHERE TAP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
														AND TAP.TABPEG_ISBATAL = '0'
														AND to_char(DT, 'YYYY-MM-DD') || ' 23:59:59' BETWEEN to_char(TABPEG_TGL_AWAL, 'YYYY-MM-DD HH24:MI:SS') AND to_char(TABPEG_TGL_AKHIR+1, 'YYYY-MM-DD HH24:MI:SS')
													) IS NOT NULL
												THEN (
														SELECT DISTINCT RSA.RSA_SINGKATAN
														FROM TRANS_ABSENSI_PEGAWAI TAP
														LEFT JOIN REF_STATUS_ABSEN RSA ON TAP.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
														WHERE TAP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
															AND TAP.TABPEG_ISBATAL = '0'
															AND to_char(DT, 'YYYY-MM-DD') || ' 23:59:59' BETWEEN to_char(TABPEG_TGL_AWAL, 'YYYY-MM-DD HH24:MI:SS') AND to_char(TABPEG_TGL_AKHIR+1, 'YYYY-MM-DD HH24:MI:SS')
														)
											ELSE CASE 
													WHEN RS.RSK_STATUS_WAKTU = '1'
														THEN 'P'
													WHEN RS.RSK_STATUS_WAKTU = '2'
														THEN 'S'
													WHEN RS.RSK_STATUS_WAKTU = '3'
														THEN 'M'
													WHEN RS.RSK_STATUS_WAKTU = '4'
														THEN 'U'
													ELSE '-'
													END
											END
								ELSE 'L'
								END
						FROM TRANS_UBAH_SHIFT TUS
						LEFT JOIN REF_SHIFT RS ON TUS.REF_SHIFT_RSK_KODE = RS.RSK_KODE
						LEFT JOIN MST_SHIFT_HARI MSH ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
						LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
						WHERE TUS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
							AND DT BETWEEN TUSHIFT_TGL_AWAL
								AND TUSHIFT_TGL_AKHIR
							AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
						), (
						SELECT DISTINCT CASE 
								WHEN msh.mshari_tipe_shift = '1'
									THEN CASE 
											WHEN (
													SELECT DISTINCT CASE 
															WHEN TAP.TABPEG_ID IS NULL
																THEN NULL
															ELSE RSA.RSA_SINGKATAN
															END
													FROM TRANS_ABSENSI_PEGAWAI TAP
													LEFT JOIN REF_STATUS_ABSEN RSA ON TAP.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
													WHERE TAP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
														AND TAP.TABPEG_ISBATAL = '0'
														AND to_char(DT, 'YYYY-MM-DD') || ' 23:59:59' BETWEEN to_char(TABPEG_TGL_AWAL, 'YYYY-MM-DD HH24:MI:SS') AND to_char(TABPEG_TGL_AKHIR+1, 'YYYY-MM-DD HH24:MI:SS')
													) IS NOT NULL
												THEN (
														SELECT DISTINCT RSA.RSA_SINGKATAN
														FROM TRANS_ABSENSI_PEGAWAI TAP
														LEFT JOIN REF_STATUS_ABSEN RSA ON TAP.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
														WHERE TAP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
															AND TAP.TABPEG_ISBATAL = '0'
															AND to_char(DT, 'YYYY-MM-DD') || ' 23:59:59' BETWEEN to_char(TABPEG_TGL_AWAL, 'YYYY-MM-DD HH24:MI:SS') AND to_char(TABPEG_TGL_AKHIR+1, 'YYYY-MM-DD HH24:MI:SS')
														)
											ELSE CASE 
													WHEN RS.RSK_STATUS_WAKTU = '1'
														THEN 'P'
													WHEN RS.RSK_STATUS_WAKTU = '2'
														THEN 'S'
													WHEN RS.RSK_STATUS_WAKTU = '3'
														THEN 'M'
													WHEN RS.RSK_STATUS_WAKTU = '4'
														THEN 'U'
													ELSE '-'
													END
											END
								ELSE 'L'
								END
						FROM TRANS_SHIFT_PEGAWAI TSP
						LEFT JOIN REF_SHIFT RS ON TSP.TRANS_SHIFT_RSK_KODE = RS.RSK_KODE
						LEFT JOIN MST_SHIFT_HARI MSH ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
						LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
						WHERE TSP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
							AND DT BETWEEN TSP_TGL_AWAL
								AND TSP_TGL_AKHIR
							AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
						)) AS SINGKATAN_WAKTU
			FROM TRANS_UNIT_PEGAWAI TUP
			INNER JOIN (
				SELECT MAX(SUB_TUP.TUP_ID) TUP_ID,
					SUB_TUP.MST_PEGAWAI_MPG_KODE
				FROM TRANS_UNIT_PEGAWAI SUB_TUP
				WHERE SUB_TUP.TUP_ISAKTIF = '1' 
				GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE
				) MAX_TUP ON MAX_TUP.TUP_ID = TUP.TUP_ID
			INNER JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.TUP_ISAKTIF = '1'
			LEFT JOIN (
				SELECT 
					TO_DATE('".$params['tglAwal']."', 'YYYY-MM-DD') + LEVEL - 1 DT
				FROM DUAL CONNECT BY LEVEL <= TO_DATE('".$params['tglAkhir']."', 'YYYY-MM-DD') - TO_DATE('".$params['tglAwal']."', 'YYYY-MM-DD') + 1
				) TMP_TANGGAL ON MP.MPG_KODE IS NOT NULL
			WHERE MP.MPG_ISAKTIF = '1'
				$addWhere 
			ORDER BY MPG_NAMA ASC, DT
			");
		if($query->num_rows() > 0){
			return $query->result();
		}else{
			return NULL;
		}
	}
}

/* 
 * End of file laporan_jadwal_dinas_model.php 
 * Location: /application/modules/sdm/models/mst_pegawai_model.php 
 */ 