<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Model for Laporan Pegawai Yg tidak ABsen
 * Created 13/01/2015
 * By Nanank
 */
class Laporan_pegawai_tidak_absen_model extends MY_Model {

    var $arrbulan;

    public function __construct() {
        parent::__construct();
        $this->arrbulan = array('01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember');
    }

    public function load_data_laporan_pegawai_tidak_absen($params = array()) {
        $where = "";
        $keterangan = "";
        if ($params['bulan'] && $params['tahun']) {
            $format = $params['tahun'] . "-" . $params['bulan'];
            $where .= " AND D.MPG_HANDKEY NOT IN (SELECT CASE WHEN LENGTH(EMPL_CODE) > 4 THEN EMPL_CODE ELSE LPAD(EMPL_CODE, 4, '0') END FROM HABSEN WHERE TO_CHAR(TR_DATE, 'YYYY-MM') = '$format' )";
            $keterangan = strtoupper($this->arrbulan[$params['bulan']]) . " " . $params['tahun'];
        }

        if ($params['satker'] && $params['satker'] != '00') {
            $where .= " AND C.MSU_KODE = '" . $params['satker'] . "'";
        }

        $query = $this->db->query("
			SELECT DISTINCT
			    C.MSU_KODE,
			    C.MSU_NAMA AS BAGIAN,
			    B.MSU_NAMA AS SUB_BAGIAN,
			    A.MST_PEGAWAI_MPG_KODE AS KODE_PEGAWAI,
			    LTRIM(D.MPG_GELAR_DEPAN||' '||D.MPG_NAMA||' '||D.MPG_GELAR_BELAKANG, ' ') AS NAMA,
			    D.MPG_NIP AS NIP,
			    'TIDAK ABSEN $keterangan' AS KETERANGAN
			FROM TRANS_UNIT_PEGAWAI A
			INNER JOIN MST_UNIT B ON A.MST_UNIT_MSU_KODE = B.MSU_KODE AND A.TUP_ISAKTIF = '1'
			INNER JOIN MST_UNIT C ON B.MSU_PARENT = C.MSU_KODE
			INNER JOIN MST_PEGAWAI D ON A.MST_PEGAWAI_MPG_KODE = D.MPG_KODE AND D.MPG_ISAKTIF = '1'
			WHERE
			    D.MPG_HANDKEY IS NOT NULL
			    $where
			ORDER BY C.MSU_KODE
		");
        //echo $this->db->last_query();
        // die;
        return ( $query->num_rows() > 0 ) ? $query : FALSE;
    }

    public function get_satuan_kerja_by_id($id) {
        if (!$id) {
            return "Semua Satuan Kerja";
        }
        $this->db->select('MSU_NAMA');
        $this->db->where('MSU_KODE', $id);
        $data = $this->db->get('MST_UNIT');
        if ($data->num_rows() > 0) {
            $row = $data->row();
            return $row->MSU_NAMA;
        }
    }

}
