<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class transfer_kehadiran_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}

	function execProcedureXml($procName, $params, $returnValue) {
		$data = $this->ora_call_procedure_xml($procName, $params, $returnValue);
		return $data;
	}

	function transferAbsen($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tglAwal = $params['tglAwal'];
		$tglAkhir = $params['tglAkhir'];
		$isPeriodeTanggal = $params['isPeriodeTanggal'];
		$isPeriodeBulan = $params['isPeriodeBulan'];
		$bulan = $params['bulan'];
		$tahun = $params['tahun'];
		$userId = $this->session->userdata('userid');

		$where = " MPG_ISAKTIF = '1'";
		if (!empty($kodePegawai)) {
			$where .= " AND MPG_KODE = '$kodePegawai'";
		} else {
			if(!empty($params['idUnit'])) {
				$idUnit = $params['idUnit'];

				if (is_array($idUnit)) {
					$countMsuKode = count($idUnit) - 1;
					$tmpMsuKode = "";

					foreach ($idUnit as $row) {
						$tmpMsuKode .= "'" . $row . "'";

						if ($countMsuKode > 0) {
							$tmpMsuKode .= ",";
						}

						$countMsuKode--;
					}

					$idUnit = $tmpMsuKode;
				} else {
					$idUnit = "'" . $idUnit . "'";
				}

				$where .= " AND TRIM(TUP_SUB.MST_UNIT_MSU_KODE) IN ($idUnit) ";
			}
		}

		if(!empty($params['statusPegawai'])) {
			$statusPegawai = $params['statusPegawai'];
			// catatan: (30-10-2024) tanda petik di IN dihilangkan, karena dicek di sqldbx lebih cepat 
			if(is_array($statusPegawai)) {
				$statusPegawai = implode(", ", $statusPegawai);
				$where .= " AND MP_SUB.REF_STATUS_PEG_RSPG_KODE IN ($statusPegawai)";
				
			} else {
				$where .= " AND MP_SUB.REF_STATUS_PEG_RSPG_KODE = $statusPegawai";

			}
		}		

		$whereSubQuery = "";
		$addWhereTup = "";
		if ($isPeriodeTanggal == 'true') {
			$tmAwal = strtotime($tglAwal);
			$tmAkhir = strtotime($tglAkhir);

			$thAwal = date('Y', $tmAwal);
			$thAkhir = date('Y', $tmAkhir);

			$blAwal = date('m', $tmAwal);
			$blAkhir = date('m', $tmAkhir);

			$diff = (($thAkhir - $thAwal) * 12) + ($blAkhir - $blAwal);
			$maxRangeMon = 3;
			if($diff > $maxRangeMon) {
				return array(
					'status' => FALSE,
					'msg' => "Transfer kehadiran hanya diperbolehkan maksimal jangka waktu {$maxRangeMon} bulan. Silakan ubah tanggal yang Anda pilih."
				);
			}

			$whereSubQuery .= " BETWEEN TO_DATE('$tglAwal','DD-MM-YYYY') AND TO_DATE('$tglAkhir','DD-MM-YYYY')";
			// $whereSubQuery .= " AND (RMP.RMPRE_TGL_AWAL <= TO_DATE('$tglAkhir','DD-MM-YYYY') AND RMP.RMPRE_TGL_AKHIR >= TO_DATE('$tglAwal','DD-MM-YYYY'))";
		
			$addWhereTup = "TUP_TGL_SKMULAI <= TO_DATE('$tglAkhir','DD-MM-YYYY') AND NVL(TUP_TGL_SKAKHIR+1, SYSDATE) >= TO_DATE('$tglAwal','DD-MM-YYYY')";
		} else {
			$whereSubQuery .= " BETWEEN TO_DATE('01-$bulan-$tahun','DD-MM-YYYY') AND LAST_DAY(TO_DATE('01-$bulan-$tahun','DD-MM-YYYY'))";
			// $whereSubQuery .= " AND (RMP.RMPRE_TGL_AWAL <= LAST_DAY(TO_DATE('01-$bulan-$tahun','DD-MM-YYYY')) AND  RMP.RMPRE_TGL_AKHIR >= TO_DATE('01-$bulan-$tahun','DD-MM-YYYY'))";
		
			$addWhereTup = "TUP_TGL_SKMULAI <= LAST_DAY(TO_DATE('01-$bulan-$tahun','DD-MM-YYYY')) AND NVL(TUP_TGL_SKAKHIR, SYSDATE+1) >= TO_DATE('01-$bulan-$tahun','DD-MM-YYYY')";
		}

		
		$this->db->trans_begin();
		
		// To lock a table, you must either be the database owner or the table owner. 
		// source: https://docs.oracle.com/javadb/10.8.3.0/ref/rrefsqlj40506.html
		// $this->db->query("LOCK TABLE TRANS_PRESENSI_PEGAWAI IN SHARE MODE");
		
		$this->db->query("
			MERGE INTO TRANS_PRESENSI_PEGAWAI TPP
				USING (
					SELECT
						MPG_KODE as MST_PEGAWAI_MPG_KODE
						, TPPEG_TGL
						, (
							/* FINGERKEY */
							CASE
								WHEN TMP_ABSEN.RMPRE_TIPE = '1' THEN
									CASE    WHEN TPPEG_STATUS = '0'
										THEN '1'
									ELSE
										'2'
									END
								ELSE
									TPPEG_STATUS
							END
						  ) as TPPEG_STATUS
						, MESIN as REF_MSN_PRESENSI_RMPRE_KODE
						, NAMA_MESIN
						, SYSDATE as TPPEG_LASTUPDATE
						, $userId as TPPEG_USERUPDATE
						, TPPEG_IDHABSEN
						, TPPEG_HANDKEY
						, CASE
							WHEN (
								--abs((LEAD(TPPEG_TGL,1, NULL) OVER (ORDER BY MPG_KODE ASC, TPPEG_TGL ASC) - TPPEG_TGL) *24*60) <= 5
								--AND (LEAD(TRUNC(TPPEG_TGL),1, NULL) OVER (ORDER BY MPG_KODE ASC, TPPEG_TGL ASC) = TRUNC(TPPEG_TGL))
								TO_DATE(TO_CHAR(LEAD(TPPEG_TGL, 1, NULL) OVER (ORDER BY MPG_KODE ASC,TPPEG_TGL ASC) - (5/(24*60)), 'DD-MM-YYYY HH24:MI:SS'), 'DD-MM-YYYY HH24:MI:SS') <= TPPEG_TGL
								AND (LEAD(MPG_KODE,1, NULL) OVER (ORDER BY MPG_KODE ASC, TPPEG_TGL ASC) = MPG_KODE)
							) OR (
									/* 0: HANDKEY, 4: ANDROID */
									CASE WHEN (TMP_ABSEN.RMPRE_TIPE = '0') OR (TMP_ABSEN.RMPRE_TIPE = '4') THEN
										'#1#2#'
										ELSE
										/* FINGERKEY */
										'#0#1#'
									END
								 )  NOT LIKE '%#' || TPPEG_STATUS || '#%'
									THEN '0'
								ELSE '1'
						END as TPPEG_ISAKTIF
						,INCLUDE_TRANSFER
					FROM
						(
							SELECT
								DISTINCT TR_NO as TPPEG_IDHABSEN,
								RMP.RMPRE_KODE as MESIN,
								RMP.RMPRE_NAMA as NAMA_MESIN,
								TR_DATE TPPEG_TGL,
								CASE WHEN LENGTH(HABSEN.EMPL_CODE) > 4 THEN HABSEN.EMPL_CODE ELSE LPAD(HABSEN.EMPL_CODE, 4, '0') END as TPPEG_HANDKEY,
								ACC_CODE as TPPEG_STATUS,
								RMP.RMPRE_TIPE,	
								RMP.RMPRE_REMOTE_NO,
								RMP.RMPRE_LOC_CODE,
								MP_SUB.MPG_KODE
								/* mengecek barcode berwarna biru (utk pelayanan): jika dokter, maka tidak disertakan dalam transfer kehadiran */
								,CASE 
									WHEN MUI.MINS_KODE IS NOT NULL AND MP_SUB.MST_SMF_MSMF_KODE IS NOT NULL  
									THEN 0 
									ELSE 1
								END INCLUDE_TRANSFER
							FROM HABSEN
							JOIN REF_MESIN_PRESENSI RMP ON HABSEN.REMOTENO = RMP.RMPRE_REMOTE_NO AND HABSEN.LOC_CODE = RMP.RMPRE_LOC_CODE
							JOIN MAP_STATUS_MESIN_PRESENSI MSMP ON MSMP.REF_MSN_PRESENSI_RMPRE_KODE = RMP.RMPRE_KODE AND MSMP.MSMP_ISAKTIF = '1'
							JOIN MST_PEGAWAI MP_SUB ON CASE WHEN LENGTH(HABSEN.EMPL_CODE) > 4 THEN HABSEN.EMPL_CODE ELSE LPAD(HABSEN.EMPL_CODE, 4, '0') END = MP_SUB.MPG_HANDKEY 
								AND MP_SUB.MPG_ISAKTIF = '1'
							JOIN (SELECT MAX(TUP_ID) TUP_ID
											  ,MST_PEGAWAI_MPG_KODE
									FROM TRANS_UNIT_PEGAWAI
									WHERE $addWhereTup
									GROUP BY MST_PEGAWAI_MPG_KODE
							) MAX_TUP ON MAX_TUP.MST_PEGAWAI_MPG_KODE = MP_SUB.MPG_KODE
							JOIN TRANS_UNIT_PEGAWAI TUP_SUB ON TUP_SUB.TUP_ID = MAX_TUP.TUP_ID
							LEFT JOIN MST_UNIT_INSTALASI MUI ON MUI.MINS_LOC_KODE = RMP.RMPRE_LOC_CODE AND RMP.RMPRE_TIPE = '4'
							WHERE	TRUNC(TR_DATE) $whereSubQuery
									--AND RMP.RMPRE_ISAKTIF = '1'
									AND MSMP.MSMP_STATUS_MESIN IN ('1','5','6')
									AND NOT EXISTS (
										SELECT TPO.TPOPR_ID
										FROM TRANS_PERANGKAT_OPERASI TPO 
										WHERE 
											(
												TPO.TPOPR_ID_HABSEN_IN  = HABSEN.TR_NO
												OR TPO.TPOPR_ID_HABSEN_OUT = HABSEN.TR_NO
											)
									)
									AND $where
						) TMP_ABSEN
						WHERE INCLUDE_TRANSFER = 1
				) TABLE_TEMP
			ON (TPP.TPPEG_IDHABSEN = TABLE_TEMP.TPPEG_IDHABSEN)
			/*
			WHEN MATCHED THEN
				UPDATE SET TPP.TPPEG_STATUS = TABLE_TEMP.TPPEG_STATUS,
					TPP.TPPEG_LASTUPDATE = SYSDATE,
					TPP.TPPEG_USERUPDATE = TABLE_TEMP.TPPEG_USERUPDATE,
					TPP.TPPEG_ISAKTIF = TABLE_TEMP.TPPEG_ISAKTIF
			*/
			WHEN NOT MATCHED THEN
			INSERT (
				TPP.TPPEG_ID,
				TPP.MST_PEGAWAI_MPG_KODE,
				TPP.TPPEG_TGL,
				TPP.TPPEG_STATUS,
				TPP.REF_MSN_PRESENSI_RMPRE_KODE,
				TPP.TPPEG_LASTUPDATE,
				TPP.TPPEG_USERUPDATE,
				TPP.TPPEG_IDHABSEN,
				TPP.TPPEG_HANDKEY,
				TPP.TPPEG_ISAKTIF
			)
			VALUES (
				SC_TRANS_PRESENSI_PEGAWAI.NEXTVAL,
				TABLE_TEMP.MST_PEGAWAI_MPG_KODE,
				TABLE_TEMP.TPPEG_TGL,
				TABLE_TEMP.TPPEG_STATUS,
				TABLE_TEMP.REF_MSN_PRESENSI_RMPRE_KODE,
				SYSDATE,
				TABLE_TEMP.TPPEG_USERUPDATE,
				TABLE_TEMP.TPPEG_IDHABSEN,
				TABLE_TEMP.TPPEG_HANDKEY,
				TABLE_TEMP.TPPEG_ISAKTIF
			)
		");
		
		if($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return array(
				'status' => FALSE,
				'msg' => "Transfer kehadiran gagal. Silakan ulangi kembali. Untuk bantuan lebih lanjut, mohon hubungi administrator IT."
			);
			
		} else {
			$this->db->trans_commit();
			
			return array(
				'status' => TRUE,
				'msg' => "Transfer kehadiran berhasil diproses."
			);
		}
		
		/* 
		 * TRANSFER KEHADIRAN WITH STORED PROCEDURE
		 */
//        if($isPeriodeBulan == 'true') {
//            $tglAwal = "01-$bulan-$tahun";
//            
//            $date = DateTime::createFromFormat('d-m-Y', "01-$bulan-$tahun");
//            $tglAkhir = $date->format("t-m-Y"); // t: number of days in the given month
//        }
//        
//        $this->load->model('sdm/trans_sinkronisasi_presensi_model');
//        $kodeUnit = $this->trans_sinkronisasi_presensi_model->msuKodeArrayToStrForPackage($idUnit);
//        $arrParams = array(
//            ':pKodeUnit' => $kodeUnit,
//            ':pKodePegawai' => $kodePegawai,
//            ':tglAwal' => $tglAwal,
//            ':tglAkhir' => $tglAkhir,
//            ':userId' => $userId,
//            ':pOut' => ''            
//        );
//        
//        $insert = $this->transfer_kehadiran_model->ora_call_procedure('PACK_SDM.TRANSFER_KEHADIRAN_FROM_HABSEN', $arrParams);
//        $expInsert = explode("#", $insert);
//        
//        return array(
//            'status' => $expInsert[0] == '1'? TRUE: FALSE,
//            'msg' => $expInsert[1]
//        );
	}

	function getDataAbsen($params = array()) {
		$kodePegawai = $params['kodePegawai'];
		$tglAwal = $params['tglAwal'];
		$tglAkhir = $params['tglAkhir'];
		$isPeriodeTanggal = $params['isPeriodeTanggal'];
		$isPeriodeBulan = $params['isPeriodeBulan'];
		$bulan = $params['bulan'];
		$tahun = $params['tahun'];
		$showActiveRow = $params['filterIsAktif'];

		$addWhere = "";
		if(!empty($params['idTpr'])) {
			$idTpr = $params['idTpr'];
			$addWhere = " TPP.TPPEG_ID = '$idTpr'";
			
		} else {
			// $addWhere = " MST_PEGAWAI.MPG_ISAKTIF = '1'";
			$addWhere = " MST_PEGAWAI.MPG_KODE IS NOT NULL";

			if ($showActiveRow == '1') {
				$addWhere .= " AND TPPEG_ISAKTIF = '1'";
			} else if ($showActiveRow == '0') {
				$addWhere .= " AND TPPEG_ISAKTIF = '0'";
			}


			if (!empty($kodePegawai)) {
				$addWhere .= " AND MPG_KODE = '$kodePegawai'";
			} else {

				if(!empty($params['idUnit'])) {
					$idUnit = $params['idUnit'];

					if (is_array($idUnit)) {
						$countMsuKode = count($idUnit) - 1;
						$tmpMsuKode = "";

						foreach ($idUnit as $row) {
							$tmpMsuKode .= "'" . $row . "'";

							if ($countMsuKode > 0) {
								$tmpMsuKode .= ",";
							}

							$countMsuKode--;
						}

						$idUnit = $tmpMsuKode;
					} else {
						$idUnit = "'" . $idUnit . "'";
					}

					$addWhere .= " AND MSU_KODE IN($idUnit)";
				}
			}

			if ($isPeriodeTanggal == 'true') {
				$addWhere .= " AND TRUNC(TPPEG_TGL) BETWEEN TO_DATE('$tglAwal','DD-MM-YYYY') AND TO_DATE('$tglAkhir','DD-MM-YYYY')";
			} else {
				$addWhere .= " AND TRUNC(TPPEG_TGL) BETWEEN TO_DATE('01-$bulan-$tahun','DD-MM-YYYY') AND LAST_DAY(TO_DATE('01-$bulan-$tahun','DD-MM-YYYY'))";
			}

			if(!empty($params['statusPegawai'])) {
				$statusPegawai = $params['statusPegawai'];
				if(is_array($statusPegawai)) {
					$statusPegawai = implode("', '", $statusPegawai);
					$addWhere .= " AND MST_PEGAWAI.REF_STATUS_PEG_RSPG_KODE IN ('$statusPegawai')";

				} else {
					$addWhere .= " AND MST_PEGAWAI.REF_STATUS_PEG_RSPG_KODE = '$statusPegawai'";

				}
			}

		}

		$query = $this->db->query("
				SELECT
					TPPEG_ID,
					TPPEG_IDHABSEN,
					TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') TPPEG_TGL,
					TO_CHAR(TPPEG_TGL, 'HH24:MI:SS') TPPEG_JAM,
					(
						CASE WHEN TPPEG_IS_MANUAL = '1'
								THEN 'INPUT MANUAL'
						ELSE
								REF_MSN_PRESENSI_RMPRE_KODE
						END
					) MESIN,
					RMPRE_NAMA AS NAMA_MESIN,
					TPPEG_HANDKEY,
					TPPEG_STATUS,
					CASE
						WHEN TPPEG_STATUS = '1' THEN 'IN'
						WHEN TPPEG_STATUS = '2' THEN 'OUT'
						ELSE
							'INVALID'
					END AS TPPEG_STATUSTEXT,
					MPG_KODE,
					MPG_NAMA,
					(
						CASE WHEN MPG_GELAR_DEPAN IS NOT NULL
								THEN TRIM(MPG_GELAR_DEPAN) || ' '
								ELSE
										''
						END
						|| MPG_NAMA ||
						CASE WHEN MPG_GELAR_BELAKANG IS NOT NULL
								THEN ', ' || TRIM(MPG_GELAR_BELAKANG)
								ELSE
										''
						END
					) MPG_NAMA_GELAR,
					MSU_KODE,
					MSU_NAMA,
					TPPEG_ISAKTIF,
					REF_ALASAN_PRES_RAPR_KODE as ALASAN_PRESENSI_KODE,
					RAPR_NAMA as ALASAN_PRESENSI_TEXT,
					(CASE WHEN H.FILE_PHOTO_1 IS NOT NULL OR H.FILE_PHOTO_2 IS NOT NULL THEN '1' ELSE '0' END) AS STATUS_FOTO,
					FILE_PHOTO_1 AS NAMA_FILE_QRCODE,
					FILE_PHOTO_2 AS NAMA_FILE_FOTO_SELFIE
				FROM TRANS_PRESENSI_PEGAWAI TPP
				LEFT JOIN HABSEN H ON H.TR_NO = TPP.TPPEG_IDHABSEN
				JOIN MST_PEGAWAI ON TPP.TPPEG_HANDKEY = MST_PEGAWAI.MPG_HANDKEY AND MPG_KODE = TPP.MST_PEGAWAI_MPG_KODE
				JOIN (
					SELECT * FROM (
							SELECT 	ROW_NUMBER() OVER (PARTITION BY SUB_TUP.MST_PEGAWAI_MPG_KODE ORDER BY SUB_TUP.TUP_TGL_SKMULAI DESC) AS IDX_PEG
											, SUB_TUP.MST_PEGAWAI_MPG_KODE
											, SUB_TUP.MST_UNIT_MSU_KODE
							FROM TRANS_UNIT_PEGAWAI SUB_TUP
							WHERE SUB_TUP.TUP_ISAKTIF = '1'
							)
					WHERE IDX_PEG = 1
				) TRANS_UNIT_PEGAWAI ON MST_PEGAWAI.MPG_KODE = TRANS_UNIT_PEGAWAI.MST_PEGAWAI_MPG_KODE
				JOIN MST_UNIT ON TRANS_UNIT_PEGAWAI.MST_UNIT_MSU_KODE = MST_UNIT.MSU_KODE
				LEFT JOIN REF_MESIN_PRESENSI RMP ON RMP.RMPRE_KODE = REF_MSN_PRESENSI_RMPRE_KODE
						LEFT JOIN REF_ALASAN_PRESENSI RAP ON TPP.REF_ALASAN_PRES_RAPR_KODE = RAP.RAPR_KODE
				WHERE
					" . $addWhere . "
				ORDER BY MPG_NAMA ASC, MPG_KODE ASC, TO_DATE(TPPEG_TGL, 'DD-MM-YYYY') ASC, TO_DATE(TPPEG_JAM, 'HH24:MI:SS') ASC
			");

		return $query;
	}

	function getWaktuIn($kodePegawai, $tanggal) {
		$query = $this->db->query("
						SELECT *
						FROM (
								SELECT
										TO_CHAR(TPPEG_TGL, 'HH24:MI') TPPEG_TGL
								FROM TRANS_PRESENSI_PEGAWAI
								WHERE
										MST_PEGAWAI_MPG_KODE = '$kodePegawai'
										AND to_char(TPPEG_TGL, 'DD-MM-YYYY') = '$tanggal'
										AND TPPEG_STATUS = '1'
										/*AND TPPEG_ISAKTIF = '1'*/
								ORDER BY TPPEG_TGL DESC
								)
						WHERE ROWNUM = 1
				   ");

		return $query;
	}

	function getWaktuOut($kodePegawai, $tanggal) {
		$query = $this->db->query("
					SELECT *
					FROM (
						SELECT TO_CHAR(TPPEG_TGL, 'HH24:MI') TPPEG_TGL
						FROM TRANS_PRESENSI_PEGAWAI TPP
						WHERE
							MST_PEGAWAI_MPG_KODE = '$kodePegawai'
							-- JIKA STATUS WAKTU = SHIFT MALAM, CARI OUT PADA HARI SEBELUMNYA
							AND TRUNC(TPPEG_TGL) = (CASE WHEN (
														  NVL(
															(
																SELECT CASE WHEN RS.RSK_STATUS_WAKTU IN ('3') THEN '1'
																 ELSE '0' END
																FROM TRANS_UBAH_SHIFT TUS
																LEFT JOIN REF_SHIFT RS ON TUS.REF_SHIFT_RSK_KODE = RS.RSK_KODE
																LEFT JOIN MST_SHIFT_HARI MSH ON TUS.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
																LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
																WHERE TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																AND (TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TUS.TUSHIFT_TGL_AWAL AND TUS.TUSHIFT_TGL_AKHIR)
																AND TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D') = RH.RHARI_KODE_DB
																																	),
															(
																SELECT CASE WHEN RS.RSK_STATUS_WAKTU IN ('3') THEN '1'
																 ELSE '0' END
																FROM TRANS_SHIFT_PEGAWAI TSP
																LEFT JOIN REF_SHIFT RS ON TSP.TRANS_SHIFT_RSK_KODE = RS.RSK_KODE
																LEFT JOIN MST_SHIFT_HARI MSH ON TSP.TRANS_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
																LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
																WHERE TSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																AND (TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TSP.TSP_TGL_AWAL AND TSP.TSP_TGL_AKHIR)
																AND TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D') = RH.RHARI_KODE_DB)
															)
														  ) = 1 THEN
														 TO_DATE('$tanggal', 'DD-MM-YYYY')+1
													ELSE
														TO_DATE('$tanggal', 'DD-MM-YYYY')
												  END
												)
							AND TPPEG_STATUS = '2'
							/*AND TPPEG_ISAKTIF = '1'*/
							-- CARI WAKTU OUT YG LEBIH BESAR DARI WAKTU IN
							AND TPPEG_TGL > NVL(
											(SELECT TPPEG_TGL
											  FROM (
															  SELECT SUB_TPP.TPPEG_TGL
															  FROM TRANS_PRESENSI_PEGAWAI SUB_TPP
															  WHERE
																			  SUB_TPP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																			  AND to_char(SUB_TPP.TPPEG_TGL, 'DD-MM-YYYY') = '$tanggal'
																			  AND SUB_TPP.TPPEG_STATUS = '1'
																			  AND SUB_TPP.TPPEG_ISAKTIF = '1'
															  ORDER BY SUB_TPP.TPPEG_TGL DESC
															  )
											  WHERE ROWNUM = 1 
											), TO_DATE('$tanggal', 'DD-MM-YYYY')
										) 
							-- CARI PRESENSI IN PADA SHIFT SELANJUTNYA
							AND TRUNC(TPPEG_TGL) <=
									NVL((SELECT TRUNC(TPPEG_TGL)
									  FROM (
											SELECT SUB_TPP.TPPEG_TGL
											FROM TRANS_PRESENSI_PEGAWAI SUB_TPP
											WHERE
												SUB_TPP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
												AND SUB_TPP.TPPEG_STATUS = '1'
												AND SUB_TPP.TPPEG_ISAKTIF = '1'
												--AND TO_CHAR(SUB_TPP.TPPEG_TGL, 'DD-MM-YYYY') = '$tanggal'
												AND TRUNC(SUB_TPP.TPPEG_TGL) = (CASE WHEN (
																						NVL(
																						  (
																							SELECT CASE WHEN RS.RSK_STATUS_WAKTU IN ('3') THEN '1'
																							 ELSE '0' END
																							FROM TRANS_UBAH_SHIFT TUS
																							LEFT JOIN REF_SHIFT RS ON TUS.REF_SHIFT_RSK_KODE = RS.RSK_KODE
																							LEFT JOIN MST_SHIFT_HARI MSH ON TUS.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
																							LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
																							WHERE TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																							AND (TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TUS.TUSHIFT_TGL_AWAL AND TUS.TUSHIFT_TGL_AKHIR)
																							AND TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D') = RH.RHARI_KODE_DB
																						  ),
																						  (
																							SELECT CASE WHEN RS.RSK_STATUS_WAKTU IN ('3') THEN '1'
																							 ELSE '0' END
																							FROM TRANS_SHIFT_PEGAWAI TSP
																							LEFT JOIN REF_SHIFT RS ON TSP.TRANS_SHIFT_RSK_KODE = RS.RSK_KODE
																							LEFT JOIN MST_SHIFT_HARI MSH ON TSP.TRANS_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
																							LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
																							WHERE TSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																							AND (TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TSP.TSP_TGL_AWAL AND TSP.TSP_TGL_AKHIR)
																							AND TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D') = RH.RHARI_KODE_DB)
																						  )
																						) = 1 THEN
																				   TO_DATE('$tanggal', 'DD-MM-YYYY')+1
																		  ELSE
																				  TO_DATE('$tanggal', 'DD-MM-YYYY')
																		END
																)																  

											ORDER BY SUB_TPP.TPPEG_TGL DESC
											)
									  WHERE ROWNUM = 1 
									), TPP.TPPEG_TGL+1) /* end of nvl */
						ORDER BY TPP.TPPEG_TGL DESC
						)
					WHERE ROWNUM = 1
				   ");

		return $query;
	}

	function simpanWaktuIn($kodePegawai, $tanggal, $jamDatang, $refAlasan) {
		$this->db->trans_begin();

		$userId = $this->session->userdata('userid');
		$handkey = $this->db->query("
						SELECT
							MP.MPG_KODE AS MST_PEGAWAI_MPG_KODE
							,LPAD(MP.MPG_HANDKEY, 4, '0') AS HANDKEY
						FROM MST_PEGAWAI MP
						WHERE
							MPG_KODE = '$kodePegawai'
							AND MPG_ISAKTIF = '1'
						")->row()->HANDKEY;

		$this->db->set('LOC_CODE', '127.0.0.1');
		$this->db->set('REMOTENO', '995');
		$this->db->set('TR_DATE',  "TO_DATE('". $tanggal . " " . $jamDatang . "', 'DD-MM-YYYY HH24:MI')", FALSE);
		$this->db->set('EMPL_CODE', $handkey);
		$this->db->set('ACC_CODE', '1');
		$this->db->set('TR_NO', 'SC_FINGER.nextval', FALSE);
		$this->db->insert('HABSEN');

		$this->db->query("
					MERGE INTO TRANS_PRESENSI_PEGAWAI TPP
					USING (
						SELECT
							MP.MPG_KODE AS MST_PEGAWAI_MPG_KODE
							,TO_DATE('$tanggal $jamDatang', 'DD-MM-YYYY HH24:MI') AS TPPEG_TGL
							,'1' AS TPPEG_STATUS
							,NULL AS REF_MSN_PRESENSI_RMPRE_KODE
							,SYSDATE AS TPPEG_LASTUPDATE
							,'$userId' AS TPPEG_USERUPDATE
							,NULL AS TPPEG_IDHABSEN
							,MP.MPG_HANDKEY AS TPPEG_HANDKEY
							,'1' AS TPPEG_ISAKTIF
							,'1' AS TPPEG_IS_MANUAL
							,'$refAlasan' AS REF_ALASAN_PRES_RAPR_KODE
						FROM MST_PEGAWAI MP
						WHERE
							MPG_KODE = '$kodePegawai'
							AND MPG_ISAKTIF = '1'
					) INPUT_MANUAL ON (INPUT_MANUAL.MST_PEGAWAI_MPG_KODE = TPP.MST_PEGAWAI_MPG_KODE 
						   AND TRUNC(INPUT_MANUAL.TPPEG_TGL) = TRUNC(TPP.TPPEG_TGL)
						   AND INPUT_MANUAL.TPPEG_STATUS = TPP.TPPEG_STATUS
						   AND INPUT_MANUAL.TPPEG_IDHABSEN = TPP.TPPEG_IDHABSEN)
					WHEN MATCHED THEN
						UPDATE SET TPP.REF_ALASAN_PRES_RAPR_KODE = INPUT_MANUAL.REF_ALASAN_PRES_RAPR_KODE
							,TPP.TPPEG_LASTUPDATE = INPUT_MANUAL.TPPEG_LASTUPDATE
							,TPP.TPPEG_USERUPDATE = INPUT_MANUAL.TPPEG_USERUPDATE
							,TPP.TPPEG_IS_MANUAL =  INPUT_MANUAL.TPPEG_IS_MANUAL
					WHEN NOT MATCHED THEN
						INSERT (
							TPP.TPPEG_ID,
							TPP.MST_PEGAWAI_MPG_KODE,
							TPP.TPPEG_TGL,
							TPP.TPPEG_STATUS,
							TPP.REF_MSN_PRESENSI_RMPRE_KODE,
							TPP.TPPEG_LASTUPDATE,
							TPP.TPPEG_USERUPDATE,
							TPP.TPPEG_IDHABSEN,
							TPP.TPPEG_HANDKEY,
							TPP.TPPEG_ISAKTIF,
							TPP.TPPEG_IS_MANUAL,
							TPP.REF_ALASAN_PRES_RAPR_KODE
						)
						VALUES (
							SC_TRANS_PRESENSI_PEGAWAI.NEXTVAL,
							INPUT_MANUAL.MST_PEGAWAI_MPG_KODE,
							INPUT_MANUAL.TPPEG_TGL,
							INPUT_MANUAL.TPPEG_STATUS,
							INPUT_MANUAL.REF_MSN_PRESENSI_RMPRE_KODE,
							INPUT_MANUAL.TPPEG_LASTUPDATE,
							INPUT_MANUAL.TPPEG_USERUPDATE,
							SC_FINGER.currval,
							INPUT_MANUAL.TPPEG_HANDKEY,
							INPUT_MANUAL.TPPEG_ISAKTIF,
							INPUT_MANUAL.TPPEG_IS_MANUAL,
							INPUT_MANUAL.REF_ALASAN_PRES_RAPR_KODE
						)
						");
		
		

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function simpanWaktuOut($kodePegawai, $tanggal, $jamPulang, $refAlasan) {
		$this->db->trans_begin();

		$userId = $this->session->userdata('userid');
		$handkey = $this->db->query("
						SELECT
							MP.MPG_KODE AS MST_PEGAWAI_MPG_KODE
							,LPAD(MP.MPG_HANDKEY, 4, '0') AS HANDKEY
						FROM MST_PEGAWAI MP
						WHERE
							MPG_KODE = '$kodePegawai'
							AND MPG_ISAKTIF = '1'
						")->row()->HANDKEY;
		$tanggalShift = $this->db->query("
						SELECT (CASE WHEN (
								  NVL(
									(
										SELECT CASE WHEN RS.RSK_STATUS_WAKTU IN ('3') THEN '1'
										 ELSE '0' END
										FROM TRANS_UBAH_SHIFT TUS
										LEFT JOIN REF_SHIFT RS ON TUS.REF_SHIFT_RSK_KODE = RS.RSK_KODE
										LEFT JOIN MST_SHIFT_HARI MSH ON TUS.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
										LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
										WHERE TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
										AND (TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TUS.TUSHIFT_TGL_AWAL AND TUS.TUSHIFT_TGL_AKHIR)
										AND TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D') = RH.RHARI_KODE_DB),
									(
										SELECT CASE WHEN RS.RSK_STATUS_WAKTU IN ('3') THEN '1'
										 ELSE '0' END
										FROM TRANS_SHIFT_PEGAWAI TSP
										LEFT JOIN REF_SHIFT RS ON TSP.TRANS_SHIFT_RSK_KODE = RS.RSK_KODE
										LEFT JOIN MST_SHIFT_HARI MSH ON TSP.TRANS_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
										LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
										WHERE TSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
										AND (TO_DATE('$tanggal', 'DD-MM-YYYY') BETWEEN TSP.TSP_TGL_AWAL AND TSP.TSP_TGL_AKHIR)
										AND TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'D') = RH.RHARI_KODE_DB)
									)
								  ) = 1 THEN
								 TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY')+1, 'DD-MM-YYYY')
							ELSE
								'$tanggal'
						  END
						) TANGGAL_SHIFT
						FROM DUAL
						")->row()->TANGGAL_SHIFT;

		$this->db->set('LOC_CODE', '127.0.0.1');
		$this->db->set('REMOTENO', '995');
		$this->db->set('TR_DATE',  "TO_DATE('". $tanggal . " " . $jamPulang . "', 'DD-MM-YYYY HH24:MI')", FALSE);
		$this->db->set('EMPL_CODE', $handkey);
		$this->db->set('ACC_CODE', '2');
		$this->db->set('TR_NO', 'SC_FINGER.nextval', FALSE);
		$this->db->insert('HABSEN');

		$this->db->query("
					MERGE INTO TRANS_PRESENSI_PEGAWAI TPP
					USING (
						SELECT
								MP.MPG_KODE AS MST_PEGAWAI_MPG_KODE
								,TO_DATE('$tanggalShift $jamPulang', 'DD-MM-YYYY HH24:MI') AS TPPEG_TGL
								,'2' AS TPPEG_STATUS
								,NULL AS REF_MSN_PRESENSI_RMPRE_KODE
								,SYSDATE AS TPPEG_LASTUPDATE
								,'$userId' AS TPPEG_USERUPDATE
								,NULL AS TPPEG_IDHABSEN
								,MP.MPG_HANDKEY AS TPPEG_HANDKEY
								,'1' AS TPPEG_ISAKTIF
								,'1' AS TPPEG_IS_MANUAL
								,'$refAlasan' AS REF_ALASAN_PRES_RAPR_KODE
						FROM MST_PEGAWAI MP
						WHERE
							MPG_KODE = '$kodePegawai'
							AND MPG_ISAKTIF = '1'
					) INPUT_MANUAL ON (INPUT_MANUAL.MST_PEGAWAI_MPG_KODE = TPP.MST_PEGAWAI_MPG_KODE 
						   AND TRUNC(INPUT_MANUAL.TPPEG_TGL) = TRUNC(TPP.TPPEG_TGL)
						   AND INPUT_MANUAL.TPPEG_STATUS = TPP.TPPEG_STATUS
						   AND INPUT_MANUAL.TPPEG_IDHABSEN = TPP.TPPEG_IDHABSEN)
					WHEN MATCHED THEN
						UPDATE SET TPP.REF_ALASAN_PRES_RAPR_KODE = INPUT_MANUAL.REF_ALASAN_PRES_RAPR_KODE
							,TPP.TPPEG_LASTUPDATE = INPUT_MANUAL.TPPEG_LASTUPDATE
							,TPP.TPPEG_USERUPDATE = INPUT_MANUAL.TPPEG_USERUPDATE
							,TPP.TPPEG_IS_MANUAL =  INPUT_MANUAL.TPPEG_IS_MANUAL
					WHEN NOT MATCHED THEN
						INSERT (
							TPP.TPPEG_ID,
							TPP.MST_PEGAWAI_MPG_KODE,
							TPP.TPPEG_TGL,
							TPP.TPPEG_STATUS,
							TPP.REF_MSN_PRESENSI_RMPRE_KODE,
							TPP.TPPEG_LASTUPDATE,
							TPP.TPPEG_USERUPDATE,
							TPP.TPPEG_IDHABSEN,
							TPP.TPPEG_HANDKEY,
							TPP.TPPEG_ISAKTIF,
							TPP.TPPEG_IS_MANUAL,
							TPP.REF_ALASAN_PRES_RAPR_KODE
						)
						VALUES (
							SC_TRANS_PRESENSI_PEGAWAI.NEXTVAL,
							INPUT_MANUAL.MST_PEGAWAI_MPG_KODE,
							INPUT_MANUAL.TPPEG_TGL,
							INPUT_MANUAL.TPPEG_STATUS,
							INPUT_MANUAL.REF_MSN_PRESENSI_RMPRE_KODE,
							INPUT_MANUAL.TPPEG_LASTUPDATE,
							INPUT_MANUAL.TPPEG_USERUPDATE,
							SC_FINGER.currval,
							INPUT_MANUAL.TPPEG_HANDKEY,
							INPUT_MANUAL.TPPEG_ISAKTIF,
							INPUT_MANUAL.TPPEG_IS_MANUAL,
							INPUT_MANUAL.REF_ALASAN_PRES_RAPR_KODE
						)                                    
						");

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	function getDataNotOkByParams($params) {

		$tglAwal = $params['tglAwal'];
		$tglAkhir = $params['tglAkhir'];
		$kodePegawai = $params['kodePegawai'];
		$isPeriodeTanggal = $params['isPeriodeTanggal'];
		//$isPeriodeBulan = $params['isPeriodeBulan'];
		$bulan = $params['bulan'];
		$tahun = $params['tahun'];

		if ($isPeriodeTanggal == 'true') {
			$dualConnect = "
								SELECT TO_DATE('$tglAwal', 'DD-MM-YYYY') + LEVEL - 1 DT
								FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tglAkhir', 'DD-MM-YYYY') - TO_DATE('$tglAwal', 'DD-MM-YYYY') + 1
								";
		} else {
			$dualConnect = "
								SELECT TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') + LEVEL - 1 DT
								FROM DUAL CONNECT BY LEVEL <= LAST_DAY(TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY')) - TO_DATE('01-$bulan-$tahun', 'DD-MM-YYYY') + 1
								";
		}

		$query = $this->db->query("
						SELECT
							TPPEG_ID,
							TPPEG_IDHABSEN,
							TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') TPPEG_TGL,
							TO_CHAR(TPPEG_TGL, 'HH24:MI:SS') TPPEG_JAM,
							(
								CASE WHEN TPPEG_IS_MANUAL = '1'
										THEN 'INPUT MANUAL'
								ELSE
										REF_MSN_PRESENSI_RMPRE_KODE
								END
							) MESIN,
							RMPRE_NAMA AS NAMA_MESIN,
							TPPEG_HANDKEY,
							TPPEG_STATUS,
							CASE
									WHEN TPPEG_STATUS = '1' THEN 'IN'
									WHEN TPPEG_STATUS = '2' THEN 'OUT'
									ELSE
										'INVALID'
							END AS TPPEG_STATUSTEXT,
							MPG_KODE,
							MPG_NAMA,
							(
								CASE WHEN MPG_GELAR_DEPAN IS NOT NULL
										THEN TRIM(MPG_GELAR_DEPAN) || ' '
										ELSE
												''
								END
								|| MPG_NAMA ||
								CASE WHEN MPG_GELAR_BELAKANG IS NOT NULL
										THEN ', ' || TRIM(MPG_GELAR_BELAKANG)
										ELSE
												''
								END
							) MPG_NAMA_GELAR,
							MSU_KODE,
							MSU_NAMA,
							TPPEG_ISAKTIF,
							REF_ALASAN_PRES_RAPR_KODE as ALASAN_PRESENSI_KODE,
							RAPR_NAMA as ALASAN_PRESENSI_TEXT
						FROM
							TRANS_PRESENSI_PEGAWAI
							JOIN MST_PEGAWAI ON TRANS_PRESENSI_PEGAWAI.TPPEG_HANDKEY = MST_PEGAWAI.MPG_HANDKEY
							JOIN TRANS_UNIT_PEGAWAI ON MST_PEGAWAI.MPG_KODE = TRANS_UNIT_PEGAWAI.MST_PEGAWAI_MPG_KODE
							JOIN MST_UNIT ON TRANS_UNIT_PEGAWAI.MST_UNIT_MSU_KODE = MST_UNIT.MSU_KODE
				LEFT JOIN REF_MESIN_PRESENSI RMP ON RMP.RMPRE_KODE = REF_MSN_PRESENSI_RMPRE_KODE
							LEFT JOIN REF_ALASAN_PRESENSI RAP ON TRANS_PRESENSI_PEGAWAI.REF_ALASAN_PRES_RAPR_KODE = RAP.RAPR_KODE
						WHERE
							TRANS_UNIT_PEGAWAI.TUP_ISAKTIF = '1' AND MST_PEGAWAI.MPG_ISAKTIF = '1'
							AND MPG_KODE = '$kodePegawai'
							AND TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') IN(
							----------------------------------------------------------------------------
								SELECT TO_CHAR(DT, 'DD-MM-YYYY')
								FROM (
									SELECT
										  DT,
										  CASE WHEN
											  /* CEK APAKAH JAM IN-OUT BEDA HARI */
											  NVL(
												(
													SELECT CASE WHEN RS.RSK_STATUS_WAKTU IN ('3') THEN '1'
													 ELSE '0' END
													FROM TRANS_UBAH_SHIFT TUS
													LEFT JOIN REF_SHIFT RS ON TUS.REF_SHIFT_RSK_KODE = RS.RSK_KODE
													LEFT JOIN MST_SHIFT_HARI MSH ON TUS.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
													LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
													WHERE TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
													AND (DT BETWEEN TUS.TUSHIFT_TGL_AWAL AND TUS.TUSHIFT_TGL_AKHIR)
													AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB),
												(
													SELECT CASE WHEN RS.RSK_STATUS_WAKTU IN ('3') THEN '1'
													 ELSE '0' END
													FROM TRANS_SHIFT_PEGAWAI TSP
													LEFT JOIN REF_SHIFT RS ON TSP.TRANS_SHIFT_RSK_KODE = RS.RSK_KODE
													LEFT JOIN MST_SHIFT_HARI MSH ON TSP.TRANS_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
													LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
													WHERE TSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
													AND (DT BETWEEN TSP.TSP_TGL_AWAL AND TSP.TSP_TGL_AKHIR)
													AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB)
												) = '1'
												THEN (
													/* CEK APAKAH TERDAPAT IN / OUT LEBIH DARI DUA PADA SATU HARI */
													CASE WHEN
														(
																	SELECT TPPEG_STATUS
																	FROM TRANS_PRESENSI_PEGAWAI TPP
																	WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																		  AND TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') = TO_CHAR(DT, 'DD-MM-YYYY')
																		  AND TPPEG_STATUS NOT IN('1','2')
																	GROUP BY TPPEG_STATUS HAVING COUNT(TPPEG_STATUS) > 2
														) IS NOT NULL
														THEN '1'
													ELSE
														CASE WHEN
																	(SELECT TPPEG_STATUS
																	FROM TRANS_PRESENSI_PEGAWAI TPP
																	WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																		  AND TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') = TO_CHAR(DT, 'DD-MM-YYYY')
																		  AND TPPEG_STATUS = '1'
																	GROUP BY TPPEG_STATUS HAVING COUNT(TPPEG_STATUS) > 2
																	) IS NOT NULL

																	OR

																	(SELECT TPPEG_STATUS
																	FROM TRANS_PRESENSI_PEGAWAI TPP
																	WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																		  AND TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') = TO_CHAR(DT, 'DD-MM-YYYY')
																		  AND TPPEG_STATUS = '2'
																	GROUP BY TPPEG_STATUS HAVING COUNT(TPPEG_STATUS) > 2
																	) IS NOT NULL THEN '1'
														ELSE
																'0'
														END
													END
												)
										  ELSE
													/* CEK APAKAH TERDAPAT IN / OUT LEBIH DARI SATU PADA SATU HARI */
													CASE WHEN
														(
																	SELECT TPPEG_STATUS
																	FROM TRANS_PRESENSI_PEGAWAI TPP
																	WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																		  AND TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') = TO_CHAR(DT, 'DD-MM-YYYY')
																		  AND TPPEG_STATUS NOT IN('1','2')
																	GROUP BY TPPEG_STATUS HAVING COUNT(TPPEG_STATUS) > 1

														) IS NOT NULL
														THEN '1'
													ELSE
														CASE WHEN
																	(SELECT TPPEG_STATUS
																	FROM TRANS_PRESENSI_PEGAWAI TPP
																	WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																		  AND TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') = TO_CHAR(DT, 'DD-MM-YYYY')
																		  AND TPPEG_STATUS = '1'
																	GROUP BY TPPEG_STATUS HAVING COUNT(TPPEG_STATUS) > 1
																	) IS NOT NULL

																	OR

																	(SELECT TPPEG_STATUS
																	FROM TRANS_PRESENSI_PEGAWAI TPP
																	WHERE MST_PEGAWAI_MPG_KODE = '$kodePegawai'
																		  AND TO_CHAR(TPPEG_TGL, 'DD-MM-YYYY') = TO_CHAR(DT, 'DD-MM-YYYY')
																		  AND TPPEG_STATUS = '2'
																	GROUP BY TPPEG_STATUS HAVING COUNT(TPPEG_STATUS) > 1
																	) IS NOT NULL THEN '1'
														ELSE
																'0'
														END
													END
										  END STATUS_NOT_OK
									FROM (
										$dualConnect
									)

								)
								WHERE STATUS_NOT_OK = '1'
								---------------------------------
							)
						ORDER BY MPG_NAMA ASC, TO_DATE(TPPEG_TGL, 'DD-MM-YYYY') ASC, TO_DATE(TPPEG_JAM, 'HH24:MI:SS') ASC
						");

		return $query;
	}

	function getDataAlasanPresensi() {
		$query = $this->db->query("
								SELECT RAPR_KODE
										,RAPR_NAMA
								FROM REF_ALASAN_PRESENSI
								WHERE
										RAPR_IS_AKTIF = '1'
								ORDER BY LOWER(RAPR_NAMA)
							   ");

		return $query;
	}

	function dbCountInputManualPerMonth($kodePegawai, $tanggal) {
		$query = $this->db->query("
				SELECT COUNT(TPP.TPPEG_ID) JML_MAX_INPUT_MANUAL
				FROM TRANS_PRESENSI_PEGAWAI TPP
				WHERE TPP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
						AND TO_CHAR(TPP.TPPEG_TGL, 'MM-YYYY') = TO_CHAR(TO_DATE('$tanggal', 'DD-MM-YYYY'), 'MM-YYYY')
						AND NVL(TPP.TPPEG_IS_MANUAL, '0') = '1'
				");

		return $query->row()->JML_MAX_INPUT_MANUAL;
	}

	function dbIsSpesialis($kodePegawai) {
		$query = $this->db->query("
				SELECT COUNT(MP.MPG_KODE) JML 
				FROM MST_PEGAWAI MP
				INNER JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
				JOIN MST_SMF MS ON MS.MSMF_KODE = MP.MST_SMF_MSMF_KODE
				WHERE MS.MSMF_KODE NOT IN('24') -- SEMUA DOKTER KECUALI SMF DOKTER UMUM
								AND MP.MPG_KODE = '$kodePegawai'
				");

		return $query->row()->JML;
	}
	
	function dbGetUserMultiGroup($params) {
		$where = array();

		if(!empty($params['userId'])) {
			$userId = $params['userId'];
			$where[] = "MST_USER_MU_ID = '$userId'";
		}
		if(!empty($params['groupId'])) {
			$groupId = $params['groupId'];
			$where[] = "MST_GRUP_MG_ID = '$groupId'";
		}

		$clause = '';
		if(!empty($where)) {
			$clause .= "AND " . implode(' AND ', $where);
		}

		$query = $this->db->query("
					SELECT *
					FROM MST_GROUP_USER MGU
					WHERE NVL(MGU_ISAKTIF, '1') = '1'
					$clause
				");

		return $query;
	}

	function dbIsOpenForManualInput($kodePegawai, $strUnitInputUnlimit) {
		$query = $this->db->query("
			SELECT 1 AS RETVALUE
			FROM MST_PEGAWAI MP
			INNER JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			WHERE 
				TUP.MST_UNIT_MSU_KODE = '$strUnitInputUnlimit'
				AND MP.MPG_KODE = '$kodePegawai'                
			");
		if($query->num_rows() > 0) {
			return $query->row()->RETVALUE;
		} else {
			return 0;
		}
	}
	
	function dbRemovePresensi($params = array()) {
	$idTrans = !empty($params['idTrans'])? $params['idTrans']: '';
	$response = array(
		'status' => FALSE,
		'msg' => "Parameter yang dikirim tidak valid."
	);
	
	if($idTrans) {
		$data = $this->db->query("
		SELECT *
		FROM TRANS_PRESENSI_PEGAWAI TPP
		LEFT JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON DTPK.MST_PEGAWAI_MPG_KODE = TPP.MST_PEGAWAI_MPG_KODE AND TRUNC(DTPK.DTPK_TANGGAL) = TRUNC(TPP.TPPEG_TGL)
		WHERE TPP.TPPEG_ID = $idTrans
		");
		
		if($data->num_rows() > 0) {
		$row = $data->row();
		
		if($row->DTPK_ID) {
			if($row->DTPK_IS_VERIF) {
			$response['msg'] = "Data presensi sudah diverifikasi. Untuk dapat menghapus presensi manual, silakan batal verif sinkronisasi lebih dahulu.";

			return $response;			
			}
		}
		
		} else {
		$response['msg'] = "Data transaksi tidak ditemukan. Silakan transfer ulang presensi kemudian coba kembali.";
		
		return $response;
		}
		
		$this->db->where("TPPEG_ID", $idTrans);
		$query = $this->db->delete("TRANS_PRESENSI_PEGAWAI");
		
		if($query) {
		$response['msg'] = "Data presensi manual berhasil dihapus.";
		} else {
		$response['msg'] = "Terjadi kesalahan saat proses hapus data presensi.<br>Untuk bantuan, silakan hubungi<i>system support.</i>";
		}
		
		$response['status'] = $query;
	} else {
		$response['msg'] = "Data transaksi tidak ditemukan. Penghapusan data tidak dapat dilanjutkan.";
	}
	
	return $response;
	}

}

/*
 * End of file transfer_kehadiran_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */
