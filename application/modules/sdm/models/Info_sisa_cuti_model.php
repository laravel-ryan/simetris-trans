<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Info_sisa_cuti_model extends MY_Model {

    public function __construct() {
        parent::__construct();
    }

    function dbGetDataLaporan($params) {

        $msuKode = msuKodeArrToStr($params['satker']);
        $tahun = $params['tahun'];
        $bulan = $params['bulan'];

        if (!empty($bulan)) {
            $date = DateTime::createFromFormat('d-m-Y', "01-$bulan-$tahun");

            // tgl awal dlm tiap bulan selalu dimulai dari tgl 01
            $tglAwal = $date->format('01-m-Y');
            // mendapatkan tgl terakhir dari parameter bulan dan tahun
            $tglAkhir = $date->format('t-m-Y');
        } else {
            // range 1 tahun
            $tglAwal = "01-01-$tahun";
            $tglAkhir = "31-12-$tahun";
        }

        $paramsStrQuery = array(
            'escapeKodePegawai' => TRUE,
            'kodePegawai' => 'MP.MPG_KODE',
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
            'kodeStatusAbsen' => RSA_CUTI_TAHUNAN,
        );
        $strQueryTotalCuti = $this->strQueryTotalCuti($paramsStrQuery);

        $query = $this->db->query('
	    SELECT  MP.MPG_KODE "kodePegawai"
		,MP.MPG_NIP "nip"
		,(CASE WHEN TRIM(MP.MPG_GELAR_DEPAN) IS NOT NULL
		    THEN MP. MPG_GELAR_DEPAN || \' \'
			ELSE \'\'
		    END
		|| MP.MPG_NAMA ||
		CASE WHEN TRIM(MP.MPG_GELAR_BELAKANG) IS NOT NULL
		    THEN \', \' || MP.MPG_GELAR_BELAKANG
			ELSE \'\'
		    END
		) "namaPegawai"
		,( ' . $strQueryTotalCuti . ') AS "totalCutiDiambil"
		,NVL((
		    SELECT SUM(
			CASE 
			    WHEN THCP.THCP_TAHUN != \'' . $tahun . '\'
				THEN (CASE  WHEN THCP_SISA_CUTI > 6 THEN 6 ELSE THCP_SISA_CUTI END)
			    ELSE
				THCP_SISA_CUTI	
			END			
			) "jumlahSisaCuti"
		    FROM TRANS_HAK_CUTI_PEG THCP
		    WHERE THCP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
			AND NVL(THCP.THCP_ISBATAL, \'0\') = \'0\'
			AND THCP.REF_JENIS_CUTI_RJC_KODE = NVL((SELECT RJC_KODE FROM REF_JENIS_CUTI WHERE RJC_IS_CUTI_TAHUNAN = \'1\'), \'01\')
			AND THCP_TAHUN BETWEEN ' . ($tahun - 2) . ' AND ' . $tahun . '
		), 0) "sisaHakCuti"
	    FROM MST_PEGAWAI MP
	    LEFT JOIN (
		SELECT MAX(SUB_TUP.TUP_ID) TUP_ID, SUB_TUP.MST_PEGAWAI_MPG_KODE
		FROM TRANS_UNIT_PEGAWAI SUB_TUP
		WHERE   SUB_TUP.TUP_ISAKTIF = \'1\'
			AND SUB_TUP.MST_UNIT_MSU_KODE IN (' . $msuKode . ')
		GROUP BY SUB_TUP.MST_PEGAWAI_MPG_KODE
	    ) MAX_TUP ON MAX_TUP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
	    LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TUP.TUP_ID = MAX_TUP.TUP_ID
	    WHERE MP.MPG_ISAKTIF = \'1\'
		AND NVL(MP.MPG_IS_MENINGGAL, 0) = \'0\'
		AND TUP.MST_UNIT_MSU_KODE IN (' . $msuKode . ')
	    ORDER BY MP.MPG_NAMA
	');

        return $query;
    }

    function strQueryTotalCuti($params = array()) {
        $escapeKodePegawai = isset($params['escapeKodePegawai']) ? $params['escapeKodePegawai'] : FALSE;
        $kodePegawai = $params['kodePegawai'];

        if ($escapeKodePegawai) {
            // escapeKodePegawai == TRUE -> without Single Quote
            $paramsKodePegawai = $kodePegawai;
        } else {
            // escapeKodePegawai == FALSE -> with Single Quote
            $paramsKodePegawai = "'" . $kodePegawai . "'";
        }
        $tglAwal = $params['tglAwal'];
        $tglAkhir = $params['tglAkhir'];

        $addWhere = '';
        if (!empty($params['jenisCuti'])) {
            $jenisCuti = $params['jenisCuti'];

            $addWhere .= "AND RSA.RSA_JENIS_CUTI = '$jenisCuti'";
        }
        
        if (!empty($params['kodeStatusAbsen'])) {
            $kodeStatusAbsen = $params['kodeStatusAbsen'];

            $addWhere .= "AND RSA.RSA_KODE = '$kodeStatusAbsen'";
        }

        $strQuery = "
	    SELECT
		SUM(
		    -- JNS HARI LIBUR = 02 -> CUTI BERSAMA
		    /*CASE WHEN MHLN.MHLN_TANGGAL IS NOT NULL AND MHLN.REF_JNS_LIBUR_RJHL_KODE = '02' THEN
			NVL((
			    SELECT
				-- JIKA SHIFT TIDAK TRPENGARUH LIBUR NASIONAL -> HITUNG SBG CUTI
				CASE WHEN RSK_STATUS_LIBUR_NAS = '0'
					THEN (
					    CASE WHEN RSK_STATUS_CUTI_BERSAMA = '1' THEN 1
					    ELSE 0
					    END
					)
					ELSE 1
				END	HITUNG_AS_CUTI

			    FROM REF_SHIFT RS
			    LEFT JOIN MST_SHIFT_HARI MSH ON MSH.REF_SHIFT_RSK_KODE = RS.RSK_KODE
			    LEFT JOIN REF_HARI RH ON RH.RHARI_KODE = MSH.REF_HARI_RHARI_KODE
			    WHERE (DT BETWEEN RS.RSK_TGL_AWAL AND RS.RSK_TGL_AKHIR)
				AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
				AND RS.RSK_KODE = (
				    SELECT
					NVL((SELECT DISTINCT TUS.REF_SHIFT_RSK_KODE
					FROM TRANS_UBAH_SHIFT TUS
					LEFT JOIN MST_SHIFT_HARI MSH ON TUS.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
					WHERE TUS.MST_PEGAWAI_MPG_KODE = $paramsKodePegawai
					AND (DT BETWEEN TUS.TUSHIFT_TGL_AWAL AND TUS.TUSHIFT_TGL_AKHIR)
					AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB),
					(
					SELECT DISTINCT TSP.TRANS_SHIFT_RSK_KODE
					FROM TRANS_SHIFT_PEGAWAI TSP
					LEFT JOIN MST_SHIFT_HARI MSH ON TSP.TRANS_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
					WHERE TSP.MST_PEGAWAI_MPG_KODE = $paramsKodePegawai
					AND (DT BETWEEN TSP.TSP_TGL_AWAL AND TSP.TSP_TGL_AKHIR)
					AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB)
					) HITUNG_CUTI
				    FROM DUAL
				    )
			), 0)
		    ELSE */
			NVL((
			    SELECT
				CASE WHEN
				(
				    SELECT MAX(TABPEG_ID)
				    FROM TRANS_ABSENSI_PEGAWAI TAP
				    LEFT JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = TAP.REF_STATUS_ABSEN_RSA_KODE
				    WHERE TAP.MST_PEGAWAI_MPG_KODE = $paramsKodePegawai
					AND NVL(TAP.TABPEG_ISBATAL, '0') = '0'
					AND DT BETWEEN TRUNC(TAP.TABPEG_TGL_AWAL) AND TRUNC(TAP.TABPEG_TGL_AKHIR)
					AND RSA.RSA_IS_CUTI = '1'
					$addWhere
				    GROUP BY TAP.MST_PEGAWAI_MPG_KODE
				) IS NOT NULL THEN

				    (
					SELECT
					    NVL(
					    (SELECT 
						CASE 
						    WHEN MSH.MSHARI_TIPE_SHIFT = '1' THEN 
							CASE 
							    WHEN MHLN.MHLN_ID IS NOT NULL THEN 
								CASE 
								    WHEN RS.RSK_STATUS_LIBUR_NAS = '1' THEN 0
								    ELSE 1
								END	
							    ELSE 1
							END
						    ELSE 0 
						END
					    FROM TRANS_UBAH_SHIFT TUS
					    LEFT JOIN MST_SHIFT_HARI MSH ON TUS.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					    LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
					    LEFT JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					    WHERE TUS.MST_PEGAWAI_MPG_KODE = $paramsKodePegawai
					    AND (DT BETWEEN TUS.TUSHIFT_TGL_AWAL AND TUS.TUSHIFT_TGL_AKHIR)
					    AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB),
					    (SELECT 
						CASE 
						    WHEN MSH.MSHARI_TIPE_SHIFT = '1' THEN 
							CASE 
							    WHEN MHLN.MHLN_ID IS NOT NULL THEN 
								CASE 
								    WHEN RS.RSK_STATUS_LIBUR_NAS = '1' THEN 0
								    ELSE 1
								END	
							    ELSE 1
							END
						    ELSE 0 
						END
					    FROM TRANS_SHIFT_PEGAWAI TSP
					    LEFT JOIN MST_SHIFT_HARI MSH ON TSP.TRANS_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					    LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
					    LEFT JOIN REF_SHIFT RS ON RS.RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					    WHERE TSP.MST_PEGAWAI_MPG_KODE = $paramsKodePegawai
					    AND (DT BETWEEN TSP.TSP_TGL_AWAL AND TSP.TSP_TGL_AKHIR)
					    AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB)
					    ) HITUNG_CUTI
					FROM DUAL

				    )
				ELSE 0
				END AS TOTAL_PENGAJUAN_CUTI
			    FROM
			    DUAL
			), 0)
		    --END

		) HITUNG_CUTI
	    FROM (
		SELECT TO_DATE('$tglAwal', 'DD-MM-YYYY') + LEVEL - 1 DT
		FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tglAkhir', 'DD-MM-YYYY') - TO_DATE('$tglAwal', 'DD-MM-YYYY') + 1
	    ) I_TGL LEFT JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = TRUNC(I_TGL.DT)
	";

        return $strQuery;
    }

    function dbGetDetailCuti($posts) {

        $kodePegawai = $posts['kodePegawai'];
        $tahun = $posts['tahun'];

        $paramsStrQueryDetailCuti = array(
            'kodePegawai' => $kodePegawai,
            'tahun' => $tahun,
            'kodeStatusAbsen' => RSA_CUTI_TAHUNAN,
        );

        $strQueryDetailCuti = $this->strQueryDetailCuti($paramsStrQueryDetailCuti);
        $query = $this->db->query($strQueryDetailCuti);

        $arrDetailCuti = array();

        if ($query->num_rows()) {

            foreach ($query->result() as $row) {

                $paramsStrQuery = array(
                    'kodePegawai' => $kodePegawai,
                    'tglAwal' => $row->TGL_AWAL,
                    'tglAkhir' => $row->TGL_AKHIR,
                    'kodeStatusAbsen' => RSA_CUTI_TAHUNAN
                );
                $strQueryTotalCuti = $this->strQueryTotalCuti($paramsStrQuery);

                $queryJmlCuti = $this->db->query("
                    SELECT (
                        $strQueryTotalCuti
                    ) JML_CUTI
                    FROM DUAL
                ");
                $jmlCuti = $queryJmlCuti->row()->JML_CUTI;

                $arrDetailCuti[] = array(
                    'tglAwal' => $row->TGL_AWAL,
                    'tglAkhir' => $row->TGL_AKHIR,
                    'statusAbsenKode' => $row->STATUS_ABSEN_KODE,
                    'statusAbsenText' => $row->STATUS_ABSEN_TEXT,
                    'alasan' => $row->ALASAN,
                    'jmlCuti' => $jmlCuti
                );
            }
        }

        return $arrDetailCuti;
    }

    // possible params [kodePegawai] | [tahun]
    function strQueryDetailCuti($params = array()) {

        $kodePegawai = $params['kodePegawai'];

        $addWhere = '';
        if (!empty($params['jenisCuti'])) {
            $jenisCuti = $params['jenisCuti'];

            $addWhere .= " AND RSA.RSA_JENIS_CUTI = '$jenisCuti'";
        }
	
        if (!empty($params['kodeStatusAbsen'])) {
            $kodeStatusAbsen = $params['kodeStatusAbsen'];

            $addWhere .= " AND RSA.RSA_KODE = '$kodeStatusAbsen'";
        }

        $addWhereTglTransAbsensiPegawai = "";
        //$addWhereTglMstHariLiburNasional = "";
        $tglAwalLoop = "";
        $tglAkhirLoop = "";
        if (!empty($params['tglAwal']) && !empty($params['tglAkhir'])) {
            $tglAwal = $params['tglAwal'];
            $tglAkhir = $params['tglAkhir'];
            $tglAwalLoop = $tglAwal;
            $tglAkhirLoop = $tglAkhir;

            $addWhereTglTransAbsensiPegawai .= " AND TO_DATE('$tglAwal', 'DD-MM-YYYY') <= TRUNC(TAP.TABPEG_TGL_AKHIR) AND TO_DATE('$tglAkhir', 'DD-MM-YYYY') >= TRUNC(TAP.TABPEG_TGL_AWAL)";
            //$addWhereTglMstHariLiburNasional .= " AND MHLN.MHLN_TANGGAL BETWEEN TO_DATE('$tglAwal', 'DD-MM-YYYY') AND TO_DATE('$tglAkhir', 'DD-MM-YYYY')";
        } else {
            $tahun = $params['tahun'];
            $tglAwalLoop = '01-01-' . $tahun;
            $tglAkhirLoop = '31-12-' . $tahun;

            $addWhereTglTransAbsensiPegawai .= " AND TO_DATE('01-01-$tahun', 'DD-MM-YYYY') <= TRUNC(TAP.TABPEG_TGL_AKHIR) AND TO_DATE('31-12-$tahun', 'DD-MM-YYYY') >= TRUNC(TAP.TABPEG_TGL_AWAL)";
            //$addWhereTglMstHariLiburNasional .= " AND MHLN.MHLN_TANGGAL BETWEEN TO_DATE('01-01-$tahun', 'DD-MM-YYYY') AND TO_DATE('31-12-$tahun', 'DD-MM-YYYY')";
        }


        $str = "
	    SELECT TO_CHAR(TAP.TABPEG_TGL_AWAL, 'DD-MM-YYYY') TGL_AWAL
		, TO_CHAR(TAP.TABPEG_TGL_AKHIR, 'DD-MM-YYYY') TGL_AKHIR
		, RSA.RSA_KODE STATUS_ABSEN_KODE
		, RSA.RSA_NAMA STATUS_ABSEN_TEXT
		, TAP.TABPEG_ALASAN ALASAN
		,(CASE
		    WHEN TRUNC(TABPEG_TGL_AKHIR+1) - TRUNC(TABPEG_TGL_AWAL) > 1 THEN
			CASE
			    WHEN TO_CHAR(TABPEG_TGL_AWAL, 'MM') = TO_CHAR(TABPEG_TGL_AKHIR, 'MM') THEN
				TO_CHAR(TABPEG_TGL_AWAL, 'DD') || ' - ' || INITCAP(TO_CHAR(TAP.TABPEG_TGL_AKHIR, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian'))
			    ELSE
				INITCAP(TO_CHAR(TAP.TABPEG_TGL_AWAL, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian')) || ' - ' || INITCAP(TO_CHAR(TAP.TABPEG_TGL_AKHIR, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian'))
			END
		    ELSE
				INITCAP(TO_CHAR(TAP.TABPEG_TGL_AWAL, 'DD MONTH YYYY','NLS_DATE_LANGUAGE=indonesian'))
		END) as CONCAT_TGL_AWAL_AKHIR
		, TO_CHAR(TAP.TABPEG_TGL_AWAL, 'YYYYMMDD') TGL_SORT
	    FROM TRANS_ABSENSI_PEGAWAI TAP
	    LEFT JOIN REF_STATUS_ABSEN RSA ON RSA.RSA_KODE = TAP.REF_STATUS_ABSEN_RSA_KODE
	    WHERE   TAP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
		    AND NVL(TAP.TABPEG_ISBATAL, '0') = '0'
		    $addWhereTglTransAbsensiPegawai
		    AND RSA.RSA_IS_CUTI = '1'
		    $addWhere
	    /*
	    UNION

	    SELECT TGL_AWAL
		    ,TGL_AKHIR
		    ,STATUS_ABSEN_KODE
		    ,STATUS_ABSEN_TEXT
		    ,ALASAN
		    ,CONCAT_TGL_AWAL_AKHIR
		    ,TGL_SORT
	    FROM (
		SELECT 
		    NVL((
			SELECT --JIKA SHIFT TIDAK TRPENGARUH LIBUR NASIONAL -> HITUNG SBG CUTI
			    CASE 
			    WHEN RSK_STATUS_LIBUR_NAS = '0'
				    THEN (
					CASE 
					    WHEN RSK_STATUS_CUTI_BERSAMA = '1'
						    THEN 1
					    ELSE 0
					    END
					)
			    ELSE 1
			    END HITUNG_AS_CUTI
			FROM REF_SHIFT RS
			LEFT JOIN MST_SHIFT_HARI MSH ON MSH.REF_SHIFT_RSK_KODE = RS.RSK_KODE
			LEFT JOIN REF_HARI RH ON RH.RHARI_KODE = MSH.REF_HARI_RHARI_KODE
			WHERE (
			    DT BETWEEN RS.RSK_TGL_AWAL
				    AND RS.RSK_TGL_AKHIR
			    )
			    AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
			    AND RS.RSK_KODE = (
				    SELECT NVL((
					SELECT DISTINCT TUS.REF_SHIFT_RSK_KODE
					FROM TRANS_UBAH_SHIFT TUS
					LEFT JOIN MST_SHIFT_HARI MSH ON TUS.REF_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
					WHERE TUS.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
						AND (
							DT BETWEEN TUS.TUSHIFT_TGL_AWAL
								AND TUS.TUSHIFT_TGL_AKHIR
							)
						AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
					), (
					SELECT DISTINCT TSP.TRANS_SHIFT_RSK_KODE
					FROM TRANS_SHIFT_PEGAWAI TSP
					LEFT JOIN MST_SHIFT_HARI MSH ON TSP.TRANS_SHIFT_RSK_KODE = MSH.REF_SHIFT_RSK_KODE
					LEFT JOIN REF_HARI RH ON MSH.REF_HARI_RHARI_KODE = RH.RHARI_KODE
					WHERE TSP.MST_PEGAWAI_MPG_KODE = '$kodePegawai'
						AND (
							DT BETWEEN TSP.TSP_TGL_AWAL
								AND TSP.TSP_TGL_AKHIR
							)
						AND TO_CHAR(DT, 'D') = RH.RHARI_KODE_DB
					)) HITUNG_CUTI
				    FROM DUAL
				    )
		    ), 0) AS IS_CUTI
		    , TO_CHAR(MHLN.MHLN_TANGGAL, 'DD-MM-YYYY') TGL_AWAL
		    ,TO_CHAR(MHLN.MHLN_TANGGAL, 'DD-MM-YYYY') TGL_AKHIR
		    ,'25' STATUS_ABSEN_KODE
		    ,'Cuti Bersama' STATUS_ABSEN_TEXT
		    ,'' ALASAN
		    ,INITCAP(TO_CHAR(MHLN.MHLN_TANGGAL, 'DD MONTH YYYY', 'NLS_DATE_LANGUAGE=indonesian')) CONCAT_TGL_AWAL_AKHIR
		    ,TO_CHAR(MHLN.MHLN_TANGGAL, 'YYYYMMDD') TGL_SORT
		FROM 
		(
		    SELECT TO_DATE('$tglAwalLoop', 'DD-MM-YYYY') + LEVEL - 1 DT
		    FROM DUAL CONNECT BY LEVEL <= TO_DATE('$tglAkhirLoop', 'DD-MM-YYYY') - TO_DATE('$tglAwalLoop', 'DD-MM-YYYY') + 1
		) I_TGL JOIN MST_HARI_LIBUR_NASIONAL MHLN ON TRUNC(MHLN.MHLN_TANGGAL) = TRUNC(I_TGL.DT)
		WHERE MHLN.REF_JNS_LIBUR_RJHL_KODE = '02'
	    ) TBL_TEMP
	    WHERE TBL_TEMP.IS_CUTI = '1'
	    */
	    ORDER BY TGL_SORT
	";

        return $str;
    }

}

/*
 * End of file info_sisa_cuti.php
 * Location: /application/modules/sdm/models/info_sisa_cuti_model.php
 */