<?php

if (!defined('BASEPATH'))
        exit('No direct script access allowed');

class batch_shift_pegawai_model extends MY_Model {

        public function __construct() {
                parent::__construct();

                $this->db = $this->load->database('sdm', true);
        }

        function sqlBatchShiftPegawai($msuKode, $shiftAwal, $shiftAkhir, $tglAwal, $tglAkhir, $keteranganUbah) {
                $userId = $this->session->userdata('userid');
                
                $query = $this->db->query("
                        INSERT INTO TRANS_UBAH_SHIFT (
                        MST_PEGAWAI_MPG_KODE,
                          REF_SHIFT_RSK_KODE,
                          TUSHIFT_ID,
                          TUSHIFT_KET_UBAH,
                          TUSHIFT_LASTUPDATE,
                          TUSHIFT_TGL_AWAL,
                          TUSHIFT_TGL_AKHIR,
                          TUSHIFT_USERUPDATE,
                          TUSHIFT_IS_BATCH
                        )
                        SELECT 
                        TUP.MST_PEGAWAI_MPG_KODE,
                        '$shiftAkhir',
                        SC_TRANS_UBAH_SHIFT.NEXTVAL,
                        '$keteranganUbah',
                        sysdate,
                        to_date('$tglAwal','dd-mm-yyyy'),
                        to_date('$tglAkhir','dd-mm-yyyy'),
                        '$userId',
                        '1'
                        FROM
                         (
                            SELECT DISTINCT MST_PEGAWAI_MPG_KODE
                            FROM TRANS_SHIFT_PEGAWAI
                            WHERE TRUNC(TSP_TGL_AKHIR) >= TO_DATE('$tglAwal', 'dd-mm-yyyy') AND TRUNC(TSP_TGL_AWAL) <= TO_DATE('$tglAkhir', 'dd-mm-yyyy')
                            AND TRANS_SHIFT_RSK_KODE IN('$shiftAwal')
                            MINUS
                            SELECT DISTINCT MST_PEGAWAI_MPG_KODE
                            FROM TRANS_UBAH_SHIFT TUS
                            WHERE TRUNC(TUSHIFT_TGL_AKHIR) >= TO_DATE('$tglAwal', 'dd-mm-yyyy') AND TRUNC(TUSHIFT_TGL_AWAL) <= TO_DATE('$tglAkhir', 'dd-mm-yyyy')
                            AND TUS.REF_SHIFT_RSK_KODE IN('$shiftAkhir')
                        ) TBL
                        JOIN MST_PEGAWAI MP ON TBL.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE  
                        LEFT JOIN TRANS_UNIT_PEGAWAI TUP ON TBL.MST_PEGAWAI_MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE AND TUP.TUP_ISAKTIF = '1'
                ");

                return $query;
        }

        function previewDataPegawaiUbah($msuKode, $shiftAwal, $shiftAkhir, $tglAwal, $tglAkhir) {
                
                if(is_array($msuKode)) {
                        $countMsuKode = count($msuKode)-1;
                        $tmpMsuKode = "";

                        foreach ($msuKode as $row) {
                                $tmpMsuKode .= "'" . $row ."'";

                                if($countMsuKode > 0) {
                                        $tmpMsuKode .= ",";
                                }

                                $countMsuKode--;
                        }

                        $msuKode = $tmpMsuKode;
                } else {
                        $msuKode = "'" . $msuKode . "'";
                }
                
                
                $addWhere = "";
                if(!empty($msuKode)) {
                        $addWhere .= " AND TUP.MST_UNIT_MSU_KODE IN ($msuKode)";
                }
                
                $qry = $this->db->query("
                        SELECT MP.MPG_NAMA AS NAMA_PEGAWAI
                        FROM
                         (
                            SELECT DISTINCT MST_PEGAWAI_MPG_KODE
                            FROM TRANS_SHIFT_PEGAWAI
                            WHERE TRUNC(TSP_TGL_AKHIR) >= TO_DATE('$tglAwal', 'dd-mm-yyyy') AND TRUNC(TSP_TGL_AWAL) <= TO_DATE('$tglAkhir', 'dd-mm-yyyy')
                            AND TRANS_SHIFT_RSK_KODE IN('$shiftAwal')
                            MINUS
                            SELECT DISTINCT MST_PEGAWAI_MPG_KODE
                            FROM TRANS_UBAH_SHIFT TUS
                            WHERE TRUNC(TUSHIFT_TGL_AKHIR) >= TO_DATE('$tglAwal', 'dd-mm-yyyy') AND TRUNC(TUSHIFT_TGL_AWAL) <= TO_DATE('$tglAkhir', 'dd-mm-yyyy')
                            AND TUS.REF_SHIFT_RSK_KODE IN('$shiftAkhir')
                        ) TBL
                        JOIN MST_PEGAWAI MP ON TBL.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE  
                        JOIN TRANS_UNIT_PEGAWAI TUP ON TBL.MST_PEGAWAI_MPG_KODE = TUP.MST_PEGAWAI_MPG_KODE
                        WHERE 
                                TUP.TUP_ISAKTIF = '1'
                        $addWhere
                ");

                return $qry;
        }

}

/* 
 * End of file batch_shift_pegawai_model.php
 * Location: /application/modules/sdm/models/
 */ 