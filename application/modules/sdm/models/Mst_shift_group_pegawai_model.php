<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class Mst_shift_group_pegawai_model extends MY_Model {

        public function __construct() {
                parent::__construct();

                $this->db = $this->load->database('sdm', true);
        }

        function getDataJenisShift($params) {
                $kodeUnit = '';
                if(!is_array($params)) {
                        $kodeUnit = $params;
                }

                $this->load->model('sdm/laporan_ringkas_kehadiran_model');
                $this->db->select("
                        RJS_KODE ID, RJS_NAMA NAMA, NVL(RJS_ISAKTIF, 0) ISAKTIF,
                        MST_UNIT_MSU_KODE MSUKODE
                        ", FALSE);
                $this->db->from("REF_JENIS_SHIFT");

                $isAdmin = $this->session->userdata('isadmin');
                if(!$isAdmin) {
                        $this->db->where("F_CEK_HAK_AKSES_UNIT(MST_UNIT_MSU_KODE,".$this->session->userdata('userid').") = 1");
                }

                if(!empty($kodeUnit)) {
                        $this->db->like("MST_UNIT_MSU_KODE", $kodeUnit, 'after');
                        $kodeSatkerHist = $this->laporan_ringkas_kehadiran_model->msuKodeArrToStr($kodeUnit);

                        $addSqlHist = "MST_UNIT_MSU_KODE IN(" . $kodeSatkerHist . ")";
                        $this->db->or_where($addSqlHist);
                }

                if(!empty($params['kodeJenisShift'])) {
                        $kodeJenisShift = $params['kodeJenisShift'];
                        $this->db->where('RJS_KODE', $kodeJenisShift);
                }

                $this->db->order_by("LOWER(RJS_NAMA)");
                $query = $this->db->get();

                return $query;
        }

        function getDataShift($params = array()) {
                $this->db->select("
                RSK_KODE ID, RSK_NAMA NAMA, TO_CHAR(RSK_TGL_AWAL, 'DD/MM/YYYY') TGLAWAL, TO_CHAR(RSK_TGL_AKHIR, 'DD/MM/YYYY') TGLAKHIR,
                NVL(RSK_ISAKTIF, 0) ISAKTIF,
                RSK_STATUS_WAKTU STATUSWAKTUKODE,
                CASE
                        WHEN RSK_STATUS_WAKTU = '1' THEN 'Pagi'
                        WHEN RSK_STATUS_WAKTU = '2' THEN 'Siang'
                        WHEN RSK_STATUS_WAKTU = '3' THEN 'Malam'
                        WHEN RSK_STATUS_WAKTU = '4' THEN 'Subuh'
                        WHEN RSK_STATUS_WAKTU = '5' THEN 'Shift 24 Jam'
                        ELSE
                        'Invalid'
                END AS STATUSWAKTUTEXT
                ,NVL(RSK_STATUS_LIBUR_NAS, '0') AS STATUSLIBURNASIONAL
                ,NVL(RSK_STATUS_CUTI_BERSAMA, '0') AS STATUSCUTIBERSAMA
                ,NVL(RSK_IS_RAMADHAN, '0') AS STATUS_RAMADHAN
                ,NVL(RSK_JUMLAH_JAM_KERJA_PERHARI, '0') AS JUMLAH_JAM_KERJA_PERHARI
                ,NVL(RSK_JML_JAM_ISTIRAHAT, '0') AS JML_JAM_ISTIRAHAT
                ,NVL(RSK_JML_JAM_ISTIRAHAT_JUMAT, '0') AS JML_JAM_ISTIRAHAT_JUMAT
                ,RSK_KODE AS \"id\",
                ,RSK_NAMA 
                || CASE WHEN (SELECT COUNT(MSH.MSHARI_KODE) AS CT FROM MST_SHIFT_HARI MSH WHERE MSH.REF_SHIFT_RSK_KODE = RS.RSK_KODE) > 1 THEN 
                        ' (' || (
                        SELECT TO_CHAR(MSH.MSHARI_JAM_MULAI, 'HH24:MI') || '-' || TO_CHAR(MSH.MSHARI_JAM_SELESAI, 'HH24:MI') AS JAM
                        FROM MST_SHIFT_HARI MSH
                        WHERE MSH.REF_SHIFT_RSK_KODE = RS.RSK_KODE
                                AND MSH.REF_HARI_RHARI_KODE = '01'
                        ) || ')'
                ELSE ''
                END AS \"text\",
                ,REF_JNS_SHIFT_RJS_KODE AS KODE_JENIS_SHIFT
                ", FALSE);
                $this->db->from("REF_SHIFT RS");

                if(!is_array($params)) {
                        $this->db->where("REF_JNS_SHIFT_RJS_KODE", $params);
                } else {

                        if(!empty($params['selectShift'])) {
                                $kodeShift = $params['selectShift'];
                                $this->db->where('RSK_KODE', $kodeShift);
                        } else {

                                if(!empty($params['currentIdJenisShift'])) {
                                        $currentIdJenisShift = $params['currentIdJenisShift'];
                                        $this->db->where("REF_JNS_SHIFT_RJS_KODE", $currentIdJenisShift);

                                        if(!empty($params['tanggalAwal']) && !empty($params['tanggalAkhir'])) {
                                                $tanggalAwal = $params['tanggalAwal'];
                                                $tanggalAkhir = $params['tanggalAkhir'];

                                                $where = "TO_DATE('$tanggalAwal', 'DD-MM-YYYY') <= RSK_TGL_AKHIR AND TO_DATE('$tanggalAkhir', 'DD-MM-YYYY') >= RSK_TGL_AWAL";
                                                $this->db->where($where);
                                        } // end if !empty($params['tanggalAwal']) && !empty($params['tanggalAkhir'])
                                } else {
                                        $namaShift = strtolower($params['namaShift']);
                                        $this->db->like('LOWER(RSK_NAMA)', $namaShift);
                                        $this->db->or_where("
                                        EXISTS (
                                                SELECT *
                                                FROM MST_SHIFT_HARI MSH
                                                WHERE MSH.REF_SHIFT_RSK_KODE = RS.RSK_KODE
                                                AND (
                                                        TO_CHAR(MSH.MSHARI_JAM_MULAI,'HH24:MI') LIKE '%{$namaShift}%' 
                                                        OR TO_CHAR(MSH.MSHARI_JAM_SELESAI,'HH24:MI') LIKE '%{$namaShift}%'
                                                        OR TO_CHAR(MSH.MSHARI_JAM_MULAI,'HH24:MI') || '-' || TO_CHAR(MSH.MSHARI_JAM_SELESAI,'HH24:MI') LIKE '%{$namaShift}%'
                                                )
                                        )
                                        ");
                                }
                        }
                }

                $this->db->order_by('LOWER(RSK_NAMA)');
                $query = $this->db->get();

                return $query;
        }

        function getDataShiftDay($idShift) {
                $this->db->select("
            MSHARI_KODE ID, REF_HARI_RHARI_KODE HARIKODE, RHARI_NAMA HARITEXT,
            REF_SHIFT_RSK_KODE SHIFTKODE, TO_CHAR(MSHARI_JAM_MULAI, 'HH24:MI') JAMMULAI, TO_CHAR(MSHARI_JAM_SELESAI, 'HH24:MI') JAMSELESAI,
            MSHARI_TIPE_SHIFT TIPESHIFTKODE,
            CASE
                WHEN MSHARI_TIPE_SHIFT = '0' THEN 'Libur'
                WHEN MSHARI_TIPE_SHIFT = '1' THEN 'Normal'
                WHEN MSHARI_TIPE_SHIFT = '2' THEN 'Overtime'
                ELSE
                    'Invalid'
            END AS TIPESHIFTTEXT,
            MSHARI_TOLERANSI TOLERANSI
            ", FALSE);
                $this->db->from("MST_SHIFT_HARI");
                $this->db->join("REF_HARI", "MST_SHIFT_HARI.REF_HARI_RHARI_KODE = REF_HARI.RHARI_KODE", "LEFT");
                $this->db->join("REF_SHIFT", "MST_SHIFT_HARI.REF_SHIFT_RSK_KODE = REF_SHIFT.RSK_KODE", "LEFT");
                $this->db->where("REF_SHIFT_RSK_KODE", $idShift);
                $query = $this->db->get();

                return $query;
        }

        function getAllHari() {
                $this->db->select("RHARI_KODE, RHARI_NAMA");
                $this->db->from("REF_HARI");
                $query = $this->db->get();

                return $query;
        }

        public function insert($arrData) {
                $this->db->trans_begin();

                for ($i = 0; $i < count($arrData); $i++) {

                        if ($arrData[$i]['NEWROW'] == 'true') {
                                if ($arrData[$i]['DELETEDROW'] != 'true') {
                                        unset($arrData[$i]['DELETEDROW']);
                                        unset($arrData[$i]['NEWROW']);
                                        unset($arrData[$i]['RJS_KODE']);

                                        $rjsKode = $this->db->query('SELECT SC_REF_JENIS_SHIFT.NEXTVAL as NEXTVAL FROM DUAL')->row()->NEXTVAL;
                                        $this->db->set('RJS_KODE', $rjsKode, FALSE);
                                        $this->db->set('RJS_LASTUPDATE', 'SYSDATE', FALSE);

                                        // INSERT KE TABEL REF_JENIS_SHIFT
                                        $this->db->insert('REF_JENIS_SHIFT', $arrData[$i]);
                                }
                        } else if ($arrData[$i]['DELETEDROW'] == 'true') {
                                if ($arrData[$i]['RJS_KODE'] != NULL) {
                                        $this->db->delete('REF_JENIS_SHIFT', array('RJS_KODE' => $arrData[$i]['RJS_KODE']));
                                }
                        } else {
                                unset($arrData[$i]['DELETEDROW']);
                                unset($arrData[$i]['NEWROW']);

                                $this->db->set('RJS_LASTUPDATE', 'SYSDATE', FALSE);
                                $this->db->where('RJS_KODE', $arrData[$i]['RJS_KODE']);

                                $this->db->update('REF_JENIS_SHIFT', $arrData[$i]);
                        }
                }

                if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        return FALSE;
                } else {
                        $this->db->trans_commit();
                        return TRUE;
                }
        }

        public function insertShift($arrData) {
                $this->db->trans_begin();

                for ($i = 0; $i < count($arrData); $i++) {

                        if ($arrData[$i]['NEWROW'] == 'true') {
                                if ($arrData[$i]['DELETEDROW'] != 'true') {
                                        unset($arrData[$i]['DELETEDROW']);
                                        unset($arrData[$i]['NEWROW']);
                                        unset($arrData[$i]['RSK_KODE']);

                                        $rskKode = $this->db->query('SELECT SC_REF_SHIFT.NEXTVAL as NEXTVAL FROM DUAL')->row()->NEXTVAL;
                                        $this->db->set('RSK_KODE', $rskKode, FALSE);
                                        $this->db->set('RSK_TGL_AWAL', "TO_DATE('" . $arrData[$i]['RSK_TGL_AWAL'] . "', 'DD/MM/YYYY')", FALSE);
                                        $this->db->set('RSK_TGL_AKHIR', "TO_DATE('" . $arrData[$i]['RSK_TGL_AKHIR'] . "', 'DD/MM/YYYY')", FALSE);

                                        unset($arrData[$i]['RSK_TGL_AWAL']);
                                        unset($arrData[$i]['RSK_TGL_AKHIR']);

                                        $this->db->set('RSK_LASTUPDATE', 'SYSDATE', FALSE);

                                        // INSERT KE TABEL REF_JENIS_SHIFT
                                        $this->db->insert('REF_SHIFT', $arrData[$i]);
                                }
                        } else if ($arrData[$i]['DELETEDROW'] == 'true') {
                                if ($arrData[$i]['RSK_KODE'] != NULL) {
                                        $this->db->delete('REF_SHIFT', array('RSK_KODE' => $arrData[$i]['RSK_KODE']));
                                }
                        } else {
                                unset($arrData[$i]['DELETEDROW']);
                                unset($arrData[$i]['NEWROW']);

                                $this->db->set('RSK_TGL_AWAL', "TO_DATE('" . $arrData[$i]['RSK_TGL_AWAL'] . "', 'DD/MM/YYYY')", FALSE);
                                $this->db->set('RSK_TGL_AKHIR', "TO_DATE('" . $arrData[$i]['RSK_TGL_AKHIR'] . "', 'DD/MM/YYYY')", FALSE);

                                unset($arrData[$i]['RSK_TGL_AWAL']);
                                unset($arrData[$i]['RSK_TGL_AKHIR']);

                                $this->db->set('RSK_LASTUPDATE', 'SYSDATE', FALSE);
                                $this->db->where('RSK_KODE', $arrData[$i]['RSK_KODE']);

                                $this->db->update('REF_SHIFT', $arrData[$i]);
                        }
                }

                if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        return FALSE;
                } else {
                        $this->db->trans_commit();
                        return TRUE;
                }
        }

        public function insertShiftDay($arrData) {
                $this->db->trans_begin();

                for ($i = 0; $i < count($arrData); $i++) {

                        // ambil data hari senin untuk mengupdate RSK_JUMLAH_JAM_KERJA_PERHARI di REF_SHIFT
                        if($arrData[$i]['REF_HARI_RHARI_KODE'] == '01') {
                                $jamMulai = $arrData[$i]['MSHARI_JAM_MULAI'];
                                $jamSelesai = $arrData[$i]['MSHARI_JAM_SELESAI'];
                                $idShift = $arrData[$i]['REF_SHIFT_RSK_KODE'];

                                $this->db->query("
                                        UPDATE REF_SHIFT RS
                                        SET RSK_JUMLAH_JAM_KERJA_PERHARI =
                                                (TO_DATE(TO_CHAR(
                                                        (CASE WHEN ('$jamMulai' > '$jamSelesai') /* CEK SHIFT MALAM */
                                                                THEN SYSDATE + 1
                                                                ELSE SYSDATE
                                                        END), 'DD-MM-YYYY ') || '$jamSelesai', 'DD-MM-YYYY HH24:MI') - TO_DATE(TO_CHAR(SYSDATE, 'DD-MM-YYYY ') || '$jamMulai', 'DD-MM-YYYY HH24:MI')) * 24
                                        WHERE RS.RSK_KODE = '$idShift'
                                ");
                        }

                        if ($arrData[$i]['NEWROW'] == 'true') {
                                if ($arrData[$i]['DELETEDROW'] != 'true') {
                                        unset($arrData[$i]['DELETEDROW']);
                                        unset($arrData[$i]['NEWROW']);
                                        unset($arrData[$i]['MSHARI_KODE']);

                                        $mshariKode = $this->db->query('SELECT SC_MST_SHIFT_HARI.NEXTVAL as NEXTVAL FROM DUAL')->row()->NEXTVAL;
                                        $this->db->set('MSHARI_KODE', $mshariKode, FALSE);
                                        $this->db->set('MSHARI_JAM_MULAI', "TO_DATE('" . $arrData[$i]['MSHARI_JAM_MULAI'] . "', 'HH24:MI')", FALSE);
                                        $this->db->set('MSHARI_JAM_SELESAI', "TO_DATE('" . $arrData[$i]['MSHARI_JAM_SELESAI'] . "', 'HH24:MI')", FALSE);

                                        unset($arrData[$i]['MSHARI_JAM_MULAI']);
                                        unset($arrData[$i]['MSHARI_JAM_SELESAI']);

                                        $this->db->set('MSHARI_LASTUPDATE', 'SYSDATE', FALSE);

                                        // INSERT KE TABEL REF_JENIS_SHIFT
                                        $this->db->insert('MST_SHIFT_HARI', $arrData[$i]);
                                }
                        } else if ($arrData[$i]['DELETEDROW'] == 'true') {
                                if ($arrData[$i]['MSHARI_KODE'] != NULL) {
                                        $this->db->delete('MST_SHIFT_HARI', array('MSHARI_KODE' => $arrData[$i]['MSHARI_KODE']));
                                }
                        } else {
                                unset($arrData[$i]['DELETEDROW']);
                                unset($arrData[$i]['NEWROW']);

                                $this->db->set('MSHARI_JAM_MULAI', "TO_DATE('" . $arrData[$i]['MSHARI_JAM_MULAI'] . "', 'HH24:MI')", FALSE);
                                $this->db->set('MSHARI_JAM_SELESAI', "TO_DATE('" . $arrData[$i]['MSHARI_JAM_SELESAI'] . "', 'HH24:MI')", FALSE);

                                unset($arrData[$i]['MSHARI_JAM_MULAI']);
                                unset($arrData[$i]['MSHARI_JAM_SELESAI']);

                                $this->db->set('MSHARI_LASTUPDATE', 'SYSDATE', FALSE);
                                $this->db->where('MSHARI_KODE', $arrData[$i]['MSHARI_KODE']);

                                $this->db->update('MST_SHIFT_HARI', $arrData[$i]);
                        }
                }

                if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        return FALSE;
                } else {
                        $this->db->trans_commit();
                        return TRUE;
                }
        }

        function dbDeleteRowJenisShift($kodeJenisShift) {

                $this->db->db_debug = FALSE;
                $this->db->trans_begin();

                $this->db->query("
                        DELETE FROM REF_JENIS_SHIFT
                        WHERE RJS_KODE = '$kodeJenisShift'
                                ");
                if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        return array(
                                'status' => FALSE,
                                'msg' => $this->db->_error_message()
                        );
                } else {
                        $this->db->trans_commit();
                        return array(
                                'status' => TRUE,
                                'msg' => 'Data berhasil dihapus.'
                        );
                }
        }

        function dbDeleteRowShift($kodeShift) {

                $this->db->db_debug = FALSE;
                $this->db->trans_begin();

                $this->db->query("
                        DELETE FROM REF_SHIFT
                        WHERE RSK_KODE = '$kodeShift'
                                ");
                if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        return array(
                                'status' => FALSE,
                                'msg' => $this->db->_error_message()
                        );
                } else {
                        $this->db->trans_commit();
                        return array(
                                'status' => TRUE,
                                'msg' => 'Data berhasil dihapus.'
                        );
                }
        }

        function dbDeleteRowShiftDay($kodeShiftDay) {

                $this->db->db_debug = FALSE;
                $this->db->trans_begin();

                $this->db->query("
                        DELETE FROM MST_SHIFT_HARI
                        WHERE MSHARI_KODE = '$kodeShiftDay'
                                ");
                if ($this->db->trans_status() === FALSE) {
                        $this->db->trans_rollback();
                        return array(
                                'status' => FALSE,
                                'msg' => $this->db->_error_message()
                        );
                } else {
                        $this->db->trans_commit();
                        return array(
                                'status' => TRUE,
                                'msg' => 'Data berhasil dihapus.'
                        );
                }
        }

}

/*
 * End of file mst_shift_group_pegawai_model.php
 * Location: /application/modules/sdm/models/mst_pegawai_model.php
 */