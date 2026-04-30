<?php

/*
Initial created by: Deffi AM
Created on        :03/05/2024
*/

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class pelaporan_reward_pegawai_model extends MY_Model {

    private $_table = 'TRANS_PENGHARGAAN_PEGAWAI';

    public function __construct() {
        parent::__construct();
    }

    function get_data_pegawai() {
        $qry = $this->db->query("SELECT MP.MPG_KODE AS KODE
                                    , INITCAP(MP.MPG_GELAR_DEPAN || ' ' || MP.MPG_NAMA || ', ' || MP.MPG_GELAR_BELAKANG) AS NAMA
                                    FROM MST_PEGAWAI MP 
                                    WHERE MP.MPG_ISAKTIF = '1'
                                    ORDER BY 2");

        if ($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function get_ref_kategori_penghargaan() {
        $qry = $this->db->query("SELECT RKP.RKPENG_KODE AS KODE, 
                                    RKP.RKPENG_NAMA AS NAMA
                                FROM REF_KATEGORI_PENGHARGAAN RKP
                                 ORDER BY TO_NUMBER(RKP.RKPENG_KODE)");

        if ($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function get_ref_jenis_penghargaan() {
        $qry = $this->db->query("SELECT RJP.RJPENG_KODE AS KODE, 
                                 RJP.RJPENG_NAMA AS NAMA
                                 FROM REF_JENIS_PENGHARGAAN RJP 
                                 WHERE RJP.RJPENG_ISAKTIF = '1' 
                                    AND RJP.REF_KAT_PENG_RKPENG_KODE = '4'
                                 ORDER BY TO_NUMBER(RJP.RJPENG_KODE)");

        if ($qry->num_rows() > 0) {
            return $qry->result();
        } else {
            return NULL;
        }
    }

    function get_jenis_penghargaan_by_kategori($idKategori) {

        $this->db->select('RJPENG_KODE AS KODE, RJPENG_NAMA AS NAMA');
        $this->db->from('REF_JENIS_PENGHARGAAN');
        $this->db->where('RJPENG_ISAKTIF', '1');
        if (!empty($idKategori)) {
            $this->db->where('REF_KAT_PENG_RKPENG_KODE', $idKategori);
        }
        return $this->db->get();
    }

    function get_data_penghargaan_pegawai($param = array()) {
        $clause = array();
        $where = "";

        if (!empty($param['tahun'])) {
            $clause[] = " TPP.TPENGP_TGL_SK BETWEEN TO_DATE ('01-01-" . $param['tahun'] . " 00:00:00', 'DD-MM-YYYY HH24:MI:SS') AND TO_DATE('31-12-" . $param['tahun'] . " 23:59:59', 'DD-MM-YYYY HH24:MI:SS')";
        }
        if (!empty($param['kodePegawai'])) {
            $clause[] = " MP.MPG_KODE = '" . $param['kodePegawai'] . "' ";
        }
        if (!empty($param['kategori'])) {
            $clause[] = " RKP.RKPENG_KODE  = '" . $param['kategori'] . "' ";
        }
        if (!empty($param['jenis'])) {
            $clause[] = " RJP.RJPENG_KODE  = '" . $param['jenis'] . "' ";
        }

        if (count($clause) > 0) {
            $where .= " WHERE " . implode(" AND ", $clause);
        }

        $qry = $this->db->query("SELECT TPP.TPENGP_ID AS KODE_TRANSAKSI
        							, MP.MPG_NAMA AS NAMA
									, MP.MPG_NIP AS NIP
									,(
														SELECT LISTAGG(RJJF.RJJABF_NAMA, ' + ') WITHIN
														GROUP (
																ORDER BY TJFP.TJFPEG_TGL_SKMULAI ASC
																)
														FROM TRANS_JAB_FUNGSIONAL_PEG TJFP
														LEFT JOIN REF_JENIS_JAB_FUNGSIONAL RJJF ON RJJF.RJJABF_KODE = TJFP.REF_JN_JB_FNG_RJJABF_KOD
														WHERE TJFP.MST_PEGAWAI_MPG_KODE = MP.MPG_KODE
															AND NVL(TJFP.TJFPEG_ISAKTIF, 0) = 1
														) AS JABATAN
									, RJP.RJPENG_NAMA AS JENIS
									, RKP.RKPENG_NAMA AS KATEGORI
									, TPP.TPENGP_TINDAK_LANJUT AS TINDAK_LANJUT
									, TPP.RJPENG_KETERANGAN AS KETERANGAN
								FROM TRANS_PENGHARGAAN_PEGAWAI TPP
								    JOIN MST_PEGAWAI MP ON MP.MPG_KODE = TPP.MST_PEGAWAI_MPG_KODE
								    JOIN REF_JENIS_PENGHARGAAN RJP ON RJP.RJPENG_KODE = TPP.REF_JNS_PENG_RJPENG_KODE
									   AND RJP.RJPENG_ISAKTIF = '1'
								    JOIN REF_KATEGORI_PENGHARGAAN RKP ON RKP.RKPENG_KODE = RJP.REF_KAT_PENG_RKPENG_KODE
                                        AND RKP.RKPENG_ISAKTIF = '1'
                                $where
                                ORDER BY MP.MPG_NAMA");

        if ($qry->num_rows() > 0) {
            return $qry;
        } else {
            return NULL;
        }
    }

    function get_data_penghargaan_pegawai_by_id($id) {
        $id = (int)$id;

        $qry = $this->db->query("SELECT TPENGP_ID,
                           MST_PEGAWAI_MPG_KODE,
                           REF_JNS_PENG_RJPENG_KODE,
                           TPENGP_NO_SK,
                           TO_CHAR(TPENGP_TGL_SK, 'DD-MM-YYYY') AS TGL_SK,
                           RJPENG_KETERANGAN,
                           TPENGP_TINDAK_LANJUT
                           FROM TRANS_PENGHARGAAN_PEGAWAI WHERE TPENGP_ID = ?", $id);

        if ($qry->num_rows() > 0) {
            return $qry;
        } else {
            return NULL;
        }
    }

    function insert($data) {

        try {
            $this->db->set('TPENGP_TGL_SK', "TO_DATE('".$data['TPENGP_TGL_SK']."','DD-MM-YYYY')", FALSE);
            $this->db->set('TPENGP_INSERTDATE', "SYSDATE", FALSE);
            unset($data['TPENGP_TGL_SK']);

            $qry = $this->db->insert($this->_table, $data);

            if (!$qry) {
                throw new Exception('Error in query');
            } else {
                return '1';
            }
        } catch (Exception $e) {
            return $e;
        }
    }

    function update($data, $id) {
        $id = (int)$id;

        try {
            $this->db->set('TPENGP_TGL_SK', "TO_DATE('".$data['TPENGP_TGL_SK']."','DD-MM-YYYY')", FALSE);
            unset($data['TPENGP_TGL_SK']);

            $this->db->where('TPENGP_ID', $id);
            $this->db->set('TPENGP_LASTUPDATE', 'SYSDATE', FALSE);
            $qry = $this->db->update($this->_table, $data);

            if (!$qry) {
                throw new Exception('Error in query');
            } else {
                return '1';
            }
        } catch (Exception $e) {
            return $e;
        }
    }

    function delete($id) {
        $this->db->delete($this->_table, array('TPENGP_ID' => $id));
        return "1";
    }
}
