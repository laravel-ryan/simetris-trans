<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_lembur_pegawai_model extends MY_Model {

	public function __construct() {
		parent::__construct();

		$this->db = $this->load->database('sdm', true);
	}

	public function getListLembur($tgl_lembur_start_filter = '', $tgl_lembur_end_filter = '', $nip_filter = '', $nama_filter = '', $status_verif_filter = '', $unit_instalasi_filter, $nomor_pengajuan_filter, $id_pengajuan = FALSE)
	{
		$where = "";

		if($tgl_lembur_start_filter AND $tgl_lembur_end_filter){
			if($where == ''){
				$where = " WHERE TRUNC(TPLP.TPLP_TGL) BETWEEN TO_DATE('$tgl_lembur_start_filter', 'DD-MM-YYYY') AND TO_DATE('$tgl_lembur_end_filter', 'DD-MM-YYYY')";
			}
			else{
				$where .= " AND TRUNC(TPLP.TPLP_TGL) BETWEEN TO_DATE('$tgl_lembur_start_filter', 'DD-MM-YYYY') AND TO_DATE('$tgl_lembur_end_filter', 'DD-MM-YYYY')";
			}
		}

		if(!$tgl_lembur_start_filter AND $tgl_lembur_end_filter){
			if($where == ''){
				$where = " WHERE TRUNC(TPLP.TPLP_TGL) <= TO_DATE('$tgl_lembur_end_filter', 'DD-MM-YYYY')";
			}
			else{
				$where .= " AND TRUNC(TPLP.TPLP_TGL) <= TO_DATE('$tgl_lembur_end_filter', 'DD-MM-YYYY')";
			}
		}

		if($tgl_lembur_start_filter AND !$tgl_lembur_end_filter){
			if($where == ''){
				$where = " WHERE TRUNC(TPLP.TPLP_TGL) >= TO_DATE('$tgl_lembur_start_filter', 'DD-MM-YYYY')";
			}
			else{
				$where .= " AND TRUNC(TPLP.TPLP_TGL) >= TO_DATE('$tgl_lembur_start_filter', 'DD-MM-YYYY')";
			}
		}

		if($nip_filter){
			if($where == ''){
				$where = " WHERE UPPER(MP.MPG_NIP) LIKE UPPER('%".$nip_filter."%')";

			}
			else{
				$where .= " AND UPPER(MP.MPG_NIP) LIKE UPPER('%".$nip_filter."%')";
			}
		}
		if($nama_filter){
			if($where == ''){
				$where = " WHERE UPPER(MP.MPG_NAMA) LIKE UPPER('%".$nama_filter."%')";

			}
			else{
				$where .= " AND UPPER(MP.MPG_NAMA) LIKE UPPER('%".$nama_filter."%')";
			}
		}
		if($status_verif_filter){
			if($where == ''){
				$where = " WHERE TLP_IS_VERIF_SDM ='".$status_verif_filter."'";

			}
			else{
				$where .= " AND TLP_IS_VERIF_SDM ='".$status_verif_filter."'";
			}
			
		}
		if($unit_instalasi_filter){
			if($where == ''){
				$where = " WHERE MU.MSU_KODE = '".$unit_instalasi_filter."'";

			}
			else{
				$where .= " AND MU.MSU_KODE = '".$unit_instalasi_filter."'";
			}
			
		}
		if($nomor_pengajuan_filter){
			if($where == ''){
				$where = " WHERE TPLP.TPLP_NO = '".$nomor_pengajuan_filter."'";
			}
			else{
				$where .= " AND TPLP.TPLP_NO = '".$nomor_pengajuan_filter."'";
			}
			
		}

		if($id_pengajuan){
			if($where == ''){
				$where = " WHERE TPLP.TPLP_ID = '".$id_pengajuan."'";
			}
			else{
				$where .= " AND TPLP.TPLP_ID = '".$id_pengajuan."'";
			}
		}

		$sql = "SELECT 
				TLP.TLP_ID AS ID,
				TO_CHAR(TLP.TLP_TANGGAL, 'DD-MM-YYYY') AS TGL_LEMBUR,
				MP.MPG_KODE,
				MP.MPG_NIP AS NIP,
				MP.MPG_NAMA||' ('||MP.MPG_NIP||') ' AS NAMA_NIP,
				MP.MPG_GELAR_DEPAN||' '||MP.MPG_NAMA||' '||MP.MPG_GELAR_BELAKANG AS NAMA,
				/*TO_CHAR(TLP.TLP_TANGGAL, 'DD-MM-YYYY') ||', '|| TO_CHAR(TLP.TLP_JAM_AWAL, 'HH24:MI')||' - '||TO_CHAR(TLP.TLP_JAM_AKHIR, 'HH24:MI')
				||' ( '|| trunc(24*mod(TLP_JAM_AKHIR - TLP_JAM_AWAL,1))||' jam'||' '||trunc(mod(mod(TLP_JAM_AKHIR - TLP_JAM_AWAL,1)*24,1)*60 )||' menit' ||' ) ' AS JAM_DIAJUKAN,*/
				trunc(24*mod(TLP_JAM_AKHIR - TLP_JAM_AWAL,1))||' JAM'||' '||trunc(mod(mod(TLP_JAM_AKHIR - TLP_JAM_AWAL,1)*24,1)*60 )||' MENIT' AS JML_JAM_DIAJUKAN_TEXT,
				NVL(TO_CHAR(DTPK.DTPK_JAM_MULAI_LEMBUR, 'HH24:MI'), '00:00') ||' - '||
				NVL(TO_CHAR(DTPK.DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI'), '00:00') AS JAM_PRESENSI,
				CASE 
				WHEN DTPK.DTPK_IS_VERIF = '1'
				THEN
				NVL(trunc(24*mod(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR,1)),0)||' JAM'||' '||NVL(trunc(mod(mod(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR,1)*24,1)*60 ),0)||' MENIT' 
				ELSE 
				'Absensi belum diverif'
				END AS JML_JAM_PRESENSI,
				/**BEGIN JUMLAH LEBIH KERJA**/
				/**,(
				                    CASE WHEN TO_CHAR(FLOOR((NVL(DTPK.DTPK_JML_LEMBUR, (DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR+NVL((DTPK.DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60)-NVL(DTPK.DTPK_JML_TERLAMBAT, 0)) / 60), '99') > 0
				                        THEN LPAD(TRIM(TO_CHAR(FLOOR((NVL(DTPK.DTPK_JML_LEMBUR, (DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR+NVL((DTPK.DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60)-NVL(DTPK.DTPK_JML_TERLAMBAT, 0)) / 60), '99')), 2, '0')
				                        ELSE '00'
				                    END
				                    || ':' ||
				                    CASE WHEN TO_CHAR(MOD((NVL(DTPK.DTPK_JML_LEMBUR, (DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR+NVL((DTPK.DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60)-NVL(DTPK.DTPK_JML_TERLAMBAT, 0)), 60), '99') > 0
				                        THEN  LPAD(TRIM(TO_CHAR(MOD((NVL(DTPK.DTPK_JML_LEMBUR, (DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR+NVL((DTPK.DTPK_JML_TERLAMBAT/60/24), 0)) * 24 * 60)-NVL(DTPK.DTPK_JML_TERLAMBAT, 0)), 60), '99')), 2, '0')
				                        ELSE '00'
				                    END
				                 ) AS JML_JAM_PRESENSI,
				**/
				/** END OF JUMLAH LEBIH KERJA**/
				CASE 
				WHEN TLP_JUMLAH_JAM_VERIF IS NULL OR TLP_JUMLAH_JAM_VERIF = 0 THEN  'belum ada'
				ELSE TRUNC(TLP_JUMLAH_JAM_VERIF)||' JAM '||ROUND((TLP_JUMLAH_JAM_VERIF - TRUNC(TLP_JUMLAH_JAM_VERIF))*60)||' MENIT'
				END AS JML_JAM_DISETUJUI_TEXT,
				TLP_JUMLAH_JAM_VERIF AS JAM_DISETUJUI,
				TLP.TLP_IS_VERIF_SDM AS STATUS_VERIF,
				TPLP.TPLP_IS_BATAL AS IS_BATAL_PENGAJUAN,
				TLP.TLP_IS_BATAL AS IS_BATAL_LEMBUR,
				RSP.RJPG_NAMA AS STATUS_PEGAWAI
				FROM TRANS_LEMBUR_PEGAWAI TLP
				LEFT JOIN TRANS_PENGAJUAN_LEMBUR_PEG TPLP ON TPLP.TPLP_ID = TLP.TRANS_PENGAJU_LEMB_PEG_TPLP_ID
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE
				LEFT JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON DTPK.MST_PEGAWAI_MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE AND TRUNC(DTPK_JAM_MULAI_LEMBUR) = TRUNC(TLP.TLP_TANGGAL)
				LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TPLP.MST_UNIT_MSU_KODE
				LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
				$where
				ORDER BY TLP.TLP_TANGGAL DESC, MP.MPG_NAMA
				";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getDetailPerlemburan($arrIdTLP)
	{
		$sql = "SELECT 
					TPLP.TPLP_ID
					,TLP.TLP_ID AS ID
					,TPLP.TPLP_BULAN_PENGAJUAN AS BULAN_PENGAJUAN
					,MP.MPG_NIP
					,MP.MPG_KODE
					,MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG AS NAMA
					,TO_CHAR(TLP.TLP_TANGGAL, 'DD-MM-YYYY') AS TGL_LEMBUR
					,trunc(24 * mod(TLP_JAM_AKHIR - TLP_JAM_AWAL, 1)) || ' JAM' || ' ' || trunc(mod(mod(TLP_JAM_AKHIR - TLP_JAM_AWAL, 1) * 24, 1) * 60) || ' MENIT' AS JML_JAM_DIAJUKAN_TEXT
					,NVL(24 * (TLP.TLP_JAM_AKHIR - TLP.TLP_JAM_AWAL),0) AS JML_JAM_DIAJUKAN
					,NVL(TO_CHAR(DTPK.DTPK_JAM_MULAI_LEMBUR, 'HH24:MI'), '00:00') || ' - ' || NVL(TO_CHAR(DTPK.DTPK_JAM_AKHIR_LEMBUR, 'HH24:MI'), '00:00') AS JAM_PRESENSI
					,CASE 
						WHEN DTPK.DTPK_IS_VERIF = '1'
							THEN NVL(trunc(24 * mod(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR, 1)), 0) || ' JAM' || ' ' || NVL(trunc(mod(mod(DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR, 1) * 24, 1) * 60), 0) || ' MENIT'
						ELSE 'belum ada'
						END AS JML_JAM_PRESENSI
					,NVL(24 * (DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR),0) AS JML_JAM_PRESENSI_NUMERIC
					,CASE 
						WHEN TLP_JUMLAH_JAM_VERIF IS NULL
							OR TLP_JUMLAH_JAM_VERIF = 0
							THEN 0
						ELSE TRUNC(TLP_JUMLAH_JAM_VERIF)
						END AS JAM_VERIF
					,CASE 
						WHEN TLP_JUMLAH_JAM_VERIF IS NULL
							OR TLP_JUMLAH_JAM_VERIF = 0
							THEN 0
						ELSE ROUND((TLP_JUMLAH_JAM_VERIF - TRUNC(TLP_JUMLAH_JAM_VERIF)) * 60)
						END AS MENIT_VERIF
					,CASE 
						WHEN TLP_JUMLAH_JAM_LEMBUR IS NULL
							OR TLP_JUMLAH_JAM_LEMBUR = 0
							THEN 0
						ELSE TRUNC(TLP_JUMLAH_JAM_LEMBUR)
						END AS JAM_LEMBUR
					,CASE 
						WHEN TLP_JUMLAH_JAM_LEMBUR IS NULL
							OR TLP_JUMLAH_JAM_LEMBUR = 0
							THEN 0
						ELSE ROUND((TLP_JUMLAH_JAM_LEMBUR - TRUNC(TLP_JUMLAH_JAM_LEMBUR)) * 60)
						END AS MENIT_LEMBUR
					,CASE 
						WHEN TLP_JUMLAH_JAM_LEMBUR IS NULL
							OR TLP_JUMLAH_JAM_LEMBUR = 0
							THEN 0
						ELSE TLP_JUMLAH_JAM_LEMBUR
						END AS JAM_LEMBUR_NUMERIC
					,TLP.TLP_KET_VERIF
					,TLP.TLP_NOMINAL_VERIF
					,TLP.TLP_NOMINAL_LEMBUR
					,SUBJF.JABFUNG_KODE AS JABFUNG_KODE
					,SUBJF.JABFUNG_TEXT AS JABFUNG_TEXT
					,MP.REF_STATUS_PEG_RSPG_KODE AS STATUS_PEGAWAI
					,RSP.RJPG_NAMA AS STATUS_PEGAWAI_TEXT
					,TPLP.TPLP_IS_DENGAN_MAKAN AS IS_DENGAN_MAKAN
					,TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE AS GOLONGAN
					--,NVL(RSA.RSA_JENIS,0) AS IS_HARI_KERJA
					,RSA.RSA_JENIS AS IS_HARI_KERJA
					,TLP.TLP_IS_VERIF_SDM AS STATUS_VERIF
					,TPLP.TPLP_IS_BATAL AS IS_BATAL_PENGAJUAN
					,TLP.TLP_IS_BATAL AS IS_BATAL_LEMBUR
					,CASE 
					WHEN TLP.TLP_JUMLAH_JAM_VERIF IS NULL OR TLP.TLP_JUMLAH_JAM_VERIF = 0 THEN  'belum ada'
					ELSE TRUNC(TLP.TLP_JUMLAH_JAM_VERIF)||' JAM '||ROUND((TLP.TLP_JUMLAH_JAM_VERIF - TRUNC(TLP.TLP_JUMLAH_JAM_VERIF))*60)||' MENIT'
					END AS JML_JAM_DISETUJUI_TEXT
					,TLP.TLP_IS_VERIF_KEU AS STATUS_VERIF_KEUANGAN
					,TLP.TLP_KET_VERIF_KEU AS KETERANGAN_VERIF_KEUANGAN
					,TO_CHAR(TLP.TLP_TGL_VERIF_KEU, 'DD-MM-YYYY') AS TGL_VERIF_KEUANGAN
					,TLP.TLP_USER_VERIF_KEU AS USER_VERIF_KEUANGAN
				FROM TRANS_LEMBUR_PEGAWAI TLP
				LEFT JOIN TRANS_PENGAJUAN_LEMBUR_PEG TPLP ON TPLP.TPLP_ID = TLP.TRANS_PENGAJU_LEMB_PEG_TPLP_ID
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE
				LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
				LEFT JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON DTPK.MST_PEGAWAI_MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE
					AND TRUNC(DTPK_JAM_MULAI_LEMBUR) = TRUNC(TLP.TLP_TANGGAL) AND NVL(24 * (DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR), 0) != 0
				LEFT JOIN REF_STATUS_ABSEN RSA ON DTPK.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
				LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TPLP.MST_UNIT_MSU_KODE
				LEFT JOIN (
					SELECT ROW_NUMBER() OVER (
							PARTITION BY TJF.MST_PEGAWAI_MPG_KODE ORDER BY TJF.TJFPEG_TGL_SKMULAI DESC
							) AS RN
						,TJF.REF_JN_JB_FNG_RJJABF_KOD AS JABFUNG_KODE
						,RJJF.RJJABF_NAMA AS JABFUNG_TEXT
						,TJF.MST_PEGAWAI_MPG_KODE
					FROM TRANS_JAB_FUNGSIONAL_PEG TJF
					LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJF.REF_JN_JB_FNG_RJJABF_KOD
					WHERE (
							CASE 
								WHEN TJF.TJFPEG_MASA_JABATAN IS NOT NULL
									AND (SYSDATE <= ADD_MONTHS(TJF.TJFPEG_TGL_SKMULAI, TJF.TJFPEG_MASA_JABATAN))
									THEN 1
								WHEN TJF.TJFPEG_MASA_JABATAN IS NULL
									AND (TJF.TJFPEG_TGL_SKSELESAI > SYSDATE)
									THEN 1
								ELSE 0
								END
							) = 1
						AND TJF.TJFPEG_ISAKTIF = '1'
					) SUBJF ON SUBJF.MST_PEGAWAI_MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE  AND SUBJF.RN = 1
				LEFT JOIN TRANS_GOLONGAN_PEGAWAI TGP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE AND TGP.TGP_ISAKTIF = '1'
				WHERE TLP.TLP_ID IN ('$arrIdTLP') AND TLP.TLP_IS_BATAL = '0'
				ORDER BY TLP.TLP_TANGGAL DESC
					,MP.MPG_NAMA";
							//echo "<pre>"; var_dump($sql); die();
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getSALMinMax($TGL_LEMBUR, $STATUS_PEGAWAI, $IS_HARI_KERJA)
	{
		$sql = "SELECT MIN(NVL(SAL.SAL_MIN_JAM,0)) AS MIN_JAM
				,MAX(NVL(SAL.SAL_MAX_JAM,0)) AS MAX_JAM
				FROM SET_ATURAN_LEMBUR SAL
				WHERE 
				TO_DATE('$TGL_LEMBUR', 'DD-MM-YYYY') >= SAL.SAL_TGL_AWAL 
				AND TO_DATE('$TGL_LEMBUR', 'DD-MM-YYYY') <= SAL.SAL_TGL_AKHIR
				AND (('|'||SAL.REF_STATUS_PEG_RSPG_KODE||'|' LIKE '%|'||'$STATUS_PEGAWAI'||'|%') OR SAL.REF_STATUS_PEG_RSPG_KODE IS NULL)
				AND (SAL_JENIS_HARI = '".$IS_HARI_KERJA."')";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function getSAL($TGL_LEMBUR, $STATUS_PEGAWAI, $JUMLAH_JAM_PRESENSI, $IS_HARI_KERJA)
	{
		$sql = "SELECT 
					CASE 
						WHEN SAL.SAL_MIN_JAM IS NULL
							THEN 'MIN Jam belum disetting'
						ELSE TRUNC(SAL.SAL_MIN_JAM) || ' JAM ' || ROUND((SAL.SAL_MIN_JAM - TRUNC(SAL.SAL_MIN_JAM)) * 60) || ' MENIT'
						END AS MIN_JAM_LEMBUR
					,CASE 
						WHEN SAL.SAL_MAX_JAM IS NULL
							THEN 'MAX Jam belum disetting'
						ELSE TRUNC(SAL.SAL_MAX_JAM) || ' JAM ' || ROUND((SAL.SAL_MAX_JAM - TRUNC(SAL.SAL_MAX_JAM)) * 60) || ' MENIT'
						END AS MAX_JAM_LEMBUR
					,NVL(SAL.SAL_MIN_JAM,0) AS MIN_JAM_LEMBUR_NUMERIC
					,NVL(SAL.SAL_MAX_JAM,0) AS MAX_JAM_LEMBUR_NUMERIC
					,SAL.SAL_MAKS_PENGAJUAN_BULAN_KE AS MAKS_BULAN_PENGAJUAN
					,NVL(SAL.SAL_ATURAN_PEMBULATAN_JAM, 2) AS ATURAN_PEMBULATAN_JAM
					,NVL(SAL.SAL_PENGALI_LEMBUR_PERJAM, 0) AS PENGALI_LEMBUR_PERJAM
				FROM SET_ATURAN_LEMBUR SAL
				WHERE 
				TO_DATE('$TGL_LEMBUR', 'DD-MM-YYYY') >= SAL.SAL_TGL_AWAL 
				AND TO_DATE('$TGL_LEMBUR', 'DD-MM-YYYY') <= SAL.SAL_TGL_AKHIR
				AND (('|'||SAL.REF_STATUS_PEG_RSPG_KODE||'|' LIKE '%|'||'$STATUS_PEGAWAI'||'|%') OR SAL.REF_STATUS_PEG_RSPG_KODE IS NULL)
				AND ($JUMLAH_JAM_PRESENSI >= SAL.SAL_MIN_JAM AND $JUMLAH_JAM_PRESENSI <= SAL.SAL_MAX_JAM)
				AND (SAL_JENIS_HARI = '".$IS_HARI_KERJA."')";
		$query = $this->db->query($sql);
		return $query->row_array();
	}
	public function getSANL($TGL_LEMBUR = '', $STATUS_PEGAWAI = '', $GOLONGAN ='')
	{
		$WHERE = '';
		if($GOLONGAN != ''){
			//permintaan mba yeni, golongan dicari parentnya
			$this->db->select('RGPG_PARENT');
			$this->db->where(array('RGPG_KODE'=>$GOLONGAN));
			$query = $this->db->get('REF_GOLONGAN_PEGAWAI');
			$result = $query->row_array();
			$GOLONGAN_PARENT = '';
			if($result){
				if($result['RGPG_PARENT'] == ''){
					$GOLONGAN_PARENT = $GOLONGAN;
				}
				else{
					$GOLONGAN_PARENT = $result['RGPG_PARENT'];
				}
				
				$WHERE = "AND (('|' || SANL.REF_GOLONGAN_PEG_RGPG_KODE || '|' LIKE '%|' || '".$GOLONGAN_PARENT."' || '|%') OR (SANL.REF_GOLONGAN_PEG_RGPG_KODE IS NULL))";
			}
		}

		$sql = "SELECT 
					SANL.SANL_NOMINAL_LEMBUR_PER_JAM AS NOMINAL_LEMBUR
					,SANL.SANL_NOMINAL_UANG_MAKAN AS NOMINAL_UANG_MAKAN 
				FROM SET_ATURAN_NOMINAL_LEMBUR SANL
				WHERE 
				TO_DATE('".$TGL_LEMBUR."', 'DD-MM-YYYY') >= SANL.SANL_TGL_AWAL
				AND TO_DATE('".$TGL_LEMBUR."', 'DD-MM-YYYY') <= SANL.SANL_TGL_AKHIR
				".$WHERE."
				AND (('|' || SANL.REF_STATUS_PEG_RSPG_KODE  || '|' LIKE '%|' || '".$STATUS_PEGAWAI."' || '|%') OR (SANL.REF_STATUS_PEG_RSPG_KODE IS NULL))
			";

		// if($NIP == '201501197906135490'){
		// 			echo "<pre>"; var_dump($sql); die();
		// }
		$query = $this->db->query($sql);
		$result = $query->row_array();

		$msg = '';
		if(!$result){
			$sql_status = "SELECT 
					SANL.SANL_NOMINAL_LEMBUR_PER_JAM AS NOMINAL_LEMBUR
					,SANL.SANL_NOMINAL_UANG_MAKAN AS NOMINAL_UANG_MAKAN 
				FROM SET_ATURAN_NOMINAL_LEMBUR SANL
				WHERE 
				TO_DATE('".$TGL_LEMBUR."', 'DD-MM-YYYY') >= SANL.SANL_TGL_AWAL
				AND TO_DATE('".$TGL_LEMBUR."', 'DD-MM-YYYY') <= SANL.SANL_TGL_AKHIR
				AND (('|' || SANL.REF_STATUS_PEG_RSPG_KODE  || '|' LIKE '%|' || '".$STATUS_PEGAWAI."' || '|%') OR (SANL.REF_STATUS_PEG_RSPG_KODE IS NULL))
			";
			$query_status = $this->db->query($sql_status);
			if($query_status->num_rows() < 1){
				$msg = 'status pegawai tidak ada di aturan nominal';
			}
			if($GOLONGAN != ''){
				$sql_golongan = "SELECT 
					SANL.SANL_NOMINAL_LEMBUR_PER_JAM AS NOMINAL_LEMBUR
					,SANL.SANL_NOMINAL_UANG_MAKAN AS NOMINAL_UANG_MAKAN 
				FROM SET_ATURAN_NOMINAL_LEMBUR SANL
				WHERE 
				TO_DATE('".$TGL_LEMBUR."', 'DD-MM-YYYY') >= SANL.SANL_TGL_AWAL
				AND TO_DATE('".$TGL_LEMBUR."', 'DD-MM-YYYY') <= SANL.SANL_TGL_AKHIR
				$WHERE
				";
				$query_golongan = $this->db->query($sql_golongan);
				if($query_golongan->num_rows() < 1){
					if($msg == ''){
						$msg = 'golongan pegawai tidak ada di aturan nominal';						
					}
					else{
						$msg .= ' dan golongan pegawai tidak ada di aturan nominal';	
					}
				}
			}
		}
		$return = array(
			'result'=>$result,
			'msg'=>$msg
		);

		return $return;
	}
	public function simpanVerif($post)
	{
		$this->db->trans_begin();

		$this->db->set('TLP_NOMINAL_LEMBUR', $post['TLP_NOMINAL_LEMBUR']);
		$this->db->set('TLP_NOMINAL_VERIF', $post['TLP_NOMINAL_VERIF']);
		$this->db->set('TLP_JUMLAH_JAM_VERIF', $post['TLP_JUMLAH_JAM_VERIF']);
		$this->db->set('TLP_JUMLAH_JAM_LEMBUR', $post['TLP_JUMLAH_JAM_LEMBUR']);
		$this->db->set('TLP_IS_VERIF_SDM', $post['TLP_IS_VERIF_SDM']);
		$this->db->set('TLP_KET_VERIF', $post['TLP_KET_VERIF']);
		$this->db->set('TLP_TGL_VERIF', 'SYSDATE', FALSE);
		$this->db->set('TLP_USER_VERIF', $post['id_user']);
		$this->db->set('TLP_INSERTDATE', 'SYSDATE', FALSE);
		$this->db->set('TLP_USERINSERT', $post['id_user']);
		$this->db->set('TLP_USERUPDATE', $post['id_user']);
		$this->db->set('TLP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TLP_NOMINAL_TOTAL_LEMBUR', $post['TLP_NOMINAL_LEMBUR']);
		$this->db->set('TLP_NOMINAL_TOTAL_VERIF', $post['TLP_NOMINAL_VERIF']);

		$this->db->where('TLP_ID', $post['TLP_ID']);
		$this->db->update('TRANS_LEMBUR_PEGAWAI');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function getListIdLembur($id_pengajuan)
	{
		$this->db->select('TLP_ID');
		$this->db->where(array('TRANS_PENGAJU_LEMB_PEG_TPLP_ID'=>$id_pengajuan));
		$query = $this->db->get('TRANS_LEMBUR_PEGAWAI');
		$result = $query->result_array();
		$ret = array();
		foreach ($result as $key => $row) {
			$ret[] = $row['TLP_ID'];
		}
		return $ret;
	}
	public function verifKeuangan($id_lembur, $keterangan_verif, $id_user)
	{
		$this->db->trans_begin();

		$this->db->set('TLP_IS_VERIF_KEU', '1');
		$this->db->set('TLP_KET_VERIF_KEU', $keterangan_verif);
		$this->db->set('TLP_TGL_VERIF_KEU', 'SYSDATE', FALSE);
		$this->db->set('TLP_USER_VERIF_KEU', $id_user);
		$this->db->where('TLP_ID', $id_lembur);
		$this->db->update('TRANS_LEMBUR_PEGAWAI');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function isLemburVerif($id_lembur)
	{
		$this->db->select('TLP_IS_VERIF_SDM');
		$query = $this->db->get_where('TRANS_LEMBUR_PEGAWAI', array('TLP_ID' => $id_lembur));
		$result = $query->row_array();
		if($result){
			if($result['TLP_IS_VERIF_SDM'] == '1'){
				return TRUE;
			}
			else{
				return FALSE;
			}
		}
		else{
			return FALSE;
		}
	}

	public function batalVerifKeuangan($id_lembur)
	{
		$this->db->trans_begin();

		$this->db->set('TLP_IS_VERIF_KEU', '0');
		$this->db->set('TLP_KET_VERIF_KEU', '');
		$this->db->set('TLP_TGL_VERIF_KEU', '');
		$this->db->set('TLP_USER_VERIF_KEU', '');
		$this->db->where('TLP_ID', $id_lembur);
		$this->db->update('TRANS_LEMBUR_PEGAWAI');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}

	public function batalVerifSDM($id_lembur, $id_user)
	{
		$this->db->trans_begin();

		$this->db->set('TLP_LASTUPDATE', 'SYSDATE', FALSE);
		$this->db->set('TLP_USERUPDATE', $id_user);
		$this->db->set('TLP_JUMLAH_JAM_VERIF', 0);
		$this->db->set('TLP_IS_VERIF_SDM', '0');
		$this->db->set('TLP_KET_VERIF', '');
		$this->db->set('TLP_TGL_VERIF', '');
		$this->db->set('TLP_USER_VERIF', '');
		$this->db->set('TLP_JUMLAH_JAM_LEMBUR', 0);
		$this->db->set('TLP_NOMINAL_LEMBUR', '');
		$this->db->set('TLP_NOMINAL_VERIF', '');
		$this->db->set('TLP_NOMINAL_PAJAK_LEMBUR', '');
		$this->db->set('TLP_NOMINAL_PAJAK_VERIF', '');
		$this->db->set('TLP_NOMINAL_TOTAL_LEMBUR', '');
		$this->db->set('TLP_NOMINAL_TOTAL_VERIF', '');
		$this->db->set('TLP_IS_VERIF_KEU', 0);
		$this->db->set('TLP_KET_VERIF_KEU', '');
		$this->db->set('TLP_TGL_VERIF_KEU', '');
		$this->db->set('TLP_USER_VERIF_KEU', '');
		$this->db->where('TLP_ID', $id_lembur);
		$this->db->update('TRANS_LEMBUR_PEGAWAI');

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			return FALSE;
		} else {
			$this->db->trans_commit();
			return TRUE;
		}
	}
	public function getPendidikanPegawai($KODE_PEGAWAI)
	{
		$sql = "SELECT *
				FROM (
					SELECT 
						MP.MPG_KODE
						,RP.RPE_KODE
						,ROW_NUMBER() OVER (
							PARTITION BY TPP.MST_PEGAWAI_MPG_KODE ORDER BY RP.RPE_TINGKAT DESC
							) AS RN
					FROM MST_PEGAWAI MP
					LEFT JOIN TRANS_PENDIDIKAN_PEGAWAI TPP ON MP.MPG_KODE = TPP.MST_PEGAWAI_MPG_KODE
					LEFT JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = TPP.REF_PENDIDIKAN_RPE_KODE
					--LEFT JOIN REF_KATEGORI_PENDIDIKAN RKP ON RKP.RKP_KODE = TPP.REF_KAT_PEND_RKP_KODE
					WHERE TPP.TPENPEG_IS_PEGAWAI = '1'
						AND TPP.TPENPEG_IS_DIAKUI_RS = '1'
						AND TPP.TPENPEG_ISAKTIF = '1'
					)
				WHERE RN = '1' AND MPG_KODE = '".$KODE_PEGAWAI."'";
		$query = $this->db->query($sql);
		$result = $query->row_array();
		if($result){
			return $result['RPE_KODE'];
		}
		else{
			return FALSE;
		}
	}
	public function getTelaahTabel($unit, $bulan_pengajuan)
	{
		$sql = "SELECT 
					MP.MPG_KODE AS KODE_PEGAWAI
					,MP.REF_STATUS_PEG_RSPG_KODE AS STATUS_PEGAWAI
					,MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG AS NAMA
					,MP.MPG_NIP AS NIP
					,TGP.NAMA_GOLONGAN
					,CASE 
						WHEN RSA.RSA_JENIS = '1'
							THEN NVL(TLP.TLP_JUMLAH_JAM_VERIF, 0)
						ELSE 0
						END AS JML_JAM_HARI_KERJA
					,CASE 
						WHEN RSA.RSA_JENIS = '0'
							THEN NVL(TLP.TLP_JUMLAH_JAM_VERIF, 0)
						ELSE 0
						END AS JML_JAM_HARI_LIBUR
					,CASE 
						WHEN RSA.RSA_JENIS = '1'
							THEN 1
						ELSE 0
						END AS IS_HARI_KERJA
					,CASE 
						WHEN RSA.RSA_JENIS = '0'
							THEN 1
						ELSE 0
						END AS IS_HARI_LIBUR
					,CASE 
						WHEN TPLP.TPLP_IS_DENGAN_MAKAN = '1'
							THEN 1
						ELSE 0
						END AS MAKAN_LEMBUR
					,TLP.TLP_JUMLAH_JAM_VERIF AS JUMLAH_JAM_VERIF
					,TO_CHAR(TLP.TLP_TANGGAL, 'DD-MM-YYYY') AS TGL_LEMBUR
					,TO_CHAR(TLP.TLP_TANGGAL, 'MM') AS BULAN_LEMBUR
					,TO_CHAR(TLP.TLP_TANGGAL, 'fmDD') AS HARI_LEMBUR_NOLEADINGZERO
					,TLP.TLP_NOMINAL_TOTAL_VERIF AS NOMINAL_TOTAL_VERIF
				FROM TRANS_LEMBUR_PEGAWAI TLP
				LEFT JOIN TRANS_PENGAJUAN_LEMBUR_PEG TPLP ON TPLP.TPLP_ID = TLP.TRANS_PENGAJU_LEMB_PEG_TPLP_ID
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE
				LEFT JOIN (
					SELECT TGP.MST_PEGAWAI_MPG_KODE
						,RG_PARENT.RGPG_NAMA AS NAMA_GOLONGAN
					FROM TRANS_GOLONGAN_PEGAWAI TGP
					LEFT JOIN REF_GOLONGAN_PEGAWAI RG ON RG.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
					LEFT JOIN REF_GOLONGAN_PEGAWAI RG_PARENT ON RG.RGPG_PARENT = RG_PARENT.RGPG_KODE
					WHERE TGP.TGP_ISAKTIF = '1'
						AND ADD_MONTHS(TGP.TGP_TGL_SKMULAI, nvl(TGP.TGP_MASA_JABATAN, 0)) >= sysdate
					) TGP ON MP.MPG_KODE = TGP.MST_PEGAWAI_MPG_KODE
				LEFT JOIN DET_TRANS_PERSONAL_KEHADIRAN DTPK ON DTPK.MST_PEGAWAI_MPG_KODE = TLP.MST_PEGAWAI_MPG_KODE
					AND TRUNC(DTPK_JAM_MULAI_LEMBUR) = TRUNC(TLP.TLP_TANGGAL)
					AND NVL(24 * (DTPK.DTPK_JAM_AKHIR_LEMBUR - DTPK.DTPK_JAM_MULAI_LEMBUR), 0) != 0
				LEFT JOIN REF_STATUS_ABSEN RSA ON DTPK.REF_STATUS_ABSEN_RSA_KODE = RSA.RSA_KODE
				LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TPLP.MST_UNIT_MSU_KODE
				WHERE TO_CHAR(TPLP.TPLP_BULAN_PENGAJUAN, 'MM-YYYY') = '".$bulan_pengajuan."'
					AND MU.MSU_KODE = '".$unit."'
				AND TLP.TLP_IS_VERIF_SDM = '1'
				AND (TLP.TLP_NOMINAL_TOTAL_VERIF != '0' AND TLP.TLP_NOMINAL_TOTAL_VERIF IS NOT NULL )
				--AND TLP_IS_VERIF_KEU = '1'
				ORDER BY MP.MPG_NAMA";
				// echo '<pre>'; var_dump($sql); echo '</pre>'; die();
		$query = $this->db->query($sql);
		$result = $query->result_array();
		return $result;
	}

	function getUnitText($msuKode) {

        if (is_array($msuKode)) {
            $msuKode = $msuKode[0];
        }

        $qry = $this->db->query("
                  SELECT MSU_NAMA
                  FROM MST_UNIT
                  WHERE
                     MSU_KODE = '$msuKode'
                     AND MSU_ISAKTIF = '1'
                  ");

        $msuText = '';
        if ($qry->num_rows() > 0) {
            $msuText = $qry->row()->MSU_NAMA;
        }

        return $msuText;
    }
    public function getKabagSDM()
    {
    		$sql = "SELECT 
					MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ' ' || MP.MPG_GELAR_BELAKANG AS NAMA,
					MP.MPG_NIP AS NIP
					FROM MST_UNIT MU
					LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MU.MST_PEGAWAI_MPG_KODE
					WHERE MU.MSU_ISAKTIF = '1' AND MU.MSU_KODE = '0401'
					";
    		$query = $this->db->query($sql);
    		$result = $query->row_array();
    		if($result){
    			return $result;
    		}
    		else{
    			return array(
    				'NAMA'=>'',
    				'NIP'=>''
    			);
    		}
    }
}