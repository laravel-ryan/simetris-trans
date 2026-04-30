<?php

if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Trans_jadwal_kredensial_model extends MY_Model {
	public function __construct() {
		parent::__construct();
	}

    function dataRuangKredensial($param) {
        $this->db->select("MSR.MSRRS_KODE AS KODE");
        $this->db->select("MSR.MSRRS_NAMA AS NAMA");
        $this->db->from("MST_RUANG_RS MSR");
        $this->db->where("MSR.MSRRS_ISAKTIF = 1");
        if (!empty($param['kode'])) {
             $this->db->where("LOWER(MSR.MSRRS_NAMA) LIKE LOWER('%" . $param['kode'] . "%')");
        }
        $qry = $this->db->get();
        
        return $qry;
    }

    function loadDataPengajuanKredensial($params) {
        $id = '';
        if(!empty($params['kodePengajuan'])){
            $id = $params['kodePengajuan'];
        }

        $query = $this->db->query("SELECT TPE.TPE_ID AS TPE_ID
                                        ,TO_CHAR(TPE.TPE_TANGGAL_PENGAJUAN,'DD-MM-YYYY') AS TANGGAL_PENGAJUAN
                                        ,MP.MPG_KODE AS KODE_PEGAWAI
                                        ,MP.MPG_NIP
                                        ,MP.MPG_GELAR_DEPAN || MP.MPG_NAMA || MP.MPG_GELAR_BELAKANG AS NAMA_PEGAWAI
                                        ,MU.MSU_NAMA AS MSU_NAMA
                                        ,CASE
                                            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '1' THEN 'Pengajuan Kredensial'
                                            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '2' THEN 'Pengajuan rekredensial perubahan kewenangan klinis'
                                            WHEN TPE.TPE_JENIS_PEGAWAI_PENGAJUAN = '3' THEN 'pengajuan rekredensial'
                                            ELSE '-'
                                        END AS JENIS_PENGAJUAN
                                        FROM TRANS_PENGAJUAN_EKREDENSIAL TPE
                                        JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE
                                        JOIN MST_UNIT MU ON MU.MSU_KODE = TPE.MST_UNIT_MSU_KODE_TERAKHIR
                                        LEFT JOIN MST_PEGAWAI PTIM ON PTIM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_TIM
                                        LEFT JOIN MST_PEGAWAI PSDM ON PSDM.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_SDM
                                        LEFT JOIN MST_PEGAWAI DIREKT ON DIREKT.MPG_KODE = TPE.MST_PEGAWAI_MPG_KODE_DIREKT
                                        WHERE TPE.TPE_ID IS NOT NULL
                                        AND TPE.TPE_ID = '".$id."'
        ");
        
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    function loadJadwalKredensial($params) {
        $id = '';
        if(!empty($params['kodePengajuan'])){
            $id = $params['kodePengajuan'];
        }

        $query = $this->db->query("SELECT TPE.TPE_ID AS KODE_PENGAJUAN
                                        , CASE 
                                            WHEN TJEP.TJEP_ID IS NOT NULL THEN '1'
                                            ELSE '0'
                                            END AS IS_JADWAL
                                        , TPE.TPE_JENIS_PEGAWAI AS JENIS_PEGAWAI
                                        , TJEP.TJEP_ID AS KODE_JADWAL_KREDENSIAL
                                        , TJEP.MST_TIM_KRED_MTKRED_KODE AS KODE_TIM_KREDENSIAL
                                        , TO_CHAR(TJEP.TJEP_TGL_RENCANA_EKREDENSIAL, 'DD-MM-YYYY') AS TGL_RENCANA
                                        , TO_CHAR(TJEP.TJEP_TGL_RENCANA_EKREDENSIAL, 'HH24:MI') AS JAM_RENCANA
                                        , TO_CHAR(TJEP.TJEP_TGL_REALISASI_EKREDENSIAL, 'DD-MM-YYYY HH24:MI') AS TGL_REALISASI
                                        , TJEP.MST_RUANG_RS_MRRS_KODE AS KODE_RUANG
                                        , TJEP.TJEP_NAMA_TEMPAT_KREDENSIAL AS NAMA_RUANG
                                        , TJEP.TJEP_KETERANGAN_JADWAL AS KETERANGAN
                                        , TJEP.TJEP_IS_BATAL AS IS_BATAL
                                        , TJEP.TJEP_KET_BATAL AS KET_BATAL
                                        FROM TRANS_PENGAJUAN_EKREDENSIAL TPE
                                        LEFT JOIN TRANS_JADWAL_EKREDENSIAL_PEG TJEP ON TJEP.TRANS_PENGAJUAN_EKRED_TPE_ID = TPE.TPE_ID
                                            AND TJEP.TJEP_IS_BATAL = '0'
                                        WHERE TPE.TPE_ID = '".$id."'
        ");
        
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    function loadTimKredensial($params) {
        $id = '';
        if(!empty($params['kodeJadwalKredensial'])){
            $id = $params['kodeJadwalKredensial'];
        }

        $query = $this->db->query("SELECT TTEP.TTEP_ID AS KODE
                                        , TTEP.TRANS_JADWAL_EKRED_PEG_TJEP_ID AS KODE_JADWAL_KREDENSIAL
                                        , TTEP.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
                                        , TTEP.TTEP_NAMA AS NAMA_PEGAWAI
                                        , TTEP.TTEP_JABATAN AS KODE_JABATAN_PEGAWAI
                                        , CASE
                                            WHEN TTEP.TTEP_JABATAN = '1' THEN 'Ketua'
                                            WHEN TTEP.TTEP_JABATAN = '2' THEN 'Sekretaris'
                                            WHEN TTEP.TTEP_JABATAN = '3' THEN 'Anggota'
                                            END AS JABATAN_PEGAWAI
                                         , CASE 
                                            WHEN TTEP.TTEP_IS_LUAR_LIST_JADWAL = '1' THEN 'true' 
                                            ELSE 'false'
                                            END AS IS_LUAR_LIST
                                        , CASE 
                                            WHEN TTEP.TTEP_IS_LUAR_RS = '1' THEN 'true' 
                                            ELSE 'false'
                                            END AS IS_LUAR_RS
                                        , CASE 
                                            WHEN TTEP.TTEP_IS_HADIR = '1' THEN 'true' 
                                            ELSE 'false'
                                            END AS IS_HADIR
                                        , CASE 
                                            WHEN TTEP.TJEP_IS_TTD_BA = '1' THEN 'true' 
                                            ELSE 'false'
                                            END AS IS_TTD
                                    FROM TRANS_TIM_EKREDENSIAL_PEG TTEP
                                    WHERE TRANS_JADWAL_EKRED_PEG_TJEP_ID = '".$id."'
        ");
        
        if ($query->num_rows() > 0) {
            return $query;
        } else {
            return FALSE;
        }
    }

    public function loadMstAnggotaTimKredensial($params) {
        $where = '';
        if (!empty($params['kodeTimKredensial'])) {
            $where .= " AND MST_TIM_KREDENSIAL_MTKRED_KODE = '" . $params['kodeTimKredensial'] . "'";
        }
       
        $query = $this->db->query("SELECT MATK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
                                        , TRIM(MP.MPG_GELAR_DEPAN||' '||INITCAP(MP.MPG_NAMA)||' '||MP.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
                                        , MATK.MATKRED_JABATAN AS KODE_JABATAN
                                        , CASE
                                            WHEN MATK.MATKRED_JABATAN = '1' THEN 'Ketua'
                                            WHEN MATK.MATKRED_JABATAN = '2' THEN 'Sekretaris'
                                            WHEN MATK.MATKRED_JABATAN = '3' THEN 'Anggota'
                                            END AS JABATAN_PEGAWAI
                                        , MATK.MST_TIM_KREDENSIAL_MTKRED_KODE AS KODE_TIM_KREDENSIAL
                                        , MTK.MTKRED_NAMA AS NAMA_TIM_KREDENSIAL
                                    FROM MST_ANGGOTA_TIM_KREDENSIAL MATK
                                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MATK.MST_PEGAWAI_MPG_KODE
                                    JOIN MST_TIM_KREDENSIAL MTK ON MTK.MTKRED_KODE = MATK.MST_TIM_KREDENSIAL_MTKRED_KODE
                                    JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE 
                                        AND TK.TKTK_ISAKTIF = '1' 
                                        AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE))
                                    WHERE TRUNC(SYSDATE) BETWEEN TRUNC(NVL(MATK.MATKRED_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(MATK.MATKRED_TGL_AKHIR, SYSDATE))
                                    $where
        ");
        
        return $query;
    }

    public function loadMstAnggotaTimKredensial_old($params) {
       
        $query = $this->db->query("SELECT MATK.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI
                                        , TRIM(MP.MPG_GELAR_DEPAN||' '||INITCAP(MP.MPG_NAMA)||' '||MP.MPG_GELAR_BELAKANG) AS NAMA_PEGAWAI
                                        , MATK.MATKRED_JABATAN AS KODE_JABATAN
                                        , CASE
                                            WHEN MATK.MATKRED_JABATAN = '1' THEN 'Ketua'
                                            WHEN MATK.MATKRED_JABATAN = '2' THEN 'Sekretaris'
                                            WHEN MATK.MATKRED_JABATAN = '3' THEN 'Anggota'
                                            END AS JABATAN_PEGAWAI
                                    FROM TRANS_JADWAL_EKREDENSIAL_PEG TJEP
                                    JOIN TRANS_PENGAJUAN_EKREDENSIAL TPE ON TPE.TPE_ID = TJEP.TRANS_PENGAJUAN_EKRED_TPE_ID
                                        AND TPE.TPE_IS_BATAL = '0'
                                    JOIN MST_TIM_KREDENSIAL MTK ON MTK.MTKRED_KODE = TJEP.MST_TIM_KRED_MTKRED_KODE
                                        AND MTK.MTKRED_ISAKTIF = '1'
                                    JOIN MST_ANGGOTA_TIM_KREDENSIAL MATK ON MATK.MST_TIM_KREDENSIAL_MTKRED_KODE = MTK.MTKRED_KODE
                                        AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(MATK.MATKRED_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(MATK.MATKRED_TGL_AKHIR, SYSDATE))
                                    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = MATK.MST_PEGAWAI_MPG_KODE 
                                    JOIN TRANS_KETENAGAKERJAAN TK ON TK.MST_PEG_MPG_KODE = MP.MPG_KODE 
                                        AND TK.TKTK_ISAKTIF = '1' 
                                        AND TRUNC(SYSDATE) BETWEEN TRUNC(NVL(TK.TKTK_TGL_AWAL, SYSDATE)) AND TRUNC(NVL(TK.TKTK_TGL_AKHIR, SYSDATE))
                                    WHERE TJEP.TJEP_ID = '" . $params['kodeJadwalKredensial'] . "'
                                        AND TJEP.TJEP_IS_BATAL = '0'
        ");
        
        return $query;
    }

    function simpanJadwalKredensial($params) {
        $response = array(
            'sukses' => FALSE,
            'msg' => ''
        );

        $jadwal= $params['dataJadwalKredensial'];
        $dataPengajuan = $this->loadDataPengajuanKredensial(array('kodePengajuan' => $params['kodePengajuan']));

        if ($dataPengajuan) {
            $dataPengajuan = $dataPengajuan->row();

            $this->db->trans_begin();
            $this->db->set("MST_PEGAWAI_MPG_KODE", $dataPengajuan->KODE_PEGAWAI);
            $this->db->set("MST_TIM_KRED_MTKRED_KODE", $jadwal['inputTimKredensial']);
            $this->db->set("TJEP_TGL_RENCANA_EKREDENSIAL", "TO_DATE('" . $jadwal['inputTanggalRencana'] . " " . $jadwal['inputJamRencana'] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
            $this->db->set("TJEP_TGL_REALISASI_EKREDENSIAL", "TO_DATE('" . $jadwal['inputTanggalRealisasi'] . "', 'DD-MM-YYYY HH24:MI')", FALSE);
            $this->db->set("MST_RUANG_RS_MRRS_KODE", $jadwal['inputKodeRuang']);
            $this->db->set("TJEP_NAMA_TEMPAT_KREDENSIAL", $jadwal['namaRuang']);
            $this->db->set("TJEP_KETERANGAN_JADWAL", $jadwal['inputKeterangan']);
            $this->db->set("TJEP_LASTUPDATE", 'SYSDATE', FALSE);
            $this->db->set("TJEP_USERUPDATE", $this->session->userdata('userid'));
            if (!empty($jadwal['kodeJadwalKredensial'])) {
                if ($jadwal['inputStatusBatal'] === '1') {
                    $this->db->set("TJEP_IS_BATAL", '1');
                    $this->db->set("TJEP_KET_BATAL", $jadwal['inputKeteranganBatal']);
                    $this->db->set("TJEP_BATALDATE", "SYSDATE", FALSE);
                    $this->db->set("TJEP_USERBATAL", $this->session->userdata('userid'));
                }
                $this->db->where('TJEP_ID', $jadwal['kodeJadwalKredensial']);
                $this->db->update('TRANS_JADWAL_EKREDENSIAL_PEG');
            } else {
                $id = $this->ora_get_guid();
                $this->db->set("TJEP_ID", $id);
                $this->db->set("TRANS_PENGAJUAN_EKRED_TPE_ID", $dataPengajuan->TPE_ID, FALSE);
                $this->db->set("TJEP_INSERTDATE", "SYSDATE", FALSE);
                $this->db->set("TJEP_USERINSERT", $this->session->userdata('userid'));
                $this->db->insert('TRANS_JADWAL_EKREDENSIAL_PEG');
            }
        } else {
            $response['msg'] = 'Data pengajuan tidak ditemukan, silahkan menghubungi administrator<br>';
        }
        
        if ($this->db->trans_status() === TRUE && empty($response['msg'])) {
            $this->db->trans_commit();
            $response['sukses'] = TRUE;
            $response['msg'] .= 'Data berhasil disimpan/diubah';
        } else {
            $this->db->trans_rollback();
            $response['msg'] .= 'Data gagal disimpan/diubah';
        }
        return $response;
    }

    function simpanTimKredensial($params) {
        $response = array(
            'sukses' => FALSE,
            'msg' => ''
        );

        
        // $dataPen = $this->loadDataPengajuanKredensial(array('kodePengajuan' => $params['kodePengajuan']));

        if (!empty($params['kodeJadwalKredensial']) && !empty($params['dataTimKredensial'])) {
            $tim= $params['dataTimKredensial'];

            $this->db->trans_begin();
            foreach ($tim as $row) {
                if ($row['EDIT'] || $row['NEW_ROW']) {
                    $isLuarRS = '0';
                    $isHadir = '';
                    $jabatan = NULL;

                    if ($row['IS_LUAR_RS'] == 'true') {
                        $isLuarRS = '1';
                    }
                    if ($row['IS_HADIR'] == 'true') {
                        $isHadir = '1';
                    }

                    if ($row['JABATAN_PEGAWAI'] == 'Ketua') {
                        $jabatan = '1';
                    } else if ($row['JABATAN_PEGAWAI'] == 'Sekretaris') {
                        $jabatan = '2';
                    } else if ($row['JABATAN_PEGAWAI'] == 'Anggota') {
                        $jabatan = '3';
                    }

                    $this->db->set("TTEP_IS_LUAR_RS", $isLuarRS);
                    $this->db->set("MST_PEGAWAI_MPG_KODE", $row['KODE_PEGAWAI']);
                    $this->db->set("TTEP_NAMA", $row['NAMA_PEGAWAI']);
                    $this->db->set("TTEP_JABATAN", $jabatan);
                    if ($params['trans'] === 'approval') {
                        $this->db->set("TTEP_IS_HADIR", $isHadir);
                    }
                    $this->db->set("TTEP_LASTUPDATE", 'SYSDATE', FALSE);
                    $this->db->set("TTEP_USERUPDATE", $this->session->userdata('userid'));
                    if (!empty($row['KODE'])) {
                        $this->db->where('TTEP_ID', $row['KODE']);
                        $this->db->update('TRANS_TIM_EKREDENSIAL_PEG');
                    } else {
                        $id = $this->ora_get_guid();
                        if ($params['trans'] === 'approval') {
                            $this->db->set("TTEP_IS_LUAR_LIST_JADWAL", '1');
                        }
                        $this->db->set("TTEP_ID", $id);
                        $this->db->set("TRANS_JADWAL_EKRED_PEG_TJEP_ID", $params['kodeJadwalKredensial']);
                        $this->db->set("TTEP_INSERTDATE", "SYSDATE", FALSE);
                        $this->db->set("TTEP_USERINSERT", $this->session->userdata('userid'));
                        $this->db->insert('TRANS_TIM_EKREDENSIAL_PEG');
                    }
                }
                
            }       
            
        } else {
            $response['msg'] = 'Data pengajuan tidak ditemukan, silahkan menghubungi administrator<br>';
        }
        
        if ($this->db->trans_status() === TRUE && empty($response['msg'])) {
            $this->db->trans_commit();
            $response['sukses'] = TRUE;
            $response['msg'] .= 'Data berhasil disimpan/diubah';
        } else {
            $this->db->trans_rollback();
            $response['msg'] .= 'Data gagal disimpan/diubah';
        }
        return $response;
    }

    public function deleteTimKredensial($kodeTimKredensial){
        $this->db->trans_begin();
        $this->db->where("TTEP_ID", $kodeTimKredensial);
        $delete = $this->db->delete("TRANS_TIM_EKREDENSIAL_PEG");

        if($delete && $this->db->trans_status() == TRUE) {
            $this->db->trans_commit();
            $response = array("status" => 1, "message" => "Data berhasil dihapus");
            return $response;
        }else{
            $this->db->trans_rollback();
            $response = array("status" => 0, "message" => "Data gagal dihapus");
            return $response;
        }

    }

}

/*
 * End of file Trans_jadwal_kredensial_model.php
 * Location: /application/modules/sdm/models/
 */