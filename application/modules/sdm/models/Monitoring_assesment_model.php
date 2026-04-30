<?php

/**  
 * * 2018/06/12 File created. (Ibnu Hermawan)
 */


if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Monitoring_assesment_model extends MY_Model {


	function __construct() {
		parent::__construct();
		$this->db = $this->load->database('sdm', TRUE);

		$this->load->model(array(
			'keuangan/keuangan_model'
            )
        );
	}

    function getDataInputTest($params) {

        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => 'Data tidak ditemukan.',
        );

        $wPrimary = '';
        $where = " AND TITP.MST_JENIS_TES_PEG_MJTESP_KODE = '2'"; // Kode Jenis Test Pegawai = 2 (MMPI2)
        $where .= " AND TITP.MST_MACAM_TES_PEG_MCTESP_KODE = '6'";  // Kode Macam Test Pegawai = 6 (MMPI2)
 
        if (!empty($params['ID_INPUT_TEST'])) {
            $wPrimary  = $where .= " AND TITP.TITP_ID  = '" . $params['ID_INPUT_TEST'] . "'"; 
        } 
        if (!empty($params['tglAwalInputTest']) && !empty($params['tglAkhirInputTest'])) {
            $wPrimary = $where .= " AND (TITP.TITP_TGL_MULAI BETWEEN TO_DATE ('" . $params['tglAwalInputTest'] . " 00:00:00','DD-MM-YYYY HH24:MI:SS') AND TO_DATE('" . $params['tglAkhirInputTest'] . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS'))";
        }
        if (!empty($params['noRegistrasi'])) {
            $noRegistrasi = trim($params['noRegistrasi']);
            $wPrimary = $where .= " AND TITP.TITP_NOREG = '" . $noRegistrasi  . "'";
        }
        if (!empty($params['namaPasien'])) {
            $namaPasien = trim($params['namaPasien']);
            $namaPasien = strtolower($namaPasien);
            $where .= " AND LOWER(MPAS.MPAS_NAMA) LIKE '" . $namaPasien  . "%'";
        }
        if (!empty($params['noRm'])) {
            $noRm = trim($params['noRm']);
            $noRm = preg_replace('/[^a-zA-Z0-9]/', '', $noRm);
            $noRm = str_pad($noRm, 8, '0', STR_PAD_LEFT);
            $wPrimary = $where .= " AND TITP.TITP_NORM = '" . $noRm  . "'";
        }
        if (!empty($params['noReservasi'])) {
            $noReservasi = trim($params['noReservasi']);
            $wPrimary = $where .= " AND TITP.TR_RESERVASI_TRSV_ID = " . $noReservasi  . "";
        }
        if (!empty($params['statusTes'])) {
            $statusTes = trim($params['statusTes']);
            if ($statusTes == '1') {
                $where .= " AND NVL(MSL.JML_SOAL_DIJAWAB,0) < NVL(MSL.JML_SOAL,0)";
            }
            if ($statusTes == '2') {
                $where .= " AND (NVL(MSL.JML_SOAL_DIJAWAB,0) >= NVL(MSL.JML_SOAL,0) AND TITP.TITP_TGL_VERIF IS NULL)";
            }
            if ($statusTes == '3') {
                $where .= " AND (NVL(MSL.JML_SOAL_DIJAWAB,0) >= NVL(MSL.JML_SOAL,0) AND TITP.TITP_TGL_VERIF IS NOT NULL)";
            } 
        }

        if (empty($wPrimary)) {
            $response['status'] = FALSE;
            $response['msg'] = 'Mohon lengkapi kriteria pencarian.';
            return $response;
        }
        
     
        $sql = "

            SELECT 
                TRIM(TITP.TITP_ID) AS ID_INPUT_TEST,
                TITP.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
                TITP.TITP_IP_KOMPUTER AS IP_KOMPUTER,
                TRIM(TITP.TRANS_UJI_TES_PEGAWAI_TUTP_ID) AS ID_PENGUJIAN,
                TITP.MST_JENIS_TES_PEG_MJTESP_KODE AS KODE_JENIS_TEST,
                MJTESP.MJTESP_NAMA AS NAMA_JENIS_TEST,
                TITP.MST_MACAM_TES_PEG_MCTESP_KODE AS KODE_MACAM_TEST,
                MCTESP.MCTESP_NAMA AS NAMA_MACAM_TEST,
                TO_CHAR(TITP.TITP_TANGGAL_INPUT,'DD/MM/YYYY') AS TGL_INPUT,
                TITP.TITP_SKOR_TOTAL AS SKOR_TOTAL,
                TITP.TITP_STATUS_VERIF AS KODE_STATUS_VERIF,
                (CASE
                    WHEN TITP.TITP_STATUS_VERIF = '0' THEN ''
                    WHEN TITP.TITP_STATUS_VERIF = '1' THEN 'Verified'
                    WHEN TITP.TITP_STATUS_VERIF = '2' THEN 'Invalid'
                    ELSE '-'
                END) AS NAMA_STATUS_VERIF,
                TITP.TITP_KETERANGAN_VERIF AS KETERANGAN_VERIF,
                TITP.TITP_NORM AS NO_RM,
                MPAS.MPAS_NAMA AS NAMA_PASIEN,
	            TO_CHAR(MPAS.MPAS_TGL_LHR,'DD-MM-YYYY') AS TGL_LAHIR,
                TITP.TR_RESERVASI_TRSV_ID AS NO_RESERVASI,
                TITP.TITP_NOREG AS NO_REGISTRASI,
                TITP.TRANS_KUNJ_PASIEN_TKPAS_ID AS ID_KUNJUNGAN,
                TO_CHAR(TITP.TITP_TGL_MULAI,'DD-MM-YYYY') AS TGL_MULAI,
                TO_CHAR(TITP.TITP_TGL_MULAI,'HH24:MI:SS') AS JAM_MULAI,
                TO_CHAR(TITP.TITP_TGL_MULAI,'DD-MM-YYYY HH24:MI:SS') AS TGLJAM_MULAI,
                TO_CHAR(TITP.TITP_TGL_SELESAI,'DD-MM-YYYY') AS TGL_SELESAI,
                TO_CHAR(TITP.TITP_TGL_SELESAI,'HH24:MI:SS') AS JAM_SELESAI,
                NVL((
                CASE
                    WHEN TITP.TITP_TOTAL_WAKTU_PENGERJAAN >= 3600 THEN
                        TO_CHAR(TRUNC(TITP.TITP_TOTAL_WAKTU_PENGERJAAN/3600),'FM9990') || ' Jam ' || TO_CHAR(MOD(TRUNC(TITP.TITP_TOTAL_WAKTU_PENGERJAAN/60),60),'FM00') || ' Menit '
                    WHEN TITP.TITP_TOTAL_WAKTU_PENGERJAAN >= 60 THEN
                        TO_CHAR(TRUNC(TITP.TITP_TOTAL_WAKTU_PENGERJAAN/60),'FM9990') || ' Menit '
                    ELSE
                        TO_CHAR(TITP.TITP_TOTAL_WAKTU_PENGERJAAN,'FM9990') || ' Detik'
                END
                ),0) AS TOTAL_WAKTU_PENGERJAAN,
                NVL(MSL.JML_SOAL,0) AS JML_SOAL, 
                NVL(MSL.JML_SOAL_DIJAWAB,0) AS JML_SOAL_DIJAWAB,
                TO_CHAR(TITP.TITP_TGL_VERIF,'DD-MM-YYYY HH24:MI:SS') AS TGL_VERIFIKASI,
                TITP.TITP_USER_VERIF AS KODE_USER_VERIFIKASI,
                MU.MU_NAMALENGKAP AS NAMA_USER_VERIFIKASI,
                MU.MU_USERNAME AS USERINITAL,
                MPAS.REF_MARITAL_RMA_KODE AS KODE_STATUS_MENIKAH,
                RMA.RMA_NAMA AS STATUS_MENIKAH
            FROM TRANS_INPUT_TES_PEGAWAI TITP
            LEFT JOIN (
                SELECT 
                    DTITP.TRANS_INPUT_TES_PEG_TITP_ID,
                    COUNT(DTITP.DTITP_ID) AS JML_SOAL,
                    SUM(
                        CASE 
                            WHEN DTITP.MST_JAW_SOAL_TES_PEG_MJSTES_KD IS NOT NULL THEN 1
                            ELSE 0
                        END 
                    ) AS JML_SOAL_DIJAWAB
                FROM DET_TRANS_INPUT_TES_PEGAWAI DTITP 
                GROUP BY 
                    DTITP.TRANS_INPUT_TES_PEG_TITP_ID
            ) MSL ON MSL.TRANS_INPUT_TES_PEG_TITP_ID = TITP.TITP_ID
            LEFT JOIN TRANS_KUNJ_PASIEN TKPAS ON TKPAS.TKPAS_ID = TITP.TRANS_KUNJ_PASIEN_TKPAS_ID
	            AND TKPAS.TKPAS_ISBATAL = '0'
            LEFT JOIN MST_PASIEN MPAS ON MPAS.MPAS_NORM = TITP.TITP_NORM
            LEFT JOIN REF_MARITAL RMA ON RMA.RMA_KODE = MPAS.REF_MARITAL_RMA_KODE    
            LEFT JOIN MST_MACAM_TES_PEGAWAI MCTESP ON MCTESP.MCTESP_KODE = TITP.MST_JENIS_TES_PEG_MJTESP_KODE
            LEFT JOIN MST_JENIS_TES_PEGAWAI MJTESP ON MJTESP.MJTESP_KODE = TITP.MST_JENIS_TES_PEG_MJTESP_KODE
            LEFT JOIN MST_USER MU ON MU.MU_USERID = TITP.TITP_USER_VERIF
            WHERE 
                TITP.TITP_ID IS NOT NULL
                $where
            ORDER BY 
                TITP.TITP_TANGGAL_INPUT DESC
        ";  
 
        $query = $this->db->query($sql); 
        if ($query->num_rows() > 0) {
            $response['status'] = true;
            $response['data'] = $query->result_array(); 
        } 

        return $response;
 
    }

    function getDetailInputTest($params) {

        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => 'Data tidak ditemukan.',
        );

        $where ="";
        $wPrimary ="";

        if (!empty($params['KODE_MACAM_TEST'])) {
            $wPrimary = $where .= " AND MCTESP.MCTESP_KODE = '".$params['KODE_MACAM_TEST']."'";
        } 

        $andJoinDetInput = "";
        $andJoinInput = "";
        if (!empty($params['ID_INPUT_TEST'])) {
            $wPrimary = $where .= " AND DTITP.TRANS_INPUT_TES_PEG_TITP_ID = '".$params['ID_INPUT_TEST']."'";
        }else{
            $andJoinDetInput = " AND DTITP.TRANS_INPUT_TES_PEG_TITP_ID IS NULL";
            $andJoinInput = " AND TITP.TITP_ID IS NULL";
        }

        if (empty($wPrimary)) {
            $response['status'] = FALSE;
            $response['msg'] = 'Mohon masukkan kriteria pencarian.';
            return $response;
        }

        
        
     
        $sql = "
            SELECT 
                MSTESP.MSTESP_KODE AS KODE_SOAL,
                NVL(DTITP.DTITP_NO_URUT,MSTESP.MSTESP_NO_URUT) AS NO_URUT,
                MCTESP.MCTESP_KODE AS KODE_MACAM_TEST,
                MCTESP.MCTESP_NAMA AS NAMA_MACAM_TEST,
                MJTESP.MJTESP_KODE AS KODE_JENIS_TEST,
                MJTESP.MJTESP_NAMA AS NAMA_JENIS_TEST,
                MSTESP.MSTESP_NAMA AS TEXT_SOAL,
                DTITP.MST_JAW_SOAL_TES_PEG_MJSTES_KD AS KODE_JAWABAN,
                MJSTES.MJSTES_NAMA AS TEXT_JAWABAN,
                MSTESP.MSTESP_TIPE_SOAL AS TIPE_SOAL,
                MJMTP.MJMTP_IS_ADA_BATASAN_WAKTU AS IS_ADA_BATASAN_WAKTU, 
                MJMTP.MJMTP_WAKTU AS LAMA_PENGERJAAN,
                RKTESP.RKTESP_NAMA AS NAMA_KATEGORI_TEST,
                DTITP.TRANS_INPUT_TES_PEG_TITP_ID AS ID_INPUT_TEST, 
                DTUTP.TRANS_UJI_TES_PEGAWAI_TUTP_ID AS ID_PENGUJIAN,
                TO_CHAR(DTITP.DTITP_LASTUPDATE, 'DD-MM-YYYY HH24:MI:SS') AS LASTUPDATE
            FROM MST_SOAL_TES_PEGAWAI MSTESP
            JOIN MST_MACAM_TES_PEGAWAI MCTESP ON MCTESP.MCTESP_KODE = MSTESP.MST_MACAM_TES_PEG_MCTESP_KODE
            JOIN MAP_JENIS_MACAM_TES_PEG MJMTP ON MJMTP.MST_MACAM_TES_PEG_MCTESP_KODE = MSTESP.MST_MACAM_TES_PEG_MCTESP_KODE
            JOIN MST_JENIS_TES_PEGAWAI MJTESP ON MJTESP.MJTESP_KODE = MJMTP.MST_JENIS_TES_PEG_MJTESP_KODE
            JOIN DET_TRANS_UJI_TES_PEGAWAI DTUTP ON DTUTP.MST_JENIS_TES_PEG_MJTESP_KODE = MJTESP.MJTESP_KODE
            JOIN REF_KATEGORI_TES_PEGAWAI RKTESP ON RKTESP.RKTESP_KODE = MJTESP.REF_KAT_TES_PEG_RKTESP_KODE
            LEFT JOIN DET_TRANS_INPUT_TES_PEGAWAI DTITP ON MSTESP.MSTESP_KODE = DTITP.MST_SOAL_TES_PEG_MSTESP_KODE
                $andJoinDetInput
            LEFT JOIN TRANS_INPUT_TES_PEGAWAI TITP ON TITP.TITP_ID = DTITP.TRANS_INPUT_TES_PEG_TITP_ID
                $andJoinInput
            LEFT JOIN MST_JAWABAN_SOAL_TES_PEGAWAI MJSTES ON MJSTES.MJSTES_KODE = DTITP.MST_JAW_SOAL_TES_PEG_MJSTES_KD
            WHERE 
                MSTESP.MSTESP_KODE IS NOT NULL
                $where
            ORDER BY 
                DTITP.DTITP_NO_URUT ASC,
                MJMTP_NO_URUT ASC
        ";  
 
        $query = $this->db->query($sql); 
        if ($query->num_rows() > 0) {
            $response['status'] = true;
            $response['data'] = $query->result_array(); 
        } 

        return $response;
 
    }

    function addKeteranganTest($params){
        $response = array(
            'status' => TRUE,
            'id' => '',
            'data' => array(),
            'log' => '',
            'msg' => 'Data berhasil disimpan.'
        );

        
        $this->db->select('TITP_ID');
        $this->db->from('TRANS_INPUT_TES_PEGAWAI');
        $this->db->where('TITP_ID', $params['ID_INPUT_TEST']);
        $query = $this->db->get();
        if ($query->num_rows() == 0) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data tidak ditemukan.';
            return $response;
        }

        try {

            $this->db->trans_begin();

            $this->db->set('TITP_KETERANGAN_VERIF', $params['KETERANGAN_VERIF'], TRUE);
            $this->db->where('TITP_ID', $params['ID_INPUT_TEST'], TRUE);
            $this->db->update('TRANS_INPUT_TES_PEGAWAI');

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
            } else {
                $response['status'] = FALSE;
                $response['msg'] = 'Gagal update status '.$this->db->_error();
                $this->db->trans_rollback();
            }
        } catch (Exception $e) {
            $response['status'] = FALSE;
            $response['msg'] = 'Catch Gagal update status '.$e->getMessage();
            $this->db->trans_rollback();
        }

        return $response;


    }


    function removeVerifyTest($params){
        $response = array(
            'status' => TRUE,
            'id' => '',
            'data' => array(),
            'log' => '',
            'msg' => 'Data berhasil diubah.'
        );

        
        $this->db->select('TITP_ID');
        $this->db->from('TRANS_INPUT_TES_PEGAWAI');
        $this->db->where('TITP_ID', $params['ID_INPUT_TEST']);
        $query = $this->db->get();
        if ($query->num_rows() == 0) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data tidak ditemukan.';
            return $response;
        }

        try {

            $this->db->trans_begin();

            $this->db->set('TITP_STATUS_VERIF', '2', TRUE);
            $this->db->where('TITP_ID', $params['ID_INPUT_TEST'], TRUE);
            $this->db->update('TRANS_INPUT_TES_PEGAWAI');

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
            } else {
                $response['status'] = FALSE;
                $response['msg'] = 'Gagal update status '.$this->db->_error();
                $this->db->trans_rollback();
            }
        } catch (Exception $e) {
            $response['status'] = FALSE;
            $response['msg'] = 'Catch Gagal update status '.$e->getMessage();
            $this->db->trans_rollback();
        }

        return $response;


    }


	function postInputTest($params) {

		$response = array(
            'status' => TRUE,
            'id' => '',
            'data' => array(),
            'log' => '',
            'msg' => ''
        );

        $this->db->select('TITP_ID');
        $this->db->from('TRANS_INPUT_TES_PEGAWAI');
        $this->db->where('TITP_ID', $params['ID_INPUT_TEST']);
        $this->db->where('TITP_KETERANGAN_VERIF IS NULL');
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $response['status'] = FALSE;
            $response['msg'] = 'Informasi <b>Keterangan Tes</b> tidak ditemukan, mohon lengkapi terlebih dulu.';
            return $response;
        }


        $pPostMember = array();

        $sql = "SELECT 
            MPAS.MPAS_NORM AS NO_RM, 
            MPAS.MPAS_NAMA AS NAMA_PASIEN, 
            MPAS.MPAS_TMP_LHR AS TEMPAT_LAHIR, 
            TO_CHAR(MPAS.MPAS_TGL_LHR,'DD/MM/YYYY HH24:MI:SS') AS TGL_LAHIR,
            TRUNC(MONTHS_BETWEEN(SYSDATE, MPAS.MPAS_TGL_LHR) / 12) AS UMUR,
            MPAS.MPAS_GENDER AS GENDER,
            MPAS.REF_MARITAL_RMA_KODE AS KODE_STATUS_MENIKAH,
            RMA.RMA_NAMA AS STATUS_MENIKAH,
            MPAS.MPAS_ALAMAT AS ALAMAT,
            NVL(RPE.RPE_NAMA,'Tidak Tahu') AS PENDIDIKAN,
            NVL(RPK.RPK_NAMA,'Tidak Tahu') AS PEKERJAAN
        FROM MST_PASIEN MPAS
        LEFT JOIN REF_PENDIDIKAN RPE ON RPE.RPE_KODE = MPAS.REF_PENDIDIKAN_RPE_KODE
        LEFT JOIN REF_PEKERJAAN RPK ON RPK.RPK_KODE =  MPAS.REF_PEKERJAAN_RPK_KODE 
        LEFT JOIN REF_MARITAL RMA ON RMA.RMA_KODE = MPAS.REF_MARITAL_RMA_KODE
        WHERE 
            MPAS.MPAS_NORM IS NOT NULL
            AND MPAS.MPAS_NORM = '".$params['NO_RM']."'";


        $data = $this->db->query($sql); 
        if ($data->num_rows() > 0) {
            $obj = $data->result_array()[0];
            $pPostMember['address'] = substr($obj['ALAMAT'], 0, 50);
            $pPostMember['birthdate'] = $obj['TGL_LAHIR'];
            $pPostMember['education'] = substr($obj['PENDIDIKAN'],0,25);
            $pPostMember['occupation'] = substr($obj['PEKERJAAN'],0,25);
            $pPostMember['gender'] = "F";
            if ($obj['GENDER'] == 'L') {
                $pPostMember['gender'] = "M";
            }
            $pPostMember['maritalstatus'] = $obj['STATUS_MENIKAH'];

            $pPostMember['idnumber'] = trim($params['ID_INPUT_TEST']);
            $pPostMember['referredby'] = '';
            $pPostMember['name'] = trim(substr($obj['NAMA_PASIEN'],0,30));
            $pPostMember['age'] = (int)$obj['UMUR'];
        }else{
            $response['status'] = FALSE;
            $response['msg'] = 'Data Pasien tidak ditemukan';
            return $response;
        }

        if (empty($pPostMember['address'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>Alamat</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        } 
        if (empty($pPostMember['birthdate'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>Tanggal Lahir</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        }
        
        if (empty($pPostMember['education'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>Pendidikan</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        }
        if (empty($pPostMember['occupation'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>Pekerjaan</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        }
        if (empty($pPostMember['gender'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>Jenis Kelamin</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        }
        if (empty($pPostMember['maritalstatus'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>Status Menikah</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        } 
        if (empty($pPostMember['idnumber'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>ID Number</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        } 
        if (empty($pPostMember['name'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>Nama</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        }
        if (empty($pPostMember['age'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Data <b>Umur</b> tidak diketahui. Mohon check kembali Data Sosial yang ada di Simetriss.';
            return $response;
        }


        $objTest = array();
        $this->db->select("TITP.TITP_ID AS ID_INPUT_TEST"); 
        $this->db->select("TO_CHAR(TITP.TITP_TANGGAL_INPUT,'DD-MM-YYYY') AS TGL_INPUT_TEST"); 
        $this->db->select("TITP.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI"); 
        $this->db->select("TITP.TRANS_UJI_TES_PEGAWAI_TUTP_ID AS ID_PENGUJIAN"); 
        $this->db->select("TO_CHAR(TITP.TITP_TGL_MULAI, 'HH24.MI') AS JAM_MULAI"); 
        $this->db->select("TO_CHAR(TITP.TITP_TGL_SELESAI, 'HH24.MI') AS JAM_SELESAI"); 
        $this->db->select("NVL(TITP.TITP_KETERANGAN_VERIF,'Tidak Ada') AS KETERANGAN_VERIF");
        $this->db->select("TITP.TITP_NORM AS NO_RM");
        $this->db->select("TITP.TITP_NOREG AS NO_REGISTRASI");
        $this->db->from("TRANS_INPUT_TES_PEGAWAI TITP");
        $this->db->where('TITP.TITP_ID IS NOT NULL');
        $this->db->where('TITP.TITP_ID', $params['ID_INPUT_TEST'], TRUE);
        $qryInput = $this->db->get();
        if ($qryInput->num_rows() > 0) {
            $obj = $qryInput->result_array()[0];
            $objTest = $obj;
            $objTest['timestart'] = $obj['JAM_MULAI'];
            $objTest['timefinish'] = $obj['JAM_SELESAI']; 
        }else{  
            $response['status'] = FALSE;
            $response['msg'] = 'Data Pengerjaan tidak ditemukan';
            return $response;
        }
        
        if (empty($objTest['timestart']) || empty($objTest['timefinish'])) {
            $response['status'] = FALSE;
            $response['msg'] = 'Informasi Jam Mulai dan Jam Selesai Pengerjaan tidak ditemukan';
            return $response;
        }

        $ipKomputer = $params['IP_KOMPUTER'];
        if (empty($ipKomputer)) {

            $this->db->select("MSG.MSG_VALUE"); 
            $this->db->from("MST_SETTING_GENERAL MSG");
            $this->db->where("MSG_NAMA = 'ip_db_mmpi'");
            $qryIpDbMmpi = $this->db->get();
            if ($qryIpDbMmpi->num_rows() > 0) {
                $sql = "SELECT * FROM (SELECT 
                        TITP_IP_KOMPUTER AS IP_COMPUTER,
                        count(TITP_ID) AS JML_IP
                    FROM TRANS_INPUT_TES_PEGAWAI 
                    WHERE TITP_IP_KOMPUTER IN (
                        SELECT  
                            trim(regexp_substr(MSG.MSG_VALUE, '[^|]+', 1, levels.column_value))  as NILAI
                        FROM MST_SETTING_GENERAL MSG,
                            table(cast(multiset(select level from dual connect by level <= length (regexp_replace(MSG.MSG_VALUE, '[^|]+'))  + 1) as sys.OdciNumberList)) levels
                        WHERE MSG_NAMA = 'ip_db_mmpi'
                    ) 
                    GROUP BY 
                        TITP_IP_KOMPUTER)
                    ORDER BY JML_IP ASC";
                $qryIpKomputer = $this->db->query($sql);
                if ($qryIpKomputer->num_rows() > 0) {
                    $objIp = $qryIpKomputer->result_array()[0];
                    $ipKomputer = $objIp['IP_COMPUTER'];
                }
            }else{
                $response['status'] = FALSE;
                $response['msg'] = 'Pengaturan IP Database MMPI2 tidak ditemukan.';
                return $response;
            }
        }
        

        $sql = "SELECT 
            MSTESP.MSTESP_NO_URUT AS NO_URUT_SOAL, -- Urutan soal yg dikirimkan ke aplikasi MMPI2
            MJSTES.MJSTES_NO_URUT AS NO_URUT_JAWAB -- Urutan jawaban yg dikirimkan ke aplikasi MMPI2
        FROM DET_TRANS_INPUT_TES_PEGAWAI DTITP
        JOIN MST_SOAL_TES_PEGAWAI MSTESP ON DTITP.MST_SOAL_TES_PEG_MSTESP_KODE = MSTESP.MSTESP_KODE
        LEFT JOIN MST_JAWABAN_SOAL_TES_PEGAWAI MJSTES ON DTITP.MST_JAW_SOAL_TES_PEG_MJSTES_KD = MJSTES.MJSTES_KODE
        WHERE 
            DTITP.DTITP_ID IS NOT NULL
            AND DTITP.TRANS_INPUT_TES_PEG_TITP_ID = '".$params['ID_INPUT_TEST']."' 
        ORDER BY 
             MSTESP.MSTESP_NO_URUT ASC";

        $dtSoal = $this->db->query($sql);

        $pPostMember['ip'] = $ipKomputer;
        $params['KETERANGAN_VERIF'] = substr($params['KETERANGAN_VERIF'], 0, 50);

        $pPostJawaban1 = array(
            'idnumber' => trim($params['ID_INPUT_TEST']),
            'scorerinitials' => $params['NO_RM'],
            'testdate' => $params['TGL_INPUT'],
            'testsetting' => $params['KETERANGAN_VERIF'],
            'timestart' => $objTest['timestart'],
            'timefinish' => $objTest['timefinish'],
            'ip' => $ipKomputer
        );
        $pPostJawaban2 = array(
            'idnumber' => trim($params['ID_INPUT_TEST']),
            'scorerinitials' => $params['NO_RM'],
            'testdate' => $params['TGL_INPUT'],
            'testsetting' => $params['KETERANGAN_VERIF'], 
            'timestart' => $objTest['timestart'],
            'timefinish' => $objTest['timefinish'],
            'ip' => $ipKomputer
        );
        $pPostJawaban3 = array(
            'idnumber' => trim($params['ID_INPUT_TEST']),
            'scorerinitials' => $params['NO_RM'],
            'testdate' => $params['TGL_INPUT'],
            'testsetting' => $params['KETERANGAN_VERIF'], 
            'timestart' => $objTest['timestart'],
            'timefinish' => $objTest['timefinish'],
            'ip' => $ipKomputer
        );
        if ($dtSoal->num_rows() > 0) {
            foreach ($dtSoal->result_array() as $value) {
                if (empty($value['NO_URUT_JAWAB'])) {
                    $value['NO_URUT_JAWAB'] = '1'; // SET DEFAULT 1. Semua soal harus diisi.
                }
                if ($value['NO_URUT_SOAL'] < 201) {
                    $pPostJawaban1['q'.$value['NO_URUT_SOAL']] = (int)$value['NO_URUT_JAWAB'];
                }else if ($value['NO_URUT_SOAL'] < 401){
                    $pPostJawaban2['q'.$value['NO_URUT_SOAL']] = (int)$value['NO_URUT_JAWAB'];
                }else{
                    $pPostJawaban3['q'.$value['NO_URUT_SOAL']] = (int)$value['NO_URUT_JAWAB'];
                }
            }
        }else{
            $response['status'] = FALSE;
            $response['msg'] = 'Data Pengerjaan tidak ditemukan';
            return $response;
        }

        
        $fp = @fsockopen($pPostMember['ip'],445, $errno, $errstr, 1); // nge ping ke foldershare.
        if ($fp) {
            fclose($fp); 
        } else {
            $response['status'] = FALSE;
            $response['msg'] = 'IP Komputer '.$pPostMember['ip'].' tidak terhubung ke jaringan.';
            return $response;
        }
        

        try {

            $this->db->trans_begin();

            try {
           
                // ADD MEMBER
                $url = URL_WS_MMPI2.'Member';
                $ch = curl_init($url);
                curl_setopt_array($ch, array(
                    CURLOPT_POST => TRUE,
                    CURLOPT_RETURNTRANSFER => TRUE,
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json'
                    ),
                    CURLOPT_POSTFIELDS => json_encode($pPostMember)
                ));
                $resApiMember = curl_exec($ch);
                if($resApiMember === FALSE){
                    die(curl_error($ch));
                }
                $resAddMember = json_decode($resApiMember, TRUE);
                curl_close($ch); 
                if ($resAddMember['kode'] != '1') {
                    $response['status'] = FALSE;
                    $response['msg'] = 'Data Member gagal dikirim.';
                    $response['log'] = $pPostMember;
                    $response['res'] = $resAddMember;
                    return $response;
                }
                
            } catch (Exception $ex) { 
                throw $ex;
            }


            // ADD JAWABAN 1
            $url = URL_WS_MMPI2.'Score1';
            $ch = curl_init($url);
            curl_setopt_array($ch, array(
                CURLOPT_POST => TRUE,
                CURLOPT_RETURNTRANSFER => TRUE,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                ),
                CURLOPT_POSTFIELDS => json_encode($pPostJawaban1)
            )); 
            $resApiScore1 = curl_exec($ch); 
            if($resApiScore1 === FALSE){
                die(curl_error($ch));
            }
            $resAddScore1 = json_decode($resApiScore1, TRUE);
            curl_close($ch);
            if ($resAddScore1['kode'] !== '1') {
                $response['status'] = FALSE;
                $response['msg'] = 'Data Pengerjaan Score(1) gagal dikirim.';
                $response['log'] = $pPostJawaban1;
                $response['res'] = $resAddScore1;
                return $response;
            }


            // ADD JAWABAN 2
            $url = URL_WS_MMPI2.'Score2';
            $ch = curl_init($url);
            curl_setopt_array($ch, array(
                CURLOPT_POST => TRUE,
                CURLOPT_RETURNTRANSFER => TRUE,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                ),
                CURLOPT_POSTFIELDS => json_encode($pPostJawaban2)
            ));
            $resApiScore2 = curl_exec($ch);  
            if($resApiScore2 === FALSE){
                die(curl_error($ch));
            }
            $resAddScore2 = json_decode($resApiScore2, TRUE);
            curl_close($ch);
            if ($resAddScore2['kode'] !== '1') {
                $response['status'] = FALSE;
                $response['msg'] = 'Data Pengerjaan Score(2) gagal dikirim.';
                $response['log'] = $pPostJawaban2;
                return $response;
            }


            // ADD JAWABAN 3
            $url = URL_WS_MMPI2.'Score3';
            $ch = curl_init($url);
            curl_setopt_array($ch, array(
                CURLOPT_POST => TRUE,
                CURLOPT_RETURNTRANSFER => TRUE,
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json'
                ),
                CURLOPT_POSTFIELDS => json_encode($pPostJawaban3)
            ));
            $resApiScore3 = curl_exec($ch);  
            if($resApiScore3 === FALSE){
                die(curl_error($ch));
            }
            $resAddScore3 = json_decode($resApiScore3, TRUE);
            curl_close($ch);
            if ($resAddScore3['kode'] !== '1') {
                $response['status'] = FALSE;
                $response['msg'] = 'Data Pengerjaan Score(3) gagal dikirim.';
                $response['log'] = $pPostJawaban3;
                return $response;
            }
 

            $this->db->set('TITP_IP_KOMPUTER', $ipKomputer, TRUE);
            $this->db->set('TITP_USER_VERIF', $this->session->userdata('userid'), FALSE);
            $this->db->set('TITP_TGL_VERIF ', 'SYSDATE', FALSE);
            $this->db->set('TITP_STATUS_VERIF', '1', TRUE);
            $this->db->where('TITP_ID', $params['ID_INPUT_TEST'], TRUE);
            $this->db->update('TRANS_INPUT_TES_PEGAWAI');

            $this->db->set("TERT_KET_VERIF", 'Pengiriman jawaban dan verifikasi oleh '.$this->session->userdata('fullname'), TRUE);
            $this->db->set("TERT_STATUS", '1', TRUE);
            $this->db->set("TERT_TANGGAL_REALISASI", "TO_DATE('" . $objTest['TGL_INPUT_TEST'] . "','DD-MM-YYYY')",FALSE);
            $this->db->where("TO_CHAR(TERT_TANGGAL_RENCANA,'DD-MM-YYYY')",  $objTest['TGL_INPUT_TEST'], TRUE);
            $this->db->where("TERT_NOREG",  $objTest['NO_REGISTRASI'], TRUE);
            $this->db->update("TRANS_EMR_RENCANA_TINDAKAN");

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                $response['msg'] = 'Proses Berhasil.';
                $response['data'] = $params;
                $response['log'] = $pPostMember;
                $response['log1'] = $pPostJawaban1;
                $response['log2'] = $pPostJawaban2;
                $response['log3'] = $pPostJawaban3;
            } else {
                $this->db->trans_rollback();
                $response['status'] = FALSE;
                $response['msg'] = 'Proses Simpan Gagal !.';
                $response['id'] = '';
                $response['log'] = $this->db->_error_message();
            }

        } catch (Exception $e) { 
            $this->db->trans_rollback();
            $response['status'] = FALSE;
            $response['msg'] = 'Proses Gagal !';
            $response['id'] = '';
            $response['log'] = $e->getMessage();
        }
        
        return $response;
	} 

    function getIpKomputerApp(){
        $response = array(
            'status' => FALSE,
            'data' => array(),
            'msg' => 'Pengaturan IP Aplikasi MMPI tidak ditemukan.'
        );

        $sql = "SELECT  
            trim(regexp_substr(MSG.MSG_VALUE, '[^|]+', 1, levels.column_value))  as NILAI
        FROM MST_SETTING_GENERAL MSG,
            table(cast(multiset(select level from dual connect by level <= length (regexp_replace(MSG.MSG_VALUE, '[^|]+'))  + 1) as sys.OdciNumberList)) levels
        WHERE MSG_NAMA = 'ip_db_mmpi'";
        $query = $this->db->query($sql);
        if ($query->num_rows() > 0) {
            foreach ($query->result_array() as $value) {
                $response['data'][] = $value['NILAI'];
            }
            $response['status'] = TRUE;
            $response['msg'] = ''; 
        }

        return $response;
    }

    public function getDokumenMmpi($params) {
        $response = array(
            'status' => TRUE,
            'data' => array(),
            'msg' => ''
        );

        $where = " ";
        if (!empty($params['ID_KUNJUNGAN'])) {
            $where .= " AND THTD.TRANS_KUNJ_PASIEN_TKPAS_ID = ".$params['ID_KUNJUNGAN']."";
        }

        if (empty($where)) {
            $response['status'] = FALSE;
            $response['msg'] = 'Kriteria Pencarian tidak valid.'; 
            return $response;
        }

        $sql = "SELECT 
            THTD.THTD_ID AS ID_TRANS,
            DTHF.DTHTDF_ID AS ID_DETAIL,
            DBMS_LOB.SUBSTR(THTD.THTD_HASIL) AS EKSPERTISE,
            DTHF.DTHTDF_LOKASI_FILE AS LOKASI_FILE,
            DTHF.DTHTDF_NAMA_FILE AS NAMA_FILE,
            CASE 
                WHEN DTHF.DTHTDF_JENIS_FILE = '1' THEN 'dicom'
                WHEN DTHF.DTHTDF_JENIS_FILE = '2' THEN 'video'
                WHEN DTHF.DTHTDF_JENIS_FILE = '3' THEN 'image'
                WHEN DTHF.DTHTDF_JENIS_FILE = '4' THEN 'doc'
            END AS JENIS_FILE,
            TO_CHAR(THTD.THTD_TGL_VERIF, 'YYYY-MM-DD HH24:MI') AS TGL_VERIF,
            TO_CHAR(DTHF.DTHTDF_LASTUPDATE, 'YYYY-MM-DD HH24:MI') AS LAST_UPDATE
        FROM TRANS_HASIL_TINDAKAN_DOKTER THTD
        LEFT JOIN DET_TRANS_HASIL_TIND_DKT_FILE DTHF ON DTHF.TR_HSL_TDK_DKT_THTD_ID = THTD.THTD_ID 
            AND NVL(DTHF.DTHTDF_IS_BATAL, '0') = '0'
        WHERE  
            DTHF.DTHTDF_JENIS_FILE IN ('3','4')
            AND DTHF.REF_KAT_FILE_HASIL_RKFH_KODE = '44'  
            $where
        ORDER BY 
            THTD.THTD_ID DESC,
            DTHF.DTHTDF_ID DESC
        "; 

        $query = $this->db->query($sql); 
        if ($query->num_rows() > 0) {
            $response['data'] = $query->result_array(); 
        } 

        return $response;
 

    }
}
