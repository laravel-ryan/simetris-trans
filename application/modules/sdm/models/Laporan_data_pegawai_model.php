<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Laporan_data_pegawai_model extends MY_Model {

    public function __construct() {
        parent::__construct();

        $this->db = $this->load->database('sdm', true);
    }

    public function loadLaporan($status = '', $satker = '', $mpg_kode = '', $status_aktif = '')
    {
    	$where = "";
    	if($satker){
			$where = "WHERE SUBTUP.MST_UNIT_MSU_KODE IN (".$satker.")";
    	}
    	if($status){
    		if($where){
				$where .= " AND MP.REF_STATUS_PEG_RSPG_KODE = '".$status."'";
    		}
    		else{
    			$where .= "WHERE MP.REF_STATUS_PEG_RSPG_KODE = '".$status."'";
    		}
    	}
    	//!! NOTES : AWALNYA STATUS MENGGUNAKAN TRANS_STATUS NAMUN KARENA BELUM DIISI JADI PINDAH AKSES KE MST_PEGAWAI
    // 	if($status){
    // 		if($where){
				// $where .= " AND TSP.REF_STATUS_PEG_RSPG_KODE = '".$status."'";
    // 		}
    // 		else{
    // 			$where .= "WHERE TSP.REF_STATUS_PEG_RSPG_KODE = '".$status."'";
    // 		}
    // 	}
    	if($mpg_kode){
    		if($where){
    			$where .= " AND MP.MPG_KODE = '".$mpg_kode."'";
    		}
    		else{
    			$where .= " WHERE MP.MPG_KODE = '".$mpg_kode."'";
    		}
    	}

    	if($status_aktif != ''){
    		if($where){
    			$where .= " AND MP.MPG_ISAKTIF = '".$status_aktif."'";
    		}
    		else{
    			$where .= " WHERE MP.MPG_ISAKTIF = '".$status_aktif."'";
    		}
    	}

    	$sql = "SELECT MP.MPG_KODE
						,SUB_TK.RJKTK_NAMA AS JENIS_TENAGA
						,SUB_TK.KELOMPOK_KETENAGAKERJAAN AS KELOMPOK_KETENAGAKERJAAN
						,MP.MPG_NIP AS NIP_BARU
						,MP.MPG_HANDKEY AS HANDKEY
						,TSP.NIP_LAMA AS NIP_LAMA
						,MP.MPG_GELAR_DEPAN AS GELAR_DEPAN
						,MP.MPG_NAMA AS NAMA
						,MP.MPG_GELAR_BELAKANG AS GELAR_BELAKANG
						--!! NOTES : AWALNYA STATUS MENGGUNAKAN TRANS_STATUS NAMUN KARENA BELUM DIISI JADI PINDAH AKSES KE MST_PEGAWAI
						,RSP.RJPG_NAMA AS STATUS
						-- ,TSP.RJPG_NAMA AS STATUS
						,SUBTJFP.ESELON AS ESELON
						,SUBTGP.NAMA_GOLONGAN AS GOLONGAN
						,SUBTGP.TGL_TMT AS TMT_KP
						--!! NOTES : AWALNYA TMT_CPNS DAN TMT_PNS MENGGUNAKAN TRANS_STATUS NAMUN KARENA BELUM DIISI JADI KE TRANS_STATUS
						,TO_CHAR(TSPFORTMTCPNS.TSPEG_TGL_MULAI_SK , 'DD-MM-YYYY') AS TMT_CPNS
						,TO_CHAR(TSPFORTMTPNS.TSPEG_TGL_MULAI_SK , 'DD-MM-YYYY') AS TMT_PNS
						--,SUB_TK_TGL_MASUK_RS.TGL_AWAL AS TGL_AWAL_MASUK_RS
						,TO_CHAR(SUBTUPAWALMASUKRS.TMT_AWAL_MASUK_RS , 'DD-MM-YYYY') AS TGL_AWAL_MASUK_RS
						,'BELUM ADA DATA' AS TMT_TETAP
						,'BELUM ADA DATA' AS TMT_PINDAH
						,SUBTPP.RPE_NAMA AS STRATA
						,SUBTPP.PENDIDIKAN AS PENDIDIKAN
						,SUBTPP_JURUSAN.RKP_NAMA AS JURUSAN
						,SUBTJFPJABSIMKA.NAMA_JABATAN_SIMKA
						,SUBTJFPJABSTRUK.NAMA_JABATAN_STRUKTURAL
						,SUBTJFPJABFUNG.NAMA_JABATAN_FUNGSIONAL
						,SUBTJFPJABPELAKSANA.NAMA_JABATAN_PELAKSANA 
						,SUBTJFPJABRS.NAMA_JABATAN_RS
						,SUBTUP.SATKER AS SATKER
						,SUBTUP.LOKASI AS LOKASI
						,'BELUM ADA DATA' AS DIREKTORAT
						,MP.MPG_NO_KARPEG AS NO_KARPEG
						,MP.MPG_EMAIL AS EMAIL
						,MP.MPG_NOKTP AS NOKTP
						,MP.MPG_HP AS HP
						,MP.MPG_ALAMAT AS ALAMAT
						,TO_CHAR(MP.MPG_TGL_LAHIR, 'DD-MM-YYYY') AS TGL_LAHIR
						,MP.MPG_TMP_LAHIR AS TMP_LAHIR
						,REF_AGAMA.RAG_NAMA AS AGAMA
						,MP.MPG_JK AS JENIS_KELAMIN
						,CASE 
							WHEN MP.MPG_JK = 'L'
								THEN 'LAKI - LAKI'
							WHEN MP.MPG_JK = 'P'
								THEN 'PEREMPUAN'
							ELSE NULL
							END AS JENIS_KELAMIN_TEXT
						,SUBSTR.NOSK_STR
						,SUBSTR.TGL_AWAL_STR
						,SUBSTR.TGL_AKHIR_STR
						,SUBTSD.TSD_NOSK AS NOSK_SIP
						,SUBTSD.TSD_TGL_AWAL AS TGL_AWAL_SIP
						,SUBTSD.TSD_TGL_AKHIR AS TGL_AKHIR_SIP
						,SUB_TK.TKTK_NO_SK AS NO_SK_SPK
						,TO_CHAR(SUB_TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL_SPK
						,TO_CHAR(SUB_TK.TKTK_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR_SPK
						,RMA.RMA_NAMA AS STATUS_PERKAWINAN
						,SUBMKP.TGL_MENIKAH
						,SUBMKP.JML_ANAK
						,CASE 
							WHEN MP.REF_MARITAL_RMA_KODE = '1'
								AND MP.MPG_JK = 'L'
								THEN 'SUAMI'
							WHEN MP.REF_MARITAL_RMA_KODE = '1'
								AND MP.MPG_JK = 'P'
								THEN 'ISTRI'
							ELSE NULL
							END AS SUAMI_OR_ISTRI
						,SUBMKP.NAMA_SUAMI_ISTRI
						,SUBMKP.TGL_LAHIR_SUAMI_ISTRI
						,SUBMKP.PEKERJAAN_SUAMI_ISTRI
						,trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) AS USIA_PEGAWAI
						,CASE 
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) < 21
								THEN '<21'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 21
									AND 25
								THEN '21-25'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 26
									AND 30
								THEN '26-30'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 31
									AND 35
								THEN '31-35'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 36
									AND 40
								THEN '36-40'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 41
									AND 45
								THEN '41-45'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 46
									AND 50
								THEN '46-50'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 51
									AND 55
								THEN '51-55'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) BETWEEN 56
									AND 60
								THEN '56-60'
							WHEN trunc(months_between(sysdate, MP.MPG_TGL_LAHIR) / 12) > 60
								THEN '>60'
							END AS RANGE_UMUR_PEGAWAI
						,MP.MPG_NO_NPWP AS NPWP
						,SUBTKGB.TKGB_MASA_KERJA
						,RJP.RJPG_NAMA AS JENIS_KEPEGAWAIAN
						,CASE 
								WHEN MP.MPG_TIPE_PEGAWAI = '1'
									THEN 'Medis'
								WHEN MP.MPG_TIPE_PEGAWAI = '2'
									THEN 'Non Medis'
								ELSE ''
								END AS TIPE_PEGAWAI_TEXT
						,MP.MPG_TIPE_PEGAWAI AS TIPE_PEGAWAI_KODE
						,RGD.RGD_NAMA AS GOLDAR_TEXT
					FROM MST_PEGAWAI MP
					LEFT JOIN REF_JENIS_PEGAWAI RJP ON RJP.RJPG_KODE = MP.REF_JENIS_PEGAWAI_RJPG_KODE
					LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = MP.REF_STATUS_PEG_RSPG_KODE
					LEFT JOIN REF_MARITAL RMA ON RMA.RMA_KODE = MP.REF_MARITAL_RMA_KODE
					LEFT JOIN REF_AGAMA ON REF_AGAMA.RAG_KODE = MP.REF_AGAMA_RAG_KODE
					LEFT JOIN REF_GOLDAR RGD ON RGD.RGD_KODE = MP.REF_GOLDAR_RGD_KODE
					LEFT JOIN (
						SELECT *
						FROM (
							SELECT TK.MST_PEG_MPG_KODE
								,TK.TKTK_NO_SK
								,TK.REF_JNS_TNGKRJ_RJKTK_KODE
								,TK.TKTK_TGL_AWAL
								,TK.TKTK_TGL_AKHIR
								,RJK.RJKTK_NAMA
								,ROW_NUMBER() OVER (
									PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TKTK_TGL_AKHIR DESC
									) RN
								,CASE 
									WHEN RJK.RJKTK_KEL_KETENAGAKERJAAN = 1
										THEN 'Non Medis'
									WHEN RJK.RJKTK_KEL_KETENAGAKERJAAN = 2
										THEN 'Penunjang Medis'
									WHEN RJK.RJKTK_KEL_KETENAGAKERJAAN = 3
										THEN 'Perawat dan Bidan'
									WHEN RJK.RJKTK_KEL_KETENAGAKERJAAN = 4
										THEN 'Dokter Gigi'
									WHEN RJK.RJKTK_KEL_KETENAGAKERJAAN = 5
										THEN 'Dokter Gigi Spesialis'
									WHEN RJK.RJKTK_KEL_KETENAGAKERJAAN = 6
										THEN 'Dokter Spesialis'
									WHEN RJK.RJKTK_KEL_KETENAGAKERJAAN = 7
										THEN 'Dokter Sub Spesialis (Konsultan)'
									WHEN RJK.RJKTK_KEL_KETENAGAKERJAAN = 8
										THEN 'Dokter Umum' END
									AS KELOMPOK_KETENAGAKERJAAN
							FROM TRANS_KETENAGAKERJAAN TK
							LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
							WHERE TK.TKTK_TGL_AWAL IS NOT NULL
							AND TK.TKTK_NO_SK IS NOT NULL
								-- AND (
								-- 	TKTK_TGL_AKHIR > SYSDATE
								-- 	OR TKTK_TGL_AKHIR IS NULL
								-- 	)
							) CORE_TK
						WHERE CORE_TK.RN = 1
						) SUB_TK ON SUB_TK.MST_PEG_MPG_KODE = MP.MPG_KODE
					LEFT JOIN (
						SELECT *
						FROM (
							SELECT TK.MST_PEG_MPG_KODE
								,TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
								,TK.TKTK_TGL_AWAL AS TGL_AWAL_SORT
								,ROW_NUMBER() OVER (
									PARTITION BY TK.MST_PEG_MPG_KODE ORDER BY TKTK_TGL_AWAL ASC
									) RN
							FROM TRANS_KETENAGAKERJAAN TK
							WHERE TK.TKTK_TGL_AWAL IS NOT NULL
							) CORE_TK
						WHERE CORE_TK.RN = 1
						) SUB_TK_TGL_MASUK_RS ON SUB_TK_TGL_MASUK_RS.MST_PEG_MPG_KODE = MP.MPG_KODE
					LEFT JOIN (
						SELECT MST_PEG_MPG_KODE
							,TSPEG_NIP AS NIP_BARU
							,LEAD(TSPEG_NIP) OVER (
								PARTITION BY MST_PEG_MPG_KODE ORDER BY TSPEG_TGL_MULAI_SK DESC
								) AS NIP_LAMA
							,ROW_NUMBER() OVER (
								PARTITION BY MST_PEG_MPG_KODE ORDER BY TSPEG_TGL_MULAI_SK DESC
								) AS RN_TSP
							,RSP.RJPG_NAMA
							,REF_STATUS_PEG_RSPG_KODE
						FROM TRANS_STATUS_PEGAWAI
						LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TRANS_STATUS_PEGAWAI.REF_STATUS_PEG_RSPG_KODE
						) TSP ON TSP.MST_PEG_MPG_KODE = MP.MPG_KODE
						AND TSP.RN_TSP = 1
					LEFT JOIN (
						SELECT MST_PEG_MPG_KODE
							,ROW_NUMBER() OVER (
								PARTITION BY MST_PEG_MPG_KODE ORDER BY TSPEG_TGL_MULAI_SK DESC
								) AS RN_TSP
							,RSP.RJPG_NAMA
							,REF_STATUS_PEG_RSPG_KODE
							,TRANS_STATUS_PEGAWAI.TSPEG_TGL_MULAI_SK
						FROM TRANS_STATUS_PEGAWAI
						LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TRANS_STATUS_PEGAWAI.REF_STATUS_PEG_RSPG_KODE
						WHERE RSP.RJPG_KODE = '".STATUS_CPNS."'
						) TSPFORTMTCPNS ON TSPFORTMTCPNS.MST_PEG_MPG_KODE = MP.MPG_KODE
						AND TSPFORTMTCPNS.RN_TSP = 1
					LEFT JOIN (
						SELECT MST_PEG_MPG_KODE
							,ROW_NUMBER() OVER (
								PARTITION BY MST_PEG_MPG_KODE ORDER BY TSPEG_TGL_MULAI_SK DESC
								) AS RN_TSP
							,RSP.RJPG_NAMA
							,REF_STATUS_PEG_RSPG_KODE
							,TRANS_STATUS_PEGAWAI.TSPEG_TGL_MULAI_SK
						FROM TRANS_STATUS_PEGAWAI
						LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TRANS_STATUS_PEGAWAI.REF_STATUS_PEG_RSPG_KODE
						WHERE RSP.RJPG_KODE = '".STATUS_PNS."'
						) TSPFORTMTPNS ON TSPFORTMTPNS.MST_PEG_MPG_KODE = MP.MPG_KODE
						AND TSPFORTMTPNS.RN_TSP = 1
					LEFT JOIN (
						SELECT TJFP.MST_PEGAWAI_MPG_KODE
							,LISTAGG(RJJABF.RJJABF_JENIS_JABATAN, ', ') WITHIN
						GROUP (
								ORDER BY TJFP.MST_PEGAWAI_MPG_KODE
								) AS ESELON
						FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
						LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
						WHERE TJFP.TJFPEG_ISAKTIF = '1'
							AND ADD_MONTHS(TJFP.TJFPEG_TGL_SKMULAI, NVL(TJFP.TJFPEG_MASA_JABATAN, 0)) >= SYSDATE --AND MST_PEGAWAI_MPG_KODE = '724'
						GROUP BY TJFP.MST_PEGAWAI_MPG_KODE
						) SUBTJFP ON SUBTJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					LEFT JOIN (
						SELECT *
						FROM (
							SELECT MST_PEGAWAI_MPG_KODE
								,RJJABF.RJJABF_NAMA || '(' || RJJABF.RJJABF_JENIS_JABATAN || ')' AS NAMA_JABATAN_SIMKA
								,ROW_NUMBER() OVER (
									PARTITION BY TRANS_JAB_FUNGSIONAL_PEG.MST_PEGAWAI_MPG_KODE ORDER BY TJFPEG_TGL_SKMULAI DESC
									) AS RN
							FROM TRANS_JAB_FUNGSIONAL_PEG
							LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TRANS_JAB_FUNGSIONAL_PEG.REF_JN_JB_FNG_RJJABF_KOD
							WHERE TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_ISAKTIF = '1'
								AND (
									ADD_MONTHS(TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_TGL_SKMULAI, NVL(TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_MASA_JABATAN, 0)) >= SYSDATE
									OR TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_MASA_JABATAN IS NULL
									)
								AND RJJABF.RJJABF_JENIS_JABATAN != 'JRS'
							)
						WHERE RN = '1'
						) SUBTJFPJABSIMKA ON SUBTJFPJABSIMKA.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					LEFT JOIN(
						SELECT 
							* 
						FROM 
							(
							SELECT 
								MST_PEGAWAI_MPG_KODE, 
								RJJABS.RJJABS_NAMA || ' (' ||'STRUKTURAL'|| ')' AS NAMA_JABATAN_STRUKTURAL, 
								ROW_NUMBER() OVER (
								PARTITION BY TJSP.MST_PEGAWAI_MPG_KODE 
								ORDER BY 
									TJSP.TJSPEG_TGL_SKMULAI DESC
								) AS RN 
							FROM 
								TRANS_JAB_STRUK_PEG TJSP 
								INNER JOIN REF_JENIS_JAB_STRUKTURAL RJJABS ON TJSP.REF_JNS_JB_STR_RJJABS_KODE = RJJABS.RJJABS_KODE
							WHERE 
								TJSP.TJSPEG_ISAKTIF = '1' 
								AND (
								ADD_MONTHS(
									TJSP.TJSPEG_TGL_SKMULAI, 
									NVL(TJSP.TJSPEG_MASA_JABATAN, 0)
								) >= SYSDATE 
								OR TJSP.TJSPEG_MASA_JABATAN IS NULL
								) 
							ORDER BY 
								TJSP.TJSPEG_TGL_SKMULAI DESC
							) 
						WHERE 
							RN = '1'
						) SUBTJFPJABSTRUK ON SUBTJFPJABSTRUK.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
						LEFT JOIN(
						SELECT 
							* 
						FROM 
							(
							SELECT 
								MST_PEGAWAI_MPG_KODE, 
								RJJABF.RJJABF_NAMA || '(' || RJJABF.RJJABF_JENIS_JABATAN || ')' AS NAMA_JABATAN_FUNGSIONAL, 
								ROW_NUMBER() OVER (
								PARTITION BY TJFP.MST_PEGAWAI_MPG_KODE 
								ORDER BY 
									TJFP.TJFPEG_TGL_SKMULAI DESC
								) AS RN 
							FROM 
								TRANS_JAB_FUNGSIONAL_PEG TJFP 
								INNER JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON TJFP.REF_JN_JB_FNG_RJJABF_KOD = RJJABF.RJJABF_KODE 
							WHERE 
								TJFP.TJFPEG_ISAKTIF = '1' 
								AND (
								ADD_MONTHS(
									TJFP.TJFPEG_TGL_SKMULAI, 
									NVL(TJFP.TJFPEG_MASA_JABATAN, 0)
								) >= SYSDATE 
								OR TJFP.TJFPEG_MASA_JABATAN IS NULL
								) 
								AND RJJABF.RJJABF_JENIS_JABATAN = 'JFU' 
							ORDER BY 
								TJFP.TJFPEG_TGL_SKMULAI DESC
							) 
						WHERE 
							RN = '1'
						) SUBTJFPJABFUNG ON SUBTJFPJABFUNG.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
						LEFT JOIN(
						SELECT 
							* 
						FROM 
							(
							SELECT 
								MST_PEGAWAI_MPG_KODE, 
								RJJABF.RJJABF_NAMA || '(' || RJJABF.RJJABF_JENIS_JABATAN || ')' AS NAMA_JABATAN_PELAKSANA, 
								ROW_NUMBER() OVER (
								PARTITION BY TJFP.MST_PEGAWAI_MPG_KODE 
								ORDER BY 
									TJFP.TJFPEG_TGL_SKMULAI DESC
								) AS RN 
							FROM 
								TRANS_JAB_FUNGSIONAL_PEG TJFP 
								INNER JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON TJFP.REF_JN_JB_FNG_RJJABF_KOD = RJJABF.RJJABF_KODE 
							WHERE 
								TJFP.TJFPEG_ISAKTIF = '1' 
								AND (
								ADD_MONTHS(
									TJFP.TJFPEG_TGL_SKMULAI, 
									NVL(TJFP.TJFPEG_MASA_JABATAN, 0)
								) >= SYSDATE 
								OR TJFP.TJFPEG_MASA_JABATAN IS NULL
								) 
								AND RJJABF.RJJABF_JENIS_JABATAN = 'JFP' 
							ORDER BY 
								TJFP.TJFPEG_TGL_SKMULAI DESC
							) 
						WHERE 
							RN = '1'
						) SUBTJFPJABPELAKSANA ON SUBTJFPJABPELAKSANA.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE 
					LEFT JOIN (
						SELECT *
						FROM (
							SELECT MST_PEGAWAI_MPG_KODE
								,RJJABF.RJJABF_NAMA || '(' || RJJABF.RJJABF_JENIS_JABATAN || ')' AS NAMA_JABATAN_RS
								,ROW_NUMBER() OVER (
									PARTITION BY TRANS_JAB_FUNGSIONAL_PEG.MST_PEGAWAI_MPG_KODE ORDER BY TJFPEG_TGL_SKMULAI DESC
									) AS RN
							FROM TRANS_JAB_FUNGSIONAL_PEG
							LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJABF ON RJJABF.RJJABF_KODE = TRANS_JAB_FUNGSIONAL_PEG.REF_JN_JB_FNG_RJJABF_KOD
							WHERE TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_ISAKTIF = '1'
								AND (
									ADD_MONTHS(TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_TGL_SKMULAI, NVL(TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_MASA_JABATAN, 0)) >= SYSDATE
									OR TRANS_JAB_FUNGSIONAL_PEG.TJFPEG_MASA_JABATAN IS NULL
									)
								AND RJJABF.RJJABF_JENIS_JABATAN = 'JRS'
							)
						WHERE RN = '1'
						) SUBTJFPJABRS ON SUBTJFPJABRS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					LEFT JOIN (
						SELECT *
						FROM (
							SELECT TGP.MST_PEGAWAI_MPG_KODE
								,REGEXP_SUBSTR(RGP.RGPG_NAMA, '[^-]+', 1, 1) AS NAMA_GOLONGAN
								,TO_CHAR(TGP.TGP_TGL_SKMULAI, 'DD-MM-YYYY') as TGL_TMT
								,ROW_NUMBER() OVER (
									PARTITION BY TGP.MST_PEGAWAI_MPG_KODE ORDER BY TGP.TGP_TGL_SKMULAI DESC
									) RN_TGP
							FROM TRANS_GOLONGAN_PEGAWAI TGP
							LEFT JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
							--WHERE ADD_MONTHS(TGP_TGL_SKMULAI, NVL(TGP_MASA_JABATAN, 0)) >= SYSDATE
							WHERE TGP_ISAKTIF = '1'
							)
						WHERE RN_TGP = '1'
						) SUBTGP ON SUBTGP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					LEFT JOIN (
						SELECT *
						FROM (
							SELECT RP.RPE_NAMA
								,ROW_NUMBER() OVER (
									PARTITION BY TPP.MST_PEGAWAI_MPG_KODE ORDER BY RP.RPE_TINGKAT DESC, TPENPEG_SELESAI DESC
									) AS RN
								,TPP.MST_PEGAWAI_MPG_KODE
								,RP.RPE_NAMA || ' ' || RKP.RKP_NAMA AS PENDIDIKAN
								,(
									SELECT DISTINCT REF_KAT_PEND_RKP_KODE
									FROM MAP_PRODI_PEND_KETENAGAKERJAAN MPPK
									WHERE MPPK.REF_PENDIDIKAN_RPE_KODE = TPP.REF_PENDIDIKAN_RPE_KODE
										AND MPPK.MST_PROG_STUDI_MPS_KODE = TPP.MST_PROG_STUDI_MPS_KODE
								) AS KODE_JURUSAN
							FROM TRANS_PENDIDIKAN_PEGAWAI TPP
							LEFT JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = TPP.REF_PENDIDIKAN_RPE_KODE
							LEFT JOIN REF_KATEGORI_PENDIDIKAN RKP ON RKP.RKP_KODE = TPP.REF_KAT_PEND_RKP_KODE
							LEFT JOIN MAP_PRODI_PEND_KETENAGAKERJAAN MPPK ON MPPK.REF_PENDIDIKAN_RPE_KODE = TPP.REF_PENDIDIKAN_RPE_KODE 
							AND MPPK.MST_PROG_STUDI_MPS_KODE = TPP.MST_PROG_STUDI_MPS_KODE
							WHERE TPP.TPENPEG_IS_PEGAWAI = '1'
								AND TPP.TPENPEG_IS_DIAKUI_RS = '1'
								AND TPP.TPENPEG_ISAKTIF = '1'
							)
						WHERE RN = '1'
						) SUBTPP ON SUBTPP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					LEFT JOIN(
						SELECT RKP_KODE, RKP_NAMA FROM 
						REF_KATEGORI_PENDIDIKAN RKP
						)SUBTPP_JURUSAN ON SUBTPP.KODE_JURUSAN = SUBTPP_JURUSAN.RKP_KODE
					LEFT JOIN (
						SELECT TUP.MST_PEGAWAI_MPG_KODE
							,CASE 
								WHEN MU.MSU_JENIS_UNIT = '4'
									OR MU.MSU_JENIS_UNIT = '5'
									THEN MU2.MSU_NAMA
								ELSE MU.MSU_NAMA
								END AS SATKER
							,MU.MSU_NAMA AS LOKASI
							,TUP.MST_UNIT_MSU_KODE
						FROM TRANS_UNIT_PEGAWAI TUP
						LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
						LEFT JOIN MST_UNIT MU2 ON MU2.MSU_KODE = MU.MSU_PARENT
						WHERE (
								TUP.TUP_TGL_SKAKHIR >= SYSDATE
								OR TUP.TUP_TGL_SKAKHIR IS NULL
								)
							AND TUP.TUP_ISAKTIF = '1'
						) SUBTUP ON SUBTUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
						LEFT JOIN (
							SELECT 
							TUP.MST_PEGAWAI_MPG_KODE,
							TUP.TUP_TGL_SKMULAI AS TMT_AWAL_MASUK_RS,
									ROW_NUMBER() OVER (
									PARTITION BY TUP.MST_PEGAWAI_MPG_KODE ORDER BY TUP.TUP_TGL_SKMULAI ASC
									) AS RN_TUP
							FROM TRANS_UNIT_PEGAWAI TUP
						)SUBTUPAWALMASUKRS ON SUBTUPAWALMASUKRS.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND SUBTUPAWALMASUKRS.RN_TUP = '1'
					LEFT JOIN (
						SELECT *
						FROM (
							SELECT MST_PEGAWAI_MPG_KODE
								,TSTRP_NOSK AS NOSK_STR
								,TO_CHAR(TSTRP_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL_STR
								,TO_CHAR(TSTRP_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR_STR
								,ROW_NUMBER() OVER (
									PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TSTRP_TGL_AWAL DESC
									) AS RN
							FROM TRANS_STR_PEGAWAI
							WHERE TSTRP_IS_AKTIF = '1'
							)
						WHERE RN = 1
						) SUBSTR ON SUBSTR.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					LEFT JOIN (
						SELECT *
						FROM (
							SELECT TSD.MST_PEGAWAI_MPG_KODE
								,TSD.TSD_NOSK
								,TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY') AS TSD_TGL_AWAL
								,TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY') AS TSD_TGL_AKHIR
								,ROW_NUMBER() OVER (
									PARTITION BY TSD.MST_PEGAWAI_MPG_KODE ORDER BY TSD.TSD_TGL_AWAL DESC
									) AS RN
							FROM TRANS_SIP_DOKTER TSD
							WHERE TSD.TSD_IS_AKTIF = '1'
							)
						WHERE RN = 1
						) SUBTSD ON SUBTSD.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					LEFT JOIN (
						SELECT MST_PEGAWAI_MPG_KODE
							,COUNT(*) AS JML_ANAK
						FROM MST_KELUARGA_PEGAWAI
						WHERE REF_HUB_KEL_RHK_KODE = '3'
						GROUP BY MST_PEGAWAI_MPG_KODE
						) SUBMKP ON SUBMKP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
					LEFT JOIN (
						SELECT MST_PEGAWAI_MPG_KODE
							,MKP.MKP_NAMA AS NAMA_SUAMI_ISTRI
							,TO_CHAR(MKP.MKP_TGL_LAHIR, 'DD-MM-YYYY') AS TGL_LAHIR_SUAMI_ISTRI
							,TO_CHAR(MKP.MKP_TGL_MENIKAH, 'DD-MM-YYYY') AS TGL_MENIKAH
							,RPK.RPK_NAMA AS PEKERJAAN_SUAMI_ISTRI
							,ROW_NUMBER() OVER (
							PARTITION BY MKP.MST_PEGAWAI_MPG_KODE ORDER BY MKP.MKP_LASTUPDATE DESC
							) AS RN
						FROM MST_KELUARGA_PEGAWAI MKP
						LEFT JOIN REF_PEKERJAAN RPK ON RPK.RPK_KODE = MKP.REF_PEKERJAAN_RPK_KODE
						WHERE REF_HUB_KEL_RHK_KODE = '2'
							OR REF_HUB_KEL_RHK_KODE = '1'
						) SUBMKP ON SUBMKP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE AND SUBMKP.RN = '1'
					LEFT JOIN (
						SELECT * FROM (
						SELECT MST_PEGAWAI_MPG_KODE
							,TKGB_MASA_KERJA
							,ROW_NUMBER() OVER (
								PARTITION BY MST_PEGAWAI_MPG_KODE ORDER BY TKGB_TGL_TMT DESC
								) AS RN
						FROM TRANS_KENAIKAN_GAJI_BERKALA
						)WHERE  RN = 1
						)SUBTKGB ON MP.MPG_KODE = SUBTKGB.MST_PEGAWAI_MPG_KODE
					$where ORDER BY NAMA
					";
					// echo '<pre>'; var_dump($sql); echo '</pre>'; die();
			$query = $this->db->query($sql);
			return $query->result_array();
    }

    public function getArrNamaUnitByArrId($arrId)
    {
    	$inId = implode(',', $arrId);
    	$sql = "SELECT MSU_NAMA FROM MST_UNIT WHERE MSU_KODE IN (".$inId.") ORDER BY MSU_NAMA";
    	$query = $this->db->query($sql);
    	$data = $query->result_array();
    	$arrNamaUnit = array();
    	foreach ($data as $key => $value) {
    	 	$arrNamaUnit[] = $value['MSU_NAMA'];
    	} 
    	return $arrNamaUnit;
    }
    public function getStatusTextById($status)
    {
    	$sql = "SELECT RJPG_NAMA FROM REF_STATUS_PEGAWAI WHERE RJPG_KODE = '".$status."'";
    	$query = $this->db->query($sql);
    	$result = $query->row_array();
    	$return = '';
    	if($result){
    		$return = $result['RJPG_NAMA'];
    	}
    	return $return;
    }
    public function getFotoPegawai($kode)
    {
    	$sql ="SELECT MPG_FOTO FROM MST_PEGAWAI WHERE MPG_KODE = '".$kode."'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function riwayatKeluargaPegawaiByMpgKode($mpg_kode)
    {
    	    	$sql = "SELECT 
						REF_HUB_KEL_RHK_KODE AS HUB_KEL_KODE
						,RHK.RHK_NAMA AS HUB_KEL_TEXT
						,MKP.MKP_NAMA AS NAMA
						,TO_CHAR(MKP.MKP_TGL_LAHIR, 'DD-MM-YYYY') AS TGL_LAHIR
						,CASE 
						WHEN MKP.MKP_JK = 'L' THEN 'LAKI-LAKI' 
						WHEN MKP.MKP_JK = 'P' THEN 'PEREMPUAN'
						ELSE '-'
						END AS JENIS_KELAMIN 
						FROM MST_KELUARGA_PEGAWAI MKP
						LEFT JOIN REF_HUBUNGAN_KELUARGA RHK ON RHK.RHK_KODE = MKP.REF_HUB_KEL_RHK_KODE
						WHERE MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
						ORDER BY MKP_TGL_LAHIR ASC
						";
    	    	$query = $this->db->query($sql);
    	    	return $query->result_array();
    }
    public function riwayatPendidikanByMpgKode($mpg_kode)
    {
    	    	$sql = "SELECT 
				RP.RPE_NAMA AS NAMA_JENJANG 
				,TPP.TPENPEG_NAMA_SEKOLAH AS NAMA_SEKOLAH
				,TPP.TPENPEG_SELESAI AS TGL_SELESAI
				,TPP.TPENPEG_NO_IJAZAH AS NO_IJAZAH
				FROM TRANS_PENDIDIKAN_PEGAWAI TPP
				LEFT JOIN REF_PENDIDIKAN RP ON RP.RPE_KODE = TPP.REF_PENDIDIKAN_RPE_KODE
				WHERE 
				TPP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."' 
				AND TPP.TPENPEG_ISAKTIF = '1' 
				AND TPP.TPENPEG_ISVERIF_DATA_SDM = '1'
				AND TPP.TPENPEG_IS_DIAKUI_RS = '1'
				AND TPP.TPENPEG_IS_PEGAWAI = '1'
				ORDER BY RP.RPE_TINGKAT DESC
				";
    	    	$query = $this->db->query($sql);
    	    	return $query->result_array();
    }
    public function riwayatKetenagakerjaanByMpgKode($mpg_kode)
    {
    	    	$sql = "SELECT 
						TO_CHAR(TK.TKTK_TGL_SK, 'DD-MM-YYYY') AS TGL_DITETAPKAN_SK
						,TK.REF_JNS_TNGKRJ_RJKTK_KODE AS JENIS_KETENAGAKERJAAN_KODE
						,RJK.RJKTK_NAMA AS JENIS_KETENAGAKERJAAN_TEXT
						,TK.TKTK_GELAR_DEPAN AS GELAR_DEPAN
						,TK.TKTK_GELAR_BELAKANG AS GELAR_BELAKANG
						,TO_CHAR(TK.TKTK_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
						,TO_CHAR(TK.TKTK_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
						FROM TRANS_KETENAGAKERJAAN TK 
						LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
						WHERE TK.MST_PEG_MPG_KODE = '".$mpg_kode."'
						AND TK.TKTK_ISAKTIF = '1'
						ORDER BY TK.TKTK_TGL_SK DESC
						";
    	    	$query = $this->db->query($sql);
    	    	return $query->result_array();
    }
    public function jabatanByMpgKode($mpg_kode)
    {
    	    	$sql = "SELECT * FROM(
							SELECT 
													TO_CHAR(TJF.TJFPEG_TANGGAL_SK, 'DD-MM-YYYY') AS TGL_SK
													,CASE 
																	    WHEN TJF.TJFPEG_IS_JAB_LUAR_RS = '0' 
																		THEN 'INTERNAL'
																	    ELSE 'LUAR RS'
																	END AS LINGKUP_JABATAN_TEXT
													,RJJF.RJJABF_NAMA AS JENIS_JABATAN_TEXT
													,RJKET.RJKSJ_NAMA AS KET_JENIS_JABATAN_TEXT
													,TJF.TJFPEG_MASA_JABATAN AS MASA_JABATAN
													,CASE 
																	WHEN TJFPEG_IS_PLT = '0' THEN 'Definitif'
																	WHEN TJFPEG_IS_PLT = '1' THEN 'PLT'
																	WHEN TJFPEG_IS_PLT = '2' THEN 'PLH'
																	ELSE 'Unknown' 
																	END AS STATUS_PLT_TEXT
													,'FUNGSIONAL' AS TIPE				
													FROM TRANS_JAB_FUNGSIONAL_PEG TJF 
													LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJF.REF_JN_JB_FNG_RJJABF_KOD
													LEFT JOIN REF_JENIS_KET_SK_JABATAN RJKET ON RJKET.RJKSJ_KODE = TJF.REF_JENIS_KET_SK_JAB_RJKSJ_KOD
													WHERE MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
													ORDER BY TJF.TJFPEG_TGL_SKMULAI DESC)
							UNION
							SELECT * FROM(
							SELECT TO_CHAR(TJSP.TJSPEG_TGL_SKMULAI, 'DD-MM-YYYY') AS TGL_SK
							,'INTERNAL' AS LINGKUP_JABATAN_TEXT
							,RJJS.RJJABS_NAMA AS JENIS_JABATAN_TEXT
							,'' AS KET_JENIS_JABATAN_TEXT
							,TJSP.TJSPEG_MASA_JABATAN AS MASA_JABATAN
							,CASE 
																	WHEN TJSP.TJSPEG_IS_PLT = '0' THEN 'Definitif'
																	WHEN TJSP.TJSPEG_IS_PLT = '1' THEN 'PLT'
																	WHEN TJSP.TJSPEG_IS_PLT = '2' THEN 'PLH'
																	ELSE 'Unknown' 
																	END AS STATUS_PLT_TEXT
							,'STRUKTURAL' AS TIPE
							FROM TRANS_JAB_STRUK_PEG TJSP
							LEFT JOIN REF_JENIS_JAB_STRUKTURAL RJJS ON RJJS.RJJABS_KODE = TJSP.REF_JNS_JB_STR_RJJABS_KODE
							WHERE TJSP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
							ORDER BY TJSP.TJSPEG_TGL_SKMULAI DESC
						)

						";
    	    	$query = $this->db->query($sql);
    	    	return $query->result_array();
    }
   	public function riwayatGolonganByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT 
						TO_CHAR(TGP.TGP_TGL_SKMULAI, 'DD-MM-YYYY') AS TMT 
						,TGP.TGP_NO_SK AS NO_SK
						,TGP.TGP_MASA_JABATAN AS MASA_JABATAN
						,TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE AS GOLONGAN_KODE
						,RGP.RGPG_NAMA AS GOLONGAN_TEXT
						FROM TRANS_GOLONGAN_PEGAWAI TGP 
						LEFT JOIN REF_GOLONGAN_PEGAWAI RGP ON RGP.RGPG_KODE = TGP.REF_GOLONGAN_PEGAWAI_RGPG_KODE
						WHERE TGP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
						ORDER BY TGP.TGP_TGL_SKMULAI DESC
						";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}
   	public function riwayatSipSIkByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT 
						TSD.TSD_NOSK AS NO_SK
						,TO_CHAR(TSD.TSD_TGLSK, 'DD-MM-YYYY') AS TGL_SK
						,TO_CHAR(TSD.TSD_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
						,TO_CHAR(TSD.TSD_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
						,RSP.RPPS_NAMA AS SPESIALISASI
						,SMF.MSMF_NAMA AS KSM
						,SUB_SMF.MSSMF_NAMA AS SUB_KSM
						FROM TRANS_SIP_DOKTER TSD 
						LEFT JOIN REF_SPESIALIS RSP ON RSP.RPPS_KODE = TSD.REF_SPESIALIS_RPPS_KODE
						LEFT JOIN MST_SMF SMF ON SMF.MSMF_KODE = TSD.MST_SMF_MSMF_KODE
						LEFT JOIN MST_SUB_SMF SUB_SMF ON SUB_SMF.MSSMF_KODE = TSD.MST_SUB_SMF_MSSMF_KODE
						WHERE TSD.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
						ORDER BY TSD.TSD_TGLSK DESC";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}
   	public function riwayatStrByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT 
						RSP.RPPS_NAMA AS SPESIALIS
						,TSP.TSTRP_NOSK AS NO_SK
						,MLPS.MLPS_NAMA AS LEMBAGA
						,TO_CHAR(TSP.TSTRP_TGLSK, 'DD-MM-YYYY') AS TGL_SK
						,TO_CHAR(TSP.TSTRP_TGL_AWAL, 'DD-MM-YYYY') AS TGL_AWAL
						,TO_CHAR(TSP.TSTRP_TGL_AKHIR, 'DD-MM-YYYY') AS TGL_AKHIR
						FROM TRANS_STR_PEGAWAI TSP 
						LEFT JOIN REF_SPESIALIS RSP ON RSP.RPPS_KODE = TSP.REF_SPESIALIS_RPPS_KODE
						LEFT JOIN MST_LEMBAGA_PEMBUAT_STR MLPS ON MLPS.MLPS_KODE = TSP.MST_LEMB_PEMB_STR_MLPS_KODE
						WHERE TSP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
						ORDER BY TSP.TSTRP_TGLSK DESC";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}
   	public function riwayatPenghargaanByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT RJP.RJPENG_NAMA AS NAMA_PENGHARGAAN
						,RKP.RKPENG_NAMA AS KATEGORI_PENGHARGAAN
						,TPP.TPENGP_NO_SK AS NO_SK
						,TO_CHAR(TPP.TPENGP_TGL_SK, 'DD-MM-YYYY') AS TGL_SK
						,TPP.RJPENG_KETERANGAN AS KETERANGAN
						FROM TRANS_PENGHARGAAN_PEGAWAI TPP 
						LEFT JOIN REF_JENIS_PENGHARGAAN RJP ON RJP.RJPENG_KODE = TPP.REF_JNS_PENG_RJPENG_KODE
						LEFT JOIN REF_KATEGORI_PENGHARGAAN RKP ON RKP.RKPENG_KODE = RJP.REF_KAT_PENG_RKPENG_KODE
						WHERE TPP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
						ORDER BY TPP.TPENGP_TGL_SK DESC";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}
   	public function riwayatPenugasanByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT 
						MU.MSU_NAMA AS NAMA_UNIT
						,TO_CHAR(TUP.TUP_TGL_SKMULAI, 'DD-MM-YYYY') AS TMT
						,TO_CHAR(TUP.TUP_TGL_SKAKHIR, 'DD-MM-YYYY') AS BERLAKU_SAMPAI
						,TO_CHAR(TUP.TUP_TGL_SK_DITETAPKAN, 'DD-MM-YYYY') AS TGL_SK
						,TUP.TUP_NO_SK AS NO_SK
						FROM TRANS_UNIT_PEGAWAI TUP
						LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TUP.MST_UNIT_MSU_KODE
						WHERE TUP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
						ORDER BY TUP.TUP_TGL_SKMULAI DESC";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}
   	public function riwayatPelatihanByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT
		    TST_ID \"id\"
		    ,DTST.DTTP_ID \"idDet\"
		    ,TO_CHAR(TST_TGL_AWAL_UND, 'DD-MM-YYYY') \"tglAwalPelatihan\"
		    ,TO_CHAR(TST_TGL_AWAL_UND, 'YYYYMMDD') \"tglAwalPelatihanSort\"
		    ,TO_CHAR(TST_TGL_AKHIR_UND, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
		    ,TO_CHAR(TST_TGL_AKHIR_UND, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
		    ,'LAIN-LAIN' \"jenisPelatihan\"--JENIS PELATIHAN: LAIN-LAIN 
		    ,'LAIN-LAIN' \"textJenisPelatihan\"
		    ,TST_PERIHAL \"namaPelatihan\"
		    ,TST_LOKASI \"lokasiPelatihan\"
		    ,'SDM' \"sumberData\"
		    ,'0' \"allowEdit\"
		    ,'surtug' \"constType\"
		    ,TST.TST_PERIHAL \"uraianPelatihan\"
		    ,TST.TST_JML_JAM \"jumlahJamPelatihan\"
		    ,'' \"namaPenyelenggaraPelatihan\"
			,'0' \"verif\"
			,'0' \"verifStatus\"
			,'' \"ketVerifPelatihan\"
			,'' \"statusKompetensiPelatihan\"
		FROM TRANS_SURAT_TUGAS TST
		JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
		WHERE DTST.MST_PEG_MPG_KODE = '".$mpg_kode."'
		AND TST.TST_IS_PELATIHAN = '1'
		UNION
		SELECT 
		    TUPU_ID \"id\"
		    ,DTDP.DTDP_ID \"idDet\"
		    ,TO_CHAR(TUPU_TGL_MULAI, 'DD-MM-YYYY') \"tglAwalPelatihan\"
		    ,TO_CHAR(TUPU_TGL_MULAI, 'YYYYMMDD') \"tglAwalPelatihanSort\"
		    ,TO_CHAR(TUPU_TGL_SELESAI, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
		    ,TO_CHAR(TUPU_TGL_SELESAI, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
		    ,RJKP.RJKP_KODE \"jenisPelatihan\"
		    ,RJKP.RJKP_NAMA \"textJenisPelatihan\"
		    ,TUPU_NAMA_PELATIHAN \"namaPelatihan\"
		    ,TUPU_LOKASI \"lokasiPelatihan\"
		    ,'DIKLIT' \"sumberData\"
		    ,'0' \"allowEdit\"
		    ,'pelatihan' \"constType\"
		   	,TUPU.TUPU_URAIAN_PELATIHAN \"uraianPelatihan\"
		    ,TUPU.TUPU_JUMLAH_JAM \"jumlahJamPelatihan\"
		    ,TUPU.TUPU_NAMA_PENYELENGGARA \"namaPenyelenggaraPelatihan\"
			,'0' \"verif\"
			,'0' \"verifStatus\"
			,'' \"ketVerifPelatihan\"
			,'' \"statusKompetensiPelatihan\"
		FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
		JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
		LEFT JOIN DET_TRANS_DOKUMEN_PELATIHAN DTDP ON DTDP.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
		LEFT JOIN REF_JENIS_KEG_PELATIHAN RJKP ON RJKP.RJKP_KODE = TUPU.REF_JNS_KEG_PLTHAN_RJKP_KODE
		WHERE TPPU.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
		UNION
		SELECT TPNP.TPNP_ID \"id\"
		    ,NULL \"idDet\"
		    ,TO_CHAR(TPNP.TPNP_TGL_MULAI, 'DD-MM-YYYY') \"tglAwalPelatihan\"
		    ,TO_CHAR(TPNP.TPNP_TGL_MULAI, 'YYYYMMDD') \"tglAwalPelatihanSort\"
		    ,TO_CHAR(TPNP.TPNP_TGL_SELESAI, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
		    ,TO_CHAR(TPNP.TPNP_TGL_SELESAI, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
		    ,TPNP.REF_JNS_KEG_PLTHAN_RJKP_KODE \"jenisPelatihan\"
		    ,RJKP.RJKP_NAMA \"textJenisPelatihan\"
		    ,TPNP.TPNP_NAMA_PELATIHAN \"namaPelatihan\"
		    ,TPNP.TPNP_LOKASI \"lokasiPelatihan\"
		    ,'PEGAWAI' \"sumberData\"
		    ,'1' \"allowEdit\"
		    ,'eksternal' \"constType\"
		    ,TPNP.TPNP_URAIAN_PELATIHAN \"uraianPelatihan\"
		    ,TPNP.TPNP_JUMLAH_JAM \"jumlahJamPelatihan\"
			,TPNP.TPNP_NAMA_PENYELENGGARA \"namaPenyelenggaraPelatihan\"
			,TPNP.TPNP_ISVERIF_DATA_SDM \"verif\"
			,TPNP.TPNP_ISVERIF_DATA_SDM \"verifStatus\"
			,TPNP.TPNP_KET_VERIF \"ketVerifPelatihan\"
			,TPNP.TPNP_IS_PENGEMBANGAN_KOMP \"statusKompetensiPelatihan\"
		FROM TRANS_PELATIHAN_NONRS_PEG TPNP
		LEFT JOIN REF_JENIS_KEG_PELATIHAN RJKP ON RJKP.RJKP_KODE = TPNP.REF_JNS_KEG_PLTHAN_RJKP_KODE
		WHERE TPNP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
		ORDER BY \"tglAkhirPelatihanSort\" DESC";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}

   	public function riwayatPenilaianByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT TPKP.TPKP_ID \"id\"
							,TPKP.TPKP_RJPKP_KODE \"jenis_penilaian_kinerja_kode\"
							,RJPKP.RJPKP_NAMA \"jenis_penilaian_kinerja_text\"
							,RJPKP.RJPKP_JENIS_WAKTU \"jenis_waktu_penilaian_kinerja\"
							,TO_CHAR(TPKP.TPKP_BULAN_TAHUN_AWAL, 'DD-MM-YYYY') \"tgl_mulai\"
							,TO_CHAR(TPKP.TPKP_BULAN_TAHUN_AKHIR, 'DD-MM-YYYY') \"tgl_selesai\"
							,TPKP.TPKP_NILAI \"nilai\"
						FROM TRANS_PENILAIAN_KINERJA_PEG TPKP
						LEFT JOIN REF_JNS_PENILAIAN_KINERJA_PEG RJPKP ON RJPKP.RJPKP_KODE = TPKP.TPKP_RJPKP_KODE
						WHERE TPKP.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
						ORDER BY RJPKP_NAMA, TPKP_BULAN_TAHUN_AWAL";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}
   	public function riwayatKgbByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT KGB.TKGB_NO_SK AS NO_SK
						,TO_CHAR(KGB.TKGB_TGL_SK, 'DD-MM-YYYY') AS TGL_SK
						,TO_CHAR(KGB.TKGB_TGL_TMT, 'DD-MM-YYYY') AS TGL_TMT
						,KGB.TKGB_GAJI_POKOK AS GAJI_POKOK
						,KGB.TKGB_MASA_KERJA AS MASA_KERJA
						,RGPG.RGPG_NAMA AS GOLONGAN_TEXT
						FROM TRANS_KENAIKAN_GAJI_BERKALA KGB
						LEFT JOIN REF_GOLONGAN_PEGAWAI RGPG ON RGPG.RGPG_KODE = KGB.REF_GOLONGAN_PEGAWAI_RGPG_KODE
						WHERE KGB.MST_PEGAWAI_MPG_KODE = '".$mpg_kode."'
						";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}
   	public function riwayatPerubahanStatusByMpgKode($mpg_kode)
   	{
   		    	$sql = "SELECT RSP.RJPG_NAMA AS NAMA
						,TSP.TSPEG_NIP AS NIP
						,TSP.TSPEG_NO_SK AS NO_SK
						,TO_CHAR(TSP.TSPEG_TGL_SK, 'DD-MM-YYYY') AS TGL_SK
						,TO_CHAR(TSP.TSPEG_TGL_MULAI_SK, 'DD-MM-YYYY') AS TGL_SK_MULAI
						,CASE WHEN TSP.TSPEG_JENIS_DOKTER = '1' THEN 'OPERATOR'
						WHEN TSP.TSPEG_JENIS_DOKTER = '2' THEN 'NON OPERATOR'
						ELSE ''
						END AS JENIS_DOKTER
						FROM TRANS_STATUS_PEGAWAI TSP
						LEFT JOIN REF_STATUS_PEGAWAI RSP ON RSP.RJPG_KODE = TSP.REF_STATUS_PEG_RSPG_KODE
						WHERE MST_PEG_MPG_KODE = '".$mpg_kode."'";
   		    	$query = $this->db->query($sql);
   		    	return $query->result_array();
   	}
   	public function dataPelatihanByArrMpgKode($data_mpg_kode)
   	{
   		//echo '<pre>'; var_dump($data_mpg_kode); echo '</pre>'; die();
   		if($data_mpg_kode){
   			$chunked_data_mpg_kode = array_chunk($data_mpg_kode, 1000);
   			//echo '<pre>'; var_dump($chunked_data_mpg_kode); echo '</pre>'; die();
   			$ln_chunked_data_mpg_kode = count($chunked_data_mpg_kode);
   			$last_key_chunked_data_mpg_kode = $ln_chunked_data_mpg_kode - 1;
			$TST = "(";
			$TUPU = "(";
			$TPNP = "(";
   			foreach ($chunked_data_mpg_kode as $key => $value) {
   				$cs_data_mpg_kode = "'".implode("', '", $value)."'";
   				$TST .= "DTST.MST_PEG_MPG_KODE IN ($cs_data_mpg_kode) ";
   				$TUPU .= "TPPU.MST_PEGAWAI_MPG_KODE IN ($cs_data_mpg_kode)";
   				$TPNP .= "TPNP.MST_PEGAWAI_MPG_KODE IN ($cs_data_mpg_kode) ";
   				if($last_key_chunked_data_mpg_kode != $key){
   					$TST .= "OR ";
   					$TUPU .= "OR ";
   					$TPNP .= "OR ";
   				}
   			}
			$TST .= ")";
			$TUPU .= ")";
			$TPNP .= ")";

   			$cs_data_mpg_kode = implode(',', $data_mpg_kode);

   			$addWhereTST = "";
		    $kodePegawai = $cs_data_mpg_kode;
		    $criteriaTST = array();
		    $criteriaTST[] = $TST;
		    if(!empty($criteriaTST)) {
			$addWhereTST .= "WHERE " . implode(" AND ", $criteriaTST);
		    }
		    
		    $addWhereTUPU = "";
		    $criteriaTUPU = array();
		    $criteriaTUPU[] = $TUPU;
		    if(!empty($criteriaTUPU)) {
				$addWhereTUPU .= "WHERE " . implode(" AND ", $criteriaTUPU);
		    }
		    
		    $addWhereTPNP = "";
		    $criteriaTPNP = array();
		    $criteriaTPNP[] = $TPNP;
		    $criteriaTPNP[] = "TPNP.TPNP_ISVERIF_DATA_SDM = '1'";
		    if(!empty($criteriaTPNP)) {
			$addWhereTPNP .= "WHERE " . implode(" AND ", $criteriaTPNP);
		    }

   			$sql = "
				SELECT
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN MP.MPG_GELAR_DEPAN END ||
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN ' ' END ||
					INITCAP(MP.MPG_NAMA) ||
					CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END AS \"namaPegawai\"
					,MP.MPG_NIP AS \"nipPegawai\"
				    ,TST_ID \"id\"
				    ,DTST.DTTP_ID \"idDet\"
				    ,TO_CHAR(TST_TGL_AWAL_UND, 'DD-MM-YYYY') \"tglAwalPelatihan\"
				    ,TO_CHAR(TST_TGL_AWAL_UND, 'YYYYMMDD') \"tglAwalPelatihanSort\"
				    ,TO_CHAR(TST_TGL_AKHIR_UND, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
				    ,TO_CHAR(TST_TGL_AKHIR_UND, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
				    ,'LAIN-LAIN' \"jenisPelatihan\"--JENIS PELATIHAN: LAIN-LAIN 
				    ,'LAIN-LAIN' \"textJenisPelatihan\"
				    ,TST_PERIHAL \"namaPelatihan\"
				    ,TST_LOKASI \"lokasiPelatihan\"
				    ,'SDM' \"sumberData\"
				    ,'0' \"allowEdit\"
				    ,'surtug' \"constType\"
				    ,TST.TST_PERIHAL \"uraianPelatihan\"
				    ,TST.TST_JML_JAM \"jumlahJamPelatihan\"
				    ,'' \"namaPenyelenggaraPelatihan\"
					,'0' \"verif\"
					,'0' \"verifStatus\"
					,'' \"ketVerifPelatihan\"
					,'' \"statusKompetensiPelatihan\"
				FROM TRANS_SURAT_TUGAS TST
				JOIN DET_TRANS_SURAT_TUGAS_PEG DTST ON DTST.TRANS_SURAT_TUGAS_TST_ID = TST.TST_ID
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = DTST.MST_PEG_MPG_KODE
				$addWhereTST

				UNION

				SELECT 
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN MP.MPG_GELAR_DEPAN END ||
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN ' ' END ||
					INITCAP(MP.MPG_NAMA) ||
					CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END AS \"namaPegawai\"
					,MP.MPG_NIP AS \"nipPegawai\"
				    ,TUPU_ID \"id\"
				    ,DTDP.DTDP_ID \"idDet\"
				    ,TO_CHAR(TUPU_TGL_MULAI, 'DD-MM-YYYY') \"tglAwalPelatihan\"
				    ,TO_CHAR(TUPU_TGL_MULAI, 'YYYYMMDD') \"tglAwalPelatihanSort\"
				    ,TO_CHAR(TUPU_TGL_SELESAI, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
				    ,TO_CHAR(TUPU_TGL_SELESAI, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
				    ,RJKP.RJKP_KODE \"jenisPelatihan\"
				    ,RJKP.RJKP_NAMA \"textJenisPelatihan\"
				    ,TUPU_NAMA_PELATIHAN \"namaPelatihan\"
				    ,TUPU_LOKASI \"lokasiPelatihan\"
				    ,'DIKLIT' \"sumberData\"
				    ,'0' \"allowEdit\"
				    ,'pelatihan' \"constType\"
				   	,TUPU.TUPU_URAIAN_PELATIHAN \"uraianPelatihan\"
				    ,TUPU.TUPU_JUMLAH_JAM \"jumlahJamPelatihan\"
				    ,TUPU.TUPU_NAMA_PENYELENGGARA \"namaPenyelenggaraPelatihan\"
					,'0' \"verif\"
					,'0' \"verifStatus\"
					,'' \"ketVerifPelatihan\"
					,'' \"statusKompetensiPelatihan\"
				FROM TRANS_USULAN_PELATIHAN_UNIT TUPU
				JOIN TRANS_PESERTA_PELATIHAN_UNIT TPPU ON TPPU.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
				LEFT JOIN DET_TRANS_DOKUMEN_PELATIHAN DTDP ON DTDP.TR_USUL_LTH_UNIT_TUPU_ID = TUPU.TUPU_ID
				LEFT JOIN REF_JENIS_KEG_PELATIHAN RJKP ON RJKP.RJKP_KODE = TUPU.REF_JNS_KEG_PLTHAN_RJKP_KODE
				LEFT JOIN MST_PEGAWAI MP ON TPPU.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
				$addWhereTUPU

				UNION

				SELECT 
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN MP.MPG_GELAR_DEPAN END ||
					CASE WHEN (MP.MPG_GELAR_DEPAN IS NOT NULL AND NOT MP.MPG_GELAR_DEPAN = ' ') THEN ' ' END ||
					INITCAP(MP.MPG_NAMA) ||
					CASE WHEN MP.MPG_GELAR_BELAKANG IS NOT NULL THEN ', ' ||
					MP.MPG_GELAR_BELAKANG ELSE '' END AS \"namaPegawai\"
					,MP.MPG_NIP AS \"nipPegawai\"
					,TPNP.TPNP_ID \"id\"
				    ,NULL \"idDet\"
				    ,TO_CHAR(TPNP.TPNP_TGL_MULAI, 'DD-MM-YYYY') \"tglAwalPelatihan\"
				    ,TO_CHAR(TPNP.TPNP_TGL_MULAI, 'YYYYMMDD') \"tglAwalPelatihanSort\"
				    ,TO_CHAR(TPNP.TPNP_TGL_SELESAI, 'DD-MM-YYYY') \"tglAkhirPelatihan\"
				    ,TO_CHAR(TPNP.TPNP_TGL_SELESAI, 'YYYYMMDD') \"tglAkhirPelatihanSort\"
				    ,TPNP.REF_JNS_KEG_PLTHAN_RJKP_KODE \"jenisPelatihan\"
				    ,RJKP.RJKP_NAMA \"textJenisPelatihan\"
				    ,TPNP.TPNP_NAMA_PELATIHAN \"namaPelatihan\"
				    ,TPNP.TPNP_LOKASI \"lokasiPelatihan\"
				    ,'PEGAWAI' \"sumberData\"
				    ,'1' \"allowEdit\"
				    ,'eksternal' \"constType\"
				    ,TPNP.TPNP_URAIAN_PELATIHAN \"uraianPelatihan\"
				    ,TPNP.TPNP_JUMLAH_JAM \"jumlahJamPelatihan\"
					,TPNP.TPNP_NAMA_PENYELENGGARA \"namaPenyelenggaraPelatihan\"
					,TPNP.TPNP_ISVERIF_DATA_SDM \"verif\"
					,TPNP.TPNP_ISVERIF_DATA_SDM \"verifStatus\"
					,TPNP.TPNP_KET_VERIF \"ketVerifPelatihan\"
					,TPNP.TPNP_IS_PENGEMBANGAN_KOMP \"statusKompetensiPelatihan\"
				FROM TRANS_PELATIHAN_NONRS_PEG TPNP
				LEFT JOIN REF_JENIS_KEG_PELATIHAN RJKP ON RJKP.RJKP_KODE = TPNP.REF_JNS_KEG_PLTHAN_RJKP_KODE
				LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPNP.MST_PEGAWAI_MPG_KODE
				$addWhereTPNP

				ORDER BY \"namaPegawai\", \"tglAkhirPelatihanSort\" DESC
			    ";

			    //echo '<pre>'; var_dump($sql); echo '</pre>'; die();

			    $query = $this->db->query($sql);
			    $result = $query->result_array();
			    			    //echo '<pre>'; var_dump(count($result)); echo '</pre>'; die();

			    return $result;
			    
   		}
   		else{
   			return array();
   		}
   	}
}
