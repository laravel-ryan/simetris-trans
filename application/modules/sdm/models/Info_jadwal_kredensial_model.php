<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Info_jadwal_kredensial_model extends MY_Model {
	function __construct() {
        parent::__construct();
        $this->db = $this->load->database('sdm', true);
    }

    function loadJadwalKredensial($param) {
    	$where = "";
    	if (!empty($param['tanggal_awal']) && !empty($param['tanggal_akhir'])) {
    		$where .= " AND TJEP.TJEP_TGL_RENCANA_EKREDENSIAL BETWEEN TO_DATE('" . $param['tanggal_awal'] . " 00:00:00', 'DD-MM-YYYY HH24:MI:SS') AND TO_DATE('" . $param['tanggal_akhir'] . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
    	}
    	if (!empty($param['kode_tim'])) {
    		$where .= " AND TJEP.MST_TIM_KRED_MTKRED_KODE = '" . $param['kode_tim'] . "'";
    	}
    	if (!empty($param['kode_profesi'])) {
    		$where .= " AND RJK.RJKTK_KODE = '" . $param['kode_profesi'] . "'";
    	}

    	if (!empty($param['kode_jadwal_kredensial'])) {
    		$where .= " AND TJEP.TJEP_ID = '" . $param['kode_jadwal_kredensial'] . "'";
    	}
        $sql = "SELECT TJEP.TJEP_ID AS KODE_JADWAL_KREDENSIAL
					, TO_CHAR(TJEP.TJEP_TGL_RENCANA_EKREDENSIAL, 'DD-MM-YYYY') AS TGL_RENCANA
					, TO_CHAR(TJEP.TJEP_TGL_RENCANA_EKREDENSIAL, 'HH24:MI') AS JAM_RENCANA
					, TJEP.TJEP_NAMA_TEMPAT_KREDENSIAL AS NAMA_RUANG
					, MTK.MTKRED_NAMA AS NAMA_TIM
					, MP.MPG_KODE AS KODE_PEGAWAI
					, TRIM(MP.MPG_GELAR_DEPAN || ' ' || INITCAP(MP.MPG_NAMA) || ' ' || MP.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
					,(
						SELECT 
						LISTAGG(TTEP.TTEP_NAMA, '; ') WITHIN
						GROUP (
								ORDER BY TTEP.TTEP_NAMA
								)
								
						FROM TRANS_TIM_EKREDENSIAL_PEG TTEP
						LEFT JOIN TRANS_JAB_FUNGSIONAL_PEG TJFP ON TJFP.MST_PEGAWAI_MPG_KODE = TTEP.MST_PEGAWAI_MPG_KODE
							AND TJFP.TJFPEG_ISAKTIF = '1'
							AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(TJFP.TJFPEG_TGL_SKMULAI, SYSDATE)) AND TRUNC(NVL(TJFP.TJFPEG_TGL_SKSELESAI, SYSDATE))
						JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
						WHERE TTEP.TRANS_JADWAL_EKRED_PEG_TJEP_ID = TJEP.TJEP_ID
							AND RJJF.RJJABF_JENIS_JABATAN = 'JFU'
						) AS NAMA_ANGGOTA_TIM
					, RJK.RJKTK_NAMA AS NAMA_KETENAGAKERJAAN
					,(
						SELECT 
						LISTAGG(RJJF.RJJABF_NAMA, '; ') WITHIN
						GROUP (
								ORDER BY TTEP.TTEP_NAMA
								)
								
						FROM TRANS_TIM_EKREDENSIAL_PEG TTEP
						LEFT JOIN TRANS_JAB_FUNGSIONAL_PEG TJFP ON TJFP.MST_PEGAWAI_MPG_KODE = TTEP.MST_PEGAWAI_MPG_KODE
							AND TJFP.TJFPEG_ISAKTIF = '1'
							AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(TJFP.TJFPEG_TGL_SKMULAI, SYSDATE)) AND TRUNC(NVL(TJFP.TJFPEG_TGL_SKSELESAI, SYSDATE))
						JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
						WHERE TTEP.TRANS_JADWAL_EKRED_PEG_TJEP_ID = TJEP.TJEP_ID
							AND RJJF.RJJABF_JENIS_JABATAN = 'JFU'
						) AS JABFUNG_ANGGOTA_TIM
				FROM TRANS_JADWAL_EKREDENSIAL_PEG TJEP
					JOIN MST_TIM_KREDENSIAL MTK ON MTK.MTKRED_KODE = TJEP.MST_TIM_KRED_MTKRED_KODE
					JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TJEP.MST_PEGAWAI_MPG_KODE
					LEFT JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE
						AND TK.TKTK_ISAKTIF = '1'
						AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE))
					LEFT JOIN REF_JENIS_KETENAGAKERJAAN RJK ON RJK.RJKTK_KODE = TK.REF_JNS_TNGKRJ_RJKTK_KODE
				WHERE TJEP.TJEP_IS_BATAL = '0'
				$where
				ORDER BY TRUNC(TJEP.TJEP_TGL_RENCANA_EKREDENSIAL) ASC
					, MP.MPG_NAMA ASC
        	";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            $res = $query;
        }else{ 
            $res = null;
        }
        return $res;
    }
}