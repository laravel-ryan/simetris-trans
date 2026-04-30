<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mst_jadwal_pemeriksaan_model extends MY_Model {

    function __construct() {
        parent::__construct();
    }

    public function simpanMstPemeriksaan($post) {
        $namaPemeriksaan = $post['namaPemeriksaan'];
        $jenisPemeriksaan = $post['jenisPemeriksaan'];
        $keterangan = $post['keterangan'];
        $idMaster = $post['idMaster'];
        $user = $post['user'];

        $this->db->trans_begin();

        $this->db->set('MJPK_NAMA_PEMERIKSAAN', $namaPemeriksaan);
        $this->db->set('MJPK_KETERANGAN_PEMERIKSAAN', $keterangan);
        $this->db->set('MJPK_JENIS_PEMERIKSAAN', $jenisPemeriksaan);
        $this->db->set('MJPK_ISAKTIF', 1);
        $this->db->set('MJPK_LASTUPDATE', 'SYSDATE', FALSE);
        $this->db->set('MJPK_USERUPDATE', $user);

        if (!$idMaster) {
            $nextValSc = $this->ora_get_sequence('SC_MST_JADWAL_PEMERIKSAAN_K3');
            $this->db->set('MJPK_ID', $nextValSc);
            $this->db->set('MJPK_INSERTDATE', 'SYSDATE', FALSE);
            $this->db->set('MJPK_USERINSERT', $user);
            $this->db->insert('MST_JADWAL_PEMERIKSAAN_K3');
        } else {
            $this->db->where('MJPK_ID', $idMaster);
            $this->db->update('MST_JADWAL_PEMERIKSAAN_K3');
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function simpanTransPemeriksaan($post) {
    	$idTransaksi = $post['idTransaksi'];
    	$namaPemeriksaanTransaksi = $post['namaPemeriksaanTransaksi'];
    	$pegawaiPenanggungJawab = $post['pegawaiPenanggungJawab'];
    	$tanggal_mulai = $post['tanggal_mulai'];
    	$tanggal_selesai = $post['tanggal_selesai'];
    	$jenis_sasaran = $post['jenis_sasaran'];
    	$catatan = $post['catatan'];
    	$status_pegawai = $post['status_pegawai'];
        $user = $post['user'];

        $this->db->trans_begin();

        $this->db->set('MST_JDWL_PEMERIKSN_K3_MJPK_ID', $namaPemeriksaanTransaksi);
        $this->db->set('TJPK_TANGGAL_MULAI', "TO_DATE('".$tanggal_mulai."', 'DD-MM-YYYY')", FALSE);
        $this->db->set('TJPK_TANGGAL_SELESAI', "TO_DATE('".$tanggal_selesai."', 'DD-MM-YYYY')", FALSE);
        $this->db->set('TJPK_JENIS_SASARAN', $jenis_sasaran);
        $this->db->set('MST_PEGAWAI_MPG_KODE_PJ', $pegawaiPenanggungJawab);
        $this->db->set('TJPK_CATATAN', $catatan);
        $this->db->set('TJPK_LASTUPDATE','SYSDATE', FALSE);
        $this->db->set('TJPK_USERUPDATE', $user);
        // $this->db->set('REF_STATUS_PEG_RSPG_KODE', $status_pegawai);

        if (!$idTransaksi) {
            $nextValSc = $this->ora_get_sequence('SC_TRANS_JADWAL_PERIKSA_K3');
            $this->db->set('TJPK_ID', $nextValSc);
            $this->db->set('TJPK_INSERTDATE','SYSDATE', FALSE);
            $this->db->set('TJPK_USERINSERT', $user);
            $this->db->insert('TRANS_JADWAL_PEMERIKSAAN_K3');
        } else {
            $this->db->where('TJPK_ID', $idTransaksi);
            $this->db->update('TRANS_JADWAL_PEMERIKSAAN_K3');
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function hapusSetMstIkt($id_set_ikt_rs) {
        $this->db->trans_begin();

        $this->db->where('SIKTRS_ID', $id_set_ikt_rs);
        $this->db->delete('SET_IKT_RS');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }

    public function hapusTransaksi($id_set_ikt_rs) {
        $this->db->trans_begin();

        $this->db->where('SIKTRS_ID', $id_set_ikt_rs);
        $this->db->delete('SET_IKT_RS');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return FALSE;
        } else {
            $this->db->trans_commit();
            return TRUE;
        }
    }
    
    public function loadMstPemeriksaan($id) {
        $sql = "SELECT * FROM MST_JADWAL_PEMERIKSAAN_K3";
        if ($id != '') {
            $this->db->where("MJPK_ID", $id);
        }
        $query = $this->db->query($sql);
        $result = $query->result_array();
        return $result;
    }


    public function loadTransPemeriksaan($id) {
    	$sql = "SELECT
            MJPK.MJPK_ID ID_PEMERIKSAAN 
            ,MJPK.MJPK_NAMA_PEMERIKSAAN NAMA_PEMERIKSAAN
            ,MJPK.MJPK_KETERANGAN_PEMERIKSAAN KETERANGAN
            ,CASE 
                WHEN MJPK.MJPK_JENIS_PEMERIKSAAN = '1'
                    THEN 'Rutin'
                ELSE 'Insidental'
                END JENIS_PEMERIKSAAN
            ,MJPK.MJPK_JENIS_PEMERIKSAAN KODE_PEMERIKSAAN
            ,TJPK.TJPK_TANGGAL_MULAI TANGGAL_MULAI
            ,TJPK.TJPK_TANGGAL_SELESAI TANGGAL_SELESAI
            ,CASE 
                WHEN TJPK.TJPK_JENIS_SASARAN = '1'
                    THEN 'Semua Pegawai'
                WHEN TJPK.TJPK_JENIS_SASARAN = '2'
                    THEN 'Pegawai By Name'
                ELSE 'PPDS'
                END SASARAN
            ,TJPK.TJPK_JENIS_SASARAN SASARAN_KODE
            ,TJPK.TJPK_CATATAN AS CATATAN
            ,TJPK.REF_STATUS_PEG_RSPG_KODE AS STATUS_PEGAWAI
            ,MU.MSU_NAMA AS NAMA_UNIT
            ,LTRIM(MP.MPG_GELAR_DEPAN || ' ' || INITCAP(MP.MPG_NAMA) || ' ' || MP.MPG_GELAR_BELAKANG, ' ') AS NAMA_PEGAWAI
            ,LTRIM(MP_PJ.MPG_GELAR_DEPAN || ' ' || INITCAP(MP_PJ.MPG_NAMA) || ' ' || MP_PJ.MPG_GELAR_BELAKANG, ' ') AS PEGAWAI_PJ
        FROM TRANS_JADWAL_PEMERIKSAAN_K3 TJPK
        LEFT JOIN MST_JADWAL_PEMERIKSAAN_K3 MJPK ON MJPK.MJPK_ID = TJPK.MST_JDWL_PEMERIKSN_K3_MJPK_ID
        LEFT JOIN TRANS_JADWAL_PEMERIKSAAN_UNIT TJPU ON TJPU.TR_JDWL_PEMERIKSAAN_K3_TJPK_ID = TJPK.TJPK_ID
        LEFT JOIN MST_UNIT MU ON MU.MSU_KODE = TJPU.MST_UNIT_MSU_KODE
        LEFT JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TJPU.MST_PEGAWAI_MPG_KODE
        LEFT JOIN MST_PEGAWAI MP_PJ ON MP_PJ.MPG_KODE = TJPK.MST_PEGAWAI_MPG_KODE_PJ";
    	$query = $this->db->query($sql);
    	$result = $query->result_array();
    	return $result;
    }

}
